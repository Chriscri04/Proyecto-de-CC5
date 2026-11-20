# Cambios locales: sesión y consultas

Estos cambios se prepararon y probaron en Wamp. No se publicaron en InfinityFree ni modificaron la base de datos.

## Acceso

- `login/auth.php` verifica `IdUsuario` en la sesión `contabilidad_login` antes de mostrar contenido o ejecutar operaciones. Sin sesión, redirige al login y termina la ejecución.
- Los 14 archivos PHP contables existentes y los tres menús privados cargan esa comprobación.
- El login redirige ahora a `main/index.php`.
- El menú envía un token al cerrar sesión y `login/logout.php` lo valida antes de destruir la sesión.
- Los créditos, el login y el registro siguen siendo públicos.

## Menús

El contenido original se conserva en estos archivos PHP:

| Dirección anterior | Menú protegido |
| --- | --- |
| `main/index.html` | `main/index.php` |
| `Cuentas-Contables/Cuentas-Contables.html` | `Cuentas-Contables/Cuentas-Contables.php` |
| `Reportes/reportes.html` | `Reportes/reportes.php` |

Los tres HTML anteriores son ahora redirecciones de compatibilidad. No contienen formularios ni datos privados. También se actualizaron los enlaces internos, incluido el regreso desde créditos.

## Consultas

En las conexiones contables, la base local se escribe `contabilidad`. Las consultas usan `cuentascontables`, `partidascontables` y `registroscontables`, igual que las tablas importadas. No se cambiaron los nombres de columnas ni las operaciones contables.

## Antes de copiar al hosting

La copia local mantiene `localhost`, `root` y contraseña vacía. No sobrescribir las conexiones de InfinityFree con esos valores. Preparar una copia de despliegue y conservar los datos del hosting y los favicons añadidos allí; no guardar contraseñas del hosting en Git.

Se deben llevar juntos los siguientes cambios:

- `login/auth.php`, `login/index.php` y `login/logout.php`.
- `main/index.php`, `main/index.html` y `main/creditos.html`.
- Los seis PHP de `Cuentas-Contables/` y `Cuentas-Contables.html`.
- Los seis PHP de `Partidas-Contables/`.
- Los cuatro PHP de `Reportes/` y `reportes.html`.

El registro es un cambio previo independiente: requiere `login/registro.php` y la columna `Correo` en `usuarios`.

## Verificación

- Sintaxis PHP correcta.
- Bloqueo de peticiones GET y POST sin sesión en las 17 rutas privadas.
- Inicio de sesión y carga de nueve páginas de lectura, incluidos los tres reportes.
- Rechazo de cierre de sesión con token incorrecto.
- Cierre de sesión, bloqueo posterior de las 17 rutas e invalidación de la sesión anterior.

## Aislamiento por usuario

Las tres tablas contables requieren `IdUsuario` y las claves primarias compuestas que se agregaron manualmente. El código obtiene ese identificador de la sesión, nunca del formulario. Las altas, lecturas, modificaciones, eliminaciones y los tres reportes quedan limitados al propietario; las uniones comparan también `IdUsuario`.

`Partidas-Contables/validarMovimientos.php` es necesario tanto para crear como para editar partidas. Comprueba que todas las cuentas pertenezcan al usuario antes de guardar cambios. Debe copiarse junto con los demás PHP de esa carpeta. Las consultas usan `mysqli_execute_query`, disponible desde PHP 8.2.

La sintaxis PHP fue verificada. La prueba funcional con dos usuarios no se pudo ejecutar por el bloqueo de conexión del entorno y la falta de autorización para ejecutarla fuera de él. No se insertaron datos de prueba.

Para verificar en Wamp: iniciar sesión con A y crear dos cuentas y una partida balanceada; entrar con B y comprobar que listas y reportes estén vacíos; crear con B los mismos números usando nombres distintos; comprobar que editar o eliminar los datos de A no cambie los de B. Probar también acceder desde B al formulario de una cuenta o partida que exista únicamente para A: debe indicar que no está disponible.

Este cambio no agrega borrado en cascada ni protección CSRF a las operaciones contables existentes. No se modificó InfinityFree; antes de subir estos archivos, su base debe tener también las columnas y claves compuestas de usuario.
