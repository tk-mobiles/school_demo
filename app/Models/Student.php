<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Student extends Model
{
    use SoftDeletes;

    protected $table = 'student';

    protected $fillable = [
        'student_code',
        'name_kh',
        'name_arab',
        'dob',
        'pob_kh',
        'pob_arab',
        'phone',
        'enrollment_date',
        'student_type_id',
        'student_stay_id',
        'father_name_kh',
        'father_name_arab',
        'mother_name_kh',
        'mother_name_arab',
        'address_kh',
        'address_arab',
        'image',
        'status',
    ];

    protected $casts = [
        'dob' => 'date',
        'enrollment_date' => 'date',
        'status' => 'boolean',
    ];

    // =====================
    // STUDENT TYPE
    // =====================
    public function studentType(): BelongsTo
    {
        return $this->belongsTo(
            StudentType::class,
            'student_type_id',
            'student_type_id'
        );
    }

    // =====================
    // STUDENT STAY
    // =====================
    public function studentStay(): BelongsTo
    {
        return $this->belongsTo(
            StudentStay::class,
            'student_stay_id',
            'student_stay_id'
        );
    }

    // =====================
    // STUDENT CLASSES
    // =====================
    public function studentClasses(): HasMany
    {
        return $this->hasMany(
            StudentClass::class,
            'student_id',
            'id'
        );
    }

    // =====================
    // STUDENT FEES
    // =====================
    public function studentFees(): HasMany
    {
        return $this->hasMany(
            StudentFee::class,
            'student_id',
            'id'
        );
    }

    public function scores()
    {
        return $this->hasMany(
            Score::class,
            'student_id',
            'id'
        );
    }
}
