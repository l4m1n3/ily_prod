@extends('layouts.app')

@section('title', 'Point de Vente')

@section('content')

<style>
    :root {
        --violet: #6B46C1;
        --violet-light: #EEEDFE;
        --violet-hover: #5A3AA6;
    }
    .pos-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }
    .pos-panel {
        background: #fff;
        border-radius: 16px;
        border: 1px solid #e8e4f7;
        box-shadow: 0 4px 20px rgba(107,70,193,0.07);
        overflow: hidden;
        display: flex;
        flex-direction: column;
    }
    .pos-panel-header {
        padding: 14px 18px;
        border-bottom: 1px solid #f0ebff;
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: #faf8ff;
    }
    .pos-panel-title {
        font-size: 12px;
        font-weight: 600;
        color: var(--violet);
        text-transform: uppercase;
        letter-spacing: 0.06em;
    }

    /* Search */
    .pos-search {
        padding: 12px 16px;
        border-bottom: 1px solid #f0ebff;
    }
    .pos-search input {
        width: 100%;
        padding: 9px 14px;
        border: 1px solid #e0d9f7;
        border-radius: 10px;
        font-size: 14px;
        background: #faf8ff;
        color: #2d2d2d;
        outline: none;
        transition: border-color 0.15s;
    }
    .pos-search input:focus { border-color: var(--violet); }

    /* Tabs */
    .pos-tabs {
        display: flex;
        gap: 6px;
        padding: 10px 16px;
        border-bottom: 1px solid #f0ebff;
        flex-wrap: wrap;
    }
    .pos-tab {
        padding: 5px 14px;
        border-radius: 99px;
        font-size: 12px;
        font-weight: 500;
        cursor: pointer;
        border: 1px solid #e0d9f7;
        background: transparent;
        color: #7c6fa0;
        transition: all 0.15s;
    }
    .pos-tab.active, .pos-tab:hover {
        background: var(--violet);
        color: white;
        border-color: var(--violet);
    }

    /* Items list */
    .pos-items { overflow-y: auto; max-height: 360px; }
    .pos-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 11px 16px;
        border-bottom: 1px solid #f7f4ff;
        cursor: pointer;
        transition: background 0.1s;
    }
    .pos-item:hover { background: #faf8ff; }
    .pos-item:last-child { border-bottom: none; }
    .pos-item-name  { font-size: 14px; font-weight: 500; color: #2d2d2d; }
    .pos-item-meta  { font-size: 12px; color: #9e8fc0; margin-top: 2px; }
    .pos-item-price { font-size: 14px; font-weight: 600; color: var(--violet); white-space: nowrap; }
    .pos-add-btn {
        width: 28px; height: 28px;
        border-radius: 50%;
        background: var(--violet);
        color: white;
        border: none;
        cursor: pointer;
        font-size: 18px;
        line-height: 1;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
        margin-left: 10px;
        transition: background 0.15s;
    }
    .pos-add-btn:hover    { background: var(--violet-hover); }
    .pos-add-btn:disabled { background: #ccc; cursor: not-allowed; }

    /* Badges stock */
    .badge-stock {
        display: inline-block;
        font-size: 11px;
        padding: 2px 8px;
        border-radius: 99px;
        margin-top: 3px;
    }
    .badge-green  { background: #EAF3DE; color: #3B6D11; }
    .badge-amber  { background: #FAEEDA; color: #854F0B; }
    .badge-red    { background: #FCEBEB; color: #A32D2D; }
    .badge-purple { background: var(--violet-light); color: var(--violet); }

    /* Cart */
    .pos-cart { overflow-y: auto; max-height: 220px; flex: 1; }
    .cart-empty {
        padding: 36px 20px;
        text-align: center;
        color: #b0a0d0;
        font-size: 14px;
    }
    .cart-empty-icon { font-size: 32px; margin-bottom: 8px; }
    .cart-row {
        display: grid;
        grid-template-columns: 1fr auto auto auto;
        gap: 8px;
        align-items: center;
        padding: 10px 16px;
        border-bottom: 1px solid #f7f4ff;
    }
    .cart-row:last-child { border-bottom: none; }
    .cart-item-name  { font-size: 13px; font-weight: 500; color: #2d2d2d; }
    .cart-item-unit  { font-size: 11px; color: #9e8fc0; }
    .qty-ctrl { display: flex; align-items: center; gap: 5px; }
    .qty-btn {
        width: 24px; height: 24px;
        border-radius: 6px;
        border: 1px solid #e0d9f7;
        background: #faf8ff;
        cursor: pointer;
        font-size: 15px;
        display: flex; align-items: center; justify-content: center;
        color: var(--violet);
        transition: background 0.1s;
    }
    .qty-btn:hover { background: var(--violet-light); }
    .qty-val { font-size: 13px; min-width: 22px; text-align: center; font-weight: 600; color: #2d2d2d; }
    .cart-item-total { font-size: 13px; font-weight: 600; color: #2d2d2d; white-space: nowrap; }
    .cart-del-btn {
        background: none; border: none; cursor: pointer;
        color: #c0b0d8; font-size: 15px; padding: 2px 4px;
        transition: color 0.1s;
    }
    .cart-del-btn:hover { color: #E24B4A; }

    /* Summary */
    .pos-summary {
        padding: 14px 16px;
        border-top: 1px solid #f0ebff;
        background: #faf8ff;
    }
    .summary-line {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 13px;
        color: #9e8fc0;
        margin-bottom: 6px;
    }
    .summary-total {
        display: flex;
        justify-content: space-between;
        font-size: 17px;
        font-weight: 700;
        color: var(--violet);
        padding-top: 10px;
        border-top: 1px solid #e0d9f7;
        margin-top: 4px;
    }

    /* Remise */
    .discount-toggle-btn {
        font-size: 12px;
        color: var(--violet);
        background: none;
        border: none;
        cursor: pointer;
        padding: 0;
        text-decoration: underline;
    }
    .discount-toggle-btn:hover { color: var(--violet-hover); }
    .discount-remove-btn {
        background: none; border: none; cursor: pointer;
        color: #c0b0d8; font-size: 13px; padding: 0 0 0 6px;
        transition: color 0.1s;
    }
    .discount-remove-btn:hover { color: #E24B4A; }
    .discount-form {
        display: none;
        margin: 8px 0;
        gap: 8px;
        flex-direction: column;
    }
    .discount-form.open { display: flex; }
    .discount-form-row { display: flex; gap: 8px; }
    .discount-form select,
    .discount-form input {
        flex: 1;
        padding: 7px 10px;
        border: 1px solid #e0d9f7;
        border-radius: 8px;
        font-size: 12px;
        color: #2d2d2d;
        background: white;
        outline: none;
        transition: border-color 0.15s;
    }
    .discount-form select:focus,
    .discount-form input:focus { border-color: var(--violet); }

    /* ═══════════════════ CLIENT SECTION ═══════════════════ */
    .client-section {
        padding: 12px 16px;
        border-bottom: 1px solid #f0ebff;
        background: #fff;
    }
    .client-section-label {
        font-size: 11px;
        font-weight: 600;
        color: #9e8fc0;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .client-anonymous-toggle {
        font-size: 11px;
        color: #b0a0d0;
        background: none;
        border: none;
        cursor: pointer;
        text-decoration: underline;
        padding: 0;
        transition: color 0.1s;
    }
    .client-anonymous-toggle:hover { color: var(--violet); }

    .client-chip {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 8px 12px;
        background: var(--violet-light);
        border: 1.5px solid var(--violet);
        border-radius: 10px;
        animation: chipIn 0.15s ease;
    }
    @keyframes chipIn {
        from { opacity: 0; transform: scale(0.97); }
        to   { opacity: 1; transform: scale(1); }
    }
    .client-chip-avatar {
        width: 32px; height: 32px;
        border-radius: 50%;
        background: var(--violet);
        color: white;
        font-size: 12px;
        font-weight: 700;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
    }
    .client-chip-name  { font-size: 13px; font-weight: 600; color: #2d2d2d; }
    .client-chip-phone { font-size: 11px; color: #9e8fc0; }
    .client-chip-remove {
        margin-left: auto;
        background: none; border: none;
        color: #b0a0d0; font-size: 16px; cursor: pointer;
        padding: 2px 4px; line-height: 1;
        transition: color 0.1s;
    }
    .client-chip-remove:hover { color: #E24B4A; }

    .client-search-wrap { position: relative; }
    .client-search-input {
        width: 100%;
        padding: 9px 14px 9px 36px;
        border: 1px solid #e0d9f7;
        border-radius: 10px;
        font-size: 13px;
        background: #faf8ff;
        color: #2d2d2d;
        outline: none;
        transition: border-color 0.15s;
        box-sizing: border-box;
    }
    .client-search-input:focus { border-color: var(--violet); }
    .client-search-icon {
        position: absolute;
        left: 11px; top: 50%;
        transform: translateY(-50%);
        color: #c0b0d8;
        font-size: 13px;
        pointer-events: none;
    }
    .client-dropdown {
        position: absolute;
        top: calc(100% + 4px);
        left: 0; right: 0;
        background: white;
        border: 1px solid #e0d9f7;
        border-radius: 10px;
        box-shadow: 0 8px 24px rgba(107,70,193,0.12);
        z-index: 200;
        max-height: 200px;
        overflow-y: auto;
        display: none;
    }
    .client-dropdown.open { display: block; }
    .client-dropdown-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 9px 12px;
        cursor: pointer;
        border-bottom: 1px solid #f7f4ff;
        transition: background 0.1s;
    }
    .client-dropdown-item:last-child { border-bottom: none; }
    .client-dropdown-item:hover { background: #faf8ff; }
    .client-dropdown-avatar {
        width: 28px; height: 28px;
        border-radius: 50%;
        background: var(--violet-light);
        color: var(--violet);
        font-size: 11px; font-weight: 700;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
    }
    .client-dropdown-name  { font-size: 13px; font-weight: 500; color: #2d2d2d; }
    .client-dropdown-phone { font-size: 11px; color: #9e8fc0; }
    .client-dropdown-empty {
        padding: 14px;
        text-align: center;
        color: #b0a0d0;
        font-size: 13px;
    }
    .client-dropdown-create {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 9px 12px;
        cursor: pointer;
        background: #faf8ff;
        border-top: 1px solid #f0ebff;
        color: var(--violet);
        font-size: 13px;
        font-weight: 500;
        transition: background 0.1s;
    }
    .client-dropdown-create:hover { background: var(--violet-light); }

    .client-new-form {
        display: none;
        margin-top: 8px;
        padding: 10px 12px;
        background: #faf8ff;
        border: 1px dashed #c8bef0;
        border-radius: 10px;
        gap: 8px;
        flex-direction: column;
        animation: chipIn 0.15s ease;
    }
    .client-new-form.open { display: flex; }
    .client-new-form input {
        flex: 1;
        padding: 7px 10px;
        border: 1px solid #e0d9f7;
        border-radius: 8px;
        font-size: 13px;
        color: #2d2d2d;
        background: white;
        outline: none;
        transition: border-color 0.15s;
        width: 100%;
        box-sizing: border-box;
    }
    .client-new-form input:focus { border-color: var(--violet); }
    .client-new-form-row { display: flex; gap: 8px; }
    .client-field { flex: 1; min-width: 0; }
    .client-field-error { display: none; font-size: 11px; color: #A32D2D; margin-top: 4px; }
    .client-new-form input.invalid, .client-new-form input.invalid:focus { border-color: #E24B4A; }
    .client-hint { display: none; margin-top: 8px; padding: 7px 10px; border-radius: 8px; background: #FAEEDA; color: #854F0B; font-size: 12px; }
    /* Nouvelle confection (catalogue) : reprend le style du formulaire client */
    .conf-new-form { margin: 10px 16px; }
    .conf-new-form select {
        flex: 1; min-width: 0; width: 100%; padding: 7px 10px;
        border: 1px solid #e0d9f7; border-radius: 8px;
        font-size: 13px; color: #2d2d2d; background: white; outline: none;
    }
    .conf-new-form select:focus { border-color: var(--violet); }
    .conf-new-form .conf-qty { flex: 0 0 70px; width: 70px; }
    .conf-new-title { font-size: 12px; font-weight: 600; color: var(--violet); }
    .conf-new-total { font-size: 13px; font-weight: 700; color: var(--violet); margin-right: auto; align-self: center; }
    .conf-hint { margin: 10px 16px 0; }
    /* « Créer » reste visible même quand la liste défile */
    .pos-items .client-dropdown-create { position: sticky; bottom: 0; background: #fff; border-top: 1px solid #f0ebff; }
    .pos-items .client-dropdown-create:hover { background: var(--violet-light); }
    .client-new-actions  { display: flex; gap: 8px; justify-content: flex-end; }
    .btn-new-client-confirm {
        padding: 6px 14px;
        background: var(--violet);
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.15s;
    }
    .btn-new-client-confirm:hover { background: var(--violet-hover); }
    .btn-new-client-cancel {
        padding: 6px 12px;
        background: white;
        color: #888;
        border: 1px solid #ddd;
        border-radius: 8px;
        font-size: 12px;
        cursor: pointer;
    }
    .btn-new-client-cancel:hover { background: #f4f2fc; }

    .client-anon-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 12px;
        background: #f4f2fc;
        border: 1px dashed #d0c8ee;
        border-radius: 10px;
        font-size: 12px;
        color: #9e8fc0;
        font-style: italic;
    }

    /* Payment */
    .pos-payment { padding: 14px 16px; }
    .pay-label {
        font-size: 11px;
        font-weight: 600;
        color: #9e8fc0;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        margin-bottom: 10px;
    }
    .pay-methods {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr;
        gap: 8px;
        margin-bottom: 14px;
    }
    .pay-btn {
        padding: 10px 6px;
        border-radius: 10px;
        border: 1.5px solid #e0d9f7;
        background: #fff;
        cursor: pointer;
        font-size: 13px;
        font-weight: 500;
        color: #9e8fc0;
        transition: all 0.15s;
        display: flex; flex-direction: column;
        align-items: center; gap: 4px;
    }
    .pay-btn:hover { border-color: var(--violet); color: var(--violet); }
    .pay-btn.selected {
        border-color: var(--violet);
        background: var(--violet-light);
        color: var(--violet);
        border-width: 2px;
    }
    .pay-icon { font-size: 18px; }

    /* Checkout button */
    .checkout-btn {
        width: 100%;
        padding: 14px;
        background: var(--violet);
        color: white;
        border: none;
        border-radius: 12px;
        font-size: 15px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.15s, transform 0.1s;
        display: flex; align-items: center; justify-content: center; gap: 8px;
        letter-spacing: 0.01em;
    }
    .checkout-btn:hover:not(:disabled) { background: var(--violet-hover); transform: translateY(-1px); }
    .checkout-btn:active  { transform: translateY(0); }
    .checkout-btn:disabled {
        background: #e8e4f7;
        color: #b0a0d0;
        cursor: not-allowed;
        transform: none;
    }

    /* Toast */
    #pos-toast {
        position: fixed;
        top: 20px; right: 20px;
        background: #3B6D11;
        color: white;
        padding: 12px 22px;
        border-radius: 12px;
        font-size: 14px;
        font-weight: 500;
        display: none;
        z-index: 9999;
        box-shadow: 0 4px 20px rgba(0,0,0,0.15);
        animation: slideIn 0.3s ease;
    }
    @keyframes slideIn {
        from { opacity:0; transform: translateY(-10px); }
        to   { opacity:1; transform: translateY(0); }
    }

    .clear-btn {
        font-size: 12px;
        color: #b0a0d0;
        background: none;
        border: none;
        cursor: pointer;
        transition: color 0.1s;
    }
    .clear-btn:hover { color: #E24B4A; }

    @media (max-width: 768px) {
        .pos-grid { grid-template-columns: 1fr; }
    }
</style>

<div id="pos-toast">✓ Facture générée avec succès</div>

<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h4 class="fw-bold mb-0">Point de Vente</h4>
        <small class="text-muted">Caisse enregistreuse — {{ now()->format('d/m/Y') }}</small>
    </div>
    <span class="badge rounded-pill" style="background:var(--violet-light);color:var(--violet);font-size:13px;padding:8px 16px;">
        Session ouverte
    </span>
</div>

<div class="pos-grid">

    {{-- ==================== CATALOGUE ==================== --}}
    <div class="pos-panel">
        <div class="pos-panel-header">
            <span class="pos-panel-title">Catalogue</span>
            <span style="font-size:12px;color:#9e8fc0;" id="item-count">
                {{ count($productsJson) + count($servicesJson) + count($confectionsJson) }} articles
            </span>
        </div>

        <div class="pos-search">
            <input type="text" id="pos-search" placeholder="Rechercher un produit, un service ou une confection..." oninput="posFilter()">
        </div>

        <div class="pos-tabs">
            <button class="pos-tab active" onclick="posTab(this,'all')">Tout</button>
            <button class="pos-tab" onclick="posTab(this,'produit')">Produits</button>
            <button class="pos-tab" onclick="posTab(this,'service')">Services</button>
            <button class="pos-tab" onclick="posTab(this,'confection')">Confections</button>
        </div>

        <div class="client-hint conf-hint" id="conf-hint" role="status"></div>

        {{-- Formulaire nouvelle confection (inline, comme le nouveau client) --}}
        <div class="client-new-form conf-new-form" id="conf-new-form" onkeydown="posConfKey(event)">
            <div class="conf-new-title"><i class="fas fa-scissors me-1"></i> Nouvelle confection</div>
            <div class="client-new-form-row">
                <div class="client-field">
                    <input type="text" id="new-conf-name" placeholder="Nom de la confection *" aria-label="Nom de la confection"
                        maxlength="255" autocomplete="off" oninput="posConfError('name')">
                    <div class="client-field-error" id="new-conf-name-error"></div>
                </div>
                <div class="client-field">
                    <input type="number" id="new-conf-price" placeholder="Main-d'œuvre (FCFA) *" aria-label="Prix de la main-d'œuvre"
                        min="0" step="1" oninput="posConfError('price'); posConfTotal()">
                    <div class="client-field-error" id="new-conf-price-error"></div>
                </div>
            </div>
            <div id="new-conf-rows" style="display:flex;flex-direction:column;gap:6px;"></div>
            <div class="client-field-error" id="new-conf-products-error"></div>
            <button type="button" class="discount-toggle-btn" style="align-self:flex-start;" onclick="posConfAddRow()">
                <i class="fas fa-plus me-1"></i> Ajouter un composant
            </button>
            <div class="client-new-actions">
                <span class="conf-new-total">Prix : <span id="new-conf-total">0 FCFA</span></span>
                <button class="btn-new-client-cancel" type="button" onclick="posCloseConfForm()">Annuler</button>
                <button class="btn-new-client-confirm" type="button" id="new-conf-submit" onclick="posConfirmConfection()">
                    <i class="fas fa-check me-1"></i> Créer et ajouter
                </button>
            </div>
        </div>

        <div class="pos-items" id="pos-items-list"></div>
    </div>

    {{-- ==================== PANIER ==================== --}}
    <div class="pos-panel">
        <div class="pos-panel-header">
            <span class="pos-panel-title">Panier en cours</span>
            <button class="clear-btn" onclick="posClearCart()">Vider le panier</button>
        </div>

        {{-- ─── CLIENT ───────────────────────────────────────────────────── --}}
        <div class="client-section">
            <div class="client-section-label">
                <span><i class="fas fa-user me-1"></i> Client <span style="color:#E24B4A;">*</span></span>
            </div>

            {{-- État : anonyme --}}
            <div id="client-anon-state" style="display:none;">
                <div class="client-anon-badge">
                    <i class="fas fa-user-slash"></i>
                    Vente sans client enregistré
                    <button type="button" onclick="posExitAnonymous()"
                        style="background:none;border:none;cursor:pointer;color:var(--violet);font-size:11px;margin-left:4px;padding:0;font-weight:600;">
                        Annuler
                    </button>
                </div>
            </div>

            {{-- État : sélection (défaut) --}}
            <div id="client-select-state">

                {{-- Chip du client sélectionné --}}
                <div id="client-chip" style="display:none;"></div>

                {{-- Ex. : numéro déjà enregistré, fiche existante utilisée --}}
                <div class="client-hint" id="client-hint" role="status"></div>

                {{-- Recherche autocomplete --}}
                <div class="client-search-wrap" id="client-search-wrap">
                    <i class="fas fa-search client-search-icon"></i>
                    <input
                        type="text"
                        id="client-search-input"
                        class="client-search-input"
                        placeholder="Rechercher un client (nom ou téléphone)…"
                        oninput="posClientSearch(this.value)"
                        onfocus="posClientSearch(this.value)"
                        autocomplete="off"
                    >
                    <div class="client-dropdown" id="client-dropdown"></div>
                </div>

                {{-- Formulaire nouveau client (inline) --}}
                <div class="client-new-form" id="client-new-form">
                    <div class="client-new-form-row">
                        <div class="client-field">
                            <input type="text" id="new-client-name" placeholder="Nom complet *" aria-label="Nom complet"
                                maxlength="255" autocomplete="off" oninput="posFieldError('name')" onkeydown="posNewClientKey(event)">
                            <div class="client-field-error" id="new-client-name-error"></div>
                        </div>
                        <div class="client-field">
                            <input type="tel" id="new-client-phone" placeholder="Téléphone *" aria-label="Téléphone"
                                maxlength="30" autocomplete="off" oninput="posFieldError('phone')" onkeydown="posNewClientKey(event)">
                            <div class="client-field-error" id="new-client-phone-error"></div>
                        </div>
                    </div>
                    <div class="client-new-actions">
                        <button class="btn-new-client-cancel"  type="button" onclick="posCloseNewForm()">Annuler</button>
                        <button class="btn-new-client-confirm" type="button" onclick="posConfirmNewClient()">
                            <i class="fas fa-check me-1"></i> Valider
                        </button>
                    </div>
                </div>

            </div>
        </div>
        {{-- ──────────────────────────────────────────────────────────────── --}}

        <div class="pos-cart" id="pos-cart">
            <div class="cart-empty">
                <div class="cart-empty-icon">🛒</div>
                Panier vide — ajoutez des articles
            </div>
        </div>

        <div class="pos-summary" id="pos-summary" style="display:none;">
            <div class="summary-line"><span>Sous-total</span><span id="pos-subtotal">0 FCFA</span></div>

            {{-- Ligne de remise (visible seulement si une remise est appliquée) --}}
            <div class="summary-line" id="pos-discount-line" style="display:none;">
                <span>Remise <span id="pos-discount-label" style="color:#b0a0d0;"></span></span>
                <span>
                    <span id="pos-discount-amount" style="color:#E24B4A;">- 0 FCFA</span>
                    <button type="button" class="discount-remove-btn" onclick="posClearDiscount()" title="Retirer la remise">✕</button>
                </span>
            </div>

            {{-- Bouton pour ouvrir/fermer le formulaire de remise --}}
            <button type="button" class="discount-toggle-btn" id="pos-discount-toggle-btn" onclick="posToggleDiscountForm()">
                <i class="fas fa-tag me-1"></i> Ajouter une remise
            </button>

            <div class="discount-form" id="pos-discount-form">
                <div class="discount-form-row">
                    <select id="pos-discount-type">
                        <option value="percentage">% Pourcentage</option>
                        <option value="fixed">FCFA Montant fixe</option>
                    </select>
                    <input type="number" id="pos-discount-value" min="0" step="0.01" placeholder="Valeur">
                    <button type="button" class="btn-new-client-confirm" onclick="posApplyDiscount()">OK</button>
                </div>
            </div>

            <div class="summary-total"><span>Total TTC</span><span id="pos-total">0 FCFA</span></div>
        </div>

        <div class="pos-payment">
            <div class="pay-label">Mode de paiement</div>
            <div class="pay-methods">
                <button class="pay-btn selected" onclick="posSelectPay(this,'cash')">
                    <span class="pay-icon">💵</span> Espèces
                </button>
                <button class="pay-btn" onclick="posSelectPay(this,'amana')">
                    <span class="pay-icon">📱</span> Amanata
                </button>
                <button class="pay-btn" onclick="posSelectPay(this,'nita')">
                    <span class="pay-icon">📲</span> MyNita
                </button>
                <button class="pay-btn" onclick="posSelectPay(this,'western_union')">
                    <span class="pay-icon">🌍</span> Western Union
                </button>
                <button class="pay-btn" onclick="posSelectPay(this,'moneygram')">
                    <span class="pay-icon">💳</span> MoneyGram
                </button>
                <button class="pay-btn" onclick="posSelectPay(this,'wave')">
                    <span class="pay-icon">🌊</span> Wave
                </button>
            </div>

            <form id="pos-form" action="{{ route('sales.store') }}" method="POST">
                @csrf
                <input type="hidden" name="payment_method" id="input-pay-method"   value="cash">
                <input type="hidden" name="cart_data"      id="input-cart-data"    value="[]">
                <input type="hidden" name="client_id"      id="input-client-id"    value="">
                <input type="hidden" name="client_name"    id="input-client-name"  value="">
                <input type="hidden" name="client_phone"   id="input-client-phone" value="">
                <input type="hidden" name="is_anonymous"   id="input-is-anonymous" value="0">
                <input type="hidden" name="discount_type"  id="input-discount-type"  value="">
                <input type="hidden" name="discount_value" id="input-discount-value" value="0">

                <button type="button" class="checkout-btn" id="pos-checkout-btn" disabled onclick="posCheckout()">
                    <i class="fas fa-file-invoice me-2"></i> Générer Facture & Imprimer
                </button>
            </form>
        </div>
    </div>

</div>

{{-- ==================== MODAL CONFIRMATION ==================== --}}
<div class="modal fade" id="confirmModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:16px;border:none;">
            <div class="modal-header" style="background:linear-gradient(135deg,#6B46C1,#9F7AEA);border-radius:16px 16px 0 0;">
                <h5 class="modal-title text-white fw-bold">
                    <i class="fas fa-file-invoice me-2"></i>Confirmer la vente
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">

                {{-- Récap client --}}
                <div class="d-flex align-items-center gap-2 mb-3 p-2 rounded-3"
                     style="background:#faf8ff;border:1px solid #e8e4f7;">
                    <div id="confirm-client-avatar"
                         style="width:34px;height:34px;border-radius:50%;background:var(--violet-light);color:var(--violet);
                                font-size:12px;font-weight:700;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        —
                    </div>
                    <div>
                        <div id="confirm-client-name"  style="font-size:13px;font-weight:600;color:#2d2d2d;">—</div>
                        <div id="confirm-client-phone" style="font-size:11px;color:#9e8fc0;"></div>
                    </div>
                </div>

                <div id="confirm-items" class="mb-3"></div>

                <div class="d-flex justify-content-between align-items-center px-1 mb-1" style="font-size:13px;color:#9e8fc0;">
                    <span>Sous-total</span>
                    <span id="confirm-subtotal">0 FCFA</span>
                </div>
                <div class="d-flex justify-content-between align-items-center px-1 mb-2" id="confirm-discount-row" style="font-size:13px;color:#E24B4A;display:none;">
                    <span>Remise</span>
                    <span id="confirm-discount">- 0 FCFA</span>
                </div>

                <div class="d-flex justify-content-between align-items-center p-3 rounded-3" style="background:#faf8ff;">
                    <span class="fw-semibold" style="color:#6B46C1;">Total</span>
                    <span class="fw-bold fs-5" style="color:#6B46C1;" id="confirm-total">0 FCFA</span>
                </div>
                <div class="mt-3 p-2 rounded-3 text-center" style="background:#f0ebff;color:#6B46C1;font-size:14px;">
                    <i class="fas fa-money-bill me-1"></i> Paiement : <strong id="confirm-pay"></strong>
                </div>
            </div>
            <div class="modal-footer border-0 px-4 pb-4">
                <button class="btn btn-light rounded-3 px-4" data-bs-dismiss="modal">Annuler</button>
                <button class="btn rounded-3 px-4 text-white fw-semibold" style="background:var(--violet);" onclick="posSubmit()">
                    <i class="fas fa-check me-2"></i>Confirmer & Imprimer
                </button>
            </div>
        </div>
    </div>
</div>

<script>
// ─── Données injectées depuis le contrôleur (pré-sérialisées côté PHP) ────────
const posCatalog = {!! json_encode(array_merge($productsJson, $servicesJson, $confectionsJson), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!};
const posClients = {!! json_encode($clientsJson, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!};
// Saisie renvoyée par le serveur quand la vente a été refusée (null sinon)
const posOld     = {!! json_encode(old('cart_data') !== null || old('client_name') !== null || old('client_id') !== null ? [
    'cart'     => old('cart_data'),
    'pay'      => old('payment_method'),
    'clientId' => old('client_id'),
    'name'     => old('client_name'),
    'phone'    => old('client_phone'),
    'discount' => ['type' => old('discount_type'), 'value' => old('discount_value')],
] : null, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!};

// ─── État global ──────────────────────────────────────────────────────────────
let posCart      = [];
let posActiveTab = 'all';
let posPayMethod = 'cash';

// { mode: 'none' | 'existing' | 'new' | 'anonymous', id, name, phone }
let posClient = { mode: 'none', id: null, name: '', phone: '' };

// { type: 'percentage' | 'fixed', value: number }
let posDiscount = { type: 'percentage', value: 0 };

// ─── Utilitaires ──────────────────────────────────────────────────────────────
function posFmt(n) {
    return Math.round(n).toLocaleString('fr-FR') + ' FCFA';
}

// À appliquer à tout texte saisi par un utilisateur avant de l'insérer dans du HTML
function posEsc(text) {
    return String(text ?? '').replace(/[&<>"']/g, ch => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[ch]));
}

function posInitials(name) {
    const parts = (name || '').trim().split(' ');
    return ((parts[0]?.[0] ?? '') + (parts[1]?.[0] ?? '')).toUpperCase() || '?';
}

// Mêmes règles que Client::phoneKey() et Client::isValidPhone() côté serveur
function posPhoneKey(phone) {
    const digits = String(phone ?? '').replace(/\D/g, '').replace(/^00/, '');
    return digits.length === 11 && digits.startsWith('227') ? digits.slice(3) : digits;
}

function posPhoneValid(phone) {
    const count = String(phone ?? '').replace(/\D/g, '').length;
    return count >= 8 && count <= 15 && /^\+?[\d\s().\-\/]+$/.test(String(phone).trim());
}

function posStockBadge(item) {
    if (item.type === 'service') return '<span class="badge-stock badge-purple">Service</span>';
    if (item.type === 'confection') {
        if (item.ready > 0)   return `<span class="badge-stock badge-green">Prêt (${item.ready})</span>`;
        if (item.stock === 0) return '<span class="badge-stock badge-red">Composants épuisés</span>';
        if (item.stock <= 3)  return `<span class="badge-stock badge-amber">Stock limité (${item.stock})</span>`;
        return '<span class="badge-stock badge-green">Disponible</span>';
    }
    if (item.stock > 5) return `<span class="badge-stock badge-green">En stock (${item.stock})</span>`;
    if (item.stock > 0) return `<span class="badge-stock badge-amber">Limité (${item.stock})</span>`;
    return '<span class="badge-stock badge-red">Rupture</span>';
}

// ─── REMISE ────────────────────────────────────────────────────────────────────
function posToggleDiscountForm() {
    const form = document.getElementById('pos-discount-form');
    const opening = !form.classList.contains('open');
    form.classList.toggle('open');
    if (opening) {
        document.getElementById('pos-discount-type').value  = posDiscount.type;
        document.getElementById('pos-discount-value').value = posDiscount.value || '';
        document.getElementById('pos-discount-value').focus();
    }
}

function posApplyDiscount() {
    const type  = document.getElementById('pos-discount-type').value;
    const value = parseFloat(document.getElementById('pos-discount-value').value) || 0;
    posDiscount = { type, value: value < 0 ? 0 : value };
    document.getElementById('pos-discount-form').classList.remove('open');
    posRenderCart();
}

function posClearDiscount() {
    posDiscount = { type: 'percentage', value: 0 };
    document.getElementById('pos-discount-value').value = '';
    document.getElementById('pos-discount-form').classList.remove('open');
    posRenderCart();
}

// Calcule le montant de la remise en FCFA, plafonné au sous-total
function posComputeDiscountAmount(subtotal) {
    if (!posDiscount.value || subtotal <= 0) return 0;
    let amount = posDiscount.type === 'percentage'
        ? subtotal * (posDiscount.value / 100)
        : posDiscount.value;
    return Math.min(amount, subtotal);
}

// ─── CLIENT — autocomplete ────────────────────────────────────────────────────
let clientSearchTimer = null;

function posClientSearch(q) {
    clearTimeout(clientSearchTimer);
    clientSearchTimer = setTimeout(() => _posClientRender(q), 120);
}

function _posClientRender(q) {
    const dd      = document.getElementById('client-dropdown');
    const trimmed = q.trim().toLowerCase();
    // Recherche par numéro : on compare les chiffres, sans espaces ni indicatif
    const digits  = /^\+?[\d\s().\-\/]+$/.test(trimmed) ? posPhoneKey(trimmed) : '';

    const results = trimmed
        ? posClients.filter(c =>
              c.name.toLowerCase().includes(trimmed) ||
              (digits.length >= 2 && posPhoneKey(c.phone).includes(digits))
          )
        : posClients.slice(0, 8);

    let html = '';

    if (!results.length && trimmed) {
        html += `<div class="client-dropdown-empty">Aucun client trouvé pour « ${posEsc(q)} »</div>`;
    } else {
        html += results.map(c => `
            <div class="client-dropdown-item"
                 onclick="posSelectExistingClient(${Number(c.id)})">
                <div class="client-dropdown-avatar">${posEsc(posInitials(c.name))}</div>
                <div>
                    <div class="client-dropdown-name">${posEsc(c.name)}</div>
                    <div class="client-dropdown-phone">${posEsc(c.phone || '—')}</div>
                </div>
            </div>
        `).join('');
    }

    html += `
        <div class="client-dropdown-create" onclick="posOpenNewForm()">
            <i class="fas fa-user-plus" style="font-size:14px;"></i>
            Créer un nouveau client
        </div>
    `;

    dd.innerHTML = html;
    dd.classList.add('open');
}

// Fermer le dropdown au clic extérieur
document.addEventListener('click', e => {
    if (!e.target.closest('#client-search-wrap')) {
        document.getElementById('client-dropdown').classList.remove('open');
    }
});

function posSelectExistingClient(id) {
    const client = posClients.find(c => c.id === id);
    if (!client) return;

    const name = client.name;
    let phone  = client.phone;
    if (!phone) {
        phone = (prompt(`${name} n'a pas de numéro enregistré.\nSaisissez son téléphone (obligatoire) :`) || '').trim();
        if (!posPhoneValid(phone)) {
            alert('Téléphone obligatoire (8 chiffres minimum) pour enregistrer une vente.');
            return;
        }
    }
    posClient = { mode: 'existing', id, name, phone };
    posClientHint('');
    posRenderClientChip();
    document.getElementById('client-dropdown').classList.remove('open');
    document.getElementById('client-search-input').value = '';
}

// ─── CLIENT — nouveau (formulaire inline) ─────────────────────────────────────
function posClientHint(message) {
    const hint = document.getElementById('client-hint');
    hint.textContent   = message;
    hint.style.display = message ? 'block' : 'none';
}

// field : 'name' | 'phone' — sans message, efface l'erreur
function posFieldError(field, message = '') {
    const input = document.getElementById('new-client-' + field);
    const error = document.getElementById('new-client-' + field + '-error');
    input.classList.toggle('invalid', !!message);
    error.textContent   = message;
    error.style.display = message ? 'block' : 'none';
    if (message) input.focus();
}

function posNewClientKey(e) {
    if (e.key === 'Enter')  { e.preventDefault(); posConfirmNewClient(); }
    if (e.key === 'Escape') { posCloseNewForm(); }
}

function posOpenNewForm() {
    // Reprend ce qui vient d'être tapé dans la recherche
    const typed   = document.getElementById('client-search-input').value.trim();
    const isPhone = /^\+?[\d\s().\-\/]+$/.test(typed);
    document.getElementById('new-client-name').value  = isPhone ? '' : typed;
    document.getElementById('new-client-phone').value = isPhone ? typed : '';
    document.getElementById('client-search-input').value = '';
    posClientHint('');
    document.getElementById('client-dropdown').classList.remove('open');
    document.getElementById('client-search-wrap').style.display = 'none';
    document.getElementById('client-new-form').classList.add('open');
    document.getElementById(typed && !isPhone ? 'new-client-phone' : 'new-client-name').focus();
}

function posCloseNewForm() {
    posFieldError('name');
    posFieldError('phone');
    document.getElementById('client-new-form').classList.remove('open');
    document.getElementById('client-search-wrap').style.display = 'block';
    document.getElementById('new-client-name').value  = '';
    document.getElementById('new-client-phone').value = '';
}

function posConfirmNewClient() {
    const name  = document.getElementById('new-client-name').value.trim();
    const phone = document.getElementById('new-client-phone').value.trim();
    posFieldError('name');
    posFieldError('phone');
    if (!name) {
        posFieldError('name', 'Indiquez le nom du client.');
        return false;
    }
    if (!posPhoneValid(phone)) {
        posFieldError('phone', phone ? 'Numéro invalide : 8 chiffres minimum.' : 'Indiquez le téléphone du client.');
        return false;
    }

    // Numéro déjà enregistré : on prend la fiche existante au lieu de créer un doublon
    const same  = posClients.filter(c => posPhoneKey(c.phone) === posPhoneKey(phone)).sort((a, b) => a.id - b.id);
    const known = same.find(c => c.name.trim().toLowerCase() === name.toLowerCase()) ?? same[0];
    posCloseNewForm();
    if (known) {
        posSelectExistingClient(known.id);
        posClientHint(`Ce numéro est déjà enregistré : la fiche de ${known.name} est utilisée.`);
        return true;
    }

    posClient = { mode: 'new', id: null, name, phone };
    posRenderClientChip();
    return true;
}

// ─── CLIENT — chip affiché une fois sélectionné ───────────────────────────────
function posRenderClientChip() {
    const chip = document.getElementById('client-chip');
    const wrap = document.getElementById('client-search-wrap');

    if (posClient.mode === 'none') {
        chip.style.display = 'none';
        wrap.style.display = 'block';
        return;
    }

    const newBadge = posClient.mode === 'new'
        ? '<span style="font-size:10px;background:#FEF3C7;color:#92400E;padding:1px 6px;border-radius:99px;margin-left:6px;">Nouveau</span>'
        : '';

    chip.innerHTML = `
        <div class="client-chip">
            <div class="client-chip-avatar">${posEsc(posInitials(posClient.name))}</div>
            <div>
                <div class="client-chip-name">${posEsc(posClient.name)}${newBadge}</div>
                <div class="client-chip-phone">${posEsc(posClient.phone || 'Pas de téléphone')}</div>
            </div>
            <button class="client-chip-remove" type="button" onclick="posClearClient()" title="Retirer">✕</button>
        </div>
    `;
    chip.style.display = 'block';
    wrap.style.display = 'none';
    document.getElementById('client-new-form').classList.remove('open');
}

function posClearClient() {
    posClient = { mode: 'none', id: null, name: '', phone: '' };
    posClientHint('');
    posRenderClientChip();
    document.getElementById('client-anon-state').style.display   = 'none';
    document.getElementById('client-select-state').style.display = 'block';
}

// ─── CLIENT — vente anonyme ───────────────────────────────────────────────────
function posToggleAnonymous() {
    posClient = { mode: 'anonymous', id: null, name: '', phone: '' };
    document.getElementById('client-anon-state').style.display   = 'block';
    document.getElementById('client-select-state').style.display = 'none';
}

function posExitAnonymous() {
    posClient = { mode: 'none', id: null, name: '', phone: '' };
    document.getElementById('client-anon-state').style.display   = 'none';
    document.getElementById('client-select-state').style.display = 'block';
    posRenderClientChip();
}

// ─── Catalogue ────────────────────────────────────────────────────────────────
function posRenderItems() {
    const q        = document.getElementById('pos-search').value.toLowerCase();
    const filtered = posCatalog.filter(i => {
        const matchTab = posActiveTab === 'all' || i.type === posActiveTab;
        const matchQ   = i.name.toLowerCase().includes(q);
        return matchTab && matchQ;
    });

    document.getElementById('item-count').textContent = filtered.length + ' articles';
    document.getElementById('pos-items-list').innerHTML = filtered.map(i => `
        <div class="pos-item">
            <div style="flex:1;">
                <div class="pos-item-name">${posEsc(i.name)}</div>
                <div class="pos-item-meta">${posStockBadge(i)}</div>
                ${i.type === 'confection' && i.composition?.length
                    ? `<div style="font-size:11px;color:#b0a0d0;margin-top:3px;">
                           ${i.composition.map(c => `${posEsc(c.name)} ×${c.qty}`).join(' · ')}
                       </div>`
                    : ''}
            </div>
            <div style="display:flex;align-items:center;gap:8px;">
                <span class="pos-item-price">${posFmt(i.price)}</span>
                <button class="pos-add-btn" onclick="posAddToCart('${i.id}')"
                    ${(i.type === 'produit' || i.type === 'confection') && i.stock === 0 ? 'disabled' : ''}>+</button>
            </div>
        </div>
    `).join('') + posConfCreateRow(q.trim(), filtered.length);
}

// ─── CONFECTION — création depuis le catalogue ────────────────────────────────
// Proposée dans l'onglet Confections, ou dans « Tout » si la recherche ne donne rien
function posConfCreateRow(q, count) {
    const offered = posActiveTab === 'confection' || (posActiveTab === 'all' && q && !count);
    if (!offered || document.getElementById('conf-new-form').classList.contains('open')) return '';

    const empty = count ? '' : `<div class="client-dropdown-empty">${q ? `Aucun résultat pour « ${posEsc(q)} »` : 'Aucune confection enregistrée'}</div>`;
    return empty + `
        <div class="client-dropdown-create" onclick="posOpenConfForm()">
            <i class="fas fa-plus-circle" style="font-size:14px;"></i>
            Créer une nouvelle confection
        </div>`;
}

function posConfHint(message) {
    const hint = document.getElementById('conf-hint');
    hint.textContent   = message;
    hint.style.display = message ? 'block' : 'none';
}

// field : 'name' | 'price' | 'products' — sans message, efface l'erreur
function posConfError(field, message = '') {
    const error = document.getElementById(`new-conf-${field}-error`);
    error.textContent   = message;
    error.style.display = message ? 'block' : 'none';
    document.getElementById('new-conf-' + field)?.classList.toggle('invalid', !!message);
}

function posOpenConfForm() {
    // Reprend ce qui vient d'être tapé dans la recherche
    const search = document.getElementById('pos-search');
    document.getElementById('new-conf-name').value  = search.value.trim();
    document.getElementById('new-conf-price').value = '';
    document.getElementById('new-conf-rows').innerHTML = '';
    search.value = '';
    posConfHint('');
    posConfAddRow();
    document.getElementById('conf-new-form').classList.add('open');
    posRenderItems();
    document.getElementById(document.getElementById('new-conf-name').value ? 'new-conf-price' : 'new-conf-name').focus();
}

function posCloseConfForm() {
    ['name', 'price', 'products'].forEach(f => posConfError(f));
    document.getElementById('conf-new-form').classList.remove('open');
    posRenderItems();
}

function posConfKey(e) {
    if (e.key === 'Escape') posCloseConfForm();
    if (e.key === 'Enter' && e.target.tagName === 'INPUT') { e.preventDefault(); posConfirmConfection(); }
}

function posConfAddRow() {
    const options = posCatalog
        .filter(i => i.type === 'produit' && i.stock > 0)
        .map(i => `<option value="${Number(i.dbId)}">${posEsc(i.name)} — ${posFmt(i.price)} (stock ${i.stock})</option>`)
        .join('');

    const row = document.createElement('div');
    row.className = 'client-new-form-row conf-row';
    row.innerHTML = `
        <select aria-label="Composant" onchange="posConfError('products'); posConfTotal()">
            <option value="">— Choisir un produit —</option>${options}
        </select>
        <input type="number" class="conf-qty" aria-label="Quantité" min="1" step="1" value="1"
            oninput="posConfError('products'); posConfTotal()">
        <button type="button" class="cart-del-btn" title="Retirer" onclick="this.parentElement.remove(); posConfTotal()">✕</button>`;
    document.getElementById('new-conf-rows').appendChild(row);
    posConfTotal();
}

// Composants choisis : [{ item, quantity }] — les lignes sans produit sont ignorées
function posConfComponents() {
    return [...document.querySelectorAll('.conf-row')].map(row => ({
        item:     posCatalog.find(i => i.type === 'produit' && i.dbId === Number(row.querySelector('select').value)),
        quantity: Number(row.querySelector('input').value),
    })).filter(c => c.item);
}

function posConfTotal() {
    const making = Number(document.getElementById('new-conf-price').value) || 0;
    const total  = posConfComponents().reduce((s, c) => s + c.item.price * c.quantity, making);
    document.getElementById('new-conf-total').textContent = posFmt(total);
}

async function posConfirmConfection() {
    const button     = document.getElementById('new-conf-submit');
    const name       = document.getElementById('new-conf-name').value.trim();
    const price      = document.getElementById('new-conf-price').value;
    const components = posConfComponents();
    if (button.disabled) return;

    ['name', 'price', 'products'].forEach(f => posConfError(f));
    let valid = true;
    const fail = (field, message) => { posConfError(field, message); valid = false; };

    if (!name) fail('name', 'Indiquez le nom de la confection.');
    else if (posCatalog.some(i => i.type === 'confection' && i.name.trim().toLowerCase() === name.toLowerCase())) {
        fail('name', 'Cette confection existe déjà : cherchez-la dans le catalogue, ou changez le nom.');
    }
    if (price === '' || Number(price) < 0) fail('price', "Indiquez le prix de la main-d'œuvre (0 si gratuit).");
    if (!components.length) fail('products', 'Ajoutez au moins un composant.');
    else if (components.some(c => !Number.isInteger(c.quantity) || c.quantity < 1)) fail('products', 'Quantité invalide.');
    if (!valid) return;

    button.disabled = true;
    try {
        const response = await fetch(@json(route('sales.confections.store', [], false)), {
            method:  'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept':       'application/json',
                'X-CSRF-TOKEN': document.querySelector('#pos-form input[name=_token]').value,
            },
            body: JSON.stringify({
                name,
                making_price: Number(price),
                products: components.map(c => ({ id: c.item.dbId, quantity: c.quantity })),
            }),
        });
        const data = await response.json().catch(() => ({}));

        if (response.status === 422) {
            Object.entries(data.errors || {}).forEach(([key, messages]) => {
                posConfError(key === 'name' ? 'name' : key === 'making_price' ? 'price' : 'products', messages[0]);
            });
            return;
        }
        if (!response.ok) {
            posConfError('products', [401, 419].includes(response.status)
                ? 'Votre session a expiré : rechargez la page et reconnectez-vous.'
                : "La confection n'a pas pu être créée. Réessayez.");
            return;
        }

        posCatalog.push(data);
        posCloseConfForm();
        posAddToCart(data.id);
        posConfHint(`« ${data.name} » est créée et ajoutée au panier.`);
    } catch (e) {
        posConfError('products', 'Connexion impossible. Vérifiez le réseau et réessayez.');
    } finally {
        button.disabled = false;
    }
}

function posFilter() { posConfHint(''); posRenderItems(); }

function posTab(el, tab) {
    document.querySelectorAll('.pos-tab').forEach(t => t.classList.remove('active'));
    el.classList.add('active');
    posActiveTab = tab;
    posRenderItems();
}

// ─── Panier ───────────────────────────────────────────────────────────────────
function posAddToCart(id) {
    const item     = posCatalog.find(i => i.id === id);
    const existing = posCart.find(c => c.id === id);
    if (existing) existing.qty++;
    else posCart.push({ ...item, qty: 1 });
    posRenderCart();
}

function posRenderCart() {
    const el = document.getElementById('pos-cart');

    if (!posCart.length) {
        el.innerHTML = '<div class="cart-empty"><div class="cart-empty-icon">🛒</div>Panier vide — ajoutez des articles</div>';
        document.getElementById('pos-summary').style.display = 'none';
        document.getElementById('pos-checkout-btn').disabled = true;
        return;
    }

    el.innerHTML = posCart.map(c => `
        <div class="cart-row">
            <div>
                <div class="cart-item-name">${posEsc(c.name)}</div>
                <div class="cart-item-unit">${posFmt(c.price)} / unité</div>
            </div>
            <div class="qty-ctrl">
                <button class="qty-btn" onclick="posChangeQty('${c.id}',-1)">−</button>
                <span class="qty-val">${c.qty}</span>
                <button class="qty-btn" onclick="posChangeQty('${c.id}',1)">+</button>
            </div>
            <span class="cart-item-total">${posFmt(c.price * c.qty)}</span>
            <button class="cart-del-btn" onclick="posRemoveFromCart('${c.id}')">✕</button>
        </div>
    `).join('');

    const subtotal       = posCart.reduce((s, c) => s + c.price * c.qty, 0);
    const discountAmount = posComputeDiscountAmount(subtotal);
    const total          = subtotal - discountAmount;

    document.getElementById('pos-subtotal').textContent = posFmt(subtotal);
    document.getElementById('pos-total').textContent    = posFmt(total);

    const discountLine = document.getElementById('pos-discount-line');
    const toggleBtn     = document.getElementById('pos-discount-toggle-btn');
    if (discountAmount > 0) {
        discountLine.style.display = 'flex';
        document.getElementById('pos-discount-amount').textContent = '- ' + posFmt(discountAmount);
        document.getElementById('pos-discount-label').textContent =
            posDiscount.type === 'percentage' ? `(${posDiscount.value}%)` : '';
        toggleBtn.innerHTML = '<i class="fas fa-pen me-1"></i> Modifier la remise';
    } else {
        discountLine.style.display = 'none';
        toggleBtn.innerHTML = '<i class="fas fa-tag me-1"></i> Ajouter une remise';
    }

    document.getElementById('pos-summary').style.display  = 'block';
    document.getElementById('pos-checkout-btn').disabled  = false;
}

function posChangeQty(id, delta) {
    const item = posCart.find(c => c.id === id);
    if (!item) return;
    item.qty += delta;
    if (item.qty <= 0) posRemoveFromCart(id);
    else posRenderCart();
}

function posRemoveFromCart(id) {
    posCart = posCart.filter(c => c.id !== id);
    posRenderCart();
}

function posClearCart() {
    posCart = [];
    posDiscount = { type: 'percentage', value: 0 };
    posRenderCart();
}

// ─── Paiement ─────────────────────────────────────────────────────────────────
function posSelectPay(el, method) {
    posPayMethod = method;
    document.querySelectorAll('.pay-btn').forEach(b => b.classList.remove('selected'));
    el.classList.add('selected');
}

const payLabels = {
    cash:          'Espèces',
    amana:         'Amanata',
    nita:          'MyNita',
    western_union: 'Western Union',
    moneygram:     'MoneyGram',
    wave:          'Wave',
};

// ─── Checkout — ouvre la modal de confirmation ────────────────────────────────
function posCheckout() {
    if (!posCart.length) return;

    // Formulaire « nouveau client » rempli mais pas validé : on le valide ici
    if (posClient.mode === 'none' && document.getElementById('client-new-form').classList.contains('open')) {
        if (!posConfirmNewClient()) return;
    }

    // Client obligatoire (nom + téléphone)
    if (!(posClient.mode === 'existing' || posClient.mode === 'new') || !posClient.phone) {
        alert('Sélectionnez ou créez un client (nom et téléphone) avant de valider la vente.');
        document.getElementById('client-search-input')?.focus();
        return;
    }

    const subtotal        = posCart.reduce((s, c) => s + c.price * c.qty, 0);
    const discountAmount  = posComputeDiscountAmount(subtotal);
    const total           = subtotal - discountAmount;

    const isAnon    = posClient.mode === 'anonymous';
    const hasClient = posClient.mode === 'existing' || posClient.mode === 'new';

    const avatarEl = document.getElementById('confirm-client-avatar');
    const nameEl   = document.getElementById('confirm-client-name');
    const phoneEl  = document.getElementById('confirm-client-phone');

    if (isAnon) {
        avatarEl.textContent      = '?';
        avatarEl.style.background = '#f4f2fc';
        avatarEl.style.color      = '#b0a0d0';
        nameEl.textContent        = 'Vente anonyme';
        nameEl.style.fontStyle    = 'italic';
        nameEl.style.color        = '#b0a0d0';
        phoneEl.textContent       = '';
    } else if (hasClient) {
        avatarEl.textContent      = posInitials(posClient.name);
        avatarEl.style.background = 'var(--violet-light)';
        avatarEl.style.color      = 'var(--violet)';
        nameEl.textContent        = posClient.name + (posClient.mode === 'new' ? ' (nouveau)' : '');
        nameEl.style.fontStyle    = 'normal';
        nameEl.style.color        = '#2d2d2d';
        phoneEl.textContent       = posClient.phone || '';
    } else {
        avatarEl.textContent      = '—';
        avatarEl.style.background = '#f4f2fc';
        avatarEl.style.color      = '#b0a0d0';
        nameEl.textContent        = 'Aucun client sélectionné';
        nameEl.style.fontStyle    = 'italic';
        nameEl.style.color        = '#b0a0d0';
        phoneEl.textContent       = '';
    }

    document.getElementById('confirm-items').innerHTML = posCart.map(c => `
        <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
            <div>
                <strong>${posEsc(c.name)}</strong>
                <small class="text-muted ms-2">x${c.qty}</small>
            </div>
            <span class="fw-semibold">${posFmt(c.price * c.qty)}</span>
        </div>
    `).join('');

    document.getElementById('confirm-subtotal').textContent = posFmt(subtotal);

    const discountRow = document.getElementById('confirm-discount-row');
    if (discountAmount > 0) {
        discountRow.style.display = 'flex';
        document.getElementById('confirm-discount').textContent = '- ' + posFmt(discountAmount);
    } else {
        discountRow.style.display = 'none';
    }

    document.getElementById('confirm-total').textContent = posFmt(total);
    document.getElementById('confirm-pay').textContent   = payLabels[posPayMethod] || posPayMethod;

    new bootstrap.Modal(document.getElementById('confirmModal')).show();
}

// ─── Soumission finale ────────────────────────────────────────────────────────
function posSubmit() {
    document.getElementById('input-pay-method').value = posPayMethod;
    document.getElementById('input-cart-data').value  = JSON.stringify(
        posCart.map(c => ({
            type:       c.type,
            db_id:      c.dbId,
            qty:        c.qty,
            unit_price: c.price,
            total:      c.price * c.qty,
        }))
    );

    const isAnon = posClient.mode === 'anonymous';
    document.getElementById('input-is-anonymous').value  = '0';
    document.getElementById('input-client-id').value     = posClient.id    ?? '';
    document.getElementById('input-client-name').value   = posClient.name  ?? '';
    document.getElementById('input-client-phone').value  = posClient.phone ?? '';

    document.getElementById('input-discount-type').value  = posDiscount.value > 0 ? posDiscount.type : '';
    document.getElementById('input-discount-value').value = posDiscount.value > 0 ? posDiscount.value : 0;

    bootstrap.Modal.getInstance(document.getElementById('confirmModal')).hide();

    const toast = document.getElementById('pos-toast');
    toast.style.display = 'block';
    setTimeout(() => { toast.style.display = 'none'; }, 2800);

    document.getElementById('pos-form').submit();
}

// ─── Reprise de la saisie après un refus du serveur ───────────────────────────
function posRestore() {
    if (!posOld) return;

    let lines = [];
    try { lines = JSON.parse(posOld.cart || '[]') || []; } catch (e) { /* panier illisible : on repart de zéro */ }
    lines.forEach(line => {
        // Prix et stock actuels du catalogue, pas ceux renvoyés
        const item = posCatalog.find(i => i.type === line.type && i.dbId === line.db_id);
        if (!item) return;
        const qty = item.stock === null ? line.qty : Math.min(line.qty, item.stock);
        if (qty > 0) posCart.push({ ...item, qty });
    });

    const discount = parseFloat(posOld.discount.value) || 0;
    if (posOld.discount.type && discount > 0) posDiscount = { type: posOld.discount.type, value: discount };

    const payBtn = posOld.pay in payLabels && document.querySelector(`.pay-btn[onclick*="'${posOld.pay}'"]`);
    if (payBtn) posSelectPay(payBtn, posOld.pay);

    const known = posClients.find(c => c.id === Number(posOld.clientId));
    if (known) {
        posClient = { mode: 'existing', id: known.id, name: known.name, phone: known.phone || posOld.phone || '' };
        posRenderClientChip();
    } else if (posOld.name) {
        // Formulaire rouvert et prérempli, pour corriger
        posOpenNewForm();
        document.getElementById('new-client-name').value  = posOld.name;
        document.getElementById('new-client-phone').value = posOld.phone || '';
        if (!posPhoneValid(posOld.phone || '')) posFieldError('phone', 'Numéro invalide : 8 chiffres minimum.');
    }

    posRenderCart();
}

// ─── Init ─────────────────────────────────────────────────────────────────────
posRenderItems();
posRestore();
</script>

@endsection