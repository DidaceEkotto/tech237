<template>
  <JvLayout>
    <Head title="Connexion" />
    <div class="container py-5">
      <div class="jv-card p-4 mx-auto" style="max-width: 420px;">
        <h2 class="fw-bold fs-4 mb-3 text-center">Connexion JV237</h2>
        <form @submit.prevent="submit">
          <div class="mb-3">
            <label class="form-label small fw-bold">Email</label>
            <input type="email" v-model="form.email" class="form-control" required>
            <div v-if="form.errors.email" class="text-danger small mt-1">{{ form.errors.email }}</div>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-bold">Mot de passe</label>
            <input type="password" v-model="form.password" class="form-control" required>
          </div>
          <button type="submit" class="btn w-100 fw-bold text-white rounded-pill py-2" style="background-color: #da460b;" :disabled="form.processing">
            Se connecter
          </button>
        </form>
        <div class="text-center small mt-3">
          Pas encore de compte ? <Link href="/register" class="fw-bold">Créer un compte</Link>
        </div>
      </div>
    </div>
  </JvLayout>
</template>

<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import JvLayout from '@/Layouts/JvLayout.vue';

const form = useForm({ email: '', password: '', remember: true });
function submit() {
  form.post('/login');
}
</script>
