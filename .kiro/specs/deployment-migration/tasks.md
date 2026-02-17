# Implementation Plan: OJT Attendance System Migration

This implementation plan breaks down the migration into discrete, manageable tasks. Each task builds incrementally on previous work, ensuring a smooth transition from local Python-based scanning to web-based cloud deployment.

## Task List

- [x] 1. Set up PostgreSQL database on Supabase





  - Create Supabase account and project 
  - Configure database connection settings
  - Document connection credentials securely
  - _Requirements: 1.1, 1.2, 6.3_

- [ ] 2. Migrate database schema from MySQL to PostgreSQL
  - [ ] 2.1 Update Laravel database configuration for PostgreSQL
    - Modify `.env` file with Supabase connection details
    - Change `DB_CONNECTION` from `mysql` to `pgsql`
    - Install/verify `pdo_pgsql` PHP extension
    - _Requirements: 7.1, 7.2, 7.3_

  - [ ] 2.2 Review and update Laravel migrations for PostgreSQL compatibility
    - Check for MySQL-specific syntax in migration files
    - Update data types (e.g., `DATETIME` → `TIMESTAMP`)
    - Ensure auto-increment uses `SERIAL` type
    - _Requirements: 6.2, 6.6_

  - [ ] 2.3 Run migrations on PostgreSQL database
    - Execute `php artisan migrate:fresh` on Supabase database
    - Verify all tables are created correctly
    - Check indexes and foreign key constraints
    - _Requirements: 6.4, 6.6_

  - [ ] 2.4 Export data from MySQL and import to PostgreSQL
    - Export existing data from MySQL using mysqldump or Laravel seeders
    - Convert data format if necessary
    - Import data into PostgreSQL via Supabase dashboard or psql
    - Verify data integrity and relationships
    - _Requirements: 6.1, 6.4_

- [ ] 3. Implement role-based access control middleware
  - [ ] 3.1 Create role checking middleware
    - Create `CheckRole` middleware class
    - Implement role validation logic
    - Register middleware in `app/Http/Kernel.php`
    - _Requirements: 5.1, 8.2_

  - [ ] 3.2 Update user model and database with role and office assignment
    - Add `role` and `assigned_office` columns to users table if not present
    - Update User model with fillable fields
    - Create migration for role and office fields
    - _Requirements: 5.2, 6.7_

  - [ ] 3.3 Seed database with test users for each role
    - Create seeder for supervisor, coordinator, host_establishment, and super_admin users
    - Assign offices to supervisors
    - Run seeder to populate test data
    - _Requirements: 5.2, 6.7_

- [ ] 4. Create scanner controller and routes
  - [ ] 4.1 Create ScannerController with basic structure
    - Generate controller: `php artisan make:controller ScannerController`
    - Implement `index()` method to display scanner page
    - Implement `getCurrentSession()` helper method for AM/PM detection
    - _Requirements: 3.1, 4.3_

  - [ ] 4.2 Implement student validation endpoint
    - Create `validateStudent()` method in ScannerController
    - Query database for student profile by student_id
    - Validate office assignment against logged-in user
    - Return JSON response with student data and attendance
    - _Requirements: 4.1, 4.2, 5.3_

  - [ ] 4.3 Implement time-in recording endpoint
    - Create `recordTimeIn()` method in ScannerController
    - Validate student and session
    - Create or update daily_time_records with appropriate session time
    - Log attendance event with user who recorded it
    - Return success/error JSON response
    - _Requirements: 4.4, 5.5_

  - [ ] 4.4 Implement time-out recording endpoint
    - Create `recordTimeOut()` method in ScannerController
    - Verify time-in exists for current session
    - Update daily_time_records with time-out
    - Log attendance event
    - Return success/error JSON response
    - _Requirements: 4.5, 5.5_

  - [ ] 4.5 Define scanner routes with role-based middleware
    - Add routes in `routes/web.php` for scanner pages
    - Apply `auth` and `role:supervisor,super_admin` middleware
    - Define routes for validate, time-in, and time-out endpoints
    - _Requirements: 3.1, 3.2, 5.1_

- [ ] 5. Build scanner page frontend (Blade view)
  - [ ] 5.1 Create scanner blade template with layout
    - Create `resources/views/scanner/index.blade.php`
    - Extend main layout
    - Add header with office name and session indicator
    - Include CSRF token meta tag
    - _Requirements: 3.3, 3.4_

  - [ ] 5.2 Add camera video stream container
    - Create div for QR code reader with id `qr-reader`
    - Add start/stop camera buttons
    - Style video container for responsive display
    - _Requirements: 2.2, 10.1_

  - [ ] 5.3 Create student information display section
    - Add fields for student name, ID, course, year level, assigned office
    - Create attendance display for AM and PM sessions
    - Add time-in and time-out buttons (initially disabled)
    - Add status message area for feedback
    - _Requirements: 3.4, 3.5, 3.6_

  - [ ] 5.4 Style scanner page for responsive design
    - Add CSS for mobile, tablet, and desktop layouts
    - Ensure camera view is properly sized on all devices
    - Make buttons and text readable on small screens
    - _Requirements: 10.1, 10.5_

