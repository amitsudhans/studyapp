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

class Class9Chapter8DreamsAndPerseveranceSeeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("Dreams and Perseverance, Assessment") under CBSE/NCERT -> Class 9 -> English -> Chapter 8: Dreams and Perseverance.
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
                'name' => 'Chapter 8: Dreams and Perseverance',
                'subject_id' => $subject->id,
                'standard_id' => $standard->id,
            ],
            ['syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (Questions 1–6)\n"
            .'For months, Dev spent every evening sketching bridges and testing small wooden models at his study desk. '
            .'Friends admired his neat drawings, yet reminded him that building real structures takes years of patient study and hard work. '
            .'Instead of feeling discouraged, Dev used their advice to stay focused and kept learning step by step.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'Standing outside the auditorium before her first debate, Meera felt her hands trembling and wondered whether she should step back. '
            .'She took a deep breath, reminded herself of her weeks of preparation, and walked onto the stage. '
            .'Once she began speaking clearly, her nervousness faded into steady confidence.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'What did Dev spend every evening doing at his study desk?',
                'description' => $passage1,
                'solution' => 'Dev spent every evening sketching bridges and testing small wooden models at his study desk.',
                'options' => [
                    ['Sketching bridges and testing small wooden models', true],
                    ['Writing formal emails to design institutes', false],
                    ['Playing chess with his grandfather', false],
                    ['Sorting old postage stamps in an album', false],
                ],
            ],
            [
                'name' => 'What did Dev\'s friends remind him about building real structures?',
                'description' => $passage1,
                'solution' => 'They reminded him that building real structures takes years of patient study and hard work.',
                'options' => [
                    ['That it takes years of patient study and hard work', true],
                    ['That wooden models are impossible to build', false],
                    ['That neat drawings are enough on their own', false],
                    ['That only adults can sketch bridges', false],
                ],
            ],
            [
                'name' => 'How did Dev respond to his friends\' advice instead of feeling discouraged?',
                'description' => $passage1,
                'solution' => 'He used their advice to stay focused and kept learning step by step.',
                'options' => [
                    ['He used their advice to stay focused and kept learning step by step', true],
                    ['He threw away his wooden models and stopped drawing', false],
                    ['He argued with his friends and left the room', false],
                    ['He asked his friends to build the models for him', false],
                ],
            ],
            [
                'name' => 'What material did Dev use to test small models?',
                'description' => $passage1,
                'solution' => 'The passage states he was testing small wooden models.',
                'options' => [
                    ['Wood', true],
                    ['Clay', false],
                    ['Glass', false],
                    ['Brass', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Instead of feeling discouraged, Dev used their advice to stay _______ and kept learning step by step.',
                'description' => $passage1,
                'solution' => 'The passage states: "Dev used their advice to stay focused".',
                'options' => [
                    ['focused', true],
                    ['sleepy', false],
                    ['anxious', false],
                    ['careless', false],
                ],
            ],
            [
                'name' => 'True or False: Dev gave up his sketches after his friends mentioned hard work.',
                'description' => $passage1,
                'solution' => 'False. Instead of feeling discouraged, he stayed focused and kept learning step by step.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'How did Meera feel outside the auditorium before her first debate?',
                'description' => $passage2,
                'solution' => 'Her hands were trembling and she wondered whether she should step back.',
                'options' => [
                    ['Her hands trembled and she wondered whether to step back', true],
                    ['She felt bored and wanted to take a nap', false],
                    ['She felt completely relaxed and overconfident', false],
                    ['She was angry with the debate judges', false],
                ],
            ],
            [
                'name' => 'What helped Meera walk onto the stage despite her fear?',
                'description' => $passage2,
                'solution' => 'She took a deep breath and reminded herself of her weeks of preparation.',
                'options' => [
                    ['Taking a deep breath and reminding herself of her weeks of preparation', true],
                    ['Reading a comic book in the hallway', false],
                    ['Asking another student to speak in her place', false],
                    ['Leaving the auditorium for fifteen minutes', false],
                ],
            ],
            [
                'name' => 'What happened to Meera\'s nervousness once she began speaking clearly?',
                'description' => $passage2,
                'solution' => 'Once she began speaking clearly, her nervousness faded into steady confidence.',
                'options' => [
                    ['It faded into steady confidence', true],
                    ['It grew stronger until she stopped speaking', false],
                    ['It made her forget her entire speech', false],
                    ['It caused the audience to leave', false],
                ],
            ],
            [
                'name' => 'Where was Meera standing before her debate?',
                'description' => $passage2,
                'solution' => 'She was standing outside the auditorium.',
                'options' => [
                    ['Outside the auditorium', true],
                    ['At the village post office', false],
                    ['In a quiet library corner', false],
                    ['Beside a canal path', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: What is the main message of this passage?',
                'description' => $passage2,
                'solution' => 'Facing the initial moment of fear with preparation and self-belief builds confidence.',
                'options' => [
                    ['Facing the initial moment of fear with preparation and self-belief builds confidence', true],
                    ['Debaters never feel nervous before speaking in public', false],
                    ['Meera refused to go on stage', false],
                    ['Preparation is unnecessary for public speaking', false],
                ],
            ],
            [
                'name' => 'True or False: Meera\'s nervousness grew stronger while she was speaking.',
                'description' => $passage2,
                'solution' => 'False. Once she began speaking clearly, her nervousness faded into steady confidence.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section B — Grammar & Vocabulary (Q13-Q42)
            [
                'name' => 'Match "imperative" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, IDIOMS & LATIN EXPRESSIONS',
                'solution' => '"Imperative" (adjective) means of vital importance; necessary or urgent.',
                'options' => [
                    ['necessary or urgent', true],
                    ['optional', false],
                    ['unimportant', false],
                    ['delayed', false],
                ],
            ],
            [
                'name' => 'Match "buoyed up" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, IDIOMS & LATIN EXPRESSIONS',
                'solution' => '"Buoyed up" means kept afloat, lifted, or supported in spirit and confidence.',
                'options' => [
                    ['kept afloat or supported in spirit', true],
                    ['pulled down heavily', false],
                    ['forgotten quickly', false],
                    ['locked in a room', false],
                ],
            ],
            [
                'name' => 'Match "wistfully" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, IDIOMS & LATIN EXPRESSIONS',
                'solution' => '"Wistfully" means with a feeling of vague, regretful longing or pensive yearning.',
                'options' => [
                    ['longingly or with pensive yearning', true],
                    ['angrily and loudly', false],
                    ['carelessly in a rush', false],
                    ['proudly and boastfully', false],
                ],
            ],
            [
                'name' => 'Match "status quo" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, IDIOMS & LATIN EXPRESSIONS',
                'solution' => '"Status quo" is a Latin phrase meaning the existing state of affairs or keeping things unchanged.',
                'options' => [
                    ['the existing state of affairs or keeping things unchanged', true],
                    ['a sudden revolution', false],
                    ['a future dream', false],
                    ['a stage rehearsal', false],
                ],
            ],
            [
                'name' => 'Match "dreamscape" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, IDIOMS & LATIN EXPRESSIONS',
                'solution' => '"Dreamscape" is a scene, landscape, or world of dreams.',
                'options' => [
                    ['a scene or world of dreams', true],
                    ['a train timetable', false],
                    ['a wooden bridge model', false],
                    ['a dictionary entry', false],
                ],
            ],
            [
                'name' => 'Choose the "-scape" word for a view of land, hills, or countryside:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, IDIOMS & LATIN EXPRESSIONS',
                'solution' => '"Landscape" refers to all the visible features of an area of land, hills, or countryside.',
                'options' => [
                    ['landscape', true],
                    ['cityscape', false],
                    ['seascape', false],
                    ['soundscape', false],
                ],
            ],
            [
                'name' => 'Choose the Latin expression for "for example":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, IDIOMS & LATIN EXPRESSIONS',
                'solution' => '"Exempli gratia" (abbreviated e.g.) is the Latin phrase meaning "for example".',
                'options' => [
                    ['exempli gratia', true],
                    ['quid pro quo', false],
                    ['status quo', false],
                    ['ad hoc', false],
                ],
            ],
            [
                'name' => 'Choose the Latin expression for "into the middle of things":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, IDIOMS & LATIN EXPRESSIONS',
                'solution' => '"In media res" (or in medias res) means into the middle of a narrative or situation.',
                'options' => [
                    ['in media res', true],
                    ['per se', false],
                    ['et cetera', false],
                    ['bona fide', false],
                ],
            ],

            // Conditionals, Modal 'Could', Tenses & Poetic Devices (Q21-Q28)
            [
                'name' => 'Complete the first conditional with an imperative: If the idea excites you, _______.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: CONDITIONALS, MODAL COULD, TENSES & POETIC DEVICES',
                'solution' => 'A first conditional with an imperative uses Simple Present in the if-clause and a base verb command/advice in the main clause: "explore it whole-heartedly".',
                'options' => [
                    ['explore it whole-heartedly', true],
                    ['you had explored it yesterday', false],
                    ['if you explored it tomorrow', false],
                    ['exploring it with friends', false],
                ],
            ],
            [
                'name' => 'Identify the function of "could" in: "It could be in any field—sports, science, arts, business or design."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: CONDITIONALS, MODAL COULD, TENSES & POETIC DEVICES',
                'solution' => '"Could" expresses possibility—that a dream or talent may lie in any of those fields.',
                'options' => [
                    ['possibility', true],
                    ['past ability', false],
                    ['obligation', false],
                    ['prohibition', false],
                ],
            ],
            [
                'name' => 'Identify the function of "could" in: "I wish I could be this or the other."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: CONDITIONALS, MODAL COULD, TENSES & POETIC DEVICES',
                'solution' => 'After "I wish", "could" expresses an unreal or hypothetical wish.',
                'options' => [
                    ['unreal or hypothetical wish', true],
                    ['polite request', false],
                    ['past habit', false],
                    ['certainty', false],
                ],
            ],
            [
                'name' => 'Fill in the right form of "help" in simple present: Experiential learning _______ students gain practical knowledge.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: CONDITIONALS, MODAL COULD, TENSES & POETIC DEVICES',
                'solution' => 'Singular subject "Experiential learning" takes "helps" in Simple Present.',
                'options' => [
                    ['helps', true],
                    ['help', false],
                    ['helping', false],
                    ['were helping', false],
                ],
            ],
            [
                'name' => 'Fill in the right form: After completing a task, learners _______ on what went well.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: CONDITIONALS, MODAL COULD, TENSES & POETIC DEVICES',
                'solution' => '"Must reflect" expresses necessity/advice cleanly after the plural subject "learners".',
                'options' => [
                    ['must reflect', true],
                    ['must reflecting', false],
                    ['reflects', false],
                    ['was reflect', false],
                ],
            ],
            [
                'name' => 'Identify the poetic device in: "The first step is the hardest."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: CONDITIONALS, MODAL COULD, TENSES & POETIC DEVICES',
                'solution' => 'Taking a "first step" represents beginning a difficult task or life change—a metaphor.',
                'options' => [
                    ['Metaphor', true],
                    ['Hyperbole', false],
                    ['Simile', false],
                    ['Onomatopoeia', false],
                ],
            ],
            [
                'name' => 'Identify the poetic device in: "Will it pull you forward / Or push you back in fear?"',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: CONDITIONALS, MODAL COULD, TENSES & POETIC DEVICES',
                'solution' => 'Asking a thought-provoking question for emphasis rather than expecting a spoken answer is a rhetorical question.',
                'options' => [
                    ['Rhetorical question', true],
                    ['Simile', false],
                    ['Personification', false],
                    ['Alliteration', false],
                ],
            ],
            [
                'name' => 'What is "antithesis" in poetry or prose?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: CONDITIONALS, MODAL COULD, TENSES & POETIC DEVICES',
                'solution' => 'Antithesis pairs contrasting or opposite ideas in a balanced parallel structure for emphasis (e.g., "pull you forward / Or push you back").',
                'options' => [
                    ['Pairing contrasting or opposite ideas in a parallel structure for emphasis', true],
                    ['Rhyming every single word in a stanza', false],
                    ['Repeating the exact same noun five times', false],
                    ['Writing without punctuation marks', false],
                ],
            ],

            // Unit Knowledge Checks (Q29-Q42)
            [
                'name' => 'In "Follow That Dream", who writes the letter, and to whom is it addressed?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE CHECKS',
                'solution' => 'Irene Chua writes the letter to her daughter, Ming.',
                'options' => [
                    ['Irene Chua to her daughter, Ming', true],
                    ['Ming to her mother, Irene Chua', false],
                    ['Robert Langley to his students', false],
                    ['Khetaram to his grandson', false],
                ],
            ],
            [
                'name' => 'According to the letter "Follow That Dream", how long does it typically take to reach a world-class standard in a field through singular, intensive pursuit?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE CHECKS',
                'solution' => 'The letter notes it typically takes at least ten years of singular, intensive pursuit.',
                'options' => [
                    ['At least ten years', true],
                    ['Two weeks', false],
                    ['Three months', false],
                    ['One summer afternoon', false],
                ],
            ],
            [
                'name' => 'How does the mother explain that a person\'s dreams can change over time?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE CHECKS',
                'solution' => 'She explains that life itself may shift goals and aspirations, and new dreams can be just as meaningful as earlier ones.',
                'options' => [
                    ['Life itself may shift goals and aspirations, and new dreams can be just as meaningful as earlier ones', true],
                    ['Dreams never change once chosen in childhood', false],
                    ['Changing dreams means a person has failed completely', false],
                    ['Only adults are allowed to choose new goals', false],
                ],
            ],
            [
                'name' => 'What does the mother mean by "not going to put a wet blanket on your dreams"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE CHECKS',
                'solution' => 'She means she is not going to discourage or dampen Ming\'s enthusiasm, though she wants her to consider effort and time realistically.',
                'options' => [
                    ['She is not going to discourage or dampen Ming\'s enthusiasm, though she wants her to consider effort and time', true],
                    ['She wants Ming to stop dreaming immediately', false],
                    ['She plans to wash heavy blankets in winter', false],
                    ['She forbids Ming from joining any workshop', false],
                ],
            ],
            [
                'name' => 'In Robert Langley\'s poem "Believe in Yourself", what does "There is no crowd to see" suggest?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE CHECKS',
                'solution' => 'It suggests that personal growth and tough choices depend largely on individual effort and inner resolve, even when nobody is watching.',
                'options' => [
                    ['Personal growth and tough choices depend largely on individual effort and inner resolve', true],
                    ['Nobody ever watches school sports matches', false],
                    ['Auditoriums are always empty during debates', false],
                    ['Applause is the only reason to try hard', false],
                ],
            ],
            [
                'name' => 'Why does the speaker in "Believe in Yourself" say "This isn\'t how we grow" after mentioning the ease of comfort?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE CHECKS',
                'solution' => 'Staying only in a comfortable routine prevents real growth, learning, and self-development.',
                'options' => [
                    ['Staying only in a comfortable routine prevents real growth and development', true],
                    ['Comfort always harms physical health immediately', false],
                    ['Trees cannot grow in warm spring weather', false],
                    ['Studying at a desk is too comfortable', false],
                ],
            ],
            [
                'name' => 'What is the overall tone of "Believe in Yourself"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE CHECKS',
                'solution' => 'The poem has a motivational, encouraging, and resolute tone.',
                'options' => [
                    ['Motivational, encouraging, and resolute', true],
                    ['Gloomy and defeated', false],
                    ['Sarcastic and angry', false],
                    ['Indifferent and bored', false],
                ],
            ],
            [
                'name' => 'What does "The first step is the hardest" signify in personal growth?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE CHECKS',
                'solution' => 'Starting a difficult change or unfamiliar journey takes the greatest courage, after which momentum builds.',
                'options' => [
                    ['Starting a difficult change or unfamiliar journey takes the greatest courage, after which momentum builds', true],
                    ['Walking on stone stairs is physically painful', false],
                    ['Only the first day of school requires effort', false],
                    ['Finishing a project is easier without starting', false],
                ],
            ],
            [
                'name' => 'What does "insight" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE CHECKS',
                'solution' => '"Insight" means a clear, accurate, and deep understanding of a person or situation.',
                'options' => [
                    ['A clear and deep understanding', true],
                    ['Total confusion', false],
                    ['A quick guess', false],
                    ['An outward appearance', false],
                ],
            ],
            [
                'name' => 'What does "singularly" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE CHECKS',
                'solution' => '"Singularly" means exclusively, remarkably, or in a uniquely focused way.',
                'options' => [
                    ['Exclusively or remarkably', true],
                    ['Carelessly and randomly', false],
                    ['Slowly and lazily', false],
                    ['Loudly and noisily', false],
                ],
            ],
            [
                'name' => 'What does "plunge" mean in the context of pursuing a goal?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE CHECKS',
                'solution' => '"Plunge" means to throw oneself energetically and whole-heartedly into an activity.',
                'options' => [
                    ['Throw oneself energetically into an activity', true],
                    ['Hesitate forever without trying', false],
                    ['Walk away quietly', false],
                    ['Refuse to take risks', false],
                ],
            ],
            [
                'name' => 'What does "burn in your blood" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE CHECKS',
                'solution' => '"Burn in your blood" means to have a deep, passionate drive, enthusiasm, or desire.',
                'options' => [
                    ['Have a deep, passionate drive or desire', true],
                    ['Feel cold in winter', false],
                    ['Lose interest quickly', false],
                    ['Feel sleepy after lunch', false],
                ],
            ],
            [
                'name' => 'What does "wishful thinking" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE CHECKS',
                'solution' => '"Wishful thinking" means hopeful beliefs or desires not backed by realistic planning, facts, or action.',
                'options' => [
                    ['Hopeful beliefs not backed by realistic planning or action', true],
                    ['Careful scientific research', false],
                    ['Step-by-step daily practice', false],
                    ['Honest advice from friends', false],
                ],
            ],
            [
                'name' => 'What does "course through your veins" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE CHECKS',
                'solution' => '"Course through your veins" means to flow strongly and energetically through one\'s body or spirit.',
                'options' => [
                    ['Flow strongly through one\'s body or spirit', true],
                    ['Stand completely still', false],
                    ['Fade away quietly', false],
                    ['Freeze in cold weather', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'Formal Enquiry Email: Which option uses proper formal email headers, polite tone, no abbreviations, and a complete sign-off?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Enquiry Email, Speech, Expressions, Conditionals, Modal Could, Latin Terms & Growth)',
                'solution' => 'A formal email includes Subject line, polite salutation, clear enquiry without slang/abbreviations, and a formal sign-off.',
                'options' => [
                    ['Subject: Enquiry Regarding Summer Design Workshop | Respected Director, Kindly share the schedule, eligibility, and fee details. Yours sincerely, Dev Sharma.', true],
                    ['Hey Director! Plz send info abt the workshop asap!!', false],
                    ['Dear Diary, I sketched a bridge at my desk today.', false],
                    ['Landscape, dreamscape, status quo.', false],
                ],
            ],
            [
                'name' => 'Morning Assembly Speech: Which option best opens a speech on "Turning Challenges into Opportunities"?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Enquiry Email, Speech, Expressions, Conditionals, Modal Could, Latin Terms & Growth)',
                'solution' => 'An assembly speech greets the Principal, teachers, and peers warmly, hooks the audience, and states the central theme clearly.',
                'options' => [
                    ['Respected Principal, teachers, and dear friends, good morning! Have you ever noticed how our toughest moments often become our greatest teachers?', true],
                    ['Challenges are hard. Thank you.', false],
                    ['NOTICE: Debate practice begins at 4 PM.', false],
                    ['To The Editor, Please publish my letter.', false],
                ],
            ],
            [
                'name' => 'Figurative Expressions: Which option uses Unit 8 expressions ("uphill task", "buoyed up", "wishful thinking", "wet blanket") accurately?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Enquiry Email, Speech, Expressions, Conditionals, Modal Could, Latin Terms & Growth)',
                'solution' => '"Uphill task", "buoyed up", and "wishful thinking" are all used naturally and accurately.',
                'options' => [
                    ['Mastering bridge design is an uphill task requiring more than wishful thinking, yet Dev stayed buoyed up by his friends\' encouragement.', true],
                    ['She put a wet blanket on the wooden bridge to dry it.', false],
                    ['Wishful thinking means studying for ten years.', false],
                    ['He buoyed up the debate stage with a hammer.', false],
                ],
            ],
            [
                'name' => 'First Conditional + Imperative: Which option uses a first-conditional sentence with an imperative in the main clause?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Enquiry Email, Speech, Expressions, Conditionals, Modal Could, Latin Terms & Growth)',
                'solution' => '"If you feel nervous before speaking, take a deep breath" pairs an if-clause (Simple Present) with an imperative ("take").',
                'options' => [
                    ['If you feel nervous before speaking, take a deep breath. If a dream excites you, pursue it with patience.', true],
                    ['If you felt nervous yesterday, take a deep breath.', false],
                    ['If the idea excites you, you would explore it.', false],
                    ['Taking a deep breath if you feel nervous.', false],
                ],
            ],
            [
                'name' => 'Modal "Could" in Context: Which option accurately uses "could" for possibility, past ability, and polite request?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Enquiry Email, Speech, Expressions, Conditionals, Modal Could, Latin Terms & Growth)',
                'solution' => 'Each sentence demonstrates a distinct, accurate use of "could".',
                'options' => [
                    ['This path could lead to success (possibility). | At ten, she could sketch bridges neatly (past ability). | Could you share your feedback? (request)', true],
                    ['She coulds sketch bridges yesterday (request).', false],
                    ['Could I am winning the debate tomorrow? (possibility)', false],
                    ['He coulded walk onto the stage (past ability).', false],
                ],
            ],
            [
                'name' => 'Latin Terms in Sentences: Which option accurately uses Latin expressions (e.g., per se, ad hoc, status quo)?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Enquiry Email, Speech, Expressions, Conditionals, Modal Could, Latin Terms & Growth)',
                'solution' => '"Status quo", "per se", and "e.g." are all used accurately in context.',
                'options' => [
                    ['Challenging the status quo takes courage. Preparation per se is not enough without action—e.g., testing models or practising speeches.', true],
                    ['She ate a status quo with per se sauce.', false],
                    ['In media res means the final page of a book.', false],
                    ['Exempli gratia means thank you very much.', false],
                ],
            ],
            [
                'name' => 'Effort, Sacrifice & Support Networks: Which option explains why persistence, realistic planning, and supportive people matter when chasing a dream?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Enquiry Email, Speech, Expressions, Conditionals, Modal Could, Latin Terms & Growth)',
                'solution' => 'Realistic planning turns dreams into achievable steps, persistence sustains effort over years, and mentors/friends keep us buoyed up.',
                'options' => [
                    ['Realistic planning turns hopes into steady steps, persistence carries us through long years of study, and supportive friends or mentors keep us buoyed up.', true],
                    ['Chasing a dream requires only wishful thinking and no planning.', false],
                    ['Supportive friends always put a wet blanket on new ideas.', false],
                    ['World-class skill arrives in two days without effort.', false],
                ],
            ],
            [
                'name' => 'Stepping Out of Comfort Zones: Which option reflects on how overcoming fear of the first step helps a person grow?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Enquiry Email, Speech, Expressions, Conditionals, Modal Could, Latin Terms & Growth)',
                'solution' => 'Taking the first courageous step—even when hands tremble—transforms fear into momentum, learning, and lasting confidence.',
                'options' => [
                    ['Although the first step feels daunting, facing fear builds momentum, turns hesitation into confidence, and helps us grow beyond easy routines.', true],
                    ['Staying inside comfort zones is the fastest way to grow.', false],
                    ['Fear disappears only if we never try anything new.', false],
                    ['The first step is always easier than the tenth step.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Dreams and Perseverance, Assessment',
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
