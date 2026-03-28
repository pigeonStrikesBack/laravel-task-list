# Laravel Course Docker Starter Kit 🚀

This repository provides a pre-configured Docker environment tailored for the [Udemy Laravel Beginner Fundamentals course](https://www.udemy.com/course/laravel-beginner-fundamentals/).

## 🛠️ Features
- **PHP 8.2-FPM** with all required Laravel extensions.
- **Nginx** (Web Server) configured for Laravel.
- **MariaDB** (Database) with external port mapping.
- **Adminer** (Database Management) on port `50000`.
- **Mailpit** (Local Email Testing) on port `58025`.

## 🚀 Getting Started

1. **Clone this repository**
2. **Setup your environment:**
```bash
cp .env.example .env
```

3. **Launch Docker Compose:**
```bash
docker compose up -d
```


4. **Visit the Dashboard:**
Go to `http://localhost:8080` to verify your installation.

## 📦 Creating a Laravel Project

Once the containers are running, you can install Laravel inside the `app` container:

```bash
docker exec -it laravel-app composer create-project laravel/laravel .
```

## 🛠️ Troubleshooting: Changing Database Credentials
If you modify `DB_PASSWORD` or `DB_USERNAME` in your `.env` file after the first start, MariaDB won't recognize them because the data is already persisted in the volume.

To apply new credentials, you must recreate the database volume:
```bash
docker compose down -v
docker compose up -d
```
Note: This will delete all existing data in your local database.


## ⚖️ License

MIT License. Feel free to use it for your learning journey!
