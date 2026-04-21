<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'category_id',
        'name',
        'sku',
        'description',
        'specifications',
        'purchase_price',
        'selling_price',
        'margin_percentage',
        'stock_minimum',
        'stock_maximum',
        'is_active',
    ];

    protected $casts = [
        'purchase_price' => 'decimal:2',
        'selling_price' => 'decimal:2',
        'margin_percentage' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    public function stockLocations()
    {
        return $this->hasMany(StockLocation::class);
    }

    public function stockLogs()
    {
        return $this->hasMany(StockLog::class);
    }

    public function poItems()
    {
        return $this->hasMany(POItem::class);
    }

    public function salesItems()
    {
        return $this->hasMany(SalesItem::class);
    }

    public function stockAlerts()
    {
        return $this->hasMany(StockAlert::class);
    }

    public function getTotalStockAttribute()
    {
        return $this->stockLocations->sum('quantity_available');
    }

    public function getPrimaryImageAttribute()
    {
        return $this->images()->where('is_primary', true)->first() ?? $this->images()->first();
    }
}
