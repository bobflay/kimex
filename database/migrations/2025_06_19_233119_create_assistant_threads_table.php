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
        Schema::create('assistant_threads', function (Blueprint $table) {
            $table->id();
            $table->string('wa_id')->index(); // WhatsApp user ID
            $table->unsignedBigInteger('bot_id')->index(); // Bot ID
            $table->string('thread_id'); // OpenAI Thread ID
            $table->timestamp('last_activity')->useCurrent();
            $table->timestamps();
            
            $table->unique(['wa_id', 'bot_id']); // One thread per user per bot
            $table->foreign('bot_id')->references('id')->on('bots')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assistant_threads');
    }
};
