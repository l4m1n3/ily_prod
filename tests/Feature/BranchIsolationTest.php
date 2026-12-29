<?php

use App\Models\Confection;
use App\Models\Invoice;
use App\Models\Product;
use App\Models\Sale;
use App\Models\Service;
use App\Models\ServiceSchedule;
use App\Models\User;
use Database\Seeders\DemoSeeder;
use Illuminate\Support\Facades\DB;

beforeEach(function () {
    $this->seed(DemoSeeder::class);
    $this->admin   = User::where('email', 'admin@ily.test')->first();
    $this->manager = User::where('email', 'manager.niamey@ily.test')->first();
    $this->staff   = User::where('email', 'staff1.niamey@ily.test')->first();
    $this->mine    = $this->staff->branch_id;
    $this->form    = fn (array $data = []) => $data + [
        'service_id' => Service::value('id'), 'contact_number' => '90112233', 'address' => 'Niamey',
        'scheduled_date' => now()->addDay()->toDateString(), 'status' => 'pending',
    ];
});

it('bloque la facture d’une autre boutique, sauf pour l’admin', function () {
    $own   = Invoice::where('branch_id', $this->mine)->first();
    $other = Invoice::where('branch_id', '!=', $this->mine)->first();

    foreach ([$this->staff, $this->manager] as $user) {
        $this->actingAs($user)->get("/factures/{$other->id}/pdf")->assertForbidden();
        $this->actingAs($user)->get("/ventes/{$other->sale_id}")->assertForbidden();
    }
    $this->actingAs($this->staff)->get("/factures/{$own->id}/pdf")->assertOk();
    $this->actingAs($this->admin)->get("/factures/{$other->id}/pdf")->assertOk();
});

it('empêche un manager d’annuler la facture d’une autre boutique', function (string $url) {
    $other = Invoice::where('branch_id', '!=', $this->mine)->first();
    $url   = str_replace('{id}', $other->id, $url);

    $this->actingAs($this->manager)->post($url, ['reason' => 'Essai annulation'])->assertForbidden();
    expect(Invoice::withCancelled()->find($other->id)->status)->toBe('active');

    $this->actingAs($this->admin)->post($url, ['reason' => 'Annulation admin'])->assertSessionHas('success');
    expect(Invoice::withCancelled()->find($other->id)->status)->toBe('cancelled');
})->with(['/admin/invoices/{id}/cancel', '/factures/{id}/annuler']);

it('ne laisse pas modifier ni déplacer le produit d’une autre boutique', function () {
    $other = Product::where('branch_id', '!=', $this->mine)->where('branch_id', '!=', $this->admin->branch_id)->first();
    $data  = ['name' => $other->name, 'price' => 1, 'stock_quantity' => 5];

    $this->actingAs($this->manager)->put("/produits/{$other->id}", $data)->assertForbidden();
    expect($other->fresh()->price)->toBe($other->price);

    // L'admin peut le modifier, et le produit reste dans sa boutique
    $this->actingAs($this->admin)->put("/produits/{$other->id}", $data)->assertSessionHas('success');
    expect((float) $other->fresh()->price)->toBe(1.0)->and($other->fresh()->branch_id)->toBe($other->branch_id);
});

it('refuse de vendre un article d’une autre boutique', function (string $type, string $model) {
    $other = $model::where('branch_id', '!=', $this->mine)->first();
    $count = Sale::count();

    $this->actingAs($this->staff)->post('/pos', [
        'payment_method' => 'cash', 'client_name' => 'Awa', 'client_phone' => '90112233',
        'cart_data' => json_encode([['type' => $type, 'db_id' => $other->id, 'qty' => 1, 'unit_price' => 1, 'total' => 1]]),
    ])->assertSessionHas('error');

    expect(Sale::count())->toBe($count)->and($other->fresh()->stock_quantity)->toBe($other->stock_quantity);
})->with([['produit', Product::class], ['confection', Confection::class]]);

it('refuse un composant d’une autre boutique dans une confection', function () {
    $other = Product::where('branch_id', '!=', $this->mine)->first();
    $data  = ['name' => 'Test', 'making_price' => 1, 'products' => [['id' => $other->id, 'quantity' => 1]]];

    $this->actingAs($this->staff)->post('/confections', $data)->assertSessionHasErrors('products.0.id');
    $own = Confection::where('branch_id', $this->mine)->first();
    $this->actingAs($this->staff)->put("/confections/{$own->id}", $data)->assertSessionHasErrors('products.0.id');
});

it('sépare les plannings par boutique', function () {
    $other = ServiceSchedule::where('branch_id', '!=', $this->mine)->firstOrFail();
    $own   = ServiceSchedule::where('branch_id', $this->mine)->firstOrFail();

    $this->actingAs($this->staff);
    $this->get("/service-schedules/{$other->id}")->assertForbidden();
    $this->get("/service-schedules/{$other->id}/edit")->assertForbidden();
    $this->get("/service-schedules/{$other->id}/print")->assertForbidden();
    $this->put("/service-schedules/{$other->id}", ($this->form)())->assertForbidden();
    $this->patch("/service-schedules/{$other->id}/status", ['status' => 'cancelled'])->assertForbidden();
    $this->delete("/service-schedules/{$other->id}")->assertForbidden();
    expect($other->fresh()->status)->toBe($other->status);

    $this->get("/service-schedules/{$own->id}")->assertOk();
    $list = $this->get('/service-schedules')->assertOk();
    expect($list->viewData('stats')['total'])->toBe(ServiceSchedule::where('branch_id', $this->mine)->count())
        ->and($list->viewData('schedules')->pluck('branch_id')->unique()->all())->toBe([$this->mine]);
    expect($this->get('/service-schedules/create')->assertOk()->viewData('sales')->pluck('branch_id')->unique()->all())->toBe([$this->mine]);

    $this->actingAs($this->admin)->get("/service-schedules/{$other->id}")->assertOk();
    expect($this->get('/service-schedules')->viewData('stats')['total'])->toBe(ServiceSchedule::count());
});

it('rattache une nouvelle prestation à la bonne boutique', function () {
    $this->actingAs($this->staff)->post('/service-schedules', ($this->form)())->assertSessionHas('success');
    expect(ServiceSchedule::latest('id')->value('branch_id'))->toBe($this->mine);

    $foreign = Sale::where('branch_id', '!=', $this->mine)->first();
    $this->post('/service-schedules', ($this->form)(['sale_id' => $foreign->id]))->assertSessionHasErrors('sale_id');

    // Admin : boutique de la vente, sinon aucune (visible par toutes)
    $this->actingAs($this->admin)->post('/admin/schedules', ($this->form)(['sale_id' => $foreign->id]));
    expect(ServiceSchedule::latest('id')->value('branch_id'))->toBe($foreign->branch_id);
    $this->post('/admin/schedules', ($this->form)());
    $shared = ServiceSchedule::latest('id')->first();
    expect($shared->branch_id)->toBeNull();
    $this->actingAs($this->staff)->get("/service-schedules/{$shared->id}")->assertOk();
});

it('reprend la boutique de la vente pour les prestations déjà enregistrées', function () {
    $schedule = ServiceSchedule::whereNotNull('sale_id')->first();
    $expected = $schedule->branch_id;
    DB::table('service_schedules')->update(['branch_id' => null]);

    (require database_path('migrations/2026_12_29_100000_add_branch_id_to_service_schedules_table.php'))->up();

    expect($schedule->fresh()->branch_id)->toBe($expected)
        ->and(ServiceSchedule::whereNotNull('sale_id')->whereNull('branch_id')->count())->toBe(0);
});
