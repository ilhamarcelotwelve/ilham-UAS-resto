@extends('admin.layout')

@section('title', 'Analytics - Resto Ilham Admin')
@section('page-title', '📈 Analytics & Report')

@section('content')
<style>
    .analytics-container {
        background: white;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        padding: 25px;
        margin-bottom: 25px;
    }

    .section-title {
        font-size: 1.3rem;
        font-weight: 700;
        color: #8B4513;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 2px solid #f0f0f0;
    }

    .charts-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
        gap: 25px;
        margin-bottom: 25px;
    }

    .chart-box {
        background: white;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    .chart-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: #333;
        margin-bottom: 15px;
        padding-bottom: 10px;
        border-bottom: 2px solid #f0f0f0;
    }

    .table-responsive {
        overflow-x: auto;
    }

    .table {
        width: 100%;
        border-collapse: collapse;
    }

    .table th {
        background-color: #f8f9fa;
        padding: 12px;
        text-align: left;
        font-weight: 600;
        color: #333;
        border-bottom: 2px solid #dee2e6;
    }

    .table td {
        padding: 12px;
        border-bottom: 1px solid #dee2e6;
    }

    .table tbody tr:hover {
        background-color: #f8f9fa;
    }

    .stock-badge {
        display: inline-block;
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 0.85rem;
        font-weight: 600;
    }

    .stock-high {
        background-color: #d1e7dd;
        color: #0f5132;
    }

    .stock-medium {
        background-color: #fff3cd;
        color: #856404;
    }

    .stock-low {
        background-color: #f8d7da;
        color: #842029;
    }

    .rank-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 30px;
        height: 30px;
        border-radius: 50%;
        background-color: #8B4513;
        color: white;
        font-weight: 700;
        font-size: 0.9rem;
    }

    .rank-badge.gold {
        background: linear-gradient(135deg, #FFD700, #FFA500);
        box-shadow: 0 2px 4px rgba(255, 215, 0, 0.3);
    }

    .rank-badge.silver {
        background: linear-gradient(135deg, #C0C0C0, #A9A9A9);
        box-shadow: 0 2px 4px rgba(192, 192, 192, 0.3);
    }

    .rank-badge.bronze {
        background: linear-gradient(135deg, #CD7F32, #B87333);
        box-shadow: 0 2px 4px rgba(205, 127, 50, 0.3);
    }

    .metric {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 0;
        border-bottom: 1px solid #eee;
    }

    .metric:last-child {
        border-bottom: none;
    }

    .metric-label {
        font-weight: 500;
        color: #666;
    }

    .metric-value {
        font-size: 1.1rem;
        font-weight: 700;
        color: #8B4513;
    }

    .progress-bar-container {
        background-color: #e9ecef;
        border-radius: 4px;
        height: 6px;
        overflow: hidden;
        margin-top: 5px;
    }

    .progress-bar {
        background: linear-gradient(90deg, #8B4513, #D2691E);
        height: 100%;
        transition: width 0.3s ease;
    }

    @media (max-width: 768px) {
        .charts-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="analytics-container">
    <h2 class="section-title">📊 Stock Status</h2>
    <div class="chart-box">
        <div class="chart-title">Inventory Overview</div>
        <canvas id="stockChart" height="80"></canvas>
    </div>
</div>

<div class="analytics-container">
    <h2 class="section-title">🏆 Top 10 Best Sellers</h2>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th style="width: 50px;">Rank</th>
                    <th>Menu</th>
                    <th style="text-align: right;">Terjual</th>
                    <th style="text-align: right;">Penjualan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($topSellers as $index => $seller)
                    <tr>
                        <td>
                            <span class="rank-badge {{ $index == 0 ? 'gold' : ($index == 1 ? 'silver' : ($index == 2 ? 'bronze' : '')) }}">
                                {{ $index + 1 }}
                            </span>
                        </td>
                        <td>{{ $seller->name }}</td>
                        <td style="text-align: right; font-weight: 600;">{{ $seller->sold }}</td>
                        <td style="text-align: right;">
                            <div class="progress-bar-container">
                                <div class="progress-bar" style="width: {{ ($seller->sold / $topSellers->first()->sold * 100) }}%"></div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align: center; color: #999;">Belum ada data penjualan</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="analytics-container">
    <h2 class="section-title">📈 Penjualan Berdasarkan Kategori</h2>
    <div class="chart-box">
        <div class="chart-title">Sales Distribution by Category</div>
        <canvas id="categoryChart" height="80"></canvas>
    </div>
</div>

<div class="analytics-container">
    <h2 class="section-title">⚠️ Low Stock Alert</h2>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Menu</th>
                    <th>Kategori</th>
                    <th style="text-align: right;">Stok</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($lowStock as $item)
                    <tr>
                        <td>{{ $item->name }}</td>
                        <td>{{ $item->category }}</td>
                        <td style="text-align: right; font-weight: 600;">{{ $item->stok }}</td>
                        <td>
                            @if($item->stok < 10)
                                <span class="stock-badge stock-low">🔴 Sangat Rendah</span>
                            @elseif($item->stok < 20)
                                <span class="stock-badge stock-medium">🟡 Rendah</span>
                            @else
                                <span class="stock-badge stock-high">🟢 Normal</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align: center; color: #999;">Semua item stok aman ✓</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="analytics-container">
    <h2 class="section-title">💰 Total Sales by Menu</h2>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Menu</th>
                    <th style="text-align: right;">Jumlah Terjual</th>
                    <th style="text-align: right;">Total Penjualan</th>
                    <th style="text-align: right;">Rata-rata</th>
                </tr>
            </thead>
            <tbody>
                @forelse($salesByMenu as $sale)
                    <tr>
                        <td>{{ $sale->name }}</td>
                        <td style="text-align: right; font-weight: 600;">{{ $sale->total_sold }}</td>
                        <td style="text-align: right; font-weight: 600; color: #8B4513;">
                            Rp {{ number_format($sale->total_revenue, 0, ',', '.') }}
                        </td>
                        <td style="text-align: right;">
                            Rp {{ number_format($sale->total_revenue / $sale->total_sold, 0, ',', '.') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align: center; color: #999;">Belum ada data penjualan</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Stock Chart
    const stockCtx = document.getElementById('stockChart').getContext('2d');
    const stockData = {!! json_encode($stockData) !!};
    
    new Chart(stockCtx, {
        type: 'bar',
        data: {
            labels: stockData.map(item => item.name),
            datasets: [{
                label: 'Stok',
                data: stockData.map(item => item.stok),
                backgroundColor: stockData.map(item => {
                    if (item.stok < 10) return '#dc3545';
                    if (item.stok < 20) return '#ffc107';
                    return '#28a745';
                }),
                borderColor: '#8B4513',
                borderWidth: 1,
                borderRadius: 4
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                x: {
                    beginAtZero: true
                }
            }
        }
    });

    // Category Chart
    const categoryCtx = document.getElementById('categoryChart').getContext('2d');
    const categoryData = {!! json_encode($categoryDistribution) !!};
    
    const colors = ['#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF', '#FF9F40'];
    
    new Chart(categoryCtx, {
        type: 'doughnut',
        data: {
            labels: categoryData.map(item => item.category),
            datasets: [{
                data: categoryData.map(item => item.total),
                backgroundColor: colors,
                borderColor: '#fff',
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
</script>

@endsection
