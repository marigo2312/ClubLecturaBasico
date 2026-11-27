# Club de Lectura · IT Orizaba

Plataforma web para el club de lectura del Instituto Tecnológico de Orizaba. Permite a los miembros **leer libros en PDF**, llevar el registro de sus lecturas, **apuntarse a eventos** y participar en un **foro de comentarios**. Los administradores gestionan el catálogo de libros, los eventos y los usuarios. Proyecto académico desarrollado con PHP, MySQL, HTML, CSS y JavaScript, pensado para correr localmente con **XAMPP**.

## Funcionalidades

### Para todos los miembros
- **Registro e inicio de sesión** con número de control y contraseña.
- **Biblioteca digital**: catálogo de libros con búsqueda por título o autor.
- **Mis Libros**: agregar libros a tu lista, ver los que tienes *en curso* y los *terminados* (con fecha de inicio y fin), marcar un libro como terminado o quitarlo de tu lista.
- **Lector de PDF** integrado en la página para leer los libros sin salir de la plataforma.
- **Eventos**: consulta los próximos eventos, ve su detalle (fecha, lugar, descripción, imagen) y apúntate o cancela tu asistencia.
- **Foro**: publica comentarios, busca por autor y consulta lo que opinan los demás.
- **Barra lateral** con los próximos eventos en todas las pantallas.

### Solo para administradores
- Agregar libros nuevos subiendo su **archivo PDF**, y eliminarlos.
- Crear y eliminar eventos, con **imagen** del evento.
- **Gestión de usuarios**: buscar, registrar, editar y eliminar usuarios, y asignar su rol.
- Moderar el foro eliminando comentarios.

### Detalles de la interfaz
- Ventanas emergentes en JavaScript para confirmar acciones (eliminar, terminar un libro) y para mostrar mensajes de éxito o error.
- Menú que cambia según el rol de la persona (visitante, cliente o administrador).

## Tecnologías

| Capa | Tecnología |
|------|-----------|
| Frontend | HTML5, CSS3, JavaScript |
| Backend | PHP con PDO y programación orientada a objetos |
| Base de datos | MySQL / MariaDB (con llaves foráneas y borrado en cascada) |
| Entorno | XAMPP |

## Instalación y ejecución

1. Instala [XAMPP](https://www.apachefriends.org/) y, en su panel de control, enciende **Apache** y **MySQL**.
2. Descarga este repositorio (**Code → Download ZIP**), descomprímelo y copia la carpeta del proyecto en `C:\xampp\htdocs\`, de modo que quede como `C:\xampp\htdocs\ClubLecturaBasico`.
3. Abre `http://localhost/phpmyadmin` y crea una base de datos llamada **`clubdelecturacascade`**.
4. Entra a esa base, ve a la pestaña **Importar**, elige el archivo `clubdelecturacascade.sql` y haz clic en **Importar**. Deben aparecer 6 tablas.
5. Abre en tu navegador `http://localhost/ClubLecturaBasico/`.

> La conexión usa los valores por defecto de XAMPP (`localhost`, usuario `root`, sin contraseña). Si los cambiaste, edita `modelo/AccesoDatos.php`.
>
> Para que la subida de libros (PDF) y de imágenes de eventos funcione, las carpetas `pdfs/` e `img-eventos/` deben existir y tener permiso de escritura.

## Acceso de prueba

| Número de control | Contraseña | Rol |
|-------------------|-----------|-----|
| `22010986` | `2312` | Administrador |
| `22010899` | `2312` | Cliente |

También puedes crear tu propia cuenta desde **Registrarme**; las cuentas nuevas se crean con rol de cliente.

## Estructura del proyecto

```
ClubLecturaBasico/
├── modelo/
│   ├── AccesoDatos.php      # Conexión y consultas (PDO)
│   ├── Usuario.php          # Login y registro
│   ├── Libro.php            # Catálogo: buscar, guardar, eliminar
│   └── LibroCliente.php     # Libros de cada usuario (en curso / terminados)
├── styles/styles_index.css  # Estilos
├── js/                      # Ventanas emergentes (confirmar, mensajes, error de login)
├── media/                   # Logos e iconos
├── pdfs/                    # Libros en PDF (se nombran con el id del libro)
├── img-eventos/             # Imágenes de eventos (se nombran con el id del evento)
├── index.php                # Página de inicio
├── sesion.php / login.php / logout.php / registro.php
├── mybooks.php              # Mis libros
├── agregarLibro.php / formLibro.php / agregarLibroUsuario.php / terminarLibro.php
├── leer.php                 # Lector de PDF
├── eventos.php / verEvento.php / formEvento.php
├── comentarios.php          # Foro
├── crudU.php / editarUsuario.php   # Gestión de usuarios (admin)
├── contacto.php / error.php
└── cabecera.html / menu.php / aside.php / pie.html   # Plantillas
```

## Modelo de datos

```
usuarios ──< librousuario >── libros
    │
    ├──< eventosusuario >── eventos
    ├──< eventos            (administrador que lo creó)
    └──< comentarios
```

- `usuarios`: número de control, contraseña, nombre, correo y rol (`1` = Administrador, `2` = Cliente).
- `libros`: título, autor, género, número de páginas y descripción.
- `librousuario`: qué libros lee cada usuario, con fecha de inicio y de término.
- `eventos` y `eventosusuario`: eventos del club y quién se apuntó a cada uno.
- `comentarios`: publicaciones del foro.
- Las llaves foráneas usan `ON DELETE CASCADE`: al borrar un usuario, un libro o un evento se eliminan también sus registros relacionados.

## Mejoras pendientes

Este proyecto es de nivel académico. Para llevarlo a un entorno real, el siguiente paso sería:

- Usar **consultas preparadas** en lugar de concatenar texto en las consultas SQL (previene inyección SQL).
- Guardar las contraseñas **cifradas** con `password_hash()` y `password_verify()`.
- Validar mejor los archivos subidos (tipo real, tamaño) y limitar quién puede subirlos.
- Proteger con un token las acciones que modifican datos (CSRF) y validar el rol también en cada acción de borrado.
- Mover los datos de conexión a un archivo de configuración fuera del repositorio.

## Autora

**María de Jesús Rivera Gómez**
Ingeniería en Sistemas Computacionales · Instituto Tecnológico de Orizaba
GitHub: [@marigo2312](https://github.com/marigo2312)

Proyecto desarrollado en equipo para el club de lectura del IT Orizaba.
