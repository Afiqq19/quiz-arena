<x-app-layout>
    <div class="min-h-screen pb-20 relative overflow-hidden" x-data="monitorRoom()">
        <!-- Ambient Background Glows -->
        <div class="absolute -top-32 -right-32 w-80 h-80 bg-fuchsia-600/20 blur-[110px] rounded-full pointer-events-none"></div>
        <div class="absolute top-48 -left-32 w-80 h-80 bg-cyan-600/15 blur-[110px] rounded-full pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6 relative z-10 pt-6 sm:pt-10">

            <!-- Header Card -->
            <div class="bg-white/5 backdrop-blur-xl border border-white/10 p-5 sm:p-6 rounded-3xl shadow-2xl flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2.5 mb-1.5">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider border"
                              :class="status === 'waiting'
                                  ? 'bg-amber-500/15 text-amber-300 border-amber-500/30'
                                  : (status === 'playing'
                                      ? 'bg-emerald-500/15 text-emerald-300 border-emerald-500/30'
                                      : 'bg-rose-500/15 text-rose-300 border-rose-500/30')">
                            <span class="w-2 h-2 rounded-full"
                                  :class="status === 'waiting'
                                      ? 'bg-amber-400'
                                      : (status === 'playing' ? 'bg-emerald-400 animate-ping' : 'bg-rose-400')"></span>
                            <span x-text="status === 'waiting' ? 'Menunggu Peserta' : (status === 'playing' ? 'Sedang Berlangsung' : 'Telah Selesai')"></span>
                        </span>
                        <span class="text-xs text-gray-400 font-semibold">Host Monitor</span>
                    </div>
                    <h2 class="font-black text-2xl sm:text-3xl tracking-tight text-transparent bg-clip-text bg-gradient-to-r from-fuchsia-400 via-violet-300 to-cyan-400 truncate">
                        {{ $room->title }}
                    </h2>
                </div>

                <!-- Access Code Pill -->
                <div class="w-full md:w-auto flex items-center justify-between md:justify-end gap-3 bg-gray-900/80 border border-white/10 pl-4 pr-2 py-2 rounded-2xl shadow-inner">
                    <span class="text-gray-400 font-bold text-xs tracking-widest uppercase whitespace-nowrap">Kode Akses</span>
                    <button type="button"
                            @click="copyCode()"
                            class="flex items-center gap-2 text-sm sm:text-xl font-mono font-black text-white whitespace-nowrap bg-gradient-to-r from-fuchsia-600 to-blue-600 hover:from-fuchsia-500 hover:to-blue-500 px-3.5 sm:px-4 py-1.5 rounded-xl shadow-lg transition-all active:scale-95">
                        <span x-text="code"></span>
                        <span x-show="!copied" class="text-[11px] sm:text-xs font-sans font-semibold bg-white/15 px-2 py-0.5 rounded-md">Salin</span>
                        <span x-show="copied" style="display: none;" class="text-[11px] sm:text-xs font-sans font-semibold bg-emerald-500/30 text-emerald-200 px-2 py-0.5 rounded-md">Tersalin!</span>
                    </button>
                </div>
            </div>

            @if(session('success'))
                <div class="bg-emerald-500/10 border border-emerald-500/30 text-emerald-300 p-4 rounded-2xl shadow-lg backdrop-blur-md flex items-center gap-3" role="alert">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <p class="font-semibold text-sm sm:text-base">{{ session('success') }}</p>
                </div>
            @endif

            @if(session('error'))
                <div class="bg-rose-500/10 border border-rose-500/30 text-rose-300 p-4 rounded-2xl shadow-lg backdrop-blur-md flex items-center gap-3" role="alert">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <p class="font-semibold text-sm sm:text-base">{{ session('error') }}</p>
                </div>
            @endif

            <!-- Timer & Controls Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

                <!-- Synchronized Timer & Specs Card -->
                <div class="lg:col-span-5 bg-gradient-to-br from-slate-900/95 via-slate-900/90 to-indigo-950/60 p-5 sm:p-7 rounded-3xl border border-white/10 shadow-xl relative overflow-hidden">
                    <div class="absolute -right-12 -top-12 w-44 h-44 bg-fuchsia-500/10 rounded-full blur-2xl pointer-events-none"></div>

                    <div class="flex items-center justify-between gap-2 mb-4 relative z-10">
                        <div class="text-gray-400 text-xs uppercase tracking-widest font-bold flex items-center gap-2">
                            <svg class="w-4 h-4 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <span x-text="status === 'playing' ? 'Sisa Waktu Room (Sinkron)' : 'Total Durasi Room'"></span>
                        </div>
                        <span class="text-xs font-semibold px-2.5 py-1 rounded-lg bg-white/5 border border-white/10 text-gray-300"
                              x-text="formatReadableDuration(totalSeconds)"></span>
                    </div>

                    <!-- Countdown Display -->
                    <div class="bg-black/35 border border-white/10 rounded-2xl p-4 sm:p-5 mb-5 relative z-10">
                        <div class="flex items-baseline justify-between gap-3">
                            <div class="font-mono font-black text-4xl sm:text-5xl tracking-tight transition-colors"
                                 :class="status === 'finished'
                                     ? 'text-rose-400'
                                     : (status === 'playing' && remainingSeconds <= 15
                                         ? 'text-rose-400 animate-pulse'
                                         : (status === 'playing' && remainingSeconds <= 60
                                             ? 'text-amber-400'
                                             : 'text-transparent bg-clip-text bg-gradient-to-r from-emerald-300 via-cyan-300 to-blue-400'))"
                                 x-text="status === 'finished' ? '00:00' : formatClock(status === 'playing' ? remainingSeconds : totalSeconds)">
                            </div>
                            <span class="text-xs font-bold uppercase tracking-wider text-gray-400"
                                  x-text="status === 'playing' ? 'Berjalan' : (status === 'waiting' ? 'Siap' : 'Habis')"></span>
                        </div>

                        <!-- Progress Bar -->
                        <div class="w-full h-2.5 bg-white/10 rounded-full overflow-hidden mt-3">
                            <div class="h-full rounded-full transition-all duration-500"
                                 :class="status === 'finished'
                                     ? 'bg-rose-500'
                                     : (remainingSeconds <= 15 && status === 'playing'
                                         ? 'bg-gradient-to-r from-rose-500 to-red-500'
                                         : (remainingSeconds <= 60 && status === 'playing'
                                             ? 'bg-gradient-to-r from-amber-400 to-orange-500'
                                             : 'bg-gradient-to-r from-emerald-400 via-cyan-400 to-blue-500'))"
                                 :style="`width: ${progressPercent}%`">
                            </div>
                        </div>
                        <p class="text-[11px] text-gray-400 mt-2.5" x-show="status === 'playing'">
                            Waktu berjalan serentak untuk pemilik room &amp; semua peserta. Permainan otomatis selesai saat 00:00.
                        </p>
                        <p class="text-[11px] text-gray-400 mt-2.5" x-show="status === 'waiting'">
                            {{ $room->total_questions }} soal &times; {{ $room->timer_per_question }} detik = <span class="text-cyan-300 font-semibold" x-text="formatReadableDuration(totalSeconds)"></span>
                        </p>
                    </div>

                    <!-- Room Specs -->
                    <div class="grid grid-cols-3 gap-2.5 relative z-10">
                        <div class="bg-black/30 px-3 py-3 rounded-xl border border-white/5 text-center">
                            <span class="block text-[11px] text-gray-400 font-medium">Total Soal</span>
                            <span class="text-white font-black text-lg">{{ $room->total_questions }}</span>
                        </div>
                        <div class="bg-black/30 px-3 py-3 rounded-xl border border-white/5 text-center">
                            <span class="block text-[11px] text-gray-400 font-medium">Per Soal</span>
                            <span class="text-white font-black text-lg">{{ $room->timer_per_question }}s</span>
                        </div>
                        <div class="bg-black/30 px-3 py-3 rounded-xl border border-white/5 text-center">
                            <span class="block text-[11px] text-gray-400 font-medium">Total Menit</span>
                            <span class="text-cyan-300 font-black text-lg" x-text="formatShortMinutes(totalSeconds)"></span>
                        </div>
                    </div>
                </div>

                <!-- Live Summary & Action Card -->
                <div class="lg:col-span-7 bg-white/5 backdrop-blur-md p-5 sm:p-7 rounded-3xl border border-white/10 shadow-xl flex flex-col justify-between gap-6">
                    <!-- Participant Mini Stats -->
                    <div class="grid grid-cols-3 gap-3">
                        <div class="bg-black/30 border border-white/10 rounded-2xl p-3.5 sm:p-4">
                            <span class="text-[11px] sm:text-xs text-gray-400 font-semibold uppercase tracking-wider block">Peserta</span>
                            <span class="text-2xl sm:text-3xl font-black text-white mt-1 block" x-text="participants.length"></span>
                        </div>
                        <div class="bg-blue-500/10 border border-blue-500/20 rounded-2xl p-3.5 sm:p-4">
                            <span class="text-[11px] sm:text-xs text-blue-300 font-semibold uppercase tracking-wider block">Mengerjakan</span>
                            <span class="text-2xl sm:text-3xl font-black text-blue-300 mt-1 block" x-text="playingCount"></span>
                        </div>
                        <div class="bg-emerald-500/10 border border-emerald-500/20 rounded-2xl p-3.5 sm:p-4">
                            <span class="text-[11px] sm:text-xs text-emerald-300 font-semibold uppercase tracking-wider block">Selesai</span>
                            <span class="text-2xl sm:text-3xl font-black text-emerald-300 mt-1 block" x-text="finishedCount"></span>
                        </div>
                    </div>

                    <!-- Reactive Control Buttons -->
                    <div class="w-full">
                        <!-- State: Waiting -->
                        <div x-show="status === 'waiting'" class="flex flex-col sm:flex-row gap-3.5">
                            <button type="button"
                                    @click="isSettingsModalOpen = true"
                                    class="w-full sm:w-auto px-6 py-4 bg-white/10 hover:bg-white/20 border border-white/20 text-white font-bold rounded-2xl shadow-lg transition-all flex items-center justify-center gap-2.5 group">
                                <svg class="w-5 h-5 text-gray-300 group-hover:rotate-90 duration-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                Pengaturan Room
                            </button>
                            <form action="{{ route('rooms.start', $room->id) }}" method="POST" class="flex-1">
                                @csrf
                                <button type="submit" class="w-full px-8 py-4 bg-gradient-to-r from-green-500 to-emerald-600 hover:from-green-400 hover:to-emerald-500 text-white font-black text-base sm:text-lg rounded-2xl shadow-[0_0_25px_rgba(16,185,129,0.35)] transition-all hover:-translate-y-0.5 active:translate-y-0 flex items-center justify-center gap-3">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    MULAI SEKARANG!
                                </button>
                            </form>
                        </div>

                        <!-- State: Playing -->
                        <div x-show="status === 'playing'" style="display: none;">
                            <form action="{{ route('rooms.close', $room->id) }}" method="POST" class="w-full">
                                @csrf
                                <button type="submit" class="w-full px-8 py-4 sm:py-5 bg-gradient-to-r from-rose-600 to-red-600 hover:from-rose-500 hover:to-red-500 text-white font-black text-lg sm:text-xl rounded-2xl shadow-[0_0_30px_rgba(225,29,72,0.35)] transition-all hover:-translate-y-0.5 active:scale-99 flex items-center justify-center gap-3">
                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 10a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1v-4z"></path></svg>
                                    AKHIRI PERMAINAN SEKARANG
                                </button>
                            </form>
                        </div>

                        <!-- State: Finished -->
                        <div x-show="status === 'finished'" style="display: none;" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3.5">
                            <a href="{{ route('rooms.export', $room->id) }}" class="flex-1 px-6 py-4 bg-emerald-500/20 border border-emerald-500/40 hover:bg-emerald-500 hover:text-white text-emerald-300 font-bold rounded-2xl shadow-[0_0_20px_rgba(16,185,129,0.2)] transition-all flex items-center justify-center gap-3">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                Unduh Hasil (Excel)
                            </a>
                            <div class="px-6 py-4 bg-white/5 border border-white/10 text-gray-300 font-bold rounded-2xl flex items-center justify-center gap-3">
                                <span class="w-3 h-3 rounded-full bg-rose-500 shadow-[0_0_10px_rgba(244,63,94,0.8)]"></span>
                                Sesi Telah Selesai
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Pengaturan -->
            <div x-show="isSettingsModalOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80 backdrop-blur-sm" style="display: none;" x-transition>
                <div class="bg-gray-900 border border-white/10 rounded-3xl shadow-2xl w-full max-w-3xl p-5 sm:p-8 max-h-[90vh] overflow-y-auto"
                     @click.away="isSettingsModalOpen = false"
                     x-data="{
                         totalQ: {{ (int) $room->total_questions }},
                         perQ: {{ (int) $room->timer_per_question }},
                         searchCategory: ''
                     }">
                    <h3 class="text-xl sm:text-2xl font-black text-white mb-6 flex items-center gap-2">
                        <svg class="w-6 h-6 text-fuchsia-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        Pengaturan Room
                    </h3>

                    <form action="{{ route('rooms.updateSettings', $room->id) }}" method="POST">
                        @csrf
                        <div class="mb-5">
                            <label class="block text-sm font-bold text-gray-300 mb-2">Judul Ruangan</label>
                            <input type="text" name="title" value="{{ $room->title }}" required class="w-full bg-black/50 border border-gray-700 text-white rounded-xl shadow-sm focus:border-fuchsia-500 focus:ring-fuchsia-500 px-4 py-3">
                        </div>

                        <div class="mb-5">
                            <label class="block text-sm font-bold text-gray-300 mb-2">Pilih Sumber Soal Quiz</label>
                            <input type="text" x-model="searchCategory" placeholder="Cari kategori kuis..." class="w-full mb-3 bg-black/50 border border-gray-700 text-white rounded-xl shadow-sm focus:border-fuchsia-500 focus:ring-fuchsia-500 px-4 py-2 text-sm">
                            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3 max-h-64 overflow-y-auto p-3 border border-gray-700 rounded-xl bg-black/50">
                                @foreach($quizzes as $quiz)
                                    <label x-show="'{{ strtolower(addslashes($quiz->title)) }}'.includes(searchCategory.toLowerCase())" class="flex items-center space-x-3 p-3 border border-gray-700 rounded-lg hover:bg-white/5 cursor-pointer transition-colors">
                                        <input type="checkbox" name="quizzes[]" value="{{ $quiz->id }}" {{ in_array($quiz->id, $selectedQuizzes) ? 'checked' : '' }} class="h-5 w-5 text-fuchsia-600 bg-gray-800 border-gray-600 rounded focus:ring-fuchsia-500 flex-shrink-0">
                                        <div class="flex-1 min-w-0">
                                            <span class="block text-sm font-bold text-gray-200 truncate" title="{{ $quiz->title }}">{{ $quiz->title }}</span>
                                            <span class="block text-[11px] text-gray-400">{{ $quiz->questions()->count() }} Soal tersedia</span>
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="block text-sm font-bold text-gray-300 mb-2">Jumlah Pertanyaan</label>
                                <input type="number" name="total_questions" x-model.number="totalQ" min="1" class="w-full bg-black/50 border border-gray-700 text-white rounded-xl shadow-sm focus:border-fuchsia-500 focus:ring-fuchsia-500 px-4 py-3">
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-300 mb-2">Waktu per Soal (Detik)</label>
                                <input type="number" name="timer_per_question" x-model.number="perQ" min="5" class="w-full bg-black/50 border border-gray-700 text-white rounded-xl shadow-sm focus:border-fuchsia-500 focus:ring-fuchsia-500 px-4 py-3">
                            </div>
                        </div>

                        <div class="mb-6 bg-cyan-500/10 border border-cyan-500/20 rounded-xl px-4 py-3 text-sm text-cyan-200 flex items-center justify-between">
                            <span>Estimasi Total Waktu Room</span>
                            <span class="font-black text-cyan-300" x-text="formatReadableDuration((totalQ || 0) * (perQ || 0))"></span>
                        </div>

                        <div class="flex justify-end gap-3">
                            <button type="button" @click="isSettingsModalOpen = false" class="px-5 py-2.5 bg-gray-800 text-gray-300 font-bold rounded-xl hover:bg-gray-700 transition">Batal</button>
                            <button type="submit" class="px-5 py-2.5 bg-gradient-to-r from-fuchsia-600 to-blue-600 text-white font-bold rounded-xl hover:from-fuchsia-500 hover:to-blue-500 transition shadow-lg">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Live Leaderboard -->
            <div class="bg-gray-900/80 backdrop-blur-xl p-5 sm:p-8 rounded-3xl border border-white/10 shadow-2xl relative overflow-hidden">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
                    <h3 class="font-black text-xl sm:text-2xl text-white flex items-center gap-3">
                        <div class="p-2.5 bg-indigo-500/20 rounded-xl text-indigo-400 border border-indigo-500/30">
                            <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                        </div>
                        Live Klasemen &amp; Kecepatan
                    </h3>
                    <div class="flex items-center gap-2">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-500/15 border border-emerald-500/30 text-emerald-300 text-xs font-bold">
                            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
                            Live Race (1.5s)
                        </span>
                    </div>
                </div>

                <!-- Live Overtake Activity Banner -->
                <div x-show="liveBanner" x-transition style="display: none;"
                     class="mb-5 px-4 py-3 rounded-2xl bg-gradient-to-r from-emerald-500/20 via-cyan-500/15 to-fuchsia-500/20 border border-emerald-400/30 text-emerald-200 text-xs sm:text-sm font-bold flex items-center gap-2.5">
                    <span class="text-base">🚀</span>
                    <span x-text="liveBanner"></span>
                </div>

                <!-- Empty State -->
                <div x-show="participants.length === 0" class="py-14 text-center text-gray-500">
                    <div class="flex flex-col items-center">
                        <div class="w-16 h-16 mb-5 border-4 border-gray-800 border-t-fuchsia-500 rounded-full animate-spin"></div>
                        <span class="text-lg font-medium text-gray-400">Belum ada pemain yang bergabung...</span>
                    </div>
                </div>

                <!-- Mobile Card List (No horizontal scroll / cutoff!) -->
                <div x-show="participants.length > 0" class="sm:hidden space-y-3">
                    <template x-for="(p, index) in participants" :key="'m-' + p.id">
                        <div class="border rounded-2xl p-4 transition-all duration-300"
                             :class="(rankChanges[p.id] || 0) > 0
                                 ? 'bg-emerald-500/15 border-emerald-400/50 shadow-[0_0_24px_rgba(16,185,129,0.25)]'
                                 : 'bg-white/5 border-white/10'">
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex items-center gap-3 min-w-0 flex-1">
                                    <div class="relative flex-shrink-0">
                                        <div class="w-10 h-10 rounded-xl flex items-center justify-center font-black text-base shadow-inner"
                                             :class="index == 0 ? 'bg-gradient-to-br from-yellow-300 to-yellow-600 text-yellow-950' :
                                                    (index == 1 ? 'bg-gradient-to-br from-gray-200 to-gray-500 text-gray-900' :
                                                    (index == 2 ? 'bg-gradient-to-br from-amber-500 to-amber-800 text-amber-50' : 'bg-white/10 text-white'))">
                                            <span x-text="index + 1"></span>
                                        </div>
                                        <span x-show="(rankChanges[p.id] || 0) > 0"
                                              class="absolute -top-2 -right-2 px-1.5 py-0.5 rounded-full bg-emerald-500 text-white text-[10px] font-black shadow"
                                              x-text="'▲' + rankChanges[p.id]"></span>
                                        <span x-show="(rankChanges[p.id] || 0) < 0"
                                              class="absolute -top-2 -right-2 px-1.5 py-0.5 rounded-full bg-rose-500 text-white text-[10px] font-black shadow"
                                              x-text="'▼' + Math.abs(rankChanges[p.id])"></span>
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <div class="flex items-center gap-1.5">
                                            <span class="text-white font-bold text-base truncate" x-text="p.user ? p.user.name : (p.guest_name + ' (Guest)')"></span>
                                            <span x-show="p.user && p.user.room_streak >= 4" class="text-sm flex-shrink-0">👑</span>
                                            <span x-show="p.user && p.user.room_streak == 3" class="text-xs flex-shrink-0">⭐⭐⭐</span>
                                            <span x-show="p.user && p.user.room_streak == 2" class="text-xs flex-shrink-0">⭐⭐</span>
                                            <span x-show="p.user && p.user.room_streak == 1" class="text-xs flex-shrink-0">⭐</span>
                                        </div>
                                        <div class="flex flex-wrap items-center gap-1.5 mt-1">
                                            <span x-show="p.status === 'joined'" class="inline-flex items-center text-[10px] bg-amber-500/15 text-amber-300 border border-amber-500/25 px-2 py-0.5 rounded-md font-bold uppercase tracking-wider">Menunggu</span>
                                            <span x-show="p.status === 'playing'" class="inline-flex items-center gap-1 text-[10px] bg-blue-500/15 text-blue-300 border border-blue-500/25 px-2 py-0.5 rounded-md font-bold uppercase tracking-wider">
                                                <span class="w-1.5 h-1.5 rounded-full bg-blue-400 animate-ping"></span>
                                                Mengerjakan
                                            </span>
                                            <span x-show="p.status === 'finished'" class="inline-flex items-center text-[10px] bg-emerald-500/15 text-emerald-300 border border-emerald-500/25 px-2 py-0.5 rounded-md font-bold uppercase tracking-wider">Selesai</span>
                                            <span class="text-[11px] font-semibold text-cyan-300" x-text="p.avg_sec_per_question ? ('⚡ ' + p.avg_sec_per_question + ' dtk/soal') : '⚡ -'"></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="text-right flex-shrink-0 pl-2">
                                    <span class="block text-[10px] uppercase tracking-wider text-gray-400 font-semibold">Skor</span>
                                    <div class="flex items-center justify-end gap-1">
                                        <span x-show="(scoreDeltas[p.id] || 0) > 0"
                                              class="text-[11px] font-black text-emerald-300 bg-emerald-500/20 px-1.5 py-0.5 rounded-md animate-bounce"
                                              x-text="'+' + scoreDeltas[p.id]"></span>
                                        <span class="font-black text-2xl text-transparent bg-clip-text bg-gradient-to-r from-fuchsia-400 to-cyan-400" x-text="p.score"></span>
                                    </div>
                                </div>
                            </div>

                            <!-- Live Question Progress Bar -->
                            <div class="mt-3 pt-2.5 border-t border-white/5">
                                <div class="flex items-center justify-between text-[11px] text-gray-400 font-semibold mb-1.5">
                                    <span>Progres Soal</span>
                                    <span class="text-white" x-text="`${p.answered_count ?? 0} / ${p.total_questions ?? {{ (int) $room->total_questions }}} (${p.progress_percent ?? 0}%)`"></span>
                                </div>
                                <div class="w-full h-2 bg-black/40 rounded-full overflow-hidden">
                                    <div class="h-full rounded-full bg-gradient-to-r from-fuchsia-500 via-violet-400 to-cyan-400 transition-all duration-500"
                                         :style="`width: ${p.progress_percent ?? 0}%`"></div>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>

                <!-- Desktop Table -->
                <div x-show="participants.length > 0" class="hidden sm:block overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="text-gray-400 text-xs border-b border-white/10 uppercase tracking-wider">
                                <th class="py-4 px-5 font-bold w-28">Posisi</th>
                                <th class="py-4 px-5 font-bold">Peserta</th>
                                <th class="py-4 px-5 font-bold">Progres Soal</th>
                                <th class="py-4 px-5 font-bold text-center">Kecepatan</th>
                                <th class="py-4 px-5 font-bold text-center">Status</th>
                                <th class="py-4 px-5 font-bold text-right">Skor</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/5">
                            <template x-for="(p, index) in participants" :key="'d-' + p.id">
                                <tr class="transition-all duration-300 group"
                                    :class="(rankChanges[p.id] || 0) > 0 ? 'bg-emerald-500/10' : 'hover:bg-white/5'">
                                    <td class="py-4 px-5">
                                        <div class="flex items-center gap-2">
                                            <div class="w-10 h-10 rounded-2xl flex items-center justify-center font-black text-lg transition-transform group-hover:scale-110 shadow-inner"
                                                 :class="index == 0 ? 'bg-gradient-to-br from-yellow-300 to-yellow-600 text-yellow-900 shadow-[0_0_15px_rgba(234,179,8,0.5)]' :
                                                        (index == 1 ? 'bg-gradient-to-br from-gray-300 to-gray-500 text-gray-900 shadow-[0_0_15px_rgba(156,163,175,0.5)]' :
                                                        (index == 2 ? 'bg-gradient-to-br from-amber-600 to-amber-800 text-amber-100 shadow-[0_0_15px_rgba(180,83,9,0.5)]' : 'bg-white/10 text-white'))">
                                                <span x-text="index + 1"></span>
                                            </div>
                                            <span x-show="(rankChanges[p.id] || 0) > 0"
                                                  class="px-2 py-0.5 rounded-full bg-emerald-500/20 border border-emerald-400/40 text-emerald-300 text-xs font-black"
                                                  x-text="'▲ +' + rankChanges[p.id]"></span>
                                            <span x-show="(rankChanges[p.id] || 0) < 0"
                                                  class="px-2 py-0.5 rounded-full bg-rose-500/20 border border-rose-400/40 text-rose-300 text-xs font-black"
                                                  x-text="'▼ -' + Math.abs(rankChanges[p.id])"></span>
                                        </div>
                                    </td>
                                    <td class="px-5 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <span class="text-white font-bold text-base lg:text-lg" x-text="p.user ? p.user.name : (p.guest_name + ' (Guest)')"></span>
                                            <template x-if="p.user && p.user.room_streak >= 4">
                                                <span class="inline-flex items-center justify-center text-yellow-400 text-xl ml-2 drop-shadow-[0_0_8px_rgba(250,204,21,0.8)]" title="Mahkota">👑</span>
                                            </template>
                                            <template x-if="p.user && p.user.room_streak == 3">
                                                <span class="inline-flex items-center text-yellow-400 text-sm ml-2" title="Bintang 3">⭐⭐⭐</span>
                                            </template>
                                            <template x-if="p.user && p.user.room_streak == 2">
                                                <span class="inline-flex items-center text-yellow-400 text-sm ml-2" title="Bintang 2">⭐⭐</span>
                                            </template>
                                            <template x-if="p.user && p.user.room_streak == 1">
                                                <span class="inline-flex items-center text-yellow-400 text-sm ml-2" title="Bintang 1">⭐</span>
                                            </template>
                                        </div>
                                    </td>
                                    <td class="py-4 px-5 min-w-[170px]">
                                        <div class="flex items-center justify-between text-xs text-gray-300 font-semibold mb-1">
                                            <span x-text="`${p.answered_count ?? 0}/${p.total_questions ?? {{ (int) $room->total_questions }}} soal`"></span>
                                            <span class="text-cyan-300" x-text="(p.progress_percent ?? 0) + '%'"></span>
                                        </div>
                                        <div class="w-full h-2 bg-black/40 rounded-full overflow-hidden">
                                            <div class="h-full rounded-full bg-gradient-to-r from-fuchsia-500 via-violet-400 to-cyan-400 transition-all duration-500"
                                                 :style="`width: ${p.progress_percent ?? 0}%`"></div>
                                        </div>
                                    </td>
                                    <td class="py-4 px-5 text-center whitespace-nowrap">
                                        <span class="inline-flex items-center gap-1 text-xs font-bold px-3 py-1.5 rounded-xl bg-cyan-500/10 border border-cyan-500/25 text-cyan-300"
                                              x-text="p.avg_sec_per_question ? ('⚡ ' + p.avg_sec_per_question + ' dtk/soal') : '-'"></span>
                                    </td>
                                    <td class="py-4 px-5 text-center">
                                        <span x-show="p.status === 'joined'" class="inline-flex items-center text-xs bg-yellow-500/10 text-yellow-400 border border-yellow-500/20 px-3 py-1.5 rounded-xl font-bold uppercase tracking-wider">Menunggu</span>
                                        <span x-show="p.status === 'playing'" class="inline-flex items-center text-xs bg-blue-500/10 text-blue-400 border border-blue-500/20 px-3 py-1.5 rounded-xl font-bold uppercase tracking-wider gap-2">
                                            <span class="w-1.5 h-1.5 rounded-full bg-blue-400 animate-ping"></span>
                                            Mengerjakan
                                        </span>
                                        <span x-show="p.status === 'finished'" class="inline-flex items-center text-xs bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 px-3 py-1.5 rounded-xl font-bold uppercase tracking-wider">Selesai</span>
                                    </td>
                                    <td class="py-4 px-5 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center gap-2 justify-end">
                                            <span x-show="(scoreDeltas[p.id] || 0) > 0"
                                                  class="text-xs font-black text-emerald-300 bg-emerald-500/20 border border-emerald-400/30 px-2 py-0.5 rounded-lg animate-bounce"
                                                  x-text="'+' + scoreDeltas[p.id]"></span>
                                            <span class="font-black text-3xl text-transparent bg-clip-text bg-gradient-to-r from-fuchsia-400 to-cyan-400 drop-shadow-sm" x-text="p.score"></span>
                                        </div>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    <script>
        function monitorRoom() {
            const initialTiming = @json($timing);
            const initialParticipants = @json($initialParticipants);
            return {
                status: '{{ $room->status }}',
                code: '{{ $room->code }}',
                participants: initialParticipants,
                previousRanks: Object.fromEntries(initialParticipants.map((p, idx) => [p.id, idx + 1])),
                previousScores: Object.fromEntries(initialParticipants.map(p => [p.id, p.score])),
                rankChanges: {},
                scoreDeltas: {},
                liveBanner: '',
                bannerTimer: null,
                isSettingsModalOpen: false,
                copied: false,
                totalSeconds: initialTiming.total_seconds,
                remainingSeconds: initialTiming.remaining_seconds,
                endsAtMs: initialTiming.ends_at_ms,
                serverOffsetMs: initialTiming.server_now_ms - Date.now(),
                autoFinalizeTriggered: false,

                get playingCount() {
                    return this.participants.filter(p => p.status === 'playing').length;
                },
                get finishedCount() {
                    return this.participants.filter(p => p.status === 'finished').length;
                },
                get progressPercent() {
                    if (this.status === 'finished' || !this.totalSeconds) return 0;
                    if (this.status === 'waiting') return 100;
                    return Math.max(0, Math.min(100, (this.remainingSeconds / this.totalSeconds) * 100));
                },

                init() {
                    this.fetchData();
                    setInterval(() => this.fetchData(), 1500);
                    setInterval(() => this.tickTimer(), 250);
                },

                tickTimer() {
                    if (this.status !== 'playing' || !this.endsAtMs) return;

                    const estimatedServerNow = Date.now() + this.serverOffsetMs;
                    const diffSeconds = Math.max(0, Math.ceil((this.endsAtMs - estimatedServerNow) / 1000));
                    this.remainingSeconds = diffSeconds;

                    if (diffSeconds <= 0 && !this.autoFinalizeTriggered) {
                        this.autoFinalizeTriggered = true;
                        this.fetchData();
                    }
                },

                fetchData() {
                    fetch('{{ route('rooms.data', $room->id) }}')
                        .then(res => res.json())
                        .then(data => {
                            this.status = data.status;
                            if (data.code) this.code = data.code;

                            const nextList = data.participants || [];
                            const nextRanks = {};
                            const nextScores = {};
                            const newRankChanges = {};
                            const newScoreDeltas = {};

                            nextList.forEach((p, idx) => {
                                const newRank = idx + 1;
                                const prevRank = this.previousRanks[p.id];
                                const prevScore = this.previousScores[p.id];
                                nextRanks[p.id] = newRank;
                                nextScores[p.id] = p.score;

                                if (prevRank !== undefined && prevRank !== newRank) {
                                    const delta = prevRank - newRank;
                                    newRankChanges[p.id] = delta;
                                    if (delta > 0) {
                                        const name = p.user ? p.user.name : (p.guest_name || 'Peserta');
                                        this.liveBanner = `${name} menyalip ke Peringkat #${newRank}!`;
                                        clearTimeout(this.bannerTimer);
                                        this.bannerTimer = setTimeout(() => { this.liveBanner = ''; }, 4500);
                                    }
                                }

                                if (prevScore !== undefined && p.score > prevScore) {
                                    newScoreDeltas[p.id] = p.score - prevScore;
                                }
                            });

                            if (Object.keys(newRankChanges).length > 0) {
                                this.rankChanges = { ...this.rankChanges, ...newRankChanges };
                                setTimeout(() => {
                                    const updated = { ...this.rankChanges };
                                    Object.keys(newRankChanges).forEach(id => delete updated[id]);
                                    this.rankChanges = updated;
                                }, 4000);
                            }

                            if (Object.keys(newScoreDeltas).length > 0) {
                                this.scoreDeltas = { ...this.scoreDeltas, ...newScoreDeltas };
                                setTimeout(() => {
                                    const updated = { ...this.scoreDeltas };
                                    Object.keys(newScoreDeltas).forEach(id => delete updated[id]);
                                    this.scoreDeltas = updated;
                                }, 3000);
                            }

                            this.previousRanks = nextRanks;
                            this.previousScores = nextScores;
                            this.participants = nextList;

                            if (data.timing) {
                                this.totalSeconds = data.timing.total_seconds;
                                this.endsAtMs = data.timing.ends_at_ms;
                                this.serverOffsetMs = data.timing.server_now_ms - Date.now();
                                this.remainingSeconds = data.timing.remaining_seconds;
                            }
                        })
                        .catch(() => {});
                },

                copyCode() {
                    if (!navigator.clipboard) return;
                    navigator.clipboard.writeText(this.code).then(() => {
                        this.copied = true;
                        setTimeout(() => { this.copied = false; }, 1800);
                    });
                },

                formatClock(seconds) {
                    const s = Math.max(0, parseInt(seconds || 0, 10));
                    const hrs = Math.floor(s / 3600);
                    const mins = Math.floor((s % 3600) / 60);
                    const secs = s % 60;
                    if (hrs > 0) {
                        return `${String(hrs).padStart(2, '0')}:${String(mins).padStart(2, '0')}:${String(secs).padStart(2, '0')}`;
                    }
                    return `${String(mins).padStart(2, '0')}:${String(secs).padStart(2, '0')}`;
                },

                formatReadableDuration(seconds) {
                    const s = Math.max(0, parseInt(seconds || 0, 10));
                    const mins = Math.floor(s / 60);
                    const secs = s % 60;
                    if (mins > 0 && secs > 0) return `${mins} Menit ${secs} Detik`;
                    if (mins > 0) return `${mins} Menit`;
                    return `${secs} Detik`;
                },

                formatShortMinutes(seconds) {
                    const s = Math.max(0, parseInt(seconds || 0, 10));
                    const mins = Math.floor(s / 60);
                    const secs = s % 60;
                    if (mins === 0) return `${secs}d`;
                    if (secs === 0) return `${mins}m`;
                    return `${mins}m ${secs}d`;
                }
            };
        }
    </script>
</x-app-layout>
