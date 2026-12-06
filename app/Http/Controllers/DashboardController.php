<?php

namespace App\Http\Controllers;

use App\Models\MataPelajaran;
use App\Models\Kategori;
use App\Models\Materi;
use App\Models\Aktivitas;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalMapel = MataPelajaran::count();
        $totalKategori = Kategori::count();
        $totalMateri = Materi::count();
        $totalPengguna = User::count();

        $materiTerbaru = Materi::with([
            'mataPelajaran',
            'kategori',
            'user'
        ])->latest()->take(5)->get();

        $aktivitasTerbaru = Aktivitas::with('user')
            ->latest()
            ->take(6)
            ->get();

        return view('dashboard', compact(
            'totalMapel',
            'totalKategori',
            'totalMateri',
            'totalPengguna',
            'materiTerbaru',
            'aktivitasTerbaru'
        ));
    }
}
