<?php

namespace Invoice\Services;

class SupplierGoogleSheetsExportService
{
    public function generate(
        array $invoices,
        ProductCodeService $productCodeService
    ): string {


        ob_start();

        $monthlyTotal = 0;
        $monthlyTaxBase = 0;
        $monthlyTax = 0;

        foreach ($invoices as $invoice) {

            ?>
            <table>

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
                    <th>Osnovica za porez</th>
                    <th>Porez</th>
                    <th>Nap</th>
                </tr>
                </thead>

                <tbody>

                <?php

                $rb = 1;
                $invoiceTotal = 0;

                foreach ($invoice['items'] as $item) {

                    $invoiceTotal = 0;
                    $invoiceTaxBase = 0;
                    $invoiceTax = 0;

                    $invoiceTotal += $item['total'];
                    $invoiceTaxBase += $item['taxBaseAmount'];
                    $invoiceTax += $item['vatAmount'];

                    $monthlyTotal += $item['total'];
                    $monthlyTaxBase += $item['taxBaseAmount'];
                    $monthlyTax += $item['vatAmount'];

                    $invoiceTotal += $item['total'];

                    ?>

                    <tr>
                        <td><?= $rb++ ?></td>

                        <td><?= htmlspecialchars($invoice['counterNumber']) ?></td>

                        <td><?= htmlspecialchars($invoice['invoiceDate']) ?></td>

                        <td><?= htmlspecialchars($item['name']) ?></td>

                        <td>
                            <?= htmlspecialchars(
                                $productCodeService->getCode(
                                    $item['name']
                                )
                            ) ?>
                        </td>

                        <td><?= $item['quantity'] ?></td>

                        <td><?= $item['unitPrice'] ?></td>

                        <td><?= $item['total'] ?></td>

                        <td><?= $item['taxBaseAmount'] ?></td>

                        <td><?= $item['vatAmount'] ?></td>

                        <td></td>
                    </tr>

                    <?php
                }
                ?>

                <tr>
                    <td colspan="6"></td>

                    <td>
                        <strong>Ukupno</strong>
                    </td>

                    <td>
                        <strong><?= number_format($invoiceTotal, 2, ',', '.') ?></strong>
                    </td>

                    <td>
                        <strong><?= number_format($invoiceTaxBase, 2, ',', '.') ?></strong>
                    </td>

                    <td>
                        <strong><?= number_format($invoiceTax, 2, ',', '.') ?></strong>
                    </td>

                    <td></td>
                </tr>

                </tbody>

            </table>

            <br><br>

            <?php
        }

        ?>

        <br><br><br>

        <table>

            <tr>
                <td colspan="8">
                    <strong>Ukupno mesec:</strong>
                </td>

                <td>
                    <strong>
                        <?= number_format($monthlyTotal, 2, ',', '.') ?>
                    </strong>
                </td>
            </tr>

            <tr>
                <td colspan="8">
                    <strong>Ukupno osnovica:</strong>
                </td>

                <td>
                    <strong>
                        <?= number_format($monthlyTaxBase, 2, ',', '.') ?>
                    </strong>
                </td>
            </tr>

            <tr>
                <td colspan="8">
                    <strong>Ukupno porez:</strong>
                </td>

                <td>
                    <strong>
                        <?= number_format($monthlyTax, 2, ',', '.') ?>
                    </strong>
                </td>
            </tr>

        </table>

        <?php
        return ob_get_clean();
    }
}