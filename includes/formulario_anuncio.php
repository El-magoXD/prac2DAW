<?php
/**
 * Práctica 10 - Formulario reutilizable para "Crear anuncio" y "Modificar anuncio".
 * Las validaciones HTML/JS están desactivadas (novalidate) para comprobar las validaciones de PHP.
 */
$modoAnuncioActual = $modoFormularioAnuncio ?? 'crear';
$esModificarAnuncio = ($modoAnuncioActual === 'modificar');
$accionAnuncio = $accionFormularioAnuncio ?? ($esModificarAnuncio ? 'modificar-anuncio-respuesta.php' : 'crear-anuncio-respuesta.php');

$tipoAnuncioSeleccionado = (string) ($valoresAnuncio['tipo_anuncio'] ?? '');
$tipoViviendaSeleccionado = (string) ($valoresAnuncio['tipo_vivienda'] ?? '');
$tituloPrevio = (string) ($valoresAnuncio['titulo'] ?? '');
$precioPrevio = (string) ($valoresAnuncio['precio'] ?? '');
$ciudadPrevio = (string) ($valoresAnuncio['ciudad'] ?? '');
$paisSeleccionado = (string) ($valoresAnuncio['pais'] ?? '');
$textoPrevio = (string) ($valoresAnuncio['texto'] ?? '');
$fotoActualAnuncio = (string) ($valoresAnuncio['foto_actual'] ?? '');
$altPrevio = (string) ($valoresAnuncio['alt_foto_principal'] ?? '');
$superficiePrevio = (string) ($valoresAnuncio['superficie'] ?? '');
$habitacionesPrevio = (string) ($valoresAnuncio['habitaciones'] ?? '');
$banosPrevio = (string) ($valoresAnuncio['banos'] ?? '');
$plantaPrevio = (string) ($valoresAnuncio['planta'] ?? '');
$anioPrevio = (string) ($valoresAnuncio['anio_construccion'] ?? '');

$errTipoAnuncio = $erroresAnuncio['err_tipo_anuncio'] ?? '';
$errTipoVivienda = $erroresAnuncio['err_tipo_vivienda'] ?? '';
$errTitulo = $erroresAnuncio['err_titulo'] ?? '';
$errPrecio = $erroresAnuncio['err_precio'] ?? '';
$errCiudad = $erroresAnuncio['err_ciudad'] ?? '';
$errPais = $erroresAnuncio['err_pais'] ?? '';
$errTexto = $erroresAnuncio['err_texto'] ?? '';
$errFotoPrincipal = $erroresAnuncio['err_foto_principal'] ?? '';
$errAltPrincipal = $erroresAnuncio['err_alt_principal'] ?? '';
$errSuperficie = $erroresAnuncio['err_superficie'] ?? '';
$errHabitaciones = $erroresAnuncio['err_habitaciones'] ?? '';
$errBanos = $erroresAnuncio['err_banos'] ?? '';
$errPlanta = $erroresAnuncio['err_planta'] ?? '';
$errAnio = $erroresAnuncio['err_anio'] ?? '';
$mensajesErrorAnuncio = $erroresAnuncio['mensajes'] ?? [];
?>
        <form action="<?= e($accionAnuncio) ?>" method="post" enctype="multipart/form-data" novalidate>
<?php if ($esModificarAnuncio): ?>
          <input type="hidden" name="id_anuncio" value="<?= (int) ($idAnuncioEditar ?? 0) ?>" />
<?php endif; ?>
<?php if (!empty($mensajesErrorAnuncio)): ?>
          <div class="resumen-errores" role="alert">
            <p class="resumen-errores-titulo">Por favor, corrige los siguientes errores detectados:</p>
            <ul>
<?php foreach ($mensajesErrorAnuncio as $msg): ?>
              <li><?= e($msg) ?></li>
<?php endforeach; ?>
            </ul>
          </div>
<?php endif; ?>

          <fieldset>
            <legend>Datos generales del anuncio</legend>

<?php
$esFormularioCrearAnuncio = true;
require __DIR__ . '/campos_busqueda_anuncio.php';
?>
<?php if ($errTipoAnuncio !== ''): ?>
            <span class="mensaje-error" role="alert"><?= e($errTipoAnuncio) ?></span>
