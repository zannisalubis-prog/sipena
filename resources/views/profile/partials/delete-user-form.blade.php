
<section class="space-y-6">
    <header>
        <h2 class="text-lg font-bold text-red-600">
            ⚠️ Hapus Akun
        </h2>

        <p class="mt-2 text-sm text-gray-600">
            Jika akun dihapus, seluruh data dan informasi akun akan terhapus secara permanen.
            Pastikan Anda sudah menyimpan informasi penting sebelum melanjutkan.
        </p>
    </header>

    <div class="rounded-xl border border-red-200 bg-red-50 p-4">
        <p class="text-sm font-semibold text-red-700">
            Perhatian!
        </p>
        <p class="mt-1 text-sm text-red-600">
            Penghapusan akun tidak dapat dibatalkan.
        </p>
    </div>

    <x-danger-button
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
        class="rounded-xl"
    >
        🗑️ Hapus Akun
    </x-danger-button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
            @csrf
            @method('delete')

            <h2 class="text-lg font-bold text-red-600">
                Konfirmasi Penghapusan Akun
            </h2>

            <p class="mt-2 text-sm text-gray-600">
                Apakah Anda yakin ingin menghapus akun SIPENA ini?
                Semua data akun akan dihapus secara permanen.
                Masukkan password untuk mengonfirmasi tindakan ini.
            </p>

            <div class="mt-6">
                <x-input-label
                    for="password"
                    value="Masukkan Password"
                    class="font-semibold text-purple-800"
                />

                <x-text-input
                    id="password"
                    name="password"
                    type="password"
                    class="mt-2 block w-full rounded-xl border-pink-200 focus:border-pink-400 focus:ring-pink-300"
                    placeholder="Masukkan password Anda"
                />

                <x-input-error
                    :messages="$errors->userDeletion->get('password')"
                    class="mt-2"
                />
            </div>

            <div class="mt-6 flex flex-wrap justify-end gap-3">
                <x-secondary-button
                    x-on:click="$dispatch('close')"
                    class="rounded-xl"
                >
                    Batal
                </x-secondary-button>

                <x-danger-button class="rounded-xl">
                    🗑️ Ya, Hapus Akun
                </x-danger-button>
            </div>
        </form>
    </x-modal>
</section>
