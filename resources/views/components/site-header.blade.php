@props(['active' => null])

<header class="site-header" data-site-header>
    <a class="brand" href="/" aria-label="Firas Shamieh, home">
        <span class="brand-mark" aria-hidden="true"><i></i><i></i><i></i><i></i></span>
        <span>Firas<br>Shamieh</span>
    </a>

    <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="site-nav" data-menu-toggle>
        <span class="menu-toggle-label">Menu</span>
        <span class="menu-toggle-icon" aria-hidden="true"><i></i><i></i></span>
    </button>

    <nav class="site-nav" id="site-nav" aria-label="Main navigation" data-site-nav>
        <a href="/dev#work" @if ($active === 'work') aria-current="page" @endif><span>01</span> Work</a>
        <a href="/dev#notes" @if ($active === 'notes') aria-current="page" @endif><span>02</span> Notes</a>
        <a href="/comedy" @if ($active === 'comedy') aria-current="page" @endif><span>03</span> Comedy</a>
        <a class="nav-contact" href="mailto:firas.shamieh@gmail.com">Email <span aria-hidden="true">↗</span></a>
    </nav>
</header>
