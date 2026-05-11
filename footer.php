

    <footer class="mt-16 bg-[var(--accent)] text-white">
        <div class="max-w-[1200px] mx-auto px-6 md:px-12 py-10">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Brand -->
                <div>
                    <h3 class="text-lg font-extrabold text-[var(--bg)]">Deepesh Cyber Developers</h3>
                    <p class="mt-2 text-sm text-[var(--panel)]">Hands-on tech education, SaaS & AI solutions, and franchise partnerships to build careers and businesses.</p>

                    <ul class="mt-4 space-y-2 text-sm text-[var(--panel)]">
                        <li>123 DCD Road, Sample City</li>
                        <li><a href="tel:+911234567890" class="hover:underline">+91 12345 67890</a></li>
                        <li><a href="mailto:info@dcdeducam.com" class="hover:underline">info@dcdeducam.com</a></li>
                    </ul>
                </div>

                <!-- Quick links -->
                <nav aria-label="Footer navigation" class="flex items-start">
                    <ul class="space-y-2 text-sm text-[var(--panel)]">
                        <li><a href="index.php" class="hover:underline">Home</a></li>
                        <li><a href="#programs" class="hover:underline">Programs & Courses</a></li>
                        <li><a href="about.php" class="hover:underline">About Us</a></li>
                        <li><a href="franchise.php" class="hover:underline">Franchise</a></li>
                        <li><a href="#contact" class="hover:underline">Contact</a></li>
                    </ul>
                </nav>

                <!-- Newsletter & social -->
                <div>
                    <p class="text-sm font-semibold  text-[var(--bg)]">Subscribe to updates</p>
                    <p class="mt-2 text-sm text-[var(--panel)]">New courses, events and product updates — twice a month.</p>

                    <form id="footerNewsletter" class="mt-3 flex gap-2" onsubmit="event.preventDefault(); alert('Thank you! We will be in touch.');">
                        <label class="sr-only" for="footerEmail">Email</label>
                        <input id="footerEmail" type="email" required placeholder="your@email.com" class="flex-1 rounded-md bg-[#02151f] border border-[rgba(255,255,255,0.04)] px-3 py-2 text-sm text-white focus-ring bg-white" />
                        <button type="submit" class="rounded-md bg-[var(--accent)] text-[#041225] px-4 py-2 font-semibold">Subscribe</button>
                    </form>

                    <div class="mt-4 flex items-center gap-3" aria-hidden="false">
                        <a href="https://facebook.com" target="_blank" class="w-9 h-9 rounded-md flex items-center justify-center bg-[#071a2a] border border-[rgba(255,255,255,0.04)]" aria-label="Facebook">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-[var(--accent)]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M18 2h-3a4 4 0 00-4 4v3H8v4h3v8h4v-8h3l1-4h-4V6a1 1 0 011-1h3z"/></svg>
                        </a>
                        <a href="https://twitter.com" target="_blank" class="w-9 h-9 rounded-md flex items-center justify-center bg-[#071a2a] border border-[rgba(255,255,255,0.04)]" aria-label="Twitter">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-[var(--accent)]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M23 3a10.9 10.9 0 01-3.14 1.53A4.48 4.48 0 0012 7v1A10.66 10.66 0 013 4s-4 9 5 13a11.64 11.64 0 01-7 2c9 5 20 0 20-11.5a4.5 4.5 0 00-.08-.83A7.72 7.72 0 0023 3z"/></svg>
                        </a>
                        <a href="https://linkedin.com" target="_blank" class="w-9 h-9 rounded-md flex items-center justify-center bg-[#071a2a] border border-[rgba(255,255,255,0.04)]" aria-label="LinkedIn">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-[var(--accent)]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M16 8a6 6 0 016 6v7h-4v-7a2 2 0 00-4 0v7h-4V8h4v2"/></svg>
                        </a>
                    </div>
                </div>
            </div>

            <div class="mt-8 border-t border-[rgba(255,255,255,0.04)] pt-6 flex flex-col md:flex-row items-center justify-between text-sm text-[var(--panel)]">
                <div>&copy; <?php echo date('Y'); ?> Deepesh Cyber Developers. All rights reserved.</div>
                <div class="flex gap-4 mt-3 md:mt-0">
                    <a href="terms.php" class="hover:underline">Terms</a>
                    <a href="privacy.php" class="hover:underline">Privacy</a>
                </div>
            </div>
        </div>
    </footer>