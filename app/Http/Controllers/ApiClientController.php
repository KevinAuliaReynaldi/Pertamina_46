<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ApiClientController extends Controller
{
    private $apiBaseUrl;
    private $apiKey;

    public function __construct()
    {
        $this->apiBaseUrl = env('API_BASE_URL', 'http://localhost:8000/api');
        $this->apiKey = env('API_KEY', 'KP46APISECRET2024KEVIN12345');
    }

    /**
     * Display all products from API
     */
    public function index()
    {
        try {
            // Request ke API dengan Authorization header
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Accept' => 'application/json',
            ])->get($this->apiBaseUrl . '/be-products');

            if ($response->successful()) {
                $products = $response->json()['data'];
                
                return view('api.products', compact('products'));
            } else {
                Log::error('API Error: ' . $response->body());
                return view('api.error', [
                    'message' => 'Failed to fetch products from API',
                    'error' => $response->json()
                ]);
            }

        } catch (\Exception $e) {
            Log::error('API Connection Error: ' . $e->getMessage());
            return view('api.error', [
                'message' => 'Cannot connect to API server',
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Display single product from API
     */
    public function show($id)
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Accept' => 'application/json',
            ])->get($this->apiBaseUrl . '/be-products/' . $id);

            if ($response->successful()) {
                $product = $response->json()['data'];
                return view('api.product-detail', compact('product'));
            } else {
                return view('api.error', [
                    'message' => 'Product not found',
                    'error' => $response->json()
                ]);
            }

        } catch (\Exception $e) {
            return view('api.error', [
                'message' => 'Cannot connect to API server',
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Show form to create new product
     */
    public function create()
    {
        return view('api.product-create');
    }

    /**
     * Store new product to API
     */
    public function store(Request $request)
    {
        $request->validate([
            'Name' => 'required|string|max:255',
            'Description' => 'nullable|string',
            'Price' => 'required|numeric|min:0',
            'Stock' => 'required|integer|min:0',
        ]);

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
            ])->post($this->apiBaseUrl . '/be-products', [
                'Name' => $request->Name,
                'Description' => $request->Description,
                'Price' => $request->Price,
                'Stock' => $request->Stock,
            ]);

            if ($response->successful()) {
                return redirect()->route('api.products.index')
                    ->with('success', 'Product created successfully via API!');
            } else {
                return back()->withInput()->with('error', 
                    'Failed to create product: ' . json_encode($response->json()));
            }

        } catch (\Exception $e) {
            return back()->withInput()->with('error', 
                'API Error: ' . $e->getMessage());
        }
    }

    /**
     * Show form to edit product
     */
    public function edit($id)
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Accept' => 'application/json',
            ])->get($this->apiBaseUrl . '/be-products/' . $id);

            if ($response->successful()) {
                $product = $response->json()['data'];
                return view('api.product-edit', compact('product'));
            } else {
                return redirect()->route('api.products.index')
                    ->with('error', 'Product not found');
            }

        } catch (\Exception $e) {
            return redirect()->route('api.products.index')
                ->with('error', 'Cannot connect to API server');
        }
    }

    /**
     * Update product via API
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'Name' => 'required|string|max:255',
            'Description' => 'nullable|string',
            'Price' => 'required|numeric|min:0',
            'Stock' => 'required|integer|min:0',
        ]);

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
            ])->put($this->apiBaseUrl . '/be-products/' . $id, [
                'Name' => $request->Name,
                'Description' => $request->Description,
                'Price' => $request->Price,
                'Stock' => $request->Stock,
            ]);

            if ($response->successful()) {
                return redirect()->route('api.products.index')
                    ->with('success', 'Product updated successfully via API!');
            } else {
                return back()->withInput()->with('error', 
                    'Failed to update product: ' . json_encode($response->json()));
            }

        } catch (\Exception $e) {
            return back()->withInput()->with('error', 
                'API Error: ' . $e->getMessage());
        }
    }

    /**
     * Delete product via API
     */
    public function destroy($id)
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Accept' => 'application/json',
            ])->delete($this->apiBaseUrl . '/be-products/' . $id);

            if ($response->successful()) {
                return redirect()->route('api.products.index')
                    ->with('success', 'Product deleted successfully via API!');
            } else {
                return redirect()->route('api.products.index')
                    ->with('error', 'Failed to delete product: ' . json_encode($response->json()));
            }

        } catch (\Exception $e) {
            return redirect()->route('api.products.index')
                ->with('error', 'API Error: ' . $e->getMessage());
        }
    }

    /**
     * Test API connection
     */
    public function testConnection()
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Accept' => 'application/json',
            ])->get($this->apiBaseUrl . '/test');

            return response()->json([
                'success' => $response->successful(),
                'status' => $response->status(),
                'data' => $response->json(),
                'api_key_used' => substr($this->apiKey, 0, 10) . '...'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'API Connection Failed',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}