<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SubmissionChild extends Model
{
    protected $table = 'submission_children';

    protected $fillable = [
        'submission_id',
        'name',
        'gender',
        'birth_date',
        'id_number',
    ];

    protected $casts = [
        'birth_date' => 'date',
    ];

    public function submission(): BelongsTo
    {
        return $this->belongsTo(Submission::class);
    }

    /**
     * الجنس بالعربية.
     */
    public function genderLabel(): string
    {
        return $this->gender === 'female' ? 'أنثى' : 'ذكر';
    }
}
