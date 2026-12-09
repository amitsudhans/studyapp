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

class Class4Chapter12MaheshwarSeeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("Maheshwar, Assessment") under CBSE/NCERT -> Class 4 -> English -> Chapter 12: Maheshwar.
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
            [
                'name' => 'Chapter 12: Maheshwar',
                'subject_id' => $subject->id,
                'standard_id' => $standard->id,
            ],
            ['syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (Questions 1–6)\n"
            .'One evening, Dev and Tara looked at a photograph of an old stone fortress standing high beside a broad river. '
            .'Their aunt explained that a wise and caring ruler had ordered the fortress built long ago to protect the town and serve its people with wells, schools, and shrines. '
            ."Visitors admire its carved balconies overlooking the water and a tall statue honouring the ruler's memory.";

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'Skilled weavers in the riverside town craft fine cloth using soft cotton and shining silk threads. '
            .'Over time, local artisans blended both fibres to create lightweight garments with neat patterns along the borders and ends. '
            .'Today, shoppers across the country and abroad treasure these woven fabrics for their comfort and traditional beauty.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'What did Dev and Tara see in the photograph?',
                'description' => $passage1,
                'solution' => 'They saw an old stone fortress standing high beside a broad river.',
                'options' => [
                    ['An old stone fortress standing high beside a broad river', true],
                    ['A modern glass skyscraper in a desert', false],
                    ['A wooden fishing boat in a snowy sea', false],
                    ['A crowded train station underground', false],
                ],
            ],
            [
                'name' => 'Why had the ruler ordered the fortress built long ago?',
                'description' => $passage1,
                'solution' => 'The ruler ordered it built to protect the town and serve its people.',
                'options' => [
                    ['To protect the town and serve its people', true],
                    ['To hide golden coins in secret caves', false],
                    ['To stop ships from crossing the ocean', false],
                    ['To store bicycles and plastic toys', false],
                ],
            ],
            [
                'name' => 'What public works did the ruler provide to serve the people?',
                'description' => $passage1,
                'solution' => 'The ruler served the people with wells, schools, and shrines.',
                'options' => [
                    ['Wells, schools, and shrines', true],
                    ['Airports, malls, and cinemas', false],
                    ['Swimming pools and roller coasters', false],
                    ['Factories and railway tracks', false],
                ],
            ],
            [
                'name' => 'What do visitors admire overlooking the water?',
                'description' => $passage1,
                'solution' => 'Visitors admire its carved balconies overlooking the water.',
                'options' => [
                    ['Its carved balconies', true],
                    ['Iron railway bridges', false],
                    ['Plastic tents on the sand', false],
                    ['Tall brick chimneys', false],
                ],
            ],
            [
                'name' => "Fill in the blank: A tall statue stands honouring the ruler's _______.",
                'description' => $passage1,
                'solution' => "The passage states: \"a tall statue honouring the ruler's memory.\"",
                'options' => [
                    ['memory', true],
                    ['bicycle', false],
                    ['garden', false],
                    ['umbrella', false],
                ],
            ],
            [
                'name' => 'True or False: The fortress was built underwater with zero care for the people.',
                'description' => $passage1,
                'solution' => 'False. It stands high beside a broad river and was built by a wise, caring ruler.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'What threads do skilled weavers use to craft fine cloth?',
                'description' => $passage2,
                'solution' => 'Skilled weavers use soft cotton and shining silk threads.',
                'options' => [
                    ['Soft cotton and shining silk threads', true],
                    ['Thick iron wires and rubber bands', false],
                    ['Dry grass and tree bark', false],
                    ['Paper strips and plastic strings', false],
                ],
            ],
            [
                'name' => 'What did local artisans blend to create lightweight garments?',
                'description' => $passage2,
                'solution' => 'Local artisans blended both cotton and silk fibres.',
                'options' => [
                    ['Both cotton and silk fibres', true],
                    ['Stone and wet clay', false],
                    ['Wood and glass pieces', false],
                    ['Sand and river pebbles', false],
                ],
            ],
            [
                'name' => 'Where are the neat patterns found on the garments?',
                'description' => $passage2,
                'solution' => 'The neat patterns are found along the borders and ends.',
                'options' => [
                    ['Along the borders and ends', true],
                    ['Inside wooden boxes', false],
                    ['Underneath heavy stones', false],
                    ['Only on cardboard tags', false],
                ],
            ],
            [
                'name' => 'Where do shoppers buy these woven fabrics today?',
                'description' => $passage2,
                'solution' => 'Shoppers across the country and abroad treasure and buy these woven fabrics.',
                'options' => [
                    ['Across the country and abroad', true],
                    ['Only in one tiny cave', false],
                    ['At an empty bus stand', false],
                    ['Inside a railway tunnel', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: Why do people treasure these woven fabrics?',
                'description' => $passage2,
                'solution' => 'People treasure them for their comfort and traditional beauty.',
                'options' => [
                    ['For their comfort and traditional beauty', true],
                    ['Because they are made of heavy iron', false],
                    ['Because they tear easily in the wind', false],
                    ['Because they cannot be worn anywhere', false],
                ],
            ],
            [
                'name' => 'True or False: Artisans never used silk or cotton threads in the town.',
                'description' => $passage2,
                'solution' => 'False. Skilled weavers used soft cotton and shining silk threads.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section B — Articles (Q13-Q20)
            [
                'name' => 'Fill in the blank (a / an / the): Once upon _______ time, a clever monkey lived in a tree.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Articles (a / an / the)',
                'solution' => '"a" is used in the phrase "Once upon a time" before the consonant sound of "time".',
                'options' => [
                    ['a', true],
                    ['an', false],
                    ['the', false],
                ],
            ],
            [
                'name' => 'Fill in the blank (a / an / the): One day, _______ old man walked past the garden.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Articles (a / an / the)',
                'solution' => '"an" is used before "old", which begins with a vowel sound.',
                'options' => [
                    ['an', true],
                    ['a', false],
                    ['the', false],
                ],
            ],
            [
                'name' => 'Fill in the blank (a / an / the): Inside the bag, the monkey found _______ apple and a pear.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Articles (a / an / the)',
                'solution' => '"an" is used before "apple", which begins with a vowel sound.',
                'options' => [
                    ['an', true],
                    ['a', false],
                    ['the', false],
                ],
            ],
            [
                'name' => 'Fill in the blank (a / an / the): _______ monkey gave the pear to an elephant.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Articles (a / an / the)',
                'solution' => '"The" is used because we are referring to the specific monkey already mentioned.',
                'options' => [
                    ['The', true],
                    ['A', false],
                    ['An', false],
                ],
            ],
            [
                'name' => 'Fill in the blank (a / an / the): The monkey gave a carrot to _______ bear.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Articles (a / an / the)',
                'solution' => '"a" is used before "bear" (consonant sound, mentioned for the first time).',
                'options' => [
                    ['a', true],
                    ['an', false],
                    ['the', false],
                ],
            ],
            [
                'name' => 'Fill in the blank (a / an / the): It kept _______ olive inside a small box.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Articles (a / an / the)',
                'solution' => '"an" is used before "olive", which begins with a vowel sound.',
                'options' => [
                    ['an', true],
                    ['a', false],
                    ['the', false],
                ],
            ],
            [
                'name' => 'Fill in the blank (a / an / the): While the monkey slept, _______ dog took the apple.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Articles (a / an / the)',
                'solution' => '"a" is used before "dog" (consonant sound, introduced here for the first time).',
                'options' => [
                    ['a', true],
                    ['an', false],
                    ['the', false],
                ],
            ],
            [
                'name' => 'Fill in the blank (a / an / the): _______ old fort stood proudly on the hill.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Articles (a / an / the)',
                'solution' => '"An" is used before "old fort" because "old" starts with a vowel sound.',
                'options' => [
                    ['An', true],
                    ['A', false],
                    ['The', false],
                ],
            ],

            // Section B — Silent 'g' Words & Similar-Meaning / Odd-One-Out Words (Q21-Q30)
            [
                'name' => 'Does "design" have a silent "g"?',
                'description' => "SECTION B – GRAMMAR & VOCABULARY: Silent 'g' Words",
                'solution' => 'Yes. In "design", the letter "g" is silent (pronounced /dɪˈzaɪn/).',
                'options' => [
                    ['Yes', true],
                    ['No', false],
                ],
            ],
            [
                'name' => 'Choose the word with a silent "g" (sign / goat / magnet):',
                'description' => "SECTION B – GRAMMAR & VOCABULARY: Silent 'g' Words",
                'solution' => '"sign" has a silent "g", whereas "g" is sounded in "goat" and "magnet".',
                'options' => [
                    ['sign', true],
                    ['goat', false],
                    ['magnet', false],
                    ['garden', false],
                ],
            ],
            [
                'name' => 'Choose the word with a silent "g" (high / sugar / tiger):',
                'description' => "SECTION B – GRAMMAR & VOCABULARY: Silent 'g' Words",
                'solution' => '"high" has a silent "g" (in "gh"), whereas "g" is sounded in "sugar" and "tiger".',
                'options' => [
                    ['high', true],
                    ['sugar', false],
                    ['tiger', false],
                    ['grape', false],
                ],
            ],
            [
                'name' => 'Choose the word with a silent "g" (light / frog / garden):',
                'description' => "SECTION B – GRAMMAR & VOCABULARY: Silent 'g' Words",
                'solution' => '"light" has a silent "g", whereas "g" is sounded in "frog" and "garden".',
                'options' => [
                    ['light', true],
                    ['frog', false],
                    ['garden', false],
                    ['grass', false],
                ],
            ],
            [
                'name' => 'Choose the word with a silent "g" (night / king / pig):',
                'description' => "SECTION B – GRAMMAR & VOCABULARY: Silent 'g' Words",
                'solution' => '"night" has a silent "g", whereas "g" is sounded in "king" and "pig".',
                'options' => [
                    ['night', true],
                    ['king', false],
                    ['pig', false],
                    ['gift', false],
                ],
            ],
            [
                'name' => 'Find the odd word out (does not fit the group): sad, unhappy, tearful, thrilled',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Odd One Out & Similar Meanings',
                'solution' => '"thrilled" means very happy/excited, while sad, unhappy, and tearful express sorrow.',
                'options' => [
                    ['thrilled', true],
                    ['sad', false],
                    ['unhappy', false],
                    ['tearful', false],
                ],
            ],
            [
                'name' => 'Find the odd word out: talk, discuss, kind, speak',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Odd One Out & Similar Meanings',
                'solution' => '"kind" describes a caring quality, whereas talk, discuss, and speak are all speaking actions.',
                'options' => [
                    ['kind', true],
                    ['talk', false],
                    ['discuss', false],
                    ['speak', false],
                ],
            ],
            [
                'name' => 'Find the odd word out: noisy, quiet, silent, calm',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Odd One Out & Similar Meanings',
                'solution' => '"noisy" means loud, while quiet, silent, and calm all describe peaceful stillness.',
                'options' => [
                    ['noisy', true],
                    ['quiet', false],
                    ['silent', false],
                    ['calm', false],
                ],
            ],
            [
                'name' => 'Find the odd word out: cotton, wooden, silk, woollen',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Odd One Out & Similar Meanings',
                'solution' => '"wooden" comes from tree wood, while cotton, silk, and woollen are fabric/cloth materials.',
                'options' => [
                    ['wooden', true],
                    ['cotton', false],
                    ['silk', false],
                    ['woollen', false],
                ],
            ],
            [
                'name' => 'Choose one word that means almost the same as "happy":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Synonyms',
                'solution' => '"joyful" means full of happiness and is a synonym for "happy".',
                'options' => [
                    ['joyful', true],
                    ['angry', false],
                    ['tearful', false],
                    ['sleepy', false],
                ],
            ],

            // Section B — Vocabulary & Chapter Facts (Q31-Q40)
            [
                'name' => 'What does "majestic" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary & Chapter Facts',
                'solution' => '"majestic" means grand, noble, and impressive.',
                'options' => [
                    ['Grand, noble, and impressive', true],
                    ['Tiny and hidden', false],
                    ['Broken and noisy', false],
                    ['Sour and bitter', false],
                ],
            ],
            [
                'name' => 'What does "unique" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary & Chapter Facts',
                'solution' => '"unique" means one of a kind, special, and unlike others.',
                'options' => [
                    ['One of a kind; special and unlike others', true],
                    ['Very sour and cold', false],
                    ['Common and ordinary', false],
                    ['Dusty and torn', false],
                ],
            ],
            [
                'name' => 'What is a "fort"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary & Chapter Facts',
                'solution' => 'A "fort" is a strong building or structure built for defence.',
                'options' => [
                    ['A strong building or structure built for defence', true],
                    ['A pair of leather shoes', false],
                    ['A small clay teacup', false],
                    ['A wooden school desk', false],
                ],
            ],
            [
                'name' => 'What is a "ruler"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary & Chapter Facts',
                'solution' => 'In history, a "ruler" is a king, queen, or leader who governs a land.',
                'options' => [
                    ['A king, queen, or leader who governs a land', true],
                    ['A frying pan in a kitchen', false],
                    ['A woven cotton basket', false],
                    ['A wild mountain bird', false],
                ],
            ],
            [
                'name' => 'What are "overhanging balconies"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary & Chapter Facts',
                'solution' => '"Overhanging balconies" are balconies that project or stick out above.',
                'options' => [
                    ['Balconies that project or stick out above', true],
                    ['Underground water tunnels', false],
                    ['Floating wooden boats', false],
                    ['Flat sandy playgrounds', false],
                ],
            ],
            [
                'name' => 'Which Indian state is Maheshwar located in?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Chapter Facts',
                'solution' => 'Maheshwar is located in Madhya Pradesh.',
                'options' => [
                    ['Madhya Pradesh', true],
                    ['Punjab', false],
                    ['Kerala', false],
                    ['Assam', false],
                ],
            ],
            [
                'name' => 'Which river flows beside the fort in the lesson?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Chapter Facts',
                'solution' => 'The Narmada River flows beside Maheshwar Fort.',
                'options' => [
                    ['Narmada', true],
                    ['Ganga', false],
                    ['Yamuna', false],
                    ['Godavari', false],
                ],
            ],
            [
                'name' => 'Which royal family is associated with Queen Ahilya Bai in the lesson?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Chapter Facts',
                'solution' => 'Queen Ahilya Bai belonged to the Holkar royal family.',
                'options' => [
                    ['Holkar', true],
                    ['Maurya', false],
                    ['Gupta', false],
                    ['Chola', false],
                ],
            ],
            [
                'name' => 'Name one material used to weave Maheshwari sarees:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Chapter Facts',
                'solution' => 'Maheshwari sarees are woven using cotton and silk.',
                'options' => [
                    ['cotton', true],
                    ['rubber', false],
                    ['plastic', false],
                    ['iron', false],
                ],
            ],
            [
                'name' => 'What is the height mentioned for the statue of Queen Ahilya Bai in the lesson?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Chapter Facts',
                'solution' => 'The lesson mentions a 13-foot statue of Queen Ahilya Bai.',
                'options' => [
                    ['13 feet', true],
                    ['50 feet', false],
                    ['2 feet', false],
                    ['100 feet', false],
                ],
            ],

            // Section B — More Word & Sentence Checks (Q41-Q42)
            [
                'name' => 'Choose a word that means almost the same as "brave":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Word & Sentence Checks',
                'solution' => '"fearless" means without fear and has almost the same meaning as "brave".',
                'options' => [
                    ['fearless', true],
                    ['sleepy', false],
                    ['timid', false],
                    ['careless', false],
                ],
            ],
            [
                'name' => 'Add a full stop (.) or question mark (?) at the end: Would you like to visit a historic fort',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Punctuation',
                'solution' => 'This sentence asks a question ("Would you like..."), so it ends with a question mark (?).',
                'options' => [
                    ['?', true],
                    ['.', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => "Exploring a Fort: Which short paragraph best imagines what you would see and feel as you walk through a fort's balconies and courtyards?",
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Questions 43–50)',
                'solution' => 'A strong Grade 4 paragraph uses 4–5 clear sentences describing sights, sounds, and feelings inside a fort.',
                'options' => [
                    ['Walking through the wide stone courtyard, I would admire tall carved pillars and arched doorways. From the overhanging balconies, I could watch the broad river sparkle below. The cool breeze and quiet halls would make me feel amazed by history.', true],
                    ['Fort balcony Tuesday spoon.', false],
                    ['I closed my eyes and refused to look at anything.', false],
                    ['Balconies are made of paper and ice cream.', false],
                ],
            ],
            [
                'name' => 'Paragraph on Maheshwar Fort: Which short paragraph best shares key facts about the fort, its location, its builder, or its stone craft?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Maheshwar Fort',
                'solution' => 'It accurately states the location (Maheshwar, Madhya Pradesh beside the Narmada), builder (Queen Ahilya Bai Holkar), and carved stone balconies.',
                'options' => [
                    ['Maheshwar Fort stands proudly beside the Narmada River in Madhya Pradesh. It was built under the wise rule of Queen Ahilya Bai Holkar. The fort is famous for its carved stone walls, overhanging balconies, and a 13-foot statue of the queen.', true],
                    ['Maheshwar Fort is in the desert and made of plastic.', false],
                    ['Queen river stone fort.', false],
                    ['Nobody ever built any forts near rivers in India.', false],
                ],
            ],
            [
                'name' => 'A Historical Place Near Me: Which short paragraph best names a historical monument, fort, or old building near your region and one special feature about it?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: A Historical Place Near Me',
                'solution' => 'It names a real monument and highlights a clear architectural or historical feature.',
                'options' => [
                    ['Near my town stands an old stone fort built on a rocky hill centuries ago. Its thick walls and tall watchtowers helped guard the valley below. Visitors still admire its carved stone gates and peaceful courtyard.', true],
                    ['Monument gate hill wall.', false],
                    ['There are no old buildings anywhere in our country.', false],
                    ['Yesterday I bought a new blue pencil box.', false],
                ],
            ],
            [
                'name' => 'People Connected to Heritage: Which short paragraph best describes how local people feel connected to landmarks and traditions in their area?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Heritage Connections',
                'solution' => 'It explains how local families take pride in historic landmarks, festivals, and traditional crafts.',
                'options' => [
                    ['Local people feel proud of the old forts, temples, and river ghats in their town. Families gather there during festivals and share stories from the past. Caring for these landmarks keeps their culture alive for future generations.', true],
                    ['People never care about traditions or landmarks.', false],
                    ['Festival river story town.', false],
                    ['Cars drive fast on the highway.', false],
                ],
            ],
            [
                'name' => 'Handloom & Weavers: Which three-sentence response best describes skilled weavers and why handmade cloth is special?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Handloom & Weavers',
                'solution' => 'It uses three clear sentences to praise weavers’ skill and explain why handmade cloth is special.',
                'options' => [
                    ['Skilled handloom weavers work patiently with cotton and silk threads to create fine cloth. Each saree or garment carries neat traditional patterns woven by hand. Handmade cloth is special because it is comfortable, artistic, and supports local artisans.', true],
                    ['Cloth is grown directly on mango trees.', false],
                    ['Weaver silk cotton pattern.', false],
                    ['Machines never need threads, and weavers do not exist.', false],
                ],
            ],
            [
                'name' => 'A Kind and Wise Ruler: Which three-sentence response best describes the qualities that make a ruler or leader loved by people?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: A Kind and Wise Ruler',
                'solution' => 'It highlights fairness, kindness, and building helpful public works for citizens.',
                'options' => [
                    ['A kind and wise ruler listens carefully to the needs of all citizens. She builds schools, wells, and safe roads to improve daily life. People love and respect a leader who is fair, honest, and caring.', true],
                    ['A good ruler ignores everyone and closes all schools.', false],
                    ['Leader school well fair.', false],
                    ['Kings only eat cake and never help towns.', false],
                ],
            ],
            [
                'name' => 'Using Articles Correctly: Which pair of sentences uses "an" before a vowel sound and "the" for something specific?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Using Articles',
                'solution' => 'Sentence 1 uses "an" before "old" (vowel sound); Sentence 2 uses "the" for the specific Narmada River.',
                'options' => [
                    ['1. We visited an old stone fort yesterday. 2. The Narmada River flows quietly beside Maheshwar.', true],
                    ['1. We visited a old stone fort yesterday. 2. An Narmada River flows quietly.', false],
                    ['1. Old fort yesterday. 2. River beside town.', false],
                    ['1. We visited an fort yesterday. 2. A Narmada River is blue.', false],
                ],
            ],
            [
                'name' => 'Fort Puzzle & Teamwork: Which three-sentence response best describes putting together a picture puzzle of a fort with friends or family?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Fort Puzzle & Teamwork',
                'solution' => 'It uses three clear sentences to show teamwork and joy while completing a fort puzzle.',
                'options' => [
                    ['My cousins and I spread the puzzle pieces of Maheshwar Fort on the table. We sorted the sky and stone wall pieces together as a team. When the final piece clicked in place, we cheered happily at the finished picture.', true],
                    ['Puzzle piece table fort.', false],
                    ['I threw all the puzzle pieces into the dustbin immediately.', false],
                    ['Teamwork means working alone and hiding pieces.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Maheshwar, Assessment',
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
