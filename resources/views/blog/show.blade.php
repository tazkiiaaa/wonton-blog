@extends('layouts.app')

@section('title', $post->title . ' — Wonton Chili Oil Blog')
@section('meta_description', Str::limit(strip_tags($post->body), 155))
@section('meta_keywords', 'wonton, chili oil, blog wonton, ' . ($post->category ? $post->category->name : '') . ', ' . $post->title)
@section('og_image', $post->image_path ? asset('storage/' . $post->image_path) : asset('images/hero_wonton_chili.webp'))
@section('og_type', 'article')

@section('content')

{{-- ========================================== --}}
{{-- READING PROGRESS BAR --}}
{{-- ========================================== --}}
<div
    id="reading-progress-bar"
    class="fixed top-0 left-0 h-[3px] bg-gradient-to-r from-chili-crimson via-golden-amber to-chili-crimson z-[9999] transition-all duration-100 ease-linear"
    style="width: 0%;"
    aria-hidden="true"
></div>

{{-- ========================================== --}}
{{-- ARTICLE HERO --}}
{{-- ========================================== --}}
<header class="relative bg-obsidian-black overflow-hidden pt-24 pb-0">

    {{-- Ambient background glow --}}
    <div class="absolute inset-0 pointer-events-none" aria-hidden="true">
        <div class="absolute -top-20 left-1/3 w-[500px] h-[500px] bg-chili-crimson/15 rounded-full blur-[140px]"></div>
        <div class="absolute bottom-0 right-1/4 w-[350px] h-[350px] bg-golden-amber/10 rounded-full blur-[120px]"></div>
    </div>

    <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pb-0">

        {{-- Breadcrumb --}}
        <nav class="flex items-center gap-2 text-sm text-white/40 mb-8 flex-wrap" aria-label="Breadcrumb">
            <a href="{{ url('/') }}" class="hover:text-white/70 transition-colors duration-200">Beranda</a>
            <svg class="w-3 h-3 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
            </svg>
            <a href="{{ route('blog.index') }}" class="hover:text-white/70 transition-colors duration-200">Blog</a>
            <svg class="w-3 h-3 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
            </svg>
            <span class="text-white/60 line-clamp-1">{{ Str::limit($post->title, 40) }}</span>
        </nav>

        {{-- Category badge --}}
        @if($post->category)
        <div class="mb-5">
            <a href="{{ route('blog.index', ['category' => $post->category->slug]) }}"
               class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-golden-amber/15 border border-golden-amber/30 text-golden-amber text-sm font-semibold hover:bg-golden-amber/25 transition-all duration-300">
                @if(strtolower($post->category->name) === 'promo')
                    <span>🎉</span>
                @elseif(strtolower($post->category->name) === 'resep')
                    <span>📖</span>
                @elseif(strtolower($post->category->name) === 'kisah')
                    <span>✨</span>
                @else
                    <span>📌</span>
                @endif
                {{ $post->category->name }}
            </a>
        </div>
        @endif

        {{-- Article Title --}}
        <h1 class="font-heading font-extrabold text-3xl sm:text-4xl lg:text-5xl text-white leading-tight mb-6 article-title">
            {{ $post->title }}
        </h1>

        {{-- Article meta --}}
        <div class="flex flex-wrap items-center gap-x-5 gap-y-2 text-sm text-white/50 mb-10">

            {{-- Date --}}
            <div class="flex items-center gap-1.5">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                </svg>
                <time datetime="{{ $post->created_at->format('Y-m-d') }}">
                    {{ $post->created_at->translatedFormat('d F Y') }}
                </time>
            </div>

            {{-- Read time --}}
            @if($post->body)
            <div class="flex items-center gap-1.5">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
                <span>{{ max(1, (int) (str_word_count(strip_tags($post->body)) / 200)) }} menit baca</span>
            </div>
            @endif

            {{-- Word count --}}
            @if($post->body)
            <div class="flex items-center gap-1.5">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25H12" />
                </svg>
                <span>{{ number_format(str_word_count(strip_tags($post->body))) }} kata</span>
            </div>
            @endif
        </div>
    </div>

    {{-- Hero Image --}}
    <div class="relative max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($post->image_path)
            <div class="aspect-[21/9] rounded-t-3xl overflow-hidden shadow-2xl shadow-black/50">
                <img
                    src="{{ asset('storage/' . $post->image_path) }}"
                    alt="{{ $post->title }}"
                    class="w-full h-full object-cover"
                    loading="eager"
                >
            </div>
        @else
            {{-- Decorative placeholder when no image --}}
            <div class="aspect-[21/9] rounded-t-3xl overflow-hidden bg-gradient-to-br from-chili-crimson/25 via-obsidian-black to-golden-amber/20 flex items-center justify-center shadow-2xl shadow-black/50">
                <div class="text-center">
                    <span class="text-8xl opacity-30">🥟</span>
                </div>
            </div>
        @endif
    </div>
