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
        Schema::create('painter_products', function (Blueprint $table) {
            $table->id();            
            $table->ulid('public_id')->unique()->comment('外部公開用ID');
            $table->foreignId('product_model_id')
                ->nullable()
                ->constrained('product_models')
                ->nullOnDelete();

            $table->string('product_code')->unique();
            $table->string('name');
            $table->string('color')->nullable();

            $table->string('front_image_path')->nullable();
            $table->string('back_image_path')->nullable();
            $table->string('print_area_mode', 20)->default('restricted');
            $table->json('print_areas')->nullable();

            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('painter_products');
    }
};
