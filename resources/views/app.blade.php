<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description"
            content="HEMA delivers innovative engineering solutions for healthcare and industrial sectors with 20+ years of excellence. Hospital engineering, medical equipment, industrial solutions, and project management in Bangladesh." />
        <meta name="keywords"
            content="HEMA, hospital engineering, medical equipment, industrial solutions, project management, Bangladesh, healthcare" />
        <meta name="robots" content="index, follow" />
        <meta property="og:title" content="HEMA – Innovative Solutions for Healthcare & Industry" />
        <meta property="og:description"
            content="Delivering excellence in hospital engineering, medical equipment, and industrial project management across Bangladesh since 2000." />
        <meta property="og:type" content="website" />

        <title>HEMA – Innovative Solutions for Healthcare & Industry</title>

        <link rel="preconnect" href="https://fonts.googleapis.com" />
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-dark bg-white antialiased">
        <div id="app"></div>
    </body>
</html>
