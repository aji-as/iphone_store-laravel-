@extends('dashboard.layout')

@section('title', $title)
@section('header_title', 'Daftar Produk')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="flex flex-col md:flex-row justify-between items-center gap-4 my-6 w-full">
        <div class="relative w-full md:max-w-md">
            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                <svg class="w-5 h-5 text-gray-400" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"></path>
                </svg>
            </div>
            <input
                id="searchProduct"
                onkeyup="searchByProduct()" 
                class="w-full pl-10 pr-4 py-2.5 text-sm text-gray-900 placeholder-gray-500 bg-white border border-gray-300 rounded-full focus:ring-gray-800 focus:border-gray-800 transition-all duration-300"
                type="text"
                placeholder="Cari produk..."
                aria-label="Search"
            />
        </div>

        <a href="{{ route('dashboard.add-product') }}" class="inline-flex items-center justify-center rounded-full gap-2 px-5 py-2.5 bg-gray-800 text-white font-semibold text-sm shadow-md transition-all duration-300 hover:bg-gray-900 hover:shadow-lg focus:ring-2 focus:ring-offset-2 focus:ring-gray-800 w-full md:w-auto">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            <span>Tambah Produk</span>
        </a>
    </div>

    <!-- tabel daftar product -->
    <section class="mt-8">
        <h1 class="text-xl md:text-2xl font-bold text-gray-800 mb-6">Daftar Produk</h1>

        <div class="bg-white shadow-lg rounded-xl overflow-hidden">
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-left border border-gray-200 rounded-xl shadow-lg " id="daftarProduct">
                    <thead>
                        <tr class="bg-gray-100 text-gray-700 border-b border-gray-400">
                            <th class="px-6 py-4 font-semibold uppercase text-xs tracking-wider">NO</th>
                            <th class="px-6 py-4 font-semibold uppercase text-xs tracking-wider">Nama Produk</th>
                            <th class="px-6 py-4 font-semibold uppercase text-xs tracking-wider">Harga</th>
                            <th class="px-6 py-4 font-semibold uppercase text-xs tracking-wider">Memory</th>
                            <th class="px-6 py-4 font-semibold uppercase text-xs tracking-wider">Warna</th>
                            <th class="px-6 py-4 font-semibold uppercase text-xs tracking-wider text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($items as $index => $item)
                        <tr class="hover:bg-gray-100 transition-colors duration-200">
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $index + 1 }}</td>
                            <td class="px-6 py-4">
                                <div class="flex flex-col">
                                    <span class="font-medium text-gray-800">{{ $item->name }}</span>
                                    <span class="text-xs mt-1 bg-emerald-100 text-emerald-700 px-2 py-0.5 rounded-full w-fit">stock: {{ $item->stock }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 font-medium text-gray-800">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $item->ram }}/{{ $item->memory }}</td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $item->color }}</td>
                            <td class="px-6 py-4">
                                <div class="flex justify-center gap-2">
                                    <a href="{{ route('dashboard.edit-product', $item->id_product) }}" class="flex items-center gap-2 rounded-full px-4 py-2 bg-blue-700 text-white text-sm font-medium shadow-sm hover:bg-blue-500 transition-all duration-200">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.5L15.232 5.232z" /></svg>
                                        <span>Edit</span>
                                    </a>
                                    <form action="{{ route('dashboard.delete-product', $item->id_product) }}" method="post" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="flex items-center gap-2 rounded-full px-4 py-2 bg-red-700 text-white text-sm font-medium shadow-sm hover:bg-red-500 transition-all duration-200" 
                                            onclick="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                            <span>Hapus</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-gray-500">
                                Tidak ada produk ditemukan.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- mobile card -->
            <div class="md:hidden grid grid-cols-1 gap-4 bg-gray-100 shadow-none">
                @forelse($items as $item)
                <div class="bg-white rounded-xl shadow-lg p-4 transition-all duration-300 hover:shadow-xl">
                    <div class="flex justify-between items-start">
                        <div>
                            <span class="font-bold text-lg text-gray-800">{{ $item->name }}</span>
                            <span class="block text-xs mt-1 bg-emerald-100 text-emerald-700 px-2 py-0.5 rounded-full w-fit">stok : {{ $item->stock }}</span>
                        </div>
                        <span class="font-semibold text-gray-800">Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                    </div>
                    <div class="border-t my-3"></div>
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div>
                            <p class="text-gray-500">Warna</p>
                            <p class="font-medium text-gray-700">{{ $item->color }}</p>
                        </div>
                        <div>
                            <p class="text-gray-500">Memory (Ram/Rom)</p>
                            <p class="font-medium text-gray-700">{{ $item->ram }}/{{ $item->memory }}</p>
                        </div>
                    </div>
                    <div class="mt-4 flex gap-2">
                        <a href="{{ route('dashboard.edit-product', $item->id_product) }}" class="flex-1 flex justify-center items-center gap-2 rounded-full px-4 py-2 bg-blue-700 text-white text-sm font-medium shadow-sm hover:bg-blue-500">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.5L15.232 5.232z" /></svg>
                            <span>Edit</span>
                        </a>
                        <form action="{{ route('dashboard.delete-product', $item->id_product) }}" method="post" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="flex-1 flex justify-center items-center gap-2 rounded-full px-4 py-2 bg-red-700 text-white text-sm font-medium shadow-sm hover:bg-red-500"
                                onclick="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                <span>Hapus</span>
                            </button>
                        </form>
                    </div>
                </div>
                @empty
                <div class="bg-white rounded-xl shadow-lg p-10 text-center">
                    <p class="text-gray-500">Tidak ada produk ditemukan.</p>
                </div>
                @endforelse
            </div>
            <!-- mobile card end -->
        </div>
    </section>
    <!-- tabel daftar product end -->
</div>

<script>
function searchByProduct() {
    const searchInput = document.getElementById('searchProduct').value.toLowerCase();
    const table = document.getElementById('daftarProduct');
    const rows = table.getElementsByTagName('tr');

    for (let i = 1; i < rows.length; i++) { // Start from 1 to skip header
        const productName = rows[i].getElementsByTagName('td')[1].innerText.toLowerCase();

        if (productName.includes(searchInput)) {
            rows[i].style.display = '';
        } else {
            rows[i].style.display = 'none';
        }
    }
}
</script>
@endsection