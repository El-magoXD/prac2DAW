<?php
/**
 * Práctica 10 - Código de filtrado y validación de anuncios aislado en un fichero independiente
 * para compartirlo entre "Respuesta Página Crear anuncio" y "Respuesta Página Modificar anuncio".
 */

/**
 * Valida y filtra todos los campos del formulario de creación o modificación de un anuncio.
 *
 * @param array      $datos         Datos recibidos por POST.
 * @param array      $archivos      Ficheros recibidos en $_FILES.
 * @param string     $modo          'crear' o 'modificar'.
 * @param array|null $anuncioActual Datos actuales del anuncio cuando $modo === 'modificar'.
 * @return array{errores:array, datos:array}
 */
function validarDatosAnuncio(array $datos, array $archivos, $modo = 'crear', ?array $anuncioActual = null)
{
    $esModificar = ($modo === 'modificar');

    $tipoAnuncioRaw = trim((string) ($datos['tipo_anuncio'] ?? ''));
    $tipoViviendaRaw = trim((string) ($datos['tipo_vivienda'] ?? ''));
    $titulo = trim((string) ($datos['titulo'] ?? ''));
    $precioRaw = str_replace(',', '.', trim((string) ($datos['precio'] ?? '')));
    $ciudad = trim((string) ($datos['ciudad'] ?? ''));
    $paisRaw = trim((string) ($datos['pais'] ?? ''));
    $texto = trim((string) ($datos['texto'] ?? ''));
    $altFotoPrincipal = trim((string) ($datos['alt_foto_principal'] ?? ''));
    $superficieRaw = str_replace(',', '.', trim((string) ($datos['superficie'] ?? '')));
    $habitacionesRaw = trim((string) ($datos['habitaciones'] ?? ''));
    $banosRaw = trim((string) ($datos['banos'] ?? ''));
    $plantaRaw = trim((string) ($datos['planta'] ?? ''));
    $anioRaw = trim((string) ($datos['anio_construccion'] ?? ''));

    $errores = [
        'err_tipo_anuncio'  => '',
        'err_tipo_vivienda' => '',
        'err_titulo'        => '',
        'err_precio'        => '',
        'err_ciudad'        => '',
        'err_pais'          => '',
        'err_texto'         => '',
        'err_foto_principal'=> '',
        'err_alt_principal' => '',
        'err_superficie'    => '',
        'err_habitaciones'  => '',
        'err_banos'         => '',
        'err_planta'        => '',
        'err_anio'          => '',
        'mensajes'          => [],
    ];

    // 1. Tipo de anuncio
    $tipoAnuncioInt = filter_var($tipoAnuncioRaw, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1],
    ]);
    if ($tipoAnuncioInt === false || !existeTipoAnuncio((int) $tipoAnuncioInt)) {
        $errores['err_tipo_anuncio'] = 'Debes seleccionar un tipo de anuncio válido.';
        $errores['mensajes'][] = $errores['err_tipo_anuncio'];
    }

    // 2. Tipo de vivienda
    $tipoViviendaInt = filter_var($tipoViviendaRaw, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1],
    ]);
    if ($tipoViviendaInt === false || !existeTipoVivienda((int) $tipoViviendaInt)) {
        $errores['err_tipo_vivienda'] = 'Debes seleccionar un tipo de vivienda válido.';
        $errores['mensajes'][] = $errores['err_tipo_vivienda'];
    }

    // 3. Título obligatorio
    if (!tieneContenidoSinEspacios($titulo)) {
        $errores['err_titulo'] = 'El campo "Título del anuncio" es obligatorio y no puede estar vacío.';
    } elseif (mb_strlen($titulo, 'UTF-8') > 200) {
        $errores['err_titulo'] = 'El título del anuncio no puede superar los 200 caracteres.';
    }
    if ($errores['err_titulo'] !== '') {
        $errores['mensajes'][] = $errores['err_titulo'];
    }

    // 4. Precio numérico >= 0
    $precioFloat = filter_var($precioRaw, FILTER_VALIDATE_FLOAT);
    if ($precioRaw === '' || $precioFloat === false || !is_finite((float) $precioFloat) || (float) $precioFloat < 0 || (float) $precioFloat > 9999999999.99) {
        $errores['err_precio'] = 'El campo "Precio" debe ser un número mayor o igual que 0.';
        $errores['mensajes'][] = $errores['err_precio'];
    }

    // 5. Ciudad obligatoria
    if (!tieneContenidoSinEspacios($ciudad)) {
        $errores['err_ciudad'] = 'El campo "Ciudad" es obligatorio y no puede estar vacío.';
    } elseif (mb_strlen($ciudad, 'UTF-8') > 100) {
        $errores['err_ciudad'] = 'La ciudad no puede superar los 100 caracteres.';
    }
    if ($errores['err_ciudad'] !== '') {
        $errores['mensajes'][] = $errores['err_ciudad'];
    }

    // 6. País obligatorio y existente en BD
    $paisInt = filter_var($paisRaw, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1],
    ]);
    if ($paisInt === false || !existePais((int) $paisInt)) {
        $errores['err_pais'] = 'Debes seleccionar un país válido de la lista.';
        $errores['mensajes'][] = $errores['err_pais'];
    }

    // 7. Texto descriptivo obligatorio
    if (!tieneContenidoSinEspacios($texto)) {
        $errores['err_texto'] = 'El campo "Texto descriptivo" es obligatorio y no puede estar vacío.';
    } elseif (mb_strlen($texto, 'UTF-8') > 65000) {
        $errores['err_texto'] = 'El texto descriptivo es demasiado largo.';
    }
    if ($errores['err_texto'] !== '') {
        $errores['mensajes'][] = $errores['err_texto'];
    }

    // 8. Foto principal (opcional; no se almacena físicamente el archivo en esta práctica)
    $fotoPrincipalFinal = ($esModificar && $anuncioActual !== null && !empty($anuncioActual['foto_principal']))
        ? (string) $anuncioActual['foto_principal']
        : 'img/piso.jpg';

    if (isset($archivos['foto_principal']) && is_array($archivos['foto_principal'])) {
        $nombreFotoOrig = trim((string) ($archivos['foto_principal']['name'] ?? ''));
        if ($nombreFotoOrig !== '') {
            $rutaFoto = sanearNombreImagenSubida($nombreFotoOrig);
            if ($rutaFoto === '') {
                $errores['err_foto_principal'] = 'El archivo de la foto principal no es válido (usa jpg, jpeg, png, gif, webp, svg o avif).';
                $errores['mensajes'][] = $errores['err_foto_principal'];
            } else {
                $fotoPrincipalFinal = $rutaFoto;
            }
        }
    }

    // 9. Texto alternativo obligatorio, >= 10 caracteres y sin prefijo redundante
    $errAlt = validarTextoAlternativo($altFotoPrincipal, 'Texto alternativo de la foto principal');
    if ($errAlt !== '') {
        $errores['err_alt_principal'] = $errAlt;
        $errores['mensajes'][] = $errAlt;
    }

    // 10. Superficie (> 0)
    $superficieFloat = filter_var($superficieRaw, FILTER_VALIDATE_FLOAT);
    if ($superficieRaw === '' || $superficieFloat === false || !is_finite((float) $superficieFloat) || (float) $superficieFloat <= 0 || (float) $superficieFloat > 99999999.99) {
        $errores['err_superficie'] = 'El campo "Superficie" debe ser un número positivo mayor que 0.';
        $errores['mensajes'][] = $errores['err_superficie'];
    }

    // 11. Habitaciones (entero 0..100)
    $habitacionesInt = filter_var($habitacionesRaw, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 0, 'max_range' => 100],
    ]);
    if ($habitacionesRaw === '' || $habitacionesInt === false) {
        $errores['err_habitaciones'] = 'El campo "Número de habitaciones" debe ser un número entero entre 0 y 100.';
        $errores['mensajes'][] = $errores['err_habitaciones'];
    }

    // 12. Baños (entero 0..100)
    $banosInt = filter_var($banosRaw, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 0, 'max_range' => 100],
    ]);
    if ($banosRaw === '' || $banosInt === false) {
        $errores['err_banos'] = 'El campo "Número de baños" debe ser un número entero entre 0 y 100.';
        $errores['mensajes'][] = $errores['err_banos'];
    }

    // 13. Planta (entero -20..200)
    $plantaInt = filter_var($plantaRaw, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => -20, 'max_range' => 200],
    ]);
    if ($plantaRaw === '' || $plantaInt === false) {
        $errores['err_planta'] = 'El campo "Planta" debe ser un número entero válido (entre -20 y 200).';
        $errores['mensajes'][] = $errores['err_planta'];
    }

    // 14. Año de construcción
    $anioMaximo = (int) date('Y') + 5;
    $anioInt = filter_var($anioRaw, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1500, 'max_range' => $anioMaximo],
    ]);
    if ($anioRaw === '' || $anioInt === false) {
        $errores['err_anio'] = "El campo \"Año de construcción\" debe ser un año entero entre 1500 y $anioMaximo.";
        $errores['mensajes'][] = $errores['err_anio'];
    }

    return [
        'errores' => $errores,
        'datos'   => [
            'tipo_anuncio'       => ($tipoAnuncioInt !== false) ? (int) $tipoAnuncioInt : 0,
            'tipo_vivienda'      => ($tipoViviendaInt !== false) ? (int) $tipoViviendaInt : 0,
            'titulo'             => $titulo,
            'precio'             => ($precioFloat !== false) ? round((float) $precioFloat, 2) : 0.0,
            'ciudad'             => $ciudad,
            'pais'               => ($paisInt !== false) ? (int) $paisInt : 0,
            'texto'              => $texto,
            'foto_principal'     => $fotoPrincipalFinal,
            'alt_foto_principal' => $altFotoPrincipal,
            'superficie'         => ($superficieFloat !== false) ? round((float) $superficieFloat, 2) : 0.0,
            'habitaciones'       => ($habitacionesInt !== false) ? (int) $habitacionesInt : 0,
            'banos'              => ($banosInt !== false) ? (int) $banosInt : 0,
            'planta'             => ($plantaInt !== false) ? (int) $plantaInt : 0,
            'anio_construccion'  => ($anioInt !== false) ? (int) $anioInt : 0,
        ],
    ];
}
