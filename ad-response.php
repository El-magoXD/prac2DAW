<?php
/**
 * Práctica 7, 8, 9 y 10 - Respuesta "Solicitar folleto" (ad-response.php - parte privada).
 * Valida todos los datos en PHP, calcula páginas (PI_FOTOS_POR_PAGINA_FOLLETO) y coste del folleto
 * e inserta la solicitud en la tabla Solicitudes mediante sentencia preparada.
 */
require_once __DIR__ . '/includes/funciones.php';
exigirAutenticacion();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirigir('create-ad.php');
}

$idUsuario = obtenerIdUsuarioActual();
$datos = $_POST;

$anuncioRaw = trim((string) ($datos['anuncio'] ?? ''));
$textoAdicional = trim((string) ($datos['texto_adicional'] ?? ''));
$colorPortada = trim((string) ($datos['color_portada'] ?? ''));
$copiasRaw = trim((string) ($datos['copias'] ?? ''));
$resolucionRaw = trim((string) ($datos['resolucion'] ?? ''));
$impresion = trim((string) ($datos['impresion'] ?? ''));
$mostrarPrecio = trim((string) ($datos['mostrar_precio'] ?? ''));

$nombre = trim((string) ($datos['nombre'] ?? ''));
$email = trim((string) ($datos['email'] ?? ''));
$calle = trim((string) ($datos['calle'] ?? ''));
$numero = trim((string) ($datos['numero'] ?? ''));
$piso = trim((string) ($datos['piso'] ?? ''));
$puerta = trim((string) ($datos['puerta'] ?? ''));
$codigoPostal = trim((string) ($datos['codigo_postal'] ?? ''));
$localidad = trim((string) ($datos['localidad'] ?? ''));
$provincia = trim((string) ($datos['provincia'] ?? ''));
$paisRaw = trim((string) ($datos['pais'] ?? ''));
$telefono = trim((string) ($datos['telefono'] ?? ''));
$fechaRecepcionRaw = trim((string) ($datos['fecha_recepcion'] ?? ''));

$errores = [];

// 1. Anuncio propio válido
$idAnuncio = filter_var($anuncioRaw, FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1],
]);
$galeriaAnuncio = ($idAnuncio !== false) ? obtenerGaleriaAnuncio((int) $idAnuncio) : null;
if ($idAnuncio === false || $galeriaAnuncio === null || (int) $galeriaAnuncio['anuncio']['id_usuario'] !== $idUsuario) {
    $errores[] = 'Debes seleccionar uno de tus anuncios existentes.';
}

// 2. Texto adicional (opcional, <= 4000)
if ($textoAdicional !== '' && mb_strlen($textoAdicional, 'UTF-8') > 4000) {
    $errores[] = 'El texto adicional no puede superar los 4000 caracteres.';
}

// 3. Color de portada
if ($colorPortada === '' || (!preg_match('/^#[0-9A-Fa-f]{6}$/', $colorPortada) && mb_strlen($colorPortada, 'UTF-8') > 50)) {
    $errores[] = 'El color de la portada indicado no es válido.';
}

// 4. Número de copias (1..99)
$copias = filter_var($copiasRaw, FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1, 'max_range' => 99],
]);
if ($copiasRaw === '' || $copias === false) {
    $errores[] = 'El número de copias debe ser un número entero entre 1 y 99.';
}

// 5. Resolución (150, 300, 450, 600, 750, 900)
$resolucion = filter_var($resolucionRaw, FILTER_VALIDATE_INT);
if ($resolucion === false || !in_array((int) $resolucion, [150, 300, 450, 600, 750, 900], true)) {
    $errores[] = 'La resolución de las fotos debe estar entre 150 y 900 DPI (múltiplo de 150).';
}

// 6. Tipo de impresión y mostrar precio
if (!in_array($impresion, ['blanco-negro', 'color'], true)) {
    $errores[] = 'Debes seleccionar un modo de impresión válido (blanco y negro o color).';
}
if (!in_array($mostrarPrecio, ['si', 'no'], true)) {
    $errores[] = 'Debes indicar si deseas mostrar el precio del anuncio.';
}

