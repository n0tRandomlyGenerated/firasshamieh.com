@props([
    'title' => 'Firas Shamieh',
    'description' => 'Firas Shamieh is a software engineer and stand-up comedian in Beirut.',
    'section' => 'home',
    'active' => null,
    'footer' => true,
])

<!doctype html>
<html lang="en" class="no-js">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    <meta name="description" content="{{ $description }}">
    <meta name="theme-color" content="{{ $section === 'comedy' || $section === 'home' ? '#121310' : '#f2f3ee' }}">
    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:type" content="website">
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <script>document.documentElement.classList.replace('no-js', 'js');</script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="page-{{ $section }}" data-page="{{ $section }}">
    <a class="skip-link" href="#main-content">Skip to content</a>
    <div class="scroll-progress" aria-hidden="true"><span data-scroll-progress></span></div>
    <x-site-header :active="$active" />
    {{ $slot }}
    @if ($footer)
        <x-site-footer />
    @endif
</body>
</html>
