<?php
    $sale  = $creditNote->sale;
    $lines = [];
    foreach ($sale?->saleItems ?? [] as $l)       $lines[] = [$l->product->name ?? '—', $l->quantity, $l->unit_price, $l->total_price];
    foreach ($sale?->saleConfections ?? [] as $l) $lines[] = [($l->confection->name ?? '—') . ' (confection)', $l->quantity, $l->unit_price, $l->total_price];
    foreach ($sale?->saleServices ?? [] as $l)    $lines[] = [($l->service->name ?? '—') . ' (service)', 1, $l->price, $l->price];
    $fmt = fn ($v) => number_format((float) $v, 0, ',', ' ');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
<title>Facture d'avoir <?php echo e($creditNote->number); ?></title>
<style>
    @page { size: A4 portrait; margin: 14mm; }
    body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #2d2d2d; }
    table { width: 100%; border-collapse: collapse; }
    .head td { vertical-align: top; }
    .brand { font-size: 13px; font-weight: bold; }
    .title { font-size: 18px; font-weight: bold; color: #A32D2D; }
    .box { border: 1px solid #e3dcf5; border-radius: 6px; padding: 8px 10px; margin-top: 12px; }
    .label { color: #8a7aa8; font-size: 9px; text-transform: uppercase; }
    .lines th { background: #6B46C1; color: #fff; padding: 6px; text-align: left; font-size: 9px; }
    .lines td { padding: 6px; border-bottom: 1px solid #f0ebff; }
    .right { text-align: right; }
    .total td { font-weight: bold; font-size: 12px; border-top: 2px solid #A32D2D; padding-top: 8px; }
    .reason { background: #FCEBEB; border-left: 3px solid #A32D2D; padding: 8px 10px; margin-top: 12px; }
    .foot { margin-top: 28px; font-size: 9px; color: #8a7aa8; }
</style>
</head>
<body>

<table class="head">
    <tr>
        <td style="width:18%;"><img src="data:image/jpeg;base64,<?php echo e($logo); ?>" style="height:60px;"></td>
        <td>
            <div class="brand">ILYKEN</div>
            <?php echo e($creditNote->branch->name ?? 'Niamey'); ?><br>
            +227 88 26 71 96<br>
            NIF : 152468/P<br>
            RCCM : NE-NIM-01-2025-A10-04889
        </td>
        <td class="right">
            <div class="title">FACTURE D'AVOIR</div>
            <strong><?php echo e($creditNote->number); ?></strong><br>
            Émis le <?php echo e($creditNote->created_at->format('d/m/Y H:i')); ?><br>
            Annule la facture <strong><?php echo e($creditNote->invoice->invoice_number ?? '—'); ?></strong>
            du <?php echo e($creditNote->invoice ? \Carbon\Carbon::parse($creditNote->invoice->issued_at)->format('d/m/Y') : '—'); ?>

        </td>
    </tr>
</table>

<table style="margin-top:6px;">
    <tr>
        <td style="width:50%;padding-right:6px;">
            <div class="box">
                <div class="label">Client</div>
                <strong><?php echo e($creditNote->client->name ?? $creditNote->invoice->client_name ?? 'Client'); ?></strong><br>
                <?php echo e($creditNote->client->phone ?? $creditNote->invoice->client_phone ?? ''); ?>

            </div>
        </td>
        <td style="width:50%;padding-left:6px;">
            <div class="box">
                <div class="label">Traçabilité</div>
                Annulé par : <strong><?php echo e($creditNote->user->name ?? '—'); ?></strong><br>
                Remboursement : <?php echo e(\App\Support\PaymentMethod::label($creditNote->payment_method)); ?><br>
                Remise en stock : <?php echo e($creditNote->restocked ? 'oui' : 'non'); ?>

            </div>
        </td>
    </tr>
</table>

<div class="reason">
    <div class="label">Motif de l'annulation</div>
    <?php echo e($creditNote->reason); ?>

</div>

<table class="lines" style="margin-top:14px;">
    <thead>
        <tr><th>Désignation</th><th class="right">Qté</th><th class="right">Prix unitaire</th><th class="right">Total</th></tr>
    </thead>
    <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $lines; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$name, $qty, $unit, $total]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><?php echo e($name); ?></td>
                <td class="right"><?php echo e($qty); ?></td>
                <td class="right">- <?php echo e($fmt($unit)); ?></td>
                <td class="right">- <?php echo e($fmt($total)); ?></td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="4">Détail de la vente indisponible.</td></tr>
        <?php endif; ?>
        <?php if(($creditNote->invoice->discount_amount ?? 0) > 0): ?>
            <tr><td colspan="3" class="right">Remise d'origine</td><td class="right">+ <?php echo e($fmt($creditNote->invoice->discount_amount)); ?></td></tr>
        <?php endif; ?>
        <tr class="total">
            <td colspan="3" class="right">MONTANT DE L'AVOIR</td>
            <td class="right" style="color:#A32D2D;">- <?php echo e($fmt($creditNote->amount)); ?> FCFA</td>
        </tr>
    </tbody>
</table>

<div class="foot">
    Ce document annule et remplace la facture <?php echo e($creditNote->invoice->invoice_number ?? ''); ?>.
    Le montant ci-dessus n'est plus comptabilisé dans le chiffre d'affaires.
</div>

</body>
</html>
<?php /**PATH /Users/bkassoua/projets/ily_prod/resources/views/facturation/avoir.blade.php ENDPATH**/ ?>