# ================================================================================
# OJT ATTENDANCE SCANNER - DAILY TIME RECORDS (AM/PM SESSIONS)
# Integrated with Laravel 12 - daily_time_records table
# ================================================================================

import os
import time
import json
import threading
from datetime import datetime, time as dt_time
import re

import cv2
import pytz
import tkinter as tk
from tkinter import ttk, messagebox
from PIL import Image, ImageTk
import mysql.connector
from mysql.connector import Error
import webbrowser

# =============================================================================
# CONFIGURATION LOADER
# =============================================================================

def load_office_configuration():
    """Load office configuration from office_config.json"""
    config_file = "office_config.json"
    try:
        if os.path.exists(config_file):
            with open(config_file, 'r') as f:
                config = json.load(f)
                office = config.get('office', 'MIS Office')
                laptop_id = config.get('laptop_id', 'LAPTOP-001')
                print(f"✅ Loaded configuration: Office={office}, Laptop={laptop_id}")
                return office, laptop_id
        else:
            print("⚠️ No office_config.json found. Creating default...")
            default_config = {
                "office": "MIS Office",
                "laptop_id": "LAPTOP-MIS-001",
                "web_registration_url": "http://127.0.0.1/ngipa"
            }
            with open(config_file, 'w') as f:
                json.dump(default_config, f, indent=2)
            return default_config['office'], default_config['laptop_id']
    except Exception as e:
        print(f"❌ Error loading configuration: {e}")
        return "MIS Office", "LAPTOP-DEFAULT-001"

DEFAULT_OFFICE, LAPTOP_ID = load_office_configuration()

# =============================================================================
# DATABASE CONFIG
# =============================================================================

DB_CONFIG = {
    'host': '127.0.0.1',
    'user': 'root',
    'password': '',
    'database': 'nextgen',
    'port': 3306,
    'charset': 'utf8mb4',
    'autocommit': True
}

PH_TZ = pytz.timezone('Asia/Manila')

# =============================================================================
# UTILITY FUNCTIONS
# =============================================================================

def get_philippine_time():
    return datetime.now(PH_TZ)

def format_time(dt):
    return dt.strftime("%I:%M %p") if dt else "—"

def get_current_session():
    """Determine if current time is AM or PM session"""
    now = get_philippine_time()
    current_time = now.time()
    
    # AM session: 8:00 AM - 12:00 PM
    am_start = dt_time(8, 0)
    am_end = dt_time(12, 0)
    
    # PM session: 1:00 PM - 5:00 PM
    pm_start = dt_time(13, 0)
    pm_end = dt_time(17, 0)
    
    if am_start <= current_time < am_end:
        return "AM"
    elif pm_start <= current_time < pm_end:
        return "PM"
    else:
        return None  # Outside working hours

# =============================================================================
# DATABASE FUNCTIONS
# =============================================================================

def get_mysql_connection():
    try:
        connection = mysql.connector.connect(**DB_CONFIG)
        if connection.is_connected():
            return connection
    except Error as e:
        print(f"Error connecting to MySQL: {e}")
        return None

def ensure_db():
    """Verify database and required tables exist"""
    try:
        conn = get_mysql_connection()
        if not conn:
            raise Error("Cannot connect to database")
        
        cursor = conn.cursor()
        required_tables = ['personal_information', 'school_information', 
                          'ojt_infomation', 'daily_time_records']
        
        cursor.execute("SHOW TABLES")
        existing = {row[0] for row in cursor.fetchall()}
        missing = [t for t in required_tables if t not in existing]
        
        if missing:
            raise Error(f"Missing tables: {', '.join(missing)}. Run Laravel migrations.")
        
        cursor.close()
        conn.close()
        print("✅ Database ready. All required tables found.")
        return True
    except Error as e:
        print(f"❌ Database error: {e}")
        messagebox.showerror("Database Error", str(e))
        return False

