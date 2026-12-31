<template>
  <JvLayout>
    <Head :title="article.title" />

    <div class="container py-4">
      <nav aria-label="breadcrumb" class="mb-3 small">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><Link href="/" class="text-decoration-none">Accueil</Link></li>
          <li v-if="article.category" class="breadcrumb-item">
            <Link :href="'/categorie/' + article.category.slug" class="text-decoration-none">{{ article.category.name }}</Link>
          </li>
          <li class="breadcrumb-item active text-truncate" style="max-width: 300px;">{{ article.title }}</li>
        </ol>
      </nav>

      <div class="row g-4">
        <div class="col-lg-8">
          <article class="jv-card p-4">
            <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
              <span class="badge text-uppercase" style="background-color: #0b495e;">{{ article.category?.name || article.type }}</span>
              <span v-for="p in (article.platforms_json || [])" :key="p" class="badge bg-dark">{{ p }}</span>
            </div>

            <h1 class="fw-bold fs-2 mb-3">{{ article.title }}</h1>

            <div class="d-flex align-items-center gap-3 small text-muted mb-4 pb-3 border-bottom flex-wrap">
              <span>Par <strong style="color: var(--jv-text);">{{ article.author?.name || 'Rédaction JV237' }}</strong></span>
              <span>&bull;</span>
              <span>{{ article.date_formatted }}</span>
              <span>&bull;</span>
              <span><i class="bi bi-eye me-1"></i>{{ article.views_count || 0 }} vues</span>
              <span>&bull;</span>
              <span class="jv-comment-pill"><i class="bi bi-chat-fill"></i> {{ article.all_comments_count || 0 }}</span>
            </div>

            <img v-if="article.featured_image" :src="article.featured_image" :alt="article.title" class="w-100 rounded-3 mb-4 object-fit-cover" style="max-height: 440px;">

            <div v-if="article.video_url" class="ratio ratio-16x9 mb-4 rounded-3 overflow-hidden">
              <iframe :src="article.video_url" allowfullscreen></iframe>
            </div>

            <p v-if="article.summary" class="lead fw-semibold mb-4">{{ article.summary }}</p>

            <div class="article-content mb-4" v-html="article.content"></div>

            <!-- Test Score & Pros/Cons Box (if Test) -->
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

            <!-- Comments -->
            <div class="pt-4 border-top">
              <h4 class="fw-bold mb-3"><i class="bi bi-chat-left-text-fill me-2" style="color: #da460b;"></i>Commentaires ({{ article.all_comments_count || 0 }})</h4>

              <form v-if="authUser" @submit.prevent="submitComment" class="mb-4">
                <textarea v-model="commentText" rows="3" class="form-control mb-2" placeholder="Votre avis sur cet article..." required></textarea>
                <button type="submit" class="btn btn-sm fw-bold text-white px-4 rounded-pill" style="background-color: #da460b;">
                  Publier le commentaire
                </button>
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

        <!-- Sidebar -->
        <div class="col-lg-4">
          <div class="jv-card p-3 mb-4" v-if="article.game">
            <h6 class="fw-bold text-uppercase small text-muted mb-2">Jeu associé</h6>
            <Link :href="'/jeu/' + article.game.slug" class="d-flex align-items-center gap-3 text-decoration-none">
              <img :src="article.game.cover_image" class="rounded object-fit-cover" style="width: 64px; height: 84px;">
              <div>
                <div class="fw-bold" style="color: var(--jv-text);">{{ article.game.title }}</div>
                <div class="small text-muted">{{ article.game.developer }}</div>
              </div>
            </Link>
          </div>

          <div class="jv-card p-3">
            <h6 class="fw-bold mb-3">À lire aussi</h6>
            <div class="d-flex flex-column gap-3">
              <Link v-for="rel in relatedArticles" :key="rel.id" :href="'/article/' + rel.slug" class="d-flex gap-2 text-decoration-none">
                <img :src="rel.featured_image" class="rounded object-fit-cover flex-shrink-0" style="width: 80px; height: 56px;">
                <div>
                  <div class="jv-card-title small">{{ rel.title }}</div>
                  <div class="text-muted" style="font-size: 11px;">{{ rel.views_count }} vues</div>
                </div>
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
});

const page = usePage();
const authUser = computed(() => page.props.auth?.user || null);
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
