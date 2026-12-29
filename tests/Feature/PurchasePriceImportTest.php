<?php

use App\Models\Product;
use App\Models\User;
use Database\Seeders\DemoSeeder;
use Illuminate\Http\UploadedFile;
use PhpOffice\PhpSpreadsheet\IOFactory;

beforeEach(function () {
    $this->seed(DemoSeeder::class);
    $this->manager  = User::where('email', 'manager.niamey@ily.test')->first();
    $this->staff    = User::where('email', 'staff1.niamey@ily.test')->first();
    $this->products = Product::where('branch_id', $this->manager->branch_id)->orderBy('name')->get();
    $this->upload   = fn (UploadedFile $f) => $this->actingAs($this->manager)->post('/stock/prix-achat/import', ['file' => $f]);
    $this->csv      = fn (string $content) => ($this->upload)(UploadedFile::fake()->createWithContent('prix.csv', $content));
    $this->cost     = fn (Product $p) => $p->fresh()->purchase_price === null ? null : (float) $p->fresh()->purchase_price;
});

it('met à jour tous les prix avec le modèle téléchargé, modifié puis renvoyé', function () {
    $res   = $this->actingAs($this->manager)->get('/stock/prix-achat/modele')->assertOk();
    $book  = IOFactory::load($res->baseResponse->getFile()->getPathname());
    $sheet = $book->getActiveSheet();
    expect($sheet->getHighestDataRow())->toBe($this->products->count() + 1);

    foreach ($this->products as $i => $p) {
        $sheet->setCellValue('D' . ($i + 2), 1000 + $i);
    }
    $path = tempnam(sys_get_temp_dir(), 'px') . '.xlsx';
    IOFactory::createWriter($book, 'Xlsx')->save($path);

    ($this->upload)(new UploadedFile($path, 'prix.xlsx', null, null, true))
        ->assertRedirect(route('stock.index'))->assertSessionHas('price_import');

    foreach ($this->products as $i => $p) {
        expect(($this->cost)($p))->toBe(1000.0 + $i);
    }
    $this->get('/stock')->assertOk()->assertSee('price-import-result', false);
});

it('accepte aussi l’export du stock, par nom de produit', function () {
    $book  = IOFactory::load($this->actingAs($this->manager)->get('/stock/export')->baseResponse->getFile()->getPathname());
    $sheet = $book->getSheet(0);
    $sheet->setCellValue('E2', 1234);
    $path = tempnam(sys_get_temp_dir(), 'px') . '.xlsx';
    IOFactory::createWriter($book, 'Xlsx')->save($path);

    ($this->upload)(new UploadedFile($path, 'stock.xlsx', null, null, true));
    expect(($this->cost)($this->products[0]))->toBe(1234.0)
        ->and(session('price_import')['count'])->toBe(1)
        ->and(session('price_import')['skipped'])->toBe(0);
});

it('lit les écritures de prix courantes', function (string $written, float $expected) {
    ($this->csv)("Produit;Prix d'achat\n{$this->products[0]->name};{$written}\n");
    expect(($this->cost)($this->products[0]))->toBe($expected);
})->with([['1501', 1501.0], ['1 501', 1501.0], ["1\u{202F}501 FCFA", 1501.0], ['1.501', 1501.0], ['12,5', 12.5]]);

it('lit un CSV enregistré par Excel en Windows-1252', function () {
    $p = $this->products->first(fn ($p) => str_contains($p->name, 'é'));
    ($this->csv)(mb_convert_encoding("Désignation;Prix achat\n{$p->name};4242\n", 'Windows-1252', 'UTF-8'));
    expect(($this->cost)($p))->toBe(4242.0);
});

it('ignore et signale les lignes douteuses sans bloquer les autres', function () {
    [$ok, $empty, $bad, $negative, $twice, $shifted] = $this->products->take(6)->all();
    $before = fn () => Product::whereKey([$empty->id, $bad->id, $negative->id, $twice->id, $shifted->id])->orderBy('id')->pluck('purchase_price')->all();
    $prices = $before();

    ($this->csv)(implode("\n", [
        'ID;Produit;Prix achat',
        "{$ok->id};{$ok->name};777",
        "{$empty->id};{$empty->name};",
        "{$bad->id};{$bad->name};abc",
        "{$negative->id};{$negative->name};-5",
        "{$twice->id};{$twice->name};10",
        "{$twice->id};{$twice->name};20",
        "{$shifted->id};{$ok->name};30",
        ';Produit inconnu;40',
    ]));

    expect(($this->cost)($ok))->toBe(777.0)
        ->and($before())->toBe($prices)
        ->and(session('price_import')['count'])->toBe(1)
        ->and(session('price_import')['skipped'])->toBe(5);
});

it('ne touche jamais aux produits d’une autre boutique', function () {
    $other = Product::where('branch_id', '!=', $this->manager->branch_id)->first();
    $old   = $other->purchase_price;
    ($this->csv)("ID;Produit;Prix achat\n{$other->id};{$other->name};9\n");
    expect($other->fresh()->purchase_price)->toBe($old);
});

it('refuse un nom porté par deux produits', function () {
    $p    = $this->products[0];
    $twin = $p->replicate();
    $twin->save();
    $old = $p->purchase_price;
    ($this->csv)("Produit;Prix achat\n{$p->name};9\n");
    expect($p->fresh()->purchase_price)->toBe($old)->and(session('price_import')['skipped'])->toBe(1);
});

it('refuse un fichier inutilisable', function () {
    ($this->csv)("Nom;Tarif\nRose;10\n")->assertSessionHas('error');
    ($this->upload)(UploadedFile::fake()->createWithContent('faux.xlsx', 'pas un classeur'))->assertSessionHas('error');
    ($this->upload)(UploadedFile::fake()->createWithContent('prix.pdf', 'x'))->assertSessionHasErrors('file');
});

it('interdit l’import des prix au staff', function () {
    $this->actingAs($this->staff)->get('/stock/prix-achat/modele')->assertForbidden();
    $this->actingAs($this->staff)->post('/stock/prix-achat/import')->assertForbidden();
});
