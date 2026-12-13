<?php
/**
 * Práctica 10 - Código de filtrado y validación de datos de usuario aislado en un fichero
 * independiente para compartirlo entre "Respuesta Página registro nuevo usuario" y
 * "Respuesta Página Mis datos".
 * Combina expresiones regulares PCRE, funciones filter_var y validación programada.
 */

/**
 * Valida una dirección de email según el patrón simplificado del estándar definido en la Práctica 10
 * y mediante filter_var(..., FILTER_VALIDATE_EMAIL) cuando el dominio tiene subdominios con punto.
 *
 * @param string $email Dirección de correo electrónico.
 * @return string Mensaje de error o cadena vacía si es válida.
 */
function validarEmailUsuario($email)
{
    $email = trim((string) $email);

    if ($email === '') {
        return 'El campo "Dirección de email" es obligatorio y no puede estar vacío.';
    }

    if (strlen($email) > 254) {
        return 'La dirección de email no puede superar los 254 caracteres.';
    }

    $partes = explode('@', $email);
    if (count($partes) !== 2) {
        return 'La dirección de email debe tener el formato parte-local@dominio.';
    }

    [$parteLocal, $dominio] = $partes;

    $lenLocal = strlen($parteLocal);
    if ($lenLocal < 1 || $lenLocal > 64) {
        return 'La parte local del email debe tener entre 1 y 64 caracteres.';
    }

    // Letras inglesas, dígitos, !#$%&'*+-/=?^_`{|}~ y punto (sin punto al principio/final ni ..)
    if (!preg_match('/^[A-Za-z0-9!#$%&\'*+\-\/=?^_`{|}~.]+$/', $parteLocal)) {
        return 'La parte local del email contiene caracteres no permitidos.';
    }
    if ($parteLocal[0] === '.' || $parteLocal[$lenLocal - 1] === '.' || strpos($parteLocal, '..') !== false) {
        return 'La parte local del email no puede empezar ni terminar con punto ni contener dos puntos seguidos.';
    }

    $lenDominio = strlen($dominio);
    if ($lenDominio < 1 || $lenDominio > 255) {
        return 'El dominio del email debe tener entre 1 y 255 caracteres.';
    }

    $subdominios = explode('.', $dominio);
    foreach ($subdominios as $sub) {
        $lenSub = strlen($sub);
        if ($lenSub < 1 || $lenSub > 63) {
            return 'Cada subdominio del email debe tener entre 1 y 63 caracteres.';
        }
        if (!preg_match('/^[A-Za-z0-9](?:[A-Za-z0-9-]{0,61}[A-Za-z0-9])?$/', $sub)) {
            return 'Cada subdominio del email solo puede contener letras inglesas, dígitos y guion (sin guion al principio ni al final).';
        }
    }

    if (strpos($dominio, '.') !== false && filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        return 'La dirección de email no es válida según el filtro de PHP.';
    }

    return '';
}

/**
 * Comprueba que la fecha de nacimiento es válida (checkdate) y que la persona tiene
 * al menos 18 años recién cumplidos el mismo día en que se registra.
 *
 * @param string $fechaTexto Fecha introducida (DD/MM/AAAA o AAAA-MM-DD).
 * @return array{valido:bool, fecha_sql:string, error:string}
 */
function validarFechaNacimientoMayorEdad($fechaTexto)
{
    $limpia = trim((string) $fechaTexto);
    if ($limpia === '') {
        return [
            'valido'    => false,
            'fecha_sql' => '',
            'error'     => 'El campo "Fecha de nacimiento" es obligatorio y no puede estar vacío.',
        ];
    }

    $dia = 0;
    $mes = 0;
    $anio = 0;

    if (preg_match('/^(\d{1,2})\/(\d{1,2})\/(\d{4})$/', $limpia, $m)) {
        $dia = (int) $m[1];
        $mes = (int) $m[2];
        $anio = (int) $m[3];
    } elseif (preg_match('/^(\d{4})-(\d{1,2})-(\d{1,2})$/', $limpia, $m)) {
        $anio = (int) $m[1];
        $mes = (int) $m[2];
        $dia = (int) $m[3];
    } else {
        return [
            'valido'    => false,
            'fecha_sql' => '',
            'error'     => 'La fecha de nacimiento debe tener el formato DD/MM/AAAA (o AAAA-MM-DD).',
        ];
    }

    if ($anio < 1900 || !checkdate($mes, $dia, $anio)) {
        return [
            'valido'    => false,
            'fecha_sql' => '',
            'error'     => 'La fecha de nacimiento introducida no es una fecha válida en el calendario.',
        ];
    }

    $fechaNac = DateTimeImmutable::createFromFormat('!Y-n-j', sprintf('%d-%d-%d', $anio, $mes, $dia));
    $hoy = new DateTimeImmutable('today');

    if (!$fechaNac instanceof DateTimeImmutable || $fechaNac > $hoy) {
        return [
            'valido'    => false,
            'fecha_sql' => '',
            'error'     => 'La fecha de nacimiento no puede ser posterior al día actual.',
        ];
    }

    $limite18 = $hoy->modify('-18 years');
    if ($fechaNac > $limite18) {
        return [
            'valido'    => false,
            'fecha_sql' => '',
            'error'     => 'Debes tener al menos 18 años cumplidos el día de hoy.',
        ];
    }

    return [
        'valido'    => true,
        'fecha_sql' => $fechaNac->format('Y-m-d'),
        'error'     => '',
    ];
}

