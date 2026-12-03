@extends('layouts.app')

@section('content')
<main id="main" class="container report-container" style="padding-bottom: 120px;">
    <header class="page-head">
        <h1>Laporkan sampah liar</h1>
        <p>Bantu jaga Palembang tetap bersih. Tandai lokasinya, ceritakan kondisinya, dan kirim.</p>
    </header>

    <div class="report-layout">
        <section class="report-card glass" aria-labelledby="formTitle">
            <h2 id="formTitle" class="sr-only">Formulir laporan</h2>

            {{-- Notifikasi Sukses --}}
            @if(session('success'))
            <div
                style="background: var(--em-soft); color: var(--em-ink); padding: 12px; border-radius: 8px; margin-bottom: 20px; font-weight: bold; border: 1px solid var(--line-strong);">
                {{ session('success') }}
            </div>
            @endif

            {{-- Notifikasi Error Validasi --}}
            @if($errors->any())
            <div
                style="background: var(--rose-soft); color: var(--rose-ink); padding: 12px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #fca5a5;">
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <!-- Form Utama -->
            <form id="reportForm" action="{{ route('lapor.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <fieldset class="form-block">
                    <legend><svg class="i" aria-hidden="true">
                            <use href="#i-info" />
                        </svg> Tentang laporan</legend>
                    <div class="form-group">
                        <label for="reportType">Jenis laporan <span style="color: red;">*</span></label>
                        <select id="reportType" name="jenis_laporan" required>
                            <option value="">-- Pilih jenis laporan --</option>
                            <option value="Sampah liar" {{ old('jenis_laporan') == 'Sampah liar' ? 'selected' : '' }}>
                                Sampah liar</option>
                            <option value="Sampah menumpuk"
                                {{ old('jenis_laporan') == 'Sampah menumpuk' ? 'selected' : '' }}>Sampah menumpuk
                            </option>
                            <option value="Pembakaran sampah"
                                {{ old('jenis_laporan') == 'Pembakaran sampah' ? 'selected' : '' }}>Pembakaran sampah
                            </option>
                            <option value="Lainnya" {{ old('jenis_laporan') == 'Lainnya' ? 'selected' : '' }}>Lainnya
                            </option>
                        </select>
                    </div>
                </fieldset>

                <fieldset class="form-block">
                    <legend><svg class="i" aria-hidden="true">
                            <use href="#i-pin" />
                        </svg> Lokasi</legend>
                    <div class="form-group">
                        <label for="reportAddress">Alamat atau lokasi sampah <span style="color: red;">*</span></label>
                        <input type="text" id="reportAddress" name="alamat" value="{{ old('alamat') }}"
                            placeholder="Pilih lokasi melalui peta atau ketik alamat" maxlength="250" required
                            autocomplete="off">

                        <!-- 🔥 TOMBOL UTAMA (TUNGGAL) -->
                        <button type="button" id="useCurrentLocation" class="btn btn-ghost btn-pick"
                            style="margin-top: 10px; width: 100%;">
                            <svg class="i" aria-hidden="true">
                                <use href="#i-target" />
                            </svg> Pilih lokasi dari peta
                        </button>

                        <!-- Hidden inputs -->
                        <input type="hidden" id="tps_id" name="tps_id" value="{{ old('tps_id') }}">
                        <input type="hidden" id="latitude" name="latitude" value="{{ old('latitude') }}">
                        <input type="hidden" id="longitude" name="longitude" value="{{ old('longitude') }}">

                        <small id="locationMessage" class="help-text">Pilih titik lokasi pada peta agar koordinat
                            laporan lebih akurat.</small>

                        <!-- PEMILIHAN LOKASI MAP -->
                        <section id="locationPicker" class="location-picker" hidden style="margin-top: 15px;">
                            <div class="picker-head">
                                <div>
                                    <h3>Pilih titik lokasi laporan</h3>
                                    <p>Gunakan GPS atau ketuk titik pada peta tempat sampah ditemukan.</p>
                                </div>
                                <button type="button" id="getCurrentGPS" class="btn btn-glass btn-sm"
                                    style="margin-top: 10px;"><svg class="i" aria-hidden="true">
                                        <use href="#i-locate" />
                                    </svg> Gunakan GPS saya</button>
                            </div>
                            <!-- 🔥 TAMBAHKAN TULISAN PETUNJUK INI -->
                            <div
                                style="background: #e0f2fe; color: #0369a1; padding: 10px; border-radius: 6px; font-size: 14px; font-weight: bold; margin-bottom: 10px; border: 1px solid #bae6fd;">
                                👆 Silakan klik/ketuk pada peta untuk memilih lokasi. (Klik ikon TPS jika ingin melapor
                                TPS penuh).
                            </div>


                            <div id="reportMap" role="application" aria-label="Peta pemilihan lokasi laporan"
                                style="height: 300px; border-radius: 8px; margin-top: 10px; z-index: 1;"></div>

                            <p id="selectedCoordinates" class="coordinates-text"
                                style="margin-top: 10px; font-size: 0.875rem;">
                                {{ old('latitude') ? 'Koordinat tersimpan.' : 'Belum ada lokasi yang dipilih.' }}
                            </p>

                            <div class="location-actions" style="margin-top: 10px; display: flex; gap: 10px;">
                                <button type="button" id="confirmLocation" class="btn btn-primary" disabled>Gunakan
                                    lokasi ini</button>
                                <button type="button" id="cancelLocation" class="btn btn-ghost">Batal</button>
                            </div>
                        </section>
                    </div>
                </fieldset>

                <fieldset class="form-block">
                    <legend><svg class="i" aria-hidden="true">
                            <use href="#i-camera" />
                        </svg> Kondisi di lapangan</legend>
                    <div class="form-group">
                        <label for="reportDescription">Deskripsi laporan <span style="color: red;">*</span></label>
                        <textarea id="reportDescription" name="deskripsi" rows="4" maxlength="1000"
                            placeholder="Jelaskan kondisi dan perkiraan jumlah sampah..."
                            required>{{ old('deskripsi') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label for="reportPhoto">Foto sampah <span class="optional">(opsional)</span></label>
                        <input type="file" id="reportPhoto" name="foto" accept="image/*" class="file-input">
                        <small class="help-text">Foto dikompresi otomatis. Format JPG, PNG, atau WebP.</small>
                        <img id="photoPreview" alt="Pratinjau foto laporan" hidden
                            style="margin-top: 10px; max-height: 200px; border-radius: 8px; object-fit: cover;">
                    </div>
                </fieldset>

                <button type="submit" class="btn btn-primary btn-lg btn-block btn-submit"
                    style="margin-top: 20px;">Kirim laporan</button>
            </form>
        </section>

        <aside class="report-aside" aria-label="Panduan melapor">
            <section class="aside-card glass">
                <h2>Laporan yang mudah ditindak</h2>
                <ul class="tips">
                    <li><svg class="i" aria-hidden="true">
                            <use href="#i-pin" />
                        </svg>
                        <div><strong>Titik yang tepat</strong><span>Geser penanda ke tumpukan sampahnya.</span></div>
                    </li>
                    <li><svg class="i" aria-hidden="true">
                            <use href="#i-camera" />
                        </svg>
                        <div><strong>Foto yang jelas</strong><span>Ambil dari jarak yang menunjukkan ukuran
                                tumpukan.</span></div>
                    </li>
                </ul>
            </section>
        </aside>
    </div>
</main>
<script>
// Mengirim data TPS dari Laravel ke JavaScript
window.daftarTps = @json($tps ?? []);
</script>
@endsection

@push('js')
<script src="{{ asset('js/lapor.js') }}"></script>
@endpush