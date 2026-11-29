<?php

use App\Models\Client;
use App\Models\Confection;
use App\Models\CreditNote;
use App\Models\Expense;
use App\Models\Invoice;
use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use App\Services\CashBook;
use Database\Seeders\DemoSeeder;

beforeEach(function () {
    $this->seed(DemoSeeder::class);
    $this->admin   = User::where('email', 'admin@ily.test')->first();
    $this->manager = User::where('email', 'manager.niamey@ily.test')->first();
    $this->staff   = User::where('email', 'staff1.niamey@ily.test')->first();
});

/** Une facture active de la boutique du manager, avec au moins un article. */
function activeInvoiceWithItems(int $branchId): Invoice
{
    return Invoice::where('branch_id', $branchId)
        ->whereHas('sale.saleItems')
        ->orderByDesc('id')
        ->firstOrFail();
}

// ── Annulation + avoir ───────────────────────────────────────────────────
it('annule une facture avec un avoir, la sort du CA et remet le stock', function () {
    $invoice = activeInvoiceWithItems($this->manager->branch_id);
    $sale    = $invoice->sale()->with('saleItems')->first();
    $item    = $sale->saleItems->first();
    $stockBefore = Product::find($item->product_id)->stock_quantity;
    $revenueBefore = Invoice::where('branch_id', $invoice->branch_id)->sum('total_amount');

    $this->actingAs($this->manager)
        ->post("/factures/{$invoice->id}/annuler", ['reason' => 'Erreur de saisie client', 'restock' => 1])
        ->assertSessionHas('success');

    $note = CreditNote::where('invoice_id', $invoice->id)->firstOrFail();
    expect($note->number)->toStartWith('AV-')
        ->and($note->reason)->toBe('Erreur de saisie client')
        ->and($note->user_id)->toBe($this->manager->id)
        ->and((float) $note->amount)->toBe((float) $invoice->total_amount)
        ->and($note->restocked)->toBeTrue();

    expect(Invoice::withCancelled()->find($invoice->id)->status)->toBe('cancelled')
        ->and(Invoice::find($invoice->id))->toBeNull()        // exclue par défaut
        ->and(Sale::find($sale->id))->toBeNull()
        ->and((float) Invoice::where('branch_id', $invoice->branch_id)->sum('total_amount'))
            ->toBe((float) $revenueBefore - (float) $invoice->total_amount);

    expect(Product::find($item->product_id)->stock_quantity)->toBeGreaterThanOrEqual($stockBefore + $item->quantity);
});

it('exige un motif et refuse une double annulation', function () {
    $invoice = activeInvoiceWithItems($this->manager->branch_id);

    $this->actingAs($this->manager)->post("/factures/{$invoice->id}/annuler", [])
        ->assertSessionHasErrors('reason');

    $this->actingAs($this->manager)->post("/factures/{$invoice->id}/annuler", ['reason' => 'Doublon de vente']);
    $this->actingAs($this->manager)->post("/factures/{$invoice->id}/annuler", ['reason' => 'Doublon de vente'])
        ->assertSessionHas('error');

    expect(CreditNote::where('invoice_id', $invoice->id)->count())->toBe(1);
});

it('interdit la suppression de facture au manager et l’annulation au staff', function () {
    $invoice = activeInvoiceWithItems($this->manager->branch_id);

    $this->actingAs($this->manager)->delete("/invoices/{$invoice->id}")->assertForbidden();
    $this->actingAs($this->manager)->delete("/admin/invoices/{$invoice->id}")->assertForbidden();
    $this->actingAs($this->staff)->post("/factures/{$invoice->id}/annuler", ['reason' => 'Test staff'])->assertForbidden();

    expect(Invoice::find($invoice->id))->not->toBeNull();
});

it('affiche la facture annulée barrée avec son avoir et génère le PDF', function () {
    $note = CreditNote::where('branch_id', $this->manager->branch_id)->firstOrFail(); // créée par le seeder

    $this->actingAs($this->manager)->get('/factures')
        ->assertOk()
        ->assertSee($note->number);

    $res = $this->actingAs($this->manager)->get("/avoirs/{$note->id}/pdf");
    $res->assertOk();
    expect($res->headers->get('content-type'))->toContain('pdf');
});

it('recalcule les totaux du client après annulation', function () {
    $invoice = Invoice::where('branch_id', $this->manager->branch_id)
        ->whereHas('sale', fn ($q) => $q->whereNotNull('client_id'))->firstOrFail();
    $client = Client::find($invoice->sale->client_id);
    $before = (float) $client->total_spent;

    $this->actingAs($this->manager)->post("/factures/{$invoice->id}/annuler", ['reason' => 'Annulation client']);

    expect((float) $client->fresh()->total_spent)->toBe($before - (float) $invoice->total_amount);
});

