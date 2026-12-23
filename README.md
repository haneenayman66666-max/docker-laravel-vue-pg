# Docker + Laravel + Vue + PostgreSQL (practice)

Containers:
- app      PHP 8.3 (runs Laravel)
- web      nginx (the web server)
- db       PostgreSQL 16
- node     Vite dev server (Vue)
- adminer  database viewer

Laravel is NOT included. You install it with Docker (step 2). That is the practice.

Needs: Docker Desktop running. Open a terminal in this folder.

## Steps

### 1. Build the PHP image
    docker compose build

### 2. Install Laravel (inside a container, no PHP needed on your PC)
    docker compose run --rm app composer create-project laravel/laravel .
It fills the empty `src/` folder. Takes a few minutes.

### 3. Start PHP, nginx and Postgres
    docker compose up -d app web db
    docker compose ps
Open http://localhost:8080 -> the Laravel welcome page.

### 4. Fix permissions (needed on Linux, harmless elsewhere)
    docker compose exec app chmod -R 777 storage bootstrap/cache

### 5. Add our code (task model, controller, routes, Vue files)
    docker compose exec app cp -r /overlay/. /var/www/html/
Look inside `overlay/` first to see what it adds.

### 6. Create the tables in Postgres
    docker compose exec app php artisan migrate

### 7. Install Vue (inside the node container)
    docker compose run --rm node sh -c "npm install && npm install vue @vitejs/plugin-vue"

### 8. Start Vite
    docker compose up -d node
Open http://localhost:8080 -> your Vue task list.
Edit `src/resources/js/App.vue`, save, and it updates by itself.

### 9. Look at the database
- Adminer: http://localhost:8081
  System: PostgreSQL, Server: db, User: laravel, Password: secret, Database: laravel
- Or by hand:
      docker compose exec db psql -U laravel -d laravel
      \dt
      SELECT * FROM tasks;
      \q

### 10. Learn the basics
    docker compose logs -f web
    docker compose exec app bash        (then: php artisan route:list, exit)
    docker compose exec app php artisan tinker

### 11. Data survives
    docker compose down
    docker compose up -d
Tasks are still there (volume `pg_data`).

### 12. Delete everything
    docker compose down -v
(-v deletes the database volume). Run migrate again after starting.

## Break it on purpose
- `docker compose stop db`, refresh the page, read the error.
- Change DB_PASS in `.env`, then `docker compose up -d`. See the error.
- `docker compose stop node`, refresh. Vue disappears (Vite is off).

## Challenges
1. Change the web port 8080 -> 9000 (also change APP_URL in docker-compose.yml).
2. Add Redis as a 6th container.
3. Add a new field `priority` to tasks (new migration, then show it in Vue).
4. Make a production Dockerfile that runs `npm run build`.
5. Put it in git. `.env` and `src/` are ignored; commit `docker/`, `overlay/`, compose file.

## Common problems
- "port already in use": change the left number of the port in docker-compose.yml.
- Vue page is blank: check `docker compose logs node`.
- Permission denied on storage (Linux): redo step 4.
