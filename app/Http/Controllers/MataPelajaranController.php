<?php

namespace App\Http\Controllers;

use App\Models\MataPelajaran;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MataPelajaranController extends Controller
{
    private function pastikanAdmin()
    {
        abort_unless(
            auth()->user()->role === 'admin',
            403,
            'Maaf, hanya Admin yang dapat mengelola mata pelajaran.'
        );
    }

    // Menampilkan daftar mata pelajaran
    public function index(Request $request)
    {
        $search = $request->search;

        $mataPelajaran = MataPelajaran::when($search, function ($query) use ($search) {
            $query->where('kode', 'like', "%{$search}%")
                  ->orWhere('nama', 'like', "%{$search}%");
        })
        ->latest()
        ->paginate(10)
        ->withQueryString();

        return view('mata-pelajaran.index', compact('mataPelajaran'));
    }

    // Form tambah hanya untuk Admin
    public function create()
    {
        $this->pastikanAdmin();

        return view('mata-pelajaran.create');
    }

    // Menyimpan data hanya untuk Admin
    public function store(Request $request)
    {
        $this->pastikanAdmin();

        $request->validate([
            'kode' => 'required|unique:mata_pelajaran,kode|max:20',
            'nama' => 'required|max:100',
            'deskripsi' => 'nullable|max:1000',
        ]);

        MataPelajaran::create($request->only([
            'kode',
            'nama',
            'deskripsi',
        ]));

        return redirect()->route('mata-pelajaran.index')
            ->with('success', 'Mata pelajaran berhasil ditambahkan!');
    }

    // Melihat detail mata pelajaran
    public function show(MataPelajaran $mataPelajaran)
    {
        return view('mata-pelajaran.show', compact('mataPelajaran'));
    }

    // Form edit hanya untuk Admin
    public function edit(MataPelajaran $mataPelajaran)
    {
        $this->pastikanAdmin();

        return view('mata-pelajaran.edit', compact('mataPelajaran'));
    }

    // Memperbarui data hanya untuk Admin
    public function update(Request $request, MataPelajaran $mataPelajaran)
    {
        $this->pastikanAdmin();

        $request->validate([
            'kode' => [
                'required',
                'max:20',
                Rule::unique('mata_pelajaran', 'kode')
                    ->ignore($mataPelajaran->id),
            ],
            'nama' => 'required|max:100',
            'deskripsi' => 'nullable|max:1000',
        ]);

        $mataPelajaran->update($request->only([
            'kode',
            'nama',
            'deskripsi',
        ]));

        return redirect()->route('mata-pelajaran.index')
            ->with('success', 'Mata pelajaran berhasil diperbarui!');
    }

    // Menghapus data hanya untuk Admin
    public function destroy(MataPelajaran $mataPelajaran)
    {
        $this->pastikanAdmin();

        $mataPelajaran->delete();

        return redirect()->route('mata-pelajaran.index')
            ->with('success', 'Mata pelajaran berhasil dihapus!');
    }
}
