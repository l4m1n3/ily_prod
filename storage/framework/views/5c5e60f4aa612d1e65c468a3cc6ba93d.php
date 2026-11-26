<?php $__env->startSection('title', 'Prestations planifiées'); ?>

<?php $__env->startSection('content'); ?>

<?php
    $statusConfig = [
        'pending'   => ['label' => 'En attente', 'bg' => '#FEF3C7', 'color' => '#D97706', 'dot' => '#F59E0B'],
        'confirmed' => ['label' => 'Confirmé',   'bg' => '#EDE9FE', 'color' => '#7C3AED', 'dot' => '#7C3AED'],
        'completed' => ['label' => 'Terminé',    'bg' => '#D1FAE5', 'color' => '#059669', 'dot' => '#10B981'],
        'cancelled' => ['label' => 'Annulé',     'bg' => '#FEE2E2', 'color' => '#DC2626', 'dot' => '#EF4444'],
    ];
?>

<style>
    :root {
        --purple-600: #7C3AED;
        --purple-700: #6D28D9;
        --purple-100: #EDE9FE;
        --purple-50: #F5F3FF;
        --dark: #1E1B4B;
        --gray-100: #F3F4F6;
        --gray-200: #E5E7EB;
        --gray-500: #6B7280;
        --gray-700: #374151;
    }

    .page-header {
        background: linear-gradient(135deg, #6D28D9 0%, #7C3AED 100%);
        border-radius: 16px;
        padding: 24px 28px;
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 24px;
    }

    .page-header h1 { font-size: 1.5rem; font-weight: 700; margin: 0; }
    .page-header p { margin: 4px 0 0; opacity: .8; font-size: .875rem; }

    .btn-primary {
        background: #fff;
        color: var(--purple-700);
        border: none;
        padding: 10px 20px;
        border-radius: 10px;
        font-weight: 600;
        font-size: .875rem;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: opacity .15s;
        white-space: nowrap;
    }

    .btn-primary:hover { opacity: .9; color: var(--purple-700); }

    .stat-card {
        background: #fff;
        border-radius: 14px;
        padding: 20px 22px;
        border: 1px solid var(--gray-200);
        box-shadow: 0 1px 4px rgba(0,0,0,.05);
    }

    .stat-card .label {
        font-size: .75rem;
        text-transform: uppercase;
        letter-spacing: .05em;
        color: var(--gray-500);
        font-weight: 600;
    }

    .stat-card .value {
        font-size: 2rem;
        font-weight: 800;
        color: var(--dark);
        line-height: 1.1;
        margin-top: 4px;
    }

    .stat-card .value.purple { color: var(--purple-600); }

    .filter-bar {
        background: #fff;
        border-radius: 14px;
        padding: 16px 20px;
        border: 1px solid var(--gray-200);
        margin-bottom: 20px;
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        align-items: flex-end;
    }

    .filter-bar input,
    .filter-bar select {
        border: 1.5px solid var(--gray-200);
        border-radius: 10px;
        padding: 9px 14px;
        font-size: .875rem;
        color: var(--gray-700);
        background: var(--gray-100);
        outline: none;
        transition: border-color .15s;
        max-width: 100%;
    }

    .filter-bar input:focus,
    .filter-bar select:focus {
        border-color: var(--purple-600);
        background: #fff;
    }

    .filter-bar .btn-filter {
        background: var(--purple-600);
        color: #fff;
        border: none;
        padding: 10px 20px;
        border-radius: 10px;
        font-weight: 600;
        font-size: .875rem;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .filter-bar .btn-reset {
        background: var(--gray-100);
        color: var(--gray-700);
        border: 1.5px solid var(--gray-200);
        padding: 10px 16px;
        border-radius: 10px;
        font-size: .875rem;
        font-weight: 500;
        cursor: pointer;
        text-decoration: none;
    }

    .table-card {
        background: #fff;
        border-radius: 14px;
        border: 1px solid var(--gray-200);
        overflow: hidden;
        box-shadow: 0 1px 4px rgba(0,0,0,.05);
    }

    /*
     * Le wrapper gère le défilement horizontal.
     * La scrollbar reste sous le tableau et la pagination reste en dehors.
     */
    .table-responsive-custom {
        width: 100%;
        max-width: 100%;
        overflow-x: auto;
        overflow-y: hidden;
        -webkit-overflow-scrolling: touch;
        scrollbar-width: auto;
        scrollbar-color: #A78BFA #F3F4F6;
    }

    .table-responsive-custom table {
        width: 100%;
        min-width: 1050px;
        border-collapse: collapse;
        white-space: nowrap;
        margin: 0;
    }

    .table-responsive-custom thead th {
        background: var(--purple-50);
        color: var(--purple-700);
        font-size: .75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .06em;
        padding: 14px 16px;
        text-align: left;
        border-bottom: 2px solid var(--purple-100);
    }

    .table-responsive-custom tbody tr {
        border-bottom: 1px solid var(--gray-100);
        transition: background .1s;
    }

    .table-responsive-custom tbody tr:last-child { border-bottom: none; }
    .table-responsive-custom tbody tr:hover { background: var(--purple-50); }

    .table-responsive-custom tbody td {
        padding: 14px 16px;
        font-size: .875rem;
        color: var(--gray-700);
        vertical-align: middle;
    }

    .table-responsive-custom th:last-child,
    .table-responsive-custom td:last-child {
        min-width: 150px;
        text-align: center;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 12px;
        border-radius: 999px;
        font-size: .75rem;
        font-weight: 600;
    }

    .status-badge .dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        display: inline-block;
        flex: 0 0 7px;
    }

    .service-name { font-weight: 600; color: var(--dark); }
    .client-info { font-size: .8rem; color: var(--gray-500); margin-top: 2px; }

    .actions-container {
        display: flex;
        gap: 6px;
        justify-content: center;
        align-items: center;
        flex-wrap: nowrap;
    }

    .action-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 32px;
        width: 32px;
        height: 32px;
        padding: 0;
        border-radius: 8px;
        border: 1.5px solid var(--gray-200);
        background: #fff;
        color: var(--gray-500);
        text-decoration: none;
        transition: all .15s;
        cursor: pointer;
    }

    .action-btn:hover {
        border-color: var(--purple-600);
        color: var(--purple-600);
        background: var(--purple-50);
    }

    .action-btn.danger:hover {
        border-color: #DC2626;
        color: #DC2626;
        background: #FEF2F2;
    }

    .actions-container form { margin: 0; }

    .alert-success {
        background: #D1FAE5;
        border: 1px solid #6EE7B7;
        color: #065F46;
        border-radius: 10px;
        padding: 12px 18px;
        margin-bottom: 20px;
        font-size: .875rem;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: var(--gray-500);
    }

    .empty-state svg { opacity: .3; margin-bottom: 16px; }
    .empty-state p { font-size: 1rem; font-weight: 500; }

    .pagination-container {
        padding: 16px 20px;
        border-top: 1px solid var(--gray-100);
        overflow-x: auto;
    }

    @media (max-width: 767.98px) {
        .page-header {
            align-items: flex-start;
            flex-direction: column;
            padding: 20px;
        }

        .page-header h1 { font-size: 1.25rem; }
        .btn-primary { white-space: normal; }
        .filter-bar { padding: 14px; }
        .filter-bar > div { width: 100%; }
        .filter-bar input,
        .filter-bar select { width: 100%; }
        .pagination-container { padding: 12px; }
    }
