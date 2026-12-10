<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Room extends Model
{
    protected $table = 'rooms';

    protected $primaryKey = 'room_id';

    protected $fillable = [
        'schoolclass_id',
        'room_name',
        'status',
    ];

    protected $casts = [
        'schoolclass_id' => 'integer',
        'status' => 'boolean',
    ];

    /**
     * Room belongs to one SchoolClass.
     */
    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(
            SchoolClass::class,
            'schoolclass_id',
            'schoolclass_id'
        );
    }
}
