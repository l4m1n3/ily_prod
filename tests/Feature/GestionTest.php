<?php

use App\Models\Client;
use App\Models\Expense;
use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\Sale;
use App\Models\User;
use Database\Seeders\DemoSeeder;
use Illuminate\Support\Facades\DB;

beforeEach(function () {
    $this->seed(DemoSeeder::class);
    $this->admin   = User::where('email', 'admin@ily.test')->first();
    $this->manager = User::where('email', 'manager.niamey@ily.test')->first();
    $this->staff   = User::where('email', 'staff1.niamey@ily.test')->first();
});

// ── Landing page ─────────────────────────────────────────────────────────
it('affiche la landing page publique avec le contact WhatsApp', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('Ilyken Services')
        ->assertSee('https://wa.me/' . config('services.whatsapp.number'), false);
});

// ── Stock interdit au staff ──────────────────────────────────────────────
it('interdit le stock au staff mais pas au manager', function () {
    $this->actingAs($this->staff)->get('/stock')->assertForbidden();
    $this->actingAs($this->staff)->get('/stock/export')->assertForbidden();
    $this->actingAs($this->manager)->get('/stock')->assertOk();
});

it('masque le lien Stock dans le menu du staff', function () {
    $this->actingAs($this->staff)->get('/dashboard')->assertOk()->assertDontSee('/stock"', false);
    $this->actingAs($this->manager)->get('/dashboard')->assertOk()->assertSee('/stock"', false);
});

// ── Réapprovisionnement interdit au staff ───────────────────────────────
it('interdit le réapprovisionnement au staff mais pas au manager', function () {
    $this->actingAs($this->staff)->get('/reapprovisionnement')->assertForbidden();
    $this->actingAs($this->staff)->get('/reapprovisionnement/export')->assertForbidden();
    $this->actingAs($this->staff)->post('/reapprovisionnement', [])->assertForbidden();
    $this->actingAs($this->manager)->get('/reapprovisionnement')->assertOk();
});

it('masque le lien Réapprovisionnement dans le menu du staff', function () {
    $this->actingAs($this->staff)->get('/dashboard')->assertOk()->assertDontSee('/reapprovisionnement"', false);
    $this->actingAs($this->manager)->get('/dashboard')->assertOk()->assertSee('/reapprovisionnement"', false);
});

// ── Pages principales ────────────────────────────────────────────────────
it('affiche les pages de gestion pour chaque rôle', function (string $who) {
    $user = $this->{$who};
    $urls = ['/dashboard', '/pos', '/produits', '/factures', '/finances'];
    if ($who !== 'staff') $urls[] = '/reapprovisionnement';
    foreach ($urls as $url) {
        $this->actingAs($user)->get($url)->assertOk();
    }
})->with(['manager', 'staff']);

// ── Ventes : client obligatoire + nouveaux moyens de paiement ────────────
function cart(Product $p): string
{
    return json_encode([['type' => 'produit', 'db_id' => $p->id, 'qty' => 1, 'unit_price' => (float) $p->price, 'total' => (float) $p->price]]);
}

it('refuse une vente sans client', function () {
    $p = Product::where('branch_id', $this->staff->branch_id)->where('stock_quantity', '>', 5)->first();

    $this->actingAs($this->staff)
        ->post('/pos', ['payment_method' => 'cash', 'cart_data' => cart($p)])
        ->assertSessionHasErrors(['client_id', 'client_name']);
});

it('refuse un nouveau client sans téléphone', function () {
    $p = Product::where('branch_id', $this->staff->branch_id)->where('stock_quantity', '>', 5)->first();

    $this->actingAs($this->staff)
        ->post('/pos', ['payment_method' => 'cash', 'cart_data' => cart($p), 'client_name' => 'Awa'])
        ->assertSessionHasErrors('client_phone');
});

it('enregistre une vente Wave avec un nouveau client', function () {
    $p = Product::where('branch_id', $this->staff->branch_id)->where('stock_quantity', '>', 5)->first();

    $this->actingAs($this->staff)
        ->post('/pos', [
            'payment_method' => 'wave',
            'cart_data'      => cart($p),
            'client_name'    => 'Awa Test',
            'client_phone'   => '+227 90 00 00 01',
        ])
        ->assertSessionHasNoErrors();

    $client = Client::where('name', 'Awa Test')->firstOrFail();
    expect($client->phone)->toBe('+227 90 00 00 01');
    expect(Sale::where('client_id', $client->id)->value('payment_method'))->toBe('wave');
});

