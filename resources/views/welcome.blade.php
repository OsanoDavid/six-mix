<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Six Mix — CS, Coding, Academics & Group Hub</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo.jpeg') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @keyframes page-loader-spin { to { transform: rotate(360deg); } }
        #page-loading { transition: opacity .3s ease; }
        #page-loading .page-loader-spinner { animation: page-loader-spin .8s linear infinite; }
        @media (prefers-reduced-motion: reduce) {
            #page-loading, #page-loading .page-loader-spinner { transition: none; animation: none; }
        }
        .landing-reveal {
            opacity: 0;
            transform: translateY(16px);
            transition: opacity .7s ease, transform .7s cubic-bezier(.2, .8, .2, 1);
            transition-delay: var(--reveal-delay, 0ms);
        }
        .landing-reveal.is-visible { opacity: 1; transform: translateY(0); }
        @media (prefers-reduced-motion: reduce) {
            .landing-reveal { opacity: 1; transform: none; transition: none; }
        }
    </style>
</head>
<body class="bg-slate-950 text-slate-100 antialiased">

    <div id="page-loading" class="hidden fixed inset-0 z-[100] flex items-center justify-center bg-slate-950/90 backdrop-blur-sm" role="status" aria-live="polite" aria-label="Loading page">
        <div class="flex items-center gap-3 text-sm font-semibold text-slate-200">
            <svg class="page-loader-spinner h-5 w-5 text-amber-400" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle opacity=".25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path opacity=".8" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"/></svg>
            Loading Six Mix...
        </div>
    </div>

    <!-- Navigation Bar -->
    <nav class="sticky top-0 z-50 bg-slate-950/90 backdrop-blur border-b border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <img src="{{ asset('images/logo.jpeg') }}" alt="Six Mix Logo" class="h-10 w-10 rounded-full object-cover border-2 border-amber-400">
                <div>
                    <span class="text-xl font-extrabold tracking-wide text-white">SIX <span class="text-amber-400">MIX</span></span>
                    <p class="text-[11px] text-slate-400 leading-none">Official Group Hub</p>
                </div>
            </a>

            <div class="hidden items-center gap-4 sm:gap-6 md:flex">
                <a href="#academics" class="text-sm text-slate-300 hover:text-amber-400 transition">Reading & CS</a>
                <a href="#activities" class="text-sm text-slate-300 hover:text-amber-400 transition">Activities</a>
                <a href="#about" class="text-sm text-slate-300 hover:text-amber-400 transition">About & Advertise</a>
                @auth
                    <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('member.dashboard') }}"
                       class="text-sm text-amber-300 hover:text-amber-200 font-semibold transition">
                        Dashboard
                    </a>
                    <a href="#post-box" class="bg-amber-400 text-slate-950 font-semibold px-4 py-2 rounded-lg text-sm hover:bg-amber-300 transition">
                        + New Post
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button class="text-sm text-slate-400 hover:text-white transition">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-sm bg-slate-800 hover:bg-slate-700 border border-slate-700 px-4 py-2 rounded-lg transition">Member Login</a>
                @endauth
            </div>
            <button type="button" data-mobile-nav-toggle aria-controls="public-mobile-menu" aria-expanded="false" aria-label="Open navigation menu"
                    class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-slate-700 bg-slate-900 text-slate-200 hover:border-amber-400 hover:text-amber-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-400 md:hidden">
                <svg data-menu-open-icon class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                <svg data-menu-close-icon class="hidden h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 6l12 12M18 6L6 18"/></svg>
            </button>
        </div>
        <div id="public-mobile-menu" data-mobile-nav-panel class="hidden border-t border-slate-800 bg-slate-950/95 px-4 py-3 shadow-xl md:hidden">
            <div class="mx-auto grid max-w-7xl grid-cols-1 gap-1.5 text-sm">
                <a href="#academics" class="rounded-lg px-3 py-2.5 text-slate-200 hover:bg-slate-900 hover:text-amber-300">Reading & CS</a>
                <a href="#activities" class="rounded-lg px-3 py-2.5 text-slate-200 hover:bg-slate-900 hover:text-amber-300">Activities</a>
                <a href="#about" class="rounded-lg px-3 py-2.5 text-slate-200 hover:bg-slate-900 hover:text-amber-300">About & Advertise</a>
                @auth
                    <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('member.dashboard') }}" class="rounded-lg px-3 py-2.5 text-amber-300 hover:bg-slate-900">Dashboard</a>
                    <a href="#post-box" class="rounded-lg px-3 py-2.5 text-amber-300 hover:bg-slate-900">+ New Post</a>
                    <form method="POST" action="{{ route('logout') }}" class="px-3 py-2">
                        @csrf
                        <button type="submit" class="font-semibold text-slate-400 hover:text-white">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="mt-1 rounded-lg bg-amber-400 px-3 py-2.5 text-center font-bold text-slate-950 hover:bg-amber-300">Member Login</a>
                @endauth
            </div>
        </div>
    </nav>

    @if(session('success'))
        <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 pt-4">
            <div id="landing-flash" data-flash-message role="status" class="bg-emerald-500/20 border border-emerald-500 text-emerald-200 px-4 py-3 rounded-xl">
                {{ session('success') }}
            </div>
        </div>
    @endif

    <!-- 90vh Hero Section with Clear Background -->
    <header class="relative min-h-[90vh] flex items-center justify-center text-center px-4 overflow-hidden">
        <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('{{ asset('images/background.jpeg') }}');"></div>
        <div class="absolute inset-0 bg-gradient-to-b from-slate-950/45 via-slate-950/25 to-slate-950"></div>

        <div class="relative z-10 max-w-3xl mx-auto rounded-3xl bg-slate-950/45 backdrop-blur-[2px] px-6 py-8 border border-white/10">
            <span class="inline-block px-3 py-1 rounded-full bg-amber-400/20 text-amber-300 text-xs font-semibold tracking-wider uppercase mb-4">
                One Crew • One Vision • Endless Vibes
            </span>
            <h1 class="text-4xl sm:text-6xl font-black tracking-tight text-white mb-4">
                Welcome to <span class="text-amber-400">Six Mix</span>
            </h1>
            <p class="text-base sm:text-lg text-slate-100 mb-8">
                Computer Science coding, academic discussions, revision notes, reading culture, and group social moments—all in one place.
            </p>
            <div class="flex flex-wrap justify-center gap-4">
                <a href="#activities" class="bg-amber-400 text-slate-950 font-bold px-6 py-3 rounded-xl hover:bg-amber-300 transition">
                    Explore Our Activities
                </a>
                <a href="#about" class="bg-slate-900/75 backdrop-blur border border-white/20 text-white font-semibold px-6 py-3 rounded-xl hover:bg-slate-800 transition">
                    Partner & Advertise With Us
                </a>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 space-y-16">

        <!-- Member Post Creator (Visible only to logged-in group members) -->
        @auth
        <section id="post-box" class="bg-slate-900 border border-slate-800 rounded-2xl p-6 sm:p-8 shadow-xl">
            <h2 class="text-2xl font-bold text-white mb-1">Share a Six Mix Post, Note, Code Highlight, or Photo</h2>
            <p class="text-sm text-slate-400 mb-6">Publish academic discussions, revision materials, coding wins, reading picks, photos, events, or ads.</p>

            <form action="{{ route('activities.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-5">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-1">Title *</label>
                    <input type="text" name="title" required placeholder="e.g., Data Structures Revision & Laravel Pair Session" class="w-full rounded-lg bg-slate-800 border border-slate-700 text-white px-4 py-2.5">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-1">Category *</label>
                    <select name="category" class="w-full rounded-lg bg-slate-800 border border-slate-700 text-white px-4 py-2.5">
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
                    <label class="block text-sm font-medium text-slate-300 mb-1">Date</label>
                    <input type="date" name="activity_date" class="w-full rounded-lg bg-slate-800 border border-slate-700 text-white px-4 py-2.5">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-1">Location / Lab / Session</label>
                    <input type="text" name="location" placeholder="e.g., Computer Lab / Library / Campus" class="w-full rounded-lg bg-slate-800 border border-slate-700 text-white px-4 py-2.5">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-1">Upload Study / Code File (Optional)</label>
                    <input type="file" name="attachment" class="w-full text-sm text-slate-300 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-slate-700 file:text-white file:font-semibold">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-1">Upload Picture / Diagram / Screenshot</label>
                    <input type="file" name="image" accept="image/*" class="w-full text-sm text-slate-300 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-amber-400 file:text-slate-950 file:font-semibold">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-slate-300 mb-1">Discussion Notes, Reading Summary, Code Details, or Caption *</label>
                    <textarea name="description" rows="3" required placeholder="Share study takeaways, revision points, books/articles to read, code notes, or event details..." class="w-full rounded-lg bg-slate-800 border border-slate-700 text-white px-4 py-2.5"></textarea>
                </div>

                <div class="md:col-span-2 flex flex-wrap items-center justify-between gap-4">
                    <label class="inline-flex items-center gap-2 text-sm text-slate-300">
                        <input type="checkbox" name="is_featured" value="1" class="rounded bg-slate-800 border-slate-700 text-amber-400">
                        Pin as Featured Showcase
                    </label>
                    <button type="submit" class="bg-amber-400 hover:bg-amber-300 text-slate-950 font-bold px-6 py-2.5 rounded-xl transition">
                        Publish to Six Mix
                    </button>
                </div>
            </form>
        </section>
        @endauth

        <!-- Academic, Reading & Computer Science Pillars (Clickable Member-Only Hubs) -->
        <section id="academics">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 mb-8">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-amber-400">Members-Only Resource Hubs</span>
                    <h2 class="text-3xl font-extrabold text-white mt-1">Academics, Reading & Computer Science</h2>
                    <p class="text-slate-400 text-sm mt-1">Click any section below to sign in and access full discussions, downloadable revision materials, code, and social posts.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <a href="{{ route('hub.show', 'discussions') }}" class="group bg-slate-900 border border-slate-800 rounded-2xl p-6 hover:border-amber-400 transition flex flex-col justify-between">
                    <div>
                        <div class="text-amber-400 font-bold text-sm uppercase mb-2">01 • Discussions</div>
                        <h3 class="text-lg font-bold text-white mb-2 group-hover:text-amber-400 transition">Academic & Topic Debates</h3>
                        <p class="text-slate-400 text-sm leading-relaxed">
                            Group study circles, coursework breakdowns, exam prep talks, and peer-to-peer problem solving across units.
                        </p>
                    </div>
                    <div class="mt-5 text-xs font-bold text-amber-400 inline-flex items-center gap-1">
                        <span>{{ auth()->check() ? 'Open Discussions Hub →' : 'Login to Access Discussions →' }}</span>
                    </div>
                </a>

                <a href="{{ route('hub.show', 'revision') }}" class="group bg-slate-900 border border-slate-800 rounded-2xl p-6 hover:border-amber-400 transition flex flex-col justify-between">
                    <div>
                        <div class="text-amber-400 font-bold text-sm uppercase mb-2">02 • Revision & Books</div>
                        <h3 class="text-lg font-bold text-white mb-2 group-hover:text-amber-400 transition">Reading & Revision Hub</h3>
                        <p class="text-slate-400 text-sm leading-relaxed">
                            Curated revision summaries, past-paper walkthroughs, and reading recommendations that build consistent study habits.
                        </p>
                    </div>
                    <div class="mt-5 text-xs font-bold text-amber-400 inline-flex items-center gap-1">
                        <span>{{ auth()->check() ? 'Open Revision & Reading →' : 'Login to Read & Download →' }}</span>
                    </div>
                </a>

                <a href="{{ route('hub.show', 'coding') }}" class="group bg-slate-900 border border-slate-800 rounded-2xl p-6 hover:border-amber-400 transition flex flex-col justify-between">
                    <div>
                        <div class="text-amber-400 font-bold text-sm uppercase mb-2">03 • CS & Coding</div>
                        <h3 class="text-lg font-bold text-white mb-2 group-hover:text-amber-400 transition">Software & Code Sessions</h3>
                        <p class="text-slate-400 text-sm leading-relaxed">
                            Hands-on coding, algorithms, debugging, Git workflows, web/app builds, and system architecture reviews.
                        </p>
                    </div>
                    <div class="mt-5 text-xs font-bold text-amber-400 inline-flex items-center gap-1">
                        <span>{{ auth()->check() ? 'Open CS & Coding Hub →' : 'Login to Access Code Hub →' }}</span>
                    </div>
                </a>

                <a href="{{ auth()->check() ? route('gallery') : route('login') }}" class="group bg-slate-900 border border-slate-800 rounded-2xl p-6 hover:border-amber-400 transition flex flex-col justify-between">
                    <div>
                        <div class="text-amber-400 font-bold text-sm uppercase mb-2">04 • Social & Media</div>
                        <h3 class="text-lg font-bold text-white mb-2 group-hover:text-amber-400 transition">Photos, Events & Promos</h3>
                        <p class="text-slate-400 text-sm leading-relaxed">
                            Behind-the-scenes photos, hangouts, milestones, announcements, and brand promotions all in one feed.
                        </p>
                    </div>
                    <div class="mt-5 text-xs font-bold text-amber-400 inline-flex items-center gap-1">
                        <span>{{ auth()->check() ? 'Open Social & Media →' : 'Login to View Social Hub →' }}</span>
                    </div>
                </a>
            </div>
        </section>

        <!-- Six Mix Gallery Samples Section -->
        <section id="activities">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-8">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-amber-400">Live System Highlights</span>
                    <h2 class="text-3xl font-extrabold text-white mt-1">Six Mix Gallery & Activity Samples</h2>
                    <p class="text-slate-400 text-sm">A curated sample of academic sessions, revision notes, coding builds, and group moments posted inside Six Mix.</p>
                </div>

                <div class="flex flex-wrap gap-2">
                    @foreach(['All', 'Academic', 'Revision', 'Coding', 'Activity', 'Photo', 'Event', 'Advertisement', 'Message'] as $cat)
                        <a href="{{ route('home', ['category' => $cat]) }}#activities"
                           class="px-3.5 py-1.5 rounded-full text-xs sm:text-sm font-medium transition {{ request('category', 'All') === $cat ? 'bg-amber-400 text-slate-950 font-bold' : 'bg-slate-800 text-slate-300 hover:bg-slate-700' }}">
                            {{ $cat }}
                        </a>
                    @endforeach
                </div>
            </div>

            @if($activities->isEmpty())
                <!-- Default Visual Samples when no posts exist in DB yet -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden shadow-lg">
                        <img src="{{ asset('images/background.jpeg') }}" alt="CS Coding Sample" class="h-52 w-full object-cover">
                        <div class="p-5">
                            <span class="text-xs font-bold uppercase px-2.5 py-0.5 rounded bg-amber-400/15 text-amber-300">Coding Sample</span>
                            <h3 class="text-lg font-bold text-white mt-2">Peer Programming & System Builds</h3>
                            <p class="text-slate-400 text-sm mt-1">Sample preview of our collaborative Computer Science coding and debugging sessions.</p>
                        </div>
                    </div>

                    <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden shadow-lg">
                        <img src="{{ asset('images/background.jpeg') }}" alt="Revision Sample" class="h-52 w-full object-cover">
                        <div class="p-5">
                            <span class="text-xs font-bold uppercase px-2.5 py-0.5 rounded bg-amber-400/15 text-amber-300">Revision Sample</span>
                            <h3 class="text-lg font-bold text-white mt-2">Group Revision & Reading Circles</h3>
                            <p class="text-slate-400 text-sm mt-1">Sample preview of shared reading lists, revision notes, and academic discussions.</p>
                        </div>
                    </div>

                    <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden shadow-lg">
                        <img src="{{ asset('images/logo.jpeg') }}" alt="Six Mix Community Sample" class="h-52 w-full object-cover">
                        <div class="p-5">
                            <span class="text-xs font-bold uppercase px-2.5 py-0.5 rounded bg-amber-400/15 text-amber-300">Social & Events Sample</span>
                            <h3 class="text-lg font-bold text-white mt-2">Crew Milestones & Collaborations</h3>
                            <p class="text-slate-400 text-sm mt-1">Sample preview of group photos, upcoming events, and official promotions.</p>
                        </div>
                    </div>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($activities as $item)
                        @php
                            $targetHub = match($item->category) {
                                'Academic' => 'discussions',
                                'Revision' => 'revision',
                                'Coding' => 'coding',
                                default => 'social',
                            };
                        @endphp
                        <article class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden flex flex-col shadow-lg hover:border-amber-400/50 transition">
                            <div class="relative">
                                @if($item->image_path)
                                    <img src="{{ route('activities.images.show', [$item, 0]) }}" alt="{{ $item->title }}" class="h-56 w-full object-cover">
                                @else
                                    <img src="{{ asset('images/background.jpeg') }}" alt="{{ $item->title }}" class="h-56 w-full object-cover opacity-80">
                                @endif
                                @if($item->attachment_path)
                                    <span class="absolute top-3 right-3 bg-slate-950/85 border border-amber-400/40 text-amber-300 text-[11px] font-bold px-2.5 py-1 rounded-full">
                                        📎 Includes Study Material
                                    </span>
                                @endif
                            </div>

                            <div class="p-5 flex-1 flex flex-col justify-between">
                                <div>
                                    <div class="flex items-center justify-between gap-2 mb-2">
                                        <span class="text-xs font-bold uppercase tracking-wider px-2.5 py-0.5 rounded bg-amber-400/15 text-amber-300">
                                            {{ $item->category }}
                                        </span>
                                        <span class="text-xs text-slate-400">
                                            {{ $item->activity_date ? \Carbon\Carbon::parse($item->activity_date)->format('M d, Y') : $item->created_at->diffForHumans() }}
                                        </span>
                                    </div>

                                    <h3 class="text-xl font-bold text-white mb-2">{{ $item->title }}</h3>
                                    <p class="text-slate-300 text-sm leading-relaxed mb-4">{{ \Illuminate\Support\Str::limit($item->description, 135) }}</p>
                                </div>

                                <div class="pt-3 border-t border-slate-800 flex items-center justify-between text-xs">
                                    <span class="text-slate-400">By <strong class="text-slate-200">{{ optional($item->user)->name ?? 'Six Mix Member' }}</strong></span>
                                    <a href="{{ route('hub.show', $targetHub) }}" class="text-amber-400 hover:text-amber-300 font-bold">
                                        {{ auth()->check() ? 'Open Full Material →' : 'Login to Read/Download →' }}
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="mt-8">
                    {{ $activities->links() }}
                </div>
            @endif
        </section>

        <!-- Group Showcase & Advertising Banner -->
        <section id="about" class="bg-gradient-to-r from-amber-500/15 via-slate-900 to-slate-900 border border-amber-400/30 rounded-3xl p-8 sm:p-12 flex flex-col lg:flex-row items-center gap-8">
            <img src="{{ asset('images/logo.jpeg') }}" alt="Six Mix Emblem" class="w-32 h-32 rounded-2xl object-cover border-2 border-amber-400 shrink-0">
            <div class="flex-1 text-center lg:text-left">
                <h2 class="text-3xl font-black text-white mb-3">About Six Mix & Collaborations</h2>
                <p class="text-slate-300 mb-4 max-w-2xl">
                    Six Mix unites Computer Science builders, active readers, and tight-knit teammates who share revision materials, write code, promote reading habits, and document every milestone and social moment together.
                </p>
                <div class="flex flex-wrap justify-center lg:justify-start gap-3 text-xs sm:text-sm">
                    <span class="bg-slate-800 px-3.5 py-2 rounded-lg text-amber-300 font-semibold">💻 CS & Coding Workshops</span>
                    <span class="bg-slate-800 px-3.5 py-2 rounded-lg text-amber-300 font-semibold">📚 Reading & Revision Drives</span>
                    <span class="bg-slate-800 px-3.5 py-2 rounded-lg text-amber-300 font-semibold">📸 Event Media & Socials</span>
                    <span class="bg-slate-800 px-3.5 py-2 rounded-lg text-amber-300 font-semibold">📢 Brand Promotions & Ads</span>
                </div>
            </div>
        </section>

    </main>

    <!-- Footer with Navigation Links & Social Links -->
    <footer class="bg-slate-900/90 border-t border-slate-800 pt-12 pb-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-10 pb-10 border-b border-slate-800">
                <!-- Brand Info -->
                <div>
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-3 mb-3">
                        <img src="{{ asset('images/logo.jpeg') }}" alt="Six Mix Logo" class="h-10 w-10 rounded-full object-cover border border-amber-400">
                        <span class="text-lg font-extrabold text-white">SIX <span class="text-amber-400">MIX</span></span>
                    </a>
                    <p class="text-sm text-slate-400 leading-relaxed">
                        Academic discussions, revision & reading culture, Computer Science coding, and memorable group moments in one hub.
                    </p>
                </div>

                <!-- Quick Links -->
                <div>
                    <h3 class="text-sm font-bold uppercase tracking-wider text-amber-400 mb-4">Quick Links</h3>
                    <ul class="space-y-2.5 text-sm text-slate-300">
                        <li><a href="{{ route('home') }}" class="hover:text-amber-400 transition">Home</a></li>
                        <li><a href="#academics" class="hover:text-amber-400 transition">Reading, Revision & CS</a></li>
                        <li><a href="#activities" class="hover:text-amber-400 transition">Activities & Gallery</a></li>
                        <li><a href="#about" class="hover:text-amber-400 transition">About & Advertise</a></li>
                        @auth
                            <li><a href="#post-box" class="hover:text-amber-400 transition">Create a Post</a></li>
                        @else
                            <li><a href="{{ route('login') }}" class="hover:text-amber-400 transition">Member Login</a></li>
                        @endauth
                    </ul>
                </div>

                <!-- Social Links -->
                <div>
                    <h3 class="text-sm font-bold uppercase tracking-wider text-amber-400 mb-4">Connect With Six Mix</h3>
                    <p class="text-xs text-slate-400 mb-3">Follow and connect with Six Mix:</p>
                    <div class="flex flex-wrap gap-2.5">
                        <!-- WhatsApp (Green) -->
                        <a href="https://chat.whatsapp.com/CiTCtlRTRrW6sQbwYA6JJL?s=cl&amp;p=a&amp;iam=2" target="_blank" rel="noopener noreferrer"
                           class="group inline-flex items-center gap-2 px-3.5 py-2 rounded-lg bg-slate-800 hover:bg-slate-700 border border-slate-700/80 text-slate-200 text-xs font-semibold transition">
                            <svg class="w-4 h-4 fill-[#25D366]" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.758.459 3.475 1.331 4.988L2 22l5.174-1.356a9.927 9.927 0 0 0 4.857 1.264h.004c5.515 0 9.969-4.454 9.969-9.97A9.915 9.915 0 0 0 19.084 4.92 9.915 9.915 0 0 0 12.031 2zm5.821 14.283c-.245.69-1.425 1.318-1.976 1.402-.505.076-1.144.108-1.847-.115-.426-.135-.973-.316-1.674-.618-2.946-1.272-4.87-4.237-5.017-4.433-.147-.196-1.198-1.593-1.198-3.039 0-1.446.758-2.157 1.027-2.451.27-.294.588-.368.784-.368.196 0 .392.002.563.01.181.009.423-.069.662.505.245.588.833 2.034.906 2.181.074.147.123.319.025.515-.098.196-.147.319-.294.49-.147.172-.309.383-.441.515-.147.147-.3.306-.129.6.172.294.762 1.257 1.637 2.037 1.124 1.003 2.072 1.314 2.366 1.461.294.147.466.123.637-.074.172-.196.735-.858.931-1.152.196-.294.392-.245.662-.147.27.098 1.715.809 2.009.956.294.147.49.221.563.343.074.123.074.711-.171 1.401z"/>
                            </svg>
                            <span>WhatsApp</span>
                        </a>

                        <!-- Facebook (Blue) -->
                        <a href="https://facebook.com/" target="_blank" rel="noopener noreferrer"
                           class="group inline-flex items-center gap-2 px-3.5 py-2 rounded-lg bg-slate-800 hover:bg-slate-700 border border-slate-700/80 text-slate-200 text-xs font-semibold transition">
                            <svg class="w-4 h-4 fill-[#1877F2]" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z"/>
                            </svg>
                            <span>Facebook</span>
                        </a>

                        <!-- Instagram (Pink/Magenta) -->
                        <a href="https://instagram.com/" target="_blank" rel="noopener noreferrer"
                           class="group inline-flex items-center gap-2 px-3.5 py-2 rounded-lg bg-slate-800 hover:bg-slate-700 border border-slate-700/80 text-slate-200 text-xs font-semibold transition">
                            <svg class="w-4 h-4 fill-[#E4405F]" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                            </svg>
                            <span>Instagram</span>
                        </a>

                        <!-- LinkedIn (LinkedIn Blue) -->
                        <a href="https://linkedin.com/" target="_blank" rel="noopener noreferrer"
                           class="group inline-flex items-center gap-2 px-3.5 py-2 rounded-lg bg-slate-800 hover:bg-slate-700 border border-slate-700/80 text-slate-200 text-xs font-semibold transition">
                            <svg class="w-4 h-4 fill-[#0A66C2]" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77z"/>
                            </svg>
                            <span>LinkedIn</span>
                        </a>

                        <!-- TikTok (Cyan Brand Accent) -->
                        <a href="https://tiktok.com/" target="_blank" rel="noopener noreferrer"
                           class="group inline-flex items-center gap-2 px-3.5 py-2 rounded-lg bg-slate-800 hover:bg-slate-700 border border-slate-700/80 text-slate-200 text-xs font-semibold transition">
                            <svg class="w-4 h-4 fill-[#00F2FE]" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1z"/>
                            </svg>
                            <span>TikTok</span>
                        </a>

                        <!-- X -->
                        <a href="https://x.com/SixMixInc" target="_blank" rel="noopener noreferrer" aria-label="Six Mix on X"
                           class="group inline-flex items-center gap-2 px-3.5 py-2 rounded-lg bg-slate-800 hover:bg-slate-700 border border-slate-700/80 text-slate-200 text-xs font-semibold transition">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M18.9 2H22l-6.78 7.75L23.2 22h-6.25l-4.9-7.34L5.62 22H2.5l7.25-8.29L1.9 2h6.4l4.43 6.77L18.9 2Zm-1.1 18h1.73L7.38 3.89H5.52L17.8 20Z"/>
                            </svg>
                            <span>X</span>
                        </a>
                    </div>
                </div>
            </div>

            <div class="pt-6 text-center text-xs sm:text-sm text-slate-500">
                © {{ date('Y') }} Six Mix Group. All rights reserved.
            </div>
        </div>
    </footer>

    <script>
        (function () {
            const loader = document.getElementById('page-loading');
            if (!loader) return;
            document.addEventListener('click', function (event) {
                const link = event.target.closest('a[href]');
                if (!link || event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
                const href = link.getAttribute('href');
                if (!href || href.startsWith('#') || link.target === '_blank' || link.hasAttribute('download')) return;
                const destination = new URL(link.href, window.location.href);
                if (destination.origin !== window.location.origin || (destination.pathname === window.location.pathname && destination.search === window.location.search && destination.hash)) return;
                loader.classList.remove('hidden', 'opacity-0', 'pointer-events-none');
            });
            window.addEventListener('pageshow', function () {
                loader.classList.add('hidden', 'opacity-0', 'pointer-events-none');
            });
        })();
    </script>
    <script>
        (function () {
            const revealTargets = [];
            const flash = document.getElementById('landing-flash');
            const heroContent = document.querySelector('header > .relative.z-10');

            if (flash) revealTargets.push(flash);
            if (heroContent) revealTargets.push(heroContent);
            document.querySelectorAll('main > section, footer > .max-w-7xl').forEach(function (section) {
                revealTargets.push(section);
            });

            if (!('IntersectionObserver' in window)) {
                revealTargets.forEach(function (element) { element.classList.add('is-visible'); });
                return;
            }

            const observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.08, rootMargin: '0px 0px -6% 0px' });

            revealTargets.forEach(function (element, index) {
                element.classList.add('landing-reveal');
                element.style.setProperty('--reveal-delay', Math.min(index * 90, 360) + 'ms');
                observer.observe(element);
            });
        })();
    </script>

    @include('components.flash-behavior')
</body>
</html>
