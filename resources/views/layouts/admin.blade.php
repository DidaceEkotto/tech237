<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Administration' }} | JV237 Admin</title>
    <link rel="stylesheet" href="{{ asset('assets/css/poppins.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/jv-theme.css') }}">
    @livewireStyles
</head>
<body class="jv-body">
    <div class="d-flex min-vh-100">
        <!-- Sidebar -->
        <aside class="d-flex flex-column p-3 text-white" style="width: 245px; background-color: #232225; flex-shrink: 0;">
            <a href="{{ route('admin.dashboard') }}" class="text-white text-decoration-none fw-bold fs-5 mb-4 d-flex align-items-center gap-2">
                <span class="px-2 py-0 rounded" style="background: #da460b;">JV</span>
                <span>Admin Panel</span>
            </a>

            <ul class="nav nav-pills flex-column gap-1 mb-auto small">
                <li>
                    <a href="{{ route('admin.dashboard') }}" wire:navigate class="nav-link text-white {{ request()->routeIs('admin.dashboard') ? 'active bg-danger' : '' }}">
                        <i class="bi bi-speedometer2 me-2"></i> Tableau de bord
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.articles.index') }}" wire:navigate class="nav-link text-white {{ request()->routeIs('admin.articles.*') ? 'active bg-danger' : '' }}">
                        <i class="bi bi-newspaper me-2"></i> Articles &amp; Tests
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.games.index') }}" wire:navigate class="nav-link text-white {{ request()->routeIs('admin.games.*') ? 'active bg-danger' : '' }}">
                        <i class="bi bi-controller me-2"></i> Jeux Vidéo
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.categories.index') }}" wire:navigate class="nav-link text-white {{ request()->routeIs('admin.categories.*') ? 'active bg-danger' : '' }}">
                        <i class="bi bi-tags me-2"></i> Catégories
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.forums.index') }}" wire:navigate class="nav-link text-white {{ request()->routeIs('admin.forums.*') ? 'active bg-danger' : '' }}">
                        <i class="bi bi-chat-dots me-2"></i> Forums
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.settings.index') }}" wire:navigate class="nav-link text-white {{ request()->routeIs('admin.settings.*') ? 'active bg-danger' : '' }}">
                        <i class="bi bi-gear me-2"></i> Paramètres
                    </a>
                </li>
            </ul>

            <div class="pt-3 border-top border-secondary">
                <a href="/" target="_blank" class="btn btn-sm btn-outline-light w-100 mb-2">
                    <i class="bi bi-box-arrow-up-right me-1"></i> Voir le site
                </a>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-danger w-100">Déconnexion</button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-grow-1 p-4 overflow-auto">
            @if(session('success'))
                <div class="alert alert-success py-2 small">{{ session('success') }}</div>
            @endif
            {{ $slot }}
        </div>
    </div>

    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    @livewireScripts
</body>
</html>
