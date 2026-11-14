# Estadísticas Selección Argentina

Archivo público de los partidos de las selecciones argentinas, de 1902 a hoy, cada dato con su
fuente. Sitio en Blade y una API pública de sólo lectura. **No es un sitio oficial de la AFA.**

Stack: Laravel 13 · Blade · MariaDB 11.8 · Hostinger compartido.

## Levantar en desarrollo

Requiere PHP 8.4 (en esta compu: `C:\laragon\bin\php\php-8.4.3\php.exe`), Composer y Docker.

```
composer install
copy .env.example .env
php artisan key:generate
docker compose up -d --wait
php artisan migrate
php artisan serve --port=8003
```

La app queda en http://localhost:8003 y la base en `127.0.0.1:3308` (base `seleccion`; los tests
usan `seleccion_test`). Tests: `php artisan test`.

El contexto completo del proyecto está en `CLAUDE.md` y `docs/`.
