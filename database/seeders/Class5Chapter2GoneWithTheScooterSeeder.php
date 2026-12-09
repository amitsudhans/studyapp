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

class Class5Chapter2GoneWithTheScooterSeeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("Gone with the Scooter, Assessment") under CBSE/NCERT -> Class 5 -> English -> Chapter 2: Gone with the Scooter.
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
            ['name' => 'Class 5', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(
            ['name' => 'English', 'syllabus_id' => $syllabus->id]
        );
        $chapter = Chapter::firstOrCreate(
            [
                'name' => 'Chapter 2: Gone with the Scooter',
                'subject_id' => $subject->id,
                'standard_id' => $standard->id,
            ],
            ['syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (Questions 1–6)\n"
            .'On a warm afternoon, Kabir was reading comics on the front porch when a soft rustle and a dull thud came from the courtyard. '
            .'Thinking a ripe guava might have dropped, he set his comic aside and walked out to check. '
            .'He looked between tall grass blades and under leafy shrubs without spotting anything, until he noticed a small rubber ball resting atop a pile of dry leaves.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'Later that evening, Kabir met his friends at the neighbourhood ground where they played evening matches. '
            .'Before starting, they checked whose ball it was and agreed to play a friendly game before dusk. '
            .'While passing the ball near the edge of the field, a strong kick sent it sailing over the low gate into the basket of a passing delivery scooter, leaving the friends laughing at the surprise.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'Where was Kabir reading comics when he heard a sound?',
                'description' => $passage1,
                'solution' => 'Kabir was reading comics on the front porch.',
                'options' => [
                    ['On the front porch', true],
                    ['Inside the school library', false],
                    ['Under a banyan tree in the park', false],
                    ['On a wooden bench at the station', false],
                ],
            ],
            [
                'name' => 'What did Kabir first think might have fallen?',
                'description' => $passage1,
                'solution' => 'He thought a ripe guava might have dropped.',
                'options' => [
                    ['A ripe guava', true],
                    ['A heavy coconut', false],
                    ['A dry branch', false],
                    ['A wooden cricket bat', false],
                ],
            ],
            [
                'name' => 'Where did Kabir look first without spotting anything?',
                'description' => $passage1,
                'solution' => 'He looked between tall grass blades and under leafy shrubs.',
                'options' => [
                    ['Between tall grass blades and under leafy shrubs', true],
                    ['Inside a locked cupboard and under the sofa', false],
                    ['On top of the roof and behind the kitchen door', false],
                    ['Inside a bucket of water near the gate', false],
                ],
            ],
            [
                'name' => 'Where did he finally notice the small rubber ball?',
                'description' => $passage1,
                'solution' => 'He noticed the small rubber ball resting atop a pile of dry leaves.',
                'options' => [
                    ['Atop a pile of dry leaves', true],
                    ['Inside a flower pot on the porch', false],
                    ['Floating in a small puddle', false],
                    ['Hanging from a guava branch', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: He set his comic aside and walked out to _______.',
                'description' => $passage1,
                'solution' => 'The passage states: "he set his comic aside and walked out to check."',
                'options' => [
                    ['check', true],
                    ['sleep', false],
                    ['sing', false],
                    ['swim', false],
                ],
            ],
            [
                'name' => 'True or False: Kabir found the ball floating in the middle of a swimming pool.',
                'description' => $passage1,
                'solution' => 'False. He found it resting atop a pile of dry leaves in the courtyard.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'Where did Kabir meet his friends later that evening?',
                'description' => $passage2,
                'solution' => 'Kabir met his friends at the neighbourhood ground.',
                'options' => [
                    ['At the neighbourhood ground', true],
                    ['At the railway station', false],
                    ['Inside a toy shop', false],
                    ['In a quiet museum', false],
                ],
            ],
            [
                'name' => 'What did the friends agree to do before starting?',
                'description' => $passage2,
                'solution' => 'They checked whose ball it was and agreed to play a friendly game before dusk.',
                'options' => [
                    ['Play a friendly game before dusk', true],
                    ['Lock the gate and go home immediately', false],
                    ['Paint the ball bright blue', false],
                    ['Wait until midnight to start playing', false],
                ],
            ],
            [
                'name' => 'Where did the ball land after a strong kick near the edge of the field?',
                'description' => $passage2,
                'solution' => 'It sailed over the low gate into the basket of a passing delivery scooter.',
                'options' => [
                    ['Into the basket of a passing delivery scooter', true],
                    ['Into a pond behind the school building', false],
                    ['On top of a tall mango tree', false],
                    ['Inside a classroom window', false],
                ],
            ],
            [
                'name' => 'How did the friends react to the surprise at the end?',
                'description' => $passage2,
                'solution' => 'It left the friends laughing at the surprise.',
                'options' => [
                    ['They laughed at the surprise', true],
                    ['They cried loudly in fear', false],
                    ['They argued angrily with one another', false],
                    ['They ran away without saying anything', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: Why did the friends want to play before dusk?',
                'description' => $passage2,
                'solution' => 'They wanted to play before dusk because evening light fades as night approaches.',
                'options' => [
                    ['Because evening light fades as night approaches', true],
                    ['Because it was noon with a bright overhead sun', false],
                    ['Because they wanted to sleep on the grass', false],
                    ['Because the ground only opens after midnight', false],
                ],
            ],
            [
                'name' => 'True or False: The scooter rider stopped and handed the ball back to the players.',
                'description' => $passage2,
                'solution' => 'False. The scooter passed by with the ball in its basket, leaving the friends laughing.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section B — Connectors (Q13-Q20)
            [
                'name' => 'Fill in the blank (since / however / because / when): Kabir finished his chores _______ he wanted to go out and play.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Connectors (since / however / because / when)',
                'solution' => '"because" gives the reason why Kabir finished his chores.',
                'options' => [
                    ['because', true],
                    ['however', false],
                    ['when', false],
                    ['or', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: He arrived at the ground early; _______, no one else had come yet.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Connectors',
                'solution' => '"however" shows contrast between arriving early and nobody else being there yet.',
                'options' => [
                    ['however', true],
                    ['because', false],
                    ['since', false],
                    ['when', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: _______ his teammates were still on their way, he stretched near the bench.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Connectors',
                'solution' => '"Since" introduces the reason at the beginning of the sentence.',
                'options' => [
                    ['Since', true],
                    ['However', false],
                    ['But', false],
                    ['Or', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: They chose a different game _______ one player could not join.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Connectors',
                'solution' => '"because" explains the reason for choosing a different game.',
                'options' => [
                    ['because', true],
                    ['however', false],
                    ['when', false],
                    ['but', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Everyone cheered _______ the first goal was scored.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Connectors',
                'solution' => '"when" tells the time at which everyone cheered.',
                'options' => [
                    ['when', true],
                    ['however', false],
                    ['because', false],
                    ['since', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: I carried a water bottle _______ the afternoon was warm.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Connectors',
                'solution' => '"because" explains the reason for carrying a water bottle.',
                'options' => [
                    ['because', true],
                    ['however', false],
                    ['when', false],
                    ['but', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: _______ it started drizzling, the children ran under the shelter.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Connectors',
                'solution' => '"When" shows the moment the drizzling started and the children ran.',
                'options' => [
                    ['When', true],
                    ['However', false],
                    ['Or', false],
                    ['But', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: We planned a match; _______, the ground was too wet.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Connectors',
                'solution' => '"however" introduces a contrasting problem (the ground was too wet).',
                'options' => [
                    ['however', true],
                    ['because', false],
                    ['since', false],
                    ['when', false],
                ],
            ],

            // Section B — Adverbs of Frequency & Time (Q21-Q28)
            [
                'name' => 'Identify the adverb in: "Kabir immediately got up and went into the yard."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Adverbs of Frequency & Time',
                'solution' => '"immediately" is the adverb modifying "got up" (telling how/when he got up).',
                'options' => [
                    ['immediately', true],
                    ['Kabir', false],
                    ['yard', false],
                    ['went', false],
                ],
            ],
            [
                'name' => 'Does "immediately" tell how many times an action happens or how/when it happened?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Adverbs of Frequency & Time',
                'solution' => '"immediately" tells how/when the action happened (right away), not how many times.',
                'options' => [
                    ['How/when it happened', true],
                    ['How many times it happens', false],
                ],
            ],
            [
                'name' => 'Identify the adverb of frequency in: "Riya often writes in her notebook."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Adverbs of Frequency & Time',
                'solution' => '"often" tells how frequently Riya writes.',
                'options' => [
                    ['often', true],
                    ['writes', false],
                    ['notebook', false],
                    ['Riya', false],
                ],
            ],
            [
                'name' => 'Identify the adverb of frequency in: "His friends regularly meet in the evening."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Adverbs of Frequency & Time',
                'solution' => '"regularly" tells how often his friends meet.',
                'options' => [
                    ['regularly', true],
                    ['friends', false],
                    ['meet', false],
                    ['evening', false],
                ],
            ],
            [
                'name' => 'Identify the adverb of frequency in: "I always finish my homework before dinner."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Adverbs of Frequency & Time',
                'solution' => '"always" is the adverb of frequency showing it happens every time.',
                'options' => [
                    ['always', true],
                    ['finish', false],
                    ['homework', false],
                    ['dinner', false],
                ],
            ],
            [
                'name' => 'Identify the adverb of time in: "Yesterday we watched a lively match."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Adverbs of Frequency & Time',
                'solution' => '"Yesterday" is the adverb of time telling when we watched the match.',
                'options' => [
                    ['Yesterday', true],
                    ['lively', false],
                    ['watched', false],
                    ['match', false],
                ],
            ],
            [
                'name' => 'Identify the adverb of frequency in: "Sonia never skips her morning stretch."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Adverbs of Frequency & Time',
                'solution' => '"never" is the adverb of frequency meaning not at any time.',
                'options' => [
                    ['never', true],
                    ['skips', false],
                    ['morning', false],
                    ['stretch', false],
                ],
            ],
            [
                'name' => 'Identify the adverb of time in: "Now they are ready to start the game."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Adverbs of Frequency & Time',
                'solution' => '"Now" is the adverb of time telling when they are ready.',
                'options' => [
                    ['Now', true],
                    ['ready', false],
                    ['start', false],
                    ['game', false],
                ],
            ],

            // Section B — Long 'oo' vs. Short 'oo' Sounds & Word Building (Q29-Q36)
            [
                'name' => 'Which word has a long "oo" sound (like Santoor): scooter / book?',
                'description' => "SECTION B – GRAMMAR & VOCABULARY: Long 'oo' vs. Short 'oo' Sounds",
                'solution' => '"scooter" has the long /uː/ sound, while "book" has the short /ʊ/ sound.',
                'options' => [
                    ['scooter', true],
                    ['book', false],
                ],
            ],
            [
                'name' => 'Which word has a long "oo" sound: moon / foot?',
                'description' => "SECTION B – GRAMMAR & VOCABULARY: Long 'oo' vs. Short 'oo' Sounds",
                'solution' => '"moon" has the long /uː/ sound, while "foot" has the short /ʊ/ sound.',
                'options' => [
                    ['moon', true],
                    ['foot', false],
                ],
            ],
            [
                'name' => 'Which word has a short "oo" sound (like book): took / school?',
                'description' => "SECTION B – GRAMMAR & VOCABULARY: Long 'oo' vs. Short 'oo' Sounds",
                'solution' => '"took" has the short /ʊ/ sound, while "school" has the long /uː/ sound.',
                'options' => [
                    ['took', true],
                    ['school', false],
                ],
            ],
            [
                'name' => 'Which word has a short "oo" sound: look / bloom?',
                'description' => "SECTION B – GRAMMAR & VOCABULARY: Long 'oo' vs. Short 'oo' Sounds",
                'solution' => '"look" has the short /ʊ/ sound, while "bloom" has the long /uː/ sound.',
                'options' => [
                    ['look', true],
                    ['bloom', false],
                ],
            ],
            [
                'name' => 'Form a compound word from sun + rise:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Compound Words',
                'solution' => 'Joining "sun" + "rise" forms the compound word "sunrise".',
                'options' => [
                    ['sunrise', true],
                    ['sunmoon', false],
                    ['risesun', false],
                    ['suncloud', false],
                ],
            ],
            [
                'name' => 'Form a compound word from foot + ball:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Compound Words',
                'solution' => 'Joining "foot" + "ball" forms the compound word "football".',
                'options' => [
                    ['football', true],
                    ['ballfoot', false],
                    ['handball', false],
                    ['footshoe', false],
                ],
            ],
            [
                'name' => 'Form a compound word from basket + ball:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Compound Words',
                'solution' => 'Joining "basket" + "ball" forms the compound word "basketball".',
                'options' => [
                    ['basketball', true],
                    ['ballbasket', false],
                    ['basketbag', false],
                    ['netball', false],
                ],
            ],
            [
                'name' => 'Form a compound word from sun + flower:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Compound Words',
                'solution' => 'Joining "sun" + "flower" forms the compound word "sunflower".',
                'options' => [
                    ['sunflower', true],
                    ['flowersun', false],
                    ['sunleaf', false],
                    ['moonflower', false],
                ],
            ],

            // Section B — Vocabulary & 'ai' Clues (Q37-Q42)
            [
                'name' => 'What does "dribble" mean?',
                'description' => "SECTION B – GRAMMAR & VOCABULARY: Vocabulary & 'ai' Clues",
                'solution' => 'In sports, "dribble" means moving a ball forward with small taps or bounces.',
                'options' => [
                    ['Moving a ball with small taps', true],
                    ['Painting a fence', false],
                    ['Tying shoelaces', false],
                    ['Sleeping on a bench', false],
                ],
            ],
            [
                'name' => 'What does "boast" mean?',
                'description' => "SECTION B – GRAMMAR & VOCABULARY: Vocabulary & 'ai' Clues",
                'solution' => '"boast" means to speak too proudly about oneself.',
                'options' => [
                    ['Speak too proudly', true],
                    ['Tie shoelaces', false],
                    ['Wash dishes quietly', false],
                    ['Walk slowly uphill', false],
                ],
            ],
            [
                'name' => 'What does "rustle" mean?',
                'description' => "SECTION B – GRAMMAR & VOCABULARY: Vocabulary & 'ai' Clues",
                'solution' => '"rustle" means a soft crackling sound, like dry leaves or paper moving.',
                'options' => [
                    ['A soft crackling sound', true],
                    ['A loud siren', false],
                    ['A bright flash of light', false],
                    ['A sweet mango drink', false],
                ],
            ],
            [
                'name' => 'What does "grab" mean?',
                'description' => "SECTION B – GRAMMAR & VOCABULARY: Vocabulary & 'ai' Clues",
                'solution' => '"grab" means to take or seize something with a sudden movement.',
                'options' => [
                    ['Take something with a sudden movement', true],
                    ['Wash hands with soap', false],
                    ['Draw a neat circle', false],
                    ['Whisper in a library', false],
                ],
            ],
            [
                'name' => 'Choose a word with "ai" in the middle: water that falls from clouds → _______',
                'description' => "SECTION B – GRAMMAR & VOCABULARY: 'ai' Clues",
                'solution' => '"rain" has "ai" in the middle and means water falling from clouds.',
                'options' => [
                    ['rain', true],
                    ['snow', false],
                    ['hail', false],
                    ['river', false],
                ],
            ],
            [
                'name' => 'Choose a word with "ai" in the middle: a vehicle that runs on tracks → _______',
                'description' => "SECTION B – GRAMMAR & VOCABULARY: 'ai' Clues",
                'solution' => '"train" has "ai" in the middle and is a vehicle that runs on tracks.',
                'options' => [
                    ['train', true],
                    ['scooter', false],
                    ['bus', false],
                    ['ship', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => "Conversation After the Ball Vanishes: Which short dialogue best shows friends reacting after the ball goes away in the scooter's basket?",
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Questions 43–50)',
                'solution' => 'Natural, lively dialogue captures the surprise, humour, and teamwork of the friends.',
                'options' => [
                    ['Aarav: "Whoa! Did the ball just land in that scooter basket?" Mira: "Yes! Look at it riding down the street!" Kabir: "Haha, what a shot! Come on, let us play tag instead."', true],
                    ['Scooter basket ball street.', false],
                    ['Nobody spoke a single word and everyone cried for hours.', false],
                    ['I ate rice and dal for lunch yesterday.', false],
                ],
            ],
            [
                'name' => 'What If You Found a Lost Ball?: Which three-sentence response explains what you would do if you found a ball that did not belong to you?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Honesty & Fairness',
                'solution' => 'It shows honesty by asking nearby players, checking for a name, and returning it to its owner.',
                'options' => [
                    ['If I found a ball that was not mine, I would first ask the children playing nearby if they lost it. If nobody claimed it right away, I would leave it with the park guard or at our school lost-and-found desk. Returning lost things is honest and kind.', true],
                    ['I would hide the ball under my bed forever.', false],
                    ['Ball park guard desk.', false],
                    ['Balls do not belong to anyone.', false],
                ],
            ],
            [
                'name' => 'Where Did the Ball Go?: Which short paragraph best imagines what happened to the ball after the scooter drove off?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Imaginative Writing',
                'solution' => 'It imaginatively traces the ball’s journey and ends warmly when the rider discovers it.',
                'options' => [
                    ['The rubber ball bounced in the scooter basket past the market. When the rider stopped to deliver groceries, he was surprised to spot it among the parcels. He smiled and gifted it to a child nearby.', true],
                    ['Scooter market grocery child.', false],
                    ['The ball turned into a banana and swam away.', false],
                    ['Nothing can fit inside a scooter basket.', false],
                ],
            ],
            [
                'name' => 'Road Safety & Helmets: Which three-sentence response best explains why wearing a helmet is important for riders on two-wheelers?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Road Safety & Helmets',
                'solution' => 'It clearly states how helmets protect the head, prevent serious injury, and keep riders safe.',
                'options' => [
                    ['Wearing a helmet protects a rider’s head in case of a sudden fall or bump on the road. A sturdy, properly strapped helmet reduces the risk of serious injury. Following this simple safety rule keeps every ride safe and responsible.', true],
                    ['Helmets are only worn for swimming in deep pools.', false],
                    ['Helmet road safety head.', false],
                    ['Two-wheeler riders should close their eyes on busy roads.', false],
                ],
            ],
            [
                'name' => 'Compound Words in Sentences: Which pair of sentences correctly uses compound words such as "sunrise", "sunset", "football", or "basketball"?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Compound Words',
                'solution' => 'Both sentences use real compound words ("sunrise" and "football") naturally and correctly.',
                'options' => [
                    ['1. We woke up early to watch the bright orange sunrise. 2. Our school team played an exciting football match in the evening.', true],
                    ['1. Sun rise morning bright. 2. Foot ball game evening.', false],
                    ['1. I ate a wooden table for breakfast. 2. My shoes ran away.', false],
                    ['1. We watched a fast sunrise ball. 2. Foot sunset.', false],
                ],
            ],
            [
                'name' => 'A Board Game — Tigers and Goats: Which short paragraph best explains the main goal of either the Tiger player or the Goat player in the board game?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Tigers and Goats',
                'solution' => 'It accurately explains the Goat player’s goal (surrounding and blocking all tigers) or the Tiger player’s goal (capturing goats).',
                'options' => [
                    ['In the Tigers and Goats board game, the Goat player moves goats carefully along the board lines. The main goal is to block every move of the tigers. When all tigers are surrounded and cannot move, the Goat player wins.', true],
                    ['Players throw goats across the room as fast as possible.', false],
                    ['Tiger goat board line.', false],
                    ['The game has no rules and nobody ever wins.', false],
                ],
            ],
            [
                'name' => 'Mini Biography of a Sportsperson: Which short paragraph best writes about a famous sportsperson or hockey player, including their sport and one achievement?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Mini Biography',
                'solution' => 'It names a real sportsperson (Major Dhyan Chand), states his sport (field hockey), and mentions his Olympic gold medal achievement.',
                'options' => [
                    ['Major Dhyan Chand was one of India’s greatest field hockey players. Known as the "Wizard of Hockey", he had amazing control over the ball. He helped India win three Olympic gold medals in 1928, 1932, and 1936.', true],
                    ['Dhyan Chand was a famous swimmer who won tennis cups.', false],
                    ['Hockey ball medal wizard.', false],
                    ['India has never played any hockey matches.', false],
                ],
            ],
            [
                'name' => 'Favourite Game Chart Details: Which short paragraph best describes your favourite indoor or outdoor game, how many players play it, and what equipment it uses?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Favourite Game',
                'solution' => 'It clearly names a game, states the number of players, and lists the equipment used.',
                'options' => [
                    ['My favourite outdoor game is badminton. Two players play in singles, or four players play in doubles. We only need two lightweight rackets, a shuttlecock, and a net. Playing badminton keeps me quick, active, and cheerful.', true],
                    ['Badminton racket net four.', false],
                    ['My favourite game uses zero rules and no players.', false],
                    ['Yesterday I read a book about mountains.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Gone with the Scooter, Assessment',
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
