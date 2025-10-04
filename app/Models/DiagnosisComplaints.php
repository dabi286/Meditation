<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DiagnosisComplaints extends Model
{
    use HasFactory;

    protected $table = "diagnosis_complaints";

    protected $fillable = [
        'code',
        'description'
    ];
}
