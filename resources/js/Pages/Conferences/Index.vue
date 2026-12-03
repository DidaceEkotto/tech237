<template>
  <FrontLayout>
    <Head>
      <title>Conférences & Événements Tech au Cameroun | Tech237</title>
      <meta name="description" content="Découvrez les sommets, meetups, hackathons et conférences tech au Cameroun et en Afrique.">
      <meta property="og:title" content="Conférences & Événements Tech | Tech237">
      <meta property="og:description" content="Agenda des grands événements technologiques et numériques.">
    </Head>

    <!-- TechCrunch-Style Green Upcoming Events Hero -->
    <section class="py-5 text-white position-relative overflow-hidden" style="background-color: #0A9E3E;">
      <div class="container position-relative z-1">
        <div class="row align-items-center g-4">
          <div class="col-lg-8">
            <div class="extra-small text-uppercase fw-bold mb-2" style="color: #E4F032; letter-spacing: 0.08em;">
              Agenda Tech &amp; Innovation
            </div>
            <h1 class="display-4 fw-black text-white mb-3">Événements &amp; Conférences</h1>
            <p class="lead text-white-50 mb-4" style="max-width: 620px;">
              Sommets, meetups, hackathons et conférences tech au Cameroun et en Afrique centrale.
            </p>
            <div class="d-flex align-items-center gap-3 flex-wrap">
              <button v-if="authUser" @click="showProposeModal = true" class="btn btn-light text-dark rounded-pill px-4 py-2 fw-bold">
                <i class="bi bi-calendar-plus me-1"></i> Proposer un Événement
              </button>
              <Link v-else href="/login" class="btn btn-light text-dark rounded-pill px-4 py-2 fw-bold">
                <i class="bi bi-person-fill me-1"></i> Connectez-vous pour proposer
              </Link>
              <a v-if="heroAd?.link_url" :href="heroAd.link_url" target="_blank" rel="noopener noreferrer" class="badge bg-dark bg-opacity-50 text-white text-decoration-none px-3 py-2 rounded-pill">
                <i class="bi bi-badge-ad text-warning me-1"></i> Sponsorisé &bull; {{ heroAd.title }}
              </a>
            </div>
          </div>

          <!-- Filter Card -->
          <div class="col-lg-4">
            <div class="p-3 bg-white text-dark shadow-sm" style="border-radius: 3px;">
              <h6 class="fw-black mb-3"><i class="bi bi-funnel text-success me-1"></i> Filtrer l'agenda</h6>
              <div class="mb-2">
                <label class="form-label extra-small fw-bold text-muted mb-1">À partir du</label>
                <input type="date" v-model="filterDate" class="form-control form-control-sm">
              </div>
              <div class="mb-2">
                <label class="form-label extra-small fw-bold text-muted mb-1">Ville</label>
                <CitySelect2
                  v-model="filterCity"
                  placeholder="Toutes les villes"
                  size="sm"
                  :include-all-option="true"
                  all-option-label="Toutes les villes"
                />
              </div>
              <div class="mb-3">
                <label class="form-label extra-small fw-bold text-muted mb-1">Mot-clé</label>
                <input type="text" v-model="filterSearch" class="form-control form-control-sm" placeholder="ex: IA, Hackathon, Sommet...">
              </div>
              <button @click="applyFilters" class="btn btn-dark w-100 rounded-pill btn-sm fw-bold">
                <i class="bi bi-search me-1"></i> Appliquer
              </button>
            </div>
          </div>
        </div>
      </div>
    </section>

    <div class="tc-stepped-divider mb-5">
      <div class="step-left" style="background-color: #0A9E3E;"></div>
      <div class="step-right" style="background-color: #ffffff;"></div>
    </div>

    <div class="conferences-index-page pb-5">
      <div class="container">
        <div class="row g-5">
          <!-- Left 8 cols: TechCrunch-style Hairline Events List -->
          <div class="col-lg-8">
            <div class="tc-section-head">
              <h2 class="tc-section-title" style="color: #141414;">Agenda des Conférences</h2>
            </div>

            <div v-if="conferences.data && conferences.data.length">
              <div v-for="conf in conferences.data" :key="conf.id" class="tc-feed-row">
                <div class="row g-3 align-items-center">
                  <div class="col-sm-4">
                    <div class="small text-muted fw-semibold">
                      <i class="bi bi-calendar3 me-1 text-success"></i> {{ formatConfDate(conf.event_date || conf.start_date) }}
                    </div>
                    <div class="extra-small text-muted mt-1">
                      <i class="bi bi-geo-alt me-1"></i> {{ conf.city || 'En ligne' }} &bull; {{ conf.is_free !== false ? 'Gratuit' : (conf.price || 'Payant') }}
                    </div>
                  </div>
                  <div class="col-sm-8 d-flex align-items-center justify-content-between gap-3">
                    <div>
                      <span v-if="conf.is_official || conf.is_official_admin" class="tc-kicker d-block mb-1">Officiel Tech237</span>
                      <Link :href="'/conference/' + conf.slug" class="tc-headline-link fs-5 d-block">
                        {{ conf.title_fr || conf.title }}
                      </Link>
                      <div class="extra-small text-muted mt-1">
                        <i class="bi bi-people me-1"></i> {{ conf.registrations_count || 0 }} inscrits
                      </div>
                    </div>
                    <Link :href="'/conference/' + conf.slug" class="tc-pill-link flex-shrink-0">Détails &rarr;</Link>
                  </div>
                </div>
              </div>
            </div>

            <div v-else class="text-center py-5 bg-white border">
              <i class="bi bi-calendar-x fs-1 text-muted d-block mb-2"></i>
              <h5 class="fw-bold text-dark" v-if="filterSearch">Aucun résultat trouvé pour votre recherche</h5>
              <h5 class="fw-bold text-dark" v-else>Aucune conférence ne correspond à vos critères.</h5>
              <p class="text-muted small">Essayez de modifier vos filtres ou proposez votre événement !</p>
            </div>

            <!-- Pagination -->
            <div v-if="conferences.links && conferences.links.length > 3" class="d-flex justify-content-center mt-4">
              <nav>
                <ul class="pagination pagination-sm">
                  <li v-for="(link, lIdx) in conferences.links" :key="lIdx" class="page-item" :class="{ 'active': link.active, 'disabled': !link.url }">
                    <Link class="page-link rounded-pill mx-1" :href="link.url || '#'" v-html="link.label" />
                  </li>
                </ul>
              </nav>
            </div>
          </div>

          <!-- Right 4 cols: TechCrunch Green Promo Box -->
          <div class="col-lg-4">
            <div class="p-4 text-white mb-4" style="background-color: #0A9E3E; border-radius: 3px;">
              <h4 class="fw-black text-white mb-2">Organisez votre événement avec Tech237</h4>
              <p class="small text-white-50 mb-4">
                Vous organisez un meetup, un hackathon ou une conférence tech ? Publiez votre événement sur notre agenda officiel et touchez la communauté.
              </p>
              <button v-if="authUser" @click="showProposeModal = true" class="btn btn-light text-dark rounded-pill px-4 fw-bold w-100">
                Proposer un événement &rarr;
              </button>
              <Link v-else href="/login" class="btn btn-light text-dark rounded-pill px-4 fw-bold w-100">
                Se connecter &rarr;
              </Link>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- PROPOSE EVENT MODAL -->
    <div v-if="showProposeModal" class="modal fade show d-block" tabindex="-1" style="background-color: rgba(0,0,0,0.6); z-index: 1050;">
      <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content rounded-4 border-0 shadow">
          <div class="modal-header border-0 pb-0">
            <h5 class="modal-title fw-bold"><i class="bi bi-calendar-plus text-danger me-2"></i>Proposer un événement tech</h5>
            <button type="button" class="btn-close" @click="showProposeModal = false"></button>
          </div>
          <form @submit.prevent="submitProposal">
            <div class="modal-body p-4">
              <div class="mb-3">
                <label class="form-label small fw-bold">Titre de l'événement <span class="text-danger">*</span></label>
                <input type="text" v-model="eventForm.title" class="form-control" placeholder="ex: Meetup Flutter & Dart Douala" required>
              </div>

              <div class="row g-2 mb-3">
                <div class="col-6">
                  <label class="form-label small fw-bold">Date de début <span class="text-danger">*</span></label>
                  <input type="date" v-model="eventForm.start_date" class="form-control form-control-sm" required>
                </div>
                <div class="col-6">
                  <label class="form-label small fw-bold">Date de fin</label>
                  <input type="date" v-model="eventForm.end_date" class="form-control form-control-sm">
                </div>
              </div>

              <div class="row g-2 mb-3">
                <div class="col-4">
                  <label class="form-label small fw-bold">Format</label>
                  <select v-model="eventForm.location_type" class="form-select form-select-sm">
                    <option value="in_person">Présentiel</option>
                    <option value="online">En ligne</option>
                    <option value="hybrid">Hybride</option>
                  </select>
                </div>
                <div class="col-4">
                  <label class="form-label small fw-bold">Ville <span class="text-danger">*</span></label>
                  <CitySelect2 
                    v-model="eventForm.city" 
                    placeholder="Ville..."
                    size="sm"
                    :required="true"
                  />
                </div>
                <div class="col-4">
                  <label class="form-label small fw-bold">Places Max</label>
                  <input type="number" min="10" v-model="eventForm.max_attendees" class="form-control form-control-sm" required>
                </div>
              </div>

              <div class="mb-3">
                <label class="form-label small fw-bold">Lieu exact ou lien de connexion</label>
                <input type="text" v-model="eventForm.venue_address" class="form-control form-control-sm" placeholder="Adresse précise ou lien Meet/Zoom">
              </div>

              <div class="mb-3">
                <label class="form-label small fw-bold">Description complète <span class="text-danger">*</span></label>
                <textarea v-model="eventForm.description" rows="4" class="form-control form-control-sm" placeholder="Présentation du programme, des intervenants, public visé..." required></textarea>
              </div>

              <div class="mb-3">
                <label class="form-label small fw-bold">Affiche / Image de couverture</label>
                <input type="file" @change="handleBannerUpload" class="form-control form-control-sm" accept="image/*">
              </div>
            </div>
            <div class="modal-footer border-0 pt-0">
              <button type="button" class="btn btn-light rounded-pill px-4" @click="showProposeModal = false">Annuler</button>
              <button type="submit" :disabled="isSubmitting" class="btn btn-melty rounded-pill px-4">Soumettre l'événement</button>
            </div>
          </form>
        </div>
      </div>
    </div>

  </FrontLayout>
