<?php
$pagina_activa = 'incidencias';

$errores_incidencia = [];
$confirmacion_incidencia = null;

$incidencia = [
    'tipo' => '',
    'otro_tipo' => '',
    'ubicacion' => '',
    'coordenadas' => '19.607137, -87.987918',
    'fecha_hora' => date('Y-m-d\TH:i'),
    'descripcion' => '',
    'nombre' => '',
    'contacto' => ''
];

$tipos_validos = [
    'Acumulación de residuos / basura',
    'Daños a infraestructura',
    'Fauna en riesgo o afectación ecológica',
    'Falta de vigilancia o situación de riesgo/orden',
    'Otro (especificar)'
];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['enviar_incidencia'])) {
    $incidencia['tipo'] = trim($_POST['tipo'] ?? '');
    $incidencia['otro_tipo'] = trim($_POST['otro_tipo'] ?? '');
    $incidencia['ubicacion'] = trim($_POST['ubicacion'] ?? '');
    $incidencia['coordenadas'] = trim($_POST['coordenadas'] ?? '19.607137, -87.987918');
    $incidencia['fecha_hora'] = trim($_POST['fecha_hora'] ?? date('Y-m-d\TH:i'));
    $incidencia['descripcion'] = trim($_POST['descripcion'] ?? '');
    $incidencia['nombre'] = trim($_POST['nombre'] ?? '');
    $incidencia['contacto'] = trim($_POST['contacto'] ?? '');

    if (!in_array($incidencia['tipo'], $tipos_validos, true)) {
        $errores_incidencia[] = 'Selecciona un tipo de incidencia válido.';
    }
    if ($incidencia['tipo'] === 'Otro (especificar)' && $incidencia['otro_tipo'] === '') {
        $errores_incidencia[] = 'Especifica el tipo de incidencia en el campo correspondiente.';
    }
    if ($incidencia['ubicacion'] === '') {
        $errores_incidencia[] = 'Indica la ubicación o referencia en el sitio.';
    }
    if ($incidencia['descripcion'] === '') {
        $errores_incidencia[] = 'Describe lo observado con los detalles relevantes.';
    }

    $archivo_guardado = null;
    if (isset($_FILES['evidencia']) && $_FILES['evidencia']['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($_FILES['evidencia']['error'] !== UPLOAD_ERR_OK) {
            $errores_incidencia[] = 'Ocurrió un error al subir la imagen de evidencia.';
        } else {
            $tam_max = 3 * 1024 * 1024; // 3 MB
            $mime_permitidos = ['image/jpeg', 'image/png', 'image/webp'];
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime_real = $finfo ? finfo_file($finfo, $_FILES['evidencia']['tmp_name']) : '';
            if ($finfo) {
                finfo_close($finfo);
            }

            if ($_FILES['evidencia']['size'] > $tam_max) {
                $errores_incidencia[] = 'La imagen de evidencia no debe superar los 3 MB.';
            } elseif (!in_array($mime_real, $mime_permitidos, true)) {
                $errores_incidencia[] = 'Solo se permiten imágenes en formato JPG, PNG o WEBP.';
            } else {
                $carpeta_evidencias = __DIR__ . '/uploads/incidencias';
                if (!is_dir($carpeta_evidencias)) {
                    mkdir($carpeta_evidencias, 0775, true);
                }
                $ext = match ($mime_real) {
                    'image/jpeg' => 'jpg',
                    'image/png' => 'png',
                    'image/webp' => 'webp',
                    default => 'jpg'
                };
                $nombre_archivo = 'inc_' . date('Ymd_His') . '_' . bin2hex(random_bytes(3)) . '.' . $ext;
                if (move_uploaded_file($_FILES['evidencia']['tmp_name'], $carpeta_evidencias . '/' . $nombre_archivo)) {
                    $archivo_guardado = $nombre_archivo;
                } else {
                    $errores_incidencia[] = 'No se pudo guardar el archivo de evidencia en el servidor.';
                }
            }
        }
    }

    if (empty($errores_incidencia)) {
        $folio = 'LP-INC-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(2)));
        $tipo_final = ($incidencia['tipo'] === 'Otro (especificar)')
            ? 'Otro: ' . $incidencia['otro_tipo']
            : $incidencia['tipo'];

        $carpeta_logs = __DIR__ . '/storage';
        if (!is_dir($carpeta_logs)) {
            mkdir($carpeta_logs, 0775, true);
        }
        $registro = [
            'folio' => $folio,
            'registrado_en' => date('c'),
            'tipo' => $tipo_final,
            'ubicacion' => $incidencia['ubicacion'],
            'coordenadas' => $incidencia['coordenadas'],
            'fecha_hora' => $incidencia['fecha_hora'],
            'descripcion' => $incidencia['descripcion'],
            'nombre' => $incidencia['nombre'] !== '' ? $incidencia['nombre'] : 'Anónimo',
            'contacto' => $incidencia['contacto'] !== '' ? $incidencia['contacto'] : 'No proporcionado',
            'evidencia' => $archivo_guardado
        ];
        file_put_contents(
            $carpeta_logs . '/incidencias.jsonl',
            json_encode($registro, JSON_UNESCAPED_UNICODE) . PHP_EOL,
            FILE_APPEND | LOCK_EX
        );

        $confirmacion_incidencia = $registro;
        $incidencia = [
            'tipo' => '',
            'otro_tipo' => '',
            'ubicacion' => '',
            'coordenadas' => '19.607137, -87.987918',
            'fecha_hora' => date('Y-m-d\TH:i'),
            'descripcion' => '',
            'nombre' => '',
            'contacto' => ''
        ];
    }
}
?>
<!DOCTYPE html>
<html class="wide wow-animation" lang="es">
  <head>
    <title>Reporte de Incidencias | Laguna del Padre</title>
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
        border-top: 4px solid #0e7c7b;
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
      .form-card input[type="file"].form-control {
        padding: 7px 10px;
      }
      .alerta-ok {
        background: #e6f4f1;
        border: 1px solid #0e7c7b;
        color: #0b4f4e;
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
            <h2 class="breadcrumbs-custom-title">Reporte de Incidencias</h2>
            <ul class="breadcrumbs-custom-path">
              <li><a href="index.php">Inicio</a></li>
              <li class="active">Reporte de Incidencias</li>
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
                <h1 class="text-spacing-25 font-weight-normal title-opacity-9">Reporte de Incidencias</h1><br>
                <p class="lead">Reporte ciudadano de anomalías y situaciones de riesgo en la laguna.</p>
              </div><br>

              <?php if ($confirmacion_incidencia !== null): ?>
                <div class="alerta-ok offset-top-25">
                  <h5 style="margin-bottom: 8px;">Reporte enviado — Folio: <?= htmlspecialchars($confirmacion_incidencia['folio']) ?></h5>
                  <p style="margin-bottom: 6px;">Gracias por ayudar a cuidar la laguna. Tu reporte ha quedado registrado con el siguiente resumen:</p>
                  <ul style="margin-bottom: 0; padding-left: 20px;">
                    <li><strong>Tipo:</strong> <?= htmlspecialchars($confirmacion_incidencia['tipo']) ?></li>
                    <li><strong>Ubicación:</strong> <?= htmlspecialchars($confirmacion_incidencia['ubicacion']) ?></li>
                    <li><strong>Fecha y hora aproximada:</strong> <?= htmlspecialchars($confirmacion_incidencia['fecha_hora']) ?></li>
                    <li><strong>Reportante:</strong> <?= htmlspecialchars($confirmacion_incidencia['nombre']) ?></li>
                  </ul>
                </div>
              <?php endif; ?>

              <?php if (!empty($errores_incidencia)): ?>
                <div class="alerta-err offset-top-25">
                  <strong style="display:block; margin-bottom:6px;">Revisa los siguientes campos:</strong>
                  <ul style="margin-bottom:0; padding-left:20px;">
                    <?php foreach ($errores_incidencia as $err): ?>
                      <li><?= htmlspecialchars($err) ?></li>
                    <?php endforeach; ?>
                  </ul>
                </div>
              <?php endif; ?>

              <div class="form-card offset-top-25">
                <form method="post" action="reporte-incidencias.php" enctype="multipart/form-data" novalidate>
                  <div class="row row-20">
                    <div class="col-md-6 campo-grupo">
                      <label class="campo-label" for="inc-tipo">Tipo de incidencia *</label>
                      <select class="form-control" id="inc-tipo" name="tipo" required>
                        <option value="">Selecciona una categoría...</option>
                        <?php foreach ($tipos_validos as $t): ?>
                          <option value="<?= htmlspecialchars($t) ?>" <?= $incidencia['tipo'] === $t ? 'selected' : '' ?>>
                            <?= htmlspecialchars($t) ?>
                          </option>
                        <?php endforeach; ?>
                      </select>
                    </div>

                    <div class="col-md-6 campo-grupo">
                      <label class="campo-label" for="inc-otro">Si elegiste "Otro", especifica aquí</label>
                      <input class="form-control" id="inc-otro" type="text" name="otro_tipo" value="<?= htmlspecialchars($incidencia['otro_tipo']) ?>" placeholder="Ej. Fogata no autorizada o ruido excesivo">
                    </div>

                    <div class="col-md-7 campo-grupo">
                      <label class="campo-label" for="inc-ubicacion">Ubicación o referencia en el sitio *</label>
                      <input class="form-control" id="inc-ubicacion" type="text" name="ubicacion" value="<?= htmlspecialchars($incidencia['ubicacion']) ?>" placeholder="Ej. Sendero perimetral, acceso principal, ribera..." required>
                    </div>

                    <div class="col-md-5 campo-grupo">
                      <label class="campo-label" for="inc-coords">Coordenadas de referencia</label>
                      <input class="form-control" id="inc-coords" type="text" name="coordenadas" value="<?= htmlspecialchars($incidencia['coordenadas']) ?>">
                    </div>

                    <div class="col-md-6 campo-grupo">
                      <label class="campo-label" for="inc-fecha">Fecha y hora aproximada *</label>
                      <input class="form-control" id="inc-fecha" type="datetime-local" name="fecha_hora" value="<?= htmlspecialchars($incidencia['fecha_hora']) ?>" required>
                    </div>

                    <div class="col-md-6 campo-grupo">
                      <label class="campo-label" for="inc-evidencia">Evidencia fotográfica (opcional, máx. 3 MB)</label>
                      <input class="form-control" id="inc-evidencia" type="file" name="evidencia" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                    </div>

                    <div class="col-12 campo-grupo">
                      <label class="campo-label" for="inc-desc">Descripción de lo observado *</label>
                      <textarea class="form-control" id="inc-desc" name="descripcion" rows="4" placeholder="Explica qué sucede, gravedad aparente y cualquier detalle útil..." required><?= htmlspecialchars($incidencia['descripcion']) ?></textarea>
                    </div>

                    <div class="col-md-6 campo-grupo">
                      <label class="campo-label" for="inc-nombre">Nombre (opcional — puedes reportar de forma anónima)</label>
                      <input class="form-control" id="inc-nombre" type="text" name="nombre" value="<?= htmlspecialchars($incidencia['nombre']) ?>" placeholder="Tu nombre o 'Anónimo'">
                    </div>

                    <div class="col-md-6 campo-grupo">
                      <label class="campo-label" for="inc-contacto">Correo o teléfono de contacto (opcional)</label>
                      <input class="form-control" id="inc-contacto" type="text" name="contacto" value="<?= htmlspecialchars($incidencia['contacto']) ?>" placeholder="Solo si deseas seguimiento">
                    </div>

                    <div class="col-12 offset-top-10">
                      <button class="button button-primary button-pipaluk" type="submit" name="enviar_incidencia" value="1">
                        Enviar reporte de incidencia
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