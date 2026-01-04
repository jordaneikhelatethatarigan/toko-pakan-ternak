<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Toko Pakan Ternak</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold m-0">Dashboard Manajemen Pakan Ternak</h2>
        
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-danger shadow-sm">Logout 🚪</button>
        </form>
    </div>

    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card text-white bg-primary shadow-sm mb-3">
                <div class="card-body p-4">
                    <h5 class="card-title opacity-75">Total Nilai Aset Pakan</h5>
                    <p class="card-text fs-2 fw-bold">Rp {{ number_format($totalNilaiAset, 0, ',', '.') }}</p>
                    <small>*Dihitung dari (Stok Tersedia x Harga Beli)</small>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card text-white bg-success shadow-sm mb-3">
                <div class="card-body p-4 text-center">
                    <h5 class="card-title mb-3">Aksi Cepat</h5>
                    <div class="d-grid gap-2">
                        <a href="{{ route('kasir.index') }}" class="btn btn-light fw-bold">🛒 Input Penjualan Baru</a>
                        <a href="/logs" class="btn btn-outline-light btn-sm">📜 Lihat Activity Log</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white"><h5 class="mb-0">Tren Penjualan (Aset)</h5></div>
                <div class="card-body">
                    <canvas id="salesChart"></canvas>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white"><h5 class="mb-0">Komposisi Stok</h5></div>
                <div class="card-body d-flex align-items-center">
                    <canvas id="pieChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Script Grafik Batang
    const ctxBar = document.getElementById('salesChart').getContext('2d');
    new Chart(ctxBar, {
        type: 'bar',
        data: {
            labels: {!! json_encode($labelGrafik) !!},
            datasets: [{
                label: 'Nilai Aset (Rp)',
                data: {!! json_encode($nilaiGrafik) !!},
                backgroundColor: 'rgba(54, 162, 235, 0.5)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            }]
        }
    });

    // Script Grafik Lingkaran (Pie Chart)
    const ctxPie = document.getElementById('pieChart').getContext('2d');
    new Chart(ctxPie, {
        type: 'pie',
        data: {
            labels: {!! json_encode($labelsPie) !!},
            datasets: [{
                data: {!! json_encode($dataPie) !!},
                backgroundColor: [
                    'rgba(255, 99, 132, 0.7)',
                    'rgba(75, 192, 192, 0.7)',
                    'rgba(255, 205, 86, 0.7)',
                    'rgba(201, 203, 207, 0.7)',
                    'rgba(54, 162, 235, 0.7)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            plugins: {
                legend: { position: 'bottom' }
            }
        }
    });
</script>
</body>
</html>