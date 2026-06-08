<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('places', function (Blueprint $table) {
            $table->decimal('lat', 10, 7)->nullable()->after('map_link')->comment('Latitude for map marker');
            $table->decimal('lng', 10, 7)->nullable()->after('lat')->comment('Longitude for map marker');
        });

        // Seed coordinates for the 11 existing places (keyed by slug)
        $coords = [
            'alagalla-mountain-range'            => [7.2533, 80.4464],
            'meeyan-ella-waterfall'              => [7.2880, 80.4510],
            'royal-botanical-gardens-peradeniya' => [7.2711, 80.5956],
            'pinnawala-elephant-orphanage'       => [7.3006, 80.3883],
            'nelligala-int-buddhist-centre'      => [7.3023, 80.5601],
            'national-railway-museum'            => [7.2576, 80.5209],
            'dawson-tower'                       => [7.2566, 80.5170],
            'geragama-tea-factory'               => [7.2600, 80.5650],
            'balana-fort'                        => [7.2704, 80.4759],
            'ranawana-purana-rajamaha-viharaya'  => [7.2715, 80.5642],
            'pinnawala-zoological-gardens'       => [7.2988, 80.3861],
        ];

        foreach ($coords as $slug => [$lat, $lng]) {
            DB::table('places')
                ->where('slug', $slug)
                ->update(['lat' => $lat, 'lng' => $lng]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('places', function (Blueprint $table) {
            $table->dropColumn(['lat', 'lng']);
        });
    }
};
