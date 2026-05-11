<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Deepesh Cyber Developers — DCD</title>

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        :root {
            --bg: #041225;
            /* deep navy */
            --panel: #071a2a;
            /* panel color */
            --accent: #39f0b6;
            /* neon accent (no gradient) */
            --muted: #9fb4c6;
        }

        /* subtle floating animation */
        @keyframes floaty {
            0% {
                transform: translateY(0px)
            }

            50% {
                transform: translateY(-8px)
            }

            100% {
                transform: translateY(0px)
            }
        }

        /* tech stroke animation for svg paths */
        .stroke-animate path,
        .stroke-animate line,
        .stroke-animate polyline {
            stroke-dasharray: 300;
            stroke-dashoffset: 300;
            animation: draw 2.2s ease forwards;
        }

        @keyframes draw {
            to {
                stroke-dashoffset: 0;
            }
        }

        /* slightly slanted hero right panel */
        .hero-slab {
            clip-path: polygon(8% 0, 100% 0, 100% 100%, 0% 100%);
        }

        /* glass panel style (no gradient) */
        .glass {
            background-color: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.06);
            backdrop-filter: blur(6px);
        }

        /* fade-in utilities (used with JS) */
        .reveal {
            opacity: 0;
            transform: translateY(8px);
            transition: opacity .6s ease, transform .6s ease;
        }

        .reveal.visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* focus-visible styling for accessibility */
        .focus-ring:focus-visible {
            outline: 3px solid rgba(57, 240, 182, 0.18);
            outline-offset: 2px;
        }
    </style>
</head>

