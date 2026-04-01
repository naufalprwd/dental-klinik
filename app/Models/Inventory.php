<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
    use HasFactory;
    
    protected $table = 'inventory';
    protected $primaryKey = 'item_id';

    protected $fillable = [
        'item_name',
        'quantity',
        'unit_price',
        'supplier',
        'expiration_date',
    ];
    
    protected $casts = [
        'expiration_date' => 'date',
        'unit_price' => 'decimal:2',
    ];
}
