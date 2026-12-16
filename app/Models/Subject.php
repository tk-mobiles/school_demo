<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Subject extends Model
{
    protected $table = 'subjects';

    protected $primaryKey = 'subject_id';

    protected $fillable = [
        'subject_name',
        'class_type_id',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'status' => 'boolean',
        ];
    }

    public function classType(): BelongsTo
    {
        return $this->belongsTo(
            ClassType::class,
            'class_type_id',
            'class_type_id'
        );
    }

    public function subSubjects()
    {
        return $this->hasMany(
            SubSubject::class,
            'subject_id',
            'subject_id'
        );
    }

    public function classSubjects()
    {
        return $this->hasMany(
            ClassSubject::class,
            'subject_id',
            'subject_id'
        );
    }

    public function scores(): HasMany
    {
        return $this->hasMany(
            Score::class,
            'subject_id',
            'subject_id'
        );
    }
}
