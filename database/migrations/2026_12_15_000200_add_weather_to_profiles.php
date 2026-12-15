<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            // cidade cujo clima aparece na cena (padrão: a do estúdio)
            $table->string('weather_city')->nullable()->default('São Paulo');
            $table->decimal('weather_lat', 8, 4)->nullable()->default(-23.5505);
            $table->decimal('weather_lon', 8, 4)->nullable()->default(-46.6333);
        });
    }

    public function down(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            $table->dropColumn(['weather_city', 'weather_lat', 'weather_lon']);
        });
    }
};
