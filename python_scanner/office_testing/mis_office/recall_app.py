# # ================================================================================
# # ENHANCED OJT RECALL SYSTEM WITH COMPREHENSIVE STUDENT DATA
# # =================================================================================

# import os
# import time
# import json
# import shutil
# import threading
# from datetime import datetime
# import re

# import cv2
# import numpy as np
# import pytz
# import tkinter as tk
# from tkinter import ttk, messagebox, scrolledtext
# from PIL import Image, ImageTk
# import mysql.connector
# from mysql.connector import Error
# import webbrowser

# # =============================================================================
# # DYNAMIC CONFIGURATION LOADER
# # =============================================================================

# def load_office_configuration():
#     """Load office configuration from office_config.json"""
#     config_file = "office_config.json"
#     try:
#         if os.path.exists(config_file):
#             with open(config_file, 'r') as f:
#                 config = json.load(f)
#                 office = config.get('office', 'MIS Office')
#                 laptop_id = config.get('laptop_id', 'LAPTOP-001')
#                 print(f"✅ Loaded configuration: Office={office}, Laptop={laptop_id}")
#                 return office, laptop_id
#         else:
#             print("⚠️ No office_config.json found. Creating default configuration...")
#             default_config = {
#                 "office": "MIS Office",
#                 "laptop_id": "LAPTOP-MIS-001",
#                 "description": "Default MIS Office configuration. Change this file to set your office.",
#                 "web_registration_url": "http://127.0.0.1/ngipa/resources/views/auth/register"
#             }
#             with open(config_file, 'w') as f:
#                 json.dump(default_config, f, indent=2)
#             print(f"📁 Created default config file: {config_file}")
#             return default_config['office'], default_config['laptop_id']
#     except Exception as e:
#         print(f"❌ Error loading office configuration: {e}")
#         return "MIS Office", "LAPTOP-DEFAULT-001"

# def get_web_registration_url():
#     """Read web registration URL from office_config.json with a safe default."""
#     config_file = "office_config.json"
#     try:
#         if os.path.exists(config_file):
#             with open(config_file, 'r') as f:
#                 config = json.load(f)
#                 url = config.get('web_registration_url')
#                 if url and isinstance(url, str) and url.strip():
#                     return url.strip()
#     except Exception as e:
#         print(f"⚠️ Could not read web_registration_url: {e}")
#     # Fallback default; user can update office_config.json to point to the Laravel route
#     return "http://127.0.0.1/ngipa"

# DEFAULT_OFFICE, LAPTOP_ID = load_office_configuration()
# WEB_REGISTRATION_URL = get_web_registration_url()

# # =============================================================================
# # CONFIG SECTION
# # =============================================================================

# SERVER_HOST = '127.0.0.1'

# DB_CONFIG = {
#     'host': SERVER_HOST,
#     'user': 'root',
#     'password': '',
#     'database': 'nextgen',
#     'port': 3306,
#     'charset': 'utf8mb4',
#     'autocommit': True
# }

# FREE_SPACE_MIN_BYTES = 5 * 1024 * 1024 * 1024  # 5 GB
# PH_TZ = pytz.timezone('Asia/Manila')

# AVAILABLE_OFFICES = [
#     'MIS Office', 'HR Office', 'Finance Office', 'Academic Office',
#     'Registrar Office', 'Library', 'IT Department', 'Other'
# ]

# GENDER_OPTIONS = ['Male', 'Female', 'Other']
# STUDENT_TYPE_OPTIONS = ['Regular', 'Irregular', 'Transferee']
# SEMESTER_OPTIONS = ['1st Semester', '2nd Semester', 'Summer']

# AUTO_CHECKOUT_TIME = "17:00"
# AUTO_CHECKOUT_ENABLED = True

# # =============================================================================
# # UTILITY FUNCTIONS
# # =============================================================================

# def get_philippine_time():
#     return datetime.now(PH_TZ)

# def format_philippine_time(dt=None):
#     if dt is None: dt = get_philippine_time()
#     return dt.strftime("%Y-%m-%d %H:%M:%S")

# def check_free_space():
#     total, used, free = shutil.disk_usage(os.getcwd())
#     return free

# def validate_email(email):
#     """Validate email format"""
#     pattern = r'^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$'
#     return re.match(pattern, email) is not None

# def validate_phone(phone):
#     """Validate Philippine phone number"""
#     phone = phone.replace(' ', '').replace('-', '')
#     return bool(re.match(r'^(09|\+639)\d{9}$', phone) or re.match(r'^9\d{9}$', phone))

# def validate_date(date_str):
#     """Validate date format YYYY-MM-DD"""
#     try:
#         datetime.strptime(date_str, '%Y-%m-%d')
#         return True
#     except:
#         return False

# # =============================================================================
# # DATABASE FUNCTIONS
# # =============================================================================

# def get_mysql_connection():
#     try:
#         connection = mysql.connector.connect(**DB_CONFIG)
#         if connection.is_connected():
#             return connection
#     except Error as e:
#         print(f"Error connecting to MySQL: {e}")
#         return None

# def ensure_db():
#     try:
#         config_without_db = DB_CONFIG.copy()
#         del config_without_db['database']
#         connection = mysql.connector.connect(**config_without_db)
#         cursor = connection.cursor()
#         cursor.execute(f"CREATE DATABASE IF NOT EXISTS {DB_CONFIG['database']} CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci")
#         cursor.execute(f"USE {DB_CONFIG['database']}")
#         # Verify Laravel tables exist; do not create custom tables
#         required = ['personal_information', 'school_information', 'ojt_infomation', 'attendance']
#         cursor.execute("SHOW TABLES")
#         existing = {row[0] for row in cursor.fetchall()}
#         missing = [t for t in required if t not in existing]
#         if missing:
#             raise Error(f"Missing required tables: {', '.join(missing)}. Run Laravel migrations.")
#         connection.commit()
#         cursor.close()
#         connection.close()
#         print("✅ Database ready. Laravel tables detected.")
#     except Error as e:
#         print(f"❌ Error setting up database: {e}")
#         messagebox.showerror("Database Error", f"Failed to setup MySQL database: {e}")

# def get_student_profile(student_id):
#     """Return dict: student_id, name, course, year_level, assigned_office, ojt_id"""
#     try:
#         conn = get_mysql_connection()
#         if not conn:
#             return None
#         cur = conn.cursor(dictionary=True)
#         cur.execute(
#             """
#             SELECT pi.student_id, pi.fname, pi.lname
#             FROM personal_information pi
#             WHERE pi.student_id = %s
#             LIMIT 1
#             """,
#             (student_id,)
#         )
#         pi = cur.fetchone()
#         if not pi:
#             cur.close(); conn.close();
#             return None
#         cur.execute(
#             """
#             SELECT si.course, si.year_level
#             FROM school_information si
#             WHERE si.student_id = %s
#             ORDER BY si.updated_at DESC, si.created_at DESC
#             LIMIT 1
#             """,
#             (student_id,)
#         )
#         si = cur.fetchone() or {}
#         cur.execute(
#             """
#             SELECT oi.ojt_id, oi.assigned_office
#             FROM ojt_infomation oi
#             WHERE oi.student_id = %s
#             ORDER BY oi.register_at DESC, oi.updated_at DESC, oi.created_at DESC
#             LIMIT 1
#             """,
#             (student_id,)
#         )
#         oi = cur.fetchone() or {}
#         cur.close(); conn.close()
#         name = f"{(pi.get('fname') or '').strip()} {(pi.get('lname') or '').strip()}".strip()
#         return {
#             'student_id': pi['student_id'],
#             'name': name,
#             'course': si.get('course') if si else '',
#             'year_level': si.get('year_level') if si else '',
#             'assigned_office': oi.get('assigned_office') if oi else '',
#             'ojt_id': oi.get('ojt_id') if oi else None,
#         }
#     except Exception:
#         return None

