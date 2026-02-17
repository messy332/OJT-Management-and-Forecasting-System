# Requirements Document

## Introduction

This document outlines the requirements for migrating an OJT Attendance System from a local development environment to a free cloud hosting platform. The system currently consists of a Laravel web application with Python-based QR code scanner desktop applications that connect to a MySQL database. The migration aims to separate concerns, enabling the Laravel application to be deployed on free hosting while maintaining QR scanner functionality through alternative approaches.

## Glossary

- **Laravel_Application**: The PHP-based web application built with Laravel framework that manages student information, attendance records, and administrative functions
- **QR_Scanner_App**: Python desktop application using OpenCV and Tkinter that scans QR codes and records attendance in the database (legacy system to be replaced)
- **MySQL_Database**: The relational database storing student information, OJT assignments, and daily time records
- **Free_Hosting_Platform**: A zero-cost web hosting service that supports PHP and MySQL (e.g., InfinityFree, 000webhost, Awardspace)
- **Web_Scanner**: Browser-based QR code scanning functionality using JavaScript libraries (html5-qrcode or jsQR) that replaces the Python desktop application
- **Scanner_Page**: A dedicated Laravel blade view that provides the QR scanning interface for office staff
- **Office_Staff**: Users with roles of Supervisor or Super_Admin who are authorized to scan student QR codes at their assigned office locations
- **Role_Based_Access**: Laravel authorization system that restricts features based on user roles
- **Database_System**: The relational database management system used to store application data - PostgreSQL is recommended for free hosting compatibility
- **Supabase**: A free cloud platform that provides hosted PostgreSQL databases with a management dashboard and API access
- **Database_Migration**: The process of converting the existing MySQL database schema and data to PostgreSQL format

## Requirements

### Requirement 1: Platform Compatibility Assessment

**User Story:** As a system administrator, I want to identify suitable free hosting platforms and PostgreSQL database hosting for the Laravel application, so that I can deploy the system without incurring costs.

#### Acceptance Criteria

1. THE System_Administrator SHALL identify at least three free hosting platforms that support PHP 8.x and can connect to external PostgreSQL databases
2. THE System_Administrator SHALL set up a free PostgreSQL database on Supabase or equivalent platform with sufficient storage for the application
3. WHEN evaluating hosting platforms, THE System_Administrator SHALL verify support for Laravel framework requirements including Composer and required PHP extensions including pdo_pgsql
4. THE System_Administrator SHALL document limitations of each free hosting platform including storage limits, bandwidth restrictions, and database connection limits
5. THE System_Administrator SHALL verify that the selected platform supports HTTPS connections for secure data transmission

### Requirement 2: Web-Based QR Scanner Implementation

**User Story:** As a developer, I want to convert the Python QR scanner to a web-based JavaScript solution, so that the system can function entirely within the browser without Python dependencies.

#### Acceptance Criteria

1. THE Development_Team SHALL implement QR code scanning using the html5-qrcode JavaScript library or equivalent browser-based solution
2. THE Web_Scanner SHALL access the device camera through the browser's MediaDevices API with user permission
3. THE Web_Scanner SHALL decode QR codes in real-time and extract student ID information
4. THE Web_Scanner SHALL maintain the same functionality as the current Python implementation including office validation, session management, and attendance recording
5. THE Web_Scanner SHALL work on modern browsers including Chrome, Firefox, Edge, and Safari on both desktop and mobile devices

### Requirement 3: Scanner Page and User Interface

**User Story:** As an office staff member, I want to access a dedicated scanner page in the Laravel application, so that I can easily scan QR codes and record attendance.

#### Acceptance Criteria

1. THE Laravel_Application SHALL provide a scanner page route accessible only to users with roles of Supervisor or Super_Admin
2. WHEN a user with Student, Coordinator, or Host_Establishment role attempts to access the scanner page, THE Laravel_Application SHALL deny access and redirect to an unauthorized page
3. THE Scanner_Page SHALL display the office name associated with the logged-in Supervisor and current session (AM/PM) prominently
4. WHEN a QR code is successfully scanned, THE Scanner_Page SHALL display student information including name, course, and assigned office
5. THE Scanner_Page SHALL show today's attendance status for the scanned student including AM and PM time-in and time-out records
6. THE Scanner_Page SHALL provide clear visual feedback for successful scans, errors, and validation failures

