<!DOCTYPE html>
<html lang="en">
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
            <button type="button" data-mobile-nav-toggle aria-controls="auth-admin-mobile-menu" aria-expanded="false" aria-label="Open navigation menu"
                    class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-slate-700 bg-slate-900 text-slate-200 hover:border-amber-400 hover:text-amber-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-400 md:hidden">
                <svg data-menu-open-icon class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                <svg data-menu-close-icon class="hidden h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 6l12 12M18 6L6 18"/></svg>
            </button>
        </div>
        <div id="auth-admin-mobile-menu" data-mobile-nav-panel class="hidden border-t border-slate-800 bg-slate-950/95 px-4 py-3 shadow-xl md:hidden">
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
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5">
                <div class="text-xs text-slate-400 uppercase font-semibold">Total Members</div>
                <div class="text-3xl font-black text-white mt-1">{{ $stats['total_members'] }}</div>
            </div>
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5">
                <div class="text-xs text-slate-400 uppercase font-semibold">Admins</div>
                <div class="text-3xl font-black text-amber-400 mt-1">{{ $stats['admins_count'] }}</div>
            </div>
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5">
                <div class="text-xs text-slate-400 uppercase font-semibold">Total Posts</div>
                <div class="text-3xl font-black text-white mt-1">{{ $stats['total_posts'] }}</div>
            </div>
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5">
                <div class="text-xs text-slate-400 uppercase font-semibold">Featured Posts</div>
                <div class="text-3xl font-black text-amber-400 mt-1">{{ $stats['featured_posts'] }}</div>
            </div>
        </div>

        <!-- Members & Roles Management -->
        <section class="bg-slate-900 border border-slate-800 rounded-2xl p-6 sm:p-8">
            <h2 class="text-xl font-bold text-white mb-4">Group Members & Roles</h2>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="border-b border-slate-800 text-xs uppercase text-slate-400">
                            <th class="py-3 pr-4">Name</th>
                            <th class="py-3 px-4">Email</th>
                            <th class="py-3 px-4">Role</th>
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
        <section class="bg-slate-900 border border-slate-800 rounded-2xl p-6 sm:p-8">
            <h2 class="text-xl font-bold text-white mb-4">All Six Mix Posts</h2>

            <div class="overflow-x-auto">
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
                                <td class="py-3.5 pr-4 font-semibold text-white">{{ $item->title }}</td>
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
</body>
</html>
