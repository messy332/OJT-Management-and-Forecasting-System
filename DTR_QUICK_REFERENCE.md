# DTR Quick Reference Card

## 🚀 Quick Access

### Print DTR
```
URL: http://127.0.0.1:8000/students/{per_id}/dtr/print
Example: http://127.0.0.1:8000/students/36/dtr/print
```

### DTR Management
```
URL: http://127.0.0.1:8000/students/{per_id}/dtr
```

## 📊 Undertime Calculation

### Formula
```
IF pm_time_out < 5:00 PM THEN
    undertime = 5:00 PM - pm_time_out
ELSE
    undertime = 0
END IF
```

### Examples
| PM Time Out | Undertime (H:M) |
|-------------|-----------------|
| 5:00 PM     | 0:00 (none)     |
| 4:30 PM     | 0:30            |
| 4:00 PM     | 1:00            |
| 3:00 PM     | 2:00            |
| 2:45 PM     | 2:15            |

## 🔑 Key Features

✅ **Automatic**: All attendance records auto-populate
✅ **Accurate**: Undertime based on 5:00 PM requirement
✅ **Complete**: Shows all 31 days of the month
✅ **Professional**: Civil Service Form No. 48 format
✅ **Print-Ready**: One-click printing

## 📁 Important Files

| File | Purpose |
|------|---------|
| `resources/views/students/dtr_print.blade.php` | DTR print view |
| `app/Http/Controllers/StudentsController.php` | Controller (dtrPrint method) |
| `routes/web.php` | Route definition |
| `app/Models/DailyTimeRecord.php` | Database model |

## 🎯 What Changed

### Before
- Undertime based on 8-hour workday
- Total hours vs standard hours

### After
- Undertime based on PM time-out vs 5:00 PM
- Specific check: `if pm_time_out < 17:00`

## 💡 Tips

1. **Print Monthly**: Generate DTR at end of each month
2. **Verify Data**: Check attendance records before printing
3. **Save Copies**: Keep printed DTRs for records
4. **Browser Print**: Use Ctrl+P or Cmd+P to print

## 🐛 Troubleshooting

| Issue | Solution |
|-------|----------|
| Blank DTR | Check if attendance records exist |
| No undertime | Verify PM time-out is before 5:00 PM |
| Wrong calculation | Check PM time-out time accuracy |
| Print not working | Try browser print (Ctrl+P) |

## 📞 Need Help?

1. Check `DTR_USER_GUIDE.md` for detailed instructions
2. Review `DTR_UNDERTIME_IMPLEMENTATION.md` for technical details
3. See `DTR_IMPLEMENTATION_SUMMARY.md` for overview

---

**Implementation Date**: November 8, 2025
**Status**: ✅ Complete and Ready for Use
