<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Antrean Dekanat - Dashboard Admin</title>
    @vite('resources/css/app.css')
    <style>
        body {
            background-color: #f0f4f8; /* Tailwind equivalent: bg-gray-100 or a custom shade */
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" xintegrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body class="p-8">

    @php
        // Dummy data, this would come from the database
        $totalUsers = 156;
        $activeQueues = 8;
        $completedToday = 23;
        $serviceCategories = 5;

        $users = [
            (object)['id' => 1, 'name' => 'Ahmad Rizki', 'email' => 'ahmad@student.untan.ac.id', 'role' => 'Mahasiswa', 'status' => 'Aktif'],
            (object)['id' => 2, 'name' => 'Dr. Sari Indah', 'email' => 'sari@dosen.untan.ac.id', 'role' => 'Dosen Dekanat', 'status' => 'Aktif'],
            (object)['id' => 3, 'name' => 'Prof. Budi', 'email' => 'budi@untan.ac.id', 'role' => 'Dosen', 'status' => 'Tidak Aktif'],
        ];

        $services = [
            (object)['id' => 1, 'name' => 'Legalisir Dokumen', 'description' => 'Legalisir ijazah dan transkrip', 'est_time' => '15 menit'],
            (object)['id' => 2, 'name' => 'Surat Aktif Kuliah', 'description' => 'Surat keterangan aktif kuliah', 'est_time' => '10 menit'],
            (object)['id' => 3, 'name' => 'Surat Cuti Akademik', 'description' => 'Pengajuan cuti akademik', 'est_time' => '20 menit'],
        ];
    @endphp

    <div class="min-h-screen bg-white p-8">
        <div class="max-w-7xl mx-auto space-y-8">
            <!-- Header -->
            <div class="text-center">
                <h1 class="text-3xl font-bold text-gray-900">Dashboard Admin</h1>
                <p class="text-gray-600">Kelola sistem antrean dekanat</p>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-white p-6 rounded-xl shadow-md flex items-center gap-4 transition-transform transform hover:scale-105 hover:shadow-lg">
                    <i class="fa-solid fa-users text-4xl text-blue-600"></i>
                    <div>
                        <p class="text-3xl font-bold text-gray-900">{{ $totalUsers }}</p>
                        <p class="text-sm text-gray-500">Total Pengguna</p>
                    </div>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-md flex items-center gap-4 transition-transform transform hover:scale-105 hover:shadow-lg">
                    <i class="fa-solid fa-signal text-4xl text-green-600"></i>
                    <div>
                        <p class="text-3xl font-bold text-gray-900">{{ $activeQueues }}</p>
                        <p class="text-sm text-gray-500">Antrean Aktif</p>
                    </div>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-md flex items-center gap-4 transition-transform transform hover:scale-105 hover:shadow-lg">
                    <i class="fa-solid fa-calendar-check text-4xl text-orange-600"></i>
                    <div>
                        <p class="text-3xl font-bold text-gray-900">{{ $completedToday }}</p>
                        <p class="text-sm text-gray-500">Selesai Hari Ini</p>
                    </div>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-md flex items-center gap-4 transition-transform transform hover:scale-105 hover:shadow-lg">
                    <i class="fa-solid fa-layer-group text-4xl text-purple-600"></i>
                    <div>
                        <p class="text-3xl font-bold text-gray-900">{{ $serviceCategories }}</p>
                        <p class="text-sm text-gray-500">Kategori Layanan</p>
                    </div>
                </div>
            </div>

            <!-- Management Sections -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- User Management -->
                <div class="bg-white p-6 rounded-xl shadow-md">
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="text-xl font-semibold text-gray-900">Manajemen Pengguna</h2>
                        <button id="add-user-btn" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors flex items-center gap-2">
                            <i class="fa-solid fa-plus"></i> Tambah
                        </button>
                    </div>
                    <div class="space-y-4">
                        @foreach ($users as $user)
                            <div class="flex justify-between items-center p-4 border border-gray-200 rounded-lg">
                                <div class="flex-1">
                                    <p class="font-semibold text-gray-900">{{ $user->name }}</p>
                                    <p class="text-sm text-gray-500">{{ $user->email }}</p>
                                    <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full {{ $user->status == 'Aktif' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }} mt-1 inline-block">
                                        {{ $user->role }} - {{ $user->status }}
                                    </span>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <button data-id="{{ $user->id }}" class="edit-btn text-gray-500 hover:text-blue-600 transition-colors">
                                        <i class="fa-solid fa-edit"></i>
                                    </button>
                                    <button data-id="{{ $user->id }}" class="delete-btn text-gray-500 hover:text-red-600 transition-colors">
                                        <i class="fa-solid fa-trash-alt"></i>
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Service Categories -->
                <div class="bg-white p-6 rounded-xl shadow-md">
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="text-xl font-semibold text-gray-900">Kategori Layanan</h2>
                        <button id="add-service-btn" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors flex items-center gap-2">
                            <i class="fa-solid fa-plus"></i> Tambah
                        </button>
                    </div>
                    <div class="space-y-4">
                        @foreach ($services as $service)
                            <div class="flex justify-between items-center p-4 border border-gray-200 rounded-lg">
                                <div class="flex-1">
                                    <p class="font-semibold text-gray-900">{{ $service->name }}</p>
                                    <p class="text-sm text-gray-500">{{ $service->description }}</p>
                                    <p class="text-xs text-gray-500">Est: {{ $service->est_time }}</p>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <button data-id="{{ $service->id }}" class="edit-btn text-gray-500 hover:text-blue-600 transition-colors">
                                        <i class="fa-solid fa-edit"></i>
                                    </button>
                                    <button data-id="{{ $service->id }}" class="delete-btn text-gray-500 hover:text-red-600 transition-colors">
                                        <i class="fa-solid fa-trash-alt"></i>
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Reports & Analytics -->
            <div class="bg-white p-6 rounded-xl shadow-md">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Laporan & Analitik</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <button id="daily-report-btn" class="bg-gray-100 p-6 rounded-xl shadow-sm hover:bg-gray-200 transition-colors text-center font-medium text-gray-700">
                        <i class="fa-solid fa-file-alt text-3xl mb-2"></i>
                        <p>Laporan Harian</p>
                    </button>
                    <button id="service-stats-btn" class="bg-gray-100 p-6 rounded-xl shadow-sm hover:bg-gray-200 transition-colors text-center font-medium text-gray-700">
                        <i class="fa-solid fa-chart-bar text-3xl mb-2"></i>
                        <p>Statistik Layanan</p>
                    </button>
                    <button id="user-activity-btn" class="bg-gray-100 p-6 rounded-xl shadow-sm hover:bg-gray-200 transition-colors text-center font-medium text-gray-700">
                        <i class="fa-solid fa-user-chart text-3xl mb-2"></i>
                        <p>Aktivitas Pengguna</p>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Manage User and Service
            document.getElementById('add-user-btn').addEventListener('click', () => {
                alert('Fungsionalitas "Tambah Pengguna" akan diimplementasikan di sini.');
            });

            document.getElementById('add-service-btn').addEventListener('click', () => {
                alert('Fungsionalitas "Tambah Kategori Layanan" akan diimplementasikan di sini.');
            });

            document.querySelectorAll('.edit-btn').forEach(btn => {
                btn.addEventListener('click', (e) => {
                    const id = e.currentTarget.dataset.id;
                    alert(`Mengedit item dengan ID: ${id}. Fungsionalitas akan diimplementasikan di sini.`);
                });
            });

            document.querySelectorAll('.delete-btn').forEach(btn => {
                btn.addEventListener('click', (e) => {
                    const id = e.currentTarget.dataset.id;
                    alert(`Menghapus item dengan ID: ${id}. Fungsionalitas akan diimplementasikan di sini.`);
                });
            });

            // Reports & Analytics
            document.getElementById('daily-report-btn').addEventListener('click', () => {
                alert('Membuka Laporan Harian. Fungsionalitas akan diimplementasikan di sini.');
            });
            document.getElementById('service-stats-btn').addEventListener('click', () => {
                alert('Membuka Statistik Layanan. Fungsionalitas akan diimplementasikan di sini.');
            });
            document.getElementById('user-activity-btn').addEventListener('click', () => {
                alert('Membuka Aktivitas Pengguna. Fungsionalitas akan diimplementasikan di sini.');
            });
        });
    </script>
</body>
</html>
