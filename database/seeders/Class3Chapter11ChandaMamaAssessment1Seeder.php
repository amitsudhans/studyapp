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

class Class3Chapter11ChandaMamaAssessment1Seeder extends Seeder
{
    /**
     * Seed the 30-mark (24 questions across Sections A, B, C) CBSE assessment
     * ("Chanda Mama Counts the Stars, Assessment-1") under CBSE/NCERT -> Class 3 -> English -> Chapter 11: Chanda Mama Counts the Stars.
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
            ['name' => 'Chapter 11: Chanda Mama Counts the Stars', 'subject_id' => $subject->id],
            ['standard_id' => $standard->id, 'syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (5 Marks)\n"
            .'Meera liked watching the evening sky from her balcony. Some nights the moon looked like a bright golden circle, and on other nights it looked thin and curved. '
            .'She tried counting the tiny stars in one corner of the sky, soon lost count, and smiled instead as they twinkled above the quiet rooftops.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (5 Marks)\n"
            .'At night, a small cat rested on a low wall while children stood near the garden gate looking up. '
            .'One boy said, "The stars are shining there above the trees!" '
            .'His friend held a coloured star cut-out right here near his chest and said, "Let us hang this by the window."';

        $questionsData = [
            // Section A — Passage 1 (5 x 1 = 5)
            [
                'name' => 'Where did Meera like watching the evening sky from?',
                'description' => $passage1,
                'marks' => 1,
                'solution' => 'Meera liked watching the evening sky from her balcony.',
                'options' => [
                    ['From her balcony', true],
                    ['From the school bus', false],
                    ['From inside a cupboard', false],
                    ['From the library', false],
                ],
            ],
            [
                'name' => 'How did the moon look on some nights?',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'Some nights the moon looked like a bright golden circle.',
                'options' => [
                    ['Like a blue square', false],
                    ['Like a bright golden circle', true],
                    ['Like a green leaf', false],
                    ['Like a wooden stick', false],
                ],
            ],
            [
                'name' => 'What happened when Meera tried counting the tiny stars?',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'She soon lost count and smiled instead.',
                'options' => [
                    ['She counted all of them in a minute', false],
                    ['She soon lost count and smiled instead', true],
                    ['She went back inside crying', false],
                    ['She wrote them on a blackboard', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: She smiled instead as they twinkled above the quiet _______.',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'They twinkled above the quiet rooftops.',
                'options' => [
                    ['rooftops', true],
                    ['classrooms', false],
                    ['markets', false],
                    ['stations', false],
                ],
            ],
            [
                'name' => 'State True or False: Meera counted every single star in the entire sky without stopping.',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'False — she tried counting the tiny stars in one corner and soon lost count.',
                'options' => [
                    ['True', false],
                    ['False (she soon lost count)', true],
                ],
            ],

            // Section A — Passage 2 (5 x 1 = 5)
            [
                'name' => 'Where did the small cat rest at night?',
                'description' => $passage2,
                'marks' => 1,
                'solution' => 'The small cat rested on a low wall at night.',
                'options' => [
                    ['On a low wall', true],
                    ['Inside a school bag', false],
                    ['On a classroom desk', false],
                    ['Under a bus', false],
                ],
            ],
            [
                'name' => 'Where were the children standing?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'The children stood near the garden gate looking up.',
                'options' => [
                    ['Near the garden gate', true],
                    ['Inside the kitchen', false],
                    ['At the railway station', false],
                    ['On a wooden bridge', false],
                ],
            ],
            [
                'name' => "What did the boy's friend hold near his chest?",
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'He held a coloured star cut-out right here near his chest.',
                'options' => [
                    ['A wooden spinning top', false],
                    ['A coloured star cut-out', true],
                    ['A glass of milk', false],
                    ['A blue umbrella', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: "Let us hang this by the _______."',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'He said, "Let us hang this by the window."',
                'options' => [
                    ['window', true],
                    ['kitchen', false],
                    ['pond', false],
                    ['road', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: What did the boy say was shining above the trees?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'The boy said, "The stars are shining there above the trees!"',
                'options' => [
                    ['The stars', true],
                    ['A school bus', false],
                    ['A wooden spoon', false],
                ],
            ],

            // Section B — Grammar & Vocabulary (12 x 1 = 12)
            [
                'name' => "Using 'here' or 'there': Fill in the blank: Come _______ and sit beside me.",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Come here" asks someone to come close to the speaker.',
                'options' => [
                    ['here', true],
                    ['there', false],
                ],
            ],
            [
                'name' => "Using 'here' or 'there': Fill in the blank: The moon is shining _______ in the dark sky.",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'The moon is far away in the sky, so we use "there".',
                'options' => [
                    ['here', false],
                    ['there', true],
                ],
            ],
            [
                'name' => "Using 'here' or 'there': Fill in the blank: I have my eraser _______ in my pouch.",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Something right with the speaker ("my pouch") uses "here".',
                'options' => [
                    ['here', true],
                    ['there', false],
                ],
            ],
            [
                'name' => "Using 'here' or 'there': Fill in the blank: Look _______ at the tall tree near the gate.",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Pointing toward something at a distance uses "there".',
                'options' => [
                    ['here', false],
                    ['there', true],
                ],
            ],
            [
                'name' => 'Can Be Counted Easily vs. Too Many to Be Counted: Children in a classroom — which group does it belong to?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Children in a classroom can be counted easily.',
                'options' => [
                    ['Can be counted easily', true],
                    ['Too many to be counted', false],
                ],
            ],
            [
                'name' => 'Can Be Counted Easily vs. Too Many to Be Counted: Flowers in a large garden — which group does it belong to?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Flowers in a large garden are too many to be counted easily.',
                'options' => [
                    ['Can be counted easily', false],
                    ['Too many to be counted', true],
                ],
            ],
            [
                'name' => 'Can Be Counted Easily vs. Too Many to Be Counted: Pages in your English notebook — which group does it belong to?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Pages in an English notebook can be counted easily.',
                'options' => [
                    ['Can be counted easily', true],
                    ['Too many to be counted', false],
                ],
            ],
            [
                'name' => 'Can Be Counted Easily vs. Too Many to Be Counted: Children in a big city — which group does it belong to?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Children in a big city are too many to be counted.',
                'options' => [
                    ['Can be counted easily', false],
                    ['Too many to be counted', true],
                ],
            ],
            [
                'name' => 'Night Sky Words: Which two things are found in the night sky?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'The moon and stars are found in the night sky.',
                'options' => [
                    ['Moon and stars', true],
                    ['Chairs and tables', false],
                    ['Apples and mangoes', false],
                    ['Buses and trains', false],
                ],
            ],
            [
                'name' => 'Word Meaning: What do we call the curved shape of a thin moon?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'The curved shape of a thin moon is called a crescent.',
                'options' => [
                    ['Crescent', true],
                    ['Square', false],
                    ['Rectangle', false],
                    ['Cube', false],
                ],
            ],
            [
                'name' => 'Complete the Line: Fill in the blank in a child\'s speech: "Let us _______ a picture of the bright moon."',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Let us draw (or click/take) a picture of the bright moon."',
                'options' => [
                    ['draw', true],
                    ['bark', false],
                    ['boil', false],
                    ['sleep', false],
                ],
            ],
            [
                'name' => 'Punctuation: Add a full stop (.) or question mark (?) at the end: The moon looks round tonight',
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
                'name' => 'Short Conversation (4 Marks): Choose the best four short lines of dialogue between friends talking about the night sky or taking a photo of the moon.',
                'description' => 'Section C — Creative & Functional Writing (4 Marks)',
                'marks' => 4,
                'solution' => 'The dialogue shows two friends speaking naturally about the night sky and taking a photo of the moon.',
                'options' => [
                    ['Meera: Look at the bright round moon tonight! Kabir: Yes, it looks like a glowing golden coin. Meera: Let us take a photo of the moon from our balcony. Kabir: Great idea, and let us count the stars too!', true],
                    ['Rohan: Where did you put my eraser? Tara: It is inside your pencil pouch.', false],
                    ['Teacher: Please open your English notebook. Students: Yes, ma am, we are ready.', false],
                    ['Farmer: I grew mangoes and guavas this summer. Friend: They look fresh and sweet.', false],
                ],
            ],
            [
                'name' => 'Craft Steps — Making a Sky Hanging / Wind Chime (4 Marks): Choose the best four-sentence sequence showing how to cut star or moon shapes and tie them with thread.',
                'description' => 'Section C — Creative & Functional Writing (4 Marks)',
                'marks' => 4,
                'solution' => 'The sequence clearly describes drawing, cutting, colouring, and tying star and moon shapes with thread.',
                'options' => [
                    ['First, draw a crescent moon and bright star shapes on thick paper. Next, cut out the shapes carefully and colour them yellow and silver. Then, tie each shape with a piece of thread. Finally, hang them near your window to make a sky wind chime!', true],
                    ['Yesterday it rained heavily in the afternoon, so we stayed indoors and played ludo.', false],
                    ['A hen lays eggs and a cow gives us milk. A dog guards our home.', false],
                    ['Monday, Tuesday, Wednesday, Thursday. Apple, banana, orange, mango.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData) {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Chanda Mama Counts the Stars, Assessment-1',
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
