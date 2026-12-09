<x-layouts.app title="Admin Exams - Standard Curriculum Tree - Study App">
    <div class="py-6 w-full px-4 sm:px-6 lg:px-8 space-y-6">

        <!-- Hero Header -->
        <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-indigo-950/90 via-slate-900 to-emerald-950/80 border border-indigo-500/30 p-6 sm:p-8 shadow-2xl">
            <div class="absolute -top-12 -right-12 w-64 h-64 rounded-full bg-indigo-500/10 blur-3xl pointer-events-none"></div>
            <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div class="space-y-2">
                    <div class="flex items-center space-x-2 flex-wrap gap-y-1">
                        <a href="{{ route('dashboard') }}" class="text-xs font-semibold text-slate-400 hover:text-white transition-colors">
                            ← Back to Dashboard
                        </a>
                        <span class="text-xs text-slate-600">•</span>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-indigo-500/20 text-indigo-300 border border-indigo-500/30">
                            📝 Admin Exams Standard Tree
                        </span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-black text-white tracking-tight flex items-center space-x-2.5">
                        <span>🏛️</span>
                        <span>Admin Exams</span>
                    </h1>
                    <p class="text-xs sm:text-sm text-slate-300 max-w-3xl leading-relaxed">
                        Browse official chapter assessments arranged in the exact same
                        <strong class="text-emerald-300">Syllabus</strong> &rarr;
                        <strong class="text-cyan-300">Subject</strong> &rarr;
                        <strong class="text-indigo-300">Class 1 to 12</strong> &rarr;
                        <strong class="text-amber-300">Assessments</strong> tree as the Curriculum Tree.
                    </p>
                </div>

                <div class="flex items-center gap-3 shrink-0">
                    <div class="px-4 py-3 rounded-xl bg-slate-950/70 border border-slate-800 text-center shadow-md">
                        <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Admin Exams</div>
                        <div class="text-xl font-mono font-black text-white">{{ $adminExams->count() }}</div>
                    </div>
                </div>
            </div>
        </div>

        @if(! ($hasCurriculumAccess ?? true))
            <div class="rounded-2xl bg-amber-950/40 border border-amber-500/30 p-8 text-center space-y-2">
                <div class="text-2xl">🔒</div>
                <h2 class="text-lg font-bold text-amber-200">No Syllabus or Class Assigned</h2>
                <p class="text-sm text-slate-300">
                    Your account does not currently have an assigned syllabus or class in the Curriculum Tree. Please contact an administrator.
                </p>
            </div>
        @else
            <!-- Step 1: Syllabus & Step 2: Subject -->
            <div class="bg-slate-900/90 border border-slate-800 rounded-2xl p-4 sm:p-5 shadow-xl space-y-5">
                <!-- Step 1: Syllabus Selector -->
                <div class="space-y-2.5">
                    <div class="flex items-center space-x-2">
                        <span class="w-5 h-5 rounded-full bg-slate-800 text-emerald-400 font-bold flex items-center justify-center text-[10px]">1</span>
                        <span class="text-xs font-black uppercase tracking-wider text-slate-400">Select Syllabus</span>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach($syllabuses as $sId => $sData)
                            @php $isSylActive = ($selectedSyllabus === $sId); @endphp
                            <a href="{{ route('admin-exams.index', ['syllabus' => $sId, 'subject' => $selectedSubject, 'class' => $selectedClass]) }}"
                               class="flex items-center justify-between p-3.5 rounded-xl border transition-all {{ $isSylActive ? 'bg-emerald-950/70 border-emerald-500/60 text-white shadow-md' : 'bg-slate-950/60 border-slate-800 text-slate-300 hover:border-slate-700 hover:text-white' }}">
                                <span class="font-bold text-sm">{{ $sData['name'] }}</span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $isSylActive ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/40' : 'bg-slate-800 text-slate-400' }}">
                                    {{ $sData['badge'] }}
                                </span>
                            </a>
                        @endforeach
                    </div>
                </div>

                <!-- Step 2: Subject Selector -->
                <div class="space-y-2.5">
                    <div class="flex items-center space-x-2">
                        <span class="w-5 h-5 rounded-full bg-slate-800 text-cyan-400 font-bold flex items-center justify-center text-[10px]">2</span>
                        <span class="text-xs font-black uppercase tracking-wider text-slate-400">Select Subject</span>
                    </div>
                    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3">
                        @foreach($subjects as $subId => $subData)
                            @php $isSubActive = ($selectedSubject === $subId); @endphp
                            <a href="{{ route('admin-exams.index', ['syllabus' => $selectedSyllabus, 'subject' => $subId, 'class' => $selectedClass]) }}"
                               class="flex items-center space-x-2.5 p-3 rounded-xl border transition-all {{ $isSubActive ? 'bg-cyan-950/70 border-cyan-500/60 text-cyan-100 shadow-md' : 'bg-slate-950/60 border-slate-800 text-slate-300 hover:border-slate-700 hover:text-white' }}">
                                <span class="text-lg">{{ $subData['icon'] }}</span>
                                <span class="text-xs font-bold truncate">{{ $subData['name'] }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>

                <!-- Step 3: Class / Standard Selector (Class 1 to Class 12) -->
                <div class="space-y-2.5">
                    <div class="flex items-center space-x-2">
                        <span class="w-5 h-5 rounded-full bg-slate-800 text-indigo-400 font-bold flex items-center justify-center text-[10px]">3</span>
                        <span class="text-xs font-black uppercase tracking-wider text-slate-400">Select Class / Standard</span>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        @foreach($classes as $cId => $cData)
                            @php $isClsActive = ($selectedClass === $cId); @endphp
                            <a href="{{ route('admin-exams.index', ['syllabus' => $selectedSyllabus, 'subject' => $selectedSubject, 'class' => $cId]) }}"
                               class="px-3.5 py-2 rounded-xl border text-xs font-bold transition-all {{ $isClsActive ? 'bg-indigo-950/70 border-indigo-500/60 text-indigo-200 shadow-md' : 'bg-slate-950/60 border-slate-800 text-slate-300 hover:border-slate-700 hover:text-white' }}">
                                {{ $cData['name'] }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Assessments List -->
            <div class="space-y-4">
                <div class="flex items-center justify-between flex-wrap gap-2">
                    <h2 class="text-lg font-extrabold text-white flex items-center space-x-2">
                        <span>📋</span>
                        <span>
                            {{ $syllabuses[$selectedSyllabus]['name'] ?? 'NCERT' }} &bull;
                            {{ $subjects[$selectedSubject]['name'] ?? 'English' }} &bull;
                            {{ $classes[$selectedClass]['name'] ?? 'Class 3' }}
                        </span>
                    </h2>
                    <span class="text-xs text-slate-400 font-mono">{{ $filteredExams->count() }} Assessment(s)</span>
                </div>

                @if($filteredExams->isEmpty())
                    <div class="p-8 rounded-2xl bg-slate-900/70 border border-slate-800 text-center text-slate-400 text-sm">
                        No Admin Exams found for this selection yet. Try switching Syllabus, Subject, or Class above.
                    </div>
                @else
                    @php
                        $groupedByChapter = $filteredExams
                            ->groupBy(fn ($exam) => $exam->chapter?->name ?? 'General Assessments')
                            ->sortKeys(SORT_NATURAL | SORT_FLAG_CASE);
                    @endphp
                    <div class="space-y-4">
                        @foreach($groupedByChapter as $chapterName => $chapterExams)
                            @php $chapterPanelId = 'chapter-panel-' . $loop->index; @endphp
                            <div class="rounded-2xl bg-slate-900/60 border border-slate-800 overflow-hidden shadow-lg">
                                <button type="button"
                                        onclick="const p = document.getElementById('{{ $chapterPanelId }}'); p.classList.toggle('hidden'); this.querySelector('[data-chevron]').classList.toggle('rotate-180');"
                                        class="w-full p-4 sm:p-5 flex items-center justify-between flex-wrap gap-2 text-left hover:bg-slate-800/40 transition-colors cursor-pointer">
                                    <h3 class="text-base sm:text-lg font-extrabold text-amber-300 flex items-center space-x-2">
                                        <span>📖</span>
                                        <span>{{ $chapterName }}</span>
                                    </h3>
                                    <div class="flex items-center gap-2.5">
                                        <span class="px-3 py-1 rounded-full text-xs font-mono font-bold bg-amber-500/15 text-amber-300 border border-amber-500/30">
                                            {{ $chapterExams->count() }} Assessment{{ $chapterExams->count() > 1 ? 's' : '' }}
                                        </span>
                                        <svg data-chevron class="w-5 h-5 text-slate-400 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </div>
                                </button>

                                <div id="{{ $chapterPanelId }}" class="hidden p-4 sm:p-5 pt-0 border-t border-slate-800/80">
                                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 pt-4">
                                    @foreach($chapterExams as $exam)
                                        @php $isSubmitted = in_array($exam->id, $submittedExamIds); @endphp
                                        <div class="rounded-2xl bg-slate-900/90 border border-slate-800 hover:border-indigo-500/50 p-5 flex flex-col justify-between gap-4 shadow-xl transition-all">
                                            <div class="space-y-2.5">
                                                <div class="flex items-center justify-between gap-2">
                                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30">
                                                        {{ $chapterName }}
                                                    </span>
                                                    <span class="text-[11px] font-mono text-slate-400">
                                                        {{ $exam->questions->count() }} Qs &bull; {{ $exam->total_mark }} Marks
                                                    </span>
                                                </div>

                                                <h4 class="text-base font-extrabold text-white">
                                                    {{ $exam->name }}
                                                </h4>

                                                <div class="flex flex-wrap gap-1.5 text-[11px] text-slate-400">
                                                    <span class="px-2 py-0.5 rounded bg-slate-800 text-slate-300">
                                                        {{ $exam->type == 1 ? 'Timed (' . $exam->duration . ' min)' : ($exam->type == 2 ? 'Non-Timed' : 'Text Entry') }}
                                                    </span>
                                                    <span class="px-2 py-0.5 rounded bg-slate-800 text-slate-300">
                                                        By {{ $exam->creator?->name ?? 'Admin' }}
                                                    </span>
                                                </div>
                                            </div>

                                            <div class="flex flex-wrap items-center justify-between gap-2 pt-2 border-t border-slate-800">
                                                @if(Auth::user()->isStudent())
                                                    <a href="{{ route('admin-exams.attempt', $exam) }}"
                                                       class="flex-1 text-center px-4 py-2 rounded-xl {{ $isSubmitted ? 'bg-emerald-600/20 text-emerald-300 border border-emerald-500/40 hover:bg-emerald-600/30' : 'bg-gradient-to-r from-indigo-600 to-violet-600 hover:from-indigo-500 hover:to-violet-500 text-white shadow-lg' }} text-xs font-bold transition">
                                                        {{ $isSubmitted ? '✓ View Submitted Result' : '▶ Start Assessment' }}
                                                    </a>
                                                    @if($isSubmitted)
                                                        <button type="button"
                                                                onclick="openExamLeaderboardModal({{ $exam->id }}, '{{ addslashes($exam->name) }}')"
                                                                class="px-3 py-2 rounded-xl bg-amber-500/20 hover:bg-amber-500/30 text-amber-300 border border-amber-500/40 text-xs font-bold transition cursor-pointer">
                                                            🏆 Leaderboard
                                                        </button>
                                                    @endif
                                                @else
                                                    <a href="{{ route('admin-exams.attempt', $exam) }}"
                                                       class="flex-1 text-center px-3 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-bold transition">
                                                        👁️ Preview / Open
                                                    </a>
                                                    <a href="{{ route('admin-exams.results', $exam) }}"
                                                       class="px-3 py-2 rounded-xl bg-emerald-600/20 hover:bg-emerald-600/30 text-emerald-300 border border-emerald-500/40 text-xs font-bold transition">
                                                        📊 Results
                                                    </a>
                                                    <button type="button"
                                                            onclick="openExamLeaderboardModal({{ $exam->id }}, '{{ addslashes($exam->name) }}')"
                                                            class="px-3 py-2 rounded-xl bg-amber-500/20 hover:bg-amber-500/30 text-amber-300 border border-amber-500/40 text-xs font-bold transition cursor-pointer">
                                                        🏆 Leaderboard
                                                    </button>
                                                    @if(Auth::user()->isAdmin())
                                                        <a href="{{ route('exams.show', $exam) }}"
                                                           class="px-3 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 text-xs font-semibold border border-slate-700 transition">
                                                            Manage
                                                        </a>
                                                    @endif
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif
    </div>

    <x-exam-leaderboard-modal />
</x-layouts.app>
