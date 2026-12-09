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

class Class4Chapter7FitBodyAssessment1Seeder extends Seeder
{
    /**
     * Seed the 50-mark (32 questions across Sections A, B, C) CBSE assessment
     * ("Fit Body, Fit Mind, Fit Nation, Assessment-1") under CBSE/NCERT -> Class 4 -> English -> Chapter 7: Fit Body, Fit Mind, Fit Nation.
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
            ['name' => 'Chapter 7: Fit Body, Fit Mind, Fit Nation', 'subject_id' => $subject->id],
            ['standard_id' => $standard->id, 'syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (8 Marks)\n"
            .'On a bright morning, Tariq pedalled swiftly along the park track and smiled as he reached the finish line ahead of his classmates. '
            .'Later, he joined his sister Sonal, who was singing a cheerful tune while keeping time with gentle hand movements. '
            .'Both of them loved spending time outdoors and staying active together.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (7 Marks)\n"
            .'Class 4 organised a fun morning of games and healthy snacks. '
            .'Some pupils played relay races in the courtyard, while others formed a circle to sing songs in rhythm. '
            .'Afterward, the class prepared a colourful fruit bowl without using fire and shared it happily.';

        $questionsData = [
            // Section A — Passage 1 (8 Marks)
            [
                'name' => 'Where did Tariq pedal along in the morning? (2 Marks)',
                'description' => $passage1,
                'marks' => 2,
                'solution' => 'Tariq pedalled swiftly along the park track in the morning.',
                'options' => [
                    ['Along the park track', true],
                    ['Inside the school library', false],
                    ['Across a sandy desert', false],
                    ['On a wooden bridge', false],
                ],
            ],
            [
                'name' => 'What was his sister Sonal doing later? (2 Marks)',
                'description' => 'Section A — Passage 1',
                'marks' => 2,
                'solution' => 'Sonal was singing a cheerful tune while keeping time with gentle hand movements.',
                'options' => [
                    ['Painting a poster indoors', false],
                    ['Singing a cheerful tune with gentle hand movements', true],
                    ['Reading a thick dictionary', false],
                    ['Sleeping under a tree', false],
                ],
            ],
            [
                'name' => 'What did Tariq and Sonal both love doing together? (2 Marks)',
                'description' => 'Section A — Passage 1',
                'marks' => 2,
                'solution' => 'Both of them loved spending time outdoors and staying active together.',
                'options' => [
                    ['Spending time outdoors and staying active together', true],
                    ['Watching television all afternoon', false],
                    ['Staying indoors without talking', false],
                    ['Sitting quietly in a dark room', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Tariq pedalled _______ along the park track.',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'Tariq pedalled swiftly along the park track.',
                'options' => [
                    ['swiftly', true],
                    ['angrily', false],
                    ['sleepily', false],
                    ['sadly', false],
                ],
            ],
            [
                'name' => 'State True or False: Tariq felt sad when he reached the finish line.',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'False — Tariq smiled as he reached the finish line ahead of his classmates.',
                'options' => [
                    ['True', false],
                    ['False (he smiled as he reached the finish line)', true],
                ],
            ],

            // Section A — Passage 2 (7 Marks)
            [
                'name' => 'What did some pupils play in the courtyard? (2 Marks)',
                'description' => $passage2,
                'marks' => 2,
                'solution' => 'Some pupils played relay races in the courtyard.',
                'options' => [
                    ['Relay races', true],
                    ['Chess matches', false],
                    ['Video games', false],
                    ['Hide-and-seek indoors', false],
                ],
            ],
            [
                'name' => 'What did the pupils in the circle do? (2 Marks)',
                'description' => 'Section A — Passage 2',
                'marks' => 2,
                'solution' => 'They formed a circle to sing songs in rhythm.',
                'options' => [
                    ['They sang songs in rhythm', true],
                    ['They drew maps silently', false],
                    ['They packed school bags', false],
                    ['They went home early', false],
                ],
            ],
            [
                'name' => 'How did the class prepare the colourful fruit bowl? (2 Marks)',
                'description' => 'Section A — Passage 2',
                'marks' => 2,
                'solution' => 'The class prepared the colourful fruit bowl without using fire.',
                'options' => [
                    ['Without using fire', true],
                    ['By baking it in an oven', false],
                    ['By frying it on a stove', false],
                    ['By boiling it in a kettle', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: How did the students share the fruit bowl?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'They shared it happily.',
                'options' => [
                    ['Happily', true],
                    ['Secretly', false],
                    ['Angrily', false],
                ],
            ],

            // Section B — Grammar & Vocabulary (20 x 1 = 20)
            [
                'name' => 'Adjectives (Describing Words): Fill in the blank (cheerful, swift, green): A _______ runner crossed the track first.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Swift" means fast and describes the runner who finished first.',
                'options' => [
                    ['cheerful', false],
                    ['swift', true],
                    ['green', false],
                    ['salty', false],
                ],
            ],
            [
                'name' => 'Adjectives: Fill in the blank (cheerful, rocky, blue): The _______ children sang together in the garden.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Cheerful" describes the happy children singing together.',
                'options' => [
                    ['cheerful', true],
                    ['rocky', false],
                    ['blue', false],
                    ['heavy', false],
                ],
            ],
            [
                'name' => 'Adjectives: Fill in the blank (rocky, healthy, blue): Climbing the _______ slope needed careful steps.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Rocky" describes an uneven slope full of stones.',
                'options' => [
                    ['rocky', true],
                    ['healthy', false],
                    ['blue', false],
                    ['sweet', false],
                ],
            ],
            [
                'name' => 'Adjectives: Fill in the blank (green, blue, swift): Birds flew across the bright _______ sky.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'The bright sky is "blue".',
                'options' => [
                    ['green', false],
                    ['blue', true],
                    ['swift', false],
                    ['loud', false],
                ],
            ],
            [
                'name' => 'Adjectives: Fill in the blank (healthy, green, rocky): Tall _______ trees gave shade to the players.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Trees with leaves are "green".',
                'options' => [
                    ['healthy', false],
                    ['green', true],
                    ['rocky', false],
                    ['square', false],
                ],
            ],
            [
                'name' => 'Add a Suitable Adjective: Choose a fitting describing word before "baby".',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Little" (or "smiling") is a fitting describing word before baby.',
                'options' => [
                    ['little', true],
                    ['rocky', false],
                    ['wooden', false],
                    ['salty', false],
                ],
            ],
            [
                'name' => 'Double-Letter Words: Choose a word with double letters for an item found in a kitchen.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Glass" (ss) or "bottle" (tt) / "spoon" (oo) has double letters.',
                'options' => [
                    ['glass', true],
                    ['fork', false],
                    ['knife', false],
                    ['pan', false],
                ],
            ],
            [
                'name' => 'Double-Letter Words: Choose a word with double letters that names a place or thing around school/home.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Bell" (ll) or "class" (ss) has double letters.',
                'options' => [
                    ['bell', true],
                    ['desk', false],
                    ['pen', false],
                    ['mat', false],
                ],
            ],
            [
                'name' => 'Double-Letter Words: Fill in the blank (grass, little, sunny): The players sat on the soft green _______ to rest.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Grass" (ss) is soft and green.',
                'options' => [
                    ['grass', true],
                    ['little', false],
                    ['sunny', false],
                    ['bell', false],
                ],
            ],
            [
                'name' => 'Double-Letter Words: Which word has double letters and means a sweet red fruit?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Apple" has double "p" (pp).',
                'options' => [
                    ['apple', true],
                    ['mango', false],
                    ['plum', false],
                    ['pear', false],
                ],
            ],
            [
                'name' => 'Rhyming Words: Which word rhymes with "guitar"?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Sitar" (and "star") rhymes with "guitar".',
                'options' => [
                    ['sitar', true],
                    ['flute', false],
                    ['tabla', false],
                    ['drum', false],
                ],
            ],
            [
                'name' => 'Rhyming Words: Which word rhymes with "joy"?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Boy" (and "toy") rhymes with "joy".',
                'options' => [
                    ['boy', true],
                    ['run', false],
                    ['tree', false],
                    ['ball', false],
                ],
            ],
            [
                'name' => 'Rhyming Words: Which word rhymes with "pace"?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Grace" rhymes with "pace".',
                'options' => [
                    ['grace', true],
                    ['song', false],
                    ['park', false],
                    ['foot', false],
                ],
            ],
            [
                'name' => 'Rhyming Words: Which word rhymes with "tune"?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Moon" rhymes with "tune".',
                'options' => [
                    ['moon', true],
                    ['star', false],
                    ['bell', false],
                    ['track', false],
                ],
            ],
            [
                'name' => 'Word Meaning: What does "rhythm" mean?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Rhythm" means a regular, repeated pattern of sound or movement.',
                'options' => [
                    ['a regular, repeated pattern of sound or movement', true],
                    ['a broken pencil', false],
                ],
            ],
            [
                'name' => 'Word Meaning: What does "pace" mean?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Pace" means speed or rate of movement.',
                'options' => [
                    ['speed or rate of movement', true],
                    ['a tall building', false],
                ],
            ],
            [
                'name' => 'Word Meaning: What does "graceful" mean?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Graceful" means moving smoothly and with elegance.',
                'options' => [
                    ['moving smoothly and with elegance', true],
                    ['noisy and careless', false],
                ],
            ],
            [
                'name' => 'Word Meaning: What does "rocky" mean?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Rocky" means full of stones/rocks or uneven.',
                'options' => [
                    ['full of stones/rocks or uneven', true],
                    ['sweet like honey', false],
                ],
            ],
            [
                'name' => 'Sports Awareness: Which international sports event celebrates athletes with physical challenges?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'The Paralympic Games is an international sports event for athletes with disabilities.',
                'options' => [
                    ['Paralympic Games', true],
                    ['Cooking Fair', false],
                    ['Book Exhibition', false],
                    ['Flower Show', false],
                ],
            ],
            [
                'name' => 'Punctuation: Add a full stop (.) or question mark (?) at the end: Playing together brings joy to everyone',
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

            // Section C — Creative & Functional Writing (3 x 5 = 15)
            [
                'name' => 'Indoor vs. Outdoor Games (5 Marks): Choose the best 5–6 sentences comparing indoor games and outdoor games, and stating which you enjoy more.',
                'description' => 'Section C — Creative & Functional Writing (5 Marks)',
                'marks' => 5,
                'solution' => 'The paragraph clearly compares indoor and outdoor games and explains a preference.',
                'options' => [
                    ['Indoor games like ludo and chess are played inside and help us think well. Outdoor games like hockey and football are played in open grounds and make our bodies strong. I enjoy outdoor games more because fresh air and running with friends make me happy.', true],
                    ['My pencil box is blue and yellow. I keep two pencils and an eraser inside it.', false],
                    ['A train runs on iron tracks. A bus has four wheels. Boats sail on water.', false],
                    ['Monday, Tuesday, Wednesday, Thursday. Apple, banana, orange, mango.', false],
                ],
            ],
            [
                'name' => "A Quality That Starts with My Name's Letter (5 Marks): Choose the best five clear sentences describing a positive quality and how you show it.",
                'description' => 'Section C — Creative & Functional Writing (5 Marks)',
                'marks' => 5,
                'solution' => 'The paragraph clearly names a positive quality matching the initial letter and shows how it is practised daily.',
                'options' => [
                    ['My name is Kiran, and a positive quality starting with K is Kindness. I show kindness by sharing my pencils and snacks with classmates. At home, I help my grandmother water the plants and carry groceries. Being kind makes everyone around me smile.', true],
                    ['Yesterday we visited our uncle farm and saw golden grain stacked near the barn.', false],
                    ['A hen lays eggs and a cow gives us milk. A dog guards our home.', false],
                    ['I wake up early, brush my teeth, and drink a glass of warm milk before school.', false],
                ],
            ],
            [
                'name' => 'Making a Fireless Snack (5 Marks): Choose the best 5–6 sentences describing a healthy snack made without fire, its ingredients, and taste.',
                'description' => 'Section C — Creative & Functional Writing (5 Marks)',
                'marks' => 5,
                'solution' => 'The paragraph clearly describes a healthy no-fire fruit chaat/salad, its ingredients, and taste.',
                'options' => [
                    ['My favourite fireless snack is a fresh fruit bowl. I wash and mix banana slices, apple cubes, and sweet grapes in a clean bowl. Then I add a little lemon juice and a pinch of chaat masala. It tastes sweet, tangy, and very refreshing!', true],
                    ['First, turn on the gas stove and boil rice in a big metal cooker for twenty minutes.', false],
                    ['Zebras graze in the zoo. Lions roar in the forest. Six sparrows sit on a sack.', false],
                    ['Blue, red, green, yellow. Pencil, eraser, ruler, book. Sunday, Monday, Tuesday.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData) {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Fit Body, Fit Mind, Fit Nation, Assessment-1',
                    'syllabus_id' => $syllabus->id,
                    'standard_id' => $standard->id,
                    'subject_id' => $subject->id,
                    'chapter_id' => $chapter->id,
                ],
                [
                    'created_by' => $admin->id,
                    'type' => 1, // Timed: 1 Hour 30 Minutes (90 mins)
                    'duration' => 90,
                    'status' => 1,
                    'total_mark' => 50,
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
