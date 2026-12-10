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

class Class9Chapter2CraftsmanshipAndVocationsAssessment1Seeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("Craftsmanship and Vocations, Assessment-1") under CBSE/NCERT -> Class 9 -> English -> Chapter 2: Craftsmanship and Vocations.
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
            ['name' => 'Class 9', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(
            ['name' => 'English', 'syllabus_id' => $syllabus->id]
        );
        $chapter = Chapter::firstOrCreate(
            [
                'name' => 'Chapter 2: Craftsmanship and Vocations',
                'subject_id' => $subject->id,
                'standard_id' => $standard->id,
            ],
            ['syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (Questions 1–6)\n"
            .'During a school craft week, a master weaver brought a small handloom to the courtyard and showed students how warp and weft threads cross to form cloth. '
            .'When a student\'s first pattern turned out uneven, the weaver calmly pointed out how steady tension keeps the weave neat. '
            .'By the end of the afternoon, several students had woven narrow bookmarks of their own.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'In many rural and semi-urban towns, traditional crafts survive when elder artisans share patient guidance with eager young learners. '
            .'While factory goods may be produced quickly in large numbers, handmade items often carry regional character, custom detail, and years of inherited skill. '
            .'Supporting local makers helps preserve both livelihoods and cultural memory.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'Where did the master weaver set up the handloom, and what did it demonstrate?',
                'description' => $passage1,
                'solution' => 'The weaver brought a small handloom to the courtyard and showed how warp and weft threads cross to form cloth.',
                'options' => [
                    ['In the courtyard; how warp and weft threads cross to form cloth', true],
                    ['In the science lab; how clay pots dry in sunlight', false],
                    ['In the library; how paper is folded into boats', false],
                    ['On the terrace; how brass lamps are hammered', false],
                ],
            ],
            [
                'name' => 'What happened when a student\'s first pattern turned out uneven?',
                'description' => $passage1,
                'solution' => 'The weaver calmly pointed out how steady tension keeps the weave neat.',
                'options' => [
                    ['The weaver calmly pointed out how steady tension keeps the weave neat', true],
                    ['The weaver packed up the handloom and left immediately', false],
                    ['The student threw away all the threads', false],
                    ['The class stopped working for the rest of the afternoon', false],
                ],
            ],
            [
                'name' => 'What had several students woven by the end of the afternoon?',
                'description' => $passage1,
                'solution' => 'By the end of the afternoon, several students had woven narrow bookmarks of their own.',
                'options' => [
                    ['Narrow bookmarks of their own', true],
                    ['Large woollen carpets', false],
                    ['Silk wedding shawls', false],
                    ['Bamboo fishing nets', false],
                ],
            ],
            [
                'name' => 'Why is steady tension important while weaving cloth?',
                'description' => $passage1,
                'solution' => 'Steady tension keeps the weave even and neat.',
                'options' => [
                    ['It keeps the weave even and neat', true],
                    ['It changes the colour of the cotton threads', false],
                    ['It makes the handloom heavier to carry', false],
                    ['It speeds up factory machines', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: The master weaver showed how warp and weft threads cross to form _______.',
                'description' => $passage1,
                'solution' => 'The passage states: "how warp and weft threads cross to form cloth."',
                'options' => [
                    ['cloth', true],
                    ['pottery', false],
                    ['metal', false],
                    ['paper', false],
                ],
            ],
            [
                'name' => 'True or False: The weaver scolded the student harshly when the first pattern looked uneven.',
                'description' => $passage1,
                'solution' => 'False. The weaver calmly pointed out how steady tension keeps the weave neat.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'How do traditional crafts survive in many towns according to the passage?',
                'description' => $passage2,
                'solution' => 'Traditional crafts survive when elder artisans share patient guidance with eager young learners.',
                'options' => [
                    ['When elder artisans share patient guidance with eager young learners', true],
                    ['When handmade items are replaced completely by factories', false],
                    ['When artisans keep all their techniques secret', false],
                    ['When learners avoid practising regional skills', false],
                ],
            ],
            [
                'name' => 'What qualities do handmade items often carry compared to mass-produced goods?',
                'description' => $passage2,
                'solution' => 'Handmade items carry regional character, custom detail, and years of inherited skill.',
                'options' => [
                    ['Regional character, custom detail, and years of inherited skill', true],
                    ['Identical plastic wrapping and machine stamps', false],
                    ['Lower durability and zero personal touch', false],
                    ['Higher speed of mass assembly', false],
                ],
            ],
            [
                'name' => 'What two things are preserved by supporting local makers?',
                'description' => $passage2,
                'solution' => 'Supporting local makers helps preserve both livelihoods and cultural memory.',
                'options' => [
                    ['Both livelihoods and cultural memory', true],
                    ['Factory profits and empty warehouses', false],
                    ['Imported goods and plastic packaging', false],
                    ['Silent workshops and forgotten trades', false],
                ],
            ],
            [
                'name' => 'Who shares patient guidance with young learners in the passage?',
                'description' => $passage2,
                'solution' => 'Elder artisans share patient guidance with eager young learners.',
                'options' => [
                    ['Elder artisans', true],
                    ['Factory managers', false],
                    ['Tour guides', false],
                    ['Train conductors', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: What is the main point of this passage?',
                'description' => $passage2,
                'solution' => 'Mentorship and community support keep traditional crafts and cultural heritage alive.',
                'options' => [
                    ['Mentorship and community support keep traditional crafts and cultural heritage alive', true],
                    ['Handmade items and factory goods are made in the exact same way', false],
                    ['Young learners never show interest in traditional skills', false],
                    ['Traditional crafts cannot survive outside big factories', false],
                ],
            ],
            [
                'name' => 'True or False: Supporting local makers helps preserve both livelihoods and cultural memory.',
                'description' => $passage2,
                'solution' => 'True. The final sentence states this directly.',
                'options' => [
                    ['True', true],
                    ['False', false],
                ],
            ],

            // Section B — Grammar & Vocabulary (Q13-Q42)
            [
                'name' => 'Match "ASHA worker" with its description:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCATIONS, ECONOMY TERMS & WORD MEANINGS',
                'solution' => 'An ASHA (Accredited Social Health Activist) worker is a trained community health worker.',
                'options' => [
                    ['A trained community health worker', true],
                    ['A producer of raw silk', false],
                    ['A person who fuses metal parts', false],
                    ['A maker of brass lamps', false],
                ],
            ],
            [
                'name' => 'Match "confectioner" with its description:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCATIONS, ECONOMY TERMS & WORD MEANINGS',
                'solution' => 'A confectioner is a person who makes or sells sweets and chocolates.',
                'options' => [
                    ['A person who makes or sells sweets and chocolates', true],
                    ['A carpenter who shapes wooden furniture', false],
                    ['A weaver who dyes woollen yarn', false],
                    ['A farmer who grows paddy', false],
                ],
            ],
            [
                'name' => 'Match "welder" with its description:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCATIONS, ECONOMY TERMS & WORD MEANINGS',
                'solution' => 'A welder is a skilled worker who joins or fuses metal materials together using heat.',
                'options' => [
                    ['A person who fuses materials together', true],
                    ['A potter who shapes wet clay', false],
                    ['A baker who kneads bread', false],
                    ['A horticulturist who grows flowers', false],
                ],
            ],
            [
                'name' => 'Which economy term means a general rise in prices and fall in the purchasing value of money?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCATIONS, ECONOMY TERMS & WORD MEANINGS',
                'solution' => '"Inflation" is a general increase in prices and fall in the purchasing power of money.',
                'options' => [
                    ['inflation', true],
                    ['currency', false],
                    ['investment', false],
                    ['credit', false],
                ],
            ],
            [
                'name' => 'Which economy term means unable to pay debts because liabilities exceed assets?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCATIONS, ECONOMY TERMS & WORD MEANINGS',
                'solution' => '"Bankrupt" describes a person or business legally unable to pay debts.',
                'options' => [
                    ['bankrupt', true],
                    ['credit', false],
                    ['profit', false],
                    ['currency', false],
                ],
            ],
            [
                'name' => 'Choose the word that is NOT a synonym of "hues":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCATIONS, ECONOMY TERMS & WORD MEANINGS',
                'solution' => '"Shades", "tints", and "colour" relate to "hues", whereas "drawing" means a sketch or picture.',
                'options' => [
                    ['drawing', true],
                    ['shades', false],
                    ['tints', false],
                    ['colour', false],
                ],
            ],
            [
                'name' => 'Choose the word that is NOT a synonym of "precision":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCATIONS, ECONOMY TERMS & WORD MEANINGS',
                'solution' => '"Exactness", "accuracy", and "correctness" mean precision, whereas "calculation" is the act of computing.',
                'options' => [
                    ['calculation', true],
                    ['exactness', false],
                    ['accuracy', false],
                    ['correctness', false],
                ],
            ],
            [
                'name' => 'Classify "clay" as a Tool/Implement, Raw Material, or Process:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCATIONS, ECONOMY TERMS & WORD MEANINGS',
                'solution' => 'Clay is a natural Raw Material used by potters to make vessels.',
                'options' => [
                    ['Raw Material', true],
                    ['Tool/Implement', false],
                    ['Process', false],
                ],
            ],

            // Noun Clauses, Relative Clauses & Determiners (Q21-Q28)
            [
                'name' => 'Complete with a noun clause: Arenla explained that _______.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: NOUN CLAUSES, RELATIVE CLAUSES & DETERMINERS',
                'solution' => '"...pot making brought only a small income" is a noun clause acting as the object of "explained".',
                'options' => [
                    ['pot making brought only a small income', true],
                    ['inside the clean weaving room', false],
                    ['with great tension in her hands', false],
                    ['early before sunrise', false],
                ],
            ],
            [
                'name' => 'Complete with a noun clause: What Onula noticed was that _______.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: NOUN CLAUSES, RELATIVE CLAUSES & DETERMINERS',
                'solution' => '"...Sentila was too tense while shaping the clay" is a noun clause complement after "was".',
                'options' => [
                    ['Sentila was too tense while shaping the clay', true],
                    ['under the bright afternoon sun', false],
                    ['several wooden spatulas', false],
                    ['across the river bank', false],
                ],
            ],
            [
                'name' => 'Complete with a relative clause: The riverbank, where _______, lay far from the village.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: NOUN CLAUSES, RELATIVE CLAUSES & DETERMINERS',
                'solution' => '"...fine clay was dug each season" completes the relative clause describing "The riverbank".',
                'options' => [
                    ['fine clay was dug each season', true],
                    ['that she wanted to weave', false],
                    ['carefully by hand', false],
                    ['for a small pittance', false],
                ],
            ],
            [
                'name' => 'Complete with a relative clause: The artisan whose _______ worked with great care.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: NOUN CLAUSES, RELATIVE CLAUSES & DETERMINERS',
                'solution' => '"...pots stood neatly in rows" completes the possessive relative clause starting with "whose".',
                'options' => [
                    ['pots stood neatly in rows', true],
                    ['that shaped the clay', false],
                    ['because the sun was bright', false],
                    ['in the quiet shed', false],
                ],
            ],
            [
                'name' => 'Choose the suitable determiner (a / an / the): She held _______ wooden spatula in her right hand.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: NOUN CLAUSES, RELATIVE CLAUSES & DETERMINERS',
                'solution' => '"The" (or "a") fits before "wooden spatula"; "the" is the right choice from (an / the).',
                'options' => [
                    ['the', true],
                    ['an', false],
                    ['many', false],
                    ['those', false],
                ],
            ],
            [
                'name' => 'Choose the suitable determiner (few / many): There were only a _______ days of bright sunshine left.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: NOUN CLAUSES, RELATIVE CLAUSES & DETERMINERS',
                'solution' => 'After "only a", use "few" ("a few days") to mean a small number.',
                'options' => [
                    ['few', true],
                    ['many', false],
                    ['much', false],
                    ['every', false],
                ],
            ],
            [
                'name' => 'Choose the suitable determiner (each / neither): _______ row of pots stood neat and even.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: NOUN CLAUSES, RELATIVE CLAUSES & DETERMINERS',
                'solution' => '"Each" fits the positive statement referring to every row individually.',
                'options' => [
                    ['Each', true],
                    ['Neither', false],
                    ['Many', false],
                    ['Those', false],
                ],
            ],
            [
                'name' => 'Choose the suitable determiner (my / their): The craftspeople celebrated _______ own distinct skills.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: NOUN CLAUSES, RELATIVE CLAUSES & DETERMINERS',
                'solution' => '"Their" is the plural possessive determiner matching "The craftspeople".',
                'options' => [
                    ['their', true],
                    ['my', false],
                    ['this', false],
                    ['an', false],
                ],
            ],

            // Unit Knowledge & Poetic Devices Checks (Q29-Q42)
            [
                'name' => 'In "The Pot Maker", who was Sentila\'s father summoned by the village council?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'Sentila\'s father was Mesoba.',
                'options' => [
                    ['Mesoba', true],
                    ['Rina', false],
                    ['Sven', false],
                    ['Raghav', false],
                ],
            ],
            [
                'name' => 'What did the village elders tell Mesoba about traditional skills like pot making?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'They told him traditional skills represent the community\'s tradition and history and should be passed on rather than kept from learners.',
                'options' => [
                    ['They represent the community\'s tradition and history and should be passed on to learners', true],
                    ['They should be forgotten as soon as possible', false],
                    ['Only weavers should live in the village', false],
                    ['Pot making should be replaced by factory machines', false],
                ],
            ],
            [
                'name' => 'Why did Sentila\'s clay fail to take shape at first when Onula watched her?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'Sentila was too tense, making the clay seem unwilling to yield under her hands.',
                'options' => [
                    ['Sentila was too tense, making the clay seem unwilling to yield', true],
                    ['The clay was frozen solid in winter ice', false],
                    ['The river had run out of water', false],
                    ['She forgot to bring any clay to the shed', false],
                ],
            ],
            [
                'name' => 'How many pots had Sentila made compared to her mother\'s count on that day?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'Sentila\'s row had just one pot short of her mother\'s tally.',
                'options' => [
                    ['Just one short of her mother\'s tally', true],
                    ['None at all', false],
                    ['Twice as many as the whole village', false],
                    ['Fifty more than her mother', false],
                ],
            ],
            [
                'name' => 'In "Gifts of Grace: Honouring Our Vocations", how are carpenters described?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'Carpenters are described as creating anything out of wood with mathematical precision.',
                'options' => [
                    ['Creating anything out of wood with mathematical precision', true],
                    ['Working only at night in complete darkness', false],
                    ['Weaving bright silk shawls indoors', false],
                    ['Sailing across deep oceans', false],
                ],
            ],
            [
                'name' => 'What do electricians do in "Gifts of Grace: Honouring Our Vocations"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'Electricians work with cables and wires to brighten lives.',
                'options' => [
                    ['Work with cables and wires to brighten lives', true],
                    ['Weave woollen blankets', false],
                    ['Shape clay pots on wheels', false],
                    ['Knead dough before sunrise', false],
                ],
            ],
            [
                'name' => 'What do boatmen return to share in the poem?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'Boatmen return to share tales of life at sea after gathering nets, sailing, and singing.',
                'options' => [
                    ['Tales of life at sea after gathering nets, sailing, and singing', true],
                    ['Printed history textbooks', false],
                    ['Baskets of brass lamps', false],
                    ['Lists of economy terms', false],
                ],
            ],
            [
                'name' => 'What does "return home" symbolise beyond literal travel in the poem?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'It symbolises safety, comfort, and the reward of reliable, well-made work.',
                'options' => [
                    ['Safety, comfort, and the reward of reliable, well-made work', true],
                    ['Losing one\'s way in a storm', false],
                    ['Quitting a craft forever', false],
                    ['Forgetting one\'s neighbours', false],
                ],
            ],
            [
                'name' => 'What does "outgrow" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Outgrow" means to lose interest in, move past, or become too big for something as one grows older.',
                'options' => [
                    ['To lose interest in or move past something as one grows older', true],
                    ['To shrink smaller every year', false],
                    ['To plant trees in a row', false],
                    ['To repeat a mistake daily', false],
                ],
            ],
            [
                'name' => 'What does "indifference" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Indifference" means lack of interest, concern, or sympathy.',
                'options' => [
                    ['Lack of interest or concern', true],
                    ['Intense excitement', false],
                    ['Deep curiosity', false],
                    ['Warm gratitude', false],
                ],
            ],
            [
                'name' => 'What does "slackened" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Slackened" means relaxed, loosened, or reduced in speed or tension.',
                'options' => [
                    ['Relaxed or reduced in speed or tension', true],
                    ['Tightened firmly', false],
                    ['Sped up rapidly', false],
                    ['Broken into pieces', false],
                ],
            ],
            [
                'name' => 'What does "momentous" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Momentous" means of great importance or significance, especially for future events.',
                'options' => [
                    ['Of great importance or significance', true],
                    ['Trivial and forgettable', false],
                    ['Short and meaningless', false],
                    ['Quiet and sleepy', false],
                ],
            ],
            [
                'name' => 'What does "profound" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Profound" means very deep, intense, and far-reaching.',
                'options' => [
                    ['Deep, intense, and far-reaching', true],
                    ['Shallow and surface-level', false],
                    ['Loud and hasty', false],
                    ['Empty and light', false],
                ],
            ],
            [
                'name' => 'What does "varied" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Varied" means incorporating different types or elements; diverse.',
                'options' => [
                    ['Different or diverse', true],
                    ['Identical and unchanging', false],
                    ['Broken and unusable', false],
                    ['Hidden and secret', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'Career Mela Poster: Which option best announces a Career & Vocation Mela with all required details?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Poster, Reflective Write-Up, Clauses, Determiners, Imagery & Self-Belief)',
                'solution' => 'A complete poster states the title, purpose, date, time, venue, attractions, entry fee, and issuing authority.',
                'options' => [
                    ['CAREER & VOCATION MELA | Discover Skilled Trades & Futures | 22 Dec, 9 AM–2 PM | School Ground | Live Pottery & Tech Stalls | Free Entry | Principal.', true],
                    ['Dear Diary, I wove a bookmark today.', false],
                    ['To The Editor, Please support local artisans.', false],
                    ['Weaving, welding, baking, pottery.', false],
                ],
            ],
            [
                'name' => 'Skills & Passion Write-Up: Which option best explores a skill, skill-building activities, and career potential?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Poster, Reflective Write-Up, Clauses, Determiners, Imagery & Self-Belief)',
                'solution' => 'A strong write-up introduces the passion, describes practice routines, gives a real example, and links to a future vocation.',
                'options' => [
                    ['I enjoy crafting clay models. Joining our school craft club taught me patience and tension control, inspiring me to pursue ceramic design.', true],
                    ['Craft weeks happen in schools.', false],
                    ['Welders fuse metals together.', false],
                    ['Clay is a raw material.', false],
                ],
            ],
            [
                'name' => 'Noun Clauses in Sentences: Which option uses noun clauses to express beliefs, questions, or decisions about learning a craft?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Poster, Reflective Write-Up, Clauses, Determiners, Imagery & Self-Belief)',
                'solution' => '"That steady tension keeps the weave neat" and "how warp and weft cross" are noun clauses.',
                'options' => [
                    ['The weaver showed how warp and weft cross. Students realised that steady tension keeps the weave neat.', true],
                    ['The weaver brought a small handloom to the courtyard.', false],
                    ['The artisan who smiled helped everyone.', false],
                    ['Beside the loom, threads lay neatly.', false],
                ],
            ],
            [
                'name' => 'Relative Clauses in Sentences: Which option uses relative clauses to add detail about a craftsperson, workshop, or handmade item?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Poster, Reflective Write-Up, Clauses, Determiners, Imagery & Self-Belief)',
                'solution' => '"Who guided the learners", "which carried regional detail", and "where looms stood" are accurate relative clauses.',
                'options' => [
                    ['The elder artisan who guided us was patient. The bookmark that I wove hung in the workshop where looms stood.', true],
                    ['The elder artisan which guided us was patient.', false],
                    ['The workshop who stood nearby was bright.', false],
                    ['She knew that weaving takes focus.', false],
                ],
            ],
            [
                'name' => 'Determiners in Sentences: Which option uses determiners (some, any, each, those, our) accurately?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Poster, Reflective Write-Up, Clauses, Determiners, Imagery & Self-Belief)',
                'solution' => '"Each student", "some bright yarn", and "those handmade bookmarks" follow determiner rules accurately.',
                'options' => [
                    ['Each student chose some bright yarn. Our teacher praised those handmade bookmarks without any hesitation.', true],
                    ['Each students chose any bright yarn.', false],
                    ['Those bookmark belonged to our\'s class.', false],
                    ['Few sunshine remained in the courtyard.', false],
                ],
            ],
            [
                'name' => 'Economy & Vocation Words: Which option uses Unit 2 economic or craft terms (currency, interest, livelihood, spatula, kiln) accurately?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Poster, Reflective Write-Up, Clauses, Determiners, Imagery & Self-Belief)',
                'solution' => '"Kiln", "spatula", "livelihood", and "interest" are all used naturally and accurately.',
                'options' => [
                    ['The potter smoothed the rim with a wooden spatula before firing the pots in a kiln, earning a steady livelihood without high loan interest.', true],
                    ['She ate a wooden spatula for currency.', false],
                    ['The bankrupt kiln flew across the courtyard.', false],
                    ['Inflation means shaping clay with water.', false],
                ],
            ],
            [
                'name' => 'Poetic Imagery & Personification: Which option uses vivid imagery or personification to describe a craft, tool, or workplace?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Poster, Reflective Write-Up, Clauses, Determiners, Imagery & Self-Belief)',
                'solution' => '"The loom sang softly" and "clay yielded willingly" use personification and sensory imagery.',
                'options' => [
                    ['The wooden loom sang softly as bright threads danced across the frame, while moist clay yielded willingly beneath calm fingers.', true],
                    ['The loom is made of wood and threads.', false],
                    ['Potters work in workshops.', false],
                    ['Relative clauses start with who or which.', false],
                ],
            ],
            [
                'name' => 'Craft, Effort & Self-Belief: Which option best reflects on how patience, guidance, and steady practice help a learner master a demanding skill?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Poster, Reflective Write-Up, Clauses, Determiners, Imagery & Self-Belief)',
                'solution' => 'Early mistakes are natural; calm guidance and steady practice build confidence and mastery.',
                'options' => [
                    ['Every demanding skill feels uneven at first, yet calm mentorship, patience, and steady daily practice turn hesitation into mastery and pride.', true],
                    ['If your first attempt is uneven, you should quit immediately.', false],
                    ['Guidance from elders slows down young learners.', false],
                    ['Mastery comes overnight without any practice.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Craftsmanship and Vocations, Assessment-1',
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
