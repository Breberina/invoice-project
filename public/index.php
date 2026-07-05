<?php

error_reporting(E_ALL);
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');

require __DIR__ . '/../vendor/autoload.php';

use Invoice\Parsers\SalesJsonParser;
use Invoice\Services\ProductAliasService;
use Invoice\Services\ProductCodeService;
use Invoice\Services\GoogleSheetsExportService;

$parser = new SalesJsonParser();


$month = $_GET['month'] ?? date('Y-m');

$salesFile = __DIR__ . '/../storage/sales/sales-' . $month . '.json';

if (!file_exists($salesFile)) {
    die('Sales file not found: ' . htmlspecialchars($salesFile) . 'Dodajte ?month=2026-01 npr http://localhost:8000/?month=2026-06' );
}

$invoices = $parser->parse($salesFile);

$aliasService = new ProductAliasService(
        __DIR__ . '/../storage/product-aliases.json'
);

$productCodeService = new ProductCodeService(
        __DIR__ . '/../storage/product-codes.json',
        $aliasService
);

$exportService = new GoogleSheetsExportService();

$html = $exportService->generate(
        $invoices,
        $productCodeService
);

$missingProducts = $productCodeService->getMissingProducts();

?>
<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="UTF-8">
    <title>Google Sheets Export</title>

    <style>

        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            margin-bottom: 30px;
        }

        th {
            background: #efefef;
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: 6px;
        }

        .toolbar {
            margin-bottom: 20px;
        }

        button {
            padding: 10px 15px;
            cursor: pointer;
        }

        .missing-products {
            margin-top: 40px;
            background: #fff3cd;
            border: 1px solid #ffeeba;
            padding: 15px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            table-layout: fixed;
            margin-bottom: 30px;
        }

        th:nth-child(1),
        td:nth-child(1) {
            width: 40px;
        }

        th:nth-child(2),
        td:nth-child(2) {
            width: 120px;
        }

        th:nth-child(3),
        td:nth-child(3) {
            width: 150px;
        }

        th:nth-child(4),
        td:nth-child(4) {
            width: 350px;
        }

        th:nth-child(5),
        td:nth-child(5) {
            width: 80px;
        }

        th:nth-child(6),
        td:nth-child(6) {
            width: 60px;
        }

        th:nth-child(7),
        td:nth-child(7) {
            width: 80px;
        }

        th:nth-child(8),
        td:nth-child(8) {
            width: 100px;
        }

        th:nth-child(9),
        td:nth-child(9) {
            width: 120px;
        }

    </style>
</head>
<body>

<div class="toolbar">
    <button onclick="copyTables()">
        Copy for Google Sheets
    </button>
</div>

<?= $html ?>

<?php if (!empty($missingProducts)): ?>

    <div class="missing-products">

        <h2>Proizvodi bez šifre</h2>

        <ul>
            <?php foreach ($missingProducts as $product): ?>
                <li><?= htmlspecialchars($product) ?></li>
            <?php endforeach; ?>
        </ul>

    </div>

<?php endif; ?>

<script>

    function copyTables()
    {
        navigator.clipboard.writeText(
            document.body.innerText
        );

        alert('Copied');
    }

</script>

</body>
</html>