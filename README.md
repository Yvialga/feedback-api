# Feedback Application
Feedbask is API for game creator, software owner, IT agency and so on.

## Description
This API will make integration of user feedback easier in your software, video game or web application.

## Stack & prerequisites
- Composer 2.8.12+  
- php 8.2
- Symfony 7.4
- PostGreSQL 16
- Docker

## Install the project

1. Clone the project
```bash
git clone https://github.com/Yvialga/feedback-api
```

2. Install the dependencies
```bash
composer install
```

3.1 Create .env.local file and set DATABASE_URL and APP_ENV variables
```bash
cp .env .env.local 
```

3.2 Same thing with .env.dev file and set APP_SECRET variable
```bash
cp .env.dev .env.dev.local 
```

---
### 4. Step to run database
4.1 Create a PostgreSQL container with a [configuration similar to this compose.yml](docs/db/compose.yml)  

4.2 Run the container
```bash
docker compose up -d
```

4.3 Make sure to enable pdo_pgsql extension in your php.ini

4.4 Create the datebase
```bash
symfony console doctrine:database:create # or php bin/console doctrine:...
```

4.5 Migrate the database
```bash
symfony console doctrine:migrations:migrate
```

---

5. Run the project locally
```bash
symfony serve # or `php -S 127.0.0.1:80 -t public` at your convenience
```

## Structure
The basic N-tier Architecture of Symfony.

docs/   - documentation files

## Database
[See schema documentation](docs/db/schemas.md)

## Tests
Soon...

## License
[GNU General Public License v3.0](LICENSE)
