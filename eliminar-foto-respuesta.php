<?php
/**
 * Práctica 10 - Respuesta Página "Eliminar foto" (eliminar-foto-respuesta.php - parte privada).
 * Elimina el registro de la fotografía en la tabla Fotos (sin borrar el archivo físico en esta práctica).
 */
require_once __DIR__ . '/includes/funciones.php';
exigirAutenticacion();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirigir('mis-anuncios.php');
}

$idRaw = trim((string) ($_POST['id_foto'] ?? ''));
$idFoto = filter_var($idRaw, FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1],
]);

if ($idFoto === false) {
    redirigir('mis-anuncios.php');
}

$idFoto = (int) $idFoto;
$idUsuario = obtenerIdUsuarioActual();
$foto = obtenerFotoPorId($idFoto);

if ($foto === null || (int) $foto['IdUsuario'] !== $idUsuario) {
    establecerFlash('error_acceso', 'No se encontró la fotografía o no tienes permiso para eliminarla.');
    redirigir('mis-anuncios.php');
}

$idAnuncio = (int) $foto['Anuncio'];
$tituloFoto = (string) $foto['Titulo'];

if (!eliminarFotoBD($idFoto, $idUsuario)) {
    establecerFlash('eliminar_foto_error', 'No se pudo eliminar la fotografía de la base de datos.');
    redirigir('eliminar-foto.php?id=' . $idFoto);
}

$tituloPagina = 'Foto eliminada | PI - Pisos e Inmuebles';
$esPaginaPrivada = true;

require_once __DIR__ . '/includes/cabecera.php';
require_once __DIR__ . '/includes/inicio.php';
?>
      <section class="conBorde">
        <h2>Borrado realizado</h2>
        <p>
          La fotografía <strong><?= e($tituloFoto) ?></strong> se ha eliminado correctamente de la base de datos.
        </p>
        <p>
          <a class="btn-primary" href="ver-fotos-privada.php?id=<?= $idAnuncio ?>">Volver a las fotos del anuncio</a>
          <a class="btn-primary" href="ver-anuncio.php?id=<?= $idAnuncio ?>">Ver anuncio</a>
          <a class="btn-primary" href="mis-anuncios.php">Volver a Mis anuncios</a>
        </p>
      </section>
<?php
require_once __DIR__ . '/includes/pie.php';
?>
