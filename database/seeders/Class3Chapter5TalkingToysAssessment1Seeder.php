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

class Class3Chapter5TalkingToysAssessment1Seeder extends Seeder
{
    /**
     * Seed the 30-mark (24 questions across Sections A, B, C) CBSE assessment
     * ("Talking Toys, Assessment-1") under CBSE/NCERT -> Class 3 -> English -> Chapter 5: Talking Toys.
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
            .'On a bright holiday morning, Arjun went with his mother to a small toy stall near the bus stand. '
            .'The stall had colourful wooden dolls, bright spinning tops, and soft cloth animals arranged neatly on racks. '
            .'Arjun pointed to a red toy train and asked his mother to buy it. '
            .'His mother smiled, paid the shopkeeper, and placed the train box inside her bag. Arjun happily carried his new toy all the way home.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (5 Marks)\n"
            .'During art class, Sana and Kabir made simple puppets using old cardboard pieces, sketch pens, and woollen thread. '
            .'Sana cut a round face from cardboard, painted it yellow, and glued black wool for hair. '
            .'Kabir drew a cheerful face on a flat stick puppet and coloured the cap blue. '
            .'After finishing their work, they held up their puppets and made them talk to each other.';

        $questionsData = [
            // Section A — Passage 1 (5 x 1 = 5)
            [
                'name' => 'Who went with Arjun to the toy stall on a holiday morning?',
                'description' => $passage1,
                'marks' => 1,
                'solution' => 'Arjun went with his mother to the small toy stall.',
                'options' => [
                    ['His grandfather', false],
                    ['His mother', true],
                    ['His sister Sana', false],
                    ['His teacher', false],
                ],
            ],
            [
                'name' => 'Name any two types of toys kept on the racks at the stall.',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'The racks had colourful wooden dolls, bright spinning tops, and soft cloth animals.',
                'options' => [
                    ['Wooden dolls and spinning tops', true],
                    ['Paper boats and kites', false],
                    ['Cricket bats and balls', false],
                    ['Ludo boards and dice', false],
                ],
            ],
            [
                'name' => 'Which toy did Arjun point to and ask for?',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'Arjun pointed to a red toy train and asked his mother to buy it.',
                'options' => [
                    ['A wooden doll', false],
                    ['A spinning top', false],
                    ['A red toy train', true],
                    ['A soft cloth elephant', false],
                ],
            ],
            [
                'name' => "Where did Arjun's mother place the train box after paying?",
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'She placed the train box inside her bag.',
                'options' => [
                    ['On the rack', false],
                    ['Inside her bag', true],
                    ['At the bus stand', false],
                    ['In a cardboard box on the road', false],
                ],
            ],
            [
                'name' => 'State True or False: Arjun was unhappy when he carried his new toy home.',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'False — Arjun happily carried his new toy all the way home.',
                'options' => [
                    ['True', false],
                    ['False (he happily carried his new toy home)', true],
                ],
            ],

            // Section A — Passage 2 (5 x 1 = 5)
            [
                'name' => 'Which materials did Sana and Kabir use to make their puppets?',
                'description' => $passage2,
                'marks' => 1,
                'solution' => 'They used old cardboard pieces, sketch pens, and woollen thread.',
                'options' => [
                    ['Clay, water, and paintbrushes', false],
                    ['Old cardboard pieces, sketch pens, and woollen thread', true],
                    ['Plastic cups and tape', false],
                    ['Wooden sticks and glass beads', false],
                ],
            ],
            [
                'name' => 'What colour did Sana paint her round cardboard face?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'Sana painted her round cardboard face yellow.',
                'options' => [
                    ['Blue', false],
                    ['Red', false],
                    ['Yellow', true],
                    ['Green', false],
                ],
            ],
            [
                'name' => 'What colour did Kabir use for the cap on his puppet?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'Kabir coloured the cap blue.',
                'options' => [
                    ['Blue', true],
                    ['Yellow', false],
                    ['Black', false],
                    ['Orange', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Sana glued black wool for _______.',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'Sana glued black wool for hair.',
                'options' => [
                    ['eyes', false],
                    ['hair', true],
                    ['shoes', false],
                    ['a cap', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: What did Sana and Kabir do after finishing their puppets?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'They held up their puppets and made them talk to each other.',
                'options' => [
                    ['They put them inside a school bag and slept', false],
                    ['They held them up and made them talk to each other', true],
                    ['They threw them into the garden', false],
                ],
            ],

            // Section B — Grammar & Vocabulary (12 x 1 = 12)
            [
                'name' => 'Describing Words: Identify the describing word (word that tells us more about the naming word) in: a pretty doll',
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
                'name' => 'Describing Words: Identify the describing word in: a blue frock',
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
                'name' => 'Describing Words: Fill in the blank with a suitable describing word from (cold, brown, clean): _______ water',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Cold" is the suitable describing word for water.',
                'options' => [
                    ['cold', true],
                    ['brown', false],
                    ['wooden', false],
                    ['loud', false],
                ],
            ],
            [
                'name' => 'Describing Words: Fill in the blank with a suitable describing word from (cold, brown, clean): _______ kurta',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Clean" is the suitable describing word for a kurta.',
                'options' => [
                    ['cold', false],
                    ['clean', true],
                    ['sour', false],
                    ['round', false],
                ],
            ],
            [
                'name' => "Singular to Plural ('-s'): Write the plural of doll by adding '-s'.",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'doll + s = dolls.',
                'options' => [
                    ['dolls', true],
                    ['dolles', false],
                    ['dollies', false],
                    ['doll', false],
                ],
            ],
            [
                'name' => "Singular to Plural ('-s'): Write the plural of shop by adding '-s'.",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'shop + s = shops.',
                'options' => [
                    ['shopes', false],
                    ['shops', true],
                    ['shopies', false],
                    ['shop', false],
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
                'name' => "Singular to Plural ('-es'): Write the plural of class by adding '-es'.",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'class + es = classes.',
                'options' => [
                    ['classs', false],
                    ['classes', true],
                    ['classies', false],
                    ['class', false],
                ],
            ],
            [
                'name' => "Singular to Plural ('-es'): Write the plural of pouch by adding '-es'.",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'pouch + es = pouches.',
                'options' => [
                    ['pouchs', false],
                    ['pouches', true],
                    ['pouchies', false],
                    ['pouch', false],
                ],
            ],
            [
                'name' => "Singular to Plural ('-es'): Write the plural of mango by adding '-es'.",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'mango + es = mangoes.',
                'options' => [
                    ['mangos', false],
                    ['mangoes', true],
                    ['mangoies', false],
                    ['mango', false],
                ],
            ],
            [
                'name' => 'Odd One Out (Singular vs. Plural): Which word is plural (more than one)? train, cup, boxes, toy',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Boxes" means more than one box, while train, cup, and toy are singular.',
                'options' => [
                    ['train', false],
                    ['cup', false],
                    ['boxes', true],
                    ['toy', false],
                ],
            ],

            // Section C — Creative & Functional Writing (2 x 4 = 8)
            [
                'name' => 'Steps in Order (4 Marks): Choose the best four-sentence sequence showing how to make a simple puppet or draw a picture step by step.',
                'description' => 'Section C — Creative & Functional Writing (4 Marks)',
                'marks' => 4,
                'solution' => 'The sequence clearly follows the craft steps: taking cardboard, drawing, colouring, and adding wool details.',
                'options' => [
                    ['First, I take a clean piece of cardboard. Next, I draw a cheerful face on it with a pencil. Then, I colour the face and cap with bright sketch pens. Finally, I glue wool for hair and make my puppet talk!', true],
                    ['The bus arrived at the school gate. All the students got down quietly. We walked into our classroom. The bell rang for morning assembly.', false],
                    ['Zebras live in the zoo. Ducks swim in the pond. Birds build nests in trees. Lions roar in the forest.', false],
                    ['Red, blue, green, yellow. Apple, banana, mango, grapes. Sunday, Monday, Tuesday.', false],
                ],
            ],
            [
                'name' => 'Short Paragraph — A Toy I Like (4 Marks): Choose the best 4–5 sentence paragraph about a toy you like, what colour it is, and how you play with it.',
                'description' => 'Section C — Creative & Functional Writing (4 Marks)',
                'marks' => 4,
                'solution' => 'The paragraph clearly describes the toy, its colour, and how the child plays with it.',
                'options' => [
                    ['A toy I really like is my bright red toy train. It has four shiny black wheels and three small coaches. I push it along the floor and make train sounds while playing with my friends. Playing with my toy train makes me very happy.', true],
                    ['I brush my teeth every morning. Then I eat my breakfast and pack my bag. I go to school by bus.', false],
                    ['Yesterday it rained heavily in the afternoon. Grandfather told us funny stories. We drank hot milk.', false],
                    ['A cow eats grass and gives us milk. A hen lays eggs. A dog guards our home.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData) {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Talking Toys, Assessment-1',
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
