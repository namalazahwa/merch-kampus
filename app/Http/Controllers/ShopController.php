<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ShopController extends Controller
{
    /**
     * Halaman Beranda (home.blade.php) + data cuaca Jakarta.
     */
    public function home()
    {
        $totalProducts = Product::count();
        $featured = Product::latest()->take(4)->get();
        $counts = Product::selectRaw('category, count(*) as total')
            ->groupBy('category')
            ->pluck('total', 'category')
            ->toArray();

        $suhu = null;
        try {
            $res = Http::timeout(5)->get('https://api.open-meteo.com/v1/forecast', [
                'latitude' => -6.21,
                'longitude' => 106.85,
                'current' => 'temperature_2m,wind_speed_10m',
            ]);

            if ($res->successful()) {
                $suhu = $res->json('current.temperature_2m');
            }
        } catch (\Throwable $e) {
            $suhu = null;
        }

        return view('home', compact('totalProducts', 'featured', 'counts', 'suhu'));
    }

    /**
     * Katalog produk dengan filter kategori (?category=Pakaian).
     */
    public function index(Request $request)
    {
        $category = $request->query('category');

        $products = Product::query()
            ->when($category, fn ($query) => $query->where('category', $category))
            ->latest()
            ->paginate(8)
            ->withQueryString();

        return view('shop.index', [
            'products' => $products,
            'activeCategory' => $category,
        ]);
    }

    /**
     * Detail produk. Route model binding memakai kolom slug (lihat routes/web.php).
     */
    public function show(Product $product)
    {
        $related = Product::where('category', $product->category)
            ->where('id', '!=', $product->id)
            ->take(4)
            ->get();

        return view('shop.show', [
            'product' => $product,
            'related' => $related,
        ]);
    }
}