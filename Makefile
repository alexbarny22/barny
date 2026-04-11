.PHONY: up down setup seed restart logs clean help

help: ## Show this help
	@grep -E '^[a-zA-Z_-]+:.*?## .*$$' $(MAKEFILE_LIST) | sort | awk 'BEGIN {FS = ":.*?## "}; {printf "\033[36m%-15s\033[0m %s\n", $$1, $$2}'

up: ## Start all services
	docker compose up -d

down: ## Stop all services
	docker compose down

setup: up ## Install WordPress + WooCommerce
	@echo "Waiting for services to start..."
	@sleep 15
	docker compose run --rm --no-deps wpcli sh /scripts/setup.sh

seed: ## Seed 30 fake products
	docker compose run --rm --no-deps wpcli sh /scripts/seed-products.sh

install: setup seed ## Full install: start, setup, and seed

restart: down up ## Restart all services

logs: ## Tail WordPress logs
	docker compose logs -f wordpress

clean: ## Stop and remove all data (fresh start)
	docker compose down -v
	@echo "All data removed. Run 'make install' for a fresh setup."
