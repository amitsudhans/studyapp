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

class Class4Chapter9HekkoAssessment1Seeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("Hekko, Assessment-1") under CBSE/NCERT -> Class 4 -> English -> Chapter 9: Hekko.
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
            ['name' => 'Chapter 9: Hekko', 'subject_id' => $subject->id],
            ['standard_id' => $standard->id, 'syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (Questions 1–6)\n"
            .'In a mountain village, two teams of eleven players each gathered for a lively circle match after a toss decided which side stayed inside and which stayed outside. '
            .'The inside team linked arms to hold their ground while challengers stepped in to test their strength and speed. '
            .'Points were scored whenever a player was put out, and the match ended when time ran out or one side lost all its players.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'During the school sports week, children tried several traditional activities in the courtyard. '
            .'Some flicked small glass marbles toward a circle, while others spun tops with a string or flew colourful kites in the open breeze. '
            .'Teachers smiled watching the children laugh, take turns fairly, and encourage one another.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'How many players were in each team?',
                'description' => $passage1,
                'solution' => 'Two teams of eleven players each gathered for the match.',
                'options' => [
                    ['Seven players', false],
                    ['Eleven players', true],
                    ['Five players', false],
                    ['Three players', false],
                ],
            ],
            [
                'name' => 'What decided which team stayed inside or outside at the start?',
                'description' => 'Section A — Passage 1',
                'solution' => 'A toss decided which side stayed inside and which stayed outside.',
                'options' => [
                    ['A toss', true],
                    ['A race', false],
                    ['A riddle', false],
                    ['A song', false],
                ],
            ],
            [
                'name' => 'How did the inside team hold its ground?',
                'description' => 'Section A — Passage 1',
                'solution' => 'The inside team linked arms to hold their ground.',
                'options' => [
                    ['They linked arms', true],
                    ['They sat on wooden benches', false],
                    ['They built a brick wall', false],
                    ['They hid behind trees', false],
                ],
            ],
            [
                'name' => 'Name two ways the match could end according to the passage.',
                'description' => 'Section A — Passage 1',
                'solution' => 'The match ended when time ran out or one side lost all its players.',
                'options' => [
                    ['When time ran out or one side lost all its players', true],
                    ['When it started snowing or everyone felt hungry', false],
                    ['When the ball broke or the bell rang for lunch', false],
                    ['When spectators left or the sun rose', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Points were scored whenever a player was put _______.',
                'description' => 'Section A — Passage 1',
                'solution' => 'Points were scored whenever a player was put out.',
                'options' => [
                    ['out', true],
                    ['in', false],
                    ['up', false],
                    ['down', false],
                ],
            ],
            [
                'name' => 'True or False: Each team had only three players in total.',
                'description' => 'Section A — Passage 1',
                'solution' => 'False — each team had eleven players.',
                'options' => [
                    ['True', false],
                    ['False (each team had eleven players)', true],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'Where did the children try several traditional activities?',
                'description' => $passage2,
                'solution' => 'The children tried several traditional activities in the courtyard.',
                'options' => [
                    ['In the courtyard', true],
                    ['Inside the library', false],
                    ['On a railway bridge', false],
                    ['In a dark basement', false],
                ],
            ],
            [
                'name' => 'What did some children do with small glass marbles?',
                'description' => 'Section A — Passage 2',
                'solution' => 'Some flicked small glass marbles toward a circle.',
                'options' => [
                    ['Flicked them toward a circle', true],
                    ['Put them inside a soup pot', false],
                    ['Dropped them in a well', false],
                    ['Glued them onto paper', false],
                ],
            ],
            [
                'name' => 'Name two other activities mentioned in the passage.',
                'description' => 'Section A — Passage 2',
                'solution' => 'Others spun tops with a string or flew colourful kites.',
                'options' => [
                    ['Spinning tops and flying colourful kites', true],
                    ['Playing chess and video games', false],
                    ['Swimming and ice skating', false],
                    ['Cooking rice and baking bread', false],
                ],
            ],
            [
                'name' => 'How did the teachers feel watching the children?',
                'description' => 'Section A — Passage 2',
                'solution' => 'Teachers smiled watching the children laugh, take turns fairly, and encourage one another.',
                'options' => [
                    ['Happy (they smiled watching the children)', true],
                    ['Angry and worried', false],
                    ['Sleepy and bored', false],
                    ['Frightened of the wind', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: What did the children do while playing?',
                'description' => 'Section A — Passage 2',
                'solution' => 'The children laughed, took turns fairly, and encouraged one another.',
                'options' => [
                    ['Laugh, take turns fairly, and encourage one another', true],
                    ['Argue and refuse to share turns', false],
                    ['Sit silently in a dark room', false],
                ],
            ],
            [
                'name' => 'True or False: Nobody spun a top or flew a kite during sports week.',
                'description' => 'Section A — Passage 2',
                'solution' => 'False — children spun tops with a string and flew colourful kites.',
                'options' => [
                    ['True', false],
                    ['False (children spun tops and flew colourful kites)', true],
                ],
            ],

            // Section B — Homophones (Q13-Q22)
            [
                'name' => 'Homophones — Fill in the blank (there / their): Look over _______! The match is about to start.',
                'description' => 'Section B — Homophones',
                'solution' => '"Over there" points to a place.',
                'options' => [
                    ['there', true],
                    ['their', false],
                ],
            ],
            [
                'name' => 'Homophones — Fill in the blank (there / their): The players cheered loudly for _______ captain.',
                'description' => 'Section B — Homophones',
                'solution' => '"Their" shows possession (belonging to the players).',
                'options' => [
                    ['there', false],
                    ['their', true],
                ],
            ],
            [
                'name' => 'Homophones — Fill in the blank (two / too): I have _______ brothers who love playing outdoor games.',
                'description' => 'Section B — Homophones',
                'solution' => '"Two" is the number (2).',
                'options' => [
                    ['two', true],
                    ['too', false],
                ],
            ],
            [
                'name' => 'Homophones — Fill in the blank (two / too): The bag was _______ heavy to carry alone.',
                'description' => 'Section B — Homophones',
                'solution' => '"Too" means excessively / very.',
                'options' => [
                    ['two', false],
                    ['too', true],
                ],
            ],
            [
                'name' => 'Homophones — Fill in the blank (threw / through): Rohan _______ the ball gently to his teammate.',
                'description' => 'Section B — Homophones',
                'solution' => '"Threw" is the past tense of throw.',
                'options' => [
                    ['threw', true],
                    ['through', false],
                ],
            ],
            [
                'name' => 'Homophones — Fill in the blank (threw / through): The wind blew softly _______ the open trees.',
                'description' => 'Section B — Homophones',
                'solution' => '"Through" means passing across/among.',
                'options' => [
                    ['threw', false],
                    ['through', true],
                ],
            ],
            [
                'name' => 'Homophones — Fill in the blank (cot / caught): She _______ a cold after getting wet in the rain.',
                'description' => 'Section B — Homophones',
                'solution' => '"Caught" is the past tense of catch.',
                'options' => [
                    ['cot', false],
                    ['caught', true],
                ],
            ],
            [
                'name' => 'Homophones — Fill in the blank (cot / caught): Grandfather rested on a woven _______ in the courtyard.',
                'description' => 'Section B — Homophones',
                'solution' => 'A "cot" is a small bed.',
                'options' => [
                    ['cot', true],
                    ['caught', false],
                ],
            ],
            [
                'name' => 'Homophones — Fill in the blank (right / write): That is the _______ answer to the question!',
                'description' => 'Section B — Homophones',
                'solution' => '"Right" means correct.',
                'options' => [
                    ['right', true],
                    ['write', false],
                ],
            ],
            [
                'name' => 'Homophones — Fill in the blank (right / write): Can you _______ a short poem about games?',
                'description' => 'Section B — Homophones',
                'solution' => '"Write" is the action of writing words.',
                'options' => [
                    ['right', false],
                    ['write', true],
                ],
            ],

            // Section B — Animal Sounds & Vocabulary (Q23-Q32)
            [
                'name' => 'Animal Sounds: Choose the sound a tiger makes (roars / coos / bleats).',
                'description' => 'Section B — Animal Sounds & Vocabulary',
                'solution' => 'A tiger roars.',
                'options' => [
                    ['roars', true],
                    ['coos', false],
                    ['bleats', false],
                    ['neighs', false],
                ],
            ],
            [
                'name' => 'Animal Sounds: Choose the sound a horse makes (whoops / neighs / trumpets).',
                'description' => 'Section B — Animal Sounds & Vocabulary',
                'solution' => 'A horse neighs.',
                'options' => [
                    ['whoops', false],
                    ['neighs', true],
                    ['trumpets', false],
                    ['coos', false],
                ],
            ],
            [
                'name' => 'Animal Sounds: Choose the sound an elephant makes (trumpets / bleats / neighs).',
                'description' => 'Section B — Animal Sounds & Vocabulary',
                'solution' => 'An elephant trumpets.',
                'options' => [
                    ['trumpets', true],
                    ['bleats', false],
                    ['neighs', false],
                    ['roars', false],
                ],
            ],
            [
                'name' => 'Animal Sounds: Choose the sound a dove makes (coos / roars / whoops).',
                'description' => 'Section B — Animal Sounds & Vocabulary',
                'solution' => 'A dove coos.',
                'options' => [
                    ['coos', true],
                    ['roars', false],
                    ['whoops', false],
                    ['bleats', false],
                ],
            ],
            [
                'name' => 'Animal Sounds: Choose the sound a goat makes (bleats / trumpets / coos).',
                'description' => 'Section B — Animal Sounds & Vocabulary',
                'solution' => 'A goat bleats.',
                'options' => [
                    ['bleats', true],
                    ['trumpets', false],
                    ['coos', false],
                    ['neighs', false],
                ],
            ],
            [
                'name' => 'Animal Sounds: Choose the sound a monkey makes (whoops / bleats / neighs).',
                'description' => 'Section B — Animal Sounds & Vocabulary',
                'solution' => 'A monkey whoops.',
                'options' => [
                    ['whoops', true],
                    ['bleats', false],
                    ['neighs', false],
                    ['coos', false],
                ],
            ],
            [
                'name' => 'Vocabulary: What does "challenge" mean?',
                'description' => 'Section B — Animal Sounds & Vocabulary',
                'solution' => '"Challenge" means to invite someone to a contest or test of skill.',
                'options' => [
                    ['invite someone to a contest or test of skill', true],
                    ['pack a schoolbag', false],
                ],
            ],
            [
                'name' => 'Vocabulary: What does "declared" mean?',
                'description' => 'Section B — Animal Sounds & Vocabulary',
                'solution' => '"Declared" means announced or stated clearly.',
                'options' => [
                    ['announced or stated clearly', true],
                    ['hid under a blanket', false],
                ],
            ],
            [
                'name' => 'Vocabulary: What does "identified" mean?',
                'description' => 'Section B — Animal Sounds & Vocabulary',
                'solution' => '"Identified" means recognised or found out who or what someone/something is.',
                'options' => [
                    ['recognised or found out who/what someone is', true],
                    ['jumped over a fence', false],
                ],
            ],
            [
                'name' => 'Unscramble M T A H C (hint: a game or contest between two teams).',
                'description' => 'Section B — Animal Sounds & Vocabulary',
                'solution' => 'M-T-A-H-C unscrambles to MATCH.',
                'options' => [
                    ['MATCH', true],
                    ['CHAMP', false],
                    ['CATCH', false],
                    ['WATCH', false],
                ],
            ],

            // Section B — Simple Past Tense (Q33-Q40)
            [
                'name' => 'Add -ed to point: Mother _______ at the children playing in the park.',
                'description' => 'Section B — Simple Past Tense',
                'solution' => 'point + ed = pointed.',
                'options' => [
                    ['pointed', true],
                    ['pointing', false],
                    ['points', false],
                    ['point', false],
                ],
            ],
            [
                'name' => 'Add -ed to watch: We _______ the exciting match from the side.',
                'description' => 'Section B — Simple Past Tense',
                'solution' => 'watch + ed = watched.',
                'options' => [
                    ['watched', true],
                    ['watching', false],
                    ['watches', false],
                    ['watch', false],
                ],
            ],
            [
                'name' => 'Add -ed to join: I _______ my friends in the courtyard after lunch.',
                'description' => 'Section B — Simple Past Tense',
                'solution' => 'join + ed = joined.',
                'options' => [
                    ['joined', true],
                    ['joining', false],
                    ['joins', false],
                    ['join', false],
                ],
            ],
            [
                'name' => 'Add -ed to notice: Meera _______ two small birds near the pond.',
                'description' => 'Section B — Simple Past Tense',
                'solution' => 'notice + d = noticed.',
                'options' => [
                    ['noticed', true],
                    ['noticing', false],
                    ['notices', false],
                    ['notice', false],
                ],
            ],
            [
                'name' => 'Add -ed to play: The children _______ happily in the sunny field.',
                'description' => 'Section B — Simple Past Tense',
                'solution' => 'play + ed = played.',
                'options' => [
                    ['played', true],
                    ['playing', false],
                    ['plays', false],
                    ['play', false],
                ],
            ],
            [
                'name' => 'Choose the irregular past tense of "drive": (drove / drived)',
                'description' => 'Section B — Simple Past Tense',
                'solution' => 'The irregular past tense of "drive" is "drove".',
                'options' => [
                    ['drove', true],
                    ['drived', false],
                ],
            ],
            [
                'name' => 'Choose the irregular past tense of "go": (goed / went)',
                'description' => 'Section B — Simple Past Tense',
                'solution' => 'The irregular past tense of "go" is "went".',
                'options' => [
                    ['goed', false],
                    ['went', true],
                ],
            ],
            [
                'name' => 'Choose the irregular past tense of "eat": (eated / ate)',
                'description' => 'Section B — Simple Past Tense',
                'solution' => 'The irregular past tense of "eat" is "ate".',
                'options' => [
                    ['eated', false],
                    ['ate', true],
                ],
            ],

            // Section B — Sentences & Questions (Q41-Q42)
            [
                'name' => 'Identify as Sentence or Question: Where do you play in the evening?',
                'description' => 'Section B — Sentences & Questions',
                'solution' => 'It asks a question and ends with (?), so it is a Question.',
                'options' => [
                    ['Sentence', false],
                    ['Question', true],
                ],
            ],
            [
                'name' => 'Identify as Sentence or Question: Skipping rope builds strong legs and balance.',
                'description' => 'Section B — Sentences & Questions',
                'solution' => 'It states a fact and ends with (.), so it is a Sentence.',
                'options' => [
                    ['Sentence', true],
                    ['Question', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'Rule Book — Game Title & Players (Q43): Which option clearly gives a game name and number of players?',
                'description' => 'Section C — Creative & Functional Writing',
                'solution' => 'It clearly states both the game title and the number of players.',
                'options' => [
                    ['Game Title: Circle Tag | Players: 8 to 12 players (two equal teams)', true],
                    ['Yesterday we drank cool water and ate fresh apples.', false],
                    ['The sky is blue and clouds are white.', false],
                    ['Monday, Tuesday, Wednesday, Thursday.', false],
                ],
            ],
            [
                'name' => 'Rule Book — Time & Materials (Q44): Which option clearly states the time duration and materials needed for a new game?',
                'description' => 'Section C — Creative & Functional Writing',
                'solution' => 'It clearly specifies both time duration and materials needed.',
                'options' => [
                    ['Time: 20 minutes | Materials: Chalk for marking boundaries, a handkerchief, and a stopwatch', true],
                    ['My pencil box is red and keeps two erasers.', false],
                    ['Lions roar in the forest and cows eat grass.', false],
                    ['Books, notebooks, and rulers are on the shelf.', false],
                ],
            ],
            [
                'name' => 'Rule Book — How to Play (Q45): Choose the best two clear rules for starting and playing your game.',
                'description' => 'Section C — Creative & Functional Writing',
                'solution' => 'The two rules explain clearly how to start and score points.',
                'options' => [
                    ['Rule 1: Toss a coin to pick which team starts inside the chalk circle. Rule 2: Score one point for each safe round completed before the whistle blows.', true],
                    ['Rule 1: Apples are red. Rule 2: Trains run on tracks.', false],
                    ['Rule 1: Sleep early at night. Rule 2: Brush your teeth.', false],
                    ['Rule 1: Blue sky. Rule 2: Green grass.', false],
                ],
            ],
            [
                'name' => 'Rule Book — Foul Rule (Q46): Choose the clearest foul rule and its consequence.',
                'description' => 'Section C — Creative & Functional Writing',
                'solution' => 'It clearly states what action is a foul and what happens as a consequence.',
                'options' => [
                    ['Foul: Pushing another player or crossing the boundary line early. Consequence: The player sits out for one round.', true],
                    ['Foul: Smiling at your friends. Consequence: Everyone goes home.', false],
                    ['Foul: Wearing clean shoes. Consequence: Drink a glass of water.', false],
                    ['Foul: Listening to the referee. Consequence: Sing a song.', false],
                ],
            ],
            [
                'name' => 'Traditional Game Description (Q47): Identify the rhythmic game where two players raise their arms to form an arch while others walk underneath singing.',
                'description' => 'Section C — Creative & Functional Writing',
                'solution' => 'London Bridge / Oranges and Lemons (Posham Pa) is a classic arch-passing singing game.',
                'options' => [
                    ['Posham Pa (Arch Passing Game)', true],
                    ['Chess', false],
                    ['Carrom', false],
                    ['Ludo', false],
                ],
            ],
            [
                'name' => 'Traditional Game Description (Q48): Identify the game where players flick small round glass balls to hit targets in a circle.',
                'description' => 'Section C — Creative & Functional Writing',
                'solution' => 'Kancha (Marbles) is played by flicking small round glass balls toward targets in a circle.',
                'options' => [
                    ['Kancha (Marbles)', true],
                    ['Badminton', false],
                    ['Cricket', false],
                    ['Hockey', false],
                ],
            ],
            [
                'name' => 'Short Paragraph — My Favourite Outdoor Game (Q49): Choose the best 4–5 sentences about an outdoor game and how it keeps you active.',
                'description' => 'Section C — Creative & Functional Writing',
                'solution' => 'The paragraph clearly describes the outdoor game and how it keeps the player active and healthy.',
                'options' => [
                    ['My favourite outdoor game is Kho-Kho. I play it with my classmates in the school ground every afternoon. Sprinting and turning quickly make my legs strong and improve my balance. Playing outdoors keeps me active, healthy, and cheerful.', true],
                    ['My school bag is blue and yellow. I keep two pencils and an eraser inside it.', false],
                    ['A train runs on iron tracks. A bus has four wheels. Boats sail on water.', false],
                    ['Monday, Tuesday, Wednesday, Thursday. Apple, banana, orange, mango.', false],
                ],
            ],
            [
                'name' => 'Community & Celebration Note (Q50): Choose the best 3–4 sentences about how local games and festivals keep traditions alive and bring neighbours together.',
                'description' => 'Section C — Creative & Functional Writing',
                'solution' => 'The note clearly explains how local games and festivals preserve traditions and unite neighbours.',
                'options' => [
                    ['Local games and seasonal festivals keep our cultural traditions alive for young children. Neighbours gather in open grounds to play, cheer, and share festive dishes together. Celebrating as one community builds lasting warmth and friendship.', true],
                    ['Yesterday I bought a ruler and two notebooks from the stationery shop.', false],
                    ['A hen lays eggs and a cow gives us milk. A dog guards our home.', false],
                    ['I wake up early, brush my teeth, and drink a glass of warm milk before school.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData) {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Hekko, Assessment-1',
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
                        'marks' => 1,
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