// 7. Nombre y apellidos
if (!tieneContenidoSinEspacios($nombre)) {
    $errores[] = 'El campo "Nombre y apellidos" es obligatorio.';
} elseif (mb_strlen($nombre, 'UTF-8') > 200) {
    $errores[] = 'El nombre y apellidos no puede superar los 200 caracteres.';
}

// 8. Email
if ($email === '') {
    $errores[] = 'El campo "Correo electrónico" es obligatorio.';
} elseif (strlen($email) > 254 || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
    $errores[] = 'La dirección de correo electrónico no tiene un formato válido.';
}

// 9. Dirección completa
if (!tieneContenidoSinEspacios($calle)
    || !tieneContenidoSinEspacios($numero)
    || !tieneContenidoSinEspacios($piso)
    || !tieneContenidoSinEspacios($puerta)
    || !tieneContenidoSinEspacios($codigoPostal)
    || !tieneContenidoSinEspacios($localidad)
    || !tieneContenidoSinEspacios($provincia)
) {
    $errores[] = 'Todos los campos de la dirección (calle, número, piso, puerta, código postal, localidad y provincia) son obligatorios.';
}

$idPais = filter_var($paisRaw, FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1],
]);
if ($idPais === false || !existePais((int) $idPais)) {
    $errores[] = 'Debes seleccionar un país válido para la dirección de envío.';
}

// 10. Teléfono (opcional)
if ($telefono !== '' && (mb_strlen($telefono, 'UTF-8') > 20 || !preg_match('/^[0-9+\-\s()]{6,20}$/', $telefono))) {
    $errores[] = 'El teléfono indicado no tiene un formato válido (6 a 20 caracteres numéricos).';
}

// 11. Fecha aproximada de recepción (opcional)
$fechaSql = null;
if ($fechaRecepcionRaw !== '') {
    if (esFechaSqlValida($fechaRecepcionRaw)) {
        $fechaSql = $fechaRecepcionRaw;
    } elseif (preg_match('/^(\d{1,2})\/(\d{1,2})\/(\d{4})$/', $fechaRecepcionRaw, $m)) {
        $d = (int) $m[1];
        $mes = (int) $m[2];
        $a = (int) $m[3];
        if (checkdate($mes, $d, $a)) {
            $fechaSql = sprintf('%04d-%02d-%02d', $a, $mes, $d);
        } else {
            $errores[] = 'La fecha aproximada de recepción no es una fecha válida.';
        }
    } else {
        $errores[] = 'La fecha aproximada de recepción debe tener formato AAAA-MM-DD o DD/MM/AAAA.';
    }
}

if (!empty($errores)) {
    establecerFlash('solicitud_folleto_error', array_merge($datos, [
        'mensajes' => $errores,
    ]));
    redirigir('create-ad.php');
}

$nombreAnuncio = (string) $galeriaAnuncio['anuncio']['titulo'];
$numFotos = (int) $galeriaAnuncio['total'];
$numPaginas = calcularPaginasFolleto($numFotos);

$esColor = ($impresion === 'color');
$esAltaResolucion = ((int) $resolucion > 300);
$mostrarPrecioBool = ($mostrarPrecio === 'si');

$costeUnitario = calcularCosteFolleto($numPaginas, $numFotos, $esColor, $esAltaResolucion);
$costeTotal = round($costeUnitario * (int) $copias, 2);

$nombrePais = obtenerNombrePais((int) $idPais);
$direccionCompleta = sprintf(
    '%s %s, %sº %s, %s, %s (%s), %s',
    $calle,
    $numero,
    $piso,
    $puerta,
    $codigoPostal,
    $localidad,
    $provincia,
    $nombrePais
);

$textoSql = ($textoAdicional !== '') ? $textoAdicional : null;
$telefonoSql = ($telefono !== '') ? $telefono : null;
$iColorInt = $esColor ? 1 : 0;
$iPrecioInt = $mostrarPrecioBool ? 1 : 0;

$insercion = ejecutarSentenciaModificacion(
    'INSERT INTO Solicitudes (Anuncio, Texto, Nombre, Email, Direccion, Telefono, Color, Copias, Resolucion, Fecha, IColor, IPrecio, Coste)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
    'issssssiisiid',
    [
        (int) $idAnuncio,
        $textoSql,
        $nombre,
        $email,
        $direccionCompleta,
        $telefonoSql,
        $colorPortada,
        (int) $copias,
        (int) $resolucion,
        $fechaSql,
        $iColorInt,
        $iPrecioInt,
        $costeTotal,
    ]
);

