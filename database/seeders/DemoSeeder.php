<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\Branch;
use App\Models\CashRegister;
use App\Models\CashTransfer;
use App\Models\Client;
use App\Models\Confection;
use App\Models\Expense;
use App\Models\Invoice;
use App\Models\Paie;
use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\Sale;
use App\Models\Service;
use App\Models\ServiceSchedule;
use App\Models\StockMovement;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Données de démonstration pour tester l'application.
 *
 * Tous les comptes ont le mot de passe : "password"
 *   admin@ily.test             → admin   (accès /admin)
 *   manager.<ville>@ily.test   → manager (une boutique)
 *   staff1.<ville>@ily.test    → staff   (une boutique)
 *   staff2.<ville>@ily.test    → staff
 */
class DemoSeeder extends Seeder
{
    private const PASSWORD = 'password';

    private const PRODUCTS = [
        // nom, prix, stock, seuil alerte
        ['Rose rouge', 1000, 200, 30],
        ['Rose blanche', 1000, 150, 30],
        ['Lys', 1500, 80, 15],
        ['Tulipe', 1200, 60, 15],
        ['Orchidée en pot', 15000, 12, 3],
        ['Tournesol', 800, 5, 10],          // stock bas volontairement
        ['Papier cadeau', 500, 300, 50],
        ['Ruban satin', 250, 400, 50],
        ['Carte de vœux', 1000, 100, 20],
        ['Vase en verre', 5000, 2, 5],      // stock bas volontairement
        ['Chocolats (boîte)', 6000, 40, 10],
        ['Peluche', 7500, 25, 5],
    ];

    private const CLIENT_NAMES = [
        'Aïchatou Moussa', 'Ibrahim Issoufou', 'Mariama Hamani', 'Abdoulaye Saley',
        'Fatouma Garba', 'Ousmane Djibo', 'Hadiza Abdou', 'Moussa Boubacar',
        'Rakia Seyni', 'Issa Mahamadou', 'Zeinabou Ali', 'Amadou Hassane',
    ];

    public function run(): void
    {
        Model::unguard();

        DB::transaction(function () {
            $branches = $this->seedBranches();
            $users = $this->seedUsers($branches);
            $services = $this->seedServices();

            foreach ($branches as $city => $branch) {
                $branchUsers = collect($users)->where('branch_id', $branch->id)->values();
                $products = $this->seedProducts($branch);
                $confections = $this->seedConfections($branch, $products);
                $clients = $this->seedClients($branch);
                $this->seedSuppliersAndOrders($branch, $branchUsers->first(), $products);
                $this->seedSales($branch, $branchUsers, $products, $services, $confections, $clients);
                $this->seedCancellation($branch, $branchUsers->firstWhere('role', 'manager') ?? $branchUsers->first());
                $this->seedExpenses($branch, $branchUsers);
                $this->seedCash($branch, $branchUsers->first());
            }

            $this->seedPaies($users);
            $this->seedActivityLogs($users);
        });

        Model::reguard();

        $this->command?->info('Comptes de test (mot de passe "'.self::PASSWORD.'") :');
        $this->command?->table(
            ['Email', 'Rôle', 'Boutique'],
            User::with('branch')->orderBy('id')->get()
                ->map(fn ($u) => [$u->email, $u->role, $u->branch?->name ?? '—'])
                ->all()
        );
    }

    /** @return array<string, Branch> */
    private function seedBranches(): array
    {
        $branches = [];
        foreach (['Niamey', 'Maradi', 'Zinder'] as $city) {
            $branches[$city] = Branch::firstOrCreate(
                ['name' => "ILY {$city}"],
                ['city' => $city]
            );
        }

        return $branches;
    }

    /** @param array<string, Branch> $branches */
    private function seedUsers(array $branches): array
    {
        $users = [];

        $users[] = User::updateOrCreate(
            ['email' => 'admin@ily.test'],
            [
                'name' => 'Administrateur',
                'password' => self::PASSWORD,
                'role' => 'admin',
                'branch_id' => $branches['Niamey']->id,
                'email_verified_at' => now(),
            ]
        );

        foreach ($branches as $city => $branch) {
            $slug = strtolower($city);
            $accounts = [
                ["manager.{$slug}@ily.test", "Manager {$city}", 'manager'],
                ["staff1.{$slug}@ily.test", "Vendeur 1 {$city}", 'staff'],
                ["staff2.{$slug}@ily.test", "Vendeur 2 {$city}", 'staff'],
            ];

            foreach ($accounts as [$email, $name, $role]) {
                $users[] = User::updateOrCreate(
                    ['email' => $email],
                    [
                        'name' => $name,
                        'password' => self::PASSWORD,
                        'role' => $role,
                        'branch_id' => $branch->id,
                        'email_verified_at' => now(),
                    ]
                );
            }
        }

        return $users;
    }

