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

class Class7Chapter5BraveheartsAssessment1Seeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("Bravehearts, Assessment-1") under CBSE/NCERT -> Class 7 -> English -> Chapter 5: Bravehearts.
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
            ['name' => 'Class 7', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(
            ['name' => 'English', 'syllabus_id' => $syllabus->id]
        );
        $chapter = Chapter::firstOrCreate(
            [
                'name' => 'Chapter 5: Bravehearts',
                'subject_id' => $subject->id,
                'standard_id' => $standard->id,
            ],
            ['syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (Questions 1–6)\n"
            .'At a school exhibition on courage and service, students displayed posters about unsung heroes who protected mountain passes, coastal waters, and remote villages. '
            .'Visitors paused to read how disciplined training and teamwork help soldiers face freezing winds and sudden emergencies. '
            .'Many students left feeling proud of their country and eager to learn more about everyday acts of bravery.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'Young Commander Leela led her small garrison to defend a key river crossing when rival forces tried to advance under cover of fog. '
            .'Rather than panicking, she stationed archers along the high bank, kept supply lines open, and encouraged her troops through a long night. '
            .'When morning broke, the crossing remained secure, earning her lasting respect among her people.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'What did students display at the school exhibition?',
                'description' => $passage1,
                'solution' => 'Students displayed posters about unsung heroes who protected mountain passes, coastal waters, and remote villages.',
                'options' => [
                    ['Posters about unsung heroes protecting passes, waters, and villages', true],
                    ['Model trains and wooden bridges', false],
                    ['Clay pots and woven silk sarees', false],
                    ['Old coins and postage stamps only', false],
                ],
            ],
            [
                'name' => 'What helps soldiers face freezing winds and sudden emergencies, according to the passage?',
                'description' => $passage1,
                'solution' => 'Disciplined training and teamwork help soldiers face freezing winds and sudden emergencies.',
                'options' => [
                    ['Disciplined training and teamwork', true],
                    ['Warm blankets and indoor games', false],
                    ['Luck and clear summer weather', false],
                    ['Ignoring maps and safety rules', false],
                ],
            ],
            [
                'name' => 'Which places or areas of duty are mentioned in the exhibition posters?',
                'description' => $passage1,
                'solution' => 'The passage mentions mountain passes, coastal waters, and remote villages.',
                'options' => [
                    ['Mountain passes, coastal waters, and remote villages', true],
                    ['City shopping malls and movie theatres', false],
                    ['Underground caves and sandy dunes only', false],
                    ['School playgrounds and science labs', false],
                ],
            ],
            [
                'name' => 'How did visitors and students react after reading the exhibition?',
                'description' => $passage1,
                'solution' => 'Visitors paused to read, and many students left feeling proud of their country and eager to learn more about everyday acts of bravery.',
                'options' => [
                    ['Visitors paused to read, and students left feeling proud and eager to learn more', true],
                    ['Everyone walked past quickly without reading anything', false],
                    ['Students felt bored and asked to close the exhibition early', false],
                    ['Visitors complained that the posters were too colourful', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Many students left feeling _______ of their country and eager to learn more.',
                'description' => $passage1,
                'solution' => 'The passage states: "Many students left feeling proud of their country and eager to learn more".',
                'options' => [
                    ['proud', true],
                    ['ashamed', false],
                    ['tired', false],
                    ['careless', false],
                ],
            ],
            [
                'name' => 'True or False: The exhibition focused only on fictional stories with no real-life examples.',
                'description' => $passage1,
                'solution' => 'False. It highlighted unsung heroes, soldiers facing real emergencies, and everyday acts of bravery.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'What key place did Commander Leela defend?',
                'description' => $passage2,
                'solution' => 'Commander Leela led her small garrison to defend a key river crossing.',
                'options' => [
                    ['A key river crossing', true],
                    ['A crowded market square', false],
                    ['A snowy mountain tunnel', false],
                    ['A lighthouse on an island', false],
                ],
            ],
            [
                'name' => 'When did rival forces try to advance?',
                'description' => $passage2,
                'solution' => 'Rival forces tried to advance under cover of fog.',
                'options' => [
                    ['Under cover of fog', true],
                    ['At bright midday in summer', false],
                    ['During a peaceful harvest festival', false],
                    ['After signing a peace treaty', false],
                ],
            ],
            [
                'name' => 'What steps did Commander Leela take to defend the crossing and support her troops?',
                'description' => $passage2,
                'solution' => 'She stationed archers along the high bank, kept supply lines open, and encouraged her troops through a long night.',
                'options' => [
                    ['She stationed archers on the high bank, kept supply lines open, and encouraged her troops', true],
                    ['She ordered everyone to retreat before dark', false],
                    ['She locked the gates and cut off all supplies', false],
                    ['She waited silently until morning without giving orders', false],
                ],
            ],
            [
                'name' => 'What was the result by morning?',
                'description' => $passage2,
                'solution' => 'When morning broke, the crossing remained secure, earning her lasting respect among her people.',
                'options' => [
                    ['The crossing remained secure, earning her lasting respect', true],
                    ['The garrison lost the crossing to rival forces', false],
                    ['The river dried up completely overnight', false],
                    ['Her troops left the camp without permission', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: Why did Commander Leela earn lasting respect?',
                'description' => $passage2,
                'solution' => 'She earned lasting respect through calm leadership, smart planning, and courage under pressure.',
                'options' => [
                    ['Calm leadership, smart planning, and courage under pressure', true],
                    ['Abandoning her post before sunrise', false],
                    ['Refusing to listen to her troops', false],
                    ['Panicking when the fog rolled in', false],
                ],
            ],
            [
                'name' => 'True or False: Commander Leela panicked in the fog and lost the river crossing.',
                'description' => $passage2,
                'solution' => 'False. Rather than panicking, she planned carefully and kept the crossing secure.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section B — Grammar & Vocabulary (Q13-Q42)
            [
                'name' => 'Add a prefix to "consequential" to form a word meaning not important / minor:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PREFIXES, WORD MEANINGS & SPELLING (IE / EI)',
                'solution' => '"Inconsequential" (in- + consequential) means unimportant or minor.',
                'options' => [
                    ['inconsequential', true],
                    ['reconsequential', false],
                    ['malconsequential', false],
                    ['subconsequential', false],
                ],
            ],
            [
                'name' => 'Add a prefix to "regard" to form a word meaning pay no attention to / ignore:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PREFIXES, WORD MEANINGS & SPELLING (IE / EI)',
                'solution' => '"Disregard" (dis- + regard) means to ignore or pay no attention to.',
                'options' => [
                    ['disregard', true],
                    ['preregard', false],
                    ['inregard', false],
                    ['malregard', false],
                ],
            ],
            [
                'name' => 'Add a prefix to "functioning" to form a word meaning not working properly:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PREFIXES, WORD MEANINGS & SPELLING (IE / EI)',
                'solution' => '"Malfunctioning" (mal- + functioning) means failing to function normally.',
                'options' => [
                    ['malfunctioning', true],
                    ['unfunctioning', false],
                    ['refunctioning', false],
                    ['prefunctioning', false],
                ],
            ],
            [
                'name' => 'Add a prefix to "define" to form a word meaning define again / state clearly in a new way:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PREFIXES, WORD MEANINGS & SPELLING (IE / EI)',
                'solution' => '"Redefine" (re- + define) means to define again or differently.',
                'options' => [
                    ['redefine', true],
                    ['subdefine', false],
                    ['maldefine', false],
                    ['disdefine', false],
                ],
            ],
            [
                'name' => 'Fill in ie or ei: th___f',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PREFIXES, WORD MEANINGS & SPELLING (IE / EI)',
                'solution' => 'The correct spelling is "thief" (i before e).',
                'options' => [
                    ['thief (ie)', true],
                    ['theif (ei)', false],
                    ['theef (ee)', false],
                    ['thif (i)', false],
                ],
            ],
            [
                'name' => 'Fill in ie or ei: perc___ve',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PREFIXES, WORD MEANINGS & SPELLING (IE / EI)',
                'solution' => 'The correct spelling is "perceive" (e before i after c).',
                'options' => [
                    ['perceive (ei)', true],
                    ['percieve (ie)', false],
                    ['perceeve (ee)', false],
                    ['percive (i)', false],
                ],
            ],
            [
                'name' => 'Fill in ie or ei: fr___nd',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PREFIXES, WORD MEANINGS & SPELLING (IE / EI)',
                'solution' => 'The correct spelling is "friend" (i before e).',
                'options' => [
                    ['friend (ie)', true],
                    ['freind (ei)', false],
                    ['frend (e)', false],
                    ['frind (i)', false],
                ],
            ],
            [
                'name' => 'Fill in ie or ei: w___ght',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PREFIXES, WORD MEANINGS & SPELLING (IE / EI)',
                'solution' => 'The correct spelling is "weight" (e before i when sounded like "ay").',
                'options' => [
                    ['weight (ei)', true],
                    ['wieght (ie)', false],
                    ['weght (e)', false],
                    ['waght (a)', false],
                ],
            ],

            // Silent Letters, Collocations & Clauses (Q21-Q26)
            [
                'name' => 'Identify the silent letter in the word "calm":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SILENT LETTERS, COLLOCATIONS & CLAUSES',
                'solution' => 'In "calm" (/kɑːm/), the letter "l" is silent.',
                'options' => [
                    ['l', true],
                    ['c', false],
                    ['a', false],
                    ['m', false],
                ],
            ],
            [
                'name' => 'Identify the silent letter in the word "campaign":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SILENT LETTERS, COLLOCATIONS & CLAUSES',
                'solution' => 'In "campaign" (/kæmˈpeɪn/), the letter "g" is silent.',
                'options' => [
                    ['g', true],
                    ['a', false],
                    ['c', false],
                    ['m', false],
                ],
            ],
            [
                'name' => 'Choose the fitting collocation: A _______ forest provides shelter to many birds and animals.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SILENT LETTERS, COLLOCATIONS & CLAUSES',
                'solution' => '"Dense forest" is the natural collocation for thick woodland.',
                'options' => [
                    ['dense', true],
                    ['heavy', false],
                    ['sharp', false],
                    ['empty', false],
                ],
            ],
            [
                'name' => 'Choose the fitting collocation: She is an _______ climber who loves exploring high trails.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SILENT LETTERS, COLLOCATIONS & CLAUSES',
                'solution' => '"Adventurous climber" is a natural collocation.',
                'options' => [
                    ['adventurous', true],
                    ['empty', false],
                    ['square', false],
                    ['silent', false],
                ],
            ],
            [
                'name' => 'Identify the main clause in: "We visited the memorial before evening fell."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SILENT LETTERS, COLLOCATIONS & CLAUSES',
                'solution' => '"We visited the memorial" can stand alone as a complete thought, making it the main clause.',
                'options' => [
                    ['We visited the memorial', true],
                    ['before evening fell', false],
                    ['evening fell', false],
                    ['visited the memorial before', false],
                ],
            ],
            [
                'name' => 'Identify the subordinate clause in: "Although the road was steep, the marchers kept moving."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SILENT LETTERS, COLLOCATIONS & CLAUSES',
                'solution' => '"Although the road was steep" begins with the subordinating conjunction "Although" and depends on the main clause.',
                'options' => [
                    ['Although the road was steep', true],
                    ['the marchers kept moving', false],
                    ['the road was', false],
                    ['kept moving', false],
                ],
            ],

            // Direct/Indirect Speech & Unit Knowledge Checks (Q27-Q42)
            [
                'name' => 'Change to indirect speech: Anil said, "I want to serve the nation."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: DIRECT/INDIRECT SPEECH & UNIT KNOWLEDGE',
                'solution' => 'In indirect speech, "I" becomes "he" and "want" shifts to past "wanted": "Anil said that he wanted to serve the nation."',
                'options' => [
                    ['Anil said that he wanted to serve the nation.', true],
                    ['Anil said that I want to serve the nation.', false],
                    ['Anil told that he wanting to serve the nation.', false],
                    ['Anil asked if he wants to serve the nation.', false],
                ],
            ],
            [
                'name' => 'Change to indirect speech: Mother said to Kabir, "Complete your project on time."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: DIRECT/INDIRECT SPEECH & UNIT KNOWLEDGE',
                'solution' => 'Imperative advice changes to an infinitive phrase: "Mother advised Kabir to complete his project on time."',
                'options' => [
                    ['Mother advised Kabir to complete his project on time.', true],
                    ['Mother advised Kabir complete your project on time.', false],
                    ['Mother said Kabir completing his project on time.', false],
                    ['Mother told that Kabir to complete project.', false],
                ],
            ],
            [
                'name' => 'Which word means a ceremony at which a ruler is crowned?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: DIRECT/INDIRECT SPEECH & UNIT KNOWLEDGE',
                'solution' => 'A "coronation" is the ceremony of crowning a monarch or ruler.',
                'options' => [
                    ['coronation', true],
                    ['league', false],
                    ['philately', false],
                    ['wrath', false],
                ],
            ],
            [
                'name' => 'Which word means an alliance or partnership?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: DIRECT/INDIRECT SPEECH & UNIT KNOWLEDGE',
                'solution' => 'A "league" is an alliance or association formed for mutual support.',
                'options' => [
                    ['league', true],
                    ['wrath', false],
                    ['coronation', false],
                    ['garrison', false],
                ],
            ],
            [
                'name' => 'Choose the opposite quality of "brave":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: DIRECT/INDIRECT SPEECH & UNIT KNOWLEDGE',
                'solution' => '"Timid" (lacking courage) is the opposite of "brave", while "fearless" is similar in meaning.',
                'options' => [
                    ['timid', true],
                    ['fearless', false],
                    ['daring', false],
                    ['valiant', false],
                ],
            ],
            [
                'name' => 'Choose a word related in meaning to "brave":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: DIRECT/INDIRECT SPEECH & UNIT KNOWLEDGE',
                'solution' => '"Daring" means adventurous and bold/brave.',
                'options' => [
                    ['daring', true],
                    ['afraid', false],
                    ['timid', false],
                    ['cowardly', false],
                ],
            ],
            [
                'name' => 'In "My Dear Soldiers", what do soldiers give to the nation?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: DIRECT/INDIRECT SPEECH & UNIT KNOWLEDGE',
                'solution' => 'In A.P.J. Abdul Kalam\'s poem, soldiers dedicate the "Prime of your youth" to the nation.',
                'options' => [
                    ['Prime of your youth', true],
                    ['A short holiday', false],
                    ['A basket of flowers', false],
                    ['A book of riddles', false],
                ],
            ],
            [
                'name' => 'In "My Dear Soldiers", how does the poem end?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: DIRECT/INDIRECT SPEECH & UNIT KNOWLEDGE',
                'solution' => 'The poem ends with a heartfelt prayer for the soldiers\' well-being and blessings.',
                'options' => [
                    ['With a prayer for the soldiers\' well-being and blessings', true],
                    ['With a complaint about cold weather', false],
                    ['With a list of train timings', false],
                    ['With a story about a river bridge', false],
                ],
            ],
            [
                'name' => 'What is the motto of the Indian Navy?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: DIRECT/INDIRECT SPEECH & UNIT KNOWLEDGE',
                'solution' => 'The motto of the Indian Navy is "Sham No Varunah" (May the Lord of the Oceans Be Auspicious unto Us).',
                'options' => [
                    ['Sham No Varunah', true],
                    ['Seva Paramo Dharmah', false],
                    ['Touch the Sky with Glory', false],
                    ['Unity and Discipline', false],
                ],
            ],
            [
                'name' => 'Which ruler defended Ullal against the Portuguese and formed a trade alliance with Kozhikode?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: DIRECT/INDIRECT SPEECH & UNIT KNOWLEDGE',
                'solution' => 'Rani Abbakka Chowta of Ullal fiercely resisted the Portuguese and allied with the Zamorin of Kozhikode.',
                'options' => [
                    ['Rani Abbakka', true],
                    ['Rani Lakshmi Bai', false],
                    ['Razia Sultana', false],
                    ['Ahilyabai Holkar', false],
                ],
            ],
            [
                'name' => 'Combine with "although": The trek was difficult. Everyone reached camp safely.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: DIRECT/INDIRECT SPEECH & UNIT KNOWLEDGE',
                'solution' => '"Although the trek was difficult, everyone reached camp safely." correctly expresses contrast.',
                'options' => [
                    ['Although the trek was difficult, everyone reached camp safely.', true],
                    ['Everyone reached camp safely although because the trek.', false],
                    ['Although everyone reached camp, the trek was safely.', false],
                    ['The trek was difficult although camp.', false],
                ],
            ],
            [
                'name' => 'Combine with "so that": We arrived early. We could get good seats.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: DIRECT/INDIRECT SPEECH & UNIT KNOWLEDGE',
                'solution' => '"We arrived early so that we could get good seats." expresses purpose.',
                'options' => [
                    ['We arrived early so that we could get good seats.', true],
                    ['We could get good seats so that we arrived late.', false],
                    ['So that we arrived early, good seats.', false],
                    ['We arrived early because so that good seats.', false],
                ],
            ],
            [
                'name' => 'Which letter is silent at the start of the word "pneumonia"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: DIRECT/INDIRECT SPEECH & UNIT KNOWLEDGE',
                'solution' => 'In "pneumonia" (/njuːˈməʊ.ni.ə/), the initial "p" is silent.',
                'options' => [
                    ['p', true],
                    ['n', false],
                    ['m', false],
                    ['e', false],
                ],
            ],
            [
                'name' => 'True or False: In "You should keep your word rather than making false promises," "making promises" is a natural collocation.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: DIRECT/INDIRECT SPEECH & UNIT KNOWLEDGE',
                'solution' => 'True. "Make a promise / making promises" is a natural English collocation.',
                'options' => [
                    ['True', true],
                    ['False', false],
                ],
            ],
            [
                'name' => 'What does "philately" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: DIRECT/INDIRECT SPEECH & UNIT KNOWLEDGE',
                'solution' => '"Philately" is the collection and study of postage stamps.',
                'options' => [
                    ['The collection and study of postage stamps', true],
                    ['The study of map-making', false],
                    ['The art of building river bridges', false],
                    ['The training of mountain hikers', false],
                ],
            ],
            [
                'name' => 'What does "commemorate" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: DIRECT/INDIRECT SPEECH & UNIT KNOWLEDGE',
                'solution' => '"Commemorate" means to officially remember and honour a person or event.',
                'options' => [
                    ['Officially remember and honour a person or event', true],
                    ['Forget an event quickly', false],
                    ['Cancel a public ceremony', false],
                    ['Hide historical records', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'Letter to a Friend: Which option best shares how the Armed Forces support citizens during emergencies or community development?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Letter, Acrostic Poem, Dialogue, Gratitude, Grammar & Responsibility)',
                'solution' => 'A friendly, informative letter mentions disaster relief, emergency rescues, or building infrastructure for citizens.',
                'options' => [
                    ['Dear Kabir, I read how our Armed Forces airlift food during floods, clear blocked mountain roads, and set up medical camps for remote villages. Warmly, Riya.', true],
                    ['Dear Friend, I watched a movie about spaceships yesterday.', false],
                    ['To The Station Master, Please delay the morning train.', false],
                    ['Emergencies, roads, camps.', false],
                ],
            ],
            [
                'name' => 'Acrostic Poem: Which option is a valid acrostic poem on COURAGE?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Letter, Acrostic Poem, Dialogue, Gratitude, Grammar & Responsibility)',
                'solution' => 'Each line starts sequentially with C-O-U-R-A-G-E and expresses bravery and duty.',
                'options' => [
                    ['Calm in every storm / Open to serve others / Undaunted by fear / Ready to protect / Always standing firm / Gentle yet strong / Ever true to duty', true],
                    ['Soldiers are brave and kind and help our country every day.', false],
                    ['Brave / Kind / True / Wise / Calm / Strong / Proud', false],
                    ['Courage means not being afraid of anything.', false],
                ],
            ],
            [
                'name' => 'Conversation Writing: Which option shows a meaningful dialogue between two students about inspiring women shaping society?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Letter, Acrostic Poem, Dialogue, Gratitude, Grammar & Responsibility)',
                'solution' => 'A strong dialogue includes balanced turns and specific examples of how women inspire and build society.',
                'options' => [
                    ['Ananya: "Rani Abbakka defended her port fearlessly." | Dev: "True, and today women scientists, pilots, and teachers shape our nation\'s future."', true],
                    ['Ananya: "Hi." | Dev: "Bye."', false],
                    ['Inspiring women never worked in history.', false],
                    ['Students should never talk about history.', false],
                ],
            ],
            [
                'name' => 'Note of Gratitude: Which option is the best brief note appreciating soldiers or frontline workers for their dedication?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Letter, Acrostic Poem, Dialogue, Gratitude, Grammar & Responsibility)',
                'solution' => 'A sincere gratitude note thanks them warmly, recognises their hard work, and expresses respect.',
                'options' => [
                    ['Dear Frontline Heroes, Thank you for working tirelessly through storms and emergencies to keep us safe. Your dedication inspires us every day!', true],
                    ['Dear Diary, I lost my pencil box in the playground.', false],
                    ['Frontline workers do nothing important for towns.', false],
                    ['Please send five chairs to room 4.', false],
                ],
            ],
            [
                'name' => 'Prefixes & Word Building: Which option correctly uses words formed with prefixes (re-, mal-, in-, anti-)?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Letter, Acrostic Poem, Dialogue, Gratitude, Grammar & Responsibility)',
                'solution' => '"Redefine", "malfunctioning", and "inconsequential" are formed and used accurately.',
                'options' => [
                    ['Brave leaders redefine what is possible. Technicians fixed the malfunctioning radio, proving small delays are inconsequential.', true],
                    ['We maldefined the rerailed radio in an inconsequentially way.', false],
                    ['She antiredefined the malfunctioning apple.', false],
                    ['He rewalked and malate his lunch.', false],
                ],
            ],
            [
                'name' => 'Main & Subordinate Clauses: Which option correctly combines main and subordinate clauses using when, unless, and because?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Letter, Acrostic Poem, Dialogue, Gratitude, Grammar & Responsibility)',
                'solution' => 'Each sentence clearly connects an independent main clause with a subordinate clause using "when", "unless", or "because".',
                'options' => [
                    ['Everyone cheered when the troops arrived. We cannot cross unless the fog clears. She stayed calm because she trusted her team.', true],
                    ['When the troops arrived. Unless the fog clears. Because she trusted.', false],
                    ['Everyone cheered when unless because the fog.', false],
                    ['The troops arrived and the fog cleared.', false],
                ],
            ],
            [
                'name' => 'Direct to Indirect Speech: Which option accurately converts two direct speech sentences into indirect speech?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Letter, Acrostic Poem, Dialogue, Gratitude, Grammar & Responsibility)',
                'solution' => 'Pronouns, verb tenses, and time words ("today" -> "that day") shift properly in indirect speech.',
                'options' => [
                    ['Rani said that she was proud of her team that day. The coach told us to stay alert on the trail.', true],
                    ['Rani said that I am proud of my team today.', false],
                    ['The coach told us staying alert on the trail.', false],
                    ['Rani told that she proud of team.', false],
                ],
            ],
            [
                'name' => 'Gratitude & Responsibility: Which option best explains how students can show respect and responsibility toward their country every day?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Letter, Acrostic Poem, Dialogue, Gratitude, Grammar & Responsibility)',
                'solution' => 'Students show daily respect and responsibility by keeping surroundings clean, helping others, studying honestly, and honouring those who serve.',
                'options' => [
                    ['Students can keep public places clean, follow rules honestly, help neighbours in need, and honour those who serve the nation.', true],
                    ['Only adults need to care about honesty and cleanliness.', false],
                    ['Respecting the country means littering in parks and ignoring rules.', false],
                    ['Students cannot contribute anything until they leave school.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Bravehearts, Assessment-1',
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
