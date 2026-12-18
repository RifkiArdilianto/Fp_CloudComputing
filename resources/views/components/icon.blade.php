@props(['name'])
<img {{ $attributes->class('icon') }} src="{{ asset('assets/icons/'.$name.'.svg') }}" alt="">
