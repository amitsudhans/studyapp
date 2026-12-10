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

class Class8Chapter2ValuesAndDispositionsAssessment1Seeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("Values and Dispositions, Assessment-1") under CBSE/NCERT -> Class 8 -> English -> Chapter 2: Values and Dispositions.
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
            ['name' => 'Class 8', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(
            ['name' => 'English', 'syllabus_id' => $syllabus->id]
        );
        $chapter = Chapter::firstOrCreate(
            [
                'name' => 'Chapter 2: Values and Dispositions',
                'subject_id' => $subject->id,
                'standard_id' => $standard->id,
            ],
            ['syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (Questions 1–6)\n"
            .'During a heavy monsoon downpour, water began pooling near the entrance of a small clinic. '
            .'A group of teenagers from the nearby lane arrived with brooms, sandbags, and buckets to divert the water away from the doorway. '
            .'By working together calmly for two hours, they kept the clinic accessible for patients arriving for treatment.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'An elderly retired teacher spent every Tuesday afternoon helping younger students read aloud in the local library. '
            .'Many children felt shy at first, yet his gentle patience and encouragement helped them gain confidence word by word. '
            .'Over months, reading aloud became a joyful habit that opened new worlds of stories to them.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'What problem arose near the entrance of the clinic during the monsoon downpour?',
                'description' => $passage1,
                'solution' => 'Water began pooling near the entrance of the small clinic.',
                'options' => [
                    ['Water began pooling near the entrance', true],
                    ['The clinic roof blew away in strong winds', false],
                    ['A fallen tree blocked the main road', false],
                    ['All electricity cables snapped indoors', false],
                ],
            ],
            [
                'name' => 'What tools or materials did the teenagers bring to help?',
                'description' => $passage1,
                'solution' => 'They arrived with brooms, sandbags, and buckets.',
                'options' => [
                    ['Brooms, sandbags, and buckets', true],
                    ['Ladders, ropes, and lanterns', false],
                    ['Notebooks, pens, and rulers', false],
                    ['Umbrellas, blankets, and flasks', false],
                ],
            ],
            [
                'name' => 'How long did the teenagers work together, and with what attitude?',
                'description' => $passage1,
                'solution' => 'They worked together calmly for two hours.',
                'options' => [
                    ['For two hours, working together calmly', true],
                    ['For ten minutes, complaining loudly', false],
                    ['All night long, arguing with patients', false],
                    ['For five minutes before going home', false],
                ],
            ],
            [
                'name' => 'What was the result of their teamwork?',
                'description' => $passage1,
                'solution' => 'They kept the clinic accessible for patients arriving for treatment.',
                'options' => [
                    ['They kept the clinic accessible for patients arriving for treatment', true],
                    ['The clinic had to close for the entire week', false],
                    ['Patients could not reach the doorway', false],
                    ['The rain stopped immediately as they arrived', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: The teenagers worked together to _______ water away from the clinic doorway.',
                'description' => $passage1,
                'solution' => 'The passage states they arrived "to divert the water away from the doorway."',
                'options' => [
                    ['divert', true],
                    ['freeze', false],
                    ['spill', false],
                    ['store', false],
                ],
            ],
            [
                'name' => 'True or False: Nobody helped keep the clinic accessible during the rain.',
                'description' => $passage1,
                'solution' => 'False. A group of teenagers from the nearby lane worked together for two hours to keep it accessible.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'What did the retired teacher do every Tuesday afternoon in the local library?',
                'description' => $passage2,
                'solution' => 'He spent every Tuesday afternoon helping younger students read aloud in the local library.',
                'options' => [
                    ['He helped younger students read aloud', true],
                    ['He repaired broken wooden chairs', false],
                    ['He sold old newspapers at the entrance', false],
                    ['He painted posters for a sports meet', false],
                ],
            ],
            [
                'name' => 'How did the younger students feel at first?',
                'description' => $passage2,
                'solution' => 'Many children felt shy at first.',
                'options' => [
                    ['Shy', true],
                    ['Angry', false],
                    ['Overconfident', false],
                    ['Sleepy', false],
                ],
            ],
            [
                'name' => 'What qualities of the teacher helped the children build confidence?',
                'description' => $passage2,
                'solution' => 'His gentle patience and encouragement helped them gain confidence word by word.',
                'options' => [
                    ['Gentle patience and encouragement', true],
                    ['Strict rules and loud scolding', false],
                    ['Giving prizes only to fast readers', false],
                    ['Reading everything himself without letting them try', false],
                ],
            ],
            [
                'name' => 'What positive change happened over the months?',
                'description' => $passage2,
                'solution' => 'Reading aloud became a joyful habit that opened new worlds of stories to the children.',
                'options' => [
                    ['Reading aloud became a joyful habit opening new worlds of stories', true],
                    ['The children stopped visiting the library on Tuesdays', false],
                    ['The teacher asked everyone to read in silence only', false],
                    ['The library removed all storybooks from its shelves', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: Why did the children look forward to their library sessions?',
                'description' => $passage2,
                'solution' => 'Patient guidance helped them overcome shyness and enjoy reading.',
                'options' => [
                    ['Patient guidance helped them overcome shyness and enjoy reading', true],
                    ['Reading aloud was treated as a punishment', false],
                    ['The library remained closed every Tuesday', false],
                    ['They were allowed to skip reading completely', false],
                ],
            ],
            [
                'name' => 'True or False: The teacher\'s encouragement had no effect on the shy children.',
                'description' => $passage2,
                'solution' => 'False. His gentle patience and encouragement helped them gain confidence word by word.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section B — Grammar & Vocabulary (Q13-Q42)
            [
                'name' => 'Fill in the collective noun: The _______ of infantry marched steadily along the mountain trail.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COLLECTIVE NOUNS, OVER- VERBS & WORD PAIRS',
                'solution' => 'A large military unit of infantry soldiers is called a "battalion".',
                'options' => [
                    ['battalion', true],
                    ['fleet', false],
                    ['flock', false],
                    ['swarm', false],
                ],
            ],
            [
                'name' => 'Fill in the collective noun: The colonel addressed the _______ during the morning parade.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COLLECTIVE NOUNS, OVER- VERBS & WORD PAIRS',
                'solution' => 'A permanent military unit commanded by a colonel is a "regiment".',
                'options' => [
                    ['regiment', true],
                    ['squadron', false],
                    ['bouquet', false],
                    ['herd', false],
                ],
            ],
            [
                'name' => 'Choose the right "over-" verb meaning to invade or occupy an area in large numbers:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COLLECTIVE NOUNS, OVER- VERBS & WORD PAIRS',
                'solution' => '"Overrun" means to spread over or occupy a place in large numbers.',
                'options' => [
                    ['overrun', true],
                    ['overthrow', false],
                    ['overhear', false],
                    ['overlook', false],
                ],
            ],
            [
                'name' => 'Choose the right "over-" verb meaning to work beyond one\'s strength or scheduled hours:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COLLECTIVE NOUNS, OVER- VERBS & WORD PAIRS',
                'solution' => '"Overwork" is the verb meaning to work too hard or beyond normal hours.',
                'options' => [
                    ['overwork', true],
                    ['overhear', false],
                    ['overtake', false],
                    ['overturn', false],
                ],
            ],
            [
                'name' => 'Fill in the blank with the noun or verb (advice / advise): I would _______ you to check the schedule before leaving.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COLLECTIVE NOUNS, OVER- VERBS & WORD PAIRS',
                'solution' => '"Advise" (with s) is the verb used after the modal "would".',
                'options' => [
                    ['advise', true],
                    ['advice', false],
                    ['advisory', false],
                    ['advisable', false],
                ],
            ],
            [
                'name' => 'Fill in the blank with the noun or verb (practice / practise): Consistent _______ builds skill and confidence.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COLLECTIVE NOUNS, OVER- VERBS & WORD PAIRS',
                'solution' => '"Practice" (with c) is the noun subject of the sentence.',
                'options' => [
                    ['practice', true],
                    ['practise', false],
                    ['practising', false],
                    ['practical', false],
                ],
            ],
            [
                'name' => 'Fill in the blank with the noun or verb (device / devise): She invented a clever _______ to measure rainfall.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COLLECTIVE NOUNS, OVER- VERBS & WORD PAIRS',
                'solution' => '"Device" (with c) is the noun meaning an instrument or tool.',
                'options' => [
                    ['device', true],
                    ['devise', false],
                    ['devising', false],
                    ['divided', false],
                ],
            ],
            [
                'name' => 'Fill in the blank with the noun or verb (council / counsel): Elders often _______ young people during difficult times.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COLLECTIVE NOUNS, OVER- VERBS & WORD PAIRS',
                'solution' => '"Counsel" (verb) means to advise or guide someone.',
                'options' => [
                    ['counsel', true],
                    ['council', false],
                    ['councils', false],
                    ['cancel', false],
                ],
            ],

            // Subject–Verb Agreement, Fact vs. Opinion & Idioms (Q21-Q26)
            [
                'name' => 'Choose the correct verb: The data from the survey _______ encouraging results.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SUBJECT–VERB AGREEMENT & FACT VS. OPINION',
                'solution' => 'In standard school grammar treating "data" as a singular collective/mass noun, "shows" is used.',
                'options' => [
                    ['shows', true],
                    ['showing', false],
                    ['is show', false],
                    ['were show', false],
                ],
            ],
            [
                'name' => 'Choose the correct verb: One of the runners _______ ahead near the finish line.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SUBJECT–VERB AGREEMENT & FACT VS. OPINION',
                'solution' => '"One of the..." always takes a singular verb, so "was" is correct.',
                'options' => [
                    ['was', true],
                    ['were', false],
                    ['are', false],
                    ['have been', false],
                ],
            ],
            [
                'name' => 'Choose the correct verb: Either the students or their teacher _______ bringing the charts.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SUBJECT–VERB AGREEMENT & FACT VS. OPINION',
                'solution' => 'With "either...or", the verb agrees with the nearer subject ("their teacher", singular), so "is" is correct.',
                'options' => [
                    ['is', true],
                    ['are', false],
                    ['were', false],
                    ['have been', false],
                ],
            ],
            [
                'name' => 'Choose the correct verb: A pair of sturdy boots _______ essential for wet trails.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SUBJECT–VERB AGREEMENT & FACT VS. OPINION',
                'solution' => '"A pair of..." takes a singular verb, so "is" is correct.',
                'options' => [
                    ['is', true],
                    ['are', false],
                    ['were', false],
                    ['have', false],
                ],
            ],
            [
                'name' => 'Identify as Fact or Opinion: "The Param Vir Chakra features the State Emblem surrounded by Vajra replicas."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SUBJECT–VERB AGREEMENT & FACT VS. OPINION',
                'solution' => 'This describes the actual design of the medal, which can be verified, so it is a Fact.',
                'options' => [
                    ['Fact', true],
                    ['Opinion', false],
                ],
            ],
            [
                'name' => 'Identify as Fact or Opinion: "Writing letters is always better than making a phone call."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SUBJECT–VERB AGREEMENT & FACT VS. OPINION',
                'solution' => '"Always better" reflects a personal preference or value judgement, so it is an Opinion.',
                'options' => [
                    ['Opinion', true],
                    ['Fact', false],
                ],
            ],

            // Dashes, Possessives/Contractions, Prepositional Phrases & Unit Checks (Q27-Q42)
            [
                'name' => 'Which dash type is used for a score or page range such as 2–1 or 80–97?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: DASHES, POSSESSIVES, PHRASES & UNIT CHECKS',
                'solution' => 'An en dash (–) is used for numeric ranges and scores.',
                'options' => [
                    ['en dash', true],
                    ['em dash', false],
                    ['colon', false],
                    ['comma', false],
                ],
            ],
            [
                'name' => 'Which dash type is used for setting off an aside like "my grandfather—a lifelong teacher—inspired me"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: DASHES, POSSESSIVES, PHRASES & UNIT CHECKS',
                'solution' => 'Em dashes (—) set off parenthetical asides or extra information within a sentence.',
                'options' => [
                    ['em dash', true],
                    ['en dash', false],
                    ['hyphen', false],
                    ['apostrophe', false],
                ],
            ],
            [
                'name' => 'Choose the right word: The bird tucked _______ head beneath its wing.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: DASHES, POSSESSIVES, PHRASES & UNIT CHECKS',
                'solution' => '"Its" is the possessive form showing ownership.',
                'options' => [
                    ['its', true],
                    ['it\'s', false],
                    ['its\'', false],
                    ['it', false],
                ],
            ],
            [
                'name' => 'Choose the right word: _______ going to enjoy this story about perseverance.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: DASHES, POSSESSIVES, PHRASES & UNIT CHECKS',
                'solution' => '"You\'re" is the contraction of "You are".',
                'options' => [
                    ['You\'re', true],
                    ['Your', false],
                    ['Yours', false],
                    ['You', false],
                ],
            ],
            [
                'name' => 'Choose the right word: The team celebrated _______ victory with pride.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: DASHES, POSSESSIVES, PHRASES & UNIT CHECKS',
                'solution' => '"Their" is the possessive determiner meaning belonging to them.',
                'options' => [
                    ['their', true],
                    ['they\'re', false],
                    ['there', false],
                    ['theirs\'', false],
                ],
            ],
            [
                'name' => 'Complete with a prepositional phrase: Nisha placed the bouquet _______.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: DASHES, POSSESSIVES, PHRASES & UNIT CHECKS',
                'solution' => '"On the wooden table" begins with the preposition "on" and tells where she placed the bouquet.',
                'options' => [
                    ['on the wooden table', true],
                    ['and smiled brightly', false],
                    ['very carefully indeed', false],
                    ['because it smelled sweet', false],
                ],
            ],
            [
                'name' => 'Rearrange into a meaningful sentence: a / during / story / wrote / my / holidays / classmate / the',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: DASHES, POSSESSIVES, PHRASES & UNIT CHECKS',
                'solution' => 'The correct sentence order is: "My classmate wrote a story during the holidays."',
                'options' => [
                    ['My classmate wrote a story during the holidays.', true],
                    ['A story wrote my classmate the during holidays.', false],
                    ['During the story wrote a classmate my holidays.', false],
                    ['Wrote my classmate during the holidays a story.', false],
                ],
            ],
            [
                'name' => 'Match the idiom "work hand in hand" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: DASHES, POSSESSIVES, PHRASES & UNIT CHECKS',
                'solution' => '"Work hand in hand" means to work closely together in cooperation.',
                'options' => [
                    ['work together closely', true],
                    ['be very tired', false],
                    ['clap loudly at a show', false],
                    ['argue over small things', false],
                ],
            ],
            [
                'name' => 'Replace "lest" in "Speak softly lest the baby wake" with an equivalent phrase:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: DASHES, POSSESSIVES, PHRASES & UNIT CHECKS',
                'solution' => '"Lest" means "just in case / for fear that".',
                'options' => [
                    ['just in case', true],
                    ['whenever', false],
                    ['although', false],
                    ['unless not', false],
                ],
            ],
            [
                'name' => 'In "A Tale of Valour", where is Major Somnath Sharma\'s name etched on the Honour Wall?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: DASHES, POSSESSIVES, PHRASES & UNIT CHECKS',
                'solution' => 'Major Somnath Sharma\'s name is etched on the Honour Wall at the National War Memorial in New Delhi.',
                'options' => [
                    ['National War Memorial', true],
                    ['Gateway of India', false],
                    ['Charminar', false],
                    ['Victoria Memorial', false],
                ],
            ],
            [
                'name' => 'At what young age did Major Somnath Sharma lay down his life for the nation?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: DASHES, POSSESSIVES, PHRASES & UNIT CHECKS',
                'solution' => 'Major Somnath Sharma (born 31 January 1923) laid down his life at the age of 24 on 3 November 1947.',
                'options' => [
                    ['24', true],
                    ['40', false],
                    ['52', false],
                    ['16', false],
                ],
            ],
            [
                'name' => 'In "Somebody\'s Mother", how does the old woman cross the street safely?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: DASHES, POSSESSIVES, PHRASES & UNIT CHECKS',
                'solution' => 'A kind schoolboy offers her his strong young arm and guides her across the street.',
                'options' => [
                    ['With the help of a kind boy\'s strong arm', true],
                    ['By running quickly all alone', false],
                    ['By riding a passing carriage', false],
                    ['By waiting until midnight', false],
                ],
            ],
            [
                'name' => 'In "Verghese Kurien: I Too Had a Dream", who is the letter addressed to?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: DASHES, POSSESSIVES, PHRASES & UNIT CHECKS',
                'solution' => 'Dr. Verghese Kurien\'s heartfelt letter is addressed to his grandson, Siddharth.',
                'options' => [
                    ['Siddharth, his grandson', true],
                    ['A newspaper editor', false],
                    ['The school principal', false],
                    ['A railway station master', false],
                ],
            ],
            [
                'name' => 'What does "humility" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: DASHES, POSSESSIVES, PHRASES & UNIT CHECKS',
                'solution' => '"Humility" means modesty and freedom from false pride or arrogance.',
                'options' => [
                    ['Modesty and freedom from false pride', true],
                    ['Boastfulness and loud pride', false],
                    ['Sudden fear of heights', false],
                    ['Refusal to listen to elders', false],
                ],
            ],
            [
                'name' => 'What does "resolute" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: DASHES, POSSESSIVES, PHRASES & UNIT CHECKS',
                'solution' => '"Resolute" means admirably purposeful and firmly determined.',
                'options' => [
                    ['Firmly determined', true],
                    ['Easily discouraged', false],
                    ['Careless and forgetful', false],
                    ['Confused and hesitant', false],
                ],
            ],
            [
                'name' => 'What does "legacy" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: DASHES, POSSESSIVES, PHRASES & UNIT CHECKS',
                'solution' => '"Legacy" refers to values, traditions, or achievements passed down from earlier generations.',
                'options' => [
                    ['Values, traditions, and achievements passed down', true],
                    ['A temporary weather change', false],
                    ['A type of wooden bridge', false],
                    ['A lost train ticket', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'Letter of Enquiry: Which option politely asks a botanical garden or heritage site for dates, timings, fees, and student guidelines?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Enquiry Letter, Diary, Gratitude, Agreement, Facts/Opinions, Dashes & Service)',
                'solution' => 'A formal letter of enquiry uses polite address and requests specific visit details clearly.',
                'options' => [
                    ['Respected Curator, Kindly inform us of available dates, visiting hours, student entry fees, and guidelines for a Grade 8 educational tour next month.', true],
                    ['Hi Garden, Tell us everything right now.', false],
                    ['Dear Diary, The botanical garden had tall trees.', false],
                    ['Dates, timings, fees.', false],
                ],
            ],
            [
                'name' => 'Diary Entry: Which option best reflects on witnessing or performing an act of kindness, including setting, feelings, and lesson?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Enquiry Letter, Diary, Gratitude, Agreement, Facts/Opinions, Dashes & Service)',
                'solution' => 'A thoughtful diary entry captures the setting, the kind act, personal feelings, and the lesson learned.',
                'options' => [
                    ['8:30 PM — Dear Diary, During the rain outside the clinic today, teenagers cleared pooled water for patients. Seeing their teamwork made me proud and taught me quiet service.', true],
                    ['Subject: Request for school excursion.', false],
                    ['Sandbags and buckets are heavy.', false],
                    ['Kindness is a noun.', false],
                ],
            ],
            [
                'name' => 'Gratitude Letter: Which option thanks a parent, grandparent, or elder for support and lists two regular ways to help them?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Enquiry Letter, Diary, Gratitude, Agreement, Facts/Opinions, Dashes & Service)',
                'solution' => 'A sincere gratitude letter mentions specific support received and commits to two concrete, regular ways to help.',
                'options' => [
                    ['Dear Mother, Thank you for guiding me patiently with my studies every evening. I promise to help regularly by tidying my room and sorting the groceries.', true],
                    ['Dear Friend, Let us play cricket on Sunday.', false],
                    ['Thanks for everything. Bye.', false],
                    ['Elders do not need any help at home.', false],
                ],
            ],
            [
                'name' => 'Subject–Verb Agreement: Which option demonstrates correct agreement with collective and compound subjects?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Enquiry Letter, Diary, Gratitude, Agreement, Facts/Opinions, Dashes & Service)',
                'solution' => '"The regiment marches...", "Either the students or their teacher is...", and "A pair of gloves is..." follow agreement rules.',
                'options' => [
                    ['The regiment marches proudly. Either the students or their teacher is bringing the chart. A pair of gloves is in the kit.', true],
                    ['The regiment march proudly. Either the students or their teacher are bringing the chart.', false],
                    ['One of the runners were ahead. A pair of boots are wet.', false],
                    ['Mathematics offer many fun puzzles.', false],
                ],
            ],
            [
                'name' => 'Fact vs. Opinion Analysis: Which option pairs one verifiable fact and one opinion about community service and explains them?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Enquiry Letter, Diary, Gratitude, Agreement, Facts/Opinions, Dashes & Service)',
                'solution' => 'A verifiable date/duration is a Fact, while a personal judgement ("best") is an Opinion.',
                'options' => [
                    ['Fact: The teenagers worked for two hours (measurable). | Opinion: Teamwork is the best part of school (personal judgement).', true],
                    ['Fact: Kindness is always the best feeling. | Opinion: Water freezes at 0°C.', false],
                    ['Both facts and opinions are identical.', false],
                    ['Opinions can be measured with a ruler.', false],
                ],
            ],
            [
                'name' => 'Dashes, Possessives & Contractions: Which option uses an en dash or em dash along with its/it\'s, your/you\'re, or their/they\'re correctly?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Enquiry Letter, Diary, Gratitude, Agreement, Facts/Opinions, Dashes & Service)',
                'solution' => 'Pages 80–97 uses an en dash, "—a retired teacher—" uses em dashes, and "you\'re" / "their" are accurate.',
                'options' => [
                    ['Read pages 80–97 tonight. My uncle—a retired teacher—said you\'re sure to admire their dedication.', true],
                    ['Read pages 80—97. My uncle said your sure to admire they\'re dedication.', false],
                    ['The bird tucked it\'s head under its\' wing.', false],
                    ['There celebrating they\'re victory today.', false],
                ],
            ],
            [
                'name' => 'Prepositional Phrases & Rearrangement: Which option is properly arranged and correctly identifies the prepositional phrase?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Enquiry Letter, Diary, Gratitude, Agreement, Facts/Opinions, Dashes & Service)',
                'solution' => '"My classmate wrote a story during the holidays" has the prepositional phrase "during the holidays".',
                'options' => [
                    ['"My classmate wrote a story during the holidays." — Prepositional phrase: "during the holidays".', true],
                    ['"Wrote my classmate a story holidays." — Prepositional phrase: "wrote".', false],
                    ['"Nisha placed the bouquet." — Prepositional phrase: "Nisha".', false],
                    ['"The dog barked." — Prepositional phrase: "barked".', false],
                ],
            ],
            [
                'name' => 'Perseverance & Service: Which option best explains what true effort and service to the common good mean?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Enquiry Letter, Diary, Gratitude, Agreement, Facts/Opinions, Dashes & Service)',
                'solution' => 'True effort and service mean working steadily without seeking fame, showing compassion, and helping the community thrive.',
                'options' => [
                    ['True effort and service mean working steadily with humility and compassion to help others, even when tasks are hard or nobody is watching.', true],
                    ['Service means helping only when you receive a prize or applause.', false],
                    ['Perseverance means quitting whenever rain or difficulty appears.', false],
                    ['Common good means caring only about your own comfort.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Values and Dispositions, Assessment-1',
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
