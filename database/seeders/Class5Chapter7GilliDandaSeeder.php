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

class Class5Chapter7GilliDandaSeeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("Gilli Danda, Assessment") under CBSE/NCERT -> Class 5 -> English -> Chapter 7: Gilli Danda.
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
            .'Every sunny evening, children gather in the open school yard with a long wooden stick and a short peg to play a lively outdoor game. '
            .'With a steady swing and a crisp tap, the short peg leaps into the air beneath bright skies while friends watch eagerly and cheer. '
            .'Nobody gives up easily, and everyone enjoys running and laughing together until sunset.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'To make a simple peg and stick set from spare wood, Kabir picked a sturdy branch for the long stick and a small twig about three to four inches long for the peg. '
            .'He rubbed both pieces against a rough stone to smooth the wood and shaped the two ends of the peg carefully. '
            .'Before playing, he checked that both pieces felt firm and safe in his hand.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'Where do the children gather every sunny evening?',
                'description' => $passage1,
                'solution' => 'The children gather in the open school yard every sunny evening.',
                'options' => [
                    ['In the open school yard', true],
                    ['Inside a dark cinema hall', false],
                    ['In a tiny kitchen', false],
                    ['On a train platform', false],
                ],
            ],
            [
                'name' => 'What two wooden pieces do they bring to play the game?',
                'description' => $passage1,
                'solution' => 'They bring a long wooden stick and a short peg.',
                'options' => [
                    ['A long wooden stick and a short peg', true],
                    ['A wooden chair and a dining table', false],
                    ['Two cricket bats and a helmet', false],
                    ['A wooden spoon and a rolling pin', false],
                ],
            ],
            [
                'name' => 'What happens to the short peg after a steady swing and tap?',
                'description' => $passage1,
                'solution' => 'With a steady swing and a crisp tap, the short peg leaps into the air beneath bright skies.',
                'options' => [
                    ['It leaps into the air beneath bright skies', true],
                    ['It sinks deep into a muddy pond', false],
                    ['It breaks into tiny sawdust pieces', false],
                    ['It rolls quietly under a bed', false],
                ],
            ],
            [
                'name' => 'How do the children spend their time until sunset?',
                'description' => $passage1,
                'solution' => 'Everyone enjoys running and laughing together until sunset.',
                'options' => [
                    ['Running and laughing together', true],
                    ['Sitting silently in a locked room', false],
                    ['Sleeping on wooden benches', false],
                    ['Arguing and going home early', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: With a steady swing and a crisp tap, the short peg leaps into the air beneath bright _______.',
                'description' => $passage1,
                'solution' => 'The passage states: "the short peg leaps into the air beneath bright skies".',
                'options' => [
                    ['skies', true],
                    ['roofs', false],
                    ['tables', false],
                    ['lamps', false],
                ],
            ],
            [
                'name' => 'True or False: The children quit playing as soon as the game begins.',
                'description' => $passage1,
                'solution' => 'False. Nobody gives up easily, and everyone enjoys playing together until sunset.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'What did Kabir pick for the long stick?',
                'description' => $passage2,
                'solution' => 'Kabir picked a sturdy branch for the long stick.',
                'options' => [
                    ['A sturdy branch', true],
                    ['A thin paper straw', false],
                    ['A hollow iron pipe', false],
                    ['A soft green leaf', false],
                ],
            ],
            [
                'name' => 'About how long was the small twig used for the peg?',
                'description' => $passage2,
                'solution' => 'The small twig was about three to four inches long.',
                'options' => [
                    ['About three to four inches long', true],
                    ['About twenty feet long', false],
                    ['Less than half an inch long', false],
                    ['About ten metres long', false],
                ],
            ],
            [
                'name' => "What did Kabir use to smooth the wood and shape the peg's ends?",
                'description' => $passage2,
                'solution' => 'He rubbed both pieces against a rough stone to smooth the wood and shape the peg’s ends.',
                'options' => [
                    ['A rough stone', true],
                    ['A pair of scissors', false],
                    ['A plastic ruler', false],
                    ['A wet sponge', false],
                ],
            ],
            [
                'name' => 'What did Kabir check before playing?',
                'description' => $passage2,
                'solution' => 'He checked that both pieces felt firm and safe in his hand.',
                'options' => [
                    ['That both pieces felt firm and safe in his hand', true],
                    ['Whether the wood could float on milk', false],
                    ['If his schoolbag was painted blue', false],
                    ['Whether it was midnight outside', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: Why did Kabir rub the wood against a rough stone?',
                'description' => $passage2,
                'solution' => 'He rubbed the wood against a rough stone to smooth the surface and shape the peg.',
                'options' => [
                    ['To smooth the surface and shape the peg', true],
                    ['To turn the wood into liquid milk', false],
                    ['To make the stick invisible', false],
                    ['To break the branch into splinters', false],
                ],
            ],
            [
                'name' => 'True or False: Kabir ignored safety and never checked if the pieces were sturdy.',
                'description' => $passage2,
                'solution' => 'False. Before playing, he checked that both pieces felt firm and safe in his hand.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section B — Prefixes (un- and re-) (Q13-Q20)
            [
                'name' => 'Add un- or re- to "happy" (meaning not happy):',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Prefixes (un- meaning "not" and re- meaning "again")',
                'solution' => 'Adding "un-" to "happy" gives "unhappy" (not happy).',
                'options' => [
                    ['unhappy', true],
                    ['rehappy', false],
                    ['dishappy', false],
                    ['inhappy', false],
                ],
            ],
            [
                'name' => 'Add un- or re- to "draw" (meaning draw again):',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Prefixes (un- / re-)',
                'solution' => 'Adding "re-" to "draw" gives "redraw" (draw again).',
                'options' => [
                    ['redraw', true],
                    ['undraw', false],
                    ['disdraw', false],
                    ['misdraw', false],
                ],
            ],
            [
                'name' => 'Add un- or re- to "common" (meaning not common / rare):',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Prefixes (un- / re-)',
                'solution' => 'Adding "un-" to "common" gives "uncommon" (not common).',
                'options' => [
                    ['uncommon', true],
                    ['recommon', false],
                    ['incommon', false],
                    ['discommon', false],
                ],
            ],
            [
                'name' => 'Add un- or re- to "write" (meaning write again):',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Prefixes (un- / re-)',
                'solution' => 'Adding "re-" to "write" gives "rewrite" (write again).',
                'options' => [
                    ['rewrite', true],
                    ['unwrite', false],
                    ['diswrite', false],
                    ['miswrite', false],
                ],
            ],
            [
                'name' => 'Add un- or re- to "aware" (meaning not aware):',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Prefixes (un- / re-)',
                'solution' => 'Adding "un-" to "aware" gives "unaware" (not aware).',
                'options' => [
                    ['unaware', true],
                    ['reaware', false],
                    ['disaware', false],
                    ['imaware', false],
                ],
            ],
            [
                'name' => 'Add un- or re- to "comfortable" (meaning not comfortable):',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Prefixes (un- / re-)',
                'solution' => 'Adding "un-" to "comfortable" gives "uncomfortable" (not comfortable).',
                'options' => [
                    ['uncomfortable', true],
                    ['recomfortable', false],
                    ['discomfortable', false],
                    ['incomfortable', false],
                ],
            ],
            [
                'name' => 'Add un- or re- to "arrange" (meaning arrange again):',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Prefixes (un- / re-)',
                'solution' => 'Adding "re-" to "arrange" gives "rearrange" (arrange again).',
                'options' => [
                    ['rearrange', true],
                    ['unarrange', false],
                    ['misarrange', false],
                    ['inarrange', false],
                ],
            ],
            [
                'name' => 'Add un- or re- to "think" (meaning think again):',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Prefixes (un- / re-)',
                'solution' => 'Adding "re-" to "think" gives "rethink" (think again).',
                'options' => [
                    ['rethink', true],
                    ['unthink', false],
                    ['disthink', false],
                    ['inthink', false],
                ],
            ],

            // Section B — Concrete vs. Abstract Nouns & Possessive Pronouns (Q21-Q28)
            [
                'name' => 'Is "happiness" a concrete noun (can be seen/touched) or an abstract noun (a feeling)?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Concrete vs. Abstract Nouns',
                'solution' => '"happiness" is a feeling/emotion that cannot be physically touched, so it is an abstract noun.',
                'options' => [
                    ['Abstract noun', true],
                    ['Concrete noun', false],
                ],
            ],
            [
                'name' => 'Is "rose" a concrete noun or an abstract noun?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Concrete vs. Abstract Nouns',
                'solution' => 'A "rose" is a physical flower that can be seen, touched, and smelled, so it is a concrete noun.',
                'options' => [
                    ['Concrete noun', true],
                    ['Abstract noun', false],
                ],
            ],
            [
                'name' => 'Is "anger" a concrete noun or an abstract noun?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Concrete vs. Abstract Nouns',
                'solution' => '"anger" is a feeling/emotion, so it is an abstract noun.',
                'options' => [
                    ['Abstract noun', true],
                    ['Concrete noun', false],
                ],
            ],
            [
                'name' => 'Is "football" a concrete noun or an abstract noun?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Concrete vs. Abstract Nouns',
                'solution' => 'A "football" is a physical object you can see and kick, so it is a concrete noun.',
                'options' => [
                    ['Concrete noun', true],
                    ['Abstract noun', false],
                ],
            ],
            [
                'name' => 'Fill in the possessive pronoun (mine / yours / his / hers / ours / theirs): These crayons belong to me. These are _______.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Possessive Pronouns',
                'solution' => 'Something belonging to "me" is "mine".',
                'options' => [
                    ['mine', true],
                    ['yours', false],
                    ['his', false],
                    ['theirs', false],
                ],
            ],
            [
                'name' => 'Fill in the possessive pronoun: The toy train belongs to Mudit. It is _______.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Possessive Pronouns',
                'solution' => 'Something belonging to a boy (Mudit) is "his".',
                'options' => [
                    ['his', true],
                    ['hers', false],
                    ['mine', false],
                    ['ours', false],
                ],
            ],
            [
                'name' => 'Fill in the possessive pronoun: The house belongs to my cousins. The house is _______.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Possessive Pronouns',
                'solution' => 'Something belonging to "my cousins" (they) is "theirs".',
                'options' => [
                    ['theirs', true],
                    ['ours', false],
                    ['mine', false],
                    ['hers', false],
                ],
            ],
            [
                'name' => 'Fill in the possessive pronoun: The bowls belong to her. They are _______.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Possessive Pronouns',
                'solution' => 'Something belonging to "her" is "hers".',
                'options' => [
                    ['hers', true],
                    ['his', false],
                    ['yours', false],
                    ['mine', false],
                ],
            ],

            // Section B — Question Rearrangement (Q29-Q32)
            [
                'name' => 'Rearrange as a question (add capital letter and ?): are cows where the',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Question Rearrangement',
                'solution' => 'The correct question is: "Where are the cows?"',
                'options' => [
                    ['Where are the cows?', true],
                    ['Are where the cows?', false],
                    ['The cows where are?', false],
                    ['Where the cows are?', false],
                ],
            ],
            [
                'name' => 'Rearrange as a question (add capital letter and ?): is your house which',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Question Rearrangement',
                'solution' => 'The correct question is: "Which is your house?"',
                'options' => [
                    ['Which is your house?', true],
                    ['Is which your house?', false],
                    ['Your house which is?', false],
                    ['Which your house is?', false],
                ],
            ],
            [
                'name' => 'Rearrange as a question (add capital letter and ?): it time is what',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Question Rearrangement',
                'solution' => 'The correct question is: "What time is it?"',
                'options' => [
                    ['What time is it?', true],
                    ['Is what it time?', false],
                    ['Time what is it?', false],
                    ['What is time it?', false],
                ],
            ],
            [
                'name' => 'Rearrange as a question (add capital letter and ?): walk you to do school',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Question Rearrangement',
                'solution' => 'The correct question is: "Do you walk to school?"',
                'options' => [
                    ['Do you walk to school?', true],
                    ['You do walk to school?', false],
                    ['Walk do you to school?', false],
                    ['To school do walk you?', false],
                ],
            ],

            // Section B — Vocabulary, Double Letters & Word Meanings (Q33-Q42)
            [
                'name' => 'What does "gather" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary, Double Letters & Word Meanings',
                'solution' => '"gather" means to come together in a group.',
                'options' => [
                    ['Come together in a group', true],
                    ['Break into tiny pieces', false],
                    ['Hide under a bed', false],
                    ['Run away alone', false],
                ],
            ],
            [
                'name' => 'What does "underneath" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary',
                'solution' => '"underneath" means directly under or below something.',
                'options' => [
                    ['Directly under or below', true],
                    ['High above the clouds', false],
                    ['Beside the front door', false],
                    ['Far across the sea', false],
                ],
            ],
            [
                'name' => 'What is Gilli Danda called in English according to the chapter?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Chapter Vocabulary',
                'solution' => 'Gilli Danda is called "tip-cat" in English.',
                'options' => [
                    ['tip-cat', true],
                    ['hopscotch', false],
                    ['football', false],
                    ['badminton', false],
                ],
            ],
            [
                'name' => 'Choose a word with double "tt" (e.g., better, bottle, letter):',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Double Letters',
                'solution' => '"letter" contains double "tt".',
                'options' => [
                    ['letter', true],
                    ['later', false],
                    ['water', false],
                    ['meter', false],
                ],
            ],
            [
                'name' => 'Choose a word with double "ee" (e.g., tree, green, sweet):',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Double Letters',
                'solution' => '"green" contains double "ee".',
                'options' => [
                    ['green', true],
                    ['grain', false],
                    ['great', false],
                    ['grade', false],
                ],
            ],
            [
                'name' => 'Choose a word with double "mm" (e.g., summer, hammer, swimmer):',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Double Letters',
                'solution' => '"summer" contains double "mm".',
                'options' => [
                    ['summer', true],
                    ['supper', false],
                    ['silver', false],
                    ['singer', false],
                ],
            ],
            [
                'name' => 'Which word is different in meaning from "expensive"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Word Meanings',
                'solution' => '"cheap" means low in cost, which is opposite/different from "expensive" (costly/precious).',
                'options' => [
                    ['cheap', true],
                    ['costly', false],
                    ['precious', false],
                    ['valuable', false],
                ],
            ],
            [
                'name' => 'Which word is different in meaning from "forgot"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Word Meanings',
                'solution' => '"remembered" is opposite/different in meaning from "forgot".',
                'options' => [
                    ['remembered', true],
                    ['ignored', false],
                    ['overlooked', false],
                    ['missed', false],
                ],
            ],
            [
                'name' => 'Which word is different in meaning from "continued"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Word Meanings',
                'solution' => '"stopped" means ended or halted, which is opposite/different from "continued".',
                'options' => [
                    ['stopped', true],
                    ['started', false],
                    ['carried on', false],
                    ['kept going', false],
                ],
            ],
            [
                'name' => 'Which word is different in meaning from "unique"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Word Meanings',
                'solution' => '"common" means ordinary or usual, which is opposite/different from "unique" (unusual/one of a kind).',
                'options' => [
                    ['common', true],
                    ['unusual', false],
                    ['special', false],
                    ['rare', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'View from a Flying Gilli: Which short paragraph best imagines what you would see while flying high in the sky like a gilli?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Questions 43–50)',
                'solution' => 'It uses 3–4 vivid sentences imagining the aerial view of rooftops, green fields, and cheering friends below.',
                'options' => [
                    ['Whoa! Spinning high into the blue sky like a flying gilli, my friends below look tiny! I see green treetops, school rooftops, and a sparkling river. Before landing softly on the grass, I feel the cool evening breeze.', true],
                    ['Gilli stick sky Tuesday.', false],
                    ['I stayed inside a dark drawer and saw nothing.', false],
                    ['Gilli pieces swim underwater with sharks.', false],
                ],
            ],
            [
                'name' => 'Outdoor Games I Enjoy: Which response names five outdoor games you enjoy with friends and includes a sentence on why outdoor play is fun?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Outdoor Games I Enjoy',
                'solution' => 'It lists five real outdoor games and clearly explains why playing outdoors is fun.',
                'options' => [
                    ['Five outdoor games I enjoy are Gilli Danda, kho-kho, lagori, football, and badminton. Playing outdoors is fun because fresh air, running, and teamwork keep our bodies healthy and our minds cheerful.', true],
                    ['Chess, ludo, and reading books are my five outdoor games.', false],
                    ['Kho-kho football air grass.', false],
                    ['Outdoor play is boring and makes everyone sleepy.', false],
                ],
            ],
            [
                'name' => 'Describing a Group Game: Which response writes about a group game, including its name, indoor/outdoor type, number of players, and one rule/safety tip?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Describing a Group Game',
                'solution' => 'It includes all four required details: game name, indoor/outdoor setting, player count, and a clear rule/safety tip.',
                'options' => [
                    ['My favourite group game is Lagori. It is an outdoor game played by two teams of five players each. Teams knock down seven stones and rebuild them while dodging throws. Safety tip: always use a soft ball in an open ground.', true],
                    ['Lagori stones soft ball.', false],
                    ['Game name: Secret. Players: Zero. Rules: None.', false],
                    ['Throw heavy rocks indoors near glass windows.', false],
                ],
            ],
            [
                'name' => 'Using Dictionary Words in Sentences: Which pair of sentences correctly uses any two words from "quit", "gather", "swing", "underneath", or "golden"?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Dictionary Words',
                'solution' => 'Both sentences use "gather" and "underneath" accurately with clear context.',
                'options' => [
                    ['1. Children gather in the playground every evening after school. 2. The stray puppy rested quietly underneath the shady bench.', true],
                    ['1. Gather ball swing. 2. Underneath golden quit.', false],
                    ['1. I ate a loud gather for lunch. 2. My shoes quit.', false],
                    ['1. Swing is a vegetable. 2. Golden is a noise.', false],
                ],
            ],
            [
                'name' => 'Abstract Nouns in Daily Life: Which pair of sentences correctly uses abstract nouns (such as joy, courage, kindness, or honesty)?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Abstract Nouns',
                'solution' => 'Both sentences use abstract nouns ("honesty" and "kindness") naturally and meaningfully.',
                'options' => [
                    ['1. Returning a lost wallet shows true honesty. 2. Helping a new classmate brings kindness and warmth to the whole class.', true],
                    ['1. I put honesty inside a plastic lunchbox. 2. Kindness is made of wood.', false],
                    ['1. Joy courage glass. 2. Honesty table chair.', false],
                    ['1. Bricks and spoons are abstract nouns.', false],
                ],
            ],
            [
                'name' => 'Possessive Pronouns (ours / yours): Which pair of sentences uses "ours" in one sentence and "yours" in the other correctly?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Possessive Pronouns',
                'solution' => 'Both "ours" and "yours" replace nouns accurately to show ownership without an apostrophe.',
                'options' => [
                    ['1. That blue bicycle parked near the gate is ours. 2. Is this green water bottle on the bench yours?', true],
                    ['1. This is ours book. 2. That is yours pencil.', false],
                    ['1. Ours blue gate. 2. Yours bottle bench.', false],
                    ["1. That bag is our's. 2. This pen is your's.", false],
                ],
            ],
            [
                'name' => 'Making Words from a Letter Wheel: Using the letters T, A, C, H, E, R (using each letter as available), which list gives four valid English words of three or more letters?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Letter Wheel',
                'solution' => 'CAT, HAT, RAT, and CHAT (or TEA, EAR, HEAR, TEACH) are all valid English words made strictly from T, A, C, H, E, R.',
                'options' => [
                    ['CAT, HAT, RAT, TEACH', true],
                    ['DOG, BALL, CUP, PEN', false],
                    ['BOOK, DESK, FROG, SUN', false],
                    ['ZEBRA, TIGER, LION, FOX', false],
                ],
            ],
            [
                'name' => 'Solving the Riddle: What answers "It belongs to you, but your friends use it more than you" in one word with a clear one-sentence explanation?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Riddle',
                'solution' => 'The answer is "Name" because other people call you by your name far more often than you say it yourself.',
                'options' => [
                    ['Name — Your name belongs to you, yet your friends and family say it far more often when calling or talking to you than you say it yourself.', true],
                    ['Bicycle — Because friends ride your bicycle.', false],
                    ['Pencil — Because pencils never have erasers.', false],
                    ['Shoes — Because nobody wears their own shoes.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Gilli Danda, Assessment',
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