</header>

{{-- ========================================== --}}
{{-- ARTICLE BODY --}}
{{-- ========================================== --}}
<div class="bg-warm-cream">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex gap-10 xl:gap-14 py-14">

            {{-- ============================== --}}
            {{-- STICKY SIDEBAR (Share + TOC) --}}
            {{-- ============================== --}}
            <aside class="hidden lg:block w-14 flex-shrink-0 relative" aria-label="Aksi artikel">
                <div class="sticky top-28 flex flex-col items-center gap-4">

                    {{-- Share Label --}}
                    <span class="text-[10px] font-semibold text-charcoal-grey/35 uppercase tracking-[0.15em] writing-mode-vertical select-none mb-1">Bagikan</span>

                    {{-- Copy Link --}}
                    <button
                        id="btn-copy-link"
                        onclick="copyArticleLink()"
                        title="Salin tautan artikel"
                        aria-label="Salin tautan artikel"
                        class="group w-10 h-10 rounded-full bg-white border border-black/8 shadow-sm flex items-center justify-center text-charcoal-grey/50 hover:text-chili-crimson hover:border-chili-crimson/30 hover:shadow-md transition-all duration-300"
                    >
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 0 1 1.242 7.244l-4.5 4.5a4.5 4.5 0 0 1-6.364-6.364l1.757-1.757m13.35-.622 1.757-1.757a4.5 4.5 0 0 0-6.364-6.364l-4.5 4.5a4.5 4.5 0 0 0 1.242 7.244" />
                        </svg>
                    </button>

                    {{-- Share to WhatsApp --}}
                    <a
                        href="https://wa.me/?text={{ urlencode($post->title . ' — ' . url()->current()) }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        title="Bagikan ke WhatsApp"
                        aria-label="Bagikan ke WhatsApp"
                        class="w-10 h-10 rounded-full bg-white border border-black/8 shadow-sm flex items-center justify-center text-charcoal-grey/50 hover:text-[#25D366] hover:border-[#25D366]/30 hover:shadow-md transition-all duration-300"
                    >
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.514 2.266 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.502-5.724-1.455L0 24zm6.59-4.846c1.665.988 3.3 1.477 5.362 1.479 5.485.002 9.948-4.457 9.951-9.934.002-2.652-1.03-5.147-2.905-7.025-1.876-1.878-4.373-2.912-7.029-2.913-5.486 0-9.95 4.456-9.953 9.934-.001 2.059.54 4.071 1.567 5.857l-.999 3.647 3.738-.98c1.71.933 3.35 1.42 5.269 1.42zm11.366-7.406c-.312-.156-1.848-.91-2.133-1.014-.286-.105-.494-.156-.701.156-.207.312-.804 1.014-.986 1.22-.182.207-.364.233-.676.078-2.028-1.017-3.327-2.27-4.664-4.571-.353-.609.353-.565 1.011-1.88.111-.227.056-.427-.028-.583-.083-.156-.701-1.688-.961-2.312-.253-.607-.512-.526-.701-.536-.182-.009-.39-.011-.597-.011-.207 0-.545.078-.83.39-.286.312-1.09 1.065-1.09 2.597 0 1.533 1.115 3.018 1.271 3.226.156.207 2.196 3.353 5.32 4.704.743.322 1.323.514 1.777.658.747.237 1.428.204 1.966.124.6-.09 1.848-.754 2.11-1.48.261-.727.261-1.351.182-1.48-.078-.129-.286-.207-.597-.364z"/>
                        </svg>
                    </a>

                    {{-- Divider --}}
                    <div class="w-px h-8 bg-black/10" aria-hidden="true"></div>

                    {{-- Back to top button --}}
                    <button
                        id="btn-back-to-top"
                        onclick="window.scrollTo({ top: 0, behavior: 'smooth' })"
                        title="Kembali ke atas"
                        aria-label="Kembali ke atas halaman"
                        class="w-10 h-10 rounded-full bg-white border border-black/8 shadow-sm flex items-center justify-center text-charcoal-grey/50 hover:text-chili-crimson hover:border-chili-crimson/30 hover:shadow-md transition-all duration-300 opacity-0 translate-y-2"
                        style="transition: opacity 0.3s ease, transform 0.3s ease, color 0.3s ease, border-color 0.3s ease, box-shadow 0.3s ease;"
                    >
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 15.75 7.5-7.5 7.5 7.5" />
                        </svg>
                    </button>
                </div>
            </aside>

            {{-- ============================== --}}
            {{-- MAIN ARTICLE CONTENT --}}
            {{-- ============================== --}}
            <article id="article-content" class="flex-1 min-w-0">

                {{-- Article Body Typography --}}
                <div class="prose-article">
                    {!! nl2br(e($post->body)) !!}
                </div>

                {{-- ======================== --}}
                {{-- ARTICLE FOOTER (Tags / Category / Share) --}}
                {{-- ======================== --}}
                <footer class="mt-14 pt-8 border-t border-black/8">
                    <div class="flex flex-wrap items-center justify-between gap-4">

                        {{-- Category tag --}}
                        @if($post->category)
                        <div class="flex items-center gap-2">
                            <span class="text-sm text-charcoal-grey/50">Kategori:</span>
                            <a href="{{ route('blog.index', ['category' => $post->category->slug]) }}"
                               class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-golden-amber/10 border border-golden-amber/25 text-golden-amber text-sm font-semibold hover:bg-golden-amber/20 transition-all duration-300">
                                {{ $post->category->name }}
                            </a>
                        </div>
                        @endif

                        {{-- Mobile share buttons --}}
                        <div class="flex items-center gap-2 lg:hidden">
                            <span class="text-sm text-charcoal-grey/50 mr-1">Bagikan:</span>
                            <button
                                onclick="copyArticleLink()"
                                aria-label="Salin tautan"
                                class="w-9 h-9 rounded-full bg-black/5 flex items-center justify-center text-charcoal-grey/60 hover:text-chili-crimson hover:bg-chili-crimson/10 transition-all duration-300"
                            >
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 0 1 1.242 7.244l-4.5 4.5a4.5 4.5 0 0 1-6.364-6.364l1.757-1.757m13.35-.622 1.757-1.757a4.5 4.5 0 0 0-6.364-6.364l-4.5 4.5a4.5 4.5 0 0 0 1.242 7.244" />
                                </svg>
                            </button>
                            <a
                                href="https://wa.me/?text={{ urlencode($post->title . ' — ' . url()->current()) }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                aria-label="Bagikan ke WhatsApp"
                                class="w-9 h-9 rounded-full bg-black/5 flex items-center justify-center text-charcoal-grey/60 hover:text-[#25D366] hover:bg-[#25D366]/10 transition-all duration-300"
                            >
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.514 2.266 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.502-5.724-1.455L0 24zm6.59-4.846c1.665.988 3.3 1.477 5.362 1.479 5.485.002 9.948-4.457 9.951-9.934.002-2.652-1.03-5.147-2.905-7.025-1.876-1.878-4.373-2.912-7.029-2.913-5.486 0-9.95 4.456-9.953 9.934-.001 2.059.54 4.071 1.567 5.857l-.999 3.647 3.738-.98c1.71.933 3.35 1.42 5.269 1.42zm11.366-7.406c-.312-.156-1.848-.91-2.133-1.014-.286-.105-.494-.156-.701.156-.207.312-.804 1.014-.986 1.22-.182.207-.364.233-.676.078-2.028-1.017-3.327-2.27-4.664-4.571-.353-.609.353-.565 1.011-1.88.111-.227.056-.427-.028-.583-.083-.156-.701-1.688-.961-2.312-.253-.607-.512-.526-.701-.536-.182-.009-.39-.011-.597-.011-.207 0-.545.078-.83.39-.286.312-1.09 1.065-1.09 2.597 0 1.533 1.115 3.018 1.271 3.226.156.207 2.196 3.353 5.32 4.704.743.322 1.323.514 1.777.658.747.237 1.428.204 1.966.124.6-.09 1.848-.754 2.11-1.48.261-.727.261-1.351.182-1.48-.078-.129-.286-.207-.597-.364z"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </footer>
            </article>
        </div>
    </div>
