<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\StockMovement;
use Carbon\Carbon;

class StockMovementController extends Controller
{
    public function index()
    {
        $branchId = auth()->user()->branch_id;

        $products = Product::where('branch_id', $branchId)
            ->orderBy('name')
            ->get();

        // Prix d'achat : fiche produit, à défaut dernière commande reçue (même règle que l'export)
        $purchasePrices = Product::purchasePrices($products, $branchId);
        $products->each(fn ($product) => $product->last_purchase_price = $purchasePrices[$product->id]);

        // Marge brute si les deux prix sont disponibles
        $products->each(function ($product) {
            if ($product->last_purchase_price && $product->last_purchase_price > 0) {
                $product->margin = round(
                    (($product->price - $product->last_purchase_price) / $product->last_purchase_price) * 100,
                    1
                );
            } else {
                $product->margin = null;
            }
        });

        $criticalCount       = $products->filter(fn($p) => $p->stock_quantity <= $p->alert_threshold && $p->stock_quantity > 0)->count();
        $stockValue          = $products->sum(fn($p) => $p->price * $p->stock_quantity);
        $recentMovements     = \App\Models\StockMovement::where('branch_id', $branchId)
            ->where('created_at', '>=', now()->subDays(30))->count();
        $recentMovementsData = \App\Models\StockMovement::with('product')
            ->where('branch_id', $branchId)
            ->latest()->take(10)->get();
        activity_log('stock_movements', "Consultation mouvements de stock : $recentMovements mouvements récents, $criticalCount produits critiques");

        return view('stock.stock', compact(
            'products',
            'criticalCount',
            'stockValue',
            'recentMovements',
            'recentMovementsData'
        ));
    }
    public function movements()
    {
        $branchId = auth()->user()->branch_id;
        $last30   = Carbon::now()->subDays(30);

        $movements = StockMovement::where('branch_id', $branchId)
            ->with(['product'])
            ->latest()
            ->paginate(20);

        $products = Product::where('branch_id', $branchId)
            ->orderBy('name')
            ->get();

        $totalMovements = StockMovement::where('branch_id', $branchId)->count();

        $inCount  = StockMovement::where('branch_id', $branchId)->where('type', 'in')->where('created_at', '>=', $last30)->count();
        $inQty    = StockMovement::where('branch_id', $branchId)->where('type', 'in')->where('created_at', '>=', $last30)->sum('quantity');

        $outCount = StockMovement::where('branch_id', $branchId)->where('type', 'out')->where('created_at', '>=', $last30)->count();
        $outQty   = StockMovement::where('branch_id', $branchId)->where('type', 'out')->where('created_at', '>=', $last30)->sum('quantity');

        $lossCount = StockMovement::where('branch_id', $branchId)->where('type', 'loss')->where('created_at', '>=', $last30)->count();
        $lossQty   = StockMovement::where('branch_id', $branchId)->where('type', 'loss')->where('created_at', '>=', $last30)->sum('quantity');
        $recentMovements = StockMovement::where('branch_id', $branchId)
            ->where('created_at', '>=', $last30)
            ->count();

        $criticalCount = Product::where('branch_id', $branchId)
            ->where('stock_quantity', '<=', 5) // adapte le seuil
            ->count();
        activity_log('stock_movements', "Consultation mouvements de stock : $recentMovements mouvements récents, $criticalCount produits critiques");

        return view('stock.movements', compact(
            'movements',
            'products',
            'totalMovements',
            'inCount',
            'inQty',
            'outCount',
            'outQty',
            'lossCount',
            'lossQty'
        ));
    }

