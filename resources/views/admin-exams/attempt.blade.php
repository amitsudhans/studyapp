<x-layouts.app title="{{ $exam->name }} - Admin Exams">
    @php
        $syllabusSlug = str_contains(strtolower($exam->syllabus?->name ?? ''), 'scert') ? 'scert-kerala' : 'ncert';
        $subjectSlug = \Illuminate\Support\Str::slug($exam->subject?->name ?? 'english');
        $classSlug = strtolower(preg_replace('/\s+/', '', $exam->standard?->name ?? 'class3'));
        $closeUrl = route('admin-exams.index', ['syllabus' => $syllabusSlug, 'subject' => $subjectSlug, 'class' => $classSlug]);
    @endphp
    <div class="py-6 max-w-4xl mx-auto px-4 sm:px-6 space-y-6">

        <div class="flex flex-wrap items-center justify-between gap-3">
            <a href="{{ $closeUrl }}"
               class="text-xs font-semibold text-slate-400 hover:text-white transition">
                ← Back to Admin Exams Tree
            </a>
            <div class="flex flex-wrap items-center gap-2.5">
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-indigo-500/20 text-indigo-300 border border-indigo-500/30">
                    {{ $exam->syllabus?->name }} &bull; {{ $exam->subject?->name }} &bull; {{ $exam->standard?->name }}
                </span>
                @if(! Auth::user()->isStudent())
                    <a href="{{ route('admin-exams.results', $exam) }}"
                       class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-emerald-600/20 hover:bg-emerald-600/30 text-emerald-300 border border-emerald-500/40 text-xs font-bold transition">
                        <span>📊</span>
                        <span>Student Results</span>
                    </a>
                    <a href="{{ route('exams.leaderboard', $exam) }}"
                       class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-amber-500/20 hover:bg-amber-500/30 text-amber-300 border border-amber-500/40 text-xs font-bold transition">
                        <span>🏆</span>
                        <span>Leaderboard</span>
                    </a>
                @endif
                <a href="{{ $closeUrl }}"
                   class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-slate-800 hover:bg-rose-600/90 text-slate-200 hover:text-white border border-slate-700 hover:border-rose-500/60 text-xs font-bold transition shadow-sm">
                    <span>✕</span>
                    <span>Close</span>
                </a>
            </div>
        </div>

        <div class="rounded-2xl bg-slate-900/90 border border-slate-800 p-6 shadow-2xl space-y-2">
            <h1 class="text-2xl font-black text-white">{{ $exam->name }}</h1>
            <p class="text-xs sm:text-sm text-slate-400">
                {{ $exam->questions->count() }} CBSE Questions &bull; Total Marks: {{ $exam->total_mark }}
                @if($exam->duration) &bull; Duration: {{ $exam->duration }} mins @endif
            </p>

            @if($alreadySubmitted)
                <div class="mt-3 p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/30 flex flex-wrap items-center justify-between gap-3">
                    <div class="text-emerald-200 text-sm font-bold">
                        ✓ Assessment Submitted! Your Score:
                        <span class="text-white font-mono">{{ $studentScore }} / {{ $exam->total_mark }}</span>
                    </div>
                    <div class="flex items-center gap-2 text-xs font-bold">
                        <span class="px-3 py-1 rounded-full bg-emerald-500/20 text-emerald-300 border border-emerald-500/40">
                            ✓ Right: {{ $rightCount }}
                        </span>
                        <span class="px-3 py-1 rounded-full bg-rose-500/20 text-rose-300 border border-rose-500/40">
                            ✗ Wrong: {{ $wrongCount }}
                        </span>
                    </div>
                </div>
            @endif
        </div>

        @if(Auth::user()->isStudent() && ! $alreadySubmitted)
            <form method="POST" action="{{ route('student.exams.submit', $exam) }}" class="space-y-4">
                @csrf
                @foreach($exam->questions as $idx => $question)
                    <div class="rounded-2xl bg-slate-900/80 border border-slate-800 p-5 space-y-3">
                        <div class="flex items-start justify-between gap-3">
                            <div class="text-sm sm:text-base font-bold text-white">
                                Q{{ $idx + 1 }}. {{ $question->name }}
                            </div>
                            <span class="px-2 py-0.5 rounded bg-slate-800 text-slate-300 text-xs font-mono shrink-0">
                                {{ $question->marks }} Mark{{ $question->marks > 1 ? 's' : '' }}
                            </span>
                        </div>
                        @if($question->description)
                            <div class="text-xs sm:text-sm text-slate-300 bg-slate-950/60 border border-slate-800/80 rounded-xl p-3.5 whitespace-pre-line leading-relaxed">{{ $question->description }}</div>
                        @endif
                        <div class="grid sm:grid-cols-2 gap-2.5 pt-1">
                            @php
                                $displayAnswers = $question->answers;
                                if ($displayAnswers->count() >= 2 && in_array((int) $question->type, [1, 2], true)) {
                                    $names = $displayAnswers->map(fn ($a) => strtolower(trim((string) $a->name)))->all();
                                    $isTrueFalse = count($names) === 2 && in_array('true', $names, true) && in_array('false', $names, true);
                                    $hasPositional = collect($names)->contains(fn ($n) => str_contains($n, 'both a and r')
                                        || str_contains($n, 'all of the above')
                                        || str_contains($n, 'none of the above')
                                        || (bool) preg_match('/\bboth\s+\(?[a-d]\)?\s+and\s+\(?[a-d]\)?/i', $n));
                                    if (! $isTrueFalse && ! $hasPositional) {
                                        $displayAnswers = $displayAnswers->shuffle()->values();
                                    }
                                }
                            @endphp
                            @foreach($displayAnswers as $ans)
                                <label class="flex items-center gap-2.5 p-3 rounded-xl bg-slate-950/70 border border-slate-800 hover:border-indigo-500/50 cursor-pointer text-xs sm:text-sm text-slate-200 transition">
                                    <input type="radio" name="answers[{{ $question->id }}]" value="{{ $ans->id }}" class="accent-indigo-500">
                                    <span>{{ $ans->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endforeach

                <div class="flex items-center justify-end gap-3 pt-2">
                    <a href="{{ $closeUrl }}"
                       class="px-5 py-3 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700 font-bold text-sm transition">
                        ✕ Close
                    </a>
                    <button type="submit" class="px-6 py-3 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white font-extrabold text-sm shadow-lg transition cursor-pointer">
                        Submit Assessment
                    </button>
                </div>
            </form>
        @elseif($alreadySubmitted)
            <div class="space-y-4">
                @foreach($exam->questions as $idx => $question)
                    @php
                        $detail = $studentDetailsByQuestion->get($question->id);
                        $selectedAnswerId = (int) ($detail?->student_written_ans_id ?? 0);
                        $isQuestionRight = $detail ? $detail->isCorrect() : false;
                    @endphp
                    <div class="rounded-2xl bg-slate-900/80 border {{ $isQuestionRight ? 'border-emerald-500/40' : 'border-rose-500/40' }} p-5 space-y-3">
                        <div class="flex items-start justify-between gap-3">
                            <div class="text-sm sm:text-base font-bold text-white">
                                Q{{ $idx + 1 }}. {{ $question->name }}
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                @if($isQuestionRight)
                                    <span class="px-2.5 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300 border border-emerald-500/40 text-xs font-bold">
                                        ✓ Right
                                    </span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full bg-rose-500/20 text-rose-300 border border-rose-500/40 text-xs font-bold">
                                        ✗ Wrong
                                    </span>
                                @endif
                                <span class="px-2 py-0.5 rounded bg-slate-800 text-slate-300 text-xs font-mono">
                                    {{ $isQuestionRight ? $question->marks : 0 }} / {{ $question->marks }} Mark{{ $question->marks > 1 ? 's' : '' }}
                                </span>
                            </div>
                        </div>
                        @if($question->description)
                            <div class="text-xs sm:text-sm text-slate-300 bg-slate-950/60 border border-slate-800/80 rounded-xl p-3.5 whitespace-pre-line leading-relaxed">{{ $question->description }}</div>
                        @endif
                        <div class="grid sm:grid-cols-2 gap-2">
                            @foreach($question->answers as $ans)
                                @php
                                    $isSelected = ((int) $ans->id === $selectedAnswerId);
                                    $isCorrectAns = (bool) $ans->is_correct;
                                @endphp
                                <div class="p-2.5 rounded-xl border text-xs sm:text-sm flex items-center justify-between gap-2 {{ $isCorrectAns ? 'bg-emerald-500/15 border-emerald-500/50 text-emerald-200 font-bold' : ($isSelected ? 'bg-rose-500/15 border-rose-500/50 text-rose-200 font-bold' : 'bg-slate-950/60 border-slate-800 text-slate-300') }}">
                                    <span>
                                        @if($isCorrectAns)
                                            ✓
                                        @elseif($isSelected)
                                            ✗
                                        @endif
                                        {{ $ans->name }}
                                    </span>
                                    @if($isSelected && $isCorrectAns)
                                        <span class="text-[10px] uppercase tracking-wider px-2 py-0.5 rounded bg-emerald-500/25 text-emerald-200 shrink-0">Your Answer</span>
                                    @elseif($isSelected && ! $isCorrectAns)
                                        <span class="text-[10px] uppercase tracking-wider px-2 py-0.5 rounded bg-rose-500/25 text-rose-200 shrink-0">Your Answer</span>
                                    @elseif($isCorrectAns)
                                        <span class="text-[10px] uppercase tracking-wider px-2 py-0.5 rounded bg-emerald-500/20 text-emerald-300 shrink-0">Correct</span>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                        @if($question->solution)
                            <p class="text-xs text-amber-300/90 bg-amber-500/10 p-2.5 rounded-lg border border-amber-500/20 whitespace-pre-line">
                                <strong>Explanation:</strong> {{ $question->solution }}
                            </p>
                        @endif
                    </div>
                @endforeach
            </div>

            <div class="flex justify-end pt-2">
                <a href="{{ $closeUrl }}"
                   class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-xl bg-slate-800 hover:bg-rose-600/90 text-slate-200 hover:text-white border border-slate-700 hover:border-rose-500/60 text-sm font-bold transition shadow-sm">
                    <span>✕</span>
                    <span>Close Result</span>
                </a>
            </div>
        @else
            <div class="space-y-4">
                @foreach($exam->questions as $idx => $question)
                    <div class="rounded-2xl bg-slate-900/80 border border-slate-800 p-5 space-y-3">
                        <div class="flex items-start justify-between gap-3">
                            <div class="text-sm sm:text-base font-bold text-white">
                                Q{{ $idx + 1 }}. {{ $question->name }}
                            </div>
                            <span class="px-2 py-0.5 rounded bg-slate-800 text-slate-300 text-xs font-mono shrink-0">
                                {{ $question->marks }} Mark{{ $question->marks > 1 ? 's' : '' }}
                            </span>
                        </div>
                        @if($question->description)
                            <div class="text-xs sm:text-sm text-slate-300 bg-slate-950/60 border border-slate-800/80 rounded-xl p-3.5 whitespace-pre-line leading-relaxed">{{ $question->description }}</div>
                        @endif
                        <div class="grid sm:grid-cols-2 gap-2">
                            @foreach($question->answers as $ans)
                                <div class="p-2.5 rounded-xl border text-xs sm:text-sm {{ $ans->is_correct ? 'bg-emerald-500/15 border-emerald-500/50 text-emerald-200 font-bold' : 'bg-slate-950/60 border-slate-800 text-slate-300' }}">
                                    {{ $ans->is_correct ? '✓ ' : '' }}{{ $ans->name }}
                                </div>
                            @endforeach
                        </div>
                        @if($question->solution)
                            <p class="text-xs text-amber-300/90 bg-amber-500/10 p-2.5 rounded-lg border border-amber-500/20 whitespace-pre-line">
                                <strong>Explanation:</strong> {{ $question->solution }}
                            </p>
                        @endif
                    </div>
                @endforeach
            </div>

            <div class="flex justify-end pt-2">
                <a href="{{ $closeUrl }}"
                   class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-xl bg-slate-800 hover:bg-rose-600/90 text-slate-200 hover:text-white border border-slate-700 hover:border-rose-500/60 text-sm font-bold transition shadow-sm">
                    <span>✕</span>
                    <span>Close Preview</span>
                </a>
            </div>
        @endif

    </div>
</x-layouts.app>
