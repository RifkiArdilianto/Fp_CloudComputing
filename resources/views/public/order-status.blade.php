@extends('layouts.public')
@section('title', 'Status pesanan — cloudcuy')

@section('content')
@php
    $paid = $invoice->status === 'paid';
    $pending = $invoice->status === 'pending_verification';
    $step = $paid ? 5 : ($pending ? 3 : 2);
    $order = $invoice->order;
@endphp
<div class="container store-page">
    <div class="heading">
        <div>
            <h1>{{ $paid ? 'Layanan' : ($pending ? 'Bukti bayar' : 'Menunggu') }} <mark>{{ $paid ? 'sudah aktif' : ($pending ? 'sudah masuk' : 'pembayaran') }}</mark></h1>
            <p>{{ $paid ? 'Panel hosting kamu sudah siap dipakai.' : ($pending ? 'Tinggal nunggu admin ngecek.' : ($order?->rejection_reason ?? 'Kirim bukti pembayaran untuk melanjutkan.')) }}</p>
        </div>
        @if($pending)<b class="sticker mint">sabar ya cuy</b>@endif
    </div>
    <div class="split status">
        <div class="cc-card stack">
            @foreach([
                'Pesanan dibuat'=>$invoice->created_at?->locale('id')->translatedFormat('j F Y, H.i'),
                'Bukti bayar dikirim'=>$pending ? $invoice->updated_at?->locale('id')->translatedFormat('j F Y, H.i') : ($paid ? 'Bukti diterima.' : 'Menunggu bukti bayar.'),
                'Dicek admin'=>'Admin mencocokkan bukti dengan uang yang masuk.',
                'Layanan aktif'=>'Panel langsung bisa dipakai.'
            ] as $title=>$detail)
                <div class="flex-center">
                    <b class="number {{ $loop->iteration < $step ? 'green' : ($loop->iteration === $step ? 'yellow' : '') }}">
                        @if($loop->iteration < $step)<x-icon name="done" />@else {{ $loop->iteration }} @endif
                    </b>
                    <div><h4>{{ $title }}</h4><p class="mt-1">{{ $detail }}</p></div>
                </div>
            @endforeach
        </div>
        <div class="cc-card stack">
            <div class="flex-between"><h3>Pesanan {{ $invoice->invoice_number }}</h3><x-status-badge :color="$paid ? 'green' : 'yellow'">{{ $paid ? 'Lunas' : ($pending ? 'Sedang dicek' : 'Belum bayar') }}</x-status-badge></div>
            <div>
                @foreach(['Paket'=>$order?->package?->name ?? $invoice->service?->label,'Lama'=>($order?->duration_months ?? 1).' bulan','Alamat'=>$order?->target_domain ?? $order?->vps_hostname,'Total'=>'Rp'.number_format($invoice->amount,0,',','.')] as $label=>$value)
                    <div class="row">{{ $label }}<strong>{{ $value ?? '—' }}</strong></div>
                @endforeach
            </div>
            @if($step === 2)<a class="btn btn-primary" href="{{ route('checkout.pay',$invoice->invoice_number) }}">Bayar sekarang</a>
            @else<a class="btn btn-primary" href="{{ route('client.dashboard') }}">Buka panel</a>@endif
            <a class="btn" href="{{ route('help.index') }}">Tanya admin</a>
        </div>
    </div>
</div>
@endsection
