<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(): View
    {
        $orders = Order::orderBy('created_at', 'desc')->get();
        $pendingOrdersCount = $orders->where('status', 'Pending')->count();
        $paidOrdersCount = $orders->where('status', 'Paid')->count();
        $shippedOrdersCount = $orders->where('status', 'Shipped')->count();
        $doneOrdersCount = $orders->where('status', 'Done')->count();
        $canceledOrdersCount = $orders->where('status', 'Canceled')->count();
        
        return view('dashboard.index', [
            'title' => 'dashboard',
            'orders' => $orders,
            'pendingOrdersCount' => $pendingOrdersCount,
            'paidOrdersCount' => $paidOrdersCount,
            'shippedOrdersCount' => $shippedOrdersCount,
            'doneOrdersCount' => $doneOrdersCount,
            'canceledOrdersCount' => $canceledOrdersCount,
        ]);
    }

    public function dataSales(): View
    {
        return view('dashboard.data-sales', [
            'title' => 'data penjualan'
        ]);
    }

    public function productList(): View
    {
        $items = Product::all();
        
        return view('dashboard.product-list', [
            'items' => $items,
            'title' => 'daftar product'
        ]);
    }

    public function addProduct(): View
    {
        return view('dashboard.add-product', [
            'title' => 'tambah produk'
        ]);
    }

    public function storeProduct(StoreProductRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        
        // Handle image upload if present
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('produk', 'public');
            $validated['image'] = $imagePath;
        }
        
        Product::create($validated);
        
        return redirect()->route('dashboard.product-list')
            ->with('success', 'Produk berhasil ditambahkan!');
    }

    public function deleteProduct(int $id): RedirectResponse
    {
        $product = Product::findOrFail($id);
        $product->delete();
        
        return redirect()->route('dashboard.product-list')
            ->with('success', 'Produk berhasil dihapus!');
    }

    public function editProduct(int $id): View
    {
        $product = Product::findOrFail($id);
        
        return view('dashboard.edit-product', [
            'title' => 'edit product',
            'product' => $product
        ]);
    }

    public function updateProduct(StoreProductRequest $request, int $id): RedirectResponse
    {
        $product = Product::findOrFail($id);
        $validated = $request->validated();
        
        // Handle image upload if present
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('produk', 'public');
            $validated['image'] = $imagePath;
        }
        
        $product->update($validated);
        
        return redirect()->route('dashboard.product-list')
            ->with('success', 'Produk berhasil diupdate!');
    }

    public function sendOrder(string $orderId): RedirectResponse
    {
        if (request()->isMethod('post')) {
            $order = Order::where('order_id', $orderId)->firstOrFail();
            if ($order->status === "Paid") {
                $order->update(['status' => 'Shipped']);
            } else {
                $order->update(['status' => 'Paid']);
            }
        }
        
        return redirect()->route('dashboard.index');
    }
}
