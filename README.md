# CodeIgniter-style Auth + Teachers (MERN workspace)

This project implements the requested task:
- Register/Login auth APIs with token authentication.
- Two related tables: `auth_user` and `teachers` (1:1 via `teachers.user_id`).
- Single POST API to insert into both tables inside one transaction.
- React frontend with separate views for auth, teachers list/create, and profile.

> Note: Due dependency-download restrictions in this environment, this backend is implemented in a **CodeIgniter-style structure** (`app/Controllers`, `app/Models`, etc.) and can be migrated into a full CodeIgniter 4 install directly.

## Project structure
- `backend/` PHP API
- `frontend/` React app
- `docker-compose.yml` MySQL service

## Quick start
1. Start DB
   ```bash
   docker compose up -d mysql
   ```
2. Backend
   ```bash
   cp backend/.env.example backend/.env
   mysql -h 127.0.0.1 -uroot -psecret auth_demo < backend/app/Database/Migrations/001_create_auth_tables.sql
   php -S localhost:8080 -t backend/public
   ```
3. Frontend
   ```bash
   cd frontend
   npm install
   npm run dev
   ```

## Publish/deploy options
### Backend (Render/Railway)
- Deploy as PHP web service, root directory `backend`, start command:
  `php -S 0.0.0.0:$PORT -t public`
- Set env vars from `.env.example`.

### Frontend (Vercel/Netlify)
- Root directory `frontend`
- Build command: `npm run build`
- Output directory: `dist`
- Set API URL in `src/App.jsx`.
