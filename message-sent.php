<?php
/**
 * Práctica 7, 8, 9 y 10 - Respuesta "Página enviar mensaje" (message-sent.php).
 * Valida el tipo de mensaje y el texto, y cuando procede de message.php inserta el envío
 * en la tabla Mensajes mediante sentencia preparada.
 */
require_once __DIR__ . '/includes/funciones.php';

$datos = !empty($_POST) ? $_POST : $_GET;
$origen = ($datos['origen'] ?? '') === 'contact.php' ? 'contact.php' : 'message.php';
if ($origen !== 'contact.php') {
    exigirAutenticacion();
}

$idRaw = trim((string) ($datos['id_anuncio'] ?? ''));
$tipoMensajeRaw = trim((string) ($datos['tipo_mensaje'] ?? ''));
$textoMensaje = (string) ($datos['texto_mensaje'] ?? '');

$errores = [];
$nombreTipoMensaje = '';
$anuncioDestino = null;
$idAnuncio = 0;

if ($origen === 'message.php') {
    $idAnuncioVal = filter_var($idRaw, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1],
    ]);
    if ($idAnuncioVal === false) {
        $errores[] = 'El identificador del anuncio al que intentas enviar el mensaje no es válido.';
    } else {
        $idAnuncio = (int) $idAnuncioVal;
        $anuncioDestino = obtenerDatosAnuncioPorId($idAnuncio);
        if ($anuncioDestino === null) {
            $errores[] = 'El anuncio al que intentas enviar el mensaje no existe en la base de datos.';
        }
    }

    $idTMensaje = filter_var($tipoMensajeRaw, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1],
    ]);
    $tiposMensajesBD = [];
    foreach (obtenerTiposMensajes() as $tm) {
        $tiposMensajesBD[(int) $tm['IdTMensaje']] = (string) $tm['NomTMensaje'];
    }

    if ($idTMensaje === false || !isset($tiposMensajesBD[(int) $idTMensaje])) {
        $errores[] = 'El tipo de mensaje seleccionado no es válido. Debes elegir una opción válida de la lista.';
    } else {
        $nombreTipoMensaje = $tiposMensajesBD[(int) $idTMensaje];
    }

    if (!tieneContenidoSinEspacios($textoMensaje)) {
        $errores[] = 'El texto del mensaje no puede estar vacío ni contener únicamente espacios en blanco o tabuladores.';
    } elseif (mb_strlen(trim($textoMensaje), 'UTF-8') > 4000) {
        $errores[] = 'El texto del mensaje no puede superar los 4000 caracteres.';
    }

    if (empty($errores)) {
        $idUsuOrigen = obtenerIdUsuarioActual();
        $idUsuDestino = (int) $anuncioDestino['id_usuario'];
        $insercion = ejecutarSentenciaModificacion(
            'INSERT INTO Mensajes (TMensaje, Texto, Anuncio, UsuOrigen, UsuDestino) VALUES (?, ?, ?, ?, ?)',
            'isiii',
            [(int) $idTMensaje, trim($textoMensaje), $idAnuncio, $idUsuOrigen, $idUsuDestino]
        );

        if (!$insercion['ok']) {
            $errores[] = 'No se pudo guardar el mensaje en la base de datos. Inténtalo de nuevo.';
        }
    }
} else {
    $tiposContacto = [
        'ayuda'         => 'Ayuda',
        'accesibilidad' => 'Accesibilidad',
        'otro'          => 'Otro',
    ];

    if ($tipoMensajeRaw === '' || !isset($tiposContacto[$tipoMensajeRaw])) {
        $errores[] = 'El tipo de mensaje seleccionado no es válido. Debes elegir una opción válida de la lista.';
    } else {
        $nombreTipoMensaje = $tiposContacto[$tipoMensajeRaw];
    }

    if (!tieneContenidoSinEspacios($textoMensaje)) {
        $errores[] = 'El texto del mensaje no puede estar vacío ni contener únicamente espacios en blanco o tabuladores.';
    }
}

$tituloPagina = 'Respuesta envío de mensaje | PI - Pisos e Inmuebles';
$esPaginaPrivada = false;

require_once __DIR__ . '/includes/cabecera.php';
require_once __DIR__ . '/includes/inicio.php';
?>
<?php if (!empty($errores)): ?>
      <section>
        <h2>Error al enviar el mensaje</h2>
        <div class="resumen-errores" role="alert">
          <p class="resumen-errores-titulo">No se ha podido enviar el mensaje por los siguientes motivos:</p>
          <ul>
<?php foreach ($errores as $error): ?>
            <li><?= e($error) ?></li>
<?php endforeach; ?>
          </ul>
        </div>
        <p>
<?php if ($origen === 'message.php' && $idAnuncio > 0): ?>
          <a class="btn-primary" href="message.php?id=<?= $idAnuncio ?>">Volver al formulario de envío de mensaje</a>
<?php elseif ($origen === 'contact.php'): ?>
          <a class="btn-primary" href="contact.php">Volver al formulario de contacto</a>
<?php else: ?>
          <a class="btn-primary" href="index.php">Volver a la página principal</a>
<?php endif; ?>
        </p>
      </section>
<?php else: ?>
      <section>
        <h2>Mensaje enviado con éxito</h2>
        <p>Tu mensaje se ha registrado correctamente<?= $origen === 'message.php' ? ' en la base de datos' : '' ?>. A continuación puedes comprobar los datos enviados:</p>
      </section>

      <section>
        <fieldset>
          <legend>Confirmación del mensaje</legend>
          <h3><u>Datos del mensaje</u></h3>

          <p><b>Tipo de mensaje:</b> <?= e($nombreTipoMensaje) ?></p>
<?php if ($origen === 'message.php' && $anuncioDestino !== null): ?>
          <p><b>Anuncio:</b> <?= e($anuncioDestino['titulo']) ?></p>
          <p><b>Destinatario:</b> <?= e($anuncioDestino['usuario']) ?></p>
<?php endif; ?>
          <p><b>Texto:</b> <?= e(trim($textoMensaje)) ?></p>
        </fieldset>
      </section>

      <section>
        <p>
<?php if ($origen === 'message.php'): ?>
          <a class="btn-primary" href="anuncio.php?id=<?= $idAnuncio ?>">Volver al anuncio</a>
          <a class="btn-primary" href="my-messages.php">Ver mis mensajes</a>
<?php endif; ?>
          <a class="btn-primary" href="index.php">Volver a la página principal</a>
        </p>
      </section>
<?php endif; ?>
<?php
require_once __DIR__ . '/includes/pie.php';
?>
