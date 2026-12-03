<template>
  <FrontLayout>
    <Head>
      <title>Tech237 - Là où les idées deviennent des projets | Média Tech, Startups &amp; Innovation</title>
      <meta name="description" content="Tech237 - Là où les idées deviennent des projets. Toute l'actualité tech, intelligence artificielle, startups, code, gaming et recrutement IT au Cameroun." />
      <meta property="og:type" content="website" />
      <meta property="og:title" content="Tech237 - Là où les idées deviennent des projets" />
      <meta property="og:description" content="Le média de référence de la tech, des startups et de l'innovation au Cameroun et en Afrique." />
      <meta property="og:image" content="/assets/images/logo.png" />
    </Head>

    <!-- ================================================================
         1. TECHCRUNCH SIGNATURE GREEN HERO BAND
         ================================================================ -->
    <section class="py-4 py-lg-5" style="background-color: #0A9E3E; color: #ffffff;">
      <div class="container">
        <div class="row g-3 align-items-stretch">
          <!-- Column 1 (Left 5 cols): Main Featured Story or Slider -->
          <div class="col-lg-5 d-flex">
            <div v-if="heroArticles && heroArticles[0]" class="tc-hero-tile w-100" style="min-height: 410px;">
              <Link :href="'/article/' + heroArticles[0].slug" class="d-block w-100 h-100 text-decoration-none">
                <img
                  :src="'/' + (heroArticles[0].featured_image || 'storage/images/chatgpt_hero.jpg')"
                  :alt="heroArticles[0].title_fr"
                  class="w-100 h-100 object-fit-cover"
                  style="min-height: 410px;"
                >
                <div class="tc-hero-tile-overlay">
                  <span class="badge align-self-start text-uppercase fw-bold mb-2 px-2 py-1" style="background-color: #0A9E3E; color: #fff; font-size: 10px; border-radius: 2px;">
                    {{ heroArticles[0].category?.name_fr || 'À LA UNE' }}
                  </span>
                  <h1 class="fw-black text-white mb-2" style="font-size: clamp(1.35rem, 2.2vw, 1.9rem); line-height: 1.15;">
                    {{ locale === 'en' ? (heroArticles[0].title_en || heroArticles[0].title_fr) : heroArticles[0].title_fr }}
                  </h1>
                  <div class="small text-white-50 d-flex align-items-center gap-2 flex-wrap">
                    <span class="text-white fw-semibold">{{ heroArticles[0].author?.name || 'Rédaction Tech237' }}</span>
                    <span>&bull;</span>
                    <span>{{ heroArticles[0].date_formatted }}</span>
                    <span>&bull;</span>
                    <span><i class="bi bi-eye me-1"></i>{{ heroArticles[0].views_count || 0 }}</span>
                  </div>
                </div>
              </Link>
            </div>
            <div v-else-if="sliders && sliders.length" class="tc-hero-tile w-100 position-relative" style="min-height: 410px;">
              <img :src="'/' + sliders[currentSlide].image" :alt="sliders[currentSlide].title_fr" class="w-100 h-100 object-fit-cover" style="min-height: 410px;">
              <div class="tc-hero-tile-overlay">
                <span class="badge align-self-start text-uppercase fw-bold mb-2 px-2 py-1" style="background-color: #0A9E3E; color: #fff; font-size: 10px; border-radius: 2px;">À LA UNE</span>
                <h1 class="fw-black text-white mb-2 fs-3">{{ locale === 'en' ? (sliders[currentSlide].title_en || sliders[currentSlide].title_fr) : sliders[currentSlide].title_fr }}</h1>
                <a v-if="sliders[currentSlide].link_url" :href="sliders[currentSlide].link_url" class="btn btn-sm btn-light rounded-pill px-3 fw-bold align-self-start mt-2">
                  {{ locale === 'en' ? 'Read more' : 'Découvrir' }} &rarr;
                </a>
              </div>
            </div>
          </div>

          <!-- Column 2 (Center 3 cols): 2 Stacked Secondary Stories -->
          <div class="col-lg-3 d-flex flex-column gap-3">
            <div
              v-for="art in (heroArticles || []).slice(1, 3)"
              :key="art.id"
              class="tc-hero-tile flex-grow-1"
              style="min-height: 197px;"
            >
              <Link :href="'/article/' + art.slug" class="d-block w-100 h-100 text-decoration-none">
                <img
                  :src="'/' + (art.featured_image || 'storage/images/gta6_hero.jpg')"
                  :alt="art.title_fr"
                  class="w-100 h-100 object-fit-cover"
                  style="min-height: 197px;"
                >
                <div class="tc-hero-tile-overlay p-3">
                  <span class="badge align-self-start text-uppercase fw-bold mb-1 px-2 py-1" style="background-color: #0A9E3E; color: #fff; font-size: 9px; border-radius: 2px;">
                    {{ art.category?.name_fr || 'TECH' }}
                  </span>
                  <h2 class="fw-bold text-white mb-1 fs-6" style="line-height: 1.25;">
                    {{ locale === 'en' ? (art.title_en || art.title_fr) : art.title_fr }}
                  </h2>
                  <div class="extra-small text-white-50 d-flex justify-content-between align-items-center">
                    <span>{{ art.date_formatted }}</span>
                    <span><i class="bi bi-eye me-1"></i>{{ art.views_count || 0 }}</span>
                  </div>
                </div>
              </Link>
            </div>
          </div>

          <!-- Column 3 (Right 4 cols): Top Headlines List + Entrepreneur Highlight -->
          <div class="col-lg-4 d-flex flex-column justify-content-between ps-lg-3">
            <div>
              <div class="d-flex align-items-center justify-content-between pb-2 mb-1" style="border-bottom: 1px solid rgba(255,255,255,0.28);">
                <span class="text-uppercase fw-black small" style="letter-spacing: 0.08em; color: #E4F032;">
                  <i class="bi bi-lightning-charge-fill me-1"></i> {{ locale === 'en' ? 'Top Headlines' : 'À ne pas manquer' }}
                </span>
                <Link href="/category/high-tech" class="text-white small text-decoration-none fw-bold">
                  {{ locale === 'en' ? 'All' : 'Tout' }} &rarr;
                </Link>
              </div>

              <div
                v-for="art in (heroArticles || []).slice(3, 7)"
                :key="art.id"
                class="py-3"
                style="border-bottom: 1px solid rgba(255,255,255,0.22);"
              >
                <Link :href="'/article/' + art.slug" class="text-white text-decoration-none d-block fw-bold" style="font-size: 15px; line-height: 1.3;">
                  {{ locale === 'en' ? (art.title_en || art.title_fr) : art.title_fr }}
                </Link>
                <div class="extra-small text-white-50 mt-1 d-flex align-items-center gap-2">
                  <span>{{ art.category?.name_fr || 'Tech237' }}</span>
                  <span>&bull;</span>
                  <span>{{ art.date_formatted }}</span>
                  <span>&bull;</span>
                  <span><i class="bi bi-eye me-1"></i>{{ art.views_count || 0 }}</span>
                </div>
              </div>
            </div>

            <!-- Entrepreneur du mois compact strip -->
            <div v-if="entrepreneurOfMonth" class="mt-3 p-3 d-flex align-items-center gap-3" style="background: rgba(0, 0, 0, 0.24); border: 1px solid rgba(255,255,255,0.22); border-radius: 3px;">
              <img
                v-if="entrepreneurOfMonth.photo && !entrepreneurOfMonth.photo.includes('author-default.png')"
                :src="'/' + entrepreneurOfMonth.photo"
                :alt="entrepreneurOfMonth.name"
                class="rounded-circle border border-2 border-white flex-shrink-0"
                style="width: 48px; height: 48px; object-fit: cover;"
              >
              <div v-else class="rounded-circle bg-dark text-white fw-bold d-flex align-items-center justify-content-center flex-shrink-0" style="width: 48px; height: 48px;">
                {{ (entrepreneurOfMonth.name || 'E').charAt(0).toUpperCase() }}
              </div>
              <div class="overflow-hidden flex-grow-1">
                <div class="extra-small text-uppercase fw-bold" style="color: #E4F032; letter-spacing: 0.05em;">Entrepreneur du mois</div>
                <div class="fw-bold text-white text-truncate small">{{ entrepreneurOfMonth.name }}</div>
                <div class="extra-small text-white-50 text-truncate">{{ entrepreneurOfMonth.role_title || entrepreneurOfMonth.role_or_title }}</div>
              </div>
              <Link href="/entrepreneur-du-mois" class="btn btn-sm btn-light rounded-pill px-3 fw-bold flex-shrink-0" style="font-size: 11px;">
                Portrait
              </Link>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Stepped TechCrunch Green -> White Divider -->
    <div class="tc-stepped-divider mb-5">
      <div class="step-left" style="background-color: #0A9E3E;"></div>
      <div class="step-right" style="background-color: #ffffff;"></div>
    </div>

    <!-- ================================================================
         2. LATEST NEWS FEED + PURPLE MOST POPULAR SIDEBAR
         ================================================================ -->
    <div class="container mb-5">
      <div class="row g-4 g-lg-5">
        <!-- Left 8 cols: Latest News Hairline Feed -->
        <div class="col-lg-8">
          <div class="tc-section-head">
            <h2 class="tc-section-title">{{ locale === 'en' ? 'Latest News' : 'Dernières Actualités' }}</h2>
            <Link href="/category/high-tech" class="tc-pill-link">
              {{ locale === 'en' ? 'See More' : 'Voir plus' }} <i class="bi bi-arrow-right"></i>
            </Link>
          </div>

          <div>
            <article
              v-for="art in ((latestArticles && latestArticles.length) ? latestArticles : (heroArticles || [])).slice(0, 8)"
              :key="art.id"
              class="tc-feed-row"
            >
              <div class="row g-3 align-items-center">
                <div class="col-4 col-sm-3">
                  <Link :href="'/article/' + art.slug" class="d-block overflow-hidden" style="border-radius: 2px;">
                    <img
                      :src="'/' + (art.featured_image || 'storage/images/chatgpt_hero.jpg')"
                      :alt="art.title_fr"
                      class="w-100 object-fit-cover"
                      style="height: 105px;"
                    >
                  </Link>
                </div>
                <div class="col-8 col-sm-9">
                  <div class="d-flex align-items-center gap-2 mb-1">
                    <span class="tc-kicker">{{ art.category?.name_fr || 'ACTUALITÉ' }}</span>
                  </div>
                  <h3 class="mb-1" style="font-size: clamp(1rem, 1.5vw, 1.25rem);">
                    <Link :href="'/article/' + art.slug" class="tc-headline-link">
                      {{ locale === 'en' ? (art.title_en || art.title_fr) : art.title_fr }}
                    </Link>
                  </h3>
                  <div class="small text-muted d-flex align-items-center gap-2 flex-wrap">
                    <span class="fw-semibold text-dark">{{ art.author?.name || 'Rédaction Tech237' }}</span>
                    <span>&bull;</span>
                    <span>{{ art.date_formatted }}</span>
                    <span>&bull;</span>
                    <span><i class="bi bi-eye me-1"></i>{{ art.views_count || 0 }} vues</span>
                  </div>
                </div>
              </div>
            </article>
          </div>

          <!-- Home Middle Ad Banner -->
          <div v-if="homeMiddleAd" class="my-4 p-3 border text-center bg-light">
            <div class="extra-small text-muted mb-1 text-uppercase font-monospace" style="font-size: 9px; letter-spacing: 1px;">Sponsor &bull; Partenaire</div>
            <a v-if="homeMiddleAd.image" :href="homeMiddleAd.link_url || '#'" target="_blank" rel="noopener noreferrer">
              <img :src="'/' + homeMiddleAd.image" :alt="homeMiddleAd.title || 'Publicité'" class="img-fluid" style="max-height: 140px; width: 100%; object-fit: cover;">
            </a>
            <div v-else-if="homeMiddleAd.custom_code" v-html="homeMiddleAd.custom_code"></div>
          </div>
        </div>

        <!-- Right 4 cols: Newsletter + Purple Most Popular + Poll + Ad -->
        <div class="col-lg-4">
          <!-- Clean TechCrunch-style Newsletter Card -->
          <div class="p-4 border mb-4 bg-white" style="border-radius: 3px; border-color: #E5E7EB !important;">
            <div class="d-flex align-items-center gap-2 mb-2">
              <span class="fw-black px-2 py-1 text-white" style="background: #0A9E3E; font-size: 11px; border-radius: 2px;">T237</span>
              <span class="fw-bold text-uppercase extra-small text-muted" style="letter-spacing: 0.06em;">Newsletters</span>
            </div>
            <h5 class="fw-black text-dark mb-1">La tech camerounaise chaque matin</h5>
            <p class="small text-muted mb-3">Analyses, levées de fonds, projets et offres IT directement dans votre boîte.</p>
            <form @submit.prevent="submitSidebarNewsletter">
              <input
                type="email"
                v-model="sidebarEmail"
                class="form-control form-control-sm mb-2 py-2"
                placeholder="Votre adresse email"
                required
              >
              <button type="submit" class="btn btn-sm w-100 rounded-pill fw-bold text-white py-2" style="background-color: #0A9E3E;">
                {{ locale === 'en' ? 'Subscribe' : "S'abonner gratuitement" }}
              </button>
              <div v-if="sidebarSubscribed" class="small text-success fw-bold mt-2">
                <i class="bi bi-check-circle-fill me-1"></i> Merci pour votre inscription !
              </div>
            </form>
          </div>

          <!-- Electric Purple "Most Popular / Les Plus Lus" Card -->
          <div class="tc-most-popular mb-4">
            <div class="d-flex align-items-center justify-content-between mb-3">
              <h5 class="fw-black mb-0 text-white" style="font-size: 1.25rem;">
                {{ locale === 'en' ? 'Most Popular' : 'Les Plus Lus' }}
              </h5>
              <span class="tc-most-popular-badge">
                <i class="bi bi-lightning-fill"></i>
              </span>
            </div>
            <div>
              <div v-for="(trend, idx) in (trendingArticles || []).slice(0, 5)" :key="trend.id" class="tc-most-popular-item">
                <Link :href="'/article/' + trend.slug">
                  <span class="me-1" style="color: #E4F032;">{{ idx + 1 }}.</span>
                  {{ locale === 'en' ? (trend.title_en || trend.title_fr) : trend.title_fr }}
                </Link>
                <div class="extra-small mt-1" style="color: rgba(255,255,255,0.72);">
                  <i class="bi bi-eye me-1"></i>{{ trend.views_count || 0 }} vues
                </div>
              </div>
            </div>
          </div>

          <!-- Daily Tech Poll -->
          <DailyTechPoll v-if="activePoll" :poll="activePoll" class="mb-4" />

          <!-- Sidebar Ad Banner -->
          <div v-if="sidebarAd" class="p-3 mb-4 border text-center bg-light" style="border-radius: 3px;">
            <div class="extra-small text-muted mb-1 text-uppercase font-monospace" style="font-size: 9px; letter-spacing: 1px;">Sponsor &bull; Partenaire</div>
            <a v-if="sidebarAd.image" :href="sidebarAd.link_url || '#'" target="_blank" rel="noopener noreferrer">
              <img :src="'/' + sidebarAd.image" :alt="sidebarAd.title || 'Publicité'" class="img-fluid w-100" style="max-height: 280px; object-fit: cover;">
            </a>
            <div v-else-if="sidebarAd.custom_code" v-html="sidebarAd.custom_code"></div>
          </div>
        </div>
      </div>
    </div>

    <!-- Stepped Purple Divider -->
    <div class="tc-stepped-divider mb-5">
      <div class="step-left" style="background-color: #5C24FF;"></div>
      <div class="step-right" style="background-color: #E5E7EB;"></div>
    </div>

    <!-- ================================================================
         3. CATEGORY SPOTLIGHT: HIGH-TECH & IA
         ================================================================ -->
    <section v-if="techArticles && techArticles.length" class="container mb-5">
      <div class="tc-section-head">
        <h2 class="tc-section-title">High-Tech &amp; IA</h2>
        <Link href="/category/high-tech" class="tc-pill-link">
          {{ locale === 'en' ? 'View all' : 'Voir tout' }} <i class="bi bi-arrow-right"></i>
        </Link>
      </div>

      <div class="row g-4 mb-4">
        <div class="col-lg-6">
          <Link :href="'/article/' + techArticles[0].slug" class="tc-hero-tile d-block text-decoration-none" style="height: 360px;">
            <img :src="'/' + (techArticles[0].featured_image || 'storage/images/chatgpt_hero.jpg')" class="w-100 h-100 object-fit-cover">
            <div class="tc-hero-tile-overlay">
              <span class="badge align-self-start text-uppercase fw-bold mb-2 px-2 py-1" style="background: #0A9E3E; font-size: 10px;">IA &amp; TECH</span>
              <h3 class="fw-black text-white mb-2 fs-4">{{ locale === 'en' ? (techArticles[0].title_en || techArticles[0].title_fr) : techArticles[0].title_fr }}</h3>
              <div class="extra-small text-white-50">
                {{ techArticles[0].date_formatted }} &bull; <i class="bi bi-eye me-1"></i>{{ techArticles[0].views_count || 0 }} vues
              </div>
            </div>
          </Link>
        </div>
        <div class="col-lg-6 d-flex flex-column justify-content-center">
          <div v-for="art in techArticles.slice(1, 4)" :key="art.id" class="tc-feed-row">
            <span class="tc-kicker mb-1 d-block">{{ art.category?.name_fr || 'HIGH-TECH' }}</span>
            <h4 class="mb-1 fs-5">
              <Link :href="'/article/' + art.slug" class="tc-headline-link">
                {{ locale === 'en' ? (art.title_en || art.title_fr) : art.title_fr }}
              </Link>
            </h4>
            <div class="extra-small text-muted">
              {{ art.date_formatted }} &bull; <i class="bi bi-eye me-1"></i>{{ art.views_count || 0 }} vues
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ================================================================
         4. DARK BAND: GAMING, LAB TESTS & APPS
         ================================================================ -->
    <section v-if="(gameReviews && gameReviews.length) || (appReviews && appReviews.length)" class="py-5 mb-5" style="background-color: #141414; color: #ffffff;">
      <div class="container">
        <div class="tc-section-head">
          <h2 class="tc-section-title" style="color: #0A9E3E;">Tests &amp; Lab</h2>
          <div class="d-flex gap-2">
            <Link href="/tests-jeux-video" class="btn btn-sm btn-outline-light rounded-pill px-3 fw-bold">Jeux Vidéo &rarr;</Link>
            <Link href="/tests-applications" class="btn btn-sm btn-outline-light rounded-pill px-3 fw-bold">Apps &rarr;</Link>
          </div>
        </div>

        <div class="row g-4">
          <div v-for="gr in (gameReviews || []).slice(0, 2)" :key="'gr-' + gr.id" class="col-md-6 col-lg-3">
            <Link :href="'/test-jeu/' + gr.slug" class="d-block text-decoration-none h-100 p-3" style="background: #1F1F1F; border-top: 3px solid #0A9E3E;">
              <div class="position-relative mb-3 overflow-hidden" style="height: 150px;">
                <img :src="'/' + (gr.cover_image || 'storage/images/gta6_hero.jpg')" class="w-100 h-100 object-fit-cover">
                <span class="badge position-absolute top-0 end-0 m-2 fw-black" style="background: #0A9E3E; color: #fff;">{{ gr.final_score }}/20</span>
              </div>
              <div class="extra-small text-uppercase fw-bold mb-1" style="color: #E4F032;">Test Jeu</div>
              <h6 class="fw-bold text-white mb-1">{{ gr.game_name }}</h6>
              <p class="extra-small text-white-50 mb-0">{{ formatCardDescription(gr.summary_fr) }}</p>
            </Link>
          </div>
          <div v-for="ar in (appReviews || []).slice(0, 2)" :key="'ar-' + ar.id" class="col-md-6 col-lg-3">
            <Link :href="'/test-application/' + ar.slug" class="d-block text-decoration-none h-100 p-3" style="background: #1F1F1F; border-top: 3px solid #5C24FF;">
              <div class="position-relative mb-3 overflow-hidden" style="height: 150px;">
                <img :src="'/' + (ar.cover_image || 'storage/images/chatgpt_hero.jpg')" class="w-100 h-100 object-fit-cover">
                <span class="badge position-absolute top-0 end-0 m-2 fw-black" style="background: #5C24FF; color: #fff;">{{ ar.final_score }}/20</span>
              </div>
              <div class="extra-small text-uppercase fw-bold mb-1" style="color: #E4F032;">Test App</div>
              <h6 class="fw-bold text-white mb-1">{{ ar.app_name }}</h6>
              <p class="extra-small text-white-50 mb-0">{{ formatCardDescription(ar.summary_fr) }}</p>
            </Link>
          </div>
        </div>
      </div>
    </section>

    <!-- ================================================================
         5. ACID CHARTREUSE BAND: STARTUPS & PROJETS 237 (Like TC Venture)
         ================================================================ -->
    <section v-if="(featuredStartups && featuredStartups.length) || (featuredProjects && featuredProjects.length)" class="py-5 mb-5" style="background-color: #E4F032; color: #141414;">
      <div class="container">
        <div class="tc-section-head">
          <h2 class="tc-section-title" style="color: #141414;">Startups &amp; Projets 237</h2>
          <div class="d-flex gap-2">
            <Link href="/startups" class="tc-pill-link">Startups &rarr;</Link>
            <Link href="/projets" class="tc-pill-link">Projets &rarr;</Link>
          </div>
        </div>

        <div v-if="featuredStartups && featuredStartups.length" class="row g-3 mb-4">
          <div v-for="st in featuredStartups.slice(0, 4)" :key="'st-' + st.id" class="col-md-6 col-lg-3">
            <div class="p-3 bg-white h-100 d-flex flex-column justify-content-between" style="border: 1px solid rgba(20,20,20,0.12); border-radius: 3px;">
              <div>
                <div class="d-flex align-items-center gap-2 mb-2">
                  <img :src="'/' + (st.logo || 'assets/images/default-startup.png')" class="border" style="width: 42px; height: 42px; object-fit: cover; border-radius: 3px;">
                  <div class="overflow-hidden">
                    <h6 class="fw-black text-dark mb-0 text-truncate">{{ st.name }}</h6>
                    <small class="text-muted">{{ st.city || 'Cameroun' }} &bull; {{ st.legal_type || 'SARL' }}</small>
                  </div>
                </div>
                <p class="small text-secondary mb-3">{{ formatCardDescription(st.description) }}</p>
              </div>
              <Link :href="'/startups/' + (st.slug || st.id)" class="tc-pill-link justify-content-center w-100">
                Découvrir &rarr;
              </Link>
            </div>
          </div>
        </div>

        <div v-if="featuredProjects && featuredProjects.length" class="row g-3">
          <div v-for="proj in featuredProjects.slice(0, 4)" :key="'pr-' + proj.id" class="col-md-6 col-lg-3">
            <div class="p-3 bg-dark text-white h-100 d-flex flex-column justify-content-between" style="border-radius: 3px;">
              <div>
                <div class="d-flex justify-content-between align-items-start mb-2">
                  <span class="badge text-uppercase fw-bold" style="background: #0A9E3E; font-size: 10px;">{{ formatProjectType(proj) }}</span>
                  <button @click="upvoteProject(proj)" class="btn btn-xs btn-outline-light rounded-pill px-2 py-0" style="font-size: 11px;">
                    <i class="bi bi-caret-up-fill"></i> {{ proj.upvotes_count || 0 }}
                  </button>
                </div>
                <h6 class="fw-bold text-white mb-1">{{ proj.name }}</h6>
                <p class="extra-small text-white-50 mb-3">{{ formatCardDescription(proj.description) }}</p>
              </div>
              <Link :href="'/projet/' + (proj.slug || proj.id)" class="text-decoration-none fw-bold small" style="color: #E4F032;">
                Voir le projet &rarr;
              </Link>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ================================================================
         6. UPCOMING EVENTS + SÉRIES + DOSSIERS (IN BRIEF)
         ================================================================ -->
    <div class="container mb-5">
      <div class="row g-5">
        <!-- Upcoming Events -->
        <div v-if="upcomingEvents && upcomingEvents.length" class="col-lg-6">
          <div class="tc-section-head">
            <h2 class="tc-section-title" style="font-size: 1.75rem;">Événements</h2>
            <Link href="/conferences" class="tc-pill-link">Agenda &rarr;</Link>
          </div>
          <div>
            <div v-for="conf in upcomingEvents.slice(0, 5)" :key="conf.id" class="tc-feed-row d-flex justify-content-between align-items-center gap-3">
              <div>
                <div class="extra-small text-muted fw-semibold">
                  <i class="bi bi-calendar3 me-1 text-success"></i> {{ conf.date_formatted || conf.starts_at }}
                  <span v-if="conf.city"> &bull; {{ conf.city }}</span>
                </div>
                <Link :href="'/conference/' + (conf.slug || conf.id)" class="tc-headline-link d-block mt-1">
                  {{ locale === 'en' ? (conf.title_en || conf.title_fr) : conf.title_fr }}
                </Link>
              </div>
              <Link :href="'/conference/' + (conf.slug || conf.id)" class="tc-pill-link flex-shrink-0">Voir</Link>
            </div>
          </div>
        </div>

        <!-- Séries & Streaming / Dossiers -->
        <div class="col-lg-6">
          <div class="tc-section-head">
            <h2 class="tc-section-title" style="font-size: 1.75rem;">Séries &amp; Dossiers</h2>
            <Link href="/category/series" class="tc-pill-link">Explorer &rarr;</Link>
          </div>
          <div v-if="seriesArticles && seriesArticles.length">
            <div v-for="art in seriesArticles.slice(0, 4)" :key="'ser-' + art.id" class="tc-feed-row">
              <span class="tc-kicker mb-1 d-block">SÉRIES &amp; CULTURE</span>
              <Link :href="'/article/' + art.slug" class="tc-headline-link d-block mb-1">
                {{ locale === 'en' ? (art.title_en || art.title_fr) : art.title_fr }}
              </Link>
              <div class="extra-small text-muted">
                {{ art.date_formatted }} &bull; <i class="bi bi-eye me-1"></i>{{ art.views_count || 0 }} vues
              </div>
            </div>
          </div>
          <div v-if="dossiers && dossiers.length" class="d-flex flex-wrap gap-2 mt-3">
            <Link v-for="dos in dossiers.slice(0, 6)" :key="dos.id" :href="'/dossier/' + dos.slug" class="tc-pill-link">
              # {{ locale === 'en' ? (dos.title_en || dos.title_fr) : dos.title_fr }}
            </Link>
          </div>
        </div>
      </div>
    </div>
  </FrontLayout>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue'
