<?php
/**
 * Práctica 10 - Respuesta Página "Mis datos" (mis-datos-respuesta.php - parte privada).
 * Valida los datos mediante includes/validar_usuario.php, verifica la contraseña actual
 * y actualiza la fila del usuario en la tabla Usuarios mediante sentencia preparada UPDATE.
 */
require_once __DIR__ . '/includes/funciones.php';
require_once __DIR__ . '/includes/validar_usuario.php';
exigirAutenticacion();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirigir('mis-datos.php');
}

$idUsuario = obtenerIdUsuarioActual();
$usuarioBD = obtenerUsuarioPorId($idUsuario);
if ($usuarioBD === null) {
    establecerFlash('error_acceso', 'No se pudo localizar tu cuenta de usuario en la base de datos.');
    redirigir('aviso.php');
}

$datos = $_POST;
$resultado = validarDatosUsuario($datos, $_FILES, 'mis_datos', $usuarioBD);
$errores = $resultado['errores'];
$datosLimpios = $resultado['datos'];

if (!empty($errores['mensajes'])) {
    establecerFlash('mis_datos_error', [
        'usuario'             => (string) ($datos['usuario'] ?? ''),
        'email'               => (string) ($datos['email'] ?? ''),
        'sexo'                => (string) ($datos['sexo'] ?? ''),
        'fecha-nacimiento'    => (string) ($datos['fecha-nacimiento'] ?? ''),
        'ciudad'              => (string) ($datos['ciudad'] ?? ''),
        'pais'                => (string) ($datos['pais'] ?? ''),
        'err_usuario'         => $errores['err_usuario'],
        'err_password'        => $errores['err_password'],
        'err_password2'       => $errores['err_password2'],
        'err_password_actual' => $errores['err_password_actual'],
        'err_email'           => $errores['err_email'],
        'err_sexo'            => $errores['err_sexo'],
        'err_fecha'           => $errores['err_fecha'],
        'err_ciudad'          => $errores['err_ciudad'],
        'err_pais'            => $errores['err_pais'],
        'err_foto'            => $errores['err_foto'],
        'mensajes'            => $errores['mensajes'],
    ]);
    redirigir('mis-datos.php');
}

$claveFinal = $datosLimpios['cambiar_password']
    ? password_hash($datosLimpios['password'], PASSWORD_DEFAULT)
    : (string) $usuarioBD['Clave'];

$fotoFinal = ($datosLimpios['foto'] !== null)
    ? $datosLimpios['foto']
    : ($usuarioBD['Foto'] ?? null);

$actualizacion = ejecutarSentenciaModificacion(
    'UPDATE Usuarios SET NomUsuario = ?, Clave = ?, Email = ?, Sexo = ?, FNacimiento = ?, Ciudad = ?, Pais = ?, Foto = ? WHERE IdUsuario = ?',
    'sssissisi',
    [
        $datosLimpios['usuario'],
        $claveFinal,
        $datosLimpios['email'],
        $datosLimpios['sexo'],
        $datosLimpios['fecha_sql'],
        $datosLimpios['ciudad'],
        $datosLimpios['pais'],
        $fotoFinal,
        $idUsuario,
    ]
);

if (!$actualizacion['ok']) {
    $msgErrorBD = ((int) $actualizacion['errno'] === 1062)
        ? 'El nombre de usuario indicado ya pertenece a otra cuenta.'
        : 'No se pudieron guardar los cambios en la base de datos.';

    establecerFlash('mis_datos_error', [
        'usuario'          => (string) ($datos['usuario'] ?? ''),
        'email'            => (string) ($datos['email'] ?? ''),
        'sexo'             => (string) ($datos['sexo'] ?? ''),
        'fecha-nacimiento' => (string) ($datos['fecha-nacimiento'] ?? ''),
        'ciudad'           => (string) ($datos['ciudad'] ?? ''),
        'pais'             => (string) ($datos['pais'] ?? ''),
        'err_usuario'      => ((int) $actualizacion['errno'] === 1062) ? $msgErrorBD : '',
        'mensajes'         => [$msgErrorBD],
    ]);
    redirigir('mis-datos.php');
}

// Actualizar el nombre en la sesión activa (la cookie Recuérdame no se modifica: Nota 12)
$_SESSION['usuario'] = $datosLimpios['usuario'];

$tituloPagina = 'Mis datos actualizados | PI - Pisos e Inmuebles';
$esPaginaPrivada = true;

require_once __DIR__ . '/includes/cabecera.php';
require_once __DIR__ . '/includes/inicio.php';

$nombresSexo = [
    1 => 'Hombre',
    2 => 'Mujer',
    3 => 'Otro',
];
?>
      <section class="conBorde">
        <h2>Modificación realizada</h2>
        <p>Tus datos personales y de acceso se han actualizado correctamente en la base de datos.</p>

        <fieldset>
          <legend>Datos actuales guardados</legend>
          <p><strong>Nombre de usuario:</strong> <?= e($datosLimpios['usuario']) ?></p>
          <p>
            <strong>Contraseña:</strong>
            <?= $datosLimpios['cambiar_password'] ? 'Actualizada correctamente' : 'Se mantiene la contraseña anterior' ?>
          </p>
          <p><strong>Dirección de email:</strong> <?= e($datosLimpios['email']) ?></p>
          <p><strong>Sexo:</strong> <?= e($nombresSexo[(int) $datosLimpios['sexo']] ?? 'Otro') ?></p>
          <p><strong>Fecha de nacimiento:</strong> <?= e($datosLimpios['fecha_mostrar']) ?></p>
          <p>
            <strong>Ciudad de residencia:</strong>
            <?= $datosLimpios['ciudad'] !== null ? e($datosLimpios['ciudad']) : '<em>(No especificada)</em>' ?>
          </p>
          <p>
            <strong>País de residencia:</strong>
            <?= $datosLimpios['pais'] !== null ? e(obtenerNombrePais($datosLimpios['pais'])) : '<em>(No especificado)</em>' ?>
          </p>
          <p>
            <strong>Foto de perfil:</strong>
            <?= ($fotoFinal !== null && $fotoFinal !== '') ? e($fotoFinal) : '<em>(No especificada)</em>' ?>
          </p>
        </fieldset>

        <p>
          <a class="btn-primary" href="mis-datos.php">Volver a Mis datos</a>
          <a class="btn-primary" href="index-reg.php">Volver al menú de usuario</a>
        </p>
      </section>
<?php
require_once __DIR__ . '/includes/pie.php';
?>
