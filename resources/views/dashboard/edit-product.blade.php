@extends('dashboard.layout')

@section('title', 'Edit Produk')
@section('header_title', 'Edit Produk')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex flex-col md:flex-row justify-between items-center gap-4 my-6 w-full">
        <div class="w-full md:w-auto">
            <h1 class="text-xl md:text-2xl font-bold text-gray-800">Edit Produk</h1>
        </div>
        
        <a href="{{ route('dashboard.product-list') }}" class="inline-flex items-center justify-center rounded-lg gap-2 px-5 py-2.5 bg-white text-gray-700 font-semibold text-sm shadow-md border border-gray-300 transition-all duration-300 hover:bg-gray-100 focus:ring-2 focus:ring-offset-2 focus:ring-gray-800 w-full md:w-auto">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
            </svg>
            <span>Kembali</span>
        </a>
    </div>

    <form method="post" action="{{ route('dashboard.update-product', $product->id_product) }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg">
                <strong class="font-bold">Oops!</strong>
                <span class="block sm:inline">Ada masalah dengan data yang Anda kirim.</span>
                <ul class="mt-2 list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        
        <!-- form informasi dasar -->
        <div class="bg-white shadow-lg rounded-xl overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-300 bg-gray-100">
                <h3 class="text-lg font-semibold text-gray-800">Informasi Dasar Produk</h3>
            </div>
            
            <div class="p-6">
                <div class="flex flex-col md:flex-row md:flex-wrap justify-between gap-x-6 gap-y-5">
                    <!-- form nama product -->
                    <div class="w-full md:w-1/2">
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
                            Nama Produk <span class="text-red-500">*</span>
                        </label>
                        <div class="mt-1">
                            <input 
                                type="text" 
                                name="name" 
                                id="name"
                                value="{{ old('name', $product->name) }}"
                                class="w-full px-4 py-2.5 text-sm text-gray-900 placeholder-gray-500 bg-white border border-gray-300 rounded-lg focus:ring-gray-800 focus:border-gray-800 transition-all duration-300"
                                placeholder="Masukkan nama produk"
                            >
                            @error('name')
                                <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- form harga product -->
                    <div class="w-full md:w-1/2">
                        <label for="price" class="block text-sm font-medium text-gray-700 mb-1">
                            Harga <span class="text-red-500">*</span>
                        </label>
                        <div class="mt-1">
                            <input 
                                type="number" 
                                name="price" 
                                id="price"
                                value="{{ old('price', $product->price) }}"
                                class="w-full px-4 py-2.5 text-sm text-gray-900 placeholder-gray-500 bg-white border border-gray-300 rounded-lg focus:ring-gray-800 focus:border-gray-800 transition-all duration-300"
                                placeholder="0"
                                step="0.01"
                            >
                            @error('price')
                                <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- form stok product -->
                    <div class="w-full md:w-1/2">
                        <label for="stock" class="block text-sm font-medium text-gray-700 mb-1">
                            Stok <span class="text-red-500">*</span>
                        </label>
                        <div class="mt-1">
                            <input 
                                type="number" 
                                name="stock" 
                                id="stock"
                                value="{{ old('stock', $product->stock) }}"
                                class="w-full px-4 py-2.5 text-sm text-gray-900 placeholder-gray-500 bg-white border border-gray-300 rounded-lg focus:ring-gray-800 focus:border-gray-800 transition-all duration-300"
                                placeholder="0"
                                min="0"
                            >
                            @error('stock')
                                <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- form deskripsi product -->
                <div class="mt-5">
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-1">
                        Deskripsi
                    </label>
                    <div class="mt-1">
                        <textarea 
                            name="description" 
                            id="description"
                            rows="6"
                            class="w-full px-4 py-2.5 text-sm text-gray-900 placeholder-gray-500 bg-white border border-gray-300 rounded-lg focus:ring-gray-800 focus:border-gray-800 transition-all duration-300"
                            placeholder="Jelaskan spesifikasi, keunggulan, dan fitur utama produk..."
                        >{{ old('description', $product->description) }}</textarea>
                        @error('description')
                            <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
        </div>
        <!-- form description product end -->

        <!-- form memory & warna -->
        <div class="bg-white shadow-lg rounded-xl overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-300 bg-gray-100">
                <h3 class="text-lg font-semibold text-gray-800">Memory & Warna</h3>
            </div>
            
            <div class="p-6">
                <div class="flex flex-col md:flex-row justify-between gap-x-20 gap-y-6">
                    <!-- form ram -->
                    <div class="w-full md:w-1/3">
                        <label for="ram" class="block text-sm font-medium text-gray-700 mb-1">
                            RAM
                        </label>
                        <div class="mt-1">
                            <input 
                                type="text" 
                                name="ram" 
                                id="ram"
                                value="{{ old('ram', $product->ram) }}"
                                class="w-full px-4 py-2.5 text-sm text-gray-900 placeholder-gray-500 bg-white border border-gray-300 rounded-lg focus:ring-gray-800 focus:border-gray-800 transition-all duration-300"
                                placeholder="8GB"
                            >
                            @error('ram')
                                <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    
                    <!-- form memory -->
                    <div class="w-full md:w-1/3">
                        <label for="memory" class="block text-sm font-medium text-gray-700 mb-1">
                            Memory
                        </label>
                        <div class="mt-1">
                            <input 
                                type="text" 
                                name="memory" 
                                id="memory"
                                value="{{ old('memory', $product->memory) }}"
                                class="w-full px-4 py-2.5 text-sm text-gray-900 placeholder-gray-500 bg-white border border-gray-300 rounded-lg focus:ring-gray-800 focus:border-gray-800 transition-all duration-300"
                                placeholder="128GB"
                            >
                            @error('memory')
                                <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    
                    <!-- form warna -->
                    <div class="w-full md:w-1/3">
                        <label for="color" class="block text-sm font-medium text-gray-700 mb-1">
                            Warna
                        </label>
                        <div class="mt-1">
                            <input 
                                type="text" 
                                name="color" 
                                id="color"
                                value="{{ old('color', $product->color) }}"
                                class="w-full px-4 py-2.5 text-sm text-gray-900 placeholder-gray-500 bg-white border border-gray-300 rounded-lg focus:ring-gray-800 focus:border-gray-800 transition-all duration-300"
                                placeholder="Black"
                            >
                            @error('color')
                                <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- form memory & warna end -->

        <!-- form image -->
        <div class="bg-white shadow-lg rounded-xl overflow-hidden">
            <!-- Header -->
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800">Gambar Produk</h3>
            </div>

            <div class="p-6">
                <label for="image" class="block text-sm font-medium text-gray-700 mb-2">
                    Gambar Produk
                </label>

                <!-- Current image preview -->
                @if($product->image)
                    <div class="mb-4">
                        <p class="text-sm text-gray-600 mb-2">Gambar saat ini:</p>
                        <img src="{{ asset('storage/' . $product->image) }}" alt="Current product image" class="w-32 h-32 object-contain border border-gray-200 rounded">
                    </div>
                @endif

                <!-- New image upload -->
                <div class="mt-2 flex justify-center items-center w-full h-48 border-2 border-gray-300 border-dashed rounded-lg bg-gray-50 overflow-hidden relative">
                    <div id="image-preview" class="text-center hidden">
                        <img id="preview-img" src="" class="h-full w-full object-contain" alt="Image preview">
                    </div>
                    <div id="placeholder" class="text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                            <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                        <p class="mt-1 text-xs text-gray-500">Pilih gambar baru jika ingin mengganti</p>
                    </div>
                </div>

                <!-- Input file -->
                <div class="mt-4">
                    <input type="file" name="image" id="image"
                        class="text-sm ring-0 rounded-md outline-none text-gray-500
                                file:mr-4 file:py-2.5 file:px-4 file:rounded-md
                                file:border-0 file:text-sm file:font-semibold
                                file:bg-gray-800 file:text-white
                                hover:file:bg-gray-700 transition-colors"
                        accept="image/*" 
                        onchange="previewImage(event)">
                    <p class="mt-1 text-sm text-gray-500">Kosongkan jika tidak ingin mengganti gambar</p>
                    @error('image')
                        <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>
        <!-- form image end -->
        
        <div class="flex justify-end gap-3 pt-6 border-t border-gray-200">
            <a href="{{ route('dashboard.product-list') }}" class="inline-flex items-center justify-center rounded-lg gap-2 px-5 py-2.5 bg-white text-gray-700 font-semibold text-sm shadow-md border border-gray-300 transition-all duration-300 hover:bg-gray-100 focus:ring-2 focus:ring-offset-2 focus:ring-gray-800">
                Batal
            </a>
            <button type="submit" class="inline-flex items-center justify-center rounded-lg gap-2 px-5 py-2.5 bg-gray-800 text-white font-semibold text-sm shadow-md transition-all duration-300 hover:bg-gray-700 focus:ring-2 focus:ring-offset-2 focus:ring-gray-800">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.72 7.47a.75.75 0 011.06 0l3.75 3.75a.75.75 0 010 1.06l-3.75 3.75a.75.75 0 11-1.06-1.06l2.47-2.47H3a.75.75 0 010-1.5h16.19l-2.47-2.47a.75.75 0 010-1.06z" />
                </svg>
                <span>Update Produk</span>
            </button>
        </div>
    </form>
</div>

<script>
    function previewImage(event) {
        const input = event.target;
        const preview = document.getElementById('preview-img');
        const imagePreview = document.getElementById('image-preview');
        const placeholder = document.getElementById('placeholder');
        
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                preview.src = e.target.result;
                imagePreview.classList.remove('hidden');
                placeholder.classList.add('hidden');
            }
            
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection