<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Form Pemesanan - iPhone Store</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
      href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap"
      rel="stylesheet"
    />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
  <style>
    .product-card {
      transition: all 0.3s ease;
      transform: translateY(0);
    }
    .product-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -6px rgba(0, 0, 0, 0.1);
    }
    .product-image {
      transition: transform 0.3s ease;
    }
    .product-card:hover .product-image {
      transform: scale(1.05);
    }
    .stock-low {
      color: #e53e3e;
      font-weight: 600;
    }
    .stock-available {
      color: #38a169;
    }
    .fade-in {
      animation: fadeIn 0.5s ease-in;
    }
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(10px); }
      to { opacity: 1; transform: translateY(0); }
    }
    .sidebar-sticky {
      position: sticky;
      top: 20px;
    }
    /* Mobile sidebar styles */
    .mobile-sidebar {
      position: fixed;
      top: 0;
      left: -100%;
      width: 80%;
      height: 100%;
      background: white;
      z-index: 1000;
      transition: left 0.3s ease;
      box-shadow: 2px 0 10px rgba(0,0,0,0.1);
      overflow-y: auto;
      padding: 20px;
      display: flex;
      flex-direction: column;
    }
    .mobile-sidebar.active {
      left: 0;
    }
    .overlay {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0,0,0,0.5);
      z-index: 999;
      display: none;
    }
    .overlay.active {
      display: block;
    }
    
    /* Banner Carousel Styles */
    .carousel-container {
      position: relative;
      overflow: hidden;
      border-radius: 12px;
    }
    
    .carousel-slide {
      display: none;
    }
    
    .carousel-slide.active {
      display: block;
    }
    
    .carousel-nav {
      position: absolute;
      top: 50%;
      transform: translateY(-50%);
      background: rgba(255, 255, 255, 0.7);
      border: none;
      width: 40px;
      height: 40px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      z-index: 10;
      transition: background 0.3s;
    }
    
    .carousel-nav:hover {
      background: rgba(255, 255, 255, 0.9);
    }
    
    .carousel-nav.prev {
      left: 15px;
    }
    
    .carousel-nav.next {
      right: 15px;
    }
    
    .carousel-indicators {
      position: absolute;
      bottom: 20px;
      left: 50%;
      transform: translateX(-50%);
      display: flex;
      gap: 8px;
    }
    
    .carousel-indicator {
      width: 12px;
      height: 12px;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.5);
      border: none;
      cursor: pointer;
    }
    
    .carousel-indicator.active {
      background: white;
    }
    
    /* Product card image gallery */
    .product-image-gallery {
      position: relative;
      overflow: hidden;
      height: 280px;
    }
    
    .product-image-container {
      display: flex;
      transition: transform 0.3s ease;
    }
    
    .product-image-item {
      min-width: 100%;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    
    .product-image-item img {
      max-height: 200px;
      width: auto;
      object-fit: contain;
    }
    
    .image-nav {
      position: absolute;
      top: 50%;
      transform: translateY(-50%);
      background: rgba(255, 255, 255, 0.7);
      border: none;
      width: 30px;
      height: 30px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      z-index: 10;
      transition: background 0.3s;
    }
    
    .image-nav:hover {
      background: rgba(255, 255, 255, 0.9);
    }
    
    .image-nav.prev {
      left: 10px;
    }
    
    .image-nav.next {
      right: 10px;
    }
    
    .image-indicators {
      position: absolute;
      bottom: 10px;
      left: 50%;
      transform: translateX(-50%);
      display: flex;
      gap: 5px;
    }
    
    .image-indicator {
      width: 8px;
      height: 8px;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.5);
      border: none;
      cursor: pointer;
    }
    
    .image-indicator.active {
      background: white;
    }
    
    .form-step {
      display: none;
    }
    
    .form-step.active {
      display: block;
    }
    
    .form-progress {
      height: 6px;
      border-radius: 3px;
      background-color: #e5e7eb;
      margin: 20px 0;
    }
    
    .form-progress-bar {
      height: 100%;
      border-radius: 3px;
      background-color: #3b82f6;
      transition: width 0.3s ease;
    }
    
    .summary-item {
      border-bottom: 1px solid #e5e7eb;
      padding-bottom: 10px;
      margin-bottom: 10px;
    }
    
    .summary-item:last-child {
      border-bottom: none;
      margin-bottom: 0;
      padding-bottom: 0;
    }
    
    .input-error {
      @apply border-red-500 text-red-600;
    }
  </style>
