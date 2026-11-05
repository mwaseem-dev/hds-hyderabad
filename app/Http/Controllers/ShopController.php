<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\View\View;

class ShopController extends Controller
{
    /**
     * Display the public shop catalog with all active products and category filter tabs.
     */
    public function index(): View
    {
        $categories = Category::active()->get();
        $products = Product::active()->latest()->paginate(12);
        $currentCategory = null;

        return view('shop.index', compact('categories', 'products', 'currentCategory'));
    }

    /**
     * Display the shop catalog filtered by a specific active category.
     */
    public function category(Category $category): View
    {
        abort_if(! $category->is_active, 404);

        $categories = Category::active()->get();
        $products = $category->products()->active()->latest()->paginate(12);
        $currentCategory = $category;

        return view('shop.index', compact('categories', 'products', 'currentCategory'));
    }

    /**
     * Display a specific active product's detail page.
     * Enforces that both the product and its parent category must be active.
     */
    public function show(Product $product): View
    {
        abort_if(
            ! $product->is_active || ! $product->category || ! $product->category->is_active,
            404
        );

        $relatedProducts = $product->category
            ->products()
            ->active()
            ->where('id', '!=', $product->id)
            ->latest()
            ->take(4)
            ->get();

        return view('shop.show', compact('product', 'relatedProducts'));
    }
}
