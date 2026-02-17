# Design Document: OJT Attendance System Migration to Web-Based Deployment

## Overview

This document outlines the technical design for migrating the OJT Attendance System from a local XAMPP/MySQL environment with Python desktop scanners to a fully web-based solution deployed on free cloud hosting with PostgreSQL database. The migration eliminates Python dependencies by implementing browser-based QR code scanning using JavaScript, enabling deployment on free hosting platforms while maintaining all existing functionality.

### Migration Goals

1. **Eliminate Python Dependencies**: Replace Python/OpenCV desktop scanner with JavaScript web scanner
2. **Enable Free Cloud Deployment**: Deploy Laravel application on free hosting platforms
3. **Use Free Database Hosting**: Migrate from local MySQL to cloud-hosted PostgreSQL (Supabase)
4. **Maintain Functionality**: Preserve all attendance tracking, role-based access, and office validation features
5. **Improve Accessibility**: Enable scanning from any device with a camera and web browser

### Technology Stack Comparison

**Before (Local Deployment):**
- Backend: Laravel + PHP
- Database: MySQL (XAMPP)
- Scanner: Python + OpenCV + Tkinter (Desktop App)
- Hosting: Local development server
- Access: Limited to computers with Python installed

**After (Cloud Deployment):**
- Backend: Laravel + PHP
- Database: PostgreSQL (Supabase - Free Cloud)
- Scanner: JavaScript + html5-qrcode (Web Browser)
- Hosting: Free PHP hosting (InfinityFree, 000webhost, or Awardspace)
- Access: Any device with camera and web browser

## Architecture

### System Architecture Diagram

```
┌─────────────────────────────────────────────────────────────────┐
│                        USER DEVICES                              │
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐          │
│  │   Desktop    │  │    Tablet    │  │  Smartphone  │          │
│  │   Browser    │  │   Browser    │  │   Browser    │          │
│  └──────┬───────┘  └──────┬───────┘  └──────┬───────┘          │
│         │                  │                  │                   │
│         └──────────────────┴──────────────────┘                  │
│                            │                                      │
│                     HTTPS Connection                              │
└────────────────────────────┼─────────────────────────────────────┘
                             │
                             ▼
┌─────────────────────────────────────────────────────────────────┐
│              FREE PHP HOSTING PLATFORM                           │
│  ┌───────────────────────────────────────────────────────────┐  │
│  │              LARAVEL APPLICATION                           │  │
│  │                                                            │  │
│  │  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐   │  │
│  │  │   Routes &   │  │ Controllers  │  │    Views     │   │  │
│  │  │  Middleware  │  │   (Logic)    │  │  (Blade)     │   │  │
│  │  └──────┬───────┘  └──────┬───────┘  └──────┬───────┘   │  │
│  │         │                  │                  │            │  │
│  │         └──────────────────┴──────────────────┘            │  │
│  │                            │                                │  │
│  │  ┌─────────────────────────▼──────────────────────────┐   │  │
│  │  │           ELOQUENT ORM (Database Layer)            │   │  │
│  │  └─────────────────────────┬──────────────────────────┘   │  │
│  └────────────────────────────┼──────────────────────────────┘  │
└────────────────────────────────┼─────────────────────────────────┘
                                 │
                          SSL Connection
                                 │
                                 ▼
┌─────────────────────────────────────────────────────────────────┐
│                    SUPABASE (Free Tier)                          │
│  ┌───────────────────────────────────────────────────────────┐  │
│  │              POSTGRESQL DATABASE                           │  │
│  │                                                            │  │
│  │  ┌──────────────────┐  ┌──────────────────┐             │  │
│  │  │ personal_info    │  │ school_info      │             │  │
│  │  │ ojt_infomation   │  │ daily_time_rec   │             │  │
│  │  │ users (roles)    │  │ ...              │             │  │
│  │  └──────────────────┘  └──────────────────┘             │  │
│  └───────────────────────────────────────────────────────────┘  │
└─────────────────────────────────────────────────────────────────┘
```

### Component Architecture

#### 1. Web Scanner Component (JavaScript)

