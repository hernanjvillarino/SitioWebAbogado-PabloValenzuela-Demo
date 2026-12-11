<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', $estudio['seo']['titulo'])</title>
<meta name="description" content="@yield('description', $estudio['seo']['descripcion'])">
<meta name="robots" content="@yield('robots', 'index, follow')">
<meta name="theme-color" content="#7d1d2c">
<meta name="format-detection" content="telephone=no">
<link rel="canonical" href="{{ url('/').'/' }}">
<link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
<link rel="icon" href="{{ asset('favicon.ico') }}" sizes="32x32">
<link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
<link rel="preload" href="{{ asset('assets/fonts/libre-caslon-display-latin-400-normal.woff2') }}" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="{{ asset('assets/fonts/inter-latin-400-normal.woff2') }}" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="{{ \App\Support\Asset::url('assets/css/site.css') }}">
@stack('head')
</head>
<body>
@yield('body')
</body>
</html>
