<?php $pagina_activa = 'reglamento'; ?>
<!DOCTYPE html>
<html class="wide wow-animation" lang="es">
  <head>
    <title>Reglamento | Laguna del Padre</title>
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
      .regla-card {
        background: #ffffff;
        border: 1px solid #dce5e8;
        border-top: 4px solid #0e7c7b;
        border-radius: 8px;
        padding: 22px 24px;
        height: 100%;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.05);
      }
      .regla-num {
        display: inline-block;
        font-size: 13px;
        font-weight: 700;
        color: #0e7c7b;
        background: #e6f4f1;
        padding: 4px 10px;
        border-radius: 20px;
        margin-bottom: 10px;
      }
      .norma-box {
        background: #ffffff;
        border: 1px solid #d9e2ec;
        border-left: 4px solid #2b6cb0;
        border-radius: 8px;
        padding: 20px;
        height: 100%;
      }
      .rec-item {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 16px 20px;
        height: 100%;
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
            <h2 class="breadcrumbs-custom-title">Reglamento</h2>
            <ul class="breadcrumbs-custom-path">
              <li><a href="index.php">Inicio</a></li>
              <li class="active">Reglamento</li>
            </ul>
          </div>
          <div class="box-position" style="background-image: url(site/images/breadcrumbs-bg.jpg);"></div>
        </div>
      </section>

      <!-- Módulo 2: Políticas y Reglamentos de Estancia (Tarjetas en cuadrícula + Franja visual) -->
      <section class="section section-sm section-first bg-default text-left" id="reglamento">
        <div class="container">
          <div class="row justify-content-center text-center">
            <div class="col-lg-9">
              <h1 class="text-spacing-25 font-weight-normal title-opacity-9">Módulo 2: Políticas y Reglamentos de Estancia</h1>
              <p class="lead">Normas esenciales de estancia para proteger el ecosistema y garantizar una visita segura.</p>
              <div class="group-md group-middle offset-top-20">
                <button type="button" id="btn-descargar-pdf" class="button button-primary button-pipaluk">
                  Descargar Reglamento (PDF)
                </button>
                <a class="button button-black-outline" href="docs/Reglamento.pdf" target="_blank" rel="noopener noreferrer">
                  Ver PDF
                </a>
              </div>
            </div>
          </div>

          <!-- Franja panorámica del entorno -->
          <div class="row offset-top-25">
            <div class="col-12">
              <div style="max-height: 280px; overflow: hidden; border-radius: 10px;">
                <img src="site/images/image14.jpeg" alt="Entorno de la laguna y áreas naturales" style="width: 100%; height: 280px; object-fit: cover;"/>
              </div>
            </div>
          </div>

          <!-- Grid de normas -->
          <div class="row row-30 offset-top-30">
            <div class="col-md-6 col-lg-4">
              <div class="regla-card">
                <span class="regla-num">Norma 01</span>
                <h5>Prohibición de tirar basura</h5>
                <p class="offset-top-10">Queda estrictamente prohibido arrojar, abandonar o enterrar basura, envases plásticos, latas, vidrio, colillas de cigarro, bolsas o restos orgánicos en senderos, áreas verdes, zonas aledañas o el cuerpo de agua. Cada visitante es responsable de llevarse consigo sus residuos y disponer de ellos adecuadamente.</p>
              </div>
            </div>

            <div class="col-md-6 col-lg-4">
              <div class="regla-card">
                <span class="regla-num">Norma 02</span>
                <h5>Restricción de consumo de alcohol</h5>
                <p class="offset-top-10">No se permite introducir, consumir ni comercializar bebidas alcohólicas o sustancias que alteren el orden y la convivencia dentro del espacio de la laguna y sus accesos, a fin de preservar la seguridad familiar, el carácter comunitario y el cuidado del sitio.</p>
              </div>
            </div>

            <div class="col-md-6 col-lg-4">
              <div class="regla-card">
                <span class="regla-num">Norma 03</span>
                <h5>Respeto a zonas de fauna silvestre</h5>
                <p class="offset-top-10">Está prohibido molestar, perseguir, capturar, herir, alimentar o extraer fauna silvestre, así como alterar nidos, refugios o zonas de alimentación y descanso. Tampoco se permite invadir áreas restringidas o de protección ecológica.</p>
              </div>
            </div>

            <div class="col-md-6">
              <div class="regla-card">
                <span class="regla-num">Norma 04</span>
                <h5>Horarios de acceso</h5>
                <p class="offset-top-10">El ingreso y permanencia se rigen por los horarios establecidos para el sitio (propuesta base: 06:00 a 19:00 hrs). Respetar los horarios de apertura y cierre protege los ciclos naturales del entorno, facilita la prevención de incidentes y evita riesgos de seguridad por falta de iluminación.</p>
              </div>
            </div>

            <div class="col-md-12 col-lg-6">
              <div class="regla-card">
                <span class="regla-num">Norma 05</span>
                <h5>Cuidado de la infraestructura y convivencia comunitaria</h5>
                <p class="offset-top-10">Se debe hacer un uso responsable de bancas, señalética, accesos y demás equipamiento, evitando rayones, golpes o daños. Asimismo, se pide moderar el volumen de música o voces y respetar a otros visitantes, caminantes y viviendas cercanas.</p>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Módulo 3: Educación y Normativa Ambiental (Columnas comparativas + Recomendaciones en grid) -->
      <section class="section section-sm bg-gray-4 text-left" id="normativa-ambiental">
        <div class="container">
          <h3>Módulo 3: Educación y Normativa Ambiental</h3>
          <p class="lead">Fundamentos normativos y éticos para el rescate y cuidado sustentable de la laguna.</p>

          <!-- Marco Normativo en 3 columnas -->
          <h4 class="offset-top-30">Marco Normativo y Referentes</h4>
          <div class="row row-25 offset-top-15">
            <div class="col-lg-4">
              <div class="norma-box">
                <h5>LGEEPA</h5>
                <p class="offset-top-10"><strong>Ley General del Equilibrio Ecológico y la Protección al Ambiente:</strong> Ordenamiento clave a nivel federal en México para preservar, restaurar y mejorar el equilibrio ecológico, proteger la biodiversidad, prevenir la contaminación y promover la participación corresponsable en el ecosistema lacustre.</p>
              </div>
            </div>
            <div class="col-lg-4">
              <div class="norma-box">
                <h5>Carta de la Tierra</h5>
                <p class="offset-top-10">Marco ético global que articula el respeto y cuidado de la comunidad de vida, la integridad ecológica, la justicia social y económica, la democracia y la paz, reforzando la responsabilidad de cuidar la laguna para las futuras generaciones.</p>
              </div>
            </div>
            <div class="col-lg-4">
              <div class="norma-box">
                <h5>Agenda 21</h5>
                <p class="offset-top-10">Programa global de acción para el desarrollo sustentable bajo el principio de <em>"pensar globalmente, actuar localmente"</em>, fortaleciendo la participación comunitaria y la educación ambiental para equilibrar el entorno y la convivencia.</p>
              </div>
            </div>
          </div>

          <!-- Recomendaciones Activas en cuadrícula de 2 columnas -->
          <h4 class="offset-top-35">Recomendaciones Activas para el Cuidado del Ecosistema</h4>
          <div class="row row-20 offset-top-15">
            <div class="col-md-6">
              <div class="rec-item">
                <strong>Practica "no dejar rastro":</strong> Todo lo que lleves contigo (botellas, envolturas, empaques) debe regresar contigo; prioriza termos reutilizables y reduce al mínimo los plásticos desechables.
              </div>
            </div>
            <div class="col-md-6">
              <div class="rec-item">
                <strong>Cuida el agua y el suelo desde el primer paso:</strong> Evita derramar aceites, combustibles, detergentes, pinturas o cualquier sustancia contaminante en caminos o zonas cercanas a la laguna.
              </div>
            </div>
            <div class="col-md-6">
              <div class="rec-item">
                <strong>Sé un observador de bajo impacto:</strong> Mantén distancia prudente de la fauna y flora; no toques ni alimentes animales silvestres y evita arrancar plantas o alterar el suelo.
              </div>
            </div>
            <div class="col-md-6">
              <div class="rec-item">
                <strong>Reporta anomalías a tiempo:</strong> Si observas acumulación de basura, daños en infraestructura, fauna en riesgo o situaciones que comprometan el orden o la seguridad, utiliza el formulario de <strong>Reporte de Incidencias</strong> con la mayor precisión posible.
              </div>
            </div>
            <div class="col-md-12">
              <div class="rec-item">
                <strong>Multiplica la cultura ambiental:</strong> Comparte estas normas con tu familia, amistades, grupo escolar o colectivo, y promueve el respeto hacia el entorno y el Ejido de Felipe Carrillo Puerto.
              </div>
            </div>
          </div>

          <div class="group-md group-middle offset-top-30">
            <a class="button button-primary button-pipaluk" href="actividades.php">Ver actividades recreativas</a>
            <a class="button button-black-outline" href="about.php">Conocer a los dueños</a>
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
      <script>
        document.addEventListener('DOMContentLoaded', function () {
          var btnDescargar = document.getElementById('btn-descargar-pdf');
          if (!btnDescargar) return;

          btnDescargar.addEventListener('click', function () {
            var textoOriginal = btnDescargar.textContent;
            btnDescargar.disabled = true;
            btnDescargar.textContent = 'Descargando...';

            fetch('descargar-pdf.php')
              .then(function (response) {
                if (!response.ok) {
                  throw new Error('No se pudo descargar el PDF');
                }
                return response.blob();
              })
              .then(function (blob) {
                var url = window.URL.createObjectURL(blob);
                var a = document.createElement('a');
                a.href = url;
                a.download = 'Reglamento-Laguna-del-Padre.pdf';
                document.body.appendChild(a);
                a.click();
                a.remove();
                window.URL.revokeObjectURL(url);
              })
              .catch(function (err) {
                console.error(err);
                alert('No se pudo iniciar la descarga del PDF. Intenta de nuevo.');
              })
              .finally(function () {
                btnDescargar.disabled = false;
                btnDescargar.textContent = textoOriginal;
              });
          });
        });
      </script>
    </div>
  </body>
</html>