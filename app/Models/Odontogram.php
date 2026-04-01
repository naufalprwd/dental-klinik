<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Odontogram extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'tooth_data',
        'notes',
    ];

    protected $casts = [
        'tooth_data' => 'array',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }
}