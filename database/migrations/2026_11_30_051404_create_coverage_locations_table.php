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
        Schema::create('coverage_locations', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('zone', 50);
            $table->boolean('is_hub')->default(false);
            $table->decimal('pin_x', 7, 2);
            $table->decimal('pin_y', 7, 2);
            $table->string('label_position', 10)->default('above');
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['is_active', 'sort_order']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('coverage_locations');
    }
};
