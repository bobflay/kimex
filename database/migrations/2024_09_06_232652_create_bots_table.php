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
        Schema::create('bots', function (Blueprint $table) {
            $table->id(); // Primary key
            $table->string('name'); // Bot name
            $table->string('phone_number')->unique(); // Phone number associated with the bot
            $table->string('phone_number_id')->unique(); // WhatsApp phone number ID
            $table->string('access_token'); // Access token for the bot
            $table->boolean('status')->default(0); // Status of the bot
            $table->timestamps(); // Laravel's created_at and updated_at columns
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bots');
    }
};
