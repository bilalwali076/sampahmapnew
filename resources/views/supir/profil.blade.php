@extends('layouts.app')

@section('content')
<main class="container page-wrap" style="padding-bottom: 100px; padding: 20px;">
    <h1 class="page-head" style="margin-bottom: 20px;">Profil Saya</h1>

    <div class="glass" style="padding: 30px; border-radius: 12px; text-align: center;">
        <div
            style="width: 100px; height: 100px; background: #dcfce7; border-radius: 50%; margin: 0 auto 15px; display: flex; align-items: center; justify-content: center;">
            <svg class="i" style="width: 50px; height: 50px; color: #166534;">
                <use href="#i-user" />
            </svg>
        </div>
        <h2 style="margin-bottom: 5px;">{{ auth()->user()->name }}</h2>
        <p style="color: var(--muted); font-size: 0.9rem; margin-bottom: 20px;">{{ auth()->user()->email }}</p>
        <span class="badge" style="background: #166534; color: white; padding: 5px 15px; border-radius: 20px;">Supir
            Armada</span>
    </div>
</main>
@endsection