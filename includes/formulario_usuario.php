<?php
/**
 * Práctica 9 y 10 - Formulario común para registro de nuevo usuario y visualización/modificación de "Mis datos".
 * Las validaciones de HTML y JS están desactivadas para comprobar correctamente las validaciones de PHP.
 */
$modoActual = $modoFormularioUsuario ?? 'registro';
$esMisDatos = ($modoActual === 'mis_datos');
$accionFormulario = $esMisDatos ? 'mis-datos-respuesta.php' : 'register-response.php';

$usuarioPrevio = $valoresUsuario['usuario'] ?? '';
$emailPrevio = $valoresUsuario['email'] ?? '';
$sexoPrevio = (string) ($valoresUsuario['sexo'] ?? '');
$fechaPrevio = $valoresUsuario['fecha-nacimiento'] ?? '';
$ciudadPrevio = $valoresUsuario['ciudad'] ?? '';
$paisSeleccionado = (string) ($valoresUsuario['pais'] ?? '');
$fotoActualUsuario = $valoresUsuario['foto_actual'] ?? '';

$errUsuario = $erroresUsuario['err_usuario'] ?? '';
$errPassword = $erroresUsuario['err_password'] ?? '';
$errPassword2 = $erroresUsuario['err_password2'] ?? '';
$errPasswordActual = $erroresUsuario['err_password_actual'] ?? '';
$errEmail = $erroresUsuario['err_email'] ?? '';
$errSexo = $erroresUsuario['err_sexo'] ?? '';
$errFecha = $erroresUsuario['err_fecha'] ?? '';
$errCiudad = $erroresUsuario['err_ciudad'] ?? '';
$errPais = $erroresUsuario['err_pais'] ?? '';
$errFoto = $erroresUsuario['err_foto'] ?? '';
$mensajesError = $erroresUsuario['mensajes'] ?? array_values(array_filter([
    $errUsuario,
    $errPassword,
    $errPassword2,
    $errPasswordActual,
    $errEmail,
    $errSexo,
    $errFecha,
    $errCiudad,
    $errPais,
    $errFoto,
]));
?>
      <form action="<?= e($accionFormulario) ?>" method="post" enctype="multipart/form-data" novalidate>
        <input type="hidden" name="modo_formulario" value="<?= e($modoActual) ?>" />
<?php if (!empty($mensajesError)): ?>
        <div class="resumen-errores" role="alert">
          <p class="resumen-errores-titulo">Por favor, corrige los siguientes errores detectados:</p>
          <ul>
<?php foreach ($mensajesError as $msg): ?>
            <li><?= e($msg) ?></li>
<?php endforeach; ?>
          </ul>
        </div>
<?php endif; ?>

        <fieldset>
          <legend>Datos de acceso</legend>

          <p>
            <label for="usuario" class="<?= $errUsuario !== '' ? 'etiqueta-error' : '' ?>">Nombre de usuario (*):</label>
            <input
              type="text"
              id="usuario"
              name="usuario"
              value="<?= e($usuarioPrevio) ?>"
              class="<?= $errUsuario !== '' ? 'campo-error' : '' ?>"
            />
            <small>De 3 a 15 caracteres (letras inglesas y números; no puede empezar por número).</small>
<?php if ($errUsuario !== ''): ?>
            <span class="mensaje-error" role="alert"><?= e($errUsuario) ?></span>
<?php endif; ?>
          </p>

          <p>
            <label for="password" class="<?= $errPassword !== '' ? 'etiqueta-error' : '' ?>">
              <?= $esMisDatos ? 'Nueva contraseña:' : 'Contraseña (*):' ?>
            </label>
            <input
              type="password"
              id="password"
              name="password"
              value=""
              class="<?= $errPassword !== '' ? 'campo-error' : '' ?>"
            />
            <small>
              De 6 a 15 caracteres (letras inglesas, números, - y _). Debe incluir mayúscula, minúscula y número.
              <?= $esMisDatos ? ' Déjalo vacío si no deseas cambiar tu contraseña.' : '' ?>
            </small>
<?php if ($errPassword !== ''): ?>
            <span class="mensaje-error" role="alert"><?= e($errPassword) ?></span>
<?php endif; ?>
          </p>

          <p>
            <label for="password2" class="<?= $errPassword2 !== '' ? 'etiqueta-error' : '' ?>">
              <?= $esMisDatos ? 'Repetir nueva contraseña:' : 'Repetir contraseña (*):' ?>
            </label>
            <input
              type="password"
              id="password2"
              name="password2"
              value=""
              class="<?= $errPassword2 !== '' ? 'campo-error' : '' ?>"
            />
<?php if ($errPassword2 !== ''): ?>
            <span class="mensaje-error" role="alert"><?= e($errPassword2) ?></span>
<?php endif; ?>
          </p>

          <p>
            <label for="email" class="<?= $errEmail !== '' ? 'etiqueta-error' : '' ?>">Dirección de email (*):</label>
            <input
              type="text"
              id="email"
              name="email"
              value="<?= e($emailPrevio) ?>"
              placeholder="ejemplo@dominio.com"
              class="<?= $errEmail !== '' ? 'campo-error' : '' ?>"
            />
