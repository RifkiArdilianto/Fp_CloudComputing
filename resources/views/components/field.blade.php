@props(['label', 'name', 'type'=>'text', 'value'=>null])
<label class="form-group">
    <span class="form-label">{{ $label }}</span>
    <input name="{{ $name }}" type="{{ $type }}" {{ $attributes->class('form-control') }}
        @unless($type === 'password') value="{{ old($name, $value) }}" @endunless>
    @error($name)<span class="form-error">{{ $message }}</span>@enderror
</label>
