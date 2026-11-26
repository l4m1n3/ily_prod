<?php $__env->startSection('title', 'Nouvelle Branche'); ?>
<?php $__env->startSection('page-title', 'Créer une Branche'); ?>

<?php $__env->startSection('content'); ?>
<div class="row justify-content-center">
<div class="col-12 col-md-6">
<div style="background:white;border-radius:16px;padding:32px;box-shadow:0 4px 20px rgba(107,70,193,0.08);">

    <h5 style="font-weight:800;color:#1a0a3e;margin-bottom:24px;">
        <i class="fas fa-plus-circle me-2" style="color:#6B46C1;"></i> Nouvelle branche
    </h5>

    <form method="POST" action="<?php echo e(route('admin.branches.store')); ?>">
        <?php echo csrf_field(); ?>

        <div class="mb-3">
            <label class="form-label fw-600" style="font-size:13px;color:#4a3a7a;">Nom de la branche *</label>
            <input type="text" name="name" value="<?php echo e(old('name')); ?>"
                   class="form-control <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                   placeholder="ex: Niamey Centre" style="border-radius:10px;">
            <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div class="mb-4">
            <label class="form-label fw-600" style="font-size:13px;color:#4a3a7a;">Ville</label>
            <input type="text" name="city" value="<?php echo e(old('city')); ?>"
                   class="form-control <?php $__errorArgs = ['city'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                   placeholder="ex: Niamey" style="border-radius:10px;">
            <?php $__errorArgs = ['city'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div class="d-flex gap-2">
            <a href="<?php echo e(route('admin.branches')); ?>" class="btn btn-outline-secondary" style="border-radius:10px;">Annuler</a>
            <button type="submit" class="btn-violet flex-fill justify-content-center">
                <i class="fas fa-check"></i> Créer la branche
            </button>
        </div>
    </form>
</div>
</div>
</div>
<?php $__env->stopSection(); ?>




<?php echo $__env->make('layouts.apps', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u469701317/domains/ilyken.com/public_html/resources/views/admin/branches/create.blade.php ENDPATH**/ ?>