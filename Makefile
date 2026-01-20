.PHONY: help build up down shell test install clean

help: ## Show this help message
	@echo 'Usage: make [target]'
	@echo ''
	@echo 'Available targets:'
	@awk 'BEGIN {FS = ":.*?## "} /^[a-zA-Z_-]+:.*?## / {printf "  %-15s %s\n", $$1, $$2}' $(MAKEFILE_LIST)

DOCKER_COMPOSE = docker compose

build: ## Build Docker image
	$(DOCKER_COMPOSE) build

up: ## Start jukebox container
	$(DOCKER_COMPOSE) up

down: ## Stop jukebox container
	$(DOCKER_COMPOSE) down

shell: ## Open shell in container
	$(DOCKER_COMPOSE) run --rm jukebox /bin/bash

test: ## Run tests
	$(DOCKER_COMPOSE) run --rm jukebox vendor/bin/phpunit

install: ## Install dependencies
	$(DOCKER_COMPOSE) run --rm jukebox composer install

dev-install: ## Install dependencies with dev packages
	$(DOCKER_COMPOSE) run --rm jukebox composer install --dev

clean: ## Clean vendor and cache
	$(DOCKER_COMPOSE) run --rm jukebox rm -rf vendor composer.lock

run: ## Run jukebox application
	$(DOCKER_COMPOSE) run --rm jukebox php bin/jukebox.php jukebox:play

local-install: ## Install dependencies locally
	composer install

local-test: ## Run tests locally
	vendor/bin/phpunit

local-run: ## Run jukebox locally
	php bin/jukebox.php jukebox:play
