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
        Schema::create('services', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('service_category_id')->constrained()->cascadeOnDelete();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('short_name')->nullable();
            $table->string('kicker')->nullable();
            $table->string('badge')->nullable();
            $table->string('image')->nullable();
            $table->string('image_alt')->nullable();
            $table->json('gallery')->nullable();
            $table->unsignedBigInteger('starting_price')->nullable();
            $table->string('unit', 50)->nullable();
            $table->string('show_price')->nullable();
            $table->string('summary')->nullable();
            $table->text('teaser')->nullable();
            $table->longText('description')->nullable();
            $table->json('tags')->nullable();
            $table->json('stats')->nullable();
            $table->json('specifications')->nullable();
            $table->json('price_columns')->nullable();
            $table->json('price_filters')->nullable();
            $table->json('addons')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->string('meta_title')->nullable();
            $table->string('meta_description')->nullable();
            $table->timestamps();

            $table->index(['is_active', 'sort_order']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
