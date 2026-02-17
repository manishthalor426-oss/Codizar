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
        Schema::create('quotations', function (Blueprint $table) {
            $table->id();
            $table->string('reference');
            $table->foreignId('customer_id')->constrained('customers')->cascadeOnDelete();
            $table->foreignId('business_id')->constrained('businesses')->cascadeOnDelete();
            $table->date('date');
            $table->text('note')->nullable();
            $table->decimal('subtotal',15,2)->default(0);
            $table->decimal('tax',15,2)->default(0);
            $table->decimal('discount',15,2)->default(0);
            $table->decimal('shipping',15,2)->default(0);
            $table->decimal('grand_total',15,2)->default(0);
            $table->string('status')->nullable();
            $table->timestamps();
            $table->unique(['business_id', 'reference']);
        });

        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quotations');
    }
};
