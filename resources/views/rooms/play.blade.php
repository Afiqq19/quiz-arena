<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $room->title }} (Room)
        </h2>
    </x-slot>

    <div class="py-6 sm:py-10" x-data="roomQuizApp()" x-init="initQuiz()">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl rounded-2xl mb-6">
                <div class="p-4 flex flex-wrap justify-between items-center gap-3 border-b border-white/10">
                    <div class="text-sm font-bold text-cyan-300">
                        Soal <span x-text="currentQuestionIndex + 1"></span> dari {{ $room->total_questions }}
                    </div>
                    <div class="flex flex-wrap items-center gap-2 sm:gap-3">
                        <button type="button" @click="toggleSound()" class="text-xs font-bold px-3 py-1.5 rounded-full transition-colors flex items-center gap-1 border border-white/10" :class="isSoundOn ? 'bg-indigo-500/20 text-indigo-300' : 'bg-gray-800 text-gray-400'">
                            <span x-show="isSoundOn">🔊 Suara On</span>
                            <span x-show="!isSoundOn">🔇 Suara Off</span>
                        </button>
                        <div class="flex items-center gap-1.5 text-xs sm:text-sm font-bold px-3 py-1.5 rounded-full bg-cyan-500/15 border border-cyan-500/30 text-cyan-300" title="Sisa Waktu Room">
                            <span>Room:</span>
                            <span class="font-mono" x-text="formatTime(roomRemainingSeconds)"></span>
                        </div>
                        <div class="flex items-center gap-1.5 text-sm font-black px-3 py-1.5 rounded-full bg-rose-500/15 border border-rose-500/30 text-rose-400" title="Waktu Soal Ini">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <span class="font-mono" x-text="formatTime(timeLeft)"></span>
                        </div>
                    </div>
                </div>
                
                <div class="w-full bg-gray-800 h-1.5">
                    <div class="bg-gradient-to-r from-fuchsia-500 to-cyan-400 h-1.5 transition-all duration-300" :style="`width: ${((currentQuestionIndex + 1) / questions.length) * 100}%`"></div>
                </div>
            </div>

            <!-- Quiz Questions Container -->
            <form id="quizForm" action="{{ route('rooms.submit', $room) }}" method="POST">
                @csrf
                <template x-for="(question, index) in questions" :key="question.id">
                    <div x-show="currentQuestionIndex === index" class="bg-slate-900/80 backdrop-blur-2xl border border-white/10 overflow-hidden shadow-2xl rounded-3xl p-5 sm:p-8" x-transition.opacity>

                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-fuchsia-500/15 border border-fuchsia-500/30 text-fuchsia-300 text-xs font-bold uppercase tracking-wider mb-4">
                            <span>Pertanyaan <span x-text="index + 1"></span></span>
                        </div>

                        <h3 class="text-lg sm:text-2xl font-bold text-white leading-relaxed mb-6" x-text="question.question_text"></h3>
                        
                        <!-- Pilihan Ganda -->
                        <div class="space-y-3" x-show="question.question_type !== 'essay'">
                            <template x-for="(option, optIdx) in question.shuffled_options" :key="option.key">
                                <label class="flex items-center p-4 border rounded-2xl cursor-pointer transition-all active:scale-[0.99]" :class="answers[question.id] === option.key ? 'border-fuchsia-400 bg-fuchsia-500/20 text-white shadow-[0_0_20px_rgba(217,70,239,0.28)]' : 'border-white/10 bg-white/5 hover:bg-white/10 text-gray-200'">
                                    <input type="radio" :name="`answers[${question.id}]`" :value="option.key" x-model="answers[question.id]" @change="scheduleSync(150)" class="sr-only">
                                    <span class="w-8 h-8 rounded-xl flex-shrink-0 flex items-center justify-center font-black text-xs border transition-colors"
                                          :class="answers[question.id] === option.key ? 'bg-fuchsia-500 border-fuchsia-300 text-white' : 'bg-black/30 border-white/15 text-gray-300'"
                                          x-text="['A', 'B', 'C', 'D'][optIdx] || option.key"></span>
                                    <span class="ml-3.5 block font-semibold text-sm sm:text-base" x-text="option.text"></span>
                                </label>
                            </template>
                        </div>

                        <!-- Esai -->
                        <div x-show="question.question_type === 'essay'" class="space-y-4">
                            <div class="bg-cyan-500/10 border border-cyan-500/30 rounded-xl p-3 flex items-center gap-2 text-cyan-300 text-sm">
                                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                <span>Ketik jawaban Anda dalam <strong>1 kata</strong></span>
                            </div>
                            <input type="text" :name="`answers[${question.id}]`" x-model="answers[question.id]" @input="scheduleSync(450)" class="w-full bg-black/40 border-2 border-white/15 rounded-2xl px-5 py-4 text-white text-base sm:text-lg font-bold focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 transition-all placeholder-gray-500" placeholder="Ketik jawaban di sini..." autocomplete="off">
                        </div>
                        
                        <div class="mt-8 flex justify-end">
                            <button type="button" x-show="currentQuestionIndex < questions.length - 1" @click="nextQuestion()" class="w-full sm:w-auto inline-flex items-center justify-center px-7 py-3.5 bg-gradient-to-r from-indigo-600 to-fuchsia-600 hover:from-indigo-500 hover:to-fuchsia-500 rounded-2xl font-bold text-sm text-white uppercase tracking-wider transition-all shadow-lg active:scale-95">
                                Selanjutnya &rarr;
                            </button>
                            
                            <button type="button" x-show="currentQuestionIndex === questions.length - 1" @click="submitQuiz()" class="w-full sm:w-auto inline-flex items-center justify-center px-8 py-3.5 bg-gradient-to-r from-emerald-500 to-green-600 hover:from-emerald-400 hover:to-green-500 rounded-2xl font-black text-sm text-white uppercase tracking-wider transition-all shadow-[0_0_20px_rgba(16,185,129,0.35)] active:scale-95">
                                SELESAI &amp; KIRIM
                            </button>
                        </div>
                    </div>
                </template>
            </form>
        </div>
        
        <!-- Loading Overlay -->
        <div x-show="isSubmitting" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50" style="display: none;">
            <div class="bg-white p-6 rounded-lg shadow-xl text-center">
                <svg class="animate-spin -ml-1 mr-3 h-8 w-8 text-indigo-600 inline-block mb-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <p class="text-lg font-medium">Menyimpan jawaban...</p>
            </div>
        </div>

        <!-- Countdown Overlay -->
        <div x-show="isCountingDown" class="fixed inset-0 z-50 flex flex-col items-center justify-center bg-gray-900 bg-opacity-95 text-white" x-transition style="display: none;">
            <h2 class="text-3xl md:text-5xl font-bold mb-4 text-indigo-400 tracking-widest uppercase text-center">Bersiaplah!</h2>
            <div class="text-[10rem] font-black text-transparent bg-clip-text bg-gradient-to-r from-fuchsia-400 to-rose-500 animate-pulse drop-shadow-2xl" x-text="countdownNumber"></div>
            <p class="mt-8 text-xl text-gray-300 text-center px-4">Pertanyaan akan segera dimulai...</p>
        </div>
    </div>

    <script>
        function roomQuizApp() {
            const initialTiming = @json($timing);
            return {
                questions: @json($questions),
                currentQuestionIndex: 0,
                answers: {},
                timeLeft: 0,
                timerInterval: null,
                roomTimerInterval: null,
                roomPollInterval: null,
                syncTimeout: null,
                roomEndsAtMs: initialTiming.ends_at_ms,
                serverOffsetMs: initialTiming.server_now_ms - Date.now(),
                roomRemainingSeconds: initialTiming.remaining_seconds,
                isSubmitting: false,
                hasSubmitted: false,
                isSoundOn: true,
                isCountingDown: false,
                countdownNumber: 4,
                
                initQuiz() {
                    this.startGlobalRoomTimer();

                    if (this.roomRemainingSeconds <= 0) {
                        this.submitQuiz();
                        return;
                    }

                    if (this.questions.length > 0) {
                        this.isCountingDown = true;
                        this.countdownNumber = 4;
                        
                        if (this.isSoundOn) {
                            let s = document.getElementById('soundStart');
                            s.currentTime = 0;
                            s.play().catch(e => {});
                        }
                        
                        let countdownInterval = setInterval(() => {
                            this.countdownNumber--;
                            if (this.countdownNumber <= 0) {
                                clearInterval(countdownInterval);
                                this.isCountingDown = false;
                                if (!this.hasSubmitted) {
                                    this.startTimerForCurrentQuestion();
                                }
                            }
                        }, 1000);
                    }
                },

                startGlobalRoomTimer() {
                    clearInterval(this.roomTimerInterval);
                    clearInterval(this.roomPollInterval);

                    if (this.roomEndsAtMs) {
                        this.roomTimerInterval = setInterval(() => {
                            const estimatedServerNow = Date.now() + this.serverOffsetMs;
                            const remaining = Math.max(0, Math.ceil((this.roomEndsAtMs - estimatedServerNow) / 1000));
                            this.roomRemainingSeconds = remaining;

                            if (remaining <= 0 && !this.hasSubmitted) {
                                clearInterval(this.roomTimerInterval);
                                this.submitQuiz();
                            }
                        }, 500);
                    }

                    this.roomPollInterval = setInterval(() => {
                        if (this.hasSubmitted) {
                            clearInterval(this.roomPollInterval);
                            return;
                        }
                        fetch('{{ route('rooms.status', $room->id) }}')
                            .then(res => res.json())
                            .then(data => {
                                if (data.timing) {
                                    this.roomEndsAtMs = data.timing.ends_at_ms;
                                    this.serverOffsetMs = data.timing.server_now_ms - Date.now();
                                    this.roomRemainingSeconds = data.timing.remaining_seconds;
                                }
                                if (data.status === 'finished' && !this.hasSubmitted) {
                                    this.submitQuiz();
                                }
                            })
                            .catch(() => {});
                    }, 5000);
                },

                toggleSound() {
                    this.isSoundOn = !this.isSoundOn;
                    if (!this.isSoundOn) {
                        document.getElementById('bgMusic')?.pause();
                        document.getElementById('soundTense')?.pause();
                    }
                },

                turnOnSoundStart() {
                    this.isSoundOn = true;
                    let s = document.getElementById('soundStart');
                    s.play().catch(e => {});
                },
                
                startTimerForCurrentQuestion() {
                    clearInterval(this.timerInterval);
                    this.timeLeft = {{ $room->timer_per_question ?? 30 }};
                    
                    if (this.isSoundOn && this.timeLeft > 10) {
                        let bgm = document.getElementById('bgMusic');
                        bgm.currentTime = 0;
                        bgm.play().catch(e => {});
                    }
                    
                    this.timerInterval = setInterval(() => {
                        this.timeLeft--;

                        if (this.isSoundOn && this.timeLeft === 10) {
                            let bgm = document.getElementById('bgMusic');
                            bgm.pause();
                            
                            let tenseSound = document.getElementById('soundTense');
                            tenseSound.currentTime = 0;
                            tenseSound.play().catch(e => {});
                        }

                        if (this.isSoundOn && this.timeLeft === 1) {
                            let ting = document.getElementById('tingSound');
                            ting.currentTime = 0;
                            ting.volume = 0.8;
                            ting.play().catch(e => {});
                        }

                        if (this.timeLeft <= 0) {
                            clearInterval(this.timerInterval);
                            this.autoNextQuestion(); // Waktu habis, pindah ke soal selanjutnya
                        }
                    }, 1000);
                },
                
                formatTime(seconds) {
                    const mins = Math.floor(seconds / 60);
                    const secs = seconds % 60;
                    return `${mins}:${secs < 10 ? '0' : ''}${secs}`;
                },
                
                scheduleSync(delay = 250) {
                    clearTimeout(this.syncTimeout);
                    this.syncTimeout = setTimeout(() => {
                        if (!this.hasSubmitted) {
                            this.syncProgress();
                        }
                    }, delay);
                },

                syncProgress() {
                    fetch('{{ route('rooms.sync', $room->id) }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ answers: this.answers })
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.room_finished && !this.hasSubmitted) {
                            this.submitQuiz();
                        }
                    })
                    .catch(e => {});
                },
                
                nextQuestion() {
                    if (this.currentQuestionIndex < this.questions.length - 1) {
                        this.syncProgress();
                        this.currentQuestionIndex++;
                        
                        let bgm = document.getElementById('bgMusic');
                        bgm.pause();
                        let tenseSound = document.getElementById('soundTense');
                        tenseSound.pause();
                        tenseSound.currentTime = 0;

                        this.startTimerForCurrentQuestion();
                    }
                },
                
                autoNextQuestion() {
                    if (this.currentQuestionIndex < this.questions.length - 1) {
                        this.nextQuestion();
                    } else {
                        this.submitQuiz();
                    }
                },
                
                submitQuiz() {
                    if (this.hasSubmitted) return;
                    this.hasSubmitted = true;
                    clearInterval(this.timerInterval);
                    clearInterval(this.roomTimerInterval);
                    clearInterval(this.roomPollInterval);
                    clearTimeout(this.syncTimeout);
                    this.isSubmitting = true;
                    
                    let bgm = document.getElementById('bgMusic');
                    if (bgm) { bgm.pause(); }
                    let tenseSound = document.getElementById('soundTense');
                    if (tenseSound) { tenseSound.pause(); tenseSound.currentTime = 0; }
                    
                    fetch(document.getElementById('quizForm').action, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ answers: this.answers })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if(data.redirect) {
                            window.location.href = data.redirect;
                        }
                    })
                    .catch(error => {
                        console.error('Error submitting quiz:', error);
                        alert('Terjadi kesalahan saat menyimpan kuis.');
                        this.isSubmitting = false;
                        this.hasSubmitted = false;
                    });
                }
            }
        }
    </script>
    
    <!-- Audio Elements (File MP3 Diletakkan di Folder: public/audio/) -->
    <audio id="bgMusic" src="{{ asset('audio/quis-mulai.mp3') }}" loop preload="auto"></audio>
    <audio id="soundStart" src="{{ asset('audio/4 detik_suara-mulai.mp3') }}" preload="auto"></audio>
    <audio id="soundTense" src="{{ asset('audio/10 detik_suara-ngerjainn.mp3') }}" preload="auto"></audio>
    <audio id="tingSound" src="{{ asset('audio/sergei_spas--476798.mp3') }}" preload="auto"></audio>
</x-app-layout>
