@extends('layouts.app')
@section('title', 'Bantuan — cloudcuy')
@section('page_title', 'Bantuan')

@section('content')
<div class="heading">
    <div><h1>Bantuan</h1><p>Tanya admin lewat tiket. Balasannya muncul di sini.</p></div>
    <a class="btn" href="{{ route('help.index') }}">Baca panduan</a>
</div>
<div class="split mb-3">
    @include('partials.conversation',['admin'=>false,'prefix'=>'client'])
    <form class="cc-card stack" method="POST" action="{{ route('client.tickets.store') }}">
        @csrf
        <h3>Tiket baru</h3>
        <label><span class="form-label">Soal apa</span>
            <select class="form-control" name="category">
                @foreach(['website'=>'Website','billing'=>'Tagihan','vps'=>'VPS','general'=>'Umum'] as $key=>$label)
                    <option value="{{ $key }}" @selected(old('category')===$key)>{{ $label }}</option>
                @endforeach
            </select>
        </label>
        <x-field label="Judul" name="subject" placeholder="Singkat aja" maxlength="150" required />
        <label><span class="form-label">Ceritain masalahnya</span><textarea class="form-control" name="message" placeholder="Kapan mulai dan apa yang muncul" rows="4" required maxlength="3000">{{ old('message') }}</textarea></label>
        <button class="btn btn-green">Kirim tiket</button>
    </form>
</div>
<h3 class="mb-2">Tiket sebelumnya</h3>
@include('partials.tickets',['admin'=>false,'tickets'=>$tickets->where('id','!=',$activeTicket?->id)])
@endsection
