@extends('layouts.app')

@section('content')
<div class="px-8">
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
            >Produk</span
          >
        </div>
      </li>
    </ol>
  </nav>

  <!-- Search Section -->
  <div class="mb-8">
    <form method="GET" action="{{ route('products.list') }}" class="max-w-2xl mx-auto">
      <div class="relative">
        <input 
          type="text" 
          name="search" 
          placeholder="Cari produk..." 
          class="w-full py-3 pl-5 pr-12 text-gray-800 bg-white border border-gray-300 rounded-full focus:outline-none focus:ring-2 focus:ring-gray-800 focus:border-transparent shadow-md"
          value="{{ request()->get('search', '') }}"
        >
        <button type="submit" class="absolute right-0 top-0 h-full px-6 text-white bg-gray-800 rounded-r-full hover:bg-gray-900 transition-colors">
          <i class="fas fa-search"></i>
        </button>
      </div>
    </form>
  </div>

  <!-- Products Grid -->
  <section class="py-8">
    <div class="max-w-7xl mx-auto">
      <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-8">Daftar Produk</h2>
      
      <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @forelse($products as $product)
        <div class="product-card bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300">
          <!-- Product Image -->
          <div class="relative h-56 flex items-center justify-center bg-gray-50 p-4">
            @if($product->image)
              <img 
                src="{{ asset('storage/' . $product->image) }}" 
                alt="{{ $product->name }}" 
                class="product-image w-full h-40 object-contain transition-transform duration-300"
              >
            @else
              <i class="fas fa-mobile-alt text-6xl text-gray-300"></i>
            @endif
            
            <div class="absolute top-3 right-3 bg-red-100 text-red-800 text-xs font-semibold px-2 py-1 rounded-full stock-badge
              @if($product->stock <= 5 && $product->stock > 0) stock-low @elseif($product->stock > 5) stock-available @endif">
              @if($product->stock <= 5 && $product->stock > 0)
                Low: {{ $product->stock }}
              @elseif($product->stock == 0)
                Habis
              @else
                {{ $product->stock }}
              @endif
            </div>
          </div>
          
          <!-- Product Info -->
          <div class="p-4">
            <h3 class="font-bold text-lg text-gray-900 mb-1">{{ $product->name }}</h3>
            
            <div class="text-sm text-gray-600 mb-2">
              <span>{{ $product->ram }} / {{ $product->memory }}</span>
              @if($product->color)
                <span class="ml-2">- {{ $product->color }}</span>
              @endif
            </div>
            
            <div class="flex justify-between items-center mt-4">
              <span class="text-xl font-bold text-gray-800">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
              
              <div class="flex space-x-2">
                <a 
                  href="{{ route('products.detail', $product->id_product) }}" 
                  class="bg-gray-800 hover:bg-gray-900 text-white px-3 py-1 rounded-full text-sm transition-colors"
                >
                  Detail
                </a>
                @if($product->stock > 0)
                <form action="{{ route('orders.index', $product->id_product) }}" method="post" class="inline">
                  @csrf
                  <button 
                    type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded-full text-sm transition-colors"
                  >
                    Beli
                  </button>
                </form>
                @else
                <span class="bg-gray-300 text-gray-700 px-3 py-1 rounded-full text-sm">Habis</span>
                @endif
              </div>
            </div>
          </div>
        </div>
        @empty
        <div class="col-span-full text-center py-12">
          <i class="fas fa-box-open text-6xl text-gray-300 mb-4"></i>
          <h3 class="text-xl font-medium text-gray-900 mb-2">Produk Tidak Ditemukan</h3>
          <p class="text-gray-500">Tidak ada produk yang sesuai dengan pencarian Anda.</p>
          <a href="{{ route('products.index') }}" class="inline-block mt-4 text-blue-600 hover:text-blue-800 font-medium">
            Kembali ke Beranda
          </a>
        </div>
        @endforelse
      </div>
    </div>
  </section>
</div>
@endsection