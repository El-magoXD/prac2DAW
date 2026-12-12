<?php
/**
 * Práctica 7, 8, 9 y 10 - Página "Crear anuncio" (crear-anuncio.php - parte privada).
 * Reutiliza el formulario común includes/formulario_anuncio.php compartido con modificar-anuncio.php.
 */
require_once __DIR__ . '/includes/funciones.php';
exigirAutenticacion();

$tituloPagina = 'Crear anuncio | PI - Pisos e Inmuebles';
$esPaginaPrivada = true;

require_once __DIR__ . '/includes/cabecera.php';
require_once __DIR__ . '/includes/inicio.php';

$flashCrear = obtenerFlash('crear_anuncio_error', []);

$valoresAnuncio = [
    'tipo_anuncio'       => $flashCrear['tipo_anuncio'] ?? '',
    'tipo_vivienda'      => $flashCrear['tipo_vivienda'] ?? '',
    'titulo'             => $flashCrear['titulo'] ?? '',
    'precio'             => $flashCrear['precio'] ?? '',
    'ciudad'             => $flashCrear['ciudad'] ?? '',
    'pais'               => $flashCrear['pais'] ?? '',
    'texto'              => $flashCrear['texto'] ?? '',
    'alt_foto_principal' => $flashCrear['alt_foto_principal'] ?? '',
    'superficie'         => $flashCrear['superficie'] ?? '',
    'habitaciones'       => $flashCrear['habitaciones'] ?? '',
    'banos'              => $flashCrear['banos'] ?? '',
    'planta'             => $flashCrear['planta'] ?? '',
    'anio_construccion'  => $flashCrear['anio_construccion'] ?? '',
];

$erroresAnuncio = $flashCrear;
$modoFormularioAnuncio = 'crear';
$accionFormularioAnuncio = 'crear-anuncio-respuesta.php';
?>
      <section>
        <h2>Crear un nuevo anuncio</h2>
        <p>Rellena la información general y las características del inmueble que deseas publicar:</p>

<?php
require __DIR__ . '/includes/formulario_anuncio.php';
?>
      </section>
<?php
require_once __DIR__ . '/includes/pie.php';
?>
