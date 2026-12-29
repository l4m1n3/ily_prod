<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Product;
use App\Models\Service;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\SaleService;
use App\Models\SaleConfection;
use App\Models\Invoice;
use App\Models\StockMovement;
use App\Models\Confection;
use App\Models\Expense;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log as FacadesLog;
use Illuminate\Support\Facades\Auth;

class SaleController extends Controller
{
    // ── POS — affichage ───────────────────────────────────────────────────────
    // public function index()
    // {
    //     $branchId = auth()->user()->branch_id;

    //     $products = Product::where('branch_id', $branchId)
    //         ->where('stock_quantity', '>=', 0)
    //         ->orderBy('name')->get();

    //     $services = Service::orderBy('name')->get();

    //     $confections = Confection::with('products')
    //         ->where('branch_id', $branchId)
    //         ->orderBy('name')->get();

    //     // Liste clients pour l'autocomplete POS (toutes agences, trié par nom)
    //     $clients = Client::orderBy('name')->get(['id', 'name', 'phone']);

    //     $pCount = $products->count();
    //     $sCount = $services->count();
    //     $cCount = $confections->count();

    //     activity_log(
    //         'sale_index',
    //         "Consultation POS : {$pCount} produits, {$sCount} services, {$cCount} confections"
    //     );

    //     return view('pos.pos', compact('products', 'services', 'confections', 'clients'));
    // }

    // Dans SaleController@index — remplacer le return view() existant par ceci :

