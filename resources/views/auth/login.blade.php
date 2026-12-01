<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Six Mix</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo.jpeg') }}">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-950 text-slate-100 flex items-center justify-center px-4 relative overflow-hidden">

    <div class="absolute inset-0 bg-cover bg-center opacity-20" style="background-image: url('{{ asset('images/background.jpeg') }}');"></div>
    <div class="absolute inset-0 bg-gradient-to-b from-slate-950/80 via-slate-950/90 to-slate-950"></div>

    <div class="relative z-10 w-full max-w-md bg-slate-900/95 border border-slate-800 rounded-3xl p-8 shadow-2xl">
        <div class="text-center mb-7">
            <a href="{{ route('home') }}" class="inline-flex flex-col items-center gap-2">
                <img src="{{ asset('images/logo.jpeg') }}" alt="Six Mix Logo" class="w-16 h-16 rounded-full object-cover border-2 border-amber-400">
                <span class="text-2xl font-black tracking-wide text-white">SIX <span class="text-amber-400">MIX</span></span>
            </a>
            <h1 class="text-lg font-bold text-white mt-3">Sign In to Your Account</h1>
            <p class="text-xs text-slate-400 mt-1">Access the Member Dashboard or Administrator Panel</p>
        </div>

        @if(session('success'))
            <div data-flash-message class="mb-4 bg-emerald-500/20 border border-emerald-500/60 text-emerald-200 text-xs px-4 py-3 rounded-xl">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div data-flash-message class="mb-4 bg-rose-500/20 border border-rose-500/60 text-rose-200 text-xs px-4 py-3 rounded-xl">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-4 bg-rose-500/20 border border-rose-500/60 text-rose-200 text-xs px-4 py-3 rounded-xl">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login.submit') }}" class="space-y-5">
            @csrf

            <div>
                <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Email Address</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                       placeholder="member@sixmix.org"
                       class="w-full rounded-xl bg-slate-800 border border-slate-700 focus:border-amber-400 focus:outline-none text-white px-4 py-2.5 text-sm">
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Password</label>
                <div class="relative">
                    <input type="password" id="password" name="password" required placeholder="••••••••" class="w-full rounded-xl bg-slate-800 border border-slate-700 focus:border-amber-400 focus:outline-none text-white px-4 py-2.5 text-sm pr-10">
                    <button type="button" id="password-visibility" class="absolute inset-y-0 right-0 flex items-center px-3 text-gray-400 hover:text-gray-200" aria-label="Show password" aria-pressed="false">
                        <svg id="password-eye" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        <svg id="password-eye-off" xmlns="http://www.w3.org/2000/svg" class="hidden h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.477 0-8.258-2.943-9.542-7a9.956 9.956 0 012.07-3.607M3 3l18 18"/></svg>
                    </button>
                </div>
            </div>

            <div class="flex items-center justify-between text-xs text-slate-400">
                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded bg-slate-800 border-slate-700 text-amber-400">
                    <span>Remember me</span>
                </label>
                <a href="{{ route('home') }}" class="text-amber-400 hover:text-amber-300">← Back to Home</a>
            </div>

            <button id="login-submit" type="submit"
                    class="w-full bg-amber-400 hover:bg-amber-300 text-slate-950 font-extrabold py-3 rounded-xl text-sm transition">
                <span id="login-submit-label">Sign In</span>
                <span id="login-submit-loading" class="hidden items-center justify-center gap-2">
                    <svg class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"/></svg>
                    Signing in...
                </span>
            </button>
        </form>
    </div>

    <script>
        const passwordInput = document.getElementById('password');
        const visibilityButton = document.getElementById('password-visibility');
        visibilityButton.addEventListener('click', function () {
            const isVisible = passwordInput.type === 'text';
            passwordInput.type = isVisible ? 'password' : 'text';
            visibilityButton.setAttribute('aria-pressed', String(!isVisible));
            visibilityButton.setAttribute('aria-label', isVisible ? 'Show password' : 'Hide password');
            document.getElementById('password-eye').classList.toggle('hidden', !isVisible);
            document.getElementById('password-eye-off').classList.toggle('hidden', isVisible);
        });

        document.querySelector('form').addEventListener('submit', function () {
            const button = document.getElementById('login-submit');
            button.disabled = true;
            button.classList.add('opacity-80', 'cursor-wait');
            document.getElementById('login-submit-label').classList.add('hidden');
            document.getElementById('login-submit-loading').classList.remove('hidden');
            document.getElementById('login-submit-loading').classList.add('inline-flex');
        });
    </script>
    @include('components.flash-behavior')
</body>
</html>
