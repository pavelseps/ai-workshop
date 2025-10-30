# MealVal - Aplikace pro správu jídelen

Moderní webová aplikace pro správu jídelen, jídel, menu a alergenů s krásným glass morphism designem.

## 🚀 Rychlý start

### Předpoklady
- PHP 8.2 nebo vyšší
- Composer
- Node.js 20 nebo vyšší
- SQLite (nebo jiná databáze)

### Instalace a spuštění

#### Varianta 1: Lokální instalace (doporučeno pro vývoj)

1. **Naklonujte repozitář**
```bash
git clone <repository-url>
cd ai-workshop
```

2. **Inicializujte projekt**
```bash
make init
```
Tento příkaz:
- Nainstaluje PHP závislosti (composer install)
- Nainstaluje NPM závislosti (npm install)
- Vytvoří .env soubor z .env.example
- Vygeneruje aplikační klíč
- Spustí databázové migrace

3. **Naplňte databázi testovacími daty (volitelné)**
```bash
make seed
```

4. **Spusťte vývojové servery**
```bash
make dev
```
Aplikace běží na: http://localhost:8000

#### Varianta 2: Docker instalace (doporučeno pro produkci)

1. **Inicializujte Docker projekt**
```bash
make docker-init
```
Tento příkaz:
- Nainstaluje všechny závislosti
- Vytvoří Docker image
- Spustí kontejnery
- Vygeneruje klíč a spustí migrace

2. **Aplikace běží na**: http://localhost:8000

#### Varianta 3: Manuální instalace

```bash
# 1. Instalace závislostí
composer install
npm install

# 2. Konfigurace prostředí
cp .env.example .env
php artisan key:generate

# 3. Databáze
php artisan migrate
php artisan db:seed  # volitelné

# 4. Build assetů
npm run build

# 5. Spuštění serveru
php artisan serve
```

## 📋 Dostupné příkazy

### Makefile příkazy (lokální vývoj)

```bash
make help          # Zobrazí všechny dostupné příkazy
make init          # Inicializuje projekt
make dev           # Spustí development servery
make seed          # Naplní databázi testovacími daty
make fresh         # Resetuje databázi a naplní ji novými daty
make clean         # Vyčistí cache
make build         # Buildne produkční assety
```

### Docker příkazy

```bash
make docker-init       # Inicializuje projekt v Dockeru
make docker-build      # Sestaví Docker image
make docker-up         # Spustí kontejnery (produkce)
make docker-dev        # Spustí s hot reload (vývoj)
make docker-down       # Zastaví kontejnery
make docker-logs       # Zobrazí logy
make docker-shell      # Otevře shell v kontejneru
```

### Composer příkazy (přímo)

```bash
composer setup     # Kompletní setup projektu
composer dev       # Spustí všechny dev servery najednou
composer test      # Spustí PHPUnit testy
```

### NPM příkazy

```bash
npm run dev        # Spustí Vite dev server
npm run build      # Buildne produkční assety
```

### Artisan příkazy

```bash
php artisan migrate          # Spustí migrace
php artisan migrate:fresh    # Resetuje databázi
php artisan db:seed          # Naplní databázi daty
php artisan tinker           # Otevře interaktivní konzoli
php artisan test             # Spustí testy
```

## 🏗️ Struktura aplikace

### Moduly

**Jídelny (Canteens)**
- Správa jídelen
- Název, lokace, popis
- URL: `/canteens`

**Jídla (Meals)**
- Správa jídel
- Název, popis, cena
- Alergeny a ingredience
- URL: `/meals`

**Menu**
- Denní menu pro jídelny
- Propojení jídla, jídelny a data
- URL: `/menus`

**Alergeny (Allergens)**
- Databáze alergenů
- Název, kód, popis
- URL: `/allergens`

### Technologie

- **Backend**: Laravel 12 (PHP 8.2+)
- **Frontend**: Vite 7 + Tailwind CSS 4
- **Databáze**: SQLite (výchozí) / MySQL / PostgreSQL
- **Design**: Glass Morphism s gradientovým pozadím
- **Font**: Inter (Google Fonts)

## 🎨 Design systém

Aplikace používá moderní **glass morphism** design s těmito prvky:
- Frosted glass efekty na kartách a navigaci
- Gradient pozadí (purple-to-indigo)
- Smooth animace a hover efekty
- Responzivní layout
- Ikony Heroicons

## 📦 Databázové seedery

Aplikace obsahuje seedery pro testovací data:
- `AllergenSeeder` - 14 běžných alergenů
- `CanteenSeeder` - 3 testovací jídelny
- `MealSeeder` - Různá jídla s alergeny
- `MenuSeeder` - Denní menu na následujících 7 dní

Spuštění seederů:
```bash
php artisan db:seed
```

## 🧪 Testování

Spuštění testů:
```bash
composer test
# nebo
php artisan test
```

## 🔧 Konfigurace

### Databáze
Výchozí konfigurace používá SQLite. Pro změnu databáze upravte `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=mealval
DB_USERNAME=root
DB_PASSWORD=
```

### Environment proměnné
Klíčové proměnné v `.env`:
```env
APP_NAME=MealVal
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000
```

## 🐳 Docker specifika

### Porty
- **8000**: Produkční aplikace (docker-up)
- **8001**: Development aplikace (docker-dev)
- **5173**: Vite dev server (docker-dev)

### Volumes
- Celý projekt je namapován do `/var/www/html` v kontejneru
- SQLite databáze je perzistentní

### Profily
- `default`: Produkční běh
- `dev`: Development s hot reload
- `tools`: Composer a NPM utility

## 📝 Troubleshooting

### Cache problémy
```bash
make clean
# nebo
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

### Problémy s oprávněními
```bash
chmod -R 775 storage bootstrap/cache
```

### NPM/Node problémy
```bash
rm -rf node_modules package-lock.json
npm install
```

### Composer problémy
```bash
rm -rf vendor composer.lock
composer install
```

### Docker problémy
```bash
make docker-down
docker system prune -a
make docker-init
```

## 📖 Dokumentace

Pro komplexní testovací scénáře viz [TESTING.md](TESTING.md)

## 🤝 Vývoj

### Přidání nové migrace
```bash
php artisan make:migration create_table_name
```

### Přidání nového modelu
```bash
php artisan make:model ModelName -m
```

### Přidání nového controlleru
```bash
php artisan make:controller ControllerName --resource
```

## 📄 Licence

MIT License

## 👥 Autoři

MealVal Team

---

*Poslední aktualizace: 30. října 2025*

