<template>
  <JvLayout>
    <Head :title="topic.title" />

    <div class="container py-4">
      <Link href="/forums" class="small text-decoration-none fw-bold d-inline-block mb-3" style="color: var(--jv-link);">
        &larr; Retour aux forums
      </Link>

      <div class="jv-card p-4 mb-4">
        <div class="d-flex justify-content-between align-items-center mb-2">
          <span class="badge" style="background-color: #0b495e;">{{ topic.platform_slug || 'Général' }}</span>
          <span class="small text-muted">{{ topic.views_count }} vues</span>
        </div>
        <h1 class="fw-bold fs-3 mb-2">{{ topic.title }}</h1>
        <div class="small text-muted mb-3">Posté par <strong>{{ topic.user?.name || 'Membre' }}</strong></div>
        <div class="p-3 rounded border" style="background: var(--jv-bg-light);">{{ topic.content }}</div>
      </div>

      <h5 class="fw-bold mb-3">Réponses ({{ topic.replies?.length || 0 }})</h5>
      <div class="d-flex flex-column gap-3 mb-4">
        <div v-for="r in topic.replies" :key="r.id" class="jv-card p-3">
          <div class="d-flex justify-content-between align-items-center mb-1">
            <strong>{{ r.user?.name || 'Membre' }}</strong>
            <span class="badge bg-secondary">{{ r.user?.rank_title || 'Joueur' }}</span>
          </div>
          <p class="mb-0 small">{{ r.content }}</p>
        </div>
      </div>

      <div v-if="authUser && !topic.is_locked" class="jv-card p-4">
        <h6 class="fw-bold mb-2">Répondre au sujet</h6>
        <form @submit.prevent="postReply">
          <textarea v-model="replyText" rows="3" class="form-control mb-2" placeholder="Votre réponse..." required></textarea>
          <button type="submit" class="btn btn-sm text-white fw-bold px-4 rounded-pill" style="background-color: #da460b;">Envoyer</button>
        </form>
      </div>
    </div>
  </JvLayout>
</template>

<script setup>
import { ref, computed } from 'vue';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import JvLayout from '@/Layouts/JvLayout.vue';

const props = defineProps({
  topic: { type: Object, required: true },
});

const page = usePage();
const authUser = computed(() => page.props.auth?.user || null);
const replyText = ref('');

function postReply() {
  router.post(`/forums/${props.topic.slug}/reply`, { content: replyText.value }, {
    preserveScroll: true,
    onSuccess: () => {
      replyText.value = '';
    },
  });
}
</script>
