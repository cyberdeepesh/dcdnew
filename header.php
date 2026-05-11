    <?php
    $current = basename($_SERVER['PHP_SELF']);
    ?>
    <!-- NAV -->
    <header role="banner" class="w-full fixed top-4 left-0 z-40 px-6 md:px-12">
        <a class="sr-only focus:not-sr-only" href="#main">Skip to content</a>

        <div class="max-w-[1200px] mx-auto flex items-center justify-between gap-4">
            <a href="index.php" class="flex items-center gap-3 glass px-3 py-2 rounded-lg hover:scale-[1.02] transition-transform" aria-label="DCD Home">
                <div class="w-10 h-10 rounded-md flex items-center justify-center bg-[#071a2a] border border-[rgba(255,255,255,0.06)]">
                    <span class="font-extrabold text-[#39f0b6] tracking-tight">DCD</span>
                </div>
                <div class="hidden sm:block">
                    <div class="text-sm font-semibold">Deepesh Cyber Developers</div>
                    <div class="text-[11px] text-[var(--muted)] -mt-0.5">Where Technology meets Education</div>
                </div>
            </a>

            <!-- Desktop nav -->
            <nav aria-label="Primary" class="hidden md:flex items-center gap-6 ml-6">
                <a class="text-sm <?php echo $current==='index.php' ? 'text-white font-semibold' : 'text-[var(--muted)]'; ?> hover:text-white transition" href="index.php">Home</a>
                <a class="text-sm <?php echo $current==='about.php' ? 'text-white font-semibold' : 'text-[var(--muted)]'; ?> hover:text-white transition" href="about.php">About</a>
                <a class="text-sm <?php echo $current==='courses.php' ? 'text-white font-semibold' : 'text-[var(--muted)]'; ?> hover:text-white transition" href="courses.php">Courses</a>
                <a class="text-sm <?php echo $current==='branch.php' ? 'text-white font-semibold' : 'text-[var(--muted)]'; ?> hover:text-white transition" href="branch.php">Franchise</a>
                <a class="text-sm <?php echo $current==='dcdsc.php' ? 'text-white font-semibold' : 'text-[var(--muted)]'; ?> hover:text-white transition" href="dcdsc.php">Student Ambassador Program</a>
            </nav>

            <div class="flex items-center gap-3">
                <a href="#courses" class="hidden md:inline-block bg-[#071a2a] border border-[rgba(255,255,255,0.06)] text-sm px-4 py-2 rounded-md hover:scale-[1.03] transition focus-ring">Explore Courses</a>
                <a href="#franchise" class="hidden md:inline-block text-[#041225] bg-[var(--accent)] px-4 py-2 rounded-md font-semibold hover:brightness-95 transition focus-ring">Get a Franchise</a>

                <!-- mobile menu button -->
                <button id="menuBtn" aria-expanded="false" aria-controls="mobileMenu" aria-label="Open mobile menu" class="md:hidden p-2 rounded-md glass focus-ring">
                    <svg width="22" height="16" viewBox="0 0 24 18" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <path d="M2 3H22M2 9H22M2 15H22" stroke="rgba(255,255,255,0.9)" stroke-width="1.6" stroke-linecap="round"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- mobile menu -->
        <nav id="mobileMenu" class="mt-3 md:hidden max-w-[1100px] mx-auto overflow-hidden rounded-xl glass px-4 py-3 hidden" aria-label="Mobile Primary">
            <div class="flex flex-col gap-2">
                <a href="index.php" class="py-2 px-3 rounded hover:bg-white/3 <?php echo $current==='index.php' ? 'bg-white/5 font-semibold' : ''; ?>">Home</a>
                <a href="about.php" class="py-2 px-3 rounded hover:bg-white/3 <?php echo $current==='about.php' ? 'bg-white/5 font-semibold' : ''; ?>">About</a>
                <a href="courses.php" class="py-2 px-3 rounded hover:bg-white/3 <?php echo $current==='courses.php' ? 'bg-white/5 font-semibold' : ''; ?>">Courses</a>
                <a href="branch.php" class="py-2 px-3 rounded hover:bg-white/3 <?php echo $current==='branch.php' ? 'bg-white/5 font-semibold' : ''; ?>">Franchise</a>
                <a href="dcdsc.php" class="py-2 px-3 rounded hover:bg-white/3 <?php echo $current==='dcdsc.php' ? 'bg-white/5 font-semibold' : ''; ?>">Student Ambassador Program</a>
                <div class="flex gap-2 mt-2">
                    <a href="#courses" class="flex-1 text-center py-2 rounded bg-[#071a2a]">Explore Courses</a>
                    <a href="#franchise" class="flex-1 text-center py-2 rounded bg-[var(--accent)] text-[#041225] font-semibold">Get a Franchise</a>
                </div>
            </div>
        </nav>
    </header>

    <script>
    (function(){
        const btn = document.getElementById('menuBtn');
        const menu = document.getElementById('mobileMenu');

        if (!btn || !menu) return;

        // toggle visibility and aria-expanded
        function toggleMenu(open) {
            const isOpen = typeof open === 'boolean' ? open : menu.classList.contains('hidden') ? true : false;
            if (isOpen) {
                menu.classList.remove('hidden');
                btn.setAttribute('aria-expanded', 'true');
                btn.setAttribute('aria-label', 'Close mobile menu');
            } else {
                menu.classList.add('hidden');
                btn.setAttribute('aria-expanded', 'false');
                btn.setAttribute('aria-label', 'Open mobile menu');
            }
        }

        btn.addEventListener('click', () => toggleMenu());

        // close on Escape
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') toggleMenu(false);
        });

        // close when clicking outside (mobile)
        document.addEventListener('click', (e) => {
            if (window.innerWidth >= 768) return;
            if (!menu.contains(e.target) && !btn.contains(e.target)) toggleMenu(false);
        });
    })();
    </script>