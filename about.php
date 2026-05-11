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

        <!-- Hero -->
        <section class="grid lg:grid-cols-1 gap-10 items-center">
            <div class="space-y-6 reveal">
                <p class="text-sm uppercase text-[var(--accent)] font-medium">About Deepesh Cyber Developers</p>
                <h1 class="text-4xl sm:text-5xl font-extrabold leading-tight">We build modern, secure, and scalable web experiences</h1>
                <p class="text-slate-300 max-w-2xl">
                    DCD is a small team of engineers and designers focused on craft, accessibility, and security. We help startups and
                    enterprises ship reliable web apps, APIs, and tooling that scale.
                </p>

                <div class="flex flex-wrap gap-3">
                    <a href="#services" class="inline-flex items-center px-5 py-3 rounded-md bg-[var(--accent)] text-slate-900 font-semibold focus-ring">
                        Our services
                    </a>
                    <a href="#contact" class="inline-flex items-center px-5 py-3 rounded-md border border-slate-700 text-slate-200 hover:bg-slate-800 focus-ring">
                        Get in touch
                    </a>
                </div>

                <div class="flex gap-8 mt-6">
                    <div class="text-sm">
                        <p class="text-[var(--accent)] font-bold">12+</p>
                        <p class="text-slate-400">Years combined experience</p>
                    </div>
                    <div class="text-sm">
                        <p class="text-[var(--accent)] font-bold">50+</p>
                        <p class="text-slate-400">Projects delivered</p>
                    </div>
                    <div class="text-sm">
                        <p class="text-[var(--accent)] font-bold">99.9%</p>
                        <p class="text-slate-400">Uptime on managed apps</p>
                    </div>
                </div>
            </div>

        </section>

        <!-- Mission & Values -->
        <section id="mission" class="reveal grid lg:grid-cols-3 gap-8 items-start">
            <div class="lg:col-span-1">
                <h2 class="text-2xl font-bold">Our mission</h2>
                <p class="text-slate-300 mt-3">Deliver thoughtful, secure, and maintainable software that helps teams move faster without sacrificing quality.</p>
            </div>

            <div class="lg:col-span-2 grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div class="glass p-5 rounded-lg">
                    <h3 class="font-semibold">Security-first</h3>
                    <p class="text-slate-400 mt-2 text-sm">Threat modeling, secure defaults, and automated testing are part of our workflow.</p>
                </div>
                <div class="glass p-5 rounded-lg">
                    <h3 class="font-semibold">Performance</h3>
                    <p class="text-slate-400 mt-2 text-sm">We optimize for real users: fast load times, efficient APIs, and measurable improvements.</p>
                </div>
                <div class="glass p-5 rounded-lg">
                    <h3 class="font-semibold">Accessibility</h3>
                    <p class="text-slate-400 mt-2 text-sm">Inclusive design and semantic HTML are standard — not an afterthought.</p>
                </div>
                <div class="glass p-5 rounded-lg">
                    <h3 class="font-semibold">Simplicity</h3>
                    <p class="text-slate-400 mt-2 text-sm">We prefer clear, maintainable systems over magical complexity.</p>
                </div>
            </div>
        </section>

        <!-- Services -->
        <section id="services" class="reveal">
            <h2 class="text-2xl font-bold mb-6">Services</h2>
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="glass p-6 rounded-lg">
                    <h4 class="font-semibold">Custom Web Applications</h4>
                    <p class="text-slate-400 mt-2 text-sm">From requirements to deployment — building robust PHP and JS applications tailored to your domain.</p>
                </div>
                <div class="glass p-6 rounded-lg">
                    <h4 class="font-semibold">APIs & Integrations</h4>
                    <p class="text-slate-400 mt-2 text-sm">Designing secure, versioned REST/GraphQL APIs and integrating third-party platforms.</p>
                </div>
                <div class="glass p-6 rounded-lg">
                    <h4 class="font-semibold">Audits & Improvements</h4>
                    <p class="text-slate-400 mt-2 text-sm">Security and performance audits with actionable remediation plans.</p>
                </div>
                <div class="glass p-6 rounded-lg">
                    <h4 class="font-semibold">DevOps & CI/CD</h4>
                    <p class="text-slate-400 mt-2 text-sm">Automated pipelines, containerization, and observability for reliable delivery.</p>
                </div>
                <div class="glass p-6 rounded-lg">
                    <h4 class="font-semibold">Design Systems</h4>
                    <p class="text-slate-400 mt-2 text-sm">Reusable components and tokens to keep front-end development consistent and fast.</p>
                </div>
                <div class="glass p-6 rounded-lg">
                    <h4 class="font-semibold">Maintenance & Support</h4>
                    <p class="text-slate-400 mt-2 text-sm">Ongoing support plans with SLAs and feature roadmapping.</p>
                </div>
            </div>
        </section>

        <!-- Team -->
        <section id="team" class="reveal">
            <h2 class="text-2xl font-bold mb-6">Team</h2>
            <p class="text-slate-400 mb-6 max-w-2xl">Small, cross-functional team of engineers and designers. We pair up with clients to become an extension of their product teams.</p>

            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="glass p-5 rounded-lg">
                    <p class="font-semibold">Deepesh Kumar</p>
                    <p class="text-slate-400 text-sm mt-1">Founder • Backend & systems</p>
                </div>
                <div class="glass p-5 rounded-lg">
                    <p class="font-semibold">Tania/p>
                    <p class="text-slate-400 text-sm mt-1">Front-end & Design</p>
                </div>
                <div class="glass p-5 rounded-lg">
                    <p class="font-semibold">Sainyam Sharma</p>
                    <p class="text-slate-400 text-sm mt-1">Management</p>
                </div>
            </div>
        </section>


        <!-- Contact / CTA -->
        <section id="contact" class="reveal">
            <div class="glass p-6 rounded-lg flex flex-col sm:flex-row items-center justify-between gap-4">
                <div>
                    <h3 class="text-lg font-semibold">Start a project with us</h3>
                    <p class="text-slate-400 mt-1">Tell us about your goals and timeline — we’ll reply within 48 hours.</p>
                </div>
                <div class="flex gap-3">
                    <a href="mailto:hello@dcd.example" class="inline-flex items-center px-5 py-3 rounded-md bg-[var(--accent)] text-slate-900 font-semibold focus-ring">
                        Email us
                    </a>
                    <a href="/contact.php" class="inline-flex items-center px-5 py-3 rounded-md border border-slate-700 text-slate-200 focus-ring">
                        Contact form
                    </a>
                </div>
            </div>
        </section>

    </main>

        <!-- Footer inclusion -->
        <?php include 'footer.php'; ?>

    </main>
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