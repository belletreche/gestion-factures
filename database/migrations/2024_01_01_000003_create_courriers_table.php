<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courriers', function (Blueprint $table) {
            $table->id();
            $table->enum('nature', ['Arrivée', 'Départ']);
            $table->string('n_enreg', 50)->unique();
            $table->string('reference_note', 100)->nullable();
            $table->string('objet', 255);
            $table->string('structure_emettrice', 255);
            $table->date('date_arrivee')->nullable();
            $table->date('date_note')->nullable();
            $table->text('observation')->nullable();
            $table->string('file_path', 255)->nullable();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('courriers');
    }
};
