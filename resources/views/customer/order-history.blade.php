<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pesanan - Resto Ilham</title>
    @vite('resources/css/app.css')
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <!-- Navbar -->
    <nav class="bg-white shadow-md sticky top-0">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
            <h1 class="text-2xl font-bold text-amber-600">🍽️ Resto Ilham</h1>
            <div class="flex gap-4 items-center">
                <a href="/" class="text-gray-600 hover:text-amber-600">Beranda</a>
                <a href="/customer/logout" class="text-red-600 hover:text-red-700 font-semibold">Logout</a>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 py-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Sidebar -->
            <div class="md:col-span-1">
                <div class="bg-white rounded-lg shadow p-6 sticky top-24">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">Menu</h3>
                    <div class="space-y-2">
                        <a href="/customer/profile" class="block px-4 py-2 rounded text-gray-700 hover:bg-gray-100">
                            📋 Profil
                        </a>
                        <a href="/customer/edit-profile" class="block px-4 py-2 rounded text-gray-700 hover:bg-gray-100">
                            ✏️ Edit Profil
                        </a>
                        <a href="/customer/change-password" class="block px-4 py-2 rounded text-gray-700 hover:bg-gray-100">
                            🔒 Ganti Password
                        </a>
                        <a href="/customer/order-history" class="block px-4 py-2 rounded bg-amber-100 text-amber-700 font-semibold">
                            📦 Riwayat Pesanan
                        </a>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="md:col-span-2">
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-6">📦 Riwayat Pesanan Anda</h3>

                    @if ($orders->isEmpty())
                        <div class="text-center py-12">
                            <div class="text-6xl mb-4">📭</div>
                            <p class="text-gray-600 mb-6">Anda belum memiliki pesanan</p>
                            <a href="/order" class="inline-block bg-amber-600 hover:bg-amber-700 text-white font-bold py-2 px-6 rounded-lg transition">
                                Mulai Berbelanja
                            </a>
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead class="bg-gray-100 border-b-2 border-gray-300">
                                    <tr>
                                        <th class="px-4 py-3 text-left font-semibold">No. Pesanan</th>
                                        <th class="px-4 py-3 text-left font-semibold">Total</th>
                                        <th class="px-4 py-3 text-left font-semibold">Status</th>
                                        <th class="px-4 py-3 text-left font-semibold">Tanggal</th>
                                        <th class="px-4 py-3 text-center font-semibold">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($orders as $order)
                                        <tr class="border-b border-gray-200 hover:bg-gray-50">
                                            <td class="px-4 py-3 font-semibold text-blue-600">{{ $order->order_number }}</td>
                                            <td class="px-4 py-3">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                                            <td class="px-4 py-3">
                                                @if ($order->status == 'pending')
                                                    <span class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-xs font-semibold">⏳ Menunggu</span>
                                                @elseif ($order->status == 'confirmed')
                                                    <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-xs font-semibold">✅ Dikonfirmasi</span>
                                                @elseif ($order->status == 'completed')
                                                    <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-xs font-semibold">🎉 Selesai</span>
                                                @elseif ($order->status == 'cancelled')
                                                    <span class="px-3 py-1 bg-red-100 text-red-800 rounded-full text-xs font-semibold">❌ Dibatalkan</span>
                                                @endif
                                            </td>
                                            <td class="px-4 py-3">{{ $order->created_at->format('d M Y H:i') }}</td>
                                            <td class="px-4 py-3 text-center">
                                                <a href="/customer/order/{{ $order->id }}" class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-bold py-1 px-3 rounded transition text-xs">
                                                    Lihat Detail
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</body>
</html>
