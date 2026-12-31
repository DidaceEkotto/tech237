<template>
  <JvLayout>
    <Head :title="pageTitle" />

    <div class="container py-4">
      <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom flex-wrap gap-2">
        <div>
          <h1 class="fw-bold fs-2 mb-1">{{ pageTitle }}</h1>
          <p v-if="category?.description" class="text-muted small mb-0">{{ category.description }}</p>
        </div>
        <div class="d-flex gap-2">
          <Link href="/news" class="jv-pill">News</Link>
          <Link href="/tests" class="jv-pill">Tests</Link>
          <Link href="/soluces" class="jv-pill">Soluces</Link>
          <Link href="/videos" class="jv-pill">Vidéos</Link>
        </div>
      </div>

      <div v-if="articles.data.length" class="row g-4">
        <div v-for="art in articles.data" :key="art.id" class="col-md-6 col-lg-4">
          <article class="jv-card h-100 d-flex flex-column">
            <Link :href="'/article/' + art.slug" class="position-relative d-block">
              <img :src="art.featured_image" :alt="art.title" class="w-100 object-fit-cover" style="height: 190px;">
              <span v-if="art.score" class="jv-score-box position-absolute bottom-0 end-0 m-2" style="font-size: 13px;">
                {{ art.score }}/20
              </span>
            </Link>
            <div class="p-3 d-flex flex-column flex-grow-1 justify-content-between">
              <div>
                <div class="d-flex justify-content-between align-items-center mb-1">
                  <span class="fw-bold text-uppercase" style="font-size: 11px; color: #0b495e;">{{ art.category?.name || art.type }}</span>
                  <span class="jv-comment-pill"><i class="bi bi-chat-fill"></i> {{ art.all_comments_count || 0 }}</span>
                </div>
                <Link :href="'/article/' + art.slug" class="jv-card-title fs-6 mb-2">{{ art.title }}</Link>
                <p class="small text-muted mb-2">{{ art.summary }}</p>
              </div>
              <div class="d-flex justify-content-between align-items-center text-muted pt-2 border-top" style="font-size: 11px;">
                <span>{{ art.date_formatted }}</span>
                <span><i class="bi bi-eye me-1"></i>{{ art.views_count || 0 }} vues</span>
              </div>
            </div>
          </article>
        </div>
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
});
</script>
