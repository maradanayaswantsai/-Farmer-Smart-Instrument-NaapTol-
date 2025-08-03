<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tool extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'price',
        'image',
        'stock',
        'category',
        'status',
    ];

    protected $attributes = [
        'status' => 'available',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'stock' => 'integer',
    ];

    /**
     * Get the cart items for the tool.
     */
    public function carts()
    {
        return $this->hasMany(Cart::class);
    }

    /**
     * Check if the tool is in stock.
     */
    public function getInStockAttribute()
    {
        return $this->stock > 0 && $this->status === 'available';
    }

    /**
     * Format the price with currency symbol.
     */
    public function getFormattedPriceAttribute()
    {
        return '₹' . number_format($this->price, 2);
    }

    /**
     * Scope a query to only include available tools.
     */
    public function scopeAvailable($query)
    {
        return $query->where('status', 'available')
                     ->where('stock', '>', 0);
    }
}
