<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Wassila</title>
  <meta name="description" content="">
  <meta name="keywords" content="">

  <!-- Favicons -->
  <link href="{{ url('assets/img/favicon.png')}}" rel="icon">
  <link href="{{ url('assets/img/apple-touch-icon.png')}}" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Mulish:ital,wght@0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="{{ url('assets/vendor/bootstrap/css/bootstrap.min.css')}}" rel="stylesheet">
  <link href="{{ url('assets/vendor/bootstrap-icons/bootstrap-icons.css')}}" rel="stylesheet">
  <link href="{{ url('assets/vendor/aos/aos.css')}}" rel="stylesheet">
  <link href="{{ url('assets/vendor/glightbox/css/glightbox.min.css')}}" rel="stylesheet">
  <link href="{{ url('assets/vendor/swiper/swiper-bundle.min.css')}}" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="{{ url('assets/css/main.css')}}" rel="stylesheet">

  
</head>

<body class="index-page">

  <header id="header" class="header d-flex align-items-center fixed-top">
    <div class="container-fluid container-xl position-relative d-flex align-items-center">

      <a href="index.html" class="logo d-flex align-items-center me-auto">
        <!-- Uncomment the line below if you also wish to use an image logo -->
        <!-- <img src="assets/img/logo.webp" alt=""> -->
        <h1 class="sitename">Wassilatou</h1>
      </a>

      <nav id="navmenu" class="navmenu">
        <ul>
          <li><a href="#hero" class="active">Accueil</a></li>
          <li><a href="#about">À propos</a></li>
          <li><a href="#resume">Résumé</a></li>
          <li><a href="#services">Services</a></li>
          <li><a href="#contact">Contact</a></li>
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>

      <a class="btn-getstarted" href="#contact">Commencer</a>

    </div>
  </header>

  <main class="main">

    <!-- Hero Section -->
    <section id="hero" class="hero section dark-background">

      <img src="{{ url('assets/img/profile/wa.png')}}" alt="" data-aos="fade-in">

      <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row justify-content-center">
          <div class="col-lg-8 text-center">
            <h2>Salut, Je suis Wassilatou TONGUI</h2>
            <p>Je suis une <span class="typed" data-typed-items="Developpeuse, Designeuse, Freelanceuse"></span><span class="typed-cursor" aria-hidden="true"></span></p>
            <div class="social-links">
              <a href="{{ url('https://wa.me/22943527237') }}"><i class="bi bi-whatsapp"></i></a>
              <a href="{{ url('https://web.facebook.com/wassilatou.tongui') }}"><i class="bi bi-facebook"></i></a>
              <a href="{{ url('http://www.linkedin.com/in/wassilatou-tongui-999a92294') }}"><i class="bi bi-linkedin"></i></a>
            </div>
          </div>
        </div>
      </div>

    </section><!-- /Hero Section -->

    <!-- About Section -->
    <section id="about" class="about section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <span class="subtitle">À propos de moi</span>
        <h2>À propos de moi</h2>
       
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row gy-5">
          <div class="col-lg-4" data-aos="zoom-in" data-aos-delay="150">
            <div class="profile-card">
              <div class="profile-header">
                <div class="profile-avatar">
                  <img src="assets/img/profile/wassi.jpg" class="img-fluid" alt="">
                  <div class="status-indicator"></div>
                </div>
                <h3>Wassilatou TONGUI</h3>
                <span class="role">Full Stack Developpeuse</span>
              </div>

              

              <div class="profile-actions">
                <a href="{{ url ('assets/img/CV_Wassilatou.pdf') }}" class="btn-primary"><i class="bi bi-download"></i> Télécharger CV</a>
                <a href="{{ url('https://wa.me/22943527237') }}" class="btn-secondary"></i> Contact</a>
              </div>

              <div class="social-connect">
                <a href="{{ url('http://www.linkedin.com/in/wassilatou-tongui-999a92294') }}"><i class="bi bi-linkedin"></i></a>
                <a href="{{ url('https://github.com/10wassi') }}"><i class="bi bi-github"></i></a>
                <a href="{{ url('https://wa.me/22943527237') }}"><i class="bi bi-whatsapp"></i></a>
              </div>
            </div>
          </div>

          <div class="col-lg-8" data-aos="fade-left" data-aos-delay="200">
            <div class="content-wrapper">
              <div class="bio-section">
                <div class="section-tag">À propos de moi</div>
                <h2>Transformer les idées en réalité numérique</h2>
                <p>Passionnée par le développement web et les systèmes informatiques, je transforme les idées en solutions numériques concrètes. Je conçois et développe des sites et applications performants, sécurisés et adaptés aux besoins des entreprises et des particuliers.</p>
                <p> Toujours curieuse et motivée, je cherche à apprendre de nouvelles technologies et à relever des défis numériques.</p>
              </div>

              <div class="details-grid">
                <div class="detail-item" data-aos="fade-up" data-aos-delay="250">
                  <i class="bi bi-briefcase"></i>
                  <div class="detail-content">
                    <span>Experience</span>
                    <strong>4+ Ans</strong>
                  </div>
                </div>

                <div class="detail-item" data-aos="fade-up" data-aos-delay="300">
                  <i class="bi bi-mortarboard"></i>
                  <div class="detail-content">
                    <span>Diplôme</span>
                    <strong>Licence Professionnelle</strong>
                  </div>
                </div>

                <div class="detail-item" data-aos="fade-up" data-aos-delay="350">
                  <i class="bi bi-geo-alt"></i>
                  <div class="detail-content">
                    <span>Basé à</span>
                    <strong>Parakou, Bénin</strong>
                  </div>
                </div>

                <div class="detail-item" data-aos="fade-up" data-aos-delay="100">
                  <i class="bi bi-envelope"></i>
                  <div class="detail-content">
                    <span>Email</span>
                    <strong>wassilatongui10@gmail.com</strong>
                  </div>
                </div>

                <div class="detail-item" data-aos="fade-up" data-aos-delay="150">
                  <i class="bi bi-phone"></i>
                  <div class="detail-content">
                    <span>Tel</span>
                    <strong>+229 43527237</strong>
                  </div>
                </div>

                <div class="detail-item" data-aos="fade-up" data-aos-delay="200">
                  <i class="bi bi-calendar-check"></i>
                  <div class="detail-content">
                    <span>Disponibilité</span>
                    <strong>Disponible pour travailler</strong>
                  </div>
                </div>
              </div>

              <div class="skills-showcase" data-aos="fade-up" data-aos-delay="250">
                <div class="section-tag">Compétences clés</div>
                <h3>Maîtrises techniques</h3>

                <div class="skills-list skills-animation">
                  <div class="skill-item">
                    <div class="skill-info">
                      <span class="skill-name">HTML , CSS &amp;  Bootstrap</span>
                      <span class="skill-percent">95%</span>
                    </div>
                    <div class="progress">
                      <div class="progress-bar" role="progressbar" aria-valuenow="95" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                  </div>

                  <div class="skill-item">
                    <div class="skill-info">
                      <span class="skill-name">Laravel  &amp; PHP</span>
                      <span class="skill-percent">90%</span>
                    </div>
                    <div class="progress">
                      <div class="progress-bar" role="progressbar" aria-valuenow="90" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                  </div>

                  <div class="skill-item">
                    <div class="skill-info">
                      <span class="skill-name">WordPress</span>
                      <span class="skill-percent">88%</span>
                    </div>
                    <div class="progress">
                      <div class="progress-bar" role="progressbar" aria-valuenow="88" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                  </div>

                  <div class="skill-item">
                    <div class="skill-info">
                      <span class="skill-name">MySQL</span>
                      <span class="skill-percent">85%</span>
                    </div>
                    <div class="progress">
                      <div class="progress-bar" role="progressbar" aria-valuenow="85" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                  </div>

                  <div class="skill-item">
                    <div class="skill-info">
                      <span class="skill-name">Conception UI/UX (Figma)</span>
                      <span class="skill-percent">80%</span>
                    </div>
                    <div class="progress">
                      <div class="progress-bar" role="progressbar" aria-valuenow="80" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>

    </section><!-- /About Section -->

    <!-- Resume Section -->
    <section id="resume" class="resume section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <span class="subtitle">Résumé</span>
        <h2>Résumé</h2>
        <p>Développeuse web et mobile, spécialisée en systèmes informatiques, je crée des solutions numériques performantes et adaptées aux besoins des utilisateurs.</p>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row gy-5">
          <div class="col-lg-6">
            <div class="experience-section">
              <div class="section-header" data-aos="fade-right" data-aos-delay="200">
                <div class="header-content">
                  <span class="section-badge">Experience</span>
                  <h2>Parcours professionnel</h2>
                  <p>Passionnée par le développement web et les systèmes informatiques, je conçois des solutions numériques fiables et j’améliore continuellement mes compétences à travers la formation et les projets pratiques.</p>
                </div>
              </div>

              <div class="experience-cards">
                <div class="exp-card featured" data-aos="zoom-in" data-aos-delay="300">
                  <div class="card-header">
                    <div class="company-logo">
                      <i class="bi bi-buildings"></i>
                    </div>
                    <div class="period-badge">Current</div>
                  </div>
                  <div class="card-body">
                    <h3>Développeuse Frontend</h3>
                    <p class="company-name">UDI-INNOVATE</p>
                    <span class="duration">2024 - Present</span>
                    <p class="description">Participation à la conception de la plate-forme Orienty.bj</p>
                    <p class="description">Lauréate – Hackathon Celtis (Travail en équipe)</p>
                    <div class="skills-tags">
                      <span class="skill-tag">Leadership</span>
                      <span class="skill-tag">Strategy</span>
                      <span class="skill-tag">Innovation</span>
                    </div>
                  </div>
                </div>

                <div class="exp-card" data-aos="zoom-in" data-aos-delay="350">
                  <div class="card-header">
                    <div class="company-logo">
                      <i class="bi bi-laptop"></i>
                    </div>
                  </div>
                  <div class="card-body">
                    <h3>Stage professionnel en Développement Web</h3>
                    <p class="company-name">Waxangari Labs</p>
                    <span class="duration">Mars 2024 – Août 2024</span>
                    <p class="description">Conception du site WSA.waxangarilabs.com (WordPress)</p>
                    <p class="description">Collaboration sur plusieurs projets web</p>
                  </div>
                </div>

                <div class="exp-card" data-aos="zoom-in" data-aos-delay="400">
                  <div class="card-header">
                    <div class="company-logo">
                      <i class="bi bi-palette"></i>
                    </div>
                  </div>
                  <div class="card-body">
                    <h3>Chargée de communication</h3>
                    <p class="company-name">Fondation des Jeunes Amazones pour le Développement (FJAD)</p>
                    <span class="duration">Depuis Octobre 2024</span>
                    <p class="description">Création de contenu.</p>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="col-lg-6">
            <div class="education-section">
              <div class="section-header" data-aos="fade-left" data-aos-delay="200">
                <div class="header-content">
                  <span class="section-badge">Education</span>
                  <h2>Parcours académique</h2>
                  <p>Mon parcours académique est axé sur les systèmes informatiques et le développement web, avec une solide formation en programmation, bases de données et conception de solutions numériques.</p>
                </div>
              </div>

              <div class="education-timeline" data-aos="fade-left" data-aos-delay="300">
                <div class="timeline-track">
                  <div class="timeline-item">
                    <div class="timeline-marker">
                      <i class="bi bi-mortarboard-fill"></i>
                    </div>
                    <div class="timeline-content">
                      <div class="education-meta">
                        <span class="year-range">2022-2025</span>
                        <span class="degree-level">Licence professionnelle </span>
                      </div>
                      <h4>Systèmes Informatiques et Logiciels</h4>
                      <p class="institution">HECM  Parakou</p>
                      <p class="description">Formation axée sur le développement web et logiciel, la conception de systèmes informatiques, la gestion des bases de données et les bonnes pratiques de programmation.</p>
                      <div class="achievement">
                        <i class="bi bi-award"></i>
                        <span>Mention : Très bien</span>
                      </div>
                    </div>
                  </div>

                  <div class="timeline-item">
                    <div class="timeline-marker">
                      <i class="bi bi-book"></i>
                    </div>
                    <div class="timeline-content">
                      <div class="education-meta">
                        <span class="year-range">2020-2022</span>
                        <span class="degree-level">Diplôme Technique</span>
                      </div>
                      <h4>Développement Web et Mobile</h4>
                      <p class="institution">Lycée Technique et Professionnel de Tchaourou</p>
                      <p class="description">Formation en développement web et mobile et apprentissage des bases de la programmation.</p>
                    <div class="achievement">
                        <i class="bi bi-award"></i>
                        <span>Mention : Assez bien</span>
                      </div>
                    </div>
                  </div>

                  <div class="timeline-item">
                    <div class="timeline-marker">
                      <i class="bi bi-patch-check-fill"></i>
                    </div>
                    <div class="timeline-content">
                      <div class="education-meta">
                        <span class="year-range">2023 - 2024</span>
                        <span class="degree-level">Certifications</span>
                      </div>
                      <h4>Certifications professionnelles</h4>
                      <div class="certifications-list">
                        <div class="cert-item">
                          <span class="cert-name">SQL Certification</span>
                          <span class="cert-year">2023</span>
                        </div>
                        <div class="cert-item">
                          <span class="cert-name">Certificat de formation – Mini-développeur d’application (CELTIIS)</span>
                          <span class="cert-year">2024</span>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>

    </section><!-- /Resume Section -->

    <!-- Services Section -->
    <section id="services" class="services section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <span class="subtitle">Services</span>
        <h2>Services</h2>
        <p>Je propose des solutions informatiques et logicielles adaptées aux besoins des entreprises et des particuliers, allant du développement d’applications web à la maintenance et à la sécurisation des systèmes.</p>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row gy-3">
          <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="100">
            <div class="service-item">
              <div class="icon-wrapper">
                <i class="bi bi-palette"></i>
              </div>
              <h4>Développement Web</h4>
              <p>Je conçois des sites et applications web performants, adaptés aux besoins des entreprises et des particuliers.</p>
             
            </div>
          </div>

          <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="200">
            <div class="service-item featured">
              <div class="featured-tag">Pro</div>
              <div class="icon-wrapper">
                <i class="bi bi-layout-text-window-reverse"></i>
              </div>
              <h4>Conception UI / UX</h4>
              <p>Je crée des interfaces simples, intuitives et agréables pour offrir une bonne expérience utilisateur.</p>
            </div>
          </div>

          <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="300">
            <div class="service-item">
              <div class="icon-wrapper">
                <i class="bi bi-code-slash"></i>
              </div>
              <h4>Intégration de bases de données</h4>
              <p>Je mets en place des bases de données fiables pour stocker et gérer efficacement les informations.</p>
              
            </div>
          </div>

          <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="400">
            <div class="service-item">
              <div class="icon-wrapper">
                <i class="bi bi-phone"></i>
              </div>
              <h4>Maintenance & Support</h4>
              <p>J’assure la maintenance, les mises à jour et le bon fonctionnement des applications web.</p>
              
            </div>
          </div>

          <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="100">
            <div class="service-item">
              <div class="icon-wrapper">
                <i class="bi bi-megaphone"></i>
              </div>
              <h4>Sécurité des applications</h4>
              <p>Je sécurise les sites et applications contre les failles et protège les données des utilisateurs.</p>
              
            </div>
          </div>

          <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="200">
            <div class="service-item">
              <div class="icon-wrapper">
                <i class="bi bi-search"></i>
              </div>
              <h4>Déploiement & Hébergement</h4>
              <p>Je mets en ligne les applications web et accompagne dans le choix d’un hébergement adapté.</p>
             
            </div>
          </div>

         

          
        </div>

        

      </div>

    </section><!-- /Services Section -->

    <!-- Portfolio Section -->
    <!-- /Portfolio Section -->

    <!-- Contact Section -->
    <section id="contact" class="contact section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <span class="subtitle">Contact</span>
        <h2>Contact</h2>
        <p>N’hésitez pas à me contacter, je vous répondrai rapidement et vous accompagnerai dans la réalisation de vos solutions web et digitales.</p>
      </div><!-- End Section Title -->

      <div class="container">

        <div class="row gy-4">

          <div class="col-lg-4">
            <div class="info-item">
              <div class="icon-wrapper">
                <i class="bi bi-geo-alt"></i>
              </div>
              <div>
                <h3>Adresse</h3>
                <p>BENIN, Parakou</p>
              </div>
            </div>

            <div class="info-item">
              <div class="icon-wrapper">
                <i class="bi bi-telephone"></i>
              </div>
              <div>
                <h3>Appelez moi</h3>
                <p>+229 0143527237</p>
              </div>
            </div>

            <div class="info-item">
              <div class="icon-wrapper">
                <i class="bi bi-envelope"></i>
              </div>
              <div>
                <h3>Email </h3>
                <p>wassilatongui10@gmail.com</p>
              </div>
            </div>

          </div>

          <div class="col-lg-8" style="background-color: rgba(0, 0, 0, 0.29); padding: 30px; border-radius: 10px;">
    <form action="{{ route('contact.send') }}" method="POST">
        @csrf
        <div class="row gy-4">

            <div class="col-md-6">
                <input type="text" name="name" class="form-control" placeholder="Votre nom" required>
            </div>

            <div class="col-md-6">
                <input type="email" name="email" class="form-control" placeholder="Votre email" required>
            </div>

            <div class="col-md-12">
                <input type="text" name="subject" class="form-control" placeholder="Sujet" required>
            </div>

            <div class="col-md-12">
                <textarea name="message" class="form-control" rows="6" placeholder="Message" required></textarea>
            </div>

            <div class="col-md-12 text-center">
                @if(session('success'))
                    <div class="sent-message">{{ session('success') }}</div>
                @endif

                <button type="submit" class="btn btn-primary">Envoyer le message</button>
            </div>

        </div>
    </form>
