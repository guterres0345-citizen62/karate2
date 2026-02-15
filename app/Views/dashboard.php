<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Index - OnePage Bootstrap Template</title>
  <meta name="description" content="">
  <meta name="keywords" content="">

  <!-- Favicons -->
  <link href="<?=base_url()?>public/forms/assets/img/favicon.png" rel="icon">
  <link href="<?=base_url()?>public/forms/assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="<?=base_url()?>public/forms/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?=base_url()?>public/forms/assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="<?=base_url()?>public/forms/assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="<?=base_url()?>public/forms/assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="<?=base_url()?>public/forms/assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="<?=base_url()?>public/forms/assets/css/main.css" rel="stylesheet">

  <!-- =======================================================
  * Template Name: OnePage
  * Template URL: https://bootstrapmade.com/onepage-multipurpose-bootstrap-template/
  * Updated: Aug 07 2024 with Bootstrap v5.3.3
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<body class="index-page">

  <header id="header" class="header d-flex align-items-center sticky-top">
    <div class="container-fluid container-xl position-relative d-flex align-items-center">

      <a href="index.html" class="logo d-flex align-items-center me-auto">
        <!-- Uncomment the line below if you also wish to use an image logo -->
        <!-- <img src="assets/img/logo.png" alt=""> -->
      </a>

      <nav id="navmenu" class="navmenu">
        <ul>
          <li><a href="#hero" class="active">Home<br></a></li>
          <li><a href="#about">About</a></li>
          <li><a href="#gallery">Portfolio</a></li>
          <li><a href="#services">Dadus Treinador</a></li>
          <li><a href="#team">Atleta SeaGames</a></li>
          <li><a href="#register">Registu</a></li>
           <li>
                  <a href="<?= base_url('auth/login') ?>">
                    <i class="icon icon-book-open-2"></i>Admin
                  </a>
                </li>
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>

    </div>
  </header>

  <main class="main">

    <!-- Hero Section -->
   <section id="hero" class="hero section">

  <img src="<?=base_url()?>public/forms/assets/img/1.jpg" alt="Karate Timor-Leste" data-aos="fade-in" class="">

  <div class="container">
    <div class="row justify-content-center" data-aos="zoom-out">
      <div class="col-xl-7 col-lg-9 text-center">
        <h1>Karate Kushyn-ryu Timor-Leste</h1>
        <p>Promove disciplina, saude, no kultura liu husi karate</p>
      </div>
    </div>

    <div class="row gy-4 mt-5">
      <div class="col-md-6 col-lg-3" data-aos="zoom-out" data-aos-delay="100">
        <div class="icon-box">
          <div class="icon"><i class="bi bi-people"></i></div>
          <h4 class="title"><a href="">Treinu Atleta</a></h4>
          <p class="description">Programa treinu regular ba atleta sira iha dojo Timor-Leste.</p>
        </div>
      </div><!--End Icon Box -->

      <div class="col-md-6 col-lg-3" data-aos="zoom-out" data-aos-delay="200">
        <div class="icon-box">
          <div class="icon"><i class="bi bi-trophy"></i></div>
          <h4 class="title"><a href="">Kompetisaun</a></h4>
          <p class="description">Partisipasaun iha kompetisaun nasional no internacional.</p>
        </div>
      </div><!--End Icon Box -->

      <div class="col-md-6 col-lg-3" data-aos="zoom-out" data-aos-delay="300">
        <div class="icon-box">
          <div class="icon"><i class="bi bi-book"></i></div>
          <h4 class="title"><a href="">Edukasau</a></h4>
          <p class="description">Formasaun akademika no filosofi karate ba estudante sira.</p>
        </div>
      </div><!--End Icon Box -->

      <div class="col-md-6 col-lg-3" data-aos="zoom-out" data-aos-delay="400">
        <div class="icon-box">
          <div class="icon"><i class="bi bi-heart-pulse"></i></div>
          <h4 class="title"><a href="">Saude & Disciplina</a></h4>
          <p class="description">Karate hanesan meiu ba saude fisiku, mental no disciplina moris.</p>
        </div>
      </div><!--End Icon Box -->

    </div>
  </div>

