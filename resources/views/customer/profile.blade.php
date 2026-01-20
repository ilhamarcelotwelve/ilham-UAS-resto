<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil - Resto Ilham</title>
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
        <!-- Header -->
        <div class="mb-8">
            <h2 class="text-3xl font-bold text-gray-800 mb-2">Halo, {{ $customer->name }}! 👋</h2>
            <p class="text-gray-600">Kelola akun dan pesanan Anda di sini</p>
        </div>

        <!-- Success Message -->
        @if (session('success'))
            <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg text-green-700">
                {{ session('success') }}
            </div>
        @endif

        <!-- Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Sidebar -->
            <div class="md:col-span-1">
                <div class="bg-white rounded-lg shadow p-6 sticky top-24">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">Menu</h3>
                    <div class="space-y-2">
                        <a href="/customer/profile" class="block px-4 py-2 rounded bg-amber-100 text-amber-700 font-semibold">
                            📋 Profil
                        </a>
                        <a href="/customer/edit-profile" class="block px-4 py-2 rounded text-gray-700 hover:bg-gray-100">
                            ✏️ Edit Profil
                        </a>
                        <a href="/customer/change-password" class="block px-4 py-2 rounded text-gray-700 hover:bg-gray-100">
                            🔒 Ganti Password
                        </a>
                        <a href="/customer/order-history" class="block px-4 py-2 rounded text-gray-700 hover:bg-gray-100">
                            📦 Riwayat Pesanan
                        </a>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="md:col-span-2">
                <!-- Profile Card -->
                <div class="bg-white rounded-lg shadow p-6 mb-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-4">Informasi Profil</h3>
                    <div class="space-y-4">
                        <div>
                            <label class="text-sm text-gray-600">Nama Lengkap</label>
                            <p class="text-lg font-semibold text-gray-800">{{ $customer->name }}</p>
                        </div>
                        <div>
                            <label class="text-sm text-gray-600">Email</label>
                            <p class="text-lg font-semibold text-gray-800">{{ $customer->email }}</p>
                        </div>
                        <div>
                            <label class="text-sm text-gray-600">Nomor Telepon</label>
                            <p class="text-lg font-semibold text-gray-800">{{ $customer->phone }}</p>
                        </div>
                        <div>
                            <label class="text-sm text-gray-600">Alamat</label>
                            <p class="text-lg font-semibold text-gray-800">{{ $customer->address }}</p>
                        </div>
                        <div>
                            <label class="text-sm text-gray-600">Tanggal Pendaftaran</label>
                            <p class="text-lg font-semibold text-gray-800">{{ $customer->created_at->format('d M Y H:i') }}</p>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="mt-6 flex gap-3">
                        <a href="/customer/edit-profile" class="flex-1 bg-amber-600 hover:bg-amber-700 text-white font-bold py-2 rounded-lg text-center transition">
                            Edit Profil
                        </a>
                        <a href="/customer/order-history" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 rounded-lg text-center transition">
                            Lihat Pesanan
                        </a>
                    </div>
                </div>

                <!-- Quick Stats -->
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-lg shadow p-6 text-center">
                        <div class="text-3xl font-bold text-blue-600 mb-2">📦</div>
                        <p class="text-sm text-gray-600">Total Pesanan</p>
                        <p class="text-2xl font-bold text-blue-700">{{ \Illuminate\Support\Facades\DB::table('orders')->where('customer_id', $customer->id)->count() }}</p>
                    </div>
                    <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-lg shadow p-6 text-center">
                        <div class="text-3xl font-bold text-green-600 mb-2">💰</div>
                        <p class="text-sm text-gray-600">Total Belanja</p>
                        <p class="text-2xl font-bold text-green-700">Rp {{ number_format(\Illuminate\Support\Facades\DB::table('orders')->where('customer_id', $customer->id)->sum('total_price'), 0, ',', '.') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
