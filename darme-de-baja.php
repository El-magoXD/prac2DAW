<?php
/**
 * Práctica 10 - Página de confirmación "Darme de baja" (darme-de-baja.php - parte privada).
 * Muestra un resumen con los anuncios del usuario, cuántas fotos contiene cada anuncio,
 * el total de anuncios y fotos, y solicita la contraseña actual para confirmar la baja.
 */
require_once __DIR__ . '/includes/funciones.php';
exigirAutenticacion();

$tituloPagina = 'Darme de baja | PI - Pisos e Inmuebles';
$esPaginaPrivada = true;

require_once __DIR__ . '/includes/cabecera.php';
require_once __DIR__ . '/includes/inicio.php';

$idUsuario = obtenerIdUsuarioActual();
$nombreUsuario = obtenerUsuarioActual();
$resumen = obtenerResumenBajaUsuario($idUsuario);
$errorBaja = obtenerFlash('baja_error', '');
?>
      <section class="conBorde">
        <h2>Darme de baja del sitio web</h2>
        <p>
          Estás a punto de eliminar tu cuenta <strong><?= e($nombreUsuario) ?></strong> de la base de datos.
          Esta acción borrará tu perfil, tus anuncios, tus fotografías registradas y tus mensajes de forma permanente.
        </p>

        <h3>Resumen de información almacenada</h3>
        <ul>
          <li><strong>Número total de anuncios:</strong> <?= (int) $resumen['total_anuncios'] ?></li>
          <li><strong>Número total de fotos:</strong> <?= (int) $resumen['total_fotos'] ?> (<?= (int) $resumen['total_anuncios'] ?> principales + <?= (int) $resumen['total_fotos_secundarias'] ?> adicionales)</li>
        </ul>

<?php if (empty($resumen['anuncios'])): ?>
        <p>Actualmente no tienes anuncios ni fotografías asociadas en tu cuenta.</p>
<?php else: ?>
        <table>
          <caption>Listado de tus anuncios y número de fotos de cada uno</caption>
          <thead>
            <tr>
              <th scope="col">Anuncio</th>
              <th scope="col">Ciudad</th>
              <th scope="col">Fotos adicionales</th>
              <th scope="col">Total de fotos (incl. principal)</th>
            </tr>
          </thead>
          <tbody>
<?php foreach ($resumen['anuncios'] as $anuncioItem): ?>
            <tr>
              <td><strong><?= e($anuncioItem['titulo']) ?></strong></td>
              <td><?= e($anuncioItem['ciudad']) ?></td>
              <td><?= (int) $anuncioItem['fotos_secundarias'] ?></td>
              <td><?= (int) $anuncioItem['total_fotos'] ?></td>
            </tr>
<?php endforeach; ?>
          </tbody>
        </table>
<?php endif; ?>
      </section>

      <section>
        <h3>Confirmar solicitud de baja</h3>
<?php if ($errorBaja !== ''): ?>
        <div class="resumen-errores" role="alert">
          <p class="resumen-errores-titulo">No se ha podido completar la baja:</p>
          <ul>
            <li><?= e($errorBaja) ?></li>
          </ul>
        </div>
<?php endif; ?>

        <form action="darme-de-baja-respuesta.php" method="post" novalidate>
          <fieldset>
            <legend>Verificación de seguridad</legend>
            <p>
              <label for="password_actual" class="<?= $errorBaja !== '' ? 'etiqueta-error' : '' ?>">Contraseña actual (*):</label>
              <input
                type="password"
                id="password_actual"
                name="password_actual"
                value=""
                class="<?= $errorBaja !== '' ? 'campo-error' : '' ?>"
              />
              <small>Introduce tu contraseña actual para confirmar que deseas eliminar tu cuenta definitivamente.</small>
<?php if ($errorBaja !== ''): ?>
              <span class="mensaje-error" role="alert"><?= e($errorBaja) ?></span>
<?php endif; ?>
            </p>
          </fieldset>

          <p>
            <button type="submit" class="btn-danger">Confirmar baja definitiva</button>
            <a class="btn-primary" href="index-reg.php">Cancelar y volver al menú</a>
          </p>
        </form>
      </section>
<?php
require_once __DIR__ . '/includes/pie.php';
?>
