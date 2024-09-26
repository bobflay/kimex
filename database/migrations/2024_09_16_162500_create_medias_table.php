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
        Schema::create('media', function (Blueprint $table) {
            $table->id();
            // Polymorphic relationship fields
            $table->unsignedBigInteger('mediable_id'); 
            $table->string('mediable_type'); 
            
            $table->string('type'); // To store media type: 'photo', 'video', 'audio', 'pdf'
            $table->string('url'); // URL or path to the media file
            $table->json('metadata')->nullable(); // Optional: store additional data like duration, resolution, etc.
            $table->timestamps();

            // Indexes for the polymorphic fields
            $table->index(['mediable_id', 'mediable_type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('media');
    }
};
