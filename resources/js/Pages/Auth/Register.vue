<template>
  <JvLayout>
    <Head title="Inscription" />
    <div class="container py-5">
      <div class="jv-card p-4 mx-auto" style="max-width: 440px;">
        <h2 class="fw-bold fs-4 mb-3 text-center">Créer un compte JV237</h2>
        <form @submit.prevent="submit">
          <div class="mb-3">
            <label class="form-label small fw-bold">Pseudo / Nom</label>
            <input type="text" v-model="form.name" class="form-control" required>
            <div v-if="form.errors.name" class="text-danger small mt-1">{{ form.errors.name }}</div>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-bold">Email</label>
            <input type="email" v-model="form.email" class="form-control" required>
            <div v-if="form.errors.email" class="text-danger small mt-1">{{ form.errors.email }}</div>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-bold">Mot de passe</label>
            <input type="password" v-model="form.password" class="form-control" required>
            <div v-if="form.errors.password" class="text-danger small mt-1">{{ form.errors.password }}</div>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-bold">Confirmer le mot de passe</label>
            <input type="password" v-model="form.password_confirmation" class="form-control" required>
          </div>
          <button type="submit" class="btn w-100 fw-bold text-white rounded-pill py-2" style="background-color: #da460b;" :disabled="form.processing">
            S'inscrire
          </button>
        </form>
        <div class="text-center small mt-3">
          Déjà inscrit ? <Link href="/login" class="fw-bold">Se connecter</Link>
        </div>
      </div>
    </div>
  </JvLayout>
</template>

<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import JvLayout from '@/Layouts/JvLayout.vue';

const form = useForm({ name: '', email: '', password: '', password_confirmation: '' });
function submit() {
  form.post('/register');
}
</script>
