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

class Class3Chapter7TheBigLaddooSeeder extends Seeder
{
    /**
     * Seed the 30-mark (24 questions across Sections A, B, C) CBSE assessment
     * ("The Big Laddoo, Assessment") under CBSE/NCERT -> Class 3 -> English -> Chapter 7: The Big Laddoo.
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
            ['name' => 'Chapter 7: The Big Laddoo', 'subject_id' => $subject->id],
            ['standard_id' => $standard->id, 'syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (5 Marks)\n"
            .'On harvest morning, farmers in a sunny village gathered golden grain from the fields and filled big sacks with care. '
            .'A small tractor carried the sacks to the local mill, where the grain was ground into soft flour. '
            .'Later, families packed fresh flour, sweet jaggery, and roasted nuts for the evening celebration. '
            .'Children helped set out plates and smiled as warm sweets were shared with everyone.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (5 Marks)\n"
            ."It was Kabir's birthday, and his cousin Tara brought a round tin of sweets for him. "
            .'Kabir did not even need to open the lid to guess what was inside—he felt the round shape and gentle grains of a besan laddoo through the box. '
            .'Tara laughed and said he had guessed right before taking a single bite. '
            .'Soon, the whole family sat together and enjoyed the sweet treat.';

        $questionsData = [
            // Section A — Passage 1 (5 x 1 = 5)
            [
                'name' => 'What did the farmers gather from the fields in the morning?',
                'description' => $passage1,
                'marks' => 1,
                'solution' => 'Farmers gathered golden grain from the fields.',
                'options' => [
                    ['Fresh vegetables', false],
                    ['Golden grain', true],
                    ['Paper boats', false],
                    ['Dry leaves', false],
                ],
            ],
            [
                'name' => 'Where was the grain ground into soft flour?',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'The grain was ground into soft flour at the local mill.',
                'options' => [
                    ['At the school', false],
                    ['At the local mill', true],
                    ['In the park', false],
                    ['At the bus stand', false],
                ],
            ],
            [
                'name' => 'Name any two items families packed for the evening celebration.',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'Families packed fresh flour, sweet jaggery, and roasted nuts.',
                'options' => [
                    ['Fresh flour and sweet jaggery', true],
                    ['Toys and balloons', false],
                    ['Pencils and notebooks', false],
                    ['Marbles and kites', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Children smiled as warm sweets were _______ with everyone.',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'Children smiled as warm sweets were shared with everyone.',
                'options' => [
                    ['hidden', false],
                    ['shared', true],
                    ['thrown', false],
                    ['dropped', false],
                ],
            ],
            [
                'name' => 'State True or False: The farmers left the grain sacks behind in the empty field.',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'False — a small tractor carried the sacks to the local mill.',
                'options' => [
                    ['True', false],
                    ['False (a small tractor carried the sacks to the local mill)', true],
                ],
            ],

            // Section A — Passage 2 (5 x 1 = 5)
            [
                'name' => 'Who brought a tin of sweets for Kabir?',
                'description' => $passage2,
                'marks' => 1,
                'solution' => 'His cousin Tara brought a round tin of sweets for him.',
                'options' => [
                    ['His friend Rohan', false],
                    ['His cousin Tara', true],
                    ['His teacher', false],
                    ['His grandmother', false],
                ],
            ],
            [
                'name' => 'How did Kabir guess that there was a laddoo inside?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'He felt the round shape and gentle grains of a besan laddoo through the box.',
                'options' => [
                    ['He read the label on the lid', false],
                    ['He felt the round shape and gentle grains of a besan laddoo', true],
                    ['His mother told him', false],
                    ['He opened the box first', false],
                ],
            ],
            [
                'name' => 'Who laughed when Kabir guessed right?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'Tara laughed when Kabir guessed right.',
                'options' => [
                    ['Tara', true],
                    ['Kabir', false],
                    ['Grandfather', false],
                    ['The shopkeeper', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Soon, the whole family sat together and _______ the sweet treat.',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'The whole family sat together and enjoyed the sweet treat.',
                'options' => [
                    ['forgot', false],
                    ['enjoyed', true],
                    ['dropped', false],
                    ['hid', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: Why did Tara bring sweets?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => "Because it was Kabir's birthday.",
                'options' => [
                    ["Because it was Kabir's birthday", true],
                    ['Because school was closed for summer', false],
                    ['Because they went to a zoo', false],
                ],
            ],

            // Section B — Grammar & Vocabulary (12 x 1 = 12)
            [
                'name' => 'Consonant Blends (pl / cl / bl): Fill in the blank with (plum, cloud, blanket): A dark _______ floated across the sky.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Cloud" begins with "cl" and floats across the sky.',
                'options' => [
                    ['plum', false],
                    ['cloud', true],
                    ['blanket', false],
                    ['plate', false],
                ],
            ],
            [
                'name' => 'Consonant Blends (pl / cl / bl): Fill in the blank with (plum, cloud, blanket): Riya pulled a warm _______ over herself.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Blanket" begins with "bl" and keeps us warm.',
                'options' => [
                    ['plum', false],
                    ['cloud', false],
                    ['blanket', true],
                    ['clock', false],
                ],
            ],
            [
                'name' => 'Consonant Blends (pl / cl / bl): Fill in the blank with (plum, cloud, blanket): Anil ate a juicy purple _______ after lunch.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Plum" begins with "pl" and is a juicy purple fruit.',
                'options' => [
                    ['plum', true],
                    ['cloud', false],
                    ['blanket', false],
                    ['block', false],
                ],
            ],
            [
                'name' => 'Sentence Framing: Choose the best short sentence using the word "play".',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Children play happily in the park." uses "play" correctly.',
                'options' => [
                    ['Children play happily in the park.', true],
                    ['Play the table on blue.', false],
                    ['I ate a play for lunch.', false],
                    ['The play is sleeping under the bed.', false],
                ],
            ],
            [
                'name' => 'Sentence Framing: Choose the best short sentence using the word "clock".',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"The clock on the wall shows eight o\'clock." uses "clock" correctly.',
                'options' => [
                    ['The clock on the wall shows eight o\'clock.', true],
                    ['I drank a glass of clock.', false],
                    ['The clock is barking loudly.', false],
                    ['We clock the ball in the park.', false],
                ],
            ],
            [
                'name' => 'Describing Words: Choose two describing words that best describe a sweet laddoo.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'A laddoo is round and sweet.',
                'options' => [
                    ['round, sweet', true],
                    ['sour, bitter', false],
                    ['tall, wooden', false],
                    ['loud, rainy', false],
                ],
            ],
            [
                'name' => 'Masculine / Feminine Pairs: Write the female partner for cock.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'The female partner of cock is hen.',
                'options' => [
                    ['hen', true],
                    ['duck', false],
                    ['peahen', false],
                    ['cow', false],
                ],
            ],
            [
                'name' => 'Masculine / Feminine Pairs: Write the female partner for lion.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'The female partner of lion is lioness.',
                'options' => [
                    ['tigress', false],
                    ['lioness', true],
                    ['mare', false],
                    ['vixen', false],
                ],
            ],
            [
                'name' => 'Masculine / Feminine Pairs: Write the female partner for peacock.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'The female partner of peacock is peahen.',
                'options' => [
                    ['hen', false],
                    ['peahen', true],
                    ['duck', false],
                    ['goose', false],
                ],
            ],
            [
                'name' => 'Float or Sink: Which object floats in water? (a small stone / a green leaf)',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'A green leaf is light and floats in water.',
                'options' => [
                    ['a small stone', false],
                    ['a green leaf', true],
                ],
            ],
            [
                'name' => 'Float or Sink: Which object sinks in water? (a feather / a metal spoon)',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'A metal spoon is heavy and sinks in water.',
                'options' => [
                    ['a feather', false],
                    ['a metal spoon', true],
                ],
            ],
            [
                'name' => 'Punctuation: Add a full stop (.) or question mark (?) at the end: What dishes do you eat during festivals',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"What dishes do you eat during festivals?" asks a question, so it ends with (?).',
                'options' => [
                    ['.', false],
                    ['?', true],
                    [',', false],
                    [':', false],
                ],
            ],

            // Section C — Creative & Functional Writing (2 x 4 = 8)
            [
                'name' => 'Festival Food & Joy (4 Marks): Choose the best four-sentence paragraph about a festival you celebrate and the special food or sweets made at home.',
                'description' => 'Section C — Creative & Functional Writing (4 Marks)',
                'marks' => 4,
                'solution' => 'The paragraph clearly describes the festival, special home-cooked food/sweets, and sharing with others.',
                'options' => [
                    ['We celebrate Makar Sankranti with great joy at home. My mother prepares warm tilgul laddoos and hot khichdi for everyone. We invite our neighbours and share the festive sweets together. Everyone smiles and enjoys the special day.', true],
                    ['My school bag is blue and has two pockets. I keep my ruler and pencils inside it.', false],
                    ['A lion lives in a den. Zebras graze in the zoo. Birds fly high in the sky.', false],
                    ['Red, blue, green, yellow. Pencil, eraser, ruler, book. Sunday, Monday, Tuesday.', false],
                ],
            ],
            [
                'name' => 'Short Paragraph — A Meal I Like (4 Marks): Choose the best 4–5 sentence paragraph about your favourite meal, who cooks it, and why you enjoy it.',
                'description' => 'Section C — Creative & Functional Writing (4 Marks)',
                'marks' => 4,
                'solution' => 'The paragraph clearly describes the foods on the plate, who cooks it, and why it is enjoyed.',
                'options' => [
                    ['My favourite meal is hot dal, steamed rice, and aloo paratha. My grandmother cooks it every Sunday. I also have cool curd and mango pickle on my plate. I enjoy it because it is warm and tasty.', true],
                    ['I bought a red toy train and a spinning top from the craft fair yesterday.', false],
                    ['It rained heavily in the afternoon, so we stayed indoors and played carrom.', false],
                    ['A hen lays eggs and a cow gives us milk. A dog guards our house.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData) {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'The Big Laddoo, Assessment',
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
