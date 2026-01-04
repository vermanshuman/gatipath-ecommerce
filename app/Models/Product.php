<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // সব ফিল্ড mass assign করতে পারো (যেমন আগে ছিল)
    protected $guarded = [];

    // নতুন: কিছু কাস্ট
    protected $casts = [
        'is_digital'           => 'boolean',
        'download_limit'       => 'integer',
        'download_expire_days' => 'integer',
    ];

    // route model binding এ slug ব্যবহার
    public function getRouteKeyName()
    {
        return 'slug';
    }

    // ------------------------
    // RELATIONS
    // ------------------------

    public function image()
    {
        return $this->hasOne(Productimage::class, 'product_id')
                    ->select('id', 'image', 'product_id');
    }

    public function images()
    {
        return $this->hasMany(Productimage::class, 'product_id')
                    ->select('id', 'image', 'product_id');
    }
public function view_detail_log()
    {
        return $this->hasMany(ViewDetailLog::class, 'product_id');
    }
    public function reviews()
    {
        return $this->hasMany(Review::class, 'product_id')
                    ->select('id');
    }

    public function category()
    {
        return $this->hasOne(Category::class, 'id', 'category_id')
                    ->select('id', 'name', 'slug');
    }

    public function subcategory()
    {
        return $this->hasOne(Subcategory::class, 'id', 'subcategory_id')
                    ->select('id', 'subcategoryName', 'slug');
    }

    public function childcategory()
    {
        return $this->hasOne(Childcategory::class, 'id', 'childcategory_id')
                    ->select('id', 'childcategoryName', 'slug');
    }

    public function brand()
    {
        return $this->hasOne(Brand::class, 'id', 'brand_id')
                    ->select('id', 'name', 'slug');
    }

    public function sizes()
    {
        return $this->belongsToMany(Size::class, 'productsizes')->withTimestamps();
    }

    public function colors()
    {
        return $this->belongsToMany(Color::class, 'productcolors')->withTimestamps();
    }

    public function prosizes()
    {
        return $this->hasMany(Productsize::class);
    }

    public function procolors()
    {
        return $this->hasMany(Productcolor::class);
    }

    public function prosize()
    {
        return $this->hasOne(Productsize::class, 'product_id');
    }

    public function procolor()
    {
        return $this->hasOne(Productcolor::class, 'product_id');
    }

    public function variantPrices()
    {
        return $this->hasMany(ProductVariantPrice::class, 'product_id');
    }

    public function packages()
    {
        return $this->belongsToMany(Package::class, 'package_product')
                    ->withPivot('sort_order')
                    ->withTimestamps()
                    ->orderBy('package_product.sort_order');
    }

    // ------------------------
    // Digital product related
    // ------------------------

    // চাইলে Product থেকে কোন কোন DigitalDownload আছে দেখতে পারবে
    public function digitalDownloads()
    {
        return $this->hasMany(DigitalDownload::class, 'product_id');
    }

    // হেল্পার: এই প্রোডাক্ট ডিজিটাল কি না
    public function isDigital(): bool
    {
        return (bool) $this->is_digital;
    }

    /**
     * Get the name attribute based on current locale
     */
    public function getNameAttribute($value)
    {
        $locale = app()->getLocale();
        if ($locale === 'bn' && isset($this->attributes['name_bn']) && $this->attributes['name_bn']) {
            return $this->attributes['name_bn'];
        }
        return $value;
    }

    /**
     * Get the description attribute based on current locale
     */
    public function getDescriptionAttribute($value)
    {
        $locale = app()->getLocale();
        if ($locale === 'bn' && isset($this->attributes['description_bn']) && $this->attributes['description_bn']) {
            return $this->attributes['description_bn'];
        }
        return $value;
    }

    /**
     * Get the short_description attribute based on current locale
     */
    public function getShortDescriptionAttribute($value)
    {
        $locale = app()->getLocale();
        if ($locale === 'bn' && isset($this->attributes['short_description_bn']) && $this->attributes['short_description_bn']) {
            return $this->attributes['short_description_bn'];
        }
        return $value;
    }
}
