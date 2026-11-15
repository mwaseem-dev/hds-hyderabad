<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="mb-6 text-center">
        <span class="inline-block px-3 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-widest bg-hds-sky2 text-hds-navy mb-2">
            Operations Portal
        </span>
        <h1 class="font-heading text-2xl font-extrabold text-hds-ink">Admin Sign In</h1>
        <p class="text-xs text-hds-muted mt-1">Home Delivery Services Hyderabad</p>
    </div>

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="block font-heading font-bold text-xs uppercase tracking-wider text-hds-ink mb-1">
                {{ __('Email Address') }}
            </label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                   class="w-full px-4 py-3 rounded-xl border-2 border-hds-line bg-hds-bg text-hds-ink placeholder-slate-400 focus:border-hds-red focus:ring-0 focus:outline-none transition text-sm">
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block font-heading font-bold text-xs uppercase tracking-wider text-hds-ink mb-1">
                {{ __('Password') }}
            </label>
            <input id="password" type="password" name="password" required autocomplete="current-password"
                   class="w-full px-4 py-3 rounded-xl border-2 border-hds-line bg-hds-bg text-hds-ink placeholder-slate-400 focus:border-hds-red focus:ring-0 focus:outline-none transition text-sm">
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>

        <!-- Remember Me -->
        <div class="block pt-1">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me" type="checkbox" class="rounded border-2 border-hds-line text-hds-navy shadow-xs focus:ring-0" name="remember">
                <span class="ms-2 text-xs font-semibold text-hds-muted">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="pt-2">
            <button type="submit" class="w-full hds-btn hds-btn-sun justify-center py-3 text-sm">
                {{ __('Log in to Admin') }}
            </button>
        </div>
    </form>
</x-guest-layout>
