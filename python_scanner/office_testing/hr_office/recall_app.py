# ================================================================================
# OJT RECALL SYSTEM WITH OFFICE LOCATION TRACKING - MULTI-OFFICE VERSION
# =================================================================================

import os
import time
import json
import base64
import shutil
import threading
from datetime import datetime

import cv2
import numpy as np
import pytz
import tkinter as tk
from tkinter import ttk, messagebox
from PIL import Image, ImageTk
import mysql.connector
from mysql.connector import Error

# =============================================================================
# DYNAMIC CONFIGURATION LOADER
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
            print("⚠️ No office_config.json found. Creating default configuration...")
            default_config = {
                "office": "MIS Office",
                "laptop_id": "LAPTOP-MIS-001",
                "description": "Default MIS Office configuration. Change this file to set your office."
            }
            with open(config_file, 'w') as f:
                json.dump(default_config, f, indent=2)
            print(f"📁 Created default config file: {config_file}")
            print("🔧 Please edit office_config.json to set your office name")
            return default_config['office'], default_config['laptop_id']
    except Exception as e:
        print(f"❌ Error loading office configuration: {e}")
        return "MIS Office", "LAPTOP-DEFAULT-001"

DEFAULT_OFFICE, LAPTOP_ID = load_office_configuration()

# =============================================================================
# CONFIG SECTION (modify DB settings as needed)
# =============================================================================

SERVER_HOST = '127.0.0.1'  # For local testing, use your central DB in production

DB_CONFIG = {
    'host': SERVER_HOST,
    'user': 'root',
    'password': '',
    'database': 'qr_system',
    'port': 3306,
    'charset': 'utf8mb4',
    'autocommit': True
}

FREE_SPACE_MIN_BYTES = 5 * 1024 * 1024 * 1024  # 5 GB

PH_TZ = pytz.timezone('Asia/Manila')

AVAILABLE_OFFICES = [
    'MIS Office', 'HR Office', 'Finance Office', 'Academic Office',
    'Registrar Office', 'Library', 'IT Department', 'Other'
]

AUTO_CHECKOUT_TIME = "17:00"
AUTO_CHECKOUT_ENABLED = True

# =============================================================================
# UTILITY FUNCTIONS
# =============================================================================

def get_philippine_time():
    return datetime.now(PH_TZ)

def format_philippine_time(dt=None):
    if dt is None: dt = get_philippine_time()
    return dt.strftime("%Y-%m-%d %H:%M:%S")

def check_free_space():
    total, used, free = shutil.disk_usage(os.getcwd())
    return free

def auto_checkout_incomplete_attendance():
    if not AUTO_CHECKOUT_ENABLED: return
    try:
        connection = get_mysql_connection()
        if not connection: return
        cursor = connection.cursor()
        now = get_philippine_time()
        current_time = now.time()
        current_date = now.date()
        checkout_hour, checkout_minute = map(int, AUTO_CHECKOUT_TIME.split(':'))
        checkout_time = now.replace(hour=checkout_hour, minute=checkout_minute, second=0, microsecond=0).time()
        if current_time > checkout_time:
            cursor.execute("""
                SELECT student_id, time_in 
                FROM attendance 
                WHERE date = %s AND time_in IS NOT NULL AND time_out IS NULL
            """, (current_date,))
            incomplete_records = cursor.fetchall()
            if incomplete_records:
                print(f"🔄 Auto-checking out {len(incomplete_records)} students...")
                auto_checkout_datetime = now.replace(hour=checkout_hour, minute=checkout_minute, second=0, microsecond=0)
                for student_id, time_in in incomplete_records:
                    cursor.execute("""
                        UPDATE attendance 
                        SET time_out = %s, status = 'COMPLETE' 
                        WHERE student_id = %s AND date = %s AND time_out IS NULL
                    """, (auto_checkout_datetime, student_id, current_date))
                    print(f"✅ Auto-checked out: {student_id}")
                connection.commit()
        cursor.close()
        connection.close()
    except Exception as e:
        print(f"❌ Error in auto checkout: {e}")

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
    try:
        config_without_db = DB_CONFIG.copy()
        del config_without_db['database']
        connection = mysql.connector.connect(**config_without_db)
        cursor = connection.cursor()
        cursor.execute(f"CREATE DATABASE IF NOT EXISTS {DB_CONFIG['database']} CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci")
        cursor.execute(f"USE {DB_CONFIG['database']}")
        cursor.execute("""
            CREATE TABLE IF NOT EXISTS students (
                id INT AUTO_INCREMENT PRIMARY KEY,
                student_id VARCHAR(50) UNIQUE NOT NULL,
                name VARCHAR(255) NOT NULL,
                course VARCHAR(100) NOT NULL,
                year_level VARCHAR(50) NOT NULL,
                office VARCHAR(100) NOT NULL,
                created_at DATETIME NOT NULL,
                updated_at DATETIME NOT NULL,
                INDEX idx_student_id (student_id),
                INDEX idx_office (office)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        """)
        cursor.execute("""
            CREATE TABLE IF NOT EXISTS attendance (
                id INT AUTO_INCREMENT PRIMARY KEY,
                student_id VARCHAR(50) NOT NULL,
                time_in DATETIME NULL,
                time_out DATETIME NULL,
                date DATE NOT NULL,
                status ENUM('IN', 'OUT', 'COMPLETE') DEFAULT 'IN',
                office VARCHAR(100) NOT NULL,
                created_at DATETIME NOT NULL,
                FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE,
                INDEX idx_student_id (student_id),
                INDEX idx_date (date),
                INDEX idx_office (office),
                UNIQUE KEY unique_daily_attendance (student_id, date)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        """)
        connection.commit()
        cursor.close()
        connection.close()
        print("✅ Database and tables created successfully!")
    except Error as e:
        print(f"❌ Error setting up database: {e}")
        messagebox.showerror("Database Error", f"Failed to setup MySQL database: {e}")

