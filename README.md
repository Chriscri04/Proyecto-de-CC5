<div align="center">

# 🏦 ChepeYaNoTePresta 🤓

### Tus cuentas en orden y tu contabilidad en un solo lugar

Aplicación web académica de contabilidad desarrollada con **PHP y MySQL**.

[![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://www.mysql.com/)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)](https://getbootstrap.com/)
[![InfinityFree](https://img.shields.io/badge/Deploy-InfinityFree-00A6C7?style=for-the-badge)](https://www.infinityfree.com/)

[Abrir aplicación](https://chepeyanotepresta.infy.click/) · [Funciones](#-funciones) · [Ejecución local](#-ejecución-local) · [Despliegue](#-despliegue-en-infinityfree) · [Contribuciones](#-contribuciones)

</div>

## 📘 Sobre el proyecto

**ChepeYaNoTePresta** permite registrar operaciones contables desde un navegador. El proyecto integra una aplicación PHP, sesiones de usuario y una base de datos MySQL para administrar cuentas, partidas y reportes.

Cada usuario trabaja con información independiente. Las cuentas, partidas y movimientos se relacionan con el identificador guardado en la sesión, por lo que dos usuarios pueden utilizar los mismos números contables sin mezclar sus datos.

## ✨ Funciones

| Módulo | Funciones principales |
| --- | --- |
| 🔐 **Usuarios** | Crear una cuenta, iniciar sesión, proteger las páginas privadas y cerrar sesión. |
| 🧮 **Cuentas contables** | Agregar, listar, modificar y eliminar cuentas de activo, pasivo, capital, ingreso o gasto. |
| 📝 **Partidas contables** | Registrar partidas con fecha, descripción y movimientos de debe y haber. Validar cuentas, montos y cuadre antes de guardar. |
| 📊 **Reportes** | Consultar el libro diario, libro mayor y balance de saldos del usuario conectado. |

## ☁️ Arquitectura del despliegue

La aplicación está publicada mediante el hosting web administrado de **InfinityFree**. El proveedor ejecuta Apache y PHP, ofrece el subdominio público y proporciona el servicio MySQL. El equipo administra el código, la estructura de la base de datos y las credenciales de conexión.

```text
Navegador
    │ HTTPS
    ▼
Subdominio de InfinityFree
    │
    ▼
Apache y PHP ── MySQLi ── Base de datos MySQL
```

Este despliegue tiene características cercanas a PaaS porque no requiere administrar una máquina virtual ni instalar el sistema operativo. InfinityFree se presenta principalmente como hosting compartido y el proyecto no utiliza Amazon EC2.

## 🛠️ Tecnologías

- **PHP 8.2 o superior y MySQLi** para procesar formularios y acceder a los datos.
- **MySQL** para almacenar usuarios, cuentas, partidas y movimientos.
- **HTML, CSS y JavaScript** para la estructura y la interacción.
- **Bootstrap 5.3 y Font Awesome 6.4** para componentes visuales e iconos.
- **WampServer y phpMyAdmin** para el entorno y la base de datos local.
- **InfinityFree** para el hosting público, el subdominio y la base de datos remota.

## 🚀 Ejecución local

### 1 Preparar WampServer

Inicia Apache y MySQL desde WampServer. El proyecto local se ha utilizado con PHP 8.3 y requiere la extensión `mysqli`.

### 2 Descargar el proyecto

```powershell
cd C:\wamp64\www
git clone https://github.com/Chriscri04/Proyecto-de-CC5.git
```

También puedes descargar el repositorio como ZIP y extraerlo en:

```text
C:\wamp64\www\Proyecto-de-CC5
```

### 3 Preparar la base de datos

Crea la base `contabilidad` en phpMyAdmin e importa un respaldo compatible o crea las tablas con la estructura del proyecto.

| Tabla | Campos principales |
| --- | --- |
| `usuarios` | `IdUsuario`, `Usuario`, `Nombre`, `Correo` y `PasswordHash`. |
| `cuentascontables` | `IdUsuario`, `NumCuenta`, `NombreCuenta` y `Tipo`. |
| `partidascontables` | `IdUsuario`, `NumPartida`, `Fecha` y `Descripcion`. |
| `registroscontables` | `IdUsuario`, `NumPartida`, `NumCuenta`, `DebeHaber` y `Valor`. |

Las tablas contables utilizan claves compuestas con `IdUsuario` para permitir que cada usuario mantenga su propia numeración.

La configuración local utilizada por los archivos PHP es:

| Parámetro | Valor local |
| --- | --- |
| Servidor | `localhost` |
| Usuario de MySQL | `root` |
| Contraseña | Vacía |
| Base de datos | `contabilidad` |

### 4 Abrir la aplicación

[http://localhost/Proyecto-de-CC5/](http://localhost/Proyecto-de-CC5/)

La raíz redirige al inicio de sesión. Puedes crear un usuario desde el formulario de registro; la contraseña se almacena mediante `password_hash()` y se comprueba con `password_verify()`.

## 🌐 Despliegue en InfinityFree

El despliegue actual se realiza manualmente:

1. Los archivos del proyecto se cargan en `htdocs` desde el administrador de archivos de InfinityFree.
2. La base local se exporta desde phpMyAdmin y se importa en la base MySQL remota.
3. Las llamadas a `mysqli_connect()` se configuran con el host, usuario, contraseña y nombre de la base proporcionados por InfinityFree.
4. La aplicación se verifica desde el subdominio público.

No guardes la contraseña de MySQL del hosting en Git. Mantén una copia local con la configuración de WampServer y prepara por separado los archivos que se publicarán.

## 📂 Estructura del proyecto

```text
Proyecto-de-CC5/
├── login/
│   ├── auth.php
│   ├── index.php
│   ├── registro.php
│   ├── logout.php
│   ├── login.css
│   └── login.js
├── main/
│   ├── index.php
│   ├── creditos.html
│   └── main.css
├── Cuentas-Contables/
├── Partidas-Contables/
│   └── validarMovimientos.php
├── Reportes/
├── Icono/
├── Documentacion/
├── LICENSE
└── README.md
```

Los archivos HTML de los menús anteriores se conservan como redirecciones de compatibilidad hacia sus versiones PHP protegidas.

## 🤝 Contribuciones

Las correcciones y mejoras son bienvenidas. Para proponer un cambio:

1. Revisa los [issues existentes](https://github.com/Chriscri04/Proyecto-de-CC5/issues) o crea uno nuevo.
2. Haz un fork del [repositorio](https://github.com/Chriscri04/Proyecto-de-CC5).
3. Crea una rama descriptiva y realiza los cambios.
4. Prueba el proyecto localmente.
5. Abre un pull request indicando qué cambió y cómo lo verificaste.

## 👨‍💻 Autor

**Christian Alejandro Vásquez Paz — Chispaz**

[GitHub](https://github.com/Chriscri04) · [Repositorio del proyecto](https://github.com/Chriscri04/Proyecto-de-CC5)

## 📄 Licencia

Este proyecto se distribuye bajo la [licencia MIT](LICENSE).
