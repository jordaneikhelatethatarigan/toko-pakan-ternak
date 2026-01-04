<!DOCTYPE html>
<html>
<head>
    <title>Kasir Pakan Ternak</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="card shadow mx-auto" style="max-width: 500px;">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">Transaksi Penjualan (Pajak 11%)</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('kasir.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-bold">Pilih Pakan</label>
                        <select name="product_id" id="product_id" class="form-select" required onchange="hitungTotal()">
                            @foreach($products as $p)
                                <option value="{{ $p->id }}" data-harga="{{ $p->harga_jual }}">
                                    {{ $p->nama_pakan }} - Rp {{ number_format($p->harga_jual, 0, ',', '.') }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Jumlah Beli</label>
                            <input type="number" name="qty" id="qty" class="form-control" value="1" min="1" required oninput="hitungTotal()">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Diskon (Rp)</label>
                            <input type="number" name="diskon" id="diskon" class="form-control" value="0" min="0" oninput="hitungTotal()">
                        </div>
                    </div>

                    <div class="p-3 bg-dark text-white rounded mb-3">
                        <div class="d-flex justify-content-between small">
                            <span>Subtotal:</span>
                            <span id="view_subtotal">Rp 0</span>
                        </div>
                        <div class="d-flex justify-content-between small text-danger">
                            <span>Diskon:</span>
                            <span id="view_diskon">- Rp 0</span>
                        </div>
                        <div class="d-flex justify-content-between small text-info">
                            <span>PPN (11%):</span>
                            <span id="view_ppn">Rp 0</span>
                        </div>
                        <hr class="my-1 border-secondary">
                        <div class="d-flex justify-content-between fw-bold text-warning">
                            <span>Grand Total:</span>
                            <span id="view_total">Rp 0</span>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-success w-100 fw-bold py-2">
                        Proses & Simpan Transaksi
                    </button>
                </form>
                <hr>
                <a href="/" class="btn btn-outline-secondary w-100">Kembali ke Dashboard</a>
            </div>
        </div>
    </div>

    <script>
        function hitungTotal() {
            const select = document.getElementById('product_id');
            const harga = select.options[select.selectedIndex].getAttribute('data-harga');
            const qty = document.getElementById('qty').value || 0;
            const diskon = document.getElementById('diskon').value || 0;

            const subtotal = harga * qty;
            const dpp = subtotal - diskon;
            const ppn = dpp * 0.11;
            const grandTotal = dpp + ppn;

            document.getElementById('view_subtotal').innerText = 'Rp ' + subtotal.toLocaleString('id-ID');
            document.getElementById('view_diskon').innerText = '- Rp ' + parseInt(diskon).toLocaleString('id-ID');
            document.getElementById('view_ppn').innerText = 'Rp ' + Math.round(ppn).toLocaleString('id-ID');
            document.getElementById('view_total').innerText = 'Rp ' + Math.round(grandTotal).toLocaleString('id-ID');
        }

        // Jalankan saat halaman pertama dibuka
        window.onload = hitungTotal;
    </script>
</body>
</html>