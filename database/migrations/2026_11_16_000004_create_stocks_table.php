<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pharmacy_id')->constrained()->cascadeOnDelete();
            $table->foreignId('medicine_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('quantity')->default(0);
            $table->unsignedInteger('price'); // en FCFA
            $table->timestamps();

            // Un médicament n'a qu'une seule ligne de stock par pharmacie
            $table->unique(['pharmacy_id', 'medicine_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stocks');
    }
};
