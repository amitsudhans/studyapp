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

class Class8Chapter5ScienceAndCuriositySeeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("Science and Curiosity, Assessment") under CBSE/NCERT -> Class 8 -> English -> Chapter 5: Science and Curiosity.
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
                'name' => 'Chapter 5: Science and Curiosity',
                'subject_id' => $subject->id,
                'standard_id' => $standard->id,
            ],
            ['syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (Questions 1–6)\n"
            .'During a school astronomy club night, students set up a small refracting telescope on the terrace to observe the Moon and Saturn\'s rings. '
            .'Because thin clouds drifted across the sky at first, they used a hand lens to inspect moon-rock samples and mineral specimens on the table below. '
            .'When the clouds cleared twenty minutes later, everyone took turns peering through the eyepiece in awe.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'In a coastal laboratory, researchers study how tiny marine organisms react to subtle changes in water temperature and clarity. '
            .'By recording measurements carefully every day, the team notices early signs of stress long before visible damage occurs to nearby reefs. '
            .'Their findings help local conservationists protect delicate marine habitats through timely action.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'What did the students set up on the terrace during the astronomy club night?',
                'description' => $passage1,
                'solution' => 'They set up a small refracting telescope on the terrace to observe the Moon and Saturn\'s rings.',
                'options' => [
                    ['A small refracting telescope', true],
                    ['A wooden windmill', false],
                    ['A weather balloon', false],
                    ['A large solar oven', false],
                ],
            ],
            [
                'name' => 'What did the students do while thin clouds drifted across the sky?',
                'description' => $passage1,
                'solution' => 'They used a hand lens to inspect moon-rock samples and mineral specimens on the table below.',
                'options' => [
                    ['They used a hand lens to inspect moon-rock samples and mineral specimens', true],
                    ['They packed up all instruments and went inside', false],
                    ['They drew maps of nearby city roads', false],
                    ['They fell asleep on the terrace benches', false],
                ],
            ],
            [
                'name' => 'What happened twenty minutes later when the sky cleared?',
                'description' => $passage1,
                'solution' => 'Everyone took turns peering through the eyepiece in awe.',
                'options' => [
                    ['Everyone took turns peering through the eyepiece in awe', true],
                    ['Heavy rain soaked the mineral specimens', false],
                    ['The telescope broke into two pieces', false],
                    ['The club cancelled the night session', false],
                ],
            ],
            [
                'name' => 'Why was a hand lens useful before the clouds moved away?',
                'description' => $passage1,
                'solution' => 'It let students inspect moon-rock samples and mineral specimens closely while waiting for the sky to clear.',
                'options' => [
                    ['It let students inspect rock and mineral specimens closely while waiting', true],
                    ['It blew the thin clouds out of the night sky', false],
                    ['It made Saturn\'s rings visible without a telescope', false],
                    ['It lit up the entire terrace like a floodlight', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Students used a hand lens to inspect moon-rock samples and _______ specimens.',
                'description' => $passage1,
                'solution' => 'The passage states: "inspect moon-rock samples and mineral specimens on the table below."',
                'options' => [
                    ['mineral', true],
                    ['wooden', false],
                    ['paper', false],
                    ['plastic', false],
                ],
            ],
            [
                'name' => 'True or False: The students packed up and went home as soon as the first clouds appeared.',
                'description' => $passage1,
                'solution' => 'False. They inspected moon-rock samples and mineral specimens until the clouds cleared twenty minutes later.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'Where do the researchers work, and what do they study?',
                'description' => $passage2,
                'solution' => 'They work in a coastal laboratory and study how tiny marine organisms react to subtle changes in water temperature and clarity.',
                'options' => [
                    ['In a coastal laboratory; how tiny marine organisms react to water temperature and clarity', true],
                    ['In a desert observatory; how stars move across the sky', false],
                    ['In a mountain forest; how cherry trees bloom in spring', false],
                    ['In a city school; how chalk dissolves in water', false],
                ],
            ],
            [
                'name' => 'How does careful daily measurement help the team?',
                'description' => $passage2,
                'solution' => 'Recording measurements daily helps them notice early signs of stress long before visible damage occurs to nearby reefs.',
                'options' => [
                    ['It helps them notice early signs of stress before visible reef damage occurs', true],
                    ['It lets them skip visiting the laboratory for weeks', false],
                    ['It turns saltwater into fresh drinking water', false],
                    ['It keeps all waves completely still', false],
                ],
            ],
            [
                'name' => 'How do the researchers\' findings benefit local conservationists?',
                'description' => $passage2,
                'solution' => 'Their findings help local conservationists protect delicate marine habitats through timely action.',
                'options' => [
                    ['They help conservationists protect delicate marine habitats through timely action', true],
                    ['They encourage tourists to collect coral from reefs', false],
                    ['They help factories dump warm water faster', false],
                    ['They replace all coastal boats with trains', false],
                ],
            ],
            [
                'name' => 'What kind of changes do the marine organisms react to?',
                'description' => $passage2,
                'solution' => 'They react to subtle changes in water temperature and clarity.',
                'options' => [
                    ['Subtle changes in water temperature and clarity', true],
                    ['Sudden snowfall on mountain peaks', false],
                    ['Loud thunder and city traffic noise', false],
                    ['Moonlight reflecting on glass roofs', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: What is the central theme of this passage?',
                'description' => $passage2,
                'solution' => 'Careful scientific observation helps detect environmental changes early and protect marine life.',
                'options' => [
                    ['Careful scientific observation helps detect environmental changes early and protect marine life', true],
                    ['Deep-sea diving requires no instruments or data recording', false],
                    ['Marine organisms never respond to temperature shifts', false],
                    ['Reefs can only be studied from space stations', false],
                ],
            ],
            [
                'name' => 'True or False: Daily measurements help spot early stress before visible reef damage happens.',
                'description' => $passage2,
                'solution' => 'True. The passage states the team notices early signs of stress long before visible damage occurs.',
                'options' => [
                    ['True', true],
                    ['False', false],
                ],
            ],

            // Section B — Grammar & Vocabulary (Q13-Q42)
            [
                'name' => 'Complete with vowels (to not allow something): F _ R B _ D',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOWEL WORDS, MERGED WORDS, ADJECTIVES & IDIOMS',
                'solution' => 'Adding "O" and "I" forms "FORBID", meaning to not allow something.',
                'options' => [
                    ['FORBID', true],
                    ['FARBED', false],
                    ['FURBAD', false],
                    ['FERBUD', false],
                ],
            ],
            [
                'name' => 'Complete with vowels (admit one\'s mistake): C _ N F _ S S',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOWEL WORDS, MERGED WORDS, ADJECTIVES & IDIOMS',
                'solution' => 'Adding "O" and "E" forms "CONFESS", meaning to admit a mistake or truth.',
                'options' => [
                    ['CONFESS', true],
                    ['CANFISS', false],
                    ['CUNFOSS', false],
                    ['CENFASS', false],
                ],
            ],
            [
                'name' => 'Combine "smoke" + "fog" to form a merged (portmanteau) word:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOWEL WORDS, MERGED WORDS, ADJECTIVES & IDIOMS',
                'solution' => '"Smog" blends "smoke" and "fog".',
                'options' => [
                    ['smog', true],
                    ['smofog', false],
                    ['fosmoke', false],
                    ['smokefog', false],
                ],
            ],
            [
                'name' => 'Combine "motor" + "hotel" to form a merged (portmanteau) word:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOWEL WORDS, MERGED WORDS, ADJECTIVES & IDIOMS',
                'solution' => '"Motel" blends "motor" and "hotel".',
                'options' => [
                    ['motel', true],
                    ['morotel', false],
                    ['hotor', false],
                    ['mototel', false],
                ],
            ],
            [
                'name' => 'Choose the right adjective for "path":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOWEL WORDS, MERGED WORDS, ADJECTIVES & IDIOMS',
                'solution' => '"Narrow path" is a natural adjective-noun collocation.',
                'options' => [
                    ['narrow', true],
                    ['nagging', false],
                    ['salty', false],
                    ['loud', false],
                ],
            ],
            [
                'name' => 'Choose the right adjective for "voices":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOWEL WORDS, MERGED WORDS, ADJECTIVES & IDIOMS',
                'solution' => '"Hushed voices" (quiet, low voices) collocates naturally.',
                'options' => [
                    ['hushed', true],
                    ['sluggish', false],
                    ['rocky', false],
                    ['wooden', false],
                ],
            ],
            [
                'name' => 'Match the idiom "see eye to eye" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOWEL WORDS, MERGED WORDS, ADJECTIVES & IDIOMS',
                'solution' => '"See eye to eye" means to agree fully with each other.',
                'options' => [
                    ['agree with each other', true],
                    ['act as if you do not see', false],
                    ['look through a telescope', false],
                    ['argue loudly all day', false],
                ],
            ],
            [
                'name' => 'Match the idiom "in the blink of an eye" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOWEL WORDS, MERGED WORDS, ADJECTIVES & IDIOMS',
                'solution' => '"In the blink of an eye" means very quickly, in an instant.',
                'options' => [
                    ['very quickly', true],
                    ['very slowly', false],
                    ['carefully and quietly', false],
                    ['after many weeks', false],
                ],
            ],

            // Collective Nouns, -ish Adjectives, Suffixes, Acronyms, Clipping & Voice (Q21-Q30)
            [
                'name' => 'Complete the collective noun: a constellation of _______',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COLLECTIVE NOUNS, SUFFIXES, ACRONYMS & VOICE',
                'solution' => 'A group of stars forming a pattern is a "constellation of stars".',
                'options' => [
                    ['stars', true],
                    ['ships', false],
                    ['trees', false],
                    ['stones', false],
                ],
            ],
            [
                'name' => 'Complete the collective noun: a grove of _______',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COLLECTIVE NOUNS, SUFFIXES, ACRONYMS & VOICE',
                'solution' => 'A small group of trees is called a "grove of trees".',
                'options' => [
                    ['trees', true],
                    ['soldiers', false],
                    ['planets', false],
                    ['fishes', false],
                ],
            ],
            [
                'name' => 'Add "-ish" to "book" to form an adjective meaning fond of reading or studying:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COLLECTIVE NOUNS, SUFFIXES, ACRONYMS & VOICE',
                'solution' => '"Bookish" (book + -ish) describes someone fond of reading and studying.',
                'options' => [
                    ['bookish', true],
                    ['booked', false],
                    ['booking', false],
                    ['bookship', false],
                ],
            ],
            [
                'name' => 'Add the right suffix (-ship / -ment / -hood) to "child":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COLLECTIVE NOUNS, SUFFIXES, ACRONYMS & VOICE',
                'solution' => '"Childhood" uses the suffix "-hood" to mean the state or period of being a child.',
                'options' => [
                    ['childhood', true],
                    ['childment', false],
                    ['childship', false],
                    ['childness', false],
                ],
            ],
            [
                'name' => 'Add the right suffix (-ship / -ment / -hood) to "agree":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COLLECTIVE NOUNS, SUFFIXES, ACRONYMS & VOICE',
                'solution' => '"Agreement" uses the suffix "-ment" to form a noun from the verb "agree".',
                'options' => [
                    ['agreement', true],
                    ['agreeship', false],
                    ['agreehood', false],
                    ['agreeish', false],
                ],
            ],
            [
                'name' => 'Which word is an acronym (or initialism formed from first letters)?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COLLECTIVE NOUNS, SUFFIXES, ACRONYMS & VOICE',
                'solution' => '"ISRO" stands for Indian Space Research Organisation, whereas "laboratory" is a full word.',
                'options' => [
                    ['ISRO', true],
                    ['laboratory', false],
                    ['telescope', false],
                    ['specimen', false],
                ],
            ],
            [
                'name' => 'Which word is formed by back clipping (dropping the end of a longer word)?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COLLECTIVE NOUNS, SUFFIXES, ACRONYMS & VOICE',
                'solution' => '"Lab" from "laboratory" drops the back part of the word (back clipping), whereas "phone" from "telephone" is front clipping.',
                'options' => [
                    ['lab (from laboratory)', true],
                    ['phone (from telephone)', false],
                    ['smog (from smoke + fog)', false],
                    ['NASA (from initial letters)', false],
                ],
            ],
            [
                'name' => 'Change to passive voice: "Scientists launched the satellite last month." -> The satellite _______ last month.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COLLECTIVE NOUNS, SUFFIXES, ACRONYMS & VOICE',
                'solution' => 'Simple Past passive uses "was/were + past participle": "was launched".',
                'options' => [
                    ['was launched by scientists', true],
                    ['is launching scientists', false],
                    ['were launched scientists', false],
                    ['has launch by scientists', false],
                ],
            ],
            [
                'name' => 'Choose the passive verb: Daily temperature readings _______ in the logbook.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COLLECTIVE NOUNS, SUFFIXES, ACRONYMS & VOICE',
                'solution' => 'Plural subject "Daily temperature readings" takes "were recorded" (or "are recorded"); "were recorded" is the passive form.',
                'options' => [
                    ['were recorded', true],
                    ['recorded', false],
                    ['recording', false],
                    ['was recorded', false],
                ],
            ],
            [
                'name' => 'Choose the passive verb: Every new sensor _______ before launch.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COLLECTIVE NOUNS, SUFFIXES, ACRONYMS & VOICE',
                'solution' => 'Singular subject "Every new sensor" takes the passive verb "is tested".',
                'options' => [
                    ['is tested', true],
                    ['tests', false],
                    ['testing', false],
                    ['are tested', false],
                ],
            ],

            // Future Time References & Unit Knowledge Checks (Q31-Q42)
            [
                'name' => 'Choose the future form: By next Friday, our team _______ the science chart.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: FUTURE TIME & UNIT KNOWLEDGE',
                'solution' => '"By next Friday" signals an action completed before a future time, so Future Perfect ("will have completed") is correct.',
                'options' => [
                    ['will have completed', true],
                    ['complete', false],
                    ['completed', false],
                    ['was completing', false],
                ],
            ],
            [
                'name' => 'Choose the future form: At 10 a.m. tomorrow, we _______ our model.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: FUTURE TIME & UNIT KNOWLEDGE',
                'solution' => '"At 10 a.m. tomorrow" refers to an action in progress at a specific future time: Future Progressive ("will be presenting").',
                'options' => [
                    ['will be presenting', true],
                    ['present', false],
                    ['presented', false],
                    ['had presented', false],
                ],
            ],
            [
                'name' => 'In "Feathered Friend", what kind of bird was Claribel?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: FUTURE TIME & UNIT KNOWLEDGE',
                'solution' => 'Claribel was a small yellow canary brought aboard the space station.',
                'options' => [
                    ['A small yellow canary', true],
                    ['A large golden eagle', false],
                    ['A talking green parrot', false],
                    ['A coastal seagull', false],
                ],
            ],
            [
                'name' => 'Why did Claribel\'s fainting alert the space station crew to a real danger?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: FUTURE TIME & UNIT KNOWLEDGE',
                'solution' => 'It reminded the narrator that miners used canaries to detect toxic gas, revealing a frozen air purifier and disconnected backup alarm.',
                'options' => [
                    ['It reminded them miners used canaries to detect gas, revealing a frozen air purifier and disconnected alarm', true],
                    ['Claribel wanted extra sunflower seeds for breakfast', false],
                    ['Claribel had flown outside into deep space', false],
                    ['The crew wanted to test a new telescope lens', false],
                ],
            ],
            [
                'name' => 'Who wrote the poem "Magnifying Glass" about looking closely through a round glass?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: FUTURE TIME & UNIT KNOWLEDGE',
                'solution' => 'Walter de la Mare wrote the poem "Magnifying Glass".',
                'options' => [
                    ['Walter de la Mare', true],
                    ['Sarojini Naidu', false],
                    ['Arthur C. Clarke', false],
                    ['Mary Dow Brine', false],
                ],
            ],
            [
                'name' => 'What does the poet imagine seeing through lenses when looking at the moon in the final stanza of "Magnifying Glass"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: FUTURE TIME & UNIT KNOWLEDGE',
                'solution' => 'The poet imagines the moon seeming close enough to walk to in an afternoon.',
                'options' => [
                    ['The moon seeming close enough to walk to in an afternoon', true],
                    ['A deep ocean full of whales', false],
                    ['A train rushing past mango trees', false],
                    ['A brass compass inside a book', false],
                ],
            ],
            [
                'name' => 'Who was Bibha Chowdhuri?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: FUTURE TIME & UNIT KNOWLEDGE',
                'solution' => 'Bibha Chowdhuri was India\'s first woman physicist, renowned for her research on cosmic rays and high-energy particle physics.',
                'options' => [
                    ['India\'s first woman physicist who researched cosmic rays and particle physics', true],
                    ['A 19th-century landscape painter', false],
                    ['The founder of the Rock Garden in Chandigarh', false],
                    ['A poet who wrote "Somebody\'s Mother"', false],
                ],
            ],
            [
                'name' => 'How did the International Astronomical Union honour Bibha Chowdhuri\'s legacy in 2019?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: FUTURE TIME & UNIT KNOWLEDGE',
                'solution' => 'In 2019, the IAU named a star in the constellation Leo (HD 86081) "Bibha" in her honour.',
                'options' => [
                    ['By renaming a star in the constellation Leo (HD 86081) as "Bibha"', true],
                    ['By building a stone bridge in Kolkata', false],
                    ['By naming a desert canyon after her', false],
                    ['By launching a submarine in Kerala', false],
                ],
            ],
            [
                'name' => 'Who is known as the "Birdman of India" and conducted systematic bird surveys?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: FUTURE TIME & UNIT KNOWLEDGE',
                'solution' => 'Dr. Sálim Ali is celebrated as the "Birdman of India".',
                'options' => [
                    ['Dr. Sálim Ali', true],
                    ['J.C. Bose', false],
                    ['Verghese Kurien', false],
                    ['Kailash Sankhala', false],
                ],
            ],
            [
                'name' => 'Where is the Indian Astronomical Observatory (IAO) mentioned in Unit 5 located?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: FUTURE TIME & UNIT KNOWLEDGE',
                'solution' => 'The Indian Astronomical Observatory (IAO) is located in Hanle, Ladakh.',
                'options' => [
                    ['Hanle, Ladakh', true],
                    ['Kochi, Kerala', false],
                    ['Patan, Gujarat', false],
                    ['Balasore, Odisha', false],
                ],
            ],
            [
                'name' => 'What does "tenacity" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: FUTURE TIME & UNIT KNOWLEDGE',
                'solution' => '"Tenacity" means firm persistence and determination to keep going despite difficulty.',
                'options' => [
                    ['Firm determination to keep going despite difficulty', true],
                    ['Sudden forgetfulness', false],
                    ['Playful laziness', false],
                    ['Careless haste', false],
                ],
            ],
            [
                'name' => 'What does "inexplicable" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: FUTURE TIME & UNIT KNOWLEDGE',
                'solution' => '"Inexplicable" means impossible to explain or account for.',
                'options' => [
                    ['Unable to be explained or accounted for', true],
                    ['Easy to predict', false],
                    ['Brightly coloured', false],
                    ['Loud and cheerful', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'Science Exhibition Report: Which option includes a headline, byline, past/passive phrasing, and clear sequence?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Report, Dialogue, Article, Merged Words, Future Time, Passive Voice & Curiosity)',
                'solution' => 'A formal report uses a headline, reporter byline, past/passive verbs, and clear event sequence.',
                'options' => [
                    ['Zonal Science Fair Sparks Curiosity — By Aarav, Grade 8 | Held on 10 Dec, 30 models were displayed, solar rovers were tested, and winners were awarded.', true],
                    ['Dear Diary, I saw Saturn through a telescope tonight.', false],
                    ['Come to the science fair tomorrow at 5 PM!', false],
                    ['Telescope, lens, rocks, stars.', false],
                ],
            ],
            [
                'name' => 'Dialogue Writing: Which option shows a well-structured dialogue with stage cues planning a Science Fair model?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Report, Dialogue, Article, Merged Words, Future Time, Passive Voice & Curiosity)',
                'solution' => 'A good script includes speaker names, stage cues in brackets, natural exchanges, and a clear decision.',
                'options' => [
                    ['Maya: (holding a hand lens) "Let\'s test water clarity!" | Dev: "Great idea—let\'s build a simple turbidity sensor for our booth."', true],
                    ['Maya: "Hi." | Dev: "Bye."', false],
                    ['Science fairs are held in schools every year.', false],
                    ['Stage cue means a wooden table.', false],
                ],
            ],
            [
                'name' => 'Technology Article: Which option best outlines "Learning with Curiosity and New Tools" with practical examples?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Report, Dialogue, Article, Merged Words, Future Time, Passive Voice & Curiosity)',
                'solution' => 'A strong article introduces the topic, gives practical examples (virtual labs, star charts), and closes thoughtfully.',
                'options' => [
                    ['Learning with Curiosity — Digital star maps and online science archives help students explore space safely, provided we verify facts carefully.', true],
                    ['The internet is a computer cable.', false],
                    ['To The Principal, Kindly grant me leave.', false],
                    ['Click, scroll, close.', false],
                ],
            ],
            [
                'name' => 'Merged Words & Idioms: Which option uses merged words and eye idioms accurately?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Report, Dialogue, Article, Merged Words, Future Time, Passive Voice & Curiosity)',
                'solution' => '"Smog", "webinar", "keep an eye on", and "see eye to eye" are used naturally and accurately.',
                'options' => [
                    ['Heavy smog delayed our astronomy webinar, yet the teammates still saw eye to eye and kept an eye on the sky.', true],
                    ['Heavy smofog delayed our motel in the blink of an ear.', false],
                    ['We ate a morotel before seeing ear to ear.', false],
                    ['Brunch means sleeping late on Monday.', false],
                ],
            ],
            [
                'name' => 'Future Time Expressions: Which option correctly uses Future Progressive and Future Perfect about space missions or science projects?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Report, Dialogue, Article, Merged Words, Future Time, Passive Voice & Curiosity)',
                'solution' => '"Will launch", "will be tracking", and "will have analysed" accurately express future time references.',
                'options' => [
                    ['ISRO will launch the rover next month. At 9 a.m. tomorrow, our club will be tracking the model, and by Friday we will have analysed the data.', true],
                    ['ISRO will launched the rover tomorrow and we will be analyse yesterday.', false],
                    ['By Friday, our club completing the chart last week.', false],
                    ['We are going to presented our model yesterday.', false],
                ],
            ],
            [
                'name' => 'Suffixes & Acronyms: Which option accurately uses words with -ship/-ment/-hood and acronyms or clipped words?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Report, Dialogue, Article, Merged Words, Future Time, Passive Voice & Curiosity)',
                'solution' => '"Childhood", "achievement", "ISRO", and "lab" are all formed and used correctly.',
                'options' => [
                    ['Since childhood, she dreamed of working at ISRO. Testing sensors in the school lab led to a proud achievement.', true],
                    ['Since childment, she worked at laboratoryship.', false],
                    ['Her agreeship at the examhood was very labish.', false],
                    ['Acronyms are always ten-syllable verbs.', false],
                ],
            ],
            [
                'name' => 'Passive Voice in Science Reports: Which option uses passive voice accurately for a science experiment or space step?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Report, Dialogue, Article, Merged Words, Future Time, Passive Voice & Curiosity)',
                'solution' => '"Were placed", "was adjusted", and "were recorded" all use proper passive voice.',
                'options' => [
                    ['The mineral specimens were placed on the table. The lens was adjusted carefully, and all readings were recorded in the logbook.', true],
                    ['The mineral specimens placed themselves on the table.', false],
                    ['The lens was adjust by students and readings recording.', false],
                    ['Scientists was recorded the readings.', false],
                ],
            ],
            [
                'name' => 'Curiosity & Observation: Which option best explains how everyday curiosity and careful observation lead to discoveries?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Report, Dialogue, Article, Merged Words, Future Time, Passive Voice & Curiosity)',
                'solution' => 'Noticing small details—whether with a magnifying glass, in a coastal lab, or aboard a space station—sparks questions that lead to discoveries.',
                'options' => [
                    ['Everyday curiosity makes us ask questions, and careful observation—from inspecting a leaf to tracking a canary in space—turns small clues into big discoveries.', true],
                    ['Discoveries happen only when scientists stop observing small details.', false],
                    ['Magnifying glasses and telescopes are only toys for holidays.', false],
                    ['Recording daily data never helps solve problems.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Science and Curiosity, Assessment',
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
