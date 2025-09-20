
<!DOCTYPE html>
<html lang="en">
<head>
    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Antrean Dekanat</title>
    @vite('resources/css/app.css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" xintegrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
{{-- <body class="bg-gray-100 flex items-center justify-center min-h-screen p-4">
    <div class="text-center w-full max-w-4xl">
        <h1 class="text-3xl font-bold text-gray-800">Sistem Antrean Dekanat</h1>
        <p class="text-md text-gray-600 mt-1">Universitas Widya Dharma Pontianak</p>
        <p class="text-gray-500 mt-4">Pilih dashboard sesuai dengan peran Anda untuk mengakses sistem antrean dekanat</p>

        <div class="mt-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Dashboard Admin Card -->
            <a href="#" class="bg-white rounded-xl shadow p-6 flex flex-col items-center text-center transition-transform transform hover:scale-105 hover:shadow-lg">
                <i class="fa-solid fa-gear text-4xl text-blue-500 mb-4"></i>
                <h2 class="text-lg font-semibold text-gray-800">Dashboard Admin</h2>
                <p class="text-sm text-gray-500 mt-2">Kelola pengguna, layanan, dan laporan sistem antrean</p>
            </a>
            
            <!-- Dashboard Dosen Card -->
            <a href="#" class="bg-white rounded-xl shadow p-6 flex flex-col items-center text-center transition-transform transform hover:scale-105 hover:shadow-lg">
                <i class="fa-solid fa-chalkboard-user text-4xl text-green-500 mb-4"></i>
                <h2 class="text-lg font-semibold text-gray-800">Dashboard Dosen</h2>
                <p class="text-sm text-gray-500 mt-2">Kelola antrean, panggil mahasiswa, dan kontrol layanan</p>
            </a>

            <!-- Dashboard Mahasiswa Card -->
            <a href="#" class="bg-white rounded-xl shadow p-6 flex flex-col items-center text-center transition-transform transform hover:scale-105 hover:shadow-lg">
                <i class="fa-solid fa-graduation-cap text-4xl text-orange-500 mb-4"></i>
                <h2 class="text-lg font-semibold text-gray-800">Dashboard Mahasiswa</h2>
                <p class="text-sm text-gray-500 mt-2">Ambil nomor antrean dan pantau status layanan</p>
            </a>

            <!-- Layar Display Card -->
            <a href="#" class="bg-white rounded-xl shadow p-6 flex flex-col items-center text-center transition-transform transform hover:scale-105 hover:shadow-lg">
                <i class="fa-solid fa-desktop text-4xl text-red-500 mb-4"></i>
                <h2 class="text-lg font-semibold text-gray-800">Layar Display</h2>
                <p class="text-sm text-gray-500 mt-2">Tampilan informasi antrean untuk ruang tunggu</p>
            </a>
        </div> --}}
        <body class="bg-gray-100 flex items-center justify-center min-h-screen p-4">
    <div class="text-center w-full max-w-4xl">
        <h1 class="text-3xl font-bold text-gray-800">Sistem Antrean Dekanat</h1>
        <p class="text-md text-gray-600 mt-1">Universitas Widya Dharma Pontianak</p>
        <p class="text-gray-500 mt-4">Pilih dashboard sesuai dengan peran Anda untuk mengakses sistem antrean dekanat</p>

        <div class="mt-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Dashboard Admin Card -->
            <a href="{{ route('dashboard.admin') }}" 
               class="bg-white rounded-xl shadow p-6 flex flex-col items-center text-center transition-transform transform hover:scale-105 hover:shadow-lg">
                <i class="fa-solid fa-gear text-4xl text-blue-500 mb-4"></i>
                <h2 class="text-lg font-semibold text-gray-800">Dashboard Admin</h2>
                <p class="text-sm text-gray-500 mt-2">Kelola pengguna, layanan, dan laporan sistem antrean</p>
            </a>
            
            <!-- Dashboard Dosen Card -->
            <a href="{{ route('dashboard.dosen') }}" 
               class="bg-white rounded-xl shadow p-6 flex flex-col items-center text-center transition-transform transform hover:scale-105 hover:shadow-lg">
                <i class="fa-solid fa-chalkboard-user text-4xl text-green-500 mb-4"></i>
                <h2 class="text-lg font-semibold text-gray-800">Dashboard Dosen</h2>
                <p class="text-sm text-gray-500 mt-2">Kelola antrean, panggil mahasiswa, dan kontrol layanan</p>
            </a>

            <!-- Dashboard Mahasiswa Card -->
            <a href="{{ route('dashboard.mahasiswa') }}" 
               class="bg-white rounded-xl shadow p-6 flex flex-col items-center text-center transition-transform transform hover:scale-105 hover:shadow-lg">
                <i class="fa-solid fa-graduation-cap text-4xl text-orange-500 mb-4"></i>
                <h2 class="text-lg font-semibold text-gray-800">Dashboard Mahasiswa</h2>
                <p class="text-sm text-gray-500 mt-2">Ambil nomor antrean dan pantau status layanan</p>
            </a>

            <!-- Layar Display Card -->
            <a href="{{ route('display') }}" 
               class="bg-white rounded-xl shadow p-6 flex flex-col items-center text-center transition-transform transform hover:scale-105 hover:shadow-lg">
                <i class="fa-solid fa-desktop text-4xl text-red-500 mb-4"></i>
                <h2 class="text-lg font-semibold text-gray-800">Layar Display</h2>
                <p class="text-sm text-gray-500 mt-2">Tampilan informasi antrean untuk ruang tunggu</p>
            </a>
        </div>
    </div>
</body>


        <div class="mt-8 flex justify-center space-x-4">
            <button class="bg-gray-200 text-gray-700 px-6 py-2 rounded-lg font-medium hover:bg-gray-300 transition-colors">
                Demo Queue Management
            </button>
            <a href="{{ route('login') }}" class="bg-blue-600 text-white px-6 py-2 rounded-lg font-medium hover:bg-blue-700 transition-colors">
                Login Sistem
            </a>
        </div>
        <p class="text-xs text-gray-400 mt-8">Untuk menggunakan fitur lengkap, silakan hubungkan dengan Supabase terlebih dahulu</p>
    </div>
</body>
</html>
