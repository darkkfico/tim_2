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
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('investment_categories')->restrictOnDelete();
            $table->string('title_en');
            $table->string('title_mk');
            $table->text('description_en');
            $table->text('description_mk');
            $table->string('location');
            $table->string('image_url')->nullable();
            $table->enum('status', ['active', 'completed'])->default('active');
            $table->decimal('invested_amount_eur', 15, 2);
            $table->decimal('target_value_eur', 15, 2);
            $table->decimal('target_return_pct', 5, 2);
            $table->unsignedTinyInteger('progress_pct')->default(0);
            $table->enum('data_type', ['actual', 'historical', 'target', 'simulated'])->default('simulated');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
