<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrator Dashboard — Six Mix</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo.jpeg') }}">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-950 text-slate-100 antialiased min-h-screen">

    <!-- Admin Top Bar -->
    <nav class="sticky top-0 z-40 bg-slate-950/90 backdrop-blur border-b border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <img src="{{ asset('images/logo.jpeg') }}" alt="Six Mix Logo" class="h-10 w-10 rounded-full object-cover border-2 border-amber-400">
                <div>
                    <span class="text-lg font-extrabold text-white">SIX <span class="text-amber-400">MIX</span></span>
                    <p class="text-[11px] text-amber-400 leading-none font-semibold">Administrator Control</p>
                </div>
            </a>

            <div class="hidden items-center gap-3 sm:gap-5 text-sm md:flex">
                <a href="{{ route('home') }}" class="text-slate-300 hover:text-amber-400">Public Site</a>
                <a href="{{ route('member.dashboard') }}" class="text-slate-300 hover:text-amber-400">Member View</a>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button class="text-slate-400 hover:text-white text-xs sm:text-sm">Logout</button>
                </form>
            </div>
            <button type="button" data-mobile-nav-toggle aria-controls="admin-mobile-menu" aria-expanded="false" aria-label="Open navigation menu"
                    class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-slate-700 bg-slate-900 text-slate-200 hover:border-amber-400 hover:text-amber-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-400 md:hidden">
                <svg data-menu-open-icon class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                <svg data-menu-close-icon class="hidden h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 6l12 12M18 6L6 18"/></svg>
            </button>
        </div>
        <div id="admin-mobile-menu" data-mobile-nav-panel class="hidden border-t border-slate-800 bg-slate-950/95 px-4 py-3 shadow-xl md:hidden">
            <div class="mx-auto grid max-w-7xl grid-cols-1 gap-1.5 text-sm">
                <a href="{{ route('home') }}" class="rounded-lg px-3 py-2.5 text-slate-200 hover:bg-slate-900 hover:text-amber-300">Public Site</a>
                <a href="{{ route('member.dashboard') }}" class="rounded-lg px-3 py-2.5 text-slate-200 hover:bg-slate-900 hover:text-amber-300">Member View</a>
                <form method="POST" action="{{ route('logout') }}" class="px-3 py-2">
                    @csrf
                    <button type="submit" class="font-semibold text-rose-300 hover:text-rose-200">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-10">

        @if(session('success'))
            <div data-flash-message class="bg-emerald-500/20 border border-emerald-500/60 text-emerald-200 px-4 py-3 rounded-xl text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div data-flash-message class="bg-rose-500/20 border border-rose-500/60 text-rose-200 px-4 py-3 rounded-xl text-sm">
                {{ session('error') }}
            </div>
        @endif

        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-amber-400">System Administration</span>
            <h1 class="text-3xl font-extrabold text-white mt-1">Administrator Dashboard</h1>
            <p class="text-sm text-slate-400 mt-1">Manage Six Mix members, roles, and all published activities or posts.</p>
        </div>

        <!-- Overview Cards -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <a href="#admin-members" aria-label="View all members" class="block rounded-2xl bg-slate-900 border border-slate-800 p-5 transition hover:border-amber-400/70 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-400">
                <div class="text-xs text-slate-400 uppercase font-semibold">Total Members</div>
                <div class="text-3xl font-black text-white mt-1">{{ $stats['total_members'] }}</div>
            </a>
            <a href="#admin-roles" aria-label="View admin roles" class="block rounded-2xl bg-slate-900 border border-slate-800 p-5 transition hover:border-amber-400/70 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-400">
                <div class="text-xs text-slate-400 uppercase font-semibold">Admins</div>
                <div class="text-3xl font-black text-amber-400 mt-1">{{ $stats['admins_count'] }}</div>
            </a>
            <a href="#admin-all-posts-list" aria-label="View all posts" class="block rounded-2xl bg-slate-900 border border-slate-800 p-5 transition hover:border-amber-400/70 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-400">
                <div class="text-xs text-slate-400 uppercase font-semibold">Total Posts</div>
                <div class="text-3xl font-black text-white mt-1">{{ $stats['total_posts'] }}</div>
            </a>
            <a href="#admin-featured-posts" aria-label="View featured posts" class="block rounded-2xl bg-slate-900 border border-slate-800 p-5 transition hover:border-amber-400/70 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-400">
                <div class="text-xs text-slate-400 uppercase font-semibold">Featured Posts</div>
                <div class="text-3xl font-black text-amber-400 mt-1">{{ $stats['featured_posts'] }}</div>
            </a>
        </div>
        <!-- Admin: Register New Member / User -->