</section>
<!-- /Hero Section -->

    <!-- About Section -->
    <section id="about" class="about section">

  <!-- Section Title -->
  <div class="container section-title" data-aos="fade-up">
    <h2>About Us</h2>
    <p>Karate Kushyn-ryu Timor-Leste promove disciplina, saude, no kultura liu husi arte marcial tradisionál.</p>
  </div><!-- End Section Title -->

  <div class="container">
    <div class="row gy-4">

      <div class="col-lg-6 content" data-aos="fade-up" data-aos-delay="100">
        <p>
          Organizasaun Karate Kushyn-ryu Timor-Leste fundadu ho objetivu atu forma juventude Timor-Leste nian ba moris ne'ebe diak, 
          hanesan parte integrál husi kultura no identidade nasional.
        </p>
        <ul>
          <li><i class="bi bi-check2-circle"></i> <span>Treinu regular ba atleta sira iha dojo Timor-Leste.</span></li>
          <li><i class="bi bi-check2-circle"></i> <span>Partisipasaun iha kompetisaun nasional no internacional.</span></li>
          <li><i class="bi bi-check2-circle"></i> <span>Promove filosofia karate: disciplina, respeitu, no perseveransa.</span></li>
        </ul>
      </div>

      <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
        <p>
          Karate iha Timor-Leste la'ós deit desporto, maibé karate mos hanesa meiu ba edukasaun husi karakter, saude fisiku no mental. 
          Husi programa treinu no kompetisaun, organizasaun ne'e ajuda juventude atu hetan oportunidade atu aprende, 
          lidera, no kontribui ba komunidade.
        </p>
        <a href="#team" class="read-more"><span>Learn More</span><i class="bi bi-arrow-right"></i></a>
      </div>

    </div>
  </div>

</section>
<!-- /About Section -->

    <!-- Stats Section -->
    <section id="stats" class="stats section light-background">

  <div class="container" data-aos="fade-up" data-aos-delay="100">

    <div class="row gy-4">

      <div class="col-lg-3 col-md-6">
        <div class="stats-item text-center w-100 h-100">
          <span data-purecounter-start="0" data-purecounter-end="150" data-purecounter-duration="1" class="purecounter"></span>
          <p>Atleta Registradu</p>
        </div>
      </div><!-- End Stats Item -->

      <div class="col-lg-3 col-md-6">
        <div class="stats-item text-center w-100 h-100">
          <span data-purecounter-start="0" data-purecounter-end="12" data-purecounter-duration="1" class="purecounter"></span>
          <p>Dojo Aktivu</p>
        </div>
      </div><!-- End Stats Item -->

      <div class="col-lg-3 col-md-6">
        <div class="stats-item text-center w-100 h-100">
          <span data-purecounter-start="0" data-purecounter-end="35" data-purecounter-duration="1" class="purecounter"></span>
          <p>Kompetisaun Nasional & Internacional</p>
        </div>
      </div><!-- End Stats Item -->

      <div class="col-lg-3 col-md-6">
        <div class="stats-item text-center w-100 h-100">
          <span data-purecounter-start="0" data-purecounter-end="20" data-purecounter-duration="1" class="purecounter"></span>
          <p>Treinador & Instrutor</p>
        </div>
      </div><!-- End Stats Item -->

    </div>

  </div>

</section>
<!-- /Stats Section -->

    <!-- About Alt Section -->
    <section id="about-alt" class="about-alt section">

  <div class="container">

    <div class="row gy-4">
      <div class="col-lg-6 position-relative align-self-start" data-aos="fade-up" data-aos-delay="100">
        <img src="<?=base_url()?>public/forms/assets/img/3.jpg" class="img-fluid" alt="Karate Timor-Leste">
        <a href="https://youtu.be/O_q4__qqFXE?si=nfLPg5n3xoyOWNI" class="glightbox pulsating-play-btn"></a>
      </div>
      <div class="col-lg-6 content" data-aos="fade-up" data-aos-delay="200">
        <h3>Karate Kushyn-ryu Timor-Leste</h3>
        <p class="fst-italic">
         Karate iha Timor-Leste la'ós deit desporto, maibé karate mos hanesa meiu ba edukasaun husi karakter, saude fisiku no mental. 
          Organizasaun ne'e promove disciplina, respeitu, no perseveransa ba juventude Timor-Leste.
        </p>
        <ul>
          <li><i class="bi bi-check2-all"></i> <span>Treinu regular ba atleta sira iha dojo sira Timor-Leste.</span></li>
          <li><i class="bi bi-check2-all"></i> <span>Partisipasaun iha kompetisaun nasional no internacional.</span></li>
          <li><i class="bi bi-check2-all"></i> <span>Promove filosofia karate hanesan parte integrál husi kultura Timor-Leste.</span></li>
        </ul>
        <p>
          Husi programa treinu no kompetisaun, Karate Kushyn-ryu Timor-Leste ajuda juventude atu aprende lideransa, 
          hetan oportunidade edukasaun, no kontribui ba komunidade. 
        </p>
      </div>
    </div>

  </div>

  <div class="container">

    <div class="row gy-4">
      <div class="col-lg-6 position-relative align-self-start" data-aos="fade-up" data-aos-delay="100">
        <img src="<?=base_url()?>public/forms/assets/img/2.jpg" class="img-fluid" alt="Karate Timor-Leste">
        <a href="https://youtu.be/C5_3hEupe5I?si=_XxNj7KvWQDgWV5S" class="glightbox pulsating-play-btn"></a>
      </div>
      <div class="col-lg-6 position-relative align-self-start" data-aos="fade-up" data-aos-delay="100">
        <img src="<?=base_url()?>public/forms/assets/img/1.jpg" class="img-fluid" alt="Karate Timor-Leste">
        <a href="https://youtu.be/jaxvi5cgMQM?si=ZYp3613unHDwQI47" class="glightbox pulsating-play-btn"></a>
      </div>
    </div>

  </div>

