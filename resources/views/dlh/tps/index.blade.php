@extends('layouts.app')

@section('content')
<main class="container page-wrap" style="padding: 20px; padding-bottom: 100px;">
    <h1 class="page-head" style="margin-bottom: 20px;">Tambah TPS</h1>

    @if(session('success'))
    <div
        style="background: var(--em-soft); color: var(--em-ink); padding: 12px; border-radius: 8px; margin-bottom: 20px;">
        {{ session('success') }}
    </div>
    @endif

    @if($errors->any())
    <div style="background: #fee2e2; color: #991b1b; padding: 12px; border-radius: 8px; margin-bottom: 20px;">
        <ul style="margin: 0; padding-left: 20px;">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('dlh.tps.store_batch') }}" method="POST" class="glass"
        style="padding: 20px; border-radius: 12px; margin-bottom: 30px;">
        @csrf
        <div id="tps-container" style="display: flex; flex-direction: column; gap: 15px;">
            <!-- Baris TPS Default -->
            <div class="tps-row"
                style="display: flex; gap: 10px; flex-wrap: wrap; background: var(--card-2); padding: 10px; border-radius: 8px; border: 1px solid var(--line);">
                <input type="text" name="tps[0][nama]" placeholder="Nama TPS" required
                    style="flex: 1; min-width: 150px; padding: 8px; border-radius: 4px; border: 1px solid var(--line);">
                <input type="text" name="tps[0][alamat]" placeholder="Alamat Lengkap" required
                    style="flex: 2; min-width: 200px; padding: 8px; border-radius: 4px; border: 1px solid var(--line);">
                <input type="text" name="tps[0][kecamatan]" placeholder="Kecamatan" required
                    style="flex: 1; min-width: 120px; padding: 8px; border-radius: 4px; border: 1px solid var(--line);">
                <input type="text" name="tps[0][latitude]" placeholder="Latitude" required
                    style="flex: 1; min-width: 100px; padding: 8px; border-radius: 4px; border: 1px solid var(--line);">
                <input type="text" name="tps[0][longitude]" placeholder="Longitude" required
                    style="flex: 1; min-width: 100px; padding: 8px; border-radius: 4px; border: 1px solid var(--line);">
                <button type="button" class="btn btn-ghost btn-sm" onclick="this.parentElement.remove()"
                    style="color: red;">Hapus</button>
            </div>
        </div>

        <div style="display: flex; gap: 10px; margin-top: 15px;">
            <button type="button" class="btn btn-ghost" onclick="tambahBaris()">+ Tambah Baris</button>
            <button type="submit" class="btn btn-primary" style="flex: 1;">Simpan Semua TPS</button>
        </div>
    </form>

    <!-- Daftar TPS -->
    <h3 style="margin-bottom: 15px;">Daftar TPS Terdaftar</h3>
    <div style="display: flex; flex-direction: column; gap: 10px;">
        @forelse($tps as $t)
        <div class="glass"
            style="display: flex; justify-content: space-between; align-items: center; padding: 15px; border-radius: 8px;">
            <div>
                <h4 style="margin: 0 0 3px 0;">{{ $t->nama }}</h4>
                <p style="margin: 0; font-size: 0.8rem; color: var(--muted);">{{ $t->alamat }} (Kec.
                    {{ $t->kecamatan }})</p>
            </div>
            <div style="display: flex; align-items: center; gap: 15px;">
                <div style="font-size: 0.75rem; color: var(--muted); text-align: right;">
                    Lat: {{ $t->latitude }}<br>Lng: {{ $t->longitude }}
                </div>
                <!-- 🔥 TOMBOL HAPUS TPS -->
                <form action="{{ route('dlh.tps.destroy', $t->id) }}" method="POST"
                    onsubmit="return confirm('Yakin hapus TPS ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-ghost btn-sm"
                        style="color: #dc2626; border-color: #dc2626;">Hapus</button>
                </form>
            </div>
        </div>
        @empty
        <p style="text-align: center; color: var(--muted);">Belum ada TPS terdaftar.</p>
        @endforelse
    </div>
</main>

<script>
let counter = 1;

function tambahBaris() {
    const container = document.getElementById('tps-container');
    const newRow = document.createElement('div');
    newRow.className = 'tps-row';
    newRow.style.cssText =
        'display: flex; gap: 10px; flex-wrap: wrap; background: var(--card-2); padding: 10px; border-radius: 8px; border: 1px solid var(--line);';
    newRow.innerHTML = `
            <input type="text" name="tps[${counter}][nama]" placeholder="Nama TPS" required style="flex: 1; min-width: 150px; padding: 8px; border-radius: 4px; border: 1px solid var(--line);">
            <input type="text" name="tps[${counter}][alamat]" placeholder="Alamat Lengkap" required style="flex: 2; min-width: 200px; padding: 8px; border-radius: 4px; border: 1px solid var(--line);">
            <input type="text" name="tps[${counter}][kecamatan]" placeholder="Kecamatan" required style="flex: 1; min-width: 120px; padding: 8px; border-radius: 4px; border: 1px solid var(--line);">
            <input type="text" name="tps[${counter}][latitude]" placeholder="Latitude" required style="flex: 1; min-width: 100px; padding: 8px; border-radius: 4px; border: 1px solid var(--line);">
            <input type="text" name="tps[${counter}][longitude]" placeholder="Longitude" required style="flex: 1; min-width: 100px; padding: 8px; border-radius: 4px; border: 1px solid var(--line);">
            <button type="button" class="btn btn-ghost btn-sm" onclick="this.parentElement.remove()" style="color: red;">Hapus</button>
        `;
    container.appendChild(newRow);
    counter++;
}
</script>
@endsection