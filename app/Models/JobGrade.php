<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobGrade extends Model
{
    protected $table = 'job_grades';
    protected $fillable = [
        'name',
    ];
}
