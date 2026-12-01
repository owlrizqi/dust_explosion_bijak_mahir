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
        Schema::create('materials', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->tinyInteger('ignition');
            $table->tinyInteger('oxygen');
            $table->tinyInteger('combustible');
            $table->tinyInteger('confinement');
            $table->tinyInteger('dispersion');
            $table->string('ignition_descr')->nullable();
            $table->string('oxygen_descr')->nullable();
            $table->string('combustible_descr')->nullable();
            $table->string('confinement_descr')->nullable();
            $table->string('dispersion_descr')->nullable();
            $table->unsignedBigInteger('projects_id');
            $table->foreign('projects_id')->references('id')->on('projects')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('materials');
    }
};
