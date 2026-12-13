<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('player_scores', function (Blueprint $table) {
            $table->id();
            $table->string('player_name')->index();
            $table->unsignedTinyInteger('chapter_id')->default(1);
            $table->integer('score')->default(0);
            $table->unsignedTinyInteger('stars')->default(0);
            $table->integer('muscles_learned')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('player_scores');
    }
};