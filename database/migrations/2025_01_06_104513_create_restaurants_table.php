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
        Schema::create('restaurants', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('logo')->nullable(); // Optional logo
            $table->text('menu'); // JSON or text for menu details
            $table->string('location')->nullable(); // Additional details
            $table->string('country')->nullable();
            $table->string('village')->nullable();
            $table->string('address')->nullable();
            $table->decimal('latitude')->nullable();
            $table->decimal('longitude')->nullable();
            $table->json('opening_hours')->nullable(); // JSON for opening hours
            $table->string('phone_numbers')->nullable(); // JSON or comma-separated phone numbers
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('restaurants');
    }
};
