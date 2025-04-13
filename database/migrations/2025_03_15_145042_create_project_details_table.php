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
        Schema::create('project_details', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('project_id');
            $table->foreign('project_id')->references('id')->on('projects')->onDelete('cascade');
            $table->integer('parking'); 
            $table->integer('warehouse'); 
            $table->integer('elevator'); 
            $table->string('floor_material'); 
            $table->integer('area'); 
            $table->integer('room'); 
            $table->integer('bathroom'); 
            $table->integer('price');
            $table->string('window_material'); 
            $table->integer('cooling_sys'); 
            $table->integer('heating_sys');
            $table->string('location'); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('project_details');
    }
};
