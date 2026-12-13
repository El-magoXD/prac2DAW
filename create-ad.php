<?php
/**
 * Práctica 7, 8, 9 y 10 - Página "Solicitar folleto" (create-ad.php - parte privada).
 * Calcula el número de páginas con calcularPaginasFolleto() (PI_FOTOS_POR_PAGINA_FOLLETO)
 * y desactiva las validaciones HTML/JS para probar las validaciones PHP en ad-response.php.
 */
require_once __DIR__ . '/includes/funciones.php';
exigirAutenticacion();

$tituloPagina = 'Solicitar folleto | PI - Pisos e Inmuebles';
$esPaginaPrivada = true;
$scriptsPagina = ['js/utilidades.js', 'js/folleto.js'];

require_once __DIR__ . '/includes/cabecera.php';
require_once __DIR__ . '/includes/inicio.php';

$idUsuarioActual = obtenerIdUsuarioActual();
$anunciosUsuario = obtenerAnunciosDeUsuario($idUsuarioActual);

$flashFolleto = obtenerFlash('solicitud_folleto_error', []);
$mensajesError = $flashFolleto['mensajes'] ?? [];

$anuncioPrevio = (string) ($flashFolleto['anuncio'] ?? '');
$textoAdicionalPrevio = (string) ($flashFolleto['texto_adicional'] ?? '');
$colorPrevio = (string) ($flashFolleto['color_portada'] ?? '#000000');
$copiasPrevio = (string) ($flashFolleto['copias'] ?? '1');
$resolucionPrevio = (string) ($flashFolleto['resolucion'] ?? '150');
$impresionPrevio = (string) ($flashFolleto['impresion'] ?? 'blanco-negro');
$mostrarPrecioPrevio = (string) ($flashFolleto['mostrar_precio'] ?? 'si');
$nombrePrevio = (string) ($flashFolleto['nombre'] ?? '');
$emailPrevio = (string) ($flashFolleto['email'] ?? '');
$callePrevio = (string) ($flashFolleto['calle'] ?? '');
$numeroPrevio = (string) ($flashFolleto['numero'] ?? '');
$pisoPrevio = (string) ($flashFolleto['piso'] ?? '');
$puertaPrevio = (string) ($flashFolleto['puerta'] ?? '');
$cpPrevio = (string) ($flashFolleto['codigo_postal'] ?? '');
$localidadPrevio = (string) ($flashFolleto['localidad'] ?? '');
$provinciaPrevio = (string) ($flashFolleto['provincia'] ?? '');
$paisSeleccionado = (string) ($flashFolleto['pais'] ?? '');
$telefonoPrevio = (string) ($flashFolleto['telefono'] ?? '');
$fechaRecepcionPrevio = (string) ($flashFolleto['fecha_recepcion'] ?? '');
?>
      <h2>Solicitar un folleto publicitario</h2>
      <p>
        Elige uno de tus anuncios y personaliza el folleto que enviaremos a la
        dirección indicada. El número de páginas se calcula según el número de fotos
        del anuncio (<?= PI_FOTOS_POR_PAGINA_FOLLETO ?> fotos por página).
      </p>

      <section class="conBorde">
        <h3>Tus anuncios disponibles para folleto (<?= count($anunciosUsuario) ?>)</h3>
<?php if (empty($anunciosUsuario)): ?>
        <p>Actualmente no tienes anuncios publicados en la base de datos.</p>
<?php else: ?>
        <ul>
<?php foreach ($anunciosUsuario as $anuncioPropio): ?>
          <li>
            <a href="ver-anuncio.php?id=<?= (int) $anuncioPropio['id'] ?>">
              <strong><?= e($anuncioPropio['titulo']) ?></strong>
            </a>
            — <?= e($anuncioPropio['tipo_anuncio']) ?> (<?= e($anuncioPropio['ciudad']) ?>, <?= e($anuncioPropio['precio']) ?>)
          </li>
<?php endforeach; ?>
        </ul>
<?php endif; ?>
      </section>

      <section>
        <h3>Tarifas de impresión</h3>
        <p>
          Tarifas de referencia en euros por página o foto. La resolución elegida
          se aplica a las fotos.
        </p>

        <table>
          <caption>
            Tarifas
          </caption>
          <tr>
            <th scope="col">Concepto</th>
            <th scope="col">Tarifa</th>
          </tr>
          <tr>
            <th scope="row">Coste procesamiento y envío</th>
            <td>10 €</td>
          </tr>
          <tr>
            <th scope="row">&lt; 5 páginas</th>
            <td>2 € por pág.</td>
          </tr>
          <tr>
            <th scope="row">entre 5 y 10 páginas</th>
            <td>1.8 € por pág.</td>
          </tr>
          <tr>
            <th scope="row">&gt; 10 páginas</th>
            <td>1.6 € por pág.</td>
          </tr>
          <tr>
            <th scope="row">Blanco y negro</th>
            <td>0 €</td>
          </tr>
          <tr>
            <th scope="row">Color</th>
            <td>0.5 € por foto</td>
          </tr>
          <tr>
            <th scope="row">Resolución &lt;= 300 dpi</th>
            <td>0 € por foto</td>
          </tr>
          <tr>
            <th scope="row">Resolución &gt; 300 dpi</th>
            <td>0.2 € por foto</td>
          </tr>
        </table>

        <h3>Tabla con posibles costes de un folleto impreso (calculada con PHP)</h3>
        <table class="tabla-costes">
          <caption>
            Tabla con posibles costes de un álbum impreso calculada en servidor mediante PHP
          </caption>
          <thead>
            <tr>
              <th scope="col" rowspan="2">Número de páginas</th>
              <th scope="col" rowspan="2">Número de fotos</th>
              <th scope="colgroup" colspan="2">Blanco y negro</th>
              <th scope="colgroup" colspan="2">Color</th>
            </tr>
            <tr>
              <th scope="col">150-300 dpi</th>
              <th scope="col">450-900 dpi</th>
              <th scope="col">150-300 dpi</th>
              <th scope="col">450-900 dpi</th>
            </tr>
          </thead>
          <tbody>
