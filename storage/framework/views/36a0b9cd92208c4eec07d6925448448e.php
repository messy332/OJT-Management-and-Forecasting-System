<?php $__env->startSection('content'); ?>
<div class="min-h-screen bg-slate-50 py-8 px-4 sm:px-6">
    <div class="max-w-5xl mx-auto space-y-6">

        
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-blue-500 to-blue-700 flex items-center justify-center shadow-md flex-shrink-0">
                <span class="text-white font-bold text-lg tracking-wide">
                    <?php echo e(substr($student->fname ?? 'S', 0, 1)); ?><?php echo e(substr($student->lname ?? '', 0, 1)); ?>

                </span>
            </div>
            <div>
                <h1 class="text-xl font-semibold text-slate-800"><?php echo e($student->fname); ?> <?php echo e($student->lname); ?></h1>
                <p class="text-sm text-slate-500">Student &middot; <?php echo e($student->student_id); ?></p>
            </div>
            <?php if($user->needsPasswordChange()): ?>
                <span class="ml-auto inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium bg-amber-100 text-amber-700 border border-amber-200">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                    </svg>
                    Password change required
                </span>
            <?php endif; ?>
        </div>

        
        <?php if($user->needsPasswordChange()): ?>
        <div class="rounded-xl border border-amber-200 bg-amber-50 p-4 flex gap-3">
            <svg class="w-5 h-5 text-amber-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"/>
            </svg>
            <div>
                <p class="text-sm font-medium text-amber-800">Action required</p>
                <p class="text-sm text-amber-700 mt-0.5">You must set a new password before accessing other features of the system.</p>
            </div>
        </div>
        <?php endif; ?>

        
        <?php if(session('success')): ?>
        <div class="rounded-xl border border-green-200 bg-green-50 p-4 flex gap-3">
            <svg class="w-5 h-5 text-green-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            <p class="text-sm text-green-700"><?php echo e(session('success')); ?></p>
        </div>
        <?php endif; ?>

        <?php if(session('error')): ?>
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 flex gap-3">
            <svg class="w-5 h-5 text-red-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
            <p class="text-sm text-red-700"><?php echo e(session('error')); ?></p>
        </div>
        <?php endif; ?>

        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

            
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 flex items-center gap-2">
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v-2H7v-2H4a1 1 0 01-1-1v-4c0-2.632 2.122-5.367 5.5-5.5L17 7z"/>
                    </svg>
                    <h2 class="text-sm font-semibold text-slate-700">
                        <?php echo e($user->is_default_password ? 'Set New Password' : 'Change Password'); ?>

                    </h2>
                </div>
                <div class="p-6">
                    <form method="POST" action="<?php echo e(route('students.password.change')); ?>" class="space-y-4">
                        <?php echo csrf_field(); ?>

                        
                        <div>
                            <label for="password" class="block text-xs font-medium text-slate-600 mb-1.5">New Password</label>
                            <div class="relative" style="position: relative;">
                                <input type="password" id="password" name="password" required
                                    autocomplete="new-password"
                                    class="w-full px-3 py-2 pr-9 text-sm rounded-lg border border-slate-200 bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-400 transition [&::-ms-reveal]:hidden [&::-ms-clear]:hidden">
                                <button type="button" onclick="togglePassword('password', 'eye-password')"
                                    class="absolute inset-y-0 right-0 flex items-center justify-center w-9 text-slate-400 hover:text-slate-600 focus:outline-none" style="position: absolute; right: 0; top: 0; bottom: 0; height: 100%; display: flex; align-items: center; justify-content: center;">
                                    <svg id="eye-password" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                </button>
                            </div>
                            <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="mt-1 text-xs text-red-500"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                            
                            <div id="passwordStrength" class="mt-3 hidden">
                                <div class="flex items-center gap-2 mb-2">
                                    <div class="flex-1 h-1.5 bg-slate-100 rounded-full overflow-hidden">
                                        <div id="strengthBar" class="h-full rounded-full transition-all duration-300"></div>
                                    </div>
                                    <span id="strengthText" class="text-xs font-medium w-16 text-right"></span>
                                </div>
                                <ul class="space-y-1">
                                    <li id="req-length"  class="flex items-center gap-1.5 text-xs text-slate-400"><span id="icon-length"  class="flex-shrink-0">✗</span> At least 8 characters</li>
                                    <li id="req-letters" class="flex items-center gap-1.5 text-xs text-slate-400"><span id="icon-letters" class="flex-shrink-0">✗</span> Contains letters</li>
                                    <li id="req-numbers" class="flex items-center gap-1.5 text-xs text-slate-400"><span id="icon-numbers" class="flex-shrink-0">✗</span> Contains numbers</li>
                                    <li id="req-special" class="flex items-center gap-1.5 text-xs text-slate-400"><span id="icon-special" class="flex-shrink-0">✗</span> Contains special characters</li>
                                </ul>
                            </div>
                        </div>

                        
                        <div>
                            <label for="password_confirmation" class="block text-xs font-medium text-slate-600 mb-1.5">Confirm Password</label>
                            <div class="relative" style="position: relative;">
                                <input type="password" id="password_confirmation" name="password_confirmation" required
                                    autocomplete="new-password"
                                    class="w-full px-3 py-2 pr-9 text-sm rounded-lg border border-slate-200 bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-400 transition [&::-ms-reveal]:hidden [&::-ms-clear]:hidden">
                                <button type="button" onclick="togglePassword('password_confirmation', 'eye-confirm')"
                                    class="absolute inset-y-0 right-0 flex items-center justify-center w-9 text-slate-400 hover:text-slate-600 focus:outline-none" style="position: absolute; right: 0; top: 0; bottom: 0; height: 100%; display: flex; align-items: center; justify-content: center;">
                                    <svg id="eye-confirm" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <button type="submit"
                            class="w-full py-2.5 px-4 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors duration-150 flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            <?php echo e($user->is_default_password ? 'Set Password' : 'Update Password'); ?>

                        </button>
                    </form>
                </div>
            </div>

            
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 flex items-center gap-2">
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    <h2 class="text-sm font-semibold text-slate-700">Profile Information</h2>
                </div>
                <div class="p-6">
                    <form method="POST" action="<?php echo e(route('students.profile.update')); ?>" class="space-y-4">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PUT'); ?>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-medium text-slate-500 mb-1.5">First Name</label>
                                <input type="text" value="<?php echo e($student->fname); ?>" readonly
                                    class="w-full px-3 py-2 text-sm rounded-lg border border-slate-100 bg-slate-50 text-slate-500 cursor-not-allowed">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-slate-500 mb-1.5">Last Name</label>
                                <input type="text" value="<?php echo e($student->lname); ?>" readonly
                                    class="w-full px-3 py-2 text-sm rounded-lg border border-slate-100 bg-slate-50 text-slate-500 cursor-not-allowed">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-slate-500 mb-1.5">Student ID</label>
                            <input type="text" value="<?php echo e($student->student_id); ?>" readonly
                                class="w-full px-3 py-2 text-sm rounded-lg border border-slate-100 bg-slate-50 text-slate-500 cursor-not-allowed">
                        </div>

                        <div>
                            <label for="email" class="block text-xs font-medium text-slate-600 mb-1.5">Email</label>
                            <input type="email" id="email" name="email" value="<?php echo e(old('email', $student->email)); ?>"
                                class="w-full px-3 py-2 text-sm rounded-lg border border-slate-200 bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-400 transition">
                            <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="mt-1 text-xs text-red-500"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            <p id="emailError" class="mt-1 text-xs text-red-500 hidden"></p>
                        </div>

                        <div>
                            <label for="phone" class="block text-xs font-medium text-slate-600 mb-1.5">Phone</label>
                            <input type="text" id="phone" name="phone" value="<?php echo e(old('phone', $student->phone)); ?>"
                                class="w-full px-3 py-2 text-sm rounded-lg border border-slate-200 bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-400 transition">
                            <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="mt-1 text-xs text-red-500"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            <p id="phoneError" class="mt-1 text-xs text-red-500 hidden"></p>
                        </div>

                        <div>
                            <label for="address" class="block text-xs font-medium text-slate-600 mb-1.5">Address</label>
                            <textarea id="address" name="address" rows="2"
                                class="w-full px-3 py-2 text-sm rounded-lg border border-slate-200 bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-400 transition resize-none"><?php echo e(old('address', $student->address)); ?></textarea>
                            <?php $__errorArgs = ['address'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="mt-1 text-xs text-red-500"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <button type="submit"
                            class="w-full py-2.5 px-4 bg-slate-800 hover:bg-slate-900 text-white text-sm font-medium rounded-lg transition-colors duration-150 flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            Save Changes
                        </button>
                    </form>
                </div>
            </div>
        </div>

        
        <?php if($schoolInfo || $ojtInfo): ?>
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center gap-2">
                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                </svg>
                <h2 class="text-sm font-semibold text-slate-700">Academic Information</h2>
            </div>
            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                <?php if($schoolInfo): ?>
                <div class="space-y-3">
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">School</p>
                    <div class="space-y-2">
                        <div class="flex justify-between text-sm">
                            <span class="text-slate-500">School</span>
                            <span class="text-slate-800 font-medium text-right max-w-[60%]"><?php echo e($schoolInfo->school_name); ?></span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-slate-500">Course</span>
                            <span class="text-slate-800 font-medium"><?php echo e($schoolInfo->course); ?></span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-slate-500">Year Level</span>
                            <span class="text-slate-800 font-medium"><?php echo e($schoolInfo->year_level); ?></span>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <?php if($ojtInfo): ?>
                <div class="space-y-3">
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">OJT</p>
                    <div class="space-y-2">
                        <div class="flex justify-between text-sm">
                            <span class="text-slate-500">Office</span>
                            <span class="text-slate-800 font-medium text-right max-w-[60%]"><?php echo e($ojtInfo->assigned_office); ?></span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-slate-500">Supervisor</span>
                            <span class="text-slate-800 font-medium"><?php echo e($ojtInfo->supervisor_fname); ?></span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-slate-500">Hours</span>
                            <span class="text-slate-800 font-medium"><?php echo e($ojtInfo->hours_rendered); ?> / <?php echo e($ojtInfo->required_ojt_hours); ?></span>
                        </div>
                        <div class="flex justify-between items-center text-sm">
                            <span class="text-slate-500">Status</span>
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-medium
                                <?php if($ojtInfo->ojt_status == 'Completed'): ?> bg-green-100 text-green-700
                                <?php elseif($ojtInfo->ojt_status == 'Ongoing'): ?> bg-blue-100 text-blue-700
                                <?php else: ?> bg-amber-100 text-amber-700 <?php endif; ?>">
                                <?php echo e($ojtInfo->ojt_status); ?>

                            </span>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>

        
        <?php if(!$user->needsPasswordChange()): ?>
        <div class="flex justify-center pb-2">
            <a href="<?php echo e(route('ojt.dashboard')); ?>"
                class="inline-flex items-center gap-2 px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors duration-150">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                Go to Dashboard
            </a>
        </div>
        <?php endif; ?>

    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
// Eye toggle — swaps between eye and eye-off icon, hides browser's native reveal button via CSS
function togglePassword(inputId, iconId) {
    const input = document.getElementById(inputId);
    const icon  = document.getElementById(iconId);
    const show  = input.type === 'password';
    input.type  = show ? 'text' : 'password';
    icon.innerHTML = show
        ? `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>`
        : `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>`;
}

document.addEventListener('DOMContentLoaded', function () {
    // Password strength
    const passwordInput   = document.getElementById('password');
    const strengthIndicator = document.getElementById('passwordStrength');
    const strengthBar     = document.getElementById('strengthBar');
    const strengthText    = document.getElementById('strengthText');

    if (passwordInput) {
        passwordInput.addEventListener('input', function () {
            const val = this.value;
            if (!val.length) { strengthIndicator.classList.add('hidden'); return; }
            strengthIndicator.classList.remove('hidden');

            const hasLength  = val.length >= 8;
            const hasLetters = /[a-zA-Z]/.test(val);
            const hasNumbers = /[0-9]/.test(val);
            const hasSpecial = /[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/.test(val);

            setReq('length',  hasLength);
            setReq('letters', hasLetters);
            setReq('numbers', hasNumbers);
            setReq('special', hasSpecial);

            let pct = 0, label = '', color = '';
            if (hasLength && hasLetters && hasNumbers && hasSpecial) { pct = 100; label = 'Strong';    color = 'bg-green-500'; }
            else if (hasLength && hasLetters && hasNumbers)          { pct = 66;  label = 'Medium';    color = 'bg-yellow-400'; }
            else if (hasLength && hasLetters)                        { pct = 33;  label = 'Weak';      color = 'bg-red-400'; }
            else                                                     { pct = 15;  label = 'Too short'; color = 'bg-red-300'; }

            strengthBar.style.width = pct + '%';
            strengthBar.className = 'h-full rounded-full transition-all duration-300 ' + color;
            strengthText.textContent = label;
            strengthText.className = 'text-xs font-medium w-16 text-right ' +
                (pct === 100 ? 'text-green-600' : pct >= 66 ? 'text-yellow-600' : 'text-red-500');
        });
    }

    function setReq(id, met) {
        const li   = document.getElementById('req-' + id);
        const icon = document.getElementById('icon-' + id);
        if (!li || !icon) return;
        if (met) { li.classList.replace('text-slate-400', 'text-green-600'); icon.textContent = '✓'; }
        else     { li.classList.replace('text-green-600', 'text-slate-400'); icon.textContent = '✗'; }
    }

    // Email validation
    const emailInput = document.getElementById('email');
    const emailError = document.getElementById('emailError');
    if (emailInput) {
        emailInput.addEventListener('blur', function () {
            const ok = !this.value || /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(this.value.trim());
            toggleError(emailError, this, ok ? '' : 'Invalid email address');
        });
    }

    // Phone validation
    const phoneInput = document.getElementById('phone');
    const phoneError = document.getElementById('phoneError');
    if (phoneInput) {
        phoneInput.addEventListener('input', function () {
            const ok = !/[a-zA-Z]/.test(this.value);
            toggleError(phoneError, this, ok ? '' : 'Letters are not allowed in phone number');
        });
        phoneInput.addEventListener('keypress', function (e) {
            if (!/[0-9+\-() ]/.test(String.fromCharCode(e.which))) e.preventDefault();
        });
    }

    function toggleError(el, input, msg) {
        if (!el) return;
        if (msg) { el.textContent = msg; el.classList.remove('hidden'); input.classList.add('border-red-400'); }
        else     { el.classList.add('hidden'); input.classList.remove('border-red-400'); }
    }
});
</script>
<?php $__env->stopPush(); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\parpa\Documents\Project-System\01-CapstoneProject\resources\views/students/profile.blade.php ENDPATH**/ ?>