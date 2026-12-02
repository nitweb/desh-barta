<footer class="mt-14 bg-[#16181d] text-gray-300 text-sm">

    <div class="max-w-site mx-auto px-4 py-12 grid gap-10 sm:grid-cols-2 lg:grid-cols-5">

        <div class="lg:col-span-2">
            <img src="{{ asset('assets/frontend/images/logo.svg') }}" alt="DeshBarta" class="h-10 brightness-[3] grayscale">
            <p class="mt-4 leading-relaxed text-gray-400 max-w-sm">DeshBarta is an independent English-language daily delivering fearless, accurate and timely journalism from Bangladesh and beyond since 2002.</p>
            <div class="flex gap-2 mt-5">
                <a href="#" aria-label="Facebook" class="w-9 h-9 rounded-full bg-white/10 hover:bg-[var(--brand)] grid place-items-center text-base"><i class="bi bi-facebook" aria-hidden="true"></i></a>
                <a href="#" aria-label="X" class="w-9 h-9 rounded-full bg-white/10 hover:bg-[var(--brand)] grid place-items-center text-base"><i class="bi bi-twitter-x" aria-hidden="true"></i></a>
                <a href="#" aria-label="YouTube" class="w-9 h-9 rounded-full bg-white/10 hover:bg-[var(--brand)] grid place-items-center text-base"><i class="bi bi-youtube" aria-hidden="true"></i></a>
                <a href="#" aria-label="LinkedIn" class="w-9 h-9 rounded-full bg-white/10 hover:bg-[var(--brand)] grid place-items-center text-base"><i class="bi bi-linkedin" aria-hidden="true"></i></a>
                <a href="#" aria-label="Instagram" class="w-9 h-9 rounded-full bg-white/10 hover:bg-[var(--brand)] grid place-items-center text-base"><i class="bi bi-instagram" aria-hidden="true"></i></a>
                <a href="#" aria-label="WhatsApp" class="w-9 h-9 rounded-full bg-white/10 hover:bg-[var(--brand)] grid place-items-center text-base"><i class="bi bi-whatsapp" aria-hidden="true"></i></a>
            </div>
        </div>

        <div>
            <h4 class="text-white font-semibold mb-3">Sections</h4>
            <ul class="space-y-2">
                <li><a href="{{ route('category.details') }}" class="hover:text-white">Bangladesh</a></li>
                <li><a href="{{ route('category.details') }}" class="hover:text-white">Politics</a></li>
                <li><a href="{{ route('category.details') }}" class="hover:text-white">Business</a></li>
                <li><a href="{{ route('category.details') }}" class="hover:text-white">World</a></li>
                <li><a href="{{ route('category.details') }}" class="hover:text-white">Sports</a></li>
                <li><a href="{{ route('category.details') }}" class="hover:text-white">Entertainment</a></li>
            </ul>
        </div>

        <div>
            <h4 class="text-white font-semibold mb-3">Company</h4>
            <ul class="space-y-2">
                <li><a href="{{ route('about.us') }}" class="hover:text-white">About Us</a></li>
                <li><a href="{{ route('contact.us') }}" class="hover:text-white">Contact</a></li>
                <li><a href="{{ route('advertise') }}" class="hover:text-white">Advertise</a></li>
                <li><a href="{{ route('careers') }}" class="hover:text-white">Careers</a></li>
                <li><a href="{{ route('privacy.policy') }}" class="hover:text-white">Privacy Policy</a></li>
                <li><a href="{{ route('terms.of.use') }}" class="hover:text-white">Terms of Use</a></li>
                <li><a href="{{ route('sitemap') }}" class="hover:text-white">Sitemap</a></li>
            </ul>
        </div>

        <div>
            <h4 class="text-white font-semibold mb-3">Contact</h4>
            <address class="not-italic space-y-2 text-gray-400">
                <p>Level 7, 27 Kazi Nazrul Islam Ave, Karwan Bazar, Dhaka-1215</p>
                <p>News: +880 1700-000000</p>
                <p>Ads: +880 1800-000000</p>
                <p>news@deshbarta.com</p>
            </address>
            <div class="mt-4 flex gap-2">
                <a href="#" class="px-3 py-1.5 rounded bg-white/10 text-xs">▶ Google Play</a>
                <a href="#" class="px-3 py-1.5 rounded bg-white/10 text-xs"> App Store</a>
            </div>
        </div>

    </div>

    <div class="border-t border-white/10">
        <div class="max-w-site mx-auto px-4 py-4 flex flex-col sm:flex-row justify-between gap-2 text-xs text-gray-500">
            <p>© <span data-year></span> DeshBarta Media Ltd. All rights reserved.</p>
            <p>Editor: A. Rahman · Publisher: DeshBarta Media Ltd.</p>
        </div>
    </div>

</footer>
