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

class Class3Chapter9MadhusWishSeeder extends Seeder
{
    /**
     * Seed the 30-mark (24 questions across Sections A, B, C) CBSE assessment
     * ("Madhu's Wish, Assessment") under CBSE/NCERT -> Class 3 -> English -> Chapter 9: Madhu's Wish.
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
            ['name' => "Chapter 9: Madhu's Wish", 'subject_id' => $subject->id],
            ['standard_id' => $standard->id, 'syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (5 Marks)\n"
            .'Gopal loved sweet treats and sat under a large neem tree every afternoon to rest. '
            .'One day, a tired traveller walked past and looked hungry. Gopal felt bad for him and shared half of his snacks. '
            .'Grateful for Gopal\'s kindness, the traveller said, "Because you shared so willingly, you may ask this magic tree for any three things you wish." '
            .'Gopal smiled widely and got ready to make his wishes.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (5 Marks)\n"
            .'After eating many crunchy snacks in a hurry, Deepak started getting loud hiccups. '
            .'He looked around for water, but only sweet drinks like juice and milk were on the table. '
            .'Deepak drank some juice, yet his hiccups did not stop. '
            .'Finally, he asked for plain cool water, and after drinking a glass of it, he felt calm and comfortable again.';

        $questionsData = [
            // Section A — Passage 1 (5 x 1 = 5)
            [
                'name' => 'Where did Gopal sit every afternoon to rest?',
                'description' => $passage1,
                'marks' => 1,
                'solution' => 'Gopal sat under a large neem tree every afternoon to rest.',
                'options' => [
                    ['Near a pond', false],
                    ['Under a large neem tree', true],
                    ['Inside a classroom', false],
                    ['On a wooden bench', false],
                ],
            ],
            [
                'name' => 'What did Gopal share with the tired traveller?',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'Gopal shared half of his snacks with the tired traveller.',
                'options' => [
                    ['Half of his snacks', true],
                    ['His crayons and book', false],
                    ['A toy train', false],
                    ['A blue umbrella', false],
                ],
            ],
            [
                'name' => 'Why did the traveller offer Gopal three wishes?',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'The traveller was grateful because Gopal shared his snacks so willingly.',
                'options' => [
                    ['Because Gopal sang a song', false],
                    ['Because Gopal shared his snacks so willingly', true],
                    ['Because Gopal gave him a bicycle', false],
                    ['Because Gopal found his lost bag', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Gopal smiled _______ and got ready to make his wishes.',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'Gopal smiled widely and got ready to make his wishes.',
                'options' => [
                    ['sadly', false],
                    ['widely', true],
                    ['angrily', false],
                    ['quietly', false],
                ],
            ],
            [
                'name' => 'State True or False: Gopal refused to share any snack with the traveller.',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'False — Gopal felt bad for him and shared half of his snacks.',
                'options' => [
                    ['True', false],
                    ['False (he shared half of his snacks with the traveller)', true],
                ],
            ],

            // Section A — Passage 2 (5 x 1 = 5)
            [
                'name' => 'Why did Deepak start getting loud hiccups?',
                'description' => $passage2,
                'marks' => 1,
                'solution' => 'Deepak started getting loud hiccups after eating many crunchy snacks in a hurry.',
                'options' => [
                    ['Because he ran in the rain', false],
                    ['After eating many crunchy snacks in a hurry', true],
                    ['Because he drank cold milk', false],
                    ['Because he sang too loudly', false],
                ],
            ],
            [
                'name' => 'Which sweet drinks were on the table instead of water?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'Only sweet drinks like juice and milk were on the table.',
                'options' => [
                    ['Tea and coffee', false],
                    ['Juice and milk', true],
                    ['Lemonade and soup', false],
                    ['Soda and buttermilk', false],
                ],
            ],
            [
                'name' => 'What happened after Deepak drank a glass of plain cool water?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'After drinking a glass of plain cool water, he felt calm and comfortable again.',
                'options' => [
                    ['His hiccups grew louder', false],
                    ['He felt calm and comfortable again', true],
                    ['He asked for more crunchy snacks', false],
                    ['He went to sleep immediately', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Deepak drank some juice, yet his hiccups did not _______.',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'Deepak drank some juice, yet his hiccups did not stop.',
                'options' => [
                    ['start', false],
                    ['stop', true],
                    ['fly', false],
                    ['jump', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: How did Deepak feel after drinking cool water?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'He felt calm and comfortable again.',
                'options' => [
                    ['Calm and comfortable again', true],
                    ['Sleepy in a heavy blanket', false],
                    ['Angry at his friends', false],
                ],
            ],

            // Section B — Grammar & Vocabulary (12 x 1 = 12)
            [
                'name' => 'Food Sorting (Fruit): Which item belongs in the Fruits basket? (kachori, guava, vada)',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Guava is a fruit, while kachori and vada are salty snacks.',
                'options' => [
                    ['kachori', false],
                    ['guava', true],
                    ['vada', false],
                    ['samosa', false],
                ],
            ],
            [
                'name' => 'Food Sorting (Salty Snack): Which item belongs in the Salty snacks basket? (samosa, melon, kheer)',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Samosa is a salty snack, melon is a fruit, and kheer is a sweet.',
                'options' => [
                    ['samosa', true],
                    ['melon', false],
                    ['kheer', false],
                    ['mango', false],
                ],
            ],
            [
                'name' => 'Character Words: Fill in the blank (kind, selfish, brave, polite): Meera shares her crayons with everyone. She is _______.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Sharing willingly with others shows that Meera is "kind".',
                'options' => [
                    ['kind', true],
                    ['selfish', false],
                    ['lazy', false],
                    ['greedy', false],
                ],
            ],
            [
                'name' => 'Character Words: Fill in the blank (kind, selfish, brave, polite): Rohan always says "please" and "thank you." He is _______.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Using magic words like "please" and "thank you" shows Rohan is "polite".',
                'options' => [
                    ['selfish', false],
                    ['polite', true],
                    ['lazy', false],
                    ['greedy', false],
                ],
            ],
            [
                'name' => "Joining with 'and': Combine using and: I have a pen. I have a ruler.",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'We join two similar things using "and": I have a pen and a ruler.',
                'options' => [
                    ['I have a pen and a ruler.', true],
                    ['I have a pen but a ruler.', false],
                    ['I have a pen because a ruler.', false],
                    ['I have a pen or a ruler.', false],
                ],
            ],
            [
                'name' => "Joining with 'but': Combine using but: I like apples. My brother likes oranges.",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'We join contrasting ideas using "but": I like apples, but my brother likes oranges.',
                'options' => [
                    ['I like apples, but my brother likes oranges.', true],
                    ['I like apples because my brother likes oranges.', false],
                    ['I like apples so my brother likes oranges.', false],
                    ['I like apples or my brother likes oranges.', false],
                ],
            ],
            [
                'name' => "Joining with 'but': Combine using but: Tariq wants to play outside. It is raining.",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Tariq wants to play outside, but it is raining.',
                'options' => [
                    ['Tariq wants to play outside, but it is raining.', true],
                    ['Tariq wants to play outside because it is raining.', false],
                    ['Tariq wants to play outside and it is raining.', false],
                    ['Tariq wants to play outside or it is raining.', false],
                ],
            ],
            [
                'name' => "Using 'because': Complete the sentence: Neha was happy because _______.",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Because" gives the reason for Neha being happy.',
                'options' => [
                    ['she won a prize in drawing', true],
                    ['yesterday was Monday', false],
                    ['red and blue crayons', false],
                    ['under the wooden table', false],
                ],
            ],
            [
                'name' => "Using 'because': Complete the sentence: Kiran asked for water because _______.",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Because" explains the reason: she was thirsty / had hiccups.',
                'options' => [
                    ['she was feeling very thirsty', true],
                    ['the sky is blue', false],
                    ['birds fly high', false],
                    ['it was a yellow kite', false],
                ],
            ],
            [
                'name' => 'Same Starting Letter: Complete the alliteration pattern with words starting with M: Mangoes / Make Mangoes / _______',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Every word starts with "M": "Monkeys Make Mangoes" (or "Mothers Make Mangoes").',
                'options' => [
                    ['Monkeys Make Mangoes', true],
                    ['Bears Eat Apples', false],
                    ['Cats Drink Milk', false],
                    ['Dogs Bark Loudly', false],
                ],
            ],
            [
                'name' => 'Same Starting Letter: What is the first letter of every word in "Bala Bakes Buns"?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Bala, Bakes, and Buns all start with the letter B.',
                'options' => [
                    ['B', true],
                    ['M', false],
                    ['S', false],
                    ['P', false],
                ],
            ],
            [
                'name' => 'Punctuation: Add a full stop (.) or question mark (?) at the end: Do you like sweet laddoos',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Do you like sweet laddoos?" asks a question, so it ends with (?).',
                'options' => [
                    ['.', false],
                    ['?', true],
                    [',', false],
                    [':', false],
                ],
            ],

            // Section C — Creative & Functional Writing (2 x 4 = 8)
            [
                'name' => 'Story Completion (4 Marks): Choose the best 4–5 sentence story about a child living in a village with family and what happens each day.',
                'description' => 'Section C — Creative & Functional Writing (4 Marks)',
                'marks' => 4,
                'solution' => 'The paragraph clearly describes a child living in a village with family and daily activities.',
                'options' => [
                    ['Asha lives in a quiet green village with her parents and grandfather. Every morning, she helps water the plants in the courtyard. After school, she shares snacks with her friends under the neem tree. Everyone helps one another happily.', true],
                    ['A bus has four wheels. Trains run on iron tracks. Ships sail across the deep blue sea.', false],
                    ['Red, blue, green, yellow, purple. Monday, Tuesday, Wednesday, Thursday.', false],
                    ['I keep my pencil, eraser, and sharpener inside a blue box.', false],
                ],
            ],
            [
                'name' => 'Craft Steps — Making a Table Mat (4 Marks): Choose the best four-sentence sequence explaining how to make a colourful paper table mat.',
                'description' => 'Section C — Creative & Functional Writing (4 Marks)',
                'marks' => 4,
                'solution' => 'The sequence clearly follows the craft steps: draw, tear coloured bits, stick them, and cover the mat.',
                'options' => [
                    ['First, draw a big fruit or vegetable outline on a thick sheet. Next, tear small bits of bright coloured paper. Then, stick the paper bits neatly inside the outline with glue. Finally, cover it with a clear sheet to use as a table mat!', true],
                    ['Yesterday we visited a toy shop near the bus stand and bought a red train.', false],
                    ['Lions roar in the forest. Zebras graze in the zoo. Ducks swim in the stream.', false],
                    ['I ate warm dal, rice, and sweet mango pickle for lunch today.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData) {
            $exam = Exam::updateOrCreate(
                [
                    'name' => "Madhu's Wish, Assessment",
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
