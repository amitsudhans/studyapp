<?php

namespace Database\Seeders;

use App\Models\Answer;
use App\Models\Chapter;
use App\Models\Exam;
use App\Models\Question;
use App\Models\Standard;
use App\Models\Subject;
use App\Models\Syllabus;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Class4Chapter2TinklingBellsSeeder extends Seeder
{
    /**
     * Seed the 30-mark (24 questions across Sections A, B, C) CBSE assessment
     * ("The Tinkling Bells, Assessment") under CBSE/NCERT -> Class 4 -> English -> Chapter 2: The Tinkling Bells.
     */
    public function run(): void
    {
        $admin = User::whereHas('profile', fn ($q) => $q->where('type', 3))->first()
            ?? User::find(2);

        if (! $admin) {
            return;
        }

        $syllabus = Syllabus::firstOrCreate(['name' => 'CBSE/NCERT']);
        $standard = Standard::firstOrCreate(
            ['name' => 'Class 4', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(
            ['name' => 'English', 'syllabus_id' => $syllabus->id]
        );
        $chapter = Chapter::firstOrCreate(
            ['name' => 'Chapter 2: The Tinkling Bells', 'subject_id' => $subject->id],
            ['standard_id' => $standard->id, 'syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (5 Marks)\n"
            .'Ravi lived in a small village and loved reading illustrated books. '
            .'His favourite companion was a young white calf named Moti who skipped across the courtyard every morning. '
            .'One afternoon, Ravi stopped by a roadside stall and saw a bright little bell that made a soft ringing sound. '
            .'He reached into his pocket for a coin, but his pocket was empty, so he thanked the stall owner and walked home calmly.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (5 Marks)\n"
            .'Later that day, Ravi went to the local market with his mother to buy fresh fruits and vegetables. '
            .'At one shop, the vendor accidentally gave Ravi twenty rupees extra in change. '
            .'Instead of keeping the extra money, Ravi immediately walked back and returned it to the vendor. '
            ."Pleased by Ravi's honesty, the vendor praised him warmly, and Ravi felt proud inside.";

        $questionsData = [
            // Section A — Passage 1 (5 x 1 = 5)
            [
                'name' => 'Where did Ravi live, and what did he love reading?',
                'description' => $passage1,
                'marks' => 1,
                'solution' => 'Ravi lived in a small village and loved reading illustrated books.',
                'options' => [
                    ['In a big city; science magazines', false],
                    ['In a small village; illustrated books', true],
                    ['On a hill; newspapers', false],
                    ['Near a port; comic strips', false],
                ],
            ],
            [
                'name' => "Who was Ravi's favourite companion?",
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'His favourite companion was a young white calf named Moti.',
                'options' => [
                    ['A brown puppy named Sheru', false],
                    ['A young white calf named Moti', true],
                    ['A little green parrot', false],
                    ['A grey kitten', false],
                ],
            ],
            [
                'name' => 'Why did Ravi walk home without buying the little bell?',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'He reached into his pocket for a coin, but his pocket was empty.',
                'options' => [
                    ['Because the bell was broken', false],
                    ['Because his pocket was empty', true],
                    ['Because the stall was closed', false],
                    ['Because it started raining', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: His favourite companion was a young white calf named Moti who _______ across the courtyard every morning.',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'Moti skipped across the courtyard every morning.',
                'options' => [
                    ['skipped', true],
                    ['slept', false],
                    ['swam', false],
                    ['cried', false],
                ],
            ],
            [
                'name' => 'State True or False: Ravi found plenty of coins in his pocket at the stall.',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'False — his pocket was empty.',
                'options' => [
                    ['True', false],
                    ['False (his pocket was empty)', true],
                ],
            ],

            // Section A — Passage 2 (5 x 1 = 5)
            [
                'name' => 'Why did Ravi go to the local market with his mother?',
                'description' => $passage2,
                'marks' => 1,
                'solution' => 'They went to the local market to buy fresh fruits and vegetables.',
                'options' => [
                    ['To buy fresh fruits and vegetables', true],
                    ['To buy a bicycle', false],
                    ['To watch a puppet show', false],
                    ['To meet his teacher', false],
                ],
            ],
            [
                'name' => 'What mistake did the shop vendor make?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'The vendor accidentally gave Ravi twenty rupees extra in change.',
                'options' => [
                    ['He forgot to pack the apples', false],
                    ['He accidentally gave Ravi twenty rupees extra in change', true],
                    ['He dropped the vegetable basket', false],
                    ['He closed the shop too early', false],
                ],
            ],
            [
                'name' => 'How did the vendor react when Ravi returned the extra money?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => "Pleased by Ravi's honesty, the vendor praised him warmly.",
                'options' => [
                    ['He praised Ravi warmly', true],
                    ['He got angry at Ravi', false],
                    ['He walked away quietly', false],
                    ['He asked Ravi to leave', false],
                ],
            ],
            [
                'name' => "Fill in the blank: Pleased by Ravi's _______, the vendor praised him warmly.",
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => "Pleased by Ravi's honesty, the vendor praised him warmly.",
                'options' => [
                    ['honesty', true],
                    ['speed', false],
                    ['laziness', false],
                    ['silence', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: How did Ravi feel after returning the extra money?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'Ravi felt proud inside.',
                'options' => [
                    ['Proud inside', true],
                    ['Angry at his mother', false],
                    ['Sleepy under a table', false],
                ],
            ],

            // Section B — Grammar & Vocabulary (12 x 1 = 12)
            [
                'name' => 'Comparison Adjectives (-er / -est): Fill in the blank: A mouse is small_______ than an elephant.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Comparing two animals uses "-er": smaller.',
                'options' => [
                    ['smaller (-er)', true],
                    ['smallest (-est)', false],
                ],
            ],
            [
                'name' => 'Comparison Adjectives (-er / -est): Fill in the blank: Among the three sisters, Meera is the tall_______.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Comparing three or more with "the" uses "-est": tallest.',
                'options' => [
                    ['taller (-er)', false],
                    ['tallest (-est)', true],
                ],
            ],
            [
                'name' => 'Comparison Adjectives (-er / -est): Fill in the blank: December is a cold_______ month than October in many places.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Comparing two months ("than October") uses "-er": colder.',
                'options' => [
                    ['colder (-er)', true],
                    ['coldest (-est)', false],
                ],
            ],
            [
                'name' => 'Comparison Adjectives (-er / -est): Fill in the blank: A cheetah is one of the fast_______ land animals.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"One of the..." uses the superlative "-est": fastest.',
                'options' => [
                    ['faster (-er)', false],
                    ['fastest (-est)', true],
                ],
            ],
            [
                'name' => 'Opposite Words: Choose the word opposite in meaning to "happy" (sad, bright, sweet).',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'The opposite of "happy" is "sad".',
                'options' => [
                    ['sad', true],
                    ['bright', false],
                    ['sweet', false],
                    ['cheerful', false],
                ],
            ],
            [
                'name' => 'Opposite Words: Choose the word opposite in meaning to "whispered" (shouted, walked, rested).',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'The opposite of "whispered" is "shouted".',
                'options' => [
                    ['shouted', true],
                    ['walked', false],
                    ['rested', false],
                    ['smiled', false],
                ],
            ],
            [
                'name' => 'Opposite Words: Choose the word opposite in meaning to "buy" (sell, count, tie).',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'The opposite of "buy" is "sell".',
                'options' => [
                    ['sell', true],
                    ['count', false],
                    ['tie', false],
                    ['keep', false],
                ],
            ],
            [
                'name' => 'Value / Character Word: Fill in the blank (honest, loud, sleepy): Returning extra money that is not yours shows you are _______.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Returning extra money shows you are "honest".',
                'options' => [
                    ['honest', true],
                    ['loud', false],
                    ['sleepy', false],
                    ['careless', false],
                ],
            ],
            [
                'name' => 'Frame a Sentence: Choose the best complete sentence using the word "honest".',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"An honest person always speaks the truth." uses "honest" correctly.',
                'options' => [
                    ['An honest person always speaks the truth.', true],
                    ['I drank a glass of honest.', false],
                    ['The honest is barking loudly.', false],
                    ['She honest her bag on the chair.', false],
                ],
            ],
            [
                'name' => 'Frame a Sentence: Choose the best complete sentence using the word "careful".',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Be careful while crossing the busy road." uses "careful" correctly.',
                'options' => [
                    ['Be careful while crossing the busy road.', true],
                    ['I ate a sweet careful for lunch.', false],
                    ['The careful flew over the trees.', false],
                    ['He careful the door quickly.', false],
                ],
            ],
            [
                'name' => 'Word Meaning: What does "praise" mean?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Praise" means to speak well of someone for doing good.',
                'options' => [
                    ['speak well of someone for doing good', true],
                    ['hide a book', false],
                ],
            ],
            [
                'name' => 'Punctuation: Add a full stop (.) or question mark (?) at the end: Why did Ravi return the extra money to the shopkeeper',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Why did Ravi return the extra money to the shopkeeper?" asks a question, so it ends with (?).',
                'options' => [
                    ['.', false],
                    ['?', true],
                    [',', false],
                    [':', false],
                ],
            ],

            // Section C — Creative & Functional Writing (2 x 4 = 8)
            [
                'name' => 'Short Paragraph — Doing the Right Thing (4 Marks): Choose the best 4–5 sentence paragraph about being honest, helpful, or careful with belongings.',
                'description' => 'Section C — Creative & Functional Writing (4 Marks)',
                'marks' => 4,
                'solution' => 'The paragraph clearly describes an honest action and how it felt to do the right thing.',
                'options' => [
                    ['Last week, I found a shiny pencil box near the school gate. I checked the name label inside and saw it belonged to Riya from Class 4. I returned it to her right away. Riya thanked me happily, and I felt proud to be honest.', true],
                    ['My school bag is blue and yellow. I keep two notebooks and a ruler inside it.', false],
                    ['A train runs on iron tracks. A bus has four wheels. Boats sail on water.', false],
                    ['Monday, Tuesday, Wednesday, Thursday. Apple, banana, orange, mango.', false],
                ],
            ],
            [
                'name' => 'Craft Steps — Making a Homemade Bell (4 Marks): Choose the best four sentences in order explaining how to make a simple bell craft.',
                'description' => 'Section C — Creative & Functional Writing (4 Marks)',
                'marks' => 4,
                'solution' => 'The instructions clearly explain using clean recycled items, string, and beads/pebbles in order.',
                'options' => [
                    ['First, take a clean paper cup and paint it in bright colours. Next, make a small hole at the top of the cup. Then, tie a bead to one end of a string and pass the string through the hole. Finally, shake the string to hear your bell ring!', true],
                    ['Yesterday we visited our uncle farm and saw golden grain stacked near the barn.', false],
                    ['A hen lays eggs and a cow gives us milk. A dog guards our home.', false],
                    ['I wake up early, brush my teeth, and drink a glass of warm milk before school.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData) {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'The Tinkling Bells, Assessment',
                    'syllabus_id' => $syllabus->id,
                    'standard_id' => $standard->id,
                    'subject_id' => $subject->id,
                    'chapter_id' => $chapter->id,
                ],
                [
                    'created_by' => $admin->id,
                    'type' => 1, // Timed: 1 Hour (60 mins)
                    'duration' => 60,
                    'status' => 1,
                    'total_mark' => 30,
                ]
            );

            $questionSync = [];

            foreach ($questionsData as $qData) {
                $question = Question::updateOrCreate(
                    [
                        'name' => $qData['name'],
                        'standard_id' => $standard->id,
                        'subject_id' => $subject->id,
                        'chapter_id' => $chapter->id,
                    ],
                    [
                        'description' => $qData['description'],
                        'type' => 1,
                        'marks' => $qData['marks'],
                        'status' => 1,
                        'created_by' => $admin->id,
                        'solution' => $qData['solution'],
                    ]
                );

                $question->answers()->delete();
                foreach ($qData['options'] as [$optText, $isCorrect]) {
                    Answer::create([
                        'question_id' => $question->id,
                        'name' => $optText,
                        'is_correct' => $isCorrect ? 1 : 0,
                        'status' => 1,
                    ]);
                }

                $questionSync[$question->id] = ['status' => 1];
            }

            $exam->questions()->sync($questionSync);
            $exam->standards()->sync([$standard->id => ['status' => 1]]);
            $exam->recalculateTotalMarks();
        });
    }
}
