@php
  $p = config('portfolio.profile');
  $socials = config('portfolio.socials');
  $projects = collect(config('portfolio.projects'))->values()->map(function ($pr, $i) {
      $pr['index'] = $i;
      $pr['image'] = !empty($pr['image']) ? asset($pr['image']) : null;
      $pr['gallery'] = collect($pr['gallery'] ?? [])->map(fn ($g) => asset($g))->all();
      $pr['color'] = $pr['color'] ?? '#2f6bff';
      return $pr;
  });
  $categories = $projects->pluck('category')->filter()->unique()->values();
  $pad = fn ($n) => str_pad($n, 2, '0', STR_PAD_LEFT);
@endphp
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $p['first_name'] }} {{ $p['last_name'] }} — {{ $p['role'] }}</title>
  <meta name="description" content="{{ $p['intro'] }}">
  <meta name="theme-color" content="#050507">
  <meta property="og:title" content="{{ $p['first_name'] }} {{ $p['last_name'] }} — {{ $p['role'] }}">
  <meta property="og:description" content="{{ $p['intro'] }}">
  <meta property="og:image" content="{{ asset($p['photo']) }}">

  <link href="{{ asset('assets/img/favicon.png') }}" rel="icon">
  <link href="{{ asset('assets/img/apple-touch-icon.png') }}" rel="apple-touch-icon">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&family=Inter:wght@300;400;500;600&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
  <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.min.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/css/portfolio.css') }}?v=11" rel="stylesheet">

  <script>
    // Reveal animations are prepared only when JS runs; if the scripts fail to load, show everything.
    document.documentElement.classList.add('js');
    setTimeout(function () {
      if (window.__ready) return;
      document.documentElement.classList.remove('js');
      document.body.classList.remove('is-loading');
      var l = document.getElementById('loader'); if (l) l.remove();
    }, 6000);
  </script>
  <script type="importmap">
    { "imports": { "three": "https://cdn.jsdelivr.net/npm/three@0.170.0/build/three.module.js" } }
  </script>
</head>

