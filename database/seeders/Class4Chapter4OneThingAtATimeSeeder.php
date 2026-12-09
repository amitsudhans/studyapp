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

class Class4Chapter4OneThingAtATimeSeeder extends Seeder
{
    /**
     * Seed the 30-mark (24 questions across Sections A, B, C) CBSE assessment
     * ("One Thing at a Time, Assessment") under CBSE/NCERT -> Class 4 -> English -> Chapter 4: One Thing at a Time.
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
            ['name' => 'Chapter 4: One Thing at a Time', 'subject_id' => $subject->id],
            ['standard_id' => $standard->id, 'syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (5 Marks)\n"
            .'Ananya sat at her study desk with her math notebook open and finished her homework before going to the park. '
            .'While studying, she kept her toys aside so she would not lose focus. '
            .'Once her work was neatly done, she went outside and played badminton with her cousin with full energy. '
            .'Both work and play felt much more enjoyable when she did one thing at a time.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (5 Marks)\n"
            .'On a sunny morning in a lively village, people were busy with different tasks. '
            .'Two girls were walking toward the school gate with their bags, while a woman was typing carefully on her laptop indoors. '
            .'Nearby, children were skipping rope in the yard, and a gentle camel pulled a loaded cart along the dirt path.';

        $questionsData = [
            // Section A — Passage 1 (5 x 1 = 5)
            [
                'name' => 'Where did Ananya sit to finish her homework?',
                'description' => $passage1,
                'marks' => 1,
                'solution' => 'Ananya sat at her study desk with her math notebook open.',
                'options' => [
                    ['On a park bench', false],
                    ['At her study desk', true],
                    ['Under a banyan tree', false],
                    ['On the veranda steps', false],
                ],
            ],
            [
                'name' => 'Why did Ananya keep her toys aside while studying?',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'She kept her toys aside so she would not lose focus.',
                'options' => [
                    ['So she would not lose focus', true],
                    ['Because her toys were broken', false],
                    ['Because she wanted to give them away', false],
                    ['Because it started raining', false],
                ],
            ],
            [
                'name' => 'What did Ananya do after finishing her homework?',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'She went outside and played badminton with her cousin.',
                'options' => [
                    ['She went straight to sleep', false],
                    ['She played badminton with her cousin', true],
                    ['She watched cartoons all evening', false],
                    ['She washed the dishes', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Both work and play felt much more enjoyable when she did one thing at a _______.',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'Both work and play felt much more enjoyable when she did one thing at a time.',
                'options' => [
                    ['time', true],
                    ['week', false],
                    ['year', false],
                    ['corner', false],
                ],
            ],
            [
                'name' => 'State True or False: Ananya left her homework half-done to play right away.',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'False — she finished her homework neatly before going outside to play.',
                'options' => [
                    ['True', false],
                    ['False (she finished her homework before going out to play)', true],
                ],
            ],

            // Section A — Passage 2 (5 x 1 = 5)
            [
                'name' => 'Where were the two girls walking toward with their bags?',
                'description' => $passage2,
                'marks' => 1,
                'solution' => 'The two girls were walking toward the school gate with their bags.',
                'options' => [
                    ['Toward the school gate', true],
                    ['Toward the railway station', false],
                    ['Toward the river bank', false],
                    ['Toward the market stall', false],
                ],
            ],
            [
                'name' => 'What was the woman doing indoors?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'A woman was typing carefully on her laptop indoors.',
                'options' => [
                    ['Cooking lunch', false],
                    ['Typing carefully on her laptop', true],
                    ['Painting a paper puppet', false],
                    ['Folding paper boats', false],
                ],
            ],
            [
                'name' => 'What were the children doing in the yard?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'Children were skipping rope in the yard.',
                'options' => [
                    ['Skipping rope', true],
                    ['Flying paper kites', false],
                    ['Playing carrom', false],
                    ['Reading storybooks', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: A gentle camel pulled a loaded _______ along the dirt path.',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'A gentle camel pulled a loaded cart along the dirt path.',
                'options' => [
                    ['cart', true],
                    ['train', false],
                    ['boat', false],
                    ['bus', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: What kind of morning was it in the passage?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'It was a sunny morning in a lively village.',
                'options' => [
                    ['A sunny morning', true],
                    ['A snowy midnight', false],
                    ['A stormy evening', false],
                ],
            ],

            // Section B — Grammar & Vocabulary (12 x 1 = 12)
            [
                'name' => 'Word Meaning: Choose the meaning of "might".',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Might" means strength or power.',
                'options' => [
                    ['strength or power', true],
                    ['a heavy winter coat', false],
                ],
            ],
            [
                'name' => 'Word Meaning: Choose the meaning of "useful".',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Useful" means helpful or beneficial.',
                'options' => [
                    ['helpful or beneficial', true],
                    ['tired and sleepy', false],
                ],
            ],
            [
                'name' => 'Word Meaning: Choose the meaning of "moments".',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Moments" means short periods of time.',
                'options' => [
                    ['short periods of time', true],
                    ['tall wooden chairs', false],
                ],
            ],
            [
                'name' => 'Present Continuous (is/are + action word + -ing): Frame a complete sentence using: a boy / is / reading a book.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"A boy is reading a book." is in Present Continuous tense.',
                'options' => [
                    ['A boy is reading a book.', true],
                    ['A boy are reading a book.', false],
                    ['A boy reading a book is.', false],
                    ['A boy read a book yesterday.', false],
                ],
            ],
            [
                'name' => 'Present Continuous (is/are + action word + -ing): Frame a complete sentence using: the children / are / painting a chart.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"The children are painting a chart." uses "are" + "painting".',
                'options' => [
                    ['The children are painting a chart.', true],
                    ['The children is painting a chart.', false],
                    ['The children painted a chart.', false],
                    ['The children are paint a chart.', false],
                ],
            ],
            [
                'name' => "Silent 'l' Words: Which word has a silent 'l' (you do not hear the 'l' sound)? (calm, leaf, plum)",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'In "calm", the "l" is silent.',
                'options' => [
                    ['calm', true],
                    ['leaf', false],
                    ['plum', false],
                    ['lamp', false],
                ],
            ],
            [
                'name' => "Silent 'l' Words: Which word has a silent 'l'? (silk, walk, clean)",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'In "walk", the "l" is silent.',
                'options' => [
                    ['silk', false],
                    ['walk', true],
                    ['clean', false],
                    ['clock', false],
                ],
            ],
            [
                'name' => "Silent 'l' Words: Which word has a silent 'l'? (palm, hall, blue)",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'In "palm", the "l" is silent.',
                'options' => [
                    ['palm', true],
                    ['hall', false],
                    ['blue', false],
                    ['bell', false],
                ],
            ],
            [
                'name' => 'Work or Play: Classify "finishing school homework" as Work or Play.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Finishing school homework is Work.',
                'options' => [
                    ['Work', true],
                    ['Play', false],
                ],
            ],
            [
                'name' => 'Work or Play: Classify "playing cricket with friends in the evening" as Work or Play.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Playing cricket with friends is Play.',
                'options' => [
                    ['Work', false],
                    ['Play', true],
                ],
            ],
            [
                'name' => 'Riddle: I have a hard brown shell outside and soft white flesh with sweet water inside. Who am I?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'A coconut has a hard brown shell outside and white flesh with sweet water inside.',
                'options' => [
                    ['Coconut', true],
                    ['Banana', false],
                    ['Apple', false],
                    ['Grapes', false],
                ],
            ],
            [
                'name' => 'Punctuation: Add a full stop (.) or question mark (?) at the end: Why should we do one thing at a time',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Why should we do one thing at a time?" is a question, so it ends with (?).',
                'options' => [
                    ['.', false],
                    ['?', true],
                    [',', false],
                    [':', false],
                ],
            ],

            // Section C — Creative & Functional Writing (2 x 4 = 8)
            [
                'name' => 'Daily Routine Paragraph (4 Marks): Choose the best 4–5 sentence paragraph about your daily routine—waking up, school, study, and play.',
                'description' => 'Section C — Creative & Functional Writing (4 Marks)',
                'marks' => 4,
                'solution' => 'The paragraph clearly describes waking up, going to school, studying, and playing in order.',
                'options' => [
                    ['I wake up at six o clock every morning and get ready for school. After returning home, I rest and finish my homework neatly. In the evening, I play badminton with my friends in the park. Doing one thing at a time keeps me happy.', true],
                    ['My school bag is blue and yellow. I keep two pencils and an eraser inside it.', false],
                    ['A train runs on iron tracks. A bus has four wheels. Boats sail on water.', false],
                    ['Monday, Tuesday, Wednesday, Thursday. Apple, banana, orange, mango.', false],
                ],
            ],
            [
                'name' => 'Riddle or Holiday Activity Note (4 Marks): Choose the best four short sentences describing an activity you enjoy doing during holidays.',
                'description' => 'Section C — Creative & Functional Writing (4 Marks)',
                'marks' => 4,
                'solution' => 'The note clearly describes an enjoyable holiday activity in four well-formed sentences.',
                'options' => [
                    ['During holidays, I love gardening with my grandfather in our courtyard. We water the bright flower plants and remove dry leaves together. Sometimes I also draw and colour pictures in my sketchbook. Helping at home makes my holidays fun.', true],
                    ['A hen lays eggs and a cow gives us milk. A dog guards our home.', false],
                    ['Red, blue, green, yellow, purple. Circle, square, triangle, star.', false],
                    ['Yesterday we saw a traffic police officer standing near the busy crossing.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData) {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'One Thing at a Time, Assessment',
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
