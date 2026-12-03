@extends('layouts.app')

@section('content')
<main class="container page-wrap" style="padding-bottom: 100px; padding: 20px;">
    <h1 class="page-head" style="margin-bottom: 20px;">Manajemen User</h1>

    @if(session('success'))
    <div
        style="background: var(--em-soft); color: var(--em-ink); padding: 12px; border-radius: 8px; margin-bottom: 20px;">
        {{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div style="background: #fee2e2; color: #991b1b; padding: 12px; border-radius: 8px; margin-bottom: 20px;">
        {{ session('error') }}
    </div>
    @endif

    <!-- 🔥 FILTER ROLE -->
    <div style="display: flex; gap: 10px; margin-bottom: 20px; flex-wrap: wrap;">
        <a href="{{ route('dlh.users.index', ['role' => 'semua']) }}"
            class="btn {{ $roleFilter == 'semua' ? 'btn-primary' : 'btn-ghost' }} btn-sm">Semua</a>
        <a href="{{ route('dlh.users.index', ['role' => 'masyarakat']) }}"
            class="btn {{ $roleFilter == 'masyarakat' ? 'btn-primary' : 'btn-ghost' }} btn-sm">Masyarakat</a>
        <a href="{{ route('dlh.users.index', ['role' => 'supir']) }}"
            class="btn {{ $roleFilter == 'supir' ? 'btn-primary' : 'btn-ghost' }} btn-sm">Supir</a>
        <a href="{{ route('dlh.users.index', ['role' => 'dlh']) }}"
            class="btn {{ $roleFilter == 'dlh' ? 'btn-primary' : 'btn-ghost' }} btn-sm">Admin DLH</a>
    </div>

    <!-- Form Tambah User -->
    <div class="glass" style="padding: 20px; border-radius: 12px; margin-bottom: 30px;">
        <h3 style="margin-bottom: 15px;">Tambah User Baru</h3>
        <form action="{{ route('dlh.users.store') }}" method="POST" style="display: flex; gap: 10px; flex-wrap: wrap;">
            @csrf
            <input type="text" name="name" placeholder="Nama Lengkap" required
                style="flex: 1; min-width: 200px; padding: 10px; border-radius: 6px; border: 1px solid var(--line);">
            <input type="email" name="email" placeholder="Email" required
                style="flex: 1; min-width: 200px; padding: 10px; border-radius: 6px; border: 1px solid var(--line);">
            <input type="password" name="password" placeholder="Password" required
                style="flex: 1; min-width: 150px; padding: 10px; border-radius: 6px; border: 1px solid var(--line);">
            <select name="role" required style="padding: 10px; border-radius: 6px; border: 1px solid var(--line);">
                <option value="masyarakat">Masyarakat</option>
                <option value="supir">Supir</option>
                <option value="dlh">Admin DLH</option>
            </select>
            <button type="submit" class="btn btn-primary" style="padding: 10px 20px;">Tambah</button>
        </form>
    </div>

    <!-- Daftar User -->
    <h3 style="margin-bottom: 15px;">Daftar User ({{ ucfirst($roleFilter) }})</h3>
    <div style="display: flex; flex-direction: column; gap: 10px;">
        @forelse($users as $u)
        <div class="glass"
            style="display: flex; align-items: center; justify-content: space-between; padding: 15px; border-radius: 8px;">
            <div>
                <h4 style="margin: 0 0 3px 0;">{{ $u->name }}</h4>
                <p style="margin: 0; font-size: 0.8rem; color: var(--muted);">{{ $u->email }}</p>
            </div>

            <!-- Form Ubah Role -->
            <form action="{{ route('dlh.users.update_role', $u->id) }}" method="POST"
                style="display: flex; gap: 10px; align-items: center;">
                @csrf
                <select name="role" onchange="this.form.submit()"
                    style="padding: 6px; border-radius: 4px; border: 1px solid var(--line); font-size: 0.85rem; font-weight: bold; text-transform: uppercase;">
                    <option value="masyarakat" {{ $u->role == 'masyarakat' ? 'selected' : '' }}>MASYARAKAT</option>
                    <option value="supir" {{ $u->role == 'supir' ? 'selected' : '' }}>SUPIR</option>
                    <option value="dlh" {{ $u->role == 'dlh' ? 'selected' : '' }}>ADMIN DLH</option>
                </select>
            </form>
        </div>
        @empty
        <p style="text-align: center; color: var(--muted);">Belum ada user dengan role ini.</p>
        @endforelse
    </div>
</main>
@endsection