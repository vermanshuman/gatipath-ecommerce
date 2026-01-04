<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;

    protected $guarded = [];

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
}
