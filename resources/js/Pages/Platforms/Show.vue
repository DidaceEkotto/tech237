<template>
  <JvLayout>
    <Head :title="`${platform.name} : Actualités, Tests, Astuces & Jeux`" />

    <div class="container pt-3 pb-2" style="max-width: 1080px;">
      <!-- Breadcrumb -->
      <nav aria-label="breadcrumb" class="mb-3 small">
        <ol class="breadcrumb mb-0">
          <li class="breadcrumb-item"><Link href="/" class="text-decoration-none text-muted">Accueil</Link></li>
          <li class="breadcrumb-item"><Link href="/jeux" class="text-decoration-none text-muted">Gaming</Link></li>
          <li class="breadcrumb-item active fw-semibold">{{ platform.name }}</li>
        </ol>
      </nav>

      <!-- Centered White Platform Switcher Bar (Matches Capture) -->
      <div class="jv-card py-2 px-3 mb-4 d-flex justify-content-center align-items-center gap-4 flex-wrap">
        <a href="#plat-actus" class="fw-bold small text-decoration-none" style="color: #0b495e;">Tout {{ platform.name }}</a>
        <a href="#plat-jeux" class="small fw-semibold text-decoration-none" style="color: var(--jv-text);">Jeux {{ platform.name }}</a>
        <a href="#plat-tests" class="small fw-semibold text-decoration-none" style="color: var(--jv-text);">Tests {{ platform.name }}</a>
        <a href="#plat-astuces" class="small fw-semibold text-decoration-none" style="color: var(--jv-text);">Astuces {{ platform.name }}</a>
        <a href="#plat-news" class="small fw-semibold text-decoration-none" style="color: var(--jv-text);">News {{ platform.name }}</a>
      </div>

      <!-- En ce moment -->
      <div class="mb-4">
        <div class="small fw-bold mb-2">En ce moment</div>
        <div class="d-flex align-items-center gap-2 overflow-auto pb-1">
          <Link href="/article/soluce-gta-6-vehicules-secrets-codes" class="jv-pill">Soluce GTA 6</Link>
          <Link href="/tests" class="jv-pill">Tests {{ platform.name }}</Link>
          <Link href="/jeux" class="jv-pill">Sorties {{ platform.name }}</Link>
          <Link :href="'/forums?plateforme=' + platform.slug" class="jv-pill">Forum {{ platform.name }}</Link>
        </div>
      </div>

      <!-- 1. ACTUS {PLATFORM} HERO + 4-COL GRID -->
      <section id="plat-actus" class="mb-5" v-if="heroArticles.length">
        <h1 class="fw-bold fs-4 mb-3">Actus {{ platform.name }}</h1>

        <div class="jv-hero-card mb-3" style="height: 410px;">
          <Link :href="'/article/' + heroArticles[0].slug" class="d-block w-100 h-100 text-decoration-none">
            <img :src="heroArticles[0].featured_image" :alt="heroArticles[0].title" class="w-100 h-100 object-fit-cover">
            <div class="jv-hero-overlay">
              <span class="badge align-self-start text-uppercase mb-2" style="background-color: #0b495e;">
                {{ heroArticles[0].category?.name || 'ACTU' }}
              </span>
              <h2 class="fw-bold text-white mb-2 fs-3">{{ heroArticles[0].title }}</h2>
              <div class="small text-white-50">
                {{ heroArticles[0].date_formatted }} &bull; {{ heroArticles[0].views_count || 0 }} vues
              </div>
            </div>
          </Link>
        </div>

        <div v-if="heroArticles.length > 1" class="row g-3">
          <div v-for="art in heroArticles.slice(1, 5)" :key="art.id" class="col-6 col-md-3">
            <article class="jv-card h-100 d-flex flex-column">
              <Link :href="'/article/' + art.slug">
                <img :src="art.featured_image" class="w-100 object-fit-cover" style="height: 130px;">
              </Link>
              <div class="p-2 p-md-3 d-flex flex-column flex-grow-1 justify-content-between">
                <div>
                  <span class="fw-bold text-uppercase d-block mb-1" style="font-size: 10px; color: #0b495e;">{{ art.category?.name || 'NEWS' }}</span>
                  <Link :href="'/article/' + art.slug" class="jv-card-title small mb-2">{{ art.title }}</Link>
                </div>
                <div class="text-muted" style="font-size: 11px;">{{ art.date_formatted }} &bull; {{ art.views_count || 0 }} vues</div>
              </div>
            </article>
          </div>
        </div>
      </section>

      <!-- 2. DERNIÈRES NEWS JEUX {PLATFORM} -->
      <section id="plat-news" class="mb-5" v-if="newsArticles.length">
        <h3 class="fw-bold fs-4 mb-3">Dernières news jeux {{ platform.name }}</h3>
        <div class="jv-hero-card mb-3" style="height: 320px;">
          <Link :href="'/article/' + newsArticles[0].slug" class="d-block w-100 h-100 text-decoration-none">
            <img :src="newsArticles[0].featured_image" class="w-100 h-100 object-fit-cover">
            <div class="jv-hero-overlay">
              <span class="badge align-self-start mb-2" style="background-color: #0b495e;">NEWS JEU</span>
              <h4 class="fw-bold text-white mb-1">{{ newsArticles[0].title }}</h4>
              <div class="small text-white-50">{{ newsArticles[0].date_formatted }} &bull; {{ newsArticles[0].views_count || 0 }} vues</div>
            </div>
          </Link>
        </div>
        <div v-if="newsArticles.length > 1" class="row g-3 mb-3">
          <div v-for="art in newsArticles.slice(1, 4)" :key="art.id" class="col-md-4">
            <article class="jv-card h-100">
              <Link :href="'/article/' + art.slug"><img :src="art.featured_image" class="w-100 object-fit-cover" style="height: 145px;"></Link>
              <div class="p-3">
                <Link :href="'/article/' + art.slug" class="jv-card-title small mb-1">{{ art.title }}</Link>
                <div class="text-muted" style="font-size: 11px;">{{ art.date_formatted }} &bull; {{ art.views_count || 0 }} vues</div>
              </div>
            </article>
          </div>
        </div>
        <div class="text-center">
          <Link href="/news" class="btn btn-sm btn-outline-secondary rounded-pill px-4 fw-bold">News {{ platform.name }}</Link>
        </div>
      </section>

      <!-- 3. DERNIERS TESTS DE JEUX {PLATFORM} -->
      <section id="plat-tests" class="mb-5" v-if="testArticles.length">
        <h3 class="fw-bold fs-4 mb-3">Derniers tests de jeux {{ platform.name }}</h3>
        <div class="row g-3 mb-3">
          <div class="col-md-6">
            <Link :href="'/article/' + testArticles[0].slug" class="jv-hero-card d-block text-decoration-none" style="height: 290px;">
              <img :src="testArticles[0].featured_image" class="w-100 h-100 object-fit-cover">
              <div class="jv-hero-overlay">
                <div class="d-flex gap-2 mb-2">
                  <span class="badge" style="background-color: #0b495e;">TEST</span>
                  <span v-if="testArticles[0].score" class="jv-score-box">{{ testArticles[0].score }}/20</span>
                </div>
                <h5 class="fw-bold text-white mb-0">{{ testArticles[0].title }}</h5>
              </div>
            </Link>
          </div>
          <div class="col-md-6">
            <div class="row g-3">
              <div v-for="t in testArticles.slice(1, 3)" :key="t.id" class="col-6">
                <article class="jv-card h-100">
                  <Link :href="'/article/' + t.slug" class="position-relative d-block">
                    <img :src="t.featured_image" class="w-100 object-fit-cover" style="height: 150px;">
                    <span v-if="t.score" class="jv-score-box position-absolute bottom-0 end-0 m-2" style="font-size: 11px;">{{ t.score }}/20</span>
                  </Link>
                  <div class="p-2">
                    <Link :href="'/article/' + t.slug" class="jv-card-title small">{{ t.title }}</Link>
                  </div>
                </article>
              </div>
            </div>
          </div>
        </div>
        <div class="text-center">
          <Link href="/tests" class="btn btn-sm btn-outline-secondary rounded-pill px-4 fw-bold">Tests {{ platform.name }}</Link>
        </div>
      </section>

      <!-- 4. JEUX {PLATFORM} LES PLUS ATTENDUS & POPULAIRES -->
      <section id="plat-jeux" class="mb-5" v-if="upcomingGames.length || popularGames.length">
        <div v-if="upcomingGames.length" class="mb-4">
          <h3 class="fw-bold fs-5 mb-3">Jeux {{ platform.name }} les plus attendus</h3>
          <div class="jv-roller" style="grid-auto-columns: minmax(155px, 175px);">
            <Link v-for="(g, idx) in upcomingGames" :key="g.id" :href="'/jeu/' + g.slug" class="text-decoration-none" style="color: var(--jv-text);">
              <div class="position-relative rounded-3 overflow-hidden mb-2" style="height: 210px; background: #151517;">
                <img :src="g.cover_image" class="w-100 h-100 object-fit-cover">
                <span class="jv-rank-badge">{{ idx + 1 }}</span>
              </div>
              <div class="fw-bold small text-truncate">{{ g.title }}</div>
            </Link>
          </div>
        </div>

        <div v-if="popularGames.length">
          <h3 class="fw-bold fs-5 mb-3">Jeux {{ platform.name }} les plus populaires</h3>
          <div class="jv-roller mb-3" style="grid-auto-columns: minmax(155px, 175px);">
            <Link v-for="(g, idx) in popularGames" :key="g.id" :href="'/jeu/' + g.slug" class="text-decoration-none" style="color: var(--jv-text);">
              <div class="position-relative rounded-3 overflow-hidden mb-2" style="height: 210px; background: #151517;">
                <img :src="g.cover_image" class="w-100 h-100 object-fit-cover">
                <span class="jv-rank-badge">{{ idx + 1 }}</span>
              </div>
              <div class="fw-bold small text-truncate">{{ g.title }}</div>
            </Link>
          </div>
        </div>
      </section>

      <!-- 5. ASTUCES JEUX {PLATFORM} -->
      <section id="plat-astuces" class="mb-5" v-if="astuceArticles.length">
        <h3 class="fw-bold fs-5 mb-3">Astuces jeux {{ platform.name }}</h3>
        <div class="row g-3 mb-3">
          <div v-for="a in astuceArticles.slice(0, 3)" :key="a.id" class="col-md-4">
            <article class="jv-card h-100">
              <Link :href="'/article/' + a.slug"><img :src="a.featured_image" class="w-100 object-fit-cover" style="height: 150px;"></Link>
              <div class="p-3">
                <span class="fw-bold text-uppercase d-block mb-1" style="font-size: 10px; color: #30836f;">ASTUCE</span>
                <Link :href="'/article/' + a.slug" class="jv-card-title small mb-1">{{ a.title }}</Link>
                <div class="text-muted" style="font-size: 11px;">{{ a.date_formatted }} &bull; {{ a.views_count || 0 }} vues</div>
              </div>
            </article>
          </div>
        </div>
        <div class="text-center">
          <Link href="/soluces" class="btn btn-sm btn-outline-secondary rounded-pill px-4 fw-bold">Astuces {{ platform.name }}</Link>
        </div>
      </section>

      <!-- 6. FORUMS JEUX {PLATFORM} -->
      <section class="mb-5" v-if="forums.length">
        <h3 class="fw-bold fs-5 mb-3">Forums jeux {{ platform.name }}</h3>
        <div class="jv-roller" style="grid-auto-columns: max-content;">
          <Link v-for="t in forums" :key="t.id" :href="'/forums/' + t.slug" class="jv-pill">
            {{ t.title }}
          </Link>
        </div>
      </section>
    </div>

    <!-- 7. LA VIDÉO DU MOMENT -->
    <section v-if="videoArticles.length" class="jv-band-video py-5">
      <div class="container" style="max-width: 1080px;">
        <h3 class="fw-bold mb-3 fs-4">La vidéo du moment</h3>
        <div class="row g-4 align-items-center">
          <div class="col-lg-8">
            <Link :href="'/article/' + videoArticles[0].slug" class="jv-hero-card d-block text-decoration-none" style="height: 320px;">
              <img :src="videoArticles[0].featured_image" class="w-100 h-100 object-fit-cover">
              <div class="jv-hero-overlay">
                <span class="badge bg-danger align-self-start mb-2"><i class="bi bi-play-fill me-1"></i>VIDÉO</span>
                <h4 class="fw-bold text-white mb-0">{{ videoArticles[0].title }}</h4>
              </div>
            </Link>
          </div>
          <div class="col-lg-4">
            <div class="jv-card p-3">
              <div class="small text-muted mb-2">{{ videoArticles[0].summary }}</div>
              <Link :href="'/article/' + videoArticles[0].slug" class="btn btn-sm btn-dark rounded-pill w-100 fw-bold">Voir l'article &rarr;</Link>
            </div>
          </div>
        </div>
      </div>
    </section>
  </JvLayout>
</template>

<script setup>
import { Head, Link } from '@inertiajs/vue3';
import JvLayout from '@/Layouts/JvLayout.vue';

defineProps({
  platform: { type: Object, required: true },
  heroArticles: { type: Array, default: () => [] },
  newsArticles: { type: Array, default: () => [] },
  testArticles: { type: Array, default: () => [] },
  astuceArticles: { type: Array, default: () => [] },
  videoArticles: { type: Array, default: () => [] },
  upcomingGames: { type: Array, default: () => [] },
  popularGames: { type: Array, default: () => [] },
  forums: { type: Array, default: () => [] },
});
</script>
