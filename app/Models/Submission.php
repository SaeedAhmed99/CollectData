<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Submission extends Model
{
    protected $fillable = [
        'name',
        'id_number',
        'rank',
        'rank_date',
        'taking_date',
        'marital_status',
        'children_count',
        'birth_date',
        'birth_place',
        'qualification',
        'address',
    ];

    protected $casts = [
        'rank_date' => 'date',
        'taking_date' => 'date',
        'birth_date' => 'date',
        'children_count' => 'integer',
    ];

    public function children(): HasMany
    {
        return $this->hasMany(SubmissionChild::class);
    }

    public function courses(): HasMany
    {
        return $this->hasMany(SubmissionCourse::class);
    }

    /**
     * الحالة الاجتماعية بالعربية.
     */
    public function maritalStatusLabel(): string
    {
        return $this->marital_status === 'married' ? 'متزوج' : 'أعزب';
    }

    public function isMarried(): bool
    {
        return $this->marital_status === 'married';
    }

    /**
     * استبدال صفوف الأولاد والدورات بالكامل بالقيم الواردة من الفورم.
     */
    public function syncChildrenAndCourses(array $children, array $courses): void
    {
        $this->children()->delete();

        if ($children !== []) {
            $this->children()->createMany($children);
        }

        $this->courses()->delete();

        if ($courses !== []) {
            $this->courses()->createMany($courses);
        }
    }
}
