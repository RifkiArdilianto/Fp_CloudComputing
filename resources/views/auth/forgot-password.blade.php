@extends('layouts.guest')
@section('title', 'Lupa password? — cloudcuy')
@section('content')
<form class="stack" action="{{ route('password.email') }}" method="POST">
    @csrf
    <h1>Lupa password?</h1>
    <p>Tulis email akunmu. Nanti kami kirim link buat bikin password baru.</p>
    <x-field label="Email" name="email" type="email" placeholder="nama@email.com" required />
    <button class="btn btn-primary btn-lg">Kirim link</button>
    <a href="{{ route('login') }}">Balik ke halaman masuk</a>
</form>
@endsection
