<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubSubject extends Model
{
    protected $table = 'sub_subjects';

    protected $primaryKey = 'sub_subject_id';

    protected $fillable = [
        'subject_id',
        'sub_subject_name',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    public function subject()
    {
        return $this->belongsTo(
            Subject::class,
            'subject_id',
            'subject_id'
        );
    }
}
