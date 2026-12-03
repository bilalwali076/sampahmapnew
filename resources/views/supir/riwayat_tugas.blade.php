@extends('layouts.app')

@section('content')
<main class="container page-wrap" style="padding-bottom: 100px; padding: 20px;">
    <h1 class="page-head" style="margin-bottom: 20px;">Riwayat Tugas</h1>

    <div class="glass" style="padding: 40px 20px; text-align: center; border-radius: 12px;">
        <svg class="i" style="width: 60px; height: 60px; color: var(--muted); margin-bottom: 15px;">
            <use href="#i-book" />
        </svg>
        <h3 style="color: var(--muted);">Belum ada riwayat tugas yang tercatat.</h3>
        <p style="color: var(--muted); font-size: 0.875rem; margin-top: 10px;">Tugas yang telah Anda selesaikan akan
            muncul di sini.</p>
    </div>
</main>
@endsection