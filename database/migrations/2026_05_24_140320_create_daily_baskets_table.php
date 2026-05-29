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
    Schema::create('daily_baskets', function (Blueprint $table) {
        $table->id();
        $table->date('date');
        $table->string('title')->default('Le panier de saison');
        $table->text('description')->nullable();
        $table->string('image')->nullable();
        $table->text('composition')->nullable();
        $table->decimal('price', 8, 2)->default(25.00);
        $table->unsignedInteger('stock')->default(0);
        $table->time('reservation_deadline')->nullable();
        $table->boolean('is_active')->default(true);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('daily_baskets');
    }
};
