<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enrollment extends Model
{
    protected $table = 'enrollment';

    protected $primaryKey = 'enrollment_id';

    protected $fillable = [
        'stu_id',
        'academic_year_id',
        'enrollment_date',
        'status',
    ];

    public function student()
    {
        return $this->belongsTo(
            Student::class,
            'stu_id'
        );
    }
}