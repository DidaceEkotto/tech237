<template>
  <JvLayout>
    <Head :title="article.title" />

    <div class="container py-4">
      <!-- Breadcrumb -->
      <nav aria-label="breadcrumb" class="mb-3 small">
        <ol class="breadcrumb mb-0">
          <li class="breadcrumb-item"><Link href="/" class="text-decoration-none text-muted">Accueil</Link></li>
          <li v-if="article.category" class="breadcrumb-item">
            <Link :href="'/categorie/' + article.category.slug" class="text-decoration-none text-muted">{{ article.category.name }}</Link>
          </li>
          <li class="breadcrumb-item active text-truncate" style="max-width: 340px;">{{ article.title }}</li>
        </ol>
      </nav>

      <div class="row g-4">
        <!-- Main 8-Column Editorial Article -->
        <div class="col-lg-8">
          <article class="jv-card p-4 p-md-5">
            <!-- Top Prev / Category / Next Bar (Matches Screenshot 1 & 7) -->
            <div class="d-flex justify-content-between align-items-center small mb-4 pb-2 border-bottom">
              <Link v-if="prevArticle" :href="'/article/' + prevArticle.slug" class="text-decoration-none text-muted d-flex align-items-center gap-1">
                <i class="bi bi-arrow-left-circle"></i> Précédent
              </Link>
              <span v-else></span>

              <Link href="/news" class="fw-bold text-decoration-none" style="color: var(--jv-teal);">
                Dernières news
              </Link>

              <Link v-if="nextArticle" :href="'/article/' + nextArticle.slug" class="text-decoration-none text-muted d-flex align-items-center gap-1">
                Suivant <i class="bi bi-arrow-right-circle"></i>
              </Link>
              <span v-else></span>
            </div>

            <!-- Centered Kicker + Headline + Date + Share (Matches Screenshot 1 & 9) -->
            <div class="text-center mb-4">
              <div class="jv-kicker-lined mb-3">{{ article.category?.name || article.type }}</div>
              <h1 class="fw-bold mb-3" style="font-size: clamp(1.6rem, 2.8vw, 2.25rem); line-height: 1.2;">
                {{ article.title }}
              </h1>
              <div class="d-flex align-items-center justify-content-center gap-3 flex-wrap small text-muted">
                <span>Publié {{ article.date_formatted }}</span>
                <span>&bull;</span>
                <span>Par <strong style="color: var(--jv-text);">{{ article.author?.name || 'Rédaction JV237' }}</strong></span>
                <div class="d-inline-flex align-items-center gap-2 ms-2">
                  <span class="small">Partager :</span>
                  <a :href="'https://www.facebook.com/sharer/sharer.php?u=' + currentUrl" target="_blank" class="btn btn-xs btn-primary rounded-circle" style="width: 26px; height: 26px; padding: 0; line-height: 26px;"><i class="bi bi-facebook"></i></a>
                  <a :href="'https://wa.me/?text=' + encodeURIComponent(article.title)" target="_blank" class="btn btn-xs btn-success rounded-circle" style="width: 26px; height: 26px; padding: 0; line-height: 26px;"><i class="bi bi-whatsapp"></i></a>
                  <a :href="'https://twitter.com/intent/tweet?text=' + encodeURIComponent(article.title)" target="_blank" class="btn btn-xs btn-dark rounded-circle" style="width: 26px; height: 26px; padding: 0; line-height: 26px;"><i class="bi bi-twitter-x"></i></a>
                </div>
              </div>
            </div>

            <!-- Lead Summary -->
            <p v-if="article.summary" class="fw-semibold fs-6 mb-4" style="line-height: 1.65;">
              {{ article.summary }}
            </p>

            <!-- Featured Image / Video + Orange Views Counter (Matches Screenshot 10) -->
            <div v-if="article.video_url" class="ratio ratio-16x9 mb-2 rounded-3 overflow-hidden bg-dark">
              <iframe :src="article.video_url" allowfullscreen></iframe>
            </div>
            <img v-else-if="article.featured_image" :src="article.featured_image" :alt="article.title" class="w-100 rounded-3 mb-2 object-fit-cover" style="max-height: 430px;">

            <div class="text-end small fw-bold mb-4" style="color: #da460b;">
              {{ (article.views_count || 0).toLocaleString('fr-FR') }} vues
            </div>

            <!-- À RETENIR Box (Matches Screenshot 1) -->
            <div class="p-3 p-md-4 rounded-3 border mb-4" style="background: var(--jv-bg-light);">
              <div class="fw-bold small text-uppercase mb-2" style="color: var(--jv-text); letter-spacing: 0.04em;">À retenir</div>
              <ul class="small mb-0 ps-3 text-muted">
                <li class="mb-1">{{ article.summary || 'Analyse complète et décryptage par la rédaction JV237.' }}</li>
                <li>Retrouvez toutes les informations clés et les réactions de la communauté ci-dessous.</li>
              </ul>
            </div>

            <!-- Article Content -->
            <div class="article-content mb-4" style="line-height: 1.75;" v-html="article.content"></div>

            <!-- Test Verdict (/20) -->
            <div v-if="article.type === 'test' && article.score !== null" class="p-4 rounded-3 mb-4" style="background-color: var(--jv-dark-band); color: #f7f4ed;">
              <div class="d-flex align-items-center justify-content-between mb-3 pb-3 border-bottom border-secondary">
                <div>
                  <div class="text-uppercase small fw-bold text-white-50">Verdict de la rédaction</div>
                  <h4 class="fw-bold mb-0 text-white">Note finale</h4>
                </div>
                <div class="jv-score-box fs-3 px-3 py-2">{{ article.score }}<span class="fs-6 opacity-75">/20</span></div>
              </div>
              <div class="row g-3">
                <div class="col-md-6" v-if="article.pros_json?.length">
                  <div class="fw-bold text-success mb-2"><i class="bi bi-plus-circle-fill me-1"></i> Les plus</div>
                  <ul class="small mb-0 ps-3">
                    <li v-for="(pro, i) in article.pros_json" :key="i" class="mb-1">{{ pro }}</li>
                  </ul>
                </div>
                <div class="col-md-6" v-if="article.cons_json?.length">
                  <div class="fw-bold text-danger mb-2"><i class="bi bi-dash-circle-fill me-1"></i> Les moins</div>
                  <ul class="small mb-0 ps-3">
                    <li v-for="(con, i) in article.cons_json" :key="i" class="mb-1">{{ con }}</li>
                  </ul>
                </div>
              </div>
            </div>

            <!-- À propos de l'article / Related -->
            <div v-if="relatedArticles.length" class="p-3 p-md-4 rounded-3 border mb-4" style="background: var(--jv-bg-light);">
              <h6 class="fw-bold mb-3">À propos de l'article</h6>
              <div class="d-flex flex-column gap-3">
                <Link v-for="rel in relatedArticles" :key="rel.id" :href="'/article/' + rel.slug" class="d-flex align-items-center gap-3 text-decoration-none">
                  <img :src="rel.featured_image" class="rounded object-fit-cover flex-shrink-0" style="width: 68px; height: 48px;">
                  <span class="jv-card-title small">{{ rel.title }}</span>
                </Link>
              </div>
            </div>

            <!-- Platform Tags -->
            <div v-if="article.platforms_json?.length" class="d-flex gap-2 flex-wrap mb-4">
              <span v-for="p in article.platforms_json" :key="p" class="badge bg-dark px-3 py-2 rounded-pill">{{ p }}</span>
            </div>

            <!-- Comments Section -->
            <div class="pt-4 border-top">
              <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="fw-bold mb-0">Commentaires</h4>
                <span class="small text-muted fw-bold">{{ article.all_comments_count || 0 }} commentaire(s)</span>
              </div>

              <form v-if="authUser" @submit.prevent="submitComment" class="mb-4">
                <textarea v-model="commentText" rows="3" class="form-control mb-2" placeholder="Votre avis sur cet article..." required></textarea>
                <button type="submit" class="jv-btn-orange">Publier</button>
              </form>
              <div v-else class="alert alert-light border small mb-4">
                <Link href="/login" class="fw-bold">Connectez-vous</Link> pour publier un commentaire.
              </div>

              <div class="d-flex flex-column gap-3">
                <div v-for="c in article.comments" :key="c.id" class="p-3 rounded-3 border" style="background: var(--jv-bg-light);">
                  <div class="d-flex justify-content-between align-items-center mb-1">
                    <strong>{{ c.user?.name || 'Membre' }}</strong>
                    <span class="badge bg-secondary">{{ c.user?.rank_title || 'Joueur' }}</span>
                  </div>
                  <p class="mb-0 small">{{ c.content }}</p>
                </div>
              </div>
            </div>
          </article>
        </div>

        <!-- Right 4-Column Sidebar (Exact JV Widgets: Top Jeux Orange Gradient + Dernières News + Actu Tech) -->
        <div class="col-lg-4">
          <!-- Associated Game -->
          <div class="jv-card p-3 mb-4" v-if="article.game">
            <Link :href="'/jeu/' + article.game.slug" class="d-flex align-items-center justify-content-between text-decoration-none">
              <div class="d-flex align-items-center gap-3">
                <img :src="article.game.cover_image" class="rounded object-fit-cover" style="width: 52px; height: 64px;">
                <div>
                  <div class="fw-bold small" style="color: var(--jv-text);">{{ article.game.title }}</div>
                  <div class="text-muted" style="font-size: 11px;">{{ (article.game.platforms_json || []).join(', ') }}</div>
                </div>
              </div>
              <i class="bi bi-chevron-right text-muted"></i>
            </Link>
          </div>

          <!-- Top Jeux les plus attendus (1..8 Orange Gradient List) -->
          <div class="jv-card overflow-hidden mb-4" v-if="upcomingGames.length">
            <div class="p-3 d-flex align-items-center gap-2">
              <i class="bi bi-fire fs-5" style="color: #da460b;"></i>
              <h5 class="fw-bold mb-0 fs-6">Top jeux les plus attendus</h5>
            </div>
            <div>
              <Link
                v-for="(g, idx) in upcomingGames.slice(0, 8)"
                :key="g.id"
                :href="'/jeu/' + g.slug"
                class="jv-top-row"
              >
                <div class="jv-top-num" :class="'jv-top-num-' + (idx + 1)">{{ idx + 1 }}</div>
                <div class="p-2 ps-3 overflow-hidden">
                  <div class="fw-semibold small text-truncate">{{ g.title }}</div>
                  <div class="text-muted" style="font-size: 11px;">{{ (g.platforms_json || []).join(' • ') || '2027' }}</div>
                </div>
              </Link>
            </div>
            <div class="p-3 text-center border-top">
              <Link href="/jeux" class="jv-btn-orange">Jeux les plus attendus</Link>
            </div>
          </div>

          <!-- Dernières news gaming -->
          <div class="jv-card p-3 mb-4" v-if="latestNewsSidebar.length">
            <div class="d-flex align-items-center gap-2 mb-3">
              <i class="bi bi-newspaper fs-5" style="color: #da460b;"></i>
              <h5 class="fw-bold mb-0 fs-6">Dernières news gaming</h5>
            </div>
            <Link :href="'/article/' + latestNewsSidebar[0].slug" class="d-block text-decoration-none mb-3">
              <img :src="latestNewsSidebar[0].featured_image" class="w-100 rounded mb-2 object-fit-cover" style="height: 150px;">
              <div class="jv-card-title small">{{ latestNewsSidebar[0].title }}</div>
            </Link>
            <div class="d-flex flex-column gap-2">
              <Link
                v-for="n in latestNewsSidebar.slice(1)"
                :key="n.id"
                :href="'/article/' + n.slug"
                class="d-flex gap-2 align-items-center pt-2 border-top text-decoration-none"
              >
                <img :src="n.featured_image" class="rounded object-fit-cover flex-shrink-0" style="width: 72px; height: 48px;">
                <div class="jv-card-title" style="font-size: 12px;">{{ n.title }}</div>
              </Link>
            </div>
            <div class="text-center mt-3">
              <Link href="/news" class="jv-btn-orange">Toutes les news</Link>
            </div>
          </div>

          <!-- Top actu tech -->
          <div class="jv-card p-3" v-if="techNewsSidebar.length">
            <div class="d-flex align-items-center gap-2 mb-3">
              <i class="bi bi-cpu fs-5" style="color: #da460b;"></i>
              <h5 class="fw-bold mb-0 fs-6">Top actu tech</h5>
            </div>
            <div class="d-flex flex-column gap-2">
              <Link
                v-for="t in techNewsSidebar"
                :key="t.id"
                :href="'/article/' + t.slug"
                class="d-flex gap-2 align-items-center pt-2 border-top text-decoration-none"
              >
                <img :src="t.featured_image" class="rounded object-fit-cover flex-shrink-0" style="width: 72px; height: 48px;">
                <div class="jv-card-title" style="font-size: 12px;">{{ t.title }}</div>
              </Link>
            </div>
          </div>
        </div>
      </div>
    </div>
  </JvLayout>
</template>

<script setup>
import { ref, computed } from 'vue';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import JvLayout from '@/Layouts/JvLayout.vue';

const props = defineProps({
  article: { type: Object, required: true },
  relatedArticles: { type: Array, default: () => [] },
  prevArticle: { type: Object, default: null },
  nextArticle: { type: Object, default: null },
  upcomingGames: { type: Array, default: () => [] },
  latestNewsSidebar: { type: Array, default: () => [] },
  techNewsSidebar: { type: Array, default: () => [] },
});

const page = usePage();
const authUser = computed(() => page.props.auth?.user || null);
const currentUrl = computed(() => (typeof window !== 'undefined' ? encodeURIComponent(window.location.href) : ''));
const commentText = ref('');

function submitComment() {
  router.post(`/article/${props.article.slug}/comment`, { content: commentText.value }, {
    preserveScroll: true,
    onSuccess: () => {
      commentText.value = '';
    },
  });
}
</script>
