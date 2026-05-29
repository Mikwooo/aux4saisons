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
    Schema::create('reservations', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
        $table->foreignId('daily_basket_id')->constrained()->cascadeOnDelete();
        $table->string('nom');
        $table->string('prenom');
        $table->string('telephone');
        $table->string('email');
        $table->unsignedInteger('quantity')->default(1);
        $table->date('pickup_date');
        $table->string('pickup_slot');
        $table->enum('status', ['en_attente', 'confirmee', 'annulee', 'recuperee', 'absente'])
              ->default('en_attente');
        $table->text('message')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
