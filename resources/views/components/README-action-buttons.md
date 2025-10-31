# Action Buttons Component

A consistent action button component for all CRUD operations across the application.

## Usage

```blade
<x-action-buttons 
    :item="$model"
    :view-route="route('admin.users.view', $user)"
    :edit-route="route('admin.users.edit', $user)"
    :toggle-route="route('admin.users.toggle', $user)"
    :delete-route="route('admin.users.delete', $user)"
    toggle-field="is_active"
/>
```

## Parameters

- `item` - The model instance (required for toggle functionality)
- `view-route` - URL for view action (optional) - Shows blue monitor icon
- `edit-route` - URL for edit action (optional) - Shows orange pencil icon  
- `toggle-route` - URL for toggle status action (optional) - Shows red/green toggle icon
- `delete-route` - URL for delete action (optional) - Shows red trash icon
- `toggle-field` - Field name to check for toggle status (default: 'is_active')

## Icon Colors

- **View**: Blue monitor/screen icon
- **Edit**: Orange pencil icon
- **Toggle**: Red (deactivate) / Green (activate) icons
- **Delete**: Red trash can icon

## Features

- Consistent styling across all CRUD operations
- Hover effects and transitions
- Tooltips for better UX
- Automatic confirmation dialog for delete actions
- Flexible - only shows buttons for provided routes
- Toggle functionality with dynamic icons based on status

## Examples

### Basic CRUD (View, Edit, Delete)
```blade
<x-action-buttons 
    :item="$user"
    :view-route="route('users.show', $user)"
    :edit-route="route('users.edit', $user)"
    :delete-route="route('users.destroy', $user)"
/>
```

### With Toggle Status
```blade
<x-action-buttons 
    :item="$user"
    :view-route="route('users.show', $user)"
    :edit-route="route('users.edit', $user)"
    :toggle-route="route('users.toggle', $user)"
    :delete-route="route('users.destroy', $user)"
    toggle-field="is_active"
/>
```

### Only View and Edit
```blade
<x-action-buttons 
    :item="$user"
    :view-route="route('users.show', $user)"
    :edit-route="route('users.edit', $user)"
/>
```