def get_student_profile(student_id):
    """Get student profile from database"""
    try:
        conn = get_mysql_connection()
        if not conn:
            return None
        
        cursor = conn.cursor(dictionary=True)
        
        # Get personal info
        cursor.execute(
            "SELECT student_id, fname, lname FROM personal_information WHERE student_id = %s",
            (student_id,)
        )
        personal = cursor.fetchone()
        if not personal:
            cursor.close()
            conn.close()
            return None
        
        # Get school info
        cursor.execute(
            "SELECT course, year_level FROM school_information WHERE student_id = %s ORDER BY updated_at DESC LIMIT 1",
            (student_id,)
        )
        school = cursor.fetchone() or {}
        
        # Get OJT info
        cursor.execute(
            "SELECT ojt_id, assigned_office FROM ojt_infomation WHERE student_id = %s ORDER BY register_at DESC LIMIT 1",
            (student_id,)
        )
        ojt = cursor.fetchone() or {}
        
        cursor.close()
        conn.close()
        
        name = f"{personal.get('fname', '')} {personal.get('lname', '')}".strip()
        
        return {
            'student_id': student_id,
            'name': name,
            'course': school.get('course', ''),
            'year_level': school.get('year_level', ''),
            'assigned_office': ojt.get('assigned_office', ''),
            'ojt_id': ojt.get('ojt_id')
        }
    except Exception as e:
        print(f"Error getting student profile: {e}")
        return None

def get_today_attendance(student_id):
    """Get today's attendance record from daily_time_records"""
    try:
        conn = get_mysql_connection()
        if not conn:
            return None
        
        cursor = conn.cursor(dictionary=True)
        today = get_philippine_time().date()
        
        cursor.execute(
            """SELECT * FROM daily_time_records 
               WHERE student_id = %s AND date = %s LIMIT 1""",
            (student_id, today)
        )
        record = cursor.fetchone()
        
        cursor.close()
        conn.close()
        
        return record
    except Exception as e:
        print(f"Error getting attendance: {e}")
        return None

# =============================================================================
# MAIN APPLICATION
# =============================================================================

