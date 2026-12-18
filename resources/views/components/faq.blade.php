@props(['items'])
<div class="faq">
    @foreach($items as $question => $answer)
        <details @if($loop->first) open @endif>
            <summary>{{ $question }}<x-icon name="hero-down" /></summary>
            <p>{{ $answer }}</p>
        </details>
    @endforeach
</div>
