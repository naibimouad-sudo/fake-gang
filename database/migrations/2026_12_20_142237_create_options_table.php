<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('options', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->decimal('prix_jour', 8, 2);
            $table->timestamps();
        });

        // table pivot: reservation <-> option (many to many)
        Schema::create('option_reservation', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reservation_id')->constrained('reservations')->cascadeOnDelete();
            $table->foreignId('option_id')->constrained('options')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('option_reservation');
        Schema::dropIfExists('options');
    }
};