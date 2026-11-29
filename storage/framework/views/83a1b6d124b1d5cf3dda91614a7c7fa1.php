<?php $__env->startSection('title', 'Facturation'); ?>

<?php $__env->startSection('content'); ?>

<style>
    :root { --violet: #6B46C1; --violet-light: #EEEDFE; --violet-hover: #5A3AA6; }

    .inv-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px; }
    .kpi-card {
        background: #fff; border-radius: 14px;
        border: 1px solid #e8e4f7; padding: 18px 20px;
        box-shadow: 0 2px 12px rgba(107,70,193,0.06);
    }
    .kpi-label { font-size: 12px; font-weight: 600; color: #9e8fc0; text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 8px; }
    .kpi-value { font-size: 26px; font-weight: 700; color: #2d2d2d; line-height: 1; }
    .kpi-sub   { font-size: 12px; color: #b0a0d0; margin-top: 4px; }

    .section-label {
        font-size: 12px; font-weight: 600; color: #9e8fc0;
        text-transform: uppercase; letter-spacing: .06em; margin-bottom: 10px;
        display: flex; align-items: center; gap: 6px;
    }

    .panel {
        background: #fff; border-radius: 16px;
        border: 1px solid #e8e4f7;
        box-shadow: 0 4px 20px rgba(107,70,193,0.07);
        overflow: hidden; margin-bottom: 24px;
    }
    .panel-header {
        padding: 16px 20px; border-bottom: 1px solid #f0ebff;
        background: #faf8ff; display: flex;
        align-items: center; justify-content: space-between;
        flex-wrap: wrap; gap: 10px;
    }
    .panel-title { font-size: 15px; font-weight: 600; color: #2d2d2d; }

    .toolbar { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
    .toolbar input[type=text] {
        padding: 8px 14px; border: 1px solid #e0d9f7;
        border-radius: 10px; font-size: 13px;
        background: #faf8ff; color: #2d2d2d;
        outline: none; width: 200px; transition: border-color 0.15s;
    }
    .toolbar input:focus { border-color: var(--violet); }
    .toolbar select {
        padding: 8px 12px; border: 1px solid #e0d9f7;
        border-radius: 10px; font-size: 13px;
        background: #faf8ff; color: #2d2d2d; outline: none; cursor: pointer;
    }

    .inv-table { width: 100%; border-collapse: collapse; }
    .inv-table thead tr { background: #f7f4ff; }
    .inv-table th {
        padding: 12px 18px; font-size: 12px; font-weight: 600;
        color: var(--violet); text-transform: uppercase;
        letter-spacing: 0.05em; border-bottom: 1px solid #f0ebff; white-space: nowrap;
    }
    .inv-table td {
        padding: 13px 18px; font-size: 14px; color: #2d2d2d;
        border-bottom: 1px solid #f7f4ff; vertical-align: middle;
    }
    .inv-table tbody tr:last-child td { border-bottom: none; }
    .inv-table tbody tr:hover { background: #faf8ff; cursor: pointer; }

    .badge-pay {
        display: inline-flex; align-items: center; gap: 5px;
        padding: 4px 12px; border-radius: 99px;
        font-size: 12px; font-weight: 600;
    }
    .pay-cash  { background: #EAF3DE; color: #3B6D11; }
    .pay-amana { background: var(--violet-light); color: var(--violet); }
    .pay-nita  { background: #FAEEDA; color: #854F0B; }

    .client-cell-name  { font-weight: 600; font-size: 13px; color: #2d2d2d; }
    .client-cell-phone { font-size: 11px; color: #9e8fc0; margin-top: 2px; }
    .client-anon       { font-size: 12px; color: #c4b5e0; font-style: italic; }

    .action-btns { display: flex; gap: 6px; }
    .btn-icon {
        width: 30px; height: 30px; border-radius: 8px;
        border: 1px solid #e0d9f7; background: #faf8ff;
        cursor: pointer; display: flex; align-items: center; justify-content: center;
        color: #9e8fc0; font-size: 13px; transition: all 0.15s;
        text-decoration: none;
    }
    .btn-icon:hover { background: var(--violet-light); color: var(--violet); border-color: var(--violet); }

    .btn-violet {
        padding: 9px 18px; background: var(--violet);
        color: white; border: none; border-radius: 10px;
        font-size: 13px; font-weight: 600; cursor: pointer;
        display: inline-flex; align-items: center; gap: 7px;
        transition: background 0.15s, transform 0.1s;
    }
    .btn-violet:hover { background: var(--violet-hover); transform: translateY(-1px); }
    .btn-outline-violet {
        padding: 9px 18px; background: transparent;
        color: var(--violet); border: 1.5px solid var(--violet);
        border-radius: 10px; font-size: 13px; font-weight: 600;
        cursor: pointer; display: inline-flex; align-items: center; gap: 7px;
        transition: all 0.15s;
    }
    .btn-outline-violet:hover { background: var(--violet-light); }

    .invoice-preview {
        background: #fff; border-radius: 16px;
        border: 1px solid #e8e4f7; padding: 32px;
        display: none; margin-bottom: 24px;
    }
    .invoice-preview.show { display: block; }
    .inv-logo { font-size: 22px; font-weight: 800; color: var(--violet); letter-spacing: -0.5px; }
    .inv-meta { font-size: 13px; color: #9e8fc0; line-height: 1.7; }
    .inv-items-table { width: 100%; border-collapse: collapse; margin: 20px 0; }
    .inv-items-table th {
        background: #f7f4ff; color: var(--violet);
        padding: 10px 14px; font-size: 13px; font-weight: 600;
        text-transform: uppercase; letter-spacing: 0.04em;
    }
    .inv-items-table td { padding: 10px 14px; font-size: 14px; border-bottom: 1px solid #f7f4ff; }
    .inv-items-table tr:last-child td { border-bottom: none; }
    .inv-total-row { display: flex; justify-content: flex-end; }
    .inv-total-box {
        background: #faf8ff; border-radius: 12px; padding: 16px 24px;
        border: 1px solid #e0d9f7; min-width: 240px;
    }
    .inv-total-line  { display: flex; justify-content: space-between; font-size: 14px; color: #9e8fc0; margin-bottom: 6px; }
    .inv-total-final { display: flex; justify-content: space-between; font-size: 18px; font-weight: 700; color: var(--violet); padding-top: 10px; border-top: 1px solid #e0d9f7; margin-top: 4px; }

    .pv-client-box {
        display: inline-flex; align-items: center; gap: 8px;
        background: #f7f4ff; border: 1px solid #e0d9f7;
        border-radius: 10px; padding: 8px 14px;
        font-size: 13px; margin-bottom: 16px;
    }
    .pv-client-icon  { color: var(--violet); font-size: 14px; }
    .pv-client-name  { font-weight: 700; color: #2d2d2d; }
    .pv-client-phone { color: #9e8fc0; margin-left: 6px; font-size: 12px; }

    .modal-content { border-radius: 16px; border: none; }
    .modal-header-violet {
        background: linear-gradient(135deg, #6B46C1, #9F7AEA);
        border-radius: 16px 16px 0 0; padding: 16px 20px;
    }

    @media print {
        body * { visibility: hidden; }
        #print-zone, #print-zone * { visibility: visible; }
        #print-zone { position: absolute; top: 0; left: 0; width: 100%; }
    }
    @media (max-width: 768px) {
        .kpi-grid { grid-template-columns: 1fr 1fr; }
    }
</style>

<?php
$payLabels = [
    'cash'          => ['label' => 'Espèces',       'icon' => 'fa-money-bill-wave'],
    'amana'         => ['label' => 'Amanata',       'icon' => 'fa-mobile-alt'],
    'nita'          => ['label' => 'MyNita',        'icon' => 'fa-mobile'],
    'western_union' => ['label' => 'Western Union', 'icon' => 'fa-globe'],
    'moneygram'     => ['label' => 'MoneyGram',     'icon' => 'fa-credit-card'],
    'wave'          => ['label' => 'Wave',          'icon' => 'fa-water'],
];
?>


<div class="inv-header">
    <div>
        <h4 class="fw-bold mb-0">Facturation</h4>
        <small class="text-muted">
            <?php if($isStaff): ?>
                Vos factures du jour — <?php echo e(now()->format('d/m/Y')); ?>

            <?php else: ?>
                Toutes les factures — <?php echo e(now()->format('d/m/Y')); ?>

            <?php endif; ?>
        </small>
    </div>
    <div class="d-flex gap-2">
        <button class="btn-outline-violet" onclick="window.print()">
            <i class="fas fa-print"></i> Imprimer
        </button>
        <?php if(!$isStaff): ?>
        <button class="btn-outline-violet" data-bs-toggle="modal" data-bs-target="#modalSalesExport">
            <i class="fas fa-file-excel"></i> Export Excel
        </button>
        <button class="btn-violet" data-bs-toggle="modal" data-bs-target="#modalNewInvoice">
            <i class="fas fa-plus"></i> Nouvelle facture
        </button>
        <?php endif; ?>
    </div>
</div>


<div class="section-label">
    <i class="fas fa-calendar-day"></i> Aujourd'hui — <?php echo e(now()->format('d/m/Y')); ?>

</div>
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:14px;margin-bottom:14px;">

    <div class="kpi-card" style="border-left:3px solid var(--violet);">
        <div class="kpi-label"><i class="fas fa-file-invoice me-1"></i> Factures</div>
        <div class="kpi-value" style="color:var(--violet);"><?php echo e($dayCount); ?></div>
        <div class="kpi-sub">émise(s) aujourd'hui</div>
    </div>

    <div class="kpi-card" style="border-left:3px solid #3B6D11;">
        <div class="kpi-label"><i class="fas fa-coins me-1"></i> CA du jour</div>
        <div class="kpi-value" style="color:#3B6D11;"><?php echo e(number_format($dayRevenue, 0, ',', ' ')); ?></div>
        <div class="kpi-sub">FCFA encaissés</div>
    </div>

    <div class="kpi-card">
        <div class="kpi-label"><i class="fas fa-receipt me-1"></i> Ticket moyen</div>
        <div class="kpi-value">
            <?php echo e($dayCount > 0 ? number_format($dayRevenue / $dayCount, 0, ',', ' ') : '0'); ?>

        </div>
        <div class="kpi-sub">FCFA / vente</div>
    </div>

</div>


<?php if($dayByPayment->isNotEmpty()): ?>
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:12px;margin-bottom:28px;">
    <?php $__currentLoopData = $dayByPayment; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $method => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="kpi-card" style="padding:14px 16px;">
        <div class="kpi-label" style="font-size:11px;">
            <i class="fas <?php echo e($payLabels[$method]['icon'] ?? 'fa-money-bill'); ?> me-1"></i>
            <?php echo e($payLabels[$method]['label'] ?? $method); ?>

        </div>
        <div class="kpi-value" style="font-size:18px;">
            <?php echo e(number_format($row->total, 0, ',', ' ')); ?>

            <span style="font-size:12px;font-weight:400;color:#b0a0d0;">FCFA</span>
        </div>
        <div class="kpi-sub"><?php echo e($row->count); ?> facture(s)</div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<?php else: ?>
<div style="margin-bottom:28px;padding:12px 16px;background:#faf8ff;border-radius:12px;border:1px dashed #e0d9f7;color:#b0a0d0;font-size:13px;font-style:italic;">
    <i class="fas fa-info-circle me-1"></i> Aucune vente enregistrée aujourd'hui.
</div>
<?php endif; ?>


<?php if(!$isStaff): ?>
<div class="section-label" style="margin-top:8px;">
    <i class="fas fa-calendar-alt"></i> Ce mois — <?php echo e(now()->format('F Y')); ?>

</div>
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:14px;margin-bottom:14px;">

    <div class="kpi-card" style="background:#faf8ff;border-left:3px solid var(--violet);">
        <div class="kpi-label"><i class="fas fa-file-invoice me-1"></i> Factures</div>
        <div class="kpi-value" style="color:var(--violet);"><?php echo e($monthCount); ?></div>
        <div class="kpi-sub">émises ce mois</div>
    </div>

    <div class="kpi-card" style="background:#faf8ff;border-left:3px solid #3B6D11;">
        <div class="kpi-label"><i class="fas fa-coins me-1"></i> CA du mois</div>
        <div class="kpi-value" style="color:#3B6D11;"><?php echo e(number_format($monthRevenue, 0, ',', ' ')); ?></div>
        <div class="kpi-sub">FCFA encaissés</div>
    </div>

    <div class="kpi-card" style="background:#faf8ff;">
        <div class="kpi-label"><i class="fas fa-receipt me-1"></i> Ticket moyen</div>
        <div class="kpi-value">
            <?php echo e($monthCount > 0 ? number_format($monthRevenue / $monthCount, 0, ',', ' ') : '0'); ?>

        </div>
        <div class="kpi-sub">FCFA / vente</div>
    </div>

</div>


<?php if($monthByPayment->isNotEmpty()): ?>
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:12px;margin-bottom:28px;">
    <?php $__currentLoopData = $monthByPayment; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $method => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="kpi-card" style="padding:14px 16px;background:#faf8ff;">
        <div class="kpi-label" style="font-size:11px;">
            <i class="fas <?php echo e($payLabels[$method]['icon'] ?? 'fa-money-bill'); ?> me-1"></i>
            <?php echo e($payLabels[$method]['label'] ?? $method); ?>

        </div>
        <div class="kpi-value" style="font-size:18px;">
            <?php echo e(number_format($row->total, 0, ',', ' ')); ?>

            <span style="font-size:12px;font-weight:400;color:#b0a0d0;">FCFA</span>
        </div>
        <div class="kpi-sub"><?php echo e($row->count); ?> facture(s)</div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<?php endif; ?>
<?php endif; ?>


<div class="panel">
    <div class="panel-header">
        <span class="panel-title">
            <i class="fas fa-file-invoice me-2" style="color:var(--violet);"></i>
            Liste des factures
            <?php if($isStaff): ?>
                <span style="font-size:12px;font-weight:400;color:#9e8fc0;margin-left:8px;">
                    <i class="fas fa-calendar-day me-1"></i> Aujourd'hui uniquement
                </span>
            <?php endif; ?>
        </span>
        <div class="toolbar">
            <input type="text" id="inv-search" placeholder="N° facture, client..." oninput="invFilter()">
            <select id="inv-pay-filter" onchange="invFilter()">
                <option value="">Tous paiements</option>
                <option value="cash">Espèces</option>
                <option value="amana">Amana</option>
                <option value="nita">Nita</option>
                <option value="western_union">Western Union</option>
                <option value="moneygram">MoneyGram</option>
                <option value="wave">Wave</option>
            </select>
        </div>
    </div>

    <div style="overflow-x:auto;">
        <table class="inv-table">
            <thead>
                <tr>
                    <th>N° Facture</th>
                    <th>Date émission</th>
                    <th>Client</th>
                    <th>Montant</th>
                    <th>Paiement</th>
                    <th>Caissier</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="inv-tbody">
                <?php $__currentLoopData = $invoices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $invoice): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $payBadges = [
                        'cash'          => '<span class="badge-pay pay-cash">Espèces</span>',
                        'amana'         => '<span class="badge-pay pay-amana">Amana</span>',
                        'nita'          => '<span class="badge-pay pay-nita">Nita</span>',
                        'western_union' => '<span class="badge-pay" style="background:#FEF3C7;color:#92400E;">Western Union</span>',
                        'moneygram'     => '<span class="badge-pay" style="background:#FCE7F3;color:#9D174D;">MoneyGram</span>',
                        'wave'          => '<span class="badge-pay" style="background:#E0F2FE;color:#0369A1;">Wave</span>',
                    ];
                    $clientName  = $invoice->sale->client->name  ?? null;
                    $clientPhone = $invoice->sale->client->phone ?? null;
                ?>
                <tr data-inv="<?php echo e(strtolower($invoice->invoice_number)); ?> <?php echo e(strtolower($clientName ?? '')); ?>"
                    data-pay="<?php echo e($invoice->sale->payment_method ?? ''); ?>"
                    onclick="showInvoice(<?php echo e($invoice->id); ?>)">
                    <td>
                        <span style="font-weight:700;color:var(--violet);<?php echo e($invoice->status === 'cancelled' ? 'text-decoration:line-through;opacity:.6;' : ''); ?>"><?php echo e($invoice->invoice_number); ?></span>
                        <?php if($invoice->status === 'cancelled'): ?>
                            <div style="font-size:11px;margin-top:2px;">
                                <span style="background:#FCEBEB;color:#A32D2D;padding:1px 7px;border-radius:99px;font-weight:700;">Annulée</span>
                                <?php if($invoice->creditNote): ?>
                                    <a href="<?php echo e(route('credit-notes.pdf', $invoice->creditNote)); ?>" onclick="event.stopPropagation()"
                                       style="color:#A32D2D;font-weight:600;margin-left:4px;" title="<?php echo e($invoice->creditNote->reason); ?>">
                                        <?php echo e($invoice->creditNote->number); ?> <i class="fas fa-file-pdf"></i>
                                    </a>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </td>
                    <td style="color:#9e8fc0;"><?php echo e(\Carbon\Carbon::parse($invoice->issued_at)->format('d/m/Y H:i')); ?></td>
                    <td>
                        <?php if($clientName): ?>
                            <div class="client-cell-name"><?php echo e($clientName); ?></div>
                            <?php if($clientPhone): ?>
                                <div class="client-cell-phone"><i class="fas fa-phone" style="font-size:10px;"></i> <?php echo e($clientPhone); ?></div>
                            <?php endif; ?>
                        <?php else: ?>
                            <span class="client-anon">Anonyme</span>
                        <?php endif; ?>
                    </td>
                    <td style="font-weight:700;">
                        <?php echo e(number_format($invoice->total_amount, 0, ',', ' ')); ?>

                        <span style="font-size:12px;color:#9e8fc0;">FCFA</span>
                    </td>
                    <td><?php echo $payBadges[$invoice->sale->payment_method ?? 'cash'] ?? ''; ?></td>
                    <td style="font-size:13px;color:#5a4a7a;"><?php echo e($invoice->sale->user->name ?? '—'); ?></td>
                    <td onclick="event.stopPropagation()">
                        <div class="action-btns">
                            <button class="btn-icon" title="Aperçu" onclick="showInvoice(<?php echo e($invoice->id); ?>)">
                                <i class="fas fa-eye"></i>
                            </button>
                            <a href="<?php echo e(route('invoices.pdf', $invoice->id)); ?>" class="btn-icon" title="Imprimer PDF" target="_blank">
                                <i class="fas fa-print"></i>
                            </a>
                            <?php if(!$isStaff && $invoice->status !== 'cancelled'): ?>
                            <button type="button" class="btn-icon" title="Annuler (facture d'avoir)"
                                    style="color:#E24B4A;border-color:#fca5a5;"
                                    onclick="openCancelInvoice(<?php echo e($invoice->id); ?>, <?php echo \Illuminate\Support\Js::from($invoice->invoice_number)->toHtml() ?>, <?php echo e((float) $invoice->total_amount); ?>)">
                                <i class="fas fa-ban"></i>
                            </button>
                            <?php endif; ?>
                            <?php if(auth()->user()->role === 'admin'): ?>
                            <form action="<?php echo e(route('invoices.destroy', $invoice->id)); ?>" method="POST"
                                  onsubmit="return confirm('Supprimer DÉFINITIVEMENT cette facture et la vente liée ? (aucune trace ne sera conservée)')">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn-icon" title="Supprimer définitivement (admin)" style="color:#E24B4A;border-color:#fca5a5;">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>

    <div class="px-4 py-3 border-top" style="border-color:#f0ebff!important;">
         <?php if($invoices->hasPages()): ?>
                <?php echo e($invoices->appends(request()->query())->links('pagination::bootstrap-5')); ?>

        <?php endif; ?>
    </div>
</div>


<div id="print-zone" class="invoice-preview">
    <div class="d-flex justify-content-between align-items-start mb-3">
        <div>
            <div class="inv-logo">ILYKEN</div>
            <div class="inv-meta">Niamey, Niger<br>Tel: +227 88 26 71 96</div>
        </div>
        <div class="text-end">
            <div style="font-size:22px;font-weight:800;color:#2d2d2d;" id="pv-number">—</div>
            <div class="inv-meta">
                Émise le : <span id="pv-date">—</span><br>
                Paiement : <span id="pv-pay">—</span>
            </div>
        </div>
    </div>

    <div id="pv-client-wrapper"></div>

    <hr style="border-color:#f0ebff;">

    <table class="inv-items-table">
        <thead>
            <tr>
                <th>Désignation</th>
                <th style="text-align:center;">Qté</th>
                <th style="text-align:right;">P.U.</th>
                <th style="text-align:right;">Total</th>
            </tr>
        </thead>
        <tbody id="pv-items-body"></tbody>
    </table>

    <div class="inv-total-row">
        <div class="inv-total-box">
            <div class="inv-total-line"><span>Sous-total</span><span id="pv-subtotal">—</span></div>
            <div class="inv-total-final"><span>Total TTC</span><span id="pv-total">—</span></div>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mt-4">
        <button class="btn-outline-violet" onclick="document.getElementById('print-zone').classList.remove('show')">
            <i class="fas fa-times me-1"></i> Fermer
        </button>
        <button class="btn-violet" id="pv-pdf-btn">
            <i class="fas fa-file-pdf me-1"></i> Imprimer
        </button>
    </div>
</div>


<?php if(!$isStaff): ?>
<div class="modal fade" id="modalNewInvoice" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header-violet d-flex align-items-center justify-content-between">
                <h5 class="text-white fw-bold mb-0"><i class="fas fa-file-invoice me-2"></i>Nouvelle facture</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <p style="font-size:14px;color:#9e8fc0;">
                    Les factures sont générées automatiquement depuis le
                    <a href="<?php echo e(route('sales.index')); ?>" style="color:var(--violet);font-weight:600;">Point de Vente</a>.
                    Vous pouvez aussi sélectionner une vente existante à facturer manuellement.
                </p>
                <label style="font-size:13px;font-weight:600;color:#5a4a7a;margin-bottom:5px;display:block;">
                    Rattacher à une vente
                </label>
                <select style="width:100%;padding:9px 14px;border:1px solid #e0d9f7;border-radius:10px;font-size:14px;color:#2d2d2d;outline:none;">
                    <option value="">— Sélectionner une vente —</option>
                    <?php $__currentLoopData = $uninvoicedSales; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sale): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($sale->id); ?>">
                        Vente #<?php echo e($sale->id); ?> — <?php echo e(number_format($sale->total_amount, 0, ',', ' ')); ?> FCFA — <?php echo e(\Carbon\Carbon::parse($sale->sold_at)->format('d/m/Y')); ?>

                    </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="modal-footer border-0 px-4 pb-4">
                <button type="button" class="btn btn-light rounded-3 px-4" data-bs-dismiss="modal">Annuler</button>
                <button type="button" class="btn-violet px-4">
                    <i class="fas fa-check me-1"></i> Générer
                </button>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<script>
const invoicesData = <?php echo json_encode($invoicesData, 15, 512) ?>;

const payLabels = {
    cash:          'Espèces',
    amana:         'Amana Mobile Money',
    nita:          'Nita',
    western_union: 'Western Union',
    moneygram:     'MoneyGram',
    wave:          'Wave',
};

function invFilter() {
    const q = document.getElementById('inv-search').value.toLowerCase();
    const p = document.getElementById('inv-pay-filter').value;
    document.querySelectorAll('#inv-tbody tr').forEach(row => {
        const invMatch = row.dataset.inv.includes(q);
        const payMatch = !p || row.dataset.pay === p;
        row.style.display = (invMatch && payMatch) ? '' : 'none';
    });
}

function showInvoice(id) {
    const inv = invoicesData[id];
    if (!inv) return;

    document.getElementById('pv-number').textContent = inv.invoice_number;
    document.getElementById('pv-date').textContent   = inv.issued_at;
    document.getElementById('pv-pay').textContent    = payLabels[inv.payment_method] || inv.payment_method;

    const clientWrapper = document.getElementById('pv-client-wrapper');
    if (inv.client_name) {
        clientWrapper.innerHTML = `
            <div class="pv-client-box">
                <span class="pv-client-icon"><i class="fas fa-user"></i></span>
                <span class="pv-client-name">${inv.client_name}</span>
                ${inv.client_phone ? `<span class="pv-client-phone"><i class="fas fa-phone" style="font-size:11px;"></i> ${inv.client_phone}</span>` : ''}
            </div>`;
    } else {
        clientWrapper.innerHTML = `
            <div class="pv-client-box" style="color:#b0a0d0;">
                <span class="pv-client-icon"><i class="fas fa-user-slash"></i></span>
                <span style="font-style:italic;">Vente anonyme</span>
            </div>`;
    }

    const typeIcons = { produit: '📦', service: '🌸', confection: '🎀' };

    document.getElementById('pv-items-body').innerHTML = inv.items.map(item => `
        <tr>
            <td>${typeIcons[item.type] ?? ''} ${item.name}</td>
            <td style="text-align:center;">${item.qty}</td>
            <td style="text-align:right;">${item.unit_price.toLocaleString('fr-FR')} FCFA</td>
            <td style="text-align:right;font-weight:600;">${item.total.toLocaleString('fr-FR')} FCFA</td>
        </tr>
    `).join('');

    document.getElementById('pv-subtotal').textContent = inv.total_amount.toLocaleString('fr-FR') + ' FCFA';
    document.getElementById('pv-total').textContent    = inv.total_amount.toLocaleString('fr-FR') + ' FCFA';
    document.getElementById('pv-pdf-btn').onclick = () => window.open(`/factures/${id}/pdf`, '_blank');

    const zone = document.getElementById('print-zone');
    zone.classList.add('show');
    zone.scrollIntoView({ behavior: 'smooth', block: 'start' });
}
</script>

<?php if(!$isStaff): ?>

<div class="modal fade" id="modalSalesExport" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header-violet d-flex align-items-center justify-content-between">
                <h5 class="text-white fw-bold mb-0"><i class="fas fa-file-excel me-2"></i>Export ventes & factures</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?php echo e(route('sales.export')); ?>" method="GET">
                <div class="modal-body p-4">
                    <p style="font-size:13px;color:#5a4a7a;">
                        Le fichier contient les ventes et factures de la période, le détail des articles,
                        et les totaux par moyen de paiement et par vendeur.
                    </p>
                    <div class="d-flex gap-2 mb-3 flex-wrap">
                        <button type="button" class="btn btn-sm btn-light" onclick="setExportRange(0)">Aujourd'hui</button>
                        <button type="button" class="btn btn-sm btn-light" onclick="setExportRange(6)">7 jours</button>
                        <button type="button" class="btn btn-sm btn-light" onclick="setExportRange('month')">Ce mois</button>
                        <button type="button" class="btn btn-sm btn-light" onclick="setExportRange('lastmonth')">Mois dernier</button>
                    </div>
                    <div class="d-flex gap-3">
                        <div class="flex-fill">
                            <label class="form-label" style="font-size:12px;font-weight:600;">Du</label>
                            <input type="date" name="start" id="exp-start" class="form-control" value="<?php echo e(now()->startOfMonth()->toDateString()); ?>" required>
                        </div>
                        <div class="flex-fill">
                            <label class="form-label" style="font-size:12px;font-weight:600;">Au</label>
                            <input type="date" name="end" id="exp-end" class="form-control" value="<?php echo e(now()->toDateString()); ?>" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4">
                    <button type="button" class="btn btn-light rounded-3 px-4" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn-violet px-4"><i class="fas fa-download me-1"></i> Télécharger</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
function setExportRange(r) {
    const iso = d => new Date(d.getTime() - d.getTimezoneOffset() * 60000).toISOString().slice(0, 10);
    const today = new Date();
    let start = new Date(today), end = new Date(today);
    if (r === 'month') start = new Date(today.getFullYear(), today.getMonth(), 1);
    else if (r === 'lastmonth') { start = new Date(today.getFullYear(), today.getMonth() - 1, 1); end = new Date(today.getFullYear(), today.getMonth(), 0); }
    else start.setDate(today.getDate() - r);
    document.getElementById('exp-start').value = iso(start);
    document.getElementById('exp-end').value   = iso(end);
}
</script>
<?php endif; ?>
<?php if(!$isStaff): ?>

<div class="modal fade" id="modalCancelInvoice" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header-violet d-flex align-items-center justify-content-between" style="background:#A32D2D;">
                <h5 class="text-white fw-bold mb-0"><i class="fas fa-ban me-2"></i>Annuler la facture <span id="cancel-inv-number"></span></h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="cancel-invoice-form" method="POST">
                <?php echo csrf_field(); ?>
                <div class="modal-body p-4">
                    <p style="font-size:13px;color:#5a4a7a;">
                        Une <strong>facture d'avoir</strong> de <strong id="cancel-inv-amount"></strong> sera émise.
                        La facture restera visible (barrée) mais ne comptera plus dans le chiffre d'affaires ni dans la caisse.
                    </p>
                    <label class="form-label" style="font-size:12px;font-weight:600;">Motif de l'annulation *</label>
                    <textarea name="reason" class="form-control" rows="3" minlength="5" maxlength="500" required
                              placeholder="Ex : erreur de saisie, client a annulé la commande, produit défectueux…"></textarea>
                    <div class="form-check mt-3">
                        <input class="form-check-input" type="checkbox" name="restock" value="1" id="cancel-restock" checked>
                        <label class="form-check-label" for="cancel-restock" style="font-size:13px;">
                            Remettre les articles et confections en stock
                        </label>
                    </div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4">
                    <button type="button" class="btn btn-light rounded-3 px-4" data-bs-dismiss="modal">Retour</button>
                    <button type="submit" class="btn btn-danger rounded-3 px-4"><i class="fas fa-ban me-1"></i> Annuler et émettre l'avoir</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
function openCancelInvoice(id, number, amount) {
    const form = document.getElementById('cancel-invoice-form');
    form.action = <?php echo json_encode(url('/factures'), 15, 512) ?> + '/' + id + '/annuler';
    form.reset();
    document.getElementById('cancel-inv-number').textContent = number;
    document.getElementById('cancel-inv-amount').textContent = amount.toLocaleString('fr-FR') + ' FCFA';
    new bootstrap.Modal(document.getElementById('modalCancelInvoice')).show();
}
</script>
<?php endif; ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/bkassoua/projets/ily_prod/resources/views/facturation/index.blade.php ENDPATH**/ ?>