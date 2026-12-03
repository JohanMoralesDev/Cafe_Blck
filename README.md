# Café BLCK CO

Proyecto Laravel para la gestión y presentación de Café BLCK CO.

## Instalación

1. Instala PHP, Composer, Node.js y una base de datos compatible con Laravel.
2. Ejecuta `composer install`.
3. Copia `.env.example` a `.env` y configura la conexión a tu base de datos.
4. Ejecuta `php artisan key:generate`.
5. Ejecuta `php artisan migrate --seed`.
6. Ejecuta `npm install` y `npm run build`.
7. Inicia el servidor con `php artisan serve`.

No subas tu archivo `.env`, contraseñas ni claves privadas al repositorio.

## Alcance

El repositorio conserva la estructura Laravel del proyecto original. Las secciones del panel que aún no tienen operaciones CRUD completas se presentan como módulos previstos y no como funcionalidades terminadas.
