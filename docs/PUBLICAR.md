# Publicar RICNES World Records en ricnesworldrecords.com

Guía para dejar el sitio público con el dominio propio. Sirve para hacerlo a mano o para pasársela a un chat de Claude Code en tu computador (ver [Prompt para el chat local](#prompt-para-el-chat-local) al final).

## Estado actual (28 de diciembre de 2026)

- **Sitio publicado:** la versión 2 (estática) está en la rama `main` y se ve en GitHub Pages: https://sadthiago.github.io/ricnes-world-records/
- **Dominio comprado:** `ricnesworldrecords.com`, en Hostinger. Solo el dominio, **sin hosting**.
- **Decisión:** por ahora el dominio apunta a GitHub Pages (gratis, con HTTPS). WordPress queda para cuando el cliente compre el hosting.
- **Tema de WordPress listo:** `wordpress/ricnes.zip` en la rama `claude/intelligent-tesla-3jg4ef`. Ver `wordpress/LEEME.md`.
- **El sitio no tiene direcciones fijas de GitHub**: todos los enlaces son relativos, así que funciona con el dominio sin cambiar código.

## Paso 1: confirmar el dominio

Hostinger envía un correo para verificar los datos del titular. Hay que confirmarlo: si no se confirma en 15 días, el dominio se suspende.

El titular del dominio debe ser **RIC NOTIEVENTOS LLC** (el cliente), con la privacidad WHOIS activa si se compró.

## Paso 2: registros DNS en Hostinger

En **hPanel → Dominios → ricnesworldrecords.com → DNS / Nameservers**:

1. Comprobar que los nameservers son los de Hostinger (`ns1.dns-parking.com` y `ns2.dns-parking.com`). Si no, los registros de abajo no tienen efecto.
2. **Borrar** los registros que ya existen:
   - los de tipo **A** con nombre **@**,
   - el de tipo **CNAME** con nombre **www**,
   - cualquier registro **AAAA** con nombre **@** o **www**.
3. **Agregar** estos 5 registros:

| Tipo | Nombre | Apunta a | TTL |
| --- | --- | --- | --- |
| A | @ | `185.199.108.153` | 3600 |
| A | @ | `185.199.109.153` | 3600 |
| A | @ | `185.199.110.153` | 3600 |
| A | @ | `185.199.111.153` | 3600 |
| CNAME | www | `sadthiago.github.io` | 3600 |

Las cuatro IP son las de GitHub Pages (documentación oficial: https://docs.github.com/es/pages/configuring-a-custom-domain-for-your-github-pages-site/managing-a-custom-domain-for-your-github-pages-site).

Opcional, para IPv6, cuatro registros **AAAA** con nombre **@**: `2606:50c0:8000::153`, `2606:50c0:8001::153`, `2606:50c0:8002::153`, `2606:50c0:8003::153`.

No tocar los registros **MX** ni **TXT** si existen: son del correo.

## Paso 3: dominio en GitHub Pages

1. En GitHub: **sadthiago/ricnes-world-records → Settings → Pages**.
2. Comprobar que **Source** es *Deploy from a branch*, rama `main`, carpeta `/ (root)`.
3. En **Custom domain** escribir `ricnesworldrecords.com` y pulsar **Save**. GitHub crea solo un archivo `CNAME` en `main` con ese texto.
4. Esperar a que diga **DNS check successful**. Puede tardar de minutos a unas horas.
5. Marcar **Enforce HTTPS**. Si la casilla sale gris, GitHub todavía está generando el certificado: esperar y volver a mirar.

Recomendado: verificar el dominio en la cuenta de GitHub (**Settings de la cuenta → Pages → Add a domain**), que pide un registro TXT en Hostinger. Evita que otra cuenta de GitHub pueda usar el dominio.

## Paso 4: comprobar

Desde una terminal:

```bash
dig +short ricnesworldrecords.com A
```

Debe devolver las cuatro IP `185.199.10x.153`.

```bash
dig +short www.ricnesworldrecords.com CNAME
```

Debe devolver `sadthiago.github.io.`

```bash
curl -sI https://ricnesworldrecords.com | head -1
```

Debe devolver `HTTP/2 200` (cuando HTTPS ya esté activo).

En el navegador:

- `https://ricnesworldrecords.com` y `https://www.ricnesworldrecords.com` muestran la página con candado.
- `https://sadthiago.github.io/ricnes-world-records/` redirige al dominio.
- Probar en celular: menú, botón **Pagar**, formularios que abren WhatsApp, páginas de términos y privacidad.

## Problemas frecuentes

| Síntoma | Causa probable |
| --- | --- |
| Sale la página de "dominio estacionado" de Hostinger | Quedó un registro A viejo de `@`: borrarlo |
| GitHub dice *DNS check unsuccessful* | Los DNS aún no se propagan, o hay un AAAA viejo: esperar o borrarlo |
| *Enforce HTTPS* no se puede marcar | El certificado se está generando: esperar hasta 24 h |
| `www` no funciona | Falta el CNAME `www` → `sadthiago.github.io` |
| Error 404 de GitHub | El archivo `CNAME` no está en `main`, o Pages no publica desde `main` |

## Más adelante: pasar a WordPress

Cuando el cliente compre hosting (recomendado: Hostinger **Premium**, ver la conversación de compra):

1. Instalar WordPress en español desde hPanel, con el dominio `ricnesworldrecords.com`.
2. Volver a apuntar el dominio al hosting: en DNS, borrar los 4 registros A de GitHub y el CNAME `www`, y dejar los que indique Hostinger para el hosting (normalmente hPanel lo hace solo al asignar el dominio al sitio).
3. En GitHub, **Settings → Pages**, quitar el dominio personalizado.
4. Subir y activar `wordpress/ricnes.zip` (ver `wordpress/LEEME.md`).

## Seguridad

- Nunca pegar contraseñas, códigos de verificación ni datos de tarjeta en un chat.
- Los inicios de sesión (Hostinger, GitHub) y cualquier pago los hace la persona, no el asistente.
- No publicar en el sitio las direcciones de casa de Katherine y Juan David: el cliente no lo ha confirmado.

## Prompt para el chat local

Para abrir un chat de Claude Code en tu computador que te ayude a configurarlo, clona el repositorio, abre Claude Code en esa carpeta y pega esto:

```text
Lee docs/PUBLICAR.md de este repositorio (rama claude/intelligent-tesla-3jg4ef o main) y guíame para conectar el dominio ricnesworldrecords.com, comprado en Hostinger sin hosting, al sitio que ya está en GitHub Pages (sadthiago/ricnes-world-records, rama main).

Reglas:
- Yo inicio sesión en Hostinger y en GitHub; tú no escribas contraseñas ni códigos ni hagas pagos.
- Antes de borrar o cambiar un registro DNS, muéstrame cuál es y espera mi visto bueno.
- No cambies código del sitio ni hagas push a main sin preguntarme.
- Después de cada paso, comprueba con dig y curl (paso 4 de la guía) y dime qué falta.

Empieza por el paso 2: abre el panel DNS del dominio en Hostinger y dime qué registros hay ahora.
```
