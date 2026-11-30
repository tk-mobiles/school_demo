<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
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
        'pob',
        'phone',
        'student_type_id',
        'student_stay_id',
        'father_name',
        'mother_name',
        'address',
        'image',
        'status',
    ];

    public function studentType()
    {
        return $this->belongsTo(
            StudentType::class,
            'student_type_id',
            'student_type_id'
        );
    }

    public function studentStay()
    {
        return $this->belongsTo(
            StudentStay::class,
            'student_stay_id',
            'student_stay_id'
        );
    }

    public function enrollments()
    {
        return $this->hasMany(
            Enrollment::class,
            'stu_id',
            'id'
        );
    }
}