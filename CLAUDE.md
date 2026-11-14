# Estadísticas Selección Argentina — contexto del proyecto (para agentes Claude)

> Archivo público de **todos los partidos de las selecciones argentinas** (mayor, olímpica, juveniles,
> menores y más), de 1902 a hoy, **cada dato con su fuente**: un sitio para mirarlo y una **API
> pública de sólo lectura** que después va a consumir Archivo Quemero. Idioma de trabajo: **español
> (Argentina), voseo**. Nombres en **inglés en el código**, **español en la UI**.
>
> ✅ **Nombre: «Estadísticas Selección Argentina»** (✔ Nico, 2026-11-13; reemplaza al provisorio
> «Estadísticas AFA»). El sitio **no es oficial** y no puede parecerlo: sin escudo ni logo de la AFA,
> y con aviso de sitio no oficial en el pie. La carpeta todavía se llama `estadisticas-afa/`
> (dudas §1).
>
> 📚 **`docs/`**: lo que guía el proyecto.
> - **[`docs/plan-de-trabajo.md`](docs/plan-de-trabajo.md)**: el roadmap partido en chunks, con qué
>   desbloquea cada uno y **cómo se verifica**. Es el «qué sigue».
> - **[`docs/fuentes.md`](docs/fuentes.md)**: cada fuente con su cobertura, su autor y **qué permite
>   su licencia**, verificado abriéndola. **Leerlo antes de escribir cualquier importador.**
> - **[`docs/modelo.md`](docs/modelo.md)**: el modelo de dominio y por qué. **Leerlo antes de tocar
>   el schema.**
> - **[`docs/mapa-del-sitio.md`](docs/mapa-del-sitio.md)**: las páginas, sus URLs, qué muestra cada
>   una y de qué tablas sale. La categoría es un **filtro** (`?categoria=`), no una sección.
> - **[`docs/dudas-abiertas.md`](docs/dudas-abiertas.md)**: las decisiones que esperan a Nico y lo
>   que no se pudo afirmar.
>
> 🧬 **Proyecto hermano: `../archivo-quemero/`** (dado de baja, sólo local). De ahí sale el método,
> el Design System y los primeros datos. ⛔ **No proponer cambios ni deploys ahí** salvo que Nico lo
> pida (la etapa 4 del roadmap lo toca, y arranca sólo con su OK).

## La lección que funda este proyecto

Archivo Quemero estuvo online del 23 al 28/10/2026 y **se dio de baja por un reclamo de Globopedia**,
su fuente principal. Globopedia publicaba *«se acepta la reproducción del contenido siempre que se
cite la fuente»*, el sitio la citaba en cada partido, y aun así la acusaron de plagio y le pidieron
sacar contenido. Lo que se aprende:

1. **Un aviso de licencia permisivo no es un acuerdo.** Si la mayor parte del archivo sale de una
   sola compilación, hay que hablar con el autor **antes** de publicar, no después.
2. **La revisión de fuentes y licencias va antes del deploy, no al final.** Por eso `docs/fuentes.md`
   existe desde la etapa 0, con una columna de licencia y otra de «verificado abriéndola».
3. **El crédito va al autor, visible**, no escondido en un pie (la licencia de RSSSF lo pide así).
4. **No depender de una sola fuente**: cada bloque grande de datos tiene que poder cotejarse con
   otra fuente independiente (libros incluidos).

## 🚨 Reglas duras (heredadas de Archivo Quemero)

- **Nunca se inventa un dato.** Aplica especialmente a Claude. Nada de formaciones, resultados,
  goleadores, minutos ni clubes «de memoria» o «por lógica». Lo que no tiene fuente queda en `NULL`
  o marcado como dudoso. **Un archivo con datos inventados es peor que uno vacío.**
  - Imprecisión con fuente: tolerada (dos fuentes que difieren en un minuto: manda la elegida).
  - Invención sin fuente: prohibida.
  - Cada dato sensible lleva su fuente (`sources` + `fact_sources`, con nivel de confianza).
