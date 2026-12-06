<?php

namespace App\Http\Controllers;

use App\Models\Materi;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        // Statistik seluruh materi
        $totalMateri = Materi::count();

        $materiAktif = Materi::where('status', 'aktif')->count();

        $materiNonaktif = Materi::where('status', 'nonaktif')->count();

        // Mengambil data materi beserta relasinya
        $query = Materi::with([
            'mataPelajaran',
            'kategori',
            'user'
        ])->latest();

        // Pencarian berdasarkan judul
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where('judul', 'like', "%{$search}%");
        }

        // Filter berdasarkan status
        if (in_array($request->status, ['aktif', 'nonaktif'])) {
            $query->where('status', $request->status);
        }

        $laporan = $query->get();

        return view('laporan.index', compact(
            'laporan',
            'totalMateri',
            'materiAktif',
            'materiNonaktif'
        ));
    }

    // Download laporan dalam bentuk PDF
    public function downloadPdf(Request $request)
    {
        $query = Materi::with([
            'mataPelajaran',
            'kategori',
            'user'
        ])->latest();

        // Mengikuti pencarian dari halaman laporan
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where('judul', 'like', "%{$search}%");
        }

        // Mengikuti filter status
        if (in_array($request->status, ['aktif', 'nonaktif'])) {
            $query->where('status', $request->status);
        }

        $laporan = $query->get();

        $totalMateri = $laporan->count();

        $materiAktif = $laporan->where('status', 'aktif')->count();

        $materiNonaktif = $laporan->where('status', 'nonaktif')->count();

        $pdf = Pdf::loadView('laporan.pdf', compact(
            'laporan',
            'totalMateri',
            'materiAktif',
            'materiNonaktif'
        ))->setPaper('a4', 'landscape');

        return $pdf->download('Laporan-Materi-SIPENA.pdf');
    }
}
