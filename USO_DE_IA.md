# Documento de uso de IA – Proyecto Raíz Verde

**Materia:** Fundamentos de Desarrollo Web
**Alumno(a):** _______________________________
**Fecha de entrega:** _______________________________

## Requisito 1: Declaración de uso de IA

| Campo | Declaración |
|---|---|
| **Herramienta empleada** | Claude (Anthropic) |
| **Porcentaje de uso** | HTML, CSS y JavaScript originales del sitio (catálogo, filtros, buscador, formularios, diseño responsivo): **0 %**, trabajo propio. Parte de PHP y MySQL (base de datos, sesiones, roles, pedidos, panel de administración) y adaptación de las páginas a `.php`: **aprox. 90 %**, Claude escribió el código y yo lo revisé, probé y lo estudié. |
| **Objetivo pedagógico** | Completar la parte del proyecto que corresponde a la unidad 5 (PHP): conexión a bases de datos, recepción de datos por GET y POST, sesiones, y el patrón Modelo-Vista-Controlador. También cumplir el requisito del proyecto de tener al menos 3 roles de usuario con distintos permisos (cliente, empleado y administrador). |

> Nota: el porcentaje debe ser honesto. Si después reescribes o modificas partes del código por tu cuenta, ajusta el número a lo que realmente corresponda.

## Qué se pidió a la IA y qué hizo

- Convertir las páginas `.html` a `.php` para que lean las plantas de la base de datos.
- Crear la base de datos `vivero.sql` (usuarios, plantas, pedidos y detalle de pedidos).
- Programar registro, inicio y cierre de sesión con contraseñas cifradas.
- Programar el pedido del cliente (añadir, quitar, confirmar) y su historial.
- Programar el panel de empleado y de administrador (pedidos, inventario, plantas y usuarios).
- Agregar los estilos CSS necesarios para las páginas nuevas.
- Probar el flujo completo con una simulación de MySQL antes de entregarlo.

## Requisito 2: Responsabilidad y verificación

Marca cada punto cuando lo hayas hecho de verdad:

- [ ] Instalé el proyecto en XAMPP, importé `vivero.sql` y lo probé en mi computadora.
- [ ] Probé iniciar sesión con los tres roles y comprobé qué puede hacer cada uno.
- [ ] Hice un pedido como cliente y lo vi como empleado y como administrador.
- [ ] Leí todos los archivos `.php` y entiendo qué hace cada función.
- [ ] Puedo explicar y defender oralmente cualquier línea del proyecto (la guía de la sección "Qué debes poder explicar" del `README.md` me sirvió para repasarlo).
