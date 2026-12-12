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
        Schema::create('plan_allocations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('investment_plan_id')->constrained('investment_plans')->cascadeOnDelete();
            $table->foreignId('category_id')->constrained('investment_categories')->cascadeOnDelete();
            $table->decimal('percentage', 5, 2);
            $table->decimal('allocated_amount_eur', 15, 2);
            $table->timestamps();

            $table->unique(['investment_plan_id', 'category_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plan_allocations');
    }
};
