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

class Class9Chapter8DreamsAndPerseveranceAssessment1Seeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("Dreams and Perseverance, Assessment-1") under CBSE/NCERT -> Class 9 -> English -> Chapter 8: Dreams and Perseverance.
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
            .'When Tara joined the school robotics club, she had never wired a circuit or written a line of code. '
            .'During the first month, her small rover stopped working several times, forcing her to trace errors patiently with her mentor. '
            .'By the end of the term, her rover navigated an obstacle course smoothly, showing how steady practice turns unfamiliar tasks into skills.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'In a short talk on setting goals, a coach told young athletes that a dream only comes alive when daily habits match the effort required. '
            .'She added that setbacks are normal along a steep climb, and those who keep moving forward discover strengths they did not know they had. '
            .'Students left the hall eager to set realistic milestones and stay consistent.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'What skill did Tara have when she first joined the school robotics club?',
                'description' => $passage1,
                'solution' => 'She had never wired a circuit or written a line of code before joining.',
                'options' => [
                    ['None yet—she had never wired a circuit or written a line of code', true],
                    ['She had already won national robotics trophies', false],
                    ['She had built ten rovers at home', false],
                    ['She taught coding to senior students', false],
                ],
            ],
            [
                'name' => 'What happened to Tara\'s small rover during the first month, and how did she respond?',
                'description' => $passage1,
                'solution' => 'It stopped working several times, forcing her to trace errors patiently with her mentor.',
                'options' => [
                    ['It stopped working several times, and she traced errors patiently with her mentor', true],
                    ['It flew across the room, so she sold it immediately', false],
                    ['It worked perfectly on the first try without help', false],
                    ['It broke completely, so she quit the club', false],
                ],
            ],
            [
                'name' => 'What did her rover do by the end of the term, and what lesson did that show?',
                'description' => $passage1,
                'solution' => 'It navigated an obstacle course smoothly, showing how steady practice turns unfamiliar tasks into skills.',
                'options' => [
                    ['It navigated an obstacle course smoothly, showing steady practice turns unfamiliar tasks into skills', true],
                    ['It stayed parked on a shelf, showing coding is too hard', false],
                    ['It stopped working forever, showing mentors cannot help', false],
                    ['It only drove backwards, showing luck matters most', false],
                ],
            ],
            [
                'name' => 'Who helped Tara trace errors patiently?',
                'description' => $passage1,
                'solution' => 'The passage states she traced errors patiently with her mentor.',
                'options' => [
                    ['Her mentor', true],
                    ['Her younger brother', false],
                    ['A passing postman', false],
                    ['Nobody helped her', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Steady practice turns _______ tasks into skills.',
                'description' => $passage1,
                'solution' => 'The passage concludes: "steady practice turns unfamiliar tasks into skills."',
                'options' => [
                    ['unfamiliar', true],
                    ['impossible', false],
                    ['boring', false],
                    ['dangerous', false],
                ],
            ],
            [
                'name' => 'True or False: Tara never faced any problems with her rover during the first month.',
                'description' => $passage1,
                'solution' => 'False. Her small rover stopped working several times during the first month.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'What did the coach tell young athletes about when a dream comes alive?',
                'description' => $passage2,
                'solution' => 'The coach told them a dream only comes alive when daily habits match the effort required.',
                'options' => [
                    ['When daily habits match the effort required', true],
                    ['When athletes avoid training on weekends', false],
                    ['When someone wishes silently without planning', false],
                    ['When there are no setbacks at all', false],
                ],
            ],
            [
                'name' => 'What did she say about setbacks along a steep climb?',
                'description' => $passage2,
                'solution' => 'She said that setbacks are normal along a steep climb.',
                'options' => [
                    ['That setbacks are normal along a steep climb', true],
                    ['That setbacks mean you chose the wrong dream', false],
                    ['That only careless athletes ever face setbacks', false],
                    ['That setbacks can never be overcome', false],
                ],
            ],
            [
                'name' => 'What do those who keep moving forward discover according to the coach?',
                'description' => $passage2,
                'solution' => 'They discover strengths they did not know they had.',
                'options' => [
                    ['Strengths they did not know they had', true],
                    ['Shortcuts around every hill', false],
                    ['That effort is unnecessary for success', false],
                    ['Reasons to quit before reaching milestones', false],
                ],
            ],
            [
                'name' => 'How did students feel when they left the hall?',
                'description' => $passage2,
                'solution' => 'Students left the hall eager to set realistic milestones and stay consistent.',
                'options' => [
                    ['Eager to set realistic milestones and stay consistent', true],
                    ['Discouraged and unwilling to train', false],
                    ['Confused about what a coach does', false],
                    ['Bored and eager to sleep', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: What is the main theme of this passage?',
                'description' => $passage2,
                'solution' => 'Consistent daily effort and perseverance turn dreams into real achievements despite setbacks.',
                'options' => [
                    ['Consistent daily effort and perseverance turn dreams into real achievements despite setbacks', true],
                    ['Athletes never experience setbacks when climbing or training', false],
                    ['Realistic milestones prevent people from trying', false],
                    ['Dreams come true overnight without daily habits', false],
                ],
            ],
            [
                'name' => 'True or False: The coach advised students that dreams require no effort or habits.',
                'description' => $passage2,
                'solution' => 'False. She said a dream only comes alive when daily habits match the effort required.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section B — Grammar & Vocabulary (Q13-Q42)
            [
                'name' => 'Match "uphill (task/road)" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, IDIOMS & LATIN EXPRESSIONS',
                'solution' => '"Uphill" (describing a task or struggle) means difficult, steep, or demanding sustained effort.',
                'options' => [
                    ['difficult, steep, or demanding effort', true],
                    ['walking downhill easily', false],
                    ['quick and effortless', false],
                    ['plain and boring', false],
                ],
            ],
            [
                'name' => 'Match "wet blanket" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, IDIOMS & LATIN EXPRESSIONS',
                'solution' => 'A "wet blanket" is a person who discourages or spoils others\' fun, enthusiasm, or optimism.',
                'options' => [
                    ['someone who spoils others\' fun or enthusiasm', true],
                    ['a damp towel', false],
                    ['a warm woollen shawl', false],
                    ['a supportive coach', false],
                ],
            ],
            [
                'name' => 'Match "course through one\'s veins" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, IDIOMS & LATIN EXPRESSIONS',
                'solution' => '"Course through one\'s veins" means to run or flow strongly through one\'s feelings, passion, or spirit.',
                'options' => [
                    ['run strongly through one\'s feelings or spirit', true],
                    ['stop moving completely', false],
                    ['freeze in cold air', false],
                    ['whisper quietly', false],
                ],
            ],
            [
                'name' => 'Choose the "-scape" word for a view of a city with buildings and streets:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, IDIOMS & LATIN EXPRESSIONS',
                'solution' => '"Cityscape" describes the visual appearance or view of a city.',
                'options' => [
                    ['cityscape', true],
                    ['seascape', false],
                    ['landscape', false],
                    ['mindscape', false],
                ],
            ],
            [
                'name' => 'Choose the "-scape" word for a view of the sea or coast:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, IDIOMS & LATIN EXPRESSIONS',
                'solution' => '"Seascape" describes a view or depiction of the sea or coastline.',
                'options' => [
                    ['seascape', true],
                    ['mindscape', false],
                    ['cityscape', false],
                    ['dreamscape', false],
                ],
            ],
            [
                'name' => 'Choose the "-scape" word for inner thoughts, imagination, or mental state:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, IDIOMS & LATIN EXPRESSIONS',
                'solution' => '"Mindscape" refers to one\'s inner mental landscape, thoughts, or imagination.',
                'options' => [
                    ['mindscape', true],
                    ['landscape', false],
                    ['seascape', false],
                    ['cityscape', false],
                ],
            ],
            [
                'name' => 'Choose the Latin expression for "for a specific or temporary purpose":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, IDIOMS & LATIN EXPRESSIONS',
                'solution' => '"Ad hoc" means formed, arranged, or done for a particular purpose only.',
                'options' => [
                    ['ad hoc', true],
                    ['in media res', false],
                    ['status quo', false],
                    ['exempli gratia', false],
                ],
            ],
            [
                'name' => 'Choose the Latin expression for "a favour or advantage given in return":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, IDIOMS & LATIN EXPRESSIONS',
                'solution' => '"Quid pro quo" means something given or received in return for something else.',
                'options' => [
                    ['quid pro quo', true],
                    ['per se', false],
                    ['ad hoc', false],
                    ['in media res', false],
                ],
            ],

            // Conditionals, Modal 'Could', Tenses & Poetic Devices (Q21-Q28)
            [
                'name' => 'Complete the first conditional with an imperative: If this seems too hard, _______.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: CONDITIONALS, MODAL COULD, TENSES & POETIC DEVICES',
                'solution' => 'Pair the Simple Present if-clause with an encouraging imperative: "seek help and take it step by step".',
                'options' => [
                    ['seek help and take it step by step', true],
                    ['you would quitting yesterday', false],
                    ['if it stopped working', false],
                    ['giving up right away', false],
                ],
            ],
            [
                'name' => 'Identify the function of "could" in: "They could have preferred to trade their dream for security."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: CONDITIONALS, MODAL COULD, TENSES & POETIC DEVICES',
                'solution' => '"Could have + past participle" expresses past possibility or speculation.',
                'options' => [
                    ['past possibility or speculation', true],
                    ['polite request', false],
                    ['present command', false],
                    ['future certainty', false],
                ],
            ],
            [
                'name' => 'Identify the function of "could" in: "...so that they could support their siblings through school."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: CONDITIONALS, MODAL COULD, TENSES & POETIC DEVICES',
                'solution' => 'Following "so that", "could" expresses purpose or enablement in the past.',
                'options' => [
                    ['purpose', true],
                    ['future certainty', false],
                    ['prohibition', false],
                    ['polite greeting', false],
                ],
            ],
            [
                'name' => 'Fill in the right form of "work" for experiential learners: Students _______ on projects and solve real-life problems.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: CONDITIONALS, MODAL COULD, TENSES & POETIC DEVICES',
                'solution' => 'Plural subject "Students" in Simple Present takes "work" (matching "solve").',
                'options' => [
                    ['work', true],
                    ['works', false],
                    ['working', false],
                    ['had worked', false],
                ],
            ],
            [
                'name' => 'Fill in the right form of "incorporate" for future schools: In the future, more schools _______ experiential learning into their curriculum.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: CONDITIONALS, MODAL COULD, TENSES & POETIC DEVICES',
                'solution' => '"In the future" signals Future Simple: "will incorporate".',
                'options' => [
                    ['will incorporate', true],
                    ['incorporated', false],
                    ['incorporating', false],
                    ['had incorporated', false],
                ],
            ],
            [
                'name' => 'Identify the poetic device in: "There is such ease in comfort / To maintain the status quo" contrasted with "This isn\'t how we grow":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: CONDITIONALS, MODAL COULD, TENSES & POETIC DEVICES',
                'solution' => 'Contrasting comfortable stagnation ("maintain the status quo") with growth ("isn\'t how we grow") is Antithesis.',
                'options' => [
                    ['Antithesis', true],
                    ['Alliteration', false],
                    ['Onomatopoeia', false],
                    ['Simile', false],
                ],
            ],
            [
                'name' => 'What is the purpose of a rhetorical question like "Will we let fear control us, or will we rise above it?"',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: CONDITIONALS, MODAL COULD, TENSES & POETIC DEVICES',
                'solution' => 'A rhetorical question provokes reflection and adds persuasive emphasis rather than demanding a literal answer.',
                'options' => [
                    ['To provoke reflection and emphasis rather than demand a literal answer', true],
                    ['To ask for directions to a library', false],
                    ['To list vocabulary definitions', false],
                    ['To confuse the audience intentionally', false],
                ],
            ],
            [
                'name' => 'How does direct address ("You") in "Believe in Yourself" affect the reader?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: CONDITIONALS, MODAL COULD, TENSES & POETIC DEVICES',
                'solution' => 'Direct address creates a personal, supportive connection, as if a wise guide is speaking directly to the reader.',
                'options' => [
                    ['It creates a personal, direct connection as if a supportive guide is speaking to the reader', true],
                    ['It makes the poem sound distant and cold', false],
                    ['It turns the poem into a formal letter', false],
                    ['It hides the main theme from readers', false],
                ],
            ],

            // Unit Knowledge Checks (Q29-Q42)
            [
                'name' => 'In "Follow That Dream", what historical example does the mother give of people whose plans changed because of major events?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE CHECKS',
                'solution' => 'She mentions people who wished to attend Raffles College (now NUS) whose destiny changed during the Japanese invasion in World War II.',
                'options' => [
                    ['People hoping to attend Raffles College whose destiny changed during the WWII Japanese invasion', true],
                    ['Astronauts who moved to Mars in 1950', false],
                    ['Sailors who discovered a desert island', false],
                    ['Builders who constructed a stone bridge', false],
                ],
            ],
            [
                'name' => 'What is one reason some people leave school early in the mother\'s examples in "Follow That Dream"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE CHECKS',
                'solution' => 'Some left school early to go out to work and support their siblings through school.',
                'options' => [
                    ['To go out to work and support their siblings through school', true],
                    ['Because they disliked reading storybooks', false],
                    ['Because schools closed every summer permanently', false],
                    ['To travel around the world on ships', false],
                ],
            ],
            [
                'name' => 'What new dream had the mother herself pursued over the ten years before writing the letter?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE CHECKS',
                'solution' => 'She pursued the dream of publishing her book.',
                'options' => [
                    ['Publishing her book', true],
                    ['Becoming a commercial pilot', false],
                    ['Opening a pottery workshop', false],
                    ['Winning an Olympic medal', false],
                ],
            ],
            [
                'name' => 'What is a "vision board" used for?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE CHECKS',
                'solution' => 'A vision board is a visual representation of goals, dreams, and inspirations to stay focused and motivated.',
                'options' => [
                    ['A visual representation of goals, dreams, and inspirations to stay focused and motivated', true],
                    ['A digital scoreboard at a stadium', false],
                    ['A chalkboard for spelling tests', false],
                    ['A noticeboard for bus timings', false],
                ],
            ],
            [
                'name' => 'In "Believe in Yourself", what does the poet say about choices as the future gets near?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE CHECKS',
                'solution' => 'The poet writes: "Difficult are choices / When the future is getting near".',
                'options' => [
                    ['"Difficult are choices / When the future is getting near"', true],
                    ['"Choices are always easy"', false],
                    ['"Never make any choices"', false],
                    ['"Wait until someone else chooses"', false],
                ],
            ],
            [
                'name' => 'What does the poet urge the reader to do in the final stanza of "Believe in Yourself" so their future stays on track?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE CHECKS',
                'solution' => 'The poet urges the reader to believe in themselves.',
                'options' => [
                    ['Believe in themselves', true],
                    ['Wait for others to decide', false],
                    ['Stay in their comfort zone', false],
                    ['Avoid difficult tasks', false],
                ],
            ],
            [
                'name' => 'How does the speaker\'s tone develop from the start to the end of "Believe in Yourself"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE CHECKS',
                'solution' => 'The tone develops from reflective and questioning to firm, encouraging, and determined.',
                'options' => [
                    ['From reflective and questioning to firm, encouraging, and determined', true],
                    ['From joyful to sorrowful', false],
                    ['From angry to bored', false],
                    ['From playful to fearful', false],
                ],
            ],
            [
                'name' => 'What does "status quo" mean in the opening activity?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE CHECKS',
                'solution' => '"Status quo" refers to the existing state of affairs—a situation where things remain unchanged.',
                'options' => [
                    ['A situation where things remain unchanged', true],
                    ['A brand-new invention', false],
                    ['A sudden storm', false],
                    ['A steep mountain trail', false],
                ],
            ],
            [
                'name' => 'What does "persevere" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE CHECKS',
                'solution' => '"Persevere" means to continue steadily in a course of action despite difficulty or delay.',
                'options' => [
                    ['Continue steadily in a course of action despite difficulty', true],
                    ['Give up quickly at the first setback', false],
                    ['Wait passively for luck', false],
                    ['Forget a goal overnight', false],
                ],
            ],
            [
                'name' => 'What does "conviction" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE CHECKS',
                'solution' => '"Conviction" means a firmly held belief, principle, or certainty.',
                'options' => [
                    ['A firm belief or certainty', true],
                    ['Constant doubt', false],
                    ['Mild curiosity', false],
                    ['Careless guessing', false],
                ],
            ],
            [
                'name' => 'What does "obstacle" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE CHECKS',
                'solution' => 'An "obstacle" is something that blocks progress or creates difficulty.',
                'options' => [
                    ['Something that blocks progress or creates difficulty', true],
                    ['An easy shortcut', false],
                    ['A helpful mentor', false],
                    ['A finished project', false],
                ],
            ],
            [
                'name' => 'What does "aspiration" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE CHECKS',
                'solution' => 'An "aspiration" is a strong hope, desire, or ambition to achieve something meaningful.',
                'options' => [
                    ['A strong desire or ambition to achieve something', true],
                    ['Indifference or laziness', false],
                    ['A past mistake', false],
                    ['A quiet nap', false],
                ],
            ],
            [
                'name' => 'What does "endurance" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE CHECKS',
                'solution' => '"Endurance" is the ability to withstand hardship, strain, or prolonged effort over time.',
                'options' => [
                    ['The ability to withstand hardship, strain, or delay over time', true],
                    ['Physical weakness', false],
                    ['Sudden panic', false],
                    ['Short-lived excitement', false],
                ],
            ],
            [
                'name' => 'What does "persist" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE CHECKS',
                'solution' => '"Persist" means to continue firmly or steadily in a course of action despite opposition or difficulty.',
                'options' => [
                    ['Continue firmly despite opposition or difficulty', true],
                    ['Quit immediately', false],
                    ['Change direction every hour', false],
                    ['Avoid all challenges', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'Formal Enquiry Email: Which option follows formal email guidelines to enquire about a summer design workshop?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Email, Speech, Expressions, Conditionals, Modal Could, Latin Terms & Self-Belief)',
                'solution' => 'A formal email uses a clear Subject, polite salutation, specific questions on dates/fees/syllabus, reason for interest, and formal closing.',
                'options' => [
                    ['Subject: Enquiry About Summer Design Workshop | Dear Sir/Madam, I am eager to join and request details on dates, fees, eligibility, and syllabus. Yours faithfully, Tara.', true],
                    ['Hi!! Send me the workshop PDF right now thx!', false],
                    ['Dear Diary, My rover passed the obstacle course today.', false],
                    ['Dates, fees, syllabus, workshop.', false],
                ],
            ],
            [
                'name' => 'Morning Assembly Speech: Which option best structures a speech on "Turning Challenges into Opportunities"?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Email, Speech, Expressions, Conditionals, Modal Could, Latin Terms & Self-Belief)',
                'solution' => 'A strong assembly speech includes greeting, hook, transitions with real-life examples, persuasive tone, and memorable thanks.',
                'options' => [
                    ['Good morning, respected Principal and friends! When circuits fail or climbs grow steep, each setback teaches us resilience. Let us turn challenges into stepping stones! Thank you.', true],
                    ['Challenges happen sometimes. Goodbye.', false],
                    ['NOTICE: Robotics club meets on Friday.', false],
                    ['Ad hoc, per se, quid pro quo.', false],
                ],
            ],
            [
                'name' => 'Figurative Expressions: Which option uses Unit 8 expressions ("burn in your blood", "uphill task", "buoyed up") accurately?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Email, Speech, Expressions, Conditionals, Modal Could, Latin Terms & Self-Belief)',
                'solution' => '"Burn in your blood", "uphill task", and "buoyed up" are all used naturally and accurately.',
                'options' => [
                    ['Debugging code was an uphill task at first, yet passion burned in Tara\'s blood, and she stayed buoyed up by her mentor\'s patience.', true],
                    ['She poured cold water on the uphill task to burn it.', false],
                    ['He buoyed up his shoes before running.', false],
                    ['Wet blanket means a warm bedsheet.', false],
                ],
            ],
            [
                'name' => 'First Conditional + Imperative: Which option uses first-conditional sentences giving practical advice?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Email, Speech, Expressions, Conditionals, Modal Could, Latin Terms & Self-Belief)',
                'solution' => '"If your rover stops working, trace the circuit" and "If a goal feels distant, set small milestones" combine Simple Present + Imperative.',
                'options' => [
                    ['If your rover stops working, trace each wire calmly. If a goal feels distant, set realistic daily milestones.', true],
                    ['If your rover stopped working yesterday, trace it tomorrow.', false],
                    ['If a goal will feel distant, setting milestones.', false],
                    ['If you tried hard, you would succeed.', false],
                ],
            ],
            [
                'name' => 'Modal "Could" with Functions: Which option accurately pairs "could" with past ability, possibility, and hypothetical wish?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Email, Speech, Expressions, Conditionals, Modal Could, Latin Terms & Self-Belief)',
                'solution' => 'Each example uses "could" grammatically and labels its exact function.',
                'options' => [
                    ['By term\'s end, Tara could code smoothly (past ability). | Setbacks could happen anytime (possibility). | I wish I could design a bridge (wish).', true],
                    ['Tara coulds code smoothly (wish).', false],
                    ['I wish I can design a bridge (past ability).', false],
                    ['Setbacks coulded happen yesterday (possibility).', false],
                ],
            ],
            [
                'name' => 'Latin Expressions: Which option accurately uses Latin terms (ad hoc, per se, quid pro quo, e.g.) in context?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Email, Speech, Expressions, Conditionals, Modal Could, Latin Terms & Self-Belief)',
                'solution' => '"Ad hoc", "per se", and "e.g." are all used accurately in context.',
                'options' => [
                    ['Our mentor formed an ad hoc team to fix wiring errors. Coding per se is only one skill—others, e.g., patience and teamwork, matter equally.', true],
                    ['She ate an ad hoc sandwich with quid pro quo jam.', false],
                    ['Per se means walking uphill in winter.', false],
                    ['In media res is a type of wooden rover.', false],
                ],
            ],
            [
                'name' => 'Changing Dreams & Adaptability: Which option explains how people can adapt their goals over time while keeping purpose and determination alive?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Email, Speech, Expressions, Conditionals, Modal Could, Latin Terms & Self-Belief)',
                'solution' => 'Life circumstances can shift goals, yet adapting thoughtfully allows people to pursue new, meaningful dreams with the same determination.',
                'options' => [
                    ['When life shifts our circumstances, adapting our goals thoughtfully lets us channel our curiosity and determination into new, meaningful paths.', true],
                    ['Changing a goal once means giving up on purpose forever.', false],
                    ['People should never adjust plans even when situations change.', false],
                    ['Only childhood dreams have any value in life.', false],
                ],
            ],
            [
                'name' => 'Overcoming Fear & Self-Belief: Which option explains how self-belief helps a person move past hesitation and take meaningful action?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Email, Speech, Expressions, Conditionals, Modal Could, Latin Terms & Self-Belief)',
                'solution' => 'Self-belief quiets self-doubt, encourages taking the difficult first step, and turns mistakes into stepping stones toward skill.',
                'options' => [
                    ['Self-belief quiets doubt when tasks look unfamiliar, gives us courage to take the first step, and helps us learn steadily from mistakes.', true],
                    ['Self-belief means pretending mistakes never happen.', false],
                    ['Hesitation disappears only when someone else does the work.', false],
                    ['Taking action is unnecessary if you already believe in yourself.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Dreams and Perseverance, Assessment-1',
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