<body class="min-h-screen bg-[#041225] text-slate-100 antialiased">

    <?php
    include 'header.php'; // Include header navigation
    ?>


    <main class="max-w-7xl mx-auto px-6 lg:px-8 py-28 space-y-20">

    <section class="grid lg:grid-cols-2 gap-12 items-center reveal">
        <div class="space-y-6">
            <h1 class="text-4xl lg:text-5xl font-extrabold text-accent">Become a Franchise Partner</h1>
            <p class="text-slate-300 max-w-2xl">
                Join Deepesh Cyber Developers' growing network. We provide proven systems, brand support and continuous training so you can focus on service and growth. Ideal for entrepreneurs, IT professionals and investors looking for a scalable business model.
            </p>

            <div class="flex flex-wrap gap-3">
                <a href="#apply" class="inline-flex items-center gap-2 px-5 py-3 bg-[var(--accent)] text-[#042433] font-semibold rounded shadow focus-ring">Apply Now</a>
                <a href="#process" class="inline-flex items-center gap-2 px-5 py-3 border border-slate-600 rounded text-slate-200 hover:bg-slate-800 focus-ring">How it works</a>
            </div>

            <ul class="mt-6 grid sm:grid-cols-2 gap-3 text-slate-300">
                <li class="flex items-start gap-3">
                    <span class="inline-flex items-center justify-center w-9 h-9 rounded bg-[#052a36]/60 text-accent">✓</span>
                    Proven business model & brand
                </li>
                <li class="flex items-start gap-3">
                    <span class="inline-flex items-center justify-center w-9 h-9 rounded bg-[#052a36]/60 text-accent">✓</span>
                    Full training & ongoing support
                </li>
                <li class="flex items-start gap-3">
                    <span class="inline-flex items-center justify-center w-9 h-9 rounded bg-[#052a36]/60 text-accent">✓</span>
                    Marketing & lead-generation toolkits
                </li>
                <li class="flex items-start gap-3">
                    <span class="inline-flex items-center justify-center w-9 h-9 rounded bg-[#052a36]/60 text-accent">✓</span>
                    Technical platform & product updates
                </li>
            </ul>
        </div>

        <div class="glass p-8 rounded-lg transform animate-floaty">
            <div class="text-slate-200 space-y-4">
                <h2 class="text-2xl font-semibold">Why partner with DCD?</h2>
                <p class="text-slate-300">Reduce time-to-market with an established operations stack, predictable revenue channels and a support team dedicated to partner success.</p>

                <div class="grid grid-cols-2 gap-4 mt-4">
                    <div class="space-y-2">
                        <div class="text-xs text-slate-400">Average ROI</div>
                        <div class="text-lg font-semibold">18–36 months</div>
                    </div>
                    <div class="space-y-2">
                        <div class="text-xs text-slate-400">Initial Investment</div>
                        <div class="text-lg font-semibold">₹5L – ₹25L</div>
                    </div>
                    <div class="space-y-2">
                        <div class="text-xs text-slate-400">Territory</div>
                        <div class="text-lg font-semibold">Exclusive & Non-exclusive</div>
                    </div>
                    <div class="space-y-2">
                        <div class="text-xs text-slate-400">Support</div>
                        <div class="text-lg font-semibold">24/7 Technical & Marketing</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="process" class="reveal">
        <h3 class="text-2xl font-bold">Franchise roadmap</h3>
        <p class="text-slate-300 mt-2 max-w-2xl">A clear step-by-step roadmap from first inquiry to ongoing growth — visualized for quick reference. Tap any step for details.</p>

        <div class="mt-8 relative">
            <!-- horizontal connector for large screens -->
            <div class="hidden lg:block absolute left-8 right-8 top-14 h-0.5 bg-slate-700/60"></div>

            <ol class="space-y-6 lg:space-y-0 lg:flex lg:items-start lg:justify-between lg:gap-6">
                <!-- Step 1 -->
                <li class="flex items-start gap-4 lg:flex-col lg:items-center lg:text-center lg:relative lg:flex-1">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-full bg-[var(--accent)] text-[#042433] flex items-center justify-center font-semibold">1</div>
                        <div class="lg:hidden">
                            <div class="font-semibold">Initial inquiry & qualification</div>
                            <div class="text-slate-300 text-sm">Submit an application so our team can evaluate fit and territory options.</div>
                        </div>
                    </div>

                    <div class="hidden lg:block mt-2 w-full">
                        <div class="font-semibold">Initial inquiry & qualification</div>
                        <div class="text-slate-300 text-sm mt-1">Submit an application so our team can evaluate fit and territory options.</div>
                    </div>
                </li>

                <!-- Step 2 -->
                <li class="flex items-start gap-4 lg:flex-col lg:items-center lg:text-center lg:relative lg:flex-1">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-full bg-[var(--accent)] text-[#042433] flex items-center justify-center font-semibold">2</div>
                        <div class="lg:hidden">
                            <div class="font-semibold">Intro call & discovery</div>
                            <div class="text-slate-300 text-sm">A discovery call to discuss goals, investment and expected timelines.</div>
                        </div>
                    </div>

                    <div class="hidden lg:block mt-2 w-full">
                        <div class="font-semibold">Intro call & discovery</div>
                        <div class="text-slate-300 text-sm mt-1">A discovery call to discuss goals, investment and expected timelines.</div>
                    </div>
                </li>

                <!-- Step 3 -->
                <li class="flex items-start gap-4 lg:flex-col lg:items-center lg:text-center lg:relative lg:flex-1">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-full bg-[var(--accent)] text-[#042433] flex items-center justify-center font-semibold">3</div>
                        <div class="lg:hidden">
                            <div class="font-semibold">Agreement & onboarding</div>
                            <div class="text-slate-300 text-sm">Sign the partner agreement and complete onboarding formalities.</div>
                        </div>
                    </div>

                    <div class="hidden lg:block mt-2 w-full">
                        <div class="font-semibold">Agreement & onboarding</div>
                        <div class="text-slate-300 text-sm mt-1">Sign the partner agreement and complete onboarding formalities.</div>
                    </div>
                </li>

                <!-- Step 4 -->
                <li class="flex items-start gap-4 lg:flex-col lg:items-center lg:text-center lg:relative lg:flex-1">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-full bg-[var(--accent)] text-[#042433] flex items-center justify-center font-semibold">4</div>
                        <div class="lg:hidden">
                            <div class="font-semibold">Training & setup</div>
                            <div class="text-slate-300 text-sm">Attend training and get your location and systems configured.</div>
                        </div>
                    </div>

                    <div class="hidden lg:block mt-2 w-full">
                        <div class="font-semibold">Training & setup</div>
                        <div class="text-slate-300 text-sm mt-1">Attend training and get your location and systems configured.</div>
                    </div>
                </li>

                <!-- Step 5 -->
                <li class="flex items-start gap-4 lg:flex-col lg:items-center lg:text-center lg:relative lg:flex-1">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-full bg-[var(--accent)] text-[#042433] flex items-center justify-center font-semibold">5</div>
                        <div class="lg:hidden">
                            <div class="font-semibold">Marketing launch</div>
                            <div class="text-slate-300 text-sm">We assist with launch marketing and lead generation activities.</div>
                        </div>
                    </div>

                    <div class="hidden lg:block mt-2 w-full">
                        <div class="font-semibold">Marketing launch</div>
                        <div class="text-slate-300 text-sm mt-1">We assist with launch marketing and lead generation activities.</div>
                    </div>
                </li>

                <!-- Step 6 -->
                <li class="flex items-start gap-4 lg:flex-col lg:items-center lg:text-center lg:relative lg:flex-1">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-full bg-[var(--accent)] text-[#042433] flex items-center justify-center font-semibold">6</div>
                        <div class="lg:hidden">
                            <div class="font-semibold">Ongoing growth & support</div>
                            <div class="text-slate-300 text-sm">Continuous product updates, support and co-marketing programs.</div>
                        </div>
                    </div>

                    <div class="hidden lg:block mt-2 w-full">
                        <div class="font-semibold">Ongoing growth & support</div>
                        <div class="text-slate-300 text-sm mt-1">Continuous product updates, support and co-marketing programs.</div>
                    </div>
                </li>
            </ol>

            <!-- mobile vertical connector -->
            <div class="absolute left-6 top-20 bottom-6 w-px bg-slate-700/40 lg:hidden"></div>
        </div>
    </section>

    <section class="reveal grid lg:grid-cols-3 gap-6">
        <div class="glass p-6 rounded">
            <h4 class="font-semibold text-xl">What we provide</h4>
            <ul class="mt-4 text-slate-300 space-y-2">
                <li>Complete operations manual</li>
                <li>Sales & technical training</li>
                <li>Marketing creative & funnels</li>
                <li>Proprietary software access</li>
            </ul>
        </div>

        <div class="glass p-6 rounded">
            <h4 class="font-semibold text-xl">Ideal partner profile</h4>
            <ul class="mt-4 text-slate-300 space-y-2">
                <li>Business-minded with local market knowledge</li>
                <li>Customer-first mindset</li>
                <li>Willingness to follow proven systems</li>
            </ul>
        </div>

        <div class="glass p-6 rounded">
            <h4 class="font-semibold text-xl">Deliverables at launch</h4>
            <ul class="mt-4 text-slate-300 space-y-2">
                <li>Website & booking portal setup</li>
                <li>Initial training batch</li>
                <li>Launch marketing kit</li>
            </ul>
        </div>
    </section>

    <section class="reveal mt-12">
        <h3 class="text-2xl font-bold">Frequently asked questions</h3>

        <div class="mt-4 divide-y divide-slate-700">
            <button type="button" class="faq-toggle w-full text-left py-4 flex justify-between items-center focus-ring" aria-expanded="false">
                <span class="font-medium">What is the minimum investment?</span>
                <span class="text-slate-400">+</span>
            </button>
            <div class="faq-panel hidden pb-4 text-slate-300">
                Typical ranges start at ₹5L and vary depending on territory scope and services included. Final details are shared after qualification.
            </div>

            <button type="button" class="faq-toggle w-full text-left py-4 flex justify-between items-center focus-ring" aria-expanded="false">
                <span class="font-medium">Do you offer financing support?</span>
                <span class="text-slate-400">+</span>
            </button>
            <div class="faq-panel hidden pb-4 text-slate-300">
                We can introduce partner-friendly lenders in some regions. Financing terms are handled between partner and lender.
            </div>

            <button type="button" class="faq-toggle w-full text-left py-4 flex justify-between items-center focus-ring" aria-expanded="false">
                <span class="font-medium">Is territory exclusivity available?</span>
                <span class="text-slate-400">+</span>
            </button>
            <div class="faq-panel hidden pb-4 text-slate-300">
                Exclusive territories are available based on market potential and commitment level; discussed during the qualification stage.
            </div>
        </div>
    </section>

    <section id="apply" class="reveal mt-12 glass p-8 rounded-lg">
        <h3 class="text-2xl font-bold">Apply to become a franchise partner</h3>
        <p class="text-slate-300 mt-2">Complete the form and our partnerships team will reach out within 3 business days.</p>

        <form id="franchiseForm" class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-4" action="franchise_submit.php" method="post" enctype="multipart/form-data" novalidate>
            <div>
                <label class="block text-sm text-slate-300">Full name <span class="text-red-400">*</span></label>
                <input name="name" required class="mt-1 w-full bg-transparent border border-slate-700 rounded px-3 py-2 focus-ring" />
            </div>

            <div>
                <label class="block text-sm text-slate-300">Email <span class="text-red-400">*</span></label>
                <input name="email" type="email" required class="mt-1 w-full bg-transparent border border-slate-700 rounded px-3 py-2 focus-ring" />
            </div>

            <div>
                <label class="block text-sm text-slate-300">Phone <span class="text-red-400">*</span></label>
                <input name="phone" type="tel" required class="mt-1 w-full bg-transparent border border-slate-700 rounded px-3 py-2 focus-ring" />
            </div>

            <div>
                <label class="block text-sm text-slate-300">City / Region</label>
                <input name="city" class="mt-1 w-full bg-transparent border border-slate-700 rounded px-3 py-2 focus-ring" />
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm text-slate-300">Preferred contact method</label>
                <select name="contact_method" class="mt-1 w-full bg-transparent border border-slate-700 rounded px-3 py-2 focus-ring">
                    <option>Email</option>
                    <option>Phone</option>
                    <option>WhatsApp</option>
                </select>
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm text-slate-300">Estimated investment range</label>
                <select name="investment_range" class="mt-1 w-full bg-transparent border border-slate-700 rounded px-3 py-2 focus-ring">
                    <option>₹5L - ₹10L</option>
                    <option>₹10L - ₹15L</option>
                    <option>₹15L - ₹25L</option>
                    <option>₹25L+</option>
                </select>
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm text-slate-300">Tell us about your background & interest</label>
                <textarea name="experience" rows="4" class="mt-1 w-full bg-transparent border border-slate-700 rounded px-3 py-2 focus-ring"></textarea>
            </div>

            <div>
                <label class="block text-sm text-slate-300">Attach business plan (optional)</label>
                <input name="business_plan" type="file" accept=".pdf,.doc,.docx" class="mt-1 w-full text-sm text-slate-300" />
            </div>

            <div class="flex items-end">
                <button type="submit" class="w-full inline-flex items-center justify-center px-5 py-3 bg-[var(--accent)] text-[#042433] font-semibold rounded focus-ring">Send application</button>
            </div>

            <div id="formMessage" class="md:col-span-2 text-sm text-slate-300 hidden"></div>
        </form>
    </section>

    <script>
        // FAQ accordion
        document.querySelectorAll('.faq-toggle').forEach(btn => {
            btn.addEventListener('click', () => {
                const open = btn.getAttribute('aria-expanded') === 'true';
                btn.setAttribute('aria-expanded', String(!open));
                const panel = btn.nextElementSibling;
                if (panel) panel.classList.toggle('hidden');
            });
        });

        // Simple client-side validation and UX for the franchise form
        const form = document.getElementById('franchiseForm');
        const msg = document.getElementById('formMessage');

        form.addEventListener('submit', (e) => {
            e.preventDefault();

            const name = form.querySelector('[name="name"]').value.trim();
            const email = form.querySelector('[name="email"]').value.trim();
            const phone = form.querySelector('[name="phone"]').value.trim();

            if (!name || !email || !phone) {
                msg.classList.remove('hidden');
                msg.textContent = 'Please fill in required fields: name, email and phone.';
                msg.classList.add('text-red-400');
                return;
            }

            // Visual feedback while submitting
            msg.classList.remove('hidden');
            msg.classList.remove('text-red-400');
            msg.classList.add('text-accent');
            msg.textContent = 'Submitting your application...';

            // Use Fetch to submit the form without reloading (progressive enhancement)
            const data = new FormData(form);
            fetch(form.action, {
                method: 'POST',
                body: data
            }).then(res => res.json?.() || res.text())
              .then(response => {
                  // Attempt to show server message, fall back to generic success
                  msg.classList.remove('text-red-400');
                  msg.classList.add('text-accent');
                  msg.textContent = response && response.message ? response.message : 'Application submitted. Our team will contact you soon.';
                  form.reset();
              }).catch(() => {
                  msg.classList.remove('text-accent');
                  msg.classList.add('text-red-400');
                  msg.textContent = 'Submission failed. Please try again or contact partnerships@dcd.example';
              });
        });
    </script>

    </main>

        <!-- Footer inclusion -->
        <?php include 'footer.php'; ?>

</body>

    <script>
        // Mobile menu toggle
        const menuBtn = document.getElementById('menuBtn');
        const mobileMenu = document.getElementById('mobileMenu');
        menuBtn.addEventListener('click', () => {
            const open = mobileMenu.classList.toggle('hidden') ? false : true;
            menuBtn.setAttribute('aria-expanded', String(open));
        });

        // Reveal on scroll for elements with class "reveal"
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(e => {
                if (e.isIntersecting) {
                    e.target.classList.add('visible');
                }
            });
        }, {
            threshold: 0.12
        });

        document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
    </script>

</html>