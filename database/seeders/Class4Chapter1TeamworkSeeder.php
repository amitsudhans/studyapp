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

class Class4Chapter1TeamworkSeeder extends Seeder
{
    /**
     * Seed the 30-mark (24 questions across Sections A, B, C) CBSE assessment
     * ("Teamwork and Unity, Assessment") under CBSE/NCERT -> Class 4 -> English -> Chapter 1: Teamwork and Unity.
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
            ['name' => 'Chapter 1: Teamwork and Unity', 'subject_id' => $subject->id],
            ['standard_id' => $standard->id, 'syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (5 Marks)\n"
            .'During the school sports day, Class 4 formed four relay teams. At first, one team fell behind and felt discouraged. '
            .'Then their captain cheered loudly, and each runner passed the baton smoothly while encouraging the next player. '
            .'Working together with trust and patience, the team caught up and finished with big smiles, whether they came first or second.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (5 Marks)\n"
            .'On Saturday morning, neighbours gathered to clean the small lane near their homes. '
            .'A group of children picked up dry twigs and swept the corners, while elders collected fallen leaves into sacks. '
            .'By noon, the lane looked neat and green, and everyone shared cool water and snacks together.';

        $questionsData = [
            // Section A — Passage 1 (5 x 1 = 5)
            [
                'name' => 'How many relay teams did Class 4 form on sports day?',
                'description' => $passage1,
                'marks' => 1,
                'solution' => 'Class 4 formed four relay teams during the school sports day.',
                'options' => [
                    ['Two relay teams', false],
                    ['Four relay teams', true],
                    ['Six relay teams', false],
                    ['Eight relay teams', false],
                ],
            ],
            [
                'name' => 'How did the team that fell behind at first feel?',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'At first, the team that fell behind felt discouraged.',
                'options' => [
                    ['Discouraged', true],
                    ['Sleepy', false],
                    ['Angry at the crowd', false],
                    ['Hungry', false],
                ],
            ],
            [
                'name' => 'What did the team do to catch up?',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'Their captain cheered, and each runner passed the baton smoothly while encouraging the next player.',
                'options' => [
                    ['They walked off the track', false],
                    ['Their captain cheered and runners passed the baton smoothly with trust', true],
                    ['They asked for extra time', false],
                    ['They changed their shoes', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Each runner passed the baton smoothly while _______ the next player.',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'Each runner passed the baton smoothly while encouraging the next player.',
                'options' => [
                    ['ignoring', false],
                    ['encouraging', true],
                    ['stopping', false],
                    ['pushing', false],
                ],
            ],
            [
                'name' => 'State True or False: The runners stopped trying as soon as they fell behind.',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'False — working together with trust and patience, the team caught up and finished with big smiles.',
                'options' => [
                    ['True', false],
                    ['False (they worked together with trust and patience and caught up)', true],
                ],
            ],

            // Section A — Passage 2 (5 x 1 = 5)
            [
                'name' => 'When did the neighbours gather to clean the lane?',
                'description' => $passage2,
                'marks' => 1,
                'solution' => 'The neighbours gathered on Saturday morning to clean the small lane.',
                'options' => [
                    ['On Sunday night', false],
                    ['On Saturday morning', true],
                    ['On Wednesday afternoon', false],
                    ['On Friday evening', false],
                ],
            ],
            [
                'name' => 'What did the children do during the clean-up?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'A group of children picked up dry twigs and swept the corners.',
                'options' => [
                    ['Picked up dry twigs and swept the corners', true],
                    ['Painted the boundary walls', false],
                    ['Planted tall banyan trees', false],
                    ['Watched television indoors', false],
                ],
            ],
            [
                'name' => 'What did everyone share by noon?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'By noon, everyone shared cool water and snacks together.',
                'options' => [
                    ['Books and pencils', false],
                    ['Cool water and snacks', true],
                    ['Umbrellas and raincoats', false],
                    ['Toys and marbles', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Elders collected fallen leaves into _______.',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'Elders collected fallen leaves into sacks.',
                'options' => [
                    ['buckets', false],
                    ['sacks', true],
                    ['pouches', false],
                    ['tins', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: How did the lane look by noon?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'By noon, the lane looked neat and green.',
                'options' => [
                    ['Neat and green', true],
                    ['Muddy and blocked', false],
                    ['Empty and dark', false],
                ],
            ],

            // Section B — Grammar & Vocabulary (12 x 1 = 12)
            [
                'name' => 'Collective Nouns: Fill in the blank (flock, swarm, bouquet): A _______ of bees buzzed near the garden flowers.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'A group of bees is called a "swarm".',
                'options' => [
                    ['flock', false],
                    ['swarm', true],
                    ['bouquet', false],
                    ['herd', false],
                ],
            ],
            [
                'name' => 'Collective Nouns: Fill in the blank (flock, herd, bunch): The shepherd guided a _______ of sheep across the meadow.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'A group of sheep is called a "flock".',
                'options' => [
                    ['flock', true],
                    ['herd', false],
                    ['bunch', false],
                    ['pack', false],
                ],
            ],
            [
                'name' => 'Collective Nouns: Fill in the blank (grove, pack, bouquet): Rohan gave his mother a fresh _______ of roses.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'A group of flowers arranged together is a "bouquet".',
                'options' => [
                    ['grove', false],
                    ['pack', false],
                    ['bouquet', true],
                    ['flock', false],
                ],
            ],
            [
                'name' => 'Collective Nouns: Fill in the blank (grove, pack, bunch): We rested under the cool shade of a mango _______.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'A group of trees growing together is called a "grove".',
                'options' => [
                    ['grove', true],
                    ['pack', false],
                    ['bunch', false],
                    ['swarm', false],
                ],
            ],
            [
                'name' => 'Prepositions of Place: Fill in the blank: The post office stands _______ the hospital.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Near" shows that the post office is close to the hospital.',
                'options' => [
                    ['near', true],
                    ['into', false],
                    ['above', false],
                    ['among', false],
                ],
            ],
            [
                'name' => "Prepositions of Place: Fill in the blank: The book store is _______ the children's park.",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"In front of" shows the position of the book store relative to the park.',
                'options' => [
                    ['in front of', true],
                    ['into', false],
                    ['under', false],
                    ['through', false],
                ],
            ],
            [
                'name' => 'Prepositions of Place: Fill in the blank: A tall banyan tree grows right _______ the school gate.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Behind" shows the tree is at the back of the school gate.',
                'options' => [
                    ['behind', true],
                    ['into', false],
                    ['upon', false],
                    ['through', false],
                ],
            ],
            [
                'name' => 'Prepositions of Place: Fill in the blank: The car stopped _______ the bakery and the library.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'When something is in the middle of two places ("the bakery and the library"), we use "between".',
                'options' => [
                    ['between', true],
                    ['behind', false],
                    ['under', false],
                    ['into', false],
                ],
            ],
            [
                'name' => "Using 'will' (Future Action): Complete the sentence: Neha is painting the border now; next she _______ colour the centre.",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'We use "will" for an action that happens next in the future.',
                'options' => [
                    ['will', true],
                    ['was', false],
                    ['were', false],
                    ['had', false],
                ],
            ],
            [
                'name' => "Using 'will' (Future Action): Complete the sentence: The students are cleaning the shelf; after that they _______ arrange the books.",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'We use "will" to show what they are going to do next.',
                'options' => [
                    ['will', true],
                    ['was', false],
                    ['is', false],
                    ['did', false],
                ],
            ],
            [
                'name' => 'Word Meaning: What does "unity" mean?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Unity" means standing and working together as one.',
                'options' => [
                    ['standing together as one', true],
                    ['arguing all day', false],
                ],
            ],
            [
                'name' => 'Punctuation: Add a full stop (.) or question mark (?) at the end: How can we help our teammates stay united',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"How can we help our teammates stay united?" is a question, so it ends with (?).',
                'options' => [
                    ['.', false],
                    ['?', true],
                    [',', false],
                    [':', false],
                ],
            ],

            // Section C — Creative & Functional Writing (2 x 4 = 8)
            [
                'name' => 'Short Paragraph — Teamwork at School or Home (4 Marks): Choose the best 4–5 sentence paragraph about a group activity or project and how teamwork helped.',
                'description' => 'Section C — Creative & Functional Writing (4 Marks)',
                'marks' => 4,
                'solution' => 'The paragraph clearly describes a group project, shared roles, and how teamwork led to success.',
                'options' => [
                    ['Last week, our Class 4 group made a big science chart on clean water. Aarav drew neat pictures while Meera coloured them brightly. I wrote the headings and pasted the labels carefully. Working together helped us finish early and win first prize.', true],
                    ['My pencil box is blue and yellow. I keep two pencils and an eraser inside it.', false],
                    ['A train runs on iron tracks. A bus has four wheels. Boats sail on water.', false],
                    ['Monday, Tuesday, Wednesday, Thursday. Apple, banana, orange, mango.', false],
                ],
            ],
            [
                'name' => 'Step-by-Step Instructions (4 Marks): Choose the best four sentences in order explaining how to fold, cut, and decorate a paper craft or greeting card.',
                'description' => 'Section C — Creative & Functional Writing (4 Marks)',
                'marks' => 4,
                'solution' => 'The instructions clearly explain folding, drawing, cutting/pasting, and writing a message in order.',
                'options' => [
                    ['First, fold a thick coloured sheet neatly in half to make a card. Next, draw a pretty flower or star on the front cover. Then, cut out small paper shapes and paste them along the border. Finally, write a warm message inside with a sketch pen.', true],
                    ['Yesterday we visited our uncle farm and saw golden grain stacked near the barn.', false],
                    ['A hen lays eggs and a cow gives us milk. A dog guards our home.', false],
                    ['I wake up early, brush my teeth, and drink a glass of warm milk before school.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData) {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Teamwork and Unity, Assessment',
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