// ── Stock de confections ─────────────────────────────────────────────────
it('fabrique des confections en consommant les composants', function () {
    $c = Confection::with('products')->where('branch_id', $this->staff->branch_id)->firstOrFail();
    $c->products->each(fn ($p) => $p->update(['stock_quantity' => 500]));
    $before = $c->stock_quantity;
    $component = $c->products->first();

    $this->actingAs($this->staff)
        ->post("/confections/{$c->id}/stock", ['action' => 'produce', 'quantity' => 2])
        ->assertSessionHas('success');

    expect($c->fresh()->stock_quantity)->toBe($before + 2)
        ->and($component->fresh()->stock_quantity)->toBe(500 - 2 * $component->pivot->quantity);
});

it('refuse de fabriquer sans composants suffisants', function () {
    $c = Confection::with('products')->where('branch_id', $this->manager->branch_id)->firstOrFail();
    $c->products->first()->update(['stock_quantity' => 0]);

    $this->actingAs($this->manager)
        ->post("/confections/{$c->id}/stock", ['action' => 'produce', 'quantity' => 1])
        ->assertSessionHas('error');
});

it('vend d’abord les confections prêtes avant de consommer les composants', function () {
    $c = Confection::with('products')->where('branch_id', $this->staff->branch_id)->firstOrFail();
    $c->update(['stock_quantity' => 1]);
    $c->products->each(fn ($p) => $p->update(['stock_quantity' => 100]));
    $component = $c->products->first();

    $cart = json_encode([['type' => 'confection', 'db_id' => $c->id, 'qty' => 3, 'unit_price' => 1000, 'total' => 3000]]);
    $this->actingAs($this->staff)->post('/pos', [
        'payment_method' => 'cash', 'cart_data' => $cart,
        'client_name' => 'Client Confection', 'client_phone' => '90000002',
    ])->assertSessionHasNoErrors();

    // 1 vendue depuis le stock prêt, 2 fabriquées à la demande
    expect($c->fresh()->stock_quantity)->toBe(0)
        ->and($component->fresh()->stock_quantity)->toBe(100 - 2 * $component->pivot->quantity);
});

it('interdit au staff de déclarer une perte de confections', function () {
    $c = Confection::where('branch_id', $this->staff->branch_id)->firstOrFail();
    $c->update(['stock_quantity' => 2]);

    $this->actingAs($this->staff)->post("/confections/{$c->id}/stock", ['action' => 'loss', 'quantity' => 1])->assertForbidden();
    $this->actingAs($this->manager)->post("/confections/{$c->id}/stock", ['action' => 'loss', 'quantity' => 1])->assertSessionHas('success');
    expect($c->fresh()->stock_quantity)->toBe(1);
});

// ── Vue régions ──────────────────────────────────────────────────────────
it('affiche la vue régions à l’admin uniquement', function () {
    $this->actingAs($this->admin)->get('/admin/regions')
        ->assertOk()->assertSee('ILY Niamey')->assertSee('ILY Maradi')->assertSee('ILY Zinder');
    $this->actingAs($this->manager)->get('/admin/regions')->assertForbidden();
});

// ── Caisse jour par jour ─────────────────────────────────────────────────
it('affiche la caisse jour par jour sur une période personnalisée, cohérente avec le cash disponible', function () {
    $start = now()->subDays(6)->toDateString();
    $end   = now()->toDateString();

    $res = $this->actingAs($this->manager)->get("/finances?period=custom&start_date={$start}&end_date={$end}");
    $res->assertOk()->assertSee('Caisse (espèces) jour par jour');

    $daily = $res->viewData('cashDaily');
    expect($daily)->toHaveCount(7);

    // Chaque clôture = ouverture du lendemain
    for ($i = 1; $i < count($daily); $i++) {
        expect($daily[$i]['opening'])->toBe($daily[$i - 1]['closing']);
    }

    // Une dépense espèces payée aujourd'hui baisse la clôture du jour
    $before = end($daily)['closing'];
    Expense::create([
        'title' => 'Test caisse', 'amount' => 5000, 'type' => 'autre', 'expense_date' => $end,
        'payment_method' => 'cash', 'status' => 'payé', 'branch_id' => $this->manager->branch_id, 'user_id' => $this->manager->id,
    ]);
    $after = app(CashBook::class)->daily($this->manager->branch_id, now()->subDays(6)->startOfDay(), now()->endOfDay());
    expect(end($after)['closing'])->toBe($before - 5000);
});