<section class="bg-slate-900 border border-slate-800 rounded-2xl p-6 sm:p-8">
    <h2 class="text-xl font-bold text-white mb-1">Register New Member or User</h2>
    <p class="text-xs text-slate-400 mb-6">Create an account for a group member, moderator, or co-administrator and assign their role.</p>

    @if($errors->any())
        <div class="mb-5 bg-rose-500/20 border border-rose-500/60 text-rose-200 text-xs px-4 py-3 rounded-xl">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.users.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4 items-end">
        @csrf

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Full Name *</label>
            <input type="text" name="name" value="{{ old('name') }}" required placeholder="e.g., Jane Member"
                   class="w-full rounded-xl bg-slate-800 border border-slate-700 text-white px-4 py-2.5 text-sm">
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Email Address *</label>
            <input type="email" name="email" value="{{ old('email') }}" required placeholder="member@sixmix.org"
                   class="w-full rounded-xl bg-slate-800 border border-slate-700 text-white px-4 py-2.5 text-sm">
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Password *</label>
            <div class="relative">
                <input id="new-user-password" type="password" name="password" required minlength="8" autocomplete="new-password" placeholder="At least 8 characters"
                       class="w-full rounded-xl bg-slate-800 border border-slate-700 text-white px-4 py-2.5 pr-11 text-sm">
                <button type="button" data-password-toggle="new-user-password" aria-label="Show password" aria-pressed="false" class="absolute inset-y-0 right-0 flex items-center px-3 text-slate-400 hover:text-white">
                    <svg data-eye-show class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    <svg data-eye-hide class="hidden h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3l18 18M10.585 10.587a2 2 0 002.828 2.828M9.88 5.09A10.94 10.94 0 0112 4.9c4.478 0 8.27 2.94 9.54 7.1a10.7 10.7 0 01-2.11 3.48M6.18 6.18A10.7 10.7 0 002.46 12c1.27 4.16 5.06 7.1 9.54 7.1 1.17 0 2.3-.19 3.35-.55"/></svg>
                </button>
            </div>
        </div>

        <div>
            <label for="new-user-password-confirmation" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Confirm Password *</label>
            <div class="relative">
                <input id="new-user-password-confirmation" type="password" name="password_confirmation" required minlength="8" autocomplete="new-password" placeholder="Re-enter password"
                       class="w-full rounded-xl bg-slate-800 border border-slate-700 text-white px-4 py-2.5 pr-11 text-sm">
                <button type="button" data-password-toggle="new-user-password-confirmation" aria-label="Show password" aria-pressed="false" class="absolute inset-y-0 right-0 flex items-center px-3 text-slate-400 hover:text-white">
                    <svg data-eye-show class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    <svg data-eye-hide class="hidden h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3l18 18M10.585 10.587a2 2 0 002.828 2.828M9.88 5.09A10.94 10.94 0 0112 4.9c4.478 0 8.27 2.94 9.54 7.1a10.7 10.7 0 01-2.11 3.48M6.18 6.18A10.7 10.7 0 002.46 12c1.27 4.16 5.06 7.1 9.54 7.1 1.17 0 2.3-.19 3.35-.55"/></svg>
                </button>
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Account Role *</label>
            <select name="role" class="w-full rounded-xl bg-slate-800 border border-slate-700 text-white px-4 py-2.5 text-sm">
                <option value="member" {{ old('role') === 'member' ? 'selected' : '' }}>Member</option>
                <option value="moderator" {{ old('role') === 'moderator' ? 'selected' : '' }}>Moderator (Other)</option>
                <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Administrator</option>
            </select>
        </div>

        <div class="md:col-span-2 lg:col-span-5 flex justify-end pt-1">
            <button type="submit" class="bg-amber-400 hover:bg-amber-300 text-slate-950 font-bold px-6 py-2.5 rounded-xl text-sm transition">
                + Create Account
            </button>
        </div>
    </form>