// ── Réapprovisionnement ──────────────────────────────────────────────────
it('décaisse la réception partielle avec le moyen de paiement choisi et met à jour le prix d’achat', function () {
    $order = PurchaseOrder::with('items')->where('branch_id', $this->manager->branch_id)
        ->where('status', 'pending')->firstOrFail();
    $item    = $order->items->first();
    $product = Product::find($item->product_id);
    $stockBefore = $product->stock_quantity;

    $lines = $order->items->mapWithKeys(fn ($i) => [$i->id => [
        'id'                => $i->id,
        'quantity_received' => $i->id === $item->id ? 2 : 0,
        'purchase_price'    => $i->id === $item->id ? 777 : $i->purchase_price,
    ]])->all();

    $this->actingAs($this->manager)
        ->post("/reapprovisionnement/{$order->id}/recevoir", ['payment_method' => 'amana', 'items' => $lines])
        ->assertSessionHas('success');

    $expense = Expense::where('type', 'commande')->latest('id')->first();
    expect((float) $expense->amount)->toBe(2 * 777.0)
        ->and($expense->payment_method)->toBe('amana')
        ->and($expense->status)->toBe('payé')
        ->and($expense->user_id)->toBe($this->manager->id);

    expect($product->fresh()->stock_quantity)->toBe($stockBefore + 2)
        ->and((float) $product->fresh()->purchase_price)->toBe(777.0)
        ->and($order->fresh()->status)->toBe('pending'); // réception partielle
});

it('exige le moyen de paiement à la réception', function () {
    $order = PurchaseOrder::with('items')->where('branch_id', $this->manager->branch_id)
        ->where('status', 'pending')->firstOrFail();
    $item = $order->items->first();

    $this->actingAs($this->manager)
        ->post("/reapprovisionnement/{$order->id}/recevoir", [
            'items' => [$item->id => ['id' => $item->id, 'quantity_received' => 1]],
        ])
        ->assertSessionHasErrors('payment_method');
});

it('déduit les dépenses payées du solde Amana dans les finances', function () {
    $branch = $this->manager->branch_id;
    $view = fn () => $this->actingAs($this->manager)->get('/finances?period=month')->viewData('methodBalances');

    $before = $view()['amana']['solde'];

    Expense::create([
        'title' => 'Test', 'amount' => 12345, 'type' => 'autre', 'expense_date' => now()->toDateString(),
        'payment_method' => 'amana', 'status' => 'payé', 'branch_id' => $branch, 'user_id' => $this->manager->id,
    ]);

    expect($view()['amana']['solde'])->toBe($before - 12345);
});

it('accepte un transfert vers Wave', function () {
    $this->actingAs($this->manager)
        ->post('/finances/cash-transfer', ['from_method' => 'cash', 'to_method' => 'wave', 'amount' => 1000])
        ->assertSessionHas('success');
    expect(DB::table('cash_transfers')->where('to_method', 'wave')->exists())->toBeTrue();
});

// ── Prix d'achat produit ─────────────────────────────────────────────────
it('permet au manager de modifier le prix d’achat, pas au staff', function () {
    $p = Product::where('branch_id', $this->manager->branch_id)->first();
    $payload = fn ($price) => [
        'name' => $p->name, 'price' => $p->price, 'purchase_price' => $price,
        'stock_quantity' => $p->stock_quantity, 'alert_threshold' => $p->alert_threshold,
    ];

    $this->actingAs($this->manager)->put("/produits/{$p->id}", $payload(450));
    expect((float) $p->fresh()->purchase_price)->toBe(450.0);

    $this->actingAs($this->staff)->put("/produits/{$p->id}", $payload(1) + ['stock_quantity' => 99999]);
    expect((float) $p->fresh()->purchase_price)->toBe(450.0)
        ->and($p->fresh()->stock_quantity)->not->toBe(99999);
});

// ── Exports Excel ────────────────────────────────────────────────────────
it('télécharge les exports Excel', function (string $url) {
    $res = $this->actingAs($this->manager)->get($url);
    $res->assertOk();
    expect($res->headers->get('content-disposition'))->toContain('.xlsx');
})->with([
    'ventes'             => fn () => '/ventes/export?start=' . now()->subMonth()->toDateString() . '&end=' . now()->toDateString(),
    'stock'              => '/stock/export',
    'bons de commande'   => '/reapprovisionnement/export',
    'un bon de commande' => fn () => '/reapprovisionnement/' . PurchaseOrder::where('branch_id', User::where('email', 'manager.niamey@ily.test')->value('branch_id'))->value('id') . '/excel',
    'dépenses'           => '/finances/depenses/export?period=month',
    'rapport financier'  => '/finances/export-global?period=month',
]);

it('interdit l’export des ventes au staff', function () {
    $this->actingAs($this->staff)
        ->get('/ventes/export?start=2026-01-01&end=2026-12-31')
        ->assertForbidden();
});
