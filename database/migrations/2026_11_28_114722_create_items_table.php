<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->string('category');
            $table->string('type'); // lost atau found
            $table->string('location');
            $table->date('incident_date');
            $table->string('status')->default('pending');
            $table->string('image')->nullable();
            $table->string('storage_status')->nullable();
            $table->string('storage_location')->nullable();
            $table->string('holder_name')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};