    private function seedServices(): array
    {
        $data = [
            ['Livraison Niamey centre', 'simple', 1500, true],
            ['Livraison hors centre', 'semi_prive', 3000, true],
            ['Décoration salle mariage', 'prive', 150000, false],
            ['Décoration voiture', 'semi_prive', 25000, false],
            ['Composition sur place', 'simple', 2000, false],
        ];

        return collect($data)->map(fn ($s) => Service::firstOrCreate(
            ['name' => $s[0]],
            ['type' => $s[1], 'price' => $s[2], 'is_delivery' => $s[3]]
        ))->all();
    }

    private function seedProducts(Branch $branch): array
    {
        return collect(self::PRODUCTS)->map(function ($p) use ($branch) {
            $product = Product::create([
                'name' => $p[0],
                'description' => "{$p[0]} — {$branch->city}",
                'price' => $p[1],
                'purchase_price' => round($p[1] * 0.6),
                'stock_quantity' => $p[2],
                'alert_threshold' => $p[3],
                'branch_id' => $branch->id,
            ]);

            StockMovement::create([
                'product_id' => $product->id,
                'type' => 'in',
                'quantity' => $p[2],
                'reason' => 'Stock initial',
                'branch_id' => $branch->id,
                'created_at' => now()->subDays(60),
            ]);

            return $product;
        })->all();
    }

