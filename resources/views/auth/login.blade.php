<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log In - EduCore SaaS</title>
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
<body class="bg-slateNight text-frostText font-sans antialiased min-h-screen flex items-center justify-center p-6 relative overflow-hidden selection:bg-amberWarm/25 selection:text-amberWarm">
    <div class="pointer-events-none fixed inset-0 bg-[radial-gradient(ellipse_at_top,_rgba(52,211,153,0.09),_transparent_62%),radial-gradient(ellipse_at_bottom,_rgba(251,191,36,0.06),_transparent_60%)] z-0"></div>
    <canvas id="winterCanvas" class="pointer-events-none fixed inset-0 w-full h-full z-0"></canvas>

    <div class="pointer-events-none fixed inset-x-0 bottom-0 h-14 z-0 overflow-hidden">
        <svg class="w-full h-full" viewBox="0 0 1440 80" preserveAspectRatio="none" fill="none">
            <path d="M0 42C240 16 480 62 760 36C1020 12 1240 54 1440 28V80H0V42Z" fill="#1B2A38" fill-opacity="0.55"/>
            <path d="M0 56C320 38 620 70 960 48C1180 34 1330 62 1440 50V80H0V56Z" fill="#E2E8F0" fill-opacity="0.08"/>
        </svg>
    </div>

    <div class="relative z-10 max-w-md w-full bg-gradient-to-b from-slateCard/95 to-slateNight/95 backdrop-blur-md rounded-3xl border border-slateLine shadow-2xl shadow-black/45 p-8 space-y-6">
        <svg class="pointer-events-none absolute inset-x-6 -top-2.5 h-5 overflow-visible" viewBox="0 0 400 20" preserveAspectRatio="none" fill="none">
            <path d="M0 2Q66 15 133 2T266 2T400 2" stroke="#34D399" stroke-width="1" stroke-opacity="0.4"/>
            <circle cx="66" cy="9.5" r="2.2" fill="#FBBF24"/>
            <circle cx="200" cy="9.5" r="2.2" fill="#E2E8F0"/>
            <circle cx="333" cy="9.5" r="2.2" fill="#FBBF24"/>
        </svg>

        <div class="text-center space-y-2 pt-1">
            <div class="w-10 h-10 rounded-2xl bg-slateNight border border-slateLine mx-auto flex items-center justify-center text-amberWarm shadow-md">
                <div class="grid grid-cols-2 gap-0.5">
                    <span class="w-1.5 h-1.5 bg-amberWarm rounded-full"></span>
                    <span class="w-1.5 h-1.5 bg-sageSoft rounded-full"></span>
                    <span class="w-1.5 h-1.5 bg-sageSoft rounded-full"></span>
                    <span class="w-1.5 h-1.5 bg-amberWarm rounded-full"></span>
                </div>
            </div>
            <h2 class="text-xl font-extrabold text-white">Welcome back</h2>
            <p class="text-xs text-slate-300">
                Sign in with your <span class="font-bold text-amberWarm">@gmail.com</span> address to open your workspace.
            </p>
        </div>

        @if (session('status'))
            <div class="p-3 bg-slateNight/90 border border-sage/40 text-sageSoft rounded-xl text-xs font-medium">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->has('email') || $errors->has('password'))
            <div class="p-3 bg-rose-950/70 border border-rose-500/40 text-rose-200 rounded-xl text-xs">
                {{ $errors->first('email') ?: $errors->first('password') }}
            </div>
        @endif

        <form action="{{ route('auth.login.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-[11px] font-bold text-amberWarm uppercase tracking-wider mb-1">
                    Email (@gmail.com)
                </label>
                <input
                    type="email"
                    name="email"
                    required
                    autocomplete="email"
                    pattern="^[A-Za-z0-9._%+-]+@gmail\.com$"
                    title="Use a valid @gmail.com email address"
                    placeholder="name@gmail.com"
                    value="{{ old('email') }}"
                    class="w-full px-3.5 py-2.5 bg-slateNight/85 border border-slateLine rounded-xl text-xs text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-amberWarm/35 shadow-inner"
                >
            </div>

            <div>
                <label class="block text-[11px] font-bold text-amberWarm uppercase tracking-wider mb-1">
                    Password
                </label>
                <div class="relative">
                    <input
                        type="password"
                        name="password"
                        id="login-password"
                        required
                        autocomplete="current-password"
                        minlength="8"
                        maxlength="128"
                        placeholder="Your password"
                        class="w-full px-3.5 py-2.5 bg-slateNight/85 border border-slateLine rounded-xl text-xs text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-amberWarm/35 shadow-inner pr-10"
                    >
                    <button
                        type="button"
                        onclick="togglePassword('login-password', 'login-eye-icon')"
                        class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-amberWarm transition"
                        aria-label="Toggle password visibility"
                    >
                        <svg id="login-eye-icon" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                    </button>
                </div>
            </div>

            <div class="flex items-center justify-between pt-0.5">
                <label class="inline-flex items-center space-x-2 cursor-pointer select-none">
                    <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }} class="w-3.5 h-3.5 rounded border-slateLine bg-slateNight text-amberWarm focus:ring-amberWarm/35">
                    <span class="text-xs text-slate-300 font-medium">Keep me signed in</span>
                </label>
                <button type="button" onclick="openForgotModal()" class="text-xs font-bold text-amberWarm hover:underline">
                    Forgot password?
                </button>
            </div>

            <button type="submit" class="w-full py-3 bg-amberWarm text-slateNight rounded-xl text-xs font-extrabold hover:bg-amber-300 transition shadow-lg shadow-amberWarm/15">
                Log in
            </button>
        </form>

        <p class="text-center text-xs text-slate-400">
            New to EduCore?
            <a href="{{ route('register') }}" class="font-bold text-amberWarm hover:underline">Register</a>
        </p>
    </div>

    <!-- Forgot Password Modal -->
    <div id="forgotModal" class="fixed inset-0 bg-black/65 backdrop-blur-sm {{ ($errors->has('reset_email') || $errors->has('reset_code') || $errors->has('new_password') || session('open_forgot_modal')) ? '' : 'hidden' }} flex items-center justify-center p-4 z-50">
        <div class="bg-slateCard rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slateLine space-y-4">
            <div class="flex justify-between items-center">
                <div>
                    <h3 class="text-base font-bold text-white">Reset password</h3>
                    <p class="text-[11px] text-slate-300">Enter the 6-digit code sent to your Gmail, then set a new password.</p>
                </div>
                <button type="button" onclick="closeForgotModal()" class="text-slate-400 hover:text-amberWarm text-sm font-bold px-2">X</button>
            </div>

            @if (session('reset_notice'))
                <div class="p-3 bg-slateNight/90 border border-sage/40 text-sageSoft rounded-xl text-xs space-y-1">
                    <p>{{ session('reset_notice') }}</p>
                </div>
            @endif

            @if ($errors->has('reset_email') || $errors->has('reset_code') || $errors->has('new_password'))
                <div class="p-3 bg-rose-950/70 border border-rose-500/40 text-rose-200 rounded-xl text-xs">
                    {{ $errors->first('reset_email') ?: ($errors->first('reset_code') ?: $errors->first('new_password')) }}
                </div>
            @endif

            <form action="{{ route('auth.password.code') }}" method="POST" class="space-y-3 pb-3 border-b border-slateLine">
                @csrf
                <div>
                    <label class="block text-[11px] font-bold text-amberWarm uppercase tracking-wider mb-1">
                        Gmail Address
                    </label>
                    <div class="flex space-x-2">
                        <input
                            type="email"
                            id="reset-email-input"
                            name="reset_email"
                            required
                            autocomplete="email"
                            pattern="^[A-Za-z0-9._%+-]+@gmail\.com$"
                            title="Use a valid @gmail.com email address"
                            placeholder="name@gmail.com"
                            value="{{ old('reset_email', old('email')) }}"
                            class="flex-1 px-3.5 py-2.5 bg-slateNight/85 border border-slateLine rounded-xl text-xs text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-amberWarm/35 shadow-inner"
                        >
                        <button type="submit" class="px-3.5 py-2.5 bg-slateNight hover:bg-slateRaised text-white border border-slateLine rounded-xl text-xs font-bold transition shrink-0">
                            Send code
                        </button>
                    </div>
                </div>
            </form>

            <form action="{{ route('auth.password.reset') }}" method="POST" onsubmit="syncResetEmail()" class="space-y-3">
                @csrf
                <input type="hidden" id="reset-email-hidden" name="reset_email" value="{{ old('reset_email', old('email')) }}">
                <div>
                    <label class="block text-[11px] font-bold text-amberWarm uppercase tracking-wider mb-1">
                        6-Digit Code
                    </label>
                    <input
                        type="text"
                        name="reset_code"
                        required
                        inputmode="numeric"
                        pattern="[0-9]{6}"
                        maxlength="6"
                        placeholder="123456"
                        value="{{ old('reset_code') }}"
                        class="w-full px-3.5 py-2.5 bg-slateNight/85 border border-slateLine rounded-xl text-xs text-white font-mono tracking-widest focus:outline-none focus:ring-2 focus:ring-amberWarm/35 shadow-inner"
                    >
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-amberWarm uppercase tracking-wider mb-1">
                        New Password
                    </label>
                    <div class="relative">
                        <input
                            type="password"
                            name="new_password"
                            id="reset-new-password"
                            required
                            autocomplete="new-password"
                            minlength="8"
                            maxlength="128"
                            placeholder="At least 8 characters"
                            class="w-full px-3.5 py-2.5 bg-slateNight/85 border border-slateLine rounded-xl text-xs text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-amberWarm/35 shadow-inner pr-10"
                        >
                        <button
                            type="button"
                            onclick="togglePassword('reset-new-password', 'reset-eye-1')"
                            class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-amberWarm transition"
                            aria-label="Toggle new password visibility"
                        >
                            <svg id="reset-eye-1" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-amberWarm uppercase tracking-wider mb-1">
                        Confirm New Password
                    </label>
                    <input
                        type="password"
                        name="new_password_confirmation"
                        required
                        autocomplete="new-password"
                        minlength="8"
                        maxlength="128"
                        placeholder="Type new password again"
                        class="w-full px-3.5 py-2.5 bg-slateNight/85 border border-slateLine rounded-xl text-xs text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-amberWarm/35 shadow-inner"
                    >
                </div>

                <div class="flex justify-end space-x-2 pt-2">
                    <button type="button" onclick="closeForgotModal()" class="px-4 py-2 bg-slateNight text-slate-200 border border-slateLine rounded-xl text-xs font-semibold">
                        Cancel
                    </button>
                    <button type="submit" class="px-4 py-2 bg-amberWarm text-slateNight rounded-xl text-xs font-extrabold hover:bg-amber-300 transition shadow-md">
                        Save password
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function togglePassword(fieldId, iconId) {
            const field = document.getElementById(fieldId);
            const icon = document.getElementById(iconId);
            if (!field || !icon) return;
            if (field.type === 'password') {
                field.type = 'text';
                icon.innerHTML = `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a10.05 10.05 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.542 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />`;
            } else {
                field.type = 'password';
                icon.innerHTML = `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />`;
            }
        }

        function openForgotModal() {
            const loginEmail = document.querySelector('input[name="email"]')?.value || '';
            const resetEmailInput = document.getElementById('reset-email-input');
            if (resetEmailInput && !resetEmailInput.value && loginEmail) {
                resetEmailInput.value = loginEmail;
            }
            document.getElementById('forgotModal').classList.remove('hidden');
        }

        function closeForgotModal() {
            document.getElementById('forgotModal').classList.add('hidden');
        }

        function syncResetEmail() {
            const visibleEmail = document.getElementById('reset-email-input')?.value || '';
            const hiddenEmail = document.getElementById('reset-email-hidden');
            if (hiddenEmail) {
                hiddenEmail.value = visibleEmail.trim();
            }
        }

        (function initSnow() {
            const canvas = document.getElementById('winterCanvas');
            if (!canvas) return;
            const ctx = canvas.getContext('2d');
            let w = 0, h = 0;
            const flakes = Array.from({ length: 34 }, (_, i) => ({
                x: Math.random() * 1400, y: Math.random() * 900,
                size: 4 + Math.random() * 5, vy: 0.35 + Math.random() * 0.6,
                vx: -0.25 + Math.random() * 0.5, angle: Math.random() * Math.PI * 2,
                spin: -0.01 + Math.random() * 0.02, alpha: 0.32 + Math.random() * 0.28,
                warm: i % 7 === 0,
            }));
            function resize() { w = canvas.width = window.innerWidth; h = canvas.height = window.innerHeight; }
            resize();
            window.addEventListener('resize', resize);
            function tick() {
                ctx.clearRect(0, 0, w, h);
                for (const f of flakes) {
                    f.x += f.vx; f.y += f.vy; f.angle += f.spin;
                    if (f.y - f.size > h) { f.y = -f.size * 2; f.x = Math.random() * w; }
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