
<section>
    <header class="mb-6">
        <h2 class="text-lg font-bold text-purple-800">
            🔐 Keamanan Password
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            Ganti password akun Anda secara berkala agar akun SIPENA tetap aman.
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('put')

        <div>
            <x-input-label
                for="update_password_current_password"
                value="Password Saat Ini"
                class="font-semibold text-purple-800"
            />

            <x-text-input
                id="update_password_current_password"
                name="current_password"
                type="password"
                class="mt-1 block w-full rounded-xl border-pink-200 focus:border-pink-400 focus:ring-pink-300"
                autocomplete="current-password"
            />

            <x-input-error
                :messages="$errors->updatePassword->get('current_password')"
                class="mt-2"
            />
        </div>

        <div>
            <x-input-label
                for="update_password_password"
                value="Password Baru"
                class="font-semibold text-purple-800"
            />

            <x-text-input
                id="update_password_password"
                name="password"
                type="password"
                class="mt-1 block w-full rounded-xl border-pink-200 focus:border-pink-400 focus:ring-pink-300"
                autocomplete="new-password"
            />

            <x-input-error
                :messages="$errors->updatePassword->get('password')"
                class="mt-2"
            />
        </div>

        <div>
            <x-input-label
                for="update_password_password_confirmation"
                value="Konfirmasi Password Baru"
                class="font-semibold text-purple-800"
            />

            <x-text-input
                id="update_password_password_confirmation"
                name="password_confirmation"
                type="password"
                class="mt-1 block w-full rounded-xl border-pink-200 focus:border-pink-400 focus:ring-pink-300"
                autocomplete="new-password"
            />

            <x-input-error
                :messages="$errors->updatePassword->get('password_confirmation')"
                class="mt-2"
            />
        </div>

        <div class="flex flex-wrap items-center gap-4">
            <x-primary-button class="bg-gradient-to-r from-pink-500 to-purple-600 hover:from-pink-600 hover:to-purple-700 rounded-xl px-5 py-3">
                🔒 Simpan Password
            </x-primary-button>

            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm font-semibold text-green-600"
                >
                    ✓ Password berhasil diperbarui.
                </p>
            @endif
        </div>
    </form>
</section>
