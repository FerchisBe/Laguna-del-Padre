<?php $pagina_activa = 'contacto'; ?>
<!DOCTYPE html>
<html class="wide wow-animation" lang="es">
  <head>
    <title>Contacto | Laguna del Padre</title>
    <meta name="format-detection" content="telephone=no">
    <meta name="viewport" content="width=device-width, height=device-height, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta charset="utf-8">
    <link rel="icon" href="site/images/loguito.jpg" type="image/x-icon">
    <link rel="stylesheet" type="text/css" href="//fonts.googleapis.com/css?family=Montserrat:400,500,600,700%7CPoppins:400%7CTeko:300,400">
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="css/fonts.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
      .ie-panel{display: none;background: #212121;padding: 10px 0;box-shadow: 3px 3px 5px 0 rgba(0,0,0,.3);clear: both;text-align:center;position: relative;z-index: 1;} html.ie-10 .ie-panel, html.lt-ie-10 .ie-panel {display: block;}
      .rd-form .form-input {
        background-color: #ffffff;
        border: 1.5px solid #9aa5b1;
        border-radius: 6px;
        color: #1f2933;
        padding: 12px 16px;
        box-shadow: inset 0 1px 2px rgba(15, 23, 42, 0.06);
        transition: border-color 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
      }
      .rd-form .form-input:hover {
        border-color: #616e7c;
      }
      .rd-form .form-input:focus {
        background-color: #ffffff;
        border-color: #0e7c7b;
        box-shadow: 0 0 0 3px rgba(14, 124, 123, 0.18);
        outline: none;
      }
      .rd-form .form-label {
        color: #3e4c59;
        font-weight: 500;
      }
    </style>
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
            <h2 class="breadcrumbs-custom-title">Contacto</h2>
            <ul class="breadcrumbs-custom-path">
              <li><a href="index.php">Inicio</a></li>
              <li class="active">Contacto</li>
            </ul>
          </div>
          <div class="box-position" style="background-image: url(site/images/image14.jpeg);"></div>
        </div>
      </section>

      <!-- 1. Horarios y Ubicación con Mapa (arriba) -->
      <section class="section section-sm section-first bg-default text-left">
        <div class="container">
          <div class="row row-30 align-items-center justify-content-between">
            <div class="col-lg-6">
              <h3>Horarios y Ubicación</h3>
              <p class="offset-top-15"><strong>Horario de visita:</strong> Lunes a Domingo de 9:00 am a 5:00 pm (revisa el <a href="reglamento.php">Reglamento</a> para normas de estancia).</p>
              <p class="offset-top-10"><strong>Ubicación:</strong> Cam. Carrillo Puerto - Sian Ka'an, 77133 Q.R. (19.607137, -87.987918)</p>
              <p class="offset-top-10">
                <strong>Google Maps:</strong>
                <a href="https://www.google.com/maps/@19.6066347,-87.9884666,210m/data=!3m1!1e3?entry=ttu&g_ep=EgoyMDI2MTIwMS4wIKXMDSoASAFQAw%3D%3D" target="_blank" rel="noopener noreferrer">Ver ubicación en Google Maps</a>
              </p>
              <p class="offset-top-10"><strong>Teléfono / Contacto:</strong> ...</p>
            </div>
            <div class="col-lg-6">
              <div style="border-radius: 8px; overflow: hidden; border: 1px solid #d9e2ec;">
                <iframe
                  title="Ubicación de la laguna en Cam. Carrillo Puerto - Sian Ka'an"
                  src="https://www.openstreetmap.org/export/embed.html?bbox=-88.015%2C19.590%2C-87.960%2C19.625&layer=mapnik&marker=19.607137%2C-87.987918"
                  width="100%"
                  height="320"
                  style="border:0;"
                  loading="lazy"
                  referrerpolicy="no-referrer-when-downgrade">
                </iframe>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- 2. Formulario de Contacto (abajo) -->
      <section class="section section-sm section-last bg-gray-4 text-left">
        <div class="container">
          <h3>Escríbenos o reporta una incidencia</h3>
          <p class="lead">Comparte tus dudas para planear tu visita o reporta cualquier situación en el entorno de la laguna.</p>
          <?php
            $mensaje_enviado = false;
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $mensaje_enviado = true;
            }
          ?>
          <?php if ($mensaje_enviado): ?>
            <div class="alert alert-success offset-top-20" role="alert">
              Tu mensaje se recibió correctamente en esta vista local. Si deseas guardarlo o enviarlo por correo, podemos conectarlo a PHP/base de datos.
            </div>
          <?php endif; ?>
          <form class="rd-form offset-top-20" method="post" action="contact-us.php">
            <div class="row row-20">
              <div class="col-md-6">
                <div class="form-wrap">
                  <label class="form-label" for="contact-name">Nombre completo</label>
                  <input class="form-input" id="contact-name" type="text" name="nombre" required>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-wrap">
                  <label class="form-label" for="contact-email">Correo electrónico</label>
                  <input class="form-input" id="contact-email" type="email" name="correo" required>
                </div>
              </div>
              <div class="col-md-12">
                <div class="form-wrap">
                  <label class="form-label" for="contact-asunto">Asunto</label>
                  <input class="form-input" id="contact-asunto" type="text" name="asunto" placeholder="                Visita familiar, reporte de incidencia...">
                </div>
              </div>
              <div class="col-md-12">
                <div class="form-wrap">
                  <label class="form-label" for="contact-message">Mensaje</label>
                  <textarea class="form-input" id="contact-message" name="mensaje" rows="5" required></textarea>
                </div>
              </div>
            </div>
            <br>
            <div class="offset-top-20">
              <button class="button button-primary button-pipaluk" type="submit">Enviar mensaje</button>
            </div>
          </form>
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