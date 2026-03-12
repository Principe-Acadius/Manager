@extends('layouts.app')

@section('title', 'Ajouter une catégorie - AppStock')

@section('content')
<div class="card" style="max-width: 600px; margin: 0 auto;">
    <h1 class="mb-4">Nouvelle Catégorie</h1>

    @if($errors->any())
        <div class="alert alert-danger" style="background-color: #fef2f2; color: #991b1b; border: 1px solid #fee2e2;">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('categories.store') }}" method="POST">
        @csrf
        <div class="form-group mb-4">
            <label class="form-label">Nom de la Catégorie</label>
            <input type="text" name="nom_categorie" class="form-control" value="{{ old('nom_categorie') }}" placeholder="Ex: Électronique, Alimentation..." style="width: 100%; padding: 0.75rem; border-radius: var(--radius-md); border: 1px solid var(--border-light);">
        </div>

        <div class="action-links" style="margin-top: 2rem;">
            <button type="submit" class="btn btn-primary">Créer la Catégorie</button>
            <a href="{{ route('categories.liste') }}" class="btn btn-secondary">Annuler</a>
        </div>
    </form>
</div>
@endsection
