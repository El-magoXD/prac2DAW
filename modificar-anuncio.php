<?php
/**
 * Práctica 10 - Página "Modificar anuncio" (modificar-anuncio.php - parte privada).
 * Muestra el formulario común includes/formulario_anuncio.php precargado con los datos actuales
 * del anuncio seleccionado, verificando que pertenezca al usuario autenticado.
 */
require_once __DIR__ . '/includes/funciones.php';
exigirAutenticacion();

$idRaw = $_GET['id'] ?? '';
$idAnuncio = (is_string($idRaw) && ctype_digit($idRaw) && (int) $idRaw > 0) ? (int) $idRaw : 0;
$anuncio = ($idAnuncio > 0) ? obtenerDatosAnuncioPorId($idAnuncio) : null;
$idUsuarioActual = obtenerIdUsuarioActual();
$esPropietario = ($anuncio !== null && (int) $anuncio['id_usuario'] === $idUsuarioActual);

$tituloPagina = $esPropietario
    ? 'Modificar anuncio: ' . $anuncio['titulo'] . ' | PI - Pisos e Inmuebles'
    : 'Modificar anuncio | PI - Pisos e Inmuebles';
$esPaginaPrivada = true;

require_once __DIR__ . '/includes/cabecera.php';
require_once __DIR__ . '/includes/inicio.php';
?>
<?php if ($anuncio === null || !$esPropietario): ?>
      <section class="conBorde">
        <h2>Anuncio no disponible</h2>
        <p>
          <?= $anuncio === null
              ? 'El identificador de anuncio indicado no existe en la base de datos.'
              : 'No tienes permiso para modificar un anuncio que pertenece a otro usuario.' ?>
        </p>
        <p><a class="btn-primary" href="mis-anuncios.php">Volver a Mis anuncios</a></p>
      </section>
<?php else: ?>
<?php
    $flashModificar = obtenerFlash('modificar_anuncio_error', []);
    if (!empty($flashModificar)) {
        $valoresAnuncio = [
            'tipo_anuncio'       => $flashModificar['tipo_anuncio'] ?? (string) $anuncio['id_tipo_anuncio'],
            'tipo_vivienda'      => $flashModificar['tipo_vivienda'] ?? (string) $anuncio['id_tipo_vivienda'],
            'titulo'             => $flashModificar['titulo'] ?? $anuncio['titulo'],
            'precio'             => $flashModificar['precio'] ?? (string) $anuncio['precio_numero'],
            'ciudad'             => $flashModificar['ciudad'] ?? $anuncio['ciudad'],
            'pais'               => $flashModificar['pais'] ?? (string) $anuncio['id_pais'],
            'texto'              => $flashModificar['texto'] ?? $anuncio['texto'],
            'foto_actual'        => $anuncio['foto_principal'],
            'alt_foto_principal' => $flashModificar['alt_foto_principal'] ?? $anuncio['alt_foto_principal'],
            'superficie'         => $flashModificar['superficie'] ?? (string) $anuncio['superficie_numero'],
            'habitaciones'       => $flashModificar['habitaciones'] ?? (string) $anuncio['caracteristicas']['habitaciones'],
            'banos'              => $flashModificar['banos'] ?? (string) $anuncio['caracteristicas']['banos'],
            'planta'             => $flashModificar['planta'] ?? (string) $anuncio['planta_numero'],
            'anio_construccion'  => $flashModificar['anio_construccion'] ?? (string) $anuncio['caracteristicas']['anio_construccion'],
        ];
        $erroresAnuncio = $flashModificar;
    } else {
        $valoresAnuncio = [
            'tipo_anuncio'       => (string) $anuncio['id_tipo_anuncio'],
            'tipo_vivienda'      => (string) $anuncio['id_tipo_vivienda'],
            'titulo'             => $anuncio['titulo'],
            'precio'             => (string) $anuncio['precio_numero'],
            'ciudad'             => $anuncio['ciudad'],
            'pais'               => (string) $anuncio['id_pais'],
            'texto'              => $anuncio['texto'],
            'foto_actual'        => $anuncio['foto_principal'],
            'alt_foto_principal' => $anuncio['alt_foto_principal'],
            'superficie'         => (string) $anuncio['superficie_numero'],
            'habitaciones'       => (string) $anuncio['caracteristicas']['habitaciones'],
            'banos'              => (string) $anuncio['caracteristicas']['banos'],
            'planta'             => (string) $anuncio['planta_numero'],
            'anio_construccion'  => (string) $anuncio['caracteristicas']['anio_construccion'],
        ];
        $erroresAnuncio = [];
    }

    $modoFormularioAnuncio = 'modificar';
    $accionFormularioAnuncio = 'modificar-anuncio-respuesta.php';
    $idAnuncioEditar = $idAnuncio;
?>
      <section>
        <h2>Modificar anuncio</h2>
        <p>Actualiza los datos del anuncio seleccionado y pulsa «Guardar cambios»:</p>

<?php
    require __DIR__ . '/includes/formulario_anuncio.php';
?>
      </section>
<?php endif; ?>
<?php
require_once __DIR__ . '/includes/pie.php';
?>
