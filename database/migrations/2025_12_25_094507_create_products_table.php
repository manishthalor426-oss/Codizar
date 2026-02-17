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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('product_name');
            $table->string('code')->nullable();
            $table->foreignId('categories_id')->constrained('categories')->cascadeOnDelete(); // Assumin'
            $table->decimal('cost', 10, 2);
            $table->decimal('price', 10, 2);
            $table->unsignedInteger('quantity');
            $table->unsignedInteger('alert_quantity');
            $table->decimal('tax', 5, 2)->nullable();
            $table->enum('tax_type', ['Exclusive', 'Inclusive'])->nullable();
            $table->text('note')->nullable();
            $table->string('product_img');
            $table->foreignId('business_id')->constrained('businesses')->cascadeOnDelete();
            $table->unique(['business_id', 'code']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
