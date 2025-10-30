## AI Workshop – Laravel aplikace

### Co to je
Jednoduchá Laravel 11 aplikace (PHP 8.3, Vite 7, Tailwind 4) s SQLite databází. Lze spustit přes Docker nebo lokálně (PHP + Composer + Node).

---

## Rychlý start (Docker)

### Požadavky
- Docker Desktop
- Make (volitelné, ale doporučené)

### 1) Inicializace a spuštění jedním příkazem
```bash
make docker-init
```
- Nainstaluje Composer a NPM závislosti do kontejnerů
- Vytvoří `.env` (pokud chybí)
- Sestaví image, spustí kontejnery
- Vygeneruje `APP_KEY`
- Spustí migrace

Po dokončení běží aplikace na `http://localhost:8000`.

### 2) Development s hot reload (Vite + PHP built‑in)
```bash
make docker-dev
```
- Laravel dev server: `http://localhost:8001`
- Vite dev server (HMR): `http://localhost:5173`

### Užitečné Docker příkazy
```bash
# Spustit/stopnout prod profile
make docker-up
make docker-down

# Logy
make docker-logs

# Shell do app kontejneru
make docker-shell

# Composer a NPM příkazy v kontejnerech
make docker-composer CMD="install"
make docker-npm CMD="run build"
```

Poznámka: Docker používá SQLite (svázáno přes volume `./database`). Prod profil vystavuje `http://localhost:8000`. Dev profil vystavuje `http://localhost:8001` (PHP) a `http://localhost:5173` (Vite HMR).

---

## Rychlý start (lokálně bez Dockeru)

### Požadavky
- PHP 8.3+
- Composer 2+
- Node 20+ a npm 10+
- SQLite (souborová DB, nic neinstalujete)

### 1) Instalace závislostí
```bash
make init
```
Tento příkaz provede:
- `composer install`
- `npm install`
- vytvoří `.env` z `.env.example` (pokud chybí)
- `php artisan key:generate`
- `php artisan migrate`

### 2) Spuštění vývoje (Laravel + Vite)
```bash
make dev
```
- Laravel na `http://127.0.0.1:8000`
- Vite běží paralelně (HMR)

### Alternativně ručně
```bash
cp .env.example .env
php artisan key:generate
php artisan migrate --seed   # volitelné: naplnění daty

npm run dev                  # nebo: npm run build pro produkční assety
php artisan serve
```

---

## Konfigurace databáze
- Výchozí připojení je `sqlite` (`config/database.php`).
- Soubor DB: `database/database.sqlite`.
- Pokud neexistuje, vytvořte prázdný soubor:
```bash
touch database/database.sqlite
```

Env proměnné (výchozí pro SQLite – obvykle nemusíte měnit):
```dotenv
DB_CONNECTION=sqlite
DB_DATABASE="${BASE_PATH}/database/database.sqlite"
```

---

## Build a příkazy

### Make cíle (lokálně)
```bash
make help
make init          # instalace deps, .env, migrace
make dev           # spustí Laravel + Vite (HMR)
make seed          # db:seed
make fresh         # migrate:fresh --seed
make build         # npm run build
make clean         # vyčištění cache a buildů
```

### NPM skripty
```bash
npm run dev        # Vite dev server (HMR)
npm run build      # Vite build
```

---

## Cesty a porty
- Docker prod: `http://localhost:8000`
- Docker dev: `http://localhost:8001` (PHP), `http://localhost:5173` (Vite)
- Lokální dev: `http://127.0.0.1:8000` (php artisan serve), Vite HMR běží automaticky

Vite je nastaven na `host 0.0.0.0`, port `5173`, HMR host `localhost` (viz `vite.config.js`). V Docker dev profilu se port `5173` mapuje ven.

---

## Troubleshooting
- Po klonování chybí `APP_KEY` → spusťte `php artisan key:generate` nebo `make init` / `make docker-init`.
- Nefunguje HMR v Dockeru → ujistěte se, že běží profil `dev` a otevřený je `http://localhost:5173`.
- Chybí DB soubor → vytvořte `database/database.sqlite` a spusťte migrace.
- Práva k `storage`/`bootstrap/cache` → na lokálu:
```bash
chmod -R 775 storage bootstrap/cache
```
- Vyčištění cache při podivných chybách:
```bash
make clean
```

---

## Užitečné artisan příkazy
```bash
php artisan migrate
php artisan migrate:fresh --seed
php artisan tinker
php artisan route:list
```

---

## Stručná architektura
- Backend: Laravel 11, SQLite, migrace a seedery v `database/`
- Frontend: Vite 7, Tailwind 4, entry `resources/css/app.css`, `resources/js/app.js`
- Docker: více-stage build (Node → PHP-FPM + nginx + supervisor), prod port `80` mapován na host `8000`

---

## Licence
Interní workshopový projekt.


