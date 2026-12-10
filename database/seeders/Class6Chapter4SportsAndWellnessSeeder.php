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

class Class6Chapter4SportsAndWellnessSeeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("Sports and Wellness, Assessment") under CBSE/NCERT -> Class 6 -> English -> Chapter 4: Sports and Wellness,
     * replacing any previous placeholder Chapter 4 exams/questions.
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

        $chapter = Chapter::where('subject_id', $subject->id)
            ->where('standard_id', $standard->id)
            ->where('name', 'like', 'Chapter 4:%')
            ->first();

        if ($chapter) {
            $chapter->update(['name' => 'Chapter 4: Sports and Wellness']);
        } else {
            $chapter = Chapter::firstOrCreate(
                [
                    'name' => 'Chapter 4: Sports and Wellness',
                    'subject_id' => $subject->id,
                    'standard_id' => $standard->id,
                ],
                ['syllabus_id' => $syllabus->id]
            );
        }

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (Questions 1–6)\n"
            .'Aarav loved winning carrom matches so much that losing even a single round made him sulk. '
            .'When a new classmate named Meera joined the club, she played fast, laughed at her own mistakes, and cheered loudly even when her coin missed the pocket. '
            .'Watching Meera over a week, Aarav saw that she enjoyed every match regardless of the final tally, so he began playing with a smile and stopped worrying about every point.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'Every morning at sunrise, Kavita joined her grandfather on a quiet terrace to stretch their arms, breathe slowly, and hold simple yoga poses. '
            ."At first Kavita's back felt stiff, yet steady breath and calm focus helped her relax before school. "
            .'By the time she walked downstairs, she felt energetic, cheerful, and ready for her lessons.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'How did Aarav react to losing a round at the start of the story?',
                'description' => $passage1,
                'solution' => 'Losing even a single round made Aarav sulk.',
                'options' => [
                    ['He sulked when he lost even a single round', true],
                    ['He cheered loudly and hugged his opponent', false],
                    ['He left the school forever', false],
                    ['He broke the carrom board', false],
                ],
            ],
            [
                'name' => 'How did Meera behave during matches even when she made mistakes?',
                'description' => $passage1,
                'solution' => 'She played fast, laughed at her own mistakes, and cheered loudly even when her coin missed the pocket.',
                'options' => [
                    ['She laughed at her mistakes and cheered loudly', true],
                    ['She cried and blamed her teammates', false],
                    ['She refused to touch the striker', false],
                    ['She sat silently without smiling', false],
                ],
            ],
            [
                'name' => 'What did Aarav notice after watching Meera for a week?',
                'description' => $passage1,
                'solution' => 'Aarav saw that she enjoyed every match regardless of the final tally.',
                'options' => [
                    ['That she enjoyed every match regardless of the final tally', true],
                    ['That she secretly kept extra coins in her pocket', false],
                    ['That she hated playing carrom indoors', false],
                    ['That she never counted any points', false],
                ],
            ],
            [
                'name' => "How did Aarav's own attitude change by the end of the passage?",
                'description' => $passage1,
                'solution' => 'He began playing with a smile and stopped worrying about every point.',
                'options' => [
                    ['He began playing with a smile and stopped worrying about every point', true],
                    ['He quit the club and gave away his board', false],
                    ['He became even angrier after losing', false],
                    ['He started playing only by himself', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Aarav stopped worrying about every _______ once he saw how Meera played.',
                'description' => $passage1,
                'solution' => 'The passage states: "stopped worrying about every point."',
                'options' => [
                    ['point', true],
                    ['table', false],
                    ['book', false],
                    ['cloud', false],
                ],
            ],
            [
                'name' => 'True or False: Meera only smiled when she won every single round.',
                'description' => $passage1,
                'solution' => 'False. She laughed at her own mistakes, cheered when she missed, and enjoyed every match regardless of the tally.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'When and where did Kavita practise yoga with her grandfather?',
                'description' => $passage2,
                'solution' => 'She practised every morning at sunrise on a quiet terrace.',
                'options' => [
                    ['Every morning at sunrise on a quiet terrace', true],
                    ['Late at night inside a noisy market', false],
                    ['Every afternoon in a swimming pool', false],
                    ['At noon inside a dark classroom', false],
                ],
            ],
            [
                'name' => 'What activities did they do together on the terrace?',
                'description' => $passage2,
                'solution' => 'They stretched their arms, breathed slowly, and held simple yoga poses.',
                'options' => [
                    ['Stretched their arms, breathed slowly, and held simple yoga poses', true],
                    ['Played loud drums and chased kites', false],
                    ['Painted wooden chairs and benches', false],
                    ['Baked sweet laddus in a pan', false],
                ],
            ],
            [
                'name' => "How did Kavita's back feel at first, and what helped her relax?",
                'description' => $passage2,
                'solution' => "At first Kavita's back felt stiff, and steady breath and calm focus helped her relax.",
                'options' => [
                    ['It felt stiff at first; steady breath and calm focus helped her relax', true],
                    ['It felt frozen; drinking cold ice water helped her', false],
                    ['It felt bruised; running fast helped her', false],
                    ['It felt itchy; sleeping all morning helped her', false],
                ],
            ],
            [
                'name' => 'How did Kavita feel by the time she went downstairs?',
                'description' => $passage2,
                'solution' => 'By the time she walked downstairs, she felt energetic, cheerful, and ready for her lessons.',
                'options' => [
                    ['Energetic, cheerful, and ready for her lessons', true],
                    ['Tired, sleepy, and upset', false],
                    ['Angry and unwilling to go to school', false],
                    ['Too dizzy to eat breakfast', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: Why did Kavita feel ready for school after her morning routine?',
                'description' => $passage2,
                'solution' => 'Calm breathing and gentle movement left her relaxed and energetic.',
                'options' => [
                    ['Calm breathing and gentle movement left her relaxed and energetic', true],
                    ['She skipped breakfast and stayed up all night', false],
                    ['She ran a marathon before sunrise', false],
                    ['She stayed in bed until noon', false],
                ],
            ],
            [
                'name' => 'True or False: Kavita practised yoga late at night in a noisy market.',
                'description' => $passage2,
                'solution' => 'False. She practised every morning at sunrise on a quiet terrace.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section B — Sports, Games & Evening Play Vocabulary (Q13-Q20)
            [
                'name' => 'Choose the meaning of "friendly matches":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sports, Games & Evening Play Vocabulary',
                'solution' => '"Friendly matches" are matches played mainly for fun and enjoyment rather than for a trophy.',
                'options' => [
                    ['Matches played mainly for fun and enjoyment rather than a trophy', true],
                    ['Matches where no rules exist', false],
                    ['Matches played alone in silence', false],
                    ['Matches held only at midnight', false],
                ],
            ],
            [
                'name' => 'Choose the meaning of "opponent":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sports & Games Vocabulary',
                'solution' => 'An "opponent" is someone you compete against in a game or contest.',
                'options' => [
                    ['Someone you compete against in a game', true],
                    ['The referee who blows the whistle', false],
                    ['A wooden carrom striker', false],
                    ['A spectator cheering on the bench', false],
                ],
            ],
            [
                'name' => 'Choose the meaning of "tally of marks":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sports & Games Vocabulary',
                'solution' => 'A "tally of marks" is a record or count of points or scores in a game.',
                'options' => [
                    ['A record of points or scores in a game', true],
                    ['A wooden bat', false],
                    ['A rubber football', false],
                    ['A pair of running shoes', false],
                ],
            ],
            [
                'name' => 'Choose the meaning of "sporting spirit":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sports & Games Vocabulary',
                'solution' => '"Sporting spirit" means fairness, self-control, and respect for players and rules.',
                'options' => [
                    ['Fairness, self-control, and respect for players and rules', true],
                    ['Refusing to shake hands after a game', false],
                    ['Breaking rules whenever you lose', false],
                    ['Shouting angrily at teammates', false],
                ],
            ],
            [
                'name' => 'Which sport involves kicking a ball into a goal and watching out for mud?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sports & Games',
                'solution' => 'Football involves kicking a ball into a goal on an outdoor field.',
                'options' => [
                    ['football', true],
                    ['chess', false],
                    ['carrom', false],
                    ['ludo', false],
                ],
            ],
            [
                'name' => 'Which activity focuses on slow breathing in and out for calm, health, and strength?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Wellness & Yoga',
                'solution' => 'Yoga focuses on slow breathing, mindful postures, calm, health, and strength.',
                'options' => [
                    ['yoga', true],
                    ['ludo', false],
                    ['video gaming', false],
                    ['watching television', false],
                ],
            ],
            [
                'name' => 'Name a natural water body besides a creek:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Evening Play & Nature',
                'solution' => 'A river (as well as lake, pond, or ocean) is a natural water body.',
                'options' => [
                    ['river', true],
                    ['terrace', false],
                    ['stadium', false],
                    ['creekbed', false],
                ],
            ],
            [
                'name' => 'Name an indigenous game from India mentioned in sports/games activities:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sports & Games',
                'solution' => 'Kho-Kho is a traditional indigenous team game from India.',
                'options' => [
                    ['kho-kho', true],
                    ['tennis', false],
                    ['ice hockey', false],
                    ['baseball', false],
                ],
            ],

            // Section B — Verbs: First Action (Past Perfect) vs. Second Action (Past) (Q21-Q26)
            [
                'name' => 'Identify the first (earlier) action verb: "Everyone praised Rohan after he had scored the winning goal."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Past Perfect vs. Simple Past',
                'solution' => '"had scored" (Past Perfect) happened first before everyone praised Rohan.',
                'options' => [
                    ['had scored', true],
                    ['praised', false],
                ],
            ],
            [
                'name' => 'Identify the second (later) action verb: "By the time Neha reached the ground, the warm-up had ended."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Past Perfect vs. Simple Past',
                'solution' => '"reached" (Simple Past) happened second, after the warm-up had ended.',
                'options' => [
                    ['reached', true],
                    ['had ended', false],
                ],
            ],
            [
                'name' => 'Fill in the past perfect form of "finish": Kabir _______ already _______ his lunch before the games period started.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Past Perfect Tense',
                'solution' => 'Past perfect uses "had + past participle (finished)" -> "had ... finished".',
                'options' => [
                    ['had / finished', true],
                    ['has / finished', false],
                    ['was / finishing', false],
                    ['did / finish', false],
                ],
            ],
            [
                'name' => 'Fill in the past perfect form of "practise": Before the match began, the team _______ hard for two weeks.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Past Perfect Tense',
                'solution' => 'Past perfect uses "had + past participle" -> "had practised".',
                'options' => [
                    ['had practised', true],
                    ['has practised', false],
                    ['was practising', false],
                    ['practises', false],
                ],
            ],
            [
                'name' => 'Fill in the past perfect form of "win": By noon, Meera _______ two friendly chess rounds.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Past Perfect Tense',
                'solution' => 'Past perfect uses "had + past participle (won)" -> "had won".',
                'options' => [
                    ['had won', true],
                    ['has won', false],
                    ['was winning', false],
                    ['wins', false],
                ],
            ],
            [
                'name' => 'Fill in the past perfect form of "never meet": Until that morning, Aarav _______ Surya before.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Past Perfect Tense',
                'solution' => 'Past perfect uses "had + never + past participle (met)" -> "had never met".',
                'options' => [
                    ['had never met', true],
                    ['has never met', false],
                    ['was never meeting', false],
                    ['never meets', false],
                ],
            ],

            // Section B — Word Pairs, Poetic Devices & Word Building (Q27-Q34)
            [
                'name' => 'Choose practice (noun) or practise (verb): Daily _______ helps players improve their footwork.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Word Pairs (practice/practise, advice/advise)',
                'solution' => '"Daily practice" uses the noun form spelled with a "c" (practice).',
                'options' => [
                    ['practice', true],
                    ['practise', false],
                ],
            ],
            [
                'name' => 'Choose practice (noun) or practise (verb): We _______ deep breathing every morning before school.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Word Pairs',
                'solution' => 'Here an action verb is needed, so we use "practise" (with an "s").',
                'options' => [
                    ['practise', true],
                    ['practice', false],
                ],
            ],
            [
                'name' => 'Choose advice (noun) or advise (verb): My teacher gave me helpful _______ before the quiz.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Word Pairs',
                'solution' => 'Here a noun ("helpful advice") is needed, so we use "advice" (with a "c").',
                'options' => [
                    ['advice', true],
                    ['advise', false],
                ],
            ],
            [
                'name' => 'Choose advice (noun) or advise (verb): Doctors _______ drinking enough water on warm days.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Word Pairs',
                'solution' => 'Here an action verb is needed, so we use "advise" (with an "s").',
                'options' => [
                    ['advise', true],
                    ['advice', false],
                ],
            ],
            [
                'name' => 'In "Night wins!", giving a human action like winning to Night is called _______.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Poetic Devices',
                'solution' => 'Personification gives human actions or qualities (like winning) to non-human things like Night.',
                'options' => [
                    ['personification', true],
                    ['simile', false],
                    ['alliteration', false],
                    ['rhyme', false],
                ],
            ],
            [
                'name' => 'Spreading words down the page to show running out of breath is a _______.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Poetic Devices',
                'solution' => 'Arranging lines or words spatially on the page to mirror breathlessness is a visual pattern.',
                'options' => [
                    ['visual pattern', true],
                    ['rhyme scheme', false],
                    ['dictionary entry', false],
                    ['contraction', false],
                ],
            ],
            [
                'name' => 'Choose a valid word of 3 or more letters made using consecutive letters from "BASKETBALL":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Word Building',
                'solution' => 'BASK, ASK, BALL, and ALL are formed directly from consecutive letters in BASKETBALL.',
                'options' => [
                    ['BASK', true],
                    ['KICK', false],
                    ['GOAL', false],
                    ['TEAM', false],
                ],
            ],
            [
                'name' => 'Choose a valid word of 3 or more letters made using consecutive letters from "PHENOMENON":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Word Building',
                'solution' => 'MEN (from PHE-NO-MEN-ON) is formed directly from consecutive letters in PHENOMENON.',
                'options' => [
                    ['MEN', true],
                    ['CAT', false],
                    ['BAT', false],
                    ['RUN', false],
                ],
            ],

            // Section B — Magic Words & Riddle Checks (Q35-Q42)
            [
                'name' => 'Which magic word fits best when asking teammates to let you join their game?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Magic Words (please, thank you, sorry)',
                'solution' => '"please" is used when making a polite request.',
                'options' => [
                    ['please', true],
                    ['sorry', false],
                    ['never', false],
                    ['hurrah', false],
                ],
            ],
            [
                'name' => "Which magic word fits best after accidentally spilling water on a classmate's notebook?",
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Magic Words',
                'solution' => '"sorry" is used to apologise sincerely after an accident.',
                'options' => [
                    ['sorry', true],
                    ['thank you', false],
                    ['please', false],
                    ['welcome', false],
                ],
            ],
            [
                'name' => 'Which magic word fits best after a friend helps you revise a lesson?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Magic Words',
                'solution' => '"thank you" shows gratitude when someone helps you.',
                'options' => [
                    ['thank you', true],
                    ['sorry', false],
                    ['excuse', false],
                    ['bye', false],
                ],
            ],
            [
                'name' => 'Riddle: I am an odd number; take away one letter and I become even. What am I?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Riddle Checks',
                'solution' => 'Take away the "s" from "seven" and it becomes "even"!',
                'options' => [
                    ['Seven', true],
                    ['Three', false],
                    ['Nine', false],
                    ['Five', false],
                ],
            ],
            [
                'name' => 'Riddle: You go at green and stop at red. What am I?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Riddle Checks',
                'solution' => 'A traffic light tells cars to go on green and stop on red (or a watermelon!).',
                'options' => [
                    ['A traffic light', true],
                    ['A football', false],
                    ['A yoga mat', false],
                    ['A dictionary', false],
                ],
            ],
            [
                'name' => 'Riddle: I follow you all day, yet you cannot catch or touch me. What am I?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Riddle Checks',
                'solution' => 'Your shadow follows you in the light all day, yet cannot be caught or touched.',
                'options' => [
                    ['Your shadow', true],
                    ['A carrom coin', false],
                    ['A schoolbag', false],
                    ['A water bottle', false],
                ],
            ],
            [
                'name' => 'Riddle: I have three letters and spell the same forwards and backwards; I am a body part. What am I?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Riddle Checks',
                'solution' => '"EYE" has three letters, names a body part, and reads the same forwards and backwards.',
                'options' => [
                    ['Eye', true],
                    ['Ear', false],
                    ['Arm', false],
                    ['Leg', false],
                ],
            ],
            [
                'name' => 'When is International Yoga Day celebrated each year?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Wellness Facts',
                'solution' => 'International Yoga Day is celebrated on 21st June every year.',
                'options' => [
                    ['21st June', true],
                    ['21st December', false],
                    ['15th August', false],
                    ['26th January', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'Playtime Paragraph: Which short paragraph with a title best tells when you play, who you play with, your favourite game, and what you enjoy about it?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Questions 43–50)',
                'solution' => 'It includes a fitting title, playtime details, friends, favourite game, and what makes it enjoyable.',
                'options' => [
                    ['Title: Evening Joy on the Field. Every evening at five, my friends and I meet at the park to play kho-kho. Dodging smoothly and cheering for teammates feels thrilling. Laughing together keeps us active and happy.', true],
                    ['Kho-kho park five friend.', false],
                    ['I hate all games and stay locked in a closet.', false],
                    ['Yesterday I bought two green notebooks.', false],
                ],
            ],
            [
                'name' => 'Benefits of Yoga: Which short paragraph best explains how yoga helps both the body and the mind?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Benefits of Yoga',
                'solution' => 'It clearly covers physical benefits (flexibility, posture, strength) and mental benefits (calm breathing, focus, stress relief).',
                'options' => [
                    ['Yoga stretches our muscles gently and keeps the body flexible and strong. Deep, steady breathing improves focus and calms worried thoughts. Regular poses help our posture and energy, leaving both body and mind refreshed for the whole day.', true],
                    ['Yoga makes muscles stiff and minds angry.', false],
                    ['Breath pose muscle day.', false],
                    ['Yoga only means sleeping on the floor until noon.', false],
                ],
            ],
            [
                'name' => 'Diary Entry After a Match: Which short diary entry best reflects on how winning or losing felt and what mattered most during the game?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Diary Entry After a Match',
                'solution' => 'It uses personal reflection to highlight fair play, fun, and teamwork above the final score.',
                'options' => [
                    ['Dear Diary, today our team lost a close badminton match by two points. At first I felt disappointed, yet shaking hands and laughing with our opponents reminded me how fun the rally was. Sporting spirit matters far more than the tally!', true],
                    ['Dear Diary, we lost so I threw my racket in the drain.', false],
                    ['Diary match racket point.', false],
                    ['Winning by cheating is what matters most in sports.', false],
                ],
            ],
            [
                'name' => 'Sportsperson Bio-Sketch Notes: Which bullet-point summary highlights key facts about an Indian sportsperson (sport, hard work, and achievement)?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Bio-Sketch Notes',
                'solution' => 'It presents four clear, accurate facts about an admired Indian sportsperson (Mary Kom / P.V. Sindhu / Neeraj Chopra).',
                'options' => [
                    ['• Name: P. V. Sindhu • Sport: Badminton • Hard work: Practised daily from childhood with great discipline • Achievement: Won two Olympic medals (Silver in 2016 and Bronze in 2020) for India.', true],
                    ['• Name: Unknown • Sport: Sleeping • Hard work: None • Achievement: Zero.', false],
                    ['Badminton medal silver bronze.', false],
                    ['• Sportspersons never practise before Olympic games.', false],
                ],
            ],
            [
                'name' => 'Polite Request & Apology Lines: Which pair gives one polite request with "please" and one sincere apology with "sorry"?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Magic Words in Action',
                'solution' => 'Sentence 1 politely asks using "please"; Sentence 2 offers a sincere apology using "sorry".',
                'options' => [
                    ['1. Please may I join your kho-kho team for the next round? 2. I am sorry for bumping into your desk by mistake.', true],
                    ['1. Give me the ball now! 2. It was your fault!', false],
                    ['1. Please ball round. 2. Sorry desk mistake.', false],
                    ['1. Sorry may I play? 2. Please for breaking your pen.', false],
                ],
            ],
            [
                'name' => 'Thank-You Note for a Helper: Which two-sentence note thanks a classmate or family member for helping you learn a new skill or game?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Thank-You Note',
                'solution' => 'It expresses specific, warm gratitude for patience and help in learning a new skill.',
                'options' => [
                    ['Dear Grandpa, thank you for patiently teaching me morning yoga stretches and calm breathing! Your gentle guidance helped me feel stronger and happier every day.', true],
                    ['Dear Grandpa, yoga morning stretch.', false],
                    ['Why did you waste time teaching me yoga?', false],
                    ['Nobody ever needs help learning new games.', false],
                ],
            ],
            [
                'name' => 'Original Sport or Game Riddle: Which 4-line riddle gives clear clues about a sport or physical game and ends with "What sport/game am I?"',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Game Riddle',
                'solution' => 'It gives four accurate clues about badminton (rackets, shuttlecock, net, rallying) ending with the prompt question.',
                'options' => [
                    ['Two players stand with rackets light, / Sending a feathered shuttle in flight. / Over a tall net it flies with grace, / Keeping us quick at a lively pace. What sport/game am I? (Badminton)', true],
                    ['I am a book. Open my pages. Read me.', false],
                    ['Racket shuttle net pace.', false],
                    ['Badminton uses heavy iron bowling balls.', false],
                ],
            ],
            [
                'name' => 'Evening Play Scene: Which four-sentence response describes an evening game outdoors as daylight fades and the sky darkens?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Evening Play Scene',
                'solution' => 'It vividly captures fast evening play by the river/ground as dusk falls and night approaches.',
                'options' => [
                    ['We raced across the grass near the creek as the sun dipped low. Cool shadows stretched longer beneath our fast feet. Soon our breath grew short as bright stars appeared overhead. Night had won the race, calling us warmly home!', true],
                    ['Grass creek sun star.', false],
                    ['Daylight never fades in the evening.', false],
                    ['We sat indoors staring at a blank ceiling.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            // Remove any old placeholder Chapter 4 exams (e.g. Grade 8 Trees, Harvest & Rain) before seeding Sports and Wellness
            $oldExams = Exam::where('chapter_id', $chapter->id)
                ->where('name', '!=', 'Sports and Wellness, Assessment')
                ->where('name', '!=', 'Sports and Wellness, Assessment-1')
                ->get();

            foreach ($oldExams as $oldExam) {
                $oldQuestionIds = $oldExam->questions()->pluck('questions.id')->toArray();
                $oldExam->questions()->detach();
                $oldExam->standards()->detach();
                $oldExam->delete();

                if (! empty($oldQuestionIds)) {
                    $questionsToDelete = Question::whereIn('id', $oldQuestionIds)
                        ->doesntHave('exams')
                        ->get();
                    foreach ($questionsToDelete as $q) {
                        $q->answers()->delete();
                        $q->delete();
                    }
                }
            }

            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Sports and Wellness, Assessment',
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
