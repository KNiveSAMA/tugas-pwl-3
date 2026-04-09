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
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('Author');
            $table->unsignedBigInteger('category_Id');
            $table->year('year');
            $table->string('Publisher');
            $table->string('kota');
            $table->string('cover');
            $table->unsignedBigInteger('Bookshelf_id');
            $table->timestamps();

            $table->foreign('Bookshelf_id')
                  ->references('id')
                  ->on('bookshelfs')
                  ->onUpdate('cascade')
                  ->onDelete('cascade');

            $table->foreign('category_Id')
                  ->references('id')
                  ->on('categorys')
                  ->onUpdate('cascade')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
