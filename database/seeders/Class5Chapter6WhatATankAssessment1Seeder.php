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

class Class5Chapter6WhatATankAssessment1Seeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("What a Tank!, Assessment-1") under CBSE/NCERT -> Class 5 -> English -> Chapter 6: What a Tank!.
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
                'name' => 'Chapter 6: What a Tank!',
                'subject_id' => $subject->id,
                'standard_id' => $standard->id,
            ],
            ['syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (Questions 1–6)\n"
            .'Long before modern pipes reached every street, towns and villages relied on thoughtful water harvesting to stay green and supplied through dry months. '
            .'Deep stone-lined wells kept water cool and steady even in scorching weather, while community ponds gathered monsoon rain for fields and households. '
            .'Caring for these shared water spots kept neighbours connected and prepared for dry spells.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'Walking through a rural neighbourhood in Punjab, visitors spot overhead tanks shaped like large footballs, birds, or farm vehicles perched high on house roofs. '
            .'Craftsworkers shape a metal rod skeleton and apply concrete so each tank holds plenty of water while adding character to the home. '
            .'Families take pride in designs that reflect their story and local craft.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'What did towns and villages rely on before modern pipes reached every street?',
                'description' => $passage1,
                'solution' => 'They relied on thoughtful water harvesting to stay green and supplied through dry months.',
                'options' => [
                    ['Thoughtful water harvesting', true],
                    ['Plastic bottles from factories', false],
                    ['Melting snowmen in gardens', false],
                    ['Underground train stations', false],
                ],
            ],
            [
                'name' => 'How did deep stone-lined wells behave in scorching weather?',
                'description' => $passage1,
                'solution' => 'Deep stone-lined wells kept water cool and steady even in scorching weather.',
                'options' => [
                    ['They kept water cool and steady', true],
                    ['They dried up completely every morning', false],
                    ['They boiled the water into steam', false],
                    ['They turned into dry sand dunes', false],
                ],
            ],
            [
                'name' => 'What did community ponds gather during the monsoon?',
                'description' => $passage1,
                'solution' => 'Community ponds gathered monsoon rain for fields and households.',
                'options' => [
                    ['Monsoon rain for fields and households', true],
                    ['Dry autumn leaves and stones', false],
                    ['Plastic bags and old shoes', false],
                    ['Bicycles and wooden carts', false],
                ],
            ],
            [
                'name' => 'How did caring for shared water spots help people?',
                'description' => $passage1,
                'solution' => 'Caring for these shared water spots kept neighbours connected and prepared for dry spells.',
                'options' => [
                    ['It kept neighbours connected and prepared for dry spells', true],
                    ['It made everyone move away from the village', false],
                    ['It stopped rain clouds from forming', false],
                    ['It closed down all farms and schools', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Deep stone-lined wells kept water cool and steady even in _______ weather.',
                'description' => $passage1,
                'solution' => 'The passage states: "kept water cool and steady even in scorching weather".',
                'options' => [
                    ['scorching', true],
                    ['freezing', false],
                    ['snowy', false],
                    ['icy', false],
                ],
            ],
            [
                'name' => 'True or False: Community ponds were useless during the monsoon season.',
                'description' => $passage1,
                'solution' => 'False. Community ponds gathered monsoon rain for fields and households.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'What shapes can visitors spot on house roofs in a rural Punjab neighbourhood?',
                'description' => $passage2,
                'solution' => 'Visitors spot overhead tanks shaped like large footballs, birds, or farm vehicles.',
                'options' => [
                    ['Large footballs, birds, or farm vehicles', true],
                    ['Glass bottles and rubber slippers', false],
                    ['Teacups and wooden spoons', false],
                    ['Bookshelves and dining chairs', false],
                ],
            ],
            [
                'name' => 'How do craftsworkers build the tank before applying concrete?',
                'description' => $passage2,
                'solution' => 'Craftsworkers shape a metal rod skeleton before applying concrete.',
                'options' => [
                    ['They shape a metal rod skeleton', true],
                    ['They fold cardboard sheets with tape', false],
                    ['They weave cotton and silk threads', false],
                    ['They carve ice blocks with saws', false],
                ],
            ],
            [
                'name' => 'What does each tank hold while adding character to the home?',
                'description' => $passage2,
                'solution' => 'Each tank holds plenty of water while adding character to the home.',
                'options' => [
                    ['Plenty of water', true],
                    ['Bags of dry sand', false],
                    ['Old newspapers', false],
                    ['Cricket bats and helmets', false],
                ],
            ],
            [
                'name' => 'What do families take pride in?',
                'description' => $passage2,
                'solution' => 'Families take pride in designs that reflect their story and local craft.',
                'options' => [
                    ['Designs that reflect their story and local craft', true],
                    ['Hiding their rooftops with black sheets', false],
                    ['Keeping all tanks completely empty', false],
                    ['Breaking stone wells in their village', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: Why do craftsworkers use a frame of steel rods with concrete?',
                'description' => $passage2,
                'solution' => 'To form the creative shape and make a strong tank that holds water.',
                'options' => [
                    ['To form the shape and make a strong tank that holds water', true],
                    ['To make the tank float away like a balloon', false],
                    ['To stop water from ever entering the tank', false],
                    ['To melt the roof during summer', false],
                ],
            ],
            [
                'name' => 'True or False: Families feel no pride in the designs of their water tanks.',
                'description' => $passage2,
                'solution' => 'False. Families take pride in designs that reflect their story and local craft.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section B — Contractions (Q13-Q20)
            [
                'name' => 'Write the contraction for "are not":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Contractions (Short Forms)',
                'solution' => 'The contraction for "are not" is "aren\'t".',
                'options' => [
                    ["aren't", true],
                    ["are'nt", false],
                    ["isn't", false],
                    ["weren't", false],
                ],
            ],
            [
                'name' => 'Write the contraction for "would not":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Contractions (Short Forms)',
                'solution' => 'The contraction for "would not" is "wouldn\'t".',
                'options' => [
                    ["wouldn't", true],
                    ["would'nt", false],
                    ["couldn't", false],
                    ["won't", false],
                ],
            ],
            [
                'name' => 'Write the contraction for "is not":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Contractions (Short Forms)',
                'solution' => 'The contraction for "is not" is "isn\'t".',
                'options' => [
                    ["isn't", true],
                    ["is'nt", false],
                    ["aren't", false],
                    ["doesn't", false],
                ],
            ],
            [
                'name' => 'Write the contraction for "cannot":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Contractions (Short Forms)',
                'solution' => 'The contraction for "cannot" is "can\'t".',
                'options' => [
                    ["can't", true],
                    ["ca'nt", false],
                    ["couldn't", false],
                    ["don't", false],
                ],
            ],
            [
                'name' => 'Write the contraction for "do not":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Contractions (Short Forms)',
                'solution' => 'The contraction for "do not" is "don\'t".',
                'options' => [
                    ["don't", true],
                    ["do'nt", false],
                    ["didn't", false],
                    ["doesn't", false],
                ],
            ],
            [
                'name' => 'Write the contraction for "could not":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Contractions (Short Forms)',
                'solution' => 'The contraction for "could not" is "couldn\'t".',
                'options' => [
                    ["couldn't", true],
                    ["could'nt", false],
                    ["can't", false],
                    ["wouldn't", false],
                ],
            ],
            [
                'name' => 'Write the contraction for "did not":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Contractions (Short Forms)',
                'solution' => 'The contraction for "did not" is "didn\'t".',
                'options' => [
                    ["didn't", true],
                    ["did'nt", false],
                    ["don't", false],
                    ["isn't", false],
                ],
            ],
            [
                'name' => 'Write the contraction for "will not":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Contractions (Short Forms)',
                'solution' => 'The contraction for "will not" is "won\'t".',
                'options' => [
                    ["won't", true],
                    ["willn't", false],
                    ["wouldn't", false],
                    ["didn't", false],
                ],
            ],

            // Section B — Exclamatory Sentences, Emotions & Animal Families (Q21-Q28)
            [
                'name' => 'Identify the exclamatory sentence: "Hurrah! India has won the match." or "The tank is on the roof."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Exclamatory Sentences & Emotions',
                'solution' => '"Hurrah! India has won the match." expresses strong emotion and uses exclamation marks.',
                'options' => [
                    ['Hurrah! India has won the match.', true],
                    ['The tank is on the roof.', false],
                ],
            ],
            [
                'name' => 'Choose a pair of emotions a person might feel:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Exclamatory Sentences & Emotions',
                'solution' => 'Amazement and joy are both emotions a person can feel.',
                'options' => [
                    ['Amazement and joy', true],
                    ['Concrete and steel', false],
                    ['Roof and bucket', false],
                    ['Tractor and football', false],
                ],
            ],
            [
                'name' => 'Which punctuation mark is used at the end of "What a tank!"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Exclamatory Sentences',
                'solution' => '"What a tank!" is an exclamatory sentence, so it ends with an exclamation mark (!).',
                'options' => [
                    ['!', true],
                    ['.', false],
                    [',', false],
                    ['?', false],
                ],
            ],
            [
                'name' => 'Complete the animal family for lion: male is lion, female is _______, young is cub.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Animal Families',
                'solution' => 'The female of a lion is called a "lioness".',
                'options' => [
                    ['lioness', true],
                    ['tigress', false],
                    ['mare', false],
                    ['hen', false],
                ],
            ],
            [
                'name' => 'Complete the animal family for tiger: male is tiger, female is _______, young is cub.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Animal Families',
                'solution' => 'The female of a tiger is called a "tigress".',
                'options' => [
                    ['tigress', true],
                    ['lioness', false],
                    ['cow', false],
                    ['mare', false],
                ],
            ],
            [
                'name' => 'Complete the animal family for hen: male is rooster, female is _______, young is chick.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Animal Families',
                'solution' => 'The female is "hen".',
                'options' => [
                    ['hen', true],
                    ['cow', false],
                    ['mare', false],
                    ['lioness', false],
                ],
            ],
            [
                'name' => 'Complete the animal family for cow: male is bull, female is cow, young is _______.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Animal Families',
                'solution' => 'The young one of a cow and bull is a "calf".',
                'options' => [
                    ['calf', true],
                    ['cub', false],
                    ['foal', false],
                    ['chick', false],
                ],
            ],
            [
                'name' => 'Complete the animal family for stallion: male is stallion, female is mare, young is _______.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Animal Families',
                'solution' => 'The young one of a stallion and mare is a "foal".',
                'options' => [
                    ['foal', true],
                    ['calf', false],
                    ['cub', false],
                    ['chick', false],
                ],
            ],

            // Section B — Vocabulary, Sound-Alike Phrases & Word Endings (Q29-Q36)
            [
                'name' => 'Choose the meaning of "conservation":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary & Word Endings',
                'solution' => '"conservation" means careful preservation and protection of natural resources.',
                'options' => [
                    ['Careful preservation and protection', true],
                    ['Throwing away clean water', false],
                    ['Breaking stone ponds', false],
                    ['Leaving taps open all night', false],
                ],
            ],
            [
                'name' => 'Choose the meaning of "overhead":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary',
                'solution' => '"overhead" means above one\'s head or high up on a roof.',
                'options' => [
                    ["Above one's head or on a roof", true],
                    ['Under the carpet', false],
                    ['Inside a wooden drawer', false],
                    ['Deep under the sea', false],
                ],
            ],
            [
                'name' => 'Choose the meaning of "concrete":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary',
                'solution' => '"concrete" is a mixture of cement, water, and sand/gravel aggregate that hardens.',
                'options' => [
                    ['A mixture of cement, water, and aggregate that hardens', true],
                    ['A soft cotton scarf', false],
                    ['A dry banana leaf', false],
                    ['A glass marble', false],
                ],
            ],
            [
                'name' => 'Choose the meaning of "unique":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary',
                'solution' => '"unique" means unusual, special, or one of a kind.',
                'options' => [
                    ['Unusual, special, or one of a kind', true],
                    ['Identical to every rock', false],
                    ['Boring and ordinary', false],
                    ['Torn and dusty', false],
                ],
            ],
            [
                'name' => 'Do "What a tank!" and "Water tank" both contain the word "tank"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sound-Alike & Related Phrases',
                'solution' => 'Yes. Both phrases contain the word "tank".',
                'options' => [
                    ['Yes', true],
                    ['No', false],
                ],
            ],
            [
                'name' => 'Do "What a tank!" and "Water tank" mean the same thing?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sound-Alike & Related Phrases',
                'solution' => 'No. "What a tank!" is an exclamation of wonder, whereas "Water tank" names a container for storing water.',
                'options' => [
                    ['No', true],
                    ['Yes', false],
                ],
            ],
            [
                'name' => 'Choose a word ending with -er (for example: summer, tanker, builder):',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Word Endings (-er)',
                'solution' => '"builder" ends with "-er".',
                'options' => [
                    ['builder', true],
                    ['visitor', false],
                    ['sailor', false],
                    ['cat', false],
                ],
            ],
            [
                'name' => 'Choose a word ending with -at (for example: cat, mat, bat, hat):',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Word Endings (-at)',
                'solution' => '"hat" ends with "-at".',
                'options' => [
                    ['hat', true],
                    ['summer', false],
                    ['actor', false],
                    ['tanker', false],
                ],
            ],

            // Section B — Chapter Facts & Water-Saving Checks (Q37-Q42)
            [
                'name' => 'Where in India are creative rooftop tanks like a giant football or rooster especially well known?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Chapter Facts & Water-Saving Checks',
                'solution' => 'Punjab is especially well known for creative rooftop water tanks.',
                'options' => [
                    ['Punjab', true],
                    ['Ladakh', false],
                    ['Goa', false],
                    ['Andaman Islands', false],
                ],
            ],
            [
                'name' => 'What are Panam Keni wells in Kerala known for?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Chapter Facts',
                'solution' => 'Panam Keni wells in Kerala are known for not drying up even in the hottest months.',
                'options' => [
                    ['Not drying up even in the hottest months', true],
                    ['Freezing in summer', false],
                    ['Floating in the sky', false],
                    ['Holding dry desert sand', false],
                ],
            ],
            [
                'name' => 'What are Ooranis in Tamil Nadu used for?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Chapter Facts',
                'solution' => 'Ooranis in Tamil Nadu are used for storing rainwater for drinking and farming.',
                'options' => [
                    ['Storing rainwater for drinking and farming', true],
                    ['Storing snowballs', false],
                    ['Parking aeroplanes', false],
                    ['Growing paper flowers', false],
                ],
            ],
            [
                'name' => "How many months of water can Tankas in Rajasthan's Thar region store?",
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Chapter Facts',
                'solution' => 'Tankas in Rajasthan’s Thar region can store water for six to seven months.',
                'options' => [
                    ['Six to seven months', true],
                    ['Two minutes', false],
                    ['Only half an hour', false],
                    ['Zero days', false],
                ],
            ],
            [
                'name' => 'When tap water is shut off for a day, people may buy water bottles or wait near a water _______.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Water-Saving Checks',
                'solution' => 'When tap water stops, people often queue near a water "tanker" (or community tap).',
                'options' => [
                    ['tanker', true],
                    ['bicycle', false],
                    ['ladder', false],
                    ['pillow', false],
                ],
            ],
            [
                'name' => 'Setting up a _______ harvesting system helps collect rainwater at home.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Water-Saving Checks',
                'solution' => 'A "rainwater" harvesting system collects and stores rainwater from rooftops.',
                'options' => [
                    ['rainwater', true],
                    ['sunshine', false],
                    ['dust', false],
                    ['paper', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'Stopping Water Wastage: Which short paragraph shares practical ways to save water in the bathroom, kitchen, or garden?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Questions 43–50)',
                'solution' => 'It gives clear, practical water-saving habits across the bathroom, kitchen, and garden.',
                'options' => [
                    ['In the bathroom, we can turn off the tap while soaping hands and use a mug instead of running water. In the kitchen, we can wash vegetables in a bowl and reuse that water to water garden plants. Every small habit saves litres of water daily!', true],
                    ['Mug bowl plant tap.', false],
                    ['Leaving garden hoses running all afternoon saves water.', false],
                    ['Yesterday I read a comic on the porch.', false],
                ],
            ],
            [
                'name' => 'My Dream Water Tank: Which short paragraph describes an imaginative water tank shape you would design and how it reflects your interests?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: My Dream Water Tank',
                'solution' => 'It chooses an imaginative tank shape and connects it clearly to personal interests.',
                'options' => [
                    ['I would design my rooftop water tank in the shape of a bright blue globe showing oceans and continents. I love studying maps and learning about rivers across the world. Seeing the globe tank would remind my family to protect Earth’s water.', true],
                    ['Globe map river earth.', false],
                    ['My dream tank is invisible and holds zero water.', false],
                    ['Water tanks should be buried under pillows.', false],
                ],
            ],
            [
                'name' => 'A Day Without Water: Which short paragraph best writes about how people in a neighbourhood manage when there is no water in the tap?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: A Day Without Water',
                'solution' => 'It shows neighbours sharing stored water, queuing politely at a tanker, and using every drop carefully.',
                'options' => [
                    ['When tap water stopped for a day, neighbours helped each other by sharing buckets from stored drums. Everyone queued calmly when the municipal water tanker arrived in the street. Using water carefully reminded us not to waste a single drop.', true],
                    ['Bucket drum tanker street.', false],
                    ['Nobody ever drinks water or washes hands.', false],
                    ['When tap water stops, water pours from books.', false],
                ],
            ],
            [
                'name' => 'Spread the Word on Saving Water: Which three-sentence response writes about posters, slogans, or school events that remind everyone to save water?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Spread the Word',
                'solution' => 'It uses three clear sentences describing school posters, slogans, and awareness drives.',
                'options' => [
                    ['Our school organised a morning rally with bright posters and slogans like "Every Drop Counts!" Students spoke about rainwater harvesting and fixing dripping taps. Sharing these simple ideas encourages families to save water together.', true],
                    ['Students threw away all posters and opened every tap.', false],
                    ['Rally poster tap drop.', false],
                    ['Rainwater harvesting is impossible in schools.', false],
                ],
            ],
            [
                'name' => 'Awareness Poster Plan: Which response includes all four required points for a poster titled "Save Our Water Tanks — A Community Awareness Campaign", including a slogan and cleaning-drive details?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Awareness Poster Plan',
                'solution' => 'It covers title, slogan, importance of preserving water tanks, and clear date/time/place for the drive.',
                'options' => [
                    ['Title: Save Our Water Tanks! Slogan: "Guard Our Tanks, Guard Our Future!" Why: Old tanks store precious rainwater and heritage. Drive: Saturday, 7:30 a.m. at the Old Stepwell.', true],
                    ['Title: Tanks. Slogan: Blank. Drive: Never.', false],
                    ['Stepwell tank water Saturday.', false],
                    ['Clean tanks should be broken with hammers.', false],
                ],
            ],
            [
                'name' => 'Expressing Strong Feelings: Which pair of exclamatory sentences shows excitement or wonder about nature or a game?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Expressing Strong Feelings',
                'solution' => 'Both sentences express strong excitement or wonder and end with exclamation marks (!).',
                'options' => [
                    ['1. What a glorious rainbow arched over the pond after the rain! 2. Hurrah! We scored the winning goal in the final minute!', true],
                    ['1. The pond is blue. 2. We played a game.', false],
                    ['1. Rainbow pond! 2. Goal minute.', false],
                    ['1. Did you see the goal? 2. Look at the pond.', false],
                ],
            ],
            [
                'name' => 'Words with -or and -at: Which pair correctly gives one word ending in -or and one word ending in -at?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Word Endings',
                'solution' => '"visitor" ends in "-or" and "rat" ends in "-at".',
                'options' => [
                    ['visitor (-or) and rat (-at)', true],
                    ['builder (-er) and tank (-nk)', false],
                    ['summer (-er) and pot (-ot)', false],
                    ['water (-er) and well (-ll)', false],
                ],
            ],
            [
                'name' => 'Interviewing the Clever Crow: Which short response best fits a classroom role-play where students ask the clever crow how it solved its problem?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Role-Play',
                'solution' => 'It uses clear dialogue where a student asks the crow about its clever solution and learns from its patience.',
                'options' => [
                    ['Student: "Clever Crow, why did you drop small stones into the pitcher?" Crow: "Each stone pushed the water higher until I could drink!" Student: "Thank you for teaching us that patience solves tough problems!"', true],
                    ['Crow stone pitcher water.', false],
                    ['Student: "Did you buy bottled juice?" Crow: "No, I drank air."', false],
                    ['Crows never drop stones or solve problems.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'What a Tank!, Assessment-1',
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
