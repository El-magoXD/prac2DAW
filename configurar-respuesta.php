<?php
/**
 * Práctica 10 - Respuesta Página "Configurar" (configurar-respuesta.php - parte privada).
 * Guarda el estilo elegido por el usuario en la BD y actualiza la sesión ANTES de cargar
 * cabecera.php para que la página de confirmación ya se muestre con el nuevo estilo.
 */
require_once __DIR__ . '/includes/funciones.php';
exigirAutenticacion();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirigir('configurar.php');
}

$idEstiloRaw = trim((string) ($_POST['estilo'] ?? ''));
$idEstilo = filter_var($idEstiloRaw, FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1],
]);

if ($idEstilo === false) {
    establecerFlash('configurar_error', 'Debes seleccionar un estilo válido de la lista.');
    redirigir('configurar.php');
}

$estiloBD = obtenerEstiloPorId((int) $idEstilo);
if ($estiloBD === null) {
    establecerFlash('configurar_error', 'El estilo seleccionado no existe en la base de datos.');
    redirigir('configurar.php');
}

$idUsuario = obtenerIdUsuarioActual();
$actualizacion = ejecutarSentenciaModificacion(
    'UPDATE Usuarios SET Estilo = ? WHERE IdUsuario = ?',
    'ii',
    [(int) $estiloBD['IdEstilo'], $idUsuario]
);

if (!$actualizacion['ok']) {
    establecerFlash('configurar_error', 'No se pudo guardar el nuevo estilo en la base de datos.');
    redirigir('configurar.php');
}

// Actualizar la sesión antes de incluir cabecera.php para aplicar el nuevo estilo en esta misma respuesta
$_SESSION['estilo'] = (string) $estiloBD['Fichero'];
$_SESSION['titulo_estilo'] = (string) $estiloBD['Nombre'];

$tituloPagina = 'Configuración modificada | PI - Pisos e Inmuebles';
$esPaginaPrivada = true;

require_once __DIR__ . '/includes/cabecera.php';
require_once __DIR__ . '/includes/inicio.php';
?>
      <section class="conBorde">
        <h2>Configuración modificada</h2>
        <p>
          Se ha guardado correctamente tu estilo visual preferido en la base de datos.
          Esta misma página ya se muestra aplicando el nuevo estilo seleccionado:
        </p>

        <ul>
          <li><strong>Estilo seleccionado:</strong> <span class="badge"><?= e($estiloBD['Nombre']) ?></span></li>
          <li><strong>Descripción:</strong> <?= e($estiloBD['Descripcion']) ?></li>
          <li><strong>Hoja de estilos aplicada:</strong> <code><?= e($estiloBD['Fichero']) ?></code></li>
        </ul>

        <p>
          <a class="btn-primary" href="configurar.php">Volver a Configurar</a>
          <a class="btn-primary" href="index-reg.php">Volver al menú de usuario</a>
        </p>
      </section>
<?php
require_once __DIR__ . '/includes/pie.php';
?>
