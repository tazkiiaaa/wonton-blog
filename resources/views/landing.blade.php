@extends('layouts.app')

@section('title', 'Wonton Chili Oil — Spesialis Wonton Premium & Chili Oil')
@section('meta_description', 'Sensasi wonton premium dengan chili oil pedas gurih buatan rumah. Resep warisan keluarga, dibuat segar setiap hari. Pesan sekarang via WhatsApp!')

@section('content')
{{-- ============================================================ --}}
{{-- HERO SECTION --}}
{{-- ============================================================ --}}
<section id="hero" class="relative overflow-hidden bg-gradient-to-br from-warm-cream via-warm-cream to-golden-amber/10">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 md:py-24 lg:py-32">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-16 items-center">

      {{-- Left: Copy & CTA --}}
      <div class="text-center lg:text-left order-2 lg:order-1">
        {{-- Badge --}}
        <span class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full text-xs font-semibold bg-chili-crimson/10 text-chili-crimson mb-6 tracking-wide uppercase">
          🌶️ Resep Warisan Otentik
        </span>

        {{-- Headline --}}
        <h1 class="font-heading font-extrabold text-4xl sm:text-5xl md:text-6xl text-obsidian-black tracking-tight leading-[1.1] mb-6">
          Sensasi <span class="text-chili-crimson">Wonton Premium</span>
          <br class="hidden sm:inline" />
          dengan Chili Oil Pilihan
        </h1>

        {{-- Subheadline --}}
        <p class="text-lg md:text-xl text-charcoal-grey/80 font-light leading-relaxed max-w-xl mx-auto lg:mx-0 mb-10">
          Nikmati kelembutan kulit wonton tipis dengan isian daging ayam segar gurih melimpah, disiram
          <strong class="font-medium text-charcoal-grey">chili oil pedas-gurih buatan rumah</strong>
          yang diolah higienis dari resep warisan keluarga.
        </p>

        {{-- CTA Buttons --}}
        <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-4">
          <a href="https://wa.me/{{ config('services.whatsapp.number') }}?text={{ urlencode('Halo Wonton Chili Oil, saya ingin memesan...') }}"
             target="_blank"
             rel="noopener noreferrer"
             class="inline-flex items-center justify-center w-full sm:w-auto px-8 py-3.5 rounded-full bg-chili-crimson text-white font-semibold text-base shadow-lg shadow-chili-crimson/25 hover:bg-chili-crimson/90 hover:shadow-xl hover:shadow-chili-crimson/30 hover:scale-[1.03] active:scale-[0.97] transition-all duration-300">
            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
              <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.514 2.266 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.502-5.724-1.455L0 24zm6.59-4.846c1.665.988 3.3 1.477 5.362 1.479 5.485.002 9.948-4.457 9.951-9.934.002-2.652-1.03-5.147-2.905-7.025-1.876-1.878-4.373-2.912-7.029-2.913-5.486 0-9.95 4.456-9.953 9.934-.001 2.059.54 4.071 1.567 5.857l-.999 3.647 3.738-.98c1.71.933 3.35 1.42 5.269 1.42zm11.366-7.406c-.312-.156-1.848-.91-2.133-1.014-.286-.105-.494-.156-.701.156-.207.312-.804 1.014-.986 1.22-.182.207-.364.233-.676.078-2.028-1.017-3.327-2.27-4.664-4.571-.353-.609.353-.565 1.011-1.88.111-.227.056-.427-.028-.583-.083-.156-.701-1.688-.961-2.312-.253-.607-.512-.526-.701-.536-.182-.009-.39-.011-.597-.011-.207 0-.545.078-.83.39-.286.312-1.09 1.065-1.09 2.597 0 1.533 1.115 3.018 1.271 3.226.156.207 2.196 3.353 5.32 4.704.743.322 1.323.514 1.777.658.747.237 1.428.204 1.966.124.6-.09 1.848-.754 2.11-1.48.261-.727.261-1.351.182-1.48-.078-.129-.286-.207-.597-.364z"/>
            </svg>
            Pesan Sekarang
          </a>
          <a href="#menu"
             class="inline-flex items-center justify-center w-full sm:w-auto px-8 py-3.5 rounded-full bg-white text-charcoal-grey border border-black/10 font-semibold text-base hover:bg-obsidian-black hover:text-white hover:border-obsidian-black transition-all duration-300">
            Lihat Menu Kami
            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
            </svg>
          </a>
        </div>

        {{-- Social Proof Mini --}}
        <div class="mt-10 flex items-center justify-center lg:justify-start gap-6 text-sm text-charcoal-grey/60">
          <div class="flex items-center gap-1.5">
            <span class="text-golden-amber">★★★★★</span>
            <span class="font-medium">4.9/5</span>
          </div>
          <div class="w-px h-4 bg-black/10"></div>
          <span>500+ pelanggan puas</span>
          <div class="w-px h-4 bg-black/10"></div>
          <span>📍 Sragen</span>
        </div>
      </div>

      {{-- Right: Hero Image --}}
      <div class="relative order-1 lg:order-2 flex justify-center lg:justify-end">
        {{-- Decorative glow behind image --}}
        <div class="absolute -inset-4 bg-gradient-to-br from-chili-crimson/20 via-golden-amber/15 to-transparent rounded-full blur-3xl opacity-60"></div>

        {{-- Image container with glassmorphism frame --}}
        <div class="relative w-full max-w-md lg:max-w-lg aspect-square rounded-3xl overflow-hidden shadow-2xl shadow-obsidian-black/15 ring-1 ring-white/20">
          <img
            src="{{ asset('images/hero_wonton_chili.webp') }}"
            alt="Wonton premium dengan chili oil pedas gurih buatan rumah, disajikan dalam mangkuk keramik dengan taburan wijen dan irisan cabai"
            class="w-full h-full object-cover"
            loading="eager"
          />
          {{-- Glassmorphism overlay gradient --}}
          <div class="absolute inset-0 bg-gradient-to-t from-obsidian-black/30 via-transparent to-transparent"></div>

          {{-- Floating badge on image --}}
          <div class="absolute bottom-4 left-4 right-4 backdrop-blur-md bg-white/15 rounded-2xl border border-white/20 p-4">
            <p class="text-white text-sm font-medium leading-snug">
              🔥 <strong>Best Seller</strong> — Wonton Chili Oil Original
            </p>
          </div>
        </div>
      </div>

    </div>
  </div>

  {{-- Decorative wave divider --}}
  <div class="absolute bottom-0 left-0 right-0">
    <svg class="w-full h-12 md:h-16" viewBox="0 0 1440 48" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
      <path d="M0 48h1440V16c-240 20-480 32-720 32S240 36 0 16v32z" fill="#FAF6EE"/>
    </svg>
  </div>
