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
        Schema::table('student_registration', function (Blueprint $table) {
            $table->text('medical_history')->nullable();
            $table->text('food_or_medicine_allergy')->nullable();
            $table->text('maintenance_medicine')->nullable();

            $table->enum('covid_vaccine_status', ['unvaccinated', 'fully_vaccinated', 'fully_vaccinated_with_booster'])->nullable();
            $table->string('covid_vaccine_name')->nullable();
            $table->date('covid_vaccine_date')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('student_registration', function (Blueprint $table) {
            $table->dropColumn([
                'medical_history',
                'food_or_medicine_allergy',
                'maintenance_medicine',
                'covid_vaccine_status',
                'covid_vaccine_name',
                'covid_vaccine_date',
            ]);
        });
    }
};
