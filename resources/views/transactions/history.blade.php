<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Riwayat Transaksi</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
</head>

<body class="bg-slate-50 text-slate-700">
    @include('navbar')

    <div class="max-w-6xl mx-auto bg-white p-6 rounded-xl shadow-sm border border-slate-200 mt-6">
        <h2 class="text-2xl font-bold text-slate-800 mb-4 flex items-center">
            <span class="material-icons text-3xl mr-2">history</span>
            Riwayat Transaksi
        </h2>

        @if ($history->isEmpty())
        <div class="flex items-center gap-2 rounded-lg bg-yellow-50 border border-yellow-200 text-yellow-800 px-3 py-2 text-sm mb-4"></div>
            <span class="material-icons text-lg">receipt_long</span>
            <p class="text-slate-500">Belum ada transaksi yang dilakukan.</p>
        </div>
        @else
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="table-auto w-full text-left border-collapse">
                    <thead class="bg-slate-100 text-slate-700 font-medium">
                        <tr class="bg-slate-100/80 border-b border-slate-200 text-slate-600 text-xs uppercase tracking-wider font-semibold">
                            <th class="py-3.5 px-5">Waktu Transaksi</th>
                            <th class="py-3.5 px-5">No Nota</th>
                            <th class="py-3.5 px-5">Daftar Produk & Jumlah</th>
                            <th class="py-3.5 px-5">Total Pendapatan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @foreach ($history as $transaction)
                            <tr class="hover:bg-slate-50">
                                <td class="py-4 px-5">{{ $transaction->created_at->format('d/m/Y H:i') }} WIB</td>
                                <td class="py-4 px-5">{{ $transaction->no_nota }}</td>
                                <td class="py-4 px-5">
                                    @foreach ($transaction->details as $detail)
                                        <div class="flex items-center gap-2">
                                            <span>{{ $detail->product->nama_barang?? 'Produk Tidak Ditemukan' }}</span>
                                            <span class="text-slate-500 text-sm">x {{ $detail->quantity }} (Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }})</span>
                                        </div>
                                    @endforeach
                                </td>
                                <td class="py-4 px-5">Rp {{ number_format($transaction->total_harga, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif
    </div>
</body>
</html>