</section>
        <!-- Members & Roles Management -->
        <section id="admin-members" class="scroll-mt-24 bg-slate-900 border border-slate-800 rounded-2xl p-6 sm:p-8">
            <h2 class="text-xl font-bold text-white mb-4">Group Members & Roles</h2>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="border-b border-slate-800 text-xs uppercase text-slate-400">
                            <th class="py-3 pr-4">Name</th>
                            <th class="py-3 px-4">Email</th>
                            <th id="admin-roles" class="scroll-mt-24 py-3 px-4">Role</th>
                            <th class="py-3 pl-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/80">
                        @foreach($members as $member)
                            <tr>
                                <td class="py-3.5 pr-4 font-semibold text-white">{{ $member->name }}</td>
                                <td class="py-3.5 px-4 text-slate-300">{{ $member->email }}</td>
                                <td class="py-3.5 px-4">
                                    <form action="{{ route('admin.users.role', $member) }}" method="POST" class="inline-flex items-center gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <select name="role" class="bg-slate-800 border border-slate-700 rounded-lg px-2.5 py-1 text-xs text-white">
                                            <option value="member" {{ $member->role === 'member' ? 'selected' : '' }}>member</option>
                                            <option value="admin" {{ $member->role === 'admin' ? 'selected' : '' }}>admin</option>
                                        </select>
                                        <button class="bg-amber-400 hover:bg-amber-300 text-slate-950 font-bold px-2.5 py-1 rounded-lg text-xs">
                                            Save
                                        </button>
                                    </form>
                                </td>
                                <td class="py-3.5 pl-4 text-right">
                                    @if($member->id !== auth()->id())
                                        <form action="{{ route('admin.users.destroy', $member) }}" method="POST" class="inline" onsubmit="return confirm('Remove this user?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="text-xs text-rose-400 hover:text-rose-300 font-semibold">Remove</button>
                                        </form>
                                    @else
                                        <span class="text-xs text-slate-500">Current Admin</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <!-- All Posts Moderation -->
        <section id="admin-posts" class="scroll-mt-24 bg-slate-900 border border-slate-800 rounded-2xl p-6 sm:p-8">
            <h2 class="text-xl font-bold text-white mb-4">All Six Mix Posts</h2>

            <div id="admin-featured-posts" class="scroll-mt-24 mb-8 rounded-xl border border-amber-400/30 bg-amber-400/5 p-4">
                <h3 class="text-sm font-bold uppercase tracking-wide text-amber-300">Featured Posts</h3>
                @if($featuredActivities->isEmpty())
                    <p class="mt-2 text-sm text-slate-400">No posts are currently featured.</p>
                @else
                    <ul class="mt-3 divide-y divide-slate-800">
                        @foreach($featuredActivities as $featuredActivity)
                            <li class="py-3 first:pt-0 last:pb-0">
                                <div class="font-semibold text-white">{{ $featuredActivity->title }}</div>
                                <p class="mt-1 text-xs leading-relaxed text-slate-400">{{ \Illuminate\Support\Str::limit($featuredActivity->description, 180) }}</p>
                                <p class="mt-1 text-[11px] text-slate-500">{{ $featuredActivity->category }} · {{ optional($featuredActivity->user)->name ?? 'Member' }}</p>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

            <div id="admin-all-posts-list" class="scroll-mt-24 overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="border-b border-slate-800 text-xs uppercase text-slate-400">
                            <th class="py-3 pr-4">Title</th>
                            <th class="py-3 px-4">Category</th>
                            <th class="py-3 px-4">Author</th>
                            <th class="py-3 pl-4 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/80">
                        @foreach($activities as $item)
                            <tr>
                                <td class="py-3.5 pr-4 font-semibold text-white">
                                    <div>{{ $item->title }}</div>
                                    <p class="mt-1 max-w-xl text-xs font-normal leading-relaxed text-slate-400">{{ \Illuminate\Support\Str::limit($item->description, 180) }}</p>
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="text-xs font-bold px-2.5 py-0.5 rounded bg-amber-400/15 text-amber-300">
                                        {{ $item->category }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-slate-300">{{ optional($item->user)->name ?? 'Member' }}</td>
                                <td class="py-3.5 pl-4 text-right">
                                    <form action="{{ route('activities.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirm('Delete this post?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-xs text-rose-400 hover:text-rose-300 font-semibold">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-6">
                {{ $activities->links() }}
            </div>
        </section>

    </main>
    @include('components.flash-behavior')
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
    </script>
</body>
</html>
