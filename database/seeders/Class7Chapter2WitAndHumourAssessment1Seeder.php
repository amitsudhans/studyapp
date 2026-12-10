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

class Class7Chapter2WitAndHumourAssessment1Seeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("Wit and Humour, Assessment-1") under CBSE/NCERT -> Class 7 -> English -> Chapter 2: Wit and Humour.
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
                'name' => 'Chapter 2: Wit and Humour',
                'subject_id' => $subject->id,
                'standard_id' => $standard->id,
            ],
            ['syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (Questions 1–6)\n"
            .'Uncle Dev loved keeping notebooks filled with observations of garden birds, stray dogs, and field mice near his cottage. '
            .'When a young mynah with a ruffled wing hopped onto the garden bench, Uncle Dev spoke softly, offered clean water, and kept a quiet corner warm until the bird recovered. '
            .'Soon neighbourhood children visited to learn how gentle patience helps animals feel safe.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'Rohan wanted to surprise his aunt when she visited for tea, so he practised greeting guests politely and not blurting out awkward remarks. '
            .'When his aunt arrived, Rohan welcomed her cheerfully and asked how her day had been, though he nearly forgot to set down his toy drum before sitting. '
            .'Catching himself with a grin, he put the drum aside, passed the snacks neatly, and chatted warmly through teatime.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'What did Uncle Dev keep notebooks full of near his cottage?',
                'description' => $passage1,
                'solution' => 'Uncle Dev kept notebooks filled with observations of garden birds, stray dogs, and field mice.',
                'options' => [
                    ['Observations of garden birds, stray dogs, and field mice', true],
                    ['Grocery bills and train timetables', false],
                    ['Riddles about ocean submarines', false],
                    ['Recipes for sweet laddus', false],
                ],
            ],
            [
                'name' => 'What happened when a young mynah with a ruffled wing hopped onto the garden bench?',
                'description' => $passage1,
                'solution' => 'Uncle Dev spoke softly, offered clean water, and kept a quiet corner warm until the bird recovered.',
                'options' => [
                    ['Uncle Dev spoke softly, offered clean water, and kept a quiet corner warm for it', true],
                    ['Uncle Dev chased it away with a broom', false],
                    ['The mynah flew into a dark attic', false],
                    ['The bench collapsed into a puddle', false],
                ],
            ],
            [
                'name' => 'How did Uncle Dev help the bird recover?',
                'description' => $passage1,
                'solution' => 'He spoke softly, offered clean water, and kept a quiet corner warm.',
                'options' => [
                    ['With a soft voice, clean water, and a warm quiet corner', true],
                    ['By locking it inside a noisy metal box', false],
                    ['By feeding it spicy pickles and cold soda', false],
                    ['By throwing pebbles to make it fly', false],
                ],
            ],
            [
                'name' => 'Why did neighbourhood children begin visiting Uncle Dev?',
                'description' => $passage1,
                'solution' => 'Neighbourhood children visited to learn how gentle patience helps animals feel safe.',
                'options' => [
                    ['To learn how gentle patience helps animals feel safe', true],
                    ['To borrow his toy drums and comic books', false],
                    ['To buy glass bangles for festivals', false],
                    ['To play loud cricket inside his cottage', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Uncle Dev spoke _______ and offered clean water to the young mynah.',
                'description' => $passage1,
                'solution' => 'The passage states: "Uncle Dev spoke softly, offered clean water...".',
                'options' => [
                    ['softly', true],
                    ['harshly', false],
                    ['loudly', false],
                    ['angrily', false],
                ],
            ],
            [
                'name' => 'True or False: Uncle Dev chased the young mynah away from the garden bench.',
                'description' => $passage1,
                'solution' => 'False. He spoke softly, offered clean water, and cared for it until it recovered.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'Why did Rohan practise greeting guests politely before his aunt arrived?',
                'description' => $passage2,
                'solution' => 'He wanted to surprise his aunt and avoid blurting out awkward remarks.',
                'options' => [
                    ['To surprise his aunt and avoid blurting out awkward remarks', true],
                    ['Because he wanted to ask her to leave early', false],
                    ['Because he had a school speech contest that night', false],
                    ['Because he forgot his aunt’s name', false],
                ],
            ],
            [
                'name' => 'How did Rohan welcome his aunt when she arrived?',
                'description' => $passage2,
                'solution' => 'Rohan welcomed her cheerfully and asked how her day had been.',
                'options' => [
                    ['He welcomed her cheerfully and asked how her day had been', true],
                    ['He hid behind the living room sofa', false],
                    ['He banged his toy drum loudly in her face', false],
                    ['He walked out to the park without speaking', false],
                ],
            ],
            [
                'name' => 'What small slip-up did Rohan almost make with his toy drum?',
                'description' => $passage2,
                'solution' => 'He nearly forgot to set down his toy drum before sitting.',
                'options' => [
                    ['He nearly forgot to set down his toy drum before sitting', true],
                    ['He dropped the drum into the teapot', false],
                    ['He gave the drum away to a stray dog', false],
                    ['He broke the drum on the tea table', false],
                ],
            ],
            [
                'name' => 'How did Rohan handle the moment and continue the visit?',
                'description' => $passage2,
                'solution' => 'Catching himself with a grin, he put the drum aside, passed the snacks neatly, and chatted warmly.',
                'options' => [
                    ['He grinned, put the drum aside, passed snacks neatly, and chatted warmly', true],
                    ['He cried and ran to his bedroom', false],
                    ['He blamed his aunt for arriving early', false],
                    ['He sat silently without offering any snacks', false],
                ],
            ],
            [
                'name' => "Multiple Choice: What lesson does Rohan's story illustrate?",
                'description' => $passage2,
                'solution' => 'Thinking before speaking and staying courteous make guests feel welcome.',
                'options' => [
                    ['Thinking before speaking and staying courteous make guests feel welcome', true],
                    ['You should interrupt guests whenever you want to talk', false],
                    ['Tea parties never require polite greetings', false],
                    ['Toy drums should always stay on tea tables', false],
                ],
            ],
            [
                'name' => 'True or False: Rohan put the toy drum aside and passed the snacks neatly.',
                'description' => $passage2,
                'solution' => 'True. Catching himself with a grin, he put the drum aside and passed the snacks neatly.',
                'options' => [
                    ['True', true],
                    ['False', false],
                ],
            ],

            // Section B — Compound Words, Phrasal Verbs & Palindromes (Q13-Q20)
            [
                'name' => 'Classify "harvest mice" or "bird language" as a hyphenated, open, or closed compound word:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Compound Words, Phrasal Verbs & Palindromes',
                'solution' => '"harvest mice" and "bird language" are written as two separate words with a space, so they are Open compound words.',
                'options' => [
                    ['Open', true],
                    ['Hyphenated', false],
                    ['Closed', false],
                ],
            ],
            [
                'name' => 'Classify "flowerpots" or "teatime" as a hyphenated, open, or closed compound word:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Compound Words',
                'solution' => '"flowerpots" and "teatime" are joined into one solid word with no space or hyphen, so they are Closed compound words.',
                'options' => [
                    ['Closed', true],
                    ['Open', false],
                    ['Hyphenated', false],
                ],
            ],
            [
                'name' => 'Classify "Cat\'s-food-Man" or "check-in" as a hyphenated, open, or closed compound word:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Compound Words',
                'solution' => 'Joined with hyphens (-), "Cat\'s-food-Man" and "check-in" are Hyphenated compound words.',
                'options' => [
                    ['Hyphenated', true],
                    ['Open', false],
                    ['Closed', false],
                ],
            ],
            [
                'name' => 'Choose the right meaning of "take in":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Phrasal Verbs',
                'solution' => '"take in" means to understand or comprehend something (or give shelter).',
                'options' => [
                    ['To understand or comprehend something', true],
                    ['To paint a fence', false],
                    ['To run out of breath', false],
                    ['To break a teacup', false],
                ],
            ],
            [
                'name' => 'Choose the right meaning of "take over":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Phrasal Verbs',
                'solution' => '"take over" means to assume control or responsibility for something.',
                'options' => [
                    ['To assume control or responsibility', true],
                    ['To fall asleep', false],
                    ['To lose a pencil', false],
                    ['To laugh loudly', false],
                ],
            ],
            [
                'name' => 'Fill in a suitable phrasal verb: Arjun decided to _______ painting as a new hobby. (take up / take after)',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Phrasal Verbs',
                'solution' => '"take up" means to start a new hobby or activity.',
                'options' => [
                    ['take up', true],
                    ['take after', false],
                    ['take off', false],
                    ['put off', false],
                ],
            ],
            [
                'name' => 'Identify the palindrome word in this sentence: "Naman and Nitin watched a racecar at the show."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Palindromes',
                'solution' => '"racecar" (and Naman / Nitin) reads the same forwards and backwards; "racecar" is the 7-letter palindrome.',
                'options' => [
                    ['racecar', true],
                    ['watched', false],
                    ['show', false],
                    ['and', false],
                ],
            ],
            [
                'name' => 'Identify the palindrome word in this sentence: "Read the sign carefully: noon is when we meet."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Palindromes',
                'solution' => '"noon" spells the exact same forwards and backwards (n-o-o-n).',
                'options' => [
                    ['noon', true],
                    ['sign', false],
                    ['meet', false],
                    ['read', false],
                ],
            ],

            // Section B — Suffixes & Confusing Word Pairs (Q21-Q26)
            [
                'name' => 'Split "quietly" into its root word and suffix:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Suffixes & Confusing Word Pairs',
                'solution' => '"quietly" splits into root word "quiet" + suffix "-ly".',
                'options' => [
                    ['Root: quiet | Suffix: -ly', true],
                    ['Root: qui | Suffix: -etly', false],
                    ['Root: quietl | Suffix: -y', false],
                    ['Root: qu | Suffix: -ietly', false],
                ],
            ],
            [
                'name' => 'Split "guidance" into its root word and suffix:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Suffixes',
                'solution' => '"guidance" splits into root word "guide" + suffix "-ance".',
                'options' => [
                    ['Root: guide | Suffix: -ance', true],
                    ['Root: gui | Suffix: -dance', false],
                    ['Root: guid | Suffix: -eance', false],
                    ['Root: gu | Suffix: -idance', false],
                ],
            ],
            [
                'name' => 'Add a suitable suffix to "courage" to form an adjective:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Suffixes',
                'solution' => 'Adding "-ous" to "courage" forms the adjective "courageous".',
                'options' => [
                    ['courageous', true],
                    ['couragely', false],
                    ['couragement', false],
                    ['courageer', false],
                ],
            ],
            [
                'name' => 'Add a suitable suffix to "appreciate" to form a noun:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Suffixes',
                'solution' => 'Adding "-tion" to "appreciate" forms the noun "appreciation".',
                'options' => [
                    ['appreciation', true],
                    ['appreciateful', false],
                    ['appreciately', false],
                    ['appreciateer', false],
                ],
            ],
            [
                'name' => 'Choose "say" or "tell": Please _______ me the truth about what happened.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Confusing Word Pairs',
                'solution' => 'We use "tell" when followed by a listener/indirect object ("tell me").',
                'options' => [
                    ['tell', true],
                    ['say', false],
                ],
            ],
            [
                'name' => 'Choose "look" or "see": Did you _______ at the notice board to _______ the new dates?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Confusing Word Pairs',
                'solution' => 'We "look at" something intentionally to "see" what is written.',
                'options' => [
                    ['look / see', true],
                    ['see / look', false],
                    ['saw / looked', false],
                    ['looking / seeing', false],
                ],
            ],

            // Section B — Tenses & Sentence Types (Q27-Q32)
            [
                'name' => 'Identify the tense of the verb: "Many families have brought their pets to the clinic."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Tenses & Sentence Types',
                'solution' => '"have brought" uses "have + past participle", which is Present Perfect tense.',
                'options' => [
                    ['Present Perfect', true],
                    ['Present Perfect Continuous', false],
                    ['Simple Past', false],
                    ['Past Continuous', false],
                ],
            ],
            [
                'name' => 'Identify the tense of the verb: "The narrator has been practising the story for an hour."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Tenses',
                'solution' => '"has been practising" uses "has + been + verb-ing", which is Present Perfect Continuous tense.',
                'options' => [
                    ['Present Perfect Continuous', true],
                    ['Present Perfect', false],
                    ['Simple Present', false],
                    ['Past Perfect', false],
                ],
            ],
            [
                'name' => 'Fill in the present perfect form of "write": The author _______ several humorous stories about animals.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Present Perfect Tense',
                'solution' => 'With singular subject "The author", Present Perfect is "has written".',
                'options' => [
                    ['has written', true],
                    ['have written', false],
                    ['was writing', false],
                    ['writes', false],
                ],
            ],
            [
                'name' => 'Fill in the present perfect continuous form of "work": The volunteers _______ on the animal shelter project all morning.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Present Perfect Continuous Tense',
                'solution' => 'With plural subject "The volunteers", Present Perfect Continuous is "have been working".',
                'options' => [
                    ['have been working', true],
                    ['has been working', false],
                    ['had working', false],
                    ['are work', false],
                ],
            ],
            [
                'name' => 'Identify the kind of sentence and add punctuation: "how quickly the hours passed"',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sentence Types',
                'solution' => 'It expresses strong wonder/feeling -> Exclamatory sentence ending with "!": "How quickly the hours passed!"',
                'options' => [
                    ['Kind: Exclamatory | Punctuation: How quickly the hours passed!', true],
                    ['Kind: Interrogative | Punctuation: How quickly the hours passed?', false],
                    ['Kind: Imperative | Punctuation: How quickly the hours passed.', false],
                    ['Kind: Declarative | Punctuation: how quickly the hours passed,', false],
                ],
            ],
            [
                'name' => 'Identify the kind of sentence and add punctuation: "when will the guests arrive for tea"',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sentence Types',
                'solution' => 'It asks a direct question -> Interrogative sentence ending with "?": "When will the guests arrive for tea?"',
                'options' => [
                    ['Kind: Interrogative | Punctuation: When will the guests arrive for tea?', true],
                    ['Kind: Exclamatory | Punctuation: When will the guests arrive for tea!', false],
                    ['Kind: Imperative | Punctuation: When will the guests arrive for tea.', false],
                    ['Kind: Declarative | Punctuation: when will the guests arrive for tea,', false],
                ],
            ],

            // Section B — Extra Grammar, Limerick & Politeness Checks (Q33-Q42)
            [
                'name' => 'Arrange in increasing order of pace (sprint, walk, run):',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Pace, Limerick & Politeness Checks',
                'solution' => 'From slowest to fastest pace: walk -> run -> sprint.',
                'options' => [
                    ['walk -> run -> sprint', true],
                    ['sprint -> run -> walk', false],
                    ['run -> walk -> sprint', false],
                    ['walk -> sprint -> run', false],
                ],
            ],
            [
                'name' => 'Which word means "a learned person"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary',
                'solution' => 'A "scholar" is a learned or well-educated person.',
                'options' => [
                    ['scholar', true],
                    ['blunder', false],
                    ['currant', false],
                    ['drum', false],
                ],
            ],
            [
                'name' => 'Which word means "careless mistakes"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary',
                'solution' => '"blunders" are careless or embarrassing mistakes.',
                'options' => [
                    ['blunders', true],
                    ['spectacles', false],
                    ['scholars', false],
                    ['limericks', false],
                ],
            ],
            [
                'name' => 'What makes a limerick funny and light-hearted?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Poetic Forms',
                'solution' => 'Playful, nonsensical rhymes and an unexpected twist make a limerick funny and light-hearted.',
                'options' => [
                    ['Nonsensical rhymes and an unexpected twist', true],
                    ['A long tragic speech', false],
                    ['A list of maths formulas', false],
                    ['Zero rhythm or rhyme', false],
                ],
            ],
            [
                'name' => 'Fill in "hear" or "listen": Did you _______ that soft knock at the door? Let\'s _______ closely.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Confusing Word Pairs',
                'solution' => 'We "hear" a sudden knock, and then "listen" closely with attention.',
                'options' => [
                    ['hear / listen', true],
                    ['listen / hear', false],
                ],
            ],
            [
                'name' => 'Fill in "live" or "stay": She will _______ at her grandmother\'s house while she is visiting the town.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Confusing Word Pairs',
                'solution' => 'For a temporary visit at someone’s house, we use "stay".',
                'options' => [
                    ['stay', true],
                    ['live', false],
                ],
            ],
            [
                'name' => 'Which hidden animal name shares the ending letters "-ion" in "connection" (lion / hen)?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Word Puzzles',
                'solution' => '"lion" shares the "-ion" ending of "connection" (while "hen" does not fit).',
                'options' => [
                    ['lion', true],
                    ['hen', false],
                ],
            ],
            [
                'name' => 'Which hidden animal name matches a letter in "dinosaur" (ox / pig)?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Word Puzzles',
                'solution' => '"ox" shares the vowel "o" found in "dinosaur".',
                'options' => [
                    ['ox', true],
                    ['pig', false],
                ],
            ],
            [
                'name' => 'What does "Vasudhaiva Kutumbakam" encourage across people and cultures?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Cultural Values',
                'solution' => 'It encourages unity, kindness, and empathy across all people as one global family.',
                'options' => [
                    ['Unity, kindness, and empathy', true],
                    ['Rivalry and division', false],
                    ['Silence and anger', false],
                    ['Selfishness and pride', false],
                ],
            ],
            [
                'name' => 'What is a polite way to respond when someone disagrees with you in class?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Politeness & Communication',
                'solution' => 'Listening calmly and sharing your point respectfully keeps discussions friendly and constructive.',
                'options' => [
                    ['Listen calmly and share your point respectfully', true],
                    ['Shout over them until they stop talking', false],
                    ['Walk out of the classroom slamming the door', false],
                    ['Laugh at their idea without listening', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'Notice Writing: Which formal notice (in third person, with heading, date, time, venue, and contact) announces a School Storytelling & Limerick Competition for Grades 6–8?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Questions 43–50)',
                'solution' => 'It uses proper third-person notice format with heading, target grades, date, time, venue, and contact person.',
                'options' => [
                    ['NOTICE: Storytelling & Limerick Contest | Interested students of Grades 6–8 may register for the Storytelling & Limerick Competition on 25 August at 11:00 a.m. in the Auditorium. Contact: Kabir (Literary Secretary).', true],
                    ['Yo friends! Tell funny poems sometime next month maybe!', false],
                    ['Contest story auditorium.', false],
                    ['Grades 6–8 are banned from telling stories.', false],
                ],
            ],
            [
                'name' => 'Limerick Writing: Which five-line humorous limerick follows the AABBA rhyme scheme with a playful character and a surprising final line?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Limerick Writing',
                'solution' => 'Lines 1, 2, and 5 rhyme (-ew), and lines 3 and 4 rhyme (-oat), following the classic AABBA limerick form.',
                'options' => [
                    ['A cheerful young painter named Drew, / Mixed purple, banana, and blue. / He painted his goat, / In a polka-dot coat, / And the goat shouted, "Thanks, what a view!"', true],
                    ['Yesterday we walked to the school library and borrowed three books on birds.', false],
                    ['Drew / Blue / Goat / Coat / Cat', false],
                    ['Humour is never written in five-line poems.', false],
                ],
            ],
            [
                'name' => 'Short Story from a Play Idea: Which five-sentence story turns a funny moment of forgetting polite instructions into a short story with a friendly resolution?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Short Story',
                'solution' => 'It shows initial excitement/slip-up, embarrassment, kind laughter, and a warm friendly ending.',
                'options' => [
                    ['Before Uncle Dev arrived, Mother reminded me not to talk with my mouth full. Eager to greet him, I stuffed a laddoo in first and mumbled a funny squeak! I blushed bright red, but Uncle Dev chuckled kindly and we enjoyed tea.', true],
                    ['Laddoo tea mouth squeak.', false],
                    ['When Uncle Dev arrived, I hid under the bed and screamed.', false],
                    ['Forgetting polite rules always ends friendships.', false],
                ],
            ],
            [
                'name' => 'Doctor–Patient Dialogue: Which four-line dialogue between a doctor and patient with a cough and cold or dry lips gives a simple solution and extra advice?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Doctor–Patient Dialogue',
                'solution' => 'It includes clear symptoms, calm reassurance, a simple remedy, and practical preventive advice.',
                'options' => [
                    ['Patient: "Doctor, I have a mild cough and dry, chapped lips." Doctor: "You have a seasonal cold and slight dehydration." Patient: "What should I do?" Doctor: "Sip warm water, apply lip balm, and avoid icy drinks for a few days."', true],
                    ['Patient: "Cough." Doctor: "Eat twenty ice cubes immediately."', false],
                    ['Cough balm water drink.', false],
                    ['Doctors never advise drinking warm water.', false],
                ],
            ],
            [
                'name' => 'Phrasal Verbs in Context: Which response uses three different phrasal verbs (look after, put off, run into) accurately in clear sentences?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Phrasal Verbs in Context',
                'solution' => 'All three ("look after" = care for, "put off" = postpone, "run into" = meet unexpectedly) are used accurately.',
                'options' => [
                    ['1. We should look after stray animals gently. 2. Do not put off your homework until midnight. 3. I was glad to run into my cousin at the book fair.', true],
                    ['1. Look after the ceiling. 2. Put off a spoon. 3. Run into sleep.', false],
                    ['1. Stray homework fair. 2. Look put run.', false],
                    ['1. Put after homework. 2. Run off books.', false],
                ],
            ],
            [
                'name' => 'Sentence Types & Punctuation: Which set gives one declarative, one interrogative, one imperative, and one exclamatory sentence with proper end punctuation?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Sentence Types & Punctuation',
                'solution' => 'Each sentence matches its type and uses the correct ending mark (., ?, ., !).',
                'options' => [
                    ['Declarative: Uncle Dev cared for the mynah. Interrogative: Have you read this limerick? Imperative: Please pass the fruit bowl. Exclamatory: How polite Rohan was!', true],
                    ['Declarative: Pass the bowl? Interrogative: How polite! Imperative: Rohan read.', false],
                    ['Mynah bowl limerick polite.', false],
                    ['Every sentence must end with an exclamation mark.', false],
                ],
            ],
            [
                'name' => 'Present Perfect & Present Perfect Continuous: Which pair gives one sentence in present perfect and one in present perfect continuous?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Verb Tenses',
                'solution' => 'Sentence 1 uses "have visited" (Present Perfect); Sentence 2 uses "has been writing" (Present Perfect Continuous).',
                'options' => [
                    ['Present Perfect: Neighbourhood children have visited Uncle Dev. Present Perfect Continuous: He has been writing bird notes since morning.', true],
                    ['Present Perfect: Children visit Dev. Present Perfect Continuous: He wrote notes.', false],
                    ['Present Perfect: Visit note. Present Perfect Continuous: Morning bird.', false],
                    ['Present Perfect: Children will visit. Present Perfect Continuous: He is write.', false],
                ],
            ],
            [
                'name' => 'Politeness, Humour & Community: Which three-sentence response explains why good manners and light-hearted humour help people get along well?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Politeness & Humour',
                'solution' => 'It connects respectful manners and kind humour to easing tension and building strong friendships.',
                'options' => [
                    ['Good manners show respect and make guests, classmates, and elders feel valued. Light-hearted humour softens small slip-ups so nobody feels embarrassed. Together, politeness and kindness help communities live together peacefully.', true],
                    ['Manner humour guest peace.', false],
                    ['Mocking others harshly helps people get along better.', false],
                    ['Good manners are unnecessary at home or school.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Wit and Humour, Assessment-1',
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
