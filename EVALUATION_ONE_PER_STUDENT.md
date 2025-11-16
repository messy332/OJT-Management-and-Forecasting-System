# Evaluation Business Rule: One Evaluation Per Student

## Overview
Implemented a business rule that restricts supervisors to creating only **one evaluation per student**. Once an evaluation is submitted, supervisors can only **edit** the existing evaluation, not create a new one.

## Changes Made

### 1. Controller Logic (`app/Http/Controllers/SupervisorController.php`)

#### `createEvaluation()` Method
- Added check for existing evaluation before showing the create form
- If evaluation exists, redirects to edit page with info message
- Prevents duplicate evaluation creation attempts

```php
public function createEvaluation($ojtId)
{
    // ... authorization checks ...
    
    // Check if evaluation already exists for this student
    $existingEvaluation = Evaluation::where('ojt_id', $ojtId)->first();
    
    if ($existingEvaluation) {
        // Redirect to edit the existing evaluation instead
        return redirect()->route('supervisor.evaluations.edit', ['ojtId' => $ojtId, 'evaluationId' => $existingEvaluation->id])
            ->with('info', 'An evaluation already exists for this student. You can edit it here.');
    }
    
    return view('supervisor.evaluation_create', compact('student'));
}
```

#### `storeEvaluation()` Method
- Added validation to prevent duplicate evaluation creation
- If evaluation exists, redirects to edit page with error message
- Ensures data integrity at the controller level

```php
public function storeEvaluation(Request $request, $ojtId)
{
    // ... authorization checks ...
    
    // Check if evaluation already exists for this student
    $existingEvaluation = Evaluation::where('ojt_id', $ojtId)->first();
    
    if ($existingEvaluation) {
        return redirect()->route('supervisor.evaluations.edit', ['ojtId' => $ojtId, 'evaluationId' => $existingEvaluation->id])
            ->with('error', 'An evaluation already exists for this student. Please edit the existing evaluation instead.');
    }
    
    // ... create evaluation ...
}
```

### 2. View Updates (`resources/views/supervisor/evaluations.blade.php`)

#### Action Buttons Logic
- Modified the action buttons to show either "Create" OR "Edit" button, not both
- Removed the "Delete" button from the main evaluations list
- Simplified the UI to reflect the one-evaluation-per-student rule

**Before:**
- View, Edit, Create, and Delete buttons all visible

**After:**
```blade
@if($evaluations->count() > 0)
    <!-- Edit Evaluation (if exists) -->
    <a href="{{ route('supervisor.evaluations.edit', ...) }}" 
       title="Edit Evaluation">
        <!-- Edit Icon -->
    </a>
@else
    <!-- Create Evaluation (only if no evaluation exists) -->
    <a href="{{ route('supervisor.evaluations.create', ...) }}" 
       title="Create Evaluation">
        <!-- Create Icon -->
    </a>
@endif
```

## Business Logic

### Rules
1. **One Evaluation Per Student**: Each student can have only one evaluation record
2. **Edit Only After Creation**: Once created, supervisors can only edit the existing evaluation
3. **No Deletion from List**: Removed delete functionality from the main list to prevent accidental data loss
4. **Automatic Redirect**: Attempts to create a second evaluation automatically redirect to edit the existing one

### User Experience
- **First Time**: Supervisor sees "Create Evaluation" button (green plus icon)
- **After Creation**: Button changes to "Edit Evaluation" (yellow pencil icon)
- **Attempt to Create Again**: Automatically redirected to edit page with informative message
- **Clear Feedback**: Flash messages inform users why they're being redirected

## Benefits

1. **Data Integrity**: Prevents duplicate evaluations for the same student
2. **Simplified Workflow**: Clear distinction between creating and editing
3. **Better UX**: Users understand they can only have one evaluation per student
4. **Audit Trail**: Single evaluation record makes tracking changes easier
5. **Consistent State**: No confusion about which evaluation is "current"

## Routes Affected

- `GET /supervisor/evaluations/{ojtId}/create` - Shows create form or redirects to edit
- `POST /supervisor/evaluations/{ojtId}` - Creates evaluation or redirects to edit
- `GET /supervisor/evaluations/{ojtId}/{evaluationId}/edit` - Edit existing evaluation
- `PUT /supervisor/evaluations/{ojtId}/{evaluationId}` - Update existing evaluation

## Future Considerations

If multiple evaluations per student are needed in the future (e.g., mid-term and final evaluations):
1. Add an `evaluation_type` or `evaluation_period` field to distinguish between evaluations
2. Update the business logic to check for specific evaluation types
3. Modify the UI to show multiple evaluation cards
4. Update the query to filter by evaluation type

## Testing Checklist

- [x] Supervisor cannot create duplicate evaluations
- [x] Create button only shows when no evaluation exists
- [x] Edit button only shows when evaluation exists
- [x] Redirect works correctly when trying to create duplicate
- [x] Flash messages display appropriately
- [x] Super Admin has same restrictions
- [x] UI is clean and intuitive
