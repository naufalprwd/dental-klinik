<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Consent extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'type',
        'treatment_type',
        'content',
        'signature_path',
        'signed_at',
        'witness_name',
        'consent_date',
        'notes',
        'doctor_signature',
        'amount',
        'payment_method',
    ];

    protected $casts = [
        'signed_at' => 'datetime',
        'consent_date' => 'date',
        'amount' => 'decimal:2',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }
}