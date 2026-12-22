<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Support\Facades\Http;

class HomeController extends Controller
{
    /**
     * Landing page: produk unggulan dan daftar kategori.
     */
    public function index()
    {
        $featured = Product::where('is_featured', true)->latest()->take(4)->get();

        $counts = Product::selectRaw('category, COUNT(*) as total')
            ->groupBy('category')
            ->pluck('total', 'category');

        $suhu = null;

        try {
            $res = Http::timeout(10)->get('https://api.open-meteo.com/v1/forecast', [
                'latitude'  => -6.21,
                'longitude' => 106.85,
                'current'   => 'temperature_2m,wind_speed_10m',
            ]);

            if ($res->successful()) {
                $suhu = $res->json('current.temperature_2m');
            }
        } catch (\Throwable $e) {
            $suhu = null;
        }

        return view('home', [
            'featured'      => $featured,
            'counts'        => $counts,
            'totalProducts' => Product::count(),
            'suhu'          => $suhu,
        ]);
    }
}