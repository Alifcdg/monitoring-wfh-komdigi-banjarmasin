<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pelaksanaan_wfhs', function (Blueprint $table) {
            $table->decimal('estimasi_air_liter', 10, 2)
                ->nullable()
                ->after('faktor_emisi_kg_per_liter');

            $table->decimal('estimasi_listrik_kwh', 10, 2)
                ->nullable()
                ->after('estimasi_air_liter');

            $table->decimal('tarif_air_per_m3', 12, 2)
                ->nullable()
                ->after('estimasi_listrik_kwh');

            $table->decimal('tarif_listrik_per_kwh', 12, 2)
                ->nullable()
                ->after('tarif_air_per_m3');

            $table->decimal('harga_bbm_per_liter', 12, 2)
                ->nullable()
                ->after('tarif_listrik_per_kwh');
        });
    }

    public function down(): void
    {
        Schema::table('pelaksanaan_wfhs', function (Blueprint $table) {
            $table->dropColumn([
                'estimasi_air_liter',
                'estimasi_listrik_kwh',
                'tarif_air_per_m3',
                'tarif_listrik_per_kwh',
                'harga_bbm_per_liter',
            ]);
        });
    }
};
