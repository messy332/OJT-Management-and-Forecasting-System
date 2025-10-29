# Fix for the attendance insertion to handle missing AUTO_INCREMENT
# Replace the problematic INSERT section in your Python code with this:

def check_in_student_fixed(self):
    """Fixed version that handles attend_id manually"""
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
        
        # Check if student already has attendance record for today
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
        
        # Get the next available attend_id
        cursor.execute("SELECT COALESCE(MAX(attend_id), 0) + 1 FROM attendance")
        next_attend_id = cursor.fetchone()[0]
        
        office = profile.get('assigned_office') or DEFAULT_OFFICE
        now = get_philippine_time()
        nine_am = datetime.strptime(f"{today} 09:00:00", "%Y-%m-%d %H:%M:%S").replace(tzinfo=PH_TZ)
        ojt_status = 'Late' if now > nine_am else 'Present'
        
        # INSERT with explicit attend_id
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