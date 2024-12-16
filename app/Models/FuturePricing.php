<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FuturePricing extends Model
{
    use HasFactory;
    protected $fillable = [
        'name', 'price_system_id', 'language_id', 'status'
    ];
    
    public function priceSystem()
    {
        return $this->belongsTo(PriceSystem::class, 'price_system_id');
    }
}
