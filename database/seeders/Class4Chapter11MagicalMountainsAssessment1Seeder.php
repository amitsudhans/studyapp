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

class Class4Chapter11MagicalMountainsAssessment1Seeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("A Journey to the Magical Mountains, Assessment-1") under CBSE/NCERT -> Class 4 -> English -> Chapter 11: A Journey to the Magical Mountains.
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
                'name' => 'Chapter 11: A Journey to the Magical Mountains',
                'subject_id' => $subject->id,
                'standard_id' => $standard->id,
            ],
            ['syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (Questions 1–6)\n"
            .'At the edge of a green valley, Dolma set out on a morning trek with her grandfather, who knew every winding path and ridge well. '
            .'They packed fruit, bread, and water, and walked steadily as cool mountain breezes blew past tall pines. '
            .'Reaching a snowy patch higher up, Dolma laughed as they shaped a tiny snowman and gazed at towering peaks glowing in the sunlight.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'By late afternoon, the sun dipped lower behind the ridges, and Dolma and her grandfather headed back down toward home. '
            .'They watched sure-footed goats hop between boulders and listened to calm notes drifting across the slope. '
            .'Returning home tired yet cheerful, Dolma thanked her grandfather and pledged to care for the hills and trees.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'Where did Dolma start her morning trek from?',
                'description' => $passage1,
                'solution' => 'Dolma started her morning trek at the edge of a green valley.',
                'options' => [
                    ['At the edge of a green valley', true],
                    ['From a crowded airport terminal', false],
                    ['Inside an underground railway station', false],
                    ['On a small wooden boat at sea', false],
                ],
            ],
            [
                'name' => "Why did Dolma's grandfather know the winding paths and ridge well?",
                'description' => $passage1,
                'solution' => 'He was familiar with the mountains and knew every winding path and ridge well from experience.',
                'options' => [
                    ['He knew the mountain paths and ridges well from experience', true],
                    ['He had read only one comic book about deserts', false],
                    ['He had never visited the hills before', false],
                    ['He used a magic flying carpet every morning', false],
                ],
            ],
            [
                'name' => 'What did Dolma and her grandfather do when they reached a snowy patch?',
                'description' => $passage1,
                'solution' => 'They shaped a tiny snowman and gazed at towering peaks glowing in the sunlight.',
                'options' => [
                    ['They shaped a tiny snowman and gazed at towering peaks', true],
                    ['They went swimming in a warm pool', false],
                    ['They built a sandcastle on the beach', false],
                    ['They went to sleep inside a tent immediately', false],
                ],
            ],
            [
                'name' => 'How did the towering peaks look in the sunlight?',
                'description' => $passage1,
                'solution' => 'The towering peaks were glowing in the sunlight.',
                'options' => [
                    ['Glowing in the sunlight', true],
                    ['Completely dark and invisible', false],
                    ['Covered in thick black smoke', false],
                    ['Hidden underwater', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: They packed fruit, bread, and _______ for their trek.',
                'description' => $passage1,
                'solution' => 'The passage states: "They packed fruit, bread, and water".',
                'options' => [
                    ['water', true],
                    ['ice cream', false],
                    ['paint', false],
                    ['pillows', false],
                ],
            ],
            [
                'name' => 'True or False: Dolma never saw any snow or tall peaks during the walk.',
                'description' => $passage1,
                'solution' => 'False. She reached a snowy patch and gazed at towering peaks.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'When did Dolma and her grandfather head back down toward home?',
                'description' => $passage2,
                'solution' => 'They headed back down toward home by late afternoon.',
                'options' => [
                    ['By late afternoon', true],
                    ['At midnight', false],
                    ['Before sunrise', false],
                    ['Early next week', false],
                ],
            ],
            [
                'name' => 'What did they watch hopping between boulders?',
                'description' => $passage2,
                'solution' => 'They watched sure-footed goats hop between boulders.',
                'options' => [
                    ['Sure-footed goats', true],
                    ['Green frogs in a pond', false],
                    ['Giant whales in a river', false],
                    ['Red bicycles on a road', false],
                ],
            ],
            [
                'name' => 'How did Dolma feel when she returned home?',
                'description' => $passage2,
                'solution' => 'She returned home tired yet cheerful.',
                'options' => [
                    ['Tired yet cheerful', true],
                    ['Angry and bored', false],
                    ['Frightened and lonely', false],
                    ['Sad and ungrateful', false],
                ],
            ],
            [
                'name' => 'What did Dolma pledge to care for?',
                'description' => $passage2,
                'solution' => 'Dolma pledged to care for the hills and trees.',
                'options' => [
                    ['The hills and trees', true],
                    ['Plastic toys in a shop', false],
                    ['Cars on a busy highway', false],
                    ['Empty cardboard boxes', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: Why did Dolma thank her grandfather at the end?',
                'description' => $passage2,
                'solution' => 'She thanked him for the special journey and time spent together in the mountains.',
                'options' => [
                    ['For the special journey and time spent together in the mountains', true],
                    ['For losing her lunchbox in a cave', false],
                    ['For cancelling their walk before starting', false],
                    ['For leaving her behind in the valley', false],
                ],
            ],
            [
                'name' => 'True or False: Dolma felt sad and ungrateful at the end of the day.',
                'description' => $passage2,
                'solution' => 'False. She returned home cheerful and thanked her grandfather.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section B — Conjunctions (Q13-Q20)
            [
                'name' => 'Join with and / or / but / because: The boy was thirsty. He drank cool water.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Conjunctions (and / or / but / because)',
                'solution' => '"because" shows the reason why the boy drank cool water.',
                'options' => [
                    ['The boy drank cool water because he was thirsty.', true],
                    ['The boy drank cool water but he was thirsty.', false],
                    ['The boy drank cool water or he was thirsty.', false],
                    ['He was thirsty or he drank cool water.', false],
                ],
            ],
            [
                'name' => 'Join with and / or / but / because: I called my friend. Nobody answered the phone.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Conjunctions',
                'solution' => '"but" joins two contrasting ideas.',
                'options' => [
                    ['I called my friend, but nobody answered the phone.', true],
                    ['I called my friend or nobody answered the phone.', false],
                    ['I called my friend because nobody answered the phone.', false],
                    ['Nobody answered the phone or I called my friend.', false],
                ],
            ],
            [
                'name' => 'Join with and / or / but / because: Sara was delighted. She saw the snow-covered peaks.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Conjunctions',
                'solution' => '"because" gives the reason why Sara was delighted.',
                'options' => [
                    ['Sara was delighted because she saw the snow-covered peaks.', true],
                    ['Sara was delighted but she saw the snow-covered peaks.', false],
                    ['Sara was delighted or she saw the snow-covered peaks.', false],
                    ['She saw the snow-covered peaks or Sara was delighted.', false],
                ],
            ],
            [
                'name' => 'Join with and / or / but / because: Would you like milk? Would you like juice?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Conjunctions',
                'solution' => '"or" offers a choice between milk and juice.',
                'options' => [
                    ['Would you like milk or juice?', true],
                    ['Would you like milk but juice?', false],
                    ['Would you like milk because juice?', false],
                    ['Would you like milk so not juice?', false],
                ],
            ],
            [
                'name' => 'Join with and / or / but / because: We saw yaks. We saw mountain goats. We saw eagles.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Conjunctions',
                'solution' => '"and" connects items seen in a list.',
                'options' => [
                    ['We saw yaks, mountain goats, and eagles.', true],
                    ['We saw yaks, mountain goats, but eagles.', false],
                    ['We saw yaks because mountain goats or eagles.', false],
                    ['We saw yaks but mountain goats because eagles.', false],
                ],
            ],
            [
                'name' => 'Join with and / or / but / because: The path was steep. We kept walking carefully.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Conjunctions',
                'solution' => '"but" shows contrast between the steep path and continuing carefully.',
                'options' => [
                    ['The path was steep, but we kept walking carefully.', true],
                    ['The path was steep or we kept walking carefully.', false],
                    ['The path was steep because we kept walking carefully.', false],
                    ['We kept walking carefully or the path was steep.', false],
                ],
            ],
            [
                'name' => 'Join with and / or / but / because: He carried a warm coat. The wind was chilly.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Conjunctions',
                'solution' => '"because" explains why he carried a warm coat.',
                'options' => [
                    ['He carried a warm coat because the wind was chilly.', true],
                    ['He carried a warm coat but the wind was chilly.', false],
                    ['He carried a warm coat or the wind was chilly.', false],
                    ['The wind was chilly or he carried a warm coat.', false],
                ],
            ],
            [
                'name' => 'Join with and / or / but / because: The baby smiled. She held her toy.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Conjunctions',
                'solution' => '"and" joins two actions happening together.',
                'options' => [
                    ['The baby smiled and held her toy.', true],
                    ['The baby smiled but held her toy.', false],
                    ['The baby smiled or held her toy.', false],
                    ['The baby held her toy or smiled.', false],
                ],
            ],

            // Section B — Body-Part Comparisons for Objects & Places (Q21-Q28)
            [
                'name' => 'Choose the fitting comparison: ______ of the mountain',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Body-Part Comparisons for Objects & Places',
                'solution' => 'The lowest part or base of a mountain is called the "foot" of the mountain.',
                'options' => [
                    ['foot', true],
                    ['wing', false],
                    ['elbow', false],
                    ['tongue', false],
                ],
            ],
            [
                'name' => 'Choose the fitting comparison: ______ of the river',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Body-Part Comparisons',
                'solution' => 'The place where a river enters the sea or a lake is called the "mouth" of the river.',
                'options' => [
                    ['mouth', true],
                    ['horn', false],
                    ['knee', false],
                    ['thumb', false],
                ],
            ],
            [
                'name' => 'Choose the fitting comparison: ______ of the bottle',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Body-Part Comparisons',
                'solution' => 'The narrow upper part of a bottle is called the "neck" of the bottle.',
                'options' => [
                    ['neck', true],
                    ['wheel', false],
                    ['ear', false],
                    ['toe', false],
                ],
            ],
            [
                'name' => 'Choose the fitting comparison: ______ of the clock',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Body-Part Comparisons',
                'solution' => 'The pointers on a clock face are called the "hands" of the clock.',
                'options' => [
                    ['hands', true],
                    ['leaf', false],
                    ['nose', false],
                    ['ears', false],
                ],
            ],
            [
                'name' => 'Choose the fitting comparison: ______ of the chair',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Body-Part Comparisons',
                'solution' => 'The upright supports of a chair are called the "legs" of the chair.',
                'options' => [
                    ['legs', true],
                    ['cloud', false],
                    ['chin', false],
                    ['eyes', false],
                ],
            ],
            [
                'name' => 'Choose the fitting comparison: ______ of a needle',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Body-Part Comparisons',
                'solution' => 'The tiny opening at the top of a needle for thread is called the "eye" of a needle.',
                'options' => [
                    ['eye', true],
                    ['tail', false],
                    ['foot', false],
                    ['hand', false],
                ],
            ],
            [
                'name' => 'Choose the fitting comparison: ______ of the city',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Body-Part Comparisons',
                'solution' => 'The central part of a city is called the "heart" of the city.',
                'options' => [
                    ['heart', true],
                    ['fin', false],
                    ['toe', false],
                    ['elbow', false],
                ],
            ],
            [
                'name' => 'Choose the fitting comparison: ______ of corn',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Body-Part Comparisons',
                'solution' => 'The grain-bearing part of a corn plant is called an "ear" of corn.',
                'options' => [
                    ['ear', true],
                    ['roof', false],
                    ['knee', false],
                    ['thumb', false],
                ],
            ],

            // Section B — Vocabulary & Landforms (Q29-Q36)
            [
                'name' => 'Choose the meaning of "mighty":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary & Landforms',
                'solution' => '"mighty" means grand, strong, and imposing.',
                'options' => [
                    ['Grand, strong, and imposing', true],
                    ['Empty and hollow', false],
                    ['Tiny and fragile', false],
                    ['Slow and silent', false],
                ],
            ],
            [
                'name' => 'Choose the meaning of "Sherpa":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary & Landforms',
                'solution' => 'A Sherpa is a skilled mountain guide or climber from the Himalayan region.',
                'options' => [
                    ['A skilled mountain guide or climber', true],
                    ['A fisherman on a coastal boat', false],
                    ['A carpenter in a furniture shop', false],
                    ['A bus driver in a big city', false],
                ],
            ],
            [
                'name' => 'Choose the meaning of "memories":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary & Landforms',
                'solution' => '"memories" are cherished moments or experiences we recall from the past.',
                'options' => [
                    ['Cherished moments we recall', true],
                    ['Broken pencils', false],
                    ['Heavy winter boots', false],
                    ['Fresh green leaves', false],
                ],
            ],
            [
                'name' => 'Choose the meaning of "magical":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary & Landforms',
                'solution' => '"magical" means wonderful, enchanting, or full of awe.',
                'options' => [
                    ['Wonderful, enchanting, or full of awe', true],
                    ['Sour and bitter', false],
                    ['Dusty and broken', false],
                    ['Boring and dull', false],
                ],
            ],
            [
                'name' => 'Name the landform: a raised area of land lower than a mountain:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Landforms',
                'solution' => 'A "hill" is a raised area of land lower than a mountain.',
                'options' => [
                    ['hill', true],
                    ['ocean', false],
                    ['valley', false],
                    ['pond', false],
                ],
            ],
            [
                'name' => 'Name the landform: a natural stream of flowing water:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Landforms',
                'solution' => 'A "river" is a natural stream of flowing water.',
                'options' => [
                    ['river', true],
                    ['desert', false],
                    ['plateau', false],
                    ['slope', false],
                ],
            ],
            [
                'name' => 'Name the landform: a slanted side of a hill or mountain:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Landforms',
                'solution' => 'A "slope" is a slanted side of a hill or mountain.',
                'options' => [
                    ['slope', true],
                    ['island', false],
                    ['plain', false],
                    ['lake', false],
                ],
            ],
            [
                'name' => 'Name the landform: a row or chain of mountains:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Landforms',
                'solution' => 'A "mountain range" is a row or chain of connected mountains.',
                'options' => [
                    ['mountain range', true],
                    ['pond', false],
                    ['valley', false],
                    ['island', false],
                ],
            ],

            // Section B — More Language & Comprehension Checks (Q37-Q42)
            [
                'name' => 'Identify the conjunction in: "We can walk today or go tomorrow."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Language & Comprehension Checks',
                'solution' => '"or" is the conjunction showing a choice between walking today and going tomorrow.',
                'options' => [
                    ['or', true],
                    ['walk', false],
                    ['today', false],
                    ['tomorrow', false],
                ],
            ],
            [
                'name' => 'Identify the conjunction in: "The hikers rested because it was hot."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Language & Comprehension Checks',
                'solution' => '"because" is the conjunction giving the reason why the hikers rested.',
                'options' => [
                    ['because', true],
                    ['rested', false],
                    ['hikers', false],
                    ['hot', false],
                ],
            ],
            [
                'name' => 'Which tall mountain range is famous for high peaks like Mount Everest?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Language & Comprehension Checks',
                'solution' => 'The "Himalayas" is the tall mountain range famous for high peaks including Mount Everest.',
                'options' => [
                    ['Himalayas', true],
                    ['Thar Desert', false],
                    ['Sundarbans Delta', false],
                    ['Bay of Bengal', false],
                ],
            ],
            [
                'name' => 'What are "loads" in the context of mountain travel?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Language & Comprehension Checks',
                'solution' => 'In mountain travel, "loads" means heavy items or packs carried by people or pack animals.',
                'options' => [
                    ['Heavy items or packs carried', true],
                    ['Soft cotton pillows', false],
                    ['Tiny raindrops', false],
                    ['Paper kites', false],
                ],
            ],
            [
                'name' => 'Complete the sentence starter logically: "One sunny morning, ______"',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sentence Completion',
                'solution' => 'A logical completion introduces a clear subject and action suited to a sunny morning.',
                'options' => [
                    ['Dolma and her grandfather set out on a trek through the green valley.', true],
                    ['the blue wooden chair swam across the ceiling.', false],
                    ['morning sunny trek valley.', false],
                    ['it rained stars under the carpet yesterday.', false],
                ],
            ],
            [
                'name' => 'Complete the sentence starter logically: "As the sun began to set, ______"',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sentence Completion',
                'solution' => 'Heading back down toward home before dark logically follows the sun beginning to set.',
                'options' => [
                    ['they walked safely down the trail toward their warm village home.', true],
                    ['they put on sunglasses to hide from the midday heat.', false],
                    ['sun set trail home.', false],
                    ['morning breakfast started at midnight.', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'An Outdoor Adventure: Which short paragraph best describes an outdoor walk, picnic, or trip and what made it enjoyable?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Questions 43–50)',
                'solution' => 'A strong Grade 4 paragraph uses 4–5 clear sentences describing the outdoor trip and why it was enjoyable.',
                'options' => [
                    ['Last Saturday, my family went for a picnic near a green hillside park. We walked along a shady path, listened to birds singing, and shared fresh fruit under a big tree. The cool breeze and open sky made the whole trip joyful.', true],
                    ['Picnic tree hill Saturday.', false],
                    ['I sat in a dark room and looked at a blank wall all day.', false],
                    ['Outdoor trips are never fun because grass is green.', false],
                ],
            ],
            [
                'name' => 'Learning from Elders: Which short paragraph best writes about something wise or useful an older person in your family has taught you?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Learning from Elders',
                'solution' => 'It clearly names an older family member and shares a useful lesson taught with care.',
                'options' => [
                    ['My grandfather taught me how to read a trail map and always carry enough drinking water on a walk. He also reminds me to stay patient and look after nature. His wise advice keeps me safe and thoughtful outdoors.', true],
                    ['Grandfather map water walk.', false],
                    ['Older people never know anything useful.', false],
                    ['My pencil taught me how to climb a mountain.', false],
                ],
            ],
            [
                'name' => 'Caring for Our Surroundings: Which short paragraph best describes a place in nature you admire and how people can protect it?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Caring for Our Surroundings',
                'solution' => 'It names a natural place admired and gives clear, practical steps to protect it.',
                'options' => [
                    ['I admire the quiet stream and green trees near our town park. Many birds and butterflies live safely there. People can protect this place by using dustbins, avoiding plastic waste, and planting new saplings every year.', true],
                    ['People should throw bottles into streams to make them shine.', false],
                    ['Stream tree park dustbin.', false],
                    ['Nature protects itself so we can litter anywhere.', false],
                ],
            ],
            [
                'name' => 'Helpful Creatures & Tools: Which short paragraph best writes about an animal or helpful item in your daily life and how it is useful?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Helpful Creatures & Tools',
                'solution' => 'It clearly describes a helpful animal or everyday item and explains its usefulness in daily life.',
                'options' => [
                    ['A steel water flask is a very helpful item in my daily life. It keeps drinking water cool during school hours and outdoor walks. Using a reusable flask also helps reduce plastic bottle waste every day.', true],
                    ['Flask water school walk.', false],
                    ['Nothing in our daily life is useful to anyone.', false],
                    ['Yesterday I forgot to tie my shoelaces.', false],
                ],
            ],
            [
                'name' => 'Mountain Wildlife — Habitat: Which two-sentence response chooses a mountain animal or bird and describes its habitat?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Mountain Wildlife — Habitat',
                'solution' => 'It names a mountain animal (snow leopard) and accurately describes its cold, rocky mountain habitat in two sentences.',
                'options' => [
                    ['The snow leopard is a graceful wild cat of the high Himalayas. It lives among snowy cliffs, rocky ridges, and cold mountain valleys.', true],
                    ['Goldfish live in glass bowls on classroom tables.', false],
                    ['Snow leopard cliff valley.', false],
                    ['Camels live in hot sandy deserts far from snow.', false],
                ],
            ],
            [
                'name' => 'Mountain Wildlife — Survival: Which two-sentence response best explains how a mountain animal or bird survives cold weather or rocky terrain?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Mountain Wildlife — Survival',
                'solution' => 'It explains specific adaptations (thick fur coat and wide padded paws) for cold weather and rocky terrain.',
                'options' => [
                    ['A snow leopard has a thick fur coat and a furry tail to stay warm in freezing mountain air. Its wide, padded paws help it grip steep, snowy rocks without slipping.', true],
                    ['Snow leopards wear woollen sweaters and raincoats in winter.', false],
                    ['Fur coat paw rock snow.', false],
                    ['Mountain birds swim underwater all winter to stay warm.', false],
                ],
            ],
            [
                'name' => 'Using Conjunctions in Your Own Sentences: Which pair of sentences correctly uses "and" in one sentence and "or" in the other?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Using Conjunctions',
                'solution' => 'The first sentence uses "and" to join two items, and the second uses "or" to show a choice.',
                'options' => [
                    ['1. Dolma packed sweet apples and fresh bread for the trek. 2. We can rest beside the stream or climb to the ridge.', true],
                    ['1. Dolma packed apples or fresh bread but water. 2. We can rest because climb.', false],
                    ['1. Apple bread trek. 2. Stream ridge climb.', false],
                    ['1. Dolma packed apples but bread. 2. We can rest because the ridge.', false],
                ],
            ],
            [
                'name' => 'A Promise to Protect Nature: Which short paragraph best states a promise to care for trees, animals, or natural places around you?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: A Promise to Protect Nature',
                'solution' => 'It uses 4–5 clear sentences to make a concrete, caring promise to protect trees, animals, and natural spaces.',
                'options' => [
                    ['I promise to care for the trees, birds, and parks near my home. I will never pluck flowers or litter on green paths. I will water young plants and leave clean water for birds. Protecting nature keeps our Earth healthy and joyful.', true],
                    ['Promise tree bird park.', false],
                    ['I promise to break branches and throw wrappers in the garden.', false],
                    ['Trees and animals do not belong on Earth.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'A Journey to the Magical Mountains, Assessment-1',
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
