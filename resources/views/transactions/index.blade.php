<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Tabel Transaksi</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
</head>

<body class="bg-slate-50 text-slate-700">
    @include('navbar')

    <main class="p-6">
        <div class="w-full max-w-4xl mx-auto">
            <h1 class="text-2xl font-bold text-slate-800 mb-4 flex items-center">
                <span class="material-icons text-3xl mr-2">shopping_cart</span>
                Input Transaksi
            </h1>

            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-800 rounded-lg shadow-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-4 p-4 bg-red-100 text-red-800 rounded-lg shadow-sm">
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('transactions.store') }}" method="post">
                @csrf
                <label for="product" class="block mb-2 text-sm font-medium">Pilih Produk</label>
                <select id="product" name="product_id" class="w-full border border-slate-300 rounded-lg py-2.5 pl-3 pr-10 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">-- Pilih Produk --</option>
                    @foreach ($products as $product)
                        <option value="{{ $product->id }}">
                            {{ $product->nama_barang }} (Stok: {{ $product->stok_barang }}) - Rp {{ number_format($product->harga_barang, 0, ',', '.') }}
                        </option>
                    @endforeach
                </select>

                <label for="quantity" class="block mt-4 mb-2 text-sm font-medium">Jumlah</label>
                <input type="number" name="quantity" min="1" placeholder="Jumlah" class="w-full mt-2 border border-slate-300 rounded-lg py-2.5 pl-3 pr-10 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

                <button type="submit" class="mt-4 w-full inline-flex items-center justify-center gap-1.5 bg-blue-600 hover:bg-blue-700 text-white font-medium py-2.5 rounded-lg shadow-sm transition-colors text-sm">
                    <span class="material-icons text-lg">save</span>
                    Simpan Transaksi
                </button>
            </form>
        </div>
    </main>
</body>

</html>