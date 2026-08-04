<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SubmissionCourse extends Model
{
    protected $table = 'submission_courses';

    protected $fillable = [
        'submission_id',
        'name',
        'place',
    ];

    public function submission(): BelongsTo
    {
        return $this->belongsTo(Submission::class);
    }
}
