# Café BLCK CO — instrucciones del proyecto

Este repositorio contiene el proyecto Laravel y las mejoras visuales y de navegación aplicadas a la portada, el panel y la página informativa.

## Requisitos
- PHP compatible con la versión indicada en composer.json.
- Composer.
- Node.js y npm.
- MySQL/MariaDB u otro motor compatible configurado en Laravel.

## Instalación
1. Clona el repositorio.
2. Ejecuta `composer install`.
3. Copia `.env.example` como `.env` y configura la conexión de base de datos.
4. Ejecuta `php artisan key:generate`.
5. Ejecuta `php artisan migrate --seed`.
6. Ejecuta `npm install` y `npm run build`.
7. Ejecuta `php artisan serve`.

## Cambios incluidos
- La ruta raíz muestra una portada pública mediante HomeController.
- Se conserva el acceso al login, dashboard, acerca y cierre de sesión.
- El dashboard presenta áreas de cafetería y ya no muestra el módulo ajeno de ropa.
- La portada, el panel y la página acerca comparten una identidad visual cálida y adaptable a móviles.

## Estado funcional
La autenticación y las vistas existentes se conservan. Las tarjetas de menú, mesas, pedidos, inventario, pagos, ventas y eventos describen áreas previstas; no deben considerarse CRUD terminados si aún no existen sus controladores, modelos, migraciones y vistas operativas.

## Seguridad
No publiques archivos `.env`, contraseñas, tokens ni claves privadas. Configura credenciales propias en tu entorno local. Revisa los seeders antes de utilizarlos en un entorno compartido o de producción.
