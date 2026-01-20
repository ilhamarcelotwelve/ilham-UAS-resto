@extends('admin.layout')

@section('title', 'Dashboard - Resto Ilham Admin')
@section('page-title', '📊 Dashboard')

@section('content')
<style>
    .dashboard-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .stat-card {
        background: white;
        padding: 25px;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        border-left: 4px solid #8B4513;
    }

    .stat-card h3 {
        color: #666;
        font-size: 0.9rem;
        margin-bottom: 10px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .stat-card .value {
        font-size: 2rem;
        font-weight: 700;
        color: #8B4513;
    }

    .stat-card .unit {
        font-size: 0.85rem;
        color: #999;
        margin-left: 5px;
    }

    .chart-container {
        background: white;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        margin-bottom: 20px;
    }

    .chart-title {
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 15px;
        color: #333;
    }

    .chart-wrapper {
        position: relative;
        height: 300px;
        margin-bottom: 20px;
    }

    .low-stok-table {
        background: white;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    .low-stok-title {
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 15px;
        color: #333;
    }

    .stok-warning {
        color: #dc3545;
        font-weight: 600;
    }

    .charts-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
        gap: 20px;
        margin-bottom: 20px;
    }

    .top-items {
        background: white;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    .top-items-title {
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 15px;
        color: #333;
    }

    .item-rank {
        display: flex;
        align-items: center;
        padding: 12px;
        border-bottom: 1px solid #eee;
    }

    .item-rank:last-child {
        border-bottom: none;
    }

    .rank-number {
        font-size: 1.5rem;
        font-weight: 700;
        color: #8B4513;
        min-width: 40px;
        text-align: center;
    }

    .rank-info {
        flex: 1;
        margin-left: 15px;
    }

    .rank-name {
        font-weight: 600;
        color: #333;
        margin-bottom: 3px;
    }

    .rank-stats {
        font-size: 0.85rem;
        color: #666;
    }

    .rank-revenue {
        text-align: right;
        font-weight: 600;
        color: #8B4513;
    }
</style>

<!-- Stat Cards -->
<div class="dashboard-grid">
    <div class="stat-card">
        <h3>Total Penjualan</h3>
        <div class="value">
            Rp {{ number_format($totalSales, 0, ',', '.') }}
        </div>
    </div>
    <div class="stat-card">
        <h3>Total Pesanan</h3>
        <div class="value">{{ $totalOrders }}</div>
    </div>
    <div class="stat-card">
        <h3>Menu Tersedia</h3>
        <div class="value">{{ $totalMenus }}</div>
    </div>
    <div class="stat-card">
        <h3>Stok Rendah</h3>
        <div class="value">{{ count($lowStok) }}</div>
    </div>
</div>

<!-- Charts Grid -->
<div class="charts-grid">
    <!-- Daily Sales Chart -->
    <div class="chart-container">
        <h2 class="chart-title">📈 Penjualan Harian (7 Hari)</h2>
        <div class="chart-wrapper">
            <canvas id="dailySalesChart"></canvas>
        </div>
    </div>

    <!-- Sales by Category Chart -->
    <div class="chart-container">
        <h2 class="chart-title">📊 Penjualan per Kategori</h2>
        <div class="chart-wrapper">
            <canvas id="categoryChart"></canvas>
        </div>
    </div>
</div>

<!-- Top Items -->
<div class="top-items">
    <h2 class="top-items-title">🏆 Item Terlaris</h2>
    @forelse($topItems as $index => $item)
        <div class="item-rank">
            <div class="rank-number">{{ $index + 1 }}</div>
            <div class="rank-info">
                <div class="rank-name">{{ $item->name }}</div>
                <div class="rank-stats">Terjual: {{ $item->sold }} unit</div>
            </div>
            <div class="rank-revenue">Rp {{ number_format($item->revenue, 0, ',', '.') }}</div>
        </div>
    @empty
        <p style="padding: 20px; color: #666;">Belum ada data penjualan</p>
    @endforelse
</div>

<!-- Low Stock Warning -->
@if(count($lowStok) > 0)
<div class="low-stok-table" style="margin-top: 20px;">
    <h2 class="low-stok-title">⚠️ Item Stok Rendah</h2>
    <table class="table">
        <thead>
            <tr>
                <th>Menu</th>
                <th>Kategori</th>
                <th>Stok</th>
                <th>Harga</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($lowStok as $item)
            <tr>
                <td><strong>{{ $item->name }}</strong></td>
                <td>{{ $item->category }}</td>
                <td><span class="stok-warning">{{ $item->stok }} unit</span></td>
                <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                <td>
                    <a href="/admin/menu/{{ $item->id }}/edit" class="btn btn-sm">Edit</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endif

<script>
    // Daily Sales Chart
    const dailySalesCtx = document.getElementById('dailySalesChart').getContext('2d');
    const dailySalesData = @json($dailySales);
    
    new Chart(dailySalesCtx, {
        type: 'line',
        data: {
            labels: dailySalesData.map(d => new Date(d.date).toLocaleDateString('id-ID', { month: 'short', day: 'numeric' })),
            datasets: [{
                label: 'Penjualan (Rp)',
                data: dailySalesData.map(d => d.amount || 0),
                borderColor: '#8B4513',
                backgroundColor: 'rgba(139, 69, 19, 0.1)',
                borderWidth: 2,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#8B4513',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 5,
                pointHoverRadius: 7
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'top'
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + value.toLocaleString('id-ID');
                        }
                    }
                }
            }
        }
    });

    // Category Chart
    const categoryCtx = document.getElementById('categoryChart').getContext('2d');
    const categoryData = @json($salesByCategory);
    
    new Chart(categoryCtx, {
        type: 'doughnut',
        data: {
            labels: categoryData.map(d => d.category),
            datasets: [{
                data: categoryData.map(d => d.total),
                backgroundColor: [
                    '#8B4513',
                    '#A0522D',
                    '#D2691E',
                    '#CD853F',
                    '#DEB887'
                ],
                borderColor: '#fff',
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
</script>
@endsection
