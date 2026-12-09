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

class Class5Chapter8DecisionOfThePanchayatAssessment1Seeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("The Decision of the Panchayat, Assessment-1") under CBSE/NCERT -> Class 5 -> English -> Chapter 8: The Decision of the Panchayat.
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
                'name' => 'Chapter 8: The Decision of the Panchayat',
                'subject_id' => $subject->id,
                'standard_id' => $standard->id,
            ],
            ['syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (Questions 1–6)\n"
            .'In a quiet village, a diligent grower purchased a field with an old well to water his crops. '
            .'Later, the former owner insisted that the water inside was still his alone and refused to let the grower draw a bucketful. '
            .'At a village meeting under the banyan tree, the chief pointed out that if the water belonged to the former owner, '
            ."it could not remain stored in someone else's well—so he had to take it out right away or let it go with the well.";

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'A young learner named Naren visited a gentle teacher in a small West Bengal village who spoke warmly about truth, kindness, and inner peace. '
            .'The teacher explained that different paths of faith can be like rivers that all reach the same wide ocean. '
            .'Naren learned deeply from these lessons and later shared courage and wisdom with people everywhere.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'Why did the diligent grower purchase a field with an old well?',
                'description' => $passage1,
                'solution' => 'He purchased the field with an old well to water his crops.',
                'options' => [
                    ['To water his crops', true],
                    ['To hide wooden bicycles', false],
                    ['To build an underground train', false],
                    ['To store empty plastic bottles', false],
                ],
            ],
            [
                'name' => 'What did the former owner refuse to let the grower do?',
                'description' => $passage1,
                'solution' => 'The former owner refused to let the grower draw a bucketful of water.',
                'options' => [
                    ['Draw a bucketful of water', true],
                    ['Plant mango trees in his garden', false],
                    ['Walk down the main village road', false],
                    ['Read a storybook at school', false],
                ],
            ],
            [
                'name' => 'Where was the village meeting held?',
                'description' => $passage1,
                'solution' => 'The village meeting was held under the banyan tree.',
                'options' => [
                    ['Under the banyan tree', true],
                    ['Inside a dark cinema hall', false],
                    ['On a wooden boat in a river', false],
                    ['Inside a locked kitchen', false],
                ],
            ],
            [
                'name' => "What did the chief point out about keeping the water in someone else's well?",
                'description' => $passage1,
                'solution' => "He pointed out that the former owner could not store his water in someone else's well—he had to take it out right away or let it go with the well.",
                'options' => [
                    ['He could not keep it there—he had to take it out right away or let it go with the well', true],
                    ['He could lock the well for fifty years without taking it out', false],
                    ['He should pour all the water onto the highway', false],
                    ['He should trade the well for three umbrellas', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: At a village meeting under the _______ tree, the chief spoke clearly.',
                'description' => $passage1,
                'solution' => 'The passage states: "At a village meeting under the banyan tree, the chief pointed out...".',
                'options' => [
                    ['banyan', true],
                    ['coconut', false],
                    ['bamboo', false],
                    ['apple', false],
                ],
            ],
            [
                'name' => 'True or False: Everyone praised the wise decision that solved the dispute fairly.',
                'description' => $passage1,
                'solution' => 'True. The chief’s wise and fair ruling solved the dispute cleanly.',
                'options' => [
                    ['True', true],
                    ['False', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'Who visited the gentle teacher in a small West Bengal village?',
                'description' => $passage2,
                'solution' => 'A young learner named Naren visited the gentle teacher.',
                'options' => [
                    ['A young learner named Naren', true],
                    ['A greedy merchant from a harbour', false],
                    ['A circus juggler', false],
                    ['A farmer looking for lost cows', false],
                ],
            ],
            [
                'name' => 'What qualities did the teacher talk about?',
                'description' => $passage2,
                'solution' => 'The teacher spoke warmly about truth, kindness, and inner peace.',
                'options' => [
                    ['Truth, kindness, and inner peace', true],
                    ['Greed, anger, and loud shouting', false],
                    ['Laziness and forgetting homework', false],
                    ['Collecting expensive gold coins', false],
                ],
            ],
            [
                'name' => 'What comparison did the teacher make about different paths?',
                'description' => $passage2,
                'solution' => 'He explained that different paths of faith can be like rivers that all reach the same wide ocean.',
                'options' => [
                    ['Like rivers that all reach the same wide ocean', true],
                    ['Like locked doors that never open', false],
                    ['Like broken sticks in a dry ditch', false],
                    ['Like cars stuck in heavy traffic', false],
                ],
            ],
            [
                'name' => 'What did Naren later share with people everywhere?',
                'description' => $passage2,
                'solution' => 'Naren later shared courage and wisdom with people everywhere.',
                'options' => [
                    ['Courage and wisdom', true],
                    ['Paper planes and marbles', false],
                    ['Secret riddles about shoes', false],
                    ['Fear and sadness', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: What kind of life did the teacher lead according to the passage?',
                'description' => $passage2,
                'solution' => 'The gentle teacher led a simple, kind, and loving life.',
                'options' => [
                    ['A simple, kind, and loving life', true],
                    ['A life full of harsh anger', false],
                    ['A life hidden in a cave with no friends', false],
                    ['A noisy life chasing gold coins', false],
                ],
            ],
            [
                'name' => "True or False: The teacher's lessons only mattered for one single afternoon and were forgotten right away.",
                'description' => $passage2,
                'solution' => 'False. Naren learned deeply and later shared courage and wisdom everywhere.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section B — Prepositions (Q13-Q20)
            [
                'name' => 'Fill in the blank (in / at / by / after / before / under / with / to / for): The grower went _______ the chief to share what happened.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Prepositions (in / at / by / after / before / under / with / to / for)',
                'solution' => '"to" shows movement/direction toward the chief.',
                'options' => [
                    ['to', true],
                    ['under', false],
                    ['after', false],
                    ['for', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: The former owner stood _______ the well, blocking access.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Prepositions',
                'solution' => '"by" (or "at") shows standing right beside the well.',
                'options' => [
                    ['by', true],
                    ['under', false],
                    ['after', false],
                    ['for', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Neighbours tried to reason _______ the stubborn man.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Prepositions',
                'solution' => 'We say "reason with" someone when trying to persuade them.',
                'options' => [
                    ['with', true],
                    ['under', false],
                    ['after', false],
                    ['at', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: The ruling came _______ careful thought about both claims.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Prepositions',
                'solution' => '"after" shows that the ruling followed careful thought.',
                'options' => [
                    ['after', true],
                    ['under', false],
                    ['at', false],
                    ['to', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: A farmer lived _______ a peaceful village.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Prepositions',
                'solution' => '"in" is used for living inside a village.',
                'options' => [
                    ['in', true],
                    ['under', false],
                    ['to', false],
                    ['after', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Elders heard both sides _______ giving their decision.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Prepositions',
                'solution' => '"before" shows hearing both sides prior to giving the decision.',
                'options' => [
                    ['before', true],
                    ['under', false],
                    ['at', false],
                    ['with', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: People gathered _______ the shady banyan tree.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Prepositions',
                'solution' => '"under" shows gathering beneath the shade of the banyan tree.',
                'options' => [
                    ['under', true],
                    ['after', false],
                    ['for', false],
                    ['to', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: The man had to pay a fine _______ his unfair trick.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Prepositions',
                'solution' => '"for" shows the reason for paying the fine.',
                'options' => [
                    ['for', true],
                    ['under', false],
                    ['in', false],
                    ['to', false],
                ],
            ],

            // Section B — Suffix -less & Vocabulary Matching (Q21-Q28)
            [
                'name' => 'Choose the word with -less meaning having no use:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Suffix -less & Vocabulary',
                'solution' => '"useless" means having no use.',
                'options' => [
                    ['useless', true],
                    ['useful', false],
                    ['using', false],
                    ['reused', false],
                ],
            ],
            [
                'name' => 'Choose the word with -less meaning not careful:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Suffix -less',
                'solution' => '"careless" means not taking care.',
                'options' => [
                    ['careless', true],
                    ['careful', false],
                    ['caring', false],
                    ['uncare', false],
                ],
            ],
            [
                'name' => 'Choose the word with -less meaning without hope:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Suffix -less',
                'solution' => '"hopeless" means without hope.',
                'options' => [
                    ['hopeless', true],
                    ['hopeful', false],
                    ['hoping', false],
                    ['unhope', false],
                ],
            ],
            [
                'name' => 'Choose the word with -less meaning without fear:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Suffix -less',
                'solution' => '"fearless" means without fear.',
                'options' => [
                    ['fearless', true],
                    ['fearful', false],
                    ['fearing', false],
                    ['afraid', false],
                ],
            ],
            [
                'name' => 'Choose the word with -less meaning having no colour:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Suffix -less',
                'solution' => '"colourless" means having no colour.',
                'options' => [
                    ['colourless', true],
                    ['colourful', false],
                    ['coloured', false],
                    ['recolour', false],
                ],
            ],
            [
                'name' => 'Match "prospered" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary Matching',
                'solution' => '"prospered" means grew wealthy or successful.',
                'options' => [
                    ['Grew wealthy or successful', true],
                    ['Fell asleep', false],
                    ['Lost everything', false],
                    ['Walked slowly', false],
                ],
            ],
            [
                'name' => 'Match "worried" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary Matching',
                'solution' => '"worried" means anxious or upset about something.',
                'options' => [
                    ['Anxious or upset', true],
                    ['Very loud', false],
                    ['Joyful and calm', false],
                    ['Fast and strong', false],
                ],
            ],
            [
                'name' => 'Match "adamant" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary Matching',
                'solution' => '"adamant" means refusing to budge or change one\'s mind.',
                'options' => [
                    ["Refusing to budge or change one's mind", true],
                    ['Made of wool', false],
                    ['Soft and gentle', false],
                    ['Happy to agree immediately', false],
                ],
            ],

            // Section B — More Prepositions, Word Meanings & Facts (Q29-Q36)
            [
                'name' => 'Fill in the blank: The chief listened attentively _______ both speakers.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Prepositions & Word Meanings',
                'solution' => 'We say "listened to" both speakers.',
                'options' => [
                    ['to', true],
                    ['under', false],
                    ['after', false],
                    ['between', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: The council met again _______ a later time.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Prepositions',
                'solution' => 'We say "at a later time".',
                'options' => [
                    ['at', true],
                    ['under', false],
                    ['with', false],
                    ['between', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: The farmer bought the well _______ getting a second field.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Prepositions',
                'solution' => '"after" connects the two purchases in clear sequence.',
                'options' => [
                    ['after', true],
                    ['under', false],
                    ['with', false],
                    ['to', false],
                ],
            ],
            [
                'name' => 'Match "cunning" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Word Meanings',
                'solution' => '"cunning" means clever in a tricky or deceitful way.',
                'options' => [
                    ['Clever in a tricky way', true],
                    ['Slow like a snail', false],
                    ['Honest and open', false],
                    ['Tall and leafy', false],
                ],
            ],
            [
                'name' => 'Match "judgment" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Word Meanings',
                'solution' => '"judgment" is a decision made by a group or judge after listening carefully.',
                'options' => [
                    ['A decision made by a group or judge', true],
                    ['A sweet mango', false],
                    ['A wooden well bucket', false],
                    ['A rainy afternoon', false],
                ],
            ],
            [
                'name' => 'In the neem tree reading, what does "disappear" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Word Meanings',
                'solution' => '"disappear" means vanish from sight.',
                'options' => [
                    ['Vanish from sight', true],
                    ['Appear brightly', false],
                    ['Grow very tall', false],
                    ['Make loud noise', false],
                ],
            ],
            [
                'name' => 'In the neem tree reading, what does "twig" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Word Meanings',
                'solution' => 'A "twig" is a small thin branch or shoot.',
                'options' => [
                    ['A small thin branch or shoot', true],
                    ['A big iron wheel', false],
                    ['A deep stone well', false],
                    ['A woollen blanket', false],
                ],
            ],
            [
                'name' => "What is special about India's national tree (the banyan tree)?",
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Nature Facts',
                'solution' => 'The banyan tree can live for over 200 years and spread wide with prop/aerial roots.',
                'options' => [
                    ['It can live for over 200 years and spread wide with aerial roots', true],
                    ['It grows only in snow', false],
                    ['It has zero leaves or shade', false],
                    ['It floats underwater like seaweed', false],
                ],
            ],

            // Section B — Event Order & Wise Teachers (Q37-Q42)
            [
                'name' => 'Put these three events in order (1st, 2nd, 3rd): (A) Sam walked along a narrow path hearing birds. (B) Sam decided to go for a walk. (C) Sam continued his walk feeling refreshed.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Event Order & Wise Teachers',
                'solution' => 'First Sam decided to go for a walk (B), then walked along the narrow path hearing birds (A), and finally continued feeling refreshed (C).',
                'options' => [
                    ['1st: (B), 2nd: (A), 3rd: (C)', true],
                    ['1st: (A), 2nd: (B), 3rd: (C)', false],
                    ['1st: (C), 2nd: (A), 3rd: (B)', false],
                    ['1st: (B), 2nd: (C), 3rd: (A)', false],
                ],
            ],
            [
                'name' => 'Where was Sri Ramakrishna Paramahamsa from?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Wise Teachers',
                'solution' => 'Sri Ramakrishna Paramahamsa was from a small village in West Bengal.',
                'options' => [
                    ['A small village in West Bengal', true],
                    ['A desert in Africa', false],
                    ['An island in the Arctic', false],
                    ['A mountain cave in Europe', false],
                ],
            ],
            [
                'name' => 'Which famous figure grew up from the curious boy named Naren?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Wise Teachers',
                'solution' => 'The curious boy named Naren grew up to become Swami Vivekananda.',
                'options' => [
                    ['Swami Vivekananda', true],
                    ['Rabindranath Tagore', false],
                    ['Birbal', false],
                    ['Tenali Raman', false],
                ],
            ],
            [
                'name' => 'What did Sri Ramakrishna teach Naren about?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Wise Teachers',
                'solution' => 'He taught Naren about truth, courage, kindness, and inner peace.',
                'options' => [
                    ['Courage, kindness, and inner peace', true],
                    ['Building tall castles', false],
                    ['Playing tricks on neighbours', false],
                    ['Collecting silver spoons', false],
                ],
            ],
            [
                'name' => 'What does "apologise" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary',
                'solution' => '"apologise" means to express regret and say sorry for a mistake or wrong.',
                'options' => [
                    ['Express regret and say sorry', true],
                    ['Run away singing', false],
                    ['Shout angrily', false],
                    ['Lock a wooden gate', false],
                ],
            ],
            [
                'name' => 'What does "wisdom" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary',
                'solution' => '"wisdom" means wise understanding, knowledge, and sound judgment.',
                'options' => [
                    ['Wise understanding and sound judgment', true],
                    ['Forgetting everything', false],
                    ['Breaking rules in games', false],
                    ['Throwing stones in ponds', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'Letter About the Panchayat Ruling: Which short letter best tells a friend about what happened at the well and why the Panchayat decision felt fair?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Questions 43–50)',
                'solution' => 'It clearly narrates the well dispute and explains why the Panchayat ruling was smart and fair.',
                'options' => [
                    ['Dear Friend, when my neighbour blocked the well I bought, our Panchayat met under the banyan tree. The chief ruled he must remove his water at once or leave it with the well. That decision felt fair because it protected honesty.', true],
                    ['Well chief banyan water.', false],
                    ['Dear Friend, I sold my well for two broken pencils.', false],
                    ['The Panchayat decided to fill the well with sand.', false],
                ],
            ],
            [
                'name' => 'Solving a Sharing Dispute Fairly: Which three-sentence response explains how you would treat two friends fairly when both want to use a single shared item?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Solving a Sharing Dispute Fairly',
                'solution' => 'It offers a calm, fair plan (taking turns, setting a timer, or using it together).',
                'options' => [
                    ['If two friends both wanted one shared board game, I would listen calmly to both of them first. Next, we could set equal turns or play together as one friendly team. Treating both equally avoids quarrels and keeps our friendship strong.', true],
                    ['I would hide the shared item so nobody gets to play.', false],
                    ['Friend game turn team.', false],
                    ['Give it only to the loudest person.', false],
                ],
            ],
            [
                'name' => 'Speaking Lines from the Story: Which two-sentence response identifies who said "He is not letting me take the water" and why the farmer felt relieved afterwards?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Speaking Lines from the Story',
                'solution' => 'It identifies the farmer as the speaker and explains his relief after the Panchayat’s fair decision.',
                'options' => [
                    ['The honest farmer said, "He is not letting me take the water" while explaining his trouble to the Panchayat. Afterwards, he felt relieved because the fair ruling gave him free access to water his crops.', true],
                    ['The cunning neighbour said it and ran away.', false],
                    ['Farmer water crop relief.', false],
                    ['Nobody spoke to the Panchayat at all.', false],
                ],
            ],
            [
                'name' => 'Sentences with -less Words: Which pair of sentences correctly uses any two words from "priceless", "useless", "careless", "hopeless", or "fearless"?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Sentences with -less Words',
                'solution' => 'Both sentences use "-less" words ("priceless" and "useless") accurately in clear contexts.',
                'options' => [
                    ['1. Clean water and green trees are priceless gifts of nature. 2. A torn umbrella with broken ribs is useless in heavy rain.', true],
                    ['1. Priceless is a fruit. 2. Useless ate breakfast.', false],
                    ['1. Careless hopeless tree. 2. Fearless chair.', false],
                    ['1. The useless apple sang. 2. Priceless spoon.', false],
                ],
            ],
            [
                'name' => 'Next Scene in the Village Yard: Which three-sentence response best describes what happens next in the village yard scene?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Next Scene in the Village Yard',
                'solution' => 'It continues the village yard scene naturally with warmth, cooperation, and everyday chores.',
                'options' => [
                    ['Soon, the grandmother called everyone into the shade of the veranda for cool lemonade. The children put away their spinning tops and helped fold the dry clothes neatly. Everyone enjoyed the peaceful evening together in the tidy courtyard.', true],
                    ['Lemonade top cloth yard.', false],
                    ['A dragon flew in and melted all the clothes.', false],
                    ['Village yards never have shade or families.', false],
                ],
            ],
            [
                'name' => 'Spot-the-Difference Notes: Which two-sentence response describes small visual details you check when comparing two pictures side by side?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Spot-the-Difference Notes',
                'solution' => 'It names concrete visual details (colours, missing objects, positions, or counts) checked carefully.',
                'options' => [
                    ['When comparing two pictures side by side, I check small visual details like changed colours, missing objects, and shifted positions. Counting items in the background and foreground also helps me spot every difference quickly.', true],
                    ['I shut the book immediately without looking at either picture.', false],
                    ['Colour object position count.', false],
                    ['Pictures never have small details to compare.', false],
                ],
            ],
            [
                'name' => 'Inspiring Lessons from a Teacher: Which three-sentence response writes about a lesson on kindness, courage, or peace that stays with learners?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Inspiring Lessons from a Teacher',
                'solution' => 'It highlights a lasting lesson on kindness, courage, and respect for all paths.',
                'options' => [
                    ['A gentle teacher once taught that true courage comes from speaking the truth and helping people in need. Kind words and calm actions bring peace even during disagreements. Such timeless lessons stay in learners’ hearts for life.', true],
                    ['Courage truth peace heart.', false],
                    ['Teachers tell students to ignore anyone who needs help.', false],
                    ['Kindness is only useful on Sundays.', false],
                ],
            ],
            [
                'name' => 'Everyday Uses of Neem & Banyan Trees: Which three-sentence response shares what you know about neem or banyan trees in everyday life?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Everyday Uses of Trees',
                'solution' => 'It shares accurate everyday uses and cultural/ecological value of neem and banyan trees.',
                'options' => [
                    ['Neem twigs are used for cleaning teeth, while dried neem leaves protect stored grains and winter clothes from insects. Banyan trees provide wide cool shade for village meetings and safe homes for birds. Both trees are treasures of everyday life.', true],
                    ['Neem banyan twig bird.', false],
                    ['Neem leaves are used to build iron bridges.', false],
                    ['Banyan trees never give shade to anyone.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'The Decision of the Panchayat, Assessment-1',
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
