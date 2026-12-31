<template>
  <JvLayout>
    <Head :title="game.title" />

    <div class="jv-band-dark py-5 mb-4">
      <div class="container">
        <div class="row g-4 align-items-center">
          <div class="col-md-3">
            <img :src="game.cover_image" :alt="game.title" class="w-100 rounded-3 shadow object-fit-cover" style="max-height: 300px;">
          </div>
          <div class="col-md-9 text-white">
            <div class="d-flex gap-2 mb-2 flex-wrap">
              <span v-for="p in (game.platforms_json || [])" :key="p" class="badge" style="background-color: #da460b;">{{ p }}</span>
            </div>
            <h1 class="fw-bold display-6 mb-2">{{ game.title }}</h1>
            <p class="text-white-50 mb-3">{{ game.summary }}</p>
            <div class="small text-white-50">
              <span class="me-3"><strong>Développeur :</strong> {{ game.developer || 'NC' }}</span>
              <span><strong>Éditeur :</strong> {{ game.publisher || 'NC' }}</span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="container pb-5">
      <div class="row g-4">
        <div class="col-lg-8">
          <h3 class="fw-bold fs-4 mb-3">Actualités, Tests &amp; Soluces</h3>
          <div v-if="game.articles?.length" class="d-flex flex-column gap-3">
            <Link v-for="art in game.articles" :key="art.id" :href="'/article/' + art.slug" class="jv-card p-3 d-flex gap-3 text-decoration-none align-items-center">
              <img :src="art.featured_image" class="rounded object-fit-cover flex-shrink-0" style="width: 120px; height: 78px;">
              <div>
                <span class="fw-bold text-uppercase" style="font-size: 11px; color: #0b495e;">{{ art.category?.name || art.type }}</span>
                <div class="jv-card-title">{{ art.title }}</div>
                <div class="text-muted" style="font-size: 11px;">{{ art.date_formatted }} &bull; {{ art.views_count }} vues</div>
              </div>
            </Link>
          </div>
          <div v-else class="jv-card p-4 text-muted small">Aucun article lié à ce jeu pour le moment.</div>
        </div>

        <div class="col-lg-4">
          <div class="jv-card p-3">
            <h5 class="fw-bold fs-6 mb-3">Discussions Forum</h5>
            <div v-if="game.forum_topics?.length" class="d-flex flex-column gap-2">
              <Link v-for="t in game.forum_topics" :key="t.id" :href="'/forums/' + t.slug" class="small fw-semibold text-decoration-none" style="color: var(--jv-link);">
                &rarr; {{ t.title }}
              </Link>
            </div>
            <div v-else class="small text-muted">Aucun sujet sur ce jeu.</div>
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
  game: { type: Object, required: true },
});
</script>