```
┌─────────────────────────────────────────────────────────────┐
│                    SCANNER PAGE (Blade View)                 │
│                                                              │
│  ┌────────────────────────────────────────────────────┐    │
│  │              Camera Video Stream                    │    │
│  │         (MediaDevices API - getUserMedia)           │    │
│  └──────────────────┬──────────────────────────────────┘    │
│                     │                                        │
│                     ▼                                        │
│  ┌────────────────────────────────────────────────────┐    │
│  │         html5-qrcode JavaScript Library            │    │
│  │         - Decodes QR codes in real-time             │    │
│  │         - Extracts student ID                       │    │
│  └──────────────────┬──────────────────────────────────┘    │
│                     │                                        │
│                     ▼                                        │
│  ┌────────────────────────────────────────────────────┐    │
│  │              AJAX Request Handler                   │    │
│  │         - Sends student ID to Laravel               │    │
│  │         - Receives validation response              │    │
│  │         - Updates UI with results                   │    │
│  └──────────────────┬──────────────────────────────────┘    │
│                     │                                        │
└─────────────────────┼────────────────────────────────────────┘
                      │
                      ▼
            Laravel Controller
```

#### 2. Laravel Backend Flow

```
User Scans QR Code
       │
       ▼
┌──────────────────────────────────────────────────────────┐
│  Route: /scanner (GET)                                   │
│  Middleware: auth, role:supervisor|super_admin           │
│  Controller: ScannerController@index                     │
│  Action: Display scanner page with camera interface      │
└──────────────────────────────────────────────────────────┘
       │
       ▼
┌──────────────────────────────────────────────────────────┐
│  Route: /scanner/validate (POST)                         │
│  Middleware: auth, role:supervisor|super_admin           │
│  Controller: ScannerController@validateStudent           │
│  Action:                                                 │
│    1. Receive student_id from QR code                    │
│    2. Query database for student profile                 │
│    3. Validate office assignment                         │
│    4. Get today's attendance record                      │
│    5. Return JSON response with student data             │
└──────────────────────────────────────────────────────────┘
       │
       ▼
┌──────────────────────────────────────────────────────────┐
│  Route: /scanner/time-in (POST)                          │
│  Middleware: auth, role:supervisor|super_admin           │
│  Controller: ScannerController@recordTimeIn              │
│  Action:                                                 │
│    1. Validate student and office                        │
│    2. Determine current session (AM/PM)                  │
│    3. Create or update daily_time_records                │
│    4. Log attendance event                               │
│    5. Return success/error response                      │
└──────────────────────────────────────────────────────────┘
       │
       ▼
┌──────────────────────────────────────────────────────────┐
│  Route: /scanner/time-out (POST)                         │
│  Middleware: auth, role:supervisor|super_admin           │
│  Controller: ScannerController@recordTimeOut             │
│  Action:                                                 │
│    1. Validate student and office                        │
│    2. Verify time-in exists for current session          │
│    3. Update daily_time_records with time-out            │
│    4. Log attendance event                               │
│    5. Return success/error response                      │
└──────────────────────────────────────────────────────────┘
```

## Data Models

### Database Schema (PostgreSQL)

#### Users Table (Role-Based Access)
```sql
CREATE TABLE users (
    id SERIAL PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(50) NOT NULL, -- 'super_admin', 'coordinator', 'host_establishment', 'supervisor', 'student'
    assigned_office VARCHAR(255), -- For supervisors
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Index for role-based queries
CREATE INDEX idx_users_role ON users(role);
CREATE INDEX idx_users_office ON users(assigned_office);
```

#### Personal Information Table
```sql
CREATE TABLE personal_information (
    id SERIAL PRIMARY KEY,
    student_id VARCHAR(50) UNIQUE NOT NULL,
    fname VARCHAR(255) NOT NULL,
    lname VARCHAR(255) NOT NULL,
    mname VARCHAR(255),
    email VARCHAR(255),
    phone VARCHAR(20),
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Index for QR code lookups
CREATE INDEX idx_personal_student_id ON personal_information(student_id);
```

#### School Information Table
```sql
CREATE TABLE school_information (
    id SERIAL PRIMARY KEY,
    student_id VARCHAR(50) NOT NULL,
    course VARCHAR(255) NOT NULL,
    year_level VARCHAR(50) NOT NULL,
    school_name VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES personal_information(student_id) ON DELETE CASCADE
);

CREATE INDEX idx_school_student_id ON school_information(student_id);
```

