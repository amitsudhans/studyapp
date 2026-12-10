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

class Class9Chapter1LearningAndHeritageAssessment1Seeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("Learning and Heritage, Assessment-1") under CBSE/NCERT -> Class 9 -> English -> Chapter 1: Learning and Heritage.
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
            ['name' => 'Class 9', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(
            ['name' => 'English', 'syllabus_id' => $syllabus->id]
        );
        $chapter = Chapter::firstOrCreate(
            [
                'name' => 'Chapter 1: Learning and Heritage',
                'subject_id' => $subject->id,
                'standard_id' => $standard->id,
            ],
            ['syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (Questions 1–6)\n"
            .'At seventy, Raghav decided to learn how to use a public library catalogue and write letters in his own handwriting so he no longer had to wait for help. '
            .'He arrived every morning with a notebook, practising letter shapes patiently until his strokes grew neat and steady. '
            .'By the end of the term, he proudly signed his own name and read short stories aloud to neighbours.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'From snow-capped peaks in the north to sunlit valleys and wide rivers, a country\'s geography shapes how people farm, travel, and celebrate seasons. '
            .'Poets and musicians often weave these landscapes together with stories of thinkers, healers, and courageous leaders. '
            .'Such songs and poems remind listeners to cherish both natural abundance and human wisdom.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'What two skills did Raghav decide to learn at seventy?',
                'description' => $passage1,
                'solution' => 'He decided to learn how to use a public library catalogue and write letters in his own handwriting.',
                'options' => [
                    ['How to use a public library catalogue and write letters in his own handwriting', true],
                    ['How to drive a train and repair clocks', false],
                    ['How to paint murals and weave bamboo baskets', false],
                    ['How to play chess and bake bread', false],
                ],
            ],
            [
                'name' => 'How did Raghav practise every morning with his notebook?',
                'description' => $passage1,
                'solution' => 'He arrived every morning with a notebook, practising letter shapes patiently until his strokes grew neat and steady.',
                'options' => [
                    ['By practising letter shapes patiently until his strokes grew neat and steady', true],
                    ['By copying train timetables in a rush', false],
                    ['By sketching portraits of library visitors', false],
                    ['By tearing out pages after every mistake', false],
                ],
            ],
            [
                'name' => 'What was Raghav able to do proudly by the end of the term?',
                'description' => $passage1,
                'solution' => 'By the end of the term, he proudly signed his own name and read short stories aloud to neighbours.',
                'options' => [
                    ['Sign his own name and read short stories aloud to neighbours', true],
                    ['Print his own daily newspaper', false],
                    ['Run a marathon around the town', false],
                    ['Build a new wing for the library', false],
                ],
            ],
            [
                'name' => 'Why did Raghav no longer want to wait for help?',
                'description' => $passage1,
                'solution' => 'He wanted the independence to use the library catalogue and write letters in his own handwriting.',
                'options' => [
                    ['He wanted to be independent in finding books and writing his own letters', true],
                    ['Because the library had no books left', false],
                    ['Because his neighbours had moved away', false],
                    ['Because he disliked speaking to anyone', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: He practised letter shapes patiently until his strokes grew neat and _______.',
                'description' => $passage1,
                'solution' => 'The passage states: "until his strokes grew neat and steady."',
                'options' => [
                    ['steady', true],
                    ['crooked', false],
                    ['faint', false],
                    ['invisible', false],
                ],
            ],
            [
                'name' => 'True or False: Raghav gave up after the first week because learning new skills at seventy was too slow.',
                'description' => $passage1,
                'solution' => 'False. He practised patiently every morning and succeeded by the end of the term.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'How does a country\'s geography shape daily life according to the passage?',
                'description' => $passage2,
                'solution' => 'A country\'s geography shapes how people farm, travel, and celebrate seasons.',
                'options' => [
                    ['It shapes how people farm, travel, and celebrate seasons', true],
                    ['It forces everyone to live in the same type of house', false],
                    ['It stops people from composing songs or poems', false],
                    ['It keeps all rivers frozen throughout the year', false],
                ],
            ],
            [
                'name' => 'What do poets and musicians weave together with landscapes?',
                'description' => $passage2,
                'solution' => 'They weave landscapes together with stories of thinkers, healers, and courageous leaders.',
                'options' => [
                    ['Stories of thinkers, healers, and courageous leaders', true],
                    ['Shopping lists and railway timetables', false],
                    ['Rules for building tall bridges', false],
                    ['Weather warnings for sea voyages', false],
                ],
            ],
            [
                'name' => 'What do such songs and poems remind listeners to cherish?',
                'description' => $passage2,
                'solution' => 'They remind listeners to cherish both natural abundance and human wisdom.',
                'options' => [
                    ['Both natural abundance and human wisdom', true],
                    ['Only modern machines and factories', false],
                    ['Private wealth and silence', false],
                    ['Forgetting old traditions quickly', false],
                ],
            ],
            [
                'name' => 'Which geographical features are named in the passage?',
                'description' => $passage2,
                'solution' => 'The passage names snow-capped peaks in the north, sunlit valleys, and wide rivers.',
                'options' => [
                    ['Snow-capped peaks, sunlit valleys, and wide rivers', true],
                    ['Sandy deserts and coral reefs only', false],
                    ['Deep ocean trenches and volcanoes', false],
                    ['Dry plateaus and salt flats', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: What is the central idea of this passage?',
                'description' => $passage2,
                'solution' => 'Geography, history, and human wisdom come together in songs and poems that inspire appreciation.',
                'options' => [
                    ['Geography, history, and human wisdom come together in songs and poems that inspire appreciation', true],
                    ['Mountains and rivers have no connection to how people live', false],
                    ['Only ancient maps can describe a region', false],
                    ['Musicians never mention leaders or thinkers', false],
                ],
            ],
            [
                'name' => 'True or False: Poets and musicians ignore stories of thinkers and leaders.',
                'description' => $passage2,
                'solution' => 'False. They weave landscapes together with stories of thinkers, healers, and courageous leaders.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section B — Grammar & Vocabulary (Q13-Q42)
            [
                'name' => 'Match the binomial "part and parcel" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: BINOMIALS, PREFIXES, SUFFIXES & VOCABULARY',
                'solution' => '"Part and parcel" means an essential or integral part of something.',
                'options' => [
                    ['an essential or integral part of something', true],
                    ['separate pieces thrown away', false],
                    ['at some time in the future', false],
                    ['sometimes, occasionally', false],
                ],
            ],
            [
                'name' => 'Match the binomial "sooner or later" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: BINOMIALS, PREFIXES, SUFFIXES & VOCABULARY',
                'solution' => '"Sooner or later" means at some time in the future; eventually.',
                'options' => [
                    ['at some time in the future', true],
                    ['never at all', false],
                    ['yesterday afternoon', false],
                    ['completely by accident', false],
                ],
            ],
            [
                'name' => 'Add a prefix (un- / in- / dis-) to "important":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: BINOMIALS, PREFIXES, SUFFIXES & VOCABULARY',
                'solution' => '"Unimportant" (un- + important) means not important.',
                'options' => [
                    ['unimportant', true],
                    ['disimportant', false],
                    ['inimportant', false],
                    ['misimportant', false],
                ],
            ],
            [
                'name' => 'Add a prefix (un- / in- / dis-) to "correct":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: BINOMIALS, PREFIXES, SUFFIXES & VOCABULARY',
                'solution' => '"Incorrect" (in- + correct) means wrong or not correct.',
                'options' => [
                    ['incorrect', true],
                    ['uncorrect', false],
                    ['discorrect', false],
                    ['miscorrect', false],
                ],
            ],
            [
                'name' => 'Add a prefix to "ordinary" to form a word meaning remarkable or beyond the usual:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: BINOMIALS, PREFIXES, SUFFIXES & VOCABULARY',
                'solution' => '"Extraordinary" (extra- + ordinary) means remarkable or beyond the ordinary.',
                'options' => [
                    ['extraordinary', true],
                    ['disordinary', false],
                    ['unordinary', false],
                    ['misordinary', false],
                ],
            ],
            [
                'name' => 'Choose the odd word out for "sanctified":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: BINOMIALS, PREFIXES, SUFFIXES & VOCABULARY',
                'solution' => '"Blessed" and "purified" match "sanctified", whereas "applauded" means praised with clapping.',
                'options' => [
                    ['applauded', true],
                    ['blessed', false],
                    ['purified', false],
                    ['consecrated', false],
                ],
            ],
            [
                'name' => 'Choose the odd word out for "auspicious":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: BINOMIALS, PREFIXES, SUFFIXES & VOCABULARY',
                'solution' => '"Fortunate" and "favourable" are synonyms of "auspicious", whereas "fantastic" means extraordinary/imaginary.',
                'options' => [
                    ['fantastic', true],
                    ['fortunate', false],
                    ['favourable', false],
                    ['promising', false],
                ],
            ],
            [
                'name' => 'Which word from the poem uses the suffix "-ous" meaning kind and giving?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: BINOMIALS, PREFIXES, SUFFIXES & VOCABULARY',
                'solution' => '"Generous" ends with the suffix "-ous" and means noble and giving.',
                'options' => [
                    ['generous', true],
                    ['gallant', false],
                    ['ardent', false],
                    ['peerless', false],
                ],
            ],

            // Tenses (Simple Past & Past Perfect) & Learning Idioms (Q21-Q28)
            [
                'name' => 'Fill in the blanks: When we _______ the library, the evening class _______.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: TENSES & LEARNING IDIOMS',
                'solution' => 'Use Simple Past ("reached") for arriving, and Past Perfect ("had already started") for what happened earlier.',
                'options' => [
                    ['reached / had already started', true],
                    ['had already started / reached', false],
                    ['reaching / will started', false],
                    ['reach / had starting', false],
                ],
            ],
            [
                'name' => 'Fill in the blanks: After the friends _______ the story, they _______ its ending.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: TENSES & LEARNING IDIOMS',
                'solution' => 'Reading happened earlier (Past Perfect: "had read"), followed by discussing (Simple Past: "discussed").',
                'options' => [
                    ['had read / discussed', true],
                    ['read / had discussed', false],
                    ['reading / discuss', false],
                    ['will read / had discussed', false],
                ],
            ],
            [
                'name' => 'Identify the verb in Past Perfect in: "The villagers had gathered before the bus arrived."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: TENSES & LEARNING IDIOMS',
                'solution' => '"Had gathered" uses "had + past participle", which is Past Perfect.',
                'options' => [
                    ['had gathered', true],
                    ['arrived', false],
                    ['the bus', false],
                    ['villagers', false],
                ],
            ],
            [
                'name' => 'Identify the verb in Simple Past in: "Sudha Murty wrote this inspiring story."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: TENSES & LEARNING IDIOMS',
                'solution' => '"Wrote" is the Simple Past form of "write".',
                'options' => [
                    ['wrote', true],
                    ['inspiring', false],
                    ['story', false],
                    ['this', false],
                ],
            ],
            [
                'name' => 'Match the learning idiom "to learn the ropes" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: TENSES & LEARNING IDIOMS',
                'solution' => '"To learn the ropes" means to understand the basics of how to do an activity or job.',
                'options' => [
                    ['to understand how to do an activity', true],
                    ['to tie knots on a boat', false],
                    ['to forget every instruction', false],
                    ['to skip school classes', false],
                ],
            ],
            [
                'name' => 'Match the learning idiom "to burn the midnight oil" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: TENSES & LEARNING IDIOMS',
                'solution' => '"To burn the midnight oil" means to study or work late into the night.',
                'options' => [
                    ['to study or work late into the night', true],
                    ['to light a camp lantern at noon', false],
                    ['to go to sleep early', false],
                    ['to waste lamp oil outside', false],
                ],
            ],
            [
                'name' => 'Form a valid word with the suffix "-tion":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: TENSES & LEARNING IDIOMS',
                'solution' => '"Celebration" uses the noun suffix "-tion".',
                'options' => [
                    ['celebration', true],
                    ['celebratement', false],
                    ['celebratehood', false],
                    ['celebrateship', false],
                ],
            ],
            [
                'name' => 'Form a valid word with the suffix "-ed":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: TENSES & LEARNING IDIOMS',
                'solution' => '"Inspired" uses the suffix "-ed".',
                'options' => [
                    ['inspired', true],
                    ['inspiretion', false],
                    ['inspirehood', false],
                    ['inspireship', false],
                ],
            ],

            // Unit Knowledge & Literary Devices Checks (Q29-Q42)
            [
                'name' => 'In "How I Taught My Grandmother to Read", what was the narrator\'s grandmother called in north Karnataka?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & LITERARY DEVICES',
                'solution' => 'In north Karnataka, the narrator\'s grandmother Krishtakka was lovingly called "Avva".',
                'options' => [
                    ['Avva', true],
                    ['Didi', false],
                    ['Nani', false],
                    ['Tai', false],
                ],
            ],
            [
                'name' => 'What did Avva say was true about learning despite her age and kitchen work?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & LITERARY DEVICES',
                'solution' => 'Avva said that for learning there is no age bar and determination can overcome any obstacle.',
                'options' => [
                    ['For learning there is no age bar and determination overcomes obstacles', true],
                    ['Learning is strictly for young children in school', false],
                    ['Kitchen work makes reading completely impossible', false],
                    ['Only teachers should read novels aloud', false],
                ],
            ],
            [
                'name' => 'What gift did the narrator give her grandmother when she succeeded in reading?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & LITERARY DEVICES',
                'solution' => 'The narrator gifted her grandmother a copy of the novel "Kashi Yatre" by Triveni.',
                'options' => [
                    ['A copy of the novel Kashi Yatre', true],
                    ['A silver pocket watch', false],
                    ['A brass fountain pen', false],
                    ['A wooden spinning wheel', false],
                ],
            ],
            [
                'name' => 'What future profession did the twelve-year-old narrator later take up?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & LITERARY DEVICES',
                'solution' => 'The narrator (Sudha Murty) later became a teacher in Computer Science.',
                'options' => [
                    ['A teacher in Computer Science', true],
                    ['A commercial airline pilot', false],
                    ['A deep-sea diver', false],
                    ['A railway guard', false],
                ],
            ],
            [
                'name' => 'In "Bharat Our Land", which mountain range and river are praised in the opening lines?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & LITERARY DEVICES',
                'solution' => 'The poem praises the mighty Himavant (Himalayas) and the generous Ganga.',
                'options' => [
                    ['Himavant and Ganga', true],
                    ['Aravalli and Narmada', false],
                    ['Vindhya and Kaveri', false],
                    ['Nilgiri and Godavari', false],
                ],
            ],
            [
                'name' => 'Why does the poet use rhetorical questions like "which other river can match her grace?" in "Bharat Our Land"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & LITERARY DEVICES',
                'solution' => 'Rhetorical questions emphasise the land\'s unmatched beauty, grandeur, and greatness.',
                'options' => [
                    ['To emphasise unmatched beauty and greatness', true],
                    ['To ask readers for a geography census report', false],
                    ['To express uncertainty about river names', false],
                    ['To list railway routes across mountains', false],
                ],
            ],
            [
                'name' => 'What does the Himavant symbolise in "Bharat Our Land"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & LITERARY DEVICES',
                'solution' => 'The mighty Himavant symbolises strength, grandeur, and permanence.',
                'options' => [
                    ['Strength and permanence', true],
                    ['A dry sandy desert', false],
                    ['Fragile autumn leaves', false],
                    ['Fleeting summer clouds', false],
                ],
            ],
            [
                'name' => 'What is an "ode" in poetry?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & LITERARY DEVICES',
                'solution' => 'An ode is a lyrical poem expressing deep admiration, praise, or reverence for a person, place, or ideal.',
                'options' => [
                    ['A lyrical poem expressing deep admiration, praise, or reverence', true],
                    ['A short humorous five-line riddle', false],
                    ['A formal letter to a newspaper editor', false],
                    ['A list of grammar prefixes', false],
                ],
            ],
            [
                'name' => 'What is "hyperbole"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & LITERARY DEVICES',
                'solution' => 'Hyperbole is deliberate exaggeration used for emphasis or dramatic poetic effect.',
                'options' => [
                    ['Deliberate exaggeration for emphasis or dramatic effect', true],
                    ['A strict literal measurement', false],
                    ['A word formed from initial letters', false],
                    ['A silent consonant at the start of a word', false],
                ],
            ],
            [
                'name' => 'What does "immensely" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & LITERARY DEVICES',
                'solution' => '"Immensely" means to a great extent; extremely or greatly.',
                'options' => [
                    ['Extremely or greatly', true],
                    ['Barely or hardly', false],
                    ['Slowly and quietly', false],
                    ['Briefly for a second', false],
                ],
            ],
            [
                'name' => 'What does "obstacle" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & LITERARY DEVICES',
                'solution' => 'An "obstacle" is something that blocks progress or creates difficulty.',
                'options' => [
                    ['Something that blocks progress or creates difficulty', true],
                    ['A prize or reward', false],
                    ['A shortcut down a hill', false],
                    ['An encouraging song', false],
                ],
            ],
            [
                'name' => 'What does "scriptures" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & LITERARY DEVICES',
                'solution' => '"Scriptures" refers to sacred writings or religious texts.',
                'options' => [
                    ['Sacred texts or writings', true],
                    ['Daily weather forecasts', false],
                    ['Handwritten grocery lists', false],
                    ['Modern science charts', false],
                ],
            ],
            [
                'name' => 'What does "divinest" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & LITERARY DEVICES',
                'solution' => '"Divinest" means most sacred, heavenly, or exalted.',
                'options' => [
                    ['Most sacred, heavenly, or exalted', true],
                    ['Noisy and crowded', false],
                    ['Plain and ordinary', false],
                    ['Dusty and neglected', false],
                ],
            ],
            [
                'name' => 'What does "periphery" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & LITERARY DEVICES',
                'solution' => '"Periphery" means the outer edge, margin, or boundary of an area.',
                'options' => [
                    ['Outer edge or boundary', true],
                    ['Exact centre', false],
                    ['Highest mountain peak', false],
                    ['Deepest ocean floor', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'Letter to the Editor: Which option best urges youth and student involvement in adult literacy programmes?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Letter to Editor, Memorable Place, Binomials, Prefixes, Idioms, Tenses & Heritage)',
                'solution' => 'A well-written letter states the issue, explains causes/effects, proposes actionable youth solutions, and closes politely.',
                'options' => [
                    ['Sir/Madam, Many adults missed schooling due to work. If youth volunteer two hours weekly at local libraries, literacy will grow. Yours sincerely, Raghav.', true],
                    ['Hey Editor, Old people should just figure out reading alone.', false],
                    ['Dear Diary, I signed my name neatly today!', false],
                    ['Library, catalogue, letters, pen.', false],
                ],
            ],
            [
                'name' => 'Memorable Place Paragraph: Which option best covers why you visited, companions, preparation, stay, and activities?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Letter to Editor, Memorable Place, Binomials, Prefixes, Idioms, Tenses & Heritage)',
                'solution' => 'A cohesive paragraph connects purpose, companions, packing/preparation, stay, and memorable activities.',
                'options' => [
                    ['For our autumn break, my parents and I visited Hampi after packing guidebooks and sunhats. Staying near the river, we explored carved stone temples together.', true],
                    ['We went to a place and came back.', false],
                    ['To The Principal, Please grant me leave.', false],
                    ['Mountains, rivers, valleys.', false],
                ],
            ],
            [
                'name' => 'Binomials in Sentences: Which option uses binomials from Unit 1 accurately?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Letter to Editor, Memorable Place, Binomials, Prefixes, Idioms, Tenses & Heritage)',
                'solution' => '"Leaps and bounds", "sooner or later", and "part and parcel" are all used naturally.',
                'options' => [
                    ['Raghav\'s handwriting improved by leaps and bounds. Patience is part and parcel of study, and sooner or later hard work pays off.', true],
                    ['We can pick and bounds every book on the shelf.', false],
                    ['All or parcel, he read on and swim.', false],
                    ['Mix and later, the story ended.', false],
                ],
            ],
            [
                'name' => 'Prefixes in Sentences: Which option accurately uses words formed with prefixes (un-, ir-, mis-, un-)?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Letter to Editor, Memorable Place, Binomials, Prefixes, Idioms, Tenses & Heritage)',
                'solution' => '"Irrespective", "unforgettable", and "misunderstand" are formed and used correctly.',
                'options' => [
                    ['Irrespective of age, learning brings unforgettable joy. Asking questions ensures we do not misunderstand new ideas.', true],
                    ['Disrespective of age, she felt uncorrect and misordinary.', false],
                    ['He was inhappy about reading disimportant notes.', false],
                    ['Never uncorrect your grandmother\'s book.', false],
                ],
            ],
            [
                'name' => 'Learning Idioms in Sentences: Which option uses learning idioms naturally?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Letter to Editor, Memorable Place, Binomials, Prefixes, Idioms, Tenses & Heritage)',
                'solution' => '"Hit the books", "rack my brain", and "learn by heart" are used accurately.',
                'options' => [
                    ['I had to hit the books early and rack my brain over the grammar quiz, though I had already learned the poem by heart.', true],
                    ['She burned midnight oil with a bucket of water.', false],
                    ['He drew a blank canvas to pass maths.', false],
                    ['Learning ropes means climbing trees.', false],
                ],
            ],
            [
                'name' => 'Simple Past & Past Perfect: Which option uses Past Perfect and Simple Past to show which past action happened first?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Letter to Editor, Memorable Place, Binomials, Prefixes, Idioms, Tenses & Heritage)',
                'solution' => '"Had practised" / "had gathered" mark the earlier actions before Simple Past "signed" / "began".',
                'options' => [
                    ['After Raghav had practised for months, he signed his name proudly. The class had already started when we reached the library.', true],
                    ['After Raghav practised for months, he had signed his name.', false],
                    ['When we had reached the library, the class starts.', false],
                    ['She had read the book tomorrow before evening.', false],
                ],
            ],
            [
                'name' => 'Suffixes in Sentences: Which option uses words formed with -tion, -ive, -ment, or -ed accurately?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Letter to Editor, Memorable Place, Binomials, Prefixes, Idioms, Tenses & Heritage)',
                'solution' => '"Determination", "supportive", "improvement", and "admired" are all formed and used accurately.',
                'options' => [
                    ['With quiet determination and a supportive teacher, Raghav showed steady improvement that his neighbours admired.', true],
                    ['With determinatement and supportish, he showed improvetion.', false],
                    ['Her celebratement was admirehood for all.', false],
                    ['Suffixes change verbs into numbers.', false],
                ],
            ],
            [
                'name' => 'Appreciating Heritage & Growth: Which option best explains how literature, learning, and cultural pride help shape thoughtful citizens?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Letter to Editor, Memorable Place, Binomials, Prefixes, Idioms, Tenses & Heritage)',
                'solution' => 'Learning empowers independence, literature builds empathy, and pride in cultural heritage connects people respectfully.',
                'options' => [
                    ['Lifelong learning builds self-reliance, literature nurtures empathy and wisdom, and pride in shared heritage unites diverse communities.', true],
                    ['Cultural pride means refusing to learn anything new.', false],
                    ['Literature has nothing to teach us about real life.', false],
                    ['Self-reliance means never reading books or songs.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Learning and Heritage, Assessment-1',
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
