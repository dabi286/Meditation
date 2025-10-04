<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PEExamType extends Model
{
    use HasFactory;

    protected $table = 'pe_exam_type';

    protected $fillable = [
        'code',
        'description'
    ];
}
