@props([
    'title' => 'Firas Shamieh',
    'description' => 'Firas Shamieh is a software engineer and stand-up comedian in Beirut.',
])

<!doctype html>
<html lang="en" class="no-js">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    <meta name="description" content="{{ $description }}">
    <meta name="theme-color" content="#0b0c0b">
    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:type" content="website">
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <script>document.documentElement.classList.replace('no-js', 'js');</script>
    @vite(['resources/css/home-minimal.css', 'resources/js/home-minimal.js'])
</head>
<body class="minimal-home">
    <a class="home-skip-link" href="#home-content">Skip to content</a>
    {{ $slot }}
</body>
</html>
