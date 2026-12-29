<?php

use App\Models\Client;
use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use Database\Seeders\DemoSeeder;

beforeEach(function () {
    $this->seed(DemoSeeder::class);
    $this->staff   = User::where('email', 'staff1.niamey@ily.test')->first();
    $this->product = Product::where('branch_id', $this->staff->branch_id)->where('stock_quantity', '>', 10)->first();
    $this->sell    = fn (array $client) => $this->actingAs($this->staff)->from('/pos')->post('/pos', $client + [
        'payment_method' => 'wave',
        'cart_data'      => json_encode([[
            'type' => 'produit', 'db_id' => $this->product->id, 'qty' => 2,
            'unit_price' => (float) $this->product->price, 'total' => 2 * (float) $this->product->price,
        ]]),
    ]);
});

it('exige d’être connecté pour le point de vente et les ventes', function (string $url) {
    $this->get($url)->assertRedirect(route('login'));
})->with(['/pos', '/ventes', '/ventes/historique', '/ventes/1']);

it('refuse une vente envoyée sans connexion', function () {
    $count = Sale::count();
    $this->post('/pos', [])->assertRedirect(route('login'));
    expect(Sale::count())->toBe($count);
});

it('réutilise la fiche quand le numéro existe déjà, quelle que soit son écriture', function (string $phone) {
    $other  = User::where('email', 'like', 'manager.%')->where('branch_id', '!=', $this->staff->branch_id)->value('branch_id');
    $client = Client::create(['name' => 'Awa Test', 'phone' => '+227 90 11 22 33', 'branch_id' => $other]);
    $count  = Client::count();

    ($this->sell)(['client_name' => 'Awa', 'client_phone' => $phone])->assertSessionHas('success');

    expect(Client::count())->toBe($count)
        ->and(Sale::latest('id')->value('client_id'))->toBe($client->id)
        ->and($client->fresh()->name)->toBe('Awa Test')
        ->and((int) $client->fresh()->total_visits)->toBe(1);
})->with(['90112233', '+22790112233', '00227 90-11-22-33', '90 11 22 33']);

it('préfère la fiche du même nom si le numéro est partagé', function () {
    Client::create(['name' => 'Papa', 'phone' => '90112233', 'branch_id' => $this->staff->branch_id]);
    $awa = Client::create(['name' => 'Awa', 'phone' => '90112233', 'branch_id' => $this->staff->branch_id]);
    ($this->sell)(['client_name' => 'awa', 'client_phone' => '90112233']);
    expect(Sale::latest('id')->value('client_id'))->toBe($awa->id);
});

it('ne confond pas deux numéros différents', function () {
    Client::create(['name' => 'Autre', 'phone' => '+227 90 11 22 33 4', 'branch_id' => $this->staff->branch_id]);
    $count = Client::count();
    ($this->sell)(['client_name' => 'Awa', 'client_phone' => '90112233']);
    expect(Client::count())->toBe($count + 1);
});

it('refuse un téléphone invalide et rend la saisie', function (string $phone) {
    $count = Client::count();
    ($this->sell)(['client_name' => 'Awa Saisie', 'client_phone' => $phone])->assertSessionHasErrors('client_phone');
    expect(Client::count())->toBe($count);

    $this->get('/pos')->assertOk()->assertSee('"name":"Awa Saisie"', false)->assertSee('"pay":"wave"', false);
})->with(['abcdefgh', '--------', '1234567', '12345678901234567890']);

it('n’empêche pas la vente à un ancien client dont le numéro est mal enregistré', function () {
    $old = Client::create(['name' => 'Ancien', 'phone' => '12345', 'branch_id' => $this->staff->branch_id]);
    ($this->sell)(['client_id' => $old->id, 'client_name' => 'Ancien', 'client_phone' => '12345'])->assertSessionHas('success');
});

it('demande un numéro valide pour un client existant sans téléphone', function () {
    $c = Client::create(['name' => 'Sans tel', 'phone' => null, 'branch_id' => $this->staff->branch_id]);
    ($this->sell)(['client_id' => $c->id, 'client_phone' => 'abcdefgh'])->assertSessionHas('error');
    ($this->sell)(['client_id' => $c->id, 'client_phone' => '90 55 66 77'])->assertSessionHas('success');
    expect($c->fresh()->phone)->toBe('90 55 66 77');
});
