<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeRegistration extends Model
{
    use HasFactory;

    protected $table = 'employee_registration';

    protected $fillable = [
        // Personal Information
        'id_no',
        'last_name',
        'first_name',
        'middle_name',

        // Work Details
        'department',
        'position',

        // Contact Information
        'contact_no',
        'address',

        // Personal Details
        'birth_date',
        'birth_place',
        'gender',
        'religion',
        'marital_status',
        'blood_type',

        // Emergency Contact
        'emergency_contact_person',
        'emergency_contact_tel_no',
        'emergency_contact_address'
    ];

    // Optional: Add any accessors or mutators

    /**
     * Get the employee's full name
     */


    //public function getFullNameAttribute()
    //{
    //    return "{$this->first_name} {$this->middle_name} {$this->last_name}".trim();
    //}

    /**
     * Optional: Add relationship methods if needed
     * For example, if an employee belongs to a department
     */
    // public function department()
    // {
    //     return $this->belongsTo(Department::class);
    // }
}
