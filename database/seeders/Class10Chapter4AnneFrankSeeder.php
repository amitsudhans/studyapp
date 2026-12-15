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

class Class10Chapter4AnneFrankSeeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("From the Diary of Anne Frank, Assessment") under CBSE/NCERT -> Class 10 -> English -> Chapter 4: From the Diary of Anne Frank.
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
            ['name' => 'Class 10', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(
            ['name' => 'English', 'syllabus_id' => $syllabus->id]
        );
        $chapter = Chapter::firstOrCreate(
            [
                'name' => 'Chapter 4: From the Diary of Anne Frank',
                'subject_id' => $subject->id,
                'standard_id' => $standard->id,
            ],
            ['syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (Questions 1–6)\n"
            .'Rohan bought a pocket notebook at the start of term so he could record quiet thoughts that felt too awkward to share aloud during noisy breaks. '
            .'One rainy afternoon, after his debate team lost by a single point, writing down his honest feelings eased the knot in his chest. '
            .'By evening he was laughing over a witty line he had scribbled about his own nervous speech.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'Whenever the afternoon bell rang on warm Fridays, Meera imagined trading her wooden desk for a quiet hilltop trail overlooking a wide, sunlit valley. '
            .'In her mind she walked unhurriedly through tall grass with no timetable to follow. '
            .'The moment her teacher called her name for the next question, she smiled and returned to the classroom with fresh energy.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'Why did Rohan buy a pocket notebook at the start of term?',
                'description' => $passage1,
                'solution' => 'He bought it so he could record quiet thoughts that felt too awkward to share aloud during noisy breaks.',
                'options' => [
                    ['To record quiet thoughts that felt too awkward to share aloud during noisy breaks', true],
                    ['To copy mathematics formulas for his exams', false],
                    ['To draw maps of his neighbourhood', false],
                    ['To collect autographs from visitors', false],
                ],
            ],
            [
                'name' => 'What happened one rainy afternoon, and how did writing down his feelings help?',
                'description' => $passage1,
                'solution' => 'His debate team lost by a single point; writing down his honest feelings eased the knot in his chest.',
                'options' => [
                    ['His debate team lost by a single point; writing eased the knot in his chest', true],
                    ['His team won first prize; writing made him angry', false],
                    ['He lost his notebook; writing made him worry more', false],
                    ['School closed early; writing put him to sleep', false],
                ],
            ],
            [
                'name' => 'What made Rohan laugh by evening?',
                'description' => $passage1,
                'solution' => 'By evening he was laughing over a witty line he had scribbled about his own nervous speech.',
                'options' => [
                    ['A witty line he had scribbled about his own nervous speech', true],
                    ['A comic strip printed in a newspaper', false],
                    ['A funny joke told by his debate judge', false],
                    ['A cartoon playing on television', false],
                ],
            ],
            [
                'name' => 'What kind of weather was it on the day he wrote about his feelings?',
                'description' => $passage1,
                'solution' => 'The passage says "One rainy afternoon".',
                'options' => [
                    ['Rainy', true],
                    ['Snowy', false],
                    ['Hot and dusty', false],
                    ['Frosty', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Writing down his honest feelings eased the _______ in his chest.',
                'description' => $passage1,
                'solution' => 'The passage states: "writing down his honest feelings eased the knot in his chest."',
                'options' => [
                    ['knot', true],
                    ['chill', false],
                    ['pain', false],
                    ['beat', false],
                ],
            ],
            [
                'name' => 'True or False: Rohan shared every private thought aloud during noisy breaks instead of writing it down.',
                'description' => $passage1,
                'solution' => 'False. He bought a pocket notebook because those thoughts felt too awkward to share aloud during noisy breaks.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'What did Meera imagine whenever the afternoon bell rang on warm Fridays?',
                'description' => $passage2,
                'solution' => 'She imagined trading her wooden desk for a quiet hilltop trail overlooking a wide, sunlit valley.',
                'options' => [
                    ['Trading her wooden desk for a quiet hilltop trail overlooking a wide, sunlit valley', true],
                    ['Boarding a fast train to a snowy mountain', false],
                    ['Spending all weekend writing extra essays', false],
                    ['Running a relay race on a wet track', false],
                ],
            ],
            [
                'name' => 'How did she walk in her imagination, and what was absent?',
                'description' => $passage2,
                'solution' => 'She walked unhurriedly through tall grass with no timetable to follow.',
                'options' => [
                    ['Unhurriedly through tall grass; no timetable to follow', true],
                    ['Briskly along a highway; no clouds in the sky', false],
                    ['Nervously through a crowd; no friends beside her', false],
                    ['Slowly down a corridor; no bells ringing', false],
                ],
            ],
            [
                'name' => 'What brought her back to the classroom, and how did she feel?',
                'description' => $passage2,
                'solution' => 'Her teacher calling her name for the next question brought her back; she smiled and returned with fresh energy.',
                'options' => [
                    ['Her teacher calling her name; she smiled and returned with fresh energy', true],
                    ['A sudden thunderstorm; she felt annoyed and tired', false],
                    ['The final bell; she ran home immediately', false],
                    ['A classmate dropping a book; she felt startled', false],
                ],
            ],
            [
                'name' => 'What kind of desk did she sit at in class?',
                'description' => $passage2,
                'solution' => 'The passage mentions "her wooden desk".',
                'options' => [
                    ['A wooden desk', true],
                    ['A metal desk', false],
                    ['A plastic desk', false],
                    ['A glass desk', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: What is the main theme of this passage?',
                'description' => $passage2,
                'solution' => 'Brief, peaceful daydreams can refresh a student\'s focus in a structured routine.',
                'options' => [
                    ['Brief, peaceful daydreams can refresh a student\'s focus in a structured routine', true],
                    ['Afternoon bells never ring on Fridays', false],
                    ['Hilltop trails have wooden desks', false],
                    ['Teachers dislike smiling students', false],
                ],
            ],
            [
                'name' => 'True or False: Meera felt angry and unwilling to answer when her teacher called her name.',
                'description' => $passage2,
                'solution' => 'False. She smiled and returned to the classroom with fresh energy.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section B — Grammar & Vocabulary (Q13-Q42)
            [
                'name' => 'Match "journal" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PERSONAL RECORDS & IDIOMS',
                'solution' => 'A "journal" is a full record of a journey, period, or event written daily.',
                'options' => [
                    ['a full record of a journey, period, or event written daily', true],
                    ['an official bus timetable', false],
                    ['a fictional fairy tale', false],
                    ['a grocery shopping list', false],
                ],
            ],
            [
                'name' => 'Match "log" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PERSONAL RECORDS & IDIOMS',
                'solution' => 'A "log" is a written record of events with times and dates, usually official.',
                'options' => [
                    ['a written record of events with times and dates, usually official', true],
                    ['a fictional story', false],
                    ['a personal poetry book', false],
                    ['a handwritten letter', false],
                ],
            ],
            [
                'name' => 'Match "memoir(s)" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PERSONAL RECORDS & IDIOMS',
                'solution' => '"Memoir(s)" is a record of a person\'s own life and experiences, usually written by a well-known person.',
                'options' => [
                    ['a record of a person\'s own life and experiences, usually a famous person', true],
                    ['a shopping list', false],
                    ['an official school attendance register', false],
                    ['a dictionary of idioms', false],
                ],
            ],
            [
                'name' => 'Match "listless" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PERSONAL RECORDS & IDIOMS',
                'solution' => '"Listless" means lacking energy, enthusiasm, or interest.',
                'options' => [
                    ['with no energy or interest', true],
                    ['full of excitement', false],
                    ['loud and talkative', false],
                    ['hurried and frantic', false],
                ],
            ],
            [
                'name' => 'Match "confide" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PERSONAL RECORDS & IDIOMS',
                'solution' => '"Confide" means to tell personal or secret thoughts privately to a trusted person.',
                'options' => [
                    ['tell personal things privately to a trusted person', true],
                    ['shout in public', false],
                    ['hide a notebook', false],
                    ['forget a promise', false],
                ],
            ],
            [
                'name' => 'Match "quaking in its boots" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PERSONAL RECORDS & IDIOMS',
                'solution' => '"Quaking in its boots" means shaking with fear and nervousness.',
                'options' => [
                    ['shaking with fear and nervousness', true],
                    ['feeling proud and calm', false],
                    ['walking briskly in rain', false],
                    ['laughing uncontrollably', false],
                ],
            ],
            [
                'name' => 'Match "ramble on" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PERSONAL RECORDS & IDIOMS',
                'solution' => '"Ramble on" means to talk or write aimlessly for a long time.',
                'options' => [
                    ['talk or write aimlessly for a long time', true],
                    ['speak briefly and clearly', false],
                    ['listen in complete silence', false],
                    ['walk uphill quickly', false],
                ],
            ],
            [
                'name' => 'Match "incorrigible" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PERSONAL RECORDS & IDIOMS',
                'solution' => '"Incorrigible" describes something or someone that cannot be corrected—usually a bad habit or quality.',
                'options' => [
                    ['something or someone that cannot be corrected—usually a bad quality', true],
                    ['easily improved with advice', false],
                    ['quiet and shy', false],
                    ['strict and punctual', false],
                ],
            ],

            // Compound Words, Phrasal Verbs, Idioms & Contractions (Q21-Q28)
            [
                'name' => 'Match the compound word "heartbreaking" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COMPOUND WORDS, PHRASAL VERBS, IDIOMS & CONTRACTIONS',
                'solution' => '"Heartbreaking" means producing great sadness or distress.',
                'options' => [
                    ['producing great sadness', true],
                    ['bringing quick laughter', false],
                    ['causing mild curiosity', false],
                    ['building strong focus', false],
                ],
            ],
            [
                'name' => 'Match the compound word "law-abiding" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COMPOUND WORDS, PHRASAL VERBS, IDIOMS & CONTRACTIONS',
                'solution' => '"Law-abiding" means obeying and respecting the law.',
                'options' => [
                    ['obeying and respecting the law', true],
                    ['breaking rules intentionally', false],
                    ['writing new stories', false],
                    ['forgetting homework', false],
                ],
            ],
            [
                'name' => 'Match the compound word "daydream" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COMPOUND WORDS, PHRASAL VERBS, IDIOMS & CONTRACTIONS',
                'solution' => '"Daydream" means to think about pleasant things while forgetting or tuning out the present.',
                'options' => [
                    ['think about pleasant things, forgetting the present', true],
                    ['sleep deeply through a storm', false],
                    ['study late into the night', false],
                    ['plan an official timetable', false],
                ],
            ],
            [
                'name' => 'Match the phrasal verb "hand in" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COMPOUND WORDS, PHRASAL VERBS, IDIOMS & CONTRACTIONS',
                'solution' => '"Hand in" means to submit or give an assignment to a person in authority.',
                'options' => [
                    ['give an assignment to a person in authority', true],
                    ['throw away in a bin', false],
                    ['hide inside a bag', false],
                    ['calm someone down', false],
                ],
            ],
            [
                'name' => 'Match the phrasal verb "calm down" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COMPOUND WORDS, PHRASAL VERBS, IDIOMS & CONTRACTIONS',
                'solution' => '"Calm down" means to make someone or oneself quiet, composed, or less agitated.',
                'options' => [
                    ['make someone or oneself quiet or less agitated', true],
                    ['speak louder in class', false],
                    ['run quickly outdoors', false],
                    ['forget an answer', false],
                ],
            ],
            [
                'name' => 'In "be up to your eyes in sth", what does the idiom mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COMPOUND WORDS, PHRASAL VERBS, IDIOMS & CONTRACTIONS',
                'solution' => '"Be up to your eyes in something" means to be overwhelmed with a lot of work or things to deal with.',
                'options' => [
                    ['to have a lot of work or things to deal with', true],
                    ['to have clean eyes', false],
                    ['to swim in deep water', false],
                    ['to have nothing to do', false],
                ],
            ],
            [
                'name' => 'In "your heart goes out to somebody", what does the idiom mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COMPOUND WORDS, PHRASAL VERBS, IDIOMS & CONTRACTIONS',
                'solution' => '"Your heart goes out to somebody" means you feel deep sympathy and pity for someone.',
                'options' => [
                    ['you feel sympathy and pity for someone', true],
                    ['you stop caring about them', false],
                    ['you forget their name', false],
                    ['you laugh at their mistake', false],
                ],
            ],
            [
                'name' => 'What are the two possible full forms of the contraction "I\'d"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COMPOUND WORDS, PHRASAL VERBS, IDIOMS & CONTRACTIONS',
                'solution' => 'Depending on context, "I\'d" stands for either "I had" or "I would".',
                'options' => [
                    ['I had or I would', true],
                    ['I did or I could', false],
                    ['I do or I should', false],
                    ['I am or I had', false],
                ],
            ],

            // Unit Knowledge & Poetic Devices Checks (Q29-Q42)
            [
                'name' => 'Why did Anne Frank name her diary "Kitty" and write as if speaking to a friend?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'She felt she lacked a real confidante with whom to share deeper feelings despite having family and acquaintances, so she personified her diary as "Kitty".',
                'options' => [
                    ['She felt she lacked a real confidante for deeper feelings, so she personified her diary as a friend', true],
                    ['She lost her regular school notebook', false],
                    ['Her teacher told her every diary must have a pet\'s name', false],
                    ['She had no family members or classmates at all', false],
                ],
            ],
            [
                'name' => 'What were the three essay topics Mr Keesing gave Anne as punishment for talking in class?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'Mr Keesing assigned: "A Chatterbox", "An Incorrigible Chatterbox", and "Quack, Quack, Quack, Said Mistress Chatterbox".',
                'options' => [
                    ['"A Chatterbox", "An Incorrigible Chatterbox", and "Quack, Quack, Quack, Said Mistress Chatterbox"', true],
                    ['"My School", "My Holidays", and "My Best Friends"', false],
                    ['"Silent Reading", "Quiet Writing", and "Homework"', false],
                    ['"History", "Geography", and "Mathematics"', false],
                ],
            ],
            [
                'name' => 'How did Anne cleverly justify talking in her first essay, and how did she write the third essay?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'She argued talking is a student\'s trait and inherited from her talkative mother; she wrote the third essay in verse with her friend Sanne about a father swan biting quacking ducklings.',
                'options' => [
                    ['She argued it was a student\'s and inherited trait; she wrote the third in verse about a father swan and ducklings', true],
                    ['She refused to write either essay and left the room', false],
                    ['She apologised silently without giving any arguments', false],
                    ['She copied an article straight from a dictionary', false],
                ],
            ],
            [
                'name' => 'How did Mr Keesing respond to Anne\'s poem and how did their relationship change afterwards?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'He took the joke in good spirit, read it to Anne\'s and other classes with his comments, allowed her to talk, and started making jokes himself.',
                'options' => [
                    ['He took the joke in good spirit, read it to classes, allowed her to talk, and began making jokes himself', true],
                    ['He suspended Anne from school for a month', false],
                    ['He confiscated her diary "Kitty"', false],
                    ['He assigned five more essays on the same topic', false],
                ],
            ],
            [
                'name' => 'In Robin Klein\'s poem "Amanda!", why are Stanzas 2, 4, and 6 written in parentheses?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'They represent Amanda\'s inner thoughts and imaginative escapes in contrast to the adult\'s commands outside brackets.',
                'options' => [
                    ['They represent Amanda\'s inner thoughts and imaginative escapes contrasting with adult commands', true],
                    ['They are footnotes added by a different author', false],
                    ['They are optional stanzas meant to be skipped', false],
                    ['They contain dictionary meanings of hard words', false],
                ],
            ],
            [
                'name' => 'What imaginative roles does Amanda adopt in the three bracketed stanzas of "Amanda!"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'She imagines being a mermaid drifting in a languid emerald sea, an orphan roaming streets patterning soft dust, and Rapunzel in a tranquil tower.',
                'options' => [
                    ['A mermaid in an emerald sea, an orphan roaming streets, and Rapunzel in a tranquil tower', true],
                    ['A pilot, a sailor, and a mountaineer', false],
                    ['A teacher, a librarian, and a poet', false],
                    ['A swan, a duckling, and a crow', false],
                ],
            ],
            [
                'name' => 'Why does Amanda say about being Rapunzel that she will "certainly never let down my bright hair"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'Unlike the fairy tale where hair lets someone climb up, she wants peaceful solitude in the tower without interruption.',
                'options' => [
                    ['She wants peaceful solitude without anyone climbing up or interrupting her', true],
                    ['Because her hair is too short to reach the ground', false],
                    ['Because she is afraid of losing her comb', false],
                    ['Because she wants to move out immediately', false],
                ],
            ],
            [
                'name' => 'What does "plunked down" mean in Anne\'s diary text?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Plunked down" means put down in a casual, heavy, or clumsy way.',
                'options' => [
                    ['Put down in a casual or clumsy way', true],
                    ['Lifted carefully with both hands', false],
                    ['Written neatly on parchment', false],
                    ['Hidden inside a locked box', false],
                ],
            ],
            [
                'name' => 'What does "old fogey" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'An "old fogey" is a person who is old-fashioned in ideas or habits.',
                'options' => [
                    ['An old-fashioned person', true],
                    ['A young student', false],
                    ['A witty poet', false],
                    ['A famous athlete', false],
                ],
            ],
            [
                'name' => 'What does "ingenuity" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Ingenuity" means cleverness, originality, and inventiveness.',
                'options' => [
                    ['Originality and inventiveness', true],
                    ['Laziness and boredom', false],
                    ['Strict obedience', false],
                    ['Quiet sadness', false],
                ],
            ],
            [
                'name' => 'What does "languid" mean in "Amanda!" ("a languid, emerald sea")?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Languid" means relaxed, slow-moving, and unhurried.',
                'options' => [
                    ['Relaxed or unhurried', true],
                    ['Rushing hurriedly', false],
                    ['Stormy and violent', false],
                    ['Bright and noisy', false],
                ],
            ],
            [
                'name' => 'What does "drifting" mean in "Amanda!"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Drifting" means moving slowly and gently along, carried by water or air.',
                'options' => [
                    ['Moving slowly along', true],
                    ['Jumping high in fear', false],
                    ['Running swiftly indoors', false],
                    ['Standing stiffly still', false],
                ],
            ],
            [
                'name' => 'What does "pattern" mean in "I pattern soft dust with my hushed, bare feet"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'Used as a verb, "pattern" means to make patterns or designs.',
                'options' => [
                    ['Make patterns or designs', true],
                    ['Sweep dust away cleanly', false],
                    ['Wash with rainwater', false],
                    ['Walk with heavy boots', false],
                ],
            ],
            [
                'name' => 'What does "tranquil" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Tranquil" means calm, quiet, and peaceful.',
                'options' => [
                    ['Calm and peaceful', true],
                    ['Noisy and crowded', false],
                    ['Angry and tense', false],
                    ['Dark and scary', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'Weekly Diary Entry: Which option shows concise, expressive, and natural diary style recording an event or feeling from the week?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Diary, Contractions, Compounds, Phrasal Verbs, Idioms, Wit & Imagination)',
                'solution' => 'A good diary entry includes date/time, warm personal voice, honest feelings, and brief reflection.',
                'options' => [
                    ['Friday, 15 Dec, 8 PM — Dear Diary, After losing the debate by one point, writing this out actually made me laugh at my nervous opening!', true],
                    ['To The Principal, Grant me leave for two days.', false],
                    ['NOTICE: Notebooks must be handed in tomorrow.', false],
                    ['Journal, log, memoir, ledger.', false],
                ],
            ],
            [
                'name' => 'Conversational Dialogue with Contractions: Which option naturally uses contracted forms (I\'m, don\'t, we\'ll, it\'s) in test-prep dialogue?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Diary, Contractions, Compounds, Phrasal Verbs, Idioms, Wit & Imagination)',
                'solution' => 'Natural spoken dialogue uses contractions like "I\'m", "don\'t", "we\'ll", and "it\'s" smoothly.',
                'options' => [
                    ['Rohan: "I\'m nervous about tomorrow\'s test." | Meera: "Don\'t worry—we\'ll revise together, and it\'s going to be fine!"', true],
                    ['Rohan: "I am nervous about tomorrow is test."', false],
                    ['Meera: "Do not worry—we willn\'t fail."', false],
                    ['Contractions are never used in dialogue.', false],
                ],
            ],
            [
                'name' => 'Compound Words in Sentences: Which option accurately uses Unit 4 compound words (heartbreaking, homesick, overdo, breakdown)?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Diary, Contractions, Compounds, Phrasal Verbs, Idioms, Wit & Imagination)',
                'solution' => '"Homesick", "heartbreaking", and "overdo" are all used accurately in context.',
                'options' => [
                    ['Feeling homesick during camp was heartbreaking at first, so our coach warned us not to overdo late-night packing.', true],
                    ['She ate a heartbreaking desk for lunch.', false],
                    ['Law-abiding means breaking rules happily.', false],
                    ['He daydreamed a notebook onto the floor.', false],
                ],
            ],
            [
                'name' => 'Phrasal Verbs in Sentences: Which option uses Unit 4 phrasal verbs (plunge in, get along with, make up for, move up) accurately?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Diary, Contractions, Compounds, Phrasal Verbs, Idioms, Wit & Imagination)',
                'solution' => '"Get along with", "plunge in", and "make up for" are used naturally and accurately.',
                'options' => [
                    ['I get along with my classmates, so let\'s plunge in early and revise extra to make up for yesterday\'s break.', true],
                    ['She handed in her quiet thoughts loudly.', false],
                    ['He calmed down the heavy notebook.', false],
                    ['They moved up the wooden desk into sky.', false],
                ],
            ],
            [
                'name' => 'Idioms with "Eye" or "Heart": Which option uses idioms accurately?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Diary, Contractions, Compounds, Phrasal Verbs, Idioms, Wit & Imagination)',
                'solution' => '"Caught my eye", "be all eyes", and "from the bottom of my heart" are all accurate idiomatic uses.',
                'options' => [
                    ['A bright pocket diary caught my eye at the shop. I thanked my friend from the bottom of my heart for listening.', true],
                    ['Her heart went out of her desk into the yard.', false],
                    ['Be up to your eyes means washing your face.', false],
                    ['A heart of stone means feeling deep pity.', false],
                ],
            ],
            [
                'name' => 'Anne & Mr Keesing\'s Wit: Which option explains how humour and cleverness turned punishment into mutual understanding?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Diary, Contractions, Compounds, Phrasal Verbs, Idioms, Wit & Imagination)',
                'solution' => 'Anne responded to repeated essay punishments with witty, respectful verse, prompting Mr Keesing to appreciate her humour and warm up toward her.',
                'options' => [
                    ['Instead of sulking or rebelling rudely, Anne used clever arguments and a witty poem, winning Mr Keesing\'s laughter and respect.', true],
                    ['Anne refused to do homework until Mr Keesing gave up.', false],
                    ['Mr Keesing never laughed or changed his opinion of Anne.', false],
                    ['Punishment always builds hatred without exception.', false],
                ],
            ],
            [
                'name' => 'Imagination vs. Instructions in "Amanda!": Which option explains how Amanda uses daydreams to cope with constant instructions?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Diary, Contractions, Compounds, Phrasal Verbs, Idioms, Wit & Imagination)',
                'solution' => 'Whenever nagged about posture, nails, or homework, Amanda escapes mentally into quiet, free worlds—as a mermaid, orphan, or Rapunzel.',
                'options' => [
                    ['Whenever constant scolding overwhelms her, Amanda retreats mentally into peaceful worlds—as a mermaid, orphan, or Rapunzel—to feel free and undisturbed.', true],
                    ['Amanda shouts back angrily at every instruction.', false],
                    ['Daydreams mean Amanda wants to copy fairy tales blindly.', false],
                    ['Adults in the poem never give any commands.', false],
                ],
            ],
            [
                'name' => 'Why People Keep Diaries: Which option best explains why putting thoughts on paper helps people reflect on emotions and experiences?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Diary, Contractions, Compounds, Phrasal Verbs, Idioms, Wit & Imagination)',
                'solution' => 'Paper listens patiently without judgement, helping writers untangle heavy feelings, preserve memories, and gain perspective.',
                'options' => [
                    ['Paper listens patiently without judgement—writing helps untangle heavy feelings, keep honest memories, and view setbacks with calmer humour.', true],
                    ['Diaries are only useful for famous authors.', false],
                    ['Writing honest thoughts makes feelings more confusing.', false],
                    ['Keeping a diary replaces talking to family forever.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'From the Diary of Anne Frank, Assessment',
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
