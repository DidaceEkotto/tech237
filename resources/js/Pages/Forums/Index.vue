<template>
  <JvLayout>
    <Head title="Forums Communauté" />

    <div class="container py-4">
      <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
          <h1 class="fw-bold fs-2 mb-1">Forums JV237</h1>
          <p class="text-muted small mb-0">Échangez avec la communauté sur vos jeux, configurations PC et astuces.</p>
        </div>
        <button v-if="authUser" @click="showModal = true" class="btn btn-sm rounded-pill px-4 py-2 fw-bold text-white" style="background-color: #da460b;">
          <i class="bi bi-plus-circle me-1"></i> Nouveau Sujet
        </button>
        <Link v-else href="/login" class="btn btn-sm btn-outline-dark rounded-pill px-4 py-2 fw-bold">
          Connectez-vous pour poster
        </Link>
      </div>

      <div class="jv-card">
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0">
            <thead>
              <tr>
                <th>Sujet</th>
                <th>Auteur</th>
                <th class="text-center">Réponses</th>
                <th class="text-center">Vues</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="t in topics.data" :key="t.id">
                <td>
                  <span v-if="t.is_pinned" class="badge me-2" style="background-color: #da460b;">Épinglé</span>
                  <Link :href="'/forums/' + t.slug" class="fw-bold text-decoration-none" style="color: var(--jv-text);">
                    {{ t.title }}
                  </Link>
                </td>
                <td class="small text-muted">{{ t.user?.name || 'Membre' }}</td>
                <td class="text-center small fw-bold">{{ t.replies_count }}</td>
                <td class="text-center small text-muted">{{ t.views_count }}</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- New Topic Modal -->
    <div v-if="showModal" class="position-fixed top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center" style="background: rgba(0,0,0,0.65); z-index: 1080;" @click="showModal = false">
      <div class="jv-card p-4 w-100 mx-3" style="max-width: 540px;" @click.stop>
        <h5 class="fw-bold mb-3">Créer un nouveau sujet</h5>
        <form @submit.prevent="createTopic">
          <div class="mb-3">
            <label class="form-label small fw-bold">Titre du sujet</label>
            <input type="text" v-model="form.title" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-bold">Plateforme (optionnel)</label>
            <select v-model="form.platform_slug" class="form-select">
              <option value="">Général</option>
              <option value="pc">PC</option>
              <option value="ps5">PS5</option>
              <option value="xbox-series">Xbox Series</option>
              <option value="switch-2">Switch 2</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-bold">Message</label>
            <textarea v-model="form.content" rows="4" class="form-control" required></textarea>
          </div>
          <div class="d-flex justify-content-end gap-2">
            <button type="button" @click="showModal = false" class="btn btn-sm btn-light">Annuler</button>
            <button type="submit" class="btn btn-sm text-white fw-bold px-4" style="background-color: #da460b;">Publier</button>
          </div>
        </form>
      </div>
    </div>
  </JvLayout>
</template>

<script setup>
import { ref, reactive, computed } from 'vue';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import JvLayout from '@/Layouts/JvLayout.vue';

defineProps({
  topics: { type: Object, required: true },
});

const page = usePage();
const authUser = computed(() => page.props.auth?.user || null);
const showModal = ref(false);
const form = reactive({ title: '', platform_slug: '', content: '' });

function createTopic() {
  router.post('/forums', form, {
    onSuccess: () => {
      showModal.value = false;
      form.title = '';
      form.content = '';
    },
  });
}
</script>
