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

class Class5Chapter6WhatATankSeeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("What a Tank!, Assessment") under CBSE/NCERT -> Class 5 -> English -> Chapter 6: What a Tank!.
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
            .'For generations, communities across India have saved rainwater and groundwater using clever structures suited to local climates. '
            .'In hot dry regions, covered underground tanks hold water for months, while deep wells in southern hills stay reliable even during peak summer heat, and village ponds store rain for drinking and crops. '
            .'Beyond storing water, these structures once helped protect settlements from floods and brought neighbours together.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'In many villages of northwestern India, rooftop water tanks are built with eye-catching shapes rather than plain boxes. '
            .'Builders shape a steel rod frame and coat it with concrete to form designs like a giant football, a rooster, a tractor, or an aeroplane before placing it on the roof. '
            .'Often, the shape hints at what the family loves or does for a living.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'What do covered underground tanks in hot dry regions store for months?',
                'description' => $passage1,
                'solution' => 'Covered underground tanks in hot dry regions hold water for months.',
                'options' => [
                    ['Water', true],
                    ['Dry sand', false],
                    ['Bicycles', false],
                    ['Plastic toys', false],
                ],
            ],
            [
                'name' => 'How do deep wells in southern hills help during peak summer heat?',
                'description' => $passage1,
                'solution' => 'Deep wells in southern hills stay reliable even during peak summer heat.',
                'options' => [
                    ['They stay reliable and continue providing water during peak summer heat', true],
                    ['They freeze into solid blocks of ice', false],
                    ['They turn into dry sandy playgrounds', false],
                    ['They fly high into the clouds', false],
                ],
            ],
            [
                'name' => 'What do village ponds store rainwater for?',
                'description' => $passage1,
                'solution' => 'Village ponds store rain for drinking and crops.',
                'options' => [
                    ['Drinking and crops', true],
                    ['Washing aeroplanes', false],
                    ['Building steel bridges', false],
                    ['Making paper boats only', false],
                ],
            ],
            [
                'name' => 'Name two other roles these water structures played for communities:',
                'description' => $passage1,
                'solution' => 'Beyond storing water, these structures helped protect settlements from floods and brought neighbours together.',
                'options' => [
                    ['Protected settlements from floods and brought neighbours together', true],
                    ['Stopped trains and closed village schools', false],
                    ['Sold toys and painted rooftops', false],
                    ['Dug deep tunnels for cars', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Communities have saved rainwater and groundwater using clever structures suited to local _______.',
                'description' => $passage1,
                'solution' => 'The passage states: "using clever structures suited to local climates."',
                'options' => [
                    ['climates', true],
                    ['bicycles', false],
                    ['televisions', false],
                    ['pencils', false],
                ],
            ],
            [
                'name' => 'True or False: Traditional water storage structures never helped protect settlements from floods.',
                'description' => $passage1,
                'solution' => 'False. Beyond storing water, these structures helped protect settlements from floods.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'Where are these shaped water tanks placed in many villages of northwestern India?',
                'description' => $passage2,
                'solution' => 'They are placed on the roof of houses.',
                'options' => [
                    ['On the roof', true],
                    ['Deep underground', false],
                    ['Inside classrooms', false],
                    ['In the middle of rivers', false],
                ],
            ],
            [
                'name' => 'What materials are used to build and shape these tanks?',
                'description' => $passage2,
                'solution' => 'Builders shape a steel rod frame and coat it with concrete.',
                'options' => [
                    ['A steel rod frame coated with concrete', true],
                    ['Cardboard boxes and glue', false],
                    ['Soft cotton and silk cloth', false],
                    ['Wooden spoons and paper strips', false],
                ],
            ],
            [
                'name' => 'Name two shapes mentioned for these rooftop tanks:',
                'description' => $passage2,
                'solution' => 'The passage mentions a giant football, a rooster, a tractor, or an aeroplane.',
                'options' => [
                    ['A giant football and a tractor', true],
                    ['A teacup and a pillow', false],
                    ['A wristwatch and a pencil', false],
                    ['A broomstick and a sandal', false],
                ],
            ],
            [
                'name' => 'What does the shape of a tank often hint at?',
                'description' => $passage2,
                'solution' => 'Often, the shape hints at what the family loves or does for a living.',
                'options' => [
                    ['What the family loves or does for a living', true],
                    ['How fast the village train moves', false],
                    ['When winter snow will melt', false],
                    ['Which colour the river water is', false],
                ],
            ],
            [
                'name' => "Multiple Choice: Why might a farmer's house have a tank shaped like a tractor or rooster?",
                'description' => $passage2,
                'solution' => "Because the design reflects the family's work or interests.",
                'options' => [
                    ["Because the design reflects the family's work or interests", true],
                    ['Because water cannot flow through concrete', false],
                    ['Because tractors fly like birds', false],
                    ['Because plain tanks are forbidden by law', false],
                ],
            ],
            [
                'name' => 'True or False: All rooftop tanks in northwestern India must be plain grey squares.',
                'description' => $passage2,
                'solution' => 'False. Many are built in eye-catching shapes like a football, rooster, tractor, or aeroplane.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section B — Contractions (Q13-Q20)
            [
                'name' => 'Write the contraction for "do not":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Contractions (Short Forms)',
                'solution' => 'The contraction for "do not" is "don\'t".',
                'options' => [
                    ["don't", true],
                    ["do'nt", false],
                    ["dont'", false],
                    ["didn't", false],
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
                    ["it's", false],
                ],
            ],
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
                'name' => 'Write the contraction for "cannot":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Contractions (Short Forms)',
                'solution' => 'The contraction for "cannot" is "can\'t".',
                'options' => [
                    ["can't", true],
                    ["ca'nt", false],
                    ["couldn't", false],
                    ["won't", false],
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
                    ["doesn't", false],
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
                'name' => 'Write the contraction for "does not":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Contractions (Short Forms)',
                'solution' => 'The contraction for "does not" is "doesn\'t".',
                'options' => [
                    ["doesn't", true],
                    ["does'nt", false],
                    ["don't", false],
                    ["didn't", false],
                ],
            ],

            // Section B — Exclamatory Sentences, Emotions & Animal Families (Q21-Q28)
            [
                'name' => 'What feeling/emotion does "That\'s so creative!" express?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Exclamatory Sentences & Emotions',
                'solution' => '"That\'s so creative!" expresses amazement or wonder.',
                'options' => [
                    ['Amazement/wonder', true],
                    ['Anger', false],
                    ['Fear', false],
                    ['Boredom', false],
                ],
            ],
            [
                'name' => 'Identify the exclamatory word in: "Hurrah! Our team won the match."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Exclamatory Sentences & Emotions',
                'solution' => '"Hurrah!" is the exclamatory word showing joy and excitement.',
                'options' => [
                    ['Hurrah', true],
                    ['team', false],
                    ['match', false],
                    ['won', false],
                ],
            ],
            [
                'name' => 'Which punctuation mark ends an exclamatory sentence?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Exclamatory Sentences',
                'solution' => 'An exclamatory sentence ends with an exclamation mark (!).',
                'options' => [
                    ['Exclamation mark (!)', true],
                    ['Comma (,)', false],
                    ['Question mark (?)', false],
                    ['Apostrophe (\')', false],
                ],
            ],
            [
                'name' => 'Complete the animal family for lion: lioness and _______',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Animal Families',
                'solution' => 'The female lion is a lioness and its young one is a cub.',
                'options' => [
                    ['cub', true],
                    ['calf', false],
                    ['foal', false],
                    ['chick', false],
                ],
            ],
            [
                'name' => 'Complete the animal family for tiger: tigress and _______',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Animal Families',
                'solution' => 'The female tiger is a tigress and its young one is a cub.',
                'options' => [
                    ['cub', true],
                    ['foal', false],
                    ['calf', false],
                    ['lamb', false],
                ],
            ],
            [
                'name' => 'Complete the animal family for hen: _______ and chick',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Animal Families',
                'solution' => 'The male is a rooster (or cock) and the young one is a chick.',
                'options' => [
                    ['rooster', true],
                    ['bull', false],
                    ['stallion', false],
                    ['lion', false],
                ],
            ],
            [
                'name' => 'Complete the animal family for cow: _______ and calf',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Animal Families',
                'solution' => 'The male is a bull and the young one is a calf.',
                'options' => [
                    ['bull', true],
                    ['rooster', false],
                    ['stallion', false],
                    ['drake', false],
                ],
            ],
            [
                'name' => 'Complete the animal family for stallion (horse): mare and _______',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Animal Families',
                'solution' => 'The female horse is a mare and the young one is a foal (or colt).',
                'options' => [
                    ['foal', true],
                    ['cub', false],
                    ['calf', false],
                    ['chick', false],
                ],
            ],

            // Section B — Vocabulary, Sound-Alike Phrases & Word Endings (Q29-Q36)
            [
                'name' => 'What does "conservation" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary & Word Endings',
                'solution' => '"conservation" means saving and protecting natural resources like water and forests.',
                'options' => [
                    ['Saving and protecting natural resources like water', true],
                    ['Wasting every drop of water', false],
                    ['Breaking old stone wells', false],
                    ['Throwing plastic into ponds', false],
                ],
            ],
            [
                'name' => 'What is an "overhead water tank"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary',
                'solution' => 'An "overhead water tank" is a tank kept or built on a roof above.',
                'options' => [
                    ['A tank kept or built on a roof above', true],
                    ['A wooden spoon in a kitchen', false],
                    ['A deep underground cave', false],
                    ['A pair of rubber boots', false],
                ],
            ],
            [
                'name' => 'What does "concrete" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary',
                'solution' => '"concrete" is a hard building material made with cement, sand/gravel, and water.',
                'options' => [
                    ['A hard building material made with cement, sand/gravel, and water', true],
                    ['A soft white feather', false],
                    ['A sweet mango juice', false],
                    ['A thin cotton ribbon', false],
                ],
            ],
            [
                'name' => 'What does "heritage" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary',
                'solution' => '"heritage" refers to traditions, history, monuments, and culture passed down from earlier generations.',
                'options' => [
                    ['Traditions, history, and culture passed down', true],
                    ['An empty plastic cup', false],
                    ['A brand-new football', false],
                    ['A stormy cloud', false],
                ],
            ],
            [
                'name' => 'Do "I scream" and "Ice cream" sound the same or different when spoken aloud?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sound-Alike Phrases',
                'solution' => 'When spoken aloud quickly, "I scream" and "Ice cream" sound nearly the same.',
                'options' => [
                    ['Same', true],
                    ['Different', false],
                ],
            ],
            [
                'name' => 'Do "I scream" and "Ice cream" mean the same thing or different things?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sound-Alike Phrases',
                'solution' => 'They mean completely different things ("I scream" = shouting loudly; "Ice cream" = a frozen sweet treat).',
                'options' => [
                    ['Different things', true],
                    ['The same thing', false],
                ],
            ],
            [
                'name' => 'Choose a word ending with -er (other than water) that names a person who teaches:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Word Endings (-er)',
                'solution' => '"teacher" ends with "-er" and names a person who teaches.',
                'options' => [
                    ['teacher', true],
                    ['actor', false],
                    ['doctor', false],
                    ['hat', false],
                ],
            ],
            [
                'name' => 'Choose another word ending with -er (for example: player, river):',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Word Endings (-er)',
                'solution' => '"player" ends with "-er".',
                'options' => [
                    ['player', true],
                    ['sailor', false],
                    ['cat', false],
                    ['pot', false],
                ],
            ],

            // Section B — Chapter Facts & Water-Saving Checks (Q37-Q42)
            [
                'name' => 'Which state is famous in the chapter for creative rooftop tank shapes like a football or rooster?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Chapter Facts & Water-Saving Checks',
                'solution' => 'Punjab is famous in the chapter for creative rooftop water tank shapes.',
                'options' => [
                    ['Punjab', true],
                    ['Goa', false],
                    ['Sikkim', false],
                    ['Tripura', false],
                ],
            ],
            [
                'name' => 'Which traditional water structures in Kerala are noted for not drying up in the hottest months?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Chapter Facts',
                'solution' => 'Panam Keni wells in Wayanad, Kerala are famous for staying full even in peak summer.',
                'options' => [
                    ['Panam Keni wells', true],
                    ['Desert dunes', false],
                    ['Icebergs', false],
                    ['Windmills', false],
                ],
            ],
            [
                'name' => 'Which traditional water structures in Tamil Nadu store rainwater for drinking and farming?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Chapter Facts',
                'solution' => 'Ooranis in Tamil Nadu are traditional village ponds that store rainwater for drinking and farming.',
                'options' => [
                    ['Ooranis', true],
                    ['Icebergs', false],
                    ['Skyscrapers', false],
                    ['Tunnels', false],
                ],
            ],
            [
                'name' => "Which traditional underground tanks in Rajasthan's Thar region store water for six to seven months?",
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Chapter Facts',
                'solution' => 'Tankas are traditional covered underground tanks in Rajasthan that store rainwater for months.',
                'options' => [
                    ['Tankas', true],
                    ['Windmills', false],
                    ['Ferry boats', false],
                    ['Treehouses', false],
                ],
            ],
            [
                'name' => 'Using running tap water while brushing teeth wastes water; using a _______ or mug saves water.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Water-Saving Checks',
                'solution' => 'Using a tumbler (or mug) instead of leaving the tap running saves many litres of water.',
                'options' => [
                    ['tumbler', true],
                    ['hosepipe', false],
                    ['fountain', false],
                    ['waterfall', false],
                ],
            ],
            [
                'name' => 'What does "culture" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary',
                'solution' => '"culture" means the way of life, customs, beliefs, and arts of a group of people.',
                'options' => [
                    ['Way of life, customs, and arts of a group of people', true],
                    ['A broken shoe', false],
                    ['A plastic water pipe', false],
                    ['A dark storm cloud', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'Saving Water at Home: Which short paragraph gives clear examples of how people waste water in daily life and how to stop that wastage?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Questions 43–50)',
                'solution' => 'It identifies real daily water wastage (leaking taps, running taps while brushing) and practical fixes.',
                'options' => [
                    ['People often waste water by leaving taps open while brushing teeth or letting leaky pipes drip all day. We can stop this wastage by using a mug to brush, fixing leaking taps quickly, and using leftover washing water for plants.', true],
                    ['Tap pipe mug plant.', false],
                    ['Letting taps run all night helps save water.', false],
                    ['Yesterday I bought a new red schoolbag.', false],
                ],
            ],
            [
                'name' => 'Design Your Own Water Tank: Which short paragraph best describes what shape you would give a water tank if you built one, and why?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Design Your Own Water Tank',
                'solution' => 'It chooses an imaginative, meaningful tank shape and explains why it fits your family or interests.',
                'options' => [
                    ['If I built a rooftop water tank, I would shape it like an open storybook resting on a stand. My whole family loves reading together every evening. Visitors would smile seeing a giant book holding clean water for our home.', true],
                    ['Book water roof smile.', false],
                    ['Water tanks should be made of dry leaves and paper.', false],
                    ['I would never store water anywhere.', false],
                ],
            ],
            [
                'name' => 'A Day Without Tap Water: Which short paragraph best describes how daily routines at home or school feel when tap water stops for a day?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: A Day Without Tap Water',
                'solution' => 'It describes realistic challenges (drinking, washing, cleaning) and reinforces why saving water matters.',
                'options' => [
                    ['When tap water stops for a day, even simple routines become difficult. We have to fetch stored water in buckets for drinking, washing hands, and cleaning dishes. That experience teaches everyone in the family to value every drop.', true],
                    ['Bucket water hand dish.', false],
                    ['No one ever needs water for drinking or washing.', false],
                    ['Tap water stops because bicycles fly in the sky.', false],
                ],
            ],
            [
                'name' => 'Water Conservation Week: Which three-sentence response best writes about activities and slogans that help spread water-saving habits?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Water Conservation Week',
                'solution' => 'It describes school/community activities and includes a strong water-saving slogan.',
                'options' => [
                    ['During Water Conservation Week, students make posters and perform skits on saving water. We display slogans like "Save Every Drop!" near school taps. These activities remind everyone to close taps tightly after use.', true],
                    ['Students leave all school taps open during assembly.', false],
                    ['Poster skit tap drop.', false],
                    ['Slogans are never useful for awareness.', false],
                ],
            ],
            [
                'name' => 'Poster — Save Old Water Tanks: Which response lists all four key elements for a poster inviting people to clean and preserve old water tanks (topic, slogan, reason, and drive details)?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Poster Elements',
                'solution' => 'A complete poster includes a clear topic, catchy slogan, reason to preserve old tanks, and clean-up drive date/place.',
                'options' => [
                    ['Topic: Save Our Old Water Tanks! Slogan: "Clean Tanks Today, Safe Water Tomorrow!" Reason: Old tanks preserve heritage and store rainwater. Drive Details: Join us this Sunday at 8 a.m. at the Village Pond.', true],
                    ['Topic: Tanks. Slogan: None. Reason: None. Details: Unknown.', false],
                    ['Tank pond water clean.', false],
                    ['Old tanks should all be filled with plastic trash.', false],
                ],
            ],
            [
                'name' => 'Exclamatory Sentences & Emotions: Which pair of exclamatory sentences clearly shows two different emotions (such as joy and surprise/wonder)?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Exclamatory Sentences',
                'solution' => 'Both sentences use strong feeling words and end with exclamation marks (!), showing joy and wonder.',
                'options' => [
                    ['1. Hurrah! Our school garden pond is full of fresh rainwater! 2. What an amazing aeroplane-shaped tank that is!', true],
                    ['1. Water is wet. 2. Tanks are on roofs.', false],
                    ['1. Rain tank pond! 2. Tank aeroplane.', false],
                    ['1. Did you see the tank? 2. Close the tap.', false],
                ],
            ],
            [
                'name' => 'Words Ending in -or and -at: Which pair correctly gives one word ending in -or and one word ending in -at?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Word Endings',
                'solution' => '"doctor" ends in "-or" and "mat" ends in "-at".',
                'options' => [
                    ['doctor (-or) and mat (-at)', true],
                    ['water (-er) and book (-ok)', false],
                    ['teacher (-er) and pen (-en)', false],
                    ['tank (-nk) and frog (-og)', false],
                ],
            ],
            [
                'name' => 'Interacting with the Clever Crow: Which short response best asks the stone-dropping crow a question or shares what students learned from its clever idea?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Interacting with the Clever Crow',
                'solution' => 'It engages warmly with the story’s clever crow and highlights patience, problem-solving, and saving water.',
                'options' => [
                    ['Dear Crow, how did you think of dropping pebbles to raise the water level in the pitcher? Your smart idea taught us never to give up when a problem looks hard. We also learned how precious every drop of water is!', true],
                    ['Crow pebble water pitcher.', false],
                    ['Crows cannot drink water from pitchers.', false],
                    ['Throwing plastic into drinking water is a clever idea.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'What a Tank!, Assessment',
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