</section>
<!-- /About Alt Section -->

    <!-- Clients Section -->
    <section id="partners" class="clients section light-background">

  <div class="container" data-aos="fade-up">

    <div class="row gy-4">

      <div class="col-xl-2 col-md-3 col-6 client-logo">
        <img src="<?=base_url()?>public/forms/assets/img/clients/client-1.png" class="img-fluid" alt="Federasaun Karate Timor-Leste">
      </div><!-- End Partner Item -->

      <div class="col-xl-2 col-md-3 col-6 client-logo">
        <img src="<?=base_url()?>public/forms/assets/img/clients/client-2.png" class="img-fluid" alt="Dojo Dili">
      </div><!-- End Partner Item -->

      <div class="col-xl-2 col-md-3 col-6 client-logo">
        <img src="<?=base_url()?>public/forms/assets/img/clients/client-3.png" class="img-fluid" alt="Dojo Baucau">
      </div><!-- End Partner Item -->

      <div class="col-xl-2 col-md-3 col-6 client-logo">
        <img src="<?=base_url()?>public/forms/assets/img/clients/client-4.png" class="img-fluid" alt="Komité Olimpiku Timor-Leste">
      </div><!-- End Partner Item -->

      <div class="col-xl-2 col-md-3 col-6 client-logo">
        <img src="<?=base_url()?>public/forms/assets/img/clients/client-5.png" class="img-fluid" alt="Sponsor">
      </div><!-- End Partner Item -->

      <div class="col-xl-2 col-md-3 col-6 client-logo">
        <img src="<?=base_url()?>public/forms/assets/img/clients/client-6.png" class="img-fluid" alt="Sponsor">
      </div><!-- End Partner Item -->

    </div>

  </div>

