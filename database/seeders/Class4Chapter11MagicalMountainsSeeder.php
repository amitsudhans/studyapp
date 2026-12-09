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

class Class4Chapter11MagicalMountainsSeeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("A Journey to the Magical Mountains, Assessment") under CBSE/NCERT -> Class 4 -> English -> Chapter 11: A Journey to the Magical Mountains.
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
            ['name' => 'Class 4', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(
            ['name' => 'English', 'syllabus_id' => $syllabus->id]
        );
        $chapter = Chapter::firstOrCreate(
            [
                'name' => 'Chapter 11: A Journey to the Magical Mountains',
                'subject_id' => $subject->id,
                'standard_id' => $standard->id,
            ],
            ['syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (Questions 1–6)\n"
            .'In a quiet highland village, Tenzin lived near tall snow-capped peaks and loved hiking along forest trails with his grandfather, a former mountain guide. '
            .'One bright morning, they set out early carrying packed snacks, water flasks, and warm shawls. '
            .'Along the way, they paused beside a clear mountain stream to rest, spotted sturdy yaks carrying supplies, and admired bright wildflowers growing beside rocky ledges.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'As afternoon turned into early evening, Pema and her grandfather walked back toward their village path. '
            .'On the hillside, agile mountain goats leaped smoothly across steep rocks that were tricky to climb. '
            .'Before dusk fell, they heard gentle music coming from beneath a pine tree, and Pema promised to help keep the hills clean and safe for wildlife.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'Where did Tenzin live in the passage?',
                'description' => $passage1,
                'solution' => 'Tenzin lived in a quiet highland village near tall snow-capped peaks.',
                'options' => [
                    ['In a quiet highland village near tall snow-capped peaks', true],
                    ['Inside a busy coastal harbour city', false],
                    ['On a small boat in the middle of an ocean', false],
                    ['In a desert camp far from any trees', false],
                ],
            ],
            [
                'name' => 'Who went on the morning hike with Tenzin?',
                'description' => $passage1,
                'solution' => 'His grandfather, a former mountain guide, went on the morning hike with Tenzin.',
                'options' => [
                    ['His grandfather, a former mountain guide', true],
                    ['His class teacher and school principal', false],
                    ['A sailor from a distant island', false],
                    ['Nobody; he went all alone', false],
                ],
            ],
            [
                'name' => 'What items did they carry with them when they set out early?',
                'description' => $passage1,
                'solution' => 'They carried packed snacks, water flasks, and warm shawls.',
                'options' => [
                    ['Packed snacks, water flasks, and warm shawls', true],
                    ['Fishing nets, swimsuits, and beach umbrellas', false],
                    ['Paintbrushes, clay pots, and glass marbles', false],
                    ['Heavy iron chains and wooden ladders', false],
                ],
            ],
            [
                'name' => 'Where did they pause to rest along the way?',
                'description' => $passage1,
                'solution' => 'They paused beside a clear mountain stream to rest.',
                'options' => [
                    ['Beside a clear mountain stream', true],
                    ['Inside a crowded bus station', false],
                    ['Under a railway bridge in town', false],
                    ['On the roof of a school building', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: They spotted sturdy yaks carrying _______ and admired bright wildflowers.',
                'description' => $passage1,
                'solution' => 'The passage states: "spotted sturdy yaks carrying supplies, and admired bright wildflowers".',
                'options' => [
                    ['supplies', true],
                    ['bicycles', false],
                    ['televisions', false],
                    ['umbrellas', false],
                ],
            ],
            [
                'name' => 'True or False: Tenzin and his grandfather started their hike at midnight in the dark.',
                'description' => $passage1,
                'solution' => 'False. They set out early on one bright morning.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'Where were Pema and her grandfather walking back toward?',
                'description' => $passage2,
                'solution' => 'Pema and her grandfather walked back toward their village path.',
                'options' => [
                    ['Their village path', true],
                    ['An underground train station', false],
                    ['A sandy sea beach', false],
                    ['A crowded shopping mall', false],
                ],
            ],
            [
                'name' => 'How did the mountain goats move across steep rocks?',
                'description' => $passage2,
                'solution' => 'The agile mountain goats leaped smoothly across steep rocks.',
                'options' => [
                    ['They leaped smoothly across steep rocks', true],
                    ['They swam slowly through deep puddles', false],
                    ['They flew high above the clouds', false],
                    ['They rolled down like round stones', false],
                ],
            ],
            [
                'name' => 'What did Pema promise to do before dusk fell?',
                'description' => $passage2,
                'solution' => 'Pema promised to help keep the hills clean and safe for wildlife.',
                'options' => [
                    ['Help keep the hills clean and safe for wildlife', true],
                    ['Cut down pine trees for firewood', false],
                    ['Catch the mountain goats in a cage', false],
                    ['Never visit the hills again', false],
                ],
            ],
            [
                'name' => 'What kind of music did they hear beneath a pine tree?',
                'description' => $passage2,
                'solution' => 'They heard gentle music coming from beneath a pine tree.',
                'options' => [
                    ['Gentle music', true],
                    ['Loud thunder and sirens', false],
                    ['Heavy traffic horns', false],
                    ['Roaring ocean waves', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: Why were the steep rocks tricky to climb?',
                'description' => $passage2,
                'solution' => 'They were tricky to climb because they were steep and rocky.',
                'options' => [
                    ['Because they were steep and rocky', true],
                    ['Because they were made of soft cotton', false],
                    ['Because they were floating in the sea', false],
                    ['Because they were painted bright blue', false],
                ],
            ],
            [
                'name' => 'True or False: Pema decided to litter on the hillside and ignore nature.',
                'description' => $passage2,
                'solution' => 'False. Pema promised to help keep the hills clean and safe for wildlife.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section B — Conjunctions (Q13-Q20)
            [
                'name' => 'Join with and / or / but / because: She was hungry. She ate a warm bowl of soup.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Conjunctions (and / or / but / because)',
                'solution' => '"because" shows the reason why she ate a warm bowl of soup.',
                'options' => [
                    ['She ate a warm bowl of soup because she was hungry.', true],
                    ['She ate a warm bowl of soup but she was hungry.', false],
                    ['She ate a warm bowl of soup or she was hungry.', false],
                    ['She was hungry or she ate a warm bowl of soup.', false],
                ],
            ],
            [
                'name' => 'Join with and / or / but / because: I wanted to play outside. It started raining heavily.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Conjunctions',
                'solution' => '"but" connects two contrasting ideas.',
                'options' => [
                    ['I wanted to play outside, but it started raining heavily.', true],
                    ['I wanted to play outside or it started raining heavily.', false],
                    ['I wanted to play outside because it started raining heavily.', false],
                    ['It started raining heavily or I wanted to play outside.', false],
                ],
            ],
            [
                'name' => 'Join with and / or / but / because: Rohan smiled brightly. He received a new storybook.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Conjunctions',
                'solution' => '"because" explains the reason Rohan smiled brightly.',
                'options' => [
                    ['Rohan smiled brightly because he received a new storybook.', true],
                    ['Rohan smiled brightly but he received a new storybook.', false],
                    ['Rohan smiled brightly or he received a new storybook.', false],
                    ['He received a new storybook or Rohan smiled brightly.', false],
                ],
            ],
            [
                'name' => 'Join with and / or / but / because: We can visit the hill park. We can visit the science museum.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Conjunctions',
                'solution' => '"or" shows a choice between two places to visit.',
                'options' => [
                    ['We can visit the hill park or the science museum.', true],
                    ['We can visit the hill park but the science museum.', false],
                    ['We can visit the hill park because the science museum.', false],
                    ['We can visit the hill park so not the science museum.', false],
                ],
            ],
            [
                'name' => 'Join with and / or / but / because: Kabir packed a notebook. Kabir packed a pencil. Kabir packed a ruler.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Conjunctions',
                'solution' => '"and" joins items in a list together.',
                'options' => [
                    ['Kabir packed a notebook, a pencil, and a ruler.', true],
                    ['Kabir packed a notebook, a pencil, but a ruler.', false],
                    ['Kabir packed a notebook because a pencil or a ruler.', false],
                    ['Kabir packed a notebook but a pencil because a ruler.', false],
                ],
            ],
            [
                'name' => 'Join with and / or / but / because: Meera likes apples. She does not like sour lemons.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Conjunctions',
                'solution' => '"but" shows contrast between what she likes and what she does not like.',
                'options' => [
                    ['Meera likes apples, but she does not like sour lemons.', true],
                    ['Meera likes apples or she does not like sour lemons.', false],
                    ['Meera likes apples because she does not like sour lemons.', false],
                    ['Meera likes apples and neither sour lemons.', false],
                ],
            ],
            [
                'name' => 'Join with and / or / but / because: They walked fast. They reached the hilltop before sunset.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Conjunctions',
                'solution' => '"and" joins two connected actions in sequence.',
                'options' => [
                    ['They walked fast and reached the hilltop before sunset.', true],
                    ['They walked fast but reached the hilltop before sunset.', false],
                    ['They walked fast or reached the hilltop before sunset.', false],
                    ['They reached the hilltop before sunset or they walked fast.', false],
                ],
            ],
            [
                'name' => 'Join with and / or / but / because: Arjun stayed indoors. He had a sore throat.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Conjunctions',
                'solution' => '"because" gives the reason why Arjun stayed indoors.',
                'options' => [
                    ['Arjun stayed indoors because he had a sore throat.', true],
                    ['Arjun stayed indoors but he had a sore throat.', false],
                    ['Arjun stayed indoors or he had a sore throat.', false],
                    ['He had a sore throat or Arjun stayed indoors.', false],
                ],
            ],

            // Section B — Body-Part Comparisons for Objects & Places (Q21-Q28)
            [
                'name' => 'Choose the fitting comparison: ______ of the river',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Body-Part Comparisons for Objects & Places',
                'solution' => 'The place where a river flows into the sea or a lake is called the "mouth" of the river.',
                'options' => [
                    ['mouth', true],
                    ['foot', false],
                    ['elbow', false],
                    ['ear', false],
                ],
            ],
            [
                'name' => 'Choose the fitting comparison: ______ of the mountain',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Body-Part Comparisons',
                'solution' => 'The lowest part or base of a mountain is called the "foot" of the mountain.',
                'options' => [
                    ['foot', true],
                    ['ear', false],
                    ['tongue', false],
                    ['nose', false],
                ],
            ],
            [
                'name' => 'Choose the fitting comparison: ______ of the bottle',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Body-Part Comparisons',
                'solution' => 'The narrow upper part of a bottle is called the "neck" of the bottle.',
                'options' => [
                    ['neck', true],
                    ['leg', false],
                    ['foot', false],
                    ['ear', false],
                ],
            ],
            [
                'name' => 'Choose the fitting comparison: ______ of the clock',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Body-Part Comparisons',
                'solution' => 'The pointers on a clock face are called the "hands" of the clock.',
                'options' => [
                    ['hands', true],
                    ['tongue', false],
                    ['knees', false],
                    ['ears', false],
                ],
            ],
            [
                'name' => 'Choose the fitting comparison: ______ of the table',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Body-Part Comparisons',
                'solution' => 'The upright supports holding up a table are called the "legs" of the table.',
                'options' => [
                    ['legs', true],
                    ['nose', false],
                    ['eyes', false],
                    ['ears', false],
                ],
            ],
            [
                'name' => 'Choose the fitting comparison: ______ of a needle',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Body-Part Comparisons',
                'solution' => 'The tiny hole at the top of a needle where thread passes through is called the "eye" of a needle.',
                'options' => [
                    ['eye', true],
                    ['hand', false],
                    ['foot', false],
                    ['knee', false],
                ],
            ],
            [
                'name' => 'Choose the fitting comparison: ______ of the city',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Body-Part Comparisons',
                'solution' => 'The central, busiest part of a city is called the "heart" of the city.',
                'options' => [
                    ['heart', true],
                    ['toe', false],
                    ['elbow', false],
                    ['chin', false],
                ],
            ],
            [
                'name' => 'Choose the fitting comparison: ______ of corn',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Body-Part Comparisons',
                'solution' => 'The grain-bearing part of a maize plant is called an "ear" of corn.',
                'options' => [
                    ['ear', true],
                    ['elbow', false],
                    ['thumb', false],
                    ['neck', false],
                ],
            ],

            // Section B — Vocabulary & Landforms (Q29-Q36)
            [
                'name' => 'What does "mighty" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary & Landforms',
                'solution' => '"mighty" means very strong, large, or powerful.',
                'options' => [
                    ['Very strong, large, or powerful', true],
                    ['Tiny and invisible', false],
                    ['Weak and sleepy', false],
                    ['Broken and empty', false],
                ],
            ],
            [
                'name' => 'What is a "Sherpa"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary & Landforms',
                'solution' => 'A Sherpa is a skilled guide or mountaineer from the Himalayan region.',
                'options' => [
                    ['A guide or mountaineer from the Himalayan region', true],
                    ['A baker who makes sweet cakes', false],
                    ['A sailor on a large ocean ship', false],
                    ['A farmer who grows coconuts on a beach', false],
                ],
            ],
            [
                'name' => 'What are "memories"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary & Landforms',
                'solution' => '"memories" are things, events, or moments we remember from the past.',
                'options' => [
                    ['Things we remember from the past', true],
                    ['Heavy iron chains', false],
                    ['Plastic bottles for water', false],
                    ['Wildflowers on a hill', false],
                ],
            ],
            [
                'name' => 'What does "journey" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary & Landforms',
                'solution' => '"journey" means travelling from one place to another.',
                'options' => [
                    ['Travelling from one place to another', true],
                    ['Sleeping all day indoors', false],
                    ['Hiding behind a wall', false],
                    ['Forgetting a friend’s name', false],
                ],
            ],
            [
                'name' => 'Name a landform that is a low area of land between hills or mountains:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Landforms',
                'solution' => 'A "valley" is a low area of land between hills or mountains.',
                'options' => [
                    ['valley', true],
                    ['plateau', false],
                    ['summit', false],
                    ['cliff', false],
                ],
            ],
            [
                'name' => 'Name a landform that is high and flat on top:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Landforms',
                'solution' => 'A "plateau" is a high landform that is flat on top.',
                'options' => [
                    ['plateau', true],
                    ['river', false],
                    ['valley', false],
                    ['stream', false],
                ],
            ],
            [
                'name' => 'Name a landform that is the highest pointed top of a mountain:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Landforms',
                'solution' => 'The "summit" is the highest pointed top of a mountain.',
                'options' => [
                    ['summit', true],
                    ['plain', false],
                    ['valley', false],
                    ['foot', false],
                ],
            ],
            [
                'name' => 'Name a landform that is flat, wide land:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Landforms',
                'solution' => 'A "plain" is a large area of flat, wide land.',
                'options' => [
                    ['plain', true],
                    ['slope', false],
                    ['summit', false],
                    ['peak', false],
                ],
            ],

            // Section B — More Language & Comprehension Checks (Q37-Q42)
            [
                'name' => 'Identify the conjunction in: "I finished my homework, but I was sleepy."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Language & Comprehension Checks',
                'solution' => '"but" is the conjunction joining the two clauses.',
                'options' => [
                    ['but', true],
                    ['finished', false],
                    ['homework', false],
                    ['sleepy', false],
                ],
            ],
            [
                'name' => 'Identify the conjunction in: "We rested by the river because our legs were tired."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Language & Comprehension Checks',
                'solution' => '"because" is the conjunction joining the action and its reason.',
                'options' => [
                    ['because', true],
                    ['rested', false],
                    ['river', false],
                    ['tired', false],
                ],
            ],
            [
                'name' => 'Which animal helps mountain people by providing wool, milk, or carrying loads?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Language & Comprehension Checks',
                'solution' => 'A "yak" lives in high mountain regions and helps mountain people with wool, milk, and carrying loads.',
                'options' => [
                    ['yak', true],
                    ['dolphin', false],
                    ['octopus', false],
                    ['crocodile', false],
                ],
            ],
            [
                'name' => 'Which mountain animal is known for leaping sure-footedly over rocky cliffs?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Language & Comprehension Checks',
                'solution' => 'A "mountain goat" is well known for leaping sure-footedly over steep, rocky cliffs.',
                'options' => [
                    ['mountain goat', true],
                    ['penguin', false],
                    ['whale', false],
                    ['goldfish', false],
                ],
            ],
            [
                'name' => 'Complete the sentence starter logically: "On a cool mountain morning, ______"',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sentence Completion',
                'solution' => 'A logical completion matches the cool mountain morning setting with a clear subject and verb.',
                'options' => [
                    ['we packed warm shawls and hiked along the quiet pine trail.', true],
                    ['swam deep under the salty coral ocean.', false],
                    ['the yellow banana bicycle slept quickly.', false],
                    ['mountain trail morning cool.', false],
                ],
            ],
            [
                'name' => 'Complete the sentence starter logically: "After climbing up the trail, ______"',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sentence Completion',
                'solution' => 'Resting beside a clear stream and drinking water logically follows climbing up a mountain trail.',
                'options' => [
                    ['we paused beside a clear stream to rest and drink water.', true],
                    ['we parked our submarine at the bus stop.', false],
                    ['trail stream water climb.', false],
                    ['it became yesterday before breakfast.', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'A Special Trip with Family: Which short paragraph best describes a walk, outing, or trip you took with a family member and what you saw?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Questions 43–50)',
                'solution' => 'A strong Grade 4 paragraph uses 4–5 clear sentences describing who went, where they went, and what they saw.',
                'options' => [
                    ['Last Sunday, I walked with my grandfather to a hill park. Along the trail, we saw tall pines, bright butterflies, and a clear stream. We shared fruit on a bench and admired the green valley. It was an unforgettable outing.', true],
                    ['Family trip Tuesday table pencil.', false],
                    ['I stayed asleep and never went anywhere with my family.', false],
                    ['Park tree butterfly bench.', false],
                ],
            ],
            [
                'name' => 'Someone Who Teaches Me: Which short paragraph best writes about a family member or elder who shares helpful skills or stories with you?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Someone Who Teaches Me',
                'solution' => 'It clearly names a family elder and describes the helpful skills and stories they share.',
                'options' => [
                    ['My grandmother teaches me how to plant marigold seeds and care for garden plants. Every evening, she also tells me inspiring stories about honesty and kindness. Her patient lessons help me learn new skills and feel confident.', true],
                    ['Nobody ever teaches anyone anything at home.', false],
                    ['Elder skill story evening.', false],
                    ['Tables and chairs cannot tell stories.', false],
                ],
            ],
            [
                'name' => 'Protecting Nature Around Us: Which short paragraph best describes a natural spot, park, or tree near your home or school and how you can protect it?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Protecting Nature Around Us',
                'solution' => 'It names a natural spot (school banyan tree and garden) and gives concrete ways to protect it.',
                'options' => [
                    ['Near our school gate stands a shady banyan tree where birds build nests every spring. To protect it, we never litter around its roots and we water the young saplings nearby. Keeping green spaces clean helps both birds and people.', true],
                    ['Throw wrappers everywhere so trees look colourful.', false],
                    ['Tree park plastic bird.', false],
                    ['Nature does not need any care or protection.', false],
                ],
            ],
            [
                'name' => 'Helpful Animals or Things Around Us: Which short paragraph best writes about an animal or everyday object that helps people in your surroundings?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Helpful Animals or Things Around Us',
                'solution' => 'It clearly explains how a helpful animal (such as a cow or yak) or object supports people in daily life.',
                'options' => [
                    ['In mountain villages, sturdy yaks are very helpful animals for families. They carry heavy bags of food and warm clothes up steep paths. They also give thick wool and fresh milk, helping people live comfortably in cold weather.', true],
                    ['Animals and objects never help people at all.', false],
                    ['Yak wool milk mountain.', false],
                    ['Yesterday I lost my eraser under the desk.', false],
                ],
            ],
            [
                'name' => 'Mountain Animal or Bird Fact Card: Which two-sentence response names a mountain animal or bird and tells where it lives?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Mountain Animal or Bird Fact Card',
                'solution' => 'It names a mountain animal (red panda) and accurately states where it lives in two clear sentences.',
                'options' => [
                    ['The red panda is a shy mountain animal with soft reddish-brown fur. It lives in cool bamboo forests high in the eastern Himalayas.', true],
                    ['Dolphins live in deep salty oceans and swim with flippers.', false],
                    ['Red panda bamboo mountain.', false],
                    ['Camels walk across hot sandy deserts without trees.', false],
                ],
            ],
            [
                'name' => 'Surviving in the Mountains: Which two-sentence response best explains how mountain animals or people stay warm or move safely in cold, rocky areas?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Surviving in the Mountains',
                'solution' => 'It clearly explains both staying warm (thick fur/woollen clothes) and moving safely (strong hooves/sturdy shoes) in cold, rocky areas.',
                'options' => [
                    ['Mountain animals like yaks grow thick coats of fur to stay warm in freezing winds. People wear warm woollen clothes and sturdy shoes to step carefully on steep, rocky trails.', true],
                    ['People wear thin cotton shorts and flip-flops in snowstorms.', false],
                    ['Cold rocky mountain fur shoe.', false],
                    ['Mountain goats swim across oceans to stay warm.', false],
                ],
            ],
            [
                'name' => 'Using Conjunctions in Your Own Sentences: Which pair of sentences correctly uses "because" in one sentence and "but" in the other?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Using Conjunctions',
                'solution' => 'The first sentence uses "because" for a reason, and the second uses "but" for contrast.',
                'options' => [
                    ['1. We wore warm shawls because the mountain wind was chilly. 2. The trail was steep, but we reached the top safely.', true],
                    ['1. We wore warm shawls but the mountain wind was chilly. 2. The trail was steep because we reached the top.', false],
                    ['1. Shawl wind chilly. 2. Trail steep top.', false],
                    ['1. We wore warm shawls and shawls. 2. We walked or walked.', false],
                ],
            ],
            [
                'name' => 'A Day to Remember: Which short paragraph best describes a memorable day outdoors and why you will remember it?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: A Day to Remember',
                'solution' => 'It uses 4–5 clear sentences to describe an outdoor day and gives a clear reason why it will be remembered.',
                'options' => [
                    ['Last month, my family visited a quiet hill village near snow-capped peaks. We walked along a forest path, heard birds sing, and watched mountain goats leap across rocks. I will always remember that day because nature felt peaceful and clean.', true],
                    ['Outdoors day tree goat.', false],
                    ['Nothing happened outdoors and I forgot the whole day.', false],
                    ['Please close the window because it is Tuesday.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'A Journey to the Magical Mountains, Assessment',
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
