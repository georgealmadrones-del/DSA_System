<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduCore Student Records</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        crimsonBase: '#1C090D',
                        crimsonCard: '#2D0E15',
                        crimsonRaised: '#3E141E',
                        crimsonLine: '#5E202F',
                        spruce: '#16A34A',
                        spruceSoft: '#86EFAC',
                        tinsel: '#FBBF24',
                        creamSnow: '#FFF8F3',
                    }
                }
            }
        };
    </script>
</head>
<body class="bg-crimsonBase text-creamSnow font-sans antialiased selection:bg-tinsel/30 selection:text-creamSnow overflow-x-hidden relative">
    <!-- Subtle Crimson & Warm Tinsel Radial Glow -->
    <div class="pointer-events-none fixed inset-0 bg-[radial-gradient(ellipse_at_top,_rgba(22,163,74,0.16),_transparent_62%),radial-gradient(ellipse_at_bottom,_rgba(251,191,36,0.11),_transparent_60%)] z-0"></div>

    <!-- Full-Page Crystalline Snowflakes & Warm Bokeh -->
    <canvas id="pageSnowflakes" class="pointer-events-none fixed inset-0 w-full h-full z-30"></canvas>

    <!-- Subtle Holiday Snowdrift along Viewport Bottom -->
    <div class="pointer-events-none fixed inset-x-0 bottom-0 h-14 z-20 overflow-hidden">
        <svg class="w-full h-full" viewBox="0 0 1440 80" preserveAspectRatio="none" fill="none">
            <path d="M0 42C240 16 480 62 760 36C1020 12 1240 54 1440 28V80H0V42Z" fill="#3E141E" fill-opacity="0.65" />
            <path d="M0 56C320 38 620 70 960 48C1180 34 1330 62 1440 50V80H0V56Z" fill="#FFF8F3" fill-opacity="0.14" />
        </svg>
    </div>

    <!-- Top Bar -->
    <header class="sticky top-0 z-40 relative w-full bg-crimsonBase/90 backdrop-blur-md border-b border-crimsonLine h-20 flex items-center justify-between px-4 sm:px-6 md:px-10 shadow-lg shadow-black/35">
        <!-- Sagging Fairy Lights Garland along Header Bottom Edge -->
        <svg class="pointer-events-none absolute inset-x-0 -bottom-4 w-full h-8 z-30 overflow-visible" viewBox="0 0 1440 32" preserveAspectRatio="none" fill="none">
            <path d="M0 3C85 21 155 1 245 20C330 34 405 3 505 22C595 31 670 2 775 24C870 32 955 1 1055 21C1145 33 1225 5 1320 19C1375 26 1410 9 1440 4" stroke="#4ADE80" stroke-width="1.25" stroke-opacity="0.6" />
            <path d="M475 18C515 31 555 29 590 16" stroke="#4ADE80" stroke-width="1" stroke-dasharray="2 2" stroke-opacity="0.45" />
            <path d="M995 16C1035 31 1075 28 1110 14" stroke="#4ADE80" stroke-width="1" stroke-opacity="0.45" />
            <circle cx="118" cy="15" r="3" fill="#FBBF24" />
            <circle cx="118" cy="15" r="6.8" fill="#FBBF24" fill-opacity="0.24" />
            <circle cx="245" cy="20" r="3.4" fill="#FFF8F3" />
            <circle cx="245" cy="20" r="7.5" fill="#FBBF24" fill-opacity="0.25" />
            <circle cx="352" cy="19" r="2.8" fill="#4ADE80" />
            <circle cx="352" cy="19" r="6.2" fill="#4ADE80" fill-opacity="0.25" />
            <circle cx="505" cy="22" r="3.5" fill="#FBBF24" />
            <circle cx="505" cy="22" r="8" fill="#FBBF24" fill-opacity="0.28" />
            <circle cx="628" cy="15" r="3" fill="#FFF8F3" />
            <circle cx="628" cy="15" r="6.5" fill="#FBBF24" fill-opacity="0.22" />
            <circle cx="775" cy="24" r="3.6" fill="#FBBF24" />
            <circle cx="775" cy="24" r="8.2" fill="#FBBF24" fill-opacity="0.28" />
            <circle cx="912" cy="15" r="2.9" fill="#FFF8F3" />
            <circle cx="912" cy="15" r="6.5" fill="#FBBF24" fill-opacity="0.24" />
            <circle cx="1055" cy="21" r="3.4" fill="#FBBF24" />
            <circle cx="1055" cy="21" r="7.5" fill="#FBBF24" fill-opacity="0.26" />
            <circle cx="1185" cy="16" r="3" fill="#4ADE80" />
            <circle cx="1185" cy="16" r="6.5" fill="#4ADE80" fill-opacity="0.25" />
            <circle cx="1320" cy="19" r="3.3" fill="#FFF8F3" />
            <circle cx="1320" cy="19" r="7.5" fill="#FBBF24" fill-opacity="0.25" />
        </svg>

        <a href="#" class="flex items-center space-x-3 group min-w-0">
            <div class="w-9 h-9 rounded-xl bg-crimsonCard border border-spruce/60 flex items-center justify-center text-tinsel shadow-sm group-hover:border-tinsel/80 transition shrink-0">
                <div class="grid grid-cols-2 gap-0.5">
                    <span class="w-1.5 h-1.5 bg-tinsel rounded-full"></span>
                    <span class="w-1.5 h-1.5 bg-spruceSoft rounded-full"></span>
                    <span class="w-1.5 h-1.5 bg-spruceSoft rounded-full"></span>
                    <span class="w-1.5 h-1.5 bg-tinsel rounded-full"></span>
                </div>
            </div>
            <div class="flex flex-col min-w-0">
                <span class="font-extrabold text-base tracking-tight text-white leading-none truncate">EduCore <span class="text-tinsel">SaaS</span></span>
                <span class="text-[10px] font-medium text-rose-100/75 tracking-wide mt-0.5 truncate">Holiday Edition &bull; Student Records</span>
            </div>
        </a>

        <nav class="hidden md:flex items-center space-x-1 bg-crimsonCard/85 p-1 rounded-2xl border border-crimsonLine/90 text-xs font-semibold text-rose-100/85">
            <a href="#features" class="px-3.5 py-1.5 rounded-xl hover:text-tinsel hover:bg-crimsonBase/75 transition">Features</a>
            <a href="#pricing" class="px-3.5 py-1.5 rounded-xl hover:text-tinsel hover:bg-crimsonBase/75 transition">Pricing</a>
            <a href="#faq" class="px-3.5 py-1.5 rounded-xl hover:text-tinsel hover:bg-crimsonBase/75 transition">FAQ</a>
        </nav>

        <!-- Excluded Zone: Keep Log in and Get started clean without snowflakes -->
        <div id="authActionZone" class="relative z-50 flex items-center space-x-2 sm:space-x-2.5 md:space-x-3 px-1.5 sm:px-2 py-1 rounded-2xl shrink-0">
            <a href="{{ route('login') }}" class="px-3 sm:px-4 py-2 text-xs text-creamSnow hover:text-tinsel hover:bg-crimsonCard font-bold rounded-xl transition whitespace-nowrap">Log in</a>
            <a href="{{ route('register') }}" class="px-3.5 sm:px-5 py-2.5 bg-tinsel text-crimsonBase text-xs font-extrabold rounded-xl shadow-md shadow-tinsel/20 hover:bg-creamSnow transition transform hover:-translate-y-0.5 whitespace-nowrap">Get started &rarr;</a>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="relative z-10 max-w-5xl mx-auto px-4 sm:px-6 pt-14 sm:pt-20 pb-12 sm:pb-14 text-center space-y-6 sm:space-y-8">
        <div class="inline-flex items-center space-x-2.5 px-4 py-1.5 bg-crimsonCard/95 border border-crimsonLine rounded-full shadow-md text-xs font-semibold text-creamSnow">
            <span class="text-tinsel text-sm leading-none">&#10022;</span>
            <span>Christmas Term &bull; Built for registrars and faculty</span>
            <span class="w-1.5 h-1.5 rounded-full bg-spruceSoft"></span>
        </div>

        <div class="space-y-4">
            <h1 class="text-3xl sm:text-5xl md:text-6xl font-extrabold text-white tracking-tight leading-tight">
                <span>Organized student </span>
                <span class="relative inline-block">
                    <!-- Winter Hat positioned on the right side over "records." -->
                    <svg class="w-9 h-9 sm:w-10 sm:h-10 md:w-12 md:h-12 absolute -top-6 sm:-top-7 -right-3 sm:-right-4 rotate-12 pointer-events-none drop-shadow" viewBox="0 0 48 48" fill="none">
                        <path d="M9 32C11 17 20 7 35 6C29 13 28 21 31 32H9Z" fill="#15803D" stroke="#86EFAC" stroke-width="1.2" />
                        <path d="M24 14C27.5 14.5 29.5 16 31 18.5" stroke="#FBBF24" stroke-width="2.2" stroke-linecap="round" />
                        <path d="M35 6C40 7 43 11 44 15.5" stroke="#86EFAC" stroke-width="3.5" stroke-linecap="round" />
                        <circle cx="44.5" cy="16" r="4" fill="#FBBF24" stroke="#FFF8F3" stroke-width="1.2" />
                        <rect x="6.5" y="31" width="27" height="7" rx="3.5" fill="#FFF8F3" stroke="#E2E8F0" stroke-width="1.2" />
                    </svg>
                    <span>records.</span>
                </span>
                <br>
                <span class="text-tinsel">Clearer grading at a glance.</span>
            </h1>

            <div>
                <span class="text-[11px] sm:text-xs md:text-sm font-bold text-spruceSoft tracking-widest uppercase bg-crimsonCard/95 border border-crimsonLine inline-flex items-center space-x-2 px-4 py-1.5 rounded-full shadow-sm">
                    <span class="w-1.5 h-1.5 rounded-full bg-tinsel"></span>
                    <span>CREATED BY GROUP 1</span>
                </span>
            </div>
        </div>

        <div class="space-y-2">
            <p class="text-sm md:text-base text-rose-100/85 max-w-2xl mx-auto leading-relaxed">
                A straightforward place to look up students, check GPA averages, and keep department lists from getting messy.
            </p>
            <p class="text-[11px] text-tinsel/90 tracking-wider font-medium inline-flex items-center space-x-1.5">
                <span>&#10023;</span>
                <span>Merry Christmas &mdash; wishing you a calm &amp; bright holiday season.</span>
            </p>
        </div>

        <div class="flex flex-col sm:flex-row items-center justify-center gap-3 sm:gap-4 pt-2">
            <a href="{{ route('register') }}" class="w-full sm:w-auto px-8 py-3.5 sm:py-4 bg-tinsel text-crimsonBase text-xs font-extrabold rounded-2xl shadow-lg shadow-tinsel/20 hover:bg-creamSnow transition transform hover:-translate-y-0.5 flex items-center justify-center space-x-2">
                <span>Create a workspace</span>
                <span>&rarr;</span>
            </a>
            <a href="#showcase" class="w-full sm:w-auto px-8 py-3.5 sm:py-4 bg-crimsonCard/95 text-white border border-crimsonLine text-xs font-bold rounded-2xl shadow-sm hover:border-spruce hover:bg-crimsonRaised/80 transition">
                See live preview
            </a>
        </div>

        <!-- Subtle Holiday Feature Strip -->
        <div class="pt-3 flex flex-wrap items-center justify-center gap-x-6 gap-y-2 text-[11px] font-medium text-rose-100/85">
            <span class="inline-flex items-center space-x-1.5">
                <span class="text-tinsel">&#10022;</span>
                <span>Prefix-locked Student IDs</span>
            </span>
            <span class="inline-flex items-center space-x-1.5">
                <span class="text-spruceSoft">&#10022;</span>
                <span>3.00, 4.00, and 5.00 GPA scales</span>
            </span>
            <span class="inline-flex items-center space-x-1.5">
                <span class="text-tinsel">&#10022;</span>
                <span>One-click CSV export</span>
            </span>
        </div>
    </section>

    <!-- Live Database Showcase -->
    <section id="showcase" class="relative z-10 max-w-6xl mx-auto px-4 sm:px-6 pb-20 sm:pb-24">
        <div class="bg-gradient-to-b from-crimsonCard/95 to-crimsonBase/95 border border-crimsonLine rounded-3xl shadow-2xl shadow-black/45 overflow-hidden">
            <div class="px-4 sm:px-6 py-4 bg-crimsonBase/80 border-b border-crimsonLine flex flex-wrap items-center justify-between gap-3 sm:gap-4">
                <div class="flex items-center space-x-2 min-w-0">
                    <div class="flex items-center space-x-1.5 mr-1 shrink-0">
                        <span class="w-2.5 h-2.5 rounded-full bg-spruce"></span>
                        <span class="w-2.5 h-2.5 rounded-full bg-crimsonLine"></span>
                        <span class="w-2.5 h-2.5 rounded-full bg-tinsel"></span>
                    </div>
                    <span class="text-[11px] sm:text-xs font-mono text-rose-100/85 bg-crimsonCard/90 px-3 py-1 rounded-lg border border-crimsonLine/80 truncate">educore.app/workspace/dashboard</span>
                    <span class="hidden sm:inline-flex items-center space-x-1.5 text-[10px] text-spruceSoft bg-crimsonCard/90 border border-spruce/40 px-2.5 py-1 rounded-full font-semibold shrink-0">
                        <span>&#10052;</span>
                        <span>Live DB Connected</span>
                    </span>
                </div>

                <div class="flex items-center space-x-1.5 bg-crimsonBase p-1 rounded-xl border border-crimsonLine w-full sm:w-auto justify-center">
                    <button type="button" onclick="switchTab('dashboard')" id="tab-dashboard" class="flex-1 sm:flex-initial px-4 py-1.5 rounded-lg text-xs font-bold bg-tinsel text-crimsonBase shadow-sm transition">Dashboard View</button>
                    <button type="button" onclick="switchTab('directory')" id="tab-directory" class="flex-1 sm:flex-initial px-4 py-1.5 rounded-lg text-xs font-bold text-rose-100/80 hover:text-white transition">Directory Table</button>
                </div>
            </div>

            <div class="p-4 sm:p-6 md:p-8">
                <!-- Tab 1: Live Database Analytics -->
                <div id="content-dashboard" class="space-y-6 transition-all duration-300">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-5">
                        <div class="bg-crimsonBase/85 p-5 rounded-2xl border border-crimsonLine hover:border-spruce/70 transition shadow-sm">
                            <div class="flex items-center justify-between">
                                <p class="text-[10px] font-bold uppercase tracking-wider text-rose-200/70">Enrolled Students</p>
                                <span class="text-[10px] font-mono text-rose-200/70">ROSTER</span>
                            </div>
                            <p class="text-3xl font-extrabold text-white mt-2 tabular-nums">{{ $totalStudents }}</p>
                            <div class="mt-3 pt-3 border-t border-crimsonLine/70 flex items-center justify-between text-[11px]">
                                <span class="text-rose-200/70">Workspace database</span>
                                <span class="text-spruceSoft bg-crimsonCard border border-crimsonLine px-2.5 py-0.5 rounded-md font-bold">Synced</span>
                            </div>
                        </div>

                        <div class="bg-crimsonBase/85 p-5 rounded-2xl border border-crimsonLine hover:border-tinsel/60 transition shadow-sm">
                            <div class="flex items-center justify-between">
                                <p class="text-[10px] font-bold uppercase tracking-wider text-rose-200/70">Cohort GPA Average</p>
                                <span class="text-[10px] font-mono text-tinsel">MEAN</span>
                            </div>
                            <p class="text-3xl font-extrabold text-tinsel mt-2 tabular-nums">{{ number_format((float) $averageGpa, 2) }}</p>
                            <div class="mt-3 pt-3 border-t border-crimsonLine/70 flex items-center justify-between text-[11px]">
                                <span class="text-rose-200/70">Calculated mean</span>
                                <span class="text-creamSnow bg-crimsonCard border border-crimsonLine px-2.5 py-0.5 rounded-md font-bold">Active Scale</span>
                            </div>
                        </div>

                        <div class="bg-crimsonBase/85 p-5 rounded-2xl border border-crimsonLine hover:border-spruce/70 transition shadow-sm">
                            <div class="flex items-center justify-between">
                                <p class="text-[10px] font-bold uppercase tracking-wider text-rose-200/70">Active Courses</p>
                                <span class="text-[10px] font-mono text-rose-200/70">COURSES</span>
                            </div>
                            <p class="text-3xl font-extrabold text-white mt-2 tabular-nums">{{ $activeCoursesCount }}</p>
                            <div class="mt-3 pt-3 border-t border-crimsonLine/70 flex items-center justify-between text-[11px]">
                                <span class="text-rose-200/70">Unique courses</span>
                                <span class="text-spruceSoft bg-crimsonCard border border-crimsonLine px-2.5 py-0.5 rounded-md font-bold">Verified</span>
                            </div>
                        </div>
                    </div>

                    <div class="bg-crimsonBase/85 p-5 rounded-2xl border border-crimsonLine shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="space-y-1">
                            <div class="flex items-center space-x-2">
                                <span class="w-2 h-2 rounded-full bg-spruce"></span>
                                <p class="text-xs font-bold text-white">Workspace Status &bull; Active</p>
                            </div>
                            <p class="text-[11px] text-rose-200/70">Numbers above are pulled straight from your current EduCore database.</p>
                        </div>
                        <span class="px-3.5 py-1.5 bg-crimsonCard border border-spruce/50 text-spruceSoft text-xs font-bold rounded-xl shrink-0 text-center">Live DB Connected</span>
                    </div>
                </div>

                <!-- Tab 2: Live Database Directory Table -->
                <div id="content-directory" class="hidden space-y-4 transition-all duration-300">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <p class="text-xs text-rose-100/80">Student rows from your workspace database.</p>
                        <input
                            type="text"
                            id="previewSearchInput"
                            oninput="filterPreviewStudents()"
                            placeholder="Filter by ID, name, or course..."
                            class="w-full sm:w-72 px-3.5 py-2 bg-crimsonBase/90 border border-crimsonLine rounded-xl text-xs text-white placeholder-rose-200/45 focus:outline-none focus:ring-2 focus:ring-tinsel/40 focus:border-tinsel transition"
                        >
                    </div>

                    <div class="overflow-x-auto bg-crimsonBase/85 rounded-2xl border border-crimsonLine shadow-sm">
                        <div class="min-w-[540px]">
                            <div class="grid grid-cols-12 px-5 py-3.5 bg-crimsonCard border-b border-crimsonLine text-[10px] font-bold text-tinsel uppercase tracking-wider">
                                <span class="col-span-5">Student ID &amp; Name</span>
                                <span class="col-span-3">Course</span>
                                <span class="col-span-2">GPA</span>
                                <span class="col-span-2 text-right">Status</span>
                            </div>
                            <div id="previewStudentList" class="divide-y divide-crimsonLine/60 text-xs">
                                @forelse ($students as $student)
                                    <div class="preview-student-row grid grid-cols-12 px-5 py-3.5 items-center hover:bg-crimsonCard/55 transition" data-filter="{{ strtolower(($student->student_id ?? '') . ' ' . ($student->name ?? '') . ' ' . ($student->course ?? 'BSIT')) }}">
                                        <div class="col-span-5 flex items-center space-x-2.5 min-w-0 pr-2">
                                            <span class="font-mono text-[11px] font-bold text-tinsel bg-crimsonCard border border-crimsonLine px-2 py-0.5 rounded-md shrink-0">{{ $student->student_id }}</span>
                                            <span class="font-bold text-white truncate">{{ $student->name }}</span>
                                        </div>
                                        <span class="col-span-3 text-rose-100/85 font-medium truncate pr-2">{{ $student->course ?? 'BSIT' }}</span>
                                        <span class="col-span-2 font-extrabold text-tinsel tabular-nums">{{ number_format((float) $student->gpa, 2) }}</span>
                                        <div class="col-span-2 text-right">
                                            <span class="inline-flex items-center px-2.5 py-0.5 bg-crimsonCard border border-spruce/50 text-spruceSoft rounded-full font-bold text-[11px]">Active</span>
                                        </div>
                                    </div>
                                @empty
                                    <div class="p-8 text-center text-rose-200/70">No student records yet.</div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="relative z-10 max-w-6xl mx-auto px-4 sm:px-6 py-14 sm:py-16 space-y-10 sm:space-y-12 border-t border-crimsonLine">
        <div class="text-center space-y-3">
            <span class="text-[10px] font-extrabold uppercase tracking-widest text-tinsel">What's Included</span>
            <h2 class="text-2xl md:text-3xl font-extrabold text-white">Less spreadsheet wrangling.</h2>
            <p class="text-xs text-rose-100/80 max-w-xl mx-auto">Practical tools for adding students, checking grades, and keeping rosters in order.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5 sm:gap-6">
            <div class="bg-crimsonCard/90 p-6 rounded-3xl border border-crimsonLine shadow-lg hover:border-tinsel/70 transition space-y-3">
                <div class="flex items-center justify-between">
                    <div class="w-10 h-10 rounded-2xl bg-crimsonBase border border-crimsonLine text-tinsel flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                    </div>
                    <span class="text-[10px] font-mono text-spruceSoft">&#10022; 01</span>
                </div>
                <h3 class="text-sm font-bold text-white">Quick Record Edits</h3>
                <p class="text-xs text-rose-100/80 leading-relaxed">Add new students or fix details right away, with ID prefix rules and GPA checks built in.</p>
            </div>

            <div class="bg-crimsonCard/90 p-6 rounded-3xl border border-crimsonLine shadow-lg hover:border-tinsel/70 transition space-y-3">
                <div class="flex items-center justify-between">
                    <div class="w-10 h-10 rounded-2xl bg-crimsonBase border border-crimsonLine text-spruceSoft flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" /></svg>
                    </div>
                    <span class="text-[10px] font-mono text-spruceSoft">&#10022; 02</span>
                </div>
                <h3 class="text-sm font-bold text-white">GPA &amp; Course Totals</h3>
                <p class="text-xs text-rose-100/80 leading-relaxed">See average GPAs on a 3.00, 4.00, or 5.00 scale and compare numbers across courses at a glance.</p>
            </div>

            <div class="bg-crimsonCard/90 p-6 rounded-3xl border border-crimsonLine shadow-lg hover:border-tinsel/70 transition space-y-3">
                <div class="flex items-center justify-between">
                    <div class="w-10 h-10 rounded-2xl bg-crimsonBase border border-crimsonLine text-tinsel flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                    </div>
                    <span class="text-[10px] font-mono text-spruceSoft">&#10022; 03</span>
                </div>
                <h3 class="text-sm font-bold text-white">Fast Search &amp; CSV Export</h3>
                <p class="text-xs text-rose-100/80 leading-relaxed">Look up anyone by ID, name, or course, and download a CSV whenever you need an offline copy.</p>
            </div>
        </div>
    </section>

    <!-- Pricing Section -->
    <section id="pricing" class="relative z-10 max-w-5xl mx-auto px-4 sm:px-6 py-14 sm:py-16 space-y-10">
        <div class="text-center space-y-3">
            <span class="text-[10px] font-extrabold uppercase tracking-widest text-tinsel">Pricing</span>
            <h2 class="text-2xl md:text-3xl font-extrabold text-white">Clear plans for departments and schools</h2>
            <div class="inline-flex items-center space-x-2 bg-crimsonCard border border-crimsonLine p-1.5 rounded-2xl mt-4">
                <button type="button" onclick="setPricing('monthly')" id="btn-monthly" class="px-4 py-2 rounded-xl text-xs font-extrabold bg-tinsel text-crimsonBase shadow-sm transition">Monthly Billing</button>
                <button type="button" onclick="setPricing('annual')" id="btn-annual" class="px-4 py-2 rounded-xl text-xs font-bold text-rose-100/80 hover:text-white transition">
                    Annual Billing
                    <span class="text-[10px] text-spruceSoft font-bold bg-crimsonBase px-2 py-0.5 rounded-full ml-1">Save 20%</span>
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 sm:gap-8 max-w-3xl mx-auto">
            <div class="bg-crimsonCard/90 p-6 sm:p-8 rounded-3xl border border-crimsonLine shadow-lg space-y-6 flex flex-col justify-between">
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm font-extrabold text-white uppercase tracking-wider">Department Workspace</h3>
                        <span class="text-[10px] text-rose-100/80 bg-crimsonBase border border-crimsonLine px-2.5 py-0.5 rounded-full">Starter</span>
                    </div>
                    <div class="flex items-baseline space-x-1">
                        <span class="text-4xl font-extrabold text-white price-starter tabular-nums">&#8369;0</span>
                        <span class="text-xs text-rose-200/70 billing-cycle">/ month</span>
                    </div>
                    <p class="text-xs text-rose-100/80">Good for a single department or smaller student list.</p>
                    <ul class="space-y-2 pt-2 border-t border-crimsonLine/70 text-xs text-creamSnow">
                        <li class="flex items-center space-x-2"><span class="text-spruceSoft">&#10022;</span><span>Student list &amp; GPA tracking</span></li>
                        <li class="flex items-center space-x-2"><span class="text-spruceSoft">&#10022;</span><span>Custom ID prefix &amp; GPA scale</span></li>
                        <li class="flex items-center space-x-2"><span class="text-spruceSoft">&#10022;</span><span>CSV roster export</span></li>
                    </ul>
                </div>
                <a href="{{ route('register') }}" class="w-full py-3 bg-crimsonBase hover:bg-crimsonRaised text-white border border-crimsonLine rounded-xl text-xs font-bold transition text-center block">Start for free</a>
            </div>

            <div class="bg-crimsonCard p-6 sm:p-8 rounded-3xl border-2 border-tinsel shadow-xl shadow-black/45 space-y-6 flex flex-col justify-between relative overflow-hidden">
                <div class="absolute top-0 right-0 bg-tinsel text-crimsonBase text-[9px] font-extrabold px-3 py-1 rounded-bl-xl uppercase tracking-widest">Most Popular</div>
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm font-extrabold text-white uppercase tracking-wider">Full Institution SaaS</h3>
                        <span class="text-[10px] text-tinsel bg-crimsonBase border border-tinsel/40 px-2.5 py-0.5 rounded-full font-bold">Complete</span>
                    </div>
                    <div class="flex items-baseline space-x-1">
                        <span class="text-4xl font-extrabold text-tinsel price-pro tabular-nums">&#8369;500</span>
                        <span class="text-xs text-rose-200/70 billing-cycle">/ month</span>
                    </div>
                    <p class="text-xs text-rose-100/80">For teams handling multiple courses and larger student lists.</p>
                    <ul class="space-y-2 pt-2 border-t border-crimsonLine/70 text-xs text-creamSnow">
                        <li class="flex items-center space-x-2"><span class="text-tinsel">&#10022;</span><span>Everything in Department Workspace</span></li>
                        <li class="flex items-center space-x-2"><span class="text-tinsel">&#10022;</span><span>Activity &amp; change history</span></li>
                        <li class="flex items-center space-x-2"><span class="text-tinsel">&#10022;</span><span>Multi-course view &amp; bulk updates</span></li>
                    </ul>
                </div>
                <a href="{{ route('register') }}" class="w-full py-3 bg-tinsel hover:bg-creamSnow text-crimsonBase rounded-xl text-xs font-extrabold transition text-center block shadow-sm">Open workspace</a>
            </div>
        </div>
    </section>

    <!-- Interactive FAQ Section -->
    <section id="faq" class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6 py-14 sm:py-16 space-y-8">
        <div class="text-center space-y-2">
            <span class="text-[10px] font-extrabold uppercase tracking-widest text-tinsel">Common Questions</span>
            <h2 class="text-2xl font-extrabold text-white">FAQ</h2>
        </div>

        <div class="space-y-4">
            <div class="bg-crimsonCard/90 rounded-2xl border border-crimsonLine shadow-md overflow-hidden">
                <button type="button" onclick="toggleFaq(1)" class="w-full p-5 text-left flex justify-between items-center gap-4 text-xs font-bold text-white hover:bg-crimsonRaised/50 transition">
                    <span>Does the workspace remember my settings between pages?</span>
                    <span id="icon-1" class="text-lg font-bold text-tinsel transition-transform shrink-0">+</span>
                </button>
                <div id="faq-1" class="hidden p-5 pt-3 text-xs text-rose-100/80 leading-relaxed border-t border-crimsonLine">
                    Yes. Your workspace name and chosen GPA scale stay active as you move between the dashboard, student list, and settings.
                </div>
            </div>

            <div class="bg-crimsonCard/90 rounded-2xl border border-crimsonLine shadow-md overflow-hidden">
                <button type="button" onclick="toggleFaq(2)" class="w-full p-5 text-left flex justify-between items-center gap-4 text-xs font-bold text-white hover:bg-crimsonRaised/50 transition">
                    <span>Can I export student records as a CSV?</span>
                    <span id="icon-2" class="text-lg font-bold text-tinsel transition-transform shrink-0">+</span>
                </button>
                <div id="faq-2" class="hidden p-5 pt-3 text-xs text-rose-100/80 leading-relaxed border-t border-crimsonLine">
                    Yes. You can export your current student records to a CSV file from Settings whenever you need one.
                </div>
            </div>

            <div class="bg-crimsonCard/90 rounded-2xl border border-crimsonLine shadow-md overflow-hidden">
                <button type="button" onclick="toggleFaq(3)" class="w-full p-5 text-left flex justify-between items-center gap-4 text-xs font-bold text-white hover:bg-crimsonRaised/50 transition">
                    <span>Which GPA scales and Student ID prefixes work?</span>
                    <span id="icon-3" class="text-lg font-bold text-tinsel transition-transform shrink-0">+</span>
                </button>
                <div id="faq-3" class="hidden p-5 pt-3 text-xs text-rose-100/80 leading-relaxed border-t border-crimsonLine">
                    You can switch between 3.00, 4.00, and 5.00 GPA scales and set your default Student ID prefix in Settings so new entries follow the same format.
                </div>
            </div>

            <div class="bg-crimsonCard/90 rounded-2xl border border-crimsonLine shadow-md overflow-hidden">
                <button type="button" onclick="toggleFaq(4)" class="w-full p-5 text-left flex justify-between items-center gap-4 text-xs font-bold text-white hover:bg-crimsonRaised/50 transition">
                    <span>Are edits and course updates kept in a log?</span>
                    <span id="icon-4" class="text-lg font-bold text-tinsel transition-transform shrink-0">+</span>
                </button>
                <div id="faq-4" class="hidden p-5 pt-3 text-xs text-rose-100/80 leading-relaxed border-t border-crimsonLine">
                    Yes. When activity logging is turned on, changes to students, courses, sign-ins, and settings show up in Actions.
                </div>
            </div>
        </div>
    </section>

    <!-- Bottom CTA Banner -->
    <section class="relative z-10 max-w-6xl mx-auto px-4 sm:px-6 py-10 sm:py-12">
        <div class="bg-gradient-to-r from-crimsonCard via-crimsonRaised to-crimsonCard text-white rounded-3xl p-6 sm:p-8 md:p-12 flex flex-col md:flex-row items-center justify-between gap-6 shadow-2xl border border-spruce/40 relative overflow-hidden">
            <div class="pointer-events-none absolute -right-14 -top-14 w-56 h-56 rounded-full bg-tinsel/15 blur-2xl"></div>
            <div class="space-y-2 text-center md:text-left relative z-10">
                <p class="text-[10px] font-bold uppercase tracking-widest text-spruceSoft">Christmas Term &bull; Merry Christmas</p>
                <h3 class="text-xl md:text-2xl font-extrabold">Set up your department roster in minutes.</h3>
                <p class="text-xs text-rose-100/80 max-w-md">Keep student records, courses, and GPAs in one place instead of scattered sheets.</p>
            </div>
            <a href="{{ route('register') }}" class="relative z-10 w-full md:w-auto text-center px-8 py-4 bg-tinsel text-crimsonBase text-xs font-extrabold rounded-2xl shadow-md hover:bg-creamSnow transition transform hover:-translate-y-0.5 shrink-0">
                Get started for free
            </a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="relative z-10 max-w-6xl mx-auto px-4 sm:px-6 py-8 border-t border-crimsonLine flex flex-col md:flex-row items-center justify-between text-xs text-rose-200/70 gap-4">
        <div class="flex items-center space-x-2">
            <div class="w-6 h-6 rounded-lg bg-crimsonCard border border-spruce/50 flex items-center justify-center text-tinsel text-[9px] font-bold">EA</div>
            <span class="font-bold text-white">EduCore SaaS</span>
        </div>
        <p>&copy; 2026 EduCore. Made by Group 1 &bull; <span class="text-tinsel/90">Merry Christmas</span></p>
        <div class="flex items-center space-x-6">
            <a href="#features" class="hover:text-tinsel transition">Features</a>
            <a href="#pricing" class="hover:text-tinsel transition">Pricing</a>
            <a href="#faq" class="hover:text-tinsel transition">FAQ</a>
        </div>
    </footer>

    <script>
        function switchTab(tab) {
            const dashContent = document.getElementById('content-dashboard');
            const dirContent = document.getElementById('content-directory');
            const dashBtn = document.getElementById('tab-dashboard');
            const dirBtn = document.getElementById('tab-directory');
            if (tab === 'dashboard') {
                dashContent.classList.remove('hidden');
                dirContent.classList.add('hidden');
                dashBtn.className = 'flex-1 sm:flex-initial px-4 py-1.5 rounded-lg text-xs font-bold bg-tinsel text-crimsonBase shadow-sm transition';
                dirBtn.className = 'flex-1 sm:flex-initial px-4 py-1.5 rounded-lg text-xs font-bold text-rose-100/80 hover:text-white transition';
            } else {
                dirContent.classList.remove('hidden');
                dashContent.classList.add('hidden');
                dirBtn.className = 'flex-1 sm:flex-initial px-4 py-1.5 rounded-lg text-xs font-bold bg-tinsel text-crimsonBase shadow-sm transition';
                dashBtn.className = 'flex-1 sm:flex-initial px-4 py-1.5 rounded-lg text-xs font-bold text-rose-100/80 hover:text-white transition';
            }
        }

        function filterPreviewStudents() {
            const query = String(document.getElementById('previewSearchInput')?.value || '').trim().toLowerCase();
            const rows = document.querySelectorAll('.preview-student-row');
            rows.forEach((row) => {
                const haystack = String(row.getAttribute('data-filter') || '');
                row.classList.toggle('hidden', query !== '' && !haystack.includes(query));
            });
        }

        function setPricing(plan) {
            const monthlyBtn = document.getElementById('btn-monthly');
            const annualBtn = document.getElementById('btn-annual');
            const priceStarter = document.querySelector('.price-starter');
            const pricePro = document.querySelector('.price-pro');
            const cycles = document.querySelectorAll('.billing-cycle');
            if (plan === 'annual') {
                annualBtn.className = 'px-4 py-2 rounded-xl text-xs font-extrabold bg-tinsel text-crimsonBase shadow-sm transition';
                monthlyBtn.className = 'px-4 py-2 rounded-xl text-xs font-bold text-rose-100/80 hover:text-white transition';
                if (priceStarter) priceStarter.innerText = '\u20B10';
                if (pricePro) pricePro.innerText = '\u20B1400';
                cycles.forEach(el => el.innerText = '/ month (billed annually)');
            } else {
                monthlyBtn.className = 'px-4 py-2 rounded-xl text-xs font-extrabold bg-tinsel text-crimsonBase shadow-sm transition';
                annualBtn.className = 'px-4 py-2 rounded-xl text-xs font-bold text-rose-100/80 hover:text-white transition';
                if (priceStarter) priceStarter.innerText = '\u20B10';
                if (pricePro) pricePro.innerText = '\u20B1500';
                cycles.forEach(el => el.innerText = '/ month');
            }
        }

        function toggleFaq(id) {
            const content = document.getElementById(`faq-${id}`);
            const icon = document.getElementById(`icon-${id}`);
            if (!content || !icon) return;
            if (content.classList.contains('hidden')) {
                content.classList.remove('hidden');
                icon.innerText = '-';
            } else {
                content.classList.add('hidden');
                icon.innerText = '+';
            }
        }

        // Full-page crystalline snowflakes & warm bokeh glints that skip #authActionZone
        (function initPageSnowflakes() {
            const canvas = document.getElementById('pageSnowflakes');
            const excludedEl = document.getElementById('authActionZone');
            if (!canvas) return;
            const ctx = canvas.getContext('2d');
            let width = 0;
            let height = 0;

            const flakes = Array.from({ length: 50 }, (_, idx) => ({
                x: Math.random() * 1600,
                y: Math.random() * 1000,
                size: 4.5 + Math.random() * 6.5,
                vy: 0.45 + Math.random() * 0.75,
                vx: -0.35 + Math.random() * 0.7,
                angle: Math.random() * Math.PI * 2,
                spin: (-0.012 + Math.random() * 0.024),
                alpha: 0.5 + Math.random() * 0.4,
                isWarmGlint: idx % 7 === 0
            }));

            function resize() {
                width = canvas.width = window.innerWidth;
                height = canvas.height = window.innerHeight;
            }

            resize();
            window.addEventListener('resize', resize);

            function isInsideExcludedZone(x, y, pad = 12) {
                if (!excludedEl) return false;
                const rect = excludedEl.getBoundingClientRect();
                return (
                    x >= rect.left - pad &&
                    x <= rect.right + pad &&
                    y >= rect.top - pad &&
                    y <= rect.bottom + pad
                );
            }

            function drawSnowflake(f) {
                ctx.save();
                ctx.translate(f.x, f.y);
                if (f.isWarmGlint) {
                    const grad = ctx.createRadialGradient(0, 0, 0.5, 0, 0, f.size * 1.4);
                    grad.addColorStop(0, `rgba(255, 248, 243, ${f.alpha})`);
                    grad.addColorStop(0.5, `rgba(251, 191, 36, ${f.alpha * 0.55})`);
                    grad.addColorStop(1, 'rgba(251, 191, 36, 0)');
                    ctx.fillStyle = grad;
                    ctx.beginPath();
                    ctx.arc(0, 0, f.size * 1.4, 0, Math.PI * 2);
                    ctx.fill();
                    ctx.restore();
                    return;
                }

                ctx.rotate(f.angle);
                ctx.strokeStyle = `rgba(255, 248, 243, ${f.alpha * 0.85})`;
                ctx.fillStyle = `rgba(134, 239, 172, ${f.alpha * 0.75})`;
                ctx.lineWidth = Math.max(1, f.size * 0.14);
                ctx.lineCap = 'round';
                const r = f.size;
                const branch = r * 0.36;
                for (let i = 0; i < 6; i++) {
                    ctx.save();
                    ctx.rotate((i * Math.PI) / 3);
                    ctx.beginPath();
                    ctx.moveTo(0, 0);
                    ctx.lineTo(0, -r);
                    ctx.stroke();
                    ctx.beginPath();
                    ctx.moveTo(0, -r * 0.58);
                    ctx.lineTo(-branch * 0.75, -r * 0.82);
                    ctx.moveTo(0, -r * 0.58);
                    ctx.lineTo(branch * 0.75, -r * 0.82);
                    ctx.stroke();
                    ctx.restore();
                }
                ctx.beginPath();
                ctx.arc(0, 0, Math.max(1.2, r * 0.18), 0, Math.PI * 2);
                ctx.fill();
                ctx.restore();
            }

            function tick() {
                ctx.clearRect(0, 0, width, height);
                for (const f of flakes) {
                    f.x += f.vx;
                    f.y += f.vy;
                    f.angle += f.spin;
                    if (f.y - f.size > height) {
                        f.y = -f.size * 2;
                        f.x = Math.random() * width;
                    }
                    if (f.x + f.size < 0) f.x = width + f.size;
                    if (f.x - f.size > width) f.x = -f.size;
                    if (!isInsideExcludedZone(f.x, f.y, f.size + 10)) {
                        drawSnowflake(f);
                    }
                }
                requestAnimationFrame(tick);
            }

            tick();
        })();
    </script>
</body>
</html>