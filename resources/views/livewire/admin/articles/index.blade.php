<div>
    <h3 class="fw-bold mb-4">Gestion des Articles &amp; Tests</h3>
    <div class="row g-4">
        <div class="col-lg-5">
            <div class="jv-card p-3">
                <h6 class="fw-bold mb-3">{{ $articleId ? 'Modifier l\'article' : 'Nouvel article' }}</h6>
                <form wire:submit.prevent="save">
                    <div class="mb-2">
                        <label class="form-label small fw-bold">Titre *</label>
                        <input type="text" wire:model="title" class="form-control form-control-sm" required>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label small fw-bold">Type</label>
                            <select wire:model.live="type" class="form-select form-select-sm">
                                <option value="news">News</option>
                                <option value="test">Test (/20)</option>
                                <option value="astuce">Astuce / Soluce</option>
                                <option value="video">Vidéo</option>
                                <option value="tech">High-Tech</option>
                                <option value="guide">Guide d'achat</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold">Catégorie</label>
                            <select wire:model="category_id" class="form-select form-select-sm">
                                <option value="">Aucune</option>
                                @foreach($categories as $c)
                                    <option value="{{ $c->id }}">{{ $c->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    @if($type === 'test')
                        <div class="mb-2">
                            <label class="form-label small fw-bold">Note (/20)</label>
                            <input type="number" min="0" max="20" wire:model="score" class="form-control form-control-sm">
                        </div>
                    @endif
                    <div class="mb-2">
                        <label class="form-label small fw-bold">Jeu lié</label>
                        <select wire:model="game_id" class="form-select form-select-sm">
                            <option value="">Aucun</option>
                            @foreach($games as $g)
                                <option value="{{ $g->id }}">{{ $g->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold">URL Image</label>
                        <input type="text" wire:model="featured_image" class="form-control form-control-sm" placeholder="https://...">
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold">Résumé</label>
                        <textarea wire:model="summary" rows="2" class="form-control form-control-sm"></textarea>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold">Contenu *</label>
                        <textarea wire:model="content" rows="4" class="form-control form-control-sm" required></textarea>
                    </div>
                    <div class="form-check mb-3">
                        <input type="checkbox" wire:model="is_featured" class="form-check-input" id="featArt">
                        <label class="form-check-label small" for="featArt">Mettre à la une (Hero)</label>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-sm text-white fw-bold px-3" style="background: #da460b;">Enregistrer</button>
                        @if($articleId)
                            <button type="button" wire:click="resetForm" class="btn btn-sm btn-light border">Annuler</button>
                        @endif
                    </div>
                </form>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="jv-card p-3">
                <div wire:loading class="jv-skeleton w-100 mb-3" style="height: 36px;"></div>
                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0">
                        <thead>
                            <tr><th>Titre</th><th>Type</th><th>Vues</th><th class="text-end">Actions</th></tr>
                        </thead>
                        <tbody>
                            @foreach($articles as $a)
                                <tr>
                                    <td class="small fw-semibold">{{ $a->title }}</td>
                                    <td><span class="badge bg-dark">{{ $a->type }}</span></td>
                                    <td class="small">{{ $a->views_count }}</td>
                                    <td class="text-end text-nowrap">
                                        <button wire:click="edit({{ $a->id }})" class="btn btn-xs btn-outline-primary"><i class="bi bi-pencil"></i></button>
                                        <button wire:click="delete({{ $a->id }})" class="btn btn-xs btn-outline-danger"><i class="bi bi-trash"></i></button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
