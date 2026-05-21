<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TavernBoard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-[#050505] text-stone-100">
<div class="min-h-screen bg-[radial-gradient(circle_at_top_left,#3b2412,transparent_35%),radial-gradient(circle_at_top_right,#1c2b2b,transparent_30%),#050505]">

<header class="border-b border-white/10 bg-black/40 backdrop-blur">
    <div class="max-w-7xl mx-auto px-8 py-5 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl border border-amber-500/40 flex items-center justify-center text-amber-400 text-xl">⚔</div>
            <div>
                <h1 class="text-2xl font-serif tracking-wide text-amber-300">TavernBoard</h1>
                <p class="text-xs text-stone-500">RPG Forum Infrastructure</p>
            </div>
        </div>
    </div>
</header>

<main class="max-w-7xl mx-auto px-8 py-10 grid grid-cols-1 lg:grid-cols-12 gap-8">

    <aside class="lg:col-span-3">
        <div class="rounded-2xl border border-white/10 bg-white/[0.03] p-5 shadow-2xl sticky top-6">
            <p class="text-xs uppercase tracking-[0.3em] text-amber-500 mb-3">New Topic</p>
            <h2 class="text-3xl font-serif text-white mb-6">Start a new adventure</h2>

            <form method="POST" action="/topics" class="space-y-4">
                @csrf

                <input name="title" required placeholder="Topic title"
                    class="w-full rounded-xl bg-black/50 border border-white/10 px-4 py-3 text-sm focus:outline-none focus:border-amber-500">

                <input name="author" required placeholder="Author"
                    class="w-full rounded-xl bg-black/50 border border-white/10 px-4 py-3 text-sm focus:outline-none focus:border-amber-500">

                <select name="category" required
                    class="w-full rounded-xl bg-black/50 border border-white/10 px-4 py-3 text-sm focus:outline-none focus:border-amber-500">
                    <option value="Campaign">Campaign</option>
                    <option value="Session">Session</option>
                    <option value="Character">Character</option>
                    <option value="Lore">Lore</option>
                    <option value="Rules">Rules</option>
                    <option value="Boss">Boss</option>
                </select>

                <textarea name="content" required rows="6" placeholder="Write your tale..."
                    class="w-full rounded-xl bg-black/50 border border-white/10 px-4 py-3 text-sm focus:outline-none focus:border-amber-500"></textarea>

                <button class="w-full rounded-xl bg-amber-500 hover:bg-amber-400 text-black font-bold py-3 transition">
                    Publish Topic
                </button>
            </form>
        </div>
    </aside>

    <section class="lg:col-span-9">
        <div class="mb-8">
            <p class="text-amber-500 text-sm uppercase tracking-[0.35em] mb-3">Welcome adventurer</p>
            <h2 class="text-5xl font-serif text-white mb-3">Tavern Discussions</h2>
            <p class="text-stone-400 max-w-2xl">
                Discuss campaigns, bosses, lore, rules and dangerous quests.
            </p>
        </div>

        <div class="space-y-6">
            @forelse ($topics as $topic)
                <article class="rounded-2xl border border-white/10 bg-white/[0.035] shadow-xl overflow-hidden">
                    <div class="h-28 bg-gradient-to-br from-amber-900/50 via-stone-900 to-black border-b border-white/10"></div>

                    <div class="p-6">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <span class="text-[10px] uppercase tracking-[0.25em] text-amber-300 border border-amber-500/30 bg-amber-500/10 px-3 py-1 rounded-full">
                                    {{ $topic->category }}
                                </span>

                                <h3 class="text-3xl font-serif text-white mt-4">
                                    {{ $topic->title }}
                                </h3>

                                <p class="text-xs text-stone-500 mt-2">
                                    Posted by <span class="text-stone-300">{{ $topic->author }}</span>
                                    · {{ $topic->created_at->format('M d, Y H:i') }}
                                </p>
                            </div>

                            <form method="POST" action="/topics/{{ $topic->id }}">
                                @csrf
                                @method('DELETE')
                                <button class="text-xs text-red-300 hover:text-red-200">Delete Topic</button>
                            </form>
                        </div>

                        <p class="text-stone-300 leading-relaxed mt-6">
                            {{ $topic->content }}
                        </p>

                        <details class="mt-6">
                            <summary class="cursor-pointer text-sm text-amber-300 hover:text-amber-200">
                                Edit Topic
                            </summary>

                            <form method="POST" action="/topics/{{ $topic->id }}" class="mt-4 space-y-3">
                                @csrf
                                @method('PUT')

                                <input name="title" value="{{ $topic->title }}" required
                                    class="w-full rounded-xl bg-black/50 border border-white/10 px-4 py-3 text-sm">

                                <input name="author" value="{{ $topic->author }}" required
                                    class="w-full rounded-xl bg-black/50 border border-white/10 px-4 py-3 text-sm">

                                <select name="category" required
                                    class="w-full rounded-xl bg-black/50 border border-white/10 px-4 py-3 text-sm">
                                    @foreach (['Campaign', 'Session', 'Character', 'Lore', 'Rules', 'Boss'] as $category)
                                        <option value="{{ $category }}" @selected($topic->category === $category)>
                                            {{ $category }}
                                        </option>
                                    @endforeach
                                </select>

                                <textarea name="content" required rows="4"
                                    class="w-full rounded-xl bg-black/50 border border-white/10 px-4 py-3 text-sm">{{ $topic->content }}</textarea>

                                <button class="rounded-xl bg-amber-500 hover:bg-amber-400 text-black font-bold px-5 py-2">
                                    Save Topic
                                </button>
                            </form>
                        </details>

                        <div class="mt-10 border-t border-white/10 pt-6">
                            <div class="flex items-center justify-between mb-5">
                                <h4 class="text-xl font-serif text-amber-200">Comments</h4>
                                <span class="text-xs text-stone-500">{{ $topic->comments->count() }} comment(s)</span>
                            </div>

                            <div class="space-y-4 mb-6">
                                @forelse ($topic->comments as $comment)
                                    <div class="rounded-xl bg-black/30 border border-white/5 p-4">
                                        <div class="flex items-start justify-between gap-4">
                                            <div>
                                                <p class="text-sm text-stone-300 font-semibold">{{ $comment->author }}</p>
                                                <p class="text-xs text-stone-500 mt-1">{{ $comment->created_at->format('M d, Y H:i') }}</p>
                                            </div>

                                            <form method="POST" action="/comments/{{ $comment->id }}">
                                                @csrf
                                                @method('DELETE')
                                                <button class="text-xs text-red-300 hover:text-red-200">Delete</button>
                                            </form>
                                        </div>

                                        <p class="text-stone-300 mt-4 text-sm leading-relaxed">
                                            {{ $comment->content }}
                                        </p>

                                        <details class="mt-4">
                                            <summary class="cursor-pointer text-xs text-amber-300 hover:text-amber-200">
                                                Edit Comment
                                            </summary>

                                            <form method="POST" action="/comments/{{ $comment->id }}" class="mt-3 space-y-3">
                                                @csrf
                                                @method('PUT')

                                                <input name="author" value="{{ $comment->author }}" required
                                                    class="w-full rounded-xl bg-black/50 border border-white/10 px-4 py-2 text-sm">

                                                <textarea name="content" required rows="3"
                                                    class="w-full rounded-xl bg-black/50 border border-white/10 px-4 py-2 text-sm">{{ $comment->content }}</textarea>

                                                <button class="rounded-xl bg-stone-800 hover:bg-stone-700 border border-white/10 px-4 py-2 text-xs">
                                                    Save Comment
                                                </button>
                                            </form>
                                        </details>
                                    </div>
                                @empty
                                    <p class="text-sm text-stone-500">No comments yet.</p>
                                @endforelse
                            </div>

                            <form method="POST" action="/comments" class="space-y-4">
                                @csrf

                                <input type="hidden" name="topic_id" value="{{ $topic->id }}">

                                <input name="author" required placeholder="Your name"
                                    class="w-full rounded-xl bg-black/50 border border-white/10 px-4 py-3 text-sm focus:outline-none focus:border-amber-500">

                                <textarea name="content" required rows="3" placeholder="Write a comment..."
                                    class="w-full rounded-xl bg-black/50 border border-white/10 px-4 py-3 text-sm focus:outline-none focus:border-amber-500"></textarea>

                                <button class="rounded-xl bg-stone-800 hover:bg-stone-700 border border-white/10 px-5 py-2 text-sm transition">
                                    Add Comment
                                </button>
                            </form>
                        </div>
                    </div>
                </article>
            @empty
                <div class="rounded-2xl border border-dashed border-white/20 bg-white/[0.03] p-16 text-center">
                    <p class="text-6xl mb-5">🕯️</p>
                    <h3 class="text-3xl font-serif text-amber-300">The tavern is silent.</h3>
                    <p class="text-stone-400 mt-2">Publish the first topic and begin the campaign.</p>
                </div>
            @endforelse
        </div>
    </section>

</main>
</div>
</body>
</html>