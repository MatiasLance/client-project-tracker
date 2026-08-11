# Client Project Tracker

A simple project tracker for digital agencies. Project managers can create, update, filter, and delete client projects through a Vue UI backed by a Laravel REST API and MySQL.

## Stack

- **Frontend:** Vue 3 + Vite + Vue Router
- **Backend:** Laravel 13 (REST API)
- **Database:** MySQL 8.4
- **Gateway:** Nginx reverse proxy
- **Runtime:** Docker Compose

## Features

- Full CRUD for projects (`/projects`)
- Validation for required fields, status, priority, and date order
- Search, status/priority filters, and sorting
- Dockerized frontend, backend, MySQL, and Nginx

## Project fields

| Field | Notes |
| --- | --- |
| ID | Auto-generated |
| Client Name | Required |
| Project Name | Required |
| Description | Optional |
| Status | Planning, In Progress, On Hold, Completed |
| Priority | Low, Medium, High |
| Start Date | Optional |
| Due Date | Optional; cannot be earlier than Start Date |

## Quick start (Docker)

```bash
docker compose up --build -d
```

Open [http://localhost:8080](http://localhost:8080).

The API is available at the same origin:

- `GET /projects`
- `GET /projects/:id`
- `POST /projects`
- `PUT /projects/:id`
- `DELETE /projects/:id`

Sample projects are seeded on first boot.

### Useful commands

```bash
# View logs
docker compose logs -f

# Rebuild after code changes
docker compose up --build -d

# Stop stack
docker compose down

# Reset database volume
docker compose down -v
```

## Local development (optional)

### Backend

```bash
cd backend
cp .env.example .env
composer install
php artisan key:generate
# Point DB_* to a local MySQL instance, then:
php artisan migrate --seed
php artisan serve --port=8000
```

### Frontend

```bash
cd frontend
npm install
npm run dev
```

Vite proxies `/projects` to `http://localhost:8000` during local development.

## API validation errors

Invalid payloads return `422` responses with field-level messages, for example:

```json
{
  "message": "Client Name is required.",
  "errors": {
    "client_name": ["Client Name is required."]
  }
}
```

## Docker images

Pinned stable images:

- `mysql:8.4.4`
- `nginx:1.27.4-alpine`
- `php:8.3-cli`
- `composer:2.8.8`
- `node:22.14.0-alpine`
