<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ProductController extends Controller
{
    private $apiBaseUrl;
    private $apiKey;

    public function __construct()
    {
        $this->apiBaseUrl = config('app.api_base_url', 'http://localhost:8000/api');
        $this->apiKey = env('API_KEY', 'kevin27'); // Tambahkan ini
    }

    public function index()
    {
        try {
            // TAMBAHKAN HEADER AUTHORIZATION
            $response = Http::timeout(30)
                ->withHeaders([
                    'Authorization' => 'Bearer ' . $this->apiKey,
                    'Accept' => 'application/json',
                ])
                ->get($this->apiBaseUrl . '/be-products');
            
            if ($response->successful()) {
                $apiResponse = $response->json();
                $products = $apiResponse['data'] ?? [];
                
                Log::info('API Response:', ['count' => count($products)]);
                return view('products.index', compact('products'));
            } else {
                Log::error('API Error: Status ' . $response->status());
                Log::error('API Response: ' . $response->body());
                
                return view('products.index', ['products' => []])
                    ->with('error', 'Gagal mengambil data dari API. Status: ' . $response->status());
            }
        } catch (\Exception $e) {
            Log::error('Exception: ' . $e->getMessage());
            return view('products.index', ['products' => []])
                ->with('error', 'Terjadi kesalahan koneksi: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        try {
            // TAMBAHKAN HEADER AUTHORIZATION JUGA
            $response = Http::timeout(30)
                ->withHeaders([
                    'Authorization' => 'Bearer ' . $this->apiKey,
                    'Accept' => 'application/json',
                ])
                ->get($this->apiBaseUrl . '/be-products/' . $id);
            
            if ($response->successful()) {
                $apiResponse = $response->json();
                $product = $apiResponse['data'] ?? null;
                
                if (!$product) {
                    return redirect()->route('products.index')
                        ->with('error', 'Produk tidak ditemukan');
                }
                
                return view('products.show', compact('product'));
            } else {
                Log::error('API Detail Error: ' . $response->body());
                return redirect()->route('products.index')
                    ->with('error', 'Gagal mengambil detail produk. Status: ' . $response->status());
            }
        } catch (\Exception $e) {
            Log::error('Exception: ' . $e->getMessage());
            return redirect()->route('products.index')
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}