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

class Class5Chapter10GlassBanglesAssessment1Seeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("Glass Bangles, Assessment-1") under CBSE/NCERT -> Class 5 -> English -> Chapter 10: Glass Bangles.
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
                'name' => 'Chapter 10: Glass Bangles',
                'subject_id' => $subject->id,
                'standard_id' => $standard->id,
            ],
            ['syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (Questions 1–6)\n"
            .'In a lively craft town known for glasswork, skilled makers heated glass until glowing, shaped it into delicate circles, and cooled it carefully with colourful motifs. '
            .'Around bright autumn festivals, families shopped eagerly for shining ornaments, keeping the workshop busy day and night. '
            .'When a young designer paired classic motifs with neat new patterns, the festive collection won wide praise and boosted work across the neighbourhood.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'At an outdoor sculpture garden in Chandigarh, visitors walk past figures and artworks crafted from everyday waste, broken tiles, and colourful glass pieces. '
            .'Creative reuse turns discarded items into lasting art that sparks curiosity in children and adults alike.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'How did skilled makers prepare the glass before adding colourful motifs?',
                'description' => $passage1,
                'solution' => 'They heated glass until glowing, shaped it into delicate circles, and cooled it carefully.',
                'options' => [
                    ['They heated it until glowing, shaped it into delicate circles, and cooled it carefully', true],
                    ['They froze it inside deep underground caves', false],
                    ['They crushed it into fine white chalk powder', false],
                    ['They soaked it in warm rainwater for weeks', false],
                ],
            ],
            [
                'name' => 'Why did the workshop stay busy day and night around autumn festivals?',
                'description' => $passage1,
                'solution' => 'Families shopped eagerly for shining ornaments around bright autumn festivals.',
                'options' => [
                    ['Because families shopped eagerly for shining ornaments', true],
                    ['Because the furnace stopped working completely', false],
                    ['Because children used the workshop as a playground', false],
                    ['Because nobody wanted to buy bangles', false],
                ],
            ],
            [
                'name' => 'What did the young designer pair together?',
                'description' => $passage1,
                'solution' => 'The young designer paired classic motifs with neat new patterns.',
                'options' => [
                    ['Classic motifs with neat new patterns', true],
                    ['Wooden spoons with iron hammers', false],
                    ['Plastic bottles with dry leaves', false],
                    ['Old umbrellas with leather boots', false],
                ],
            ],
            [
                'name' => 'How did the festive collection help the wider neighbourhood?',
                'description' => $passage1,
                'solution' => 'The festive collection won wide praise and boosted work across the neighbourhood.',
                'options' => [
                    ['It won wide praise and boosted work across the neighbourhood', true],
                    ['It closed down every shop in town', false],
                    ['It forced artisans to leave their homes', false],
                    ['It stopped festivals from being celebrated', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Around bright autumn festivals, families shopped eagerly for shining _______.',
                'description' => $passage1,
                'solution' => 'The passage states: "families shopped eagerly for shining ornaments".',
                'options' => [
                    ['ornaments', true],
                    ['bicycles', false],
                    ['furniture', false],
                    ['textbooks', false],
                ],
            ],
            [
                'name' => 'True or False: The workshop was completely empty and silent during festival days.',
                'description' => $passage1,
                'solution' => 'False. Families shopped eagerly, keeping the workshop busy day and night.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'Where is the outdoor sculpture garden mentioned in the passage?',
                'description' => $passage2,
                'solution' => 'The outdoor sculpture garden is in Chandigarh.',
                'options' => [
                    ['In Chandigarh', true],
                    ['In Jaipur', false],
                    ['In Chennai', false],
                    ['In Guwahati', false],
                ],
            ],
            [
                'name' => 'What materials are used to craft figures and artworks there?',
                'description' => $passage2,
                'solution' => 'Figures and artworks are crafted from everyday waste, broken tiles, and colourful glass pieces.',
                'options' => [
                    ['Everyday waste, broken tiles, and colourful glass pieces', true],
                    ['Solid gold bars and diamond rings', false],
                    ['Fresh snow and ice blocks', false],
                    ['Silk sarees and woollen blankets', false],
                ],
            ],
            [
                'name' => 'What does creative reuse turn discarded items into?',
                'description' => $passage2,
                'solution' => 'Creative reuse turns discarded items into lasting art.',
                'options' => [
                    ['Lasting art', true],
                    ['Dirty mud puddles', false],
                    ['Empty paper bags', false],
                    ['Heavy iron chains', false],
                ],
            ],
            [
                'name' => 'Who feels curiosity seeing these artworks?',
                'description' => $passage2,
                'solution' => 'The artworks spark curiosity in children and adults alike.',
                'options' => [
                    ['Children and adults alike', true],
                    ['Only deep-sea divers', false],
                    ['Only mountain goats', false],
                    ['Nobody at all', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: What is special about the sculptures in this garden?',
                'description' => $passage2,
                'solution' => 'They are made using recycled and everyday materials.',
                'options' => [
                    ['They are made using recycled and everyday materials', true],
                    ['They are made out of melting ice cream', false],
                    ['They can only be seen through a microscope', false],
                    ['They float high among the clouds', false],
                ],
            ],
            [
                'name' => 'True or False: Everyday waste and broken tiles can never be used creatively in art.',
                'description' => $passage2,
                'solution' => 'False. Creative reuse turns everyday waste and broken tiles into lasting art.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section B — Past Perfect vs. Simple Past (Q13-Q20)
            [
                'name' => 'Which action happened first: "The train had left before we reached the station."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Past Perfect (had + past participle) vs. Simple Past',
                'solution' => '"The train had left" (Past Perfect) happened first before we reached the station.',
                'options' => [
                    ['The train had left', true],
                    ['We reached the station', false],
                ],
            ],
            [
                'name' => 'Which action happened second: "The train had left before we reached the station."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Past Perfect vs. Simple Past',
                'solution' => '"We reached the station" (Simple Past) happened second, after the train had left.',
                'options' => [
                    ['We reached the station', true],
                    ['The train had left', false],
                ],
            ],
            [
                'name' => 'Which action happened first: "Rohan had finished his lunch when his friend arrived."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Past Perfect vs. Simple Past',
                'solution' => '"Rohan had finished his lunch" (Past Perfect) happened first.',
                'options' => [
                    ['Rohan had finished his lunch', true],
                    ['His friend arrived', false],
                ],
            ],
            [
                'name' => 'Which action happened second: "When the teacher entered, the students had opened their books."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Past Perfect vs. Simple Past',
                'solution' => '"The teacher entered" (Simple Past) happened second, after the students had opened their books.',
                'options' => [
                    ['The teacher entered', true],
                    ['The students had opened their books', false],
                ],
            ],
            [
                'name' => 'Which action happened first: "Before the storm began, we had closed the windows."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Past Perfect vs. Simple Past',
                'solution' => '"We had closed the windows" (Past Perfect) happened first, before the storm began.',
                'options' => [
                    ['We had closed the windows', true],
                    ['The storm began', false],
                ],
            ],
            [
                'name' => 'Which action happened second: "Samar had set the table when the phone rang."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Past Perfect vs. Simple Past',
                'solution' => '"The phone rang" (Simple Past) happened second, after Samar had set the table.',
                'options' => [
                    ['The phone rang', true],
                    ['Samar had set the table', false],
                ],
            ],
            [
                'name' => 'Fill in the past perfect verb: "By the time the guests arrived, Mother _______ (prepare) sweets."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Past Perfect Tense',
                'solution' => 'Past perfect uses "had + past participle" -> "had prepared".',
                'options' => [
                    ['had prepared', true],
                    ['has prepared', false],
                    ['was prepare', false],
                    ['prepares', false],
                ],
            ],
            [
                'name' => 'In "When you rang the doorbell, I had switched off the TV", which verb is in the past perfect tense?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Past Perfect Tense',
                'solution' => '"had switched off" uses "had + past participle", which is the past perfect tense.',
                'options' => [
                    ['had switched off', true],
                    ['rang', false],
                    ['doorbell', false],
                    ['when', false],
                ],
            ],

            // Section B — Capitalization & Punctuation (Q21-Q28)
            [
                'name' => 'Add proper capitalization and punctuation: "the glass bangles sparkled under the festival lights"',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Capitalization & Punctuation',
                'solution' => 'Start with a capital "T" and end the statement with a full stop (.).',
                'options' => [
                    ['The glass bangles sparkled under the festival lights.', true],
                    ['the glass bangles sparkled under the festival lights.', false],
                    ['The glass bangles sparkled under the festival lights?', false],
                    ['The Glass Bangles Sparkled Under The Festival Lights,', false],
                ],
            ],
            [
                'name' => 'Add proper capitalization and punctuation: "on diwali evening children lit clay lamps"',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Capitalization & Punctuation',
                'solution' => 'Capitalize "On" and "Diwali", add a comma after the opening phrase, and end with a full stop.',
                'options' => [
                    ['On Diwali evening, children lit clay lamps.', true],
                    ['on diwali evening children lit clay lamps.', false],
                    ['On diwali evening, children lit clay lamps?', false],
                    ['On Diwali Evening Children Lit Clay Lamps', false],
                ],
            ],
            [
                'name' => 'Add proper capitalization and punctuation: "where did ravi live"',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Capitalization & Punctuation',
                'solution' => 'Capitalize "Where" and "Ravi", and end the question with a question mark (?).',
                'options' => [
                    ['Where did Ravi live?', true],
                    ['where did ravi live?', false],
                    ['Where did ravi live.', false],
                    ['Where Did Ravi Live,', false],
                ],
            ],
            [
                'name' => 'Add proper capitalization and punctuation: "ananya added floral patterns and geometric shapes"',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Capitalization & Punctuation',
                'solution' => 'Capitalize "Ananya" and end the statement with a full stop (.).',
                'options' => [
                    ['Ananya added floral patterns and geometric shapes.', true],
                    ['ananya added floral patterns and geometric shapes.', false],
                    ['Ananya added floral patterns and geometric shapes?', false],
                    ['Ananya Added Floral Patterns And Geometric Shapes', false],
                ],
            ],
            [
                'name' => 'Add proper capitalization and punctuation: "why were the artisans working so hard"',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Capitalization & Punctuation',
                'solution' => 'Capitalize "Why" and end the question with a question mark (?).',
                'options' => [
                    ['Why were the artisans working so hard?', true],
                    ['why were the artisans working so hard?', false],
                    ['Why were the artisans working so hard.', false],
                    ['Why were the artisans working so hard,', false],
                ],
            ],
            [
                'name' => 'Which mark is used at the end of a normal statement?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Capitalization & Punctuation',
                'solution' => 'A normal statement ends with a full stop (.).',
                'options' => [
                    ['Full stop (.)', true],
                    ['Question mark (?)', false],
                    ['Comma (,)', false],
                    ['Apostrophe (\')', false],
                ],
            ],
            [
                'name' => 'Should the first word of every sentence begin with a capital letter or a small letter?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Capitalization & Punctuation',
                'solution' => 'The first word of every sentence should always begin with a capital letter.',
                'options' => [
                    ['A capital letter', true],
                    ['A small letter', false],
                ],
            ],
            [
                'name' => 'In "Ravi, Ananya, and their team", commas separate items in a _______.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Capitalization & Punctuation',
                'solution' => 'Commas separate items in a list (or series).',
                'options' => [
                    ['list', true],
                    ['furnace', false],
                    ['paragraph title', false],
                    ['riddle', false],
                ],
            ],

            // Section B — Vocabulary, Indian Crafts & Word Associations (Q29-Q36)
            [
                'name' => 'Choose the meaning of "artisan":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary & Indian Crafts',
                'solution' => 'An "artisan" is a craftsperson skilled in making items by hand.',
                'options' => [
                    ['A craftsperson skilled in making items by hand', true],
                    ['A tall mountain peak', false],
                    ['A noisy bus stand', false],
                    ['A wooden chair', false],
                ],
            ],
            [
                'name' => 'Choose the meaning of "furnace":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary & Indian Crafts',
                'solution' => 'A "furnace" is a high-heat oven or chamber used in metal or glass work.',
                'options' => [
                    ['A high-heat oven or chamber used in metal or glass work', true],
                    ['A pair of gloves', false],
                    ['A cool garden pond', false],
                    ['A soft cotton scarf', false],
                ],
            ],
            [
                'name' => 'Choose the meaning of "clinking":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary & Indian Crafts',
                'solution' => '"clinking" means making light metallic or glass tapping sounds.',
                'options' => [
                    ['Making light metallic or glass tapping sounds', true],
                    ['Painting a ceiling', false],
                    ['Swimming in a pond', false],
                    ['Sleeping quietly', false],
                ],
            ],
            [
                'name' => 'Choose the meaning of "floral":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary & Indian Crafts',
                'solution' => '"floral" means relating to or decorated with flowers.',
                'options' => [
                    ['Relating to or decorated with flowers', true],
                    ['Underground water', false],
                    ['Sharp iron tools', false],
                    ['Heavy grey clouds', false],
                ],
            ],
            [
                'name' => 'Name the state closely linked with Madhubani folk painting:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Indian Crafts',
                'solution' => 'Bihar is closely linked with Madhubani folk painting.',
                'options' => [
                    ['Bihar', true],
                    ['Kerala', false],
                    ['Goa', false],
                    ['Mizoram', false],
                ],
            ],
            [
                'name' => 'Name the state closely linked with Paithani silk sarees:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Indian Crafts',
                'solution' => 'Maharashtra is closely linked with Paithani silk sarees.',
                'options' => [
                    ['Maharashtra', true],
                    ['Meghalaya', false],
                    ['Ladakh', false],
                    ['Tripura', false],
                ],
            ],
            [
                'name' => 'Name the state closely linked with Phulkari embroidery:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Indian Crafts',
                'solution' => 'Punjab is closely linked with Phulkari embroidery.',
                'options' => [
                    ['Punjab', true],
                    ['Sikkim', false],
                    ['Nagaland', false],
                    ['Kerala', false],
                ],
            ],
            [
                'name' => 'What is a "gullak"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary & Savings',
                'solution' => 'A "gullak" is a traditional piggy bank or money box for saving coins and notes.',
                'options' => [
                    ['A traditional piggy bank or money box for saving coins and notes', true],
                    ['A heavy spade', false],
                    ['A glass bangle box', false],
                    ['A high-heat furnace', false],
                ],
            ],

            // Section B — Associated Words & Sweet-Making Sequence (Q37-Q42)
            [
                'name' => 'Choose a word closely associated with "Bangle":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Associated Words & Sweet-Making Sequence',
                'solution' => '"glass" (along with wrist and colour) is closely associated with "Bangle".',
                'options' => [
                    ['glass', true],
                    ['submarine', false],
                    ['chalkboard', false],
                    ['glacier', false],
                ],
            ],
            [
                'name' => 'Choose a word closely associated with "School":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Associated Words',
                'solution' => '"books" (along with teacher and friends) is closely associated with "School".',
                'options' => [
                    ['books', true],
                    ['furnace', false],
                    ['crocodile', false],
                    ['desert', false],
                ],
            ],
            [
                'name' => 'In making besan laddus, after the roasted flour mixture cools slightly, what do the children do?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sweet-Making Sequence',
                'solution' => 'After it cools slightly, they shape it into small round balls.',
                'options' => [
                    ['Shape it into small round balls', true],
                    ['Buy it from a shop', false],
                    ['Throw it into the river', false],
                    ['Freeze it inside ice trays', false],
                ],
            ],
            [
                'name' => 'What is a "rangoli"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary',
                'solution' => 'A "rangoli" is a decorative pattern made with colours, powders, or flowers on a floor or courtyard.',
                'options' => [
                    ['A decorative pattern made with colours, powders, or dots on a floor', true],
                    ['A pair of leather shoes', false],
                    ['A wooden ladder', false],
                    ['A steel water tank', false],
                ],
            ],
            [
                'name' => 'What does "craftsmanship" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary',
                'solution' => '"craftsmanship" means skill in making things carefully by hand.',
                'options' => [
                    ['Skill in making things carefully by hand', true],
                    ['Forgetting how to read', false],
                    ['Running in circles', false],
                    ['Breaking clay pots', false],
                ],
            ],
            [
                'name' => 'What does "withdraw" (in a bank account) mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary & Banking',
                'solution' => '"withdraw" means to take money out of a bank account.',
                'options' => [
                    ['Take money out of the account', true],
                    ['Paint a picture', false],
                    ['Write a poem', false],
                    ['Bake sweet laddus', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'A Festival We Celebrated: Which short paragraph describes a recent festival celebration, including food, family or friends, and traditions?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Questions 43–50)',
                'solution' => 'It describes a real festival celebration with family, traditional food, and joyful customs.',
                'options' => [
                    ['During Pongal this year, my cousins visited our home early in the morning. Together we drew a colourful rangoli near the doorstep and cooked sweet rice in an earthen pot. Sharing warm food with neighbours made the day truly joyful.', true],
                    ['Pongal pot rice doorstep.', false],
                    ['Nobody celebrates festivals with food or family.', false],
                    ['Yesterday I dropped my rubber ball under a bench.', false],
                ],
            ],
            [
                'name' => 'Exploring the Rock Garden: Which short paragraph describes colourful sculptures made from recycled materials at the Rock Garden in Chandigarh?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Exploring the Rock Garden',
                'solution' => 'It describes Nek Chand’s creative sculptures made from broken bangles, tiles, and waste materials in Chandigarh.',
                'options' => [
                    ['At the Rock Garden in Chandigarh, every sculpture tells a story of creative reuse. Broken glass bangles, cracked ceramic pots, and leftover tiles form joyful dancers, birds, and peacocks. Visitors feel amazed seeing ordinary waste turned into beauty.', true],
                    ['Rock Garden sculptures are made from melting butter.', false],
                    ['Tile pot dancer bird.', false],
                    ['Chandigarh has no parks or gardens at all.', false],
                ],
            ],
            [
                'name' => 'Fresh Bangle Designs: Which three-sentence response writes about new shapes, patterns, or colour combinations you would design for bangles?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Fresh Bangle Designs',
                'solution' => 'It uses three clear sentences imagining fresh bangle shapes, patterns, and colour pairings.',
                'options' => [
                    ['I would design emerald-green and silver bangles decorated with tiny lotus patterns. Some sets could have gentle wave-shaped edges instead of plain circles. Combining bright festival colours with fine dots would make them look special.', true],
                    ['Bangle green silver wave.', false],
                    ['I would make bangles out of mud and dry twigs only.', false],
                    ['Bangles can never have patterns or colours.', false],
                ],
            ],
            [
                'name' => 'A Project That Made Me Proud: Which three-sentence response writes about something creative you made and how it felt to share it?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: A Project That Made Me Proud',
                'solution' => 'It describes a handmade project, the effort behind it, and the pride of sharing it with others.',
                'options' => [
                    ['For our school exhibition, I built a paper lantern using recycled cardboard. It took two afternoons to cut neat star patterns along the sides. When my teacher lit a safe candle inside, I felt proud sharing it with my class.', true],
                    ['Lantern paper star class.', false],
                    ['I tore up my own notebook and threw it away.', false],
                    ['Sharing creative projects never feels good.', false],
                ],
            ],
            [
                'name' => 'Festive Shopping List: Which response lists four items you buy during festivals and adds one sentence about visiting a festive market?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Festive Shopping List',
                'solution' => 'It lists four authentic festive items and captures the lively atmosphere of a festive market.',
                'options' => [
                    ['Four festive items: clay diyas, glass bangles, marigold flowers, and sweet laddus. Market sentence: Visiting the festive market at dusk feels magical with bright stalls, warm lights, and cheerful families.', true],
                    ['Four festive items: broken stones, mud, old tyres, and salt.', false],
                    ['Diya bangle flower laddu.', false],
                    ['Markets close forever during every festival.', false],
                ],
            ],
            [
                'name' => 'Regional Craft or Tradition: Which three-sentence response writes about a craft or festival custom from your home state or region?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Regional Craft or Tradition',
                'solution' => 'It highlights a real Indian craft/tradition (Phulkari / Paithani / pottery) clearly in three sentences.',
                'options' => [
                    ['Phulkari is a traditional embroidery craft from Punjab known for bright floral stitches on cloth. Artisans use colourful silk threads to cover shawls and dupattas with lively patterns. Families treasure Phulkari pieces during weddings and harvests.', true],
                    ['Phulkari shawl stitch silk.', false],
                    ['No region in India has any weaving or embroidery.', false],
                    ['Traditions are only made in outer space.', false],
                ],
            ],
            [
                'name' => 'Why Saving Matters: Which three-sentence response explains saving money in a gullak or savings account and how interest works?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Why Saving Matters',
                'solution' => 'It clearly connects saving in a gullak/savings account with safety and earning interest over time.',
                'options' => [
                    ['Saving pocket money in a gullak teaches patience and helps us avoid wasteful spending. When we deposit those savings in a bank account, our money stays safe and grows slowly. The bank rewards savers by adding a small extra amount called interest.', true],
                    ['Gullak bank pocket coin.', false],
                    ['Spending every coin immediately earns extra interest.', false],
                    ['Interest means throwing coins into a pond.', false],
                ],
            ],
            [
                'name' => 'Reading Log Reflection: Which short paragraph shares the title and writer/poet of a story or poem you read this year and why you liked it?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Reading Log Reflection',
                'solution' => 'It names a real title and poet/writer (e.g., Rabindranath Tagore’s "Vocation") and explains why it was enjoyable.',
                'options' => [
                    ['This year I enjoyed reading the poem "Vocation" by Rabindranath Tagore. A young boy watches a hawker, a gardener, and a watchman and wonders about their freedom. The simple words and vivid pictures made me appreciate every worker around us.', true],
                    ['Vocation poem watchman tagore.', false],
                    ['I refused to read any stories or poems all year.', false],
                    ['Poems never have titles or writers.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Glass Bangles, Assessment-1',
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
