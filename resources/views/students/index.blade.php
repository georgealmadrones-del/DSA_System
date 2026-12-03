<!DOCTYPE html>
<html lang="en">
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
                        slateNight: '#0C131A',
                        slateCard: '#131E29',
                        slateRaised: '#1B2A38',
                        slateLine: '#283D50',
                        sage: '#34D399',
                        sageSoft: '#A7F3D0',
                        amberWarm: '#FBBF24',
                        frostText: '#E2E8F0',
                    }
                }
            }
        };
    </script>
</head>
<body class="bg-slateNight text-frostText font-sans antialiased min-h-screen md:h-screen md:overflow-hidden flex selection:bg-amberWarm/25 selection:text-amberWarm">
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

    <!-- Mobile Sidebar -->
    <div id="mobileSidebar" class="fixed inset-0 bg-black/70 backdrop-blur-xs z-50 hidden md:hidden">
        <div class="w-72 max-w-[85vw] h-full bg-slateCard border-r border-slateLine flex flex-col justify-between p-4">
            <div class="overflow-y-auto space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-slateLine">
                    <span class="font-bold text-sm text-white">EduCore <span class="text-amberWarm">Records</span></span>
                    <button type="button" onclick="toggleMobileSidebar()" aria-label="Close menu" class="text-slate-400 hover:text-white text-xs font-semibold px-2 py-1 rounded-lg hover:bg-slateRaised">
                        Close
                    </button>
                </div>

                <div class="p-3 bg-slateNight/90 rounded-xl border border-slateLine text-xs">
                    <p class="font-semibold text-white truncate">{{ $settings['workspace_name'] ?? session('workspace_name', 'EduCore Workspace') }}</p>
                    <p class="text-[11px] text-slate-400 mt-0.5 truncate">{{ $displayTerm }}</p>
                </div>

                <nav class="space-y-1 text-xs">
                    <a href="{{ route('students.index') }}" class="flex items-center justify-between px-3 py-2.5 rounded-xl bg-slateRaised text-amberWarm font-semibold border border-amberWarm/35">
                        <span>Dashboard</span>
                    </a>
                    <a href="{{ route('students.directory') }}" class="flex items-center justify-between px-3 py-2.5 rounded-xl text-slate-300 hover:bg-slateRaised/70 hover:text-white font-medium">
                        <span>Student Directory</span>
                        <span class="px-2 py-0.5 bg-slateNight text-amberWarm border border-slateLine rounded-md text-[11px] font-semibold">{{ $totalStudents }}</span>
                    </a>
                    <a href="{{ route('actions') }}" class="flex items-center px-3 py-2.5 rounded-xl text-slate-300 hover:bg-slateRaised/70 hover:text-white font-medium">
                        <span>Actions</span>
                    </a>
                </nav>
            </div>

            <div class="pt-4 border-t border-slateLine space-y-2.5">
                <a href="{{ route('settings') }}" class="w-full px-3 py-2.5 rounded-xl text-xs text-slate-300 hover:bg-slateRaised/70 hover:text-white font-medium flex items-center">
                    <span>Settings</span>
                </a>
                <button type="button" onclick="toggleMobileSidebar(); document.getElementById('profileModal').classList.remove('hidden')" class="w-full px-3 py-2.5 rounded-xl bg-slateNight/90 border border-slateLine text-slate-200 hover:text-white text-xs font-medium flex items-center justify-between">
                    <span>Account Settings</span>
                    <span class="text-[11px] text-amberWarm font-semibold">{{ $adminInitials }}</span>
                </button>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full py-2.5 px-3 rounded-xl text-xs bg-rose-950/70 text-rose-200 border border-rose-500/30 font-semibold hover:bg-rose-900/70">
                        Log out
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Desktop Sidebar -->
    <aside class="w-60 h-full bg-slateCard border-r border-slateLine hidden md:flex flex-col justify-between shrink-0">
        <div>
            <div class="p-5 border-b border-slateLine flex items-center justify-between">
                <span class="font-bold text-sm tracking-tight text-white">EduCore <span class="text-amberWarm">Records</span></span>
                <span class="text-[11px] px-2 py-0.5 rounded-md bg-slateRaised text-sageSoft border border-slateLine font-medium">v1</span>
            </div>

            <div class="p-4">
                <div class="p-3 bg-slateNight/90 rounded-xl border border-slateLine text-xs">
                    <p class="font-semibold text-white truncate">{{ $settings['workspace_name'] ?? session('workspace_name', 'EduCore Workspace') }}</p>
                    <p class="text-[11px] text-slate-400 mt-0.5 truncate">{{ $displayTerm }}</p>
                </div>
            </div>

            <nav class="px-3 space-y-1 text-xs">
                <p class="px-2 pb-1 text-[10px] font-semibold uppercase tracking-wider text-slate-400">Navigation</p>
                <a href="{{ route('students.index') }}" class="flex items-center justify-between px-3 py-2 rounded-xl bg-slateRaised text-amberWarm font-semibold border border-amberWarm/35">
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('students.directory') }}" class="flex items-center justify-between px-3 py-2 rounded-xl text-slate-300 hover:bg-slateRaised/70 hover:text-white font-medium">
                    <span>Student Directory</span>
                    <span class="px-2 py-0.5 bg-slateNight text-amberWarm border border-slateLine rounded-md text-[11px] font-semibold">{{ $totalStudents }}</span>
                </a>
                <a href="{{ route('actions') }}" class="flex items-center px-3 py-2 rounded-xl text-slate-300 hover:bg-slateRaised/70 hover:text-white font-medium">
                    <span>Actions</span>
                </a>
            </nav>
        </div>

        <div class="p-3 border-t border-slateLine space-y-3">
            <div class="px-1">
                <p class="px-2 text-[10px] font-semibold uppercase tracking-wider text-slate-400 mb-1">Manage</p>
                <a href="{{ route('settings') }}" class="flex items-center px-3 py-2 rounded-xl text-slate-300 hover:bg-slateRaised/70 hover:text-white text-xs font-medium transition">
                    <span>Settings</span>
                </a>
            </div>
            <div class="flex items-center justify-between p-2.5 bg-slateNight/90 border border-slateLine rounded-xl">
                <button type="button" onclick="document.getElementById('profileModal').classList.remove('hidden')" class="flex items-center space-x-2.5 min-w-0 flex-1 text-left">
                    @if ($adminAvatar)
                        <img src="{{ $adminAvatar }}" alt="{{ $adminName }}" class="w-8 h-8 rounded-full object-cover border border-amberWarm/50 shrink-0">
                    @else
                        <div class="w-8 h-8 rounded-full bg-slateRaised border border-amberWarm/50 text-amberWarm font-semibold flex items-center justify-center text-xs shrink-0">
                            {{ $adminInitials }}
                        </div>
                    @endif
                    <div class="min-w-0">
                        <p class="text-xs font-semibold text-white truncate">{{ $adminName }}</p>
                        <p class="text-[11px] text-slate-400 truncate">Admin</p>
                    </div>
                </button>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" title="Log out" class="p-1.5 text-slate-400 hover:text-rose-300 hover:bg-rose-950/50 rounded-lg transition ml-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 min-h-screen md:h-full flex flex-col min-w-0 md:overflow-hidden bg-slateNight">
        <header class="sticky top-0 md:static z-20 bg-slateNight/95 backdrop-blur-xs border-b border-slateLine h-14 sm:h-16 flex items-center justify-between px-4 sm:px-6 shrink-0">
            <div class="flex items-center space-x-2.5 min-w-0">
                <button type="button" onclick="toggleMobileSidebar()" aria-label="Open menu" class="md:hidden p-2 -ml-1.5 text-slate-200 hover:bg-slateRaised rounded-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
                <p class="text-xs text-slate-400 truncate">
                    Records / <span class="text-amberWarm font-semibold">Dashboard</span>
                </p>
            </div>

            <div class="flex items-center space-x-2.5 shrink-0">
                <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-slateCard border border-slateLine text-[11px] font-medium text-sageSoft">
                    {{ $gpaScale }} Scale
                </span>
                <button type="button" onclick="document.getElementById('profileModal').classList.remove('hidden')" class="w-8 h-8 rounded-lg bg-amberWarm text-slateNight font-bold text-xs flex items-center justify-center overflow-hidden">
                    @if ($adminAvatar)
                        <img src="{{ $adminAvatar }}" alt="{{ $adminName }}" class="w-full h-full object-cover">
                    @else
                        {{ $adminInitials }}
                    @endif
                </button>
            </div>
        </header>

        <div class="flex-1 md:overflow-y-auto p-4 sm:p-6 space-y-5 pb-20 md:pb-8">
            @if (session('success'))
                <div class="p-3.5 bg-slateCard border border-sage/40 rounded-xl text-xs font-medium text-sageSoft">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="p-3.5 bg-rose-950/75 border border-rose-500/40 rounded-xl text-xs text-rose-200">
                    <p class="font-semibold mb-1">Please fix the following:</p>
                    <ul class="list-disc pl-4 space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Header Card -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-slateCard p-5 sm:p-6 rounded-2xl border border-slateLine">
                <div>
                    <p class="text-[11px] font-medium text-sageSoft">
                        <span id="live-date">TODAY</span> &middot; {{ $displayTerm }}
                    </p>
                    <h1 class="text-xl sm:text-2xl font-bold text-white mt-1">
                        <span id="live-greeting-prefix">Welcome, </span><span id="live-greeting-name" class="text-amberWarm">{{ $adminName }}</span>
                    </h1>
                    <p class="text-xs text-slate-400 mt-1">Manage enrolled students, GPAs, and course lists.</p>
                </div>

                <button type="button" onclick="openAddModal()" class="w-full sm:w-auto px-4 py-2.5 bg-amberWarm text-slateNight rounded-xl text-xs font-extrabold hover:bg-amber-300 transition shrink-0">
                    + Add Student
                </button>
            </div>

            <!-- Summary Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <a href="{{ route('students.directory') }}" class="bg-slateCard p-5 rounded-2xl border border-slateLine hover:border-sage/50 transition block">
                    <p class="text-xs font-medium text-slate-400">Total Students</p>
                    <p class="text-2xl sm:text-3xl font-bold text-white mt-2">{{ $totalStudents }}</p>
                    <p class="text-[11px] text-sageSoft mt-2">View directory &rarr;</p>
                </a>

                <a href="{{ Route::has('students.gpa') ? route('students.gpa') : url('/gpa-analytics') }}" class="bg-slateCard p-5 rounded-2xl border border-slateLine hover:border-amberWarm/50 transition block">
                    <p class="text-xs font-medium text-slate-400">Average GPA</p>
                    <p class="text-2xl sm:text-3xl font-bold text-amberWarm mt-2">{{ number_format((float) $averageGpa, 2) }}</p>
                    <div class="w-full h-1.5 bg-slateNight rounded-full overflow-hidden mt-3 border border-slateLine">
                        <div class="h-full bg-gradient-to-r from-sage to-amberWarm rounded-full" style="width: {{ $gpaBarPct }}%"></div>
                    </div>
                    <p class="text-[11px] text-slate-400 mt-2">Scale: {{ $gpaScale }}</p>
                </a>

                <a href="{{ Route::has('students.courses') ? route('students.courses') : url('/courses') }}" class="bg-slateCard p-5 rounded-2xl border border-slateLine hover:border-sage/50 transition block">
                    <p class="text-xs font-medium text-slate-400">Active Courses</p>
                    <p class="text-2xl sm:text-3xl font-bold text-white mt-2">{{ $activeCoursesCount }}</p>
                    <p class="text-[11px] text-sageSoft mt-2">Manage courses &rarr;</p>
                </a>
            </div>

            <!-- Students Table -->
            <div class="bg-slateCard rounded-2xl border border-slateLine overflow-hidden">
                <div class="p-4 sm:p-5 border-b border-slateLine flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
                    <div>
                        <h2 class="text-sm sm:text-base font-bold text-white">Student Records</h2>
                        <p class="text-xs text-slate-400">Search, sort, edit, or remove records.</p>
                    </div>

                    <form method="GET" action="{{ route('students.index') }}" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 w-full lg:w-auto">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name, ID, or course..." class="w-full sm:w-56 px-3 py-2 bg-slateNight border border-slateLine rounded-xl text-xs text-white placeholder-slate-500 focus:outline-none focus:border-amberWarm">

                        <select name="sort_by" onchange="this.form.submit()" class="px-3 py-2 bg-slateNight border border-slateLine rounded-xl text-xs text-white focus:outline-none focus:border-amberWarm">
                            <option value="student_id" {{ request('sort_by') == 'student_id' ? 'selected' : '' }}>ID (Newest / Desc)</option>
                            <option value="name" {{ request('sort_by') == 'name' ? 'selected' : '' }}>Name (A-Z)</option>
                            <option value="gpa" {{ request('sort_by') == 'gpa' ? 'selected' : '' }}>GPA (Low-High)</option>
                        </select>

                        <button type="button" onclick="openAddModal()" class="px-3.5 py-2 bg-amberWarm text-slateNight rounded-xl text-xs font-extrabold hover:bg-amber-300 transition whitespace-nowrap">
                            + Add Student
                        </button>
                    </form>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse min-w-[620px]">
                        <thead>
                            <tr class="bg-slateNight/70 border-b border-slateLine text-[11px] font-semibold text-amberWarm uppercase tracking-wider">
                                <th class="py-3 px-4">Student ID</th>
                                <th class="py-3 px-4">Name</th>
                                <th class="py-3 px-4">Course</th>
                                <th class="py-3 px-4">GPA</th>
                                <th class="py-3 px-4">Status</th>
                                <th class="py-3 px-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slateLine/60 text-xs">
                            @forelse ($students as $student)
                                <tr class="hover:bg-slateRaised/40">
                                    <td class="py-3 px-4 font-mono font-semibold text-amberWarm whitespace-nowrap">{{ $student->student_id }}</td>
                                    <td class="py-3 px-4 font-semibold text-white">{{ $student->name }}</td>
                                    <td class="py-3 px-4 text-slate-300">{{ $student->course }}</td>
                                    <td class="py-3 px-4 font-semibold text-white whitespace-nowrap">{{ number_format((float) $student->gpa, 2) }}</td>
                                    <td class="py-3 px-4 whitespace-nowrap">
                                        <span class="px-2 py-0.5 rounded-full text-[11px] bg-slateNight text-sageSoft border border-sage/35">Active</span>
                                    </td>
                                    <td class="py-3 px-4 text-right space-x-1.5 whitespace-nowrap">
                                        <button type="button" onclick='openEditModal(@json($student->id), @json($student->student_id), @json($student->name), @json($student->course), @json($student->gpa))' class="px-2.5 py-1 text-xs font-medium text-slate-200 bg-slateNight hover:bg-slateRaised rounded-lg border border-slateLine">
                                            Edit
                                        </button>
                                        <form action="{{ route('students.destroy', $student->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" onclick="return confirm('Delete this student record?')" class="px-2.5 py-1 text-xs font-medium text-rose-200 bg-rose-950/60 hover:bg-rose-900/70 rounded-lg border border-rose-500/30">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-8 text-slate-400">No student records found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <!-- Add Student Modal -->
    <div id="addModal" class="fixed inset-0 bg-black/70 backdrop-blur-xs hidden flex items-center justify-center p-4 z-50">
        <div class="bg-slateCard rounded-2xl max-w-md w-full p-5 sm:p-6 border border-slateLine max-h-[90vh] overflow-y-auto">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-sm sm:text-base font-bold text-white">Add Student</h3>
                <button type="button" onclick="closeAddModal()" class="text-slate-400 hover:text-amberWarm text-xs font-semibold px-2 py-1">Close</button>
            </div>

            <form id="addStudentForm" action="{{ route('students.store') }}" method="POST" class="space-y-4 text-xs">
                @csrf
                <div>
                    <label class="block text-[11px] font-medium text-slate-300 mb-1">Student ID</label>
                    <input type="text" id="add_student_id" name="student_id" value="{{ old('student_id', $defaultStudentId) }}" required class="w-full px-3 py-2 bg-slateNight border border-slateLine rounded-xl text-white focus:outline-none focus:border-amberWarm">
                </div>

                <div>
                    <label class="block text-[11px] font-medium text-slate-300 mb-1">Full Name</label>
                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="Student full name" class="w-full px-3 py-2 bg-slateNight border border-slateLine rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-amberWarm">
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label class="block text-[11px] font-medium text-slate-300">Course</label>
                        <a href="{{ Route::has('students.courses') ? route('students.courses') : url('/courses') }}" class="text-[11px] text-sageSoft hover:underline">+ Add Course</a>
                    </div>
                    <select name="course" required class="w-full px-3 py-2 bg-slateNight border border-slateLine rounded-xl text-white focus:outline-none focus:border-amberWarm">
                        <option value="" disabled {{ old('course') ? '' : 'selected' }}>Select course</option>
                        @foreach ($availableCourses as $courseName)
                            <option value="{{ $courseName }}" {{ old('course') == $courseName ? 'selected' : '' }}>{{ $courseName }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-[11px] font-medium text-slate-300 mb-1">GPA ({{ $minGpaLabel }} - {{ $gpaScale }})</label>
                    <input type="text" inputmode="decimal" id="add_gpa" name="gpa" value="{{ old('gpa') }}" required placeholder="e.g. 1.75" oninput="cleanGpaInput(this)" class="w-full px-3 py-2 bg-slateNight border border-slateLine rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-amberWarm">
                </div>

                <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-2 pt-2">
                    <button type="button" onclick="closeAddModal()" class="w-full sm:w-auto px-4 py-2 bg-slateNight text-slate-300 border border-slateLine rounded-xl font-medium">Cancel</button>
                    <button type="submit" id="saveRecordBtn" class="w-full sm:w-auto px-4 py-2 bg-amberWarm text-slateNight rounded-xl font-extrabold hover:bg-amber-300">Save student</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Student Modal -->
    <div id="editModal" class="fixed inset-0 bg-black/70 backdrop-blur-xs hidden flex items-center justify-center p-4 z-50">
        <div class="bg-slateCard rounded-2xl max-w-md w-full p-5 sm:p-6 border border-slateLine max-h-[90vh] overflow-y-auto">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-sm sm:text-base font-bold text-white">Edit Student</h3>
                <button type="button" onclick="document.getElementById('editModal').classList.add('hidden')" class="text-slate-400 hover:text-amberWarm text-xs font-semibold px-2 py-1">Close</button>
            </div>

            <form id="editForm" method="POST" class="space-y-4 text-xs">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-[11px] font-medium text-slate-300 mb-1">Student ID (Prefix Locked)</label>
                    <input type="text" id="edit_student_id" name="student_id" required oninput="enforcePrefixLock(this)" class="w-full px-3 py-2 bg-slateNight border border-slateLine rounded-xl text-white focus:outline-none focus:border-amberWarm">
                </div>

                <div>
                    <label class="block text-[11px] font-medium text-slate-300 mb-1">Full Name</label>
                    <input type="text" id="edit_name" name="name" required class="w-full px-3 py-2 bg-slateNight border border-slateLine rounded-xl text-white focus:outline-none focus:border-amberWarm">
                </div>

                <div>
                    <label class="block text-[11px] font-medium text-slate-300 mb-1">Course</label>
                    <input type="text" id="edit_course" name="course" required class="w-full px-3 py-2 bg-slateNight border border-slateLine rounded-xl text-white focus:outline-none focus:border-amberWarm">
                </div>

                <div>
                    <label class="block text-[11px] font-medium text-slate-300 mb-1">GPA ({{ $minGpaLabel }} - {{ $gpaScale }})</label>
                    <input type="text" inputmode="decimal" id="edit_gpa" name="gpa" required oninput="cleanGpaInput(this)" class="w-full px-3 py-2 bg-slateNight border border-slateLine rounded-xl text-white focus:outline-none focus:border-amberWarm">
                </div>

                <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-2 pt-2">
                    <button type="button" onclick="document.getElementById('editModal').classList.add('hidden')" class="w-full sm:w-auto px-4 py-2 bg-slateNight text-slate-300 border border-slateLine rounded-xl font-medium">Cancel</button>
                    <button type="submit" class="w-full sm:w-auto px-4 py-2 bg-amberWarm text-slateNight rounded-xl font-extrabold hover:bg-amber-300">Save changes</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Admin Profile Modal -->
    <div id="profileModal" class="fixed inset-0 bg-black/70 backdrop-blur-xs {{ $openProfileModal ? '' : 'hidden' }} flex items-center justify-center p-4 z-50">
        <div class="bg-slateCard rounded-2xl max-w-md w-full p-5 sm:p-6 border border-slateLine space-y-4 max-h-[90vh] overflow-y-auto">
            <div class="flex justify-between items-center">
                <h3 class="text-sm sm:text-base font-bold text-white">Profile Settings</h3>
                <button type="button" onclick="document.getElementById('profileModal').classList.add('hidden')" class="text-slate-400 hover:text-amberWarm text-xs font-semibold px-2 py-1">Close</button>
            </div>

            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs">
                @csrf
                <div class="flex items-center space-x-3.5 p-3 bg-slateNight/90 rounded-xl border border-slateLine">
                    <div class="w-14 h-14 rounded-xl bg-slateRaised border border-amberWarm/40 flex items-center justify-center overflow-hidden shrink-0">
                        @if ($adminAvatar)
                            <img id="profilePreviewImg" src="{{ $adminAvatar }}" alt="Profile photo" class="w-full h-full object-cover">
                        @else
                            <span id="profilePreviewInitials" class="text-sm font-bold text-amberWarm">{{ $adminInitials }}</span>
                            <img id="profilePreviewImg" src="" alt="Profile photo" class="w-full h-full object-cover hidden">
                        @endif
                    </div>
                    <div class="space-y-1 min-w-0">
                        <p class="text-[11px] font-medium text-slate-300">Profile Photo</p>
                        <input type="file" id="avatar_photo" name="avatar_photo" accept="image/png,image/jpeg,image/webp,image/gif" onchange="previewProfilePhoto(this)" class="block w-full text-[11px] text-slate-300 file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border file:border-slateLine file:text-[11px] file:font-semibold file:bg-slateRaised file:text-amberWarm cursor-pointer">
                    </div>
                </div>

                <div>
                    <label class="block text-[11px] font-medium text-slate-300 mb-1">Name</label>
                    <input type="text" name="name" value="{{ old('name', $adminName) }}" required maxlength="120" class="w-full px-3 py-2 bg-slateNight border border-slateLine rounded-xl text-white focus:outline-none focus:border-amberWarm">
                </div>

                <div>
                    <label class="block text-[11px] font-medium text-slate-300 mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email', $adminEmail) }}" required maxlength="255" class="w-full px-3 py-2 bg-slateNight border border-slateLine rounded-xl text-white focus:outline-none focus:border-amberWarm">
                </div>

                <div class="pt-2 border-t border-slateLine space-y-3">
                    <p class="text-[11px] font-semibold text-slate-300">Change Password (Optional)</p>
                    <div>
                        <label class="block text-[11px] text-slate-400 mb-1">Current Password</label>
                        <input type="password" name="current_password" autocomplete="current-password" class="w-full px-3 py-2 bg-slateNight border border-slateLine rounded-xl text-white focus:outline-none focus:border-amberWarm">
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[11px] text-slate-400 mb-1">New Password</label>
                            <input type="password" name="new_password" autocomplete="new-password" class="w-full px-3 py-2 bg-slateNight border border-slateLine rounded-xl text-white focus:outline-none focus:border-amberWarm">
                        </div>
                        <div>
                            <label class="block text-[11px] text-slate-400 mb-1">Confirm Password</label>
                            <input type="password" name="new_password_confirmation" autocomplete="new-password" class="w-full px-3 py-2 bg-slateNight border border-slateLine rounded-xl text-white focus:outline-none focus:border-amberWarm">
                        </div>
                    </div>
                </div>

                <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-2 pt-2">
                    <button type="button" onclick="document.getElementById('profileModal').classList.add('hidden')" class="w-full sm:w-auto px-4 py-2 bg-slateNight text-slate-300 border border-slateLine rounded-xl font-medium">Cancel</button>
                    <button type="submit" class="w-full sm:w-auto px-4 py-2 bg-amberWarm text-slateNight rounded-xl font-extrabold hover:bg-amber-300">Save profile</button>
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
                saveBtn.textContent = 'Save student';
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
                lockedEditPrefix = @js($settings['student_id_prefix'] ?? 'STU-');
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
                        btn.textContent = 'Saving...';
                    }
                });
            }

            const now = new Date();
            const dateElement = document.getElementById('live-date');
            if (dateElement) {
                dateElement.textContent = now.toLocaleDateString('en-US', {
                    weekday: 'short',
                    month: 'short',
                    day: 'numeric'
                }).toUpperCase();
            }

            const hours = now.getHours();
            let greeting = 'Welcome';
            if (hours < 12) {
                greeting = 'Good morning';
            } else if (hours < 18) {
                greeting = 'Good afternoon';
            } else {
                greeting = 'Good evening';
            }

            const prefixElement = document.getElementById('live-greeting-prefix');
            const nameElement = document.getElementById('live-greeting-name');
            if (prefixElement) prefixElement.textContent = `${greeting}, `;
            if (nameElement) nameElement.textContent = @json($adminName);
        });
    </script>
</body>
</html>