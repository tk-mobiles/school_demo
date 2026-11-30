<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentType extends Model
{
    protected $primaryKey = 'student_type_id';

    protected $fillable = ['name'];

    public function students()
    {
        return $this->hasMany(Student::class, 'student_type_id');
    }
}
