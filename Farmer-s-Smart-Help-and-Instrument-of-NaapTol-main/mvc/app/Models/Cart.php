<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'tool_id',
        'quantity',
        'status',
    ];

    protected $attributes = [
        'status' => 'pending',
    ];

    /**
     * Get the tool that belongs to the cart item.
     */
    public function tool()
    {
        return $this->belongsTo(Tool::class);
    }

    /**
     * Get the user that owns the cart item.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Calculate the total price for this cart item.
     */
    public function getTotalAttribute()
    {
        return $this->quantity * $this->tool->price;
    }
}
