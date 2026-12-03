<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduCore Activity Log</title>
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
                            <p class="font-bold text-white leading-tight truncate">{{ session('workspace_name', 'EduCore Workspace') }}</p>
                            <p class="text-[10px] text-slate-400 font-medium mt-0.5 truncate">Records space</p>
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
                    <a href="{{ route('actions') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-2xl bg-slateRaised text-amberWarm font-bold text-xs border border-amberWarm/35 shadow-md shadow-black/25">
                        <span class="w-1.5 h-1.5 rounded-full bg-amberWarm"></span>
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
                            {{ $adminInitials ?? strtoupper(substr(session('admin_name', 'Alex Davis'), 0, 2)) }}
                        </div>
                    @endif
                    <div class="min-w-0">
                        <p class="text-xs font-bold text-white truncate">{{ $adminName ?? session('admin_name', 'Alex Davis') }}</p>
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

    <!-- Scrollable Right Content -->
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
            <div class="text-xs text-slate-400 font-medium">Records / <span class="text-amberWarm font-semibold">Activity Log</span></div>
            @if (!empty($adminAvatar))
                <img onclick="document.getElementById('profileModal').classList.remove('hidden')" src="{{ $adminAvatar }}" alt="{{ $adminName }}" class="w-8 h-8 rounded-xl object-cover border border-amberWarm/50 shadow-md cursor-pointer">
            @else
                <div onclick="document.getElementById('profileModal').classList.remove('hidden')" class="w-8 h-8 rounded-xl bg-amberWarm text-slateNight font-extrabold text-xs flex items-center justify-center shadow-md shadow-amberWarm/15 cursor-pointer">
                    {{ $adminInitials ?? strtoupper(substr(session('admin_name', 'Alex Davis'), 0, 2)) }}
                </div>
            @endif
        </header>

        <div class="relative z-10 flex-1 overflow-y-auto p-6 md:p-8 space-y-6 max-w-5xl pb-16">
            <div class="bg-gradient-to-r from-slateCard via-slateRaised to-slateCard/95 backdrop-blur-md rounded-3xl border border-slateLine shadow-2xl shadow-black/35 p-6">
                <h1 class="text-xl font-extrabold text-white">Activity Log</h1>
                <p class="text-xs text-slate-300 mt-0.5">Recent student updates, course edits, and workspace changes.</p>
            </div>

            <div class="bg-gradient-to-b from-slateCard/95 to-slateNight/95 backdrop-blur-md rounded-3xl border border-slateLine shadow-2xl shadow-black/35 overflow-hidden">
                <div class="p-6 border-b border-slateLine">
                    <h2 class="text-sm font-bold text-white">Recent Activity</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-slateNight/85 border-b border-slateLine text-[10px] font-bold text-amberWarm uppercase tracking-wider">
                                <th class="py-3.5 px-6">Action</th>
                                <th class="py-3.5 px-6 text-right">When</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slateLine/60">
                            @forelse ($logs as $log)
                                <tr class="hover:bg-slateRaised/50 transition">
                                    <td class="py-4 px-6 font-bold text-white flex items-center space-x-2">
                                        <span class="w-2 h-2 rounded-full bg-amberWarm"></span>
                                        <span>{{ $log->event }}</span>
                                    </td>
                                    <td class="py-4 px-6 text-right text-slate-400 font-mono">{{ $log->created_at->format('M d, Y h:i A') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="py-8 text-center text-slate-400">No activity recorded yet.</td>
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
                <div class="flex items-center space-x-4 p-3.5 bg-slateNight/85 rounded-2xl border border-slateLine">
                    <div class="w-16 h-16 rounded-2xl bg-slateRaised border border-amberWarm/40 flex items-center justify-center overflow-hidden shrink-0">
                        @if (!empty($adminAvatar))
                            <img id="profilePreviewImg" src="{{ $adminAvatar }}" alt="Profile photo" class="w-full h-full object-cover">
                        @else
                            <span id="profilePreviewInitials" class="text-sm font-extrabold text-amberWarm">{{ $adminInitials ?? strtoupper(substr(session('admin_name', 'Alex Davis'), 0, 2)) }}</span>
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
                    <input type="text" name="name" value="{{ old('name', $adminName ?? session('admin_name', 'Alex Davis')) }}" required maxlength="120" class="w-full px-3.5 py-2.5 bg-slateNight/85 border border-slateLine rounded-xl text-xs text-white focus:outline-none focus:ring-2 focus:ring-amberWarm/35 shadow-inner">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-amberWarm uppercase tracking-wider mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email', $adminEmail ?? session('admin_email', 'admin@educore.local')) }}" required maxlength="255" class="w-full px-3.5 py-2.5 bg-slateNight/85 border border-slateLine rounded-xl text-xs text-white focus:outline-none focus:ring-2 focus:ring-amberWarm/35 shadow-inner">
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