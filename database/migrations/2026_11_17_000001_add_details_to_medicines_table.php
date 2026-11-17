<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('medicines', function (Blueprint $table) {
            // DCI : permet de trouver "Doliprane" en cherchant "paracétamol"
            $table->string('generic_name')->nullable()->after('name');
            $table->string('dosage')->nullable()->after('generic_name');
            // comprimé, sirop, gélule, injection…
            $table->string('form')->nullable()->after('dosage');
        });
    }

    public function down(): void
    {
        Schema::table('medicines', function (Blueprint $table) {
            $table->dropColumn(['generic_name', 'dosage', 'form']);
        });
    }
};
