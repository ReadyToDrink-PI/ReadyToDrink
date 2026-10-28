<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tags', function (Blueprint $table) {
            $table->id();
            $table->string('nome', 30)->unique();
            $table->timestamps();
        });

        // Tabela que liga produtos e tags (um produto tem várias tags; uma tag está em vários produtos)
        Schema::create('produto_tag', function (Blueprint $table) {
            $table->foreignId('produto_id')->constrained('produtos')->cascadeOnDelete();
            $table->foreignId('tag_id')->constrained('tags')->cascadeOnDelete();
            $table->primary(['produto_id', 'tag_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produto_tag');
        Schema::dropIfExists('tags');
    }
};