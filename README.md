<div align="center">

# 🏦 ChepeYaNoTePresta 🤓

### Tus cuentas, en orden. Tu contabilidad, en un solo lugar.

Proyecto académico de contabilidad desarrollado con **PHP y MySQL**.
Cuentas contables, partidas y reportes desde una aplicación web.

![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)
![Bootstrap](https://img.shields.io/badge/Bootstrap-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)

[Funciones](#-qué-puedes-hacer) · [Instalación](#-cómo-ejecutarlo-en-local) · [Estructura](#-estructura-del-proyecto) · [Autor](#-autor)

</div>

---

## 💻 Sobre el proyecto

**ChepeYaNoTePresta** nació como un proyecto de CC5 para poner en práctica el desarrollo web con **Apache, PHP y MySQL**, aplicándolo al registro de operaciones contables.

La aplicación está organizada por módulos, con páginas HTML, formularios que envían datos a PHP y consultas a una base de datos MySQL. La interfaz utiliza Bootstrap, Font Awesome y estilos propios.

## ✨ ¿Qué puedes hacer?

| Módulo | Funciones |
| --- | --- |
| 🔐 **Login** | Ingresar con un usuario registrado, mostrar u ocultar la contraseña y cerrar sesión desde el menú principal. |
| 🧮 **Cuentas contables** | Agregar, listar, modificar y eliminar cuentas. Clasificarlas como activo, pasivo, capital, ingresos o gastos. |
| 📝 **Partidas contables** | Registrar partidas con fecha y descripción, agregar sus movimientos y comprobar el cuadre del debe y el haber al ingresarlas. |
| 📊 **Reportes** | Consultar el libro diario, el libro mayor y el balance de saldos. |

> **Estado actual:** funciona en un entorno local con WampServer. El login valida las credenciales y crea una sesión; los módulos existentes todavía no exigen esa sesión para acceder directamente a sus páginas. El despliegue en la nube está pendiente.

---

## 🛠️ Tecnologías

- **PHP + MySQLi:** procesamiento de formularios y acceso a los datos.
- **MySQL:** almacenamiento de cuentas, partidas, movimientos y usuarios.
- **HTML, CSS y JavaScript:** estructura, estilos e interacción.
- **Bootstrap 5.3 y Font Awesome 6.4:** componentes visuales e iconos.
- **WampServer:** entorno local con Apache, PHP y MySQL.
- **phpMyAdmin:** administración e importación de la base de datos.

## 🚀 Cómo ejecutarlo en local

### 1. Preparar el entorno

Inicia **WampServer** y comprueba que Apache y MySQL estén funcionando. El proyecto se ha probado con PHP 8.3 y necesita la extensión `mysqli` habilitada.

### 2. Descargar el proyecto

Clona el repositorio dentro de la carpeta `www` de Wamp:

```bash
cd C:\wamp64\www
git clone https://github.com/Chriscri04/Proyecto-de-CC5.git
```

También puedes descargarlo como ZIP y extraerlo en:

```text
C:\wamp64\www\Proyecto-de-CC5
```

### 3. Preparar la base de datos

Abre **phpMyAdmin** desde el menú de WampServer y crea o importa la base de datos del proyecto.

**El repositorio no incluye un respaldo `.sql`.** Para una instalación nueva necesitas exportar la base de una instalación existente e importarla desde phpMyAdmin, o crear sus tablas con la definición del proyecto.

Las tablas utilizadas son:

| Tabla | Datos principales |
| --- | --- |
| `CuentasContables` | Número, nombre y tipo de cuenta. |
| `PartidasContables` | Número de partida, fecha y descripción. |
| `RegistrosContables` | Partida, cuenta, debe/haber y valor del movimiento. |
| `usuarios` | `IdUsuario`, `Usuario`, `Nombre` y `PasswordHash`. |

Las conexiones actuales están configuradas para Wamp:

| Parámetro | Valor local |
| --- | --- |
| Servidor | `localhost` |
| Usuario de MySQL | `root` |
| Contraseña de MySQL | Vacía |
| Base de datos | `CONTABILIDAD` en los módulos contables; `contabilidad` en el login |

Si tu configuración es distinta, ajusta los valores de `mysqli_connect()` en los archivos PHP correspondientes. Antes de migrar a Linux, unifica las mayúsculas y minúsculas de la base y las tablas con las utilizadas en las consultas.

Para ingresar, debe existir un usuario en la tabla `usuarios`. Su contraseña se guarda como un **hash generado con `password_hash()`**, y el login la comprueba con `password_verify()`. No se incluyen credenciales personales en este repositorio.

### 4. Abrir la aplicación

🔐 **Inicio de sesión:**

[http://localhost/Proyecto-de-CC5/login/](http://localhost/Proyecto-de-CC5/login/)

🏠 **Menú principal:**

[http://localhost/Proyecto-de-CC5/main/index.html](http://localhost/Proyecto-de-CC5/main/index.html)

Los estilos de Bootstrap y los iconos de Font Awesome se cargan desde una CDN, por lo que requieren conexión a Internet.

---

## 📂 Estructura del proyecto

```text
Proyecto-de-CC5/
├── login/
│   ├── index.php                 # Formulario y validación de acceso
│   ├── logout.php                # Cierre de sesión
│   ├── login.css                 # Estilos del login
│   └── login.js                  # Mostrar u ocultar contraseña
├── main/
│   ├── index.html                # Menú principal
│   ├── creditos.html             # Créditos del proyecto
│   └── main.css                  # Estilos del inicio
├── Cuentas-Contables/             # Formularios y operaciones sobre cuentas
├── Partidas-Contables/            # Partidas y movimientos contables
├── Reportes/
│   ├── reportes.html             # Menú de reportes
│   ├── LibroDiario.php
│   ├── LibroMayor.php
│   ├── BalanceSaldos.php
│   └── reportes.css
├── LICENSE
└── README.md
```

## 🎯 Próximos pasos

- [ ] Exigir una sesión activa para acceder a todos los módulos.
- [ ] Revisar las consultas y validaciones de los formularios existentes antes de publicar.
- [ ] Preparar la configuración para un servidor remoto.
- [ ] Desplegar la aplicación y la base de datos para compartir un enlace público.

---

## 👨‍💻 Autor

**Christian Alejandro Vásquez Paz — Chispaz**

[![GitHub](https://img.shields.io/badge/GitHub-Chriscri04-181717?style=for-the-badge&logo=github&logoColor=white)](https://github.com/Chriscri04)

Proyecto de aprendizaje para seguir desarrollando habilidades en programación web y bases de datos. 🚀

## 📄 Licencia

Este proyecto se distribuye bajo la [licencia MIT](LICENSE).
