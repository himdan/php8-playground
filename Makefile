build:
	docker compose up -d  --build
up:
	docker compose up -d
down:
	docker compose down 
shell-cli: up
	docker compose exec php-cli bash -l