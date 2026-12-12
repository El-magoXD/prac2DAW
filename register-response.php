<?php
/**
 * Práctica 10 - Respuesta "Página registro nuevo usuario" (register-response.php).
 * Valida en el servidor mediante includes/validar_usuario.php e inserta el nuevo usuario en la tabla Usuarios.
 */
require_once __DIR__ . '/includes/funciones.php';
require_once __DIR__ . '/includes/validar_usuario.php';

iniciarSesionYRecordar();

$datos = !empty($_POST) ? $_POST : $_GET;
if ($_SERVER['REQUEST_METHOD'] !== 'POST' && empty($_GET)) {
    redirigir('register.php');
}

$resultado = validarDatosUsuario($datos, $_FILES, 'registro', null);
$errores = $resultado['errores'];
$datosLimpios = $resultado['datos'];

if (!empty($errores['mensajes'])) {
    establecerFlash('registro_error', [
        'usuario'             => (string) ($datos['usuario'] ?? ''),
        'email'               => (string) ($datos['email'] ?? ''),
        'sexo'                => (string) ($datos['sexo'] ?? ''),
        'fecha-nacimiento'    => (string) ($datos['fecha-nacimiento'] ?? ''),
        'ciudad'              => (string) ($datos['ciudad'] ?? ''),
        'pais'                => (string) ($datos['pais'] ?? ''),
        'err_usuario'         => $errores['err_usuario'],
        'err_password'        => $errores['err_password'],
        'err_password2'       => $errores['err_password2'],
        'err_email'           => $errores['err_email'],
        'err_sexo'            => $errores['err_sexo'],
        'err_fecha'           => $errores['err_fecha'],
        'err_ciudad'          => $errores['err_ciudad'],
        'err_pais'            => $errores['err_pais'],
        'err_foto'            => $errores['err_foto'],
        'mensajes'            => $errores['mensajes'],
    ]);
    redirigir('register.php');
}

$claveHash = password_hash($datosLimpios['password'], PASSWORD_DEFAULT);

$insercion = ejecutarSentenciaModificacion(
    'INSERT INTO Usuarios (NomUsuario, Clave, Email, Sexo, FNacimiento, Ciudad, Pais, Foto, Estilo) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 1)',
    'sssissis',
    [
        $datosLimpios['usuario'],
        $claveHash,
        $datosLimpios['email'],
        $datosLimpios['sexo'],
        $datosLimpios['fecha_sql'],
        $datosLimpios['ciudad'],
        $datosLimpios['pais'],
        $datosLimpios['foto'],
    ]
);

if (!$insercion['ok']) {
    $msgErrorBD = ((int) $insercion['errno'] === 1062)
        ? 'El nombre de usuario indicado ya existe en la base de datos.'
        : 'No se pudo completar el registro en la base de datos.';

    establecerFlash('registro_error', [
        'usuario'          => (string) ($datos['usuario'] ?? ''),
        'email'            => (string) ($datos['email'] ?? ''),
        'sexo'             => (string) ($datos['sexo'] ?? ''),
        'fecha-nacimiento' => (string) ($datos['fecha-nacimiento'] ?? ''),
        'ciudad'           => (string) ($datos['ciudad'] ?? ''),
        'pais'             => (string) ($datos['pais'] ?? ''),
        'err_usuario'      => ((int) $insercion['errno'] === 1062) ? $msgErrorBD : '',
        'mensajes'         => [$msgErrorBD],
    ]);
    redirigir('register.php');
}

$esPaginaPrivada = false;
$tituloPagina = 'Respuesta de registro | PI - Pisos e Inmuebles';

require_once __DIR__ . '/includes/cabecera.php';
require_once __DIR__ . '/includes/inicio.php';

$nombresSexo = [
    1 => 'Hombre',
    2 => 'Mujer',
    3 => 'Otro',
];
?>
      <section class="conBorde">
        <h2>Registro completado correctamente</h2>
        <p>Inserción realizada en la base de datos. Tu cuenta ha quedado registrada con los siguientes datos:</p>

        <fieldset>
          <legend>Datos de acceso registrados</legend>
          <p><strong>Nombre de usuario:</strong> <?= e($datosLimpios['usuario']) ?></p>
          <p><strong>Contraseña:</strong> ******** (almacenada cifrada de forma segura)</p>
          <p><strong>Dirección de email:</strong> <?= e($datosLimpios['email']) ?></p>
        </fieldset>

        <fieldset>
          <legend>Datos personales registrados</legend>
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
            <?= $datosLimpios['foto'] !== null ? e($datosLimpios['foto']) : '<em>(No especificada)</em>' ?>
          </p>
        </fieldset>

        <p>
          <a class="btn-primary" href="index.php">Iniciar sesión en la página principal</a>
        </p>
      </section>
<?php
require_once __DIR__ . '/includes/pie.php';
?>
