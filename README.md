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

## Assumptions

These decisions were made where the requirements left room for interpretation:

- **Single-user / no auth by default.** Authentication was listed as optional, so the API and UI are open. Suitable for a local demo or trusted internal network.
- **Description and dates are optional.** Only Client Name, Project Name, Status, and Priority are required. Start Date and Due Date may be empty; when both are present, Due Date cannot be earlier than Start Date.
- **Status and Priority are fixed enums.** Values match the brief exactly (`Planning`, `In Progress`, `On Hold`, `Completed` and `Low`, `Medium`, `High`) and are enforced on both API and UI.
- **API is served without an `/api` prefix.** Routes are exposed as `/projects` as specified, behind the same Nginx origin as the Vue app.
- **JSON field names use snake_case.** Matches Laravel conventions (`client_name`, `project_name`, `start_date`, `due_date`).
- **Update uses full PUT payloads.** The edit form always sends the complete project resource rather than a partial PATCH.
- **Bonus filters are included.** Search, status/priority filtering, and sorting are implemented on the list endpoint and UI even though they were optional.
- **Demo data is seeded once.** Sample projects load on first boot when the `projects` table is empty; reseeding is skipped if data already exists.
- **Docker is the primary run path.** The stack is intended to be started with Compose; local PHP/Node instructions are secondary for development.
- **Stable, pinned images.** Service images are pinned to known stable tags (MySQL 8.4, Nginx 1.27, PHP 8.3, Node 22) rather than `latest`.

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