</style>

<div class="container-fluid px-4 py-4">

    
    <?php if(session('success')): ?>
        <div class="alert-success">
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
            </svg>
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    
    <div class="page-header">
        <div>
            <h1>📅 Prestations planifiées</h1>
            <p>Gérez les horaires de vos prestations de service</p>
        </div>

        <a href="<?php echo e(route('service-schedules.create')); ?>" class="btn-primary">
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
            </svg>
            Nouvelle prestation
        </a>
    </div>

    
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="stat-card">
                <div class="label">Total</div>
                <div class="value"><?php echo e($stats['total']); ?></div>
            </div>
        </div>

        <div class="col-6 col-md-3">
            <div class="stat-card">
                <div class="label">En attente</div>
                <div class="value" style="color:#D97706"><?php echo e($stats['pending']); ?></div>
            </div>
        </div>

        <div class="col-6 col-md-3">
            <div class="stat-card">
                <div class="label">Confirmées</div>
                <div class="value purple"><?php echo e($stats['confirmed']); ?></div>
            </div>
        </div>

        <div class="col-6 col-md-3">
            <div class="stat-card">
                <div class="label">Aujourd'hui</div>
                <div class="value" style="color:#059669"><?php echo e($stats['today']); ?></div>
            </div>
        </div>
    </div>

    
    <form method="GET" action="<?php echo e(route('service-schedules.index')); ?>">
        <div class="filter-bar">
            <div>
                <input
                    type="text"
                    name="search"
                    placeholder="Rechercher client, service..."
                    value="<?php echo e(request('search')); ?>"
                    style="min-width:240px"
                >
            </div>

            <div>
                <select name="status">
                    <option value="">Tous les statuts</option>
                    <?php $__currentLoopData = ['pending' => 'En attente', 'confirmed' => 'Confirmé', 'completed' => 'Terminé', 'cancelled' => 'Annulé']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $val => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($val); ?>" <?php if(request('status') === $val): echo 'selected'; endif; ?>>
                            <?php echo e($label); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div>
                <input type="date" name="date" value="<?php echo e(request('date')); ?>">
            </div>

            <button type="submit" class="btn-filter">
                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <circle cx="11" cy="11" r="8"/>
                    <path stroke-linecap="round" d="m21 21-4.35-4.35"/>
                </svg>
                Filtrer
            </button>

            <a href="<?php echo e(route('service-schedules.index')); ?>" class="btn-reset">Réinitialiser</a>
        </div>
    </form>

    
    <div class="table-card">
        <?php if($schedules->isEmpty()): ?>
            <div class="empty-state">
                <svg width="64" height="64" fill="none" stroke="#7C3AED" stroke-width="1.5" viewBox="0 0 24 24">
                    <rect x="3" y="4" width="18" height="18" rx="2"/>
                    <path stroke-linecap="round" d="M16 2v4M8 2v4M3 10h18"/>
                </svg>
                <p>Aucune prestation planifiée</p>
            </div>
        <?php else: ?>
            
            <div class="table-responsive-custom">
                <table>
                    <thead>
                        <tr>
                            <th>Service</th>
                            <th>Client</th>
                            <th>Date &amp; Heure</th>
                            <th>Adresse</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php $__currentLoopData = $schedules; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $schedule): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                $cfg = $statusConfig[$schedule->status] ?? [
                                    'label' => ucfirst($schedule->status ?? 'Inconnu'),
                                    'bg' => '#F3F4F6',
                                    'color' => '#374151',
                                    'dot' => '#6B7280',
                                ];
                            ?>

                            <tr>
                                
                                <td>
                                    <div class="service-name"><?php echo e($schedule->service->name ?? '—'); ?></div>
                                    <?php if($schedule->sale): ?>
                                        <div class="client-info">Vente #<?php echo e($schedule->sale->id); ?></div>
                                    <?php endif; ?>
                                </td>

                                
                                <td>
                                    <div style="font-weight:500;color:var(--dark)">
                                        <?php echo e($schedule->client_name ?? 'Anonyme'); ?>

                                    </div>
                                    <div class="client-info">📞 <?php echo e($schedule->contact_number ?? '—'); ?></div>
                                </td>

                                
                                <td>
                                    <div style="font-weight:600;color:var(--dark)">
                                        <?php echo e(\Carbon\Carbon::parse($schedule->scheduled_date)->translatedFormat('d M Y')); ?>

                                    </div>
                                    <?php if($schedule->scheduled_time): ?>
                                        <div class="client-info">
                                            🕐 <?php echo e(substr($schedule->scheduled_time, 0, 5)); ?>

                                        </div>
                                    <?php endif; ?>
                                </td>

                                
                                <td>
                                    <div
                                        style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:180px"
                                        title="<?php echo e($schedule->address); ?>"
                                    >
                                        📍 <?php echo e($schedule->address ?? '—'); ?>

                                    </div>
                                </td>

                                
                                <td>
                                    <span class="status-badge" style="background:<?php echo e($cfg['bg']); ?>;color:<?php echo e($cfg['color']); ?>">
                                        <span class="dot" style="background:<?php echo e($cfg['dot']); ?>"></span>
                                        <?php echo e($cfg['label']); ?>

                                    </span>
                                </td>

                                
                                <td>
                                    <div class="actions-container">
                                        
                                        <a
                                            href="<?php echo e(route('service-schedules.show', $schedule)); ?>"
                                            class="action-btn"
                                            title="Voir"
                                            aria-label="Voir la prestation"
                                        >
                                            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0z"/>
                                                <path stroke-linecap="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542-7z"/>
                                            </svg>
                                        </a>

                                        
                                        <a
                                            href="<?php echo e(route('service-schedules.edit', $schedule)); ?>"
                                            class="action-btn"
                                            title="Modifier"
                                            aria-label="Modifier la prestation"
                                        >
                                            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" d="M11 5H6a2 2 0 0 0-2 2v11a2 2 0 0 0 2 2h11a2 2 0 0 0 2-2v-5m-1.414-9.414a2 2 0 1 1 2.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                        </a>

                                        
                                        <form
                                            method="POST"
                                            action="<?php echo e(route('service-schedules.destroy', $schedule)); ?>"
                                            onsubmit="return confirm('Supprimer cette prestation ?')"
                                        >
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>

                                            <button
                                                type="submit"
                                                class="action-btn danger"
                                                title="Supprimer"
                                                aria-label="Supprimer la prestation"
                                            >
                                                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" d="M19 7l-.867 12.142A2 2 0 0 1 16.138 21H7.862a2 2 0 0 1-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v3M4 7h16"/>
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>

            
            <?php if($schedules->hasPages()): ?>
                <div class="pagination-container">
                    <?php echo e($schedules->links('pagination::bootstrap-5')); ?>

                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u469701317/domains/ilyken.com/public_html/resources/views/schedules/index.blade.php ENDPATH**/ ?>