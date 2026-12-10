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

class Class8Chapter1WitAndWisdomSeeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("Wit and Wisdom, Assessment") under CBSE/NCERT -> Class 8 -> English -> Chapter 1: Wit and Wisdom.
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
            .'At a village fair, a clever storyteller noticed two neighbours arguing loudly over a missing brass bowl. '
            .'Instead of taking sides right away, he asked quiet questions about the path leading to the well and pointed out fresh mud prints near the garden gate. '
            .'Within minutes, the neighbours saw how a stray calf had wandered across the yard, ending their quarrel with shared laughter.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'Meera\'s aunt had a small courtyard filled with smooth river stones, terracotta pots, and tiny mint plants tucked between bricks. '
            .'While some visitors expected rows of tall roses, Meera enjoyed watching how sunlight glinted off the pebbles and how her aunt cared for every small sprout. '
            .'To Meera, the courtyard showed that beauty can be simple, thoughtful, and different from what others expect.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'What were the two neighbours arguing about at the village fair?',
                'description' => $passage1,
                'solution' => 'The two neighbours were arguing loudly over a missing brass bowl.',
                'options' => [
                    ['A missing brass bowl', true],
                    ['A lost wooden cart', false],
                    ['A broken garden fence', false],
                    ['A bundle of silk cloth', false],
                ],
            ],
            [
                'name' => 'What did the storyteller do instead of taking sides immediately?',
                'description' => $passage1,
                'solution' => 'He asked quiet questions about the path leading to the well and pointed out fresh mud prints.',
                'options' => [
                    ['He asked quiet questions about the path to the well and pointed out fresh mud prints', true],
                    ['He shouted louder than both neighbours until they stopped', false],
                    ['He bought a new brass bowl from a nearby stall', false],
                    ['He walked away from the village fair at once', false],
                ],
            ],
            [
                'name' => 'Which clues helped reveal what had actually happened?',
                'description' => $passage1,
                'solution' => 'Fresh mud prints near the garden gate revealed that a stray calf had wandered across the yard.',
                'options' => [
                    ['Fresh mud prints near the garden gate', true],
                    ['A torn piece of red ribbon on a tree', false],
                    ['Loud thunder and heavy rain over the well', false],
                    ['An unsigned letter left on a wooden table', false],
                ],
            ],
            [
                'name' => 'How did the argument end?',
                'description' => $passage1,
                'solution' => 'Seeing that a stray calf had wandered across the yard, they ended their quarrel with shared laughter.',
                'options' => [
                    ['With shared laughter once they saw a stray calf had wandered across the yard', true],
                    ['With both neighbours refusing to speak for a year', false],
                    ['With the storyteller calling the village guard', false],
                    ['With everyone leaving the fair in anger', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Fresh _______ prints near the garden gate helped solve the confusion.',
                'description' => $passage1,
                'solution' => 'The passage mentions "fresh mud prints near the garden gate".',
                'options' => [
                    ['mud', true],
                    ['chalk', false],
                    ['ink', false],
                    ['snow', false],
                ],
            ],
            [
                'name' => 'True or False: The storyteller shouted at both neighbours until they left the fair.',
                'description' => $passage1,
                'solution' => 'False. He asked quiet questions and pointed out clues calmly.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'What items were arranged in Meera\'s aunt\'s courtyard?',
                'description' => $passage2,
                'solution' => 'The courtyard held smooth river stones, terracotta pots, and tiny mint plants tucked between bricks.',
                'options' => [
                    ['Smooth river stones, terracotta pots, and tiny mint plants between bricks', true],
                    ['Rows of tall roses and marble statues', false],
                    ['Plastic chairs and colourful neon lights', false],
                    ['Stacked wooden crates and bicycle wheels', false],
                ],
            ],
            [
                'name' => 'What did some visitors expect to see instead?',
                'description' => $passage2,
                'solution' => 'Some visitors expected rows of tall roses.',
                'options' => [
                    ['Rows of tall roses', true],
                    ['A deep swimming pool', false],
                    ['A vegetable market stall', false],
                    ['Large banyan trees', false],
                ],
            ],
            [
                'name' => 'What did Meera enjoy observing in the courtyard?',
                'description' => $passage2,
                'solution' => 'Meera enjoyed watching sunlight glint off the pebbles and how her aunt cared for every small sprout.',
                'options' => [
                    ['Sunlight glinting off pebbles and her aunt caring for every small sprout', true],
                    ['Stray calves wandering through the garden gate', false],
                    ['Visitors complaining about the lack of tall roses', false],
                    ['Workers painting the courtyard bricks bright blue', false],
                ],
            ],
            [
                'name' => 'What lesson did Meera draw from the courtyard?',
                'description' => $passage2,
                'solution' => 'She saw that beauty can be simple, thoughtful, and different from what others expect.',
                'options' => [
                    ['Beauty can be simple, thoughtful, and different from what others expect', true],
                    ['Only expensive flowers deserve care and attention', false],
                    ['Every garden should copy the neighbour\'s yard', false],
                    ['Small plants cannot grow near river stones', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: Why does Meera appreciate her aunt\'s courtyard?',
                'description' => $passage2,
                'solution' => 'Meera appreciates it because it shows an original, caring approach to simple things.',
                'options' => [
                    ['It shows an original, caring approach to simple things', true],
                    ['It has no plants or stones at all', false],
                    ['It copies every neighbour\'s garden identically', false],
                    ['It keeps all sunlight out of the house', false],
                ],
            ],
            [
                'name' => 'True or False: Meera\'s aunt ignored the tiny mint plants between the bricks.',
                'description' => $passage2,
                'solution' => 'False. Her aunt cared for every small sprout in the courtyard.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section B — Grammar & Vocabulary (Q13-Q42)
            [
                'name' => 'Fill in the sound word: A soft _______ of excitement spread through the hall when the results were announced.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SOUND WORDS & COMPOUND WORDS',
                'solution' => '"Murmur" describes a soft, low, continuous sound of voices.',
                'options' => [
                    ['murmur', true],
                    ['rattle', false],
                    ['clang', false],
                    ['crash', false],
                ],
            ],
            [
                'name' => 'Fill in the sound word: The heavy wooden box hit the floor with a dull _______.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SOUND WORDS & COMPOUND WORDS',
                'solution' => '"Thud" is the dull, heavy sound of something solid hitting a surface.',
                'options' => [
                    ['thud', true],
                    ['snickers', false],
                    ['chirp', false],
                    ['whistle', false],
                ],
            ],
            [
                'name' => 'Choose the fitting sound word: She _______ with relief after finishing the exam.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SOUND WORDS & COMPOUND WORDS',
                'solution' => '"Sighed" fits letting out a long breath of relief.',
                'options' => [
                    ['sighed', true],
                    ['gasped', false],
                    ['barked', false],
                    ['clattered', false],
                ],
            ],
            [
                'name' => 'Choose the fitting sound word: The wind made the loose windowpanes _______ softly.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SOUND WORDS & COMPOUND WORDS',
                'solution' => 'Loose glass or wooden panes "rattle" when shaken by wind.',
                'options' => [
                    ['rattle', true],
                    ['roared', false],
                    ['hummed', false],
                    ['giggled', false],
                ],
            ],
            [
                'name' => 'Form a compound word from "quick" + "witted":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SOUND WORDS & COMPOUND WORDS',
                'solution' => '"Quick-witted" is a hyphenated compound adjective meaning clever and fast-thinking.',
                'options' => [
                    ['quick-witted', true],
                    ['quicked-wit', false],
                    ['wittedquick', false],
                    ['quickness-wit', false],
                ],
            ],
            [
                'name' => 'Form a compound word from "common" + "sense":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SOUND WORDS & COMPOUND WORDS',
                'solution' => '"Common sense" is an open compound noun meaning sound practical judgement.',
                'options' => [
                    ['common sense', true],
                    ['commonsensing', false],
                    ['sensecommon', false],
                    ['commoned-sense', false],
                ],
            ],
            [
                'name' => 'Identify the type of compound word for "sunlight":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SOUND WORDS & COMPOUND WORDS',
                'solution' => '"Sunlight" joins two words without a space or hyphen, so it is a closed compound.',
                'options' => [
                    ['closed compound', true],
                    ['hyphenated compound', false],
                    ['open compound', false],
                    ['proper noun', false],
                ],
            ],
            [
                'name' => 'Identify the type of compound word for "well-planned":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SOUND WORDS & COMPOUND WORDS',
                'solution' => '"Well-planned" uses a hyphen to link the two words, so it is a hyphenated compound.',
                'options' => [
                    ['hyphenated compound', true],
                    ['closed compound', false],
                    ['open compound', false],
                    ['collective noun', false],
                ],
            ],

            // Conditional If Clauses & Modal Verbs (Q21-Q26)
            [
                'name' => 'Complete the sentence: If you practice regularly, you _______ improve quickly.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: CONDITIONAL IF CLAUSES & MODAL VERBS',
                'solution' => 'First conditional (real/possible future): If + simple present, ... "will" + base verb.',
                'options' => [
                    ['will', true],
                    ['would have', false],
                    ['had', false],
                    ['were', false],
                ],
            ],
            [
                'name' => 'Complete the sentence: If I had a time machine, I _______ visit ancient libraries.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: CONDITIONAL IF CLAUSES & MODAL VERBS',
                'solution' => 'Second conditional (imaginary present): If + simple past, ... "would" + base verb.',
                'options' => [
                    ['would', true],
                    ['will', false],
                    ['shall have', false],
                    ['am', false],
                ],
            ],
            [
                'name' => 'Complete the sentence: If she had checked the map earlier, she _______ not have missed the turn.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: CONDITIONAL IF CLAUSES & MODAL VERBS',
                'solution' => 'Third conditional (past unreal): If + past perfect, ... "would" + have + past participle.',
                'options' => [
                    ['would', true],
                    ['will', false],
                    ['can', false],
                    ['shall', false],
                ],
            ],
            [
                'name' => 'Identify the "if" clause in: "If it rains tomorrow, we will stay indoors."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: CONDITIONAL IF CLAUSES & MODAL VERBS',
                'solution' => '"If it rains tomorrow" states the condition and is the "if" clause.',
                'options' => [
                    ['If it rains tomorrow', true],
                    ['we will stay indoors', false],
                    ['stay indoors', false],
                    ['tomorrow, we will', false],
                ],
            ],
            [
                'name' => 'Choose the modal verb showing advice or suggestion: You _______ listen carefully before answering.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: CONDITIONAL IF CLAUSES & MODAL VERBS',
                'solution' => '"Should" expresses advice or a helpful suggestion.',
                'options' => [
                    ['should', true],
                    ['might', false],
                    ['could not', false],
                    ['would not', false],
                ],
            ],
            [
                'name' => 'Choose the modal verb showing ability: He _______ solve difficult riddles in seconds.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: CONDITIONAL IF CLAUSES & MODAL VERBS',
                'solution' => '"Can" expresses present ability.',
                'options' => [
                    ['can', true],
                    ['must', false],
                    ['should', false],
                    ['might', false],
                ],
            ],

            // Word Play, Letter-Change & Unit Knowledge Checks (Q27-Q42)
            [
                'name' => 'Replace the first letter of "nice" to form a word meaning cut into small pieces:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: WORD PLAY, LETTER-CHANGE & UNIT KNOWLEDGE',
                'solution' => 'Changing "n" to "d" in "nice" forms "dice", which means to cut food into small cubes.',
                'options' => [
                    ['dice', true],
                    ['vice', false],
                    ['mice', false],
                    ['rice', false],
                ],
            ],
            [
                'name' => 'Replace the first letter of "soil" to form a word meaning a length of wire wound in a circle:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: WORD PLAY, LETTER-CHANGE & UNIT KNOWLEDGE',
                'solution' => 'Changing "s" to "c" in "soil" forms "coil".',
                'options' => [
                    ['coil', true],
                    ['foil', false],
                    ['boil', false],
                    ['toil', false],
                ],
            ],
            [
                'name' => 'In "The Wit That Won Hearts", who ruled the Vijayanagara Empire during its Golden Era?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: WORD PLAY, LETTER-CHANGE & UNIT KNOWLEDGE',
                'solution' => 'King Krishnadeva Raya ruled the Vijayanagara Empire during its Golden Era.',
                'options' => [
                    ['King Krishnadeva Raya', true],
                    ['King of Ujjain', false],
                    ['Emperor Ashoka', false],
                    ['King Vikramaditya', false],
                ],
            ],
            [
                'name' => 'Who helped Queen Thirumalambal resolve her misunderstanding with the king using wit?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: WORD PLAY, LETTER-CHANGE & UNIT KNOWLEDGE',
                'solution' => 'Tenali Ramakrishna used clever wit to resolve the misunderstanding between the king and queen.',
                'options' => [
                    ['Tenali Ramakrishna', true],
                    ['Ram Datt', false],
                    ['Har Datt', false],
                    ['Reginald Arkell', false],
                ],
            ],
            [
                'name' => 'In "Wisdom Paves the Way", which young man deduced from three distinct footmarks and one faint print that the camel was lame?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: WORD PLAY, LETTER-CHANGE & UNIT KNOWLEDGE',
                'solution' => 'Ram Datt noticed three deep footmarks and one faint print, deducing the camel was lame.',
                'options' => [
                    ['Ram Datt', true],
                    ['Dev Datt', false],
                    ['Shiv Datt', false],
                    ['Har Datt', false],
                ],
            ],
            [
                'name' => 'Which young man deduced the camel had a short tail from small mosquito-bite blood specks?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: WORD PLAY, LETTER-CHANGE & UNIT KNOWLEDGE',
                'solution' => 'Har Datt noticed drops of blood from mosquito bites and deduced the camel had a short tail.',
                'options' => [
                    ['Har Datt', true],
                    ['Shiv Datt', false],
                    ['Ram Datt', false],
                    ['Dev Datt', false],
                ],
            ],
            [
                'name' => 'In a pun, what creates humour?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: WORD PLAY, LETTER-CHANGE & UNIT KNOWLEDGE',
                'solution' => 'A pun creates humour by playing on words with double or multiple meanings or similar sounds.',
                'options' => [
                    ['A word or phrase playing on double or multiple meanings', true],
                    ['A strict list of historical dates', false],
                    ['Repeating the same adjective ten times', false],
                    ['Writing without any punctuation marks', false],
                ],
            ],
            [
                'name' => 'How many lines does a limerick have?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: WORD PLAY, LETTER-CHANGE & UNIT KNOWLEDGE',
                'solution' => 'A limerick is a humorous five-line poem with an AABBA rhyme scheme.',
                'options' => [
                    ['Five lines', true],
                    ['Ten lines', false],
                    ['Two lines', false],
                    ['Fourteen lines', false],
                ],
            ],
            [
                'name' => 'Choose the modal verb showing necessity or obligation: Students _______ follow safety rules in the lab.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: WORD PLAY, LETTER-CHANGE & UNIT KNOWLEDGE',
                'solution' => '"Must" expresses strong necessity or obligation.',
                'options' => [
                    ['must', true],
                    ['might', false],
                    ['could', false],
                    ['may', false],
                ],
            ],
            [
                'name' => 'Choose the modal verb showing possibility: It _______ rain later this evening.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: WORD PLAY, LETTER-CHANGE & UNIT KNOWLEDGE',
                'solution' => '"Might" expresses possibility.',
                'options' => [
                    ['might', true],
                    ['shall', false],
                    ['must', false],
                    ['ought', false],
                ],
            ],
            [
                'name' => 'Who wrote the poem "A Concrete Example"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: WORD PLAY, LETTER-CHANGE & UNIT KNOWLEDGE',
                'solution' => 'Reginald Arkell wrote the humorous poem "A Concrete Example".',
                'options' => [
                    ['Reginald Arkell', true],
                    ['Toru Dutt', false],
                    ['Sarojini Naidu', false],
                    ['Edna St. Vincent Millay', false],
                ],
            ],
            [
                'name' => 'What is a herbarium?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: WORD PLAY, LETTER-CHANGE & UNIT KNOWLEDGE',
                'solution' => 'A herbarium is a collection of preserved or pressed plant specimens used for study.',
                'options' => [
                    ['A collection of preserved or pressed plant samples for study', true],
                    ['A traditional wooden musical instrument', false],
                    ['A stone bridge over a village stream', false],
                    ['A book of humorous five-line poems', false],
                ],
            ],
            [
                'name' => 'In a narrative essay, which point of view is commonly used for personal experience?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: WORD PLAY, LETTER-CHANGE & UNIT KNOWLEDGE',
                'solution' => 'Personal narrative essays commonly use the first-person point of view ("I" / "my").',
                'options' => [
                    ['First person ("I" / "my")', true],
                    ['Third-person recipe format', false],
                    ['Dictionary entry format', false],
                    ['Notice board heading only', false],
                ],
            ],
            [
                'name' => 'When asking a "Yes/No" question in English, what intonation is typically used at the end?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: WORD PLAY, LETTER-CHANGE & UNIT KNOWLEDGE',
                'solution' => 'Yes/No questions typically end with a rising tone (rising intonation).',
                'options' => [
                    ['Rising tone', true],
                    ['Falling tone', false],
                    ['Monotone whisper', false],
                    ['Silent pause', false],
                ],
            ],
            [
                'name' => 'When asking a "-Wh" question (like Where or Why), what intonation is typically used at the end?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: WORD PLAY, LETTER-CHANGE & UNIT KNOWLEDGE',
                'solution' => 'Wh- questions typically end with a falling tone (falling intonation).',
                'options' => [
                    ['Falling tone', true],
                    ['Rising tone', false],
                    ['Singing tone', false],
                    ['Shouting tone', false],
                ],
            ],
            [
                'name' => 'What does "scrutinise" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: WORD PLAY, LETTER-CHANGE & UNIT KNOWLEDGE',
                'solution' => '"Scrutinise" means to examine or inspect something very carefully in detail.',
                'options' => [
                    ['Examine carefully in detail', true],
                    ['Ignore without looking', false],
                    ['Throw away carelessly', false],
                    ['Guess without checking', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'Narrative Essay: Which option best opens a first-person narrative essay on teamwork or kindness with a clear turning point and lesson?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Narrative Essay, Notice, Limerick, Compound Words, Conditionals, Modals, Puns & Wisdom)',
                'solution' => 'A strong personal narrative uses first person ("I"), sets the scene, describes a challenge and turning point, and states a clear lesson.',
                'options' => [
                    ['When our science model broke before the fair, I panicked until my teammates stepped in. Sharing tasks calmly saved our project and taught me true teamwork.', true],
                    ['Teamwork is a noun. It has eight letters.', false],
                    ['To The Principal, Grant me leave for two days.', false],
                    ['Step 1: Boil water. Step 2: Add tea leaves.', false],
                ],
            ],
            [
                'name' => 'Notice Writing: Which option shows the complete elements of a school notice for Grades 6–8?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Narrative Essay, Notice, Limerick, Compound Words, Conditionals, Modals, Puns & Wisdom)',
                'solution' => 'A proper school notice states the heading NOTICE, target audience, event, date, time, venue, and contact person.',
                'options' => [
                    ['NOTICE — Herb Garden Inauguration (Grades 6–8): Join us on 18 Dec at 9:00 AM in the East Courtyard. Contact Ms. Rao, Eco Club.', true],
                    ['Hey friends, come to the garden sometime next week maybe!', false],
                    ['Dear Diary, Today we planted mint in terracotta pots.', false],
                    ['Once upon a time there was a clever storyteller.', false],
                ],
            ],
            [
                'name' => 'Limerick: Which option follows the five-line AABBA limerick form with a humorous twist?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Narrative Essay, Notice, Limerick, Compound Words, Conditionals, Modals, Puns & Wisdom)',
                'solution' => 'A limerick has five lines rhyming AABBA with a lively rhythm and a funny ending.',
                'options' => [
                    ['A clever young student named Ray / Built a clock out of pebbles and clay / When it chimed at midday / All the crows flew away / And the clock walked outside for a play!', true],
                    ['Roses are red and violets are blue.', false],
                    ['If it rains tomorrow, we will stay inside the classroom.', false],
                    ['Wisdom means using knowledge carefully in daily life.', false],
                ],
            ],
            [
                'name' => 'Compound Words in Context: Which option naturally uses three compound words in sentences?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Narrative Essay, Notice, Limerick, Compound Words, Conditionals, Modals, Puns & Wisdom)',
                'solution' => '"Bookshop", "well-planned", and "sunlight" are used accurately and naturally.',
                'options' => [
                    ['We visited a quiet bookshop before noon. Our well-planned trip ended in warm sunlight on the garden bench.', true],
                    ['The quick-witted bookshop ate common sense for lunch.', false],
                    ['She walked sunlight into a household well-planned.', false],
                    ['Cats and dogs ran down the street.', false],
                ],
            ],
            [
                'name' => 'Conditional If Clauses: Which option shows all three conditionals (future real, imaginary present, past unreal) correctly?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Narrative Essay, Notice, Limerick, Compound Words, Conditionals, Modals, Puns & Wisdom)',
                'solution' => '"If you study, you will pass" (Type 1), "If I were a bird, I would fly" (Type 2), and "If he had hurried, he would have caught..." (Type 3) are all accurate.',
                'options' => [
                    ['If you study, you will succeed. If I had wings, I would soar. If he had left early, he would have caught the bus.', true],
                    ['If you studied, you will succeed tomorrow. If I have wings, I would flew.', false],
                    ['If he had left early, he will caught the bus.', false],
                    ['If it will rain, we stayed indoors yesterday.', false],
                ],
            ],
            [
                'name' => 'Modal Verbs: Which option accurately uses modal verbs to express ability, advice, and possibility?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Narrative Essay, Notice, Limerick, Compound Words, Conditionals, Modals, Puns & Wisdom)',
                'solution' => '"Can" shows ability, "should" shows advice, and "might" shows possibility.',
                'options' => [
                    ['Riya can solve tough puzzles quickly. You should check every clue calmly. It might rain before evening.', true],
                    ['Riya musts solve puzzles. You cans check clues. It mights rain.', false],
                    ['He can to swim fast. We shoulds listen carefully.', false],
                    ['She mighted visit the library yesterday.', false],
                ],
            ],
            [
                'name' => 'Word Play / Pun: Which option uses a pun (a humorous play on words with double meanings)?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Narrative Essay, Notice, Limerick, Compound Words, Conditionals, Modals, Puns & Wisdom)',
                'solution' => 'Playing on "write" / "right" and "sheets" (blankets vs. paper) creates classic pun humour.',
                'options' => [
                    ['I tried to catch some fog earlier, but I mist! A bicycle cannot stand on its own because it is two-tired.', true],
                    ['The brass bowl was missing from the kitchen shelf.', false],
                    ['Tenali Ramakrishna spoke politely to the king and queen.', false],
                    ['Please bring a pencil and notebook to class.', false],
                ],
            ],
            [
                'name' => 'Wisdom vs. Knowledge: Which option best explains the difference between knowledge and wisdom with an example?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Narrative Essay, Notice, Limerick, Compound Words, Conditionals, Modals, Puns & Wisdom)',
                'solution' => 'Knowledge is knowing facts, while wisdom is applying those facts thoughtfully and fairly in real situations.',
                'options' => [
                    ['Knowledge is knowing facts, like memorising road rules, while wisdom is using judgement to pause calmly and act fairly when a problem arises.', true],
                    ['Knowledge and wisdom mean the exact same thing with no difference.', false],
                    ['Wisdom means forgetting everything you read in books.', false],
                    ['Knowledge is only useful in science labs, never in daily life.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Wit and Wisdom, Assessment',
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
