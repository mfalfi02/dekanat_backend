<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin;
use App\Models\DosenDekanat;
use App\Models\Mahasiswa;
use App\Models\Service;
use App\Models\Queue;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        return view('auth.welcome');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function showAdminDashboard()
    {
        $totalUsers = Mahasiswa::count();
        $totalAdmins = Admin::count();
        $totalDosen = DosenDekanat::count();

        $activeQueues = Queue::whereIn('status', ['waiting', 'serving'])->count();
        $completedToday = Queue::where('status', 'completed')->whereDate('completed_at', Carbon::today())->count();
        $serviceCategories = Service::count();
        
        $mahasiswas = Mahasiswa::all();
        $dosenDekanats = DosenDekanat::all();
        $services = Service::all();
        $queues = Queue::with(['mahasiswa', 'service'])->get(); // Menambahkan antrean untuk laporan analitik

        return view('admin.dashboard', compact('totalUsers', 'totalAdmins', 'totalDosen', 'activeQueues', 'completedToday', 'serviceCategories', 'mahasiswas', 'dosenDekanats', 'services', 'queues'));
    }

    public function showDosenDashboard()
    {
        $services = Service::all();
        // Mengambil antrean yang berstatus 'waiting'
        $queueList = Queue::with('mahasiswa', 'service')->where('status', 'waiting')->get();
        // Mengambil antrean yang berstatus 'serving'
        $servingQueue = Queue::with('mahasiswa', 'service')->where('status', 'serving')->first();
        // Mengambil antrean yang sudah selesai hari ini
        $completedToday = Queue::with('mahasiswa', 'service')->where('status', 'completed')->whereDate('completed_at', Carbon::today())->get();

        return view('dosen.dashboard', compact('services', 'queueList', 'servingQueue', 'completedToday'));
    }

    public function showMahasiswaDashboard()
    {
        $dosenList = DosenDekanat::all();
        $serviceTypes = Service::all();
        // Mengambil riwayat antrean untuk mahasiswa yang sedang login
        $currentMahasiswaId = auth()->check() ? auth()->user()->id : null;
        $queueHistory = Queue::with('service')->where('user_id', $currentMahasiswaId)->where('user_type', 'mahasiswa')->where('status', 'completed')->get();
        
        return view('mahasiswa.dashboard', compact('dosenList', 'serviceTypes', 'queueHistory'));
    }

    public function showDisplayScreen()
    {
        $activeQueues = Queue::where('status', 'waiting')->count();
        $servingQueues = Queue::where('status', 'serving')->count();
        $dosenList = DosenDekanat::all();
        $activeQueueList = Queue::with('service')->whereIn('status', ['waiting', 'serving'])->get();
        $completedToday = Queue::with('service')->where('status', 'completed')->whereDate('completed_at', Carbon::today())->get();
        
        return view('display.index', compact('activeQueues', 'servingQueues', 'dosenList', 'activeQueueList', 'completedToday'));
    }
}
