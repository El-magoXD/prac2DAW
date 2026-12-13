<?php
/**
 * Práctica 9 y 10 - Página "Configurar" (configurar.php - parte privada).
 * Permite seleccionar el estilo alternativo deseado entre los disponibles en la tabla Estilos
 * de la base de datos y enviarlo a configurar-respuesta.php para almacenarlo.
 */
require_once __DIR__ . '/includes/funciones.php';
exigirAutenticacion();

$tituloPagina = 'Configurar estilo | PI - Pisos e Inmuebles';
$esPaginaPrivada = true;

require_once __DIR__ . '/includes/cabecera.php';
require_once __DIR__ . '/includes/inicio.php';

$idUsuario = obtenerIdUsuarioActual();
$usuarioActualBD = obtenerUsuarioPorId($idUsuario);
$idEstiloActual = isset($usuarioActualBD['Estilo']) ? (int) $usuarioActualBD['Estilo'] : 0;
$estilosDisponiblesBD = obtenerEstilos();
$errorConfigurar = obtenerFlash('configurar_error', '');
?>
      <section class="conBorde">
        <h2>Configurar estilo visual</h2>
        <p>
          Selecciona el estilo alternativo que deseas utilizar en el sitio web.
          Tu elección se almacenará en la base de datos para conservarla entre diferentes visitas.
          Actualmente tienes asignado el estilo
          <span class="badge"><?= e($usuarioActualBD['NombreEstilo'] ?? ($_SESSION['titulo_estilo'] ?? 'Estilo principal')) ?></span>.
        </p>
      </section>

      <section>
        <h2>Estilos disponibles (<?= count($estilosDisponiblesBD) ?>)</h2>
<?php if ($errorConfigurar !== ''): ?>
        <div class="resumen-errores" role="alert">
          <p class="resumen-errores-titulo">No se ha podido actualizar el estilo:</p>
          <ul>
            <li><?= e($errorConfigurar) ?></li>
          </ul>
        </div>
<?php endif; ?>

<?php if (empty($estilosDisponiblesBD)): ?>
        <p>No se han podido recuperar estilos desde la base de datos.</p>
        <p>
          <a class="btn-primary" href="index-reg.php">Volver al menú de usuario</a>
        </p>
<?php else: ?>
        <form action="configurar-respuesta.php" method="post" novalidate>
          <table>
            <caption>Listado de estilos disponibles en la tabla Estilos</caption>
            <thead>
              <tr>
                <th scope="col">Seleccionar</th>
                <th scope="col">Nombre</th>
                <th scope="col">Descripción</th>
                <th scope="col">Hoja de estilos</th>
                <th scope="col">Estado</th>
              </tr>
            </thead>
            <tbody>
<?php foreach ($estilosDisponiblesBD as $estiloItem): ?>
<?php
    $idEstiloItem = (int) $estiloItem['IdEstilo'];
    $esActivo = ($idEstiloItem === $idEstiloActual);
?>
              <tr>
                <td>
                  <input
                    type="radio"
                    id="estilo_<?= $idEstiloItem ?>"
                    name="estilo"
                    value="<?= $idEstiloItem ?>"
                    <?= $esActivo ? 'checked' : '' ?>
                  />
                </td>
                <td>
                  <label for="estilo_<?= $idEstiloItem ?>"><strong><?= e($estiloItem['Nombre']) ?></strong></label>
                </td>
                <td><?= e($estiloItem['Descripcion']) ?></td>
                <td><code><?= e($estiloItem['Fichero']) ?></code></td>
                <td>
<?php if ($esActivo): ?>
                  <span class="badge">Estilo actual</span>
<?php else: ?>
                  Disponible
<?php endif; ?>
                </td>
              </tr>
<?php endforeach; ?>
            </tbody>
          </table>

          <p>
            <button type="submit">Guardar estilo</button>
            <a class="btn-primary" href="index-reg.php">Volver al menú de usuario</a>
          </p>
        </form>
<?php endif; ?>
      </section>
<?php
require_once __DIR__ . '/includes/pie.php';
?>