/**
 * Valida todos los datos del formulario de usuario (tanto en registro como en "Mis datos").
 *
 * @param array      $datos           Datos recibidos por POST/GET.
 * @param array      $archivos        Ficheros recibidos en $_FILES.
 * @param string     $modo            'registro' o 'mis_datos'.
 * @param array|null $usuarioActualBD Fila actual de Usuarios (obligatoria en 'mis_datos').
 * @return array{errores:array, datos:array}
 */
function validarDatosUsuario(array $datos, array $archivos, $modo = 'registro', ?array $usuarioActualBD = null)
{
    $esMisDatos = ($modo === 'mis_datos');
    $idActual = ($esMisDatos && $usuarioActualBD !== null) ? (int) $usuarioActualBD['IdUsuario'] : 0;

    $usuarioRaw = (string) ($datos['usuario'] ?? '');
    $usuario = trim($usuarioRaw);
    $password = (string) ($datos['password'] ?? '');
    $password2 = (string) ($datos['password2'] ?? '');
    $passwordActual = (string) ($datos['password_actual'] ?? '');
    $email = trim((string) ($datos['email'] ?? ''));
    $sexoRaw = trim((string) ($datos['sexo'] ?? ''));
    $fechaNacRaw = trim((string) ($datos['fecha-nacimiento'] ?? ''));
    $ciudad = trim((string) ($datos['ciudad'] ?? ''));
    $paisRaw = trim((string) ($datos['pais'] ?? ''));

    $errores = [
        'err_usuario'         => '',
        'err_password'        => '',
        'err_password2'       => '',
        'err_password_actual' => '',
        'err_email'           => '',
        'err_sexo'            => '',
        'err_fecha'           => '',
        'err_ciudad'          => '',
        'err_pais'            => '',
        'err_foto'            => '',
        'mensajes'            => [],
    ];

    // 1. Nombre de usuario: 3..15, letras inglesas y números, no empieza por número, único
    if ($usuario === '') {
        $errores['err_usuario'] = 'El campo "Nombre de usuario" es obligatorio y no puede estar vacío.';
    } elseif (!preg_match('/^[A-Za-z][A-Za-z0-9]{2,14}$/', $usuario)) {
        $errores['err_usuario'] = 'El nombre de usuario debe tener entre 3 y 15 caracteres (solo letras inglesas y números) y no puede comenzar por un número.';
    } elseif (existeNombreUsuario($usuario, $idActual)) {
        $errores['err_usuario'] = 'El nombre de usuario indicado ya está registrado en la base de datos.';
    }
    if ($errores['err_usuario'] !== '') {
        $errores['mensajes'][] = $errores['err_usuario'];
    }

    // 2. Contraseña y repetir contraseña
    $debeValidarClave = !$esMisDatos || $password !== '' || $password2 !== '';
    if ($debeValidarClave) {
        if ($password === '') {
            $errores['err_password'] = 'El campo "Contraseña" es obligatorio y no puede estar vacío.';
        } elseif (!preg_match('/^[A-Za-z0-9_-]{6,15}$/', $password)
            || !preg_match('/[A-Z]/', $password)
            || !preg_match('/[a-z]/', $password)
            || !preg_match('/[0-9]/', $password)
        ) {
            $errores['err_password'] = 'La contraseña debe tener entre 6 y 15 caracteres (letras inglesas, números, "-" y "_") e incluir al menos una mayúscula, una minúscula y un número.';
        }
        if ($errores['err_password'] !== '') {
            $errores['mensajes'][] = $errores['err_password'];
        }

        if ($password2 === '') {
            $errores['err_password2'] = 'El campo "Repetir contraseña" es obligatorio cuando indicas una contraseña.';
        } elseif ($password !== $password2) {
            $errores['err_password2'] = 'Los campos "Contraseña" y "Repetir contraseña" no coinciden.';
        }
        if ($errores['err_password2'] !== '') {
            $errores['mensajes'][] = $errores['err_password2'];
        }
    }

    // 3. Contraseña actual obligatoria en "Mis datos" para confirmar cambios
    if ($esMisDatos) {
        if ($passwordActual === '') {
            $errores['err_password_actual'] = 'Debes introducir tu contraseña actual para confirmar la modificación de tus datos.';
        } elseif ($usuarioActualBD === null
            || (!password_verify($passwordActual, (string) $usuarioActualBD['Clave'])
                && !hash_equals((string) $usuarioActualBD['Clave'], $passwordActual))
        ) {
            $errores['err_password_actual'] = 'La contraseña actual introducida no es correcta.';
        }
        if ($errores['err_password_actual'] !== '') {
            $errores['mensajes'][] = $errores['err_password_actual'];
        }
    }

    // 4. Email
    $errEmail = validarEmailUsuario($email);
    if ($errEmail !== '') {
        $errores['err_email'] = $errEmail;
        $errores['mensajes'][] = $errEmail;
    }

    // 5. Sexo (1, 2 o 3)
    $sexoInt = filter_var($sexoRaw, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1, 'max_range' => 3],
    ]);
    if ($sexoInt === false) {
        $errores['err_sexo'] = 'Debes seleccionar un valor válido en el campo "Sexo".';
        $errores['mensajes'][] = $errores['err_sexo'];
    }

    // 6. Fecha de nacimiento (>= 18 años)
    $resFecha = validarFechaNacimientoMayorEdad($fechaNacRaw);
    if (!$resFecha['valido']) {
        $errores['err_fecha'] = $resFecha['error'];
        $errores['mensajes'][] = $resFecha['error'];
    }

    // 7. Ciudad (opcional)
    if ($ciudad !== '' && mb_strlen($ciudad, 'UTF-8') > 100) {
        $errores['err_ciudad'] = 'La ciudad de residencia no puede superar los 100 caracteres.';
        $errores['mensajes'][] = $errores['err_ciudad'];
    }

    // 8. País (opcional, pero si se selecciona debe existir en Paises)
    $paisSql = null;
    if ($paisRaw !== '') {
        $paisInt = filter_var($paisRaw, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1],
        ]);
        if ($paisInt === false || !existePais((int) $paisInt)) {
            $errores['err_pais'] = 'El país de residencia seleccionado no es válido.';
            $errores['mensajes'][] = $errores['err_pais'];
        } else {
            $paisSql = (int) $paisInt;
        }
    }

    // 9. Foto (opcional; en esta práctica no se guarda el archivo físicamente en disco)
    $fotoSql = null;
    if (isset($archivos['foto']) && is_array($archivos['foto'])) {
        $nombreFotoOrig = trim((string) ($archivos['foto']['name'] ?? ''));
        if ($nombreFotoOrig !== '') {
            $rutaFoto = sanearNombreImagenSubida($nombreFotoOrig);
            if ($rutaFoto === '') {
                $errores['err_foto'] = 'El nombre o extensión de la foto de perfil no es válido (usa jpg, jpeg, png, gif, webp, svg o avif).';
                $errores['mensajes'][] = $errores['err_foto'];
            } else {
                $fotoSql = $rutaFoto;
            }
        }
    }

    return [
        'errores' => $errores,
        'datos'   => [
            'usuario'           => $usuario,
            'password'          => $password,
            'cambiar_password'  => $debeValidarClave && $password !== '',
            'email'             => $email,
            'sexo'              => ($sexoInt !== false) ? (int) $sexoInt : null,
            'fecha_sql'         => $resFecha['fecha_sql'],
            'fecha_mostrar'     => $resFecha['valido'] ? date('d/m/Y', strtotime($resFecha['fecha_sql'])) : $fechaNacRaw,
            'ciudad'            => ($ciudad !== '') ? $ciudad : null,
            'pais'              => $paisSql,
            'foto'              => $fotoSql,
        ],
    ];
}
