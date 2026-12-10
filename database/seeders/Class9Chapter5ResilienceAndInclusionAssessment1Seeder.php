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

class Class9Chapter5ResilienceAndInclusionAssessment1Seeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("Resilience and Inclusion, Assessment-1") under CBSE/NCERT -> Class 9 -> English -> Chapter 5: Resilience and Inclusion.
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
            .'At a state-level para-athletics camp, coaches set up ramps, throwing circles, and adapted tracks so every athlete could train safely and build confidence. '
            .'Rather than focusing on what equipment was missing, the trainees worked closely with mentors to refine their balance and speed. '
            .'By the final day, athletes cheered one another\'s personal bests with genuine pride.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'Before the evening medal ceremony began, the stadium stood quiet as athletes lined up along the track in matching jerseys. '
            .'When the starter\'s whistle blew, everyone moved forward with energy, yet the pace stayed steady and united as friends stayed side by side. '
            .'When they reached the finish line together, the crowd rose to cheer their spirit of fairness.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'What training arrangements did coaches make at the para-athletics camp?',
                'description' => $passage1,
                'solution' => 'Coaches set up ramps, throwing circles, and adapted tracks so every athlete could train safely.',
                'options' => [
                    ['Ramps, throwing circles, and adapted tracks', true],
                    ['Swimming pools and wooden boats', false],
                    ['High brick walls and obstacle cages', false],
                    ['Only indoor classrooms with desks', false],
                ],
            ],
            [
                'name' => 'What did trainees focus on with their mentors instead of missing equipment?',
                'description' => $passage1,
                'solution' => 'They worked closely with mentors to refine their balance and speed.',
                'options' => [
                    ['Refining their balance and speed', true],
                    ['Complaining about the camp schedule', false],
                    ['Designing new team jerseys', false],
                    ['Writing formal letters to officials', false],
                ],
            ],
            [
                'name' => 'How did the athletes support one another by the final day?',
                'description' => $passage1,
                'solution' => 'By the final day, athletes cheered one another\'s personal bests with genuine pride.',
                'options' => [
                    ['They cheered one another\'s personal bests with genuine pride', true],
                    ['They refused to watch each other\'s events', false],
                    ['They packed up and left before the final day', false],
                    ['They argued over who had better equipment', false],
                ],
            ],
            [
                'name' => 'Where was the para-athletics camp held according to the passage?',
                'description' => $passage1,
                'solution' => 'The passage describes it as a state-level para-athletics camp.',
                'options' => [
                    ['At a state-level para-athletics camp', true],
                    ['On a coastal island resort', false],
                    ['Inside a city shopping mall', false],
                    ['On a snowy mountain ridge', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Coaches set up ramps, throwing circles, and adapted _______ for safe training.',
                'description' => $passage1,
                'solution' => 'The passage states: "ramps, throwing circles, and adapted tracks".',
                'options' => [
                    ['tracks', true],
                    ['ladders', false],
                    ['stages', false],
                    ['bridges', false],
                ],
            ],
            [
                'name' => 'True or False: Trainees refused to work with mentors during the camp.',
                'description' => $passage1,
                'solution' => 'False. The trainees worked closely with mentors to refine their balance and speed.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'How did the stadium look before the evening medal ceremony began?',
                'description' => $passage2,
                'solution' => 'Before the ceremony began, the stadium stood quiet as athletes lined up along the track.',
                'options' => [
                    ['It stood quiet as athletes lined up along the track', true],
                    ['It was completely empty with locked gates', false],
                    ['It was flooded with heavy monsoon rain', false],
                    ['Spectators were shouting loudly before the whistle', false],
                ],
            ],
            [
                'name' => 'How did the athletes move forward once the starter\'s whistle blew?',
                'description' => $passage2,
                'solution' => 'Everyone moved forward with energy, yet the pace stayed steady and united as friends stayed side by side.',
                'options' => [
                    ['With energy, yet keeping a steady and united pace side by side', true],
                    ['By pushing one another off the track', false],
                    ['By walking backwards toward the gate', false],
                    ['By stopping halfway to sit on the grass', false],
                ],
            ],
            [
                'name' => 'Why did the crowd rise to cheer at the finish line?',
                'description' => $passage2,
                'solution' => 'When they reached the finish line together, the crowd rose to cheer their spirit of fairness.',
                'options' => [
                    ['To cheer their spirit of fairness as they finished together', true],
                    ['Because the stadium lights suddenly went out', false],
                    ['Because only one runner crossed the line', false],
                    ['To hurry home before dinner', false],
                ],
            ],
            [
                'name' => 'What were the athletes wearing as they lined up along the track?',
                'description' => $passage2,
                'solution' => 'The athletes lined up along the track in matching jerseys.',
                'options' => [
                    ['Matching jerseys', true],
                    ['Winter overcoats', false],
                    ['Formal suits', false],
                    ['Raincoats', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: What is the main message of this passage?',
                'description' => $passage2,
                'solution' => 'Unity, fairness, and mutual support can turn a race into a shared celebration.',
                'options' => [
                    ['Unity, fairness, and mutual support can turn a race into a shared celebration', true],
                    ['A whistle signals the end of every athletic event', false],
                    ['Spectators stayed silent at the finish line', false],
                    ['Friends should never run side by side', false],
                ],
            ],
            [
                'name' => 'True or False: The athletes finished the race together while supporting one another.',
                'description' => $passage2,
                'solution' => 'True. They stayed side by side and reached the finish line together.',
                'options' => [
                    ['True', true],
                    ['False', false],
                ],
            ],

            // Section B — Grammar & Vocabulary (Q13-Q42)
            [
                'name' => 'Match "accolades" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, IDIOMS & MOVEMENT CLINE',
                'solution' => '"Accolades" means awards, praise, and honours given for achievement.',
                'options' => [
                    ['praise and honours', true],
                    ['harsh criticism', false],
                    ['loud arguments', false],
                    ['quiet doubts', false],
                ],
            ],
            [
                'name' => 'Match "proponent" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, IDIOMS & MOVEMENT CLINE',
                'solution' => 'A "proponent" is a person who advocates or speaks in support of an idea or action.',
                'options' => [
                    ['a person who speaks in support of an idea or action', true],
                    ['an opponent or rival', false],
                    ['a silent observer', false],
                    ['a sports referee', false],
                ],
            ],
            [
                'name' => 'Match "inclusivity" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, IDIOMS & MOVEMENT CLINE',
                'solution' => '"Inclusivity" means the practice of including everyone and treating all people equally.',
                'options' => [
                    ['including everyone and treating them equally', true],
                    ['exclusion of newcomers', false],
                    ['competing without rules', false],
                    ['working alone silently', false],
                ],
            ],
            [
                'name' => 'Match "a new lease of life" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, IDIOMS & MOVEMENT CLINE',
                'solution' => '"A new lease of life" means an occasion or change that makes someone much more energetic, hopeful, and active than before.',
                'options' => [
                    ['an occasion when you become more energetic and active than before', true],
                    ['a long train journey', false],
                    ['a rental contract for a house', false],
                    ['a quiet afternoon nap', false],
                ],
            ],
            [
                'name' => 'Match "turn obstacles into stepping stones" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, IDIOMS & MOVEMENT CLINE',
                'solution' => '"Turn obstacles into stepping stones" means to use challenges as opportunities to overcome difficulty and achieve goals.',
                'options' => [
                    ['overcome challenges and achieve goals', true],
                    ['give up early when problems appear', false],
                    ['build a stone path in a garden', false],
                    ['avoid all difficult tasks', false],
                ],
            ],
            [
                'name' => 'Arrange these movement words from slower to faster: amble, jog, run, sprint',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, IDIOMS & MOVEMENT CLINE',
                'solution' => 'From slower to faster: amble -> jog -> run -> sprint.',
                'options' => [
                    ['amble -> jog -> run -> sprint', true],
                    ['sprint -> run -> jog -> amble', false],
                    ['jog -> amble -> sprint -> run', false],
                    ['run -> amble -> jog -> sprint', false],
                ],
            ],
            [
                'name' => 'Choose a noun that collocates naturally with "heavy":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, IDIOMS & MOVEMENT CLINE',
                'solution' => '"Heavy rain" is a standard natural collocation.',
                'options' => [
                    ['rain', true],
                    ['smile', false],
                    ['whisper', false],
                    ['feather', false],
                ],
            ],
            [
                'name' => 'Choose a noun that collocates naturally with "great":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, IDIOMS & MOVEMENT CLINE',
                'solution' => '"Great courage" is a natural adjective-noun collocation.',
                'options' => [
                    ['courage', true],
                    ['soup', false],
                    ['chalk', false],
                    ['eraser', false],
                ],
            ],

            // Modal Auxiliaries & Direct / Reported Speech (Q21-Q28)
            [
                'name' => 'Identify the function of "couldn\'t" in: "It couldn\'t be helped."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: MODAL AUXILIARIES & REPORTED SPEECH',
                'solution' => '"Couldn\'t" here expresses impossibility—something that was not possible to avoid.',
                'options' => [
                    ['impossibility', true],
                    ['request', false],
                    ['advice', false],
                    ['permission', false],
                ],
            ],
            [
                'name' => 'Identify the function of "would" in: "I knew if I tried, I would win."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: MODAL AUXILIARIES & REPORTED SPEECH',
                'solution' => '"Would" serves as the past form of "will", expressing a prediction/expectation in the past.',
                'options' => [
                    ['prediction in the past', true],
                    ['advice', false],
                    ['present impossibility', false],
                    ['polite request', false],
                ],
            ],
            [
                'name' => 'Choose the right modal for possibility: Adaptive sports _______ open new doors for aspiring athletes.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: MODAL AUXILIARIES & REPORTED SPEECH',
                'solution' => '"Could" expresses possibility.',
                'options' => [
                    ['could', true],
                    ['couldn\'t', false],
                    ['mustn\'t', false],
                    ['had', false],
                ],
            ],
            [
                'name' => 'Choose the right modal for a polite request: _______ you share details about the para-equestrian event?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: MODAL AUXILIARIES & REPORTED SPEECH',
                'solution' => '"Could" is used at the beginning of a question to make a polite request.',
                'options' => [
                    ['Could', true],
                    ['Should', false],
                    ['Must', false],
                    ['Shall not', false],
                ],
            ],
            [
                'name' => 'Convert to Reported Speech: Siya said, "I watched a documentary on the para equestrian event." -> Siya said that she _______ a documentary on the para equestrian event.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: MODAL AUXILIARIES & REPORTED SPEECH',
                'solution' => 'In reported speech, Simple Past ("watched") backshifts to Past Perfect ("had watched").',
                'options' => [
                    ['had watched', true],
                    ['watching', false],
                    ['will watch', false],
                    ['watches', false],
                ],
            ],
            [
                'name' => 'Convert to Reported Speech: Tarun said, "I didn\'t know Paralympics has equestrian events." -> Tarun replied that he _______ known that Paralympics had equestrian events.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: MODAL AUXILIARIES & REPORTED SPEECH',
                'solution' => 'Simple Past negative ("didn\'t know") backshifts to Past Perfect negative ("hadn\'t known").',
                'options' => [
                    ['hadn\'t', true],
                    ['hasn\'t', false],
                    ['isn\'t', false],
                    ['won\'t', false],
                ],
            ],
            [
                'name' => 'Convert to Reported Speech: Siya said, "It was so interesting to watch." -> Siya added that it _______ so interesting to watch.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: MODAL AUXILIARIES & REPORTED SPEECH',
                'solution' => 'Simple Past "was" backshifts to Past Perfect "had been" (or remains "was" in informal speech; "had been" is the standard backshift).',
                'options' => [
                    ['had been', true],
                    ['is being', false],
                    ['will be', false],
                    ['have been', false],
                ],
            ],
            [
                'name' => 'Convert to Reported Speech: Tarun said, "I will watch this documentary the next weekend." -> Tarun said that he _______ watch that documentary the next weekend.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: MODAL AUXILIARIES & REPORTED SPEECH',
                'solution' => 'In reported speech, "will" backshifts to "would".',
                'options' => [
                    ['would', true],
                    ['will', false],
                    ['shall', false],
                    ['can', false],
                ],
            ],

            // Unit Knowledge & Poetic Devices Checks (Q29-Q42)
            [
                'name' => 'In "The World of Limitless Possibilities", what does the Agitos—the Paralympic symbol—mean in Latin?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'Agitos comes from Latin meaning "I move", symbolising motion and determination.',
                'options' => [
                    ['"I move"', true],
                    ['"I rest"', false],
                    ['"I wait"', false],
                    ['"I sleep"', false],
                ],
            ],
            [
                'name' => 'What do the five Olympic rings represent?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'The five interlaced Olympic rings represent the union of the five inhabited continents and the meeting of athletes from around the world.',
                'options' => [
                    ['The union of the five continents and the meeting of athletes from around the world', true],
                    ['Five strict rules of track racing', false],
                    ['Five types of gold medals', false],
                    ['Five stadiums in Europe', false],
                ],
            ],
            [
                'name' => 'How does Special Olympics differ from the Paralympics as shown in the unit?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'Special Olympics serves children and adults with intellectual disabilities, whereas Paralympics showcases para-athletes with physical/locomotor, sensory, or intellectual disabilities.',
                'options' => [
                    ['Special Olympics serves athletes with intellectual disabilities; Paralympics showcases physical, sensory, or intellectual para-athletes', true],
                    ['They are completely identical events held on the same day', false],
                    ['Special Olympics is only for winter skiing', false],
                    ['Paralympics allows only swimming events', false],
                ],
            ],
            [
                'name' => 'In "Nine Gold Medals", what are the runners lined up for at the start?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'The nine runners are lined up for the hundred-yard dash.',
                'options' => [
                    ['The hundred-yard dash', true],
                    ['A cycling race', false],
                    ['A marathon walk', false],
                    ['A high-jump final', false],
                ],
            ],
            [
                'name' => 'What does "dashed in the dirt" mean in Stanza 5 of "Nine Gold Medals"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Dashed in the dirt" means all his hopes and long training efforts were crushed or destroyed in a moment.',
                'options' => [
                    ['Hopes and efforts were crushed or destroyed', true],
                    ['Cleaned carefully with water', false],
                    ['Sprinted smoothly to victory', false],
                    ['Measured with a ruler', false],
                ],
            ],
            [
                'name' => 'What does "pulled up on their heels" mean in Stanza 6 of "Nine Gold Medals"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Pulled up on their heels" means the other eight runners stopped running suddenly.',
                'options' => [
                    ['Stopped running', true],
                    ['Jumped higher', false],
                    ['Ran twice as fast', false],
                    ['Changed their shoes', false],
                ],
            ],
            [
                'name' => 'How does the poet\'s tone shift from the beginning to the end of "Nine Gold Medals"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'The tone shifts from tense anticipation and sympathy at the fall to warmth, admiration, and celebration at the shared finish.',
                'options' => [
                    ['From tense anticipation and sympathy at the fall to warmth, admiration, and celebration', true],
                    ['From anger and shouting to deep sadness', false],
                    ['From boredom to silence', false],
                    ['It never changes throughout the poem', false],
                ],
            ],
            [
                'name' => 'What is the overall mood of "Nine Gold Medals"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'The overall mood is uplifting, empathetic, and celebratory.',
                'options' => [
                    ['Uplifting, empathetic, and celebratory', true],
                    ['Gloomy and hopeless', false],
                    ['Fearful and tense', false],
                    ['Cold and indifferent', false],
                ],
            ],
            [
                'name' => 'What does "preconceived notions" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Preconceived notions" are opinions or ideas formed beforehand without actual knowledge or evidence.',
                'options' => [
                    ['Opinions formed before knowing the truth', true],
                    ['Carefully tested scientific facts', false],
                    ['Official stadium rules', false],
                    ['Training schedules', false],
                ],
            ],
            [
                'name' => 'What does "advocating" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Advocating" means publicly supporting, speaking for, or recommending an idea or cause.',
                'options' => [
                    ['Supporting or recommending an idea or cause publicly', true],
                    ['Opposing and blocking an idea', false],
                    ['Ignoring a problem silently', false],
                    ['Forgetting an event', false],
                ],
            ],
            [
                'name' => 'What does "unleashed" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Unleashed" means released something powerful that cannot easily be held back.',
                'options' => [
                    ['Released something powerful that cannot easily be held back', true],
                    ['Locked away safely in a box', false],
                    ['Tied tightly with a rope', false],
                    ['Whispered quietly', false],
                ],
            ],
            [
                'name' => 'What does "asphalt" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Asphalt" is a hard, dark, tar-like substance used for paving roads and athletic tracks.',
                'options' => [
                    ['A hard black substance used for roads and tracks', true],
                    ['Soft green grass on a lawn', false],
                    ['White chalk powder', false],
                    ['Fine coastal sand', false],
                ],
            ],
            [
                'name' => 'What does "ovation" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'An "ovation" is a sustained, enthusiastic burst of applause or approval from an audience.',
                'options' => [
                    ['Enthusiastic applause or approval', true],
                    ['Total silence', false],
                    ['Angry booing', false],
                    ['A starting whistle', false],
                ],
            ],
            [
                'name' => 'What does "beaming" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Beaming" means smiling broadly and shining with joy or pride.',
                'options' => [
                    ['Shining with joy and smiles', true],
                    ['Frowning in anger', false],
                    ['Crying softly', false],
                    ['Running away', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'School Notice: Which option includes all required details for a Special Assembly on Inclusion & Para-Sports?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Notice, Slogans, Idioms, Modals, Speech, Collocations, Empathy & Inclusion)',
                'solution' => 'A complete notice provides organisation name, NOTICE heading, date, venue/time/details, and signature/designation.',
                'options' => [
                    ['ZENITH HIGH SCHOOL | NOTICE (10 Dec) | Special Assembly on Inclusion & Para-Sports on 19 Dec at 8:30 AM in the Hall. Sign up with Kabir, Head Boy.', true],
                    ['Come to the hall if you want.', false],
                    ['Dear Diary, I cheered at the para-athletics camp.', false],
                    ['Ramps, tracks, jerseys, medals.', false],
                ],
            ],
            [
                'name' => 'Slogans & Poster Concept: Which option offers memorable slogans on courage, teamwork, and limitless potential with fitting visuals?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Notice, Slogans, Idioms, Modals, Speech, Collocations, Empathy & Inclusion)',
                'solution' => 'Concise slogans paired with inclusive, uplifting visuals communicate resilience and teamwork clearly.',
                'options' => [
                    ['"Courage Knows No Limits!" and "Side by Side, Every Step Counts!" — Visual: runners in matching jerseys crossing a ribbon together.', true],
                    ['"Only solo winners belong in the stadium."', false],
                    ['"To The Editor, Please fix the track."', false],
                    ['"Amble, jog, run, sprint."', false],
                ],
            ],
            [
                'name' => 'Idioms & Phrases: Which option uses Unit 5 idioms ("defy the odds", "turn obstacles into stepping stones", "in hindsight") accurately?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Notice, Slogans, Idioms, Modals, Speech, Collocations, Empathy & Inclusion)',
                'solution' => 'Both expressions fit naturally and convey resilience and reflection accurately.',
                'options' => [
                    ['Para-athletes turn obstacles into stepping stones and defy the odds daily. In hindsight, adapted tracks help everyone shine.', true],
                    ['She turned stepping stones into heavy rain.', false],
                    ['In hindsight, tomorrow will be sunny.', false],
                    ['He defied the odds by never practising.', false],
                ],
            ],
            [
                'name' => 'Modal Auxiliaries: Which option uses modal auxiliaries (could, should, would) with accurate functions?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Notice, Slogans, Idioms, Modals, Speech, Collocations, Empathy & Inclusion)',
                'solution' => '"Could" (request/suggestion), "should" (advice), and "would" (past habit) are all used accurately.',
                'options' => [
                    ['Could you guide me to the track? (request) | We should cheer every participant. (advice) | She would practice every morning. (past habit)', true],
                    ['Should you pass me the water? (impossibility)', false],
                    ['He coulds run fast yesterday. (advice)', false],
                    ['They woulded win the race. (request)', false],
                ],
            ],
            [
                'name' => 'Reported Speech: Which option accurately converts direct statements about para-sports and perseverance into reported speech?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Notice, Slogans, Idioms, Modals, Speech, Collocations, Empathy & Inclusion)',
                'solution' => 'Pronouns and verb tenses shift properly after past reporting verbs ("said", "added").',
                'options' => [
                    ['Meera said that she had watched the para-athletics camp. The coach added that they would train together the next week.', true],
                    ['Meera said that I watched the camp tomorrow.', false],
                    ['The coach added that they will train yesterday.', false],
                    ['Meera told that she watching the camp.', false],
                ],
            ],
            [
                'name' => 'Adjective-Noun Collocations: Which option uses natural adjective-noun collocations accurately?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Notice, Slogans, Idioms, Modals, Speech, Collocations, Empathy & Inclusion)',
                'solution' => '"Heavy rain", "great courage", and "strong support" are all natural collocations.',
                'options' => [
                    ['Despite heavy rain, the athletes showed great courage, backed by strong support from their mentors.', true],
                    ['Despite heavy courage, they showed great rain.', false],
                    ['She felt a large whisper and heavy smile.', false],
                    ['Great soup fell across the track.', false],
                ],
            ],
            [
                'name' => 'Empathy vs. Rivalry: Which option best explains why helping a struggling competitor is a mark of true sportsmanship?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Notice, Slogans, Idioms, Modals, Speech, Collocations, Empathy & Inclusion)',
                'solution' => 'True sportsmanship values human dignity, fairness, and compassion above winning a trophy alone.',
                'options' => [
                    ['True sportsmanship values compassion, fairness, and human dignity above winning alone—lifting a fallen competitor honours the real spirit of sport.', true],
                    ['True sportsmanship means ignoring anyone who falls on the track.', false],
                    ['Helping a teammate makes a race unfair and pointless.', false],
                    ['Medals matter more than kindness or respect.', false],
                ],
            ],
            [
                'name' => 'Youth & Inclusion: Which option reflects best on how students can promote respect, accessibility, and equal opportunity in school and community?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Notice, Slogans, Idioms, Modals, Speech, Collocations, Empathy & Inclusion)',
                'solution' => 'Students promote inclusion by supporting accessible spaces, challenging stereotypes, and welcoming everyone in games and activities.',
                'options' => [
                    ['Students can welcome everyone in games, advocate for ramps and adapted facilities, and judge peers by effort and character rather than stereotypes.', true],
                    ['Accessibility only matters at international stadiums.', false],
                    ['Students should avoid talking to classmates with different abilities.', false],
                    ['Equal opportunity means only one group can join school sports.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Resilience and Inclusion, Assessment-1',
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
