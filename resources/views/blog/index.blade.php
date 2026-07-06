@extends('layouts.app')

@section('title', 'Blog — Cerita, Resep & Promo Wonton Chili Oil')
@section('meta_description', 'Jelajahi artikel blog Wonton Chili Oil: resep rahasia warisan keluarga, promo terbaru, dan kisah di balik setiap sajian wonton istimewa.')

@section('content')

{{-- ========================================== --}}
{{-- BLOG HERO HEADER --}}
{{-- ========================================== --}}
<section class="relative overflow-hidden bg-obsidian-black pt-28 pb-20">
    {{-- Background radial glow effect --}}
    <div class="absolute inset-0 pointer-events-none">
        <div class="absolute top-0 left-1/4 w-96 h-96 bg-chili-crimson/20 rounded-full blur-[120px]"></div>
        <div class="absolute bottom-0 right-1/4 w-80 h-80 bg-golden-amber/15 rounded-full blur-[100px]"></div>
    </div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        {{-- Badge --}}
        <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-chili-crimson/15 border border-chili-crimson/30 text-chili-crimson text-sm font-semibold mb-6">
            <span>📝</span>
            <span>Wonton Blog</span>
        </div>

        {{-- Heading --}}
        <h1 class="font-heading font-extrabold text-4xl sm:text-5xl lg:text-6xl text-white leading-tight mb-4">
            Cerita, Resep &
            <span class="bg-gradient-to-r from-chili-crimson to-golden-amber bg-clip-text text-transparent">
                Promo Terbaru
            </span>
        </h1>

        <p class="text-white/60 text-lg max-w-2xl mx-auto mb-10 leading-relaxed">
            Dari dapur kami langsung ke layar Anda — temukan kisah di balik setiap sajian, resep rahasia warisan keluarga, dan penawaran spesial yang sayang dilewatkan.
        </p>

        {{-- ================================ --}}
        {{-- SEARCH BAR --}}
        {{-- ================================ --}}
        <form method="GET" action="{{ route('blog.index') }}" id="blog-search-form" class="max-w-2xl mx-auto">
            {{-- Preserve active category filter when searching --}}
            @if(request('category'))
                <input type="hidden" name="category" value="{{ request('category') }}">
            @endif

            <div class="relative group">
                <div class="absolute inset-y-0 left-4 flex items-center pointer-events-none">
                    <svg class="w-5 h-5 text-white/40 group-focus-within:text-chili-crimson transition-colors duration-300" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                    </svg>
                </div>
                <input
                    id="blog-search-input"
                    type="text"
                    name="search"
                    value="{{ $search ?? '' }}"
                    placeholder="Cari artikel, resep, atau promo..."
                    class="w-full pl-12 pr-32 py-4 rounded-2xl bg-white/10 backdrop-blur-md border border-white/15 text-white placeholder:text-white/40 focus:outline-none focus:border-chili-crimson/60 focus:bg-white/15 focus:ring-2 focus:ring-chili-crimson/20 transition-all duration-300 text-base"
                >
                <button
                    type="submit"
                    id="blog-search-submit"
                    class="absolute inset-y-2 right-2 px-5 rounded-xl bg-chili-crimson text-white font-semibold text-sm hover:bg-chili-crimson/90 active:scale-95 transition-all duration-300 shadow-lg shadow-chili-crimson/30"
                >
                    Cari
                </button>
            </div>
        </form>
    </div>
</section>

{{-- ========================================== --}}
{{-- CATEGORY FILTER TABS --}}
{{-- ========================================== --}}
<div class="bg-obsidian-black/90 backdrop-blur-sm sticky top-16 sm:top-20 z-40 border-b border-white/8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center gap-2 overflow-x-auto py-3 scrollbar-hide -mx-2 px-2">

            {{-- All Posts --}}
            <a href="{{ route('blog.index', array_filter(['search' => $search])) }}"
               id="filter-all"
               class="flex-shrink-0 inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-sm font-semibold transition-all duration-300
                      {{ !$categorySlug ? 'bg-chili-crimson text-white shadow-lg shadow-chili-crimson/30' : 'text-white/60 hover:text-white hover:bg-white/10' }}">
                <span>🍜</span>
                <span>Semua</span>
            </a>

            {{-- Dynamic Category Filters --}}
            @foreach($categories as $category)
                <a href="{{ route('blog.index', array_filter(['category' => $category->slug, 'search' => $search])) }}"
                   id="filter-{{ $category->slug }}"
                   class="flex-shrink-0 inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-sm font-semibold transition-all duration-300
                          {{ $categorySlug === $category->slug ? 'bg-golden-amber text-obsidian-black shadow-lg shadow-golden-amber/30' : 'text-white/60 hover:text-white hover:bg-white/10' }}">
                    @if(strtolower($category->name) === 'promo')
                        <span>🎉</span>
                    @elseif(strtolower($category->name) === 'resep')
                        <span>📖</span>
                    @elseif(strtolower($category->name) === 'kisah')
                        <span>✨</span>
                    @else
                        <span>📌</span>
                    @endif
                    <span>{{ $category->name }}</span>
                </a>
            @endforeach
        </div>
    </div>
