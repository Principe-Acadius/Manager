<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('ventes', function (Blueprint $table) {
            $table->foreignId('product_id')->after('id')->constrained()->cascadeOnDelete();
            $table->integer('quantite_vendue')->after('product_id');
            $table->decimal('prix_unitaire', 10, 2)->after('quantite_vendue');
            $table->decimal('montant_total', 12, 2)->after('prix_unitaire');
            $table->date('date_vente')->after('montant_total');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ventes', function (Blueprint $table) {
            $table->dropForeign(['product_id']);
            $table->dropColumn([
                'product_id',
                'quantite_vendue',
                'prix_unitaire',
                'montant_total',
                'date_vente',
            ]);
        });
    }
};
