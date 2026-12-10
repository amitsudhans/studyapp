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

class Class7Chapter2WitAndHumourSeeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("Wit and Humour, Assessment") under CBSE/NCERT -> Class 7 -> English -> Chapter 2: Wit and Humour.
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
            ['name' => 'Class 7', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(
            ['name' => 'English', 'syllabus_id' => $syllabus->id]
        );
        $chapter = Chapter::firstOrCreate(
            [
                'name' => 'Chapter 2: Wit and Humour',
                'subject_id' => $subject->id,
                'standard_id' => $standard->id,
            ],
            ['syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (Questions 1–6)\n"
            .'At the edge of a quiet town, Dr. Rao opened a small clinic for birds and stray animals after noticing how often creatures went without gentle care. '
            .'A grey cockatoo named Miko often perched on the windowsill, mimicking the doorbell and alerting Dr. Rao whenever a limping stray or hungry sparrow arrived. '
            .'Soon villagers brought injured squirrels, tired pigeons, and young calves to the clinic, knowing they would be treated patiently.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'Before hosting her grandparents at home, Tara tidied the living room and reminded her little brother Kabir to speak politely and listen without interrupting. '
            .'When the guests arrived, Kabir offered them water with a warm smile, yet he accidentally placed a stack of comic books on the tea table instead of the fruit bowl. '
            .'Seeing everyone laugh gently at his mix-up, Kabir smiled, swapped the comics for the fruit bowl, and asked their grandparents about their journey.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'Why did Dr. Rao open a small clinic for birds and stray animals?',
                'description' => $passage1,
                'solution' => 'He opened the clinic after noticing how often creatures went without gentle care.',
                'options' => [
                    ['Because he noticed how often creatures went without gentle care', true],
                    ['Because he wanted to sell exotic birds to circuses', false],
                    ['Because the town had no grocery shops', false],
                    ['Because Miko asked him to build a swimming pool', false],
                ],
            ],
            [
                'name' => 'How did Miko help alert Dr. Rao when a visitor arrived?',
                'description' => $passage1,
                'solution' => 'Miko perched on the windowsill and mimicked the doorbell whenever a creature arrived.',
                'options' => [
                    ['By perching on the windowsill and mimicking the doorbell', true],
                    ['By ringing a brass temple bell in the yard', false],
                    ['By writing notes on a chalkboard', false],
                    ['By barking loudly at passing cars', false],
                ],
            ],
            [
                'name' => 'What kinds of creatures did villagers bring to the clinic?',
                'description' => $passage1,
                'solution' => 'Villagers brought injured squirrels, tired pigeons, and young calves to the clinic.',
                'options' => [
                    ['Injured squirrels, tired pigeons, and young calves', true],
                    ['Giant whales and polar bears', false],
                    ['Plastic toys and wooden horses', false],
                    ['Lions and crocodiles from zoos', false],
                ],
            ],
            [
                'name' => "Why did villagers trust Dr. Rao's clinic?",
                'description' => $passage1,
                'solution' => 'They brought animals there knowing they would be treated patiently.',
                'options' => [
                    ['They knew the creatures would be treated patiently', true],
                    ['The clinic gave free comic books to everyone', false],
                    ['The clinic was inside a busy train station', false],
                    ['Miko fixed broken bicycles for villagers', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Miko often perched on the _______, mimicking the doorbell.',
                'description' => $passage1,
                'solution' => 'The passage states: "Miko often perched on the windowsill, mimicking the doorbell".',
                'options' => [
                    ['windowsill', true],
                    ['roof', false],
                    ['staircase', false],
                    ['fence', false],
                ],
            ],
            [
                'name' => 'True or False: Dr. Rao ignored injured squirrels and hungry sparrows.',
                'description' => $passage1,
                'solution' => 'False. He opened the clinic specifically to give creatures gentle, patient care.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'What did Tara do before her grandparents arrived?',
                'description' => $passage2,
                'solution' => 'Tara tidied the living room and reminded Kabir to speak politely and listen without interrupting.',
                'options' => [
                    ['She tidied the living room and reminded Kabir to speak politely without interrupting', true],
                    ['She hid all the comic books under the kitchen sink', false],
                    ['She walked to the park to fly a kite', false],
                    ['She locked the front door and went to sleep', false],
                ],
            ],
            [
                'name' => 'What polite action did Kabir take right when the guests arrived?',
                'description' => $passage2,
                'solution' => 'Kabir offered them water with a warm smile.',
                'options' => [
                    ['He offered them water with a warm smile', true],
                    ['He asked them to leave their shoes outside in the rain', false],
                    ['He started reading comics silently by himself', false],
                    ['He interrupted them before they could sit down', false],
                ],
            ],
            [
                'name' => 'What funny mistake did Kabir make on the tea table?',
                'description' => $passage2,
                'solution' => 'He accidentally placed a stack of comic books on the tea table instead of the fruit bowl.',
                'options' => [
                    ['He placed a stack of comic books instead of the fruit bowl', true],
                    ['He poured water into a flower vase', false],
                    ['He put a cricket bat on the sofa', false],
                    ['He served salt instead of sugar in tea', false],
                ],
            ],
            [
                'name' => 'How did Kabir fix his mistake after everyone laughed gently?',
                'description' => $passage2,
                'solution' => 'Kabir smiled, swapped the comics for the fruit bowl, and asked their grandparents about their journey.',
                'options' => [
                    ['He smiled, swapped the comics for the fruit bowl, and asked about their journey', true],
                    ['He ran out of the room crying', false],
                    ['He blamed Tara for putting the comics there', false],
                    ['He refused to talk for the rest of the evening', false],
                ],
            ],
            [
                'name' => "Multiple Choice: What does Kabir's response at the end show?",
                'description' => $passage2,
                'solution' => 'Humour and politeness help turn a small slip-up into a warm moment.',
                'options' => [
                    ['Humour and politeness help turn a small slip-up into a warm moment', true],
                    ['Guests should never be offered water or asked about their journey', false],
                    ['Making a mistake means you should refuse to speak again', false],
                    ['Comic books belong on tea tables during every meal', false],
                ],
            ],
            [
                'name' => 'True or False: Everyone in the room became angry when Kabir put comics on the tea table.',
                'description' => $passage2,
                'solution' => 'False. Everyone laughed gently at his mix-up.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section B — Compound Words, Phrasal Verbs & Palindromes (Q13-Q20)
            [
                'name' => 'Classify "check-in" or "well-bred" as a hyphenated, open, or closed compound word:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Compound Words, Phrasal Verbs & Palindromes',
                'solution' => '"check-in" and "well-bred" are joined by a hyphen (-), so they are Hyphenated compound words.',
                'options' => [
                    ['Hyphenated', true],
                    ['Open', false],
                    ['Closed', false],
                ],
            ],
            [
                'name' => 'Classify "windowsill" or "teatime" as a hyphenated, open, or closed compound word:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Compound Words',
                'solution' => '"windowsill" and "teatime" are joined into one solid word without spaces or hyphens, so they are Closed compound words.',
                'options' => [
                    ['Closed', true],
                    ['Hyphenated', false],
                    ['Open', false],
                ],
            ],
            [
                'name' => 'Classify "sailor song" or "plough horse" as a hyphenated, open, or closed compound word:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Compound Words',
                'solution' => '"sailor song" and "plough horse" have a space between the two words, so they are Open compound words.',
                'options' => [
                    ['Open', true],
                    ['Hyphenated', false],
                    ['Closed', false],
                ],
            ],
            [
                'name' => 'Choose the right meaning of "take up":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Phrasal Verbs',
                'solution' => '"take up" means to begin studying, practising, or doing a hobby/activity.',
                'options' => [
                    ['To begin studying or practising something', true],
                    ['To become invisible', false],
                    ['To throw away old books', false],
                    ['To fall fast asleep', false],
                ],
            ],
            [
                'name' => 'Choose the right meaning of "take after":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Phrasal Verbs',
                'solution' => '"take after" means to resemble a parent or family member in looks or character.',
                'options' => [
                    ['To resemble a family member', true],
                    ['To pack a suitcase', false],
                    ['To remove a coat', false],
                    ['To fly into the sky', false],
                ],
            ],
            [
                'name' => 'Fill in a suitable phrasal verb: Sheela _______ her father; they have the exact same smile. (takes after / takes off)',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Phrasal Verbs',
                'solution' => '"takes after" means resembles a family member.',
                'options' => [
                    ['takes after', true],
                    ['takes off', false],
                    ['takes in', false],
                    ['takes over', false],
                ],
            ],
            [
                'name' => 'Identify the palindrome word in this sentence: "The pilot relied on the radar to check the path."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Palindromes',
                'solution' => '"radar" spells the exact same forwards and backwards (r-a-d-a-r).',
                'options' => [
                    ['radar', true],
                    ['pilot', false],
                    ['check', false],
                    ['path', false],
                ],
            ],
            [
                'name' => 'Identify the palindrome word in this sentence: "The engineer used a rotator during the test."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Palindromes',
                'solution' => '"rotator" spells the exact same forwards and backwards (r-o-t-a-t-o-r).',
                'options' => [
                    ['rotator', true],
                    ['engineer', false],
                    ['during', false],
                    ['test', false],
                ],
            ],

            // Section B — Suffixes & Confusing Word Pairs (Q21-Q26)
            [
                'name' => 'Split "gladly" into its root word and suffix:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Suffixes & Confusing Word Pairs',
                'solution' => '"gladly" splits into root word "glad" + suffix "-ly".',
                'options' => [
                    ['Root: glad | Suffix: -ly', true],
                    ['Root: gla | Suffix: -dly', false],
                    ['Root: gladl | Suffix: -y', false],
                    ['Root: gl | Suffix: -adly', false],
                ],
            ],
            [
                'name' => 'Split "banker" into its root word and suffix:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Suffixes',
                'solution' => '"banker" splits into root word "bank" + suffix "-er".',
                'options' => [
                    ['Root: bank | Suffix: -er', true],
                    ['Root: ban | Suffix: -ker', false],
                    ['Root: banke | Suffix: -r', false],
                    ['Root: ba | Suffix: -nker', false],
                ],
            ],
            [
                'name' => 'Add a suitable suffix to "respect" to form an adjective:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Suffixes',
                'solution' => 'Adding "-ful" to "respect" forms the adjective "respectful".',
                'options' => [
                    ['respectful', true],
                    ['respectly', false],
                    ['respectment', false],
                    ['respecttion', false],
                ],
            ],
            [
                'name' => 'Add a suitable suffix to "wise" to form an adverb:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Suffixes',
                'solution' => 'Adding "-ly" to "wise" forms the adverb "wisely".',
                'options' => [
                    ['wisely', true],
                    ['wiseful', false],
                    ['wiseness', false],
                    ['wiseer', false],
                ],
            ],
            [
                'name' => 'Choose "say" or "tell": Could you _______ me what time the train leaves?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Confusing Word Pairs',
                'solution' => 'We use "tell" when followed by a listener/indirect object ("tell me").',
                'options' => [
                    ['tell', true],
                    ['say', false],
                ],
            ],
            [
                'name' => 'Choose "look" or "see": I _______ at the sky, but I did not _______ any birds.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Confusing Word Pairs',
                'solution' => 'We "look at" something intentionally, and "see" with our eyes ("looked at... did not see").',
                'options' => [
                    ['looked / see', true],
                    ['saw / look', false],
                    ['look / saw', false],
                    ['seen / looked', false],
                ],
            ],

            // Section B — Tenses & Sentence Types (Q27-Q32)
            [
                'name' => 'Identify the tense of the verb: "The parrot has taught the doctor several new words."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Tenses & Sentence Types',
                'solution' => '"has taught" uses "has + past participle", which is Present Perfect tense.',
                'options' => [
                    ['Present Perfect', true],
                    ['Present Perfect Continuous', false],
                    ['Simple Past', false],
                    ['Past Continuous', false],
                ],
            ],
            [
                'name' => 'Identify the tense of the verb: "The students have been rehearsing for the play since morning."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Tenses',
                'solution' => '"have been rehearsing" uses "have + been + verb-ing", which is Present Perfect Continuous tense.',
                'options' => [
                    ['Present Perfect Continuous', true],
                    ['Present Perfect', false],
                    ['Simple Present', false],
                    ['Simple Past', false],
                ],
            ],
            [
                'name' => 'Fill in the present perfect form of "learn": Since opening the clinic, the doctor _______ much about animal care.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Present Perfect Tense',
                'solution' => 'With singular subject "the doctor", Present Perfect is "has learned" (or "has learnt").',
                'options' => [
                    ['has learned', true],
                    ['have learned', false],
                    ['was learning', false],
                    ['learns', false],
                ],
            ],
            [
                'name' => 'Fill in the present perfect continuous form of "prepare": They _______ for the annual exhibition for two weeks.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Present Perfect Continuous Tense',
                'solution' => 'With plural "They", Present Perfect Continuous is "have been preparing".',
                'options' => [
                    ['have been preparing', true],
                    ['has been preparing', false],
                    ['had preparing', false],
                    ['are prepare', false],
                ],
            ],
            [
                'name' => 'Identify the kind of sentence and add punctuation: "what a funny story that was"',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sentence Types',
                'solution' => 'It expresses strong amusement/wonder -> Exclamatory sentence ending with "!": "What a funny story that was!"',
                'options' => [
                    ['Kind: Exclamatory | Punctuation: What a funny story that was!', true],
                    ['Kind: Interrogative | Punctuation: What a funny story that was?', false],
                    ['Kind: Imperative | Punctuation: What a funny story that was.', false],
                    ['Kind: Declarative | Punctuation: What a funny story that was,', false],
                ],
            ],
            [
                'name' => 'Identify the kind of sentence and add punctuation: "please close the window quietly"',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sentence Types',
                'solution' => 'It makes a polite request/command -> Imperative sentence ending with ".": "Please close the window quietly."',
                'options' => [
                    ['Kind: Imperative | Punctuation: Please close the window quietly.', true],
                    ['Kind: Interrogative | Punctuation: Please close the window quietly?', false],
                    ['Kind: Exclamatory | Punctuation: Please close the window quietly!', false],
                    ['Kind: Declarative | Punctuation: please close the window quietly,', false],
                ],
            ],

            // Section B — Extra Grammar, Limerick & Politeness Checks (Q33-Q42)
            [
                'name' => 'Arrange in increasing order of pace (jog, sprint, trot):',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Pace, Limerick & Politeness Checks',
                'solution' => 'From slowest to fastest pace: trot -> jog -> sprint.',
                'options' => [
                    ['trot -> jog -> sprint', true],
                    ['sprint -> jog -> trot', false],
                    ['jog -> sprint -> trot', false],
                    ['trot -> sprint -> jog', false],
                ],
            ],
            [
                'name' => 'Which word means "moved unsteadily"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary',
                'solution' => '"staggered" means walked or moved unsteadily as if about to fall.',
                'options' => [
                    ['staggered', true],
                    ['whispered', false],
                    ['glided', false],
                    ['sprinted', false],
                ],
            ],
            [
                'name' => 'Which word means "a small seedless raisin"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary',
                'solution' => 'A "currant" is a small dried seedless grape/raisin (as in "A Funny Man" with a currant bun).',
                'options' => [
                    ['currant', true],
                    ['lantern', false],
                    ['morsel', false],
                    ['puddle', false],
                ],
            ],
            [
                'name' => 'What is the rhyme scheme of a limerick?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Poetic Forms',
                'solution' => 'A humorous five-line limerick always follows the rhyme scheme AABBA.',
                'options' => [
                    ['AABBA', true],
                    ['ABCD', false],
                    ['ABAB', false],
                    ['AAAA', false],
                ],
            ],
            [
                'name' => 'Fill in "hear" or "listen": I can _______ music from next door, so I _______ to it carefully.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Confusing Word Pairs',
                'solution' => 'We "hear" sounds passively with our ears, and "listen to" something with attention.',
                'options' => [
                    ['hear / listen', true],
                    ['listen / hear', false],
                ],
            ],
            [
                'name' => 'Fill in "live" or "stay": We _______ in Kochi, but we will _______ with our cousins for two days.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Confusing Word Pairs',
                'solution' => 'We "live" permanently in a city, and "stay" temporarily with relatives.',
                'options' => [
                    ['live / stay', true],
                    ['stay / live', false],
                ],
            ],
            [
                'name' => 'Which hidden animal name is closest to the letters in "oatmeal" (goat / cat)?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Word Puzzles',
                'solution' => '"oat" in "oatmeal" matches the ending of "goat".',
                'options' => [
                    ['goat', true],
                    ['cat', false],
                ],
            ],
            [
                'name' => 'Which hidden animal name shares the contiguous letters "at" in "late" (bat / ant)?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Word Puzzles',
                'solution' => '"bat" contains the contiguous letters "at" found in "late".',
                'options' => [
                    ['bat', true],
                    ['ant', false],
                ],
            ],
            [
                'name' => 'What does the Sanskrit phrase "Vasudhaiva Kutumbakam" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Cultural Values',
                'solution' => '"Vasudhaiva Kutumbakam" means "The whole world is one family."',
                'options' => [
                    ['The world is one family', true],
                    ['Every house has a garden', false],
                    ['Only kings own libraries', false],
                    ['Keep doors locked from guests', false],
                ],
            ],
            [
                'name' => 'What does "Atithi Devo Bhava" teach us about treating guests?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Cultural Values',
                'solution' => '"Atithi Devo Bhava" teaches us to treat guests with warmth, hospitality, and respect.',
                'options' => [
                    ['To treat guests with warmth and respect', true],
                    ['To ask guests to leave early', false],
                    ['To hide snacks from visitors', false],
                    ['To ignore guests when they arrive', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'Notice Writing: Which formal notice (in third person, with heading, date, time, venue, and contact) properly announces a Pet & Bird Care Awareness Talk for Grades 6–8?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Questions 43–50)',
                'solution' => 'It uses clear third-person notice style with a heading, date, time, venue, target grades, and contact person.',
                'options' => [
                    ['NOTICE: Pet & Bird Care Talk | All students of Grades 6–8 are invited to an awareness talk on caring for pets and birds on 18 July at 10:00 a.m. in the School Hall. Contact: Riya (Eco-Club Secretary).', true],
                    ['Hey guys! Come see birds tomorrow maybe somewhere! Bye!', false],
                    ['Notice pet bird hall.', false],
                    ['Students of Grades 6–8 must never care for birds.', false],
                ],
            ],
            [
                'name' => 'Limerick Writing: Which five-line humorous poem follows the AABBA rhyme scheme with a silly character and amusing ending?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Limerick Writing',
                'solution' => 'Lines 1, 2, and 5 rhyme (-at), and lines 3 and 4 rhyme (-ue), following the classic playful AABBA limerick form.',
                'options' => [
                    ['A funny old baker named Pat, / Wore teacups on top of his hat. / He painted them blue, / And spilled all his stew, / Then smiled and said, "Look at that!"', true],
                    ['Yesterday I went to the market and bought fresh apples and mangoes for dinner.', false],
                    ['Pat / Hat / Blue / Stew / Dog', false],
                    ['Roses are red, violets are blue, sugar is sweet, and so are you.', false],
                ],
            ],
            [
                'name' => 'Short Story from a Play Idea: Which five-sentence story turns a polite-manners mix-up with guests into a short humorous story with a warm ending?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Short Story',
                'solution' => 'It builds a clear humorous mix-up, shows honest feelings, and ends warmly with politeness and laughter.',
                'options' => [
                    ['Before guests arrived, I rehearsed polite greetings. When Aunty knocked, I felt nervous and said, "Goodbye, please sit down!" Everyone paused, then burst into warm laughter. Smiling, I corrected myself and served cool juice!', true],
                    ['Guest tea juice laugh.', false],
                    ['When guests arrived, I shouted at them and slammed the door.', false],
                    ['Polite manners never cause funny mix-ups.', false],
                ],
            ],
            [
                'name' => 'Doctor–Patient Dialogue: Which four-line dialogue between a doctor and patient dealing with a sore throat or fatigue offers a remedy and helpful advice?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Doctor–Patient Dialogue',
                'solution' => 'It uses polite, realistic four-line dialogue with clear symptoms, reassurance, and safe medical advice.',
                'options' => [
                    ['Patient: "Good morning, Doctor. My throat feels scratchy and I feel tired." Doctor: "Let me check. You have a mild throat infection." Patient: "What should I do?" Doctor: "Gargle with warm salt water, rest well, and take this syrup after meals."', true],
                    ['Patient: "Throat." Doctor: "Run ten miles in the rain."', false],
                    ['Throat salt syrup meal.', false],
                    ['Doctors never listen to patients’ symptoms.', false],
                ],
            ],
            [
                'name' => 'Phrasal Verbs in Context: Which response uses three different phrasal verbs (take up, take after, take off) accurately in clear sentences?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Phrasal Verbs in Context',
                'solution' => 'All three phrasal verbs ("take up" = start a hobby, "take after" = resemble, "take off" = remove/leave ground) are used accurately.',
                'options' => [
                    ['1. I want to take up gardening this summer. 2. Kabir takes after his grandfather in kindness. 3. Please take off your muddy shoes outside.', true],
                    ['1. Take up the mud. 2. Take after a chair. 3. Take off homework.', false],
                    ['1. Garden summer. 2. Kindness shoe. 3. Take.', false],
                    ['1. Take in the sky. 2. Take over a spoon.', false],
                ],
            ],
            [
                'name' => 'Sentence Types & Punctuation: Which set gives one declarative, one interrogative, one imperative, and one exclamatory sentence punctuated accurately?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Sentence Types & Punctuation',
                'solution' => 'Each sentence matches its exact grammatical type and ending punctuation mark.',
                'options' => [
                    ['Declarative: Miko perched on the sill. Interrogative: Did you feed the birds? Imperative: Please close the gate. Exclamatory: What a kind doctor he is!', true],
                    ['Declarative: Feed birds? Interrogative: Close the gate! Imperative: He is kind.', false],
                    ['Bird gate kind doctor.', false],
                    ['All four sentences should end with commas.', false],
                ],
            ],
            [
                'name' => 'Present Perfect & Present Perfect Continuous: Which pair gives one sentence in present perfect and one in present perfect continuous?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Verb Tenses',
                'solution' => 'Sentence 1 uses "has finished" (Present Perfect); Sentence 2 uses "have been practising" (Present Perfect Continuous).',
                'options' => [
                    ['Present Perfect: Meera has finished her science notes. Present Perfect Continuous: They have been practising for the play since morning.', true],
                    ['Present Perfect: Meera finishes notes. Present Perfect Continuous: They played.', false],
                    ['Present Perfect: Notes science. Present Perfect Continuous: Play morning.', false],
                    ['Present Perfect: Meera will finish. Present Perfect Continuous: They are play.', false],
                ],
            ],
            [
                'name' => 'Wit, Humour & Kindness: Which three-sentence response explains how gentle humour and polite words make everyday conversations friendly?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Wit, Humour & Kindness',
                'solution' => 'It explains how gentle humour eases awkward moments while polite words show respect and warmth.',
                'options' => [
                    ['Gentle humour helps people smile together and turns small mistakes into cheerful memories. Polite words like "please", "thank you", and "sorry" show respect and kindness to everyone. Together, wit and courtesy make every conversation warm and welcoming.', true],
                    ['Humour smile word polite.', false],
                    ['Laughing unkindly at others makes conversations friendlier.', false],
                    ['Polite words should never be used with family.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Wit and Humour, Assessment',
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
