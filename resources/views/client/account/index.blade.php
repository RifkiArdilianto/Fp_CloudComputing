@extends('layouts.app')

@section('title', 'Akun — cloudcuy User')
@section('page_title', 'Akun')

@section('content')
<h1 class="mt-1">Akun</h1>
<p class="text-sm text-muted mb-3">Data diri dan keamanan akun.</p>

<div class="grid-2">
    <form action="{{ route('client.account.profile') }}" method="POST" class="cc-card">
        @csrf
        @method('PUT')
        <h3 class="mb-2">Data diri</h3>
        <div class="form-group">
            <label class="form-label">Nama lengkap</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control" required>
        </div>
        <div class="form-group">
            <label class="form-label">Nomor WhatsApp</label>
            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="form-control">
        </div>
        <div class="form-group">
            <label class="form-label">Email</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control" required>
            <div class="form-hint">Tagihan dan info layanan dikirim ke sini.</div>
        </div>
        <button type="submit" class="btn btn-primary">Simpan data</button>
    </form>

    <form action="{{ route('client.account.password') }}" method="POST" class="cc-card">
        @csrf
        @method('PUT')
        <h3 class="mb-2">Ganti password</h3>
        <div class="form-group">
            <label class="form-label">Password sekarang</label>
            <input type="password" name="current_password" class="form-control" required>
            @error('current_password') <div class="form-error">{{ $message }}</div> @enderror
        </div>
        <div class="form-group">
            <label class="form-label">Password baru</label>
            <input type="password" name="password" placeholder="Minimal 8 karakter" class="form-control" minlength="8" required>
            @error('password') <div class="form-error">{{ $message }}</div> @enderror
        </div>
        <div class="form-group">
            <label class="form-label">Ulangi password baru</label>
            <input type="password" name="password_confirmation" class="form-control" minlength="8" required>
        </div>
        <button type="submit" class="btn btn-green">Ganti password</button>
    </form>
</div>

<div class="cc-card mt-4 flex-between">
    <div>
        <h3>Tutup akun</h3>
        <div class="text-sm text-muted">Semua layanan berhenti dan datanya dihapus permanen.</div>
    </div>
    <form action="{{ route('client.account.destroy') }}" method="POST" onsubmit="return confirm('Yakin tutup akun permanen? Semua website dan data akan dihapus!')">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger">Tutup akun</button>
    </form>
</div>
@endsection
