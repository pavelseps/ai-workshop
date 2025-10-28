.PHONY: init dev seed clean help

help: ## Zobrazí nápovědu
	@echo "Dostupné příkazy:"
	@grep -E '^[a-zA-Z_-]+:.*?## .*$$' $(MAKEFILE_LIST) | awk 'BEGIN {FS = ":.*?## "}; {printf "\033[36m%-15s\033[0m %s\n", $$1, $$2}'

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
