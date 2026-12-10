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

class Class9Chapter3HeritageCraftsAndNatureAssessment1Seeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("Heritage Crafts and Nature, Assessment-1") under CBSE/NCERT -> Class 9 -> English -> Chapter 3: Heritage Crafts and Nature.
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
                'name' => 'Chapter 3: Heritage Crafts and Nature',
                'subject_id' => $subject->id,
                'standard_id' => $standard->id,
            ],
            ['syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (Questions 1–6)\n"
            .'Long before electric coolers existed, families across hot plains relied on hand fans woven from bamboo strips, palm leaves, and scented vetiver roots. '
            .'Sprinkling a few drops of water on the woven grass released a cool, earthy fragrance whenever the fan was waved gently. '
            .'Even today, museums and craft centres preserve these designs to honour the ingenuity of earlier generations.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'Early morning sunlight slanted across the terraced botanical park, illuminating lotus ponds, bamboo groves, and beds of scarlet hibiscus. '
            .'An art class sat quietly along the stone steps, sketching how pale silver reflections danced on the water beside deep green leaves. '
            .'By comparing colours in nature with paints in their boxes, students discovered how many subtle shades exist outdoors.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'What materials were used to weave traditional hand fans in hot plains?',
                'description' => $passage1,
                'solution' => 'They were woven from bamboo strips, palm leaves, and scented vetiver roots.',
                'options' => [
                    ['Bamboo strips, palm leaves, and scented vetiver roots', true],
                    ['Plastic sheets and iron rods', false],
                    ['Woollen yarn and silk ribbons', false],
                    ['Glass beads and copper wires', false],
                ],
            ],
            [
                'name' => 'What happened when a few drops of water were sprinkled on the woven grass?',
                'description' => $passage1,
                'solution' => 'It released a cool, earthy fragrance whenever the fan was waved gently.',
                'options' => [
                    ['It released a cool, earthy fragrance when the fan was waved', true],
                    ['The bamboo strips dissolved immediately', false],
                    ['The fan became too heavy to lift', false],
                    ['Bright sparks flew off the vetiver roots', false],
                ],
            ],
            [
                'name' => 'Why do museums and craft centres preserve these designs today?',
                'description' => $passage1,
                'solution' => 'They preserve these designs to honour the ingenuity of earlier generations.',
                'options' => [
                    ['To honour the ingenuity of earlier generations', true],
                    ['To replace modern electric coolers everywhere', false],
                    ['To hide them away from art students', false],
                    ['To sell them as plastic souvenirs', false],
                ],
            ],
            [
                'name' => 'When were these hand fans commonly used?',
                'description' => $passage1,
                'solution' => 'They were relied upon long before electric coolers existed.',
                'options' => [
                    ['Long before electric coolers existed', true],
                    ['Only after electric fans were invented', false],
                    ['Only during cold winter nights', false],
                    ['Only inside modern glass offices', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Waving the dampened grass fan released a cool, earthy _______.',
                'description' => $passage1,
                'solution' => 'The passage states: "released a cool, earthy fragrance".',
                'options' => [
                    ['fragrance', true],
                    ['smoke', false],
                    ['noise', false],
                    ['dust', false],
                ],
            ],
            [
                'name' => 'True or False: Traditional hand fans were invented only after electric coolers became common.',
                'description' => $passage1,
                'solution' => 'False. Families relied on them long before electric coolers existed.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'What features of the botanical park were illuminated by early morning sunlight?',
                'description' => $passage2,
                'solution' => 'Early morning sunlight illuminated lotus ponds, bamboo groves, and beds of scarlet hibiscus.',
                'options' => [
                    ['Lotus ponds, bamboo groves, and beds of scarlet hibiscus', true],
                    ['Sandy dunes and dry cactus hedges', false],
                    ['Indoor museums and wooden easels', false],
                    ['Snowy peaks and frozen waterfalls', false],
                ],
            ],
            [
                'name' => 'What were the art students doing on the stone steps?',
                'description' => $passage2,
                'solution' => 'They sat quietly sketching how pale silver reflections danced on the water beside deep green leaves.',
                'options' => [
                    ['Sketching how pale silver reflections danced on the water beside deep green leaves', true],
                    ['Eating lunch and talking loudly', false],
                    ['Planting new hibiscus bushes in pots', false],
                    ['Running races around the lotus ponds', false],
                ],
            ],
            [
                'name' => 'What did students discover by comparing nature\'s colours with their paint boxes?',
                'description' => $passage2,
                'solution' => 'They discovered how many subtle shades exist outdoors.',
                'options' => [
                    ['How many subtle shades exist outdoors', true],
                    ['That nature only has two basic colours', false],
                    ['That paint boxes are never useful outdoors', false],
                    ['That water reflections have no colour at all', false],
                ],
            ],
            [
                'name' => 'How did the water reflections look beside the deep green leaves?',
                'description' => $passage2,
                'solution' => 'Pale silver reflections danced on the water beside the deep green leaves.',
                'options' => [
                    ['Like pale silver reflections dancing on the water', true],
                    ['Like thick black smoke', false],
                    ['Like dull grey stones', false],
                    ['Completely motionless and dark', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: What is the central idea of this passage?',
                'description' => $passage2,
                'solution' => 'Close observation of a garden reveals rich contrasts and subtle shades of colour.',
                'options' => [
                    ['Close observation of a garden reveals rich contrasts and subtle shades of colour', true],
                    ['Botanical parks have only one shade of green', false],
                    ['Students disliked sketching outdoors in the morning', false],
                    ['Hibiscus flowers never bloom in sunlight', false],
                ],
            ],
            [
                'name' => 'True or False: Pale silver reflections danced on the water beside deep green leaves.',
                'description' => $passage2,
                'solution' => 'True. The passage describes pale silver reflections dancing on the water beside deep green leaves.',
                'options' => [
                    ['True', true],
                    ['False', false],
                ],
            ],

            // Section B — Grammar & Vocabulary (Q13-Q42)
            [
                'name' => 'Match "innovative" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, FIXED EXPRESSIONS & COLLOCATIONS',
                'solution' => '"Innovative" means featuring new methods; new and original in approach.',
                'options' => [
                    ['new and original in approach', true],
                    ['hardworking', false],
                    ['old-fashioned', false],
                    ['careless', false],
                ],
            ],
            [
                'name' => 'Match "invoked" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, FIXED EXPRESSIONS & COLLOCATIONS',
                'solution' => '"Invoked" means brought out, summoned, or called forth.',
                'options' => [
                    ['brought out or called forth', true],
                    ['local', false],
                    ['hidden away', false],
                    ['forgotten', false],
                ],
            ],
            [
                'name' => 'Match "initiatives" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, FIXED EXPRESSIONS & COLLOCATIONS',
                'solution' => '"Initiatives" are fresh plans or actions taken to improve a situation.',
                'options' => [
                    ['actions taken to improve a situation', true],
                    ['detailed', false],
                    ['delays in work', false],
                    ['wooden tools', false],
                ],
            ],
            [
                'name' => 'Form a fixed expression with "and": thick and _______',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, FIXED EXPRESSIONS & COLLOCATIONS',
                'solution' => '"Thick and thin" means through both good times and difficult times.',
                'options' => [
                    ['thin', true],
                    ['wide', false],
                    ['tall', false],
                    ['deep', false],
                ],
            ],
            [
                'name' => 'Form a fixed expression with "and": time and _______',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, FIXED EXPRESSIONS & COLLOCATIONS',
                'solution' => '"Time and again" means repeatedly or on many occasions.',
                'options' => [
                    ['again', true],
                    ['never', false],
                    ['before', false],
                    ['seldom', false],
                ],
            ],
            [
                'name' => 'Choose the matching meaning for "high and dry":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, FIXED EXPRESSIONS & COLLOCATIONS',
                'solution' => '"High and dry" means left in a difficult situation without help, resources, or money.',
                'options' => [
                    ['in a difficult situation, without help or money', true],
                    ['often and happily', false],
                    ['sitting on a tall mountain', false],
                    ['completely dry after rain', false],
                ],
            ],
            [
                'name' => 'Choose the right collocation: The interviewer asked the candidate to _______ a seat.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, FIXED EXPRESSIONS & COLLOCATIONS',
                'solution' => 'The natural English collocation is "take a seat".',
                'options' => [
                    ['take', true],
                    ['bring', false],
                    ['hold', false],
                    ['lift', false],
                ],
            ],
            [
                'name' => 'Choose the right collocation: I would like to _______ my grammar.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, FIXED EXPRESSIONS & COLLOCATIONS',
                'solution' => 'In English, we "improve" our grammar (we "tone up" muscles).',
                'options' => [
                    ['improve', true],
                    ['tone up', false],
                    ['cook', false],
                    ['paint', false],
                ],
            ],

            // Present Perfect Tense, Painting Vocabulary & Colour Shades (Q21-Q28)
            [
                'name' => 'Fill in the Present Perfect form of "master": Skilled puppeteers _______ delicate movements.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PRESENT PERFECT, PAINTING VOCABULARY & COLOURS',
                'solution' => 'Plural subject "Skilled puppeteers" takes "have mastered" in Present Perfect.',
                'options' => [
                    ['have mastered', true],
                    ['has mastered', false],
                    ['mastering', false],
                    ['are master', false],
                ],
            ],
            [
                'name' => 'Fill in the Present Perfect form of "perform": Artists _______ at cultural festivals across the country.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PRESENT PERFECT, PAINTING VOCABULARY & COLOURS',
                'solution' => 'Plural subject "Artists" takes "have performed" in Present Perfect.',
                'options' => [
                    ['have performed', true],
                    ['has performed', false],
                    ['was performed', false],
                    ['performing', false],
                ],
            ],
            [
                'name' => 'Fill in the Present Perfect form of "adopt": Many tribal communities _______ traditional fan-making.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PRESENT PERFECT, PAINTING VOCABULARY & COLOURS',
                'solution' => 'Plural subject "Many tribal communities" takes "have adopted".',
                'options' => [
                    ['have adopted', true],
                    ['has adopted', false],
                    ['adopting', false],
                    ['is adopt', false],
                ],
            ],
            [
                'name' => 'Identify the Present Perfect verb in: "This handicraft has transformed into a commercial business."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PRESENT PERFECT, PAINTING VOCABULARY & COLOURS',
                'solution' => '"Has transformed" uses "has + past participle", which is Present Perfect.',
                'options' => [
                    ['has transformed', true],
                    ['handicraft', false],
                    ['commercial', false],
                    ['business', false],
                ],
            ],
            [
                'name' => 'Which painting word means a stand used to hold an artist\'s canvas?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PRESENT PERFECT, PAINTING VOCABULARY & COLOURS',
                'solution' => 'An "easel" is a wooden or metal stand that holds an artist\'s canvas upright.',
                'options' => [
                    ['easel', true],
                    ['palette', false],
                    ['mural', false],
                    ['portrait', false],
                ],
            ],
            [
                'name' => 'Which painting word means a thin board on which a painter mixes colours?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PRESENT PERFECT, PAINTING VOCABULARY & COLOURS',
                'solution' => 'A "palette" is the flat board on which an artist arranges and mixes paints.',
                'options' => [
                    ['palette', true],
                    ['portrait', false],
                    ['easel', false],
                    ['frame', false],
                ],
            ],
            [
                'name' => 'Which shade belongs to the red family?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PRESENT PERFECT, PAINTING VOCABULARY & COLOURS',
                'solution' => 'Crimson is a deep rich red shade (Pine green is green; Denim is blue).',
                'options' => [
                    ['Crimson', true],
                    ['Pine green', false],
                    ['Denim', false],
                    ['Jade', false],
                ],
            ],
            [
                'name' => 'Which shade belongs to the green family?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PRESENT PERFECT, PAINTING VOCABULARY & COLOURS',
                'solution' => 'Pistachio is a light yellowish-green shade (Scarlet is red; Sky blue is blue).',
                'options' => [
                    ['Pistachio', true],
                    ['Scarlet', false],
                    ['Sky blue', false],
                    ['Crimson', false],
                ],
            ],

            // Unit Knowledge & Literary Devices Checks (Q29-Q42)
            [
                'name' => 'In "Winds of Change", where were pankhas used in ancient times?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & LITERARY DEVICES',
                'solution' => 'In ancient times, pankhas were used in temples to fan deities and in royal courts to fan kings.',
                'options' => [
                    ['In temples to fan deities and in royal courts to fan kings', true],
                    ['Inside modern submarines', false],
                    ['Only on passenger airplanes', false],
                    ['In underground coal mines', false],
                ],
            ],
            [
                'name' => 'What is Kutch in Gujarat recognised for in fan-making?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & LITERARY DEVICES',
                'solution' => 'Kutch in Gujarat is recognised for hand-stitched leather hand fans decorated with thread and wool.',
                'options' => [
                    ['Hand-stitched leather hand fans decorated with thread and wool', true],
                    ['Mass-produced plastic electric fans', false],
                    ['Heavy iron cooling blades', false],
                    ['Paper fans folded from newspapers', false],
                ],
            ],
            [
                'name' => 'From which material do artisans in Bengal make delicate white pankhas?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & LITERARY DEVICES',
                'solution' => 'Artisans in Bengal craft delicate white pankhas from the milky-white spongy centre of sola water grass.',
                'options' => [
                    ['The milky-white spongy centre of sola water grass', true],
                    ['Thin iron sheets from factories', false],
                    ['Carved white marble slabs', false],
                    ['Synthetic nylon ribbons', false],
                ],
            ],
            [
                'name' => 'Which state\'s Phadh hand fans are adorned with pure gold, silver zari, silk, and satin frills?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & LITERARY DEVICES',
                'solution' => 'Uttar Pradesh is known for ornate Phadh hand fans adorned with zari, silk, and satin frills.',
                'options' => [
                    ['Uttar Pradesh', true],
                    ['Goa', false],
                    ['Sikkim', false],
                    ['Nagaland', false],
                ],
            ],
            [
                'name' => 'Why does "Winds of Change" say pankhas risk losing their presence today?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & LITERARY DEVICES',
                'solution' => 'Modern technology and changing lifestyles threaten their everyday use unless they are preserved and celebrated.',
                'options' => [
                    ['Due to modern technology and changing lifestyles, unless preserved and celebrated', true],
                    ['Because summer weather ended permanently', false],
                    ['Because bamboo and palm trees stopped growing', false],
                    ['Because museums banned handmade crafts', false],
                ],
            ],
            [
                'name' => 'In "Canvas of Soil", what does "Palette of earth, rich and deep" compare the soil to?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & LITERARY DEVICES',
                'solution' => 'It compares the soil to an artist\'s palette holding rich colours for creation.',
                'options' => [
                    ['An artist\'s palette holding rich colours for creation', true],
                    ['A grey concrete highway', false],
                    ['A wooden school desk', false],
                    ['An empty glass bottle', false],
                ],
            ],
            [
                'name' => 'Why does the poet of "Canvas of Soil" say "Gardens become paintings still"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & LITERARY DEVICES',
                'solution' => 'Through gardeners\' care, blooming plots look like timeless, living works of art.',
                'options' => [
                    ['Through gardeners\' care, blooming plots look like timeless, living works of art', true],
                    ['Because flowers never grow or move', false],
                    ['Because gardens are painted on paper walls', false],
                    ['Because sunlight freezes every petal', false],
                ],
            ],
            [
                'name' => 'What is the tone of the poem "Canvas of Soil"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & LITERARY DEVICES',
                'solution' => 'The poet\'s tone is deeply appreciative and admiring of nature and gardeners.',
                'options' => [
                    ['Appreciative and admiring', true],
                    ['Angry and bitter', false],
                    ['Fearful and anxious', false],
                    ['Sarcastic and mocking', false],
                ],
            ],
            [
                'name' => 'What mood is created for readers in "Canvas of Soil"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & LITERARY DEVICES',
                'solution' => 'The vivid floral imagery creates a joyful and serene mood.',
                'options' => [
                    ['Joyful and serene', true],
                    ['Gloomy and tense', false],
                    ['Loud and chaotic', false],
                    ['Sad and lonely', false],
                ],
            ],
            [
                'name' => 'What does "sola" refer to in Unit 3?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & LITERARY DEVICES',
                'solution' => '"Sola" is a type of aquatic/water grass with a light, spongy white centre used in Bengali crafts.',
                'options' => [
                    ['A type of water grass with a spongy white centre', true],
                    ['A heavy metal alloy', false],
                    ['A mountain glacier', false],
                    ['A leather sewing needle', false],
                ],
            ],
            [
                'name' => 'What does "antiquity" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & LITERARY DEVICES',
                'solution' => '"Antiquity" means the distant past or ancient times.',
                'options' => [
                    ['The distant past or ancient times', true],
                    ['Next week', false],
                    ['Modern technology', false],
                    ['A new invention', false],
                ],
            ],
            [
                'name' => 'What does "coincide" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & LITERARY DEVICES',
                'solution' => '"Coincide" means to occur at the same time or come together in harmony.',
                'options' => [
                    ['To occur together or come together in harmony', true],
                    ['To separate permanently', false],
                    ['To argue loudly', false],
                    ['To erase completely', false],
                ],
            ],
            [
                'name' => 'What does "vibrant" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & LITERARY DEVICES',
                'solution' => '"Vibrant" means bright, lively, and full of colour or energy.',
                'options' => [
                    ['Bright, lively, and full of colour', true],
                    ['Dull and faded', false],
                    ['Silent and lifeless', false],
                    ['Cold and empty', false],
                ],
            ],
            [
                'name' => 'What does "till" mean in the line "In the hands of those who till"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & LITERARY DEVICES',
                'solution' => '"Till" means to prepare and cultivate soil for growing crops or plants.',
                'options' => [
                    ['To prepare and cultivate soil for growing plants', true],
                    ['To paint brick walls', false],
                    ['To weave bamboo strips', false],
                    ['To sail wooden boats', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'Factual Description: Which option objectively describes a traditional hand fan (shape, materials, region, use) without opinion?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Factual Description, Garden Sketch, Expressions, Collocations, Present Perfect & Heritage)',
                'solution' => 'A factual description gives verifiable details on materials, origin, and use without personal adjectives.',
                'options' => [
                    ['Woven from dried vetiver roots and bamboo strips in northern plains, this circular hand fan releases a cool scent when sprinkled with water.', true],
                    ['I believe vetiver fans are the most wonderful inventions in history!', false],
                    ['Dear Diary, I waved a fan on a hot afternoon.', false],
                    ['Bamboo, palm leaves, vetiver, water.', false],
                ],
            ],
            [
                'name' => 'Descriptive Garden Piece: Which option vividly describes water reflections, leaf tones, and morning light?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Factual Description, Garden Sketch, Expressions, Collocations, Present Perfect & Heritage)',
                'solution' => 'Strong descriptive writing captures light, colour contrast, and texture.',
                'options' => [
                    ['Slanting morning light turned the lotus pond into shimmering silver beside deep emerald leaves and scarlet hibiscus petals.', true],
                    ['There was water and some green leaves in the park.', false],
                    ['Students should improve their grammar.', false],
                    ['He took a seat on the stone step.', false],
                ],
            ],
            [
                'name' => 'Fixed Expressions: Which option uses fixed expressions ("thick and thin", "time and again", "high and dry") accurately?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Factual Description, Garden Description, Expressions, Collocations, Present Perfect & Heritage)',
                'solution' => '"Time and again", "thick and thin", and "high and dry" are used accurately in context.',
                'options' => [
                    ['Time and again, craft cooperatives stood by artisans through thick and thin so no family was left high and dry.', true],
                    ['Thick and wide, the students walked time and before.', false],
                    ['The fan left us high and wet in the garden.', false],
                    ['All and few sat on the stone steps.', false],
                ],
            ],
            [
                'name' => 'Collocations: Which option uses natural collocations ("take a seat", "improve grammar", "sustainable livelihood") accurately?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Factual Description, Garden Description, Expressions, Collocations, Present Perfect & Heritage)',
                'solution' => '"Take a seat", "improve my grammar", and "sustainable livelihood" are natural English collocations.',
                'options' => [
                    ['Please take a seat before the workshop starts. Reading daily helps me improve my grammar, while fairs build a sustainable livelihood.', true],
                    ['Please bring a seat to tone up your grammar.', false],
                    ['She gave the exam and owned responsibility.', false],
                    ['We painted a heavy melody on the easel.', false],
                ],
            ],
            [
                'name' => 'Present Perfect Tense: Which option correctly uses Present Perfect to describe cultural artistry and adaptation?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Factual Description, Garden Description, Expressions, Collocations, Present Perfect & Heritage)',
                'solution' => '"Have mastered", "have performed", and "has transformed" use Present Perfect accurately.',
                'options' => [
                    ['Puppeteers have mastered delicate movements, artists have performed nationwide, and this craft has transformed many lives.', true],
                    ['Puppeteers has mastered movements and craft have transformed.', false],
                    ['Artists performing at festivals yesterday.', false],
                    ['Communities has adopted fan-making last year.', false],
                ],
            ],
            [
                'name' => 'Painting & Colour Shades: Which option accurately uses art terms (easel, palette, crimson, pistachio) in context?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Factual Description, Garden Description, Expressions, Collocations, Present Perfect & Heritage)',
                'solution' => '"Easel", "palette", "crimson", and "pistachio" are used accurately in a painting scene.',
                'options' => [
                    ['Standing before her wooden easel, Maya mixed crimson and pistachio hues on her palette to match the hibiscus and leaves.', true],
                    ['She sat on a palette and mixed an easel with denim.', false],
                    ['Pistachio is a dark red shade on a portrait.', false],
                    ['Crimson belongs to the green family of leaves.', false],
                ],
            ],
            [
                'name' => 'Poetic Devices: Which option explains how metaphor and mood work together in "Canvas of Soil"?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Factual Description, Garden Description, Expressions, Collocations, Present Perfect & Heritage)',
                'solution' => 'Comparing earth to an artist\'s palette creates visual richness and a joyful, serene mood.',
                'options' => [
                    ['Comparing soil to a rich palette turns gardening into painting, creating a joyful and serene mood of wonder.', true],
                    ['Metaphors make gardens sound angry and gloomy.', false],
                    ['"Canvas of Soil" has no imagery or rhyme scheme.', false],
                    ['Till means to fold paper into fans.', false],
                ],
            ],
            [
                'name' => 'Cultural Artistry & Change: Which option best explains why preserving traditional crafts alongside modern life matters?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Factual Description, Garden Description, Expressions, Collocations, Present Perfect & Heritage)',
                'solution' => 'Preserving traditional crafts honours human ingenuity, protects sustainable livelihoods, and keeps cultural artistry vibrant.',
                'options' => [
                    ['Celebrating traditional crafts honours earlier ingenuity, supports artisans\' livelihoods, and keeps cultural artistry vibrant amid modern change.', true],
                    ['Modern technology means old crafts have zero value.', false],
                    ['Museums should hide craft designs from young learners.', false],
                    ['Only electric machines represent regional culture.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Heritage Crafts and Nature, Assessment-1',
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
