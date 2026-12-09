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

class Class4Chapter3RoadSafetySeeder extends Seeder
{
    /**
     * Seed the 30-mark (24 questions across Sections A, B, C) CBSE assessment
     * ("Road Safety, Assessment") under CBSE/NCERT -> Class 4 -> English -> Chapter 3: Road Safety.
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
            ['name' => 'Chapter 3: Road Safety', 'subject_id' => $subject->id],
            ['standard_id' => $standard->id, 'syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (5 Marks)\n"
            .'Every morning, Siddharth walks to school along the raised footpath beside a busy street. '
            .'When he reaches a junction, he stops at the black-and-white zebra crossing and waits for the pedestrian signal to turn green. '
            .'Before stepping forward, he looks right, then left, and right again, and walks calmly without running.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (5 Marks)\n"
            .'In the evening, Kavya and her younger brother walked home with their father. '
            .'Because dusk was setting in, they wore bright jackets with reflective strips so drivers could spot them easily. '
            ."Kavya kept her headphones inside her bag so she could hear horns and traffic sounds clearly, and she held her father's hand while crossing.";

        $questionsData = [
            // Section A — Passage 1 (5 x 1 = 5)
            [
                'name' => 'Where does Siddharth walk every morning?',
                'description' => $passage1,
                'marks' => 1,
                'solution' => 'Siddharth walks to school along the raised footpath beside a busy street.',
                'options' => [
                    ['Along the middle of the road', false],
                    ['Along the raised footpath beside a busy street', true],
                    ['Across the playground', false],
                    ['Inside a railway station', false],
                ],
            ],
            [
                'name' => 'What does Siddharth wait for at a busy junction?',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'He waits for the pedestrian signal to turn green at the zebra crossing.',
                'options' => [
                    ['The pedestrian signal to turn green', true],
                    ['His friend to bring a ball', false],
                    ['The rain to stop', false],
                    ['A school bus to park', false],
                ],
            ],
            [
                'name' => 'Which way does Siddharth look before stepping forward?',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'He looks right, then left, and right again before stepping forward.',
                'options' => [
                    ['Up at the sky only', false],
                    ['Right, then left, and right again', true],
                    ['Straight ahead without turning', false],
                    ['Down at his shoes', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: He walks _______ without running.',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'He walks calmly without running.',
                'options' => [
                    ['calmly', true],
                    ['loudly', false],
                    ['wildly', false],
                    ['sleepily', false],
                ],
            ],
            [
                'name' => 'State True or False: Siddharth runs across the busy road without looking for vehicles.',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'False — he waits for the green signal, looks right, left, and right again, and walks calmly.',
                'options' => [
                    ['True', false],
                    ['False (he looks right, left, and right again and walks calmly)', true],
                ],
            ],

            // Section A — Passage 2 (5 x 1 = 5)
            [
                'name' => 'Who walked home with Kavya in the evening?',
                'description' => $passage2,
                'marks' => 1,
                'solution' => 'Her younger brother and their father walked home with Kavya.',
                'options' => [
                    ['Her younger brother and their father', true],
                    ['Her cousin and aunt', false],
                    ['Her teacher and classmates', false],
                    ['Her grandfather and grandmother', false],
                ],
            ],
            [
                'name' => 'Why did they wear bright jackets with reflective strips?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'They wore bright jackets with reflective strips so drivers could spot them easily at dusk.',
                'options' => [
                    ['To keep warm in snow', false],
                    ['So drivers could spot them easily', true],
                    ['To match their school bags', false],
                    ['To hide in the dark', false],
                ],
            ],
            [
                'name' => 'Why did Kavya keep her headphones inside her bag?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'She kept her headphones inside her bag so she could hear horns and traffic sounds clearly.',
                'options' => [
                    ['Because they were broken', false],
                    ['So she could hear horns and traffic sounds clearly', true],
                    ['Because her brother wanted them', false],
                    ['To make room for her lunchbox', false],
                ],
            ],
            [
                'name' => "Fill in the blank: She held her father's _______ while crossing.",
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => "She held her father's hand while crossing.",
                'options' => [
                    ['hand', true],
                    ['umbrella', false],
                    ['bicycle', false],
                    ['notebook', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: Which activity is unsafe near a road?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'Playing ball on the road is unsafe.',
                'options' => [
                    ['Walking on the footpath', false],
                    ['Playing ball on the road', true],
                    ['Crossing at a zebra crossing', false],
                ],
            ],

            // Section B — Grammar & Vocabulary (12 x 1 = 12)
            [
                'name' => 'Countable (C) or Uncountable (U): Write C or U for "buses".',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Buses can be counted (one bus, two buses), so it is Countable (C).',
                'options' => [
                    ['Countable (C)', true],
                    ['Uncountable (U)', false],
                ],
            ],
            [
                'name' => 'Countable (C) or Uncountable (U): Write C or U for "traffic".',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Traffic" cannot be counted as one traffic, two traffics, so it is Uncountable (U).',
                'options' => [
                    ['Countable (C)', false],
                    ['Uncountable (U)', true],
                ],
            ],
            [
                'name' => 'Countable (C) or Uncountable (U): Write C or U for "helmets".',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Helmets can be counted, so it is Countable (C).',
                'options' => [
                    ['Countable (C)', true],
                    ['Uncountable (U)', false],
                ],
            ],
            [
                'name' => 'Countable (C) or Uncountable (U): Write C or U for "pollution".',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Pollution" is Uncountable (U).',
                'options' => [
                    ['Countable (C)', false],
                    ['Uncountable (U)', true],
                ],
            ],
            [
                'name' => 'Countable (C) or Uncountable (U): Write C or U for "milk" (in a recipe).',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Liquids like "milk" are Uncountable (U).',
                'options' => [
                    ['Countable (C)', false],
                    ['Uncountable (U)', true],
                ],
            ],
            [
                'name' => 'Countable (C) or Uncountable (U): Write C or U for "bananas" (in a recipe).',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Bananas can be counted (one banana, two bananas), so it is Countable (C).',
                'options' => [
                    ['Countable (C)', true],
                    ['Uncountable (U)', false],
                ],
            ],
            [
                'name' => 'Road Sign Meaning: What does a sign saying "Drive Slow" tell drivers to do?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Drive Slow" tells drivers to reduce their speed and drive carefully.',
                'options' => [
                    ['Reduce speed and drive carefully', true],
                    ['Drive as fast as possible', false],
                    ['Honk loudly at everyone', false],
                    ['Park on the zebra crossing', false],
                ],
            ],
            [
                'name' => 'Road Sign Meaning: What does a sign saying "No Honking" mean?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"No Honking" means drivers must not blow their horns in that area.',
                'options' => [
                    ['Do not blow vehicle horns here', true],
                    ['Blow the horn continuously', false],
                    ['Stop the vehicle immediately', false],
                    ['Turn left at the signal', false],
                ],
            ],
            [
                'name' => 'Safe or Unsafe: Classify "Looking right and left before crossing" as Safe or Unsafe.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Looking right, left, and right again before crossing is Safe.',
                'options' => [
                    ['Safe', true],
                    ['Unsafe', false],
                ],
            ],
            [
                'name' => 'Safe or Unsafe: Classify "Listening to loud music while walking near traffic" as Safe or Unsafe.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Listening to loud music near traffic prevents hearing horns and is Unsafe.',
                'options' => [
                    ['Safe', false],
                    ['Unsafe', true],
                ],
            ],
            [
                'name' => 'Vocabulary: What is a "pedestrian"?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'A pedestrian is a person walking on foot.',
                'options' => [
                    ['a person walking on foot', true],
                    ['a traffic light', false],
                ],
            ],
            [
                'name' => 'Punctuation: Add a full stop (.) or question mark (?) at the end: Why should we always use the zebra crossing',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Why should we always use the zebra crossing?" is a question, so it ends with (?).',
                'options' => [
                    ['.', false],
                    ['?', true],
                    [',', false],
                    [':', false],
                ],
            ],

            // Section C — Creative & Functional Writing (2 x 4 = 8)
            [
                'name' => 'Thank-You & Safety Promise Note (4 Marks): Choose the best 4–5 sentence note thanking traffic police officers and promising to follow road safety rules.',
                'description' => 'Section C — Creative & Functional Writing (4 Marks)',
                'marks' => 4,
                'solution' => 'The note warmly thanks traffic police officers and promises to follow road safety rules.',
                'options' => [
                    ['Dear Traffic Police Officers, thank you for standing in sun and rain to keep our roads safe. You help children and elders cross busy streets safely every day. I promise to always walk on the footpath and cross at the zebra crossing.', true],
                    ['My school bag is blue and yellow. I keep two pencils and an eraser inside it.', false],
                    ['A train runs on iron tracks. A bus has four wheels. Boats sail on water.', false],
                    ['Monday, Tuesday, Wednesday, Thursday. Apple, banana, orange, mango.', false],
                ],
            ],
            [
                'name' => 'Short Paragraph — Staying Safe Near Roads (4 Marks): Choose the best 4–5 sentence paragraph about road safety rules you follow.',
                'description' => 'Section C — Creative & Functional Writing (4 Marks)',
                'marks' => 4,
                'solution' => 'The paragraph clearly states practical road safety rules followed while walking to school or in the evening.',
                'options' => [
                    ['When walking to school, I use the footpath and never run on the road. At junctions, I wait for the green signal at the zebra crossing and look right, left, and right again. At dusk, I wear bright clothes.', true],
                    ['Yesterday we visited our uncle farm and saw golden grain stacked near the barn.', false],
                    ['A hen lays eggs and a cow gives us milk. A dog guards our home.', false],
                    ['I wake up early, brush my teeth, and drink a glass of warm milk before school.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData) {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Road Safety, Assessment',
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
