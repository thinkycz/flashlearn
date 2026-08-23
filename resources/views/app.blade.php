<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <meta name="theme-color" content="#0d1920">
        <title inertia>{{ config('app.name', 'FlashLearn') }}</title>
        <link rel="icon" type="image/svg+xml" href="/logo.svg">
        <link rel="shortcut icon" href="/logo.svg">

        <!-- Scripts -->
        @routes
        @vite(['resources/js/app.js', "resources/js/Pages/{$page['component']}.vue"])
        @inertiaHead
    </head>
    <body>
        @inertia
    </body>
</html>