- **Todo import se anota en el mismo turno.** Si se escribieron filas y no se anotó, el trabajo está
  a medias: una conversación nueva no recuerda nada. Al cerrar un import se actualiza el bloque del
  import en este archivo (qué trajo, **qué no trajo** y qué sorprendió), `docs/dudas-abiertas.md`,
  `../docs/estado-actual.md` y el `commit-msg.txt` que corre Nico. Prueba: si abrís una conversación
  nueva y leés sólo esos archivos, ¿sabés qué hay, qué falta y qué sigue?
- **Backup de la base antes de cualquier operación de riesgo** (import o corrección masiva,
  `migrate`, suite contra MariaDB, comandos destructivos). Dump fechado fuera de lo público (por
  ejemplo `storage/app/backups/`), se comprueba que existe y pesa más de cero, y recién ahí se sigue.
  Si no se puede hacer el backup, la operación **se detiene**. ⛔ Nunca `migrate:fresh`, `db:wipe`
  ni `DROP DATABASE` sobre la base de desarrollo: sólo sobre una base verificada como de pruebas.
- **Las correcciones van en mapas versionados** (`database/data/*.php`), no en la consola: lo que se
  arregla a mano se pierde en el próximo import; lo que está en un mapa se vuelve a aplicar.
- **Snapshot antes de leer**: toda página se baja, se guarda con su `sha256` y se parsea desde el
  disco. Fuentes que bloquean programas (403) se leen a mano; no se esquiva un bloqueo.

## Stack y por qué

| Pieza | Qué | Por qué |
|---|---|---|
| **Laravel 13** | monolito (sitio + API) | Mismo camino que Archivo Quemero e IUDocs en Hostinger |
| **Blade** | sitio público | HTML del servidor = SEO, y Hostinger compartido no corre Node |
| **MariaDB 11.8** | base | ⚠️ **No es MySQL**: `DB_CONNECTION=mariadb`, colación `utf8mb4_unicode_ci`, piso de compatibilidad 10.6, nada de `JSON` para datos que se filtran |
| **Hostinger compartido** | hosting | Restricción de Nico (si el plan admite un segundo sitio: dudas §3) |

Restricciones de Hostinger que condicionan el diseño: **sin procesos persistentes** (colas por cron
o imports por CLI), **sin Node en el servidor** (assets buildeados y versionados), **límite de
inodes**, y **agregados precalculados** en vez de consultas pesadas en vivo.

## Entorno de desarrollo

PHP nativo (Laragon), sólo la base en Docker: el proyecto vive en OneDrive y montar `vendor/` en
Docker sería lento.

- PHP: `C:\laragon\bin\php\php-8.4.3\php.exe` (PHP 8.4, la versión de Hostinger). Si no está en el
  PATH, ver el `CLAUDE.md` de Archivo Quemero.
- **Puertos** (verificados libres el 2026-11-12): app en **http://localhost:8003**, MariaDB en
  **127.0.0.1:3308**. Ya tomados: 8000 IUDocs, 8001 DocuMind, 8002 Archivo Quemero, 3306 MySQL de
  Laragon, 3307 base de Archivo Quemero.
- Base de desarrollo: **`seleccion`**; de pruebas: **`seleccion_test`** (nombres neutros a propósito,
  ver dudas §1).
- Levantar (un comando por línea; PowerShell 5.1 no tiene `&&`), cuando exista el código:
  ```
  docker compose up -d --wait
  php artisan migrate
  php artisan serve --port=8003
  ```
- `--wait` siempre: MariaDB tarda ~15 s en aceptar conexiones y antes de eso `artisan` explota con
  «MySQL server has gone away».
- **No usar SQLite en dev**: las cuentas se apoyan en CTEs y funciones de ventana, y SQLite da verdes
  falsos.
- ⛔ **Nunca dos corridas de la suite a la vez** (comparten base y MariaDB empieza a tirar deadlocks
  que parecen un esquema roto).

## Metodología (hereda de la carpeta madre)

- **El schema primero**: migrar miles de filas curadas porque el modelo estaba mal duele.
- **Incremental**: 1-3 componentes y **PARAR** para que Nico pruebe. Cada incremento es funcional de
  punta a punta, con qué probar, con qué comando y qué debería ver.
- **Backend y pantalla juntos** en cada etapa.
- **Se puede publicar incompleto**, pero diciendo honestamente qué falta: los estados vacíos son
  parte del diseño.

### 🎨 Revisión de diseño

