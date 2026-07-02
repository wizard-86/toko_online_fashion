<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DiscountBundle extends Model
{
    use HasFactory;

    protected $fillable = [
        'discount_id',
        'product_a_id',
        'product_b_id',
        'bundle_price'
    ];

    protected $casts = [
        'bundle_price' => 'decimal:2'
    ];

    // Relationships
    public function discount()
    {
        return $this->belongsTo(Discount::class);
    }

    public function productA()
    {
        return $this->belongsTo(Product::class, 'product_a_id');
    }

    public function productB()
    {
        return $this->belongsTo(Product::class, 'product_b_id');
    }

    // Accessors
    public function getSavingsAttribute()
    {
        $regularPrice = ($this->productA->price ?? 0) + ($this->productB->price ?? 0);
        return max(0, $regularPrice - $this->bundle_price);
    }

    public function getSavingsPercentageAttribute()
    {
        $regularPrice = ($this->productA->price ?? 0) + ($this->productB->price ?? 0);
        if ($regularPrice <= 0) {
            return 0;
        }
        return round(($this->savings / $regularPrice) * 100, 2);
    }

    // Helper Methods
    public function isValid()
    {
        return $this->discount && $this->discount->isValid;
    }

    public function getBundlePriceForQuantity($quantityA, $quantityB)
    {
        $bundleCount = min($quantityA, $quantityB);
        return $this->bundle_price * $bundleCount;
    }

    public function getRegularPriceForQuantity($quantityA, $quantityB)
    {
        $priceA = $this->productA->price ?? 0;
        $priceB = $this->productB->price ?? 0;
        return ($priceA * $quantityA) + ($priceB * $quantityB);
    }

    public function getDiscountForQuantity($quantityA, $quantityB)
    {
        $regularPrice = $this->getRegularPriceForQuantity($quantityA, $quantityB);
        $bundlePrice = $this->getBundlePriceForQuantity($quantityA, $quantityB);
        return max(0, $regularPrice - $bundlePrice);
    }
}