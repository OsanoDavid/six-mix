<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Member Dashboard — Six Mix</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo.jpeg') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @keyframes reveal-up { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: translateY(0); } }
        .page-reveal { opacity: 0; animation: reveal-up .45s ease-out forwards; }
        @media (prefers-reduced-motion: reduce) { .page-reveal { opacity: 1; animation: none; } }
    </style>
</head>
<body class="bg-slate-950 text-slate-100 antialiased min-h-screen flex flex-col">

    <div id="page-loading" class="hidden fixed inset-0 z-[100] flex items-center justify-center bg-slate-950/90 backdrop-blur-sm transition-opacity duration-300" role="status" aria-live="polite">
        <div class="flex items-center gap-3 text-sm font-semibold text-slate-200">
            <svg class="h-5 w-5 animate-spin text-amber-400" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"/></svg>
            Loading Six Mix...
        </div>
    </div>

    @php
        $avatarUrl = $user->profile_photo_path
            ? asset('storage/' . $user->profile_photo_path)
            : asset('images/logo.jpeg');
        $roleLabel = ucfirst($user->role ?? 'member');
    @endphp

    <!-- Expanded Navigation Bar with Profile Dropdown -->
    <nav class="sticky top-0 z-40 bg-slate-950/90 backdrop-blur-md border-b border-slate-800/90">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <!-- Brand -->
            <a href="{{ route('home') }}" class="flex items-center gap-3 shrink-0">
                <img src="{{ asset('images/logo.jpeg') }}" alt="Six Mix Logo" class="h-10 w-10 rounded-full object-cover border-2 border-amber-400">
                <div>
                    <span class="text-lg font-extrabold tracking-wide text-white">SIX <span class="text-amber-400">MIX</span></span>
                    <p class="text-[11px] text-amber-400 leading-none font-medium">Member Hub</p>
                </div>
            </a>

            <!-- Expanded Primary Nav Links -->
            <div class="hidden xl:flex items-center gap-5 text-sm font-medium">
                <a href="{{ route('member.dashboard') }}" class="text-amber-400 font-semibold">Dashboard</a>
                <a href="{{ route('hub.show', 'revision') }}" class="text-slate-300 hover:text-amber-400 transition">Reading</a>
                <a href="{{ route('hub.show', 'discussions') }}" class="text-slate-300 hover:text-amber-400 transition">Discussion</a>
                <a href="{{ route('gallery') }}" class="text-slate-300 hover:text-amber-400 transition">Gallery</a>
                <a href="{{ route('hub.show', 'revision') }}" class="text-slate-300 hover:text-amber-400 transition">Revision</a>
                <a href="{{ route('hub.show', 'coding') }}" class="text-slate-300 hover:text-amber-400 transition">Coding</a>
                <a href="{{ route('hub.show', 'social') }}" class="text-slate-300 hover:text-amber-400 transition">Activities</a>
                <a href="#create-post-section" class="text-slate-300 hover:text-amber-400 transition">Publish</a>
                <a href="{{ route('home') }}" class="text-slate-400 hover:text-white transition">Public Site</a>
            </div>

            <!-- Right Controls: Quick Publish + Profile Picture & Dropdown Arrow -->
            <div class="flex items-center gap-3 shrink-0">
                <button type="button" id="mobile-menu-btn" aria-expanded="false" aria-controls="mobile-menu" aria-label="Open navigation menu"
                        class="xl:hidden inline-flex h-10 w-10 items-center justify-center rounded-xl border border-slate-700 bg-slate-900 text-slate-200 hover:border-amber-400/60 hover:text-amber-400 transition">
                    <svg id="mobile-menu-icon-open" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    <svg id="mobile-menu-icon-close" class="hidden h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 6l12 12M18 6L6 18"/></svg>
                </button>
                <button type="button" id="new-post-btn"
                   class="hidden sm:inline-flex items-center gap-1.5 bg-amber-400 hover:bg-amber-300 text-slate-950 font-bold px-3.5 py-2 rounded-xl text-xs transition shadow-sm shadow-amber-400/20">
                    <span>+ New Post</span>
                </button>

                <!-- Profile Picture + Down Arrow Dropdown -->
                <div class="relative" id="profile-menu-wrapper">
                    <button type="button" id="profile-menu-btn" aria-expanded="false" aria-haspopup="true"
                            class="flex items-center gap-2.5 pl-1.5 pr-3 py-1 rounded-full bg-slate-900 hover:bg-slate-800 border border-slate-700/90 hover:border-amber-400/60 transition focus:outline-none">
                        <img src="{{ $avatarUrl }}" alt="{{ $user->name }}"
                             class="h-8 w-8 rounded-full object-cover border border-amber-400">
                        <div class="hidden md:block text-left leading-tight">
                            <div class="text-xs font-bold text-white max-w-[120px] truncate">{{ $user->name }}</div>
                            <div class="text-[10px] text-amber-400 font-semibold uppercase">{{ $roleLabel }}</div>
                        </div>
                        <svg id="profile-chevron" class="w-4 h-4 text-slate-400 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <!-- Dropdown Menu -->
                    <div id="profile-dropdown"
                         class="hidden absolute right-0 mt-2 w-64 rounded-2xl bg-slate-900 border border-slate-700 shadow-2xl py-2 z-50">
                        <div class="px-4 py-3 border-b border-slate-800 flex items-center gap-3">
                            <img src="{{ $avatarUrl }}" alt="{{ $user->name }}"
                                 class="h-11 w-11 rounded-full object-cover border-2 border-amber-400 shrink-0">
                            <div class="min-w-0">
                                <p class="text-sm font-bold text-white truncate">{{ $user->name }}</p>
                                <p class="text-xs text-slate-400 truncate">{{ $user->email }}</p>
                                <span class="inline-block mt-1 text-[10px] font-bold uppercase px-2 py-0.5 rounded bg-amber-400/15 text-amber-300">
                                    {{ $roleLabel }} Account
                                </span>
                            </div>
                        </div>

                        <div class="py-1.5 text-xs">
                            <a href="{{ route('member.dashboard') }}" class="flex items-center justify-between px-4 py-2 text-slate-200 hover:bg-slate-800 hover:text-amber-400 transition">
                                <span>Member Dashboard</span>
                                <span class="text-slate-500">Home</span>
                            </a>
                            <a href="{{ route('profile.setup') }}" class="flex items-center justify-between px-4 py-2 text-slate-200 hover:bg-slate-800 hover:text-amber-400 transition">
                                <span>Update Profile</span>
                                <span class="text-slate-500">Profile</span>
                            </a>
                            <a href="#create-post-section" class="flex items-center justify-between px-4 py-2 text-slate-200 hover:bg-slate-800 hover:text-amber-400 transition">
                                <span>Publish Post / Material</span>
                                <span class="text-amber-400 font-bold">+</span>
                            </a>
                            <a href="#my-posts-section" class="flex items-center justify-between px-4 py-2 text-slate-200 hover:bg-slate-800 hover:text-amber-400 transition">
                                <span>My Published Posts</span>
                                <span class="bg-slate-800 text-slate-300 px-2 py-0.5 rounded-full text-[10px]">{{ $myPosts->count() }}</span>
                            </a>
                            <a href="{{ route('home') }}" class="flex items-center justify-between px-4 py-2 text-slate-200 hover:bg-slate-800 hover:text-amber-400 transition">
                                <span>Public Showcase</span>
                                <span class="text-slate-500">↗</span>
                            </a>
                            @if($user->isAdmin())
                                <a href="{{ route('admin.dashboard') }}" class="flex items-center justify-between px-4 py-2 text-amber-300 hover:bg-amber-400/10 font-semibold transition">
                                    <span>Administrator Panel</span>
                                    <span>Admin</span>
                                </a>
                            @endif
                        </div>

                        <div class="pt-1.5 mt-1 border-t border-slate-800 px-2">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                        class="w-full text-left px-3 py-2 rounded-xl text-xs font-semibold text-rose-400 hover:bg-rose-500/10 hover:text-rose-300 transition">
                                    Sign Out
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div id="mobile-menu" class="hidden xl:hidden border-t border-slate-800/80 bg-slate-950/95 px-4 py-3">
            <div class="grid grid-cols-2 gap-2 text-sm font-medium">
                <a href="{{ route('member.dashboard') }}" class="rounded-lg bg-amber-400/10 px-3 py-2.5 text-amber-300">Dashboard</a>
                <a href="{{ route('hub.show', 'revision') }}" class="rounded-lg px-3 py-2.5 text-slate-300 hover:bg-slate-900 hover:text-amber-400 transition">Reading</a>
                <a href="{{ route('hub.show', 'discussions') }}" class="rounded-lg px-3 py-2.5 text-slate-300 hover:bg-slate-900 hover:text-amber-400 transition">Discussion</a>
                <a href="{{ route('gallery') }}" class="rounded-lg px-3 py-2.5 text-slate-300 hover:bg-slate-900 hover:text-amber-400 transition">Gallery</a>
                <a href="{{ route('hub.show', 'revision') }}" class="rounded-lg px-3 py-2.5 text-slate-300 hover:bg-slate-900 hover:text-amber-400 transition">Revision</a>
                <a href="{{ route('hub.show', 'coding') }}" class="rounded-lg px-3 py-2.5 text-slate-300 hover:bg-slate-900 hover:text-amber-400 transition">Coding</a>
                <a href="{{ route('hub.show', 'social') }}" class="rounded-lg px-3 py-2.5 text-slate-300 hover:bg-slate-900 hover:text-amber-400 transition">Activities</a>
                <a href="#create-post-section" class="rounded-lg bg-amber-400 px-3 py-2.5 font-bold text-slate-950">+ Publish</a>
                <a href="{{ route('home') }}" class="col-span-2 rounded-lg px-3 py-2.5 text-slate-400 hover:bg-slate-900 hover:text-white transition">Public Site</a>
            </div>
        </div>
    </nav>

    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10 space-y-10">

        @if(session('success'))
            <div id="dashboard-toast" data-flash-message class="bg-emerald-500/15 border border-emerald-500/50 text-emerald-200 px-4 py-3.5 rounded-2xl text-sm flex items-center justify-between transition-opacity duration-300">
                <span>{{ session('success') }}</span>
                <button type="button" class="ml-4 text-emerald-100 hover:text-white" aria-label="Dismiss message" onclick="this.parentElement.remove()">×</button>
            </div>
        @endif

        @if(session('error'))
            <div data-flash-message class="bg-rose-500/15 border border-rose-500/50 text-rose-200 px-4 py-3.5 rounded-2xl text-sm flex items-center justify-between">
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @if($user->needsProfileSetup())
            <details class="group overflow-hidden rounded-2xl border border-rose-500/70 bg-rose-500/10 text-rose-100">
                <summary class="motion-reduce:animate-none flex cursor-pointer list-none items-center justify-between gap-3 p-4 animate-pulse focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-rose-300">
                    <span class="flex items-center gap-3">
                        <span class="relative flex h-3 w-3 shrink-0">
                            <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-rose-300 opacity-75 motion-reduce:animate-none"></span>
                            <span class="relative inline-flex h-3 w-3 rounded-full bg-rose-400"></span>
                        </span>
                        <span><strong>Profile incomplete.</strong> Click to view your account expiry reminder.</span>
                    </span>
                    <svg class="h-5 w-5 shrink-0 transition-transform group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </summary>
                <div class="border-t border-rose-500/30 px-4 pb-4 pt-3 sm:flex sm:items-center sm:justify-between sm:gap-4">
                    <p class="text-sm">
                        @if($profileDaysRemaining > 0)
                            <strong>{{ $profileDaysRemaining }} {{ \Illuminate\Support\Str::plural('day', $profileDaysRemaining) }} remain</strong> before your account expires. Update your required profile details before the five-day period ends.
                        @else
                            <strong>Your five-day profile setup period has ended.</strong> Update your profile to restore account access.
                        @endif
                    </p>
                    <a href="{{ route('profile.setup') }}" class="mt-3 inline-flex shrink-0 justify-center rounded-lg bg-rose-500 px-4 py-2.5 text-sm font-bold text-white hover:bg-rose-400 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white sm:mt-0">
                        Update Profile
                    </a>
                </div>
            </details>
        @endif

        @if($errors->any())
            <div class="bg-rose-500/15 border border-rose-500/50 text-rose-200 px-4 py-3.5 rounded-2xl text-xs">
                <p class="font-bold mb-1">Please fix the following before publishing:</p>
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Welcome Header Card with Member Profile Summary -->
        <div class="relative overflow-hidden bg-gradient-to-br from-slate-900 via-slate-900 to-amber-950/25 border border-slate-800 rounded-3xl p-6 sm:p-8 shadow-xl">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                <div class="flex items-start sm:items-center gap-4">
                    <img src="{{ $avatarUrl }}" alt="{{ $user->name }}"
                         class="h-16 w-16 rounded-2xl object-cover border-2 border-amber-400 shrink-0 shadow-md">
                    <div>
                        <div class="inline-flex items-center gap-2">
                            <span class="text-xs font-bold uppercase tracking-wider text-amber-400">Member Workspace</span>
                            <span class="text-[11px] px-2 py-0.5 rounded-full bg-slate-800 text-slate-300 border border-slate-700">{{ $roleLabel }}</span>
                        </div>
                        <h1 class="text-2xl sm:text-3xl font-black text-white mt-1">Welcome back, {{ $user->name }}</h1>
                        <p class="text-sm text-slate-400 mt-1 max-w-2xl">
                            Read materials, join academic discussions, share revision notes & code, browse the gallery, and post group activities.
                        </p>
                    </div>
                </div>

                <!-- Quick Stats -->
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 shrink-0">
                    <div class="bg-slate-950/70 border border-slate-800 rounded-2xl px-4 py-3 text-center">
                        <div class="text-2xl font-black text-amber-400">{{ $myPosts->count() }}</div>
                        <div class="text-[11px] text-slate-400 font-medium">Your Posts</div>
                    </div>
                    <div class="bg-slate-950/70 border border-slate-800 rounded-2xl px-4 py-3 text-center">
                        <div class="text-2xl font-black text-white">{{ $recentGroupPosts->count() }}</div>
                        <div class="text-[11px] text-slate-400 font-medium">Recent Feed</div>
                    </div>
                    <div class="col-span-2 sm:col-span-1 bg-slate-950/70 border border-slate-800 rounded-2xl px-4 py-3 text-center flex flex-col justify-center">
                        <a href="#create-post-section" class="text-xs font-extrabold text-amber-400 hover:text-amber-300">
                            Share Now ↓
                        </a>
                        <span class="text-[11px] text-slate-500 mt-0.5">Notes • Code • Media</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Core Sections Grid: Reading, Discussion, Gallery, Revision, Coding, Activities -->
        <section id="workspace-sections" class="space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-amber-400">Six Mix Sections</span>
                    <h2 class="text-2xl font-extrabold text-white mt-0.5">Explore & Contribute by Section</h2>
                </div>
                <p class="text-xs text-slate-400">Click a section to open its dedicated hub or click "Select Category" to target it in the post form.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                <!-- 1. Reading -->
                <div data-section-card data-section-category="Revision" class="group bg-slate-900/90 hover:bg-slate-900 border border-slate-800 hover:border-amber-400/70 rounded-2xl p-5 flex flex-col justify-between transition shadow-lg">
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-xs font-extrabold uppercase tracking-wider px-2.5 py-1 rounded-lg bg-amber-400/15 text-amber-300">01 • Reading</span>
                            <span class="text-xs text-slate-500">Books & Articles</span>
                        </div>
                        <h3 class="text-lg font-bold text-white group-hover:text-amber-400 transition">Reading & Study Picks</h3>
                        <p class="text-xs sm:text-sm text-slate-400 mt-1.5 leading-relaxed">
                            Discover reading lists, summaries, articles, and reference books that promote deep reading and habit building.
                        </p>
                    </div>
                    <div class="mt-5 pt-3 border-t border-slate-800 flex items-center justify-between text-xs">
                        <button type="button" data-select-category="Revision" class="quick-cat-btn text-amber-400 hover:text-amber-300 font-bold">
                            Use in Post Form
                        </button>
                        <a href="{{ route('hub.show', 'revision') }}" class="text-slate-200 hover:text-amber-400 font-semibold">
                            Open Hub →
                        </a>
                    </div>
                </div>

                <!-- 2. Discussion -->
                <div data-section-card data-section-category="Academic" class="group bg-slate-900/90 hover:bg-slate-900 border border-slate-800 hover:border-amber-400/70 rounded-2xl p-5 flex flex-col justify-between transition shadow-lg">
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-xs font-extrabold uppercase tracking-wider px-2.5 py-1 rounded-lg bg-sky-500/15 text-sky-300">02 • Discussion</span>
                            <span class="text-xs text-slate-500">Academic Talk</span>
                        </div>
                        <h3 class="text-lg font-bold text-white group-hover:text-amber-400 transition">Academic Discussions</h3>
                        <p class="text-xs sm:text-sm text-slate-400 mt-1.5 leading-relaxed">
                            Start topic debates, break down tough lectures, ask study questions, and compare solutions with peers.
                        </p>
                    </div>
                    <div class="mt-5 pt-3 border-t border-slate-800 flex items-center justify-between text-xs">
                        <button type="button" data-select-category="Academic" class="quick-cat-btn text-amber-400 hover:text-amber-300 font-bold">
                            Use in Post Form
                        </button>
                        <a href="{{ route('hub.show', 'discussions') }}" class="text-slate-200 hover:text-amber-400 font-semibold">
                            Open Hub →
                        </a>
                    </div>
                </div>

                <!-- 3. Gallery -->
                <div data-section-card data-section-category="Photo" class="group bg-slate-900/90 hover:bg-slate-900 border border-slate-800 hover:border-amber-400/70 rounded-2xl p-5 flex flex-col justify-between transition shadow-lg">
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-xs font-extrabold uppercase tracking-wider px-2.5 py-1 rounded-lg bg-emerald-500/15 text-emerald-300">03 • Gallery</span>
                            <span class="text-xs text-slate-500">Photos & Visuals</span>
                        </div>
                        <h3 class="text-lg font-bold text-white group-hover:text-amber-400 transition">Photo & Media Gallery</h3>
                        <p class="text-xs sm:text-sm text-slate-400 mt-1.5 leading-relaxed">
                            Browse and upload session snapshots, lab captures, event highlights, and featured visual showcases.
                        </p>
                    </div>
                    <div class="mt-5 pt-3 border-t border-slate-800 flex items-center justify-between text-xs">
                        <button type="button" data-select-category="Photo" class="quick-cat-btn text-amber-400 hover:text-amber-300 font-bold">
                            Use in Post Form
                        </button>
                        <a href="{{ route('gallery') }}" class="text-slate-200 hover:text-amber-400 font-semibold">
                            Open Gallery →
                        </a>
                    </div>
                </div>

                <!-- 4. Revision -->
                <div data-section-card data-section-category="Revision" class="group bg-slate-900/90 hover:bg-slate-900 border border-slate-800 hover:border-amber-400/70 rounded-2xl p-5 flex flex-col justify-between transition shadow-lg">
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-xs font-extrabold uppercase tracking-wider px-2.5 py-1 rounded-lg bg-purple-500/15 text-purple-300">04 • Revision</span>
                            <span class="text-xs text-slate-500">Notes & Prep</span>
                        </div>
                        <h3 class="text-lg font-bold text-white group-hover:text-amber-400 transition">Revision Materials</h3>
                        <p class="text-xs sm:text-sm text-slate-400 mt-1.5 leading-relaxed">
                            Share and download exam revision guides, condensed notes, past paper breakdowns, and study sheets.
                        </p>
                    </div>
                    <div class="mt-5 pt-3 border-t border-slate-800 flex items-center justify-between text-xs">
                        <button type="button" data-select-category="Revision" class="quick-cat-btn text-amber-400 hover:text-amber-300 font-bold">
                            Use in Post Form
                        </button>
                        <a href="{{ route('hub.show', 'revision') }}" class="text-slate-200 hover:text-amber-400 font-semibold">
                            Open Hub →
                        </a>
                    </div>
                </div>

                <!-- 5. Coding -->
                <div data-section-card data-section-category="Coding" class="group bg-slate-900/90 hover:bg-slate-900 border border-slate-800 hover:border-amber-400/70 rounded-2xl p-5 flex flex-col justify-between transition shadow-lg">
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-xs font-extrabold uppercase tracking-wider px-2.5 py-1 rounded-lg bg-amber-400/15 text-amber-300">05 • Coding</span>
                            <span class="text-xs text-slate-500">CS & Dev</span>
                        </div>
                        <h3 class="text-lg font-bold text-white group-hover:text-amber-400 transition">Computer Science & Code</h3>
                        <p class="text-xs sm:text-sm text-slate-400 mt-1.5 leading-relaxed">
                            Post algorithms, debugging walkthroughs, Laravel/Python/Java/web snippets, and project builds.
                        </p>
                    </div>
                    <div class="mt-5 pt-3 border-t border-slate-800 flex items-center justify-between text-xs">
                        <button type="button" data-select-category="Coding" class="quick-cat-btn text-amber-400 hover:text-amber-300 font-bold">
                            Use in Post Form
                        </button>
                        <a href="{{ route('hub.show', 'coding') }}" class="text-slate-200 hover:text-amber-400 font-semibold">
                            Open Hub →
                        </a>
                    </div>
                </div>

                <!-- 6. Activities & More -->
                <div data-section-card data-section-category="Activity" class="group bg-slate-900/90 hover:bg-slate-900 border border-slate-800 hover:border-amber-400/70 rounded-2xl p-5 flex flex-col justify-between transition shadow-lg">
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-xs font-extrabold uppercase tracking-wider px-2.5 py-1 rounded-lg bg-rose-500/15 text-rose-300">06 • Activities & More</span>
                            <span class="text-xs text-slate-500">Events & Promos</span>
                        </div>
                        <h3 class="text-lg font-bold text-white group-hover:text-amber-400 transition">Activities, Events & Promos</h3>
                        <p class="text-xs sm:text-sm text-slate-400 mt-1.5 leading-relaxed">
                            Coordinate group meetups, upcoming events, announcements, social hangouts, and partner promotions.
                        </p>
                    </div>
                    <div class="mt-5 pt-3 border-t border-slate-800 flex items-center justify-between text-xs">
                        <button type="button" data-select-category="Activity" class="quick-cat-btn text-amber-400 hover:text-amber-300 font-bold">
                            Use in Post Form
                        </button>
                        <a href="{{ route('hub.show', 'social') }}" class="text-slate-200 hover:text-amber-400 font-semibold">
                            Open Hub →
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Expanded Create Post & Material Studio -->
        <section id="create-post-section" class="bg-slate-900 border border-slate-800 rounded-3xl p-6 sm:p-8 shadow-xl">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-6 pb-4 border-b border-slate-800">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-amber-400">Publishing Studio</span>
                    <h2 class="text-2xl font-extrabold text-white mt-0.5">Publish New Content, Note, or Activity</h2>
                    <p class="text-xs sm:text-sm text-slate-400 mt-0.5">Share reading & revision notes, CS coding posts, photos, events, or announcements with Six Mix.</p>
                </div>
                <span id="selected-category-badge" class="self-start sm:self-auto text-xs font-bold px-3 py-1.5 rounded-xl bg-amber-400/15 text-amber-300 border border-amber-400/30">
                    Choose a post type
                </span>
            </div>

            <form id="post-form" data-loading-form action="{{ route('activities.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                @csrf
                <input type="hidden" name="return_to" value="dashboard">

                <div class="lg:col-span-2">
                    <label for="post-title" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Title *</label>
                    <input id="post-title" type="text" name="title" value="{{ old('title') }}" required
                           placeholder="e.g., Data Structures Revision Notes / Laravel Auth Walkthrough / Group Meetup"
                           class="w-full rounded-xl bg-slate-800/90 border border-slate-700 focus:border-amber-400 focus:outline-none text-white px-4 py-2.5 text-sm">
                </div>

                <div>
                    <label for="post-category" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Category / Section *</label>
                    <select id="post-category" name="category" required
                            class="w-full rounded-xl bg-slate-800/90 border border-slate-700 focus:border-amber-400 focus:outline-none text-white px-4 py-2.5 text-sm">
                        <option value="" {{ old('category') ? '' : 'selected' }}>What would you like to post?</option>
                        <option value="Academic" {{ old('category') === 'Academic' ? 'selected' : '' }}>Academic Discussion</option>
                        <option value="Revision" {{ old('category') === 'Revision' ? 'selected' : '' }}>Revision & Reading Material</option>
                        <option value="Coding" {{ old('category') === 'Coding' ? 'selected' : '' }}>Computer Science & Coding</option>
                        <option value="Activity" {{ old('category') === 'Activity' ? 'selected' : '' }}>Group Activity</option>
                        <option value="Photo" {{ old('category') === 'Photo' ? 'selected' : '' }}>Photo Highlight / Gallery</option>
                        <option value="Event" {{ old('category') === 'Event' ? 'selected' : '' }}>Upcoming Event</option>
                        <option value="Advertisement" {{ old('category') === 'Advertisement' ? 'selected' : '' }}>Advertisement / Promo</option>
                        <option value="Message" {{ old('category') === 'Message' ? 'selected' : '' }}>Normal Message</option>
                    </select>
                </div>

                <div id="message-sharing-fields" data-category-field="message" class="hidden">
                    <label for="message-sharing-method" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">How would you like to share?</label>
                    <select id="message-sharing-method" name="sharing_method" class="w-full rounded-xl bg-slate-800/90 border border-slate-700 focus:border-amber-400 focus:outline-none text-white px-4 py-2.5 text-sm">
                        <option value="system" {{ old('sharing_method', 'system') === 'system' ? 'selected' : '' }}>Post on Six Mix for members and admins</option>
                        <option value="social" {{ old('sharing_method') === 'social' ? 'selected' : '' }}>Open a social app</option>
                    </select>
                    <p class="mt-2 text-xs text-slate-400">System messages appear in the group feed, on the public site, and in the admin dashboard.</p>
                    <div id="social-app-fields" class="hidden mt-4">
                        <label for="social-app-select" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Choose an app</label>
                        <select id="social-app-select" class="w-full rounded-xl bg-slate-800/90 border border-slate-700 focus:border-amber-400 focus:outline-none text-white px-4 py-2.5 text-sm">
                            <option value="">Select a social app</option>
                            <option value="whatsapp">WhatsApp</option>
                            <option value="x">X</option>
                            <option value="facebook">Facebook</option>
                        </select>
                        <p id="social-app-help" class="mt-2 text-xs text-slate-400" aria-live="polite">Write your message below, then choose an app. WhatsApp opens the group invite and copies your draft; X opens a prefilled post.</p>
                        <a id="social-app-open-link" class="hidden mt-3 inline-flex rounded-lg border border-amber-400/50 px-4 py-2 text-sm font-semibold text-amber-300 hover:bg-amber-400/10" target="_blank" rel="noopener noreferrer">Open selected app</a>
                    </div>
                </div>

                <div data-category-field="schedule">
                    <label for="post-date" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Date</label>
                    <input id="post-date" type="date" name="activity_date" value="{{ old('activity_date') }}"
                           class="w-full rounded-xl bg-slate-800/90 border border-slate-700 focus:border-amber-400 focus:outline-none text-white px-4 py-2.5 text-sm">
                </div>

                <div data-category-field="schedule">
                    <label for="post-location" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Location / Lab / Topic Tag</label>
                    <input id="post-location" type="text" name="location" value="{{ old('location') }}"
                           placeholder="e.g., CS Lab 2, Library, Algorithms, Campus"
                           class="w-full rounded-xl bg-slate-800/90 border border-slate-700 focus:border-amber-400 focus:outline-none text-white px-4 py-2.5 text-sm">
                </div>

                <div data-category-field="materials">
                    <label for="post-attachment" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Study / Code File (Optional)</label>
                    <input id="post-attachment" type="file" name="attachment"
                           class="w-full text-xs text-slate-300 file:mr-3 file:py-2 file:px-3.5 file:rounded-lg file:border-0 file:bg-slate-700 hover:file:bg-slate-600 file:text-white file:font-semibold">
                </div>

                <div data-category-field="media" class="md:col-span-2 lg:col-span-3">
                    <label for="post-images" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Pictures / Diagrams / Screenshots</label>
                    <div class="rounded-2xl bg-slate-800/50 border border-dashed border-slate-700 p-4">
                        <input id="post-images" type="file" name="images[]" accept="image/*" multiple class="sr-only">
                        <button type="button" id="add-post-images" class="inline-flex items-center gap-2 rounded-lg bg-amber-400 px-4 py-2.5 text-sm font-bold text-slate-950 hover:bg-amber-300 transition">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v14m-7-7h14"/></svg>
                            Add pictures
                        </button>
                        <span id="post-image-count" class="ml-3 text-xs text-slate-400">0 of 10 selected</span>
                        <p id="post-image-help" class="text-[11px] text-slate-400 mt-2">Add up to 10 pictures. Select Add pictures again to include more; all will share the description below.</p>
                        <div id="image-preview-list" class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3 mt-4"></div>
                    </div>
                </div>

                <div class="md:col-span-2 lg:col-span-3">
                    <label id="post-description-label" for="post-description" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Description *</label>
                    <textarea id="post-description" name="description" rows="4" required
                              placeholder="Add details for the selected post type..."
                              class="w-full rounded-xl bg-slate-800/90 border border-slate-700 focus:border-amber-400 focus:outline-none text-white px-4 py-3 text-sm leading-relaxed">{{ old('description') }}</textarea>
                </div>

                <div class="md:col-span-2 lg:col-span-3 flex flex-col sm:flex-row sm:items-center justify-between gap-4 pt-2 border-t border-slate-800">
                    <label class="inline-flex items-center gap-2.5 text-xs sm:text-sm text-slate-300 cursor-pointer">
                        <input type="checkbox" name="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }}
                               class="w-4 h-4 rounded bg-slate-800 border-slate-700 text-amber-400">
                        <span>Pin as Featured Showcase on Six Mix</span>
                    </label>

                    <button id="publish-post-button" type="submit"
                            class="bg-amber-400 hover:bg-amber-300 text-slate-950 font-extrabold px-7 py-3 rounded-xl text-sm transition shadow-md shadow-amber-400/15">
                        Publish to Six Mix
                    </button>
                </div>
            </form>
        </section>

        <!-- Two-Column Lower Area: My Published Posts + Recent Group Pulse -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            <!-- My Published Posts (2 cols) -->
            <section id="my-posts-section" class="lg:col-span-2 bg-slate-900 border border-slate-800 rounded-3xl p-6 sm:p-8 shadow-xl">
                <div class="flex items-center justify-between gap-4 mb-5">
                    <div>
                        <h2 class="text-xl font-extrabold text-white">My Published Posts</h2>
                        <p class="text-xs text-slate-400 mt-0.5">Manage the notes, code highlights, photos, and activities you have shared.</p>
                    </div>
                    <span class="text-xs font-bold px-3 py-1 rounded-full bg-slate-800 text-amber-400 border border-slate-700">
                        {{ $myPosts->count() }} Total
                    </span>
                </div>

                @if($myPosts->isEmpty())
                    <div class="rounded-2xl bg-slate-950/60 border border-slate-800/80 p-8 text-center">
                        <p class="text-sm text-slate-400">You haven't published any posts yet.</p>
                        <a href="#create-post-section" class="inline-block mt-3 text-xs font-bold text-amber-400 hover:text-amber-300">
                            Create your first post above →
                        </a>
                    </div>
                @else
                    <div class="divide-y divide-slate-800/90">
                        @foreach($myPosts as $post)
                            <div class="py-4 first:pt-0 last:pb-0 flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                                <div class="space-y-1.5 min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="text-[11px] font-bold uppercase px-2.5 py-0.5 rounded-md bg-amber-400/15 text-amber-300">
                                            {{ $post->category }}
                                        </span>
                                        @if($post->is_featured)
                                            <span class="text-[11px] font-bold uppercase px-2 py-0.5 rounded-md bg-emerald-500/15 text-emerald-300">
                                                Featured
                                            </span>
                                        @endif
                                        <span class="text-xs text-slate-500">
                                            {{ $post->activity_date ? \Carbon\Carbon::parse($post->activity_date)->format('M d, Y') : $post->created_at->diffForHumans() }}
                                        </span>
                                        @if($post->location)
                                            <span class="text-xs text-slate-400">• {{ $post->location }}</span>
                                        @endif
                                    </div>

                                    <h3 class="text-base font-bold text-white">{{ $post->title }}</h3>
                                    <p class="text-xs sm:text-sm text-slate-400 leading-relaxed">
                                        {{ \Illuminate\Support\Str::limit($post->description, 150) }}
                                    </p>

                                    @if($post->images)
                                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 pt-2">
                                            @foreach($post->images as $imageIndex => $imagePath)
                                                <div class="min-w-0 space-y-1.5">
                                                    <a href="{{ route('activities.images.show', [$post, $imageIndex]) }}" target="_blank" rel="noopener" class="block overflow-hidden rounded-lg border border-slate-700 bg-slate-950">
                                                        <img src="{{ route('activities.images.show', [$post, $imageIndex]) }}" alt="{{ $post->title }} image {{ $imageIndex + 1 }}" class="aspect-[4/3] w-full object-cover">
                                                    </a>
                                                    <a href="{{ route('activities.images.download', [$post, $imageIndex]) }}" class="text-[10px] font-semibold text-amber-400 hover:text-amber-300">Download image {{ $imageIndex + 1 }}</a>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif

                                    @if(!empty($post->attachment_path))
                                        <a href="{{ route('activities.download', $post) }}"
                                           class="inline-flex items-center gap-1.5 text-xs font-semibold text-amber-400 hover:text-amber-300 pt-1">
                                            <span>📎 Download {{ $post->attachment_name ?? 'Attachment' }}</span>
                                        </a>
                                    @endif
                                </div>

                                <form action="{{ route('activities.destroy', $post) }}" method="POST" onsubmit="return confirm('Delete this post?')" class="shrink-0">
                                    @csrf
                                    @method('DELETE')
                                    <button class="px-3 py-1.5 rounded-lg bg-rose-500/10 hover:bg-rose-500/20 border border-rose-500/30 text-xs text-rose-400 hover:text-rose-300 font-semibold transition">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>

            <!-- Recent Six Mix Group Feed (1 col) -->
            <aside class="bg-slate-900 border border-slate-800 rounded-3xl p-6 shadow-xl h-fit">
                <h2 class="text-lg font-extrabold text-white">Recent Group Activity</h2>
                <p class="text-xs text-slate-400 mt-0.5 mb-4">Latest posts across Six Mix members.</p>

                @if($recentGroupPosts->isEmpty())
                    <p class="text-xs text-slate-500">No recent group posts yet.</p>
                @else
                    <div class="space-y-3.5">
                        @foreach($recentGroupPosts as $item)
                            <div class="p-3.5 rounded-2xl bg-slate-950/70 border border-slate-800/80 hover:border-slate-700 transition">
                                <div class="flex items-center justify-between gap-2 mb-1">
                                    <span class="text-[10px] font-bold uppercase px-2 py-0.5 rounded bg-amber-400/15 text-amber-300">
                                        {{ $item->category }}
                                    </span>
                                    <span class="text-[11px] text-slate-500">{{ $item->created_at->diffForHumans() }}</span>
                                </div>
                                <h3 class="text-sm font-bold text-white line-clamp-1">{{ $item->title }}</h3>
                                <p class="text-xs text-slate-400 mt-1 line-clamp-2">{{ $item->description }}</p>
                                <p class="text-[11px] text-slate-500 mt-2">
                                    By <span class="text-slate-300 font-medium">{{ optional($item->user)->name ?? 'Six Mix Member' }}</span>
                                </p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </aside>

        </div>

    </main>

    <footer class="border-t border-slate-800/80 py-6 text-center text-xs text-slate-500">
        © {{ date('Y') }} Six Mix — Computer Science, Reading, Revision & Community Hub.
    </footer>

    <script>
        (function () {
            const btn = document.getElementById('profile-menu-btn');
            const dropdown = document.getElementById('profile-dropdown');
            const chevron = document.getElementById('profile-chevron');
            const wrapper = document.getElementById('profile-menu-wrapper');

            if (btn && dropdown) {
                btn.addEventListener('click', function (e) {
                    e.stopPropagation();
                    const isHidden = dropdown.classList.contains('hidden');
                    dropdown.classList.toggle('hidden');
                    btn.setAttribute('aria-expanded', String(isHidden));
                    if (chevron) {
                        chevron.classList.toggle('rotate-180', isHidden);
                    }
                });

                document.addEventListener('click', function (e) {
                    if (wrapper && !wrapper.contains(e.target)) {
                        dropdown.classList.add('hidden');
                        btn.setAttribute('aria-expanded', 'false');
                        if (chevron) {
                            chevron.classList.remove('rotate-180');
                        }
                    }
                });

                document.addEventListener('keydown', function (e) {
                    if (e.key === 'Escape') {
                        dropdown.classList.add('hidden');
                        btn.setAttribute('aria-expanded', 'false');
                        if (chevron) {
                            chevron.classList.remove('rotate-180');
                        }
                    }
                });
            }

            const mobileMenuButton = document.getElementById('mobile-menu-btn');
            const mobileMenu = document.getElementById('mobile-menu');
            const mobileMenuOpenIcon = document.getElementById('mobile-menu-icon-open');
            const mobileMenuCloseIcon = document.getElementById('mobile-menu-icon-close');

            function closeMobileMenu() {
                if (!mobileMenuButton || !mobileMenu) return;
                mobileMenu.classList.add('hidden');
                mobileMenuButton.setAttribute('aria-expanded', 'false');
                mobileMenuButton.setAttribute('aria-label', 'Open navigation menu');
                mobileMenuOpenIcon.classList.remove('hidden');
                mobileMenuCloseIcon.classList.add('hidden');
            }

            if (mobileMenuButton && mobileMenu) {
                mobileMenuButton.addEventListener('click', function (event) {
                    event.stopPropagation();
                    const isOpening = mobileMenu.classList.contains('hidden');
                    mobileMenu.classList.toggle('hidden');
                    mobileMenuButton.setAttribute('aria-expanded', String(isOpening));
                    mobileMenuButton.setAttribute('aria-label', isOpening ? 'Close navigation menu' : 'Open navigation menu');
                    mobileMenuOpenIcon.classList.toggle('hidden', isOpening);
                    mobileMenuCloseIcon.classList.toggle('hidden', !isOpening);
                });

                mobileMenu.querySelectorAll('a').forEach(function (link) {
                    link.addEventListener('click', closeMobileMenu);
                });

                document.addEventListener('click', function (event) {
                    if (!mobileMenu.contains(event.target) && !mobileMenuButton.contains(event.target)) {
                        closeMobileMenu();
                    }
                });

                document.addEventListener('keydown', function (event) {
                    if (event.key === 'Escape') closeMobileMenu();
                });
            }

            // Quick category selector from the 6 section cards
            const categorySelect = document.getElementById('post-category');
            const categoryBadge = document.getElementById('selected-category-badge');
            const quickBtns = document.querySelectorAll('.quick-cat-btn');
            const pageLoading = document.getElementById('page-loading');
            const postForm = document.getElementById('post-form');
            const imageInput = document.getElementById('post-images');
            const imagePreviewList = document.getElementById('image-preview-list');
            const addImagesButton = document.getElementById('add-post-images');
            const imageCount = document.getElementById('post-image-count');
            const selectedImages = new Map();
            const previewUrls = new Map();
            const dateInput = document.getElementById('post-date');
            const locationInput = document.getElementById('post-location');

            function syncCategoryBadge() {
                if (!categorySelect || !categoryBadge) return;
                const category = categorySelect.value;
                const selectedText = categorySelect.options[categorySelect.selectedIndex]?.text || '';
                categoryBadge.textContent = category ? 'Category: ' + selectedText : 'Choose a post type';

                const hasSchedule = ['Activity', 'Event'].includes(category);
                document.querySelectorAll('[data-category-field="schedule"]').forEach(function (field) {
                    field.classList.toggle('hidden', !hasSchedule);
                });
                document.querySelectorAll('[data-category-field="materials"]').forEach(function (field) {
                    field.classList.toggle('hidden', !['Academic', 'Revision', 'Coding'].includes(category));
                });
                const messageFields = document.getElementById('message-sharing-fields');
                if (messageFields) messageFields.classList.toggle('hidden', category !== 'Message');
                if (dateInput) dateInput.required = hasSchedule;
                if (locationInput) locationInput.required = hasSchedule;
                if (imageInput) imageInput.required = category === 'Photo';

                const descriptions = {
                    Academic: ['Discussion Notes *', 'Share the question, key ideas, and points you want members to discuss.'],
                    Revision: ['Reading / Revision Summary *', 'Summarize the material and add the topics or chapters it covers.'],
                    Coding: ['Code Details *', 'Explain what the code does, how to run it, or what problem you solved.'],
                    Activity: ['Activity Details *', 'Describe the activity, who should attend, and any useful preparation details.'],
                    Photo: ['Photo Caption *', 'Add one description for the selected image or image set.'],
                    Event: ['Event Details *', 'Describe the event, who it is for, and any attendance details.'],
                    Advertisement: ['Announcement Details *', 'Describe the offer, audience, and relevant contact or participation details.'],
                    Message: ['Message *', 'Write a message for Six Mix members and admins.']
                };
                const descriptionCopy = descriptions[category] || ['Description *', 'Add details for the selected post type...'];
                document.getElementById('post-description-label').textContent = descriptionCopy[0];
                document.getElementById('post-description').placeholder = descriptionCopy[1];

                document.querySelectorAll('[data-section-card]').forEach(function (card) {
                    const selectedCategory = ['Event', 'Advertisement'].includes(category) ? 'Activity' : category;
                    const selected = selectedCategory && card.dataset.sectionCategory === selectedCategory;
                    card.classList.toggle('border-amber-400', selected);
                    card.classList.toggle('ring-1', selected);
                    card.classList.toggle('ring-amber-400/40', selected);
                    card.classList.toggle('bg-amber-400/5', selected);
                });
            }

            if (categorySelect) {
                categorySelect.addEventListener('change', syncCategoryBadge);
                syncCategoryBadge();
            }

            const sharingMethod = document.getElementById('message-sharing-method');
            const socialAppFields = document.getElementById('social-app-fields');
            const socialAppSelect = document.getElementById('social-app-select');
            const socialAppHelp = document.getElementById('social-app-help');
            const socialAppOpenLink = document.getElementById('social-app-open-link');
            const publishPostButton = document.getElementById('publish-post-button');
            const postTitle = document.getElementById('post-title');
            const postDescription = document.getElementById('post-description');

            function syncSharingMethod() {
                const isSocial = sharingMethod && sharingMethod.value === 'social';
                if (socialAppFields) socialAppFields.classList.toggle('hidden', !isSocial);
                if (publishPostButton) publishPostButton.classList.toggle('hidden', isSocial);
                if (socialAppSelect && !isSocial) socialAppSelect.value = '';
                if (socialAppOpenLink) socialAppOpenLink.classList.add('hidden');
            }

            function openSocialApp() {
                if (!socialAppSelect || !socialAppSelect.value) return;
                const title = postTitle ? postTitle.value.trim() : '';
                const description = postDescription ? postDescription.value.trim() : '';
                const draft = [title, description].filter(Boolean).join('\n\n');
                const app = socialAppSelect.value;
                const destinations = {
                    whatsapp: 'https://chat.whatsapp.com/CiTCtlRTRrW6sQbwYA6JJL?s=cl&p=a&iam=2',
                    x: 'https://x.com/intent/post?text=' + encodeURIComponent(draft),
                    facebook: 'https://www.facebook.com/'
                };
                const labels = { whatsapp: 'WhatsApp group', x: 'X', facebook: 'Facebook' };
                const destination = destinations[app];
                if (!destination) return;

                socialAppOpenLink.href = destination;
                socialAppOpenLink.textContent = 'Open ' + labels[app];
                socialAppOpenLink.classList.remove('hidden');
                window.open(destination, '_blank', 'noopener,noreferrer');

                if (app === 'whatsapp' || app === 'facebook') {
                    if (draft && navigator.clipboard && navigator.clipboard.writeText) {
                        navigator.clipboard.writeText(draft).then(function () {
                            socialAppHelp.textContent = app === 'whatsapp'
                                ? 'WhatsApp opened and your draft was copied. Paste it in the Six Mix group.'
                                : 'Facebook opened and your draft was copied. Paste it into your post or message.';
                        }).catch(function () {
                            socialAppHelp.textContent = app === 'whatsapp'
                                ? 'WhatsApp opened the Six Mix group. Copy your draft below and paste it there.'
                                : 'Facebook opened. Copy your draft below and paste it into your post or message.';
                        });
                    } else {
                        socialAppHelp.textContent = 'The app opened. Add your message there to send it.';
                    }
                } else {
                    socialAppHelp.textContent = 'X opened with your message ready to post.';
                }
            }

            if (sharingMethod) {
                sharingMethod.addEventListener('change', syncSharingMethod);
                syncSharingMethod();
            }
            if (socialAppSelect) socialAppSelect.addEventListener('change', openSocialApp);
            if (socialAppOpenLink) socialAppOpenLink.addEventListener('click', function () {
                if (socialAppSelect && (socialAppSelect.value === 'whatsapp' || socialAppSelect.value === 'facebook') && postTitle && postDescription) {
                    const draft = [postTitle.value.trim(), postDescription.value.trim()].filter(Boolean).join('\n\n');
                    if (draft && navigator.clipboard && navigator.clipboard.writeText) navigator.clipboard.writeText(draft).catch(function () {});
                }
            });

            quickBtns.forEach(function (qBtn) {
                qBtn.addEventListener('click', function () {
                    const cat = qBtn.getAttribute('data-select-category');
                    const formSection = document.getElementById('create-post-section');
                    if (categorySelect && cat) {
                        categorySelect.value = cat;
                        syncCategoryBadge();
                    }
                    if (formSection) {
                        formSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }
                });
            });

            const newPostButton = document.getElementById('new-post-btn');
            function openPostChooser() {
                if (categorySelect) {
                    categorySelect.value = '';
                    syncCategoryBadge();
                }
                const formSection = document.getElementById('create-post-section');
                if (formSection) formSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
                if (categorySelect) window.setTimeout(function () { categorySelect.focus(); }, 350);
            }
            if (newPostButton) newPostButton.addEventListener('click', openPostChooser);
            document.querySelectorAll('a[href="#create-post-section"]').forEach(function (link) {
                link.addEventListener('click', openPostChooser);
            });

            function renderImagePreviews() {
                if (!imageInput || !imagePreviewList) return;
                previewUrls.forEach(function (url) { URL.revokeObjectURL(url); });
                previewUrls.clear();
                imagePreviewList.replaceChildren();

                selectedImages.forEach(function (file, key) {
                    const previewUrl = URL.createObjectURL(file);
                    previewUrls.set(key, previewUrl);

                    const item = document.createElement('div');
                    item.className = 'relative min-w-0 overflow-hidden rounded-lg border border-slate-700 bg-slate-950';
                    const preview = document.createElement('img');
                    preview.src = previewUrl;
                    preview.alt = file.name;
                    preview.className = 'aspect-[4/3] w-full object-cover';
                    const filename = document.createElement('p');
                    filename.className = 'truncate px-2 py-1.5 text-[10px] text-slate-300';
                    filename.textContent = file.name;
                    const removeButton = document.createElement('button');
                    removeButton.type = 'button';
                    removeButton.className = 'absolute right-1.5 top-1.5 flex h-7 w-7 items-center justify-center rounded-full bg-slate-950/90 text-white hover:bg-rose-600';
                    removeButton.setAttribute('aria-label', 'Remove ' + file.name);
                    removeButton.innerHTML = '<svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 6l12 12M18 6L6 18"/></svg>';
                    removeButton.addEventListener('click', function () {
                        selectedImages.delete(key);
                        syncImageInput();
                        renderImagePreviews();
                    });
                    item.append(preview, filename, removeButton);
                    imagePreviewList.appendChild(item);
                });

                if (imageCount) imageCount.textContent = selectedImages.size + ' of 10 selected';
                if (addImagesButton) addImagesButton.disabled = selectedImages.size >= 10;
                if (addImagesButton) addImagesButton.classList.toggle('opacity-50', selectedImages.size >= 10);
            }

            function syncImageInput() {
                const transfer = new DataTransfer();
                selectedImages.forEach(function (file) { transfer.items.add(file); });
                imageInput.files = transfer.files;
            }

            if (imageInput && imagePreviewList) {
                if (addImagesButton) addImagesButton.addEventListener('click', function () { imageInput.click(); });
                imageInput.addEventListener('change', function () {
                    const newFiles = Array.from(imageInput.files || []);
                    newFiles.forEach(function (file) {
                        const key = [file.name, file.size, file.lastModified].join(':');
                        if (selectedImages.size < 10 && !selectedImages.has(key)) selectedImages.set(key, file);
                    });
                    imageInput.value = '';
                    syncImageInput();
                    renderImagePreviews();
                });
            }

            if (postForm) {
                postForm.addEventListener('submit', function (event) {
                    if (categorySelect && categorySelect.value === 'Message' && sharingMethod && sharingMethod.value === 'social') {
                        event.preventDefault();
                        if (socialAppSelect && socialAppSelect.value) {
                            openSocialApp();
                        } else if (socialAppSelect) {
                            socialAppHelp.textContent = 'Choose WhatsApp, X, or Facebook to open the app.';
                            socialAppSelect.focus();
                        }
                        return;
                    }
                    const submitButton = postForm.querySelector('button[type="submit"]');
                    if (!submitButton) return;
                    submitButton.disabled = true;
                    submitButton.classList.add('opacity-80', 'cursor-wait');
                    submitButton.innerHTML = '<span class="inline-flex items-center gap-2"><svg class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"/></svg>Publishing...</span>';
                });
            }

            document.querySelectorAll('main > *').forEach(function (section, index) {
                section.classList.add('page-reveal');
                section.style.animationDelay = Math.min(index * 70, 420) + 'ms';
            });
            pageLoading.classList.remove('hidden');
            window.setTimeout(function () {
                pageLoading.classList.add('opacity-0', 'pointer-events-none');
                window.setTimeout(function () { pageLoading.classList.add('hidden'); }, 350);
            }, 350);

            document.querySelectorAll('a[href]').forEach(function (link) {
                link.addEventListener('click', function () {
                    const href = link.getAttribute('href');
                    if (href && !href.startsWith('#') && !href.includes('/download') && !link.hasAttribute('download') && link.target !== '_blank') {
                        pageLoading.classList.remove('hidden', 'opacity-0', 'pointer-events-none');
                    }
                });
            });

            const toast = document.getElementById('dashboard-toast');
            if (toast) {
                window.setTimeout(function () {
                    toast.classList.add('opacity-0');
                    window.setTimeout(function () { toast.remove(); }, 350);
                }, 5000);
            }
        })();
    </script>
    @include('components.flash-behavior')
</body>
</html>
