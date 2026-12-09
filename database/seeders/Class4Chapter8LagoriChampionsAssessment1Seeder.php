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

class Class4Chapter8LagoriChampionsAssessment1Seeder extends Seeder
{
    /**
     * Seed the 50-mark (32 questions across Sections A, B, C) CBSE assessment
     * ("The Lagori Champions, Assessment-1") under CBSE/NCERT -> Class 4 -> English -> Chapter 8: The Lagori Champions.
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
            .'Before the evening match started, Captain Meera gathered her teammates and reminded everyone to stay inside the marked boundary and help one another. '
            .'Each player had a role—some aimed carefully, while others ran fast to stack the stones and duck out of the way of the ball. '
            .'By the final whistle, everyone was tired, sweaty, and grinning with excitement.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (7 Marks)\n"
            .'After the final whistle blew, the score mattered less than the friendship in the field. '
            .'Players from both teams patted each other on the back and praised good throws and quick runs. '
            .'Older neighbours cheered from the sidelines, happy to see children laughing together under the open sky.';

        $questionsData = [
            // Section A — Passage 1 (8 Marks)
            [
                'name' => 'What did Captain Meera remind her teammates before the match started? (2 Marks)',
                'description' => $passage1,
                'marks' => 2,
                'solution' => 'Captain Meera reminded everyone to stay inside the marked boundary and help one another.',
                'options' => [
                    ['To stay inside the marked boundary and help one another', true],
                    ['To step outside the field whenever tired', false],
                    ['To hide the ball behind a tree', false],
                    ['To sit quietly without running', false],
                ],
            ],
            [
                'name' => 'What different roles did the players have during the game? (2 Marks)',
                'description' => 'Section A — Passage 1',
                'marks' => 2,
                'solution' => 'Some aimed carefully, while others ran fast to stack the stones and duck out of the way of the ball.',
                'options' => [
                    ['Some aimed carefully, while others ran fast to stack stones and duck', true],
                    ['Everyone stood in one corner watching', false],
                    ['Only the captain played while others sat down', false],
                    ['All players drew maps on paper', false],
                ],
            ],
            [
                'name' => 'How did everyone look by the final whistle? (2 Marks)',
                'description' => 'Section A — Passage 1',
                'marks' => 2,
                'solution' => 'By the final whistle, everyone was tired, sweaty, and grinning with excitement.',
                'options' => [
                    ['Tired, sweaty, and grinning with excitement', true],
                    ['Angry and disappointed', false],
                    ['Sleepy and bored', false],
                    ['Clean and completely dry', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Each player had a role—some aimed carefully, while others ran fast to _______ the stones.',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'Others ran fast to stack the stones.',
                'options' => [
                    ['stack', true],
                    ['paint', false],
                    ['hide', false],
                    ['bury', false],
                ],
            ],
            [
                'name' => 'State True or False: Players were told to step outside the marked boundary whenever they liked.',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'False — Captain Meera reminded everyone to stay inside the marked boundary.',
                'options' => [
                    ['True', false],
                    ['False (they were reminded to stay inside the marked boundary)', true],
                ],
            ],

            // Section A — Passage 2 (7 Marks)
            [
                'name' => 'What mattered more than the score after the final whistle? (2 Marks)',
                'description' => $passage2,
                'marks' => 2,
                'solution' => 'Friendship in the field mattered more than the score.',
                'options' => [
                    ['Friendship in the field', true],
                    ['Winning a gold cup', false],
                    ['Counting the spectators', false],
                    ['Finding new shoes', false],
                ],
            ],
            [
                'name' => 'What did players from both teams do after the match? (2 Marks)',
                'description' => 'Section A — Passage 2',
                'marks' => 2,
                'solution' => 'Players from both teams patted each other on the back and praised good throws and quick runs.',
                'options' => [
                    ['Patted each other on the back and praised good throws and quick runs', true],
                    ['Argued about the boundary line', false],
                    ['Walked away without speaking', false],
                    ['Threw the stones into a pond', false],
                ],
            ],
            [
                'name' => 'Who cheered from the sidelines, and why were they happy? (2 Marks)',
                'description' => 'Section A — Passage 2',
                'marks' => 2,
                'solution' => 'Older neighbours cheered from the sidelines, happy to see children laughing together under the open sky.',
                'options' => [
                    ['Older neighbours, happy to see children laughing together under the open sky', true],
                    ['Shopkeepers, happy to sell umbrellas', false],
                    ['Bus drivers, happy to park nearby', false],
                    ['Teachers, happy to check notebooks', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: Where were the children laughing together?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'They were laughing together under the open sky.',
                'options' => [
                    ['Under the open sky', true],
                    ['Inside a dark cupboard', false],
                    ['On top of a bus', false],
                ],
            ],

            // Section B — Grammar & Vocabulary (20 x 1 = 20)
            [
                'name' => 'Sentence or Question: Identify whether "My shirt is blue in colour." is a Sentence or Question.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"My shirt is blue in colour." is a statement (Sentence).',
                'options' => [
                    ['Sentence', true],
                    ['Question', false],
                ],
            ],
            [
                'name' => 'Sentence or Question: Identify whether "Where is Sanjana sitting?" is a Sentence or Question.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Where is Sanjana sitting?" asks a question, so it is a Question.',
                'options' => [
                    ['Sentence', false],
                    ['Question', true],
                ],
            ],
            [
                'name' => 'Sentence or Question: Identify whether "Nidhi came running." is a Sentence or Question.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Nidhi came running." is a Sentence.',
                'options' => [
                    ['Sentence', true],
                    ['Question', false],
                ],
            ],
            [
                'name' => 'Sentence or Question: Identify whether "Who told Prakash about Lagori?" is a Sentence or Question.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Who told Prakash about Lagori?" is a Question.',
                'options' => [
                    ['Sentence', false],
                    ['Question', true],
                ],
            ],
            [
                'name' => 'Sentence or Question: Identify whether "How many stones are in the stack?" is a Sentence or Question.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'It asks a question and ends with (?), so it is a Question.',
                'options' => [
                    ['Sentence', false],
                    ['Question', true],
                ],
            ],
            [
                'name' => 'Rearrange Words to Form a Sentence: looked / prakash / at / surprise / everybody / with',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Rearranging gives: "Prakash looked at everybody with surprise."',
                'options' => [
                    ['Prakash looked at everybody with surprise.', true],
                    ['Everybody with surprise looked Prakash at.', false],
                    ['With surprise looked at Prakash everybody.', false],
                    ['At everybody Prakash surprise with looked.', false],
                ],
            ],
            [
                'name' => 'Rearrange Words to Form a Sentence: white / there / and / grey / are / the / clouds / sky / in',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Rearranging gives: "There are white and grey clouds in the sky."',
                'options' => [
                    ['There are white and grey clouds in the sky.', true],
                    ['In the sky clouds white and grey there are.', false],
                    ['White and grey there are the sky in clouds.', false],
                    ['Are there in the sky clouds white and grey.', false],
                ],
            ],
            [
                'name' => 'Rearrange Words to Form a Sentence: together / we / traditional / games / play',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Rearranging gives: "We play traditional games together."',
                'options' => [
                    ['We play traditional games together.', true],
                    ['Traditional games together play we.', false],
                    ['Play we games traditional together.', false],
                    ['Together traditional we games play.', false],
                ],
            ],
            [
                'name' => 'Odd Word Out (Sports Context): Find the word that does not fit: Kabaddi, basketball, badminton, kho-kho, knitting, Lagori',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Knitting" is a needlecraft, while the others are active games and sports.',
                'options' => [
                    ['Kabaddi', false],
                    ['knitting', true],
                    ['kho-kho', false],
                    ['Lagori', false],
                ],
            ],
            [
                'name' => 'Odd Word Out (Sports Context): Find the word that does not fit: climbing, sprinting, jumping, stretching, writing',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Writing" is a desk/study task, while climbing, sprinting, jumping, and stretching are physical exercises.',
                'options' => [
                    ['climbing', false],
                    ['sprinting', false],
                    ['stretching', false],
                    ['writing', true],
                ],
            ],
            [
                'name' => 'Opposite Meaning (Antonym): Choose the word opposite in meaning to "margin" (border): center, edge, boundary.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'The opposite of "margin" (edge/border) is "center".',
                'options' => [
                    ['center', true],
                    ['edge', false],
                    ['boundary', false],
                    ['corner', false],
                ],
            ],
            [
                'name' => 'Opposite Meaning (Antonym): Choose the word opposite in meaning to "jolt" (shock/disturbance): calm, surprise, shake.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'The opposite of "jolt" (sudden shock) is "calm".',
                'options' => [
                    ['calm', true],
                    ['surprise', false],
                    ['shake', false],
                    ['bump', false],
                ],
            ],
            [
                'name' => 'Opposite Meaning (Antonym): Choose the word opposite in meaning to "repair" (mend): ruin, fix, rebuild.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'The opposite of "repair" (mend) is "ruin" (break/destroy).',
                'options' => [
                    ['ruin', true],
                    ['fix', false],
                    ['rebuild', false],
                    ['mend', false],
                ],
            ],
            [
                'name' => 'Same Meaning (Synonym): Choose the word with a similar meaning to "contest" (match, playground, book).',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Match" has a similar meaning to "contest".',
                'options' => [
                    ['match', true],
                    ['playground', false],
                    ['book', false],
                    ['chair', false],
                ],
            ],
            [
                'name' => 'Vocabulary Meaning: What does "teamwork" mean?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Teamwork" means working together with shared effort toward a goal.',
                'options' => [
                    ['working together with shared effort toward a goal', true],
                    ['playing alone and hiding the ball', false],
                ],
            ],
            [
                'name' => 'Vocabulary Meaning: What does "stacked" mean?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Stacked" means piled one on top of another.',
                'options' => [
                    ['piled one on top of another', true],
                    ['buried underground', false],
                ],
            ],
            [
                'name' => 'Unscramble the Word: Unscramble V A E W (hint: to raise your hand and move it).',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'V-A-E-W unscrambles to WAVE.',
                'options' => [
                    ['WAVE', true],
                    ['WEAV', false],
                    ['WAVEH', false],
                    ['VAWED', false],
                ],
            ],
            [
                'name' => 'Unscramble the Word: Unscramble T A M C H (hint: a sports game/competition between teams).',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'T-A-M-C-H unscrambles to MATCH.',
                'options' => [
                    ['MATCH', true],
                    ['CHAMP', false],
                    ['CATCH', false],
                    ['WATCH', false],
                ],
            ],
            [
                'name' => 'Unscramble the Word: Unscramble T O N E S (hint: a small flat rock used in Lagori).',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'T-O-N-E-S unscrambles to STONE.',
                'options' => [
                    ['STONE', true],
                    ['NOTES', false],
                    ['STOVE', false],
                    ['SHONE', false],
                ],
            ],
            [
                'name' => 'Punctuation: Add a full stop (.) or question mark (?) at the end: Both teams shook hands at the end of the match',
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
                'name' => 'A Community Match in My Locality (5 Marks): Choose the best 5–6 sentences about a game or sports match held in your village, colony, or school.',
                'description' => 'Section C — Creative & Functional Writing (5 Marks)',
                'marks' => 5,
                'solution' => 'The paragraph clearly describes a lively community sports match and why it was memorable.',
                'options' => [
                    ['Last Sunday, our colony held a friendly Lagori match. Parents and neighbours cheered from the sidelines. Everyone ran swiftly, stacked stones, and helped each other. Afterward, both teams shared sweets happily.', true],
                    ['My pencil box is blue and yellow. I keep two pencils and an eraser inside it.', false],
                    ['A train runs on iron tracks. A bus has four wheels. Boats sail on water.', false],
                    ['Monday, Tuesday, Wednesday, Thursday. Apple, banana, orange, mango.', false],
                ],
            ],
            [
                'name' => "Respecting Both Teams (5 Marks): Choose the best five clear sentences explaining why clapping for both teams and lifting both captains' hands is a good tradition.",
                'description' => 'Section C — Creative & Functional Writing (5 Marks)',
                'marks' => 5,
                'solution' => 'The paragraph clearly explains how respecting both teams builds friendship, fairness, and sportsmanship.',
                'options' => [
                    ['Clapping for both teams shows true sportsmanship. Every player works hard and gives their best effort. Lifting both captains hands reminds us that friendship matters more than winning and keeps everyone happy.', true],
                    ['Yesterday we visited our uncle farm and saw golden grain stacked near the barn.', false],
                    ['A hen lays eggs and a cow gives us milk. A dog guards our home.', false],
                    ['I wake up early, brush my teeth, and drink a glass of warm milk before school.', false],
                ],
            ],
            [
                'name' => 'Designing a Team Emblem (5 Marks): Choose the best 5–6 sentences describing a team badge for a traditional game, including colours, symbols, and motto.',
                'description' => 'Section C — Creative & Functional Writing (5 Marks)',
                'marks' => 5,
                'solution' => 'The paragraph clearly describes the badge’s colours, symbols, and motivating team motto.',
                'options' => [
                    ['Our team badge for Kho-Kho uses bright blue and gold colours. In the centre, there is a swift deer symbol surrounded by seven stars. Blue stands for calm focus, and gold stands for honest effort. Our team motto is "Play Fair, Stay United!"', true],
                    ['First, turn on the gas stove and boil rice in a big metal cooker for twenty minutes.', false],
                    ['Zebras graze in the zoo. Lions roar in the forest. Six sparrows sit on a sack.', false],
                    ['Blue, red, green, yellow. Pencil, eraser, ruler, book. Sunday, Monday, Tuesday.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData) {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'The Lagori Champions, Assessment-1',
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
