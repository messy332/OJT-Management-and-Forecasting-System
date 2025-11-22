/**
 * OJT End Date Auto-Calculator
 * Calculates end date based on:
 * - Required OJT hours
 * - Start date
 * - 8 hours per day (Monday-Friday only)
 */

function calculateOjtEndDate() {
    const startDateInput = document.querySelector('input[name="ojt_start_date"]');
    const requiredHoursInput = document.querySelector('input[name="required_ojt_hours"]');
    const endDateInput = document.querySelector('input[name="ojt_end_date"]');
    
    if (!startDateInput || !requiredHoursInput || !endDateInput) {
        return;
    }
    
    const startDate = startDateInput.value;
    const requiredHours = parseInt(requiredHoursInput.value) || 486;
    
    if (!startDate) {
        return;
    }
    
    // Calculate number of working days needed (8 hours per day)
    const workingDaysNeeded = Math.ceil(requiredHours / 8);
    
    // Calculate end date (Monday-Friday only)
    const endDate = addWorkingDays(new Date(startDate), workingDaysNeeded);
    
    // Format date as YYYY-MM-DD
    const formattedEndDate = endDate.toISOString().split('T')[0];
    
    // Set the end date
    endDateInput.value = formattedEndDate;
    
    // Make end date readonly
    endDateInput.readOnly = true;
    endDateInput.classList.add('bg-gray-100');
}

/**
 * Add working days to a date (Monday-Friday only)
 * @param {Date} startDate - Starting date
 * @param {number} daysToAdd - Number of working days to add
 * @returns {Date} - Resulting date
 */
function addWorkingDays(startDate, daysToAdd) {
    let currentDate = new Date(startDate);
    let addedDays = 0;
    
    while (addedDays < daysToAdd) {
        currentDate.setDate(currentDate.getDate() + 1);
        
        // Check if it's a weekday (Monday = 1, Friday = 5)
        const dayOfWeek = currentDate.getDay();
        if (dayOfWeek !== 0 && dayOfWeek !== 6) { // Not Sunday (0) or Saturday (6)
            addedDays++;
        }
    }
    
    return currentDate;
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    const startDateInput = document.querySelector('input[name="ojt_start_date"]');
    const requiredHoursInput = document.querySelector('input[name="required_ojt_hours"]');
    
    if (startDateInput && requiredHoursInput) {
        // Calculate on page load if both values exist
        if (startDateInput.value && requiredHoursInput.value) {
            calculateOjtEndDate();
        }
        
        // Recalculate when start date changes
        startDateInput.addEventListener('change', calculateOjtEndDate);
        
        // Recalculate when required hours change
        requiredHoursInput.addEventListener('input', calculateOjtEndDate);
        requiredHoursInput.addEventListener('change', calculateOjtEndDate);
    }
});
