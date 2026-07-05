<?php

namespace Invoice\Services;

class SupplierInvoiceReportService
{
    public function getRows(): array
    {
        $files = glob(
            __DIR__ . '/../../storage/supplier-invoices/*/*.json'
        );

        $rows = [];

        foreach ($files as $file) {

            $invoice = json_decode(
                file_get_contents($file),
                true
            );

            if (!$invoice) {
                continue;
            }

            foreach ($invoice['items'] as $item) {

                $rows[] = [
                    'invoice_number' => $invoice['counterNumber'] ?? '',
                    'date' => $invoice['invoiceDate'] ?? '',

                    'name' => $item['name'] ?? '',
                    'quantity' => $item['quantity'] ?? 0,

                    'price' => $item['unitPrice'] ?? 0,
                    'value' => $item['total'] ?? 0,

                    'tax_base' => $item['taxBaseAmount'] ?? 0,
                    'tax' => $item['vatAmount'] ?? 0,
                ];
            }
        }

        return $rows;
    }

    public function getInvoices(?string $month = null): array
    {
        $month = $month ?: date('Y-m');

        $files = glob(
            __DIR__ . '/../../storage/supplier-invoices/' . $month . '/*.json'
        );

        $invoices = [];

        foreach ($files as $file) {

            $invoice = json_decode(
                file_get_contents($file),
                true
            );

            if (!$invoice) {
                continue;
            }

            $invoices[] = $invoice;
        }

        return $invoices;
    }
}