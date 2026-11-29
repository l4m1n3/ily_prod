<?php $__env->startSection('title', 'Admin · Facturations'); ?>
<?php $__env->startSection('page-title', 'Administration · Facturations'); ?>

<?php $__env->startPush('styles'); ?>
<style>
.kpi-card { background:white; border-radius:16px; padding:22px 20px; box-shadow:0 4px 20px rgba(107,70,193,0.08); }
.kpi-card h6 { font-size:12px; font-weight:700; color:#9e8fc0; text-transform:uppercase; letter-spacing:.05em; margin-bottom:8px; }
.kpi-card h3 { font-size:22px; font-weight:800; color:#1a0a3e; margin:0; }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="kpi-card">
            <h6>Total Facturé</h6>
            <h3><?php echo e(number_format($totalAmount, 0, ',', ' ')); ?> <small style="font-size:13px;">FCFA</small></h3>
        </div>
    </div>
    <div class="col-md-4">
        <div class="kpi-card">
            <h6>Nombre de factures</h6>
            <h3><?php echo e($totalInvoices); ?></h3>
        </div>
    </div>
    <div class="col-md-4">
        <div class="kpi-card">
            <h6>Ce mois</h6>
            <h3><?php echo e(number_format($monthAmount, 0, ',', ' ')); ?> <small style="font-size:13px;">FCFA</small></h3>
        </div>
    </div>
</div>

<form method="GET" style="background:white;border-radius:14px;padding:16px 20px;margin-bottom:20px;box-shadow:0 2px 12px rgba(107,70,193,0.06);">
    <div class="row g-2 align-items-end">
        <div class="col-md-3">
            <input type="text" name="search" value="<?php echo e(request('search')); ?>"
                   class="form-control form-control-sm" placeholder="N° facture…" style="border-radius:8px;">
        </div>
        <div class="col-md-2">
            <input type="date" name="from" value="<?php echo e(request('from')); ?>"
                   class="form-control form-control-sm" style="border-radius:8px;">
        </div>
        <div class="col-md-2">
            <input type="date" name="to" value="<?php echo e(request('to')); ?>"
                   class="form-control form-control-sm" style="border-radius:8px;">
        </div>
        <div class="col-md-3">
            <select name="branch_id" class="form-select form-select-sm" style="border-radius:8px;">
                <option value="">Toutes les branches</option>
                <?php $__currentLoopData = $branches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $branch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($branch->id); ?>" <?php echo e($branchId == $branch->id ? 'selected' : ''); ?>>
                        <?php echo e($branch->name); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button class="btn-violet flex-fill justify-content-center" style="height:32px;padding:0 10px;font-size:12px;">
                <i class="fas fa-search"></i> Filtrer
            </button>
            <a href="<?php echo e(route('admin.invoices')); ?>" class="btn btn-sm btn-outline-secondary" style="border-radius:8px;">✕</a>
        </div>
    </div>
</form>

<div style="background:white;border-radius:16px;overflow:hidden;box-shadow:0 4px 20px rgba(107,70,193,0.08);">
    <div class="table-responsive">
        <table class="table align-middle mb-0" style="font-size:13px;">
            <thead>
                <tr>
                    <th>N° Facture</th>
                    <th>Date</th>
                    <th>Vendeur</th>
                    <th>Mode paiement</th>
                    <th>Status</th>
                    <th>Branche</th>
                    <th class="text-end">Total</th>
                    <th class="text-center" width="120">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $invoices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $invoice): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><strong style="color:#6B46C1;"><?php echo e($invoice->invoice_number); ?></strong></td>
                    <td><?php echo e(\Carbon\Carbon::parse($invoice->issued_at)->format('d/m/Y')); ?></td>
                    <td><?php echo e($invoice->sale->user->name ?? '—'); ?></td>
                    <td ><?php echo e($invoice->sale->payment_method ?? '—'); ?></td>
                    <td>
                        <?php if($invoice->status === 'active'): ?>
                            <span class="badge bg-success">Payée</span>
                        <?php elseif($invoice->status === 'cancelled'): ?>
                            <span class="badge bg-danger">Annulée</span>
                        <?php else: ?>
                            <span class="badge bg-secondary"><?php echo e(ucfirst($invoice->status)); ?></span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <span style="font-size:11px;background:#f0ebff;color:#6B46C1;padding:2px 8px;border-radius:99px;font-weight:700;">
                            <?php echo e($invoice->branch->name ?? '—'); ?>

                        </span>
                    </td>
                    <td class="text-end fw-700"><?php echo e(number_format($invoice->total_amount, 0, ',', ' ')); ?> FCFA</td>
                        <td class="text-center">
                         <div class="d-flex justify-content-center gap-1">
                            
                           <?php if($invoice->status !== 'cancelled'): ?>
                           <form method="POST" action="<?php echo e(route('admin.invoices.cancel', $invoice->id)); ?>"
                                  onsubmit="const r = prompt('Motif de l\'annulation de <?php echo e($invoice->invoice_number); ?> (obligatoire) :'); if (!r || r.trim().length < 5) { alert('Motif obligatoire (5 caractères minimum).'); return false; } this.reason.value = r; this.restock.value = confirm('Remettre les articles en stock ?') ? 1 : 0; return true;">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="reason">
                                <input type="hidden" name="restock" value="1">
                                <button class="btn btn-sm btn-outline-danger" style="border-radius:7px;" title="Annuler (facture d'avoir)">
                                    <i class="fas fa-ban"></i>
                                </button>
                            </form>
                           <?php elseif($invoice->creditNote): ?>
                           <a href="<?php echo e(route('credit-notes.pdf', $invoice->creditNote)); ?>" class="btn btn-sm btn-outline-secondary" style="border-radius:7px;" title="<?php echo e($invoice->creditNote->reason); ?>">
                               <?php echo e($invoice->creditNote->number); ?>

                           </a>
                           <?php endif; ?>

                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="6" class="text-center py-5 text-muted">
                        <i class="fas fa-file-invoice fa-2x mb-2 d-block" style="color:#d8d0f5;"></i>
                        Aucune facture trouvée.
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div style="padding:14px 20px;">
        <?php echo e($invoices->links()); ?>

    </div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.apps', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/bkassoua/projets/ily_prod/resources/views/admin/invoices/index.blade.php ENDPATH**/ ?>