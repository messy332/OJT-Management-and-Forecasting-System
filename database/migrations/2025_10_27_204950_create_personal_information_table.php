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
        Schema::create('personal_information', function (Blueprint $table) {
            // Match seeder: manual per_id primary key
            $table->integer('per_id')->primary();

            // Core identity fields
            $table->string('student_id', 50);
            $table->string('fname', 100);
            $table->string('lname', 100);

            // Demographics
            $table->integer('age');
            $table->date('date_of_birth');
            $table->string('gender', 20);

            // Contact details
            $table->string('address', 255);
            $table->string('contact_number', 30);
            $table->string('email', 150);
            $table->string('username', 150);

            // Authentication placeholder (not real password)
            $table->string('password', 40);

            // Emergency contact
            $table->string('person_contact', 120);
            $table->string('person_contact_number', 30);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('personal_information');
    }
};
