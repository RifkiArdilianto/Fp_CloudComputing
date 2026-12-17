@extends('layouts.public')

@section('title', 'Bayar ' . $invoice->invoice_number . ' — cloudcuy')

@section('content')
<section style="padding: 36px 0;">
    <div class="container" style="max-width: 780px;">
        <div class="flex-center text-sm mb-3">
            <span class="text-muted">1 Pesanan →</span>
            <x-status-badge color="yellow">2 Pembayaran</x-status-badge>
            <span class="text-muted">→ 3 Aktif</span>
        </div>

        <h1 style="margin: 0; font-size: 1.9rem; font-weight: 800;">Bayar Rp{{ number_format($invoice->amount, 0, ',', '.') }}</h1>
        <p class="text-sm text-muted mt-1">
            Tagihan <strong>{{ $invoice->invoice_number }}</strong> • {{ $invoice->description }}
        </p>

        <div class="cc-card mt-3">
            <div class="flex-center mb-3">
                <button type="button" class="btn btn-primary btn-sm" id="tab-qris-btn">QRIS</button>
                <button type="button" class="btn btn-sm" id="tab-bank-btn">Transfer bank</button>
            </div>

            <div id="tab-qris" class="cc-card-flat mb-3" style="text-align: center; background: #FFFDF7;">
                @if($setting?->qris_image_path)
                    <img src="{{ asset('storage/' . $setting->qris_image_path) }}" alt="QRIS cloudcuy" style="max-width: 220px; border: 2px solid #111; border-radius: 10px;">
                @else
                    <div style="width: 190px; height: 190px; margin: 0 auto; border: 2px dashed #111; border-radius: 12px; display: grid; place-items: center; font-weight: 700;">
                        QRIS cloudcuy
                    </div>
                @endif
                <p class="text-sm text-muted mt-2" style="margin-bottom: 0;">Scan pakai aplikasi bank atau e-wallet apa saja.</p>
            </div>

            <div id="tab-bank" class="cc-card-flat mb-3" style="display: none; background: #FFFDF7;">
                <div class="grid-2 text-sm">
                    <div><span class="text-muted">Bank:</span> <strong>{{ $setting?->bank_name ?? 'BCA' }}</strong></div>
                    <div><span class="text-muted">No. Rekening:</span> <strong class="font-mono">{{ $setting?->bank_account_number ?? '1234567890' }}</strong></div>
                    <div><span class="text-muted">Atas Nama:</span> <strong>{{ $setting?->bank_account_holder ?? 'cloudcuy Hosting' }}</strong></div>
                    <div><span class="text-muted">Jumlah:</span> <strong>Rp{{ number_format($invoice->amount, 0, ',', '.') }}</strong></div>
                </div>
            </div>

            <form action="{{ route('checkout.upload-proof', $invoice->invoice_number) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="payment_method" id="payment_method_input" value="qris">
                <div class="form-group">
                    <label class="form-label" for="payment_proof">Kirim bukti bayar (JPG, PNG, atau PDF, maks 2 MB)</label>
                    <input id="payment_proof" type="file" name="payment_proof" class="form-control" accept=".jpg,.jpeg,.png,.pdf" required>
                    @error('payment_proof') <div class="form-error">{{ $message }}</div> @enderror
                </div>
                <p class="text-xs text-muted mb-3">Setelah dikirim, admin mengecek pembayaranmu. Layanan aktif begitu pembayaran diterima.</p>
                <button type="submit" class="btn btn-primary btn-block">Kirim bukti bayar</button>
            </form>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    const qrisBtn = document.getElementById('tab-qris-btn');
    const bankBtn = document.getElementById('tab-bank-btn');
    const qrisBox = document.getElementById('tab-qris');
    const bankBox = document.getElementById('tab-bank');
    const methodInput = document.getElementById('payment_method_input');

    qrisBtn.addEventListener('click', () => {
        qrisBox.style.display = 'block';
        bankBox.style.display = 'none';
        qrisBtn.classList.add('btn-primary');
        bankBtn.classList.remove('btn-primary');
        methodInput.value = 'qris';
    });

    bankBtn.addEventListener('click', () => {
        qrisBox.style.display = 'none';
        bankBox.style.display = 'block';
        bankBtn.classList.add('btn-primary');
        qrisBtn.classList.remove('btn-primary');
        methodInput.value = 'bank_transfer';
    });
</script>
@endpush
