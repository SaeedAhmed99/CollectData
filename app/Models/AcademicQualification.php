<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AcademicQualification extends Model
{
    protected $table = 'academic_qualification';
    protected $fillable = [
        'name',
    ];
}
