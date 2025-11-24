<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;

class Order extends Model
{
    protected $table = 'orders';
    protected $fillable = [
        'order_id',
        'product_id',
        'buyer_name',
        'buyer_phone',
        'buyer_gender',
        'buyer_birth',
        'address',
        'quantity',
        'total_price',
        'status',
        'proof_image',
    ];

    protected $casts = [
        'buyer_birth' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'total_price' => 'decimal:2',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    protected static function boot(): void
    {
        parent::boot();

        static::saving(function ($order) {
            // Calculate total price before saving
            $order->total_price = $order->product->price * $order->quantity;

            // Update product stock if status is Paid or Done
            if (in_array($order->status, ['Paid', 'Done'])) {
                $product = $order->product;
                if ($product->stock >= $order->quantity) {
                    $product->stock -= $order->quantity;
                    $product->sold += $order->quantity;
                    $product->save();
                } else {
                    throw new \Exception("Stok produk tidak cukup!");
                }
            }
        });
    }

    public static function generateOrderId(): string
    {
        $todayStr = now()->format('Ymd');
        
        $lastOrder = self::whereDate('created_at', now()->toDateString())
            ->orderBy('id', 'desc')
            ->first();
        
        if ($lastOrder) {
            try {
                $lastNumber = (int) substr($lastOrder->order_id, -3);
            } catch (\Exception $e) {
                $lastNumber = 0;
            }
        } else {
            $lastNumber = 0;
        }
        
        $newNumber = $lastNumber + 1;
        
        return sprintf('ORD%s-%03d', $todayStr, $newNumber);
    }
}
