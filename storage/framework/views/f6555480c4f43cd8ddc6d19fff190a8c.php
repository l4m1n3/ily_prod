<?php $__env->startSection('title', 'Admin · Stock Global'); ?>
<?php $__env->startSection('page-title', 'Stock Global — Toutes Branches'); ?>

<?php $__env->startPush('styles'); ?>
<style>
.filter-bar { background:white; border-radius:14px; padding:16px 20px; margin-bottom:20px; box-shadow:0 2px 12px rgba(107,70,193,0.06); display:flex; flex-wrap:wrap; gap:10px; align-items:center; }
.badge-stock-ok      { background:#edfcf2; color:#177f43; font-size:11px; font-weight:700; padding:3px 9px; border-radius:99px; }
.badge-stock-warning { background:#fff8e1; color:#8a6200; font-size:11px; font-weight:700; padding:3px 9px; border-radius:99px; }
.badge-stock-danger  { background:#fcebeb; color:#a32d2d; font-size:11px; font-weight:700; padding:3px 9px; border-radius:99px; }
.movement-type-in    { background:#edfcf2; color:#177f43; }
.movement-type-out   { background:#fff8e1; color:#8a6200; }
.movement-type-loss  { background:#fcebeb; color:#a32d2d; }
.movement-badge      { font-size:11px; font-weight:700; padding:3px 9px; border-radius:99px; }
.kpi-sm { background:white; border-radius:14px; padding:16px; text-align:center; box-shadow:0 2px 12px rgba(107,70,193,0.06); }
.kpi-sm-val { font-size:22px; font-weight:800; color:#1a0a3e; }
.kpi-sm-lbl { font-size:11px; color:#9e8fc0; font-weight:600; text-transform:uppercase; margin-top:3px; }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>


<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="kpi-sm">
            <div class="kpi-sm-val"><?php echo e($totalProducts); ?></div>
            <div class="kpi-sm-lbl">Produits total</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="kpi-sm">
            <div class="kpi-sm-val" style="color:#a32d2d;"><?php echo e($criticalCount); ?></div>
            <div class="kpi-sm-lbl">Stock critique</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="kpi-sm">
            <div class="kpi-sm-val" style="color:#8a6200;"><?php echo e($outOfStockCount); ?></div>
            <div class="kpi-sm-lbl">Ruptures</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="kpi-sm">
            <div class="kpi-sm-val" style="color:#6B46C1;"><?php echo e(number_format($totalStockValue ?? 0, 0, ',', ' ')); ?></div>
            <div class="kpi-sm-lbl">Valeur stock (FCFA)</div>
        </div>
    </div>
</div>


<form method="GET" class="filter-bar">
    <select name="branch_id" class="form-select form-select-sm" style="width:160px;border-radius:8px;">
        <option value="">Toutes les branches</option>
        <?php $__currentLoopData = $branches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($b->id); ?>" <?php echo e(request('branch_id') == $b->id ? 'selected' : ''); ?>><?php echo e($b->name); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>

    <select name="filter" class="form-select form-select-sm" style="width:160px;border-radius:8px;">
        <option value="">Tous les produits</option>
        <option value="critical" <?php echo e(request('filter') === 'critical' ? 'selected' : ''); ?>>⚠ Stock critique</option>
    </select>

    <input type="text" name="search" value="<?php echo e(request('search')); ?>"
           placeholder="Rechercher un produit…"
           class="form-control form-control-sm" style="width:220px;border-radius:8px;">

    <button type="submit" class="btn-violet" style="padding:7px 14px;font-size:13px;">
        <i class="fas fa-search"></i> Filtrer
    </button>
    <a href="<?php echo e(route('admin.stock')); ?>" class="btn btn-sm btn-outline-secondary" style="border-radius:8px;">Réinitialiser</a>
</form>

<div class="row g-4">
    
    <div class="col-12 col-xl-8">
        <div style="background:white;border-radius:16px;padding:0;box-shadow:0 4px 20px rgba(107,70,193,0.08);overflow:hidden;">
            <div style="padding:18px 22px 12px;border-bottom:1px solid #f0ebff;">
                <span style="font-weight:700;color:#1a0a3e;font-size:15px;"><i class="fas fa-boxes-stacked me-2" style="color:#6B46C1;"></i>Inventaire</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0" style="font-size:13px;">
                    <thead>
                        <tr>
                            <th>Produit</th>
                            <th>Branche</th>
                            <th class="text-center">Qté</th>
                            <th class="text-center">Seuil</th>
                            <th class="text-end">Prix unit.</th>
                            <th class="text-center">Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td class="fw-600"><?php echo e($p->name); ?></td>
                            <td><span style="font-size:11px;background:#f0ebff;color:#6B46C1;padding:2px 8px;border-radius:99px;font-weight:700;"><?php echo e($p->branch->name ?? '-'); ?></span></td>
                            <td class="text-center fw-700"><?php echo e($p->stock_quantity); ?></td>
                            <td class="text-center" style="color:#9e8fc0;"><?php echo e($p->alert_threshold); ?></td>
                            <td class="text-end"><?php echo e(number_format($p->price, 0, ',', ' ')); ?></td>
                            <td class="text-center">
                                <?php if($p->stock_quantity == 0): ?>
                                    <span class="badge-stock-danger">Rupture</span>
                                <?php elseif($p->stock_quantity <= $p->alert_threshold): ?>
                                    <span class="badge-stock-warning">Critique</span>
                                <?php else: ?>
                                    <span class="badge-stock-ok">OK</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="6" class="text-center py-4 text-muted">Aucun produit trouvé.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <div style="padding:14px 20px;">
                <?php echo e($products->links()); ?>

            </div>
        </div>
    </div>

    
    <div class="col-12 col-xl-4">
        <div style="background:white;border-radius:16px;padding:0;box-shadow:0 4px 20px rgba(107,70,193,0.08);overflow:hidden;">
            <div style="padding:18px 22px 12px;border-bottom:1px solid #f0ebff;">
                <span style="font-weight:700;color:#1a0a3e;font-size:15px;"><i class="fas fa-history me-2" style="color:#6B46C1;"></i>Derniers mouvements</span>
            </div>
            <div style="padding:16px;">
                <?php $__empty_1 = true; $__currentLoopData = $recentMovements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mv): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div style="display:flex;align-items:flex-start;gap:10px;margin-bottom:14px;padding-bottom:14px;border-bottom:1px solid #f5f3ff;">
                    <span class="movement-badge movement-type-<?php echo e($mv->type); ?>">
                        <?php echo e($mv->type === 'in' ? '↑ Entrée' : ($mv->type === 'out' ? '↓ Sortie' : '✕ Perte')); ?>

                    </span>
                    <div style="flex:1;min-width:0;">
                        <div style="font-size:12px;font-weight:700;color:#1a0a3e;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?php echo e($mv->product->name ?? '-'); ?></div>
                        <div style="font-size:11px;color:#9e8fc0;"><?php echo e($mv->branch->name ?? '-'); ?> · <?php echo e($mv->created_at->diffForHumans()); ?></div>
                        <?php if($mv->reason): ?><div style="font-size:11px;color:#aaa;margin-top:2px;"><?php echo e(Str::limit($mv->reason, 40)); ?></div><?php endif; ?>
                    </div>
                    <div style="font-size:13px;font-weight:800;color:#1a0a3e;flex-shrink:0;"><?php echo e($mv->quantity > 0 ? '+' : ''); ?><?php echo e($mv->quantity); ?></div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="text-muted text-center" style="font-size:13px;">Aucun mouvement récent.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.apps', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u469701317/domains/ilyken.com/public_html/resources/views/admin/stock/index.blade.php ENDPATH**/ ?>