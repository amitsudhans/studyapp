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

class Class7Chapter5BraveheartsSeeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("Bravehearts, Assessment") under CBSE/NCERT -> Class 7 -> English -> Chapter 5: Bravehearts.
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
            .'During a school visit to a coastal heritage fort, Aarav and his classmates stood beside an eternal memorial flame and read plaques honouring soldiers who protected the nation\'s borders. '
            .'Their history teacher explained how peace in everyday life depends on people who serve with quiet courage in mountains, deserts, and seas. '
            .'On the return journey, Aarav promised himself that he would always respect those who safeguard the country and share their stories with younger students.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'When a fierce storm threatened a coastal port town, Queen Devika refused to bow before demands from outside rulers and rallied her local sailors to protect their trade and freedom. '
            .'Even when advisers urged caution, she calmly organised her fleet and stood firm until the town remained safe. '
            .'Her steady resolve inspired neighbours across the coast to value independence and stand together in times of trial.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'Where did Aarav and his classmates stand during their school visit?',
                'description' => $passage1,
                'solution' => 'They stood beside an eternal memorial flame at a coastal heritage fort.',
                'options' => [
                    ['Beside an eternal memorial flame at a coastal heritage fort', true],
                    ['Inside a busy train station in the city', false],
                    ['At the top of a snowy mountain peak', false],
                    ['In a quiet library reading science books', false],
                ],
            ],
            [
                'name' => 'What did their history teacher explain about peace in everyday life?',
                'description' => $passage1,
                'solution' => 'The teacher explained that peace in everyday life depends on people who serve with quiet courage.',
                'options' => [
                    ['It depends on people who serve with quiet courage', true],
                    ['It happens automatically without anyone\'s effort', false],
                    ['It only exists near coastal heritage forts', false],
                    ['It depends on closing all schools during holidays', false],
                ],
            ],
            [
                'name' => 'Which terrains of service were mentioned during the visit?',
                'description' => $passage1,
                'solution' => 'The teacher mentioned people serving in mountains, deserts, and seas.',
                'options' => [
                    ['Mountains, deserts, and seas', true],
                    ['Underground caves and tunnels only', false],
                    ['Shopping centres and city parks', false],
                    ['Playgrounds and school classrooms', false],
                ],
            ],
            [
                'name' => 'What promise did Aarav make on the return journey?',
                'description' => $passage1,
                'solution' => 'Aarav promised to always respect those who safeguard the country and share their stories with younger students.',
                'options' => [
                    ['To always respect those who safeguard the country and share their stories with younger students', true],
                    ['To never visit any historical fort again', false],
                    ['To keep the plaques a complete secret from everyone', false],
                    ['To forget about the visit once school reopened', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Aarav stood beside an eternal memorial _______ and read plaques honouring soldiers.',
                'description' => $passage1,
                'solution' => 'The passage states: "stood beside an eternal memorial flame".',
                'options' => [
                    ['flame', true],
                    ['tower', false],
                    ['bridge', false],
                    ['fountain', false],
                ],
            ],
            [
                'name' => 'True or False: Aarav decided to keep the stories of brave soldiers a secret from younger students.',
                'description' => $passage1,
                'solution' => 'False. Aarav promised himself he would share their stories with younger students.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'What demand did Queen Devika refuse to accept?',
                'description' => $passage2,
                'solution' => 'Queen Devika refused to bow before demands from outside rulers.',
                'options' => [
                    ['Demands from outside rulers', true],
                    ['Requests from local sailors to repair boats', false],
                    ['Advice from neighbours to plant trees', false],
                    ['Invitations to a coastal harvest festival', false],
                ],
            ],
            [
                'name' => 'How did Queen Devika prepare to protect her town\'s trade and freedom?',
                'description' => $passage2,
                'solution' => 'She rallied her local sailors and calmly organised her fleet.',
                'options' => [
                    ['She rallied her local sailors and calmly organised her fleet', true],
                    ['She locked the town gates and abandoned the harbour', false],
                    ['She handed over all ships to outside rulers', false],
                    ['She waited indoors until the storm ended on its own', false],
                ],
            ],
            [
                'name' => 'What did some advisers urge her to do, and how did she respond?',
                'description' => $passage2,
                'solution' => 'Advisers urged caution, yet she calmly organised her fleet and stood firm until the town remained safe.',
                'options' => [
                    ['They urged caution, yet she calmly organised her fleet and stood firm', true],
                    ['They urged her to flee, and she left the port at once', false],
                    ['They told her to burn the ships, and she agreed', false],
                    ['They asked her to celebrate early before the storm', false],
                ],
            ],
            [
                'name' => 'How did Queen Devika\'s resolve affect neighbouring communities?',
                'description' => $passage2,
                'solution' => 'Her steady resolve inspired neighbours across the coast to value independence and stand together in times of trial.',
                'options' => [
                    ['It inspired them to value independence and stand together in times of trial', true],
                    ['It made them afraid to sail near the coast', false],
                    ['It caused them to leave their towns forever', false],
                    ['It had no effect on anyone outside her palace', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: What quality of Queen Devika stands out most in the passage?',
                'description' => $passage2,
                'solution' => 'Her calm determination and refusal to be intimidated stand out throughout the passage.',
                'options' => [
                    ['Calm determination and refusal to be intimidated', true],
                    ['Giving up without consulting her people', false],
                    ['Avoiding responsibility during a crisis', false],
                    ['Panic and confusion in front of her sailors', false],
                ],
            ],
            [
                'name' => 'True or False: Queen Devika surrendered her town\'s freedom after the storm.',
                'description' => $passage2,
                'solution' => 'False. She stood firm, kept the town safe, and protected its trade and freedom.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section B — Grammar & Vocabulary (Q13-Q42)
            [
                'name' => 'Add a prefix to "daunted" to form a word meaning not discouraged or afraid:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PREFIXES, WORD MEANINGS & SPELLING (IE / EI)',
                'solution' => '"Undaunted" (un- + daunted) means not discouraged or intimidated by difficulty.',
                'options' => [
                    ['undaunted', true],
                    ['disdaunted', false],
                    ['imdaunted', false],
                    ['redaunted', false],
                ],
            ],
            [
                'name' => 'Add a prefix to "mortal" to form a word meaning living forever / never forgotten:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PREFIXES, WORD MEANINGS & SPELLING (IE / EI)',
                'solution' => '"Immortal" (im- + mortal) means living forever or never forgotten.',
                'options' => [
                    ['immortal', true],
                    ['remortal', false],
                    ['dismortal', false],
                    ['exmortal', false],
                ],
            ],
            [
                'name' => 'Add a prefix to "activate" to form a word meaning turn off or make inactive:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PREFIXES, WORD MEANINGS & SPELLING (IE / EI)',
                'solution' => '"Deactivate" (de- + activate) means to turn off or make inactive.',
                'options' => [
                    ['deactivate', true],
                    ['exactivate', false],
                    ['reactivate', false],
                    ['unactivate', false],
                ],
            ],
            [
                'name' => 'Add a prefix to "ordinary" to form a word meaning unusual or remarkable:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PREFIXES, WORD MEANINGS & SPELLING (IE / EI)',
                'solution' => '"Extraordinary" (extra- + ordinary) means very unusual or remarkable.',
                'options' => [
                    ['extraordinary', true],
                    ['antiordinary', false],
                    ['disordinary', false],
                    ['reordinary', false],
                ],
            ],
            [
                'name' => 'Fill in ie or ei: ach___ve',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PREFIXES, WORD MEANINGS & SPELLING (IE / EI)',
                'solution' => 'The correct spelling is "achieve" (i before e).',
                'options' => [
                    ['achieve (ie)', true],
                    ['acheive (ei)', false],
                    ['achive (i)', false],
                    ['acheeve (ee)', false],
                ],
            ],
            [
                'name' => 'Fill in ie or ei: c___ling',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PREFIXES, WORD MEANINGS & SPELLING (IE / EI)',
                'solution' => 'The correct spelling is "ceiling" (e before i after c).',
                'options' => [
                    ['ceiling (ei)', true],
                    ['cieling (ie)', false],
                    ['ceeling (ee)', false],
                    ['caling (a)', false],
                ],
            ],
            [
                'name' => 'Fill in ie or ei: bel___ve',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PREFIXES, WORD MEANINGS & SPELLING (IE / EI)',
                'solution' => 'The correct spelling is "believe" (i before e).',
                'options' => [
                    ['believe (ie)', true],
                    ['beleive (ei)', false],
                    ['beleeve (ee)', false],
                    ['belive (i)', false],
                ],
            ],
            [
                'name' => 'Fill in ie or ei: rec___ve',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PREFIXES, WORD MEANINGS & SPELLING (IE / EI)',
                'solution' => 'The correct spelling is "receive" (e before i after c).',
                'options' => [
                    ['receive (ei)', true],
                    ['recieve (ie)', false],
                    ['receeve (ee)', false],
                    ['recive (i)', false],
                ],
            ],

            // Silent Letters, Collocations & Clauses (Q21-Q26)
            [
                'name' => 'Identify the silent letter in the word "wrath":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SILENT LETTERS, COLLOCATIONS & CLAUSES',
                'solution' => 'In "wrath" (/rɒθ/), the initial "w" is silent.',
                'options' => [
                    ['w', true],
                    ['r', false],
                    ['a', false],
                    ['t', false],
                ],
            ],
            [
                'name' => 'Identify the silent letter in the word "honour":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SILENT LETTERS, COLLOCATIONS & CLAUSES',
                'solution' => 'In "honour" (/ˈɒn.ər/), the initial "h" is silent.',
                'options' => [
                    ['h', true],
                    ['o', false],
                    ['r', false],
                    ['n', false],
                ],
            ],
            [
                'name' => 'Choose the fitting collocation: They climbed to the _______ of the mountain at sunrise.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SILENT LETTERS, COLLOCATIONS & CLAUSES',
                'solution' => '"Summit of the mountain" is the standard collocation (though "peak" also exists, "summit" is paired here with "climbed to the summit of the mountain").',
                'options' => [
                    ['summit', true],
                    ['floor', false],
                    ['corner', false],
                    ['carpet', false],
                ],
            ],
            [
                'name' => 'Choose the fitting collocation: The hikers crossed the _______ desert under a bright sun.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SILENT LETTERS, COLLOCATIONS & CLAUSES',
                'solution' => '"Barren desert" is a natural English collocation describing dry, lifeless land.',
                'options' => [
                    ['barren', true],
                    ['heavy', false],
                    ['juicy', false],
                    ['loud', false],
                ],
            ],
            [
                'name' => 'Identify the main clause in: "Though she was tired, Meera finished her duty."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SILENT LETTERS, COLLOCATIONS & CLAUSES',
                'solution' => '"Meera finished her duty" can stand alone as a complete sentence, so it is the main clause.',
                'options' => [
                    ['Meera finished her duty', true],
                    ['Though she was tired', false],
                    ['Though she', false],
                    ['was tired, Meera', false],
                ],
            ],
            [
                'name' => 'Identify the subordinate clause in: "We stayed indoors because heavy rain began."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SILENT LETTERS, COLLOCATIONS & CLAUSES',
                'solution' => '"Because heavy rain began" begins with the subordinating conjunction "because" and depends on the main clause.',
                'options' => [
                    ['because heavy rain began', true],
                    ['We stayed indoors', false],
                    ['heavy rain', false],
                    ['stayed indoors because', false],
                ],
            ],

            // Direct/Indirect Speech & Unit Knowledge Checks (Q27-Q42)
            [
                'name' => 'Change to indirect speech: Rohan said, "I admire our brave soldiers."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: DIRECT/INDIRECT SPEECH & UNIT KNOWLEDGE',
                'solution' => 'In indirect speech, "I" shifts to "he", "admire" shifts to past "admired", and "our" shifts to "their" (or "our"): "Rohan said that he admired their brave soldiers."',
                'options' => [
                    ['Rohan said that he admired their brave soldiers.', true],
                    ['Rohan said that I admire our brave soldiers.', false],
                    ['Rohan told that he will admired brave soldiers.', false],
                    ['Rohan asked if he admiring brave soldiers.', false],
                ],
            ],
            [
                'name' => 'Change to indirect speech: The teacher said to the class, "Read the citation carefully."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: DIRECT/INDIRECT SPEECH & UNIT KNOWLEDGE',
                'solution' => 'Imperative sentences use an infinitive in indirect speech: "The teacher told the class to read the citation carefully."',
                'options' => [
                    ['The teacher told the class to read the citation carefully.', true],
                    ['The teacher told the class read the citation carefully.', false],
                    ['The teacher said that read the citation carefully.', false],
                    ['The teacher asked the class reading the citation.', false],
                ],
            ],
            [
                'name' => 'Which word means a state or country controlled by a stronger power?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: DIRECT/INDIRECT SPEECH & UNIT KNOWLEDGE',
                'solution' => 'A "vassal" state is subordinate to and controlled by a stronger power.',
                'options' => [
                    ['vassal', true],
                    ['sovereign', false],
                    ['valiant', false],
                    ['memoir', false],
                ],
            ],
            [
                'name' => 'Which word means having complete self-rule and authority?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: DIRECT/INDIRECT SPEECH & UNIT KNOWLEDGE',
                'solution' => '"Sovereign" means independent and possessing supreme self-rule.',
                'options' => [
                    ['sovereign', true],
                    ['rash', false],
                    ['vassal', false],
                    ['timid', false],
                ],
            ],
            [
                'name' => 'Choose the opposite quality of "brave":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: DIRECT/INDIRECT SPEECH & UNIT KNOWLEDGE',
                'solution' => '"Cowardly" is the antonym of "brave", whereas "valiant" is a synonym.',
                'options' => [
                    ['cowardly', true],
                    ['valiant', false],
                    ['gallant', false],
                    ['undaunted', false],
                ],
            ],
            [
                'name' => 'Choose a word related in meaning to "brave":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: DIRECT/INDIRECT SPEECH & UNIT KNOWLEDGE',
                'solution' => '"Gallant" means brave, noble, and heroic.',
                'options' => [
                    ['gallant', true],
                    ['timid', false],
                    ['fearful', false],
                    ['shy', false],
                ],
            ],
            [
                'name' => 'In A.P.J. Abdul Kalam\'s poem "My Dear Soldiers", how do soldiers tread lonely expanses?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: DIRECT/INDIRECT SPEECH & UNIT KNOWLEDGE',
                'solution' => 'The poem describes soldiers treading lonely expanses "as yogis".',
                'options' => [
                    ['as yogis', true],
                    ['as merchants', false],
                    ['as tourists', false],
                    ['as sailors', false],
                ],
            ],
            [
                'name' => 'In "My Dear Soldiers", what do the wind chimes of the land vibrate?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: DIRECT/INDIRECT SPEECH & UNIT KNOWLEDGE',
                'solution' => 'In the poem, the wind chimes of the land vibrate "your feat".',
                'options' => [
                    ['your feat', true],
                    ['your boat', false],
                    ['your lamp', false],
                    ['your map', false],
                ],
            ],
            [
                'name' => 'What is the motto of the Indian Army?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: DIRECT/INDIRECT SPEECH & UNIT KNOWLEDGE',
                'solution' => 'The motto of the Indian Army is "Service Before Self".',
                'options' => [
                    ['Service Before Self', true],
                    ['Touch the Sky with Glory', false],
                    ['May the Lord of the Oceans Be Auspicious', false],
                    ['Always Alert in Silence', false],
                ],
            ],
            [
                'name' => 'What is the motto of the Indian Air Force?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: DIRECT/INDIRECT SPEECH & UNIT KNOWLEDGE',
                'solution' => 'The motto of the Indian Air Force is "Touch the Sky with Glory" (Nabhah Sprisham Deeptam).',
                'options' => [
                    ['Touch the Sky with Glory', true],
                    ['Service Before Self', false],
                    ['Unity and Discipline', false],
                    ['Victory Through Paper', false],
                ],
            ],
            [
                'name' => 'Combine with "because": The match was delayed. It rained heavily.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: DIRECT/INDIRECT SPEECH & UNIT KNOWLEDGE',
                'solution' => '"Because" introduces the reason: "The match was delayed because it rained heavily."',
                'options' => [
                    ['The match was delayed because it rained heavily.', true],
                    ['It rained heavily because the match was delayed.', false],
                    ['The match was delayed, because and it rained.', false],
                    ['Because the match delayed, it rained.', false],
                ],
            ],
            [
                'name' => 'Combine with "when": The crowd cheered. The flag was hoisted.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: DIRECT/INDIRECT SPEECH & UNIT KNOWLEDGE',
                'solution' => '"The crowd cheered when the flag was hoisted." clearly links the action and the time it happened.',
                'options' => [
                    ['The crowd cheered when the flag was hoisted.', true],
                    ['The flag was cheered when the crowd hoisted.', false],
                    ['When cheered, the crowd hoisted.', false],
                    ['The crowd hoisted when the flag cheered.', false],
                ],
            ],
            [
                'name' => 'Which letter is silent in the word "knowledge"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: DIRECT/INDIRECT SPEECH & UNIT KNOWLEDGE',
                'solution' => 'In "knowledge" (/ˈnɒl.ɪdʒ/), the initial "k" (and final "e", though "k" is the classic silent consonant) is silent; "k" is silent.',
                'options' => [
                    ['k', true],
                    ['n', false],
                    ['l', false],
                    ['g', false],
                ],
            ],
            [
                'name' => 'True or False: "Dense forest" is a natural English collocation in "Dense forests form a rich habitat in the valley."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: DIRECT/INDIRECT SPEECH & UNIT KNOWLEDGE',
                'solution' => 'True. "Dense forest" is a standard, natural collocation.',
                'options' => [
                    ['True', true],
                    ['False', false],
                ],
            ],
            [
                'name' => 'What is an acrostic poem?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: DIRECT/INDIRECT SPEECH & UNIT KNOWLEDGE',
                'solution' => 'An acrostic poem is one where the first letters of each line spell out a word or message vertically.',
                'options' => [
                    ['A poem where the first letters of lines spell a word vertically', true],
                    ['A four-line rhyming riddle about numbers', false],
                    ['A formal letter to a school principal', false],
                    ['A list of grammar rules in alphabetical order', false],
                ],
            ],
            [
                'name' => 'What is a memoir?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: DIRECT/INDIRECT SPEECH & UNIT KNOWLEDGE',
                'solution' => 'A memoir is a written account of a person\'s own life, memories, and experiences.',
                'options' => [
                    ['An account of one\'s personal life and experiences', true],
                    ['A dictionary of grammar rules', false],
                    ['A weather forecast for coastal towns', false],
                    ['A timetable of passenger trains', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'Letter to a Friend: Which option best describes how the Armed Forces help during peacetime?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Letter, Acrostic Poem, Dialogue, Gratitude, Grammar & Nation-Building)',
                'solution' => 'A warm letter to a friend clearly explains peacetime service such as disaster rescue, building bridges/roads, and running medical camps.',
                'options' => [
                    ['Dear Meera, Did you know our Armed Forces also rescue people during floods, build emergency bridges, and run medical camps in peacetime? Warmly, Aarav.', true],
                    ['Dear Friend, Soldiers only march in parades and never help during disasters.', false],
                    ['To The Editor, Please send me a train ticket.', false],
                    ['Floods, bridges, camps, roads.', false],
                ],
            ],
            [
                'name' => 'Acrostic Poem: Which option is a valid acrostic poem on the word BRAVE?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Letter, Acrostic Poem, Dialogue, Gratitude, Grammar & Nation-Building)',
                'solution' => 'Each line begins in order with the letters B-R-A-V-E and reflects courage and service.',
                'options' => [
                    ['Bold hearts stand tall / Ready in every storm / Always guarding peace / Valiant in duty / Ever inspiring us', true],
                    ['Soldiers are brave and kind and help our country every day.', false],
                    ['One, two, three, four, five lines without matching letters.', false],
                    ['Courage / Peace / Joy / Hope / Trust', false],
                ],
            ],
            [
                'name' => 'Conversation Writing: Which option shows a realistic, respectful dialogue between classmates on women in history and nation-building?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Letter, Acrostic Poem, Dialogue, Gratitude, Grammar & Nation-Building)',
                'solution' => 'A natural dialogue uses clear speaker turns and highlights historical and modern contributions of women.',
                'options' => [
                    ['Riya: "Leaders like Rani Abbakka showed fearless courage." | Kabir: "Yes, and women scientists and teachers continue building our nation every day."', true],
                    ['Riya: "Hello." | Kabir: "Goodbye." | Riya: "Okay."', false],
                    ['Women never took part in history or science.', false],
                    ['Dialogue means writing a single word ten times.', false],
                ],
            ],
            [
                'name' => 'Note of Gratitude: Which option is the most sincere note thanking brave soldiers or community helpers?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Letter, Acrostic Poem, Dialogue, Gratitude, Grammar & Nation-Building)',
                'solution' => 'A heartfelt note of gratitude expresses thanks, acknowledges selfless service, and wishes helpers safety and strength.',
                'options' => [
                    ['Dear Brave Soldiers, Thank you for guarding our borders in harsh weather so we can learn and live in peace. We deeply respect your selfless service!', true],
                    ['Dear Diary, Today I ate lunch and went to play cricket.', false],
                    ['Nobody needs to thank helpers because it is just their job.', false],
                    ['Please send two notebooks to the library.', false],
                ],
            ],
            [
                'name' => 'Prefixes & Word Building: Which option correctly uses words formed with prefixes (un-, dis-, im-, extra-)?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Letter, Acrostic Poem, Dialogue, Gratitude, Grammar & Nation-Building)',
                'solution' => '"Undaunted", "immortal", and "extraordinary" are correctly formed and used in context.',
                'options' => [
                    ['The undaunted sailors faced the storm. Heroes leave immortal memories through extraordinary courage.', true],
                    ['The disdaunted sailors were exmortal and antiordinary.', false],
                    ['We unbuilt the immortal sandwich yesterday.', false],
                    ['She reordinary her homework before imsleeping.', false],
                ],
            ],
            [
                'name' => 'Main & Subordinate Clauses: Which option shows three well-formed complex sentences using because, though, and when?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Letter, Acrostic Poem, Dialogue, Gratitude, Grammar & Nation-Building)',
                'solution' => 'Each sentence properly pairs a main clause with a subordinate clause introduced by "because", "though", or "when".',
                'options' => [
                    ['We cheered when the flag rose. Though the climb was hard, they reached the fort. I admire them because they serve selflessly.', true],
                    ['When the flag rose. Because they serve. Though the climb.', false],
                    ['We cheered because when though the flag.', false],
                    ['They reached the fort and it was sunny.', false],
                ],
            ],
            [
                'name' => 'Direct to Indirect Speech: Which option correctly converts a statement and a request/advice into indirect speech?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Letter, Acrostic Poem, Dialogue, Gratitude, Grammar & Nation-Building)',
                'solution' => 'Statements shift tense and pronouns ("she respected..."), while requests/advice use an infinitive ("advised us to work...").',
                'options' => [
                    ['Meera said that she respected the soldiers. The teacher advised us to work honestly every day.', true],
                    ['Meera said that I respect the soldiers. The teacher advised us work honestly.', false],
                    ['Meera told that she respecting soldiers.', false],
                    ['The teacher said us to working honestly.', false],
                ],
            ],
            [
                'name' => 'Courage & Nation-Building: Which option best explains why remembering sacrifices and serving honestly strengthens a community?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Letter, Acrostic Poem, Dialogue, Gratitude, Grammar & Nation-Building)',
                'solution' => 'Remembering sacrifices inspires gratitude and unity, while honest service builds trust and a stronger society.',
                'options' => [
                    ['Remembering past sacrifices teaches us gratitude and unity. When citizens also serve with honesty in daily life, communities grow fairer and stronger.', true],
                    ['Forgetting history makes people work harder.', false],
                    ['Honesty is only important for soldiers, not everyday citizens.', false],
                    ['Communities grow stronger when nobody helps their neighbours.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Bravehearts, Assessment',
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
