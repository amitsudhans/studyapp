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

class Class8Chapter4EnvironmentSeeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("Environment, Assessment") under CBSE/NCERT -> Class 8 -> English -> Chapter 4: Environment.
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
            .'Nikhil planted a neem sapling near the edge of his grandmother\'s courtyard and fenced it with bamboo sticks so stray cattle would not trample it. '
            .'During the hot summer months, he watered the young plant early in the morning and spread dry leaves around its base to hold moisture in the soil. '
            .'By the time the monsoon arrived, fresh green shoots covered the slender stem, turning a fragile sapling into a sturdy little tree.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'For weeks, the village pond had shrunk to a shallow patch of mud under a bright, cloudless sky, leaving farmers worried about their late-sown crops. '
            .'Early one morning, dark clouds gathered over the hills, and a cool breeze swept across the dry fields before soft rain began to fall. '
            .'Within hours, channels filled with clear water, and the villagers smiled with renewed hope as the thirsty soil drank deeply.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'Where did Nikhil plant the neem sapling, and why did he put bamboo sticks around it?',
                'description' => $passage1,
                'solution' => 'He planted it near the edge of his grandmother\'s courtyard and fenced it with bamboo sticks so stray cattle would not trample it.',
                'options' => [
                    ['Near his grandmother\'s courtyard, to protect it from stray cattle', true],
                    ['Beside a busy road, to hang colourful lanterns on it', false],
                    ['Inside a dark storeroom, to keep it away from sunlight', false],
                    ['In the middle of a pond, to measure rainfall', false],
                ],
            ],
            [
                'name' => 'How did Nikhil care for the young plant during hot summer days?',
                'description' => $passage1,
                'solution' => 'He watered it early in the morning and spread dry leaves around its base to hold moisture.',
                'options' => [
                    ['He watered it early in the morning and spread dry leaves around its base', true],
                    ['He covered the entire stem with thick plastic sheets', false],
                    ['He moved it into a clay pot every afternoon', false],
                    ['He trimmed off all its leaves before summer', false],
                ],
            ],
            [
                'name' => 'What change occurred by the time the monsoon arrived?',
                'description' => $passage1,
                'solution' => 'Fresh green shoots covered the slender stem, turning the fragile sapling into a sturdy little tree.',
                'options' => [
                    ['Fresh green shoots covered the stem, turning it into a sturdy little tree', true],
                    ['The sapling dried up completely in the courtyard', false],
                    ['Stray cattle knocked down the bamboo fence', false],
                    ['White blossoms fell off during a hailstorm', false],
                ],
            ],
            [
                'name' => 'Why did Nikhil water the plant early in the morning rather than in the harsh afternoon?',
                'description' => $passage1,
                'solution' => 'Watering early in the morning helps the soil absorb moisture before midday heat evaporates it.',
                'options' => [
                    ['So the soil could hold moisture before strong afternoon heat dried it out', true],
                    ['Because water pipes only worked after midnight', false],
                    ['Because stray cattle only grazed in the morning', false],
                    ['So the dry leaves would blow away before noon', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Nikhil spread dry leaves around the base of the plant to hold _______ in the soil.',
                'description' => $passage1,
                'solution' => 'The passage states: "spread dry leaves around its base to hold moisture in the soil."',
                'options' => [
                    ['moisture', true],
                    ['pebbles', false],
                    ['shadows', false],
                    ['insects', false],
                ],
            ],
            [
                'name' => 'True or False: Stray cattle destroyed the neem sapling before summer ended.',
                'description' => $passage1,
                'solution' => 'False. Nikhil fenced it with bamboo sticks, and by monsoon it grew into a sturdy little tree.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'What condition had the village pond and fields been in for weeks?',
                'description' => $passage2,
                'solution' => 'The pond had shrunk to a shallow patch of mud and the fields were dry under a cloudless sky.',
                'options' => [
                    ['The pond had shrunk to shallow mud and the fields were dry', true],
                    ['Both the pond and fields were flooded with deep rainwater', false],
                    ['The pond was frozen solid under thick winter snow', false],
                    ['All crops had already been harvested and stored', false],
                ],
            ],
            [
                'name' => 'What signs appeared early in the morning before the rain began to fall?',
                'description' => $passage2,
                'solution' => 'Dark clouds gathered over the hills, and a cool breeze swept across the dry fields.',
                'options' => [
                    ['Dark clouds gathered over the hills and a cool breeze swept across the fields', true],
                    ['Bright sunshine warmed the mud and dried the channels', false],
                    ['Loud hailstones rattled the village rooftops', false],
                    ['A thick fog hid the hills until evening', false],
                ],
            ],
            [
                'name' => 'What changed within hours of the rain arriving?',
                'description' => $passage2,
                'solution' => 'Channels filled with clear water and the thirsty soil drank deeply.',
                'options' => [
                    ['Channels filled with clear water and the thirsty soil drank deeply', true],
                    ['The hills vanished behind a dust storm', false],
                    ['Farmers stopped sowing crops for the year', false],
                    ['The pond dried up even further', false],
                ],
            ],
            [
                'name' => 'How did the villagers react once the rain came?',
                'description' => $passage2,
                'solution' => 'The villagers smiled with renewed hope.',
                'options' => [
                    ['They smiled with renewed hope', true],
                    ['They complained about the muddy paths', false],
                    ['They packed their bags to leave the village', false],
                    ['They stayed indoors feeling worried', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: What is the main idea of this passage?',
                'description' => $passage2,
                'solution' => 'Sudden rain after a dry spell brings relief to parched fields and hope to villagers.',
                'options' => [
                    ['Sudden rain after a dry spell brings relief to parched fields and hope to villagers', true],
                    ['Villagers harvested crops during a heavy flood', false],
                    ['The pond stayed completely dry throughout the monsoon', false],
                    ['Farmers prefer cloudless skies all year round', false],
                ],
            ],
            [
                'name' => 'True or False: A cool breeze blew across the fields right before the rain started.',
                'description' => $passage2,
                'solution' => 'True. The passage states a cool breeze swept across the dry fields before soft rain began to fall.',
                'options' => [
                    ['True', true],
                    ['False', false],
                ],
            ],

            // Section B — Grammar & Vocabulary (Q13-Q42)
            [
                'name' => 'Match the archaic word "thou" with its modern meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: ARCHAIC WORDS, SYNONYMS & ANTONYMS',
                'solution' => '"Thou" is the archaic singular subject pronoun meaning "you".',
                'options' => [
                    ['you (subject)', true],
                    ['your', false],
                    ['they', false],
                    ['ours', false],
                ],
            ],
            [
                'name' => 'Match the archaic word "thy" with its modern meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: ARCHAIC WORDS, SYNONYMS & ANTONYMS',
                'solution' => '"Thy" is the archaic possessive determiner meaning "your".',
                'options' => [
                    ['your', true],
                    ['are', false],
                    ['you', false],
                    ['their', false],
                ],
            ],
            [
                'name' => 'Choose the synonym for "munificent":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: ARCHAIC WORDS, SYNONYMS & ANTONYMS',
                'solution' => '"Munificent" means very generous or bountiful.',
                'options' => [
                    ['generous', true],
                    ['strict', false],
                    ['stingy', false],
                    ['fragile', false],
                ],
            ],
            [
                'name' => 'Choose the synonym for "radiance":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: ARCHAIC WORDS, SYNONYMS & ANTONYMS',
                'solution' => '"Radiance" means light, brightness, or warm glow.',
                'options' => [
                    ['brightness or glow', true],
                    ['darkness', false],
                    ['silence', false],
                    ['storm', false],
                ],
            ],
            [
                'name' => 'Choose the synonym for "succour":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: ARCHAIC WORDS, SYNONYMS & ANTONYMS',
                'solution' => '"Succour" means aid, help, or support given in times of difficulty.',
                'options' => [
                    ['help or support', true],
                    ['delay', false],
                    ['anger', false],
                    ['neglect', false],
                ],
            ],
            [
                'name' => 'Choose the antonym for "tender":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: ARCHAIC WORDS, SYNONYMS & ANTONYMS',
                'solution' => 'The opposite of "tender" (soft/delicate) is "hard or tough".',
                'options' => [
                    ['hard or tough', true],
                    ['gentle', false],
                    ['delicate', false],
                    ['soft', false],
                ],
            ],
            [
                'name' => 'Choose the antonym for "grumpy":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: ARCHAIC WORDS, SYNONYMS & ANTONYMS',
                'solution' => 'The opposite of "grumpy" (irritable/bad-tempered) is "cheerful".',
                'options' => [
                    ['cheerful', true],
                    ['bad-tempered', false],
                    ['cranky', false],
                    ['moody', false],
                ],
            ],
            [
                'name' => 'Choose the antonym for "sheltered":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: ARCHAIC WORDS, SYNONYMS & ANTONYMS',
                'solution' => 'The opposite of "sheltered" (protected) is "unprotected".',
                'options' => [
                    ['unprotected', true],
                    ['covered', false],
                    ['shielded', false],
                    ['guarded', false],
                ],
            ],

            // Tenses, Punctuation, Syllables & Homophones (Q21-Q30)
            [
                'name' => 'Identify the tense of "had planted" in: "By evening, Rina had planted three saplings."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: TENSES, PUNCTUATION, SYLLABLES & HOMOPHONES',
                'solution' => '"Had + past participle" ("had planted") is the Past Perfect tense.',
                'options' => [
                    ['Past Perfect', true],
                    ['Simple Past', false],
                    ['Past Progressive', false],
                    ['Present Perfect', false],
                ],
            ],
            [
                'name' => 'Identify the tense of "was watering" in: "Grandfather was watering the plants when the bell rang."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: TENSES, PUNCTUATION, SYLLABLES & HOMOPHONES',
                'solution' => '"Was + -ing" ("was watering") shows an ongoing past action and is Past Progressive (Past Continuous).',
                'options' => [
                    ['Past Progressive (Past Continuous)', true],
                    ['Past Perfect', false],
                    ['Simple Present', false],
                    ['Future Continuous', false],
                ],
            ],
            [
                'name' => 'Fill in the past tense form: Before the rains started, the farmer _______ the field.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: TENSES, PUNCTUATION, SYLLABLES & HOMOPHONES',
                'solution' => 'Because ploughing happened before the rains started, Past Perfect ("had ploughed") fits best.',
                'options' => [
                    ['had ploughed', true],
                    ['ploughing', false],
                    ['will plough', false],
                    ['ploughs', false],
                ],
            ],
            [
                'name' => 'Fill in the present tense form: Every season, local farmers _______ water conservation.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: TENSES, PUNCTUATION, SYLLABLES & HOMOPHONES',
                'solution' => '"Every season" indicates a regular habit, so Simple Present ("practise") is correct.',
                'options' => [
                    ['practise', true],
                    ['are practising', false],
                    ['practised', false],
                    ['had practised', false],
                ],
            ],
            [
                'name' => 'Add proper capitalisation and punctuation to: "on monday rakesh visited the valley"',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: TENSES, PUNCTUATION, SYLLABLES & HOMOPHONES',
                'solution' => 'Capitalise "On", "Monday", and "Rakesh", and end with a full stop.',
                'options' => [
                    ['On Monday, Rakesh visited the valley.', true],
                    ['on Monday rakesh visited the Valley', false],
                    ['On monday, Rakesh visited the valley?', false],
                    ['On Monday rakesh Visited the valley.', false],
                ],
            ],
            [
                'name' => 'Count the number of syllables in "moun-tains":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: TENSES, PUNCTUATION, SYLLABLES & HOMOPHONES',
                'solution' => '"Moun-tains" has 2 syllables.',
                'options' => [
                    ['2', true],
                    ['4', false],
                    ['1', false],
                    ['5', false],
                ],
            ],
            [
                'name' => 'Count the number of syllables in "cat-er-pil-lar":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: TENSES, PUNCTUATION, SYLLABLES & HOMOPHONES',
                'solution' => '"Cat-er-pil-lar" has 4 syllables.',
                'options' => [
                    ['4', true],
                    ['2', false],
                    ['3', false],
                    ['6', false],
                ],
            ],
            [
                'name' => 'Choose the correct homophone (weather / whether): We wondered _______ it would rain before evening.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: TENSES, PUNCTUATION, SYLLABLES & HOMOPHONES',
                'solution' => '"Whether" introduces an indirect yes/no question or choice.',
                'options' => [
                    ['whether', true],
                    ['weather', false],
                    ['whither', false],
                    ['wether', false],
                ],
            ],
            [
                'name' => 'Choose the correct homophone (piece / peace): Please give me a _______ of chalk.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: TENSES, PUNCTUATION, SYLLABLES & HOMOPHONES',
                'solution' => '"Piece" means a portion or bit of something.',
                'options' => [
                    ['piece', true],
                    ['peace', false],
                    ['pace', false],
                    ['peas', false],
                ],
            ],
            [
                'name' => 'Choose the correct homophone (plain / plane): The flat _______ stretched out below the hills.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: TENSES, PUNCTUATION, SYLLABLES & HOMOPHONES',
                'solution' => '"Plain" refers to a large area of flat land.',
                'options' => [
                    ['plain', true],
                    ['plane', false],
                    ['plan', false],
                    ['pine', false],
                ],
            ],

            // Collocations, Determiners & Unit Knowledge Checks (Q31-Q42)
            [
                'name' => 'Match the adjective "favourable" with a noun that collocates naturally:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COLLOCATIONS, DETERMINERS & UNIT KNOWLEDGE',
                'solution' => '"Favourable weather" is a natural adjective-noun collocation.',
                'options' => [
                    ['weather', true],
                    ['melody', false],
                    ['pillow', false],
                    ['chalk', false],
                ],
            ],
            [
                'name' => 'Match the adjective "wrinkled" with a noun that collocates naturally:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COLLOCATIONS, DETERMINERS & UNIT KNOWLEDGE',
                'solution' => '"Wrinkled skin" is a natural adjective-noun collocation.',
                'options' => [
                    ['skin', true],
                    ['clouds', false],
                    ['thunder', false],
                    ['breeze', false],
                ],
            ],
            [
                'name' => 'Choose the right determiner: Velu spotted _______ old banyan tree near the path.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COLLOCATIONS, DETERMINERS & UNIT KNOWLEDGE',
                'solution' => 'Use "an" before the vowel sound in "old".',
                'options' => [
                    ['an', true],
                    ['a', false],
                    ['many', false],
                    ['these', false],
                ],
            ],
            [
                'name' => 'Choose the right determiner: _______ seed needs sunlight, water, and care to grow.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COLLOCATIONS, DETERMINERS & UNIT KNOWLEDGE',
                'solution' => '"Each" is followed by a singular countable noun ("seed") and singular verb ("needs").',
                'options' => [
                    ['Each', true],
                    ['Neither', false],
                    ['Both', false],
                    ['Many', false],
                ],
            ],
            [
                'name' => 'Choose the right determiner: There was not _______ cloud in the bright morning sky.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COLLOCATIONS, DETERMINERS & UNIT KNOWLEDGE',
                'solution' => '"Any" is used in negative sentences after "not".',
                'options' => [
                    ['any', true],
                    ['some', false],
                    ['many', false],
                    ['few', false],
                ],
            ],
            [
                'name' => 'In "The Cherry Tree", how old was Rakesh when he walked home eating cherries from Mussoorie bazaar?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COLLOCATIONS, DETERMINERS & UNIT KNOWLEDGE',
                'solution' => 'Rakesh was six years old when he bought the bunch of cherries and planted a seed.',
                'options' => [
                    ['Six', true],
                    ['Twelve', false],
                    ['Sixteen', false],
                    ['Four', false],
                ],
            ],
            [
                'name' => 'Why did Rakesh\'s cherry tree have new shoots again even after being cut in half by a grass-cutter\'s scythe?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COLLOCATIONS, DETERMINERS & UNIT KNOWLEDGE',
                'solution' => 'Grandfather explained that cherry trees are tough and resilient, so it sent out new shoots.',
                'options' => [
                    ['Because cherry trees are tough and resilient', true],
                    ['Because it was made of plastic', false],
                    ['Because Rakesh glued the branch back on', false],
                    ['Because a magic brush painted new leaves', false],
                ],
            ],
            [
                'name' => 'In "Harvest Hymn", who are the nature/divine figures praised across the stanzas?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COLLOCATIONS, DETERMINERS & UNIT KNOWLEDGE',
                'solution' => 'Sarojini Naidu\'s "Harvest Hymn" praises Surya, Varuna, Prithvi, and Brahma/Om.',
                'options' => [
                    ['Surya, Varuna, Prithvi, and Brahma/Om', true],
                    ['Only winter winds', false],
                    ['Kings and queens of old forts', false],
                    ['Railways and mountain tunnels', false],
                ],
            ],
            [
                'name' => 'What does "fallowing" mean in farming?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COLLOCATIONS, DETERMINERS & UNIT KNOWLEDGE',
                'solution' => 'Fallowing means leaving farmland unplanted for a season so the soil can recover nutrients and moisture.',
                'options' => [
                    ['Leaving land without sowing for a period to recover nutrients and moisture', true],
                    ['Cutting down all trees around a village', false],
                    ['Flooding fields with salt water', false],
                    ['Harvesting crops before they ripen', false],
                ],
            ],
            [
                'name' => 'In "Waiting for the Rain", what did the old woman advise Velu about his land?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COLLOCATIONS, DETERMINERS & UNIT KNOWLEDGE',
                'solution' => 'She advised Velu to let the earth rest just like people do when they work hard.',
                'options' => [
                    ['To let the earth rest just like people do', true],
                    ['To sell the land immediately', false],
                    ['To cover the fields with concrete tiles', false],
                    ['To stop planting crops forever', false],
                ],
            ],
            [
                'name' => 'Which bird and insects are mentioned near the cherry tree in Ruskin Bond\'s story?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COLLOCATIONS, DETERMINERS & UNIT KNOWLEDGE',
                'solution' => 'The story mentions a praying-mantis, a hairy caterpillar, bulbuls, scarlet minivets, and a nightjar.',
                'options' => [
                    ['Praying-mantis, hairy caterpillar, bulbuls, scarlet minivets, and nightjar', true],
                    ['Penguins, polar bears, and camels', false],
                    ['Sharks, octopuses, and dolphins', false],
                    ['Ostriches and peacocks only', false],
                ],
            ],
            [
                'name' => 'What does "forlorn" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COLLOCATIONS, DETERMINERS & UNIT KNOWLEDGE',
                'solution' => '"Forlorn" means pitifully sad, lonely, and neglected.',
                'options' => [
                    ['Sad and neglected', true],
                    ['Lively and crowded', false],
                    ['Bright and festive', false],
                    ['Fast and noisy', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'Slogan Writing: Which option presents two catchy slogans thanking farmers or encouraging tree plantation and water conservation?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Slogans, Magazine Article, Formal Letter, Vocabulary, Tenses & Nature)',
                'solution' => 'Effective slogans are short, rhythmic, memorable, and highlight gratitude for farmers or caring for trees and water.',
                'options' => [
                    ['"Plant a Tree Today, Breathe Easy Every Day!" and "Save Every Drop, Keep Our Harvests on Top!"', true],
                    ['"Trees are tall plants with wooden trunks and green leaves."', false],
                    ['"Dear Sir, Please repair the street lamp."', false],
                    ['"Monday, Tuesday, Wednesday, Thursday."', false],
                ],
            ],
            [
                'name' => 'Magazine Article: Which option shows the proper structure of a school magazine article on "Trees—Our Lifeline"?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Slogans, Magazine Article, Formal Letter, Vocabulary, Tenses & Nature)',
                'solution' => 'A magazine article includes a clear title, byline, introduction of benefits, challenges, and a strong concluding call to action.',
                'options' => [
                    ['Trees—Our Lifeline | By Meera, Grade 8 — Trees give oxygen, shade, and hold soil. Deforestation threatens rain, so planting saplings secures our future.', true],
                    ['Dear Diary, I watered my plant at 7 AM.', false],
                    ['Hey friend, come see my garden!', false],
                    ['Oxygen, shade, soil, rain.', false],
                ],
            ],
            [
                'name' => 'Formal Letter: Which option is a polite formal letter to a Municipal Councillor requesting a rainwater harvesting unit or tree-care drive?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Slogans, Magazine Article, Formal Letter, Vocabulary, Tenses & Nature)',
                'solution' => 'A formal letter states the issue, explains its impact on the ward, offers practical suggestions, and closes politely.',
                'options' => [
                    ['Respected Councillor, Our ward faces dry summers. Installing rainwater harvesting pits and fencing young saplings will restore groundwater. Yours sincerely, Arjun.', true],
                    ['Hey Councillor, Fix the water problem right now or else!', false],
                    ['Dear Grandma, Thank you for the cherry seed.', false],
                    ['Water, trees, rain, soil.', false],
                ],
            ],
            [
                'name' => 'Archaic Words & Synonyms: Which option uses vocabulary words (radiance, munificent, cherished, succour) accurately in context?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Slogans, Magazine Article, Formal Letter, Vocabulary, Tenses & Nature)',
                'solution' => '"Radiance" (glow), "munificent" (generous), and "succour" (help) are all used accurately.',
                'options' => [
                    ['The morning sun\'s radiance warmed the orchard. A munificent neighbour offered succour to farmers during the dry spell.', true],
                    ['The dark radiance broke the munificent stone into succour.', false],
                    ['She cherished her grumpy and forlorn homework loudly.', false],
                    ['Fallowing means eating cherries at noon.', false],
                ],
            ],
            [
                'name' => 'Tenses in Context: Which option shows Simple Past, Past Progressive, and Past Perfect in a short gardening/weather sequence?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Slogans, Magazine Article, Formal Letter, Vocabulary, Tenses & Nature)',
                'solution' => '"Had planted" (Past Perfect), "was watering" (Past Progressive), and "arrived" (Simple Past) are all used correctly.',
                'options' => [
                    ['Nikhil had planted the sapling in spring. While he was watering it one morning, the first monsoon shower arrived.', true],
                    ['Nikhil planting the sapling yesterday and it will rain.', false],
                    ['While he watered it, he had arrived tomorrow.', false],
                    ['The farmer plough the field every yesterday.', false],
                ],
            ],
            [
                'name' => 'Homophones & Collocations: Which option uses homophones and natural adjective-noun collocations accurately?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Slogans, Magazine Article, Formal Letter, Vocabulary, Tenses & Nature)',
                'solution' => '"Whether", "weather", "peace", and "favourable weather" / "fragrant rain" are used accurately.',
                'options' => [
                    ['We wondered whether favourable weather would arrive soon. The fragrant rain brought peace to the whole village.', true],
                    ['We wondered weather favourable whether would arrive.', false],
                    ['Give me a peace of chalk to draw a plane line.', false],
                    ['Her wrinkled clouds floated above the heavy melody.', false],
                ],
            ],
            [
                'name' => 'Determiners & Articles: Which option uses determiners (each, every, neither, some, any) accurately before nouns?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Slogans, Magazine Article, Formal Letter, Vocabulary, Tenses & Nature)',
                'solution' => '"Each sapling", "any rain", and "some water" follow standard determiner agreement rules.',
                'options' => [
                    ['Each sapling needs care. There wasn\'t any rain for weeks, so we poured some water around the roots.', true],
                    ['Each saplings need care. There wasn\'t some rain for weeks.', false],
                    ['Neither farmers were worried about any clouds.', false],
                    ['Every trees grows fast in an courtyard.', false],
                ],
            ],
            [
                'name' => 'Caring for Nature: Which option best explains what Rakesh\'s cherry tree and Velu\'s story teach us about patience and respect for nature?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Slogans, Magazine Article, Formal Letter, Vocabulary, Tenses & Nature)',
                'solution' => 'Both stories teach that nature recovers and flourishes when we care for it patiently and allow the earth time to rest.',
                'options' => [
                    ['Both stories teach us that growth takes time and care—protecting young plants and letting soil rest shows true respect for nature\'s rhythm.', true],
                    ['Trees grow overnight without water, soil, or sunlight.', false],
                    ['Farmers should never let their fields rest between harvests.', false],
                    ['Nature recovers best when people trample saplings.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Environment, Assessment',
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
