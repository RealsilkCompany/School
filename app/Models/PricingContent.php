<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PricingContent extends Model
{
    use HasFactory;
    protected $fillable = [
        'language_id', 'price_system_id', 'title', 'slug', 
        'summary', 'content', 'meta_keywords', 'meta_description'
    ];
    
    public function priceSystem()
    {
        
        return $this->belongsTo(PriceSystem::class, 'price_system_id');
    }
}
