<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('code') · SIPLAN</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="d-flex align-items-center justify-content-center" style="min-height:100vh">
<div class="text-center px-3" style="max-width:460px">
    <div class="error-code">@yield('code')</div>
    <h1 class="h4 mt-3">@yield('heading')</h1>
    <p class="text-muted">@yield('message')</p>
    <a href="{{ url('/') }}" class="btn btn-primary mt-2"><i class="bi bi-house me-1"></i>Kembali ke beranda</a>
</div>
</body>
</html>
