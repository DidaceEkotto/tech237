<div>
    <h3 class="fw-bold mb-4">Paramètres du site</h3>
    <div class="jv-card p-4" style="max-width: 560px;">
        <form wire:submit.prevent="save">
            <div class="mb-3">
                <label class="form-label small fw-bold">Nom du site</label>
                <input type="text" wire:model="site_name" class="form-control">
            </div>
            <div class="mb-3">
                <label class="form-label small fw-bold">Slogan</label>
                <input type="text" wire:model="tagline" class="form-control">
            </div>
            <div class="mb-3">
                <label class="form-label small fw-bold">Description SEO</label>
                <textarea wire:model="meta_description" rows="3" class="form-control"></textarea>
            </div>
            <button type="submit" class="btn text-white fw-bold px-4 rounded-pill" style="background: #da460b;">Enregistrer</button>
        </form>
    </div>
</div>
