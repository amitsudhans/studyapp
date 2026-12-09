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

class Class3Chapter10NightAssessment1Seeder extends Seeder
{
    /**
     * Seed the 30-mark (24 questions across Sections A, B, C) CBSE assessment
     * ("Night, Assessment-1") under CBSE/NCERT -> Class 3 -> English -> Chapter 10: Night.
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
            ['name' => 'Chapter 10: Night', 'subject_id' => $subject->id],
            ['standard_id' => $standard->id, 'syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (5 Marks)\n"
            .'After a brief summer shower, Nitin stepped out into the courtyard and spotted a curved rainbow stretching across the soft clouds. '
            .'White clouds drifted slowly while cool air blew past the garden plants. '
            .'Nitin called his sister out to look at the colourful arch before it faded away.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (5 Marks)\n"
            .'Tanya loves looking up at the sky before going to sleep. On clear nights, she counts twinkling stars and watches the moon glide past thin clouds. '
            .'When she wakes up early in the morning, warm rays of light greet her room, and she feels ready for a brand-new day.';

        $questionsData = [
            // Section A — Passage 1 (5 x 1 = 5)
            [
                'name' => 'When did Nitin step out into the courtyard?',
                'description' => $passage1,
                'marks' => 1,
                'solution' => 'Nitin stepped out into the courtyard after a brief summer shower.',
                'options' => [
                    ['Late at midnight', false],
                    ['After a brief summer shower', true],
                    ['Before leaving for school', false],
                    ['During a snowstorm', false],
                ],
            ],
            [
                'name' => 'What did Nitin spot stretching across the soft clouds?',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'Nitin spotted a curved rainbow stretching across the soft clouds.',
                'options' => [
                    ['A curved rainbow', true],
                    ['A paper kite', false],
                    ['A bright shooting star', false],
                    ['A flock of parrots', false],
                ],
            ],
            [
                'name' => 'Who did Nitin call out to see the rainbow?',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'Nitin called his sister out to look at the colourful arch.',
                'options' => [
                    ['His grandfather', false],
                    ['His sister', true],
                    ['His teacher', false],
                    ['His neighbour', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: White clouds drifted slowly while _______ air blew past the plants.',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'White clouds drifted slowly while cool air blew past the garden plants.',
                'options' => [
                    ['hot', false],
                    ['cool', true],
                    ['dusty', false],
                    ['heavy', false],
                ],
            ],
            [
                'name' => 'State True or False: The rainbow stayed in the sky for a whole week without fading.',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'False — Nitin called his sister out to see it before it faded away.',
                'options' => [
                    ['True', false],
                    ['False (it faded away after a short while)', true],
                ],
            ],

            // Section A — Passage 2 (5 x 1 = 5)
            [
                'name' => 'When does Tanya like looking up at the sky before sleeping?',
                'description' => $passage2,
                'marks' => 1,
                'solution' => 'On clear nights, she counts twinkling stars and watches the moon.',
                'options' => [
                    ['On clear nights', true],
                    ['At noon during lunch', false],
                    ['During a heavy storm', false],
                    ['Inside the school bus', false],
                ],
            ],
            [
                'name' => 'What does Tanya watch glide past thin clouds on clear nights?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'Tanya watches the moon glide past thin clouds.',
                'options' => [
                    ['The sun', false],
                    ['The moon', true],
                    ['A rainbow', false],
                    ['A kite', false],
                ],
            ],
            [
                'name' => "What greets Tanya's room when she wakes up early in the morning?",
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'Warm rays of light greet her room when she wakes up early.',
                'options' => [
                    ['Warm rays of light', true],
                    ['Cold raindrops', false],
                    ['Loud thunder', false],
                    ['Dark shadows', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: On clear nights, she counts twinkling _______.',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'On clear nights, she counts twinkling stars.',
                'options' => [
                    ['clouds', false],
                    ['stars', true],
                    ['birds', false],
                    ['kites', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: How does Tanya feel when morning light greets her room?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'She feels ready for a brand-new day.',
                'options' => [
                    ['Ready for a brand-new day', true],
                    ['Afraid of her school bag', false],
                    ['Hungry for dinner', false],
                ],
            ],

            // Section B — Grammar & Vocabulary (12 x 1 = 12)
            [
                'name' => 'In the Sky or Not: Which word is found in the sky? (rainbow, eraser, pencil)',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'A rainbow is seen in the sky.',
                'options' => [
                    ['rainbow', true],
                    ['eraser', false],
                    ['pencil', false],
                    ['ruler', false],
                ],
            ],
            [
                'name' => 'In the Sky or Not: Which word is found in the sky? (sun, bread, shoe)',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'The sun is seen in the sky.',
                'options' => [
                    ['sun', true],
                    ['bread', false],
                    ['shoe', false],
                    ['plate', false],
                ],
            ],
            [
                'name' => 'In the Sky or Not: Which word is found in the sky? (cup, stars, bag)',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Stars are seen in the sky.',
                'options' => [
                    ['cup', false],
                    ['stars', true],
                    ['bag', false],
                    ['chair', false],
                ],
            ],
            [
                'name' => "Compound Words with 'Sun': Join Sun + light to make one word.",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Sun + light = Sunlight.',
                'options' => [
                    ['Sunlight', true],
                    ['Sunrise', false],
                    ['Sunset', false],
                    ['Sunday', false],
                ],
            ],
            [
                'name' => "Compound Words with 'Sun': Join Sun + rays to make one word.",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Sun + rays = Sunrays.',
                'options' => [
                    ['Sunlight', false],
                    ['Sunrays', true],
                    ['Sunflower', false],
                    ['Sunset', false],
                ],
            ],
            [
                'name' => "Compound Words with 'Sun': Join Sun + day to make one word.",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Sun + day = Sunday.',
                'options' => [
                    ['Sunrise', false],
                    ['Sunset', false],
                    ['Sunday', true],
                    ['Sunlight', false],
                ],
            ],
            [
                'name' => 'Initial Blend (st): Fill in the blank (stair, storm, stick): A strong _______ brought rain and wind.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Storm" starts with "st" and brings rain and wind.',
                'options' => [
                    ['stair', false],
                    ['storm', true],
                    ['stick', false],
                    ['star', false],
                ],
            ],
            [
                'name' => 'Initial Blend (sp): Fill in the blank (splash, spoon, spin): The stone made a big _______ in the pond.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Splash" starts with "sp" and happens when a stone falls in water.',
                'options' => [
                    ['splash', true],
                    ['spoon', false],
                    ['spin', false],
                    ['spark', false],
                ],
            ],
            [
                'name' => 'Initial Blend (sk): Fill in the blank (skate, sky, skin): Rohan likes to _______ in the park.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Skate" starts with "sk" and is an activity Rohan can do in the park.',
                'options' => [
                    ['skate', true],
                    ['sky', false],
                    ['skin', false],
                    ['skirt', false],
                ],
            ],
            [
                'name' => 'Time of Day: Which comes after sunset—night or morning?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Night comes right after sunset.',
                'options' => [
                    ['night', true],
                    ['morning', false],
                ],
            ],
            [
                'name' => 'Clue Guessing ("I Spy"): I spy something yellow in the garden that turns its face toward the sun. What is it?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'A sunflower is yellow and turns toward the sun.',
                'options' => [
                    ['A sunflower', true],
                    ['A blue umbrella', false],
                    ['A wooden bench', false],
                    ['A paper boat', false],
                ],
            ],
            [
                'name' => 'Punctuation: Add a full stop (.) or question mark (?) at the end: I see a bright rainbow in the sky',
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
                'name' => 'What We See in the Sky (4 Marks): Choose the best four simple sentences about things we see in the sky during the day or at night.',
                'description' => 'Section C — Creative & Functional Writing (4 Marks)',
                'marks' => 4,
                'solution' => 'The paragraph clearly describes sky sights during day and night.',
                'options' => [
                    ['During the day, we see the bright sun and soft white clouds in the blue sky. Sometimes we also spot birds flying high or a rainbow after rain. At night, the sky becomes dark and cool. We see the glowing moon and many twinkling stars.', true],
                    ['My pencil box is red and green. I keep two erasers and a sharpener inside it.', false],
                    ['We went to the market and bought fresh mangoes, bananas, and sweet guavas.', false],
                    ['A train runs on iron tracks. A bus has four wheels. Boats sail on the pond.', false],
                ],
            ],
            [
                'name' => 'Short Paragraph — A Rainy or Cloudy Day (4 Marks): Choose the best 4–5 sentence paragraph about clouds, rain, or a rainbow and what you like to do on such a day.',
                'description' => 'Section C — Creative & Functional Writing (4 Marks)',
                'marks' => 4,
                'solution' => 'The paragraph clearly describes a rainy/cloudy day, rainbow, and fun activities.',
                'options' => [
                    ['On a cloudy afternoon, cool winds blow and dark clouds fill the sky. Soon, gentle raindrops begin to fall on the trees and rooftops. I like to make colourful paper boats and float them in puddles. After the rain stops, I love looking for a bright rainbow.', true],
                    ['Yesterday we visited our uncle farm and saw golden grain stacked near the barn.', false],
                    ['A hen lays eggs and a cow gives us milk. A dog guards our home.', false],
                    ['Monday, Tuesday, Wednesday, Thursday. Apple, banana, orange, mango.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData) {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Night, Assessment-1',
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
