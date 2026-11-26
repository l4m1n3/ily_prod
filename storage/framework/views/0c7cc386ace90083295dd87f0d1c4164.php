<?php $__env->startSection('title', 'Admin · Utilisateurs'); ?>
<?php $__env->startSection('page-title', 'Administration · Utilisateurs'); ?>

<?php $__env->startPush('styles'); ?>
<style>
.kpi-card { background:white; border-radius:16px; padding:22px 20px; box-shadow:0 4px 20px rgba(107,70,193,0.08); }
.kpi-card h6 { font-size:12px; font-weight:700; color:#9e8fc0; text-transform:uppercase; letter-spacing:.05em; margin-bottom:8px; }
.kpi-card h3 { font-size:28px; font-weight:800; color:#1a0a3e; margin:0; }
.badge-admin   { background:#f0ebff; color:#6B46C1; font-size:11px; font-weight:700; padding:3px 10px; border-radius:99px; }
.badge-manager { background:#e8f4fd; color:#1a6fb0; font-size:11px; font-weight:700; padding:3px 10px; border-radius:99px; }
.badge-staff   { background:#edfcf2; color:#177f43; font-size:11px; font-weight:700; padding:3px 10px; border-radius:99px; }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="kpi-card">
            <h6>Total utilisateurs</h6>
            <h3><?php echo e($totalUsers); ?></h3>
        </div>
    </div>
    <div class="col-md-4">
        <div class="kpi-card">
            <h6>Admins</h6>
            <h3><?php echo e($adminCount); ?></h3>
        </div>
    </div>
    <div class="col-md-4">
        <div class="kpi-card">
            <h6>Staff</h6>
            <h3><?php echo e($staffCount); ?></h3>
        </div>
    </div>
</div>

<form method="GET" style="background:white;border-radius:14px;padding:16px 20px;margin-bottom:20px;box-shadow:0 2px 12px rgba(107,70,193,0.06);">
    <div class="row g-2 align-items-end">
        <div class="col-md-4">
            <input type="text" name="search" value="<?php echo e(request('search')); ?>"
                   class="form-control form-control-sm" placeholder="Nom ou email…" style="border-radius:8px;">
        </div>
        <div class="col-md-2">
            <select name="role" class="form-select form-select-sm" style="border-radius:8px;">
                <option value="">Tous les rôles</option>
                <option value="admin"   <?php echo e(request('role') === 'admin'   ? 'selected' : ''); ?>>Admin</option>
                <option value="manager" <?php echo e(request('role') === 'manager' ? 'selected' : ''); ?>>Manager</option>
                <option value="staff"   <?php echo e(request('role') === 'staff'   ? 'selected' : ''); ?>>Staff</option>
            </select>
        </div>
        <div class="col-md-3">
            <select name="branch_id" class="form-select form-select-sm" style="border-radius:8px;">
                <option value="">Toutes les branches</option>
                <?php $__currentLoopData = $branches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $branch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    
                    <option value="<?php echo e($branch->id); ?>" <?php echo e(request('branch_id') == $branch->id ? 'selected' : ''); ?>>
                        <?php echo e($branch->name); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button class="btn-violet flex-fill justify-content-center" style="height:32px;padding:0 10px;font-size:12px;">
                <i class="fas fa-search"></i> Filtrer
            </button>
            <button type="button" class="btn btn-sm btn-success"
                    style="border-radius:8px;" data-bs-toggle="modal" data-bs-target="#createUserModal">
                <i class="fas fa-plus"></i> Nouveau
            </button>
        </div>
    </div>
</form>

<div style="background:white;border-radius:16px;overflow:hidden;box-shadow:0 4px 20px rgba(107,70,193,0.08);">
    <div class="table-responsive">
        <table class="table align-middle mb-0" style="font-size:13px;">
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Rôle</th>
                    <th>Branche</th>
                    <th class="text-center" width="120">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td class="fw-600"><?php echo e($user->name); ?></td>
                    <td style="color:#9e8fc0;"><?php echo e($user->email); ?></td>
                    <td>
                        
                        <span class="badge-<?php echo e($user->role); ?>"><?php echo e(ucfirst($user->role)); ?></span>
                    </td>
                    <td>
                        <?php if($user->branch): ?>
                            <span style="font-size:11px;background:#f0ebff;color:#6B46C1;padding:2px 8px;border-radius:99px;font-weight:700;">
                                <?php echo e($user->branch->name); ?>

                            </span>
                        <?php else: ?>
                            <span style="color:#ccc;">—</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-center">
                        <div class="d-flex justify-content-center gap-1">
                            
                            <button class="btn btn-sm btn-outline-primary js-edit-user"
                                    style="border-radius:7px;"
                                    data-id="<?php echo e($user->id); ?>"
                                    data-name="<?php echo e($user->name); ?>"
                                    data-email="<?php echo e($user->email); ?>"
                                    data-role="<?php echo e($user->role); ?>"
                                    data-branch="<?php echo e($user->branch_id); ?>">
                                <i class="fas fa-pen"></i>
                            </button>

                            <form method="POST" action="<?php echo e(route('admin.users.destroy', $user)); ?>"
                                  onsubmit="return confirm('Supprimer <?php echo e(addslashes($user->name)); ?> ?')">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button class="btn btn-sm btn-outline-danger" style="border-radius:7px;">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="5" class="text-center py-5 text-muted">
                        <i class="fas fa-users fa-2x mb-2 d-block" style="color:#d8d0f5;"></i>
                        Aucun utilisateur trouvé.
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div style="padding:14px 20px;"><?php echo e($users->links()); ?></div>
</div>


<div class="modal fade" id="createUserModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="<?php echo e(route('admin.users.store')); ?>" class="modal-content" style="border-radius:16px;overflow:hidden;">
            <?php echo csrf_field(); ?>
            <div class="modal-header" style="background:linear-gradient(135deg,#6B46C1,#9F7AEA);color:white;border:none;">
                <h5 class="modal-title fw-700">Ajouter un utilisateur</h5>
                <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" style="padding:24px;">
                <div class="mb-3">
                    <label class="form-label fw-600" style="font-size:12px;color:#9e8fc0;">Nom complet *</label>
                    <input name="name" class="form-control" style="border-radius:10px;" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-600" style="font-size:12px;color:#9e8fc0;">Email *</label>
                    <input name="email" type="email" class="form-control" style="border-radius:10px;" required>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label fw-600" style="font-size:12px;color:#9e8fc0;">Mot de passe *</label>
                        <input name="password" type="password" class="form-control" style="border-radius:10px;" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-600" style="font-size:12px;color:#9e8fc0;">Confirmer *</label>
                        <input name="password_confirmation" type="password" class="form-control" style="border-radius:10px;" required>
                    </div>
                </div>
                <div class="row g-2">
                    <div class="col-6">
                        <label class="form-label fw-600" style="font-size:12px;color:#9e8fc0;">Rôle *</label>
                        <select name="role" class="form-select" style="border-radius:10px;" required>
                            <option value="">— Choisir —</option>
                            <option value="admin">Admin</option>
                            <option value="manager">Manager</option>
                            <option value="staff">Staff</option>
                        </select>
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-600" style="font-size:12px;color:#9e8fc0;">Branche</label>
                        <select name="branch_id" class="form-select" style="border-radius:10px;">
                            <option value="">Aucune</option>
                            <?php $__currentLoopData = $branches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $branch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($branch->id); ?>"><?php echo e($branch->name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer" style="border:none;padding:16px 24px;">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal" style="border-radius:10px;">Annuler</button>
                <button type="submit" class="btn-violet"><i class="fas fa-plus"></i> Créer</button>
            </div>
        </form>
    </div>
</div>


<div class="modal fade" id="editUserModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" id="editForm" class="modal-content" style="border-radius:16px;overflow:hidden;">
            <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
            <div class="modal-header" style="background:linear-gradient(135deg,#6B46C1,#9F7AEA);color:white;border:none;">
                <h5 class="modal-title fw-700">Modifier l'utilisateur</h5>
                <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" style="padding:24px;">
                <div class="mb-3">
                    <label class="form-label fw-600" style="font-size:12px;color:#9e8fc0;">Nom complet *</label>
                    <input id="edit_name" name="name" class="form-control" style="border-radius:10px;" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-600" style="font-size:12px;color:#9e8fc0;">Email *</label>
                    <input id="edit_email" name="email" type="email" class="form-control" style="border-radius:10px;" required>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label fw-600" style="font-size:12px;color:#9e8fc0;">Nouveau mot de passe</label>
                        <input name="password" type="password" class="form-control" style="border-radius:10px;" placeholder="Laisser vide = inchangé">
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-600" style="font-size:12px;color:#9e8fc0;">Confirmer</label>
                        <input name="password_confirmation" type="password" class="form-control" style="border-radius:10px;">
                    </div>
                </div>
                <div class="row g-2">
                    <div class="col-6">
                        <label class="form-label fw-600" style="font-size:12px;color:#9e8fc0;">Rôle *</label>
                        <select id="edit_role" name="role" class="form-select" style="border-radius:10px;" required>
                            <option value="admin">Admin</option>
                            <option value="manager">Manager</option>
                            <option value="staff">Staff</option>
                        </select>
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-600" style="font-size:12px;color:#9e8fc0;">Branche</label>
                        <select id="edit_branch" name="branch_id" class="form-select" style="border-radius:10px;">
                            <option value="">Aucune</option>
                            <?php $__currentLoopData = $branches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $branch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($branch->id); ?>"><?php echo e($branch->name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer" style="border:none;padding:16px 24px;">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal" style="border-radius:10px;">Annuler</button>
                <button type="submit" class="btn-violet"><i class="fas fa-check"></i> Mettre à jour</button>
            </div>
        </form>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
// ✅ FIX : utilisation des data-* attributes → aucun risque de casse
//    si le nom contient des apostrophes ou des guillemets
document.querySelectorAll('.js-edit-user').forEach(btn => {
    btn.addEventListener('click', () => {
        document.getElementById('edit_name').value   = btn.dataset.name;
        document.getElementById('edit_email').value  = btn.dataset.email;
        document.getElementById('edit_role').value   = btn.dataset.role;
        document.getElementById('edit_branch').value = btn.dataset.branch ?? '';
        document.getElementById('editForm').action   = '/admin/users/' + btn.dataset.id;
        new bootstrap.Modal(document.getElementById('editUserModal')).show();
    });
});
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.apps', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u469701317/domains/ilyken.com/public_html/resources/views/admin/users/index.blade.php ENDPATH**/ ?>