@extends('layouts.guest')

@section('title', ($isAdminLogin ? 'Masuk Admin' : 'Masuk ke panel') . ' — cloudcuy')

@section('content')
<div class="cc-card">
    <div class="flex-between mb-2">
        <h2 style="margin: 0; font-size: 1.45rem; font-weight: 800;">
            {{ $isAdminLogin ? 'Masuk admin' : 'Masuk ke panel' }}
        </h2>
        @if($isAdminLogin)
            <x-status-badge color="yellow">Admin</x-status-badge>
        @endif
    </div>
    <p class="text-sm text-muted mb-3">
        {{ $isAdminLogin ? 'Khusus pengelola server cloudcuy.' : 'Masuk untuk kelola website, database, dan tagihan.' }}
    </p>

    <form action="{{ route('login.post') }}" method="POST">
        @csrf
        <div class="form-group">
            <label class="form-label" for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control"
                   placeholder="{{ $isAdminLogin ? 'admin@cloudcuy.my.id' : 'nama@email.com' }}" required autofocus>
            @error('email')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label class="form-label" for="password">Password</label>
            <input id="password" type="password" name="password" class="form-control" placeholder="Minimal 8 karakter" required>
            @error('password')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="flex-between mb-3 text-sm">
            <label class="flex-center" style="cursor: pointer; gap: 6px;">
                <input type="checkbox" name="remember" value="1">
                <span>Tetap masuk di perangkat ini</span>
            </label>
            <a href="{{ route('password.request') }}" style="font-weight: 700; text-decoration: underline;">Lupa password?</a>
        </div>

        <button type="submit" class="btn btn-primary btn-block">Masuk</button>
    </form>

    <div class="mt-3 text-center text-sm text-muted" style="text-align: center;">
        @if($isAdminLogin)
            Bukan admin? <a href="{{ route('login') }}" style="font-weight: 700; color: var(--cc-ink); text-decoration: underline;">Masuk sebagai pelanggan</a>
        @else
            Belum punya akun? <a href="{{ route('register') }}" style="font-weight: 700; color: var(--cc-ink); text-decoration: underline;">Daftar</a>
            <div class="mt-1 text-xs">
                Pengelola server? <a href="{{ route('login', ['as' => 'admin']) }}" style="font-weight: 700; text-decoration: underline;">Masuk sebagai admin</a>
            </div>
        @endif
    </div>
</div>
@endsection
