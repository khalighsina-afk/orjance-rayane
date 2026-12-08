<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Purchase_item extends Model
{
    /** @use HasFactory<\Database\Factories\PurchaseItemFactory> */


    protected $fillable = ['purchase_id', 'product_id', 'quantity', 'price'];
    public function purchases(): BelongsTo
    {
        return $this->belongsTo(Purchase::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
