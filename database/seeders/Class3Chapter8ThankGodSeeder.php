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

class Class3Chapter8ThankGodSeeder extends Seeder
{
    /**
     * Seed the 30-mark (24 questions across Sections A, B, C) CBSE assessment
     * ("Thank God, Assessment") under CBSE/NCERT -> Class 3 -> English -> Chapter 8: Thank God.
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
            ['name' => 'Chapter 8: Thank God', 'subject_id' => $subject->id],
            ['standard_id' => $standard->id, 'syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (5 Marks)\n"
            .'Ravi had a small orchard near his house where he grew mangoes, guavas, and papayas. '
            .'When the summer sun made the fruits sweet and ripe, Ravi decided to take a gift to his grandfather who lived a few miles away. '
            .'He looked at a big, heavy pumpkin and a basket of ripe guavas. Because he had to walk along a dusty path, he carried the light basket of guavas instead. '
            .'His grandfather smiled warmly when Ravi arrived with the fresh fruit.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (5 Marks)\n"
            .'One afternoon, a giant hippo in a story caught a loud sneeze and went to a small shop to buy a towel. '
            .'The shopkeeper looked up in surprise and said that his shop only had small face towels, not giant ones. '
            .'The hippo sneezed a big "Ker-choo!" and laughed. '
            .'Instead of a tiny towel, he asked for a large bedsheet to dry his face and went home happily.';

        $questionsData = [
            // Section A — Passage 1 (5 x 1 = 5)
            [
                'name' => 'Which three fruits did Ravi grow in his orchard?',
                'description' => $passage1,
                'marks' => 1,
                'solution' => 'Ravi grew mangoes, guavas, and papayas in his orchard.',
                'options' => [
                    ['Apples, bananas, and cherries', false],
                    ['Mangoes, guavas, and papayas', true],
                    ['Oranges, grapes, and plums', false],
                    ['Watermelons, berries, and figs', false],
                ],
            ],
            [
                'name' => 'Who did Ravi decide to take a gift to?',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'Ravi decided to take a gift to his grandfather.',
                'options' => [
                    ['His teacher', false],
                    ['His grandfather', true],
                    ['His cousin', false],
                    ['His neighbour', false],
                ],
            ],
            [
                'name' => 'Why did Ravi choose the basket of guavas instead of the big pumpkin?',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'Because he had to walk along a dusty path, he carried the light basket of guavas instead of the heavy pumpkin.',
                'options' => [
                    ['Because the pumpkin was rotten', false],
                    ['Because it was light to carry along the dusty path', true],
                    ['Because his grandfather disliked pumpkins', false],
                    ['Because he dropped the pumpkin', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: His grandfather smiled _______ when Ravi arrived.',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'His grandfather smiled warmly when Ravi arrived.',
                'options' => [
                    ['angrily', false],
                    ['warmly', true],
                    ['sadly', false],
                    ['sleepily', false],
                ],
            ],
            [
                'name' => 'State True or False: Ravi carried a big, heavy pumpkin along the dusty path.',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'False — Ravi carried the light basket of guavas instead.',
                'options' => [
                    ['True', false],
                    ['False (he carried the light basket of guavas instead)', true],
                ],
            ],

            // Section A — Passage 2 (5 x 1 = 5)
            [
                'name' => 'Why did the giant hippo go to the small shop?',
                'description' => $passage2,
                'marks' => 1,
                'solution' => 'The giant hippo caught a loud sneeze and went to the shop to buy a towel.',
                'options' => [
                    ['To buy a toy train', false],
                    ['To buy a towel after catching a sneeze', true],
                    ['To buy a basket of fruits', false],
                    ['To buy a school bag', false],
                ],
            ],
            [
                'name' => 'Why was the shopkeeper surprised?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'His shop only had small face towels, not giant ones for a giant hippo.',
                'options' => [
                    ['Because his shop only had small face towels, not giant ones', true],
                    ['Because the hippo brought a pumpkin', false],
                    ['Because the shop was closed for winter', false],
                    ['Because it started snowing', false],
                ],
            ],
            [
                'name' => 'What did the hippo ask for instead of a tiny towel?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'He asked for a large bedsheet to dry his face.',
                'options' => [
                    ['A warm blanket', false],
                    ['A large bedsheet', true],
                    ['A blue umbrella', false],
                    ['A paper napkin', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: The hippo sneezed a big "_______" and laughed.',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'The hippo sneezed a big "Ker-choo!" and laughed.',
                'options' => [
                    ['Woof-woof!', false],
                    ['Ker-choo!', true],
                    ['Ding-dong!', false],
                    ['Quack-quack!', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: How did the hippo leave the shop?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'The hippo went home happily with a large bedsheet.',
                'options' => [
                    ['Happily with a large bedsheet', true],
                    ['Angry with a tiny toy', false],
                    ['Crying without any water', false],
                ],
            ],

            // Section B — Grammar & Vocabulary (12 x 1 = 12)
            [
                'name' => 'Opposites: Write the opposite of thick (as in a thick book).',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'The opposite of "thick" is "thin".',
                'options' => [
                    ['thin', true],
                    ['tall', false],
                    ['heavy', false],
                    ['wide', false],
                ],
            ],
            [
                'name' => 'Opposites: Write the opposite of long (as in a long journey).',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'The opposite of "long" is "short".',
                'options' => [
                    ['tall', false],
                    ['short', true],
                    ['high', false],
                    ['fast', false],
                ],
            ],
            [
                'name' => 'Opposites: Write the opposite of soft (as in soft cotton).',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'The opposite of "soft" is "hard".',
                'options' => [
                    ['smooth', false],
                    ['hard', true],
                    ['light', false],
                    ['sweet', false],
                ],
            ],
            [
                'name' => 'Opposites: Write the opposite of slow (as in a slow tortoise).',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'The opposite of "slow" is "fast".',
                'options' => [
                    ['fast', true],
                    ['small', false],
                    ['quiet', false],
                    ['heavy', false],
                ],
            ],
            [
                'name' => "Using 'is' or 'are': Fill in the blank: The watermelon _______ big and green.",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"The watermelon" is singular, so we use "is".',
                'options' => [
                    ['is', true],
                    ['are', false],
                    ['were', false],
                    ['have', false],
                ],
            ],
            [
                'name' => "Using 'is' or 'are': Fill in the blank: These grapes _______ sweet and juicy.",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"These grapes" is plural, so we use "are".',
                'options' => [
                    ['is', false],
                    ['are', true],
                    ['am', false],
                    ['was', false],
                ],
            ],
            [
                'name' => "Using 'is' or 'are': Fill in the blank: There _______ many trees in the garden.",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Many trees" is plural, so we use "are".',
                'options' => [
                    ['is', false],
                    ['are', true],
                    ['am', false],
                    ['has', false],
                ],
            ],
            [
                'name' => "Using 'is' or 'are': Fill in the blank: Ananya _______ a helpful girl.",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Ananya" is singular, so we use "is".',
                'options' => [
                    ['is', true],
                    ['are', false],
                    ['were', false],
                    ['have', false],
                ],
            ],
            [
                'name' => "Using 'is' or 'are': Fill in the blank: The books _______ on the wooden shelf.",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"The books" is plural, so we use "are".',
                'options' => [
                    ['is', false],
                    ['are', true],
                    ['am', false],
                    ['was', false],
                ],
            ],
            [
                'name' => 'Fruit Name: Which fruit grows on a vine or creeper?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Grapes (and watermelons) grow on vines or creepers.',
                'options' => [
                    ['Grapes', true],
                    ['Mango', false],
                    ['Apple', false],
                    ['Guava', false],
                ],
            ],
            [
                'name' => 'Sequence / Order: Which word comes first when starting an action: First or Finally?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"First" is used for the opening step, while "Finally" is used for the last step.',
                'options' => [
                    ['First', true],
                    ['Finally', false],
                ],
            ],
            [
                'name' => 'Punctuation: Add a full stop (.) or question mark (?) at the end: What fruits do you like to eat',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"What fruits do you like to eat?" is a question, so it ends with (?).',
                'options' => [
                    ['.', false],
                    ['?', true],
                    [',', false],
                    [':', false],
                ],
            ],

            // Section C — Creative & Functional Writing (2 x 4 = 8)
            [
                'name' => 'Sequence of Steps — Making a Fruit Bowl / Salad (4 Marks): Choose the best four-sentence sequence using First, Next, Then, Finally.',
                'description' => 'Section C — Creative & Functional Writing (4 Marks)',
                'marks' => 4,
                'solution' => 'The sequence uses First, Next, Then, Finally in proper order to prepare a fruit bowl.',
                'options' => [
                    ['First, wash fresh apples, bananas, and grapes cleanly. Next, peel and cut the fruits into small pieces. Then, put them in a bowl and mix gently. Finally, serve the tasty fruit salad!', true],
                    ['I bought a blue notebook and two pencils. I put them inside my school bag. Then I went to sleep.', false],
                    ['Lions roar in the forest. Zebras graze in the zoo. Ducks swim in the stream.', false],
                    ['Monday, Tuesday, Wednesday, Thursday. Red, yellow, green, blue.', false],
                ],
            ],
            [
                'name' => 'Short Paragraph — A Farm or Garden (4 Marks): Choose the best 4–5 sentence paragraph about a farm or fruit garden.',
                'description' => 'Section C — Creative & Functional Writing (4 Marks)',
                'marks' => 4,
                'solution' => 'The paragraph clearly describes what grows in the farm/garden, who takes care of it, and what is liked about it.',
                'options' => [
                    ['My uncle has a green fruit garden behind his house. Mango, guava, and papaya trees grow there in neat rows. He waters the plants daily and takes good care of them. I love visiting the garden because it is cool, peaceful, and full of sweet fruits.', true],
                    ['A train runs on iron tracks. A bus has four wheels. An aeroplane flies high in the sky.', false],
                    ['Yesterday we made paper boats and floated them in a puddle near the road.', false],
                    ['I wake up at six o clock, brush my teeth, and drink a glass of warm milk.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData) {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Thank God, Assessment',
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
