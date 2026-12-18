<div class="heading">
    <div><h1>Tambah atau ubah paket</h1><p>Perubahan harga berlaku di tagihan berikutnya.</p></div>
</div>
<a class="back" href="{{ route('admin.orders-packages.index') }}">Kembali ke Pesanan dan paket</a>
<form method="POST" class="cc-card stack package-form" action="{{ $package ? route('admin.packages.update',$package) : route('admin.packages.store') }}">
    @csrf
    @if($package) @method('PUT') @endif
    <div>
        <span class="form-label">Jenis paket</span>
        <div class="flex-center">
            @foreach(['hosting'=>'Web hosting','vps'=>'VPS'] as $type=>$label)
                <label class="flex-center"><input type="radio" name="type" value="{{ $type }}" @checked(old('type',$package?->type ?? 'hosting')===$type)>{{ $label }}</label>
            @endforeach
        </div>
    </div>
    <div class="grid-2">
        <x-field label="Nama paket" name="name" placeholder="Contoh: Cuy Pas" :value="$package?->name" required />
        <x-field label="Harga per bulan (Rp)" type="number" name="price_monthly" :value="$package?->price_monthly ?? 20000" min="0" required />
        <x-field label="Jumlah website" type="number" name="max_websites" :value="$package?->max_websites ?? 3" min="0" required />
        <x-field label="Disk (GB)" type="number" name="disk_gb" :value="($package?->disk_mb ?? 3072)/1024" min="0.25" step="any" required />
        <x-field label="Jumlah database" type="number" name="max_databases" :value="$package?->max_databases ?? 3" min="0" required />
        <x-field label="Jumlah akun FTP" type="number" name="max_ftp_accounts" :value="$package?->max_ftp_accounts ?? 3" min="0" required />
    </div>
    <div class="vps-ram">
        <x-field label="RAM (MB)" name="ram_mb" type="number" min="128" :value="$package?->ram_mb" />
    </div>
    <div class="flex-center">
        <label class="flex-center"><input type="checkbox" name="is_visible" value="1" @checked(old('is_visible',$package?->is_visible ?? true))>Tampilkan di website jualan</label>
        <label class="flex-center"><input type="checkbox" name="is_popular" value="1" @checked(old('is_popular',$package?->is_popular))>Paling pas</label>
    </div>
    <div class="flex-center">
        <button class="btn btn-primary">Simpan paket</button>
        <a class="btn" href="{{ route('admin.orders-packages.index') }}">Batal</a>
    </div>
</form>
