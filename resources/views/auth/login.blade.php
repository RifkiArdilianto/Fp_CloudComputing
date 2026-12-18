@extends('layouts.guest')
@section('title', ($isAdminLogin ? 'Masuk admin' : 'Masuk ke panel').' — cloudcuy')
@section('content')
<form class="stack" method="POST" action="{{ route('login.post', $isAdminLogin ? ['as'=>'admin'] : []) }}">
    @csrf
    <h1>{{ $isAdminLogin ? 'Masuk admin' : 'Masuk ke panel' }}</h1>
    @if($isAdminLogin)<p>Khusus pengelola server cloudcuy.</p>@endif
    <x-field :label="$isAdminLogin ? 'Email admin' : 'Email'" name="email" type="email" :placeholder="$isAdminLogin ? 'admin@cloudcuy.my.id' : 'nama@email.com'" autocomplete="username" required />
    <x-field label="Password" name="password" type="password" :placeholder="$isAdminLogin ? 'Password admin' : 'Minimal 8 karakter'" autocomplete="current-password" required />
    @unless($isAdminLogin)
        <label class="flex-center remember"><input type="checkbox" name="remember" value="1"> Tetap masuk di perangkat ini</label>
        <a href="{{ route('password.request') }}">Lupa password?</a>
    @endunless
    <button class="btn btn-primary btn-lg">Masuk</button>
    @if($isAdminLogin)
        <a href="{{ route('login') }}">Bukan admin? Masuk sebagai pelanggan</a>
    @else
        <p>Belum punya akun? <strong><a href="{{ route('register') }}">Daftar</a></strong></p>
    @endif
</form>
@endsection
