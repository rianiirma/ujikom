<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ratings', function (Blueprint $table) {
            $table->id();

            $table->foreignId('id_user')
                ->constrained('users')
                ->onDelete('cascade');

            $table->foreignId('id_resep')
                ->constrained('reseps')
                ->onDelete('cascade');

            $table->tinyInteger('rating'); // Rating  1–5
            $table->timestamps();

            $table->unique(['id_user', 'id_resep']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ratings');
    }
};
