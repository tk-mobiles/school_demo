<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $table = 'payment';

    protected $primaryKey = 'payment_id';

    protected $fillable = [
        'student_fee_id',
        'amount',
        'payment_date',
        'payer_name',
        'payment_method',
        'note',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'payment_date' => 'date',
    ];

    // Student Fee
    public function studentFee(): BelongsTo
    {
        return $this->belongsTo(
            StudentFee::class,
            'student_fee_id',
            'student_fee_id'
        );
    }
}