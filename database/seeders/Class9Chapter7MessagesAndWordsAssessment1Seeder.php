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

class Class9Chapter7MessagesAndWordsAssessment1Seeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("Messages and Words, Assessment-1") under CBSE/NCERT -> Class 9 -> English -> Chapter 7: Messages and Words.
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
                'name' => 'Chapter 7: Messages and Words',
                'subject_id' => $subject->id,
                'standard_id' => $standard->id,
            ],
            ['syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (Questions 1–6)\n"
            .'In a remote hill village where buses ran only twice a week, the local post office handled not only letters and parcels but also small savings deposits and money orders from family members working far away. '
            .'Elders often asked the postmaster to read important notices aloud or help fill out forms. '
            .'For many households, that small post office remained a vital anchor of trust.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'After a long, tiring day at practice, Rohan sat quietly beside his grandfather and shared how nervous he felt before his speech. '
            .'His grandfather listened patiently without interrupting and offered two calm sentences of advice. '
            .'Rohan left the room feeling lighter, reminded that genuine listening makes even a few words deeply meaningful.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'How often did buses run in the remote hill village, and what services did the post office handle?',
                'description' => $passage1,
                'solution' => 'Buses ran only twice a week, and the post office handled letters, parcels, small savings deposits, and money orders.',
                'options' => [
                    ['Twice a week; letters, parcels, small savings deposits, and money orders', true],
                    ['Every hour; only train tickets and newspapers', false],
                    ['Once a month; only heavy wooden crates', false],
                    ['Every morning; only telephone calls', false],
                ],
            ],
            [
                'name' => 'What did elders often ask the postmaster to do?',
                'description' => $passage1,
                'solution' => 'Elders often asked the postmaster to read important notices aloud or help fill out forms.',
                'options' => [
                    ['Read important notices aloud or help fill out forms', true],
                    ['Deliver hot meals to hillside cottages', false],
                    ['Repair bus engines on the main road', false],
                    ['Teach music lessons in the afternoon', false],
                ],
            ],
            [
                'name' => 'Why did the small post office remain a vital anchor of trust for many households?',
                'description' => $passage1,
                'solution' => 'It reliably handled mail, savings, money orders, and helped elders read notices and complete forms.',
                'options' => [
                    ['It reliably handled mail, savings, and money orders while helping elders with notices and forms', true],
                    ['It sold bus tickets at double the normal rate', false],
                    ['It stayed closed whenever families visited', false],
                    ['It replaced every road in the hill village', false],
                ],
            ],
            [
                'name' => 'Where did money orders come from according to the passage?',
                'description' => $passage1,
                'solution' => 'Money orders came from family members working far away.',
                'options' => [
                    ['From family members working far away', true],
                    ['From tourists staying at a coastal hotel', false],
                    ['From a nearby school library', false],
                    ['From local bus drivers', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Elders often asked the postmaster to read important notices aloud or help fill out _______.',
                'description' => $passage1,
                'solution' => 'The passage states: "or help fill out forms."',
                'options' => [
                    ['forms', true],
                    ['baskets', false],
                    ['notebooks', false],
                    ['envelopes', false],
                ],
            ],
            [
                'name' => 'True or False: The post office only delivered parcels and did not handle savings or money orders.',
                'description' => $passage1,
                'solution' => 'False. It handled letters, parcels, small savings deposits, and money orders.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'How did Rohan feel when he sat beside his grandfather after practice?',
                'description' => $passage2,
                'solution' => 'Rohan shared how nervous he felt before his speech after a long, tiring day at practice.',
                'options' => [
                    ['Tired and nervous before his speech', true],
                    ['Overconfident and boastful', false],
                    ['Angry with his classmates', false],
                    ['Completely carefree and rested', false],
                ],
            ],
            [
                'name' => 'How did his grandfather respond before offering advice?',
                'description' => $passage2,
                'solution' => 'His grandfather listened patiently without interrupting.',
                'options' => [
                    ['He listened patiently without interrupting', true],
                    ['He interrupted repeatedly with long lectures', false],
                    ['He walked out of the room silently', false],
                    ['He told Rohan to cancel his speech', false],
                ],
            ],
            [
                'name' => 'How did Rohan feel when he left the room, and what was he reminded of?',
                'description' => $passage2,
                'solution' => 'He left feeling lighter, reminded that genuine listening makes even a few words deeply meaningful.',
                'options' => [
                    ['He felt lighter; reminded that genuine listening makes even a few words deeply meaningful', true],
                    ['He felt more anxious; reminded that speeches must be very long', false],
                    ['He felt disappointed; reminded never to ask for advice', false],
                    ['He felt sleepy; reminded to skip practice', false],
                ],
            ],
            [
                'name' => 'When did Rohan sit beside his grandfather?',
                'description' => $passage2,
                'solution' => 'After a long, tiring day at practice.',
                'options' => [
                    ['After a long, tiring day at practice', true],
                    ['Early in the morning before school', false],
                    ['During a school assembly', false],
                    ['Right after winning a medal', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: What is the central idea of this passage?',
                'description' => $passage2,
                'solution' => 'Patient listening and a few sincere words can ease anxiety and bring comfort.',
                'options' => [
                    ['Patient listening and a few sincere words can ease anxiety and bring comfort', true],
                    ['Rohan refused to speak to his grandfather after practice', false],
                    ['Long speeches are the only way to solve worry', false],
                    ['Practice makes students forget their lines', false],
                ],
            ],
            [
                'name' => 'True or False: Rohan\'s grandfather interrupted him repeatedly while he was speaking.',
                'description' => $passage2,
                'solution' => 'False. His grandfather listened patiently without interrupting.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section B — Grammar & Vocabulary (Q13-Q42)
            [
                'name' => 'Match "arid" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, IDIOMS & FIGURATIVE EXPRESSIONS',
                'solution' => '"Arid" means extremely dry, barren, and having little or no rain.',
                'options' => [
                    ['dry, barren, and having little rain', true],
                    ['lush and wet', false],
                    ['cold and snowy', false],
                    ['bright and noisy', false],
                ],
            ],
            [
                'name' => 'Match "remote" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, IDIOMS & FIGURATIVE EXPRESSIONS',
                'solution' => '"Remote" means situated far away from main centres; isolated.',
                'options' => [
                    ['far away and isolated', true],
                    ['right next door', false],
                    ['crowded and busy', false],
                    ['easy to reach', false],
                ],
            ],
            [
                'name' => 'Match "desolate" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, IDIOMS & FIGURATIVE EXPRESSIONS',
                'solution' => '"Desolate" means bleak, empty, deserted, and lonely.',
                'options' => [
                    ['bleak, empty, and lonely', true],
                    ['lively and crowded', false],
                    ['warm and festive', false],
                    ['green and fertile', false],
                ],
            ],
            [
                'name' => 'Match "dwell" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, IDIOMS & FIGURATIVE EXPRESSIONS',
                'solution' => '"Dwell" means to live, reside, or stay on for a while.',
                'options' => [
                    ['stay on for a while or reside', true],
                    ['sprint away quickly', false],
                    ['tear an envelope', false],
                    ['shout across a valley', false],
                ],
            ],
            [
                'name' => 'Match "ambit" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, IDIOMS & FIGURATIVE EXPRESSIONS',
                'solution' => '"Ambit" means the scope, extent, range, or boundary of influence.',
                'options' => [
                    ['scope, range, or boundary of influence', true],
                    ['a type of postage stamp', false],
                    ['a wooden walking stick', false],
                    ['a desert wind', false],
                ],
            ],
            [
                'name' => 'Match "satisfy the heart" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, IDIOMS & FIGURATIVE EXPRESSIONS',
                'solution' => '"Satisfy the heart" means to fulfil deep emotional longing, joy, or peace.',
                'options' => [
                    ['fulfil deep emotional longing or peace', true],
                    ['make a noisy speech', false],
                    ['weigh a heavy mailbag', false],
                    ['run along a track', false],
                ],
            ],
            [
                'name' => 'Match "depart and leave but empty air" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, IDIOMS & FIGURATIVE EXPRESSIONS',
                'solution' => 'It means empty words pass away leaving nothing substantial or lasting behind.',
                'options' => [
                    ['pass away leaving nothing substantial behind', true],
                    ['bring a heavy gift', false],
                    ['fill a room with music', false],
                    ['stay remembered forever', false],
                ],
            ],
            [
                'name' => 'Match "plants that cannot grow fruit" with its meaning in the poem:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, IDIOMS & FIGURATIVE EXPRESSIONS',
                'solution' => 'It symbolises showy words or outward displays that produce no real value or comfort.',
                'options' => [
                    ['showy words or efforts that produce no real value', true],
                    ['rich autumn harvests', false],
                    ['deeply rooted banyan trees', false],
                    ['fragrant garden herbs', false],
                ],
            ],

            // Present Perfect Tense, Voice & Poetic Devices (Q21-Q28)
            [
                'name' => 'Fill in the Present Perfect form of "study": I _______ most of the stamps in his collection.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PRESENT PERFECT, VOICE & POETIC DEVICES',
                'solution' => 'With subject "I", Present Perfect is "have studied".',
                'options' => [
                    ['have studied', true],
                    ['has studied', false],
                    ['studying', false],
                    ['was study', false],
                ],
            ],
            [
                'name' => 'Fill in the Present Perfect form of "begin": I _______ my own collection of postage stamps.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PRESENT PERFECT, VOICE & POETIC DEVICES',
                'solution' => 'Present Perfect of "begin" with "I" is "have begun".',
                'options' => [
                    ['have begun', true],
                    ['have began', false],
                    ['has begun', false],
                    ['beginning', false],
                ],
            ],
            [
                'name' => 'Identify the Present Perfect verb in: "I have just eaten a mango."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PRESENT PERFECT, VOICE & POETIC DEVICES',
                'solution' => '"Have eaten" (with adverb "just" in between: "have just eaten") is the Present Perfect verb.',
                'options' => [
                    ['have (just) eaten', true],
                    ['a mango', false],
                    ['just', false],
                    ['I', false],
                ],
            ],
            [
                'name' => 'Convert from Passive to Active Voice: "The mail is delivered by the GDS." -> The GDS _______ the mail.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PRESENT PERFECT, VOICE & POETIC DEVICES',
                'solution' => 'Simple Present active with singular subject "The GDS" is "delivers".',
                'options' => [
                    ['delivers', true],
                    ['deliver', false],
                    ['is delivered', false],
                    ['was delivering', false],
                ],
            ],
            [
                'name' => 'Convert to Passive Voice: "Write words neatly." -> Words should be _______ neatly.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PRESENT PERFECT, VOICE & POETIC DEVICES',
                'solution' => 'Passive with modal "should" uses "be + past participle": "written".',
                'options' => [
                    ['written', true],
                    ['wrote', false],
                    ['writing', false],
                    ['writes', false],
                ],
            ],
            [
                'name' => 'Identify the poetic device in: "words are of as little worth / As just so many weeds"',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PRESENT PERFECT, VOICE & POETIC DEVICES',
                'solution' => 'Comparing worthless words to weeds using "As" is a simile.',
                'options' => [
                    ['Simile', true],
                    ['Personification', false],
                    ['Onomatopoeia', false],
                    ['Spoonerism', false],
                ],
            ],
            [
                'name' => 'What is the rhyme scheme of each four-line stanza in Charles Swain\'s "Words"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PRESENT PERFECT, VOICE & POETIC DEVICES',
                'solution' => 'Alternating lines rhyme in each stanza, forming an ABAB rhyme scheme.',
                'options' => [
                    ['ABAB', true],
                    ['AABB', false],
                    ['AAAA', false],
                    ['ABBA', false],
                ],
            ],
            [
                'name' => 'Why does the poet repeat words and ask "If words could..." in "Words"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PRESENT PERFECT, VOICE & POETIC DEVICES',
                'solution' => 'It emphasises the sharp contrast between outward speech and true inner emotional satisfaction.',
                'options' => [
                    ['To emphasise the contrast between outward speech and true inner satisfaction', true],
                    ['To list rhyming words for a dictionary', false],
                    ['To explain how mailbags are weighed', false],
                    ['To describe bus schedules in hills', false],
                ],
            ],

            // Unit Knowledge Checks (Q29-Q42)
            [
                'name' => 'In "Carrier of Words", how many hours are Gramin Dak Sewaks required to work daily, and until what age can they serve?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE CHECKS',
                'solution' => 'Gramin Dak Sewaks work about five hours a day and can serve up to age 65.',
                'options' => [
                    ['About five hours a day, and they can serve up to age 65', true],
                    ['Twelve hours a day until age 50', false],
                    ['Two hours a week until age 40', false],
                    ['Ten hours a day until age 75', false],
                ],
            ],
            [
                'name' => 'Which extreme Indian terrains are mentioned alongside the Thar desert as GDS territories?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE CHECKS',
                'solution' => 'Ladakh, Lakshadweep, and riverine communities of the northeast are mentioned as GDS territories.',
                'options' => [
                    ['Ladakh, Lakshadweep, and riverine communities of the northeast', true],
                    ['Only coastal metro cities', false],
                    ['Only indoor shopping malls', false],
                    ['Only railway stations in Delhi', false],
                ],
            ],
            [
                'name' => 'What did Khetaram say he might become once phone lines reach closer?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE CHECKS',
                'solution' => 'He mentioned becoming a Gramin Sanchar Sewak, carrying a cell phone along with the post.',
                'options' => [
                    ['Gramin Sanchar Sewak, carrying a cell phone along with the post', true],
                    ['A railway station master', false],
                    ['A school bus driver', false],
                    ['A museum tour guide', false],
                ],
            ],
            [
                'name' => 'What was the Daakroom carnival conceptualised to encourage?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE CHECKS',
                'solution' => 'The Daakroom carnival encourages reviving the art of letter writing through creative workshops and competitions as a digital detox.',
                'options' => [
                    ['Reviving the art of letter writing through workshops and competitions as a digital detox', true],
                    ['Selling smartphones to village schools', false],
                    ['Closing rural post offices across India', false],
                    ['Replacing handwritten postcards with emails', false],
                ],
            ],
            [
                'name' => 'In "Words", what does the poet say words do to the "head" versus the "heart"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE CHECKS',
                'solution' => 'Words may reach the head yet never touch the heart.',
                'options' => [
                    ['Words may reach the head yet never touch the heart', true],
                    ['Words always heal the heart immediately', false],
                    ['Words never reach either the head or the heart', false],
                    ['Words belong only to speeches, not minds', false],
                ],
            ],
            [
                'name' => 'Why does the poet say "A little said, and truly said, / Can deeper joy impart"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE CHECKS',
                'solution' => 'Because truth and sincerity carry far deeper emotional weight than many empty words.',
                'options' => [
                    ['Because truth and sincerity carry deeper emotional weight than many empty words', true],
                    ['Because silence is always bad for friendships', false],
                    ['Because short poems are easier to memorise', false],
                    ['Because people dislike hearing kind words', false],
                ],
            ],
            [
                'name' => 'What is the overall mood of Charles Swain\'s poem "Words"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE CHECKS',
                'solution' => 'The poem has a reflective, poignant, and earnest mood.',
                'options' => [
                    ['Reflective, poignant, and earnest', true],
                    ['Playful and carefree', false],
                    ['Angry and boastful', false],
                    ['Loud and festive', false],
                ],
            ],
            [
                'name' => 'What does "summoned to the test" mean in Stanza 5 of "Words"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE CHECKS',
                'solution' => '"Summoned to the test" means called upon to prove their real value in moments of genuine need.',
                'options' => [
                    ['Called upon to prove their real value in moments of need', true],
                    ['Graded in a weekly spelling quiz', false],
                    ['Written on a school chalkboard', false],
                    ['Delivered by a postman on foot', false],
                ],
            ],
            [
                'name' => 'What does "ply" mean in "bicycles can\'t ply"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE CHECKS',
                'solution' => '"Ply" means to travel or move regularly along a route.',
                'options' => [
                    ['Travel or move regularly along a route', true],
                    ['Fold paper neatly', false],
                    ['Repair a broken wheel', false],
                    ['Weigh a mailbag', false],
                ],
            ],
            [
                'name' => 'What does "hefted" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE CHECKS',
                'solution' => '"Hefted" means lifted or carried something heavy with effort.',
                'options' => [
                    ['Lifted or carried something heavy with effort', true],
                    ['Buried deep in sand', false],
                    ['Dropped carelessly', false],
                    ['Tied with string', false],
                ],
            ],
            [
                'name' => 'What does "mojri" mean in the chapter?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE CHECKS',
                'solution' => '"Mojri" refers to traditional handcrafted leather footwear of Rajasthan.',
                'options' => [
                    ['Traditional footwear of Rajasthan', true],
                    ['A desert songbird', false],
                    ['A postal stamp album', false],
                    ['A thorny desert shrub', false],
                ],
            ],
            [
                'name' => 'What does "riverine" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE CHECKS',
                'solution' => '"Riverine" means situated on or beside a river or river bank.',
                'options' => [
                    ['Situated on or beside a river or river bank', true],
                    ['High on a dry mountain peak', false],
                    ['Deep inside a sandy desert', false],
                    ['Located in a busy subway', false],
                ],
            ],
            [
                'name' => 'What does "concessional" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE CHECKS',
                'solution' => '"Concessional" means offered at a reduced rate or special concession.',
                'options' => [
                    ['Offered at a reduced rate or special concession', true],
                    ['Charged double the normal price', false],
                    ['Forbidden by law', false],
                    ['Delivered only on Sundays', false],
                ],
            ],
            [
                'name' => 'What does "gaunt" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE CHECKS',
                'solution' => '"Gaunt" means lean, haggard, and worn down—such as from hardship, age, or long waiting.',
                'options' => [
                    ['Lean, haggard, or worn down—such as from hardship or waiting', true],
                    ['Plump and cheerful', false],
                    ['Brightly dressed', false],
                    ['Loud and energetic', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'Condolence Message: Which option offers heartfelt comfort, sympathy, and support to an aunt after her father\'s passing?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Condolence, Essay, Vocabulary, Present Perfect, Voice, Hyperbole & Communication)',
                'solution' => 'A sincere condolence message conveys warm sympathy, comfort, and practical or emotional support.',
                'options' => [
                    ['Dear Aunt, On behalf of my parents and me, please accept our deepest condolences on your father\'s passing. We pray for peace and stand beside you.', true],
                    ['Dear Aunt, Congratulations on your new job!', false],
                    ['NOTICE: All forms must be submitted by Friday.', false],
                    ['Arid, remote, desolate, gaunt.', false],
                ],
            ],
            [
                'name' => 'Quotation Essay: Which option best structures an essay on "Whatever words we utter should be chosen with care"?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Condolence, Essay, Vocabulary, Present Perfect, Voice, Hyperbole & Communication)',
                'solution' => 'A structured essay includes an introduction, body paragraphs with transitions, a counterargument with rebuttal, and a conclusion.',
                'options' => [
                    ['Intro: Thoughtful speech builds trust. Body: Kind words heal worry. Counter: Spontaneous talk feels natural, yet brief pauses prevent hurt.', true],
                    ['Words are spoken with mouths.', false],
                    ['Dear Diary, Buses ran twice a week.', false],
                    ['Hefted, mojri, riverine, ply.', false],
                ],
            ],
            [
                'name' => 'Phrases & Words from Unit 7: Which option uses Unit 7 vocabulary (arid, remote, desolate, trickle) accurately?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Condolence, Essay, Vocabulary, Present Perfect, Voice, Hyperbole & Communication)',
                'solution' => '"Remote", "arid", "desolate", and "turn into a trickle" are all used naturally in context.',
                'options' => [
                    ['Crossing the arid, desolate dunes to a remote village, the postman kept hope alive even when water turned into a trickle.', true],
                    ['The cheerful arid party was crowded and wet.', false],
                    ['She ate a desolate trickle of mojri.', false],
                    ['Remote means living right next door.', false],
                ],
            ],
            [
                'name' => 'Present Perfect Tense: Which option uses Present Perfect to show life experiences, ongoing results, or changes over time?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Condolence, Essay, Vocabulary, Present Perfect, Voice, Hyperbole & Communication)',
                'solution' => '"Have begun", "has helped", and "have connected" use Present Perfect accurately.',
                'options' => [
                    ['I have begun collecting stamps. Over the years, this small post office has helped elders and has connected distant families.', true],
                    ['I has begun collecting stamps yesterday.', false],
                    ['The postmaster have helped elders for years.', false],
                    ['She has eat a mango just now.', false],
                ],
            ],
            [
                'name' => 'Active & Passive Voice: Which option accurately converts active sentences about postal work into passive voice?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Condolence, Essay, Vocabulary, Present Perfect, Voice, Hyperbole & Communication)',
                'solution' => '"The postmaster read the notice" -> "The notice was read by the postmaster."',
                'options' => [
                    ['Active: The postmaster read the notice aloud. | Passive: The notice was read aloud by the postmaster.', true],
                    ['Active: The postmaster read the notice. | Passive: The notice read the postmaster.', false],
                    ['Passive: Words should be wrote neatly.', false],
                    ['Passive: The mail are delivered by the GDS.', false],
                ],
            ],
            [
                'name' => 'Hyperbole Completion & Creation: Which option uses hyperbole ("missed by a mile", "sleep for a decade") for vivid emphasis?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Condolence, Essay, Vocabulary, Present Perfect, Voice, Hyperbole & Communication)',
                'solution' => '"Could sleep for a decade" and "missed the bus by a mile" use exaggerated expression for vivid emphasis.',
                'options' => [
                    ['After walking up the steep hill path, I was so tired I felt I could sleep for a decade! We missed the afternoon bus by a mile.', true],
                    ['The hill bus arrived at 2:15 PM on Tuesday.', false],
                    ['He filled out two forms at the post office.', false],
                    ['A simile uses like or as.', false],
                ],
            ],
            [
                'name' => 'Words & Honesty: Which option explains why choosing honest, gentle words prevents hurt and builds lasting trust?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Condolence, Essay, Vocabulary, Present Perfect, Voice, Hyperbole & Communication)',
                'solution' => 'Careful, honest words avoid needless pain, show respect for others\' feelings, and strengthen trust over time.',
                'options' => [
                    ['Honest, gentle words avoid needless hurt, show respect when others feel vulnerable, and build trust that empty flattery never earns.', true],
                    ['Careless remarks never hurt anyone\'s feelings.', false],
                    ['Empty promises build stronger trust than honest advice.', false],
                    ['Listening patiently makes conversations less meaningful.', false],
                ],
            ],
            [
                'name' => 'Communication Past & Present: Which option thoughtfully compares relying on letters and postal messengers with modern communication?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Condolence, Essay, Vocabulary, Present Perfect, Voice, Hyperbole & Communication)',
                'solution' => 'Instant messages bring speed today, yet handwritten letters carried personal warmth, patience, and human connection through postal messengers.',
                'options' => [
                    ['While modern phones bring instant speed, handwritten letters delivered by trusted postmen carried patience, care, and lasting personal warmth.', true],
                    ['Handwritten letters were faster than instant phone calls.', false],
                    ['Modern communication means nobody writes words anymore.', false],
                    ['Postal messengers never served remote villages.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Messages and Words, Assessment-1',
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