</div>

{{-- ========================================== --}}
{{-- RELATED POSTS --}}
{{-- ========================================== --}}
@if($relatedPosts->isNotEmpty())
<section class="bg-white border-t border-black/5 py-16" aria-labelledby="related-posts-heading">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Section heading --}}
        <div class="flex items-center gap-3 mb-10">
            <div class="w-1 h-8 rounded-full bg-gradient-to-b from-chili-crimson to-golden-amber" aria-hidden="true"></div>
            <h2 id="related-posts-heading" class="font-heading font-bold text-2xl text-charcoal-grey">
                Artikel Terkait
            </h2>
        </div>

        {{-- Related post cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($relatedPosts as $related)
            <article
                id="related-post-{{ $related->id }}"
                class="group bg-warm-cream rounded-2xl overflow-hidden border border-black/6 hover:shadow-lg hover:shadow-black/8 hover:-translate-y-1 transition-all duration-400 flex flex-col"
            >
                {{-- Image --}}
                <a href="{{ route('blog.show', $related->slug) }}" class="block overflow-hidden aspect-[16/9] bg-gradient-to-br from-obsidian-black to-chili-crimson/30 relative">
                    @if($related->image_path)
                        <img
                            src="{{ asset('storage/' . $related->image_path) }}"
                            alt="{{ $related->title }}"
                            loading="lazy"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700"
                        >
                    @else
                        <div class="absolute inset-0 flex items-center justify-center">
                            <span class="text-4xl opacity-40">🥟</span>
                        </div>
                        <div class="absolute inset-0 bg-gradient-to-br from-chili-crimson/20 via-obsidian-black/40 to-golden-amber/10"></div>
                    @endif
                </a>

                {{-- Body --}}
                <div class="p-5 flex flex-col flex-grow">
                    {{-- Meta --}}
                    <div class="flex items-center gap-2 text-xs text-charcoal-grey/45 mb-2">
                        <time datetime="{{ $related->created_at->format('Y-m-d') }}">
                            {{ $related->created_at->translatedFormat('d M Y') }}
                        </time>
                        @if($related->body)
                        <span class="text-black/15">•</span>
                        <span>{{ max(1, (int)(str_word_count(strip_tags($related->body)) / 200)) }} mnt</span>
                        @endif
                    </div>

                    {{-- Title --}}
                    <h3 class="font-heading font-bold text-base leading-snug text-charcoal-grey group-hover:text-chili-crimson transition-colors duration-300 mb-3 line-clamp-2">
                        <a href="{{ route('blog.show', $related->slug) }}">{{ $related->title }}</a>
                    </h3>

                    {{-- Excerpt --}}
                    <p class="text-charcoal-grey/60 text-sm leading-relaxed line-clamp-2 flex-grow mb-4">
                        {{ Str::limit(strip_tags($related->body), 90) }}
                    </p>

                    {{-- CTA --}}
                    <a href="{{ route('blog.show', $related->slug) }}"
                       class="inline-flex items-center gap-1.5 text-xs font-semibold text-chili-crimson hover:gap-2.5 transition-all duration-300 mt-auto group/link">
                        Baca
                        <svg class="w-3.5 h-3.5 transition-transform duration-300 group-hover/link:translate-x-1" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                        </svg>
                    </a>
                </div>
            </article>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ========================================== --}}
{{-- BOTTOM CTA --}}
{{-- ========================================== --}}
<section class="bg-obsidian-black py-20 relative overflow-hidden">
    <div class="absolute inset-0 pointer-events-none" aria-hidden="true">
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[300px] bg-chili-crimson/10 rounded-full blur-[100px]"></div>
    </div>

    <div class="relative max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="text-4xl mb-4" aria-hidden="true">🌶️</div>
        <h2 class="font-heading font-extrabold text-3xl sm:text-4xl text-white mb-3">
            Sudah Tergiur? Pesan Sekarang!
        </h2>
        <p class="text-white/55 text-base mb-8 max-w-md mx-auto leading-relaxed">
            Jangan biarkan selera menunggu. Chat langsung dengan kami di WhatsApp dan kami siapkan wonton favoritmu hari ini.
        </p>
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
            <a href="https://wa.me/{{ config('services.whatsapp.number') }}"
               target="_blank"
               rel="noopener noreferrer"
               id="article-cta-whatsapp"
               class="inline-flex items-center gap-2.5 px-7 py-3.5 rounded-full bg-chili-crimson text-white font-semibold shadow-xl shadow-chili-crimson/30 hover:bg-chili-crimson/90 hover:scale-[1.03] active:scale-[0.97] transition-all duration-300">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.514 2.266 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.502-5.724-1.455L0 24zm6.59-4.846c1.665.988 3.3 1.477 5.362 1.479 5.485.002 9.948-4.457 9.951-9.934.002-2.652-1.03-5.147-2.905-7.025-1.876-1.878-4.373-2.912-7.029-2.913-5.486 0-9.95 4.456-9.953 9.934-.001 2.059.54 4.071 1.567 5.857l-.999 3.647 3.738-.98c1.71.933 3.35 1.42 5.269 1.42zm11.366-7.406c-.312-.156-1.848-.91-2.133-1.014-.286-.105-.494-.156-.701.156-.207.312-.804 1.014-.986 1.22-.182.207-.364.233-.676.078-2.028-1.017-3.327-2.27-4.664-4.571-.353-.609.353-.565 1.011-1.88.111-.227.056-.427-.028-.583-.083-.156-.701-1.688-.961-2.312-.253-.607-.512-.526-.701-.536-.182-.009-.39-.011-.597-.011-.207 0-.545.078-.83.39-.286.312-1.09 1.065-1.09 2.597 0 1.533 1.115 3.018 1.271 3.226.156.207 2.196 3.353 5.32 4.704.743.322 1.323.514 1.777.658.747.237 1.428.204 1.966.124.6-.09 1.848-.754 2.11-1.48.261-.727.261-1.351.182-1.48-.078-.129-.286-.207-.597-.364z"/>
                </svg>
                Pesan via WhatsApp
            </a>

            <a href="{{ route('blog.index') }}"
               id="article-back-to-blog"
               class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full border border-white/20 text-white/70 font-semibold hover:bg-white/10 hover:text-white hover:border-white/40 transition-all duration-300">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg>
                Kembali ke Blog
            </a>
        </div>
    </div>