# # =============================================================================
# # MAIN APPLICATION CLASS
# # =============================================================================

# class QRApp:
#     def __init__(self, root):
#         self.root = root
#         self.root.title(f"Enhanced OJT System — {DEFAULT_OFFICE} — Registration & Attendance")
#         self.root.geometry("1400x750")
#         self.cap = None
#         self.running = False
#         self.last_detected = ""
#         self.detector = cv2.QRCodeDetector()
#         self.last_detection_time = 0
#         self._build_ui()
#         ensure_db()
#         free = check_free_space()
#         if free < FREE_SPACE_MIN_BYTES:
#             gb = round(free / (1024**3), 2)
#             messagebox.showwarning("Low Free Space", f"Available free space is only {gb} GB.")

#     def _build_ui(self):
#         container = ttk.Frame(self.root, padding=10)
#         container.pack(fill=tk.BOTH, expand=True)
        
#         left = ttk.Frame(container)
#         left.pack(side=tk.LEFT, fill=tk.BOTH, expand=True, padx=(0,10))
        
#         self.video_label = ttk.Label(left)
#         self.video_label.pack(fill=tk.BOTH, expand=True)
        
#         controls = ttk.Frame(left)
#         controls.pack(fill=tk.X, pady=8)
        
#         self.btn_start = ttk.Button(controls, text="Start Camera", command=self.start_camera)
#         self.btn_start.pack(side=tk.LEFT, padx=4)
        
#         self.btn_stop = ttk.Button(controls, text="Stop Camera", command=self.stop_camera, state=tk.DISABLED)
#         self.btn_stop.pack(side=tk.LEFT, padx=4)
        
#         right = ttk.Frame(container, width=600)
#         right.pack(side=tk.RIGHT, fill=tk.BOTH, expand=True)
#         right.pack_propagate(False)
        
#         self.tabs = ttk.Notebook(right)
#         self.tabs.pack(fill=tk.BOTH, expand=True)
        
#         # Only attendance scanner is available; registration is handled by admins in Laravel
#         self._create_attendance_tab()
        
#         self.var_status = tk.StringVar(value=f"Ready - {DEFAULT_OFFICE} ({LAPTOP_ID})")
#         status = ttk.Label(self.root, textvariable=self.var_status, anchor="w")
#         status.pack(fill=tk.X, side=tk.BOTTOM)

    

#     def _create_attendance_tab(self):
#         self.tab_attendance = ttk.Frame(self.tabs)
#         self.tabs.add(self.tab_attendance, text="Attendance Scanner")
        
#         frm_att = ttk.LabelFrame(self.tab_attendance, text=f"Attendance Scanner - {DEFAULT_OFFICE}", padding=10)
#         frm_att.pack(fill=tk.BOTH, expand=True)
        
#         self.fields = {
#             "student_id": tk.StringVar(),
#             "name": tk.StringVar(),
#             "course": tk.StringVar(),
#             "year_level": tk.StringVar(),
#             "office": tk.StringVar(),
#             "status": tk.StringVar(),
#             "last_action": tk.StringVar(),
#         }
        
#         row = 1
#         for label, var in [
#             ("Student ID:", "student_id"),
#             ("Name:", "name"),
#             ("Course:", "course"),
#             ("Year Level:", "year_level"),
#             ("Assigned Office:", "office"),
#             ("Current Status:", "status"),
#             ("Last Action:", "last_action"),
#         ]:
#             ttk.Label(frm_att, text=label).grid(row=row, column=0, sticky="w")
#             ttk.Entry(frm_att, textvariable=self.fields[var], width=50, state="readonly").grid(
#                 row=row, column=1, sticky="w", pady=4)
#             row += 1
        
#         self.btn_check_in = ttk.Button(frm_att, text="Check IN", command=self.check_in_student, state=tk.DISABLED)
#         self.btn_check_in.grid(row=8, column=0, sticky="w", pady=8)
        
#         self.btn_check_out = ttk.Button(frm_att, text="Check OUT", command=self.check_out_student, state=tk.DISABLED)
#         self.btn_check_out.grid(row=8, column=1, sticky="w", pady=8)

#         self.btn_register = ttk.Button(frm_att, text="Register Student", command=self.open_registration)
#         self.btn_register.grid(row=9, column=0, sticky="w", pady=8)

    

#     def start_camera(self):
#         if self.running: 
#             return
#         camera_found = False
#         backends = [cv2.CAP_DSHOW, cv2.CAP_MSMF] if os.name == "nt" else [cv2.CAP_V4L2, cv2.CAP_ANY]
#         for backend in backends:
#             for camera_index in range(3):
#                 try:
#                     self.cap = cv2.VideoCapture(camera_index, backend)
#                     if self.cap.isOpened():
#                         ret, test_frame = self.cap.read()
#                         if ret and test_frame is not None:
#                             camera_found = True
#                             break
#                         else:
#                             self.cap.release()
#                 except:
#                     if self.cap:
#                         self.cap.release()
#                     continue
#             if camera_found: 
#                 break
#         if not camera_found:
#             messagebox.showerror("Camera Error", "Cannot open camera. Please check your camera connection.")
#             return
#         try:
#             self.cap.set(cv2.CAP_PROP_FRAME_WIDTH, 640)
#             self.cap.set(cv2.CAP_PROP_FRAME_HEIGHT, 480)
#             self.cap.set(cv2.CAP_PROP_FPS, 30)
#         except:
#             pass
#         self.running = True
#         self.btn_start.config(state=tk.DISABLED)
#         self.btn_stop.config(state=tk.NORMAL)
#         self.var_status.set(f"📷 Camera started - {DEFAULT_OFFICE}")
#         threading.Thread(target=self._capture_loop, daemon=True).start()

#     def stop_camera(self):
#         self.running = False
#         self.btn_start.config(state=tk.NORMAL)
#         self.btn_stop.config(state=tk.DISABLED)
#         if self.cap:
#             self.cap.release()
#             self.cap = None
#         try:
#             self.video_label.config(image="")
#             self.video_label.image = ""
#         except:
#             pass
#         self.var_status.set(f"⏸️ Camera stopped - {DEFAULT_OFFICE}")

#     def _enhanced_qr_detection(self, frame):
#         detection_methods = []
#         try:
#             data1, points1, _ = self.detector.detectAndDecode(frame)
#             if data1 and data1.strip():
#                 detection_methods.append(("Standard Color", data1.strip(), points1))
#         except:
#             pass
#         try:
#             gray = cv2.cvtColor(frame, cv2.COLOR_BGR2GRAY)
#             enhanced = cv2.equalizeHist(gray)
#             data2, points2, _ = self.detector.detectAndDecode(enhanced)
#             if data2 and data2.strip():
#                 detection_methods.append(("Grayscale Enhanced", data2.strip(), points2))
#         except:
#             pass
#         if detection_methods:
#             method_name, data, points = detection_methods[0]
#             return data, points, method_name
#         return None, None, None