- [ ] 6. Implement JavaScript QR code scanning functionality
  - [ ] 6.1 Include html5-qrcode library
    - Add html5-qrcode via CDN or npm
    - Include script in scanner blade template
    - Initialize Html5Qrcode instance
    - _Requirements: 2.1, 2.2_

  - [ ] 6.2 Implement camera start/stop functions
    - Create `startScanner()` function to initialize camera
    - Create `stopScanner()` function to release camera
    - Handle camera permission requests
    - Display error messages if camera access denied
    - _Requirements: 2.2, 10.3_

  - [ ] 6.3 Implement QR code detection and student validation
    - Create `onScanSuccess()` callback function
    - Extract student ID from QR code data
    - Send AJAX POST request to `/scanner/validate` endpoint
    - Handle response and display student information
    - _Requirements: 2.3, 3.4_

  - [ ] 6.4 Implement time-in and time-out button handlers
    - Create `recordTimeIn()` function with AJAX call
    - Create `recordTimeOut()` function with AJAX call
    - Update UI after successful recording
    - Display success/error messages
    - _Requirements: 3.5, 3.6_

  - [ ] 6.5 Add error handling and user feedback
    - Handle network errors gracefully
    - Display validation errors from server
    - Show loading states during AJAX requests
    - Implement debouncing to prevent duplicate scans
    - _Requirements: 3.6, 10.3_

- [ ] 7. Implement security measures
  - [ ] 7.1 Add CSRF protection to all AJAX requests
    - Include CSRF token in AJAX request headers
    - Verify Laravel CSRF middleware is active
    - _Requirements: 8.3_

  - [ ] 7.2 Implement session timeout
    - Configure session lifetime in `config/session.php`
    - Add automatic logout after inactivity
    - _Requirements: 8.5_

  - [ ] 7.3 Add audit logging for attendance records
    - Update daily_time_records to include `recorded_by` field
    - Log user ID when recording attendance
    - Create audit log table for tracking all scanner actions
    - _Requirements: 5.5, 8.4_

- [ ] 8. Configure Laravel for production deployment
  - [ ] 8.1 Update environment configuration for production
    - Set `APP_ENV=production` in `.env`
    - Set `APP_DEBUG=false`
    - Generate new `APP_KEY` for production
    - Configure timezone to `Asia/Manila`
    - _Requirements: 9.1, 9.2_

  - [ ] 8.2 Optimize Laravel for production
    - Run `php artisan config:cache`
    - Run `php artisan route:cache`
    - Run `php artisan view:cache`
    - Run `composer install --optimize-autoloader --no-dev`
    - _Requirements: 9.2_

  - [ ] 8.3 Configure HTTPS and security headers
    - Force HTTPS in production environment
    - Set secure cookie flags
    - Add security headers (CSP, X-Frame-Options, etc.)
    - _Requirements: 9.3_

  - [ ] 8.4 Create health check endpoint
    - Create route `/health` for monitoring
    - Check database connectivity
    - Return JSON with system status
    - _Requirements: 9.5_

- [ ] 9. Deploy to free hosting platform
  - [ ] 9.1 Select and set up free hosting account
    - Research and compare InfinityFree, 000webhost, Awardspace
    - Create account on selected platform
    - Set up domain/subdomain
    - _Requirements: 1.1, 1.2_

  - [ ] 9.2 Upload Laravel application files
    - Upload all Laravel files via FTP or file manager
    - Ensure `public` folder is set as web root
    - Set correct file permissions (755 for storage and bootstrap/cache)
    - _Requirements: 9.4_

  - [ ] 9.3 Configure production environment file
    - Create `.env` file on hosting server
    - Add Supabase database credentials
    - Configure all production settings
    - _Requirements: 9.1, 9.4_

  - [ ] 9.4 Test deployed application
    - Verify homepage loads correctly
    - Test user login functionality
    - Test database connectivity
    - Check health endpoint
    - _Requirements: 9.5, 11.1_

