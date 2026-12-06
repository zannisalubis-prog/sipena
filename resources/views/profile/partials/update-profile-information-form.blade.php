
<section>
    <header class="mb-6">
        <h2 class="text-lg font-bold text-purple-800">
            👤 Informasi Profil
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            Perbarui nama dan alamat email yang digunakan pada akun SIPENA Anda.
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <div>
            <x-input-label for="name" value="Nama Lengkap" class="text-purple-800 font-semibold" />

            <x-text-input
                id="name"
                name="name"
                type="text"
                class="mt-1 block w-full rounded-xl border-pink-200 focus:border-pink-400 focus:ring-pink-300"
                :value="old('name', $user->name)"
                required
                autofocus
                autocomplete="name"
            />

            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" value="Alamat Email" class="text-purple-800 font-semibold" />

            <x-text-input
                id="email"
                name="email"
                type="email"
                class="mt-1 block w-full rounded-xl border-pink-200 focus:border-pink-400 focus:ring-pink-300"
                :value="old('email', $user->email)"
                required
                autocomplete="username"
            />

            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-3 rounded-xl bg-pink-50 p-4">
                    <p class="text-sm text-purple-800">
                        Email Anda belum diverifikasi.
                    </p>

                    <button
                        form="send-verification"
                        class="mt-2 text-sm font-semibold text-pink-600 underline hover:text-purple-700">
                        Klik di sini untuk mengirim ulang email verifikasi.
                    </button>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 text-sm font-semibold text-green-600">
                            Link verifikasi baru berhasil dikirim ke email Anda.
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex flex-wrap items-center gap-4">
            <x-primary-button class="bg-gradient-to-r from-pink-500 to-purple-600 hover:from-pink-600 hover:to-purple-700 rounded-xl px-5 py-3">
                💾 Simpan Perubahan
            </x-primary-button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm font-semibold text-green-600"
                >
                    ✓ Perubahan profil berhasil disimpan.
                </p>
            @endif
        </div>
    </form>
</section>
