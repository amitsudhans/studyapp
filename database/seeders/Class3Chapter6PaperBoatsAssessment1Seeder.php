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

class Class3Chapter6PaperBoatsAssessment1Seeder extends Seeder
{
    /**
     * Seed the 30-mark (24 questions across Sections A, B, C) CBSE assessment
     * ("Paper Boats, Assessment-1") under CBSE/NCERT -> Class 3 -> English -> Chapter 6: Paper Boats.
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
            ['name' => 'Chapter 6: Paper Boats', 'subject_id' => $subject->id],
            ['standard_id' => $standard->id, 'syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (5 Marks)\n"
            .'After school, Ananya walked to the quiet canal near her home carrying a small notebook with colourful pages. '
            .'She tore out two sheets—one pink and one green—and folded them into neat paper boats. '
            .'When she placed them gently on the water, they floated slowly past the stone steps. '
            .'A little boy standing on the bank watched her boats and asked if he could try making one too. '
            .'Ananya smiled, handed him a green sheet, and showed him how to fold it step by step. '
            .'Soon, both children laughed as their boats sailed down the canal together.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (5 Marks)\n"
            .'On a sunny afternoon, Kabir was walking home along the garden path when he noticed a tiny beetle stuck in a shallow puddle near a big stone. '
            .'Kabir stopped, picked up a dry twig, and held it near the puddle so the beetle could climb onto it. '
            .'He carefully set the twig on the soft grass beside a flowerbed. '
            .'The beetle crawled away safely, and Kabir walked home feeling happy that he had helped a little insect.';

        $questionsData = [
            // Section A — Passage 1 (5 x 1 = 5)
            [
                'name' => 'Where did Ananya walk after school?',
                'description' => $passage1,
                'marks' => 1,
                'solution' => 'Ananya walked to the quiet canal near her home after school.',
                'options' => [
                    ['To the school library', false],
                    ['To the quiet canal near her home', true],
                    ['To the vegetable market', false],
                    ['To the bus stand', false],
                ],
            ],
            [
                'name' => 'Which two colours of paper did Ananya fold into boats?',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'She tore out one pink and one green sheet.',
                'options' => [
                    ['Blue and yellow', false],
                    ['Pink and green', true],
                    ['Red and orange', false],
                    ['Purple and black', false],
                ],
            ],
            [
                'name' => 'How did Ananya help the little boy on the bank?',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'Ananya handed him a green sheet and showed him how to fold it step by step.',
                'options' => [
                    ['She gave him a toy car', false],
                    ['She handed him a green sheet and showed him how to fold it step by step', true],
                    ['She asked him to go inside', false],
                    ['She drew a rangoli for him', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Both children laughed as their boats _______ down the canal together.',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'Both children laughed as their boats sailed down the canal together.',
                'options' => [
                    ['sank', false],
                    ['sailed', true],
                    ['barked', false],
                    ['slept', false],
                ],
            ],
            [
                'name' => 'State True or False: Ananya told the boy he could not make a paper boat.',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'False — she smiled, handed him a green sheet, and showed him how to fold it.',
                'options' => [
                    ['True', false],
                    ['False (she smiled and showed him how to fold one)', true],
                ],
            ],

            // Section A — Passage 2 (5 x 1 = 5)
            [
                'name' => 'Where did Kabir notice the tiny beetle?',
                'description' => $passage2,
                'marks' => 1,
                'solution' => 'Kabir noticed the tiny beetle stuck in a shallow puddle near a big stone.',
                'options' => [
                    ['On a wooden bench', false],
                    ['In a shallow puddle near a big stone', true],
                    ['Inside his school bag', false],
                    ['On a classroom desk', false],
                ],
            ],
            [
                'name' => 'What did Kabir use to help the beetle get out of the puddle?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'Kabir picked up a dry twig so the beetle could climb onto it.',
                'options' => [
                    ['A paper boat', false],
                    ['A dry twig', true],
                    ['A plastic cup', false],
                    ['A wooden ruler', false],
                ],
            ],
            [
                'name' => 'Where did Kabir place the twig?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'Kabir carefully set the twig on the soft grass beside a flowerbed.',
                'options' => [
                    ['Back in the puddle', false],
                    ['On the soft grass beside a flowerbed', true],
                    ['Inside his pocket', false],
                    ['On the stone steps', false],
                ],
            ],
            [
                'name' => 'How did Kabir feel as he walked home?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'Kabir walked home feeling happy that he had helped a little insect.',
                'options' => [
                    ['Sad and tired', false],
                    ['Happy that he had helped a little insect', true],
                    ['Angry and scared', false],
                    ['Bored and sleepy', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: Why did Kabir stop near the puddle?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'Kabir stopped to help a tiny beetle out of the water.',
                'options' => [
                    ['To pick up a toy car', false],
                    ['To help a tiny beetle out of the water', true],
                    ['To draw a rangoli', false],
                ],
            ],

            // Section B — Grammar & Vocabulary (12 x 1 = 12)
            [
                'name' => "Pronouns ('he' / 'she'): Fill in the blank: Nisha folded a yellow paper boat. _______ set it gently on the water.",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Nisha is a girl, so we use "She".',
                'options' => [
                    ['He', false],
                    ['She', true],
                    ['It', false],
                    ['They', false],
                ],
            ],
            [
                'name' => "Pronouns ('he' / 'she'): Fill in the blank: Rohan saw a small ant near the stream. _______ helped it onto a leaf.",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Rohan is a boy, so we use "He".',
                'options' => [
                    ['He', true],
                    ['She', false],
                    ['It', false],
                    ['We', false],
                ],
            ],
            [
                'name' => "Pronouns ('he' / 'she'): Fill in the blank: Meera likes drawing rangolis. _______ fills them with bright colours.",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Meera is a girl, so we use "She".',
                'options' => [
                    ['He', false],
                    ['She', true],
                    ['It', false],
                    ['They', false],
                ],
            ],
            [
                'name' => "Pronouns ('he' / 'she'): Fill in the blank: Siddharth has a red top. _______ spins it every evening.",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Siddharth is a boy, so we use "He".',
                'options' => [
                    ['He', true],
                    ['She', false],
                    ['It', false],
                    ['We', false],
                ],
            ],
            [
                'name' => 'Prepositions (in / on / under): Fill in the blank: The water bottle is _______ the table.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'A water bottle rests on top of a table, so we use "on".',
                'options' => [
                    ['in', false],
                    ['on', true],
                    ['under', false],
                    ['between', false],
                ],
            ],
            [
                'name' => 'Prepositions (in / on / under): Fill in the blank: The toy car is _______ the bench.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'A toy car placed beneath a bench uses "under".',
                'options' => [
                    ['in', false],
                    ['under', true],
                    ['into', false],
                    ['between', false],
                ],
            ],
            [
                'name' => 'Prepositions (in / on / under): Fill in the blank: The crayons are _______ the box.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Crayons kept inside a box use "in".',
                'options' => [
                    ['in', true],
                    ['on', false],
                    ['under', false],
                    ['above', false],
                ],
            ],
            [
                'name' => 'Prepositions (in / on / under): Fill in the blank: The cap is _______ the bed.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'A cap placed on top of a bed uses "on".',
                'options' => [
                    ['in', false],
                    ['on', true],
                    ['into', false],
                    ['between', false],
                ],
            ],
            [
                'name' => 'Prepositions (in / on / under): Fill in the blank: The notebooks are _______ the shelf.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Notebooks placed on a shelf use "on".',
                'options' => [
                    ['in', false],
                    ['on', true],
                    ['under', false],
                    ['into', false],
                ],
            ],
            [
                'name' => 'Odd One Out: Which word is not a pronoun? he, she, bridge, they',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Bridge" is a naming word (noun), while he, she, and they are pronouns.',
                'options' => [
                    ['he', false],
                    ['she', false],
                    ['bridge', true],
                    ['they', false],
                ],
            ],
            [
                'name' => 'Verb Choice: Choose the right word: The boats _______ down the stream. (sailed / roared)',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Paper boats "sailed" down the stream.',
                'options' => [
                    ['sailed', true],
                    ['roared', false],
                    ['barked', false],
                    ['climbed', false],
                ],
            ],
            [
                'name' => 'Punctuation: Add a full stop (.) or question mark (?) at the end: Will you teach me how to fold a paper boat',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Will you teach me how to fold a paper boat?" is a question, so it ends with (?).',
                'options' => [
                    ['.', false],
                    ['?', true],
                    [',', false],
                    [':', false],
                ],
            ],

            // Section C — Creative & Functional Writing (2 x 4 = 8)
            [
                'name' => 'Describing a Playground / Picture (4 Marks): Choose the best four-sentence description about children playing in a park (using clues: park, swing, slide, happy).',
                'description' => 'Section C — Creative & Functional Writing (4 Marks)',
                'marks' => 4,
                'solution' => 'The paragraph uses all four clues (park, swing, slide, happy) in clear, simple sentences.',
                'options' => [
                    ['Many children come to the park in the evening. Two girls are sitting on the swing and laughing. A boy is sliding down the tall slide. Everyone feels very happy playing together.', true],
                    ['My pencil box is blue and yellow. I keep two pencils and a ruler inside. My teacher checks my notebook.', false],
                    ['Yesterday we went to the market with our mother. We bought fresh mangoes, bananas, and apples.', false],
                    ['Zebras live in the zoo. Lions roar in the forest. Six sparrows sit on a sack.', false],
                ],
            ],
            [
                'name' => 'Short Paragraph — Kindness & Sharing (4 Marks): Choose the best 4–5 sentence paragraph about sharing something with a friend or helping someone.',
                'description' => 'Section C — Creative & Functional Writing (4 Marks)',
                'marks' => 4,
                'solution' => 'The paragraph clearly describes sharing crayons with a friend in class.',
                'options' => [
                    ['Last week, my friend Riya forgot to bring her crayons to art class. I shared my box of crayons with her so she could colour her drawing. Together we drew a bright rainbow and green trees. Riya thanked me with a big smile, and I felt very glad to share.', true],
                    ['I wake up early in the morning. I brush my teeth, take a bath, and wear my school uniform.', false],
                    ['A bus has four wheels and a steering wheel. Trains run on tracks. Boats sail on water.', false],
                    ['On Sunday we ate idli and sambar for breakfast and drank a glass of milk.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData) {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Paper Boats, Assessment-1',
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
