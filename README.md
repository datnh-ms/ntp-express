# NTP Express

Project is split into two independent sides:

- `backend`: Laravel API
- `frontend`: Vue 3 + Vite client

## Requirements

- PHP 8.3+
- Composer
- Node.js + npm
- Docker Desktop, or a local MySQL server

## Database

The included Docker Compose file starts MySQL on host port `3307`.

```bash
docker compose up -d mysql
```

Laravel is already configured with:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3307
DB_DATABASE=ntp_express
DB_USERNAME=ntp_user
DB_PASSWORD=ntp_password
```

## Backend

```bash
cd backend
php artisan migrate
php artisan serve --port=8001
```

Backend URL: `http://localhost:8001`

Status endpoint: `http://localhost:8001/api/status`

## Frontend

```bash
cd frontend
npm install
npm run dev
```

Frontend URL: `http://localhost:5173`
