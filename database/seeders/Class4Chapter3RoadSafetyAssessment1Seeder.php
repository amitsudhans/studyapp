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

class Class4Chapter3RoadSafetyAssessment1Seeder extends Seeder
{
    /**
     * Seed the 30-mark (24 questions across Sections A, B, C) CBSE assessment
     * ("Road Safety, Assessment-1") under CBSE/NCERT -> Class 4 -> English -> Chapter 3: Road Safety.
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
            ."Near Rohan's school, there is a clear sign warning drivers to slow down because children cross the street. "
            ."Rohan always walks on the side path meant for walkers and holds his mother's hand when crossing busy lanes. "
            .'Even when he is in a hurry, he waits for the right signal instead of dashing across.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (5 Marks)\n"
            .'A group of Grade 4 students prepared a poster on road safety for their school noticeboard. '
            .'Their poster reminded everyone not to play near moving vehicles, not to wear earphones near traffic, and to use reflective badges after dark. '
            .'Many younger pupils stopped to read the poster and smiled.';

        $questionsData = [
            // Section A — Passage 1 (5 x 1 = 5)
            [
                'name' => 'Where is the sign warning drivers to slow down?',
                'description' => $passage1,
                'marks' => 1,
                'solution' => "There is a clear sign near Rohan's school warning drivers to slow down.",
                'options' => [
                    ['Inside the school library', false],
                    ["Near Rohan's school", true],
                    ['At the railway station', false],
                    ['Behind the market', false],
                ],
            ],
            [
                'name' => 'Where does Rohan always walk?',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'Rohan always walks on the side path meant for walkers.',
                'options' => [
                    ['On the side path meant for walkers', true],
                    ['In the middle of the street', false],
                    ['On a wooden fence', false],
                    ['Across the flowerbeds', false],
                ],
            ],
            [
                'name' => 'Who does Rohan hold hands with when crossing busy lanes?',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => "Rohan holds his mother's hand when crossing busy lanes.",
                'options' => [
                    ['His classmate', false],
                    ['His mother', true],
                    ['A bus driver', false],
                    ['A shopkeeper', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Even when he is in a hurry, he waits for the right _______ instead of dashing across.',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'He waits for the right signal instead of dashing across.',
                'options' => [
                    ['signal', true],
                    ['bicycle', false],
                    ['bell', false],
                    ['cloud', false],
                ],
            ],
            [
                'name' => 'State True or False: Rohan ignores traffic signals whenever he feels rushed.',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'False — even when he is in a hurry, he waits for the right signal.',
                'options' => [
                    ['True', false],
                    ['False (even in a hurry, he waits for the right signal)', true],
                ],
            ],

            // Section A — Passage 2 (5 x 1 = 5)
            [
                'name' => 'What did the Grade 4 students prepare for their school noticeboard?',
                'description' => $passage2,
                'marks' => 1,
                'solution' => 'They prepared a poster on road safety for their school noticeboard.',
                'options' => [
                    ['A poster on road safety', true],
                    ['A tray of laddoos', false],
                    ['A paper boat', false],
                    ['A storybook about lions', false],
                ],
            ],
            [
                'name' => 'Name any two things the poster reminded people not to do near traffic.',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'It reminded everyone not to play near moving vehicles and not to wear earphones near traffic.',
                'options' => [
                    ['Not to play near moving vehicles and not to wear earphones', true],
                    ['Not to carry school bags or water bottles', false],
                    ['Not to look right or left', false],
                    ['Not to walk on the footpath', false],
                ],
            ],
            [
                'name' => 'What did the poster advise using after dark?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'The poster advised using reflective badges after dark.',
                'options' => [
                    ['Dark black umbrellas', false],
                    ['Reflective badges', true],
                    ['Paper masks', false],
                    ['Wooden whistles', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Many younger pupils stopped to read the _______ and smiled.',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'Many younger pupils stopped to read the poster and smiled.',
                'options' => [
                    ['poster', true],
                    ['newspaper', false],
                    ['menu', false],
                    ['ticket', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: Why do people wear reflective stickers or badges in the dark?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'People wear reflective badges in the dark so drivers can see them clearly.',
                'options' => [
                    ['So drivers can see them clearly', true],
                    ['To make their shoes heavier', false],
                    ['To block road signs', false],
                ],
            ],

            // Section B — Grammar & Vocabulary (12 x 1 = 12)
            [
                'name' => 'Countable (C) or Uncountable (U): Write C or U for "cars".',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Cars can be counted (one car, two cars), so it is Countable (C).',
                'options' => [
                    ['Countable (C)', true],
                    ['Uncountable (U)', false],
                ],
            ],
            [
                'name' => 'Countable (C) or Uncountable (U): Write C or U for "speed".',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Speed" cannot be counted as one speed, two speeds, so it is Uncountable (U).',
                'options' => [
                    ['Countable (C)', false],
                    ['Uncountable (U)', true],
                ],
            ],
            [
                'name' => 'Countable (C) or Uncountable (U): Write C or U for "bicycles".',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Bicycles can be counted, so it is Countable (C).',
                'options' => [
                    ['Countable (C)', true],
                    ['Uncountable (U)', false],
                ],
            ],
            [
                'name' => 'Countable (C) or Uncountable (U): Write C or U for "fuel".',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Fuel" is Uncountable (U).',
                'options' => [
                    ['Countable (C)', false],
                    ['Uncountable (U)', true],
                ],
            ],
            [
                'name' => 'Countable (C) or Uncountable (U): Write C or U for "sugar" (in a recipe).',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Sugar" is Uncountable (U).',
                'options' => [
                    ['Countable (C)', false],
                    ['Uncountable (U)', true],
                ],
            ],
            [
                'name' => 'Countable (C) or Uncountable (U): Write C or U for "ice cubes" (in a recipe).',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Ice cubes can be counted (one ice cube, two ice cubes), so it is Countable (C).',
                'options' => [
                    ['Countable (C)', true],
                    ['Uncountable (U)', false],
                ],
            ],
            [
                'name' => 'Road Sign Meaning: What does a "School Ahead" sign remind drivers to do?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"School Ahead" reminds drivers to slow down and watch out for crossing children.',
                'options' => [
                    ['Slow down and watch for crossing children', true],
                    ['Speed up quickly', false],
                    ['Honk loudly near the gate', false],
                    ['Park on the footpath', false],
                ],
            ],
            [
                'name' => 'Road Sign Meaning: What does a "No Littering" sign tell people to do?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"No Littering" tells people not to throw waste or garbage on the street.',
                'options' => [
                    ['Do not throw waste or garbage on the street', true],
                    ['Throw wrappers out of the window', false],
                    ['Run across the zebra crossing', false],
                    ['Turn left at the signal', false],
                ],
            ],
            [
                'name' => 'Safe or Unsafe: Classify "Walking on the footpath" as Safe or Unsafe.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Walking on the footpath keeps pedestrians away from moving vehicles and is Safe.',
                'options' => [
                    ['Safe', true],
                    ['Unsafe', false],
                ],
            ],
            [
                'name' => 'Safe or Unsafe: Classify "Playing on the road" as Safe or Unsafe.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Playing on a road with moving traffic is Unsafe.',
                'options' => [
                    ['Safe', false],
                    ['Unsafe', true],
                ],
            ],
            [
                'name' => 'Vocabulary: What does "distract" mean?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Distract" means to take away attention.',
                'options' => [
                    ['take away attention', true],
                    ['paint a zebra line', false],
                ],
            ],
            [
                'name' => 'Punctuation: Add a full stop (.) or question mark (?) at the end: We must stay alert near busy roads',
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
                'name' => 'Letter / Message to Traffic Police (4 Marks): Choose the best 4–5 sentence message thanking traffic police and sharing how you stay safe on the street.',
                'description' => 'Section C — Creative & Functional Writing (4 Marks)',
                'marks' => 4,
                'solution' => 'The message warmly thanks traffic police officers and states safe road habits.',
                'options' => [
                    ['Dear Traffic Police Officers, thank you for working hard in hot sun and heavy rain to guide traffic safely. You help us reach school without danger. I always walk on the footpath and cross at the zebra crossing.', true],
                    ['My school bag is red and green. I keep two pencils and an eraser inside it.', false],
                    ['A train runs on iron tracks. A bus has four wheels. Boats sail on water.', false],
                    ['Monday, Tuesday, Wednesday, Thursday. Apple, banana, orange, mango.', false],
                ],
            ],
            [
                'name' => 'Short Paragraph — Safe vs. Unsafe Habits (4 Marks): Choose the best 4–5 sentence paragraph contrasting safe road habits with unsafe habits around traffic.',
                'description' => 'Section C — Creative & Functional Writing (4 Marks)',
                'marks' => 4,
                'solution' => 'The paragraph clearly contrasts safe road habits with unsafe habits around traffic.',
                'options' => [
                    ['Safe habits protect us near busy roads. Walking on the footpath, waiting for the green signal, and wearing reflective stickers at dusk keep us safe. Playing on the road or wearing earphones near traffic is unsafe. Staying alert saves lives.', true],
                    ['Yesterday we visited our uncle farm and saw golden grain stacked near the barn.', false],
                    ['A hen lays eggs and a cow gives us milk. A dog guards our home.', false],
                    ['I wake up early, brush my teeth, and drink a glass of warm milk before school.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData) {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Road Safety, Assessment-1',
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
