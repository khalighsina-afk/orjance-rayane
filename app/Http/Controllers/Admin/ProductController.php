<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\User;
use App\Models\PurchaseItem;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        //
    }

    public function show(Product $product)
    {
        $product->load(['category', 'tags', 'user', 'editor']);

        $purchases = PurchaseItem::where('product_id', $product->id)
            ->with('purchase.customer')
            ->latest()
            ->get();

        return view('admin.products.product-show',[
            'product' => $product,
            'purchases' => $purchases
        ]);
    }
}
