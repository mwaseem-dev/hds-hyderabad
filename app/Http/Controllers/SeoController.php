<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Response;

class SeoController extends Controller
{
    /**
     * Generate dynamic robots.txt.
     */
    public function robots(): Response
    {
        $appUrl = rtrim((string) config('app.url', url('/')), '/');

        $content = implode("\n", [
            'User-agent: *',
            'Disallow: /admin',
            'Disallow: /admin/',
            'Disallow: /login',
            '',
            "Sitemap: {$appUrl}/sitemap.xml",
            '',
        ]);

        return response($content, 200, [
            'Content-Type' => 'text/plain',
        ]);
    }

    /**
     * Generate dynamic sitemap.xml.
     */
    public function sitemap(): Response
    {
        $baseUrl = rtrim((string) config('app.url', 'http://localhost'), '/');

        $categories = Category::active()->get(['id', 'slug', 'updated_at']);

        $products = Product::active()
            ->whereHas('category', function ($query) {
                $query->where('is_active', true);
            })
            ->get(['id', 'category_id', 'slug', 'updated_at']);

        $xml = view('seo.sitemap', [
            'baseUrl' => $baseUrl,
            'categories' => $categories,
            'products' => $products,
        ])->render();

        return response($xml, 200, [
            'Content-Type' => 'application/xml',
        ]);
    }
}
