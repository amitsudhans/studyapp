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

class Class7Chapter4TravelAndAdventureSeeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("Travel and Adventure, Assessment") under CBSE/NCERT -> Class 7 -> English -> Chapter 4: Travel and Adventure.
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
                'name' => 'Chapter 4: Travel and Adventure',
                'subject_id' => $subject->id,
                'standard_id' => $standard->id,
            ],
            ['syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (Questions 1–6)\n"
            .'Rohan waited beside the stone bridge near the edge of the orchard as afternoon shadows stretched across the grass. '
            .'Soon he heard a low rumble along the track and saw the express train rush past, sending a brief breeze through the mango leaves before fading into the distance. '
            .'Walking back toward the small gatehouse, Rohan chatted with the caretaker about the night birds and the quiet rhythm of life away from busy roads.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'After injuring her ankle during a school athletic meet, Kavita spent weeks doing careful balance exercises and setting small daily goals. '
            .'Once she regained strength, she joined a local trekking club and practiced climbing rocky slopes step by step under her coach\'s guidance. '
            .'Reaching the ridge at sunrise filled her with quiet pride, showing how patience and steady effort turn a tough setback into a meaningful milestone.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'Where did Rohan wait as afternoon shadows stretched across the grass?',
                'description' => $passage1,
                'solution' => 'Rohan waited beside the stone bridge near the edge of the orchard.',
                'options' => [
                    ['Beside the stone bridge near the edge of the orchard', true],
                    ['Inside a crowded city bus terminal', false],
                    ['At the top of a snowy mountain ridge', false],
                    ['In the middle of a busy highway', false],
                ],
            ],
            [
                'name' => 'What sign told Rohan that the express train was coming?',
                'description' => $passage1,
                'solution' => 'Soon he heard a low rumble along the track before seeing the express train rush past.',
                'options' => [
                    ['He heard a low rumble along the track', true],
                    ['A loudspeaker announced the arrival', false],
                    ['The caretaker waved a red lantern', false],
                    ['Drops of rain began to fall', false],
                ],
            ],
            [
                'name' => 'What happened to the mango leaves as the train rushed past?',
                'description' => $passage1,
                'solution' => 'The rushing train sent a brief breeze through the mango leaves.',
                'options' => [
                    ['A brief breeze passed through them', true],
                    ['All of them turned bright yellow at once', false],
                    ['They froze solid in the cold air', false],
                    ['Heavy hailstones knocked them down', false],
                ],
            ],
            [
                'name' => 'Who did Rohan chat with near the gatehouse, and what did they talk about?',
                'description' => $passage1,
                'solution' => 'Rohan chatted with the caretaker about the night birds and the quiet rhythm of life away from busy roads.',
                'options' => [
                    ['The caretaker, about night birds and the quiet rhythm of life away from busy roads', true],
                    ['A train driver, about fixing broken engines', false],
                    ['His classmates, about upcoming maths homework', false],
                    ['A shopkeeper, about buying fresh mangoes', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Rohan walked back toward the small _______ after the train faded into the distance.',
                'description' => $passage1,
                'solution' => 'The passage states: "Walking back toward the small gatehouse".',
                'options' => [
                    ['gatehouse', true],
                    ['lighthouse', false],
                    ['boathouse', false],
                    ['greenhouse', false],
                ],
            ],
            [
                'name' => 'True or False: The train stopped at the stone bridge so Rohan could climb inside.',
                'description' => $passage1,
                'solution' => 'False. The express train rushed past without stopping and faded into the distance.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'How did Kavita injure her ankle?',
                'description' => $passage2,
                'solution' => 'Kavita injured her ankle during a school athletic meet.',
                'options' => [
                    ['During a school athletic meet', true],
                    ['While cycling down a steep hill', false],
                    ['During a summer train journey', false],
                    ['While painting in the art room', false],
                ],
            ],
            [
                'name' => 'What did Kavita do during her recovery weeks?',
                'description' => $passage2,
                'solution' => 'She spent weeks doing careful balance exercises and setting small daily goals.',
                'options' => [
                    ['Careful balance exercises and setting small daily goals', true],
                    ['Running marathons every morning without rest', false],
                    ['Staying indoors and giving up all sports', false],
                    ['Climbing icy cliffs without any equipment', false],
                ],
            ],
            [
                'name' => 'How did Kavita prepare for climbing rocky slopes once she regained strength?',
                'description' => $passage2,
                'solution' => 'She joined a local trekking club and practiced climbing rocky slopes step by step under her coach\'s guidance.',
                'options' => [
                    ['She joined a trekking club and practiced step by step under her coach\'s guidance', true],
                    ['She walked alone at midnight without telling anyone', false],
                    ['She skipped training and took a cable car instead', false],
                    ['She only read travel magazines at home', false],
                ],
            ],
            [
                'name' => 'How did Kavita feel when she reached the ridge at sunrise?',
                'description' => $passage2,
                'solution' => 'Reaching the ridge at sunrise filled her with quiet pride.',
                'options' => [
                    ['Filled with quiet pride', true],
                    ['Deeply disappointed and angry', false],
                    ['Bored and eager to go back to sleep', false],
                    ['Frightened of the morning sunlight', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: What message does Kavita\'s story highlight?',
                'description' => $passage2,
                'solution' => 'Kavita\'s story shows that patience, training, and steady effort help overcome setbacks.',
                'options' => [
                    ['Patience, training, and steady effort help overcome setbacks', true],
                    ['You should quit practicing as soon as a task feels difficult', false],
                    ['Reaching a hilltop requires no preparation at all', false],
                    ['Injuries mean you can never enjoy outdoor activities again', false],
                ],
            ],
            [
                'name' => 'True or False: Kavita climbed the rocky slopes without any guidance or practice.',
                'description' => $passage2,
                'solution' => 'False. She practiced climbing step by step under her coach\'s guidance.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section B — Grammar & Vocabulary (Q13-Q42)
            [
                'name' => 'Match the sound word for a soft, low, dry sound made by leaves or paper: _______',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SOUND WORDS & PAST HABITS (WOULD / USED TO)',
                'solution' => '"Rustle" is the soft, dry sound made by leaves, paper, or cloth moving.',
                'options' => [
                    ['rustle', true],
                    ['puffing', false],
                    ['yelling', false],
                    ['bawling', false],
                ],
            ],
            [
                'name' => 'Match the sound word for a repeated series of short high sounds made by birds or monkeys: _______',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SOUND WORDS & PAST HABITS (WOULD / USED TO)',
                'solution' => '"Chatter" describes quick, repeated high sounds made by birds or monkeys.',
                'options' => [
                    ['chatter', true],
                    ['creaking', false],
                    ['rumble', false],
                    ['hiss', false],
                ],
            ],
            [
                'name' => 'Choose the word for crying softly in a low, broken voice: _______',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SOUND WORDS & PAST HABITS (WOULD / USED TO)',
                'solution' => '"Whimpering" means crying softly with low, broken sounds.',
                'options' => [
                    ['whimpering', true],
                    ['yelling', false],
                    ['cheering', false],
                    ['puffing', false],
                ],
            ],
            [
                'name' => 'Choose the word for shouting loudly, often in anger or excitement: _______',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SOUND WORDS & PAST HABITS (WOULD / USED TO)',
                'solution' => '"Yelling" means shouting loudly.',
                'options' => [
                    ['yelling', true],
                    ['whimpering', false],
                    ['rustling', false],
                    ['humming', false],
                ],
            ],
            [
                'name' => 'Fill in used to or would with (live): When I was younger, we _______ in a quiet town near the hills.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SOUND WORDS & PAST HABITS (WOULD / USED TO)',
                'solution' => 'For a past state (living somewhere), use "used to live", not "would live".',
                'options' => [
                    ['used to live', true],
                    ['would living', false],
                    ['use to lived', false],
                    ['will used to live', false],
                ],
            ],
            [
                'name' => 'Fill in used to or would with (visit): Every summer, my cousins and I _______ our grandparents\' farm.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SOUND WORDS & PAST HABITS (WOULD / USED TO)',
                'solution' => 'For repeated past actions ("Every summer"), "would visit" (or "used to visit") fits; "would visit" is the standard action choice here.',
                'options' => [
                    ['would visit', true],
                    ['used to visiting', false],
                    ['would visited', false],
                    ['are visiting', false],
                ],
            ],
            [
                'name' => 'Complete the sentence: In the evenings, Grandfather _______ tell us adventurous stories.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SOUND WORDS & PAST HABITS (WOULD / USED TO)',
                'solution' => '"Would" is used for repeated habitual actions in the past, especially in storytelling.',
                'options' => [
                    ['would', true],
                    ['used', false],
                    ['using to', false],
                    ['will', false],
                ],
            ],
            [
                'name' => 'Complete the sentence: I _______ eat spicy snacks as a child, though I rarely do now.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SOUND WORDS & PAST HABITS (WOULD / USED TO)',
                'solution' => '"Used to" expresses a past habit that is no longer true.',
                'options' => [
                    ['used to', true],
                    ['would to', false],
                    ['use', false],
                    ['am used', false],
                ],
            ],

            // Colons, Semicolons, Parts of Speech & Articles (Q21-Q26)
            [
                'name' => 'Where should a colon (:) be placed in this sentence? "Pack these items for the trek water bottle, cap, and notebook."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COLONS, SEMICOLONS, PARTS OF SPEECH & ARTICLES',
                'solution' => 'A colon introduces the list, so it belongs after "trek": "...for the trek: water bottle, cap, and notebook."',
                'options' => [
                    ['After "trek"', true],
                    ['After "Pack"', false],
                    ['After "cap"', false],
                    ['After "notebook"', false],
                ],
            ],
            [
                'name' => 'Where should a semicolon (;) be placed in this sentence? "The path was steep the view from the top was worth it."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COLONS, SEMICOLONS, PARTS OF SPEECH & ARTICLES',
                'solution' => 'A semicolon joins two closely related independent clauses: "The path was steep; the view from the top was worth it."',
                'options' => [
                    ['Between "steep" and "the view"', true],
                    ['Between "path" and "was"', false],
                    ['Between "from" and "the"', false],
                    ['At the very end after "it"', false],
                ],
            ],
            [
                'name' => 'Complete the word family row for "inspire" (Noun / Adjective):',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COLONS, SEMICOLONS, PARTS OF SPEECH & ARTICLES',
                'solution' => 'The noun form of "inspire" is "inspiration", and the adjective form is "inspiring" (or "inspirational").',
                'options' => [
                    ['inspiration / inspiring', true],
                    ['inspires / inspiredly', false],
                    ['inspiringly / inspire', false],
                    ['inspirated / inspirationly', false],
                ],
            ],
            [
                'name' => 'Complete the word family row for "determine" (Noun / Adverb):',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COLONS, SEMICOLONS, PARTS OF SPEECH & ARTICLES',
                'solution' => 'The noun form of "determine" is "determination", and the adverb form is "determinedly".',
                'options' => [
                    ['determination / determinedly', true],
                    ['determines / determining', false],
                    ['determined / determine', false],
                    ['determinate / determination', false],
                ],
            ],
            [
                'name' => 'Fill in a, an, or the: We took _______ exciting trip to _______ hill station last month.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COLONS, SEMICOLONS, PARTS OF SPEECH & ARTICLES',
                'solution' => 'Use "an" before the vowel sound in "exciting", and "a" before the consonant sound in "hill".',
                'options' => [
                    ['an / a', true],
                    ['a / an', false],
                    ['the / an', false],
                    ['an / an', false],
                ],
            ],
            [
                'name' => 'Fill in a, an, or the: _______ guide showed us _______ hidden path through the trees.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COLONS, SEMICOLONS, PARTS OF SPEECH & ARTICLES',
                'solution' => 'Use "The" for a specific known guide and "a" for one hidden path mentioned for the first time.',
                'options' => [
                    ['The / a', true],
                    ['An / the', false],
                    ['A / an', false],
                    ['An / an', false],
                ],
            ],

            // Extra Grammar, Poetry & Adventure Checks (Q27-Q42)
            [
                'name' => 'Which word uses a soft \'c\' (/s/) sound?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PHONICS, POETRY & ADVENTURE',
                'solution' => 'In "circle", the first "c" has a soft /s/ sound (followed by "i"), whereas "cable" has a hard /k/ sound.',
                'options' => [
                    ['circle', true],
                    ['cable', false],
                    ['camp', false],
                    ['climb', false],
                ],
            ],
            [
                'name' => 'Which word uses a hard \'c\' (/k/) sound?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PHONICS, POETRY & ADVENTURE',
                'solution' => 'In "concert", the first "c" has a hard /k/ sound (followed by "o"), whereas "cell" has a soft /s/ sound.',
                'options' => [
                    ['concert', true],
                    ['cell', false],
                    ['city', false],
                    ['cinder', false],
                ],
            ],
            [
                'name' => 'In Edna St. Vincent Millay\'s poem "Travel", what sound does the speaker hear during the day?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PHONICS, POETRY & ADVENTURE',
                'solution' => 'In "Travel", there isn\'t a train goes by, "But I hear its whistle shrieking."',
                'options' => [
                    ['The train\'s whistle shrieking', true],
                    ['A ship\'s horn across the sea', false],
                    ['Church bells ringing at noon', false],
                    ['Thunderstorms over the valley', false],
                ],
            ],
            [
                'name' => 'In the poem "Travel", what does the speaker see on the night sky?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PHONICS, POETRY & ADVENTURE',
                'solution' => 'The speaker sees the night sky "red with its cinders" ("cinders red").',
                'options' => [
                    ['Cinders red', true],
                    ['Bright snow', false],
                    ['Green comets', false],
                    ['Paper lanterns', false],
                ],
            ],
            [
                'name' => 'Which Indian hill railway is a UNESCO World Heritage Site?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PHONICS, POETRY & ADVENTURE',
                'solution' => 'The Darjeeling Himalayan Railway (part of the Mountain Railways of India) is a UNESCO World Heritage Site.',
                'options' => [
                    ['Darjeeling Himalayan Railway', true],
                    ['Konkan Railway', false],
                    ['Delhi Metro', false],
                    ['Mumbai Suburban Railway', false],
                ],
            ],
            [
                'name' => 'Which tunnel runs 9.02 km under the Rohtang Pass?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PHONICS, POETRY & ADVENTURE',
                'solution' => 'The Atal Tunnel in Himachal Pradesh runs 9.02 km under the Rohtang Pass.',
                'options' => [
                    ['Atal Tunnel', true],
                    ['Seikan Tunnel', false],
                    ['Channel Tunnel', false],
                    ['Gotthard Tunnel', false],
                ],
            ],
            [
                'name' => 'Choose the correct article: He waited for _______ hour before the bus arrived.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PHONICS, POETRY & ADVENTURE',
                'solution' => '"Hour" begins with a silent "h" and a vowel sound, so "an" is correct.',
                'options' => [
                    ['an', true],
                    ['a', false],
                    ['the', false],
                    ['no article', false],
                ],
            ],
            [
                'name' => 'Choose the correct article: _______ Ganga is an important river in northern India.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PHONICS, POETRY & ADVENTURE',
                'solution' => 'Names of rivers take the definite article "The".',
                'options' => [
                    ['The', true],
                    ['A', false],
                    ['An', false],
                    ['No article', false],
                ],
            ],
            [
                'name' => 'Which word means the ability to recover quickly from a difficulty?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PHONICS, POETRY & ADVENTURE',
                'solution' => '"Resilience" means the capacity to bounce back and recover quickly from difficulties.',
                'options' => [
                    ['resilience', true],
                    ['adversity', false],
                    ['hesitation', false],
                    ['carelessness', false],
                ],
            ],
            [
                'name' => 'Which word means an earnest attempt to do something?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PHONICS, POETRY & ADVENTURE',
                'solution' => '"Endeavour" means a serious effort or attempt to achieve something.',
                'options' => [
                    ['endeavour', true],
                    ['range', false],
                    ['shadow', false],
                    ['pause', false],
                ],
            ],
            [
                'name' => 'Fill in the sound word: The wind made the old wooden door _______ softly.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PHONICS, POETRY & ADVENTURE',
                'solution' => 'Old wooden doors make a "creak" sound when moved by the wind.',
                'options' => [
                    ['creak', true],
                    ['hiss', false],
                    ['splash', false],
                    ['chirp', false],
                ],
            ],
            [
                'name' => 'Fill in the sound word: The kettle began _______ steam on the stove.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PHONICS, POETRY & ADVENTURE',
                'solution' => '"Puffing" describes releasing bursts of steam or smoke.',
                'options' => [
                    ['puffing', true],
                    ['bawling', false],
                    ['clanging', false],
                    ['barking', false],
                ],
            ],
            [
                'name' => 'Identify the rhyme scheme of a stanza where alternating lines rhyme (away / day, by / shrieking):',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PHONICS, POETRY & ADVENTURE',
                'solution' => 'When alternating lines (1 & 3, or 2 & 4) rhyme, the pattern is ABAB.',
                'options' => [
                    ['ABAB', true],
                    ['AABB', false],
                    ['AAAA', false],
                    ['ABCD', false],
                ],
            ],
            [
                'name' => 'What does a diamante poem look like in shape?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PHONICS, POETRY & ADVENTURE',
                'solution' => 'A diamante poem is a seven-line poem arranged in the shape of a diamond.',
                'options' => [
                    ['A diamond', true],
                    ['A square', false],
                    ['A circle', false],
                    ['A triangle', false],
                ],
            ],
            [
                'name' => 'In a formal letter, which part states the purpose of writing in one short line?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PHONICS, POETRY & ADVENTURE',
                'solution' => 'The "Subject" line states the main purpose of a formal letter briefly.',
                'options' => [
                    ['Subject', true],
                    ['Complimentary close', false],
                    ['Signature', false],
                    ['Date', false],
                ],
            ],
            [
                'name' => 'What is the date of the first passenger train in Indian rail history?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PHONICS, POETRY & ADVENTURE',
                'solution' => 'India\'s first passenger train ran on 16 April 1853 between Bori Bunder (Mumbai) and Thane.',
                'options' => [
                    ['16 April 1853', true],
                    ['15 February 2019', false],
                    ['26 January 1950', false],
                    ['15 August 1947', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'Descriptive Paragraph: Which option best describes a train journey with sights, sounds, and feelings?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Description, Formal Letter, Diamante Poem, Character, Grammar & Courage)',
                'solution' => 'A vivid descriptive paragraph includes visual sights, train/passenger sounds, and personal feelings.',
                'options' => [
                    ['As the train rattled rhythmically, green fields and rivers flashed past my window. Vendors called out cheerfully while I felt thrilled by the journey ahead.', true],
                    ['Trains are long metal boxes. I sat in a seat and looked at my shoes.', false],
                    ['Respected Sir, Please grant me leave for two days.', false],
                    ['Item 1: Ticket, Item 2: Suitcase, Item 3: Water.', false],
                ],
            ],
            [
                'name' => 'Formal Letter: Which option shows the most appropriate subject, salutation, and request for a Grade 7 excursion?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Description, Formal Letter, Diamante Poem, Character, Grammar & Courage)',
                'solution' => 'A formal letter includes a clear Subject, polite salutation, purpose, and respectful sign-off.',
                'options' => [
                    ['Subject: Request for Class 7 Excursion — Respected Madam, We kindly request permission for an educational trip to the hills with teachers. Yours obediently, Class 7.', true],
                    ['Hey Principal, Let us skip all classes tomorrow and go to a hill station!', false],
                    ['Dear Diary, Today we talked about going on a school picnic.', false],
                    ['No subject, no salutation, just a list of snacks.', false],
                ],
            ],
            [
                'name' => 'Diamante Poem: Which option follows the seven-line diamante structure connecting Reading (top) and Adventure (bottom)?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Description, Formal Letter, Diamante Poem, Character, Grammar & Courage)',
                'solution' => 'A diamante poem moves from one noun (Reading) through adjectives, -ing participles, and a 4-noun bridge to the second noun (Adventure).',
                'options' => [
                    ['Reading / Quiet, curious / Exploring, imagining, learning / Books, maps, trails, peaks / Climbing, discovering, daring / Bold, thrilling / Adventure', true],
                    ['Reading is fun and adventure is nice too, so let us read every day.', false],
                    ['1. Read a book. 2. Pack a bag. 3. Walk outside.', false],
                    ['Adventure / Adventure / Adventure / Adventure', false],
                ],
            ],
            [
                'name' => 'Character Description: Which option gives the best description of a character from a journey or story?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Description, Formal Letter, Diamante Poem, Character, Grammar & Courage)',
                'solution' => 'A strong character description covers appearance, actions, personality, and a memorable moment.',
                'options' => [
                    ['The gatehouse watchman wore a neat khaki coat and carried a brass lamp. Always calm and kind, he once guided a lost fawn safely back to the forest.', true],
                    ['He was a person who stood somewhere and did nothing at all.', false],
                    ['The mountain was tall and covered in grey stones.', false],
                    ['Trains arrive at platforms on scheduled timings.', false],
                ],
            ],
            [
                'name' => 'Past Habits (would & used to): Which option uses "used to" for a past state/habit and "would" for repeated past actions?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Description, Formal Letter, Diamante Poem, Character, Grammar & Courage)',
                'solution' => '"Used to live" describes a past state, while "would wake" and "would walk" describe repeated past actions.',
                'options' => [
                    ['We used to live near a small railway station. Every Sunday, my grandfather and I would wake up early and would walk down to watch the morning train.', true],
                    ['We would living near a station and use to walk yesterday.', false],
                    ['We used to waking early and would lived in the hills.', false],
                    ['Grandfather will used to tell stories every night.', false],
                ],
            ],
            [
                'name' => 'Colons & Semicolons: Which option uses a colon (:) to introduce a list and a semicolon (;) to join two related clauses?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Description, Formal Letter, Diamante Poem, Character, Grammar & Courage)',
                'solution' => 'A colon introduces the list after "essentials:", and a semicolon joins the two independent clauses cleanly.',
                'options' => [
                    ['Bring three essentials: a torch, a map, and a compass. The trail looked steep; however, the sunrise view rewarded every step.', true],
                    ['Bring: three essentials a torch, a map, and a compass.', false],
                    ['The trail looked steep: and we walked; slowly.', false],
                    ['Pack; water, snacks, and a cap for the trip:', false],
                ],
            ],
            [
                'name' => 'Articles (a, an, the): Which option uses "a", "an", and "the" accurately in sentences about an outdoor adventure?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Description, Formal Letter, Diamante Poem, Character, Grammar & Courage)',
                'solution' => '"An early train", "a narrow trail", and "the summit" all apply indefinite and definite articles correctly.',
                'options' => [
                    ['We boarded an early train to the hills. Our guide showed us a narrow trail, and we reached the summit before noon.', true],
                    ['We boarded a early train to an hills and saw an summit.', false],
                    ['An guide showed us an narrow trail through a Alps.', false],
                    ['She waited for a hour near an station.', false],
                ],
            ],
            [
                'name' => 'Courage, Goals & Adventure: Which option best explains how clear goals and determination help achieve difficult adventures?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Description, Formal Letter, Diamante Poem, Character, Grammar & Courage)',
                'solution' => 'Setting clear goals gives direction, while determination and steady effort help overcome obstacles on any difficult journey.',
                'options' => [
                    ['Clear goals give us direction step by step. When challenges appear, determination keeps us steady until we reach the summit.', true],
                    ['Adventures require no planning, goals, or effort at all.', false],
                    ['Giving up at the first obstacle is the safest way to climb a peak.', false],
                    ['Only luck matters when people set out on a difficult journey.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Travel and Adventure, Assessment',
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
