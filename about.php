<?php $pagina_activa = 'nosotros'; ?>
<!DOCTYPE html>
<html class="wide wow-animation" lang="es">
  <head>
    <title>Nosotros | Laguna del Padre</title>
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

      <!-- Encabezado de sección -->
      <section class="breadcrumbs-custom-inset">
        <div class="breadcrumbs-custom context-dark bg-overlay-60">
          <div class="container">
            <h2 class="breadcrumbs-custom-title">Nosotros</h2>
            <ul class="breadcrumbs-custom-path">
              <li><a href="index.php">Inicio</a></li>
              <li class="active">Nosotros</li>
            </ul>
          </div>
          <div class="box-position" style="background-image: url(site/images/breadcrumbs-bg.jpg);"></div>
        </div>
      </section>

      <!-- Historia y Dueños / Encargados de la Laguna -->
      <section class="section section-sm section-first bg-default text-left">
        <div class="container">
          <div class="row row-50 justify-content-center align-items-xl-center">
            <div class="col-md-10 col-lg-5 col-xl-6">
              <img src="site/images/nosotros.jpeg" alt="Dueños y encargados de la laguna" width="519" height="564"/>
            </div>
            <div class="col-md-10 col-lg-7 col-xl-6">
              <h1 class="text-spacing-25 font-weight-normal title-opacity-9">Dueños y Encargados de la Laguna</h1>
              <p class="lead">[Espacio editable: Título o introducción breve de los propietarios / administración]</p>
              <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer nec odio. Praesent libero. Sed cursus ante dapibus diam. Sed nisi. Nulla quis sem at nibh elementum imperdiet.</p>
              <p class="offset-top-15">Duis sagittis ipsum. Praesent mauris. Fusce nec tellus sed augue semper porta. Mauris massa. Vestibulum lacinia arcu eget nulla. Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos.</p>
              <div class="group-md group-middle offset-top-25">
                <a class="button button-primary button-pipaluk" href="reglamento.php">Consultar reglamento</a>
                <a class="button button-black-outline" href="contact-us.php">Contacto</a>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Perfil / Ficha Editable de los Dueños -->
      <section class="section section-sm bg-gray-4 text-left">
        <div class="container">
          <div class="row row-30 justify-content-center">
            <div class="col-md-6 col-lg-4">
              <article class="box-icon-classic">
                <div class="unit box-icon-classic-body flex-column text-center">
                  <div class="unit-body">
                    <h5 class="box-icon-classic-title">[Nombre del Dueño / Encargado 1]</h5>
                    <p class="box-icon-classic-text">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus lacinia odio vitae vestibulum vestibulum. Cras venenatis euismod malesuada.</p>
                  </div>
                </div>
              </article>
            </div>
            <div class="col-md-6 col-lg-4">
              <article class="box-icon-classic">
                <div class="unit box-icon-classic-body flex-column text-center">
                  <div class="unit-body">
                    <h5 class="box-icon-classic-title">[Nombre del Dueño / Encargado 2]</h5>
                    <p class="box-icon-classic-text">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec odio. Quisque volutpat mattis eros. Nullam malesuada erat ut turpis.</p>
                  </div>
                </div>
              </article>
            </div>
            <div class="col-md-6 col-lg-4">
              <article class="box-icon-classic">
                <div class="unit box-icon-classic-body flex-column text-center">
                  <div class="unit-body">
                    <h5 class="box-icon-classic-title">[Administración / Equipo Local]</h5>
                    <p class="box-icon-classic-text">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Suspendisse urna nibh, viverra non, semper suscipit, posuere a, pede.</p>
                  </div>
                </div>
              </article>
            </div>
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
'@