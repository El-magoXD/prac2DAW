<?php
/**
 * Práctica 10 - Respuesta Página "Añadir foto a anuncio" (anadir-foto-respuesta.php - parte privada).
 * Valida anuncio propietario, título obligatorio, texto alternativo (>= 10 caracteres y sin prefijos
 * redundantes) y fichero de imagen (sin guardarlo físicamente en disco), e inserta en Fotos.
 */
require_once __DIR__ . '/includes/funciones.php';
exigirAutenticacion();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirigir('anadir-foto.php');
}

$idUsuario = obtenerIdUsuarioActual();
$anuncioRaw = trim((string) ($_POST['anuncio'] ?? ''));
$tituloFoto = trim((string) ($_POST['titulo_foto'] ?? ''));
$textoAlternativo = trim((string) ($_POST['texto_alternativo'] ?? ''));
$preseleccionado = !empty($_POST['preseleccionado']);

$errores = [
    'err_anuncio'           => '',
    'err_titulo_foto'       => '',
    'err_texto_alternativo' => '',
    'err_foto'              => '',
    'mensajes'              => [],
];

$idAnuncio = filter_var($anuncioRaw, FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1],
]);
$anuncioBD = ($idAnuncio !== false) ? obtenerDatosAnuncioPorId((int) $idAnuncio) : null;

if ($idAnuncio === false || $anuncioBD === null || (int) $anuncioBD['id_usuario'] !== $idUsuario) {
    $errores['err_anuncio'] = 'Debes seleccionar uno de tus anuncios existentes.';
    $errores['mensajes'][] = $errores['err_anuncio'];
}

if (!tieneContenidoSinEspacios($tituloFoto)) {
    $errores['err_titulo_foto'] = 'El campo "Título de la foto" es obligatorio y no puede estar vacío.';
} elseif (mb_strlen($tituloFoto, 'UTF-8') > 200) {
    $errores['err_titulo_foto'] = 'El título de la foto no puede superar los 200 caracteres.';
}
if ($errores['err_titulo_foto'] !== '') {
    $errores['mensajes'][] = $errores['err_titulo_foto'];
}

$errAlt = validarTextoAlternativo($textoAlternativo, 'Texto alternativo');
if ($errAlt !== '') {
    $errores['err_texto_alternativo'] = $errAlt;
    $errores['mensajes'][] = $errAlt;
}

$rutaFotoBD = '';
$nombreOrig = isset($_FILES['foto']['name']) ? trim((string) $_FILES['foto']['name']) : '';
if ($nombreOrig === '') {
    $errores['err_foto'] = 'Debes seleccionar un archivo de imagen para añadir la fotografía.';
    $errores['mensajes'][] = $errores['err_foto'];
} else {
    $rutaFotoBD = sanearNombreImagenSubida($nombreOrig);
    if ($rutaFotoBD === '') {
        $errores['err_foto'] = 'El archivo de imagen seleccionado no es válido (usa jpg, jpeg, png, gif, webp, svg o avif).';
        $errores['mensajes'][] = $errores['err_foto'];
    }
}

$destinoError = 'anadir-foto.php';
if ($preseleccionado && $idAnuncio !== false && $anuncioBD !== null && (int) $anuncioBD['id_usuario'] === $idUsuario) {
    $destinoError .= '?anuncio=' . (int) $idAnuncio;
}

if (!empty($errores['mensajes'])) {
    establecerFlash('anadir_foto_error', array_merge($errores, [
        'anuncio'           => $anuncioRaw,
        'titulo_foto'       => (string) ($_POST['titulo_foto'] ?? ''),
        'texto_alternativo' => (string) ($_POST['texto_alternativo'] ?? ''),
    ]));
    redirigir($destinoError);
}

$insercion = ejecutarSentenciaModificacion(
    'INSERT INTO Fotos (Titulo, Foto, Alternativo, Anuncio) VALUES (?, ?, ?, ?)',
    'sssi',
    [$tituloFoto, $rutaFotoBD, $textoAlternativo, (int) $idAnuncio]
);

if (!$insercion['ok']) {
    establecerFlash('anadir_foto_error', [
        'anuncio'           => $anuncioRaw,
        'titulo_foto'       => $tituloFoto,
        'texto_alternativo' => $textoAlternativo,
        'mensajes'          => ['No se pudo insertar la fotografía en la base de datos.'],
    ]);
    redirigir($destinoError);
}

$tituloPagina = 'Foto añadida | PI - Pisos e Inmuebles';
$esPaginaPrivada = true;

require_once __DIR__ . '/includes/cabecera.php';
require_once __DIR__ . '/includes/inicio.php';
?>
      <section class="conBorde">
        <h2>Inserción realizada: la nueva foto se ha añadido</h2>
        <p>La fotografía se ha registrado correctamente en la base de datos para tu anuncio.</p>

        <fieldset>
          <legend>Datos de la fotografía añadida</legend>
          <p><strong>Anuncio:</strong> <?= e($anuncioBD['titulo']) ?></p>
          <p><strong>Título:</strong> <?= e($tituloFoto) ?></p>
          <p><strong>Texto alternativo:</strong> <?= e($textoAlternativo) ?></p>
          <p><strong>Ruta registrada:</strong> <code><?= e($rutaFotoBD) ?></code></p>
        </fieldset>

        <p>
          <a class="btn-accent" href="anadir-foto.php?anuncio=<?= (int) $idAnuncio ?>">Añadir otra foto a este anuncio</a>
          <a class="btn-primary" href="ver-fotos-privada.php?id=<?= (int) $idAnuncio ?>">Ver todas las fotos del anuncio</a>
          <a class="btn-primary" href="ver-anuncio.php?id=<?= (int) $idAnuncio ?>">Volver al anuncio</a>
        </p>
      </section>
<?php
require_once __DIR__ . '/includes/pie.php';
?>
