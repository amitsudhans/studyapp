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

class Class7Chapter4TravelAndAdventureAssessment1Seeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("Travel and Adventure, Assessment-1") under CBSE/NCERT -> Class 7 -> English -> Chapter 4: Travel and Adventure.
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
            .'Early one misty morning, Tara and her grandfather walked along the forest trail toward a quiet tunnel where the morning train passed every day. '
            .'Before the train arrived, they watched sunlight filter through tall trees and listened to birds calling from the branches. '
            .'When the engine thundered past with a bright headlight, Tara waved happily while her grandfather smiled at her excitement.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'Nikhil dreamed of completing a long hill trek despite feeling nervous about steep paths at first. '
            .'He trained regularly by walking uphill with a light pack and learning basic safety rules from experienced hikers. '
            .'By the time he stood beside the mountain cairn at the summit, his nervousness had given way to calm confidence and joy.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'When and with whom did Tara walk along the forest trail?',
                'description' => $passage1,
                'solution' => 'Tara walked along the forest trail early one misty morning with her grandfather.',
                'options' => [
                    ['Early one misty morning, with her grandfather', true],
                    ['Late at night, with her classmates', false],
                    ['In the middle of a rainy afternoon, alone', false],
                    ['At noon during summer break, with her cousin', false],
                ],
            ],
            [
                'name' => 'Where were Tara and her grandfather heading?',
                'description' => $passage1,
                'solution' => 'They walked toward a quiet tunnel where the morning train passed every day.',
                'options' => [
                    ['Toward a quiet tunnel where the morning train passed', true],
                    ['Toward a busy harbour by the sea', false],
                    ['Toward a city shopping centre', false],
                    ['Toward a sandy desert camp', false],
                ],
            ],
            [
                'name' => 'What did they see and hear before the train arrived?',
                'description' => $passage1,
                'solution' => 'They watched sunlight filter through tall trees and listened to birds calling from the branches.',
                'options' => [
                    ['Sunlight filtering through tall trees and birds calling from the branches', true],
                    ['Heavy traffic horns and bright streetlamps', false],
                    ['Snowflakes falling on frozen rooftops', false],
                    ['Boats sailing across a stormy lake', false],
                ],
            ],
            [
                'name' => 'What happened when the engine passed by?',
                'description' => $passage1,
                'solution' => 'When the engine thundered past with a bright headlight, Tara waved happily while her grandfather smiled.',
                'options' => [
                    ['Tara waved happily while her grandfather smiled at her excitement', true],
                    ['They ran away from the tunnel in fear', false],
                    ['The train stopped and picked up fallen branches', false],
                    ['Tara fell asleep on a wooden bench', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Tara _______ happily when the engine thundered past with a bright headlight.',
                'description' => $passage1,
                'solution' => 'The passage states: "Tara waved happily while her grandfather smiled at her excitement."',
                'options' => [
                    ['waved', true],
                    ['frowned', false],
                    ['slept', false],
                    ['hid', false],
                ],
            ],
            [
                'name' => 'True or False: The forest trail was completely dark at noon when Tara and her grandfather walked there.',
                'description' => $passage1,
                'solution' => 'False. They walked early one misty morning and watched sunlight filter through tall trees.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'What did Nikhil dream of doing, and what made him nervous at first?',
                'description' => $passage2,
                'solution' => 'Nikhil dreamed of completing a long hill trek, and steep paths made him nervous at first.',
                'options' => [
                    ['Completing a long hill trek; steep paths made him nervous', true],
                    ['Sailing across an ocean; tall waves made him nervous', false],
                    ['Flying a kite; strong winds made him nervous', false],
                    ['Winning a spelling bee; long words made him nervous', false],
                ],
            ],
            [
                'name' => 'How did Nikhil train for the trek?',
                'description' => $passage2,
                'solution' => 'He trained regularly by walking uphill with a light pack.',
                'options' => [
                    ['By walking uphill regularly with a light pack', true],
                    ['By sitting indoors reading maps all day', false],
                    ['By riding a bicycle down flat streets only', false],
                    ['By skipping exercise until the morning of the trek', false],
                ],
            ],
            [
                'name' => 'Who taught Nikhil basic safety rules?',
                'description' => $passage2,
                'solution' => 'He learned basic safety rules from experienced hikers.',
                'options' => [
                    ['Experienced hikers', true],
                    ['A passing train conductor', false],
                    ['His younger brother at home', false],
                    ['A street vendor at the market', false],
                ],
            ],
            [
                'name' => 'How did Nikhil\'s feelings change by the time he reached the summit?',
                'description' => $passage2,
                'solution' => 'His nervousness gave way to calm confidence and joy beside the mountain cairn.',
                'options' => [
                    ['His nervousness gave way to calm confidence and joy', true],
                    ['He became even more afraid and started crying', false],
                    ['He felt bored and wished he had stayed home', false],
                    ['He felt angry with the experienced hikers', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: What helped Nikhil overcome his initial nervousness?',
                'description' => $passage2,
                'solution' => 'Regular preparation, learning safety rules, and sticking to his goal helped him succeed.',
                'options' => [
                    ['Regular preparation, safety learning, and sticking to his goal', true],
                    ['Ignoring safety rules and skipping practice', false],
                    ['Turning back at the base of the hill', false],
                    ['Carrying no water or pack on the trail', false],
                ],
            ],
            [
                'name' => 'True or False: Nikhil felt calm confidence and joy at the summit.',
                'description' => $passage2,
                'solution' => 'True. The passage says his nervousness gave way to calm confidence and joy.',
                'options' => [
                    ['True', true],
                    ['False', false],
                ],
            ],

            // Section B — Grammar & Vocabulary (Q13-Q42)
            [
                'name' => 'Match the sound word for a soft, low, dry sound made by leaves or paper: _______',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SOUND WORDS & PAST HABITS (WOULD / USED TO)',
                'solution' => '"Rustle" is the soft, low, dry sound of leaves or paper moving.',
                'options' => [
                    ['rustle', true],
                    ['screeching', false],
                    ['bawling', false],
                    ['clanging', false],
                ],
            ],
            [
                'name' => 'Match the sound word for making a long low sound when a wooden object moves: _______',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SOUND WORDS & PAST HABITS (WOULD / USED TO)',
                'solution' => '"Creaking" describes a long, low sound from wood or hinges moving.',
                'options' => [
                    ['creaking', true],
                    ['hollering', false],
                    ['chirping', false],
                    ['snapping', false],
                ],
            ],
            [
                'name' => 'Choose the word for crying loudly and uncontrollably: _______',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SOUND WORDS & PAST HABITS (WOULD / USED TO)',
                'solution' => '"Bawling" means crying loudly and uncontrollably.',
                'options' => [
                    ['bawling', true],
                    ['whimpering', false],
                    ['whispering', false],
                    ['humming', false],
                ],
            ],
            [
                'name' => 'Choose the word for making a high-pitched, piercing sound: _______',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SOUND WORDS & PAST HABITS (WOULD / USED TO)',
                'solution' => '"Screeching" describes a loud, high-pitched, piercing sound.',
                'options' => [
                    ['screeching', true],
                    ['creaking', false],
                    ['rustling', false],
                    ['murmuring', false],
                ],
            ],
            [
                'name' => 'Fill in used to or would with (play): When we were young, we _______ outdoors every evening.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SOUND WORDS & PAST HABITS (WOULD / USED TO)',
                'solution' => '"Used to play" (or "would play") expresses a regular past habit; "used to play" is the complete base form here.',
                'options' => [
                    ['used to play', true],
                    ['would playing', false],
                    ['use to played', false],
                    ['are playing', false],
                ],
            ],
            [
                'name' => 'Fill in used to or would with (build): During vacations, my brother and I _______ wooden models together.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SOUND WORDS & PAST HABITS (WOULD / USED TO)',
                'solution' => 'For repeated past actions during vacations, "would build" is grammatically accurate.',
                'options' => [
                    ['would build', true],
                    ['used to building', false],
                    ['would built', false],
                    ['will build', false],
                ],
            ],
            [
                'name' => 'Complete the sentence: Every Sunday, our grandfather _______ read us stories from old books.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SOUND WORDS & PAST HABITS (WOULD / USED TO)',
                'solution' => '"Would" is used for repeated habitual actions in the past.',
                'options' => [
                    ['would', true],
                    ['used', false],
                    ['using to', false],
                    ['will', false],
                ],
            ],
            [
                'name' => 'Complete the sentence: She _______ be afraid of dark rooms, but she isn\'t anymore.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SOUND WORDS & PAST HABITS (WOULD / USED TO)',
                'solution' => 'For a past state ("be afraid"), only "used to" (not "would") is correct.',
                'options' => [
                    ['used to', true],
                    ['would', false],
                    ['use to', false],
                    ['will', false],
                ],
            ],

            // Colons, Semicolons, Parts of Speech & Articles (Q21-Q26)
            [
                'name' => 'Where should a colon (:) be placed in this sentence? "Our travel bag holds three essentials map, torch, and snacks."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COLONS, SEMICOLONS, PARTS OF SPEECH & ARTICLES',
                'solution' => 'Place the colon after "essentials" to introduce the list: "...three essentials: map, torch, and snacks."',
                'options' => [
                    ['After "essentials"', true],
                    ['After "bag"', false],
                    ['After "map"', false],
                    ['After "snacks"', false],
                ],
            ],
            [
                'name' => 'Where should a semicolon (;) be placed in this sentence? "It rained heavily in the morning the afternoon sky was clear."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COLONS, SEMICOLONS, PARTS OF SPEECH & ARTICLES',
                'solution' => 'Place the semicolon between the two independent clauses: "It rained heavily in the morning; the afternoon sky was clear."',
                'options' => [
                    ['Between "morning" and "the afternoon"', true],
                    ['Between "It" and "rained"', false],
                    ['Between "sky" and "was"', false],
                    ['At the end after "clear"', false],
                ],
            ],
            [
                'name' => 'Complete the word family row for "relieve" (Noun / Adverb):',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COLONS, SEMICOLONS, PARTS OF SPEECH & ARTICLES',
                'solution' => 'The noun form of "relieve" is "relief", and the adverb form is "relievedly".',
                'options' => [
                    ['relief / relievedly', true],
                    ['relieves / relieving', false],
                    ['relieved / relieve', false],
                    ['reliefing / relievely', false],
                ],
            ],
            [
                'name' => 'Complete the word family row for "succeed" (Noun / Adjective):',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COLONS, SEMICOLONS, PARTS OF SPEECH & ARTICLES',
                'solution' => 'The noun form of "succeed" is "success", and the adjective form is "successful".',
                'options' => [
                    ['success / successful', true],
                    ['succeeds / successfully', false],
                    ['successed / succeed', false],
                    ['succession / succeeding', false],
                ],
            ],
            [
                'name' => 'Fill in a, an, or the: We saw _______ eagle gliding above _______ valley.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COLONS, SEMICOLONS, PARTS OF SPEECH & ARTICLES',
                'solution' => 'Use "an" before the vowel sound in "eagle", and "the" (or "a") for the specific valley.',
                'options' => [
                    ['an / the', true],
                    ['a / an', false],
                    ['the / an', false],
                    ['an / an', false],
                ],
            ],
            [
                'name' => 'Fill in a, an, or the: She carried _______ umbrella and _______ small notebook.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COLONS, SEMICOLONS, PARTS OF SPEECH & ARTICLES',
                'solution' => 'Use "an" before the vowel sound in "umbrella", and "a" before the consonant sound in "small".',
                'options' => [
                    ['an / a', true],
                    ['a / an', false],
                    ['the / an', false],
                    ['a / a', false],
                ],
            ],

            // Extra Grammar, Poetry & Adventure Checks (Q27-Q42)
            [
                'name' => 'Which word uses a soft \'c\' (/s/) sound?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PHONICS, POETRY & ADVENTURE',
                'solution' => 'In "race", the "c" is followed by "e" and has a soft /s/ sound, whereas "cake" has hard /k/ sounds.',
                'options' => [
                    ['race', true],
                    ['cake', false],
                    ['camp', false],
                    ['cold', false],
                ],
            ],
            [
                'name' => 'Which word uses a hard \'c\' (/k/) sound?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PHONICS, POETRY & ADVENTURE',
                'solution' => 'In "echo", "ch" makes a hard /k/ sound, whereas "decide" has a soft /s/ sound for "c".',
                'options' => [
                    ['echo', true],
                    ['decide', false],
                    ['city', false],
                    ['pencil', false],
                ],
            ],
            [
                'name' => 'In the poem "Travel", what does the speaker hear at night even when no train passes?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PHONICS, POETRY & ADVENTURE',
                'solution' => 'In "Travel", the speaker hears "its engine steaming" in the quiet night.',
                'options' => [
                    ['Its engine steaming', true],
                    ['Bells ringing in a tower', false],
                    ['Waves crashing on rocks', false],
                    ['Owls hooting in a barn', false],
                ],
            ],
            [
                'name' => 'In the poem "Travel", how does the speaker describe their feelings toward friends?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PHONICS, POETRY & ADVENTURE',
                'solution' => 'The speaker says, "My heart is warm with the friends I make".',
                'options' => [
                    ['My heart is warm', true],
                    ['My heart is cold', false],
                    ['My heart is silent', false],
                    ['My heart is heavy', false],
                ],
            ],
            [
                'name' => 'Which Indian train is India\'s first indigenous semi-high-speed train?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PHONICS, POETRY & ADVENTURE',
                'solution' => 'The Vande Bharat Express (formerly Train 18) is India\'s first indigenous semi-high-speed train.',
                'options' => [
                    ['Vande Bharat Express', true],
                    ['Toy Train', false],
                    ['Palace on Wheels', false],
                    ['Deccan Queen', false],
                ],
            ],
            [
                'name' => 'Which Indian city launched India\'s first underwater metro route beneath the Hooghly River?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PHONICS, POETRY & ADVENTURE',
                'solution' => 'Kolkata Metro launched India\'s first underwater metro route beneath the Hooghly River.',
                'options' => [
                    ['Kolkata', true],
                    ['Chennai', false],
                    ['Jaipur', false],
                    ['Bengaluru', false],
                ],
            ],
            [
                'name' => 'Choose the correct article: The teacher asked for _______ uniform jacket for the trek.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PHONICS, POETRY & ADVENTURE',
                'solution' => '"Uniform" starts with a consonant "y" sound (/juː/), so "a" is correct.',
                'options' => [
                    ['a', true],
                    ['an', false],
                    ['both a and an', false],
                    ['none', false],
                ],
            ],
            [
                'name' => 'Choose the correct article: _______ North Star has guided travellers for centuries.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PHONICS, POETRY & ADVENTURE',
                'solution' => 'Unique celestial bodies take the definite article "The".',
                'options' => [
                    ['The', true],
                    ['A', false],
                    ['An', false],
                    ['No article', false],
                ],
            ],
            [
                'name' => 'Which word means courage over a long period?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PHONICS, POETRY & ADVENTURE',
                'solution' => '"Fortitude" means steady courage and endurance during difficulty over time.',
                'options' => [
                    ['fortitude', true],
                    ['feat', false],
                    ['rumble', false],
                    ['glance', false],
                ],
            ],
            [
                'name' => 'Which word means a remarkable achievement?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PHONICS, POETRY & ADVENTURE',
                'solution' => 'A "feat" is an achievement requiring great courage, skill, or strength.',
                'options' => [
                    ['feat', true],
                    ['range', false],
                    ['mist', false],
                    ['pause', false],
                ],
            ],
            [
                'name' => 'Fill in the sound word: The owl\'s _______ echoed softly through the quiet woods.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PHONICS, POETRY & ADVENTURE',
                'solution' => '"Call" fits the sound made by an owl echoing through the woods.',
                'options' => [
                    ['call', true],
                    ['hiss', false],
                    ['clang', false],
                    ['bang', false],
                ],
            ],
            [
                'name' => 'Fill in the sound word: The breeze made dry leaves _______ across the path.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PHONICS, POETRY & ADVENTURE',
                'solution' => 'Dry leaves make a soft "rustle" when blown by a breeze.',
                'options' => [
                    ['rustle', true],
                    ['roar', false],
                    ['scream', false],
                    ['bark', false],
                ],
            ],
            [
                'name' => 'Which line is repeated across all three stanzas of the poem "Travel"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PHONICS, POETRY & ADVENTURE',
                'solution' => '"Yet there isn\'t a train goes by" (containing "there isn\'t a train goes by") is repeated across the stanzas.',
                'options' => [
                    ['there isn\'t a train goes by', true],
                    ['the mountain is very high', false],
                    ['the river flows to the sea', false],
                    ['winter snows are falling down', false],
                ],
            ],
            [
                'name' => 'In a diamante poem, which words appear in the second and sixth lines?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PHONICS, POETRY & ADVENTURE',
                'solution' => 'Lines 2 and 6 of a diamante poem each contain two adjectives.',
                'options' => [
                    ['Adjectives', true],
                    ['Verbs in past tense', false],
                    ['Prepositions only', false],
                    ['Full paragraphs', false],
                ],
            ],
            [
                'name' => 'In a formal letter, which phrase is used to close politely?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PHONICS, POETRY & ADVENTURE',
                'solution' => '"Yours sincerely" (or "Yours obediently") is a polite complimentary close in a formal letter.',
                'options' => [
                    ['Yours sincerely', true],
                    ['Once upon a time', false],
                    ['See you later, pal', false],
                    ['Dear Diary', false],
                ],
            ],
            [
                'name' => 'What was Arunima Sinha\'s autobiography titled?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PHONICS, POETRY & ADVENTURE',
                'solution' => 'Arunima Sinha\'s autobiography is titled "Born Again on the Mountain".',
                'options' => [
                    ['Born Again on the Mountain', true],
                    ['Wings of Fire', false],
                    ['My Experiments with Truth', false],
                    ['The Discovery of India', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'Descriptive Paragraph: Which option best describes a memorable train or hill journey with sights, sounds, fellow travellers, and feelings?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Description, Formal Letter, Diamante, Character, Grammar & Growth)',
                'solution' => 'A strong descriptive paragraph blends visual details, sounds, people nearby, and personal emotions.',
                'options' => [
                    ['As our train wound through misty hills, pine trees swayed while families shared snacks and laughter. Listening to the steady rhythm of wheels filled me with wonder.', true],
                    ['I sat in a train. The train moved. Then I got off.', false],
                    ['Subject: Request for school uniform.', false],
                    ['Adjectives: tall, green, cold.', false],
                ],
            ],
            [
                'name' => 'Formal Letter: Which option follows proper formal letter layout requesting permission to organise a class trip or join a club?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Description, Formal Letter, Diamante, Character, Grammar & Growth)',
                'solution' => 'A formal letter includes sender/receiver details, date, clear Subject, polite salutation, concise body, and respectful closing.',
                'options' => [
                    ['To The Principal | Date: 10 Dec 2026 | Subject: Permission to Join Trekking Club — Respected Madam, I kindly request permission to join the school club. Yours sincerely, Tara.', true],
                    ['Yo Principal! Put me in the trekking club right now!', false],
                    ['Dear Diary, I hope I can go on a hill trip soon.', false],
                    ['Pack a map, a torch, and a bottle.', false],
                ],
            ],
            [
                'name' => 'Diamante Poem: Which option follows the diamond pattern contrasting or connecting Reading and Adventure?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Description, Formal Letter, Diamante, Character, Grammar & Growth)',
                'solution' => 'A diamante poem follows the 1-2-3-4-3-2-1 word pattern from the first noun to the second noun.',
                'options' => [
                    ['Reading / Calm, thoughtful / Turning, imagining, dreaming / Pages, tales, paths, summits / Hiking, exploring, climbing / Brave, exciting / Adventure', true],
                    ['Reading books is good and adventure is also good for everyone.', false],
                    ['One, two, three, four, five, six, seven.', false],
                    ['Adventure is better than reading any day.', false],
                ],
            ],
            [
                'name' => 'Character Description: Which option best describes an inspiring or memorable character with traits, actions, and a favourite detail?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Description, Formal Letter, Diamante, Character, Grammar & Growth)',
                'solution' => 'A complete character description highlights personality traits, actions, and a memorable specific detail.',
                'options' => [
                    ['Grandfather is patient and observant. He walks the forest trail at dawn, listens to birdcalls, and always carries a small brass pocket watch.', true],
                    ['She is a character in a book who exists.', false],
                    ['The rocky path was steep and muddy.', false],
                    ['Trains travel on iron tracks across cities.', false],
                ],
            ],
            [
                'name' => 'Past Habits (would & used to): Which option uses "used to" and "would" correctly to describe past routines or places?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Description, Formal Letter, Diamante, Character, Grammar & Growth)',
                'solution' => '"Used to live" expresses a past state, while "would walk" and "would wave" express repeated past actions.',
                'options' => [
                    ['My family used to live near the foothills. Every weekend, we would walk along the stream and would wave at the morning express train.', true],
                    ['My family would live near hills and use to walking yesterday.', false],
                    ['We used to waving at trains and would lived there.', false],
                    ['She would be afraid of dogs, and now she is.', false],
                ],
            ],
            [
                'name' => 'Colons & Semicolons: Which option uses both a colon (:) and a semicolon (;) accurately?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Description, Formal Letter, Diamante, Character, Grammar & Growth)',
                'solution' => 'A colon introduces the list after "items:", and a semicolon links two closely related independent clauses.',
                'options' => [
                    ['Check these items: map, compass, and water. The climb was tiring; however, reaching the ridge made everyone smile.', true],
                    ['Check; these items map, compass, and water.', false],
                    ['The climb was tiring: and we reached; the ridge.', false],
                    ['Pack: water; snacks; and: a cap.', false],
                ],
            ],
            [
                'name' => 'Articles (a, an, the): Which option uses "a", "an", and "the" appropriately about an exploration?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Description, Formal Letter, Diamante, Character, Grammar & Growth)',
                'solution' => '"An experienced guide", "a steep trail", and "the mountain cairn" use articles accurately.',
                'options' => [
                    ['An experienced guide led our group up a steep trail. By noon, we stood beside the mountain cairn at the top.', true],
                    ['A experienced guide led us up an steep trail.', false],
                    ['The group saw a eagle near an valley.', false],
                    ['She wore an uniform and carried a umbrella.', false],
                ],
            ],
            [
                'name' => 'Wonder, Travel & Growth: Which option best explains how travelling and facing challenges help young people grow curious and confident?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Description, Formal Letter, Diamante, Character, Grammar & Growth)',
                'solution' => 'Travelling sparks curiosity about new places and cultures, while overcoming challenges builds confidence and resilience.',
                'options' => [
                    ['Travelling introduces young people to new landscapes and cultures, sparking curiosity. Facing challenges along the way builds resilience, problem-solving, and confidence.', true],
                    ['Staying indoors forever is the fastest way to learn about the world.', false],
                    ['Challenges only make people give up and never learn anything.', false],
                    ['Travel has no connection to curiosity or personal growth.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Travel and Adventure, Assessment-1',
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
