<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClassSubject extends Model
{
    protected $table = 'class_subjects';

    protected $primaryKey = 'class_subject_id';

    protected $fillable = [
        'schoolclass_id',
        'subject_id',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    public function schoolClass()
    {
        return $this->belongsTo(
            SchoolClass::class,
            'schoolclass_id',
            'schoolclass_id'
        );
    }

    public function subject()
    {
        return $this->belongsTo(
            Subject::class,
            'subject_id',
            'subject_id'
        );
    }
}
