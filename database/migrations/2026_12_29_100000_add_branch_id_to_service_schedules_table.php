<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Rattache chaque prestation planifiée à une boutique.
 * Les prestations existantes prennent la boutique de leur vente ; celles sans
 * vente restent sans boutique (NULL) et donc visibles par toutes, comme avant.
 */
return new class extends Migration
{
    public function up(): void
    {
        // hasColumn : la migration peut être relancée après un échec partiel (MySQL)
        if (! Schema::hasColumn('service_schedules', 'branch_id')) {
            Schema::table('service_schedules', function (Blueprint $table) {
                $table->foreignId('branch_id')->nullable()->after('sale_id')->constrained()->nullOnDelete();
            });
        }

        DB::table('service_schedules')->whereNull('branch_id')->whereNotNull('sale_id')->update([
            'branch_id' => DB::raw('(select sales.branch_id from sales where sales.id = service_schedules.sale_id)'),
        ]);
    }

    public function down(): void
    {
        Schema::table('service_schedules', function (Blueprint $table) {
            $table->dropConstrainedForeignId('branch_id');
        });
    }
};
