<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ViewDetailLog extends Model
{
    use HasFactory;

    // Optional: relationship to Book
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
