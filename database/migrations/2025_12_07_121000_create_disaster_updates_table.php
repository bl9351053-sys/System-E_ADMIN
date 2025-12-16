<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('disaster_updates', function (Blueprint $table) {
            $table->id();
            $table->string('disaster_type');
            $table->string('title');
            $table->text('description');
            $table->string('severity')->nullable();
            $table->string('source')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->timestamp('issued_at')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('disaster_updates');
    }
};
