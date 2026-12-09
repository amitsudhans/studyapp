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

class Class5Chapter5TheFrogAssessment1Seeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("The Frog, Assessment-1") under CBSE/NCERT -> Class 5 -> English -> Chapter 5: The Frog.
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
            .'During monsoon rains, small frogs hopped happily across wet grass and perched on smooth stones beside a rain-filled pool. '
            .'With green and brown shades matching the foliage, they blended quietly into plants and leaves while calling out in lively voices. '
            .'Whenever a shadow moved nearby, they leaped swiftly into the water and kicked with webbed feet.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'Beneath ocean waves live many curious animals that amaze observers. '
            .'A jellyfish drifts gracefully with trailing tentacles, while a star-shaped sea creature rests along rocks and a seahorse holds onto sea grass with its curled tail. '
            .'Each creature has adapted to life in water in its own special way.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'Where did small frogs hop during monsoon rains?',
                'description' => $passage1,
                'solution' => 'Small frogs hopped happily across wet grass during monsoon rains.',
                'options' => [
                    ['Across wet grass', true],
                    ['Inside a dry wooden cupboard', false],
                    ['Across a hot sandy desert', false],
                    ['Inside a classroom library', false],
                ],
            ],
            [
                'name' => 'How did their colours help them near plants and leaves?',
                'description' => $passage1,
                'solution' => 'Their green and brown shades matched the foliage, helping them blend quietly into plants and leaves.',
                'options' => [
                    ['Their green and brown shades helped them blend quietly into plants and leaves', true],
                    ['Their neon pink skin glowed in the dark', false],
                    ['Their silver wings scared away clouds', false],
                    ['Their bright yellow hats helped them swim faster', false],
                ],
            ],
            [
                'name' => 'What did they do whenever a shadow moved nearby?',
                'description' => $passage1,
                'solution' => 'Whenever a shadow moved nearby, they leaped swiftly into the water.',
                'options' => [
                    ['They leaped swiftly into the water', true],
                    ['They climbed up tall coconut trees', false],
                    ['They stayed frozen on the smooth stones', false],
                    ['They flew away above the clouds', false],
                ],
            ],
            [
                'name' => 'How did they kick when entering the water?',
                'description' => $passage1,
                'solution' => 'They kicked with webbed feet when entering the water.',
                'options' => [
                    ['With webbed feet', true],
                    ['With heavy leather boots', false],
                    ['With wooden oars', false],
                    ['With long feathered wings', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: They perched on smooth stones beside a rain-filled _______.',
                'description' => $passage1,
                'solution' => 'The passage states: "perched on smooth stones beside a rain-filled pool."',
                'options' => [
                    ['pool', true],
                    ['bucket', false],
                    ['classroom', false],
                    ['sofa', false],
                ],
            ],
            [
                'name' => 'True or False: The frogs stayed frozen and never leaped when a shadow moved nearby.',
                'description' => $passage1,
                'solution' => 'False. Whenever a shadow moved nearby, they leaped swiftly into the water.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'Where do the creatures in this passage live?',
                'description' => $passage2,
                'solution' => 'They live beneath ocean waves in water.',
                'options' => [
                    ['Beneath ocean waves', true],
                    ['High in snowy mountain caves', false],
                    ['On dry desert dunes', false],
                    ['Inside hollow tree trunks', false],
                ],
            ],
            [
                'name' => 'How does a jellyfish move through the water?',
                'description' => $passage2,
                'solution' => 'A jellyfish drifts gracefully with trailing tentacles.',
                'options' => [
                    ['It drifts gracefully with trailing tentacles', true],
                    ['It walks on eight wooden legs', false],
                    ['It hops across smooth pebbles', false],
                    ['It paddles with feathered wings', false],
                ],
            ],
            [
                'name' => 'How does a seahorse hold onto sea grass?',
                'description' => $passage2,
                'solution' => 'A seahorse holds onto sea grass with its curled tail.',
                'options' => [
                    ['With its curled tail', true],
                    ['With five star-shaped arms', false],
                    ['With a pair of webbed shoes', false],
                    ['With trailing jellyfish tentacles', false],
                ],
            ],
            [
                'name' => 'What has each of these creatures done to live in water?',
                'description' => $passage2,
                'solution' => 'Each creature has adapted to life in water in its own special way.',
                'options' => [
                    ['Adapted to life in water in its own special way', true],
                    ['Built brick houses on sandy beaches', false],
                    ['Learned to fly across tall hills', false],
                    ['Stopped breathing and sleeping', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: Which creature is described with a curled tail holding onto sea grass?',
                'description' => $passage2,
                'solution' => 'The passage describes a seahorse holding onto sea grass with its curled tail.',
                'options' => [
                    ['A seahorse', true],
                    ['A bicycle', false],
                    ['A wooden spoon', false],
                    ['A starfish', false],
                ],
            ],
            [
                'name' => 'True or False: A jellyfish is a dry land bird that builds nests in trees.',
                'description' => $passage2,
                'solution' => 'False. A jellyfish lives beneath ocean waves and drifts gracefully with trailing tentacles.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section B — Conjunctions (Q13-Q20)
            [
                'name' => 'Fill in the blank (and / or / but / so / because): Frogs live in water _______ on damp land.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Conjunctions (and / or / but / so / because)',
                'solution' => '"and" joins both habitats where frogs live: in water and on damp land.',
                'options' => [
                    ['and', true],
                    ['but', false],
                    ['because', false],
                    ['so', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: We can draw a pond _______ a rainy garden.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Conjunctions',
                'solution' => '"or" offers a choice between drawing a pond or a rainy garden.',
                'options' => [
                    ['or', true],
                    ['because', false],
                    ['so', false],
                    ['but', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Toads have shorter legs for walking, _______ frogs have long legs for hopping.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Conjunctions',
                'solution' => '"but" contrasts toads’ shorter legs with frogs’ long legs.',
                'options' => [
                    ['but', true],
                    ['because', false],
                    ['so', false],
                    ['or', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: A frog flicks its tongue fast _______ it catches insects quickly.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Conjunctions',
                'solution' => '"so" shows the result of flicking its tongue fast.',
                'options' => [
                    ['so', true],
                    ['because', false],
                    ['but', false],
                    ['or', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: The Ganges river dolphin cannot see clearly, _______ it uses sound.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Conjunctions',
                'solution' => '"so" shows the result of not being able to see clearly.',
                'options' => [
                    ['so', true],
                    ['because', false],
                    ['but', false],
                    ['or', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: I like splashing in puddles, _______ I wear sturdy boots.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Conjunctions',
                'solution' => '"so" shows the result/action taken for splashing in puddles.',
                'options' => [
                    ['so', true],
                    ['because', false],
                    ['but', false],
                    ['or', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Frogs leap high _______ they have strong hind legs.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Conjunctions',
                'solution' => '"because" gives the reason why frogs can leap high.',
                'options' => [
                    ['because', true],
                    ['but', false],
                    ['so', false],
                    ['or', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Do you prefer drawing a frog _______ a duck?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Conjunctions',
                'solution' => '"or" offers a choice between drawing a frog or a duck.',
                'options' => [
                    ['or', true],
                    ['because', false],
                    ['so', false],
                    ['but', false],
                ],
            ],

            // Section B — Sentence Rearrangement (Q21-Q25)
            [
                'name' => 'Rearrange to form a correct sentence: jumps / frog / green / the / high',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sentence Rearrangement',
                'solution' => 'Correct word order: "The green frog jumps high."',
                'options' => [
                    ['The green frog jumps high.', true],
                    ['Green jumps the frog high.', false],
                    ['High jumps green frog the.', false],
                    ['Frog the green high jumps.', false],
                ],
            ],
            [
                'name' => 'Rearrange to form a correct sentence: water / in / swim / tadpoles / clear',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sentence Rearrangement',
                'solution' => 'Correct word order: "Tadpoles swim in clear water."',
                'options' => [
                    ['Tadpoles swim in clear water.', true],
                    ['Swim tadpoles clear water in.', false],
                    ['Clear water in tadpoles swim.', false],
                    ['In water tadpoles swim clear.', false],
                ],
            ],
            [
                'name' => 'Rearrange to form a correct sentence: uses / sounds / dolphin / the / river',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sentence Rearrangement',
                'solution' => 'Correct word order: "The river dolphin uses sounds."',
                'options' => [
                    ['The river dolphin uses sounds.', true],
                    ['Uses sounds the river dolphin.', false],
                    ['Sounds the dolphin uses river.', false],
                    ['River the dolphin sounds uses.', false],
                ],
            ],
            [
                'name' => 'Rearrange to form a correct sentence: rain / leaves / fall / on / drops',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sentence Rearrangement',
                'solution' => 'Correct word order: "Rain drops fall on leaves."',
                'options' => [
                    ['Rain drops fall on leaves.', true],
                    ['Fall on leaves rain drops.', false],
                    ['Leaves rain drops on fall.', false],
                    ['On rain drops leaves fall.', false],
                ],
            ],
            [
                'name' => 'Rearrange to form a correct sentence: croaks / pond / frog / the / by / the',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sentence Rearrangement',
                'solution' => 'Correct word order: "The frog croaks by the pond."',
                'options' => [
                    ['The frog croaks by the pond.', true],
                    ['By the pond croaks frog the.', false],
                    ['Frog the by pond croaks.', false],
                    ['The pond croaks by the frog.', false],
                ],
            ],

            // Section B — Vocabulary & Sound Pairs (Q26-Q33)
            [
                'name' => 'Choose the meaning of "hop":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary & Sound Pairs',
                'solution' => '"hop" means to jump lightly on one or both feet.',
                'options' => [
                    ['Jump lightly on one or both feet', true],
                    ['Cook rice in a pot', false],
                    ['Sleep under a blanket', false],
                    ['Sing a slow lullaby', false],
                ],
            ],
            [
                'name' => 'Choose the meaning of "webbed":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary',
                'solution' => '"webbed" means having toes connected by a thin membrane or web.',
                'options' => [
                    ['Having toes connected by a membrane or web', true],
                    ['Made of folded paper', false],
                    ['Covered in dry mud', false],
                    ['Hard like iron', false],
                ],
            ],
            [
                'name' => 'Choose the meaning of "damp":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary',
                'solution' => '"damp" means slightly wet or humid.',
                'options' => [
                    ['Slightly wet or humid', true],
                    ['Completely dry like dust', false],
                    ['Boiling hot', false],
                    ['Frozen into solid ice', false],
                ],
            ],
            [
                'name' => 'Choose the meaning of "croak":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary',
                'solution' => 'A "croak" is a deep, harsh sound like a frog’s call.',
                'options' => [
                    ["A deep, harsh sound like a frog's call", true],
                    ['A ringing bicycle bell', false],
                    ['A bright flash of sunlight', false],
                    ['A soft footstep on grass', false],
                ],
            ],
            [
                'name' => 'Do "sat" and "set" sound the same or different?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sound Pairs',
                'solution' => '"sat" (/æ/) and "set" (/e/) have different vowel sounds.',
                'options' => [
                    ['Different', true],
                    ['Same', false],
                ],
            ],
            [
                'name' => 'Do "man" and "men" sound the same or different?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sound Pairs',
                'solution' => '"man" (/æ/) and "men" (/e/) have different vowel sounds.',
                'options' => [
                    ['Different', true],
                    ['Same', false],
                ],
            ],
            [
                'name' => 'Do "lag" and "leg" sound the same or different?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sound Pairs',
                'solution' => '"lag" (/æ/) and "leg" (/e/) have different vowel sounds.',
                'options' => [
                    ['Different', true],
                    ['Same', false],
                ],
            ],
            [
                'name' => 'Do "mat" and "met" sound the same or different?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sound Pairs',
                'solution' => '"mat" (/æ/) and "met" (/e/) have different vowel sounds.',
                'options' => [
                    ['Different', true],
                    ['Same', false],
                ],
            ],

            // Section B — Frog vs. Toad & Aquatic Creatures (Q34-Q42)
            [
                'name' => 'True or False: Toads generally have dry, rough, bumpy skin while frogs usually have smooth, moist skin.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Frog vs. Toad & Aquatic Creatures',
                'solution' => 'True. Toads generally have dry, rough, bumpy skin, while frogs have smooth, moist skin.',
                'options' => [
                    ['True', true],
                    ['False', false],
                ],
            ],
            [
                'name' => 'Which aquatic animal is our national aquatic animal?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Aquatic Creatures',
                'solution' => 'The Ganges river dolphin is India’s national aquatic animal.',
                'options' => [
                    ['Ganges river dolphin', true],
                    ['House cat', false],
                    ['Peacock', false],
                    ['Camel', false],
                ],
            ],
            [
                'name' => 'Which ocean creature has a soft body and trailing tentacles?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Aquatic Creatures',
                'solution' => 'A "jellyfish" has a soft umbrella-like body and trailing tentacles.',
                'options' => [
                    ['jellyfish', true],
                    ['tiger', false],
                    ['seahorse', false],
                    ['sparrow', false],
                ],
            ],
            [
                'name' => 'Which bottom-dwelling fish has whiskers like a cat?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Aquatic Creatures',
                'solution' => 'A "catfish" is named for its whisker-like barbels around its mouth.',
                'options' => [
                    ['catfish', true],
                    ['peacock', false],
                    ['starfish', false],
                    ['octopus', false],
                ],
            ],
            [
                'name' => 'Which sea creature has a star-like shape?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Aquatic Creatures',
                'solution' => 'A "starfish" has five arms arranged in a star-like shape.',
                'options' => [
                    ['starfish', true],
                    ['crow', false],
                    ['catfish', false],
                    ['puffer fish', false],
                ],
            ],
            [
                'name' => 'What is "dew" (tiny water droplets condensed on cool surfaces or a wooden stick)?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary',
                'solution' => '"dew" is tiny water droplets condensed on cool surfaces such as leaves and grass.',
                'options' => [
                    ['Tiny water droplets condensed on cool surfaces', true],
                    ['A wooden stick', false],
                    ['A heavy storm cloud', false],
                    ['Dry garden soil', false],
                ],
            ],
            [
                'name' => 'What does "beware" mean (be cautious and alert to danger or forget to blink)?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary',
                'solution' => '"beware" means to be cautious and alert to danger.',
                'options' => [
                    ['Be cautious and alert to danger', true],
                    ['Forget to blink', false],
                    ['Swim in circles', false],
                    ['Laugh loudly', false],
                ],
            ],
            [
                'name' => 'Do "bat" and "bet" sound the same or different?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sound Pairs',
                'solution' => '"bat" (/æ/) and "bet" (/e/) have different vowel sounds.',
                'options' => [
                    ['Different', true],
                    ['Same', false],
                ],
            ],
            [
                'name' => 'What does "muddy" mean (full of or covered in mud or very cold like ice)?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary',
                'solution' => '"muddy" means full of or covered in mud.',
                'options' => [
                    ['Full of or covered in mud', true],
                    ['Very cold like ice', false],
                    ['Dry and dusty', false],
                    ['Smooth like glass', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => "Writing Back to Hopper: Which short reply to Hopper's note best tells what games or activities you enjoy and asks how the pond looks in the rain?",
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Questions 43–50)',
                'solution' => 'A warm reply shares personal activities and asks Hopper curious questions about the pond in the rain.',
                'options' => [
                    ['Dear Hopper, thank you for your cheerful note! After school, I enjoy playing badminton and drawing pond animals. When it rains, I love watching raindrops splash outside. How does your pond look when the monsoon rain falls?', true],
                    ['Hopper pond rain note.', false],
                    ['I never play any games and dislike rain completely.', false],
                    ['Yesterday I sharpened my yellow pencil.', false],
                ],
            ],
            [
                'name' => 'Two Worlds: Land and Water: Which three-sentence response best imagines what living both in water and on land would be like?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Two Worlds',
                'solution' => 'It uses three clear sentences imagining both underwater swimming and land hopping.',
                'options' => [
                    ['Living in both water and on land would be full of adventure! I could dive beneath cool ripples to watch fish glide by during warm afternoons. Then I could hop onto soft grass to feel the fresh breeze and sunshine.', true],
                    ['Water land fish breeze.', false],
                    ['No living creature can survive near ponds.', false],
                    ['Tables and chairs live in ponds.', false],
                ],
            ],
            [
                'name' => 'Leaping in the Breeze: Which two-sentence response best writes about jumping high like a frog and swimming easily with webbed feet?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Leaping in the Breeze',
                'solution' => 'It describes joyful high jumps and smooth swimming using webbed feet.',
                'options' => [
                    ['With strong back legs, I would leap gracefully across damp stones and bright puddles in the cool breeze. In the pond, my wide webbed feet would push water smoothly and help me glide like a swimmer.', true],
                    ['Jumping and swimming are impossible for frogs.', false],
                    ['Stone puddle foot breeze.', false],
                    ['I would hide inside a shoebox all summer.', false],
                ],
            ],
            [
                'name' => 'Frogs vs. Fish: Which two-sentence response accurately explains how a frog’s life on land and water differs from a fish living only in water?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Frogs vs. Fish',
                'solution' => 'It contrasts frogs (amphibians living in water and on land) with fish (living only underwater with gills and fins).',
                'options' => [
                    ['As an adult, a frog can hop on land and swim in ponds, breathing through lungs and moist skin. A fish spends its whole life underwater, using gills to breathe and fins to swim.', true],
                    ['Fish climb mango trees while frogs live in deep oceans only.', false],
                    ['Frog fish gill lung.', false],
                    ['Both frogs and fish walk to school on two legs.', false],
                ],
            ],
            [
                'name' => "Flippers and Webbed Feet: Which two-sentence response explains how webbed feet push water just like scuba divers' flippers?",
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Flippers and Webbed Feet',
                'solution' => 'Both provide a wide surface area that pushes water back to move forward efficiently.',
                'options' => [
                    ["Skin stretched between a frog's toes creates a broad paddle that pushes water back with every kick. Scuba divers wear long flippers on their feet for the same reason, helping them glide faster underwater.", true],
                    ['Divers wear flippers to ride bicycles on dry roads.', false],
                    ['Skin toe flipper road.', false],
                    ['Webbed feet are made of heavy iron.', false],
                ],
            ],
            [
                'name' => 'Designing "My Frog\'s World": Which short paragraph best describes a pond, plants, and a frog in your drawing and what words you would write around it?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: My Frog’s World',
                'solution' => 'It describes the pond, plants, frog, and matching descriptive words clearly in 3–4 sentences.',
                'options' => [
                    ['In my drawing, a bright green frog sits on a wide lily pad in a shimmering blue pond. Tall reeds, wet stones, and blooming lotuses surround the water. Around the border, I would write words like "damp", "croak", "splash", and "webbed".', true],
                    ['Frog lily reed pond.', false],
                    ['My drawing has only a blank grey square with zero words.', false],
                    ['Frogs live inside microwave ovens.', false],
                ],
            ],
            [
                'name' => 'Two Sea Creatures: Which response chooses two creatures from puffer fish, jellyfish, seahorse, starfish, octopus, or catfish and gives one interesting fact about each?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Two Sea Creatures',
                'solution' => 'It names two listed creatures (jellyfish and catfish) and gives one accurate fact for each.',
                'options' => [
                    ['1. A jellyfish has no bones or brain and drifts gracefully using trailing tentacles. 2. A catfish has whisker-like barbels around its mouth that help it sense food in muddy water.', true],
                    ['1. Jellyfish build wooden nests in tall pine trees. 2. Starfish bark like dogs.', false],
                    ['Jellyfish catfish tentacle bark.', false],
                    ['Sea creatures all live on dry mountain peaks.', false],
                ],
            ],
            [
                'name' => 'Step-by-Step Drawing Guide: Which response gives three clear steps (using First, Next, and Lastly) explaining how to draw a simple fish or frog?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Step-by-Step Drawing Guide',
                'solution' => 'It uses sequence words (First, Next, Lastly) with three clear, easy drawing steps.',
                'options' => [
                    ['First, draw a smooth oval body and add a curved tail fin at one end. Next, draw a small round eye, a smiling mouth, and two side fins. Lastly, add tiny water bubbles and colour your fish bright orange and yellow.', true],
                    ['Oval tail eye bubble.', false],
                    ['First, break your pencil. Next, throw the paper away.', false],
                    ['Fish cannot be drawn with oval shapes.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'The Frog, Assessment-1',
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
