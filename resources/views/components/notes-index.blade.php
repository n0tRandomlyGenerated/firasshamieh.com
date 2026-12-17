@props(['items', 'dark' => false])

<ol class="notes-index">
    @foreach ($items as $index => $note)
        <li data-reveal>
            <a href="/dev/notes/{{ $note['slug'] }}">
                <span class="note-number">N{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                <span class="note-title">{{ $note['title'] }}</span>
                <span class="note-line">{{ $note['line'] }}</span>
                <span class="note-year">{{ $note['year'] }} <i aria-hidden="true">↗</i></span>
            </a>
        </li>
    @endforeach
</ol>
