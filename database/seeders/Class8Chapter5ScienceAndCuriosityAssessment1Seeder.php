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

class Class8Chapter5ScienceAndCuriosityAssessment1Seeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("Science and Curiosity, Assessment-1") under CBSE/NCERT -> Class 8 -> English -> Chapter 5: Science and Curiosity.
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
            .'A curious student placed a single drop of pond water on a glass slide and viewed it under a school microscope after a rainy afternoon. '
            .'Tiny organisms darted across the field of view, turning an ordinary drop of water into a lively miniature world. '
            .'The student sketched what appeared and shared the drawings with the science teacher the next morning.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'For decades, women in science have overcome limited opportunities to make landmark contributions in astronomy, chemistry, medicine, and space research. '
            .'Today, young girls reading about earlier pioneers see role models who proved that persistence and talent can break long-standing barriers. '
            .'Mentorship, encouragement, and equal access continue to help new generations reach even higher goals.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'Where did the student get the drop of water, and what instrument was used to view it?',
                'description' => $passage1,
                'solution' => 'The student took a drop of pond water and viewed it under a school microscope.',
                'options' => [
                    ['From a pond; viewed under a school microscope', true],
                    ['From a kitchen tap; viewed through a telescope', false],
                    ['From a river; viewed with a magnifying mirror', false],
                    ['From a rain barrel; viewed with binoculars', false],
                ],
            ],
            [
                'name' => 'What did the student see moving across the field of view?',
                'description' => $passage1,
                'solution' => 'Tiny organisms darted across the field of view.',
                'options' => [
                    ['Tiny organisms darting across the field of view', true],
                    ['Bright stars and planets spinning rapidly', false],
                    ['Green leaves floating down a stream', false],
                    ['Grains of sand blowing in the wind', false],
                ],
            ],
            [
                'name' => 'What did the student do with the observations the next morning?',
                'description' => $passage1,
                'solution' => 'The student sketched what appeared and shared the drawings with the science teacher the next morning.',
                'options' => [
                    ['Shared the sketched drawings with the science teacher', true],
                    ['Threw the glass slide into the pond', false],
                    ['Erased the drawings before assembly', false],
                    ['Kept the observations hidden in a locker', false],
                ],
            ],
            [
                'name' => 'Why did the ordinary drop of water seem like a miniature world?',
                'description' => $passage1,
                'solution' => 'Viewing it under the microscope revealed tiny organisms darting about with lively activity.',
                'options' => [
                    ['Because the microscope revealed tiny organisms darting actively inside it', true],
                    ['Because the water turned bright red on the glass slide', false],
                    ['Because a small fish jumped out of the drop', false],
                    ['Because the drop froze into a crystal globe', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Tiny _______ darted across the field of view under the lens.',
                'description' => $passage1,
                'solution' => 'The passage states: "Tiny organisms darted across the field of view".',
                'options' => [
                    ['organisms', true],
                    ['pebbles', false],
                    ['sparks', false],
                    ['feathers', false],
                ],
            ],
            [
                'name' => 'True or False: The student threw away the sketches without showing them to anyone.',
                'description' => $passage1,
                'solution' => 'False. The student shared the drawings with the science teacher the next morning.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'In which fields have women made landmark contributions according to the passage?',
                'description' => $passage2,
                'solution' => 'The passage names astronomy, chemistry, medicine, and space research.',
                'options' => [
                    ['Astronomy, chemistry, medicine, and space research', true],
                    ['Only sports and music competitions', false],
                    ['Carpentry and ship-building only', false],
                    ['Railway scheduling and road paving', false],
                ],
            ],
            [
                'name' => 'How do earlier pioneers inspire young girls today?',
                'description' => $passage2,
                'solution' => 'They serve as role models who proved that persistence and talent can break long-standing barriers.',
                'options' => [
                    ['As role models proving persistence and talent can break barriers', true],
                    ['By showing that science requires no hard work at all', false],
                    ['By advising students to avoid laboratories', false],
                    ['By keeping all discoveries secret from schools', false],
                ],
            ],
            [
                'name' => 'What factors continue to help new generations reach higher goals?',
                'description' => $passage2,
                'solution' => 'Mentorship, encouragement, and equal access continue to help new generations reach even higher goals.',
                'options' => [
                    ['Mentorship, encouragement, and equal access', true],
                    ['Limited opportunities and strict silence', false],
                    ['Avoiding questions and skipping experiments', false],
                    ['Working alone without any guidance', false],
                ],
            ],
            [
                'name' => 'What had women in science overcome for decades?',
                'description' => $passage2,
                'solution' => 'For decades, women in science overcame limited opportunities and long-standing barriers.',
                'options' => [
                    ['Limited opportunities and long-standing barriers', true],
                    ['Too many holidays and easy exams', false],
                    ['A shortage of pencils and notebooks', false],
                    ['Rainy weather in coastal towns', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: What message does this passage convey?',
                'description' => $passage2,
                'solution' => 'Persistence, mentorship, and equal opportunity enable women to achieve great milestones in science.',
                'options' => [
                    ['Persistence, mentorship, and equal opportunity enable women to achieve great milestones in science', true],
                    ['Scientific discovery happens without effort or learning', false],
                    ['Past pioneers had no challenges to overcome', false],
                    ['Young girls should not read about earlier scientists', false],
                ],
            ],
            [
                'name' => 'True or False: The passage mentions that mentorship and equal access support new generations.',
                'description' => $passage2,
                'solution' => 'True. The final sentence highlights mentorship, encouragement, and equal access.',
                'options' => [
                    ['True', true],
                    ['False', false],
                ],
            ],

            // Section B — Grammar & Vocabulary (Q13-Q42)
            [
                'name' => 'Complete with vowels (official rule that controls how something is done): R _ G _ L _ T _ _ N',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOWEL WORDS, MERGED WORDS, ADJECTIVES & IDIOMS',
                'solution' => 'Filling in E, U, A, I, O forms "REGULATION".',
                'options' => [
                    ['REGULATION', true],
                    ['RAGALATION', false],
                    ['REGILUTION', false],
                    ['ROGOLATION', false],
                ],
            ],
            [
                'name' => 'Complete with vowels (join or blend to form a single entity): F _ S _',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOWEL WORDS, MERGED WORDS, ADJECTIVES & IDIOMS',
                'solution' => 'Filling in U and E forms "FUSE".',
                'options' => [
                    ['FUSE', true],
                    ['FASE', false],
                    ['FOSI', false],
                    ['FISA', false],
                ],
            ],
            [
                'name' => 'Combine "breakfast" + "lunch" to form a merged (portmanteau) word:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOWEL WORDS, MERGED WORDS, ADJECTIVES & IDIOMS',
                'solution' => '"Brunch" blends "breakfast" and "lunch".',
                'options' => [
                    ['brunch', true],
                    ['brealunch', false],
                    ['lunchfast', false],
                    ['breaklunch', false],
                ],
            ],
            [
                'name' => 'Combine "web" + "seminar" to form a merged (portmanteau) word:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOWEL WORDS, MERGED WORDS, ADJECTIVES & IDIOMS',
                'solution' => '"Webinar" blends "web" and "seminar".',
                'options' => [
                    ['webinar', true],
                    ['websem', false],
                    ['semweb', false],
                    ['webseminar', false],
                ],
            ],
            [
                'name' => 'Choose the right adjective for "worry":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOWEL WORDS, MERGED WORDS, ADJECTIVES & IDIOMS',
                'solution' => '"Nagging worry" describes a persistent, troubling worry.',
                'options' => [
                    ['nagging', true],
                    ['delighted', false],
                    ['sunny', false],
                    ['wooden', false],
                ],
            ],
            [
                'name' => 'Choose the right adjective for "expression":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOWEL WORDS, MERGED WORDS, ADJECTIVES & IDIOMS',
                'solution' => '"Sheepish expression" describes an embarrassed or shy look.',
                'options' => [
                    ['sheepish', true],
                    ['narrow', false],
                    ['rocky', false],
                    ['liquid', false],
                ],
            ],
            [
                'name' => 'Match the idiom "keep an eye on" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOWEL WORDS, MERGED WORDS, ADJECTIVES & IDIOMS',
                'solution' => '"Keep an eye on" means to watch or monitor closely.',
                'options' => [
                    ['watch closely', true],
                    ['forget completely', false],
                    ['close your eyes', false],
                    ['walk away fast', false],
                ],
            ],
            [
                'name' => 'Match the idiom "bird\'s-eye view" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOWEL WORDS, MERGED WORDS, ADJECTIVES & IDIOMS',
                'solution' => '"Bird\'s-eye view" means a wide, overall view from high above.',
                'options' => [
                    ['an overall view from above', true],
                    ['a tiny spot under a rock', false],
                    ['a feather on the ground', false],
                    ['a whisper in the dark', false],
                ],
            ],

            // Collective Nouns, -ish Adjectives, Suffixes, Acronyms, Clipping & Voice (Q21-Q30)
            [
                'name' => 'Complete the collective noun: a swarm of _______',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COLLECTIVE NOUNS, SUFFIXES, ACRONYMS & VOICE',
                'solution' => 'Insects such as bees or locusts gather in a "swarm".',
                'options' => [
                    ['locusts', true],
                    ['buildings', false],
                    ['ships', false],
                    ['mountains', false],
                ],
            ],
            [
                'name' => 'Complete the collective noun: a fleet of _______',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COLLECTIVE NOUNS, SUFFIXES, ACRONYMS & VOICE',
                'solution' => 'A group of ships sailing together is a "fleet of ships".',
                'options' => [
                    ['ships', true],
                    ['flowers', false],
                    ['stars', false],
                    ['books', false],
                ],
            ],
            [
                'name' => 'Add "-ish" to "green" to form an adjective meaning somewhat green:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COLLECTIVE NOUNS, SUFFIXES, ACRONYMS & VOICE',
                'solution' => '"Greenish" (green + -ish) means having a tinge of green.',
                'options' => [
                    ['greenish', true],
                    ['greenment', false],
                    ['greenship', false],
                    ['greenhood', false],
                ],
            ],
            [
                'name' => 'Add the right suffix (-ship / -ment / -hood) to "leader":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COLLECTIVE NOUNS, SUFFIXES, ACRONYMS & VOICE',
                'solution' => '"Leadership" uses the suffix "-ship" to mean the position or ability of a leader.',
                'options' => [
                    ['leadership', true],
                    ['leaderment', false],
                    ['leaderhood', false],
                    ['leaderish', false],
                ],
            ],
            [
                'name' => 'Add the right suffix (-ship / -ment / -hood) to "entertain":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COLLECTIVE NOUNS, SUFFIXES, ACRONYMS & VOICE',
                'solution' => '"Entertainment" uses "-ment" to form a noun from "entertain".',
                'options' => [
                    ['entertainment', true],
                    ['entertainhood', false],
                    ['entertainship', false],
                    ['entertainish', false],
                ],
            ],
            [
                'name' => 'Which word is an acronym (formed from initial letters)?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COLLECTIVE NOUNS, SUFFIXES, ACRONYMS & VOICE',
                'solution' => '"STEM" stands for Science, Technology, Engineering, and Mathematics.',
                'options' => [
                    ['STEM', true],
                    ['telescope', false],
                    ['microscope', false],
                    ['observatory', false],
                ],
            ],
            [
                'name' => 'Which word is formed by front clipping (dropping the beginning of a longer word)?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COLLECTIVE NOUNS, SUFFIXES, ACRONYMS & VOICE',
                'solution' => '"Phone" from "telephone" drops the front ("tele-"), so it is front clipping; "exam" from "examination" is back clipping.',
                'options' => [
                    ['phone (from telephone)', true],
                    ['exam (from examination)', false],
                    ['lab (from laboratory)', false],
                    ['photo (from photograph)', false],
                ],
            ],
            [
                'name' => 'Change to passive voice: "The committee announced the award winners yesterday." -> The award winners _______ yesterday.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COLLECTIVE NOUNS, SUFFIXES, ACRONYMS & VOICE',
                'solution' => 'Plural subject "The award winners" in Simple Past passive takes "were announced by the committee".',
                'options' => [
                    ['were announced by the committee', true],
                    ['was announced by the committee', false],
                    ['are announcing the committee', false],
                    ['announced by the committee', false],
                ],
            ],
            [
                'name' => 'Choose the passive verb: The spacecraft _______ carefully in orbit.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COLLECTIVE NOUNS, SUFFIXES, ACRONYMS & VOICE',
                'solution' => 'Passive voice uses "was + past participle": "was positioned".',
                'options' => [
                    ['was positioned', true],
                    ['positioned', false],
                    ['positioning', false],
                    ['were positioned', false],
                ],
            ],
            [
                'name' => 'Choose the passive verb: Samples _______ in the laboratory every week.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COLLECTIVE NOUNS, SUFFIXES, ACRONYMS & VOICE',
                'solution' => 'Plural subject "Samples" with habitual time ("every week") takes "are analysed".',
                'options' => [
                    ['are analysed', true],
                    ['analyse', false],
                    ['analysing', false],
                    ['is analysed', false],
                ],
            ],

            // Future Time References & Unit Knowledge Checks (Q31-Q42)
            [
                'name' => 'Choose the future form: Dark clouds are gathering; it _______ soon.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: FUTURE TIME & UNIT KNOWLEDGE',
                'solution' => 'Present evidence ("Dark clouds are gathering") predicts a near-future event with "is going to rain".',
                'options' => [
                    ['is going to rain', true],
                    ['rained', false],
                    ['was raining', false],
                    ['had rained', false],
                ],
            ],
            [
                'name' => 'Choose the future form: By 2030, engineers _______ new observatories.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: FUTURE TIME & UNIT KNOWLEDGE',
                'solution' => '"By 2030" indicates completion before a future year: Future Perfect ("will have built").',
                'options' => [
                    ['will have built', true],
                    ['build', false],
                    ['were building', false],
                    ['built', false],
                ],
            ],
            [
                'name' => 'In "Feathered Friend", how did Sven bring Claribel to the space station?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: FUTURE TIME & UNIT KNOWLEDGE',
                'solution' => 'Sven smuggled Claribel aboard on the last ferry from Earth.',
                'options' => [
                    ['He smuggled her aboard on the last ferry from Earth', true],
                    ['She flew there all alone through space', false],
                    ['The commander mailed her in a parcel', false],
                    ['She hatched inside a telescope', false],
                ],
            ],
            [
                'name' => 'In "Feathered Friend", what kind of work did Sven excel at in space?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: FUTURE TIME & UNIT KNOWLEDGE',
                'solution' => 'Sven excelled at collecting assorted girders in free fall and fusing them into place.',
                'options' => [
                    ['Collecting assorted girders in free fall and fusing them into place', true],
                    ['Cooking spicy meals in the station kitchen', false],
                    ['Painting portraits of distant planets', false],
                    ['Repairing bicycles on the lunar surface', false],
                ],
            ],
            [
                'name' => 'In "Magnifying Glass", what does the speaker compare "a scrap of chalk" to?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: FUTURE TIME & UNIT KNOWLEDGE',
                'solution' => 'Through the magnifying glass, a scrap of chalk looks like "a myriad shells".',
                'options' => [
                    ['A myriad shells', true],
                    ['A mountain peak', false],
                    ['A silver river', false],
                    ['A flock of birds', false],
                ],
            ],
            [
                'name' => 'In "Magnifying Glass", what does the speaker compare "an inch of moss" to?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: FUTURE TIME & UNIT KNOWLEDGE',
                'solution' => 'An inch of moss looks like "a forest—flowers and trees".',
                'options' => [
                    ['A forest with flowers and trees', true],
                    ['A dry sandy desert', false],
                    ['A frozen ocean', false],
                    ['A stone castle', false],
                ],
            ],
            [
                'name' => 'Which ancient Indian astronomer proposed a heliocentric-leaning model and explained eclipses scientifically?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: FUTURE TIME & UNIT KNOWLEDGE',
                'solution' => 'Āryabhaṭa (5th–6th century CE) explained Earth\'s rotation and the scientific causes of solar and lunar eclipses.',
                'options' => [
                    ['Āryabhaṭa', true],
                    ['Marco Polo', false],
                    ['Columbus', false],
                    ['Magellan', false],
                ],
            ],
            [
                'name' => 'Who built Jantar Mantar in New Delhi in 1724 along with observatories in four other cities?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: FUTURE TIME & UNIT KNOWLEDGE',
                'solution' => 'Maharaja Sawai Jai Singh II built the Jantar Mantar observatories in New Delhi, Jaipur, Ujjain, Varanasi, and Mathura.',
                'options' => [
                    ['Maharaja Sawai Jai Singh II', true],
                    ['Emperor Akbar', false],
                    ['King Krishnadeva Raya', false],
                    ['Sher Shah Suri', false],
                ],
            ],
            [
                'name' => 'Which ISRO scientist is popularly called the "Rocket Woman of India" and worked on Mars Orbiter Mission and Chandrayaan missions?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: FUTURE TIME & UNIT KNOWLEDGE',
                'solution' => 'Dr. Ritu Karidhal Srivastava is popularly known as the "Rocket Woman of India".',
                'options' => [
                    ['Dr. Ritu Karidhal Srivastava', true],
                    ['Kalpana Chawla', false],
                    ['Bibha Chowdhuri', false],
                    ['Janaki Ammal', false],
                ],
            ],
            [
                'name' => 'What do Augmented Reality (AR) and Virtual Reality (VR) help students do?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: FUTURE TIME & UNIT KNOWLEDGE',
                'solution' => 'AR and VR let students interact with digital or simulated 3D elements to understand complex concepts clearly.',
                'options' => [
                    ['Interact with digital or simulated elements to understand difficult ideas', true],
                    ['Replace all teachers and libraries with silence', false],
                    ['Travel physically to Mars without spacecraft', false],
                    ['Avoid reading science textbooks forever', false],
                ],
            ],
            [
                'name' => 'What does "sceptical" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: FUTURE TIME & UNIT KNOWLEDGE',
                'solution' => '"Sceptical" means doubtful, questioning, or not easily convinced without evidence.',
                'options' => [
                    ['Doubtful or questioning', true],
                    ['Completely certain', false],
                    ['Overly excited', false],
                    ['Careless and hasty', false],
                ],
            ],
            [
                'name' => 'What does "trailblazer" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: FUTURE TIME & UNIT KNOWLEDGE',
                'solution' => 'A "trailblazer" is a pioneer—someone who is the first to open a new path for others.',
                'options' => [
                    ['Someone who is the first to open a new path for others', true],
                    ['Someone who copies others silently', false],
                    ['Someone who refuses to try new ideas', false],
                    ['Someone who closes mountain trails', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'Science Exhibition Report: Which option uses a clear headline, byline, three-part structure, and past/passive style?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Report, Dialogue, Article, Merged Words, Future Time, Passive Voice & Pioneers)',
                'solution' => 'A formal report includes a headline, byline, date/place, sequence of activities, and past/passive verb forms.',
                'options' => [
                    ['Astronomy Night Amazes Students — By Nisha, Grade 8 | On 12 Dec, telescopes were mounted on the terrace, moon rocks were inspected, and prizes were awarded.', true],
                    ['Dear Diary, Today I looked through a microscope.', false],
                    ['Please bring your compass tomorrow morning!', false],
                    ['Stars, moon, pond, microscope.', false],
                ],
            ],
            [
                'name' => 'Dialogue Writing: Which option shows two classmates deciding between science models with emotional cues in brackets?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Report, Dialogue, Article, Merged Words, Future Time, Passive Voice & Pioneers)',
                'solution' => 'A strong dialogue includes bracketed cues, natural back-and-forth discussion, and a clear final choice.',
                'options' => [
                    ['Rohan: (eagerly) "Shall we build a water-drop microscope or a solar oven?" | Tara: (smiling) "Let\'s build the microscope—everyone can view pond life live!"', true],
                    ['Rohan: "Hello." | Tara: "Okay."', false],
                    ['Microscopes magnify tiny organisms.', false],
                    ['Stage cues go inside quotations.', false],
                ],
            ],
            [
                'name' => 'Technology Article: Which option best presents an article on "Science, Curiosity, and Everyday Learning"?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Report, Dialogue, Article, Merged Words, Future Time, Passive Voice & Pioneers)',
                'solution' => 'A well-structured article introduces curiosity, gives practical examples of tools/internet learning, and ends thoughtfully.',
                'options' => [
                    ['Science, Curiosity, and Everyday Learning | By Kabir — From simple lenses to safe online simulations, curious minds can explore micro-worlds and space every day.', true],
                    ['Internet means wires and screens.', false],
                    ['To The Librarian, Kindly issue two books.', false],
                    ['Read, click, close.', false],
                ],
            ],
            [
                'name' => 'Merged Words & Idioms: Which option uses merged words and "eye" idioms accurately?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Report, Dialogue, Article, Merged Words, Future Time, Passive Voice & Pioneers)',
                'solution' => '"Brunch", "webinar", "apple of one\'s eye", and "in the blink of an eye" are used naturally.',
                'options' => [
                    ['After a quick brunch, we joined an ISRO webinar. The comet vanished in the blink of an eye, delighting the young astronomer who is the apple of her teacher\'s eye.', true],
                    ['We ate brealunch at the websem in the blink of a nose.', false],
                    ['Never turn a blind ear to smoggy brunch.', false],
                    ['Motels are built inside microscopes.', false],
                ],
            ],
            [
                'name' => 'Future Time Expressions: Which option correctly expresses future events using schedules, plans, will, or Future Perfect?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Report, Dialogue, Article, Merged Words, Future Time, Passive Voice & Pioneers)',
                'solution' => 'Simple Present for schedules ("starts"), Present Progressive for plans ("are visiting"), and Future Perfect ("will have finished") are all accurate.',
                'options' => [
                    ['The science fair starts at 9 a.m. tomorrow. We are visiting the observatory this weekend, and by Monday we will have finished our report.', true],
                    ['The science fair will started at 9 a.m. yesterday.', false],
                    ['By Monday, we finished our report tomorrow.', false],
                    ['We are going to visited the observatory next week.', false],
                ],
            ],
            [
                'name' => 'Suffixes & Acronyms: Which option accurately uses words with -ship/-ment/-hood and clipped words or acronyms?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Report, Dialogue, Article, Merged Words, Future Time, Passive Voice & Pioneers)',
                'solution' => '"Partnership", "achievement", "STEM", and "photo" are all formed and used accurately.',
                'options' => [
                    ['Through teamwork and partnership, our STEM club achieved a major milestone. We even took a photo of the pond slide.', true],
                    ['Through partnerment and leaderhood, our stemish club took a photoment.', false],
                    ['Childship and entertainhood are acronyms.', false],
                    ['ISRO is a back clipping of laboratory.', false],
                ],
            ],
            [
                'name' => 'Passive Voice in Science Reports: Which option uses passive voice accurately for an observation, experiment, or space step?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Report, Dialogue, Article, Merged Words, Future Time, Passive Voice & Pioneers)',
                'solution' => '"Was placed", "were observed", and "was launched" all use proper passive voice construction.',
                'options' => [
                    ['A drop of pond water was placed on the slide. Tiny organisms were observed under the lens, and sketches were shared in class.', true],
                    ['A drop of pond water placed itself on the slide.', false],
                    ['Tiny organisms was observed under the lens.', false],
                    ['Sketches sharing in class by the student.', false],
                ],
            ],
            [
                'name' => 'Pioneers & Perseverance: Which option best explains how persistence and curiosity help scientists overcome doubts and make discoveries?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Report, Dialogue, Article, Merged Words, Future Time, Passive Voice & Pioneers)',
                'solution' => 'Curiosity inspires bold questions, and persistence helps trailblazers—including women pioneers—overcome scepticism and barriers.',
                'options' => [
                    ['Curiosity sparks bold questions, while persistence helps trailblazers—like Bibha Chowdhuri and Ritu Karidhal—overcome doubts and barriers to achieve lasting breakthroughs.', true],
                    ['Scientists give up as soon as anyone doubts their ideas.', false],
                    ['Persistence is unnecessary when experiments succeed on the first try.', false],
                    ['Only people with expensive telescopes can ask scientific questions.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Science and Curiosity, Assessment-1',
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
