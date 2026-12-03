<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduCore Student Records SaaS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        forest: '#051A12',
                        pine: '#0B2B1E',
                        moss: '#14422E',
                        fern: '#1F6344',
                        mint: '#34D399',
                        sage: '#A7F3D0',
                        meadow: '#ECFDF5',
                    }
                }
            }
        };
    </script>
</head>
<body class="bg-forest text-emerald-50 font-sans antialiased min-h-screen md:h-screen md:overflow-hidden flex selection:bg-mint/30 selection:text-sage">
    @php
        $gpaScale = number_format((float) ($settings['gpa_scale'] ?? 3.00), 2);
        $maxScaleNum = max((float) ($settings['gpa_scale'] ?? 3.00), 0.01);
        $avgGpaNum = (float) $averageGpa;
        $gpaBarPct = min(100, max(6, round(($avgGpaNum / $maxScaleNum) * 100)));
        $minGpaLabel = !empty($settings['data_integrity']) ? '1.00' : '0.00';
        $defaultStudentId = $nextStudentId ?? (($settings['student_id_prefix'] ?? 'STU-') . '0001');
        $rawTerm = $settings['academic_term'] ?? 'Current Term';
        $displayTerm = str_replace('AY 2026-2027', 'SY 2026-2027', $rawTerm);

        $availableCourses = collect($courses ?? [])
            ->merge(collect($students ?? [])->pluck('course'))
            ->map(fn ($c) => trim((string) $c))
            ->filter(fn ($c) => $c !== '')
            ->unique()
            ->sort()
            ->values();

        $authUser = \Illuminate\Support\Facades\Auth::user();
        $adminName = session('admin_name', $authUser->admin_name ?? $authUser->name ?? 'George');
        $adminEmail = session('admin_email', $authUser->email ?? 'admin@educore.local');
        $adminAvatar = session('admin_avatar', $authUser->avatar ?? null);
        $adminInitials = strtoupper(substr($adminName, 0, 2));
        $openProfileModal = $errors->has('name')
            || $errors->has('email')
            || $errors->has('avatar_photo')
            || $errors->has('current_password')
            || $errors->has('new_password');
    @endphp

    <!-- Mobile Sidebar Overlay Drawer -->
    <div id="mobileSidebar" class="fixed inset-0 bg-black/65 backdrop-blur-sm z-50 hidden md:hidden">
        <div class="w-72 max-w-[85vw] h-full bg-pine border-r border-moss flex flex-col justify-between shadow-2xl p-4">
            <div class="overflow-y-auto space-y-4">
                <div class="flex items-center justify-between pb-4 border-b border-moss">
                    <div class="flex items-center space-x-3 min-w-0">
                        <div class="w-8 h-8 rounded-xl bg-forest border border-fern/60 flex items-center justify-center text-mint shadow-sm shrink-0">
                            <div class="grid grid-cols-2 gap-0.5">
                                <span class="w-1.5 h-1.5 bg-mint rounded-full"></span>
                                <span class="w-1.5 h-1.5 bg-meadow rounded-full"></span>
                                <span class="w-1.5 h-1.5 bg-meadow rounded-full"></span>
                                <span class="w-1.5 h-1.5 bg-mint rounded-full"></span>
                            </div>
                        </div>
                        <span class="font-extrabold text-sm text-white truncate">EduCore <span class="text-mint">SaaS</span></span>
                    </div>
                    <button type="button" onclick="toggleMobileSidebar()" aria-label="Close navigation menu" class="text-emerald-200/70 hover:text-mint font-bold text-base p-2 rounded-lg hover:bg-forest/70 transition">
                        ✕
                    </button>
                </div>

                <div class="p-3 bg-forest/90 rounded-2xl border border-moss flex items-center justify-between text-xs shadow-sm">
                    <div class="flex items-center space-x-2.5 min-w-0">
                        <div class="w-8 h-8 rounded-xl bg-pine flex items-center justify-center font-extrabold border border-fern/50 text-[10px] text-mint shrink-0">
                            EA
                        </div>
                        <div class="min-w-0">
                            <p class="font-bold text-white leading-tight truncate">{{ $settings['workspace_name'] ?? session('workspace_name', 'EduCore Workspace') }}</p>
                            <p class="text-[10px] text-emerald-200/70 font-medium mt-0.5 truncate">{{ $displayTerm }}</p>
                        </div>
                    </div>
                </div>

                <nav class="space-y-1">
                    <p class="px-3 text-[10px] font-bold uppercase tracking-wider text-emerald-200/60 mb-2">Menu</p>
                    <a href="{{ route('students.index') }}" class="flex items-center justify-between px-3 py-3 rounded-2xl bg-forest text-mint font-bold text-xs border border-fern/60 shadow-sm">
                        <div class="flex items-center space-x-3">
                            <span class="w-1.5 h-1.5 rounded-full bg-mint"></span>
                            <span>Dashboard</span>
                        </div>
                    </a>
                    <a href="{{ route('students.directory') }}" class="flex items-center justify-between px-3 py-3 rounded-2xl text-emerald-100/85 hover:bg-forest/65 hover:text-white text-xs font-semibold transition">
                        <span>Student Directory</span>
                        <span class="px-2 py-0.5 bg-forest text-mint border border-moss rounded-lg text-[10px] font-bold">{{ $totalStudents }}</span>
                    </a>
                    <a href="{{ route('actions') }}" class="flex items-center space-x-3 px-3 py-3 rounded-2xl text-emerald-100/85 hover:bg-forest/65 hover:text-white text-xs font-semibold transition">
                        <span>Actions</span>
                    </a>
                    <a href="{{ route('settings') }}" class="flex items-center space-x-3 px-3 py-3 rounded-2xl text-emerald-100/85 hover:bg-forest/65 hover:text-white text-xs font-semibold transition">
                        <span>Settings</span>
                    </a>
                </nav>
            </div>

            <div class="pt-4 border-t border-moss space-y-3">
                <button type="button" onclick="toggleMobileSidebar(); document.getElementById('profileModal').classList.remove('hidden')" class="w-full px-3 py-2.5 rounded-xl bg-forest/90 border border-moss text-emerald-100 hover:border-mint/40 text-xs font-semibold transition flex items-center justify-between">
                    <span>Admin Profile</span>
                    <span class="text-[10px] text-mint font-bold">{{ $adminInitials }}</span>
                </button>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full py-2.5 px-3 rounded-xl text-xs bg-rose-950/75 text-rose-200 border border-rose-500/40 font-bold hover:bg-rose-900/75 transition flex items-center justify-center space-x-2">
                        <span>Log out</span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Fixed Desktop Left Sidebar Navigation -->
    <aside class="relative w-64 h-full bg-gradient-to-b from-[#103827] via-pine to-[#04140D] border-r border-moss/90 flex-col justify-between hidden md:flex shrink-0 shadow-2xl z-20 overflow-hidden">
        <div class="pointer-events-none absolute inset-x-0 top-0 h-28 bg-[radial-gradient(circle_at_top_left,_rgba(52,211,153,0.16),_transparent_70%)]"></div>
        <svg class="pointer-events-none absolute top-16 right-3 w-12 h-12 text-mint/20" viewBox="0 0 48 48" fill="none">
            <path d="M24 6V42M6 24H42M11.3 11.3L36.7 36.7M36.7 11.3L11.3 36.7" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" />
            <circle cx="24" cy="24" r="3" fill="currentColor" />
        </svg>

        <div class="relative z-10">
            <div class="relative p-6 border-b border-moss/80 flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-8 h-8 rounded-xl bg-forest border border-fern/60 flex items-center justify-center text-mint shadow-md shadow-black/30">
                        <div class="grid grid-cols-2 gap-0.5">
                            <span class="w-1.5 h-1.5 bg-mint rounded-full"></span>
                            <span class="w-1.5 h-1.5 bg-meadow rounded-full"></span>
                            <span class="w-1.5 h-1.5 bg-meadow rounded-full"></span>
                            <span class="w-1.5 h-1.5 bg-mint rounded-full"></span>
                        </div>
                    </div>
                    <span class="font-extrabold text-sm tracking-tight text-white">EduCore <span class="text-mint">SaaS</span></span>
                </div>
                <span class="text-mint/75 text-xs">&#10022;</span>
            </div>

            <div class="p-4 pt-5">
                <div class="p-3 bg-forest/90 rounded-2xl border border-moss/90 flex items-center justify-between text-xs shadow-inner shadow-black/30">
                    <div class="flex items-center space-x-2.5 min-w-0">
                        <div class="w-8 h-8 rounded-xl bg-gradient-to-br from-pine to-forest border border-mint/40 flex items-center justify-center font-extrabold text-[10px] text-mint shrink-0">
                            EA
                        </div>
                        <div class="min-w-0">
                            <p class="font-bold text-white leading-tight truncate">{{ $settings['workspace_name'] ?? session('workspace_name', 'EduCore Workspace') }}</p>
                            <p class="text-[10px] text-emerald-200/70 font-medium mt-0.5 truncate">{{ $displayTerm }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="px-4 py-2">
                <div class="flex items-center justify-between px-3 mb-2">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-emerald-200/60">Menu</p>
                    <span class="text-[10px] text-mint/65">&#9670;</span>
                </div>
                <nav class="space-y-1">
                    <a href="{{ route('students.index') }}" class="flex items-center justify-between px-3 py-2.5 rounded-2xl bg-gradient-to-r from-forest to-pine/90 text-mint font-bold text-xs border border-mint/35 shadow-md shadow-black/25">
                        <div class="flex items-center space-x-3">
                            <span class="w-1.5 h-1.5 rounded-full bg-mint shadow-[0_0_8px_rgba(52,211,153,0.8)]"></span>
                            <span>Dashboard</span>
                        </div>
                    </a>
                    <a href="{{ route('students.directory') }}" class="flex items-center justify-between px-3 py-2.5 rounded-2xl text-emerald-100/85 hover:bg-forest/65 hover:text-white text-xs font-semibold transition">
                        <div class="flex items-center space-x-3">
                            <span>Student Directory</span>
                        </div>
                        <span class="px-2 py-0.5 bg-forest text-mint border border-moss rounded-lg text-[10px] font-bold">{{ $totalStudents }}</span>
                    </a>
                    <a href="{{ route('actions') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-2xl text-emerald-100/85 hover:bg-forest/65 hover:text-white text-xs font-semibold transition">
                        <span>Actions</span>
                    </a>
                </nav>
            </div>
        </div>

        <div class="relative z-10 p-4 border-t border-moss/80 bg-forest/35 space-y-4">
            <div class="px-2">
                <p class="px-3 text-[10px] font-bold uppercase tracking-wider text-emerald-200/60 mb-1">Manage</p>
                <a href="{{ route('settings') }}" class="flex items-center space-x-3 px-3 py-2 rounded-2xl text-emerald-100/85 hover:bg-forest/65 hover:text-white text-xs font-semibold transition">
                    <span>Settings</span>
                </a>
            </div>

            <div class="flex items-center justify-between p-3 bg-forest/95 border border-moss rounded-2xl shadow-md shadow-black/30">
                <div onclick="document.getElementById('profileModal').classList.remove('hidden')" class="flex items-center space-x-3 cursor-pointer min-w-0 flex-1">
                    @if ($adminAvatar)
                        <img src="{{ $adminAvatar }}" alt="{{ $adminName }}" class="w-8 h-8 rounded-full object-cover border border-mint/60 shrink-0">
                    @else
                        <div class="w-8 h-8 rounded-full bg-pine border border-mint/50 text-mint font-bold flex items-center justify-center text-xs shrink-0">
                            {{ $adminInitials }}
                        </div>
                    @endif
                    <div class="min-w-0">
                        <p class="text-xs font-bold text-white truncate">{{ $adminName }}</p>
                        <p class="text-[10px] text-emerald-200/65 font-medium truncate">Administrator</p>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" title="Log out" class="p-1.5 text-emerald-200/70 hover:text-rose-300 hover:bg-rose-950/50 rounded-xl transition shrink-0 ml-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Scrollable Right Main Content Wrapper -->
    <main class="relative flex-1 min-h-screen md:h-full flex flex-col min-w-0 md:overflow-hidden bg-forest">
        <div class="pointer-events-none fixed inset-0 bg-[radial-gradient(ellipse_at_top,_rgba(16,185,129,0.16),_transparent_65%),radial-gradient(ellipse_at_bottom,_rgba(52,211,153,0.08),_transparent_60%)] z-0"></div>
        <canvas id="rightPanelSnow" class="pointer-events-none absolute inset-0 w-full h-full z-0 opacity-70"></canvas>

        <!-- Top Bar -->
        <header class="sticky top-0 md:relative z-20 bg-forest/90 backdrop-blur-md border-b border-moss h-16 flex items-center justify-between px-4 sm:px-6 shrink-0 shadow-lg shadow-black/25">
            <div class="flex items-center space-x-2.5 min-w-0">
                <button type="button" onclick="toggleMobileSidebar()" aria-label="Open navigation menu" class="md:hidden p-2 -ml-1 text-mint hover:bg-pine rounded-xl transition shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
                <div class="text-xs text-emerald-200/70 font-medium truncate">
                    Records / <span class="text-mint font-semibold">Dashboard</span>
                </div>
            </div>

            <div class="flex items-center space-x-2.5 shrink-0">
                <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-pine/90 border border-moss text-[10px] font-semibold text-emerald-100">
                    <span class="w-1.5 h-1.5 rounded-full bg-mint mr-1.5"></span> {{ $gpaScale }} Scale
                </span>
                @if ($adminAvatar)
                    <img onclick="document.getElementById('profileModal').classList.remove('hidden')" src="{{ $adminAvatar }}" alt="{{ $adminName }}" class="w-8 h-8 rounded-xl object-cover border border-mint/60 shadow-md cursor-pointer">
                @else
                    <div onclick="document.getElementById('profileModal').classList.remove('hidden')" class="w-8 h-8 rounded-xl bg-mint text-forest font-extrabold text-xs flex items-center justify-center shadow-md shadow-mint/20 cursor-pointer">
                        {{ $adminInitials }}
                    </div>
                @endif
            </div>
        </header>

        <div class="relative z-10 flex-1 md:overflow-y-auto p-4 sm:p-5 md:p-8 space-y-5 md:space-y-6 pb-20 md:pb-16">
            @if (session('success'))
                <div class="p-4 bg-pine/95 border border-mint/45 rounded-2xl text-xs font-semibold text-sage shadow-lg">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="p-4 bg-rose-950/75 border border-rose-500/40 rounded-2xl text-xs text-rose-200 shadow-lg">
                    <p class="font-bold mb-1">Check these details before saving:</p>
                    <ul class="list-disc pl-4 space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Greeting Banner -->
            <div class="relative flex flex-col md:flex-row md:items-center md:justify-between bg-gradient-to-r from-pine via-[#0E3B28] to-forest/95 backdrop-blur-md p-5 sm:p-6 md:p-7 rounded-3xl border border-moss shadow-2xl shadow-black/35">
                <div class="min-w-0">
                    <div class="inline-flex flex-wrap items-center gap-2 mb-1.5">
                        <span id="live-date" class="text-[10px] font-extrabold tracking-widest text-mint uppercase">MONDAY, MAY 26</span>
                        <span class="text-emerald-500/50">&bull;</span>
                        <span class="text-[10px] font-semibold text-emerald-200/75">{{ $displayTerm }}</span>
                    </div>
                    <h1 class="text-xl sm:text-2xl md:text-3xl font-extrabold tracking-tight text-white break-words">
                        <span id="live-greeting-prefix">Good morning, </span><span id="live-greeting-name" class="text-sage">{{ $adminName }}</span><span>.</span>
                    </h1>
                    <p class="text-xs text-emerald-100/80 mt-1">Keep track of enrolled students, GPAs, and course rosters.</p>
                </div>

                <button type="button" onclick="openAddModal()" class="mt-4 md:mt-0 w-full md:w-auto px-5 py-3 bg-mint text-forest rounded-2xl text-xs font-extrabold hover:bg-sage transition transform hover:-translate-y-0.5 shadow-lg shadow-mint/20 flex items-center justify-center space-x-2 shrink-0">
                    <span>+ Add Student</span>
                </button>
            </div>

            <!-- Metric Stats Row -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 md:gap-6">
                <a href="{{ route('students.directory') }}" class="group bg-gradient-to-b from-pine/95 to-[#071F15] backdrop-blur-md p-5 md:p-6 rounded-3xl border border-moss shadow-xl flex flex-col justify-between hover:border-mint/50 transition transform hover:-translate-y-0.5 block">
                    <div>
                        <div class="flex items-center justify-between">
                            <span class="text-[11px] font-bold text-emerald-200/80 uppercase tracking-wider">Total Students</span>
                            <span class="w-8 h-8 rounded-xl bg-forest border border-moss group-hover:border-mint/40 flex items-center justify-center text-mint transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0" />
                                </svg>
                            </span>
                        </div>
                        <div class="flex items-baseline space-x-2 mt-3">
                            <span class="text-3xl font-extrabold text-white">{{ $totalStudents }}</span>
                            <span class="text-[11px] text-mint bg-forest border border-moss px-2.5 py-0.5 rounded-lg font-bold">Live</span>
                        </div>
                        <p class="text-[11px] text-emerald-200/70 mt-1">saved student profiles</p>
                    </div>
                    <div class="mt-5 pt-3 border-t border-moss/80 flex items-center justify-between">
                        <span class="text-[10px] text-emerald-200/70 font-medium">Open directory</span>
                        <span class="text-[10px] font-bold text-mint group-hover:translate-x-0.5 transition">View &rarr;</span>
                    </div>
                </a>

                <a href="{{ Route::has('students.gpa') ? route('students.gpa') : url('/gpa-analytics') }}" class="group bg-gradient-to-b from-pine/95 to-[#071F15] backdrop-blur-md p-5 md:p-6 rounded-3xl border border-moss shadow-xl flex flex-col justify-between hover:border-mint/50 transition transform hover:-translate-y-0.5 block">
                    <div>
                        <div class="flex items-center justify-between">
                            <span class="text-[11px] font-bold text-emerald-200/80 uppercase tracking-wider">Average GPA</span>
                            <span class="w-8 h-8 rounded-xl bg-forest border border-moss group-hover:border-mint/40 flex items-center justify-center text-mint transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                </svg>
                            </span>
                        </div>
                        <div class="flex items-baseline space-x-2 mt-3">
                            <span class="text-3xl font-extrabold text-mint">{{ number_format((float) $averageGpa, 2) }}</span>
                            <span class="text-[11px] text-mint bg-forest border border-moss px-2.5 py-0.5 rounded-lg font-bold">Live</span>
                        </div>
                        <p class="text-[11px] text-emerald-200/70 mt-1">current average ({{ $gpaScale }} scale)</p>
                        <div class="w-full h-1.5 bg-forest rounded-full overflow-hidden mt-3 border border-moss/80">
                            <div class="h-full bg-gradient-to-r from-fern to-mint rounded-full" style="width: {{ $gpaBarPct }}%"></div>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t border-moss/80 flex items-center justify-between">
                        <span class="text-[11px] text-emerald-200/70 font-medium">Grade breakdown</span>
                        <span class="text-[10px] font-bold text-mint group-hover:translate-x-0.5 transition">Open &rarr;</span>
                    </div>
                </a>

                <a href="{{ Route::has('students.courses') ? route('students.courses') : url('/courses') }}" class="group bg-gradient-to-b from-pine/95 to-[#071F15] backdrop-blur-md p-5 md:p-6 rounded-3xl border border-moss shadow-xl flex flex-col justify-between hover:border-mint/50 transition transform hover:-translate-y-0.5 block">
                    <div>
                        <div class="flex items-center justify-between">
                            <span class="text-[11px] font-bold text-emerald-200/80 uppercase tracking-wider">Active Courses</span>
                            <span class="w-8 h-8 rounded-xl bg-forest border border-moss group-hover:border-mint/40 flex items-center justify-center text-mint transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                </svg>
                            </span>
                        </div>
                        <div class="flex items-baseline space-x-2 mt-3">
                            <span class="text-3xl font-extrabold text-white">{{ $activeCoursesCount }}</span>
                            <span class="text-[11px] text-mint bg-forest border border-moss px-2.5 py-0.5 rounded-lg font-bold">Live</span>
                        </div>
                        <p class="text-[11px] text-emerald-200/70 mt-1">courses in use</p>
                    </div>
                    <div class="mt-5 pt-3 border-t border-moss/80 flex items-center justify-between">
                        <span class="text-[10px] text-emerald-200/70 font-medium">Manage courses</span>
                        <span class="text-[10px] font-bold text-mint group-hover:translate-x-0.5 transition">Edit / Delete &rarr;</span>
                    </div>
                </a>
            </div>

            <!-- Student Directory Section -->
            <div class="bg-gradient-to-b from-pine/95 to-forest/95 backdrop-blur-md rounded-3xl border border-moss shadow-2xl shadow-black/35 overflow-hidden">
                <div class="p-4 sm:p-6 border-b border-moss flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                    <div>
                        <h2 class="text-base font-bold text-white">Student Directory</h2>
                        <p class="text-xs text-emerald-100/75 mt-0.5">Look up students, update grades, or add new entries.</p>
                    </div>

                    <form method="GET" action="{{ route('students.index') }}" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 sm:gap-3 w-full lg:w-auto">
                        <div class="relative flex-1 sm:flex-initial">
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search student..." class="w-full sm:w-60 pl-9 pr-3 py-2.5 sm:py-2 bg-forest/90 border border-moss rounded-xl text-xs text-white placeholder-emerald-200/50 focus:outline-none focus:ring-2 focus:ring-mint/40 shadow-inner">
                            <svg class="w-4 h-4 text-emerald-200/60 absolute left-3 top-3 sm:top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>

                        <select name="sort_by" onchange="this.form.submit()" class="py-2.5 sm:py-2 px-3 bg-forest/90 border border-moss rounded-xl text-xs text-white font-medium focus:outline-none focus:ring-2 focus:ring-mint/40 cursor-pointer">
                            <option value="student_id" {{ request('sort_by') == 'student_id' ? 'selected' : '' }}>ID Descending</option>
                            <option value="name" {{ request('sort_by') == 'name' ? 'selected' : '' }}>Sort by Name</option>
                            <option value="gpa" {{ request('sort_by') == 'gpa' ? 'selected' : '' }}>Sort by GPA</option>
                        </select>

                        <button type="button" onclick="openAddModal()" class="px-4 py-2.5 sm:py-2 bg-mint text-forest rounded-xl text-xs font-extrabold hover:bg-sage transition shadow-md shadow-mint/15 whitespace-nowrap">
                            + Add Student
                        </button>
                    </form>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse min-w-[640px]">
                        <thead>
                            <tr class="bg-forest/85 border-b border-moss text-[10px] font-bold text-mint uppercase tracking-wider">
                                <th class="py-3.5 px-4">Student ID</th>
                                <th class="py-3.5 px-4">Full Name</th>
                                <th class="py-3.5 px-4">Course</th>
                                <th class="py-3.5 px-4">GPA</th>
                                <th class="py-3.5 px-4">Status</th>
                                <th class="py-3.5 px-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-moss/60 text-xs">
                            @forelse ($students as $student)
                                <tr class="hover:bg-forest/55 transition">
                                    <td class="py-3.5 px-4 font-mono font-semibold text-mint whitespace-nowrap">{{ $student->student_id }}</td>
                                    <td class="py-3.5 px-4">
                                        <div class="flex items-center space-x-3">
                                            <div class="w-7 h-7 rounded-full bg-forest border border-fern/60 text-mint font-bold flex items-center justify-center text-[11px] shrink-0">
                                                {{ strtoupper(substr($student->name, 0, 1)) }}
                                            </div>
                                            <p class="font-bold text-white">{{ $student->name }}</p>
                                        </div>
                                    </td>
                                    <td class="py-3.5 px-4 text-emerald-100/85 font-medium">{{ $student->course }}</td>
                                    <td class="py-3.5 px-4 font-bold text-mint whitespace-nowrap">{{ number_format((float) $student->gpa, 2) }}</td>
                                    <td class="py-3.5 px-4 whitespace-nowrap">
                                        <span class="inline-flex items-center text-xs text-emerald-100 font-medium bg-forest border border-moss px-2.5 py-0.5 rounded-full">
                                            <span class="w-1.5 h-1.5 rounded-full bg-mint mr-1.5"></span> Active
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-4 text-right space-x-2 whitespace-nowrap">
                                        <button type="button" onclick='openEditModal(@json($student->id), @json($student->student_id), @json($student->name), @json($student->course), @json($student->gpa))' class="p-2 text-mint bg-forest hover:bg-moss rounded-lg border border-moss transition inline-flex items-center" title="Edit">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                            </svg>
                                        </button>
                                        <form action="{{ route('students.destroy', $student->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-2 text-rose-300 hover:text-rose-200 bg-rose-950/60 hover:bg-rose-900/70 rounded-lg border border-rose-500/40 transition inline-flex items-center" title="Delete" onclick="return confirm('Delete this student record?')">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-8 text-emerald-200/70">No student records yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <!-- Add Student Modal -->
    <div id="addModal" class="fixed inset-0 bg-black/65 backdrop-blur-sm hidden flex items-center justify-center p-4 z-50">
        <div class="bg-pine rounded-3xl max-w-md w-full p-5 sm:p-6 shadow-2xl border border-moss max-h-[90vh] overflow-y-auto">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-base font-bold text-white">Add Student</h3>
                <button type="button" onclick="closeAddModal()" class="text-emerald-200/70 hover:text-mint text-sm font-bold p-1">✕</button>
            </div>

            <form id="addStudentForm" action="{{ route('students.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-[11px] font-bold text-mint uppercase tracking-wider mb-1">Student ID</label>
                    <input type="text" id="add_student_id" name="student_id" value="{{ old('student_id', $defaultStudentId) }}" required class="w-full px-3 py-2.5 bg-forest/90 border border-moss rounded-xl text-xs text-white focus:outline-none focus:ring-2 focus:ring-mint/40 shadow-inner">
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-mint uppercase tracking-wider mb-1">Full Name</label>
                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="Student name" class="w-full px-3 py-2.5 bg-forest/90 border border-moss rounded-xl text-xs text-white placeholder-emerald-200/50 focus:outline-none focus:ring-2 focus:ring-mint/40 shadow-inner">
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label class="block text-[11px] font-bold text-mint uppercase tracking-wider">Course</label>
                        <a href="{{ Route::has('students.courses') ? route('students.courses') : url('/courses') }}" class="text-[10px] font-bold text-mint hover:underline">+ Add Course</a>
                    </div>
                    <select name="course" required class="w-full px-3 py-2.5 bg-forest/90 border border-moss rounded-xl text-xs text-white focus:outline-none focus:ring-2 focus:ring-mint/40 shadow-inner cursor-pointer">
                        <option value="" disabled {{ old('course') ? '' : 'selected' }}>Choose a course</option>
                        @foreach ($availableCourses as $courseName)
                            <option value="{{ $courseName }}" {{ old('course') == $courseName ? 'selected' : '' }}>{{ $courseName }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-mint uppercase tracking-wider mb-1">GPA ({{ $minGpaLabel }} - {{ $gpaScale }})</label>
                    <input type="text" inputmode="decimal" id="add_gpa" name="gpa" value="{{ old('gpa') }}" required placeholder="e.g. 1.75" oninput="cleanGpaInput(this)" class="w-full px-3 py-2.5 bg-forest/90 border border-moss rounded-xl text-xs text-white placeholder-emerald-200/50 focus:outline-none focus:ring-2 focus:ring-mint/40 shadow-inner">
                </div>

                <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-2.5 sm:space-x-3 pt-2">
                    <button type="button" onclick="closeAddModal()" class="w-full sm:w-auto px-4 py-2.5 sm:py-2 bg-forest text-emerald-100 border border-moss rounded-xl text-xs font-semibold">Cancel</button>
                    <button type="submit" id="saveRecordBtn" class="w-full sm:w-auto px-4 py-2.5 sm:py-2 bg-mint text-forest rounded-xl text-xs font-extrabold hover:bg-sage transition shadow-sm">Save student</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Student Modal -->
    <div id="editModal" class="fixed inset-0 bg-black/65 backdrop-blur-sm hidden flex items-center justify-center p-4 z-50">
        <div class="bg-pine rounded-3xl max-w-md w-full p-5 sm:p-6 shadow-2xl border border-moss max-h-[90vh] overflow-y-auto">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-base font-bold text-white">Edit Student</h3>
                <button type="button" onclick="document.getElementById('editModal').classList.add('hidden')" class="text-emerald-200/70 hover:text-mint text-sm font-bold p-1">✕</button>
            </div>

            <form id="editForm" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-[11px] font-bold text-mint uppercase tracking-wider mb-1">Student ID (Prefix Locked)</label>
                    <input type="text" id="edit_student_id" name="student_id" required oninput="enforcePrefixLock(this)" class="w-full px-3 py-2.5 bg-forest/90 border border-moss rounded-xl text-xs text-white focus:outline-none focus:ring-2 focus:ring-mint/40 shadow-inner">
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-mint uppercase tracking-wider mb-1">Full Name</label>
                    <input type="text" id="edit_name" name="name" required class="w-full px-3 py-2.5 bg-forest/90 border border-moss rounded-xl text-xs text-white focus:outline-none focus:ring-2 focus:ring-mint/40 shadow-inner">
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-mint uppercase tracking-wider mb-1">Course</label>
                    <input type="text" id="edit_course" name="course" required placeholder="e.g. BSIT" class="w-full px-3 py-2.5 bg-forest/90 border border-moss rounded-xl text-xs text-white placeholder-emerald-200/50 focus:outline-none focus:ring-2 focus:ring-mint/40 shadow-inner">
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-mint uppercase tracking-wider mb-1">GPA ({{ $minGpaLabel }} - {{ $gpaScale }})</label>
                    <input type="text" inputmode="decimal" id="edit_gpa" name="gpa" required oninput="cleanGpaInput(this)" class="w-full px-3 py-2.5 bg-forest/90 border border-moss rounded-xl text-xs text-white focus:outline-none focus:ring-2 focus:ring-mint/40 shadow-inner">
                </div>

                <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-2.5 sm:space-x-3 pt-2">
                    <button type="button" onclick="document.getElementById('editModal').classList.add('hidden')" class="w-full sm:w-auto px-4 py-2.5 sm:py-2 bg-forest text-emerald-100 border border-moss rounded-xl text-xs font-semibold">Cancel</button>
                    <button type="submit" class="w-full sm:w-auto px-4 py-2.5 sm:py-2 bg-mint text-forest rounded-xl text-xs font-extrabold hover:bg-sage transition shadow-sm">Save changes</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Admin Profile Modal -->
    <div id="profileModal" class="fixed inset-0 bg-black/65 backdrop-blur-sm {{ $openProfileModal ? '' : 'hidden' }} flex items-center justify-center p-4 z-50">
        <div class="bg-pine rounded-3xl max-w-md w-full p-5 sm:p-6 border border-moss space-y-5 max-h-[90vh] overflow-y-auto shadow-2xl">
            <div class="flex justify-between items-center">
                <h3 class="text-base font-bold text-white">Admin profile</h3>
                <button type="button" onclick="document.getElementById('profileModal').classList.add('hidden')" class="text-emerald-200/70 hover:text-mint text-sm font-bold p-1">✕</button>
            </div>

            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div class="flex items-center space-x-4 p-3.5 bg-forest/90 rounded-2xl border border-moss">
                    <div class="w-16 h-16 rounded-2xl bg-pine border border-mint/50 flex items-center justify-center overflow-hidden shrink-0">
                        @if ($adminAvatar)
                            <img id="profilePreviewImg" src="{{ $adminAvatar }}" alt="Profile photo" class="w-full h-full object-cover">
                        @else
                            <span id="profilePreviewInitials" class="text-sm font-extrabold text-mint">{{ $adminInitials }}</span>
                            <img id="profilePreviewImg" src="" alt="Profile photo" class="w-full h-full object-cover hidden">
                        @endif
                    </div>
                    <div class="space-y-1.5 min-w-0">
                        <p class="text-[11px] font-bold text-mint uppercase tracking-wider">Profile photo</p>
                        <input type="file" id="avatar_photo" name="avatar_photo" accept="image/png,image/jpeg,image/webp,image/gif" onchange="previewProfilePhoto(this)" class="block w-full text-[11px] text-emerald-100 file:mr-2.5 file:py-1.5 file:px-3 file:rounded-xl file:border file:border-moss file:text-[11px] file:font-bold file:bg-forest file:text-mint hover:file:bg-moss cursor-pointer">
                    </div>
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-mint uppercase tracking-wider mb-1">Name</label>
                    <input type="text" name="name" value="{{ old('name', $adminName) }}" required maxlength="120" class="w-full px-3.5 py-2.5 bg-forest/90 border border-moss rounded-xl text-xs text-white focus:outline-none focus:ring-2 focus:ring-mint/40 shadow-inner">
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-mint uppercase tracking-wider mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email', $adminEmail) }}" required maxlength="255" class="w-full px-3.5 py-2.5 bg-forest/90 border border-moss rounded-xl text-xs text-white focus:outline-none focus:ring-2 focus:ring-mint/40 shadow-inner">
                </div>

                <div class="pt-2 border-t border-moss/80 space-y-3">
                    <div class="flex items-center justify-between">
                        <p class="text-[11px] font-bold text-mint uppercase tracking-wider">Change Password</p>
                        <span class="text-[10px] text-emerald-200/70">Optional</span>
                    </div>
                    <div>
                        <label class="block text-[10px] font-semibold text-emerald-100/85 mb-1">Current Password</label>
                        <input type="password" name="current_password" autocomplete="current-password" placeholder="Required only when setting a new password" class="w-full px-3.5 py-2 bg-forest/90 border border-moss rounded-xl text-xs text-white placeholder-emerald-200/45 focus:outline-none focus:ring-2 focus:ring-mint/40 shadow-inner">
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[10px] font-semibold text-emerald-100/85 mb-1">New Password</label>
                            <input type="password" name="new_password" autocomplete="new-password" placeholder="Min. 8 characters" class="w-full px-3.5 py-2 bg-forest/90 border border-moss rounded-xl text-xs text-white placeholder-emerald-200/45 focus:outline-none focus:ring-2 focus:ring-mint/40 shadow-inner">
                        </div>
                        <div>
                            <label class="block text-[10px] font-semibold text-emerald-100/85 mb-1">Confirm Password</label>
                            <input type="password" name="new_password_confirmation" autocomplete="new-password" placeholder="Repeat new password" class="w-full px-3.5 py-2 bg-forest/90 border border-moss rounded-xl text-xs text-white placeholder-emerald-200/45 focus:outline-none focus:ring-2 focus:ring-mint/40 shadow-inner">
                        </div>
                    </div>
                </div>

                <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-2.5 sm:space-x-3 pt-2">
                    <button type="button" onclick="document.getElementById('profileModal').classList.add('hidden')" class="w-full sm:w-auto px-4 py-2.5 sm:py-2 bg-forest text-emerald-100 border border-moss rounded-xl text-xs font-semibold">Cancel</button>
                    <button type="submit" class="w-full sm:w-auto px-4 py-2.5 sm:py-2 bg-mint text-forest rounded-xl text-xs font-extrabold hover:bg-sage transition shadow-sm">Save profile</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let lockedEditPrefix = 'STU-';

        function toggleMobileSidebar() {
            document.getElementById('mobileSidebar').classList.toggle('hidden');
        }

        function previewProfilePhoto(input) {
            const file = input.files && input.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = function (e) {
                const img = document.getElementById('profilePreviewImg');
                const initials = document.getElementById('profilePreviewInitials');
                if (img) {
                    img.src = e.target.result;
                    img.classList.remove('hidden');
                }
                if (initials) {
                    initials.classList.add('hidden');
                }
            };
            reader.readAsDataURL(file);
        }

        function openAddModal() {
            const addIdInput = document.getElementById('add_student_id');
            if (addIdInput) {
                addIdInput.value = @json($defaultStudentId);
            }
            const saveBtn = document.getElementById('saveRecordBtn');
            if (saveBtn) {
                saveBtn.disabled = false;
                saveBtn.innerHTML = 'Save student';
            }
            document.getElementById('addModal').classList.remove('hidden');
        }

        function closeAddModal() {
            document.getElementById('addModal').classList.add('hidden');
        }

        function cleanGpaInput(input) {
            let val = String(input.value || '').replace(/[^0-9.]/g, '');
            const parts = val.split('.');
            if (parts.length > 2) {
                val = parts.shift() + '.' + parts.join('');
            }
            input.value = val;
        }

        function enforcePrefixLock(input) {
            const raw = String(input.value || '');
            const match = raw.match(/(\d+)\s*$/);
            const digits = match ? match[1] : '';
            input.value = lockedEditPrefix + digits;
        }

        function openEditModal(id, studentId, name, course, gpa) {
            const form = document.getElementById('editForm');
            form.action = `/students/${id}`;
            const prefixMatch = String(studentId || '').match(/^([A-Za-z]+-?)/);
            if (prefixMatch) {
                const lettersOnly = prefixMatch[1].replace(/[^A-Za-z]/g, '').toUpperCase();
                lockedEditPrefix = (lettersOnly || 'STU') + '-';
            } else {
                lockedEditPrefix = @json($settings['student_id_prefix'] ?? 'STU-');
            }
            document.getElementById('edit_student_id').value = studentId;
            document.getElementById('edit_name').value = name;
            document.getElementById('edit_course').value = course || '';
            document.getElementById('edit_gpa').value = gpa;
            document.getElementById('editModal').classList.remove('hidden');
        }

        document.addEventListener('DOMContentLoaded', function () {
            const addForm = document.getElementById('addStudentForm');
            if (addForm) {
                addForm.addEventListener('submit', function () {
                    const gpaInput = document.getElementById('add_gpa');
                    if (gpaInput) cleanGpaInput(gpaInput);
                    const btn = document.getElementById('saveRecordBtn');
                    if (btn) {
                        btn.disabled = true;
                        btn.innerHTML = 'Saving...';
                    }
                });
            }

            const now = new Date();
            const options = { weekday: 'long', month: 'short', day: 'numeric' };
            const dateElement = document.getElementById('live-date');
            if (dateElement) {
                dateElement.textContent = now.toLocaleDateString('en-US', options).toUpperCase();
            }

            const hours = now.getHours();
            let timeGreeting = 'Good morning';
            if (hours >= 12 && hours < 18) {
                timeGreeting = 'Good afternoon';
            } else if (hours >= 18) {
                timeGreeting = 'Good evening';
            }

            const prefixElement = document.getElementById('live-greeting-prefix');
            const nameElement = document.getElementById('live-greeting-name');
            const userName = @json($adminName);
            if (prefixElement) {
                prefixElement.textContent = `${timeGreeting}, `;
            }
            if (nameElement) {
                nameElement.textContent = userName;
            }
        });

        (function initRightSnow() {
            const canvas = document.getElementById('rightPanelSnow');
            const panel = canvas ? canvas.parentElement : null;
            if (!canvas || !panel) return;
            const ctx = canvas.getContext('2d');
            let width = 0;
            let height = 0;

            const flakes = Array.from({ length: 32 }, (_, idx) => ({
                x: Math.random() * 1200,
                y: Math.random() * 900,
                size: 3.5 + Math.random() * 4.5,
                vy: 0.35 + Math.random() * 0.6,
                vx: -0.25 + Math.random() * 0.5,
                angle: Math.random() * Math.PI * 2,
                spin: (-0.01 + Math.random() * 0.02),
                alpha: 0.3 + Math.random() * 0.25,
                warm: idx % 6 === 0
            }));

            function resize() {
                width = canvas.width = panel.clientWidth;
                height = canvas.height = Math.max(panel.clientHeight, window.innerHeight);
            }

            resize();
            window.addEventListener('resize', resize);

            function drawFlake(f) {
                ctx.save();
                ctx.translate(f.x, f.y);
                if (f.warm) {
                    const grad = ctx.createRadialGradient(0, 0, 0.5, 0, 0, f.size * 1.4);
                    grad.addColorStop(0, `rgba(167, 243, 208, ${f.alpha})`);
                    grad.addColorStop(0.55, `rgba(52, 211, 153, ${f.alpha * 0.45})`);
                    grad.addColorStop(1, 'rgba(52, 211, 153, 0)');
                    ctx.fillStyle = grad;
                    ctx.beginPath();
                    ctx.arc(0, 0, f.size * 1.4, 0, Math.PI * 2);
                    ctx.fill();
                    ctx.restore();
                    return;
                }

                ctx.rotate(f.angle);
                ctx.strokeStyle = `rgba(167, 243, 208, ${f.alpha * 0.7})`;
                ctx.lineWidth = 1;
                const r = f.size;
                for (let i = 0; i < 6; i++) {
                    ctx.save();
                    ctx.rotate((i * Math.PI) / 3);
                    ctx.beginPath();
                    ctx.moveTo(0, 0);
                    ctx.lineTo(0, -r);
                    ctx.moveTo(0, -r * 0.55);
                    ctx.lineTo(-r * 0.25, -r * 0.78);
                    ctx.moveTo(0, -r * 0.55);
                    ctx.lineTo(r * 0.25, -r * 0.78);
                    ctx.stroke();
                    ctx.restore();
                }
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
                    drawFlake(f);
                }
                requestAnimationFrame(tick);
            }

            requestAnimationFrame(tick);
        })();
    </script>
</body>
</html>