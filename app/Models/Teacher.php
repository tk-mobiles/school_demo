<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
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

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'dob' => 'date',
            'start_work_date' => 'date',
            'service_years' => 'integer',
            'status' => 'boolean',
        ];
    }
}