</section>

{{-- ========================================== --}}
{{-- COPY LINK TOAST NOTIFICATION --}}
{{-- ========================================== --}}
<div
    id="copy-toast"
    role="status"
    aria-live="polite"
    class="fixed bottom-6 left-1/2 -translate-x-1/2 z-50 px-5 py-3 rounded-full bg-obsidian-black text-white text-sm font-medium shadow-xl flex items-center gap-2 opacity-0 translate-y-4 pointer-events-none"
    style="transition: opacity 0.3s ease, transform 0.3s ease;"
>
    <svg class="w-4 h-4 text-golden-amber flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
    </svg>
    Tautan berhasil disalin!
</div>

{{-- ========================================== --}}
{{-- PAGE STYLES --}}
{{-- ========================================== --}}
<style>
    /* Premium article typography */
    .prose-article {
        font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
        font-size: 1.0625rem;       /* 17px */
        line-height: 1.85;
        color: #2D2D2D;
        letter-spacing: 0.01em;
    }

    /* Paragraph spacing */
    .prose-article br + br {
        display: block;
        content: '';
        margin-top: 1.5em;
    }

    /* First paragraph drop cap */
    .prose-article > p:first-of-type::first-letter {
        float: left;
        font-family: 'Outfit', sans-serif;
        font-size: 4rem;
        font-weight: 800;
        line-height: 0.8;
        color: #C62828;
        margin: 0.08em 0.12em 0 0;
        padding: 0;
    }

    /* Heading styles within article body */
    .prose-article h2,
    .prose-article h3,
    .prose-article h4 {
        font-family: 'Outfit', sans-serif;
        font-weight: 700;
        color: #121212;
        margin: 2em 0 0.6em;
        line-height: 1.3;
    }
    .prose-article h2 { font-size: 1.5rem; }
    .prose-article h3 { font-size: 1.25rem; }
    .prose-article h4 { font-size: 1.1rem;  }

    /* Inline code */
    .prose-article code {
        background: #FAF6EE;
        border: 1px solid #e2d9c8;
        border-radius: 4px;
        padding: 0.15em 0.4em;
        font-size: 0.875em;
        color: #C62828;
    }

    /* Blockquote — styled as pull-quote */
    .prose-article blockquote {
        margin: 2em 0;
        padding: 1.25em 1.5em;
        border-left: 4px solid #C62828;
        background: linear-gradient(135deg, #FFF8F0 0%, #FAF6EE 100%);
        border-radius: 0 12px 12px 0;
        font-style: italic;
        font-size: 1.1em;
        color: #2D2D2D;
        position: relative;
    }
    .prose-article blockquote::before {
        content: '\201C';
        font-size: 3.5rem;
        color: #C62828;
        opacity: 0.25;
        line-height: 1;
        position: absolute;
        top: -8px;
        left: 12px;
        font-family: Georgia, serif;
    }

    /* Links */
    .prose-article a {
        color: #C62828;
        text-decoration: underline;
        text-decoration-color: #C62828/40;
        text-underline-offset: 3px;
        transition: color 0.2s ease, text-decoration-color 0.2s ease;
    }
    .prose-article a:hover {
        color: #FFB300;
        text-decoration-color: #FFB300;
    }

    /* Lists */
    .prose-article ul,
    .prose-article ol {
        margin: 1.25em 0;
        padding-left: 1.6em;
    }
    .prose-article li {
        margin-bottom: 0.5em;
    }
    .prose-article ul li { list-style: disc; }
    .prose-article ol li { list-style: decimal; }
    .prose-article ul li::marker,
    .prose-article ol li::marker {
        color: #C62828;
    }

    /* Horizontal rule */
    .prose-article hr {
        border: none;
        height: 2px;
        background: linear-gradient(to right, transparent, #C62828/20, transparent);
        margin: 2.5em 0;
    }

    /* Strong / Bold */
    .prose-article strong,
    .prose-article b {
        font-weight: 700;
        color: #121212;
    }

    /* Image inside body --*/
    .prose-article img {
        width: 100%;
        border-radius: 12px;
        margin: 1.5em 0;
        display: block;
    }

    /* Vertical writing mode for sidebar label */
    .writing-mode-vertical {
        writing-mode: vertical-rl;
        text-orientation: mixed;
        transform: rotate(180deg);
    }

    /* Article title gradient accent on large screens */
    @media (min-width: 1024px) {
        .article-title {
            text-shadow: 0 0 60px rgba(198, 40, 40, 0.15);
        }
    }

    /* Line clamp utilities */
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    /* Smooth scroll behavior */
    html {
        scroll-behavior: smooth;
    }
</style>

{{-- ========================================== --}}
{{-- PAGE SCRIPTS --}}
{{-- ========================================== --}}
<script>
    // ─── Reading Progress Bar ────────────────────────────────────────────────
    (function () {
        const bar = document.getElementById('reading-progress-bar');
        if (!bar) return;

        function updateProgress() {
            const scrollTop = window.scrollY || document.documentElement.scrollTop;
            const docHeight = document.documentElement.scrollHeight - document.documentElement.clientHeight;
            const pct = docHeight > 0 ? Math.min(100, (scrollTop / docHeight) * 100) : 0;
            bar.style.width = pct + '%';
        }

        window.addEventListener('scroll', updateProgress, { passive: true });
        updateProgress();
    })();

    // ─── Back-to-Top Button visibility ──────────────────────────────────────
    (function () {
        const btn = document.getElementById('btn-back-to-top');
        if (!btn) return;

        function toggleBackTop() {
            if (window.scrollY > 400) {
                btn.style.opacity = '1';
                btn.style.transform = 'translateY(0)';
            } else {
                btn.style.opacity = '0';
                btn.style.transform = 'translateY(8px)';
            }
        }

        window.addEventListener('scroll', toggleBackTop, { passive: true });
        toggleBackTop();
    })();

    // ─── Copy Article Link ───────────────────────────────────────────────────
    function copyArticleLink() {
        const url = window.location.href;
        const toast = document.getElementById('copy-toast');

        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(url).then(showToast);
        } else {
            // Fallback for non-HTTPS / older browsers
            const ta = document.createElement('textarea');
            ta.value = url;
            ta.style.position = 'fixed';
            ta.style.left = '-9999px';
            document.body.appendChild(ta);
            ta.select();
            try { document.execCommand('copy'); showToast(); } catch (_) {}
            document.body.removeChild(ta);
        }

        function showToast() {
            if (!toast) return;
            toast.style.opacity = '1';
            toast.style.transform = 'translateX(-50%) translateY(0)';
            setTimeout(function () {
                toast.style.opacity = '0';
                toast.style.transform = 'translateX(-50%) translateY(16px)';
            }, 2500);
        }
    }
</script>

@endsection
