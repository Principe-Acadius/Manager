<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Gestion de Stock')</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ time() }}">

    {{-- DataTables CSS --}}
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
</head>
<body>

    <nav class="navbar">
        <a href="{{ route('ventes.rapport') }}" class="brand">AppStock</a>
        <div class="nav-links">
            <a href="{{ route('ventes.accueil') }}">Analyses des données</a>
            <a href="{{ route('products.liste') }}">Produits</a>
            <a href="{{ route('categories.liste') }}">Catégories</a>
            <a href="{{ route('ventes.ajout') }}">Nouvelle Vente</a>
            <a href="{{ route('ventes.rapport') }}">Rapports</a>
            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-outline-danger btn-sm">Déconnexion</button>
            </form>
        </div>
    </nav>

    <div class="container">
        @yield('content')
    </div>

    {{-- ✅ jQuery + DataTables JS --}}
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

    <script>
        $(document).ready(function () {
            // ✅ Cible tous les tableaux qui ont la classe "datatable"
            // Ajoute class="datatable" sur n'importe quel tableau pour l'activer
            $('.datatable').DataTable({
                language: { url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/fr-FR.json' },
                pageLength: 10,
                order: [] // pas de tri automatique au chargement
            });
        });
    </script>

    {{-- ✅ Toasts — affichés une seule fois, en bas à droite --}}
    <div style="position: fixed; bottom: 1.5rem; right: 1.5rem; z-index: 9999; display: flex; flex-direction: column; gap: 0.75rem;">

        @if(session('success'))
        <div class="toast-msg" style="display: flex; align-items: center; gap: 0.75rem; background: #166534; color: #fff; padding: 1rem 1.25rem; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.15); min-width: 280px; max-width: 400px;">
            <span style="font-size: 1.2rem;">✅</span>
            <span style="flex: 1; font-size: 0.9rem;">{{ session('success') }}</span>
            <button onclick="this.parentElement.remove()" style="background: none; border: none; color: #fff; font-size: 1.1rem; cursor: pointer; line-height: 1;">✕</button>
        </div>
        @endif

        @if(session('error'))
        <div class="toast-msg" style="display: flex; align-items: center; gap: 0.75rem; background: #991b1b; color: #fff; padding: 1rem 1.25rem; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.15); min-width: 280px; max-width: 400px;">
            <span style="font-size: 1.2rem;">⛔</span>
            <span style="flex: 1; font-size: 0.9rem;">{{ session('error') }}</span>
            <button onclick="this.parentElement.remove()" style="background: none; border: none; color: #fff; font-size: 1.1rem; cursor: pointer; line-height: 1;">✕</button>
        </div>
        @endif

    </div>

    {{-- ✅ Disparition automatique après 4 secondes --}}
    <script>
        document.querySelectorAll('.toast-msg').forEach(function (toast) {
            setTimeout(function () {
                toast.style.transition = 'opacity 0.5s';
                toast.style.opacity = '0';
                setTimeout(() => toast.remove(), 500);
            }, 4000);
        });
    </script>

</body>
</html>