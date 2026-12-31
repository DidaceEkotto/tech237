<div class="jv-card p-4 shadow-sm" style="width: 100%; max-width: 400px;">
    <div class="text-center mb-4">
        <span class="px-3 py-1 rounded text-white fw-bold" style="background: #da460b;">JV Admin</span>
        <h4 class="fw-bold mt-3 mb-1">Administration</h4>
        <p class="text-muted small mb-0">Connectez-vous pour gérer JV237</p>
    </div>

    @if(session('error'))
        <div class="alert alert-danger py-2 small">{{ session('error') }}</div>
    @endif

    <form wire:submit.prevent="login">
        <div class="mb-3">
            <label class="form-label small fw-bold">Email</label>
            <input type="email" wire:model="email" class="form-control" placeholder="admin@jv237.com" required>
            @error('email') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3">
            <label class="form-label small fw-bold">Mot de passe</label>
            <input type="password" wire:model="password" class="form-control" required>
        </div>
        <button type="submit" class="btn w-100 fw-bold text-white rounded-pill py-2" style="background-color: #da460b;">
            <span wire:loading.remove>Connexion</span>
            <span wire:loading>Vérification...</span>
        </button>
    </form>
</div>
