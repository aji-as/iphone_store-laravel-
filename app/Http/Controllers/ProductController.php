<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        $products = Product::query();
        
        // Handle search functionality
        if (request()->has('search') && request('search') !== '') {
            $search = request('search');
            $products = $products->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%");
            });
        }
        
        $products = $products->get();
        
        return view('products.index', [
            'products' => $products,
            'searchQuery' => request()->get('search', '')
        ]);
    }
    
    public function detail(int $id): View
    {
        $product = Product::findOrFail($id);
        
        // Get related products
        $relatedProducts = Product::where(function ($query) use ($product) {
            if (!empty($product->name)) {
                $firstWord = explode(' ', $product->name)[0];
                $query->where('name', 'like', "%{$firstWord}%");
            }
            if ($product->ram) {
                $query->orWhere('ram', $product->ram);
            }
            if ($product->memory) {
                $query->orWhere('memory', $product->memory);
            }
        })
        ->where('id_product', '!=', $product->id_product)
        ->limit(8)
        ->get();
        
        return view('products.detail', [
            'product' => $product,
            'products' => $relatedProducts
        ]);
    }
   
    public function list(): View
    {
        $products = Product::query();
        
        // Handle search functionality
        if (request()->has('search') && request('search') !== '') {
            $search = request('search');
            $products = $products->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%");
            });
        }
        
        $products = $products->get();
        
        return view('products.list', [
            'products' => $products,
            'searchQuery' => request()->get('search', '')
        ]);
    }
}
