<div>
    <h3 class="fw-bold mb-4">Tableau de bord JV237</h3>

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="jv-card p-3">
                <div class="small text-muted">Articles &amp; Tests</div>
                <div class="fs-2 fw-bold">{{ $articlesCount }}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="jv-card p-3">
                <div class="small text-muted">Jeux Vidéo</div>
                <div class="fs-2 fw-bold">{{ $gamesCount }}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="jv-card p-3">
                <div class="small text-muted">Sujets Forum</div>
                <div class="fs-2 fw-bold">{{ $topicsCount }}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="jv-card p-3">
                <div class="small text-muted">Membres</div>
                <div class="fs-2 fw-bold">{{ $usersCount }}</div>
            </div>
        </div>
    </div>

    <div class="jv-card p-3">
        <h5 class="fw-bold mb-3">Dernières publications</h5>
        <div class="table-responsive">
            <table class="table table-sm align-middle mb-0">
                <thead>
                    <tr>
                        <th>Titre</th>
                        <th>Type</th>
                        <th>Catégorie</th>
                        <th>Vues</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentArticles as $a)
                        <tr>
                            <td class="fw-semibold">{{ $a->title }}</td>
                            <td><span class="badge bg-dark">{{ $a->type }}</span></td>
                            <td>{{ $a->category?->name ?? '-' }}</td>
                            <td>{{ $a->views_count }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
