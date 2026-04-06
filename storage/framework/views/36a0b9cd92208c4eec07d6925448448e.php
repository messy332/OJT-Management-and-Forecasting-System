<?php $__env->startSection('content'); ?>
<div class="py-8 bg-gray-50 min-h-screen">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-16 h-16 bg-gradient-to-br from-blue-400 to-blue-600 rounded-full flex items-center justify-center mr-4">
                            <span class="text-white font-bold text-xl">
                                <?php echo e(substr($student->fname ?? 'S', 0, 1)); ?><?php echo e(substr($student->lname ?? '', 0, 1)); ?>

                            </span>
                        </div>
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900">
                                <?php echo e($student->fname); ?> <?php echo e($student->lname); ?>

                            </h1>
                            <p class="text-gray-600">Student Profile</p>
                            <?php if($user->needsPasswordChange()): ?>
                                <div class="mt-2">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                        </svg>
                                        Password Change Required
                                    </span>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <?php if($user->needsPasswordChange()): ?>
        <!-- Password Change Alert -->
        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6 mb-6">
            <div class="flex items-start">
                <svg class="w-6 h-6 text-yellow-600 mr-3 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                </svg>
                <div class="flex-1">
                    <h3 class="text-lg font-semibold text-yellow-800 mb-2">Password Change Required</h3>
                    <p class="text-yellow-700 mb-4">
                        For security reasons, you must change your default password before accessing other features of the system.
                    </p>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Password Change Form -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">
                        <?php if($user->is_default_password): ?>
                            Set New Password
                        <?php else: ?>
                            Change Password
                        <?php endif; ?>
                    </h2>

                    <form method="POST" action="<?php echo e(route('students.password.change')); ?>">
                        <?php echo csrf_field(); ?>

                        <!-- New Password -->
                        <div class="mb-4">
                            <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                                New Password
                            </label>
                            <input type="password" 
                                   id="password" 
                                   name="password" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                   required>
                            <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            
                            <!-- Password Strength Indicator -->
                            <div id="passwordStrength" class="mt-2 hidden">
                                <div class="flex items-center gap-2 mb-1">
                                    <div class="flex-1 h-2 bg-gray-200 rounded-full overflow-hidden">
                                        <div id="strengthBar" class="h-full transition-all duration-300"></div>
                                    </div>
                                    <span id="strengthText" class="text-sm font-medium"></span>
                                </div>
                                <ul id="strengthRequirements" class="text-xs space-y-1">
                                    <li id="req-length" class="text-gray-500">
                                        <span class="inline-block w-4">✗</span> At least 8 characters
                                    </li>
                                    <li id="req-letters" class="text-gray-500">
                                        <span class="inline-block w-4">✗</span> Contains letters
                                    </li>
                                    <li id="req-numbers" class="text-gray-500">
                                        <span class="inline-block w-4">✗</span> Contains numbers (Medium)
                                    </li>
                                    <li id="req-special" class="text-gray-500">
                                        <span class="inline-block w-4">✗</span> Contains special characters (Strong)
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <!-- Confirm Password -->
                        <div class="mb-6">
                            <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">
                                Confirm New Password
                            </label>
                            <input type="password" 
                                   id="password_confirmation" 
                                   name="password_confirmation" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                   required>
                        </div>

                        <button type="submit" 
                                class="w-full inline-flex items-center justify-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-200">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v-2H7v-2H4a1 1 0 01-1-1v-4c0-2.632 2.122-5.367 5.5-5.5L17 7z"></path>
                            </svg>
                            <?php if($user->is_default_password): ?>
                                Set Password
                            <?php else: ?>
                                Change Password
                            <?php endif; ?>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Profile Information -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Profile Information</h2>

                    <form method="POST" action="<?php echo e(route('students.profile.update')); ?>">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PUT'); ?>

                        <!-- Student ID -->
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Student ID</label>
                            <input type="text" 
                                   value="<?php echo e($student->student_id); ?>" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-50" 
                                   readonly>
                        </div>

                        <!-- Name -->
                        <div class="grid grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">First Name</label>
                                <input type="text" 
                                       value="<?php echo e($student->fname); ?>" 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-50" 
                                       readonly>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Last Name</label>
                                <input type="text" 
                                       value="<?php echo e($student->lname); ?>" 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-50" 
                                       readonly>
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="mb-4">
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                            <input type="email" 
                                   id="email" 
                                   name="email" 
                                   value="<?php echo e(old('email', $student->email)); ?>" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            <p id="emailError" class="mt-1 text-sm text-red-600 hidden"></p>
                        </div>

                        <!-- Phone -->
                        <div class="mb-4">
                            <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Phone</label>
                            <input type="text" 
                                   id="phone" 
                                   name="phone" 
                                   value="<?php echo e(old('phone', $student->phone)); ?>" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            <p id="phoneError" class="mt-1 text-sm text-red-600 hidden"></p>
                        </div>

                        <!-- Address -->
                        <div class="mb-6">
                            <label for="address" class="block text-sm font-medium text-gray-700 mb-2">Address</label>
                            <textarea id="address" 
                                      name="address" 
                                      rows="3" 
                                      class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"><?php echo e(old('address', $student->address)); ?></textarea>
                            <?php $__errorArgs = ['address'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            <p id="addressError" class="mt-1 text-sm text-red-600 hidden"></p>
                        </div>

                        <button type="submit" 
                                class="w-full inline-flex items-center justify-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors duration-200">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Update Profile
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <?php if($schoolInfo || $ojtInfo): ?>
        <!-- Additional Information -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mt-6">
            <div class="p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Academic Information</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <?php if($schoolInfo): ?>
                    <div>
                        <h3 class="text-md font-medium text-gray-700 mb-3">School Information</h3>
                        <div class="space-y-2 text-sm">
                            <div><span class="font-medium">Course:</span> <?php echo e($schoolInfo->course); ?></div>
                            <div><span class="font-medium">Year Level:</span> <?php echo e($schoolInfo->year_level); ?></div>
                            <div><span class="font-medium">School:</span> <?php echo e($schoolInfo->school_name); ?></div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if($ojtInfo): ?>
                    <div>
                        <h3 class="text-md font-medium text-gray-700 mb-3">OJT Information</h3>
                        <div class="space-y-2 text-sm">
                            <div><span class="font-medium">Office:</span> <?php echo e($ojtInfo->assigned_office); ?></div>
                            <div><span class="font-medium">Status:</span> 
                                <span class="px-2 py-1 text-xs rounded-full
                                    <?php if($ojtInfo->ojt_status == 'Completed'): ?> bg-green-100 text-green-800
                                    <?php elseif($ojtInfo->ojt_status == 'Ongoing'): ?> bg-blue-100 text-blue-800
                                    <?php else: ?> bg-yellow-100 text-yellow-800 <?php endif; ?>">
                                    <?php echo e($ojtInfo->ojt_status); ?>

                                </span>
                            </div>
                            <div><span class="font-medium">Supervisor:</span> <?php echo e($ojtInfo->supervisor_fname); ?></div>
                            <div><span class="font-medium">Hours:</span> <?php echo e($ojtInfo->hours_rendered); ?>/<?php echo e($ojtInfo->required_ojt_hours); ?></div>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <?php if(!$user->needsPasswordChange()): ?>
        <!-- Navigation -->
        <div class="mt-6 text-center">
            <a href="<?php echo e(route('ojt.dashboard')); ?>" 
               class="inline-flex items-center px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-200">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5a2 2 0 012-2h2a2 2 0 012 2v2H8V5z"></path>
                </svg>
                Go to Dashboard
            </a>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const passwordInput = document.getElementById('password');
    const strengthIndicator = document.getElementById('passwordStrength');
    const strengthBar = document.getElementById('strengthBar');
    const strengthText = document.getElementById('strengthText');
    
    // Password strength checker
    passwordInput.addEventListener('input', function() {
        const password = this.value;
        
        if (password.length === 0) {
            strengthIndicator.classList.add('hidden');
            return;
        }
        
        strengthIndicator.classList.remove('hidden');
        
        // Check requirements
        const hasLength = password.length >= 8;
        const hasLetters = /[a-zA-Z]/.test(password);
        const hasNumbers = /[0-9]/.test(password);
        const hasSpecial = /[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/.test(password);
        
        // Update requirement indicators
        updateRequirement('req-length', hasLength);
        updateRequirement('req-letters', hasLetters);
        updateRequirement('req-numbers', hasNumbers);
        updateRequirement('req-special', hasSpecial);
        
        // Calculate strength
        let strength = 0;
        let strengthLabel = '';
        let strengthColor = '';
        
        if (hasLength && hasLetters && !hasNumbers && !hasSpecial) {
            // Weak: Only letters
            strength = 33;
            strengthLabel = 'Weak';
            strengthColor = 'bg-red-500';
        } else if (hasLength && hasLetters && hasNumbers && !hasSpecial) {
            // Medium: Letters + Numbers
            strength = 66;
            strengthLabel = 'Medium';
            strengthColor = 'bg-yellow-500';
        } else if (hasLength && hasLetters && hasNumbers && hasSpecial) {
            // Strong: Letters + Numbers + Special
            strength = 100;
            strengthLabel = 'Strong';
            strengthColor = 'bg-green-500';
        } else if (hasLength) {
            // Partial progress
            strength = 20;
            strengthLabel = 'Too Weak';
            strengthColor = 'bg-red-400';
        } else {
            strength = 10;
            strengthLabel = 'Too Short';
            strengthColor = 'bg-red-300';
        }
        
        // Update UI
        strengthBar.style.width = strength + '%';
        strengthBar.className = 'h-full transition-all duration-300 ' + strengthColor;
        strengthText.textContent = strengthLabel;
        strengthText.className = 'text-sm font-medium ' + getTextColor(strengthLabel);
    });
    
    function updateRequirement(id, met) {
        const element = document.getElementById(id);
        if (met) {
            element.classList.remove('text-gray-500');
            element.classList.add('text-green-600');
            element.querySelector('span').textContent = '✓';
        } else {
            element.classList.remove('text-green-600');
            element.classList.add('text-gray-500');
            element.querySelector('span').textContent = '✗';
        }
    }
    
    function getTextColor(label) {
        switch(label) {
            case 'Strong': return 'text-green-600';
            case 'Medium': return 'text-yellow-600';
            case 'Weak': return 'text-red-600';
            case 'Too Weak': return 'text-red-500';
            case 'Too Short': return 'text-red-400';
            default: return 'text-gray-600';
        }
    }
    
    // Profile Information Validation
    const emailInput = document.getElementById('email');
    const phoneInput = document.getElementById('phone');
    const addressInput = document.getElementById('address');
    const emailError = document.getElementById('emailError');
    const phoneError = document.getElementById('phoneError');
    const addressError = document.getElementById('addressError');
    
    // Email validation
    if (emailInput) {
        emailInput.addEventListener('blur', function() {
            const email = this.value.trim();
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            
            if (email && !emailRegex.test(email)) {
                emailError.textContent = 'Invalid email address';
                emailError.classList.remove('hidden');
                this.classList.add('border-red-500');
            } else {
                emailError.classList.add('hidden');
                this.classList.remove('border-red-500');
            }
        });
    }
    
    // Phone validation - only numbers allowed
    if (phoneInput) {
        phoneInput.addEventListener('input', function() {
            const phone = this.value;
            const hasLetters = /[a-zA-Z]/.test(phone);
            
            if (hasLetters) {
                phoneError.textContent = 'Characters are not allowed in phone number';
                phoneError.classList.remove('hidden');
                this.classList.add('border-red-500');
            } else {
                phoneError.classList.add('hidden');
                this.classList.remove('border-red-500');
            }
        });
        
        // Remove non-numeric characters
        phoneInput.addEventListener('keypress', function(e) {
            const char = String.fromCharCode(e.which);
            if (!/[0-9+\-() ]/.test(char)) {
                e.preventDefault();
            }
        });
    }
    
    // Address validation - no numbers, must start with capital letter
    if (addressInput) {
        addressInput.addEventListener('blur', function() {
            const address = this.value.trim();
            
            if (address) {
                const hasNumbers = /\d/.test(address);
                const startsWithCapital = /^[A-Z]/.test(address);
                
                if (hasNumbers) {
                    addressError.textContent = 'Numbers are not allowed in address';
                    addressError.classList.remove('hidden');
                    this.classList.add('border-red-500');
                } else if (!startsWithCapital) {
                    addressError.textContent = 'Address must start with a capital letter';
                    addressError.classList.remove('hidden');
                    this.classList.add('border-red-500');
                } else {
                    addressError.classList.add('hidden');
                    this.classList.remove('border-red-500');
                }
            } else {
                addressError.classList.add('hidden');
                this.classList.remove('border-red-500');
            }
        });
        
        // Auto-capitalize first letter
        addressInput.addEventListener('input', function() {
            if (this.value.length === 1) {
                this.value = this.value.charAt(0).toUpperCase();
            }
        });
    }
});
</script>
<?php $__env->stopPush(); ?>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\parpa\Documents\Project-System\01-CapstoneProject\resources\views/students/profile.blade.php ENDPATH**/ ?>