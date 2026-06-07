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
        Schema::create('games', function (Blueprint $table) {
            $table->id();
            $table->timestamp('game_timestamp')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->unsignedBigInteger('team1_id');
            $table->foreign('team1_id')->references('id')->on('teams');
            $table->unsignedBigInteger('team2_id');
            $table->foreign('team2_id')->references('id')->on('teams');
            $table->unsignedTinyInteger('team1_score')->nullable();
            $table->unsignedTinyInteger('team2_score')->nullable();
            $table->unsignedTinyInteger('base_points')->default(1);
            $table->boolean('is_done')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('games');
    }
};
