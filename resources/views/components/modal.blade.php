@props([
    'id',
    'title' => 'Detail',
    'maxWidth' => '560px',
])

<div id="{{ $id }}" class="cc-modal-backdrop">
    <div class="cc-modal" style="max-width: {{ $maxWidth }};">
        <div class="flex-between mb-3">
            <h3 style="margin: 0; font-size: 1.1rem; font-weight: 800;">{{ $title }}</h3>
            <button type="button" class="btn btn-sm" data-modal-close>Tutup</button>
        </div>
        <div>
            {{ $slot }}
        </div>
    </div>
</div>