import { Head, Link, usePage } from '@inertiajs/vue3'
import FrontLayout from '@/Layouts/FrontLayout.vue'
import DailyTechPoll from '@/Components/DailyTechPoll.vue'

const props = defineProps({
  activePoll: Object,
  latestPocs: Array,
  sliders: Array,
  entrepreneurOfMonth: Object,
  mostReadArticle: Object,
  upcomingEvents: Array,
  featuredStartups: Array,
  featuredProjects: Array,
  heroArticles: Array,
  latestArticles: Array,
  trendingArticles: Array,
  seriesArticles: Array,
  cinemaArticles: Array,
  techArticles: Array,
  gamingArticles: Array,
  gameReviews: Array,
  appReviews: Array,
  interviews: Array,
  dailyInterview: Object,
  dossiers: Array,
})

const page = usePage()
const locale = computed(() => page.props.currentLocale || 'fr')
const siteSettings = computed(() => page.props.siteSettings || {})

const stripHtml = (text) => {
  if (!text) return ''
  return text.replace(/<[^>]*>/g, '').replace(/&nbsp;/g, ' ').trim()
}

const formatCardDescription = (text) => {
  if (!text) return ''
  const clean = text
    .replace(/<br\s*[\/]?>/gi, ' ')
    .replace(/<[^>]*>/g, '')
    .replace(/&nbsp;/g, ' ')
    .replace(/\s+/g, ' ')
    .trim()
  return clean.length > 95 ? clean.substring(0, 95) + '...' : clean
}

