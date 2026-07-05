<?php

error_reporting(E_ALL);
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');

require __DIR__ . '/../vendor/autoload.php';

use Invoice\Services\SufInvoiceService;
use Invoice\Services\SupplierInvoiceStorageService;

$url = $_POST['url'] ?? '';

$result = null;
$savedPath = null;
$error = null;

if ($url) {
    try {
        $sufService = new SufInvoiceService();
        $storageService = new SupplierInvoiceStorageService();

        $result = $sufService->getInvoiceItems($url);

        // DEBUG: Ako želiš da vidiš ceo rezultat pre snimanja, skini komentar.
        // echo '<pre>'; print_r($result); echo '</pre>'; die();

        $savedPath = $storageService->save($result);

    } catch (Throwable $e) {
        $error = $e->getMessage();

        // DEBUG: Ako želiš kompletan stack trace, skini komentar.
        // echo '<pre>'; print_r($e); echo '</pre>'; die();
    }
}

?>
<!doctype html>
<html lang="sr">
<head>
    <meta charset="UTF-8">
    <title>Supplier Invoice Import</title>
</head>
<body>

<h1>Supplier Invoice Import</h1>

<form method="post">
    <label for="url">Nalepi SUF / QR URL:</label>
    <br><br>

    <textarea
            id="url"
            name="url"
            rows="6"
            cols="120"
    ><?= htmlspecialchars($url) ?></textarea>

    <br><br>

    <button type="submit">
        Preuzmi i snimi račun
    </button>
</form>

<?php if ($error): ?>
    <h2>Greška</h2>
    <pre><?= htmlspecialchars($error) ?></pre>
<?php endif; ?>

<?php if ($savedPath): ?>
    <h2>Račun je snimljen</h2>
    <p><?= htmlspecialchars($savedPath) ?></p>
<?php endif; ?>

<?php if ($result): ?>
    <h2>Preuzeti podaci</h2>

    <pre><?= htmlspecialchars(json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) ?></pre>
<?php endif; ?>

</body>
</html>