<x-app-layout>
    <!-- Fullscreen Fireworks Overlay Canvas (pointer-events-none) -->
    <canvas id="fireworksCanvas" class="fixed inset-0 w-full h-full pointer-events-none z-50"></canvas>

    <div class="min-h-screen py-6 sm:py-10 pb-20 relative overflow-hidden" x-data="resultPolling()">
        <!-- Ambient Neon Glows -->
        <div class="absolute -top-32 left-1/4 w-96 h-96 bg-fuchsia-600/20 blur-[130px] rounded-full pointer-events-none"></div>
        <div class="absolute top-1/3 -right-24 w-80 h-80 bg-cyan-500/15 blur-[120px] rounded-full pointer-events-none"></div>
        <div class="absolute bottom-0 -left-24 w-80 h-80 bg-amber-500/10 blur-[120px] rounded-full pointer-events-none"></div>

        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 space-y-6">

            <!-- Hero Result Card -->
            <div class="relative overflow-hidden rounded-3xl border border-white/15 bg-slate-900/80 backdrop-blur-2xl shadow-[0_25px_70px_-15px_rgba(0,0,0,0.75)]">
                <!-- Top Aurora Banner -->
                <div class="relative p-6 sm:p-10 text-center overflow-hidden border-b border-white/10"
                     :class="myRank === 1
                         ? 'bg-gradient-to-br from-amber-500/25 via-fuchsia-600/20 to-indigo-900/50'
                         : 'bg-gradient-to-br from-indigo-600/25 via-fuchsia-600/15 to-slate-900/70'">

                    <!-- Animated Radial Ring for #1 -->
                    <div x-show="myRank === 1" class="absolute inset-0 flex items-center justify-center pointer-events-none">
                        <div class="w-72 h-72 rounded-full bg-amber-400/15 blur-3xl animate-pulse"></div>
                    </div>

                    <div class="relative z-10">
                        <!-- Status Chip -->
                        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-bold uppercase tracking-widest border mb-5"
                             :class="roomStatus === 'finished'
                                 ? 'bg-emerald-500/15 text-emerald-300 border-emerald-500/30'
                                 : 'bg-amber-500/15 text-amber-300 border-amber-500/30'">
                            <span class="w-2 h-2 rounded-full"
                                  :class="roomStatus === 'finished' ? 'bg-emerald-400' : 'bg-amber-400 animate-ping'"></span>
                            <span x-text="roomStatus === 'finished' ? 'Hasil Final Resmi' : 'Menunggu Ketua Menutup Room'"></span>
                        </div>

                        <!-- Rank 1 Celebration -->
                        <template x-if="myRank === 1">
                            <div class="space-y-2 mb-7">
                                <div class="inline-flex items-center justify-center w-20 h-20 rounded-3xl bg-gradient-to-br from-yellow-300 via-amber-400 to-orange-500 text-4xl shadow-[0_0_40px_rgba(251,191,36,0.55)] mb-2 animate-bounce">
                                    🏆
                                </div>
                                <h2 class="text-3xl sm:text-5xl font-black tracking-tight text-transparent bg-clip-text bg-gradient-to-r from-yellow-200 via-amber-300 to-yellow-500">
                                    LUAR BIASA! JUARA 1!
                                </h2>
                                <p class="text-amber-100/85 text-sm sm:text-base font-medium max-w-md mx-auto">
                                    Kamu memimpin klasemen sementara dan mengalahkan semua peserta lain!
                                </p>
                            </div>
                        </template>

                        <!-- Rank 2+ Encouragement -->
                        <template x-if="myRank !== 1">
                            <div class="space-y-2 mb-7">
                                <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-white/10 border border-white/15 text-3xl mb-2">
                                    🎯
                                </div>
                                <h2 class="text-2xl sm:text-4xl font-black tracking-tight text-transparent bg-clip-text bg-gradient-to-r from-fuchsia-300 via-violet-200 to-cyan-300">
                                    Permainan Selesai!
                                </h2>
                                <p class="text-gray-300 text-sm sm:text-base font-medium max-w-md mx-auto">
                                    Kerja bagus! Terus tingkatkan kecepatan dan ketepatanmu untuk merebut posisi #1.
                                </p>
                            </div>
                        </template>

                        <!-- Stat Cards -->
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 sm:gap-4 max-w-xl mx-auto">
                            <div class="bg-black/40 backdrop-blur-xl border border-white/15 rounded-2xl p-4 sm:p-5 transition-transform hover:-translate-y-0.5">
                                <p class="text-[11px] font-bold text-gray-400 uppercase tracking-widest mb-1">Skor Kamu</p>
                                <p class="text-3xl sm:text-4xl font-black text-transparent bg-clip-text bg-gradient-to-r from-fuchsia-300 to-cyan-300" x-text="displayedScore"></p>
                            </div>

                            <div class="bg-black/40 backdrop-blur-xl border border-white/15 rounded-2xl p-4 sm:p-5 transition-transform hover:-translate-y-0.5"
                                 :class="myRank === 1 ? 'border-amber-400/40 bg-amber-500/10' : ''">
                                <p class="text-[11px] font-bold text-gray-400 uppercase tracking-widest mb-1">Peringkat</p>
                                <p class="text-3xl sm:text-4xl font-black"
                                   :class="myRank === 1 ? 'text-amber-300' : 'text-white'"
                                   x-text="'#' + myRank"></p>
                            </div>

                            <div class="col-span-2 sm:col-span-1 bg-black/40 backdrop-blur-xl border border-white/15 rounded-2xl p-4 sm:p-5 transition-transform hover:-translate-y-0.5">
                                <p class="text-[11px] font-bold text-gray-400 uppercase tracking-widest mb-1">Total Pemain</p>
                                <p class="text-3xl sm:text-4xl font-black text-white" x-text="participants.length"></p>
                            </div>
                        </div>

                        <!-- Replay Fireworks for Rank 1 + Autoplay Fallback Prompt only if browser blocked audio -->
                        <div x-show="myRank === 1" class="mt-6 flex flex-wrap items-center justify-center gap-2.5">
                            <button type="button"
                                    @click="FireworksEngine.unlock(true); launchFireworksShow(4500)"
                                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-amber-400/20 hover:bg-amber-400/30 border border-amber-300/40 text-amber-200 text-xs sm:text-sm font-bold transition-all active:scale-95">
                                <span>🎆</span>
                                <span>Nyalakan Kembang Api Lagi</span>
                            </button>
                            <button type="button"
                                    x-show="audioBlocked"
                                    x-transition
                                    @click="FireworksEngine.unlock(true); audioBlocked = false; launchFireworksShow(3500)"
                                    style="display: none;"
                                    class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-emerald-500/20 hover:bg-emerald-500/30 border border-emerald-400/40 text-emerald-200 text-xs sm:text-sm font-bold transition-all animate-pulse">
                                <span>🔊</span>
                                <span>Ketuk untuk Aktifkan Suara Browser</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Top 3 Podium (shown when >= 2 players) -->
                <div x-show="sortedParticipants.length >= 2" class="px-5 sm:px-8 pt-7 pb-4 border-b border-white/10 bg-black/20">
                    <div class="text-center mb-5">
                        <span class="text-xs font-bold uppercase tracking-widest text-gray-400">Podium Teratas</span>
                    </div>

                    <div class="grid grid-cols-3 gap-2 sm:gap-4 items-end max-w-xl mx-auto">
                        <!-- #2 Silver -->
                        <div class="flex flex-col items-center text-center" x-show="sortedParticipants[1]">
                            <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-2xl bg-gradient-to-br from-slate-200 to-slate-500 text-slate-900 font-black flex items-center justify-center text-base sm:text-lg shadow-lg mb-2">
                                <span x-text="sortedParticipants[1] ? sortedParticipants[1].name.substring(0, 1).toUpperCase() : ''"></span>
                            </div>
                            <p class="text-xs sm:text-sm font-bold text-gray-200 truncate w-full px-1" x-text="sortedParticipants[1]?.name"></p>
                            <p class="text-xs font-black text-cyan-300 mb-2" x-text="(sortedParticipants[1]?.score ?? 0) + ' pts'"></p>
                            <div class="w-full h-16 sm:h-20 rounded-t-2xl bg-gradient-to-b from-slate-300/25 to-slate-500/10 border border-white/15 flex items-center justify-center font-black text-lg text-slate-200">
                                #2
                            </div>
                        </div>

                        <!-- #1 Gold -->
                        <div class="flex flex-col items-center text-center" x-show="sortedParticipants[0]">
                            <div class="text-xl sm:text-2xl mb-1">👑</div>
                            <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-2xl bg-gradient-to-br from-yellow-300 via-amber-400 to-amber-600 text-amber-950 font-black flex items-center justify-center text-xl sm:text-2xl shadow-[0_0_25px_rgba(251,191,36,0.45)] mb-2">
                                <span x-text="sortedParticipants[0] ? sortedParticipants[0].name.substring(0, 1).toUpperCase() : ''"></span>
                            </div>
                            <p class="text-xs sm:text-sm font-black text-amber-200 truncate w-full px-1" x-text="sortedParticipants[0]?.name"></p>
                            <p class="text-xs font-black text-amber-300 mb-2" x-text="(sortedParticipants[0]?.score ?? 0) + ' pts'"></p>
                            <div class="w-full h-24 sm:h-28 rounded-t-2xl bg-gradient-to-b from-amber-400/35 to-amber-600/10 border border-amber-300/30 flex items-center justify-center font-black text-2xl text-amber-200 shadow-inner">
                                #1
                            </div>
                        </div>

                        <!-- #3 Bronze -->
                        <div class="flex flex-col items-center text-center">
                            <template x-if="sortedParticipants[2]">
                                <div class="w-full flex flex-col items-center">
                                    <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-2xl bg-gradient-to-br from-amber-600 to-amber-900 text-amber-100 font-black flex items-center justify-center text-base shadow-lg mb-2">
                                        <span x-text="sortedParticipants[2].name.substring(0, 1).toUpperCase()"></span>
                                    </div>
                                    <p class="text-xs sm:text-sm font-bold text-gray-200 truncate w-full px-1" x-text="sortedParticipants[2].name"></p>
                                    <p class="text-xs font-black text-amber-400 mb-2" x-text="sortedParticipants[2].score + ' pts'"></p>
                                    <div class="w-full h-12 sm:h-14 rounded-t-2xl bg-gradient-to-b from-amber-700/30 to-amber-900/10 border border-amber-600/25 flex items-center justify-center font-black text-base text-amber-300">
                                        #3
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>

                <!-- Klasemen Lengkap -->
                <div class="p-5 sm:p-8">
                    <div class="flex items-center justify-between gap-3 mb-5">
                        <h4 class="text-lg sm:text-xl font-black text-white flex items-center gap-2.5">
                            <span class="p-2 rounded-xl bg-fuchsia-500/20 text-fuchsia-400 border border-fuchsia-500/30">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            </span>
                            Klasemen Akhir Pemain
                        </h4>
                        <span class="text-xs text-gray-400 font-semibold" x-show="roomStatus !== 'finished'">Live update</span>
                    </div>

                    <div class="space-y-3">
                        <template x-for="(p, idx) in sortedParticipants" :key="p.id">
                            <div class="relative overflow-hidden rounded-2xl p-4 border transition-all"
                                 :class="p.id === myId
                                     ? 'bg-fuchsia-500/15 border-fuchsia-400/50 shadow-[0_0_25px_rgba(217,70,239,0.18)]'
                                     : 'bg-white/5 border-white/10 hover:bg-white/10'">

                                <!-- Subtle score bar background -->
                                <div class="absolute inset-y-0 left-0 bg-gradient-to-r from-fuchsia-500/10 to-cyan-500/5 pointer-events-none transition-all duration-500"
                                     :style="`width: ${topScore > 0 ? Math.round((p.score / topScore) * 100) : 0}%`"></div>

                                <div class="relative z-10 flex items-center justify-between gap-3">
                                    <div class="flex items-center gap-3 min-w-0 flex-1">
                                        <div class="w-10 h-10 rounded-xl flex-shrink-0 flex items-center justify-center font-black text-sm shadow-inner"
                                             :class="idx === 0 ? 'bg-gradient-to-br from-yellow-300 to-amber-500 text-amber-950' :
                                                    (idx === 1 ? 'bg-gradient-to-br from-slate-200 to-slate-400 text-slate-900' :
                                                    (idx === 2 ? 'bg-gradient-to-br from-amber-600 to-amber-800 text-amber-100' : 'bg-white/10 text-gray-300'))"
                                             x-text="'#' + (idx + 1)">
                                        </div>

                                        <div class="min-w-0 flex-1">
                                            <div class="flex flex-wrap items-center gap-1.5">
                                                <span class="font-bold text-white text-sm sm:text-base truncate" x-text="p.name"></span>
                                                <template x-if="p.id === myId">
                                                    <span class="text-[10px] font-bold uppercase tracking-wider bg-fuchsia-500/30 text-fuchsia-200 border border-fuchsia-400/30 px-2 py-0.5 rounded-md">Kamu</span>
                                                </template>
                                                <template x-if="p.room_streak >= 4">
                                                    <span class="text-sm" title="Mahkota">👑</span>
                                                </template>
                                                <template x-if="p.room_streak >= 1 && p.room_streak < 4">
                                                    <span class="text-xs" title="Pemain Aktif">⭐</span>
                                                </template>
                                            </div>
                                            <div class="mt-1">
                                                <span x-show="p.status === 'finished'" class="inline-flex items-center gap-1 text-xs text-emerald-300 font-semibold">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                                    Selesai
                                                </span>
                                                <span x-show="p.status !== 'finished'" class="inline-flex items-center gap-1.5 text-xs text-amber-300 font-semibold">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-400 animate-ping"></span>
                                                    Mengerjakan...
                                                </span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="text-right flex-shrink-0">
                                        <p class="text-2xl font-black text-transparent bg-clip-text bg-gradient-to-r from-fuchsia-300 to-cyan-300" x-text="p.score"></p>
                                        <p class="text-[10px] uppercase tracking-widest text-gray-400 font-bold">Poin</p>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>

                    <div class="mt-8 pt-6 border-t border-white/10 flex flex-col sm:flex-row justify-center gap-3">
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center px-7 py-3.5 bg-gradient-to-r from-indigo-600 to-fuchsia-600 hover:from-indigo-500 hover:to-fuchsia-500 rounded-2xl font-bold text-sm text-white uppercase tracking-wider transition-all shadow-lg hover:-translate-y-0.5">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                            Kembali ke Dashboard
                        </a>
                    </div>
                </div>
            </div>
        </div>

        @php
            $participantsData = $allParticipants->map(function($p) {
                return [
                    'id' => $p->id,
                    'name' => $p->user_id ? $p->user->name : $p->guest_name . ' (Guest)',
                    'status' => $p->status,
                    'score' => $p->score,
                    'room_streak' => $p->user_id ? $p->user->room_streak : 0
                ];
            });
        @endphp

        <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>
        <script>
            // Custom HTML5 Canvas Fireworks Engine + Auto-Playing Web Audio / WAV Fallback
            const FireworksEngine = (() => {
                let canvas, ctx, animationId = null;
                let rockets = [], particles = [];
                let activeUntil = 0;
                let lastLaunch = 0;
                let audioCtx = null;
                let noiseBuffer = null;
                let soundEnabled = true;
                let fallbackWavUrl = null;
                let onStateChange = null;
                const palette = ['#facc15', '#f472b6', '#38bdf8', '#34d399', '#a78bfa', '#fb7185', '#ffffff'];

                function buildFireworkWavUrl() {
                    if (fallbackWavUrl) return fallbackWavUrl;
                    try {
                        const sampleRate = 22050;
                        const durationSec = 0.75;
                        const length = Math.floor(sampleRate * durationSec);
                        const buffer = new ArrayBuffer(44 + length * 2);
                        const view = new DataView(buffer);

                        const writeStr = (offset, str) => {
                            for (let i = 0; i < str.length; i++) view.setUint8(offset + i, str.charCodeAt(i));
                        };
                        writeStr(0, 'RIFF');
                        view.setUint32(4, 36 + length * 2, true);
                        writeStr(8, 'WAVE');
                        writeStr(12, 'fmt ');
                        view.setUint32(16, 16, true);
                        view.setUint16(20, 1, true);
                        view.setUint16(22, 1, true);
                        view.setUint32(24, sampleRate, true);
                        view.setUint32(28, sampleRate * 2, true);
                        view.setUint16(32, 2, true);
                        view.setUint16(34, 16, true);
                        writeStr(36, 'data');
                        view.setUint32(40, length * 2, true);

                        let lp = 0;
                        for (let i = 0; i < length; i++) {
                            const t = i / sampleRate;
                            const env = Math.exp(-t * 5.2);
                            const thump = Math.sin(2 * Math.PI * (120 * Math.exp(-t * 6) + 32) * t) * Math.exp(-t * 7.5);
                            const noise = (Math.random() * 2 - 1);
                            lp = lp * 0.82 + noise * 0.18;
                            const crackle = (t > 0.06 && Math.random() > 0.985) ? (Math.random() * 2 - 1) * 0.65 * Math.exp(-(t - 0.06) * 3.5) : 0;
                            const sample = Math.max(-1, Math.min(1, (thump * 0.5 + lp * env * 0.85 + crackle) * 0.75));
                            view.setInt16(44 + i * 2, sample * 32767, true);
                        }

                        fallbackWavUrl = URL.createObjectURL(new Blob([buffer], { type: 'audio/wav' }));
                    } catch (e) {}
                    return fallbackWavUrl;
                }

                function playHtmlAudioFallback() {
                    const url = buildFireworkWavUrl();
                    if (!url) return Promise.resolve(false);
                    try {
                        const audio = new Audio(url);
                        audio.volume = 0.65;
                        const p = audio.play();
                        if (p && typeof p.then === 'function') {
                            return p.then(() => true).catch(() => false);
                        }
                        return Promise.resolve(true);
                    } catch (e) {
                        return Promise.resolve(false);
                    }
                }

                function getAudioContext() {
                    if (!soundEnabled) return null;
                    const AudioCtx = window.AudioContext || window.webkitAudioContext;
                    if (!AudioCtx) return null;
                    if (!audioCtx) {
                        audioCtx = new AudioCtx();
                        const bufferSize = audioCtx.sampleRate * 1.5;
                        noiseBuffer = audioCtx.createBuffer(1, bufferSize, audioCtx.sampleRate);
                        const data = noiseBuffer.getChannelData(0);
                        for (let i = 0; i < bufferSize; i++) {
                            data[i] = Math.random() * 2 - 1;
                        }
                    }
                    return audioCtx;
                }

                function notifyBlockedState(blocked) {
                    if (typeof onStateChange === 'function') {
                        onStateChange(blocked);
                    }
                }

                function unlock() {
                    const ac = getAudioContext();
                    if (!ac) return Promise.resolve(false);
                    if (ac.state === 'running') {
                        notifyBlockedState(false);
                        return Promise.resolve(true);
                    }
                    return ac.resume().then(() => {
                        const running = ac.state === 'running';
                        notifyBlockedState(!running);
                        return running;
                    }).catch(() => {
                        notifyBlockedState(true);
                        return false;
                    });
                }

                function withRunningAudio(callback, fallbackToHtmlAudio = false) {
                    const ac = getAudioContext();
                    if (!ac) return;
                    if (ac.state === 'running') {
                        notifyBlockedState(false);
                        callback(ac);
                        return;
                    }
                    ac.resume().then(() => {
                        if (ac.state === 'running') {
                            notifyBlockedState(false);
                            callback(ac);
                        } else if (fallbackToHtmlAudio) {
                            playHtmlAudioFallback().then((played) => {
                                notifyBlockedState(!played);
                            });
                        } else {
                            notifyBlockedState(true);
                        }
                    }).catch(() => {
                        if (fallbackToHtmlAudio) {
                            playHtmlAudioFallback().then((played) => {
                                notifyBlockedState(!played);
                            });
                        } else {
                            notifyBlockedState(true);
                        }
                    });
                }

                function setSoundEnabled(enabled) {
                    soundEnabled = !!enabled;
                    if (soundEnabled) unlock();
                }

                function setBlockedListener(cb) {
                    onStateChange = cb;
                }

                function playLaunchSound() {
                    withRunningAudio((ac) => {
                        if (!noiseBuffer) return;
                        const now = ac.currentTime;

                        const src = ac.createBufferSource();
                        src.buffer = noiseBuffer;

                        const filter = ac.createBiquadFilter();
                        filter.type = 'bandpass';
                        filter.frequency.setValueAtTime(420, now);
                        filter.frequency.exponentialRampToValueAtTime(1400, now + 0.35);
                        filter.Q.value = 3.5;

                        const gain = ac.createGain();
                        gain.gain.setValueAtTime(0.001, now);
                        gain.gain.linearRampToValueAtTime(0.06, now + 0.08);
                        gain.gain.exponentialRampToValueAtTime(0.001, now + 0.38);

                        src.connect(filter).connect(gain).connect(ac.destination);
                        src.start(now);
                        src.stop(now + 0.4);
                    }, false);
                }

                function playExplosionSound() {
                    withRunningAudio((ac) => {
                        if (!noiseBuffer) return;
                        const now = ac.currentTime;

                        const osc = ac.createOscillator();
                        const oscGain = ac.createGain();
                        osc.type = 'triangle';
                        osc.frequency.setValueAtTime(140, now);
                        osc.frequency.exponentialRampToValueAtTime(34, now + 0.42);
                        oscGain.gain.setValueAtTime(0.32, now);
                        oscGain.gain.exponentialRampToValueAtTime(0.001, now + 0.45);
                        osc.connect(oscGain).connect(ac.destination);
                        osc.start(now);
                        osc.stop(now + 0.46);

                        const burst = ac.createBufferSource();
                        burst.buffer = noiseBuffer;
                        const lp = ac.createBiquadFilter();
                        lp.type = 'lowpass';
                        lp.frequency.setValueAtTime(2200, now);
                        lp.frequency.exponentialRampToValueAtTime(220, now + 0.55);

                        const burstGain = ac.createGain();
                        burstGain.gain.setValueAtTime(0.36, now);
                        burstGain.gain.exponentialRampToValueAtTime(0.001, now + 0.6);
                        burst.connect(lp).connect(burstGain).connect(ac.destination);
                        burst.start(now);
                        burst.stop(now + 0.62);

                        for (let i = 0; i < 4; i++) {
                            const offset = 0.06 + Math.random() * 0.28;
                            const crack = ac.createBufferSource();
                            crack.buffer = noiseBuffer;
                            const hp = ac.createBiquadFilter();
                            hp.type = 'bandpass';
                            hp.frequency.setValueAtTime(2600 + Math.random() * 2400, now + offset);
                            hp.Q.value = 2.0;

                            const cGain = ac.createGain();
                            cGain.gain.setValueAtTime(0.11, now + offset);
                            cGain.gain.exponentialRampToValueAtTime(0.001, now + offset + 0.055);
                            crack.connect(hp).connect(cGain).connect(ac.destination);
                            crack.start(now + offset);
                            crack.stop(now + offset + 0.06);
                        }
                    }, true);
                }

                function resize() {
                    if (!canvas) return;
                    canvas.width = window.innerWidth;
                    canvas.height = window.innerHeight;
                }

                function initCanvas() {
                    if (canvas) return;
                    canvas = document.getElementById('fireworksCanvas');
                    if (!canvas) return;
                    ctx = canvas.getContext('2d');
                    resize();
                    window.addEventListener('resize', resize);

                    const tryUnlock = () => {
                        unlock().then((ok) => {
                            if (ok) {
                                window.removeEventListener('pointerdown', tryUnlock);
                                window.removeEventListener('touchstart', tryUnlock);
                                window.removeEventListener('keydown', tryUnlock);
                            }
                        });
                    };
                    window.addEventListener('pointerdown', tryUnlock);
                    window.addEventListener('touchstart', tryUnlock);
                    window.addEventListener('keydown', tryUnlock);
                }

                function spawnRocket() {
                    const startX = canvas.width * (0.15 + Math.random() * 0.7);
                    const targetY = canvas.height * (0.12 + Math.random() * 0.32);
                    const color = palette[Math.floor(Math.random() * palette.length)];
                    rockets.push({
                        x: startX,
                        y: canvas.height + 10,
                        vx: (Math.random() - 0.5) * 2.4,
                        vy: -(8.5 + Math.random() * 4.5),
                        targetY,
                        color,
                        trail: []
                    });
                    playLaunchSound();
                }

                function explode(x, y, baseColor) {
                    playExplosionSound();
                    const count = 48 + Math.floor(Math.random() * 28);
                    const secondary = palette[Math.floor(Math.random() * palette.length)];
                    for (let i = 0; i < count; i++) {
                        const angle = (Math.PI * 2 * i) / count + (Math.random() - 0.5) * 0.2;
                        const speed = 2 + Math.random() * 5.8;
                        particles.push({
                            x,
                            y,
                            vx: Math.cos(angle) * speed,
                            vy: Math.sin(angle) * speed,
                            alpha: 1,
                            decay: 0.012 + Math.random() * 0.014,
                            color: i % 3 === 0 ? secondary : baseColor,
                            size: 2 + Math.random() * 2.2
                        });
                    }
                }

                function frame(now) {
                    ctx.globalCompositeOperation = 'destination-out';
                    ctx.fillStyle = 'rgba(0, 0, 0, 0.22)';
                    ctx.fillRect(0, 0, canvas.width, canvas.height);
                    ctx.globalCompositeOperation = 'lighter';

                    if (now < activeUntil && now - lastLaunch > 320) {
                        spawnRocket();
                        if (Math.random() > 0.45) spawnRocket();
                        lastLaunch = now;
                    }

                    for (let i = rockets.length - 1; i >= 0; i--) {
                        const r = rockets[i];
                        r.trail.push({ x: r.x, y: r.y });
                        if (r.trail.length > 6) r.trail.shift();

                        r.x += r.vx;
                        r.y += r.vy;
                        r.vy += 0.12;

                        ctx.strokeStyle = r.color;
                        ctx.lineWidth = 2.5;
                        ctx.beginPath();
                        if (r.trail.length > 0) {
                            ctx.moveTo(r.trail[0].x, r.trail[0].y);
                            for (const pt of r.trail) ctx.lineTo(pt.x, pt.y);
                        }
                        ctx.stroke();

                        if (r.y <= r.targetY || r.vy >= -1) {
                            explode(r.x, r.y, r.color);
                            rockets.splice(i, 1);
                        }
                    }

                    for (let i = particles.length - 1; i >= 0; i--) {
                        const p = particles[i];
                        p.x += p.vx;
                        p.y += p.vy;
                        p.vy += 0.065;
                        p.vx *= 0.985;
                        p.alpha -= p.decay;

                        if (p.alpha <= 0) {
                            particles.splice(i, 1);
                            continue;
                        }

                        ctx.globalAlpha = p.alpha;
                        ctx.fillStyle = p.color;
                        ctx.beginPath();
                        ctx.arc(p.x, p.y, p.size, 0, Math.PI * 2);
                        ctx.fill();
                    }

                    ctx.globalAlpha = 1;

                    if (now < activeUntil || rockets.length > 0 || particles.length > 0) {
                        animationId = requestAnimationFrame(frame);
                    } else {
                        ctx.clearRect(0, 0, canvas.width, canvas.height);
                        animationId = null;
                    }
                }

                function launch(durationMs = 4500) {
                    initCanvas();
                    unlock();
                    if (!canvas) return;
                    const now = performance.now();
                    activeUntil = Math.max(activeUntil, now + durationMs);
                    spawnRocket();
                    spawnRocket();

                    if (typeof confetti === 'function') {
                        confetti({
                            particleCount: 70,
                            spread: 80,
                            origin: { y: 0.65 },
                            colors: ['#facc15', '#f472b6', '#38bdf8', '#34d399'],
                            zIndex: 60
                        });
                    }

                    if (!animationId) {
                        lastLaunch = now;
                        animationId = requestAnimationFrame(frame);
                    }
                }

                return { launch, unlock, setSoundEnabled, setBlockedListener };
            })();

            document.addEventListener('alpine:init', () => {
                Alpine.data('resultPolling', () => ({
                    roomId: '{{ $room->id }}',
                    myId: {{ $participant->id }},
                    roomStatus: '{{ $room->status }}',
                    participants: @json($participantsData),
                    displayedScore: 0,
                    soundEnabled: true,
                    audioBlocked: false,
                    pollInterval: null,
                    celebratedInitial: false,
                    celebratedFinal: false,

                    init() {
                        FireworksEngine.setBlockedListener((blocked) => {
                            this.audioBlocked = blocked;
                        });
                        this.animateScore(this.myScore);

                        if (this.myRank === 1 && !this.celebratedInitial) {
                            this.celebratedInitial = true;
                            setTimeout(() => this.launchFireworksShow(5000), 150);
                        }
                        if (this.roomStatus === 'finished') {
                            this.celebratedFinal = true;
                        }

                        this.pollInterval = setInterval(() => {
                            if (this.roomStatus === 'finished') {
                                clearInterval(this.pollInterval);
                                return;
                            }
                            this.fetchStatus();
                        }, 2000);
                    },

                    get sortedParticipants() {
                        return [...this.participants].sort((a, b) => b.score - a.score);
                    },

                    get topScore() {
                        return this.sortedParticipants[0]?.score ?? 0;
                    },

                    get myRank() {
                        const idx = this.sortedParticipants.findIndex(p => p.id === this.myId);
                        return idx === -1 ? 1 : idx + 1;
                    },

                    get myScore() {
                        const me = this.participants.find(p => p.id === this.myId);
                        return me ? me.score : 0;
                    },

                    animateScore(target) {
                        const start = this.displayedScore;
                        const diff = target - start;
                        if (diff === 0) {
                            this.displayedScore = target;
                            return;
                        }
                        const duration = 550;
                        const startTime = performance.now();
                        const step = (now) => {
                            const progress = Math.min(1, (now - startTime) / duration);
                            this.displayedScore = Math.round(start + diff * (1 - Math.pow(1 - progress, 3)));
                            if (progress < 1) requestAnimationFrame(step);
                        };
                        requestAnimationFrame(step);
                    },

                    launchFireworksShow(durationMs = 4500) {
                        FireworksEngine.setSoundEnabled(true);
                        FireworksEngine.launch(durationMs);
                    },

                    async fetchStatus() {
                        try {
                            const res = await fetch(`/room/${this.roomId}/status`);
                            const data = await res.json();
                            const prevStatus = this.roomStatus;
                            this.roomStatus = data.status;
                            this.participants = data.participants || [];
                            this.animateScore(this.myScore);

                            if (prevStatus !== 'finished' && this.roomStatus === 'finished' && this.myRank === 1 && !this.celebratedFinal) {
                                this.celebratedFinal = true;
                                this.launchFireworksShow(5500);
                            }
                        } catch (e) {
                            console.error('Failed to poll status', e);
                        }
                    }
                }));
            });
        </script>
    </div>
</x-app-layout>