if (!$insercion['ok']) {
    establecerFlash('solicitud_folleto_error', array_merge($datos, [
        'mensajes' => ['No se pudo guardar la solicitud de folleto en la base de datos.'],
    ]));
    redirigir('create-ad.php');
}

$idSolicitudCreada = (int) $insercion['insert_id'];

$tituloPagina = 'Folleto solicitado | PI - Pisos e Inmuebles';
$esPaginaPrivada = true;

require_once __DIR__ . '/includes/cabecera.php';
require_once __DIR__ . '/includes/inicio.php';

$textoImpresion = $esColor ? 'A todo color' : 'Blanco y negro';
$textoMostrarPrecio = $mostrarPrecioBool ? 'Sí, imprimir el precio' : 'No imprimir el precio';
?>
      <h2>Folleto solicitado</h2>
      <p>
        Se ha registrado correctamente tu solicitud de folleto publicitario en la base de datos (Solicitud #<?= $idSolicitudCreada ?>).
        A continuación se detallan los datos guardados y el coste final calculado:
      </p>

      <fieldset>
        <legend>Resumen de la solicitud</legend>

        <h3><u>Datos del folleto</u></h3>

        <p><b>Anuncio seleccionado:</b> <?= e($nombreAnuncio) ?> (<?= $numPaginas ?> <?= $numPaginas === 1 ? 'página' : 'páginas' ?>, <?= $numFotos ?> <?= $numFotos === 1 ? 'foto' : 'fotos' ?>; <?= PI_FOTOS_POR_PAGINA_FOLLETO ?> fotos/página)</p>

        <p>
          <b>Texto adicional:</b>
          <?= $textoSql !== null ? e($textoSql) : '<em>(Sin texto adicional)</em>' ?>
        </p>

        <p>
          <b>Color de la portada:</b>
          <input type="color" value="<?= e($colorPortada) ?>" disabled aria-label="Color de portada seleccionado" />
          <code><?= e($colorPortada) ?></code>
        </p>

        <p><b>Número de copias:</b> <?= (int) $copias ?></p>

        <p><b>Resolución de las fotos:</b> <?= (int) $resolucion ?> DPI</p>

        <p><b>Color de la impresión:</b> <?= e($textoImpresion) ?></p>

        <p><b>¿Quieres que aparezca el precio del anuncio?:</b> <?= e($textoMostrarPrecio) ?></p>

        <h3><u>Datos del destinatario</u></h3>

        <p><b>Nombre y apellidos:</b> <?= e($nombre) ?></p>

        <p><b>Correo electrónico:</b> <?= e($email) ?></p>

        <p><b>Dirección completa:</b> <?= e($direccionCompleta) ?></p>

        <p><b>Teléfono:</b> <?= $telefonoSql !== null ? e($telefonoSql) : '<em>(No especificado)</em>' ?></p>

        <p><b>Fecha aproximada de recepción:</b> <?= $fechaSql !== null ? e(formatearFechaBD($fechaSql)) : '<em>(No especificada)</em>' ?></p>

        <h3><u>Coste del folleto publicitario</u></h3>
        <p><b>Parámetros de cálculo:</b> <?= $numPaginas ?> <?= $numPaginas === 1 ? 'página' : 'páginas' ?> y <?= $numFotos ?> <?= $numFotos === 1 ? 'foto' : 'fotos' ?>, impresión en <?= e(strtolower($textoImpresion)) ?>, resolución de <?= (int) $resolucion ?> DPI.</p>
        <p><b>Precio unitario por folleto:</b> <?= e(formatearEuros($costeUnitario)) ?></p>
        <p class="anuncio"><b>Coste final total (<?= (int) $copias ?> <?= (int) $copias === 1 ? 'copia' : 'copias' ?>):</b> <?= e(formatearEuros($costeTotal)) ?></p>
      </fieldset>

      <p>
        <a class="btn-primary" href="create-ad.php">Solicitar otro folleto</a>
        <a class="btn-primary" href="index-reg.php">Volver al menú de usuario</a>
      </p>
<?php
require_once __DIR__ . '/includes/pie.php';
?>