<?php if ($errEmail !== ''): ?>
            <span class="mensaje-error" role="alert"><?= e($errEmail) ?></span>
<?php endif; ?>
          </p>
        </fieldset>

        <fieldset>
          <legend>Datos personales</legend>

          <p><span id="etiqueta-sexo" class="<?= $errSexo !== '' ? 'etiqueta-error' : '' ?>">Sexo (*):</span></p>

          <p>
            <input
              type="radio"
              id="hombre"
              name="sexo"
              value="1"
              <?= ($sexoPrevio === '1' || $sexoPrevio === 'hombre') ? 'checked' : '' ?>
            />
            <label for="hombre">Hombre</label>
          </p>

          <p>
            <input
              type="radio"
              id="mujer"
              name="sexo"
              value="2"
              <?= ($sexoPrevio === '2' || $sexoPrevio === 'mujer') ? 'checked' : '' ?>
            />
            <label for="mujer">Mujer</label>
          </p>

          <p id="contenedor-error-sexo">
            <input
              type="radio"
              id="otro"
              name="sexo"
              value="3"
              <?= ($sexoPrevio === '3' || $sexoPrevio === 'otro') ? 'checked' : '' ?>
            />
            <label for="otro">Otro</label>
<?php if ($errSexo !== ''): ?>
            <span class="mensaje-error" role="alert"><?= e($errSexo) ?></span>
<?php endif; ?>
          </p>

          <p>
            <label for="fecha-nacimiento" class="<?= $errFecha !== '' ? 'etiqueta-error' : '' ?>">Fecha de nacimiento (*):</label>
            <input
              type="text"
              id="fecha-nacimiento"
              name="fecha-nacimiento"
              value="<?= e($fechaPrevio) ?>"
              placeholder="DD/MM/AAAA"
              class="<?= $errFecha !== '' ? 'campo-error' : '' ?>"
            />
            <small>Formato DD/MM/AAAA (debes tener al menos 18 años cumplidos hoy).</small>
<?php if ($errFecha !== ''): ?>
            <span class="mensaje-error" role="alert"><?= e($errFecha) ?></span>
<?php endif; ?>
          </p>

          <p>
            <label for="ciudad" class="<?= $errCiudad !== '' ? 'etiqueta-error' : '' ?>">Ciudad de residencia:</label>
            <input
              type="text"
              id="ciudad"
              name="ciudad"
              value="<?= e($ciudadPrevio) ?>"
              class="<?= $errCiudad !== '' ? 'campo-error' : '' ?>"
            />
<?php if ($errCiudad !== ''): ?>
            <span class="mensaje-error" role="alert"><?= e($errCiudad) ?></span>
<?php endif; ?>
          </p>

          <p>
            <label for="pais" class="<?= $errPais !== '' ? 'etiqueta-error' : '' ?>">País de residencia:</label>
<?php
$paisObligatorio = false;
$textoOpcionVaciaPais = 'Selecciona un país';
require __DIR__ . '/select_paises.php';
?>
<?php if ($errPais !== ''): ?>
            <span class="mensaje-error" role="alert"><?= e($errPais) ?></span>
<?php endif; ?>
          </p>

<?php if ($esMisDatos && $fotoActualUsuario !== ''): ?>
          <p>
            <strong>Foto de perfil actual:</strong><br />
            <img src="<?= e($fotoActualUsuario) ?>" width="160" alt="Foto de perfil de <?= e($usuarioPrevio) ?>" />
          </p>
<?php endif; ?>

          <p>
            <label for="foto" class="<?= $errFoto !== '' ? 'etiqueta-error' : '' ?>">Foto de perfil:</label>
            <input type="file" id="foto" name="foto" accept="image/*" />
<?php if ($errFoto !== ''): ?>
            <span class="mensaje-error" role="alert"><?= e($errFoto) ?></span>
<?php endif; ?>
          </p>
        </fieldset>

<?php if ($esMisDatos): ?>
        <fieldset>
          <legend>Confirmación de seguridad</legend>
          <p>
            <label for="password_actual" class="<?= $errPasswordActual !== '' ? 'etiqueta-error' : '' ?>">Contraseña actual (*):</label>
            <input
              type="password"
              id="password_actual"
              name="password_actual"
              value=""
              class="<?= $errPasswordActual !== '' ? 'campo-error' : '' ?>"
            />
            <small>Por seguridad, introduce tu contraseña actual para confirmar cualquier cambio.</small>
<?php if ($errPasswordActual !== ''): ?>
            <span class="mensaje-error" role="alert"><?= e($errPasswordActual) ?></span>
<?php endif; ?>
          </p>
        </fieldset>
<?php endif; ?>

        <p>
          <button type="submit"><?= $esMisDatos ? 'Guardar cambios' : 'Registrarse' ?></button>
          <button type="reset">Limpiar formulario</button>
<?php if ($esMisDatos): ?>
          <a class="btn-primary" href="index-reg.php">Volver al menú de usuario</a>
<?php endif; ?>
        </p>
      </form>
