@props([
    'name',
    'price',
    'spiciness' => 0,
    'image',
    'description',
    'badge' => null,
])

@php
    $messageTemplate = "Halo Wonton Chili Oil, saya ingin memesan:\n"
                     . "- Menu: " . $name . "\n"
                     . "- Harga: Rp " . number_format($price, 0, ',', '.') . "\n\n"
                     . "Silakan isi detail pemesanan berikut:\n"
                     . "Jumlah Porsi: 1\n"
                     . "Nama Penerima: \n"
                     . "Alamat Pengiriman: \n"
                     . "Catatan Tambahan: \n\n"
                     . "Terima kasih!";
@endphp

<div {{ $attributes->merge(['class' => 'relative overflow-hidden rounded-3xl bg-white border border-black/5 hover:border-chili-crimson/20 shadow-sm hover:shadow-xl transition-all duration-300 hover:translate-y-[-4px] flex flex-col h-full group']) }}>
    {{-- Top part: Image with overlay --}}
    <div class="relative aspect-[4/3] w-full overflow-hidden bg-warm-cream/50">
        <img
            src="{{ asset($image) }}"
            alt="{{ $name }}"
            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
            loading="lazy"
        />
        {{-- Glassmorphism overlay gradient --}}
        <div class="absolute inset-0 bg-gradient-to-t from-obsidian-black/40 via-transparent to-transparent opacity-60 group-hover:opacity-80 transition-opacity duration-300"></div>

        {{-- Promo / Label Badge (top-left) --}}
        @if($badge)
            @php
                $badgeClass = match($badge) {
                    'Best Seller' => 'bg-golden-amber text-obsidian-black',
                    'New'         => 'bg-green-500 text-white',
                    'Promo'       => 'bg-chili-crimson text-white',
                    default       => 'bg-white/80 text-obsidian-black',
                };
            @endphp
            <div class="absolute top-4 left-4 {{ $badgeClass }} text-[10px] font-bold uppercase tracking-widest px-3 py-1 rounded-full shadow-md">
                {{ $badge }}
            </div>
        @endif

        {{-- Spiciness Badge (top-right) --}}
        @if($spiciness > 0)
            <div class="absolute top-4 right-4 backdrop-blur-md bg-black/60 text-white text-xs font-semibold px-2.5 py-1 rounded-full flex items-center gap-1 shadow-sm">
                <span class="flex gap-0.5">
                    @for($i = 0; $i < min(5, $spiciness); $i++)
                        <span class="text-chili-crimson">🌶️</span>
                    @endfor
                </span>
                <span class="ml-1 text-golden-amber">Lvl {{ $spiciness }}</span>
            </div>
        @endif
    </div>

    {{-- Bottom part: Content --}}
    <div class="p-6 flex flex-col flex-grow bg-white">
        {{-- Menu Name --}}
        <h3 class="font-heading font-extrabold text-xl mb-2 text-obsidian-black group-hover:text-chili-crimson transition-colors duration-300">
            {{ $name }}
        </h3>

        {{-- Description --}}
        <p class="text-sm text-charcoal-grey/70 font-light leading-relaxed mb-6 flex-grow line-clamp-3">
            {{ $description }}
        </p>

        {{-- Price & WhatsApp CTA Row --}}
        <div class="flex items-center justify-between mt-auto pt-4 border-t border-black/5">
            <div class="flex flex-col">
                <span class="text-[10px] text-charcoal-grey/50 uppercase tracking-wider font-bold">Harga</span>
                <span class="font-heading font-extrabold text-lg text-obsidian-black">
                    Rp {{ number_format($price, 0, ',', '.') }}
                </span>
            </div>
            <a href="https://wa.me/{{ config('services.whatsapp.number') }}?text={{ urlencode($messageTemplate) }}"
               target="_blank"
               rel="noopener noreferrer"
               class="inline-flex items-center justify-center px-4 py-2 rounded-full bg-chili-crimson text-white text-sm font-semibold shadow-md shadow-chili-crimson/20 hover:bg-chili-crimson/95 hover:shadow-lg hover:shadow-chili-crimson/30 hover:scale-[1.03] active:scale-[0.97] transition-all duration-300">
                <span>Pesan</span>
                <svg class="w-4 h-4 ml-1.5" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.514 2.266 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.502-5.724-1.455L0 24zm6.59-4.846c1.665.988 3.3 1.477 5.362 1.479 5.485.002 9.948-4.457 9.951-9.934.002-2.652-1.03-5.147-2.905-7.025-1.876-1.878-4.373-2.912-7.029-2.913-5.486 0-9.95 4.456-9.953 9.934-.001 2.059.54 4.071 1.567 5.857l-.999 3.647 3.738-.98c1.71.933 3.35 1.42 5.269 1.42zm11.366-7.406c-.312-.156-1.848-.91-2.133-1.014-.286-.105-.494-.156-.701.156-.207.312-.804 1.014-.986 1.22-.182.207-.364.233-.676.078-2.028-1.017-3.327-2.27-4.664-4.571-.353-.609.353-.565 1.011-1.88.111-.227.056-.427-.028-.583-.083-.156-.701-1.688-.961-2.312-.253-.607-.512-.526-.701-.536-.182-.009-.39-.011-.597-.011-.207 0-.545.078-.83.39-.286.312-1.09 1.065-1.09 2.597 0 1.533 1.115 3.018 1.271 3.226.156.207 2.196 3.353 5.32 4.704.743.322 1.323.514 1.777.658.747.237 1.428.204 1.966.124.6-.09 1.848-.754 2.11-1.48.261-.727.261-1.351.182-1.48-.078-.129-.286-.207-.597-.364z"/>
                </svg>
            </a>
        </div>
    </div>
</div>
