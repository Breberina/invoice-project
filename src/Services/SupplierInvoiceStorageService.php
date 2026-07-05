<?php

namespace Invoice\Services;

class SupplierInvoiceStorageService
{
    public function save(array $invoiceData): string
    {
        $invoiceNumber = $invoiceData['invoiceNumber'] ?? null;

        if (!$invoiceNumber) {
            throw new \RuntimeException('Invoice number is missing.');
        }

        $monthFolder = $this->resolveMonthFolder(
            $invoiceData['invoiceDate'] ?? ''
        );

        $directory = __DIR__ . '/../../storage/supplier-invoices/' . $monthFolder;

        if (!is_dir($directory)) {
            mkdir($directory, 0777, true);
        }

        $safeInvoiceNumber = str_replace(
            ['/', '\\', ':', '*', '?', '"', '<', '>', '|'],
            '-',
            $invoiceNumber
        );

        $filePath = $directory . '/' . $safeInvoiceNumber . '.json';

        if (file_exists($filePath)) {

            $existingInvoice = json_decode(
                file_get_contents($filePath),
                true
            );

            $existingSuccess =
                ($existingInvoice['rawResponse']['success'] ?? false) === true;

            $newSuccess =
                ($invoiceData['rawResponse']['success'] ?? false) === true;

            // DEBUG:
            // echo "Existing: " . ($existingSuccess ? 'true' : 'false');
            // echo " New: " . ($newSuccess ? 'true' : 'false');

            // Ako je postojeći račun dobar, a novi nije,
            // zadržavamo postojeći.
            if ($existingSuccess && !$newSuccess) {
                return $filePath;
            }

            // U svim ostalim slučajevima nastavljamo i pregazimo fajl.
        }

        file_put_contents(
            $filePath,
            json_encode(
                $invoiceData,
                JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
            )
        );

        // DEBUG: Ako želiš da vidiš gde je fajl snimljen, skini komentar ispod.
        // echo 'Saved invoice to: ' . $filePath;

        return $filePath;
    }

    private function resolveMonthFolder(string $invoiceDate): string
    {
        if (!$invoiceDate) {
            return date('Y-m');
        }

        if (preg_match('/(\d{1,2})\.(\d{1,2})\.(\d{4})/', $invoiceDate, $matches)) {
            $month = str_pad($matches[2], 2, '0', STR_PAD_LEFT);
            $year = $matches[3];

            return $year . '-' . $month;
        }

        // DEBUG: Ako datum nije prepoznat, koristi trenutni mesec.
        // file_put_contents(__DIR__ . '/../../storage/date-parse-errors.log', $invoiceDate . PHP_EOL, FILE_APPEND);

        return date('Y-m');
    }
}