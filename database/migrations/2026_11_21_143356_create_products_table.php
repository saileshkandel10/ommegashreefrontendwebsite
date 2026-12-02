<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('form')->nullable(); // Tablet, Capsule, Syrup, etc.
            $table->string('strength')->nullable(); // 10mg, 500mg, etc.
            $table->text('description')->nullable();
            $table->text('composition')->nullable();
            $table->text('indication')->nullable();
            $table->text('dosage')->nullable();
            $table->string('image')->nullable();
            $table->string('brochure')->nullable(); // PDF path
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->json('meta')->nullable(); // SEO meta fields
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};