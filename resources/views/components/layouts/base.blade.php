<!DOCTYPE html>
<html lang="id" class="h-full bg-medical-bg">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Sistem Pakar Identifikasi Penyakit Kulit' }} — Forward Chaining</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-full flex flex-col text-medical-text font-sans antialiased bg-medical-bg bg-medical-dots selection:bg-accent/25 selection:text-primary-dark">
    {{ $slot }}

    @livewireScripts
</body>
</html>
