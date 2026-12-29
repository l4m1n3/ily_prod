<?php

use App\Models\Invoice;
use App\Models\Service;
use App\Models\User;
use Database\Seeders\DemoSeeder;
use Illuminate\Support\Facades\Route;

beforeEach(function () {
    $this->seed(DemoSeeder::class);
    $this->admin   = User::where('email', 'admin@ily.test')->first();
    $this->manager = User::where('email', 'manager.niamey@ily.test')->first();
    $this->staff   = User::where('email', 'staff1.niamey@ily.test')->first();
});

it('exige une connexion sur toutes les routes sauf les pages publiques', function () {
    $public = ['/', 'up', 'login', 'logout', 'forgot-password', 'reset-password', 'reset-password/{token}'];

    $open = collect(Route::getRoutes()->getRoutes())
        ->reject(fn ($r) => in_array($r->uri(), $public, true) || str_starts_with($r->uri(), 'storage/') || str_starts_with($r->uri(), '_'))
        ->reject(fn ($r) => in_array('auth', $r->gatherMiddleware(), true))
        ->map(fn ($r) => implode('|', $r->methods()) . ' ' . $r->uri())->values()->all();

    expect($open)->toBe([]);
});

it('réserve /admin aux admins, sauf le stock et l’annulation de facture', function () {
    $managerToo = ['admin/stock', 'admin/invoices/{invoice}/cancel'];
    $routes     = collect(Route::getRoutes()->getRoutes())->filter(fn ($r) => str_starts_with($r->uri() . '/', 'admin/'));

    expect($routes->count())->toBeGreaterThan(30);
    foreach ($routes as $r) {
        $expected = in_array($r->uri(), $managerToo, true) ? 'role:admin,manager' : 'role:admin';
        expect($r->gatherMiddleware())->toContain('auth', $expected);
    }
});

it('empêche le staff et le manager de changer un rôle ou de créer un utilisateur', function (string $who) {
    $user  = $this->{$who};
    $count = User::count();

    $this->actingAs($user)->put("/admin/users/{$user->id}", [
        'name' => $user->name, 'email' => $user->email, 'role' => 'admin', 'branch_id' => $user->branch_id,
    ])->assertForbidden();
    $this->actingAs($user)->post('/admin/users', [
        'name' => 'X', 'email' => 'x@x.test', 'role' => 'admin', 'password' => 'motdepasse', 'password_confirmation' => 'motdepasse',
    ])->assertForbidden();
    $this->actingAs($user)->get('/admin/clients/export')->assertForbidden();

    expect($user->fresh()->role)->toBe($who)->and(User::count())->toBe($count);
})->with(['staff', 'manager']);

it('laisse l’admin gérer les utilisateurs', function () {
    $this->actingAs($this->admin)->put("/admin/users/{$this->staff->id}", [
        'name' => $this->staff->name, 'email' => $this->staff->email, 'role' => 'manager', 'branch_id' => $this->staff->branch_id,
    ])->assertRedirect(route('admin.users'));
    expect($this->staff->fresh()->role)->toBe('manager');
});

it('renvoie un visiteur vers la connexion sans rien modifier', function () {
    $service = Service::first();

    $this->get('/factures/' . Invoice::value('id') . '/pdf')->assertRedirect(route('login'));
    $this->put("/services/{$service->id}", ['name' => 'X', 'price' => 1])->assertRedirect(route('login'));
    $this->delete("/services/{$service->id}")->assertRedirect(route('login'));

    expect($service->fresh()?->name)->toBe($service->name);
});
