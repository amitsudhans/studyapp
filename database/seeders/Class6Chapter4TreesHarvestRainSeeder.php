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

class Class6Chapter4TreesHarvestRainSeeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("Trees, Harvest & Rain, Assessment") under CBSE/NCERT -> Class 6 -> English -> Chapter 4: Trees, Harvest & Rain.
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
                'name' => 'Chapter 4: Trees, Harvest & Rain',
                'subject_id' => $subject->id,
                'standard_id' => $standard->id,
            ],
            ['syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (Questions 1–6)\n"
            .'In a quiet hillside orchard, young Dev planted a sapling in soft, moist earth near a stone wall. '
            .'During summer heat and chilly winter winds, he watered it carefully without flooding the roots, and after two years small white blossoms appeared before a sudden hailstorm knocked several petals down. '
            .'Yet fresh green shoots soon pushed out along the branch, and by the fourth year birds gathered in its shade whenever afternoon clouds rolled across the valley.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'For nearly three months, the village pond shrank to a cracked basin and farmers watched cloudless skies with growing worry. '
            .'While some villagers wondered aloud about fortunes and omens, older farmers checked soil moisture and talked about saving water. '
            .'One evening a cool breeze blew in, dark clouds gathered overhead, and gentle rain drummed on parched rooftops, lifting the heavy gloom across the fields.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'Where did Dev plant the sapling?',
                'description' => $passage1,
                'solution' => 'Dev planted the sapling in soft, moist earth near a stone wall in a quiet hillside orchard.',
                'options' => [
                    ['In soft, moist earth near a stone wall in a hillside orchard', true],
                    ['Inside a dark wooden cupboard at school', false],
                    ['On a busy concrete road in town', false],
                    ['In the middle of a salty sea', false],
                ],
            ],
            [
                'name' => 'How did Dev care for the young plant during changing weather?',
                'description' => $passage1,
                'solution' => 'During summer heat and chilly winter winds, he watered it carefully without flooding the roots.',
                'options' => [
                    ['He watered it carefully without flooding the roots', true],
                    ['He pulled the sapling out every winter', false],
                    ['He covered it with plastic bags all summer', false],
                    ['He left it unwatered for two whole years', false],
                ],
            ],
            [
                'name' => 'What happened after two years when small white blossoms appeared?',
                'description' => $passage1,
                'solution' => 'After small white blossoms appeared, a sudden hailstorm knocked several petals down.',
                'options' => [
                    ['A sudden hailstorm knocked several petals down', true],
                    ['The blossoms turned into gold coins overnight', false],
                    ['Squirrels ate all the bark in one hour', false],
                    ['Dev cut down the branches immediately', false],
                ],
            ],
            [
                'name' => 'How did the plant respond after the hailstorm, and what happened by the fourth year?',
                'description' => $passage1,
                'solution' => 'Fresh green shoots soon pushed out along the branch, and by the fourth year birds gathered in its shade.',
                'options' => [
                    ['Fresh green shoots pushed out, and by the fourth year birds gathered in its shade', true],
                    ['The plant dried up completely and never grew leaves again', false],
                    ['It shrank back into a tiny seed under the wall', false],
                    ['Only spiders lived on bare twigs with no shade', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Fresh green _______ soon pushed out along the branch.',
                'description' => $passage1,
                'solution' => 'The passage states: "Fresh green shoots soon pushed out along the branch".',
                'options' => [
                    ['shoots', true],
                    ['stones', false],
                    ['clouds', false],
                    ['petals', false],
                ],
            ],
            [
                'name' => 'True or False: The sapling stopped growing permanently after the hailstorm.',
                'description' => $passage1,
                'solution' => 'False. Fresh green shoots soon pushed out along the branch, and birds later gathered in its shade.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'Why were the farmers worried during the three-month dry spell?',
                'description' => $passage2,
                'solution' => 'The village pond shrank to a cracked basin and skies remained cloudless for nearly three months.',
                'options' => [
                    ['Because the village pond shrank to a cracked basin and skies stayed cloudless', true],
                    ['Because heavy snow buried their tractors', false],
                    ['Because floods washed away all rooftops', false],
                    ['Because birds ate every seed in the market', false],
                ],
            ],
            [
                'name' => 'What did older farmers focus on while some villagers spoke of fortunes and omens?',
                'description' => $passage2,
                'solution' => 'Older farmers checked soil moisture and talked about saving water.',
                'options' => [
                    ['Checking soil moisture and talking about saving water', true],
                    ['Counting falling stars after midnight', false],
                    ['Buying umbrellas in the city', false],
                    ['Closing down the village pond forever', false],
                ],
            ],
            [
                'name' => 'What signs appeared one evening before the rain began?',
                'description' => $passage2,
                'solution' => 'A cool breeze blew in and dark clouds gathered overhead.',
                'options' => [
                    ['A cool breeze blew in and dark clouds gathered overhead', true],
                    ['A bright rainbow appeared at noon', false],
                    ['Snowflakes covered the rooftops', false],
                    ['A hot desert wind dried the leaves', false],
                ],
            ],
            [
                'name' => 'How did the rain change the mood across the fields?',
                'description' => $passage2,
                'solution' => 'Gentle rain drummed on parched rooftops, lifting the heavy gloom across the fields.',
                'options' => [
                    ['It lifted the heavy gloom across the fields', true],
                    ['It made the villagers more worried than before', false],
                    ['It turned the fields into frozen ice', false],
                    ['It frightened everyone indoors for a month', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: Why did the village pond shrink to a cracked basin?',
                'description' => $passage2,
                'solution' => 'Because of a long three-month dry spell with no rain.',
                'options' => [
                    ['Because of a long dry spell with no rain', true],
                    ['Because villagers dug stones out of the middle', false],
                    ['Because winter snow buried the entire valley', false],
                    ['Because frogs drank all the water in one night', false],
                ],
            ],
            [
                'name' => 'True or False: The rain arrived in the middle of a bright, cloudless noon.',
                'description' => $passage2,
                'solution' => 'False. It arrived one evening after a cool breeze blew in and dark clouds gathered overhead.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section B — Vocabulary: Synonyms, Antonyms, Taste Words & Homophones (Q13-Q20)
            [
                'name' => 'Identify the odd word out: stared, peered, pecked, gazed',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Synonyms, Antonyms, Taste Words & Homophones',
                'solution' => '"pecked" (striking with a beak) does not belong; stared, peered, and gazed all mean looking intently.',
                'options' => [
                    ['pecked', true],
                    ['stared', false],
                    ['peered', false],
                    ['gazed', false],
                ],
            ],
            [
                'name' => 'Identify the odd word out: tender, delicate, soft, smooth',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Odd One Out',
                'solution' => '"smooth" refers to an even, flat surface, whereas tender, delicate, and soft describe gentle/easily bruised texture.',
                'options' => [
                    ['smooth', true],
                    ['tender', false],
                    ['delicate', false],
                    ['soft', false],
                ],
            ],
            [
                'name' => 'Choose a suitable antonym for "sturdy":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Antonyms',
                'solution' => '"fragile" (easily broken or weak) is the antonym of "sturdy".',
                'options' => [
                    ['fragile', true],
                    ['strong', false],
                    ['firm', false],
                    ['steady', false],
                ],
            ],
            [
                'name' => 'Choose a suitable antonym for "warmth":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Antonyms',
                'solution' => '"coldness" is the antonym of "warmth".',
                'options' => [
                    ['coldness', true],
                    ['heat', false],
                    ['sunshine', false],
                    ['glow', false],
                ],
            ],
            [
                'name' => 'Choose the right taste word for lemon or tamarind:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Taste Words',
                'solution' => 'Lemon and tamarind have a "sour" (tangy) taste.',
                'options' => [
                    ['sour', true],
                    ['sweet', false],
                    ['salty', false],
                    ['bitter', false],
                ],
            ],
            [
                'name' => 'Choose the right taste word for jaggery:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Taste Words',
                'solution' => 'Jaggery has a "sweet" taste.',
                'options' => [
                    ['sweet', true],
                    ['sour', false],
                    ['bitter', false],
                    ['spicy', false],
                ],
            ],
            [
                'name' => 'Choose the correct homophone: The farmer wondered _______ (weather / whether) clouds would form today.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Homophones',
                'solution' => '"whether" introduces an indirect question/possibility ("wondered whether...").',
                'options' => [
                    ['whether', true],
                    ['weather', false],
                ],
            ],
            [
                'name' => 'Choose the correct homophone: He broke a small _______ (piece / peace) of bread at noon.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Homophones',
                'solution' => '"piece" means a part or portion of something.',
                'options' => [
                    ['piece', true],
                    ['peace', false],
                ],
            ],

            // Section B — Tenses & Determiners (Q21-Q28)
            [
                'name' => 'Choose the right past verb form: By the time the guests arrived, the sun _______ (set / had set).',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Tenses & Determiners',
                'solution' => 'An action completed before another past event ("arrived") uses Past Perfect -> "had set".',
                'options' => [
                    ['had set', true],
                    ['set', false],
                    ['is setting', false],
                    ['sets', false],
                ],
            ],
            [
                'name' => 'Choose the right past verb form: While Dev _______ (watered / was watering) the sapling, a sparrow landed nearby.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Tenses',
                'solution' => 'An ongoing past action interrupted by another event uses Past Progressive -> "was watering".',
                'options' => [
                    ['was watering', true],
                    ['watered', false],
                    ['waters', false],
                    ['is water', false],
                ],
            ],
            [
                'name' => 'Choose the right present verb form: Each season, the farmer _______ (rotates / rotating) crops to protect soil fertility.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Tenses',
                'solution' => 'A regular habit with singular subject "the farmer" uses Simple Present -> "rotates".',
                'options' => [
                    ['rotates', true],
                    ['rotating', false],
                    ['had rotate', false],
                    ['were rotating', false],
                ],
            ],
            [
                'name' => 'Choose the right present verb form: So far, she _______ (has planted / planting) twenty saplings along the lane.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Tenses',
                'solution' => '"So far" with singular subject "she" takes Present Perfect -> "has planted".',
                'options' => [
                    ['has planted', true],
                    ['planting', false],
                    ['have planted', false],
                    ['are planting', false],
                ],
            ],
            [
                'name' => 'Choose the correct determiner: There is _______ (a little / a few) water left in the earthen pot.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Determiners',
                'solution' => '"water" is an uncountable noun, so we use "a little".',
                'options' => [
                    ['a little', true],
                    ['a few', false],
                    ['many', false],
                    ['several', false],
                ],
            ],
            [
                'name' => 'Choose the correct determiner: _______ (Each / Every) student in the eco-club brought a sapling.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Determiners',
                'solution' => 'Both "Each" and "Every" fit, with "Each" highlighting every individual member of the eco-club clearly.',
                'options' => [
                    ['Each', true],
                    ['Several', false],
                    ['Much', false],
                    ['Little', false],
                ],
            ],
            [
                'name' => 'Choose the correct determiner: He did not have _______ (some / any) spare seeds left in the pouch.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Determiners',
                'solution' => 'In negative sentences ("did not have"), we use "any".',
                'options' => [
                    ['any', true],
                    ['some', false],
                    ['much', false],
                    ['every', false],
                ],
            ],
            [
                'name' => 'Choose the correct determiner: _______ (Neither / Either) of the two paths leads to the orchard.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Determiners',
                'solution' => 'With singular verb "leads", "Either" ("Either of the two paths leads...") means one or the other works.',
                'options' => [
                    ['Either', true],
                    ['Many', false],
                    ['Several', false],
                    ['Few', false],
                ],
            ],

            // Section B — Punctuation, Capitalisation, Poetic Devices & Syllables (Q29-Q36)
            [
                'name' => 'Punctuate and capitalise correctly: "rakesh said i will plant this seed near the garden wall"',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Punctuation, Capitalisation, Poetic Devices & Syllables',
                'solution' => 'Use capital letters, a comma after "said", quotation marks around the spoken words, and a full stop inside the closing quote.',
                'options' => [
                    ['Rakesh said, "I will plant this seed near the garden wall."', true],
                    ['rakesh said "i will plant this seed near the garden wall"', false],
                    ['Rakesh said "I will plant this seed near the garden wall?"', false],
                    ['Rakesh Said, i will plant this seed near the garden wall.', false],
                ],
            ],
            [
                'name' => 'Punctuate and capitalise correctly: "on sunday we visited the botanical garden in bengaluru"',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Punctuation & Capitalisation',
                'solution' => 'Capitalize "On", "Sunday", and "Bengaluru", add a comma after "Sunday", and end with a full stop.',
                'options' => [
                    ['On Sunday, we visited the botanical garden in Bengaluru.', true],
                    ['on sunday we visited the botanical garden in bengaluru.', false],
                    ['On sunday, we visited the Botanical Garden in bengaluru?', false],
                    ['On Sunday We Visited The Botanical Garden In Bengaluru,', false],
                ],
            ],
            [
                'name' => 'Which punctuation mark joins two closely related independent clauses without a coordinating conjunction?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Punctuation',
                'solution' => 'A semicolon (;) joins two closely related independent clauses without a coordinating conjunction.',
                'options' => [
                    ['Semicolon (;)', true],
                    ['Question mark (?)', false],
                    ['Exclamation mark (!)', false],
                    ['Apostrophe (\')', false],
                ],
            ],
            [
                'name' => 'Which poetic device gives human qualities to non-human things like the wind or earth?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Poetic Devices',
                'solution' => 'Personification gives human traits or actions to non-human things.',
                'options' => [
                    ['Personification', true],
                    ['Simile', false],
                    ['Alliteration', false],
                    ['Acrostic', false],
                ],
            ],
            [
                'name' => 'In "The gold of our fields and the gold of our fruit," what does "gold" symbolize?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Poetic Devices',
                'solution' => '"gold" symbolizes a rich, valuable harvest of crops and fruit.',
                'options' => [
                    ['Valuable harvest', true],
                    ['Yellow paint', false],
                    ['Broken glass', false],
                    ['Dry desert sand', false],
                ],
            ],
            [
                'name' => 'Which word has a silent letter: climb / garden?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Pronunciation & Silent Letters',
                'solution' => '"climb" has a silent "b" at the end.',
                'options' => [
                    ['climb', true],
                    ['garden', false],
                ],
            ],
            [
                'name' => 'Count the number of syllables in "mountain":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Syllables',
                'solution' => '"moun-tain" has 2 syllables.',
                'options' => [
                    ['2', true],
                    ['4', false],
                    ['1', false],
                    ['5', false],
                ],
            ],
            [
                'name' => 'Count the number of syllables in "Himalayan":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Syllables',
                'solution' => '"Hi-ma-la-yan" has 4 syllables.',
                'options' => [
                    ['4', true],
                    ['3', false],
                    ['2', false],
                    ['6', false],
                ],
            ],

            // Section B — More Vocabulary, Tenses & Environment/Farming Checks (Q37-Q42)
            [
                'name' => 'Identify the odd word out: plodded, galloped, scrambled, trudged',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary, Tenses & Farming Checks',
                'solution' => '"galloped" describes fast running on four legs (like a horse), whereas plodded, scrambled, and trudged describe slower/effortful human walking/climbing.',
                'options' => [
                    ['galloped', true],
                    ['plodded', false],
                    ['scrambled', false],
                    ['trudged', false],
                ],
            ],
            [
                'name' => 'Choose the correct homophone: Dry soil covered the _______ (plain / plane) field.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Homophones',
                'solution' => '"plain" means flat, open, or simple.',
                'options' => [
                    ['plain', true],
                    ['plane', false],
                ],
            ],
            [
                'name' => 'Choose the right present verb form: Right now, the children _______ (are preparing / prepare) a chart on millets.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Tenses',
                'solution' => '"Right now" indicates an ongoing action -> "are preparing".',
                'options' => [
                    ['are preparing', true],
                    ['prepare', false],
                    ['prepared', false],
                    ['is preparing', false],
                ],
            ],
            [
                'name' => 'Choose the correct determiner: _______ (Several / Much) birds gathered on the banyan branch.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Determiners',
                'solution' => '"birds" is a countable plural noun, so we use "Several" (not "Much").',
                'options' => [
                    ['Several', true],
                    ['Much', false],
                    ['Little', false],
                    ['Every', false],
                ],
            ],
            [
                'name' => 'Which millet is known as "bajra" in Hindi and has high drought tolerance?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Environment & Farming Checks',
                'solution' => 'Pearl millet is known as "bajra" in Hindi and grows well even in dry conditions.',
                'options' => [
                    ['Pearl millet', true],
                    ['Rice', false],
                    ['Barley', false],
                    ['Oats', false],
                ],
            ],
            [
                'name' => 'What does "fallowing" mean in farming?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Environment & Farming Checks',
                'solution' => '"fallowing" means leaving farmland unplanted for a season/period so the soil can rest and recover nutrients.',
                'options' => [
                    ['Leaving land unplanted for a period to rest and recover nutrients', true],
                    ['Harvesting twice in one day', false],
                    ['Flooding fields with salt water', false],
                    ['Cutting down every orchard tree', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'Reflecting on Growth: Which short paragraph describes how it feels to watch a tiny seed or sapling grow over time despite bad weather?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Questions 43–50)',
                'solution' => 'It captures patience, care through tough weather, and joy seeing fresh green shoots grow.',
                'options' => [
                    ['Watching a tiny sapling grow teaches patience and hope. Even when summer heat or sudden hail bends its leaves, steady watering helps fresh green shoots appear. Seeing its first blossoms or shade after months of care brings quiet pride.', true],
                    ['Sapling hail shade shoot.', false],
                    ['Seeds grow overnight into tall concrete towers.', false],
                    ['Bad weather always destroys every tree permanently.', false],
                ],
            ],
            [
                'name' => 'Cause & Effect in Nature: Which three short sentences clearly show a cause-and-effect pair related to trees, rain, or crops?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Cause & Effect in Nature',
                'solution' => 'Each sentence clearly links a natural cause with its effect on trees, rain, or crops.',
                'options' => [
                    ['1. Because dark clouds brought steady rain, the dry soil became moist for sowing. 2. Tree roots hold soil firmly, so heavy rain does not wash fields away. 3. When farmers rotate crops, soil fertility stays healthy.', true],
                    ['1. Rain cloud soil. 2. Tree root field. 3. Crop farmer.', false],
                    ['1. Trees cause dry deserts immediately. 2. Rain stops plants from growing.', false],
                    ['1. Pencils grow on mango trees because tables are brown.', false],
                ],
            ],
            [
                'name' => "A Farmer's Hope for Rain: Which four-sentence response best describes a farmer looking at dry soil and hoping for timely rain?",
                'description' => "SECTION C – CREATIVE & FUNCTIONAL WRITING: A Farmer's Hope for Rain",
                'solution' => 'It uses four clear sentences conveying the parched fields, patience, and hopeful longing for rain.',
                'options' => [
                    ['Standing beside his parched field, the farmer gazed at the clear sky. Deep cracks in the dry soil showed how badly the crops needed water. When a cool breeze blew, his heart filled with hope. Timely rain would bring life to every seed.', true],
                    ['Field sky soil seed.', false],
                    ['The farmer hoped for a hailstorm to crush all crops.', false],
                    ['Dry soil grows faster without water or rain.', false],
                ],
            ],
            [
                'name' => 'Magazine Article on Saving Trees: Which short magazine article (title, byline, and body) best explains why protecting trees matters for clean air and wildlife?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Magazine Article',
                'solution' => 'It includes a clear title, byline, and two concise points linking trees to clean air and wildlife habitats.',
                'options' => [
                    ['Title: Save Trees | By: Class 6 Eco-Club. Trees are our green lungs, absorbing carbon dioxide and giving clean oxygen. Their branches shelter birds and squirrels. Planting saplings keeps Earth healthy.', true],
                    ['Title: Trees. By: Someone. Trees have bark.', false],
                    ['Cutting all forests creates cleaner air for birds.', false],
                    ['Article title leaf bird.', false],
                ],
            ],
            [
                'name' => 'Thank-You Slogan for Farmers: Which pair gives two short, catchy slogans thanking farmers for growing our food?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Thank-You Slogans',
                'solution' => 'Both slogans are short, rhythmic, and express gratitude for farmers’ hard work.',
                'options' => [
                    ['1. "Hands in the soil, food on our plate—Thank you, Farmers!" 2. "Every grain tells a story of care—Salute our Farmers!"', true],
                    ['1. "Food comes from empty cupboards!" 2. "Waste every meal!"', false],
                    ['Farmer soil plate grain.', false],
                    ['No one needs farms or crops to eat.', false],
                ],
            ],
            [
                'name' => 'Formal Letter on Water Conservation: Which concise formal letter to a Municipal Councillor properly requests rainwater harvesting or better summer water supply?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Formal Letter',
                'solution' => 'It follows formal letter format (salutation, clear request, courteous closing) addressing summer water conservation.',
                'options' => [
                    ['To The Municipal Councillor, Subject: Rainwater Harvesting in Our Locality. Respected Sir/Madam, Summer heat has lowered our water supply. We kindly request community rainwater harvesting pits to save monsoon water. Yours sincerely, Residents.', true],
                    ['Hey friend, send water tanks now! Bye!', false],
                    ['Councillor water summer pit.', false],
                    ['Please shut off all drinking water pipes permanently.', false],
                ],
            ],
            [
                'name' => 'Describing a Harvest or Nature Scene: Which four-sentence response captures sights, sounds, or feelings during a harvest or the first rain?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Describing a Harvest or Nature Scene',
                'solution' => 'It uses vivid sensory details (cool breeze, patter of drops, earthy scent, joyful smiles) in four clear sentences.',
                'options' => [
                    ['A cool breeze swept the yard as grey clouds hid the sun. Soon, raindrops drummed softly on roofs and thirsty leaves. A fresh, earthy scent rose from the damp ground. Smiling neighbours welcomed the first rain!', true],
                    ['Breeze cloud drop ground.', false],
                    ['The first rain tasted like dry chalk and iron.', false],
                    ['Nothing changes outdoors when rain begins.', false],
                ],
            ],
            [
                'name' => 'Nature & Gratitude Lines: Which three-sentence response explains why gratitude toward nature and farmers helps build a caring community?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Nature & Gratitude',
                'solution' => 'It connects gratitude toward nature and farmers with avoiding food waste, saving water, and caring for others.',
                'options' => [
                    ['Gratitude toward nature reminds us to protect trees, soil, and clean water every day. Thanking farmers for their hard work encourages us never to waste food on our plates. When people respect both nature and growers, the whole community becomes kinder.', true],
                    ['Nature tree food farmer.', false],
                    ['Wasting food and water shows gratitude to farmers.', false],
                    ['Communities grow stronger when nobody says thank you.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Trees, Harvest & Rain, Assessment',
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
