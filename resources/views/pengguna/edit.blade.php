
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-pink-700">
            Edit Data Pengguna
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-gradient-to-r from-pink-100 to-purple-100 p-6 rounded-xl shadow">

                <h3 class="text-xl font-bold text-purple-800 mb-2">
                    Form Edit Pengguna
                </h3>

                <p class="text-sm text-gray-600 mb-5">
                    Ubah informasi akun pengguna SIPENA.
                </p>

                @if($errors->any())
                    <div class="bg-red-100 text-red-700 p-3 rounded-lg mb-4">
                        Periksa kembali data yang kamu masukkan.
                    </div>
                @endif

                <form action="{{ route('pengguna.update', $pengguna->id) }}" method="POST">
                    @csrf
                    @method('PATCH')

                    <div class="mb-4">
                        <label class="block font-semibold text-gray-700 mb-2">
                            Nama Pengguna
                        </label>

                        <input type="text"
                            name="name"
                            value="{{ old('name', $pengguna->name) }}"
                            required
                            class="w-full border-gray-300 rounded-lg focus:ring-pink-400 focus:border-pink-400">

                        @error('name')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-semibold text-gray-700 mb-2">
                            Email
                        </label>

                        <input type="email"
                            name="email"
                            value="{{ old('email', $pengguna->email) }}"
                            required
                            class="w-full border-gray-300 rounded-lg focus:ring-pink-400 focus:border-pink-400">

                        @error('email')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-6">
                        <label class="block font-semibold text-gray-700 mb-2">
                            Role Pengguna
                        </label>

                        @if($pengguna->id === auth()->id())

                            <input type="text"
                                value="{{ ucfirst($pengguna->role) }}"
                                disabled
                                class="w-full bg-gray-100 border-gray-300 rounded-lg">

                            <p class="text-sm text-gray-500 mt-1">
                                Role akun yang sedang digunakan tidak dapat diubah di halaman ini.
                            </p>

                        @else

                            <select name="role"
                                required
                                class="w-full border-gray-300 rounded-lg focus:ring-pink-400 focus:border-pink-400">

                                <option value="pengguna"
                                    {{ old('role', $pengguna->role) == 'pengguna' ? 'selected' : '' }}>
                                    Pengguna
                                </option>

                                <option value="admin"
                                    {{ old('role', $pengguna->role) == 'admin' ? 'selected' : '' }}>
                                    Admin
                                </option>

                            </select>

                            @error('role')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror

                        @endif
                    </div>

                    <div class="flex flex-wrap gap-3">

                        <button type="submit"
                            class="bg-pink-500 hover:bg-pink-600 text-white px-5 py-2 rounded-lg transition">
                            Simpan Perubahan
                        </button>

                        <a href="{{ route('pengguna.index') }}"
                            class="bg-gray-500 hover:bg-gray-600 text-white px-5 py-2 rounded-lg transition">
                            Batal
                        </a>

                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