# =============================================================================
# MAIN APPLICATION CLASS
# =============================================================================

class QRApp:
    def __init__(self, root):
        self.root = root
        self.root.title(f"QR System — {DEFAULT_OFFICE} — Registration & Attendance")
        self.root.geometry("1200x640")
        self.cap = None
        self.running = False
        self.last_detected = ""
        self.detector = cv2.QRCodeDetector()
        self.detection_cooldown = 0
        self.last_detection_time = 0
        self.debug_mode = False
        self.scan_attempts = 0
        self._build_ui()
        ensure_db()
        free = check_free_space()
        if free < FREE_SPACE_MIN_BYTES:
            gb = round(free / (1024**3), 2)
            messagebox.showwarning("Low Free Space", f"Available free space is only {gb} GB.")

    def _build_ui(self):
        container = ttk.Frame(self.root, padding=10)
        container.pack(fill=tk.BOTH, expand=True)
        left = ttk.Frame(container)
        left.pack(side=tk.LEFT, fill=tk.BOTH, expand=True, padx=(0,10))
        self.video_label = ttk.Label(left)
        self.video_label.pack(fill=tk.BOTH, expand=True)
        controls = ttk.Frame(left)
        controls.pack(fill=tk.X, pady=8)
        self.btn_start = ttk.Button(controls, text="Start Camera", command=self.start_camera)
        self.btn_start.pack(side=tk.LEFT, padx=4)
        self.btn_stop = ttk.Button(controls, text="Stop Camera", command=self.stop_camera, state=tk.DISABLED)
        self.btn_stop.pack(side=tk.LEFT, padx=4)
        right = ttk.Frame(container, width=400)
        right.pack(side=tk.RIGHT, fill=tk.Y)
        right.pack_propagate(False)
        self.tabs = ttk.Notebook(right)
        self.tabs.pack(fill=tk.BOTH, expand=True)
        self.tab_register = ttk.Frame(self.tabs)
        self.tabs.add(self.tab_register, text="Student Registration")
        frm_reg = ttk.LabelFrame(self.tab_register, text=f"Student Registration - {DEFAULT_OFFICE}", padding=10)
        frm_reg.pack(fill=tk.BOTH, expand=True)
        ttk.Label(frm_reg, text="Student ID:").grid(row=0, column=0, sticky="w")
        self.var_sid = tk.StringVar()
        ttk.Entry(frm_reg, textvariable=self.var_sid, width=35).grid(row=0, column=1, sticky="w", pady=4)
        ttk.Label(frm_reg, text="Full Name:").grid(row=1, column=0, sticky="w")
        self.var_name = tk.StringVar()
        ttk.Entry(frm_reg, textvariable=self.var_name, width=35).grid(row=1, column=1, sticky="w", pady=4)
        ttk.Label(frm_reg, text="Course/Program:").grid(row=2, column=0, sticky="w")
        self.var_course = tk.StringVar()
        ttk.Entry(frm_reg, textvariable=self.var_course, width=35).grid(row=2, column=1, sticky="w", pady=4)
        ttk.Label(frm_reg, text="Year Level:").grid(row=3, column=0, sticky="w")
        self.var_year = tk.StringVar()
        ttk.Entry(frm_reg, textvariable=self.var_year, width=35).grid(row=3, column=1, sticky="w", pady=4)
        ttk.Label(frm_reg, text="Assigned Office:").grid(row=4, column=0, sticky="w")
        self.var_office = tk.StringVar()
        office_combo = ttk.Combobox(frm_reg, textvariable=self.var_office, width=32, state="readonly")
        office_combo['values'] = AVAILABLE_OFFICES
        office_combo.grid(row=4, column=1, sticky="w", pady=4)
        office_combo.set(DEFAULT_OFFICE)
        self.btn_save = ttk.Button(frm_reg, text="Register Student", command=self.register_student)
        self.btn_save.grid(row=5, column=1, sticky="e", pady=(8,0))
        self.tab_attendance = ttk.Frame(self.tabs)
        self.tabs.add(self.tab_attendance, text="Attendance Scanner")
        frm_att = ttk.LabelFrame(self.tab_attendance, text=f"Attendance Scanner - {DEFAULT_OFFICE}", padding=10)
        frm_att.pack(fill=tk.BOTH, expand=True)
        self.fields = {
            "student_id": tk.StringVar(),
            "name": tk.StringVar(),
            "course": tk.StringVar(),
            "year_level": tk.StringVar(),
            "office": tk.StringVar(),
            "status": tk.StringVar(),
            "last_action": tk.StringVar(),
        }
        row = 1
        for label, var in [
            ("Student ID:", "student_id"),
            ("Name:", "name"),
            ("Course:", "course"),
            ("Year Level:", "year_level"),
            ("Assigned Office:", "office"),
            ("Current Status:", "status"),
            ("Last Action:", "last_action"),
        ]:
            ttk.Label(frm_att, text=label).grid(row=row, column=0, sticky="w")
            ttk.Entry(frm_att, textvariable=self.fields[var], width=35, state="readonly").grid(row=row, column=1, sticky="w", pady=4)
            row += 1
        self.btn_check_in = ttk.Button(frm_att, text="Check IN", command=self.check_in_student, state=tk.DISABLED)
        self.btn_check_in.grid(row=8, column=0, sticky="w", pady=8)
        self.btn_check_out = ttk.Button(frm_att, text="Check OUT", command=self.check_out_student, state=tk.DISABLED)
        self.btn_check_out.grid(row=8, column=1, sticky="w", pady=8)
        self.var_status = tk.StringVar(value=f"Ready - {DEFAULT_OFFICE} ({LAPTOP_ID})")
        status = ttk.Label(self.root, textvariable=self.var_status, anchor="w")
        status.pack(fill=tk.X, side=tk.BOTTOM)

    def start_camera(self):
        if self.running: return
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
            if camera_found: break
        if not camera_found:
            messagebox.showerror("Camera Error", "Cannot open camera.")
            return
        try:
            self.cap.set(cv2.CAP_PROP_FRAME_WIDTH, 640)
            self.cap.set(cv2.CAP_PROP_FRAME_HEIGHT, 480)
            self.cap.set(cv2.CAP_PROP_FPS, 30)
        except:
            pass
        self.running = True
        self.btn_start.config(state=tk.DISABLED)
        self.btn_stop.config(state=tk.NORMAL)
        self.var_status.set(f"Camera started - {DEFAULT_OFFICE}")
        threading.Thread(target=self._capture_loop, daemon=True).start()

    def stop_camera(self):
        self.running = False
        self.btn_start.config(state=tk.NORMAL)
        self.btn_stop.config(state=tk.DISABLED)
        if self.cap:
            self.cap.release()
            self.cap = None
        try:
            self.video_label.config(image="")
            self.video_label.image = ""
        except:
            pass
        self.var_status.set(f"Camera stopped - {DEFAULT_OFFICE}")

    def _enhanced_qr_detection(self, frame):
        detection_methods = []
        try:
            data1, points1, _ = self.detector.detectAndDecode(frame)
            if data1 and data1.strip():
                detection_methods.append(("Standard Color", data1.strip(), points1))
        except:
            pass
        try:
            gray = cv2.cvtColor(frame, cv2.COLOR_BGR2GRAY)
            enhanced = cv2.equalizeHist(gray)
            data2, points2, _ = self.detector.detectAndDecode(enhanced)
            if data2 and data2.strip():
                detection_methods.append(("Grayscale Enhanced", data2.strip(), points2))
        except:
            pass
        if detection_methods:
            method_name, data, points = detection_methods[0]
            return data, points, method_name
        return None, None, None

    def _extract_student_id(self, qr_data):
        if not qr_data: return None
        if qr_data.startswith('CSU-') or qr_data.replace('-', '').replace('_', '').isalnum():
            return qr_data.strip()
        if qr_data.startswith('{') and qr_data.endswith('}'):
            try:
                data = json.loads(qr_data)
                return data.get('student_id') or data.get('id') or data.get('studentId')
            except:
                pass
        return qr_data

    def _extract_office_from_qr(self, qr_data):
        if not qr_data: return DEFAULT_OFFICE
        if qr_data.startswith('{') and qr_data.endswith('}'):
            try:
                data = json.loads(qr_data)
                office = data.get('office') or data.get('location')
                if office: return office.strip()
            except:
                pass
        return DEFAULT_OFFICE

    def _validate_office_location(self, student_id, qr_office):
        try:
            connection = get_mysql_connection()
            if not connection:
                return False, "Database connection failed"
            cursor = connection.cursor()
            cursor.execute("SELECT office FROM students WHERE student_id = %s", (student_id,))
            result = cursor.fetchone()
            cursor.close()
            connection.close()
            if not result:
                return False, f"Student ID '{student_id}' not found. Please register first."
            assigned_office = result[0]
            assigned_clean = assigned_office.strip().lower()
            qr_clean = qr_office.strip().lower()
            if qr_clean == assigned_clean:
                return True, f"Valid office: {assigned_office}"
            else:
                return False, f"INVALID OFFICE!\nAssigned to: {assigned_office}\nScanning from: {qr_office}"
        except Exception as e:
            return False, f"Validation error: {str(e)}"

    def _capture_loop(self):
        display_width, display_height = 640, 480
        while self.running and self.cap and self.cap.isOpened():
            try:
                ret, frame = self.cap.read()
                if not ret or frame is None:
                    time.sleep(0.1)
                    continue
                frame = cv2.flip(frame, 1)
                display_frame = frame.copy()
                current_time = time.time()
                detected_data, detected_points, method_name = self._enhanced_qr_detection(frame)
                qr_detected = detected_data is not None
                if qr_detected:
                    if (detected_data != self.last_detected or 
                        current_time - self.last_detection_time > 1.5):
                        self.last_detected = detected_data
                        self.last_detection_time = current_time
                        self.scan_attempts += 1
                        self.root.after(0, self._update_qr_data, detected_data, method_name)
                if detected_points is not None and len(detected_points) > 0:
                    try:
                        if len(detected_points.shape) == 3:
                            pts = detected_points[0].astype(int)
                        else:
                            pts = detected_points.astype(int)
                        for i in range(len(pts)):
                            pt1 = tuple(pts[i])
                            pt2 = tuple(pts[(i+1) % len(pts)])
                            cv2.line(display_frame, pt1, pt2, (0, 255, 0), 3)
                        for pt in pts:
                            cv2.circle(display_frame, tuple(pt), 8, (255, 0, 0), -1)
                        cv2.putText(display_frame, "QR DETECTED", (10, 30), 
                                   cv2.FONT_HERSHEY_SIMPLEX, 1, (0, 255, 0), 2)
                    except:
                        pass
                height, width = display_frame.shape[:2]
                center_x, center_y = width // 2, height // 2
                box_size = 200
                cv2.rectangle(display_frame, 
                            (center_x - box_size, center_y - box_size),
                            (center_x + box_size, center_y + box_size),
                            (255, 255, 255), 2)
                cv2.putText(display_frame, f"Scanning for {DEFAULT_OFFICE}", 
                           (10, height - 20), cv2.FONT_HERSHEY_SIMPLEX, 0.7, (255, 255, 255), 2)
                img = cv2.cvtColor(display_frame, cv2.COLOR_BGR2RGB)
                img = Image.fromarray(img)
                img = img.resize((display_width, display_height), Image.Resampling.LANCZOS)
                imgtk = ImageTk.PhotoImage(image=img)
                self.root.after(0, self._update_video_display, imgtk)
                time.sleep(0.033)
            except Exception as e:
                print(f"Capture loop error: {e}")
                time.sleep(0.1)
    
    def _update_video_display(self, imgtk):
        try:
            self.video_label.imgtk = imgtk
            self.video_label.configure(image=imgtk)
        except:
            pass

    def _update_qr_data(self, data, method_name="Unknown"):
        try:
            student_id = self._extract_student_id(data)
            if not student_id:
                self.var_status.set("No valid Student ID found in QR code")
                for field in self.fields.values():
                    field.set("")
                return
            qr_office = self._extract_office_from_qr(data)
            is_valid_office, validation_msg = self._validate_office_location(student_id, qr_office)
            self.fields["student_id"].set(student_id)
            self.lookup_student_attendance(student_id)
            if is_valid_office:
                status_msg = f"Student ID: {student_id} ({method_name}) - {validation_msg}"
                self.var_status.set(status_msg)
                current_status = self.fields["status"].get()
                if current_status == "Not checked in today":
                    self.btn_check_in.config(state=tk.NORMAL)
                    self.btn_check_out.config(state=tk.DISABLED)
                elif current_status == "IN":
                    self.btn_check_in.config(state=tk.DISABLED)
                    self.btn_check_out.config(state=tk.NORMAL)
                else:
                    self.btn_check_in.config(state=tk.DISABLED)
                    self.btn_check_out.config(state=tk.DISABLED)
            else:
                self.var_status.set(f"INVALID OFFICE: {student_id}")
                messagebox.showerror("Invalid Office Location", validation_msg)
                self.btn_check_in.config(state=tk.DISABLED)
                self.btn_check_out.config(state=tk.DISABLED)
        except Exception as e:
            error_msg = f"Error processing QR data: {str(e)}"
            self.var_status.set(error_msg)
            messagebox.showerror("QR Processing Error", error_msg)

    def register_student(self):
        student_id = self.var_sid.get().strip()
        name = self.var_name.get().strip()
        course = self.var_course.get().strip()
        year_level = self.var_year.get().strip()
        office = self.var_office.get().strip()
        if not all([student_id, name, course, year_level, office]):
            messagebox.showwarning("Missing Information", "Please fill in all fields.")
            return
        try:
            connection = get_mysql_connection()
            if not connection:
                messagebox.showerror("Database Error", "Cannot connect to database.")
                return
            cursor = connection.cursor()
            cursor.execute("SELECT id FROM students WHERE student_id = %s", (student_id,))
            if cursor.fetchone():
                messagebox.showwarning("Student Exists", f"Student ID '{student_id}' already registered.")
                cursor.close()
                connection.close()
                return
            now = get_philippine_time()
            cursor.execute("""
                INSERT INTO students (student_id, name, course, year_level, office, created_at, updated_at)
                VALUES (%s, %s, %s, %s, %s, %s, %s)
            """, (student_id, name, course, year_level, office, now, now))
            connection.commit()
            cursor.close()
            connection.close()
            messagebox.showinfo("Success", f"Student '{name}' registered successfully!")
            self.var_status.set(f"Student registered: {name} ({student_id})")
            self.var_sid.set("")
            self.var_name.set("")
            self.var_course.set("")
            self.var_year.set("")
            self.var_office.set(DEFAULT_OFFICE)
        except Error as e:
            messagebox.showerror("Database Error", f"Failed to register: {e}")

    def lookup_student_attendance(self, student_id):
        try:
            connection = get_mysql_connection()
            if not connection: return
            cursor = connection.cursor()
            cursor.execute("""
                SELECT student_id, name, course, year_level, office 
                FROM students 
                WHERE student_id = %s
            """, (student_id,))
            student = cursor.fetchone()
            if not student:
                for k in self.fields:
                    self.fields[k].set("")
                self.fields["status"].set("Student not registered")
                self.btn_check_in.config(state=tk.DISABLED)
                self.btn_check_out.config(state=tk.DISABLED)
                cursor.close()
                connection.close()
                return
            self.fields["student_id"].set(student[0])
            self.fields["name"].set(student[1])
            self.fields["course"].set(student[2])
            self.fields["year_level"].set(student[3])
            self.fields["office"].set(student[4])
            today = get_philippine_time().date()
            cursor.execute("""
                SELECT time_in, time_out, status 
                FROM attendance 
                WHERE student_id = %s AND date = %s
            """, (student_id, today))
            attendance = cursor.fetchone()
            if attendance:
                time_in, time_out, status = attendance
                if time_in and not time_out:
                    self.fields["status"].set("IN")
                    self.fields["last_action"].set(f"Checked IN at {time_in.strftime('%H:%M:%S')}")
                    self.btn_check_in.config(state=tk.DISABLED)
                    self.btn_check_out.config(state=tk.NORMAL)
                elif time_in and time_out:
                    self.fields["status"].set("OUT")
                    self.fields["last_action"].set(f"Checked OUT at {time_out.strftime('%H:%M:%S')}")
                    self.btn_check_in.config(state=tk.DISABLED)
                    self.btn_check_out.config(state=tk.DISABLED)
            else:
                self.fields["status"].set("Not checked in today")
                self.fields["last_action"].set("No attendance record")
                self.btn_check_in.config(state=tk.NORMAL)
                self.btn_check_out.config(state=tk.DISABLED)
            cursor.close()
            connection.close()
        except Exception as e:
            self.var_status.set(f"Error looking up attendance: {str(e)}")
            self.btn_check_in.config(state=tk.DISABLED)
            self.btn_check_out.config(state=tk.DISABLED)

    def check_in_student(self):
        student_id = self.fields["student_id"].get()
        if not student_id:
            messagebox.showwarning("No Student", "No student selected for check-in.")
            return
        try:
            connection = get_mysql_connection()
            if not connection:
                messagebox.showerror("Database Error", "Cannot connect to MySQL database.")
                return
            cursor = connection.cursor()
            today = get_philippine_time().date()
            cursor.execute("""
                SELECT id, time_out FROM attendance 
                WHERE student_id = %s AND date = %s AND time_in IS NOT NULL
            """, (student_id, today))
            existing_record = cursor.fetchone()
            if existing_record:
                record_id, time_out = existing_record
                if time_out is None:
                    messagebox.showwarning("Already Checked In", "Student has already checked in today.")
                    cursor.close()
                    connection.close()
                    return
                else:
                    messagebox.showwarning("Already Completed", "Student has already completed attendance for today.")
                    cursor.close()
                    connection.close()
                    return
            cursor.execute("SELECT office FROM students WHERE student_id = %s", (student_id,))
            office_result = cursor.fetchone()
            office = office_result[0] if office_result else DEFAULT_OFFICE
            now = get_philippine_time()
            cursor.execute("""
                INSERT INTO attendance (student_id, time_in, date, status, office, created_at)
                VALUES (%s, %s, %s, 'IN', %s, %s)
                ON DUPLICATE KEY UPDATE time_in = %s, status = 'IN', office = %s
            """, (student_id, now, today, office, now, now, office))
            connection.commit()
            cursor.close()
            connection.close()
            messagebox.showinfo("Check In", f"Student checked in at {format_philippine_time(now)}")
            self.var_status.set(f"Checked IN: {self.fields['name'].get()}")
            self.lookup_student_attendance(student_id)
        except Error as e:
            messagebox.showerror("MySQL Error", f"Failed to check in: {e}")
        except Exception as e:
            messagebox.showerror("Error", f"Unexpected error: {e}")

    def check_out_student(self):
        student_id = self.fields["student_id"].get()
        if not student_id:
            messagebox.showwarning("No Student", "No student selected for check-out.")
            return
        try:
            connection = get_mysql_connection()
            if not connection:
                messagebox.showerror("Database Error", "Cannot connect to MySQL database.")
                return
            cursor = connection.cursor()
            today = get_philippine_time().date()
            cursor.execute("""
                SELECT id, time_in FROM attendance 
                WHERE student_id = %s AND date = %s AND time_in IS NOT NULL AND time_out IS NULL
            """, (student_id, today))
            record = cursor.fetchone()
            if not record:
                messagebox.showwarning("Not Checked In", "Student has not checked in today.")
                cursor.close()
                connection.close()
                return
            now = get_philippine_time()
            cursor.execute("""
                UPDATE attendance 
                SET time_out = %s, status = 'COMPLETE' 
                WHERE student_id = %s AND date = %s
            """, (now, student_id, today))
            connection.commit()
            cursor.close()
            connection.close()
            messagebox.showinfo("Check Out", f"Student checked out at {format_philippine_time(now)}")
            self.var_status.set(f"Checked OUT: {self.fields['name'].get()}")
            self.lookup_student_attendance(student_id)
        except Error as e:
            messagebox.showerror("MySQL Error", f"Failed to check out: {e}")
        except Exception as e:
            messagebox.showerror("Error", f"Unexpected error: {e}")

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