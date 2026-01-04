<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'status' => 'integer',
        'old_price' => 'integer',
        'package_price' => 'integer',
    ];

    // route model binding এ slug ব্যবহার
    public function getRouteKeyName()
    {
        return 'slug';
    }

    // ------------------------
    // RELATIONS
    // ------------------------

    public function products()
    {
        return $this->belongsToMany(Product::class, 'package_product')
                    ->withPivot('sort_order')
                    ->withTimestamps()
                    ->orderBy('package_product.sort_order');
    }

    // Package image helper - assuming images are stored as package{id}.jpg
    public function getImageAttribute()
    {
        return asset('public/frontEnd/images/package' . $this->id . '.jpg');
    }

    // Get formatted price
    public function getFormattedPriceAttribute()
    {
        return number_format($this->package_price, 2);
    }

    // Get discount percentage
    public function getDiscountPercentageAttribute()
    {
        if ($this->old_price && $this->old_price > $this->package_price && $this->old_price > 0) {
            return round((($this->old_price - $this->package_price) / $this->old_price) * 100);
        }
        return 0;
    }

    // Scope for active packages
    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }
}

