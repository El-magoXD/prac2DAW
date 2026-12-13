<?php
/**
 * Práctica 10 - Respuesta Página "Modificar anuncio" (modificar-anuncio-respuesta.php - parte privada).
 * Valida los datos mediante includes/validar_anuncio.php y actualiza el anuncio en Anuncios mediante UPDATE.
 */
require_once __DIR__ . '/includes/funciones.php';
require_once __DIR__ . '/includes/validar_anuncio.php';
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
$anuncioActual = obtenerDatosAnuncioPorId($idAnuncio);
$idUsuario = obtenerIdUsuarioActual();

if ($anuncioActual === null || (int) $anuncioActual['id_usuario'] !== $idUsuario) {
    establecerFlash('error_acceso', 'No tienes permiso para modificar el anuncio solicitado.');
    redirigir('mis-anuncios.php');
}

$datos = $_POST;
$resultado = validarDatosAnuncio($datos, $_FILES, 'modificar', $anuncioActual);
$errores = $resultado['errores'];
$datosLimpios = $resultado['datos'];

if (!empty($errores['mensajes'])) {
    establecerFlash('modificar_anuncio_error', array_merge($errores, [
        'tipo_anuncio'       => (string) ($datos['tipo_anuncio'] ?? ''),
        'tipo_vivienda'      => (string) ($datos['tipo_vivienda'] ?? ''),
        'titulo'             => (string) ($datos['titulo'] ?? ''),
        'precio'             => (string) ($datos['precio'] ?? ''),
        'ciudad'             => (string) ($datos['ciudad'] ?? ''),
        'pais'               => (string) ($datos['pais'] ?? ''),
        'texto'              => (string) ($datos['texto'] ?? ''),
        'alt_foto_principal' => (string) ($datos['alt_foto_principal'] ?? ''),
        'superficie'         => (string) ($datos['superficie'] ?? ''),
        'habitaciones'       => (string) ($datos['habitaciones'] ?? ''),
        'banos'              => (string) ($datos['banos'] ?? ''),
        'planta'             => (string) ($datos['planta'] ?? ''),
        'anio_construccion'  => (string) ($datos['anio_construccion'] ?? ''),
    ]));
    redirigir('modificar-anuncio.php?id=' . $idAnuncio);
}

$actualizacion = ejecutarSentenciaModificacion(
    'UPDATE Anuncios
     SET TAnuncio = ?, TVivienda = ?, FPrincipal = ?, Alternativo = ?, Titulo = ?,
         Precio = ?, Texto = ?, Ciudad = ?, Pais = ?, Superficie = ?,
         NHabitaciones = ?, NBanyos = ?, Planta = ?, Anyo = ?
     WHERE IdAnuncio = ? AND Usuario = ?',
    'iisssdssidiiiiii',
    [
        $datosLimpios['tipo_anuncio'],
        $datosLimpios['tipo_vivienda'],
        $datosLimpios['foto_principal'],
        $datosLimpios['alt_foto_principal'],
        $datosLimpios['titulo'],
        $datosLimpios['precio'],
        $datosLimpios['texto'],
        $datosLimpios['ciudad'],
        $datosLimpios['pais'],
        $datosLimpios['superficie'],
        $datosLimpios['habitaciones'],
        $datosLimpios['banos'],
        $datosLimpios['planta'],
        $datosLimpios['anio_construccion'],
        $idAnuncio,
        $idUsuario,
    ]
);

if (!$actualizacion['ok']) {
    establecerFlash('modificar_anuncio_error', array_merge($datos, [
        'mensajes' => ['No se pudieron guardar los cambios del anuncio en la base de datos.'],
    ]));
    redirigir('modificar-anuncio.php?id=' . $idAnuncio);
}

$anuncioActualizado = obtenerDatosAnuncioPorId($idAnuncio);

$tituloPagina = 'Anuncio modificado | PI - Pisos e Inmuebles';
$esPaginaPrivada = true;

require_once __DIR__ . '/includes/cabecera.php';
require_once __DIR__ . '/includes/inicio.php';
?>
      <section class="conBorde">
        <h2>Modificación realizada</h2>
        <p>Tu anuncio se ha actualizado correctamente en la base de datos:</p>

<?php if ($anuncioActualizado !== null): ?>
        <fieldset>
          <legend>Datos actuales del anuncio</legend>
          <p><strong>Título:</strong> <?= e($anuncioActualizado['titulo']) ?></p>
          <p><strong>Tipo de anuncio / vivienda:</strong> <?= e($anuncioActualizado['tipo_anuncio']) ?> — <?= e($anuncioActualizado['tipo_vivienda']) ?></p>
          <p><strong>Texto:</strong> <?= e($anuncioActualizado['texto']) ?></p>
          <p><strong>Ciudad / País:</strong> <?= e($anuncioActualizado['ciudad']) ?> (<?= e($anuncioActualizado['pais']) ?>)</p>
          <p><strong>Precio:</strong> <?= e($anuncioActualizado['precio']) ?></p>
          <p><strong>Superficie:</strong> <?= e($anuncioActualizado['caracteristicas']['superficie']) ?></p>
        </fieldset>
<?php endif; ?>

        <p>
          <a class="btn-primary" href="ver-anuncio.php?id=<?= $idAnuncio ?>">Ver anuncio</a>
          <a class="btn-primary" href="modificar-anuncio.php?id=<?= $idAnuncio ?>">Seguir editando</a>
          <a class="btn-primary" href="mis-anuncios.php">Volver a Mis anuncios</a>
        </p>
      </section>
<?php
require_once __DIR__ . '/includes/pie.php';
?>