</div>

{{-- ========================================== --}}
{{-- MAIN CONTENT AREA --}}
{{-- ========================================== --}}
<section class="bg-warm-cream min-h-screen py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- ============================== --}}
        {{-- Active Filter Info Bar --}}
        {{-- ============================== --}}
        @if($search || $categorySlug)
        <div class="mb-8 flex flex-wrap items-center gap-3">
            <span class="text-charcoal-grey/60 text-sm">Menampilkan hasil untuk:</span>

            @if($search)
            <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-chili-crimson/10 border border-chili-crimson/20 text-chili-crimson text-sm font-medium">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                </svg>
                "{{ $search }}"
                <a href="{{ route('blog.index', array_filter(['category' => $categorySlug])) }}" class="hover:opacity-70 transition-opacity">
                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </a>
            </span>
            @endif

            @if($categorySlug)
            @php $activeCategory = $categories->firstWhere('slug', $categorySlug); @endphp
            <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-golden-amber/10 border border-golden-amber/20 text-golden-amber text-sm font-medium">
                📌 {{ $activeCategory?->name ?? $categorySlug }}
                <a href="{{ route('blog.index', array_filter(['search' => $search])) }}" class="hover:opacity-70 transition-opacity">
                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </a>
            </span>
            @endif

            <span class="text-charcoal-grey/50 text-sm">— {{ $posts->total() }} artikel ditemukan</span>
        </div>
        @else
        <div class="mb-8">
            <p class="text-charcoal-grey/50 text-sm">Menampilkan <span class="font-semibold text-charcoal-grey">{{ $posts->total() }}</span> artikel terbaru</p>
        </div>
        @endif

        {{-- ============================== --}}
        {{-- BLOG POST GRID --}}
        {{-- ============================== --}}
        @if($posts->isEmpty())
            {{-- Empty State --}}
            <div class="text-center py-24">
                <div class="text-6xl mb-6">🍜</div>
                <h2 class="font-heading font-bold text-2xl text-charcoal-grey mb-3">Artikel Tidak Ditemukan</h2>
                <p class="text-charcoal-grey/60 mb-8 max-w-sm mx-auto">
                    Hmm, sepertinya tidak ada artikel yang cocok dengan pencarianmu. Coba kata kunci lain atau telusuri semua kategori.
                </p>
                <a href="{{ route('blog.index') }}"
                   class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-chili-crimson text-white font-semibold hover:bg-chili-crimson/90 hover:scale-[1.02] active:scale-95 transition-all duration-300 shadow-lg shadow-chili-crimson/25">
                    Lihat Semua Artikel
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 xl:gap-8">
                @foreach($posts as $index => $post)
                <article
                    id="post-card-{{ $post->id }}"
                    class="group bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl hover:shadow-black/10 border border-black/5 transition-all duration-500 hover:-translate-y-1.5 flex flex-col"
                    style="animation: fadeInUp 0.5s ease both; animation-delay: {{ $index * 60 }}ms;"
                >
                    {{-- Post Image --}}
                    <a href="{{ route('blog.show', $post->slug) }}" class="block overflow-hidden aspect-[16/9] bg-gradient-to-br from-obsidian-black to-chili-crimson/30 relative">
                        @if($post->image_path)
                            <img
                                src="{{ asset('storage/' . $post->image_path) }}"
                                alt="{{ $post->title }}"
                                loading="lazy"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700"
                            >
                        @else
                            {{-- Placeholder illustration when no image --}}
                            <div class="absolute inset-0 flex items-center justify-center">
                                <div class="text-center">
                                    <span class="text-5xl opacity-60">🥟</span>
                                </div>
                            </div>
                            <div class="absolute inset-0 bg-gradient-to-br from-chili-crimson/20 via-obsidian-black/40 to-golden-amber/10"></div>
                        @endif

                        {{-- Category Badge --}}
                        @if($post->category)
                        <div class="absolute top-3 left-3">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-golden-amber text-obsidian-black shadow-sm">
                                {{ $post->category->name }}
                            </span>
                        </div>
                        @endif
                    </a>

                    {{-- Post Body --}}
                    <div class="p-5 sm:p-6 flex flex-col flex-grow">
                        {{-- Meta --}}
                        <div class="flex items-center gap-2 text-xs text-charcoal-grey/50 mb-3">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                            </svg>
                            <time datetime="{{ $post->created_at->format('Y-m-d') }}">
                                {{ $post->created_at->translatedFormat('d M Y') }}
                            </time>

                            @if($post->body)
                            <span class="text-black/15">•</span>
                            <span>{{ max(1, (int) (str_word_count(strip_tags($post->body)) / 200)) }} menit baca</span>
                            @endif
                        </div>

                        {{-- Title --}}
                        <h2 class="font-heading font-bold text-lg leading-snug text-charcoal-grey group-hover:text-chili-crimson transition-colors duration-300 mb-2 line-clamp-2">
                            <a href="{{ route('blog.show', $post->slug) }}">
                                {{ $post->title }}
                            </a>
                        </h2>

                        {{-- Excerpt --}}
                        <p class="text-charcoal-grey/65 text-sm leading-relaxed line-clamp-3 flex-grow mb-5">
                            {{ Str::limit(strip_tags($post->body), 130) }}
                        </p>

                        {{-- Read More CTA --}}
                        <a href="{{ route('blog.show', $post->slug) }}"
                           class="inline-flex items-center gap-1.5 text-sm font-semibold text-chili-crimson hover:gap-2.5 transition-all duration-300 group/link mt-auto">
                            Baca Selengkapnya
                            <svg class="w-4 h-4 transition-transform duration-300 group-hover/link:translate-x-1" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                            </svg>
                        </a>
                    </div>
                </article>
                @endforeach
            </div>

            {{-- ============================== --}}
            {{-- PAGINATION --}}
            {{-- ============================== --}}
            @if($posts->hasPages())
            <div class="mt-14 flex justify-center">
                <div class="pagination-wrapper">
                    {{ $posts->links() }}
                </div>
            </div>
            @endif
        @endif
    </div>
