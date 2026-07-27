SERVICE = flowship-frontend
COMPOSE = docker compose

.DEFAULT_GOAL := help

.PHONY: help up down stop start restart build rebuild logs shell ps \
        install install-dev uninstall update ci lint lint-fix typecheck \
        build-app info clean clean-all stop-all

help:
	@echo ""
	@echo "=========================================="
	@echo "       FlowShip Frontend - Docker Development"
	@echo "=========================================="
	@echo ""
	@echo "Docker:"
	@echo "  make up                 Levantar el proyecto"
	@echo "  make down               Detener y eliminar contenedores"
	@echo "  make stop               Detener sin eliminar"
	@echo "  make start              Iniciar contenedores detenidos"
	@echo "  make restart            Reiniciar el servicio"
	@echo "  make build              Construir y levantar"
	@echo "  make rebuild            Reconstruir completamente"
	@echo "  make logs               Ver logs"
	@echo "  make shell              Entrar al contenedor"
	@echo "  make ps                 Ver estado"
	@echo ""
	@echo "NPM:"
	@echo "  make install P=axios"
	@echo "  make install-dev P=eslint"
	@echo "  make uninstall P=axios"
	@echo "  make update"
	@echo "  make ci"
	@echo ""
	@echo "Quasar:"
	@echo "  make lint"
	@echo "  make lint-fix"
	@echo "  make typecheck"
	@echo "  make build-app"
	@echo "  make info"
	@echo ""
	@echo "Limpieza:"
	@echo "  make clean"
	@echo "  make clean-all"
	@echo "  make stop-all"
	@echo ""

up:
	$(COMPOSE) up -d

down:
	$(COMPOSE) down

stop:
	$(COMPOSE) stop

start:
	$(COMPOSE) start

restart:
	$(COMPOSE) restart $(SERVICE)

build:
	$(COMPOSE) up -d --build

rebuild:
	$(COMPOSE) down -v --remove-orphans
	$(COMPOSE) build --no-cache
	$(COMPOSE) up -d --force-recreate

logs:
	$(COMPOSE) logs -f $(SERVICE)

shell:
	$(COMPOSE) exec $(SERVICE) sh

ps:
	$(COMPOSE) ps

install:
ifndef P
	$(error Debes indicar el paquete. Ejemplo: make install P=axios)
endif
	$(COMPOSE) exec $(SERVICE) npm install $(P)

install-dev:
ifndef P
	$(error Debes indicar el paquete. Ejemplo: make install-dev P=eslint)
endif
	$(COMPOSE) exec $(SERVICE) npm install -D $(P)

uninstall:
ifndef P
	$(error Debes indicar el paquete. Ejemplo: make uninstall P=axios)
endif
	$(COMPOSE) exec $(SERVICE) npm uninstall $(P)

update:
	$(COMPOSE) exec $(SERVICE) npm update

ci:
	$(COMPOSE) exec $(SERVICE) npm ci

lint:
	$(COMPOSE) exec $(SERVICE) npm run lint

lint-fix:
	$(COMPOSE) exec $(SERVICE) npm run lint -- --fix

typecheck:
	$(COMPOSE) exec $(SERVICE) npm run typecheck

build-app:
	$(COMPOSE) exec $(SERVICE) npm run build

info:
	$(COMPOSE) exec $(SERVICE) node --version
	$(COMPOSE) exec $(SERVICE) npm --version
	$(COMPOSE) exec $(SERVICE) npx quasar info

clean:
	$(COMPOSE) down --remove-orphans

clean-all:
	$(COMPOSE) down -v --remove-orphans

stop-all:
	@containers=$$(docker ps -q); \
	if [ -n "$$containers" ]; then \
		docker stop $$containers; \
	else \
		echo "No hay contenedores activos"; \
	fi