@extends('layouts.guest')

@section('title', 'Daftar akun — cloudcuy')

@section('content')
<div class="cc-card">
    <h2 style="margin: 0; font-size: 1.45rem; font-weight: 800;">Daftar akun</h2>
    <p class="text-sm text-muted mb-3">Buat akun pelanggan baru untuk memesan hosting.</p>

    <form action="{{ route('register.post') }}" method="POST">
        @csrf
        <div class="form-group">
            <label class="form-label" for="name">Nama lengkap</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" class="form-control" placeholder="Nama kamu" required>
            @error('name') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label class="form-label" for="phone">Nomor WhatsApp (opsional)</label>
            <input id="phone" type="text" name="phone" value="{{ old('phone') }}" class="form-control" placeholder="08xx xxxx xxxx">
            @error('phone') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label class="form-label" for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="nama@email.com" required>
            @error('email') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label class="form-label" for="password">Password</label>
            <input id="password" type="password" name="password" class="form-control" placeholder="Minimal 8 karakter" required>
            @error('password') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <button type="submit" class="btn btn-primary btn-block">Daftar</button>
    </form>

    <div class="mt-3 text-sm text-muted" style="text-align: center;">
        Sudah punya akun? <a href="{{ route('login') }}" style="font-weight: 700; color: var(--cc-ink); text-decoration: underline;">Masuk</a>
    </div>
</div>
@endsection
