<?php

namespace Invoice\Services;

class GoogleSheetsExportService
{
    public function generate(array $invoices, ProductCodeService $productCodeService): string
    {
        ob_start();

        $monthlyTotal = 0;
        $monthlyTax = 0;

        foreach ($invoices as $invoice) {

                $note = '';

                $monthlyTotal += (float)$invoice['TotalAmount'];
                foreach ($invoice['TaxItems'] ?? [] as $taxItem) {
                    $monthlyTax += (float)$taxItem['Amount'];
                }


                foreach ($invoice['Payments'] ?? [] as $payment) {

                    if (($payment['Type'] ?? '') === 'Пренос на рачун') {
                        $note = 'Faktura';
                        break;
                    }

                    if (($payment['Type'] ?? '') === 'Друго безготовинско плаћање') {
                        $note = 'Posta';
                        break;
                    }


                }
            ?>
            <table border="1" cellspacing="0" cellpadding="4">
                <thead>
                <tr>
                    <th>Rb</th>
                    <th>Broj racuna</th>
                    <th>Datum</th>
                    <th>Naziv</th>
                    <th>Sifra</th>
                    <th>Kol</th>
                    <th>Cena</th>
                    <th>Vrednost</th>
                    <th>Nap</th>
                </tr>
                </thead>

                <tbody>

                <?php
                $rb = 1;

                foreach ($invoice['Items'] as $item) {

                    $code = $productCodeService->getCode($item['Name']);
                    ?>

                    <tr>
                        <td><?= $rb++ ?></td>

                        <td><?= htmlspecialchars($invoice['InvoiceCounter']) ?></td>

                        <td><?= htmlspecialchars($invoice['DateAndTimeOfPos']) ?></td>

                        <td><?= htmlspecialchars($item['Name']) ?></td>

                        <td><?= htmlspecialchars($code) ?></td>

                        <td><?= $item['Quantity'] ?></td>

                        <td><?= round($item['UnitPrice']) ?></td>

                        <td><?= round($item['TotalAmount']) ?></td>

                        <td><?= $note ?></td>
                    </tr>

                <?php } ?>

                <tr>
                    <td colspan="6"></td>

                    <td>
                        <strong>Ukupno</strong>
                    </td>

                    <td>
                        <strong><?= round($invoice['TotalAmount']) ?></strong>
                    </td>

                    <td></td>
                </tr>

                </tbody>
            </table>

            <br><br>

            <?php
        }
        $monthlyBase = $monthlyTotal - $monthlyTax;
        ?>

        <hr style="margin-top:40px;">

        <table border="1" cellspacing="0" cellpadding="4" style="width:500px;">
            <tbody>
            <tr>
                <td><strong>Ukupno promet</strong></td>
                <td><strong><?= number_format($monthlyTotal, 2, ',', '.') ?></strong></td>
            </tr>

            <tr>
                <td><strong>Ukupno osnovica</strong></td>
                <td><strong><?= number_format($monthlyBase, 2, ',', '.') ?></strong></td>
            </tr>

            <tr>
                <td><strong>Ukupno PDV</strong></td>
                <td><strong><?= number_format($monthlyTax, 2, ',', '.') ?></strong></td>
            </tr>
            </tbody>
        </table>

        <?php
        return ob_get_clean();
    }
}