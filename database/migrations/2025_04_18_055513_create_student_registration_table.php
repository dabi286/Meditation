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
        Schema::create('student_registration', function (Blueprint $table) {
            $table->id(); //table id (auto-increment)

            //Student Info
            $table->string('id_number')->unique();
            $table->string('first_name');
            $table->string('middle_name')->default('');
            $table->string('last_name');
            $table->string('course')->default('');
            $table->string('year_level')->default('');
            $table->date('birth_date');
            $table->integer('age');
            $table->string('status')->default('');

            //Parents Info
            $table->string('father_name')->default('');
            $table->string('mother_name')->default('');
            $table->text('parents_address')->default('');
            $table->string('parents_tel_no')->default('');

            //Personal Info
            $table->string('birth_place')->default('');
            $table->string('gender')->default('');
            $table->string('citizenship')->default('');
            $table->string('religion')->default('');

            //Emergency Contacts
            $table->string('emergency_contact_person')->default('');
            $table->string('emergency_contact_number')->default('');
            $table->text('address')->default('');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_registration');
    }
};
