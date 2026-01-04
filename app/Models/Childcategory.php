<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Childcategory extends Model
{
    use HasFactory;
    protected $guarded = [];
    
    public function subcategory()
    {
        return $this->hasOne(Subcategory::class, 'id','subcategory_id');
    }

    /**
     * Get the childcategoryName attribute based on current locale
     */
    public function getChildcategoryNameAttribute($value)
    {
        $locale = app()->getLocale();
        if ($locale === 'bn' && isset($this->attributes['childcategoryName_bn']) && $this->attributes['childcategoryName_bn']) {
            return $this->attributes['childcategoryName_bn'];
        }
        return $value;
    }
}
