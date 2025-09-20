<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class QueueController extends Controller
{
    public function index()
    {
        // Data dummy untuk testing (nanti bisa ambil dari DB)
        $queues = [
            ["number" => 1, "name" => "Ahmad Rizki", "service" => "Legalisir Dokumen", "status" => "completed"],
            ["number" => 2, "name" => "Sari Indah", "service" => "Surat Aktif Kuliah", "status" => "current"],
            ["number" => 3, "name" => "Budi Santoso", "service" => "Surat Cuti Akademik", "status" => "waiting"],
            ["number" => 4, "name" => "Lisa Permata", "service" => "Legalisir Dokumen", "status" => "waiting"],
            ["number" => 5, "name" => "Doni Pratama", "service" => "Transkrip Nilai", "status" => "waiting"],
        ];

        $services = [
            ["id" => 1, "name" => "Legalisir Dokumen", "estimated" => "10 menit"],
            ["id" => 2, "name" => "Surat Aktif Kuliah", "estimated" => "5 menit"],
            ["id" => 3, "name" => "Surat Cuti Akademik", "estimated" => "15 menit"],
            ["id" => 4, "name" => "Transkrip Nilai", "estimated" => "20 menit"],
        ];

        return response()->json([
            "current" => 2,
            "total" => count($queues),
            "queues" => $queues,
            "services" => $services,
        ]);
    }
}
