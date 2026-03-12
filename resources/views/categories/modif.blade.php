@extends('layouts.app')

@section('title', 'Modifier la catégorie - AppStock')

@section('content')
<div class="card" style="max-width: 600px; margin: 0 auto;">
    <h1 class="mb-4">Modifier la Catégorie</h1>

    @if($errors->any())
        <div class="alert alert-danger" style="background-color: #fef2f2; color: #991b1b; border: 1px solid #fee2e2;">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('categories.update', $category->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group mb-4">
            <label class="form-label">Nom de la Catégorie</label>
            <input type="text" name="nom_categorie" class="form-control" value="{{ old('nom_categorie', $category->nom_categorie) }}" style="width: 100%; padding: 0.75rem; border-radius: var(--radius-md); border: 1px solid var(--border-light);">
        </div>

        <div class="action-links" style="margin-top: 2rem;">
            <button type="submit" class="btn btn-primary">Mettre à jour</button>
            <a href="{{ route('categories.liste') }}" class="btn btn-secondary">Annuler</a>
        </div>
    </form>
</div>
@endsection