</template>

<script setup>
import { ref, computed } from 'vue'
import { Head, Link, usePage, router } from '@inertiajs/vue3'
import FrontLayout from '@/Layouts/FrontLayout.vue'
import CitySelect2 from '@/Components/CitySelect2.vue'

const props = defineProps({
  conferences: Object,
  cities: Array,
  filters: Object,
})

const page = usePage()
const authUser = computed(() => page.props.auth?.user || null)
const heroAd = computed(() => page.props.adBanners?.hero_conferences?.[0] || null)
const heroBgImage = computed(() => {
  if (heroAd.value?.image) {
    const img = heroAd.value.image
    return img.startsWith('http') ? img : (img.startsWith('/') ? img : '/' + img)
  }
  return 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=1600&q=80'
})

const filterCity = ref(props.filters?.city || '')
const filterDate = ref(props.filters?.date || '')
const filterSearch = ref(props.filters?.search || '')

function formatConfDate(val) {
  if (!val) return 'Date à confirmer'
  const d = new Date(val)
  if (isNaN(d.getTime())) return val
  return d.toLocaleDateString('fr-FR', { day: 'numeric', month: 'short', year: 'numeric' })
}

function getConferenceImage(conf) {
  const img = conf?.cover_image || conf?.banner_image
  if (!img) return '/assets/images/default-event.jpg'
  if (img.startsWith('http://') || img.startsWith('https://')) return img
  return img.startsWith('/') ? img : '/' + img
}

