<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $config['title'] }} — Six Mix</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo.jpeg') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @keyframes reveal-up { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: translateY(0); } }
        .page-reveal { opacity: 0; animation: reveal-up .45s ease-out forwards; }
        @media (prefers-reduced-motion: reduce) { .page-reveal { opacity: 1; animation: none; } }
    </style>
</head>
<body class="bg-slate-950 text-slate-100 antialiased min-h-screen">

    <div id="page-loading" class="hidden fixed inset-0 z-[100] flex items-center justify-center bg-slate-950/90 backdrop-blur-sm transition-opacity duration-300" role="status" aria-live="polite">
        <div class="flex items-center gap-3 text-sm font-semibold text-slate-200">
            <svg class="h-5 w-5 animate-spin text-amber-400" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"/></svg>
            Loading Six Mix...
        </div>
    </div>

    <!-- Navigation -->
    <nav class="sticky top-0 z-40 bg-slate-950/90 backdrop-blur border-b border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <img src="{{ asset('images/logo.jpeg') }}" alt="Six Mix Logo" class="h-10 w-10 rounded-full object-cover border-2 border-amber-400">
                <div>
                    <span class="text-lg font-extrabold text-white">SIX <span class="text-amber-400">MIX</span></span>
                    <p class="text-[11px] text-amber-400 leading-none">Members Hub</p>
                </div>
            </a>

            <div class="hidden items-center gap-3 sm:gap-5 text-xs sm:text-sm lg:flex">
                <a href="{{ route('hub.show', 'discussions') }}" aria-current="{{ $section === 'discussions' ? 'page' : 'false' }}" class="{{ $section === 'discussions' ? 'text-amber-400 font-bold' : 'text-slate-300 hover:text-amber-400' }}">Discussions</a>
                <a href="{{ route('hub.show', 'revision') }}" aria-current="{{ $section === 'revision' ? 'page' : 'false' }}" class="{{ $section === 'revision' ? 'text-amber-400 font-bold' : 'text-slate-300 hover:text-amber-400' }}">Revision</a>
                <a href="{{ route('hub.show', 'coding') }}" aria-current="{{ $section === 'coding' ? 'page' : 'false' }}" class="{{ $section === 'coding' ? 'text-amber-400 font-bold' : 'text-slate-300 hover:text-amber-400' }}">Coding</a>
                <a href="{{ route('gallery') }}" class="text-slate-300 hover:text-amber-400">Gallery</a>
                <a href="{{ route('hub.show', 'social') }}" aria-current="{{ $section === 'social' ? 'page' : 'false' }}" class="{{ $section === 'social' ? 'text-amber-400 font-bold' : 'text-slate-300 hover:text-amber-400' }}">Activities</a>
                <a href="{{ route('member.dashboard') }}" class="bg-slate-800 hover:bg-slate-700 px-3 py-1.5 rounded-lg text-white font-semibold">Dashboard</a>
            </div>
            <button type="button" data-mobile-nav-toggle aria-controls="hub-mobile-menu" aria-expanded="false" aria-label="Open navigation menu"
                    class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-slate-700 bg-slate-900 text-slate-200 hover:border-amber-400 hover:text-amber-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-400 lg:hidden">
                <svg data-menu-open-icon class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                <svg data-menu-close-icon class="hidden h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 6l12 12M18 6L6 18"/></svg>
            </button>
        </div>
        <div id="hub-mobile-menu" data-mobile-nav-panel class="hidden border-t border-slate-800 bg-slate-950/95 px-4 py-3 shadow-xl lg:hidden">
            <div class="mx-auto grid max-w-7xl grid-cols-2 gap-1.5 text-sm">
                <a href="{{ route('hub.show', 'discussions') }}" class="rounded-lg px-3 py-2.5 text-slate-200 hover:bg-slate-900 hover:text-amber-300">Discussions</a>
                <a href="{{ route('hub.show', 'revision') }}" class="rounded-lg px-3 py-2.5 text-slate-200 hover:bg-slate-900 hover:text-amber-300">Revision</a>
                <a href="{{ route('hub.show', 'coding') }}" class="rounded-lg px-3 py-2.5 text-slate-200 hover:bg-slate-900 hover:text-amber-300">Coding</a>
                <a href="{{ route('gallery') }}" class="rounded-lg px-3 py-2.5 text-slate-200 hover:bg-slate-900 hover:text-amber-300">Gallery</a>
                <a href="{{ route('hub.show', 'social') }}" class="rounded-lg px-3 py-2.5 text-slate-200 hover:bg-slate-900 hover:text-amber-300">Activities</a>
                <a href="{{ route('member.dashboard') }}" class="rounded-lg bg-amber-400 px-3 py-2.5 text-center font-bold text-slate-950 hover:bg-amber-300">Dashboard</a>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-10">

        @if(session('success'))
            <div data-flash-message class="bg-emerald-500/20 border border-emerald-500/60 text-emerald-200 px-4 py-3 rounded-xl text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-rose-500/20 border border-rose-500/60 text-rose-200 px-4 py-3 rounded-xl text-xs">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Hub Header -->
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 sm:p-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-amber-400">{{ $config['badge'] }} • Approved Members Only</span>
                <h1 class="text-2xl sm:text-4xl font-black text-white mt-1">{{ $config['title'] }}</h1>
                <p class="text-sm text-slate-300 mt-2 max-w-2xl">{{ $config['subtitle'] }}</p>
            </div>
            <a href="#share-material" class="bg-amber-400 hover:bg-amber-300 text-slate-950 font-bold px-5 py-3 rounded-xl text-sm shrink-0 text-center">
                + Post / Upload Here
            </a>
        </div>

        <!-- Materials, Reading Notes & Posts List -->
        <section>
            @if($posts->isEmpty())
                <div class="bg-slate-900 border border-slate-800 rounded-2xl p-12 text-center">
                    <p class="text-slate-400 text-sm">No materials posted in this section yet. Use the form below to upload the first note, document, code file, or post!</p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($posts as $item)
                        <article class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden flex flex-col shadow-lg">
                            @if($item->images)
                                <div class="grid {{ count($item->images) > 1 ? 'grid-cols-2' : 'grid-cols-1' }} gap-1.5 bg-slate-950 p-1.5">
                                    @foreach($item->images as $imageIndex => $imagePath)
                                        <a href="{{ route('activities.images.show', [$item, $imageIndex]) }}" target="_blank" rel="noopener" class="relative group/image">
                                            <img src="{{ route('activities.images.show', [$item, $imageIndex]) }}" alt="{{ $item->title }} image {{ $imageIndex + 1 }}" class="h-48 w-full object-cover {{ count($item->images) > 1 ? 'rounded-lg' : '' }}">
                                            <span class="absolute bottom-2 right-2 rounded bg-slate-950/85 px-2 py-1 text-[10px] font-semibold text-amber-300 opacity-0 transition group-hover/image:opacity-100">View</span>
                                        </a>
                                    @endforeach
                                </div>
                                <div class="flex flex-wrap gap-2">
                                    @foreach($item->images as $imageIndex => $imagePath)
                                        <a href="{{ route('activities.images.download', [$item, $imageIndex]) }}" class="text-[11px] font-semibold text-amber-400 hover:text-amber-300">Download image {{ $imageIndex + 1 }}</a>
                                    @endforeach
                                </div>
                            @endif

                            <div class="p-5 flex-1 flex flex-col justify-between">
                                <div>
                                    <div class="flex items-center justify-between gap-2 mb-2">
                                        <span class="text-xs font-bold uppercase px-2.5 py-0.5 rounded bg-amber-400/15 text-amber-300">
                                            {{ $item->category }}
                                        </span>
                                        <span class="text-xs text-slate-400">{{ $item->created_at->format('M d, Y') }}</span>
                                    </div>

                                    <h2 class="text-lg font-bold text-white mb-2">{{ $item->title }}</h2>
                                    <p class="text-slate-300 text-sm leading-relaxed whitespace-pre-line mb-4">{{ $item->description }}</p>
                                </div>

                                <div class="space-y-3 pt-3 border-t border-slate-800">
                                    @if($item->attachment_path)
                                        <a href="{{ route('activities.download', $item) }}"
                                           class="w-full inline-flex items-center justify-center gap-2 bg-amber-400 hover:bg-amber-300 text-slate-950 font-bold text-xs px-4 py-2.5 rounded-xl transition">
                                            <span>Download Material ({{ \Illuminate\Support\Str::limit($item->attachment_name, 26) }})</span>
                                        </a>
                                    @endif

                                    <div class="flex items-center justify-between text-xs text-slate-400">
                                        <span>By <strong class="text-slate-200">{{ optional($item->user)->name ?? 'Member' }}</strong></span>
                                        @if(in_array(auth()->user()->role, ['admin', 'moderator']) || $item->user_id === auth()->id())
                                            <form action="{{ route('activities.destroy', $item) }}" method="POST" onsubmit="return confirm('Delete this item?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="text-rose-400 hover:text-rose-300">Delete</button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="mt-8">
                    {{ $posts->links() }}
                </div>
            @endif
        </section>

        <!-- Post & Upload Material Form -->
        <section id="share-material" class="bg-slate-900 border border-slate-800 rounded-2xl p-6 sm:p-8">
            <h2 class="text-xl font-bold text-white mb-1">Share Note, Material, or File in {{ $config['title'] }}</h2>
            <p class="text-xs text-slate-400 mb-6">Upload PDFs, Word/PowerPoint revision notes, ZIP code archives, or images for approved members to read and download.</p>

            <form action="{{ route('activities.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-5">
                @csrf
                <div data-loading-reveal>
                    <label class="block text-xs font-semibold uppercase text-slate-300 mb-1.5">Title *</label>
                    <input type="text" name="title" required placeholder="e.g., Database Normalization Revision PDF"
                           class="w-full rounded-xl bg-slate-800 border border-slate-700 text-white px-4 py-2.5 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-300 mb-1.5">Category *</label>
                    <select name="category" class="w-full rounded-xl bg-slate-800 border border-slate-700 text-white px-4 py-2.5 text-sm">
                        @foreach(['Academic' => 'Academic Discussion', 'Revision' => 'Revision & Reading Material', 'Coding' => 'Computer Science & Coding', 'Activity' => 'Group Activity', 'Photo' => 'Photo Highlight', 'Event' => 'Upcoming Event', 'Advertisement' => 'Advertisement / Promo'] as $val => $label)
                            <option value="{{ $val }}" {{ $config['default_category'] === $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-300 mb-1.5">Upload Reading / Code File (PDF, DOCX, PPTX, ZIP, Code)</label>
                    <input type="file" name="attachment"
                           class="w-full text-xs text-slate-300 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-amber-400 file:text-slate-950 file:font-semibold">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-300 mb-1.5">Upload Cover Picture / Screenshot (Optional)</label>
                    <input type="file" name="image" accept="image/*"
                           class="w-full text-xs text-slate-300 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-slate-700 file:text-white file:font-semibold">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold uppercase text-slate-300 mb-1.5">Reading Notes / Discussion Summary / Code Instructions *</label>
                    <textarea name="description" rows="4" required placeholder="Write detailed notes, discussion questions, book takeaways, or instructions..."
                              class="w-full rounded-xl bg-slate-800 border border-slate-700 text-white px-4 py-2.5 text-sm"></textarea>
                </div>

                <div class="md:col-span-2 flex items-center justify-between">
                    <label class="inline-flex items-center gap-2 text-xs text-slate-300">
                        <input type="checkbox" name="is_featured" value="1" class="rounded bg-slate-800 border-slate-700 text-amber-400">
                        Show as Featured Sample on Homepage Gallery
                    </label>
                    <button type="submit" class="bg-amber-400 hover:bg-amber-300 text-slate-950 font-bold px-6 py-2.5 rounded-xl text-sm">
                        Publish to Hub
                    </button>
                </div>
            </form>
        </section>

    </main>
    <script>
        (function () {
            const pageLoading = document.getElementById('page-loading');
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
        })();
    </script>
    @include('components.flash-behavior')
</body>
</html>
