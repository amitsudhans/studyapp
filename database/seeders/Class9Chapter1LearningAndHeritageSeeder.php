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

class Class9Chapter1LearningAndHeritageSeeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("Learning and Heritage, Assessment") under CBSE/NCERT -> Class 9 -> English -> Chapter 1: Learning and Heritage.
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
            .'In a quiet town library, an evening reading circle began for adults who had missed schooling when they were young. '
            .'At first, several learners felt shy about holding a pencil or sounding out unfamiliar words in front of others. '
            .'Within a few months, however, their steady practice paid off as they read notices, letters, and storybooks independently with growing confidence.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'Across India\'s rivers, mountain ranges, and coastal plains, communities celebrate festivals that honour nature, music, and shared history. '
            .'Elders pass down stories of courage and wisdom so younger generations stay rooted in their heritage while looking ahead. '
            .'Through art, language, and cooperation, people keep alive a sense of belonging across regions.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'Who attended the evening reading circle at the town library?',
                'description' => $passage1,
                'solution' => 'Adults who had missed schooling when they were young attended the evening reading circle.',
                'options' => [
                    ['Adults who had missed schooling when they were young', true],
                    ['Preschool toddlers learning to draw shapes', false],
                    ['Professional authors editing their novels', false],
                    ['Tourists visiting the town for one afternoon', false],
                ],
            ],
            [
                'name' => 'How did several learners feel at first when holding a pencil or sounding out words?',
                'description' => $passage1,
                'solution' => 'At first, several learners felt shy about holding a pencil or sounding out unfamiliar words in front of others.',
                'options' => [
                    ['Shy in front of others', true],
                    ['Bored and impatient', false],
                    ['Overconfident and loud', false],
                    ['Angry with the librarian', false],
                ],
            ],
            [
                'name' => 'What change happened within a few months of steady practice?',
                'description' => $passage1,
                'solution' => 'They began reading notices, letters, and storybooks independently with growing confidence.',
                'options' => [
                    ['They read notices, letters, and storybooks independently with growing confidence', true],
                    ['The reading circle closed due to lack of books', false],
                    ['They stopped using pencils completely', false],
                    ['Only one learner stayed in the library', false],
                ],
            ],
            [
                'name' => 'Why might independent reading help adults in everyday life?',
                'description' => $passage1,
                'solution' => 'Being able to read notices, letters, and books independently helps adults manage daily tasks and learn on their own.',
                'options' => [
                    ['It helps them read everyday notices, letters, and information without relying on others', true],
                    ['It prevents them from ever needing to speak to neighbours', false],
                    ['It replaces all jobs with library visits', false],
                    ['It stops them from listening to stories', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Learners read notices, letters, and storybooks _______ with growing confidence.',
                'description' => $passage1,
                'solution' => 'The passage states: "read notices, letters, and storybooks independently with growing confidence."',
                'options' => [
                    ['independently', true],
                    ['reluctantly', false],
                    ['silently', false],
                    ['rarely', false],
                ],
            ],
            [
                'name' => 'True or False: All participants could read fluently on the very first evening without practice.',
                'description' => $passage1,
                'solution' => 'False. Several learners felt shy at first and gained fluency through months of steady practice.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'Which geographical features are mentioned in the passage?',
                'description' => $passage2,
                'solution' => 'The passage mentions India\'s rivers, mountain ranges, and coastal plains.',
                'options' => [
                    ['Rivers, mountain ranges, and coastal plains', true],
                    ['Volcanoes, glaciers, and coral reefs only', false],
                    ['Canyons, tundras, and deserts only', false],
                    ['Underground caves and waterfalls', false],
                ],
            ],
            [
                'name' => 'What do elders pass down to younger generations?',
                'description' => $passage2,
                'solution' => 'Elders pass down stories of courage and wisdom.',
                'options' => [
                    ['Stories of courage and wisdom', true],
                    ['Secret treasure maps', false],
                    ['Modern computer manuals', false],
                    ['Strict rules against music', false],
                ],
            ],
            [
                'name' => 'How do people keep alive a sense of belonging across regions?',
                'description' => $passage2,
                'solution' => 'Through art, language, and cooperation, people keep alive a sense of belonging.',
                'options' => [
                    ['Through art, language, and cooperation', true],
                    ['By building high walls between towns', false],
                    ['By celebrating only in private rooms', false],
                    ['By forgetting older regional stories', false],
                ],
            ],
            [
                'name' => 'Which cultural elements are celebrated during festivals in the passage?',
                'description' => $passage2,
                'solution' => 'Festivals honour nature, music, and shared history.',
                'options' => [
                    ['Nature, music, and shared history', true],
                    ['Factories, highways, and machines', false],
                    ['Silent exams and competitions', false],
                    ['Winter storms and dry spells', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: What is the main theme of this passage?',
                'description' => $passage2,
                'solution' => 'Shared heritage, stories of courage, and cultural traditions connect communities across regions.',
                'options' => [
                    ['Shared heritage, stories of courage, and cultural traditions connect communities across regions', true],
                    ['Geographical features prevent people from sharing traditions', false],
                    ['Festivals happen only in one single village', false],
                    ['Younger generations have no interest in history', false],
                ],
            ],
            [
                'name' => 'True or False: Elders pass down stories so younger generations remain connected to their heritage.',
                'description' => $passage2,
                'solution' => 'True. Elders pass down stories so younger generations stay rooted in their heritage while looking ahead.',
                'options' => [
                    ['True', true],
                    ['False', false],
                ],
            ],

            // Section B — Grammar & Vocabulary (Q13-Q42)
            [
                'name' => 'Match the binomial "sink or swim" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: BINOMIALS, PREFIXES, SUFFIXES & VOCABULARY',
                'solution' => '"Sink or swim" means to succeed or fail entirely through one\'s own efforts without help.',
                'options' => [
                    ['succeed or fail without help', true],
                    ['sometimes, occasionally', false],
                    ['increase very quickly', false],
                    ['give up immediately', false],
                ],
            ],
            [
                'name' => 'Match the binomial "on and off" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: BINOMIALS, PREFIXES, SUFFIXES & VOCABULARY',
                'solution' => '"On and off" means intermittently, sometimes, or occasionally.',
                'options' => [
                    ['sometimes, occasionally', true],
                    ['increase very quickly', false],
                    ['succeed or fail without help', false],
                    ['forever without stopping', false],
                ],
            ],
            [
                'name' => 'Add a prefix (un- / in- / dis- / mis-) to "popular":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: BINOMIALS, PREFIXES, SUFFIXES & VOCABULARY',
                'solution' => '"Unpopular" (un- + popular) is the standard opposite form.',
                'options' => [
                    ['unpopular', true],
                    ['dispopular', false],
                    ['inpopular', false],
                    ['mispopular', false],
                ],
            ],
            [
                'name' => 'Add a prefix (un- / in- / dis- / mis-) to "respect":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: BINOMIALS, PREFIXES, SUFFIXES & VOCABULARY',
                'solution' => '"Disrespect" (dis- + respect) means lack of respect.',
                'options' => [
                    ['disrespect', true],
                    ['unrespect', false],
                    ['inrespect', false],
                    ['misrespect', false],
                ],
            ],
            [
                'name' => 'Add a prefix (im- / un- / mis-) to "possible":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: BINOMIALS, PREFIXES, SUFFIXES & VOCABULARY',
                'solution' => '"Impossible" uses "im-" before the letter "p".',
                'options' => [
                    ['impossible', true],
                    ['unpossible', false],
                    ['mispossible', false],
                    ['dispossible', false],
                ],
            ],
            [
                'name' => 'Choose the odd word out for "peerless":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: BINOMIALS, PREFIXES, SUFFIXES & VOCABULARY',
                'solution' => '"Incomparable" and "unmatched" are synonyms of "peerless", whereas "valuable" means worth a lot.',
                'options' => [
                    ['valuable', true],
                    ['incomparable', false],
                    ['unmatched', false],
                    ['unrivalled', false],
                ],
            ],
            [
                'name' => 'Choose the odd word out for "hoary" (meaning very old/ancient):',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: BINOMIALS, PREFIXES, SUFFIXES & VOCABULARY',
                'solution' => '"Ancient times" and "time immemorial" relate to "hoary", whereas "recent past" is the opposite.',
                'options' => [
                    ['recent past', true],
                    ['ancient times', false],
                    ['time immemorial', false],
                    ['distant past', false],
                ],
            ],
            [
                'name' => 'Which word from the poem uses the suffix "-ity" to mean ancient times?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: BINOMIALS, PREFIXES, SUFFIXES & VOCABULARY',
                'solution' => '"Antiquity" (ancient + -ity) means the ancient past.',
                'options' => [
                    ['antiquity', true],
                    ['peerless', false],
                    ['gallant', false],
                    ['ardent', false],
                ],
            ],

            // Tenses (Simple Past & Past Perfect) & Learning Idioms (Q21-Q28)
            [
                'name' => 'Fill in the blanks: By the time Meera _______ at the hall, the speaker _______ her talk.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: TENSES & LEARNING IDIOMS',
                'solution' => 'Use Simple Past ("arrived") for the later action and Past Perfect ("had finished") for the earlier completed action.',
                'options' => [
                    ['arrived / had finished', true],
                    ['had arrived / finished', false],
                    ['arrives / will finished', false],
                    ['arriving / has finished', false],
                ],
            ],
            [
                'name' => 'Fill in the blanks: After the students _______ for weeks, they _______ the play.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: TENSES & LEARNING IDIOMS',
                'solution' => 'Practising happened first (Past Perfect: "had practised"), followed by performing (Simple Past: "performed").',
                'options' => [
                    ['had practised / performed', true],
                    ['practised / had performed', false],
                    ['practising / perform', false],
                    ['will practise / had performed', false],
                ],
            ],
            [
                'name' => 'Identify the verb in Past Perfect in: "Avva had completed her homework before Dassara."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: TENSES & LEARNING IDIOMS',
                'solution' => '"Had completed" uses "had + past participle", which is Past Perfect.',
                'options' => [
                    ['had completed', true],
                    ['her homework', false],
                    ['before Dassara', false],
                    ['Avva', false],
                ],
            ],
            [
                'name' => 'Identify the verb in Simple Past in: "She read the title of the novel aloud."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: TENSES & LEARNING IDIOMS',
                'solution' => '"Read" (pronounced /red/) is the Simple Past verb in the sentence.',
                'options' => [
                    ['read', true],
                    ['title', false],
                    ['novel', false],
                    ['aloud', false],
                ],
            ],
            [
                'name' => 'Match the learning idiom "to hit the books" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: TENSES & LEARNING IDIOMS',
                'solution' => '"To hit the books" means to begin studying seriously and with focus.',
                'options' => [
                    ['to study seriously', true],
                    ['to forget everything', false],
                    ['to drop heavy books', false],
                    ['to close the library', false],
                ],
            ],
            [
                'name' => 'Match the learning idiom "to draw a blank" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: TENSES & LEARNING IDIOMS',
                'solution' => '"To draw a blank" means to be unable to remember or find an answer.',
                'options' => [
                    ['to be unable to remember', true],
                    ['to memorise quickly', false],
                    ['to sketch a picture', false],
                    ['to write a long essay', false],
                ],
            ],
            [
                'name' => 'Form a valid word with the suffix "-ment":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: TENSES & LEARNING IDIOMS',
                'solution' => '"Development" (develop + -ment) is a valid English noun.',
                'options' => [
                    ['development', true],
                    ['develophood', false],
                    ['developship', false],
                    ['developish', false],
                ],
            ],
            [
                'name' => 'Form a valid word with the suffix "-ive":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: TENSES & LEARNING IDIOMS',
                'solution' => '"Creative" (create + -ive) is a valid English adjective.',
                'options' => [
                    ['creative', true],
                    ['creativement', false],
                    ['createhood', false],
                    ['createship', false],
                ],
            ],

            // Unit Knowledge & Literary Devices Checks (Q29-Q42)
            [
                'name' => 'In "How I Taught My Grandmother to Read", what was the serial novel appearing in Karmaveera?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & LITERARY DEVICES',
                'solution' => 'The popular weekly serial novel appearing in Karmaveera was "Kashi Yatre" by Triveni.',
                'options' => [
                    ['Kashi Yatre', true],
                    ['Malgudi Days', false],
                    ['Gitanjali', false],
                    ['Panchatantra', false],
                ],
            ],
            [
                'name' => 'Why was Krishtakka (Avva) eager to know what happened next in "Kashi Yatre"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & LITERARY DEVICES',
                'solution' => 'She strongly identified with the novel\'s protagonist and also wished to go to Kashi.',
                'options' => [
                    ['She identified with the protagonist and also wanted to go to Kashi', true],
                    ['She owned the printing press that published it', false],
                    ['She wanted to sell the magazine at a market', false],
                    ['She was preparing for a school spelling quiz', false],
                ],
            ],
            [
                'name' => 'What deadline did Avva set for herself to read a novel independently?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & LITERARY DEVICES',
                'solution' => 'Avva set Saraswati Puja day during Dassara as her deadline to read independently.',
                'options' => [
                    ['Saraswati Puja day during Dassara', true],
                    ['Pongal morning', false],
                    ['New Year\'s Eve', false],
                    ['Republic Day', false],
                ],
            ],
            [
                'name' => 'Why did Avva touch her twelve-year-old granddaughter\'s feet during Dassara?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & LITERARY DEVICES',
                'solution' => 'She touched her granddaughter\'s feet as a mark of respect to her guru/teacher who helped her gain independence through reading.',
                'options' => [
                    ['To honour her as a teacher who helped her gain independence through reading', true],
                    ['Because she lost a friendly bet', false],
                    ['Because her granddaughter asked for pocket money', false],
                    ['To search for a dropped pair of glasses', false],
                ],
            ],
            [
                'name' => 'Who wrote the poem "Bharat Our Land"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & LITERARY DEVICES',
                'solution' => 'Subramania Bharati wrote "Bharat Our Land".',
                'options' => [
                    ['Subramania Bharati', true],
                    ['Sudha Murty', false],
                    ['Sarojini Naidu', false],
                    ['Rabindranath Tagore', false],
                ],
            ],
            [
                'name' => 'What is the effect of the repeated refrain "she\'s peerless, let\'s praise her!" in "Bharat Our Land"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & LITERARY DEVICES',
                'solution' => 'The refrain builds pride, unity, and rhythmic emphasis on the land\'s greatness.',
                'options' => [
                    ['It builds pride, unity, and rhythmic emphasis on the land\'s greatness', true],
                    ['It expresses doubt and sadness', false],
                    ['It tells a funny joke about rivers', false],
                    ['It ends the poem abruptly after line one', false],
                ],
            ],
            [
                'name' => 'What does "this sunny golden land" suggest metaphorically in "Bharat Our Land"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & LITERARY DEVICES',
                'solution' => 'It suggests richness, warmth, and cultural and spiritual glory.',
                'options' => [
                    ['Richness, warmth, and cultural/spiritual glory', true],
                    ['A snow-covered desert with no trees', false],
                    ['A dark underground cave', false],
                    ['A cold winter storm', false],
                ],
            ],
            [
                'name' => 'In "Bharat Our Land", what does the Ganga symbolise?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & LITERARY DEVICES',
                'solution' => 'The Ganga symbolises purity and generosity.',
                'options' => [
                    ['Purity and generosity', true],
                    ['Steep rocky mountains', false],
                    ['Dry desert winds', false],
                    ['Modern factories', false],
                ],
            ],
            [
                'name' => 'What literary device is used when a writer makes an indirect reference to a well-known person, text, or tradition such as the Upanishads or Buddha\'s dhamma?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & LITERARY DEVICES',
                'solution' => 'An indirect reference to a well-known historical, cultural, or literary work or figure is an "allusion".',
                'options' => [
                    ['Allusion', true],
                    ['Onomatopoeia', false],
                    ['Spoonerism', false],
                    ['Acrostic', false],
                ],
            ],
            [
                'name' => 'What does "ardent" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & LITERARY DEVICES',
                'solution' => '"Ardent" means enthusiastic, keen, or passionate.',
                'options' => [
                    ['Keen or passionate', true],
                    ['Indifferent', false],
                    ['Sleepy', false],
                    ['Fearful', false],
                ],
            ],
            [
                'name' => 'What does "savouring" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & LITERARY DEVICES',
                'solution' => '"Savouring" means enjoying or appreciating something slowly to the fullest.',
                'options' => [
                    ['Enjoying something to the fullest', true],
                    ['Wasting something carelessly', false],
                    ['Forgetting a lesson quickly', false],
                    ['Hiding a book in a drawer', false],
                ],
            ],
            [
                'name' => 'What does "taken aback" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & LITERARY DEVICES',
                'solution' => '"Taken aback" means surprised or startled by something unexpected.',
                'options' => [
                    ['Surprised by something unexpected', true],
                    ['Feeling sleepy after lunch', false],
                    ['Walking backwards down stairs', false],
                    ['Giving up on a task', false],
                ],
            ],
            [
                'name' => 'What does "sanctified" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & LITERARY DEVICES',
                'solution' => '"Sanctified" means made holy, blessed, or purified.',
                'options' => [
                    ['Blessed or purified', true],
                    ['Neglected or broken', false],
                    ['Noisy and crowded', false],
                    ['Hidden away', false],
                ],
            ],
            [
                'name' => 'What does "gallant" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & LITERARY DEVICES',
                'solution' => '"Gallant" means brave, heroic, and noble.',
                'options' => [
                    ['Brave and noble', true],
                    ['Timid and shy', false],
                    ['Lazy and slow', false],
                    ['Careless and rude', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'Letter to the Editor: Which option best highlights student participation in adult literacy camps?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Letter to Editor, Memorable Place, Binomials, Prefixes, Idioms, Tenses & Heritage)',
                'solution' => 'A formal letter to the editor states the issue, explains benefits for learners and students, suggests awareness ideas, and closes politely.',
                'options' => [
                    ['Sir/Madam, Through your columns, I urge students to volunteer at evening adult literacy camps. Teaching reading builds independence and empathy. Yours sincerely, Ananya.', true],
                    ['Hey Editor, Tell adults to read books faster!', false],
                    ['Dear Diary, I visited a quiet library today.', false],
                    ['Books, pencils, notices, camps.', false],
                ],
            ],
            [
                'name' => 'Memorable Place Paragraph: Which option covers why you went, companions, preparation, stay, and activities clearly?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Letter to Editor, Memorable Place, Binomials, Prefixes, Idioms, Tenses & Heritage)',
                'solution' => 'A well-structured paragraph weaves purpose, companions, preparation, stay, and activities into a cohesive memory.',
                'options' => [
                    ['Last winter, my cousins and I travelled to Kashi to visit my grandmother. After packing warm shawls, we stayed near the river ghats and listened to evening music.', true],
                    ['I went somewhere once. It was nice.', false],
                    ['To The Librarian, Please renew my book.', false],
                    ['River, mountain, plain, festival.', false],
                ],
            ],
            [
                'name' => 'Binomials in Sentences: Which option naturally uses binomials from Unit 1?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Letter to Editor, Memorable Place, Binomials, Prefixes, Idioms, Tenses & Heritage)',
                'solution' => '"On and off", "part and parcel", and "leaps and bounds" are all used naturally and accurately.',
                'options' => [
                    ['Avva practised reading on and off at first, knowing effort is part and parcel of learning, and soon improved by leaps and bounds.', true],
                    ['She read sink or part and parcel every afternoon.', false],
                    ['We improved by on and bounds in the library.', false],
                    ['Sooner or off, the books will open.', false],
                ],
            ],
            [
                'name' => 'Prefixes in Sentences: Which option accurately uses words formed with prefixes (un-, in-, dis-, im-)?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Letter to Editor, Memorable Place, Binomials, Prefixes, Idioms, Tenses & Heritage)',
                'solution' => '"Unfamiliar", "independent", and "impossible" are formed and used accurately.',
                'options' => [
                    ['At first, the letters looked unfamiliar, yet steady practice made reading independent—proving no goal is impossible.', true],
                    ['She felt unpossible and dispopular at the library.', false],
                    ['Never unrespect your elders or teachers.', false],
                    ['He was inhappy about reading.', false],
                ],
            ],
            [
                'name' => 'Learning Idioms in Sentences: Which option uses learning idioms accurately?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Letter to Editor, Memorable Place, Binomials, Prefixes, Idioms, Tenses & Heritage)',
                'solution' => '"Burn the midnight oil", "learn the ropes", and "learn by heart" are used accurately in learning contexts.',
                'options' => [
                    ['New volunteers soon learn the ropes at the camp. Some students burn the midnight oil before exams and learn poems by heart.', true],
                    ['She hit the books with a wooden hammer to read.', false],
                    ['He drew a blank paper to pass the test.', false],
                    ['Learning ropes means tying knots on boats.', false],
                ],
            ],
            [
                'name' => 'Simple Past & Past Perfect: Which option accurately pairs Past Perfect (earlier action) with Simple Past (later action)?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Letter to Editor, Memorable Place, Binomials, Prefixes, Idioms, Tenses & Heritage)',
                'solution' => '"Had learnt" / "had practised" mark the earlier actions before Simple Past "read" / "thanked".',
                'options' => [
                    ['By Dassara, Avva had learnt the alphabet, so she read the novel herself. After she had thanked her teacher, everyone smiled.', true],
                    ['By Dassara, Avva learnt the alphabet before she had read.', false],
                    ['She had thank her teacher when everyone smiles.', false],
                    ['They was finished the play before guests arrive.', false],
                ],
            ],
            [
                'name' => 'Suffixes in Sentences: Which option uses words ending in -tion, -ive, -ment, or -ed accurately?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Letter to Editor, Memorable Place, Binomials, Prefixes, Idioms, Tenses & Heritage)',
                'solution' => '"Preparation", "protective", "encouragement", and "cherished" are all correctly formed and used.',
                'options' => [
                    ['With careful preparation and warm encouragement, learners cherished every protective lesson at the circle.', true],
                    ['With develophood and creativement, learners cherishness the book.', false],
                    ['Her agreeship gave great preparement to all.', false],
                    ['The peerlessity of the song was developive.', false],
                ],
            ],
            [
                'name' => 'Lifelong Learning & Heritage: Which option best reflects on how learning builds independence and respecting heritage strengthens community?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Letter to Editor, Memorable Place, Binomials, Prefixes, Idioms, Tenses & Heritage)',
                'solution' => 'Lifelong learning empowers people of any age to stand on their own feet, while shared heritage unites diverse regions.',
                'options' => [
                    ['Learning at any age frees us from depending on others, while honouring shared stories, art, and traditions keeps communities united.', true],
                    ['Only young children can learn new skills like reading.', false],
                    ['Respecting heritage means ignoring future progress.', false],
                    ['Reading notices and letters has no value for adults.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Learning and Heritage, Assessment',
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
