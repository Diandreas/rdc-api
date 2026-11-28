<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('app_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->longText('value')->nullable();
            $table->timestamps();
        });

        // Valeurs par défaut du ticker
        DB::table('app_settings')->insert([
            'key'        => 'ticker',
            'value'      => json_encode([
                'enabled'          => true,
                'text'             => "Bienvenue sur l'application officielle du Président Faustin Archange Touadéra  •  République Centrafricaine",
                'speed'            => 60,
                'background_color' => '#003f7f',
                'text_color'       => '#ffffff',
            ]),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('app_settings');
    }
};
