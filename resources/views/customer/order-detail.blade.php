<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan - Resto Ilham</title>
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
        <div class="mb-4">
            <a href="/customer/order-history" class="text-blue-600 hover:text-blue-700">← Kembali ke Riwayat Pesanan</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Main Content -->
            <div class="md:col-span-2">
                <!-- Order Header -->
                <div class="bg-white rounded-lg shadow p-6 mb-6">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h3 class="text-2xl font-bold text-gray-800">{{ $order->order_number }}</h3>
                            <p class="text-gray-600">{{ $order->created_at->format('d M Y H:i') }}</p>
                        </div>
                        <div class="text-right">
                            @if ($order->status == 'pending')
                                <span class="px-4 py-2 bg-yellow-100 text-yellow-800 rounded-full font-semibold">⏳ Menunggu Konfirmasi</span>
                            @elseif ($order->status == 'confirmed')
                                <span class="px-4 py-2 bg-blue-100 text-blue-800 rounded-full font-semibold">✅ Dikonfirmasi</span>
                            @elseif ($order->status == 'completed')
                                <span class="px-4 py-2 bg-green-100 text-green-800 rounded-full font-semibold">🎉 Selesai</span>
                            @elseif ($order->status == 'cancelled')
                                <span class="px-4 py-2 bg-red-100 text-red-800 rounded-full font-semibold">❌ Dibatalkan</span>
                            @endif
                        </div>
                    </div>

                    <hr class="my-4">

                    <!-- Order Items -->
                    <h4 class="font-bold text-gray-800 mb-4">Item Pesanan</h4>
                    <div class="space-y-2 mb-4">
                        @if ($order->items)
                            @foreach (json_decode($order->items) as $item)
                                <div class="flex justify-between p-2 bg-gray-50 rounded">
                                    <div>
                                        <p class="font-semibold">{{ $item->name }}</p>
                                        <p class="text-sm text-gray-600">{{ $item->quantity }}x @ Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                                    </div>
                                    <p class="font-semibold">Rp {{ number_format($item->quantity * $item->price, 0, ',', '.') }}</p>
                                </div>
                            @endforeach
                        @endif
                    </div>

                    <hr class="my-4">

                    <!-- Total -->
                    <div class="text-right mb-4">
                        <p class="text-lg">
                            <span class="text-gray-600">Total:</span>
                            <span class="text-2xl font-bold text-amber-600">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                        </p>
                    </div>
                </div>

                <!-- Delivery Info -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h4 class="text-lg font-bold text-gray-800 mb-4">📍 Informasi Pengiriman</h4>
                    <div class="space-y-3">
                        <div>
                            <p class="text-sm text-gray-600">Nama Penerima</p>
                            <p class="font-semibold">{{ $order->customer_name }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Nomor Telepon</p>
                            <p class="font-semibold">{{ $order->customer_phone }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Alamat Pengiriman</p>
                            <p class="font-semibold">{{ $order->customer_address }}</p>
                        </div>
                        @if ($order->notes)
                            <div>
                                <p class="text-sm text-gray-600">Catatan Pesanan</p>
                                <p class="font-semibold">{{ $order->notes }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="md:col-span-1">
                <div class="bg-white rounded-lg shadow p-6 sticky top-24">
                    <h4 class="text-lg font-bold text-gray-800 mb-4">Ringkasan Pesanan</h4>
                    <div class="space-y-3 text-sm mb-4">
                        <div class="flex justify-between">
                            <span>No. Pesanan:</span>
                            <span class="font-semibold">{{ $order->order_number }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Status:</span>
                            <span class="font-semibold">
                                @if ($order->status == 'pending')
                                    Menunggu
                                @elseif ($order->status == 'confirmed')
                                    Dikonfirmasi
                                @elseif ($order->status == 'completed')
                                    Selesai
                                @elseif ($order->status == 'cancelled')
                                    Dibatalkan
                                @endif
                            </span>
                        </div>
                        <div class="flex justify-between">
                            <span>Tanggal:</span>
                            <span class="font-semibold">{{ $order->created_at->format('d M Y') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Waktu:</span>
                            <span class="font-semibold">{{ $order->created_at->format('H:i') }}</span>
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="space-y-2 mb-4">
                        <p class="text-lg font-bold">
                            Rp {{ number_format($order->total_price, 0, ',', '.') }}
                        </p>
                    </div>

                    <a href="/order/track/{{ $order->order_number }}" class="block w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 rounded-lg text-center transition">
                        Lacak Pesanan
                    </a>

                    <a href="/customer/order-history" class="block w-full bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 rounded-lg text-center transition mt-2">
                        Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
