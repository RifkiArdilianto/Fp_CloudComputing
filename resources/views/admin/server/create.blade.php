<div class="heading">
    <div><h1>Buat container</h1><p>Biasanya dibuat otomatis saat pesanan VPS diterima. Pakai ini kalau perlu manual.</p></div>
</div>
<a class="back" href="{{ route('admin.server.index') }}">Kembali ke Server</a>
<div class="split">
    <form action="{{ route('admin.server.containers.store') }}" method="POST" class="cc-card stack">
        @csrf
        <div class="grid-2">
            <label><span class="form-label">Pemilik</span>
                <select name="user_id" class="form-control" required>
                    @foreach($clients as $client)
                        <option value="{{ $client->id }}" @selected(old('user_id')==$client->id)>{{ $client->name }} ({{ $client->email }})</option>
                    @endforeach
                </select>
            </label>
            <label><span class="form-label">Paket</span>
                <select name="hosting_package_id" class="form-control" required>
                    @foreach($vpsPackages as $package)
                        <option value="{{ $package->id }}" @selected(old('hosting_package_id')==$package->id)>{{ $package->name }}</option>
                    @endforeach
                </select>
            </label>
            <label><span class="form-label">Sistem operasi</span>
                <select name="os_image" class="form-control" required>
                    <option value="ubuntu-24.04">Ubuntu 24.04</option>
                    <option value="debian-12" @selected(old('os_image')==='debian-12')>Debian 12</option>
                </select>
            </label>
            <x-field label="IP statis" name="ip_address" placeholder="10.10.0.23" required />
        </div>
        <x-field label="Nama container" name="container_name" placeholder="ct-nama-256" required />
        <div class="flex-center">
            <button class="btn btn-primary">Buat container</button>
            <a class="btn" href="{{ route('admin.server.index') }}">Batal</a>
        </div>
    </form>
    <aside class="cc-card stack">
        <h3>Sisa server</h3>
        @include('partials.metrics',['capacityOnly'=>true,'cards'=>false])
        <p>Sisakan sedikit untuk web server dan database.</p>
    </aside>
</div>
