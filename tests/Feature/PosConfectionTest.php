<?php

use App\Models\Confection;
use App\Models\Product;
use App\Models\SaleConfection;
use App\Models\User;
use Database\Seeders\DemoSeeder;

beforeEach(function () {
    $this->seed(DemoSeeder::class);
    $this->staff = User::where('email', 'staff1.niamey@ily.test')->first();
    [$this->a, $this->b] = Product::where('branch_id', $this->staff->branch_id)->where('stock_quantity', '>', 10)->take(2)->get()->all();
    $this->create = fn (array $data = []) => $this->actingAs($this->staff)->postJson('/pos/confections', $data + [
        'name'         => 'Bouquet Express',
        'making_price' => 500,
        'products'     => [['id' => $this->a->id, 'quantity' => 2], ['id' => $this->b->id, 'quantity' => 1]],
    ]);
});

it('crée une confection depuis le POS puis la vend en consommant ses composants', function () {
    $total = 500 + 2 * $this->a->price + $this->b->price;
    $item  = ($this->create)()->assertCreated()->assertJson(['name' => 'Bouquet Express', 'type' => 'confection'])->json();

    expect((float) $item['price'])->toBe((float) $total)
        ->and($item['stock'])->toBeGreaterThan(0)
        ->and($item['composition'])->toHaveCount(2)
        ->and(Confection::find($item['dbId'])->branch_id)->toBe($this->staff->branch_id);

    $before = $this->a->fresh()->stock_quantity;
    $this->post('/pos', [
        'payment_method' => 'cash', 'client_name' => 'Awa', 'client_phone' => '90112233',
        'cart_data' => json_encode([['type' => 'confection', 'db_id' => $item['dbId'], 'qty' => 1, 'unit_price' => $total, 'total' => $total]]),
    ])->assertSessionHas('success');

    expect(SaleConfection::where('confection_id', $item['dbId'])->exists())->toBeTrue()
        ->and($this->a->fresh()->stock_quantity)->toBe($before - 2);
});

it('additionne un composant choisi deux fois', function () {
    $item = ($this->create)(['products' => [['id' => $this->a->id, 'quantity' => 2], ['id' => $this->a->id, 'quantity' => 3]]])->json();
    expect($item['composition'])->toHaveCount(1)->and($item['composition'][0]['qty'])->toBe(5);
});

it('refuse une confection incomplète, en double ou irréalisable', function () {
    $other = Product::where('branch_id', '!=', $this->staff->branch_id)->first();
    $count = Confection::count();

    ($this->create)(['name' => ''])->assertJsonValidationErrors('name');
    ($this->create)(['making_price' => -1])->assertJsonValidationErrors('making_price');
    ($this->create)(['products' => []])->assertJsonValidationErrors('products');
    ($this->create)(['products' => [['id' => $other->id, 'quantity' => 1]]])->assertJsonValidationErrors('products.0.id');
    ($this->create)(['products' => [['id' => $this->a->id, 'quantity' => 9999]]])->assertJsonValidationErrors('products');
    expect(Confection::count())->toBe($count);

    ($this->create)()->assertCreated();
    ($this->create)(['name' => ' bouquet express '])->assertJsonValidationErrors('name');
    expect(Confection::count())->toBe($count + 1);
});

it('refuse la création sans connexion', function () {
    $this->postJson('/pos/confections', [])->assertUnauthorized();
});
