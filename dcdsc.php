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
    // Simple server-side handling for the application form
    $errors = [];
    $success = null;
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ambassador_apply'])) {
        $name = trim($_POST['name'] ?? '');
        $email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
        $university = trim($_POST['university'] ?? '');
        $year = trim($_POST['year'] ?? '');
        $motivation = trim($_POST['motivation'] ?? '');

        if ($name === '') $errors[] = 'Full name is required.';
        if (!$email) $errors[] = 'A valid email is required.';
        if ($university === '') $errors[] = 'University / Institution is required.';
        if ($motivation === '') $errors[] = 'Tell us why you want to be an ambassador.';

        if (empty($errors)) {
            // NOTE: Replace this with real persistence (DB / CRM / email) in production.
            $success = 'Thanks, ' . htmlspecialchars($name) . '! Your application has been received. We will contact you at ' . htmlspecialchars($email) . '.';
        }
    }
    ?>

    <!-- Hero / Introduction -->
    <section class="grid lg:grid-cols-2 gap-10 items-center reveal" aria-labelledby="ambassador-hero">
      <div>
        <h1 id="ambassador-hero" class="text-4xl lg:text-5xl font-extrabold leading-tight text-white">
          Student Ambassador Program
        </h1>
        <p class="mt-4 text-slate-300 max-w-xl">
          Join Deepesh Cyber Developers as a Student Ambassador — lead campus initiatives, build real projects,
          get mentored by industry engineers and earn exclusive rewards. Represent DCD at your university and grow
          your portfolio and network.
        </p>

        <div class="mt-6 flex flex-wrap gap-3">
          <a href="#apply" class="inline-flex items-center gap-2 px-5 py-3 bg-[#39f0b6] text-slate-900 rounded-md font-semibold shadow hover:opacity-95 focus-ring">
            Apply now
          </a>
          <a href="#roadmap" class="inline-flex items-center gap-2 px-4 py-3 border border-slate-700 rounded-md text-slate-200 hover:bg-slate-800/40 focus-ring">
            View roadmap
          </a>
        </div>

        <ul class="mt-8 grid grid-cols-2 gap-4 text-sm">
          <li class="flex items-start gap-3">
            <svg class="w-6 h-6 text-[#39f0b6]" viewBox="0 0 24 24" fill="none"><path stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" d="M5 12l4 4L19 6"/></svg>
            <div>
              <div class="font-semibold text-slate-100">Hands-on Projects</div>
              <div class="text-slate-400">Build real products with mentors</div>
            </div>
          </li>
          <li class="flex items-start gap-3">
            <svg class="w-6 h-6 text-[#39f0b6]" viewBox="0 0 24 24" fill="none"><path stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" d="M12 20v-6"/></svg>
            <div>
              <div class="font-semibold text-slate-100">Career Growth</div>
              <div class="text-slate-400">Networking, internships & certifications</div>
            </div>
          </li>
        </ul>
      </div>

      <div class="hero-slab glass p-6 rounded-xl relative overflow-hidden transform transition-all hover:scale-[1.01]" aria-hidden="true">
        <div class="absolute -right-10 -top-10 opacity-10">
          <svg width="220" height="220" viewBox="0 0 24 24" class="stroke-animate"><path d="M2 12h20" stroke="#39f0b6" stroke-width="1.2" stroke-linecap="round"/></svg>
        </div>

        <div class="grid grid-cols-2 gap-4">
          <div class="p-4 bg-gradient-to-br from-white/3 to-white/2 rounded-lg">
            <div class="text-xs text-slate-300">Duration</div>
            <div class="text-2xl font-bold mt-2">6 months</div>
          </div>
          <div class="p-4 bg-gradient-to-br from-white/3 to-white/2 rounded-lg">
            <div class="text-xs text-slate-300">Spots per cohort</div>
            <div class="text-2xl font-bold mt-2">25</div>
          </div>
          <div class="p-4 bg-gradient-to-br from-white/3 to-white/2 rounded-lg">
            <div class="text-xs text-slate-300">Mentorship</div>
            <div class="text-2xl font-bold mt-2">1:5</div>
          </div>
          <div class="p-4 bg-gradient-to-br from-white/3 to-white/2 rounded-lg">
            <div class="text-xs text-slate-300">Perks</div>
            <div class="text-2xl font-bold mt-2">Stipend & Swag</div>
          </div>
        </div>

        <div class="mt-6 text-slate-300">
          <p class="text-sm">We look for curious, collaborative students who want to build community on campus while developing production-grade skills.</p>
        </div>
      </div>
    </section>

    <!-- Program Highlights -->
    <section class="grid lg:grid-cols-3 gap-6 reveal" aria-labelledby="highlights">
      <div class="col-span-2">
        <h2 id="highlights" class="text-2xl font-bold">What you'll gain</h2>
        <p class="mt-2 text-slate-400 max-w-2xl">A combination of technical mentorship, soft-skill development, and community leadership. Examples below explain what success looks like.</p>

        <div class="mt-6 grid sm:grid-cols-2 gap-4">
          <div class="glass p-5 rounded-lg">
            <h3 class="font-semibold text-white">Technical Roadmap</h3>
            <p class="text-slate-300 mt-2 text-sm">Weekly hands-on workshops (web, security, infra), monthly hackdays and capstone projects reviewed by engineers.</p>
          </div>
          <div class="glass p-5 rounded-lg">
            <h3 class="font-semibold text-white">Leadership & Community</h3>
            <p class="text-slate-300 mt-2 text-sm">Run events, mentor juniors, build an active campus chapter and represent DCD in regional events.</p>
          </div>
          <div class="glass p-5 rounded-lg">
            <h3 class="font-semibold text-white">Career Growth</h3>
            <p class="text-slate-300 mt-2 text-sm">Interview prep, portfolio reviews, internship referrals and certificates on completion.</p>
          </div>
          <div class="glass p-5 rounded-lg">
            <h3 class="font-semibold text-white">Networking</h3>
            <p class="text-slate-300 mt-2 text-sm">Meet engineers, alumni and hiring partners via exclusive meetups and demo days.</p>
          </div>
        </div>
      </div>

      <aside class="glass p-5 rounded-lg">
        <h4 class="font-semibold text-white">Commitment</h4>
        <ul class="mt-3 text-sm text-slate-300 space-y-2">
          <li>4–6 hours / week</li>
          <li>At least one campus event per semester</li>
          <li>Active Slack & project participation</li>
        </ul>
        <div class="mt-4">
          <a href="#apply" class="inline-block px-4 py-2 bg-transparent border border-slate-600 rounded text-slate-200 focus-ring hover:bg-slate-800/50">Start application</a>
        </div>
      </aside>
    </section>

    <!-- Roadmap / Timeline -->
    <section id="roadmap" class="reveal">
      <h2 class="text-2xl font-bold">Roadmap</h2>
      <p class="text-slate-400 mt-2 max-w-3xl">Structured phases to take you from onboarding to project leadership. Each phase contains learning outcomes and deliverables.</p>

      <ol class="mt-6 space-y-6">
        <li class="flex gap-4 items-start">
          <div class="flex-shrink-0 mt-1">
            <div class="w-10 h-10 rounded-full bg-[#39f0b6] text-[#012020] flex items-center justify-center font-semibold">1</div>
          </div>
          <div>
            <div class="font-semibold text-white">Recruitment & Selection — Weeks 0–2</div>
            <div class="text-slate-300 text-sm mt-1">Applications reviewed, online interviews and final selection. Expect a short challenge and a conversation with a mentor.</div>
            <div class="text-xs text-slate-500 mt-2">Deliverable: Short campus plan + intros.</div>
          </div>
        </li>

        <li class="flex gap-4 items-start">
          <div class="flex-shrink-0 mt-1">
            <div class="w-10 h-10 rounded-full bg-slate-700 text-slate-200 flex items-center justify-center">2</div>
          </div>
          <div>
            <div class="font-semibold text-white">Onboarding & Training — Weeks 3–6</div>
            <div class="text-slate-300 text-sm mt-1">Bootcamp style sessions on core tools (Git, CI, basic infra), security fundamentals and community organizing.</div>
            <div class="text-xs text-slate-500 mt-2">Deliverable: Complete onboarding tasks & first small project.</div>
          </div>
        </li>

        <li class="flex gap-4 items-start">
          <div class="flex-shrink-0 mt-1">
            <div class="w-10 h-10 rounded-full bg-slate-700 text-slate-200 flex items-center justify-center">3</div>
          </div>
          <div>
            <div class="font-semibold text-white">Projects & Events — Months 2–4</div>
            <div class="text-slate-300 text-sm mt-1">Lead campus events, coordinate workshops, and work on a capstone project with a mentor.</div>
            <div class="text-xs text-slate-500 mt-2">Deliverable: Demo, blog post and community report.</div>
          </div>
        </li>

        <li class="flex gap-4 items-start">
          <div class="flex-shrink-0 mt-1">
            <div class="w-10 h-10 rounded-full bg-slate-700 text-slate-200 flex items-center justify-center">4</div>
          </div>
          <div>
            <div class="font-semibold text-white">Showcase & Graduation — Months 5–6</div>
            <div class="text-slate-300 text-sm mt-1">Present final projects at demo day, receive certification, and get guidance for next steps (internships / full-time).</div>
            <div class="text-xs text-slate-500 mt-2">Deliverable: Final demo + certificate.</div>
          </div>
        </li>
      </ol>
    </section>

    <!-- Benefits & Opportunities -->
    <section class="reveal">
      <h2 class="text-2xl font-bold">Benefits & Opportunities</h2>

      <div class="mt-4 grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="glass p-4 rounded">
          <div class="text-sm text-slate-300">Mentorship</div>
          <div class="mt-2 font-semibold text-white">1:5 mentor ratio</div>
        </div>
        <div class="glass p-4 rounded">
          <div class="text-sm text-slate-300">Stipend</div>
          <div class="mt-2 font-semibold text-white">Monthly stipend & performance bonuses</div>
        </div>
        <div class="glass p-4 rounded">
          <div class="text-sm text-slate-300">Swag & Discounts</div>
          <div class="mt-2 font-semibold text-white">Swag kit & partner discounts</div>
        </div>
        <div class="glass p-4 rounded">
          <div class="text-sm text-slate-300">Job Pipeline</div>
          <div class="mt-2 font-semibold text-white">Referrals for internships & roles</div>
        </div>
      </div>
    </section>

    <!-- Apply Form & Steps -->
    <section id="apply" class="mt-6 grid lg:grid-cols-2 gap-8 reveal">
      <div>
        <h2 class="text-2xl font-bold">How to apply</h2>
        <p class="mt-2 text-slate-400">Follow these simple steps to complete your application. Shortlisting happens within two weeks of submission.</p>

        <ol class="mt-4 space-y-3 text-slate-300">
          <li><span class="font-semibold">1.</span> Fill out the form with your details and a short motivation.</li>
          <li><span class="font-semibold">2.</span> Complete the quick coding/experience challenge if requested.</li>
          <li><span class="font-semibold">3.</span> Interview with our team (virtual).</li>
          <li><span class="font-semibold">4.</span> If selected — onboarding and start your ambassador journey.</li>
        </ol>

        <?php if ($success): ?>
          <div class="mt-6 p-4 rounded-lg bg-green-900/60 border border-green-700 text-green-200">
            <?php echo $success; ?>
          </div>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
          <div class="mt-6 p-4 rounded-lg bg-red-900/60 border border-red-700 text-red-200">
            <ul class="list-disc pl-5">
              <?php foreach ($errors as $err): ?>
                <li><?php echo htmlspecialchars($err); ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>
      </div>

      <div>
        <form method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>#apply" class="space-y-4 glass p-6 rounded-lg" novalidate>
          <input type="hidden" name="ambassador_apply" value="1">
          <div>
            <label class="text-sm text-slate-300">Full name</label>
            <input name="name" required class="mt-1 w-full bg-transparent border border-slate-700 rounded px-3 py-2 focus-ring" value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
          </div>
          <div>
            <label class="text-sm text-slate-300">Email</label>
            <input name="email" type="email" required class="mt-1 w-full bg-transparent border border-slate-700 rounded px-3 py-2 focus-ring" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
          </div>
          <div>
            <label class="text-sm text-slate-300">University / Institution</label>
            <input name="university" required class="mt-1 w-full bg-transparent border border-slate-700 rounded px-3 py-2 focus-ring" value="<?php echo isset($_POST['university']) ? htmlspecialchars($_POST['university']) : ''; ?>">
          </div>
          <div>
            <label class="text-sm text-slate-300">Year / Program</label>
            <input name="year" class="mt-1 w-full bg-transparent border border-slate-700 rounded px-3 py-2 focus-ring" value="<?php echo isset($_POST['year']) ? htmlspecialchars($_POST['year']) : ''; ?>">
          </div>
          <div>
            <label class="text-sm text-slate-300">Why do you want to be a DCD Ambassador?</label>
            <textarea name="motivation" rows="4" required class="mt-1 w-full bg-transparent border border-slate-700 rounded px-3 py-2 focus-ring"><?php echo isset($_POST['motivation']) ? htmlspecialchars($_POST['motivation']) : ''; ?></textarea>
          </div>

          <div class="flex items-center justify-between gap-3">
            <button type="submit" class="px-4 py-2 bg-[#39f0b6] text-slate-900 rounded font-semibold hover:opacity-95 focus-ring">Submit application</button>
            <a href="mailto:ambassadors@dcd.example" class="text-sm text-slate-300 hover:underline">Questions? Email us</a>
          </div>
        </form>
      </div>
    </section>

    <!-- FAQ -->
    <section class="mt-8 reveal">
      <h2 class="text-2xl font-bold">FAQ</h2>

      <div class="mt-4 space-y-3">
        <details class="glass p-4 rounded" open>
          <summary class="font-semibold text-white cursor-pointer">Who can apply?</summary>
          <div class="mt-2 text-slate-300 text-sm">Undergraduate and postgraduate students who are currently enrolled in a recognized university and have interest in tech communities and development.</div>
        </details>

        <details class="glass p-4 rounded">
          <summary class="font-semibold text-white cursor-pointer">Is there any cost?</summary>
          <div class="mt-2 text-slate-300 text-sm">No. Participation is free. Selected ambassadors may receive a stipend and other perks depending on performance and region.</div>
        </details>

        <details class="glass p-4 rounded">
          <summary class="font-semibold text-white cursor-pointer">What is expected weekly?</summary>
          <div class="mt-2 text-slate-300 text-sm">Regular participation in the Slack/Discord, hosting at least one campus activity per term, and contributing to project deliverables.</div>
        </details>
      </div>
    </section>

    <!-- CTA -->
    <section class="mt-10 reveal">
      <div class="glass p-6 rounded-lg flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
          <h3 class="text-lg font-bold">Ready to lead on campus?</h3>
          <p class="text-slate-300 mt-1">Apply now and shape the DCD community at your university.</p>
        </div>
        <div class="flex gap-3">
          <a href="#apply" class="px-4 py-2 bg-[#39f0b6] text-slate-900 rounded font-semibold focus-ring">Apply</a>
          <a href="#roadmap" class="px-4 py-2 border border-slate-700 rounded text-slate-200 focus-ring">See roadmap</a>
        </div>
      </div>
    </section>

    <!-- Small enhancements script -->
    <script>
      // Smooth scroll for internal anchors
      document.querySelectorAll('a[href^="#"]').forEach(a => {
        a.addEventListener('click', (e) => {
          const target = document.querySelector(a.getAttribute('href'));
          if (target) {
            e.preventDefault();
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
          }
        });
      });

      // Accessible details polyfill fallback for older browsers
      document.querySelectorAll('details').forEach(d => {
        const summary = d.querySelector('summary');
        summary.addEventListener('keydown', (ev) => {
          if (ev.key === 'Enter' || ev.key === ' ') {
            ev.preventDefault();
            d.open = !d.open;
          }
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