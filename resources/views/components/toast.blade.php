@if(session('success') || session('error') || session('info'))
    @php
        $type = session('error') ? 'red' : (session('info') ? 'blue' : 'green');
        $label = session('error') ? 'Gagal' : (session('info') ? 'Info' : 'Berhasil');
        $msg = session('error') ?? session('info') ?? session('success');
    @endphp
    <div id="cc-toast" class="cc-toast">
        <x-status-badge :color="$type">{{ $label }}</x-status-badge>
        <span class="text-sm" style="font-weight: 600;">{{ $msg }}</span>
    </div>
@endif
