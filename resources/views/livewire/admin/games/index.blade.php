<div>
    <h3 class="fw-bold mb-4">Gestion des Jeux Vidéo</h3>
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="jv-card p-3">
                <form wire:submit.prevent="save">
                    <div class="mb-2">
                        <label class="form-label small fw-bold">Titre du jeu *</label>
                        <input type="text" wire:model="title" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold">Développeur</label>
                        <input type="text" wire:model="developer" class="form-control form-control-sm">
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-7">
                            <label class="form-label small fw-bold">Section</label>
                            <select wire:model="status" class="form-select form-select-sm">
                                <option value="released">Derniers sortis</option>
                                <option value="upcoming">Plus attendus</option>
                                <option value="popular">Plus populaires</option>
                            </select>
                        </div>
                        <div class="col-5">
                            <label class="form-label small fw-bold">Rang</label>
                            <input type="number" wire:model="rank_order" class="form-control form-control-sm">
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold">Image (URL)</label>
                        <input type="text" wire:model="cover_image" class="form-control form-control-sm">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Résumé</label>
                        <textarea wire:model="summary" rows="2" class="form-control form-control-sm"></textarea>
                    </div>
                    <button type="submit" class="btn btn-sm text-white fw-bold w-100" style="background: #da460b;">Enregistrer</button>
                </form>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="jv-card p-3">
                <table class="table table-sm align-middle mb-0">
                    <thead><tr><th>Jeu</th><th>Statut</th><th>Rang</th><th class="text-end">Actions</th></tr></thead>
                    <tbody>
                        @foreach($games as $g)
                            <tr>
                                <td class="fw-semibold small">{{ $g->title }}</td>
                                <td><span class="badge bg-secondary">{{ $g->status }}</span></td>
                                <td>{{ $g->rank_order }}</td>
                                <td class="text-end">
                                    <button wire:click="edit({{ $g->id }})" class="btn btn-xs btn-outline-primary"><i class="bi bi-pencil"></i></button>
                                    <button wire:click="delete({{ $g->id }})" class="btn btn-xs btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
