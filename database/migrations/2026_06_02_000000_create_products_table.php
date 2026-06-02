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
        Schema::create('products', function (Blueprint $bluePrint) {
            $bluePrint->id();
            $bluePrint->string('name');
            $bluePrint->text('description')->nullable();
            $bluePrint->decimal('price', 8, 2);
            $bluePrint->integer('stock')->default(0);
            $bluePrint->timestamps();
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