### Requirement 4: Attendance Recording Logic

**User Story:** As the scanner page, I want to validate and record attendance through Laravel controllers, so that attendance data is accurately stored in the database.

#### Acceptance Criteria

1. WHEN a QR code is scanned, THE Laravel_Application SHALL validate that the student exists in the database
2. THE Laravel_Application SHALL verify that the student is assigned to the office where scanning is occurring
3. THE Laravel_Application SHALL determine the current session (AM or PM) based on the Philippine timezone
4. WHEN recording time-in, THE Laravel_Application SHALL create or update the daily_time_records entry with the appropriate session time
5. WHEN recording time-out, THE Laravel_Application SHALL verify that a corresponding time-in exists before recording the time-out

### Requirement 5: Role-Based Access and Office Assignment

**User Story:** As a system administrator, I want to ensure that only authorized staff can access the scanner and that they can only scan for their assigned office, so that attendance records are properly controlled.

#### Acceptance Criteria

1. THE Laravel_Application SHALL restrict scanner page access to users with roles: Supervisor or Super_Admin
2. WHEN a Supervisor user logs in, THE Laravel_Application SHALL identify their assigned office from their user profile
3. THE Scanner_Page SHALL only allow recording attendance for students assigned to the same office as the logged-in Supervisor
4. WHERE the user has Super_Admin role, THE Scanner_Page SHALL allow selecting any office for scanning
5. THE Laravel_Application SHALL log which user recorded each attendance entry for audit purposes

### Requirement 6: Database Migration from MySQL to PostgreSQL

**User Story:** As a system administrator, I want to migrate the MySQL database to PostgreSQL, so that the application can use free cloud database hosting on Supabase.

#### Acceptance Criteria

1. THE System_Administrator SHALL export the current MySQL database schema including all tables, indexes, and constraints
2. THE System_Administrator SHALL convert MySQL-specific syntax to PostgreSQL-compatible syntax including data types and functions
3. THE System_Administrator SHALL create a new PostgreSQL database on Supabase and configure connection credentials
4. THE System_Administrator SHALL migrate all data from MySQL to PostgreSQL preserving data integrity and relationships
5. THE System_Administrator SHALL update Laravel database configuration to use PostgreSQL driver and Supabase connection details
6. THE System_Administrator SHALL verify that all database tables and relationships are correctly migrated including personal_information, school_information, ojt_infomation, daily_time_records, and users tables
7. THE System_Administrator SHALL test all database operations including queries, inserts, updates, and deletes to ensure compatibility

### Requirement 7: Database Migration and Configuration

**User Story:** As a system administrator, I want to migrate the MySQL database to the hosting platform, so that the application can access student and attendance data.

#### Acceptance Criteria

1. THE System_Administrator SHALL export the current MySQL database schema and data to SQL dump files
2. THE System_Administrator SHALL import the database to the free hosting platform's MySQL service
3. WHEN configuring the Laravel application, THE Laravel_Application SHALL use environment variables for database connection credentials
4. THE System_Administrator SHALL verify that all database tables and relationships are correctly migrated including personal_information, school_information, ojt_infomation, daily_time_records, and users tables
5. THE System_Administrator SHALL ensure that user roles and office assignments are properly configured in the production database

### Requirement 7: Laravel PostgreSQL Configuration

**User Story:** As a developer, I want to configure Laravel to work with PostgreSQL, so that the application can connect to the Supabase database.

#### Acceptance Criteria

1. THE Development_Team SHALL update the .env file with PostgreSQL connection details including Supabase host, port, database name, username, and password
2. THE Development_Team SHALL change the DB_CONNECTION value from mysql to pgsql in the environment configuration
3. THE Development_Team SHALL verify that the pdo_pgsql PHP extension is installed and enabled on the hosting platform
4. THE Development_Team SHALL update any MySQL-specific queries in the codebase to use PostgreSQL-compatible syntax
5. THE Development_Team SHALL test database connections and queries in both development and production environments

### Requirement 8: Security and Authentication

