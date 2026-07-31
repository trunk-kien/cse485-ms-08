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
        $table->foreignId('category_id')->constrained()->cascadeOnDelete(); // FK cascadeOnDelete
        $table->string('sku', 30)->unique(); // string 30 unique
        $table->string('name');
        $table->unsignedInteger('price'); // unsignedInt
        $table->unsignedInteger('qty')->default(0); // unsignedInt default 0
        $table->text('description')->nullable(); // nullable
        $table->timestamps(); // timestamps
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
