<?php

namespace Invoice\Services;

class SufInvoiceService
{
    public function getInvoiceItems(string $url): array
    {
        $html = $this->fetchPage($url);

        $invoiceNumber = $this->extractInvoiceNumber($html);
        $token = $this->extractToken($html);
        $invoiceDate = $this->extractInvoiceDate($html);
        $counterNumber = $this->extractCounterNumber($html);

        // DEBUG
        file_put_contents(
            __DIR__ . '/../../storage/debug-token.log',
            date('Y-m-d H:i:s')
            . ' | '
            . $invoiceNumber
            . ' | '
            . $token
            . PHP_EOL,
            FILE_APPEND
        );

        if (!$invoiceNumber) {
            throw new \RuntimeException('Invoice number not found');
        }

        if (!$token) {
            throw new \RuntimeException('Token not found');
        }

        $specifications = $this->fetchSpecifications(
            $invoiceNumber,
            $token,
            $url
        );

        return [
            'invoiceNumber' => $invoiceNumber,

            'counterNumber' => $counterNumber,

            'invoiceDate' => $invoiceDate,

            'sourceUrl' => $url,

            'importedAt' => date('Y-m-d H:i:s'),

            'items' => $specifications['items'] ?? [],

            'rawResponse' => $specifications,
        ];
    }

    private function fetchPage(string $url): string
    {
        $ch = curl_init($url);

        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_USERAGENT => 'Mozilla/5.0',
            CURLOPT_HTTPHEADER => [
                'Cache-Control: no-cache',
                'Pragma: no-cache',
            ]
        ]);

        $html = curl_exec($ch);

        if ($html === false) {
            throw new \RuntimeException(
                curl_error($ch)
            );
        }

        file_put_contents(
            __DIR__ . '/../../storage/last-suf-page.html',
            $html
        );

        return $html;
    }

    private function extractInvoiceNumber(string $html): string
    {
        preg_match(
            "/InvoiceNumber\\('([^']+)'\\)/",
            $html,
            $matches
        );

        return $matches[1] ?? '';
    }

    private function extractToken(string $html): string
    {
        preg_match(
            "/Token\\('([^']+)'\\)/",
            $html,
            $matches
        );

        return $matches[1] ?? '';
    }

    private function extractInvoiceDate(string $html): string
    {
        preg_match(
            '/<span id="sdcDateTimeLabel">\s*(.*?)\s*<\/span>/s',
            $html,
            $matches
        );

        return trim($matches[1] ?? '');
    }

    private function extractCounterNumber(string $html): string
    {
        preg_match(
            '/<span id="totalCounterLabel">\s*(.*?)\s*<\/span>/s',
            $html,
            $matches
        );

        return trim($matches[1] ?? '');
    }

    private function fetchSpecifications(
        string $invoiceNumber,
        string $token,
        string $sourceUrl
    ): array {

        $command =
            "curl 'https://suf.purs.gov.rs/specifications' "
            . "-H 'accept: */*' "
            . "-H 'content-type: application/x-www-form-urlencoded; charset=UTF-8' "
            . "-H 'origin: https://suf.purs.gov.rs' "
            . "-H 'referer: https://suf.purs.gov.rs/' "
            . "-H 'x-requested-with: XMLHttpRequest' "
            . "--data-raw "
            . escapeshellarg(
                http_build_query([
                    'invoiceNumber' => $invoiceNumber,
                    'token' => $token,
                ])
            );

        file_put_contents(
            __DIR__ . '/../../storage/debug-command.log',
            $command
        );

        $response = shell_exec($command);


        file_put_contents(
            __DIR__ . '/../../storage/debug-response.log',
            date('Y-m-d H:i:s')
            . PHP_EOL
            . $response
            . PHP_EOL
            . str_repeat('-', 50)
            . PHP_EOL,
            FILE_APPEND
        );


        return json_decode($response, true);
    }
}