</section>

{{-- ============================================================ --}}
{{-- STORY SECTION --}}
{{-- ============================================================ --}}
<section id="story" class="py-16 md:py-24 bg-warm-cream">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-20 items-center">
      
      {{-- Left: Image with visual frames & floating card --}}
      <div class="relative flex justify-center order-2 lg:order-1">
        {{-- Decorative color block/glow behind image --}}
        <div class="absolute -inset-4 bg-gradient-to-br from-golden-amber/20 to-chili-crimson/15 rounded-3xl blur-2xl opacity-40"></div>
        
        {{-- Main Image Container --}}
        <div class="relative w-full max-w-md lg:max-w-lg aspect-square rounded-3xl overflow-hidden shadow-xl ring-1 ring-black/5 hover:scale-[1.01] transition-transform duration-500">
          <img 
            src="{{ asset('images/story_ingredients.webp') }}" 
            alt="Bahan-bahan segar pembuatan wonton: daging ayam segar, cabai merah segar, bawang putih, jahe, dan rempah-rempah pilihan"
            class="w-full h-full object-cover"
            loading="lazy"
          />
          <div class="absolute inset-0 bg-gradient-to-t from-obsidian-black/40 via-transparent to-transparent"></div>
        </div>

        {{-- Floating Glassmorphism Badge --}}
        <div class="absolute -bottom-6 right-4 sm:right-10 max-w-xs backdrop-blur-md bg-white/70 border border-white/40 rounded-2xl p-4 shadow-lg hover:translate-y-[-4px] transition-all duration-300">
          <div class="flex items-start gap-3">
            <span class="text-2xl">✨</span>
            <div>
              <h4 class="font-heading font-bold text-obsidian-black text-sm">Garansi Kualitas</h4>
              <p class="text-xs text-charcoal-grey/80 mt-1 leading-relaxed">
                100% daging ayam segar premium, diolah bersih tanpa tambahan bahan pengawet.
              </p>
            </div>
          </div>
        </div>
      </div>

      {{-- Right: Content / Storytelling --}}
      <div class="order-1 lg:order-2 text-center lg:text-left">
        {{-- Subtitle --}}
        <span class="text-sm font-semibold text-chili-crimson tracking-wider uppercase">
          Kisah Di Balik Rasa
        </span>

        {{-- Main Heading --}}
        <h2 class="font-heading font-extrabold text-3xl sm:text-4xl text-obsidian-black tracking-tight leading-tight mt-3 mb-6">
          Resep Warisan Keluarga <br class="hidden sm:inline" />
          yang Senantiasa Dijaga Keasliannya
        </h2>

        {{-- Descriptions --}}
        <div class="space-y-4 text-charcoal-grey/80 leading-relaxed text-base md:text-lg font-light">
          <p>
            Perjalanan rasa <strong>Wonton Chili Oil</strong> kami bermula dari dapur keluarga, tempat resep warisan turun-temurun diracik dengan penuh cinta. Kami percaya bahwa kelezatan yang sejati lahir dari dedikasi untuk menjaga cita rasa tradisional yang otentik.
          </p>
          <p>
            Setiap porsi wonton kami dibuat menggunakan <strong>100% daging ayam segar pilihan</strong> yang dibungkus dengan kulit pangsit tipis nan lembut, menghasilkan tekstur isian yang padat dan <em>juicy</em>. Disiram dengan racikan <strong>chili oil khas buatan rumah</strong> yang memadukan pedasnya cabai merah segar, harumnya bawang putih, dan aroma rempah-rempah pilihan yang khas.
          </p>
          <p>
            Kami berkomitmen untuk mempertahankan proses pembuatan yang <strong>higienis, segar, dan tanpa bahan pengawet</strong>. Kami memproduksi wonton dalam jumlah terbatas setiap harinya demi menjamin kualitas rasa prima yang menggugah selera langsung ke meja Anda.
          </p>
        </div>

        {{-- High-level specs/badges --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-8 pt-8 border-t border-black/5">
          <div class="flex items-center gap-3 justify-center lg:justify-start">
            <div class="flex-shrink-0 w-10 h-10 rounded-full bg-chili-crimson/10 flex items-center justify-center text-chili-crimson font-bold">
              🐔
            </div>
            <span class="text-sm font-semibold text-obsidian-black">Daging Segar</span>
          </div>
          <div class="flex items-center gap-3 justify-center lg:justify-start">
            <div class="flex-shrink-0 w-10 h-10 rounded-full bg-golden-amber/10 flex items-center justify-center text-golden-amber font-bold">
              🌶️
            </div>
            <span class="text-sm font-semibold text-obsidian-black">Cabai Pilihan</span>
          </div>
          <div class="flex items-center gap-3 justify-center lg:justify-start">
            <div class="flex-shrink-0 w-10 h-10 rounded-full bg-green-500/10 flex items-center justify-center text-green-600 font-bold">
              🧼
            </div>
            <span class="text-sm font-semibold text-obsidian-black">100% Higienis</span>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

{{-- ============================================================ --}}
{{-- MENU SHOWCASE SECTION --}}
{{-- ============================================================ --}}
<section id="menu" class="py-16 md:py-24 bg-obsidian-black relative overflow-hidden">

  {{-- Decorative background blobs --}}
  <div class="absolute top-0 left-0 w-72 h-72 bg-chili-crimson/10 rounded-full blur-3xl -translate-x-1/2 -translate-y-1/2 pointer-events-none"></div>
  <div class="absolute bottom-0 right-0 w-96 h-96 bg-golden-amber/8 rounded-full blur-3xl translate-x-1/3 translate-y-1/3 pointer-events-none"></div>

  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

    {{-- Section Header --}}
    <div class="text-center mb-12 md:mb-16">
      <span class="inline-block text-sm font-semibold text-golden-amber tracking-widest uppercase mb-4">
        🍜 Pilihan Menu Kami
      </span>
      <h2 class="font-heading font-extrabold text-3xl sm:text-4xl md:text-5xl text-white tracking-tight leading-tight mb-4">
        Temukan Menu <span class="text-chili-crimson">Favorit</span> Kamu
      </h2>
      <p class="max-w-2xl mx-auto text-white/60 text-base md:text-lg font-light leading-relaxed">
        Dari wonton basah yang lembut hingga wonton goreng yang crispy — semua dibuat segar setiap hari dengan bahan pilihan terbaik.
      </p>
    </div>

    {{-- Alpine.js Filter Container --}}
    <div
      x-data="{
        activeCategory: 'semua',
        menus: {{ Js::from($menus) }},
        get filteredMenus() {
          if (this.activeCategory === 'semua') return this.menus;
          return this.menus.filter(m => m.category === this.activeCategory);
        }
      }"
    >

      {{-- Filter Tabs --}}
      <div class="flex items-center justify-center gap-2 sm:gap-3 mb-10 flex-wrap">
        <template x-for="tab in [
          { key: 'semua', label: 'Semua Menu', icon: '🥟' },
          { key: 'basah',  label: 'Wonton Basah', icon: '🍜' },
          { key: 'goreng', label: 'Wonton Goreng', icon: '🍳' }
        ]" :key="tab.key">
          <button
            type="button"
            @click="activeCategory = tab.key"
            :class="activeCategory === tab.key
              ? 'bg-chili-crimson text-white shadow-lg shadow-chili-crimson/30 scale-105'
              : 'bg-white/10 text-white/70 hover:bg-white/20 hover:text-white'"
            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full text-sm font-semibold transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-chili-crimson/60 backdrop-blur-sm border border-white/10"
            :id="'filter-btn-' + tab.key"
          >
            <span x-text="tab.icon" class="text-base leading-none"></span>
            <span x-text="tab.label"></span>
          </button>
        </template>
      </div>


      {{-- Menu Cards Grid (server-side Blade + Alpine x-show filter) --}}
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($menus as $index => $menu)
          <div
            x-show="activeCategory === 'semua' || activeCategory === '{{ $menu['category'] }}'"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-4 scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            class="flex"
          >
            <x-menu-card
              :name="$menu['name']"
              :price="$menu['price']"
              :spiciness="$menu['spiciness']"
              :image="$menu['image']"
              :description="$menu['description']"
              :badge="$menu['badge'] ?? null"
            />
          </div>
        @endforeach
      </div>

      {{-- Empty state --}}
      <div
        x-show="filteredMenus.length === 0"
        x-transition
        class="text-center py-16 text-white/40"
      >
        <span class="text-5xl mb-4 block">🔍</span>
        <p class="text-lg font-medium">Menu tidak ditemukan untuk kategori ini.</p>
      </div>

    </div>{{-- end x-data --}}

    {{-- Bottom CTA --}}
    <div class="mt-14 text-center">
      <p class="text-white/60 text-sm mb-5">Mau tahu lebih lanjut atau pesan sekarang?</p>
      <a href="https://wa.me/{{ config('services.whatsapp.number') }}?text={{ urlencode('Halo Wonton Chili Oil, saya ingin melihat menu lengkap dan memesan!') }}"
         target="_blank"
         rel="noopener noreferrer"
         class="inline-flex items-center justify-center gap-2 px-8 py-3.5 rounded-full bg-golden-amber text-obsidian-black font-bold text-base shadow-lg shadow-golden-amber/30 hover:bg-golden-amber/90 hover:shadow-xl hover:shadow-golden-amber/40 hover:scale-[1.03] active:scale-[0.97] transition-all duration-300">
        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
          <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.514 2.266 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.502-5.724-1.455L0 24zm6.59-4.846c1.665.988 3.3 1.477 5.362 1.479 5.485.002 9.948-4.457 9.951-9.934.002-2.652-1.03-5.147-2.905-7.025-1.876-1.878-4.373-2.912-7.029-2.913-5.486 0-9.95 4.456-9.953 9.934-.001 2.059.54 4.071 1.567 5.857l-.999 3.647 3.738-.98c1.71.933 3.35 1.42 5.269 1.42zm11.366-7.406c-.312-.156-1.848-.91-2.133-1.014-.286-.105-.494-.156-.701.156-.207.312-.804 1.014-.986 1.22-.182.207-.364.233-.676.078-2.028-1.017-3.327-2.27-4.664-4.571-.353-.609.353-.565 1.011-1.88.111-.227.056-.427-.028-.583-.083-.156-.701-1.688-.961-2.312-.253-.607-.512-.526-.701-.536-.182-.009-.39-.011-.597-.011-.207 0-.545.078-.83.39-.286.312-1.09 1.065-1.09 2.597 0 1.533 1.115 3.018 1.271 3.226.156.207 2.196 3.353 5.32 4.704.743.322 1.323.514 1.777.658.747.237 1.428.204 1.966.124.6-.09 1.848-.754 2.11-1.48.261-.727.261-1.351.182-1.48-.078-.129-.286-.207-.597-.364z"/>
        </svg>
        Pesan via WhatsApp
      </a>
    </div>

  </div>
