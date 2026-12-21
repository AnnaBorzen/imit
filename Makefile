.DEFAULT_GOAL := help
DC := docker compose

.PHONY: help up down down-v restart fresh migrate seed admin assets test logs ps shell

help: ## Show available commands
	@grep -E '^[a-zA-Z_-]+:.*?## ' $(MAKEFILE_LIST) | awk 'BEGIN {FS = ":.*?## "}; {printf "  \033[36m%-10s\033[0m %s\n", $$1, $$2}'

up: ## Build and start the stack (app, nginx, mysql, reverb, queue)
	$(DC) up -d --build

down: ## Stop the stack
	$(DC) down

down-v: ## Stop the stack and delete the database volume
	$(DC) down -v

restart: ## Restart the stack (down + up)
	$(MAKE) down
	$(MAKE) up

fresh: ## Recreate the database and load demo data
	$(DC) exec app php artisan migrate:fresh --seed --force

migrate: ## Run pending migrations
	$(DC) exec app php artisan migrate --force

seed: ## Run seeders
	$(DC) exec app php artisan db:seed --force

admin: ## Create the default /admin administrator (or reset it with php artisan app:create-admin --force)
	$(DC) exec app php artisan app:create-admin

assets: ## Install npm packages and build frontend assets
	$(DC) run --rm assets

test: ## Run the test suite (SQLite in memory)
	$(DC) exec app php artisan test

logs: ## Follow container logs
	$(DC) logs -f

ps: ## Show container status
	$(DC) ps

shell: ## Open a shell in the app container
	$(DC) exec app bash
