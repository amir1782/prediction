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
        Schema::create('user_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
//            $table->unsignedBigInteger('user_id')->unique();
//            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->string('en_name')->nullable();
            $table->string('fa_name')->nullable();
            $table->integer('points')->default(0);
            $table->integer('rank')->default(1);
            $table->integer('prev_rank')->default(1);
            $table->string('image_filename')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_profiles');
    }
};
