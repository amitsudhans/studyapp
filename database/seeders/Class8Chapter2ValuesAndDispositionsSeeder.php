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

class Class8Chapter2ValuesAndDispositionsSeeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("Values and Dispositions, Assessment") under CBSE/NCERT -> Class 8 -> English -> Chapter 2: Values and Dispositions.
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
            .'During a sudden mountain landslide, a small rescue team worked through freezing rain to clear a blocked road leading to an isolated hill village. '
            .'Exhausted yet determined, the volunteers carried emergency medical kits on foot so stranded families could receive care before nightfall. '
            .'Their calm coordination and selfless effort turned a tense crisis into a story of quiet bravery.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'When a young engineer started a community grain bank in her town, she did not seek applause or personal fame. '
            .'Instead, she organised neighbours to share surplus harvest during good seasons so families had food security during lean months. '
            .'Over time, trust grew across the community as people saw how steady cooperation could uplift everyone.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'What natural event blocked the road to the hill village?',
                'description' => $passage1,
                'solution' => 'A sudden mountain landslide blocked the road leading to the isolated hill village.',
                'options' => [
                    ['A sudden mountain landslide', true],
                    ['A forest wildfire', false],
                    ['A summer dust storm', false],
                    ['A dry river drought', false],
                ],
            ],
            [
                'name' => 'How did the volunteers deliver emergency medical kits to the village?',
                'description' => $passage1,
                'solution' => 'They carried the emergency medical kits on foot.',
                'options' => [
                    ['They carried them on foot', true],
                    ['They sent them by express train', false],
                    ['They floated them on paper boats', false],
                    ['They waited for a sunny weekend', false],
                ],
            ],
            [
                'name' => 'What qualities helped the rescue team handle the situation well?',
                'description' => $passage1,
                'solution' => 'Their determination, calm coordination, and selfless effort helped them handle the crisis.',
                'options' => [
                    ['Determination, calm coordination, and selfless effort', true],
                    ['Impatience and loud arguments', false],
                    ['Carelessness and hasty shortcuts', false],
                    ['Waiting indoors for applause', false],
                ],
            ],
            [
                'name' => 'Why was it important to reach the village before nightfall?',
                'description' => $passage1,
                'solution' => 'They wanted stranded families to receive emergency medical care before nightfall.',
                'options' => [
                    ['So stranded families could receive medical care before nightfall', true],
                    ['So volunteers could attend an evening fair', false],
                    ['So photographers could take bright pictures', false],
                    ['So the road could be closed permanently', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: The volunteers worked through _______ rain despite feeling exhausted.',
                'description' => $passage1,
                'solution' => 'The passage states: "a small rescue team worked through freezing rain".',
                'options' => [
                    ['freezing', true],
                    ['warm', false],
                    ['gentle', false],
                    ['golden', false],
                ],
            ],
            [
                'name' => 'True or False: The rescue team abandoned their effort as soon as it started raining.',
                'description' => $passage1,
                'solution' => 'False. They worked through freezing rain despite feeling exhausted.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'What initiative did the young engineer start in her town?',
                'description' => $passage2,
                'solution' => 'She started a community grain bank in her town.',
                'options' => [
                    ['A community grain bank', true],
                    ['A private toy factory', false],
                    ['A weekend cricket league', false],
                    ['A toll bridge across the river', false],
                ],
            ],
            [
                'name' => 'How did the community grain bank help families during lean months?',
                'description' => $passage2,
                'solution' => 'Neighbours shared surplus harvest during good seasons so families had food security during lean months.',
                'options' => [
                    ['Surplus harvest shared in good seasons gave families food security during lean months', true],
                    ['It exported all grain abroad for high profits', false],
                    ['It replaced food with decorative stones', false],
                    ['It locked all grain away until everyone left town', false],
                ],
            ],
            [
                'name' => 'What attitude did the engineer show towards personal recognition?',
                'description' => $passage2,
                'solution' => 'She did not seek applause or personal fame.',
                'options' => [
                    ['She did not seek applause or personal fame', true],
                    ['She demanded statues and awards in the town square', false],
                    ['She refused to work unless newspapers praised her', false],
                    ['She charged high fees for every grain shared', false],
                ],
            ],
            [
                'name' => 'How did the grain bank affect relationships in the town over time?',
                'description' => $passage2,
                'solution' => 'Trust grew across the community as people saw how steady cooperation could uplift everyone.',
                'options' => [
                    ['Trust grew across the community through steady cooperation', true],
                    ['Neighbours stopped talking to each other completely', false],
                    ['Families argued constantly over every bag', false],
                    ['People moved away from the town', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: What is the main message of this passage?',
                'description' => $passage2,
                'solution' => 'Quiet, cooperative action can create lasting community strength.',
                'options' => [
                    ['Quiet, cooperative action can create lasting community strength', true],
                    ['Only large corporations can solve local problems', false],
                    ['Sharing resources always leads to conflict', false],
                    ['Fame is more important than helping neighbours', false],
                ],
            ],
            [
                'name' => 'True or False: The engineer started the grain bank mainly to win public awards.',
                'description' => $passage2,
                'solution' => 'False. She did not seek applause or personal fame.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section B — Grammar & Vocabulary (Q13-Q42)
            [
                'name' => 'Fill in the collective noun: A _______ of ships sailed across the harbour at dawn.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COLLECTIVE NOUNS, OVER- VERBS & WORD PAIRS',
                'solution' => 'A group of ships sailing together is called a "fleet".',
                'options' => [
                    ['fleet', true],
                    ['battalion', false],
                    ['flock', false],
                    ['orchard', false],
                ],
            ],
            [
                'name' => 'Fill in the collective noun: A _______ of fighter jets flew in formation above the parade ground.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COLLECTIVE NOUNS, OVER- VERBS & WORD PAIRS',
                'solution' => 'A military unit of aircraft/fighter jets is called a "squadron".',
                'options' => [
                    ['squadron', true],
                    ['regiment', false],
                    ['bundle', false],
                    ['pride', false],
                ],
            ],
            [
                'name' => 'Choose the right "over-" verb meaning to take and seize control:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COLLECTIVE NOUNS, OVER- VERBS & WORD PAIRS',
                'solution' => '"Overthrow" means to remove a ruler/power from authority or seize control.',
                'options' => [
                    ['overthrow', true],
                    ['overrun', false],
                    ['overhear', false],
                    ['overlook', false],
                ],
            ],
            [
                'name' => 'Choose the right "over-" verb meaning to flood or overpower emotionally:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COLLECTIVE NOUNS, OVER- VERBS & WORD PAIRS',
                'solution' => '"Overwhelm" means to overpower with strong emotion or flood with too much to handle.',
                'options' => [
                    ['overwhelm', true],
                    ['overhear', false],
                    ['overtake', false],
                    ['overstep', false],
                ],
            ],
            [
                'name' => 'Fill in the blank with the noun or verb (advice / advise): Good _______ from mentors helps young learners make wise choices.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COLLECTIVE NOUNS, OVER- VERBS & WORD PAIRS',
                'solution' => '"Advice" (with c) is the noun needed after the adjective "Good".',
                'options' => [
                    ['advice', true],
                    ['advise', false],
                    ['advising', false],
                    ['advisable', false],
                ],
            ],
            [
                'name' => 'Fill in the blank with the noun or verb (practice / practise): She decided to _______ her speech twice before the assembly.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COLLECTIVE NOUNS, OVER- VERBS & WORD PAIRS',
                'solution' => 'In British/Indian English, "practise" (with s) is the verb form used after "to".',
                'options' => [
                    ['practise', true],
                    ['practice', false],
                    ['practical', false],
                    ['practitioner', false],
                ],
            ],
            [
                'name' => 'Fill in the blank with the noun or verb (device / devise): The team worked together to _______ a simple water filter.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COLLECTIVE NOUNS, OVER- VERBS & WORD PAIRS',
                'solution' => '"Devise" (with s) is the verb meaning to invent or plan.',
                'options' => [
                    ['devise', true],
                    ['device', false],
                    ['devices', false],
                    ['dividing', false],
                ],
            ],
            [
                'name' => 'Fill in the blank with the noun or verb (council / counsel): The village _______ met to discuss clean drinking water.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COLLECTIVE NOUNS, OVER- VERBS & WORD PAIRS',
                'solution' => '"Council" refers to an assembly or governing body of people.',
                'options' => [
                    ['council', true],
                    ['counsel', false],
                    ['counselling', false],
                    ['cancelling', false],
                ],
            ],

            // Subject–Verb Agreement, Fact vs. Opinion & Idioms (Q21-Q26)
            [
                'name' => 'Choose the correct verb: A bouquet of fresh lilies _______ on the teacher\'s desk.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SUBJECT–VERB AGREEMENT & FACT VS. OPINION',
                'solution' => 'The head noun is singular ("A bouquet"), so it takes the singular verb "is".',
                'options' => [
                    ['is', true],
                    ['are', false],
                    ['were', false],
                    ['have been', false],
                ],
            ],
            [
                'name' => 'Choose the correct verb: Neither the coach nor the players _______ worried about the rain.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SUBJECT–VERB AGREEMENT & FACT VS. OPINION',
                'solution' => 'With "neither...nor", the verb agrees with the nearer subject ("players", plural), so "were" is correct.',
                'options' => [
                    ['were', true],
                    ['was', false],
                    ['is', false],
                    ['has been', false],
                ],
            ],
            [
                'name' => 'Choose the correct verb: Each of the volunteers _______ a badge this morning.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SUBJECT–VERB AGREEMENT & FACT VS. OPINION',
                'solution' => '"Each" is singular and takes the singular verb "has received".',
                'options' => [
                    ['has received', true],
                    ['have received', false],
                    ['are receiving', false],
                    ['were receiving', false],
                ],
            ],
            [
                'name' => 'Choose the correct verb: Mathematics _______ many interesting patterns to explore.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SUBJECT–VERB AGREEMENT & FACT VS. OPINION',
                'solution' => 'School subjects ending in "-ics" (like Mathematics) are singular and take "offers".',
                'options' => [
                    ['offers', true],
                    ['offer', false],
                    ['are offering', false],
                    ['were offering', false],
                ],
            ],
            [
                'name' => 'Identify as Fact or Opinion: "Major Somnath Sharma was India\'s first recipient of the Param Vir Chakra."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SUBJECT–VERB AGREEMENT & FACT VS. OPINION',
                'solution' => 'This is a verifiable historical record, so it is a Fact.',
                'options' => [
                    ['Fact', true],
                    ['Opinion', false],
                ],
            ],
            [
                'name' => 'Identify as Fact or Opinion: "Helping a stranger is the most rewarding feeling in the world."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SUBJECT–VERB AGREEMENT & FACT VS. OPINION',
                'solution' => 'This expresses a personal feeling or value judgement ("most rewarding"), so it is an Opinion.',
                'options' => [
                    ['Opinion', true],
                    ['Fact', false],
                ],
            ],

            // Dashes, Possessives/Contractions, Prepositional Phrases & Unit Checks (Q27-Q42)
            [
                'name' => 'Which dash is used for a numeric or date span such as 1923–1947 or March 10–14?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: DASHES, POSSESSIVES, PHRASES & UNIT CHECKS',
                'solution' => 'An en dash (–) is used for ranges of numbers, dates, or times.',
                'options' => [
                    ['en dash', true],
                    ['em dash', false],
                    ['semicolon', false],
                    ['apostrophe', false],
                ],
            ],
            [
                'name' => 'Which dash is used within a sentence to add extra information or a shift in thought?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: DASHES, POSSESSIVES, PHRASES & UNIT CHECKS',
                'solution' => 'An em dash (—) sets off extra information, emphasis, or an abrupt shift in thought.',
                'options' => [
                    ['em dash', true],
                    ['en dash', false],
                    ['hyphen', false],
                    ['slash', false],
                ],
            ],
            [
                'name' => 'Choose the right word: _______ important to stand up for what is right.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: DASHES, POSSESSIVES, PHRASES & UNIT CHECKS',
                'solution' => '"It\'s" is the contraction of "It is", which fits the sentence.',
                'options' => [
                    ['It\'s', true],
                    ['Its', false],
                    ['Its\'', false],
                    ['It is\'', false],
                ],
            ],
            [
                'name' => 'Choose the right word: Please carry _______ identity card to the examination hall.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: DASHES, POSSESSIVES, PHRASES & UNIT CHECKS',
                'solution' => '"Your" is the possessive determiner showing belonging.',
                'options' => [
                    ['your', true],
                    ['you\'re', false],
                    ['yours\'', false],
                    ['you', false],
                ],
            ],
            [
                'name' => 'Choose the right word: _______ planning a cleanliness drive this Sunday.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: DASHES, POSSESSIVES, PHRASES & UNIT CHECKS',
                'solution' => '"They\'re" is the contraction of "They are".',
                'options' => [
                    ['They\'re', true],
                    ['Their', false],
                    ['There', false],
                    ['Theirs', false],
                ],
            ],
            [
                'name' => 'Complete with a prepositional phrase: The children played happily _______.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: DASHES, POSSESSIVES, PHRASES & UNIT CHECKS',
                'solution' => '"In the sunlit park" begins with the preposition "in" and functions as a prepositional phrase of place.',
                'options' => [
                    ['in the sunlit park', true],
                    ['and laughed loudly', false],
                    ['yesterday morning early', false],
                    ['because they finished', false],
                ],
            ],
            [
                'name' => 'Rearrange into a meaningful sentence: the strangers / barked / at / dog / loudly / the',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: DASHES, POSSESSIVES, PHRASES & UNIT CHECKS',
                'solution' => 'The natural word order is: "The dog barked loudly at the strangers."',
                'options' => [
                    ['The dog barked loudly at the strangers.', true],
                    ['The strangers barked at the dog loudly.', false],
                    ['Loudly at the dog barked the strangers.', false],
                    ['Barked the dog at loudly the strangers.', false],
                ],
            ],
            [
                'name' => 'Match the idiom "lend a hand" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: DASHES, POSSESSIVES, PHRASES & UNIT CHECKS',
                'solution' => '"Lend a hand" means to help or assist somebody.',
                'options' => [
                    ['to help somebody', true],
                    ['to clap loudly', false],
                    ['to borrow a glove', false],
                    ['to wave goodbye', false],
                ],
            ],
            [
                'name' => 'Replace "lest" in "Hold the railing lest you slip" with an equivalent phrase:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: DASHES, POSSESSIVES, PHRASES & UNIT CHECKS',
                'solution' => '"Lest" means "for fear that / just in case" something bad happens.',
                'options' => [
                    ['just in case', true],
                    ['although', false],
                    ['moreover', false],
                    ['because of', false],
                ],
            ],
            [
                'name' => 'In "A Tale of Valour", which battle is associated with Major Somnath Sharma?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: DASHES, POSSESSIVES, PHRASES & UNIT CHECKS',
                'solution' => 'Major Somnath Sharma displayed extraordinary bravery during the Battle of Badgam (November 1947).',
                'options' => [
                    ['Battle of Badgam', true],
                    ['Battle of Plassey', false],
                    ['Battle of Panipat', false],
                    ['Battle of Buxar', false],
                ],
            ],
            [
                'name' => 'Which regiment\'s D Company did Major Somnath Sharma command at Badgam?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: DASHES, POSSESSIVES, PHRASES & UNIT CHECKS',
                'solution' => 'He commanded D Company of the 4th Battalion, Kumaon Regiment.',
                'options' => [
                    ['4th Battalion, Kumaon Regiment', true],
                    ['Garhwal Rifles', false],
                    ['Maratha Light Infantry', false],
                    ['Rajputana Rifles', false],
                ],
            ],
            [
                'name' => 'Who wrote the poem "Somebody\'s Mother"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: DASHES, POSSESSIVES, PHRASES & UNIT CHECKS',
                'solution' => 'Mary Dow Brine wrote the classic poem "Somebody\'s Mother".',
                'options' => [
                    ['Mary Dow Brine', true],
                    ['Ralph Waldo Emerson', false],
                    ['Rabindranath Tagore', false],
                    ['Sarojini Naidu', false],
                ],
            ],
            [
                'name' => 'In "Verghese Kurien: I Too Had a Dream", which revolution is Dr. Verghese Kurien closely associated with?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: DASHES, POSSESSIVES, PHRASES & UNIT CHECKS',
                'solution' => 'Dr. Verghese Kurien is celebrated as the Father of the White Revolution (Operation Flood) in India.',
                'options' => [
                    ['White Revolution', true],
                    ['Green Revolution', false],
                    ['Blue Revolution', false],
                    ['Industrial Revolution', false],
                ],
            ],
            [
                'name' => 'What does "integrity" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: DASHES, POSSESSIVES, PHRASES & UNIT CHECKS',
                'solution' => '"Integrity" means honesty and having strong, consistent moral principles.',
                'options' => [
                    ['Honesty and strong moral principles', true],
                    ['Sudden anger and impatience', false],
                    ['Boasting about personal wealth', false],
                    ['Avoiding difficult duties', false],
                ],
            ],
            [
                'name' => 'What does "poise" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: DASHES, POSSESSIVES, PHRASES & UNIT CHECKS',
                'solution' => '"Poise" means a calm, graceful, and self-confident manner.',
                'options' => [
                    ['Calm and confident manner', true],
                    ['Loud shouting in a crowd', false],
                    ['Careless rushing', false],
                    ['Deep sadness', false],
                ],
            ],
            [
                'name' => 'What does "fleeting" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: DASHES, POSSESSIVES, PHRASES & UNIT CHECKS',
                'solution' => '"Fleeting" means lasting for a very short time; momentary.',
                'options' => [
                    ['Momentary or short-lived', true],
                    ['Permanent and heavy', false],
                    ['Loud and continuous', false],
                    ['Deeply rooted', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'Letter of Enquiry: Which option includes the key enquiry details for a Grade 8 visit to a War Memorial or Science Museum?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Enquiry Letter, Diary, Gratitude, Grammar, Dashes & Values)',
                'solution' => 'A formal letter of enquiry politely asks about available dates, tour duration, entry fees, and visitor rules.',
                'options' => [
                    ['Respected Sir/Madam, Kindly share available dates in January, tour duration, student entry fees, and safety rules for a Grade 8 visit of 40 students.', true],
                    ['Hey Museum, We are coming tomorrow morning with 100 kids!', false],
                    ['Dear Diary, Today we visited the museum and saw old uniforms.', false],
                    ['Dates, fees, rules.', false],
                ],
            ],
            [
                'name' => 'Diary Entry: Which option best captures a diary entry about helping someone, including time/place, reaction, and feelings?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Enquiry Letter, Diary, Gratitude, Grammar, Dashes & Values)',
                'solution' => 'A strong diary entry states time/place, describes the helpful act, notes the other person\'s reaction, and shares personal feelings.',
                'options' => [
                    ['9:00 PM — Dear Diary, This afternoon near the bus stop, I helped an elderly neighbour carry her groceries. Her warm smile made me feel genuinely happy.', true],
                    ['To The Principal, Please grant me leave for two days.', false],
                    ['Helping people is a verb phrase.', false],
                    ['Groceries: rice, dal, apples.', false],
                ],
            ],
            [
                'name' => 'Gratitude Note: Which option is the most thoughtful thank-you note to a parent, grandparent, or mentor stating two ways to help regularly?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Enquiry Letter, Diary, Gratitude, Grammar, Dashes & Values)',
                'solution' => 'A meaningful gratitude note thanks them for the values taught and commits to specific helpful actions.',
                'options' => [
                    ['Dear Grandmother, Thank you for teaching me honesty and patience. I will help you by watering your plants each morning and reading the newspaper to you.', true],
                    ['Dear Mentor, Thanks for nothing, see you next year.', false],
                    ['NOTICE: All students must bring their badges.', false],
                    ['Values are important for everyone.', false],
                ],
            ],
            [
                'name' => 'Subject–Verb Agreement Correction: Which option correctly fixes common subject–verb agreement errors?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Enquiry Letter, Diary, Gratitude, Grammar, Dashes & Values)',
                'solution' => '"A group of students is...", "Each of the books has...", and "Neither the teacher nor the pupils are..." are all grammatically accurate.',
                'options' => [
                    ['A group of students is waiting outside. Each of the books has a neat cover. Neither the coach nor the players are late.', true],
                    ['A group of students are waiting outside. Each of the books have a cover.', false],
                    ['Mathematics offer many patterns. A bouquet of lilies are on the desk.', false],
                    ['Each of the volunteers have received a badge.', false],
                ],
            ],
            [
                'name' => 'Fact vs. Opinion Pairs: Which option accurately presents one factual statement and one opinion statement on service or teamwork?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Enquiry Letter, Diary, Gratitude, Grammar, Dashes & Values)',
                'solution' => 'Dr. Kurien\'s role in Operation Flood is a verifiable fact, whereas calling teamwork the "best" way to enjoy school is an opinion.',
                'options' => [
                    ['Fact: Dr. Verghese Kurien led Operation Flood in India. | Opinion: Working in a team is the most enjoyable part of school.', true],
                    ['Fact: Helping others is the greatest feeling ever. | Opinion: Water boils at 100 degrees Celsius.', false],
                    ['Fact: Blue is prettier than green. | Opinion: India became independent in 1947.', false],
                    ['Both statements are just guesses.', false],
                ],
            ],
            [
                'name' => 'Dashes & Possessives/Contractions: Which option uses an en dash or em dash and its/it\'s, your/you\'re, or their/they\'re accurately?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Enquiry Letter, Diary, Gratitude, Grammar, Dashes & Values)',
                'solution' => 'The date span uses an en dash (10–12), the aside uses an em dash (—), and "It\'s", "your", and "They\'re" are used accurately.',
                'options' => [
                    ['The camp runs May 10–12. It\'s vital to bring your badge—especially on day one. They\'re excited to start!', true],
                    ['Its vital to bring you\'re badge. Their excited to start!', false],
                    ['The camp runs May 10—12 and it\'s door lost its\' key.', false],
                    ['You\'re bag is over they\'re near their\'s bench.', false],
                ],
            ],
            [
                'name' => 'Prepositional Phrases: Which option uses clear prepositional phrases of place, time, and manner?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Enquiry Letter, Diary, Gratitude, Grammar, Dashes & Values)',
                'solution' => '"In the courtyard" (place), "at sunrise" (time), and "with great care" (manner) are all prepositional phrases.',
                'options' => [
                    ['The volunteers gathered in the courtyard (place) at sunrise (time) and packed the kits with great care (manner).', true],
                    ['The volunteers ran quickly and shouted loudly.', false],
                    ['Because it rained, we stayed.', false],
                    ['A fleet of ships.', false],
                ],
            ],
            [
                'name' => 'Applying Values in Daily Life: Which option best explains how students can practice courage, empathy, or integrity every day?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Enquiry Letter, Diary, Gratitude, Grammar, Dashes & Values)',
                'solution' => 'Students practice these values by speaking truthfully, standing up against unfairness, and helping classmates or neighbours in need.',
                'options' => [
                    ['Students can practice integrity by admitting mistakes honestly, empathy by helping struggling classmates, and courage by standing up against unfairness.', true],
                    ['Values are only for soldiers on battlefields, not for students.', false],
                    ['Being honest is unnecessary if nobody is watching.', false],
                    ['Empathy means ignoring someone who needs help.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Values and Dispositions, Assessment',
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
