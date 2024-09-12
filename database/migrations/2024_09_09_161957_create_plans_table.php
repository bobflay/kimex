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
        Schema::create('plans', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description');
            $table->string('monthly_price');
            $table->string('yearly_price');
            $table->string('3d_items_limit');
            $table->string('api_limit');
            $table->string('storage_limit');
            $table->string('extra_api_price');
            $table->string('extra_3d_item_price');
            $table->string('extra_storage_price');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plans');
    }
};
