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

class Class6Chapter5CultureAndTraditionSeeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("Culture and Tradition, Assessment") under CBSE/NCERT -> Class 6 -> English -> Chapter 5: Culture and Tradition.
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
                'name' => 'Chapter 5: Culture and Tradition',
                'subject_id' => $subject->id,
                'standard_id' => $standard->id,
            ],
            ['syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (Questions 1–6)\n"
            .'During a school cultural fair, students set up corners showcasing handicrafts from across the country. '
            .'Ananya explained how artisans in her region shape clean coconut shells, smooth them carefully, attach a steady base, and polish them to a soft shine for bowls and small keepsakes. '
            .'Nearby, Karthik showed painted wooden figures of bullocks and village life, explaining how artists join carved pieces and colour them with bright dyes.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'When spring winds blew across the open meadow, bright paper kites danced above the trees with long fluttering tails. '
            .'Looking up, Dev imagined sailing lightly on the breeze and watching rooftops and gardens shrink below him. '
            .'Beside him, his younger sister held the wooden reel steady and laughed as the kite climbed higher into the clear blue sky.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'Where did the students showcase handicrafts in this passage?',
                'description' => $passage1,
                'solution' => 'Students set up corners showcasing handicrafts at a school cultural fair.',
                'options' => [
                    ['At a school cultural fair', true],
                    ['Inside a railway station', false],
                    ['On top of a hospital roof', false],
                    ['In a quiet forest cave', false],
                ],
            ],
            [
                'name' => 'What steps did Ananya explain for shaping and finishing coconut shell items?',
                'description' => $passage1,
                'solution' => 'Artisans shape clean coconut shells, smooth them carefully, attach a steady base, and polish them to a soft shine.',
                'options' => [
                    ['Shape clean shells, smooth them, attach a steady base, and polish them', true],
                    ['Melt plastic bottles and pour them into metal moulds', false],
                    ['Paint glass sheets and bake them in a kiln', false],
                    ['Carve iron rods and coat them with grey cement', false],
                ],
            ],
            [
                'name' => 'What kinds of wooden figures did Karthik show nearby?',
                'description' => $passage1,
                'solution' => 'Karthik showed painted wooden figures of bullocks and village life.',
                'options' => [
                    ['Painted wooden figures of bullocks and village life', true],
                    ['Modern glass skyscrapers and rockets', false],
                    ['Plastic dinosaurs and submarines', false],
                    ['Iron bicycles and trains', false],
                ],
            ],
            [
                'name' => 'How do artists finish the wooden figures according to Karthik?',
                'description' => $passage1,
                'solution' => 'Artists join carved pieces and colour them with bright dyes.',
                'options' => [
                    ['By joining carved pieces and colouring them with bright dyes', true],
                    ['By burying them under wet sand overnight', false],
                    ['By wrapping them in silver foil only', false],
                    ['By leaving them uncarved in mud water', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Ananya attached a steady _______ so the coconut shell craft could stand firmly.',
                'description' => $passage1,
                'solution' => 'The passage states: "attach a steady base, and polish them to a soft shine".',
                'options' => [
                    ['base', true],
                    ['tail', false],
                    ['kite', false],
                    ['reel', false],
                ],
            ],
            [
                'name' => "True or False: Karthik's wooden figures showed only modern skyscrapers.",
                'description' => $passage1,
                'solution' => 'False. They showed bullocks and village life.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'Where were the paper kites flying in this passage?',
                'description' => $passage2,
                'solution' => 'Bright paper kites danced above the trees across the open meadow.',
                'options' => [
                    ['Above the trees in an open meadow', true],
                    ['Inside a dark underground tunnel', false],
                    ['Under the kitchen dining table', false],
                    ['On the floor of a classroom', false],
                ],
            ],
            [
                'name' => 'What did Dev imagine doing as he looked up at the kites?',
                'description' => $passage2,
                'solution' => 'Dev imagined sailing lightly on the breeze and watching rooftops and gardens shrink below him.',
                'options' => [
                    ['Sailing lightly on the breeze and watching rooftops and gardens shrink below him', true],
                    ['Diving deep underwater with octopuses', false],
                    ['Sleeping quietly inside a hollow oak trunk', false],
                    ['Painting bicycles red and green', false],
                ],
            ],
            [
                'name' => "What was Dev's younger sister doing beside him?",
                'description' => $passage2,
                'solution' => 'His younger sister held the wooden reel steady and laughed.',
                'options' => [
                    ['Holding the wooden reel steady and laughing', true],
                    ['Reading a thick dictionary under a bench', false],
                    ['Planting neem saplings near the gate', false],
                    ['Walking back home alone in silence', false],
                ],
            ],
            [
                'name' => 'What did the kite do as the breeze blew?',
                'description' => $passage2,
                'solution' => 'The kite climbed higher into the clear blue sky.',
                'options' => [
                    ['It climbed higher into the clear blue sky', true],
                    ['It sank into a muddy pond', false],
                    ['It tore into pieces before lifting off', false],
                    ['It stayed glued to the grass', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: Why did the kites look lively in the sky?',
                'description' => $passage2,
                'solution' => 'Spring winds lifted them with long fluttering tails.',
                'options' => [
                    ['Spring winds lifted them with long fluttering tails', true],
                    ['They were glued onto a wooden board', false],
                    ['There was no wind anywhere in the meadow', false],
                    ['They were tied down with heavy iron chains', false],
                ],
            ],
            [
                'name' => 'True or False: Dev wanted to look down at rooftops and gardens from high above.',
                'description' => $passage2,
                'solution' => 'True. Dev imagined sailing on the breeze and watching rooftops and gardens shrink below him.',
                'options' => [
                    ['True', true],
                    ['False', false],
                ],
            ],

            // Section B — Culture, Crafts & Festival Vocabulary (Q13-Q20)
            [
                'name' => 'Complete the word with missing vowels: f _ l k  _ r t (traditional art of the people)',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Culture, Crafts & Festival Vocabulary',
                'solution' => 'Filling in "o" and "a" gives "folk art".',
                'options' => [
                    ['folk art', true],
                    ['falk ert', false],
                    ['filk ort', false],
                    ['fulk urt', false],
                ],
            ],
            [
                'name' => 'Complete the word with missing vowels: f _ s t _ v _ l s (joyful celebrations)',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Culture, Crafts & Festival Vocabulary',
                'solution' => 'Filling in "e", "i", and "a" gives "festivals".',
                'options' => [
                    ['festivals', true],
                    ['fastivols', false],
                    ['fistavels', false],
                    ['fostivuls', false],
                ],
            ],
            [
                'name' => 'Which art form uses white rice flour paste on brick-red clay-coated walls and floors?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Indian Folk Crafts',
                'solution' => 'Aipan (from Uttarakhand) uses white rice flour paste on brick-red clay-coated surfaces.',
                'options' => [
                    ['Aipan', true],
                    ['Dhokra', false],
                    ['Phulkari', false],
                    ['Kondapalli', false],
                ],
            ],
            [
                'name' => 'Which ancient metal craft uses clay, wax, and melted brass?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Indian Folk Crafts',
                'solution' => 'Dhokra is an ancient lost-wax metal craft using clay, wax, and melted brass.',
                'options' => [
                    ['Dhokra', true],
                    ['Coconut shell craft', false],
                    ['Aipan', false],
                    ['Origami', false],
                ],
            ],
            [
                'name' => 'Which festival in January is celebrated with kite flying in many parts of India?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Festivals',
                'solution' => 'Makar Sankranti (also celebrated as Uttarayan in Gujarat) is famous for January kite flying.',
                'options' => [
                    ['Makar Sankranti / Uttarayan', true],
                    ['Christmas', false],
                    ['Holi', false],
                    ['Raksha Bandhan', false],
                ],
            ],
            [
                'name' => 'Name one type of kite besides a diamond-shaped kite:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Kites Vocabulary',
                'solution' => 'A box kite (along with delta, parafoil, and rokkaku kites) is a well-known kite type.',
                'options' => [
                    ['box kite', true],
                    ['wooden chair', false],
                    ['brick wall', false],
                    ['clay pot', false],
                ],
            ],
            [
                'name' => 'Which part of a kite is the thin, fluttering strip at the bottom?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Kites Vocabulary',
                'solution' => 'The thin, fluttering strip attached at the bottom for balance is the "tail".',
                'options' => [
                    ['tail', true],
                    ['nose', false],
                    ['reel', false],
                    ['frame', false],
                ],
            ],
            [
                'name' => 'Which national monument in New Delhi honours brave soldiers?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: National Monuments',
                'solution' => 'The National War Memorial in New Delhi honours brave Indian soldiers.',
                'options' => [
                    ['National War Memorial', true],
                    ['Gateway of India', false],
                    ['Charminar', false],
                    ['Hawa Mahal', false],
                ],
            ],

            // Section B — Sequence Words & Simple Present Tense (Q21-Q26)
            [
                'name' => 'Choose a sequence word for the start of a process:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sequence Words & Simple Present Tense',
                'solution' => '"First" introduces the beginning step of a process.',
                'options' => [
                    ['First', true],
                    ['Finally', false],
                    ['Lastly', false],
                    ['Afterwards', false],
                ],
            ],
            [
                'name' => 'Choose a sequence word for the end of a process:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sequence Words',
                'solution' => '"Finally" marks the last step at the end of a process.',
                'options' => [
                    ['Finally', true],
                    ['Next', false],
                    ['First', false],
                    ['Then', false],
                ],
            ],
            [
                'name' => 'Fill in the present tense verb: She _______ (draw / draws) neat geometric patterns every morning.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Simple Present Tense (-s/-es Rule)',
                'solution' => 'Singular subject "She" takes "-s" -> "draws".',
                'options' => [
                    ['draws', true],
                    ['draw', false],
                    ['drawing', false],
                    ['drew', false],
                ],
            ],
            [
                'name' => 'Fill in the present tense verb: They _______ (celebrate / celebrates) harvest festivals together.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Simple Present Tense',
                'solution' => 'Plural subject "They" takes the base verb without "-s" -> "celebrate".',
                'options' => [
                    ['celebrate', true],
                    ['celebrates', false],
                    ['celebrating', false],
                    ['is celebrate', false],
                ],
            ],
            [
                'name' => 'Fill in the present tense verb: He _______ (tell / tells) an interesting folk tale every evening.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Simple Present Tense',
                'solution' => 'Singular subject "He" takes "-s" -> "tells".',
                'options' => [
                    ['tells', true],
                    ['tell', false],
                    ['telling', false],
                    ['telled', false],
                ],
            ],
            [
                'name' => 'Fill in the present tense verb: We _______ (practise / practises) folk songs in the music room.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Simple Present Tense',
                'solution' => 'Plural subject "We" takes the base verb without "-s" -> "practise".',
                'options' => [
                    ['practise', true],
                    ['practises', false],
                    ['practising', false],
                    ['is practise', false],
                ],
            ],

            // Section B — Synonyms, Antonyms & Quantifiers (Q27-Q34)
            [
                'name' => 'Choose a synonym for "tiny":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Synonyms, Antonyms & Quantifiers',
                'solution' => '"small" means little in size, making it a synonym for "tiny".',
                'options' => [
                    ['small', true],
                    ['huge', false],
                    ['giant', false],
                    ['wide', false],
                ],
            ],
            [
                'name' => 'Choose a synonym for "tough":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Synonyms',
                'solution' => '"difficult" (hard to do) is a synonym for "tough".',
                'options' => [
                    ['difficult', true],
                    ['easy', false],
                    ['soft', false],
                    ['simple', false],
                ],
            ],
            [
                'name' => 'Choose an antonym for "quiet":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Antonyms',
                'solution' => '"noisy" is opposite in meaning to "quiet".',
                'options' => [
                    ['noisy', true],
                    ['silent', false],
                    ['calm', false],
                    ['peaceful', false],
                ],
            ],
            [
                'name' => 'Choose an antonym for "wonderful":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Antonyms',
                'solution' => '"terrible" is opposite in meaning to "wonderful".',
                'options' => [
                    ['terrible', true],
                    ['fantastic', false],
                    ['lovely', false],
                    ['delightful', false],
                ],
            ],
            [
                'name' => 'Choose the right quantifier: There were _______ (many / much) colourful kites in the sky.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Quantifiers',
                'solution' => '"kites" is a countable plural noun, so we use "many".',
                'options' => [
                    ['many', true],
                    ['much', false],
                    ['a little', false],
                    ['less', false],
                ],
            ],
            [
                'name' => 'Choose the right quantifier: How _______ (much / many) milk is left in the jug?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Quantifiers',
                'solution' => '"milk" is an uncountable noun, so we use "much".',
                'options' => [
                    ['much', true],
                    ['many', false],
                    ['a few', false],
                    ['several', false],
                ],
            ],
            [
                'name' => 'Choose the right quantifier: I need _______ (a little / a few) time to finish my drawing.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Quantifiers',
                'solution' => '"time" is an uncountable noun, so we use "a little".',
                'options' => [
                    ['a little', true],
                    ['a few', false],
                    ['many', false],
                    ['several', false],
                ],
            ],
            [
                'name' => 'Choose the right quantifier: She picked _______ (a few / much) wildflowers near the path.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Quantifiers',
                'solution' => '"wildflowers" is a countable plural noun, so we use "a few".',
                'options' => [
                    ['a few', true],
                    ['much', false],
                    ['a little', false],
                    ['little', false],
                ],
            ],

            // Section B — Poetic Devices, Cinquain & Communication Checks (Q35-Q42)
            [
                'name' => 'Comparing kites to "coloured birds" using "like" is a _______.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Poetic Devices & Cinquain',
                'solution' => 'A comparison using "like" or "as" is called a simile.',
                'options' => [
                    ['simile', true],
                    ['alliteration', false],
                    ['riddle', false],
                    ['synonym', false],
                ],
            ],
            [
                'name' => 'Using words starting with the same consonant sound—such as "big bright blue bag"—is called _______.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Poetic Devices',
                'solution' => 'Repeating the same starting consonant sound in nearby words is alliteration.',
                'options' => [
                    ['alliteration', true],
                    ['a homophone', false],
                    ['a simile', false],
                    ['a cinquain', false],
                ],
            ],
            [
                'name' => 'A five-line poem describing a subject with a set word pattern is called a _______.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Poetic Forms',
                'solution' => 'A 5-line poem following a 1-2-3-2-1 word pattern is called a "cinquain".',
                'options' => [
                    ['cinquain', true],
                    ['riddle', false],
                    ['diary', false],
                    ['letter', false],
                ],
            ],
            [
                'name' => 'Does a Yes/No question like "Did you enjoy the craft fair?" usually end with a rising or falling tone?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Intonation',
                'solution' => 'Yes/No questions normally end with a rising tone (rising intonation).',
                'options' => [
                    ['Rising tone', true],
                    ['Falling tone', false],
                ],
            ],
            [
                'name' => 'Fill in the right quantifier: We saw _______ (some / much) bright mirrors on the embroidered cloth.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Quantifiers',
                'solution' => '"some" works naturally in positive sentences with countable plural nouns ("some bright mirrors").',
                'options' => [
                    ['some', true],
                    ['much', false],
                    ['a little', false],
                    ['little', false],
                ],
            ],
            [
                'name' => 'Fill in the right quantifier: He did not have _______ (much / many) energy left after the long walk.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Quantifiers',
                'solution' => '"energy" is an uncountable noun, so we use "much" in this negative sentence.',
                'options' => [
                    ['much', true],
                    ['many', false],
                    ['a few', false],
                    ['several', false],
                ],
            ],
            [
                'name' => 'Which state is Ila Sachani associated with in her inspiring journey of embroidery with her feet?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Inspiring Stories',
                'solution' => 'Ila Sachani is from Gujarat (Bhavnagar) and mastered Kathiawar embroidery with her feet.',
                'options' => [
                    ['Gujarat', true],
                    ['Tamil Nadu', false],
                    ['Assam', false],
                    ['Goa', false],
                ],
            ],
            [
                'name' => 'What does the word "biodegradable" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Environment Vocabulary',
                'solution' => '"biodegradable" means able to break down naturally without harming the environment.',
                'options' => [
                    ['Able to break down naturally without harming the environment', true],
                    ['Made of heavy iron', false],
                    ['Impossible to bend or paint', false],
                    ['Lasting forever as plastic waste', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'Favourite Folk Art or Craft: Which response best explains which traditional art or craft you like most and why?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Questions 43–50)',
                'solution' => 'It names a real Indian folk craft (Aipan / Madhubani / Dhokra) and explains its materials, beauty, and cultural value.',
                'options' => [
                    ['I really admire Aipan folk art from Uttarakhand. Artists paint neat geometric patterns with white rice paste on brick-red clay surfaces. I love how natural, eco-friendly materials turn doorways into welcoming art during festivals.', true],
                    ['Aipan floor paste wall.', false],
                    ['Folk arts are boring and use only plastic sheets.', false],
                    ['Yesterday I bought a new red schoolbag.', false],
                ],
            ],
            [
                'name' => 'Steps in a Process: Which four-sentence response clearly uses sequence words (First, Next, Then, Finally) to explain making something step by step?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Process Writing',
                'solution' => 'It uses First, Next, Then, and Finally in logical order with clear instructions.',
                'options' => [
                    ['First, cut a clean diamond shape from light coloured paper. Next, glue two thin bamboo sticks across the back in a cross. Then, tie a strong string near the centre and attach a long paper tail. Finally, take your kite to an open field and fly it!', true],
                    ['First sleep. Next forget. Then lose paper. Finally cry.', false],
                    ['Paper stick string tail.', false],
                    ['Kites never need string, paper, or wind.', false],
                ],
            ],
            [
                'name' => 'Imagining You Are a Kite: Which response from the point of view of a kite describes its colours, movement in the wind, and a message for people?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: First-Person Creative Writing',
                'solution' => 'It uses first person ("I"), vivid colours, wind motion, and an uplifting message for readers.',
                'options' => [
                    ['I am a bright orange and blue kite with a long fluttering ribbon tail. When the morning breeze lifts me, I dance above green treetops and wave at cheerful children below. Stay hopeful and keep reaching higher, no matter which way the wind blows!', true],
                    ['Kite orange tree breeze.', false],
                    ['I hate wind and prefer staying locked inside a dark box.', false],
                    ['Kites live underwater with jellyfish.', false],
                ],
            ],
            [
                'name' => 'Cinquain Poem: Which 5-line cinquain follows the exact pattern (Line 1: 1 noun; Line 2: 2 describing words; Line 3: 3 action words; Line 4: 2 words describing action; Line 5: 1 synonym)?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Cinquain Poem',
                'solution' => 'It strictly follows the 1-2-3-2-1 cinquain structure on "Kite".',
                'options' => [
                    ['Kite / Bright, light / Flying, dancing, soaring / Free, high / Bird', true],
                    ['I saw a kite flying in the sky yesterday with my sister.', false],
                    ['Kite / Kite / Kite / Kite / Kite', false],
                    ['Apple, banana, mango, orange, grape.', false],
                ],
            ],
            [
                'name' => 'Describing Handmade Artwork: Which four-sentence response with a title describes a simple craft made from leaves, paper, or cardboard?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Handmade Artwork',
                'solution' => 'It has a clear title, names natural/reused materials, and describes the finished artwork warmly.',
                'options' => [
                    ['Title: My Autumn Leaf Owl. I collected fallen golden and brown leaves from our garden path. Using recycled cardboard, I arranged big round leaves for the body and tiny ones for wings. Hanging it near my desk reminds me to reuse nature’s gifts!', true],
                    ['Owl leaf garden desk.', false],
                    ['I glued broken plastic bottles to my bedroom window.', false],
                    ['Fallen leaves cannot be used in crafts.', false],
                ],
            ],
            [
                'name' => 'Yes/No Questions for an Artist: Which pair gives two polite Yes/No questions to ask an artist or craftsperson about their work?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Yes/No Questions',
                'solution' => 'Both questions begin with auxiliary verbs ("Did", "Do") expecting a Yes/No answer and relate to craftwork.',
                'options' => [
                    ['1. Did you learn this traditional craft from someone in your family? 2. Do you use natural, eco-friendly colours in your artwork?', true],
                    ['1. What is your name? 2. Where do you live?', false],
                    ['1. Craft family colour? 2. Work art?', false],
                    ['1. Why did you paint this? 2. How long did it take?', false],
                ],
            ],
            [
                'name' => 'Honouring Courage & Service: Which three-sentence response shares what inspires you about brave soldiers or determined artists who overcome challenges?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Honouring Courage & Service',
                'solution' => 'It highlights courage, perseverance through hardship, and gratitude for soldiers and determined artists like Ila Sachani.',
                'options' => [
                    ['Brave soldiers protect our country in freezing snow and scorching heat so citizens can live safely. Similarly, determined artists like Ila Sachani overcome physical hardships with patience and skill. Their courage inspires us never to quit.', true],
                    ['Soldier artist snow heat.', false],
                    ['Overcoming challenges requires zero patience or courage.', false],
                    ['Nobody should admire brave people or artists.', false],
                ],
            ],
            [
                'name' => 'Unity in Diversity: Which three-sentence response explains why learning about different states, languages, and traditions brings people closer?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Unity in Diversity',
                'solution' => 'It shows how appreciating diverse crafts, festivals, and languages builds mutual respect and national unity.',
                'options' => [
                    ['Learning about different states, crafts, and festivals shows how rich and colourful India is. When we enjoy each other’s songs, foods, and languages, respect and friendship grow naturally. Understanding our diversity keeps us united as one family.', true],
                    ['State craft festival language.', false],
                    ['People should only ever learn about their own street.', false],
                    ['Differences always keep neighbours far apart.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Culture and Tradition, Assessment',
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
