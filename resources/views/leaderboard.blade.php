<x-app-layout>
    @php
        $topScore = (int) ($leaderboard->max('total_score') ?? 0);
        $totalPlayers = $leaderboard->count();
        $myIndex = auth()->check() ? $leaderboard->search(fn ($r) => (int) $r->user_id === (int) auth()->id()) : false;
        $myRank = $myIndex !== false ? $myIndex + 1 : null;

        $entries = $leaderboard->values()->map(function ($row, $idx) {
            $user = $row->user;
            $rawAvatar = $user?->avatar;
            $avatarUrl = $rawAvatar
                ? (str_starts_with($rawAvatar, 'http://') || str_starts_with($rawAvatar, 'https://')
                    ? $rawAvatar
                    : asset('storage/' . ltrim($rawAvatar, '/')))
                : null;

            return [
                'rank' => $idx + 1,
                'user_id' => $row->user_id,
                'name' => $user?->name ?? 'Pemain',
                'initial' => strtoupper(mb_substr($user?->name ?? 'P', 0, 1)),
                'avatar' => $avatarUrl,
                'room_streak' => (int) ($user?->room_streak ?? 0),
                'total_score' => (int) $row->total_score,
                'quizzes_taken' => (int) $row->quizzes_taken,
                'avg_score' => $row->quizzes_taken > 0 ? (int) round($row->total_score / $row->quizzes_taken) : 0,
            ];
        });

        $podiumCount = min(3, $entries->count());
        $podiumOrder = $podiumCount >= 3 ? [1, 0, 2] : $entries->take($podiumCount)->keys()->all();
        $podiumGridClass = match ($podiumCount) {
            1 => 'grid-cols-1 max-w-md mx-auto',
            2 => 'grid-cols-1 md:grid-cols-2 max-w-3xl mx-auto',
            default => 'grid-cols-1 md:grid-cols-3',
        };
    @endphp

    <div class="min-h-screen pt-3 sm:pt-6 pb-20 relative overflow-hidden"
         x-data="{
             search: '',
             entries: @js($entries),
             authId: {{ auth()->check() ? (int) auth()->id() : 'null' }},
             topScore: {{ $topScore }},
             get filteredEntries() {
                 const q = this.search.trim().toLowerCase();
                 if (!q) return this.entries;
                 return this.entries.filter(e => e.name.toLowerCase().includes(q));
             }
         }">

        <!-- Ambient Glows -->
        <div class="absolute -top-24 right-1/4 w-80 h-80 bg-fuchsia-600/15 blur-[120px] rounded-full pointer-events-none"></div>
        <div class="absolute top-1/3 -left-24 w-80 h-80 bg-cyan-600/15 blur-[120px] rounded-full pointer-events-none"></div>

        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 space-y-6">

            <!-- Compact Hero Header -->
            <div class="bg-slate-900/75 backdrop-blur-2xl border border-white/10 rounded-3xl p-5 sm:p-8 shadow-2xl relative overflow-hidden">
                <div class="absolute -right-12 -top-12 w-48 h-48 bg-amber-400/10 rounded-full blur-3xl pointer-events-none"></div>

                <div class="flex flex-col md:flex-row md:items-center justify-between gap-5 relative z-10">
                    <div>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-500/15 border border-amber-400/30 text-amber-300 text-xs font-bold uppercase tracking-widest mb-3">
                            <span>🏆</span> Hall of Fame
                        </span>
                        <h1 class="text-3xl sm:text-4xl font-black tracking-tight text-white">
                            Papan Peringkat <span class="text-transparent bg-clip-text bg-gradient-to-r from-fuchsia-400 via-violet-300 to-cyan-400">Global</span>
                        </h1>
                        <p class="text-sm sm:text-base text-gray-400 mt-1.5">
                            Akumulasi skor resmi dari seluruh kuis yang telah diselesaikan.
                        </p>
                    </div>

                    <!-- Summary Stat Pills -->
                    <div class="grid grid-cols-3 gap-2.5 sm:gap-3 w-full md:w-auto">
                        <div class="bg-black/35 border border-white/10 rounded-2xl px-3.5 py-3 text-center">
                            <span class="block text-[10px] sm:text-[11px] uppercase tracking-wider text-gray-400 font-bold">Pemain</span>
                            <span class="text-lg sm:text-2xl font-black text-white mt-0.5 block">{{ $totalPlayers }}</span>
                        </div>
                        <div class="bg-amber-500/10 border border-amber-400/25 rounded-2xl px-3.5 py-3 text-center">
                            <span class="block text-[10px] sm:text-[11px] uppercase tracking-wider text-amber-300 font-bold">Tertinggi</span>
                            <span class="text-lg sm:text-2xl font-black text-amber-300 mt-0.5 block">{{ number_format($topScore) }}</span>
                        </div>
                        <div class="bg-fuchsia-500/10 border border-fuchsia-400/25 rounded-2xl px-3.5 py-3 text-center">
                            <span class="block text-[10px] sm:text-[11px] uppercase tracking-wider text-fuchsia-300 font-bold">Posisimu</span>
                            <span class="text-lg sm:text-2xl font-black text-fuchsia-300 mt-0.5 block">{{ $myRank ? '#' . $myRank : '-' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            @if($entries->isNotEmpty())
                <!-- Top Podium Showcase (Balanced for 1, 2, or 3+ players) -->
                <div class="grid {{ $podiumGridClass }} gap-4 sm:gap-5 items-end">
                    @foreach($podiumOrder as $pos)
                        @php $item = $entries->get($pos); @endphp
                        @if($item)
                            @php
                                $isFirst = $item['rank'] === 1;
                                $isSecond = $item['rank'] === 2;
                                $orderClass = $podiumCount >= 3
                                    ? ($isFirst ? 'md:order-2' : ($isSecond ? 'md:order-1' : 'md:order-3'))
                                    : ($isFirst ? 'md:order-1' : 'md:order-2');
                            @endphp
                            <div class="relative rounded-3xl border p-6 backdrop-blur-2xl transition-all duration-300 hover:-translate-y-1.5 shadow-2xl overflow-hidden {{ $orderClass }} {{ $isFirst ? 'bg-gradient-to-b from-amber-500/20 via-slate-900/90 to-slate-950 border-amber-400/45 shadow-[0_0_50px_rgba(251,191,36,0.18)] md:pb-8' : ($isSecond ? 'bg-gradient-to-b from-slate-300/15 via-slate-900/90 to-slate-950 border-slate-300/25' : 'bg-gradient-to-b from-amber-700/20 via-slate-900/90 to-slate-950 border-amber-600/30') }}">
                                <!-- Subtle top highlight line -->
                                <div class="absolute inset-x-0 top-0 h-1 {{ $isFirst ? 'bg-gradient-to-r from-yellow-300 via-amber-400 to-orange-400' : ($isSecond ? 'bg-gradient-to-r from-slate-300 via-slate-100 to-slate-400' : 'bg-gradient-to-r from-amber-600 to-amber-800') }}"></div>

                                <div class="flex items-center justify-between mb-5">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl text-xs font-black uppercase tracking-wider {{ $isFirst ? 'bg-gradient-to-r from-yellow-300 to-amber-400 text-amber-950 shadow-lg' : ($isSecond ? 'bg-slate-200 text-slate-900' : 'bg-amber-700 text-amber-100') }}">
                                        {{ $isFirst ? '👑 Juara #1' : '#' . $item['rank'] }}
                                    </span>
                                    <span class="text-xs font-semibold px-2.5 py-1 rounded-lg bg-white/5 border border-white/10 text-gray-300">
                                        {{ $item['quizzes_taken'] }} kuis
                                    </span>
                                </div>

                                <div class="flex flex-col items-center text-center mb-5">
                                    <div class="relative mb-3">
                                        @if($item['avatar'])
                                            <img src="{{ $item['avatar'] }}"
                                                 alt="{{ $item['name'] }}"
                                                 referrerpolicy="no-referrer"
                                                 onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                                                 class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl object-cover shadow-xl {{ $isFirst ? 'ring-4 ring-amber-400/60' : ($isSecond ? 'ring-2 ring-slate-300/50' : 'ring-2 ring-amber-600/50') }}">
                                        @endif
                                        <div style="{{ $item['avatar'] ? 'display: none;' : 'display: flex;' }}"
                                             class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl items-center justify-center font-black text-2xl sm:text-3xl shadow-xl {{ $isFirst ? 'bg-gradient-to-br from-yellow-300 to-amber-500 text-amber-950 ring-4 ring-amber-400/50' : ($isSecond ? 'bg-gradient-to-br from-slate-200 to-slate-500 text-slate-900 ring-2 ring-slate-300/40' : 'bg-gradient-to-br from-amber-600 to-amber-800 text-amber-100 ring-2 ring-amber-600/40') }}">
                                            {{ $item['initial'] }}
                                        </div>
                                        @if($isFirst)
                                            <span class="absolute -top-2.5 -right-2.5 w-8 h-8 rounded-full bg-amber-400 text-amber-950 flex items-center justify-center text-sm shadow-lg border-2 border-slate-900">🏆</span>
                                        @endif
                                    </div>

                                    <div class="flex items-center justify-center gap-1.5 max-w-full">
                                        <h3 class="font-black text-white text-lg sm:text-xl truncate">{{ $item['name'] }}</h3>
                                        @if($item['room_streak'] >= 4)
                                            <span class="text-sm flex-shrink-0" title="Mahkota">👑</span>
                                        @elseif($item['room_streak'] >= 1)
                                            <span class="text-xs flex-shrink-0" title="Bintang">⭐</span>
                                        @endif
                                    </div>
                                    <p class="text-xs text-gray-400 mt-1">Rata-rata {{ number_format($item['avg_score']) }} pts / kuis</p>
                                </div>

                                <div class="bg-black/35 border border-white/10 rounded-2xl px-4 py-3 flex items-center justify-between">
                                    <span class="text-[11px] uppercase tracking-widest text-gray-400 font-bold">Total Skor</span>
                                    <span class="text-2xl sm:text-3xl font-black text-transparent bg-clip-text {{ $isFirst ? 'bg-gradient-to-r from-yellow-200 via-amber-300 to-yellow-500' : 'bg-gradient-to-r from-fuchsia-300 to-cyan-300' }}">
                                        {{ number_format($item['total_score']) }}
                                    </span>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>

                <!-- Full Ranking Card with Search -->
                <div class="bg-slate-900/80 backdrop-blur-2xl border border-white/10 rounded-3xl p-5 sm:p-7 shadow-2xl">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
                        <h2 class="font-black text-lg sm:text-xl text-white flex items-center gap-2.5">
                            <span class="p-2 rounded-xl bg-indigo-500/20 text-indigo-300 border border-indigo-500/30">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                            </span>
                            Semua Peringkat
                        </h2>

                        <div class="relative w-full sm:w-64">
                            <input type="text"
                                   x-model="search"
                                   placeholder="Cari nama pemain..."
                                   class="w-full bg-black/40 border border-white/10 rounded-xl pl-9 pr-4 py-2 text-sm text-white placeholder-gray-400 focus:border-fuchsia-400 focus:ring-fuchsia-400">
                            <svg class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </div>
                    </div>

                    <div class="space-y-2.5">
                        <template x-for="row in filteredEntries" :key="row.user_id">
                            <div class="relative overflow-hidden rounded-2xl p-3.5 sm:p-4 border transition-all"
                                 :class="authId && row.user_id === authId
                                     ? 'bg-fuchsia-500/15 border-fuchsia-400/45 shadow-[0_0_20px_rgba(217,70,239,0.15)]'
                                     : 'bg-white/5 border-white/10 hover:bg-white/10'">

                                <!-- Score progress fill -->
                                <div class="absolute inset-y-0 left-0 bg-gradient-to-r from-fuchsia-500/10 to-cyan-500/5 pointer-events-none transition-all duration-500"
                                     :style="`width: ${topScore > 0 ? Math.round((row.total_score / topScore) * 100) : 0}%`"></div>

                                <div class="relative z-10 flex items-center justify-between gap-3">
                                    <div class="flex items-center gap-3 min-w-0 flex-1">
                                        <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl flex-shrink-0 flex items-center justify-center font-black text-xs sm:text-sm"
                                             :class="row.rank === 1 ? 'bg-gradient-to-br from-yellow-300 to-amber-500 text-amber-950' :
                                                    (row.rank === 2 ? 'bg-gradient-to-br from-slate-200 to-slate-400 text-slate-900' :
                                                    (row.rank === 3 ? 'bg-gradient-to-br from-amber-600 to-amber-800 text-amber-100' : 'bg-white/10 text-gray-300'))"
                                             x-text="'#' + row.rank">
                                        </div>

                                        <!-- Row Avatar with no-referrer + graceful initial fallback -->
                                        <div class="relative flex-shrink-0">
                                            <img x-show="row.avatar"
                                                 :src="row.avatar"
                                                 :alt="row.name"
                                                 referrerpolicy="no-referrer"
                                                 x-on:error="$el.style.display='none'; $el.nextElementSibling.style.display='flex';"
                                                 class="w-10 h-10 rounded-xl object-cover border border-white/15">
                                            <div :style="row.avatar ? 'display: none;' : 'display: flex;'"
                                                 class="w-10 h-10 rounded-xl items-center justify-center font-black text-sm bg-gradient-to-br from-indigo-500 to-fuchsia-500 text-white border border-white/15"
                                                 x-text="row.initial"></div>
                                        </div>

                                        <div class="min-w-0 flex-1">
                                            <div class="flex flex-wrap items-center gap-1.5">
                                                <span class="font-bold text-white text-sm sm:text-base truncate" x-text="row.name"></span>
                                                <template x-if="authId && row.user_id === authId">
                                                    <span class="text-[10px] font-bold uppercase tracking-wider bg-fuchsia-500/30 text-fuchsia-200 border border-fuchsia-400/30 px-2 py-0.5 rounded-md">Kamu</span>
                                                </template>
                                                <template x-if="row.room_streak >= 4">
                                                    <span class="text-sm" title="Mahkota">👑</span>
                                                </template>
                                                <template x-if="row.room_streak >= 1 && row.room_streak < 4">
                                                    <span class="text-xs" title="Bintang">⭐</span>
                                                </template>
                                            </div>
                                            <p class="text-xs text-gray-400 mt-0.5 flex items-center gap-2">
                                                <span class="inline-flex items-center gap-1 text-emerald-300">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                                                    <span x-text="row.quizzes_taken + ' Kuis Selesai'"></span>
                                                </span>
                                                <span class="text-gray-600">&bull;</span>
                                                <span x-text="'Avg ' + row.avg_score + ' pts'"></span>
                                            </p>
                                        </div>
                                    </div>

                                    <div class="text-right flex-shrink-0">
                                        <span class="font-black text-xl sm:text-2xl text-transparent bg-clip-text bg-gradient-to-r from-fuchsia-300 to-cyan-300" x-text="row.total_score.toLocaleString('en-US')"></span>
                                        <span class="block text-[10px] uppercase tracking-widest text-gray-400 font-bold">Total Skor</span>
                                    </div>
                                </div>
                            </div>
                        </template>

                        <div x-show="filteredEntries.length === 0" class="py-8 text-center text-gray-400 text-sm">
                            Pemain dengan nama "<span x-text="search" class="text-white font-semibold"></span>" tidak ditemukan.
                        </div>
                    </div>
                </div>
            @else
                <!-- Empty State -->
                <div class="bg-slate-900/80 backdrop-blur-2xl border border-white/10 rounded-3xl p-12 text-center shadow-2xl">
                    <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-white/5 border border-white/10 flex items-center justify-center text-3xl">🏆</div>
                    <h2 class="text-2xl font-black text-white mb-2">Papan Peringkat Masih Kosong</h2>
                    <p class="text-gray-400 text-sm sm:text-base max-w-md mx-auto">Belum ada skor yang tercatat. Selesaikan kuis pertamamu dan jadilah juara #1!</p>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
