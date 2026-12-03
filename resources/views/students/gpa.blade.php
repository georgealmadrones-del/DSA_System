<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GPA Analytics - EduCore SaaS</title>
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
<body class="bg-slateNight text-frostText font-sans antialiased min-h-screen p-4 md:p-8 relative overflow-x-hidden selection:bg-amberWarm/25 selection:text-amberWarm">
    @php
        $scaleVal = number_format((float) ($settings['gpa_scale'] ?? 3.00), 2);
        $maxScale = max((float) ($settings['gpa_scale'] ?? 3.00), 0.01);
        $meanPct = min(100, max(6, round(((float) $averageGpa / $maxScale) * 100)));
    @endphp

    <div class="pointer-events-none fixed inset-0 bg-[radial-gradient(ellipse_at_top,_rgba(52,211,153,0.09),_transparent_62%),radial-gradient(ellipse_at_bottom,_rgba(251,191,36,0.06),_transparent_60%)] z-0"></div>
    <canvas id="winterCanvas" class="pointer-events-none fixed inset-0 w-full h-full z-0"></canvas>

    <div class="pointer-events-none fixed inset-x-0 bottom-0 h-14 z-0 overflow-hidden">
        <svg class="w-full h-full" viewBox="0 0 1440 80" preserveAspectRatio="none" fill="none">
            <path d="M0 42C240 16 480 62 760 36C1020 12 1240 54 1440 28V80H0V42Z" fill="#1B2A38" fill-opacity="0.55"/>
            <path d="M0 56C320 38 620 70 960 48C1180 34 1330 62 1440 50V80H0V56Z" fill="#E2E8F0" fill-opacity="0.08"/>
        </svg>
    </div>

    <div class="relative z-10 max-w-6xl mx-auto space-y-6 pb-10">
        <div class="relative flex flex-col sm:flex-row sm:items-center sm:justify-between bg-gradient-to-r from-slateCard via-slateRaised to-slateCard/95 backdrop-blur-md p-6 rounded-3xl border border-slateLine shadow-2xl shadow-black/35 gap-4">
            <svg class="pointer-events-none absolute inset-x-6 -bottom-2.5 h-5 overflow-visible" viewBox="0 0 900 20" preserveAspectRatio="none" fill="none">
                <path d="M0 2Q150 15 300 2T600 2T900 2" stroke="#34D399" stroke-width="1" stroke-opacity="0.4"/>
                <circle cx="150" cy="9.5" r="2.3" fill="#FBBF24"/>
                <circle cx="450" cy="9.5" r="2.3" fill="#E2E8F0"/>
                <circle cx="750" cy="9.5" r="2.3" fill="#FBBF24"/>
            </svg>

            <div>
                <p class="text-[10px] font-extrabold uppercase tracking-widest text-amberWarm">Grade Overview</p>
                <h1 class="text-2xl font-extrabold text-white mt-0.5">Average GPA &amp; Student Scores</h1>
                <p class="text-xs text-slate-300 mt-0.5">
                    Average across {{ $students->count() }} {{ \Illuminate\Support\Str::plural('student', $students->count()) }} on a {{ $scaleVal }} scale.
                </p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('students.index') }}" class="px-4 py-2.5 bg-slateNight text-slate-200 border border-slateLine rounded-2xl text-xs font-bold hover:bg-slateRaised transition">
                    &larr; Dashboard
                </a>
                <a href="{{ route('students.directory') }}" class="px-4 py-2.5 bg-amberWarm text-slateNight rounded-2xl text-xs font-extrabold hover:bg-amber-300 transition shadow-md shadow-amberWarm/15">
                    Student Directory
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-gradient-to-b from-slateCard/95 to-slateNight/95 backdrop-blur-md p-6 rounded-3xl border border-slateLine shadow-xl">
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-300">Average GPA</p>
                <p class="text-3xl font-extrabold text-amberWarm mt-2">{{ number_format((float) $averageGpa, 2) }}</p>
                <div class="w-full h-1.5 bg-slateNight rounded-full overflow-hidden mt-3 border border-slateLine">
                    <div class="h-full bg-gradient-to-r from-sage to-amberWarm rounded-full" style="width: {{ $meanPct }}%"></div>
                </div>
            </div>
            <div class="bg-gradient-to-b from-slateCard/95 to-slateNight/95 backdrop-blur-md p-6 rounded-3xl border border-slateLine shadow-xl">
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-300">GPA Scale</p>
                <p class="text-3xl font-extrabold text-white mt-2">{{ $scaleVal }}</p>
                <p class="text-[11px] text-slate-400 mt-2">active grading scale</p>
            </div>
            <div class="bg-gradient-to-b from-slateCard/95 to-slateNight/95 backdrop-blur-md p-6 rounded-3xl border border-slateLine shadow-xl">
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-300">Students Counted</p>
                <p class="text-3xl font-extrabold text-white mt-2">{{ $students->count() }}</p>
                <p class="text-[11px] text-slate-400 mt-2">with recorded grades</p>
            </div>
        </div>

        <div class="bg-gradient-to-b from-slateCard/95 to-slateNight/95 backdrop-blur-md rounded-3xl border border-slateLine shadow-2xl shadow-black/35 overflow-hidden">
            <div class="p-6 border-b border-slateLine">
                <h2 class="text-base font-bold text-white">GPA by Student</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slateNight/85 border-b border-slateLine text-[10px] font-bold text-amberWarm uppercase tracking-wider">
                            <th class="py-3.5 px-4">Student ID</th>
                            <th class="py-3.5 px-4">Full Name</th>
                            <th class="py-3.5 px-4">Course</th>
                            <th class="py-3.5 px-4 text-right">GPA</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slateLine/60 text-xs">
                        @forelse ($students as $student)
                            <tr class="hover:bg-slateRaised/50 transition">
                                <td class="py-4 px-4 font-mono font-semibold text-amberWarm">{{ $student->student_id }}</td>
                                <td class="py-4 px-4 font-bold text-white">{{ $student->name }}</td>
                                <td class="py-4 px-4 text-slate-300 font-medium">{{ $student->course }}</td>
                                <td class="py-4 px-4 font-extrabold text-amberWarm text-right">{{ number_format((float) $student->gpa, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-8 text-center text-slate-400">No GPA records available yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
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