    public function storeMovement(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'type'       => 'required|in:in,out,loss',
            'quantity'   => 'required|integer|min:1',
            'reason'     => 'nullable|string|max:255',
        ]);
        $userBranchId = auth()->user()->branch_id;

        // Le produit doit appartenir à la boutique de l'utilisateur
        $product = Product::where('branch_id', $userBranchId)->find($request->product_id);
        if (! $product) {
            return back()->with('error', "Ce produit n'appartient pas à votre boutique.");
        }

        // Vérifier stock suffisant pour sortie/perte
        if (in_array($request->type, ['out', 'loss']) && $product->stock_quantity < $request->quantity) {
            return back()->with('error', 'Stock insuffisant pour effectuer cette opération.');
        }

        // Enregistrer le mouvement
        StockMovement::create([
            'product_id' => $request->product_id,
            'type'       => $request->type,
            'quantity'   => $request->quantity,
            'reason'     => $request->reason,
            'branch_id'  => $userBranchId,
        ]);

        // Mettre à jour le stock produit
        if ($request->type === 'in') {
            $product->increment('stock_quantity', $request->quantity);
        } else {
            $product->decrement('stock_quantity', $request->quantity);
        }
        activity_log('stock_movement_created', "Mouvement de stock enregistré pour le produit #{$product->id}");

        return back()->with('success', 'Mouvement de stock enregistré avec succès.');
    }

    // ── Export Excel de l'état du stock ──────────────────────────────────────
    public function export()
    {
        $branchId = auth()->user()->branch_id;
        if (! $branchId) {
            return $this->noBranch();
        }

        activity_log('stock_export', 'Export Excel du stock');

        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\StockExport($branchId),
            'stock_' . now()->format('Ymd_His') . '.xlsx'
        );
    }

    // ── Export Excel des mouvements sur une période ──────────────────────────
    public function exportMovements(Request $request)
    {
        $request->validate([
            'start' => 'required|date',
            'end'   => 'required|date|after_or_equal:start',
        ]);

        $branchId = auth()->user()->branch_id;
        if (! $branchId) {
            return $this->noBranch();
        }

        $start = Carbon::parse($request->start)->startOfDay();
        $end   = Carbon::parse($request->end)->endOfDay();

        activity_log('stock_movements_export', "Export Excel des mouvements de stock du {$start->format('d/m/Y')} au {$end->format('d/m/Y')}");

        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\StockMovementsExport($branchId, $start, $end),
            'mouvements_' . $start->format('Ymd') . '_' . $end->format('Ymd') . '.xlsx'
        );
    }

    // ── Prix d'achat : modèle Excel prérempli avec les produits de la boutique ──
    public function purchasePriceTemplate()
    {
        $branchId = auth()->user()->branch_id;
        if (! $branchId) {
            return $this->noBranch();
        }

        $products = Product::where('branch_id', $branchId)->orderBy('name')->get();
        $costs    = Product::purchasePrices($products, $branchId);

        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\Sheets\TableSheet(
                "Prix d'achat",
                ['ID', 'Produit', 'Prix vente', 'Prix achat'],
                $products->map(fn ($p) => [$p->id, $p->name, (float) $p->price, $costs[$p->id]])->all(),
            ),
            'prix_achat_' . now()->format('Ymd') . '.xlsx'
        );
    }

    // ── Prix d'achat : mise à jour groupée depuis un fichier ─────────────────
    public function importPurchasePrices(Request $request, \App\Services\PurchasePriceImport $importer)
    {
        $request->validate(
            ['file' => 'required|file|extensions:xlsx,xls,csv|max:2048'],
            [
                'file.required'   => 'Choisissez un fichier à importer.',
                'file.extensions' => 'Le fichier doit être au format Excel (.xlsx, .xls) ou CSV.',
                'file.*'          => "Le fichier n'a pas pu être envoyé (2 Mo maximum).",
            ]
        );

        $branchId = auth()->user()->branch_id;
        if (! $branchId) {
            return $this->noBranch();
        }

        try {
            $result = $importer->import($request->file('file'), $branchId);
        } catch (\RuntimeException $e) {
            return redirect()->route('stock.index')->with('error', $e->getMessage());
        }

        // Trace : anciens et nouveaux prix, pour pouvoir revenir en arrière
        $detail = collect($result['changes'])->take(300)
            ->map(fn ($c) => "{$c['name']} : " . ($c['old'] ?? '—') . " → {$c['new']}")->implode(' ; ');
        activity_log('purchase_prices_import', 'Import des prix : ' . count($result['changes']) . " produits modifiés. {$detail}");

        return redirect()->route('stock.index')->with('price_import', [
            'count'     => count($result['changes']),
            'unchanged' => $result['unchanged'],
            'skipped'   => count($result['ignored']),
            'changes'   => array_slice($result['changes'], 0, 200),
            'ignored'   => array_slice($result['ignored'], 0, 100),
        ]);
    }

    private function noBranch()
    {
        return redirect()->route('stock.index')
            ->with('error', "Action impossible : aucune boutique n'est attribuée à votre compte. Contactez un administrateur.");
    }
}
