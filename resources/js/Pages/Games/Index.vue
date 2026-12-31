<template>
  <JvLayout>
    <Head title="Tous les Jeux Vidéo" />

    <div class="container py-4">
      <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
        <h1 class="fw-bold fs-2 mb-0">Catalogue des Jeux</h1>
      </div>

      <div class="row g-4">
        <div v-for="g in games.data" :key="g.id" class="col-6 col-md-4 col-lg-3">
          <Link :href="'/jeu/' + g.slug" class="jv-card d-block h-100 text-decoration-none">
            <img :src="g.cover_image" :alt="g.title" class="w-100 object-fit-cover" style="height: 240px;">
            <div class="p-3">
              <div class="fw-bold small mb-1" style="color: var(--jv-text);">{{ g.title }}</div>
              <div class="text-muted" style="font-size: 11px;">{{ g.developer }} &bull; {{ (g.platforms_json || []).join(', ') }}</div>
            </div>
          </Link>
        </div>
      </div>
    </div>
  </JvLayout>
</template>

<script setup>
import { Head, Link } from '@inertiajs/vue3';
import JvLayout from '@/Layouts/JvLayout.vue';

defineProps({
  games: { type: Object, required: true },
});
</script>