</section>
<!-- /Clients Section -->

    <!-- Testimonials Section -->
    <section id="testimonials" class="testimonials section">

  <!-- Section Title -->
  <div class="container section-title" data-aos="fade-up">
    <h2>Testimonials</h2>
    <p>Vozes husi atleta, treinador no komunidade Karate Timor-Leste</p>
  </div><!-- End Section Title -->

  <div class="container" data-aos="fade-up" data-aos-delay="100">

    <div class="swiper init-swiper" data-speed="600" data-delay="5000">
      <script type="application/json" class="swiper-config">
        {
          "loop": true,
          "speed": 600,
          "autoplay": { "delay": 5000 },
          "slidesPerView": "auto",
          "pagination": { "el": ".swiper-pagination", "type": "bullets", "clickable": true },
          "breakpoints": { "320": { "slidesPerView": 1, "spaceBetween": 40 }, "1200": { "slidesPerView": 3, "spaceBetween": 20 } }
        }
      </script>
      <div class="swiper-wrapper">

        <div class="swiper-slide">
          <div class="testimonial-item">
            <p>
              <i class="bi bi-quote quote-icon-left"></i>
              <span>“Karate ajuda hau atu aprende disciplina no respeitu. Agora hau sente mais forte iha moris.”</span>
              <i class="bi bi-quote quote-icon-right"></i>
            </p>
            <img src="<?=base_url()?>public/forms/assets/img/testimonials/4.jpg" class="testimonial-img" alt="Atleta">
            <h3>Mario Soares Aleixu</h3>
            <h4>Atleta Juvenil</h4>
          </div>
        </div><!-- End testimonial item -->

        <div class="swiper-slide">
          <div class="testimonial-item">
            <p>
              <i class="bi bi-quote quote-icon-left"></i>
              <span>“Karate ajuda hau atu aprende disciplina no respeitu. Agora hau sente mais forte iha moris.”</span>
              <i class="bi bi-quote quote-icon-right"></i>
            </p>
            <img src="<?=base_url()?>public/forms/assets/img/testimonials/1770967644989.jpg" class="testimonial-img" alt="Atleta">
            <h3>Carla Sequera</h3>
            <h4>Represente Inan Aman</h4>
          </div>
        </div><!-- End testimonial item -->

        <div class="swiper-slide">
          <div class="testimonial-item">
            <p>
              <i class="bi bi-quote quote-icon-left"></i>
              <span>“Treinu karate la'ós deit desporto, maibé mos forma karakter. Hau orgullu haree estudante sira evolui.”</span>
              <i class="bi bi-quote quote-icon-right"></i>
            </p>
            <img src="<?=base_url()?>public/forms/assets/img/testimonials/2.jpg" class="testimonial-img" alt="Treinador">
            <h3>Cesar Borges Consalves</h3>
            <h4>Treinador Kushyn-ryu</h4>
          </div>
        </div><!-- End testimonial item -->

        <div class="swiper-slide">
          <div class="testimonial-item">
            <p>
              <i class="bi bi-quote quote-icon-left"></i>
              <span>“Karate fo oportunidade ba juventude atu partisipasaun iha kompetisaun nasional no internacional.”</span>
              <i class="bi bi-quote quote-icon-right"></i>
            </p>
            <img src="<?=base_url()?>public/forms/assets/img/testimonials/3.jpg" class="testimonial-img" alt="Komunidade">
            <h3>Jovalgio H.S Ximenes</h3>
            <h4>Representante Komunidade</h4>
          </div>
        </div><!-- End testimonial item -->

      </div>
      <div class="swiper-pagination"></div>
    </div>

  </div>

</section>
<!-- /Testimonials Section -->
  <section id="services" class="hero section">

  <img src="<?=base_url()?>public/forms/assets/img/1.jpg" alt="Karate Timor-Leste" data-aos="fade-in" class="">

  <div class="container">
    <div class="row gy-4">
      <div class="container section-title" data-aos="fade-up">
        <h2>Dadus Treinador</h2>
      </div>

      <?php 
        $delay = 100;
        $limit = 4; // tampilkan 6 data dulu
        foreach ($treinador as $index => $row): 
          if ($index < $limit): 
      ?>
        <div class="col-lg-3 col-md-6 d-flex align-items-stretch" data-aos="fade-up" data-aos-delay="<?= $delay ?>">
          <div class="team-member">
            <div class="member-info">
              <h5><?= $row['naran_treinador'] ?></h5>
              <h5><?= $row['sexu'] ?></h5>
               <h5><?= $row['munisipiu'] ?></h5>
                <?php if (!empty($row['role'])): ?>
                <span><?= $row['role'] ?></span>
              <?php endif; ?>
            </div>
          </div>
        </div>
      <?php 
          endif;
          $delay += 100;
        endforeach; 
      ?>
    </div>

    <!-- tombol untuk buka semua data -->
    <div class="text-center mt-3">
      <button class="btn btn-primary" type="button" data-bs-toggle="collapse" data-bs-target="#allCompetisaun">
        Read More
      </button>
    </div>

    <!-- data sisanya disembunyikan -->
    <div class="collapse mt-4" id="allCompetisaun">
      <div class="row gy-4">
        <?php 
          $delay = 100;
          foreach ($treinador as $index => $row): 
            if ($index >= $limit): 
        ?>
          <div class="col-lg-3 col-md-6 d-flex align-items-stretch" data-aos="fade-up" data-aos-delay="<?= $delay ?>">
            <div class="team-member">
              <div class="member-info">
               <h5><?= $row['naran_treinador'] ?></h5>
              <h5><?= $row['sexu'] ?></h5>
               <h5><?= $row['munisipiu'] ?></h5>
                <?php if (!empty($row['role'])): ?>
                  <span><?= $row['role'] ?></span>
                <?php endif; ?>
              </div>
            </div>
          </div>
        <?php 
            endif;
            $delay += 100;
          endforeach; 
        ?>
      </div>
    </div>

  </div>
</section>


