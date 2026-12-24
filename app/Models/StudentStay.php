<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StudentStay extends Model
{
    protected $table = 'student_stays';

    protected $primaryKey = 'student_stay_id';

    protected $fillable = [
        'name',
    ];

    public function students(): HasMany
    {
        return $this->hasMany(Student::class, 'student_stay_id', 'student_stay_id');
    }
}
