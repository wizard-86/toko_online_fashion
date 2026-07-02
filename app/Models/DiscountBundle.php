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



    // Helper Methods
    public function isValid()
    {
        return $this->discount && $this->discount->isValid;
    }



}