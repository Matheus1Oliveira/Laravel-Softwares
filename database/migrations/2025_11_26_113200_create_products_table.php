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
            $table->text('nome');
            $table->text('SO');
            $table->text('fabricante');
            $table->timestamps();
            $table->string('image')->nullable();
            $table->decimal('price', 8, 2);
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
