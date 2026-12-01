<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Photo Gallery — Six Mix</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo.jpeg') }}">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-950 text-slate-100 antialiased">
    <div id="page-loading" class="hidden fixed inset-0 z-[100] flex items-center justify-center bg-slate-950/90 backdrop-blur-sm transition-opacity duration-300" role="status" aria-live="polite">
        <div class="flex items-center gap-3 text-sm font-semibold text-slate-200">
            <svg class="h-5 w-5 animate-spin text-amber-400" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"/></svg>
            Loading Six Mix...
        </div>
    </div>

    <nav class="sticky top-0 z-40 border-b border-slate-800 bg-slate-950/90 backdrop-blur-md">
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
            <a href="{{ route('member.dashboard') }}" class="flex shrink-0 items-center gap-3">
                <img src="{{ asset('images/logo.jpeg') }}" alt="Six Mix Logo" class="h-10 w-10 rounded-full border-2 border-amber-400 object-cover">
                <span class="text-lg font-extrabold tracking-wide text-white">SIX <span class="text-amber-400">MIX</span></span>
            </a>
            <div class="hidden items-center gap-2 sm:gap-4 sm:flex">
                <a href="{{ route('gallery') }}" aria-current="page" class="rounded-lg bg-amber-400/10 px-3 py-2 text-sm font-semibold text-amber-300">Gallery</a>
                <a href="{{ route('member.dashboard') }}" class="rounded-lg border border-slate-700 bg-slate-900 px-3 py-2 text-sm font-semibold text-slate-200 hover:border-amber-400/60 hover:text-amber-300 transition">Dashboard</a>
            </div>
            <button type="button" data-mobile-nav-toggle aria-controls="gallery-mobile-menu" aria-expanded="false" aria-label="Open navigation menu"
                    class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-slate-700 bg-slate-900 text-slate-200 hover:border-amber-400 hover:text-amber-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-400 sm:hidden">
                <svg data-menu-open-icon class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                <svg data-menu-close-icon class="hidden h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 6l12 12M18 6L6 18"/></svg>
            </button>
        </div>
        <div id="gallery-mobile-menu" data-mobile-nav-panel class="hidden border-t border-slate-800 bg-slate-950/95 px-4 py-3 shadow-xl sm:hidden">
            <div class="mx-auto grid max-w-7xl grid-cols-2 gap-2 text-sm">
                <a href="{{ route('gallery') }}" aria-current="page" class="rounded-lg bg-amber-400/10 px-3 py-2.5 text-center font-semibold text-amber-300">Gallery</a>
                <a href="{{ route('member.dashboard') }}" class="rounded-lg border border-slate-700 bg-slate-900 px-3 py-2.5 text-center font-semibold text-slate-200 hover:border-amber-400/60 hover:text-amber-300">Dashboard</a>
            </div>
        </div>
    </nav>

    <main class="mx-auto max-w-7xl space-y-7 px-4 py-8 sm:px-6 sm:py-10 lg:px-8">
        @if(session('success'))
            <div data-flash-message class="rounded-xl border border-emerald-500/60 bg-emerald-500/15 px-4 py-3 text-sm text-emerald-200" role="status">{{ session('success') }}</div>
        @endif

        <header class="flex flex-col gap-3 border-b border-slate-800 pb-6 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-amber-400">Six Mix Members</span>
                <h1 class="mt-1 text-2xl font-black text-white sm:text-3xl">Photo Gallery</h1>
                <p class="mt-1 text-sm text-slate-400">Browse and view shared photos, diagrams, and visual highlights.</p>
            </div>
            <a href="{{ route('member.dashboard') }}#create-post-section" class="inline-flex items-center gap-2 self-start rounded-xl bg-amber-400 px-4 py-2.5 text-sm font-bold text-slate-950 hover:bg-amber-300 transition sm:self-auto">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v14m-7-7h14"/></svg>
                Add pictures
            </a>
        </header>

        @if($activities->isEmpty())
            <div class="rounded-2xl border border-slate-800 bg-slate-900 px-6 py-16 text-center">
                <p class="text-base font-semibold text-white">No photos have been shared yet.</p>
                <p class="mt-1 text-sm text-slate-400">Shared gallery images will appear here.</p>
                <a href="{{ route('member.dashboard') }}#create-post-section" class="mt-5 inline-flex rounded-lg bg-amber-400 px-4 py-2 text-sm font-bold text-slate-950 hover:bg-amber-300">Share the first photo</a>
            </div>
        @else
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                @foreach($activities as $activity)
                    @foreach($activity->images as $imageIndex => $imagePath)
                        <article class="overflow-hidden rounded-xl border border-slate-800 bg-slate-900">
                            <a href="{{ route('activities.images.show', [$activity, $imageIndex]) }}" target="_blank" rel="noopener" aria-label="View {{ $activity->title }} image {{ $imageIndex + 1 }}" class="group block overflow-hidden bg-slate-950">
                                <img src="{{ route('activities.images.show', [$activity, $imageIndex]) }}" alt="{{ $activity->title }} image {{ $imageIndex + 1 }}" loading="lazy" class="aspect-[4/3] w-full object-cover transition duration-300 group-hover:scale-[1.03]">
                            </a>
                            <div class="space-y-3 p-4">
                                <div>
                                    <div class="mb-1 flex items-center justify-between gap-3">
                                        <span class="rounded bg-amber-400/15 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wide text-amber-300">{{ $activity->category }}</span>
                                        <span class="text-[11px] text-slate-500">{{ $activity->created_at->diffForHumans() }}</span>
                                    </div>
                                    <h2 class="truncate text-sm font-bold text-white">{{ $activity->title }}</h2>
                                    <p class="mt-1 line-clamp-2 text-xs leading-relaxed text-slate-400">{{ $activity->description }}</p>
                                    <p class="mt-2 text-[11px] text-slate-500">By <span class="text-slate-300">{{ optional($activity->user)->name ?? 'Six Mix Member' }}</span></p>
                                </div>
                                <div class="flex items-center gap-2 border-t border-slate-800 pt-3">
                                    <a href="{{ route('activities.images.show', [$activity, $imageIndex]) }}" target="_blank" rel="noopener" class="flex-1 rounded-lg border border-slate-700 px-3 py-2 text-center text-xs font-semibold text-slate-200 hover:border-amber-400/60 hover:text-amber-300 transition">View</a>
                                    <a href="{{ route('activities.images.download', [$activity, $imageIndex]) }}" class="flex-1 rounded-lg bg-amber-400 px-3 py-2 text-center text-xs font-bold text-slate-950 hover:bg-amber-300 transition">Download</a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                @endforeach
            </div>
            <div>{{ $activities->links() }}</div>
        @endif
    </main>

    <script>
        (function () {
            const loader = document.getElementById('page-loading');
            window.setTimeout(function () {
                loader.classList.remove('hidden');
                window.setTimeout(function () {
                    loader.classList.add('opacity-0', 'pointer-events-none');
                    window.setTimeout(function () { loader.classList.add('hidden'); }, 300);
                }, 100);
            }, 0);
            document.querySelectorAll('a[href]').forEach(function (link) {
                link.addEventListener('click', function () {
                    const href = link.getAttribute('href');
                    if (href && !href.startsWith('#') && !href.includes('/download') && link.target !== '_blank') {
                        loader.classList.remove('hidden', 'opacity-0', 'pointer-events-none');
                    }
                });
            });
        })();
    </script>
    @include('components.flash-behavior')
</body>
</html>
