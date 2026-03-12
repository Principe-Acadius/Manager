@extends('layouts.app')

@section('title', 'Liste des catégories - AppStock')

@section('content')
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h1>Catégories d'Articles</h1>
        <a href="{{ route('categories.ajout') }}" class="btn btn-primary">+ Nouvelle Catégorie</a>
    </div>

    @if(session('error'))
        <div style="background:#fef2f2; color:#991b1b; border:1px solid #fee2e2; padding:1rem; border-radius:8px; margin-bottom:1.5rem;">
         {{ session('error') }}
        </div>
    @endif

    <form method="GET" action="{{ route('categories.liste') }}" class="mb-4" style="display: flex; gap: 1rem;">
        <input type="text" name="q" class="form-control" placeholder="Rechercher une catégorie..." value="{{ $q ?? '' }}" style="flex: 1; padding: 0.75rem; border-radius: var(--radius-md); border: 1px solid var(--border-light);">
        <button type="submit" class="btn btn-secondary">Rechercher</button>
    </form>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th style="width: 50px;">#</th>
                    <th>Nom de la Catégorie</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $category)
                    <tr>
                        <td style="color: var(--text-muted); font-size: 0.8rem;">{{ $category->id }}</td>
                        <td style="font-weight: 600;">{{ $category->nom_categorie }}</td>
                        <td style="text-align: right; display: flex; justify-content: flex-end; gap: 0.5rem;">

                            <a href="{{ route('categories.modif', $category->id) }}"
                               class="btn btn-secondary"
                               style="padding: 0.4rem 1rem; font-size: 0.875rem;">
                                Modifier
                            </a>

                            <form action="{{ route('categories.destroy', $category) }}" method="POST"
                                  onsubmit="return confirm('Supprimer la catégorie « {{ $category->nom_categorie }} » ?\nCette action est irréversible.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" style="padding: 0.4rem 1rem; font-size: 0.875rem;">Supprimer</button>
                            </form>

                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center" style="padding: 3rem; color: var(--text-muted);">Aucune catégorie trouvée.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection