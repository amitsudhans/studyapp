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

class Class5Chapter2GoneWithTheScooterAssessment1Seeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("Gone with the Scooter, Assessment-1") under CBSE/NCERT -> Class 5 -> English -> Chapter 2: Gone with the Scooter.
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
                'name' => 'Chapter 2: Gone with the Scooter',
                'subject_id' => $subject->id,
                'standard_id' => $standard->id,
            ],
            ['syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (Questions 1–6)\n"
            .'During school holidays, Tara sat in the shady courtyard reading a storybook when she heard a light rustle followed by a soft thud near the flowerbeds. '
            .'Curious, she put her book down and stepped outside. '
            .'After peering through bushes and checking beside garden stones, she spotted a bright red ball tucked under dry leaves.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'In the evening, Tara brought the red ball to the park where her friends gathered for a match. '
            .'Everyone shared turns fairly, passed the ball carefully, and watched out for the goal line. '
            .'Near the park gate, a hard strike sent the ball rolling past the entrance into a basket on a passing two-wheeler, and all the friends burst out laughing.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'Where was Tara sitting when she heard a sound?',
                'description' => $passage1,
                'solution' => 'Tara sat in the shady courtyard reading a storybook.',
                'options' => [
                    ['In the shady courtyard', true],
                    ['On a school bus', false],
                    ['Inside a dark attic', false],
                    ['At a railway platform', false],
                ],
            ],
            [
                'name' => 'What sounds did Tara hear near the flowerbeds?',
                'description' => $passage1,
                'solution' => 'She heard a light rustle followed by a soft thud near the flowerbeds.',
                'options' => [
                    ['A light rustle followed by a soft thud', true],
                    ['A loud drumbeat and a whistle', false],
                    ['A ringing telephone and a horn', false],
                    ['Heavy thunder and roaring wind', false],
                ],
            ],
            [
                'name' => 'Where did Tara look before spotting the ball?',
                'description' => $passage1,
                'solution' => 'She peered through bushes and checked beside garden stones.',
                'options' => [
                    ['Through bushes and beside garden stones', true],
                    ['Inside a cupboard and under a sofa', false],
                    ['Behind a chalkboard and inside a desk', false],
                    ['On top of a roof and in a bucket', false],
                ],
            ],
            [
                'name' => 'Where was the bright red ball tucked?',
                'description' => $passage1,
                'solution' => 'The bright red ball was tucked under dry leaves.',
                'options' => [
                    ['Under dry leaves', true],
                    ['Inside a clay pot', false],
                    ['On a wooden swing', false],
                    ['Behind the kitchen door', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Curious, she put her book down and stepped _______.',
                'description' => $passage1,
                'solution' => 'The passage states: "Curious, she put her book down and stepped outside."',
                'options' => [
                    ['outside', true],
                    ['upstairs', false],
                    ['asleep', false],
                    ['backwards', false],
                ],
            ],
            [
                'name' => 'True or False: Tara found a red ball under dry leaves.',
                'description' => $passage1,
                'solution' => 'True. She spotted a bright red ball tucked under dry leaves.',
                'options' => [
                    ['True', true],
                    ['False', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'Where did Tara bring the red ball in the evening?',
                'description' => $passage2,
                'solution' => 'Tara brought the red ball to the park where her friends gathered.',
                'options' => [
                    ['To the park', true],
                    ['To the library', false],
                    ['To a shopping mall', false],
                    ['To a cinema hall', false],
                ],
            ],
            [
                'name' => 'How did the friends play together in the park?',
                'description' => $passage2,
                'solution' => 'Everyone shared turns fairly, passed the ball carefully, and watched out for the goal line.',
                'options' => [
                    ['They shared turns fairly and passed the ball carefully', true],
                    ['They argued and refused to pass the ball', false],
                    ['They sat silently in a corner', false],
                    ['They threw stones at the gate', false],
                ],
            ],
            [
                'name' => 'Where did the ball roll after a hard strike near the park gate?',
                'description' => $passage2,
                'solution' => 'It rolled past the entrance into a basket on a passing two-wheeler.',
                'options' => [
                    ['Past the entrance into a basket on a passing two-wheeler', true],
                    ['Into a deep well behind the swings', false],
                    ['Under a wooden bench inside the park', false],
                    ['Onto the roof of a tall building', false],
                ],
            ],
            [
                'name' => 'What did all the friends do at the end?',
                'description' => $passage2,
                'solution' => 'All the friends burst out laughing.',
                'options' => [
                    ['They burst out laughing', true],
                    ['They started crying loudly', false],
                    ['They ran home angrily', false],
                    ['They fell asleep on the grass', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: What did the friends do in the park?',
                'description' => $passage2,
                'solution' => 'They shared turns fairly and played together.',
                'options' => [
                    ['Shared turns fairly and played together', true],
                    ['Refused to share or play', false],
                    ['Built a house out of clouds', false],
                    ['Slept under the park gate', false],
                ],
            ],
            [
                'name' => 'True or False: The ball stayed inside the park and never went past the gate.',
                'description' => $passage2,
                'solution' => 'False. A hard strike sent the ball rolling past the entrance into a basket on a passing two-wheeler.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section B — Connectors (Q13-Q20)
            [
                'name' => 'Fill in the blank (since / however / because / when): Tara hurried to the park _______ she wanted to meet her friends.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Connectors (since / however / because / when)',
                'solution' => '"because" gives the reason why Tara hurried to the park.',
                'options' => [
                    ['because', true],
                    ['however', false],
                    ['when', false],
                    ['or', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: We planned to play cricket; _______, it began to rain.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Connectors',
                'solution' => '"however" shows contrast between planning to play and it starting to rain.',
                'options' => [
                    ['however', true],
                    ['because', false],
                    ['since', false],
                    ['when', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: _______ two players were absent, we adjusted the teams.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Connectors',
                'solution' => '"Since" introduces the reason at the beginning of the sentence.',
                'options' => [
                    ['Since', true],
                    ['However', false],
                    ['But', false],
                    ['Or', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: They started the match _______ everyone was ready.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Connectors',
                'solution' => '"when" tells the time at which they started the match.',
                'options' => [
                    ['when', true],
                    ['however', false],
                    ['or', false],
                    ['but', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: He kept a towel handy _______ he was sweating.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Connectors',
                'solution' => '"because" gives the reason for keeping a towel handy.',
                'options' => [
                    ['because', true],
                    ['however', false],
                    ['when', false],
                    ['but', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: _______ the bell rang, the students packed their bags.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Connectors',
                'solution' => '"When" shows the moment the bell rang and students packed.',
                'options' => [
                    ['When', true],
                    ['However', false],
                    ['Or', false],
                    ['But', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: The team practiced hard; _______, they lost by one point.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Connectors',
                'solution' => '"however" shows an unexpected contrast between hard practice and losing by one point.',
                'options' => [
                    ['however', true],
                    ['because', false],
                    ['since', false],
                    ['when', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: _______ it was late, they walked home quickly.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Connectors',
                'solution' => '"Since" introduces the reason for walking home quickly.',
                'options' => [
                    ['Since', true],
                    ['However', false],
                    ['Or', false],
                    ['But', false],
                ],
            ],

            // Section B — Adverbs of Frequency & Time (Q21-Q28)
            [
                'name' => 'Identify the adverb in: "Tara quickly walked into the garden."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Adverbs of Frequency & Time',
                'solution' => '"quickly" is the adverb modifying "walked" (telling how she walked).',
                'options' => [
                    ['quickly', true],
                    ['Tara', false],
                    ['walked', false],
                    ['garden', false],
                ],
            ],
            [
                'name' => 'Does "often" tell how many times something happens or where it happens?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Adverbs of Frequency & Time',
                'solution' => '"often" is an adverb of frequency that tells how many times or how frequently something happens.',
                'options' => [
                    ['How many times something happens', true],
                    ['Where it happens', false],
                ],
            ],
            [
                'name' => 'Identify the adverb of frequency in: "Anil usually practices in the evening."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Adverbs of Frequency & Time',
                'solution' => '"usually" tells how frequently Anil practices.',
                'options' => [
                    ['usually', true],
                    ['practices', false],
                    ['evening', false],
                    ['Anil', false],
                ],
            ],
            [
                'name' => 'Identify the adverb of frequency in: "We sometimes play indoor board games."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Adverbs of Frequency & Time',
                'solution' => '"sometimes" tells how frequently we play indoor board games.',
                'options' => [
                    ['sometimes', true],
                    ['indoor', false],
                    ['play', false],
                    ['games', false],
                ],
            ],
            [
                'name' => 'Identify the adverb of time in: "Today she is revising for her test."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Adverbs of Frequency & Time',
                'solution' => '"Today" is the adverb of time telling when she is revising.',
                'options' => [
                    ['Today', true],
                    ['revising', false],
                    ['test', false],
                    ['she', false],
                ],
            ],
            [
                'name' => 'Identify the adverb of frequency in: "He rarely forgets his water bottle."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Adverbs of Frequency & Time',
                'solution' => '"rarely" is the adverb of frequency telling how seldom he forgets.',
                'options' => [
                    ['rarely', true],
                    ['forgets', false],
                    ['water', false],
                    ['bottle', false],
                ],
            ],
            [
                'name' => 'Identify the adverb of time in: "Tomorrow we will visit the sports ground."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Adverbs of Frequency & Time',
                'solution' => '"Tomorrow" is the adverb of time telling when we will visit.',
                'options' => [
                    ['Tomorrow', true],
                    ['visit', false],
                    ['sports', false],
                    ['ground', false],
                ],
            ],
            [
                'name' => 'Identify the adverb of frequency in: "They always greet their coach politely."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Adverbs of Frequency & Time',
                'solution' => '"always" is the adverb of frequency telling how often they greet their coach.',
                'options' => [
                    ['always', true],
                    ['greet', false],
                    ['coach', false],
                    ['politely', false],
                ],
            ],

            // Section B — Long 'oo' vs. Short 'oo' Sounds & Word Building (Q29-Q36)
            [
                'name' => 'Which word has a long "oo" sound: school / wood?',
                'description' => "SECTION B – GRAMMAR & VOCABULARY: Long 'oo' vs. Short 'oo' Sounds",
                'solution' => '"school" has the long /uː/ sound, while "wood" has the short /ʊ/ sound.',
                'options' => [
                    ['school', true],
                    ['wood', false],
                ],
            ],
            [
                'name' => 'Which word has a long "oo" sound: bloom / good?',
                'description' => "SECTION B – GRAMMAR & VOCABULARY: Long 'oo' vs. Short 'oo' Sounds",
                'solution' => '"bloom" has the long /uː/ sound, while "good" has the short /ʊ/ sound.',
                'options' => [
                    ['bloom', true],
                    ['good', false],
                ],
            ],
            [
                'name' => 'Which word has a short "oo" sound: foot / maroon?',
                'description' => "SECTION B – GRAMMAR & VOCABULARY: Long 'oo' vs. Short 'oo' Sounds",
                'solution' => '"foot" has the short /ʊ/ sound, while "maroon" has the long /uː/ sound.',
                'options' => [
                    ['foot', true],
                    ['maroon', false],
                ],
            ],
            [
                'name' => 'Which word has a short "oo" sound: shook / food?',
                'description' => "SECTION B – GRAMMAR & VOCABULARY: Long 'oo' vs. Short 'oo' Sounds",
                'solution' => '"shook" has the short /ʊ/ sound, while "food" has the long /uː/ sound.',
                'options' => [
                    ['shook', true],
                    ['food', false],
                ],
            ],
            [
                'name' => 'Form a compound word from base + ball:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Compound Words',
                'solution' => 'Joining "base" + "ball" forms the compound word "baseball".',
                'options' => [
                    ['baseball', true],
                    ['ballbase', false],
                    ['basenet', false],
                    ['footbase', false],
                ],
            ],
            [
                'name' => 'Form a compound word from volley + ball:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Compound Words',
                'solution' => 'Joining "volley" + "ball" forms the compound word "volleyball".',
                'options' => [
                    ['volleyball', true],
                    ['ballvolley', false],
                    ['volleynet', false],
                    ['handvolley', false],
                ],
            ],
            [
                'name' => 'Form a compound word from sun + set:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Compound Words',
                'solution' => 'Joining "sun" + "set" forms the compound word "sunset".',
                'options' => [
                    ['sunset', true],
                    ['setsun', false],
                    ['sunmoon', false],
                    ['moonset', false],
                ],
            ],
            [
                'name' => 'Form a compound word from sun + shine:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Compound Words',
                'solution' => 'Joining "sun" + "shine" forms the compound word "sunshine".',
                'options' => [
                    ['sunshine', true],
                    ['shinesun', false],
                    ['sunlight', false],
                    ['moonshine', false],
                ],
            ],

            // Section B — Vocabulary & 'ai' Clues (Q37-Q42)
            [
                'name' => 'Choose the meaning of "unaware":',
                'description' => "SECTION B – GRAMMAR & VOCABULARY: Vocabulary & 'ai' Clues",
                'solution' => '"unaware" means not knowing or not noticing what happened.',
                'options' => [
                    ['Not knowing or noticing what happened', true],
                    ['Very sleepy after lunch', false],
                    ['Loudly cheering for a team', false],
                    ['Running very fast uphill', false],
                ],
            ],
            [
                'name' => 'Choose the meaning of "thud":',
                'description' => "SECTION B – GRAMMAR & VOCABULARY: Vocabulary & 'ai' Clues",
                'solution' => 'A "thud" is a dull, heavy sound when something falls.',
                'options' => [
                    ['A dull heavy sound when something falls', true],
                    ['A bright flash of light', false],
                    ['A sweet smell of flowers', false],
                    ['A soft musical whistle', false],
                ],
            ],
            [
                'name' => 'Choose the meaning of "dribble":',
                'description' => "SECTION B – GRAMMAR & VOCABULARY: Vocabulary & 'ai' Clues",
                'solution' => '"dribble" means to tap or bounce a ball along gently while moving.',
                'options' => [
                    ['Tap a ball along gently while moving', true],
                    ['Climb a tall wooden ladder', false],
                    ['Draw a square on paper', false],
                    ['Tie a knot in a rope', false],
                ],
            ],
            [
                'name' => 'Choose the meaning of "boast":',
                'description' => "SECTION B – GRAMMAR & VOCABULARY: Vocabulary & 'ai' Clues",
                'solution' => '"boast" means to brag or talk with too much pride.',
                'options' => [
                    ['Brag or talk with too much pride', true],
                    ['Whisper a quiet secret', false],
                    ['Share snacks fairly', false],
                    ['Wait patiently in line', false],
                ],
            ],
            [
                'name' => 'Choose a word with "ai" in the middle: something with four legs that you sit on → _______',
                'description' => "SECTION B – GRAMMAR & VOCABULARY: 'ai' Clues",
                'solution' => '"chair" has "ai" in the middle and is a four-legged seat.',
                'options' => [
                    ['chair', true],
                    ['bench', false],
                    ['stool', false],
                    ['table', false],
                ],
            ],
            [
                'name' => 'Choose a word with "ai" in the middle: you use this to colour walls or pictures → _______',
                'description' => "SECTION B – GRAMMAR & VOCABULARY: 'ai' Clues",
                'solution' => '"paint" has "ai" in the middle and is used to colour walls or pictures.',
                'options' => [
                    ['paint', true],
                    ['brush', false],
                    ['chalk', false],
                    ['crayon', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'Group Reaction After the Incident: Which short dialogue best shows players reacting after the ball disappears with a passing rider?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Questions 43–50)',
                'solution' => 'Natural, cheerful dialogue shows the friends’ surprise and good sportsmanship.',
                'options' => [
                    ['Tara: "Oh look! Our red ball hopped right into that basket!" Aman: "The rider did not even notice!" Riya: "Haha, what a funny goal! Let us play hopscotch next."', true],
                    ['Rider basket goal hopscotch.', false],
                    ['Everyone cried and threw their shoes over the gate.', false],
                    ['Yesterday I read a book about deserts.', false],
                ],
            ],
            [
                'name' => 'Honesty with Found Items: Which three-sentence response explains why it is right to ask around or return an item you find?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Honesty with Found Items',
                'solution' => 'It explains empathy, fairness, and how returning lost items builds trust.',
                'options' => [
                    ['Asking around when you find a lost item helps it reach its rightful owner quickly. Someone might feel worried or sad about losing something important to them. Returning found items shows honesty, kindness, and builds trust among friends.', true],
                    ['Keeping found items in your pocket is always best.', false],
                    ['Owner item pocket trust.', false],
                    ['Lost things belong to whoever runs fastest.', false],
                ],
            ],
            [
                'name' => 'Next Stop for the Ball: Which short paragraph best imagines where the ball ends up next and who discovers it?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Next Stop for the Ball',
                'solution' => 'It traces the ball’s playful journey and ends warmly with someone discovering it.',
                'options' => [
                    ['The red ball rode smoothly down the street until the rider parked near a small bookshop. When he lifted a parcel, the bright ball rolled gently onto the pavement. His little daughter picked it up happily and bounced it in the yard.', true],
                    ['Ball street bookshop yard.', false],
                    ['The ball turned into a bicycle and flew to Mars.', false],
                    ['Two-wheelers never have baskets anywhere.', false],
                ],
            ],
            [
                'name' => 'Safe Riding Habits: Which three-sentence response best writes about helmets and safe riding on roads near playgrounds?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Safe Riding Habits',
                'solution' => 'It highlights wearing helmets, slowing down near playgrounds, and watching for children.',
                'options' => [
                    ['Riders on two-wheelers should always wear a strapped helmet to protect their heads. Near parks and playgrounds, they must ride slowly and watch carefully for crossing children. Safe riding habits prevent accidents and protect everyone on the road.', true],
                    ['Riders should speed up near playgrounds without helmets.', false],
                    ['Helmet park child road.', false],
                    ['Playgrounds are parking lots for fast scooters.', false],
                ],
            ],
            [
                'name' => 'Compound Words in Sentences: Which pair of sentences correctly uses compound words such as "sunshine", "baseball", "volleyball", or "sunflower"?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Compound Words',
                'solution' => 'Both sentences use genuine compound words ("sunshine" and "volleyball") naturally.',
                'options' => [
                    ['1. The bright morning sunshine warmed the playground grass. 2. Class 5 played a friendly game of volleyball after school.', true],
                    ['1. Sun shine morning grass. 2. Volley ball game school.', false],
                    ['1. I ate a loud sunshine for lunch. 2. Baseball slept.', false],
                    ['1. The volleyball read a sunflower book.', false],
                ],
            ],
            [
                'name' => 'Rules of "Tigers and Goats": Which short paragraph best describes how goats and tigers move or capture/block on the board?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Rules of Tigers and Goats',
                'solution' => 'It accurately explains how tigers capture by jumping over goats while goats move along lines to block tigers.',
                'options' => [
                    ['In the Tigers and Goats board game, tigers move along the marked lines and capture a goat by jumping over it to an empty spot. Goats move step by step to block the tigers from jumping. Goats win if they trap all tigers so none can move.', true],
                    ['Players throw goats across the room and count to ten.', false],
                    ['Tiger goat line jump.', false],
                    ['Tigers and goats never move on board lines.', false],
                ],
            ],
            [
                'name' => 'Inspiring Sportsperson: Which short paragraph best writes about a sportsperson or hockey player you admire and why their hard work inspires you?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Inspiring Sportsperson',
                'solution' => 'It names an inspiring sportsperson (P. V. Sindhu or Rani Rampal), mentions their sport, and explains why their dedication inspires.',
                'options' => [
                    ['I admire Indian hockey player Rani Rampal for her determination and teamwork. Despite facing many hardships as a child, she practiced daily with great focus. Her hard work inspires me to stay dedicated and never give up on my goals.', true],
                    ['Sportspersons never practice before big matches.', false],
                    ['Hockey focus child goal.', false],
                    ['I admire sleeping late on Sunday mornings.', false],
                ],
            ],
            [
                'name' => 'Indoor vs. Outdoor Games: Which short paragraph best compares an outdoor game and an indoor game you enjoy?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Indoor vs. Outdoor Games',
                'solution' => 'It clearly compares a named outdoor game (football) and indoor game (chess) and explains what each builds.',
                'options' => [
                    ['I enjoy both football outdoors and chess indoors. Football keeps my body active as I run and pass with teammates in the fresh air. Chess is quiet and teaches me to think carefully before every move. Both games keep me happy and sharp.', true],
                    ['Football chess air move.', false],
                    ['Indoor and outdoor games are both played inside cupboards.', false],
                    ['Nobody plays chess or football anywhere.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Gone with the Scooter, Assessment-1',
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