**User Story:** As a security administrator, I want to ensure that only authorized users can access the scanner and record attendance, so that the system prevents unauthorized access.

#### Acceptance Criteria

1. THE Laravel_Application SHALL use Laravel's built-in authentication system to verify user identity before allowing scanner access
2. THE Laravel_Application SHALL implement middleware to restrict scanner page access to authorized roles only
3. THE Laravel_Application SHALL use CSRF protection on all attendance recording forms and AJAX requests
4. THE Laravel_Application SHALL log all attendance recording attempts including timestamp, user, office, and student ID for audit purposes
5. THE Laravel_Application SHALL implement session timeout to automatically log out inactive users

### Requirement 8: Security and Authentication

**User Story:** As a security administrator, I want to ensure that only authorized users can access the scanner and record attendance, so that the system prevents unauthorized access.

#### Acceptance Criteria

1. THE Laravel_Application SHALL use Laravel's built-in authentication system to verify user identity before allowing scanner access
2. THE Laravel_Application SHALL implement middleware to restrict scanner page access to authorized roles only
3. THE Laravel_Application SHALL use CSRF protection on all attendance recording forms and AJAX requests
4. THE Laravel_Application SHALL log all attendance recording attempts including timestamp, user, office, and student ID for audit purposes
5. THE Laravel_Application SHALL implement session timeout to automatically log out inactive users

### Requirement 9: Deployment and Configuration Management

**User Story:** As a developer, I want to configure the Laravel application for production deployment, so that it runs securely and efficiently on the hosting platform.

#### Acceptance Criteria

1. THE Laravel_Application SHALL use environment-specific configuration files for development, staging, and production environments
2. WHEN deployed to production, THE Laravel_Application SHALL have debug mode disabled and error logging configured
3. THE Laravel_Application SHALL use HTTPS for all connections when deployed to the hosting platform
4. THE Development_Team SHALL document the deployment process including file upload methods, database migration steps, and environment configuration
5. THE Laravel_Application SHALL include a health check endpoint that verifies database connectivity and application status

### Requirement 9: Deployment and Configuration Management

**User Story:** As a developer, I want to configure the Laravel application for production deployment, so that it runs securely and efficiently on the hosting platform.

#### Acceptance Criteria

1. THE Laravel_Application SHALL use environment-specific configuration files for development, staging, and production environments
2. WHEN deployed to production, THE Laravel_Application SHALL have debug mode disabled and error logging configured
3. THE Laravel_Application SHALL use HTTPS for all connections when deployed to the hosting platform
4. THE Development_Team SHALL document the deployment process including file upload methods, database migration steps, and environment configuration
5. THE Laravel_Application SHALL include a health check endpoint that verifies database connectivity and application status

### Requirement 10: Browser Compatibility and Responsive Design

**User Story:** As an office staff member, I want the scanner to work on different devices and browsers, so that I can use any available device to record attendance.

#### Acceptance Criteria

1. THE Scanner_Page SHALL be responsive and work on desktop computers, tablets, and smartphones
2. THE Web_Scanner SHALL function correctly on Chrome, Firefox, Edge, and Safari browsers
3. WHEN camera access is not available or denied, THE Scanner_Page SHALL display a clear error message with instructions
4. THE Scanner_Page SHALL provide an alternative manual entry option if camera scanning fails
5. THE Scanner_Page SHALL optimize camera resolution and scanning performance for mobile devices

### Requirement 10: Testing and Validation

**User Story:** As a quality assurance tester, I want to verify that the migrated system functions correctly, so that attendance recording works reliably in production.

#### Acceptance Criteria

1. THE Development_Team SHALL test the deployed Laravel_Application on the selected free hosting platform
2. THE Development_Team SHALL verify that web-based scanner functionality correctly records attendance for all session types (AM and PM)
3. THE Development_Team SHALL test role-based access to ensure only authorized users can access the scanner page
4. THE Development_Team SHALL verify that the system handles edge cases including duplicate scans, invalid QR codes, wrong office assignments, and outside working hours
5. THE Development_Team SHALL conduct user acceptance testing with Host_Establishment staff, Supervisors, and Super_Admin to validate the scanner user experience