</head>

<body class="bg-gray-50 font-roboto text-gray-800 px-0">
  <!-- Overlay for mobile sidebar -->
  <div id="overlay" class="overlay"></div>

  <!-- Mobile Sidebar -->
  <aside id="mobile-sidebar" class="mobile-sidebar bg-white p-6 shadow-lg w-full max-w-sm flex flex-col">
      <div class="flex-shrink-0">
          <div class="flex justify-between items-center pb-4 mb-4 border-b border-gray-200">
              <h2 class="text-xl font-bold text-gray-800"><i class="fas fa-mobile-alt text-xl mr-2"></i>iPhone Store</h2>
              <button id="close-sidebar" class="text-gray-500 hover:text-gray-800 transition-colors" aria-label="Tutup sidebar">
                  <i class="fas fa-times text-2xl"></i>
              </button>
          </div>
      </div>

      <div class="flex-grow overflow-y-auto -mr-4 pr-4">
          <form action="{{ route('products.index') }}" method="get">
            <div class="relative mb-6">
                  <input 
                      type="text" 
                      name="search" 
                      placeholder="Cari produk..." 
                      class="w-full py-2 pl-4 pr-12 text-gray-800 bg-gray-50 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-shadow"
                      value="{{ request()->get('search', '') }}"
                  >
                  <button type="submit" class="absolute right-0 top-0 h-full px-4 text-gray-700 bg-gray-200 rounded-r-lg hover:bg-gray-300 transition-colors">
                      <i class="fas fa-search"></i>
                  </button>
              </div>
          </form>
          <nav class=" mb-3 space-y-2">
              <a href="{{ route('products.index') }}" class="flex items-center p-3 rounded-lg text-gray-700 hover:bg-gray-100 transition-all font-medium">
                  <i class="fas fa-home w-5 text-center mr-3"></i>Beranda
              </a>
              <a href="{{ route('products.list') }}" class="flex items-center p-3 rounded-lg text-gray-700 hover:bg-gray-100 transition-all font-medium">
                  <i class="fas fa-box-open w-5 text-center mr-3"></i>Produk
              </a>
          </nav>
      </div>
  </aside>

  <!-- Navbar -->
  <nav class=" text-gray-800 shadow-lg sticky top-0 z-50 w-full bg-white/50 backdrop-blur-xl">
    <div class="max-w-7xl mx-auto px-4 py-5">
      <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        
        <!-- Logo + Mobile Button -->
        <div class="flex items-center justify-between">
          <div class="flex items-center space-x-2">
            <i class="fas fa-mobile-alt text-xl"></i>
            <span class="font-bold text-lg">iPhone Store</span>
          </div>

          <!-- Mobile Toggle -->
          <div class="flex items-center space-x-4 md:hidden">
            <button id="mobile-menu-btn" class="text-gray-800 focus:outline-none">
              <i class="fas fa-bars text-xl"></i>
            </button>
          </div>
        </div>

        <!-- Menu Desktop -->
        <div class="hidden md:flex items-center space-x-6">
          <a href="{{ route('products.list') }}" class="hover:text-gray-600 transition font-medium">Beranda</a>
          <a href="{{ route('products.list') }}" class="hover:text-gray-600 transition font-medium">Produk</a>
        </div>
      </div>
    </div>
  </nav>

 <!-- Main Content -->
 <main class="max-w-7xl mx-auto px-4 py-8">
   <div class="flex flex-col lg:flex-row gap-8">
      <!-- Product Summary Section -->
      <div class="lg:w-2/5">
        <div class="bg-white rounded-xl shadow-lg p-6 sticky top-24">
          <h2 class="text-2xl font-bold text-gray-800 mb-6">Ringkasan Pesanan</h2>
          
          <div class="mb-6">
            <div class="flex items-center justify-center mb-4">
              @if($product->image)
              <img 
                src="{{ asset('storage/' . $product->image) }}" 
                alt="{{ $product->name }}" 
                class="h-40 w-40 object-contain rounded-lg"
              />
              @else
              <i class="fas fa-mobile-alt text-8xl text-gray-300"></i>
              @endif
            </div>
            
            <h3 class="text-xl font-bold text-gray-900 text-center">{{ $product->name }}</h3>
            
            <div class="mt-4 space-y-2">
              <div class="flex justify-between">
                <span class="text-gray-600">Harga:</span>
                <span class="font-semibold">Rp{{ number_format($product->price, 0, ',', '.') }}</span>
              </div>
              
              @if($product->ram)
              <div class="flex justify-between">
                <span class="text-gray-600">RAM:</span>
                <span class="font-semibold">{{ $product->ram }}</span>
              </div>
              @endif
              
              @if($product->memory)
              <div class="flex justify-between">
                <span class="text-gray-600">Memori:</span>
                <span class="font-semibold">{{ $product->memory }}</span>
              </div>
              @endif
              
              @if($product->color)
              <div class="flex justify-between">
                <span class="text-gray-600">Warna:</span>
                <span class="font-semibold">{{ $product->color }}</span>
              </div>
              @endif
              
              <div class="flex justify-between">
                <span class="text-gray-600">Stok Tersedia:</span>
                <span class="font-semibold {{ $product->stock <= 5 ? 'text-yellow-600' : 'text-green-600' }}">
                  {{ $product->stock }} unit
                </span>
              </div>
            </div>
          </div>
          
          <div class="border-t border-gray-200 pt-4">
            <div class="flex justify-between items-center mb-2">
              <span class="text-gray-600">Total Pembayaran:</span>
              <span id="total-price" class="text-xl font-bold text-green-600">Rp{{ number_format($product->price, 0, ',', '.') }}</span>
            </div>
            <p class="text-sm text-gray-500 text-center mt-3">Transfer ke rekening berikut:</p>
            <div class="bg-gray-100 p-3 rounded-lg mt-2">
              <p class="text-center text-sm font-medium">BANK BCA</p>
              <p class="text-center font-bold">1234567890</p>
              <p class="text-center text-sm">a/n PT. iPhone Store Indonesia</p>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Order Form Section -->
      <div class="lg:w-3/5">
        <div class="bg-white rounded-xl shadow-lg p-6">
          <div class="mb-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-2">Formulir Pemesanan</h2>
            <p class="text-gray-600">Silakan isi data diri Anda untuk menyelesaikan pesanan</p>
          </div>
          
          @if(session('success'))
            <div class="mb-4 p-4 rounded-lg bg-green-100 text-green-700">
              <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
            </div>
          @endif
          
          @if($errors->any())
            <div class="mb-4 p-4 rounded-lg bg-red-100 text-red-700">
              <i class="fas fa-exclamation-triangle mr-2"></i>
              <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
            </div>
          @endif
          
          <form method="post" id="order-form" action="{{ route('orders.index', $product->id_product) }}">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
              <div>
                <label for="buyer_name" class="block text-sm font-medium text-gray-700 mb-1">
                  Nama Lengkap <span class="text-red-500">*</span>
                </label>
                <input 
                  type="text" 
                  name="buyer_name" 
                  id="buyer_name" 
                  value="{{ old('buyer_name', auth()->user() ? auth()->user()->name : '') }}" 
                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-gray-800 focus:border-transparent transition"
                  required
                >
                @error('buyer_name')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>
              
              <div>
                <label for="buyer_phone" class="block text-sm font-medium text-gray-700 mb-1">
                  Nomor Telepon <span class="text-red-500">*</span>
                </label>
                <input 
                  type="tel" 
                  name="buyer_phone" 
                  id="buyer_phone" 
                  value="{{ old('buyer_phone') }}" 
                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-gray-800 focus:border-transparent transition"
                  required
                >
                @error('buyer_phone')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>
              
              <div>
                <label for="buyer_gender" class="block text-sm font-medium text-gray-700 mb-1">
                  Jenis Kelamin <span class="text-red-500">*</span>
                </label>
                <select 
                  name="buyer_gender" 
                  id="buyer_gender" 
                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-gray-800 focus:border-transparent transition"
                  required
                >
                  <option value="">Pilih Jenis Kelamin</option>
                  <option value="Male" {{ old('buyer_gender') == 'Male' ? 'selected' : '' }}>Laki-laki</option>
                  <option value="Female" {{ old('buyer_gender') == 'Female' ? 'selected' : '' }}>Perempuan</option>
                  <option value="Other" {{ old('buyer_gender') == 'Other' ? 'selected' : '' }}>Lainnya</option>
                </select>
                @error('buyer_gender')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>
              
              <div>
                <label for="buyer_birth" class="block text-sm font-medium text-gray-700 mb-1">
                  Tanggal Lahir <span class="text-red-500">*</span>
                </label>
                <input 
                  type="date" 
                  name="buyer_birth" 
                  id="buyer_birth" 
                  value="{{ old('buyer_birth') }}" 
                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-gray-800 focus:border-transparent transition"
                  required
                >
                @error('buyer_birth')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>
              
              <div class="md:col-span-2">
                <label for="address" class="block text-sm font-medium text-gray-700 mb-1">
                  Alamat Lengkap <span class="text-red-500">*</span>
                </label>
                <textarea 
                  name="address" 
                  id="address" 
                  rows="3" 
                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-gray-800 focus:border-transparent transition"
                  required
                >{{ old('address') }}</textarea>
                @error('address')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>
              
              <div class="md:col-span-2">
                <label for="quantity" class="block text-sm font-medium text-gray-700 mb-1">
                  Jumlah Pembelian <span class="text-red-500">*</span>
                </label>
                <div class="flex items-center gap-3">
                  <input 
                    type="number" 
                    name="quantity" 
                    id="quantity"
                    min="1" 
                    max="{{ $product->stock }}" 
                    value="1"
                    class="w-32 px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-gray-800 focus:border-transparent transition"
                    required
                  >
                  <span class="text-sm text-gray-500">Maks: {{ $product->stock }} unit</span>
                </div>
                @error('quantity')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>
            </div>
            
            <div class="flex justify-end">
              <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-semibold py-3 px-6 rounded-full transition">
                <i class="fas fa-check mr-2"></i>Simpan Pesanan
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
 </main>

  <!-- Footer -->
  <footer class="bg-gray-800 text-white py-10 mt-12">
    <div class="max-w-7xl mx-auto px-4">
      <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
        <div>
          <div class="flex items-center space-x-2 mb-4">
            <i class="fas fa-mobile-alt text-xl"></i>
            <span class="font-bold text-lg">iPhone Store</span>
          </div>
          <p class="text-sm text-gray-300">Toko online terpercaya menyediakan iPhone original dengan harga terbaik.</p>
        </div>
        
        <div>
          <h4 class="font-semibold mb-4 text-lg">Produk</h4>
          <ul class="space-y-2 text-sm text-gray-300">
            <li><a href="{{ route('products.index') }}" class="hover:text-white transition">iPhone Terbaru</a></li>
            <li><a href="{{ route('products.index') }}" class="hover:text-white transition">iPhone Bekas</a></li>
            <li><a href="{{ route('products.index') }}" class="hover:text-white transition">Aksesoris</a></li>
            <li><a href="{{ route('products.index') }}" class="hover:text-white transition">Promo</a></li>
          </ul>
        </div>
        
        <div>
          <h4 class="font-semibold mb-4 text-lg">Informasi</h4>
          <ul class="space-y-2 text-sm text-gray-300">
            <li><a href="#" class="hover:text-white transition">Tentang Kami</a></li>
            <li><a href="#" class="hover:text-white transition">Kontak</a></li>
            <li><a href="#" class="hover:text-white transition">Cara Pembelian</a></li>
            <li><a href="{{ route('orders.check') }}" class="hover:text-white transition">Cek Pesanan</a></li>
          </ul>
        </div>
        
        <div>
          <h4 class="font-semibold mb-4 text-lg">Hubungi Kami</h4>
          <div class="space-y-3">
            <div class="flex items-center">
              <i class="fas fa-phone mr-3 text-green-400"></i>
              <span class="text-sm">(021) 1234-5678</span>
            </div>
            <div class="flex items-center">
              <i class="fas fa-envelope mr-3 text-green-400"></i>
              <span class="text-sm">info@iPhone Store.com</span>
            </div>
            <div class="flex space-x-4 mt-4">
              <a href="#" class="w-10 h-10 bg-white/10 rounded-full flex items-center justify-center hover:bg-white/20 transition">
                <i class="fab fa-whatsapp"></i>
              </a>
              <a href="#" class="w-10 h-10 bg-white/10 rounded-full flex items-center justify-center hover:bg-white/20 transition">
                <i class="fab fa-telegram"></i>
              </a>
              <a href="#" class="w-10 h-10 bg-white/10 rounded-full flex items-center justify-center hover:bg-white/20 transition">
                <i class="fab fa-instagram"></i>
              </a>
            </div>
          </div>
        </div>
      </div>
      
      <div class="border-t border-gray-700 mt-8 pt-6 text-center text-sm text-gray-400">
        <p>&copy; 2025 iPhone Store. Semua hak dilindungi.</p>
      </div>
    </div>
  </footer>

  <!-- WhatsApp Floating Button -->
  <a href="https://wa.me/6281234567890" target="_blank" class="fixed bottom-6 right-6 bg-green-600 hover:bg-green-700 rounded-full p-4 shadow-lg z-50 transition-all transform hover:scale-110">
    <i class="fab fa-whatsapp text-white text-xl"></i>
  </a>

  <script>
    // Mobile sidebar toggle
    document.getElementById('mobile-menu-btn').addEventListener('click', function() {
      const sidebar = document.getElementById('mobile-sidebar');
      const overlay = document.getElementById('overlay');
      sidebar.classList.add('active');
      overlay.classList.add('active');
      document.body.style.overflow = 'hidden'; // Prevent background scrolling
    });

    document.getElementById('close-sidebar').addEventListener('click', function() {
      const sidebar = document.getElementById('mobile-sidebar');
      const overlay = document.getElementById('overlay');
      sidebar.classList.remove('active');
      overlay.classList.remove('active');
      document.body.style.overflow = ''; // Re-enable scrolling
    });

    document.getElementById('overlay').addEventListener('click', function() {
      const sidebar = document.getElementById('mobile-sidebar');
      const overlay = document.getElementById('overlay');
      sidebar.classList.remove('active');
      overlay.classList.remove('active');
      document.body.style.overflow = ''; // Re-enable scrolling
    });

    // Calculate and display total price
    document.addEventListener('DOMContentLoaded', function() {
      const price = {{ $product->price }};
      const quantityInput = document.getElementById('quantity');
      const totalPrice = document.getElementById('total-price');
      
      function updateTotalPrice() {
        const qty = parseInt(quantityInput.value) || 1;
        const total = price * qty;
        totalPrice.textContent = `Rp${total.toLocaleString('id-ID')}`;
      }
      
      quantityInput.addEventListener('input', updateTotalPrice);
      updateTotalPrice();
      
      // Validate quantity on input
      quantityInput.addEventListener('input', function() {
        const max = parseInt(this.max);
        const value = parseInt(this.value);
        
        if (value > max) {
          this.value = max;
        } else if (value < 1) {
          this.value = 1;
        }
        
        updateTotalPrice();
      });
    });

    // Add smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
          target.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
          });
        }
      });
    });
  </script>
</body>
</html>