El Design System **se copia del de Archivo Quemero** (Nico, 2026-11-12): tokens, componentes, la
página `/estilo` y el test que obliga a pasar por ella. Sólo se cambia lo que es de Huracán (nombre,
logo, color de acento si Nico lo pide). **No se rediseña.**

Antes de decir que una pantalla está lista, se contestan por escrito en la entrega:
1. ¿Abrí la pantalla, o sólo leí el código? Si toca mobile, ¿la angosté?
2. ¿Cada clase nueva se sostiene sola?
3. ¿Inventé un estado que el sistema ya tenía?
4. ¿Se ve el foco con Tab? ¿Los rótulos y errores dicen el problema?
5. ¿Qué toqué de compartido y a qué páginas les pega? (se avisa **antes**)

**`/estilo` manda**: el test del Design System falla si una clase llega a una página sin pasar
antes por ahí.

#### ✅ Paleta: «Azul noche» (✔ Nico, 2026-11-13: «me gusta mas la 2»)

Elegida entre tres opciones comparadas en el artifact «Paleta Selección Argentina»
(https://claude.ai/artifact/VSRU4yBiEL1uwhhhRH9h9X). Reemplaza **sólo** los tokens del rojo de
Huracán; fondo, texto, tipografía y los colores de victoria, empate, derrota y tarjetas quedan como en
Archivo Quemero.

| Rol | Token de Archivo Quemero que reemplaza | Claro | Oscuro | Contraste medido |
|---|---|---|---|---|
| Barra de arriba (fondo) | `--aq-masthead-bg` | `#0B2545` | `#0B2545` | texto blanco 15,4:1 · `#FAFAFA` 14,7:1 |
| Texto de la barra | `--aq-on-red-soft` | `#FFFFFF` | `#FAFAFA` | ídem |
| Raya debajo de la barra | (nuevo) | `#74ACDF` | `#74ACDF` | 6,4:1 contra el marino |
| Acento: enlaces, foco, marca | `--aq-red` | `#174A7E` | `#8EC3F0` | 9,1:1 sobre blanco · 9,6:1 sobre `#171717` |
| Lo elegido (fondo) | `--aq-red-soft`, `--aq-selected` | `#E6F1FB` | `#1B3350` | texto 15,5:1 · 12,3:1 |
| Hover del acento | `--aq-red-ink` | ⏳ | ⏳ | se define al copiar, midiendo el contraste |

⛔ **El celeste `#74ACDF` nunca va como color de texto**: mide 2,4:1 sobre blanco y hace falta
4,5:1. Es relleno o raya, siempre con texto oscuro encima o como borde decorativo.

### Commits: los hace Nico

Cuando algo queda aprobado se le pasa un bloque listo para copiar, **un comando por línea**, con el
mensaje en `commit-msg.txt` y `git commit -F commit-msg.txt`. Sin atribución a Claude (nada de
`Co-Authored-By`). Conventional commits en español. **Sin acentos ni ñ en el subject.**

## Estado actual

**Etapa 0 en curso** (2026-11-14). Nico: «desarrolla la pagina primero!! despues vamos subiendo
partidos» → el plan se reordenó: la **etapa 1 es el sitio con la base vacía** y la carga de la
Copa América 1916-1923 pasó a la etapa 2.

- ✅ **0.1** Laravel 13.42 vacío (`APP_LOCALE=es`, zona de Buenos Aires, `DB_CONNECTION=mariadb`).
  Se descartaron el `CLAUDE.md` y el `AGENTS.md` que trae Laravel 13 (piden instalar PHP 8.5 y
  Laravel Boost; acá va el PHP 8.4 de Hostinger). **Falta el `git init` y el repo en GitHub: los
  hace Nico** (bloque en `commit-msg.txt`).
- ✅ **0.2** `docker-compose.yml` con `mariadb:11.8` (11.8.9) en `127.0.0.1:3308`, bases
  `seleccion` y `seleccion_test` en `utf8mb4_unicode_ci`. El proyecto de Compose se llama
  **`seleccion`** a propósito: así el volumen sobrevive al renombre de la carpeta.
- Sigue: **0.3** (comando de backup y la suite que se niega a correr fuera de `seleccion_test`),
  **0.4** (Design System copiado) y después la etapa 1.
