<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use app\Models\Category;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    /** @use HasFactory<\Database\Factories\ProductFactory> */
    use HasFactory;

    protected $fillable = ['name', 'description', 'price', 'quantity', 'discount', 'low_stock_threshold', 'category_id'];

    public function purchaseItems() : HasMany
    {
        return $this->hasMany(Purchase_item::class);
    }

    public function category() : BelongsTo
    {
        return $this->belongsTo(Category::class);
    }


}
