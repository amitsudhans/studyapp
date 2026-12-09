<x-layouts.app title="{{ $exam->name }} - Student Results">
    @php
        $syllabusSlug = str_contains(strtolower($exam->syllabus?->name ?? ''), 'scert') ? 'scert-kerala' : 'ncert';
        $subjectSlug = \Illuminate\Support\Str::slug($exam->subject?->name ?? 'english');
        $classSlug = strtolower(preg_replace('/\s+/', '', $exam->standard?->name ?? 'class3'));
        $closeUrl = route('admin-exams.index', ['syllabus' => $syllabusSlug, 'subject' => $subjectSlug, 'class' => $classSlug]);
    @endphp

    <div class="py-6 max-w-5xl mx-auto px-4 sm:px-6 space-y-6">
        <!-- Top Bar -->
        <div class="flex flex-wrap items-center justify-between gap-3">
            <a href="{{ $closeUrl }}" class="text-xs font-semibold text-slate-400 hover:text-white transition">
                ← Back to Admin Exams Tree
            </a>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('exams.leaderboard', $exam) }}"
                   class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-amber-500/20 hover:bg-amber-500/30 text-amber-300 border border-amber-500/40 text-xs font-bold transition">
                    <span>🏆</span>
                    <span>Leaderboard</span>
                </a>
                <a href="{{ route('admin-exams.attempt', $exam) }}"
                   class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-indigo-600/20 hover:bg-indigo-600/40 text-indigo-300 border border-indigo-500/40 text-xs font-bold transition">
                    <span>👁️</span>
                    <span>Preview Exam</span>
                </a>
                <a href="{{ $closeUrl }}"
                   class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-slate-800 hover:bg-rose-600/90 text-slate-200 hover:text-white border border-slate-700 hover:border-rose-500/60 text-xs font-bold transition">
                    <span>✕</span>
                    <span>Close</span>
                </a>
            </div>
        </div>

        <!-- Exam Header -->
        <div class="rounded-2xl bg-slate-900/90 border border-slate-800 p-6 shadow-2xl space-y-2">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h1 class="text-2xl font-black text-white">{{ $exam->name }} — Student Results</h1>
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-indigo-500/20 text-indigo-300 border border-indigo-500/30">
                    {{ $exam->syllabus?->name }} &bull; {{ $exam->subject?->name }} &bull; {{ $exam->standard?->name }}
                </span>
            </div>
            <p class="text-xs sm:text-sm text-slate-400">
                {{ $exam->questions->count() }} Questions &bull; Total Marks: {{ $summary['total_marks'] }}
            </p>
        </div>

        <!-- Summary Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="rounded-2xl bg-slate-900 border border-slate-800 p-4">
                <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Submissions</div>
                <div class="text-2xl font-black text-white mt-1">{{ $summary['total_submissions'] }}</div>
            </div>
            <div class="rounded-2xl bg-slate-900 border border-slate-800 p-4">
                <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Average Score</div>
                <div class="text-2xl font-black text-cyan-300 mt-1">{{ $summary['average_score'] }} / {{ $summary['total_marks'] }}</div>
            </div>
            <div class="rounded-2xl bg-slate-900 border border-slate-800 p-4">
                <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Highest Score</div>
                <div class="text-2xl font-black text-emerald-400 mt-1">{{ $summary['highest_score'] }} / {{ $summary['total_marks'] }}</div>
            </div>
        </div>

        <!-- Student Submissions List -->
        @if($submissions->isEmpty())
            <div class="rounded-2xl bg-slate-900/80 border border-slate-800 p-10 text-center space-y-2">
                <div class="text-2xl">📭</div>
                <h2 class="text-base font-bold text-slate-200">No Student Submissions Yet</h2>
                <p class="text-xs text-slate-400">Once students submit this assessment, their scores and right/wrong question breakdowns will appear here.</p>
            </div>
        @else
            <div class="space-y-3">
                @foreach($submissions as $idx => $sub)
                    <div class="rounded-2xl bg-slate-900/90 border border-slate-800 overflow-hidden shadow-lg">
                        <div class="p-4 sm:p-5 flex flex-wrap items-center justify-between gap-4">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-xl bg-indigo-500/20 border border-indigo-500/30 text-indigo-300 font-black text-sm flex items-center justify-center shrink-0">
                                    #{{ $idx + 1 }}
                                </div>
                                <div>
                                    <div class="text-sm sm:text-base font-bold text-white">{{ $sub['student_name'] }}</div>
                                    <div class="text-xs text-slate-400">
                                        {{ $sub['student_class'] }}
                                        @if($sub['student_email']) &bull; {{ $sub['student_email'] }} @endif
                                        @if($sub['submitted_at']) &bull; Submitted {{ \Carbon\Carbon::parse($sub['submitted_at'])->diffForHumans() }} @endif
                                    </div>
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center gap-2">
                                <span class="px-2.5 py-1 rounded-full bg-emerald-500/15 text-emerald-300 border border-emerald-500/30 text-xs font-bold">
                                    ✓ {{ $sub['right_count'] }} Right
                                </span>
                                <span class="px-2.5 py-1 rounded-full bg-rose-500/15 text-rose-300 border border-rose-500/30 text-xs font-bold">
                                    ✗ {{ $sub['wrong_count'] }} Wrong
                                </span>
                                <span class="px-3 py-1 rounded-full bg-indigo-500/20 text-indigo-200 border border-indigo-500/40 text-xs font-mono font-bold">
                                    {{ $sub['obtained_marks'] }} / {{ $sub['total_marks'] }} ({{ $sub['percentage'] }}%)
                                </span>
                                <button type="button"
                                        onclick="document.getElementById('student-breakdown-{{ $sub['student_id'] }}').classList.toggle('hidden')"
                                        class="px-3 py-1.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 text-xs font-bold border border-slate-700 transition cursor-pointer">
                                    View Answers
                                </button>
                            </div>
                        </div>

                        <!-- Expandable Question-by-Question Breakdown -->
                        <div id="student-breakdown-{{ $sub['student_id'] }}" class="hidden border-t border-slate-800 bg-slate-950/60 p-4 sm:p-5 space-y-3">
                            @foreach($exam->questions as $qIdx => $question)
                                @php
                                    $detail = $sub['details_by_question']->get($question->id);
                                    $selectedAnswerId = (int) ($detail?->student_written_ans_id ?? 0);
                                    $isRight = $detail ? $detail->isCorrect() : false;
                                    $selectedText = $detail ? $detail->getSelectedAnswerDisplay() : 'Not answered';
                                    $correctText = $detail ? $detail->getCorrectAnswerDisplay() : ($question->answers->firstWhere('is_correct', 1)?->name ?? 'N/A');
                                @endphp
                                <div class="p-3.5 rounded-xl border {{ $isRight ? 'bg-emerald-950/20 border-emerald-500/30' : 'bg-rose-950/20 border-rose-500/30' }} space-y-1.5">
                                    <div class="flex items-start justify-between gap-2">
                                        <div class="text-xs sm:text-sm font-bold text-slate-100">
                                            Q{{ $qIdx + 1 }}. {{ $question->name }}
                                        </div>
                                        <span class="px-2 py-0.5 rounded-full text-[11px] font-bold shrink-0 {{ $isRight ? 'bg-emerald-500/20 text-emerald-300' : 'bg-rose-500/20 text-rose-300' }}">
                                            {{ $isRight ? '✓ Right' : '✗ Wrong' }}
                                        </span>
                                    </div>
                                    <div class="text-xs text-slate-300 flex flex-wrap gap-x-4 gap-y-1">
                                        <span><strong>Student Answer:</strong> <span class="{{ $isRight ? 'text-emerald-300' : 'text-rose-300' }}">{{ $selectedText }}</span></span>
                                        @if(! $isRight)
                                            <span><strong>Correct Answer:</strong> <span class="text-emerald-300">{{ $correctText }}</span></span>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</x-layouts.app>
