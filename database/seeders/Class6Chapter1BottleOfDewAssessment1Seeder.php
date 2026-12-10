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

class Class6Chapter1BottleOfDewAssessment1Seeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("A Bottle of Dew, Assessment-1") under CBSE/NCERT -> Class 6 -> English -> Chapter 1: A Bottle of Dew.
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
                'name' => 'Chapter 1: A Bottle of Dew',
                'subject_id' => $subject->id,
                'standard_id' => $standard->id,
            ],
            ['syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (Questions 1–6)\n"
            .'A farmer once spent months searching for a fabled stone said to double every coin it touched, while his fertile vegetable beds went untended. '
            .'Guided by a thoughtful villager, he began watering and weeding his plots every morning and selling fresh produce in town. '
            .'Soon his steady work filled his box with honest earnings—proving that patience and care were the true treasure.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            ."In a forest story, a sly fox praised a crow's glossy feathers and urged it to sing aloud, hoping the crow would drop the cheese held tightly in its beak. "
            .'The crow paused, thought carefully before opening its beak, and held onto its snack—showing that flattery works only when we forget to stay alert.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'What did the farmer spend months searching for?',
                'description' => $passage1,
                'solution' => 'He spent months searching for a fabled stone said to double every coin it touched.',
                'options' => [
                    ['A fabled stone said to double every coin it touched', true],
                    ['A lost wooden bicycle', false],
                    ['A sunken pirate ship', false],
                    ['A silver flute in a cave', false],
                ],
            ],
            [
                'name' => 'What happened to his vegetable beds while he searched?',
                'description' => $passage1,
                'solution' => 'His fertile vegetable beds went untended while he searched.',
                'options' => [
                    ['They went untended', true],
                    ['They grew giant golden melons overnight', false],
                    ['Neighbours turned them into a swimming pool', false],
                    ['They flew away into the clouds', false],
                ],
            ],
            [
                'name' => 'What did the thoughtful villager guide him to do?',
                'description' => $passage1,
                'solution' => 'He guided him to start watering and weeding his plots every morning and selling fresh produce in town.',
                'options' => [
                    ['Water and weed his plots every morning and sell fresh produce in town', true],
                    ['Sell his farm and buy lottery tickets', false],
                    ['Dig deep holes in the road at midnight', false],
                    ['Leave his village forever', false],
                ],
            ],
            [
                'name' => 'What proved to be the true treasure in the end?',
                'description' => $passage1,
                'solution' => 'Patience and care through steady work proved to be the true treasure.',
                'options' => [
                    ['Patience and care', true],
                    ['A magic coin-doubling stone', false],
                    ['A chest of buried jewels', false],
                    ['Sleeping all afternoon', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Selling fresh produce in town filled his box with honest _______.',
                'description' => $passage1,
                'solution' => 'The passage states: "filled his box with honest earnings".',
                'options' => [
                    ['earnings', true],
                    ['pebbles', false],
                    ['rumours', false],
                    ['shadows', false],
                ],
            ],
            [
                'name' => 'True or False: The farmer got rich without tending his vegetable plots at all.',
                'description' => $passage1,
                'solution' => 'False. He earned honest money only after watering, weeding, and selling fresh produce.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'How did the sly fox try to trick the crow?',
                'description' => $passage2,
                'solution' => "The sly fox praised the crow's glossy feathers and urged it to sing aloud.",
                'options' => [
                    ['By praising its glossy feathers and urging it to sing aloud', true],
                    ['By climbing up the branch with a wooden ladder', false],
                    ['By offering the crow a basket of ripe mangoes', false],
                    ['By throwing pebbles into the tree', false],
                ],
            ],
            [
                'name' => 'What did the fox hope would happen if the crow sang aloud?',
                'description' => $passage2,
                'solution' => 'The fox hoped the crow would drop the cheese held tightly in its beak.',
                'options' => [
                    ['That the crow would drop the cheese held in its beak', true],
                    ['That other crows would fly over to dance', false],
                    ['That rain would fall on the dry grass', false],
                    ['That the crow would fall asleep immediately', false],
                ],
            ],
            [
                'name' => 'What did the crow do instead of falling for the trick?',
                'description' => $passage2,
                'solution' => 'The crow paused, thought carefully before opening its beak, and held onto its snack.',
                'options' => [
                    ['It paused, thought carefully, and held onto its snack', true],
                    ['It dropped the cheese right into the fox’s paws', false],
                    ['It sang loudly for twenty minutes', false],
                    ['It flew down to fight the fox', false],
                ],
            ],
            [
                'name' => 'What lesson does this version highlight?',
                'description' => $passage2,
                'solution' => 'It shows that flattery works only when we forget to stay alert.',
                'options' => [
                    ['Flattery works only when we forget to stay alert', true],
                    ['Always sing whenever a stranger praises you', false],
                    ['Crows should never eat cheese on branches', false],
                    ['Sweet words are always completely honest', false],
                ],
            ],
            [
                'name' => "Multiple Choice: Why did the fox flatter the crow's feathers?",
                'description' => $passage2,
                'solution' => 'To make the crow drop the cheese from its beak.',
                'options' => [
                    ['To make the crow drop the cheese from its beak', true],
                    ['To knit a winter sweater for the crow', false],
                    ['To borrow the crow’s wings for flying', false],
                    ['To invite the crow to a music contest', false],
                ],
            ],
            [
                'name' => 'True or False: Staying alert can help someone avoid being fooled by sweet words.',
                'description' => $passage2,
                'solution' => 'True. The crow paused and thought carefully, avoiding the fox’s flattery.',
                'options' => [
                    ['True', true],
                    ['False', false],
                ],
            ],

            // Section B — Homophones, Connectors & /s/ vs. /z/ Sounds (Q13-Q20)
            [
                'name' => 'Choose the right homophone: Bright _______ (son / sun) rays warmed the garden.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Homophones, Connectors & /s/ vs. /z/ Sounds',
                'solution' => '"sun" is the star in the sky that gives light and warmth.',
                'options' => [
                    ['sun', true],
                    ['son', false],
                ],
            ],
            [
                'name' => 'Choose the right homophone: _______ (Your / You\'re) going to enjoy this story.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Homophones',
                'solution' => '"You\'re" is the contraction for "You are" ("You\'re going to enjoy...").',
                'options' => [
                    ["You're", true],
                    ['Your', false],
                ],
            ],
            [
                'name' => 'Choose the right homophone: Please take _______ (one / won) apple from the basket.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Homophones',
                'solution' => '"one" is the number 1 ("one apple").',
                'options' => [
                    ['one', true],
                    ['won', false],
                ],
            ],
            [
                'name' => 'Choose the right homophone: I hurt my left _______ (I / eye) with a stray leaf.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Homophones',
                'solution' => '"eye" is the body part used for seeing.',
                'options' => [
                    ['eye', true],
                    ['I', false],
                ],
            ],
            [
                'name' => 'Join with "as soon as" or "before": The students lined up _______ the bell rang.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Connectors',
                'solution' => '"as soon as" shows they lined up immediately when the bell rang.',
                'options' => [
                    ['as soon as', true],
                    ['before', false],
                    ['but', false],
                    ['or', false],
                ],
            ],
            [
                'name' => 'Join with "because" or "before": Wash your hands _______ eating your meal.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Connectors',
                'solution' => '"before" shows washing hands prior to eating.',
                'options' => [
                    ['before', true],
                    ['because', false],
                    ['but', false],
                    ['or', false],
                ],
            ],
            [
                'name' => 'In the word "keys", does the final "s" sound like /s/ or /z/?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: /s/ vs. /z/ Sounds',
                'solution' => 'In "keys" (/kiːz/), the final "s" makes a voiced /z/ sound.',
                'options' => [
                    ['/z/', true],
                    ['/s/', false],
                ],
            ],
            [
                'name' => 'In the word "sea", does the initial "s" sound like /s/ or /z/?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: /s/ vs. /z/ Sounds',
                'solution' => 'In "sea" (/siː/), the initial "s" makes a voiceless /s/ sound.',
                'options' => [
                    ['/s/', true],
                    ['/z/', false],
                ],
            ],

            // Section B — Contractions, Present Progressive & Sentence Types (Q21-Q28)
            [
                'name' => 'Write the expanded form of "it\'s":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Contractions',
                'solution' => '"it\'s" is the contracted form of "it is" (or "it has").',
                'options' => [
                    ['it is', true],
                    ['it was', false],
                    ['it were', false],
                    ['it will', false],
                ],
            ],
            [
                'name' => 'Write the expanded form of "we\'re":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Contractions',
                'solution' => '"we\'re" is the contracted form of "we are".',
                'options' => [
                    ['we are', true],
                    ['we were', false],
                    ['we have', false],
                    ['we will', false],
                ],
            ],
            [
                'name' => 'Write the contracted form of "I will":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Contractions',
                'solution' => 'The contracted form of "I will" is "I\'ll".',
                'options' => [
                    ["I'll", true],
                    ["I'm", false],
                    ["I've", false],
                    ["I'd", false],
                ],
            ],
            [
                'name' => 'Write the contracted form of "you are":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Contractions',
                'solution' => 'The contracted form of "you are" is "you\'re".',
                'options' => [
                    ["you're", true],
                    ['your', false],
                    ["you've", false],
                    ["you'll", false],
                ],
            ],
            [
                'name' => 'Fill in the present progressive verb: My friend _______ (read) a storybook right now.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Present Progressive Tense',
                'solution' => 'With singular subject "My friend", use "is + -ing" -> "is reading".',
                'options' => [
                    ['is reading', true],
                    ['are reading', false],
                    ['am reading', false],
                    ['read', false],
                ],
            ],
            [
                'name' => 'Fill in the present progressive verb: We _______ (play) a board game together.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Present Progressive Tense',
                'solution' => 'With plural subject "We", use "are + -ing" -> "are playing".',
                'options' => [
                    ['are playing', true],
                    ['is playing', false],
                    ['am playing', false],
                    ['played', false],
                ],
            ],
            [
                'name' => 'Punctuate and identify (Exclamatory or Interrogative): "Who is knocking at the gate"',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sentence Types',
                'solution' => 'It asks a direct question and ends with "?" -> "Who is knocking at the gate?" (Interrogative).',
                'options' => [
                    ['Who is knocking at the gate? (Interrogative)', true],
                    ['Who is knocking at the gate! (Exclamatory)', false],
                    ['Who is knocking at the gate. (Exclamatory)', false],
                    ['Who is knocking at the gate, (Interrogative)', false],
                ],
            ],
            [
                'name' => 'Punctuate and identify (Exclamatory or Interrogative): "Oh, how huge that hole is"',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sentence Types',
                'solution' => 'It expresses strong surprise and ends with "!" -> "Oh, how huge that hole is!" (Exclamatory).',
                'options' => [
                    ['Oh, how huge that hole is! (Exclamatory)', true],
                    ['Oh, how huge that hole is? (Interrogative)', false],
                    ['Oh, how huge that hole is. (Interrogative)', false],
                    ['Oh, how huge that hole is, (Exclamatory)', false],
                ],
            ],

            // Section B — Opposites, Adverbs & Story Vocabulary (Q29-Q36)
            [
                'name' => 'Choose the opposite of "perched":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Opposites, Adverbs & Story Vocabulary',
                'solution' => '"flew" (leaving the perch) is opposite to "perched" (resting on a branch).',
                'options' => [
                    ['flew', true],
                    ['smiled', false],
                    ['sat', false],
                    ['rested', false],
                ],
            ],
            [
                'name' => 'Choose the opposite of "laughed":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Opposites',
                'solution' => 'The opposite of "laughed" is "cried".',
                'options' => [
                    ['cried', true],
                    ['wrote', false],
                    ['smiled', false],
                    ['giggled', false],
                ],
            ],
            [
                'name' => 'Choose the opposite of "glow":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Opposites',
                'solution' => 'The opposite of "glow" (shine brightly) is "dim".',
                'options' => [
                    ['dim', true],
                    ['sing', false],
                    ['shine', false],
                    ['sparkle', false],
                ],
            ],
            [
                'name' => 'Choose the opposite of "wise":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Opposites',
                'solution' => 'The opposite of "wise" is "foolish".',
                'options' => [
                    ['foolish', true],
                    ['tall', false],
                    ['clever', false],
                    ['smart', false],
                ],
            ],
            [
                'name' => 'Fill in a suitable adverb (tirelessly / brightly / loudly / closely): The tiny ants worked _______ to gather food.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Adverbs',
                'solution' => '"tirelessly" describes working steadily without getting tired.',
                'options' => [
                    ['tirelessly', true],
                    ['brightly', false],
                    ['loudly', false],
                    ['lazily', false],
                ],
            ],
            [
                'name' => 'Fill in a suitable adverb (tirelessly / brightly / loudly / closely): The watchman listened _______ to every sound in the lane.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Adverbs',
                'solution' => '"closely" means listening with careful attention.',
                'options' => [
                    ['closely', true],
                    ['brightly', false],
                    ['carelessly', false],
                    ['sleepily', false],
                ],
            ],
            [
                'name' => 'What does "limb" mean in a forest poem or story?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Story Vocabulary',
                'solution' => 'A "limb" of a tree is a large branch.',
                'options' => [
                    ['A large branch of a tree', true],
                    ['A silver coin', false],
                    ['A bottle of dew', false],
                    ['A garden gate', false],
                ],
            ],
            [
                'name' => 'What does "woods" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Story Vocabulary',
                'solution' => '"woods" means a smaller forest area filled with trees.',
                'options' => [
                    ['A smaller forest area with trees', true],
                    ['A glass bottle', false],
                    ['A wooden spoon', false],
                    ['A sandy beach', false],
                ],
            ],

            // Section B — More Grammar, Sounds & Fable Checks (Q37-Q42)
            [
                'name' => 'In the word "beds", does the final "s" sound like /s/ or /z/?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sounds & Grammar Checks',
                'solution' => 'In "beds" (/bedz/), the final "s" makes a voiced /z/ sound.',
                'options' => [
                    ['/z/', true],
                    ['/s/', false],
                ],
            ],
            [
                'name' => 'Write the expanded form of "he\'s":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Contractions',
                'solution' => '"he\'s" is the contracted form of "he is" (or "he has").',
                'options' => [
                    ['he is', true],
                    ['he was', false],
                    ['he were', false],
                    ['he will', false],
                ],
            ],
            [
                'name' => 'Fill in the present progressive verb: I _______ (learn) a new skill this term.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Present Progressive Tense',
                'solution' => 'With "I", present progressive uses "am + -ing" -> "am learning".',
                'options' => [
                    ['am learning', true],
                    ['is learning', false],
                    ['are learning', false],
                    ['learned', false],
                ],
            ],
            [
                'name' => 'Punctuate and identify (Exclamatory or Interrogative): "What is your favourite folk tale"',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sentence Types',
                'solution' => 'It asks a direct question and ends with "?" -> "What is your favourite folk tale?" (Interrogative).',
                'options' => [
                    ['What is your favourite folk tale? (Interrogative)', true],
                    ['What is your favourite folk tale! (Exclamatory)', false],
                    ['What is your favourite folk tale. (Exclamatory)', false],
                    ['What is your favourite folk tale, (Interrogative)', false],
                ],
            ],
            [
                'name' => 'What does "wonder" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Story Vocabulary',
                'solution' => '"wonder" means a feeling of surprise, admiration, or curiosity.',
                'options' => [
                    ['A feeling of surprise or curiosity', true],
                    ['A heavy iron lock', false],
                    ['A dry banana leaf', false],
                    ['A loud siren', false],
                ],
            ],
            [
                'name' => 'What does "perhaps" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Story Vocabulary',
                'solution' => '"perhaps" means maybe or possibly.',
                'options' => [
                    ['Maybe or possibly', true],
                    ['Yesterday evening', false],
                    ['Never at all', false],
                    ['Right now', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'Why Hard Work Matters: Which short paragraph shares two reasons why hard work is important and one tip for staying focused?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Questions 43–50)',
                'solution' => 'It gives two clear reasons for hard work (skills, honest results) and a practical tip for staying focused.',
                'options' => [
                    ['Hard work helps us learn new skills and achieve honest, lasting results. It also builds confidence when we finish tough tasks ourselves. One helpful tip for staying focused is setting a quiet study goal and taking one step at a time.', true],
                    ['Work skill focus step.', false],
                    ['Hard work never helps anyone learn or succeed.', false],
                    ['Waiting for magic stones is better than working.', false],
                ],
            ],
            [
                'name' => "Fruit Description — Banana: Which four-sentence response describes a banana's colour, feel, taste, or usefulness?",
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Sensory Description',
                'solution' => 'It uses four clear sentences describing colour, smooth touch, sweet taste, and nutritional usefulness.',
                'options' => [
                    ['A ripe banana is bright yellow with brown speckles when very sweet. Its peel feels smooth and comes off easily. Inside, the soft fruit tastes creamy and naturally sweet. Bananas give quick energy and make a healthy breakfast or snack.', true],
                    ['Banana yellow snack energy.', false],
                    ['Bananas are sharp blue stones found in caves.', false],
                    ['No one can eat bananas after lunch.', false],
                ],
            ],
            [
                'name' => 'Staying Calm & Clever: Which three-sentence response explains how calm, clever thinking helps solve a tricky problem?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Staying Calm & Clever',
                'solution' => 'It shows how staying calm clears the mind to spot smart, safe solutions.',
                'options' => [
                    ['When a tricky problem appears, panicking only wastes time and clouds our thinking. Taking a deep breath keeps our mind calm so we can look carefully for clues. Calm, clever thinking often reveals a simple, safe solution.', true],
                    ['Panic problem clue mind.', false],
                    ['Shouting loudly solves every puzzle immediately.', false],
                    ['Clever thinking never helps during emergencies.', false],
                ],
            ],
            [
                'name' => 'Short Play / Dialogue: Which four-line dialogue best shows two characters reacting to a surprise in the woods or yard?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Short Play / Dialogue',
                'solution' => 'It presents four clear, natural lines of dialogue reacting with curiosity and care.',
                'options' => [
                    ['Meera: "Look beside the mango tree! What is glowing near the leaves?" Kabir: "Careful—let us check quietly." Meera: "Oh, it is just a shiny beetle!" Kabir: "Haha, what a tiny surprise in our yard!"', true],
                    ['Mango leaf beetle yard.', false],
                    ['Meera: "One." Kabir: "Two." Meera: "Three." Kabir: "Four."', false],
                    ['Characters in plays should never talk to each other.', false],
                ],
            ],
            [
                'name' => 'Recounting a Night Incident: Which short paragraph clearly explains when, where, and what happened during a late-night alert?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Narrative Account',
                'solution' => 'It clearly states when (late at night), where (courtyard), and what happened during the alert.',
                'options' => [
                    ['Late on Friday night, faint scraping noises came from our front courtyard near the gate. My parents turned on the porch light and called out to our watch-officer neighbour. Within minutes, the officer checked the lane and ensured everyone was safe.', true],
                    ['Friday gate light lane.', false],
                    ['Late at night, we opened every door and threw away the locks.', false],
                    ['Nothing ever happens at night in stories.', false],
                ],
            ],
            [
                'name' => 'Staying Safe at Home: Which three-sentence response gives helpful advice on locking doors/windows and reporting unusual activity?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Staying Safe at Home',
                'solution' => 'It shares practical habits: checking locks/latches, keeping lights on, and informing trusted adults or police.',
                'options' => [
                    ['Always check that doors and window latches are locked securely every night before bed. Keep outdoor entrance lights working so dark corners stay visible. If you notice any unusual activity, inform parents or trusted community elders right away.', true],
                    ['Lock window light adult.', false],
                    ['Leave front doors unlocked so strangers can wander in.', false],
                    ['Never tell elders if something looks unsafe.', false],
                ],
            ],
            [
                'name' => 'Emergency & Everyday Help: Which response correctly states what you would do if you (a) got lost, (b) saw someone hurt, or (c) spotted suspicious activity?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Emergency & Everyday Help',
                'solution' => 'It pairs each scenario with safe, responsible action (staying in a safe spot/calling elders, getting adult/medical help, alerting trusted officials).',
                'options' => [
                    ['(a) Lost: Stay in a safe public spot and ask a uniformed guard or trusted adult to call parents. (b) Someone hurt: Call an adult and seek first aid or medical help. (c) Suspicious activity: Move to safety and alert parents or police.', true],
                    ['(a) Lost: Run into dark alleys. (b) Hurt: Laugh. (c) Suspicious: Ignore.', false],
                    ['Guard adult medical police.', false],
                    ['Never ask trusted adults for help when lost.', false],
                ],
            ],
            [
                'name' => 'Alliteration Line: Which sentence is an alliterative tongue twister repeating a starting consonant sound across several words?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Alliteration',
                'solution' => '"Seven silly squirrels silently shared sweet strawberries." repeats the /s/ starting sound across all seven words.',
                'options' => [
                    ['Seven silly squirrels silently shared sweet strawberries.', true],
                    ['A green frog hopped beside the quiet pond.', false],
                    ['We walked to the market and bought apples.', false],
                    ['The bright sun shone over the hills.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'A Bottle of Dew, Assessment-1',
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
