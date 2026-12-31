<template>
  <JvLayout>
    <Head title="Accueil - Actualités Jeux Vidéo, Tests, Soluces & Forums" />

    <!-- 1. INTRO & TRENDING PILLS ("En ce moment") -->
    <div class="container pt-3 pb-2">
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

    <!-- 2. HERO FEATURED CAROUSEL + 4-COLUMN NEWS ROLLER -->
    <section class="container mb-5">
      <div v-if="heroArticles.length" class="jv-hero-card mb-3" style="height: 410px;">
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
            <h2 class="fw-bold text-white mb-2" style="font-size: clamp(1.3rem, 2.3vw, 1.75rem); line-height: 1.2;">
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
      <div class="jv-roller" style="grid-auto-columns: minmax(250px, 1fr);">
        <article v-for="art in latestArticles.slice(0, 4)" :key="art.id" class="jv-card d-flex flex-column">
          <Link :href="'/article/' + art.slug" class="position-relative d-block">
            <img :src="art.featured_image" :alt="art.title" class="w-100 object-fit-cover" style="height: 145px;">
            <span v-if="art.score" class="jv-score-box position-absolute bottom-0 end-0 m-2" style="font-size: 12px;">
              {{ art.score }}/20
            </span>
          </Link>
          <div class="p-3 d-flex flex-column flex-grow-1 justify-content-between">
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
    </section>

    <!-- 3. DARK BAND: DERNIERS JEUX SORTIS -->
    <section v-if="releasedGames.length" class="jv-band-dark py-4 mb-5">
      <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h3 class="fw-bold text-white mb-0 fs-4">Derniers jeux sortis</h3>
          <Link href="/jeux" class="btn btn-sm btn-outline-light rounded-pill px-3 fw-bold">Tous les jeux &rarr;</Link>
        </div>

        <div class="jv-roller" style="grid-auto-columns: minmax(175px, 195px);">
          <Link
            v-for="(g, idx) in releasedGames"
            :key="g.id"
            :href="'/jeu/' + g.slug"
            class="text-decoration-none text-white"
          >
            <div class="position-relative rounded-3 overflow-hidden mb-2" style="height: 230px; background: #151517;">
              <img :src="g.cover_image" :alt="g.title" class="w-100 h-100 object-fit-cover">
              <span class="jv-rank-badge">{{ idx + 1 }}</span>
            </div>
            <div class="fw-bold small text-truncate">{{ g.title }}</div>
            <div class="text-white-50" style="font-size: 11px;">{{ (g.platforms_json || []).join(' • ') }}</div>
          </Link>
        </div>
      </div>
    </section>

    <!-- 4. MAIN NEWS FEED (LEFT 8) + STICKY SIDEBAR (RIGHT 4) -->
    <section class="jv-band-light py-5 mb-5">
      <div class="container">
        <div class="row g-4">
          <!-- Main 8 cols -->
          <div class="col-lg-8">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <h3 class="fw-bold mb-0 fs-4">Dernières news jeux vidéo</h3>
              <Link href="/news" class="btn btn-sm btn-outline-secondary rounded-pill px-3 fw-bold">News jeux vidéo &rarr;</Link>
            </div>

            <!-- Big Featured Article -->
            <div v-if="latestArticles[0]" class="jv-hero-card mb-3" style="height: 320px;">
              <Link :href="'/article/' + latestArticles[0].slug" class="d-block w-100 h-100 text-decoration-none">
                <img :src="latestArticles[0].featured_image" class="w-100 h-100 object-fit-cover">
                <div class="jv-hero-overlay">
                  <span class="badge align-self-start mb-2" style="background-color: #0b495e;">{{ latestArticles[0].category?.name || 'NEWS JEU' }}</span>
                  <h4 class="fw-bold text-white mb-1">{{ latestArticles[0].title }}</h4>
                  <div class="small text-white-50">{{ latestArticles[0].date_formatted }} &bull; {{ latestArticles[0].views_count }} vues</div>
                </div>
              </Link>
            </div>

            <!-- 2-Column Grid -->
            <div class="row g-3">
              <div v-for="art in latestArticles.slice(1, 7)" :key="art.id" class="col-md-6">
                <article class="jv-card h-100 d-flex flex-column">
                  <Link :href="'/article/' + art.slug">
                    <img :src="art.featured_image" class="w-100 object-fit-cover" style="height: 165px;">
                  </Link>
                  <div class="p-3 d-flex flex-column flex-grow-1 justify-content-between">
                    <div>
                      <span class="fw-bold text-uppercase d-block mb-1" style="font-size: 10px; color: #0b495e;">
                        {{ art.category?.name || 'NEWS' }}
                      </span>
                      <Link :href="'/article/' + art.slug" class="jv-card-title small mb-2">
                        {{ art.title }}
                      </Link>
                    </div>
                    <div class="d-flex justify-content-between align-items-center text-muted pt-2 border-top" style="font-size: 11px;">
                      <span>{{ art.date_formatted }}</span>
                      <span><i class="bi bi-eye me-1"></i>{{ art.views_count || 0 }} vues</span>
                    </div>
                  </div>
                </article>
              </div>
            </div>
          </div>

          <!-- Sticky Right Sidebar -->
          <div class="col-lg-4">
            <div class="sticky-top" style="top: 84px;">
              <!-- Top Jeux les plus attendus (1..8 Orange Gradient List) -->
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

              <!-- Derniers Tests (/20) -->
              <div class="jv-card p-3 mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                  <h5 class="fw-bold mb-0 fs-6"><i class="bi bi-award-fill me-1" style="color: #da460b;"></i>Derniers Tests</h5>
                  <Link href="/tests" class="small fw-bold text-decoration-none" style="color: var(--jv-link);">Voir tout</Link>
                </div>
                <div class="d-flex flex-column gap-3">
                  <Link
                    v-for="t in testArticles.slice(0, 4)"
                    :key="t.id"
                    :href="'/article/' + t.slug"
                    class="d-flex align-items-center gap-3 text-decoration-none"
                  >
                    <div class="jv-score-box flex-shrink-0" style="min-width: 48px; font-size: 13px;">
                      {{ t.score ?? '17' }}<span class="opacity-75" style="font-size: 10px;">/20</span>
                    </div>
                    <div class="overflow-hidden">
                      <div class="fw-bold small text-truncate" style="color: var(--jv-text);">{{ t.title }}</div>
                      <div class="text-muted" style="font-size: 11px;">{{ t.date_formatted }} &bull; {{ t.views_count }} vues</div>
                    </div>
                  </Link>
                </div>
              </div>

              <!-- Interactive Poll Card -->
              <div class="jv-card p-3">
                <span class="badge mb-2" style="background-color: #da460b;">Sondage Communauté</span>
                <h6 class="fw-bold mb-3">Quel jeu attendez-vous le plus ?</h6>
                <div class="d-flex flex-column gap-2">
                  <button
                    v-for="opt in pollOptions"
                    :key="opt.id"
                    @click="votePoll(opt.id)"
                    class="btn btn-sm text-start border d-flex justify-content-between align-items-center"
                    :class="votedOption === opt.id ? 'border-danger fw-bold' : ''"
                    style="color: var(--jv-text);"
                  >
                    <span>{{ opt.label }}</span>
                    <span v-if="votedOption" class="badge bg-secondary">{{ opt.pct }}%</span>
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- 5. ASTUCES & TECH -->
    <section class="container mb-5">
      <div class="row g-4">
        <div class="col-lg-6">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="fw-bold mb-0 fs-4">Dernières astuces &amp; soluces</h3>
            <Link href="/soluces" class="btn btn-sm btn-outline-secondary rounded-pill px-3 fw-bold">Soluces &rarr;</Link>
          </div>
          <div class="d-flex flex-column gap-3">
            <Link
              v-for="a in astuceArticles"
              :key="a.id"
              :href="'/article/' + a.slug"
              class="jv-card p-2 d-flex align-items-center gap-3 text-decoration-none"
            >
              <img :src="a.featured_image" class="rounded flex-shrink-0 object-fit-cover" style="width: 110px; height: 74px;">
              <div>
                <span class="fw-bold text-uppercase" style="font-size: 10px; color: #30836f;">ASTUCE</span>
                <div class="jv-card-title small">{{ a.title }}</div>
                <div class="text-muted" style="font-size: 11px;">{{ a.date_formatted }} &bull; {{ a.views_count }} vues</div>
              </div>
            </Link>
          </div>
        </div>

        <div class="col-lg-6">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="fw-bold mb-0 fs-4">High-Tech &amp; Guides d'achat</h3>
            <Link href="/tech" class="btn btn-sm btn-outline-secondary rounded-pill px-3 fw-bold">Tech &rarr;</Link>
          </div>
          <div class="d-flex flex-column gap-3">
            <Link
              v-for="t in techArticles"
              :key="t.id"
              :href="'/article/' + t.slug"
              class="jv-card p-2 d-flex align-items-center gap-3 text-decoration-none"
            >
              <img :src="t.featured_image" class="rounded flex-shrink-0 object-fit-cover" style="width: 110px; height: 74px;">
              <div>
                <span class="fw-bold text-uppercase" style="font-size: 10px; color: #00698c;">HIGH-TECH</span>
                <div class="jv-card-title small">{{ t.title }}</div>
                <div class="text-muted" style="font-size: 11px;">{{ t.date_formatted }} &bull; {{ t.views_count }} vues</div>
              </div>
            </Link>
          </div>
        </div>
      </div>
    </section>

    <!-- 6. TOP FORUMS DE JEUX (NUMBERED PILL ROLLER) -->
    <section v-if="topForums.length" class="container mb-5">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold mb-0 fs-4">Top forums de jeux</h3>
        <Link href="/forums" class="btn btn-sm btn-outline-secondary rounded-pill px-3 fw-bold">Tous les forums &rarr;</Link>
      </div>
      <div class="jv-roller" style="grid-auto-columns: max-content;">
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

    <!-- 7. VIDEO FOOTER BAND (#e0dcd1) -->
    <section v-if="videoArticles.length" class="jv-band-video py-5">
      <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h3 class="fw-bold mb-0 fs-4">La vidéo du moment</h3>
          <Link href="/videos" class="btn btn-sm btn-dark rounded-pill px-3 fw-bold">Toutes les vidéos &rarr;</Link>
        </div>
        <div class="row g-4 align-items-center">
          <div class="col-lg-8">
            <Link :href="'/article/' + videoArticles[0].slug" class="jv-hero-card d-block text-decoration-none" style="height: 360px;">
              <img :src="videoArticles[0].featured_image" class="w-100 h-100 object-fit-cover">
              <div class="jv-hero-overlay">
                <span class="badge bg-danger align-self-start mb-2"><i class="bi bi-play-fill me-1"></i>VIDÉO</span>
                <h4 class="fw-bold text-white mb-1">{{ videoArticles[0].title }}</h4>
                <div class="small text-white-50">{{ videoArticles[0].summary }}</div>
              </div>
            </Link>
          </div>
          <div class="col-lg-4">
            <div class="jv-card p-3">
              <h6 class="fw-bold mb-2">Prochaines vidéos</h6>
              <div v-for="v in videoArticles" :key="v.id" class="py-2 border-bottom">
                <Link :href="'/article/' + v.slug" class="jv-card-title small">{{ v.title }}</Link>
                <div class="text-muted" style="font-size: 11px;">{{ v.date_formatted }} &bull; {{ v.views_count }} vues</div>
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

const votedOption = ref(null);
const pollOptions = ref([
  { id: 1, label: 'Grand Theft Auto VI', pct: 58 },
  { id: 2, label: 'Ghost of Yotei', pct: 24 },
  { id: 3, label: 'Fable', pct: 18 },
]);
function votePoll(id) {
  votedOption.value = id;
}
</script>
