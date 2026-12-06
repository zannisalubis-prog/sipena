<?php

namespace App\Http\Controllers;

use App\Models\Materi;
use App\Models\MataPelajaran;
use App\Models\Kategori;
use App\Models\Aktivitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MateriController extends Controller
{
    // Memastikan hanya Admin yang dapat mengelola materi
    private function pastikanAdmin()
    {
        abort_unless(
            auth()->user()->role === 'admin',
            403,
            'Maaf, hanya Admin yang dapat melakukan tindakan ini.'
        );
    }

    // Menyimpan riwayat aktivitas pengguna
    private function catatAktivitas($aktivitas, $keterangan = null)
    {
        Aktivitas::create([
            'user_id' => auth()->id(),
            'aktivitas' => $aktivitas,
            'keterangan' => $keterangan,
        ]);
    }

    // Menampilkan daftar materi
    public function index(Request $request)
    {
        $query = Materi::with(['mataPelajaran', 'kategori', 'user']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('judul', 'like', "%{$search}%");
        }

        if ($request->filled('mata_pelajaran_id')) {
            $query->where('mata_pelajaran_id', $request->mata_pelajaran_id);
        }

        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $materi = $query->latest()->paginate(10)->withQueryString();

        $mataPelajaran = MataPelajaran::orderBy('nama')->get();
        $kategori = Kategori::orderBy('nama')->get();

        return view('materi.index', compact(
            'materi',
            'mataPelajaran',
            'kategori'
        ));
    }

    // Form tambah materi khusus Admin
    public function create()
    {
        $this->pastikanAdmin();

        $mataPelajaran = MataPelajaran::all();
        $kategori = Kategori::all();

        return view('materi.create', compact(
            'mataPelajaran',
            'kategori'
        ));
    }

    // Menyimpan materi khusus Admin
    public function store(Request $request)
    {
        $this->pastikanAdmin();

        $request->validate([
            'mata_pelajaran_id' => 'required|exists:mata_pelajaran,id',
            'kategori_id' => 'required|exists:kategori,id',
            'judul' => 'required|max:200',
            'deskripsi' => 'nullable',
            'file' => 'required|file|mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,zip,jpg,jpeg,png|max:10240',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        $file = $request->file('file');
        $path = $file->store('materi', 'public');

        $materi = Materi::create([
            'mata_pelajaran_id' => $request->mata_pelajaran_id,
            'kategori_id' => $request->kategori_id,
            'user_id' => auth()->id(),
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'file_path' => $path,
            'nama_file' => $file->getClientOriginalName(),
            'tipe_file' => $file->getClientOriginalExtension(),
            'ukuran_file' => $file->getSize(),
            'status' => $request->status,
        ]);

        $this->catatAktivitas(
            'Menambahkan materi',
            'Admin menambahkan materi: ' . $materi->judul
        );

        return redirect()->route('materi.index')
            ->with('success', 'Materi berhasil ditambahkan!');
    }

    // Melihat detail materi
    public function show(Materi $materi)
    {
        $materi->load(['mataPelajaran', 'kategori', 'user']);

        return view('materi.show', compact('materi'));
    }

    // Form edit materi khusus Admin
    public function edit(Materi $materi)
    {
        $this->pastikanAdmin();

        $mataPelajaran = MataPelajaran::all();
        $kategori = Kategori::all();

        return view('materi.edit', compact(
            'materi',
            'mataPelajaran',
            'kategori'
        ));
    }

    // Memperbarui materi khusus Admin
    public function update(Request $request, Materi $materi)
    {
        $this->pastikanAdmin();

        $request->validate([
            'mata_pelajaran_id' => 'required|exists:mata_pelajaran,id',
            'kategori_id' => 'required|exists:kategori,id',
            'judul' => 'required|max:200',
            'deskripsi' => 'nullable',
            'file' => 'nullable|file|mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,zip,jpg,jpeg,png|max:10240',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        $data = $request->only([
            'mata_pelajaran_id',
            'kategori_id',
            'judul',
            'deskripsi',
            'status'
        ]);

        if ($request->hasFile('file')) {
            if ($materi->file_path) {
                Storage::disk('public')->delete($materi->file_path);
            }

            $file = $request->file('file');

            $data['file_path'] = $file->store('materi', 'public');
            $data['nama_file'] = $file->getClientOriginalName();
            $data['tipe_file'] = $file->getClientOriginalExtension();
            $data['ukuran_file'] = $file->getSize();
        }

        $judulLama = $materi->judul;

        $materi->update($data);

        $this->catatAktivitas(
            'Memperbarui materi',
            'Admin memperbarui materi: ' . $judulLama
        );

        return redirect()->route('materi.index')
            ->with('success', 'Materi berhasil diperbarui!');
    }

    // Menghapus materi khusus Admin
    public function destroy(Materi $materi)
    {
        $this->pastikanAdmin();

        $judulMateri = $materi->judul;

        if ($materi->file_path) {
            Storage::disk('public')->delete($materi->file_path);
        }

        $materi->delete();

        $this->catatAktivitas(
            'Menghapus materi',
            'Admin menghapus materi: ' . $judulMateri
        );

        return redirect()->route('materi.index')
            ->with('success', 'Materi berhasil dihapus!');
    }

    // Mengunduh materi untuk Admin dan Pengguna
    public function download(Materi $materi)
    {
        if (
            !$materi->file_path ||
            !Storage::disk('public')->exists($materi->file_path)
        ) {
            abort(404, 'File materi tidak ditemukan.');
        }

        $this->catatAktivitas(
            'Mengunduh materi',
            'Pengguna mengunduh materi: ' . $materi->judul
        );

        return Storage::disk('public')->download(
            $materi->file_path,
            $materi->nama_file
        );
    }
}