<!-- Call To Action Section -->
<section id="call-to-action" class="call-to-action section accent-background">

  <div class="container">
    <div class="row justify-content-center" data-aos="zoom-in" data-aos-delay="100">
      <div class="col-xl-10">
        <div class="text-center">
          <h3>Hahu Ita-nia Viajen ho Karate Kushyn-ryu Timor-Leste</h3>
          <p>
            Karate Kushyn-ryu fó oportunidade atu aprende disciplina, saude no lideransa. 
            Hahu treinu iha dojo Timor-Leste ho suportu husi treinador, kolega no komunidade.
          </p>
          <a class="cta-btn" href="#footer">Kontaktu Ami Agora</a>
        </div>
      </div>
    </div>
  </div>

</section>

<!-- /Call To Action Section -->

    <!-- Portfolio Section -->
    <section id="gallery" class="portfolio section">

  <!-- Section Title -->
  <div class="container section-title" data-aos="fade-up">
    <h2>Portfolio</h2>
    <p>Momentu importante husi Karate Kushyn-ryu Timor-Leste</p>
  </div><!-- End Section Title -->

  <div class="container">

    <div class="isotope-layout" data-default-filter="*" data-layout="masonry" data-sort="original-order">

      <ul class="portfolio-filters isotope-filters" data-aos="fade-up" data-aos-delay="100">
        <li data-filter="*" class="filter-active">All</li>
        <li data-filter=".filter-training">Training</li>
        <li data-filter=".filter-competition">Competition</li>
        <li data-filter=".filter-community">Community</li>
      </ul><!-- End Portfolio Filters -->

      <div class="row gy-4 isotope-container" data-aos="fade-up" data-aos-delay="200">

        <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-training">
          <img src="<?=base_url()?>public/forms/assets/img/gallery/1.jpg" class="img-fluid" alt="Training">
          <div class="portfolio-info">
            <h4>Treinu Dojo</h4>
            <p>Atleta sira treinu regular iha Dili</p>
            <a href="<?=base_url()?>public/forms/assets/img/gallery/1.jpg" title="Treinu Dojo" data-gallery="portfolio-gallery-training" class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
          </div>
        </div><!-- End Gallery Item -->
        <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-competition">
          <img src="<?=base_url()?>public/forms/assets/img/gallery/3.jpg" class="img-fluid" alt="Competition">
          <div class="portfolio-info">
            <h4>Kompetisaun Nasional</h4>
            <p>Atleta sira partisipasaun iha torneiu nasional</p>
            <a href="<?=base_url()?>public/forms/assets/img/gallery/3.jpg" title="Kompetisaun Nasional" data-gallery="portfolio-gallery-competition" class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
          </div>
        </div><!-- End Gallery Item -->

        <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-community">
          <img src="<?=base_url()?>public/forms/assets/img/gallery/2.jpg" class="img-fluid" alt="Community">
          <div class="portfolio-info">
            <h4>Atividade Komunidade</h4>
            <p>Karate promove unidade no solidariedade</p>
            <a href="<?=base_url()?>public/forms/assets/img/gallery/2.jpg" title="Atividade Komunidade" data-gallery="portfolio-gallery-community" class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
          </div>
        </div><!-- End Gallery Item -->

      </div><!-- End Portfolio Container -->

    </div>

  </div>

</section>
<!-- /Portfolio Section -->

    <!-- Team Section -->
  <section id="team" class="team section light-background">

  <!-- Section Title -->
  <div class="container section-title" data-aos="fade-up">
    <h2>Atleta Asean Games</h2>
    <p>Lista Atleta sira ne'ebé reprezenta Timor-Leste iha Asean Games</p>
  </div><!-- End Section Title -->

  <div class="container">
    <div class="row gy-4">
      <?php 
        $delay = 100;
        foreach ($atletalup as $row): 
      ?>
        <div class="col-lg-3 col-md-6 d-flex align-items-stretch" data-aos="fade-up" data-aos-delay="<?= $delay ?>">
          <div class="team-member">
            <div class="member-img">
              <img src="<?= base_url('uploads/atletalup/'.$row['foto']) ?>" class="img-fluid" alt="<?= $row['naran_atleta'] ?>">
              <div class="social">
                <a href="#"><i class="bi bi-facebook"></i></a>
                <a href="#"><i class="bi bi-instagram"></i></a>
              </div>
            </div>
            <div class="member-info">
              <h4><?= $row['naran_atleta'] ?></h4>
              <?php if (!empty($row['role'])): ?>
                <span><?= $row['role'] ?></span>
              <?php else: ?>
                <span>Atleta Neebe Mak Lori Ona Nasaun Nia Naran Ba Kompete Iha AseaGames</span>
              <?php endif; ?>
            </div>
          </div>
        </div>
      <?php 
        $delay += 100;
        endforeach; 
      ?>
    </div>
  </div>