</div>


        </div>

      </div>

    </section><!-- /Contact Section -->

  </main>

  <footer id="footer" class="footer">

    <div class="container footer-top">
      <div class="row gy-4">
        <div class="col-lg-5 col-md-12 footer-about">
          <a href="index.html" class="logo d-flex align-items-center">
            <span class="sitename">Wassilatou</span>
          </a>
          <p>Je transforme les idées en applications et sites web fonctionnels et performants, en alliant créativité et maîtrise technique.</p>
          <div class="social-links d-flex mt-4">
            <a href="{{ url('https://wa.me/22943527237') }}"><i class="bi bi-whatsapp"></i></a>
            <a href="{{ url('https://web.facebook.com/wassilatou.tongui') }}"><i class="bi bi-facebook"></i></a>
            <a href="{{ url('http://www.linkedin.com/in/wassilatou-tongui-999a92294') }}"><i class="bi bi-linkedin"></i></a>
          </div>
        </div>

        <div class="col-lg-2 col-6 footer-links">
          <h4>Liens utiles</h4>
          <ul>
            <li><a href="#">Accueil</a></li>
            <li><a href="#">À propos de moi</a></li>
            <li><a href="#">Services</a></li>
            <li><a href="#">Contacts</a></li>
            
          </ul>
        </div>

        <div class="col-lg-2 col-6 footer-links">
          <h4>Mes Services</h4>
          <ul>
            <li><a href="#">Développement Web</a></li>
            <li><a href="#">Conception UI / UX</a></li>
            <li><a href="#">Intégration de bases de données</a></li>
            <li><a href="#">Maintenance & Support</a></li>
            <li><a href="#">Déploiement & Hébergement</a></li>
          </ul>
        </div>

        <div class="col-lg-3 col-md-12 footer-contact text-center text-md-start">
          <h4>Contactez moi</h4>
          <p>BENIN, Parakou</p>
          <p>0143527237</p>
          <p class="mt-4"><strong>Tel:</strong> <span>+229 43527237</span></p>
          <p><strong>Email:</strong> <span>wassilatongui10@gmail.com</span></p>
        </div>

      </div>
    </div>

    <div class="container copyright text-center mt-4">
      <p>© <span>Copyright</span> <strong class="px-1 sitename">portofolio</strong> <span>Tous droits réservés</span></p>
      <div class="credits">
        <!-- All the links in the footer should remain intact. -->
        <!-- You can delete the links only if you've purchased the pro version. -->
        <!-- Licensing information: https://bootstrapmade.com/license/ -->
        <!-- Purchase the pro version with working PHP/AJAX contact form: [buy-url] -->
        Conçu par <a href="https://bootstrapmade.com/">Wassila</a>
      </div>
    </div>

  </footer>

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Preloader -->
  <div id="preloader"></div>

  <!-- Vendor JS Files -->
  <script src="{{ url('assets/vendor/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
  <script src="{{ url('assets/vendor/php-email-form/validate.js')}}"></script>
  <script src="{{ url('assets/vendor/aos/aos.js')}}"></script>
  <script src="{{ url('assets/vendor/typed.js/typed.umd.js')}}"></script>
  <script src="{{ url('assets/vendor/waypoints/noframework.waypoints.js')}}"></script>
  <script src="{{ url('assets/vendor/glightbox/js/glightbox.min.js')}}"></script>
  <script src="{{ url('assets/vendor/imagesloaded/imagesloaded.pkgd.min.js')}}"></script>
  <script src="{{ url('assets/vendor/isotope-layout/isotope.pkgd.min.js')}}"></script>
  <script src="{{ url('assets/vendor/swiper/swiper-bundle.min.js')}}"></script>

  <!-- Main JS File -->
  <script src="{{ url('assets/js/main.js ')}}"></script>

</body>

</html>