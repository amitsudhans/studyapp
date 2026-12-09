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

class Class3Chapter12ChandrayaanAssessment1Seeder extends Seeder
{
    /**
     * Seed the 30-mark (24 questions across Sections A, B, C) CBSE assessment
     * ("Chandrayaan, Assessment-1") under CBSE/NCERT -> Class 3 -> English -> Chapter 12: Chandrayaan.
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
            .'Dev loved reading science books and watching news with his elder sister. '
            .'One evening, they watched a programme showing a rocket launching toward space and a lander reaching the moon. '
            .'Dev asked many questions about how messages travel back to Earth. '
            .'His sister helped him find answers in a picture book, and Dev smiled proudly.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (5 Marks)\n"
            .'On Friday evening, Meera and her grandfather sat on the veranda looking at the sky. '
            .'Meera ate a sweet apricot and a ripe chikoo while pointing at the bright stars. '
            .'Her grandfather told her a short story about the moon, and Meera promised to share it with her classmates on Monday.';

        $questionsData = [
            // Section A — Passage 1 (5 x 1 = 5)
            [
                'name' => 'What did Dev love doing with his elder sister?',
                'description' => $passage1,
                'marks' => 1,
                'solution' => 'Dev loved reading science books and watching news with his elder sister.',
                'options' => [
                    ['Flying kites on the roof', false],
                    ['Reading science books and watching news', true],
                    ['Playing carrom indoors', false],
                    ['Painting wooden toys', false],
                ],
            ],
            [
                'name' => 'What did they see on the TV programme one evening?',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'They saw a rocket launching toward space and a lander reaching the moon.',
                'options' => [
                    ['A rocket launching toward space and a lander reaching the moon', true],
                    ['A cricket match in a stadium', false],
                    ['A duck swimming in a pond', false],
                    ['A train crossing a bridge', false],
                ],
            ],
            [
                'name' => 'What did Dev ask questions about?',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'Dev asked many questions about how messages travel back to Earth.',
                'options' => [
                    ['How to bake bread', false],
                    ['How messages travel back to Earth', true],
                    ['How to make a paper boat', false],
                    ['How trees grow in forests', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: His sister helped him find answers in a _______.',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'His sister helped him find answers in a picture book.',
                'options' => [
                    ['picture book', true],
                    ['lunchbox', false],
                    ['toy shop', false],
                    ['cupboard', false],
                ],
            ],
            [
                'name' => 'State True or False: Dev was not interested in learning how space missions work.',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'False — Dev loved science books and asked many questions about space missions.',
                'options' => [
                    ['True', false],
                    ['False (he asked many questions and smiled proudly)', true],
                ],
            ],

            // Section A — Passage 2 (5 x 1 = 5)
            [
                'name' => 'Where did Meera and her grandfather sit on Friday evening?',
                'description' => $passage2,
                'marks' => 1,
                'solution' => 'Meera and her grandfather sat on the veranda looking at the sky.',
                'options' => [
                    ['On the veranda', true],
                    ['Inside the classroom', false],
                    ['At the bus stand', false],
                    ['Under a banyan tree', false],
                ],
            ],
            [
                'name' => 'Which two fruits did Meera eat while looking at the sky?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'Meera ate a sweet apricot and a ripe chikoo.',
                'options' => [
                    ['An apple and a banana', false],
                    ['A sweet apricot and a ripe chikoo', true],
                    ['A mango and a guava', false],
                    ['Grapes and papaya', false],
                ],
            ],
            [
                'name' => "What did Meera's grandfather tell her?",
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'Her grandfather told her a short story about the moon.',
                'options' => [
                    ['A short story about the moon', true],
                    ['A riddle about vegetables', false],
                    ['A song about trains', false],
                    ['How to fold a puppet', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Meera promised to share the story with her classmates on _______.',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'Meera promised to share it with her classmates on Monday.',
                'options' => [
                    ['Sunday', false],
                    ['Monday', true],
                    ['Wednesday', false],
                    ['Saturday', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: When did Meera sit with her grandfather on the veranda?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'On Friday evening, Meera and her grandfather sat on the veranda.',
                'options' => [
                    ['On Friday evening', true],
                    ['On Tuesday morning', false],
                    ['On Thursday afternoon', false],
                ],
            ],

            // Section B — Grammar & Vocabulary (12 x 1 = 12)
            [
                'name' => "Articles ('a' / 'an'): Fill in the blank: A dog is barking near _______ gate.",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Gate" begins with a consonant sound ("g"), so we use "a".',
                'options' => [
                    ['a', true],
                    ['an', false],
                    ['are', false],
                    ['were', false],
                ],
            ],
            [
                'name' => "Articles ('a' / 'an'): Fill in the blank: I ate _______ apple for breakfast today.",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Apple" begins with a vowel sound ("a"), so we use "an".',
                'options' => [
                    ['a', false],
                    ['an', true],
                    ['is', false],
                    ['are', false],
                ],
            ],
            [
                'name' => "Articles ('a' / 'an'): Fill in the blank: The ice-cream seller pushes _______ cart in the evening.",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Cart" begins with a consonant sound ("c"), so we use "a".',
                'options' => [
                    ['a', true],
                    ['an', false],
                    ['are', false],
                    ['two', false],
                ],
            ],
            [
                'name' => "Articles ('a' / 'an'): Fill in the blank: We saw _______ owl sitting in the tree.",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Owl" begins with a vowel sound ("o"), so we use "an".',
                'options' => [
                    ['a', false],
                    ['an', true],
                    ['are', false],
                    ['were', false],
                ],
            ],
            [
                'name' => 'Blends (sk, sw, sp, st): Fill in the blank: The boys tossed small _______ into the calm stream.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Stones" starts with the "st" blend and fits the sentence.',
                'options' => [
                    ['stones', true],
                    ['spoons', false],
                    ['swings', false],
                    ['skirts', false],
                ],
            ],
            [
                'name' => 'Blends (sk, sw, sp, st): Fill in the blank: She wore a bright _______ with her yellow top.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Skirt" starts with the "sk" blend and is a piece of clothing.',
                'options' => [
                    ['skirt', true],
                    ['spoon', false],
                    ['star', false],
                    ['swim', false],
                ],
            ],
            [
                'name' => 'Blends (sk, sw, sp, st): Fill in the blank: We like to _______ in the cool pool in summer.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Swim" starts with the "sw" blend and is done in a pool.',
                'options' => [
                    ['swim', true],
                    ['stone', false],
                    ['spoon', false],
                    ['skirt', false],
                ],
            ],
            [
                'name' => 'Days of the Week: Which day comes right after Friday?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Saturday comes right after Friday.',
                'options' => [
                    ['Thursday', false],
                    ['Saturday', true],
                    ['Sunday', false],
                    ['Monday', false],
                ],
            ],
            [
                'name' => 'Days of the Week: Which day is the fourth day of the week?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Sunday (1), Monday (2), Tuesday (3), Wednesday (4).',
                'options' => [
                    ['Tuesday', false],
                    ['Wednesday', true],
                    ['Friday', false],
                    ['Saturday', false],
                ],
            ],
            [
                'name' => 'Word Meaning: What does "excitement" mean?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Excitement" means a happy, eager feeling.',
                'options' => [
                    ['a happy, eager feeling', true],
                    ['a heavy rainstorm', false],
                ],
            ],
            [
                'name' => 'Space Vocabulary: Which of these do you see in photos of a moon landing?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Photos of a moon landing show the lander, moon, rocket, or flag.',
                'options' => [
                    ['Lander and moon surface', true],
                    ['Bicycle and traffic light', false],
                    ['Kitchen stove and kettle', false],
                    ['Classroom blackboard', false],
                ],
            ],
            [
                'name' => 'Punctuation: Add a full stop (.) or question mark (?) at the end: India sent Chandrayaan to the moon',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'It is a statement, so it ends with a full stop (.).',
                'options' => [
                    ['.', true],
                    ['?', false],
                    [',', false],
                    [':', false],
                ],
            ],

            // Section C — Creative & Functional Writing (2 x 4 = 8)
            [
                'name' => 'Describing the Moon (4 Marks): Choose the best four simple sentences about the moon—its shape, light, and place in the sky.',
                'description' => 'Section C — Creative & Functional Writing (4 Marks)',
                'marks' => 4,
                'solution' => 'The paragraph clearly describes the moon’s shape, light, and place in the night sky.',
                'options' => [
                    ['The moon shines softly high up in the dark night sky. Sometimes it looks round like a bright ball, and sometimes it looks like a thin curved boat. Its cool silver light lights up our rooftops. Many tiny stars twinkle beside it.', true],
                    ['My pencil box is blue and yellow. I keep two pencils and an eraser inside it.', false],
                    ['We went to the market and bought mangoes, guavas, and sweet bananas.', false],
                    ['A train runs on iron tracks. A bus has four wheels. Boats sail on water.', false],
                ],
            ],
            [
                'name' => 'Short Paragraph — Visiting the Moon (4 Marks): Choose the best 4–5 sentence paragraph about five things you would take on a trip to the moon and what you would do there.',
                'description' => 'Section C — Creative & Functional Writing (4 Marks)',
                'marks' => 4,
                'solution' => 'The paragraph lists five practical items for a moon trip and explains what the child would do there.',
                'options' => [
                    ['For a trip to the moon, I would pack a spacesuit, water bottles, dry snacks, a camera, and a warm blanket. Once there, I would take big bouncy steps on the moon dust. I would click photos of Earth from space and collect small moon pebbles.', true],
                    ['Yesterday it rained heavily in the afternoon, so we played carrom indoors with grandfather.', false],
                    ['A hen lays eggs and a cow gives us milk. A dog guards our home.', false],
                    ['Monday, Tuesday, Wednesday, Thursday. Apple, banana, orange, mango.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData) {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Chandrayaan, Assessment-1',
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
