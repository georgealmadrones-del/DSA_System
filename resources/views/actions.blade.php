<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduCore SaaS - Actions &amp; Audit Logs</title>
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
        $auditEntries = isset($logs) ? collect($logs) : collect();
        $displayAdminName = $adminName ?? session('admin_name', 'Alex Davis');
        $displayAdminEmail = $adminEmail ?? session('admin_email', 'admin@educore.local');
        $displayAdminAvatar = $adminAvatar ?? session('admin_avatar');
        $displayAdminInitials = $adminInitials ?? strtoupper(substr((string) $displayAdminName, 0, 2));
        $workspaceLabel = $settings['workspace_name'] ?? session('workspace_name', 'EduCore Workspace');
    @endphp

    <!-- Fixed Left Sidebar Navigation -->
    <aside class="w-64 h-full bg-slateCard border-r border-slateLine flex-col justify-between hidden md:flex shrink-0 shadow-lg">
        <div>
            <div class="p-6 border-b border-slateLine flex items-center space-x-3">
                <div class="w-8 h-8 rounded-xl bg-slateNight border border-slateLine flex items-center justify-center text-amberWarm shadow-md">
                    <div class="grid grid-cols-2 gap-0.5">
                        <span class="w-1.5 h-1.5 bg-amberWarm rounded-full"></span>
                        <span class="w-1.5 h-1.5 bg-sageSoft rounded-full"></span>
                        <span class="w-1.5 h-1.5 bg-sageSoft rounded-full"></span>
                        <span class="w-1.5 h-1.5 bg-amberWarm rounded-full"></span>
                    </div>
                </div>
                <span class="font-extrabold text-sm tracking-tight text-white">EduCore <span class="text-amberWarm">SaaS</span></span>
            </div>

            <div class="p-4">
                <div class="p-3 bg-slateNight/90 rounded-2xl border border-slateLine flex items-center justify-between text-xs shadow-sm">
                    <div class="flex items-center space-x-2.5 min-w-0">
                        <div class="w-7 h-7 rounded-xl bg-slateRaised border border-amberWarm/35 flex items-center justify-center font-bold text-[10px] text-amberWarm shrink-0">EA</div>
                        <div class="min-w-0">
                            <p class="font-bold text-white leading-tight truncate">{{ $workspaceLabel }}</p>
                            <p class="text-[10px] text-slate-400 font-medium mt-0.5 truncate">Academic workspace</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="px-4 py-2">
                <p class="px-3 text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-2">Workspace</p>
                <nav class="space-y-1">
                    <a href="{{ route('students.index') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-2xl text-slate-300 hover:bg-slateRaised/70 hover:text-white text-xs font-semibold transition">
                        <span>Dashboard</span>
                    </a>
                    <a href="{{ route('students.directory') }}" class="flex items-center justify-between px-3 py-2.5 rounded-2xl text-slate-300 hover:bg-slateRaised/70 hover:text-white text-xs font-semibold transition">
                        <span>Student Directory</span>
                        <span class="px-1.5 py-0.5 bg-slateNight text-amberWarm border border-slateLine rounded-md text-[10px] font-bold">{{ $totalStudents ?? 0 }}</span>
                    </a>
                    <a href="{{ route('actions') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-2xl bg-slateRaised text-amberWarm font-bold text-xs border border-amberWarm/35 shadow-md">
                        <span class="w-1.5 h-1.5 rounded-full bg-amberWarm"></span>
                        <span>Actions</span>
                    </a>
                </nav>
            </div>
        </div>

        <div class="p-4 border-t border-slateLine space-y-4">
            <div class="px-2">
                <p class="px-3 text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Manage</p>
                <a href="{{ route('settings') }}" class="flex items-center space-x-3 px-3 py-2 rounded-2xl text-slate-300 hover:bg-slateRaised/70 hover:text-white text-xs font-semibold transition">
                    <span>Settings</span>
                </a>
            </div>
            <div class="flex items-center justify-between p-3 bg-slateNight/90 border border-slateLine rounded-2xl shadow-md">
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
                    <button type="submit" title="Log Out" class="p-1.5 text-slate-400 hover:text-rose-300 hover:bg-rose-950/50 rounded-xl transition shrink-0 ml-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Scrollable Right Content -->
    <main class="flex-1 h-full flex flex-col min-w-0 overflow-hidden bg-slateNight">
        <header class="bg-slateNight border-b border-slateLine h-16 flex items-center justify-between px-8 shrink-0 shadow-sm">
            <div class="text-xs text-slate-400 font-medium">Workspace / <span class="text-amberWarm font-semibold">Actions</span></div>
            @if (!empty($displayAdminAvatar))
                <img onclick="document.getElementById('profileModal').classList.remove('hidden')" src="{{ $displayAdminAvatar }}" alt="{{ $displayAdminName }}" class="w-8 h-8 rounded-xl object-cover border border-amberWarm/50 shadow-md cursor-pointer">
            @else
                <div onclick="document.getElementById('profileModal').classList.remove('hidden')" class="w-8 h-8 rounded-xl bg-amberWarm text-slateNight font-extrabold text-xs flex items-center justify-center shadow-md cursor-pointer">
                    {{ $displayAdminInitials }}
                </div>
            @endif
        </header>

        <div class="flex-1 overflow-y-auto p-6 md:p-8 space-y-6">
            @if (session('success'))
                <div class="p-4 bg-slateCard border border-sage/40 rounded-2xl text-xs font-bold text-sageSoft shadow-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="p-4 bg-rose-950/70 border border-rose-500/40 rounded-2xl text-xs text-rose-200 shadow-sm">
                    <ul class="list-disc pl-4 space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Actions Header & Quick Shortcuts -->
            <div class="bg-slateCard rounded-3xl border border-slateLine shadow-md p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h1 class="text-xl font-extrabold text-white">Workspace Actions &amp; Audit Logs</h1>
                    <p class="text-xs text-slate-400 mt-0.5">Track recent changes across students, courses, settings, and exports.</p>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ Route::has('settings.export.csv') ? route('settings.export.csv') : url('/settings/export-csv') }}" class="px-3.5 py-2 bg-slateNight hover:bg-slateRaised text-slate-200 border border-slateLine rounded-xl text-xs font-bold transition">
                        Export CSV
                    </a>
                    <a href="{{ route('settings') }}" class="px-3.5 py-2 bg-amberWarm hover:bg-amber-300 text-slateNight rounded-xl text-xs font-extrabold transition shadow-sm">
                        Settings
                    </a>
                </div>
            </div>

            <!-- Audit Logs Table -->
            <div class="bg-slateCard rounded-3xl border border-slateLine shadow-md overflow-hidden">
                <div class="p-6 border-b border-slateLine flex items-center justify-between">
                    <div>
                        <h2 class="text-sm font-bold text-white">Audit Logs</h2>
                        <p class="text-xs text-slate-400 mt-0.5">Recent workspace and student record activity.</p>
                    </div>
                    <span class="px-2.5 py-1 bg-slateNight text-sageSoft border border-slateLine rounded-xl text-[11px] font-bold">
                        {{ $auditEntries->count() }} entries
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-slateNight/80 border-b border-slateLine text-[10px] font-bold text-amberWarm uppercase tracking-wider">
                                <th class="py-3.5 px-6">Event</th>
                                <th class="py-3.5 px-6">Details</th>
                                <th class="py-3.5 px-6">Actor</th>
                                <th class="py-3.5 px-6 text-right">Timestamp</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slateLine/60">
                            @forelse ($auditEntries as $log)
                                <tr class="hover:bg-slateRaised/50 transition">
                                    <td class="py-3.5 px-6 font-bold text-white">{{ $log->event ?? ($log->action ?? 'activity') }}</td>
                                    <td class="py-3.5 px-6 text-slate-300">{{ $log->meta ?? ($log->description ?? '-') }}</td>
                                    <td class="py-3.5 px-6 text-slate-200">{{ $log->actor_name ?? 'Administrator' }}</td>
                                    <td class="py-3.5 px-6 text-right text-slate-400 font-mono text-[11px]">
                                        {{ !empty($log->created_at) ? \Illuminate\Support\Carbon::parse($log->created_at)->format('M d, Y H:i') : '-' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-8 text-center text-slate-400">
                                        No audit logs recorded yet. Make sure <span class="text-amberWarm font-semibold">Log Workspace Changes</span> is enabled in Settings.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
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
                <div class="flex items-center space-x-4 p-3.5 bg-slateNight/90 rounded-2xl border border-slateLine">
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
                        class="w-full px-3.5 py-2.5 bg-slateNight/90 border border-slateLine rounded-xl text-xs text-white focus:outline-none focus:ring-2 focus:ring-amberWarm/35 shadow-inner"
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
                        class="w-full px-3.5 py-2.5 bg-slateNight/90 border border-slateLine rounded-xl text-xs text-white focus:outline-none focus:ring-2 focus:ring-amberWarm/35 shadow-inner"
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
                            class="w-full px-3.5 py-2 bg-slateNight/90 border border-slateLine rounded-xl text-xs text-white focus:outline-none focus:ring-2 focus:ring-amberWarm/35 shadow-inner"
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
                                class="w-full px-3.5 py-2 bg-slateNight/90 border border-slateLine rounded-xl text-xs text-white focus:outline-none focus:ring-2 focus:ring-amberWarm/35 shadow-inner"
                            >
                        </div>
                        <div>
                            <label class="block text-[10px] font-semibold text-slate-300 mb-1">Confirm Password</label>
                            <input
                                type="password"
                                name="new_password_confirmation"
                                autocomplete="new-password"
                                placeholder="Repeat new password"
                                class="w-full px-3.5 py-2 bg-slateNight/90 border border-slateLine rounded-xl text-xs text-white focus:outline-none focus:ring-2 focus:ring-amberWarm/35 shadow-inner"
                            >
                        </div>
                    </div>
                </div>
                <div class="flex justify-end space-x-3 pt-2">
                    <button type="button" onclick="document.getElementById('profileModal').classList.add('hidden')" class="px-4 py-2 bg-slateNight text-slate-200 border border-slateLine rounded-xl text-xs font-semibold">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-amberWarm text-slateNight rounded-xl text-xs font-extrabold hover:bg-amber-300 transition shadow-sm">Save profile</button>
                </div>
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
    </script>
</body>
</html>
// yata abo mo ma deploy nigga