<?php endif; ?>
<?php if ($errTipoVivienda !== ''): ?>
            <span class="mensaje-error" role="alert"><?= e($errTipoVivienda) ?></span>
<?php endif; ?>

            <p>
              <label for="titulo" class="<?= $errTitulo !== '' ? 'etiqueta-error' : '' ?>">Título del anuncio (*):</label>
              <input
                type="text"
                id="titulo"
                name="titulo"
                value="<?= e($tituloPrevio) ?>"
                placeholder="Ej. Piso luminoso en Alicante"
                class="<?= $errTitulo !== '' ? 'campo-error' : '' ?>"
              />
<?php if ($errTitulo !== ''): ?>
              <span class="mensaje-error" role="alert"><?= e($errTitulo) ?></span>
<?php endif; ?>
            </p>

            <p>
              <label for="precio" class="<?= $errPrecio !== '' ? 'etiqueta-error' : '' ?>">Precio (€) (*):</label>
              <input
                type="text"
                id="precio"
                name="precio"
                value="<?= e($precioPrevio) ?>"
                placeholder="Ej. 185000"
                class="<?= $errPrecio !== '' ? 'campo-error' : '' ?>"
              />
<?php if ($errPrecio !== ''): ?>
              <span class="mensaje-error" role="alert"><?= e($errPrecio) ?></span>
<?php endif; ?>
            </p>

            <p>
              <label for="ciudad" class="<?= $errCiudad !== '' ? 'etiqueta-error' : '' ?>">Ciudad (*):</label>
              <input
                type="text"
                id="ciudad"
                name="ciudad"
                value="<?= e($ciudadPrevio) ?>"
                placeholder="Ej. Alicante"
                class="<?= $errCiudad !== '' ? 'campo-error' : '' ?>"
              />
<?php if ($errCiudad !== ''): ?>
              <span class="mensaje-error" role="alert"><?= e($errCiudad) ?></span>
<?php endif; ?>
            </p>

            <p>
              <label for="pais" class="<?= $errPais !== '' ? 'etiqueta-error' : '' ?>">País (*):</label>
<?php
$textoOpcionVaciaPais = 'Selecciona un país';
$paisObligatorio = true;
require __DIR__ . '/select_paises.php';
?>
<?php if ($errPais !== ''): ?>
              <span class="mensaje-error" role="alert"><?= e($errPais) ?></span>
<?php endif; ?>
            </p>

            <p>
              <label for="texto" class="<?= $errTexto !== '' ? 'etiqueta-error' : '' ?>">Texto descriptivo (*):</label>
              <textarea
                id="texto"
                name="texto"
                rows="6"
                placeholder="Describe con detalle el inmueble, su estado y ubicación..."
                class="<?= $errTexto !== '' ? 'campo-error' : '' ?>"
              ><?= e($textoPrevio) ?></textarea>
<?php if ($errTexto !== ''): ?>
              <span class="mensaje-error" role="alert"><?= e($errTexto) ?></span>
<?php endif; ?>
            </p>

<?php if ($esModificarAnuncio && $fotoActualAnuncio !== ''): ?>
            <p>
              <strong>Foto principal actual:</strong><br />
              <img src="<?= e($fotoActualAnuncio) ?>" width="220" alt="<?= e($altPrevio !== '' ? $altPrevio : $tituloPrevio) ?>" />
            </p>
<?php endif; ?>

            <p>
              <label for="foto_principal" class="<?= $errFotoPrincipal !== '' ? 'etiqueta-error' : '' ?>">Foto principal:</label>
              <input
                type="file"
                id="foto_principal"
                name="foto_principal"
                accept="image/*"
              />
              <small><?= $esModificarAnuncio ? 'Déjalo vacío para mantener la foto principal actual.' : 'Si no seleccionas ninguna, se usará la imagen por defecto.' ?></small>
<?php if ($errFotoPrincipal !== ''): ?>
              <span class="mensaje-error" role="alert"><?= e($errFotoPrincipal) ?></span>
