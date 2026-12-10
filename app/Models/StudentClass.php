<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class StudentClass extends Model
{
    protected $table = 'student_classes';

    protected $primaryKey = 'student_class_id';

    protected $fillable = [
        'student_id',
        'schoolclass_id',
        'academic_year_id',
    ];

    protected $casts = [
        'student_id' => 'integer',
        'schoolclass_id' => 'integer',
        'academic_year_id' => 'integer',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(
            Student::class,
            'student_id',
            'id'
        );
    }

    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(
            SchoolClass::class,
            'schoolclass_id',
            'schoolclass_id'
        );
    }

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(
            AcademicYear::class,
            'academic_year_id',
            'academic_year_id'
        );
    }

    public function studentRoom(): HasOne
    {
        return $this->hasOne(
            StudentRoom::class,
            'student_class_id',
            'student_class_id'
        );
    }
}
