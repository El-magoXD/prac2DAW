<?php
/**
 * Práctica 10 - Confirmación "Eliminar foto" (eliminar-foto.php - parte privada).
 * Solicita confirmación al usuario antes de eliminar la fotografía de la base de datos.
 */
require_once __DIR__ . '/includes/funciones.php';
exigirAutenticacion();

$idRaw = $_GET['id'] ?? '';
$idFoto = (is_string($idRaw) && ctype_digit($idRaw) && (int) $idRaw > 0) ? (int) $idRaw : 0;
$foto = ($idFoto > 0) ? obtenerFotoPorId($idFoto) : null;
$idUsuarioActual = obtenerIdUsuarioActual();
$esPropietario = ($foto !== null && (int) $foto['IdUsuario'] === $idUsuarioActual);

$tituloPagina = 'Eliminar foto | PI - Pisos e Inmuebles';
$esPaginaPrivada = true;

require_once __DIR__ . '/includes/cabecera.php';
require_once __DIR__ . '/includes/inicio.php';
?>
<?php if ($foto === null || !$esPropietario): ?>
      <section class="conBorde">
        <h2>Fotografía no disponible</h2>
        <p>
          <?= $foto === null
              ? 'La fotografía solicitada no existe en la base de datos.'
              : 'No tienes permiso para eliminar una fotografía que pertenece a otro usuario.' ?>
        </p>
        <p><a class="btn-primary" href="mis-anuncios.php">Volver a Mis anuncios</a></p>
      </section>
<?php else: ?>
<?php
    $idAnuncioFoto = (int) $foto['Anuncio'];
    $errorEliminar = obtenerFlash('eliminar_foto_error', '');
?>
      <section class="conBorde">
        <h2>Confirmar eliminación de fotografía</h2>
        <p>
          ¿Estás seguro de que deseas eliminar esta fotografía de la base de datos?
          Esta operación no se puede deshacer.
        </p>

<?php if ($errorEliminar !== ''): ?>
        <div class="resumen-errores" role="alert">
          <p class="resumen-errores-titulo">Error:</p>
          <ul><li><?= e($errorEliminar) ?></li></ul>
        </div>
<?php endif; ?>

        <fieldset>
          <legend>Datos de la fotografía</legend>
          <p><strong>Anuncio:</strong> <?= e($foto['TituloAnuncio']) ?></p>
          <p><strong>Título de la foto:</strong> <?= e($foto['Titulo']) ?></p>
          <p><strong>Texto alternativo:</strong> <?= e($foto['Alternativo']) ?></p>
          <p>
            <img src="<?= e($foto['Foto']) ?>" width="360" alt="<?= e($foto['Alternativo']) ?>" />
          </p>
        </fieldset>

        <form action="eliminar-foto-respuesta.php" method="post" novalidate>
          <input type="hidden" name="id_foto" value="<?= $idFoto ?>" />
          <p>
            <button type="submit" class="btn-danger">Sí, eliminar foto</button>
            <a class="btn-primary" href="ver-fotos-privada.php?id=<?= $idAnuncioFoto ?>">Cancelar y volver a la galería</a>
          </p>
        </form>
      </section>
<?php endif; ?>
<?php
require_once __DIR__ . '/includes/pie.php';
?>