#     def _extract_student_id(self, qr_data):
#         if not qr_data: 
#             return None
#         if qr_data.startswith('CSU-') or qr_data.replace('-', '').replace('_', '').isalnum():
#             return qr_data.strip()
#         if qr_data.startswith('{') and qr_data.endswith('}'):
#             try:
#                 data = json.loads(qr_data)
#                 return data.get('student_id') or data.get('id') or data.get('studentId')
#             except:
#                 pass
#         return qr_data

#     def _extract_office_from_qr(self, qr_data):
#         if not qr_data: 
#             return DEFAULT_OFFICE
#         if qr_data.startswith('{') and qr_data.endswith('}'):
#             try:
#                 data = json.loads(qr_data)
#                 office = data.get('office') or data.get('location')
#                 if office: 
#                     return office.strip()
#             except:
#                 pass
#         return DEFAULT_OFFICE

#     def _validate_office_location(self, student_id, qr_office):
#         try:
#             connection = get_mysql_connection()
#             if not connection:
#                 return False, "Database connection failed"
#             cursor = connection.cursor()
#             cursor.execute(
#                 """
#                 SELECT assigned_office
#                 FROM ojt_infomation
#                 WHERE student_id = %s
#                 ORDER BY register_at DESC, updated_at DESC, created_at DESC
#                 LIMIT 1
#                 """,
#                 (student_id,)
#             )
#             result = cursor.fetchone()
#             cursor.close()
#             connection.close()
#             if not result or not result[0]:
#                 return False, f"Student ID '{student_id}' not found or no assigned office. Please register first."
#             assigned_office = result[0]
#             assigned_clean = assigned_office.strip().lower()
#             qr_clean = qr_office.strip().lower()
#             if qr_clean == assigned_clean:
#                 return True, f"✅ Valid office: {assigned_office}"
#             else:
#                 return False, f"❌ INVALID OFFICE!\n\nAssigned to: {assigned_office}\nScanning from: {qr_office}"
#         except Exception as e:
#             return False, f"Validation error: {str(e)}"

#     def _capture_loop(self):
#         display_width, display_height = 640, 480
#         while self.running and self.cap and self.cap.isOpened():
#             try:
#                 ret, frame = self.cap.read()
#                 if not ret or frame is None:
#                     time.sleep(0.1)
#                     continue
#                 frame = cv2.flip(frame, 1)
#                 display_frame = frame.copy()
#                 current_time = time.time()
#                 detected_data, detected_points, method_name = self._enhanced_qr_detection(frame)
#                 qr_detected = detected_data is not None
#                 if qr_detected:
#                     if (detected_data != self.last_detected or 
#                         current_time - self.last_detection_time > 1.5):
#                         self.last_detected = detected_data
#                         self.last_detection_time = current_time
#                         self.root.after(0, self._update_qr_data, detected_data, method_name)
#                 if detected_points is not None and len(detected_points) > 0:
#                     try:
#                         if len(detected_points.shape) == 3:
#                             pts = detected_points[0].astype(int)
#                         else:
#                             pts = detected_points.astype(int)
#                         for i in range(len(pts)):
#                             pt1 = tuple(pts[i])
#                             pt2 = tuple(pts[(i+1) % len(pts)])
#                             cv2.line(display_frame, pt1, pt2, (0, 255, 0), 3)
#                         for pt in pts:
#                             cv2.circle(display_frame, tuple(pt), 8, (255, 0, 0), -1)
#                         cv2.putText(display_frame, "QR DETECTED", (10, 30), 
#                                    cv2.FONT_HERSHEY_SIMPLEX, 1, (0, 255, 0), 2)
#                     except:
#                         pass
#                 height, width = display_frame.shape[:2]
#                 center_x, center_y = width // 2, height // 2
#                 box_size = 200
#                 cv2.rectangle(display_frame, 
#                             (center_x - box_size, center_y - box_size),
#                             (center_x + box_size, center_y + box_size),
#                             (255, 255, 255), 2)
#                 cv2.putText(display_frame, f"Scanning for {DEFAULT_OFFICE}", 
#                            (10, height - 20), cv2.FONT_HERSHEY_SIMPLEX, 0.7, (255, 255, 255), 2)
#                 img = cv2.cvtColor(display_frame, cv2.COLOR_BGR2RGB)
#                 img = Image.fromarray(img)
#                 img = img.resize((display_width, display_height), Image.Resampling.LANCZOS)
#                 imgtk = ImageTk.PhotoImage(image=img)
#                 self.root.after(0, self._update_video_display, imgtk)
#                 time.sleep(0.033)
#             except Exception as e:
#                 print(f"Capture loop error: {e}")
#                 time.sleep(0.1)
    
#     def _update_video_display(self, imgtk):
#         try:
#             self.video_label.imgtk = imgtk
#             self.video_label.configure(image=imgtk)
#         except:
#             pass

#     def _update_qr_data(self, data, method_name="Unknown"):
#         try:
#             student_id = self._extract_student_id(data)
#             if not student_id:
#                 self.var_status.set("⚠️ No valid Student ID found in QR code")
#                 for field in self.fields.values():
#                     field.set("")
#                 return
#             qr_office = self._extract_office_from_qr(data)
#             is_valid_office, validation_msg = self._validate_office_location(student_id, qr_office)
#             self.fields["student_id"].set(student_id)
#             self.lookup_student_attendance(student_id)
#             if is_valid_office:
#                 status_msg = f"📱 Student ID: {student_id} ({method_name}) - {validation_msg}"
#                 self.var_status.set(status_msg)
#                 current_status = self.fields["status"].get()
#                 if current_status == "Not checked in today":
#                     self.btn_check_in.config(state=tk.NORMAL)
#                     self.btn_check_out.config(state=tk.DISABLED)
#                 elif current_status == "IN":
#                     self.btn_check_in.config(state=tk.DISABLED)
#                     self.btn_check_out.config(state=tk.NORMAL)
#                 else:
#                     self.btn_check_in.config(state=tk.DISABLED)
#                     self.btn_check_out.config(state=tk.DISABLED)
#             else:
#                 self.var_status.set(f"❌ INVALID OFFICE: {student_id}")
#                 messagebox.showerror("Invalid Office Location", validation_msg)
#                 self.btn_check_in.config(state=tk.DISABLED)
#                 self.btn_check_out.config(state=tk.DISABLED)
#         except Exception as e:
#             error_msg = f"Error processing QR data: {str(e)}"
#             self.var_status.set(error_msg)
#             messagebox.showerror("QR Processing Error", error_msg)

