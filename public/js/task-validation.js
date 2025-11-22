/**
 * Task Title and Description Validation
 * Rules:
 * 1. No special characters allowed (except spaces, hyphens, and apostrophes)
 * 2. No numbers allowed
 * 3. Each word must start with a capital letter
 * 4. Cannot be all uppercase
 * 5. After first capital letter, subsequent letters in the same word must be lowercase
 */

function validateTaskField(value, fieldName) {
    const errors = [];
    
    if (!value || value.trim() === '') {
        return errors;
    }

    // Check for numbers first
    const numberRegex = /\d/;
    if (numberRegex.test(value)) {
        errors.push(`${fieldName} cannot contain numbers`);
    }

    // Check for special characters (allow only letters, spaces, hyphens, and apostrophes)
    const specialCharRegex = /[^a-zA-Z\s\-'\d]/;
    if (specialCharRegex.test(value)) {
        errors.push(`${fieldName} cannot contain special characters`);
    }

    // Check if all uppercase
    const allUppercase = value === value.toUpperCase() && value !== value.toLowerCase();
    if (allUppercase) {
        errors.push(`${fieldName} cannot be all uppercase`);
    }

    // Split into words and validate each word
    const words = value.trim().split(/\s+/);
    const invalidWords = [];
    
    words.forEach(word => {
        // Skip empty words or single characters
        if (word.length <= 1) return;
        
        // Remove leading/trailing hyphens or apostrophes for validation
        const cleanWord = word.replace(/^[-']+|[-']+$/g, '');
        if (cleanWord.length === 0) return;

        // Check if first letter is capital
        if (cleanWord[0] !== cleanWord[0].toUpperCase()) {
            invalidWords.push(word);
        }
        
        // Check if subsequent letters are lowercase (except after hyphen or apostrophe)
        for (let i = 1; i < cleanWord.length; i++) {
            const char = cleanWord[i];
            const prevChar = cleanWord[i - 1];
            
            // Allow capital after hyphen or apostrophe
            if (prevChar === '-' || prevChar === "'") {
                if (char !== char.toUpperCase() && /[a-zA-Z]/.test(char)) {
                    invalidWords.push(word);
                    break;
                }
            } else {
                // Regular letter should be lowercase
                if (char === char.toUpperCase() && char !== char.toLowerCase()) {
                    invalidWords.push(word);
                    break;
                }
            }
        }
    });

    if (invalidWords.length > 0) {
        errors.push(`${fieldName} must have each word start with a capital letter followed by lowercase letters. Invalid: "${invalidWords.join('", "')}")`);
    }

    return errors;
}

function showFieldError(fieldId, errors) {
    const field = document.getElementById(fieldId);
    const errorContainer = document.getElementById(fieldId + '_error');
    
    if (!field || !errorContainer) return;

    if (errors.length > 0) {
        field.classList.add('border-red-500', 'focus:border-red-500', 'focus:ring-red-500');
        field.classList.remove('border-gray-300', 'focus:border-blue-500', 'focus:ring-blue-500', 'focus:border-teal-500', 'focus:ring-teal-500', 'focus:border-amber-500', 'focus:ring-amber-500', 'focus:border-indigo-500', 'focus:ring-indigo-500');
        errorContainer.innerHTML = errors.map(err => `<p class="text-sm text-red-600 mt-1">${err}</p>`).join('');
        errorContainer.classList.remove('hidden');
    } else {
        field.classList.remove('border-red-500', 'focus:border-red-500', 'focus:ring-red-500');
        field.classList.add('border-gray-300');
        errorContainer.innerHTML = '';
        errorContainer.classList.add('hidden');
    }
}

function validateTaskTitle(fieldId = 'task_title') {
    const field = document.getElementById(fieldId);
    if (!field) return true;
    
    const value = field.value;
    const errors = validateTaskField(value, 'Task Title');
    showFieldError(fieldId, errors);
    return errors.length === 0;
}

function validateTaskDescription(fieldId = 'task_description') {
    const field = document.getElementById(fieldId);
    if (!field) return true;
    
    const value = field.value;
    const errors = validateTaskField(value, 'Description');
    showFieldError(fieldId, errors);
    return errors.length === 0;
}

function validateTitle(fieldId = 'title') {
    const field = document.getElementById(fieldId);
    if (!field) return true;
    
    const value = field.value;
    const errors = validateTaskField(value, 'Task Title');
    showFieldError(fieldId, errors);
    return errors.length === 0;
}

function validateDescription(fieldId = 'description') {
    const field = document.getElementById(fieldId);
    if (!field) return true;
    
    const value = field.value;
    const errors = validateTaskField(value, 'Description');
    showFieldError(fieldId, errors);
    return errors.length === 0;
}

function setupTaskValidation(formId, titleFieldId, descriptionFieldId) {
    const form = document.getElementById(formId);
    const titleField = document.getElementById(titleFieldId);
    const descriptionField = document.getElementById(descriptionFieldId);

    if (titleField) {
        // Real-time validation on input
        titleField.addEventListener('input', function() {
            if (titleFieldId === 'task_title') {
                validateTaskTitle(titleFieldId);
            } else {
                validateTitle(titleFieldId);
            }
        });

        // Validation on blur
        titleField.addEventListener('blur', function() {
            if (titleFieldId === 'task_title') {
                validateTaskTitle(titleFieldId);
            } else {
                validateTitle(titleFieldId);
            }
        });
    }

    if (descriptionField) {
        // Real-time validation on input
        descriptionField.addEventListener('input', function() {
            if (descriptionFieldId === 'task_description') {
                validateTaskDescription(descriptionFieldId);
            } else {
                validateDescription(descriptionFieldId);
            }
        });

        // Validation on blur
        descriptionField.addEventListener('blur', function() {
            if (descriptionFieldId === 'task_description') {
                validateTaskDescription(descriptionFieldId);
            } else {
                validateDescription(descriptionFieldId);
            }
        });
    }

    // Form submission validation
    if (form) {
        form.addEventListener('submit', function(e) {
            let isValid = true;

            if (titleField) {
                const titleValid = titleFieldId === 'task_title' ? 
                    validateTaskTitle(titleFieldId) : 
                    validateTitle(titleFieldId);
                isValid = isValid && titleValid;
            }

            if (descriptionField) {
                const descValid = descriptionFieldId === 'task_description' ? 
                    validateTaskDescription(descriptionFieldId) : 
                    validateDescription(descriptionFieldId);
                isValid = isValid && descValid;
            }

            if (!isValid) {
                e.preventDefault();
                // Scroll to first error
                const firstError = form.querySelector('.border-red-500');
                if (firstError) {
                    firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    firstError.focus();
                }
            }
        });
    }
}

// Initialize validation when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
    // Check for different form types and initialize accordingly
    if (document.getElementById('addTaskForm')) {
        setupTaskValidation('addTaskForm', 'task_title', 'task_description');
    }
    
    // For edit forms (various roles)
    const editForms = document.querySelectorAll('form[action*="tasks"][action*="update"], form[method="POST"][action*="tasks"]');
    editForms.forEach(form => {
        if (form.querySelector('#title')) {
            const formId = form.id || form.getAttribute('action');
            setupTaskValidation(form.id, 'title', 'description');
        }
    });
});