</section>

{{-- ========================================== --}}
{{-- NEWSLETTER / CTA BOTTOM SECTION --}}
{{-- ========================================== --}}
<section class="bg-obsidian-black py-20 relative overflow-hidden">
    <div class="absolute inset-0 pointer-events-none">
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[300px] bg-chili-crimson/10 rounded-full blur-[100px]"></div>
    </div>

    <div class="relative max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="text-4xl mb-4">🌶️</div>
        <h2 class="font-heading font-extrabold text-3xl sm:text-4xl text-white mb-3">
            Jangan Lewatkan Satu Artikelpun
        </h2>
        <p class="text-white/55 text-base mb-8 max-w-md mx-auto leading-relaxed">
            Ikuti kami di WhatsApp untuk mendapatkan notifikasi artikel terbaru, promo eksklusif, dan resep rahasia langsung di genggaman.
        </p>
        <a href="https://wa.me/{{ config('services.whatsapp.number') }}"
           target="_blank"
           rel="noopener noreferrer"
           id="blog-cta-whatsapp"
           class="inline-flex items-center gap-2.5 px-7 py-3.5 rounded-full bg-chili-crimson text-white font-semibold shadow-xl shadow-chili-crimson/30 hover:bg-chili-crimson/90 hover:scale-[1.03] active:scale-[0.97] transition-all duration-300">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.514 2.266 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.502-5.724-1.455L0 24zm6.59-4.846c1.665.988 3.3 1.477 5.362 1.479 5.485.002 9.948-4.457 9.951-9.934.002-2.652-1.03-5.147-2.905-7.025-1.876-1.878-4.373-2.912-7.029-2.913-5.486 0-9.95 4.456-9.953 9.934-.001 2.059.54 4.071 1.567 5.857l-.999 3.647 3.738-.98c1.71.933 3.35 1.42 5.269 1.42zm11.366-7.406c-.312-.156-1.848-.91-2.133-1.014-.286-.105-.494-.156-.701.156-.207.312-.804 1.014-.986 1.22-.182.207-.364.233-.676.078-2.028-1.017-3.327-2.27-4.664-4.571-.353-.609.353-.565 1.011-1.88.111-.227.056-.427-.028-.583-.083-.156-.701-1.688-.961-2.312-.253-.607-.512-.526-.701-.536-.182-.009-.39-.011-.597-.011-.207 0-.545.078-.83.39-.286.312-1.09 1.065-1.09 2.597 0 1.533 1.115 3.018 1.271 3.226.156.207 2.196 3.353 5.32 4.704.743.322 1.323.514 1.777.658.747.237 1.428.204 1.966.124.6-.09 1.848-.754 2.11-1.48.261-.727.261-1.351.182-1.48-.078-.129-.286-.207-.597-.364z"/>
            </svg>
            Ikuti Kami di WhatsApp
        </a>
    </div>
</section>

{{-- ========================================== --}}
{{-- PAGE STYLES --}}
{{-- ========================================== --}}
<style>
    /* Hide scrollbar for category filter overflow */
    .scrollbar-hide {
        -ms-overflow-style: none;
        scrollbar-width: none;
    }
    .scrollbar-hide::-webkit-scrollbar {
        display: none;
    }

    /* Card fade-in-up animation */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Line clamp utilities */
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .line-clamp-3 {
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    /* Laravel Pagination styling for warm-cream bg */
    .pagination-wrapper nav {
        display: flex;
        justify-content: center;
    }
    .pagination-wrapper nav > div:first-child {
        display: none; /* Hide "Showing X to Y of Z results" */
    }
    .pagination-wrapper span[aria-current="page"] > span {
        background-color: #C62828 !important;
        border-color: #C62828 !important;
        color: #fff !important;
    }
    .pagination-wrapper a {
        color: #2D2D2D;
        transition: all 0.2s;
    }
    .pagination-wrapper a:hover {
        background-color: #C62828;
        border-color: #C62828;
        color: #fff;
    }
</style>

@endsection
