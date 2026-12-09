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

class Class3ColoursAssessment1Seeder extends Seeder
{
    /**
     * Seed the 20-question (4 Reading Passages × 5 Questions) CBSE assessment
     * ("Colours, Assessment-1") for Class 3 English Unit 1 / Chapter 1: Colours.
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
            ['name' => 'Chapter 1: Colours', 'subject_id' => $subject->id],
            ['standard_id' => $standard->id, 'syllabus_id' => $syllabus->id]
        );

        $passage1 = "PASSAGE 1 – SHARING CRAYONS (5 Marks)\nRead the passage carefully and answer the questions. (5 × 1 = 5)\n\n"
            .'Meera and Aarav sit together in their art class. Meera has red, yellow and blue crayons, while Aarav has green, orange and purple crayons. '
            .'Meera wants to draw green leaves for her flower, and Aarav needs yellow for the bright sun. They happily share their crayons with each other. '
            .'Together, they draw a colourful rainbow above a garden of flowers. Sharing their colours makes their picture bright and makes both friends smile.';

        $passage2 = "PASSAGE 2 – FUN WITH FRIENDS (Pages 1–3) (5 Marks)\nRead the passage carefully and answer the questions. (5 × 1 = 5)\n\n"
            .'One morning, a yellow duck invited her friend, the hen, to go to the village fair. The hen happily agreed and brought her little chicks along, '
            .'while the duck called her ducklings. Soon, they reached a wide stream of water. The hen was worried because she could not swim. '
            .'The clever duck had a plan! She carried the hen on her back, and each duckling carried a chick across the stream safely.';

        $passage3 = "PASSAGE 3 – THE COLOURS POEM (Pages 4–6) (5 Marks)\nRead the passage carefully and answer the questions. (5 × 1 = 5)\n\n"
            .'In the poem "Colours", two children are talking about their crayons. One child has red, yellow and blue crayons, and the other child has green, purple and black crayons. '
            .'The first child needs the red crayon, and the friend needs the black crayon. They decide to share their crayons so that both of them have a full pack! '
            .'With all the colours, they can draw green grass, purple grapes, and a bright red rose.';

        $passage4 = "PASSAGE 4 – ALPHABET & FRIEND-WORDS (Pages 8–14) (5 Marks)\nRead the passage carefully and answer the questions. (5 × 1 = 5)\n\n"
            .'It is a busy day in the neighbourhood. Anu eats a sweet red apple while Basu plays with his bat and ball. '
            .'Radha rolls a long red ribbon, and Usha opens her blue umbrella when it begins to rain. Outside, six little sparrows sit quietly on a sack, '
            .'and zebras graze happily in the zoo. When the rain stops, a bright rainbow appears in the sky!';

        $questionsData = [
            // Passage 1 (5 Questions)
            [
                'name' => 'Where are Meera and Aarav sitting together?',
                'description' => $passage1,
                'solution' => 'The passage says Meera and Aarav sit together in their art class.',
                'options' => [
                    ['In the playground', false],
                    ['In their art class', true],
                    ['At the bus stop', false],
                    ['In the kitchen', false],
                ],
            ],
            [
                'name' => 'Which crayons does Meera have?',
                'description' => 'Passage 1 — Based on "Sharing Crayons"',
                'solution' => 'Meera has red, yellow and blue crayons.',
                'options' => [
                    ['Green, orange and purple', false],
                    ['Black, white and brown', false],
                    ['Red, yellow and blue', true],
                    ['Pink, grey and silver', false],
                ],
            ],
            [
                'name' => 'Why does Meera want a green crayon?',
                'description' => 'Passage 1 — Based on "Sharing Crayons"',
                'solution' => 'Meera wants a green crayon to draw green leaves for her flower.',
                'options' => [
                    ['To colour the sun', false],
                    ['To draw green leaves for her flower', true],
                    ['To paint the sky', false],
                    ['To colour a house', false],
                ],
            ],
            [
                'name' => 'What does Aarav need the yellow crayon for?',
                'description' => 'Passage 1 — Based on "Sharing Crayons"',
                'solution' => 'Aarav needs yellow for the bright sun.',
                'options' => [
                    ['For the bright sun', true],
                    ['For the green grass', false],
                    ['For the purple grapes', false],
                    ['For the blue river', false],
                ],
            ],
            [
                'name' => 'What do Meera and Aarav draw together?',
                'description' => 'Passage 1 — Based on "Sharing Crayons"',
                'solution' => 'Together, they draw a colourful rainbow above a garden of flowers.',
                'options' => [
                    ['A big ship on the sea', false],
                    ['A colourful rainbow above a garden of flowers', true],
                    ['A tall building in a city', false],
                    ['A train on a bridge', false],
                ],
            ],

            // Passage 2 (5 Questions — Fun with Friends)
            [
                'name' => 'Where did the duck invite the hen to go?',
                'description' => $passage2,
                'solution' => 'The duck invited the hen to go to the village fair.',
                'options' => [
                    ['To the city market', false],
                    ['To the village fair', true],
                    ['To the school garden', false],
                    ['To the forest', false],
                ],
            ],
            [
                'name' => 'Who did the hen bring along with her?',
                'description' => 'Passage 2 — Based on "Fun with Friends"',
                'solution' => 'The hen brought her little chicks along.',
                'options' => [
                    ['Her kittens', false],
                    ['Her puppies', false],
                    ['Her little chicks', true],
                    ['Her calves', false],
                ],
            ],
            [
                'name' => 'Why was the hen worried at the stream?',
                'description' => 'Passage 2 — Based on "Fun with Friends"',
                'solution' => 'The hen was worried because she could not swim.',
                'options' => [
                    ['Because she lost her shoes', false],
                    ['Because she could not swim', true],
                    ['Because it was night time', false],
                    ['Because the fair was closed', false],
                ],
            ],
            [
                'name' => 'How did the chicks cross the stream safely?',
                'description' => 'Passage 2 — Based on "Fun with Friends"',
                'solution' => 'Each duckling carried a chick across the stream on its back.',
                'options' => [
                    ['They flew over the trees', false],
                    ['They walked over a bridge', false],
                    ['Each duckling carried a chick across', true],
                    ['They stayed behind on the bank', false],
                ],
            ],
            [
                'name' => 'What is the young one of a duck called?',
                'description' => 'Passage 2 — Based on "Fun with Friends"',
                'solution' => 'The young one of a duck is called a duckling.',
                'options' => [
                    ['Chick', false],
                    ['Duckling', true],
                    ['Kitten', false],
                    ['Calf', false],
                ],
            ],

            // Passage 3 (5 Questions — The Colours Poem)
            [
                'name' => 'How many children are talking in the poem "Colours"?',
                'description' => $passage3,
                'solution' => 'Two children are talking about sharing their crayons in the poem.',
                'options' => [
                    ['One', false],
                    ['Two', true],
                    ['Three', false],
                    ['Four', false],
                ],
            ],
            [
                'name' => 'Which three colours does the first child have?',
                'description' => 'Passage 3 — Based on "The Colours Poem"',
                'solution' => 'The first child has red, yellow and blue crayons.',
                'options' => [
                    ['Green, purple and black', false],
                    ['Red, yellow and blue', true],
                    ['Orange, pink and white', false],
                    ['Brown, grey and black', false],
                ],
            ],
            [
                'name' => 'Which crayon does the friend need?',
                'description' => 'Passage 3 — Based on "The Colours Poem"',
                'solution' => 'The first child needs the red crayon, and the friend needs the black crayon.',
                'options' => [
                    ['Yellow', false],
                    ['Green', false],
                    ['Black', true],
                    ['Purple', false],
                ],
            ],
            [
                'name' => 'How do both children get a full pack of crayons?',
                'description' => 'Passage 3 — Based on "The Colours Poem"',
                'solution' => 'By sharing their crayons with each other, both children have a full pack.',
                'options' => [
                    ['By buying a new box', false],
                    ['By sharing their crayons', true],
                    ['By borrowing from the teacher', false],
                    ['By keeping them hidden', false],
                ],
            ],
            [
                'name' => 'Which word begins with the same "gr" sound as "green" and "grass"?',
                'description' => 'Passage 3 — Based on "The Colours Poem"',
                'solution' => '"Grapes" begins with the "gr" blend just like "green" and "grass".',
                'options' => [
                    ['Crayon', false],
                    ['Grapes', true],
                    ['Dress', false],
                    ['Prize', false],
                ],
            ],

            // Passage 4 (5 Questions — Alphabet & Friend-Words)
            [
                'name' => 'What does Basu play with in the passage?',
                'description' => $passage4,
                'solution' => 'Basu plays with his bat and ball.',
                'options' => [
                    ['A kite and string', false],
                    ['His bat and ball', true],
                    ['A toy train', false],
                    ['A red ribbon', false],
                ],
            ],
            [
                'name' => 'Who rolls a long red ribbon?',
                'description' => 'Passage 4 — Based on "Alphabet & Friend-Words"',
                'solution' => 'Radha rolls a long red ribbon.',
                'options' => [
                    ['Anu', false],
                    ['Usha', false],
                    ['Radha', true],
                    ['Meera', false],
                ],
            ],
            [
                'name' => 'What does Usha open when it begins to rain?',
                'description' => 'Passage 4 — Based on "Alphabet & Friend-Words"',
                'solution' => 'Usha opens her blue umbrella when it begins to rain.',
                'options' => [
                    ['Her school bag', false],
                    ['Her blue umbrella', true],
                    ['A box of oranges', false],
                    ['Her notebook', false],
                ],
            ],
            [
                'name' => 'Where do the zebras graze happily?',
                'description' => 'Passage 4 — Based on "Alphabet & Friend-Words"',
                'solution' => 'The passage says zebras graze happily in the zoo.',
                'options' => [
                    ['In the zoo', true],
                    ['On a sack', false],
                    ['Near the stream', false],
                    ['In the classroom', false],
                ],
            ],
            [
                'name' => 'Which friend-word (compound word) is formed by joining "rain" and "bow"?',
                'description' => 'Passage 4 — Based on "Alphabet & Friend-Words"',
                'solution' => 'Joining "rain" and "bow" forms the friend-word "rainbow".',
                'options' => [
                    ['Raincoat', false],
                    ['Rainfall', false],
                    ['Rainbow', true],
                    ['Raindrop', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData) {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Colours, Assessment-1',
                    'syllabus_id' => $syllabus->id,
                    'standard_id' => $standard->id,
                    'subject_id' => $subject->id,
                    'chapter_id' => $chapter->id,
                ],
                [
                    'created_by' => $admin->id,
                    'type' => 2, // Non-Timed CBSE Assessment
                    'duration' => null,
                    'status' => 1,
                    'total_mark' => 20,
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
                        'type' => 1, // MCQ
                        'marks' => 1,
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
