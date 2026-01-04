<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index() {
        return view('dashboard');
    }

    public function store(Request $request) {
        // Validasi data yang dikirim dari form
        $request->validate([
            'product_id' => 'required',
            'qty' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($request->product_id);

        // Cek stok cukup atau tidak
        if ($product->stok < $request->qty) {
            return back()->with('error', 'Stok tidak mencukupi!');
        }

        // Proses pengurangan stok dan catat log
        DB::transaction(function () use ($product, $request) {
            $product->decrement('stok', $request->qty);

            StockMovement::create([
                'product_id' => $product->id,
                'type' => 'out',
                'qty' => $request->qty,
                'keterangan' => 'Penjualan Kasir'
            ]);
        });

        return redirect()->route('kasir.index')->with('success', 'Transaksi Berhasil!');
    }
}