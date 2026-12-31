<div>
    <h3 class="fw-bold mb-4">Catégories</h3>
    <div class="row g-4">
        <div class="col-md-4">
            <div class="jv-card p-3">
                <form wire:submit.prevent="save">
                    <div class="mb-2">
                        <label class="form-label small fw-bold">Nom *</label>
                        <input type="text" wire:model="name" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Couleur</label>
                        <input type="color" wire:model="color" class="form-control form-control-sm">
                    </div>
                    <button type="submit" class="btn btn-sm text-white fw-bold w-100" style="background: #da460b;">Ajouter</button>
                </form>
            </div>
        </div>
        <div class="col-md-8">
            <div class="jv-card p-3">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Nom</th><th>Slug</th><th class="text-end">Actions</th></tr></thead>
                    <tbody>
                        @foreach($categories as $c)
                            <tr>
                                <td class="fw-semibold">{{ $c->name }}</td>
                                <td class="small text-muted">{{ $c->slug }}</td>
                                <td class="text-end">
                                    <button wire:click="delete({{ $c->id }})" class="btn btn-xs btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
