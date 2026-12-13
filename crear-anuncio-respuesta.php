<?php
/**
 * Práctica 10 - Respuesta Página "Crear anuncio" (crear-anuncio-respuesta.php - parte privada).
 * Valida los datos mediante includes/validar_anuncio.php, inserta el anuncio en la tabla Anuncios
 * e invita al usuario a añadir su primera fotografía en el anuncio recién creado.
 */
require_once __DIR__ . '/includes/funciones.php';
require_once __DIR__ . '/includes/validar_anuncio.php';
exigirAutenticacion();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirigir('crear-anuncio.php');
}

$datos = $_POST;
$resultado = validarDatosAnuncio($datos, $_FILES, 'crear', null);
$errores = $resultado['errores'];
$datosLimpios = $resultado['datos'];

if (!empty($errores['mensajes'])) {
    establecerFlash('crear_anuncio_error', array_merge($errores, [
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
    redirigir('crear-anuncio.php');
}

$idUsuario = obtenerIdUsuarioActual();
$insercion = ejecutarSentenciaModificacion(
    'INSERT INTO Anuncios (TAnuncio, TVivienda, FPrincipal, Alternativo, Titulo, Precio, Texto, Ciudad, Pais, Superficie, NHabitaciones, NBanyos, Planta, Anyo, Usuario) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
    'iisssdssidiiiii',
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
        $idUsuario,
    ]
);

if (!$insercion['ok'] || (int) $insercion['insert_id'] <= 0) {
    establecerFlash('crear_anuncio_error', array_merge($datos, [
        'mensajes' => ['No se pudo insertar el anuncio en la base de datos. Inténtalo de nuevo.'],
    ]));
    redirigir('crear-anuncio.php');
}

$nuevoIdAnuncio = (int) $insercion['insert_id'];
$anuncioCreado = obtenerDatosAnuncioPorId($nuevoIdAnuncio);

$tituloPagina = 'Anuncio creado | PI - Pisos e Inmuebles';
$esPaginaPrivada = true;

require_once __DIR__ . '/includes/cabecera.php';
require_once __DIR__ . '/includes/inicio.php';
?>
      <section class="conBorde">
        <h2>Inserción realizada: tu nuevo anuncio se ha publicado</h2>
        <p>El anuncio ha quedado guardado correctamente en la base de datos.</p>

<?php if ($anuncioCreado !== null): ?>
        <fieldset>
          <legend>Datos del nuevo anuncio (ID #<?= $nuevoIdAnuncio ?>)</legend>
          <p><strong>Título:</strong> <?= e($anuncioCreado['titulo']) ?></p>
          <p><strong>Tipo de anuncio / vivienda:</strong> <?= e($anuncioCreado['tipo_anuncio']) ?> — <?= e($anuncioCreado['tipo_vivienda']) ?></p>
          <p><strong>Texto:</strong> <?= e($anuncioCreado['texto']) ?></p>
          <p><strong>Ciudad / País:</strong> <?= e($anuncioCreado['ciudad']) ?> (<?= e($anuncioCreado['pais']) ?>)</p>
          <p><strong>Precio:</strong> <?= e($anuncioCreado['precio']) ?></p>
        </fieldset>
<?php endif; ?>

        <p>
          <strong>¿Quieres completar tu anuncio con más imágenes?</strong>
          Te invitamos a introducir ahora su primera fotografía adicional:
        </p>
        <p>
          <a class="btn-accent" href="anadir-foto.php?anuncio=<?= $nuevoIdAnuncio ?>">
            <i class="fa-solid fa-camera" aria-hidden="true"></i> Añadir primera fotografía a este anuncio
          </a>
          <a class="btn-primary" href="ver-anuncio.php?id=<?= $nuevoIdAnuncio ?>">Ver anuncio</a>
          <a class="btn-primary" href="mis-anuncios.php">Ir a Mis anuncios</a>
        </p>
      </section>
<?php
require_once __DIR__ . '/includes/pie.php';
?>
