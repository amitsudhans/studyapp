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

class Class6Chapter3NeemBabaAssessment1Seeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("Neem Baba, Assessment-1") under CBSE/NCERT -> Class 6 -> English -> Chapter 3: Neem Baba.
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
            .'In a quiet courtyard, a young girl named Tara talked to an old margosa tree about its spreading branches, bitter leaves, and smooth seeds. '
            .'She learned that people use its twigs for brushing, mix dried leaves with stored grain to keep pests away, and press oil from its seeds for soaps and lamps. '
            .'Tara promised to keep the yard clean and water the tree whenever the soil grew dry.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'A little weaver chick first knew only the smooth curve of its speckled egg, then the warm woven grass swaying gently in the breeze. '
            .'After learning to flap its wings, it flew past leafy boughs into the wide sky and saw fields, ponds, and other birds gliding above the trees. '
            .'Every flight added a new chapter to what the young bird knew about its world.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'Whom did Tara talk to in the courtyard?',
                'description' => $passage1,
                'solution' => 'Tara talked to an old margosa tree in the courtyard.',
                'options' => [
                    ['An old margosa tree', true],
                    ['A travelling merchant', false],
                    ['A clever fox', false],
                    ['A baby elephant', false],
                ],
            ],
            [
                'name' => "What parts of the tree were mentioned in Tara's conversation?",
                'description' => $passage1,
                'solution' => 'Its spreading branches, bitter leaves, smooth seeds, and twigs were mentioned.',
                'options' => [
                    ['Spreading branches, bitter leaves, twigs, and smooth seeds', true],
                    ['Bright pink petals and soft thorns', false],
                    ['Plastic roots and iron bark', false],
                    ['Golden apples and silver cones', false],
                ],
            ],
            [
                'name' => 'How do people use dried leaves and seed oil according to the passage?',
                'description' => $passage1,
                'solution' => 'People mix dried leaves with stored grain to keep pests away and press seed oil for soaps and lamps.',
                'options' => [
                    ['Dried leaves keep pests out of stored grain, and seed oil makes soaps and lamps', true],
                    ['Dried leaves and seed oil are used to build concrete walls', false],
                    ['They are thrown into rivers to feed fish', false],
                    ['They are painted bright blue for toys', false],
                ],
            ],
            [
                'name' => 'What two promises did Tara make for the tree and yard?',
                'description' => $passage1,
                'solution' => 'Tara promised to keep the yard clean and water the tree whenever the soil grew dry.',
                'options' => [
                    ['To keep the yard clean and water the tree when the soil grew dry', true],
                    ['To cut down the branches and sell the wood', false],
                    ['To hide the seeds inside a cupboard', false],
                    ['To stop sweeping the yard completely', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: People mix dried leaves with stored _______ to keep pests away.',
                'description' => $passage1,
                'solution' => 'The passage states: "mix dried leaves with stored grain to keep pests away".',
                'options' => [
                    ['grain', true],
                    ['pencils', false],
                    ['shoes', false],
                    ['marbles', false],
                ],
            ],
            [
                'name' => 'True or False: Tara decided to cut down the tree because its leaves tasted bitter.',
                'description' => $passage1,
                'solution' => 'False. She promised to keep the yard clean and water the tree whenever the soil grew dry.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => "What was the weaver chick's first home?",
                'description' => $passage2,
                'solution' => 'The weaver chick first knew only the smooth curve of its speckled egg.',
                'options' => [
                    ['A speckled egg', true],
                    ['A wooden birdcage', false],
                    ['A hollow rock cave', false],
                    ['A deep village pond', false],
                ],
            ],
            [
                'name' => 'How did the woven grass nest move in the breeze?',
                'description' => $passage2,
                'solution' => 'The warm woven grass swayed gently in the breeze.',
                'options' => [
                    ['It swayed gently in the breeze', true],
                    ['It spun like a fast bicycle wheel', false],
                    ['It sank straight into the mud', false],
                    ['It stayed frozen stiff like stone', false],
                ],
            ],
            [
                'name' => 'What did the chick see when it flew past the leafy boughs into the wide sky?',
                'description' => $passage2,
                'solution' => 'It saw fields, ponds, and other birds gliding above the trees.',
                'options' => [
                    ['Fields, ponds, and other birds gliding above the trees', true],
                    ['Submarines sailing deep underwater', false],
                    ['Cars racing inside dark tunnels', false],
                    ['Snowmen standing in empty deserts', false],
                ],
            ],
            [
                'name' => 'How did each flight change what the chick knew?',
                'description' => $passage2,
                'solution' => 'Every flight added a new chapter to what the young bird knew about its world.',
                'options' => [
                    ['Each flight added a new chapter to what it knew about its world', true],
                    ['Each flight made it forget where its nest was', false],
                    ['Each flight made its world feel smaller than an egg', false],
                    ['Nothing changed after it started flying', false],
                ],
            ],
            [
                'name' => "Multiple Choice: When did the chick's world grow beyond the nest?",
                'description' => $passage2,
                'solution' => 'Its world grew after it learned to flap its wings and fly outward.',
                'options' => [
                    ['After it learned to flap its wings and fly outward', true],
                    ['Before its egg was laid', false],
                    ['When it stayed hidden under a stone', false],
                    ['While it remained asleep inside the shell', false],
                ],
            ],
            [
                'name' => 'True or False: The chick only ever saw the inside of its egg.',
                'description' => $passage2,
                'solution' => 'False. It saw the woven nest, leafy boughs, fields, ponds, and other birds in the wide sky.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section B — Compound Words & Present–Past Verbs (Q13-Q20)
            [
                'name' => 'Classify as Open, Closed, or Hyphenated compound word: "something"',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Compound Words (Open, Closed, Hyphenated)',
                'solution' => '"something" is joined into a single word without a space or hyphen, so it is a Closed compound word.',
                'options' => [
                    ['Closed', true],
                    ['Open', false],
                    ['Hyphenated', false],
                ],
            ],
            [
                'name' => 'Classify as Open, Closed, or Hyphenated compound word: "well trained"',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Compound Words',
                'solution' => 'Written with a space as two separate words ("well trained"), it is an Open compound word.',
                'options' => [
                    ['Open', true],
                    ['Closed', false],
                    ['Hyphenated', false],
                ],
            ],
            [
                'name' => 'Classify as Open, Closed, or Hyphenated compound word: "cleanliness-parting"',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Compound Words',
                'solution' => 'Joined with a hyphen (-), it is a Hyphenated compound word.',
                'options' => [
                    ['Hyphenated', true],
                    ['Open', false],
                    ['Closed', false],
                ],
            ],
            [
                'name' => 'Classify as Open, Closed, or Hyphenated compound word: "thought-provoking"',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Compound Words',
                'solution' => 'Joined with a hyphen (-), "thought-provoking" is a Hyphenated compound word.',
                'options' => [
                    ['Hyphenated', true],
                    ['Open', false],
                    ['Closed', false],
                ],
            ],
            [
                'name' => 'Match the present verb "make" to its past form:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Present–Past Verbs',
                'solution' => 'The past tense of "make" is "made".',
                'options' => [
                    ['made', true],
                    ['found', false],
                    ['told', false],
                    ['maked', false],
                ],
            ],
            [
                'name' => 'Match the present verb "discover" to its past form:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Present–Past Verbs',
                'solution' => 'The past tense of "discover" is "discovered".',
                'options' => [
                    ['discovered', true],
                    ['became', false],
                    ['gave', false],
                    ['discovering', false],
                ],
            ],
            [
                'name' => 'Write the past tense of "tell":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Present–Past Verbs',
                'solution' => 'The past tense of "tell" is "told".',
                'options' => [
                    ['told', true],
                    ['telled', false],
                    ['telling', false],
                    ['tells', false],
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

            // Section B — Personification, Rhymes & Describing Words (Q21-Q28)
            [
                'name' => 'Does this sentence show personification? "The flowers danced merrily in the breeze."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Personification, Rhymes & Describing Words',
                'solution' => 'Yes. Giving human action ("danced merrily") to flowers is personification.',
                'options' => [
                    ['Yes', true],
                    ['No', false],
                ],
            ],
            [
                'name' => 'Does this sentence show personification? "Dry leaves fell on the garden path."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Personification',
                'solution' => 'No. Falling onto a path is a natural, non-human action.',
                'options' => [
                    ['No', true],
                    ['Yes', false],
                ],
            ],
            [
                'name' => 'Give a word that rhymes with "light" (from the bird/sky theme):',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Rhyming Words',
                'solution' => '"flight" (or "bright") ends with "-ight" and rhymes with "light".',
                'options' => [
                    ['flight', true],
                    ['leaf', false],
                    ['branch', false],
                    ['pond', false],
                ],
            ],
            [
                'name' => 'Give a word that rhymes with "tree" (from the nature theme):',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Rhyming Words',
                'solution' => '"bee" (or "free") ends with "-ee" and rhymes with "tree".',
                'options' => [
                    ['bee', true],
                    ['sky', false],
                    ['bark', false],
                    ['seed', false],
                ],
            ],
            [
                'name' => 'Choose a describing word from (pale, round, wooden, hanging) for a "bird\'s nest":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Describing Words',
                'solution' => '"hanging" (or "round") describes a weaver bird\'s nest—here "hanging" fits nicely.',
                'options' => [
                    ['hanging', true],
                    ['pale', false],
                    ['wooden', false],
                    ['bitter', false],
                ],
            ],
            [
                'name' => 'Choose a describing word from (pale, round, wooden, hanging) for a colour that is light, not dark:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Describing Words',
                'solution' => '"pale" describes a light, soft colour rather than a dark shade.',
                'options' => [
                    ['pale', true],
                    ['wooden', false],
                    ['hanging', false],
                    ['round', false],
                ],
            ],
            [
                'name' => 'Choose a describing word from (green, brown, small, thin) for a "nestling" (baby bird):',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Describing Words',
                'solution' => '"small" accurately describes a newly hatched nestling.',
                'options' => [
                    ['small', true],
                    ['green', false],
                    ['wooden', false],
                    ['bitter', false],
                ],
            ],
            [
                'name' => 'Complete the rhyme pair: "Whenever I wish to rest, / My little nest is the _______."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Rhyming Words',
                'solution' => '"best" rhymes with "rest" and "nest" and completes the thought naturally.',
                'options' => [
                    ['best', true],
                    ['tall', false],
                    ['high', false],
                    ['tree', false],
                ],
            ],

            // Section B — Modals & Nature/Spice Vocabulary (Q29-Q36)
            [
                'name' => 'Choose the right modal: We _______ (should / used to) ask an elder before using any home remedy.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Modals (may, should, can, must, need to, used to)',
                'solution' => '"should" gives safe, wise advice.',
                'options' => [
                    ['should', true],
                    ['used to', false],
                ],
            ],
            [
                'name' => 'Choose the right modal: My grandmother _______ (used to / can) make herbal remedies for cold and cough.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Modals',
                'solution' => '"used to" describes something Grandmother regularly did in the past.',
                'options' => [
                    ['used to', true],
                    ['must', false],
                ],
            ],
            [
                'name' => 'Choose the right modal: You _______ (must / used to) close the tap tightly after washing.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Modals',
                'solution' => '"must" expresses a strong rule/necessity to save water.',
                'options' => [
                    ['must', true],
                    ['used to', false],
                ],
            ],
            [
                'name' => 'Choose the right modal: Cardamom and fennel _______ (can / used to) help with digestion after meals.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Modals',
                'solution' => '"can" expresses a helpful ability/property of cardamom and fennel.',
                'options' => [
                    ['can', true],
                    ['used to', false],
                ],
            ],
            [
                'name' => 'Choose the right modal: I _______ (need to / used to) grind the spices finely before mixing.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Modals',
                'solution' => '"need to" expresses a necessary step before mixing.',
                'options' => [
                    ['need to', true],
                    ['used to', false],
                ],
            ],
            [
                'name' => 'Choose the right modal: You _______ (may / used to) bring a dry leaf to show the class.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Modals',
                'solution' => '"may" gives polite permission.',
                'options' => [
                    ['may', true],
                    ['used to', false],
                ],
            ],
            [
                'name' => 'What does "locusts" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Nature Vocabulary',
                'solution' => '"locusts" are large swarming insects related to grasshoppers that can damage crops.',
                'options' => [
                    ['Insects that can damage crops', true],
                    ['Types of river fish', false],
                    ['Sweet desert fruits', false],
                    ['Tall banyan roots', false],
                ],
            ],
            [
                'name' => 'What does "purifies" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Nature Vocabulary',
                'solution' => '"purifies" means makes clean or removes harmful particles.',
                'options' => [
                    ['Makes clean or removes harmful particles', true],
                    ['Bakes in an oven', false],
                    ['Covers in dark mud', false],
                    ['Cuts into small squares', false],
                ],
            ],

            // Section B — More Verbs, Modals & Spice/Nature Checks (Q37-Q42)
            [
                'name' => 'Write the past tense of "become":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Verbs, Modals & Spice Checks',
                'solution' => 'The past tense of "become" is "became".',
                'options' => [
                    ['became', true],
                    ['becomed', false],
                    ['becoming', false],
                    ['becomes', false],
                ],
            ],
            [
                'name' => 'Write the past tense of "find":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Present–Past Verbs',
                'solution' => 'The past tense of "find" is "found".',
                'options' => [
                    ['found', true],
                    ['finded', false],
                    ['finding', false],
                    ['finds', false],
                ],
            ],
            [
                'name' => 'Match modal "should" with its function:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Modals',
                'solution' => '"should" is used to give friendly advice or a recommendation.',
                'options' => [
                    ['Advice', true],
                    ['Past habit', false],
                    ['Future promise', false],
                    ['Greeting', false],
                ],
            ],
            [
                'name' => 'Match modal "need to" with its function:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Modals',
                'solution' => '"need to" expresses necessity.',
                'options' => [
                    ['Necessity', true],
                    ['Past habit', false],
                    ['Polite greeting', false],
                    ['Exclamation', false],
                ],
            ],
            [
                'name' => 'Which kitchen spice is golden-yellow and used for digestion, energy, and reducing body pain?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Healing Spices',
                'solution' => 'Turmeric (haldi) is golden-yellow and traditionally used for healing and reducing pain.',
                'options' => [
                    ['Turmeric (haldi)', true],
                    ['Fenugreek', false],
                    ['Black pepper', false],
                    ['Clove', false],
                ],
            ],
            [
                'name' => 'Which herb is known as a common medicinal herb in India and is used in herbal teas or mouth care?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Healing Spices & Herbs',
                'solution' => 'Tulsi (holy basil) is a well-known medicinal herb in India used in herbal teas and care.',
                'options' => [
                    ['Tulsi', true],
                    ['Asafoetida', false],
                    ['Mustard', false],
                    ['Cinnamon', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'Helping Nature: Which three-sentence response explains how planting and caring for trees helps people and wildlife?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Questions 43–50)',
                'solution' => 'It clearly connects tree care with clean air, cool shade, food, and shelter for birds and animals.',
                'options' => [
                    ['Planting and watering trees gives people fresh oxygen, cool shade, and useful fruits. Leafy branches also offer safe homes and food for birds, bees, and squirrels. Caring for trees keeps our air clean and protects wildlife.', true],
                    ['Tree leaf air bird.', false],
                    ['Cutting down green trees helps birds build nests faster.', false],
                    ['Yesterday I forgot my red pencil box.', false],
                ],
            ],
            [
                'name' => 'A Tree Around You: Which short paragraph with a title describes a tree you see often (location, appearance, and value)?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: A Tree Around You',
                'solution' => 'It includes a clear title, where the tree stands, what it looks like, and why it is valuable.',
                'options' => [
                    ['Title: The Park Banyan. Beside our park stands an old banyan tree with wide branches and hanging aerial roots. Its glossy green leaves make a cool umbrella of shade. Families rest beneath it while birds chirp above.', true],
                    ['Park root shade bird.', false],
                    ['Trees have no branches, roots, or shade.', false],
                    ['Our park has only plastic trees inside glass jars.', false],
                ],
            ],
            [
                'name' => "A Bird's Growing World: Which four-sentence response describes how a bird's view changes from egg to nest to flying high?",
                'description' => "SECTION C – CREATIVE & FUNCTIONAL WRITING: A Bird's Growing World",
                'solution' => 'It traces the bird’s changing view from inside the egg, to the straw nest, to leafy twigs, to the wide sky.',
                'options' => [
                    ['Inside its egg, the bird thinks the world is small and round. Later, in its cosy nest, the world becomes warm straw. On twigs, it sees bright green leaves everywhere. Flying high finally shows wide fields and open skies!', true],
                    ['Egg straw leaf sky.', false],
                    ['Birds stay inside eggs forever and never open their eyes.', false],
                    ['Fields and ponds look invisible from the sky.', false],
                ],
            ],
            [
                'name' => 'How a Fish Sees the World: Which four-sentence response imagines how a fish experiences water, bubbles, plants, and light above the surface?',
                'description' => "SECTION C – CREATIVE & FUNCTIONAL WRITING: A Fish's World",
                'solution' => 'It creatively imagines swimming among swaying water plants, rising silver bubbles, and shimmering light above.',
                'options' => [
                    ['To a small fish, the pond feels like a cool blue palace full of dancing ripples. Green water plants wave gently like forest trees while silver bubbles float upward. Looking up, sunlight shimmers like liquid gold across the ceiling of the water!', true],
                    ['Fish bubble plant gold.', false],
                    ['Fish walk to school wearing leather boots.', false],
                    ['Ponds are completely dry and dusty inside.', false],
                ],
            ],
            [
                'name' => 'Everyday Kitchen Remedies: Which response shares two everyday spices and how they are used safely at home?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Everyday Kitchen Remedies',
                'solution' => 'It names two real kitchen spices (fennel and black pepper/cardamom) and safe, elder-guided home uses.',
                'options' => [
                    ['1. Fennel seeds (saunf) are chewed after meals to freshen breath and aid digestion. 2. A pinch of black pepper (kali mirch) in warm soup or herbal tea helps comfort a mild sore throat with an elder’s guidance.', true],
                    ['1. Pour boiling chilli oil into ears. 2. Eat soap for tummy ache.', false],
                    ['Fennel pepper soup tea.', false],
                    ['Spices have zero aroma or benefit.', false],
                ],
            ],
            [
                'name' => 'Spice Riddle: Which 4-line riddle describes a spice’s colour, smell, or benefit, ending with "Who am I?"',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Spice Riddle',
                'solution' => 'It gives four clear clues about clove (dark brown nail-like bud, strong aroma, toothache relief) ending with "Who am I?".',
                'options' => [
                    ['I look like a tiny dark-brown nail, / With a strong warm scent that does not fail. / Elders keep me near for a toothache sting, / And add my aroma to rice I bring. Who am I? (Clove)', true],
                    ['I am a table. Look at my four legs. Table.', false],
                    ['Brown nail scent tooth.', false],
                    ['Spices never have any smell or shape.', false],
                ],
            ],
            [
                'name' => 'Leaf Card Description: Which three-sentence note describes a leaf you collected and one useful quality of its plant?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Leaf Card Description',
                'solution' => 'It names a leaf (tulsi / curry / neem), describes its appearance, and notes a real helpful quality.',
                'options' => [
                    ['Leaf Name: Tulsi Leaf. This small, soft green leaf has slightly toothed edges and a pleasant spicy scent. Families brew tulsi leaves in warm tea to soothe mild colds and coughs.', true],
                    ['Leaf: Stone. Look: Heavy. Use: None.', false],
                    ['Tulsi leaf scent tea.', false],
                    ['Leaves are only made out of green plastic.', false],
                ],
            ],
            [
                'name' => 'Protecting Water & Trees: Which three short sentences explain why saving water and caring for trees are both vital for life?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Protecting Water & Trees',
                'solution' => 'It clearly links saving water and caring for trees to healthy growth, clean air, and life on Earth.',
                'options' => [
                    ['Clean water keeps every living creature hydrated and helps plants grow tall. Trees give us fresh oxygen, hold rainwater in the soil, and cool our surroundings. Protecting both water and trees keeps our Earth healthy for all.', true],
                    ['Water oxygen soil Earth.', false],
                    ['Wasting water helps trees grow faster.', false],
                    ['Living things do not need water or air.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Neem Baba, Assessment-1',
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
