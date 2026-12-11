<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\transaction as ModelsTransaction;
use App\Models\transaction_detail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    //

    public function index()
    {
        $products = Product::where([['stok_barang', '>', 0]])->get();
        return view('transactions.index', compact('products'));
    }

    public function history()
    {
        $history = transaction::with('details.product')->latest()->get();
        return view('transactions.history', compact('history'));
    }
    public function store(Request $request)
    {
        $request->validate(
            [
                'product_id' => 'required|exists:products,id',
                'quantity' => 'required|integer|min:1'
            ]

        );

        $product = Product::findOrFail($request->product_id);
        if ($product->stok_barang < $request->quantity) {
            return redirect()->back()->with('error', 'Stok barang tidak mencukupi.');
        }

        //simpan transaksi ke database
        DB::transaction(function () use ($product, $request) {
            $subtotal = $product->harga_barang * $request->quantity;
            $no_nota = 'TRX-' . strtoupper(uniqid());

            $transaction = Transaction::create([
                'no_nota' => $no_nota,
                'total_harga' => $subtotal
            ]);

            //detail transaksi
            transaction_detail::create([
                'transaction_id' => $transaction->id,
                'product_id' => $product->id,
                'quantity' => $request->quantity,
                'harga_satuan' => $product->harga_barang,
                'total_harga' => $subtotal
            ]);


            //kurangi stok barang
            $product->decrement('stok_barang', $request->quantity);
        });

        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil disimpan.');
    }
}
