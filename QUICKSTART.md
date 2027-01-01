# NextGen Project - Quick Start Guide

## ✅ FIXED: Database Connection Issue

### Problem
The application was stuck on loading because Laravel couldn't connect to the Supabase PostgreSQL database (timeout after 60 seconds).

### Solution
Temporarily switched to SQLite for local development. The app is now running successfully.

## 🚀 Server Status

### Backend (Laravel)
- **URL**: http://127.0.0.1:8000
- **Status**: ✅ Running (PID: 2354)
- **Database**: SQLite (local)

### Frontend (Vite + React)
- **URL**: http://localhost:5174
- **Status**: ✅ Running (PID: 2381)
- **Note**: Running on port 5174 (not 5173)

## 🔑 Test Users (Seeded)

You can login with these accounts:

| Role | Email | Password |
|------|-------|----------|
| Super Admin | admin@gmail.com | admin_1010 |
| Coordinator | coordinator@gmail.com | coordinator_1010 |
| HTE Admin | hte@gmail.com | hte_1010 |
| Supervisor | supervisor@gmail.com | supervisor_1010 |
| OJT Student | student@gmail.com | student_1010 |

## 📝 Commands

### Start Servers
```bash
# Backend
php artisan serve --host=127.0.0.1 --port=8000

# Frontend (in a new terminal)
npm run dev
```

### Stop Servers
```bash
# Kill all PHP and Node processes
taskkill //F //IM php.exe
taskkill //F //IM node.exe
```

### Database Commands
```bash
# Run migrations
php artisan migrate

# Seed database
php artisan db:seed

# Refresh database (WARNING: deletes all data)
php artisan migrate:fresh --seed
```

## 🔧 Troubleshooting Supabase Connection

If you want to reconnect to Supabase later:

1. Check your Supabase dashboard:
   - Is the database active/paused?
   - Are the connection details correct?
   - Is your IP address allowed?

2. Test connection manually:
   ```bash
   php artisan tinker --execute="DB::connection()->getPdo();"
   ```

3. Edit `.env` and uncomment the PostgreSQL settings:
   ```env
   DB_CONNECTION=pgsql
   DB_HOST=aws-1-ap-south-1.pooler.supabase.com
   DB_PORT=5432
   DB_DATABASE=postgres
   DB_USERNAME=postgres.pwwbocrcjkhlqzkxytks
   DB_PASSWORD="Parminder#1010"
   DB_SSLMODE=require
   ```

4. Comment out the SQLite settings and restart the server.

## 📂 Important Files

- `.env` - Environment configuration
- `database/database.sqlite` - Local SQLite database
- `logs/laravel.log` - Backend logs
- `logs/vite.log` - Frontend logs

## 🌐 Access Your Application

Open your browser and go to:
**http://localhost:5174**

The UI should now load properly!
