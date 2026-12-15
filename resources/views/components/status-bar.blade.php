@props([
    'left' => 'Firas Shamieh · Software engineer',
    'state' => 'All systems operational',
    'right' => null,
])

<div class="statusbar">
    <div class="statusbar-inner">
        <span class="hide-sm">{{ $left }}</span>
        <span class="live"><span class="pulse">●</span> {{ $state }}</span>
        <span class="hide-sm">
            @if ($right)
                {{ $right }}
            @else
                Uptime <span id="uptime">12y 8m</span>
            @endif
        </span>
    </div>
</div>
