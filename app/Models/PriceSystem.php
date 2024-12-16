<?php

namespace App\Models;

use App\Models\Shop\Product;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PriceSystem extends Model
{
    use HasFactory;
    protected $fillable = [
        'system_id', 'featured_image', 'slider_image', 'status',
        'is_featured', 'is_priced', 'price_month', 'price_year',
        'price', 'buy_active', 'url_buy', 'demo_active', 'demo_url'
    ];
    
    public function system()
    {
        return $this->belongsTo(Product::class, 'system_id');
    }
    public function content()
    {
        return $this->hasMany(PricingContent::class, 'price_system_id');
    }
    public function pricingContents()
    {
        return $this->hasMany(PricingContent::class, 'price_system_id');
    }

    public function futurePricings()
    {
        return $this->hasMany(FuturePricing::class, 'price_system_id');
    }
}