class QRApp:
    def __init__(self, root):
        self.root = root
        self.root.title(f"OJT Attendance Scanner - {DEFAULT_OFFICE}")
        self.root.geometry("1400x800")
        
        self.cap = None
        self.running = False
        self.last_detected = ""
        self.detector = cv2.QRCodeDetector()
        self.last_detection_time = 0
        
        self._build_ui()
        
        if not ensure_db():
            messagebox.showerror("Startup Error", "Database not ready. Please check configuration.")
    
    def _build_ui(self):
        # Main container
        container = ttk.Frame(self.root, padding=10)
        container.pack(fill=tk.BOTH, expand=True)
        
        # Left side - Camera
        left = ttk.Frame(container)
        left.pack(side=tk.LEFT, fill=tk.BOTH, expand=True, padx=(0,10))
        
        # Office label
        office_frame = ttk.Frame(left)
        office_frame.pack(fill=tk.X, pady=(0,10))
        ttk.Label(office_frame, text=f"📍 Location: {DEFAULT_OFFICE}", 
                 font=("Arial", 14, "bold"), foreground="blue").pack()
        
        # Video display
        self.video_label = ttk.Label(left)
        self.video_label.pack(fill=tk.BOTH, expand=True)
        
        # Camera controls
        controls = ttk.Frame(left)
        controls.pack(fill=tk.X, pady=8)
        
        self.btn_start = ttk.Button(controls, text="▶ Start Camera", command=self.start_camera)
        self.btn_start.pack(side=tk.LEFT, padx=4)
        
        self.btn_stop = ttk.Button(controls, text="⏸ Stop Camera", command=self.stop_camera, state=tk.DISABLED)
        self.btn_stop.pack(side=tk.LEFT, padx=4)
        
        # Right side - Student Info
        right = ttk.Frame(container, width=600)
        right.pack(side=tk.RIGHT, fill=tk.BOTH, expand=True)
        right.pack_propagate(False)
        
        # Student Information Frame
        info_frame = ttk.LabelFrame(right, text="Student Information", padding=10)
        info_frame.pack(fill=tk.X, padx=5, pady=5)
        
        self.fields = {
            "student_id": tk.StringVar(),
            "name": tk.StringVar(),
            "course": tk.StringVar(),
            "year_level": tk.StringVar(),
            "assigned_office": tk.StringVar(),
        }
        
        row = 0
        for label, var_name in [
            ("Student ID:", "student_id"),
            ("Name:", "name"),
            ("Course:", "course"),
            ("Year Level:", "year_level"),
            ("Assigned Office:", "assigned_office"),
        ]:
            ttk.Label(info_frame, text=label, font=("Arial", 10)).grid(row=row, column=0, sticky="w", pady=4)
            ttk.Entry(info_frame, textvariable=self.fields[var_name], width=40, 
                     state="readonly", font=("Arial", 10)).grid(row=row, column=1, sticky="ew", pady=4, padx=5)
            row += 1
        
        info_frame.columnconfigure(1, weight=1)
        
        # Today's Attendance Frame
        att_frame = ttk.LabelFrame(right, text="Today's Attendance", padding=10)
        att_frame.pack(fill=tk.BOTH, expand=True, padx=5, pady=5)
        
        # AM Session
        am_frame = ttk.LabelFrame(att_frame, text="☀️ Morning Session (AM)", padding=10)
        am_frame.pack(fill=tk.X, pady=5)
        
        self.am_time_in_var = tk.StringVar(value="—")
        self.am_time_out_var = tk.StringVar(value="—")
        self.am_status_var = tk.StringVar(value="—")
        
        ttk.Label(am_frame, text="Time In:").grid(row=0, column=0, sticky="w", pady=2)
        ttk.Label(am_frame, textvariable=self.am_time_in_var, font=("Arial", 11, "bold")).grid(row=0, column=1, sticky="w", pady=2)
        
        ttk.Label(am_frame, text="Time Out:").grid(row=1, column=0, sticky="w", pady=2)
        ttk.Label(am_frame, textvariable=self.am_time_out_var, font=("Arial", 11, "bold")).grid(row=1, column=1, sticky="w", pady=2)
        
        ttk.Label(am_frame, text="Status:").grid(row=2, column=0, sticky="w", pady=2)
        self.am_status_label = ttk.Label(am_frame, textvariable=self.am_status_var, font=("Arial", 11, "bold"))
        self.am_status_label.grid(row=2, column=1, sticky="w", pady=2)
        
        # PM Session
        pm_frame = ttk.LabelFrame(att_frame, text="🌙 Afternoon Session (PM)", padding=10)
        pm_frame.pack(fill=tk.X, pady=5)
        
        self.pm_time_in_var = tk.StringVar(value="—")
        self.pm_time_out_var = tk.StringVar(value="—")
        self.pm_status_var = tk.StringVar(value="—")
        
        ttk.Label(pm_frame, text="Time In:").grid(row=0, column=0, sticky="w", pady=2)
        ttk.Label(pm_frame, textvariable=self.pm_time_in_var, font=("Arial", 11, "bold")).grid(row=0, column=1, sticky="w", pady=2)
        
        ttk.Label(pm_frame, text="Time Out:").grid(row=1, column=0, sticky="w", pady=2)
        ttk.Label(pm_frame, textvariable=self.pm_time_out_var, font=("Arial", 11, "bold")).grid(row=1, column=1, sticky="w", pady=2)
        
        ttk.Label(pm_frame, text="Status:").grid(row=2, column=0, sticky="w", pady=2)
        self.pm_status_label = ttk.Label(pm_frame, textvariable=self.pm_status_var, font=("Arial", 11, "bold"))
        self.pm_status_label.grid(row=2, column=1, sticky="w", pady=2)
        
        # Daily Summary
        summary_frame = ttk.LabelFrame(att_frame, text="📊 Daily Summary", padding=10)
        summary_frame.pack(fill=tk.X, pady=5)
        
        self.daily_status_var = tk.StringVar(value="—")
        self.total_hours_var = tk.StringVar(value="0.00 hours")
        
        ttk.Label(summary_frame, text="Daily Status:").grid(row=0, column=0, sticky="w", pady=2)
        self.daily_status_label = ttk.Label(summary_frame, textvariable=self.daily_status_var, font=("Arial", 12, "bold"))
        self.daily_status_label.grid(row=0, column=1, sticky="w", pady=2)
        
        ttk.Label(summary_frame, text="Total Hours:").grid(row=1, column=0, sticky="w", pady=2)
        ttk.Label(summary_frame, textvariable=self.total_hours_var, font=("Arial", 11)).grid(row=1, column=1, sticky="w", pady=2)
        
        # Action Buttons
        btn_frame = ttk.Frame(att_frame)
        btn_frame.pack(fill=tk.X, pady=10)
        
        self.btn_time_in = ttk.Button(btn_frame, text="✅ TIME IN", command=self.time_in, state=tk.DISABLED, width=20)
        self.btn_time_in.pack(side=tk.LEFT, padx=5)
        
        self.btn_time_out = ttk.Button(btn_frame, text="🚪 TIME OUT", command=self.time_out, state=tk.DISABLED, width=20)
        self.btn_time_out.pack(side=tk.LEFT, padx=5)
        
        # Status bar
        self.var_status = tk.StringVar(value=f"Ready - {DEFAULT_OFFICE}")
        status = ttk.Label(self.root, textvariable=self.var_status, relief=tk.SUNKEN, anchor="w")
        status.pack(fill=tk.X, side=tk.BOTTOM)

    def start_camera(self):
        if self.running:
            return
        
        camera_found = False
        backends = [cv2.CAP_DSHOW, cv2.CAP_MSMF] if os.name == "nt" else [cv2.CAP_V4L2, cv2.CAP_ANY]
        
        for backend in backends:
            for camera_index in range(3):
                try:
                    self.cap = cv2.VideoCapture(camera_index, backend)
                    if self.cap.isOpened():
                        ret, test_frame = self.cap.read()
                        if ret and test_frame is not None:
                            camera_found = True
                            break
                        else:
                            self.cap.release()
                except:
                    if self.cap:
                        self.cap.release()
                    continue
            if camera_found:
                break
        
        if not camera_found:
            messagebox.showerror("Camera Error", "Cannot open camera.")
            return
        
        self.running = True
        self.btn_start.config(state=tk.DISABLED)
        self.btn_stop.config(state=tk.NORMAL)
        self.var_status.set(f"📷 Camera started - {DEFAULT_OFFICE}")
        threading.Thread(target=self._capture_loop, daemon=True).start()
    
    def stop_camera(self):
        self.running = False
        self.btn_start.config(state=tk.NORMAL)
        self.btn_stop.config(state=tk.DISABLED)
        if self.cap:
            self.cap.release()
            self.cap = None
        self.var_status.set(f"⏸️ Camera stopped")
    
    def _capture_loop(self):
        while self.running and self.cap and self.cap.isOpened():
            try:
                ret, frame = self.cap.read()
                if not ret or frame is None:
                    time.sleep(0.1)
                    continue
                
                frame = cv2.flip(frame, 1)
                display_frame = frame.copy()
                
                # QR Detection
                current_time = time.time()
                data, points, _ = self.detector.detectAndDecode(frame)
                
                if data and data.strip():
                    if (data != self.last_detected or current_time - self.last_detection_time > 2.0):
                        self.last_detected = data
                        self.last_detection_time = current_time
                        self.root.after(0, self._process_qr, data.strip())
                
                # Draw QR detection box
                if points is not None and len(points) > 0:
                    try:
                        pts = points[0].astype(int) if len(points.shape) == 3 else points.astype(int)
                        for i in range(len(pts)):
                            pt1 = tuple(pts[i])
                            pt2 = tuple(pts[(i+1) % len(pts)])
                            cv2.line(display_frame, pt1, pt2, (0, 255, 0), 3)
                        cv2.putText(display_frame, "QR DETECTED", (10, 30), 
                                   cv2.FONT_HERSHEY_SIMPLEX, 1, (0, 255, 0), 2)
                    except:
                        pass
                
                # Display
                img = cv2.cvtColor(display_frame, cv2.COLOR_BGR2RGB)
                img = Image.fromarray(img)
                img = img.resize((640, 480), Image.Resampling.LANCZOS)
                imgtk = ImageTk.PhotoImage(image=img)
                self.root.after(0, self._update_video, imgtk)
                
                time.sleep(0.033)
            except Exception as e:
                print(f"Capture error: {e}")
                time.sleep(0.1)
    
    def _update_video(self, imgtk):
        try:
            self.video_label.imgtk = imgtk
            self.video_label.configure(image=imgtk)
        except:
            pass
    
    def _process_qr(self, qr_data):
        """Process scanned QR code"""
        try:
            # Extract student ID
            student_id = self._extract_student_id(qr_data)
            if not student_id:
                self.var_status.set("⚠️ Invalid QR code")
                return
            
            # Get student profile
            profile = get_student_profile(student_id)
            if not profile:
                self.var_status.set(f"❌ Student {student_id} not found")
                messagebox.showerror("Not Found", f"Student ID {student_id} not registered.")
                return
            
            # Validate office
            if profile['assigned_office'].strip().lower() != DEFAULT_OFFICE.strip().lower():
                self.var_status.set(f"❌ Wrong office: {student_id}")
                messagebox.showerror("Wrong Office", 
                    f"Student: {profile['name']}\n\n"
                    f"Assigned to: {profile['assigned_office']}\n"
                    f"Current location: {DEFAULT_OFFICE}\n\n"
                    f"Please go to your assigned office.")
                return
            
            # Display student info
            self.fields["student_id"].set(student_id)
            self.fields["name"].set(profile['name'])
            self.fields["course"].set(profile['course'])
            self.fields["year_level"].set(profile['year_level'])
            self.fields["assigned_office"].set(profile['assigned_office'])
            
            # Get and display attendance
            self._update_attendance_display(student_id)
            
            self.var_status.set(f"✅ {profile['name']} - {student_id}")
            
        except Exception as e:
            self.var_status.set(f"Error: {str(e)}")
            messagebox.showerror("Error", str(e))
    
    def _extract_student_id(self, qr_data):
        """Extract student ID from QR data"""
        if not qr_data:
            return None
        
        # Direct student ID
        if qr_data.startswith('CSU-') or qr_data.replace('-', '').replace('_', '').isalnum():
            return qr_data.strip()
        
        # JSON format
        if qr_data.startswith('{') and qr_data.endswith('}'):
            try:
                data = json.loads(qr_data)
                return data.get('student_id') or data.get('id') or data.get('studentId')
            except:
                pass
        
        return qr_data.strip()
    
    def _update_attendance_display(self, student_id):
        """Update attendance display with today's record"""
        record = get_today_attendance(student_id)
        
        if not record:
            # No record today
            self.am_time_in_var.set("—")
            self.am_time_out_var.set("—")
            self.am_status_var.set("Absent")
            self.am_status_label.config(foreground="gray")
            
            self.pm_time_in_var.set("—")
            self.pm_time_out_var.set("—")
            self.pm_status_var.set("Absent")
            self.pm_status_label.config(foreground="gray")
            
            self.daily_status_var.set("No Record")
            self.daily_status_label.config(foreground="gray")
            self.total_hours_var.set("0.00 hours")
            
            # Enable time in button
            session = get_current_session()
            if session:
                self.btn_time_in.config(state=tk.NORMAL)
                self.btn_time_out.config(state=tk.DISABLED)
            else:
                self.btn_time_in.config(state=tk.DISABLED)
                self.btn_time_out.config(state=tk.DISABLED)
        else:
            # Display AM session
            am_in = record.get('am_time_in')
            am_out = record.get('am_time_out')
            am_status = record.get('am_status', 'Absent')
            
            self.am_time_in_var.set(format_time(am_in))
            self.am_time_out_var.set(format_time(am_out))
            self.am_status_var.set(am_status)
            self.am_status_label.config(foreground=self._get_status_color(am_status))
            
            # Display PM session
            pm_in = record.get('pm_time_in')
            pm_out = record.get('pm_time_out')
            pm_status = record.get('pm_status', 'Absent')
            
            self.pm_time_in_var.set(format_time(pm_in))
            self.pm_time_out_var.set(format_time(pm_out))
            self.pm_status_var.set(pm_status)
            self.pm_status_label.config(foreground=self._get_status_color(pm_status))
            
            # Display daily summary
            daily_status = record.get('daily_status', 'Absent')
            total_hours = record.get('total_hours', 0)
            
            self.daily_status_var.set(daily_status)
            self.daily_status_label.config(foreground=self._get_status_color(daily_status))
            self.total_hours_var.set(f"{total_hours:.2f} hours")
            
            # Update buttons based on current session
            session = get_current_session()
            if session == "AM":
                if not am_in:
                    self.btn_time_in.config(state=tk.NORMAL)
                    self.btn_time_out.config(state=tk.DISABLED)
                elif am_in and not am_out:
                    self.btn_time_in.config(state=tk.DISABLED)
                    self.btn_time_out.config(state=tk.NORMAL)
                else:
                    self.btn_time_in.config(state=tk.DISABLED)
                    self.btn_time_out.config(state=tk.DISABLED)
            elif session == "PM":
                if not pm_in:
                    self.btn_time_in.config(state=tk.NORMAL)
                    self.btn_time_out.config(state=tk.DISABLED)
                elif pm_in and not pm_out:
                    self.btn_time_in.config(state=tk.DISABLED)
                    self.btn_time_out.config(state=tk.NORMAL)
                else:
                    self.btn_time_in.config(state=tk.DISABLED)
                    self.btn_time_out.config(state=tk.DISABLED)
            else:
                self.btn_time_in.config(state=tk.DISABLED)
                self.btn_time_out.config(state=tk.DISABLED)
    
    def _get_status_color(self, status):
        """Get color for status"""
        colors = {
            'Present': 'green',
            'Late': 'orange',
            'Absent': 'red',
            'Excused': 'blue'
        }
        return colors.get(status, 'gray')
    
    def time_in(self):
        """Record time in for current session"""
        student_id = self.fields["student_id"].get()
        if not student_id:
            messagebox.showwarning("No Student", "Please scan a QR code first.")
            return
        
        session = get_current_session()
        if not session:
            messagebox.showwarning("Outside Hours", "Time in is only available during working hours.")
            return
        
        try:
            conn = get_mysql_connection()
            if not conn:
                messagebox.showerror("Database Error", "Cannot connect to database.")
                return
            
            cursor = conn.cursor()
            today = get_philippine_time().date()
            now = get_philippine_time()
            
            # Get student profile for ojt_id
            profile = get_student_profile(student_id)
            if not profile or not profile.get('ojt_id'):
                messagebox.showerror("Error", "Student OJT information not found.")
                cursor.close()
                conn.close()
                return
            
            # Check if record exists
            cursor.execute(
                "SELECT id FROM daily_time_records WHERE student_id = %s AND date = %s",
                (student_id, today)
            )
            existing = cursor.fetchone()
            
            if session == "AM":
                if existing:
                    cursor.execute(
                        "UPDATE daily_time_records SET am_time_in = %s, updated_at = %s WHERE student_id = %s AND date = %s",
                        (now, now, student_id, today)
                    )
                else:
                    cursor.execute(
                        """INSERT INTO daily_time_records 
                           (student_id, ojt_id, date, am_time_in, created_at, updated_at)
                           VALUES (%s, %s, %s, %s, %s, %s)""",
                        (student_id, profile['ojt_id'], today, now, now, now)
                    )
            else:  # PM
                if existing:
                    cursor.execute(
                        "UPDATE daily_time_records SET pm_time_in = %s, updated_at = %s WHERE student_id = %s AND date = %s",
                        (now, now, student_id, today)
                    )
                else:
                    cursor.execute(
                        """INSERT INTO daily_time_records 
                           (student_id, ojt_id, date, pm_time_in, created_at, updated_at)
                           VALUES (%s, %s, %s, %s, %s, %s)""",
                        (student_id, profile['ojt_id'], today, now, now, now)
                    )
            
            conn.commit()
            cursor.close()
            conn.close()
            
            messagebox.showinfo("Success", 
                f"{session} Time In recorded!\n\n"
                f"Student: {self.fields['name'].get()}\n"
                f"Time: {format_time(now)}")
            
            self._update_attendance_display(student_id)
            self.var_status.set(f"✅ {session} Time In: {self.fields['name'].get()}")
            
        except Exception as e:
            messagebox.showerror("Error", f"Failed to record time in:\n{str(e)}")
    
    def time_out(self):
        """Record time out for current session"""
        student_id = self.fields["student_id"].get()
        if not student_id:
            messagebox.showwarning("No Student", "Please scan a QR code first.")
            return
        
        session = get_current_session()
        if not session:
            messagebox.showwarning("Outside Hours", "Time out is only available during working hours.")
            return
        
        try:
            conn = get_mysql_connection()
            if not conn:
                messagebox.showerror("Database Error", "Cannot connect to database.")
                return
            
            cursor = conn.cursor()
            today = get_philippine_time().date()
            now = get_philippine_time()
            
            # Check if record exists and has time in
            cursor.execute(
                f"SELECT {session.lower()}_time_in FROM daily_time_records WHERE student_id = %s AND date = %s",
                (student_id, today)
            )
            result = cursor.fetchone()
            
            if not result or not result[0]:
                messagebox.showwarning("No Time In", f"No {session} time in record found. Please time in first.")
                cursor.close()
                conn.close()
                return
            
            # Update time out
            if session == "AM":
                cursor.execute(
                    "UPDATE daily_time_records SET am_time_out = %s, updated_at = %s WHERE student_id = %s AND date = %s",
                    (now, now, student_id, today)
                )
            else:  # PM
                cursor.execute(
                    "UPDATE daily_time_records SET pm_time_out = %s, updated_at = %s WHERE student_id = %s AND date = %s",
                    (now, now, student_id, today)
                )
            
            conn.commit()
            cursor.close()
            conn.close()
            
            messagebox.showinfo("Success", 
                f"{session} Time Out recorded!\n\n"
                f"Student: {self.fields['name'].get()}\n"
                f"Time: {format_time(now)}")
            
            self._update_attendance_display(student_id)
            self.var_status.set(f"✅ {session} Time Out: {self.fields['name'].get()}")
            
        except Exception as e:
            messagebox.showerror("Error", f"Failed to record time out:\n{str(e)}")
    
    def on_close(self):
        try:
            self.stop_camera()
            time.sleep(0.1)
        except:
            pass
        finally:
            self.root.destroy()

# =============================================================================
# APPLICATION STARTUP
# =============================================================================

if __name__ == "__main__":
    root = tk.Tk()
    app = QRApp(root)
    root.protocol("WM_DELETE_WINDOW", app.on_close)
    root.mainloop()
