<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Confection;
use App\Models\Product;
use App\Models\ConfectionProduction;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;

class ConfectionController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name'         => 'required|string|max:255',
            'description'  => 'nullable|string',
            'making_price' => 'required|numeric|min:0',
            'products'     => 'nullable|array',
            'products.*.id'       => 'required|exists:products,id',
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
            'products.*.id'       => 'required|exists:products,id',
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
