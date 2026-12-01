<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Member Dashboard — Six Mix</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo.jpeg') }}">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-950 text-slate-100 antialiased min-h-screen">

    <!-- Top Bar -->
    <nav class="sticky top-0 z-40 bg-slate-950/90 backdrop-blur border-b border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <img src="{{ asset('images/logo.jpeg') }}" alt="Six Mix Logo" class="h-10 w-10 rounded-full object-cover border-2 border-amber-400">
                <div>
                    <span class="text-lg font-extrabold text-white">SIX <span class="text-amber-400">MIX</span></span>
                    <p class="text-[11px] text-slate-400 leading-none">Member Dashboard</p>
                </div>
            </a>

            <div class="hidden items-center gap-3 sm:gap-5 text-sm md:flex">
                <a href="{{ route('home') }}" class="text-slate-300 hover:text-amber-400">Public Site</a>
                @if($user->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="bg-amber-400/15 text-amber-300 border border-amber-400/40 px-3 py-1.5 rounded-lg text-xs font-semibold hover:bg-amber-400/25">
                        Admin Panel
                    </a>
                @endif
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button class="text-slate-400 hover:text-white text-xs sm:text-sm">Logout</button>
                </form>
            </div>
            <button type="button" data-mobile-nav-toggle aria-controls="auth-member-mobile-menu" aria-expanded="false" aria-label="Open navigation menu"
                    class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-slate-700 bg-slate-900 text-slate-200 hover:border-amber-400 hover:text-amber-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-400 md:hidden">
                <svg data-menu-open-icon class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                <svg data-menu-close-icon class="hidden h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 6l12 12M18 6L6 18"/></svg>
            </button>
        </div>
        <div id="auth-member-mobile-menu" data-mobile-nav-panel class="hidden border-t border-slate-800 bg-slate-950/95 px-4 py-3 shadow-xl md:hidden">
            <div class="mx-auto grid max-w-7xl grid-cols-1 gap-1.5 text-sm">
                <a href="{{ route('home') }}" class="rounded-lg px-3 py-2.5 text-slate-200 hover:bg-slate-900 hover:text-amber-300">Public Site</a>
                @if($user->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="rounded-lg px-3 py-2.5 text-amber-300 hover:bg-amber-400/10">Admin Panel</a>
                @endif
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

        <!-- Welcome Header -->
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-amber-400">Member Workspace</span>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-white mt-1">Hello, {{ $user->name }}</h1>
                <p class="text-sm text-slate-400 mt-1">Post academic discussions, revision notes, coding updates, pictures, and group activities.</p>
            </div>
            <div class="flex items-center gap-4 text-left sm:text-right">
                <div class="bg-slate-800/80 border border-slate-700 rounded-xl px-4 py-2.5">
                    <div class="text-xl font-black text-amber-400">{{ $myPosts->count() }}</div>
                    <div class="text-xs text-slate-400">Your Posts</div>
                </div>
            </div>
        </div>

        <!-- Create Post Form -->
        <section class="bg-slate-900 border border-slate-800 rounded-2xl p-6 sm:p-8">
            <h2 class="text-xl font-bold text-white mb-1">Publish New Content</h2>
            <p class="text-xs text-slate-400 mb-6">Everything you post appears on the main Six Mix hub.</p>

            <form action="{{ route('activities.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-5">
                @csrf
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Title *</label>
                    <input type="text" name="title" required placeholder="e.g., Operating Systems Revision Notes"
                           class="w-full rounded-xl bg-slate-800 border border-slate-700 text-white px-4 py-2.5 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Category *</label>
                    <select name="category" class="w-full rounded-xl bg-slate-800 border border-slate-700 text-white px-4 py-2.5 text-sm">
                        <option value="Academic">Academic Discussion</option>
                        <option value="Revision">Revision & Reading Material</option>
                        <option value="Coding">Computer Science & Coding</option>
                        <option value="Activity">Group Activity</option>
                        <option value="Photo">Photo Highlight</option>
                        <option value="Event">Upcoming Event</option>
                        <option value="Advertisement">Advertisement / Promo</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Date</label>
                    <input type="date" name="activity_date" class="w-full rounded-xl bg-slate-800 border border-slate-700 text-white px-4 py-2.5 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Location / Lab</label>
                    <input type="text" name="location" placeholder="e.g., Lab 2 / Library"
                           class="w-full rounded-xl bg-slate-800 border border-slate-700 text-white px-4 py-2.5 text-sm">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Picture / Screenshot</label>
                    <input type="file" name="image" accept="image/*"
                           class="w-full text-sm text-slate-300 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-amber-400 file:text-slate-950 file:font-semibold">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Details / Notes / Caption *</label>
                    <textarea name="description" rows="3" required placeholder="Write key points, reading tips, code details, or event info..."
                              class="w-full rounded-xl bg-slate-800 border border-slate-700 text-white px-4 py-2.5 text-sm"></textarea>
                </div>

                <div class="md:col-span-2 flex flex-wrap items-center justify-between gap-4">
                    <label class="inline-flex items-center gap-2 text-xs text-slate-300">
                        <input type="checkbox" name="is_featured" value="1" class="rounded bg-slate-800 border-slate-700 text-amber-400">
                        Feature this post
                    </label>
                    <button type="submit" class="bg-amber-400 hover:bg-amber-300 text-slate-950 font-bold px-6 py-2.5 rounded-xl text-sm transition">
                        Publish Post
                    </button>
                </div>
            </form>
        </section>

        <!-- My Published Posts -->
        <section class="bg-slate-900 border border-slate-800 rounded-2xl p-6 sm:p-8">
            <h2 class="text-xl font-bold text-white mb-4">My Published Posts</h2>

            @if($myPosts->isEmpty())
                <p class="text-sm text-slate-400">You haven't published any posts yet.</p>
            @else
                <div class="divide-y divide-slate-800">
                    @foreach($myPosts as $post)
                        <div class="py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div>
                                <span class="text-[11px] font-bold uppercase px-2 py-0.5 rounded bg-amber-400/15 text-amber-300 mr-2">
                                    {{ $post->category }}
                                </span>
                                <span class="font-bold text-white">{{ $post->title }}</span>
                                <p class="text-xs text-slate-400 mt-1">{{ \Illuminate\Support\Str::limit($post->description, 120) }}</p>
                            </div>
                            <form action="{{ route('activities.destroy', $post) }}" method="POST" onsubmit="return confirm('Delete this post?')">
                                @csrf
                                @method('DELETE')
                                <button class="text-xs text-rose-400 hover:text-rose-300 font-semibold">Delete</button>
                            </form>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

    </main>
    @include('components.flash-behavior')
</body>
</html>
