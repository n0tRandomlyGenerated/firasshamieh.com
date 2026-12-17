@props([
    'title' => 'Firas Shamieh',
    'description' => "Firas Shamieh is a software engineer in Beirut. Twelve years of production systems, most of them on the newsroom platform behind An-Nahar and L'Orient-Le Jour.",
    'theme' => null,
])

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    <meta name="description" content="{{ $description }}">
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body @class([$theme])>
    {{ $slot }}
</body>
</html>