function handleImgError(e) {
  e.target.src = '/assets/images/default-event.jpg'
}

function stripHtml(text) {
  if (!text) return ''
  return text.replace(/<[^>]*>/g, '').replace(/&nbsp;/g, ' ').trim()
}

function applyFilters() {
  router.get('/conferences', {
    city: filterCity.value || undefined,
    date: filterDate.value || undefined,
    search: filterSearch.value || undefined,
  }, {
    preserveState: true,
  })
}

// Propose Modal
const showProposeModal = ref(false)
const isSubmitting = ref(false)
const eventForm = ref({
  title: '',
  start_date: '',
  end_date: '',
  location_type: 'in_person',
  city: 'Douala',
  venue_address: '',
  max_attendees: 100,
  description: '',
  banner_image: null,
})

function handleBannerUpload(e) {
  eventForm.value.banner_image = e.target.files[0]
}

function submitProposal() {
  isSubmitting.value = true
  const data = new FormData()
  for (const key in eventForm.value) {
    if (eventForm.value[key] !== null) {
      data.append(key, eventForm.value[key])
    }
  }

  router.post('/conference/proposer', data, {
    onSuccess: () => {
      showProposeModal.value = false
      isSubmitting.value = false
    },
    onError: () => {
      isSubmitting.value = false
    }
  })
}
</script>

<style scoped>
.hover-shadow:hover {
  transform: translateY(-4px);
  box-shadow: 0 10px 25px rgba(0,0,0,0.08) !important;
}
.hover-danger:hover {
  color: #FF004B !important;
}
</style>
