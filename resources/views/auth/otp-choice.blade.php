<x-guest-layout>
    <div class="mb-5 text-center">
        <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-green-100 text-green-700 text-2xl mb-2">✓</div>
        <h2 class="text-xl font-extrabold text-gray-900">Verifikasi Berhasil</h2>
        <p class="text-sm text-gray-500 mt-1">
            Anda sudah masuk sebagai <strong>{{ auth()->user()->name }}</strong>. Pilih apakah ingin mengganti password baru atau tetap menggunakan password sebelumnya.
        </p>
    </div>

    <!-- Opsi 1: Reset Password Baru -->
    <form method="POST" action="{{ route('password.otp.reset') }}" class="space-y-3 pb-4 border-b border-gray-200">
        @csrf
        <div class="text-xs font-bold uppercase tracking-wider text-green-700">Opsi 1: Buat Password Baru</div>

        <div>
            <x-input-label for="password" value="Password Baru" />
            <x-text-input id="password" class="block mt-1 w-full rounded-xl" type="password" name="password"
                required autocomplete="new-password" placeholder="Minimal 8 karakter" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password_confirmation" value="Konfirmasi Password Baru" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full rounded-xl" type="password"
                name="password_confirmation" required autocomplete="new-password" placeholder="Ulangi password baru" />
        </div>

        <button type="submit"
            class="w-full py-3 px-4 rounded-xl bg-green-700 hover:bg-green-800 text-white font-bold text-sm shadow">
            Simpan Password Baru & Masuk
        </button>
    </form>

    <!-- Opsi 2: Gunakan Password Sebelumnya -->
    <form method="POST" action="{{ route('password.otp.keep') }}" class="pt-4">
        @csrf
        <div class="text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Opsi 2: Tetap Pakai Password Lama</div>
        <button type="submit"
            class="w-full py-3 px-4 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-800 font-bold text-sm border border-gray-300">
            Gunakan Password Sebelumnya Saja →
        </button>
    </form>
</x-guest-layout>
