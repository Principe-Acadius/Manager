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

                            <button type="button" 
                                    class="btn-danger btn-open-modal" 
                                    data-id="{{ $category->id }}" 
                                    data-nom="{{ $category->nom_categorie }}"
                                    style="padding: 0.4rem 1rem; font-size: 0.875rem;">
                                Supprimer
                            </button>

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

<div id="deleteModal" style="display: none; background: rgba(0,0,0,0.5); position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; z-index: 1000; justify-content: center; align-items: center;">
    <div style="background: #fff; padding: 2rem; border-radius: 8px; max-width: 500px; width: 90%; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
        <h3 style="color: #dc2626; margin-top: 0;">Chemin de non-retour !</h3>
        <p style="margin-bottom: 1rem; color: #4b5563;">Cette action est irréversible. Pour supprimer cette catégorie, veuillez retaper son nom exact : <br><strong id="modalCategoryNameDisplay" style="color: #111827; font-size: 1.1em; user-select: none;"></strong></p>
        
        <form id="deleteForm" method="POST" action="">
            @csrf
            @method('DELETE')
            
            <input type="text" id="confirmNameInput" name="confirm_name" class="form-control" placeholder="Tapez le nom ici..." autocomplete="off" style="width: 100%; padding: 0.75rem; border-radius: var(--radius-md); border: 1px solid var(--border-light); margin-bottom: 1.5rem;" required>
            
            <div style="display: flex; justify-content: flex-end; gap: 1rem;">
                <button type="button" id="cancelDelete" class="btn btn-secondary">Annuler</button>
                <button type="submit" id="confirmDeleteBtn" class="btn" disabled style="background: #d1d5db; color: #6b7280; cursor: not-allowed; border: none;">
                    Oui, supprimer définitivement
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('deleteModal');
    const deleteForm = document.getElementById('deleteForm');
    const nameDisplay = document.getElementById('modalCategoryNameDisplay');
    const nameInput = document.getElementById('confirmNameInput');
    const confirmBtn = document.getElementById('confirmDeleteBtn');
    const cancelBtn = document.getElementById('cancelDelete');

    let currentExpectedName = '';

    document.querySelectorAll('.btn-open-modal').forEach(button => {
        button.addEventListener('click', function () {
            const categoryId = this.getAttribute('data-id');
            const categoryName = this.getAttribute('data-nom');

            currentExpectedName = categoryName;

            nameDisplay.textContent = categoryName;
            
            let baseUrl = "{{ route('categories.destroy', 'id_placeholder') }}";
            deleteForm.action = baseUrl.replace('id_placeholder', categoryId); 

            nameInput.value = '';
            confirmBtn.disabled = true;

            confirmBtn.style.background = '#d1d5db';
            confirmBtn.style.color = '#6b7280';
            confirmBtn.style.cursor = 'not-allowed';

            modal.style.display = 'flex';
        });
    });

    nameInput.addEventListener('input', function () {
        if (this.value === currentExpectedName) {
            confirmBtn.disabled = false;
            confirmBtn.style.background = '#dc2626';
            confirmBtn.style.color = '#fff';
            confirmBtn.style.cursor = 'pointer';
        } else {
            confirmBtn.disabled = true;
            confirmBtn.style.background = '#d1d5db';
            confirmBtn.style.color = '#6b7280';
            confirmBtn.style.cursor = 'not-allowed';
        }
    });

    cancelBtn.addEventListener('click', function () {
        modal.style.display = 'none';
        nameInput.value = '';
    });
    
    modal.addEventListener('click', function(e) {
        if(e.target === modal) {
            modal.style.display = 'none';
            nameInput.value = '';
        }
    });
});
</script>
@endsection