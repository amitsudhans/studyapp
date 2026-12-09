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

class Class4Chapter2TinklingBellsAssessment1Seeder extends Seeder
{
    /**
     * Seed the 30-mark (24 questions across Sections A, B, C) CBSE assessment
     * ("The Tinkling Bells, Assessment-1") under CBSE/NCERT -> Class 4 -> English -> Chapter 2: The Tinkling Bells.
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
            ['name' => 'Chapter 2: The Tinkling Bells', 'subject_id' => $subject->id],
            ['standard_id' => $standard->id, 'syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (5 Marks)\n"
            .'Kiran had a gentle little goat that followed her around the yard. '
            .'One evening, Kiran noticed a shiny brass bell on a shelf and wished she had saved enough money for it. '
            .'When she checked her pouch and saw only a few paise, she did not complain. '
            .'Instead, she helped her grandmother water the tulsi plant and smiled happily.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (5 Marks)\n"
            ."At the vegetable market, Farhan's mother bought sweet guavas and crisp okra. "
            .'When the shopkeeper handed Farhan one extra note by mistake, Farhan looked at his mother and remembered how upsetting it feels to lose money. '
            .'He walked straight back to the counter and gave the extra note to the shopkeeper, who thanked him with a wide smile.';

        $questionsData = [
            // Section A — Passage 1 (5 x 1 = 5)
            [
                'name' => 'Which animal followed Kiran around the yard?',
                'description' => $passage1,
                'marks' => 1,
                'solution' => 'A gentle little goat followed Kiran around the yard.',
                'options' => [
                    ['A noisy puppy', false],
                    ['A gentle little goat', true],
                    ['A white rabbit', false],
                    ['A grey kitten', false],
                ],
            ],
            [
                'name' => 'What did Kiran notice on a shelf one evening?',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'Kiran noticed a shiny brass bell on a shelf.',
                'options' => [
                    ['A shiny brass bell', true],
                    ['A silver spoon', false],
                    ['A red toy train', false],
                    ['A blue umbrella', false],
                ],
            ],
            [
                'name' => 'What did Kiran do instead of complaining about not having enough money?',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'She helped her grandmother water the tulsi plant and smiled happily.',
                'options' => [
                    ['She helped her grandmother water the tulsi plant', true],
                    ['She threw her pouch on the floor', false],
                    ['She went to sleep immediately', false],
                    ['She asked her neighbour for coins', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Kiran had a _______ little goat that followed her around the yard.',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'Kiran had a gentle little goat.',
                'options' => [
                    ['gentle', true],
                    ['fierce', false],
                    ['sleepy', false],
                    ['noisy', false],
                ],
            ],
            [
                'name' => 'State True or False: Kiran shouted at her grandmother because her pouch had little money.',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'False — she did not complain; she helped her grandmother water the tulsi plant and smiled happily.',
                'options' => [
                    ['True', false],
                    ['False (she did not complain and smiled happily)', true],
                ],
            ],

            // Section A — Passage 2 (5 x 1 = 5)
            [
                'name' => "What did Farhan's mother buy at the vegetable market?",
                'description' => $passage2,
                'marks' => 1,
                'solution' => "Farhan's mother bought sweet guavas and crisp okra.",
                'options' => [
                    ['Sweet guavas and crisp okra', true],
                    ['Apples and bananas', false],
                    ['Mangoes and potatoes', false],
                    ['Grapes and cabbages', false],
                ],
            ],
            [
                'name' => 'Why did Farhan return the extra note to the shopkeeper?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'He remembered how upsetting it feels to lose money and knew the extra note was given by mistake.',
                'options' => [
                    ['Because the note was torn', false],
                    ['Because he remembered how upsetting it feels to lose money', true],
                    ['Because his bag was full', false],
                    ['Because the shopkeeper asked for a coin', false],
                ],
            ],
            [
                'name' => 'How did the shopkeeper thank Farhan?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'The shopkeeper thanked him with a wide smile.',
                'options' => [
                    ['With a wide smile', true],
                    ['By giving him a toy car', false],
                    ['By shouting loudly', false],
                    ['Without looking up', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: He walked straight back to the _______ and gave the extra note to the shopkeeper.',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'He walked straight back to the counter.',
                'options' => [
                    ['counter', true],
                    ['garden', false],
                    ['classroom', false],
                    ['terrace', false],
                ],
            ],
            [
                'name' => "Multiple Choice: Which word best describes Farhan's action?",
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => "Returning the extra note shows Farhan's action was Honest.",
                'options' => [
                    ['Honest', true],
                    ['Careless', false],
                    ['Selfish', false],
                ],
            ],

            // Section B — Grammar & Vocabulary (12 x 1 = 12)
            [
                'name' => 'Comparison Adjectives (-er / -est): Fill in the blank: A wooden ruler is long_______ than a short eraser.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Comparing two objects uses "-er": longer.',
                'options' => [
                    ['longer (-er)', true],
                    ['longest (-est)', false],
                ],
            ],
            [
                'name' => 'Comparison Adjectives (-er / -est): Fill in the blank: Ritu is smart_______ than her younger cousin.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Comparing two people ("than her younger cousin") uses "-er": smarter.',
                'options' => [
                    ['smarter (-er)', true],
                    ['smartest (-est)', false],
                ],
            ],
            [
                'name' => 'Comparison Adjectives (-er / -est): Fill in the blank: February is the short_______ month of the year.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Comparing all months with "the" uses "-est": shortest.',
                'options' => [
                    ['shorter (-er)', false],
                    ['shortest (-est)', true],
                ],
            ],
            [
                'name' => 'Comparison Adjectives (-er / -est): Fill in the blank: This mango is sweet_______ than the one we ate yesterday.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Comparing two mangoes ("than the one we ate yesterday") uses "-er": sweeter.',
                'options' => [
                    ['sweeter (-er)', true],
                    ['sweetest (-est)', false],
                ],
            ],
            [
                'name' => 'Opposite Words: Choose the word opposite in meaning to "beautiful" (ugly, tall, clean).',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'The opposite of "beautiful" is "ugly".',
                'options' => [
                    ['ugly', true],
                    ['tall', false],
                    ['clean', false],
                    ['bright', false],
                ],
            ],
            [
                'name' => 'Opposite Words: Choose the word opposite in meaning to "reward" (punishment, garden, basket).',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'The opposite of "reward" is "punishment".',
                'options' => [
                    ['punishment', true],
                    ['garden', false],
                    ['basket', false],
                    ['prize', false],
                ],
            ],
            [
                'name' => 'Opposite Words: Choose the word opposite in meaning to "smile" (frown, jump, count).',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'The opposite of "smile" is "frown".',
                'options' => [
                    ['frown', true],
                    ['jump', false],
                    ['count', false],
                    ['laugh', false],
                ],
            ],
            [
                'name' => 'Value / Character Word: Fill in the blank (kind, noisy, heavy): Helping a friend who drops their books shows you are _______.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Helping a friend in need shows you are "kind".',
                'options' => [
                    ['kind', true],
                    ['noisy', false],
                    ['heavy', false],
                    ['selfish', false],
                ],
            ],
            [
                'name' => 'Frame a Sentence: Choose the best complete sentence using the word "mistake".',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"We should admit our mistake and say sorry." uses "mistake" correctly.',
                'options' => [
                    ['We should admit our mistake and say sorry.', true],
                    ['I ate a sweet mistake for breakfast.', false],
                    ['The mistake is sleeping under the bed.', false],
                    ['She mistake her shoes in the rain.', false],
                ],
            ],
            [
                'name' => 'Frame a Sentence: Choose the best complete sentence using the word "praise".',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Teachers praise students who do honest work." uses "praise" correctly.',
                'options' => [
                    ['Teachers praise students who do honest work.', true],
                    ['I drank a cold glass of praise.', false],
                    ['The praise ran across the courtyard.', false],
                    ['He kept his praise inside his pocket.', false],
                ],
            ],
            [
                'name' => 'Word Meaning: What does "truth" mean?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Truth" means what is real and honest.',
                'options' => [
                    ['what is real and honest', true],
                    ['a broken toy', false],
                ],
            ],
            [
                'name' => 'Punctuation: Add a full stop (.) or question mark (?) at the end: Honesty always wins trust',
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
                'name' => "Everyday Choices (4 Marks): Choose the best 4–5 sentence paragraph explaining what you would do if you accidentally broke a friend's pen.",
                'description' => 'Section C — Creative & Functional Writing (4 Marks)',
                'marks' => 4,
                'solution' => 'The paragraph shows honesty, apologizing politely, and offering to replace or fix the pen.',
                'options' => [
                    ['If I accidentally broke my friend pen, I would not hide it. I would tell my friend the truth right away and say sorry. Then I would offer to buy a new pen to replace it. Being honest keeps our friendship strong.', true],
                    ['My school bag is blue and yellow. I keep two notebooks and an eraser inside it.', false],
                    ['A train runs on iron tracks. A bus has four wheels. Boats sail on water.', false],
                    ['Monday, Tuesday, Wednesday, Thursday. Apple, banana, orange, mango.', false],
                ],
            ],
            [
                'name' => 'Craft Steps — Decorating a Bell Tag (4 Marks): Choose the best four sentences in order describing how to cut a shape, write/draw on it, and attach it to a bell craft.',
                'description' => 'Section C — Creative & Functional Writing (4 Marks)',
                'marks' => 4,
                'solution' => 'The instructions clearly explain cutting a shape, decorating/writing on it, making a hole, and tying it with string.',
                'options' => [
                    ['First, cut out a star or leaf shape from bright chart paper. Next, draw a neat border and write your name on the tag. Then, punch a small hole at the top. Finally, tie the tag to your bell craft with a piece of string!', true],
                    ['Yesterday we visited our uncle farm and saw golden grain stacked near the barn.', false],
                    ['A hen lays eggs and a cow gives us milk. A dog guards our home.', false],
                    ['I wake up early, brush my teeth, and drink a glass of warm milk before school.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData) {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'The Tinkling Bells, Assessment-1',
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
