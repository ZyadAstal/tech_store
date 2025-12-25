<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['name', 'slug', 'description', 'price', 'image', 'category_id', 'is_featured', 'is_discounted'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
