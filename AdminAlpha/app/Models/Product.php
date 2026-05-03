<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'description',
        'price',
        'stock',
        'image',
    ];

    // Image URL Fix
    public function getImageAttribute($value)
    {
        if (!$value) {
            return null;
        }

        // Agar already full URL hai
        if (filter_var($value, FILTER_VALIDATE_URL)) {
            return $value;
        }

        // Local storage image
        return asset('storage/' . $value);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
