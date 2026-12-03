<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduCore SaaS Student Directory</title>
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
        }
    </script>
</head>
<body class="bg-slateNight text-frostText font-sans antialiased h-screen overflow-hidden flex selection:bg-amberWarm/25 selection:text-amberWarm">
    @php
        $gpaScale = number_format((float)($settings['gpa_scale'] ?? 3.00), 2);
        $minGpaLabel = !empty($settings['data_integrity']) ? '1.00' : '0.00';
        $rawTerm = $settings['academic_term'] ?? 'Records space';
        $displayTerm = str_replace('AY 2026-2027', 'SY 2026-2027', $rawTerm);
        $authUser = \Illuminate\Support\Facades\Auth::user();
        $adminName = $adminName ?? session('admin_name', $authUser->admin_name ?? $authUser->name ?? 'Alex Davis');
        $adminEmail = $adminEmail ?? session('admin_email', $authUser->email ?? 'admin@educore.local');
        $adminAvatar = $adminAvatar ?? session('admin_avatar', $authUser->avatar ?? null);
        $adminInitials = $adminInitials ?? strtoupper(substr((string) $adminName, 0, 2));
        $openProfileModal = !empty($openProfileModal)
            || $errors->has('name')
            || $errors->has('email')
            || $errors->has('avatar_photo')
            || $errors->has('current_password')
            || $errors->has('new_password');
    @endphp

    <!-- Fixed Left Sidebar Navigation -->
    <aside class="relative w-64 h-full bg-gradient-to-b from-slateCard via-slateCard to-slateNight border-r border-slateLine flex-col justify-between hidden md:flex shrink-0 shadow-2xl z-20 overflow-hidden">
        <div class="pointer-events-none absolute inset-x-0 top-0 h-28 bg-[radial-gradient(circle_at_top_left,_rgba(251,191,36,0.1),_transparent_70%)]"></div>
        <svg class="pointer-events-none absolute top-16 right-3 w-12 h-12 text-amberWarm/15" viewBox="0 0 48 48" fill="none">
            <path d="M24 6V42M6 24H42M11.3 11.3L36.7 36.7M36.7 11.3L11.3 36.7" stroke="currentColor" stroke-width="1.3" stroke-linecap="round"/>
            <circle cx="24" cy="24" r="3" fill="currentColor"/>
        </svg>

        <div class="relative z-10">
            <div class="relative p-6 border-b border-slateLine flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-8 h-8 rounded-xl bg-slateNight border border-slateLine flex items-center justify-center text-amberWarm shadow-md shadow-black/30">
                        <div class="grid grid-cols-2 gap-0.5">
                            <span class="w-1.5 h-1.5 bg-amberWarm rounded-full"></span>
                            <span class="w-1.5 h-1.5 bg-sageSoft rounded-full"></span>
                            <span class="w-1.5 h-1.5 bg-sageSoft rounded-full"></span>
                            <span class="w-1.5 h-1.5 bg-amberWarm rounded-full"></span>
                        </div>
                    </div>
                    <span class="font-extrabold text-sm tracking-tight text-white">EduCore <span class="text-amberWarm">SaaS</span></span>
                </div>
                <span class="text-amberWarm/60 text-xs">&#10022;</span>
                <svg class="pointer-events-none absolute inset-x-0 -bottom-2.5 w-full h-5 overflow-visible" viewBox="0 0 256 20" preserveAspectRatio="none" fill="none">
                    <path d="M0 2Q42 14 85 2T170 2T256 2" stroke="#34D399" stroke-width="1" stroke-opacity="0.4"/>
                    <circle cx="42" cy="8" r="2.2" fill="#FBBF24"/>
                    <circle cx="42" cy="8" r="5" fill="#FBBF24" fill-opacity="0.18"/>
                    <circle cx="128" cy="8" r="2.2" fill="#E2E8F0"/>
                    <circle cx="128" cy="8" r="5" fill="#FBBF24" fill-opacity="0.18"/>
                    <circle cx="213" cy="8" r="2.2" fill="#FBBF24"/>
                    <circle cx="213" cy="8" r="5" fill="#FBBF24" fill-opacity="0.18"/>
                </svg>
            </div>

            <div class="p-4 pt-5">
                <div class="p-3 bg-slateNight/90 rounded-2xl border border-slateLine flex items-center justify-between text-xs shadow-inner shadow-black/30">
                    <div class="flex items-center space-x-2.5 min-w-0">
                        <div class="w-8 h-8 rounded-xl bg-slateRaised border border-amberWarm/35 flex items-center justify-center font-extrabold text-[10px] text-amberWarm shrink-0">EA</div>
                        <div class="min-w-0">
                            <p class="font-bold text-white leading-tight truncate">{{ $settings['workspace_name'] ?? session('workspace_name', 'EduCore Workspace') }}</p>
                            <p class="text-[10px] text-slate-400 font-medium mt-0.5 truncate">{{ $displayTerm }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="px-4 py-2">
                <div class="flex items-center justify-between px-3 mb-2">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Menu</p>
                    <span class="text-[10px] text-sageSoft/70">&#10052;</span>
                </div>
                <nav class="space-y-1">
                    <a href="{{ route('students.index') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-2xl text-slate-300 hover:bg-slateRaised/70 hover:text-white text-xs font-semibold transition">
                        <span>Dashboard</span>
                    </a>
                    <a href="{{ route('students.directory') }}" class="flex items-center justify-between px-3 py-2.5 rounded-2xl bg-slateRaised text-amberWarm font-bold text-xs border border-amberWarm/35 shadow-md shadow-black/25">
                        <div class="flex items-center space-x-3">
                            <span class="w-1.5 h-1.5 rounded-full bg-amberWarm"></span>
                            <span>Student Directory</span>
                        </div>
                        <span class="px-2 py-0.5 bg-slateNight text-amberWarm border border-slateLine rounded-lg text-[10px] font-bold">{{ $totalStudents ?? $students->count() }}</span>
                    </a>
                    <a href="{{ route('actions') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-2xl text-slate-300 hover:bg-slateRaised/70 hover:text-white text-xs font-semibold transition">
                        <span>Actions</span>
                    </a>
                </nav>
            </div>
        </div>

        <div class="relative z-10 p-4 border-t border-slateLine bg-slateNight/40 space-y-4">
            <div class="px-2">
                <p class="px-3 text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Manage</p>
                <a href="{{ route('settings') }}" class="flex items-center space-x-3 px-3 py-2 rounded-2xl text-slate-300 hover:bg-slateRaised/70 hover:text-white text-xs font-semibold transition">
                    <span>Settings</span>
                </a>
            </div>
            <div class="flex items-center justify-between p-3 bg-slateNight/95 border border-slateLine rounded-2xl shadow-md shadow-black/30">
                <div onclick="document.getElementById('profileModal').classList.remove('hidden')" class="flex items-center space-x-3 cursor-pointer min-w-0 flex-1">
                    @if (!empty($adminAvatar))
                        <img src="{{ $adminAvatar }}" alt="{{ $adminName }}" class="w-8 h-8 rounded-full object-cover border border-amberWarm/50 shrink-0">
                    @else
                        <div class="w-8 h-8 rounded-full bg-slateRaised border border-amberWarm/50 text-amberWarm font-bold flex items-center justify-center text-xs shrink-0">
                            {{ $adminInitials }}
                        </div>
                    @endif
                    <div class="min-w-0">
                        <p class="text-xs font-bold text-white truncate">{{ $adminName }}</p>
                        <p class="text-[10px] text-slate-400 font-medium truncate">Administrator</p>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" title="Log out" class="p-1.5 text-slate-400 hover:text-rose-300 hover:bg-rose-950/50 rounded-xl transition shrink-0 ml-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Scrollable Right Main Content Wrapper -->
    <main class="relative flex-1 h-full flex flex-col min-w-0 overflow-hidden bg-slateNight">
        <div class="pointer-events-none fixed inset-0 bg-[radial-gradient(ellipse_at_top,_rgba(52,211,153,0.09),_transparent_62%),radial-gradient(ellipse_at_bottom,_rgba(251,191,36,0.06),_transparent_60%)] z-0"></div>
        <canvas id="rightPanelSnow" class="pointer-events-none absolute inset-0 w-full h-full z-0"></canvas>
        <div class="pointer-events-none absolute inset-x-0 bottom-0 h-14 z-10 overflow-hidden">
            <svg class="w-full h-full" viewBox="0 0 1440 80" preserveAspectRatio="none" fill="none">
                <path d="M0 42C240 16 480 62 760 36C1020 12 1240 54 1440 28V80H0V42Z" fill="#1B2A38" fill-opacity="0.55"/>
                <path d="M0 56C320 38 620 70 960 48C1180 34 1330 62 1440 50V80H0V56Z" fill="#E2E8F0" fill-opacity="0.08"/>
            </svg>
        </div>

        <header class="relative z-10 bg-slateNight/90 backdrop-blur-md border-b border-slateLine h-16 flex items-center justify-between px-8 shrink-0 shadow-lg shadow-black/25">
            <div class="flex items-center space-x-3">
                <a href="{{ route('students.index') }}" class="inline-flex items-center space-x-1.5 px-3 py-1.5 rounded-xl bg-slateCard hover:bg-slateRaised text-slate-200 border border-slateLine text-xs font-bold transition">
                    <span>&larr;</span>
                    <span>Dashboard</span>
                </a>
                <div class="text-xs text-slate-400 font-medium">Records / <span class="text-amberWarm font-semibold">Directory</span></div>
            </div>
            @if (!empty($adminAvatar))
                <img onclick="document.getElementById('profileModal').classList.remove('hidden')" src="{{ $adminAvatar }}" alt="{{ $adminName }}" class="w-8 h-8 rounded-xl object-cover border border-amberWarm/50 shadow-md cursor-pointer">
            @else
                <div onclick="document.getElementById('profileModal').classList.remove('hidden')" class="w-8 h-8 rounded-xl bg-amberWarm text-slateNight font-extrabold text-xs flex items-center justify-center shadow-md shadow-amberWarm/15 cursor-pointer">
                    {{ $adminInitials }}
                </div>
            @endif
        </header>

        <div class="relative z-10 flex-1 overflow-y-auto p-6 md:p-8 space-y-6 pb-16">
            @if (session('success'))
                <div class="p-4 bg-slateCard/95 border border-sage/40 rounded-2xl text-xs font-semibold text-sageSoft shadow-lg">
                    {{ session('success') }}
                </div>
            @endif
            @if ($errors->any())
                <div class="p-4 bg-rose-950/70 border border-rose-500/40 rounded-2xl text-xs text-rose-200 shadow-lg">
                    <ul class="list-disc pl-4 space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-gradient-to-r from-slateCard via-slateRaised to-slateCard/95 backdrop-blur-md rounded-3xl border border-slateLine shadow-2xl shadow-black/35 p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <p class="text-[10px] font-extrabold uppercase tracking-widest text-amberWarm">Student Records</p>
                    <h1 class="text-xl md:text-2xl font-extrabold text-white mt-0.5">Student Directory</h1>
                    <p class="text-xs text-slate-300 mt-0.5">Browse, search, check details, or clean up student entries.</p>
                </div>
                <div class="flex items-center gap-2">
                    <span id="selectedCountBadge" class="px-3 py-1.5 bg-slateNight text-amberWarm border border-slateLine rounded-xl text-xs font-bold">0 selected</span>
                    <button type="button" id="bulkDeleteBtn" onclick="deleteSelectedStudents()" disabled class="px-3.5 py-2 bg-rose-950/70 text-rose-200 border border-rose-500/40 rounded-xl text-xs font-bold hover:bg-rose-900/70 transition disabled:opacity-40 disabled:cursor-not-allowed">
                        Delete Selected
                    </button>
                </div>
            </div>

            <div class="bg-gradient-to-b from-slateCard/95 to-slateNight/95 backdrop-blur-md rounded-3xl border border-slateLine shadow-2xl shadow-black/35 overflow-hidden">
                <div class="p-6 border-b border-slateLine flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <h2 class="text-sm font-bold text-white">Enrolled Students</h2>
                        <span id="visibleCountLabel" class="text-[11px] text-slate-400"></span>
                    </div>
                    <form method="GET" action="{{ route('students.directory') }}" class="flex flex-wrap items-center gap-2">
                        <div class="relative">
                            <input type="text" id="directorySearchInput" name="search" value="{{ request('search') }}" placeholder="Search ID, name, or course..." oninput="filterDirectoryRows()" class="px-3.5 py-2 bg-slateNight/85 border border-slateLine rounded-xl text-xs text-white placeholder-slate-400 shadow-inner focus:outline-none focus:ring-2 focus:ring-amberWarm/35 w-64">
                        </div>
                        <button type="submit" class="px-4 py-2 bg-amberWarm text-slateNight rounded-xl text-xs font-extrabold hover:bg-amber-300 transition shadow-md shadow-amberWarm/15">
                            Search
                        </button>
                        <button type="button" id="goBackSearchBtn" onclick="resetDirectorySearch()" class="{{ request()->filled('search') ? '' : 'hidden ' }}px-3 py-2 bg-slateNight text-amberWarm border border-amberWarm/40 rounded-xl text-xs font-bold hover:bg-slateRaised transition inline-flex items-center space-x-1">
                            <span>&larr; Go Back</span>
                        </button>
                    </form>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-slateNight/85 border-b border-slateLine text-[10px] font-bold text-amberWarm uppercase tracking-wider">
                                <th class="py-3.5 px-4 w-10 text-center">
                                    <input type="checkbox" id="selectAllStudents" onchange="toggleSelectAll(this)" class="rounded border-slateLine bg-slateNight text-amberWarm focus:ring-amberWarm/35 cursor-pointer">
                                </th>
                                <th class="py-3.5 px-4">Student ID</th>
                                <th class="py-3.5 px-4">Full Name</th>
                                <th class="py-3.5 px-4">Course</th>
                                <th class="py-3.5 px-4">GPA</th>
                                <th class="py-3.5 px-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="directoryTableBody" class="divide-y divide-slateLine/60">
                            @forelse ($students as $student)
                                <tr class="directory-row hover:bg-slateRaised/50 transition" data-search="{{ strtolower(($student->student_id ?? '') . ' ' . ($student->name ?? '') . ' ' . ($student->course ?? '')) }}">
                                    <td class="py-4 px-4 text-center">
                                        <input type="checkbox" value="{{ $student->id }}" onchange="updateSelectionCount()" class="student-row-checkbox rounded border-slateLine bg-slateNight text-amberWarm focus:ring-amberWarm/35 cursor-pointer">
                                    </td>
                                    <td class="py-4 px-4 font-mono font-semibold text-amberWarm">{{ $student->student_id }}</td>
                                    <td class="py-4 px-4 font-bold text-white">{{ $student->name }}</td>
                                    <td class="py-4 px-4 text-slate-300 font-medium">{{ $student->course }}</td>
                                    <td class="py-4 px-4 font-extrabold text-amberWarm">{{ number_format((float) $student->gpa, 2) }}</td>
                                    <td class="py-4 px-4 text-right space-x-1.5 whitespace-nowrap">
                                        <button type="button" onclick="openViewModal(@js($student->student_id), @js($student->name), @js($student->course), @js(number_format((float) $student->gpa, 2)))" class="px-2.5 py-1 bg-slateNight hover:bg-slateRaised text-slate-200 border border-slateLine rounded-lg text-[11px] font-bold transition">
                                            View
                                        </button>
                                        <button type="button" onclick="openEditModal(@js($student->id), @js($student->student_id), @js($student->name), @js($student->course), @js($student->gpa))" class="px-2.5 py-1 bg-slateNight hover:bg-slateRaised text-amberWarm border border-slateLine rounded-lg text-[11px] font-bold transition">
                                            Edit
                                        </button>
                                        <form action="{{ route('students.destroy', $student->id) }}" method="POST" class="inline" onsubmit="return confirm('Delete this student record?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-2.5 py-1 bg-rose-950/60 hover:bg-rose-900/70 text-rose-200 border border-rose-500/40 rounded-lg text-[11px] font-bold transition">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr id="emptyDirectoryRow">
                                    <td colspan="6" class="py-8 text-center text-slate-400">No student records match that filter.</td>
                                </tr>
                            @endforelse
                            <tr id="noFilterMatchRow" class="hidden">
                                <td colspan="6" class="py-8 text-center text-slate-400">
                                    No matching student found.
                                    <button type="button" onclick="resetDirectorySearch()" class="ml-2 text-amberWarm font-bold underline">Go back to all students</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <!-- View Student Modal -->
    <div id="viewModal" class="fixed inset-0 bg-black/65 backdrop-blur-sm hidden flex items-center justify-center p-4 z-50">
        <div class="bg-slateCard rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slateLine space-y-4">
            <div class="flex justify-between items-center">
                <h3 class="text-base font-bold text-white">Student details</h3>
                <button type="button" onclick="document.getElementById('viewModal').classList.add('hidden')" class="text-slate-400 hover:text-amberWarm text-sm font-bold">X</button>
            </div>
            <div class="p-4 bg-slateNight/85 rounded-2xl border border-slateLine space-y-2 text-xs">
                <p><span class="font-bold text-amberWarm">Student ID:</span> <span id="view_student_id" class="font-mono font-bold text-white"></span></p>
                <p><span class="font-bold text-amberWarm">Full Name:</span> <span id="view_name" class="font-bold text-white"></span></p>
                <p><span class="font-bold text-amberWarm">Course:</span> <span id="view_course" class="font-semibold text-slate-200"></span></p>
                <p><span class="font-bold text-amberWarm">GPA:</span> <span id="view_gpa" class="font-extrabold text-amberWarm"></span></p>
            </div>
            <div class="flex justify-end">
                <button type="button" onclick="document.getElementById('viewModal').classList.add('hidden')" class="px-4 py-2 bg-amberWarm text-slateNight rounded-xl text-xs font-extrabold">Close</button>
            </div>
        </div>
    </div>

    <!-- Edit Student Modal -->
    <div id="editModal" class="fixed inset-0 bg-black/65 backdrop-blur-sm hidden flex items-center justify-center p-4 z-50">
        <div class="bg-slateCard rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slateLine">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-base font-bold text-white">Edit student</h3>
                <button type="button" onclick="document.getElementById('editModal').classList.add('hidden')" class="text-slate-400 hover:text-amberWarm text-sm font-bold">X</button>
            </div>
            <form id="editForm" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-[11px] font-bold text-amberWarm uppercase tracking-wider mb-1">Student ID (Prefix Locked)</label>
                    <input type="text" id="edit_student_id" name="student_id" required oninput="enforcePrefixLock(this)" class="w-full px-3 py-2 bg-slateNight/85 border border-slateLine rounded-xl text-xs text-white focus:outline-none focus:ring-2 focus:ring-amberWarm/35 shadow-inner">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-amberWarm uppercase tracking-wider mb-1">Full Name</label>
                    <input type="text" id="edit_name" name="name" required class="w-full px-3 py-2 bg-slateNight/85 border border-slateLine rounded-xl text-xs text-white focus:outline-none focus:ring-2 focus:ring-amberWarm/35 shadow-inner">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-amberWarm uppercase tracking-wider mb-1">Course</label>
                    <input type="text" id="edit_course" name="course" required placeholder="e.g. BSIT" class="w-full px-3 py-2 bg-slateNight/85 border border-slateLine rounded-xl text-xs text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-amberWarm/35 shadow-inner">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-amberWarm uppercase tracking-wider mb-1">GPA ({{ $minGpaLabel }} - {{ $gpaScale }})</label>
                    <input type="text" inputmode="decimal" id="edit_gpa" name="gpa" required oninput="cleanGpaInput(this)" class="w-full px-3 py-2 bg-slateNight/85 border border-slateLine rounded-xl text-xs text-white focus:outline-none focus:ring-2 focus:ring-amberWarm/35 shadow-inner">
                </div>
                <div class="flex justify-end space-x-3 pt-2">
                    <button type="button" onclick="document.getElementById('editModal').classList.add('hidden')" class="px-4 py-2 bg-slateNight text-slate-200 border border-slateLine rounded-xl text-xs font-semibold">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-amberWarm text-slateNight rounded-xl text-xs font-extrabold hover:bg-amber-300 transition shadow-sm">Save changes</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Admin Profile Modal -->
    <div id="profileModal" class="fixed inset-0 bg-black/65 backdrop-blur-sm {{ $openProfileModal ? '' : 'hidden' }} flex items-center justify-center p-4 z-50">
        <div class="bg-slateCard rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slateLine space-y-5 max-h-[90vh] overflow-y-auto">
            <div class="flex justify-between items-center">
                <h3 class="text-base font-bold text-white">Admin profile</h3>
                <button type="button" onclick="document.getElementById('profileModal').classList.add('hidden')" class="text-slate-400 hover:text-amberWarm text-sm font-bold">X</button>
            </div>
            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div class="flex items-center space-x-4 p-3.5 bg-slateNight/85 rounded-2xl border border-slateLine">
                    <div class="w-16 h-16 rounded-2xl bg-slateRaised border border-amberWarm/40 flex items-center justify-center overflow-hidden shrink-0">
                        @if (!empty($adminAvatar))
                            <img id="profilePreviewImg" src="{{ $adminAvatar }}" alt="Profile photo" class="w-full h-full object-cover">
                        @else
                            <span id="profilePreviewInitials" class="text-sm font-extrabold text-amberWarm">{{ $adminInitials }}</span>
                            <img id="profilePreviewImg" src="" alt="Profile photo" class="w-full h-full object-cover hidden">
                        @endif
                    </div>
                    <div class="space-y-1.5 min-w-0">
                        <p class="text-[11px] font-bold text-amberWarm uppercase tracking-wider">Profile photo</p>
                        <input type="file" id="avatar_photo" name="avatar_photo" accept="image/png,image/jpeg,image/webp,image/gif" onchange="previewProfilePhoto(this)" class="block w-full text-[11px] text-slate-300 file:mr-2.5 file:py-1.5 file:px-3 file:rounded-xl file:border file:border-slateLine file:text-[11px] file:font-bold file:bg-slateNight file:text-amberWarm hover:file:bg-slateRaised cursor-pointer">
                    </div>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-amberWarm uppercase tracking-wider mb-1">Name</label>
                    <input type="text" name="name" value="{{ old('name', $adminName) }}" required maxlength="120" class="w-full px-3.5 py-2.5 bg-slateNight/85 border border-slateLine rounded-xl text-xs text-white focus:outline-none focus:ring-2 focus:ring-amberWarm/35 shadow-inner">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-amberWarm uppercase tracking-wider mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email', $adminEmail) }}" required maxlength="255" class="w-full px-3.5 py-2.5 bg-slateNight/85 border border-slateLine rounded-xl text-xs text-white focus:outline-none focus:ring-2 focus:ring-amberWarm/35 shadow-inner">
                </div>
                <div class="pt-2 border-t border-slateLine space-y-3">
                    <div class="flex items-center justify-between">
                        <p class="text-[11px] font-bold text-amberWarm uppercase tracking-wider">Change Password</p>
                        <span class="text-[10px] text-slate-400">Optional</span>
                    </div>
                    <div>
                        <label class="block text-[10px] font-semibold text-slate-300 mb-1">Current Password</label>
                        <input type="password" name="current_password" autocomplete="current-password" placeholder="Required only when setting a new password" class="w-full px-3.5 py-2 bg-slateNight/85 border border-slateLine rounded-xl text-xs text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-amberWarm/35 shadow-inner">
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[10px] font-semibold text-slate-300 mb-1">New Password</label>
                            <input type="password" name="new_password" autocomplete="new-password" placeholder="Min. 8 characters" class="w-full px-3.5 py-2 bg-slateNight/85 border border-slateLine rounded-xl text-xs text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-amberWarm/35 shadow-inner">
                        </div>
                        <div>
                            <label class="block text-[10px] font-semibold text-slate-300 mb-1">Confirm Password</label>
                            <input type="password" name="new_password_confirmation" autocomplete="new-password" placeholder="Repeat new password" class="w-full px-3.5 py-2 bg-slateNight/85 border border-slateLine rounded-xl text-xs text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-amberWarm/35 shadow-inner">
                        </div>
                    </div>
                </div>
                <div class="flex items-center justify-between pt-2 border-t border-slateLine">
                    <button type="submit" form="logoutModalForm" class="px-4 py-2 bg-rose-950/70 text-rose-200 border border-rose-500/40 rounded-xl text-xs font-bold hover:bg-rose-900/70 transition">Log out</button>
                    <div class="flex space-x-2">
                        <button type="button" onclick="document.getElementById('profileModal').classList.add('hidden')" class="px-4 py-2 bg-slateNight text-slate-200 border border-slateLine rounded-xl text-xs font-semibold">Cancel</button>
                        <button type="submit" class="px-4 py-2 bg-amberWarm text-slateNight rounded-xl text-xs font-extrabold hover:bg-amber-300 transition shadow-sm">Save profile</button>
                    </div>
                </div>
            </form>
            <form id="logoutModalForm" action="{{ route('logout') }}" method="POST" class="hidden">@csrf</form>
        </div>
    </div>

    <script>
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

        let lockedEditPrefix = 'STU-';

        function toggleSelectAll(masterCheckbox) {
            const checkboxes = document.querySelectorAll('.student-row-checkbox');
            checkboxes.forEach((cb) => {
                const row = cb.closest('tr');
                if (row && !row.classList.contains('hidden')) {
                    cb.checked = masterCheckbox.checked;
                }
            });
            updateSelectionCount();
        }

        function updateSelectionCount() {
            const checked = Array.from(document.querySelectorAll('.student-row-checkbox:checked')).filter((cb) => {
                const row = cb.closest('tr');
                return row && !row.classList.contains('hidden');
            });
            const badge = document.getElementById('selectedCountBadge');
            const bulkBtn = document.getElementById('bulkDeleteBtn');
            if (badge) badge.textContent = `${checked.length} selected`;
            if (bulkBtn) bulkBtn.disabled = checked.length === 0;
        }

        async function deleteSelectedStudents() {
            const checked = Array.from(document.querySelectorAll('.student-row-checkbox:checked')).filter((cb) => {
                const row = cb.closest('tr');
                return row && !row.classList.contains('hidden');
            });
            if (checked.length === 0) return;
            if (!confirm(`Delete ${checked.length} selected student record(s)?`)) return;
            const csrfToken = document.querySelector('input[name="_token"]')?.value || '';
            const results = await Promise.allSettled(checked.map((cb) => {
                const formData = new URLSearchParams();
                formData.append('_token', csrfToken);
                formData.append('_method', 'DELETE');
                return fetch(`/students/${cb.value}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: formData.toString(),
                }).then((res) => {
                    if (!res.ok) throw new Error(`HTTP ${res.status}`);
                });
            }));
            const failed = results.filter((r) => r.status === 'rejected').length;
            if (failed > 0) {
                alert(`${failed} record(s) could not be deleted. Refreshing list.`);
            }
            window.location.reload();
        }

        function filterDirectoryRows() {
            const input = document.getElementById('directorySearchInput');
            const query = String(input?.value || '').trim().toLowerCase();
            const rows = document.querySelectorAll('.directory-row');
            const backBtn = document.getElementById('goBackSearchBtn');
            const noMatchRow = document.getElementById('noFilterMatchRow');
            const countLabel = document.getElementById('visibleCountLabel');

            let shown = 0;
            rows.forEach((row) => {
                const haystack = String(row.getAttribute('data-search') || '');
                const matches = query === '' || haystack.includes(query);
                row.classList.toggle('hidden', !matches);
                if (!matches) {
                    const cb = row.querySelector('.student-row-checkbox');
                    if (cb) cb.checked = false;
                } else {
                    shown++;
                }
            });

            if (backBtn) {
                const hasServerSearch = new URLSearchParams(window.location.search).has('search');
                backBtn.classList.toggle('hidden', query === '' && !hasServerSearch);
            }
            if (noMatchRow) {
                noMatchRow.classList.toggle('hidden', !(rows.length > 0 && shown === 0));
            }
            if (countLabel) {
                countLabel.textContent = query !== '' ? `Showing ${shown} of ${rows.length}` : '';
            }
            const selectAll = document.getElementById('selectAllStudents');
            if (selectAll) selectAll.checked = false;
            updateSelectionCount();
        }

        function resetDirectorySearch() {
            const input = document.getElementById('directorySearchInput');
            if (input) input.value = '';
            const params = new URLSearchParams(window.location.search);
            if (params.has('search')) {
                params.delete('search');
                const nextUrl = window.location.pathname + (params.toString() ? `?${params.toString()}` : '');
                window.location.href = nextUrl;
                return;
            }
            filterDirectoryRows();
        }

        function openViewModal(studentId, name, course, gpa) {
            document.getElementById('view_student_id').textContent = studentId;
            document.getElementById('view_name').textContent = name;
            document.getElementById('view_course').textContent = course;
            document.getElementById('view_gpa').textContent = gpa;
            document.getElementById('viewModal').classList.remove('hidden');
        }

        function cleanGpaInput(input) {
            let val = String(input.value || '').replace(/[^0-9.]/g, '');
            const parts = val.split('.');
            if (parts.length > 2) val = parts.shift() + '.' + parts.join('');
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

        document.addEventListener('DOMContentLoaded', filterDirectoryRows);
    </script>
</body>
</html>