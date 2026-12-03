@extends('layouts.app')

@section('content')
<main class="container page-wrap" style="padding-bottom: 100px; padding: 20px;">

    @if(session('status') === 'profile-updated')
    <div
        style="background: var(--em-soft); color: var(--em-ink); padding: 12px; border-radius: 8px; margin-bottom: 20px;">
        Profil berhasil diperbarui!
    </div>
    @endif

    <!-- 🔥 TAMPILAN PROFIL (READ ONLY) -->
    <div id="viewProfil" class="glass" style="padding: 30px; border-radius: 12px; text-align: center;">
        <div
            style="width: 100px; height: 100px; background: #166534; border-radius: 50%; margin: 0 auto 15px; display: flex; align-items: center; justify-content: center; color: white; font-size: 2.5rem; font-weight: bold;">
            {{ substr($user->name, 0, 1) }}
        </div>
        <h2 style="margin-bottom: 5px;">{{ $user->name }}</h2>
        <p style="color: var(--muted); font-size: 0.9rem; margin-bottom: 15px;">{{ $user->email }}</p>

        <span class="badge"
            style="background: #dcfce7; color: #166534; padding: 6px 15px; border-radius: 20px; font-weight: bold; text-transform: uppercase;">
            {{ $user->role }}
        </span>

        <div style="margin-top: 25px;">
            <button type="button" onclick="toggleEdit()" class="btn btn-primary"
                style="width: 100%; max-width: 250px;">✏️ Edit Profil</button>
        </div>
    </div>

    <!-- 🔥 FORM EDIT (DISEMBUNYIKAN DULU) -->
    <!-- Perhatikan: Kita pakai style display: none; dan flex-direction -->
    <div id="formEdit" style="display: none; flex-direction: column; gap: 20px;">

        <button type="button" onclick="toggleEdit()" class="btn btn-ghost"
            style="margin-bottom: 5px; width: fit-content;">⬅️ Kembali ke Profil</button>

        <div class="glass" style="padding: 25px; border-radius: 12px;">
            <h3 style="margin-bottom: 15px; font-size: 1.1rem; color: var(--em-ink);">Informasi Akun</h3>
            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('patch')

                <div style="margin-bottom: 15px;">
                    <label style="font-size: 0.85rem; font-weight: bold; display: block; margin-bottom: 5px;">Nama
                        Lengkap</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                        style="width: 100%; padding: 10px; border: 1px solid var(--line); border-radius: 6px; background: var(--card-2); color: var(--text);">
                    @error('name') <span style="color: red; font-size: 0.8rem;">{{ $message }}</span> @enderror
                </div>

                <div style="margin-bottom: 20px;">
                    <label
                        style="font-size: 0.85rem; font-weight: bold; display: block; margin-bottom: 5px;">Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                        style="width: 100%; padding: 10px; border: 1px solid var(--line); border-radius: 6px; background: var(--card-2); color: var(--text);">
                    @error('email') <span style="color: red; font-size: 0.8rem;">{{ $message }}</span> @enderror
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%;">Simpan Perubahan</button>
            </form>
        </div>

        <div class="glass" style="padding: 25px; border-radius: 12px;">
            <h3 style="margin-bottom: 15px; font-size: 1.1rem; color: var(--em-ink);">Ubah Password</h3>
            <form method="POST" action="{{ route('password.update') }}">
                @csrf
                @method('put')

                <div style="margin-bottom: 15px;">
                    <label style="font-size: 0.85rem; font-weight: bold; display: block; margin-bottom: 5px;">Password
                        Saat Ini</label>
                    <input type="password" name="current_password" required
                        style="width: 100%; padding: 10px; border: 1px solid var(--line); border-radius: 6px; background: var(--card-2); color: var(--text);">
                    @error('current_password') <span style="color: red; font-size: 0.8rem;">{{ $message }}</span>
                    @enderror
                </div>

                <div style="margin-bottom: 15px;">
                    <label style="font-size: 0.85rem; font-weight: bold; display: block; margin-bottom: 5px;">Password
                        Baru</label>
                    <input type="password" name="password" required
                        style="width: 100%; padding: 10px; border: 1px solid var(--line); border-radius: 6px; background: var(--card-2); color: var(--text);">
                    @error('password') <span style="color: red; font-size: 0.8rem;">{{ $message }}</span> @enderror
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="font-size: 0.85rem; font-weight: bold; display: block; margin-bottom: 5px;">Konfirmasi
                        Password Baru</label>
                    <input type="password" name="password_confirmation" required
                        style="width: 100%; padding: 10px; border: 1px solid var(--line); border-radius: 6px; background: var(--card-2); color: var(--text);">
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%;">Ubah Password</button>
            </form>
        </div>
    </div>

</main>

<script>
function toggleEdit() {
    const view = document.getElementById('viewProfil');
    const form = document.getElementById('formEdit');

    // Cek apakah view profil lagi kelihatan
    if (view.style.display !== 'none') {
        view.style.display = 'none';
        form.style.display = 'flex'; // Munculin form
    } else {
        view.style.display = 'block'; // Munculin view
        form.style.display = 'none'; // Sembunyiin form
    }
}
</script>
@endsection