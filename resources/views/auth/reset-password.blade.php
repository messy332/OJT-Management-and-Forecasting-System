<x-guest-layout>
    <form method="POST" action="{{ route('password.store') }}" class="space-y-4">
        @csrf

        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div
            class="relative mx-auto grid max-w-6xl grid-cols-1 gap-10 rounded-lg border border-slate-200 bg-white px-8 py-12 md:grid-cols-2 md:gap-0 md:px-16 md:py-20">

            <a href="{{ route('welcome') }}"
                class="absolute right-4 top-4 flex h-8 w-8 items-center justify-center rounded-full border border-slate-300 text-slate-500 transition hover:border-slate-500 hover:text-slate-800"
                title="Back to home">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </a>

            <div class="flex items-center md:border-r-2 md:border-r-black md:pr-12 lg:pr-16">
                <div class="w-full max-w-md space-y-4">
                    <h1 class="text-4xl font-bold leading-tight text-slate-900">Set New Password</h1>
                    <p class="text-lg leading-8 text-slate-700">
                        Choose a strong password for your account.
                    </p>

                    <div class="mt-8 flex justify-center overflow-hidden rounded-2xl">
                        <img src="{{ asset('images/auth/image3.png') }}" alt="Reset password illustration"
                            class="h-72 w-full max-w-lg object-contain">
                    </div>
                </div>
            </div>

            <div class="md:pl-12 lg:pl-16">
                <div class="w-full max-w-md space-y-6">
                    <div>
                        <label for="email" class="mb-2 block text-sm font-medium text-slate-700">Email Address</label>
                        <input id="email" name="email" type="email" value="{{ old('email', $request->email) }}" required autofocus
                            autocomplete="username"
                            class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30"
                            placeholder="Enter your email">
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <div>
                        <label for="password" class="mb-2 block text-sm font-medium text-slate-700">New Password</label>
                        <input id="password" name="password" type="password" required autocomplete="new-password"
                            class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30"
                            placeholder="Enter new password">
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <div>
                        <label for="password_confirmation" class="mb-2 block text-sm font-medium text-slate-700">Confirm Password</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" required
                            autocomplete="new-password"
                            class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30"
                            placeholder="Confirm new password">
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                    </div>

                    <button type="submit"
                        class="w-full rounded-lg bg-blue-600 px-4 py-3 font-semibold text-white transition hover:bg-blue-700">
                        Reset Password
                    </button>

                    <p class="text-center text-sm text-slate-600">
                        Back to
                        <a href="{{ route('login') }}" class="font-medium text-blue-600 hover:text-blue-700">Sign in</a>
                    </p>
                </div>
            </div>
        </div>
    </form>
</x-guest-layout>
