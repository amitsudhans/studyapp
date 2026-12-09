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

class Class3Chapter8ThankGodAssessment1Seeder extends Seeder
{
    /**
     * Seed the 30-mark (24 questions across Sections A, B, C) CBSE assessment
     * ("Thank God, Assessment-1") under CBSE/NCERT -> Class 3 -> English -> Chapter 8: Thank God.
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
            .'A farmer planted banana and mango trees on his sunny plot of land. Every morning, he watered the young plants and pulled out weeds with care. '
            .'When the bananas turned yellow, he packed a light basket to visit his friend in the next village. '
            .'On the way, a sudden breeze blew his hat off, and he smiled, saying, "I am glad I carried a light basket instead of a heavy sack!"';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (5 Marks)\n"
            .'Maya wanted to make a fresh fruit plate for her younger brother. First, she washed her hands and clean apples. '
            .'Next, she placed banana slices and sweet grapes into a bowl. Then she added a few pieces of papaya and mixed them gently with a spoon. '
            .'Finally, she served the colourful bowl with a smile, and her brother thanked her happily.';

        $questionsData = [
            // Section A — Passage 1 (5 x 1 = 5)
            [
                'name' => 'Which trees did the farmer plant on his plot of land?',
                'description' => $passage1,
                'marks' => 1,
                'solution' => 'The farmer planted banana and mango trees on his plot of land.',
                'options' => [
                    ['Apple and orange trees', false],
                    ['Banana and mango trees', true],
                    ['Guava and coconut trees', false],
                    ['Pear and plum trees', false],
                ],
            ],
            [
                'name' => 'What did the farmer do every morning?',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'Every morning, he watered the young plants and pulled out weeds with care.',
                'options' => [
                    ['He slept until afternoon', false],
                    ['He watered the young plants and pulled out weeds', true],
                    ['He flew a kite in the field', false],
                    ['He painted his wooden cart', false],
                ],
            ],
            [
                'name' => 'Who did the farmer plan to visit with the bananas?',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'He packed a light basket to visit his friend in the next village.',
                'options' => [
                    ['His cousin in the city', false],
                    ['His friend in the next village', true],
                    ['His teacher at school', false],
                    ['The shopkeeper at the fair', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: On the way, a sudden breeze blew his _______ off.',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'A sudden breeze blew his hat off.',
                'options' => [
                    ['basket', false],
                    ['hat', true],
                    ['shoes', false],
                    ['bag', false],
                ],
            ],
            [
                'name' => 'State True or False: The farmer was upset because he carried a light basket.',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'False — he smiled and said he was glad he carried a light basket.',
                'options' => [
                    ['True', false],
                    ['False (he smiled and was glad he carried a light basket)', true],
                ],
            ],

            // Section A — Passage 2 (5 x 1 = 5)
            [
                'name' => 'Who did Maya want to make a fresh fruit plate for?',
                'description' => $passage2,
                'marks' => 1,
                'solution' => 'Maya wanted to make a fresh fruit plate for her younger brother.',
                'options' => [
                    ['Her grandfather', false],
                    ['Her younger brother', true],
                    ['Her neighbour', false],
                    ['Her teacher', false],
                ],
            ],
            [
                'name' => 'What did Maya do first before making the fruit plate?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'First, she washed her hands and clean apples.',
                'options' => [
                    ['She washed her hands and clean apples', true],
                    ['She ate all the grapes', false],
                    ['She went to the park', false],
                    ['She boiled milk in a pot', false],
                ],
            ],
            [
                'name' => 'Which fruits did Maya put into the bowl?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'She used apples, banana slices, sweet grapes, and papaya.',
                'options' => [
                    ['Apples, bananas, grapes, and papaya', true],
                    ['Mangoes, plums, and cherries', false],
                    ['Oranges, lemons, and guavas', false],
                    ['Watermelons and strawberries', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: _______, she served the colourful bowl with a smile.',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'Finally, she served the colourful bowl with a smile.',
                'options' => [
                    ['First', false],
                    ['Finally', true],
                    ['Never', false],
                    ['Yesterday', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: How did Maya mix the fruits?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'Maya mixed them gently with a spoon.',
                'options' => [
                    ['With a spoon', true],
                    ['With a stone', false],
                    ['With a kite', false],
                ],
            ],

            // Section B — Grammar & Vocabulary (12 x 1 = 12)
            [
                'name' => 'Opposites: Write the opposite of heavy (as in a heavy watermelon).',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'The opposite of "heavy" is "light".',
                'options' => [
                    ['light', true],
                    ['thick', false],
                    ['hard', false],
                    ['long', false],
                ],
            ],
            [
                'name' => 'Opposites: Write the opposite of short (as in a short journey).',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'The opposite of "short" is "long".',
                'options' => [
                    ['thin', false],
                    ['long', true],
                    ['slow', false],
                    ['soft', false],
                ],
            ],
            [
                'name' => 'Opposites: Write the opposite of hard (as in a hard rock).',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'The opposite of "hard" is "soft".',
                'options' => [
                    ['soft', true],
                    ['heavy', false],
                    ['fast', false],
                    ['tall', false],
                ],
            ],
            [
                'name' => 'Opposites: Write the opposite of fast (as in a fast rabbit).',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'The opposite of "fast" is "slow".',
                'options' => [
                    ['quick', false],
                    ['slow', true],
                    ['light', false],
                    ['short', false],
                ],
            ],
            [
                'name' => "Using 'is' or 'are': Fill in the blank: The mango _______ ripe and sweet.",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"The mango" is singular, so we use "is".',
                'options' => [
                    ['is', true],
                    ['are', false],
                    ['were', false],
                    ['have', false],
                ],
            ],
            [
                'name' => "Using 'is' or 'are': Fill in the blank: The boys _______ playing in the yard.",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"The boys" is plural, so we use "are".',
                'options' => [
                    ['is', false],
                    ['are', true],
                    ['am', false],
                    ['was', false],
                ],
            ],
            [
                'name' => "Using 'is' or 'are': Fill in the blank: A bird _______ sitting on the branch.",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"A bird" is singular, so we use "is".',
                'options' => [
                    ['is', true],
                    ['are', false],
                    ['were', false],
                    ['have', false],
                ],
            ],
            [
                'name' => "Using 'is' or 'are': Fill in the blank: Those apples _______ red and fresh.",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Those apples" is plural, so we use "are".',
                'options' => [
                    ['is', false],
                    ['are', true],
                    ['am', false],
                    ['was', false],
                ],
            ],
            [
                'name' => "Using 'is' or 'are': Fill in the blank: The basket _______ full of fruits.",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"The basket" is singular, so we use "is".',
                'options' => [
                    ['is', true],
                    ['are', false],
                    ['were', false],
                    ['have', false],
                ],
            ],
            [
                'name' => 'Fruit Name: Which of these fruits grows on a tree?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Mango (and banana, guava, papaya, plum, peach, pear) grows on a tree.',
                'options' => [
                    ['Mango', true],
                    ['Watermelon', false],
                    ['Potato', false],
                    ['Carrot', false],
                ],
            ],
            [
                'name' => 'Sequence / Order: Which word usually comes last in a set of steps: Next or Finally?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Finally" marks the last step in a sequence.',
                'options' => [
                    ['Next', false],
                    ['Finally', true],
                ],
            ],
            [
                'name' => 'Punctuation: Add a full stop (.) or question mark (?) at the end: The farmer thanked God for his harvest',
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
                'name' => 'Steps in Order (4 Marks): Choose the best four-sentence sequence explaining how to prepare a fruit snack or wash and cut fruits safely.',
                'description' => 'Section C — Creative & Functional Writing (4 Marks)',
                'marks' => 4,
                'solution' => 'The sequence follows safe, logical steps using First, Next, Then, and Finally.',
                'options' => [
                    ['First, wash your hands and rinse the fruits in clean water. Next, ask an elder to help peel and cut the fruits safely. Then, put the pieces in a clean bowl. Finally, share and enjoy the healthy fruit snack!', true],
                    ['I packed my school bag with notebooks and crayons. I put on my shoes and waited for the bus.', false],
                    ['Zebras graze in the zoo. Lions roar in the forest. Six sparrows sit on a sack.', false],
                    ['Blue, red, green, yellow. Pencil, eraser, ruler, book. Sunday, Monday, Tuesday.', false],
                ],
            ],
            [
                'name' => 'Short Paragraph — My Favourite Fruit (4 Marks): Choose the best 4–5 sentence paragraph about your favourite fruit—its colour, taste, shape, and when you like to eat it.',
                'description' => 'Section C — Creative & Functional Writing (4 Marks)',
                'marks' => 4,
                'solution' => 'The paragraph clearly describes the fruit’s colour, taste, shape, and when it is eaten.',
                'options' => [
                    ['My favourite fruit is the ripe yellow mango. It has an oval shape with smooth skin and a big seed inside. It tastes very sweet and juicy. I love eating chilled mango slices after lunch in summer.', true],
                    ['A train runs on iron tracks. A bus has four wheels. Boats sail on the calm pond.', false],
                    ['Yesterday it rained heavily in the afternoon, so we played carrom indoors.', false],
                    ['I wake up early, brush my teeth, and drink a glass of warm milk before school.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData) {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Thank God, Assessment-1',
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