<body class="is-loading">

  {{-- ============ PRELOADER ============ --}}
  <div class="loader" id="loader" aria-hidden="true">
    <div class="loader__inner">
      <span class="loader__name">{{ $p['first_name'] }}<em>.</em></span>
      <span class="loader__count"><span id="loaderCount">0</span>%</span>
    </div>
    <div class="loader__bar"><span id="loaderBar"></span></div>
  </div>

  {{-- ============ WEBGL ============ --}}
  <canvas id="webgl" aria-hidden="true"></canvas>
  <div class="grain" aria-hidden="true"></div>

  {{-- ============ CURSOR ============ --}}
  <div class="cursor" id="cursor" aria-hidden="true"><span class="cursor__label" id="cursorLabel"></span></div>
  <div class="cursor-dot" id="cursorDot" aria-hidden="true"></div>

  {{-- ============ NAV ============ --}}
  <header class="nav" id="nav">
    <a href="#top" class="nav__logo" data-magnetic>
      <span class="nav__logo-mark">W<em>T</em></span>
    </a>
    <nav class="nav__links" aria-label="Navigation principale">
      <a href="#about" data-hover>À propos</a>
      <a href="#work" data-hover>Projets</a>
      <a href="#awards" data-hover>Distinctions</a>
      <a href="#services" data-hover>Services</a>
      <a href="#journey" data-hover>Parcours</a>
      <a href="#contact" data-hover>Contact</a>
    </nav>
    <div class="nav__right">
      @if($p['available'])
        <span class="status-pill"><span class="pulse"></span>Disponible</span>
      @endif
      <button class="nav__burger" id="burger" aria-label="Ouvrir le menu" aria-expanded="false"><span></span><span></span></button>
    </div>
  </header>

  <div class="menu" id="menu" aria-hidden="true">
    <nav>
      <a href="#about"><small>01</small>À propos</a>
      <a href="#work"><small>02</small>Projets</a>
      <a href="#awards"><small>03</small>Distinctions</a>
      <a href="#services"><small>04</small>Services</a>
      <a href="#journey"><small>05</small>Parcours</a>
      <a href="#contact"><small>06</small>Contact</a>
    </nav>
    <div class="menu__foot">
      @foreach($socials as $s)<a href="{{ $s['url'] }}" target="_blank" rel="noopener">{{ $s['name'] }}</a>@endforeach
    </div>
  </div>

  <main id="top">

    {{-- ============ HERO ============ --}}
    <section class="hero" id="hero" data-scene="0">
      <div class="hero__photo">
        <picture>
          <source media="(max-width: 600px)" srcset="{{ asset('assets/img/profile/wa-mobile.webp') }}">
          <img src="{{ asset($p['photo_hero']) }}" alt="Portrait de {{ $p['first_name'] }} {{ $p['last_name'] }}">
        </picture>
      </div>

      <div class="hero__content">
        <p class="eyebrow hero__eyebrow" data-reveal>
          <span class="mono">// {{ $p['role'] }}</span>
          <span class="dot-sep"></span>
          <span class="mono">{{ $p['location'] }}</span>
        </p>

        <h1 class="hero__title" aria-label="{{ $p['first_name'] }} {{ $p['last_name'] }}">
          <span class="line"><span class="split" data-split>{{ $p['first_name'] }}</span></span>
          <span class="line line--outline"><span class="split" data-split>{{ \Illuminate\Support\Str::title($p['last_name']) }}</span><span class="hero__star">✦</span></span>
        </h1>

        <div class="hero__bottom">
          <p class="hero__intro" data-reveal>
            Je suis <span class="rotator" id="rotator" data-words='@json($p['roles'])'><span>{{ $p['roles'][0] }}</span></span><br>
            {{ $p['intro'] }}
          </p>
          <div class="hero__ctas" data-reveal>
            <a href="#work" class="btn btn--primary" data-magnetic><span>Voir mes projets</span><i class="bi bi-arrow-down-right"></i></a>
            <a href="{{ asset($p['cv']) }}" class="btn btn--ghost" data-magnetic download><span>Télécharger le CV</span><i class="bi bi-download"></i></a>
          </div>
        </div>
      </div>

      <div class="hero__meta">
        <span class="mono"><i class="bi bi-clock"></i> <span id="localTime">--:--</span> · {{ $p['city'] ?? 'Cotonou' }}</span>
        <a href="#about" class="scroll-hint" aria-label="Défiler"><span class="mono">Scroll</span><span class="scroll-hint__line"></span></a>
        <span class="mono">© {{ date('Y') }}</span>
      </div>
    </section>

    {{-- ============ ABOUT ============ --}}
    <section class="section about" id="about" data-scene="1">
      <div class="section__head">
        <span class="section__index mono">(01)</span>
        <h2 class="section__label mono">À propos</h2>
      </div>

      <p class="about__statement" data-words-reveal>{{ $p['statement'] }}</p>

      <div class="about__grid">
        <figure class="about__portrait" data-tilt>
          <div class="about__portrait-inner">
            <img src="{{ asset($p['photo']) }}" alt="{{ $p['first_name'] }} {{ $p['last_name'] }}" loading="lazy">
            <figcaption>
              <span class="mono">{{ $p['first_name'] }} {{ $p['last_name'] }}</span>
              <span class="mono">{{ $p['location'] }}</span>
            </figcaption>
          </div>
        </figure>

        <div class="about__side">
          <div class="stats">
            @foreach(config('portfolio.stats') as $stat)
              <div class="stat" data-reveal>
                <span class="stat__value"><span data-count="{{ $stat['value'] }}">0</span>{{ $stat['suffix'] }}</span>
                <span class="stat__label">{{ $stat['label'] }}</span>
              </div>
            @endforeach
            <div class="stat" data-reveal>
              <span class="stat__value"><span data-count="{{ $projects->count() }}">0</span></span>
              <span class="stat__label">projets présentés</span>
            </div>
          </div>

          <div class="skills">
            @foreach(config('portfolio.skills') as $group)
              <div class="skill-group" data-reveal>
                <h3><i class="bi {{ $group['icon'] }}"></i> {{ $group['group'] }}</h3>
                @foreach($group['items'] as $skill)
                  <div class="skill">
                    <div class="skill__top"><span>{{ $skill['name'] }}</span><span class="mono">{{ $skill['level'] }}%</span></div>
                    <div class="skill__bar"><span style="--w: {{ $skill['level'] }}%"></span></div>
                  </div>
                @endforeach
              </div>
            @endforeach
          </div>
        </div>
      </div>
    </section>

    {{-- ============ WORK ============ --}}
    <section class="section work" id="work" data-scene="2">
      <div class="section__head">
        <span class="section__index mono">(02)</span>
        <h2 class="section__label mono">Projets sélectionnés</h2>
      </div>

      <div class="work__top">
        <h2 class="display" data-reveal>Des idées<br><em>devenues réelles.</em></h2>
        <div class="filters" role="tablist" aria-label="Filtrer les projets">
          <button class="filter is-active" data-filter="*" data-hover>Tous <sup>{{ $pad($projects->count()) }}</sup></button>
          @foreach($categories as $cat)
            <button class="filter" data-filter="{{ \Illuminate\Support\Str::slug($cat) }}" data-hover>{{ $cat }} <sup>{{ $pad($projects->where('category', $cat)->count()) }}</sup></button>
          @endforeach
        </div>
      </div>

      <div class="projects" id="projects">
        @foreach($projects as $pr)
          @php $host = !empty($pr['url']) ? preg_replace('#^www\.#', '', parse_url($pr['url'], PHP_URL_HOST)) : null; @endphp
          <article class="project" data-cat="{{ \Illuminate\Support\Str::slug($pr['category'] ?? '') }}" data-project="{{ $pr['index'] }}" style="--c: {{ $pr['color'] }}" data-cursor="Ouvrir">
            <div class="browser">
              <div class="browser__bar">
                <span class="browser__dots"><i></i><i></i><i></i></span>
                <span class="browser__url"><i class="bi {{ $host ? 'bi-lock-fill' : 'bi-code-slash' }}"></i>{{ $host ?? \Illuminate\Support\Str::slug($pr['title']) . '.local' }}</span>
              </div>
              <div class="browser__screen">
                @if($pr['image'])
                  <img src="{{ $pr['image'] }}" alt="Aperçu du site {{ $pr['title'] }}" loading="lazy">
                @else
                  <div class="project__cover" aria-hidden="true">
                    <span class="project__cover-title">{{ $pr['title'] }}</span>
                    <span class="project__cover-grid"></span>
                    <span class="project__cover-orb"></span>
                  </div>
                @endif
              </div>
            </div>
            <div class="project__body">
              <div class="project__meta mono">
                <span class="project__num">{{ $pad($pr['index'] + 1) }}</span>
                <span>{{ $pr['category'] ?? '' }}</span>
                <span>{{ $pr['year'] ?? '' }}</span>
                @if($host)<span class="project__live"><i></i>En ligne</span>@endif
              </div>
              <div class="project__head">
                {{-- the button's ::after covers the whole card, so the full card opens the details --}}
                <h3 class="project__title"><button type="button" class="project__open">{{ $pr['title'] }}</button></h3>
                @if($host)
                  <a href="{{ $pr['url'] }}" class="project__visit" target="_blank" rel="noopener" aria-label="Visiter le site {{ $pr['title'] }}" data-cursor="Visiter"><i class="bi bi-arrow-up-right"></i></a>
                @endif
              </div>
              <p class="project__summary">{{ $pr['summary'] ?? '' }}</p>
              @if(!empty($pr['stack']))
                <div class="project__stack">@foreach(array_slice($pr['stack'], 0, 4) as $t)<span>{{ $t }}</span>@endforeach</div>
              @endif
            </div>
          </article>
        @endforeach
      </div>
      <div class="projects__more">
        <button type="button" class="btn btn--ghost" id="moreProjects" hidden data-magnetic><span>Voir plus de projets</span><i class="bi bi-plus-lg"></i></button>
      </div>
    </section>

    {{-- ============ AWARDS ============ --}}
    @if(count(config('portfolio.awards', [])))
    <section class="section awards" id="awards" data-scene="2">
      <div class="section__head">
        <span class="section__index mono">(03)</span>
        <h2 class="section__label mono">Distinctions</h2>
      </div>

      @foreach(config('portfolio.awards') as $a)
        <article class="award">
          <span class="award__year" aria-hidden="true">{{ $a['year'] }}</span>

          <div class="award__text">
            <span class="award__badge" data-reveal><i class="bi bi-trophy-fill"></i>{{ $a['rank'] }}</span>
            <p class="award__meta mono" data-reveal>{{ $a['event'] }} <span>·</span> {{ $a['organizer'] }} <span>·</span> {{ $a['year'] }}</p>
            <h3 class="award__title" data-reveal>{{ $a['title'] }}</h3>
            <p class="award__desc" data-reveal>{{ $a['description'] }}</p>
            @if(!empty($a['tags']))
              <div class="award__tags" data-reveal>@foreach($a['tags'] as $t)<span>{{ $t }}</span>@endforeach</div>
            @endif
          </div>

          <div class="award__photos">
            @foreach($a['photos'] as $ph)
              <figure class="award__photo" data-lightbox="{{ asset($ph['src']) }}" data-caption="{{ $ph['caption'] }}" data-cursor="Agrandir" tabindex="0" role="button" aria-label="Agrandir la photo : {{ $ph['caption'] }}">
                <img src="{{ asset($ph['src']) }}" alt="{{ $a['event'] }} — {{ $ph['caption'] }}" loading="lazy">
                <figcaption class="mono">{{ $ph['caption'] }}</figcaption>
              </figure>
            @endforeach
          </div>
        </article>
      @endforeach
    </section>
    @endif

    {{-- ============ SERVICES ============ --}}
    <section class="section services" id="services" data-scene="3">
      <div class="section__head">
        <span class="section__index mono">(04)</span>
        <h2 class="section__label mono">Ce que je fais</h2>
      </div>

      <h2 class="display" data-reveal>Du pixel<br><em>au serveur.</em></h2>

      <ul class="service-list">
        @foreach(config('portfolio.services') as $i => $s)
          <li class="service" data-reveal data-hover>
            <span class="service__num mono">{{ $pad($i + 1) }}</span>
            <h3 class="service__title">{{ $s['title'] }}</h3>
            <p class="service__text">{{ $s['text'] }}</p>
            <div class="service__tags">@foreach($s['tags'] as $t)<span>{{ $t }}</span>@endforeach</div>
            <i class="bi bi-arrow-up-right service__arrow"></i>
          </li>
        @endforeach
      </ul>
    </section>

    {{-- ============ JOURNEY ============ --}}
    <section class="section journey" id="journey" data-scene="3">
      <div class="section__head">
        <span class="section__index mono">(05)</span>
        <h2 class="section__label mono">Parcours</h2>
      </div>

      <div class="journey__grid">
        <div class="journey__col">
          <h3 class="journey__title"><i class="bi bi-briefcase"></i> Expérience</h3>
          <div class="timeline-wrap">
          <span class="timeline__line"><span class="timeline__progress"></span></span>
          <ol class="timeline">
            @foreach(config('portfolio.experiences') as $e)
              <li class="timeline__item {{ !empty($e['current']) ? 'is-current' : '' }}" data-reveal>
                <span class="timeline__dot"></span>
                <span class="timeline__period mono">{{ $e['period'] }} @if(!empty($e['current']))<b>En cours</b>@endif</span>
                <h4>{{ $e['title'] }}</h4>
                <p class="timeline__org">{{ $e['company'] }}</p>
                <ul>@foreach($e['points'] as $pt)<li>{{ $pt }}</li>@endforeach</ul>
              </li>
            @endforeach
          </ol>
          </div>
        </div>
        <div class="journey__col">
          <h3 class="journey__title"><i class="bi bi-mortarboard"></i> Formation</h3>
          <div class="timeline-wrap">
          <span class="timeline__line"><span class="timeline__progress"></span></span>
          <ol class="timeline">
            @foreach(config('portfolio.education') as $e)
              <li class="timeline__item" data-reveal>
                <span class="timeline__dot"></span>
                <span class="timeline__period mono">{{ $e['period'] }}</span>
                <h4>{{ $e['title'] }}</h4>
                <p class="timeline__org">{{ $e['school'] }}</p>
                @if($e['note'])<p class="timeline__note"><i class="bi bi-award"></i> {{ $e['note'] }}</p>@endif
              </li>
            @endforeach
          </ol>
          </div>
        </div>
      </div>
    </section>

    {{-- ============ CONTACT ============ --}}
    <section class="section contact" id="contact" data-scene="4">
      <div class="section__head">
        <span class="section__index mono">(06)</span>
        <h2 class="section__label mono">Contact</h2>
      </div>

      <h2 class="contact__big">
        <span class="line"><span class="split" data-split>Travaillons</span></span>
        <span class="line"><span class="split" data-split>ensemble</span><a href="mailto:{{ $p['email'] }}" class="contact__circle" data-magnetic data-cursor="Écrire"><i class="bi bi-arrow-up-right"></i></a></span>
      </h2>

      <div class="contact__grid">
        <div class="contact__info">
          <a class="contact__link" href="mailto:{{ $p['email'] }}" data-hover><span class="mono">Email</span>{{ $p['email'] }}</a>
          <a class="contact__link" href="tel:{{ $p['phone_raw'] }}" data-hover><span class="mono">Téléphone</span>{{ $p['phone'] }}</a>
          <div class="contact__link"><span class="mono">Localisation</span>{{ $p['location'] }}</div>
          <div class="contact__socials">
            @foreach($socials as $s)
              <a href="{{ $s['url'] }}" target="_blank" rel="noopener" aria-label="{{ $s['name'] }}" data-magnetic><i class="bi {{ $s['icon'] }}"></i></a>
            @endforeach
          </div>
        </div>

        <form class="form" action="{{ route('contact.send') }}" method="POST" id="contactForm">
          @csrf
          @if(session('success'))
            <div class="form__alert form__alert--ok"><i class="bi bi-check2-circle"></i> {{ session('success') }}</div>
          @endif
          @if($errors->any())
            <div class="form__alert form__alert--err"><i class="bi bi-exclamation-circle"></i> {{ $errors->first() }}</div>
          @endif
          <div class="form__row">
            <label class="field">
              <input type="text" name="name" value="{{ old('name') }}" placeholder=" " required>
              <span>Votre nom</span>
            </label>
            <label class="field">
              <input type="email" name="email" value="{{ old('email') }}" placeholder=" " required>
              <span>Votre email</span>
            </label>
          </div>
          <label class="field">
            <input type="text" name="subject" value="{{ old('subject') }}" placeholder=" " required>
            <span>Sujet</span>
          </label>
          <label class="field">
            <textarea name="message" rows="5" placeholder=" " required>{{ old('message') }}</textarea>
            <span>Parlez-moi de votre projet</span>
          </label>
          <button type="submit" class="btn btn--primary btn--full" data-magnetic><span>Envoyer le message</span><i class="bi bi-send"></i></button>
        </form>
      </div>
    </section>
  </main>

  {{-- ============ FOOTER ============ --}}
  <footer class="footer">
    <div class="footer__name" aria-hidden="true">{{ $p['first_name'] }}</div>
    <div class="footer__bar">
      <span class="mono">© {{ date('Y') }} {{ $p['first_name'] }} {{ $p['last_name'] }}</span>
      <span class="mono">Conçu & codé avec Laravel · Three.js · GSAP</span>
      <a href="#top" class="mono" data-hover>Retour en haut ↑</a>
    </div>
  </footer>

  {{-- ============ LIGHTBOX (photos des distinctions) ============ --}}
  <div class="lightbox" id="lightbox" aria-hidden="true" role="dialog" aria-modal="true" aria-label="Photo agrandie">
    <button class="lightbox__close" data-lb-close aria-label="Fermer"><i class="bi bi-x-lg"></i></button>
    <figure class="lightbox__figure">
      <img id="lightboxImg" alt="">
      <figcaption class="mono" id="lightboxCaption"></figcaption>
    </figure>
  </div>

  {{-- ============ PROJECT MODAL ============ --}}
  <div class="modal" id="modal" aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
    <div class="modal__backdrop" data-close></div>
    <div class="modal__panel" data-lenis-prevent>
      <button class="modal__close" data-close aria-label="Fermer" data-magnetic><i class="bi bi-x-lg"></i></button>
      <div class="modal__media" id="modalMedia"></div>
      <div class="modal__body">
        <div class="modal__meta mono" id="modalMeta"></div>
        <h3 class="modal__title" id="modalTitle"></h3>
        <p class="modal__desc" id="modalDesc"></p>
        <div class="modal__cols">
          <div><h4 class="mono">Rôle</h4><p id="modalRole"></p></div>
          <div><h4 class="mono">Client</h4><p id="modalClient"></p></div>
          <div><h4 class="mono">Stack</h4><div class="chips" id="modalStack"></div></div>
        </div>
        <ul class="modal__highlights" id="modalHighlights"></ul>
        <div class="modal__gallery" id="modalGallery"></div>
        <div class="modal__links" id="modalLinks"></div>
        <div class="modal__nav">
          <button class="mono" id="modalPrev" data-hover>← Précédent</button>
          <button class="mono" id="modalNext" data-hover>Suivant →</button>
        </div>
      </div>
    </div>
  </div>

  <script>window.PROJECTS = @json($projects);</script>
  <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/lenis@1.1.18/dist/lenis.min.js"></script>
  <script type="module" src="{{ asset('assets/js/portfolio.js') }}?v=11"></script>
</body>
</html>