    // ── POS — affichage ───────────────────────────────────────────────────────
    public function index()
    {
        $branchId = auth()->user()->branch_id;

        $products = Product::where('branch_id', $branchId)
            ->where('stock_quantity', '>=', 0)
            ->orderBy('name')->get();

        $services = Service::orderBy('name')->get();

        $confections = Confection::with('products')
            ->where('branch_id', $branchId)
            ->orderBy('name')->get();

        $clients = Client::orderBy('name')->get(['id', 'name', 'phone']);

        // ── Pré-sérialisation pour éviter les closures dans @json() Blade ──────
        // @json() avec fn() imbriqué dans foreach génère un ParseError Blade.
        // On prépare les tableaux scalaires ici, côté PHP.

        $productsJson = $products->map(fn($p) => [
            'id'    => 'p' . $p->id,
            'name'  => $p->name,
            'type'  => 'produit',
            'price' => (float) $p->price,
            'stock' => (int) $p->stock_quantity,
            'dbId'  => $p->id,
        ])->values()->toArray();

        $servicesJson = $services->map(fn($s) => [
            'id'          => 's' . $s->id,
            'name'        => $s->name,
            'type'        => 'service',
            'price'       => (float) $s->price,
            'stock'       => null,
            'dbId'        => $s->id,
            'serviceType' => $s->type,
        ])->values()->toArray();

        $confectionsJson = $confections->map(fn($c) => $c->toPosItem())->values()->toArray();

        $clientsJson = $clients->map(fn($c) => [
            'id'    => $c->id,
            'name'  => $c->name,
            'phone' => $c->phone ?? '',
        ])->values()->toArray();

        $pCount = $products->count();
        $sCount = $services->count();
        $cCount = $confections->count();

        activity_log(
            'sale_index',
            "Consultation POS : {$pCount} produits, {$sCount} services, {$cCount} confections"
        );

        return view('pos.pos', compact(
            'products',
            'services',
            'confections',
            'clients',
            'productsJson',
            'servicesJson',
            'confectionsJson',
            'clientsJson'
        ));
    }
    // ── POS — enregistrement ──────────────────────────────────────────────────
    public function store(Request $request)
    {
        try {
            $request->validate([
                'payment_method'  => 'required|' . \App\Support\PaymentMethod::rule(),
                'cart_data'       => 'required|json',
                // Client obligatoire : existant (client_id) ou nouveau (nom + téléphone)
                'client_id'       => 'nullable|required_without:client_name|exists:clients,id',
                'client_name'     => 'nullable|required_without:client_id|string|max:255',
                'client_phone'    => [
                    'nullable', 'required_without:client_id', 'string', 'max:30',
                    // Le numéro déjà enregistré d'un client existant n'est pas recontrôlé
                    function ($attribute, $value, $fail) use ($request) {
                        if (! $request->filled('client_id') && ! Client::isValidPhone($value)) {
                            $fail('Le numéro de téléphone du client est invalide (8 chiffres minimum).');
                        }
                    },
                ],
                'discount_type'   => 'nullable|in:percentage,fixed',
                'discount_value'  => 'nullable|numeric|min:0',
            ], [
                'client_id.required_without'    => 'Le client est obligatoire pour enregistrer une vente.',
                'client_name.required_without'  => 'Le nom du client est obligatoire.',
                'client_phone.required_without' => 'Le téléphone du client est obligatoire.',
            ]);

            // Un client existant sans numéro doit en recevoir un
            if ($request->filled('client_id')) {
                $existing = Client::find($request->client_id);
                if ($existing && blank($existing->phone) && ! Client::isValidPhone($request->client_phone)) {
                    return back()->withInput()->with('error', "Le client {$existing->name} n'a pas de téléphone valide : saisissez-le pour valider la vente.");
                }
            }

            $cartData = json_decode($request->cart_data, true);

            if (empty($cartData)) {
                return back()->withInput()->with('error', 'Le panier est vide.');
            }

            // Les articles vendus doivent venir de la boutique où la vente est enregistrée
            foreach (['produit' => Product::class, 'confection' => Confection::class] as $type => $model) {
                $ids = collect($cartData)->where('type', $type)->pluck('db_id')->unique();
                if ($model::where('branch_id', auth()->user()->branch_id)->whereKey($ids)->count() !== $ids->count()) {
                    return back()->withInput()->with('error', "Un article du panier n'est pas disponible dans votre boutique.");
                }
            }

            $sale = null;

            DB::transaction(function () use ($request, $cartData, &$sale) {

                // ── 1. Résolution du client ───────────────────────────────────
                $branchId = auth()->user()->branch_id;

                if ($request->filled('client_id')) {
                    // Client existant sélectionné dans l'autocomplete
                    $clientId = (int) $request->client_id;
                    if ($request->filled('client_phone')) {
                        Client::whereKey($clientId)->whereNull('phone')->update(['phone' => $request->client_phone]);
                        Client::whereKey($clientId)->where('phone', '')->update(['phone' => $request->client_phone]);
                    }
                } else {
                    // Nouveau client saisi en inline — on réutilise la fiche si le numéro
                    // existe déjà (toutes boutiques), sinon on la crée
                    $client = Client::findByPhone($request->client_phone, $request->client_name)
                        ?? Client::create([
                            'name'      => trim($request->client_name),
                            'phone'     => trim($request->client_phone),
                            'branch_id' => $branchId,
                        ]);
                    $clientId = $client->id;
                }

                // ── 2. Calcul du sous-total et de la remise ────────────────────
                $subtotal = collect($cartData)->sum('total');

                $discountType  = $request->filled('discount_type') ? $request->discount_type : null;
                $discountValue = (float) ($request->discount_value ?? 0);

                $discountAmount = match ($discountType) {
                    'percentage' => round($subtotal * ($discountValue / 100), 2),
                    'fixed'      => min($discountValue, $subtotal), // ne jamais dépasser le sous-total
                    default      => 0,
                };

                // Sécurité : une remise ne peut jamais rendre le total négatif
                $discountAmount = max(0, min($discountAmount, $subtotal));
                $totalAmount    = $subtotal - $discountAmount;

                // ── 3. Création de la vente ────────────────────────────────────
                $sale = Sale::create([
                    'user_id'         => auth()->id(),
                    'client_id'       => $clientId,   // nullable
                    'subtotal'        => $subtotal,
                    'discount_type'   => $discountType,
                    'discount_value'  => $discountValue,
                    'discount_amount' => $discountAmount,
                    'total_amount'    => $totalAmount,
                    'payment_method'  => $request->payment_method,
                    'sold_at'         => now(),
                    'branch_id'       => $branchId,
                ]);

                // ── 4. Lignes du panier ────────────────────────────────────────
                foreach ($cartData as $line) {

                    if ($line['type'] === 'produit') {

                        SaleItem::create([
                            'sale_id'     => $sale->id,
                            'product_id'  => $line['db_id'],
                            'quantity'    => $line['qty'],
                            'unit_price'  => $line['unit_price'],
                            'total_price' => $line['total'],
                        ]);

                        Product::findOrFail($line['db_id'])
                            ->decrement('stock_quantity', $line['qty']);

                        StockMovement::create([
                            'product_id' => $line['db_id'],
                            'type'       => 'out',
                            'quantity'   => $line['qty'],
                            'reason'     => 'Vente #' . $sale->id,
                            'branch_id'  => $branchId,
                        ]);
                    } elseif ($line['type'] === 'service') {

                        $service = Service::findOrFail($line['db_id']);

                        SaleService::create([
                            'sale_id'    => $sale->id,
                            'service_id' => $line['db_id'],
                            'price'      => $line['total'],
                        ]);

                        if ($service->is_delivery) {
                            Expense::create([
                                'title'        => 'Frais livraison - Vente #' . $sale->id,
                                'amount'       => $line['total'],
                                'type'         => 'livraison',
                                'expense_date' => now(),
                                'status'       => 'pending',
                                'branch_id'    => $branchId,
                                'user_id'      => auth()->id(),
                            ]);
                        }
                    } elseif ($line['type'] === 'confection') {

                        SaleConfection::create([
                            'sale_id'       => $sale->id,
                            'confection_id' => $line['db_id'],
                            'quantity'      => $line['qty'],
                            'unit_price'    => $line['unit_price'],
                            'total_price'   => $line['total'],
                        ]);

                        $confection = Confection::with('products')->lockForUpdate()->findOrFail($line['db_id']);

                        // 1. On vend d'abord les confections déjà fabriquées (stock prêt)…
                        $fromStock = min((int) $line['qty'], max(0, (int) $confection->stock_quantity));
                        if ($fromStock > 0) {
                            $confection->decrement('stock_quantity', $fromStock);
                            \App\Models\ConfectionProduction::create([
                                'confection_id' => $confection->id,
                                'branch_id'     => $branchId,
                                'user_id'       => auth()->id(),
                                'quantity'      => -$fromStock,
                                'reason'        => "Vente #{$sale->id}",
                            ]);
                        }

                        // 2. …le reste est fabriqué à la demande avec les composants
                        $toMake = (int) $line['qty'] - $fromStock;
                        foreach ($toMake > 0 ? $confection->products : [] as $component) {
                            $needed = $component->pivot->quantity * $toMake;
                            $component->decrement('stock_quantity', $needed);

                            StockMovement::create([
                                'product_id' => $component->id,
                                'type'       => 'out',
                                'quantity'   => $needed,
                                'reason'     => "Confection \"{$confection->name}\" — Vente #{$sale->id}",
                                'branch_id'  => $branchId,
                            ]);
                        }
                    }
                }

                // ── 5. Facture ─────────────────────────────────────────────────
                // On copie subtotal/discount_amount sur la facture pour qu'elle
                // reste figée même si la vente est modifiée par la suite.
                Invoice::create([
                    'sale_id'         => $sale->id,
                    'invoice_number'  => 'INV-' . str_pad($sale->id, 6, '0', STR_PAD_LEFT),
                    'subtotal'        => $subtotal,
                    'discount_amount' => $discountAmount,
                    'total_amount'    => $totalAmount,
                    'issued_at'       => now(),
                    'branch_id'       => $branchId,
                ]);

                // ── 6. Mise à jour des totaux client ───────────────────────────
                if ($clientId) {
                    Client::findOrFail($clientId)->recomputeTotals();
                }
            });

            $clientLabel = $sale->client_id
                ? "client #{$sale->client_id}"
                : ($request->boolean('is_anonymous') ? 'vente anonyme' : 'sans client');

            $discountLabel = $sale->discount_amount > 0
                ? sprintf(', remise %s FCFA', number_format($sale->discount_amount, 0, ',', ' '))
                : '';

            activity_log('sale_created', "Vente #{$sale->id} créée ({$clientLabel}{$discountLabel})");

            return redirect()->back()->with('success', 'Vente enregistrée et facture générée avec succès.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e; // messages de validation affichés tels quels
        } catch (\Throwable $th) {
            FacadesLog::error('Erreur lors de la création de la vente : ' . $th->getMessage(), [
                'stack' => $th->getTraceAsString(),
            ]);
            return back()->withInput()->with('error', 'Une erreur est survenue lors de l\'enregistrement de la vente. Veuillez réessayer.');
        }
    }
    // ── Historique ────────────────────────────────────────────────────────────
    public function history()
    {
        $branchId = auth()->user()->branch_id;

        $sales = Sale::with(['invoice', 'user', 'client'])
            ->where('branch_id', $branchId)
            ->latest('sold_at')
            ->paginate(20);

        $total = $sales->total();
        activity_log('sale_history', "Consultation historique des ventes : {$total} ventes affichées");

        return view('sales.history', compact('sales'));
    }

    // ── Détail vente ──────────────────────────────────────────────────────────
    public function show(Sale $sale)
    {
        $this->authorizeBranch($sale->branch_id);

        $sale->load([
            'saleItems.product',
            'saleServices.service',
            'saleConfections.confection',
            'invoice',
            'user',
            'client',        // ← ajouté
        ]);

        activity_log('sale_show', "Consultation vente #{$sale->id}");

        return view('sales.show', compact('sale'));
    }

    // ── Export Excel des ventes / factures sur une période ───────────────────
    public function export(Request $request)
    {
        $request->validate([
            'start' => 'required|date',
            'end'   => 'required|date|after_or_equal:start',
        ]);

        $start = \Carbon\Carbon::parse($request->start)->startOfDay();
        $end   = \Carbon\Carbon::parse($request->end)->endOfDay();

        activity_log('sales_export', "Export Excel des ventes du {$start->format('d/m/Y')} au {$end->format('d/m/Y')}");

        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\SalesExport(auth()->user()->branch_id, $start, $end),
            'ventes_' . $start->format('Ymd') . '_' . $end->format('Ymd') . '.xlsx'
        );
    }
}