<?php for ($paginas = 1; $paginas <= 15; $paginas++): ?>
<?php
    $fotos = $paginas * PI_FOTOS_POR_PAGINA_FOLLETO;
    $costeBN150 = calcularCosteFolleto($paginas, $fotos, false, false);
    $costeBN450 = calcularCosteFolleto($paginas, $fotos, false, true);
    $costeColor150 = calcularCosteFolleto($paginas, $fotos, true, false);
    $costeColor450 = calcularCosteFolleto($paginas, $fotos, true, true);
?>
            <tr>
              <td><?= $paginas ?></td>
              <td><?= $fotos ?></td>
              <td><?= e(formatearEuros($costeBN150)) ?></td>
              <td><?= e(formatearEuros($costeBN450)) ?></td>
              <td><?= e(formatearEuros($costeColor150)) ?></td>
              <td><?= e(formatearEuros($costeColor450)) ?></td>
            </tr>
<?php endfor; ?>
          </tbody>
        </table>

        <p>
          <button type="button" id="btn-mostrar-costes" aria-expanded="false">
            Mostrar tabla de posibles costes (JavaScript)
          </button>
        </p>
        <div id="contenedor-tabla-costes" hidden></div>
      </section>

      <form action="ad-response.php" method="post" novalidate>
<?php if (!empty($mensajesError)): ?>
        <div class="resumen-errores" role="alert">
          <p class="resumen-errores-titulo">Por favor, corrige los siguientes errores en la solicitud:</p>
          <ul>
<?php foreach ($mensajesError as $msg): ?>
            <li><?= e($msg) ?></li>
<?php endforeach; ?>
          </ul>
        </div>
<?php endif; ?>

        <fieldset>
          <legend>Personalización del folleto</legend>

          <p>
            <em>Los campos marcados con un asterisco (*) son obligatorios.</em>
          </p>

          <p>
            <label for="anuncio">Anuncio propio (*):</label>
            <select id="anuncio" name="anuncio">
              <option value="">Selecciona uno de tus anuncios</option>
<?php foreach ($anunciosUsuario as $anuncioPropio): ?>
<?php
    $galeriaAnuncioPropio = obtenerGaleriaAnuncio((int) $anuncioPropio['id']);
    $numFotosAnuncio = $galeriaAnuncioPropio !== null ? (int) $galeriaAnuncioPropio['total'] : 1;
    $numPaginasAnuncio = calcularPaginasFolleto($numFotosAnuncio);
?>
              <option value="<?= (int) $anuncioPropio['id'] ?>" <?= $anuncioPrevio === (string) $anuncioPropio['id'] ? 'selected' : '' ?>>
                <?= e($anuncioPropio['titulo']) ?> (<?= $numPaginasAnuncio ?> <?= $numPaginasAnuncio === 1 ? 'página' : 'páginas' ?>, <?= $numFotosAnuncio ?> <?= $numFotosAnuncio === 1 ? 'foto' : 'fotos' ?>)
              </option>
