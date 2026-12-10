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

class Class6Chapter4SportsAndWellnessAssessment1Seeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("Sports and Wellness, Assessment-1") under CBSE/NCERT -> Class 6 -> English -> Chapter 4: Sports and Wellness.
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
            ['name' => 'Class 6', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(
            ['name' => 'English', 'syllabus_id' => $syllabus->id]
        );
        $chapter = Chapter::firstOrCreate(
            [
                'name' => 'Chapter 4: Sports and Wellness',
                'subject_id' => $subject->id,
                'standard_id' => $standard->id,
            ],
            ['syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (Questions 1–6)\n"
            .'Nikhil used to walk off the field whenever his team fell behind in a friendly match. '
            .'One afternoon, during a lively game of kho-kho, his teammate Tara tripped near the boundary line yet got up smiling and tapped the next runner cleanly. '
            .'Nikhil saw that Tara cared more about teamwork and fun than keeping score, and from that day on he stayed cheerful win or lose.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'In a quiet park beside a small pond, children gathered after school to stretch, take deep breaths, and practise simple balance postures. '
            .'Their teacher reminded them to keep their mind calm and pay attention to each breath instead of rushing. '
            .'After twenty minutes, the students felt refreshed, steady, and ready to head home.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => "What used to happen when Nikhil's team fell behind at first?",
                'description' => $passage1,
                'solution' => 'Nikhil used to walk off the field whenever his team fell behind.',
                'options' => [
                    ['He walked off the field', true],
                    ['He cheered louder for his teammates', false],
                    ['He shook hands with every runner', false],
                    ['He sat down and laughed happily', false],
                ],
            ],
            [
                'name' => 'What happened to Tara during the game of kho-kho?',
                'description' => $passage1,
                'solution' => 'Tara tripped near the boundary line yet got up smiling and tapped the next runner cleanly.',
                'options' => [
                    ['She tripped near the boundary line, got up smiling, and tapped the next runner', true],
                    ['She ran off the field crying loudly', false],
                    ['She kicked a football into a pond', false],
                    ['She stopped playing and went home', false],
                ],
            ],
            [
                'name' => 'What did Nikhil realise by watching Tara?',
                'description' => $passage1,
                'solution' => 'Nikhil saw that Tara cared more about teamwork and fun than keeping score.',
                'options' => [
                    ['That Tara cared more about teamwork and fun than keeping score', true],
                    ['That winning trophies is the only thing that matters', false],
                    ['That kho-kho has no boundary lines', false],
                    ['That tripping makes a player quit immediately', false],
                ],
            ],
            [
                'name' => 'How did Nikhil change from that day onward?',
                'description' => $passage1,
                'solution' => 'From that day on, Nikhil stayed cheerful win or lose.',
                'options' => [
                    ['He stayed cheerful win or lose', true],
                    ['He stopped playing outdoor games', false],
                    ['He argued with the referee every afternoon', false],
                    ['He refused to join any team again', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Tara cared more about _______ and fun than keeping score.',
                'description' => $passage1,
                'solution' => 'The passage states: "cared more about teamwork and fun than keeping score."',
                'options' => [
                    ['teamwork', true],
                    ['trophies', false],
                    ['homework', false],
                    ['shoes', false],
                ],
            ],
            [
                'name' => 'True or False: Nikhil walked off the field smiling during the very first match.',
                'description' => $passage1,
                'solution' => 'False. Nikhil used to walk off upset when his team fell behind; he only learned to stay cheerful after watching Tara.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'Where did the children gather after school in this passage?',
                'description' => $passage2,
                'solution' => 'They gathered in a quiet park beside a small pond.',
                'options' => [
                    ['In a quiet park beside a small pond', true],
                    ['Inside a noisy shopping mall', false],
                    ['On a busy railway platform', false],
                    ['Inside a dark classroom basement', false],
                ],
            ],
            [
                'name' => 'What did the children do together in the park?',
                'description' => $passage2,
                'solution' => 'They stretched, took deep breaths, and practised simple balance postures.',
                'options' => [
                    ['Stretched, took deep breaths, and practised simple balance postures', true],
                    ['Played loud video games on tablets', false],
                    ['Threw pebbles into the pond', false],
                    ['Ate spicy snacks and shouted loudly', false],
                ],
            ],
            [
                'name' => 'What reminder did their teacher give them during practice?',
                'description' => $passage2,
                'solution' => 'Their teacher reminded them to keep their mind calm and pay attention to each breath instead of rushing.',
                'options' => [
                    ['To keep their mind calm and pay attention to each breath instead of rushing', true],
                    ['To sprint as fast as possible around the pond', false],
                    ['To finish all poses in ten seconds flat', false],
                    ['To hold their breath for five minutes', false],
                ],
            ],
            [
                'name' => 'How did the students feel after twenty minutes?',
                'description' => $passage2,
                'solution' => 'After twenty minutes, the students felt refreshed, steady, and ready to head home.',
                'options' => [
                    ['Refreshed, steady, and ready to head home', true],
                    ['Tired, grumpy, and dizzy', false],
                    ['Frightened and out of breath', false],
                    ['Bored and sleepy', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: Why did the teacher ask them to keep their mind calm and focus on their breath?',
                'description' => $passage2,
                'solution' => 'So they would pay attention and practise mindfully rather than rushing.',
                'options' => [
                    ['So they would pay attention and practise mindfully rather than rushing', true],
                    ['Because talking is banned in every park forever', false],
                    ['So they could finish in ten seconds', false],
                    ['So they would fall asleep on the grass', false],
                ],
            ],
            [
                'name' => 'True or False: The children felt tired and upset after twenty minutes.',
                'description' => $passage2,
                'solution' => 'False. After twenty minutes, they felt refreshed, steady, and ready to head home.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section B — Sports, Games & Evening Play Vocabulary (Q13-Q20)
            [
                'name' => 'A match played for fun and practice without strict tournament pressure is a _______.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sports, Games & Evening Play Vocabulary',
                'solution' => 'A match played for fun and practice without tournament pressure is a "friendly match".',
                'options' => [
                    ['friendly match', true],
                    ['final championship', false],
                    ['penalty box', false],
                    ['wooden trophy', false],
                ],
            ],
            [
                'name' => 'The person you play against in a match is your _______.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sports & Games Vocabulary',
                'solution' => 'The person you compete against in a match is your "opponent".',
                'options' => [
                    ['opponent', true],
                    ['spectator', false],
                    ['referee', false],
                    ['coach', false],
                ],
            ],
            [
                'name' => 'Keeping count of points scored during a game is maintaining a _______.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sports & Games Vocabulary',
                'solution' => 'Keeping count of points or scores is maintaining a "tally of marks".',
                'options' => [
                    ['tally of marks', true],
                    ['goalpost', false],
                    ['whistle', false],
                    ['cricket bat', false],
                ],
            ],
            [
                'name' => 'Playing fairly, respecting rules, and enjoying the game show _______.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sports & Games Vocabulary',
                'solution' => 'Fairness, respect for rules, and good attitude show "sporting spirit".',
                'options' => [
                    ['sporting spirit', true],
                    ['selfishness', false],
                    ['dishonesty', false],
                    ['anger', false],
                ],
            ],
            [
                'name' => 'Which sport involves holding your breath and tagging opponents while returning to your side?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sports & Games',
                'solution' => 'Kabaddi involves chanting continuously on one breath while tagging opponents and returning safely.',
                'options' => [
                    ['kabaddi', true],
                    ['badminton', false],
                    ['chess', false],
                    ['carrom', false],
                ],
            ],
            [
                'name' => 'Which activity involves swimming and kicking in cool water in a pool?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sports & Wellness',
                'solution' => 'Swimming is done in water in a pool.',
                'options' => [
                    ['swimming', true],
                    ['chess', false],
                    ['carrom', false],
                    ['ludo', false],
                ],
            ],
            [
                'name' => 'Name another natural water body besides a creek:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Evening Play & Nature',
                'solution' => 'A lake (as well as sea, stream, or canal) is a water body.',
                'options' => [
                    ['lake', true],
                    ['playground', false],
                    ['terrace', false],
                    ['court', false],
                ],
            ],
            [
                'name' => 'Which word means native to a particular region or place?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary',
                'solution' => '"indigenous" means native to or originating in a particular region.',
                'options' => [
                    ['indigenous', true],
                    ['foreign', false],
                    ['imported', false],
                    ['distant', false],
                ],
            ],

            // Section B — Verbs: First Action (Past Perfect) vs. Second Action (Past) (Q21-Q26)
            [
                'name' => 'Identify the first (earlier) action verb: "Surya smiled because he had enjoyed the match."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Past Perfect vs. Simple Past',
                'solution' => '"had enjoyed" (Past Perfect) happened first before Surya smiled.',
                'options' => [
                    ['had enjoyed', true],
                    ['smiled', false],
                ],
            ],
            [
                'name' => 'Identify the second (later) action verb: "The bell rang after the students had packed their bags."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Past Perfect vs. Simple Past',
                'solution' => '"rang" (Simple Past) happened second, after the students had packed their bags.',
                'options' => [
                    ['rang', true],
                    ['had packed', false],
                ],
            ],
            [
                'name' => 'Fill in the past perfect form of "complete": Prabhat _______ already _______ his drawing before playtime.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Past Perfect Tense',
                'solution' => 'Past perfect uses "had + past participle (completed)" -> "had ... completed".',
                'options' => [
                    ['had / completed', true],
                    ['has / completed', false],
                    ['was / completing', false],
                    ['did / complete', false],
                ],
            ],
            [
                'name' => 'Fill in the past perfect form of "play": Before joining the school club, Meera _______ table tennis at home.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Past Perfect Tense',
                'solution' => 'Past perfect uses "had + past participle (played)" -> "had played".',
                'options' => [
                    ['had played', true],
                    ['has played', false],
                    ['was playing', false],
                    ['plays', false],
                ],
            ],
            [
                'name' => 'Fill in the past perfect form of "learn": By the end of the month, Rohan _______ several new poses.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Past Perfect Tense',
                'solution' => 'Past perfect uses "had + past participle (learned/learnt)" -> "had learned".',
                'options' => [
                    ['had learned', true],
                    ['has learned', false],
                    ['was learning', false],
                    ['learns', false],
                ],
            ],
            [
                'name' => 'Fill in the past perfect form of "never see": Until that trip, Tara _______ such a wide lake.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Past Perfect Tense',
                'solution' => 'Past perfect uses "had + never + past participle (seen)" -> "had never seen".',
                'options' => [
                    ['had never seen', true],
                    ['has never seen', false],
                    ['was never seeing', false],
                    ['never sees', false],
                ],
            ],

            // Section B — Word Pairs, Poetic Devices & Word Building (Q27-Q34)
            [
                'name' => 'Choose practice (noun) or practise (verb): Good _______ makes teamwork stronger.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Word Pairs (practice/practise, advice/advise)',
                'solution' => '"Good practice" requires the noun form spelled with a "c" (practice).',
                'options' => [
                    ['practice', true],
                    ['practise', false],
                ],
            ],
            [
                'name' => 'Choose practice (noun) or practise (verb): Let us _______ running lightly on the grass.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Word Pairs',
                'solution' => 'After "Let us", an action verb is needed -> "practise" (with an "s").',
                'options' => [
                    ['practise', true],
                    ['practice', false],
                ],
            ],
            [
                'name' => 'Choose advice (noun) or advise (verb): Grandfather gave wise _______ about keeping a calm mind.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Word Pairs',
                'solution' => '"wise advice" requires the noun form spelled with a "c" (advice).',
                'options' => [
                    ['advice', true],
                    ['advise', false],
                ],
            ],
            [
                'name' => 'Choose advice (noun) or advise (verb): Coaches _______ warming up before any vigorous sport.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Word Pairs',
                'solution' => 'Here an action verb is needed -> "advise" (with an "s").',
                'options' => [
                    ['advise', true],
                    ['advice', false],
                ],
            ],
            [
                'name' => 'Saying "The evening breeze whispered through the trees" uses _______.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Poetic Devices',
                'solution' => 'Giving a human action ("whispered") to the evening breeze is personification.',
                'options' => [
                    ['personification', true],
                    ['a riddle', false],
                    ['a contraction', false],
                    ['a homophone', false],
                ],
            ],
            [
                'name' => 'In a poem about running fast, breaking words across lines to show breathlessness highlights _______.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Poetic Devices',
                'solution' => 'Breaking lines to show breathlessness highlights pace and breath.',
                'options' => [
                    ['pace and breath', true],
                    ['alphabetical order', false],
                    ['mathematical tables', false],
                    ['silent letters', false],
                ],
            ],
            [
                'name' => 'Choose a valid word of 3 or more letters made using consecutive letters from "BADMINTON":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Word Building',
                'solution' => 'BAD, MINT, and TON are formed directly from consecutive letters in BADMINTON.',
                'options' => [
                    ['MINT', true],
                    ['GOAL', false],
                    ['PARK', false],
                    ['TEAM', false],
                ],
            ],
            [
                'name' => 'Choose a valid word of 3 or more letters made using consecutive letters from "BASKETBALL":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Word Building',
                'solution' => 'BALL (and BASK, ASK, ALL) are formed directly from consecutive letters in BASKETBALL.',
                'options' => [
                    ['BALL', true],
                    ['SWIM', false],
                    ['YOGA', false],
                    ['RACE', false],
                ],
            ],

            // Section B — Magic Words & Riddle Checks (Q35-Q42)
            [
                'name' => 'Which magic word fits best when asking a friend to pass the ball or share a book?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Magic Words (please, thank you, sorry)',
                'solution' => '"please" makes a polite request.',
                'options' => [
                    ['please', true],
                    ['sorry', false],
                    ['hurrah', false],
                    ['never', false],
                ],
            ],
            [
                'name' => "Which magic word fits best after forgetting to bring a classmate's notebook?",
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Magic Words',
                'solution' => '"sorry" expresses a sincere apology.',
                'options' => [
                    ['sorry', true],
                    ['thank you', false],
                    ['please', false],
                    ['congratulations', false],
                ],
            ],
            [
                'name' => 'Which magic word fits best after someone helps you tie your shoelace or explains a rule?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Magic Words',
                'solution' => '"thank you" expresses gratitude for help.',
                'options' => [
                    ['thank you', true],
                    ['sorry', false],
                    ['bye', false],
                    ['excuse', false],
                ],
            ],
            [
                'name' => 'Riddle: I am an odd number; drop one letter and I turn even. What number am I?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Riddle Checks',
                'solution' => 'Dropping "s" from "seven" leaves "even".',
                'options' => [
                    ['Seven', true],
                    ['Eleven', false],
                    ['Three', false],
                    ['Nine', false],
                ],
            ],
            [
                'name' => 'Riddle: Green means go and red means stop. What am I?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Riddle Checks',
                'solution' => 'A traffic light signals go on green and stop on red.',
                'options' => [
                    ['A traffic light', true],
                    ['A skipping rope', false],
                    ['A carrom striker', false],
                    ['A park bench', false],
                ],
            ],
            [
                'name' => 'Riddle: I stay with you in the light, yet you cannot hold me in your hand. What am I?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Riddle Checks',
                'solution' => 'A shadow stays with you in the light, yet cannot be held.',
                'options' => [
                    ['A shadow', true],
                    ['A wooden bat', false],
                    ['A tennis ball', false],
                    ['A water flask', false],
                ],
            ],
            [
                'name' => 'Riddle: I am a three-letter body part spelled the same forwards and backwards. What am I?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Riddle Checks',
                'solution' => '"EYE" has three letters and reads the same forwards and backwards.',
                'options' => [
                    ['Eye', true],
                    ['Arm', false],
                    ['Toe', false],
                    ['Lip', false],
                ],
            ],
            [
                'name' => 'What does the Sanskrit root "yuj" in the word "yoga" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Wellness Facts',
                'solution' => 'The Sanskrit root "yuj" means to join or unite (uniting body, breath, and mind).',
                'options' => [
                    ['To join or unite', true],
                    ['To run fast', false],
                    ['To jump over a fence', false],
                    ['To sleep late', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'My Evening Playtime: Which short paragraph with a title best tells about your evening playtime, the games you play, and what you learn from playing with friends?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Questions 43–50)',
                'solution' => 'It includes a clear title, evening game details, and positive lessons like teamwork and patience.',
                'options' => [
                    ['Title: Playtime in the Breeze. Every evening at 5:30 p.m., my neighbours and I play kabaddi and badminton in the lane. Playing together teaches us fairness, patience, and cheering for every player.', true],
                    ['Kabaddi lane five game.', false],
                    ['Evening playtime means sitting alone staring at shoes.', false],
                    ['Yesterday I forgot my red pencil at home.', false],
                ],
            ],
            [
                'name' => 'Why Yoga Matters: Which short paragraph best shares how breathing, stretching, and calm focus support wellness?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Why Yoga Matters',
                'solution' => 'It connects slow breathing, gentle stretching, and calm focus directly to overall body and mind wellness.',
                'options' => [
                    ['Yoga supports overall wellness by uniting body, breath, and mind. Gentle stretches improve balance and keep muscles flexible. Deep breathing slows down racing thoughts and builds calm focus for schoolwork and play.', true],
                    ['Yoga makes muscles stiff and minds noisy.', false],
                    ['Stretch breath muscle calm.', false],
                    ['Wellness only comes from eating salty chips.', false],
                ],
            ],
            [
                'name' => 'Reflecting on a Game: Which short reflection best describes a close game and how enjoying the game matters more than just winning?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Reflecting on a Game',
                'solution' => 'It reflects warmly on a close match and emphasizes enjoyment, fair play, and friendship over the score.',
                'options' => [
                    ['Our class played a thrilling carrom tie-breaker yesterday afternoon. Even though our pair lost by one point, we laughed at lucky shots and applauded the winners. Enjoying every turn together mattered far more than the score!', true],
                    ['Carrom tie shot point.', false],
                    ['We threw the carrom board away because we lost.', false],
                    ['Winning by breaking rules is best.', false],
                ],
            ],
            [
                'name' => "Athlete Inspiration Notes: Which four-bullet summary highlights a sportsperson's journey—practice, family support, challenges, and success?",
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Athlete Inspiration Notes',
                'solution' => 'It presents four clear, accurate bullet points covering practice, family support, challenges, and success.',
                'options' => [
                    ['• Athlete: Mary Kom (Boxing) • Family Support: Parents encouraged her dreams • Challenge: Balanced modest means and tough training • Success: Six-time World Champion and Olympic bronze medallist.', true],
                    ['• Athlete: Nobody • Support: Zero • Challenge: None • Success: Unknown.', false],
                    ['Boxing medal world champion.', false],
                    ['• Athletes never face challenges or practice.', false],
                ],
            ],
            [
                'name' => 'Request & Apology Sentences: Which pair gives one polite request with "please" and one sincere apology with "sorry"?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Request & Apology',
                'solution' => 'Sentence 1 uses "please" politely; Sentence 2 uses "sorry" sincerely for a small mistake.',
                'options' => [
                    ['1. Please could you lend me your spare skipping rope for one round? 2. I am sorry for knocking over your water bottle by mistake.', true],
                    ['1. Throw that rope at me now! 2. You spilled it yourself!', false],
                    ['1. Please rope round. 2. Sorry bottle mistake.', false],
                    ['1. Sorry lend me your rope? 2. Please for breaking it.', false],
                ],
            ],
            [
                'name' => 'Gratitude Sentences: Which two short sentences thank a teammate, teacher, or parent for their help or encouragement?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Gratitude Sentences',
                'solution' => 'Both sentences warmly and clearly thank a teammate/coach/parent for specific help and encouragement.',
                'options' => [
                    ['1. Thank you, Coach, for teaching us how to warm up safely before every match. 2. I am grateful to my teammate Tara for encouraging me with a smile when I missed a pass.', true],
                    ['1. Coach match pass smile. 2. Thank you Tara.', false],
                    ['1. Nobody helped me at all. 2. I won everything alone.', false],
                    ['1. Encouraging teammates is a waste of time.', false],
                ],
            ],
            [
                'name' => 'Original Sport or Game Riddle: Which 4-line riddle gives clues about a sport or game and ends with "What sport/game am I?"',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Game Riddle',
                'solution' => 'It gives four playful clues about football (round ball, kicking, goalkeeper, goal net) ending with the prompt question.',
                'options' => [
                    ['I am kicked with feet across green grass, / Players dribble, dodge, and pass. / Aim me past the keeper’s net, / To score a goal you won’t forget! What sport/game am I? (Football)', true],
                    ['I am a chair. Sit on me. Four wooden legs.', false],
                    ['Grass kick net goal.', false],
                    ['Football is played with bowling pins in a pool.', false],
                ],
            ],
            [
                'name' => 'Sunset & End of Play: Which four-sentence response describes what happens outdoors as evening turns to night and it is time to head home?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Sunset & End of Play',
                'solution' => 'It uses four clear sensory sentences describing fading sunset light, street lamps glowing, and walking happily home.',
                'options' => [
                    ['Soft orange light faded behind tall trees as cool evening air drifted across the park. Street lamps flickered on while birds settled in nests. Tired yet cheerful, we packed our bat and waved goodbye. It was time to head home.', true],
                    ['Tree park lamp dinner.', false],
                    ['The sun rises brightly at ten o’clock at night.', false],
                    ['Children never go home when night falls.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Sports and Wellness, Assessment-1',
                    'standard_id' => $standard->id,
                    'subject_id' => $subject->id,
                    'chapter_id' => $chapter->id,
                ],
                [
                    'syllabus_id' => $syllabus->id,
                    'type' => 1,
                    'duration' => 90,
                    'status' => 1,
                    'created_by' => $admin->id,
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
