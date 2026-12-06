<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StudentFee extends Model
{
    protected $table = 'student_fees';

    protected $primaryKey = 'student_fee_id';

    protected $fillable = [
        'student_id',
        'fee_id',
        'fee_amount',
        'discount_amount',
        'final_amount',
    ];

    protected $casts = [
        'fee_amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'final_amount' => 'decimal:2',
    ];

    // Student
    public function student(): BelongsTo
    {
        return $this->belongsTo(
            Student::class,
            'student_id',
            'id'
        );
    }

    // Fee
    public function fee(): BelongsTo
    {
        return $this->belongsTo(
            Fee::class,
            'fee_id',
            'fee_id'
        );
    }

    // Payments
    public function payments(): HasMany
    {
        return $this->hasMany(
            Payment::class,
            'student_fee_id',
            'student_fee_id'
        );
    }
}