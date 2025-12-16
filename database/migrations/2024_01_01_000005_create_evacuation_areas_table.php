<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('evacuation_areas', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('address');
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->integer('capacity')->default(0);
            $table->integer('current_occupancy')->default(0);
            $table->enum('status', ['available', 'full', 'closed', 'maintenance'])->default('available');
            $table->text('facilities')->nullable(); 
            $table->string('contact_person')->nullable();
            $table->string('contact_number')->nullable();
            $table->decimal('risk_score', 5, 2)->default(0);
            $table->decimal('distance_score', 5, 2)->default(0);
            $table->decimal('capacity_score', 5, 2)->default(0);
            $table->decimal('final_score', 5, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evacuation_areas');
    }
};
