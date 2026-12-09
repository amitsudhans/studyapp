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

class Class4Chapter8LagoriChampionsSeeder extends Seeder
{
    /**
     * Seed the 50-mark (32 questions across Sections A, B, C) CBSE assessment
     * ("The Lagori Champions, Assessment") under CBSE/NCERT -> Class 4 -> English -> Chapter 8: The Lagori Champions.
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
            ['name' => 'Chapter 8: The Lagori Champions', 'subject_id' => $subject->id],
            ['standard_id' => $standard->id, 'syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (8 Marks)\n"
            .'On a bright morning, Kiran invited her visiting cousin Vikram to play a traditional stone-stacking game in the village ground. '
            .'Vikram explained that back home in his state, children call the very same game by another regional name. '
            .'Together, they formed a team with their neighbours, marked the boundary lines, and stacked seven flat stones neatly in the centre before the match began.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (7 Marks)\n"
            .'When the whistle blew, the first player rolled a soft ball and knocked the stacked stones apart. '
            .'Immediately, teammates ran in to rebuild the pile while dodging throws from the opposite side. '
            ."One player placed the final stone just in time, and when the match ended, both teams shook hands warmly while spectators clapped for everyone's effort.";

        $questionsData = [
            // Section A — Passage 1 (8 Marks)
            [
                'name' => 'Who did Kiran invite to play in the village ground? (2 Marks)',
                'description' => $passage1,
                'marks' => 2,
                'solution' => 'Kiran invited her visiting cousin Vikram to play in the village ground.',
                'options' => [
                    ['Her visiting cousin Vikram', true],
                    ['Her school teacher', false],
                    ['Her grandfather', false],
                    ['A passing traveller', false],
                ],
            ],
            [
                'name' => "What did Vikram explain about the game's name? (2 Marks)",
                'description' => 'Section A — Passage 1',
                'marks' => 2,
                'solution' => 'Vikram explained that in his state, children call the very same game by another regional name.',
                'options' => [
                    ['That children in his state call the same game by another regional name', true],
                    ['That nobody plays stone games in his state', false],
                    ['That the game is played only indoors on a board', false],
                    ['That only adults are allowed to play it', false],
                ],
            ],
            [
                'name' => 'What did the players do in the centre of the field before the match began? (2 Marks)',
                'description' => 'Section A — Passage 1',
                'marks' => 2,
                'solution' => 'They stacked seven flat stones neatly in the centre before the match began.',
                'options' => [
                    ['They stacked seven flat stones neatly in the centre', true],
                    ['They planted seven small trees', false],
                    ['They placed seven chairs in a row', false],
                    ['They drew a big map with chalk', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Together, they formed a team with their neighbours and marked the _______ lines.',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'They marked the boundary lines.',
                'options' => [
                    ['boundary', true],
                    ['railway', false],
                    ['curved', false],
                    ['dotted', false],
                ],
            ],
            [
                'name' => 'State True or False: Kiran and Vikram played two completely different games with different stone rules.',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'False — it was the very same game, only called by another regional name in Vikram’s state.',
                'options' => [
                    ['True', false],
                    ['False (it was the same game with another regional name)', true],
                ],
            ],

            // Section A — Passage 2 (7 Marks)
            [
                'name' => 'What happened when the first player knocked the stacked stones apart? (2 Marks)',
                'description' => $passage2,
                'marks' => 2,
                'solution' => 'Immediately, teammates ran in to rebuild the pile while dodging throws from the opposite side.',
                'options' => [
                    ['Teammates ran in to rebuild the pile while dodging throws', true],
                    ['Everyone stopped playing and went home', false],
                    ['The referee cancelled the match', false],
                    ['The spectators ran onto the field', false],
                ],
            ],
            [
                'name' => 'How did the teammates rebuild the pile? (2 Marks)',
                'description' => 'Section A — Passage 2',
                'marks' => 2,
                'solution' => 'They dodged throws from the opposite side, and one player placed the final stone just in time.',
                'options' => [
                    ['By dodging throws and placing the final stone just in time', true],
                    ['By using glue to stick the stones', false],
                    ['By asking the opposite team to build it', false],
                    ['By waiting until the next morning', false],
                ],
            ],
            [
                'name' => 'What did both teams do when the match ended? (2 Marks)',
                'description' => 'Section A — Passage 2',
                'marks' => 2,
                'solution' => 'When the match ended, both teams shook hands warmly.',
                'options' => [
                    ['Both teams shook hands warmly', true],
                    ['Both teams argued loudly', false],
                    ['Both teams ran away quickly', false],
                    ['Both teams sat silently without speaking', false],
                ],
            ],
            [
                'name' => "Multiple Choice: Why did the spectators clap for everyone's effort?",
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'Spectators clapped to appreciate good sportsmanship and teamwork from both sides.',
                'options' => [
                    ['To appreciate good sportsmanship and teamwork from both sides', true],
                    ['Because the match never started', false],
                    ['Because everyone went home angry', false],
                ],
            ],

            // Section B — Grammar & Vocabulary (20 x 1 = 20)
            [
                'name' => 'Sentence or Question: Identify whether "My name is Sonam." is a Sentence or Question.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"My name is Sonam." tells us something and ends with a full stop, so it is a Sentence.',
                'options' => [
                    ['Sentence', true],
                    ['Question', false],
                ],
            ],
            [
                'name' => 'Sentence or Question: Identify whether "Where do you stay?" is a Sentence or Question.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Where do you stay?" asks something and ends with a question mark, so it is a Question.',
                'options' => [
                    ['Sentence', false],
                    ['Question', true],
                ],
            ],
            [
                'name' => 'Sentence or Question: Identify whether "This flower is beautiful." is a Sentence or Question.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"This flower is beautiful." is a statement (Sentence).',
                'options' => [
                    ['Sentence', true],
                    ['Question', false],
                ],
            ],
            [
                'name' => 'Sentence or Question: Identify whether "What is your name?" is a Sentence or Question.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"What is your name?" asks for information, so it is a Question.',
                'options' => [
                    ['Sentence', false],
                    ['Question', true],
                ],
            ],
            [
                'name' => 'Sentence or Question: Identify whether "I love playing Lagori." is a Sentence or Question.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"I love playing Lagori." states a fact, so it is a Sentence.',
                'options' => [
                    ['Sentence', true],
                    ['Question', false],
                ],
            ],
            [
                'name' => 'Rearrange Words to Form a Sentence: boundary / field / is / the / marked / a',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Rearranging the words gives: "The field is a marked boundary."',
                'options' => [
                    ['The field is a marked boundary.', true],
                    ['Marked a boundary field is the.', false],
                    ['Boundary the is marked field a.', false],
                    ['Is a field boundary the marked.', false],
                ],
            ],
            [
                'name' => 'Rearrange Words to Form a Sentence: peacock / saw / a / dancing / I / the / in / rain',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Rearranging the words gives: "I saw a peacock dancing in the rain."',
                'options' => [
                    ['I saw a peacock dancing in the rain.', true],
                    ['A peacock in the rain saw I dancing.', false],
                    ['Dancing in the rain I a peacock saw.', false],
                    ['The rain saw a peacock dancing in I.', false],
                ],
            ],
            [
                'name' => 'Rearrange Words to Form a Sentence: fresh / need / every day / water / plants',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Rearranging the words gives: "Plants need fresh water every day."',
                'options' => [
                    ['Plants need fresh water every day.', true],
                    ['Fresh water every day plants need.', false],
                    ['Every day water fresh need plants.', false],
                    ['Need plants water every day fresh.', false],
                ],
            ],
            [
                'name' => 'Odd Word Out (Sports Context): Find the word that does not fit: football, basketball, reading, running, swimming',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Reading" is a quiet indoor study activity, while the others are active sports.',
                'options' => [
                    ['football', false],
                    ['reading', true],
                    ['running', false],
                    ['swimming', false],
                ],
            ],
            [
                'name' => 'Odd Word Out (Sports Context): Find the word that does not fit: cricket, hockey, skipping, tennis, volleyball',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Skipping" is a solo/playground exercise rather than a team/court ball sport like the others.',
                'options' => [
                    ['cricket', false],
                    ['hockey', false],
                    ['skipping', true],
                    ['volleyball', false],
                ],
            ],
            [
                'name' => 'Opposite Meaning (Antonym): Choose the word opposite in meaning to "large" (tiny, huge, wide).',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'The opposite of "large" is "tiny".',
                'options' => [
                    ['tiny', true],
                    ['huge', false],
                    ['wide', false],
                    ['giant', false],
                ],
            ],
            [
                'name' => 'Opposite Meaning (Antonym): Choose the word opposite in meaning to "praised" (ignored, celebrated, cheered).',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'The opposite of "praised" here is "ignored".',
                'options' => [
                    ['ignored', true],
                    ['celebrated', false],
                    ['cheered', false],
                    ['clapped', false],
                ],
            ],
            [
                'name' => 'Opposite Meaning (Antonym): Choose the word opposite in meaning to "favourite" (disliked, beloved, special).',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'The opposite of "favourite" is "disliked".',
                'options' => [
                    ['disliked', true],
                    ['beloved', false],
                    ['special', false],
                    ['dear', false],
                ],
            ],
            [
                'name' => 'Opposite Meaning (Antonym): Choose the word opposite in meaning to "opponent" (friend, competitor, challenger).',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'The opposite of an "opponent" (rival) is a "friend" (or teammate).',
                'options' => [
                    ['friend', true],
                    ['competitor', false],
                    ['challenger', false],
                    ['rival', false],
                ],
            ],
            [
                'name' => 'Opposite Meaning (Antonym): Choose the word opposite in meaning to "win".',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'The opposite of "win" is "lose".',
                'options' => [
                    ['lose', true],
                    ['cheer', false],
                    ['play', false],
                    ['score', false],
                ],
            ],
            [
                'name' => 'Vocabulary Meaning: What does "dodged" mean?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Dodged" means moved quickly aside to avoid being hit.',
                'options' => [
                    ['moved quickly aside to avoid being hit', true],
                    ['painted a picture', false],
                ],
            ],
            [
                'name' => 'Vocabulary Meaning: What is a "referee"?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'A referee is a person who watches a match and enforces the rules.',
                'options' => [
                    ['a person who watches a match and enforces the rules', true],
                    ['a stone wall', false],
                ],
            ],
            [
                'name' => 'Grammar Note (Cousin): Is the word "cousin" used for both boys and girls?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Yes — "cousin" is used for both boys and girls.',
                'options' => [
                    ['Yes', true],
                    ['No', false],
                ],
            ],
            [
                'name' => 'Traditional Games: Which of these is a traditional outdoor game?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Lagori (Satoliya), Gilli Danda, Kho-Kho, and Kabaddi are traditional Indian outdoor games.',
                'options' => [
                    ['Lagori (Satoliya)', true],
                    ['Video racing', false],
                    ['Mobile puzzle', false],
                    ['Television quiz', false],
                ],
            ],
            [
                'name' => 'Punctuation: Add a full stop (.) or question mark (?) at the end: Do you enjoy playing traditional outdoor games',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Do you enjoy playing traditional outdoor games?" is a question, so it ends with (?).',
                'options' => [
                    ['.', false],
                    ['?', true],
                    [',', false],
                    [':', false],
                ],
            ],

            // Section C — Creative & Functional Writing (3 x 5 = 15)
            [
                'name' => 'Teamwork & Winning Together (5 Marks): Choose the best 5–6 sentences explaining how teamwork helps players rebuild a stack, support one another, and enjoy a game.',
                'description' => 'Section C — Creative & Functional Writing (5 Marks)',
                'marks' => 5,
                'solution' => 'The paragraph clearly explains how teamwork, communication, and mutual support help players succeed and enjoy Lagori.',
                'options' => [
                    ['In Lagori, teamwork helps every player do their part well. Teammates distract the throwers while others rebuild the seven stones. We cheer for each other and stay alert. Supporting our team makes the game joyful.', true],
                    ['My pencil box is blue and yellow. I keep two pencils and an eraser inside it.', false],
                    ['A train runs on iron tracks. A bus has four wheels. Boats sail on water.', false],
                    ['Monday, Tuesday, Wednesday, Thursday. Apple, banana, orange, mango.', false],
                ],
            ],
            [
                'name' => 'My Lagori / Sports Team Badge (5 Marks): Choose the best five clear sentences describing a team name, badge symbols, and what they stand for.',
                'description' => 'Section C — Creative & Functional Writing (5 Marks)',
                'marks' => 5,
                'solution' => 'The paragraph clearly names the team, describes the badge symbols, and explains what they represent.',
                'options' => [
                    ['Our Lagori team is the Swift Sparrows. Our badge has a golden star, seven stones, and clasped hands. The star stands for bright effort, the stones show our game, and the hands remind us of unity.', true],
                    ['Yesterday we visited our uncle farm and saw golden grain stacked near the barn.', false],
                    ['A hen lays eggs and a cow gives us milk. A dog guards our home.', false],
                    ['I wake up early, brush my teeth, and drink a glass of warm milk before school.', false],
                ],
            ],
            [
                'name' => 'Traditional Games vs. Screen Games (5 Marks): Choose the best 5–6 sentences sharing your view on playing traditional outdoor games with friends vs. video games alone.',
                'description' => 'Section C — Creative & Functional Writing (5 Marks)',
                'marks' => 5,
                'solution' => 'The paragraph clearly compares traditional outdoor games with friends against playing screen games alone.',
                'options' => [
                    ['Traditional outdoor games like Lagori are much better than playing video games alone. Running in fresh air makes muscles strong and keeps eyes healthy. Playing with friends teaches teamwork, fairness, and patience.', true],
                    ['First, turn on the gas stove and boil rice in a big metal cooker for twenty minutes.', false],
                    ['Zebras graze in the zoo. Lions roar in the forest. Six sparrows sit on a sack.', false],
                    ['Blue, red, green, yellow. Pencil, eraser, ruler, book. Sunday, Monday, Tuesday.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData) {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'The Lagori Champions, Assessment',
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
