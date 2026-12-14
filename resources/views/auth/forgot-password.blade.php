<x-guest-layout>
    <div class="mb-5 text-center">
        <h2 class="text-xl font-extrabold text-gray-900">Lupa Kata Sandi</h2>
        <p class="text-sm text-gray-500 mt-1">
            Masukkan alamat Gmail akun Anda. Kami akan mengirimkan kode verifikasi 6 digit.
        </p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf

        <div>
            <x-input-label for="email" value="Alamat Email (Gmail)" />
            <x-text-input id="email" class="block mt-1 w-full rounded-xl" type="email" name="email"
                :value="old('email')" required autofocus placeholder="nama@gmail.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <button type="submit"
            class="w-full py-3 px-4 rounded-xl bg-green-700 hover:bg-green-800 text-white font-bold text-sm shadow">
            Kirim Kode Verifikasi
        </button>

        <div class="text-center pt-2">
            <a href="{{ route('login') }}" class="text-sm text-green-700 font-semibold hover:underline">
                ← Kembali ke Login
            </a>
        </div>
    </form>
</x-guest-layout>
