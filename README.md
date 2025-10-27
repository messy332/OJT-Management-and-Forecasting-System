# NGIPA - OJT Management System

A comprehensive On-the-Job Training (OJT) management system built with Laravel 11, designed to track student attendance, manage OJT information, and generate reports for educational institutions.

## Features

- **Student Management**: Personal information, school details, and OJT assignments
- **Attendance Tracking**: Time-in/time-out logging with office assignments
- **Report Generation**: Comprehensive attendance and student progress reports
- **Multi-Office Support**: Configurable office assignments for OJT placements
- **Role-based Access**: Admin and student user roles with appropriate permissions

## Requirements

- PHP 8.2 or higher
- Composer
- MySQL 5.7 or higher
- Node.js & NPM (for frontend assets)
- XAMPP or similar local development environment

## Installation & Setup

### 1. Clone the Repository
```bash
git clone <repository-url>
cd ngipa
```

### 2. Install Dependencies
```bash
# Install PHP dependencies
composer install

# Install Node.js dependencies
npm install
```

### 3. Environment Configuration
```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 4. Database Configuration
Edit your `.env` file with your database credentials:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nextgen
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Database Setup
```bash
# Create database tables
php artisan migrate

# Seed the database with sample data
php artisan db:seed --class=RolesTableSeeder
php artisan db:seed --class=AdminUserSeeder
php artisan db:seed --class=StudentsDataSeeder
```

### 6. Build Frontend Assets
```bash
# Development build
npm run dev

# Production build
npm run build
```

### 7. Start Development Server
```bash
php artisan serve
```

The application will be available at `http://localhost:8000`

## Database Structure

### Core Tables
- **personal_information**: Student personal details and credentials
- **school_information**: Academic information and enrollment details
- **ojt_infomation**: OJT assignments, supervisors, and requirements
- **attendance**: Daily time tracking and office assignments

### Key Relationships
- Personal Information → School Information (1:1)
- School Information → OJT Information (1:1)
- OJT Information → Attendance (1:many)

## Development Processes

### Adding New Migrations
```bash
# Create a new migration
php artisan make:migration create_table_name

# Run migrations
php artisan migrate

# Rollback migrations (if needed)
php artisan migrate:rollback
```

### Database Seeding
The system includes comprehensive seeders for development and testing:

```bash
# Seed all tables
php artisan db:seed

# Seed specific seeder
php artisan db:seed --class=StudentsDataSeeder
```

### Adding New OJT Offices
1. **Option 1**: Edit the seeder directly
   ```php
   // In database/seeders/StudentsDataSeeder.php
   $assignedOffice = [
       'HR Office',
       'MIS Office', 
       'Finance Office',
       'Your New Office' // Add here
   ];
   ```

2. **Option 2**: Use configuration file
   ```php
   // In config/offices.php
   return [
       'available_offices' => [
           'HR Office',
           'MIS Office',
           'Finance Office',
           'Your New Office'
       ]
   ];
   ```

### Time Format Configuration
The system displays time in 12-hour format with seconds (e.g., "09:30:00 AM"). This is configured in the Blade templates using Carbon:

```php
{{ $attendance->time_in ? \Carbon\Carbon::parse($attendance->time_in)->format('h:i:s A') : '—' }}
```

## User Roles & Access

### Admin Users
- Full system access
- Student management
- Report generation
- Attendance oversight

### Student Users
- Personal profile management
- Attendance logging
- View own reports

## Reports & Analytics

### Available Reports
1. **Attendance Reports** (`/admin/attendance/print`)
   - Daily attendance summaries
   - Office-wise attendance tracking
   - Hours calculation and validation

2. **Student Reports** (`/admin/attendance/print/{perId}`)
   - Individual student progress
   - OJT hours tracking
   - Performance analytics

3. **Overview Reports** (`/reports/overview`)
   - System-wide statistics
   - Attendance trends
   - Office utilization

## API Endpoints

### Authentication
- `POST /login` - User authentication
- `POST /logout` - User logout

### Student Management
- `GET /students` - List all students
- `POST /students` - Create new student
- `GET /students/{id}` - View student details

### Attendance
- `POST /attendance` - Log attendance
- `GET /attendance/today` - Today's attendance
- `GET /attendance/student/{id}` - Student attendance history

## Testing

```bash
# Run all tests
php artisan test

# Run specific test suite
php artisan test --testsuite=Feature

# Run with coverage
php artisan test --coverage
```

## Troubleshooting

### Common Issues

1. **Migration Errors**
   ```bash
   # Clear cache and retry
   php artisan config:clear
   php artisan cache:clear
   php artisan migrate:fresh --seed
   ```

2. **Seeder Dependency Issues**
   - Ensure all required tables exist before seeding
   - Check foreign key constraints
   - Verify data relationships

3. **Time Format Issues**
   - Ensure Carbon is properly imported in Blade templates
   - Check database column types (TIME vs DATETIME)
   - Validate time input formats

## Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/new-feature`)
3. Commit your changes (`git commit -am 'Add new feature'`)
4. Push to the branch (`git push origin feature/new-feature`)
5. Create a Pull Request

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Support

For support and questions, please contact the development team or create an issue in the repository.