</section>

<!-- /Team Section -->

    <!-- Pricing Section -->
     <section id="pricing" class="hero section">

  <img src="<?=base_url()?>public/forms/assets/img/1.jpg" alt="Karate Timor-Leste" data-aos="fade-in" class="">

  <div class="container">
    <div class="row gy-4">
      <div class="container section-title" data-aos="fade-up">
        <h2>Dadus Competisaun</h2>
      </div>

      <?php 
        $delay = 100;
        $limit = 4; // tampilkan 6 data dulu
        foreach ($competisaun as $index => $row): 
          if ($index < $limit): 
      ?>
        <div class="col-lg-3 col-md-6 d-flex align-items-stretch" data-aos="fade-up" data-aos-delay="<?= $delay ?>">
          <div class="team-member">
            <div class="member-info">
              <h5><?= $row['naran_competisaun'] ?></h5>
              <h5><?= $row['fatin_competisaun'] ?></h5>
               <h5><?= $row['loron_competisaun'] ?></h5>
              <?php if (!empty($row['role'])): ?>
                <span><?= $row['role'] ?></span>
              <?php endif; ?>
            </div>
          </div>
        </div>
      <?php 
          endif;
          $delay += 100;
        endforeach; 
      ?>
    </div>

    <!-- tombol untuk buka semua data -->
    <div class="text-center mt-3">
      <button class="btn btn-primary" type="button" data-bs-toggle="collapse" data-bs-target="#allCompetisaun">
        Read More
      </button>
    </div>

    <!-- data sisanya disembunyikan -->
    <div class="collapse mt-4" id="allCompetisaun">
      <div class="row gy-4">
        <?php 
          $delay = 100;
          foreach ($competisaun as $index => $row): 
            if ($index >= $limit): 
        ?>
          <div class="col-lg-3 col-md-6 d-flex align-items-stretch" data-aos="fade-up" data-aos-delay="<?= $delay ?>">
            <div class="team-member">
              <div class="member-info">
                <h5><?= $row['naran_competisaun'] ?></h5>
                <h5><?= $row['fatin_competisaun'] ?></h5>
                <h5><?= $row['loron_competisaun'] ?></h5>
                <?php if (!empty($row['role'])): ?>
                  <span><?= $row['role'] ?></span>
                <?php endif; ?>
              </div>
            </div>
          </div>
        <?php 
            endif;
            $delay += 100;
          endforeach; 
        ?>
      </div>
    </div>

  </div>
</section>

<!-- /Pricing Section -->

    <!-- Faq Section -->
    <section id="faq" class="faq section light-background">

  <!-- Section Title -->
  <div class="container section-title" data-aos="fade-up">
    <h2>Frequently Asked Questions</h2>
    <p>Perguntas komúns kona-ba Karate Kushyn-ryu Timor-Leste</p>
  </div><!-- End Section Title -->

  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-10" data-aos="fade-up" data-aos-delay="100">

        <div class="faq-container">

          <div class="faq-item faq-active">
            <h3>Kona-ba idade, bele registu ba karate?</h3>
            <div class="faq-content">
              <p>Atleta bele hahu treinu husi idade 6 tinan. Iha programa espesial ba juventude no adultu.</p>
            </div>
            <i class="faq-toggle bi bi-chevron-right"></i>
          </div><!-- End Faq item-->

          <div class="faq-item">
            <h3>Treinu halo iha ne'ebe?</h3>
            <div class="faq-content">
              <p>Treinu halo iha dojo sira iha Dili, Baucau, no munisipiu seluk. Ita bele kontaktu organizasaun atu hetan informasaun detalhadu.</p>
            </div>
            <i class="faq-toggle bi bi-chevron-right"></i>
          </div><!-- End Faq item-->

          <div class="faq-item">
            <h3>Karate fo benefísiu saida ba estudante?</h3>
            <div class="faq-content">
              <p>Karate ajuda ba saude fisiku, disciplina, respeitu, no lideransa. Mos fo oportunidade ba partisipasaun iha kompetisaun nasional no internacional.</p>
            </div>
            <i class="faq-toggle bi bi-chevron-right"></i>
          </div><!-- End Faq item-->

          <div class="faq-item">
            <h3>Sei presiza uniformu espesial?</h3>
            <div class="faq-content">
              <p>Sim, atleta presiza uza gi (uniformu karate). Bele kompri iha dojo ka hosi organizasaun.</p>
            </div>
            <i class="faq-toggle bi bi-chevron-right"></i>
          </div><!-- End Faq item-->

          <div class="faq-item">
            <h3>Kona-ba taxa kontribuisaun?</h3>
            <div class="faq-content">
              <p>Taxa kontribuisaun depende ba plano (juvenil, adultu, kompetisaun). Informasaun detalhadu bele haree iha sekção Pricing.</p>
            </div>
            <i class="faq-toggle bi bi-chevron-right"></i>
          </div><!-- End Faq item-->

        </div>

      </div><!-- End Faq Column-->
    </div>
  </div>

