@extends('layouts.app')

@section('title', 'Login Petugas - Bea Cukai')

@section('content')
<div style="max-width: 420px; margin: 2rem auto;">
    <div class="table-card" style="padding: 2rem;">
        <span class="eyebrow">AKSES PETUGAS</span>
        <h2 style="margin-top: 0.25rem;">Login Petugas</h2>
        <p style="margin-bottom: 1.5rem;">Masuk untuk mengelola kunjungan dan melihat rekap data.</p>

        @if ($errors->any())
            <div style="background: #fee2e2; color: #b91c1c; padding: 0.75rem 1rem; border-radius: 8px; margin-bottom: 1rem;">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST">
            @csrf

            <div style="margin-bottom: 1rem;">
                <label for="email" style="display: block; font-weight: 600; margin-bottom: 0.35rem;">Email Petugas</label>
                <input
                    type="email"
                    name="email"
                    id="email"
                    value="{{ old('email') }}"
                    placeholder="petugas@beacukai.go.id"
                    required
                    autofocus
                    style="width: 100%; padding: 0.65rem 0.85rem; border: 1px solid #cbd5e1; border-radius: 8px;"
                >
            </div>

            <div style="margin-bottom: 1.25rem;">
                <label for="password" style="display: block; font-weight: 600; margin-bottom: 0.35rem;">Password</label>
                <input
                    type="password"
                    name="password"
                    id="password"
                    placeholder="••••••••"
                    required
                    style="width: 100%; padding: 0.65rem 0.85rem; border: 1px solid #cbd5e1; border-radius: 8px;"
                >
            </div>

            <button type="submit" class="btn-primary" style="width: 100%; justify-content: center;">
                Masuk ke Sistem
            </button>
        </form>
    </div>
</div>
@endsection