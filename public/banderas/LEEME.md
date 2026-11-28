# Las banderitas de las nacionalidades

Acá van los SVG de bandera, uno por código ISO de `App\Support\Paises::NOMBRES`. Se sirven
derecho desde `public/`, sin build — mismo criterio que `public/escudos/`: en Hostinger
compartido no hay Node, así que todo lo que necesite compilarse es un problema.

## Cómo se llama cada archivo

Con el **código ISO en minúscula**, no con el nombre del país: `ar.svg`, `br.svg`, `uy.svg`. Es
la clave que ya usan `venues.country`, `clubs.country` y `person_nationalities.country` — no hay
que traducir nada para encontrar el archivo.

## De dónde salen

De **[flag-icons](https://github.com/lipis/flag-icons)** (Lipis, licencia MIT), la carpeta
`flags/4x3/`. Se vendorizaron a mano los 55 códigos que `Paises::NOMBRES` tiene hoy —no el
paquete entero, que trae banderas de todo el mundo y acá sólo hacen falta las que el archivo
puede llegar a nombrar—.

⚠️ **Si `Paises::NOMBRES` suma un país nuevo, hay que bajar su SVG a mano** desde
`https://raw.githubusercontent.com/lipis/flag-icons/main/flags/4x3/{codigo}.svg` y copiarlo acá.
Sin el archivo, `<x-bandera>` no rompe: muestra sólo el nombre del país, sin bandera — mismo
criterio que un escudo que falta.

⚠️ **`gb.svg` es la bandera de Inglaterra** (`flags/4x3/gb-eng.svg`), no la del Reino Unido: en este
archivo el código `GB` se llama «Inglaterra» (✔ Nico, 2026-10-19).

## Licencia

MIT — copyright Panayiotis Lipiridis (lipis) y colaboradores de flag-icons.

⚠️ **`gb-sct.svg` es Escocia** (`GB-SCT` en `Paises::NOMBRES`): no es un código de país sino la
subdivisión del Reino Unido (ISO 3166-2), como la nombra flag-icons. Lo usa Rangers FC, en `/traspasos`.