- [ ] 10. Test scanner functionality on deployed site
  - [ ] 10.1 Test role-based access control
    - Login as supervisor and verify scanner access
    - Login as coordinator and verify scanner is blocked
    - Login as student and verify scanner is blocked
    - Login as super_admin and verify full access
    - _Requirements: 5.1, 11.3_

  - [ ] 10.2 Test QR code scanning on different devices
    - Test on desktop browser (Chrome, Firefox, Edge)
    - Test on mobile phone (Android and iOS if available)
    - Test on tablet
    - Verify camera access works on all devices
    - _Requirements: 2.5, 10.2, 11.2_

  - [ ] 10.3 Test attendance recording workflow
    - Scan valid student QR code
    - Verify student information displays correctly
    - Record AM time-in and verify database entry
    - Record AM time-out and verify database entry
    - Repeat for PM session
    - _Requirements: 4.4, 4.5, 11.2_

  - [ ] 10.4 Test office validation
    - Scan student assigned to different office
    - Verify error message displays
    - Verify attendance is not recorded
    - Test super_admin can scan any office
    - _Requirements: 4.2, 5.3, 11.4_

  - [ ] 10.5 Test edge cases and error handling
    - Scan invalid QR code
    - Scan outside working hours
    - Test duplicate time-in attempts
    - Test time-out without time-in
    - Test network error handling
    - _Requirements: 11.4_

- [ ] 11. Create deployment documentation
  - [ ] 11.1 Document database migration process
    - Write step-by-step guide for MySQL to PostgreSQL migration
    - Include SQL conversion notes
    - Document Supabase setup process
    - _Requirements: 9.4_

  - [ ] 11.2 Document deployment process
    - Write guide for deploying to free hosting
    - Include troubleshooting common issues
    - Document environment configuration
    - _Requirements: 9.4_

  - [ ] 11.3 Create user guide for scanner
    - Write instructions for supervisors on using scanner
    - Include screenshots of scanner interface
    - Document common error messages and solutions
    - _Requirements: 11.5_

  - [ ] 11.4 Prepare final defense documentation
    - Document architecture decisions and justifications
    - Create presentation slides explaining the migration
    - Prepare demo script for showing scanner functionality
    - Document security measures implemented
    - _Requirements: 11.5_

- [ ] 12. Additional enhancements
  - [ ] 12.1 Add manual student ID entry option
    - Create text input field for manual entry
    - Validate and process like QR scan
    - _Requirements: 10.4_

  - [ ] 12.2 Add attendance history view
    - Create page to view past attendance records
    - Add filtering by date range and student
    - _Requirements: N/A_

  - [ ] 12.3 Add export functionality for attendance reports
    - Create export to CSV/Excel feature
    - Allow filtering before export
    - _Requirements: N/A_

## Implementation Notes

### Prerequisites
- PHP 8.x with pdo_pgsql extension
- Composer installed
- Node.js and npm (for asset compilation)
- Git for version control
- Access to Supabase account
- Access to free hosting platform

### Development Environment Setup
1. Clone repository
2. Run `composer install`
3. Run `npm install`
4. Copy `.env.example` to `.env`
5. Configure database connection
6. Run `php artisan key:generate`
7. Run `php artisan migrate`

### Testing Approach
- Test each feature locally before deploying
- Use browser developer tools for debugging JavaScript
- Check Laravel logs for server-side errors
- Test on multiple browsers and devices
- Perform user acceptance testing with actual supervisors

### Deployment Checklist
- [ ] Database migrated to PostgreSQL
- [ ] All environment variables configured
- [ ] Application optimized for production
- [ ] HTTPS enabled
- [ ] File permissions set correctly
- [ ] Scanner tested on production
- [ ] Role-based access verified
- [ ] Documentation completed

## Success Criteria

The migration is complete when:
1. Laravel application is deployed on free hosting platform
2. PostgreSQL database is hosted on Supabase
3. Web-based scanner works on desktop and mobile browsers
4. Only supervisors and super admins can access scanner
5. Attendance recording works for AM and PM sessions
6. Office validation prevents wrong-office scanning
7. All security measures are implemented
8. Documentation is complete for final defense

## Timeline Estimate

- Database Migration: 2-3 days
- Role-Based Access: 1-2 days
- Scanner Backend: 2-3 days
- Scanner Frontend: 3-4 days
- Security & Optimization: 1-2 days
- Deployment: 1-2 days
- Testing: 2-3 days
- Documentation: 2-3 days

**Total Estimated Time: 14-22 days**

## Support Resources

- Laravel Documentation: https://laravel.com/docs
- PostgreSQL Documentation: https://www.postgresql.org/docs/
- Supabase Documentation: https://supabase.com/docs
- html5-qrcode Library: https://github.com/mebjas/html5-qrcode
- InfinityFree Support: https://forum.infinityfree.net/
