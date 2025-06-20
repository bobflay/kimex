<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRefugeesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('refugees', function (Blueprint $table) {
            $table->id(); // Auto-incrementing ID
            $table->string('full_name'); // Refugee's full name
            $table->date('date_of_birth'); // Date of birth
            $table->enum('gender', ['male', 'female'])->nullable(); // Gender
            $table->string('nationality')->nullable(); // Nationality
            $table->string('location')->nullable(); // Current location (shelter, camp, etc.)
            $table->string('contact_number')->nullable(); // Contact number
            $table->string('emergency_contact')->nullable(); // Emergency contact number
            $table->text('health_info')->nullable(); // Any health conditions or allergies
            $table->integer('dependents_count')->default(0); // Number of dependents
            $table->text('dependents_details')->nullable(); // Names or details of dependents
            $table->string('aid_required')->nullable(); // Types of aid needed (e.g., medical, food, etc.)
            $table->string('photo_path')->nullable(); // Path to the photo (if applicable)
            $table->string('unique_id')->unique(); // Unique ID for the refugee card
            $table->timestamps(); // Created at and updated at
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('refugees');
    }
}