#### OJT Information Table
```sql
CREATE TABLE ojt_infomation (
    id SERIAL PRIMARY KEY,
    ojt_id VARCHAR(50) UNIQUE NOT NULL,
    student_id VARCHAR(50) NOT NULL,
    assigned_office VARCHAR(255) NOT NULL,
    supervisor_id INTEGER,
    start_date DATE,
    end_date DATE,
    status VARCHAR(50) DEFAULT 'active',
    register_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES personal_information(student_id) ON DELETE CASCADE,
    FOREIGN KEY (supervisor_id) REFERENCES users(id) ON DELETE SET NULL
);

CREATE INDEX idx_ojt_student_id ON ojt_infomation(student_id);
CREATE INDEX idx_ojt_office ON ojt_infomation(assigned_office);
```

#### Daily Time Records Table (Core Attendance)
```sql
CREATE TABLE daily_time_records (
    id SERIAL PRIMARY KEY,
    student_id VARCHAR(50) NOT NULL,
    ojt_id VARCHAR(50) NOT NULL,
    date DATE NOT NULL,
    
    -- AM Session
    am_time_in TIMESTAMP,
    am_time_out TIMESTAMP,
    
    -- PM Session
    pm_time_in TIMESTAMP,
    pm_time_out TIMESTAMP,
    
    -- Audit fields
    recorded_by INTEGER, -- User ID who recorded the attendance
    notes TEXT,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (student_id) REFERENCES personal_information(student_id) ON DELETE CASCADE,
    FOREIGN KEY (ojt_id) REFERENCES ojt_infomation(ojt_id) ON DELETE CASCADE,
    FOREIGN KEY (recorded_by) REFERENCES users(id) ON DELETE SET NULL,
    
    -- Ensure one record per student per day
    UNIQUE(student_id, date)
);

CREATE INDEX idx_dtr_student_date ON daily_time_records(student_id, date);
CREATE INDEX idx_dtr_date ON daily_time_records(date);
```

### MySQL to PostgreSQL Data Type Mapping

| MySQL Type | PostgreSQL Type | Notes |
|------------|----------------|-------|
| INT AUTO_INCREMENT | SERIAL | Auto-incrementing integer |
| VARCHAR(n) | VARCHAR(n) | Same |
| TEXT | TEXT | Same |
| DATETIME | TIMESTAMP | PostgreSQL uses TIMESTAMP |
| DATE | DATE | Same |
| TINYINT(1) | BOOLEAN | For true/false values |
| ENUM | VARCHAR + CHECK | Use VARCHAR with constraints |

## Components and Interfaces

### 1. Scanner Page (Blade View)

**File**: `resources/views/scanner/index.blade.php`

**Purpose**: Provides the web-based QR code scanning interface for supervisors

**Key Features**:
- Camera access and video stream display
- Real-time QR code detection
- Student information display
- Time-in/Time-out buttons
- Session indicator (AM/PM)
- Office name display
- Error handling and user feedback

**UI Layout**:
```
┌─────────────────────────────────────────────────────────┐
│  Header: OJT Attendance Scanner - [Office Name]         │
│  Current Session: [AM/PM] | Time: [HH:MM]              │
├─────────────────────────────────────────────────────────┤
│                                                          │
│  ┌────────────────────────────────────────────────┐    │
│  │                                                 │    │
│  │         CAMERA VIDEO STREAM                     │    │
│  │         (QR Code Detection Active)              │    │
│  │                                                 │    │
│  └────────────────────────────────────────────────┘    │
│                                                          │
│  [Start Camera] [Stop Camera]                           │
│                                                          │
├─────────────────────────────────────────────────────────┤
│  Student Information:                                    │
│  ┌────────────────────────────────────────────────┐    │
│  │ Name: [Student Name]                            │    │
│  │ ID: [Student ID]                                │    │
│  │ Course: [Course] - Year [Level]                │    │
│  │ Assigned Office: [Office Name]                  │    │
│  └────────────────────────────────────────────────┘    │
│                                                          │
│  Today's Attendance:                                     │
│  ┌──────────────────┐  ┌──────────────────┐           │
│  │ AM Session       │  │ PM Session       │           │
│  │ In:  [HH:MM]     │  │ In:  [HH:MM]     │           │
│  │ Out: [HH:MM]     │  │ Out: [HH:MM]     │           │
│  └──────────────────┘  └──────────────────┘           │
│                                                          │
│  [TIME IN] [TIME OUT]                                   │
│                                                          │
│  Status: [Ready to scan / Success / Error message]      │
└─────────────────────────────────────────────────────────┘
```

