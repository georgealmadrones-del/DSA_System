<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduCore Workspace Settings</title>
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
        $currentWorkspaceName = $settings['workspace_name'] ?? session('workspace_name', 'EduCore Workspace');
        $rawTerm = $settings['academic_term'] ?? '1st Semester SY 2026-2027';
        $currentTerm = str_replace('AY 2026-2027', 'SY 2026-2027', $rawTerm);
        $currentScale = number_format((float) ($settings['gpa_scale'] ?? 3.00), 2);
        $currentPrefix = $settings['student_id_prefix'] ?? 'STU-';
        $dataIntegrityOn = !empty($settings['data_integrity']);
        $auditTelemetryOn = !empty($settings['audit_telemetry']);
        $displayAdminName = $adminName ?? session('admin_name', 'Alex Davis');
        $displayAdminEmail = $adminEmail ?? session('admin_email', 'admin@educore.local');
        $displayAdminAvatar = $adminAvatar ?? session('admin_avatar');
        $displayAdminInitials = $adminInitials ?? strtoupper(substr((string) $displayAdminName, 0, 2));
        $termOptions = [
            '1st Semester SY 2026-2027',
            '2nd Semester SY 2026-2027',
            'Midyear / Summer 2027',
            'Fall 2026-2027',
            'Spring 2027',
        ];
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
                    <span class="font-extrabold text-sm tracking-tight text-white">EduCore <span class="text-amberWarm">App</span></span>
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
                            <p class="font-bold text-white leading-tight truncate">{{ $currentWorkspaceName }}</p>
                            <p class="text-[10px] text-slate-400 font-medium mt-0.5 truncate">{{ $currentTerm }}</p>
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
                    <a href="{{ route('students.directory') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-2xl text-slate-300 hover:bg-slateRaised/70 hover:text-white text-xs font-semibold transition">
                        <span>Student Directory</span>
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
                <a href="{{ route('settings') }}" class="flex items-center space-x-3 px-3 py-2 rounded-2xl bg-slateRaised text-amberWarm font-bold text-xs border border-amberWarm/35 shadow-md shadow-black/25">
                    <span class="w-1.5 h-1.5 rounded-full bg-amberWarm"></span>
                    <span>Settings</span>
                </a>
            </div>

            <div class="flex items-center justify-between p-3 bg-slateNight/95 border border-slateLine rounded-2xl shadow-md shadow-black/30">
                <div onclick="document.getElementById('profileModal').classList.remove('hidden')" class="flex items-center space-x-3 cursor-pointer min-w-0 flex-1">
                    @if (!empty($displayAdminAvatar))
                        <img src="{{ $displayAdminAvatar }}" alt="{{ $displayAdminName }}" class="w-8 h-8 rounded-full object-cover border border-amberWarm/50 shrink-0">
                    @else
                        <div class="w-8 h-8 rounded-full bg-slateRaised border border-amberWarm/50 text-amberWarm font-bold flex items-center justify-center text-xs shrink-0">
                            {{ $displayAdminInitials }}
                        </div>
                    @endif
                    <div class="min-w-0">
                        <p class="text-xs font-bold text-white truncate">{{ $displayAdminName }}</p>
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

        <header class="relative z-10 bg-slateNight/90 backdrop-blur-md border-b border-slateLine h-16 flex items-center justify-between px-4 sm:px-8 shrink-0 shadow-lg shadow-black/25">
            <svg class="pointer-events-none absolute inset-x-0 -bottom-2.5 w-full h-5 z-20 overflow-visible" viewBox="0 0 1200 20" preserveAspectRatio="none" fill="none">
                <path d="M0 2Q150 15 300 2T600 2T900 2T1200 2" stroke="#34D399" stroke-width="1.1" stroke-opacity="0.4"/>
                <circle cx="150" cy="9.5" r="2.5" fill="#FBBF24"/>
                <circle cx="150" cy="9.5" r="5.5" fill="#FBBF24" fill-opacity="0.16"/>
                <circle cx="450" cy="9.5" r="2.5" fill="#E2E8F0"/>
                <circle cx="450" cy="9.5" r="5.5" fill="#FBBF24" fill-opacity="0.16"/>
                <circle cx="750" cy="9.5" r="2.5" fill="#FBBF24"/>
                <circle cx="750" cy="9.5" r="5.5" fill="#FBBF24" fill-opacity="0.16"/>
                <circle cx="1050" cy="9.5" r="2.5" fill="#E2E8F0"/>
                <circle cx="1050" cy="9.5" r="5.5" fill="#FBBF24" fill-opacity="0.16"/>
            </svg>

            <div class="text-xs text-slate-400 font-medium">Manage / <span class="text-amberWarm font-semibold">Settings</span></div>
            <div class="flex items-center space-x-3">
                @if (!empty($displayAdminAvatar))
                    <img onclick="document.getElementById('profileModal').classList.remove('hidden')" src="{{ $displayAdminAvatar }}" alt="{{ $displayAdminName }}" class="w-8 h-8 rounded-xl object-cover border border-amberWarm/50 shadow-md cursor-pointer">
                @else
                    <div onclick="document.getElementById('profileModal').classList.remove('hidden')" class="w-8 h-8 rounded-xl bg-amberWarm text-slateNight font-extrabold text-xs flex items-center justify-center shadow-md shadow-amberWarm/15 cursor-pointer">
                        {{ $displayAdminInitials }}
                    </div>
                @endif
            </div>
        </header>

        <div class="relative z-10 flex-1 overflow-y-auto p-6 md:p-8 space-y-6 max-w-5xl pb-16">
            <div>
                <h1 class="text-2xl font-extrabold tracking-tight text-white">Workspace Settings</h1>
                <p class="text-xs text-slate-300 mt-0.5">Set your school term, GPA scale, student ID format, and export options.</p>
            </div>

            @if (session('success'))
                <div class="p-4 bg-slateCard/95 border border-sage/40 text-sageSoft text-xs font-bold rounded-2xl shadow-lg">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="p-4 bg-rose-950/70 border border-rose-500/40 text-rose-200 text-xs rounded-2xl shadow-lg">
                    <ul class="list-disc pl-4 space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('settings.update') }}" method="POST" class="bg-gradient-to-b from-slateCard/95 to-slateNight/95 backdrop-blur-md rounded-3xl border border-slateLine shadow-2xl shadow-black/35 p-6 sm:p-8 space-y-8">
                @csrf

                <div>
                    <h3 class="text-xs font-bold text-amberWarm uppercase tracking-wider mb-4">General</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-[11px] font-bold text-slate-300 uppercase tracking-wider mb-1">Workspace Name</label>
                            <input type="text" name="workspace_name" value="{{ old('workspace_name', $currentWorkspaceName) }}" required class="w-full px-3.5 py-2.5 bg-slateNight/85 border border-slateLine rounded-xl text-xs text-white shadow-inner focus:outline-none focus:ring-2 focus:ring-amberWarm/35">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-300 uppercase tracking-wider mb-1">Current Term</label>
                            <select name="academic_term" class="w-full px-3.5 py-2.5 bg-slateNight/85 border border-slateLine rounded-xl text-xs text-white font-medium shadow-inner focus:outline-none">
                                @if (!in_array($currentTerm, $termOptions, true))
                                    <option value="{{ $currentTerm }}" selected>{{ $currentTerm }}</option>
                                @endif
                                @foreach ($termOptions as $termOption)
                                    <option value="{{ $termOption }}" {{ old('academic_term', $currentTerm) === $termOption ? 'selected' : '' }}>
                                        {{ $termOption }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="pt-6 border-t border-slateLine">
                    <h3 class="text-xs font-bold text-amberWarm uppercase tracking-wider mb-4">Grading &amp; IDs</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-[11px] font-bold text-slate-300 uppercase tracking-wider mb-1">GPA Scale</label>
                            <select name="gpa_scale" class="w-full px-3.5 py-2.5 bg-slateNight/85 border border-slateLine rounded-xl text-xs text-white font-medium shadow-inner focus:outline-none">
                                <option value="3.00" {{ old('gpa_scale', $currentScale) === '3.00' ? 'selected' : '' }}>3.00 Scale</option>
                                <option value="4.00" {{ old('gpa_scale', $currentScale) === '4.00' ? 'selected' : '' }}>4.00 Scale</option>
                                <option value="5.00" {{ old('gpa_scale', $currentScale) === '5.00' ? 'selected' : '' }}>5.00 Scale</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-300 uppercase tracking-wider mb-1">Default Student ID Prefix</label>
                            <input type="text" name="student_id_prefix" value="{{ old('student_id_prefix', $currentPrefix) }}" required class="w-full px-3.5 py-2.5 bg-slateNight/85 border border-slateLine rounded-xl text-xs text-white shadow-inner focus:outline-none focus:ring-2 focus:ring-amberWarm/35">
                        </div>
                    </div>
                </div>

                <div class="pt-6 border-t border-slateLine">
                    <h3 class="text-xs font-bold text-amberWarm uppercase tracking-wider mb-4">Records &amp; Logs</h3>
                    <div class="space-y-4">
                        <label class="flex items-start space-x-3 cursor-pointer">
                            <input type="checkbox" name="data_integrity" value="1" {{ old('data_integrity', $dataIntegrityOn) ? 'checked' : '' }} class="mt-0.5 rounded border-slateLine bg-slateNight text-amberWarm focus:ring-amberWarm/35">
                            <div>
                                <p class="text-xs font-bold text-white">Prevent Duplicate IDs &amp; Check GPA Range</p>
                                <p class="text-[11px] text-slate-400">Make sure student IDs stay unique in this workspace and GPA values fit the selected scale.</p>
                            </div>
                        </label>
                        <label class="flex items-start space-x-3 cursor-pointer">
                            <input type="checkbox" name="audit_telemetry" value="1" {{ old('audit_telemetry', $auditTelemetryOn) ? 'checked' : '' }} class="mt-0.5 rounded border-slateLine bg-slateNight text-amberWarm focus:ring-amberWarm/35">
                            <div>
                                <p class="text-xs font-bold text-white">Log Workspace Changes</p>
                                <p class="text-[11px] text-slate-400">Keep a history of student edits, course updates, and settings changes in Actions.</p>
                            </div>
                        </label>
                    </div>
                </div>

                <div class="pt-6 border-t border-slateLine flex items-center justify-between gap-4">
                    <div>
                        <h3 class="text-xs font-bold text-amberWarm uppercase tracking-wider">Export</h3>
                        <p class="text-[11px] text-slate-400 mt-0.5">Download a CSV copy of current student records.</p>
                    </div>
                    <a href="{{ Route::has('settings.export.csv') ? route('settings.export.csv') : url('/settings/export-csv') }}" class="px-4 py-2 bg-slateNight hover:bg-slateRaised border border-slateLine rounded-xl text-xs font-semibold text-white transition shadow-sm shrink-0">
                        Export CSV
                    </a>
                </div>

                <div class="pt-6 border-t border-slateLine flex justify-end">
                    <button type="submit" class="px-6 py-3 bg-amberWarm text-slateNight rounded-xl text-xs font-extrabold hover:bg-amber-300 transition shadow-md shadow-amberWarm/15">
                        Save Changes
                    </button>
                </div>
            </form>
        </div>
    </main>

    <!-- Admin Profile Modal -->
    <div id="profileModal" class="fixed inset-0 bg-black/65 backdrop-blur-sm {{ !empty($openProfileModal) ? '' : 'hidden' }} flex items-center justify-center p-4 z-50">
        <div class="bg-slateCard rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slateLine space-y-5 max-h-[90vh] overflow-y-auto">
            <div class="flex justify-between items-center">
                <h3 class="text-base font-bold text-white">Admin profile</h3>
                <button type="button" onclick="document.getElementById('profileModal').classList.add('hidden')" class="text-slate-400 hover:text-amberWarm text-sm font-bold">X</button>
            </div>

            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf

                <div class="flex items-center space-x-4 p-3.5 bg-slateNight/85 rounded-2xl border border-slateLine">
                    <div class="w-16 h-16 rounded-2xl bg-slateRaised border border-amberWarm/40 flex items-center justify-center overflow-hidden shrink-0">
                        @if (!empty($displayAdminAvatar))
                            <img id="profilePreviewImg" src="{{ $displayAdminAvatar }}" alt="Profile photo" class="w-full h-full object-cover">
                        @else
                            <span id="profilePreviewInitials" class="text-sm font-extrabold text-amberWarm">{{ $displayAdminInitials }}</span>
                            <img id="profilePreviewImg" src="" alt="Profile photo" class="w-full h-full object-cover hidden">
                        @endif
                    </div>
                    <div class="space-y-1.5 min-w-0">
                        <p class="text-[11px] font-bold text-amberWarm uppercase tracking-wider">Profile photo</p>
                        <input
                            type="file"
                            id="avatar_photo"
                            name="avatar_photo"
                            accept="image/png,image/jpeg,image/webp,image/gif"
                            onchange="previewProfilePhoto(this)"
                            class="block w-full text-[11px] text-slate-300 file:mr-2.5 file:py-1.5 file:px-3 file:rounded-xl file:border file:border-slateLine file:text-[11px] file:font-bold file:bg-slateNight file:text-amberWarm hover:file:bg-slateRaised cursor-pointer"
                        >
                    </div>
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-amberWarm uppercase tracking-wider mb-1">Name</label>
                    <input
                        type="text"
                        name="name"
                        value="{{ old('name', $displayAdminName) }}"
                        required
                        maxlength="120"
                        class="w-full px-3.5 py-2.5 bg-slateNight/85 border border-slateLine rounded-xl text-xs text-white focus:outline-none focus:ring-2 focus:ring-amberWarm/35 shadow-inner"
                    >
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-amberWarm uppercase tracking-wider mb-1">Email</label>
                    <input
                        type="email"
                        name="email"
                        value="{{ old('email', $displayAdminEmail) }}"
                        required
                        maxlength="255"
                        class="w-full px-3.5 py-2.5 bg-slateNight/85 border border-slateLine rounded-xl text-xs text-white focus:outline-none focus:ring-2 focus:ring-amberWarm/35 shadow-inner"
                    >
                </div>

                <div class="pt-2 border-t border-slateLine space-y-3">
                    <div class="flex items-center justify-between">
                        <p class="text-[11px] font-bold text-amberWarm uppercase tracking-wider">Change Password</p>
                        <span class="text-[10px] text-slate-400">Optional</span>
                    </div>

                    <div>
                        <label class="block text-[10px] font-semibold text-slate-300 mb-1">Current Password</label>
                        <input
                            type="password"
                            name="current_password"
                            autocomplete="current-password"
                            placeholder="Required only when setting a new password"
                            class="w-full px-3.5 py-2 bg-slateNight/85 border border-slateLine rounded-xl text-xs text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-amberWarm/35 shadow-inner"
                        >
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[10px] font-semibold text-slate-300 mb-1">New Password</label>
                            <input
                                type="password"
                                name="new_password"
                                autocomplete="new-password"
                                placeholder="Min. 8 characters"
                                class="w-full px-3.5 py-2 bg-slateNight/85 border border-slateLine rounded-xl text-xs text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-amberWarm/35 shadow-inner"
                            >
                        </div>
                        <div>
                            <label class="block text-[10px] font-semibold text-slate-300 mb-1">Confirm Password</label>
                            <input
                                type="password"
                                name="new_password_confirmation"
                                autocomplete="new-password"
                                placeholder="Repeat new password"
                                class="w-full px-3.5 py-2 bg-slateNight/85 border border-slateLine rounded-xl text-xs text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-amberWarm/35 shadow-inner"
                            >
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-between pt-2 border-t border-slateLine">
                    <button type="submit" form="logoutModalForm" class="px-4 py-2 bg-rose-950/70 text-rose-200 border border-rose-500/40 rounded-xl text-xs font-bold hover:bg-rose-900/70 transition flex items-center space-x-1.5 shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        <span>Log out</span>
                    </button>
                    <div class="flex items-center space-x-2">
                        <button type="button" onclick="document.getElementById('profileModal').classList.add('hidden')" class="px-4 py-2 bg-slateNight text-slate-200 border border-slateLine rounded-xl text-xs font-semibold">Cancel</button>
                        <button type="submit" class="px-4 py-2 bg-amberWarm text-slateNight rounded-xl text-xs font-extrabold hover:bg-amber-300 transition shadow-sm">Save profile</button>
                    </div>
                </div>
            </form>
            <form id="logoutModalForm" action="{{ route('logout') }}" method="POST" class="hidden">
                @csrf
            </form>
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

        (function initRightSnow() {
            const canvas = document.getElementById('rightPanelSnow');
            const panel = canvas ? canvas.parentElement : null;
            if (!canvas || !panel) return;
            const ctx = canvas.getContext('2d');
            let width = 0, height = 0;
            const flakes = Array.from({ length: 34 }, (_, idx) => ({
                x: Math.random() * 1200, y: Math.random() * 900,
                size: 4 + Math.random() * 5, vy: 0.35 + Math.random() * 0.6,
                vx: -0.25 + Math.random() * 0.5, angle: Math.random() * Math.PI * 2,
                spin: -0.01 + Math.random() * 0.02, alpha: 0.32 + Math.random() * 0.28,
                warm: idx % 7 === 0,
            }));
            function resize() { width = canvas.width = panel.clientWidth; height = canvas.height = panel.clientHeight; }
            resize();
            window.addEventListener('resize', resize);
            function tick() {
                ctx.clearRect(0, 0, width, height);
                for (const f of flakes) {
                    f.x += f.vx; f.y += f.vy; f.angle += f.spin;
                    if (f.y - f.size > height) { f.y = -f.size * 2; f.x = Math.random() * width; }
                    ctx.save(); ctx.translate(f.x, f.y);
                    if (f.warm) {
                        const g = ctx.createRadialGradient(0, 0, 0.5, 0, 0, f.size * 1.3);
                        g.addColorStop(0, `rgba(251, 191, 36, ${f.alpha})`);
                        g.addColorStop(1, 'rgba(167, 243, 208, 0)');
                        ctx.fillStyle = g; ctx.beginPath(); ctx.arc(0, 0, f.size * 1.3, 0, Math.PI * 2); ctx.fill();
                    } else {
                        ctx.rotate(f.angle); ctx.strokeStyle = `rgba(226, 232, 240, ${f.alpha * 0.75})`; ctx.lineWidth = 1;
                        for (let k = 0; k < 6; k++) { ctx.save(); ctx.rotate((k * Math.PI) / 3); ctx.beginPath(); ctx.moveTo(0, 0); ctx.lineTo(0, -f.size); ctx.stroke(); ctx.restore(); }
                    }
                    ctx.restore();
                }
                requestAnimationFrame(tick);
            }
            tick();
        })();
    </script>
</body>
</html>