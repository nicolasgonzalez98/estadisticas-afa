-- Base separada para la suite de tests.
--
-- Va acá (y no a mano) para que sea reproducible: en una compu nueva, `docker compose up` sobre un
-- volumen limpio la crea sola.
--
-- Los tests NO corren sobre SQLite a propósito: las cuentas se apoyan en CTEs y funciones de
-- ventana de MariaDB, y otro motor daría verdes falsos.

CREATE DATABASE IF NOT EXISTS seleccion_test
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

GRANT ALL PRIVILEGES ON seleccion_test.* TO 'seleccion'@'%';
FLUSH PRIVILEGES;
