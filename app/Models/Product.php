<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * URL gambar produk: asset('storage/' . image), fallback ke placeholder.
     */
    protected function imageUrl(): Attribute
    {
        return Attribute::get(
            fn () => $this->image
                ? asset('storage/' . $this->image)
                : asset('images/placeholder.svg')
        );
    }
}