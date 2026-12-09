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

class Class5Chapter7GilliDandaAssessment1Seeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("Gilli Danda, Assessment-1") under CBSE/NCERT -> Class 5 -> English -> Chapter 7: Gilli Danda.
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
                'name' => 'Chapter 7: Gilli Danda',
                'subject_id' => $subject->id,
                'standard_id' => $standard->id,
            ],
            ['syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (Questions 1–6)\n"
            .'In the breezy afternoon, a group of friends gathered near the park lawn with a long stick and a small wooden peg. '
            .'After tapping the peg up, a player swung the stick cleanly to send it soaring across the open space while teammates watched closely. '
            .'Cheering loudly with every good hit, they played with energy and fairness.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'While making a practice peg and stick from scrap wood, Meera chose a firm stick for striking and a short piece of wood for the peg. '
            .'She smoothed rough edges using a stone and tapered both tips of the peg so it balanced well. '
            .'Then she tested both pieces carefully before starting her turn.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'Where did the group of friends gather in the breezy afternoon?',
                'description' => $passage1,
                'solution' => 'The group of friends gathered near the park lawn.',
                'options' => [
                    ['Near the park lawn', true],
                    ['Inside a quiet library', false],
                    ['In a dark kitchen', false],
                    ['On a busy highway bridge', false],
                ],
            ],
            [
                'name' => 'What did a player do after tapping the peg up?',
                'description' => $passage1,
                'solution' => 'After tapping the peg up, a player swung the stick cleanly to send it soaring across the open space.',
                'options' => [
                    ['Swung the stick cleanly to send it soaring across the open space', true],
                    ['Put the peg inside a schoolbag and walked home', false],
                    ['Buried the peg under a stone wall', false],
                    ['Dropped the stick into a deep pond', false],
                ],
            ],
            [
                'name' => 'What did teammates do while the peg soared across the open space?',
                'description' => $passage1,
                'solution' => 'Teammates watched closely while the peg soared across the open space.',
                'options' => [
                    ['They watched closely', true],
                    ['They closed their eyes and slept', false],
                    ['They ran inside the house immediately', false],
                    ['They painted the park gate blue', false],
                ],
            ],
            [
                'name' => 'How did the players play together?',
                'description' => $passage1,
                'solution' => 'Cheering loudly with every good hit, they played with energy and fairness.',
                'options' => [
                    ['With energy and fairness', true],
                    ['With anger and selfishness', false],
                    ['In complete silence without moving', false],
                    ['By breaking rules on purpose', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Cheering loudly with every good hit, they played with energy and _______.',
                'description' => $passage1,
                'solution' => 'The passage states: "they played with energy and fairness."',
                'options' => [
                    ['fairness', true],
                    ['laziness', false],
                    ['sadness', false],
                    ['sleepiness', false],
                ],
            ],
            [
                'name' => 'True or False: Nobody watched the peg when it flew into the air.',
                'description' => $passage1,
                'solution' => 'False. Teammates watched closely while it soared across the open space.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'What did Meera choose for striking?',
                'description' => $passage2,
                'solution' => 'Meera chose a firm stick for striking.',
                'options' => [
                    ['A firm stick', true],
                    ['A glass bottle', false],
                    ['A soft pillow', false],
                    ['A plastic ruler', false],
                ],
            ],
            [
                'name' => 'How did Meera make the rough edges smoother?',
                'description' => $passage2,
                'solution' => 'She smoothed rough edges using a stone.',
                'options' => [
                    ['Using a stone', true],
                    ['Using cold water', false],
                    ['Using a paintbrush', false],
                    ['Using a paper towel', false],
                ],
            ],
            [
                'name' => 'Why did Meera taper both tips of the peg?',
                'description' => $passage2,
                'solution' => 'She tapered both tips of the peg so it balanced well.',
                'options' => [
                    ['So it balanced well', true],
                    ['So it would sink in mud', false],
                    ['So it looked like a spoon', false],
                    ['So it could not be lifted', false],
                ],
            ],
            [
                'name' => 'What did Meera do before starting her turn?',
                'description' => $passage2,
                'solution' => 'She tested both pieces carefully before starting her turn.',
                'options' => [
                    ['She tested both pieces carefully', true],
                    ['She threw the pieces into a bush', false],
                    ['She went to sleep under a tree', false],
                    ['She washed the grass with soap', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: What is needed to shape and smooth the wooden pieces safely?',
                'description' => $passage2,
                'solution' => 'Care, patience, and a stone for smoothing are needed to shape the wooden pieces safely.',
                'options' => [
                    ['Care, patience, and a stone for smoothing', true],
                    ['Glass bottles thrown in the air', false],
                    ['Sleeping under a blanket', false],
                    ['Running indoors with scissors', false],
                ],
            ],
            [
                'name' => 'True or False: Meera never tested the peg and stick before playing.',
                'description' => $passage2,
                'solution' => 'False. She tested both pieces carefully before starting her turn.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section B — Prefixes (un- and re-) (Q13-Q20)
            [
                'name' => 'Add un- or re- to "kind" (meaning not kind):',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Prefixes (un- meaning "not" and re- meaning "again")',
                'solution' => 'Adding "un-" to "kind" gives "unkind" (not kind).',
                'options' => [
                    ['unkind', true],
                    ['rekind', false],
                    ['diskind', false],
                    ['inkind', false],
                ],
            ],
            [
                'name' => 'Add un- or re- to "read" (meaning read again):',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Prefixes (un- / re-)',
                'solution' => 'Adding "re-" to "read" gives "reread" (read again).',
                'options' => [
                    ['reread', true],
                    ['unread', false],
                    ['disread', false],
                    ['misread', false],
                ],
            ],
            [
                'name' => 'Add un- or re- to "sure" (meaning not sure):',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Prefixes (un- / re-)',
                'solution' => 'Adding "un-" to "sure" gives "unsure" (not sure).',
                'options' => [
                    ['unsure', true],
                    ['resure', false],
                    ['insure', false],
                    ['dissure', false],
                ],
            ],
            [
                'name' => 'Add un- or re- to "build" (meaning build again):',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Prefixes (un- / re-)',
                'solution' => 'Adding "re-" to "build" gives "rebuild" (build again).',
                'options' => [
                    ['rebuild', true],
                    ['unbuild', false],
                    ['disbuild', false],
                    ['misbuild', false],
                ],
            ],
            [
                'name' => 'Add un- or re- to "fair" (meaning not fair):',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Prefixes (un- / re-)',
                'solution' => 'Adding "un-" to "fair" gives "unfair" (not fair).',
                'options' => [
                    ['unfair', true],
                    ['refair', false],
                    ['infair', false],
                    ['disfair', false],
                ],
            ],
            [
                'name' => 'Add un- or re- to "pack" (meaning pack again):',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Prefixes (un- / re-)',
                'solution' => 'Adding "re-" to "pack" gives "repack" (pack again).',
                'options' => [
                    ['repack', true],
                    ['unpack', false],
                    ['dispack', false],
                    ['impack', false],
                ],
            ],
            [
                'name' => 'Add un- or re- to "tidy" (meaning not tidy):',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Prefixes (un- / re-)',
                'solution' => 'Adding "un-" to "tidy" gives "untidy" (not tidy).',
                'options' => [
                    ['untidy', true],
                    ['retidy', false],
                    ['intidy', false],
                    ['distidy', false],
                ],
            ],
            [
                'name' => 'Add un- or re- to "open" (meaning open again):',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Prefixes (un- / re-)',
                'solution' => 'Adding "re-" to "open" gives "reopen" (open again).',
                'options' => [
                    ['reopen', true],
                    ['unopen', false],
                    ['disopen', false],
                    ['misopen', false],
                ],
            ],

            // Section B — Concrete vs. Abstract Nouns & Possessive Pronouns (Q21-Q28)
            [
                'name' => 'Is "fear" an abstract noun or a concrete noun?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Concrete vs. Abstract Nouns',
                'solution' => '"fear" is a feeling/emotion that cannot be touched, so it is an abstract noun.',
                'options' => [
                    ['Abstract noun', true],
                    ['Concrete noun', false],
                ],
            ],
            [
                'name' => 'Is "chessboard" a concrete noun or an abstract noun?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Concrete vs. Abstract Nouns',
                'solution' => 'A "chessboard" is a physical object you can see and touch, so it is a concrete noun.',
                'options' => [
                    ['Concrete noun', true],
                    ['Abstract noun', false],
                ],
            ],
            [
                'name' => 'Is "truth" an abstract noun or a concrete noun?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Concrete vs. Abstract Nouns',
                'solution' => '"truth" is an idea or quality that cannot be physically touched, so it is an abstract noun.',
                'options' => [
                    ['Abstract noun', true],
                    ['Concrete noun', false],
                ],
            ],
            [
                'name' => 'Is "spoon" a concrete noun or an abstract noun?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Concrete vs. Abstract Nouns',
                'solution' => 'A "spoon" is a physical kitchen item you can see and hold, so it is a concrete noun.',
                'options' => [
                    ['Concrete noun', true],
                    ['Abstract noun', false],
                ],
            ],
            [
                'name' => 'Fill in the possessive pronoun (mine / yours / his / hers / ours / theirs): We have a cow with brown eyes. The cow is _______.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Possessive Pronouns',
                'solution' => 'Something belonging to "us" (we) is "ours".',
                'options' => [
                    ['ours', true],
                    ['theirs', false],
                    ['yours', false],
                    ['mine', false],
                ],
            ],
            [
                'name' => 'Fill in the possessive pronoun: Those belong to you. The things are _______.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Possessive Pronouns',
                'solution' => 'Something belonging to "you" is "yours".',
                'options' => [
                    ['yours', true],
                    ['mine', false],
                    ['his', false],
                    ['theirs', false],
                ],
            ],
            [
                'name' => 'Fill in the possessive pronoun: This notebook belongs to me. It is _______.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Possessive Pronouns',
                'solution' => 'Something belonging to "me" is "mine".',
                'options' => [
                    ['mine', true],
                    ['yours', false],
                    ['hers', false],
                    ['ours', false],
                ],
            ],
            [
                'name' => 'Fill in the possessive pronoun: That bat belongs to Rohan. It is _______.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Possessive Pronouns',
                'solution' => 'Something belonging to Rohan (he) is "his".',
                'options' => [
                    ['his', true],
                    ['hers', false],
                    ['mine', false],
                    ['theirs', false],
                ],
            ],

            // Section B — Question Rearrangement (Q29-Q32)
            [
                'name' => 'Rearrange as a question (add capital letter and ?): the many are how birds on tree',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Question Rearrangement',
                'solution' => 'The correct question is: "How many birds are on the tree?"',
                'options' => [
                    ['How many birds are on the tree?', true],
                    ['Many how birds are on the tree?', false],
                    ['Are how many birds on the tree?', false],
                    ['On the tree how many are birds?', false],
                ],
            ],
            [
                'name' => 'Rearrange as a question (add capital letter and ?): you my when return will book',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Question Rearrangement',
                'solution' => 'The correct question is: "When will you return my book?"',
                'options' => [
                    ['When will you return my book?', true],
                    ['Will when you return my book?', false],
                    ['You when will return my book?', false],
                    ['When my book will return you?', false],
                ],
            ],
            [
                'name' => 'Rearrange as a question (add capital letter and ?): a can fly kite you',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Question Rearrangement',
                'solution' => 'The correct question is: "Can you fly a kite?"',
                'options' => [
                    ['Can you fly a kite?', true],
                    ['You can fly a kite?', false],
                    ['Fly can you a kite?', false],
                    ['A kite can fly you?', false],
                ],
            ],
            [
                'name' => 'Rearrange as a question (add capital letter and ?): is name your what',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Question Rearrangement',
                'solution' => 'The correct question is: "What is your name?"',
                'options' => [
                    ['What is your name?', true],
                    ['Is what your name?', false],
                    ['Your name what is?', false],
                    ['What your name is?', false],
                ],
            ],

            // Section B — Vocabulary, Double Letters & Word Meanings (Q33-Q42)
            [
                'name' => 'Choose the meaning of "quit":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary, Double Letters & Word Meanings',
                'solution' => '"quit" means to stop doing something or give up.',
                'options' => [
                    ['Stop or give up', true],
                    ['Run very fast', false],
                    ['Laugh loudly', false],
                    ['Climb a tree', false],
                ],
            ],
            [
                'name' => 'Choose the meaning of "golden":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary',
                'solution' => '"golden" means shining bright like gold.',
                'options' => [
                    ['Shining bright like gold', true],
                    ['Cold and dark', false],
                    ['Broken and muddy', false],
                    ['Quiet and small', false],
                ],
            ],
            [
                'name' => 'What is the English name for Gilli Danda given in the chapter?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Chapter Vocabulary',
                'solution' => 'The English name for Gilli Danda given in the chapter is "tip-cat".',
                'options' => [
                    ['tip-cat', true],
                    ['chess', false],
                    ['badminton', false],
                    ['ludo', false],
                ],
            ],
            [
                'name' => 'Choose a word with double "pp" (e.g., happy, apple, slipper):',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Double Letters',
                'solution' => '"apple" contains double "pp".',
                'options' => [
                    ['apple', true],
                    ['apron', false],
                    ['paper', false],
                    ['grape', false],
                ],
            ],
            [
                'name' => 'Choose a word with double "ll" (e.g., gilli, hill, bell):',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Double Letters',
                'solution' => '"hill" contains double "ll".',
                'options' => [
                    ['hill', true],
                    ['hole', false],
                    ['held', false],
                    ['halo', false],
                ],
            ],
            [
                'name' => 'Choose a word with double "ss" (e.g., grass, class, miss):',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Double Letters',
                'solution' => '"grass" contains double "ss".',
                'options' => [
                    ['grass', true],
                    ['grain', false],
                    ['grapes', false],
                    ['green', false],
                ],
            ],
            [
                'name' => 'Which word is different in meaning from "excitement"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Word Meanings',
                'solution' => '"boredom" is opposite/different from "excitement" (interest, enjoyment).',
                'options' => [
                    ['boredom', true],
                    ['interest', false],
                    ['enjoyment', false],
                    ['thrill', false],
                ],
            ],
            [
                'name' => 'Which word is different in meaning from "nervously"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Word Meanings',
                'solution' => '"confidently" means calmly and without fear, opposite to "nervously".',
                'options' => [
                    ['confidently', true],
                    ['anxiously', false],
                    ['timidly', false],
                    ['fearfully', false],
                ],
            ],
            [
                'name' => 'Which word is different in meaning from "vibrant"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Word Meanings',
                'solution' => '"dull" means lacking brightness, opposite to "vibrant" (bright/shiny).',
                'options' => [
                    ['dull', true],
                    ['bright', false],
                    ['shiny', false],
                    ['lively', false],
                ],
            ],
            [
                'name' => 'Which word is different in meaning from "always"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Word Meanings',
                'solution' => '"never" means at no time, opposite to "always".',
                'options' => [
                    ['never', true],
                    ['often', false],
                    ['sometimes', false],
                    ['regularly', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'Flying Like a Gilli: Which short paragraph best describes what you would see from high up in the sky if you were a flying gilli?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Questions 43–50)',
                'solution' => 'It uses 3–4 clear, imaginative sentences describing high aerial views of trees, fields, and cheering friends.',
                'options' => [
                    ['Flying high like a wooden gilli, I would see the entire school playground spread out like a green mat below. Tiny houses, winding roads, and colourful kites would look so small from the clouds. A cool breeze would carry me smoothly back toward the grass.', true],
                    ['Gilli cloud kite wind.', false],
                    ['I would see only darkness inside a locked shoebox.', false],
                    ['Gilli pieces grow roots underground like carrots.', false],
                ],
            ],
            [
                'name' => 'Outdoor Play & Health: Which response names five outdoor games you enjoy and writes one sentence on why playing outside is good for us?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Outdoor Play & Health',
                'solution' => 'It names five outdoor games and explains the physical and social benefits of outdoor play.',
                'options' => [
                    ['Five outdoor games I enjoy are Gilli Danda, cricket, football, kabaddi, and hide-and-seek. Playing outside is good for us because sunshine, fresh air, and active movement keep our muscles strong and our minds fresh.', true],
                    ['Ludo, carrom, and chess are five outdoor games.', false],
                    ['Cricket air muscle game.', false],
                    ['Playing outdoors makes children weak and tired.', false],
                ],
            ],
            [
                'name' => 'Explaining a Team Game: Which response describes a group game, its setting (indoor/outdoor), players, and rules or safety care?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Explaining a Team Game',
                'solution' => 'It clearly states the game, setting, player count, and an important rule/safety guideline.',
                'options' => [
                    ['Kho-Kho is an energetic outdoor group game played between two teams of twelve players, with nine on the field. One team chases while the other dodges quickly around seated teammates. Safety care: always play on flat ground wearing proper shoes.', true],
                    ['Kho-kho shoe team twelve.', false],
                    ['Game: Unknown. Setting: Nowhere. Safety: None.', false],
                    ['Run blindly indoors near sharp glass tables.', false],
                ],
            ],
            [
                'name' => 'Sentences with Dictionary Words: Which pair of sentences correctly uses any two words from "quit", "gather", "swing", "underneath", or "golden"?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Dictionary Words',
                'solution' => 'Both sentences use "swing" and "golden" accurately in meaningful contexts.',
                'options' => [
                    ['1. Wait for your turn and swing the bat carefully. 2. The golden rays of the setting sun lit up the playground.', true],
                    ['1. Swing golden quit. 2. Underneath gather.', false],
                    ['1. I drank a golden swing for breakfast. 2. Quit is a tree.', false],
                    ['1. Gather is yellow. 2. Swing slept.', false],
                ],
            ],
            [
                'name' => 'Abstract Nouns in Action: Which pair of sentences correctly uses abstract nouns (such as peace, patience, pride, or hope)?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Abstract Nouns',
                'solution' => 'Both sentences use abstract nouns ("patience" and "pride") naturally and accurately.',
                'options' => [
                    ['1. Shaping smooth wooden toys takes care and patience. 2. Our team smiled with pride after playing fairly.', true],
                    ['1. I put patience inside my pocket. 2. Pride is made of rubber.', false],
                    ['1. Peace hope cup. 2. Patience pride spoon.', false],
                    ['1. Wooden sticks and stones are abstract nouns.', false],
                ],
            ],
            [
                'name' => 'Possessive Pronouns (hers / theirs): Which pair of sentences uses "hers" in one sentence and "theirs" in the other correctly?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Possessive Pronouns',
                'solution' => 'Both "hers" and "theirs" replace nouns accurately to show ownership without an apostrophe.',
                'options' => [
                    ['1. The red badminton racket on the bench is hers. 2. That neat garden beside the park is theirs.', true],
                    ['1. This is hers racket. 2. That is theirs garden.', false],
                    ['1. Hers red bench. 2. Theirs park neat.', false],
                    ["1. The racket is her's. 2. The garden is their's.", false],
                ],
            ],
            [
                'name' => 'Letter-Wheel Challenge: Using the letters T, A, C, H, E, R (following the wheel rule), which list gives four valid English words of three or more letters?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Letter-Wheel Challenge',
                'solution' => 'TEA, EAR, HEAR, and CARE (or CHAT, RATE, HEAT, TEAR) are all valid English words formed from T, A, C, H, E, R.',
                'options' => [
                    ['TEA, EAR, HEAR, CARE', true],
                    ['PEN, BOX, CUP, BAG', false],
                    ['FROG, TREE, SUN, MOON', false],
                    ['ZOO, LION, BEAR, WOLF', false],
                ],
            ],
            [
                'name' => 'Riddle Answer & Reason: What answers "It belongs to you, but your friends use it more than you" in one word with a clear explanation?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Riddle Answer & Reason',
                'solution' => 'The answer is "Name" because others call you by your name more often than you say it yourself.',
                'options' => [
                    ['Name — Even though your name belongs to you, your friends, teachers, and family say it every time they call or greet you.', true],
                    ['Notebook — Because friends eat your notebook.', false],
                    ['Water bottle — Because nobody drinks water.', false],
                    ['Cricket bat — Because bats fly at night.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Gilli Danda, Assessment-1',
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
