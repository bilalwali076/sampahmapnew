<x-guest-layout>
    <div class="mb-5 text-center">
        <h2 class="text-xl font-extrabold text-gray-900">Verifikasi Kode Gmail</h2>
        <p class="text-sm text-gray-500 mt-1">
            Masukkan kode 6 digit yang telah dikirim ke email Anda.
        </p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.otp.verify') }}" class="space-y-4">
        @csrf

        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" class="block mt-1 w-full rounded-xl bg-gray-50" type="email" name="email"
                :value="old('email', $email)" required readonly />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="code" value="Kode Verifikasi (6 Angka)" />
            <x-text-input id="code" class="block mt-1 w-full rounded-xl text-center text-2xl tracking-widest font-bold"
                type="text" inputmode="numeric" maxlength="6" name="code" :value="old('code')" required autofocus
                placeholder="000000" />
            <x-input-error :messages="$errors->get('code')" class="mt-2" />
        </div>

        <button type="submit"
            class="w-full py-3 px-4 rounded-xl bg-green-700 hover:bg-green-800 text-white font-bold text-sm shadow">
            Verifikasi & Masuk
        </button>

        <div class="text-center pt-2">
            <a href="{{ route('password.request') }}" class="text-sm text-green-700 font-semibold hover:underline">
                Kirim ulang kode
            </a>
        </div>
    </form>
</x-guest-layout>
