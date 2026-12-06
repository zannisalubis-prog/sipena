<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KategoriController extends Controller
{
    // Memastikan hanya Admin yang bisa mengelola kategori
    private function pastikanAdmin()
    {
        abort_unless(
            auth()->user()->role === 'admin',
            403,
            'Maaf, hanya Admin yang dapat mengelola kategori.'
        );
    }

    // Menampilkan daftar kategori
    public function index(Request $request)
    {
        $search = $request->search;

        $kategori = Kategori::when($search, function ($query) use ($search) {
            $query->where('nama', 'like', "%{$search}%");
        })
        ->latest()
        ->paginate(10)
        ->withQueryString();

        return view('kategori.index', compact('kategori'));
    }

    // Form tambah kategori hanya untuk Admin
    public function create()
    {
        $this->pastikanAdmin();

        return view('kategori.create');
    }

    // Menyimpan kategori hanya untuk Admin
    public function store(Request $request)
    {
        $this->pastikanAdmin();

        $request->validate([
            'nama' => 'required|max:100|unique:kategori,nama',
            'deskripsi' => 'nullable|max:1000',
        ]);

        Kategori::create($request->only([
            'nama',
            'deskripsi',
        ]));

        return redirect()->route('kategori.index')
            ->with('success', 'Kategori berhasil ditambahkan!');
    }

    // Melihat detail kategori
    public function show(Kategori $kategori)
    {
        return view('kategori.show', compact('kategori'));
    }

    // Form edit hanya untuk Admin
    public function edit(Kategori $kategori)
    {
        $this->pastikanAdmin();

        return view('kategori.edit', compact('kategori'));
    }

    // Memperbarui kategori hanya untuk Admin
    public function update(Request $request, Kategori $kategori)
    {
        $this->pastikanAdmin();

        $request->validate([
            'nama' => [
                'required',
                'max:100',
                Rule::unique('kategori', 'nama')->ignore($kategori->id),
            ],
            'deskripsi' => 'nullable|max:1000',
        ]);

        $kategori->update($request->only([
            'nama',
            'deskripsi',
        ]));

        return redirect()->route('kategori.index')
            ->with('success', 'Kategori berhasil diperbarui!');
    }

    // Menghapus kategori hanya untuk Admin
    public function destroy(Kategori $kategori)
    {
        $this->pastikanAdmin();

        $kategori->delete();

        return redirect()->route('kategori.index')
            ->with('success', 'Kategori berhasil dihapus!');
    }
}
