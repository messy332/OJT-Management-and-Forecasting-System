<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('Update Password') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            {{ __('Ensure your account is using a long, random password to stay secure.') }}
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-6">
        @csrf

        <div>
            <x-input-label for="update_password_current_password" :value="__('Current Password')" />
            <x-text-input id="update_password_current_password" name="current_password" type="password" class="mt-1 block w-full" autocomplete="current-password" />
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="update_password_password" :value="__('New Password')" />
            <x-text-input id="update_password_password" name="password" type="password" class="mt-1 block w-full" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
            
            <!-- Password Strength Indicator -->
            <div id="passwordStrengthProfile" class="mt-2 hidden">
                <div class="flex items-center gap-2 mb-1">
                    <div class="flex-1 h-2 bg-gray-200 rounded-full overflow-hidden">
                        <div id="strengthBarProfile" class="h-full transition-all duration-300"></div>
                    </div>
                    <span id="strengthTextProfile" class="text-sm font-medium"></span>
                </div>
                <ul id="strengthRequirementsProfile" class="text-xs space-y-1">
                    <li id="req-length-profile" class="text-gray-500">
                        <span class="inline-block w-4">✗</span> At least 8 characters
                    </li>
                    <li id="req-letters-profile" class="text-gray-500">
                        <span class="inline-block w-4">✗</span> Contains letters
                    </li>
                    <li id="req-numbers-profile" class="text-gray-500">
                        <span class="inline-block w-4">✗</span> Contains numbers (Medium)
                    </li>
                    <li id="req-special-profile" class="text-gray-500">
                        <span class="inline-block w-4">✗</span> Contains special characters (Strong)
                    </li>
                </ul>
            </div>
        </div>

        <div>
            <x-input-label for="update_password_password_confirmation" :value="__('Confirm Password')" />
            <x-text-input id="update_password_password_confirmation" name="password_confirmation" type="password" class="mt-1 block w-full" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Save') }}</x-primary-button>

            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-600"
                >{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const passwordInput = document.getElementById('update_password_password');
    const strengthIndicator = document.getElementById('passwordStrengthProfile');
    const strengthBar = document.getElementById('strengthBarProfile');
    const strengthText = document.getElementById('strengthTextProfile');
    
    if (!passwordInput) return;
    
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
        updateRequirement('req-length-profile', hasLength);
        updateRequirement('req-letters-profile', hasLetters);
        updateRequirement('req-numbers-profile', hasNumbers);
        updateRequirement('req-special-profile', hasSpecial);
        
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
        if (!element) return;
        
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
});
</script>
@endpush
