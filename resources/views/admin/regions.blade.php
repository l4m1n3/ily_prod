@extends('layouts.apps')
@section('title', 'Admin · Vue régions')
@section('page-title', 'Vue régions — toutes les boutiques')

@php
    $fmt = fn ($v) => number_format((float) $v, 0, ',', ' ');
    $maxMonth = max(1, $rows->max('month_revenue'));
@endphp

@push('styles')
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
@endpush

@section('content')

<div class="region-grid">
    @foreach($rows as $r)
    <div class="region-card">
        <div class="region-head">
            <div>
                <div class="region-name">{{ $r['branch']->name }}</div>
                <div class="region-city"><i class="fas fa-location-dot me-1"></i>{{ $r['branch']->city ?? '—' }} · {{ $r['staff_count'] }} utilisateur(s)</div>
            </div>
            <div style="text-align:right;">
                <div class="region-sub">Aujourd'hui</div>
                <div style="font-weight:800;color:#3B6D11;">{{ $fmt($r['today_revenue']) }}</div>
                <div style="font-size:11px;color:#9e8fc0;">{{ $r['today_count'] }} vente(s)</div>
            </div>
        </div>

        <div class="region-sub">Chiffre d'affaires du mois</div>
        <div class="region-big">{{ $fmt($r['month_revenue']) }} <span style="font-size:13px;color:#9e8fc0;">FCFA</span></div>
        <div class="region-bar"><span style="width:{{ round($r['month_revenue'] / $maxMonth * 100) }}%"></span></div>

        <div class="region-stats">
            <div>Dépenses payées<b style="color:#E24B4A;">{{ $fmt($r['month_expenses']) }}</b></div>
            <div>Bénéfice<b style="color:{{ $r['month_profit'] >= 0 ? '#3B6D11' : '#A32D2D' }};">{{ $fmt($r['month_profit']) }}</b></div>
            <div>Cash en caisse<b>{{ $fmt($r['cash']) }}</b></div>
            <div>Valeur du stock<b>{{ $fmt($r['stock_value']) }}</b></div>
            <div>Alertes stock<b class="{{ $r['stock_alerts'] ? 'alert-dot' : '' }}">{{ $r['stock_alerts'] }}</b></div>
            <div>Confections prêtes<b>{{ $r['confections'] }}</b></div>
            <div>Commandes en attente<b>{{ $r['pending_orders'] }}</b></div>
            <div>Avoirs ce mois<b class="{{ $r['credit_notes'] ? 'alert-dot' : '' }}">{{ $r['credit_notes'] }}</b></div>
        </div>

        @if($r['by_method']->isNotEmpty())
        <div style="margin-top:14px;font-size:12px;color:#5a4a7a;">
            @foreach($r['by_method'] as $method => $total)
                <span style="display:inline-block;margin:2px 6px 2px 0;">
                    {{ \App\Support\PaymentMethod::label($method) }} : <b>{{ $fmt($total) }}</b>
                </span>
            @endforeach
        </div>
        @endif

        <div class="region-links">
            <a href="{{ route('admin.finances', ['branch_id' => $r['branch']->id]) }}"><i class="fas fa-chart-line me-1"></i>Finances</a>
            <a href="{{ route('admin.stock', ['branch_id' => $r['branch']->id]) }}"><i class="fas fa-boxes-stacked me-1"></i>Stock</a>
            <a href="{{ route('admin.invoices', ['branch_id' => $r['branch']->id]) }}"><i class="fas fa-file-invoice me-1"></i>Factures</a>
            <a href="{{ route('admin.users', ['branch_id' => $r['branch']->id]) }}"><i class="fas fa-users me-1"></i>Équipe</a>
        </div>
    </div>
    @endforeach
</div>

<h6 class="fw-bold mb-3" style="color:#1a0a3e;">Comparatif du mois — {{ now()->translatedFormat('F Y') }}</h6>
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
        @foreach($rows as $r)
        <tr>
            <td style="font-weight:700;">{{ $r['branch']->name }}</td>
            <td>{{ $fmt($r['today_revenue']) }}</td>
            <td style="font-weight:700;color:#6B46C1;">{{ $fmt($r['month_revenue']) }}</td>
            <td>{{ $r['month_count'] }}</td>
            <td style="color:#E24B4A;">{{ $fmt($r['month_expenses']) }}</td>
            <td style="color:{{ $r['month_profit'] >= 0 ? '#3B6D11' : '#A32D2D' }};">{{ $fmt($r['month_profit']) }}</td>
            <td>{{ $fmt($r['cash']) }}</td>
            <td>{{ $fmt($r['stock_value']) }}</td>
            <td class="{{ $r['stock_alerts'] ? 'alert-dot' : '' }}">{{ $r['stock_alerts'] }}</td>
            <td>{{ $r['pending_orders'] }}</td>
            <td>{{ $r['credit_notes'] }}</td>
        </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr>
            <td>Total</td>
            <td>{{ $fmt($totals['today_revenue']) }}</td>
            <td>{{ $fmt($totals['month_revenue']) }}</td>
            <td>{{ $totals['month_count'] }}</td>
            <td>{{ $fmt($totals['month_expenses']) }}</td>
            <td>{{ $fmt($totals['month_profit']) }}</td>
            <td>{{ $fmt($totals['cash']) }}</td>
            <td>{{ $fmt($totals['stock_value']) }}</td>
            <td>{{ $totals['stock_alerts'] }}</td>
            <td>{{ $totals['pending_orders'] }}</td>
            <td>{{ $totals['credit_notes'] }}</td>
        </tr>
    </tfoot>
</table>
</div>

@endsection
