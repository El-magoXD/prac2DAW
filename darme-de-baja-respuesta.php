<?php
/**
 * Práctica 10 - Respuesta Página "Darme de baja" (darme-de-baja-respuesta.php - parte privada).
 * Valida la contraseña actual del usuario, elimina el usuario y todos sus datos asociados en la BD
 * (sin borrar ficheros físicos en esta práctica) y cierra su sesión y cookies.
 */
require_once __DIR__ . '/includes/funciones.php';
exigirAutenticacion();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirigir('darme-de-baja.php');
}

$idUsuario = obtenerIdUsuarioActual();
$usuarioBD = obtenerUsuarioPorId($idUsuario);
if ($usuarioBD === null) {
    establecerFlash('error_acceso', 'No se ha encontrado la cuenta de usuario.');
    redirigir('aviso.php');
}

$passwordActual = (string) ($_POST['password_actual'] ?? '');
if ($passwordActual === '') {
    establecerFlash('baja_error', 'Debes introducir tu contraseña actual para confirmar la baja.');
    redirigir('darme-de-baja.php');
}

$claveAlmacenada = (string) $usuarioBD['Clave'];
$claveCorrecta = password_verify($passwordActual, $claveAlmacenada) || hash_equals($claveAlmacenada, $passwordActual);
if (!$claveCorrecta) {
    establecerFlash('baja_error', 'La contraseña actual introducida no es correcta.');
    redirigir('darme-de-baja.php');
}

$nombreUsuarioBorrado = (string) $usuarioBD['NomUsuario'];

if (!eliminarUsuarioCompletoBD($idUsuario)) {
    establecerFlash('baja_error', 'No se pudo completar la eliminación de la cuenta en la base de datos.');
    redirigir('darme-de-baja.php');
}

// Cerrar sesión y borrar cookies asociadas antes de mostrar la cabecera pública
borrarCookiesRecordar();
borrarCookieSegura('ultimos_anuncios');
$_SESSION = [];
borrarCookieSegura(session_name());
session_destroy();

$tituloPagina = 'Baja realizada | PI - Pisos e Inmuebles';
$esPaginaPrivada = false;

require_once __DIR__ . '/includes/cabecera.php';
require_once __DIR__ . '/includes/inicio.php';
?>
      <section class="conBorde">
        <h2>Borrado realizado</h2>
        <p>
          La cuenta de usuario <strong><?= e($nombreUsuarioBorrado) ?></strong> y todos sus datos asociados
          (anuncios, fotografías registradas en la base de datos, solicitudes y mensajes) han sido eliminados correctamente.
        </p>
        <p>
          <a class="btn-primary" href="index.php">Volver a la página principal</a>
        </p>
      </section>
<?php
require_once __DIR__ . '/includes/pie.php';
?>
