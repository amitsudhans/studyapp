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

class Class3Chapter5TalkingToysSeeder extends Seeder
{
    /**
     * Seed the 30-mark (24 questions across Sections A, B, C) CBSE assessment
     * ("Talking Toys, Assessment") under CBSE/NCERT -> Class 3 -> English -> Chapter 5: Talking Toys.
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
            ['name' => 'Chapter 5: Talking Toys', 'subject_id' => $subject->id],
            ['standard_id' => $standard->id, 'syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (5 Marks)\n"
            .'On a sunny Sunday morning, Meera visited a small craft fair in her town with her grandmother. '
            .'One stall had brightly painted wooden dolls, spinning tops, and toy trains arranged on neat shelves. '
            .'Meera picked up a soft cloth elephant with long ears and smiled at its cheerful face. '
            .'Her grandmother bought her a colourful ring stacker and a small wooden flute before they headed home for lunch.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (5 Marks)\n"
            .'At home, Tariq decided to make a finger puppet using a piece of thick cardboard, a pencil, and some crayons. '
            .'First, he traced a round face and drew two big eyes and a wide smile. '
            .'Next, he coloured the face yellow and glued short pieces of brown wool on top to look like curly hair. '
            .'When Tariq moved his fingers behind the cardboard, his new puppet looked as if it were talking to him.';

        $questionsData = [
            // Section A — Passage 1 (5 x 1 = 5)
            [
                'name' => 'Who went with Meera to the craft fair on Sunday morning?',
                'description' => $passage1,
                'marks' => 1,
                'solution' => 'Meera visited the small craft fair with her grandmother.',
                'options' => [
                    ['Her brother Tariq', false],
                    ['Her grandmother', true],
                    ['Her teacher', false],
                    ['Her cousin', false],
                ],
            ],
            [
                'name' => 'Name any two toys kept on the neat shelves at the stall.',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'The stall had brightly painted wooden dolls, spinning tops, and toy trains.',
                'options' => [
                    ['Wooden dolls and spinning tops', true],
                    ['Paper boats and kites', false],
                    ['Footballs and bats', false],
                    ['Marbles and skipping ropes', false],
                ],
            ],
            [
                'name' => 'What did the soft cloth elephant have?',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'The soft cloth elephant had long ears and a cheerful face.',
                'options' => [
                    ['Short wings and a beak', false],
                    ['Long ears and a cheerful face', true],
                    ['Blue wheels and a bell', false],
                    ['A wooden tail and horns', false],
                ],
            ],
            [
                'name' => "Which two things did Meera's grandmother buy for her?",
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'Her grandmother bought her a colourful ring stacker and a small wooden flute.',
                'options' => [
                    ['A toy train and a spinning top', false],
                    ['A colourful ring stacker and a small wooden flute', true],
                    ['A cloth elephant and a doll', false],
                    ['A storybook and crayons', false],
                ],
            ],
            [
                'name' => 'State True or False: Meera and her grandmother stayed at the fair until night.',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'False — they headed home for lunch.',
                'options' => [
                    ['True', false],
                    ['False (they headed home for lunch)', true],
                ],
            ],

            // Section A — Passage 2 (5 x 1 = 5)
            [
                'name' => 'What materials did Tariq use to make his puppet?',
                'description' => $passage2,
                'marks' => 1,
                'solution' => 'Tariq used thick cardboard, a pencil, crayons, and brown wool.',
                'options' => [
                    ['Cloth, needles, and buttons', false],
                    ['Thick cardboard, a pencil, crayons, and brown wool', true],
                    ['Clay, water, and paintbrushes', false],
                    ['Plastic cups and string', false],
                ],
            ],
            [
                'name' => 'What did Tariq draw on the round face?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'Tariq drew two big eyes and a wide smile.',
                'options' => [
                    ['Two big eyes and a wide smile', true],
                    ['Two small ears and a hat', false],
                    ['Stars and flowers', false],
                    ['A crown and glasses', false],
                ],
            ],
            [
                'name' => 'What colour did Tariq use for the face?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'Tariq coloured the face yellow.',
                'options' => [
                    ['Blue', false],
                    ['Green', false],
                    ['Yellow', true],
                    ['Red', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Tariq glued short pieces of brown wool to look like _______ hair.',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'He glued brown wool on top to look like curly hair.',
                'options' => [
                    ['straight', false],
                    ['curly', true],
                    ['silver', false],
                    ['long', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: How did Tariq make it look like the puppet was talking?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'Tariq moved his fingers behind the cardboard.',
                'options' => [
                    ['By painting a big red balloon', false],
                    ['By moving his fingers behind the cardboard', true],
                    ['By putting it inside a toy train', false],
                ],
            ],

            // Section B — Grammar & Vocabulary (12 x 1 = 12)
            [
                'name' => 'Describing Words: Identify the describing word (word that tells us more about the naming word) in: a blue frock',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Blue" describes the colour of the frock.',
                'options' => [
                    ['a', false],
                    ['blue', true],
                    ['frock', false],
                    ['None of these', false],
                ],
            ],
            [
                'name' => 'Describing Words: Identify the describing word in: a pretty doll',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Pretty" describes the doll.',
                'options' => [
                    ['a', false],
                    ['pretty', true],
                    ['doll', false],
                    ['None of these', false],
                ],
            ],
            [
                'name' => 'Describing Words: Identify the describing word in: a happy boy',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Happy" describes the boy.',
                'options' => [
                    ['a', false],
                    ['happy', true],
                    ['boy', false],
                    ['None of these', false],
                ],
            ],
            [
                'name' => 'Describing Words: Fill in the blank with a suitable describing word from (small, cold, yellow): a _______ mango',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Yellow" is the suitable describing word for a ripe mango.',
                'options' => [
                    ['small', false],
                    ['cold', false],
                    ['yellow', true],
                    ['tall', false],
                ],
            ],
            [
                'name' => 'Describing Words: Fill in the blank with a suitable describing word from (small, cold, yellow): a _______ rat',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Small" is the suitable describing word for a rat.',
                'options' => [
                    ['small', true],
                    ['cold', false],
                    ['yellow', false],
                    ['sour', false],
                ],
            ],
            [
                'name' => "Singular to Plural ('-s'): Write the plural of cat by adding '-s'.",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'cat + s = cats.',
                'options' => [
                    ['cats', true],
                    ['cates', false],
                    ['caties', false],
                    ['cat', false],
                ],
            ],
            [
                'name' => "Singular to Plural ('-s'): Write the plural of cup by adding '-s'.",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'cup + s = cups.',
                'options' => [
                    ['cupes', false],
                    ['cups', true],
                    ['cupies', false],
                    ['cup', false],
                ],
            ],
            [
                'name' => "Singular to Plural ('-s'): Write the plural of train by adding '-s'.",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'train + s = trains.',
                'options' => [
                    ['traines', false],
                    ['trains', true],
                    ['trainies', false],
                    ['train', false],
                ],
            ],
            [
                'name' => "Singular to Plural ('-es'): Write the plural of box by adding '-es'.",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'box + es = boxes.',
                'options' => [
                    ['boxs', false],
                    ['boxes', true],
                    ['boxies', false],
                    ['box', false],
                ],
            ],
            [
                'name' => "Singular to Plural ('-es'): Write the plural of bus by adding '-es'.",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'bus + es = buses.',
                'options' => [
                    ['buss', false],
                    ['buses', true],
                    ['busies', false],
                    ['bus', false],
                ],
            ],
            [
                'name' => "Singular to Plural ('-es'): Write the plural of brush by adding '-es'.",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'brush + es = brushes.',
                'options' => [
                    ['brushs', false],
                    ['brushes', true],
                    ['brushies', false],
                    ['brush', false],
                ],
            ],
            [
                'name' => 'Odd One Out (Singular vs. Plural): Which word is plural (more than one)? doll, shop, mangoes, cap',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Mangoes" means more than one mango, while doll, shop, and cap are singular.',
                'options' => [
                    ['doll', false],
                    ['shop', false],
                    ['mangoes', true],
                    ['cap', false],
                ],
            ],

            // Section C — Creative & Functional Writing (2 x 4 = 8)
            [
                'name' => 'Craft Steps / Short Sentences (4 Marks): Choose the best four-sentence sequence describing how to make a puppet step by step.',
                'description' => 'Section C — Creative & Functional Writing (4 Marks)',
                'marks' => 4,
                'solution' => 'The sequence clearly follows the craft steps: taking cardboard, drawing a face, colouring it, and adding wool details.',
                'options' => [
                    ['First, I take a piece of thick cardboard. Next, I draw a round face with two big eyes and a smile. Then, I colour the face brightly with crayons. Finally, I glue wool for hair and move my fingers behind it to play!', true],
                    ['The train arrived at the station on time. Many passengers carried heavy bags. The guard blew his whistle. The train moved away fast.', false],
                    ['Lions live in forests and caves. Zebras eat green grass. Monkeys jump from tree to tree. Birds build nests.', false],
                    ['Apple, banana, cherry, mango. Red, yellow, blue, green. Sunday, Monday, Tuesday, Wednesday.', false],
                ],
            ],
            [
                'name' => 'Short Paragraph — My Favourite Toy (4 Marks): Choose the best 4–5 sentence paragraph about your favourite toy, its look, colour or shape, and why you enjoy playing with it.',
                'description' => 'Section C — Creative & Functional Writing (4 Marks)',
                'marks' => 4,
                'solution' => 'The paragraph clearly describes the toy, its appearance/colour/shape, and why the child enjoys playing with it.',
                'options' => [
                    ['My favourite toy is a soft brown teddy bear. It has round black eyes, a tiny nose, and a red ribbon around its neck. It is very soft and cuddly to hold. I enjoy playing with it every evening because it feels like my best friend.', true],
                    ['I wake up at six in the morning. I brush my teeth and take a bath. Then I wear my school uniform.', false],
                    ['Yesterday we visited our grandparents. We ate idli and sambar for breakfast. In the evening we watered the plants.', false],
                    ['A bus has four wheels. A bicycle has two wheels. An aeroplane flies high in the sky.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData) {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Talking Toys, Assessment',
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
