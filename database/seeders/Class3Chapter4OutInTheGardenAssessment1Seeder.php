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

class Class3Chapter4OutInTheGardenAssessment1Seeder extends Seeder
{
    /**
     * Seed the 30-mark (24 questions across Sections A, B, C) CBSE assessment
     * ("Out in the Garden, Assessment-1") under CBSE/NCERT -> Class 3 -> English -> Chapter 4: Out in the Garden.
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
            ['name' => 'Chapter 4: Out in the Garden', 'subject_id' => $subject->id],
            ['standard_id' => $standard->id, 'syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (5 Marks)\n"
            .'Every evening after homework, Neha and her brother Kabir go to the courtyard outside their house. '
            .'Kabir rolls an old tyre across the dusty ground while Neha hops along the chalk boxes drawn for hopscotch. '
            .'Their neighbour, Dev, brings a bright red ball and bounces it near the wall. '
            .'When the sun begins to set, their mother calls them inside to wash their hands and drink milk.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (5 Marks)\n"
            .'On Saturday morning, Maya and her friends decided to make simple toys from things lying around the house. '
            .'Maya used two paper cups joined with a long string to make a toy telephone. '
            .'Her friend Riya folded an old paper bag, drew a happy face on it with sketch pens, and turned it into a funny puppet. '
            .'They spent hours talking through the cup phone and making the puppet tell silly jokes.';

        $questionsData = [
            // Section A — Passage 1 (5 x 1 = 5)
            [
                'name' => 'When do Neha and Kabir go to the courtyard?',
                'description' => $passage1,
                'marks' => 1,
                'solution' => 'They go to the courtyard every evening after homework.',
                'options' => [
                    ['Early in the morning before school', false],
                    ['Every evening after homework', true],
                    ['Late at night after dinner', false],
                    ['Only on rainy afternoons', false],
                ],
            ],
            [
                'name' => 'What does Kabir roll across the ground?',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'Kabir rolls an old tyre across the dusty ground.',
                'options' => [
                    ['A wooden top', false],
                    ['An old tyre', true],
                    ['A red ball', false],
                    ['A paper cup', false],
                ],
            ],
            [
                'name' => 'What game does Neha play using chalk boxes?',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'Neha hops along the chalk boxes drawn for hopscotch.',
                'options' => [
                    ['Ludo', false],
                    ['Hopscotch', true],
                    ['Carrom', false],
                    ['Hide-and-seek', false],
                ],
            ],
            [
                'name' => 'Who brings a red ball to bounce near the wall?',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'Their neighbour, Dev, brings a bright red ball.',
                'options' => [
                    ['Kabir', false],
                    ['Their neighbour, Dev', true],
                    ['Maya', false],
                    ['Riya', false],
                ],
            ],
            [
                'name' => 'State True or False: Neha and Kabir stay outside after it gets dark.',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'False — when the sun begins to set, their mother calls them inside.',
                'options' => [
                    ['True', false],
                    ['False (their mother calls them inside when the sun begins to set)', true],
                ],
            ],

            // Section A — Passage 2 (5 x 1 = 5)
            [
                'name' => 'What did Maya use to make a toy telephone?',
                'description' => $passage2,
                'marks' => 1,
                'solution' => 'Maya used two paper cups joined with a long string.',
                'options' => [
                    ['Two plastic bottles and tape', false],
                    ['Two paper cups joined with a long string', true],
                    ['An old paper bag and crayons', false],
                    ['Chalk boxes and pebbles', false],
                ],
            ],
            [
                'name' => 'How did Riya decorate her paper bag puppet?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'Riya drew a happy face on it with sketch pens.',
                'options' => [
                    ['She pasted shiny stars on it', false],
                    ['She drew a happy face on it with sketch pens', true],
                    ['She tied a red ribbon on it', false],
                    ['She painted it with watercolours', false],
                ],
            ],
            [
                'name' => 'What did the friends do with the cup phone?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'They spent hours talking through the cup phone.',
                'options' => [
                    ['They filled it with water', false],
                    ['They spent hours talking through the cup phone', true],
                    ['They hung it on a tree', false],
                    ['They threw it away', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Riya made her puppet tell _______ jokes.',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'They made the puppet tell silly jokes.',
                'options' => [
                    ['sad', false],
                    ['silly', true],
                    ['scary', false],
                    ['quiet', false],
                ],
            ],
            [
                'name' => 'Why did the children make toys from things at home?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'They wanted to make simple toys on Saturday morning.',
                'options' => [
                    ['Because their school was closed for winter', false],
                    ['Because they wanted to make simple toys on Saturday morning', true],
                    ['Because they lost all their books', false],
                ],
            ],

            // Section B — Grammar & Vocabulary (12 x 1 = 12)
            [
                'name' => 'Action Words: Identify the action words in the sentence: Children skip and jump in the garden.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Skip" and "jump" are the action words (verbs).',
                'options' => [
                    ['Children and garden', false],
                    ['skip and jump', true],
                    ['in and the', false],
                    ['garden and skip', false],
                ],
            ],
            [
                'name' => 'Action Words: Identify the two action words in the sentence: Kabir pulls and tugs his kite string.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Pulls" and "tugs" are the two action words.',
                'options' => [
                    ['Kabir and kite', false],
                    ['pulls and tugs', true],
                    ['kite and string', false],
                    ['his and string', false],
                ],
            ],
            [
                'name' => "Linking with 'and': Join the two words using 'and': climb / slide → _______",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'climb and slide.',
                'options' => [
                    ['climb and slide', true],
                    ['climb or slide', false],
                    ['climb but slide', false],
                    ['climb on slide', false],
                ],
            ],
            [
                'name' => "Linking with 'and': Join the two words using 'and': draw / colour → _______",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'draw and colour.',
                'options' => [
                    ['draw or colour', false],
                    ['draw and colour', true],
                    ['draw but colour', false],
                    ['draw in colour', false],
                ],
            ],
            [
                'name' => "Linking with 'and': Join the two words using 'and': fold / glue → _______",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'fold and glue.',
                'options' => [
                    ['fold and glue', true],
                    ['fold or glue', false],
                    ['fold but glue', false],
                    ['fold at glue', false],
                ],
            ],
            [
                'name' => "Past Tense ('-ed'): Fill in the blank with the correct verb form: Neha _______ (skip) ten times in the yard.",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'The past-tense form of "skip" is "skipped".',
                'options' => [
                    ['skips', false],
                    ['skipped', true],
                    ['skipping', false],
                    ['skip', false],
                ],
            ],
            [
                'name' => "Past Tense ('-ed'): Fill in the blank with the correct verb form: Riya _______ (colour) the puppet's face.",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Adding "-ed" to "colour" gives "coloured".',
                'options' => [
                    ['colours', false],
                    ['colouring', false],
                    ['coloured', true],
                    ['colour', false],
                ],
            ],
            [
                'name' => 'Odd One Out: Which word is not a game or plaything? marbles, top, window, kite',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Window" is a part of a house, while marbles, top, and kite are playthings.',
                'options' => [
                    ['marbles', false],
                    ['top', false],
                    ['window', true],
                    ['kite', false],
                ],
            ],
            [
                'name' => 'Odd One Out: Which word is not an action word? bounce, sway, string, swing',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"String" is a noun (object), while bounce, sway, and swing are action words.',
                'options' => [
                    ['bounce', false],
                    ['sway', false],
                    ['string', true],
                    ['swing', false],
                ],
            ],
            [
                'name' => "Articles ('a' / 'an'): Fill in the blank: Dev threw _______ ball to his friend.",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Ball" starts with a consonant sound ("b"), so we use "a".',
                'options' => [
                    ['a', true],
                    ['an', false],
                    ['are', false],
                    ['is', false],
                ],
            ],
            [
                'name' => "Articles ('a' / 'an'): Fill in the blank: Maya held _______ orange balloon in her hand.",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Orange" starts with a vowel sound ("o"), so we use "an".',
                'options' => [
                    ['a', false],
                    ['an', true],
                    ['are', false],
                    ['were', false],
                ],
            ],
            [
                'name' => 'Punctuation: Add a full stop (.) or question mark (?) at the end: Which game do you like to play with your friends',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'It asks a question ("Which game..."), so it ends with a question mark (?).',
                'options' => [
                    ['.', false],
                    ['?', true],
                    [',', false],
                    [':', false],
                ],
            ],

            // Section C — Creative & Functional Writing (2 x 4 = 8)
            [
                'name' => 'Sequencing / Craft Steps (4 Marks): Choose the best four-sentence sequence explaining how to make a simple paper bag puppet.',
                'description' => 'Section C — Creative & Functional Writing (4 Marks)',
                'marks' => 4,
                'solution' => 'The sequence clearly follows the craft steps: folding paper, drawing a face, colouring it, and putting your hand inside.',
                'options' => [
                    ['First, fold an old paper bag neatly. Next, draw a happy face on it with a pencil. Then, colour the face brightly with sketch pens or crayons. Finally, put your hand inside the bag and make the puppet talk!', true],
                    ['I ate rice and dal for lunch. Then I slept for two hours. My father came home in the evening. We watched a movie.', false],
                    ['Zebras live in the zoo. Lions roar in the forest. Fish swim in the river. Birds sit on trees.', false],
                    ['Blue, red, green, yellow. Bat, ball, kite, top. Monday, Tuesday, Wednesday.', false],
                ],
            ],
            [
                'name' => 'Short Paragraph — Outdoor Fun (4 Marks): Choose the best 4–5 sentence paragraph about what you do when you play outside with your friends.',
                'description' => 'Section C — Creative & Functional Writing (4 Marks)',
                'marks' => 4,
                'solution' => 'The paragraph clearly describes outdoor activities with friends and ends neatly.',
                'options' => [
                    ['Every evening, I go to the courtyard to play with my friends. We run, skip, and play hopscotch or bounce a ball together. Playing outside keeps us active and cheerful. When the sun sets, we pick up our toys and return home happily.', true],
                    ['My school bag is blue. I keep two pencils and an eraser inside. My notebooks are very neat.', false],
                    ['A cow gives us milk. A hen lays eggs. A dog guards our house.', false],
                    ['Yesterday it rained heavily. I stayed inside my room and read a comic book.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData) {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Out in the Garden, Assessment-1',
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
