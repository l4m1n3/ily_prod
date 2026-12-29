<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Confection;
use App\Models\Product;
use App\Models\ConfectionProduction;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ConfectionController extends Controller
{
    // ── Création depuis le catalogue du point de vente (réponse JSON) ────────
    public function storeFromPos(Request $request)
    {
        $branchId = auth()->user()->branch_id;

        $data = $request->validate([
            'name'                => 'required|string|max:255',
            'making_price'        => 'required|numeric|min:0|max:99999999',
            'products'            => 'required|array|min:1|max:50',
            'products.*.id'       => ['required', 'integer', Rule::exists('products', 'id')->where('branch_id', $branchId)],
            'products.*.quantity' => 'required|integer|min:1|max:10000',
        ], [
            'name.required'         => 'Indiquez le nom de la confection.',
            'making_price.*'        => "Indiquez le prix de la main-d'œuvre (0 si gratuit).",
            'products.required'     => 'Ajoutez au moins un composant.',
            'products.*.id.*'       => 'Choisissez un produit de votre boutique.',
            'products.*.quantity.*' => 'Quantité invalide.',
        ]);

        $name  = trim($data['name']);
        $lower = mb_strtolower($name);
        $twin  = Confection::where('branch_id', $branchId)->get(['id', 'name'])
            ->first(fn ($c) => mb_strtolower(trim($c->name)) === $lower);
        if ($twin) {
            throw ValidationException::withMessages(['name' => "« {$twin->name} » existe déjà."]);
        }

        // Un même produit choisi deux fois : on additionne
        $components = collect($data['products'])->groupBy('id')->map(fn ($lines) => (int) $lines->sum('quantity'));

        // Sans assez de composants, la confection ne pourrait pas être vendue
        $short = Product::whereKey($components->keys())->get()
            ->filter(fn ($p) => $p->stock_quantity < $components[$p->id])
            ->map(fn ($p) => "{$p->name} (besoin {$components[$p->id]}, stock {$p->stock_quantity})");
        if ($short->isNotEmpty()) {
            throw ValidationException::withMessages(['products' => 'Stock insuffisant : ' . $short->implode(', ')]);
        }

        $confection = DB::transaction(function () use ($name, $data, $components, $branchId) {
            $confection = Confection::create([
                'name'         => $name,
                'making_price' => $data['making_price'],
                'branch_id'    => $branchId,
            ]);
            $confection->products()->attach($components->map(fn ($qty) => ['quantity' => $qty])->all());

            return $confection;
        });

        activity_log('confection_created', "Confection créée depuis le point de vente : {$confection->name}");

        return response()->json($confection->fresh('products')->toPosItem(), 201);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'         => 'required|string|max:255',
            'description'  => 'nullable|string',
            'making_price' => 'required|numeric|min:0',
            'products'     => 'nullable|array',
            'products.*.id'       => ['required', Rule::exists('products', 'id')->where('branch_id', auth()->user()->branch_id)],
            'products.*.quantity' => 'required|integer|min:1',
        ]);

        $confection = Confection::create([
            'name'         => $request->name,
            'description'  => $request->description,
            'making_price' => $request->making_price,
            'branch_id'    => auth()->user()->branch_id,
        ]);

        // Attacher les produits composants
        if ($request->products) {
            foreach ($request->products as $item) {
                $confection->products()->attach($item['id'], [
                    'quantity' => $item['quantity'],
                ]);
            }
        }
        activity_log('confection_created', "Confection créée : {$confection->name}");
        return back()->with('success', 'Confection créée avec succès.');
    }

    public function update(Request $request, Confection $confection)
    {
        // Vérification de la branche
        if ($confection->branch_id !== auth()->user()->branch_id) {
            return back()->with('error', 'Permission refusée.');
        }

        $request->validate([
            'name'         => 'required|string|max:255',
            'description'  => 'nullable|string',
            'making_price' => 'required|numeric|min:0',
            'products'     => 'nullable|array',
            'products.*.id'       => ['required', Rule::exists('products', 'id')->where('branch_id', auth()->user()->branch_id)],
            'products.*.quantity' => 'required|integer|min:1',
        ]);

        $confection->update([
            'name'         => $request->name,
            'description'  => $request->description,
            'making_price' => $request->making_price,
        ]);

        // Sync les produits composants
        $sync = [];
        if ($request->products) {
            foreach ($request->products as $item) {
                $sync[$item['id']] = ['quantity' => $item['quantity']];
            }
        }
        $confection->products()->sync($sync);
        activity_log('confection_updated', "Confection mise à jour : {$confection->name}");
        return back()->with('success', 'Confection mise à jour avec succès.');
    }

    public function destroy(Confection $confection)
    {
        if ($confection->branch_id !== auth()->user()->branch_id) {
            return back()->with('error', 'Permission refusée.');
        }

        $confection->delete();
        activity_log('confection_deleted', "Confection supprimée : {$confection->name}");
        return back()->with('success', 'Confection supprimée.');
    }

    // ── Stock de confections : fabrication à l'avance / perte ────────────────
    public function stock(Request $request, Confection $confection)
    {
        $user = auth()->user();
        abort_if($confection->branch_id !== $user->branch_id, 403);

        $data = $request->validate([
            'action'   => 'required|in:produce,loss',
            'quantity' => 'required|integer|min:1|max:1000',
            'reason'   => 'nullable|string|max:255',
        ]);
        $qty = (int) $data['quantity'];

        if ($data['action'] === 'loss') {
            abort_if($user->role === 'staff', 403);
            if ($qty > $confection->stock_quantity) {
                return back()->with('error', "Seulement {$confection->stock_quantity} « {$confection->name} » en stock.");
            }

            DB::transaction(function () use ($confection, $qty, $data, $user) {
                $confection->decrement('stock_quantity', $qty);
                ConfectionProduction::create([
                    'confection_id' => $confection->id,
                    'branch_id'     => $confection->branch_id,
                    'user_id'       => $user->id,
                    'quantity'      => -$qty,
                    'reason'        => 'Perte : ' . (($data['reason'] ?? null) ?: 'non précisée'),
                ]);
            });

            activity_log('confection_loss', "Perte de {$qty} « {$confection->name} »");
            return back()->with('success', "{$qty} « {$confection->name} » retirée(s) du stock.");
        }

        // Fabrication : on consomme les composants maintenant
        $confection->load('products');
        if ($confection->products->isEmpty()) {
            return back()->with('error', "« {$confection->name} » n'a aucun composant : ajoutez-en avant de la fabriquer.");
        }

        $missing = $confection->products
            ->filter(fn ($p) => $p->stock_quantity < $p->pivot->quantity * $qty)
            ->map(fn ($p) => "{$p->name} (besoin " . ($p->pivot->quantity * $qty) . ", stock {$p->stock_quantity})");

        if ($missing->isNotEmpty()) {
            return back()->with('error', 'Stock insuffisant : ' . $missing->implode(', '));
        }

        DB::transaction(function () use ($confection, $qty, $data, $user) {
            foreach ($confection->products as $component) {
                $needed = $component->pivot->quantity * $qty;
                $component->decrement('stock_quantity', $needed);
                StockMovement::create([
                    'product_id' => $component->id,
                    'type'       => 'out',
                    'quantity'   => $needed,
                    'reason'     => "Fabrication de {$qty} « {$confection->name} »",
                    'branch_id'  => $confection->branch_id,
                ]);
            }

            $confection->increment('stock_quantity', $qty);
            ConfectionProduction::create([
                'confection_id' => $confection->id,
                'branch_id'     => $confection->branch_id,
                'user_id'       => $user->id,
                'quantity'      => $qty,
                'reason'        => ($data['reason'] ?? null) ?: 'Fabrication',
            ]);
        });

        activity_log('confection_produced', "Fabrication de {$qty} « {$confection->name} »");
        return back()->with('success', "{$qty} « {$confection->name} » fabriquée(s) et enregistrée(s) en stock.");
    }
}
