<template>
  <JvLayout>
    <Head :title="pageTitle" />

    <div class="container py-4">
      <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom flex-wrap gap-2">
        <div>
          <h1 class="fw-bold fs-2 mb-1">{{ pageTitle }}</h1>
          <p v-if="category?.description" class="text-muted small mb-0">{{ category.description }}</p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
          <Link href="/news" class="jv-pill">News</Link>
          <Link href="/tests" class="jv-pill">Tests</Link>
          <Link href="/soluces" class="jv-pill">Soluces</Link>
          <Link href="/videos" class="jv-pill">Vidéos</Link>
          <Link href="/tech" class="jv-pill">Tech</Link>
        </div>
      </div>

      <div class="row g-4">
        <!-- Left 8 cols: Stacked Editorial Feed (Matches Screenshot 2) -->
        <div class="col-lg-8">
          <div v-if="articles.data.length" class="d-flex flex-column gap-4">
            <article v-for="art in articles.data" :key="art.id" class="jv-card">
              <Link :href="'/article/' + art.slug" class="position-relative d-block">
                <img :src="art.featured_image" :alt="art.title" class="w-100 object-fit-cover" style="height: 280px;">
                <span v-if="art.score" class="jv-score-box position-absolute bottom-0 end-0 m-3 fs-5">
                  {{ art.score }}<span class="fs-6 opacity-75">/20</span>
                </span>
              </Link>
              <div class="p-3 p-md-4">
                <div class="d-flex justify-content-between align-items-center mb-2">
                  <span class="fw-bold text-uppercase" style="font-size: 11px; color: #0b495e;">
                    {{ art.category?.name || art.type }}
                  </span>
                  <span class="jv-comment-pill"><i class="bi bi-chat-fill"></i> {{ art.all_comments_count || 0 }}</span>
                </div>
                <h2 class="fs-4 fw-bold mb-2">
                  <Link :href="'/article/' + art.slug" class="jv-card-title">{{ art.title }}</Link>
                </h2>
                <p class="small text-muted mb-3">{{ art.summary }}</p>
                <div class="d-flex justify-content-between align-items-center text-muted pt-2 border-top" style="font-size: 12px;">
                  <span>{{ art.date_formatted }}</span>
                  <span><i class="bi bi-eye me-1"></i>{{ art.views_count || 0 }} vues</span>
                </div>
              </div>
            </article>
          </div>

          <div v-else class="jv-card p-5 text-center text-muted">
            Aucune publication trouvée dans cette section.
          </div>

          <div v-if="articles.links && articles.links.length > 3" class="d-flex justify-content-center gap-2 mt-4">
            <Link
              v-for="(link, idx) in articles.links"
              :key="idx"
              :href="link.url || '#'"
              class="btn btn-sm rounded-pill px-3"
              :class="link.active ? 'btn-dark' : 'btn-outline-secondary'"
              v-html="link.label"
            />
          </div>
        </div>

        <!-- Right 4 cols: JV Sidebar -->
        <div class="col-lg-4">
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
import { Head, Link } from '@inertiajs/vue3';
import JvLayout from '@/Layouts/JvLayout.vue';

defineProps({
  articles: { type: Object, required: true },
  pageTitle: { type: String, required: true },
  category: { type: Object, default: null },
  platform: { type: Object, default: null },
  upcomingGames: { type: Array, default: () => [] },
  techNewsSidebar: { type: Array, default: () => [] },
});
</script>