#     def lookup_student_attendance(self, student_id):
#         try:
#             connection = get_mysql_connection()
#             if not connection: 
#                 return
#             profile = get_student_profile(student_id)
#             cursor = connection.cursor()
#             if not profile:
#                 for k in self.fields:
#                     self.fields[k].set("")
#                 self.fields["status"].set("Student not registered")
#                 self.btn_check_in.config(state=tk.DISABLED)
#                 self.btn_check_out.config(state=tk.DISABLED)
#                 cursor.close(); connection.close()
#                 return
#             self.fields["student_id"].set(profile['student_id'])
#             self.fields["name"].set(profile['name'])
#             self.fields["course"].set(profile['course'] or "")
#             self.fields["year_level"].set(profile['year_level'] or "")
#             self.fields["office"].set(profile['assigned_office'] or "")
#             today = get_philippine_time().date()
#             cursor.execute(
#                 """
#                 SELECT time_in, time_out
#                 FROM attendance
#                 WHERE student_id = %s AND date = %s
#                 LIMIT 1
#                 """,
#                 (student_id, today)
#             )
#             attendance = cursor.fetchone()
#             if attendance:
#                 time_in, time_out = attendance
#                 if time_in and not time_out:
#                     self.fields["status"].set("IN")
#                     self.fields["last_action"].set(f"Checked IN at {time_in.strftime('%H:%M:%S')}")
#                     self.btn_check_in.config(state=tk.DISABLED)
#                     self.btn_check_out.config(state=tk.NORMAL)
#                 elif time_in and time_out:
#                     self.fields["status"].set("OUT")
#                     self.fields["last_action"].set(f"Checked OUT at {time_out.strftime('%H:%M:%S')}")
#                     self.btn_check_in.config(state=tk.DISABLED)
#                     self.btn_check_out.config(state=tk.DISABLED)
#             else:
#                 self.fields["status"].set("Not checked in today")
#                 self.fields["last_action"].set("No attendance record")
#                 self.btn_check_in.config(state=tk.NORMAL)
#                 self.btn_check_out.config(state=tk.DISABLED)
#             cursor.close()
#             connection.close()
#         except Exception as e:
#             self.var_status.set(f"Error looking up attendance: {str(e)}")
#             self.btn_check_in.config(state=tk.DISABLED)
#             self.btn_check_out.config(state=tk.DISABLED)

#     def check_in_student(self):
#         student_id = self.fields["student_id"].get()
#         if not student_id:
#             messagebox.showwarning("No Student", "No student selected for check-in.")
#             return
#         try:
#             connection = get_mysql_connection()
#             if not connection:
#                 messagebox.showerror("Database Error", "Cannot connect to MySQL database.")
#                 return
#             cursor = connection.cursor()
#             profile = get_student_profile(student_id)
#             if not profile or not profile.get('ojt_id'):
#                 messagebox.showerror("Registration Error", "No OJT assignment found for this student. Please register in the web app.")
#                 cursor.close(); connection.close()
#                 return
#             today = get_philippine_time().date()
#             cursor.execute(
#                 """
#                 SELECT time_out FROM attendance
#                 WHERE student_id = %s AND date = %s AND time_in IS NOT NULL
#                 LIMIT 1
#                 """,
#                 (student_id, today)
#             )
#             existing_record = cursor.fetchone()
#             if existing_record:
#                 time_out = existing_record[0]
#                 if time_out is None:
#                     messagebox.showwarning("Already Checked In", 
#                         "Student has already checked in today.")
#                     cursor.close()
#                     connection.close()
#                     return
#                 else:
#                     messagebox.showwarning("Already Completed", 
#                         "Student has already completed attendance for today.")
#                     cursor.close()
#                     connection.close()
#                     return
#             office = profile.get('assigned_office') or DEFAULT_OFFICE
#             now = get_philippine_time()
#             # Compute ojt_status similar to Laravel model boot logic
#             nine_am = datetime.strptime(f"{today} 09:00:00", "%Y-%m-%d %H:%M:%S").replace(tzinfo=PH_TZ)
#             ojt_status = 'Late' if now > nine_am else 'Present'
#             cursor.execute(
#                 """
#                 INSERT INTO attendance (student_id, date, time_in, ojt_status, assigned_office, ojt_id, created_at, updated_at)
#                 VALUES (%s, %s, %s, %s, %s, %s, %s, %s)
#                 """,
#                 (student_id, today, now, ojt_status, office, profile.get('ojt_id'), now, now)
#             )
#             connection.commit()
#             cursor.close()
#             connection.close()
#             messagebox.showinfo("✅ Check In Successful", 
#                 f"Student checked in at {format_philippine_time(now)}\n\n" +
#                 f"Student: {self.fields['name'].get()}\n" +
#                 f"Office: {office}")
#             self.var_status.set(f"✅ Checked IN: {self.fields['name'].get()}")
#             self.lookup_student_attendance(student_id)
#         except Error as e:
#             messagebox.showerror("MySQL Error", f"Failed to check in:\n\n{e}")
#         except Exception as e:
#             messagebox.showerror("Error", f"Unexpected error:\n\n{e}")

#     def open_registration(self):
#         try:
#             webbrowser.open(WEB_REGISTRATION_URL)
#             self.var_status.set("Opened registration page in your browser.")
#         except Exception as e:
#             messagebox.showerror("Open Registration Failed", str(e))

#     def check_out_student(self):
#         student_id = self.fields["student_id"].get()
#         if not student_id:
#             messagebox.showwarning("No Student", "No student selected for check-out.")
#             return
#         try:
#             connection = get_mysql_connection()
#             if not connection:
#                 messagebox.showerror("Database Error", "Cannot connect to MySQL database.")
#                 return
#             cursor = connection.cursor()
#             today = get_philippine_time().date()
#             cursor.execute(
#                 """
#                 SELECT time_in FROM attendance
#                 WHERE student_id = %s AND date = %s AND time_in IS NOT NULL AND time_out IS NULL
#                 LIMIT 1
#                 """,
#                 (student_id, today)
#             )
#             record = cursor.fetchone()
#             if not record:
#                 messagebox.showwarning("Not Checked In", 
#                     "Student has not checked in today or has already checked out.")
#                 cursor.close()
#                 connection.close()
#                 return
#             now = get_philippine_time()
#             cursor.execute(
#                 """
#                 UPDATE attendance
#                 SET time_out = %s, updated_at = %s
#                 WHERE student_id = %s AND date = %s AND time_out IS NULL
#                 """,
#                 (now, now, student_id, today)
#             )
#             connection.commit()
#             cursor.close()
#             connection.close()
#             messagebox.showinfo("✅ Check Out Successful", 
#                 f"Student checked out at {format_philippine_time(now)}\n\n" +
#                 f"Student: {self.fields['name'].get()}")
#             self.var_status.set(f"✅ Checked OUT: {self.fields['name'].get()}")
#             self.lookup_student_attendance(student_id)
#         except Error as e:
#             messagebox.showerror("MySQL Error", f"Failed to check out:\n\n{e}")
#         except Exception as e:
#             messagebox.showerror("Error", f"Unexpected error:\n\n{e}")

#     def on_close(self):
#         try:
#             self.stop_camera()
#             time.sleep(0.1)
#         except:
#             pass
#         finally:
#             self.root.destroy()

# # =============================================================================
# # APPLICATION STARTUP
# # =============================================================================
# if __name__ == "__main__":
#     root = tk.Tk()
#     app = QRApp(root)
#     root.protocol("WM_DELETE_WINDOW", app.on_close)
#     root.mainloop()
# ================================================================================
# ENHANCED OJT RECALL SYSTEM WITH COMPREHENSIVE OFFICE VALIDATION
# =================================================================================

