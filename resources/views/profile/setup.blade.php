<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Profile — Six Mix</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo.jpeg') }}">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-950 text-slate-100 antialiased">
    <main class="mx-auto max-w-5xl px-4 py-10 sm:px-6 lg:px-8">
        <a href="{{ route('home') }}" class="mb-8 inline-flex items-center gap-3">
            <img src="{{ asset('images/logo.jpeg') }}" alt="Six Mix" class="h-11 w-11 rounded-full border-2 border-amber-400 object-cover">
            <span class="text-lg font-extrabold text-white">SIX <span class="text-amber-400">MIX</span></span>
        </a>

        <section class="rounded-3xl border border-slate-800 bg-slate-900 p-6 shadow-2xl sm:p-9">
            <span class="text-xs font-bold uppercase tracking-widest text-amber-400">Account Profile</span>
            <h1 class="mt-2 text-3xl font-black text-white">Update your profile</h1>
            <p class="mt-2 max-w-3xl text-sm leading-relaxed text-slate-400">Confirm your contact details and add information to help Six Mix members know you. Your name, email, phone number, and gender are required. The other profile details and photo are optional.</p>

            @if($user->needsProfileSetup() && !$expired)
                <div class="mt-6 rounded-xl border border-amber-400/40 bg-amber-400/10 p-4 text-sm text-amber-100">
                    Your account setup period ends in <strong>{{ $daysRemaining }} {{ \Illuminate\Support\Str::plural('day', $daysRemaining) }}</strong> ({{ $user->profile_setup_expires_at->format('M j, Y') }}). Update your profile now, or exit to the dashboard and finish it before then.
                </div>
            @elseif($expired)
                <div role="alert" class="mt-6 rounded-xl border border-rose-500/60 bg-rose-500/15 p-4 text-sm text-rose-100">
                    Your profile setup period has ended. Complete the required details below to restore access to your account.
                </div>
            @endif

            @if(session('success'))
                <div data-flash-message class="mt-5 rounded-xl border border-emerald-500/50 bg-emerald-500/10 p-3 text-sm text-emerald-200">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div data-flash-message class="mt-5 rounded-xl border border-rose-500/50 bg-rose-500/10 p-3 text-sm text-rose-200">{{ session('error') }}</div>
            @endif
            @if($errors->any())
                <div class="mt-5 rounded-xl border border-rose-500/50 bg-rose-500/10 p-4 text-sm text-rose-200">
                    <p class="font-bold">Please check these fields:</p>
                    <ul class="mt-2 list-inside list-disc space-y-1">
                        @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                    </ul>
                </div>
            @endif

            <form id="profile-update-form" method="POST" action="{{ route('profile.setup.update') }}" enctype="multipart/form-data" class="mt-8 grid grid-cols-1 gap-5 md:grid-cols-2">
                @csrf
                @method('PUT')

                <div>
                    <label for="profile-name" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-300">Full name *</label>
                    <input id="profile-name" name="name" value="{{ old('name', $user->name) }}" required maxlength="255" autocomplete="name" class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-3 text-sm text-white focus:border-amber-400 focus:outline-none">
                    @error('name')<p class="mt-1 text-xs text-rose-300">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="profile-email" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-300">Email address *</label>
                    <input id="profile-email" type="email" name="email" value="{{ old('email', $user->email) }}" required maxlength="255" autocomplete="email" class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-3 text-sm text-white focus:border-amber-400 focus:outline-none">
                    @error('email')<p class="mt-1 text-xs text-rose-300">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="profile-phone" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-300">Phone number *</label>
                    <input id="profile-phone" type="tel" name="phone_number" value="{{ old('phone_number', $user->phone_number) }}" required maxlength="30" autocomplete="tel" placeholder="e.g. +254 7XX XXX XXX" class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-3 text-sm text-white focus:border-amber-400 focus:outline-none">
                    @error('phone_number')<p class="mt-1 text-xs text-rose-300">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="profile-gender" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-300">Gender *</label>
                    <select id="profile-gender" name="gender" required class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-3 text-sm text-white focus:border-amber-400 focus:outline-none">
                        <option value="">Choose an option</option>
                        @foreach(['Female', 'Male', 'Non-binary', 'Prefer not to say', 'Self describe'] as $gender)
                            <option value="{{ $gender }}" @selected(old('gender', $user->gender) === $gender)>{{ $gender }}</option>
                        @endforeach
                    </select>
                    @error('gender')<p class="mt-1 text-xs text-rose-300">{{ $message }}</p>@enderror
                </div>

                <div class="md:col-span-2 rounded-2xl border border-slate-800 bg-slate-950/50 p-5">
                    <h2 class="font-bold text-white">Change password <span class="text-xs font-normal text-slate-400">(optional — leave blank to keep your current password)</span></h2>
                    <div class="mt-4 grid grid-cols-1 gap-5 md:grid-cols-2">
                        @foreach([['profile-password', 'password', 'New password'], ['profile-password-confirmation', 'password_confirmation', 'Confirm new password']] as [$id, $name, $label])
                            <div>
                                <label for="{{ $id }}" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-300">{{ $label }}</label>
                                <div class="relative">
                                    <input id="{{ $id }}" type="password" name="{{ $name }}" minlength="8" autocomplete="new-password" class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-3 pr-12 text-sm text-white focus:border-amber-400 focus:outline-none">
                                    <button type="button" data-password-toggle="{{ $id }}" aria-label="Show password" aria-pressed="false" class="absolute inset-y-0 right-0 flex items-center px-3 text-slate-400 hover:text-white">
                                        <svg data-eye-show class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        <svg data-eye-hide class="hidden h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3l18 18M10.585 10.587a2 2 0 002.828 2.828M9.88 5.09A10.94 10.94 0 0112 4.9c4.478 0 8.27 2.94 9.54 7.1a10.7 10.7 0 01-2.11 3.48M6.18 6.18A10.7 10.7 0 002.46 12c1.27 4.16 5.06 7.1 9.54 7.1 1.17 0 2.3-.19 3.35-.55"/></svg>
                                    </button>
                                </div>
                                @error($name)<p class="mt-1 text-xs text-rose-300">{{ $message }}</p>@enderror
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="md:col-span-2 rounded-2xl border border-slate-800 bg-slate-950/50 p-5">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
                        <img id="profile-photo-preview" src="{{ $user->profile_photo_path ? asset('storage/'.$user->profile_photo_path) : asset('images/logo.jpeg') }}" alt="Profile photo preview" class="h-20 w-20 rounded-full border-2 border-amber-400 object-cover">
                        <div class="flex-1">
                            <label for="profile-photo" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-300">Profile photo (optional)</label>
                            <input id="profile-photo" type="file" name="profile_photo" accept="image/*" class="w-full text-sm text-slate-300 file:mr-3 file:rounded-lg file:border-0 file:bg-slate-700 file:px-4 file:py-2 file:font-semibold file:text-white hover:file:bg-slate-600">
                            <p class="mt-1 text-xs text-slate-500">Choose an image from your device. Your saved photo remains until you upload another one.</p>
                            @error('profile_photo')<p class="mt-1 text-xs text-rose-300">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </div>

                <div>
                    <label for="birth-year-range" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-300">Age range (optional)</label>
                    <select id="birth-year-range" name="birth_year_range" class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-3 text-sm text-white focus:border-amber-400 focus:outline-none">
                        <option value="">Choose an option</option>
                        @foreach(['Under 18', '18–24', '25–34', '35–44', '45–54', '55+', 'Prefer not to say'] as $range)
                            <option value="{{ $range }}" @selected(old('birth_year_range', $user->birth_year_range) === $range)>{{ $range }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="study-level" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-300">Level of study (optional)</label>
                    <select id="study-level" name="study_level" class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-3 text-sm text-white focus:border-amber-400 focus:outline-none">
                        <option value="">Choose an option</option>
                        @foreach(['Secondary', 'Certificate', 'Diploma', 'Undergraduate', 'Postgraduate', 'Other', 'Not currently studying'] as $level)
                            <option value="{{ $level }}" @selected(old('study_level', $user->study_level) === $level)>{{ $level }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="occupation" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-300">Occupation (optional)</label>
                    <input id="occupation" name="occupation" value="{{ old('occupation', $user->occupation) }}" maxlength="120" class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-3 text-sm text-white focus:border-amber-400 focus:outline-none">
                </div>
                <div>
                    <label for="course" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-300">Course or subject (optional)</label>
                    <input id="course" name="course" value="{{ old('course', $user->course) }}" maxlength="120" class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-3 text-sm text-white focus:border-amber-400 focus:outline-none">
                </div>
                <div>
                    <label for="location" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-300">Location (optional)</label>
                    <input id="location" name="location" value="{{ old('location', $user->location) }}" maxlength="120" autocomplete="address-level2" class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-3 text-sm text-white focus:border-amber-400 focus:outline-none">
                </div>
                <div>
                    <label for="skills" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-300">What are you good at? (optional)</label>
                    <input id="skills" name="skills" value="{{ old('skills', $user->skills) }}" maxlength="1000" placeholder="e.g. coding, design, writing, organizing" class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-3 text-sm text-white focus:border-amber-400 focus:outline-none">
                </div>
                <div class="md:col-span-2">
                    <label for="bio" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-300">About you (optional)</label>
                    <textarea id="bio" name="bio" rows="3" maxlength="1000" class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-3 text-sm text-white focus:border-amber-400 focus:outline-none">{{ old('bio', $user->bio) }}</textarea>
                </div>

            </form>

            <div class="mt-5 flex flex-col-reverse gap-3 border-t border-slate-800 pt-5 sm:flex-row sm:items-center sm:justify-between">
                @if($user->needsProfileSetup() && !$expired)
                    <form method="POST" action="{{ route('profile.setup.exit') }}">
                        @csrf
                        <button type="submit" class="w-full rounded-xl border border-slate-700 px-5 py-3 text-sm font-semibold text-slate-300 hover:bg-slate-800 sm:w-auto">Exit to dashboard for now</button>
                    </form>
                @else
                    <a href="{{ route('member.dashboard') }}" class="text-center text-sm font-semibold text-slate-400 hover:text-white sm:text-left">Back to dashboard</a>
                @endif
                <button type="submit" form="profile-update-form" class="rounded-xl bg-amber-400 px-6 py-3 text-sm font-extrabold text-slate-950 hover:bg-amber-300">Update Profile</button>
            </div>
        </section>
    </main>

    <script>
        document.querySelectorAll('[data-password-toggle]').forEach(function (toggle) {
            toggle.addEventListener('click', function () {
                const input = document.getElementById(toggle.dataset.passwordToggle);
                if (!input) return;
                const show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                toggle.setAttribute('aria-pressed', String(show));
                toggle.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
                toggle.querySelector('[data-eye-show]').classList.toggle('hidden', show);
                toggle.querySelector('[data-eye-hide]').classList.toggle('hidden', !show);
            });
        });
        const photoInput = document.getElementById('profile-photo');
        const photoPreview = document.getElementById('profile-photo-preview');
        if (photoInput && photoPreview) photoInput.addEventListener('change', function () {
            if (photoInput.files && photoInput.files[0]) photoPreview.src = URL.createObjectURL(photoInput.files[0]);
        });
    </script>
    @include('components.flash-behavior')
</body>
</html>
