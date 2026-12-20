<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Applicant extends Model
{
    protected $fillable = [
        'registration_number',
        'nisn',
        'name',
        'class',
        'phone',
        'email',
        'assessment_purpose',
        'scheme',
        'status',
    ];
}
