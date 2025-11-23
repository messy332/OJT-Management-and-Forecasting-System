# OJT Status Edit Form Auto-Detection Fix

## Problem
When editing student OJT information in the edit forms, the OJT status field was not showing the auto-detected status based on dates. Users had to manually change the status even when the dates indicated it should be different (e.g., start date has arrived but status still shows "Pending").

## Solution Implemented

### Auto-Detection in Edit Forms
Updated all edit forms to:
1. **Calculate auto-detected status** based on dates when loading the form
2. **Pre-select the auto-detected status** as the default value
3. **Show a visual indicator** when the database status differs from auto-detected status
4. **Allow manual override** if needed (user can still change it)

### How It Works

When a user opens the edit form:

```php
@php
  $autoStatus = $student->auto_ojt_status ?? 'Pending';
  $currentStatus = old('ojt_status', $student->ojt_status ?? $autoStatus);
@endphp
```

1. **Calculate auto status**: Uses the `auto_ojt_status` accessor from the model
2. **Determine current status**: 
   - First checks for validation errors (old input)
   - Then checks database value
   - Falls back to auto-detected status
3. **Pre-select in dropdown**: The calculated status is pre-selected
4. **Show info message**: If database status differs from auto-detected, shows a blue info message

### Visual Indicator

When the database status is out of sync with the auto-detected status, users see:

```
ℹ️ Auto-detected status: Ongoing (based on dates)
```

This helps users understand:
- What the system thinks the status should be
- That they can override it if needed
- Why the form might show a different status than what's in the database

## Files Modified

### 1. Coordinator Edit Form
**File**: `resources/views/coordinator/students/edit.blade.php`

**Route**: `/coordinator/students/{ojt_id}/edit`

**Changes**:
- Added auto-detection logic using `$student->auto_ojt_status`
- Pre-selects auto-detected status
- Shows info message when status differs

### 2. HTE Admin Edit Form
**File**: `resources/views/students/personal_edit.blade.php`

**Route**: `/students/{per_id}/edit`

**Changes**:
- Added auto-detection logic using `$ojt->auto_ojt_status`
- Pre-selects auto-detected status
- Shows info message when status differs

### 3. Supervisor Access
**Route**: `/students/{per_id}/edit` (same as HTE Admin)

Supervisors use the same edit form as HTE Admin, so the changes apply automatically.

## Cross-Role Synchronization

### How Updates Sync Across Roles

All three roles (Coordinator, HTE Admin, Supervisor) edit the **same database record** in the `ojt_infomation` table:

1. **Coordinator** edits via `/coordinator/students/{ojt_id}/edit`
   - Updates `ojt_infomation` table directly
   - Saves `ojt_status` field

2. **HTE Admin** edits via `/students/{per_id}/edit`
   - Updates `ojt_infomation` table directly
   - Saves `ojt_status` field

3. **Supervisor** edits via `/students/{per_id}/edit`
   - Uses same form as HTE Admin
   - Updates same `ojt_infomation` table
   - Saves `ojt_status` field

### Example Flow

**Scenario**: Coordinator updates a student's OJT status

1. Coordinator opens `/coordinator/students/101/edit`
2. Sees auto-detected status: "Ongoing" (because start date has arrived)
3. Confirms and saves the form
4. Database `ojt_infomation.ojt_status` is updated to "Ongoing"
5. HTE Admin opens `/students/101/edit`
   - Sees status: "Ongoing" (from database)
   - Auto-detected also shows "Ongoing"
   - No info message (they match)
6. Supervisor opens `/students/101/edit`
   - Sees the same "Ongoing" status
   - Changes are reflected immediately

### Database Table
All roles update the same record:

```
Table: ojt_infomation
- ojt_id (primary key)
- student_id
- ojt_status ← This field is shared across all roles
- ojt_start_date
- ojt_end_date
- ... other fields
```

## Controller Methods

### Coordinator Controller
**Method**: `updateStudentByOjt(Request $request, $ojtId)`

**File**: `app/Http/Controllers/CoordinatorController.php`

Validates and saves:
```php
'ojt_status' => 'required|in:Pending,Ongoing,Completed',
```

Updates:
```php
$ojt->update([
    'ojt_status' => $validated['ojt_status'],
    // ... other fields
]);
```

### Students Controller (HTE Admin/Supervisor)
**Method**: `update(Request $request, $perId)`

**File**: `app/Http/Controllers/StudentsController.php`

Validates and saves:
```php
'ojt_status' => 'nullable|string|in:Pending,Ongoing,Completed',
```

Updates:
```php
if (array_key_exists('ojt_status', $validated)) {
    $ojt->ojt_status = !empty($validated['ojt_status']) ? $validated['ojt_status'] : $ojt->ojt_status;
}
```

## Benefits

1. **Auto-detection**: Status is automatically calculated based on dates
2. **Cross-role sync**: All roles see and update the same data
3. **Manual override**: Users can still manually change status if needed
4. **Visual feedback**: Info message shows when database is out of sync
5. **Consistency**: Same logic across all edit forms
6. **Real-time**: Changes by one role are immediately visible to others

## Testing

### Test Auto-Detection

1. **Create a student** with `ojt_start_date = today`
2. **Set status** to "Pending" in database
3. **Open edit form** (any role)
4. **Verify**: Dropdown shows "Ongoing" pre-selected
5. **Verify**: Info message shows "Auto-detected status: Ongoing"

### Test Cross-Role Sync

1. **Coordinator** edits student 101, changes status to "Ongoing"
2. **Save** the form
3. **HTE Admin** opens student 101 edit form
4. **Verify**: Status shows "Ongoing"
5. **Supervisor** opens student 101 edit form
6. **Verify**: Status shows "Ongoing"

### Test Manual Override

1. **Open edit form** with auto-detected status "Ongoing"
2. **Manually change** to "Completed"
3. **Save** the form
4. **Reopen** the form
5. **Verify**: Status shows "Completed" (manual override saved)
6. **Verify**: Info message shows "Auto-detected status: Ongoing" (indicating override)

## Related Files

- `app/Models/OjtInfomation.php` - Contains `auto_ojt_status` accessor
- `resources/views/students/ojt.blade.php` - List view (already updated)
- `resources/views/supervisor/students/ojt.blade.php` - List view (already updated)
- `AUTO_STATUS_DETECTION_FIX.md` - Related documentation for list views