import os
import time
import json
import shutil
import threading
from datetime import datetime
import re

import cv2
import numpy as np
import pytz
import tkinter as tk
from tkinter import ttk, messagebox, scrolledtext
from PIL import Image, ImageTk
import mysql.connector
from mysql.connector import Error
import webbrowser

# =============================================================================
# DYNAMIC CONFIGURATION LOADER
# =============================================================================

def load_office_configuration():
    """Load office configuration with role-based permissions from office_config.json"""
    config_file = "office_config.json"
    try:
        if os.path.exists(config_file):
            with open(config_file, 'r') as f:
                config = json.load(f)
                office = config.get('office', 'MIS Office')
                laptop_id = config.get('laptop_id', 'LAPTOP-001')
                user_role = config.get('user_role', 'supervisor')
                user_name = config.get('user_name', 'Unknown User')
                permissions = config.get('permissions', {})
                print(f"✅ Loaded configuration: Office={office}, User={user_name}, Role={user_role}")
                return office, laptop_id, user_role, user_name, permissions
        else:
            print("⚠️ No office_config.json found. Creating default supervisor configuration...")
            default_config = {
                "office": "MIS Office",
                "laptop_id": "LAPTOP-MIS-001",
                "description": "Default MIS Office configuration. Change this file to set your office.",
                "user_role": "supervisor",
                "user_name": "MIS Supervisor",
                "permissions": {
                    "can_view_attendance": True,
                    "can_check_in_students": True,
                    "can_check_out_students": True,
                    "can_view_unauthorized_logs": False,
                    "can_clear_logs": False,
                    "can_register_students": False,
                    "can_modify_attendance": False,
                    "can_view_all_offices": False
                },
                "web_registration_url": "http://127.0.0.1/ngipa/resources/views/auth/register"
            }
            with open(config_file, 'w') as f:
                json.dump(default_config, f, indent=2)
            print(f"📁 Created default config file: {config_file}")
            return (default_config['office'], default_config['laptop_id'], 
                   default_config['user_role'], default_config['user_name'], 
                   default_config['permissions'])
    except Exception as e:
        print(f"❌ Error loading office configuration: {e}")
        return "MIS Office", "LAPTOP-DEFAULT-001", "supervisor", "Unknown User", {}

def get_web_registration_url():
    """Read web registration URL from office_config.json with a safe default."""
    config_file = "office_config.json"
    try:
        if os.path.exists(config_file):
            with open(config_file, 'r') as f:
                config = json.load(f)
                url = config.get('web_registration_url')
                if url and isinstance(url, str) and url.strip():
                    return url.strip()
    except Exception as e:
        print(f"⚠️ Could not read web_registration_url: {e}")
    return "http://127.0.0.1/ngipa"

DEFAULT_OFFICE, LAPTOP_ID, USER_ROLE, USER_NAME, USER_PERMISSIONS = load_office_configuration()
WEB_REGISTRATION_URL = get_web_registration_url()

# =============================================================================
# CONFIG SECTION
# =============================================================================

SERVER_HOST = '127.0.0.1'

