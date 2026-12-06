<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SchoolClass extends Model
{
    protected $table = 'schoolclass';

    protected $primaryKey = 'schoolclass_id';

    protected $fillable = [
        'class_name',
        'class_type_id',
        'classlevel_id',
        'status',
    ];

    protected $casts = [
        'class_type_id' => 'integer',
        'classlevel_id' => 'integer',
        'status' => 'boolean',
    ];

    public function classType(): BelongsTo
    {
        return $this->belongsTo(
            ClassType::class,
            'class_type_id',
            'class_type_id'
        );
    }

    public function classLevel(): BelongsTo
    {
        return $this->belongsTo(
            ClassLevel::class,
            'classlevel_id',
            'classlevel_id'
        );
    }

    public function studentClasses(): HasMany
    {
        return $this->hasMany(
            StudentClass::class,
            'schoolclass_id',
            'schoolclass_id'
        );
    }
}
