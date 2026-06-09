<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->string('n_enreg', 50)->unique();
            $table->string('num_facture', 100)->nullable();
            $table->foreignId('supplier_id')->constrained()->cascadeOnDelete();
            $table->string('structure_receptrice', 255);
            $table->enum('etat', ['En Cours', 'Validée', 'Payée', 'Rejetée'])->default('En Cours');
            $table->boolean('conformite_interne')->default(false);
            $table->decimal('montant_ht', 15, 2);
            $table->decimal('tva_percentage', 5, 2)->default(0);
            $table->decimal('tva_value', 15, 2)->default(0);
            $table->decimal('taxe', 15, 2)->default(0);
            $table->decimal('penalite_ttc', 15, 2)->default(0);
            $table->decimal('montant_ttc', 15, 2)->default(0);
            $table->date('date_facture')->nullable();
            $table->date('date_reception')->nullable();
            $table->date('date_trans_stru')->nullable();
            $table->date('date_recep_dfccg')->nullable();
            $table->date('date_comptabilisation')->nullable();
            $table->date('date_trans_finance')->nullable();
            $table->string('n_ov', 100)->nullable();
            $table->date('date_ov')->nullable();
            $table->date('date_depot_ov_banque')->nullable();
            $table->string('file_path', 255)->nullable();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();

            $table->index('etat');
            $table->index('date_facture');
            $table->index('date_reception');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
