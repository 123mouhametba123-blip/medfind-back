<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_histories', function (Blueprint $table) {
            $table->id();

            // La ligne de stock peut être supprimée : on garde quand même l'historique
            $table->foreignId('stock_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('pharmacy_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();

            // On garde le nom pour pouvoir afficher l'historique même après suppression
            $table->string('medicine_name')->nullable();

            $table->unsignedInteger('old_quantity')->nullable();
            $table->unsignedInteger('new_quantity')->nullable();
            $table->unsignedInteger('old_price')->nullable();
            $table->unsignedInteger('new_price')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_histories');
    }
};
