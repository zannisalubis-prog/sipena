<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class PenggunaController extends Controller
{
    // Memastikan hanya Admin yang dapat mengelola pengguna
    private function pastikanAdmin()
    {
        abort_unless(
            auth()->user()->role === 'admin',
            403,
            'Akses hanya untuk Admin.'
        );
    }

    // Menampilkan daftar pengguna
    public function index()
    {
        $this->pastikanAdmin();

        $pengguna = User::latest()->paginate(10);

        return view('pengguna.index', compact('pengguna'));
    }

    // Form edit pengguna
    public function edit(User $pengguna)
    {
        $this->pastikanAdmin();

        return view('pengguna.edit', compact('pengguna'));
    }

    // Memperbarui data pengguna
    public function update(Request $request, User $pengguna)
    {
        $this->pastikanAdmin();

        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $pengguna->id,
        ];

        // Role hanya boleh diubah untuk akun selain akun sendiri
        if ($pengguna->id !== auth()->id()) {
            $rules['role'] = 'required|in:admin,pengguna';
        }

        $data = $request->validate($rules);

        // Jangan izinkan perubahan role akun sendiri
        if ($pengguna->id === auth()->id()) {
            unset($data['role']);
        }

        $pengguna->update($data);

        return redirect()->route('pengguna.index')
            ->with('success', 'Data pengguna berhasil diperbarui!');
    }

    // Menghapus pengguna
    public function destroy(User $pengguna)
    {
        $this->pastikanAdmin();

        // Admin tidak boleh menghapus akun sendiri
        if ($pengguna->id === auth()->id()) {
            return redirect()->route('pengguna.index')
                ->with('error', 'Akun Admin yang sedang digunakan tidak bisa dihapus!');
        }

        $pengguna->delete();

        return redirect()->route('pengguna.index')
            ->with('success', 'Pengguna berhasil dihapus!');
    }
}
