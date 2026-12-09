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

class Class5Chapter10GlassBanglesSeeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("Glass Bangles, Assessment") under CBSE/NCERT -> Class 5 -> English -> Chapter 10: Glass Bangles.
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
            .'In an artisan town renowned for glass craft, a family workshop hummed with life as craftspeople warmed glass in a furnace, shaped glowing rings, and cooled them carefully before adding bright colours and patterns. '
            .'When festival season arrived, orders rose quickly and extra hands helped pack and deliver colourful bangles across markets. '
            .'A younger member of the family also blended fresh patterns with classic shapes, delighting shoppers who admired the sparkling designs under evening lights.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'Instead of spending every rupee all at once, many children keep part of their gift money in a safe spot or a bank savings account. '
            .'When money stays in a savings account, it can earn a small extra amount called interest over time, while still allowing deposits or withdrawals when needed. '
            .'Saving steadily helps build good habits for the future.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'What did craftspeople do to the glass in a furnace?',
                'description' => $passage1,
                'solution' => 'Craftspeople warmed the glass in a furnace, shaped glowing rings, and cooled them carefully.',
                'options' => [
                    ['They warmed the glass in a furnace', true],
                    ['They froze the glass in ice boxes', false],
                    ['They painted the glass with mud', false],
                    ['They buried the glass in sand', false],
                ],
            ],
            [
                'name' => 'Why did orders rise quickly during festival season?',
                'description' => $passage1,
                'solution' => 'During festival season, shoppers wanted colourful, sparkling bangles for celebrations and markets.',
                'options' => [
                    ['Because shoppers wanted colourful bangles for festival celebrations', true],
                    ['Because schools closed down all workshops', false],
                    ['Because glass bangles were banned in markets', false],
                    ['Because nobody liked evening lights', false],
                ],
            ],
            [
                'name' => 'What extra work grew as demand increased?',
                'description' => $passage1,
                'solution' => 'Extra hands helped pack and deliver colourful bangles across markets.',
                'options' => [
                    ['Packing and delivering colourful bangles across markets', true],
                    ['Digging deep stone wells in forests', false],
                    ['Building wooden boats for rivers', false],
                    ['Planting coconut trees on beaches', false],
                ],
            ],
            [
                'name' => 'How did the younger family member add fresh appeal to the craft?',
                'description' => $passage1,
                'solution' => 'A younger member of the family blended fresh patterns with classic shapes.',
                'options' => [
                    ['By blending fresh patterns with classic shapes', true],
                    ['By selling plastic toys instead of bangles', false],
                    ['By turning off all workshop lights', false],
                    ['By breaking old bangles into dust', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Craftspeople warmed glass in a furnace, shaped glowing rings, and cooled them carefully before adding bright _______ and patterns.',
                'description' => $passage1,
                'solution' => 'The passage states: "before adding bright colours and patterns."',
                'options' => [
                    ['colours', true],
                    ['pebbles', false],
                    ['feathers', false],
                    ['spoons', false],
                ],
            ],
            [
                'name' => 'True or False: Shoppers disliked the sparkling designs under evening lights.',
                'description' => $passage1,
                'solution' => 'False. Shoppers were delighted and admired the sparkling designs under evening lights.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'Where do many children keep part of their gift money instead of spending it all at once?',
                'description' => $passage2,
                'solution' => 'They keep part of their gift money in a safe spot or a bank savings account.',
                'options' => [
                    ['In a safe spot or a bank savings account', true],
                    ['On a busy playground bench', false],
                    ['Inside a muddy garden pot', false],
                    ['Under a loose stone on the road', false],
                ],
            ],
            [
                'name' => 'What is the small extra amount earned on money in a savings account called?',
                'description' => $passage2,
                'solution' => 'The small extra amount earned over time is called interest.',
                'options' => [
                    ['Interest', true],
                    ['Homework', false],
                    ['Postage', false],
                    ['Ticket', false],
                ],
            ],
            [
                'name' => 'What can a person do with money in a savings account?',
                'description' => $passage2,
                'solution' => 'A savings account allows deposits or withdrawals when needed while keeping money safe.',
                'options' => [
                    ['Make deposits or withdrawals when needed', true],
                    ['Grow mango trees inside the bank', false],
                    ['Turn rupees into glass bangles automatically', false],
                    ['Hide toys inside the cash register', false],
                ],
            ],
            [
                'name' => 'What good habit does saving steadily help build?',
                'description' => $passage2,
                'solution' => 'Saving steadily helps build good habits for the future.',
                'options' => [
                    ['Good habits for the future', true],
                    ['Forgetting schoolbooks', false],
                    ['Wasting clean water', false],
                    ['Sleeping all afternoon', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: Why is a savings account useful for saving money?',
                'description' => $passage2,
                'solution' => 'It keeps money safely and can earn interest over time.',
                'options' => [
                    ['It keeps money safely and can earn interest over time', true],
                    ['It turns paper money into flying birds', false],
                    ['It stops anyone from ever saving money', false],
                    ['It washes clothes automatically', false],
                ],
            ],
            [
                'name' => 'True or False: Interest is a reward or extra amount earned on saved money over time.',
                'description' => $passage2,
                'solution' => 'True. Money in a savings account earns a small extra amount called interest over time.',
                'options' => [
                    ['True', true],
                    ['False', false],
                ],
            ],

            // Section B — Past Perfect vs. Simple Past (Q13-Q20)
            [
                'name' => 'Identify the first action: "The crowd had dispersed when we reached the market."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Past Perfect (had + past participle) vs. Simple Past',
                'solution' => '"The crowd had dispersed" (Past Perfect) happened first before we reached the market.',
                'options' => [
                    ['The crowd had dispersed', true],
                    ['When we reached the market', false],
                ],
            ],
            [
                'name' => 'Identify the second action: "The crowd had dispersed when we reached the market."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Past Perfect vs. Simple Past',
                'solution' => '"we reached the market" (Simple Past) happened second, after the crowd had dispersed.',
                'options' => [
                    ['We reached the market', true],
                    ['The crowd had dispersed', false],
                ],
            ],
            [
                'name' => 'Identify the first action: "Shivangi had finished the portrait when I called her."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Past Perfect vs. Simple Past',
                'solution' => '"Shivangi had finished the portrait" (Past Perfect) happened first.',
                'options' => [
                    ['Shivangi had finished the portrait', true],
                    ['I called her', false],
                ],
            ],
            [
                'name' => 'Identify the second action: "When you rang the doorbell, I had switched off the TV."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Past Perfect vs. Simple Past',
                'solution' => '"you rang the doorbell" (Simple Past) happened second, after the TV had been switched off.',
                'options' => [
                    ['You rang the doorbell', true],
                    ['I had switched off the TV', false],
                ],
            ],
            [
                'name' => 'Identify the first action: "When we reached the cinema hall, the movie had ended."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Past Perfect vs. Simple Past',
                'solution' => '"the movie had ended" (Past Perfect) happened first, before we reached the hall.',
                'options' => [
                    ['The movie had ended', true],
                    ['We reached the cinema hall', false],
                ],
            ],
            [
                'name' => 'Identify the second action: "Samar had set the table when the phone rang."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Past Perfect vs. Simple Past',
                'solution' => '"the phone rang" (Simple Past) happened second, after Samar had set the table.',
                'options' => [
                    ['The phone rang', true],
                    ['Samar had set the table', false],
                ],
            ],
            [
                'name' => 'Fill in the past perfect verb: "Ananya _______ (complete) her schooling before she joined the workshop."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Past Perfect Tense',
                'solution' => 'Past perfect uses "had + past participle" -> "had completed".',
                'options' => [
                    ['had completed', true],
                    ['has completed', false],
                    ['was complete', false],
                    ['completes', false],
                ],
            ],
            [
                'name' => 'Does the first action in time always appear as the very first words on the page, or is it decided by meaning/sequence?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Past Perfect vs. Simple Past',
                'solution' => 'It is decided by meaning and tense sequence (Past Perfect marks the earlier action even if written second in the sentence).',
                'options' => [
                    ['It is decided by meaning and tense sequence', true],
                    ['It must always be the very first words on the page', false],
                ],
            ],

            // Section B — Capitalization & Punctuation (Q21-Q28)
            [
                'name' => 'Punctuate & capitalize: "the air was filled with the clinking of glass"',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Capitalization & Punctuation',
                'solution' => 'Start with a capital "T" and end the statement with a full stop (.).',
                'options' => [
                    ['The air was filled with the clinking of glass.', true],
                    ['the air was filled with the clinking of glass?', false],
                    ['The Air Was Filled With The Clinking Of Glass,', false],
                    ['the air was filled with the clinking of glass.', false],
                ],
            ],
            [
                'name' => 'Punctuate & capitalize: "on diwali night the streets of firozabad were lit with lamps and lights"',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Capitalization & Punctuation',
                'solution' => 'Capitalize "On", "Diwali", and "Firozabad", add a comma after the opening time phrase, and end with a full stop.',
                'options' => [
                    ['On Diwali night, the streets of Firozabad were lit with lamps and lights.', true],
                    ['on Diwali night the streets of firozabad were lit with lamps and lights.', false],
                    ['On diwali night, the streets of Firozabad were lit with lamps and lights?', false],
                    ['On Diwali Night The Streets Of Firozabad Were Lit With Lamps And Lights', false],
                ],
            ],
            [
                'name' => 'Punctuate & capitalize: "did ravi like ananya\'s new designs at first"',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Capitalization & Punctuation',
                'solution' => 'Capitalize "Did", "Ravi", and "Ananya\'s", and end the direct question with a question mark (?).',
                'options' => [
                    ["Did Ravi like Ananya's new designs at first?", true],
                    ["did ravi like ananya's new designs at first.", false],
                    ["Did Ravi like ananya's new designs at first.", false],
                    ["Did ravi like Ananya's new designs at first!", false],
                ],
            ],
            [
                'name' => 'Punctuate & capitalize: "ravi and ananya made a special collection for diwali"',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Capitalization & Punctuation',
                'solution' => 'Capitalize "Ravi", "Ananya", and "Diwali", and end the statement with a full stop (.).',
                'options' => [
                    ['Ravi and Ananya made a special collection for Diwali.', true],
                    ['ravi and ananya made a special collection for diwali.', false],
                    ['Ravi and Ananya made a special collection for diwali?', false],
                    ['Ravi And Ananya Made A Special Collection For Diwali,', false],
                ],
            ],
            [
                'name' => 'Punctuate & capitalize: "did the customers love the new bangles"',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Capitalization & Punctuation',
                'solution' => 'Capitalize "Did" and end the question with a question mark (?).',
                'options' => [
                    ['Did the customers love the new bangles?', true],
                    ['did the customers love the new bangles?', false],
                    ['Did the customers love the new bangles.', false],
                    ['Did the customers love the new bangles,', false],
                ],
            ],
            [
                'name' => 'Which mark ends a direct question?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Capitalization & Punctuation',
                'solution' => 'A direct question ends with a question mark (?).',
                'options' => [
                    ['Question mark (?)', true],
                    ['Comma (,)', false],
                    ['Full stop (.)', false],
                    ['Hyphen (-)', false],
                ],
            ],
            [
                'name' => 'Which word type should always start with a capital letter?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Capitalization & Punctuation',
                'solution' => 'Proper names like Diwali and Firozabad always start with a capital letter.',
                'options' => [
                    ['Proper names like Diwali and Firozabad', true],
                    ['Every preposition in a sentence', false],
                    ['Every adjective in the middle of a line', false],
                    ['Only the last word of a paragraph', false],
                ],
            ],
            [
                'name' => 'Where are commas often used in a sentence?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Capitalization & Punctuation',
                'solution' => 'Commas are used to separate items in a list or mark a pause between clauses.',
                'options' => [
                    ['To separate items in a list or pause a clause', true],
                    ['At the start of every single word', false],
                    ['Instead of a capital letter', false],
                    ['Only at the very end of a question', false],
                ],
            ],

            // Section B — Vocabulary, Indian Crafts & Word Associations (Q29-Q36)
            [
                'name' => 'What are "artisans"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary & Indian Crafts',
                'solution' => '"artisans" are skilled craftspeople who make things by hand.',
                'options' => [
                    ['Skilled craftspeople who make things by hand', true],
                    ['Deep ocean trenches', false],
                    ['Fast passenger trains', false],
                    ['Plastic water bottles', false],
                ],
            ],
            [
                'name' => 'What is a "furnace"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary & Indian Crafts',
                'solution' => 'A "furnace" is an enclosed structure or oven heated to very high temperatures.',
                'options' => [
                    ['An enclosed structure or oven heated to very high temperatures', true],
                    ['A pair of soft slippers', false],
                    ['A cool wooden bench', false],
                    ['A glass bangle box', false],
                ],
            ],
            [
                'name' => 'What does "clinking" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary & Indian Crafts',
                'solution' => '"clinking" is a light, sharp ringing sound like glass or metal touching.',
                'options' => [
                    ['A light, sharp ringing sound like glass or metal touching', true],
                    ['Sleeping soundly all day', false],
                    ['Roaring like ocean waves', false],
                    ['Painting a brick wall', false],
                ],
            ],
            [
                'name' => 'What does "floral patterns" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary & Indian Crafts',
                'solution' => '"floral patterns" are decorative designs made with flower shapes.',
                'options' => [
                    ['Designs made with flower shapes', true],
                    ['Broken plastic spoons', false],
                    ['Plain black squares', false],
                    ['Heavy iron chains', false],
                ],
            ],
            [
                'name' => 'Which Indian state/region is Madhubani painting famously associated with?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Indian Crafts',
                'solution' => 'Madhubani painting is famously associated with Bihar (Mithila region).',
                'options' => [
                    ['Bihar (Mithila region)', true],
                    ['Antarctica', false],
                    ['Sahara Desert', false],
                    ['North Pole', false],
                ],
            ],
            [
                'name' => 'Which Indian state is the Paithani saree famously associated with?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Indian Crafts',
                'solution' => 'The Paithani saree is a celebrated traditional handwoven craft of Maharashtra.',
                'options' => [
                    ['Maharashtra', true],
                    ['A desert cactus', false],
                    ['Deep-sea diving', false],
                    ['Iceberg carving', false],
                ],
            ],
            [
                'name' => 'Which Indian state is Phulkari embroidery famously associated with?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Indian Crafts',
                'solution' => 'Phulkari embroidery is famously associated with Punjab.',
                'options' => [
                    ['Punjab', true],
                    ['Deep-sea diving', false],
                    ['Moon craters', false],
                    ['Antarctica', false],
                ],
            ],
            [
                'name' => 'Which park/sculpture garden in Chandigarh uses recycled materials and broken ceramics/bangles?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Indian Crafts & Landmarks',
                'solution' => 'The Rock Garden of Chandigarh (created by Nek Chand) uses recycled materials, tiles, ceramics, and bangles.',
                'options' => [
                    ['Rock Garden', true],
                    ['Moon Crater', false],
                    ['Sahara Park', false],
                    ['Ice Cave', false],
                ],
            ],

            // Section B — Associated Words & Sweet-Making Sequence (Q37-Q42)
            [
                'name' => 'Choose a word closely associated with "Joy" (other than sweets):',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Associated Words & Sweet-Making Sequence',
                'solution' => '"laughter" (along with celebration and smile) is closely associated with joy.',
                'options' => [
                    ['laughter', true],
                    ['gloom', false],
                    ['sadness', false],
                    ['anger', false],
                ],
            ],
            [
                'name' => 'Choose a word closely associated with "Festivals":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Associated Words',
                'solution' => '"lights" (along with music and family) is closely associated with festivals.',
                'options' => [
                    ['lights', true],
                    ['homework', false],
                    ['loneliness', false],
                    ['quarrel', false],
                ],
            ],
            [
                'name' => 'In the sweet-making recipe steps, what happens first?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sweet-Making Sequence',
                'solution' => 'First, flour (besan) is roasted gently in a pan before sugar/ghee and shaping.',
                'options' => [
                    ['Roasting flour in a pan', true],
                    ['Sprinkling chopped nuts on top', false],
                    ['Packing the sweets into gift boxes', false],
                    ['Serving the laddus to guests', false],
                ],
            ],
            [
                'name' => 'In the sweet-making recipe steps, what happens last?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sweet-Making Sequence',
                'solution' => 'Decorating each laddu with a sprinkle of chopped nuts happens last, after shaping round balls.',
                'options' => [
                    ['Decorating each laddu with a sprinkle of chopped nuts', true],
                    ['Roasting flour in a dry pan', false],
                    ['Melting ghee in the pan', false],
                    ['Buying flour from the market', false],
                ],
            ],
            [
                'name' => 'What does "elements" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary',
                'solution' => '"elements" means the parts, features, or ingredients that make up something.',
                'options' => [
                    ['Parts or features that make up something', true],
                    ['Heavy rainstorms', false],
                    ['Broken glass bangles', false],
                    ['Wooden chairs', false],
                ],
            ],
            [
                'name' => 'What does "interest" (in banking/savings) mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary',
                'solution' => 'In banking/savings, "interest" is extra money earned on savings over time.',
                'options' => [
                    ['Extra money earned on savings over time', true],
                    ['A wooden chair', false],
                    ['A clay piggy bank', false],
                    ['A loud festival drum', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'Celebrating a Recent Festival: Which short paragraph describes celebrating a festival with special food, family/friends, lights or rituals, and your feelings?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Questions 43–50)',
                'solution' => 'A strong Grade 5 paragraph covers the festival, family/friends, lights/food, and warm feelings clearly.',
                'options' => [
                    ['Last month, my family celebrated Diwali together. We lit earthen diyas along the porch and wore bright new clothes. My grandmother made sweet laddus while friends visited. The glowing lights made me feel grateful and happy.', true],
                    ['Diwali diya laddu porch.', false],
                    ['Nobody ever lights lamps or eats sweets during festivals.', false],
                    ['Yesterday I forgot my blue pencil box.', false],
                ],
            ],
            [
                'name' => 'Rock Garden of Chandigarh: Which short paragraph accurately describes sculptures made from recycled materials, tiles, or bangles at the Rock Garden?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Rock Garden of Chandigarh',
                'solution' => 'It accurately describes Nek Chand’s Rock Garden in Chandigarh and how recycled bangles, tiles, and ceramics became art.',
                'options' => [
                    ['The Rock Garden in Chandigarh was created by Nek Chand using recycled materials. Broken tiles, ceramics, and colourful glass bangles became lifelike sculptures of dancers and animals. Walking past its waterfalls feels magical.', true],
                    ['The Rock Garden is a desert filled only with plastic bags.', false],
                    ['Chandigarh bangle tile bird.', false],
                    ['Broken glass cannot be used for art anywhere.', false],
                ],
            ],
            [
                'name' => 'Modern + Traditional Bangle Ideas: Which three-sentence response shares what new colours or patterns you would add to make traditional bangles attractive?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Modern + Traditional Bangles',
                'solution' => 'It blends traditional glass craft with fresh, imaginative colours and patterns.',
                'options' => [
                    ['To make traditional bangles more attractive, I would blend peacock-blue glass with tiny golden stars. I would also design rainbow-striped sets with floral borders. Mixing classic shapes with bright colours keeps the craft alive.', true],
                    ['Bangle blue gold rainbow.', false],
                    ['I would paint every bangle plain mud-grey with zero shine.', false],
                    ['Traditional crafts should never try any new patterns.', false],
                ],
            ],
            [
                'name' => 'Something I Created Proudly: Which three-sentence response writes about a drawing, craft, story, or project you made that made you feel happy and proud?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Something I Created Proudly',
                'solution' => 'It uses three clear sentences describing the handmade creation, the effort involved, and pride in finishing it.',
                'options' => [
                    ['Last week, I created a colourful greeting card using dried leaves, bright paper, and neat hand lettering. It took patience to arrange every leaf without tearing it. When my parents smiled and hung it on our wall, I felt happy and proud.', true],
                    ['Card leaf paper wall.', false],
                    ['I threw away all my art supplies and made nothing.', false],
                    ['Creating crafts never makes anyone feel proud.', false],
                ],
            ],
            [
                'name' => 'Local Festival Market List: Which response lists four things people buy from local markets during festivals and adds one sentence about the festive mood?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Local Festival Market List',
                'solution' => 'It lists four authentic festive market items and captures the joyful market atmosphere.',
                'options' => [
                    ['Items bought: earthen diyas, marigold garlands, colourful glass bangles, and boxes of sweets. Festive mood: The bustling market glows with bright lights, cheerful music, and smiling families shopping together.', true],
                    ['Items bought: iron chains, dry mud, snowballs, and bricks.', false],
                    ['Diya garland bangle sweet.', false],
                    ['Markets are always completely empty during festivals.', false],
                ],
            ],
            [
                'name' => 'Craft in My State / Region: Which three-sentence response writes about a craft, weaving, embroidery, or festival tradition from your state or region?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Craft in My State / Region',
                'solution' => 'It highlights a real regional craft (Madhubani / Phulkari / Paithani / pottery) and explains its cultural value.',
                'options' => [
                    ['Madhubani painting is a famous folk art from Bihar known for bright natural colours and fine lines. Artists draw scenes of nature, peacocks, flowers, and village festivals. Each painting preserves local stories and showcases patience and skill.', true],
                    ['Madhubani peacock flower Bihar.', false],
                    ['No state in India has any traditional craft or weaving.', false],
                    ['Traditional crafts are made by robots underwater.', false],
                ],
            ],
            [
                'name' => 'Saving Money & Bank Accounts: Which three-sentence response explains how a savings account or gullak helps people save and earn interest?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Saving Money & Bank Accounts',
                'solution' => 'It clearly explains regular saving in a gullak/savings account, safety, and earning interest over time.',
                'options' => [
                    ['Putting coins into a gullak builds the habit of saving regularly. Depositing savings in a bank account keeps money safe and earns extra money called interest over time. Steady saving helps families prepare for the future.', true],
                    ['Gullak coin bank interest.', false],
                    ['Spending every rupee immediately earns bank interest.', false],
                    ['Savings accounts lock money away forever.', false],
                ],
            ],
            [
                'name' => 'A Book or Poem I Enjoyed: Which short paragraph names a book title or poem you liked and explains why you enjoyed reading it?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: A Book or Poem I Enjoyed',
                'solution' => 'It clearly names a book/poem and gives thoughtful reasons why it was enjoyable.',
                'options' => [
                    ['I really enjoyed reading the poem "The Rainbow" by Christina Rossetti. It compares boats on rivers and ships on seas with colourful clouds and rainbows in the sky. Its gentle rhythm and vivid pictures made me imagine nature with wonder.', true],
                    ['Rainbow poem cloud river.', false],
                    ['I disliked every book and poem I have ever seen.', false],
                    ['Books have zero words or stories inside them.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Glass Bangles, Assessment',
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
