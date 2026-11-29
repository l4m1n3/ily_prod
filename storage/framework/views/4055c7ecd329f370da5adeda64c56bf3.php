<?php $__env->startSection('title', 'Finances & Rapports'); ?>

<?php $__env->startSection('content'); ?>

<style>
    :root { --violet: #6B46C1; --violet-light: #EEEDFE; --violet-hover: #5A3AA6; }

    /* ── Header ── */
    .fin-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px; }

    /* ── Période selector ── */
    .period-nav {
        display: flex; align-items: center; gap: 6px;
        background: #f7f4ff; border-radius: 12px; padding: 4px;
    }
    .period-btn {
        padding: 7px 16px; border-radius: 9px;
        font-size: 12px; font-weight: 600; border: none;
        background: transparent; color: #9e8fc0; cursor: pointer;
        transition: all 0.15s;
    }
    .period-btn.active {
        background: #fff; color: var(--violet);
        box-shadow: 0 2px 8px rgba(107,70,193,0.12);
    }

    /* ── KPIs ── */
    .kpi-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 28px; }
    .kpi-card {
        background: #fff; border-radius: 14px;
        border: 1px solid #e8e4f7; padding: 20px;
        box-shadow: 0 2px 12px rgba(107,70,193,0.06);
        position: relative; overflow: hidden;
    }
    .kpi-card::before {
        content: ''; position: absolute;
        top: 0; left: 0; right: 0; height: 3px;
    }
    .kpi-card.violet::before { background: var(--violet); }
    .kpi-card.green::before  { background: #639922; }
    .kpi-card.red::before    { background: #E24B4A; }
    .kpi-card.amber::before  { background: #EF9F27; }

    .kpi-icon {
        width: 38px; height: 38px; border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        font-size: 17px; margin-bottom: 12px;
    }
    .kpi-label { font-size: 11px; font-weight: 600; color: #9e8fc0; text-transform: uppercase; letter-spacing: 0.07em; margin-bottom: 6px; }
    .kpi-value { font-size: 22px; font-weight: 800; color: #2d2d2d; line-height: 1; }
    .kpi-sub   { font-size: 11px; color: #b0a0d0; margin-top: 5px; }
    .kpi-trend {
        display: inline-flex; align-items: center; gap: 3px;
        font-size: 11px; font-weight: 600; padding: 2px 8px;
        border-radius: 99px; margin-top: 6px;
    }
    .trend-up   { background: #EAF3DE; color: #3B6D11; }
    .trend-down { background: #FCEBEB; color: #A32D2D; }

    /* ── Panels ── */
    .panel {
        background: #fff; border-radius: 16px;
        border: 1px solid #e8e4f7;
        box-shadow: 0 4px 20px rgba(107,70,193,0.07);
        overflow: hidden; margin-bottom: 24px;
    }
    .panel-header {
        padding: 16px 20px; border-bottom: 1px solid #f0ebff;
        background: #faf8ff;
        display: flex; align-items: center; justify-content: space-between;
        flex-wrap: wrap; gap: 10px;
    }
    .panel-title { font-size: 15px; font-weight: 600; color: #2d2d2d; }

    /* ── Grille 2 colonnes ── */
    .two-col { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 24px; }
    .three-col { display: grid; grid-template-columns: 2fr 1fr; gap: 20px; margin-bottom: 24px; }

    /* ── Charts ── */
    .chart-wrap { padding: 20px; }
    .chart-container { position: relative; height: 240px; }

    /* ── Boutons ── */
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

    /* ── Table dépenses ── */
    .exp-table { width: 100%; border-collapse: collapse; }
    .exp-table thead tr { background: #f7f4ff; }
    .exp-table th {
        padding: 11px 18px; font-size: 11px; font-weight: 700;
        color: var(--violet); text-transform: uppercase;
        letter-spacing: 0.06em; border-bottom: 1px solid #f0ebff; white-space: nowrap;
    }
    .exp-table td {
        padding: 12px 18px; font-size: 13px; color: #2d2d2d;
        border-bottom: 1px solid #f7f4ff; vertical-align: middle;
    }
    .exp-table tbody tr:last-child td { border-bottom: none; }
    .exp-table tbody tr:hover { background: #faf8ff; }

    .badge-exp {
        display: inline-flex; align-items: center; gap: 5px;
        padding: 3px 10px; border-radius: 99px;
        font-size: 11px; font-weight: 600;
    }
    .exp-livraison { background: #EEEDFE; color: #534AB7; }
    .exp-materiel  { background: #FAEEDA; color: #854F0B; }
    .exp-salaire   { background: #EAF3DE; color: #3B6D11; }
    .exp-autre     { background: #f0ebff; color: #7c6fa0; }

    /* ── Toolbar ── */
    .toolbar { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
    .toolbar input[type=text] {
        padding: 8px 14px; border: 1px solid #e0d9f7;
        border-radius: 10px; font-size: 13px;
        background: #faf8ff; color: #2d2d2d;
        outline: none; width: 190px; transition: border-color 0.15s;
    }
    .toolbar input:focus { border-color: var(--violet); }
    .toolbar select {
        padding: 8px 12px; border: 1px solid #e0d9f7;
        border-radius: 10px; font-size: 13px;
        background: #faf8ff; color: #2d2d2d; outline: none; cursor: pointer;
    }

    /* ── Action btns ── */
    .action-btns { display: flex; gap: 6px; }
    .btn-icon {
        width: 30px; height: 30px; border-radius: 8px;
        border: 1px solid #e0d9f7; background: #faf8ff;
        cursor: pointer; display: flex; align-items: center; justify-content: center;
        color: #9e8fc0; font-size: 13px; transition: all 0.15s;
    }
    .btn-icon:hover { background: var(--violet-light); color: var(--violet); border-color: var(--violet); }
    .btn-icon.danger:hover { background: #FCEBEB; color: #A32D2D; border-color: #E24B4A; }

    /* ── Récapitulatif catégories ── */
    .cat-row {
        display: flex; align-items: center;
        gap: 12px; padding: 13px 20px;
        border-bottom: 1px solid #f7f4ff;
    }
    .cat-row:last-child { border-bottom: none; }
    .cat-icon {
        width: 36px; height: 36px; border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        font-size: 16px; flex-shrink: 0;
    }
    .cat-info { flex: 1; }
    .cat-name  { font-size: 13px; font-weight: 600; color: #2d2d2d; }
    .cat-bar-bg {
        height: 5px; background: #f0ebff; border-radius: 99px;
        overflow: hidden; margin-top: 5px;
    }
    .cat-bar { height: 100%; border-radius: 99px; }
    .cat-amount { font-size: 13px; font-weight: 700; white-space: nowrap; }
    .cat-pct    { font-size: 11px; color: #9e8fc0; white-space: nowrap; }

    /* ── Top ventes ── */
    .top-row {
        display: flex; align-items: center; gap: 12px;
        padding: 11px 20px; border-bottom: 1px solid #f7f4ff;
    }
    .top-row:last-child { border-bottom: none; }
    .top-rank {
        width: 26px; height: 26px; border-radius: 8px;
        background: var(--violet-light); color: var(--violet);
        font-size: 12px; font-weight: 800;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
    }
    .top-name  { font-size: 13px; font-weight: 600; color: #2d2d2d; flex: 1; }
    .top-count { font-size: 12px; color: #9e8fc0; }
    .top-amt   { font-size: 13px; font-weight: 700; color: var(--violet); white-space: nowrap; }

    /* ── Modal ── */
    .modal-content { border-radius: 16px; border: none; }
    .modal-header-violet {
        background: linear-gradient(135deg, #6B46C1, #9F7AEA);
        border-radius: 16px 16px 0 0; padding: 16px 20px;
    }
    .form-label-s { font-size: 13px; font-weight: 600; color: #5a4a7a; margin-bottom: 5px; display: block; }
    .form-control-s {
        width: 100%; padding: 9px 14px;
        border: 1px solid #e0d9f7; border-radius: 10px;
        font-size: 14px; color: #2d2d2d; outline: none;
        transition: border-color 0.15s; background: #faf8ff;
    }
    .form-control-s:focus { border-color: var(--violet); background: #fff; }
    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
    .form-group { margin-bottom: 16px; }

    /* ── Toast ── */
    #fin-toast {
        position: fixed; top: 20px; right: 20px;
        background: #3B6D11; color: white;
        padding: 12px 22px; border-radius: 12px;
        font-size: 14px; font-weight: 500;
        display: none; z-index: 9999;
        box-shadow: 0 4px 20px rgba(0,0,0,0.15);
    }

    /* ── Solde indicator ── */
    .solde-box {
        padding: 20px; text-align: center;
    }
    .solde-label { font-size: 12px; font-weight: 700; color: #9e8fc0; text-transform: uppercase; letter-spacing: 0.07em; margin-bottom: 8px; }
    .solde-value { font-size: 30px; font-weight: 800; line-height: 1; }
    .solde-sub   { font-size: 12px; color: #b0a0d0; margin-top: 6px; }

    @media (max-width: 900px) {
        .kpi-grid { grid-template-columns: 1fr 1fr; }
        .two-col, .three-col { grid-template-columns: 1fr; }
        .form-row { grid-template-columns: 1fr; }
    }
</style>

<div id="fin-toast">✓ Dépense enregistrée</div>

<?php if(session('error')): ?>
<div id="fin-toast-error" style="position:fixed;top:20px;right:20px;background:#A32D2D;color:white;padding:12px 22px;border-radius:12px;font-size:14px;font-weight:500;z-index:9999;box-shadow:0 4px 20px rgba(0,0,0,0.15);">
    ✕ <?php echo e(session('error')); ?>

</div>
<script>setTimeout(() => document.getElementById('fin-toast-error')?.remove(), 4000);</script>
<?php endif; ?>


<div class="fin-header">
    <div>
        <h4 class="fw-bold mb-0">Finances & Rapports</h4>
        <small class="text-muted">
            <?php if($isStaff): ?>
                Dépenses du jour — <?php echo e(now()->format('d/m/Y')); ?>

            <?php else: ?>
                Tableau de bord financier — <?php echo e(now()->format('d/m/Y')); ?>

            <?php endif; ?>
        </small>
    </div>
    <div class="d-flex align-items-center gap-3">

    
<?php if(!$isStaff): ?>
<div style="display:flex; flex-direction:column; gap:8px;">

    <div class="period-nav" id="period-nav">
        <button class="period-btn <?php echo e($period === 'day'     ? 'active' : ''); ?>" onclick="setPeriod(this,'day')">Aujourd'hui</button>
        <button class="period-btn <?php echo e($period === 'week'    ? 'active' : ''); ?>" onclick="setPeriod(this,'week')">7 jours</button>
        <button class="period-btn <?php echo e($period === 'month'   ? 'active' : ''); ?>" onclick="setPeriod(this,'month')">Ce mois</button>
        <button class="period-btn <?php echo e($period === 'quarter' ? 'active' : ''); ?>" onclick="setPeriod(this,'quarter')">Trimestre</button>
        <button class="period-btn <?php echo e($period === 'year'    ? 'active' : ''); ?>" onclick="setPeriod(this,'year')">Année</button>
        <button class="period-btn <?php echo e($period === 'custom'  ? 'active' : ''); ?>" onclick="toggleCustomRange(this)">
            <i class="fas fa-calendar-alt"></i> Personnalisé
        </button>
    </div>

    
    <div id="custom-range-box"
         style="display:<?php echo e($period === 'custom' ? 'flex' : 'none'); ?>;
                align-items:center; gap:10px; flex-wrap:wrap;
                background:#faf8ff; border:1px solid #e8e4f7;
                border-radius:12px; padding:12px 16px;">

        <span style="font-size:12px;font-weight:600;color:#9e8fc0;white-space:nowrap;">
            <i class="fas fa-calendar-day me-1"></i> Du
        </span>
        <input type="date" id="custom-start"
               value="<?php echo e($startDate ?? ''); ?>"
               class="form-control-s" style="width:160px;padding:7px 12px;">

        <span style="font-size:12px;font-weight:600;color:#9e8fc0;">au</span>

        <input type="date" id="custom-end"
               value="<?php echo e($endDate ?? ''); ?>"
               class="form-control-s" style="width:160px;padding:7px 12px;">

        <button class="btn-violet" style="padding:7px 16px;" onclick="applyCustomRange()">
            <i class="fas fa-check"></i> Appliquer
        </button>

        <button class="btn-icon" title="Fermer" onclick="closeCustomRange()">
            <i class="fas fa-times"></i>
        </button>
    </div>

</div>
<?php endif; ?>

        <?php if(!$isStaff): ?>
       <a href="<?php echo e(route('expenses.Globalexport', ['period' => $period, 'start_date' => $startDate ?? null, 'end_date' => $endDate ?? null])); ?>" class="btn-violet">
            <i class="fas fa-chart-bar"></i> Export rapport financier
        </a>
        <a href="<?php echo e(route('expenses.export', ['period' => $period, 'start_date' => $startDate ?? null, 'end_date' => $endDate ?? null])); ?>" class="btn-outline-violet">
            <i class="fas fa-file-excel"></i> Export Excel
        </a>
        <?php endif; ?>
        <button class="btn-outline-violet"
                data-bs-toggle="modal"
                data-bs-target="#modalTransfer">
            <i class="fas fa-money-bill-transfer"></i>
            Transfert
        </button>
        <button class="btn-violet" data-bs-toggle="modal" data-bs-target="#modalDepense">
            <i class="fas fa-plus"></i> Nouvelle dépense
        </button>
    </div>
</div>


<div class="kpi-grid">
    <div class="kpi-card violet">
        <div class="kpi-icon" style="background:#EEEDFE;">
            <i class="fas fa-wallet" style="color:#6B46C1;"></i>
        </div>
        <div class="kpi-label">Cash disponible</div>
        <div class="kpi-value"><?php echo e(number_format($cashAvailable, 0, ',', ' ')); ?></div>
        <div class="kpi-sub">FCFA en caisse</div>
    </div>

    <?php $__currentLoopData = $methodBalances; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mb): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="kpi-card violet" title="Encaissé <?php echo e(number_format($mb['entrees'], 0, ',', ' ')); ?> · Décaissé <?php echo e(number_format($mb['sorties'], 0, ',', ' ')); ?>">
        <div class="kpi-icon" style="background:#EEEDFE;">
            <i class="fas fa-university" style="color:var(--violet);"></i>
        </div>
        <div class="kpi-label">Solde <?php echo e($mb['label']); ?></div>
        <div class="kpi-value" style="<?php echo e($mb['solde'] < 0 ? 'color:#A32D2D;' : ''); ?>"><?php echo e(number_format($mb['solde'], 0, ',', ' ')); ?></div>
        <div class="kpi-sub">− <?php echo e(number_format($mb['sorties'], 0, ',', ' ')); ?> décaissés</div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    <div class="kpi-card violet">
        <div class="kpi-icon" style="background:#EEEDFE;">
            <i class="fas fa-cash-register" style="color:var(--violet);"></i>
        </div>
        <div class="kpi-label">Dépenses caisse</div>
        <div class="kpi-value"><?php echo e(number_format($totalPaidcaisse, 0, ',', ' ')); ?></div>
    </div>

    
    <?php if(!$isStaff): ?>
    <div class="kpi-card violet">
        <div class="kpi-icon" style="background:#EEEDFE;">
            <i class="fas fa-cash-register" style="color:var(--violet);"></i>
        </div>
        <div class="kpi-label">Chiffre d'affaires</div>
        <div class="kpi-value"><?php echo e(number_format($totalRevenue, 0, ',', ' ')); ?></div>
        <div class="kpi-sub">FCFA — <?php echo e($period === 'day' ? "aujourd'hui" : ($period === 'week' ? 'cette semaine' : ($period === 'month' ? 'ce mois' : ($period === 'quarter' ? 'ce trimestre' : 'cette année')))); ?></div>
        <div class="kpi-trend trend-up">↑ <?php echo e($revenueGrowth); ?>% vs période préc.</div>
    </div>
    <?php endif; ?>

    <div class="kpi-card red">
        <div class="kpi-icon" style="background:#FCEBEB;">
            <i class="fas fa-arrow-trend-down" style="color:#E24B4A;"></i>
        </div>
        <div class="kpi-label">Dépenses totales</div>
        <div class="kpi-value" style="color:#E24B4A;"><?php echo e(number_format($totalExpenses, 0, ',', ' ')); ?></div>
        <div class="kpi-sub">FCFA</div>
        <div class="kpi-trend trend-down"><?php echo e($expenseCount); ?> opération(s)</div>
    </div>

    <?php if(!$isStaff): ?>
    <div class="kpi-card green">
        <div class="kpi-icon" style="background:#EAF3DE;">
            <i class="fas fa-sack-dollar" style="color:#639922;"></i>
        </div>
        <div class="kpi-label">Bénéfice net</div>
        <div class="kpi-value" style="color:<?php echo e($profit >= 0 ? '#639922' : '#E24B4A'); ?>;">
            <?php echo e(number_format($profit, 0, ',', ' ')); ?>

        </div>
        <div class="kpi-sub">FCFA</div>
        <div class="kpi-trend <?php echo e($profit >= 0 ? 'trend-up' : 'trend-down'); ?>">
            <?php echo e($profit >= 0 ? '↑ Positif' : '↓ Déficit'); ?>

        </div>
    </div>
    <?php endif; ?>
</div>


<?php if($isStaff): ?>
<div style="margin-bottom:20px;padding:10px 16px;background:#faf8ff;border-radius:12px;border:1px solid #e8e4f7;font-size:13px;color:#9e8fc0;">
    <i class="fas fa-calendar-day me-2" style="color:var(--violet);"></i>
    Vos indicateurs (CA, caisse) portent sur <strong style="color:var(--violet);">aujourd'hui</strong>.
    La liste ci-dessous inclut vos dépenses des <strong style="color:var(--violet);">30 derniers jours</strong> pour correction éventuelle du statut.
</div>

<div class="kpi-card amber" style="margin-bottom:20px;">
    <div class="kpi-icon" style="background:#FDF3E3;">
        <i class="fas fa-history" style="color:#EF9F27;"></i>
    </div>
    <div class="kpi-label">Dépenses de la veille</div>
    <div class="kpi-value" style="color:#EF9F27;"><?php echo e(number_format($depenseVeille, 0, ',', ' ')); ?></div>
    <div class="kpi-sub">FCFA — <?php echo e(\Carbon\Carbon::yesterday()->format('d/m/Y')); ?></div>
</div>
<?php endif; ?>


<div class="three-col">

    
    <div class="panel">
        <div class="panel-header">
            <span class="panel-title">
                <i class="fas fa-pie-chart me-2" style="color:var(--violet);"></i>
                Dépenses
            </span>
        </div>
        <div class="chart-wrap" style="padding-bottom:8px;">
            <div class="chart-container" style="height:160px;">
                <canvas id="expenseDonut"></canvas>
            </div>
        </div>
        <?php
            $catIcons  = ['livraison'=>'🚚','materiel'=>'🔧','salaire'=>'👤','autre'=>'📦','commande'=>'🛒'];
            $catColors = ['livraison'=>'#7F77DD','materiel'=>'#EF9F27','salaire'=>'#639922','autre'=>'#9e8fc0','commande'=>'#D85A30'];
            $catLabels = ['livraison'=>'Livraison','materiel'=>'Matériel','salaire'=>'Salaires','autre'=>'Autre','commande'=>'Réapprovisionnement'];
            $totalExp  = $expensesByType->sum('total');
        ?>
        <?php $__currentLoopData = $expensesByType; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php
            $pct = $totalExp > 0 ? round($cat->total / $totalExp * 100) : 0;
            $key = $cat->type;
        ?>
        <div class="cat-row">
            <div class="cat-icon" style="background:<?php echo e($catColors[$key] ?? '#9e8fc0'); ?>22;">
                <?php echo e($catIcons[$key] ?? '📦'); ?>

            </div>
            <div class="cat-info">
                <div class="cat-name"><?php echo e($catLabels[$key] ?? ucfirst($key)); ?></div>
                <div class="cat-bar-bg">
                    <div class="cat-bar" style="width:<?php echo e($pct); ?>%;background:<?php echo e($catColors[$key] ?? '#9e8fc0'); ?>;"></div>
                </div>
            </div>
            <div style="text-align:right;">
                <div class="cat-amount" style="color:<?php echo e($catColors[$key] ?? '#2d2d2d'); ?>;">
                    <?php echo e(number_format($cat->total, 0, ',', ' ')); ?>

                </div>
                <div class="cat-pct"><?php echo e($pct); ?>%</div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>


<div class="two-col">

    
    <div class="panel">
        <div class="panel-header">
            <span class="panel-title">
                <i class="fas fa-list-ul me-2" style="color:var(--violet);"></i>
                Dépenses récentes
            </span>
            <div class="toolbar">
                <input type="text" id="exp-search" placeholder="Rechercher..." oninput="filterExpenses()">
                <select id="exp-type-filter" onchange="filterExpenses()">
                    <option value="">Tous types</option>
                    <option value="livraison">Livraison</option>
                    <option value="materiel">Matériel</option>
                    <option value="salaire">Salaire</option>
                    <option value="autre">Autre</option>
                </select>
            </div>
        </div>
        <div style="overflow-x:auto;">
            <table class="exp-table">
                <thead>
                    <tr>
                        <th>Intitulé</th>
                        <th>Type</th>
                        <th>Montant</th>
                        <th>Paiement</th>
                        <th>Date</th>
                        <th>Users</th>
                        <th>Statut</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody id="exp-tbody">
                    <?php $__empty_1 = true; $__currentLoopData = $expenses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $exp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr data-title="<?php echo e(strtolower($exp->title)); ?>" data-type="<?php echo e($exp->type); ?>">
                        <td style="font-weight:600;"><?php echo e($exp->title); ?></td>
                        <td>
                            <span class="badge-exp exp-<?php echo e($exp->type); ?>">
                                <?php echo e($catIcons[$exp->type] ?? '📦'); ?>

                                <?php echo e($catLabels[$exp->type] ?? ucfirst($exp->type)); ?>

                            </span>
                        </td>
                        <td style="font-weight:700;color:#E24B4A;">
                            - <?php echo e(number_format($exp->amount, 0, ',', ' ')); ?> FCFA
                        </td>
                        <td style="font-size:12px;"><?php echo e(\App\Support\PaymentMethod::label($exp->payment_method)); ?></td>
                        <td style="font-size:12px;color:#9e8fc0;">
                            <?php echo e(\Carbon\Carbon::parse($exp->expense_date)->format('d/m/Y')); ?>

                        </td>
                        <td style="font-size:12px;color:#9e8fc0;">
                            <?php echo e($exp->user->name ?? '—'); ?>

                        </td>
                        <td>
                            <span class="badge <?php echo e($exp->status === 'payé' ? 'bg-success' : 'bg-warning'); ?>">
                                <?php echo e($exp->status === 'payé' ? 'Payé' : 'Non payé'); ?>

                            </span>
                        </td>
                        <td>
                            <div class="action-btns">
                               <button class="btn-icon"
                                    onclick='openEditExpense(<?php echo json_encode($exp, 15, 512) ?>)'>
                                    <i class="fas fa-pencil"></i>
                                </button>
                                <button class="btn-icon danger" title="Supprimer"
                                    onclick="deleteExpense(<?php echo e($exp->id); ?>)">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="8" style="padding:40px;text-align:center;color:#b0a0d0;">
                        Aucune dépense enregistrée
                    </td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <div class="px-4 py-3" style="border-top:1px solid #f0ebff;">
             <?php if($expenses->hasPages()): ?>
                <?php echo e($expenses->links('pagination::bootstrap-5')); ?>

            <?php endif; ?>
        </div>
    </div>

    
    <div class="panel">
        <div class="panel-header">
            <span class="panel-title">
                <i class="fas fa-trophy me-2" style="color:#EF9F27;"></i>
                Top ventes
            </span>
        </div>

        <div style="padding:14px 0 4px 0;">
            <div style="padding:0 20px 8px;font-size:11px;font-weight:700;color:#9e8fc0;text-transform:uppercase;letter-spacing:0.06em;">
                Produits
            </div>
            <?php $__empty_1 = true; $__currentLoopData = $topProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="top-row">
                <div class="top-rank"><?php echo e($i + 1); ?></div>
                <div class="top-name"><?php echo e($p->product->name ?? '—'); ?></div>
                <div class="top-count"><?php echo e($p->total_qty); ?> unités</div>
                <div class="top-amt"><?php echo e(number_format($p->total_revenue, 0, ',', ' ')); ?> FCFA</div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div style="padding:20px;text-align:center;color:#b0a0d0;font-size:13px;">Aucune vente </div>
            <?php endif; ?>
        </div>

        <div style="padding:14px 0 4px 0;border-top:1px solid #f7f4ff;">
            <div style="padding:0 20px 8px;font-size:11px;font-weight:700;color:#9e8fc0;text-transform:uppercase;letter-spacing:0.06em;">
                Services
            </div>
            <?php $__empty_1 = true; $__currentLoopData = $topServices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="top-row">
                <div class="top-rank"><?php echo e($i + 1); ?></div>
                <div class="top-name"><?php echo e($s->service->name ?? '—'); ?></div>
                <div class="top-count"><?php echo e($s->total_qty); ?>×</div>
                <div class="top-amt"><?php echo e(number_format($s->total_revenue, 0, ',', ' ')); ?> FCFA</div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div style="padding:20px;text-align:center;color:#b0a0d0;font-size:13px;">Aucun service </div>
            <?php endif; ?>
        </div>

        
        <div style="margin:12px 16px;border-radius:12px;background:<?php echo e($profit >= 0 ? '#EAF3DE' : '#FCEBEB'); ?>;border:1px solid <?php echo e($profit >= 0 ? '#c0dd97' : '#F7C1C1'); ?>;">
            <div class="solde-box">
                <div class="solde-label">Solde net </div>
                <div class="solde-value" style="color:<?php echo e($profit >= 0 ? '#3B6D11' : '#A32D2D'); ?>;">
                    <?php echo e($profit >= 0 ? '+' : ''); ?><?php echo e(number_format($profit, 0, ',', ' ')); ?> FCFA
                </div>
                <div class="solde-sub">CA <?php echo e(number_format($totalRevenue, 0, ',', ' ')); ?> − Dépenses <?php echo e(number_format($totalExpenses, 0, ',', ' ')); ?></div>
            </div>
        </div>
    </div>

</div>


<?php if(!empty($cashDaily)): ?>
<?php
    $fmtC = fn ($v) => number_format($v, 0, ',', ' ');
    $sumC = fn ($k) => array_sum(array_column($cashDaily, $k));
?>
<div class="panel" style="margin-bottom:24px;">
    <div class="panel-header">
        <span class="panel-title">
            <i class="fas fa-calendar-day me-2" style="color:var(--violet);"></i>
            Caisse (espèces) jour par jour
        </span>
        <span style="font-size:12px;color:#9e8fc0;">
            <?php echo e($cashDaily[0]['date']->format('d/m/Y')); ?> → <?php echo e(end($cashDaily)['date']->format('d/m/Y')); ?>

        </span>
    </div>
    <div style="overflow-x:auto;max-height:420px;">
        <table class="exp-table">
            <thead>
                <tr>
                    <th>Jour</th>
                    <th style="text-align:right;">Ouverture</th>
                    <th style="text-align:right;">Ventes espèces</th>
                    <th style="text-align:right;">Dépenses espèces</th>
                    <th style="text-align:right;">Transferts entrants</th>
                    <th style="text-align:right;">Transferts sortants</th>
                    <th style="text-align:right;">Clôture</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $cashDaily; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td style="font-weight:600;"><?php echo e(ucfirst($d['date']->translatedFormat('D d/m'))); ?></td>
                    <td style="text-align:right;color:#9e8fc0;"><?php echo e($fmtC($d['opening'])); ?></td>
                    <td style="text-align:right;color:#3B6D11;"><?php echo e($d['sales'] ? '+ ' . $fmtC($d['sales']) : '—'); ?></td>
                    <td style="text-align:right;color:#E24B4A;"><?php echo e($d['expenses'] ? '− ' . $fmtC($d['expenses']) : '—'); ?></td>
                    <td style="text-align:right;"><?php echo e($d['transfers_in'] ? '+ ' . $fmtC($d['transfers_in']) : '—'); ?></td>
                    <td style="text-align:right;"><?php echo e($d['transfers_out'] ? '− ' . $fmtC($d['transfers_out']) : '—'); ?></td>
                    <td style="text-align:right;font-weight:700;<?php echo e($d['closing'] < 0 ? 'color:#A32D2D;' : ''); ?>"><?php echo e($fmtC($d['closing'])); ?></td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
            <tfoot>
                <tr style="font-weight:700;background:#f7f4ff;">
                    <td style="padding:12px 16px;">Total période</td>
                    <td style="text-align:right;padding:12px 16px;"><?php echo e($fmtC($cashDaily[0]['opening'])); ?></td>
                    <td style="text-align:right;padding:12px 16px;color:#3B6D11;">+ <?php echo e($fmtC($sumC('sales'))); ?></td>
                    <td style="text-align:right;padding:12px 16px;color:#E24B4A;">− <?php echo e($fmtC($sumC('expenses'))); ?></td>
                    <td style="text-align:right;padding:12px 16px;">+ <?php echo e($fmtC($sumC('transfers_in'))); ?></td>
                    <td style="text-align:right;padding:12px 16px;">− <?php echo e($fmtC($sumC('transfers_out'))); ?></td>
                    <td style="text-align:right;padding:12px 16px;"><?php echo e($fmtC(end($cashDaily)['closing'])); ?></td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
<?php endif; ?>


<div class="panel">
    <div class="panel-header">
        <span class="panel-title">
            <i class="fas fa-money-bill-transfer me-2" style="color:var(--violet);"></i>
            Historique des transferts
        </span>
    </div>
    <div style="overflow-x:auto;">
        <table class="exp-table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>De</th>
                    <th></th>
                    <th>Vers</th>
                    <th>Montant</th>
                    <th>Note</th>
                    <th>Par</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    $methodLabels = collect(\App\Support\PaymentMethod::LABELS)
                        ->map(fn ($l, $k) => $k === 'cash' ? '💵 Caisse' : '🏦 ' . $l)->all();
                ?>
                <?php $__empty_1 = true; $__currentLoopData = $transfers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td style="font-size:12px;color:#9e8fc0;">
                        <?php echo e($t->created_at->format('d/m/Y H:i')); ?>

                    </td>
                    <td><?php echo e($methodLabels[$t->from_method] ?? $t->from_method); ?></td>
                    <td><i class="fas fa-arrow-right" style="color:#b0a0d0;"></i></td>
                    <td><?php echo e($methodLabels[$t->to_method] ?? $t->to_method); ?></td>
                    <td style="font-weight:700;color:var(--violet);">
                        <?php echo e(number_format($t->amount, 0, ',', ' ')); ?> FCFA
                    </td>
                    <td style="font-size:12px;color:#9e8fc0;"><?php echo e($t->note ?? '—'); ?></td>
                    <td style="font-size:12px;color:#9e8fc0;"><?php echo e($t->user->name ?? '—'); ?></td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="7" style="padding:40px;text-align:center;color:#b0a0d0;">
                    Aucun transfert sur cette période
                </td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="px-4 py-3" style="border-top:1px solid #f0ebff;">
        <?php if($transfers->hasPages()): ?>
            <?php echo e($transfers->links('pagination::bootstrap-5')); ?>

        <?php endif; ?>
    </div>
</div>


<div class="modal fade" id="modalDepense" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header-violet d-flex align-items-center justify-content-between">
                <h5 class="text-white fw-bold mb-0">
                    <i class="fas fa-minus-circle me-2"></i>Nouvelle dépense
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?php echo e(route('expenses.store')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <div class="modal-body p-4">
                    <div class="form-group">
                        <label class="form-label-s">Intitulé *</label>
                        <input type="text" class="form-control-s" name="title"
                               placeholder="Ex: Achat de matériaux, Salaire livreur..." required>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label-s">Montant (FCFA) *</label>
                            <input type="number" class="form-control-s" name="amount"
                                   placeholder="0" min="0" step="1" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label-s">Type *</label>
                            <select class="form-control-s" name="type" required>
                                <option value="livraison">🚚 Livraison</option>
                                <option value="materiel">🔧 Matériel</option>
                                <option value="salaire">👤 Salaire</option>
                                <option value="autre">📦 Autre</option>
                            </select>
                        </div>
                    </div>
                     <div class="form-row">
                        <div class="form-group">
                            <label class="form-label-s">Date *</label>
                            <input type="date" class="form-control-s" name="expense_date"
                                value="<?php echo e(now()->format('Y-m-d')); ?>" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label-s">Status *</label>
                            <select class="form-control-s" name="status" required>
                                <option value="" >Status Paiement</option>
                                <option value="payé">payé</option>
                                <option value="non payé">non payé</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                            <label class="form-label-s">Methode de Paiement *</label>
                            <select class="form-control-s" name="payment_method" required>
<?php $__currentLoopData = \App\Support\PaymentMethod::LABELS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($value); ?>"><?php echo e($label); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                    </div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4">
                    <button type="button" class="btn btn-light rounded-3 px-4" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn-violet px-4">
                        <i class="fas fa-check me-1"></i> Enregistrer
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


<div class="modal fade" id="modalEditExp" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header-violet d-flex justify-content-between align-items-center">
                <h5 class="text-white fw-bold mb-0">
                    <i class="fas fa-pencil me-2"></i>Modifier dépense
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <form id="edit-exp-form" method="POST">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>

                <div class="modal-body p-4">

                    <div class="form-group">
                        <label class="form-label-s">Intitulé *</label>
                        <input type="text" class="form-control-s" name="title" id="edit-title" required>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label-s">Montant *</label>
                            <input type="number" class="form-control-s" name="amount" id="edit-amount" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label-s">Type *</label>
                            <select class="form-control-s" name="type" id="edit-type" required>
                                <option value="livraison">🚚 Livraison</option>
                                <option value="materiel">🔧 Matériel</option>
                                <option value="salaire">👤 Salaire</option>
                                <option value="autre">📦 Autre</option>
                                <option value="commande">🛒 Réapprovisionnement</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label-s">Date *</label>
                            <input type="date" class="form-control-s" name="expense_date" id="edit-date" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label-s">Status *</label>
                            <select class="form-control-s" name="status" id="edit-status" required>
                                <option value="payé">payé</option>
                                <option value="non payé">non payé</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label-s">Paiement Method</label>
                        <select class="form-control-s" name="payment_method" id="edit-payment-method" required>
<?php $__currentLoopData = \App\Support\PaymentMethod::LABELS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($value); ?>"><?php echo e($label); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                </div>

                <div class="modal-footer border-0 px-4 pb-4">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn-violet">
                        <i class="fas fa-check me-1"></i> Enregistrer
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


<div class="modal fade" id="modalDeleteExp" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">
            <div class="modal-body p-4 text-center">
                <div style="font-size:36px;margin-bottom:10px;">🗑️</div>
                <h5 class="fw-bold mb-2">Supprimer cette dépense ?</h5>
                <p style="font-size:13px;color:#9e8fc0;">Cette action est irréversible.</p>
            </div>
            <div class="modal-footer border-0 px-4 pb-4 justify-content-center gap-3">
                <button type="button" class="btn btn-light rounded-3 px-4" data-bs-dismiss="modal">Annuler</button>
                <form id="delete-exp-form" method="POST" style="display:inline;">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <button type="submit" class="btn-violet px-4" style="background:#E24B4A;">
                        <i class="fas fa-trash me-1"></i> Supprimer
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="modalTransfer" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header-violet d-flex align-items-center justify-content-between">
                <h5 class="text-white fw-bold mb-0">
                    <i class="fas fa-money-bill-transfer me-2"></i>
                    Transfert de fonds
                </h5>

                <button type="button"
                        class="btn-close btn-close-white"
                        data-bs-dismiss="modal">
                </button>
            </div>

            <form action="<?php echo e(route('expenses.cash.transfer')); ?>" method="POST">
                <?php echo csrf_field(); ?>

                <div class="modal-body p-4">

                    
                    <div class="form-group">
                        <label class="form-label-s">Montant à transférer *</label>

                        <input type="number"
                               name="amount"
                               class="form-control-s"
                               placeholder="0 FCFA"
                               min="0"
                               step="1"
                               required>
                    </div>

                    
                    <div class="form-row">

                        <div class="form-group">
                            <label class="form-label-s">Depuis *</label>

                            <select name="from_method"
                                    class="form-control-s"
                                    required>
                                <option value="">Choisir</option>
                                <?php $__currentLoopData = \App\Support\PaymentMethod::LABELS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($value); ?>"><?php echo e($value === 'cash' ? '💵 Caisse' : '🏦 ' . $label); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label-s">Vers *</label>

                            <select name="to_method"
                                    class="form-control-s"
                                    required>
                                <option value="">Choisir</option>
                                <?php $__currentLoopData = \App\Support\PaymentMethod::LABELS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($value); ?>"><?php echo e($value === 'cash' ? '💵 Caisse' : '🏦 ' . $label); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>

                    </div>

                    
                    <div class="form-group">
                        <label class="form-label-s">Référence / Note</label>

                        <textarea name="note"
                                  rows="3"
                                  class="form-control-s"
                                  placeholder="Ex: dépôt caisse vers compte Nita..."></textarea>
                    </div>

                </div>

                <div class="modal-footer border-0 px-4 pb-4">

                    <button type="button"
                            class="btn btn-light rounded-3 px-4"
                            data-bs-dismiss="modal">
                        Annuler
                    </button>

                    <button type="submit" class="btn-violet px-4">
                        <i class="fas fa-check me-1"></i>
                        Effectuer le transfert
                    </button>

                </div>
            </form>

        </div>
    </div>
</div>

<script>

// ── Donut dépenses ───────────────────────────────────────────────────────────
const donutCtx = document.getElementById('expenseDonut').getContext('2d');
new Chart(donutCtx, {
    type: 'doughnut',
    data: {
        labels: expenseDonutData.labels,
        datasets: [{
            data: expenseDonutData.values,
            backgroundColor: ['#7F77DD', '#EF9F27', '#639922', '#9e8fc0'],
            borderWidth: 2,
            borderColor: '#fff',
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '65%',
        plugins: {
            legend: { display: false },
            tooltip: {
                callbacks: {
                    label: ctx => ctx.label + ' : ' + ctx.parsed.toLocaleString('fr-FR') + ' FCFA'
                }
            }
        }
    }
});

// ── Filtre dépenses ──────────────────────────────────────────────────────────
function filterExpenses() {
    const q = document.getElementById('exp-search').value.toLowerCase();
    const t = document.getElementById('exp-type-filter').value;
    document.querySelectorAll('#exp-tbody tr').forEach(row => {
        if (!row.dataset.title) return;
        const ok = row.dataset.title.includes(q) && (!t || row.dataset.type === t);
        row.style.display = ok ? '' : 'none';
    });
}

// ── Suppression dépense ──────────────────────────────────────────────────────
function deleteExpense(id) {
    document.getElementById('delete-exp-form').action = `/finances/depenses/${id}`;
    new bootstrap.Modal(document.getElementById('modalDeleteExp')).show();
}

// ── Sélecteur de période ──────────────────────────────────────────────────────
function setPeriod(btn, period) {
    document.querySelectorAll('.period-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    window.location.href = `<?php echo e(route('expenses.index')); ?>?period=${period}`;
}
function toggleCustomRange(btn) {
    document.querySelectorAll('.period-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    const box = document.getElementById('custom-range-box');
    box.style.display = box.style.display === 'none' ? 'flex' : 'none';
}

function closeCustomRange() {
    document.getElementById('custom-range-box').style.display = 'none';
    document.querySelectorAll('.period-btn').forEach(b => b.classList.remove('active'));
    const current = "<?php echo e($period); ?>";
    document.querySelectorAll('.period-btn').forEach(b => {
        if (b.getAttribute('onclick')?.includes(`'${current}'`)) {
            b.classList.add('active');
        }
    });
}

function applyCustomRange() {
    const start = document.getElementById('custom-start').value;
    const end = document.getElementById('custom-end').value;

    if (!start || !end) {
        alert('Veuillez sélectionner une date de début et une date de fin.');
        return;
    }
    if (start > end) {
        alert('La date de début doit être antérieure à la date de fin.');
        return;
    }

    window.location.href =
        `<?php echo e(route('expenses.index')); ?>?period=custom&start_date=${start}&end_date=${end}`;
}
function openEditExpense(exp) {

    document.getElementById('edit-title').value = exp.title ?? '';
    document.getElementById('edit-amount').value = exp.amount ?? '';
    document.getElementById('edit-type').value = exp.type ?? 'autre';
    document.getElementById('edit-payment-method').value = exp.payment_method ?? 'cash';

    if (document.getElementById('edit-date')) {
        document.getElementById('edit-date').value = exp.expense_date ?? '';
    }

    if (document.getElementById('edit-status')) {
        document.getElementById('edit-status').value = exp.status ?? 'non payé';
    }

    document.getElementById('edit-exp-form').action = `/finances/${exp.id}`;

    new bootstrap.Modal(document.getElementById('modalEditExp')).show();
}
// ── Toast session ─────────────────────────────────────────────────────────────
<?php if(session('success')): ?>
    const t = document.getElementById('fin-toast');
    t.textContent = '✓ <?php echo e(session("success")); ?>';
    t.style.display = 'block';
    setTimeout(() => t.style.display = 'none', 3000);
<?php endif; ?>
</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/bkassoua/projets/ily_prod/resources/views/finances/index.blade.php ENDPATH**/ ?>