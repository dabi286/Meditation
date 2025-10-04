<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentRegistration extends Model
{
    use HasFactory;

    protected $table = 'student_registration';

    protected $fillable = [
        'id_number',
        'first_name',
        'middle_name',
        'last_name',
        'course',
        'year_level',
        'birth_date',
        'age',
        'status',

        'father_name',
        'mother_name',
        'parents_address',
        'parents_tel_no',

        'birth_place',
        'gender',
        'citizenship',
        'religion',

        'emergency_contact_person',
        'emergency_contact_number',
        'address',

        // New fields
        'medical_history',
        'food_or_medicine_allergy',
        'maintenance_medicine',
        'covid_vaccine_status',
        'covid_vaccine_name',
        'covid_vaccine_date',
    ];

}
