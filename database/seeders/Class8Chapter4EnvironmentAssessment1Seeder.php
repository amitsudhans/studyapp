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

class Class8Chapter4EnvironmentAssessment1Seeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("Environment, Assessment-1") under CBSE/NCERT -> Class 8 -> English -> Chapter 4: Environment.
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
            ['name' => 'Class 8', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(
            ['name' => 'English', 'syllabus_id' => $syllabus->id]
        );
        $chapter = Chapter::firstOrCreate(
            [
                'name' => 'Chapter 4: Environment',
                'subject_id' => $subject->id,
                'standard_id' => $standard->id,
            ],
            ['syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (Questions 1–6)\n"
            .'At the edge of a quiet orchard, an old mango tree offered cool shade to students walking home from school on warm spring afternoons. '
            .'Every year, white and yellow blossoms appeared in spring, followed by green mangoes in summer that neighbours used to make tangy chutneys and pickles. '
            .'Even when strong winds shook loose a few branches, new buds soon pushed through the bark.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'Before a harvest festival, families in a farming town clean their courtyards, weave fresh palm-leaf mats, and prepare sweet dishes from newly harvested grain. '
            .'Elders sing traditional songs thanking the rain, soil, and sunlight for bringing the crop safely to maturity. '
            .'Children listen closely, learning how hard work and gratitude go hand in hand during the harvest season.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'Where was the mango tree located, and who enjoyed its shade in spring?',
                'description' => $passage1,
                'solution' => 'It stood at the edge of a quiet orchard, offering cool shade to students walking home from school.',
                'options' => [
                    ['At the edge of a quiet orchard; students walking home from school', true],
                    ['In the middle of a busy railway station; train drivers', false],
                    ['Inside a walled courtyard; stray cattle', false],
                    ['On a snowy mountain peak; hikers', false],
                ],
            ],
            [
                'name' => 'What appeared on the tree in spring, and how were summer mangoes used?',
                'description' => $passage1,
                'solution' => 'White and yellow blossoms appeared in spring, and summer green mangoes were used to make tangy chutneys and pickles.',
                'options' => [
                    ['White and yellow blossoms appeared in spring; summer mangoes made tangy chutneys and pickles', true],
                    ['Red apples appeared in spring; summer mangoes were thrown away', false],
                    ['Dry brown leaves appeared in spring; mangoes were fed to camels', false],
                    ['Pink cherry blossoms appeared in spring; fruit was sold in glass jars', false],
                ],
            ],
            [
                'name' => 'How did the mango tree recover after strong winds?',
                'description' => $passage1,
                'solution' => 'Even when strong winds shook loose a few branches, new buds soon pushed through the bark.',
                'options' => [
                    ['New buds soon pushed through the bark', true],
                    ['Neighbours glued the broken branches back on', false],
                    ['The tree stopped growing for ten years', false],
                    ['The orchard flooded with rainwater', false],
                ],
            ],
            [
                'name' => 'Why might students look forward to walking past the tree on warm afternoons?',
                'description' => $passage1,
                'solution' => 'The old mango tree offered cool shade on warm spring afternoons.',
                'options' => [
                    ['Because it offered cool shade on warm afternoons', true],
                    ['Because it blocked the road completely', false],
                    ['Because strong winds knocked down their school bags', false],
                    ['Because it had no leaves or branches', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Green mangoes in summer were used by neighbours to make tangy chutneys and _______.',
                'description' => $passage1,
                'solution' => 'The passage states: "used to make tangy chutneys and pickles."',
                'options' => [
                    ['pickles', true],
                    ['candles', false],
                    ['baskets', false],
                    ['blankets', false],
                ],
            ],
            [
                'name' => 'True or False: The passage says the mango tree never produced blossoms in spring.',
                'description' => $passage1,
                'solution' => 'False. Every year, white and yellow blossoms appeared in spring.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'How do families prepare their homes and courtyards before the harvest festival?',
                'description' => $passage2,
                'solution' => 'Families clean their courtyards, weave fresh palm-leaf mats, and prepare sweet dishes from newly harvested grain.',
                'options' => [
                    ['They clean courtyards, weave fresh palm-leaf mats, and prepare sweet dishes from new grain', true],
                    ['They lock their doors and travel away for the week', false],
                    ['They paint their roofs black and burn dry leaves', false],
                    ['They buy plastic mats from a distant city', false],
                ],
            ],
            [
                'name' => 'What do elders thank in their traditional harvest songs?',
                'description' => $passage2,
                'solution' => 'Elders sing traditional songs thanking the rain, soil, and sunlight.',
                'options' => [
                    ['The rain, soil, and sunlight', true],
                    ['Factories and heavy trucks', false],
                    ['Winter frost and hailstorms', false],
                    ['Only city shopkeepers', false],
                ],
            ],
            [
                'name' => 'What do children learn by listening to the elders during the harvest season?',
                'description' => $passage2,
                'solution' => 'Children learn how hard work and gratitude go hand in hand during the harvest season.',
                'options' => [
                    ['How hard work and gratitude go hand in hand', true],
                    ['That farming requires no sunlight or rain', false],
                    ['That songs should never be sung indoors', false],
                    ['That sweet dishes are made without grain', false],
                ],
            ],
            [
                'name' => 'From what are the sweet dishes prepared during the celebration?',
                'description' => $passage2,
                'solution' => 'Families prepare sweet dishes from newly harvested grain.',
                'options' => [
                    ['From newly harvested grain', true],
                    ['From green summer mangoes', false],
                    ['From palm-leaf mats', false],
                    ['From wild forest roots', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: What values are highlighted in this passage?',
                'description' => $passage2,
                'solution' => 'The passage highlights gratitude toward nature, family tradition, and appreciation of hard work.',
                'options' => [
                    ['Gratitude toward nature, family tradition, and appreciation of hard work', true],
                    ['Ignoring elders and wasting newly harvested grain', false],
                    ['Leaving fields unharvested during festival days', false],
                    ['Replacing songs with loud traffic horns', false],
                ],
            ],
            [
                'name' => 'True or False: Traditional songs in the passage thank only machinery and factories.',
                'description' => $passage2,
                'solution' => 'False. The traditional songs thank the rain, soil, and sunlight.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section B — Grammar & Vocabulary (Q13-Q42)
            [
                'name' => 'Match the archaic word "thee" with its modern meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: ARCHAIC WORDS, SYNONYMS & ANTONYMS',
                'solution' => '"Thee" is the archaic singular object pronoun meaning "you (object)".',
                'options' => [
                    ['you (object)', true],
                    ['are', false],
                    ['they', false],
                    ['your', false],
                ],
            ],
            [
                'name' => 'Match the archaic word "thine" with its modern meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: ARCHAIC WORDS, SYNONYMS & ANTONYMS',
                'solution' => '"Thine" is the archaic possessive pronoun meaning "yours".',
                'options' => [
                    ['yours', true],
                    ['you (subject)', false],
                    ['were', false],
                    ['theirs', false],
                ],
            ],
            [
                'name' => 'Choose the synonym for "beneficent":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: ARCHAIC WORDS, SYNONYMS & ANTONYMS',
                'solution' => '"Beneficent" means generous, kind, or doing good.',
                'options' => [
                    ['kind', true],
                    ['cruel', false],
                    ['harsh', false],
                    ['careless', false],
                ],
            ],
            [
                'name' => 'Choose the synonym for "ineffable":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: ARCHAIC WORDS, SYNONYMS & ANTONYMS',
                'solution' => '"Ineffable" means too great or sacred to be expressed in words; indescribable.',
                'options' => [
                    ['indescribable', true],
                    ['noisy', false],
                    ['ordinary', false],
                    ['tiny', false],
                ],
            ],
            [
                'name' => 'Choose the synonym for "cherished":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: ARCHAIC WORDS, SYNONYMS & ANTONYMS',
                'solution' => '"Cherished" means deeply loved, cared for, or treasured.',
                'options' => [
                    ['loved or treasured', true],
                    ['forgotten', false],
                    ['discarded', false],
                    ['broken', false],
                ],
            ],
            [
                'name' => 'Choose the antonym for "sturdy":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: ARCHAIC WORDS, SYNONYMS & ANTONYMS',
                'solution' => 'The opposite of "sturdy" (strong and solid) is "shaky or weak".',
                'options' => [
                    ['shaky or weak', true],
                    ['strong', false],
                    ['solid', false],
                    ['firm', false],
                ],
            ],
            [
                'name' => 'Choose the antonym for "narrow":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: ARCHAIC WORDS, SYNONYMS & ANTONYMS',
                'solution' => 'The opposite of "narrow" is "wide".',
                'options' => [
                    ['wide', true],
                    ['thin', false],
                    ['slim', false],
                    ['tight', false],
                ],
            ],
            [
                'name' => 'Choose the antonym for "warmth":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: ARCHAIC WORDS, SYNONYMS & ANTONYMS',
                'solution' => 'The opposite of "warmth" is "coldness".',
                'options' => [
                    ['coldness', true],
                    ['heat', false],
                    ['glow', false],
                    ['sunshine', false],
                ],
            ],

            // Tenses, Punctuation, Syllables & Homophones (Q21-Q30)
            [
                'name' => 'Identify the tense of "gazed" in: "Rakesh and Grandfather gazed at the pink blossom."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: TENSES, PUNCTUATION, SYLLABLES & HOMOPHONES',
                'solution' => '"Gazed" is the Simple Past tense of "gaze".',
                'options' => [
                    ['Simple Past', true],
                    ['Past Perfect', false],
                    ['Present Perfect', false],
                    ['Past Progressive', false],
                ],
            ],
            [
                'name' => 'Identify the tense of "has worked" in: "The earth has worked for thousands of years."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: TENSES, PUNCTUATION, SYLLABLES & HOMOPHONES',
                'solution' => '"Has + past participle" ("has worked") is the Present Perfect tense.',
                'options' => [
                    ['Present Perfect', true],
                    ['Simple Past', false],
                    ['Past Perfect', false],
                    ['Simple Present', false],
                ],
            ],
            [
                'name' => 'Fill in the past progressive form: Rakesh _______ for Grandfather when he spotted him under the tree.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: TENSES, PUNCTUATION, SYLLABLES & HOMOPHONES',
                'solution' => 'Past Progressive uses "was/were + -ing", so "was looking" fits.',
                'options' => [
                    ['was looking', true],
                    ['looked', false],
                    ['has looked', false],
                    ['will look', false],
                ],
            ],
            [
                'name' => 'Fill in the present perfect form: Our eco-club _______ fifty saplings around the school since July.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: TENSES, PUNCTUATION, SYLLABLES & HOMOPHONES',
                'solution' => 'With "since July" and singular subject "Our eco-club", Present Perfect is "has planted".',
                'options' => [
                    ['has planted', true],
                    ['plant', false],
                    ['was planting', false],
                    ['had plant', false],
                ],
            ],
            [
                'name' => 'Add proper capitalisation and punctuation to: "where are you going velu asked"',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: TENSES, PUNCTUATION, SYLLABLES & HOMOPHONES',
                'solution' => 'Use quotation marks around the direct question, a question mark inside, and capitalise "Where" and "Velu".',
                'options' => [
                    ['"Where are you going?" Velu asked.', true],
                    ['"where are you going" velu asked.', false],
                    ['Where are you going? velu asked', false],
                    ['"Where are you going." Velu asked?', false],
                ],
            ],
            [
                'name' => 'Count the number of syllables in "fa-vour-ite":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: TENSES, PUNCTUATION, SYLLABLES & HOMOPHONES',
                'solution' => '"Fa-vour-ite" has 3 syllables.',
                'options' => [
                    ['3', true],
                    ['6', false],
                    ['1', false],
                    ['5', false],
                ],
            ],
            [
                'name' => 'Count the number of syllables in "slope":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: TENSES, PUNCTUATION, SYLLABLES & HOMOPHONES',
                'solution' => '"Slope" is a single-syllable word (1 syllable).',
                'options' => [
                    ['1', true],
                    ['3', false],
                    ['2', false],
                    ['4', false],
                ],
            ],
            [
                'name' => 'Choose the correct homophone (son / sun): The morning _______ rose brightly over the hills.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: TENSES, PUNCTUATION, SYLLABLES & HOMOPHONES',
                'solution' => '"Sun" is the star that rises in the morning sky.',
                'options' => [
                    ['sun', true],
                    ['son', false],
                    ['soon', false],
                    ['sum', false],
                ],
            ],
            [
                'name' => 'Choose the correct homophone (sell / cell): Farmers _______ fresh grain at the local market.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: TENSES, PUNCTUATION, SYLLABLES & HOMOPHONES',
                'solution' => '"Sell" is the verb meaning to exchange goods for money.',
                'options' => [
                    ['sell', true],
                    ['cell', false],
                    ['shell', false],
                    ['seal', false],
                ],
            ],
            [
                'name' => 'Choose the correct homophone (seem / seam): It did not _______ likely to rain until evening.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: TENSES, PUNCTUATION, SYLLABLES & HOMOPHONES',
                'solution' => '"Seem" means to appear or give the impression of being.',
                'options' => [
                    ['seem', true],
                    ['seam', false],
                    ['same', false],
                    ['some', false],
                ],
            ],

            // Collocations, Determiners & Unit Knowledge Checks (Q31-Q42)
            [
                'name' => 'Match the adjective "fragrant" with a noun that collocates naturally:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COLLOCATIONS, DETERMINERS & UNIT KNOWLEDGE',
                'solution' => '"Fragrant rain" (smelling fresh and pleasant) is a poetic collocation from Unit 4.',
                'options' => [
                    ['rain', true],
                    ['stone', false],
                    ['brick', false],
                    ['ruler', false],
                ],
            ],
            [
                'name' => 'Match the adjective "ceaseless" with a noun that collocates naturally:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COLLOCATIONS, DETERMINERS & UNIT KNOWLEDGE',
                'solution' => '"Ceaseless activity" is a natural adjective-noun collocation.',
                'options' => [
                    ['activity', true],
                    ['shadow', false],
                    ['pebble', false],
                    ['branch', false],
                ],
            ],
            [
                'name' => 'Choose the right determiner: _______ rain finally arrived after months of waiting.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COLLOCATIONS, DETERMINERS & UNIT KNOWLEDGE',
                'solution' => '"The" refers to the specific, long-awaited monsoon rain.',
                'options' => [
                    ['The', true],
                    ['A', false],
                    ['An', false],
                    ['Many', false],
                ],
            ],
            [
                'name' => 'Choose the right determiner: _______ of the two paths led to the dry riverbed.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COLLOCATIONS, DETERMINERS & UNIT KNOWLEDGE',
                'solution' => '"Neither" means not one and not the other of two things (both "either" and "neither" work grammatically; "Neither" is paired here with the negative dry riverbed context).',
                'options' => [
                    ['Neither', true],
                    ['Every', false],
                    ['All', false],
                    ['Much', false],
                ],
            ],
            [
                'name' => 'Choose the right determiner: He spotted _______ snails moving slowly along the damp path.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COLLOCATIONS, DETERMINERS & UNIT KNOWLEDGE',
                'solution' => '"A few" means a small positive number of countable nouns ("snails").',
                'options' => [
                    ['a few', true],
                    ['few', false],
                    ['much', false],
                    ['little', false],
                ],
            ],
            [
                'name' => 'In "The Cherry Tree", how many cherries were left when Rakesh reached Grandfather\'s cottage?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COLLOCATIONS, DETERMINERS & UNIT KNOWLEDGE',
                'solution' => 'By the time Rakesh reached the cottage, only three cherries were left.',
                'options' => [
                    ['Three', true],
                    ['Ten', false],
                    ['Twenty', false],
                    ['None', false],
                ],
            ],
            [
                'name' => 'Why did Grandfather tell Rakesh, "Nothing is lucky if you put it away. If you want luck, you must put it to some use"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COLLOCATIONS, DETERMINERS & UNIT KNOWLEDGE',
                'solution' => 'Planting the cherry seed gives it a chance to grow into a tree rather than sitting unused.',
                'options' => [
                    ['Because planting the seed gives it a chance to grow', true],
                    ['Because coins lose value inside pockets', false],
                    ['Because cherries spoil in winter snow', false],
                    ['Because seeds belong in glass jars', false],
                ],
            ],
            [
                'name' => 'Who wrote the poem "Harvest Hymn" celebrating harvest and nature?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COLLOCATIONS, DETERMINERS & UNIT KNOWLEDGE',
                'solution' => 'Sarojini Naidu wrote "Harvest Hymn".',
                'options' => [
                    ['Sarojini Naidu', true],
                    ['Ruskin Bond', false],
                    ['Mary Dow Brine', false],
                    ['Reginald Arkell', false],
                ],
            ],
            [
                'name' => 'In paddy cultivation, what is "puddling"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COLLOCATIONS, DETERMINERS & UNIT KNOWLEDGE',
                'solution' => 'Puddling is soaking and churning/preparing the flooded soil with plenty of water before planting paddy.',
                'options' => [
                    ['Soaking and preparing the soil with plenty of water before planting', true],
                    ['Cutting ripe stalks during summer', false],
                    ['Drying grain on rooftops', false],
                    ['Building bamboo fences around orchards', false],
                ],
            ],
            [
                'name' => 'Which Indian conservationist is known as the "Tiger Man of India" and helped launch Project Tiger?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COLLOCATIONS, DETERMINERS & UNIT KNOWLEDGE',
                'solution' => 'Kailash Sankhala is known as the "Tiger Man of India" and was the first director of Project Tiger.',
                'options' => [
                    ['Kailash Sankhala', true],
                    ['Jadav Payeng', false],
                    ['Verghese Kurien', false],
                    ['Salim Ali', false],
                ],
            ],
            [
                'name' => 'Which Indian conservationist is known as the "Forest Man of India" for planting trees over thirty years in Assam?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COLLOCATIONS, DETERMINERS & UNIT KNOWLEDGE',
                'solution' => 'Jadav Payeng (Molai) is known as the "Forest Man of India" for growing the Molai forest in Assam.',
                'options' => [
                    ['Jadav Payeng', true],
                    ['Saalumarada Thimakka', false],
                    ['Kailash Sankhala', false],
                    ['Sunderlal Bahuguna', false],
                ],
            ],
            [
                'name' => 'What does "dejected" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COLLOCATIONS, DETERMINERS & UNIT KNOWLEDGE',
                'solution' => '"Dejected" means sad, depressed, and disappointed.',
                'options' => [
                    ['Sad and disappointed', true],
                    ['Excited and cheerful', false],
                    ['Loud and energetic', false],
                    ['Calm and confident', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'Slogan Writing: Which option presents two memorable slogans for harvest appreciation, soil care, or saving rainwater?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Slogans, Magazine Article, Formal Letter, Vocabulary, Tenses & Earth Care)',
                'solution' => 'Catchy slogans are brief, rhythmic, and clearly inspire soil care, water saving, or harvest gratitude.',
                'options' => [
                    ['"Thank the Farmer, Cherish the Grain!" and "Catch the Rain Where It Falls!"', true],
                    ['"Farmers grow crops in fields during the year."', false],
                    ['"Dear Diary, I saw dark clouds today."', false],
                    ['"Soil, rain, trees, grain."', false],
                ],
            ],
            [
                'name' => 'Magazine Article: Which option follows a clear article structure for "The Joy of Growing a Tree"?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Slogans, Magazine Article, Formal Letter, Vocabulary, Tenses & Earth Care)',
                'solution' => 'A good article has a title, byline, introduction, key points/challenges, and a motivating conclusion.',
                'options' => [
                    ['The Joy of Growing a Tree | By Dev, Grade 8 — Watching a tiny seed sprout teaches patience. Despite heat and winds, steady care turns saplings into shade.', true],
                    ['Trees have green leaves and brown bark.', false],
                    ['To The Ward Councillor, Please clean the park.', false],
                    ['1. Seed 2. Soil 3. Water.', false],
                ],
            ],
            [
                'name' => 'Formal Letter: Which option is a well-written formal letter to a Ward Councillor requesting rainwater harvesting or greener public spaces?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Slogans, Magazine Article, Formal Letter, Vocabulary, Tenses & Earth Care)',
                'solution' => 'A formal letter states the local issue, explains its effects, offers constructive suggestions, and closes respectfully.',
                'options' => [
                    ['Respected Ward Councillor, Waterlogging and dry summers affect our colony. Building recharge pits and planting native trees will help. Yours sincerely, Nisha.', true],
                    ['Hey Councillor, Plant trees right now or we will complain!', false],
                    ['Dear Friend, Come to the harvest festival on Sunday.', false],
                    ['Rainwater harvesting is a compound noun.', false],
                ],
            ],
            [
                'name' => 'Archaic Words & Synonyms: Which option uses Unit 4 vocabulary (forlorn, dejected, cherished, beneficent) accurately?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Slogans, Magazine Article, Formal Letter, Vocabulary, Tenses & Earth Care)',
                'solution' => '"Dejected" (sad), "forlorn" (neglected/lonely), and "cherished" (treasured) are all used naturally.',
                'options' => [
                    ['Velu felt dejected looking at his forlorn fields, yet a beneficent neighbour offered cherished seeds to plant again.', true],
                    ['The cheerful dejected rain danced happily on the rock.', false],
                    ['She cherished the broken mud in a loud forlorn voice.', false],
                    ['Thee and thine are modern adjectives.', false],
                ],
            ],
            [
                'name' => 'Tenses in Context: Which option shows Simple Present, Present Progressive, and Present Perfect describing farming or seasons?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Slogans, Magazine Article, Formal Letter, Vocabulary, Tenses & Earth Care)',
                'solution' => '"Arrives" (Simple Present), "are sowing" (Present Progressive), and "has soaked" (Present Perfect) are all accurate.',
                'options' => [
                    ['Monsoon arrives every June. Farmers are sowing seeds today because the soil has soaked up fresh rain.', true],
                    ['Monsoon arriving every June and farmers sowed tomorrow.', false],
                    ['The soil have soaked up rain while farmers are sow.', false],
                    ['Every June, farmers has planted paddy yesterday.', false],
                ],
            ],
            [
                'name' => 'Homophones & Collocations: Which option uses homophones and natural adjective-noun collocations accurately?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Slogans, Magazine Article, Formal Letter, Vocabulary, Tenses & Earth Care)',
                'solution' => '"Sun", "sell", "seem", "favourable weather", and "dejected expression" are all used accurately.',
                'options' => [
                    ['Under the morning sun, farmers sell fresh grain. With favourable weather, his dejected expression did not seem to last.', true],
                    ['Under the morning son, farmers cell fresh grain.', false],
                    ['It did not seam likely that a fragrant stone fell.', false],
                    ['Ceaseless shadow covered the wrinkled breeze.', false],
                ],
            ],
            [
                'name' => 'Determiners & Articles: Which option uses a, an, the, some, any, each, and every correctly?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Slogans, Magazine Article, Formal Letter, Vocabulary, Tenses & Earth Care)',
                'solution' => '"An old mango tree", "the orchard", "each student", and "any water" follow determiner rules accurately.',
                'options' => [
                    ['An old mango tree stands by the orchard. Each student watered a sapling, and there wasn\'t any waste of water.', true],
                    ['A old mango tree stands by an orchard.', false],
                    ['Each students watered any sapling with some waters.', false],
                    ['Every trees in the park need a few care.', false],
                ],
            ],
            [
                'name' => 'Harvest & Earth Care: Which option best explains why communities celebrate harvest while also letting soil and water rest and renew?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Slogans, Magazine Article, Formal Letter, Vocabulary, Tenses & Earth Care)',
                'solution' => 'Celebrating harvest honours nature\'s gifts, while resting soil and conserving water keeps the land fertile for future seasons.',
                'options' => [
                    ['Celebrating harvest honours the sun, rain, and soil that feed us, while resting fields and conserving water keeps the earth fertile for future generations.', true],
                    ['Soil never loses nutrients even if planted nonstop without rest.', false],
                    ['Harvest festivals are celebrated only to waste extra grain.', false],
                    ['Water conservation is unnecessary once the monsoon ends.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Environment, Assessment-1',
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
