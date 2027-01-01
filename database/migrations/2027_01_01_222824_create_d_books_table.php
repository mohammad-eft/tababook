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
        Schema::create('d_books', function (Blueprint $table) {
            $table->id();

            $table->string('title');
            $table->string('description')->nullable();
            $table->string('summary')->nullable();
            $table->string('primary_price');
            $table->tinyInteger('count')->nullable();
            $table->tinyInteger('publication_id')->nullable();
            $table->string('barcode')->nullable();
            $table->tinyInteger('writer_id')->nullable();
            $table->tinyInteger('translator_id')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('d_books');
    }
};
