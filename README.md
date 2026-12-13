Aquí tienes una guía enfocada en la **defensa de la Práctica 10**, dividida en qué cambia respecto a la Práctica 9, qué preguntas técnicas suelen hacer (con las respuestas exactas basadas en tu código) y qué pruebas suelen hacer en directo.

---

### 1. Qué cambia respecto a la Práctica 9

En la Práctica 9 la web solo hacía consultas de lectura (`SELECT`). En la **Práctica 10** pasa a tener **escritura completa (`INSERT`, `UPDATE`, `DELETE`)** y **validación estricta en PHP en el servidor**:

- **Validación aislada y formularios compartidos**:
  - Usuarios: [includes/validar_usuario.php](file:///c:/xampp/htdocs/DAW/prac2/includes/validar_usuario.php) + [includes/formulario_usuario.php](file:///c:/xampp/htdocs/DAW/prac2/includes/formulario_usuario.php) compartidos entre registro ([register.php](file:///c:/xampp/htdocs/DAW/prac2/register.php) → [register-response.php](file:///c:/xampp/htdocs/DAW/prac2/register-response.php)) y edición ([mis-datos.php](file:///c:/xampp/htdocs/DAW/prac2/mis-datos.php) → [mis-datos-respuesta.php](file:///c:/xampp/htdocs/DAW/prac2/mis-datos-respuesta.php)).
  - Anuncios: [includes/validar_anuncio.php](file:///c:/xampp/htdocs/DAW/prac2/includes/validar_anuncio.php) + [includes/formulario_anuncio.php](file:///c:/xampp/htdocs/DAW/prac2/includes/formulario_anuncio.php) compartidos entre creación ([crear-anuncio.php](file:///c:/xampp/htdocs/DAW/prac2/crear-anuncio.php) → [crear-anuncio-respuesta.php](file:///c:/xampp/htdocs/DAW/prac2/crear-anuncio-respuesta.php)) y modificación ([modificar-anuncio.php](file:///c:/xampp/htdocs/DAW/prac2/modificar-anuncio.php) → [modificar-anuncio-respuesta.php](file:///c:/xampp/htdocs/DAW/prac2/modificar-anuncio-respuesta.php)).
- **Nuevas operaciones en la parte privada**:
  - **Configurar estilo**: [configurar.php](file:///c:/xampp/htdocs/DAW/prac2/configurar.php) → [configurar-respuesta.php](file:///c:/xampp/htdocs/DAW/prac2/configurar-respuesta.php) (`UPDATE Usuarios SET Estilo = ?`).
  - **Darme de baja**: [darme-de-baja.php](file:///c:/xampp/htdocs/DAW/prac2/darme-de-baja.php) → [darme-de-baja-respuesta.php](file:///c:/xampp/htdocs/DAW/prac2/darme-de-baja-respuesta.php) (resumen de anuncios/fotos + contraseña actual + borrado en transacción + cierre de sesión y cookies).
  - **Eliminar anuncio**: [eliminar-anuncio.php](file:///c:/xampp/htdocs/DAW/prac2/eliminar-anuncio.php) → [eliminar-anuncio-respuesta.php](file:///c:/xampp/htdocs/DAW/prac2/eliminar-anuncio-respuesta.php).
  - **Añadir y eliminar foto**: [anadir-foto.php](file:///c:/xampp/htdocs/DAW/prac2/anadir-foto.php) → [anadir-foto-respuesta.php](file:///c:/xampp/htdocs/DAW/prac2/anadir-foto-respuesta.php), y [eliminar-foto.php](file:///c:/xampp/htdocs/DAW/prac2/eliminar-foto.php) → [eliminar-foto-respuesta.php](file:///c:/xampp/htdocs/DAW/prac2/eliminar-foto-respuesta.php).
- **Páginas actualizadas con `INSERT`**:
  - **Solicitar folleto**: [create-ad.php](file:///c:/xampp/htdocs/DAW/prac2/create-ad.php) y [ad-response.php](file:///c:/xampp/htdocs/DAW/prac2/ad-response.php) (ahora calcula páginas con constante configurable e inserta en `Solicitudes`).
  - **Enviar mensaje**: [message-sent.php](file:///c:/xampp/htdocs/DAW/prac2/message-sent.php) (ahora inserta en `Mensajes`).
- **Centralización de escritura en BD**: `ejecutarSentenciaModificacion()` en [includes/funciones.php](file:///c:/xampp/htdocs/DAW/prac2/includes/funciones.php).

---

### 2. Preguntas clave que te pueden hacer en la defensa

#### A. Validación en el servidor (PHP)
1. **¿Por qué habéis desactivado las validaciones HTML y JS?**
   - Porque la validación en cliente es solo para usabilidad: cualquiera puede desactivar JS, quitar `required` con las DevTools o enviar peticiones POST directas. Desactivarlas (`novalidate`, sin `required`/`min`/`max`) permite demostrar en la defensa que el servidor valida todo con PHP y nunca falla ni PHP ni MySQL ante datos erróneos.
2. **¿Qué métodos de validación de PHP habéis combinado?** (el enunciado pide combinar los 3)
   - **Expresiones regulares PCRE (`preg_match`)**: formato de usuario (`/^[A-Za-z][A-Za-z0-9]{2,14}$/`), contraseña, subdominios/parte local del email, prefijos redundantes en texto alternativo, color hexadecimal, teléfono. *(Nunca `ereg`/`eregi`, que son POSIX obsoletas/eliminadas en PHP 7).*
   - **Funciones de filtrado (`filter_var`)**: `FILTER_VALIDATE_INT` con `min_range`/`max_range` (sexo, copias, habitaciones, baños, planta, año, IDs), `FILTER_VALIDATE_FLOAT` (precio, superficie), `FILTER_VALIDATE_EMAIL` (email).
   - **Validación programada a medida**: `checkdate()` + `DateTimeImmutable` para comprobar mayoría de edad exacta (`>= 18` años cumplidos el mismo día), comparación de contraseñas (`===`), unicidad de usuario y existencia de claves ajenas en BD (`existePais()`, `existeTipoAnuncio()`, etc.).
3. **¿Cómo validáis el texto alternativo de las fotos?**
   - Con `validarTextoAlternativo()` en [includes/funciones.php](file:///c:/xampp/htdocs/DAW/prac2/includes/funciones.php): obligatorio, longitud mínima de 10 caracteres (coincide con el `CHECK (CHAR_LENGTH(Alternativo) >= 10)` de [pibd.sql](file:///c:/xampp/htdocs/DAW/prac2/pibd.sql)), máxima de 255, y rechaza prefijos redundantes (`foto`, `imagen`, `texto`, `gráfico`, etc.) porque los lectores de pantalla ya anuncian que es una imagen. Nunca se genera un texto automático.
4. **¿Qué diferencia hay entre el formulario de Registro y el de "Mis datos"?**
   - Comparten [includes/formulario_usuario.php](file:///c:/xampp/htdocs/DAW/prac2/includes/formulario_usuario.php) y [includes/validar_usuario.php](file:///c:/xampp/htdocs/DAW/prac2/includes/validar_usuario.php), pero:
     - En **Registro**, `Contraseña` y `Repetir contraseña` son obligatorias.
     - En **Mis datos**, aparecen como `Nueva contraseña` y `Repetir nueva contraseña` **vacíos** (solo se validan y actualizan si el usuario escribe algo), y se exige **`Contraseña actual`** verificada con `password_verify()` para impedir que alguien con acceso a una sesión abierta modifique la cuenta.
     - Además, al comprobar unicidad de `NomUsuario`, en "Mis datos" se excluye el propio `IdUsuario` (`WHERE NomUsuario = ? AND IdUsuario <> ?`).

#### B. Base de datos, `mysqli` y seguridad
5. **¿Cómo evitáis la inyección SQL?**
   - Usando `mysqli` (interfaz orientada a objetos, nunca la extensión obsoleta `mysql`) con **sentencias preparadas** (`$mysqli->prepare()`, `bind_param()` con tipos `i`, `d`, `s`, y `execute()`) en `ejecutarConsultaSelect()` y `ejecutarSentenciaModificacion()`.
6. **¿Para qué sirve `insert_id` (`mysqli_insert_id()`) en tu práctica?**
   - Al crear un anuncio en [crear-anuncio-respuesta.php](file:///c:/xampp/htdocs/DAW/prac2/crear-anuncio-respuesta.php), recuperamos el `IdAnuncio` autogenerado (`$insercion['insert_id']`) para enlazar directamente a `anadir-foto.php?anuncio=ID` e invitar al usuario a subir la primera foto a ese anuncio concreto (y también mostramos el ID de solicitud en [ad-response.php](file:///c:/xampp/htdocs/DAW/prac2/ad-response.php)).
7. **¿Cómo protegéis que un usuario no modifique ni borre anuncios o fotos de otro usuario?**
   - Control de acceso a dos niveles: en la vista solo mostramos botones de modificar/eliminar si `id_usuario === obtenerIdUsuarioActual()`, y **en el servidor** (`modificar-anuncio*.php`, `eliminar-anuncio*.php`, `anadir-foto-respuesta.php`, `eliminar-foto*.php`, `ad-response.php`) se vuelve a comprobar la propiedad antes de consultar/modificar y las sentencias SQL incluyen `WHERE IdAnuncio = ? AND Usuario = ?` (o `INNER JOIN Anuncios a ... WHERE a.Usuario = ?`).
8. **¿Qué ocurre con la cookie "Recuérdame" si el usuario cambia su nombre de usuario o contraseña en "Mis datos"?** *(Pregunta explícita de la pág. 3 del PDF)*
   - No modificamos la cookie. Como `generarTokenRecordar()` en [includes/funciones.php](file:///c:/xampp/htdocs/DAW/prac2/includes/funciones.php) firma con HMAC `IdUsuario | NomUsuario | ClaveHash`, al cambiar el usuario o la contraseña el token guardado en la cookie deja de coincidir automáticamente en el siguiente acceso y la aplicación limpia la cookie y pide las nuevas credenciales.

#### C. Detalles de diseño específicos del enunciado
9. **¿Por qué al cambiar de estilo en "Configurar" la propia página de confirmación ya se ve con el estilo nuevo?**
   - Porque en [configurar-respuesta.php](file:///c:/xampp/htdocs/DAW/prac2/configurar-respuesta.php) hacemos el `UPDATE Usuarios SET Estilo = ?` y actualizamos `$_SESSION['estilo']` **antes** de hacer `require_once 'includes/cabecera.php'`, que es quien imprime el `<link rel="stylesheet">`.
10. **¿Cómo calculáis las páginas y el coste del folleto?**
    - Con una constante fácilmente modificable `PI_FOTOS_POR_PAGINA_FOLLETO = 3` y `calcularPaginasFolleto($numFotos)` (`ceil($fotos / 3)`). Por ejemplo, 7 fotos → `ceil(7/3) = 3` páginas. Luego `calcularCosteFolleto()` aplica los tramos de páginas, color y resolución, y se multiplica por el número de copias antes de guardar `Coste` en `Solicitudes`.
11. **¿Cómo funcionan los borrados (en cascada vs. manual vs. lógico) y qué pasa con los ficheros de fotos?**
    - En [pibd.sql](file:///c:/xampp/htdocs/DAW/prac2/pibd.sql) las tablas usan motor **InnoDB** con claves ajenas `ON DELETE CASCADE`; además, `eliminarAnuncioCompletoBD()` y `eliminarUsuarioCompletoBD()` ejecutan los borrados en orden dentro de una **transacción** (`begin_transaction()` / `commit()` / `rollback()`), garantizando integridad atómica.
    - Al dar de baja un usuario también se borran sus mensajes enviados y recibidos (nota 13 del PDF).
    - **Borrado físico de fotos**: en esta práctica **no** se borran archivos del disco (ni se usa `move_uploaded_file()` al subir), por lo que queda "basura" en el servidor hasta la práctica siguiente.
    - **Borrado lógico (*soft delete*)**: consiste en no usar `DELETE`, sino añadir una columna flag (ej. `es_borrado`) y actualizarla con `UPDATE`, filtrando ese flag en todos los `SELECT`. No se pide implementarlo, pero pueden preguntar el concepto.

---

### 3. Pruebas que casi seguro te harán en vivo (tenlas listas)
- **Arrancar Apache y MySQL en XAMPP** y entrar siempre por `http://localhost/...` (nunca `file:///`).
- **Registro fallido**: meter un menor de 18 años (p. ej. mañana hace 18 años), fecha inexistente (`31/02/2000`), email mal formado (`a..b@c.es`), contraseña sin mayúscula o sin número, usuario empezando por número.
- **Datos erróneos en anuncios/folleto**: escribir texto (`"hola"`) en `precio`, `superficie`, `habitaciones`, `copias` o `fecha` → debe mostrar errores amigables, nunca un error de PHP/MySQL.
- **Añadir foto**: intentar poner `"Foto de la cocina bonita"` o `"Corta"` como texto alternativo → debe rechazarlo.
- **Cambiar estilo**: cambiar estilo en `configurar.php` → la propia `configurar-respuesta.php` ya debe verse cambiada, y al cerrar sesión y volver a entrar debe conservarse.
- **Cambiar contraseña en "Mis datos"**: intentar guardar sin contraseña actual (debe fallar), luego con contraseña actual correcta (debe guardar).
- **Darme de baja**: comprobar que muestra el listado de anuncios con el nº de fotos de cada uno y totales, que exige contraseña actual, y que tras confirmar cierra sesión y el usuario ya no puede entrar.

Si quieres repasar algún archivo concreto o practicar preguntas tipo examen oral sobre alguna parte del código, dímelo.