### 2. Scanner Controller

**File**: `app/Http/Controllers/ScannerController.php`

**Methods**:

```php
class ScannerController extends Controller
{
    /**
     * Display the scanner page
     * Only accessible to supervisors and super admins
     */
    public function index()
    {
        // Get logged-in user's office
        $office = auth()->user()->assigned_office;
        
        // Get current session (AM/PM)
        $session = $this->getCurrentSession();
        
        return view('scanner.index', compact('office', 'session'));
    }
    
    /**
     * Validate scanned student and return profile
     * POST /scanner/validate
     */
    public function validateStudent(Request $request)
    {
        $studentId = $request->input('student_id');
        
        // Get student profile
        $student = $this->getStudentProfile($studentId);
        
        if (!$student) {
            return response()->json([
                'success' => false,
                'message' => 'Student not found'
            ], 404);
        }
        
        // Validate office assignment
        $userOffice = auth()->user()->assigned_office;
        $isSuperAdmin = auth()->user()->role === 'super_admin';
        
        if (!$isSuperAdmin && $student->assigned_office !== $userOffice) {
            return response()->json([
                'success' => false,
                'message' => 'Student not assigned to your office'
            ], 403);
        }
        
        // Get today's attendance
        $attendance = $this->getTodayAttendance($studentId);
        
        return response()->json([
            'success' => true,
            'student' => $student,
            'attendance' => $attendance
        ]);
    }
    
    /**
     * Record time-in for current session
     * POST /scanner/time-in
     */
    public function recordTimeIn(Request $request)
    {
        $studentId = $request->input('student_id');
        $session = $this->getCurrentSession();
        
        if (!$session) {
            return response()->json([
                'success' => false,
                'message' => 'Outside working hours'
            ], 400);
        }
        
        // Validate and record
        $result = $this->recordAttendance($studentId, $session, 'in');
        
        return response()->json($result);
    }
    
    /**
     * Record time-out for current session
     * POST /scanner/time-out
     */
    public function recordTimeOut(Request $request)
    {
        $studentId = $request->input('student_id');
        $session = $this->getCurrentSession();
        
        if (!$session) {
            return response()->json([
                'success' => false,
                'message' => 'Outside working hours'
            ], 400);
        }
        
        // Validate and record
        $result = $this->recordAttendance($studentId, $session, 'out');
        
        return response()->json($result);
    }
    
    /**
     * Determine current session based on Philippine time
     */
    private function getCurrentSession()
    {
        $now = now()->timezone('Asia/Manila');
        $hour = $now->hour;
        
        // AM: 7:00 - 13:00
        if ($hour >= 7 && $hour < 13) {
            return 'AM';
        }
        
        // PM: 13:00 - 19:00
        if ($hour >= 13 && $hour < 19) {
            return 'PM';
        }
        
        return null; // Outside working hours
    }
}
```

### 3. JavaScript Scanner Integration

**File**: `resources/js/scanner.js`

**Key Functions**:

```javascript
// Initialize QR code scanner
const html5QrCode = new Html5Qrcode("qr-reader");

// Start camera
function startScanner() {
    html5QrCode.start(
        { facingMode: "environment" }, // Use back camera on mobile
        {
            fps: 10,
            qrbox: { width: 250, height: 250 }
        },
        onScanSuccess,
        onScanError
    );
}

// Handle successful QR scan
function onScanSuccess(decodedText, decodedResult) {
    // Extract student ID
    const studentId = extractStudentId(decodedText);
    
    // Send to Laravel for validation
    fetch('/scanner/validate', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ student_id: studentId })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            displayStudentInfo(data.student);
            displayAttendance(data.attendance);
            enableButtons();
        } else {
            showError(data.message);
        }
    });
}

// Record time-in
function recordTimeIn() {
    const studentId = document.getElementById('student-id').value;
    
    fetch('/scanner/time-in', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ student_id: studentId })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showSuccess('Time-in recorded successfully');
            refreshAttendance();
        } else {
            showError(data.message);
        }
    });
}
```

