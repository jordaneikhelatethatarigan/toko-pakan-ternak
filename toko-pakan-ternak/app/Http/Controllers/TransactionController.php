<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\StockMovement;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function store(Request $request)
    {
        // 1. Ambil Data Produk
        $product = Product::findOrFail($request->product_id);

        // 2. KALKULASI STOK DINAMIS (Contoh 1 pada Tugas) [cite: 19, 21]
        $totalMasuk = StockMovement::where('product_id', $product->id)->where('type', 'in')->sum('qty');
        $totalKeluar = StockMovement::where('product_id', $product->id)->where('type', 'out')->sum('qty');
        $stokTersedia = $totalMasuk - $totalKeluar;

        // 3. VALIDASI: Jika stok < permintaan, transaksi ditolak [cite: 22]
        if ($request->jumlah > $stokTersedia) {
            return back()->with('error', 'Stok pakan tidak mencukupi! Sisa stok: ' . $stokTersedia);
        }

        DB::beginTransaction();
        try {
            // 4. HITUNG OTOMATIS (Subtotal, PPN 11%, Grand Total) 
            $subtotal = $request->jumlah * $product->harga_jual;
            $pajak = $subtotal * 0.11;
            $grandTotal = $subtotal + $pajak;

            // 5. SIMPAN TRANSAKSI
            $transaction = Transaction::create([
                'user_id' => auth()->id() ?? 1, // Menggunakan ID User yang login [cite: 12]
                'nomor_invoice' => 'INV-' . time(),
                'subtotal' => $subtotal,
                'pajak_ppn' => $pajak,
                'grand_total' => $grandTotal,
            ]);

            // 6. OTOMATIS CATAT PERGERAKAN STOK [cite: 48]
            StockMovement::create([
                'product_id' => $product->id,
                'qty' => $request->jumlah,
                'type' => 'out',
                'keterangan' => 'Penjualan ' . $transaction->nomor_invoice
            ]);

            // 7. ACTIVITY LOGGER: Mencatat jejak aktivitas (Pilar 1) [cite: 7, 13, 15]
            ActivityLog::create([
                'user_id' => auth()->id() ?? 1,
                'action' => 'CREATE',
                'description' => "Berhasil menjual {$request->jumlah} unit {$product->nama_pakan}. Total: Rp " . number_format($grandTotal),
            ]);

            DB::commit();
            return back()->with('success', 'Transaksi Berhasil!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}