<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('categorie_id')->constrained('categories');
            $table->string('marque');
            $table->string('modele');
            $table->string('matricule')->unique();
            $table->string('carburant');   // essence, diesel...
            $table->string('boite');       // manuelle, automatique
            $table->decimal('prix_jour', 8, 2);
            $table->integer('kilometrage')->default(0);
            $table->string('statut')->default('disponible'); // disponible, maintenance
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicules');
    }
};