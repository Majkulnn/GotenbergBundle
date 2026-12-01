COMPOSE = docker compose
APP = $(COMPOSE) run --rm app
PHPSTAN_CONFIG ?= phpstan-5.4.dist.neon

.PHONY: build up down restart status logs shell bash install test phpstan cs-fix docs clean

build:
	$(COMPOSE) build

up:
	$(COMPOSE) up --detach

down:
	$(COMPOSE) down

restart:
	$(COMPOSE) restart

status:
	$(COMPOSE) ps

logs:
	$(COMPOSE) logs --follow app

shell:
	$(COMPOSE) exec app sh

bash:
	$(COMPOSE) exec app bash

install:
	$(APP) sh -lc 'composer global config --no-plugins allow-plugins.symfony/flex true && composer global require symfony/flex --no-progress && composer install --prefer-dist --no-progress'

test:
	$(APP) ./vendor/bin/phpunit --display-all-issues

phpstan:
	$(APP) sh -lc 'php -dmemory_limit=-1 ./vendor/bin/phpstan analyse --configuration=$(PHPSTAN_CONFIG)'

cs-fix:
	$(APP) sh -lc 'composer global require friendsofphp/php-cs-fixer --no-progress && "$$(composer global config home)/vendor/bin/php-cs-fixer" fix'

docs:
	$(APP) php ./docs/generate.php

clean:
	$(COMPOSE) down --volumes --remove-orphans
