# NextGen Internship Progress and Assessment System (NGIPA)

<div align="center">

![Laravel](https://img.shields.io/badge/Laravel-12.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white)
![Vite](https://img.shields.io/badge/Vite-7.x-646CFF?style=for-the-badge&logo=vite&logoColor=white)
![TailwindCSS](https://img.shields.io/badge/Tailwind-3.x-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)
![SQLite](https://img.shields.io/badge/SQLite-3.x-003B57?style=for-the-badge&logo=sqlite&logoColor=white)
![Docker](https://img.shields.io/badge/Docker-Ready-2496ED?style=for-the-badge&logo=docker&logoColor=white)

**A comprehensive web-based platform for managing On-the-Job Training (OJT) programs, student internships, and institutional partnerships.**

[Features](#-features) • [Installation](#-installation) • [Docker Setup](#docker-setup) • [Usage](#-usage) • [Documentation](#-documentation)

</div>

---

## 📋 Table of Contents

- [About](#-about-the-system)
- [Features](#-features)
- [Technology Stack](#-technology-stack)
- [System Requirements](#-system-requirements)
- [Installation](#-installation)
  - [Local Development](#local-development-setup)
  - [Docker Setup](#docker-setup)
- [Configuration](#-configuration)
- [Usage](#-usage)
- [User Roles](#-user-roles)
- [Database](#-database)
- [Testing](#-testing)
- [Deployment](#-deployment)
- [Troubleshooting](#-troubleshooting)
- [Documentation](#-documentation)
- [Contributing](#-contributing)
- [License](#-license)

---

## 🎯 About the System

**NextGen Internship Progress and Assessment System (NGIPA)** is a modern, full-featured web application designed for academic institutions and corporate partners to streamline the entire OJT/internship lifecycle.

### What NGIPA Does:

- **Student Management** — Comprehensive student profiles, academic records, and OJT information
- **Attendance Tracking** — Daily Time Record (DTR) management with QR code scanning
- **Task Management** — Assign, track, and evaluate student tasks and deliverables
- **Performance Evaluation** — Multi-level evaluation system (Supervisor, Coordinator, HTE Admin)
- **Office Management** — Manage partner companies, offices, and supervisors
- **Role-Based Access Control** — Five distinct user roles with hierarchical permissions
- **Google OAuth Integration** — Secure authentication with Google sign-in
- **Real-time Notifications** — Keep all stakeholders informed
- **Analytics Dashboard** — Comprehensive insights and reporting
- **Document Management** — MOA (Memorandum of Agreement) and evaluation form handling

Built for educational institutions managing OJT programs, corporate training coordinators, and students completing their internships.

> 📖 See the full roles and permissions breakdown: [docs/roles-manuscript.md](docs/roles-manuscript.md)

---

## ✨ Features

### 🎓 For Students
- Personal dashboard with OJT progress tracking
- Submit daily time records (DTR)
- View and complete assigned tasks
- Access evaluation feedback
- Update profile and contact information
- Google sign-in support

### 👔 For Supervisors
- Monitor assigned students
- Approve/reject student DTR submissions
- Assign and track tasks
- Submit student evaluations
- View student performance analytics

### 🏢 For Coordinators
- Oversee all OJT students in their section
- Manage student placements
- Review supervisor evaluations
- Generate reports and analytics
- Manage offices and companies

### 🏛️ For HTE Admins (Higher Education Training)
- Manage coordinators and students
- Review all evaluations and assessments
- Access institution-wide analytics
- Manage MOA documents
- System-wide reporting

### 👑 For Super Admins
- Full system access and control
- User management across all roles
- System configuration
- Archive management
- Security and audit logs

> 📖 Evaluation form setup guide: [docs/evaluation/evaluation-form-setup.md](docs/evaluation/evaluation-form-setup.md)  
> 📖 QR/Web scanner integration: [docs/web-scanner-integration/requirements.md](docs/web-scanner-integration/requirements.md)  
> 📖 AI attendance analytics: [docs/ai-smart-attendance-analytics/requirements.md](docs/ai-smart-attendance-analytics/requirements.md)

---

## 🛠️ Technology Stack

### Backend
- **Framework:** Laravel 12.x
- **Language:** PHP 8.2+
- **Database:** SQLite (default) / PostgreSQL (optional)
- **Authentication:** Laravel Breeze + Socialite (Google OAuth)
- **Queue Management:** Database queue driver
- **Caching:** File-based cache

### Frontend
- **Build Tool:** Vite 7.x
- **CSS Framework:** TailwindCSS 3.x
- **JavaScript:** Alpine.js 3.x
- **HTTP Client:** Axios
- **UI Components:** Flowbite
- **Charts:** Chart.js 4.x

### DevOps
- **Containerization:** Docker + Docker Compose
- **Web Server:** Nginx (in Docker)
- **Process Manager:** Supervisor
- **Version Control:** Git

---

## 💻 System Requirements

### For Local Development

| Requirement | Version | Notes |
|------------|---------|-------|
| **PHP** | 8.2 or higher | With extensions: PDO, SQLite, pgsql, mbstring, xml, curl, zip |
| **Composer** | 2.x | PHP dependency manager |
| **Node.js** | 20.x or higher | JavaScript runtime |
| **NPM** | 10.x or higher | Node package manager |
| **Git** | Latest | Version control |
| **SQLite** | 3.x | Default database (built-in with PHP) |

### For Docker Setup

| Requirement | Version | Notes |
|------------|---------|-------|
| **Docker** | 20.x or higher | Container platform |
| **Docker Compose** | 2.x or higher | Multi-container orchestration |

> No additional database server needed — SQLite is embedded and works out of the box.

---

## 📦 Installation

### Local Development Setup

#### Step 1: Clone the Repository

```bash
git clone <repository-url>
cd nextgen
```

#### Step 2: Install PHP Dependencies

```bash
composer install
```

#### Step 3: Install Node.js Dependencies

```bash
npm install
```

#### Step 4: Environment Configuration

```bash
cp .env.example .env
```

The `.env.example` is pre-configured for SQLite. Key settings:

```env
APP_NAME="NextGen NGIPA"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=sqlite

SESSION_DRIVER=file
QUEUE_CONNECTION=database
CACHE_STORE=file
```

> 📖 Full environment reference: [.env.example](.env.example)

#### Step 5: Generate Application Key

```bash
php artisan key:generate
```

#### Step 6: Create Database and Run Migrations

```bash
# Create SQLite database file
touch database/database.sqlite

# Run all migrations
php artisan migrate
```

#### Step 7: Seed Database with Test Data

```bash
php artisan db:seed
```

This creates test users for all roles:

| Role | Email | Password |
|------|-------|----------|
| Super Admin | admin@gmail.com | admin_1010 |
| Coordinator | coordinator@gmail.com | coordinator_1010 |
| HTE Admin | hte@gmail.com | hte_1010 |
| Supervisor | supervisor@gmail.com | supervisor_1010 |
| OJT Student | student@gmail.com | student_1010 |

#### Step 8: Build Frontend Assets

For development (with hot reload):
```bash
npm run dev
```

For production (compiled):
```bash
npm run build
```

#### Step 9: Start Development Servers

Open **two terminals**:

```bash
# Terminal 1 — Laravel backend
php artisan serve

# Terminal 2 — Vite frontend
npm run dev
```

#### Step 10: Access the Application

| URL | Description |
|-----|-------------|
| http://localhost:5173 | Frontend (Vite dev server) |
| http://127.0.0.1:8000 | Backend (Laravel) |
| http://localhost:5173/login | Login page |

> 📖 Quick reference commands: [QUICKSTART.md](QUICKSTART.md)

---

### Docker Setup

NGIPA is **Docker-ready** and can be run in a single container with no external dependencies.

> 📖 Full Docker run guide: [docs/docker/docker-run.md](docs/docker/docker-run.md)

#### Step 1: Prerequisites

```bash
docker --version       # 20.x or higher
docker compose version # 2.x or higher
```

#### Step 2: Environment Configuration

```bash
cp .env.example .env
```

The default `.env.example` is already configured for SQLite and works inside Docker without any changes.

#### Step 3: Build and Start Containers

**Production:**
```bash
docker-compose up -d --build
```

**Development (with hot reload):**
```bash
docker-compose -f docker-compose.yml -f docker-compose.dev.yml up -d --build
```

This will automatically:
- Build the image with PHP 8.2-FPM, Nginx, Node.js 20
- Install all Composer and NPM dependencies
- Build frontend assets
- Start the application on port **8000**

#### Step 4: Run Migrations and Seed (First Time Only)

```bash
docker-compose exec app php artisan migrate --force
docker-compose exec app php artisan db:seed --force
```

#### Step 5: Access the Application

Open **http://localhost:8000** in your browser.

Login with any test account from [Step 7](#step-7-seed-database-with-test-data) above.

#### Docker Commands Reference

```bash
# Start containers (background)
docker-compose up -d

# Stop containers
docker-compose down

# View live logs
docker-compose logs -f

# Open a shell inside the container
docker-compose exec app bash

# Run any artisan command
docker-compose exec app php artisan <command>

# Rebuild after code changes
docker-compose up -d --build

# Remove containers and volumes (full reset)
docker-compose down -v
```

#### Docker Architecture

All services run in a **single optimized container**:

| Service | Role |
|---------|------|
| PHP 8.2-FPM | Application runtime |
| Nginx | Web server (port 80 → 8000) |
| Supervisor | Process manager |
| Node.js 20 | Frontend build tools |
| SQLite | Embedded database (no server needed) |

---

## ⚙️ Configuration

### Database

NGIPA uses **SQLite by default** — no database server installation required.

**SQLite (Default)**
```env
DB_CONNECTION=sqlite
```
Database file lives at `database/database.sqlite`.

**PostgreSQL (Optional — for production)**
```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=your_database_name
DB_USERNAME=your_username
DB_PASSWORD=your_password
DB_SSLMODE=prefer
```

> ⚠️ Note: The current system runs on SQLite. Supabase/PostgreSQL support exists but requires the remote database to be active and accessible. See [SUPABASE-DEBUG.md](SUPABASE-DEBUG.md) for troubleshooting.

### Google OAuth (Optional)

> 📖 Full setup guide: [docs/auth/google-auth-setup.md](docs/auth/google-auth-setup.md)

1. Go to [Google Cloud Console](https://console.cloud.google.com/)
2. Create OAuth 2.0 credentials
3. Add redirect URI: `http://localhost:8000/auth/google/callback`
4. Add to `.env`:

```env
GOOGLE_CLIENT_ID=your-client-id
GOOGLE_CLIENT_SECRET=your-client-secret
GOOGLE_REDIRECT_URI=http://localhost:8000/auth/google/callback
```

### Email / Notifications (Optional)

> 📖 Password reset setup: [docs/auth/reset-password-setup.md](docs/auth/reset-password-setup.md)

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-email@gmail.com
MAIL_FROM_NAME="NextGen NGIPA"
```

> Use [Gmail App Passwords](https://support.google.com/accounts/answer/185833), not your account password.

---

## 🚀 Usage

### Starting the Application

**Local:**
```bash
# Terminal 1
php artisan serve

# Terminal 2
npm run dev
```

**Docker:**
```bash
docker-compose up -d
```

### Common Artisan Commands

```bash
# Reset database and reseed
php artisan migrate:fresh --seed

# Clear all caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Run queue worker
php artisan queue:work

# Create storage symlink
php artisan storage:link
```

### Accessing the System

1. Open the app URL (see [Step 10](#step-10-access-the-application))
2. Click **Login**
3. Use a test account from [Step 7](#step-7-seed-database-with-test-data)
4. Explore the dashboard for your role

> 📖 Full quick-start reference: [QUICKSTART.md](QUICKSTART.md)

---

## 👥 User Roles

NGIPA uses a **hierarchical role-based access control** system with five roles.

| Role ID | Role | Description | Key Permissions |
|---------|------|-------------|-----------------|
| **1** | Super Admin | System administrator | Full access, user management, system config |
| **2** | Coordinator | Academic coordinator | Manage section students, assign supervisors |
| **3** | HTE Admin | Training administrator | Oversee coordinators, manage MOAs, reports |
| **4** | Supervisor | Company supervisor | Monitor students, approve DTR, assign tasks |
| **5** | OJT Student | Intern / trainee | Submit DTR, complete tasks, view evaluations |

### Hierarchy

```
Super Admin (1)
    └── HTE Admin (3)
            └── Coordinator (2)
                    └── Supervisor (4)
                            └── Student (5)
```

Each role can view and manage users below them in the hierarchy.

> 📖 Full roles and permissions manuscript: [docs/roles-manuscript.md](docs/roles-manuscript.md)

---

## 🗄️ Database

### Schema Overview

**Core Tables**
| Table | Description |
|-------|-------------|
| `users` | User accounts and authentication |
| `roles` | Role definitions and permissions |
| `personal_information` | Student personal details |
| `school_information` | Academic information |
| `ojt_infomation` | OJT placement and progress |

**Operational Tables**
| Table | Description |
|-------|-------------|
| `daily_time_records` | DTR / Attendance tracking |
| `tasks` | Task assignments and submissions |
| `offices` | Partner companies and offices |
| `notifications` | System notifications |

**Evaluation Tables**
| Table | Description |
|-------|-------------|
| `evaluation_forms` | Evaluation templates |
| `student_supervisor_evaluations` | Performance assessments |

**System Tables**
| Table | Description |
|-------|-------------|
| `cache` | Application cache |
| `jobs` | Queue jobs |
| `failed_jobs` | Failed queue jobs |
| `migrations` | Migration history |

### Useful Commands

```bash
# Export SQLite database
sqlite3 database/database.sqlite .dump > backup.sql

# Reset and reseed
php artisan migrate:fresh --seed
```

> 📖 Migration and data guides: [docs/deployment-migration/11-step2-data-migration-guide.md](docs/deployment-migration/11-step2-data-migration-guide.md)

---

## 🧪 Testing

```bash
# Run all tests
php artisan test

# Run a specific test file
php artisan test tests/Feature/AuthTest.php

# Run with code coverage
php artisan test --coverage

# PHP code style check (Laravel Pint)
./vendor/bin/pint
```

---

## 🌐 Deployment

### Deployment Checklist

- [ ] Set `APP_ENV=production`
- [ ] Set `APP_DEBUG=false`
- [ ] Generate a fresh `APP_KEY`
- [ ] Configure production database
- [ ] Set file permissions on `storage/` and `bootstrap/cache/`
- [ ] Run `npm run build`
- [ ] Run `php artisan optimize`
- [ ] Set up SSL certificate
- [ ] Configure email service
- [ ] Set up queue worker as a daemon

### Production Commands

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
npm run build
php artisan migrate --force
chmod -R 755 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

### Docker Production

```bash
docker-compose up -d --build
docker-compose logs -f
```

### Deployment Options

| Option | Description |
|--------|-------------|
| **Docker** | Recommended — use `docker-compose up -d` |
| **VPS** | Deploy with Apache or Nginx on Ubuntu/Debian |
| **Laravel Forge** | Managed server provisioning |
| **Shared Hosting** | cPanel with PHP 8.2+ |

> 📖 Full deployment guide: [docs/deployment-migration/14-step5-deployment-guide.md](docs/deployment-migration/14-step5-deployment-guide.md)  
> 📖 Deployment overview: [docs/deployment-migration/00-START_HERE.md](docs/deployment-migration/00-START_HERE.md)

---

## 🔧 Troubleshooting

### App Not Loading / Infinite Loading

1. Check servers are running:
   ```bash
   tasklist | grep -E "php|node"
   ```
2. Check logs:
   ```bash
   tail -f storage/logs/laravel.log
   ```
3. Clear cache:
   ```bash
   php artisan cache:clear && php artisan config:clear
   ```

### Database Not Found

```bash
touch database/database.sqlite
chmod 664 database/database.sqlite
php artisan migrate
```

### Permission Errors

```bash
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

### Port Already in Use

```bash
# Use a different port
php artisan serve --port=8001
```

### Docker Issues

```bash
# Full rebuild
docker-compose down -v
docker-compose up -d --build
```

### Common Error Messages

| Error | Fix |
|-------|-----|
| `No application encryption key` | Run `php artisan key:generate` |
| `Class PDO not found` | Enable `pdo_sqlite` in `php.ini` |
| `Storage link not found` | Run `php artisan storage:link` |
| `Port already in use` | Change port with `--port=8001` |

> 📖 Quick reference: [QUICKSTART.md](QUICKSTART.md)  
> 📖 Database / PostgreSQL debugging: [SUPABASE-DEBUG.md](SUPABASE-DEBUG.md)

---

## 📚 Documentation

All documentation is inside the [`docs/`](docs/) directory.

### Authentication
| File | Description |
|------|-------------|
| [docs/auth/google-auth-setup.md](docs/auth/google-auth-setup.md) | Google OAuth configuration |
| [docs/auth/reset-password-setup.md](docs/auth/reset-password-setup.md) | Password reset setup |

### Deployment & Migration
| File | Description |
|------|-------------|
| [docs/deployment-migration/00-START_HERE.md](docs/deployment-migration/00-START_HERE.md) | Where to start |
| [docs/deployment-migration/01-README.md](docs/deployment-migration/01-README.md) | Deployment overview |
| [docs/deployment-migration/02-FOLDER_STRUCTURE.md](docs/deployment-migration/02-FOLDER_STRUCTURE.md) | Project folder structure |
| [docs/deployment-migration/03-INDEX.md](docs/deployment-migration/03-INDEX.md) | Documentation index |
| [docs/deployment-migration/10-step1-supabase-setup-guide.md](docs/deployment-migration/10-step1-supabase-setup-guide.md) | Supabase setup (optional) |
| [docs/deployment-migration/11-step2-data-migration-guide.md](docs/deployment-migration/11-step2-data-migration-guide.md) | Data migration |
| [docs/deployment-migration/12-step3-role-based-access-guide.md](docs/deployment-migration/12-step3-role-based-access-guide.md) | Role-based access setup |
| [docs/deployment-migration/13-step4-scanner-implementation-guide.md](docs/deployment-migration/13-step4-scanner-implementation-guide.md) | Scanner implementation |
| [docs/deployment-migration/14-step5-deployment-guide.md](docs/deployment-migration/14-step5-deployment-guide.md) | Full deployment guide |
| [docs/deployment-migration/50-SETUP_INSTRUCTIONS.md](docs/deployment-migration/50-SETUP_INSTRUCTIONS.md) | Setup instructions |
| [docs/deployment-migration/52-COMPLETE_MIGRATION_README.md](docs/deployment-migration/52-COMPLETE_MIGRATION_README.md) | Complete migration notes |

### Docker
| File | Description |
|------|-------------|
| [docs/docker/docker-run.md](docs/docker/docker-run.md) | Docker run instructions |

### Features
| File | Description |
|------|-------------|
| [docs/roles-manuscript.md](docs/roles-manuscript.md) | Full roles and permissions |
| [docs/evaluation/evaluation-form-setup.md](docs/evaluation/evaluation-form-setup.md) | Evaluation form setup |
| [docs/search/quick-search.md](docs/search/quick-search.md) | Quick search feature |
| [docs/forecasting/forecasting.md](docs/forecasting/forecasting.md) | Forecasting feature |
| [docs/ai-smart-attendance-analytics/requirements.md](docs/ai-smart-attendance-analytics/requirements.md) | AI attendance analytics requirements |
| [docs/ai-smart-attendance-analytics/design.md](docs/ai-smart-attendance-analytics/design.md) | AI attendance analytics design |
| [docs/web-scanner-integration/requirements.md](docs/web-scanner-integration/requirements.md) | Web scanner requirements |
| [docs/web-scanner-integration/design.md](docs/web-scanner-integration/design.md) | Web scanner design |
| [docs/web-scanner-integration/tasks.md](docs/web-scanner-integration/tasks.md) | Web scanner tasks |

### Verification & Quality
| File | Description |
|------|-------------|
| [docs/deployment-migration/verification/README.md](docs/deployment-migration/verification/README.md) | Verification overview |
| [docs/deployment-migration/verification/foreign-keys-guide.md](docs/deployment-migration/verification/foreign-keys-guide.md) | Foreign key verification |
| [docs/deployment-migration/40-VERIFICATION_COMPLETE.md](docs/deployment-migration/40-VERIFICATION_COMPLETE.md) | Verification results |

### Project Files
| File | Description |
|------|-------------|
| [QUICKSTART.md](QUICKSTART.md) | Quick reference for running the app |
| [SUPABASE-DEBUG.md](SUPABASE-DEBUG.md) | PostgreSQL / Supabase troubleshooting |
| [README-CURRENT-STATUS.md](README-CURRENT-STATUS.md) | Current system status |
| [scripts/README.md](scripts/README.md) | Utility scripts reference |
| [.env.example](.env.example) | Environment configuration template |

---

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch: `git checkout -b feature/your-feature`
3. Commit your changes: `git commit -m 'Add some feature'`
4. Push the branch: `git push origin feature/your-feature`
5. Open a Pull Request

### Guidelines
- Follow PSR-12 coding standards for PHP
- Use Laravel conventions and best practices
- Write meaningful commit messages
- Add tests for new features
- Run `./vendor/bin/pint` before committing to fix code style

---

## 📝 License

This project is licensed under the **MIT License**.

---

## 🙏 Acknowledgments

Built with:
- [Laravel](https://laravel.com/) — The PHP framework for web artisans
- [TailwindCSS](https://tailwindcss.com/) — Utility-first CSS framework
- [Alpine.js](https://alpinejs.dev/) — Lightweight JavaScript framework
- [Vite](https://vitejs.dev/) — Next generation frontend tooling
- [Chart.js](https://www.chartjs.org/) — JavaScript charting library
- [Flowbite](https://flowbite.com/) — Tailwind CSS component library

---

## 📊 Project Status

| Item | Status |
|------|--------|
| Version | 1.0.0 |
| Development | ✅ Active |
| Database | SQLite (default) |
| Docker | ✅ Ready |
| PostgreSQL | ⚠️ Optional (see [SUPABASE-DEBUG.md](SUPABASE-DEBUG.md)) |

---

<div align="center">

**NextGen Internship Progress and Assessment System (NGIPA)**

Built for the future of internship management

[Report Bug](../../issues) · [Request Feature](../../issues) · [View Docs](./docs)

</div>
