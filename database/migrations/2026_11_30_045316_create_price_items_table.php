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
        Schema::create('price_items', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('service_id')->constrained()->cascadeOnDelete();
            $table->string('label');
            $table->string('area')->nullable();
            $table->string('capacity')->nullable();
            $table->string('group', 50)->nullable();
            $table->unsignedBigInteger('price')->nullable();
            $table->unsignedBigInteger('package_price')->nullable();
            $table->string('unit', 50)->nullable();
            $table->string('price_note')->nullable();
            $table->boolean('is_popular')->default(false);
            $table->boolean('is_negotiable')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('price_items');
    }
};
