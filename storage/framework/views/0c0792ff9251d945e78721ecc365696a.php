<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
<title>Facture <?php echo e($invoice->invoice_number); ?></title>

<style>

/* ===== A4 ===== */
@page {
    size: A4 portrait;
    margin: 10mm;
}

body {
    font-family: DejaVu Sans, sans-serif;
    font-size: 9px;
    color: #2d2d2d;
}

/* ===== PAGE ===== */
.page {
    width: 100%;
}

/* ===== RECEIPT ===== */
.receipt {
    height: 120mm;
    padding: 6mm;
    box-sizing: border-box;
    overflow: hidden;
    border: 1px solid #eee;
    border-radius: 6px;
}

/* ===== SEPARATOR ===== */
.separator {
    height: 5mm;
    border-top: 2px dashed #6B46C1;
    text-align: center;
    font-size: 9px;
    color: #6B46C1;
}

/* ===== HEADER ===== */
.header {
    background: #fff;
    color: #000000;
    padding: 5px;
    border-radius: 4px;
}

.header table {
    width: 100%;
}

.logo {
    font-size: 12px;
    font-weight: bold;
}

.right {
    text-align: right;
}

.legal-ids {
    font-size: 7px;
    color: #555;
}

/* ===== INFO ===== */
.info {
    margin: 4px 0;
    font-size: 8px;
    color: #6B46C1;
}

.info table {
    width: 100%;
}

.client-block {
    font-size: 8px;
    color: #2d2d2d;
    margin: 2px 0 3px 0;
    padding: 3px 5px;
    background: #f9f7ff;
    border-left: 2px solid #6B46C1;
    border-radius: 2px;
}

.client-block .client-name {
    font-weight: bold;
    color: #4a2e9e;
}

.client-block .client-phone {
    color: #7a6aaa;
}

/* ===== TABLE ===== */
.items-table {
    width: 100%;
    border-collapse: collapse;
    table-layout: fixed;
}

.items-table th {
    background: #f9f9f9;
    color: #000000;
    padding: 3px;
    font-size: 8px;
}

.items-table td {
    padding: 3px;
    border-bottom: 1px solid #eee;
    font-size: 8px;
}

.items-table tr:nth-child(even) {
    background: #f9f7ff;
}

.items-table th:nth-child(1) { width: 50%; }
.items-table th:nth-child(2) { width: 10%; text-align: center; }
.items-table th:nth-child(3) { width: 20%; text-align: right; }
.items-table th:nth-child(4) { width: 20%; text-align: right; }

.items-table td:nth-child(2) { text-align: center; }
.items-table td:nth-child(3),
.items-table td:nth-child(4) { text-align: right; }

/* ===== TOTAL ===== */
.totals {
    margin-top: 4px;
}

.totals table {
    width: 60%;
    margin-left: auto;
}

.totals td {
    padding: 3px;
}

.total-discount td {
    color: #A32D2D;
}

.total-final {
    background: #f9f9f9;
    color: #000000;
    font-weight: bold;
}

/* ===== FOOTER ===== */
.footer {
    text-align: center;
    font-size: 8px;
    margin-top: 4px;
    color: #6B46C1;
}

</style>
</head>

<body> 

