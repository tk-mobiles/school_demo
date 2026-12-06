<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ClassLevel extends Model
{
    protected $table = 'class_levels';

    protected $primaryKey = 'classlevel_id';

    protected $fillable = [
        'level_name',
        'level_name_kh',
        'level_name_arab',
        'grade_start',
        'grade_end',
        'status',
    ];

    protected $casts = [
        'grade_start' => 'integer',
        'grade_end' => 'integer',
        'status' => 'boolean',
    ];

    // School Classes
    public function schoolClasses(): HasMany
    {
        return $this->hasMany(
            SchoolClass::class,
            'classlevel_id',
            'classlevel_id'
        );
    }
}
