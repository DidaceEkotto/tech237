<div>
    <h3 class="fw-bold mb-4">Modération des Forums</h3>
    <div class="jv-card p-3">
        <table class="table table-sm align-middle mb-0">
            <thead><tr><th>Sujet</th><th>Auteur</th><th>Réponses</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
                @foreach($topics as $t)
                    <tr>
                        <td class="fw-semibold small">{{ $t->title }}</td>
                        <td class="small text-muted">{{ $t->user?->name ?? 'Membre' }}</td>
                        <td class="small">{{ $t->replies_count }}</td>
                        <td class="text-end">
                            <button wire:click="togglePin({{ $t->id }})" class="btn btn-xs {{ $t->is_pinned ? 'btn-warning' : 'btn-outline-secondary' }}">
                                <i class="bi bi-pin-angle-fill"></i>
                            </button>
                            <button wire:click="delete({{ $t->id }})" class="btn btn-xs btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
