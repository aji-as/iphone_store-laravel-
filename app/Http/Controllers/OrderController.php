<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index(int $productId): View
        {
            $product = Product::findOrFail($productId);
            return view('orders.index', ['product' => $product]);
        }
    
    public function store(int $productId): RedirectResponse
{
    $product = Product::findOrFail($productId);

    $request = request()->validate([
        'buyer_name'   => 'required|string|max:100',
        'buyer_phone'  => 'required|string|max:20',
        'buyer_gender' => 'required|in:Male,Female,Other',
        'buyer_birth'  => 'required|date',
        'address'      => 'required|string',
        'quantity'     => "required|integer|min:1|max:{$product->stock}"
    ]);

    if ($request['quantity'] > $product->stock) {
        return back()->withErrors([
            'quantity' => "Maaf, stok hanya tersedia {$product->stock} unit"
        ])->withInput();
    }

    $orderId = Order::generateOrderId();
    $totalPrice = $product->price * $request['quantity'];

    Order::create([
        'order_id'    => $orderId,
        'product_id'  => $product->id_product,
        'buyer_name'  => $request['buyer_name'],
        'buyer_phone' => $request['buyer_phone'],
        'buyer_gender'=> $request['buyer_gender'],
        'buyer_birth' => $request['buyer_birth'],
        'address'     => $request['address'],
        'quantity'    => $request['quantity'],
        'total_price' => $totalPrice,
        'status'      => 'Pending'
    ]);

    return redirect()->route('products.index')
        ->with('success', "Pesanan berhasil dibuat! Total: Rp" . number_format($totalPrice, 0, ',', '.'));
}


    public function checkOrder(): View
    {
        // Get all orders
        $orders = Order::with('product')->orderBy('created_at', 'desc')->get();
        
        // Handle search query
        $searchQuery = request()->get('search', '');
        if ($searchQuery !== '') {
            $orders = Order::with('product')
                ->where('order_id', 'like', "%{$searchQuery}%")
                ->orderBy('created_at', 'desc')
                ->get();
        }
        
        return view('orders.check', [
            'orders' => $orders,
            'searchQuery' => $searchQuery
        ]);
    }
}
