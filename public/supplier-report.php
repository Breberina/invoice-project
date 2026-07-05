<?php

error_reporting(E_ALL);
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');

require __DIR__ . '/../vendor/autoload.php';

use Invoice\Services\ProductAliasService;
use Invoice\Services\ProductCodeService;
use Invoice\Services\SupplierGoogleSheetsExportService;
use Invoice\Services\SupplierInvoiceReportService;

$month = $_GET['month'] ?? date('Y-m');

$reportService = new SupplierInvoiceReportService();
$invoices = $reportService->getInvoices($month);

$aliasService = new ProductAliasService(
    __DIR__ . '/../storage/product-aliases.json'
);

$productCodeService = new ProductCodeService(
    __DIR__ . '/../storage/product-codes.json',
    $aliasService
);

$exportService = new SupplierGoogleSheetsExportService();

$html = $exportService->generate(
    $invoices,
    $productCodeService
);

?>
<!doctype html>
<html lang="sr">
<head>
    <meta charset="UTF-8">
    <title>Supplier Report</title>

    <style>
        body {
            margin: 0;
            background: #f5f7fb;
            color: #1f2937;
            font-family: Arial, sans-serif;
        }

        .page {
            padding: 32px;
        }

        .header {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            padding: 22px 26px;
            margin-bottom: 24px;
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.06);
        }

        .header h1 {
            margin: 0 0 8px;
            font-size: 26px;
        }

        .header p {
            margin: 0;
            color: #6b7280;
        }

        .toolbar {
            margin-top: 18px;
            display: flex;
            gap: 12px;
            align-items: center;
        }

        button {
            border: 0;
            border-radius: 8px;
            background: #2563eb;
            color: white;
            padding: 10px 16px;
            font-weight: 700;
            cursor: pointer;
        }

        button:hover {
            background: #1d4ed8;
        }

        .report-wrap {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            padding: 18px;
            overflow-x: auto;
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.06);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            margin-bottom: 28px;
            font-size: 13px;
        }

        th,
        td {
            border: 1px solid #d1d5db;
            padding: 7px 8px;
            vertical-align: top;
        }

        th {
            background: #eef2ff;
            color: #111827;
            font-weight: 700;
            text-align: left;
        }

        td {
            background: #ffffff;
        }

        tr:nth-child(even) td {
            background: #fafafa;
        }

        th:nth-child(1),
        td:nth-child(1) {
            width: 42px;
            text-align: center;
        }

        th:nth-child(2),
        td:nth-child(2) {
            width: 95px;
        }

        th:nth-child(3),
        td:nth-child(3) {
            width: 145px;
        }

        th:nth-child(4),
        td:nth-child(4) {
            width: 260px;
            word-break: break-word;
        }

        th:nth-child(5),
        td:nth-child(5) {
            width: 75px;
        }

        th:nth-child(6),
        td:nth-child(6) {
            width: 55px;
            text-align: right;
        }

        th:nth-child(7),
        td:nth-child(7),
        th:nth-child(8),
        td:nth-child(8),
        th:nth-child(9),
        td:nth-child(9),
        th:nth-child(10),
        td:nth-child(10) {
            width: 105px;
            text-align: right;
        }

        th:nth-child(11),
        td:nth-child(11) {
            width: 120px;
        }

        strong {
            font-weight: 800;
        }

        .empty {
            background: #fff7ed;
            border: 1px solid #fed7aa;
            color: #9a3412;
            border-radius: 12px;
            padding: 18px;
        }

        @media print {
            body {
                background: white;
            }

            .header,
            .report-wrap {
                box-shadow: none;
            }

            .toolbar {
                display: none;
            }
        }
    </style>
</head>
<body>

<div class="page">

    <div class="header">
        <h1>Supplier Report</h1>
        <p>Izveštaj dobavljačkih fiskalnih računa za kopiranje u Google Sheets.</p>

        <div class="toolbar">
            <button onclick="copyReport()">Copy for Google Sheets</button>
            <span>Mesec: <?= htmlspecialchars($month) ?></span>
            <span>Broj učitanih računa: <?= count($invoices) ?></span>
        </div>
    </div>

    <?php if (empty($invoices)): ?>

        <div class="empty">
            Nema snimljenih dobavljačkih računa. Posto citamo racune za prethodni mesec onda u url dodajte http://localhost:8000/supplier-report.php?month=2026-04
        </div>

    <?php else: ?>

        <div class="report-wrap" id="report">
            <?= $html ?>
        </div>

    <?php endif; ?>

</div>

<script>
    function copyReport()
    {
        const report = document.getElementById('report');

        if (!report) {
            alert('Nema podataka za kopiranje.');
            return;
        }

        navigator.clipboard.writeText(report.innerText);

        alert('Kopirano za Google Sheets.');
    }
</script>

</body>
</html>