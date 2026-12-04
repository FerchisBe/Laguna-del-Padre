<?php
$pagina_activa = 'buzon';

$errores_buzon = [];
$confirmacion_buzon = null;

$idea = [
    'nombre' => '',
    'perfil' => '',
    'categoria' => '',
    'titulo' => '',
    'descripcion' => ''
];

$perfiles_validos = [
    'Visitante',
    'Habitante / Ejido',
    'Estudiante / TecNM',
    'Otro'
];

$categorias_validas = [
    'Sustentabilidad y cuidado ambiental',
    'Actividades comunitarias y educación',
    'Infraestructura, señalética o accesos'
];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['enviar_idea'])) {
    $idea['nombre'] = trim($_POST['nombre'] ?? '');
    $idea['perfil'] = trim($_POST['perfil'] ?? '');
    $idea['categoria'] = trim($_POST['categoria'] ?? '');
    $idea['titulo'] = trim($_POST['titulo'] ?? '');
    $idea['descripcion'] = trim($_POST['descripcion'] ?? '');

    if ($idea['perfil'] !== '' && !in_array($idea['perfil'], $perfiles_validos, true)) {
        $errores_buzon[] = 'Selecciona un perfil válido.';
    }
    if (!in_array($idea['categoria'], $categorias_validas, true)) {
        $errores_buzon[] = 'Selecciona el eje o categoría de tu propuesta.';
    }
    if ($idea['titulo'] === '') {
        $errores_buzon[] = 'Escribe un título breve para tu idea.';
    }
    if ($idea['descripcion'] === '') {
        $errores_buzon[] = 'Describe tu idea o mejora y el beneficio que aporta.';
    }

    if (empty($errores_buzon)) {
        $carpeta_logs = __DIR__ . '/storage';
        if (!is_dir($carpeta_logs)) {
            mkdir($carpeta_logs, 0775, true);
        }
        $registro_idea = [
            'registrado_en' => date('c'),
            'nombre' => $idea['nombre'] !== '' ? $idea['nombre'] : 'Participante anónimo',
            'perfil' => $idea['perfil'] !== '' ? $idea['perfil'] : 'No especificado',
            'categoria' => $idea['categoria'],
            'titulo' => $idea['titulo'],
            'descripcion' => $idea['descripcion']
        ];
        file_put_contents(
            $carpeta_logs . '/buzon_ideas.jsonl',
            json_encode($registro_idea, JSON_UNESCAPED_UNICODE) . PHP_EOL,
            FILE_APPEND | LOCK_EX
        );

        $confirmacion_buzon = $registro_idea;
        $idea = [
            'nombre' => '',
            'perfil' => '',
            'categoria' => '',
            'titulo' => '',
            'descripcion' => ''
        ];
    }
}
?>
<!DOCTYPE html>
<html class="wide wow-animation" lang="es">
  <head>
    <title>Buzón de Ideas y Mejoras | Laguna del Padre</title>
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
      .form-card {
        background: #ffffff;
        border: 1px solid #d9e6ec;
        border-top: 4px solid #1d6fa5;
        border-radius: 10px;
        padding: 28px;
        box-shadow: 0 6px 20px rgba(15, 23, 42, 0.06);
      }
      .campo-grupo {
        margin-bottom: 8px;
      }
      .form-card .campo-label {
        position: static !important;
        transform: none !important;
        opacity: 1 !important;
        display: block !important;
        width: 100%;
        font-size: 14px;
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 6px;
        pointer-events: auto;
      }
      .form-card .form-control {
        position: static !important;
        transform: none !important;
        opacity: 1 !important;
        width: 100%;
        min-height: 44px;
        padding: 9px 14px;
        font-size: 14px;
        line-height: 1.4;
        color: #0f172a;
        background-color: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        box-shadow: none;
      }
      .form-card textarea.form-control {
        min-height: 110px;
        resize: vertical;
      }
      .alerta-ok {
        background: #e0f2fe;
        border: 1px solid #1d6fa5;
        color: #0c4a6e;
        border-radius: 8px;
        padding: 18px 22px;
        margin-bottom: 24px;
      }
      .alerta-err {
        background: #fef2f2;
        border: 1px solid #dc2626;
        color: #991b1b;
        border-radius: 8px;
        padding: 16px 20px;
        margin-bottom: 24px;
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

      <section class="breadcrumbs-custom-inset">
        <div class="breadcrumbs-custom context-dark bg-overlay-60">
          <div class="container">
            <h2 class="breadcrumbs-custom-title">Buzón de Ideas y Mejoras</h2>
            <ul class="breadcrumbs-custom-path">
              <li><a href="index.php">Inicio</a></li>
              <li class="active">Buzón de Ideas y Mejoras</li>
            </ul>
          </div>
          <div class="box-position" style="background-image: url(site/images/breadcrumbs-bg.jpg);"></div>
        </div>
      </section>

      <section class="section section-sm section-first section-last bg-default text-left">
        <div class="container">
          <div class="row justify-content-center">
            <div class="col-lg-9">
              <div class="text-center">
                <h1 class="text-spacing-25 font-weight-normal title-opacity-9">Buzón de Ideas y Mejoras</h1><br>
                <p class="lead">Propuestas participativas para fortalecer la laguna, su cuidado ambiental y la convivencia comunitaria.</p>
              </div><br>

              <?php if ($confirmacion_buzon !== null): ?>
                <div class="alerta-ok offset-top-25">
                  <h5 style="margin-bottom: 8px;">¡Gracias por tu participación!</h5>
                  <p style="margin-bottom: 6px;">Tu propuesta <strong>"<?= htmlspecialchars($confirmacion_buzon['titulo']) ?>"</strong> ha sido registrada. Cada aporte ciudadano suma al rescate y buen uso de Laguna del Padre.</p>
                  <p style="margin-bottom: 0; font-size: 14px;"><strong>Categoría:</strong> <?= htmlspecialchars($confirmacion_buzon['categoria']) ?> · <strong>Participante:</strong> <?= htmlspecialchars($confirmacion_buzon['nombre']) ?></p>
                </div>
              <?php endif; ?>

              <?php if (!empty($errores_buzon)): ?>
                <div class="alerta-err offset-top-25">
                  <strong style="display:block; margin-bottom:6px;">Revisa los siguientes campos:</strong>
                  <ul style="margin-bottom:0; padding-left:20px;">
                    <?php foreach ($errores_buzon as $err): ?>
                      <li><?= htmlspecialchars($err) ?></li>
                    <?php endforeach; ?>
                  </ul>
                </div>
              <?php endif; ?>

              <div class="form-card offset-top-25">
                <form method="post" action="buzon-ideas.php" novalidate>
                  <div class="row row-20">
                    <div class="col-md-6 campo-grupo">
                      <label class="campo-label" for="buzon-nombre">Nombre del participante (opcional)</label>
                      <input class="form-control" id="buzon-nombre" type="text" name="nombre" value="<?= htmlspecialchars($idea['nombre']) ?>" placeholder="Puedes dejarlo en blanco para aportar de forma anónima">
                    </div>

                    <div class="col-md-6 campo-grupo">
                      <label class="campo-label" for="buzon-perfil">Perfil / vínculo con el sitio (opcional)</label>
                      <select class="form-control" id="buzon-perfil" name="perfil">
                        <option value="">Selecciona una opción...</option>
                        <?php foreach ($perfiles_validos as $p): ?>
                          <option value="<?= htmlspecialchars($p) ?>" <?= $idea['perfil'] === $p ? 'selected' : '' ?>>
                            <?= htmlspecialchars($p) ?>
                          </option>
                        <?php endforeach; ?>
                      </select>
                    </div>

                    <div class="col-md-6 campo-grupo">
                      <label class="campo-label" for="buzon-cat">Eje o categoría de la propuesta *</label>
                      <select class="form-control" id="buzon-cat" name="categoria" required>
                        <option value="">Selecciona una categoría...</option>
                        <?php foreach ($categorias_validas as $c): ?>
                          <option value="<?= htmlspecialchars($c) ?>" <?= $idea['categoria'] === $c ? 'selected' : '' ?>>
                            <?= htmlspecialchars($c) ?>
                          </option>
                        <?php endforeach; ?>
                      </select>
                    </div>

                    <div class="col-md-6 campo-grupo">
                      <label class="campo-label" for="buzon-titulo">Título breve de la idea *</label>
                      <input class="form-control" id="buzon-titulo" type="text" name="titulo" value="<?= htmlspecialchars($idea['titulo']) ?>" placeholder="Ej. Señalética de aves en sendero norte" required>
                    </div>

                    <div class="col-12 campo-grupo">
                      <label class="campo-label" for="buzon-desc">Descripción de la idea o mejora *</label>
                      <textarea class="form-control" id="buzon-desc" name="descripcion" rows="4" placeholder="Explica qué propones, cómo ayuda a la laguna o a la comunidad y qué beneficio aporta..." required><?= htmlspecialchars($idea['descripcion']) ?></textarea>
                    </div>

                    <div class="col-12 offset-top-10">
                      <button class="button button-primary button-pipaluk" type="submit" name="enviar_idea" value="1">
                        Enviar propuesta al buzón
                      </button>
                    </div>
                  </div>
                </form>
              </div>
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