</section>

{{-- ============================================================ --}}
{{-- TESTIMONIAL SECTION --}}
{{-- ============================================================ --}}
<section id="testimoni" class="py-16 md:py-24 bg-warm-cream relative overflow-hidden">

  {{-- Decorative background --}}
  <div class="absolute top-0 right-0 w-80 h-80 bg-chili-crimson/5 rounded-full blur-3xl translate-x-1/2 -translate-y-1/2 pointer-events-none"></div>
  <div class="absolute bottom-0 left-0 w-96 h-96 bg-golden-amber/8 rounded-full blur-3xl -translate-x-1/3 translate-y-1/3 pointer-events-none"></div>

  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

    {{-- Section Header --}}
    <div class="text-center mb-12 md:mb-16">
      <span class="inline-block text-sm font-semibold text-chili-crimson tracking-widest uppercase mb-4">
        💬 Kata Mereka
      </span>
      <h2 class="font-heading font-extrabold text-3xl sm:text-4xl md:text-5xl text-obsidian-black tracking-tight leading-tight mb-4">
        Pelanggan Kami <span class="text-chili-crimson">Berbicara</span>
      </h2>
      <p class="max-w-xl mx-auto text-charcoal-grey/70 text-base md:text-lg font-light leading-relaxed">
        Ribuan pelanggan telah merasakan sensasi wonton premium kami — ini cerita mereka.
      </p>
    </div>

    {{-- Testimonial Carousel (Alpine.js) --}}
    <div
      id="testimonial-carousel"
      x-data="{
        current: 0,
        autoplayInterval: null,
        testimonials: [
          {
            name: 'Anisa Rahma',
            location: 'Sragen',
            avatar: '👩',
            rating: 5,
            text: 'Serius ini enak banget! Wonton basah chili oil-nya bikin nagih. Kulit wontonnya tipis tapi ngga gampang robek, isian ayamnya banyak dan bumbu chili oil-nya maknyus banget. Udah jadi langganan tetap saya setiap minggu! 🔥',
            menu: 'Wonton Basah Chili Oil (Original)',
            badge: 'Pelanggan Setia'
          },
          {
            name: 'Budi Santoso',
            location: 'Solo',
            avatar: '👨',
            rating: 5,
            text: 'Awalnya penasaran sama wonton goreng BBQ-nya, eh ternyata ketagihan! Teksturnya crispy sempurna, sausnya unik dan bikin laper terus. Harganya juga bersahabat banget untuk kualitas sekelas ini. Highly recommended!',
            menu: 'Wonton Goreng BBQ Smoky',
            badge: 'Pembeli Terverifikasi'
          },
          {
            name: 'Dewi Kartika',
            location: 'Karanganyar',
            avatar: '👩‍🦱',
            rating: 5,
            text: 'Kemarin cobain Wonton Keju Spesial dan langsung jatuh cinta! Perpaduan keju mozzarella dengan chili oil-nya unexpected tapi justru juara. Anakku yang susah makan sampe minta nambah. Ini jadi menu wajib keluarga kami!',
            menu: 'Wonton Basah Keju Spesial',
            badge: 'Pelanggan Keluarga'
          },
          {
            name: 'Fajar Nugroho',
            location: 'Sukoharjo',
            avatar: '👨‍💼',
            rating: 5,
            text: 'Pesan via WhatsApp gampang banget, responsnya cepat dan ramah. Wontonnya sampai masih panas dan fresh. Wonton Goreng Chili Oil-nya itu level pedesnya pas banget — nendang tapi ngga bikin sakit perut. Top markotop!',
            menu: 'Wonton Goreng Chili Oil',
            badge: 'Order Online'
          },
          {
            name: 'Siti Nurhaliza',
            location: 'Wonogiri',
            avatar: '👩‍🍳',
            rating: 5,
            text: 'Udah nyoba hampir semua menu dan semuanya enak! Favorit saya tetap yang Wonton Basah Kuah Sup, rasanya hangat dan menenangkan. Cocok banget waktu hujan-hujanan. Porsinya juga generous, pasti kenyang dan puas!',
            menu: 'Wonton Basah Kuah Sup',
            badge: 'Food Enthusiast'
          }
        ],
        get prev() {
          return (this.current - 1 + this.testimonials.length) % this.testimonials.length;
        },
        get next() {
          return (this.current + 1) % this.testimonials.length;
        },
        goTo(index) {
          this.current = index;
        },
        startAutoplay() {
          this.autoplayInterval = setInterval(() => {
            this.current = this.next;
          }, 5000);
        },
        stopAutoplay() {
          clearInterval(this.autoplayInterval);
        }
      }"
      x-init="startAutoplay()"
      @mouseenter="stopAutoplay()"
      @mouseleave="startAutoplay()"
    >

      {{-- Main Carousel Slide --}}
      <div class="relative">

        {{-- Featured (center) card --}}
        <template x-for="(testimonial, index) in testimonials" :key="index">
          <div
            x-show="index === current"
            x-transition:enter="transition ease-out duration-500"
            x-transition:enter-start="opacity-0 scale-95 translate-y-4"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            x-transition:leave="transition ease-in duration-300"
            x-transition:leave-start="opacity-100 scale-100 translate-y-0"
            x-transition:leave-end="opacity-0 scale-95 -translate-y-4"
            class="max-w-3xl mx-auto"
          >
            {{-- Quote Card --}}
            <div class="relative bg-white rounded-3xl shadow-xl shadow-obsidian-black/8 p-8 md:p-12 border border-black/5">

              {{-- Decorative quote icon --}}
              <div class="absolute -top-5 left-8 w-10 h-10 bg-chili-crimson rounded-xl flex items-center justify-center shadow-lg shadow-chili-crimson/30">
                <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                  <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/>
                </svg>
              </div>

              {{-- Star Rating --}}
              <div class="flex items-center gap-1 mb-6 mt-2">
                <template x-for="star in 5" :key="star">
                  <svg
                    :class="star <= testimonial.rating ? 'text-golden-amber' : 'text-black/10'"
                    class="w-5 h-5 transition-colors duration-200"
                    fill="currentColor"
                    viewBox="0 0 24 24"
                  >
                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                  </svg>
                </template>
                <span class="ml-2 text-sm font-semibold text-charcoal-grey/60" x-text="testimonial.rating + '/5'"></span>
              </div>

              {{-- Testimonial Text --}}
              <blockquote class="text-charcoal-grey/80 text-base md:text-lg leading-relaxed font-light italic mb-8" x-text="'\"' + testimonial.text + '\"'"></blockquote>

              {{-- Menu badge --}}
              <div class="mb-6">
                <span
                  class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-golden-amber/10 text-golden-amber border border-golden-amber/20"
                  x-text="'🍜 ' + testimonial.menu"
                ></span>
              </div>

              {{-- Reviewer info --}}
              <div class="flex items-center gap-4 pt-6 border-t border-black/5">
                {{-- Avatar --}}
                <div class="flex-shrink-0 w-12 h-12 rounded-full bg-gradient-to-br from-chili-crimson/20 to-golden-amber/20 flex items-center justify-center text-2xl shadow-inner border border-white">
                  <span x-text="testimonial.avatar"></span>
                </div>
                {{-- Name & location --}}
                <div class="flex-1 min-w-0">
                  <p class="font-heading font-bold text-obsidian-black text-base truncate" x-text="testimonial.name"></p>
                  <p class="text-sm text-charcoal-grey/60 flex items-center gap-1">
                    <svg class="w-3.5 h-3.5 text-chili-crimson/70" fill="currentColor" viewBox="0 0 20 20">
                      <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                    </svg>
                    <span x-text="testimonial.location"></span>
                  </p>
                </div>
                {{-- Badge --}}
                <span
                  class="hidden sm:inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-chili-crimson/10 text-chili-crimson border border-chili-crimson/15 flex-shrink-0"
                  x-text="testimonial.badge"
                ></span>
              </div>

            </div>
          </div>
        </template>

        {{-- Prev / Next Buttons --}}
        <button
          type="button"
          id="testimonial-prev"
          @click="goTo(prev)"
          class="absolute left-0 top-1/2 -translate-y-1/2 -translate-x-4 md:-translate-x-8 w-11 h-11 rounded-full bg-white border border-black/10 shadow-md flex items-center justify-center text-charcoal-grey hover:bg-chili-crimson hover:text-white hover:border-chili-crimson hover:shadow-lg hover:shadow-chili-crimson/20 hover:scale-110 active:scale-95 transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-chili-crimson/40"
          aria-label="Testimoni sebelumnya"
        >
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
          </svg>
        </button>

        <button
          type="button"
          id="testimonial-next"
          @click="goTo(next)"
          class="absolute right-0 top-1/2 -translate-y-1/2 translate-x-4 md:translate-x-8 w-11 h-11 rounded-full bg-white border border-black/10 shadow-md flex items-center justify-center text-charcoal-grey hover:bg-chili-crimson hover:text-white hover:border-chili-crimson hover:shadow-lg hover:shadow-chili-crimson/20 hover:scale-110 active:scale-95 transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-chili-crimson/40"
          aria-label="Testimoni berikutnya"
        >
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
          </svg>
        </button>

      </div>

      {{-- Dot Indicators --}}
      <div class="flex items-center justify-center gap-2.5 mt-10">
        <template x-for="(testimonial, index) in testimonials" :key="index">
          <button
            type="button"
            @click="goTo(index)"
            :aria-label="'Testimoni ' + (index + 1)"
            :id="'testimonial-dot-' + index"
            :class="index === current
              ? 'w-8 bg-chili-crimson shadow-md shadow-chili-crimson/40'
              : 'w-2.5 bg-black/20 hover:bg-chili-crimson/50'"
            class="h-2.5 rounded-full transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-chili-crimson/40"
          ></button>
        </template>
      </div>

      {{-- Mini Preview Thumbnails (Visible desktop) --}}
      <div class="hidden md:flex items-center justify-center gap-4 mt-8">
        <template x-for="(testimonial, index) in testimonials" :key="'thumb-' + index">
          <button
            type="button"
            @click="goTo(index)"
            :class="index === current
              ? 'ring-2 ring-chili-crimson ring-offset-2 ring-offset-warm-cream scale-105 shadow-lg'
              : 'opacity-50 hover:opacity-80 hover:scale-105'"
            class="flex flex-col items-center gap-2 p-3 rounded-2xl bg-white border border-black/5 transition-all duration-300 cursor-pointer group"
          >
            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-chili-crimson/15 to-golden-amber/15 flex items-center justify-center text-xl">
              <span x-text="testimonial.avatar"></span>
            </div>
            <div class="text-center">
              <p class="text-xs font-semibold text-obsidian-black leading-tight" x-text="testimonial.name.split(' ')[0]"></p>
              <div class="flex gap-0.5 justify-center mt-0.5">
                <template x-for="s in 5" :key="s">
                  <svg class="w-2 h-2 text-golden-amber" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                  </svg>
                </template>
              </div>
            </div>
          </button>
        </template>
      </div>

      {{-- Social Proof Counter --}}
      <div class="mt-10 flex flex-col sm:flex-row items-center justify-center gap-6 sm:gap-12 text-center">
        <div>
          <p class="font-heading font-extrabold text-3xl text-obsidian-black">500+</p>
          <p class="text-sm text-charcoal-grey/60 mt-1">Pelanggan Puas</p>
        </div>
        <div class="hidden sm:block w-px h-10 bg-black/10"></div>
        <div>
          <p class="font-heading font-extrabold text-3xl text-obsidian-black">4.9<span class="text-golden-amber">/5</span></p>
          <p class="text-sm text-charcoal-grey/60 mt-1">Rating Rata-rata</p>
        </div>
        <div class="hidden sm:block w-px h-10 bg-black/10"></div>
        <div>
          <p class="font-heading font-extrabold text-3xl text-obsidian-black">100%</p>
          <p class="text-sm text-charcoal-grey/60 mt-1">Bahan Segar Harian</p>
        </div>
      </div>

    </div>{{-- end x-data --}}

  </div>
