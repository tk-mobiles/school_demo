<?php

namespace App\Models;

use App\Models\Subject;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ClassType extends Model
{
    protected $table = 'class_types';

    protected $primaryKey = 'class_type_id';

    protected $fillable = [
        'name',
        'code',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    public function classes(): HasMany
    {
        return $this->hasMany(
            SchoolClass::class,
            'class_type_id',
            'class_type_id'
        );
    }

    public function subjects()
    {
        return $this->hasMany(
            Subject::class,
            'class_type_id',
            'class_type_id'
        );
    }
}