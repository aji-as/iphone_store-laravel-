@extends('dashboard.layout')

@section('title', $title)
@section('header_title', 'Dashboard')

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Order Summary Cards -->
    <div class="grid grid-cols-1 gap-4 mb-6 sm:grid-cols-2 lg:grid-cols-5">
      <div class="flex items-center p-4 bg-white rounded-xl shadow-md transition-all duration-300 hover:shadow-lg">
        <div class="p-3 mr-4 text-orange-500 bg-orange-100 rounded-full">
          <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
            <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 10a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1v-6zM14 9a1 1 0 00-1 1v6a1 1 0 001 1h2a1 1 0 001-1v-6a1 1 0 00-1-1h-2z"></path>
          </svg>
        </div>
        <div>
          <p class="mb-1 text-sm font-medium text-gray-600">Total Orders</p>
          <p class="text-xl font-bold text-gray-700">{{ $orders->count() }}</p>
        </div>
      </div>
      <div class="flex items-center p-4 bg-white rounded-xl shadow-md transition-all duration-300 hover:shadow-lg">
        <div class="p-3 mr-4 text-blue-500 bg-blue-100 rounded-full">
          <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
          </svg>
        </div>
        <div>
          <p class="mb-1 text-sm font-medium text-gray-600">Pending</p>
          <p class="text-xl font-bold text-gray-700">{{ $pendingOrdersCount }}</p>
        </div>
      </div>
      <div class="flex items-center p-4 bg-white rounded-xl shadow-md transition-all duration-300 hover:shadow-lg">
        <div class="p-3 mr-4 text-green-500 bg-green-100 rounded-full">
          <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
          </svg>
        </div>
        <div>
          <p class="mb-1 text-sm font-medium text-gray-600">Paid</p>
          <p class="text-xl font-bold text-gray-700">{{ $paidOrdersCount }}</p>
        </div>
      </div>
      <div class="flex items-center p-4 bg-white rounded-xl shadow-md transition-all duration-300 hover:shadow-lg">
        <div class="p-3 mr-4 text-yellow-500 bg-yellow-100 rounded-full">
          <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
            <path d="M5.5 16a3.5 3.5 0 01-.369-6.98 4 4 0 117.753-1.977A4.5 4.5 0 1113.5 16h-8z"></path>
          </svg>
        </div>
        <div>
          <p class="mb-1 text-sm font-medium text-gray-600">Shipped</p>
          <p class="text-xl font-bold text-gray-700">{{ $shippedOrdersCount }}</p>
        </div>
      </div>
      <div class="flex items-center p-4 bg-white rounded-xl shadow-md transition-all duration-300 hover:shadow-lg">
        <div class="p-3 mr-4 text-purple-500 bg-purple-100 rounded-full">
          <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
            <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
          </svg>
        </div>
        <div>
          <p class="mb-1 text-sm font-medium text-gray-600">Done</p>
          <p class="text-xl font-bold text-gray-700">{{ $doneOrdersCount }}</p>
        </div>
      </div>
    </div>

    <!-- Orders Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID Pesanan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Produk</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Pembeli</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Harga</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($orders as $order)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            <div class="font-medium text-blue-600">#{{ $order->order_id }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm font-medium max-w-[120px] truncate sm:max-w-[150px] md:max-w-none" title="{{ $order->product->name }}">{{ $order->product->name }}</div>
                            <div class="text-xs text-gray-500">{{ $order->product->memory ?? '-' }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm font-medium">{{ $order->buyer_name }}</div>
                            <div class="text-sm text-gray-500">{{ $order->buyer_phone }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $order->quantity }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                @if($order->status == 'Pending') text-orange-700 bg-orange-100
                                @elseif($order->status == 'Paid') text-green-700 bg-green-100
                                @elseif($order->status == 'Shipped') text-yellow-700 bg-yellow-100
                                @elseif($order->status == 'Done') text-blue-700 bg-blue-100
                                @elseif($order->status == 'Canceled') text-red-700 bg-red-100
                                @else text-gray-700 bg-gray-100 @endif">
                                {{ $order->status }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $order->created_at->format('d M Y') }}</td>
                        <td>
                            <form action="{{ route('dashboard.send-order', $order->order_id) }}" method="post">
                                @csrf
                                @if($order->status == 'Shipped')
                                    <button class="flex items-center gap-2 rounded-full px-4 py-2 bg-red-700 text-white text-sm font-medium shadow-sm hover:bg-red-600 transition-all duration-200">
                                        Batal Kirim
                                    </button>
                                @elseif($order->status == 'Done')
                                    <p class="flex items-center gap-2 rounded-full px-4 py-2 bg-green-700 w-fit text-white text-sm font-medium">
                                        Selesai
                                    </p>
                                @else
                                    <button class="flex items-center gap-2 rounded-full px-4 py-2 bg-blue-700 text-white text-sm font-medium shadow-sm hover:bg-blue-600 transition-all duration-200">
                                        Kirim Pesanan
                                    </button>
                                @endif
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-6 py-8 text-center text-gray-500">
                            <div class="flex flex-col items-center justify-center">
                                <svg class="w-16 h-16 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                                </svg>
                                <p class="text-lg font-medium">Tidak ada pesanan</p>
                                <p class="text-sm mt-2">Belum ada pesanan yang tercatat dalam sistem</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection