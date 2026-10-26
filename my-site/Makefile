APP_SERVICE = app

.PHONY: service-start service-stop service-restart \
        env-start env-stop env-cleanup \
		migration-fresh migration-seed migration-up migration-down migration-status \
		queue-work schedule-run schedule-work stats-send

service-start:
	@docker compose up -d

service-stop:
	@docker compose down

service-restart:
	@docker compose restart

service-start-build:
	@docker compose up -d --build

env-start:
	@docker compose up -d postgres

env-stop:
	@docker compose stop postgres

env-cleanup:
	@printf "Вы хотите очистить Volume файлы? [y/N] " ; \
    read ans; \
    if [ "$$ans" = "y" ]; then \
        docker compose down -v ; \
        rm -rf out/pgdata ; \
    else \
        printf "Отмена очистки Volume файлов\n" ; \
    fi

migration-up:
	@docker compose exec $(APP_SERVICE) php artisan migrate

migration-fresh:
	@docker compose exec $(APP_SERVICE) php artisan migrate:fresh

migration-down:
	@docker compose exec $(APP_SERVICE) php artisan migrate:rollback

migration-status:
	@docker compose exec $(APP_SERVICE) php artisan migrate:status

migration-seed:
	@docker compose exec $(APP_SERVICE) php artisan db:seed

queue-work:
	@docker compose exec $(APP_SERVICE) php artisan queue:work

schedule-run:
	@docker compose exec $(APP_SERVICE) php artisan schedule:run

schedule-work:
	@docker compose exec $(APP_SERVICE) php artisan schedule:work

stats-send:
	@docker compose exec $(APP_SERVICE) php artisan stats:daily
