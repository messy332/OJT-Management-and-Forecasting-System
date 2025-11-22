@extends('layouts.app')

@section('content')
<div class="py-8 bg-gray-100 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center">
                <a href="{{ route('ojt.profile.show') }}" class="text-gray-500 hover:text-gray-700 mr-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                </a>
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Edit Information</h1>
                    <p class="mt-2 text-gray-600">Update your personal, academic, and OJT information</p>
                </div>
            </div>
        </div>

        @if(session('success'))
            <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                <span class="block sm:inline">{{ session('error') }}</span>
            </div>
        @endif

        <form method="POST" action="{{ route('ojt.profile.update') }}" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Personal Information Section -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                <div class="bg-green-600 px-6 py-4">
                    <h2 class="text-xl font-bold text-white flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 mr-2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.5 20.118a7.5 7.5 0 0115 0V21H4.5v-.882z" />
                        </svg>
                        Personal Information
                    </h2>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">First Name *</label>
                            <input type="text" name="fname" value="{{ old('fname', $student->fname ?? '') }}" required
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 focus:border-green-500">
                            @error('fname')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Last Name *</label>
                            <input type="text" name="lname" value="{{ old('lname', $student->lname ?? '') }}" required
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 focus:border-green-500">
                            @error('lname')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Date of Birth *</label>
                            <input type="date" name="date_of_birth" value="{{ old('date_of_birth', $student->date_of_birth ?? '') }}" required
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 focus:border-green-500">
                            @error('date_of_birth')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Age *</label>
                            <input type="number" name="age" value="{{ old('age', $student->age ?? '') }}" required min="16" max="65"
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 focus:border-green-500">
                            @error('age')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Gender *</label>
                            <select name="gender" required class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 focus:border-green-500">
                                <option value="">Select Gender</option>
                                <option value="Male" {{ old('gender', $student->gender ?? '') == 'Male' ? 'selected' : '' }}>Male</option>
                                <option value="Female" {{ old('gender', $student->gender ?? '') == 'Female' ? 'selected' : '' }}>Female</option>
                                <option value="Other" {{ old('gender', $student->gender ?? '') == 'Other' ? 'selected' : '' }}>Other</option>
                            </select>
                            @error('gender')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                            <input type="email" name="email" value="{{ old('email', $student->email ?? '') }}"
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 focus:border-green-500">
                            @error('email')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Contact Number</label>
                            <input type="text" name="contact_number" value="{{ old('contact_number', $student->contact_number ?? '') }}"
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 focus:border-green-500">
                            @error('contact_number')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Address</label>
                            <textarea name="address" rows="3" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 focus:border-green-500">{{ old('address', $student->address ?? '') }}</textarea>
                            @error('address')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Emergency Contact Person</label>
                            <input type="text" name="person_contact" value="{{ old('person_contact', $student->person_contact ?? '') }}"
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 focus:border-green-500">
                            @error('person_contact')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Emergency Contact Number</label>
                            <input type="text" name="person_contact_number" value="{{ old('person_contact_number', $student->person_contact_number ?? '') }}"
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 focus:border-green-500">
                            @error('person_contact_number')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Academic/School Information Section -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                <div class="bg-green-600 px-6 py-4">
                    <h2 class="text-xl font-bold text-white flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 mr-2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5" />
                        </svg>
                        Academic Information
                    </h2>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">School Name *</label>
                            <input type="text" name="school_name" value="{{ old('school_name', $school->school_name ?? '') }}" required
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 focus:border-green-500">
                            @error('school_name')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Department *</label>
                            <input type="text" name="department" value="{{ old('department', $school->department ?? '') }}" required
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 focus:border-green-500">
                            @error('department')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Course *</label>
                            <input type="text" name="course" value="{{ old('course', $school->course ?? '') }}" required
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 focus:border-green-500">
                            @error('course')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Year Level *</label>
                            <select name="year_level" required class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 focus:border-green-500">
                                <option value="">Select Year Level</option>
                                <option value="1st Year" {{ old('year_level', $school->year_level ?? '') == '1st Year' ? 'selected' : '' }}>1st Year</option>
                                <option value="2nd Year" {{ old('year_level', $school->year_level ?? '') == '2nd Year' ? 'selected' : '' }}>2nd Year</option>
                                <option value="3rd Year" {{ old('year_level', $school->year_level ?? '') == '3rd Year' ? 'selected' : '' }}>3rd Year</option>
                                <option value="4th Year" {{ old('year_level', $school->year_level ?? '') == '4th Year' ? 'selected' : '' }}>4th Year</option>
                            </select>
                            @error('year_level')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Semester *</label>
                            <select name="semester" required class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 focus:border-green-500">
                                <option value="">Select Semester</option>
                                <option value="1st Sem" {{ old('semester', $school->semester ?? '') == '1st Sem' ? 'selected' : '' }}>1st Sem</option>
                                <option value="2nd Sem" {{ old('semester', $school->semester ?? '') == '2nd Sem' ? 'selected' : '' }}>2nd Sem</option>
                            </select>
                            @error('semester')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Section *</label>
                            <input type="text" name="section" value="{{ old('section', $school->section ?? '') }}" required
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 focus:border-green-500">
                            @error('section')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Student Type *</label>
                            <select name="student_type" required class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 focus:border-green-500">
                                <option value="">Select Type</option>
                                <option value="Regular" {{ old('student_type', $school->student_type ?? '') == 'Regular' ? 'selected' : '' }}>Regular</option>
                                <option value="Irregular" {{ old('student_type', $school->student_type ?? '') == 'Irregular' ? 'selected' : '' }}>Irregular</option>
                            </select>
                            @error('student_type')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Academic Year *</label>
                            <input type="text" name="academic_year" value="{{ old('academic_year', $school->academic_year ?? '') }}" required
                                   placeholder="e.g., 2023-2024"
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 focus:border-green-500">
                            @error('academic_year')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- OJT Information Section -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                <div class="bg-green-600 px-6 py-4">
                    <h2 class="text-xl font-bold text-white flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 mr-2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 00.75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 00-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0112 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 01-.673-.38m0 0A2.18 2.18 0 013 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 013.413-.387m7.5 0V5.25A2.25 2.25 0 0013.5 3h-3a2.25 2.25 0 00-2.25 2.25v.894m7.5 0a48.667 48.667 0 00-7.5 0M12 12.75h.008v.008H12v-.008z" />
                        </svg>
                        OJT Information
                    </h2>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @if($ojt)
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Assigned Office</label>
                            <input type="text" value="{{ $ojt->assigned_office ?? 'Not Assigned' }}" disabled
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 bg-gray-100 text-gray-600">
                            <p class="text-xs text-gray-500 mt-1">Contact your coordinator to change</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">OJT Status</label>
                            <input type="text" value="{{ $ojt->ojt_status ?? 'Pending' }}" disabled
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 bg-gray-100 text-gray-600">
                            <p class="text-xs text-gray-500 mt-1">Managed by coordinator</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Start Date</label>
                            <input type="text" value="{{ $ojt->ojt_start_date ? \Carbon\Carbon::parse($ojt->ojt_start_date)->format('Y-m-d') : 'Not Set' }}" disabled
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 bg-gray-100 text-gray-600">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">End Date</label>
                            <input type="text" value="{{ $ojt->ojt_end_date ? \Carbon\Carbon::parse($ojt->ojt_end_date)->format('Y-m-d') : 'Not Set' }}" disabled
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 bg-gray-100 text-gray-600">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Supervisor</label>
                            <input type="text" value="{{ $ojt->supervisor_fname ?? 'Not Assigned' }}" disabled
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 bg-gray-100 text-gray-600">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Coordinator</label>
                            <input type="text" value="{{ $ojt->coordinator_fname ?? 'Not Assigned' }}" disabled
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 bg-gray-100 text-gray-600">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">HTE Admin</label>
                            <input type="text" value="{{ $ojt->hte_admin_fname ?? 'Not Assigned' }}" disabled
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 bg-gray-100 text-gray-600">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Required Hours</label>
                            <input type="text" value="{{ $ojt->required_ojt_hours ?? '0' }} hours" disabled
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 bg-gray-100 text-gray-600">
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Skills/Specialization</label>
                            <textarea name="skills_specialization" rows="3" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 focus:border-green-500">{{ old('skills_specialization', $ojt->skills_specialization ?? '') }}</textarea>
                            @error('skills_specialization')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                            <p class="text-xs text-gray-500 mt-1">You can update your skills and specialization</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Coordinator Contact Number</label>
                            <input type="text" name="coordinator_contact_number" value="{{ old('coordinator_contact_number', $ojt->coordinator_contact_number ?? '') }}"
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 focus:border-green-500">
                            @error('coordinator_contact_number')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        @else
                        <div class="md:col-span-2">
                            <div class="bg-yellow-50 border-l-4 border-yellow-400 rounded-lg p-6">
                                <div class="flex items-start">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 text-yellow-600 mr-3 flex-shrink-0 mt-0.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                                    </svg>
                                    <div>
                                        <p class="text-yellow-900 font-semibold text-base mb-2">OJT Setup Pending</p>
                                        <p class="text-yellow-800 text-sm mb-3">
                                            Your OJT information has not been configured yet. Your coordinator needs to assign you to an HTE (Host Training Establishment) before you can access OJT features.
                                        </p>
                                        <p class="text-yellow-700 text-xs">
                                            <strong>What happens next:</strong> Once your coordinator assigns you to an HTE, you'll be able to view your office assignment, supervisor, training schedule, and start logging attendance.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex justify-end space-x-4">
                <a href="{{ route('ojt.profile.show') }}" 
                   class="bg-gray-300 hover:bg-gray-400 text-gray-700 px-6 py-3 rounded-lg font-medium transition-colors">
                    Cancel
                </a>
                <button type="submit" 
                        class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg font-medium transition-colors">
                    Update Information
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('OJT Profile Edit validation loaded');
    
    // Helper function to show error
    function showError(input, message) {
        // Remove any existing custom error for this input
        const existingError = input.parentNode.querySelector('.custom-error');
        if (existingError) {
            existingError.remove();
        }
        
        // Create and add new error
        const error = document.createElement('p');
        error.className = 'text-red-500 text-sm mt-1 custom-error';
        error.textContent = message;
        input.parentNode.appendChild(error);
        input.classList.add('border-red-500');
    }
    
    // Helper function to clear error
    function clearError(input) {
        const existingError = input.parentNode.querySelector('.custom-error');
        if (existingError) {
            existingError.remove();
        }
        input.classList.remove('border-red-500');
    }
    
    // Email validation
    const emailInput = document.querySelector('input[name="email"]');
    if (emailInput) {
        emailInput.addEventListener('blur', function() {
            const email = this.value.trim();
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            
            if (email && !emailRegex.test(email)) {
                showError(this, 'Invalid email address');
            } else {
                clearError(this);
            }
        });
        
        emailInput.addEventListener('input', function() {
            if (this.classList.contains('border-red-500')) {
                const email = this.value.trim();
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!email || emailRegex.test(email)) {
                    clearError(this);
                }
            }
        });
    }
    
    // Phone number validation (contact_number, person_contact_number, coordinator_contact_number)
    const phoneInputs = document.querySelectorAll('input[name="contact_number"], input[name="person_contact_number"], input[name="coordinator_contact_number"]');
    phoneInputs.forEach(input => {
        input.addEventListener('input', function() {
            const phone = this.value;
            const hasLetters = /[a-zA-Z]/.test(phone);
            
            if (hasLetters) {
                showError(this, 'Characters are not allowed in phone number');
            } else {
                clearError(this);
            }
        });
        
        // Prevent typing letters
        input.addEventListener('keypress', function(e) {
            const char = String.fromCharCode(e.which);
            if (!/[0-9+\-() ]/.test(char)) {
                e.preventDefault();
            }
        });
    });
    
    // Address validation - no numbers, must start with capital letter
    const addressInput = document.querySelector('textarea[name="address"]');
    if (addressInput) {
        addressInput.addEventListener('blur', function() {
            const address = this.value.trim();
            
            if (address) {
                const hasNumbers = /\d/.test(address);
                const startsWithCapital = /^[A-Z]/.test(address);
                
                if (hasNumbers) {
                    showError(this, 'Numbers are not allowed in address');
                } else if (!startsWithCapital) {
                    showError(this, 'Address must start with a capital letter');
                } else {
                    clearError(this);
                }
            } else {
                clearError(this);
            }
        });
        
        // Auto-capitalize first letter
        addressInput.addEventListener('input', function() {
            if (this.value.length === 1) {
                this.value = this.value.charAt(0).toUpperCase();
            }
            
            // Clear error on input if valid
            if (this.classList.contains('border-red-500')) {
                const address = this.value.trim();
                if (address) {
                    const hasNumbers = /\d/.test(address);
                    const startsWithCapital = /^[A-Z]/.test(address);
                    if (!hasNumbers && startsWithCapital) {
                        clearError(this);
                    }
                }
            }
        });
    }
    
    // Age validation
    const ageInput = document.querySelector('input[name="age"]');
    if (ageInput) {
        ageInput.addEventListener('blur', function() {
            const age = parseInt(this.value);
            
            if (age && (age < 16 || age > 65)) {
                showError(this, 'Age must be between 16 and 65');
            } else {
                clearError(this);
            }
        });
        
        ageInput.addEventListener('input', function() {
            if (this.classList.contains('border-red-500')) {
                const age = parseInt(this.value);
                if (age >= 16 && age <= 65) {
                    clearError(this);
                }
            }
        });
    }
    
    // Name validation - no numbers or special characters allowed
    const nameInputs = document.querySelectorAll('input[name="fname"], input[name="lname"], input[name="person_contact"]');
    nameInputs.forEach(input => {
        input.addEventListener('input', function() {
            const name = this.value;
            const hasNumbers = /\d/.test(name);
            const hasSpecialChars = /[!@#$%^&*()_+=\[\]{};':"\\|,.<>\/?`~]/.test(name);
            
            if (hasNumbers) {
                showError(this, 'Numbers are not allowed in name');
            } else if (hasSpecialChars) {
                showError(this, 'Special characters are not allowed in name');
            } else {
                clearError(this);
            }
        });
        
        // Prevent typing numbers and special characters
        input.addEventListener('keypress', function(e) {
            const char = String.fromCharCode(e.which);
            // Only allow letters, spaces, hyphens, and apostrophes (for names like O'Brien or Mary-Jane)
            if (!/[a-zA-Z\s\-']/.test(char)) {
                e.preventDefault();
            }
        });
    });
    
    console.log('All validations initialized');
});
</script>
@endpush

@endsection
