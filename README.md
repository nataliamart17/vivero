# Raíz Verde – Vivero en línea

Proyecto de Fundamentos de Desarrollo Web. Sitio con HTML, CSS, JavaScript y PHP con MySQL.

## Cómo ponerlo a funcionar (XAMPP)

1. Copia esta carpeta dentro de `C:\xampp\htdocs\` y llámala `vivero`.
2. Abre el panel de XAMPP y enciende **Apache** y **MySQL**.
3. Entra a `http://localhost/phpmyadmin`, ve a la pestaña **Importar**, elige el archivo `base_de_datos/vivero.sql` y presiona **Importar**. Esto crea la base de datos `vivero` con plantas y usuarios de ejemplo.
4. Abre `http://localhost/vivero/` en el navegador.

Si tu MySQL tiene contraseña para `root`, cámbiala en `config/conexion.php`.

## Usuarios de prueba

| Rol | Correo | Contraseña |
|---|---|---|
| Administrador | admin@raizverde.com | admin1234 |
| Empleado | empleado@raizverde.com | empleado1234 |
| Cliente | cliente@raizverde.com | cliente1234 |

Quien se registra desde la página siempre entra como **cliente**. Solo el administrador puede cambiar roles.

## Roles y permisos

| | Visitante | Cliente | Empleado | Administrador |
|---|:-:|:-:|:-:|:-:|
| Ver inicio, catálogo y productos | ✔ | ✔ | ✔ | ✔ |
| Hacer pedidos y ver los propios | | ✔ | | |
| Ver todos los pedidos y cambiar su estado | | | ✔ | ✔ |
| Actualizar existencias (inventario) | | | ✔ | ✔ |
| Agregar, editar y eliminar plantas | | | | ✔ |
| Cambiar roles y eliminar usuarios | | | | ✔ |

## Estructura de carpetas

- `*.php` en la raíz: las páginas (vistas).
- `controladores/`: reciben lo que mandan los formularios, validan y redirigen.
- `modelos/`: las consultas SQL (usuarios, plantas, pedidos).
- `includes/`: partes que se repiten (`inicio.php`, `encabezado.php`, `pie.php`, `tarjeta.php`).
- `config/conexion.php`: conexión a MySQL.
- `base_de_datos/vivero.sql`: tablas y datos de ejemplo.
- `css/`, `js/`, `img/`: estilos, JavaScript e imágenes.

## Qué debes poder explicar (para la defensa oral)

- **Cómo viaja un formulario:** `registro.php` tiene un `<form method="post" action="controladores/registro.php">`; el controlador lee los datos con `$_POST` (función `dato_post`).
- **Conexión a la base de datos:** `config/conexion.php` usa `mysqli_connect` dentro de un `try/catch`, igual que en clase.
- **Consultas con `?`:** en `modelos/` el SQL lleva signos `?` y los valores se pasan aparte con `mysqli_stmt_bind_param`. Así lo que escribe el usuario nunca se mezcla con el SQL (evita la inyección SQL).
- **Contraseñas:** al registrarse se guardan cifradas con `password_hash`; al iniciar sesión se comparan con `password_verify`.
- **Sesiones:** `session_start()` está en `includes/inicio.php`. Al iniciar sesión se guardan `id_usuario`, `nombre` y `rol` en `$_SESSION`. `controladores/logout.php` las borra con `session_destroy()`.
- **Roles:** la función `proteger()` (en `includes/inicio.php`) revisa que haya sesión y que el rol tenga permiso. El menú y el panel muestran opciones distintas según `$_SESSION["rol"]`.
- **El pedido en proceso:** se guarda en `$_SESSION["carrito"]`, un arreglo con el id de la planta y la cantidad. Al confirmar, `crear_pedido()` lo guarda en las tablas `pedidos` y `detalle_pedido` y descuenta las existencias.
- **`include` y `require`:** el encabezado, el pie y la tarjeta de planta se escriben una sola vez y se reutilizan.
- **Modelo-Vista-Controlador:** modelos = consultas SQL, vistas = páginas `.php`, controladores = carpeta `controladores/`.
- **JavaScript:** `producto.js` toma el precio y las piezas disponibles de los atributos `data-precio` y `data-disponibles` que PHP escribe en el formulario. `registro.js` valida antes de enviar (`validar()` regresa `false` para cancelar el envío).
