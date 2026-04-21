<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockLocation extends Model
{
    protected $fillable = [
        'product_id',
        'warehouse_id',
        'quantity_available',
        'quantity_damaged',
        'quantity_expired',
        'expiry_date',
        'location_code',
    ];

    protected $casts = [
        'expiry_date' => 'date',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function getTotalQuantityAttribute()
    {
        return $this->quantity_available + $this->quantity_damaged + $this->quantity_expired;
    }
}
