<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Fee extends Model
{
    protected $table = 'fees';

    protected $primaryKey = 'fee_id';

    protected $fillable = [
        'academic_year_id',
        'student_type_id',
        'student_stay_id',
        'classlevel_id',
        'amount',
        'status',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'status' => 'boolean',
    ];

    // Academic Year
    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(
            AcademicYear::class,
            'academic_year_id',
            'academic_year_id'
        );
    }

    // Student Type
    public function studentType(): BelongsTo
    {
        return $this->belongsTo(
            StudentType::class,
            'student_type_id',
            'student_type_id'
        );
    }

    // Student Stay
    public function studentStay(): BelongsTo
    {
        return $this->belongsTo(
            StudentStay::class,
            'student_stay_id',
            'student_stay_id'
        );
    }

    // Class Level
    public function classLevel(): BelongsTo
    {
        return $this->belongsTo(
            ClassLevel::class,
            'classlevel_id',
            'classlevel_id'
        );
    }

    // Student Fees
    public function studentFees(): HasMany
    {
        return $this->hasMany(
            StudentFee::class,
            'fee_id',
            'fee_id'
        );
    }
}