</section>
<!-- /Faq Section -->

    <!-- Contact Section -->
   <section id="register" class="contact section">

  <div class="container section-title" data-aos="fade-up">
    <h2>Registu Atleta Foun</h2>
    <p>Preencha formulário ida-ne'e atu registu ba Karate Kushyn-ryu Timor-Leste</p>
  </div>

  <div class="card">
    <div class="card-header">
        <h4 class="card-title">Form Atleta</h4>
    </div>
    <div class="card-body">
        <div class="basic-form">
            <form id="formAtleta" method="post" action="<?= base_url('atleta/store') ?>">

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>Naran Atleta</label>
                        <input type="text" class="form-control" name="naran_atleta" required>
                    </div>
                    <div class="form-group col-md-6">
                        <label>Sexu</label>
                        <select name="sexu" class="form-control" required>
                            <option value="">-- Pilih --</option>
                            <option value="Mane">Mane</option>
                            <option value="Feto">Feto</option>
                        </select>
                    </div>
                    <div class="form-group col-md-6">
                        <label>Loron Moris</label>
                        <input type="text" class="form-control" name="loron_moris" required>
                    </div>
                    <div class="form-group col-md-6">
                        <label>KiloGram</label>
                        <input type="number" step="0.01" class="form-control" name="kg_kilo">
                    </div>
                    <div class="form-group col-md-6">
                        <label>No. Telefone</label>
                        <input type="text" class="form-control" name="no_telefone">
                    </div>
                    <div class="form-group col-md-6">
                        <label>Munisipiu</label>
                        <input type="text" class="form-control" name="munisipiu">
                    </div>
                    <div class="form-group col-md-6">
                        <label>Id Dojo</label>
                        <input type="text" class="form-control" name="id_dojo">
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">Submit</button>
                <a href="dashboard" class="btn btn-secondary">Cancel</a>
            </form> 
        </div>
    </div>
</div>
</section>

<script>
document.addEventListener("DOMContentLoaded", function() {
  const form = document.getElementById("formAtleta");
  form.addEventListener("submit", function(e) {
    e.preventDefault(); // cegah submit default

    fetch(form.action, {
      method: "POST",
      body: new FormData(form)
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        // redirect ke dashboard
        window.location.href = "<?= base_url('dashboard') ?>";
      } else {
        alert("Gagal simpan data");
      }
    })
    .catch(err => {
      console.error(err);
      alert("Terjadi error saat simpan data");
    });
  });
});
</script>