<?php endif; ?>
            </p>

            <p>
              <label for="alt_foto_principal" class="<?= $errAltPrincipal !== '' ? 'etiqueta-error' : '' ?>">Texto alternativo de la foto principal (*):</label>
              <input
                type="text"
                id="alt_foto_principal"
                name="alt_foto_principal"
                value="<?= e($altPrevio) ?>"
                placeholder="Descripción de la foto principal (mínimo 10 caracteres)"
                class="<?= $errAltPrincipal !== '' ? 'campo-error' : '' ?>"
              />
              <small>Mínimo 10 caracteres y no debe empezar por "foto", "imagen" o "texto".</small>
<?php if ($errAltPrincipal !== ''): ?>
              <span class="mensaje-error" role="alert"><?= e($errAltPrincipal) ?></span>
<?php endif; ?>
            </p>
          </fieldset>

          <fieldset>
            <legend>Características de la vivienda</legend>

            <p>
              <label for="superficie" class="<?= $errSuperficie !== '' ? 'etiqueta-error' : '' ?>">Superficie (m²) (*):</label>
              <input
                type="text"
                id="superficie"
                name="superficie"
                value="<?= e($superficiePrevio) ?>"
                placeholder="Ej. 90"
                class="<?= $errSuperficie !== '' ? 'campo-error' : '' ?>"
              />
<?php if ($errSuperficie !== ''): ?>
              <span class="mensaje-error" role="alert"><?= e($errSuperficie) ?></span>
<?php endif; ?>
            </p>

            <p>
              <label for="habitaciones" class="<?= $errHabitaciones !== '' ? 'etiqueta-error' : '' ?>">Número de habitaciones (*):</label>
              <input
                type="text"
                id="habitaciones"
                name="habitaciones"
                value="<?= e($habitacionesPrevio) ?>"
                placeholder="Ej. 3"
                class="<?= $errHabitaciones !== '' ? 'campo-error' : '' ?>"
              />
<?php if ($errHabitaciones !== ''): ?>
              <span class="mensaje-error" role="alert"><?= e($errHabitaciones) ?></span>
<?php endif; ?>
            </p>

            <p>
              <label for="banos" class="<?= $errBanos !== '' ? 'etiqueta-error' : '' ?>">Número de baños (*):</label>
              <input
                type="text"
                id="banos"
                name="banos"
                value="<?= e($banosPrevio) ?>"
                placeholder="Ej. 2"
                class="<?= $errBanos !== '' ? 'campo-error' : '' ?>"
              />
<?php if ($errBanos !== ''): ?>
              <span class="mensaje-error" role="alert"><?= e($errBanos) ?></span>
<?php endif; ?>
            </p>

            <p>
              <label for="planta" class="<?= $errPlanta !== '' ? 'etiqueta-error' : '' ?>">Planta (*):</label>
              <input
                type="text"
                id="planta"
                name="planta"
                value="<?= e($plantaPrevio) ?>"
                placeholder="Ej. 4 (0 para Bajo, -1 para sótano)"
                class="<?= $errPlanta !== '' ? 'campo-error' : '' ?>"
              />
<?php if ($errPlanta !== ''): ?>
              <span class="mensaje-error" role="alert"><?= e($errPlanta) ?></span>
<?php endif; ?>
            </p>

            <p>
              <label for="anio_construccion" class="<?= $errAnio !== '' ? 'etiqueta-error' : '' ?>">Año de construcción (*):</label>
              <input
                type="text"
                id="anio_construccion"
                name="anio_construccion"
                value="<?= e($anioPrevio) ?>"
                placeholder="Ej. 2010"
                class="<?= $errAnio !== '' ? 'campo-error' : '' ?>"
              />
<?php if ($errAnio !== ''): ?>
              <span class="mensaje-error" role="alert"><?= e($errAnio) ?></span>
<?php endif; ?>
            </p>
          </fieldset>

          <p>
            <button type="submit"><?= $esModificarAnuncio ? 'Guardar cambios' : 'Publicar anuncio' ?></button>
            <button type="reset">Limpiar formulario</button>
<?php if ($esModificarAnuncio): ?>
            <a class="btn-primary" href="ver-anuncio.php?id=<?= (int) ($idAnuncioEditar ?? 0) ?>">Cancelar y volver al anuncio</a>
<?php else: ?>
            <a class="btn-primary" href="mis-anuncios.php">Volver a Mis anuncios</a>
<?php endif; ?>
          </p>
        </form>
