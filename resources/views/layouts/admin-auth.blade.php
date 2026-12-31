<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion Admin | JV237</title>
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/jv-theme.css') }}">
    @livewireStyles
</head>
<body class="jv-body d-flex align-items-center justify-content-center min-vh-100">
    {{ $slot }}
    @livewireScripts
</body>
</html>
