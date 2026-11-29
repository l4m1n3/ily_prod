<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Factures d'avoir : trace de chaque annulation (qui, quand, pourquoi, combien)
        Schema::create('credit_notes', function (Blueprint $table) {
            $table->id();
            $table->string('number')->unique();                 // AV-000001
            $table->foreignId('invoice_id')->constrained()->cascadeOnDelete();
            $table->foreignId('sale_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('branch_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('client_id')->nullable()->constrained()->nullOnDelete();
            $table->decimal('amount', 12, 2);
            $table->string('payment_method', 30)->nullable();   // moyen de paiement remboursé
            $table->text('reason');
            $table->boolean('restocked')->default(false);
            $table->timestamps();
        });

        // Stock de confections fabriquées à l'avance
        Schema::table('confections', function (Blueprint $table) {
            $table->integer('stock_quantity')->default(0)->after('making_price');
        });

        Schema::create('confection_productions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('confection_id')->constrained()->cascadeOnDelete();
            $table->foreignId('branch_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->integer('quantity');            // > 0 fabrication, < 0 retrait (vente, perte)
            $table->string('reason')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('confection_productions');
        Schema::table('confections', fn (Blueprint $t) => $t->dropColumn('stock_quantity'));
        Schema::dropIfExists('credit_notes');
    }
};
