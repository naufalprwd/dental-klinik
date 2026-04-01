<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Receivable extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'amount',
        'paid_amount',
        'remaining_amount',
        'due_date',
        'status',
        'notes'
    ];

    protected $casts = [
        'due_date' => 'date',
        'amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'remaining_amount' => 'decimal:2',
    ];

    // Auto-calculate remaining amount before saving
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($receivable) {
            // Auto-calculate remaining
            $receivable->remaining_amount = $receivable->amount - $receivable->paid_amount;
            
            // Auto-set status
            if ($receivable->paid_amount >= $receivable->amount) {
                $receivable->status = 'paid';
            } elseif ($receivable->paid_amount > 0) {
                $receivable->status = 'partial';
            } else {
                $receivable->status = 'unpaid';
            }
        });
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }
}