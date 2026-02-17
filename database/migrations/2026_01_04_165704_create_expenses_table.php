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
        Schema::create('expenses', function (Blueprint $table) {
             $table->id();
            $table->string('Refrence');
            $table->date('Date');
            $table->foreignId('categorie_id')->constrained('expense_categories')->cascadeOnDelete();
            $table->string('Amount')->nullable();
            $table->string('Details')->nullable();
            $table->timestamps();
            $table->foreignId('business_id')->constrained('businesses')->cascadeOnDelete();
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};
