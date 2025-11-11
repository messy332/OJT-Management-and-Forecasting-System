#!/usr/bin/env python3
"""Quick test to check current time and session detection"""

from datetime import datetime, time as dt_time
import pytz

PH_TZ = pytz.timezone('Asia/Manila')

def get_philippine_time():
    return datetime.now(PH_TZ)

def get_current_session():
    """Determine if current time is AM or PM session"""
    now = get_philippine_time()
    current_time = now.time()
    
    # AM session: 7:00 AM - 12:00 PM
    am_start = dt_time(7, 0)
    am_end = dt_time(12, 0)
    
    # PM session: 12:00 PM - 6:00 PM
    pm_start = dt_time(12, 0)
    pm_end = dt_time(18, 0)
    
    print(f"Current Philippine Time: {now.strftime('%Y-%m-%d %I:%M:%S %p')}")
    print(f"Current time (24h): {current_time.strftime('%H:%M:%S')}")
    print(f"AM Session: {am_start.strftime('%H:%M')} - {am_end.strftime('%H:%M')}")
    print(f"PM Session: {pm_start.strftime('%H:%M')} - {pm_end.strftime('%H:%M')}")
    
    if am_start <= current_time < am_end:
        return "AM"
    elif pm_start <= current_time < pm_end:
        return "PM"
    else:
        return None

if __name__ == "__main__":
    session = get_current_session()
    print(f"\nCurrent Session: {session if session else 'Outside working hours'}")
    
    if session:
        print(f"✅ Buttons should be ENABLED for {session} session")
    else:
        print("❌ Buttons should be DISABLED (outside working hours)")
