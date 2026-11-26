<?php $__env->startSection('title', 'Logs · Journal des activités'); ?>
<?php $__env->startSection('page-title', 'Journal des activités'); ?>

<?php $__env->startSection('content'); ?>

<form method="GET" style="background:white;border-radius:14px;padding:14px 20px;margin-bottom:20px;box-shadow:0 2px 12px rgba(107,70,193,0.06);display:flex;flex-wrap:wrap;gap:10px;align-items:center;">
    <input type="text" name="search" value="<?php echo e(request('search')); ?>"
           placeholder="Action ou description…"
           class="form-control form-control-sm" style="width:220px;border-radius:8px;">
    <button type="submit" class="btn-violet" style="padding:6px 14px;font-size:13px;">
        <i class="fas fa-search"></i> Filtrer
    </button>
    <a href="<?php echo e(route('admin.logs')); ?>" class="btn btn-sm btn-outline-secondary" style="border-radius:8px;">Réinitialiser</a>
</form>

<div style="background:white;border-radius:16px;overflow:hidden;box-shadow:0 4px 20px rgba(107,70,193,0.08);">
    <div class="table-responsive">
        <table class="table align-middle mb-0" style="font-size:13px;">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Utilisateur</th>
                    <th>Action</th>
                    <th>Description</th>
                </tr>
            </thead>
            <tbody>
                
                <?php $__empty_1 = true; $__currentLoopData = $logs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td style="white-space:nowrap;color:#9e8fc0;">
                        <?php echo e($log->created_at->format('d/m/Y H:i')); ?>

                    </td>
                    <td class="fw-600"><?php echo e($log->user->name ?? 'System'); ?></td>
                    <td>
                        
                        <?php
                            $actionColor = match(true) {
                                str_contains($log->action, 'sale')     => ['#edfcf2','#177f43'],
                                str_contains($log->action, 'purchase') => ['#e8f4fd','#1a6fb0'],
                                str_contains($log->action, 'delete')   => ['#fcebeb','#a32d2d'],
                                str_contains($log->action, 'login')    => ['#fff8e1','#8a6200'],
                                default                                 => ['#f0ebff','#6B46C1'],
                            };
                        ?>
                        <span style="background:<?php echo e($actionColor[0]); ?>;color:<?php echo e($actionColor[1]); ?>;font-size:11px;font-weight:700;padding:3px 9px;border-radius:99px;">
                            <?php echo e($log->action); ?>

                        </span>
                    </td>
                    <td style="color:#555;"><?php echo e($log->description ?? '—'); ?></td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="4" class="text-center py-5 text-muted">
                        <i class="fas fa-clipboard-list fa-2x mb-2 d-block" style="color:#d8d0f5;"></i>
                        Aucune activité enregistrée.
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div style="padding:14px 20px;">
        <?php echo e($logs->links()); ?>

    </div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.apps', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u469701317/domains/ilyken.com/public_html/resources/views/admin/logs/index.blade.php ENDPATH**/ ?>