const formatProjectType = (proj) => {
  if (!proj) return 'Application Web'
  if (Array.isArray(proj.app_types) && proj.app_types.length) {
    return proj.app_types[0]
  }
  if (Array.isArray(proj.game_types) && proj.game_types.length) {
    return proj.game_types[0]
  }
  const map = {
    web: 'Application Web',
    mobile: 'Application Mobile',
    desktop: 'Logiciel Desktop',
    game: 'Jeu Vidéo',
  }
  return map[proj.project_type] || proj.project_type || 'Application Web'
}

function upvoteProject(proj) {
  fetch(`/projets/${proj.id}/upvote`, {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'X-Requested-With': 'XMLHttpRequest',
      'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
    }
  }).then(r => {
    if (r.status === 401) {
      window.location.href = '/login'
      return
    }
    return r.json()
  }).then(data => {
    if (data && data.success) {
      proj.upvotes_count = data.upvotes_count
      proj.has_upvoted = data.upvoted
    }
  }).catch(() => {})
}

// Ad Banners: Home Middle and Sidebar
const homeMiddleAd = computed(() => page.props.adBanners?.home_middle?.[0] || null)
const sidebarAd = computed(() => page.props.adBanners?.sidebar?.[0] || null)

// Carousel logic
const currentSlide = ref(0)
let slideInterval = null

function nextSlide() {
  if (!props.sliders || !props.sliders.length) return
  currentSlide.value = (currentSlide.value + 1) % props.sliders.length
}

function prevSlide() {
  if (!props.sliders || !props.sliders.length) return
  currentSlide.value = (currentSlide.value - 1 + props.sliders.length) % props.sliders.length
}

onMounted(() => {
  if (props.sliders && props.sliders.length > 1) {
    slideInterval = setInterval(nextSlide, 5000)
  }
})

onUnmounted(() => {
  if (slideInterval) clearInterval(slideInterval)
})

// Sidebar Newsletter
const sidebarEmail = ref('')
const sidebarSubscribed = ref(false)

function submitSidebarNewsletter() {
  sidebarSubscribed.value = true
  sidebarEmail.value = ''
}
</script>

<style scoped>
.extra-small {
  font-size: 11px;
}
</style>
