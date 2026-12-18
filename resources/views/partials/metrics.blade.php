@php
    $ram = round(($metrics['ram_used_mb'] ?? 0) / 1024, 1);
    $ramTotal = round(($metrics['ram_total_mb'] ?? 0) / 1024, 1);
    $cpu = $metrics['cpu_percent'] ?? 0;
    $class = $cards ? 'cc-card' : '';
@endphp
@if(empty($metrics))
    <p>Metrik server belum tersedia.</p>
@else
    @unless($capacityOnly ?? false)
        <x-progress-quota label="CPU" :used="$cpu" unit="%" :description="$cpu.'% dari '.($metrics['cpu_cores'] ?? '—').' core'" :class="$class" />
    @endunless
    <x-progress-quota label="RAM" :used="$ram" :total="$ramTotal" unit="GB" highlight :class="$class" />
    <x-progress-quota label="Disk" :used="$metrics['disk_used_gb'] ?? 0" :total="$metrics['disk_total_gb'] ?? 0" unit="GB" :class="$class" />
@endif
