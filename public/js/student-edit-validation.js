// Student Edit Form Validation Script
// This script provides comprehensive validation for the student edit form

document.addEventListener('DOMContentLoaded', function() {
    console.log('Student Edit Validation Script Loaded');
    
    // Target only the edit form
    const editForm = document.querySelector('form[action*="students"][action*="update"]');
    if (!editForm) {
        console.log('Edit form not found');
        return;
    }
    
    console.log('Edit form found, applying validation');
    
    // Real-time validation on input
    const inputs = editForm.querySelectorAll('input[type="text"], input[type="email"], input[type="number"], input[type="date"]');
    
    inputs.forEach(input => {
        input.addEventListener('input', function() {
            validateField(this);
        });
        
        input.addEventListener('blur', function() {
            validateField(this);
        });
    });
    
    // Form submit validation
    editForm.addEventListener('submit', function(e) {
        let isValid = true;
        const requiredFields = editForm.querySelectorAll('input[required], select[required]');
        
        // Clear previous error messages
        editForm.querySelectorAll('.error-message, .field-error').forEach(error => {
            if (error.classList.contains('error-message')) {
                error.classList.add('hidden');
                error.textContent = '';
            } else {
                error.remove();
            }
        });
        
        // Clear error styling
        editForm.querySelectorAll('.border-red-500').forEach(field => {
            field.classList.remove('border-red-500');
        });
        
        requiredFields.forEach(field => {
            if (!validateField(field)) {
                isValid = false;
            }
        });
        
        // Check if "Other" office is selected but no custom office provided
        const assignedOffice = editForm.querySelector('select[name="assigned_office"]');
        const customOffice = editForm.querySelector('input[name="assigned_office_other"]');
        if (assignedOffice && assignedOffice.value === 'Other' && (!customOffice || !customOffice.value.trim())) {
            showFieldError(customOffice, 'Please specify the office name');
            isValid = false;
        }
        
        if (!isValid) {
            e.preventDefault();
            // Scroll to first error
            const firstError = editForm.querySelector('.border-red-500');
            if (firstError) {
                firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                firstError.focus();
            }
        }
    });
    
    // Helper function to check if each word is capitalized
    function isProperlyCapitalized(text) {
        if (!text) return true;
        const words = text.split(' ').filter(word => word.length > 0);
        return words.every(word => {
            return word.charAt(0) === word.charAt(0).toUpperCase();
        });
    }
    
    // Helper function to capitalize each word
    function capitalizeWords(text) {
        return text.split(' ').map(word => 
            word.charAt(0).toUpperCase() + word.slice(1).toLowerCase()
        ).join(' ');
    }
    
    function validateField(field) {
        const value = field.value.trim();
        let isValid = true;
        let errorMessage = '';
        
        // Clear previous error
        field.classList.remove('border-red-500');
        const existingError = field.parentNode.querySelector('.field-error');
        if (existingError) {
            existingError.remove();
        }
        
        // Skip validation for readonly and disabled fields
        if (field.readOnly || field.disabled) return true;
        
        // Required field check
        if (field.required && !value) {
            errorMessage = getFieldLabel(field.name) + ' is required';
            isValid = false;
        }
        // First Name validation
        else if (field.name === 'fname') {
            if (/\d/.test(value)) {
                errorMessage = 'Numbers not allowed';
                isValid = false;
            } else if (value && !/^[a-zA-Z\s]+$/.test(value)) {
                errorMessage = 'Special characters not allowed';
                isValid = false;
            } else if (value && !isProperlyCapitalized(value)) {
                errorMessage = 'Each word must be capitalized';
                field.value = capitalizeWords(value);
                isValid = false;
            }
        }
        // Last Name validation
        else if (field.name === 'lname') {
            if (/\d/.test(value)) {
                errorMessage = 'Numbers not allowed';
                isValid = false;
            } else if (value && !/^[a-zA-Z\s]+$/.test(value)) {
                errorMessage = 'Special characters not allowed';
                isValid = false;
            } else if (value && !isProperlyCapitalized(value)) {
                errorMessage = 'Each word must be capitalized';
                field.value = capitalizeWords(value);
                isValid = false;
            }
        }
        // Contact Number validation
        else if (field.name === 'contact_number' || field.name === 'person_contact_number' || field.name === 'coordinator_contact_number') {
            if (/[a-zA-Z]/.test(value)) {
                errorMessage = 'Letters not allowed';
                isValid = false;
            } else if (value && !/^\d+$/.test(value)) {
                errorMessage = 'Special characters not allowed';
                isValid = false;
            } else if (value && !/^09\d{9}$/.test(value)) {
                errorMessage = 'Must be 09XXXXXXXXX format';
                isValid = false;
            }
        }
        // Email validation
        else if (field.name === 'email') {
            if (value && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) {
                errorMessage = 'Invalid email format';
                isValid = false;
            }
        }
        // Person to Contact validation
        else if (field.name === 'person_contact') {
            if (/\d/.test(value)) {
                errorMessage = 'Numbers not allowed';
                isValid = false;
            } else if (value && !/^[a-zA-Z\s]+$/.test(value)) {
                errorMessage = 'Special characters not allowed';
                isValid = false;
            } else if (value && !isProperlyCapitalized(value)) {
                errorMessage = 'Each word must be capitalized';
                field.value = capitalizeWords(value);
                isValid = false;
            }
        }
        // School Name validation
        else if (field.name === 'school_name') {
            if (/\d/.test(value)) {
                errorMessage = 'Numbers not allowed';
                isValid = false;
            } else if (value && !/^[a-zA-Z\s]+$/.test(value)) {
                errorMessage = 'Special characters not allowed';
                isValid = false;
            } else if (value && !isProperlyCapitalized(value)) {
                errorMessage = 'Each word must be capitalized';
                field.value = capitalizeWords(value);
                isValid = false;
            }
        }
        // Department validation
        else if (field.name === 'department') {
            if (/\d/.test(value)) {
                errorMessage = 'Numbers not allowed';
                isValid = false;
            } else if (value && !/^[a-zA-Z\s]+$/.test(value)) {
                errorMessage = 'Special characters not allowed';
                isValid = false;
            } else if (value && !isProperlyCapitalized(value)) {
                errorMessage = 'Each word must be capitalized';
                field.value = capitalizeWords(value);
                isValid = false;
            }
        }
        // Course validation
        else if (field.name === 'course') {
            if (/\d/.test(value)) {
                errorMessage = 'Numbers not allowed';
                isValid = false;
            } else if (value && !/^[a-zA-Z\s]+$/.test(value)) {
                errorMessage = 'Special characters not allowed';
                isValid = false;
            } else if (value && !isProperlyCapitalized(value)) {
                errorMessage = 'Each word must be capitalized';
                field.value = capitalizeWords(value);
                isValid = false;
            }
        }
        // Academic Year validation
        else if (field.name === 'academic_year') {
            if (/[a-zA-Z]/.test(value)) {
                errorMessage = 'Letters not allowed';
                isValid = false;
            } else if (value && !/^[\d-]+$/.test(value)) {
                errorMessage = 'Special characters not allowed (except hyphen)';
                isValid = false;
            } else if (value && !/^\d{4}-\d{4}$/.test(value)) {
                errorMessage = 'Format must be XXXX-XXXX';
                isValid = false;
            }
        }
        // Skills Specialization validation
        else if (field.name === 'skills_specialization') {
            if (/\d/.test(value)) {
                errorMessage = 'Numbers not allowed';
                isValid = false;
            } else if (value && !/^[a-zA-Z\s]+$/.test(value)) {
                errorMessage = 'Special characters not allowed';
                isValid = false;
            } else if (value && !isProperlyCapitalized(value)) {
                errorMessage = 'Each word must be capitalized';
                field.value = capitalizeWords(value);
                isValid = false;
            }
        }
        // Company/Institution validation
        else if (field.name === 'supervisor_fname') {
            if (/\d/.test(value)) {
                errorMessage = 'Numbers not allowed';
                isValid = false;
            } else if (value && !/^[a-zA-Z\s]+$/.test(value)) {
                errorMessage = 'Special characters not allowed';
                isValid = false;
            } else if (value && !isProperlyCapitalized(value)) {
                errorMessage = 'Each word must be capitalized';
                field.value = capitalizeWords(value);
                isValid = false;
            }
        }
        // Coordinator Name validation
        else if (field.name === 'coordinator_fname' && !field.readOnly) {
            if (/\d/.test(value)) {
                errorMessage = 'Numbers not allowed';
                isValid = false;
            } else if (value && !/^[a-zA-Z\s]+$/.test(value)) {
                errorMessage = 'Special characters not allowed';
                isValid = false;
            } else if (value && !isProperlyCapitalized(value)) {
                errorMessage = 'Each word must be capitalized';
                field.value = capitalizeWords(value);
                isValid = false;
            }
        }
        // Address validation
        else if (field.name === 'address') {
            if (value && !/^[a-zA-Z0-9\s,]+$/.test(value)) {
                errorMessage = 'Special characters not allowed (except comma)';
                isValid = false;
            }
        }
        // Section validation
        else if (field.name === 'section') {
            if (value && !/^[a-zA-Z0-9\s]+$/.test(value)) {
                errorMessage = 'Special characters not allowed';
                isValid = false;
            }
        }
        // Date of Birth validation
        else if (field.name === 'date_of_birth' && value) {
            const birthDate = new Date(value);
            const today = new Date();
            let age = today.getFullYear() - birthDate.getFullYear();
            const monthDiff = today.getMonth() - birthDate.getMonth();
            
            if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
                age--;
            }
            
            if (age < 18) {
                errorMessage = 'Must be at least 18 years old';
                isValid = false;
            } else if (age > 65) {
                errorMessage = 'Age cannot exceed 65 years';
                isValid = false;
            }
        }
        // Age validation
        else if (field.name === 'age' && value) {
            if (value < 18 || value > 65) {
                errorMessage = 'Age must be between 18 and 65';
                isValid = false;
            }
        }
        
        if (!isValid) {
            showFieldError(field, errorMessage);
        }
        
        return isValid;
    }
    
    function showFieldError(field, message) {
        field.classList.add('border-red-500');
        const errorDiv = document.createElement('div');
        errorDiv.className = 'field-error mt-1 text-sm text-red-600';
        errorDiv.textContent = message;
        field.parentNode.appendChild(errorDiv);
    }
    
    function getFieldLabel(fieldName) {
        const labels = {
            'fname': 'First Name',
            'lname': 'Last Name',
            'age': 'Age',
            'date_of_birth': 'Date of Birth',
            'gender': 'Sex',
            'address': 'Address',
            'contact_number': 'Contact Number',
            'email': 'Email',
            'person_contact': 'Person to Contact',
            'person_contact_number': 'Person Contact Number',
            'school_name': 'School Name',
            'department': 'Department',
            'course': 'Course',
            'year_level': 'Year Level',
            'semester': 'Semester',
            'section': 'Section',
            'student_type': 'Student Type',
            'academic_year': 'Academic Year',
            'assigned_office': 'Assigned Office',
            'skills_specialization': 'Skills Specialization',
            'required_ojt_hours': 'Required OJT Hours',
            'ojt_start_date': 'OJT Start Date',
            'ojt_end_date': 'OJT End Date',
            'supervisor_fname': 'Company/Institution',
            'coordinator_fname': 'Coordinator Name',
            'coordinator_contact_number': 'Coordinator Contact'
        };
        return labels[fieldName] || fieldName;
    }
});

// Age calculation function for edit form
function updateAgeFromDOB(dobInput) {
    const ageInput = document.querySelector('input[name="age"]');
    if (!ageInput || !dobInput.value) return;
    
    const today = new Date();
    const birthDate = new Date(dobInput.value);
    let age = today.getFullYear() - birthDate.getFullYear();
    const monthDiff = today.getMonth() - birthDate.getMonth();
    
    if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
        age--;
    }
    
    ageInput.value = age;
}
