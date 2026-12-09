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

class Class4Chapter7FitBodySeeder extends Seeder
{
    /**
     * Seed the 50-mark (32 questions across Sections A, B, C) CBSE assessment
     * ("Fit Body, Fit Mind, Fit Nation, Assessment") under CBSE/NCERT -> Class 4 -> English -> Chapter 7: Fit Body, Fit Mind, Fit Nation.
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
            .'Every evening in the school playground, Dev practises hockey with his friends even when the ground has small pebbles and uneven patches. '
            .'Nearby, Tara glides smoothly on her roller skates and learns to balance better whenever she slips. '
            .'Both of them believe that regular exercise keeps their bodies active and their minds fresh for schoolwork.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (7 Marks)\n"
            .'During the weekend music and sports gathering, Kabir strummed a wooden flute while his friend played a tabla in steady rhythm. '
            .'Around them, children cheered loudly for runners finishing a short sprint and clapped for every participant. '
            .'Everyone felt joyful and proud to take part together.';

        $questionsData = [
            // Section A — Passage 1 (8 Marks)
            [
                'name' => 'What game does Dev practise every evening in the school playground? (2 Marks)',
                'description' => $passage1,
                'marks' => 2,
                'solution' => 'Dev practises hockey with his friends every evening in the school playground.',
                'options' => [
                    ['Hockey', true],
                    ['Badminton', false],
                    ['Chess', false],
                    ['Carrom', false],
                ],
            ],
            [
                'name' => 'How does Tara improve on her roller skates? (2 Marks)',
                'description' => 'Section A — Passage 1',
                'marks' => 2,
                'solution' => 'Tara glides smoothly and learns to balance better whenever she slips.',
                'options' => [
                    ['She stops skating forever', false],
                    ['She learns to balance better whenever she slips', true],
                    ['She only watches others skate', false],
                    ['She skates indoors on a bed', false],
                ],
            ],
            [
                'name' => 'Why do Dev and Tara believe regular exercise is helpful? (2 Marks)',
                'description' => 'Section A — Passage 1',
                'marks' => 2,
                'solution' => 'They believe regular exercise keeps their bodies active and their minds fresh for schoolwork.',
                'options' => [
                    ['It keeps their bodies active and their minds fresh for schoolwork', true],
                    ['It lets them skip homework', false],
                    ['It makes them sleepy all afternoon', false],
                    ['It helps them avoid outdoor games', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Tara glides _______ on her roller skates.',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'Tara glides smoothly on her roller skates.',
                'options' => [
                    ['smoothly', true],
                    ['angrily', false],
                    ['heavily', false],
                    ['loudly', false],
                ],
            ],
            [
                'name' => 'State True or False: Dev only plays when the ground is completely smooth and flat.',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'False — he practises hockey even when the ground has small pebbles and uneven patches.',
                'options' => [
                    ['True', false],
                    ['False (he practises even with small pebbles and uneven patches)', true],
                ],
            ],

            // Section A — Passage 2 (7 Marks)
            [
                'name' => 'What did Kabir play during the weekend gathering? (2 Marks)',
                'description' => $passage2,
                'marks' => 2,
                'solution' => 'Kabir played (strummed) a wooden flute during the weekend gathering.',
                'options' => [
                    ['A wooden flute', true],
                    ['A brass bell', false],
                    ['A silver drum', false],
                    ['A piano', false],
                ],
            ],
            [
                'name' => 'Who played a tabla in steady rhythm? (2 Marks)',
                'description' => 'Section A — Passage 2',
                'marks' => 2,
                'solution' => 'His friend played a tabla in steady rhythm.',
                'options' => [
                    ["Kabir's friend", true],
                    ["Kabir's grandmother", false],
                    ['The school principal', false],
                    ['A passing traveller', false],
                ],
            ],
            [
                'name' => 'What did the children around them do for the runners and participants? (2 Marks)',
                'description' => 'Section A — Passage 2',
                'marks' => 2,
                'solution' => 'They cheered loudly for runners and clapped for every participant.',
                'options' => [
                    ['They cheered loudly and clapped for every participant', true],
                    ['They stayed silent and walked away', false],
                    ['They sat inside reading comics', false],
                    ['They went home before the race', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: How did everyone feel taking part together?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'Everyone felt joyful and proud to take part together.',
                'options' => [
                    ['Joyful and proud', true],
                    ['Angry and lonely', false],
                    ['Sleepy and bored', false],
                ],
            ],

            // Section B — Grammar & Vocabulary (20 x 1 = 20)
            [
                'name' => 'Adjectives (Describing Words): Fill in the blank (blue, rocky, green): We looked up at the clear, _______ sky.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'A clear sky is "blue".',
                'options' => [
                    ['blue', true],
                    ['rocky', false],
                    ['green', false],
                    ['salty', false],
                ],
            ],
            [
                'name' => 'Adjectives: Fill in the blank (hardworking, rocky, green): Fresh _______ leaves covered the lower branches.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Fresh leaves are "green".',
                'options' => [
                    ['hardworking', false],
                    ['rocky', false],
                    ['green', true],
                    ['blue', false],
                ],
            ],
            [
                'name' => 'Adjectives: Fill in the blank (hardworking, pebbled, healthy): _______ students finish their practice with care.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Hardworking" describes students who practise carefully.',
                'options' => [
                    ['Hardworking', true],
                    ['Pebbled', false],
                    ['Rocky', false],
                    ['Square', false],
                ],
            ],
            [
                'name' => 'Adjectives: Fill in the blank (pebbled, healthy, blue): We walked carefully along the _______ path.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Pebbled" describes a path covered with small stones/pebbles.',
                'options' => [
                    ['pebbled', true],
                    ['healthy', false],
                    ['blue', false],
                    ['sweet', false],
                ],
            ],
            [
                'name' => 'Adjectives: Fill in the blank (healthy, blue, rocky): Eating _______ fruits helps our bodies stay strong.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Healthy" describes nutritious fruits.',
                'options' => [
                    ['healthy', true],
                    ['blue', false],
                    ['rocky', false],
                    ['loud', false],
                ],
            ],
            [
                'name' => 'Add a Suitable Adjective: Choose a fitting describing word before "mangoes".',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Sweet" (or "ripe") is a fitting describing word before mangoes.',
                'options' => [
                    ['sweet', true],
                    ['noisy', false],
                    ['wooden', false],
                    ['square', false],
                ],
            ],
            [
                'name' => 'Double-Letter Words: Choose a word containing double letters (ll, oo, ee, pp) that you might see in a kitchen.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Spoon" (oo) is a double-letter word found in a kitchen.',
                'options' => [
                    ['spoon', true],
                    ['fork', false],
                    ['knife', false],
                    ['pan', false],
                ],
            ],
            [
                'name' => 'Double-Letter Words: Choose a word with double letters for a small animal or pet.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Puppy" (pp) or "kitten" (tt) has double letters.',
                'options' => [
                    ['puppy', true],
                    ['dog', false],
                    ['cat', false],
                    ['cow', false],
                ],
            ],
            [
                'name' => 'Double-Letter Words: Fill in the blank (apple, happy, bell): The little girl felt _______ when she won the race.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Happy" (pp) describes how she felt when winning.',
                'options' => [
                    ['apple', false],
                    ['happy', true],
                    ['bell', false],
                    ['spoon', false],
                ],
            ],
            [
                'name' => 'Double-Letter Words: Which word has double letters and means something you read?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Book" has double "o" (oo).',
                'options' => [
                    ['book', true],
                    ['pen', false],
                    ['desk', false],
                    ['map', false],
                ],
            ],
            [
                'name' => 'Rhyming Words: Which word rhymes with "hockey"?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Rocky" rhymes with "hockey".',
                'options' => [
                    ['rocky', true],
                    ['green', false],
                    ['skate', false],
                    ['table', false],
                ],
            ],
            [
                'name' => 'Rhyming Words: Which word rhymes with "skates"?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Plates" (and "gates") rhymes with "skates".',
                'options' => [
                    ['plates', true],
                    ['balls', false],
                    ['books', false],
                    ['trees', false],
                ],
            ],
            [
                'name' => 'Rhyming Words: Which word rhymes with "race"?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Pace" (and "place") rhymes with "race".',
                'options' => [
                    ['pace', true],
                    ['run', false],
                    ['jump', false],
                    ['kick', false],
                ],
            ],
            [
                'name' => 'Rhyming Words: Which word rhymes with "ground"?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Sound" rhymes with "ground".',
                'options' => [
                    ['sound', true],
                    ['sky', false],
                    ['grass', false],
                    ['park', false],
                ],
            ],
            [
                'name' => 'Word Meaning: What does "swift" mean?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Swift" means fast and quick.',
                'options' => [
                    ['fast and quick', true],
                    ['very heavy', false],
                ],
            ],
            [
                'name' => 'Word Meaning: What does "cheerful" mean?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Cheerful" means happy and lively.',
                'options' => [
                    ['happy and lively', true],
                    ['frightened', false],
                ],
            ],
            [
                'name' => 'Word Meaning: What does "mistake" mean?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Mistake" means something done incorrectly or an error.',
                'options' => [
                    ['something done incorrectly or an error', true],
                    ['a musical tune', false],
                ],
            ],
            [
                'name' => 'Word Meaning: What does "proudly" mean?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Proudly" means with a happy feeling of satisfaction about doing something well.',
                'options' => [
                    ['with a happy feeling of satisfaction about doing something well', true],
                    ['quietly in secret', false],
                ],
            ],
            [
                'name' => 'Sports & Fitness: Which of these is an outdoor game or sport that helps keep the body fit?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Hockey (or football, badminton, cycling) is an active outdoor sport.',
                'options' => [
                    ['Hockey', true],
                    ['Video games', false],
                    ['Watching TV', false],
                    ['Sleeping all day', false],
                ],
            ],
            [
                'name' => 'Punctuation: Add a full stop (.) or question mark (?) at the end: Which musical instrument do you enjoy listening to',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Which musical instrument do you enjoy listening to?" is a question, so it ends with (?).',
                'options' => [
                    ['.', false],
                    ['?', true],
                    [',', false],
                    [':', false],
                ],
            ],

            // Section C — Creative & Functional Writing (3 x 5 = 15)
            [
                'name' => 'My Favourite Game & Fitness (5 Marks): Choose the best 5–6 sentences about a game you play and how it keeps your body and mind healthy.',
                'description' => 'Section C — Creative & Functional Writing (5 Marks)',
                'marks' => 5,
                'solution' => 'The paragraph clearly describes the game, playing with friends, and physical/mental fitness benefits.',
                'options' => [
                    ['My favourite game is badminton. I play it in the park every evening with my friends. Running and jumping to hit the shuttlecock makes my legs and arms strong. It also keeps my mind fresh and active for studies.', true],
                    ['My pencil box is blue and yellow. I keep two pencils and an eraser inside it.', false],
                    ['A train runs on iron tracks. A bus has four wheels. Boats sail on water.', false],
                    ['Monday, Tuesday, Wednesday, Thursday. Apple, banana, orange, mango.', false],
                ],
            ],
            [
                'name' => 'Music, Rhythm & Joy (5 Marks): Choose the best five clear sentences about a musical instrument, song, or dance you like and how music makes you feel.',
                'description' => 'Section C — Creative & Functional Writing (5 Marks)',
                'marks' => 5,
                'solution' => 'The paragraph clearly describes the instrument/music and the joyful feelings it brings.',
                'options' => [
                    ['I love listening to the sweet sound of the wooden flute. My elder sister practises playing simple tunes on it every Sunday morning. The gentle rhythm makes our home feel calm and cheerful. Listening to music makes me smile and feel relaxed.', true],
                    ['Yesterday we visited our uncle farm and saw golden grain stacked near the barn.', false],
                    ['A hen lays eggs and a cow gives us milk. A dog guards our home.', false],
                    ['I wake up early, brush my teeth, and drink a glass of warm milk before school.', false],
                ],
            ],
            [
                'name' => 'A Simple Dish Without Fire (5 Marks): Choose the best 5–6 sentences naming a simple no-fire snack or drink and explaining how it is prepared.',
                'description' => 'Section C — Creative & Functional Writing (5 Marks)',
                'marks' => 5,
                'solution' => 'The paragraph clearly names a no-fire drink/snack (lemonade) and explains its preparation step by step.',
                'options' => [
                    ['My favourite no-fire drink is fresh lemonade. First, pour cool drinking water into a clean glass. Next, squeeze half a lemon into the water. Add a spoon of sugar and a pinch of salt, then stir well with a spoon. Serve it cool!', true],
                    ['First, turn on the gas stove and boil rice in a big metal cooker for twenty minutes.', false],
                    ['Zebras graze in the zoo. Lions roar in the forest. Six sparrows sit on a sack.', false],
                    ['Blue, red, green, yellow. Pencil, eraser, ruler, book. Sunday, Monday, Tuesday.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData) {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Fit Body, Fit Mind, Fit Nation, Assessment',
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
