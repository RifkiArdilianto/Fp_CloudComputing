@extends('layouts.guest')

@section('title', 'Lupa password? — cloudcuy')

@section('content')
<div class="cc-card">
    <h2 style="margin: 0; font-size: 1.45rem; font-weight: 800;">Lupa password?</h2>
    <p class="text-sm text-muted mb-3">Tulis email akunmu. Nanti kami kirim link buat bikin password baru.</p>

    <form action="{{ route('password.email') }}" method="POST">
        @csrf
        <div class="form-group">
            <label class="form-label" for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="nama@email.com" required>
            @error('email') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <button type="submit" class="btn btn-primary btn-block">Kirim link</button>
    </form>

    <div class="mt-3 text-sm" style="text-align: center;">
        <a href="{{ route('login') }}" style="font-weight: 700; text-decoration: underline;">Balik ke halaman masuk</a>
    </div>
</div>
@endsection
