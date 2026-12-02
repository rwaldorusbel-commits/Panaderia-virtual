<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::active()
            ->when($request->q, fn ($query, $term) => $query->where('name', 'like', "%{$term}%"))
            ->paginate(12)
            ->withQueryString();

        return view('catalog.index', [
            'products'   => $products,
            'categories' => Category::all(),
            'current'    => null,
        ]);
    }


    public function category(Category $category)
    {
        return view('catalog.index', [
            'products' => $category->products()->active()->paginate(12),
            'categories' => Category::all(),
            'current' => $category,
        ]);
    }

    public function show(Product $product)
    {
        abort_unless($product->is_active, 404);

        return view('catalog.show', compact('product'));
    }
}
