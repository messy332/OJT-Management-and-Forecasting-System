<x-guest-layout>
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-900">Create Account</h1>
        <p class="mt-1 text-sm text-slate-600">Set up your account to access role-based dashboards.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <div>
            <label for="name" class="block text-sm font-medium text-slate-700 mb-2">Full Name</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus autocomplete="name"
                class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30"
                placeholder="Enter your full name">
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div>
            <label for="email" class="block text-sm font-medium text-slate-700 mb-2">Email Address</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="username"
                class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30"
                placeholder="Enter your email">
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-slate-700 mb-2">Password</label>
            <input id="password" name="password" type="password" required autocomplete="new-password"
                class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30"
                placeholder="Create a password">
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-slate-700 mb-2">Confirm Password</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"
                class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30"
                placeholder="Confirm your password">
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div>
            <label for="role_id" class="block text-sm font-medium text-slate-700 mb-2">Role</label>
            <select id="role_id" name="role_id" required
                class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30">
                <option value="">Select a role</option>
                @foreach ($roles as $role)
                    <option value="{{ $role->id }}" data-slug="{{ $role->slug }}"
                        {{ old('role_id') == $role->id ? 'selected' : '' }}>
                        {{ $role->name }}
                    </option>
                @endforeach
            </select>
            <div id="roleDescription" class="mt-2 hidden text-sm text-slate-600"></div>
            <x-input-error :messages="$errors->get('role_id')" class="mt-2" />
        </div>

        <div class="flex items-start">
            <input id="terms" name="terms" type="checkbox" required
                class="mt-1 h-4 w-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
            <label for="terms" class="ml-2 text-sm text-slate-700">
                I agree to the Terms of Service and Privacy Policy.
            </label>
        </div>

        <button type="submit"
            class="w-full rounded-lg bg-green-600 px-4 py-3 font-semibold text-white transition hover:bg-green-700">
            Create Account
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-slate-600">
        Already have an account?
        <a href="{{ route('login') }}" class="font-medium text-blue-600 hover:text-blue-700">Sign in</a>
    </p>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const select = document.getElementById('role_id');
            const desc = document.getElementById('roleDescription');
            if (!select || !desc) return;

            const roleDescriptions = {
                supervisor: 'Supervises intern tasks, attendance, and performance records.',
                coordinator: 'Coordinates students, offices, and reports across internship flows.',
                hte_admin: 'Manages partner-office operations and HTE user administration.'
            };

            function updateRoleDescription() {
                const selected = select.options[select.selectedIndex];
                const slug = selected ? selected.getAttribute('data-slug') : '';
                const text = slug ? roleDescriptions[slug] || '' : '';
                if (text) {
                    desc.textContent = text;
                    desc.classList.remove('hidden');
                } else {
                    desc.textContent = '';
                    desc.classList.add('hidden');
                }
            }

            select.addEventListener('change', updateRoleDescription);
            updateRoleDescription();
        });
    </script>
</x-guest-layout>
