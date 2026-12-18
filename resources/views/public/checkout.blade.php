@extends('layouts.public')
@section('title', 'Selesaikan pesanan — cloudcuy')

@section('content')
@php
    $vps = $package->type === 'vps';
@endphp
<div class="container purchase">
    <h1 class="mb-3">Selesaikan pesanan</h1>
    <form method="POST" class="split checkout" action="{{ route('checkout.store') }}" data-price="{{ $package->price_monthly }}">
        @csrf
        <div class="stack">
            <section class="cc-card">
                <h3 class="mb-2"><label for="package">Paket</label></h3>
                <select id="package" class="form-control" name="hosting_package_id" onchange="location.assign(this.selectedOptions[0].dataset.url)">
                    @foreach($packages as $option)
                        <option value="{{ $option->id }}" data-url="{{ route('checkout.create',$option->slug) }}" @selected($option->is($package))>{{ $option->name }}, {{ $vps ? 'VPS' : 'web hosting' }}</option>
                    @endforeach
                </select>
            </section>
            <section class="cc-card">
                <h3 class="mb-2">Lama langganan</h3>
                <div class="grid-4 duration">
                    @foreach([1,3,6,12] as $months)
                        <label class="flex-center">
                            <input type="radio" name="duration_months" value="{{ $months }}" @checked(old('duration_months',1)==$months)>
                            <span><strong>{{ $months }} bulan</strong><br>Rp{{ number_format($package->price_monthly*$months,0,',','.') }}</span>
                        </label>
                    @endforeach
                </div>
            </section>
            <section class="cc-card stack">
                @if($vps)
                    <h3>Konfigurasi VPS</h3>
                    <label><span class="form-label">Sistem operasi</span><select name="vps_os" class="form-control"><option value="ubuntu-24.04">Ubuntu 24.04</option><option value="debian-12" @selected(old('vps_os')==='debian-12')>Debian 12</option></select></label>
                    <x-field label="Hostname VPS" name="vps_hostname" value="myvps" required />
                @else
                    <h3>Alamat website</h3>
                    <div class="flex-center choices">
                        @foreach(['subdomain'=>'Subdomain gratis','custom_domain'=>'Domain sendiri'] as $key=>$label)
                            <label class="flex-center"><input type="radio" name="domain_mode" value="{{ $key }}" @checked(old('domain_mode','subdomain')===$key)>{{ $label }}</label>
                        @endforeach
                    </div>
                    <label><span class="form-label" id="domain-label">Nama subdomain</span>
                        <span class="flex-center"><input class="form-control" placeholder="namakamu" name="target_domain" value="{{ old('target_domain') }}" required><span id="suffix">.{{ $setting?->primary_domain ?? 'cloudcuy.my.id' }}</span></span>
                    </label>
                    @error('target_domain')<span class="form-error">{{ $message }}</span>@enderror
                @endif
            </section>
            @guest
                <section class="cc-card">
                    <div class="flex-between mb-3"><h3>Data kamu</h3><a href="{{ route('login') }}">Sudah punya akun? Masuk</a></div>
                    <div class="grid-2">
                        <x-field label="Nama lengkap" name="name" placeholder="Nama kamu" required />
                        <x-field label="Nomor WhatsApp" name="phone" placeholder="08xx xxxx xxxx" required />
                        <x-field label="Email" name="email" type="email" placeholder="nama@email.com" required />
                        <x-field label="Buat password" name="password" type="password" minlength="8" placeholder="Minimal 8 karakter" required />
                    </div>
                </section>
            @endguest
        </div>
        <aside class="cc-card stack">
            <div class="flex-between"><h3>{{ $package->name }}</h3><a href="{{ route($vps ? 'packages.vps' : 'packages.hosting') }}">Bandingkan</a></div>
            @foreach($vps ? ['RAM'=>$package->ram_mb.' MB','Disk'=>$package->disk_mb/1024 .' GB','CPU'=>$package->cpu_cores.' core'] : ['Website'=>$package->max_websites,'Disk'=>$package->disk_mb/1024 .' GB','Database'=>$package->max_databases,'Akun FTP'=>$package->max_ftp_accounts] as $label=>$value)
                <div class="flex-between">{{ $label }}<strong>{{ $value }}</strong></div>
            @endforeach
            <div class="flex-between rule"><span>Rp{{ number_format($package->price_monthly,0,',','.') }} x <span id="months"></span> bulan</span><strong data-total></strong></div>
            @unless($vps)<div class="flex-between">SSL dan subdomain<strong>Gratis</strong></div>@endunless
            <div class="flex-between rule"><strong>Total</strong><span class="amount" data-total aria-live="polite"></span></div>
            <button class="btn btn-primary btn-lg">Lanjut bayar</button>
        </aside>
    </form>
</div>
@endsection
