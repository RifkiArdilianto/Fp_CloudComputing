@extends('layouts.guest')
@section('title', 'Daftar akun — cloudcuy')
@section('content')
<form class="stack" action="{{ route('register.post') }}" method="POST">
    @csrf
    <h1>Daftar akun</h1>
    <x-field label="Nama lengkap" name="name" placeholder="Nama kamu" required />
    <x-field label="Email" name="email" type="email" placeholder="nama@email.com" required />
    <x-field label="Password" name="password" type="password" placeholder="Minimal 8 karakter" minlength="8" required />
    <button class="btn btn-primary btn-lg">Daftar</button>
    <p>Sudah punya akun? <strong><a href="{{ route('login') }}">Masuk</a></strong></p>
</form>
@endsection
