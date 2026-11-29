<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * - Les colonnes de moyen de paiement passent d'ENUM (liste figée, différente
 *   selon les tables) à VARCHAR : la liste autorisée est désormais contrôlée
 *   par App\Support\PaymentMethod. Corrige les ventes Wave / Western Union /
 *   MoneyGram refusées par la base.
 * - 'western' (ancienne valeur des dépenses) devient 'western_union'.
 * - Réapprovisionnement : moyen de paiement utilisé pour décaisser.
 * - Produits : prix d'achat.
 */
return new class extends Migration
{
    private array $columns = [
        'sales'          => ['payment_method'],
        'expenses'       => ['payment_method'],
        'cash_transfers' => ['from_method', 'to_method'],
    ];

    public function up(): void
    {
        // Avant le changement de type : l'ancienne valeur 'western' devient 'western_union'
        DB::table('expenses')->where('payment_method', 'western')->update(['payment_method' => 'western_union']);

        foreach ($this->columns as $table => $cols) {
            foreach ($cols as $col) {
                if (DB::getDriverName() === 'pgsql') {
                    // Laravel crée les ENUM Postgres sous forme de CHECK "<table>_<col>_check"
                    DB::statement("ALTER TABLE {$table} DROP CONSTRAINT IF EXISTS {$table}_{$col}_check");
                }
                Schema::table($table, function (Blueprint $t) use ($col, $table) {
                    $column = $t->string($col, 30);
                    if ($table === 'expenses') {
                        // nullable : des dépenses existantes n'ont pas de moyen de paiement
                        // (NULL) ; les rendre obligatoires ferait échouer MySQL (1265).
                        $column->nullable()->default('cash');
                    }
                    $column->change();
                });
            }
        }

        // hasColumn : la migration peut être relancée après un échec partiel
        // (MySQL ne sait pas annuler un ALTER TABLE déjà exécuté).
        if (! Schema::hasColumn('purchase_orders', 'payment_method')) {
            Schema::table('purchase_orders', function (Blueprint $t) {
                $t->string('payment_method', 30)->nullable()->after('status');
            });
        }

        if (! Schema::hasColumn('products', 'purchase_price')) {
            Schema::table('products', function (Blueprint $t) {
                $t->decimal('purchase_price', 10, 2)->nullable()->after('price');
            });
        }
    }

    public function down(): void
    {
        Schema::table('products', fn (Blueprint $t) => $t->dropColumn('purchase_price'));
        Schema::table('purchase_orders', fn (Blueprint $t) => $t->dropColumn('payment_method'));
        // Les colonnes restent en VARCHAR : revenir à des ENUM perdrait les valeurs
        // wave / western_union / moneygram déjà enregistrées.
    }
};
