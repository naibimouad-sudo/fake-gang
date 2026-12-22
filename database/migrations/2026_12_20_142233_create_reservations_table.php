<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users');
            $table->foreignId('vehicule_id')->constrained('vehicules');
            $table->date('date_debut');
            $table->date('date_fin');
            $table->string('lieu_depart');
            $table->string('lieu_retour');
            $table->decimal('prix_total', 10, 2);
            $table->string('statut')->default('en_attente'); // en_attente, confirmee, annulee
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};