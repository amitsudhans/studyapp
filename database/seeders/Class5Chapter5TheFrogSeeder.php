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

class Class5Chapter5TheFrogSeeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("The Frog, Assessment") under CBSE/NCERT -> Class 5 -> English -> Chapter 5: The Frog.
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
                'name' => 'Chapter 5: The Frog',
                'subject_id' => $subject->id,
                'standard_id' => $standard->id,
            ],
            ['syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (Questions 1–6)\n"
            .'After a cool rain shower, green frogs gathered near a quiet garden pond ringed with reeds and damp stones. '
            .'As a tiny young swimmer earlier, a frog had darted through clear water before growing strong back legs for leaping and webbed feet for gliding smoothly across the pond. '
            .'While snapping up passing insects in a flash, each frog stayed alert so hungry snakes could not surprise it among the leaves.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'In a deep river and along nearby coasts, many water creatures have special ways of living. '
            .'The Ganges river dolphin—our national aquatic animal—cannot see clearly, so it uses sounds to find its way through water. '
            .'Nearby, octopuses with eight flexible arms and starfish with five arms move across the seabed in their own unique ways.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'Where did green frogs gather after a cool rain shower?',
                'description' => $passage1,
                'solution' => 'Green frogs gathered near a quiet garden pond ringed with reeds and damp stones.',
                'options' => [
                    ['Near a quiet garden pond ringed with reeds and damp stones', true],
                    ['Inside a noisy city bus stand', false],
                    ['On top of a snowy mountain peak', false],
                    ['Under a dry desert sand dune', false],
                ],
            ],
            [
                'name' => 'What did a frog have as a tiny young swimmer before growing strong back legs?',
                'description' => $passage1,
                'solution' => 'As a tiny young swimmer (tadpole), it darted through clear water before growing strong back legs and webbed feet.',
                'options' => [
                    ['It darted through clear water as a tiny young swimmer before growing back legs', true],
                    ['It had feathered wings and flew over tall pine trees', false],
                    ['It wore heavy leather boots and walked on highways', false],
                    ['It had eight arms and lived on the deep seabed', false],
                ],
            ],
            [
                'name' => 'How do frogs move smoothly in water?',
                'description' => $passage1,
                'solution' => 'Frogs use their webbed feet for gliding smoothly across the pond.',
                'options' => [
                    ['Using their webbed feet for gliding smoothly', true],
                    ['Using wooden oars and paper sails', false],
                    ['Using long horns and iron shoes', false],
                    ['By rolling over dry stones on land', false],
                ],
            ],
            [
                'name' => 'Why did each frog stay alert among the leaves?',
                'description' => $passage1,
                'solution' => 'Each frog stayed alert so hungry snakes could not surprise it among the leaves.',
                'options' => [
                    ['So hungry snakes could not surprise it', true],
                    ['To wait for a school bus near the reeds', false],
                    ['To count stars in the daytime sky', false],
                    ['To hide from passing butterflies', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: A quiet garden pond was ringed with reeds and _______ stones.',
                'description' => $passage1,
                'solution' => 'The passage states: "ringed with reeds and damp stones."',
                'options' => [
                    ['damp', true],
                    ['boiling', false],
                    ['paper', false],
                    ['plastic', false],
                ],
            ],
            [
                'name' => 'True or False: Frogs have no need to stay alert near hungry snakes.',
                'description' => $passage1,
                'solution' => 'False. Each frog stayed alert so hungry snakes could not surprise it.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'What is named as our national aquatic animal in the passage?',
                'description' => $passage2,
                'solution' => 'The Ganges river dolphin is named as our national aquatic animal.',
                'options' => [
                    ['The Ganges river dolphin', true],
                    ['The golden eagle', false],
                    ['The starfish', false],
                    ['The octopus', false],
                ],
            ],
            [
                'name' => 'How does the Ganges river dolphin find its way in water when it cannot see clearly?',
                'description' => $passage2,
                'solution' => 'It uses sounds to find its way through water.',
                'options' => [
                    ['It uses sounds to find its way through water', true],
                    ['It wears bright spectacles on its nose', false],
                    ['It carries a torch underwater', false],
                    ['It asks starfish for directions', false],
                ],
            ],
            [
                'name' => 'How many arms does an octopus have according to the passage?',
                'description' => $passage2,
                'solution' => 'The passage mentions octopuses with eight flexible arms.',
                'options' => [
                    ['Eight', true],
                    ['Five', false],
                    ['Two', false],
                    ['Twelve', false],
                ],
            ],
            [
                'name' => 'What creature is mentioned with five arms?',
                'description' => $passage2,
                'solution' => 'The passage mentions starfish with five arms.',
                'options' => [
                    ['Starfish', true],
                    ['Octopus', false],
                    ['Ganges river dolphin', false],
                    ['Green frog', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: Why does the Ganges river dolphin rely on sounds?',
                'description' => $passage2,
                'solution' => 'It relies on sounds because it cannot see clearly in the water.',
                'options' => [
                    ['Because it cannot see clearly in the water', true],
                    ['Because it wants to fly over mountains', false],
                    ['Because it lives inside a wooden cupboard', false],
                    ['Because it sings songs for frogs', false],
                ],
            ],
            [
                'name' => 'True or False: All water creatures move and sense their surroundings in the exact same way.',
                'description' => $passage2,
                'solution' => 'False. Water creatures have their own special, unique ways of living, moving, and sensing.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section B — Conjunctions (Q13-Q20)
            [
                'name' => 'Fill in the blank (and / or / but / so / because): Frog colours blend with green grass _______ leafy bushes.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Conjunctions (and / or / but / so / because)',
                'solution' => '"and" joins two similar items: green grass and leafy bushes.',
                'options' => [
                    ['and', true],
                    ['but', false],
                    ['because', false],
                    ['so', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Would you like to read about frogs _______ tadpoles?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Conjunctions',
                'solution' => '"or" offers a choice between reading about frogs or tadpoles.',
                'options' => [
                    ['or', true],
                    ['because', false],
                    ['so', false],
                    ['but', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: I love hopping in the rain, _______ I must watch out for snakes!',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Conjunctions',
                'solution' => '"but" connects two contrasting ideas.',
                'options' => [
                    ['but', true],
                    ['because', false],
                    ['or', false],
                    ['and', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Frogs swim easily in ponds _______ they have webbed feet.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Conjunctions',
                'solution' => '"because" gives the reason why frogs swim easily.',
                'options' => [
                    ['because', true],
                    ['but', false],
                    ['or', false],
                    ['so', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: The dolphin cannot see well, _______ it uses sound to navigate.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Conjunctions',
                'solution' => '"so" shows the result of not being able to see well.',
                'options' => [
                    ['so', true],
                    ['because', false],
                    ['but', false],
                    ['or', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Toads have dry, bumpy skin, _______ frogs usually have smooth, moist skin.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Conjunctions',
                'solution' => '"but" contrasts the skin of toads with the skin of frogs.',
                'options' => [
                    ['but', true],
                    ['so', false],
                    ['because', false],
                    ['or', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: We saw a frog _______ a duck near the pond.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Conjunctions',
                'solution' => '"and" joins the two animals seen near the pond.',
                'options' => [
                    ['and', true],
                    ['but', false],
                    ['because', false],
                    ['so', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: The rain puddle was deep, _______ the children wore rain boots.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Conjunctions',
                'solution' => '"so" shows the result/action taken because the puddle was deep.',
                'options' => [
                    ['so', true],
                    ['because', false],
                    ['but', false],
                    ['or', false],
                ],
            ],

            // Section B — Sentence Rearrangement (Q21-Q25)
            [
                'name' => 'Rearrange to form a correct sentence: hunts / night / the / silently / tiger / at',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sentence Rearrangement',
                'solution' => 'Correct word order: "The tiger hunts silently at night."',
                'options' => [
                    ['The tiger hunts silently at night.', true],
                    ['Tiger hunts the silently at night.', false],
                    ['Hunts the tiger at night silently.', false],
                    ['At night the silently tiger hunts.', false],
                ],
            ],
            [
                'name' => 'Rearrange to form a correct sentence: elephants / in / forests / live / large / groups / in',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sentence Rearrangement',
                'solution' => 'Correct word order: "Elephants live in large groups in forests."',
                'options' => [
                    ['Elephants live in large groups in forests.', true],
                    ['Elephants live large in groups forests.', false],
                    ['In groups large, elephants live in forests.', false],
                    ['Forests in elephants live large groups in.', false],
                ],
            ],
            [
                'name' => 'Rearrange to form a correct sentence: web / a / spider / carefully / its / weaves',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sentence Rearrangement',
                'solution' => 'Correct word order: "A spider carefully weaves its web."',
                'options' => [
                    ['A spider carefully weaves its web.', true],
                    ['Spider carefully weaves its web a.', false],
                    ['Carefully a spider weaves web its.', false],
                    ['Its web weaves a spider carefully.', false],
                ],
            ],
            [
                'name' => 'Rearrange to form a correct sentence: crocodile / waits / the / silently / riverbank / the / near',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sentence Rearrangement',
                'solution' => 'Correct word order: "The crocodile waits silently near the riverbank."',
                'options' => [
                    ['The crocodile waits silently near the riverbank.', true],
                    ['Crocodile waits the silently the near riverbank.', false],
                    ['The silently crocodile waits near the riverbank.', false],
                    ['Near the silently crocodile waits riverbank the.', false],
                ],
            ],
            [
                'name' => 'Rearrange to form a correct sentence: a / swims / turtle / slowly / in / ocean / the',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sentence Rearrangement',
                'solution' => 'Correct word order: "A turtle swims slowly in the ocean."',
                'options' => [
                    ['A turtle swims slowly in the ocean.', true],
                    ['Swims turtle slowly an ocean in.', false],
                    ['The ocean swims a slowly turtle in.', false],
                    ['Slowly in a turtle swims the ocean.', false],
                ],
            ],

            // Section B — Vocabulary & Sound Pairs (Q26-Q33)
            [
                'name' => 'What does "webbed" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary & Sound Pairs',
                'solution' => '"webbed" means having toes joined together by thin skin like a paddle.',
                'options' => [
                    ['Having toes joined by skin like a paddle', true],
                    ['Made of clear glass', false],
                    ['Covered in dry sand', false],
                    ['Broken into small pieces', false],
                ],
            ],
            [
                'name' => 'What does "damp" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary',
                'solution' => '"damp" means slightly wet or moist.',
                'options' => [
                    ['Slightly wet or moist', true],
                    ['Completely frozen solid', false],
                    ['Extremely dry and dusty', false],
                    ['Bright and noisy', false],
                ],
            ],
            [
                'name' => 'What does "croak" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary',
                'solution' => '"croak" is the low, hoarse sound made by a frog.',
                'options' => [
                    ['A low, hoarse sound made by a frog', true],
                    ["A sweet songbird's tune", false],
                    ['A loud clap of thunder', false],
                    ['A gentle whisper in class', false],
                ],
            ],
            [
                'name' => 'What does "beware" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary',
                'solution' => '"beware" means to be on guard or watch out for danger.',
                'options' => [
                    ['Be on guard or watch out for danger', true],
                    ['Fall fast asleep', false],
                    ['Jump happily into a puddle', false],
                    ['Forget everything quickly', false],
                ],
            ],
            [
                'name' => 'Do "bet" and "bat" have the same or different vowel sounds?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sound Pairs',
                'solution' => '"bet" (/e/) and "bat" (/æ/) have different vowel sounds.',
                'options' => [
                    ['Different', true],
                    ['Same', false],
                ],
            ],
            [
                'name' => 'Do "set" and "sat" have the same or different vowel sounds?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sound Pairs',
                'solution' => '"set" (/e/) and "sat" (/æ/) have different vowel sounds.',
                'options' => [
                    ['Different', true],
                    ['Same', false],
                ],
            ],
            [
                'name' => 'Do "men" and "man" have the same or different vowel sounds?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sound Pairs',
                'solution' => '"men" (/e/) and "man" (/æ/) have different vowel sounds.',
                'options' => [
                    ['Different', true],
                    ['Same', false],
                ],
            ],
            [
                'name' => 'Do "leg" and "lag" have the same or different vowel sounds?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sound Pairs',
                'solution' => '"leg" (/e/) and "lag" (/æ/) have different vowel sounds.',
                'options' => [
                    ['Different', true],
                    ['Same', false],
                ],
            ],

            // Section B — Frog vs. Toad & Aquatic Creatures (Q34-Q42)
            [
                'name' => 'True or False: Frogs usually have smooth, moist skin, whereas toads have dry, rough, bumpy skin.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Frog vs. Toad & Aquatic Creatures',
                'solution' => 'True. Frogs typically have smooth, moist skin, while toads have dry, bumpy skin.',
                'options' => [
                    ['True', true],
                    ['False', false],
                ],
            ],
            [
                'name' => 'Which creature is our national aquatic animal?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Aquatic Creatures',
                'solution' => 'The Ganges river dolphin is India’s national aquatic animal.',
                'options' => [
                    ['Ganges river dolphin', true],
                    ['Golden eagle', false],
                    ['Peacock', false],
                    ['Bengal tiger', false],
                ],
            ],
            [
                'name' => 'Which sea creature has eight arms?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Aquatic Creatures',
                'solution' => 'An octopus has eight flexible arms.',
                'options' => [
                    ['octopus', true],
                    ['sparrow', false],
                    ['starfish', false],
                    ['seahorse', false],
                ],
            ],
            [
                'name' => 'Which sea creature can puff itself up or has spines?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Aquatic Creatures',
                'solution' => 'A puffer fish can puff itself up with water or air when threatened.',
                'options' => [
                    ['puffer fish', true],
                    ['camel', false],
                    ['tortoise', false],
                    ['earthworm', false],
                ],
            ],
            [
                'name' => 'Which marine animal is famous for its horse-like head and upright posture?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Aquatic Creatures',
                'solution' => 'A seahorse has a horse-like head and swims in an upright posture.',
                'options' => [
                    ['seahorse', true],
                    ['yak', false],
                    ['catfish', false],
                    ['jellyfish', false],
                ],
            ],
            [
                'name' => 'What is "dew"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary',
                'solution' => '"dew" is tiny drops of moisture that form overnight on cool surfaces like leaves and grass.',
                'options' => [
                    ['Tiny drops of moisture that form overnight on cool surfaces', true],
                    ['Dry desert sand', false],
                    ['Thick black smoke', false],
                    ['Hard river pebbles', false],
                ],
            ],
            [
                'name' => 'What does "flick" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary',
                'solution' => '"flick" means to move quickly and lightly with a sudden snap.',
                'options' => [
                    ['Move quickly and lightly', true],
                    ['Dig a deep tunnel', false],
                    ['Sleep all afternoon', false],
                    ['Carry heavy stones', false],
                ],
            ],
            [
                'name' => 'Do "met" and "mat" have the same or different vowel sounds?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sound Pairs',
                'solution' => '"met" (/e/) and "mat" (/æ/) have different vowel sounds.',
                'options' => [
                    ['Different', true],
                    ['Same', false],
                ],
            ],
            [
                'name' => 'What does "muddy" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary',
                'solution' => '"muddy" means covered with or full of wet earth or mud.',
                'options' => [
                    ['Covered with or full of wet earth or mud', true],
                    ['Bright and shiny like gold', false],
                    ['Clean and freshly ironed', false],
                    ['High above the clouds', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'Reply to Hopper the Frog: Which short reply best shares what you like to do in rain or sunshine and asks about pond life?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Questions 43–50)',
                'solution' => 'A friendly reply shares personal rain/sunshine activities and asks Hopper curious questions about pond life.',
                'options' => [
                    ['Dear Hopper, I loved reading your message! During rain showers, I enjoy sailing paper boats in puddles and listening to raindrops. On sunny days, I like riding my bicycle in the park. What games do you play with other frogs in the pond?', true],
                    ['Hopper rain puddle Tuesday.', false],
                    ['I hate ponds and never go outside in rain or sunshine.', false],
                    ['Yesterday I forgot my red ruler at home.', false],
                ],
            ],
            [
                'name' => 'Living in Water and on Land: Which three-sentence response best imagines what it would feel like to live both in water and on land like a frog?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Living in Water and on Land',
                'solution' => 'It uses three clear sentences imagining both swimming underwater and hopping on land.',
                'options' => [
                    ['Living both in water and on land would feel like having two exciting worlds to explore! In the cool pond, I could glide smoothly using webbed feet whenever the afternoon gets hot. On land, I would leap across green grass and rest on shady stones.', true],
                    ['Water land grass stone.', false],
                    ['Frogs cannot live on land or in water.', false],
                    ['Swimming is only for wooden tables and chairs.', false],
                ],
            ],
            [
                'name' => 'Hopping High & Swimming with Webbed Feet: Which two-sentence response best describes fun jumps you would take and how webbed feet help in water?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Hopping & Swimming',
                'solution' => 'It connects strong back legs/fun jumps with how webbed feet push water like paddles.',
                'options' => [
                    ['If I could hop high like a frog, I would leap joyfully over garden hedges and wide puddles in a single bound. In water, webbed feet act like wide paddles that push water back and help me swim swiftly.', true],
                    ['Webbed feet make it impossible to swim in water.', false],
                    ['Hedge puddle paddle foot.', false],
                    ['I would sit still and never jump or swim.', false],
                ],
            ],
            [
                'name' => "Frog vs. Fish: Which two-sentence response accurately compares how a frog's life differs from a fish's life?",
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Frog vs. Fish',
                'solution' => 'It accurately contrasts amphibians (frogs living in water and on land) with fish (living only in water with gills and fins).',
                'options' => [
                    ['A frog can live both in water and on land, breathing with lungs and moist skin as an adult. A fish lives only in water, breathing through gills and swimming with fins.', true],
                    ['Both frogs and fish fly high in the clouds every morning.', false],
                    ['Frog fish lung gill.', false],
                    ['Fish hop across dry gardens on four legs.', false],
                ],
            ],
            [
                'name' => "Webbed Feet vs. Diver Flippers: Which two-sentence response explains how a frog's webbed feet are similar to flippers used by scuba divers?",
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Webbed Feet vs. Flippers',
                'solution' => 'Both have a wide, flat surface that pushes more water backward to move forward faster.',
                'options' => [
                    ["A frog's webbed feet have skin stretched between the toes to form a broad paddle. Scuba divers wear wide rubber flippers for the same reason—to push more water and glide faster underwater.", true],
                    ['Divers wear flippers to climb tall banyan trees.', false],
                    ['Paddle rubber water toe.', false],
                    ['Frogs wear rubber shoes made in factories.', false],
                ],
            ],
            [
                'name' => "My Frog's World: Which short paragraph best describes a pond, rainy area, or garden setting for a frog?",
                'description' => "SECTION C – CREATIVE & FUNCTIONAL WRITING: My Frog's World",
                'solution' => 'It paints a vivid picture of a frog’s pond and garden habitat using descriptive words.',
                'options' => [
                    ['My frog lives in a cool, muddy pond surrounded by tall green reeds and smooth damp stones. Bright lily pads float like little rafts on the shimmering water. After a soft rain shower, tiny dew drops sparkle on every leaf.', true],
                    ['Pond reed stone lily.', false],
                    ['My frog lives inside a hot oven with dry sand.', false],
                    ['Gardens have no leaves, water, or stones.', false],
                ],
            ],
            [
                'name' => 'Aquatic Animal Facts: Which response picks two water creatures and gives one accurate fact about each?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Aquatic Animal Facts',
                'solution' => 'It names two water creatures (seahorse and puffer fish) and gives one accurate fact for each.',
                'options' => [
                    ['1. A seahorse has a horse-like head and swims upright while curling its tail around sea plants. 2. A puffer fish swells up like a spiky ball when it feels threatened.', true],
                    ['1. Starfish have twenty wings for flying. 2. Octopuses live in deserts.', false],
                    ['Seahorse puffer tail ball.', false],
                    ['All water creatures have fur and feathers.', false],
                ],
            ],
            [
                'name' => 'Drawing Steps in Words: Which response gives three clear steps (using First, Next, and Lastly) showing how to draw a simple pond or water bird?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Drawing Steps in Words',
                'solution' => 'It uses clear sequence words (First, Next, Lastly) with three easy-to-follow drawing steps.',
                'options' => [
                    ['First, draw a wide oval shape for the pond and add smooth stones along the edge. Next, sketch a curved swan floating in the middle with gentle ripples around it. Lastly, add tall reeds and colour the water bright blue.', true],
                    ['Oval stone swan reed.', false],
                    ['Throw away your pencil and close your notebook.', false],
                    ['First, sleep. Next, eat. Lastly, forget drawing.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'The Frog, Assessment',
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
