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

class Class6Chapter5CultureAndTraditionAssessment1Seeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("Culture and Tradition, Assessment-1") under CBSE/NCERT -> Class 6 -> English -> Chapter 5: Culture and Tradition.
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
            .'At a regional craft exhibition, Meera watched artisans weave bright threads and stitch small shiny mirrors onto dark cloth in neat geometric patterns. '
            .'She also saw how a simple piece of wood could be carved, joined smoothly, and painted with natural colours. '
            .'Watching their steady hands made Meera admire how patience keeps old traditions alive.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'During a breezy afternoon, Rohan launched a red-and-yellow kite with a long tail that twirled in the wind. '
            .'As the kite soared higher, Rohan felt as light as a leaf drifting across the sky. '
            .'Friends gathered nearby watched the colourful kite spin and dip until evening shadows lengthened across the field.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'Where did Meera observe the craftwork in this passage?',
                'description' => $passage1,
                'solution' => 'Meera observed the craftwork at a regional craft exhibition.',
                'options' => [
                    ['At a regional craft exhibition', true],
                    ['Inside a railway tunnel', false],
                    ['On a wooden fishing boat', false],
                    ['In a quiet classroom library', false],
                ],
            ],
            [
                'name' => 'What details did Meera notice on the dark embroidered cloth?',
                'description' => $passage1,
                'solution' => 'She saw artisans weave bright threads and stitch small shiny mirrors in neat geometric patterns.',
                'options' => [
                    ['Bright threads and small shiny mirrors stitched in neat geometric patterns', true],
                    ['Heavy iron chains and plastic buttons', false],
                    ['Mud footprints and dry leaves', false],
                    ['Plain black ink without any colour', false],
                ],
            ],
            [
                'name' => 'How was the piece of wood prepared and finished?',
                'description' => $passage1,
                'solution' => 'The piece of wood was carved, joined smoothly, and painted with natural colours.',
                'options' => [
                    ['Carved, joined smoothly, and painted with natural colours', true],
                    ['Frozen in water and wrapped in foil', false],
                    ['Burned in a furnace and poured into moulds', false],
                    ['Broken into splinters and left unpainted', false],
                ],
            ],
            [
                'name' => "What did Meera admire after watching the artisans' steady hands?",
                'description' => $passage1,
                'solution' => 'Watching their steady hands made Meera admire how patience keeps old traditions alive.',
                'options' => [
                    ['How patience keeps old traditions alive', true],
                    ['How fast machines replace all handwork', false],
                    ['How easy it is to carve wood in two seconds', false],
                    ['How mirrors can be broken into sand', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Small shiny _______ were stitched onto dark cloth in neat geometric patterns.',
                'description' => $passage1,
                'solution' => 'The passage states: "stitch small shiny mirrors onto dark cloth in neat geometric patterns."',
                'options' => [
                    ['mirrors', true],
                    ['pebbles', false],
                    ['bells', false],
                    ['feathers', false],
                ],
            ],
            [
                'name' => 'True or False: Meera felt that patience was unnecessary for traditional crafts.',
                'description' => $passage1,
                'solution' => 'False. Watching their steady hands made her admire how patience keeps old traditions alive.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => "What colours did Rohan's kite have, and what did its tail do?",
                'description' => $passage2,
                'solution' => 'Rohan launched a red-and-yellow kite with a long tail that twirled in the wind.',
                'options' => [
                    ['It was red-and-yellow, and its long tail twirled in the wind', true],
                    ['It was pitch black, and its tail sank in mud', false],
                    ['It was snow white with no tail at all', false],
                    ['It was green-and-grey and stayed motionless on a bench', false],
                ],
            ],
            [
                'name' => 'How did Rohan feel as the kite soared higher?',
                'description' => $passage2,
                'solution' => 'Rohan felt as light as a leaf drifting across the sky.',
                'options' => [
                    ['As light as a leaf drifting across the sky', true],
                    ['Tired and grumpy in the hot sun', false],
                    ['Frightened of the open meadow', false],
                    ['Sleepy and ready for bed at noon', false],
                ],
            ],
            [
                'name' => "What did Rohan's friends do as the afternoon went on?",
                'description' => $passage2,
                'solution' => 'Friends gathered nearby watched the colourful kite spin and dip.',
                'options' => [
                    ['They watched the colourful kite spin and dip', true],
                    ['They walked away indoors immediately', false],
                    ['They hid behind a stone wall crying', false],
                    ['They cut the kite string with scissors', false],
                ],
            ],
            [
                'name' => 'When did the scene wind down?',
                'description' => $passage2,
                'solution' => 'It continued until evening shadows lengthened across the field.',
                'options' => [
                    ['When evening shadows lengthened across the field', true],
                    ['Right before sunrise', false],
                    ['At midnight in a rainstorm', false],
                    ['After two minutes in the morning', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: What made the kite rise and twirl in the afternoon?',
                'description' => $passage2,
                'solution' => 'A breezy afternoon wind lifted and twirled the kite.',
                'options' => [
                    ['A breezy afternoon wind', true],
                    ['A heavy winter storm', false],
                    ['Being tied to a rock on the ground', false],
                    ['A wooden paddle in a pond', false],
                ],
            ],
            [
                'name' => 'True or False: Nobody else was around when Rohan flew his kite.',
                'description' => $passage2,
                'solution' => 'False. Friends gathered nearby and watched the colourful kite spin and dip.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section B — Culture, Crafts & Festival Vocabulary (Q13-Q20)
            [
                'name' => 'Complete the word with missing vowels: c _ l t _ r _ (customs, traditions, arts, and values)',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Culture, Crafts & Festival Vocabulary',
                'solution' => 'Filling in "u", "u", and "e" gives "culture".',
                'options' => [
                    ['culture', true],
                    ['caltare', false],
                    ['coltire', false],
                    ['cultera', false],
                ],
            ],
            [
                'name' => 'Complete the word with missing vowels: l _ n g _ _ g _ s (ways people speak and share ideas)',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Culture, Crafts & Festival Vocabulary',
                'solution' => 'Filling in "a", "u", "a", and "e" gives "languages".',
                'options' => [
                    ['languages', true],
                    ['longuages', false],
                    ['lingueges', false],
                    ['languiges', false],
                ],
            ],
            [
                'name' => 'Which traditional art form is associated with natural colours like yellow from turmeric and blue from indigo on walls?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Indian Folk Crafts',
                'solution' => 'Madhubani painting (from Bihar) traditionally uses natural colours like turmeric yellow and indigo blue.',
                'options' => [
                    ['Madhubani', true],
                    ['Aipan', false],
                    ['Dhokra', false],
                    ['Origami', false],
                ],
            ],
            [
                'name' => 'Which paste made from tamarind seed powder and sawdust is used to join carved wooden toy parts?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Indian Folk Crafts',
                'solution' => '"makku" is the traditional paste of tamarind seed powder and sawdust used in Kondapalli wooden toy making.',
                'options' => [
                    ['makku', true],
                    ['geru', false],
                    ['henna', false],
                    ['sand', false],
                ],
            ],
            [
                'name' => 'During which festival in Punjab and northern India do people also celebrate with kite flying?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Festivals',
                'solution' => 'Basant Panchami (as well as Baisakhi/Lohri in northern India) is celebrated with kite flying; Basant Panchami is especially known for spring kite flying.',
                'options' => [
                    ['Basant Panchami', true],
                    ['Onam', false],
                    ['Pongal', false],
                    ['Bihu', false],
                ],
            ],
            [
                'name' => 'Name another type of kite from kite styles:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Kites Vocabulary',
                'solution' => 'A parafoil (as well as rokkaku, delta, and box kite) is a real kite style.',
                'options' => [
                    ['parafoil', true],
                    ['tambourine', false],
                    ['compass', false],
                    ['umbrella', false],
                ],
            ],
            [
                'name' => 'Which part of a kite is the central backbone or rod supporting the cover?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Kites Vocabulary',
                'solution' => 'The central backbone or rod supporting a kite’s cover is called the "spine".',
                'options' => [
                    ['spine', true],
                    ['tail', false],
                    ['spool', false],
                    ['ribbon', false],
                ],
            ],
            [
                'name' => 'Which flame at a war memorial symbolises remembrance and honour for brave soldiers?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: National Monuments',
                'solution' => 'The eternal flame (Amar Jawan Jyoti) at the war memorial symbolises remembrance and honour.',
                'options' => [
                    ['Eternal flame', true],
                    ['Campfire', false],
                    ['Kitchen stove', false],
                    ['Birthday candle', false],
                ],
            ],

            // Section B — Sequence Words & Simple Present Tense (Q21-Q26)
            [
                'name' => 'Choose a sequence word for the next step after beginning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sequence Words & Simple Present Tense',
                'solution' => '"Next" introduces a step following the beginning step.',
                'options' => [
                    ['Next', true],
                    ['First', false],
                    ['To begin', false],
                    ['Finally', false],
                ],
            ],
            [
                'name' => 'Choose a sequence word for closing a set of steps:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sequence Words',
                'solution' => '"At last" (like "Finally") closes a set of steps.',
                'options' => [
                    ['At last', true],
                    ['To begin', false],
                    ['First', false],
                    ['Next', false],
                ],
            ],
            [
                'name' => 'Fill in the present tense verb: Aakansha _______ (make / makes) rice-flour designs during festivals.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Simple Present Tense (-s/-es Rule)',
                'solution' => 'Singular subject "Aakansha" takes "-s" -> "makes".',
                'options' => [
                    ['makes', true],
                    ['make', false],
                    ['making', false],
                    ['maked', false],
                ],
            ],
            [
                'name' => 'Fill in the present tense verb: Children _______ (fly / flies) kites when the wind blows.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Simple Present Tense',
                'solution' => 'Plural subject "Children" takes the base verb without "-s" -> "fly".',
                'options' => [
                    ['fly', true],
                    ['flies', false],
                    ['flying', false],
                    ['flied', false],
                ],
            ],
            [
                'name' => 'Fill in the present tense verb: He _______ (sing / sings) a traditional song every morning.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Simple Present Tense',
                'solution' => 'Singular subject "He" takes "-s" -> "sings".',
                'options' => [
                    ['sings', true],
                    ['sing', false],
                    ['singing', false],
                    ['sang', false],
                ],
            ],
            [
                'name' => 'Fill in the present tense verb: They _______ (share / shares) stories from their home states.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Simple Present Tense',
                'solution' => 'Plural subject "They" takes the base verb without "-s" -> "share".',
                'options' => [
                    ['share', true],
                    ['shares', false],
                    ['sharing', false],
                    ['is share', false],
                ],
            ],

            // Section B — Synonyms, Antonyms & Quantifiers (Q27-Q34)
            [
                'name' => 'Choose a synonym for "quiet":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Synonyms, Antonyms & Quantifiers',
                'solution' => '"silent" means having no noise, making it a synonym for "quiet".',
                'options' => [
                    ['silent', true],
                    ['loud', false],
                    ['noisy', false],
                    ['busy', false],
                ],
            ],
            [
                'name' => 'Choose a synonym for "task":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Synonyms',
                'solution' => '"work" (or job) is a synonym for "task".',
                'options' => [
                    ['work', true],
                    ['rest', false],
                    ['sleep', false],
                    ['play', false],
                ],
            ],
            [
                'name' => 'Choose an antonym for "tiny":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Antonyms',
                'solution' => '"huge" is opposite in size to "tiny".',
                'options' => [
                    ['huge', true],
                    ['small', false],
                    ['little', false],
                    ['short', false],
                ],
            ],
            [
                'name' => 'Choose an antonym for "tough":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Antonyms',
                'solution' => '"easy" is opposite in meaning to "tough" (hard).',
                'options' => [
                    ['easy', true],
                    ['hard', false],
                    ['difficult', false],
                    ['strong', false],
                ],
            ],
            [
                'name' => 'Choose the right quantifier: She has learnt _______ (many / much) embroidery patterns.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Quantifiers',
                'solution' => '"patterns" is a countable plural noun, so we use "many".',
                'options' => [
                    ['many', true],
                    ['much', false],
                    ['a little', false],
                    ['little', false],
                ],
            ],
            [
                'name' => 'Choose the right quantifier: There is not _______ (much / many) water left in the pitcher.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Quantifiers',
                'solution' => '"water" is an uncountable noun, so we use "much".',
                'options' => [
                    ['much', true],
                    ['many', false],
                    ['a few', false],
                    ['several', false],
                ],
            ],
            [
                'name' => 'Choose the right quantifier: Add _______ (a little / a few) salt to the roasted vegetables.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Quantifiers',
                'solution' => '"salt" is an uncountable noun, so we use "a little".',
                'options' => [
                    ['a little', true],
                    ['a few', false],
                    ['many', false],
                    ['several', false],
                ],
            ],
            [
                'name' => 'Choose the right quantifier: We met _______ (a few / much) friendly artists at the fair.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Quantifiers',
                'solution' => '"artists" is a countable plural noun, so we use "a few".',
                'options' => [
                    ['a few', true],
                    ['much', false],
                    ['a little', false],
                    ['little', false],
                ],
            ],

            // Section B — Poetic Devices, Cinquain & Communication Checks (Q35-Q42)
            [
                'name' => 'Saying "as light as air" using "as" is a _______.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Poetic Devices & Cinquain',
                'solution' => 'A comparison using "as" or "like" is called a simile.',
                'options' => [
                    ['simile', true],
                    ['cinquain', false],
                    ['riddle', false],
                    ['contraction', false],
                ],
            ],
            [
                'name' => 'Phrases like "high, high in the air" use _______ to show height.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Poetic Devices',
                'solution' => 'Repeating the word "high" uses repetition to emphasize great height.',
                'options' => [
                    ['repetition', true],
                    ['antonyms', false],
                    ['punctuation', false],
                    ['silent letters', false],
                ],
            ],
            [
                'name' => 'A five-line poem with a structured word pattern is called a _______.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Poetic Forms',
                'solution' => 'A structured five-line poem (1-2-3-2-1 words) is called a cinquain.',
                'options' => [
                    ['cinquain', true],
                    ['dialogue', false],
                    ['poster', false],
                    ['letter', false],
                ],
            ],
            [
                'name' => 'Does a Yes/No question like "Can you teach me a stitch?" typically end with a rising tone or a flat tone?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Intonation',
                'solution' => 'Yes/No questions typically end with a rising tone.',
                'options' => [
                    ['Rising tone', true],
                    ['Flat tone', false],
                ],
            ],
            [
                'name' => 'Fill in the right quantifier: They bought _______ (some / much) wooden toys from the stall.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Quantifiers',
                'solution' => '"some" fits naturally in positive sentences with plural countable nouns ("some wooden toys").',
                'options' => [
                    ['some', true],
                    ['much', false],
                    ['a little', false],
                    ['little', false],
                ],
            ],
            [
                'name' => 'Fill in the right quantifier: How _______ (much / many) time does it take to carve the wood?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Quantifiers',
                'solution' => '"time" is an uncountable noun, so we ask "How much time...".',
                'options' => [
                    ['much', true],
                    ['many', false],
                    ['a few', false],
                    ['several', false],
                ],
            ],
            [
                'name' => 'What quality helped Ila Sachani master embroidery despite challenges?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Inspiring Stories',
                'solution' => 'Her strong determination and steady practice helped her master Kathiawar embroidery with her feet.',
                'options' => [
                    ['determination', true],
                    ['carelessness', false],
                    ['impatience', false],
                    ['laziness', false],
                ],
            ],
            [
                'name' => 'What does "carve" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Craft Vocabulary',
                'solution' => '"carve" means to cut or shape a design carefully in wood, stone, or another solid material.',
                'options' => [
                    ['To cut or shape a design carefully', true],
                    ['To melt metal in a bucket', false],
                    ['To fold a paper boat', false],
                    ['To pour water into a pitcher', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'Appreciating a Cultural Art Form: Which five-sentence response shares which art form or craft from India you admire and why it appeals to you?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Questions 43–50)',
                'solution' => 'It names an Indian craft (Kondapalli toys / Madhubani / Dhokra) and explains its materials and lasting appeal.',
                'options' => [
                    ['I admire Kondapalli toy making from Andhra Pradesh. Artisans carve soft wood into figures of bullocks, farmers, and birds. They join parts with makku paste and paint them with natural dyes. These handmade toys keep stories alive.', true],
                    ['Toy wood paint dye.', false],
                    ['Indian crafts use only grey cement and plastic.', false],
                    ['Yesterday I forgot my green eraser at school.', false],
                ],
            ],
            [
                'name' => 'How to Make or Do Something: Which four-sentence response explains a simple step-by-step activity using sequence words (First, After that, Next, Finally)?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Process Writing',
                'solution' => 'It uses First, After that, Next, and Finally in clear chronological steps.',
                'options' => [
                    ['First, fold a square sheet of coloured paper in half. After that, draw a butterfly wing along the fold and cut it neatly. Next, open the paper and decorate the wings with bright dots. Finally, hang your butterfly near a window!', true],
                    ['First sleep. After that forget. Next tear paper. Finally hide.', false],
                    ['Paper wing dot window.', false],
                    ['Sequence words belong at the end of riddles only.', false],
                ],
            ],
            [
                'name' => "A Kite's View of the World: Which response imagines you are a kite flying high—describing what you see below and what you want to tell people?",
                'description' => "SECTION C – CREATIVE & FUNCTIONAL WRITING: A Kite's View",
                'solution' => 'It uses first-person imagination to describe sights from the sky and a warm message for people below.',
                'options' => [
                    ['As a colourful paper kite, I soar above tall neem trees and tiny rooftops below. People in the meadow look like cheerful ants holding thin strings. Looking down at rivers and parks, I wish to tell everyone: stay kind and protect our green Earth!', true],
                    ['Kite tree rooftop earth.', false],
                    ['As a kite, I dig deep tunnels underground with moles.', false],
                    ['Kites can only sit inside closed cardboard boxes.', false],
                ],
            ],
            [
                'name' => 'Cinquain Poem: Which 5-line cinquain follows the exact pattern (Line 1: 1 noun; Line 2: 2 describing words; Line 3: 3 action words; Line 4: 2 words describing action; Line 5: 1 synonym)?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Cinquain Poem',
                'solution' => 'It strictly follows the 1-2-3-2-1 cinquain structure on "Diwali" / "Spring" / "Craft".',
                'options' => [
                    ['Spring / Warm, bright / Blooming, singing, glowing / Softly, gently / Bloom', true],
                    ['Spring is a nice season when flowers grow on trees.', false],
                    ['Spring / Spring / Spring / Spring / Spring', false],
                    ['Chair, table, desk, bench, board.', false],
                ],
            ],
            [
                'name' => 'Describing Your Craftwork: Which four-sentence response with a title describes an artwork you made using everyday or natural materials?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Describing Your Craftwork',
                'solution' => 'It includes a title, natural/reused materials (coconut shell / cardboard / seeds), and how it looks.',
                'options' => [
                    ['Title: Coconut Pen Stand. I cleaned a coconut half and sanded it neatly. Then I glued a sturdy cardboard ring at the base and painted colourful Aipan patterns. Now it holds my pens and brightens my desk!', true],
                    ['Stand shell pen table.', false],
                    ['I threw away all natural materials and bought plastic cups.', false],
                    ['Coconut shells cannot hold pencils or pens.', false],
                ],
            ],
            [
                'name' => 'Yes/No Questions for a Craftsperson: Which pair gives two polite Yes/No questions to ask a craftsperson about materials, colours, or stitches?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Yes/No Questions',
                'solution' => 'Both questions begin with auxiliary verbs ("Do", "Are") expecting a Yes/No answer about craft materials and colours.',
                'options' => [
                    ['1. Do you prepare your dyes from natural turmeric and indigo? 2. Are tiny mirrors stitched on by hand before adding the border?', true],
                    ['1. How much does this cost? 2. Where is your shop?', false],
                    ['1. Dye mirror border? 2. Hand stitch?', false],
                    ['1. Who taught you? 2. When did you start?', false],
                ],
            ],
            [
                'name' => 'Overcoming Challenges with Courage: Which three-sentence response explains what we learn from people who turn difficulties into achievements through effort and hope?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Overcoming Challenges',
                'solution' => 'It highlights perseverance, creative problem-solving, and hope turning obstacles into inspiring achievements.',
                'options' => [
                    ['People like Ila Sachani teach us that challenges never stop someone with strong willpower. Through steady effort, patience, and family support, new ways can be found to achieve our dreams. Their courage fills us with hope during tough times.', true],
                    ['Challenge effort dream hope.', false],
                    ['Giving up immediately solves every difficult problem.', false],
                    ['People with challenges can never learn art or crafts.', false],
                ],
            ],
            [
                'name' => 'Celebrating Our Shared Heritage: Which three-sentence response describes how festivals, music, and crafts connect people across different regions?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Celebrating Our Shared Heritage',
                'solution' => 'It explains how shared festivals, regional music, and traditional crafts unite communities across India.',
                'options' => [
                    ['Across India, festivals like Makar Sankranti, Pongal, and Bihu unite families in joy. Folk music, dances, and handmade crafts reflect local pride while welcoming everyone. Sharing these traditions strengthens unity across all states.', true],
                    ['Festival music craft state.', false],
                    ['Festivals only exist to divide neighbourhoods.', false],
                    ['Crafts and songs have no connection to culture.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Culture and Tradition, Assessment-1',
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
