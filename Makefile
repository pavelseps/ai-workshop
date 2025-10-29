.PHONY: init dev seed clean help docker-build docker-up docker-down docker-logs docker-shell docker-composer docker-npm docker-init

help: ## Zobrazí nápovědu
	@echo "Dostupné příkazy:"
	@grep -E '^[a-zA-Z_-]+:.*?## .*$$' $(MAKEFILE_LIST) | awk 'BEGIN {FS = ":.*?## "}; {printf "\033[36m%-15s\033[0m %s\n", $$1, $$2}'

# Docker příkazy
docker-build: ## Sestaví Docker image
	@echo "🐳 Sestavuji Docker image..."
	docker-compose build
	@echo "✅ Docker image sestaven!"

docker-up: ## Spustí Docker kontejnery (produkční build)
	@echo "🐳 Spouštím Docker kontejnery..."
	docker-compose up -d
	@echo "✅ Kontejnery spuštěny na http://localhost:8000"

docker-dev: ## Spustí Docker kontejnery s hot reload pro development
	@echo "🐳 Spouštím development kontejnery s hot reload..."
	docker-compose --profile dev up -d dev
	@echo "✅ Development server spuštěn na http://localhost:8001"
	@echo "✅ Vite dev server na http://localhost:5173"

docker-down: ## Zastaví Docker kontejnery
	@echo "🐳 Zastavuji Docker kontejnery..."
	docker-compose down
	@echo "✅ Kontejnery zastaveny!"

docker-logs: ## Zobrazí logy z Docker kontejnerů
	docker-compose logs -f

docker-shell: ## Otevře shell v aplikačním kontejneru
	docker-compose exec app sh

docker-composer: ## Spustí Composer příkaz (použití: make docker-composer CMD="install")
	docker-compose run --rm composer $(CMD)

docker-npm: ## Spustí NPM příkaz (použití: make docker-npm CMD="install")
	docker-compose run --rm node npm $(CMD)

docker-init: ## Inicializuje projekt v Dockeru
	@echo "🐳 Inicializuji projekt v Dockeru..."
	@echo "📦 Instaluji závislosti..."
	docker-compose run --rm composer install
	docker-compose run --rm node npm install
	@echo "📝 Vytvářím .env soubor..."
	@if [ ! -f .env ]; then \
		cp .env.example .env; \
		echo "✅ .env soubor vytvořen"; \
	else \
		echo "⚠️  .env soubor již existuje"; \
	fi
	@echo "🏗️  Builduji Docker kontejner..."
	docker-compose build
	@echo "🚀 Spouštím kontejnery..."
	docker-compose up -d
	@echo "⏳ Čekám na spuštění kontejnerů..."
	sleep 5
	@echo "🔑 Generuji aplikační klíč..."
	docker-compose exec app php artisan key:generate
	@echo "🗄️  Spouštím migrace..."
	docker-compose exec app php artisan migrate --force
	@echo "✅ Inicializace dokončena! Aplikace běží na http://localhost:8000"

init: ## Inicializuje projekt (instalace závislostí, vytvoření .env, migrace)
	@echo "📦 Instaluji PHP závislosti..."
	composer install
	@echo "📦 Instaluji NPM závislosti..."
	npm install
	@echo "📝 Vytvářím .env soubor..."
	@if [ ! -f .env ]; then \
		cp .env.example .env; \
		echo "✅ .env soubor vytvořen"; \
	else \
		echo "⚠️  .env soubor již existuje"; \
	fi
	@echo "🔑 Generuji aplikační klíč..."
	php artisan key:generate
	@echo "🗄️  Spouštím migrace..."
	php artisan migrate
	@echo "✅ Inicializace dokončena!"

dev: ## Spustí development servery (Laravel + Vite)
	@echo "🚀 Spouštím development servery..."
	@trap 'kill 0' EXIT; \
	php artisan serve & \
	npm run dev

seed: ## Naplní databázi testovacími daty
	@echo "🌱 Naplňuji databázi daty..."
	php artisan db:seed
	@echo "✅ Seedování dokončeno!"

fresh: ## Resetuje databázi a naplní ji novými daty
	@echo "🔄 Resetuji databázi..."
	php artisan migrate:fresh --seed
	@echo "✅ Databáze resetována a naplněna!"

clean: ## Vyčistí cache a build soubory
	@echo "🧹 Čistím cache..."
	php artisan cache:clear
	php artisan config:clear
	php artisan route:clear
	php artisan view:clear
	@if [ -d public/build ]; then rm -rf public/build; fi
	@if [ -d public/hot ]; then rm -rf public/hot; fi
	@echo "✅ Cache vyčištěna!"

build: ## Buildne produkční assety
	@echo "🏗️  Builduji produkční assety..."
	npm run build
	@echo "✅ Build dokončen!"