DB_CONFIG = {
    'host': SERVER_HOST,
    'user': 'root',
    'password': '',
    'database': 'nextgen',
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
        
        # Create unauthorized_scan_log table for tracking
        cursor.execute("""
            CREATE TABLE IF NOT EXISTS unauthorized_scan_log (
                id INT AUTO_INCREMENT PRIMARY KEY,
                student_id VARCHAR(50) NOT NULL,
                assigned_office VARCHAR(100),
                attempted_office VARCHAR(100),
                laptop_id VARCHAR(100),
                scan_timestamp DATETIME NOT NULL,
                student_name VARCHAR(255),
                INDEX idx_student (student_id),
                INDEX idx_timestamp (scan_timestamp)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        """)
        
        required = ['personal_information', 'school_information', 'ojt_infomation', 'attendance']
        cursor.execute("SHOW TABLES")
        existing = {row[0] for row in cursor.fetchall()}
        missing = [t for t in required if t not in existing]
        if missing:
            raise Error(f"Missing required tables: {', '.join(missing)}. Run Laravel migrations.")
        connection.commit()
        cursor.close()
        connection.close()
        print("✅ Database ready. Laravel tables detected.")
    except Error as e:
        print(f"❌ Error setting up database: {e}")
        messagebox.showerror("Database Error", f"Failed to setup MySQL database: {e}")

def get_student_profile(student_id):
    """Return dict: student_id, name, course, year_level, assigned_office, ojt_id"""
    try:
        conn = get_mysql_connection()
        if not conn:
            return None
        cur = conn.cursor(dictionary=True)
        cur.execute(
            """
            SELECT pi.student_id, pi.fname, pi.lname
            FROM personal_information pi
            WHERE pi.student_id = %s
            LIMIT 1
            """,
            (student_id,)
        )
        pi = cur.fetchone()
        if not pi:
            cur.close(); conn.close();
            return None
        cur.execute(
            """
            SELECT si.course, si.year_level
            FROM school_information si
            WHERE si.student_id = %s
            ORDER BY si.updated_at DESC, si.created_at DESC
            LIMIT 1
            """,
            (student_id,)
        )
        si = cur.fetchone() or {}
        cur.execute(
            """
            SELECT oi.ojt_id, oi.assigned_office
            FROM ojt_infomation oi
            WHERE oi.student_id = %s
            ORDER BY oi.register_at DESC, oi.updated_at DESC, oi.created_at DESC
            LIMIT 1
            """,
            (student_id,)
        )
        oi = cur.fetchone() or {}
        cur.close(); conn.close()
        name = f"{(pi.get('fname') or '').strip()} {(pi.get('lname') or '').strip()}".strip()
        return {
            'student_id': pi['student_id'],
            'name': name,
            'course': si.get('course') if si else '',
            'year_level': si.get('year_level') if si else '',
            'assigned_office': oi.get('assigned_office') if oi else '',
            'ojt_id': oi.get('ojt_id') if oi else None,
        }
    except Exception:
        return None

def log_unauthorized_scan(student_id, assigned_office, attempted_office, laptop_id, student_name):
    """Log unauthorized office scan attempts"""
    try:
        conn = get_mysql_connection()
        if not conn:
            return
        cursor = conn.cursor()
        now = get_philippine_time()
        cursor.execute(
            """
            INSERT INTO unauthorized_scan_log 
            (student_id, assigned_office, attempted_office, laptop_id, scan_timestamp, student_name)
            VALUES (%s, %s, %s, %s, %s, %s)
            """,
            (student_id, assigned_office, attempted_office, laptop_id, now, student_name)
        )
        conn.commit()
        cursor.close()
        conn.close()
        print(f"📝 Logged unauthorized scan: {student_id} tried {attempted_office}, assigned to {assigned_office}")
    except Exception as e:
        print(f"Error logging unauthorized scan: {e}")

# =============================================================================
# MAIN APPLICATION CLASS
# =============================================================================

class QRApp:
    def __init__(self, root):
        self.root = root
        self.root.title(f"Enhanced OJT System — {DEFAULT_OFFICE} — Registration & Attendance")
        self.root.geometry("1500x850")
        self.cap = None
        self.running = False
        self.last_detected = ""
        self.detector = cv2.QRCodeDetector()
        self.last_detection_time = 0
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
        
        # Office indicator at top
        office_frame = ttk.Frame(left)
        office_frame.pack(fill=tk.X, pady=(0,10))
        
        ttk.Label(office_frame, text="📍 Current Location:", font=("Arial", 12, "bold")).pack(side=tk.LEFT, padx=5)
        ttk.Label(office_frame, text=DEFAULT_OFFICE, font=("Arial", 14, "bold"), foreground="blue").pack(side=tk.LEFT, padx=5)
        ttk.Label(office_frame, text=f"({LAPTOP_ID})", font=("Arial", 10)).pack(side=tk.LEFT, padx=5)
        
        self.video_label = ttk.Label(left)
        self.video_label.pack(fill=tk.BOTH, expand=True)
        
        controls = ttk.Frame(left)
        controls.pack(fill=tk.X, pady=8)
        
        self.btn_start = ttk.Button(controls, text="▶ Start Camera", command=self.start_camera)
        self.btn_start.pack(side=tk.LEFT, padx=4)
        
        self.btn_stop = ttk.Button(controls, text="⏸ Stop Camera", command=self.stop_camera, state=tk.DISABLED)
        self.btn_stop.pack(side=tk.LEFT, padx=4)
        
        self.btn_view_logs = ttk.Button(controls, text="📋 View Unauthorized Scans", command=self.view_unauthorized_logs)
        self.btn_view_logs.pack(side=tk.LEFT, padx=4)
        
        right = ttk.Frame(container, width=650)
        right.pack(side=tk.RIGHT, fill=tk.BOTH, expand=True)
        right.pack_propagate(False)
        
        self.tabs = ttk.Notebook(right)
        self.tabs.pack(fill=tk.BOTH, expand=True)
        
        self._create_attendance_tab()
        
        self.var_status = tk.StringVar(value=f"Ready - {DEFAULT_OFFICE} ({LAPTOP_ID})")
        status = ttk.Label(self.root, textvariable=self.var_status, anchor="w", relief=tk.SUNKEN)
        status.pack(fill=tk.X, side=tk.BOTTOM)

    def _create_attendance_tab(self):
        self.tab_attendance = ttk.Frame(self.tabs)
        self.tabs.add(self.tab_attendance, text="Attendance Scanner")
        
        # Office Assignment Warning Frame
        warning_frame = ttk.LabelFrame(self.tab_attendance, text="⚠️ OFFICE ASSIGNMENT POLICY", padding=10)
        warning_frame.pack(fill=tk.X, padx=10, pady=(10,5))
        
        policy_text = f"""
🔒 STRICT OFFICE VALIDATION ACTIVE
• Students can ONLY scan at their assigned office
• Each student is assigned to ONE office only
• Unauthorized scans are logged and reported
• Current scanning location: {DEFAULT_OFFICE}
        """
        ttk.Label(warning_frame, text=policy_text, font=("Arial", 9), justify=tk.LEFT, foreground="darkred").pack()
        
        frm_att = ttk.LabelFrame(self.tab_attendance, text=f"Student Information & Attendance", padding=10)
        frm_att.pack(fill=tk.BOTH, expand=True, padx=10, pady=5)
        
        self.fields = {
            "student_id": tk.StringVar(),
            "name": tk.StringVar(),
            "course": tk.StringVar(),
            "year_level": tk.StringVar(),
            "office": tk.StringVar(),
            "status": tk.StringVar(),
            "last_action": tk.StringVar(),
            "validation_status": tk.StringVar(),
        }
        
        row = 1
        for label, var in [
            ("Student ID:", "student_id"),
            ("Name:", "name"),
            ("Course:", "course"),
            ("Year Level:", "year_level"),
        ]:
            ttk.Label(frm_att, text=label, font=("Arial", 10)).grid(row=row, column=0, sticky="w", pady=4)
            ttk.Entry(frm_att, textvariable=self.fields[var], width=50, state="readonly", 
                     font=("Arial", 10)).grid(row=row, column=1, sticky="ew", pady=4, padx=5)
            row += 1
        
        # Assigned Office with color coding
        ttk.Label(frm_att, text="Assigned Office:", font=("Arial", 10, "bold")).grid(row=row, column=0, sticky="w", pady=4)
        self.office_entry = ttk.Entry(frm_att, textvariable=self.fields["office"], width=50, state="readonly", 
                                      font=("Arial", 11, "bold"))
        self.office_entry.grid(row=row, column=1, sticky="ew", pady=4, padx=5)
        row += 1
        
        # Validation Status with color
        ttk.Label(frm_att, text="Office Validation:", font=("Arial", 10, "bold")).grid(row=row, column=0, sticky="w", pady=4)
        self.validation_entry = ttk.Entry(frm_att, textvariable=self.fields["validation_status"], width=50, 
                                          state="readonly", font=("Arial", 10, "bold"))
        self.validation_entry.grid(row=row, column=1, sticky="ew", pady=4, padx=5)
        row += 1
        
        ttk.Separator(frm_att, orient=tk.HORIZONTAL).grid(row=row, column=0, columnspan=2, sticky="ew", pady=10)
        row += 1
        
        for label, var in [
            ("Current Status:", "status"),
            ("Last Action:", "last_action"),
        ]:
            ttk.Label(frm_att, text=label, font=("Arial", 10)).grid(row=row, column=0, sticky="w", pady=4)
            ttk.Entry(frm_att, textvariable=self.fields[var], width=50, state="readonly", 
                     font=("Arial", 10)).grid(row=row, column=1, sticky="ew", pady=4, padx=5)
            row += 1
        
        frm_att.columnconfigure(1, weight=1)
        
        # Buttons
        btn_frame = ttk.Frame(frm_att)
        btn_frame.grid(row=row, column=0, columnspan=2, pady=15)
        
        self.btn_check_in = ttk.Button(btn_frame, text="✅ Check IN", command=self.check_in_student, 
                                       state=tk.DISABLED, width=20)
        self.btn_check_in.pack(side=tk.LEFT, padx=5)
        
        self.btn_check_out = ttk.Button(btn_frame, text="🚪 Check OUT", command=self.check_out_student, 
                                        state=tk.DISABLED, width=20)
        self.btn_check_out.pack(side=tk.LEFT, padx=5)
        
        self.btn_register = ttk.Button(btn_frame, text="📝 Register Student (Web)", 
                                       command=self.open_registration, width=25)
        self.btn_register.pack(side=tk.LEFT, padx=5)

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
            messagebox.showerror("Camera Error", "Cannot open camera. Please check your camera connection.")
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
        self.var_status.set(f"📷 Camera started - Scanning for {DEFAULT_OFFICE}")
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
        self.var_status.set(f"⏸️ Camera stopped - {DEFAULT_OFFICE}")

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
        if not qr_data: 
            return None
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
        if not qr_data: 
            return DEFAULT_OFFICE
        if qr_data.startswith('{') and qr_data.endswith('}'):
            try:
                data = json.loads(qr_data)
                office = data.get('office') or data.get('location')
                if office: 
                    return office.strip()
            except:
                pass
        return DEFAULT_OFFICE

    def _validate_office_location(self, student_id, qr_office):
        """Enhanced validation with detailed feedback"""
        try:
            connection = get_mysql_connection()
            if not connection:
                return False, "❌ DATABASE CONNECTION FAILED", None, None
            cursor = connection.cursor()
            cursor.execute(
                """
                SELECT oi.assigned_office, pi.fname, pi.lname
                FROM ojt_infomation oi
                JOIN personal_information pi ON oi.student_id = pi.student_id
                WHERE oi.student_id = %s
                ORDER BY oi.register_at DESC, oi.updated_at DESC, oi.created_at DESC
                LIMIT 1
                """,
                (student_id,)
            )
            result = cursor.fetchone()
            cursor.close()
            connection.close()
            
            if not result or not result[0]:
                return False, f"❌ STUDENT NOT REGISTERED\n\nStudent ID: {student_id}\nNo office assignment found.", None, None
            
            assigned_office = result[0]
            student_name = f"{result[1]} {result[2]}" if result[1] and result[2] else "Unknown"
            assigned_clean = assigned_office.strip().lower()
            qr_clean = qr_office.strip().lower()
            
            if qr_clean == assigned_clean:
                return True, f"✅ VALID - Authorized for {assigned_office}", assigned_office, student_name
            else:
                # Log unauthorized attempt
                log_unauthorized_scan(student_id, assigned_office, qr_office, LAPTOP_ID, student_name)
                
                error_msg = f"""
❌ UNAUTHORIZED OFFICE ACCESS DENIED

Student: {student_name}
Student ID: {student_id}

✓ Assigned Office: {assigned_office}
✗ Attempted Location: {qr_office}

⚠️ This incident has been logged.
Please go to your assigned office to scan.
                """
                return False, error_msg.strip(), assigned_office, student_name
        except Exception as e:
            return False, f"❌ VALIDATION ERROR: {str(e)}", None, None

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
                        current_time - self.last_detection_time > 2.0):
                        self.last_detected = detected_data
                        self.last_detection_time = current_time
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
                
                # Display office name on camera
                cv2.putText(display_frame, f"Location: {DEFAULT_OFFICE}", 
                           (10, height - 50), cv2.FONT_HERSHEY_SIMPLEX, 0.7, (255, 255, 0), 2)
                cv2.putText(display_frame, "Place QR code in center box", 
                           (10, height - 20), cv2.FONT_HERSHEY_SIMPLEX, 0.6, (255, 255, 255), 2)
                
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
                self.var_status.set("⚠️ No valid Student ID found in QR code")
                for field in self.fields.values():
                    field.set("")
                return
            
            qr_office = self._extract_office_from_qr(data)
            is_valid_office, validation_msg, assigned_office, student_name = self._validate_office_location(student_id, qr_office)
            
            self.fields["student_id"].set(student_id)
            self.lookup_student_attendance(student_id)
            
            # Update validation status field
            if is_valid_office:
                self.fields["validation_status"].set(f"✅ AUTHORIZED - {assigned_office}")
                self.validation_entry.config(foreground="green")
            else:
                self.fields["validation_status"].set("❌ UNAUTHORIZED ACCESS")
                self.validation_entry.config(foreground="red")
            
            if is_valid_office:
                status_msg = f"✅ Valid scan: {student_name} ({student_id}) - {method_name}"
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
                self.var_status.set(f"❌ UNAUTHORIZED: {student_id} - Logged and denied")
                messagebox.showerror("⛔ UNAUTHORIZED OFFICE ACCESS", validation_msg)
                self.btn_check_in.config(state=tk.DISABLED)
                self.btn_check_out.config(state=tk.DISABLED)
        except Exception as e:
            error_msg = f"Error processing QR data: {str(e)}"
            self.var_status.set(error_msg)
            messagebox.showerror("QR Processing Error", error_msg)

    def lookup_student_attendance(self, student_id):
        try:
            connection = get_mysql_connection()
            if not connection: 
                return
            profile = get_student_profile(student_id)
            cursor = connection.cursor()
            
            if not profile:
                for k in self.fields:
                    self.fields[k].set("")
                self.fields["status"].set("Student not registered")
                self.fields["validation_status"].set("❌ NOT REGISTERED")
                self.validation_entry.config(foreground="red")
                self.btn_check_in.config(state=tk.DISABLED)
                self.btn_check_out.config(state=tk.DISABLED)
                cursor.close(); connection.close()
                return
            
            self.fields["student_id"].set(profile['student_id'])
            self.fields["name"].set(profile['name'])
            self.fields["course"].set(profile['course'] or "")
            self.fields["year_level"].set(profile['year_level'] or "")
            self.fields["office"].set(profile['assigned_office'] or "")
            
            today = get_philippine_time().date()
            cursor.execute(
                """
                SELECT time_in, time_out
                FROM attendance
                WHERE student_id = %s AND date = %s
                LIMIT 1
                """,
                (student_id, today)
            )
            attendance = cursor.fetchone()
            if attendance:
                time_in, time_out = attendance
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
            profile = get_student_profile(student_id)
            if not profile or not profile.get('ojt_id'):
                messagebox.showerror("Registration Error", "No OJT assignment found for this student. Please register in the web app.")
                cursor.close(); connection.close()
                return
            today = get_philippine_time().date()
            cursor.execute(
                """
                SELECT time_out FROM attendance
                WHERE student_id = %s AND date = %s AND time_in IS NOT NULL
                LIMIT 1
                """,
                (student_id, today)
            )
            existing_record = cursor.fetchone()
            if existing_record:
                time_out = existing_record[0]
                if time_out is None:
                    messagebox.showwarning("Already Checked In", 
                        "Student has already checked in today.")
                    cursor.close()
                    connection.close()
                    return
                else:
                    messagebox.showwarning("Already Completed", 
                        "Student has already completed attendance for today.")
                    cursor.close()
                    connection.close()
                    return
            # Get the next available attend_id since it's not AUTO_INCREMENT
            cursor.execute("SELECT COALESCE(MAX(attend_id), 0) + 1 FROM attendance")
            next_attend_id = cursor.fetchone()[0]
            
            office = profile.get('assigned_office') or DEFAULT_OFFICE
            now = get_philippine_time()
            nine_am = datetime.strptime(f"{today} 09:00:00", "%Y-%m-%d %H:%M:%S").replace(tzinfo=PH_TZ)
            ojt_status = 'Late' if now > nine_am else 'Present'
            cursor.execute(
                """
                INSERT INTO attendance (attend_id, student_id, date, time_in, ojt_status, assigned_office, ojt_id, created_at, updated_at)
                VALUES (%s, %s, %s, %s, %s, %s, %s, %s, %s)
                """,
                (next_attend_id, student_id, today, now, ojt_status, office, profile.get('ojt_id'), now, now)
            )
            connection.commit()
            cursor.close()
            connection.close()
            messagebox.showinfo("✅ Check In Successful", 
                f"Student checked in at {format_philippine_time(now)}\n\n" +
                f"Student: {self.fields['name'].get()}\n" +
                f"Office: {office}\n" +
                f"Status: {ojt_status}")
            self.var_status.set(f"✅ Checked IN: {self.fields['name'].get()}")
            self.lookup_student_attendance(student_id)
        except Error as e:
            messagebox.showerror("MySQL Error", f"Failed to check in:\n\n{e}")
        except Exception as e:
            messagebox.showerror("Error", f"Unexpected error:\n\n{e}")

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
            cursor.execute(
                """
                SELECT time_in FROM attendance
                WHERE student_id = %s AND date = %s AND time_in IS NOT NULL AND time_out IS NULL
                LIMIT 1
                """,
                (student_id, today)
            )
            record = cursor.fetchone()
            if not record:
                messagebox.showwarning("Not Checked In", 
                    "Student has not checked in today or has already checked out.")
                cursor.close()
                connection.close()
                return
            now = get_philippine_time()
            cursor.execute(
                """
                UPDATE attendance
                SET time_out = %s, updated_at = %s
                WHERE student_id = %s AND date = %s AND time_out IS NULL
                """,
                (now, now, student_id, today)
            )
            connection.commit()
            cursor.close()
            connection.close()
            messagebox.showinfo("✅ Check Out Successful", 
                f"Student checked out at {format_philippine_time(now)}\n\n" +
                f"Student: {self.fields['name'].get()}")
            self.var_status.set(f"✅ Checked OUT: {self.fields['name'].get()}")
            self.lookup_student_attendance(student_id)
        except Error as e:
            messagebox.showerror("MySQL Error", f"Failed to check out:\n\n{e}")
        except Exception as e:
            messagebox.showerror("Error", f"Unexpected error:\n\n{e}")

    def open_registration(self):
        try:
            webbrowser.open(WEB_REGISTRATION_URL)
            self.var_status.set("Opened registration page in your browser.")
        except Exception as e:
            messagebox.showerror("Open Registration Failed", str(e))

    def view_unauthorized_logs(self):
        """Display unauthorized scan attempts"""
        log_window = tk.Toplevel(self.root)
        log_window.title("📋 Unauthorized Scan Log")
        log_window.geometry("1000x600")
        
        # Header frame
        header_frame = ttk.Frame(log_window, padding=10)
        header_frame.pack(fill=tk.X)
        
        ttk.Label(header_frame, text="⚠️ Unauthorized Office Access Attempts", 
                 font=("Arial", 14, "bold")).pack(side=tk.LEFT)
        
        ttk.Button(header_frame, text="🔄 Refresh", 
                  command=lambda: self._refresh_log_data(tree)).pack(side=tk.RIGHT, padx=5)
        
        ttk.Button(header_frame, text="🗑️ Clear All Logs", 
                  command=lambda: self._clear_all_logs(tree)).pack(side=tk.RIGHT, padx=5)
        
        # Treeview frame
        tree_frame = ttk.Frame(log_window, padding=10)
        tree_frame.pack(fill=tk.BOTH, expand=True)
        
        # Scrollbars
        vsb = ttk.Scrollbar(tree_frame, orient="vertical")
        hsb = ttk.Scrollbar(tree_frame, orient="horizontal")
        
        # Treeview
        columns = ("ID", "Student ID", "Student Name", "Assigned Office", "Attempted Office", "Laptop", "Timestamp")
        tree = ttk.Treeview(tree_frame, columns=columns, show="headings", 
                           yscrollcommand=vsb.set, xscrollcommand=hsb.set)
        
        vsb.config(command=tree.yview)
        hsb.config(command=tree.xview)
        
        # Column configuration
        tree.heading("ID", text="ID")
        tree.heading("Student ID", text="Student ID")
        tree.heading("Student Name", text="Student Name")
        tree.heading("Assigned Office", text="Assigned Office")
        tree.heading("Attempted Office", text="Attempted Office")
        tree.heading("Laptop", text="Laptop ID")
        tree.heading("Timestamp", text="Date & Time")
        
        tree.column("ID", width=50)
        tree.column("Student ID", width=100)
        tree.column("Student Name", width=150)
        tree.column("Assigned Office", width=120)
        tree.column("Attempted Office", width=120)
        tree.column("Laptop", width=120)
        tree.column("Timestamp", width=150)
        
        tree.grid(row=0, column=0, sticky="nsew")
        vsb.grid(row=0, column=1, sticky="ns")
        hsb.grid(row=1, column=0, sticky="ew")
        
        tree_frame.columnconfigure(0, weight=1)
        tree_frame.rowconfigure(0, weight=1)
        
        # Load data
        self._refresh_log_data(tree)
        
        # Stats frame
        stats_frame = ttk.LabelFrame(log_window, text="📊 Statistics", padding=10)
        stats_frame.pack(fill=tk.X, padx=10, pady=(0, 10))
        
        self.stats_label = ttk.Label(stats_frame, text="Loading statistics...", font=("Arial", 10))
        self.stats_label.pack()
        
        self._update_log_statistics()

    def _refresh_log_data(self, tree):
        """Refresh the unauthorized scan log data"""
        for item in tree.get_children():
            tree.delete(item)
        
        try:
            conn = get_mysql_connection()
            if not conn:
                return
            cursor = conn.cursor()
            cursor.execute(
                """
                SELECT id, student_id, student_name, assigned_office, attempted_office, 
                       laptop_id, scan_timestamp
                FROM unauthorized_scan_log
                ORDER BY scan_timestamp DESC
                LIMIT 500
                """
            )
            logs = cursor.fetchall()
            cursor.close()
            conn.close()
            
            for log in logs:
                tree.insert("", "end", values=log)
            
            self._update_log_statistics()
        except Exception as e:
            messagebox.showerror("Error", f"Failed to load logs: {str(e)}")

    def _clear_all_logs(self, tree):
        """Clear all unauthorized scan logs"""
        result = messagebox.askyesno(
            "Confirm Clear Logs",
            "Are you sure you want to delete ALL unauthorized scan logs?\n\nThis action cannot be undone."
        )
        if result:
            try:
                conn = get_mysql_connection()
                if not conn:
                    return
                cursor = conn.cursor()
                cursor.execute("DELETE FROM unauthorized_scan_log")
                conn.commit()
                cursor.close()
                conn.close()
                self._refresh_log_data(tree)
                messagebox.showinfo("Success", "All logs have been cleared.")
            except Exception as e:
                messagebox.showerror("Error", f"Failed to clear logs: {str(e)}")

    def _update_log_statistics(self):
        """Update statistics about unauthorized scans"""
        try:
            conn = get_mysql_connection()
            if not conn:
                return
            cursor = conn.cursor()
            
            # Total unauthorized attempts
            cursor.execute("SELECT COUNT(*) FROM unauthorized_scan_log")
            total = cursor.fetchone()[0]
            
            # Today's attempts
            today = get_philippine_time().date()
            cursor.execute("SELECT COUNT(*) FROM unauthorized_scan_log WHERE DATE(scan_timestamp) = %s", (today,))
            today_count = cursor.fetchone()[0]
            
            # Most frequent offenders
            cursor.execute("""
                SELECT student_id, student_name, COUNT(*) as attempts
                FROM unauthorized_scan_log
                GROUP BY student_id, student_name
                ORDER BY attempts DESC
                LIMIT 3
            """)
            offenders = cursor.fetchall()
            
            cursor.close()
            conn.close()
            
            stats_text = f"Total Unauthorized Attempts: {total} | Today: {today_count}"
            if offenders:
                stats_text += " | Top Offenders: " + ", ".join([f"{o[1]} ({o[2]}x)" for o in offenders])
            
            if hasattr(self, 'stats_label'):
                self.stats_label.config(text=stats_text)
        except Exception as e:
            print(f"Error updating statistics: {e}")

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