## Error Handling

### Client-Side Error Handling

1. **Camera Access Denied**
   - Display: "Camera access is required for scanning. Please allow camera access in your browser settings."
   - Provide: Manual entry option

2. **Invalid QR Code**
   - Display: "Invalid QR code. Please scan a valid student ID."
   - Action: Clear previous data, ready for next scan

3. **Network Error**
   - Display: "Connection error. Please check your internet connection."
   - Action: Retry button

4. **Wrong Office**
   - Display: "Student is assigned to [Office Name]. Please scan at the correct office."
   - Action: Clear scan, ready for next

### Server-Side Error Handling

1. **Student Not Found**
   - HTTP 404
   - Message: "Student ID not found in database"

2. **Unauthorized Access**
   - HTTP 403
   - Message: "You don't have permission to access this scanner"

3. **Validation Errors**
   - HTTP 400
   - Message: Specific validation error (e.g., "No time-in record found")

4. **Database Errors**
   - HTTP 500
   - Message: "System error. Please try again or contact administrator"
   - Log: Full error details for debugging

## Testing Strategy

### Unit Tests

1. **Session Detection Test**
```php
public function test_getCurrentSession_returns_AM_during_morning()
{
    Carbon::setTestNow('2026-02-06 09:00:00');
    $session = $this->controller->getCurrentSession();
    $this->assertEquals('AM', $session);
}
```

2. **Office Validation Test**
```php
public function test_supervisor_cannot_scan_student_from_different_office()
{
    $supervisor = User::factory()->create(['role' => 'supervisor', 'assigned_office' => 'IT Office']);
    $student = Student::factory()->create(['assigned_office' => 'HR Office']);
    
    $this->actingAs($supervisor)
         ->post('/scanner/validate', ['student_id' => $student->student_id])
         ->assertStatus(403);
}
```

### Integration Tests

1. **Complete Scan Flow Test**
   - Login as supervisor
   - Access scanner page
   - Validate student
   - Record time-in
   - Verify database entry

2. **Role-Based Access Test**
   - Test each role's access to scanner
   - Verify coordinators are blocked
   - Verify students are blocked

### Browser Testing

1. **Camera Functionality**
   - Test on Chrome, Firefox, Edge, Safari
   - Test on mobile devices
   - Test camera permission handling

2. **Responsive Design**
   - Test on desktop (1920x1080)
   - Test on tablet (768x1024)
   - Test on mobile (375x667)

## Deployment Process

### Phase 1: Database Migration (MySQL → PostgreSQL)

**Step 1: Set up Supabase**
1. Create account at supabase.com
2. Create new project
3. Note connection details:
   - Host: db.xxx.supabase.co
   - Port: 5432
   - Database: postgres
   - User: postgres
   - Password: [your-password]

**Step 2: Update Laravel Configuration**
```env
DB_CONNECTION=pgsql
DB_HOST=db.xxx.supabase.co
DB_PORT=5432
DB_DATABASE=postgres
DB_USERNAME=postgres
DB_PASSWORD=your-password
```

**Step 3: Run Migrations**
```bash
# Fresh migration on PostgreSQL
php artisan migrate:fresh

# Or if you have existing migrations
php artisan migrate
```

**Step 4: Export and Import Data**
```bash
# Export from MySQL
mysqldump -u root nextgen > nextgen_data.sql

# Convert MySQL syntax to PostgreSQL (manual or using tools)
# Then import to PostgreSQL using Supabase dashboard or:
psql -h db.xxx.supabase.co -U postgres -d postgres -f nextgen_data_converted.sql
```

### Phase 2: Laravel Application Deployment

**Recommended Free Hosting: InfinityFree**

**Step 1: Prepare Application**
```bash
# Optimize for production
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Create deployment package
composer install --optimize-autoloader --no-dev
```

