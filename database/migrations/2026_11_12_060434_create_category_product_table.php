<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('category_product', function (Blueprint $table) {
            $table->id('id_category');          // primary key auto increment bernama id_category
            $table->string('category_name');    // VARCHAR(255)
            $table->text('description')->nullable(); // TEXT
            $table->timestamps();               // created_at & updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('category_product');
    }
};