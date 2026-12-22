<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Score extends Model
{
    protected $table = 'scores';

    protected $primaryKey = 'score_id';

    protected $fillable = [
        'student_class_id',
        'sub_subject_id',
        'score_month',
        'score',
    ];

    protected $casts = [
        'student_class_id' => 'integer',
        'sub_subject_id' => 'integer',
        'score_month' => 'integer',
        'score' => 'decimal:2',
    ];

    public function studentClass(): BelongsTo
    {
        return $this->belongsTo(
            StudentClass::class,
            'student_class_id',
            'student_class_id'
        );
    }

    public function subSubject(): BelongsTo
    {
        return $this->belongsTo(
            SubSubject::class,
            'sub_subject_id',
            'sub_subject_id'
        );
    }
}