</section>

{{-- ============================================================ --}}
{{-- LOCATION & CONTACT SECTION --}}
{{-- ============================================================ --}}
<section id="lokasi" class="py-16 md:py-24 bg-obsidian-black relative overflow-hidden">

  {{-- Decorative background blobs --}}
  <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[600px] h-64 bg-chili-crimson/8 rounded-full blur-3xl pointer-events-none"></div>
  <div class="absolute bottom-0 left-0 w-80 h-80 bg-golden-amber/6 rounded-full blur-3xl -translate-x-1/3 translate-y-1/3 pointer-events-none"></div>
  <div class="absolute bottom-0 right-0 w-80 h-80 bg-chili-crimson/6 rounded-full blur-3xl translate-x-1/3 translate-y-1/3 pointer-events-none"></div>

  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

    {{-- Section Header --}}
    <div class="text-center mb-12 md:mb-16">
      <span class="inline-block text-sm font-semibold text-golden-amber tracking-widest uppercase mb-4">
        📍 Temukan Kami
      </span>
      <h2 class="font-heading font-extrabold text-3xl sm:text-4xl md:text-5xl text-white tracking-tight leading-tight mb-4">
        Lokasi <span class="text-chili-crimson">&amp; Kontak</span>
      </h2>
      <p class="max-w-xl mx-auto text-white/60 text-base md:text-lg font-light leading-relaxed">
        Mau mampir langsung atau pesan online? Kami siap melayani kamu dengan sepenuh hati!
      </p>
    </div>

    {{-- Main Grid: Map + Info --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12 items-start">

      {{-- Left: Google Maps Iframe --}}
      <div class="group relative rounded-3xl overflow-hidden shadow-2xl shadow-obsidian-black/50 ring-1 ring-white/10 hover:ring-golden-amber/30 transition-all duration-500">
        {{-- Map Label Badge --}}
        <div class="absolute top-4 left-4 z-10 backdrop-blur-md bg-obsidian-black/60 border border-white/15 rounded-xl px-3 py-2 flex items-center gap-2">
          <span class="text-golden-amber text-base">📍</span>
          <span class="text-white text-xs font-semibold">Wonton Chili Oil — Sragen</span>
        </div>
        {{-- Google Maps Embed (Dynamic Query-based) --}}
        <iframe
          id="maps-wonton"
          src="https://maps.google.com/maps?q={{ urlencode(config('services.whatsapp.location', 'Depan RB Mart Sambirejo, Sragen')) }}&t=&z=15&ie=UTF8&iwloc=&output=embed"
          width="100%"
          height="420"
          style="border:0;"
          allowfullscreen=""
          loading="lazy"
          referrerpolicy="no-referrer-when-downgrade"
          class="w-full block"
          title="Lokasi Wonton Chili Oil"
        ></iframe>
        {{-- Hover overlay gradient --}}
        <div class="absolute inset-0 bg-gradient-to-t from-obsidian-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500 pointer-events-none"></div>
      </div>

      {{-- Right: Info Cards --}}
      <div class="flex flex-col gap-5">

        {{-- Jam Operasional Card --}}
        <div class="bg-white/5 backdrop-blur-sm border border-white/10 rounded-2xl p-6 hover:bg-white/8 hover:border-golden-amber/20 transition-all duration-300">
          <div class="flex items-center gap-3 mb-5">
            <div class="w-10 h-10 rounded-xl bg-golden-amber/15 flex items-center justify-center text-xl flex-shrink-0">
              🕐
            </div>
            <h3 class="font-heading font-bold text-white text-lg">Jam Operasional</h3>
          </div>
          <div class="space-y-3">
            {{-- Senin - Jumat --}}
            <div class="flex items-center justify-between py-2.5 border-b border-white/5">
              <div class="flex items-center gap-2.5">
                <span class="w-2 h-2 rounded-full bg-green-400 flex-shrink-0"></span>
                <span class="text-white/80 text-sm font-medium">Senin – Jumat</span>
              </div>
              <span class="text-golden-amber font-semibold text-sm">10.00 – 21.00 WIB</span>
            </div>
            {{-- Sabtu --}}
            <div class="flex items-center justify-between py-2.5 border-b border-white/5">
              <div class="flex items-center gap-2.5">
                <span class="w-2 h-2 rounded-full bg-green-400 flex-shrink-0"></span>
                <span class="text-white/80 text-sm font-medium">Sabtu</span>
              </div>
              <span class="text-golden-amber font-semibold text-sm">09.00 – 22.00 WIB</span>
            </div>
            {{-- Minggu --}}
            <div class="flex items-center justify-between py-2.5 border-b border-white/5">
              <div class="flex items-center gap-2.5">
                <span class="w-2 h-2 rounded-full bg-green-400 flex-shrink-0"></span>
                <span class="text-white/80 text-sm font-medium">Minggu</span>
              </div>
              <span class="text-golden-amber font-semibold text-sm">09.00 – 20.00 WIB</span>
            </div>
            {{-- Hari Libur Nasional --}}
            <div class="flex items-center justify-between py-2.5">
              <div class="flex items-center gap-2.5">
                <span class="w-2 h-2 rounded-full bg-chili-crimson flex-shrink-0"></span>
                <span class="text-white/60 text-sm font-medium">Hari Libur Nasional</span>
              </div>
              <span class="text-white/40 font-semibold text-sm">Tutup</span>
            </div>
          </div>
          {{-- Live status badge --}}
          <div
            id="live-status"
            class="mt-4 flex items-center gap-2 px-3 py-2 rounded-lg bg-green-500/10 border border-green-500/20"
          >
            <span class="relative flex h-2.5 w-2.5 flex-shrink-0">
              <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
              <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-green-400"></span>
            </span>
            <span class="text-green-400 text-xs font-semibold">Sedang Buka — Ayo pesan sekarang!</span>
          </div>
        </div>

        {{-- Alamat Card --}}
        <div class="bg-white/5 backdrop-blur-sm border border-white/10 rounded-2xl p-6 hover:bg-white/8 hover:border-chili-crimson/20 transition-all duration-300">
          <div class="flex items-center gap-3 mb-4">
            <div class="w-10 h-10 rounded-xl bg-chili-crimson/15 flex items-center justify-center text-xl flex-shrink-0">
              🏠
            </div>
            <h3 class="font-heading font-bold text-white text-lg">Alamat Kedai</h3>
          </div>
          <p class="text-white/70 text-sm leading-relaxed mb-4">
            {{ config('services.whatsapp.location', 'Depan RB Mart Sambirejo, Sragen') }}
          </p>
          <a
            href="https://maps.google.com/?q={{ urlencode(config('services.whatsapp.location', 'Depan RB Mart Sambirejo, Sragen')) }}"
            target="_blank"
            rel="noopener noreferrer"
            id="btn-open-maps"
            class="inline-flex items-center gap-2 text-sm font-semibold text-golden-amber hover:text-golden-amber/80 transition-colors duration-200 group/link"
          >
            <svg class="w-4 h-4 group-hover/link:translate-x-0.5 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
            </svg>
            Buka di Google Maps
          </a>
        </div>

        {{-- Contact Info Card --}}
        <div class="bg-white/5 backdrop-blur-sm border border-white/10 rounded-2xl p-6 hover:bg-white/8 hover:border-white/20 transition-all duration-300">
          <div class="flex items-center gap-3 mb-4">
            <div class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center text-xl flex-shrink-0">
              📲
            </div>
            <h3 class="font-heading font-bold text-white text-lg">Hubungi Kami</h3>
          </div>
          <div class="space-y-3">
            {{-- WhatsApp --}}
            <a
              href="https://wa.me/{{ config('services.whatsapp.number') }}?text={{ urlencode('Halo Wonton Chili Oil, saya ingin bertanya...') }}"
              target="_blank"
              rel="noopener noreferrer"
              id="btn-wa-contact"
              class="flex items-center gap-3 py-2.5 px-3 rounded-xl hover:bg-white/8 transition-colors duration-200 group/wa"
            >
              <div class="w-8 h-8 rounded-lg bg-green-500/15 flex items-center justify-center flex-shrink-0">
                <svg class="w-4 h-4 text-green-400" fill="currentColor" viewBox="0 0 24 24">
                  <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.514 2.266 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.502-5.724-1.455L0 24zm6.59-4.846c1.665.988 3.3 1.477 5.362 1.479 5.485.002 9.948-4.457 9.951-9.934.002-2.652-1.03-5.147-2.905-7.025-1.876-1.878-4.373-2.912-7.029-2.913-5.486 0-9.95 4.456-9.953 9.934-.001 2.059.54 4.071 1.567 5.857l-.999 3.647 3.738-.98c1.71.933 3.35 1.42 5.269 1.42zm11.366-7.406c-.312-.156-1.848-.91-2.133-1.014-.286-.105-.494-.156-.701.156-.207.312-.804 1.014-.986 1.22-.182.207-.364.233-.676.078-2.028-1.017-3.327-2.27-4.664-4.571-.353-.609.353-.565 1.011-1.88.111-.227.056-.427-.028-.583-.083-.156-.701-1.688-.961-2.312-.253-.607-.512-.526-.701-.536-.182-.009-.39-.011-.597-.011-.207 0-.545.078-.83.39-.286.312-1.09 1.065-1.09 2.597 0 1.533 1.115 3.018 1.271 3.226.156.207 2.196 3.353 5.32 4.704.743.322 1.323.514 1.777.658.747.237 1.428.204 1.966.124.6-.09 1.848-.754 2.11-1.48.261-.727.261-1.351.182-1.48-.078-.129-.286-.207-.597-.364z"/>
                </svg>
              </div>
              <div>
                <p class="text-white text-sm font-semibold group-hover/wa:text-green-400 transition-colors duration-200">WhatsApp</p>
                <p class="text-white/40 text-xs">Chat langsung untuk pesan</p>
              </div>
              <svg class="w-4 h-4 text-white/30 ml-auto group-hover/wa:text-green-400 group-hover/wa:translate-x-0.5 transition-all duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
              </svg>
            </a>
            {{-- Instagram --}}
            <a
              href="https://instagram.com/wontonchilioil"
              target="_blank"
              rel="noopener noreferrer"
              id="btn-instagram-contact"
              class="flex items-center gap-3 py-2.5 px-3 rounded-xl hover:bg-white/8 transition-colors duration-200 group/ig"
            >
              <div class="w-8 h-8 rounded-lg bg-pink-500/15 flex items-center justify-center flex-shrink-0">
                <svg class="w-4 h-4 text-pink-400" fill="currentColor" viewBox="0 0 24 24">
                  <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                </svg>
              </div>
              <div>
                <p class="text-white text-sm font-semibold group-hover/ig:text-pink-400 transition-colors duration-200">Instagram</p>
                <p class="text-white/40 text-xs">@wontonchilioil</p>
              </div>
              <svg class="w-4 h-4 text-white/30 ml-auto group-hover/ig:text-pink-400 group-hover/ig:translate-x-0.5 transition-all duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
              </svg>
            </a>
          </div>
        </div>

        {{-- Big WhatsApp Order CTA --}}
        <a
          href="https://wa.me/{{ config('services.whatsapp.number') }}?text={{ urlencode('Halo Wonton Chili Oil, saya ingin memesan sekarang!') }}"
          target="_blank"
          rel="noopener noreferrer"
          id="btn-wa-order-lokasi"
          class="flex items-center justify-center gap-3 w-full px-8 py-4 rounded-2xl bg-gradient-to-r from-chili-crimson to-chili-crimson/80 text-white font-bold text-base shadow-xl shadow-chili-crimson/25 hover:shadow-2xl hover:shadow-chili-crimson/40 hover:scale-[1.02] active:scale-[0.98] transition-all duration-300 group/cta"
        >
          <svg class="w-6 h-6 group-hover/cta:scale-110 transition-transform duration-300" fill="currentColor" viewBox="0 0 24 24">
            <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.514 2.266 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.502-5.724-1.455L0 24zm6.59-4.846c1.665.988 3.3 1.477 5.362 1.479 5.485.002 9.948-4.457 9.951-9.934.002-2.652-1.03-5.147-2.905-7.025-1.876-1.878-4.373-2.912-7.029-2.913-5.486 0-9.95 4.456-9.953 9.934-.001 2.059.54 4.071 1.567 5.857l-.999 3.647 3.738-.98c1.71.933 3.35 1.42 5.269 1.42zm11.366-7.406c-.312-.156-1.848-.91-2.133-1.014-.286-.105-.494-.156-.701.156-.207.312-.804 1.014-.986 1.22-.182.207-.364.233-.676.078-2.028-1.017-3.327-2.27-4.664-4.571-.353-.609.353-.565 1.011-1.88.111-.227.056-.427-.028-.583-.083-.156-.701-1.688-.961-2.312-.253-.607-.512-.526-.701-.536-.182-.009-.39-.011-.597-.011-.207 0-.545.078-.83.39-.286.312-1.09 1.065-1.09 2.597 0 1.533 1.115 3.018 1.271 3.226.156.207 2.196 3.353 5.32 4.704.743.322 1.323.514 1.777.658.747.237 1.428.204 1.966.124.6-.09 1.848-.754 2.11-1.48.261-.727.261-1.351.182-1.48-.078-.129-.286-.207-.597-.364z"/>
          </svg>
          <span>Pesan Sekarang via WhatsApp</span>
          <svg class="w-4 h-4 ml-auto group-hover/cta:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
          </svg>
        </a>

      </div>{{-- end right col --}}

    </div>{{-- end grid --}}

  </div>
</section>

@endsection

