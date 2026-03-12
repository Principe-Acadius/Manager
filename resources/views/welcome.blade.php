@extends('layouts.app')

@section('title', 'Accueil - AppStock')

@section('content')
<div class="card text-center" style="margin-top: 2rem;">
    <h1>Gérez votre stock avec élégance</h1>
    <p class="mb-4">Une solution simple et intuitive pour le suivi de vos produits et catégories.</p>
    
    <div class="action-links" style="justify-content: center;">
        <a href="{{ route('products.liste') }}" class="btn btn-primary">Explorer les produits</a>
        <a href="{{ route('categories.liste') }}" class="btn btn-secondary">Voir les catégories</a>
    </div>
</div>
@endsection
