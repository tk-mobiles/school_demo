<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentRoom extends Model
{
    protected $table = 'student_room';

    protected $primaryKey = 'student_room_id';

    protected $fillable = [
        'student_class_id',
        'room_id',
    ];

    protected $casts = [
        'student_class_id' => 'integer',
        'room_id' => 'integer',
    ];

    public function studentClass(): BelongsTo
    {
        return $this->belongsTo(
            StudentClass::class,
            'student_class_id',
            'student_class_id'
        );
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(
            Room::class,
            'room_id',
            'room_id'
        );
    }
}
