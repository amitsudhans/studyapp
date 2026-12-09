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

class Class3Chapter10NightSeeder extends Seeder
{
    /**
     * Seed the 30-mark (24 questions across Sections A, B, C) CBSE assessment
     * ("Night, Assessment") under CBSE/NCERT -> Class 3 -> English -> Chapter 10: Night.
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
            .'When morning arrives, soft golden light spreads across the hills and rooftops. '
            .'Birds chirp in the branches, and flowers open their petals toward the warm sky. '
            .'Riya wakes up, stretches her arms, and looks out of her window to watch the bright morning glow. '
            .'She gets ready for school feeling fresh and cheerful.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (5 Marks)\n"
            .'At dusk, the bright ball in the sky slowly goes down behind the far hills. '
            .'The wind grows cool, and tiny lights begin to twinkle up above while a soft moon shines in the dark blue sky. '
            .'Kabir climbs into his cosy bed, listens to the quiet night, and falls fast asleep until the next day begins.';

        $questionsData = [
            // Section A — Passage 1 (5 x 1 = 5)
            [
                'name' => 'What spreads across the hills and rooftops when morning arrives?',
                'description' => $passage1,
                'marks' => 1,
                'solution' => 'Soft golden light spreads across the hills and rooftops when morning arrives.',
                'options' => [
                    ['Heavy dark clouds', false],
                    ['Soft golden light', true],
                    ['Cold grey fog', false],
                    ['Bright silver snow', false],
                ],
            ],
            [
                'name' => 'What do the flowers do toward the warm sky?',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'Flowers open their petals toward the warm sky.',
                'options' => [
                    ['They close their leaves', false],
                    ['They open their petals', true],
                    ['They fall to the ground', false],
                    ['They hide under rocks', false],
                ],
            ],
            [
                'name' => 'Where does Riya look to watch the morning glow?',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'Riya looks out of her window to watch the bright morning glow.',
                'options' => [
                    ['Inside her cupboard', false],
                    ['Out of her window', true],
                    ['Under her bed', false],
                    ['Behind the school gate', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Riya gets ready for school feeling fresh and _______.',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'Riya gets ready for school feeling fresh and cheerful.',
                'options' => [
                    ['sleepy', false],
                    ['cheerful', true],
                    ['angry', false],
                    ['tired', false],
                ],
            ],
            [
                'name' => 'State True or False: It stays completely dark and silent when morning arrives.',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'False — golden light spreads across the hills and birds chirp in the branches.',
                'options' => [
                    ['True', false],
                    ['False (golden light spreads and birds chirp in the branches)', true],
                ],
            ],

            // Section A — Passage 2 (5 x 1 = 5)
            [
                'name' => 'Where does the bright ball in the sky go at dusk?',
                'description' => $passage2,
                'marks' => 1,
                'solution' => 'At dusk, it slowly goes down behind the far hills.',
                'options' => [
                    ['Into a deep well', false],
                    ['Behind the far hills', true],
                    ['Inside a classroom', false],
                    ['Under a wooden bench', false],
                ],
            ],
            [
                'name' => 'What begins to twinkle up above as evening turns into night?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'Tiny lights (stars) begin to twinkle up above.',
                'options' => [
                    ['Tiny lights', true],
                    ['Paper kites', false],
                    ['Yellow leaves', false],
                    ['Red balloons', false],
                ],
            ],
            [
                'name' => 'What shines in the dark blue sky?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'A soft moon shines in the dark blue sky.',
                'options' => [
                    ['A bright rainbow', false],
                    ['A soft moon', true],
                    ['A golden kite', false],
                    ['A street lamp', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Kabir climbs into his _______ bed and falls fast asleep.',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'Kabir climbs into his cosy bed and falls fast asleep.',
                'options' => [
                    ['hard', false],
                    ['cosy', true],
                    ['wet', false],
                    ['broken', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: When does Kabir wake up again?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'Kabir falls fast asleep until the next day begins.',
                'options' => [
                    ['When the next day begins', true],
                    ['In the middle of the night', false],
                    ['Inside a closed cupboard', false],
                ],
            ],

            // Section B — Grammar & Vocabulary (12 x 1 = 12)
            [
                'name' => 'In the Sky or Not: Which word is found in the sky? (moon, bicycle, table)',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'The moon is found in the sky.',
                'options' => [
                    ['moon', true],
                    ['bicycle', false],
                    ['table', false],
                    ['chair', false],
                ],
            ],
            [
                'name' => 'In the Sky or Not: Which word is found in the sky? (shoe, stars, chair)',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Stars are found in the sky.',
                'options' => [
                    ['shoe', false],
                    ['stars', true],
                    ['chair', false],
                    ['desk', false],
                ],
            ],
            [
                'name' => 'In the Sky or Not: Which word is found in the sky? (clouds, monkey, spoon)',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Clouds are found in the sky.',
                'options' => [
                    ['clouds', true],
                    ['monkey', false],
                    ['spoon', false],
                    ['bucket', false],
                ],
            ],
            [
                'name' => "Compound Words with 'Sun': Join Sun + rise to make one word.",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Sun + rise = Sunrise.',
                'options' => [
                    ['Sunrise', true],
                    ['Sunset', false],
                    ['Sunlight', false],
                    ['Sunshine', false],
                ],
            ],
            [
                'name' => "Compound Words with 'Sun': Join Sun + set to make one word.",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Sun + set = Sunset.',
                'options' => [
                    ['Sunrise', false],
                    ['Sunset', true],
                    ['Sunflower', false],
                    ['Sunday', false],
                ],
            ],
            [
                'name' => "Compound Words with 'Sun': Join Sun + flower to make one word.",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Sun + flower = Sunflower.',
                'options' => [
                    ['Sunlight', false],
                    ['Sunshine', false],
                    ['Sunflower', true],
                    ['Sunset', false],
                ],
            ],
            [
                'name' => 'Initial Blend (st): Fill in the blank (stars, storm, stick): We saw bright _______ in the night sky.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Stars" starts with "st" and shines in the night sky.',
                'options' => [
                    ['stars', true],
                    ['storm', false],
                    ['stick', false],
                    ['stone', false],
                ],
            ],
            [
                'name' => 'Initial Blend (sk): Fill in the blank (sky, skate, skin): A rainbow appeared across the _______.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Sky" starts with "sk" and is where rainbows appear.',
                'options' => [
                    ['sky', true],
                    ['skate', false],
                    ['skin', false],
                    ['skirt', false],
                ],
            ],
            [
                'name' => 'Initial Blend (sp): Fill in the blank (spoon, spin, splash): The little top began to _______ on the floor.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Spin" starts with "sp" and describes what a top does.',
                'options' => [
                    ['spoon', false],
                    ['spin', true],
                    ['splash', false],
                    ['speak', false],
                ],
            ],
            [
                'name' => 'Opposite / Contrast: What happens when the sun goes down—does the sky become bright or dark?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'When the sun goes down, the sky becomes dark.',
                'options' => [
                    ['bright', false],
                    ['dark', true],
                ],
            ],
            [
                'name' => 'Clue Guessing ("I Spy"): I spy something in the sky at night that is round and pale white. What is it?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'The moon is round and pale white in the night sky.',
                'options' => [
                    ['The moon', true],
                    ['A green leaf', false],
                    ['A wooden chair', false],
                    ['A school bus', false],
                ],
            ],
            [
                'name' => 'Punctuation: Add a full stop (.) or question mark (?) at the end: Where does the sun go at night',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Where does the sun go at night?" is a question, so it ends with (?).',
                'options' => [
                    ['.', false],
                    ['?', true],
                    [',', false],
                    [':', false],
                ],
            ],

            // Section C — Creative & Functional Writing (2 x 4 = 8)
            [
                'name' => 'Day vs. Night (4 Marks): Choose the best four simple sentences comparing daytime and nighttime (sun, bright, moon, stars, sleep).',
                'description' => 'Section C — Creative & Functional Writing (4 Marks)',
                'marks' => 4,
                'solution' => 'The paragraph clearly contrasts daytime (bright sun, play/work) with nighttime (moon, stars, sleep).',
                'options' => [
                    ['During the day, the bright sun shines high in the sky. Birds chirp and children go to school or play outside. At night, the sky turns dark and cool. The moon and twinkling stars appear while we sleep.', true],
                    ['My pencil box is blue and yellow. I keep two pencils and a ruler inside it.', false],
                    ['We went to the fruit market and bought mangoes, guavas, and sweet bananas.', false],
                    ['A bus has four wheels. Trains run on iron tracks. Boats sail on water.', false],
                ],
            ],
            [
                'name' => 'Short Paragraph — Morning or Evening Sky (4 Marks): Choose the best 4–5 sentence paragraph about what you see and how you feel in the morning or at sunset.',
                'description' => 'Section C — Creative & Functional Writing (4 Marks)',
                'marks' => 4,
                'solution' => 'The paragraph clearly describes the sights and feelings of morning or sunset.',
                'options' => [
                    ['Every morning, I look out of my window at the golden sunrise. Cool fresh air blows through the trees while birds sing sweetly. Flowers open their bright petals in the garden. Watching the morning sky makes me feel fresh and happy.', true],
                    ['Yesterday we made paper boats and floated them in a puddle near the road.', false],
                    ['A hen lays eggs and a cow gives us milk. A dog guards our house.', false],
                    ['Monday, Tuesday, Wednesday, Thursday. Apple, banana, orange, mango.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData) {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Night, Assessment',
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
