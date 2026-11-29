<?php $__env->startSection('title', 'Admin · Vue régions'); ?>
<?php $__env->startSection('page-title', 'Vue régions — toutes les boutiques'); ?>

<?php
    $fmt = fn ($v) => number_format((float) $v, 0, ',', ' ');
    $maxMonth = max(1, $rows->max('month_revenue'));
?>

<?php $__env->startPush('styles'); ?>
<style>
.region-grid { display:grid; grid-template-columns:repeat(auto-fit, minmax(300px, 1fr)); gap:18px; margin-bottom:24px; }
.region-card { background:#fff; border-radius:16px; padding:20px; box-shadow:0 2px 12px rgba(107,70,193,.07); border:1px solid #efeafc; }
.region-head { display:flex; justify-content:space-between; align-items:center; margin-bottom:14px; }
.region-name { font-size:17px; font-weight:800; color:#1a0a3e; }
.region-city { font-size:12px; color:#9e8fc0; }
.region-big { font-size:26px; font-weight:800; color:#6B46C1; line-height:1.1; }
.region-sub { font-size:11px; color:#9e8fc0; text-transform:uppercase; font-weight:600; letter-spacing:.04em; }
.region-bar { height:6px; background:#f0ebff; border-radius:99px; margin:10px 0 14px; overflow:hidden; }
.region-bar span { display:block; height:100%; background:#6B46C1; border-radius:99px; }
.region-stats { display:grid; grid-template-columns:1fr 1fr; gap:10px 14px; font-size:13px; }
.region-stats div b { display:block; font-size:15px; color:#1a0a3e; }
.region-links { display:flex; flex-wrap:wrap; gap:6px; margin-top:16px; }
.region-links a { font-size:12px; font-weight:600; padding:5px 10px; border-radius:8px; background:#f7f4ff; color:#6B46C1; text-decoration:none; }
.region-links a:hover { background:#ece6ff; }
.alert-dot { color:#A32D2D; font-weight:700; }
.cmp-table { width:100%; border-collapse:collapse; font-size:13px; background:#fff; border-radius:14px; overflow:hidden; box-shadow:0 2px 12px rgba(107,70,193,.06); }
.cmp-table th { background:#f7f4ff; color:#6B46C1; font-size:11px; text-transform:uppercase; padding:10px 12px; text-align:right; }
.cmp-table th:first-child, .cmp-table td:first-child { text-align:left; }
.cmp-table td { padding:10px 12px; border-top:1px solid #f0ebff; text-align:right; }
.cmp-table tfoot td { font-weight:800; background:#faf8ff; }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

<div class="region-grid">
    <?php $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="region-card">
        <div class="region-head">
            <div>
                <div class="region-name"><?php echo e($r['branch']->name); ?></div>
                <div class="region-city"><i class="fas fa-location-dot me-1"></i><?php echo e($r['branch']->city ?? '—'); ?> · <?php echo e($r['staff_count']); ?> utilisateur(s)</div>
            </div>
            <div style="text-align:right;">
                <div class="region-sub">Aujourd'hui</div>
                <div style="font-weight:800;color:#3B6D11;"><?php echo e($fmt($r['today_revenue'])); ?></div>
                <div style="font-size:11px;color:#9e8fc0;"><?php echo e($r['today_count']); ?> vente(s)</div>
            </div>
        </div>

        <div class="region-sub">Chiffre d'affaires du mois</div>
        <div class="region-big"><?php echo e($fmt($r['month_revenue'])); ?> <span style="font-size:13px;color:#9e8fc0;">FCFA</span></div>
        <div class="region-bar"><span style="width:<?php echo e(round($r['month_revenue'] / $maxMonth * 100)); ?>%"></span></div>

        <div class="region-stats">
            <div>Dépenses payées<b style="color:#E24B4A;"><?php echo e($fmt($r['month_expenses'])); ?></b></div>
            <div>Bénéfice<b style="color:<?php echo e($r['month_profit'] >= 0 ? '#3B6D11' : '#A32D2D'); ?>;"><?php echo e($fmt($r['month_profit'])); ?></b></div>
            <div>Cash en caisse<b><?php echo e($fmt($r['cash'])); ?></b></div>
            <div>Valeur du stock<b><?php echo e($fmt($r['stock_value'])); ?></b></div>
            <div>Alertes stock<b class="<?php echo e($r['stock_alerts'] ? 'alert-dot' : ''); ?>"><?php echo e($r['stock_alerts']); ?></b></div>
            <div>Confections prêtes<b><?php echo e($r['confections']); ?></b></div>
            <div>Commandes en attente<b><?php echo e($r['pending_orders']); ?></b></div>
            <div>Avoirs ce mois<b class="<?php echo e($r['credit_notes'] ? 'alert-dot' : ''); ?>"><?php echo e($r['credit_notes']); ?></b></div>
        </div>

        <?php if($r['by_method']->isNotEmpty()): ?>
        <div style="margin-top:14px;font-size:12px;color:#5a4a7a;">
            <?php $__currentLoopData = $r['by_method']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $method => $total): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <span style="display:inline-block;margin:2px 6px 2px 0;">
                    <?php echo e(\App\Support\PaymentMethod::label($method)); ?> : <b><?php echo e($fmt($total)); ?></b>
                </span>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <?php endif; ?>

        <div class="region-links">
            <a href="<?php echo e(route('admin.finances', ['branch_id' => $r['branch']->id])); ?>"><i class="fas fa-chart-line me-1"></i>Finances</a>
            <a href="<?php echo e(route('admin.stock', ['branch_id' => $r['branch']->id])); ?>"><i class="fas fa-boxes-stacked me-1"></i>Stock</a>
            <a href="<?php echo e(route('admin.invoices', ['branch_id' => $r['branch']->id])); ?>"><i class="fas fa-file-invoice me-1"></i>Factures</a>
            <a href="<?php echo e(route('admin.users', ['branch_id' => $r['branch']->id])); ?>"><i class="fas fa-users me-1"></i>Équipe</a>
        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<h6 class="fw-bold mb-3" style="color:#1a0a3e;">Comparatif du mois — <?php echo e(now()->translatedFormat('F Y')); ?></h6>
<div style="overflow-x:auto;">
<table class="cmp-table">
    <thead>
        <tr>
            <th>Boutique</th>
            <th>CA jour</th>
            <th>CA mois</th>
            <th>Ventes</th>
            <th>Dépenses</th>
            <th>Bénéfice</th>
            <th>Cash</th>
            <th>Valeur stock</th>
            <th>Alertes</th>
            <th>Cmd. attente</th>
            <th>Avoirs</th>
        </tr>
    </thead>
    <tbody>
        <?php $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <tr>
            <td style="font-weight:700;"><?php echo e($r['branch']->name); ?></td>
            <td><?php echo e($fmt($r['today_revenue'])); ?></td>
            <td style="font-weight:700;color:#6B46C1;"><?php echo e($fmt($r['month_revenue'])); ?></td>
            <td><?php echo e($r['month_count']); ?></td>
            <td style="color:#E24B4A;"><?php echo e($fmt($r['month_expenses'])); ?></td>
            <td style="color:<?php echo e($r['month_profit'] >= 0 ? '#3B6D11' : '#A32D2D'); ?>;"><?php echo e($fmt($r['month_profit'])); ?></td>
            <td><?php echo e($fmt($r['cash'])); ?></td>
            <td><?php echo e($fmt($r['stock_value'])); ?></td>
            <td class="<?php echo e($r['stock_alerts'] ? 'alert-dot' : ''); ?>"><?php echo e($r['stock_alerts']); ?></td>
            <td><?php echo e($r['pending_orders']); ?></td>
            <td><?php echo e($r['credit_notes']); ?></td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tbody>
    <tfoot>
        <tr>
            <td>Total</td>
            <td><?php echo e($fmt($totals['today_revenue'])); ?></td>
            <td><?php echo e($fmt($totals['month_revenue'])); ?></td>
            <td><?php echo e($totals['month_count']); ?></td>
            <td><?php echo e($fmt($totals['month_expenses'])); ?></td>
            <td><?php echo e($fmt($totals['month_profit'])); ?></td>
            <td><?php echo e($fmt($totals['cash'])); ?></td>
            <td><?php echo e($fmt($totals['stock_value'])); ?></td>
            <td><?php echo e($totals['stock_alerts']); ?></td>
            <td><?php echo e($totals['pending_orders']); ?></td>
            <td><?php echo e($totals['credit_notes']); ?></td>
        </tr>
    </tfoot>
</table>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.apps', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/bkassoua/projets/ily_prod/resources/views/admin/regions.blade.php ENDPATH**/ ?>