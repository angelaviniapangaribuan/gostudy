<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo-gostudy.jpg') }}">
    <title>{{ $title ?? 'GoStudy' }}</title>
    @livewireStyles
</head>
<body style="margin:0">
    {{ $slot }}
    @livewireScripts
</body>
</html>
