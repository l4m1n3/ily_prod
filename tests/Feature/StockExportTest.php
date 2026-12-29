<?php

use App\Models\Product;
use App\Models\StockMovement;
use App\Models\User;
use Database\Seeders\DemoSeeder;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\IOFactory;

beforeEach(function () {
    $this->seed(DemoSeeder::class);
    $this->manager = User::where('email', 'manager.niamey@ily.test')->first();
    $this->staff   = User::where('email', 'staff1.niamey@ily.test')->first();
    $this->xlsx    = function (string $url) {
        $res = $this->actingAs($this->manager)->get($url)->assertOk();

        return IOFactory::load($res->baseResponse->getFile()->getPathname());
    };
});

it('exporte les mouvements de la période, pour la boutique du manager uniquement', function () {
    $start = now()->subDays(90);
    $end   = now()->subDays(5);
    $query = StockMovement::where('branch_id', $this->manager->branch_id)
        ->whereBetween('created_at', [$start->copy()->startOfDay(), $end->copy()->endOfDay()]);

    $book = ($this->xlsx)("/stock/mouvements/export?start={$start->toDateString()}&end={$end->toDateString()}");
    $rows = $book->getSheetByName('Mouvements')->toArray(null, true, false);

    expect($query->count())->toBeGreaterThan(0)
        ->and(count($rows) - 1)->toBe($query->count())
        ->and(array_sum(array_column(array_slice($rows, 1), 3)))->toEqual($query->sum('quantity'));

    $byProduct = $book->getSheetByName('Par produit')->toArray(null, true, false);
    $total     = end($byProduct);
    expect($total[1])->toEqual((clone $query)->where('type', 'in')->sum('quantity'))
        ->and($total[2])->toEqual((clone $query)->where('type', 'out')->sum('quantity'))
        ->and($total[3])->toEqual((clone $query)->where('type', 'loss')->sum('quantity'));
});

it('refuse une période absente ou inversée', function () {
    $this->actingAs($this->manager)->get('/stock/mouvements/export')->assertSessionHasErrors(['start', 'end']);
    $this->actingAs($this->manager)->get('/stock/mouvements/export?start=2026-12-10&end=2026-12-01')->assertSessionHasErrors('end');
});

it('interdit l’export des mouvements au staff', function () {
    $this->actingAs($this->staff)->get('/stock/mouvements/export?start=2026-12-01&end=2026-12-10')->assertForbidden();
});

it('propose l’export sur la page des mouvements', function () {
    $this->actingAs($this->manager)->get('/stock/mouvements')->assertOk()->assertSee('/stock/mouvements/export', false);
});

it('exporte en texte un motif qui commence par =', function (string $reason) {
    StockMovement::query()->delete();
    StockMovement::create([
        'product_id' => Product::where('branch_id', $this->manager->branch_id)->value('id'),
        'type' => 'in', 'quantity' => 1, 'reason' => $reason, 'branch_id' => $this->manager->branch_id,
    ]);
    $today = now()->toDateString();

    foreach (['/stock/export' => 'Mouvements 30 jours', "/stock/mouvements/export?start={$today}&end={$today}" => 'Mouvements'] as $url => $sheet) {
        $cell = ($this->xlsx)($url)->getSheetByName($sheet)->getCell('E2');
        expect($cell->getDataType())->toBe('s')->and($cell->getValue())->toBe($reason);
    }
})->with(['= retour (client', '=1+1']);

it('affiche un message au manager sans boutique au lieu d’une erreur 500', function () {
    $this->manager->update(['branch_id' => null]);

    foreach (['/stock/export', '/stock/mouvements/export?start=2026-12-01&end=2026-12-10'] as $url) {
        $this->actingAs($this->manager->fresh())->get($url)
            ->assertRedirect(route('stock.index'))->assertSessionHas('error');
    }
});

it('refuse un mouvement sur un produit d’une autre boutique', function () {
    $other  = Product::where('branch_id', '!=', $this->manager->branch_id)->first();
    $before = $other->stock_quantity;
    $count  = StockMovement::count();

    $this->actingAs($this->manager)
        ->post('/stock/mouvement', ['product_id' => $other->id, 'type' => 'in', 'quantity' => 7])
        ->assertSessionHas('error');

    expect($other->fresh()->stock_quantity)->toBe($before)->and(StockMovement::count())->toBe($count);
});

it('enregistre toujours un mouvement sur un produit de la boutique', function () {
    $own    = Product::where('branch_id', $this->manager->branch_id)->first();
    $before = $own->stock_quantity;

    $this->actingAs($this->manager)
        ->post('/stock/mouvement', ['product_id' => $own->id, 'type' => 'in', 'quantity' => 7])
        ->assertSessionHas('success');

    expect($own->fresh()->stock_quantity)->toBe($before + 7);
});

it('affiche le même prix d’achat à l’écran et dans l’Excel', function () {
    $branch = $this->manager->branch_id;

    // Fiche sans prix, mais produit déjà reçu : repli sur la dernière commande reçue
    $legacy = DB::table('purchase_order_items as poi')->join('purchase_orders as po', 'poi.purchase_order_id', '=', 'po.id')
        ->where('po.branch_id', $branch)->where('po.status', 'received')->value('poi.product_id');
    Product::whereKey($legacy)->update(['purchase_price' => null]);

    // Fiche renseignée : elle prime toujours
    $sheetPriced = Product::where('branch_id', $branch)->whereKeyNot($legacy)->first();
    $sheetPriced->update(['purchase_price' => 4321]);

    $screen = $this->actingAs($this->manager)->get('/stock')->assertOk()->viewData('products');
    $rows   = ($this->xlsx)('/stock/export')->getSheet(0)->toArray(null, true, false);

    foreach ($screen as $i => $p) {
        expect($rows[$i + 1][0])->toBe($p->name)
            ->and($rows[$i + 1][4])->toEqual($p->last_purchase_price);
    }
    expect($screen->find($sheetPriced->id)->last_purchase_price)->toBe(4321.0)
        ->and($screen->find($legacy)->last_purchase_price)->toBeGreaterThan(0);
});

it('signale « bas » un stock égal au seuil, à l’écran comme dans l’Excel', function () {
    Product::where('branch_id', $this->manager->branch_id)->update(['stock_quantity' => 10, 'alert_threshold' => 10]);

    $res = $this->actingAs($this->manager)->get('/stock')->assertOk()
        ->assertSee('data-status="low"', false)->assertDontSee('data-status="ok"', false);
    expect($res->viewData('criticalCount'))->toBe($res->viewData('products')->count());

    $rows = ($this->xlsx)('/stock/export')->getSheet(0)->toArray(null, true, false);
    expect($rows[1][3])->toBe('Stock bas');
});
