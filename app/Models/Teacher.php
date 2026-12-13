<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Teacher extends Model
{
    use SoftDeletes;

    // =====================
    // TABLE
    // =====================
    protected $table = 'teachers';

    // =====================
    // PRIMARY KEY
    // =====================
    protected $primaryKey = 'id';

    // =====================
    // FILLABLE
    // =====================
    protected $fillable = [
        'teacher_code',
        'name',
        'name_kh',
        'name_arab',
        'gender',
        'dob',
        'pob_kh',
        'pob_arab',
        'education_level',
        'start_work_date',
        'service_years',
        'position',
        'phone',
        'email',
        'address',
        'address_kh',
        'address_arab',
        'image',
        'status',
    ];

    // =====================
    // CASTS
    // =====================
    protected function casts(): array
    {
        return [
            'dob' => 'date',
            'start_work_date' => 'date',
            'service_years' => 'integer',
            'status' => 'boolean',
            'deleted_at' => 'datetime',
        ];
    }
}
