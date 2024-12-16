<?php

namespace App\Models;

use App\Models\Services\ServiceContent;
use App\Models\Shop\ProductContent;
use App\Models\Shop\Product;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderSystem extends Model
{
    use HasFactory;
    protected $table = 'order_system';

    protected  $fillable=["user_id",
    "price_system",
    "system_id",
    "order_number",
    "customer_name",
    "customer_phone",
    "customer_email",
    "customer_address",
    "customer_zip_code",
    "customer_country",
    "customer_paid",
    "currency_text",
    "currency_text_position",
    "currency_symbol",
    "currency_symbol_position",
    "payment_method",
    "gateway_type",
    "payment_status",
    "order_status",
    "refund"
    ];
     protected static function boot()
     {
         parent::boot();
 
         static::creating(function ($order) {
             do {
                 $randomNumber = mt_rand(100000, 999999);
             } while (self::where('order_number', $randomNumber)->exists()); // التحقق من عدم وجود الرقم
             $order->order_number = $randomNumber;
         });
     }
     
     public function productContents()
     {
         // جلب البيانات من ProductContent عندما تكون price_system = 'system'
         return $this->hasMany(ProductContent::class, 'product_id', 'system_id');
     }
     
     public function pricingContents()
     {
         // جلب البيانات من PricingContent ومن ثم ربطها بـ ProductContent
         return $this->hasOne(PriceSystem::class, 'id', 'system_id')
             ->join('product_contents', 'product_contents.product_id', '=', 'price_systems.system_id')
             ->select('product_contents.*');
     }
     public function serviceContent()
     {
        // return $this->hasMany(ProductContent::class, 'product_id', 'system_id');
        if ($this->price_system === 'system') {
            // إذا كان price_system = 'system'، استدعاء العلاقة مباشرة
            return $this->hasMany(ProductContent::class, 'product_id', 'system_id');
        } else {
            // إذا كان price_system != 'system'، استخدم hasManyThrough للوصول عبر PriceSystem وProduct
            return $this->hasManyThrough(
                ProductContent::class,        // النموذج النهائي (ProductContent)
                PriceSystem::class,           // النموذج الوسيط الأول (PriceSystem)
                'id',                         // المفتاح الأساسي في PriceSystem
                'product_id',                 // المفتاح الأجنبي في ProductContent
                'system_id',                  // المفتاح الأجنبي في OrderSystem (يشير إلى PriceSystem)
                'system_id'                   // المفتاح الأجنبي في PriceSystem (يشير إلى Product)
            );
        }
        // if ($this->price_system === 'system') {
        //     // إرجاع البيانات من ProductContent
        //     return ProductContent::where('product_id', $this->system_id)->get();
        // } else {
        //     // إرجاع البيانات من PricingContent المرتبطة
        //     $price=PriceSystem::findOrFail($this->system_id);
        //     return ProductContent::where('product_id', $price->system_id)
        //         ->get();
        // }
            // return $this->hasMany(ProductContent::class, 'product_id', 'system_id');

     }
     
     public function packageContent()
     {
        return  $this->hasMany(PricingContent::class, 'price_system_id', 'system_id');

     }
}
