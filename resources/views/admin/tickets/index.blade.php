@extends('layouts.app')
@section('title', 'Tiket bantuan — cloudcuy')
@section('page_title', 'Tiket bantuan')

@section('content')
<div class="heading">
    <div><h1>Tiket bantuan</h1><p>{{ $tickets->where('status','!=','closed')->count() }} tiket belum selesai.</p></div>
</div>
<div class="flex-between mb-2">
    <h3>Semua tiket</h3>
    <form><select class="form-control" aria-label="Filter tiket" name="status" onchange="this.form.submit()">
        @foreach([''=>'Semua status','unanswered'=>'Belum dibalas','open'=>'Dibuka','closed'=>'Selesai'] as $key=>$label)
            <option value="{{ $key }}" @selected($key===$statusFilter)>{{ $label }}</option>
        @endforeach
    </select></form>
</div>
@include('partials.tickets',['admin'=>true])
<div class="split mt-4">
    @include('partials.conversation',['admin'=>true,'prefix'=>'admin'])
    @if($customer = $activeTicket?->user)
        <aside class="cc-card">
            <h3 class="mb-2">Pelanggan</h3>
            <div class="row">Nama<strong>{{ $customer->name }}</strong></div>
            <div class="row">Layanan<strong>{{ $customer->services->pluck('label')->join(', ') ?: '—' }}</strong></div>
            <div class="row">Status<strong>{{ $customer->status === 'active' ? 'Aktif' : $customer->status }}</strong></div>
            <a class="btn mt-3" href="{{ route('admin.clients.show',$customer) }}">Lihat pelanggan</a>
        </aside>
    @endif
</div>
@endsection
