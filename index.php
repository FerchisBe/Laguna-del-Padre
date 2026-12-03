<?php $pagina_activa = 'inicio'; ?>
<!DOCTYPE html>
<html class="wide wow-animation" lang="es">
  <head>
    <title>Inicio | Laguna Recreación Familiar</title>
    <meta name="format-detection" content="telephone=no">
    <meta name="viewport" content="width=device-width, height=device-height, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta charset="utf-8">
    <link rel="icon" href="site/images/loguito.jpg" type="image/x-icon">
    <link rel="stylesheet" type="text/css" href="//fonts.googleapis.com/css?family=Montserrat:400,500,600,700%7CPoppins:400%7CTeko:300,400">
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="css/fonts.css">
    <link rel="stylesheet" href="css/style.css">
    <style>.ie-panel{display: none;background: #212121;padding: 10px 0;box-shadow: 3px 3px 5px 0 rgba(0,0,0,.3);clear: both;text-align:center;position: relative;z-index: 1;} html.ie-10 .ie-panel, html.lt-ie-10 .ie-panel {display: block;}</style>
  </head>
  <body>
    <div class="ie-panel"><a href="http://windows.microsoft.com/en-US/internet-explorer/"><img src="site/images/ie8-panel/warning_bar_0000_us.jpg" height="42" width="820" alt="Estás usando un navegador desactualizado."></a></div>
    <div class="preloader">
      <div class="preloader-body">
        <div class="cssload-container">
          <div class="cssload-speeding-wheel"></div>
        </div>
        <p>Cargando...</p>
      </div>
    </div>
    <div class="page">
      <?php include 'includes/header.php'; ?>

      <!-- Carrusel Principal -->
      <section class="section swiper-container swiper-slider swiper-slider-corporate swiper-pagination-style-2" data-loop="true" data-autoplay="5000" data-simulate-touch="true" data-nav="false" data-direction="vertical">
        <div class="swiper-wrapper text-left">
          <div class="swiper-slide context-dark" data-slide-bg="site/images/laguna.jpeg">
            <div class="swiper-slide-caption section-md">
              <div class="container">
                <div class="row">
                  <div class="col-md-10">
                    <h6 class="text-uppercase" data-caption-animate="fadeInRight" data-caption-delay="0">Recorre, observa y convive en la laguna con prácticas recreativas</h6>
                    <h2 class="oh font-weight-light" data-caption-animate="slideInUp" data-caption-delay="100"><span>Explora</span><br><span class="font-weight-bold">Senderismo</span></h2>
                    <a class="button button-default-outline button-ujarak" href="#actividades" data-caption-animate="fadeInLeft" data-caption-delay="0">Conocer más</a>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="swiper-slide context-dark" data-slide-bg="site/images/image6.jpeg">
            <div class="swiper-slide-caption section-md">
              <div class="container">
                <div class="row">
                  <div class="col-md-10">
                    <h6 class="text-uppercase" data-caption-animate="fadeInRight" data-caption-delay="0">Recorrido guiado en bicicleta rodeado de naturaleza</h6>
                    <h2 class="oh font-weight-light" data-caption-animate="slideInUp" data-caption-delay="100"><span>Ciclismo</span><br><span class="font-weight-bold">Ruta BiciTec</span></h2>
                    <a class="button button-default-outline button-ujarak" href="#actividades" data-caption-animate="fadeInLeft" data-caption-delay="0">Ver recorrido</a>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="swiper-slide context-dark" data-slide-bg="site/images/image23.jpeg">
            <div class="swiper-slide-caption section-md">
              <div class="container">
                <div class="row">
                  <div class="col-md-10">
                    <h6 class="text-uppercase" data-caption-animate="fadeInRight" data-caption-delay="0">Espacios de encuentro y descanso tranquilo</h6>
                    <h2 class="oh font-weight-light" data-caption-animate="slideInUp" data-caption-delay="100"><span>Convivencia</span><br><span class="font-weight-bold">Familiar</span></h2>
                    <a class="button button-default-outline button-ujarak" href="contact-us.php" data-caption-animate="fadeInLeft" data-caption-delay="0">Planear visita</a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="swiper-pagination"></div>
      </section>

      <!-- Tarjetas de Actividades Destacadas -->
      <section class="section section-lg section-top-1 bg-gray-4" id="actividades">
        <div class="container offset-negative-1">
          <div class="box-categories cta-box-wrap">
            <div class="box-categories-content">
              <div class="row justify-content-center">
                <div class="col-md-4 wow fadeInDown col-9" data-wow-delay=".2s">
                  <ul class="list-marked-2 box-categories-list">
                    <li><a href="#detalle-actividades"><img src="site/images/image31.jpg" alt="Senderismo en la laguna" width="368" height="420"/></a>
                      <h5 class="box-categories-title">Senderismo</h5>
                    </li>
                  </ul>
                </div>
                <div class="col-md-4 wow fadeInDown col-9" data-wow-delay=".2s">
                  <ul class="list-marked-2 box-categories-list">
                    <li><a href="#detalle-actividades"><img src="site/images/image30.jpg" alt="Ruta BiciTec" width="368" height="420"/></a>
                      <h5 class="box-categories-title">Ruta BiciTec</h5>
                    </li>
                  </ul>
                </div>
                <div class="col-md-4 wow fadeInDown col-9" data-wow-delay=".2s">
                  <ul class="list-marked-2 box-categories-list">
                    <li><a href="#detalle-actividades"><img src="site/images/image32.png" alt="Convivencia Familiar" width="368" height="420"/></a>
                      <h5 class="box-categories-title">Convivencia Familiar</h5>
                    </li>
                  </ul>
                </div>
              </div>
            </div>
          </div>
          <a class="link-classic wow fadeInUp" href="#detalle-actividades">Explorar todas las actividades<span></span></a>
        </div>
      </section>

      <!-- Conoce la Laguna -->
      <section class="section section-sm section-first bg-default text-md-left">
        <div class="container">
          <div class="row row-50 align-items-center justify-content-center justify-content-xl-between">
            <div class="col-lg-6 text-center wow fadeInUp">
              <img src="site/images/image28.jpeg" alt="Vista panorámica de la laguna" width="556" height="382"/>
            </div>
            <div class="col-lg-6 wow fadeInRight" data-wow-delay=".1s">
              <div class="box-width-lg-470">
                <h3>Un espacio natural para toda la familia</h3>
                <div class="tabs-custom tabs-horizontal tabs-line tabs-line-big tabs-line-style-2 text-center text-md-left" id="tabs-7">
                  <ul class="nav nav-tabs">
                    <li class="nav-item" role="presentation"><a class="nav-link active" href="#tabs-7-1" data-toggle="tab">El Lugar</a></li>
                    <li class="nav-item" role="presentation"><a class="nav-link" href="#tabs-7-2" data-toggle="tab">Por qué visitarnos</a></li>
                    <li class="nav-item" role="presentation"><a class="nav-link" href="#tabs-7-3" data-toggle="tab">Conservación</a></li>
                  </ul>
                  <div class="tab-content">
                    <div class="tab-pane fade show active" id="tabs-7-1">
                      <p>Nuestra laguna es un punto de reencuentro al aire libre ideal para desconectarte de la rutina, respirar aire puro y disfrutar de paisajes únicos junto a tus seres queridos.</p>
                      <div class="group-md group-middle">
                        <a class="button button-secondary button-pipaluk" href="contact-us.php">Ubícanos</a>
                        <a class="button button-black-outline button-md" href="about.php">Conocer más</a>
                      </div>
                    </div>
                    <div class="tab-pane fade" id="tabs-7-2">
                      <p>Contamos con senderos seguros, áreas verdes para descanso, avistamiento de flora y fauna local, rutas recreativas pensadas para niños, jóvenes y adultos.</p>
                      <div class="group-md group-middle">
                        <a class="button button-secondary button-pipaluk" href="contact-us.php">Ubícanos</a>
                        <a class="button button-black-outline button-md" href="about.php">Conocer más</a>
                      </div>
                    </div>
                    <div class="tab-pane fade" id="tabs-7-3">
                      <p>Promovemos el turismo responsable y el cuidado del ecosistema de la laguna, fomentando hábitos de respeto ambiental en cada recorrido y actividad comunitaria.</p>
                      <div class="group-md group-middle">
                        <a class="button button-secondary button-pipaluk" href="contact-us.php">Ubícanos</a>
                        <a class="button button-black-outline button-md" href="about.php">Conocer más</a>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Qué puedes hacer aquí -->
      <section class="section section-sm">
        <div class="container">
          <h3>Qué puedes disfrutar en tu visita</h3>
          <div class="row row-30">
            <div class="col-sm-6 col-lg-4">
              <article class="box-icon-classic">
                <div class="unit box-icon-classic-body flex-column flex-md-row text-md-left flex-lg-column text-lg-center flex-xl-row text-xl-left">
                  <div class="unit-left"><div class="box-icon-classic-icon fl-bigmug-line-circular220"></div></div>
                  <div class="unit-body">
                    <h5 class="box-icon-classic-title"><a href="#detalle-actividades">Senderos Interpretativos</a></h5>
                    <p class="box-icon-classic-text">Caminatas tranquilas rodeadas de vegetación nativa ideales para explorar en familia.</p>
                  </div>
                </div>
              </article>
            </div>
            <div class="col-sm-6 col-lg-4">
              <article class="box-icon-classic">
                <div class="unit box-icon-classic-body flex-column flex-md-row text-md-left flex-lg-column text-lg-center flex-xl-row text-xl-left">
                  <div class="unit-left"><div class="box-icon-classic-icon fl-bigmug-line-equalization3"></div></div>
                  <div class="unit-body">
                    <h5 class="box-icon-classic-title"><a href="#detalle-actividades">Circuito Ruta BiciTec</a></h5>
                    <p class="box-icon-classic-text">Rutas trazadas para disfrutar del ciclismo recreativo con equipos de seguridad.</p>
                  </div>
                </div>
              </article>
            </div>
            <div class="col-sm-6 col-lg-4">
              <article class="box-icon-classic">
                <div class="unit box-icon-classic-body flex-column flex-md-row text-md-left flex-lg-column text-lg-center flex-xl-row text-xl-left">
                  <div class="unit-left"><div class="box-icon-classic-icon fl-bigmug-line-favourites5"></div></div>
                  <div class="unit-body">
                    <h5 class="box-icon-classic-title"><a href="#detalle-actividades">Áreas de Convivencia</a></h5>
                    <p class="box-icon-classic-text">Zonas sombreadas y espacios abiertos para descansar, hacer picnic y convivir.</p>
                  </div>
                </div>
              </article>
            </div>
            <div class="col-sm-6 col-lg-4">
              <article class="box-icon-classic">
                <div class="unit box-icon-classic-body flex-column flex-md-row text-md-left flex-lg-column text-lg-center flex-xl-row text-xl-left">
                  <div class="unit-left"><div class="box-icon-classic-icon fl-bigmug-line-hot67"></div></div>
                  <div class="unit-body">
                    <h5 class="box-icon-classic-title"><a href="#detalle-actividades">Observación de Naturaleza</a></h5>
                    <p class="box-icon-classic-text">Miradores naturales perfectos para apreciar aves locales y el paisaje de la laguna.</p>
                  </div>
                </div>
              </article>
            </div>
            <div class="col-sm-6 col-lg-4">
              <article class="box-icon-classic">
                <div class="unit box-icon-classic-body flex-column flex-md-row text-md-left flex-lg-column text-lg-center flex-xl-row text-xl-left">
                  <div class="unit-left"><div class="box-icon-classic-icon fl-bigmug-line-headphones32"></div></div>
                  <div class="unit-body">
                    <h5 class="box-icon-classic-title"><a href="#detalle-actividades">Ambiente Seguro</a></h5>
                    <p class="box-icon-classic-text">Señalización clara y recorridos accesibles para visitantes de todas las edades.</p>
                  </div>
                </div>
              </article>
            </div>
            <div class="col-sm-6 col-lg-4">
              <article class="box-icon-classic">
                <div class="unit box-icon-classic-body flex-column flex-md-row text-md-left flex-lg-column text-lg-center flex-xl-row text-xl-left">
                  <div class="unit-left"><div class="box-icon-classic-icon fl-bigmug-line-wallet26"></div></div>
                  <div class="unit-body">
                    <h5 class="box-icon-classic-title"><a href="#detalle-actividades">Fotografía y Paisaje</a></h5>
                    <p class="box-icon-classic-text">Rincones escénicos junto al agua para capturar recuerdos inolvidables en familia.</p>
                  </div>
                </div>
              </article>
            </div>
          </div>
        </div>
      </section>

      <!-- Detalle de Experiencias -->
      <section class="section section-sm bg-default" id="detalle-actividades">
        <div class="container">
          <h3 class="oh-desktop"><span class="d-inline-block wow slideInDown">Nuestras Experiencias Principales</span></h3>
          <div class="row row-sm row-40 row-md-50">
            <div class="col-sm-6 col-md-12 wow fadeInRight">
              <article class="product-big">
                <div class="unit flex-column flex-md-row align-items-md-stretch">
                  <div class="unit-left"><a class="product-big-figure" href="about.php"><img src="site/images/product-big-1-600x366.jpg" alt="Senderismo y Observación" width="600" height="366"/></a></div>
                  <div class="unit-body">
                    <div class="product-big-body">
                      <h5 class="product-big-title"><a href="about.php">Senderismo y Observación Natural</a></h5>
                      <div class="group-sm group-middle justify-content-start">
                        <span class="badge badge-primary">Apto para toda la familia</span>
                      </div>
                      <p class="product-big-text">Camina por los bordes de la laguna y descubre la biodiversidad del entorno. Ideal para quienes buscan una actividad tranquila, educativa y en contacto directo con la naturaleza.</p>
                      <a class="button button-black-outline button-ujarak" href="about.php">Ver detalles</a>
                    </div>
                  </div>
                </div>
              </article>
            </div>
            <div class="col-sm-6 col-md-12 wow fadeInLeft">
              <article class="product-big">
                <div class="unit flex-column flex-md-row align-items-md-stretch">
                  <div class="unit-left"><a class="product-big-figure" href="about.php"><img src="site/images/product-big-2-600x366.jpg" alt="Ruta BiciTec" width="600" height="366"/></a></div>
                  <div class="unit-body">
                    <div class="product-big-body">
                      <h5 class="product-big-title"><a href="about.php">Ruta BiciTec y Recreación Activa</a></h5>
                      <div class="group-sm group-middle justify-content-start">
                        <span class="badge badge-secondary">Actividad al aire libre</span>
                      </div>
                      <p class="product-big-text">Trae tu bicicleta y recorre nuestros caminos naturales. Una experiencia dinámica pensada para fomentar el deporte, la convivencia y el disfrute del paisaje.</p>
                      <a class="button button-black-outline button-ujarak" href="about.php">Ver detalles</a>
                    </div>
                  </div>
                </div>
              </article>
            </div>
          </div>
        </div>
      </section>

      <!-- Banner Invitación -->
      <section class="section bg-default text-center offset-top-50">
        <div class="parallax-container" data-parallax-img="site/images/image10.jpeg">
          <div class="parallax-content section-xl section-inset-custom-1 context-dark bg-overlay-2-21">
            <div class="container">
              <h2 class="heading-2 oh font-weight-normal wow slideInDown">
                <span class="d-block font-weight-semi-bold">Ven a conocer la Laguna del Padre</span>
                <span class="d-block font-weight-light">Un día diferente te espera</span>
              </h2>
              <p class="text-width-medium text-spacing-75 wow fadeInLeft" data-wow-delay=".1s">Visítanos de Lunes a Domingo de 9:00 am a 5:00 pm. Consulta nuestra ubicación y recomendaciones para tu recorrido.</p>
              <a class="button button-secondary button-pipaluk" href="contact-us.php">Ver ubicación y horarios</a>
            </div>
          </div>
        </div>
      </section>
      <br>

      <!-- Galería -->
      <section class="section section-sm section-top-0 section-fluid section-relative bg-gray-4">
        <div class="container-fluid">
          <h6 class="gallery-title">Galería de la Laguna</h6>
          <div class="owl-carousel owl-classic owl-dots-secondary" data-items="1" data-sm-items="2" data-md-items="3" data-lg-items="4" data-xl-items="5" data-xxl-items="6" data-stage-padding="15" data-xxl-stage-padding="0" data-margin="30" data-autoplay="true" data-nav="true" data-dots="true">
            <article class="thumbnail thumbnail-mary">
              <div class="thumbnail-mary-figure"><img src="site/images/image1.jpeg" alt="Galería 1" width="270" height="195"/></div>
              <div class="thumbnail-mary-caption"><a class="icon fl-bigmug-line-zoom60" href="site/images/image1.jpeg" data-lightgallery="item"><img src="site/images/gallery-image-1-270x195.jpg" alt="Galería 1" width="270" height="195"/></a></div>
            </article>
            <article class="thumbnail thumbnail-mary">
              <div class="thumbnail-mary-figure"><img src="site/images/image2.jpeg" alt="Galería 2" width="270" height="195"/></div>
              <div class="thumbnail-mary-caption"><a class="icon fl-bigmug-line-zoom60" href="site/images/image2.jpeg" data-lightgallery="item"><img src="site/images/gallery-image-2-270x195.jpg" alt="Galería 2" width="270" height="195"/></a></div>
            </article>
            <article class="thumbnail thumbnail-mary">
              <div class="thumbnail-mary-figure"><img src="site/images/image3.jpeg" alt="Galería 3" width="270" height="195"/></div>
              <div class="thumbnail-mary-caption"><a class="icon fl-bigmug-line-zoom60" href="site/images/image3.jpeg" data-lightgallery="item"><img src="site/images/gallery-image-3-270x195.jpg" alt="Galería 3" width="270" height="195"/></a></div>
            </article>
            <article class="thumbnail thumbnail-mary">
              <div class="thumbnail-mary-figure"><img src="site/images/image4.jpeg" alt="Galería 4" width="270" height="195"/></div>
              <div class="thumbnail-mary-caption"><a class="icon fl-bigmug-line-zoom60" href="site/images/image4.jpeg" data-lightgallery="item"><img src="site/images/gallery-image-4-270x195.jpg" alt="Galería 4" width="270" height="195"/></a></div>
            </article>
            <article class="thumbnail thumbnail-mary">
              <div class="thumbnail-mary-figure"><img src="site/images/image5.jpeg" alt="Galería 5" width="270" height="195"/></div>
              <div class="thumbnail-mary-caption"><a class="icon fl-bigmug-line-zoom60" href="site/images/image5.jpeg" data-lightgallery="item"><img src="site/images/gallery-image-5-270x195.jpg" alt="Galería 5" width="270" height="195"/></a></div>
            </article>
            <article class="thumbnail thumbnail-mary">
              <div class="thumbnail-mary-figure"><img src="site/images/image6.jpeg" alt="Galería 6" width="270" height="195"/></div>
              <div class="thumbnail-mary-caption"><a class="icon fl-bigmug-line-zoom60" href="site/images/image6.jpeg" data-lightgallery="item"><img src="site/images/gallery-image-6-270x195.jpg" alt="Galería 6" width="270" height="195"/></a></div>
            </article>
          </div>
        </div>
      </section>

      <?php include 'includes/footer.php'; ?>
      <script src="js/core.min.js"></script>
      <script src="js/script.js"></script>
      <script>
        window.addEventListener('load', function () {
          var preloader = document.querySelector('.preloader');
          if (preloader) { preloader.style.display = 'none'; }
        });
      </script>
    </div>
  </body>
</html>