<div class="page">

    <!-- ================= REÇU 1 — COPIE CLIENT ================= -->
    <div class="receipt">

        <div style="text-align:right; color:#6B46C1;">Copie client</div>

        <div class="header">
            <table>
                <tr>
                    <td style="width: 20%; text-align: left; border: none;">
                        <img src="data:image/jpeg;base64,<?php echo e($logo); ?>" style="height:60px;">
                    </td>
                    <td>
                        <div class="logo">ILYKEN</div>
                        Niamey<br>
                        +227 88 26 71 96<br>
                        NIF : 152468/P<br>
                        RCCM : NE-NIM-01-2025-A10-04889
                    </td>
                    <td class="right">
                        <strong>FACTURE</strong><br>
                        <?php echo e($invoice->invoice_number); ?><br>
                        <?php echo e(\Carbon\Carbon::parse($invoice->issued_at)->format('d/m/Y H:i')); ?><br>
                        <strong>Caissier</strong>
                        <?php echo e($invoice->sale->user ? ' - ' . $invoice->sale->user->name : ''); ?>

                    </td>
                </tr>
            </table>
        </div>

        
        <?php if($invoice->sale->client): ?>
        <div class="client-block">
            <span class="client-name"><?php echo e($invoice->sale->client->name); ?></span>
            <?php if($invoice->sale->client->phone): ?>
                &nbsp;·&nbsp;<span class="client-phone"><?php echo e($invoice->sale->client->phone); ?></span>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <div class="info">
            <table>
                <tr>
                    <td>Vente #<?php echo e($invoice->sale_id); ?></td>
                    <td class="right">
                        <?php
                            $payLabels = [
                                'cash'          => 'Espèces',
                                'amana'         => 'Amana',
                                'nita'          => 'Nita',
                                'western_union' => 'Western Union',
                                'moneygram'     => 'MoneyGram',
                                'wave'          => 'Wave',
                            ];
                        ?>
                        <?php echo e($payLabels[$invoice->sale->payment_method ?? 'cash'] ?? $invoice->sale->payment_method); ?>

                    </td>
                </tr>
            </table>
        </div>

        <table class="items-table">
            <thead>
                <tr>
                    <th>Désignation</th>
                    <th>Qté</th>
                    <th>PU</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>

            <?php $__currentLoopData = $invoice->sale->saleItems ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e($item->product->name ?? '-'); ?></td>
                <td><?php echo e($item->quantity); ?></td>
                <td><?php echo e(number_format($item->unit_price, 0, ',', ' ')); ?></td>
                <td><?php echo e(number_format($item->total_price, 0, ',', ' ')); ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            <?php $__currentLoopData = $invoice->sale->saleServices ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $svc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e($svc->service->name ?? '-'); ?> <?php echo e($svc->service->type ?? ''); ?></td>
                <td>1</td>
                <td><?php echo e(number_format($svc->price, 0, ',', ' ')); ?></td>
                <td><?php echo e(number_format($svc->price, 0, ',', ' ')); ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            <?php $__currentLoopData = $invoice->sale->saleConfections ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e($sc->confection->name ?? '-'); ?></td>
                <td><?php echo e($sc->quantity); ?></td>
                <td><?php echo e(number_format($sc->unit_price, 0, ',', ' ')); ?></td>
                <td><?php echo e(number_format($sc->total_price, 0, ',', ' ')); ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            </tbody>
        </table>

        <div class="totals">
            <table>
                <tr>
                    <td>Sous-total</td>
                    <td class="right"><?php echo e(number_format($invoice->subtotal, 0, ',', ' ')); ?> FCFA</td>
                </tr>
                <?php if($invoice->discount_amount > 0): ?>
                <tr class="total-discount">
                    <td>
                        Remise
                        <?php if($invoice->sale->discount_type === 'percentage'): ?>
                            (<?php echo e(rtrim(rtrim(number_format($invoice->sale->discount_value, 2), '0'), '.')); ?>%)
                        <?php elseif($invoice->sale->discount_type === 'fixed'): ?>
                            (montant fixe)
                        <?php endif; ?>
                    </td>
                    <td class="right">- <?php echo e(number_format($invoice->discount_amount, 0, ',', ' ')); ?> FCFA</td>
                </tr>
                <?php endif; ?>
                <tr class="total-final">
                    <td>A payer</td>
                    <td class="right"><?php echo e(number_format($invoice->total_amount, 0, ',', ' ')); ?> FCFA</td>
                </tr>
            </table>
        </div>

        <div class="footer">
            Merci pour votre confiance
        </div>

    </div>

    <!-- ================= SEPARATEUR ================= -->
    <div class="separator">✂ ✂ ✂</div>

    <!-- ================= REÇU 2 — COPIE CAISSE ================= -->
    <div class="receipt">

        <div style="text-align:right; color:#6B46C1;">Copie caisse</div>

        <div class="header">
            <table>
                <tr>
                    <td style="width: 20%; text-align: left; border: none;">
                        <img src="data:image/jpeg;base64,<?php echo e($logo); ?>" style="height: 60px;">
                    </td>
                    <td>
                        <div class="logo">ILYKEN</div>
                        Niamey<br>
                        +227 88 26 71 96<br>
                        NIF : 152468/P<br>
                        RCCM : NE-NIM-01-2025-A10-04889
                    </td>
                    <td class="right">
                        <strong>FACTURE</strong><br>
                        <?php echo e($invoice->invoice_number); ?><br>
                        <?php echo e(\Carbon\Carbon::parse($invoice->issued_at)->format('d/m/Y H:i')); ?><br>
                        <strong>Caissier</strong>
                        <?php echo e($invoice->sale->user ? ' - ' . $invoice->sale->user->name : ''); ?>

                    </td>
                </tr>
            </table>
        </div>

        
        <?php if($invoice->sale->client): ?>
        <div class="client-block">
            <span class="client-name"><?php echo e($invoice->sale->client->name); ?></span>
            <?php if($invoice->sale->client->phone): ?>
                &nbsp;·&nbsp;<span class="client-phone"><?php echo e($invoice->sale->client->phone); ?></span>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <div class="info">
            <table>
                <tr>
                    <td>Vente #<?php echo e($invoice->sale_id); ?></td>
                    <td class="right">
                        <?php
                            $payLabels = [
                                'cash'          => 'Espèces',
                                'amana'         => 'Amana',
                                'nita'          => 'Nita',
                                'western_union' => 'Western Union',
                                'moneygram'     => 'MoneyGram',
                                'wave'          => 'Wave',
                            ];
                        ?>
                        <?php echo e($payLabels[$invoice->sale->payment_method ?? 'cash'] ?? $invoice->sale->payment_method); ?>

                    </td>
                </tr>
            </table>
        </div>

        <table class="items-table">
            <thead>
                <tr>
                    <th>Désignation</th>
                    <th>Qté</th>
                    <th>PU</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>

            <?php $__currentLoopData = $invoice->sale->saleItems ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e($item->product->name ?? '-'); ?></td>
                <td><?php echo e($item->quantity); ?></td>
                <td><?php echo e(number_format($item->unit_price, 0, ',', ' ')); ?></td>
                <td><?php echo e(number_format($item->total_price, 0, ',', ' ')); ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            <?php $__currentLoopData = $invoice->sale->saleServices ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $svc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e($svc->service->name ?? '-'); ?></td>
                <td>1</td>
                <td><?php echo e(number_format($svc->price, 0, ',', ' ')); ?></td>
                <td><?php echo e(number_format($svc->price, 0, ',', ' ')); ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            <?php $__currentLoopData = $invoice->sale->saleConfections ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e($sc->confection->name ?? '-'); ?></td>
                <td><?php echo e($sc->quantity); ?></td>
                <td><?php echo e(number_format($sc->unit_price, 0, ',', ' ')); ?></td>
                <td><?php echo e(number_format($sc->total_price, 0, ',', ' ')); ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            </tbody>
        </table>

        <div class="totals">
            <table>
                <tr>
                    <td>Sous-total</td>
                    <td class="right"><?php echo e(number_format($invoice->subtotal, 0, ',', ' ')); ?> FCFA</td>
                </tr>
                <?php if($invoice->discount_amount > 0): ?>
                <tr class="total-discount">
                    <td>
                        Remise
                        <?php if($invoice->sale->discount_type === 'percentage'): ?>
                            (<?php echo e(rtrim(rtrim(number_format($invoice->sale->discount_value, 2), '0'), '.')); ?>%)
                        <?php elseif($invoice->sale->discount_type === 'fixed'): ?>
                            (montant fixe)
                        <?php endif; ?>
                    </td>
                    <td class="right">- <?php echo e(number_format($invoice->discount_amount, 0, ',', ' ')); ?> FCFA</td>
                </tr>
                <?php endif; ?>
                <tr class="total-final">
                    <td>A payer</td>
                    <td class="right"><?php echo e(number_format($invoice->total_amount, 0, ',', ' ')); ?> FCFA</td>
                </tr>
            </table>
        </div>

        <div class="footer">
            Copie interne
        </div>

    </div>

</div>

</body>
</html><?php /**PATH /home/u469701317/domains/ilyken.com/public_html/resources/views/facturation/pdf.blade.php ENDPATH**/ ?>