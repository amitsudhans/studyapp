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

class Class3Chapter11ChandaMamaSeeder extends Seeder
{
    /**
     * Seed the 30-mark (24 questions across Sections A, B, C) CBSE assessment
     * ("Chanda Mama Counts the Stars, Assessment") under CBSE/NCERT -> Class 3 -> English -> Chapter 11: Chanda Mama Counts the Stars.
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
            ['name' => 'Chapter 11: Chanda Mama Counts the Stars', 'subject_id' => $subject->id],
            ['standard_id' => $standard->id, 'syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (5 Marks)\n"
            .'Every evening, a friendly moon appears in the sky, sometimes looking like a full round plate and sometimes shaped like a thin curve. '
            .'One night, he tried counting all the bright stars above him, but there were far too many to keep track of. '
            .'He gave a big yawn, closed his eyes, and drifted off to sleep before morning arrived. '
            .'When he woke up the next evening, he smiled gently at the shining stars and the children playing below.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (5 Marks)\n"
            .'On a cool night, Aryan and his sister Diya stood on their terrace to watch the sky. '
            .'Diya pointed up and said, "Look, the bright moon is there in the sky!" '
            .'Aryan held his small notebook right here in his hand and wrote down a few words about the night sky. '
            .'Together, they enjoyed the quiet breeze before going indoors.';

        $questionsData = [
            // Section A — Passage 1 (5 x 1 = 5)
            [
                'name' => 'When does the friendly moon appear in the sky?',
                'description' => $passage1,
                'marks' => 1,
                'solution' => 'Every evening, the friendly moon appears in the sky.',
                'options' => [
                    ['Every afternoon', false],
                    ['Every evening', true],
                    ['Only on rainy mornings', false],
                    ['At noon', false],
                ],
            ],
            [
                'name' => 'Why could he not keep track of all the stars?',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'There were far too many stars to keep track of.',
                'options' => [
                    ['Because there were far too many stars', true],
                    ['Because it was daytime', false],
                    ['Because clouds hid the sky', false],
                    ['Because he forgot how to count', false],
                ],
            ],
            [
                'name' => 'What did he do before morning arrived?',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'He gave a big yawn, closed his eyes, and drifted off to sleep.',
                'options' => [
                    ['He sang a loud song', false],
                    ['He yawned, closed his eyes, and drifted off to sleep', true],
                    ['He played with kites', false],
                    ['He wrote in a notebook', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: When he woke up the next evening, he smiled _______ at the shining stars.',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'He smiled gently at the shining stars.',
                'options' => [
                    ['gently', true],
                    ['angrily', false],
                    ['loudly', false],
                    ['sadly', false],
                ],
            ],
            [
                'name' => 'State True or False: The moon has the exact same shape every single night.',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'False — sometimes it looks like a full round plate and sometimes like a thin curve.',
                'options' => [
                    ['True', false],
                    ['False (sometimes it is round and sometimes a thin curve)', true],
                ],
            ],

            // Section A — Passage 2 (5 x 1 = 5)
            [
                'name' => 'Where did Aryan and Diya stand to watch the sky?',
                'description' => $passage2,
                'marks' => 1,
                'solution' => 'Aryan and Diya stood on their terrace to watch the sky.',
                'options' => [
                    ['On their terrace', true],
                    ['Inside a classroom', false],
                    ['At a bus stand', false],
                    ['Under a banyan tree', false],
                ],
            ],
            [
                'name' => 'What did Diya point up to show?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'Diya pointed up to show the bright moon in the sky.',
                'options' => [
                    ['A red toy train', false],
                    ['The bright moon in the sky', true],
                    ['A green caterpillar', false],
                    ['A yellow sunflower', false],
                ],
            ],
            [
                'name' => 'What did Aryan hold in his hand?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'Aryan held his small notebook right here in his hand.',
                'options' => [
                    ['A spinning top', false],
                    ['His small notebook', true],
                    ['A blue umbrella', false],
                    ['A tin of laddoos', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Together, they enjoyed the quiet _______ before going indoors.',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'They enjoyed the quiet breeze before going indoors.',
                'options' => [
                    ['breeze', true],
                    ['thunder', false],
                    ['traffic', false],
                    ['crowd', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: Why did Aryan write in his notebook?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'Aryan wrote down a few words about the night sky.',
                'options' => [
                    ['To note down a few words about the night sky', true],
                    ['To pack his lunchbox for school', false],
                    ['To paint a wooden chair', false],
                ],
            ],

            // Section B — Grammar & Vocabulary (12 x 1 = 12)
            [
                'name' => "Using 'here' or 'there': Fill in the blank: I am holding my pencil _______ in my hand.",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Something right with us uses "here".',
                'options' => [
                    ['here', true],
                    ['there', false],
                ],
            ],
            [
                'name' => "Using 'here' or 'there': Fill in the blank: The stars are shining far _______ in the sky.",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Something far away uses "there".',
                'options' => [
                    ['here', false],
                    ['there', true],
                ],
            ],
            [
                'name' => "Using 'here' or 'there': Fill in the blank: This is my desk. I keep my book _______.",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"This is my desk" indicates closeness, so we use "here".',
                'options' => [
                    ['here', true],
                    ['there', false],
                ],
            ],
            [
                'name' => "Using 'here' or 'there': Fill in the blank: Point to the bird sitting _______ on that high branch.",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Pointing to something at a distance ("that high branch") uses "there".',
                'options' => [
                    ['here', false],
                    ['there', true],
                ],
            ],
            [
                'name' => 'Can Be Counted Easily vs. Too Many to Be Counted: Fingers on your hand — which group does it belong to?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Fingers on your hand (10) can be counted easily.',
                'options' => [
                    ['Can be counted easily', true],
                    ['Too many to be counted', false],
                ],
            ],
            [
                'name' => 'Can Be Counted Easily vs. Too Many to Be Counted: Stars in the sky — which group does it belong to?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'There are countless stars in the sky, so they are too many to be counted.',
                'options' => [
                    ['Can be counted easily', false],
                    ['Too many to be counted', true],
                ],
            ],
            [
                'name' => 'Can Be Counted Easily vs. Too Many to Be Counted: Pencils in your pencil box — which group does it belong to?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Pencils in a pencil box can be counted easily.',
                'options' => [
                    ['Can be counted easily', true],
                    ['Too many to be counted', false],
                ],
            ],
            [
                'name' => 'Can Be Counted Easily vs. Too Many to Be Counted: Hairs on your head — which group does it belong to?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Hairs on your head are too many to be counted.',
                'options' => [
                    ['Can be counted easily', false],
                    ['Too many to be counted', true],
                ],
            ],
            [
                'name' => 'Night Sky Words: Which pair of things can you see in the sky at night?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'The moon and stars are seen in the night sky.',
                'options' => [
                    ['Moon and stars', true],
                    ['Sun and rainbow', false],
                    ['Buses and bicycles', false],
                    ['Tables and chairs', false],
                ],
            ],
            [
                'name' => 'Moon Shapes: Which of these is a shape the moon can have?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'The moon can look round (full moon) or crescent (thin curve).',
                'options' => [
                    ['Round or crescent', true],
                    ['Square or triangle', false],
                    ['Cube or cone', false],
                    ['Rectangle only', false],
                ],
            ],
            [
                'name' => 'Complete the Line: Fill in the blank in a child\'s speech: "Look how bright and _______ the full moon is tonight!"',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Round" (or "big") completes the description of a full moon.',
                'options' => [
                    ['round', true],
                    ['square', false],
                    ['noisy', false],
                    ['salty', false],
                ],
            ],
            [
                'name' => 'Punctuation: Add a full stop (.) or question mark (?) at the end: Can you count all the stars in the sky',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Can you count all the stars in the sky?" is a question, so it ends with (?).',
                'options' => [
                    ['.', false],
                    ['?', true],
                    [',', false],
                    [':', false],
                ],
            ],

            // Section C — Creative & Functional Writing (2 x 4 = 8)
            [
                'name' => 'Short Conversation (4 Marks): Choose the best four short lines of dialogue between two friends looking at the full moon and stars at night.',
                'description' => 'Section C — Creative & Functional Writing (4 Marks)',
                'marks' => 4,
                'solution' => 'The dialogue shows two friends talking naturally about the bright full moon and twinkling stars.',
                'options' => [
                    ['Aryan: Look up, Diya! The full moon is glowing like a silver plate. Diya: Yes, and so many stars are twinkling around it! Aryan: Can we count all of them? Diya: No, there are far too many to count!', true],
                    ['Rohan: Where is my red pencil? Meera: It is inside your school bag under the desk.', false],
                    ['Teacher: Open your English book to page ten. Students: Yes, ma am, we are ready.', false],
                    ['Shopkeeper: How many bananas do you want? Buyer: Please give me six ripe bananas.', false],
                ],
            ],
            [
                'name' => 'Craft Steps — Making a Moon & Star Craft (4 Marks): Choose the best four-sentence sequence using paper/cardboard, thread, and glue.',
                'description' => 'Section C — Creative & Functional Writing (4 Marks)',
                'marks' => 4,
                'solution' => 'The sequence clearly describes cutting shapes from cardboard, colouring, tying thread, and hanging the wind chime.',
                'options' => [
                    ['First, cut out a round sun, a crescent moon, and stars from thick cardboard. Next, colour them with bright yellow and silver. Then, tie pieces of thread to each shape with glue. Finally, hang them together to make a wind chime!', true],
                    ['Yesterday we visited a fruit garden and ate sweet mangoes and ripe guavas.', false],
                    ['A hen lays eggs and a cow gives us milk. A dog guards our home.', false],
                    ['Monday, Tuesday, Wednesday, Thursday. Red, yellow, green, blue.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData) {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Chanda Mama Counts the Stars, Assessment',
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
