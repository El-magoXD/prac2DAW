<?php
/**
 * Práctica 10 - Respuesta Página "Eliminar anuncio" (eliminar-anuncio-respuesta.php - parte privada).
 * Elimina el anuncio y sus registros asociados en la base de datos (sin borrar archivos físicos).
 */
require_once __DIR__ . '/includes/funciones.php';
exigirAutenticacion();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirigir('mis-anuncios.php');
}

$idRaw = trim((string) ($_POST['id_anuncio'] ?? ''));
$idAnuncio = filter_var($idRaw, FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1],
]);

if ($idAnuncio === false) {
    redirigir('mis-anuncios.php');
}

$idAnuncio = (int) $idAnuncio;
$idUsuario = obtenerIdUsuarioActual();
$anuncio = obtenerDatosAnuncioPorId($idAnuncio);

if ($anuncio === null || (int) $anuncio['id_usuario'] !== $idUsuario) {
    establecerFlash('error_acceso', 'No se encontró el anuncio o no tienes permiso para eliminarlo.');
    redirigir('mis-anuncios.php');
}

$tituloBorrado = (string) $anuncio['titulo'];

if (!eliminarAnuncioCompletoBD($idAnuncio, $idUsuario)) {
    establecerFlash('eliminar_anuncio_error', 'No se pudo eliminar el anuncio de la base de datos.');
    redirigir('eliminar-anuncio.php?id=' . $idAnuncio);
}

$tituloPagina = 'Anuncio eliminado | PI - Pisos e Inmuebles';
$esPaginaPrivada = true;

require_once __DIR__ . '/includes/cabecera.php';
require_once __DIR__ . '/includes/inicio.php';
?>
      <section class="conBorde">
        <h2>Borrado realizado</h2>
        <p>
          El anuncio <strong><?= e($tituloBorrado) ?></strong> y todos sus datos asociados en la base de datos
          han sido eliminados correctamente.
        </p>
        <p>
          <a class="btn-primary" href="mis-anuncios.php">Volver a Mis anuncios</a>
          <a class="btn-primary" href="index-reg.php">Volver al menú de usuario</a>
        </p>
      </section>
<?php
require_once __DIR__ . '/includes/pie.php';
?>
