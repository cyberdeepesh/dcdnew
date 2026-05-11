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

        <?php
        // Courses data (simple array for rendering)
        $courses = [
            [
                'id' => 1,
                'title' => 'Full-Stack Web Development',
                'level' => 'Intermediate',
                'duration' => '12 weeks',
                'lessons' => 48,
                'image' => 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?q=80&w=1400&auto=format&fit=crop&ixlib=rb-4.0.3&s=3f5b1bb3d6d7c3f7b2d0f2a4913b4f0a',
                'badges' => ['Popular','Certificate'],
                'price' => '₹12,499'
            ],
            [
                'id' => 2,
                'title' => 'PHP & MySQL Mastery',
                'level' => 'Beginner',
                'duration' => '8 weeks',
                'lessons' => 30,
                'image' => 'https://images.unsplash.com/photo-1515879218367-8466d910aaa4?q=80&w=1400&auto=format&fit=crop&ixlib=rb-4.0.3&s=0d1d7f4d4f6b1f7d7a8e9a1d4f0c9aab',
                'badges' => ['New','Project-based'],
                'price' => 'Free'
            ],
            [
                'id' => 3,
                'title' => 'Advanced JavaScript & React',
                'level' => 'Advanced',
                'duration' => '10 weeks',
                'lessons' => 40,
                'image' => 'https://images.unsplash.com/photo-1518779578993-ec3579fee39f?q=80&w=1400&auto=format&fit=crop&ixlib=rb-4.0.3&s=c4a0c8a9b9b6e7b9c2a8d1d7f9e4b3b2',
                'badges' => ['Hot','Live'],
                'price' => '₹9,999'
            ],
        ];

        // categories
        $categories = [
            ['name' => 'Web Dev', 'icon' => 'code', 'count' => 12],
            ['name' => 'Mobile', 'icon' => 'device', 'count' => 7],
            ['name' => 'Data Science', 'icon' => 'chart', 'count' => 5],
            ['name' => 'Cloud', 'icon' => 'cloud', 'count' => 4],
        ];
        ?>

        <!-- Hero -->
        <section class="grid lg:grid-cols-2 gap-8 items-center">
            <div class="space-y-6 reveal">
                <h1 class="text-4xl lg:text-5xl font-extrabold leading-tight">
                    Learn real-world skills. Build real projects.
                </h1>
                <p class="text-slate-300 max-w-2xl">
                    Hands-on courses, mentorship, and certificates from Deepesh Cyber Developers — upskill for the modern workplace.
                </p>

                <div class="flex flex-wrap gap-3">
                    <a href="#courses" class="inline-flex items-center gap-2 bg-[#39f0b6] text-slate-900 px-4 py-2 rounded-md font-semibold focus-ring">
                        Enroll Now
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </a>

                    <a href="#curriculum" class="inline-flex items-center gap-2 text-slate-300 px-4 py-2 rounded-md border border-slate-700 hover:border-slate-500 focus-ring">
                        View Curriculum
                    </a>
                </div>

                <div class="flex items-center gap-4 mt-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-[#0ea5a7] to-[#39f0b6] flex items-center justify-center text-slate-900 font-bold">D</div>
                        <div class="text-sm">
                            <div class="text-xs text-slate-400">Trusted by</div>
                            <div class="font-medium">10,000+ students</div>
                        </div>
                    </div>
                    <div class="h-10 border-l border-slate-700"></div>
                    <div class="text-sm text-slate-400">Career support • Project reviews • Lifetime access</div>
                </div>
            </div>

            <div class="hero-slab rounded-xl overflow-hidden relative glass p-6 reveal">
                <img src="https://leadschool.in/wp-content/uploads/2022/04/shutterstock_1777292972.jpg" alt="hero image" class="w-full h-64 object-cover rounded-lg shadow-lg animate-[floaty_6s_ease-in-out_infinite]" />
                <div class="absolute bottom-6 left-6 bg-[#061a2a]/70 border border-slate-700 px-4 py-3 rounded-md flex items-center gap-4">
                    <div class="w-12 h-12 rounded-md overflow-hidden bg-slate-800">
                        <!-- small course preview -->
                        <svg class="w-full h-full text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path d="M12 6v6l4 2" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <rect x="3" y="3" width="18" height="14" rx="2" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <div class="text-sm">
                        <div class="text-xs text-slate-400">Featured</div>
                        <div class="font-semibold">Full-Stack Web Development</div>
                    </div>
                    <span class="ml-3 inline-flex items-center text-xs bg-[#39f0b6] text-slate-900 px-2 py-1 rounded-full font-semibold">Best value</span>
                </div>
            </div>
        </section>

        <!-- Categories -->
        <section class="mt-12 reveal">
            <h2 class="text-2xl font-semibold mb-6">Browse by category</h2>
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <?php foreach ($categories as $cat): ?>
                    <a href="#courses" class="p-4 bg-[#071a2a] rounded-lg flex items-center gap-4 hover:scale-[1.01] transition-transform border border-transparent hover:border-slate-700">
                        <div class="w-12 h-12 rounded-lg bg-gradient-to-br from-slate-800 to-slate-700 flex items-center justify-center">
                            <?php if ($cat['icon'] === 'code'): ?>
                                <svg class="w-6 h-6 text-[#39f0b6]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M16 18l6-6-6-6M8 6L2 12l6 6" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            <?php elseif ($cat['icon'] === 'device'): ?>
                                <svg class="w-6 h-6 text-[#39f0b6]" viewBox="0 0 24 24" fill="none" stroke="currentColor"><rect x="3" y="4" width="18" height="14" rx="2" stroke-width="1.5"/><path d="M7 20h10" stroke-width="1.5"/></svg>
                            <?php elseif ($cat['icon'] === 'chart'): ?>
                                <svg class="w-6 h-6 text-[#39f0b6]" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M3 3v18h18" stroke-width="1.5"/><path d="M7 13v6M12 7v12M17 11v8" stroke-width="1.5"/></svg>
                            <?php else: ?>
                                <svg class="w-6 h-6 text-[#39f0b6]" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M20 16.58A5 5 0 0 0 18 9h-1a7 7 0 0 0-13 3.5" stroke-width="1.5"/></svg>
                            <?php endif; ?>
                        </div>
                        <div>
                            <div class="font-semibold"><?php echo htmlspecialchars($cat['name']); ?></div>
                            <div class="text-xs text-slate-400"><?php echo $cat['count']; ?> courses</div>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- Courses Grid -->
        <section id="courses" class="mt-12 reveal">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-semibold">All Courses</h2>
                <div class="text-sm text-slate-400">Sort by:
                    <select class="bg-[#061a2a] border border-slate-700 rounded-md px-3 py-1 text-slate-300 ml-2">
                        <option>Popular</option>
                        <option>Newest</option>
                        <option>Price: Low to High</option>
                    </select>
                </div>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($courses as $c): ?>
                    <article class="bg-[#071a2a] rounded-xl overflow-hidden shadow-sm border border-transparent hover:border-slate-700 transition-colors reveal">
                        <div class="relative">
                            <img src="<?php echo $c['image']; ?>" alt="<?php echo htmlspecialchars($c['title']); ?>" class="w-full h-40 object-cover"/>
                            <div class="absolute top-3 left-3 flex gap-2">
                                <?php foreach ($c['badges'] as $b): ?>
                                    <span class="text-xs font-semibold px-2 py-1 rounded-full <?php echo ($b === 'New' || $b === 'Hot') ? 'bg-[#39f0b6] text-slate-900' : 'bg-[#0b3341] text-slate-200'; ?>">
                                        <?php echo htmlspecialchars($b); ?>
                                    </span>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <div class="p-4 space-y-3">
                            <div class="flex items-start justify-between">
                                <div>
                                    <h3 class="font-semibold"><?php echo htmlspecialchars($c['title']); ?></h3>
                                    <div class="text-xs text-slate-400 mt-1"><?php echo htmlspecialchars($c['level']); ?> • <?php echo htmlspecialchars($c['duration']); ?> • <?php echo $c['lessons']; ?> lessons</div>
                                </div>
                                <div class="text-right">
                                    <div class="text-sm font-semibold"><?php echo htmlspecialchars($c['price']); ?></div>
                                    <div class="text-xs text-slate-400">one-time</div>
                                </div>
                            </div>

                            <div class="flex items-center gap-3">
                                <div class="w-full bg-slate-800 h-2 rounded-full overflow-hidden">
                                    <div class="h-2 bg-[#39f0b6]" style="width: <?php echo (rand(20,95)); ?>%;"></div>
                                </div>
                                <div class="text-xs text-slate-400 w-12 text-right"><?php echo rand(5,99); ?>%</div>
                            </div>

                            <div class="flex items-center gap-3">
                                <a href="course.php?id=<?php echo $c['id']; ?>" class="text-sm px-3 py-2 bg-transparent border border-slate-700 rounded-md hover:bg-slate-800 focus-ring">View</a>
                                <form method="post" action="enroll.php" class="inline">
                                    <input type="hidden" name="course_id" value="<?php echo $c['id']; ?>" />
                                    <button class="text-sm px-3 py-2 bg-[#39f0b6] rounded-md text-slate-900 font-semibold focus-ring">Enroll</button>
                                </form>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- Curriculum (accordion using details) -->
        <section id="curriculum" class="mt-12 reveal">
            <h2 class="text-2xl font-semibold mb-4">Sample Curriculum (Full-Stack)</h2>
            <div class="grid md:grid-cols-2 gap-4">
                <div class="bg-[#071a2a] rounded-lg p-4 border border-slate-800">
                    <details class="mb-2">
                        <summary class="cursor-pointer py-2 px-3 rounded-md bg-[#061a2a]">Module 1 — HTML & CSS (6 lessons)</summary>
                        <ul class="mt-2 text-sm text-slate-300 space-y-2 pl-4">
                            <li>Semantic HTML</li>
                            <li>Responsive design with Tailwind</li>
                            <li>Accessibility basics</li>
                        </ul>
                    </details>

                    <details class="mb-2">
                        <summary class="cursor-pointer py-2 px-3 rounded-md bg-[#061a2a]">Module 2 — JavaScript (8 lessons)</summary>
                        <ul class="mt-2 text-sm text-slate-300 pl-4 space-y-2">
                            <li>DOM & Events</li>
                            <li>Asynchronous JS & APIs</li>
                            <li>ES6+ features</li>
                        </ul>
                    </details>

                    <details>
                        <summary class="cursor-pointer py-2 px-3 rounded-md bg-[#061a2a]">Module 3 — Backend & DB (10 lessons)</summary>
                        <ul class="mt-2 text-sm text-slate-300 pl-4 space-y-2">
                            <li>PHP fundamentals</li>
                            <li>MySQL & Querying</li>
                            <li>Authentication & Sessions</li>
                        </ul>
                    </details>
                </div>

                <div class="bg-[#071a2a] rounded-lg p-4 border border-slate-800">
                    <h3 class="font-semibold mb-2">What you'll build</h3>
                    <ul class="text-slate-300 list-disc list-inside space-y-2">
                        <li>Portfolio website (responsive)</li>
                        <li>Full-stack blog with admin panel</li>
                        <li>JSON API with authentication</li>
                    </ul>

                    <div class="mt-4">
                        <a href="#courses" class="inline-flex items-center gap-2 bg-[#0ea5a7] px-3 py-2 rounded-md font-semibold text-slate-900 focus-ring">Start learning</a>
                        <a href="#faq" class="ml-3 text-sm text-slate-400 hover:underline">Have questions?</a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Testimonials -->
        <section class="mt-12 reveal">
            <h2 class="text-2xl font-semibold mb-6">What students say</h2>
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <blockquote class="bg-[#071a2a] p-4 rounded-lg border border-slate-800">
                    <p class="text-slate-300">"The hands-on projects helped me land my first developer job within 3 months."</p>
                    <footer class="mt-3 text-xs text-slate-400">— Priya, Frontend Developer</footer>
                </blockquote>

                <blockquote class="bg-[#071a2a] p-4 rounded-lg border border-slate-800">
                    <p class="text-slate-300">"Clear instructors and practical assignments. Highly recommended."</p>
                    <footer class="mt-3 text-xs text-slate-400">— Ahmed, Backend Developer</footer>
                </blockquote>

                <blockquote class="bg-[#071a2a] p-4 rounded-lg border border-slate-800">
                    <p class="text-slate-300">"Great support and code reviews. The certificate added weight to my resume."</p>
                    <footer class="mt-3 text-xs text-slate-400">— Kavita, Full-Stack</footer>
                </blockquote>
            </div>
        </section>

        <!-- FAQ -->
        <section id="faq" class="mt-12 reveal">
            <h2 class="text-2xl font-semibold mb-4">Frequently asked</h2>
            <div class="space-y-3">
                <details class="bg-[#071a2a] p-4 rounded-md border border-slate-800">
                    <summary class="font-medium cursor-pointer">Do I get a certificate?</summary>
                    <div class="mt-2 text-sm text-slate-300">Yes — most courses include a verifiable certificate upon completion.</div>
                </details>

                <details class="bg-[#071a2a] p-4 rounded-md border border-slate-800">
                    <summary class="font-medium cursor-pointer">Are there payment plans?</summary>
                    <div class="mt-2 text-sm text-slate-300">We offer EMI and scholarship options for select courses. Contact support for details.</div>
                </details>

                <details class="bg-[#071a2a] p-4 rounded-md border border-slate-800">
                    <summary class="font-medium cursor-pointer">Can I get mentorship?</summary>
                    <div class="mt-2 text-sm text-slate-300">Yes, paid cohorts include mentor sessions and project reviews.</div>
                </details>
            </div>
        </section>

        <!-- CTA Banner -->
        <section class="mt-12 reveal">
            <div class="bg-gradient-to-r from-[#062033] to-[#071a2a] rounded-2xl p-6 flex flex-col md:flex-row items-center justify-between border border-slate-800">
                <div>
                    <h3 class="text-xl font-semibold">Ready to start?</h3>
                    <p class="text-slate-400">Join thousands of learners — practical courses, lifetime access, active community.</p>
                </div>

                <div class="mt-4 md:mt-0 flex items-center gap-3">
                    <a href="#courses" class="px-4 py-2 bg-[#39f0b6] rounded-md font-semibold text-slate-900 focus-ring">Browse Courses</a>
                    <a href="contact.php" class="px-4 py-2 border border-slate-700 rounded-md text-slate-300">Contact Sales</a>
                </div>
            </div>
        </section>

        <!-- Newsletter -->
        <section class="mt-10 reveal">
            <div class="bg-[#071a2a] rounded-lg p-6 border border-slate-800 flex flex-col md:flex-row items-center justify-between">
                <div>
                    <h4 class="font-semibold">Get updates & discounts</h4>
                    <p class="text-sm text-slate-400">Subscribe to our newsletter for new courses and offers.</p>
                </div>
                <form action="subscribe.php" method="post" class="mt-3 md:mt-0 flex w-full md:w-auto gap-2">
                    <input name="email" type="email" required placeholder="Your email" class="bg-transparent border border-slate-700 px-3 py-2 rounded-md text-slate-200 focus:ring-0 focus:outline-none" />
                    <button class="px-4 py-2 bg-[#39f0b6] text-slate-900 rounded-md font-semibold">Subscribe</button>
                </form>
            </div>
        </section>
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