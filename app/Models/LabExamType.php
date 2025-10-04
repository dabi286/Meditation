<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LabExamType extends Model
{
    use HasFactory;

    protected $table = "lab_exam_type";

    protected $fillable = [
        'code',
        'description'
    ];
}
