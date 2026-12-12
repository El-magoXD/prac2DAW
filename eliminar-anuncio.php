<?php
/**
 * Práctica 10 - Confirmación "Eliminar anuncio" (eliminar-anuncio.php - parte privada).
 * Solicita confirmación al usuario antes de borrar el anuncio y todos sus datos asociados en la BD.
 */
require_once __DIR__ . '/includes/funciones.php';
exigirAutenticacion();

$idRaw = $_GET['id'] ?? '';
$idAnuncio = (is_string($idRaw) && ctype_digit($idRaw) && (int) $idRaw > 0) ? (int) $idRaw : 0;
$anuncio = ($idAnuncio > 0) ? obtenerDatosAnuncioPorId($idAnuncio) : null;
$idUsuarioActual = obtenerIdUsuarioActual();
$esPropietario = ($anuncio !== null && (int) $anuncio['id_usuario'] === $idUsuarioActual);

$tituloPagina = 'Eliminar anuncio | PI - Pisos e Inmuebles';
$esPaginaPrivada = true;

require_once __DIR__ . '/includes/cabecera.php';
require_once __DIR__ . '/includes/inicio.php';
?>
<?php if ($anuncio === null || !$esPropietario): ?>
      <section class="conBorde">
        <h2>Anuncio no disponible</h2>
        <p>
          <?= $anuncio === null
              ? 'El anuncio solicitado no existe en la base de datos.'
              : 'No tienes permiso para eliminar un anuncio que pertenece a otro usuario.' ?>
        </p>
        <p><a class="btn-primary" href="mis-anuncios.php">Volver a Mis anuncios</a></p>
      </section>
<?php else: ?>
<?php
    $numFotosSecundarias = count($anuncio['miniaturas']);
    $numMensajes = count(obtenerMensajesPorAnuncio($idAnuncio));
    $errorEliminar = obtenerFlash('eliminar_anuncio_error', '');
?>
      <section class="conBorde">
        <h2>Confirmar eliminación del anuncio</h2>
        <p>
          ¿Estás seguro de que deseas eliminar este anuncio de forma definitiva?
          Se borrarán también sus fotografías registradas en la base de datos, solicitudes y mensajes asociados.
        </p>

<?php if ($errorEliminar !== ''): ?>
        <div class="resumen-errores" role="alert">
          <p class="resumen-errores-titulo">Error:</p>
          <ul><li><?= e($errorEliminar) ?></li></ul>
        </div>
<?php endif; ?>

        <fieldset>
          <legend>Resumen del anuncio a eliminar</legend>
          <p><strong>Título:</strong> <?= e($anuncio['titulo']) ?></p>
          <p><strong>Ciudad / País:</strong> <?= e($anuncio['ciudad']) ?> (<?= e($anuncio['pais']) ?>)</p>
          <p><strong>Precio:</strong> <?= e($anuncio['precio']) ?></p>
          <p><strong>Fotografías asociadas:</strong> <?= 1 + $numFotosSecundarias ?> (1 principal + <?= $numFotosSecundarias ?> adicionales)</p>
          <p><strong>Mensajes asociados:</strong> <?= $numMensajes ?></p>
        </fieldset>

        <form action="eliminar-anuncio-respuesta.php" method="post" novalidate>
          <input type="hidden" name="id_anuncio" value="<?= $idAnuncio ?>" />
          <p>
            <button type="submit" class="btn-danger">Sí, eliminar anuncio definitivamente</button>
            <a class="btn-primary" href="ver-anuncio.php?id=<?= $idAnuncio ?>">Cancelar y volver al anuncio</a>
          </p>
        </form>
      </section>
<?php endif; ?>
<?php
require_once __DIR__ . '/includes/pie.php';
?>
