# Cavita - Document Storage

A web application for document management with upload, download, and automatic cleanup functionality.

## Tech Stack

### Backend
- **PHP 8.3** with **Laravel 12**
- **Inertia.js** (server-side adapter v2) — bridges Laravel and Vue.js
- **MySQL 8.0** — primary database
- **MinIO** — S3-compatible object storage for document files
- **RabbitMQ 3.12** — message broker for async job processing
- **Laravel Queue** with `vladimir-yuldashev/laravel-queue-rabbitmq` — queue worker for RabbitMQ

### Frontend
- **Vue.js 3** with **TypeScript**
- **Inertia.js** (Vue3 adapter v2) — SPA-like navigation without a separate API
- **Bootstrap 5.3** — UI styling
- **Font Awesome 6** — icons
- **Vite** — frontend build tool

### Infrastructure
- **Docker** & **Docker Compose** — containerized services (Nginx, PHP-FPM, MySQL, RabbitMQ, MinIO)
- **Cron** — scheduled task for automatic deletion of old documents (daily at 1:00 AM)
- **Gmail SMTP** — email notifications on document deletion

## Features

- Upload PDF and DOCX documents (max 10 MB) with drag-and-drop support and progress bar
- Download documents through Laravel backend proxy (MinIO is not exposed to the host)
- Delete documents with email notification via RabbitMQ queue
- Automatic cleanup of documents older than 24 hours (cron job) with bulk email notification
- Paginated document list (10 items per page)

## Installation

### Prerequisites

- Docker and Docker Compose installed on your machine

### Steps

1. Clone the repository:
   ```bash
   git clone <repository-url>
   cd repository dir
   ```

2. Copy the environment file and adjust settings if needed:
   ```bash
   cp .env.example .env
   ```

3. Run the install script:
   ```bash
   chmod +x install.sh
   ./install.sh
   ```

   This script will:
   - Build Docker containers
   - Start all services (Nginx, PHP-FPM, MySQL, RabbitMQ, MinIO, Queue Worker)
   - Install PHP dependencies via Composer
   - Run database migrations
   - Clear application caches
   - Install frontend dependencies via npm
   - Build frontend assets with Vite

4. The application will be available at **http://localhost**

## Docker Services

| Service        | Description                                      |
|----------------|--------------------------------------------------|
| `nginx`        | Web server                                       |
| `php-fpm`      | PHP application server with cron                 |
| `mysql`        | Database                                         |
| `rabbitmq`     | Message broker (management UI on port 15672)     |
| `minio`        | Object storage (console on port 9001)            |
| `minio-init`   | Creates the MinIO bucket on first start          |
| `queue-worker` | Processes async jobs from RabbitMQ               |

## Useful Commands

```bash
# Start services
docker compose up -d

# Stop services
docker compose down

# Run database migrations
docker compose exec -T php-fpm php artisan migrate

# Rebuild frontend assets
docker compose exec -T php-fpm npm run build

# Manually run old document cleanup
docker compose exec -T php-fpm php artisan documents:delete-old

# View application logs
docker compose exec -T php-fpm tail -f storage/logs/laravel.log
```
## P. S.
I am sorry. I didn't use jQuery. Modern frontend framework is more natural with Laravel that jQuery :)

