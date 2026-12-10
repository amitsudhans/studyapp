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

class Class9Chapter5ResilienceAndInclusionSeeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("Resilience and Inclusion, Assessment") under CBSE/NCERT -> Class 9 -> English -> Chapter 5: Resilience and Inclusion.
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
                'name' => 'Chapter 5: Resilience and Inclusion',
                'subject_id' => $subject->id,
                'standard_id' => $standard->id,
            ],
            ['syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (Questions 1–6)\n"
            .'After a road accident left her unable to walk without crutches, seventeen-year-old Ananya refused to give up her love for wheelchair basketball. '
            .'At first, a few classmates doubted whether she could keep pace on the court, but daily practice soon proved otherwise. '
            .'Within a year, her quick turns, steady passing, and calm focus made her an essential part of the district team.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'During a school relay race, one runner twisted his ankle just metres from the finish line and fell onto the track. '
            .'Seeing his struggle, the remaining competitors slowed down and helped him back onto his feet so they could cross the line together. '
            .'The loud applause from parents and teachers on the sidelines showed that kindness mattered even more than winning alone.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'What happened to seventeen-year-old Ananya, and what sport did she refuse to give up?',
                'description' => $passage1,
                'solution' => 'A road accident left her unable to walk without crutches, and she refused to give up wheelchair basketball.',
                'options' => [
                    ['A road accident left her unable to walk without crutches; wheelchair basketball', true],
                    ['She injured her wrist; badminton', false],
                    ['She moved to a new city; swimming', false],
                    ['She lost her eyesight; chess', false],
                ],
            ],
            [
                'name' => 'How did a few classmates react at first, and what changed their view?',
                'description' => $passage1,
                'solution' => 'They doubted whether she could keep pace on the court, but her daily practice soon proved otherwise.',
                'options' => [
                    ['They doubted she could keep pace, but daily practice soon proved otherwise', true],
                    ['They cheered immediately and bought her new crutches', false],
                    ['They asked the coach to cancel all matches', false],
                    ['They refused to let her enter the school building', false],
                ],
            ],
            [
                'name' => 'What strengths helped Ananya become an essential part of the district team within a year?',
                'description' => $passage1,
                'solution' => 'Her quick turns, steady passing, and calm focus made her an essential part of the district team.',
                'options' => [
                    ['Her quick turns, steady passing, and calm focus', true],
                    ['Her loud shouting and fast running on foot', false],
                    ['Her ability to skip daily practice', false],
                    ['Her height and expensive uniform', false],
                ],
            ],
            [
                'name' => 'How old was Ananya in the passage?',
                'description' => $passage1,
                'solution' => 'The passage describes her as "seventeen-year-old Ananya".',
                'options' => [
                    ['Seventeen years old', true],
                    ['Twelve years old', false],
                    ['Twenty-nine years old', false],
                    ['Forty-five years old', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Her quick turns, steady passing, and calm _______ made her an essential part of the district team.',
                'description' => $passage1,
                'solution' => 'The passage states: "quick turns, steady passing, and calm focus".',
                'options' => [
                    ['focus', true],
                    ['anger', false],
                    ['fear', false],
                    ['silence', false],
                ],
            ],
            [
                'name' => 'True or False: Ananya stopped playing sports altogether after her accident.',
                'description' => $passage1,
                'solution' => 'False. She refused to give up wheelchair basketball and became an essential part of the district team.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'What happened to one runner near the finish line?',
                'description' => $passage2,
                'solution' => 'He twisted his ankle just metres from the finish line and fell onto the track.',
                'options' => [
                    ['He twisted his ankle just metres from the finish line and fell onto the track', true],
                    ['He stopped to tie his shoelaces before starting', false],
                    ['He sprinted past everyone to win alone', false],
                    ['He dropped the baton at the starting line', false],
                ],
            ],
            [
                'name' => 'What did the remaining competitors do when they saw his struggle?',
                'description' => $passage2,
                'solution' => 'They slowed down and helped him back onto his feet so they could cross the line together.',
                'options' => [
                    ['They slowed down and helped him back up so they could cross the line together', true],
                    ['They sprinted ahead and laughed from the finish line', false],
                    ['They asked the referee to stop the race permanently', false],
                    ['They walked off the track without finishing', false],
                ],
            ],
            [
                'name' => 'How did parents and teachers on the sidelines respond?',
                'description' => $passage2,
                'solution' => 'They responded with loud applause.',
                'options' => [
                    ['With loud applause', true],
                    ['With disappointed silence', false],
                    ['By leaving the ground early', false],
                    ['By complaining to the sports captain', false],
                ],
            ],
            [
                'name' => 'What lesson did the applause highlight according to the passage?',
                'description' => $passage2,
                'solution' => 'The loud applause showed that kindness mattered even more than winning alone.',
                'options' => [
                    ['Kindness mattered even more than winning alone', true],
                    ['Speed is the only goal of school sports', false],
                    ['Relay races should never have audiences', false],
                    ['Helping others slows down teamwork', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: What is the central theme of this passage?',
                'description' => $passage2,
                'solution' => 'Compassion and solidarity among competitors reflect the highest spirit of sport.',
                'options' => [
                    ['Compassion and solidarity among competitors reflect the highest spirit of sport', true],
                    ['Relay races are run without any rules or teamwork', false],
                    ['Spectators left before the race ended', false],
                    ['Individual trophies matter more than empathy', false],
                ],
            ],
            [
                'name' => 'True or False: The other runners ignored the fallen competitor and sprinted past him.',
                'description' => $passage2,
                'solution' => 'False. They slowed down, helped him up, and crossed the finish line together.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section B — Grammar & Vocabulary (Q13-Q42)
            [
                'name' => 'Match "resilience" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, IDIOMS & MOVEMENT CLINE',
                'solution' => '"Resilience" is the ability to recover quickly from difficult circumstances.',
                'options' => [
                    ['ability to recover quickly from difficult circumstances', true],
                    ['regret over a lost chance', false],
                    ['fear of competition', false],
                    ['boastfulness', false],
                ],
            ],
            [
                'name' => 'Match "fortitude" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, IDIOMS & MOVEMENT CLINE',
                'solution' => '"Fortitude" means mental and emotional strength to face adversity or difficulty.',
                'options' => [
                    ['strength to face adversity or difficulty', true],
                    ['waste of time', false],
                    ['sudden anger', false],
                    ['carelessness', false],
                ],
            ],
            [
                'name' => 'Match "indelible" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, IDIOMS & MOVEMENT CLINE',
                'solution' => '"Indelible" means impossible to erase or forget; enduring or permanent.',
                'options' => [
                    ['enduring or permanent', true],
                    ['temporary and brief', false],
                    ['soft and fragile', false],
                    ['silent and hidden', false],
                ],
            ],
            [
                'name' => 'Match "defy the odds" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, IDIOMS & MOVEMENT CLINE',
                'solution' => '"Defy the odds" means to succeed despite great difficulties when most people think failure is likely.',
                'options' => [
                    ['succeed when most people think failure is likely', true],
                    ['follow a simple daily routine', false],
                    ['give up before trying', false],
                    ['count even and odd numbers', false],
                ],
            ],
            [
                'name' => 'Match "in hindsight" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, IDIOMS & MOVEMENT CLINE',
                'solution' => '"In hindsight" means understanding a situation or event only after it has happened.',
                'options' => [
                    ['understanding something after it has happened', true],
                    ['guessing before starting', false],
                    ['looking backward while running', false],
                    ['forgetting an event', false],
                ],
            ],
            [
                'name' => 'Arrange these movement words from slowest to fastest: crawl, walk, run, sprint',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, IDIOMS & MOVEMENT CLINE',
                'solution' => 'From slowest to fastest: crawl -> walk -> run -> sprint.',
                'options' => [
                    ['crawl -> walk -> run -> sprint', true],
                    ['sprint -> run -> walk -> crawl', false],
                    ['walk -> crawl -> sprint -> run', false],
                    ['run -> crawl -> walk -> sprint', false],
                ],
            ],
            [
                'name' => 'Identify an adjective-noun collocation from "Nine Gold Medals":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, IDIOMS & MOVEMENT CLINE',
                'solution' => '"Standing ovation" is an adjective-noun collocation; "run for" is a verb-preposition phrase.',
                'options' => [
                    ['standing ovation', true],
                    ['run for', false],
                    ['slowly down', false],
                    ['very much', false],
                ],
            ],
            [
                'name' => 'Choose a noun that collocates naturally with "strong":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, IDIOMS & MOVEMENT CLINE',
                'solution' => '"Strong determination" is a natural English collocation.',
                'options' => [
                    ['determination', true],
                    ['table', false],
                    ['pencil', false],
                    ['cloud', false],
                ],
            ],

            // Modal Auxiliaries & Direct / Reported Speech (Q21-Q28)
            [
                'name' => 'Identify the function of "could" in: "I could hear the audience clapping."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: MODAL AUXILIARIES & REPORTED SPEECH',
                'solution' => '"Could" expresses past ability to hear the audience clapping.',
                'options' => [
                    ['past ability', true],
                    ['suggestion', false],
                    ['impossibility', false],
                    ['permission', false],
                ],
            ],
            [
                'name' => 'Identify the function of "should" in: "I should give it my best shot."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: MODAL AUXILIARIES & REPORTED SPEECH',
                'solution' => '"Should" expresses moral obligation, duty, or personal advisability.',
                'options' => [
                    ['obligation or duty', true],
                    ['impossibility', false],
                    ['past habit', false],
                    ['past ability', false],
                ],
            ],
            [
                'name' => 'Choose the right modal for inability: She _______ stand up on her own right after the surgery.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: MODAL AUXILIARIES & REPORTED SPEECH',
                'solution' => '"Couldn\'t" expresses inability in the past.',
                'options' => [
                    ['couldn\'t', true],
                    ['would', false],
                    ['should', false],
                    ['may', false],
                ],
            ],
            [
                'name' => 'Choose the right modal for advice: Young athletes _______ train consistently and believe in themselves.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: MODAL AUXILIARIES & REPORTED SPEECH',
                'solution' => '"Should" is used to give advice or a recommendation.',
                'options' => [
                    ['should', true],
                    ['could', false],
                    ['couldn\'t', false],
                    ['might not', false],
                ],
            ],
            [
                'name' => 'Convert to Reported Speech: Dr. Malik said, "I love sports." -> Dr. Malik said that she _______ sports.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: MODAL AUXILIARIES & REPORTED SPEECH',
                'solution' => 'With the past reporting verb "said", Simple Present "love" backshifts to Simple Past "loved".',
                'options' => [
                    ['loved', true],
                    ['loving', false],
                    ['will love', false],
                    ['has love', false],
                ],
            ],
            [
                'name' => 'Convert to Reported Speech: The interviewer said, "Your story is a testament to determination." -> The interviewer said that her story _______ a testament to determination.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: MODAL AUXILIARIES & REPORTED SPEECH',
                'solution' => 'With past reporting verb "said", "is" backshifts to "was".',
                'options' => [
                    ['was', true],
                    ['were', false],
                    ['will be', false],
                    ['being', false],
                ],
            ],
            [
                'name' => 'Convert to Reported Speech: Dr. Malik says, "I believe youth is the voice of tomorrow." -> Dr. Malik says that she _______ youth is the voice of tomorrow.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: MODAL AUXILIARIES & REPORTED SPEECH',
                'solution' => 'When the reporting verb is in the present ("says"), the verb tense does not backshift: "believes".',
                'options' => [
                    ['believes', true],
                    ['believed', false],
                    ['believing', false],
                    ['had believed', false],
                ],
            ],
            [
                'name' => 'When changing direct speech statements to reported speech with said/told, quotation marks are removed and _______ is commonly added as a linking word:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: MODAL AUXILIARIES & REPORTED SPEECH',
                'solution' => '"That" is commonly added as the linking conjunction in reported statements.',
                'options' => [
                    ['that', true],
                    ['if', false],
                    ['whom', false],
                    ['whose', false],
                ],
            ],

            // Unit Knowledge & Poetic Devices Checks (Q29-Q42)
            [
                'name' => 'In "The World of Limitless Possibilities", at what age was Dr. Deepa Malik diagnosed with a spinal tumour?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'Dr. Deepa Malik was diagnosed with a spinal tumour at the age of 29.',
                'options' => [
                    ['29', true],
                    ['45', false],
                    ['17', false],
                    ['60', false],
                ],
            ],
            [
                'name' => 'In which Paralympic Games did Dr. Deepa Malik win a silver medal in shot-put?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'She won a historic silver medal in shot-put at the 2016 Rio Paralympic Games.',
                'options' => [
                    ['2016 Rio Paralympic Games', true],
                    ['1968 Mexico Games', false],
                    ['2004 Athens Games', false],
                    ['1992 Barcelona Games', false],
                ],
            ],
            [
                'name' => 'Which school of thought does Dr. Deepa Malik champion?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'Dr. Deepa Malik champions "ability beyond disability".',
                'options' => [
                    ['"Ability beyond disability"', true],
                    ['"Competition above all"', false],
                    ['"Winning without teamwork"', false],
                    ['"Rest instead of sport"', false],
                ],
            ],
            [
                'name' => 'In which year did Sir Ludwig Guttmann organise a sports competition for war veterans with spinal cord injuries in England?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'In 1948, Sir Ludwig Guttmann organised the Stoke Mandeville Games in England, laying the foundation for the Paralympics.',
                'options' => [
                    ['1948', true],
                    ['1990', false],
                    ['1912', false],
                    ['2008', false],
                ],
            ],
            [
                'name' => 'Who is the poet of "Nine Gold Medals"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'David Roth wrote the inspiring poem "Nine Gold Medals".',
                'options' => [
                    ['David Roth', true],
                    ['Maya Anthony', false],
                    ['Rabindranath Tagore', false],
                    ['Subramania Bharati', false],
                ],
            ],
            [
                'name' => 'In "Nine Gold Medals", what happens to the smallest athlete at the start of the hundred-yard dash?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'He stumbles, staggers, and falls to the asphalt.',
                'options' => [
                    ['He stumbles, staggers, and falls to the asphalt', true],
                    ['He wins the gold medal easily', false],
                    ['He sits down on a bench before the pistol fires', false],
                    ['He sprints far ahead of the others', false],
                ],
            ],
            [
                'name' => 'How many gold medals are awarded at the end of the race in "Nine Gold Medals"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'Nine gold medals are awarded—one to each of the nine runners who joined hands and finished together.',
                'options' => [
                    ['Nine gold medals, one to each runner who finishes together', true],
                    ['One gold medal for the fastest runner only', false],
                    ['Three bronze medals', false],
                    ['None at all', false],
                ],
            ],
            [
                'name' => 'What does the transformation of the hundred-yard dash into a walk symbolise in "Nine Gold Medals"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'It symbolises shared care, solidarity, and human empathy triumphing over cutthroat rivalry.',
                'options' => [
                    ['Shared care, solidarity, and human empathy over cutthroat rivalry', true],
                    ['Slowness and lack of preparation', false],
                    ['Breaking athletic rules intentionally', false],
                    ['Ignoring the audience', false],
                ],
            ],
            [
                'name' => 'What does "locomotor" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Locomotor" relates to movement or the body\'s bones, joints, and muscles.',
                'options' => [
                    ['Related to bones, joints, or muscles', true],
                    ['Related to music and singing', false],
                    ['Related to weather and rain', false],
                    ['Related to painting', false],
                ],
            ],
            [
                'name' => 'What does "quell" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Quell" means to suppress, overcome, or put an end to (such as fear or doubt).',
                'options' => [
                    ['To overcome or put an end to', true],
                    ['To encourage strongly', false],
                    ['To repeat loudly', false],
                    ['To celebrate', false],
                ],
            ],
            [
                'name' => 'What does "trailblazer" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'A "trailblazer" is a pioneer or leader who opens new paths for others.',
                'options' => [
                    ['A pioneer or leader who opens new paths', true],
                    ['A passive follower', false],
                    ['A referee at a match', false],
                    ['A spectator in the stands', false],
                ],
            ],
            [
                'name' => 'What does "stumbled" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Stumbled" means stepped awkwardly, tripped, lost balance, and almost fell.',
                'options' => [
                    ['Stepped awkwardly, lost balance, and almost fell', true],
                    ['Ran smoothly at top speed', false],
                    ['Leaped gracefully over a hurdle', false],
                    ['Sat calmly on a chair', false],
                ],
            ],
            [
                'name' => 'What does "staggered" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Staggered" means walked or moved unsteadily or with difficulty, as if about to fall.',
                'options' => [
                    ['Walked or moved unsteadily or with difficulty', true],
                    ['Stood completely still', false],
                    ['Sprinted swiftly', false],
                    ['Cheered warmly', false],
                ],
            ],
            [
                'name' => 'What does "anguish" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Anguish" means severe mental or physical pain, distress, or suffering.',
                'options' => [
                    ['Extreme mental or physical pain or suffering', true],
                    ['Mild amusement', false],
                    ['Quiet pride', false],
                    ['Sudden laughter', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'School Notice: Which option includes all essential elements of a Sports Captain\'s notice for an Inter-School Athletic Meet?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Notice, Slogans, Idioms, Modals, Reported Speech, Collocations & Inclusion)',
                'solution' => 'A formal school notice includes organisation name, NOTICE heading, date, event details, registration instructions, and designation.',
                'options' => [
                    ['ABC PUBLIC SCHOOL | NOTICE (10 Dec) | Inter-School Athletic Meet: Trials on 18 Dec at 9 AM on the Ground. Register with Ananya, Sports Captain, by 15 Dec.', true],
                    ['Hey everyone, come run on the track next week!', false],
                    ['Dear Diary, I twisted my ankle near the finish line.', false],
                    ['Crawl, walk, run, sprint.', false],
                ],
            ],
            [
                'name' => 'Slogans & Poster Concept: Which option offers strong slogans and visual ideas promoting inclusion and Special Olympics?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Notice, Slogans, Idioms, Modals, Reported Speech, Collocations & Inclusion)',
                'solution' => 'Memorable slogans celebrate ability beyond disability, solidarity, and equal opportunity with fitting visuals.',
                'options' => [
                    ['"Ability Shines Beyond Every Barrier!" and "Together We Run, Together We Win!" — Visual: diverse athletes holding hands across a finish ribbon.', true],
                    ['"Only the fastest single winner deserves applause."', false],
                    ['"To The Principal, Grant me leave for two days."', false],
                    ['"Sports require no practice or teamwork."', false],
                ],
            ],
            [
                'name' => 'Idioms & Phrases: Which option uses Unit 5 idioms ("defy the odds", "in hindsight", "a new lease of life") accurately?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Notice, Slogans, Idioms, Modals, Reported Speech, Collocations & Inclusion)',
                'solution' => '"Defy the odds", "a new lease of life", and "in hindsight" are used accurately in context.',
                'options' => [
                    ['Wheelchair basketball gave Ananya a new lease of life, helping her defy the odds. In hindsight, every hour of practice mattered.', true],
                    ['In hindsight, she defied the odds before starting tomorrow.', false],
                    ['He bought a new lease of life at the stationery shop.', false],
                    ['They sprinted crawlily down the track.', false],
                ],
            ],
            [
                'name' => 'Modal Auxiliaries: Which option accurately uses modal auxiliaries (could, couldn\'t, should) with matching functions?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Notice, Slogans, Idioms, Modals, Reported Speech, Collocations & Inclusion)',
                'solution' => '"Couldn\'t" shows past inability, "could" shows past ability, and "should" shows advice/duty.',
                'options' => [
                    ['At first she couldn\'t walk without crutches (inability), yet she could pass accurately (ability). We should support every teammate (advice).', true],
                    ['She couldn\'t to walk yesterday (advice).', false],
                    ['They shoulds train every morning (past ability).', false],
                    ['He coulded hear the cheering crowd (impossibility).', false],
                ],
            ],
            [
                'name' => 'Reported Speech: Which option accurately converts direct sports statements into reported speech?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Notice, Slogans, Idioms, Modals, Reported Speech, Collocations & Inclusion)',
                'solution' => 'Past reporting verbs trigger pronoun and tense backshifts ("loved", "had trained"), while present reporting ("says") keeps tense ("believes").',
                'options' => [
                    ['Ananya said that she loved basketball. The coach said that the team had trained hard. Dr. Malik says that she believes in youth.', true],
                    ['Ananya said that I love basketball yesterday.', false],
                    ['The coach said that the team training hard.', false],
                    ['Dr. Malik said that youth will is tomorrow.', false],
                ],
            ],
            [
                'name' => 'Adjective-Noun Collocations: Which option uses natural adjective-noun collocations accurately?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Notice, Slogans, Idioms, Modals, Reported Speech, Collocations & Inclusion)',
                'solution' => '"Standing ovation", "strong determination", and "great courage" are natural English collocations.',
                'options' => [
                    ['The crowd gave a standing ovation to the athletes whose strong determination and great courage inspired everyone.', true],
                    ['The crowd gave a sitting ovation to her strong table.', false],
                    ['Heavy determination fell from the sky.', false],
                    ['She showed quick anguish and soft determination.', false],
                ],
            ],
            [
                'name' => 'Poetic Imagery & Tone: Which option best describes the shift in tone in "Nine Gold Medals"?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Notice, Slogans, Idioms, Modals, Reported Speech, Collocations & Inclusion)',
                'solution' => 'The poem shifts from tense athletic anticipation to shock/anguish when the runner falls, and then to warmth, compassion, and joyous applause.',
                'options' => [
                    ['The tone shifts from tense pre-race excitement to shock when the runner falls, and then to deep warmth and joyous applause as all nine finish together.', true],
                    ['The tone stays angry and competitive from start to finish.', false],
                    ['The poem has no change in mood or atmosphere.', false],
                    ['The audience leaves silently before the runners finish.', false],
                ],
            ],
            [
                'name' => 'Ability & Inclusion: Which option best explains how sports and inclusive events help society move beyond stereotypes?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Notice, Slogans, Idioms, Modals, Reported Speech, Collocations & Inclusion)',
                'solution' => 'Inclusive sports showcase real skill, teamwork, and resilience, replacing doubts and stereotypes with respect.',
                'options' => [
                    ['Inclusive sports highlight real talent, teamwork, and determination, proving ability goes beyond physical barriers and replacing stereotypes with respect.', true],
                    ['Inclusive events prevent athletes from practising seriously.', false],
                    ['Stereotypes only disappear when people avoid playing sports.', false],
                    ['Wheelchair sports require no skill or strategy.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Resilience and Inclusion, Assessment',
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
