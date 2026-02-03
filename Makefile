.PHONY: $(MAKECMDGOALS)

ssh:
	docker exec -it native-php-electron bash

ssh-root:
	docker exec -it -u root native-php-electron bash

build:
	docker compose build --no-cache

up:
	docker compose up -d
