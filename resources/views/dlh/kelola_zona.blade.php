@extends('layouts.app')

@section('content')
<div class="container" style="padding-top: 30px; padding-bottom: 50px;">
    <h1 style="font-size: 24px; font-weight: bold; margin-bottom: 20px;">Kelola Zona Tugas Supir</h1>

    @if(session('success'))
    <div style="background: #dcfce7; color: #166534; padding: 12px; border-radius: 8px; margin-bottom: 20px;">
        {{ session('success') }}
    </div>
    @endif

    <div class="glass" style="padding: 20px; border-radius: 12px;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="border-bottom: 2px solid #e5e7eb; text-align: left;">
                    <th style="padding: 10px;">Nama Supir</th>
                    <th style="padding: 10px;">Email</th>
                    <th style="padding: 10px;">Zona Tugas Saat Ini</th>
                    <th style="padding: 10px;">Ubah Zona</th>
                </tr>
            </thead>
            <tbody>
                @foreach($supirs as $supir)
                <tr style="border-bottom: 1px solid #e5e7eb;">
                    <td style="padding: 10px;">{{ $supir->name }}</td>
                    <td style="padding: 10px;">{{ $supir->email }}</td>
                    <td style="padding: 10px;">
                        <span
                            style="background: #e0f2fe; color: #0369a1; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: bold;">
                            {{ $supir->zona_tugas ?? 'Belum diatur' }}
                        </span>
                    </td>
                    <td style="padding: 10px;">
                        <form action="{{ route('dlh.update_zona', $supir->id) }}" method="POST"
                            style="display: flex; gap: 10px;">
                            @csrf
                            <select name="zona_tugas"
                                style="padding: 6px; border-radius: 6px; border: 1px solid #d1d5db;">
                                @foreach($kecamatanList as $kecamatan)
                                <option value="{{ $kecamatan }}"
                                    {{ $supir->zona_tugas == $kecamatan ? 'selected' : '' }}>
                                    {{ $kecamatan }}
                                </option>
                                @endforeach
                            </select>
                            <button type="submit" class="btn btn-primary"
                                style="padding: 6px 12px; font-size: 14px;">Simpan</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection