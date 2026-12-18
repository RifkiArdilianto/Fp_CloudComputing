@props(['label'=>null,'used'=>0,'total'=>100,'unit'=>'','highlight'=>false,'description'=>null])
@php
    $percent = $total > 0 ? max(0,min(100, $used / $total * 100)) : 0;
    $format = fn ($n) => number_format($n, floor($n) == $n ? 0 : 1, ',', '.');
@endphp
<div {{ $attributes->class('meter') }}>
    @if($label)
        <div class="flex-between mb-2">
            <span>{{ $label }}</span>
            <strong>{{ $description ?? ($unit === '%' ? $format($used).'%' : trim($format($used).' dari '.$format($total).' '.$unit)) }}</strong>
        </div>
    @endif
    <div class="progress-track">
        <div class="progress-fill {{ $highlight ? 'warn' : '' }}" style="width: {{ $percent }}%"></div>
    </div>
</div>