<?php endforeach; ?>
            </select>
            <small>Solo puedes solicitar folletos de anuncios publicados por ti.</small>
          </p>

          <p>
            <label for="texto-adicional">
              Texto adicional (opcional, máximo 4000 caracteres):
            </label>
            <textarea
              id="texto-adicional"
              name="texto_adicional"
              rows="6"
            ><?= e($textoAdicionalPrevio) ?></textarea>
          </p>

          <p>
            <label for="color-portada">Color de la portada (*):</label>
            <input
              type="color"
              id="color-portada"
              name="color_portada"
              value="<?= e($colorPrevio) ?>"
            />
          </p>

          <p>
            <label for="copias">Número de copias (1-99) (*):</label>
            <input
              type="text"
              id="copias"
              name="copias"
              value="<?= e($copiasPrevio) ?>"
              placeholder="Ej. 1"
            />
          </p>

          <p>
            <label for="resolucion">Resolución de las fotos (*):</label>
            <input
              type="range"
              id="resolucion"
              name="resolucion"
              min="150"
              max="900"
              step="150"
              value="<?= e($resolucionPrevio) ?>"
            />
            <output id="salida_resolucion"><?= e($resolucionPrevio) ?> DPI</output>
          </p>

          <fieldset>
            <legend>Impresión</legend>
            <p>¿Cómo quieres imprimir el folleto? (*)</p>
            <p>
              <input
                type="radio"
                id="blanco-negro"
                name="impresion"
                value="blanco-negro"
                <?= $impresionPrevio !== 'color' ? 'checked' : '' ?>
              />
              <label for="blanco-negro">Blanco y negro</label>
            </p>
            <p>
              <input
                type="radio"
                id="todo-color"
                name="impresion"
                value="color"
                <?= $impresionPrevio === 'color' ? 'checked' : '' ?>
              />
              <label for="todo-color">A todo color</label>
            </p>

            <p>¿Quieres que aparezca el precio del anuncio? (*)</p>
            <p>
              <input
                type="radio"
                id="con-precio"
                name="mostrar_precio"
                value="si"
                <?= $mostrarPrecioPrevio !== 'no' ? 'checked' : '' ?>
              />
              <label for="con-precio">Sí, imprimir el precio</label>
            </p>
            <p>
              <input
                type="radio"
                id="sin-precio"
                name="mostrar_precio"
                value="no"
                <?= $mostrarPrecioPrevio === 'no' ? 'checked' : '' ?>
              />
              <label for="sin-precio">No imprimir el precio</label>
            </p>
          </fieldset>
        </fieldset>

        <fieldset>
          <legend>Datos del destinatario</legend>

          <p>
            <label for="nombre">Nombre y apellidos (máximo 200 caracteres) (*):</label>
            <input
              type="text"
              id="nombre"
              name="nombre"
              value="<?= e($nombrePrevio) ?>"
              autocomplete="name"
            />
          </p>

          <p>
            <label for="email">Correo electrónico (máximo 254 caracteres) (*):</label>
            <input
              type="text"
              id="email"
              name="email"
              value="<?= e($emailPrevio) ?>"
              autocomplete="email"
              placeholder="ejemplo@dominio.com"
            />
          </p>

          <p>
            <label for="calle">Dirección (*):</label>
            <input
              type="text"
              id="calle"
              name="calle"
              value="<?= e($callePrevio) ?>"
              autocomplete="address-line1"
              placeholder="Calle"
            />
            <input
              type="text"
              id="numero"
              name="numero"
              value="<?= e($numeroPrevio) ?>"
              placeholder="Número"
            />
            <input
              type="text"
              id="piso"
              name="piso"
              value="<?= e($pisoPrevio) ?>"
              placeholder="Piso"
            />
            <input
              type="text"
              id="puerta"
              name="puerta"
              value="<?= e($puertaPrevio) ?>"
              placeholder="Puerta"
            />
            <input
              type="text"
              id="codigo-postal"
              name="codigo_postal"
              value="<?= e($cpPrevio) ?>"
              placeholder="Código postal"
              autocomplete="postal-code"
            />
            <select id="localidad" name="localidad">
              <option value="">Localidad</option>
              <option value="Alicante" <?= $localidadPrevio === 'Alicante' ? 'selected' : '' ?>>Alicante</option>
              <option value="Elche" <?= $localidadPrevio === 'Elche' ? 'selected' : '' ?>>Elche</option>
              <option value="Benidorm" <?= $localidadPrevio === 'Benidorm' ? 'selected' : '' ?>>Benidorm</option>
              <option value="San Vicente del Raspeig" <?= $localidadPrevio === 'San Vicente del Raspeig' ? 'selected' : '' ?>>San Vicente del Raspeig</option>
            </select>
            <select id="provincia" name="provincia">
              <option value="">Provincia</option>
              <option value="Alicante" <?= $provinciaPrevio === 'Alicante' ? 'selected' : '' ?>>Alicante</option>
              <option value="Valencia" <?= $provinciaPrevio === 'Valencia' ? 'selected' : '' ?>>Valencia</option>
              <option value="Castellón" <?= $provinciaPrevio === 'Castellón' ? 'selected' : '' ?>>Castellón</option>
            </select>
<?php
$textoOpcionVaciaPais = 'País';
$paisObligatorio = false;
require __DIR__ . '/includes/select_paises.php';
?>
          </p>

          <p>
            <label for="telefono">Teléfono (opcional):</label>
            <input
              type="text"
              id="telefono"
              name="telefono"
              value="<?= e($telefonoPrevio) ?>"
              autocomplete="tel"
            />
          </p>

          <p>
            <label for="fecha-recepcion">
              Fecha aproximada de recepción (opcional):
            </label>
            <input
              type="text"
              id="fecha-recepcion"
              name="fecha_recepcion"
              value="<?= e($fechaRecepcionPrevio) ?>"
              placeholder="AAAA-MM-DD"
            />
          </p>
        </fieldset>

        <p>
          <button type="submit">Solicitar folleto</button>
          <button type="reset">Limpiar formulario</button>
        </p>
      </form>
<?php
require_once __DIR__ . '/includes/pie.php';
?>
