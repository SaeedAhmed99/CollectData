<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManageData extends Model
{
    protected $table = 'manage_data';
    protected $fillable = [
        'name',
        'job_number',
        'financial_number',
        'id_number',
        'the_administration_he_works_in',
        'marital_status',
        'academic_qualification',
        'job_grade',
        'gender',
        'dob',
        'number_of_children',
        'phone_number',
        'appointment_date',
        'rank_date',
        'specialization',
    ];
}
