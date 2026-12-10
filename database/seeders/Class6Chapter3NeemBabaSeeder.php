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

class Class6Chapter3NeemBabaSeeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("Neem Baba, Assessment") under CBSE/NCERT -> Class 6 -> English -> Chapter 3: Neem Baba.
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
                'name' => 'Chapter 3: Neem Baba',
                'subject_id' => $subject->id,
                'standard_id' => $standard->id,
            ],
            ['syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (Questions 1–6)\n"
            .'Riya sat beneath a tall banyan tree in her schoolyard while a gentle breeze rustled its broad leaves. '
            .'Looking up at its hanging aerial roots and dense canopy, she imagined the old tree greeting sparrows and squirrels as they arrived for shelter. '
            .'Beyond giving cool shade and clean air, the banyan gave nesting space to birds and stood tall through scorching summers.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'In a small kitchen garden, a little sunbird grew inside a tiny oval egg until it hatched and rested beside soft moss in a cup-shaped nest. '
            .'Soon it hopped to the outer twigs, spotted bright hibiscus flowers and green leaves all around, and finally spread its wings to explore the wider garden. '
            .'Each new view showed the young bird that the world was much larger than its first little space.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'Where did Riya sit while a gentle breeze rustled the leaves?',
                'description' => $passage1,
                'solution' => 'Riya sat beneath a tall banyan tree in her schoolyard.',
                'options' => [
                    ['Beneath a tall banyan tree in her schoolyard', true],
                    ['Inside a noisy city bus stand', false],
                    ['On a wooden boat in a pond', false],
                    ['In a dark attic under the roof', false],
                ],
            ],
            [
                'name' => 'What parts of the banyan tree did Riya notice when she looked up?',
                'description' => $passage1,
                'solution' => 'She noticed its hanging aerial roots and dense canopy.',
                'options' => [
                    ['Its hanging aerial roots and dense canopy', true],
                    ['Bright pink flowers and plastic cones', false],
                    ['Iron ladders and wooden gates', false],
                    ['Dry desert thorns and sand', false],
                ],
            ],
            [
                'name' => 'What did Riya imagine the old tree doing as birds and squirrels arrived?',
                'description' => $passage1,
                'solution' => 'She imagined the old tree greeting sparrows and squirrels as they arrived for shelter.',
                'options' => [
                    ['Greeting sparrows and squirrels as they arrived for shelter', true],
                    ['Chasing them away with loud bells', false],
                    ['Hiding all its leaves underground', false],
                    ['Walking across the playground', false],
                ],
            ],
            [
                'name' => 'Name two benefits the banyan tree provided besides cool shade:',
                'description' => $passage1,
                'solution' => 'Besides cool shade, it provided clean air and nesting space for birds.',
                'options' => [
                    ['Clean air and nesting space for birds', true],
                    ['Plastic toys and glass marbles', false],
                    ['Bicycles and wooden desks', false],
                    ['Snowballs and ice cubes', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: The banyan tree stood tall through scorching _______.',
                'description' => $passage1,
                'solution' => 'The passage states: "stood tall through scorching summers."',
                'options' => [
                    ['summers', true],
                    ['snowstorms', false],
                    ['ceilings', false],
                    ['classrooms', false],
                ],
            ],
            [
                'name' => 'True or False: The banyan tree offered no shelter to birds or squirrels.',
                'description' => $passage1,
                'solution' => 'False. Sparrows and squirrels arrived for shelter, and it gave nesting space to birds.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'Where was the little sunbird before it hatched?',
                'description' => $passage2,
                'solution' => 'The little sunbird grew inside a tiny oval egg before it hatched.',
                'options' => [
                    ['Inside a tiny oval egg', true],
                    ['On a wooden park bench', false],
                    ['Inside a school classroom', false],
                    ['Under a heavy garden stone', false],
                ],
            ],
            [
                'name' => 'What was inside the nest beside the sunbird?',
                'description' => $passage2,
                'solution' => 'It rested beside soft moss in a cup-shaped nest.',
                'options' => [
                    ['Soft moss', true],
                    ['Sharp iron nails', false],
                    ['Glass marbles', false],
                    ['Wet mud bricks', false],
                ],
            ],
            [
                'name' => 'What did the sunbird see when it hopped to the outer twigs?',
                'description' => $passage2,
                'solution' => 'It spotted bright hibiscus flowers and green leaves all around.',
                'options' => [
                    ['Bright hibiscus flowers and green leaves', true],
                    ['Tall brick factories and grey smoke', false],
                    ['Frozen lakes and polar bears', false],
                    ['Cars and trains on a highway', false],
                ],
            ],
            [
                'name' => 'What did each new view teach the young bird?',
                'description' => $passage2,
                'solution' => 'Each new view showed that the world was much larger than its first little space.',
                'options' => [
                    ['That the world was much larger than its first little space', true],
                    ['That nests are bigger than entire forests', false],
                    ['That flying is impossible for sunbirds', false],
                    ['That the garden has no flowers or leaves', false],
                ],
            ],
            [
                'name' => "Multiple Choice: What happened at the end of the sunbird's journey?",
                'description' => $passage2,
                'solution' => 'It finally spread its wings to explore the wider garden.',
                'options' => [
                    ['It spread its wings to explore the wider garden', true],
                    ['It climbed back inside the egg', false],
                    ['It stopped flying for the rest of the year', false],
                    ['It hid inside a clay pot forever', false],
                ],
            ],
            [
                'name' => "True or False: The sunbird's world stayed limited to a single twig forever.",
                'description' => $passage2,
                'solution' => 'False. It spread its wings to explore the wider garden and discovered how large the world was.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section B — Compound Words & Present–Past Verbs (Q13-Q20)
            [
                'name' => 'Classify as Open, Closed, or Hyphenated compound word: "seed powder"',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Compound Words (Open, Closed, Hyphenated)',
                'solution' => '"seed powder" is written as two separate words with a space, so it is an Open compound word.',
                'options' => [
                    ['Open', true],
                    ['Closed', false],
                    ['Hyphenated', false],
                ],
            ],
            [
                'name' => 'Classify as Open, Closed, or Hyphenated compound word: "childhood"',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Compound Words',
                'solution' => '"childhood" is joined into one solid word with no space or hyphen, so it is a Closed compound word.',
                'options' => [
                    ['Closed', true],
                    ['Open', false],
                    ['Hyphenated', false],
                ],
            ],
            [
                'name' => 'Classify as Open, Closed, or Hyphenated compound word: "well-known"',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Compound Words',
                'solution' => '"well-known" is joined by a hyphen (-), so it is a Hyphenated compound word.',
                'options' => [
                    ['Hyphenated', true],
                    ['Open', false],
                    ['Closed', false],
                ],
            ],
            [
                'name' => 'Classify as Open, Closed, or Hyphenated compound word: "neem oil"',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Compound Words',
                'solution' => '"neem oil" is written as two separate words with a space, so it is an Open compound word.',
                'options' => [
                    ['Open', true],
                    ['Closed', false],
                    ['Hyphenated', false],
                ],
            ],
            [
                'name' => 'Match the present verb "become" to its past form:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Present–Past Verbs',
                'solution' => 'The past tense of "become" is "became".',
                'options' => [
                    ['became', true],
                    ['made', false],
                    ['found', false],
                    ['becomed', false],
                ],
            ],
            [
                'name' => 'Match the present verb "find" to its past form:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Present–Past Verbs',
                'solution' => 'The past tense of "find" is "found".',
                'options' => [
                    ['found', true],
                    ['told', false],
                    ['gave', false],
                    ['finded', false],
                ],
            ],
            [
                'name' => 'Write the past tense of "make":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Present–Past Verbs',
                'solution' => 'The past tense of "make" is "made".',
                'options' => [
                    ['made', true],
                    ['maked', false],
                    ['make', false],
                    ['making', false],
                ],
            ],
            [
                'name' => 'Write the past tense of "discover":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Present–Past Verbs',
                'solution' => 'The past tense of "discover" is "discovered".',
                'options' => [
                    ['discovered', true],
                    ['discover', false],
                    ['discovering', false],
                    ['discovers', false],
                ],
            ],

            // Section B — Personification, Rhymes & Describing Words (Q21-Q28)
            [
                'name' => 'Does this sentence show personification? "The leaves whispered in the wind."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Personification, Rhymes & Describing Words',
                'solution' => 'Yes. Giving human action ("whispered") to leaves is personification.',
                'options' => [
                    ['Yes', true],
                    ['No', false],
                ],
            ],
            [
                'name' => 'Does this sentence show personification? "A sparrow built a nest on the branch."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Personification',
                'solution' => 'No. Building a nest is a normal, real action of a sparrow, not a human trait.',
                'options' => [
                    ['No', true],
                    ['Yes', false],
                ],
            ],
            [
                'name' => 'Give a word from the nature/bird theme that rhymes with "nest":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Rhyming Words',
                'solution' => '"rest" (or "best") rhymes with "nest".',
                'options' => [
                    ['rest', true],
                    ['tree', false],
                    ['wing', false],
                    ['twig', false],
                ],
            ],
            [
                'name' => 'Give a word that rhymes with "shell" (from the bird-world theme):',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Rhyming Words',
                'solution' => '"well" rhymes with "shell" (as in "I lived first in a little house, And lived there very well").',
                'options' => [
                    ['well', true],
                    ['sky', false],
                    ['leaf', false],
                    ['bird', false],
                ],
            ],
            [
                'name' => 'Choose a describing word from (pointed, small, wooden, green) for a "bird\'s beak":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Describing Words',
                'solution' => '"pointed" accurately describes the shape of a bird’s beak.',
                'options' => [
                    ['pointed', true],
                    ['wooden', false],
                    ['green', false],
                    ['soft', false],
                ],
            ],
            [
                'name' => 'Choose a describing word from (pointed, small, wooden, green) for a "birdhouse":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Describing Words',
                'solution' => '"wooden" describes the material a birdhouse is commonly made from.',
                'options' => [
                    ['wooden', true],
                    ['pointed', false],
                    ['sweet', false],
                    ['sour', false],
                ],
            ],
            [
                'name' => 'Choose a describing word from (thin, round, hanging, brown) for a "nest" (or twig):',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Describing Words',
                'solution' => '"round" (for a cup-shaped nest) or "thin" (for a twig) fits naturally—here "round" fits a nest.',
                'options' => [
                    ['round', true],
                    ['salty', false],
                    ['loud', false],
                    ['blue', false],
                ],
            ],
            [
                'name' => 'Complete the rhyme pair: "I fly high and I fly low, / But one thing I surely _______."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Rhyming Words',
                'solution' => '"know" rhymes with "low" and completes the sentence meaningfully.',
                'options' => [
                    ['know', true],
                    ['fly', false],
                    ['nest', false],
                    ['tree', false],
                ],
            ],

            // Section B — Modals & Nature/Spice Vocabulary (Q29-Q36)
            [
                'name' => 'Choose the right modal: You _______ (should / used to) drink plenty of water in hot weather.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Modals (may, should, can, must, need to, used to)',
                'solution' => '"should" gives helpful advice about drinking water in hot weather.',
                'options' => [
                    ['should', true],
                    ['used to', false],
                ],
            ],
            [
                'name' => 'Choose the right modal: My grandfather _______ (used to / can) grow ginger and tulsi in clay pots.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Modals',
                'solution' => '"used to" describes a past habit of the grandfather.',
                'options' => [
                    ['used to', true],
                    ['must', false],
                ],
            ],
            [
                'name' => 'Choose the right modal: Students _______ (must / used to) follow safety rules during lab work.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Modals',
                'solution' => '"must" expresses necessity or compulsion to follow safety rules.',
                'options' => [
                    ['must', true],
                    ['used to', false],
                ],
            ],
            [
                'name' => 'Choose the right modal: Ginger _______ (can / used to) help soothe a mild cough.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Modals',
                'solution' => '"can" expresses ability or general possibility.',
                'options' => [
                    ['can', true],
                    ['used to', false],
                ],
            ],
            [
                'name' => 'Choose the right modal: I _______ (need to / used to) water the potted plants before leaving.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Modals',
                'solution' => '"need to" expresses an immediate necessity before leaving.',
                'options' => [
                    ['need to', true],
                    ['used to', false],
                ],
            ],
            [
                'name' => 'Choose the right modal: You _______ (may / used to) share these notes with your partner.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Modals',
                'solution' => '"may" gives polite permission to share the notes.',
                'options' => [
                    ['may', true],
                    ['used to', false],
                ],
            ],
            [
                'name' => 'What does "stagnant" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Nature Vocabulary',
                'solution' => '"stagnant" (as in stagnant water where mosquitoes breed) means not flowing and still.',
                'options' => [
                    ['Not flowing', true],
                    ['Boiling hot', false],
                    ['Swiftly rushing', false],
                    ['Frozen solid', false],
                ],
            ],
            [
                'name' => 'What does "cost-effective" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Nature Vocabulary',
                'solution' => '"cost-effective" means giving good results for a low cost.',
                'options' => [
                    ['Giving good results for low cost', true],
                    ['Very heavy to lift', false],
                    ['Impossible to buy', false],
                    ['Tasting very bitter', false],
                ],
            ],

            // Section B — More Verbs, Modals & Spice/Nature Checks (Q37-Q42)
            [
                'name' => 'Write the past tense of "tell":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Verbs, Modals & Spice Checks',
                'solution' => 'The past tense of "tell" is "told".',
                'options' => [
                    ['told', true],
                    ['telled', false],
                    ['tell', false],
                    ['telling', false],
                ],
            ],
            [
                'name' => 'Write the past tense of "give":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Present–Past Verbs',
                'solution' => 'The past tense of "give" is "gave".',
                'options' => [
                    ['gave', true],
                    ['gived', false],
                    ['given', false],
                    ['gives', false],
                ],
            ],
            [
                'name' => 'Match modal "used to" with its function:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Modals',
                'solution' => '"used to" expresses a past habit or repeated action in the past.',
                'options' => [
                    ['Past habit', true],
                    ['Compulsion', false],
                    ['Permission', false],
                    ['Future wish', false],
                ],
            ],
            [
                'name' => 'Match modal "must" with its function:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Modals',
                'solution' => '"must" expresses compulsion or strict necessity.',
                'options' => [
                    ['Compulsion', true],
                    ['Past habit', false],
                    ['Polite request', false],
                    ['Uncertain guess', false],
                ],
            ],
            [
                'name' => 'Which spice is often soaked overnight and its water taken in the morning for digestion or sugar/weight control?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Healing Spices',
                'solution' => 'Fenugreek (methi) seeds are commonly soaked overnight and taken in the morning.',
                'options' => [
                    ['Fenugreek (methi)', true],
                    ['Clove', false],
                    ['Cardamom', false],
                    ['Cinnamon', false],
                ],
            ],
            [
                'name' => 'Which spice is used for toothache relief before visiting a dentist?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Healing Spices',
                'solution' => 'Clove (laung) oil or a clove bud is traditionally used to soothe a toothache.',
                'options' => [
                    ['Clove (laung)', true],
                    ['Turmeric', false],
                    ['Cumin', false],
                    ['Fennel', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'Uses of Trees: Which response shares four clear ways trees help people, animals, or the environment?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Questions 43–50)',
                'solution' => 'It lists four real benefits of trees (oxygen, cool shade, bird shelter, fruit/natural remedies).',
                'options' => [
                    ['Trees give us fresh oxygen to breathe and cool shade on hot afternoons. Birds and squirrels build safe nests among their leafy branches. Trees also provide sweet fruits, wood, and medicinal leaves like neem, while holding soil firmly during rain.', true],
                    ['Shade fruit nest rain.', false],
                    ['Trees are useless and steal water from plastic pipes.', false],
                    ['Yesterday I bought a new yellow schoolbag.', false],
                ],
            ],
            [
                'name' => 'A Favourite Neighbourhood Tree: Which short paragraph with a suitable title describes a tree near your home or school?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Neighbourhood Tree',
                'solution' => 'It includes a fitting title, location, clear visual description, and why the tree is loved.',
                'options' => [
                    ['Title: Our Friendly Neem Tree. Near our school gate stands a tall, leafy neem tree with a thick brown trunk. Sparrows chirp happily in its cool shade every morning. I like sitting under it because its gentle breeze refreshes everyone.', true],
                    ['Tree gate trunk sparrow.', false],
                    ['There are no trees anywhere on Earth.', false],
                    ['Neem trees grow plastic bottles instead of leaves.', false],
                ],
            ],
            [
                'name' => "How a Young Bird Sees the World: Which four-sentence response describes how a bird's view of the world changes as it grows and flies farther?",
                'description' => "SECTION C – CREATIVE & FUNCTIONAL WRITING: Bird's View",
                'solution' => 'It traces the bird’s expanding perspective from a tiny egg and nest to twigs and the wide open sky.',
                'options' => [
                    ['First, the tiny bird thinks the world is a round shell. Next, in its mossy nest, the world feels soft and straw-lined. On leaves, it spots green branches all around. Finally, flying high reveals wide fields and open skies!', true],
                    ['Egg nest branch sky.', false],
                    ['Birds stay inside eggs forever and never fly.', false],
                    ['Trees shrink into tiny marbles when birds fly.', false],
                ],
            ],
            [
                'name' => 'How a Baby Sees the World: Which four-sentence response imagines how a tiny baby experiences its room, toys, and caregivers?',
                'description' => "SECTION C – CREATIVE & FUNCTIONAL WRITING: A Baby's View",
                'solution' => 'It empathetically imagines the baby’s warm, curious view of soft blankets, bright toys, and loving faces.',
                'options' => [
                    ['To a baby, its cosy room feels like a bright wonderland. Soft blankets and colourful rattles look giant and fascinating. Loving caregivers appear with warm smiles and gentle voices. Soon, crawling opens new corners to explore!', true],
                    ['Baby blanket rattle room.', false],
                    ['Babies drive cars to school on their very first day.', false],
                    ['Nothing in a baby’s room looks interesting.', false],
                ],
            ],
            [
                'name' => 'Healing Spices in the Kitchen: Which response names two kitchen spices and explains how elders use them safely in home remedies?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Healing Spices',
                'solution' => 'It accurately names two kitchen spices (turmeric and ginger/tulsi) and their safe traditional uses.',
                'options' => [
                    ['1. Elders stir a pinch of turmeric (haldi) into warm milk to soothe sore throats and boost recovery. 2. Crushed ginger boiled in water or tea helps calm mild coughs and colds safely at home.', true],
                    ['1. Mix soap with red chilli for eye pain. 2. Eat raw salt for coughs.', false],
                    ['Turmeric ginger milk tea.', false],
                    ['Kitchen spices are only used to paint walls.', false],
                ],
            ],
            [
                'name' => 'Spice Riddle: Which 4-line riddle gives clear clues about a spice and ends with "Who am I?"',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Spice Riddle',
                'solution' => 'It gives four rhythmic, accurate clues about turmeric (bright yellow colour, curry/warm milk use) ending with "Who am I?".',
                'options' => [
                    ['I am bright yellow like the morning sun, / I colour curries and dal for everyone. / Warmed in milk, I soothe a scratchy throat, / Grandma keeps me in a jar of note. Who am I? (Turmeric)', true],
                    ['I am a chair. I have four legs. Sit on me.', false],
                    ['Yellow spice curry milk.', false],
                    ['Spices have no colour or taste at all.', false],
                ],
            ],
            [
                'name' => 'Leaf Observation Card Note: Which three-sentence note names a leaf, describes how it looks, and states one way it is useful?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Leaf Observation Card',
                'solution' => 'It names a real leaf (neem / curry / tulsi), describes its shape/texture, and states a practical use.',
                'options' => [
                    ['Leaf Name: Neem Leaf. Its small, bright green leaflets have jagged edges and a fresh, slightly bitter smell. Dried neem leaves are tucked into grain bins and cupboards to keep insects away naturally.', true],
                    ['Leaf: Plastic. Look: Square. Use: None.', false],
                    ['Neem green edge bin.', false],
                    ['Leaves are never useful for insects or food.', false],
                ],
            ],
            [
                'name' => 'Save Water / Care for Nature: Which three-sentence response explains why saving water and protecting plants matter together?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Save Water & Protect Plants',
                'solution' => 'It connects clean water with plant growth and shows how trees help hold rainwater and keep nature balanced.',
                'options' => [
                    ['Plants need clean water to grow strong and produce oxygen, shade, and food. At the same time, tree roots help hold rainwater in the soil and prevent floods or droughts. Saving water and planting trees protect our planet together!', true],
                    ['Water plant root soil.', false],
                    ['Plants grow best in boiling oil without water.', false],
                    ['Saving water has nothing to do with trees or nature.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Neem Baba, Assessment',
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
