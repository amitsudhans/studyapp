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

class Class3Chapter12ChandrayaanSeeder extends Seeder
{
    /**
     * Seed the 30-mark (24 questions across Sections A, B, C) CBSE assessment
     * ("Chandrayaan, Assessment") under CBSE/NCERT -> Class 3 -> English -> Chapter 12: Chandrayaan.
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
            ['name' => 'Class 3', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(
            ['name' => 'English', 'syllabus_id' => $syllabus->id]
        );
        $chapter = Chapter::firstOrCreate(
            ['name' => 'Chapter 12: Chandrayaan', 'subject_id' => $subject->id],
            ['standard_id' => $standard->id, 'syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (5 Marks)\n"
            .'Nisha lived in a quiet town and loved asking questions about the sky. '
            .'One evening, she looked up at the bright moon and asked her father how spacecraft travel so far into space. '
            .'Her father smiled and told her that a powerful rocket carries a spacecraft up above the clouds. '
            .'That night, Nisha dreamed of watching a lunar lander touch down softly on the moon.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (5 Marks)\n"
            .'After school on Wednesday, Aarav and Tara visited their aunt, who worked at a science centre. '
            .'On her table, they saw an orange, an apple, a small rocket model, and a blue notebook. '
            .'Their aunt showed them pictures of space missions and explained how scientists study the moon. '
            .'Aarav and Tara listened eagerly and thanked her before heading home.';

        $questionsData = [
            // Section A — Passage 1 (5 x 1 = 5)
            [
                'name' => 'Where did Nisha live?',
                'description' => $passage1,
                'marks' => 1,
                'solution' => 'Nisha lived in a quiet town.',
                'options' => [
                    ['In a busy city', false],
                    ['In a quiet town', true],
                    ['On a high mountain', false],
                    ['Inside a forest', false],
                ],
            ],
            [
                'name' => 'What did Nisha ask her father one evening?',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'She asked her father how spacecraft travel so far into space.',
                'options' => [
                    ['How birds build nests on trees', false],
                    ['How spacecraft travel so far into space', true],
                    ['How to fold a paper boat', false],
                    ['Why rain falls from clouds', false],
                ],
            ],
            [
                'name' => 'What does a powerful rocket do according to her father?',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'A powerful rocket carries a spacecraft up above the clouds.',
                'options' => [
                    ['It sails across the ocean', false],
                    ['It carries a spacecraft up above the clouds', true],
                    ['It runs on railway tracks', false],
                    ['It lights up the garden at night', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: That night, Nisha dreamed of watching a lunar lander touch down _______ on the moon.',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'She dreamed of watching a lunar lander touch down softly on the moon.',
                'options' => [
                    ['loudly', false],
                    ['softly', true],
                    ['angrily', false],
                    ['fastly', false],
                ],
            ],
            [
                'name' => 'State True or False: Nisha never asked any questions about the sky.',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'False — Nisha loved asking questions about the sky.',
                'options' => [
                    ['True', false],
                    ['False (she loved asking questions about the sky)', true],
                ],
            ],

            // Section A — Passage 2 (5 x 1 = 5)
            [
                'name' => 'Who did Aarav and Tara visit after school on Wednesday?',
                'description' => $passage2,
                'marks' => 1,
                'solution' => 'Aarav and Tara visited their aunt, who worked at a science centre.',
                'options' => [
                    ['Their grandfather', false],
                    ['Their aunt at a science centre', true],
                    ['Their neighbour', false],
                    ['Their music teacher', false],
                ],
            ],
            [
                'name' => "Name any two items Aarav and Tara saw on their aunt's table.",
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'They saw an orange, an apple, a small rocket model, and a blue notebook.',
                'options' => [
                    ['An orange and a small rocket model', true],
                    ['A spinning top and a cricket bat', false],
                    ['A wooden chair and a blanket', false],
                    ['A green kite and a flute', false],
                ],
            ],
            [
                'name' => 'What did their aunt explain to them?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'Their aunt explained how scientists study the moon.',
                'options' => [
                    ['How to bake a cake', false],
                    ['How scientists study the moon', true],
                    ['How to plant mango trees', false],
                    ['How to make a paper puppet', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Aarav and Tara listened _______ before heading home.',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'Aarav and Tara listened eagerly and thanked her before heading home.',
                'options' => [
                    ['eagerly', true],
                    ['sleepily', false],
                    ['carelessly', false],
                    ['angrily', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: On which day of the week did Aarav and Tara visit their aunt?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'They visited their aunt after school on Wednesday.',
                'options' => [
                    ['Wednesday', true],
                    ['Sunday', false],
                    ['Friday', false],
                ],
            ],

            // Section B — Grammar & Vocabulary (12 x 1 = 12)
            [
                'name' => "Articles ('a' / 'an'): Fill in the blank: I saw _______ eagle flying high in the sky.",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Eagle" begins with a vowel sound ("e"), so we use "an".',
                'options' => [
                    ['a', false],
                    ['an', true],
                    ['are', false],
                    ['were', false],
                ],
            ],
            [
                'name' => "Articles ('a' / 'an'): Fill in the blank: Maya opened _______ orange umbrella in the rain.",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Orange" begins with a vowel sound ("o"), so we use "an".',
                'options' => [
                    ['a', false],
                    ['an', true],
                    ['is', false],
                    ['are', false],
                ],
            ],
            [
                'name' => "Articles ('a' / 'an'): Fill in the blank: A brown hen laid _______ egg in the nest.",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Egg" begins with a vowel sound ("e"), so we use "an".',
                'options' => [
                    ['a', false],
                    ['an', true],
                    ['two', false],
                    ['are', false],
                ],
            ],
            [
                'name' => "Articles ('a' / 'an'): Fill in the blank: Rohan has _______ blue notebook in his bag.",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Blue" begins with a consonant sound ("b"), so we use "a".',
                'options' => [
                    ['a', true],
                    ['an', false],
                    ['are', false],
                    ['were', false],
                ],
            ],
            [
                'name' => 'Blends (sk, sw, sp, st): Fill in the blank: Children like to play on the _______ in the park.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Swing" starts with the "sw" blend and is a park play equipment.',
                'options' => [
                    ['swing', true],
                    ['spoon', false],
                    ['story', false],
                    ['sky', false],
                ],
            ],
            [
                'name' => 'Blends (sk, sw, sp, st): Fill in the blank: Please pass me a _______ to eat the soup.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Spoon" starts with the "sp" blend and is used to eat soup.',
                'options' => [
                    ['swing', false],
                    ['spoon', true],
                    ['star', false],
                    ['skirt', false],
                ],
            ],
            [
                'name' => 'Blends (sk, sw, sp, st): Fill in the blank: Have you read a good _______ about the moon?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Story" starts with the "st" blend and fits the sentence.',
                'options' => [
                    ['spoon', false],
                    ['swing', false],
                    ['story', true],
                    ['sky', false],
                ],
            ],
            [
                'name' => 'Days of the Week: Which day comes right after Monday?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Tuesday comes right after Monday.',
                'options' => [
                    ['Sunday', false],
                    ['Tuesday', true],
                    ['Wednesday', false],
                    ['Friday', false],
                ],
            ],
            [
                'name' => 'Days of the Week: Which day is the first day of the week?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Sunday (first day on the traditional calendar) / Monday is the first school/work day; Sunday is option here.',
                'options' => [
                    ['Sunday', true],
                    ['Wednesday', false],
                    ['Friday', false],
                    ['Saturday', false],
                ],
            ],
            [
                'name' => 'Word Meaning: What does the word "curious" mean?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Curious" means wanting to know or learn more about something.',
                'options' => [
                    ['wanting to know or learn', true],
                    ['feeling sleepy', false],
                ],
            ],
            [
                'name' => 'Space Vocabulary: Name the vehicle that carries a spacecraft up toward the moon.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'A rocket carries a spacecraft up into space toward the moon.',
                'options' => [
                    ['Rocket', true],
                    ['Bicycle', false],
                    ['Tractor', false],
                    ['Cart', false],
                ],
            ],
            [
                'name' => 'Punctuation: Add a full stop (.) or question mark (?) at the end: How far is the moon from the Earth',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"How far is the moon from the Earth?" asks a question, so it ends with (?).',
                'options' => [
                    ['.', false],
                    ['?', true],
                    [',', false],
                    [':', false],
                ],
            ],

            // Section C — Creative & Functional Writing (2 x 4 = 8)
            [
                'name' => 'Describing the Moon (4 Marks): Choose the best four simple sentences describing what the moon looks like and what you see near it at night.',
                'description' => 'Section C — Creative & Functional Writing (4 Marks)',
                'marks' => 4,
                'solution' => 'The paragraph clearly describes the moon and the stars/clouds seen near it at night.',
                'options' => [
                    ['At night, the moon shines brightly in the dark blue sky. Sometimes it looks round like a silver ball, and sometimes it looks like a thin crescent. Many tiny stars twinkle near the moon. Soft white clouds drift slowly past it.', true],
                    ['My pencil box is red and green. I keep two erasers and a sharpener inside it.', false],
                    ['We went to the market and bought fresh mangoes, bananas, and sweet guavas.', false],
                    ['A bus has four wheels. Trains run on iron tracks. Boats sail on water.', false],
                ],
            ],
            [
                'name' => 'Short Paragraph — A Trip to the Moon (4 Marks): Choose the best 4–5 sentence paragraph about five items you would pack if invited to spend a few days on the moon, and why.',
                'description' => 'Section C — Creative & Functional Writing (4 Marks)',
                'marks' => 4,
                'solution' => 'The paragraph clearly lists five useful items for a moon trip and explains why.',
                'options' => [
                    ['On a moon trip, I would pack a spacesuit, water, dry food, a torch, and a camera. The spacesuit keeps me safe, water and food keep me healthy, the torch helps in the dark, and the camera takes photos.', true],
                    ['Yesterday we visited our uncle farm and saw golden grain stacked near the barn.', false],
                    ['A hen lays eggs and a cow gives us milk. A dog guards our home.', false],
                    ['Monday, Tuesday, Wednesday, Thursday. Apple, banana, orange, mango.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData) {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Chandrayaan, Assessment',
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
