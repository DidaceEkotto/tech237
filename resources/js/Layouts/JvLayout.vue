<template>
  <div class="min-vh-100 d-flex flex-column">
    <!-- ================================================================
         1. HEADER ORANGE SIGNATURE JEUXVIDEO.COM
         ================================================================ -->
    <header class="jv-header sticky-top" :class="{ 'jv-header--compact': isCompact }">
      <div class="container">
        <!-- Expanded Top Row (Logo centered + Right Utilities) -->
        <div v-show="!isCompact" class="d-flex align-items-center justify-content-between py-2">
          <div class="d-flex align-items-center gap-2" style="min-width: 120px;">
            <button
              @click="mobileMenuOpen = true"
              class="btn btn-sm text-white border border-white border-opacity-50 d-lg-none"
              aria-label="Menu"
            >
              <i class="bi bi-list fs-5"></i>
            </button>
          </div>

          <!-- Centered Brand Logo -->
          <Link href="/" class="text-decoration-none d-flex align-items-center gap-2 text-white">
            <span class="fw-black px-2 py-1 rounded-2 bg-white" style="color: #da460b; font-size: 16px; letter-spacing: -0.04em;">JV</span>
            <span class="fw-bold fs-3 text-white" style="letter-spacing: -0.03em;">
              {{ siteSettings.site_name || 'JV237' }}<span class="opacity-75 fw-normal fs-5">.com</span>
            </span>
          </Link>

          <!-- Right Controls: Circular White Icons (Search, Auth) + Theme Toggle -->
          <div class="d-flex align-items-center justify-content-end gap-2" style="min-width: 120px;">
            <button @click="openSearch" class="jv-icon-circle" title="Rechercher">
              <i class="bi bi-search fs-6"></i>
            </button>

            <div v-if="authUser" class="dropdown">
              <button class="jv-icon-circle dropdown-toggle" type="button" data-bs-toggle="dropdown" :title="authUser.name">
                <i class="bi bi-person-fill fs-6" style="color: #da460b;"></i>
              </button>
              <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2">
                <li class="px-3 py-1 small fw-bold">{{ authUser.name }}</li>
                <li class="px-3 pb-1 small text-muted">{{ authUser.rank_title }} &bull; {{ authUser.xp }} XP</li>
                <li><hr class="dropdown-divider"></li>
                <li>
                  <button @click="logout" class="dropdown-item text-danger">
                    <i class="bi bi-box-arrow-right me-2"></i> Déconnexion
                  </button>
                </li>
              </ul>
            </div>
            <Link v-else href="/login" class="jv-icon-circle" title="Connexion">
              <i class="bi bi-person fs-5"></i>
            </Link>

            <button
              type="button"
              @click="toggleDarkMode"
              class="jv-theme-switch"
              :title="isDark ? 'Mode clair' : 'Mode sombre'"
              aria-label="Changer de thème"
            >
              <span class="jv-theme-knob">
                <i class="bi" :class="isDark ? 'bi-moon-fill' : 'bi-sun-fill'"></i>
              </span>
            </button>
          </div>
        </div>

        <!-- Primary Navigation Row (Always visible, compact when scrolled) -->
        <div class="d-flex align-items-center justify-content-between py-2 gap-3 position-relative">
          <!-- Left: Compact Hamburger Drawer + Brand when scrolled -->
          <div class="d-flex align-items-center gap-2">
            <div v-show="isCompact" class="position-relative">
              <button
                @click="compactMenuOpen = !compactMenuOpen"
                class="btn btn-sm text-white p-1"
                aria-label="Menu compact"
              >
                <i class="bi fs-4" :class="compactMenuOpen ? 'bi-x-lg' : 'bi-list'"></i>
              </button>

              <!-- Compact Accordion Dropdown Panel (matches capture 11) -->
              <div
                v-if="compactMenuOpen"
                class="position-absolute top-100 start-0 mt-2 bg-white text-dark rounded-4 shadow-lg p-3"
                style="width: 265px; z-index: 1070;"
              >
                <div v-for="menu in navMenus" :key="menu.key" class="border-bottom py-2">
                  <button
                    @click="activeCompactGroup = activeCompactGroup === menu.key ? null : menu.key"
                    class="btn btn-link text-dark text-decoration-none fw-bold w-100 d-flex justify-content-between align-items-center p-0 small"
                  >
                    <span>{{ menu.label }}</span>
                    <i class="bi" :class="activeCompactGroup === menu.key ? 'bi-chevron-down' : 'bi-chevron-right'"></i>
                  </button>
                  <div v-if="activeCompactGroup === menu.key" class="ps-2 pt-2 d-flex flex-column gap-1">
                    <Link
                      v-for="item in menu.items"
                      :key="item.href"
                      :href="item.href"
                      class="text-dark text-decoration-none py-1 small"
                      @click="compactMenuOpen = false"
                    >
                      {{ item.label }}
                    </Link>
                  </div>
                </div>
              </div>
            </div>

            <Link v-show="isCompact" href="/" class="text-decoration-none text-white fw-bold fs-5 me-2 d-flex align-items-center gap-1">
              <span class="px-2 py-0 rounded bg-white" style="color: #da460b; font-size: 14px;">JV</span>
              <span class="d-none d-md-inline">{{ siteSettings.site_name || 'JV237' }}.com</span>
            </Link>
          </div>

          <!-- Center: 5 Main Dropdown Menus (Jeux, Actu, Soluces, Vidéos, Forums) -->
          <nav class="d-none d-lg-flex align-items-center gap-2 mx-auto">
            <div v-for="menu in navMenus" :key="menu.key" class="jv-dropdown-wrap">
              <Link :href="menu.href" class="jv-nav-link" :class="{ 'active': $page.url.startsWith(menu.match) }">
                {{ menu.label }}
              </Link>
              <div class="jv-dropdown-menu">
                <Link v-for="item in menu.items" :key="item.href" :href="item.href" class="jv-dropdown-item">
                  {{ item.label }}
                </Link>
              </div>
            </div>
          </nav>

          <!-- Right: Newsletter + Socials (Expanded) OR Compact Utilities (Scrolled) -->
          <div v-if="!isCompact" class="d-none d-lg-flex align-items-center gap-2">
            <a href="#jv-newsletter" class="btn btn-sm btn-light rounded-pill px-3 fw-bold" style="color: #0c0c16; font-size: 12px;">
              Newsletter
            </a>
            <div class="d-flex align-items-center gap-2 ms-1">
              <a :href="siteSettings.social_youtube || '#'" target="_blank" class="text-white opacity-75 hover-opacity-100"><i class="bi bi-youtube"></i></a>
              <a :href="siteSettings.social_twitch || '#'" target="_blank" class="text-white opacity-75 hover-opacity-100"><i class="bi bi-twitch"></i></a>
              <a :href="siteSettings.social_twitter || '#'" target="_blank" class="text-white opacity-75 hover-opacity-100"><i class="bi bi-twitter-x"></i></a>
              <a :href="siteSettings.social_instagram || '#'" target="_blank" class="text-white opacity-75 hover-opacity-100"><i class="bi bi-instagram"></i></a>
            </div>
          </div>

          <div v-else class="d-flex align-items-center gap-2">
            <button @click="openSearch" class="jv-icon-circle" title="Rechercher">
              <i class="bi bi-search fs-6"></i>
            </button>
            <Link v-if="!authUser" href="/login" class="jv-icon-circle" title="Connexion">
              <i class="bi bi-person fs-5"></i>
            </Link>
            <button type="button" @click="toggleDarkMode" class="jv-theme-switch" aria-label="Thème">
              <span class="jv-theme-knob">
                <i class="bi" :class="isDark ? 'bi-moon-fill' : 'bi-sun-fill'"></i>
              </span>
            </button>
          </div>
        </div>
      </div>

      <!-- Platform Sub-Nav (#232225) -->
      <div v-show="!isCompact" class="jv-platform-bar">
        <div class="container d-flex align-items-center justify-content-center gap-1 overflow-auto">
          <Link
            v-for="plat in navPlatforms"
            :key="plat.id"
            :href="'/plateforme/' + plat.slug"
            class="jv-platform-link"
            :class="{ 'active': $page.url === '/plateforme/' + plat.slug }"
          >
            {{ plat.name }}
          </Link>
        </div>
      </div>
    </header>

    <!-- Flash Banner -->
    <div v-if="$page.props.flash?.success" class="container mt-3">
      <div class="alert alert-success alert-dismissible fade show py-2 small mb-0">
        <i class="bi bi-check-circle-fill me-1"></i> {{ $page.props.flash.success }}
        <button type="button" class="btn-close py-2" data-bs-dismiss="alert"></button>
      </div>
    </div>

    <!-- ================================================================
         2. MAIN CONTENT WITH AUTOMATIC SKELETON ON PAGE NAVIGATION
         ================================================================ -->
    <main class="flex-grow-1">
      <PageSkeleton v-if="isNavigating" :variant="skeletonVariant" />
      <slot v-else />
    </main>

    <!-- ================================================================
         3. FOOTER TWO-TIER (#151517)
         ================================================================ -->
    <footer class="jv-footer mt-5 pt-5 pb-4">
      <div class="container">
        <div class="row g-4 pb-4" id="jv-newsletter" style="border-bottom: 1px solid #616161;">
          <div class="col-md-4">
            <h6 class="text-white fw-bold text-uppercase small mb-3">Nous suivre</h6>
            <div class="d-flex flex-wrap gap-2">
              <a :href="siteSettings.social_youtube || '#'" target="_blank" class="btn btn-sm btn-outline-light rounded-circle" style="width: 34px; height: 34px;"><i class="bi bi-youtube"></i></a>
              <a :href="siteSettings.social_twitch || '#'" target="_blank" class="btn btn-sm btn-outline-light rounded-circle" style="width: 34px; height: 34px;"><i class="bi bi-twitch"></i></a>
              <a :href="siteSettings.social_twitter || '#'" target="_blank" class="btn btn-sm btn-outline-light rounded-circle" style="width: 34px; height: 34px;"><i class="bi bi-twitter-x"></i></a>
              <a :href="siteSettings.social_instagram || '#'" target="_blank" class="btn btn-sm btn-outline-light rounded-circle" style="width: 34px; height: 34px;"><i class="bi bi-instagram"></i></a>
            </div>
          </div>

          <div class="col-md-4">
            <h6 class="text-white fw-bold text-uppercase small mb-3">Navigation rapide</h6>
            <div class="d-flex flex-wrap gap-3 small">
              <Link href="/news">Actualités</Link>
              <Link href="/tests">Tests</Link>
              <Link href="/soluces">Soluces</Link>
              <Link href="/videos">Vidéos</Link>
              <Link href="/forums">Forums</Link>
              <Link href="/jeux">Jeux</Link>
              <a href="/admin">Admin</a>
            </div>
          </div>

          <div class="col-md-4">
            <h6 class="text-white fw-bold text-uppercase small mb-2">Newsletter JV237</h6>
            <p class="small mb-2">Recevez le meilleur de l'actu jeux vidéo et tests chaque semaine.</p>
            <form @submit.prevent="submitNewsletter" class="d-flex gap-2">
              <input
                type="email"
                v-model="newsletterEmail"
                class="form-control form-control-sm bg-dark text-white border-secondary"
                placeholder="votre@email.com"
                required
              >
              <button type="submit" class="btn btn-sm fw-bold text-white px-3" style="background-color: #da460b;">
                OK
              </button>
            </form>
          </div>
        </div>

        <div class="pt-3 d-flex flex-wrap justify-content-between align-items-center gap-2" style="font-size: 0.75rem;">
          <div>
            &copy; {{ new Date().getFullYear() }} {{ siteSettings.site_name || 'JV237' }}. Propulsé avec Laravel 13, Inertia.js, Vue 3 &amp; Livewire.
          </div>
          <div class="d-flex gap-3">
            <Link href="/news">Contact</Link>
            <Link href="/forums">Modération</Link>
            <Link href="/articles">C.G.U.</Link>
          </div>
        </div>
      </div>
    </footer>

    <!-- Mobile Drawer -->
    <div v-if="mobileMenuOpen" class="position-fixed top-0 start-0 w-100 h-100" style="background: rgba(0,0,0,0.65); z-index: 1080;" @click="mobileMenuOpen = false">
      <div class="bg-white h-100 p-4 overflow-auto" style="width: 280px; color: #0c0c16;" @click.stop>
        <div class="d-flex justify-content-between align-items-center mb-4">
          <span class="fw-bold fs-5" style="color: #da460b;">{{ siteSettings.site_name || 'JV237' }}</span>
          <button @click="mobileMenuOpen = false" class="btn btn-sm btn-light"><i class="bi bi-x-lg"></i></button>
        </div>
        <div class="d-flex flex-column gap-2 fw-bold">
          <Link href="/" class="text-dark text-decoration-none py-2 border-bottom" @click="mobileMenuOpen = false">Accueil</Link>
          <Link href="/jeux" class="text-dark text-decoration-none py-2 border-bottom" @click="mobileMenuOpen = false">Jeux</Link>
          <Link href="/news" class="text-dark text-decoration-none py-2 border-bottom" @click="mobileMenuOpen = false">Actualités</Link>
          <Link href="/tests" class="text-dark text-decoration-none py-2 border-bottom" @click="mobileMenuOpen = false">Tests</Link>
          <Link href="/soluces" class="text-dark text-decoration-none py-2 border-bottom" @click="mobileMenuOpen = false">Soluces &amp; Astuces</Link>
          <Link href="/videos" class="text-dark text-decoration-none py-2 border-bottom" @click="mobileMenuOpen = false">Vidéos</Link>
          <Link href="/forums" class="text-dark text-decoration-none py-2 border-bottom" @click="mobileMenuOpen = false">Forums</Link>
        </div>
      </div>
    </div>

    <!-- Search Modal -->
    <div v-if="searchOpen" class="position-fixed top-0 start-0 w-100 h-100 d-flex align-items-start justify-content-center pt-5" style="background: rgba(12,12,22,0.85); z-index: 1090;" @click="searchOpen = false">
      <div class="bg-white rounded-3 shadow-lg p-4 w-100 mx-3" style="max-width: 640px; color: #0c0c16;" @click.stop>
        <div class="d-flex align-items-center gap-2 border-bottom pb-2 mb-3">
          <i class="bi bi-search text-muted"></i>
          <input
            ref="searchInputRef"
            type="text"
            v-model="searchQuery"
            @input="runSearch"
            class="form-control border-0 shadow-none fw-semibold"
            placeholder="Rechercher un jeu, un test, une news..."
          >
          <button @click="searchOpen = false" class="btn btn-sm btn-light"><i class="bi bi-x-lg"></i></button>
        </div>

        <div v-if="searchLoading" class="d-flex flex-column gap-2">
          <div v-for="i in 3" :key="i" class="jv-skeleton w-100" style="height: 44px;"></div>
        </div>

        <div v-else-if="searchResults.articles.length || searchResults.games.length" class="d-flex flex-column gap-2">
          <div v-if="searchResults.games.length" class="small fw-bold text-muted text-uppercase">Jeux</div>
          <Link
            v-for="g in searchResults.games"
            :key="'g-' + g.id"
            :href="'/jeu/' + g.slug"
            class="d-flex align-items-center gap-2 p-2 rounded text-decoration-none text-dark bg-light"
            @click="searchOpen = false"
          >
            <img :src="g.cover_image" class="rounded" style="width: 36px; height: 36px; object-fit: cover;">
            <span class="fw-bold small">{{ g.title }}</span>
          </Link>

          <div v-if="searchResults.articles.length" class="small fw-bold text-muted text-uppercase mt-2">Articles</div>
          <Link
            v-for="a in searchResults.articles"
            :key="'a-' + a.id"
            :href="'/article/' + a.slug"
            class="d-flex align-items-center justify-content-between p-2 rounded text-decoration-none text-dark bg-light"
            @click="searchOpen = false"
          >
            <span class="fw-semibold small text-truncate">{{ a.title }}</span>
            <span class="badge bg-dark ms-2">{{ a.type }}</span>
          </Link>
        </div>

        <div v-else-if="searchQuery.length >= 2" class="text-center text-muted small py-3">
          Aucun résultat pour "{{ searchQuery }}".
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted, nextTick } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import PageSkeleton from '@/Components/PageSkeleton.vue';

const page = usePage();
const authUser = computed(() => page.props.auth?.user || null);
const siteSettings = computed(() => page.props.siteSettings || {});
const navPlatforms = computed(() => page.props.navPlatforms || []);

const isCompact = ref(false);
const mobileMenuOpen = ref(false);
const compactMenuOpen = ref(false);
const activeCompactGroup = ref('jeux');
const isDark = ref(false);

const navMenus = [
  {
    key: 'jeux',
    label: 'Jeux',
    href: '/jeux',
    match: '/jeu',
    items: [
      { label: 'Derniers jeux sortis', href: '/jeux' },
      { label: 'Les plus populaires', href: '/jeux?filter=popular' },
      { label: 'Les plus attendus', href: '/jeux?filter=upcoming' },
      { label: 'Tous les Jeux', href: '/jeux' },
    ],
  },
  {
    key: 'actu',
    label: 'Actu',
    href: '/news',
    match: '/news',
    items: [
      { label: "Toute l'actualité", href: '/news' },
      { label: 'Tests', href: '/tests' },
      { label: 'High-Tech & Hardware', href: '/tech' },
    ],
  },
  {
    key: 'soluces',
    label: 'Soluces',
    href: '/soluces',
    match: '/soluces',
    items: [
      { label: 'Dernières astuces', href: '/soluces' },
      { label: "Guides d'achat", href: '/articles' },
    ],
  },
  {
    key: 'videos',
    label: 'Vidéos',
    href: '/videos',
    match: '/videos',
    items: [
      { label: 'Toutes les vidéos', href: '/videos' },
    ],
  },
  {
    key: 'forums',
    label: 'Forums',
    href: '/forums',
    match: '/forums',
    items: [
      { label: 'Tous les forums', href: '/forums' },
      { label: 'Forum PS5', href: '/forums?plateforme=ps5' },
      { label: 'Forum PC', href: '/forums?plateforme=pc' },
    ],
  },
];

// Skeleton navigation state
const isNavigating = ref(false);
const skeletonVariant = ref('list');

let removeStartListener = null;
let removeFinishListener = null;

function handleScroll() {
  isCompact.value = window.scrollY > 120;
}

function toggleDarkMode() {
  isDark.value = !isDark.value;
  document.documentElement.classList.toggle('jv-dark', isDark.value);
  localStorage.setItem('jv_dark', isDark.value ? '1' : '0');
}

onMounted(() => {
  if (localStorage.getItem('jv_dark') === '1') {
    isDark.value = true;
    document.documentElement.classList.add('jv-dark');
  }
  window.addEventListener('scroll', handleScroll, { passive: true });

  removeStartListener = router.on('start', (event) => {
    const url = event.detail?.visit?.url?.pathname || '/';
    if (url === '/') {
      skeletonVariant.value = 'home';
    } else if (url.startsWith('/article/') || url.startsWith('/jeu/') || url.startsWith('/forums/')) {
      skeletonVariant.value = 'detail';
    } else {
      skeletonVariant.value = 'list';
    }
    isNavigating.value = true;
  });

  removeFinishListener = router.on('finish', () => {
    isNavigating.value = false;
  });
});

onUnmounted(() => {
  window.removeEventListener('scroll', handleScroll);
  if (removeStartListener) removeStartListener();
  if (removeFinishListener) removeFinishListener();
});

// Search modal
const searchOpen = ref(false);
const searchQuery = ref('');
const searchLoading = ref(false);
const searchResults = ref({ articles: [], games: [] });
const searchInputRef = ref(null);
let searchTimer = null;

function openSearch() {
  searchOpen.value = true;
  nextTick(() => searchInputRef.value?.focus());
}

function runSearch() {
  clearTimeout(searchTimer);
  if (searchQuery.value.trim().length < 2) {
    searchResults.value = { articles: [], games: [] };
    return;
  }
  searchLoading.value = true;
  searchTimer = setTimeout(async () => {
    try {
      const res = await fetch('/api/search?q=' + encodeURIComponent(searchQuery.value));
      searchResults.value = await res.json();
    } finally {
      searchLoading.value = false;
    }
  }, 220);
}

// Newsletter
const newsletterEmail = ref('');
function submitNewsletter() {
  router.post('/newsletter', { email: newsletterEmail.value }, {
    preserveScroll: true,
    onSuccess: () => {
      newsletterEmail.value = '';
    },
  });
}

function logout() {
  router.post('/logout');
}
</script>
