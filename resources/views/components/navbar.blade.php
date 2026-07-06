<header class="sticky top-0 z-50 w-full bg-warm-cream/75 backdrop-blur-md border-b border-black/5 transition-all duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 sm:h-20">
            <!-- Logo / Brand -->
            <div class="flex-shrink-0">
                <a href="{{ url('/') }}" class="flex items-center space-x-2 group">
                    <span class="text-2xl sm:text-3xl">🌶️</span>
                    <span class="font-heading font-extrabold text-xl sm:text-2xl tracking-tight text-chili-crimson group-hover:text-chili-crimson/85 transition-colors duration-300">
                        Wonton <span class="text-golden-amber">Chili Oil</span>
                    </span>
                </a>
            </div>

            <!-- Desktop Navigation Links -->
            <nav class="hidden md:flex items-center space-x-8 font-medium">
                <a href="{{ url('/') }}" class="text-charcoal-grey hover:text-chili-crimson transition-colors duration-300">Home</a>
                <a href="{{ url('/') }}#menu" class="text-charcoal-grey hover:text-chili-crimson transition-colors duration-300">Menu</a>
                <a href="{{ url('/') }}#story" class="text-charcoal-grey hover:text-chili-crimson transition-colors duration-300">Our Story</a>
                <a href="{{ url('/blog') }}" class="text-charcoal-grey hover:text-chili-crimson transition-colors duration-300">Blog</a>
                <a href="{{ url('/') }}#contact" class="text-charcoal-grey hover:text-chili-crimson transition-colors duration-300">Hubungi Kami</a>
            </nav>

            <!-- Desktop Call to Action (CTA) -->
            <div class="hidden md:flex items-center">
                <a href="https://wa.me/{{ config('services.whatsapp.number') }}" 
                   target="_blank" 
                   rel="noopener noreferrer" 
                   class="inline-flex items-center justify-center px-5 py-2.5 rounded-full bg-chili-crimson text-white font-semibold shadow-md shadow-chili-crimson/20 hover:bg-chili-crimson/95 hover:shadow-lg hover:shadow-chili-crimson/30 hover:scale-[1.02] active:scale-[0.98] transition-all duration-300">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.514 2.266 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.502-5.724-1.455L0 24zm6.59-4.846c1.665.988 3.3 1.477 5.362 1.479 5.485.002 9.948-4.457 9.951-9.934.002-2.652-1.03-5.147-2.905-7.025-1.876-1.878-4.373-2.912-7.029-2.913-5.486 0-9.95 4.456-9.953 9.934-.001 2.059.54 4.071 1.567 5.857l-.999 3.647 3.738-.98c1.71.933 3.35 1.42 5.269 1.42zm11.366-7.406c-.312-.156-1.848-.91-2.133-1.014-.286-.105-.494-.156-.701.156-.207.312-.804 1.014-.986 1.22-.182.207-.364.233-.676.078-2.028-1.017-3.327-2.27-4.664-4.571-.353-.609.353-.565 1.011-1.88.111-.227.056-.427-.028-.583-.083-.156-.701-1.688-.961-2.312-.253-.607-.512-.526-.701-.536-.182-.009-.39-.011-.597-.011-.207 0-.545.078-.83.39-.286.312-1.09 1.065-1.09 2.597 0 1.533 1.115 3.018 1.271 3.226.156.207 2.196 3.353 5.32 4.704.743.322 1.323.514 1.777.658.747.237 1.428.204 1.966.124.6-.09 1.848-.754 2.11-1.48.261-.727.261-1.351.182-1.48-.078-.129-.286-.207-.597-.364z"/>
                    </svg>
                    Pesan Sekarang
                </a>
            </div>

            <!-- Mobile Navigation Toggle Button -->
            <div class="flex items-center md:hidden">
                <button type="button" 
                        id="mobile-menu-button"
                        class="inline-flex items-center justify-center p-2 rounded-lg text-charcoal-grey hover:bg-black/5 hover:text-chili-crimson focus:outline-none transition-colors duration-300" 
                        aria-controls="mobile-menu" 
                        aria-expanded="false">
                    <span class="sr-only">Open main menu</span>
                    <!-- Open Icon (hamburger) -->
                    <svg id="burger-open-icon" class="block h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                    <!-- Close Icon (x mark) -->
                    <svg id="burger-close-icon" class="hidden h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Navigation Drawer -->
    <div class="hidden md:hidden border-t border-black/5 bg-warm-cream/95 backdrop-blur-lg" id="mobile-menu">
        <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
            <a href="{{ url('/') }}" class="block px-3 py-2 rounded-lg text-base font-medium text-charcoal-grey hover:bg-black/5 hover:text-chili-crimson transition-all duration-300">Home</a>
            <a href="{{ url('/') }}#menu" class="block px-3 py-2 rounded-lg text-base font-medium text-charcoal-grey hover:bg-black/5 hover:text-chili-crimson transition-all duration-300">Menu</a>
            <a href="{{ url('/') }}#story" class="block px-3 py-2 rounded-lg text-base font-medium text-charcoal-grey hover:bg-black/5 hover:text-chili-crimson transition-all duration-300">Our Story</a>
            <a href="{{ url('/blog') }}" class="block px-3 py-2 rounded-lg text-base font-medium text-charcoal-grey hover:bg-black/5 hover:text-chili-crimson transition-all duration-300">Blog</a>
            <a href="{{ url('/') }}#contact" class="block px-3 py-2 rounded-lg text-base font-medium text-charcoal-grey hover:bg-black/5 hover:text-chili-crimson transition-all duration-300">Hubungi Kami</a>
            
            <!-- Mobile CTA inside drawer -->
            <div class="pt-4 pb-2 border-t border-black/5 px-3">
                <a href="https://wa.me/{{ config('services.whatsapp.number') }}" 
                   target="_blank" 
                   rel="noopener noreferrer" 
                   class="flex w-full items-center justify-center px-4 py-2.5 rounded-full bg-chili-crimson text-white font-semibold shadow-md shadow-chili-crimson/20 hover:bg-chili-crimson/95 transition-all duration-300">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.514 2.266 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.502-5.724-1.455L0 24zm6.59-4.846c1.665.988 3.3 1.477 5.362 1.479 5.485.002 9.948-4.457 9.951-9.934.002-2.652-1.03-5.147-2.905-7.025-1.876-1.878-4.373-2.912-7.029-2.913-5.486 0-9.95 4.456-9.953 9.934-.001 2.059.54 4.071 1.567 5.857l-.999 3.647 3.738-.98c1.71.933 3.35 1.42 5.269 1.42zm11.366-7.406c-.312-.156-1.848-.91-2.133-1.014-.286-.105-.494-.156-.701.156-.207.312-.804 1.014-.986 1.22-.182.207-.364.233-.676.078-2.028-1.017-3.327-2.27-4.664-4.571-.353-.609.353-.565 1.011-1.88.111-.227.056-.427-.028-.583-.083-.156-.701-1.688-.961-2.312-.253-.607-.512-.526-.701-.536-.182-.009-.39-.011-.597-.011-.207 0-.545.078-.83.39-.286.312-1.09 1.065-1.09 2.597 0 1.533 1.115 3.018 1.271 3.226.156.207 2.196 3.353 5.32 4.704.743.322 1.323.514 1.777.658.747.237 1.428.204 1.966.124.6-.09 1.848-.754 2.11-1.48.261-.727.261-1.351.182-1.48-.078-.129-.286-.207-.597-.364z"/>
                    </svg>
                    Pesan Sekarang
                </a>
            </div>
        </div>
    </div>
</header>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const button = document.getElementById('mobile-menu-button');
        const menu = document.getElementById('mobile-menu');
        const openIcon = document.getElementById('burger-open-icon');
        const closeIcon = document.getElementById('burger-close-icon');

        if (button && menu) {
            button.addEventListener('click', function () {
                const isExpanded = button.getAttribute('aria-expanded') === 'true';
                button.setAttribute('aria-expanded', !isExpanded);
                
                // Toggle mobile menu visibility
                menu.classList.toggle('hidden');
                
                // Toggle burger and x-mark icons
                openIcon.classList.toggle('hidden');
                closeIcon.classList.toggle('hidden');
            });
        }
    });
</script>
