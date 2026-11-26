<?php $__env->startSection('title', 'Admin · Paie'); ?>
<?php $__env->startSection('page-title', 'Administration · Gestion des salaires'); ?>

<?php $__env->startPush('styles'); ?>
<style>
:root {
    --violet: #6B46C1;
    --violet-light: rgba(107,70,193,0.08);
    --green: #177f43;
    --red: #a32d2d;
    --text-muted: #9e8fc0;
    --text-dark: #1a0a3e;
    --card-shadow: 0 4px 20px rgba(107,70,193,0.08);
    --card-border: 1px solid rgba(107,70,193,0.06);
}

/* Cards */
.section-card {
    background: white;
    border-radius: 16px;
    padding: 22px;
    box-shadow: var(--card-shadow);
    border: var(--card-border);
}

.section-title {
    font-size: 14px;
    font-weight: 700;
    color: var(--text-dark);
    margin-bottom: 16px;
}

/* KPI */
.kpi-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
    margin-bottom: 24px;
}

@media(max-width:768px){
    .kpi-grid { grid-template-columns: repeat(2,1fr); }
}

.kpi-card {
    background: white;
    border-radius: 16px;
    padding: 20px 16px;
    box-shadow: var(--card-shadow);
    border: var(--card-border);
    position: relative;
}

.kpi-card h6 {
    font-size: 11px;
    font-weight: 700;
    color: var(--text-muted);
    text-transform: uppercase;
}

.kpi-value {
    font-size: 22px;
    font-weight: 800;
    color: var(--text-dark);
}

/* Table */
.finance-table th {
    font-size: 11px;
    color: var(--text-muted);
    text-transform: uppercase;
}
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>


<div class="section-card mb-4">
    <form method="GET" class="row g-2 align-items-end">

    
    <div class="col-md-3">
        <label class="form-label">Date début</label>
        <input type="date" name="periode_start" class="form-control"
               value="<?php echo e(request('periode_start')); ?>">
    </div>

    <div class="col-md-3">
        <label class="form-label">Date fin</label>
        <input type="date" name="periode_end" class="form-control"
               value="<?php echo e(request('periode_end')); ?>">
    </div>

    <div class="col-md-2">
        <button class="btn-violet w-100">Filtrer</button>
    </div>

    <div class="col-md-2">
        <a href="<?php echo e(route('admin.paie.pdf', request()->all())); ?>" class="btn-pdf w-100">
            Export PDF
        </a>
    </div>

</form>
    
</div>


<div class="kpi-grid">

    <div class="kpi-card">
        <h6>Total salaires</h6>
        <div class="kpi-value"><?php echo e(number_format($totalSalaries,0,',',' ')); ?></div>
    </div>

    <div class="kpi-card">
        <h6>Primes</h6>
        <div class="kpi-value" style="color:#177f43;">
            
        </div>
    </div>

    <div class="kpi-card">
        <h6>Retenues</h6>
        <div class="kpi-value" style="color:#a32d2d;">
            
        </div>
    </div>

    <div class="kpi-card">
        <h6>Net payé</h6>
        <div class="kpi-value" style="color:var(--violet);">
            
        </div>
    </div>

</div>
        <div class="d-flex justify-content-between align-items-center mb-4">
        <h4>Gestion des salaires</h4>

        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addPaie">
            + Nouvelle paie
        </button>
    </div>

<div class="section-card mb-4">
    <div class="section-title">Évolution des salaires</div>
    <canvas id="paieChart" height="90"></canvas>
</div>


<div class="section-card">
    <div class="section-title">Historique des paies</div>

    <div class="table-responsive">
        <table class="table finance-table">
            <thead>
                <tr>
                    <th>Employé</th>
                    <th>Période</th>
                    <th>Brut</th>
                    <th>Primes</th>
                    <th>Retenues</th>
                    <th>Net</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $paies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($p->user->name); ?></td>
                    <td>
                        <?php echo e($p->periode_start->format('d/m')); ?> -
                        <?php echo e($p->periode_end->format('d/m/Y')); ?>

                    </td>

                    <td><?php echo e(number_format($p->salaire_brut,0,',',' ')); ?></td>
                    <td style="color:#177f43;">
                        +<?php echo e(number_format($p->total_primes,0,',',' ')); ?>

                    </td>
                    <td style="color:#a32d2d;">
                        -<?php echo e(number_format($p->total_retenues,0,',',' ')); ?>

                    </td>
                    <td style="font-weight:800;color:var(--violet);">
                        <?php echo e(number_format($p->salaire_net,0,',',' ')); ?>

                    </td>

                    <td>
                        <span class="badge bg-<?php echo e($p->statut == 'payé' ? 'success' : 'warning'); ?>">
                            <?php echo e($p->statut ?? 'brouillon'); ?>

                        </span>
                    </td>
                    <td>
                       <a href="<?php echo e(route('admin.paies.fiche', $p->user->id)); ?>" class="btn btn-sm btn-outline-dark">
                                         <i class="bi bi-file-pdf me-1"></i>
                                    </a>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            Aucune paie enregistrée
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="addPaie">
    <div class="modal-dialog">
        <div class="modal-content p-3">

            <form method="POST" action="<?php echo e(route('admin.paie.store')); ?>">
                <?php echo csrf_field(); ?>

                <div class="mb-2">
                    <label>Employé</label>
                    <select name="user_id" class="form-control">
                        <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($u->id); ?>"><?php echo e($u->name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <input name="periode_start" type="date" class="form-control mb-2">
                <input name="periode_end" type="date" class="form-control mb-2">

                <input name="salaire_brut" type="number" class="form-control mb-2" placeholder="Salaire brut">
                <input name="total_primes" type="number" class="form-control mb-2" placeholder="Primes">
                <input name="total_retenues" type="number" class="form-control mb-2" placeholder="Retenues">

                <button class="btn btn-success w-100">Enregistrer</button>
            </form>

        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const months = <?php echo json_encode($months, 15, 512) ?>;

new Chart(document.getElementById('paieChart'), {
    type: 'line',
    data: {
        labels: months.map(m => m.label),
        datasets: [
            {
                label: 'Salaires nets',
                data: months.map(m => m.net),
                borderColor: '#6B46C1',
                fill: true,
                backgroundColor: 'rgba(107,70,193,0.1)',
                tension: 0.4
            }
        ]
    }
});
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.apps', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u469701317/domains/ilyken.com/public_html/resources/views/admin/finances/paie.blade.php ENDPATH**/ ?>