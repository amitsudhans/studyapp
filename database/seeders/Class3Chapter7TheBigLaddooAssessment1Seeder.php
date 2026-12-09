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

class Class3Chapter7TheBigLaddooAssessment1Seeder extends Seeder
{
    /**
     * Seed the 30-mark (24 questions across Sections A, B, C) CBSE assessment
     * ("The Big Laddoo, Assessment-1") under CBSE/NCERT -> Class 3 -> English -> Chapter 7: The Big Laddoo.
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
            ['name' => 'Chapter 7: The Big Laddoo', 'subject_id' => $subject->id],
            ['standard_id' => $standard->id, 'syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (5 Marks)\n"
            ."During the harvest season, Asha visited her uncle's farm with her parents. "
            .'They saw bundles of ripe grain stacked neatly near the barn and watched workers load bags onto a cart. '
            .'In the evening, everyone gathered around the courtyard to sing songs and share plates of warm rice and lentils cooked with vegetables. '
            .'Asha loved listening to the drums and clapping along with her cousins.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (5 Marks)\n"
            .'Farhan and his little sister Zoya went to a water tub in the backyard to test different objects. '
            .'Farhan dropped a dry leaf and a light feather, and both stayed on top of the water. '
            .'Then Zoya dropped a heavy pebble and a steel spoon, and both went straight to the bottom. '
            .'They laughed at the splashes and wrote down what happened in their notebook.';

        $questionsData = [
            // Section A — Passage 1 (5 x 1 = 5)
            [
                'name' => "When did Asha visit her uncle's farm?",
                'description' => $passage1,
                'marks' => 1,
                'solution' => "Asha visited her uncle's farm during the harvest season.",
                'options' => [
                    ['During the winter holidays', false],
                    ['During the harvest season', true],
                    ['On a rainy Monday morning', false],
                    ['During summer camp', false],
                ],
            ],
            [
                'name' => 'Where were the bundles of ripe grain stacked?',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'The bundles of ripe grain were stacked neatly near the barn.',
                'options' => [
                    ['Inside the classroom', false],
                    ['Near the barn', true],
                    ['On the river bank', false],
                    ['Under a bus stop', false],
                ],
            ],
            [
                'name' => 'What did everyone share in the evening?',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'Everyone shared plates of warm rice and lentils cooked with vegetables.',
                'options' => [
                    ['Cold ice-cream and cakes', false],
                    ['Plates of warm rice and lentils cooked with vegetables', true],
                    ['Apples and oranges', false],
                    ['Popcorn and juice', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Asha loved listening to the _______ and clapping with her cousins.',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'Asha loved listening to the drums and clapping along with her cousins.',
                'options' => [
                    ['drums', true],
                    ['rain', false],
                    ['trains', false],
                    ['bells', false],
                ],
            ],
            [
                'name' => 'State True or False: Asha and her cousins stayed quiet and did not clap in the evening.',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'False — Asha loved listening to the drums and clapping along with her cousins.',
                'options' => [
                    ['True', false],
                    ['False (she loved listening to the drums and clapping with her cousins)', true],
                ],
            ],

            // Section A — Passage 2 (5 x 1 = 5)
            [
                'name' => 'Where did Farhan and Zoya go to test different objects?',
                'description' => $passage2,
                'marks' => 1,
                'solution' => 'They went to a water tub in the backyard.',
                'options' => [
                    ['To a pond in the forest', false],
                    ['To a water tub in the backyard', true],
                    ['To the school playground', false],
                    ['To the kitchen sink', false],
                ],
            ],
            [
                'name' => 'Which two light objects stayed on top of the water?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'A dry leaf and a light feather stayed on top of the water.',
                'options' => [
                    ['A heavy pebble and a steel spoon', false],
                    ['A dry leaf and a light feather', true],
                    ['A metal key and a coin', false],
                    ['A marble and a stone', false],
                ],
            ],
            [
                'name' => 'What happened when Zoya dropped a heavy pebble and a steel spoon?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'Both went straight to the bottom of the water tub.',
                'options' => [
                    ['Both floated on top', false],
                    ['Both went straight to the bottom', true],
                    ['Both flew away', false],
                    ['Both turned into ice', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: They wrote down what happened in their _______.',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'They wrote down what happened in their notebook.',
                'options' => [
                    ['pocket', false],
                    ['notebook', true],
                    ['lunchbox', false],
                    ['basket', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: Why did the pebble and spoon go to the bottom?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'Because they were heavy, they sank to the bottom.',
                'options' => [
                    ['Because they were heavy', true],
                    ['Because they were made of paper', false],
                    ['Because they were flying', false],
                ],
            ],

            // Section B — Grammar & Vocabulary (12 x 1 = 12)
            [
                'name' => 'Consonant Blends (pl / cl / bl): Fill in the blank (blue, plum, clock): The wall _______ shows half past four.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Clock" begins with "cl" and shows the time.',
                'options' => [
                    ['blue', false],
                    ['plum', false],
                    ['clock', true],
                    ['cloud', false],
                ],
            ],
            [
                'name' => 'Consonant Blends (pl / cl / bl): Fill in the blank (blue, plum, clock): The little bird has soft _______ feathers.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Blue" begins with "bl" and describes the colour of the feathers.',
                'options' => [
                    ['blue', true],
                    ['plum', false],
                    ['clock', false],
                    ['plate', false],
                ],
            ],
            [
                'name' => 'Consonant Blends (pl / cl / bl): Fill in the blank (blue, plum, clock): Please wash the _______ before eating it.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Plum" begins with "pl" and is a fruit we wash before eating.',
                'options' => [
                    ['blue', false],
                    ['plum', true],
                    ['clock', false],
                    ['blanket', false],
                ],
            ],
            [
                'name' => 'Sentence Framing: Choose the best short sentence using the word "cloud".',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"A big white cloud floated in the sky." uses "cloud" correctly.',
                'options' => [
                    ['A big white cloud floated in the sky.', true],
                    ['I ate a sweet cloud for dinner.', false],
                    ['The cloud is sitting on the table.', false],
                    ['We cloud our books in the bag.', false],
                ],
            ],
            [
                'name' => 'Sentence Framing: Choose the best short sentence using the word "blanket".',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"I use a warm blanket on cold nights." uses "blanket" correctly.',
                'options' => [
                    ['I use a warm blanket on cold nights.', true],
                    ['The blanket is flying in the sky.', false],
                    ['She drank a glass of blanket.', false],
                    ['A blanket barks at strangers.', false],
                ],
            ],
            [
                'name' => 'Describing Words: Choose two describing words that best describe a big laddoo or warm meal.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Big, sweet" (or "warm, tasty") are describing words.',
                'options' => [
                    ['big, sweet', true],
                    ['run, jump', false],
                    ['spoon, plate', false],
                    ['under, between', false],
                ],
            ],
            [
                'name' => 'Masculine / Feminine Pairs: Write the female partner for bull.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'The female partner of bull is cow.',
                'options' => [
                    ['cow', true],
                    ['mare', false],
                    ['hen', false],
                    ['duck', false],
                ],
            ],
            [
                'name' => 'Masculine / Feminine Pairs: Write the female partner for horse.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'The female partner of horse is mare.',
                'options' => [
                    ['cow', false],
                    ['mare', true],
                    ['lioness', false],
                    ['peahen', false],
                ],
            ],
            [
                'name' => 'Masculine / Feminine Pairs: Write the male partner for duck.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'The male partner of duck is drake.',
                'options' => [
                    ['drake', true],
                    ['cock', false],
                    ['bull', false],
                    ['gander', false],
                ],
            ],
            [
                'name' => 'Float or Sink: Which floats in water—a piece of paper or an eraser?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'A piece of paper is light and floats in water.',
                'options' => [
                    ['a piece of paper', true],
                    ['an eraser', false],
                ],
            ],
            [
                'name' => 'Float or Sink: Which sinks in water—a pencil or a small stone?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'A small stone is heavy and sinks in water.',
                'options' => [
                    ['a pencil', false],
                    ['a small stone', true],
                ],
            ],
            [
                'name' => 'Punctuation: Add a full stop (.) or question mark (?) at the end: I like eating warm rice and dal',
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
                'name' => 'Festival Dish & Celebration (4 Marks): Choose the best four-sentence paragraph about your favourite festival and the dishes or sweets prepared on that day.',
                'description' => 'Section C — Creative & Functional Writing (4 Marks)',
                'marks' => 4,
                'solution' => 'The paragraph clearly describes the festival and special festive dishes/sweets.',
                'options' => [
                    ['Pongal is my favourite harvest festival. My family wakes up early and decorates the courtyard with colourful rangoli. We cook sweet pongal with rice, jaggery, and milk in a pot. Everyone shares the warm sweet dish happily.', true],
                    ['My pencil box is yellow and green. I keep two erasers and a sharpener inside it.', false],
                    ['A lion lives in the forest. Zebras graze in the zoo. Ducks swim in the pond.', false],
                    ['Monday, Tuesday, Wednesday, Thursday. Apple, banana, orange, mango.', false],
                ],
            ],
            [
                'name' => 'Short Paragraph — Sharing Good Food (4 Marks): Choose the best 4–5 sentence paragraph about sharing food or sweets with family or friends on a special occasion.',
                'description' => 'Section C — Creative & Functional Writing (4 Marks)',
                'marks' => 4,
                'solution' => 'The paragraph clearly describes sharing food or sweets with family and friends on a special occasion.',
                'options' => [
                    ['On my birthday, my mother made sweet besan laddoos. I shared them with my classmates at school. At home, my family and cousins enjoyed them too. Sharing good food brings everyone joy.', true],
                    ['Yesterday we went to a bus stand and saw a red bus and a blue van.', false],
                    ['A hen lays eggs. A cow gives milk. A dog barks at night.', false],
                    ['I wake up at six o clock, brush my teeth, and wear my clean school uniform.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData) {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'The Big Laddoo, Assessment-1',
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
