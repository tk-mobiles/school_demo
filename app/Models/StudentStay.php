<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentStay extends Model
{
    protected $primaryKey = 'student_stay_id';

    protected $fillable = ['name'];

    public function students()
    {
        return $this->hasMany(Student::class, 'student_stay_id');
    }
}
