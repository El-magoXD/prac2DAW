<?php
/**
 * Práctica 7, 8, 9 y 10 - Página "Añadir foto a anuncio" (anadir-foto.php - parte privada).
 * Desactiva las validaciones de HTML/JS (novalidate) para probar las validaciones de PHP.
 */
require_once __DIR__ . '/includes/funciones.php';
exigirAutenticacion();

$tituloPagina = 'Añadir foto a anuncio | PI - Pisos e Inmuebles';
$esPaginaPrivada = true;

require_once __DIR__ . '/includes/cabecera.php';
require_once __DIR__ . '/includes/inicio.php';

$idUsuario = obtenerIdUsuarioActual();
$anunciosUsuario = obtenerAnunciosDeUsuario($idUsuario);
$anunciosDisponibles = [];
foreach ($anunciosUsuario as $anuncioItem) {
    $anunciosDisponibles[(int) $anuncioItem['id']] = (string) $anuncioItem['titulo'];
}

$flashFoto = obtenerFlash('anadir_foto_error', []);

$anuncioPreseleccionado = null;
$anuncioRaw = $_GET['anuncio'] ?? '';
if (is_string($anuncioRaw) && ctype_digit($anuncioRaw) && (int) $anuncioRaw > 0) {
    $idCandidato = (int) $anuncioRaw;
    if (isset($anunciosDisponibles[$idCandidato])) {
        $anuncioPreseleccionado = $idCandidato;
    }
}

$anuncioSeleccionadoForm = ($anuncioPreseleccionado !== null)
    ? (string) $anuncioPreseleccionado
    : (string) ($flashFoto['anuncio'] ?? '');

$tituloFotoPrevio = (string) ($flashFoto['titulo_foto'] ?? '');
$altFotoPrevio = (string) ($flashFoto['texto_alternativo'] ?? '');

$errAnuncio = $flashFoto['err_anuncio'] ?? '';
$errTituloFoto = $flashFoto['err_titulo_foto'] ?? '';
$errAltFoto = $flashFoto['err_texto_alternativo'] ?? '';
$errFicheroFoto = $flashFoto['err_foto'] ?? '';
$mensajesErrorFoto = $flashFoto['mensajes'] ?? [];
?>
      <section>
        <h2>Añadir foto a un anuncio</h2>
        <p>
          Completa los datos para incorporar una nueva fotografía a tu anuncio.
          Recuerda que todas las imágenes deben contar con un texto alternativo descriptivo de al menos 10 caracteres
          y sin prefijos redundantes como «foto» o «imagen».
        </p>

<?php if (empty($anunciosDisponibles)): ?>
        <p>No tienes anuncios disponibles en la base de datos a los que añadir fotografías.</p>
        <p><a class="btn-primary" href="crear-anuncio.php">Crear anuncio</a></p>
<?php else: ?>
        <form action="anadir-foto-respuesta.php" method="post" enctype="multipart/form-data" novalidate>
<?php if ($anuncioPreseleccionado !== null): ?>
          <input type="hidden" name="preseleccionado" value="1" />
<?php endif; ?>
<?php if (!empty($mensajesErrorFoto)): ?>
          <div class="resumen-errores" role="alert">
            <p class="resumen-errores-titulo">Por favor, corrige los siguientes errores detectados:</p>
            <ul>
<?php foreach ($mensajesErrorFoto as $msg): ?>
              <li><?= e($msg) ?></li>
<?php endforeach; ?>
            </ul>
          </div>
<?php endif; ?>

          <fieldset>
            <legend>Datos de la fotografía</legend>

            <p>
              <label for="anuncio" class="<?= $errAnuncio !== '' ? 'etiqueta-error' : '' ?>">Anuncio al que se añade la foto (*):</label>
<?php if ($anuncioPreseleccionado !== null): ?>
              <select id="anuncio" name="anuncio_vista" disabled aria-readonly="true">
<?php foreach ($anunciosDisponibles as $id => $titulo): ?>
                <option value="<?= $id ?>" <?= $id === $anuncioPreseleccionado ? 'selected' : '' ?>>
                  <?= e($titulo) ?>
                </option>
<?php endforeach; ?>
              </select>
              <input type="hidden" name="anuncio" value="<?= $anuncioPreseleccionado ?>" />
              <small>Anuncio seleccionado automáticamente desde la página anterior (no modificable).</small>
<?php else: ?>
              <select id="anuncio" name="anuncio" class="<?= $errAnuncio !== '' ? 'campo-error' : '' ?>">
                <option value="">Selecciona un anuncio</option>
<?php foreach ($anunciosDisponibles as $id => $titulo): ?>
                <option value="<?= $id ?>" <?= $anuncioSeleccionadoForm === (string) $id ? 'selected' : '' ?>><?= e($titulo) ?></option>
<?php endforeach; ?>
              </select>
<?php endif; ?>
<?php if ($errAnuncio !== ''): ?>
              <span class="mensaje-error" role="alert"><?= e($errAnuncio) ?></span>
<?php endif; ?>
            </p>

            <p>
              <label for="titulo_foto" class="<?= $errTituloFoto !== '' ? 'etiqueta-error' : '' ?>">Título de la foto (*):</label>
              <input
                type="text"
                id="titulo_foto"
                name="titulo_foto"
                value="<?= e($tituloFotoPrevio) ?>"
                placeholder="Ej. Salón principal con luz natural"
                class="<?= $errTituloFoto !== '' ? 'campo-error' : '' ?>"
              />
<?php if ($errTituloFoto !== ''): ?>
              <span class="mensaje-error" role="alert"><?= e($errTituloFoto) ?></span>
<?php endif; ?>
            </p>

            <p>
              <label for="texto_alternativo" class="<?= $errAltFoto !== '' ? 'etiqueta-error' : '' ?>">Texto alternativo (*):</label>
              <input
                type="text"
                id="texto_alternativo"
                name="texto_alternativo"
                value="<?= e($altFotoPrevio) ?>"
                placeholder="Describe detalladamente la imagen (mínimo 10 caracteres)"
                class="<?= $errAltFoto !== '' ? 'campo-error' : '' ?>"
              />
              <small>Obligatorio (mínimo 10 caracteres y no puede empezar por «foto», «imagen» o «texto»).</small>
<?php if ($errAltFoto !== ''): ?>
              <span class="mensaje-error" role="alert"><?= e($errAltFoto) ?></span>
<?php endif; ?>
            </p>

            <p>
              <label for="foto" class="<?= $errFicheroFoto !== '' ? 'etiqueta-error' : '' ?>">Archivo de imagen (*):</label>
              <input
                type="file"
                id="foto"
                name="foto"
                accept="image/*"
                class="<?= $errFicheroFoto !== '' ? 'campo-error' : '' ?>"
              />
              <small>En esta práctica el fichero no se guarda físicamente en disco (se registra su ruta en la BD).</small>
<?php if ($errFicheroFoto !== ''): ?>
              <span class="mensaje-error" role="alert"><?= e($errFicheroFoto) ?></span>
<?php endif; ?>
            </p>

            <p>
              <button type="submit">Añadir foto</button>
              <a class="btn-primary" href="mis-anuncios.php">Cancelar y volver a Mis anuncios</a>
            </p>
          </fieldset>
        </form>
<?php endif; ?>
      </section>
<?php
require_once __DIR__ . '/includes/pie.php';
?>
