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

class Class10Chapter4AnneFrankAssessment1Seeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("From the Diary of Anne Frank, Assessment-1") under CBSE/NCERT -> Class 10 -> English -> Chapter 4: From the Diary of Anne Frank.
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
            .'During exam week, Tariq kept a short evening note beside his desk to remind himself what had gone smoothly and what needed revision the next morning. '
            .'Seeing his progress on paper calmed his nerves far better than worrying alone in silence. '
            .'By the end of the week, his short notes had turned into a helpful study habit.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'At the edge of a quiet courtyard, a young boy watched swallows dart between rooftops while bells rang from a nearby clock tower. '
            .'Though he had chores waiting indoors, he lingered for a few minutes to enjoy the cool breeze and open sky. '
            .'Stepping back inside with a lighter step, he finished his tasks cheerfully.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'Where did Tariq keep a short evening note during exam week, and what did he record?',
                'description' => $passage1,
                'solution' => 'He kept it beside his desk to record what had gone smoothly and what needed revision the next morning.',
                'options' => [
                    ['Beside his desk; what had gone smoothly and what needed revision the next morning', true],
                    ['Inside his school bag; lists of weekend cricket matches', false],
                    ['Under his pillow; poems about summer holidays', false],
                    ['On the dining table; grocery lists for his family', false],
                ],
            ],
            [
                'name' => 'How did seeing his progress on paper help Tariq?',
                'description' => $passage1,
                'solution' => 'Seeing his progress on paper calmed his nerves far better than worrying alone in silence.',
                'options' => [
                    ['It calmed his nerves far better than worrying alone in silence', true],
                    ['It made him forget everything he had studied', false],
                    ['It caused him to skip his next morning revision', false],
                    ['It increased his anxiety during exam week', false],
                ],
            ],
            [
                'name' => 'What did his short notes become by the end of the week?',
                'description' => $passage1,
                'solution' => 'By the end of the week, his short notes had turned into a helpful study habit.',
                'options' => [
                    ['A helpful study habit', true],
                    ['A published hardcover book', false],
                    ['A long essay for his principal', false],
                    ['A pile of discarded scrap paper', false],
                ],
            ],
            [
                'name' => 'When did Tariq write these short notes?',
                'description' => $passage1,
                'solution' => 'He kept a short evening note during exam week.',
                'options' => [
                    ['In the evening during exam week', true],
                    ['Early on Sunday mornings', false],
                    ['During lunch break at school', false],
                    ['Once a year before summer break', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Seeing his progress on paper calmed his nerves far better than worrying alone in _______.',
                'description' => $passage1,
                'solution' => 'The passage states: "than worrying alone in silence."',
                'options' => [
                    ['silence', true],
                    ['public', false],
                    ['hurry', false],
                    ['anger', false],
                ],
            ],
            [
                'name' => 'True or False: Tariq stopped writing notes after the first day because they made him more anxious.',
                'description' => $passage1,
                'solution' => 'False. They calmed his nerves and turned into a helpful study habit by the end of the week.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'What did the young boy watch at the edge of the quiet courtyard, and what rang nearby?',
                'description' => $passage2,
                'solution' => 'He watched swallows dart between rooftops while bells rang from a nearby clock tower.',
                'options' => [
                    ['Swallows darting between rooftops; bells ringing from a nearby clock tower', true],
                    ['Falcons gliding over cliffs; sirens sounding from a harbour', false],
                    ['Sparrows hopping on a wall; drums beating in a market', false],
                    ['Butterflies resting on roses; whistles blowing at a station', false],
                ],
            ],
            [
                'name' => 'Why did the boy linger for a few minutes despite having chores waiting indoors?',
                'description' => $passage2,
                'solution' => 'He lingered for a few minutes to enjoy the cool breeze and open sky.',
                'options' => [
                    ['To enjoy the cool breeze and open sky', true],
                    ['To avoid doing his chores forever', false],
                    ['To wait for a friend to bring a kite', false],
                    ['To escape a loud argument indoors', false],
                ],
            ],
            [
                'name' => 'How did he return indoors, and how did he finish his tasks?',
                'description' => $passage2,
                'solution' => 'Stepping back inside with a lighter step, he finished his tasks cheerfully.',
                'options' => [
                    ['With a lighter step; finished his tasks cheerfully', true],
                    ['Reluctantly; left his chores half-done', false],
                    ['Angrily; rushed through them carelessly', false],
                    ['Sleepily; fell asleep before finishing', false],
                ],
            ],
            [
                'name' => 'What kind of courtyard was it?',
                'description' => $passage2,
                'solution' => 'The passage describes it as a "quiet courtyard".',
                'options' => [
                    ['A quiet courtyard', true],
                    ['A crowded market courtyard', false],
                    ['A noisy schoolyard', false],
                    ['A snowy mountain courtyard', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: What is the central idea of this passage?',
                'description' => $passage2,
                'solution' => 'A short pause in the open air can restore cheerfulness before completing everyday duties.',
                'options' => [
                    ['A short pause in the open air can restore cheerfulness before completing everyday duties', true],
                    ['Swallows build nests inside clock towers', false],
                    ['The boy refused to do any chores', false],
                    ['Chores are always impossible to finish cheerfully', false],
                ],
            ],
            [
                'name' => 'True or False: The boy stayed outside all day and left his chores undone.',
                'description' => $passage2,
                'solution' => 'False. He lingered only for a few minutes, stepped back inside, and finished his tasks cheerfully.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section B — Grammar & Vocabulary (Q13-Q42)
            [
                'name' => 'Match "diary" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PERSONAL RECORDS & IDIOMS',
                'solution' => 'A "diary" is a book with a separate space or page for each day to record thoughts, feelings, and events.',
                'options' => [
                    ['a book with a space/page for each day for thoughts, feelings, and events', true],
                    ['a printed dictionary of synonyms', false],
                    ['a school attendance sheet', false],
                    ['a railway timetable', false],
                ],
            ],
            [
                'name' => 'Match "convincing argument" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PERSONAL RECORDS & IDIOMS',
                'solution' => 'A "convincing argument" is a statement or reason made persuasively so that people believe it.',
                'options' => [
                    ['a statement made so that people believe it', true],
                    ['an angry quarrel', false],
                    ['a sudden joke', false],
                    ['a silent stare', false],
                ],
            ],
            [
                'name' => 'Match "inherited traits" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PERSONAL RECORDS & IDIOMS',
                'solution' => '"Inherited traits" are qualities or characteristics passed on from parents.',
                'options' => [
                    ['qualities passed on from parents', true],
                    ['clothes bought in a shop', false],
                    ['skills taught only at school', false],
                    ['habits learned from strangers', false],
                ],
            ],
            [
                'name' => 'Match "not to lose heart" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PERSONAL RECORDS & IDIOMS',
                'solution' => '"Not to lose heart" means not to give up hope, confidence, or courage.',
                'options' => [
                    ['not to give up hope or courage', true],
                    ['to forget one\'s lessons', false],
                    ['to fall asleep early', false],
                    ['to run slowly', false],
                ],
            ],
            [
                'name' => 'Match "for ages" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PERSONAL RECORDS & IDIOMS',
                'solution' => '"For ages" is an informal expression meaning for a very long time.',
                'options' => [
                    ['for a very long time', true],
                    ['for two seconds', false],
                    ['never again', false],
                    ['yesterday morning', false],
                ],
            ],
            [
                'name' => 'Match "laugh ourselves silly" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PERSONAL RECORDS & IDIOMS',
                'solution' => '"Laugh ourselves silly" means to laugh uncontrollably until feeling giddy or exhausted.',
                'options' => [
                    ['laugh uncontrollably until feeling giddy/exhausted', true],
                    ['cry loudly in fear', false],
                    ['sit in total silence', false],
                    ['speak politely', false],
                ],
            ],
            [
                'name' => 'Match "he\'d had enough" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PERSONAL RECORDS & IDIOMS',
                'solution' => '"He\'d had enough" means he had lost patience and reached his limit.',
                'options' => [
                    ['he had lost patience and reached his limit', true],
                    ['he had eaten a big meal', false],
                    ['he had found a new book', false],
                    ['he had won a race', false],
                ],
            ],
            [
                'name' => 'Match "can\'t bring myself to" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PERSONAL RECORDS & IDIOMS',
                'solution' => '"Can\'t bring myself to" means cannot force oneself emotionally to do something.',
                'options' => [
                    ['cannot force myself emotionally to do something', true],
                    ['carry something easily', false],
                    ['run swiftly outdoors', false],
                    ['forget a date', false],
                ],
            ],

            // Compound Words, Phrasal Verbs, Idioms & Contractions (Q21-Q28)
            [
                'name' => 'Match the compound word "homesick" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COMPOUND WORDS, PHRASAL VERBS & IDIOMS',
                'solution' => '"Homesick" means experiencing a longing for home and family when away.',
                'options' => [
                    ['missing home and family very much', true],
                    ['feeling unwell at school only', false],
                    ['staying indoors on Sundays', false],
                    ['building a wooden house', false],
                ],
            ],
            [
                'name' => 'Match the compound word "blockhead" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COMPOUND WORDS, PHRASAL VERBS & IDIOMS',
                'solution' => '"Blockhead" is an informal word for a very stupid or foolish person.',
                'options' => [
                    ['an informal word for a very stupid person', true],
                    ['a wooden toy block', false],
                    ['a clever writer', false],
                    ['a classroom leader', false],
                ],
            ],
            [
                'name' => 'Match the compound word "overdo" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COMPOUND WORDS, PHRASAL VERBS & IDIOMS',
                'solution' => '"Overdo" means to do, use, or carry something to an excessive degree.',
                'options' => [
                    ['do something to an excessive degree', true],
                    ['finish early with care', false],
                    ['skip a task completely', false],
                    ['tidy a desk neatly', false],
                ],
            ],
            [
                'name' => 'Match the compound word "output" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COMPOUND WORDS, PHRASAL VERBS & IDIOMS',
                'solution' => '"Output" means something produced by a person, machine, or organisation.',
                'options' => [
                    ['something produced by a person, machine, or organisation', true],
                    ['an electric power plug', false],
                    ['a school doorway', false],
                    ['an outdoor game', false],
                ],
            ],
            [
                'name' => 'Match the phrasal verb "make up for" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COMPOUND WORDS, PHRASAL VERBS & IDIOMS',
                'solution' => '"Make up for" means to compensate for a loss, fault, or missed effort.',
                'options' => [
                    ['compensate for something', true],
                    ['invent a fictional story', false],
                    ['leave a classroom', false],
                    ['stay indoors', false],
                ],
            ],
            [
                'name' => 'In "before/in front of sb\'s (very) eyes", what does the idiom mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COMPOUND WORDS, PHRASAL VERBS & IDIOMS',
                'solution' => 'It means directly in someone\'s presence or sight.',
                'options' => [
                    ['in someone\'s direct presence or sight', true],
                    ['with eyes tightly closed', false],
                    ['far out of view', false],
                    ['in a daydream', false],
                ],
            ],
            [
                'name' => 'In "close/dear to heart", what does the idiom mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COMPOUND WORDS, PHRASAL VERBS & IDIOMS',
                'solution' => '"Close/dear to heart" means deeply loved, cherished, and important to someone.',
                'options' => [
                    ['deeply loved and important to someone', true],
                    ['located on the left side', false],
                    ['forgotten quickly', false],
                    ['cruel and unfeeling', false],
                ],
            ],
            [
                'name' => 'In "have a heart of stone", what does the idiom mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COMPOUND WORDS, PHRASAL VERBS & IDIOMS',
                'solution' => '"Have a heart of stone" means to be cruel, unfeeling, or unsympathetic.',
                'options' => [
                    ['be cruel, unfeeling, or unsympathetic', true],
                    ['collect smooth pebbles', false],
                    ['show warm sympathy', false],
                    ['be brave in danger', false],
                ],
            ],

            // Unit Knowledge & Poetic Devices Checks (Q29-Q42)
            [
                'name' => 'Why were Anne\'s classmates "quaking in its boots" on Saturday, 20 June 1942?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'They were terrified about the upcoming teachers\' meeting deciding who would move up to the next form and who would be kept back.',
                'options' => [
                    ['Because of the teachers\' meeting deciding who would move up and who would be kept back', true],
                    ['Because of a fire drill in the school courtyard', false],
                    ['Because a thunderstorm broke the classroom windows', false],
                    ['Because everyone had forgotten their notebooks', false],
                ],
            ],
            [
                'name' => 'What did Anne say about Grandma and her 1942 birthday, and how did she remember Mrs Kuperus?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'She loved Grandma deeply and lit a candle for her in 1942 to make up for 1941\'s quiet birthday; she and headmistress Mrs Kuperus were both in tears at their sixth-form farewell.',
                'options' => [
                    ['She lit a candle for Grandma in 1942; she and Mrs Kuperus were both in tears at the sixth-form farewell', true],
                    ['She forgot Grandma\'s birthday and disliked Mrs Kuperus', false],
                    ['She refused to celebrate her 1942 birthday at all', false],
                    ['She wrote an angry poem about her headmistress', false],
                ],
            ],
            [
                'name' => 'Why did Anne think her diary would be different from ordinary factual diaries?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'She wanted to treat "Kitty" as a trusted imaginary friend rather than merely jotting down bare facts.',
                'options' => [
                    ['She wanted to treat "Kitty" as a trusted friend rather than merely jotting down bare facts', true],
                    ['She planned to write it entirely in invisible ink', false],
                    ['She filled every page with mathematics tables', false],
                    ['She intended to read it aloud at morning assembly', false],
                ],
            ],
            [
                'name' => 'In what language was Anne Frank\'s diary originally written, and how did it become famous?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'Originally written in Dutch; after World War II, her father Otto Frank had it published and it was translated into many languages.',
                'options' => [
                    ['Originally in Dutch; published by her father Otto Frank after WWII and translated worldwide', true],
                    ['Originally in French; discovered in a library in 1990', false],
                    ['Originally in English; printed while she was in school', false],
                    ['Originally in Latin; kept private forever', false],
                ],
            ],
            [
                'name' => 'In "Amanda!", what kinds of instructions and scoldings does the adult speaker give Amanda?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'Stop biting nails, hunching shoulders, and slouching; finish homework, tidy room, clean shoes; avoid chocolate; look when spoken to; stop sulking.',
                'options' => [
                    ['Stop biting nails/slouching; finish homework, tidy room, clean shoes; avoid chocolate; stop sulking', true],
                    ['Go outside and play in the mud all afternoon', false],
                    ['Never clean your shoes or finish homework', false],
                    ['Sleep in class and eat extra chocolates', false],
                ],
            ],
            [
                'name' => 'Why does Amanda imagine being a mermaid in a "languid, emerald sea"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'To escape nagging and rules into calm, effortless freedom where she is the sole inhabitant.',
                'options' => [
                    ['To escape nagging and rules into calm, effortless freedom as the sole inhabitant', true],
                    ['Because she knows how to breathe underwater', false],
                    ['Because she wants to race against ships', false],
                    ['To find lost treasure in the ocean', false],
                ],
            ],
            [
                'name' => 'Why does Amanda imagine being an orphan patterning soft dust with bare feet?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'To picture quiet independence and freedom from constant correction—saying "The silence is golden, the freedom is sweet".',
                'options' => [
                    ['To picture quiet independence and freedom from constant correction', true],
                    ['Because she lost her favourite pair of shoes', false],
                    ['Because she wanted to live inside a noisy market', false],
                    ['To become famous across the city', false],
                ],
            ],
            [
                'name' => 'In the final stanza of "Amanda!", what does the adult speaker accuse Amanda of, and what ironic comment follows?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'The speaker accuses her of sulking and being moody, and ironically adds, "Anyone would think that I nagged at you" despite nagging throughout.',
                'options' => [
                    ['Accuses her of sulking/being moody, then ironically says "Anyone would think that I nagged at you"', true],
                    ['Warmly apologises for speaking too strictly', false],
                    ['Praises Amanda for keeping silent throughout', false],
                    ['Joins Amanda in imagining being Rapunzel', false],
                ],
            ],
            [
                'name' => 'What does "headmistress" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'A "headmistress" is the female head or principal of a school.',
                'options' => [
                    ['The female head/principal of a school', true],
                    ['A school librarian', false],
                    ['A class monitor', false],
                    ['A sports coach', false],
                ],
            ],
            [
                'name' => 'What does "stiff-backed" mean (as in a stiff-backed notebook)?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Stiff-backed" means having a rigid or firm cover or spine.',
                'options' => [
                    ['Having a rigid or firm cover/spine', true],
                    ['Standing upright on a stage', false],
                    ['Torn into loose sheets', false],
                    ['Soft and floppy', false],
                ],
            ],
            [
                'name' => 'What does "outbursts" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Outbursts" are sudden releases of strong emotion, anger, or noise.',
                'options' => [
                    ['Sudden releases of strong emotion or noise', true],
                    ['Quiet whispers', false],
                    ['Slow naps', false],
                    ['Careful notes', false],
                ],
            ],
            [
                'name' => 'What does "breakdown" mean in the compound-word exercise?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'A "breakdown" is an occasion when a vehicle or machine stops working.',
                'options' => [
                    ['An occasion when vehicles or machines stop working', true],
                    ['A happy celebration', false],
                    ['A neat summary', false],
                    ['A quick run', false],
                ],
            ],
            [
                'name' => 'What does "stay in" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Stay in" means to remain indoors at home instead of going out.',
                'options' => [
                    ['Stay indoors at home', true],
                    ['Travel far away', false],
                    ['Join a sports club', false],
                    ['Move up a grade', false],
                ],
            ],
            [
                'name' => 'What does "move up" mean in a school context?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Move up" means to be promoted to the next grade or class.',
                'options' => [
                    ['Go to the next grade or class', true],
                    ['Climb a tall ladder', false],
                    ['Leave school early', false],
                    ['Stay behind a year', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'Personal Diary Jotting: Which option captures feelings and vivid sensory details about an eventful school day?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Diary, Contractions, Compounds, Phrasal Verbs, Idioms, Character & Freedom)',
                'solution' => 'A good diary entry blends date/time, vivid sensory details, and sincere personal feelings.',
                'options' => [
                    ['Tuesday, 18 Dec, 7:30 PM — Dear Diary, The warm bell echoed across the quiet courtyard while swallows flashed past. Returning indoors, I felt calm and cheerful.', true],
                    ['Today I went to school.', false],
                    ['To The Principal, Please issue a library card.', false],
                    ['Diary, log, memoir, journal.', false],
                ],
            ],
            [
                'name' => 'Spoken Dialogue with Contractions: Which option naturally uses contracted forms (let\'s, won\'t, he\'s, they\'re)?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Diary, Contractions, Compounds, Phrasal Verbs, Idioms, Character & Freedom)',
                'solution' => '"Let\'s", "won\'t", "he\'s", and "they\'re" make dialogue sound natural and conversational.',
                'options' => [
                    ['Tariq: "Let\'s start the poster—we won\'t finish late." | Riya: "Good idea; he\'s bringing markers and they\'re printing the charts."', true],
                    ['Tariq: "Let us not contractions use here."', false],
                    ['Riya: "They\'re\'s bringing markers."', false],
                    ['He is going and won\'t to finish.', false],
                ],
            ],
            [
                'name' => 'Compound Words in Sentences: Which option accurately uses Unit 4 compound words (law-abiding, daydream, output, notebook)?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Diary, Contractions, Compounds, Phrasal Verbs, Idioms, Character & Freedom)',
                'solution' => '"Notebook", "daydream", and "output" are all used naturally and accurately.',
                'options' => [
                    ['Tariq wrote notes in his notebook, avoiding a long daydream so his daily study output stayed strong.', true],
                    ['The law-abiding notebook daydreamed output.', false],
                    ['She ate a blockhead with homesick jam.', false],
                    ['Overdo means finishing homework cleanly.', false],
                ],
            ],
            [
                'name' => 'Phrasal Verbs in Sentences: Which option accurately uses Unit 4 phrasal verbs (hand in, calm down, stay in, keep back)?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Diary, Contractions, Compounds, Phrasal Verbs, Idioms, Character & Freedom)',
                'solution' => '"Stay in", "calm down", and "hand in" are all used accurately in context.',
                'options' => [
                    ['I chose to stay in, calm down with deep breaths, and hand in my neat essay before the bell.', true],
                    ['She stayed in her pencil into the bag.', false],
                    ['He handed in the breeze quietly.', false],
                    ['Calm down means talking much louder.', false],
                ],
            ],
            [
                'name' => 'Idioms with "Heart": Which option accurately uses idioms with "heart"?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Diary, Contractions, Compounds, Phrasal Verbs, Idioms, Character & Freedom)',
                'solution' => '"From the bottom of my heart", "close to her heart", and "have a heart" are used accurately.',
                'options' => [
                    ['Grandma\'s advice stayed close to her heart, and she thanked Mrs Kuperus from the bottom of her heart.', true],
                    ['He had a heart of stone, so he felt deep sympathy.', false],
                    ['Break somebody\'s heart means cheer them up.', false],
                    ['Close to heart means parked outside.', false],
                ],
            ],
            [
                'name' => 'Character & Tone in Anne\'s Diary: Which option best describes Anne Frank\'s honesty, wit, and emotional depth?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Diary, Contractions, Compounds, Phrasal Verbs, Idioms, Character & Freedom)',
                'solution' => 'Anne writes candidly about loneliness and affection, yet balances vulnerability with sharp humour and cleverness.',
                'options' => [
                    ['Anne writes with remarkable honesty about feeling misunderstood, deep affection for Grandma, and playful wit that even wins over Mr Keesing.', true],
                    ['Anne only lists weather temperatures without feelings.', false],
                    ['Anne avoids humour completely in all her entries.', false],
                    ['Anne never cared about her teachers or family.', false],
                ],
            ],
            [
                'name' => 'Freedom & Childhood in "Amanda!": Which option reflects on the tension between adult guidance and a child\'s desire for independence?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Diary, Contractions, Compounds, Phrasal Verbs, Idioms, Character & Freedom)',
                'solution' => 'While guidance matters, relentless nagging stifles a child; gentle listening balances care with room to breathe.',
                'options' => [
                    ['While guidance helps children grow, nonstop commands feel suffocating—balancing gentle direction with quiet space respects a child\'s inner world.', true],
                    ['Children never need any guidance or rules.', false],
                    ['Constant scolding always makes children feel peaceful.', false],
                    ['Amanda\'s daydreams show she hated all stories.', false],
                ],
            ],
            [
                'name' => 'Private Reflection vs. Public Record: Which option explains how a personal diary preserves genuine human experiences over time?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Diary, Contractions, Compounds, Phrasal Verbs, Idioms, Character & Freedom)',
                'solution' => 'Unlike cold dates in official logs, a diary captures honest emotions, small joys, and everyday resilience for future readers.',
                'options' => [
                    ['Unlike official logs of bare dates, personal diaries preserve real feelings, small joys, and human voices across history.', true],
                    ['Only official timetables capture human emotions well.', false],
                    ['Personal diaries cannot teach future generations anything.', false],
                    ['Facts without feelings are always more moving than memoirs.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'From the Diary of Anne Frank, Assessment-1',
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