**Step 2: Upload Files**
1. Upload all files via FTP/File Manager
2. Place Laravel files in `htdocs` or `public_html`
3. Ensure `public` folder is the web root

**Step 3: Configure Environment**
1. Create `.env` file with production settings
2. Set `APP_ENV=production`
3. Set `APP_DEBUG=false`
4. Configure database connection to Supabase

**Step 4: Set Permissions**
```bash
chmod -R 755 storage
chmod -R 755 bootstrap/cache
```

### Phase 3: Scanner Implementation

**Step 1: Install html5-qrcode**
```bash
npm install html5-qrcode
# Or include via CDN in blade template
```

**Step 2: Create Scanner Routes**
```php
// routes/web.php
Route::middleware(['auth', 'role:supervisor,super_admin'])->group(function () {
    Route::get('/scanner', [ScannerController::class, 'index'])->name('scanner.index');
    Route::post('/scanner/validate', [ScannerController::class, 'validateStudent']);
    Route::post('/scanner/time-in', [ScannerController::class, 'recordTimeIn']);
    Route::post('/scanner/time-out', [ScannerController::class, 'recordTimeOut']);
});
```

**Step 3: Create Middleware**
```php
// app/Http/Middleware/CheckRole.php
public function handle($request, Closure $next, ...$roles)
{
    if (!in_array($request->user()->role, $roles)) {
        abort(403, 'Unauthorized access');
    }
    return $next($request);
}
```

## Security Considerations

### 1. Authentication & Authorization
- Use Laravel's built-in authentication
- Implement role-based middleware
- Session timeout after 30 minutes of inactivity

### 2. CSRF Protection
- Include CSRF token in all AJAX requests
- Laravel automatically validates CSRF tokens

### 3. SQL Injection Prevention
- Use Eloquent ORM (parameterized queries)
- Never concatenate user input into queries

### 4. XSS Prevention
- Use Blade's `{{ }}` syntax (auto-escapes)
- Validate and sanitize all user inputs

### 5. HTTPS Enforcement
- Force HTTPS in production
- Set secure cookie flags

### 6. Database Security
- Use Supabase's SSL connection
- Store credentials in environment variables
- Implement database connection pooling

## Performance Optimization

### 1. Database Optimization
- Index frequently queried columns (student_id, date)
- Use database query caching
- Implement pagination for large datasets

### 2. Frontend Optimization
- Minify JavaScript and CSS
- Use CDN for libraries
- Implement lazy loading for images

### 3. Caching Strategy
- Cache configuration and routes
- Cache database queries for static data
- Use Redis if available (optional)

## Documentation for Final Defense

### Key Points to Explain

1. **Why Web-Based Scanner?**
   - Eliminates Python installation requirements
   - Works on any device with camera
   - Easier deployment and maintenance
   - Better accessibility for users

2. **Why PostgreSQL over MySQL?**
   - Better free hosting options (Supabase)
   - More robust and feature-rich
   - Better performance for complex queries
   - Industry standard for cloud applications

3. **Why Free Hosting?**
   - Cost-effective solution
   - Suitable for educational projects
   - Demonstrates cloud deployment skills
   - Scalable to paid plans if needed

4. **Security Measures**
   - Role-based access control
   - CSRF protection
   - HTTPS encryption
   - Audit logging

5. **Technical Challenges Solved**
   - Python dependency elimination
   - Cross-platform compatibility
   - Real-time QR code scanning in browser
   - Database migration without data loss

### Architecture Justification

**Layered Architecture Benefits:**
- Separation of concerns
- Easier testing and maintenance
- Scalability
- Security through middleware layers

**Technology Choices:**
- Laravel: Robust PHP framework with excellent documentation
- PostgreSQL: Enterprise-grade database with free hosting
- html5-qrcode: Mature, well-maintained QR scanning library
- Supabase: Reliable free PostgreSQL hosting with good performance

## Conclusion

This design provides a complete migration path from local Python-based scanning to a fully web-based cloud-deployed solution. The architecture maintains all existing functionality while improving accessibility, reducing deployment complexity, and enabling free hosting. The role-based access control ensures that only authorized supervisors can scan students, and the PostgreSQL database on Supabase provides reliable, free cloud storage.
