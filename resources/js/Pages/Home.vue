<template>
  <JvLayout>
    <Head title="Accueil - Actualités Jeux Vidéo, Tests, Soluces & Forums" />

    <!-- 1. INTRO & TRENDING PILLS ("En ce moment") -->
    <div class="container pt-3 pb-2" style="max-width: 1080px;">
      <div class="d-flex flex-wrap align-items-baseline gap-2 mb-3">
        <span class="fst-italic text-muted small">Bienvenue sur JV237 !</span>
        <h1 class="fs-6 fw-bold mb-0" style="color: var(--jv-text);">le site d'actualité des jeux vidéo &amp; tech</h1>
      </div>

      <div class="d-flex align-items-center gap-2 overflow-auto pb-2">
        <span class="small fw-bold text-uppercase text-muted me-1 text-nowrap" style="font-size: 11px;">
          <i class="bi bi-fire me-1" style="color: #da460b;"></i>En ce moment
        </span>
        <Link href="/article/soluce-gta-6-vehicules-secrets-codes" class="jv-pill">Soluce GTA 6</Link>
        <Link href="/article/test-clair-obscur-expedition-33" class="jv-pill">Test Clair Obscur (19/20)</Link>
        <Link href="/article/nintendo-switch-2-ecran-120hz-dlss" class="jv-pill">Switch 2 120 Hz</Link>
        <Link href="/article/monster-hunter-wilds-astuces-demarrer" class="jv-pill">Astuces MH Wilds</Link>
        <Link href="/forums" class="jv-pill">Forums Communauté</Link>
      </div>
    </div>

    <!-- 2. HERO FEATURED CAROUSEL + 4-COLUMN NEWS ROLLER (Matches Capture 1) -->
    <section class="container mb-5" style="max-width: 1080px;">
      <div v-if="heroArticles.length" class="jv-hero-card mb-3" style="height: 430px;">
        <Link :href="'/article/' + activeHero.slug" class="d-block w-100 h-100 text-decoration-none">
          <img :src="activeHero.featured_image" :alt="activeHero.title" class="w-100 h-100 object-fit-cover">
          <div class="jv-hero-overlay">
            <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
              <span class="badge text-uppercase fw-bold px-2 py-1" style="background-color: #0b495e; font-size: 11px;">
                {{ activeHero.category?.name || 'NEWS JEU' }}
              </span>
              <span v-for="p in (activeHero.platforms_json || [])" :key="p" class="badge bg-dark bg-opacity-75 border border-white border-opacity-25">
                {{ p }}
              </span>
            </div>
            <h2 class="fw-bold text-white mb-2" style="font-size: clamp(1.35rem, 2.3vw, 1.8rem); line-height: 1.2;">
              {{ activeHero.title }}
            </h2>
            <div class="small text-white-50 d-flex align-items-center gap-3 flex-wrap">
              <span>{{ activeHero.date_formatted }}</span>
              <span class="text-white"><i class="bi bi-chat-fill me-1" style="color: #da460b;"></i>{{ activeHero.all_comments_count || 0 }}</span>
              <span><i class="bi bi-eye me-1"></i>{{ activeHero.views_count || 0 }} vues</span>
            </div>
          </div>
        </Link>

        <button @click="prevHero" class="btn btn-dark btn-sm rounded-circle position-absolute top-50 start-0 translate-middle-y ms-3 opacity-75" style="width: 36px; height: 36px;">
          <i class="bi bi-chevron-left"></i>
        </button>
        <button @click="nextHero" class="btn btn-dark btn-sm rounded-circle position-absolute top-50 end-0 translate-middle-y me-3 opacity-75" style="width: 36px; height: 36px;">
          <i class="bi bi-chevron-right"></i>
        </button>
      </div>

      <!-- 4-Column Horizontal News Roller -->
      <div class="row g-3">
        <div v-for="art in latestArticles.slice(0, 4)" :key="art.id" class="col-6 col-md-3">
          <article class="jv-card h-100 d-flex flex-column">
            <Link :href="'/article/' + art.slug" class="position-relative d-block">
              <img :src="art.featured_image" :alt="art.title" class="w-100 object-fit-cover" style="height: 135px;">
              <span v-if="art.score" class="jv-score-box position-absolute bottom-0 end-0 m-2" style="font-size: 11px;">
                {{ art.score }}/20
              </span>
            </Link>
            <div class="p-2 p-md-3 d-flex flex-column flex-grow-1 justify-content-between">
              <div>
                <div class="d-flex justify-content-between align-items-center mb-1">
                  <span class="fw-bold text-uppercase" style="font-size: 10px; color: #0b495e;">{{ art.category?.name || 'ACTU' }}</span>
                  <span class="jv-comment-pill"><i class="bi bi-chat-fill"></i> {{ art.all_comments_count || 0 }}</span>
                </div>
                <Link :href="'/article/' + art.slug" class="jv-card-title small mb-2">
                  {{ art.title }}
                </Link>
              </div>
              <div class="d-flex justify-content-between align-items-center text-muted" style="font-size: 11px;">
                <span>{{ art.date_formatted }}</span>
                <span><i class="bi bi-eye me-1"></i>{{ art.views_count || 0 }}</span>
              </div>
            </div>
          </article>
        </div>
      </div>
    </section>

    <!-- 3. DARK BAND: DERNIERS JEUX SORTIS -->
    <section v-if="releasedGames.length" class="jv-band-dark py-4 mb-5">
      <div class="container" style="max-width: 1080px;">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h3 class="fw-bold text-white mb-0 fs-5">Derniers jeux sortis</h3>
          <Link href="/jeux" class="text-white-50 small text-decoration-none fw-semibold">Tous &rarr;</Link>
        </div>

        <div class="jv-roller" style="grid-auto-columns: minmax(155px, 175px);">
          <Link
            v-for="(g, idx) in releasedGames"
            :key="g.id"
            :href="'/jeu/' + g.slug"
            class="text-decoration-none text-white"
          >
            <div class="position-relative rounded-3 overflow-hidden mb-2" style="height: 215px; background: #151517;">
              <img :src="g.cover_image" :alt="g.title" class="w-100 h-100 object-fit-cover">
              <span class="jv-rank-badge">{{ idx + 1 }}</span>
            </div>
            <div class="fw-bold small text-truncate">{{ g.title }}</div>
            <div class="text-white-50" style="font-size: 11px;">{{ (g.platforms_json || []).join(' • ') }}</div>
          </Link>
        </div>
      </div>
    </section>

    <!-- 4. DERNIÈRES NEWS JEUX VIDÉO (1 Big Card + 3-col Row + Centered Outline Button) -->
    <section class="container mb-5" style="max-width: 1080px;">
      <h3 class="fw-bold mb-3 fs-4">Dernières news jeux vidéo</h3>

      <div v-if="latestArticles[0]" class="jv-hero-card mb-3" style="height: 360px;">
        <Link :href="'/article/' + latestArticles[0].slug" class="d-block w-100 h-100 text-decoration-none">
          <img :src="latestArticles[0].featured_image" class="w-100 h-100 object-fit-cover">
          <div class="jv-hero-overlay">
            <span class="badge align-self-start mb-2" style="background-color: #0b495e;">{{ latestArticles[0].category?.name || 'NEWS JEU' }}</span>
            <h4 class="fw-bold text-white mb-1 fs-4">{{ latestArticles[0].title }}</h4>
            <div class="small text-white-50">{{ latestArticles[0].date_formatted }} &bull; {{ latestArticles[0].views_count }} vues</div>
          </div>
        </Link>
      </div>

      <div class="row g-3 mb-3">
        <div v-for="art in latestArticles.slice(1, 4)" :key="art.id" class="col-md-4">
          <article class="jv-card h-100 d-flex flex-column">
            <Link :href="'/article/' + art.slug">
              <img :src="art.featured_image" class="w-100 object-fit-cover" style="height: 155px;">
            </Link>
            <div class="p-3 d-flex flex-column flex-grow-1 justify-content-between">
              <div>
                <span class="fw-bold text-uppercase d-block mb-1" style="font-size: 10px; color: #0b495e;">{{ art.category?.name || 'NEWS' }}</span>
                <Link :href="'/article/' + art.slug" class="jv-card-title small mb-2">{{ art.title }}</Link>
              </div>
              <div class="d-flex justify-content-between align-items-center text-muted pt-2 border-top" style="font-size: 11px;">
                <span>{{ art.date_formatted }}</span>
                <span><i class="bi bi-eye me-1"></i>{{ art.views_count || 0 }} vues</span>
              </div>
            </div>
          </article>
        </div>
      </div>

      <div class="text-center">
        <Link href="/news" class="btn btn-sm btn-outline-secondary rounded-pill px-4 fw-bold">News jeux vidéo</Link>
      </div>
    </section>

    <!-- 5. JEUX LES PLUS ATTENDUS (Numbered Roller + Centered Button) -->
    <section v-if="upcomingGames.length" class="container mb-5" style="max-width: 1080px;">
      <h3 class="fw-bold mb-3 fs-5">Jeux les plus attendus</h3>
      <div class="jv-roller mb-3" style="grid-auto-columns: minmax(155px, 175px);">
        <Link
          v-for="(g, idx) in upcomingGames"
          :key="g.id"
          :href="'/jeu/' + g.slug"
          class="text-decoration-none"
          style="color: var(--jv-text);"
        >
          <div class="position-relative rounded-3 overflow-hidden mb-2" style="height: 215px; background: #151517;">
            <img :src="g.cover_image" :alt="g.title" class="w-100 h-100 object-fit-cover">
            <span class="jv-rank-badge">{{ idx + 1 }}</span>
          </div>
          <div class="fw-bold small text-truncate">{{ g.title }}</div>
          <div class="text-muted" style="font-size: 11px;">{{ (g.platforms_json || []).join(' • ') }}</div>
        </Link>
      </div>
      <div class="text-center">
        <Link href="/jeux" class="btn btn-sm btn-outline-secondary rounded-pill px-4 fw-bold">Jeux les plus attendus</Link>
      </div>
    </section>

    <!-- 6. DERNIER TEST (1 Huge Card + 3-col Row + Centered Button) -->
    <section v-if="testArticles.length" class="container mb-5" style="max-width: 1080px;">
      <h3 class="fw-bold mb-3 fs-4">Dernier test</h3>

      <div class="jv-hero-card mb-3" style="height: 380px;">
        <Link :href="'/article/' + testArticles[0].slug" class="d-block w-100 h-100 text-decoration-none">
          <img :src="testArticles[0].featured_image" class="w-100 h-100 object-fit-cover">
          <div class="jv-hero-overlay">
            <div class="d-flex align-items-center gap-2 mb-2">
              <span class="badge" style="background-color: #0b495e;">TEST</span>
              <span v-if="testArticles[0].score" class="jv-score-box">{{ testArticles[0].score }}/20</span>
            </div>
            <h4 class="fw-bold text-white mb-1 fs-4">{{ testArticles[0].title }}</h4>
            <div class="small text-white-50">{{ testArticles[0].date_formatted }} &bull; {{ testArticles[0].views_count }} vues</div>
          </div>
        </Link>
      </div>

      <div v-if="testArticles.length > 1" class="row g-3 mb-3">
        <div v-for="t in testArticles.slice(1, 4)" :key="t.id" class="col-md-4">
          <article class="jv-card h-100 d-flex flex-column">
            <Link :href="'/article/' + t.slug" class="position-relative d-block">
              <img :src="t.featured_image" class="w-100 object-fit-cover" style="height: 150px;">
              <span v-if="t.score" class="jv-score-box position-absolute bottom-0 end-0 m-2" style="font-size: 12px;">{{ t.score }}/20</span>
            </Link>
            <div class="p-3">
              <Link :href="'/article/' + t.slug" class="jv-card-title small mb-1">{{ t.title }}</Link>
              <div class="text-muted" style="font-size: 11px;">{{ t.date_formatted }} &bull; {{ t.views_count }} vues</div>
            </div>
          </article>
        </div>
      </div>

      <div class="text-center">
        <Link href="/tests" class="btn btn-sm btn-outline-secondary rounded-pill px-4 fw-bold">Tests de jeux</Link>
      </div>
    </section>

    <!-- 7. JEUX LES PLUS POPULAIRES -->
    <section v-if="popularGames.length" class="container mb-5" style="max-width: 1080px;">
      <h3 class="fw-bold mb-3 fs-5">Jeux les plus populaires</h3>
      <div class="jv-roller mb-3" style="grid-auto-columns: minmax(155px, 175px);">
        <Link
          v-for="(g, idx) in popularGames"
          :key="g.id"
          :href="'/jeu/' + g.slug"
          class="text-decoration-none"
          style="color: var(--jv-text);"
        >
          <div class="position-relative rounded-3 overflow-hidden mb-2" style="height: 215px; background: #151517;">
            <img :src="g.cover_image" :alt="g.title" class="w-100 h-100 object-fit-cover">
            <span class="jv-rank-badge">{{ idx + 1 }}</span>
          </div>
          <div class="fw-bold small text-truncate">{{ g.title }}</div>
          <div class="text-muted" style="font-size: 11px;">{{ (g.platforms_json || []).join(' • ') }}</div>
        </Link>
      </div>
      <div class="text-center">
        <Link href="/jeux" class="btn btn-sm btn-outline-secondary rounded-pill px-4 fw-bold">Jeux les plus populaires</Link>
      </div>
    </section>

    <!-- 8. DERNIÈRES ASTUCES + HIGH-TECH -->
    <section v-if="astuceArticles.length" class="container mb-5" style="max-width: 1080px;">
      <h3 class="fw-bold mb-3 fs-5">Dernières astuces</h3>
      <div class="row g-3 mb-3">
        <div v-for="a in astuceArticles.slice(0, 3)" :key="a.id" class="col-md-4">
          <article class="jv-card h-100 d-flex flex-column">
            <Link :href="'/article/' + a.slug">
              <img :src="a.featured_image" class="w-100 object-fit-cover" style="height: 155px;">
            </Link>
            <div class="p-3">
              <span class="fw-bold text-uppercase d-block mb-1" style="font-size: 10px; color: #30836f;">ASTUCE</span>
              <Link :href="'/article/' + a.slug" class="jv-card-title small mb-1">{{ a.title }}</Link>
              <div class="text-muted" style="font-size: 11px;">{{ a.date_formatted }} &bull; {{ a.views_count }} vues</div>
            </div>
          </article>
        </div>
      </div>
      <div class="text-center">
        <Link href="/soluces" class="btn btn-sm btn-outline-secondary rounded-pill px-4 fw-bold">Astuces</Link>
      </div>
    </section>

    <section v-if="techArticles.length" class="container mb-5" style="max-width: 1080px;">
      <h3 class="fw-bold mb-3 fs-5">Dernières News Tech &amp; Guides</h3>
      <div class="row g-3 mb-3">
        <div v-for="t in techArticles.slice(0, 3)" :key="t.id" class="col-md-4">
          <article class="jv-card h-100 d-flex flex-column">
            <Link :href="'/article/' + t.slug">
              <img :src="t.featured_image" class="w-100 object-fit-cover" style="height: 155px;">
            </Link>
            <div class="p-3">
              <span class="fw-bold text-uppercase d-block mb-1" style="font-size: 10px; color: #00698c;">HIGH-TECH</span>
              <Link :href="'/article/' + t.slug" class="jv-card-title small mb-1">{{ t.title }}</Link>
              <div class="text-muted" style="font-size: 11px;">{{ t.date_formatted }} &bull; {{ t.views_count }} vues</div>
            </div>
          </article>
        </div>
      </div>
      <div class="text-center">
        <Link href="/tech" class="btn btn-sm btn-outline-secondary rounded-pill px-4 fw-bold">News Tech</Link>
      </div>
    </section>

    <!-- 9. TOP FORUMS DE JEUX -->
    <section v-if="topForums.length" class="container mb-5" style="max-width: 1080px;">
      <h3 class="fw-bold mb-3 fs-5">Top forums de jeux</h3>
      <div class="jv-roller mb-3" style="grid-auto-columns: max-content;">
        <Link
          v-for="(topic, idx) in topForums"
          :key="topic.id"
          :href="'/forums/' + topic.slug"
          class="jv-pill"
        >
          <span class="badge rounded-circle" style="background-color: #da460b; color: #fff;">{{ idx + 1 }}</span>
          <span>{{ topic.title }}</span>
        </Link>
      </div>
    </section>

    <!-- 10. VIDEO FOOTER BAND (#e0dcd1) -->
    <section v-if="videoArticles.length" class="jv-band-video py-5">
      <div class="container" style="max-width: 1080px;">
        <h3 class="fw-bold mb-3 fs-4">La vidéo du moment</h3>
        <div class="row g-4 align-items-center">
          <div class="col-lg-8">
            <Link :href="'/article/' + videoArticles[0].slug" class="jv-hero-card d-block text-decoration-none" style="height: 340px;">
              <img :src="videoArticles[0].featured_image" class="w-100 h-100 object-fit-cover">
              <div class="jv-hero-overlay">
                <span class="badge bg-danger align-self-start mb-2"><i class="bi bi-play-fill me-1"></i>VIDÉO</span>
                <h4 class="fw-bold text-white mb-1">{{ videoArticles[0].title }}</h4>
              </div>
            </Link>
          </div>
          <div class="col-lg-4">
            <div class="jv-card p-3">
              <h6 class="fw-bold mb-2">À voir ensuite</h6>
              <div v-for="v in videoArticles" :key="v.id" class="py-2 border-bottom">
                <Link :href="'/article/' + v.slug" class="jv-card-title small">{{ v.title }}</Link>
                <div class="text-muted" style="font-size: 11px;">{{ v.date_formatted }} &bull; {{ v.views_count }} vues</div>
              </div>
              <div class="mt-3">
                <Link href="/videos" class="btn btn-sm btn-dark rounded-pill w-100 fw-bold">Toutes les vidéos &rarr;</Link>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </JvLayout>
</template>

<script setup>
import { ref, computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import JvLayout from '@/Layouts/JvLayout.vue';

const props = defineProps({
  heroArticles: { type: Array, default: () => [] },
  latestArticles: { type: Array, default: () => [] },
  testArticles: { type: Array, default: () => [] },
  astuceArticles: { type: Array, default: () => [] },
  videoArticles: { type: Array, default: () => [] },
  techArticles: { type: Array, default: () => [] },
  releasedGames: { type: Array, default: () => [] },
  upcomingGames: { type: Array, default: () => [] },
  popularGames: { type: Array, default: () => [] },
  topForums: { type: Array, default: () => [] },
});

const heroIdx = ref(0);
const activeHero = computed(() => props.heroArticles[heroIdx.value] || props.heroArticles[0]);

function nextHero() {
  if (!props.heroArticles.length) return;
  heroIdx.value = (heroIdx.value + 1) % props.heroArticles.length;
}
function prevHero() {
  if (!props.heroArticles.length) return;
  heroIdx.value = (heroIdx.value - 1 + props.heroArticles.length) % props.heroArticles.length;
}
</script>
