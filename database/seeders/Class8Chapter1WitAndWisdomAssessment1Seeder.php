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

class Class8Chapter1WitAndWisdomAssessment1Seeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("Wit and Wisdom, Assessment-1") under CBSE/NCERT -> Class 8 -> English -> Chapter 1: Wit and Wisdom.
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
            ['name' => 'Class 8', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(
            ['name' => 'English', 'syllabus_id' => $syllabus->id]
        );
        $chapter = Chapter::firstOrCreate(
            [
                'name' => 'Chapter 1: Wit and Wisdom',
                'subject_id' => $subject->id,
                'standard_id' => $standard->id,
            ],
            ['syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (Questions 1–6)\n"
            .'During a school debate, two teams disagreed over whether quick thinking or careful planning mattered more in solving puzzles. '
            .'One speaker shared how spotting small clues helped her team untangle a tricky riddle without guessing blindly. '
            .'By the end of the session, both teams agreed that sharp observation and calm reasoning work best together.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'In a quiet town, an old clockmaker repaired watches with steady hands and patience, while beside his shop stood a small bench where neighbours paused to rest. '
            .'Though his shop looked modest from outside, travellers often sought his calm advice when faced with tough choices. '
            .'People valued him not only for fixing timepieces, but for helping them see problems clearly.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'What did the two teams disagree about during the school debate?',
                'description' => $passage1,
                'solution' => 'They disagreed over whether quick thinking or careful planning mattered more in solving puzzles.',
                'options' => [
                    ['Whether quick thinking or careful planning mattered more in solving puzzles', true],
                    ['Which team should clean the school courtyard first', false],
                    ['Whether winter or summer holidays are longer', false],
                    ['How many pages a diary entry should have', false],
                ],
            ],
            [
                'name' => 'How did one speaker\'s team solve a tricky riddle?',
                'description' => $passage1,
                'solution' => 'Spotting small clues helped her team untangle the tricky riddle without guessing blindly.',
                'options' => [
                    ['By spotting small clues without guessing blindly', true],
                    ['By guessing random answers quickly', false],
                    ['By asking the audience to whisper the answer', false],
                    ['By skipping the riddle and leaving early', false],
                ],
            ],
            [
                'name' => 'What did both teams agree upon by the end of the session?',
                'description' => $passage1,
                'solution' => 'Both teams agreed that sharp observation and calm reasoning work best together.',
                'options' => [
                    ['Sharp observation and calm reasoning work best together', true],
                    ['Guessing blindly is better than thinking calmly', false],
                    ['Debates should never include puzzle examples', false],
                    ['Planning is useless when solving riddles', false],
                ],
            ],
            [
                'name' => 'Why did guessing blindly not help solve the puzzle?',
                'description' => $passage1,
                'solution' => 'Spotting small clues and reasoning calmly, rather than blind guessing, untangled the tricky riddle.',
                'options' => [
                    ['Because untangling a tricky riddle required spotting small clues and calm reasoning', true],
                    ['Because the puzzle had no words or clues at all', false],
                    ['Because only the clockmaker knew the answer', false],
                    ['Because the hall lights were turned off', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Sharp _______ and calm reasoning work best together.',
                'description' => $passage1,
                'solution' => 'The passage concludes: "sharp observation and calm reasoning work best together."',
                'options' => [
                    ['observation', true],
                    ['shouting', false],
                    ['confusion', false],
                    ['hurry', false],
                ],
            ],
            [
                'name' => 'True or False: The debate ended with both teams refusing to listen to each other.',
                'description' => $passage1,
                'solution' => 'False. By the end of the session, both teams reached an agreement.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'What was the old clockmaker\'s profession, and how did he work?',
                'description' => $passage2,
                'solution' => 'He repaired watches with steady hands and patience.',
                'options' => [
                    ['He was a clockmaker who repaired watches with steady hands and patience', true],
                    ['He was a baker who sold loaves in a hurry', false],
                    ['He was a sailor who built wooden ships', false],
                    ['He was a painter who painted large billboards', false],
                ],
            ],
            [
                'name' => 'What stood beside his shop, and who used it?',
                'description' => $passage2,
                'solution' => 'Beside his shop stood a small bench where neighbours paused to rest.',
                'options' => [
                    ['A small bench, used by neighbours who paused to rest', true],
                    ['A tall flagpole, used by school athletes', false],
                    ['A vegetable cart, used by farmers', false],
                    ['A stone well, used by travelling camels', false],
                ],
            ],
            [
                'name' => 'Why did travellers seek his advice even though his shop looked modest?',
                'description' => $passage2,
                'solution' => 'Travellers sought his calm advice when faced with tough choices.',
                'options' => [
                    ['Because he offered calm advice when they faced tough choices', true],
                    ['Because he sold free train tickets inside', false],
                    ['Because his shop was the tallest building in town', false],
                    ['Because he gave away gold coins every Friday', false],
                ],
            ],
            [
                'name' => 'What else did people value him for besides fixing timepieces?',
                'description' => $passage2,
                'solution' => 'People valued him for helping them see problems clearly.',
                'options' => [
                    ['Helping them see problems clearly', true],
                    ['Organising noisy street fairs every week', false],
                    ['Writing humorous five-line limericks', false],
                    ['Selling colourful flower pots', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: Why did people admire the clockmaker?',
                'description' => $passage2,
                'solution' => 'People admired his patience, clear judgement, and helpfulness.',
                'options' => [
                    ['His patience, clear judgement, and helpfulness', true],
                    ['His loud arguments with customers', false],
                    ['Closing his shop whenever someone asked a question', false],
                    ['His habit of ignoring neighbours on the bench', false],
                ],
            ],
            [
                'name' => 'True or False: Travellers never visited the clockmaker for advice.',
                'description' => $passage2,
                'solution' => 'False. Travellers often sought his calm advice when faced with tough choices.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section B — Grammar & Vocabulary (Q13-Q42)
            [
                'name' => 'Fill in the sound word: When the surprise guest entered, a sudden _______ fell over the room.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SOUND WORDS & COMPOUND WORDS',
                'solution' => '"Hush" means a sudden, quiet silence.',
                'options' => [
                    ['hush', true],
                    ['rattle', false],
                    ['clang', false],
                    ['roar', false],
                ],
            ],
            [
                'name' => 'Fill in the sound word: A few students exchanged quiet _______ at the clever joke.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SOUND WORDS & COMPOUND WORDS',
                'solution' => '"Snickers" are quiet, half-suppressed laughs.',
                'options' => [
                    ['snickers', true],
                    ['thud', false],
                    ['crash', false],
                    ['boom', false],
                ],
            ],
            [
                'name' => 'Choose the fitting sound word: She _______ in amazement when she saw the tiny sculpture.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SOUND WORDS & COMPOUND WORDS',
                'solution' => '"Gasped" describes catching one\'s breath suddenly in surprise or amazement.',
                'options' => [
                    ['gasped', true],
                    ['sighed', false],
                    ['yawned', false],
                    ['mumbled', false],
                ],
            ],
            [
                'name' => 'Choose the fitting sound word: He began to _______ softly as he tried to remember the answer.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SOUND WORDS & COMPOUND WORDS',
                'solution' => '"Mumble" means speaking indistinctly and softly.',
                'options' => [
                    ['mumble', true],
                    ['roared', false],
                    ['shouted', false],
                    ['screeched', false],
                ],
            ],
            [
                'name' => 'Form a compound word from "soft" + "spoken":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SOUND WORDS & COMPOUND WORDS',
                'solution' => '"Soft-spoken" is a hyphenated compound adjective meaning gentle in speech.',
                'options' => [
                    ['soft-spoken', true],
                    ['spokensoft', false],
                    ['softly-speak', false],
                    ['softed-spoken', false],
                ],
            ],
            [
                'name' => 'Form a compound word from "book" + "store":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SOUND WORDS & COMPOUND WORDS',
                'solution' => '"Bookstore" is a closed compound noun.',
                'options' => [
                    ['bookstore', true],
                    ['storebook', false],
                    ['booked-store', false],
                    ['bookingstore', false],
                ],
            ],
            [
                'name' => 'Identify the type of compound word for "courtroom":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SOUND WORDS & COMPOUND WORDS',
                'solution' => '"Courtroom" combines two words into one word without a space or hyphen, so it is a closed compound.',
                'options' => [
                    ['closed compound', true],
                    ['open compound', false],
                    ['hyphenated compound', false],
                    ['abstract noun', false],
                ],
            ],
            [
                'name' => 'Identify the type of compound word for "paddy seeds":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SOUND WORDS & COMPOUND WORDS',
                'solution' => '"Paddy seeds" consists of two separate words functioning together as one noun, so it is an open compound.',
                'options' => [
                    ['open compound', true],
                    ['hyphenated compound', false],
                    ['closed compound', false],
                    ['proper adjective', false],
                ],
            ],

            // Conditional If Clauses & Modal Verbs (Q21-Q26)
            [
                'name' => 'Complete the sentence: If you finish your work early, we _______ play a game.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: CONDITIONAL IF CLAUSES & MODAL VERBS',
                'solution' => 'First conditional (real future): If + simple present, ... "will" + base verb.',
                'options' => [
                    ['will', true],
                    ['would have', false],
                    ['had', false],
                    ['were', false],
                ],
            ],
            [
                'name' => 'Complete the sentence: If I were a bird, I _______ fly over the green hills.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: CONDITIONAL IF CLAUSES & MODAL VERBS',
                'solution' => 'Second conditional (imaginary present): If + simple past ("were"), ... "would" + base verb.',
                'options' => [
                    ['would', true],
                    ['will', false],
                    ['shall', false],
                    ['am', false],
                ],
            ],
            [
                'name' => 'Complete the sentence: If he had listened to the warning, he _______ not have gotten lost.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: CONDITIONAL IF CLAUSES & MODAL VERBS',
                'solution' => 'Third conditional (past unreal): If + past perfect, ... "would" + not + have + past participle.',
                'options' => [
                    ['would', true],
                    ['will', false],
                    ['can', false],
                    ['shall', false],
                ],
            ],
            [
                'name' => 'Identify the main clause in: "If you had studied harder, you would have passed easily."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: CONDITIONAL IF CLAUSES & MODAL VERBS',
                'solution' => '"you would have passed easily" is the main clause expressing the result.',
                'options' => [
                    ['you would have passed easily', true],
                    ['If you had studied harder', false],
                    ['had studied harder', false],
                    ['If you', false],
                ],
            ],
            [
                'name' => 'Choose the modal verb showing willingness: I _______ gladly help you carry those books.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: CONDITIONAL IF CLAUSES & MODAL VERBS',
                'solution' => '"Will" expresses willingness or a voluntary offer to help.',
                'options' => [
                    ['will', true],
                    ['might', false],
                    ['must not', false],
                    ['cannot', false],
                ],
            ],
            [
                'name' => 'Choose the modal verb showing wish or blessing: _______ wisdom guide your decisions always.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: CONDITIONAL IF CLAUSES & MODAL VERBS',
                'solution' => '"May" is used at the beginning of a sentence to express a wish or blessing.',
                'options' => [
                    ['May', true],
                    ['Can', false],
                    ['Must', false],
                    ['Should', false],
                ],
            ],

            // Word Play, Letter-Change & Unit Knowledge Checks (Q27-Q42)
            [
                'name' => 'Replace the first letter of "nice" to form a word meaning a bad habit:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: WORD PLAY, LETTER-CHANGE & UNIT KNOWLEDGE',
                'solution' => 'Changing "n" to "v" in "nice" gives "vice", meaning an immoral or bad habit.',
                'options' => [
                    ['vice', true],
                    ['rice', false],
                    ['dice', false],
                    ['mice', false],
                ],
            ],
            [
                'name' => 'Replace the first letter of "soil" to form a word meaning thin sheets used to wrap food items:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: WORD PLAY, LETTER-CHANGE & UNIT KNOWLEDGE',
                'solution' => 'Changing "s" to "f" in "soil" gives "foil" (such as aluminium foil).',
                'options' => [
                    ['foil', true],
                    ['coil', false],
                    ['boil', false],
                    ['toil', false],
                ],
            ],
            [
                'name' => 'In "The Wit That Won Hearts", why did King Krishnadeva Raya stop speaking to Queen Thirumalambal at first?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: WORD PLAY, LETTER-CHANGE & UNIT KNOWLEDGE',
                'solution' => 'He misunderstood her yawning during his poem recital as disrespect.',
                'options' => [
                    ['He misunderstood her yawning during his poem recital as disrespect', true],
                    ['She tore his favourite poem into pieces', false],
                    ['She refused to attend the royal feast', false],
                    ['She gave away his crown to a visitor', false],
                ],
            ],
            [
                'name' => 'How did Tenali Rama\'s "special paddy seeds" example help the king realise his mistake?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: WORD PLAY, LETTER-CHANGE & UNIT KNOWLEDGE',
                'solution' => 'By comparing yawning while sowing to yawning during a recital, he helped the king see a natural yawn is not disrespect.',
                'options' => [
                    ['By comparing careless sowing and yawning to misunderstanding a natural yawn', true],
                    ['By planting real paddy seeds across the courtroom floor', false],
                    ['By asking the soldiers to arrest the royal poets', false],
                    ['By writing a sad poem about winter rain', false],
                ],
            ],
            [
                'name' => 'In "Wisdom Paves the Way", which young man deduced the camel was blind in its right eye because foliage on the left was nibbled while leaves on the right were untouched?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: WORD PLAY, LETTER-CHANGE & UNIT KNOWLEDGE',
                'solution' => 'Shiv Datt noticed that only the foliage on the left side was eaten and deduced the camel was blind in its right eye.',
                'options' => [
                    ['Shiv Datt', true],
                    ['Ram Datt', false],
                    ['Dev Datt', false],
                    ['Har Datt', false],
                ],
            ],
            [
                'name' => 'Which young man deduced the camel had a stomach/belly pain from deep forefoot prints and faint hind-foot prints?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: WORD PLAY, LETTER-CHANGE & UNIT KNOWLEDGE',
                'solution' => 'Dev Datt observed deep forefoot prints and faint hind-foot prints, deducing belly pain.',
                'options' => [
                    ['Dev Datt', true],
                    ['Har Datt', false],
                    ['Shiv Datt', false],
                    ['Ram Datt', false],
                ],
            ],
            [
                'name' => 'In "A Concrete Example", why is the title "A Concrete Example" a pun?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: WORD PLAY, LETTER-CHANGE & UNIT KNOWLEDGE',
                'solution' => 'It plays on physical concrete/stone in Mrs. Jones\'s garden and the phrase "a concrete example" (a clear real-life example).',
                'options' => [
                    ['It refers both to physical stone/concrete in the garden and a clear real-life example', true],
                    ['It names a rare type of tropical tree', false],
                    ['It describes a heavy iron bridge over a river', false],
                    ['It means a list of difficult spelling words', false],
                ],
            ],
            [
                'name' => 'Which Indian garden in Chandigarh was created by Nek Chand using waste materials?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: WORD PLAY, LETTER-CHANGE & UNIT KNOWLEDGE',
                'solution' => 'The Rock Garden of Chandigarh was created by Nek Chand using discarded tiles, glass, and waste materials.',
                'options' => [
                    ['Rock Garden', true],
                    ['Lodhi Garden', false],
                    ['Mughal Gardens', false],
                    ['Lalbagh Botanical Garden', false],
                ],
            ],
            [
                'name' => 'Choose the modal verb showing logical conclusion: She has been practicing all week; she _______ know the steps well.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: WORD PLAY, LETTER-CHANGE & UNIT KNOWLEDGE',
                'solution' => '"Must" expresses a strong logical conclusion based on evidence.',
                'options' => [
                    ['must', true],
                    ['might', false],
                    ['could not', false],
                    ['shall', false],
                ],
            ],
            [
                'name' => 'Choose the modal verb showing disbelief or surprise: How _______ anyone ignore such a clear warning?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: WORD PLAY, LETTER-CHANGE & UNIT KNOWLEDGE',
                'solution' => '"Could" is used in questions to express disbelief or surprise.',
                'options' => [
                    ['could', true],
                    ['shall', false],
                    ['may', false],
                    ['ought', false],
                ],
            ],
            [
                'name' => 'In "Wisdom Paves the Way", what did the King of Ujjain offer the four young men at the end?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: WORD PLAY, LETTER-CHANGE & UNIT KNOWLEDGE',
                'solution' => 'Impressed by their sharp observation and reasoning, the King of Ujjain offered them the honour of becoming his advisers.',
                'options' => [
                    ['The honour of becoming his advisers', true],
                    ['A wooden boat to sail away', false],
                    ['A job tending the camel herd', false],
                    ['A basket of paddy seeds', false],
                ],
            ],
            [
                'name' => 'In "A Concrete Example", how long did the speaker and Mrs. Jones talk about a flower?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: WORD PLAY, LETTER-CHANGE & UNIT KNOWLEDGE',
                'solution' => 'The poem mentions they talked about a flower for "a quarter of an hour".',
                'options' => [
                    ['A quarter of an hour', true],
                    ['Three hours', false],
                    ['Five seconds', false],
                    ['An entire afternoon', false],
                ],
            ],
            [
                'name' => 'Which word means a movement of the hand or head to express an idea?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: WORD PLAY, LETTER-CHANGE & UNIT KNOWLEDGE',
                'solution' => 'A "gesture" is a movement of part of the body, especially a hand or head, to express a meaning.',
                'options' => [
                    ['gesture', true],
                    ['strategy', false],
                    ['hush', false],
                    ['herbarium', false],
                ],
            ],
            [
                'name' => 'Which word means extremely sad or distressed?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: WORD PLAY, LETTER-CHANGE & UNIT KNOWLEDGE',
                'solution' => '"Distraught" means deeply upset, agitated, or distressed.',
                'options' => [
                    ['distraught', true],
                    ['ornate', false],
                    ['serene', false],
                    ['witty', false],
                ],
            ],
            [
                'name' => 'In a formal letter, which part states the main problem and asks for action?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: WORD PLAY, LETTER-CHANGE & UNIT KNOWLEDGE',
                'solution' => 'The "body of the letter" explains the problem and requests action.',
                'options' => [
                    ['Body of the letter', true],
                    ['Salutation', false],
                    ['Date line', false],
                    ['Signature', false],
                ],
            ],
            [
                'name' => 'What does "deduce" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: WORD PLAY, LETTER-CHANGE & UNIT KNOWLEDGE',
                'solution' => '"Deduce" means to arrive at a conclusion by reasoning from known facts or clues.',
                'options' => [
                    ['Arrive at a conclusion by reasoning', true],
                    ['Forget an important detail', false],
                    ['Guess without looking at clues', false],
                    ['Repeat someone else\'s joke', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'Narrative Essay: Which option best tells a personal story with a clear lesson about patience, honesty, or teamwork?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Narrative Essay, Notice, Limerick, Compound Words, Conditionals, Modals, Puns & Judgement)',
                'solution' => 'A good narrative essay uses personal voice, describes a real challenge, and closes with a clear reflection or lesson.',
                'options' => [
                    ['When I lost my friend\'s library book, I felt afraid to tell the truth. Confessing honestly helped us trace it together, teaching me that honesty builds trust.', true],
                    ['Honesty is a good word in the English dictionary.', false],
                    ['NOTICE: All students must bring crayons on Monday.', false],
                    ['If I were a bird, I would fly.', false],
                ],
            ],
            [
                'name' => 'Notice Writing: Which option includes all standard elements for announcing an inter-class quiz or nature walk?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Narrative Essay, Notice, Limerick, Compound Words, Conditionals, Modals, Puns & Judgement)',
                'solution' => 'A complete notice includes NOTICE heading, event name, target group, date, time, venue, and contact person.',
                'options' => [
                    ['NOTICE — Inter-Class Quiz (Grades 6–8): Register by 15 Dec. Quiz on 20 Dec at 10:00 AM in the Auditorium. Contact Mr. Sen, Quiz Club.', true],
                    ['Come to the quiz if you feel like it sometime.', false],
                    ['Dear Diary, I won first prize in the quiz today.', false],
                    ['Quiz, nature walk, garden.', false],
                ],
            ],
            [
                'name' => 'Limerick: Which option is a humorous five-line limerick with AABBA rhyme?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Narrative Essay, Notice, Limerick, Compound Words, Conditionals, Modals, Puns & Judgement)',
                'solution' => 'A limerick has five lines following AABBA rhyme with a funny, unexpected twist.',
                'options' => [
                    ['There once was a baker named Paul / Who baked a round loaf five feet tall / It rolled out the door / Right onto the floor / And bounced like a giant beach ball!', true],
                    ['The clockmaker fixed watches every day in his small shop.', false],
                    ['First, mix flour and water. Second, bake in a pan.', false],
                    ['Roses bloom in spring.', false],
                ],
            ],
            [
                'name' => 'Compound Words in Context: Which option naturally uses three compound words?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Narrative Essay, Notice, Limerick, Compound Words, Conditionals, Modals, Puns & Judgement)',
                'solution' => '"Soft-spoken", "dance hall", and "sky-blue" are all used naturally and accurately.',
                'options' => [
                    ['Our soft-spoken music teacher entered the dance hall wearing a sky-blue shawl.', true],
                    ['The courtroom ate paddy seeds for breakfast.', false],
                    ['She bookstore her household into a soft-spoken.', false],
                    ['Two neighbours walked down the street.', false],
                ],
            ],
            [
                'name' => 'Conditional If Clauses: Which option correctly shows real future, hypothetical present, and past unreal conditions?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Narrative Essay, Notice, Limerick, Compound Words, Conditionals, Modals, Puns & Judgement)',
                'solution' => 'Each sentence uses the proper verb tense for Type 1, Type 2, and Type 3 conditionals.',
                'options' => [
                    ['If you leave now, you will catch the bus. If I knew the riddle, I would tell you. If we had brought a map, we would not have lost our way.', true],
                    ['If you left now, you will catch the bus tomorrow.', false],
                    ['If I know the riddle, I would told you.', false],
                    ['If we brought a map, we would not have lost yesterday.', false],
                ],
            ],
            [
                'name' => 'Modal Verbs: Which option accurately uses modals for obligation, willingness, and possibility?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Narrative Essay, Notice, Limerick, Compound Words, Conditionals, Modals, Puns & Judgement)',
                'solution' => '"Must" expresses obligation, "will" expresses willingness, and "might" expresses possibility.',
                'options' => [
                    ['We must respect traffic rules. I will gladly help you pack the books. The weather might turn cool tonight.', true],
                    ['We musts respect rules. I wills help. It mights rain.', false],
                    ['She can to help you tomorrow.', false],
                    ['He musted finished his work early.', false],
                ],
            ],
            [
                'name' => 'Word Play / Pun: Which option features a clever pun based on double meanings?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Narrative Essay, Notice, Limerick, Compound Words, Conditionals, Modals, Puns & Judgement)',
                'solution' => 'Playing on "time flies" / "clock" or "watch" creates witty double-meaning humour.',
                'options' => [
                    ['Reading while sunbathing makes you well red! The clockmaker never got bored because he always found time on his hands.', true],
                    ['The clockmaker repaired three watches on Tuesday morning.', false],
                    ['Please sit quietly on the bench outside the shop.', false],
                    ['She wrote down five compound words in her notebook.', false],
                ],
            ],
            [
                'name' => 'Observation & Good Judgement: Which option best explains why careful observation and calm thinking help solve disagreements fairly?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Narrative Essay, Notice, Limerick, Compound Words, Conditionals, Modals, Puns & Judgement)',
                'solution' => 'Careful observation gathers true facts instead of assumptions, and calm thinking helps people resolve disagreements fairly.',
                'options' => [
                    ['Careful observation uncovers real clues instead of hasty guesses, while calm thinking lets both sides listen and reach a fair solution.', true],
                    ['Shouting loudly is the quickest way to settle any disagreement.', false],
                    ['Ignoring clues helps people make faster judgements.', false],
                    ['Disagreements can never be solved with patience or reasoning.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Wit and Wisdom, Assessment-1',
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
