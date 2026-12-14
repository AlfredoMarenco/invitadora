---
name: devops-git-deployment
description: >-
  Use this skill when managing Git branches, commits, pull requests, Vite production builds,
  or VPS production deployments on boletea-vps (cPanel user eladoracom) for Invitadora.
---

# DevOps, Git Workflow & VPS Deployment Skill (`Invitadora` / `eladoracom`)

## 1. Git & Commit Standards (Conventional Commits)
- Verificar siempre `git status` y `git diff` antes de hacer `git add`.
- Nunca subir `.env`, credenciales, bases SQLite locales (`database/database.sqlite`) ni `/public/build`. La carpeta `.agents/` sí se versiona en Git para sincronizar el equipo de agentes entre dispositivos.
- Usar **Conventional Commits**:
  - `feat(seo): update AJ monogram favicons and add personalized WhatsApp/Open Graph metadata`
  - `fix(invitation): modal portal, tablet scaling & iOS image rendering`

## 2. Pre-Flight Local Checks (Windows / PowerShell)
Antes de empujar cambios a `origin/master`:
1. `.\vendor\bin\pint --dirty`
2. `npm.cmd run types:check`
3. `npm.cmd run build`
4. `php artisan test`

> En Windows PowerShell, usar siempre `npm.cmd` / `npx.cmd` para evitar bloqueos de `ExecutionPolicy` sobre `npm.ps1`.

## 3. VPS Production Environment (`boletea-vps` -> `eladoracom`)
- **SSH Alias**: `boletea-vps` (`root@162.240.146.14`, Puerto `22022`)
- **cPanel Account User**: **`eladoracom`** (`/home/eladoracom`)
- **Production Domain (`APP_URL`)**: `https://adrianayjoaquin.eladora.com.mx`
- **Project Path**: `/home/eladoracom/invitadora`
- **Web DocumentRoot**: `/home/eladoracom/invitadora/public`
- **Sibling Isolation (PROHIBIDO TOCAR)**:
  - `/home/eladoracom/eladoraprint`
  - `/home/eladoracom/public_html` (DocumentRoot de `eladoraprint`)
  - `/home/eladoracom/adrianayjoaquin`

### Reglas Críticas en el Servidor
1. **Usuario y Encoding**: Ejecutar siempre todo bloque dentro de `su - eladoracom -s /bin/bash` y filtrar BOM UTF-8 + `\r` al enviar scripts desde PowerShell 5.1: `ssh boletea-vps "sed '1s/^\xEF\xBB\xBF//' | tr -d '\r' | su - eladoracom -s /bin/bash"`.
2. **Binarios explícitos**: En shells no interactivas los `alias` de `~/.bashrc` no se expanden; invocar siempre:
   - PHP 8.3: `/usr/local/bin/ea-php83`
   - Composer: `/usr/local/bin/ea-php83 -d allow_url_fopen=On /home/eladoracom/bin/composer`
   - Node / NPM (NVM): cargar `export NVM_DIR="$HOME/.nvm" && [ -s "$NVM_DIR/nvm.sh" ] && . "$NVM_DIR/nvm.sh"`
3. **Protección de MultiPHP (`public/.htaccess`, `public/.user.ini`, `public/php.ini`)**:
   - `public/.htaccess` tiene directivas generadas por cPanel (`AddHandler application/x-httpd-ea-php83` y `upload_max_filesize 1G`).
   - **NUNCA** ejecutar `git reset --hard` ni `git checkout -- public/.htaccess`.
   - Si hay cambios locales en `package-lock.json` generados por `npm install` previo en el servidor, restaurar únicamente `git checkout -- package-lock.json` antes de `git pull origin master`.

### Patrón Oficial de Despliegue desde Windows PowerShell
```powershell
@'
set -e
export NVM_DIR="$HOME/.nvm"
[ -s "$NVM_DIR/nvm.sh" ] && . "$NVM_DIR/nvm.sh"
PHP_BIN="/usr/local/bin/ea-php83"
COMPOSER_CMD="/usr/local/bin/ea-php83 -d allow_url_fopen=On /home/eladoracom/bin/composer"

cd /home/eladoracom/invitadora
git checkout -- package-lock.json 2>/dev/null || true
git fetch origin
git checkout master
git pull --ff-only origin master

$COMPOSER_CMD install --no-dev --optimize-autoloader --no-interaction
npm install --no-audit --no-fund
npm run build
git checkout -- package-lock.json 2>/dev/null || true

$PHP_BIN artisan migrate --force
[ -L public/storage ] || $PHP_BIN artisan storage:link
$PHP_BIN artisan optimize:clear
'@ | ssh boletea-vps "tr -d '\r' | su - eladoracom -s /bin/bash"
```

## 4. Verificación Post-Despliegue
Después de desplegar en `/home/eladoracom/invitadora`, comprobar siempre:
1. `git rev-parse --short HEAD` en el servidor coincide con `origin/master`.
2. `https://adrianayjoaquin.eladora.com.mx` responde `HTTP 200` y renderiza las etiquetas `<meta property="og:title">`, `<meta property="og:image">` y los íconos `/favicon.svg?v=2` y `/images/og-share.jpg` (`HTTP 200`).
3. **ModSecurity (`boletea-vps`)**: `/etc/apache2/conf.d/modsec/modsec2.user.conf` contiene la regla `id:1000200` acotada a `adrianayjoaquin.eladora.com.mx` para permitir `PUT PATCH DELETE` en el panel administrativo Inertia. Verificar con `curl -s -o /dev/null -w '%{http_code}\n' -X PUT https://adrianayjoaquin.eladora.com.mx/public/rsvp/TEST` que devuelva `419` (CSRF de Laravel) y **nunca** `403` (bloqueo de ModSecurity).
