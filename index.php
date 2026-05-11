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

    <!-- HERO -->
    <main class="pt-28">
        <section class="relative overflow-visible">
            <div class="max-w-[1200px] mx-auto px-6 md:px-12 relative">
                <div class="relative grid grid-cols-1 md:grid-cols-12 gap-8 items-center">
                    <!-- Left: Text -->
                    <div class="md:col-span-7 z-20">
                        <div class="max-w-xl">
                            <p class="text-xs uppercase tracking-wider text-[var(--muted)] glass inline-block px-2 py-1 rounded-md">Institute · SaaS · AI</p>

                            <h1 class="mt-6 text-3xl sm:text-4xl md:text-5xl font-extrabold leading-tight reveal" style="color: #ffffff;">
                                Building Future Tech Leaders & Business Solutions
                            </h1>

                            <p class="mt-4 text-[15px] text-[var(--muted)] reveal">
                                Deepesh Cyber Developers empowers students, businesses, and entrepreneurs with cutting-edge training, SaaS products, and AI innovations.
                            </p>

                            <div class="mt-6 flex flex-wrap gap-3 reveal">
                                <a id="primaryCta" href="#courses" class="inline-flex items-center gap-3 px-5 py-3 rounded-md bg-[#071a2a] border border-[rgba(255,255,255,0.06)] hover:scale-[1.02] transition focus-ring">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" class="opacity-90">
                                        <path d="M3 12h18" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" />
                                    </svg>
                                    <span class="font-semibold">Explore Courses</span>
                                </a>

                                <a href="#franchise" class="inline-flex items-center gap-3 px-5 py-3 rounded-md bg-[var(--accent)] text-[#041225] font-semibold hover:brightness-95 transition focus-ring">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                                        <path d="M12 2v20" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" />
                                    </svg>
                                    <span>Get a Franchise</span>
                                </a>
                            </div>

                            <div class="mt-6 text-sm text-[var(--muted)] reveal">
                                <span class="inline-flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-[var(--accent)] animate-pulse"></span>
                                    Trusted by learners & startups globally
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Image with info & icons -->
                    <div class="md:col-span-5 relative">
                        <div class="flex justify-center md:justify-end">
                            <figure
                                class="w-full max-w-[420px] sm:w-[360px] md:w-[420px] glass rounded-2xl p-4 sm:p-6 md:p-8 focus-ring"
                                role="group" aria-labelledby="heroImgTitle heroImgDesc">
                                <!-- Image -->
                                <div class="overflow-hidden rounded-lg bg-[#02151f]">
                                    <img
                                        src="https://images.stockcake.com/public/c/c/c/ccc3a7ee-fd94-4111-9352-6cf202c1aab7_large/students-using-laptops-stockcake.jpg"
                                        alt="Students collaborating around laptops and a whiteboard"
                                        class="w-full h-44 sm:h-56 object-cover"
                                        loading="lazy" />
                                </div>

                                <!-- Caption / Info -->
                                <figcaption class="mt-4">
                                    <h3 id="heroImgTitle" class="text-sm font-semibold text-white">Hands-on Labs & Real Projects</h3>
                                    <p id="heroImgDesc" class="mt-1 text-[13px] text-[var(--muted)]">Practical training, mentorship, and industry-grade toolset to launch your tech career or product.</p>

                                    <!-- Icons + feature badges -->
                                    <ul class="mt-4 grid grid-cols-3 gap-3 text-[13px]">
                                        <li class="flex items-start gap-2">
                                            <span class="w-8 h-8 rounded-md flex items-center justify-center bg-[#071a2a] border border-[rgba(255,255,255,0.04)]">
                                                <!-- lab icon -->
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-[var(--accent)]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 3v6l4 2 4-2V3" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 13v6a2 2 0 002 2h8a2 2 0 002-2v-6" />
                                                </svg>
                                            </span>
                                            <span class="text-[var(--muted)]">Interactive Labs</span>
                                        </li>

                                        <li class="flex items-start gap-2">
                                            <span class="w-8 h-8 rounded-md flex items-center justify-center bg-[#071a2a] border border-[rgba(255,255,255,0.04)]">
                                                <!-- mentorship icon -->
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-[var(--accent)]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 11c1.657 0 3-1.567 3-3.5S17.657 4 16 4s-3 1.567-3 3.5S14.343 11 16 11z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 20v-1a4 4 0 014-4h4a4 4 0 014 4v1" />
                                                </svg>
                                            </span>
                                            <span class="text-[var(--muted)]">Mentorship</span>
                                        </li>

                                        <li class="flex items-start gap-2">
                                            <span class="w-8 h-8 rounded-md flex items-center justify-center bg-[#071a2a] border border-[rgba(255,255,255,0.04)]">
                                                <!-- certificate icon -->
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-[var(--accent)]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 12v7a2 2 0 01-2 2H5a2 2 0 01-2-2v-7" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 8V6a5 5 0 0110 0v2" />
                                                </svg>
                                            </span>
                                            <span class="text-[var(--muted)]">Certifications</span>
                                        </li>
                                    </ul>

                                </figcaption>
                            </figure>
                        </div>
                    </div>
                </div>

                <!-- decorative outline (large subtle ring) -->
                <div class="pointer-events-none absolute -right-10 top-8 hidden lg:block">
                    <svg width="220" height="220" viewBox="0 0 220 220" fill="none" class="opacity-6">
                        <circle cx="110" cy="110" r="96" stroke="rgba(57,240,182,0.06)" stroke-width="1.6" />
                    </svg>
                </div>
            </div>
        </section>

        <!-- ABOUT SECTION -->
        <section id="about" class="mt-12">
            <div class="max-w-[1200px] mx-auto px-6 md:px-12">
                <div class="text-center max-w-2xl mx-auto">
                    <p class="text-xs uppercase tracking-wider text-[var(--muted)] glass inline-block px-2 py-1 rounded-md reveal">About DCD</p>
                    <h2 class="mt-4 text-2xl sm:text-3xl md:text-4xl font-extrabold reveal">About DCD</h2>
                    <p class="mt-2 text-sm text-[var(--muted)] reveal" style="color: #e6f7f0;">
                        Empowering Students, Businesses, and Entrepreneurs with Technology. DCD delivers hands-on coding and IT education, builds SaaS & AI-powered business solutions, and grows impact through franchise and community programs. Our mission is to bridge skills, tools, and opportunity so learners and founders can build with confidence.
                    </p>
                </div>

                <div class="mt-8 grid grid-cols-1 sm:grid-cols-3 gap-6">
                    <!-- Pillar 1: Education -->
                    <article class="glass rounded-lg p-5 reveal" role="article" aria-labelledby="eduTitle">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 rounded-md flex items-center justify-center bg-[#071a2a] border border-[rgba(255,255,255,0.04)] text-[var(--accent)] text-lg" aria-hidden="true">
                                🎓
                            </div>
                            <div>
                                <h3 id="eduTitle" class="font-semibold text-white">Education</h3>
                                <p class="mt-1 text-sm text-[var(--muted)]">Practical coding, digital skills, and IT training with labs, projects, and mentorship to launch careers.</p>
                            </div>
                        </div>
                    </article>

                    <!-- Pillar 2: SaaS & AI Solutions -->
                    <article class="glass rounded-lg p-5 reveal" role="article" aria-labelledby="saaTitle">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 rounded-md flex items-center justify-center bg-[#071a2a] border border-[rgba(255,255,255,0.04)] text-[var(--accent)] text-lg" aria-hidden="true">
                                🌐
                            </div>
                            <div>
                                <h3 id="saaTitle" class="font-semibold text-white">SaaS & AI Solutions</h3>
                                <p class="mt-1 text-sm text-[var(--muted)]">AI-powered tools and SaaS products that automate workflows, surface insights, and grow businesses.</p>
                            </div>
                        </div>
                    </article>

                    <!-- Pillar 3: Franchise & Community -->
                    <article class="glass rounded-lg p-5 reveal" role="article" aria-labelledby="commTitle">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 rounded-md flex items-center justify-center bg-[#071a2a] border border-[rgba(255,255,255,0.04)] text-[var(--accent)] text-lg" aria-hidden="true">
                                🤝
                            </div>
                            <div>
                                <h3 id="commTitle" class="font-semibold text-white">Franchise & Community</h3>
                                <p class="mt-1 text-sm text-[var(--muted)]">Expand with franchise opportunities and nurture student ambassadors through community programs.</p>
                            </div>
                        </div>
                    </article>
                </div>

                <div class="mt-8 text-center reveal">
                    <a href="about.php" class="inline-flex items-center gap-3 px-6 py-3 rounded-md bg-[var(--accent)] text-[#041225] font-semibold hover:brightness-95 transition focus-ring" aria-label="Learn more about DCD">
                        Learn More About Us
                    </a>
                </div>
            </div>
        </section>


        <section id="programs" class="mt-12">
            <div class="max-w-[1200px] mx-auto px-6 md:px-12">
                <div class="text-center max-w-2xl mx-auto">
                    <p class="text-xs uppercase tracking-wider text-[var(--muted)] glass inline-block px-2 py-1 rounded-md reveal">Programs</p>
                    <h2 class="mt-4 text-2xl sm:text-3xl md:text-4xl font-extrabold reveal">Our Programs & Courses</h2>
                    <p class="mt-2 text-sm text-[var(--muted)] reveal" style="color: #e6f7f0;">
                        Learn the skills that make you future-ready
                    </p>

                    <p class="mt-4 text-[15px] text-[var(--muted)] reveal">
                        At DCD we teach through real-world projects, small batch instruction, and hands-on mentorship. Our curriculum is job-oriented and designed so you build portfolio-ready work while learning industry workflows and tools.
                    </p>
                </div>

                <div class="mt-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    <article class="glass rounded-lg p-5 reveal" role="article" aria-labelledby="course1">
                        <div class="overflow-hidden rounded-md bg-[#02151f] h-40 mb-4">
                            <img src="https://images.unsplash.com/photo-1518779578993-ec3579fee39f?auto=format&fit=crop&w=1200&q=60" alt="Laptop with code editor open" class="w-full h-full object-cover" loading="lazy" />
                        </div>
                        <h3 id="course1" class="font-semibold text-white">Full Stack Web Development</h3>
                        <p class="mt-2 text-sm text-[var(--muted)]">Build modern websites and web apps using HTML, CSS, JavaScript, and backend frameworks — deploy real projects and REST APIs.</p>
                        <div class="mt-4">
                            <a href="courses/fullstack.php" class="inline-flex items-center gap-2 px-4 py-2 rounded-md bg-[var(--accent)] text-[#041225] font-semibold focus-ring">View Details</a>
                        </div>
                    </article>

                    <article class="glass rounded-lg p-5 reveal" role="article" aria-labelledby="course2">
                        <div class="overflow-hidden rounded-md bg-[#02151f] h-40 mb-4">
                            <img src="https://images.unsplash.com/photo-1515847049296-a281d6401047?auto=format&fit=crop&w=1200&q=60" alt="Developer typing on laptop" class="w-full h-full object-cover" loading="lazy" />
                        </div>
                        <h3 id="course2" class="font-semibold text-white">Python & Django Mastery</h3>
                        <p class="mt-2 text-sm text-[var(--muted)]">Master Python fundamentals, web development with Django, database design and deployment for scalable apps.</p>
                        <div class="mt-4">
                            <a href="courses/python-django.php" class="inline-flex items-center gap-2 px-4 py-2 rounded-md bg-[var(--accent)] text-[#041225] font-semibold focus-ring">View Details</a>
                        </div>
                    </article>

                    <article class="glass rounded-lg p-5 reveal" role="article" aria-labelledby="course3">
                        <div class="overflow-hidden rounded-md bg-[#02151f] h-40 mb-4">
                            <img src="https://images.unsplash.com/photo-1504384308090-c894fdcc538d?auto=format&fit=crop&w=1200&q=60" alt="Abstract AI network visualization" class="w-full h-full object-cover" loading="lazy" />
                        </div>
                        <h3 id="course3" class="font-semibold text-white">AI & Automation Tools</h3>
                        <p class="mt-2 text-sm text-[var(--muted)]">Hands-on with AI toolchains, automation pipelines and practical ML integrations to accelerate business workflows.</p>
                        <div class="mt-4">
                            <a href="courses/ai-automation.php" class="inline-flex items-center gap-2 px-4 py-2 rounded-md bg-[var(--accent)] text-[#041225] font-semibold focus-ring">View Details</a>
                        </div>
                    </article>

                    <article class="glass rounded-lg p-5 reveal" role="article" aria-labelledby="course4">
                        <div class="overflow-hidden rounded-md bg-[#02151f] h-40 mb-4">
                            <img src="https://images.unsplash.com/photo-1487058792275-0ad4aaf24ca7?auto=format&fit=crop&w=1200&q=60" alt="Marketing analytics dashboard" class="w-full h-full object-cover" loading="lazy" />
                        </div>
                        <h3 id="course4" class="font-semibold text-white">Digital Marketing & Business Growth</h3>
                        <p class="mt-2 text-sm text-[var(--muted)]">Learn growth marketing, analytics, SEO, paid ads and content strategies that convert visitors into customers.</p>
                        <div class="mt-4">
                            <a href="courses/digital-marketing.php" class="inline-flex items-center gap-2 px-4 py-2 rounded-md bg-[var(--accent)] text-[#041225] font-semibold focus-ring">View Details</a>
                        </div>
                    </article>

                    <article class="glass rounded-lg p-5 reveal" role="article" aria-labelledby="course5">
                        <div class="overflow-hidden rounded-md bg-[#02151f] h-40 mb-4">
                            <img src="https://images.unsplash.com/photo-1556157382-97eda2d62296?auto=format&fit=crop&w=1200&q=60" alt="Data visualizations on screen" class="w-full h-full object-cover" loading="lazy" />
                        </div>
                        <h3 id="course5" class="font-semibold text-white">Data Science</h3>
                        <p class="mt-2 text-sm text-[var(--muted)]">Bootcamps focused on Data Handling, Database Management System, DBA skills for quick job-readiness.</p>
                        <div class="mt-4">
                            <a href="courses/it-cyber.php" class="inline-flex items-center gap-2 px-4 py-2 rounded-md bg-[var(--accent)] text-[#041225] font-semibold focus-ring">View Details</a>
                        </div>
                    </article>

                    <article class="glass rounded-lg p-5 reveal" role="article" aria-labelledby="course6">
                        <div class="overflow-hidden rounded-md bg-[#02151f] h-40 mb-4">
                            <img src="https://images.unsplash.com/photo-1554774853-d1b45c5f70f5?auto=format&fit=crop&w=1200&q=60" alt="Server racks and cybersecurity" class="w-full h-full object-cover" loading="lazy" />
                        </div>
                        <h3 id="course6" class="font-semibold text-white">Short-Term IT & Cyber Programs</h3>
                        <p class="mt-2 text-sm text-[var(--muted)]">Bootcamps focused on networking, system administration and foundational cyber security skills for quick job-readiness.</p>
                        <div class="mt-4">
                            <a href="courses/it-cyber.php" class="inline-flex items-center gap-2 px-4 py-2 rounded-md bg-[var(--accent)] text-[#041225] font-semibold focus-ring">View Details</a>
                        </div>
                    </article>
                </div>

                <div class="mt-8 flex justify-center reveal">
                    <div class="relative w-full max-w-xl glass rounded-2xl p-6 md:p-8 shadow-lg border border-[rgba(255,255,255,0.04)]">
                        <!-- Accent badge (top-right) -->
                        <div class="absolute -top-3 -right-3">
                            <div class="inline-flex items-center gap-2 bg-[var(--accent)] text-[#041225] font-semibold px-3 py-1 rounded-full text-xs shadow-md animate-pulse" aria-hidden="true">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M12 2v6" />
                                    <path d="M7 9v11h10V9" />
                                    <path d="M7 9a5 5 0 0110 0" />
                                </svg>
                                100% Placement
                            </div>
                        </div>

                        <div class="flex flex-col md:flex-row items-center gap-6">
                            <!-- Icon -->
                            <div class="flex-shrink-0 w-20 h-20 rounded-lg bg-gradient-to-br from-[#04232a] to-[#063741] flex items-center justify-center border border-[rgba(255,255,255,0.04)]">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-[var(--accent)]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21 16v-2a4 4 0 00-4-4h-1" />
                                    <path d="M3 21v-2a4 4 0 014-4h1" />
                                    <path d="M8 7h8" />
                                    <path d="M12 11v-4" />
                                </svg>
                            </div>

                            <!-- Text -->
                            <div class="flex-1 min-w-0">
                                <h4 class="text-lg font-semibold text-white">Guaranteed Placements & Career Support</h4>
                                <p class="mt-1 text-sm text-[var(--muted)]">We combine industry-vetted curriculum, interview coaching and hiring partnerships to launch your career.</p>

                                <div class="mt-3 flex items-center gap-4">
                                    <div class="flex items-baseline gap-2">
                                        <span class="text-white font-extrabold text-2xl">250+</span>
                                        <span class="text-[var(--muted)] text-sm">Placed</span>
                                    </div>

                                    <div class="hidden sm:flex items-center gap-2 text-[var(--muted)] text-sm">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-[var(--accent)]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M20 6L9 17l-5-5" />
                                        </svg>
                                        Industry-vetted · Mentorship · Interview prep
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="mt-4 text-xs text-[var(--muted)]">
                            Trusted by hiring partners — practical projects, real interviews, and ongoing career support.
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="franchise" class="mt-12">
            <div class="max-w-[1200px] mx-auto px-6 md:px-12">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-start">
                    <!-- Left: Franchise details -->
                    <div class="glass rounded-lg p-6 reveal">
                        <p class="text-xs uppercase tracking-wider text-[var(--muted)] inline-block px-2 py-1 rounded-md">Expand with DCD</p>
                        <h2 class="mt-4 text-2xl sm:text-3xl font-extrabold" style="color: #ffffff;">Franchise & Partnership Opportunities</h2>
                        <p class="mt-3 text-sm text-[var(--muted)]">
                            Join our mission to deliver skill-based tech education locally. We support partners with curriculum, instructor training,
                            marketing toolkits and SaaS systems so your centre launches quickly and scales responsibly.
                        </p>

                        <ul class="mt-4 space-y-3 text-[var(--muted)] text-sm">
                            <li class="flex items-start gap-3">
                                <span class="w-8 h-8 rounded-md flex items-center justify-center bg-[#071a2a] text-[var(--accent)]">📚</span>
                                Turnkey curriculum & instructor onboarding
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="w-8 h-8 rounded-md flex items-center justify-center bg-[#071a2a] text-[var(--accent)]">🤝</span>
                                Local marketing support & student acquisition
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="w-8 h-8 rounded-md flex items-center justify-center bg-[#071a2a] text-[var(--accent)]">⚙️</span>
                                SaaS tools for scheduling, payments and placement tracking
                            </li>
                        </ul>

                        <div class="mt-6 flex flex-wrap gap-3">
                            <a href="franchise.php" class="inline-flex items-center gap-2 px-5 py-3 rounded-md bg-[var(--accent)] text-[#041225] font-semibold focus-ring">Apply for Franchise</a>
                            <a href="mailto:partnerships@dcd.example" class="inline-flex items-center gap-2 px-5 py-3 rounded-md bg-[#071a2a] border border-[rgba(255,255,255,0.06)] focus-ring">Contact Partnerships</a>
                        </div>
                    </div>

                    <!-- Right: Quick enquiry form -->
                    <aside class="glass rounded-lg p-6 reveal" aria-labelledby="franchiseFormTitle">
                        <h3 id="franchiseFormTitle" class="text-lg font-semibold text-white">Quick Enquiry</h3>
                        <p class="mt-1 text-sm text-[var(--muted)]">Fill this short form and our partnerships team will reach out within 48 hours.</p>

                        <form action="actions/franchise-enquiry.php" method="post" class="mt-4 grid grid-cols-1 gap-3">
                            <label class="text-xs text-[var(--muted)]">
                                <span class="block text-[var(--muted)] mb-1">Name</span>
                                <input name="name" required class="w-full rounded-md bg-[#02151f] border border-[rgba(255,255,255,0.04)] px-3 py-2 text-sm text-white focus-ring" />
                            </label>

                            <label class="text-xs text-[var(--muted)]">
                                <span class="block text-[var(--muted)] mb-1">Email</span>
                                <input type="email" name="email" required class="w-full rounded-md bg-[#02151f] border border-[rgba(255,255,255,0.04)] px-3 py-2 text-sm text-white focus-ring" />
                            </label>

                            <label class="text-xs text-[var(--muted)]">
                                <span class="block text-[var(--muted)] mb-1">City / Region</span>
                                <input name="city" class="w-full rounded-md bg-[#02151f] border border-[rgba(255,255,255,0.04)] px-3 py-2 text-sm text-white focus-ring" />
                            </label>

                            <label class="text-xs text-[var(--muted)]">
                                <span class="block text-[var(--muted)] mb-1">Message (optional)</span>
                                <textarea name="message" rows="4" class="w-full rounded-md bg-[#02151f] border border-[rgba(255,255,255,0.04)] px-3 py-2 text-sm text-white focus-ring"></textarea>
                            </label>

                            <div class="pt-2">
                                <button type="submit" class="w-full inline-flex justify-center items-center gap-2 px-4 py-2 rounded-md bg-[var(--accent)] text-[#041225] font-semibold focus-ring">
                                    Send Enquiry
                                </button>
                                <p class="mt-2 text-xs text-[var(--muted)]">We respect your privacy. We'll only use your details to respond to this enquiry.</p>
                            </div>
                        </form>
                    </aside>
                </div>
            </div>
        </section>

        <section id="stats" class="mt-12">
            <div class="max-w-[1200px] mx-auto px-6 md:px-12">
            <div class="text-center max-w-2xl mx-auto reveal">
                <p class="text-xs uppercase tracking-wider text-[var(--muted)] glass inline-block px-2 py-1 rounded-md">Impact</p>
                <h2 class="mt-4 text-2xl sm:text-3xl md:text-4xl font-extrabold reveal">Our Impact in Numbers</h2>
                <p class="mt-2 text-sm text-[var(--muted)] reveal">Real outcomes — from learners placed to satisfied customers and growing partnerships.</p>
            </div>

            <div class="mt-8 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6 reveal" role="list" aria-label="Key statistics">
                <!-- Card 1 -->
                <div
                class="rounded-xl p-6 flex items-center gap-4 transform transition hover:scale-[1.03] focus-ring"
                role="listitem" aria-label="Students placed"
                style="background: linear-gradient(135deg, rgba(57,240,182,0.06), rgba(57,240,182,0.02)); border: 1px solid rgba(57,240,182,0.10); box-shadow: 0 8px 30px rgba(3, 54, 40, 0.25);">
                <div class="w-14 h-14 rounded-lg flex items-center justify-center" style="background: rgba(57,240,182,0.08); border: 1px solid rgba(57,240,182,0.12);">
                    <!-- user-group SVG -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="rgba(57,240,182,1)" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M16 11c1.657 0 3-1.567 3-3.5S17.657 4 16 4s-3 1.567-3 3.5S14.343 11 16 11z"/>
                    <path d="M7 10c1.657 0 3-1.567 3-3.5S8.657 3 7 3 4 4.567 4 6.5 5.343 10 7 10z"/>
                    <path d="M2 20v-1a4 4 0 014-4h12a4 4 0 014 4v1"/>
                    </svg>
                </div>

                <div class="min-w-0">
                    <div class="text-3xl sm:text-4xl font-extrabold text-white stat-number" data-target="250">0+</div>
                    <div class="text-sm text-[var(--muted)]">Students Placed</div>
                </div>
                </div>

                <!-- Card 2 -->
                <div
                class="rounded-xl p-6 flex items-center gap-4 transform transition hover:scale-[1.03] focus-ring"
                role="listitem" aria-label="Happy customers"
                style="background: linear-gradient(135deg, rgba(57,240,182,0.06), rgba(57,240,182,0.02)); border: 1px solid rgba(57,240,182,0.10); box-shadow: 0 8px 30px rgba(3, 54, 40, 0.25);">
                <div class="w-14 h-14 rounded-lg flex items-center justify-center" style="background: rgba(57,240,182,0.08); border: 1px solid rgba(57,240,182,0.12);">
                    <!-- smile / customer SVG -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="rgba(57,240,182,1)" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="M8 14s1.5 2 4 2 4-2 4-2"/>
                    <path d="M9 9h.01M15 9h.01"/>
                    </svg>
                </div>

                <div class="min-w-0">
                    <div class="text-3xl sm:text-4xl font-extrabold text-white stat-number" data-target="1000">0</div>
                    <div class="text-sm text-[var(--muted)]">Happy Customers</div>
                </div>
                </div>

                <!-- Card 3 -->
                <div
                class="rounded-xl p-6 flex items-center gap-4 transform transition hover:scale-[1.03] focus-ring"
                role="listitem" aria-label="Franchises"
                style="background: linear-gradient(135deg, rgba(57,240,182,0.06), rgba(57,240,182,0.02)); border: 1px solid rgba(57,240,182,0.10); box-shadow: 0 8px 30px rgba(3, 54, 40, 0.25);">
                <div class="w-14 h-14 rounded-lg flex items-center justify-center" style="background: rgba(57,240,182,0.08); border: 1px solid rgba(57,240,182,0.12);">
                    <!-- handshake SVG -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="rgba(57,240,182,1)" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M21 15v4a1 1 0 0 1-1 1h-4"/>
                    <path d="M3 9v-4a1 1 0 0 1 1-1h4"/>
                    <path d="M7 12l5 5 5-5"/>
                    <path d="M9 9l6 0"/>
                    </svg>
                </div>

                <div class="min-w-0">
                    <div class="text-3xl sm:text-4xl font-extrabold text-white stat-number" data-target="5">0</div>
                    <div class="text-sm text-[var(--muted)]">Franchises</div>
                </div>
                </div>

                <!-- Card 4 -->
                <div
                class="rounded-xl p-6 flex items-center gap-4 transform transition hover:scale-[1.03] focus-ring"
                role="listitem" aria-label="Courses and services"
                style="background: linear-gradient(135deg, rgba(57,240,182,0.06), rgba(57,240,182,0.02)); border: 1px solid rgba(57,240,182,0.10); box-shadow: 0 8px 30px rgba(3, 54, 40, 0.25);">
                <div class="w-14 h-14 rounded-lg flex items-center justify-center" style="background: rgba(57,240,182,0.08); border: 1px solid rgba(57,240,182,0.12);">
                    <!-- book / courses SVG -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="rgba(57,240,182,1)" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                    <path d="M4 4.5A2.5 2.5 0 0 1 6.5 7H20v11"/>
                    <path d="M8 6v12"/>
                    </svg>
                </div>

                <div class="min-w-0">
                    <div class="text-3xl sm:text-4xl font-extrabold text-white stat-number" data-target="25">0</div>
                    <div class="text-sm text-[var(--muted)]">Courses & Services</div>
                </div>
                </div>
            </div>
            </div>

            <script>
            (function () {
                const section = document.getElementById('stats');
                const numbers = section.querySelectorAll('.stat-number');
                let started = false;

                function animateValue(el, target) {
                const duration = 1200; // ms
                const start = 0;
                const startTime = performance.now();
                const step = (now) => {
                    const progress = Math.min((now - startTime) / duration, 1);
                    const value = Math.floor(progress * (target - start) + start);
                    el.textContent = value;
                    if (progress < 1) {
                    requestAnimationFrame(step);
                    } else {
                    el.textContent = target;
                    }
                };
                requestAnimationFrame(step);
                }

                const io = new IntersectionObserver((entries) => {
                if (!started && entries.some(e => e.isIntersecting)) {
                    started = true;
                    numbers.forEach(el => {
                    const target = parseInt(el.dataset.target, 10) || 0;
                    animateValue(el, target);
                    });

                    // subtle card float animation once visible
                    section.querySelectorAll('[role="listitem"]').forEach((card, i) => {
                    card.style.animation = `floaty ${6 + i}s ease-in-out ${i * 80}ms infinite`;
                    });

                    io.disconnect();
                }
                }, { threshold: 0.25 });

                io.observe(section);
            })();
            </script>
        </section>

        <section id="contact" class="mt-12">
            <div class="max-w-[1200px] mx-auto px-6 md:px-12">
            <div class="text-center max-w-2xl mx-auto">
                <p class="text-xs uppercase tracking-wider text-[var(--muted)] glass inline-block px-2 py-1 rounded-md reveal">Get in Touch</p>
                <h2 class="mt-4 text-2xl sm:text-3xl md:text-4xl font-extrabold reveal">Contact Us</h2>
                <p class="mt-2 text-sm text-[var(--muted)] reveal" style="color: #e6f7f0;">
                Have questions or want to learn more? Reach out to us anytime.
                </p>
            </div>

            <div class="mt-8 grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">
                <!-- Left: Contact info -->
                <div class="space-y-4">
                <div class="glass rounded-lg p-6 reveal">
                    <h3 class="text-lg font-semibold text-white">General Inquiries</h3>
                    <p class="mt-1 text-sm text-[var(--muted)]">For questions about our programs, courses, or partnerships.</p>

                    <div class="mt-4 space-y-2 text-sm text-[var(--muted)]">
                    <div class="flex items-start gap-3">
                        <div>
                        <div class="font-medium text-white">Our Address</div>
                        <div>123 DCD Road, Sample City, Country</div>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <div>
                        <div class="font-medium text-white">Call Us</div>
                        <div><a href="tel:+911234567890" class="text-[var(--muted)] hover:underline">+91 12345 67890</a></div>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <div>
                        <div class="font-medium text-white">Email</div>
                        <div><a href="mailto:info@dcdeducam.com" class="text-[var(--muted)] hover:underline">info@dcdeducam.com</a></div>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <div>
                        <div class="font-medium text-white">Hours</div>
                        <div>Mon – Sat: 09:00 – 18:00</div>
                        </div>
                    </div>
                    </div>

                    <div class="mt-6 flex flex-wrap gap-3">
                    <a href="mailto:info@dcdeducam.com" class="inline-flex items-center gap-2 px-4 py-2 rounded-md bg-[var(--accent)] text-[#041225] font-semibold focus-ring">
                        Email Us
                    </a>
                    <a href="tel:+911234567890" class="inline-flex items-center gap-2 px-4 py-2 rounded-md bg-[#071a2a] border border-[rgba(255,255,255,0.06)] focus-ring">
                        Call Now
                    </a>
                    </div>
                </div>
                </div>

                <!-- Right: Map -->
                <div class="reveal">
                <div class="glass rounded-lg overflow-hidden h-64 md:h-80">
                    <iframe
                    title="DCD location map"
                    src="https://maps.google.com/maps?q=Deepesh%20Cyber%20Developers&t=&z=13&ie=UTF8&iwloc=&output=embed"
                    class="w-full h-full border-0"
                    loading="lazy"
                    aria-hidden="false"></iframe>
                </div>

                <div class="mt-4 text-sm text-[var(--muted)]">
                    <p class="mb-2">Map is interactive — zoom or pan to explore our area. If the map does not load, please ensure your browser allows third-party embeds.</p>
                    <p>Prefer directions? Click "Open in Google Maps" below:</p>
                    <div class="mt-3">
                    <a href="https://maps.google.com/?q=Deepesh%20Cyber%20Developers" target="_blank" class="inline-flex items-center gap-2 px-4 py-2 rounded-md bg-[#071a2a] border border-[rgba(255,255,255,0.06)] focus-ring">
                        Open in Google Maps
                    </a>
                    </div>
                </div>
                </div>
            </div>
            </div>
        </section>
    </main>
    <?php include 'footer.php'; ?>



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
</body>

</html>