    private function seedConfections(Branch $branch, array $products): array
    {
        $byName = collect($products)->keyBy('name');

        $recipes = [
            ['Bouquet anniversaire', 'Roses rouges et blanches', 5000, ['Rose rouge' => 6, 'Rose blanche' => 6, 'Papier cadeau' => 1, 'Ruban satin' => 1]],
            ['Bouquet mariage', 'Lys et roses blanches', 15000, ['Rose blanche' => 12, 'Lys' => 6, 'Ruban satin' => 2]],
            ['Bouquet Saint-Valentin', '24 roses rouges + chocolats', 8000, ['Rose rouge' => 24, 'Chocolats (boîte)' => 1, 'Papier cadeau' => 1]],
            ['Coffret naissance', 'Tulipes + peluche', 6000, ['Tulipe' => 8, 'Peluche' => 1, 'Carte de vœux' => 1]],
        ];

        return collect($recipes)->map(function ($r) use ($branch, $byName) {
            $confection = Confection::create([
                'name' => $r[0],
                'description' => $r[1],
                'making_price' => $r[2],
                'stock_quantity' => rand(0, 3),
                'branch_id' => $branch->id,
            ]);

            foreach ($r[3] as $productName => $qty) {
                DB::table('confection_products')->insert([
                    'confection_id' => $confection->id,
                    'product_id' => $byName[$productName]->id,
                    'quantity' => $qty,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            return $confection;
        })->all();
    }

    private function seedClients(Branch $branch): array
    {
        $tiers = ['bronze', 'bronze', 'silver', 'silver', 'gold', 'vip'];

        return collect(self::CLIENT_NAMES)->shuffle()->take(8)->values()->map(fn ($name, $i) => Client::create([
            'name' => $name,
            'phone' => '+227 9'.rand(0, 9).' '.rand(10, 99).' '.rand(10, 99).' '.rand(10, 99),
            'address' => "Quartier ".fake()->randomElement(['Plateau', 'Koira Kano', 'Yantala', 'Lazaret', 'Centre']).", {$branch->city}",
            'tier' => $tiers[$i % count($tiers)],
            'total_spent' => 0,
            'total_visits' => 0,
            'notes' => $i === 0 ? 'Préfère les roses blanches' : null,
            'branch_id' => $branch->id,
        ]))->all();
    }

    private function seedSuppliersAndOrders(Branch $branch, User $user, array $products): void
    {
        $suppliers = collect([
            ['Fleurs du Sahel', '+227 90 11 22 33', 'contact@fleurs-sahel.test'],
            ['Import Kenya Roses', '+254 700 000 000', 'sales@kenyaroses.test'],
            ['Emballages Niger', '+227 96 44 55 66', null],
        ])->map(fn ($s) => Supplier::create([
            'name' => $s[0],
            'phone' => $s[1],
            'email' => $s[2],
            'address' => $branch->city,
            'branch_id' => $branch->id,
        ]));

        $statuses = ['received', 'received', 'pending', 'cancelled'];
        foreach ($statuses as $i => $status) {
            $orderedAt = now()->subDays(40 - $i * 10);
            $order = PurchaseOrder::create([
                'supplier_id' => $suppliers[$i % 3]->id,
                'user_id' => $user->id,
                'branch_id' => $branch->id,
                'status' => $status,
                'payment_method' => $status === 'received' ? fake()->randomElement(['cash', 'amana', 'nita', 'wave']) : null,
                'total_amount' => 0,
                'notes' => "Commande de réapprovisionnement #".($i + 1),
                'ordered_at' => $orderedAt,
                'received_at' => $status === 'received' ? $orderedAt->copy()->addDays(3) : null,
            ]);

            $total = 0;
            foreach (collect($products)->random(3) as $product) {
                $qty = rand(10, 50);
                $purchase = $product->purchase_price ?? round($product->price * 0.6);
                $order->items()->create([
                    'product_id' => $product->id,
                    'quantity_ordered' => $qty,
                    'quantity_received' => $status === 'received' ? $qty : 0,
                    'purchase_price' => $purchase,
                    'selling_price' => $product->price,
                ]);
                $total += $qty * $purchase;
            }
            $order->update(['total_amount' => $total]);
        }
    }

    private function seedSales(Branch $branch, $users, array $products, array $services, array $confections, array $clients): void
    {
        $methods = ['cash', 'cash', 'cash', 'amana', 'nita', 'wave', 'western_union', 'moneygram'];

        for ($i = 0; $i < 40; $i++) {
            // Ventes réparties sur les 30 derniers jours, dont quelques-unes aujourd'hui
            $soldAt = $i < 5
                ? now()->setTime(rand(8, 18), rand(0, 59))
                : now()->subDays(rand(1, 30))->setTime(rand(8, 20), rand(0, 59));

            $client = rand(0, 3) > 0 ? fake()->randomElement($clients) : null; // ~25% anonymes
            $seller = $users->random();

            $sale = Sale::create([
                'user_id' => $seller->id,
                'client_id' => $client?->id,
                'subtotal' => 0,
                'total_amount' => 0,
                'payment_method' => fake()->randomElement($methods),
                'branch_id' => $branch->id,
                'sold_at' => $soldAt,
                'created_at' => $soldAt,
                'updated_at' => $soldAt,
            ]);

            $subtotal = 0;

            // Articles
            foreach (collect($products)->random(rand(1, 3)) as $product) {
                $qty = rand(1, 5);
                $line = $qty * $product->price;
                DB::table('sale_items')->insert([
                    'sale_id' => $sale->id, 'product_id' => $product->id,
                    'quantity' => $qty, 'unit_price' => $product->price, 'total_price' => $line,
                    'created_at' => $soldAt, 'updated_at' => $soldAt,
                ]);
                StockMovement::create([
                    'product_id' => $product->id, 'type' => 'out', 'quantity' => $qty,
                    'reason' => "Vente #{$sale->id}", 'branch_id' => $branch->id,
                    'created_at' => $soldAt, 'updated_at' => $soldAt,
                ]);
                $product->decrement('stock_quantity', min($qty, $product->stock_quantity));
                $subtotal += $line;
            }

            // Confection (1 vente sur 3)
            if ($i % 3 === 0) {
                $confection = fake()->randomElement($confections);
                $line = (float) $confection->making_price;
                DB::table('sale_confections')->insert([
                    'sale_id' => $sale->id, 'confection_id' => $confection->id,
                    'quantity' => 1, 'unit_price' => $line, 'total_price' => $line,
                    'created_at' => $soldAt, 'updated_at' => $soldAt,
                ]);
                $subtotal += $line;
            }

            // Service (1 vente sur 4) + planification
            if ($i % 4 === 0) {
                $service = fake()->randomElement($services);
                DB::table('sale_services')->insert([
                    'sale_id' => $sale->id, 'service_id' => $service->id, 'price' => $service->price,
                    'created_at' => $soldAt, 'updated_at' => $soldAt,
                ]);
                $subtotal += $service->price;

                $date = $soldAt->copy()->addDays(rand(-2, 7));
                ServiceSchedule::create([
                    'service_id' => $service->id,
                    'sale_id' => $sale->id,
                    'client_name' => $client?->name ?? 'Client de passage',
                    'contact_number' => $client?->phone ?? '+227 90 00 00 00',
                    'address' => $client?->address ?? "Centre-ville, {$branch->city}",
                    'scheduled_date' => $date->toDateString(),
                    'scheduled_time' => sprintf('%02d:00', rand(9, 18)),
                    'status' => $date->isPast() ? fake()->randomElement(['completed', 'completed', 'cancelled']) : fake()->randomElement(['pending', 'confirmed']),
                    'notes' => null,
                ]);
            }

            // Remise sur ~1 vente sur 5
            $discountType = null;
            $discountValue = 0;
            $discountAmount = 0;
            if ($i % 5 === 0) {
                if (rand(0, 1)) {
                    $discountType = 'percentage';
                    $discountValue = 10;
                    $discountAmount = round($subtotal * 0.10);
                } else {
                    $discountType = 'fixed';
                    $discountValue = $discountAmount = min(1000, $subtotal);
                }
            }
            $total = $subtotal - $discountAmount;

            $sale->update([
                'subtotal' => $subtotal,
                'discount_type' => $discountType,
                'discount_value' => $discountValue,
                'discount_amount' => $discountAmount,
                'total_amount' => $total,
            ]);

            Invoice::create([
                'sale_id' => $sale->id,
                'invoice_number' => 'INV-'.str_pad($sale->id, 6, '0', STR_PAD_LEFT),
                'subtotal' => $subtotal,
                'discount_amount' => $discountAmount,
                'total_amount' => $total,
                'branch_id' => $branch->id,
                'client_id' => $client?->id,
                'client_name' => $client?->name,
                'client_phone' => $client?->phone,
                'issued_at' => $soldAt,
                'status' => 'active',
                'created_at' => $soldAt,
                'updated_at' => $soldAt,
            ]);

            if ($client) {
                $client->increment('total_visits');
                $client->increment('total_spent', $total);
            }
        }

        // Une perte de stock pour tester les mouvements "loss"
        StockMovement::create([
            'product_id' => $products[0]->id, 'type' => 'loss', 'quantity' => 10,
            'reason' => 'Fleurs fanées', 'branch_id' => $branch->id,
        ]);
        $products[0]->decrement('stock_quantity', min(10, $products[0]->fresh()->stock_quantity));
    }

    /** Une facture annulée avec sa facture d'avoir, pour tester la traçabilité. */
    private function seedCancellation(Branch $branch, User $manager): void
    {
        $invoice = Invoice::where('branch_id', $branch->id)->orderBy('id')->skip(7)->first();
        if ($invoice) {
            app(\App\Services\InvoiceCancellation::class)
                ->cancel($invoice, $manager, 'Client a annulé la commande (donnée de test)', true);
        }
    }

    private function seedExpenses(Branch $branch, $users): void
    {
        $items = [
            ['Livraison commande fournisseur', 'livraison', 15000],
            ['Achat seaux et ciseaux', 'materiel', 22000],
            ['Salaire vendeur', 'salaire', 60000],
            ['Électricité', 'autre', 35000],
            ['Commande fleurs urgente', 'commande', 45000],
            ['Carburant livraison', 'livraison', 10000],
            ['Loyer boutique', 'autre', 100000],
        ];

        foreach ($items as $i => [$title, $type, $amount]) {
            Expense::create([
                'title' => $title,
                'amount' => $amount,
                'type' => $type,
                'expense_date' => now()->subDays(rand(0, 30))->toDateString(),
                'payment_method' => fake()->randomElement(['cash', 'cash', 'amana', 'nita']),
                'status' => $i % 3 === 2 ? 'non payé' : 'payé',
                'branch_id' => $branch->id,
                'user_id' => $users->random()->id,
            ]);
        }
    }

    private function seedCash(Branch $branch, User $user): void
    {
        foreach ([7, 3, 1, 0] as $daysAgo) {
            CashRegister::firstOrCreate(
                ['branch_id' => $branch->id, 'register_date' => now()->subDays($daysAgo)->toDateString()],
                ['opening_balance' => rand(5, 30) * 10000]
            );
        }

        $transfers = [['cash', 'amana', 50000], ['nita', 'cash', 20000], ['cash', 'nita', 15000]];
        foreach ($transfers as $i => [$from, $to, $amount]) {
            $at = now()->subDays($i * 4);
            CashTransfer::create([
                'from_method' => $from,
                'to_method' => $to,
                'amount' => $amount,
                'note' => 'Transfert de test',
                'user_id' => $user->id,
                'branch_id' => $branch->id,
                'created_at' => $at,
                'updated_at' => $at,
            ]);
        }
    }

    private function seedPaies(array $users): void
    {
        foreach ($users as $user) {
            if ($user->role === 'admin') {
                continue;
            }
            $brut = $user->role === 'manager' ? 150000 : 80000;

            foreach ([2, 1] as $monthsAgo) {
                $start = Carbon::now()->subMonthsNoOverflow($monthsAgo)->startOfMonth();
                $primes = rand(0, 2) * 5000;
                $retenues = rand(0, 1) * 5000;

                Paie::create([
                    'user_id' => $user->id,
                    'periode_start' => $start->toDateString(),
                    'periode_end' => $start->copy()->endOfMonth()->toDateString(),
                    'salaire_brut' => $brut,
                    'total_primes' => $primes,
                    'total_retenues' => $retenues,
                    'salaire_net' => $brut + $primes - $retenues,
                ]);
            }
        }
    }

    private function seedActivityLogs(array $users): void
    {
        foreach ($users as $user) {
            ActivityLog::create([
                'user_id' => $user->id,
                'action' => 'login_success',
                'description' => "Connexion réussie : {$user->email}",
                'created_at' => now()->subHours(rand(1, 72)),
            ]);
        }
    }
}
