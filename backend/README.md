# Backend (CodeIgniter-style PHP API)

## Setup
1. Copy `.env.example` to `.env` and adjust DB values.
2. Run SQL in `app/Database/Migrations/001_create_auth_tables.sql`.
3. Start server:
   ```bash
   php -S localhost:8080 -t public
   ```

## APIs
- `POST /api/register`
- `POST /api/login`
- `POST /api/teachers` (Bearer token)
- `GET /api/teachers` (Bearer token)
- `GET /api/profile` (Bearer token)
