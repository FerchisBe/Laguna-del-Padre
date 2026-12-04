<?php
$ruta = __DIR__ . '/docs/Reglamento.pdf';

if (!file_exists($ruta)) {
    http_response_code(404);
    exit('Error: No se encontro docs/Reglamento.pdf');
}

if (ob_get_level()) {
    ob_end_clean();
}

header('Content-Description: File Transfer');
header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="Reglamento-Laguna-del-Padre.pdf"');
header('Content-Transfer-Encoding: binary');
header('Expires: 0');
header('Cache-Control: must-revalidate');
header('Pragma: public');
header('Content-Length: ' . filesize($ruta));

readfile($ruta);
exit;
