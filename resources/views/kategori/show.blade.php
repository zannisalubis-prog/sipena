<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-pink-700 leading-tight">
            Detail Kategori Materi
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-gradient-to-r from-pink-100 to-purple-100 p-6 rounded-xl shadow">

                <h2 class="text-2xl font-bold text-pink-800 mb-5">
                    Detail Kategori
                </h2>

                <div class="bg-white p-5 rounded-lg">
                    <p class="font-semibold text-gray-700">Nama Kategori</p>
                    <p class="mb-5">{{ $kategori->nama }}</p>

                    <p class="font-semibold text-gray-700">Deskripsi</p>
                    <p>{{ $kategori->deskripsi ?? '-' }}</p>
                </div>

                <a href="{{ route('kategori.index') }}"
                   class="inline-block bg-purple-600 text-white px-6 py-3 rounded-lg mt-5">
                    Kembali
                </a>

            </div>
        </div>
    </div>
</x-app-layout>