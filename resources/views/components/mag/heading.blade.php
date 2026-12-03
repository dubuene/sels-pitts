@props(['kicker', 'title', 'deck' => null, 'id' => null])

<div {{ $attributes->class('mag-head') }}>
    <p class="mag-kicker">{{ $kicker }}</p>
    <h2 @if ($id) id="{{ $id }}" @endif class="mag-title">{{ $title }}</h2>
    @if ($deck)<p class="mag-deck">{{ $deck }}</p>@endif
    <div class="mag-rule" aria-hidden="true"></div>
</div>
