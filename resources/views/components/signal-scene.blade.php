@props(['mode' => 'dev'])

<div class="signal-scene signal-scene--{{ $mode }}" data-signal-scene data-mode="{{ $mode }}" aria-hidden="true">
    <div class="signal-fallback">
        @for ($i = 0; $i < 22; $i++)
            <i style="--i: {{ $i }}"></i>
        @endfor
    </div>
    <canvas data-signal-canvas></canvas>
    <span class="scene-caption">CH {{ $mode === 'comedy' ? '02' : ($mode === 'batman' ? '03' : '01') }} / LIVE SIGNAL</span>
</div>