<section id="contact" class="hero section">

  <img src="<?=base_url()?>public/forms/assets/img/1.jpg" alt="Karate Timor-Leste" data-aos="fade-in" class="">

  <div class="container">
    <div class="row gy-4">
      <div class="container section-title" data-aos="fade-up">
        <h2>Dadus Atleta</h2>
      </div>

      <?php 
        $delay = 100;
        $limit = 4; // tampilkan 6 data dulu
        foreach ($atleta as $index => $row): 
          if ($index < $limit): 
      ?>
        <div class="col-lg-3 col-md-6 d-flex align-items-stretch" data-aos="fade-up" data-aos-delay="<?= $delay ?>">
          <div class="team-member">
            <div class="member-info">
              <h5><?= $row['naran_atleta'] ?></h5>
              <h5><?= $row['sexu'] ?></h5>
               <h5><?= $row['munisipiu'] ?></h5>
                <?php if (!empty($row['role'])): ?>
                <span><?= $row['role'] ?></span>
              <?php endif; ?>
            </div>
          </div>
        </div>
      <?php 
          endif;
          $delay += 100;
        endforeach; 
      ?>
    </div>

    <!-- tombol untuk buka semua data -->
    <div class="text-center mt-3">
      <button class="btn btn-primary" type="button" data-bs-toggle="collapse" data-bs-target="#allCompetisaun">
        Read More
      </button>
    </div>

    <!-- data sisanya disembunyikan -->
    <div class="collapse mt-4" id="allCompetisaun">
      <div class="row gy-4">
        <?php 
          $delay = 100;
          foreach ($atleta as $index => $row): 
            if ($index >= $limit): 
        ?>
          <div class="col-lg-3 col-md-6 d-flex align-items-stretch" data-aos="fade-up" data-aos-delay="<?= $delay ?>">
            <div class="team-member">
              <div class="member-info">
               <h5><?= $row['naran_atleta'] ?></h5>
              <h5><?= $row['sexu'] ?></h5>
               <h5><?= $row['munisipiu'] ?></h5>
                <?php if (!empty($row['role'])): ?>
                  <span><?= $row['role'] ?></span>
                <?php endif; ?>
              </div>
            </div>
          </div>
        <?php 
            endif;
            $delay += 100;
          endforeach; 
        ?>
      </div>
    </div>

  </div>
</section>


<!-- /Contact Section -->

  </main>

  <footer id="footer" class="footer light-background">

  <div class="container footer-top">
    <div class="row gy-4">

      <div class="col-lg-5 col-md-12 footer-about">
        <a href="<?= base_url() ?>" class="logo d-flex align-items-center">
          <span class="sitename">Karate Kushyn-ryu Timor-Leste</span>
        </a>
        <p>Organizasaun ne'e promove disciplina, saude no kultura liu husi karate. 
           Treinu regular iha dojo sira Timor-Leste, partisipasaun iha kompetisaun nasional no internacional.</p>
        <div class="social-links d-flex mt-4">
          <a href="#"><i class="bi bi-facebook"></i></a>
          <a href="#"><i class="bi bi-instagram"></i></a>
          <a href="#"><i class="bi bi-youtube"></i></a>
        </div>
      </div>

      <div class="col-lg-2 col-6 footer-links">
        <h4>Useful Links</h4>
        <ul>
          <li><a href="<?= base_url() ?>">Home</a></li>
          <li><a href="#about">About Us</a></li>
          <li><a href="#services">Programs</a></li>
          <li><a href="#gallery">Portfolio</a></li>
          <li><a href="#register">Registu</a></li>
        </ul>
      </div>

      <div class="col-lg-2 col-6 footer-links">
        <h4>Programs</h4>
        <ul>
          <li><a href="#services">Treinu Regular</a></li>
          <li><a href="#services">Dadus Treinador</a></li>
          <li><a href="#services">Edukasau & Filosofia</a></li>
        </ul>
      </div>

      <div class="col-lg-3 col-md-12 footer-contact text-center text-md-start">
        <h4>Contact Us</h4>
        <p>Dojo Principal, Dili</p>
        <p>Timor-Leste</p>
        <p class="mt-4"><strong>Phone:</strong> <span>+670 77 123 456</span></p>
        <p><strong>Email:</strong> <span>info@karatetl.org</span></p>
      </div>

    </div>
  </div>

  <div class="container copyright text-center mt-4">
    <p>© <span>Copyright</span> <strong class="px-1 sitename">Karate Kushyn-ryu Timor-Leste</strong> <span>All Rights Reserved</span></p>
    <div class="credits">
      Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a> | Adapted for Karate Timor-Leste
    </div>
  </div>

</footer>


  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Preloader -->
  <div id="preloader"></div>

  <!-- Vendor JS Files -->
  <script src="<?=base_url()?>public/forms/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="<?=base_url()?>public/forms/assets/vendor/php-email-form/validate.js"></script>
  <script src="<?=base_url()?>public/forms/assets/vendor/aos/aos.js"></script>
  <script src="<?=base_url()?>public/forms/assets/vendor/purecounter/purecounter_vanilla.js"></script>
  <script src="<?=base_url()?>public/forms/assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="<?=base_url()?>public/forms/assets/vendor/swiper/swiper-bundle.min.js"></script>
  <script src="<?=base_url()?>public/forms/assets/vendor/imagesloaded/imagesloaded.pkgd.min.js"></script>
  <script src="<?=base_url()?>public/forms/assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>

  <!-- Main JS File -->
  <script src="<?=base_url()?>public/forms/assets/js/main.js"></script>

</body>

</html>