<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('coverage_locations', function (Blueprint $table): void {
            $table->string('street_address')->nullable()->after('label_position');
            $table->string('postal_code', 10)->nullable()->after('street_address');
            $table->string('region', 100)->nullable()->after('postal_code');
            $table->decimal('latitude', 9, 6)->nullable()->after('region');
            $table->decimal('longitude', 9, 6)->nullable()->after('latitude');
            $table->string('maps_url', 500)->nullable()->after('longitude');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('coverage_locations', function (Blueprint $table): void {
            $table->dropColumn(['street_address', 'postal_code', 'region', 'latitude', 'longitude', 'maps_url']);
        });
    }
};
