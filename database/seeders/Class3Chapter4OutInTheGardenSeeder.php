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

class Class3Chapter4OutInTheGardenSeeder extends Seeder
{
    /**
     * Seed the 30-mark (24 questions across Sections A, B, C) CBSE assessment
     * ("Out in the Garden, Assessment") under CBSE/NCERT -> Class 3 -> English -> Chapter 4: Out in the Garden.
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
            ['name' => 'Chapter 4: Out in the Garden', 'subject_id' => $subject->id],
            ['standard_id' => $standard->id, 'syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (5 Marks)\n"
            .'Rohan and Tara love spending their Sunday mornings in the park near their house. Rohan brings a bright yellow skipping rope, while Tara carries a small wooden spinning top and a bundle of string. '
            .'Soon, their friends Kabir and Meera join them. Together, they run along the grassy path, count their skips, and watch the spinning top twirl on the smooth stone bench. '
            .'Before going home for lunch, they pick up their toys and keep the park clean.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (5 Marks)\n"
            .'During the monsoon season, it often rains in the afternoon, so Aarav and his sister Diya play indoors. They sit on a mat in the living room and play ludo, carrom, and word games with their grandparents. '
            .'Grandfather tells funny stories about the games he played when he was a child, like rolling an old tyre and playing hopscotch in the courtyard. Everyone laughs and enjoys the rainy afternoon together.';

        $questionsData = [
            // Section A — Passage 1 (5 x 1 = 5)
            [
                'name' => 'Where do Rohan and Tara go on Sunday mornings?',
                'description' => $passage1,
                'marks' => 1,
                'solution' => 'They go to the park near their house on Sunday mornings.',
                'options' => [
                    ['In the school library', false],
                    ['In the park near their house', true],
                    ['At the market', false],
                    ['In the museum', false],
                ],
            ],
            [
                'name' => 'What does Tara carry to the park?',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'Tara carries a small wooden spinning top and a bundle of string.',
                'options' => [
                    ['A bright yellow skipping rope', false],
                    ['A small wooden spinning top and a bundle of string', true],
                    ['A football and bat', false],
                    ['A ludo board', false],
                ],
            ],
            [
                'name' => 'Who joins Rohan and Tara in the park?',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'Their friends Kabir and Meera join them in the park.',
                'options' => [
                    ['Aarav and Diya', false],
                    ['Kabir and Meera', true],
                    ['Grandfather and Grandmother', false],
                    ['Badal and Moti', false],
                ],
            ],
            [
                'name' => 'What do the children do before going home for lunch?',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'Before going home for lunch, they pick up their toys and keep the park clean.',
                'options' => [
                    ['They leave their toys on the bench', false],
                    ['They pick up their toys and keep the park clean', true],
                    ['They sleep on the grass', false],
                    ['They buy ice-cream', false],
                ],
            ],
            [
                'name' => 'State True or False: Rohan and Tara leave their toys scattered on the grass.',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'False — they pick up their toys before going home.',
                'options' => [
                    ['True', false],
                    ['False (they pick up their toys before going home)', true],
                ],
            ],

            // Section A — Passage 2 (5 x 1 = 5)
            [
                'name' => 'Why do Aarav and Diya play indoors during the monsoon season?',
                'description' => $passage2,
                'marks' => 1,
                'solution' => 'Because it often rains in the afternoon during the monsoon season.',
                'options' => [
                    ['Because it is too hot outside', false],
                    ['Because it often rains in the afternoon during the monsoon season', true],
                    ['Because the park is closed', false],
                    ['Because they have no toys', false],
                ],
            ],
            [
                'name' => 'Name any two indoor games mentioned in the passage.',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'The passage mentions ludo, carrom, and word games.',
                'options' => [
                    ['Cricket and football', false],
                    ['Ludo and carrom', true],
                    ['Skipping and swinging', false],
                    ['Flying kites and cycling', false],
                ],
            ],
            [
                'name' => 'Who tells funny stories to Aarav and Diya?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'Grandfather tells funny stories about his childhood games.',
                'options' => [
                    ['Their teacher', false],
                    ['Grandfather', true],
                    ['Rohan', false],
                    ['Meera', false],
                ],
            ],
            [
                'name' => 'Mention one game Grandfather played in his childhood.',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'Grandfather played games like rolling an old tyre and hopscotch in the courtyard.',
                'options' => [
                    ['Video games', false],
                    ['Rolling an old tyre', true],
                    ['Table tennis', false],
                    ['Badminton', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Everyone laughs and enjoys the _______ afternoon together.',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'Everyone laughs and enjoys the rainy afternoon together.',
                'options' => [
                    ['sunny', false],
                    ['rainy', true],
                    ['windy', false],
                    ['snowy', false],
                ],
            ],

            // Section B — Grammar & Vocabulary (12 x 1 = 12)
            [
                'name' => 'Action Words: Identify the action word in the sentence: The children skip happily in the yard.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Skip" is the action word (verb) in the sentence.',
                'options' => [
                    ['children', false],
                    ['skip', true],
                    ['happily', false],
                    ['yard', false],
                ],
            ],
            [
                'name' => 'Action Words: Identify the two action words in this sentence: We bounce and catch the ball.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Bounce" and "catch" are the two action words.',
                'options' => [
                    ['We and ball', false],
                    ['bounce and catch', true],
                    ['and and the', false],
                    ['catch and ball', false],
                ],
            ],
            [
                'name' => "Using 'and': Join the two words using 'and': push / pull → _______",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'push and pull.',
                'options' => [
                    ['push and pull', true],
                    ['push or pull', false],
                    ['push but pull', false],
                    ['push in pull', false],
                ],
            ],
            [
                'name' => "Using 'and': Join the two words using 'and': hop / skip → _______",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'hop and skip.',
                'options' => [
                    ['hop or skip', false],
                    ['hop and skip', true],
                    ['hop but skip', false],
                    ['hop on skip', false],
                ],
            ],
            [
                'name' => "Using 'and': Join the two words using 'and': sit / stand → _______",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'sit and stand.',
                'options' => [
                    ['sit and stand', true],
                    ['sit or stand', false],
                    ['sit but stand', false],
                    ['sit at stand', false],
                ],
            ],
            [
                'name' => "Past Tense ('-ed'): Add '-ed' to the verb to show a completed action: Tara _______ (pull) the string gently.",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Adding "-ed" to "pull" gives "pulled".',
                'options' => [
                    ['pulls', false],
                    ['pulled', true],
                    ['pulling', false],
                    ['pull', false],
                ],
            ],
            [
                'name' => "Past Tense ('-ed'): Add '-ed' to the verb to show a completed action: The friends _______ (play) in the garden.",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Adding "-ed" to "play" gives "played".',
                'options' => [
                    ['plays', false],
                    ['playing', false],
                    ['played', true],
                    ['play', false],
                ],
            ],
            [
                'name' => 'Odd One Out (Action vs. Object): Which word is not an action word? run, swing, kite, jump',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Kite" is an object (noun), while run, swing, and jump are action words.',
                'options' => [
                    ['run', false],
                    ['swing', false],
                    ['kite', true],
                    ['jump', false],
                ],
            ],
            [
                'name' => 'Odd One Out (Action vs. Object): Which word is not an action word? slide, rope, throw, sway',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Rope" is an object (noun), while slide, throw, and sway are action words.',
                'options' => [
                    ['slide', false],
                    ['rope', true],
                    ['throw', false],
                    ['sway', false],
                ],
            ],
            [
                'name' => "Articles ('a' / 'an'): Fill in the blank: Neha bought _______ new ball for the game.",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"New" starts with a consonant sound ("n"), so we use "a".',
                'options' => [
                    ['a', true],
                    ['an', false],
                    ['are', false],
                    ['is', false],
                ],
            ],
            [
                'name' => "Articles ('a' / 'an'): Fill in the blank: Arjun flew _______ orange kite in the park.",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Orange" starts with a vowel sound ("o"), so we use "an".',
                'options' => [
                    ['a', false],
                    ['an', true],
                    ['are', false],
                    ['were', false],
                ],
            ],
            [
                'name' => 'Punctuation: Add a full stop (.) or question mark (?) at the end: What is your favourite outdoor game',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'It asks a question ("What..."), so it ends with a question mark (?).',
                'options' => [
                    ['.', false],
                    ['?', true],
                    [',', false],
                    [':', false],
                ],
            ],

            // Section C — Creative & Functional Writing (2 x 4 = 8)
            [
                'name' => 'Picture / Activity Description (4 Marks): Choose the best four-sentence description for making a paper puppet using paper and colours.',
                'description' => 'Section C — Creative & Functional Writing (4 Marks)',
                'marks' => 4,
                'solution' => 'A good step-by-step activity description clearly states the materials and ordered steps using paper and colours.',
                'options' => [
                    ['First, I take a clean paper bag. Next, I draw eyes, a nose, and a smile on it. Then, I colour it with bright crayons. Finally, I wear it on my hand and play!', true],
                    ['I went to the market yesterday. I ate an apple and drank milk. The bus was very fast. I went to sleep early.', false],
                    ['Lions roar in the forest. Zebras graze in the zoo. Ducks swim in the stream. Birds fly in the sky.', false],
                    ['Red, blue, green, yellow. Monday, Tuesday, Wednesday. Apple, banana, mango. One, two, three.', false],
                ],
            ],
            [
                'name' => 'Short Paragraph — My Favourite Game (4 Marks): Choose the best short paragraph describing your favourite game, where you play it, who you play with, and why you like it.',
                'description' => 'Section C — Creative & Functional Writing (4 Marks)',
                'marks' => 4,
                'solution' => 'The paragraph clearly answers all four points: the game, place, friends/players, and reason.',
                'options' => [
                    ['My favourite game is hide-and-seek. I play it in the park near my house every evening. I play it with my friends and cousins. I like it because it is fun and keeps us active.', true],
                    ['I have a blue pencil and a red bag. My notebook is on the table. I write my name neatly.', false],
                    ['It rained heavily yesterday afternoon. The trees looked green and fresh. Grandfather drank hot tea.', false],
                    ['A hen has chicks and a duck has ducklings. A cat has kittens and a dog has puppies.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData) {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Out in the Garden, Assessment',
                    'syllabus_id' => $syllabus->id,
                    'standard_id' => $standard->id,
                    'subject_id' => $subject->id,
                    'chapter_id' => $chapter->id,
                ],
                [
                    'created_by' => $admin->id,
                    'type' => 2,
                    'duration' => null,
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
