@extends('layouts.app')

@section('content')
<main class="container page-wrap" style="padding-bottom: 100px;">
    <h1 class="page-head" style="margin-bottom: 20px;">Kelola Zona Tugas Supir</h1>

    @if(session('success'))
    <div
        style="background: var(--em-soft); color: var(--em-ink); padding: 12px; border-radius: 8px; margin-bottom: 20px;">
        {{ session('success') }}
    </div>
    @endif

    <div class="glass" style="padding: 20px; border-radius: 12px; overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead>
                <tr style="border-bottom: 2px solid #e5e7eb;">
                    <th style="padding: 12px; font-weight: bold;">Nama Supir</th>
                    <th style="padding: 12px; font-weight: bold;">Email</th>
                    <th style="padding: 12px; font-weight: bold;">Zona Tugas Saat Ini</th>
                    <th style="padding: 12px; font-weight: bold;">Ubah Zona</th>
                </tr>
            </thead>
            <tbody>
                @foreach($supirs as $supir)
                <tr style="border-bottom: 1px solid #e5e7eb;">
                    <td style="padding: 12px;">{{ $supir->name }}</td>
                    <td style="padding: 12px;">{{ $supir->email }}</td>
                    <td style="padding: 12px;">
                        @if($supir->zona_tugas)
                        <span
                            style="background: #e0f2fe; color: #0369a1; padding: 4px 8px; border-radius: 4px; font-size: 0.8rem; font-weight: bold;">
                            {{ $supir->zona_tugas }}
                        </span>
                        @else
                        <span style="color: #ef4444; font-size: 0.8rem;">Belum diset</span>
                        @endif
                    </td>
                    <td style="padding: 12px;">
                        <form action="{{ route('dlh.update_zona', $supir->id) }}" method="POST"
                            style="display: flex; gap: 10px; align-items: center;">
                            @csrf
                            {{-- Atau sesuaikan dengan method di route-mu --}}

                            <select name="zona_tugas"
                                style="padding: 8px; border-radius: 6px; border: 1px solid #cbd5e1; min-width: 150px;">
                                <option value="" disabled {{ !$supir->zona_tugas ? 'selected' : '' }}>-- Pilih Zona --
                                </option>

                                {{-- 🔥 LOOPING OTOMATIS DARI DATABASE 🔥 --}}
                                @foreach($kecamatanList as $kecamatan)
                                <option value="{{ $kecamatan }}"
                                    {{ $supir->zona_tugas == $kecamatan ? 'selected' : '' }}>
                                    {{ $kecamatan }}
                                </option>
                                @endforeach
                            </select>

                            <button type="submit" class="btn btn-primary"
                                style="padding: 8px 16px; border-radius: 6px; background: #166534; color: white; border: none; cursor: pointer; font-weight: bold;">
                                Simpan
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</main>
@endsection