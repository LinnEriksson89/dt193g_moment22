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
        //Schema for movies table
        Schema::create('movies', function (Blueprint $table) {
            $table->id();
            $table->string('name', 128);
            $table->year('year', 4)->nullable(); //Instructions say to use int but that's giving db-errors so using year instead.
            $table->boolean('watched');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('movies');
    }
};
