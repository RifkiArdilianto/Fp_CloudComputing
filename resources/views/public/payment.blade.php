@extends('layouts.public')
@section('title', 'Pembayaran — cloudcuy')

@section('content')
<div class="container purchase">
    <div class="heading">
        <div>
            <h1>Bayar Rp{{ number_format($invoice->amount,0,',','.') }}</h1>
            <p>Tagihan {{ $invoice->invoice_number }}. {{ $invoice->description }}. Bayar sebelum {{ $invoice->due_at?->locale('id')->translatedFormat('j F Y, H.i') }}.</p>
        </div>
        <x-status-badge color="yellow">{{ ['unpaid'=>'Menunggu pembayaran','pending_verification'=>'Sedang dicek','paid'=>'Lunas','overdue'=>'Lewat jatuh tempo'][$invoice->status] ?? $invoice->status }}</x-status-badge>
    </div>
    <form class="grid-2 payment" action="{{ route('checkout.upload-proof',$invoice->invoice_number) }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="cc-card stack">
            <div class="tabs">
                @foreach(['qris'=>'QRIS','bank_transfer'=>'Transfer bank'] as $key=>$label)
                    <label><input type="radio" class="sr-only" name="payment_method" value="{{ $key }}" @checked(old('payment_method','qris')===$key)>{{ $label }}</label>
                @endforeach
            </div>
            <div class="qr">
                @if($setting?->qris_image_path)
                    <img src="{{ asset('storage/'.$setting->qris_image_path) }}" alt="QRIS cloudcuy">
                @else
                    <div>QRIS belum tersedia</div>
                @endif
                <p>Scan pakai aplikasi bank<br>atau e-wallet apa saja.</p>
            </div>
            <div class="bank">
                @foreach(['Bank'=>$setting?->bank_name,'Nomor rekening'=>$setting?->bank_account_number,'Atas nama'=>$setting?->bank_account_holder,'Jumlah'=>'Rp'.number_format($invoice->amount,0,',','.')] as $key=>$value)
                    <div class="row">{{ $key }}<strong>{{ $value ?? 'Belum diatur' }}</strong></div>
                @endforeach
            </div>
        </div>
        <div class="cc-card stack">
            <h3>Kirim bukti bayar</h3>
            <label class="dropzone">
                <input class="sr-only" type="file" name="payment_proof" accept=".jpg,.jpeg,.png,.pdf" required onchange="this.nextElementSibling.textContent=this.files[0]?.name || 'Pilih foto atau screenshot'">
                <strong>Pilih foto atau screenshot</strong>
                <small>JPG, PNG, atau PDF, maksimal 2 MB</small>
            </label>
            @error('payment_proof')<p class="form-error">{{ $message }}</p>@enderror
            <p>Setelah dikirim, admin mengecek pembayaranmu. Layanan aktif begitu pembayaran diterima.</p>
            <button class="btn btn-lg btn-primary">Kirim bukti bayar</button>
        </div>
    </form>
</div>
@endsection
