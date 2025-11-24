@extends('layouts.app')

@section('content')
<div class="px-8 py-8">
  <!-- Breadcrumb -->
  <nav class="flex mb-6" aria-label="Breadcrumb">
    <ol class="inline-flex items-center space-x-1 md:space-x-3">
      <li class="inline-flex items-center">
        <a href="{{ route('products.index') }}" class="text-sm text-gray-700 hover:text-gray-900 transition"
          >Beranda</a
        >
      </li>
      <li aria-current="page">
        <div class="flex items-center">
          <span class="text-gray-500 mx-2">/</span>
          <span class="text-sm font-medium text-gray-900"
            >Cek Pesanan</span
          >
        </div>
      </li>
    </ol>
  </nav>

  <div class="max-w-6xl mx-auto">
    <h1 class="text-2xl md:text-3xl font-bold text-gray-900 mb-6">Cek Status Pesanan</h1>
    
    <!-- Search Form -->
    <div class="mb-8">
      <form method="GET" action="{{ route('orders.check') }}" class="max-w-2xl mx-auto">
        <div class="relative">
          <input 
            type="text" 
            name="search" 
            placeholder="Masukkan ID Pesanan..." 
            class="w-full py-3 pl-5 pr-12 text-gray-800 bg-white border border-gray-300 rounded-full focus:outline-none focus:ring-2 focus:ring-gray-800 focus:border-transparent shadow-md"
            value="{{ $searchQuery }}"
          >
          <button type="submit" class="absolute right-0 top-0 h-full px-6 text-white bg-gray-800 rounded-r-full hover:bg-gray-900 transition-colors">
            <i class="fas fa-search"></i>
          </button>
        </div>
      </form>
    </div>

    <!-- Orders List -->
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
      @if($orders->count() > 0)
      <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                ID Pesanan
              </th>
              <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                Produk
              </th>
              <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                Nama Pembeli
              </th>
              <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                Jumlah
              </th>
              <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                Total Harga
              </th>
              <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                Status
              </th>
              <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                Tanggal
              </th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            @foreach($orders as $order)
            <tr>
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm font-medium text-blue-600">#{{ $order->order_id }}</div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm text-gray-900 max-w-xs truncate">{{ $order->product->name }}</div>
                <div class="text-sm text-gray-500">{{ $order->product->ram }}/{{ $order->product->memory }}</div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm text-gray-900">{{ $order->buyer_name }}</div>
                <div class="text-sm text-gray-500">{{ $order->buyer_phone }}</div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                {{ $order->quantity }}
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                Rp {{ number_format($order->total_price, 0, ',', '.') }}
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                  @if($order->status == 'Pending') bg-yellow-100 text-yellow-800
                  @elseif($order->status == 'Paid') bg-green-100 text-green-800
                  @elseif($order->status == 'Shipped') bg-blue-100 text-blue-800
                  @elseif($order->status == 'Done') bg-purple-100 text-purple-800
                  @else bg-red-100 text-red-800 @endif">
                  {{ $order->status }}
                </span>
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                {{ $order->created_at->format('d M Y') }}
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      @else
      <div class="text-center py-12">
        <i class="fas fa-receipt text-5xl text-gray-300 mb-4"></i>
        <h3 class="text-xl font-medium text-gray-900 mb-2">Tidak Ada Pesanan</h3>
        <p class="text-gray-500 mb-6">Tidak ditemukan pesanan dengan ID yang Anda cari.</p>
        <a href="{{ route('products.index') }}" class="inline-block bg-gray-800 hover:bg-gray-900 text-white font-medium py-2 px-6 rounded-full transition-colors">
          Cari Produk
        </a>
      </div>
      @endif
    </div>
  </div>
</div>
@endsection