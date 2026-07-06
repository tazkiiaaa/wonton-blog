<footer class="bg-obsidian-black text-warm-cream/80 font-sans mt-auto border-t border-white/5">
    <div class="max-w-7xl mx-auto px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 md:gap-12">
            <!-- Brand Column -->
            <div class="space-y-4 col-span-1 md:col-span-1">
                <a href="{{ url('/') }}" class="flex items-center space-x-2 group">
                    <span class="text-3xl">🌶️</span>
                    <span class="font-heading font-extrabold text-2xl tracking-tight text-white group-hover:text-golden-amber transition-colors duration-300">
                        Wonton <span class="text-golden-amber">Chili Oil</span>
                    </span>
                </a>
                <p class="text-sm text-warm-cream/60 leading-relaxed font-light">
                    Kelezatan wonton premium berpadu dengan paduan pedas gurih chili oil buatan rumah yang otentik. Dibuat segar setiap hari demi cita rasa terbaik.
                </p>
            </div>

            <!-- Jam Operasional Column -->
            <div class="space-y-4">
                <h3 class="font-heading font-bold text-lg text-white tracking-wide border-b border-white/10 pb-2">Jam Operasional</h3>
                <ul class="space-y-2 text-sm text-warm-cream/70 font-light">
                    <li class="flex justify-between">
                        <span>Senin - Jumat:</span>
                        <span class="font-medium text-white">10.00 – 21.00 WIB</span>
                    </li>
                    <li class="flex justify-between">
                        <span>Sabtu:</span>
                        <span class="font-medium text-golden-amber">09.00 – 22.00 WIB</span>
                    </li>
                    <li class="flex justify-between">
                        <span>Minggu:</span>
                        <span class="font-medium text-golden-amber">09.00 – 20.00 WIB</span>
                    </li>
                    <li class="pt-2 text-xs text-chili-crimson font-semibold">
                        * Hari Libur Nasional: Tutup
                    </li>
                </ul>
            </div>

            <!-- Alamat Kedai Column -->
            <div class="space-y-4">
                <h3 class="font-heading font-bold text-lg text-white tracking-wide border-b border-white/10 pb-2">Alamat Kedai</h3>
                <p class="text-sm text-warm-cream/75 leading-relaxed font-light flex items-start">
                    <svg class="w-5 h-5 mr-2 text-chili-crimson shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    <span>{{ config('services.whatsapp.location', 'Depan RB Mart Sambirejo, Sragen') }}</span>
                </p>
            </div>

            <!-- Media Sosial & Kontak Column -->
            <div class="space-y-4">
                <h3 class="font-heading font-bold text-lg text-white tracking-wide border-b border-white/10 pb-2">Hubungi Kami</h3>
                <div class="flex space-x-4">
                    <!-- Instagram -->
                    <a href="https://instagram.com/wontonchilioil" target="_blank" rel="noopener noreferrer" class="p-2 rounded-full bg-white/5 text-warm-cream hover:bg-golden-amber hover:text-obsidian-black transition-all duration-300" aria-label="Instagram">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.051.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/>
                        </svg>
                    </a>
                    <!-- TikTok -->
                    <a href="https://tiktok.com" target="_blank" rel="noopener noreferrer" class="p-2 rounded-full bg-white/5 text-warm-cream hover:bg-golden-amber hover:text-obsidian-black transition-all duration-300" aria-label="TikTok">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.17-2.86-.74-3.95-1.72-.74-.65-1.33-1.45-1.73-2.35-.02 2.52-.01 5.04-.02 7.56-.02 1.34-.33 2.69-1.02 3.82-.77 1.33-2.07 2.37-3.56 2.76-1.57.44-3.32.33-4.8-.36-1.56-.7-2.84-2.05-3.37-3.66-.58-1.58-.46-3.41.31-4.89.72-1.43 2.06-2.52 3.63-2.89.8-.18 1.62-.2 2.43-.07v4.1c-.6-.11-1.25-.04-1.82.21-.61.24-1.12.72-1.39 1.31-.32.6-.37 1.32-.16 1.96.2.65.65 1.21 1.24 1.52.61.32 1.33.37 1.98.17.65-.2 1.2-.67 1.48-1.28.32-.61.37-1.33.36-2.02V.02z"/>
                        </svg>
                    </a>
                    <!-- WhatsApp -->
                    <a href="https://wa.me/{{ config('services.whatsapp.number') }}" target="_blank" rel="noopener noreferrer" class="p-2 rounded-full bg-white/5 text-warm-cream hover:bg-golden-amber hover:text-obsidian-black transition-all duration-300" aria-label="WhatsApp">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.514 2.266 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.502-5.724-1.455L0 24zm6.59-4.846c1.665.988 3.3 1.477 5.362 1.479 5.485.002 9.948-4.457 9.951-9.934.002-2.652-1.03-5.147-2.905-7.025-1.876-1.878-4.373-2.912-7.029-2.913-5.486 0-9.95 4.456-9.953 9.934-.001 2.059.54 4.071 1.567 5.857l-.999 3.647 3.738-.98c1.71.933 3.35 1.42 5.269 1.42zm11.366-7.406c-.312-.156-1.848-.91-2.133-1.014-.286-.105-.494-.156-.701.156-.207.312-.804 1.014-.986 1.22-.182.207-.364.233-.676.078-2.028-1.017-3.327-2.27-4.664-4.571-.353-.609.353-.565 1.011-1.88.111-.227.056-.427-.028-.583-.083-.156-.701-1.688-.961-2.312-.253-.607-.512-.526-.701-.536-.182-.009-.39-.011-.597-.011-.207 0-.545.078-.83.39-.286.312-1.09 1.065-1.09 2.597 0 1.533 1.115 3.018 1.271 3.226.156.207 2.196 3.353 5.32 4.704.743.322 1.323.514 1.777.658.747.237 1.428.204 1.966.124.6-.09 1.848-.754 2.11-1.48.261-.727.261-1.351.182-1.48-.078-.129-.286-.207-.597-.364z"/>
                        </svg>
                    </a>
                </div>
                <div class="pt-2">
                    <p class="text-xs text-warm-cream/50">Butuh info kemitraan? Hubungi WhatsApp kami langsung.</p>
                </div>
            </div>
        </div>

        <!-- Copyright Section -->
        <div class="mt-12 border-t border-white/5 pt-8 flex flex-col md:flex-row justify-between items-center text-xs text-warm-cream/50">
            <p>&copy; {{ date('Y') }} Wonton Chili Oil. All rights reserved.</p>
            <div class="flex space-x-6 mt-4 md:mt-0">
                <a href="#" class="hover:text-golden-amber transition-colors duration-300">Privacy Policy</a>
                <a href="#" class="hover:text-golden-amber transition-colors duration-300">Terms of Service</a>
            </div>
        </div>
    </div>
</footer>
