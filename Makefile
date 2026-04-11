.PHONY: setup start stop restart clean logs wpcli

setup: ## Full store setup (first time)
	bash setup.sh

start: ## Start all containers
	docker compose up -d

stop: ## Stop all containers
	docker compose down

restart: ## Restart all containers
	docker compose restart

clean: ## Stop and remove all data (volumes)
	docker compose down -v

logs: ## Follow WordPress logs
	docker compose logs -f wordpress

wpcli: ## Run WP-CLI command (usage: make wpcli CMD="plugin list")
	docker compose run --rm wpcli wp $(CMD)
