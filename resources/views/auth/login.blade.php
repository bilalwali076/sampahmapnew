<x-guest-layout>
    <!-- Efek Background Gradasi (Ditaruh di belakang) -->
    <div class="absolute inset-0 bg-gradient-to-br from-green-900 via-green-700 to-green-500 z-[-1]"
        style="position: fixed; top: 0; left: 0; width: 100%; height: 100%;"></div>

    <!-- Kartu Login -->
    <div
        class="w-full sm:max-w-md mt-6 px-8 py-10 bg-white/95 backdrop-blur-md shadow-2xl overflow-hidden sm:rounded-2xl border border-white/20">

        <!-- Logo & Judul -->
        <div class="mb-8 text-center flex flex-col items-center">
            <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mb-4 shadow-inner">
                <svg class="w-8 h-8 text-green-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                    </path>
                </svg>
            </div>
            <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">SampahMap</h2>
            <p class="text-sm text-gray-500 mt-2 font-medium">Masuk untuk kelola tugas & laporan</p>
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}" class="space-y-6">
            @csrf

            <!-- Email Address -->
            <div>
                <label for="email" class="block font-bold text-sm text-gray-700 mb-2">Email</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207">
                            </path>
                        </svg>
                    </div>
                    <input id="email"
                        class="block w-full pl-10 rounded-xl border-gray-300 bg-gray-50 px-4 py-3 text-gray-900 focus:bg-white focus:border-green-500 focus:ring-2 focus:ring-green-200 transition-all"
                        type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                        placeholder="nama@email.com" />
                </div>
                <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-600" />
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="block font-bold text-sm text-gray-700 mb-2">Password</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
                            </path>
                        </svg>
                    </div>
                    <input id="password"
                        class="block w-full pl-10 rounded-xl border-gray-300 bg-gray-50 px-4 py-3 text-gray-900 focus:bg-white focus:border-green-500 focus:ring-2 focus:ring-green-200 transition-all"
                        type="password" name="password" required autocomplete="current-password"
                        placeholder="••••••••" />
                </div>
                <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-600" />
            </div>

            <!-- Remember Me & Forgot Password -->
            <div class="flex items-center justify-between mt-2">
                <label for="remember_me" class="inline-flex items-center cursor-pointer group">
                    <input id="remember_me" type="checkbox"
                        class="rounded border-gray-300 text-green-600 shadow-sm focus:ring-green-500 w-4 h-4"
                        name="remember">
                    <span class="ms-2 text-sm text-gray-600 group-hover:text-gray-900 transition-colors">Ingat
                        saya</span>
                </label>

                @if (Route::has('password.request'))
                <a class="text-sm text-green-600 hover:text-green-800 font-bold hover:underline transition-all"
                    href="{{ route('password.request') }}">
                    Lupa password?
                </a>
                @endif
            </div>

            <!-- Tombol Login -->
            <div>
                <button type="submit"
                    class="w-full flex justify-center items-center bg-gradient-to-r from-green-600 to-green-800 hover:from-green-700 hover:to-green-900 text-white font-extrabold text-lg py-3.5 px-4 rounded-xl shadow-lg hover:shadow-green-500/30 transition-all transform hover:-translate-y-0.5">
                    MASUK
                </button>
            </div>
        </form>

        <!-- Opsi Register -->
        <div class="mt-8 text-center text-sm text-gray-600">
            Belum punya akun?
            <a href="{{ route('register') }}"
                class="font-extrabold text-green-600 hover:text-green-800 hover:underline ml-1">
                Daftar sekarang
            </a>
        </div>
    </div>
</x-guest-layout>