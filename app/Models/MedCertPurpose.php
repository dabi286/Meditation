<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MedCertPurpose extends Model
{
    use HasFactory;

    protected $table = "med_cert_purpose";

    protected $fillable = [
        'code',
        'description'
    ];
}
