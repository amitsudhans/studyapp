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

class Class7Chapter1LearningTogetherSeeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("Learning Together, Assessment") under CBSE/NCERT -> Class 7 -> English -> Chapter 1: Learning Together.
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
                'name' => 'Chapter 1: Learning Together',
                'subject_id' => $subject->id,
                'standard_id' => $standard->id,
            ],
            ['syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (Questions 1–6)\n"
            .'Riya wanted to join the school science club, yet she hesitated because she had never spoken in front of a large group. '
            .'When her elder cousin pointed out how calmly she explained experiments at home, Riya decided to step into the club room after assembly. '
            .'The teacher welcomed her warmly, gave her a simple task to observe plants, and encouraged her to share her notes the next week.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'For weeks, Salim tried to carve a smooth wooden spoon, but each time the blade slipped and left a rough edge. '
            .'Instead of tossing the wood aside, he watched a potter at the market shape clay patiently until the wheel spun evenly. '
            .'Returning to his workbench, Salim worked slowly and carefully, finally shaping a neat spoon he felt proud to show his family.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'Why did Riya hesitate before joining the school science club?',
                'description' => $passage1,
                'solution' => 'She hesitated because she had never spoken in front of a large group.',
                'options' => [
                    ['Because she had never spoken in front of a large group', true],
                    ['Because she disliked studying plants and science', false],
                    ['Because the club room was always locked', false],
                    ['Because her elder cousin told her not to join', false],
                ],
            ],
            [
                'name' => "How did Riya's elder cousin encourage her?",
                'description' => $passage1,
                'solution' => 'Her elder cousin pointed out how calmly she explained experiments at home.',
                'options' => [
                    ['By pointing out how calmly she explained experiments at home', true],
                    ['By writing her science notes for her', false],
                    ['By asking her to stay home from assembly', false],
                    ['By buying her a telescope', false],
                ],
            ],
            [
                'name' => 'What simple task did the teacher give Riya on her first visit?',
                'description' => $passage1,
                'solution' => 'The teacher gave her a simple task to observe plants.',
                'options' => [
                    ['To observe plants', true],
                    ['To build a wooden boat', false],
                    ['To memorise a long poem', false],
                    ['To paint the assembly hall', false],
                ],
            ],
            [
                'name' => 'What did the teacher ask Riya to do the following week?',
                'description' => $passage1,
                'solution' => 'The teacher encouraged her to share her notes the next week.',
                'options' => [
                    ['To share her notes with the club', true],
                    ['To leave the science club', false],
                    ['To clean the market square', false],
                    ['To cook lunch for everyone', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Riya stepped into the club room after _______ once she felt encouraged.',
                'description' => $passage1,
                'solution' => 'The passage states: "Riya decided to step into the club room after assembly."',
                'options' => [
                    ['assembly', true],
                    ['midnight', false],
                    ['dinner', false],
                    ['sunset', false],
                ],
            ],
            [
                'name' => 'True or False: The teacher turned Riya away because she had never spoken on a stage before.',
                'description' => $passage1,
                'solution' => 'False. The teacher welcomed her warmly and gave her a simple task.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'What was Salim trying to make at the start of the passage?',
                'description' => $passage2,
                'solution' => 'Salim was trying to carve a smooth wooden spoon.',
                'options' => [
                    ['A smooth wooden spoon', true],
                    ['A clay water pot', false],
                    ['A twin-hulled catamaran', false],
                    ['A paper kite', false],
                ],
            ],
            [
                'name' => 'What happened when Salim tried to shape the wood earlier?',
                'description' => $passage2,
                'solution' => 'Each time, the blade slipped and left a rough edge.',
                'options' => [
                    ['The blade slipped and left a rough edge', true],
                    ['The wood turned into gold overnight', false],
                    ['The spoon broke into sawdust immediately', false],
                    ['The wood floated away down a river', false],
                ],
            ],
            [
                'name' => 'What did Salim observe at the market, and how did it help him?',
                'description' => $passage2,
                'solution' => 'He watched a potter shape clay patiently until the wheel spun evenly, inspiring him to work slowly and carefully.',
                'options' => [
                    ['He watched a potter shape clay patiently, which inspired him to work slowly and carefully', true],
                    ['He bought a steel spoon from a shop so he could quit carving', false],
                    ['He asked a carpenter to carve the spoon for him', false],
                    ['He learned to paint wooden bowls bright blue', false],
                ],
            ],
            [
                'name' => 'How did Salim feel once he finally shaped the spoon?',
                'description' => $passage2,
                'solution' => 'He felt proud to show the neat spoon to his family.',
                'options' => [
                    ['Proud to show it to his family', true],
                    ['Upset and disappointed', false],
                    ['Ashamed to keep it at home', false],
                    ['Bored and sleepy', false],
                ],
            ],
            [
                'name' => "Multiple Choice: What lesson does Salim's experience show?",
                'description' => $passage2,
                'solution' => 'Careful effort and learning from mistakes lead to success.',
                'options' => [
                    ['Careful effort and learning from mistakes lead to success', true],
                    ['You should quit whenever a task feels tricky at first', false],
                    ['Wooden spoons never need smooth edges', false],
                    ['Only potters can work patiently', false],
                ],
            ],
            [
                'name' => 'True or False: Salim threw away the wood and never tried again.',
                'description' => $passage2,
                'solution' => 'False. Instead of tossing the wood aside, he learned patience and finally shaped a neat spoon.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section B — Sound Words, Boats, Distance Words & Sensory Vocabulary (Q13-Q20)
            [
                'name' => 'Match the sound word to its meaning: to make a soft dry sound like moving leaves or paper',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sound Words, Boats, Distance & Sensory Vocabulary',
                'solution' => '"rustle" means making a soft dry sound like leaves or paper moving.',
                'options' => [
                    ['rustle', true],
                    ['shriek', false],
                    ['sob', false],
                    ['crash', false],
                ],
            ],
            [
                'name' => 'Match the sound word to its meaning: to cry with loud, catching breaths',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sound Words',
                'solution' => '"sob" means crying noisily with catching breaths.',
                'options' => [
                    ['sob', true],
                    ['murmur', false],
                    ['rustle', false],
                    ['whisper', false],
                ],
            ],
            [
                'name' => 'Which water craft is a traditional twin-hulled boat often linked with coastal waters?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Boats Vocabulary',
                'solution' => 'A "catamaran" is a traditional twin-hulled (or multi-hulled) boat used in coastal waters.',
                'options' => [
                    ['catamaran', true],
                    ['helicopter', false],
                    ['tractor', false],
                    ['bicycle', false],
                ],
            ],
            [
                'name' => 'Which water craft is a small, narrow boat pointed at both ends and moved with a paddle?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Boats Vocabulary',
                'solution' => 'A "canoe" is a small, narrow boat pointed at both ends and moved with a paddle.',
                'options' => [
                    ['canoe', true],
                    ['tug', false],
                    ['train', false],
                    ['aeroplane', false],
                ],
            ],
            [
                'name' => 'Classify "a stone\'s throw" as showing near or far distance:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Distance Words',
                'solution' => '"a stone\'s throw" means very close by (near distance).',
                'options' => [
                    ['Near distance', true],
                    ['Far distance', false],
                ],
            ],
            [
                'name' => 'Classify "afar" or "beyond" as showing near or far distance:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Distance Words',
                'solution' => '"afar" and "beyond" both indicate far distance.',
                'options' => [
                    ['Far distance', true],
                    ['Near distance', false],
                ],
            ],
            [
                'name' => 'Identify the sense linked with "panorama" or "glimpse":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sensory Vocabulary',
                'solution' => 'Both "panorama" (wide view) and "glimpse" (quick look) are linked to the sense of sight.',
                'options' => [
                    ['Sight', true],
                    ['Taste', false],
                    ['Smell', false],
                    ['Touch', false],
                ],
            ],
            [
                'name' => 'Identify the sense linked with "perfume" (or "fragrance"): ',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sensory Vocabulary',
                'solution' => '"perfume" is linked to the sense of smell.',
                'options' => [
                    ['Smell', true],
                    ['Hearing', false],
                    ['Sight', false],
                    ['Touch', false],
                ],
            ],

            // Section B — Prepositions vs. Adverbs & Modal Verbs (Q21-Q26)
            [
                'name' => 'Identify whether "up" is a preposition or adverb: She climbed up the hill to watch the sunrise.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Prepositions vs. Adverbs',
                'solution' => '"up" has an object ("the hill") showing direction toward a noun phrase, so it is a Preposition.',
                'options' => [
                    ['Preposition', true],
                    ['Adverb', false],
                ],
            ],
            [
                'name' => 'Identify whether "down" is a preposition or adverb: The leaves drifted down slowly.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Prepositions vs. Adverbs',
                'solution' => '"down" has no noun object following it and modifies the verb "drifted", so it is an Adverb.',
                'options' => [
                    ['Adverb', true],
                    ['Preposition', false],
                ],
            ],
            [
                'name' => 'Fill in a suitable preposition: The student sat _______ two classmates in the reading room. (between / among)',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Prepositions',
                'solution' => '"between" is used when referring to two distinct people or things ("two classmates").',
                'options' => [
                    ['between', true],
                    ['among', false],
                    ['under', false],
                    ['above', false],
                ],
            ],
            [
                'name' => 'Fill in a suitable preposition: They walked _______ the quiet garden path. (along / from)',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Prepositions',
                'solution' => '"along" shows moving forward following the length of the garden path.',
                'options' => [
                    ['along', true],
                    ['from', false],
                    ['between', false],
                    ['inside', false],
                ],
            ],
            [
                'name' => 'Identify the modal verb and its function: "You can solve this puzzle if you stay patient."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Modal Verbs',
                'solution' => '"can" is the modal verb expressing ability.',
                'options' => [
                    ['Modal: can | Function: Ability', true],
                    ['Modal: solve | Function: Compulsion', false],
                    ['Modal: if | Function: Past habit', false],
                    ['Modal: stay | Function: Permission', false],
                ],
            ],
            [
                'name' => 'Identify the modal verb and its function: "Dark clouds are gathering; it might rain soon."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Modal Verbs',
                'solution' => '"might" is the modal verb expressing possibility.',
                'options' => [
                    ['Modal: might | Function: Possibility', true],
                    ['Modal: are | Function: Obligation', false],
                    ['Modal: soon | Function: Polite request', false],
                    ['Modal: rain | Function: Ability', false],
                ],
            ],

            // Section B — Similes, Metaphors & Word Meanings (Q27-Q34)
            [
                'name' => 'Identify Simile or Metaphor: "His voice was music to the tired listeners."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Similes, Metaphors & Word Meanings',
                'solution' => 'It directly equates "his voice" with "music" without using "like" or "as", so it is a Metaphor.',
                'options' => [
                    ['Metaphor', true],
                    ['Simile', false],
                ],
            ],
            [
                'name' => 'Identify Simile or Metaphor: "The runner moved as swiftly as the wind."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Similes & Metaphors',
                'solution' => 'It compares the runner to the wind using "as ... as", so it is a Simile.',
                'options' => [
                    ['Simile', true],
                    ['Metaphor', false],
                ],
            ],
            [
                'name' => 'Transform this simile into a metaphor: "Her smile was as bright as morning sunshine."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Transforming Figurative Language',
                'solution' => 'Removing "as ... as" turns it into a direct metaphor: "Her smile was morning sunshine."',
                'options' => [
                    ['Her smile was morning sunshine.', true],
                    ['Her smile was like morning sunshine.', false],
                    ['She smiled in the morning.', false],
                    ['Sunshine is as bright as a smile.', false],
                ],
            ],
            [
                'name' => 'Transform this metaphor into a simile: "The classroom was a buzzing beehive."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Transforming Figurative Language',
                'solution' => 'Adding "like" turns the metaphor into a simile: "The classroom was like a buzzing beehive."',
                'options' => [
                    ['The classroom was like a buzzing beehive.', true],
                    ['The classroom had bees inside.', false],
                    ['The beehive is a classroom.', false],
                    ['The classroom buzzed quietly.', false],
                ],
            ],
            [
                'name' => 'Choose the meaning of "strive":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Word Meanings',
                'solution' => '"strive" means to try very hard to achieve something.',
                'options' => [
                    ['To try very hard to achieve something', true],
                    ['To sleep through the afternoon', false],
                    ['To forget a lesson completely', false],
                    ['To whisper in a corner', false],
                ],
            ],
            [
                'name' => 'Choose the meaning of "braced":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Word Meanings',
                'solution' => '"braced" means prepared oneself steadily for something difficult or challenging.',
                'options' => [
                    ['Prepared oneself for something difficult', true],
                    ["Forgot one's bag", false],
                    ['Laughed at a riddle', false],
                    ['Dropped a wooden spoon', false],
                ],
            ],
            [
                'name' => 'Give the opposite of "succeed":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Opposites',
                'solution' => 'The opposite of "succeed" is "fail".',
                'options' => [
                    ['fail', true],
                    ['win', false],
                    ['strive', false],
                    ['achieve', false],
                ],
            ],
            [
                'name' => 'Give the opposite of "glad":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Opposites',
                'solution' => 'The opposite of "glad" is "sad".',
                'options' => [
                    ['sad', true],
                    ['cheerful', false],
                    ['joyful', false],
                    ['proud', false],
                ],
            ],

            // Section B — Extra Grammar, Tactile/Inclusive Concepts & Language Checks (Q35-Q42)
            [
                'name' => "Fill in the modal verb showing necessity/obligation: We _______ respect everyone's right to learn. (must / might)",
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Modal Verbs & Language Checks',
                'solution' => '"must" expresses strong necessity or moral obligation.',
                'options' => [
                    ['must', true],
                    ['might', false],
                    ['could', false],
                    ['may', false],
                ],
            ],
            [
                'name' => 'Fill in the modal verb showing polite request: _______ you pass me that dictionary, please? (Would / Must)',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Modal Verbs',
                'solution' => '"Would" makes a polite request ("Would you pass me...").',
                'options' => [
                    ['Would', true],
                    ['Must', false],
                ],
            ],
            [
                'name' => "Fill in the modal verb showing advice/moral duty: You _______ apologise when you hurt someone's feelings. (ought to / could)",
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Modal Verbs',
                'solution' => '"ought to" expresses moral duty or strong advice.',
                'options' => [
                    ['ought to', true],
                    ['could', false],
                    ['might', false],
                    ['will', false],
                ],
            ],
            [
                'name' => 'Choose the right preposition: We arrived _______ the school gate early in the morning. (at / on)',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Prepositions',
                'solution' => 'We use "arrived at" for a specific point or entrance like a school gate.',
                'options' => [
                    ['at', true],
                    ['on', false],
                    ['between', false],
                    ['under', false],
                ],
            ],
            [
                'name' => 'Who developed the Braille raised-dot reading and writing system?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Inclusive Concepts',
                'solution' => 'Louis Braille developed the raised-dot Braille reading and writing system.',
                'options' => [
                    ['Louis Braille', true],
                    ['Thomas Edison', false],
                    ['Isaac Newton', false],
                    ['Salim Ali', false],
                ],
            ],
            [
                'name' => 'Which word describes the sense of touch?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sensory Vocabulary',
                'solution' => '"tactile" refers to the sense of touch.',
                'options' => [
                    ['tactile', true],
                    ['audible', false],
                    ['visual', false],
                    ['fragrant', false],
                ],
            ],
            [
                'name' => 'What does "symmetry" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary',
                'solution' => '"symmetry" means balanced, even proportion or matching halves.',
                'options' => [
                    ['Balanced, even proportion or correspondence', true],
                    ['Rough, broken edges', false],
                    ['Loud, echoing noise', false],
                    ['Dark, cloudy weather', false],
                ],
            ],
            [
                'name' => 'Why is a common noun like "River" sometimes capitalised in a story?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Literary Conventions',
                'solution' => 'Capitalising "River" treats it as a named, personified character speaking in the story.',
                'options' => [
                    ['To show it personified as a speaking character', true],
                    ['Because all nouns always need capital letters', false],
                    ['Because rivers are always longer than sentences', false],
                    ['Because it is at the end of a paragraph', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'Descriptive Paragraph — A Place You Visited: Which paragraph with a title best describes a park, garden, or coastal spot using sensory details and a simile or metaphor?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Questions 43–50)',
                'solution' => 'It includes a title, vivid sight/sound/smell/touch details, and a clear simile ("like gold") or metaphor.',
                'options' => [
                    ['Title: Morning by the Sea. Cool damp sand tickled my toes as gentle waves whispered ashore. The salty breeze smelled fresh, while sunlight shimmered like liquid gold on the water. Watching tiny crabs scuttle past made the beach unforgettable.', true],
                    ['Beach sand crab sun.', false],
                    ['Parks never have breezes, smells, or colours.', false],
                    ['Yesterday I bought a new yellow eraser.', false],
                ],
            ],
            [
                'name' => 'Asking for & Giving Advice: Which four-line exchange clearly asks for study advice and gives helpful suggestions ("I think you should..." / "Why don\'t you...")?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Asking for & Giving Advice',
                'solution' => 'It includes two clear lines asking for advice and two supportive, practical lines of advice.',
                'options' => [
                    ['Meera: "I feel nervous speaking in front of my science club. Could you suggest how I can prepare?" Cousin: "I think you should practise your three main points aloud at home first. Why don\'t you bring short note cards to feel steady?"', true],
                    ['Meera: "Quit the club." Cousin: "Throw away your notes."', false],
                    ['Club note card home.', false],
                    ['Asking for advice never helps students.', false],
                ],
            ],
            [
                'name' => 'Letter on Perseverance: Which short friendly letter encourages a cousin not to give up when facing a tough task, using transition words like First, Next, or Finally?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Friendly Letter',
                'solution' => 'It uses a warm letter tone, encouraging advice on perseverance, and clear transitions (First, Next, Finally).',
                'options' => [
                    ['Dear Cousin, I heard learning the flute feels tough right now—do not give up! First, break one short tune into tiny parts. Next, practise slowly for fifteen minutes each day. Finally, smile at every small improvement you make!', true],
                    ['Dear Cousin, flute hard quit.', false],
                    ['Dear Cousin, stop trying whenever something feels tricky.', false],
                    ['Friendly letters have no greetings or encouragement.', false],
                ],
            ],
            [
                'name' => 'Narrating a Moment of Determination: Which four-sentence narrative describes feeling discouraged at first, finding encouragement, and keeping on until succeeding?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Narrative of Determination',
                'solution' => 'It follows a clear arc from initial struggle to encouragement, steady effort, and proud success.',
                'options' => [
                    ['At first, I felt discouraged because my paper crane kept tearing. My sister showed me how to crease the folds slowly. I practised three more times without quitting. When the crane stood neatly on my desk, I felt proud!', true],
                    ['Origami wing paper desk.', false],
                    ['I tore the paper once and threw my scissors in the bin.', false],
                    ['Success happens without ever trying twice.', false],
                ],
            ],
            [
                'name' => 'Valuing Our Five Senses: Which four-sentence response explains which sense you value most and how appreciating sights, sounds, or textures makes us thoughtful?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Valuing Our Five Senses',
                'solution' => 'It expresses gratitude for sensory wonders and connects Helen Keller’s message of appreciation and empathy toward others.',
                'options' => [
                    ['I deeply value sight because it lets me admire sunrises and friends’ smiles. Noticing textures, bird songs, and fragrances teaches us not to take daily gifts for granted. Remembering how others sense the world builds kindness.', true],
                    ['Sight smile song gift.', false],
                    ['We should ignore all sights, sounds, and textures every day.', false],
                    ['Senses have nothing to do with kindness or empathy.', false],
                ],
            ],
            [
                'name' => 'Transforming Figurative Language: Which pair shows one sentence turning a simile into a metaphor and one turning a metaphor into a simile?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Transforming Figurative Language',
                'solution' => 'Pair 1 removes "as...as" to form a metaphor; Pair 2 adds "like" to form a simile.',
                'options' => [
                    ['1. Metaphor (from "brave as a lion"): Aarav is a brave lion on the field. 2. Simile (from "books are wings"): Books are like wings that carry us afar.', true],
                    ['1. Aarav is brave. 2. Books have paper pages.', false],
                    ['1. Brave lion field. 2. Book wing sky.', false],
                    ['1. Aarav is like a lion. 2. Books are wings.', false],
                ],
            ],
            [
                'name' => 'Preposition vs. Adverb Pair: Which pair uses the same word ("up", "down", or "in") once as a preposition and once as an adverb?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Preposition vs. Adverb',
                'solution' => 'In "climbed up the stairs", "up" takes an object ("the stairs") as a Preposition; in "looked up", "up" has no object as an Adverb.',
                'options' => [
                    ['Preposition: She climbed up the wooden stairs. Adverb: She looked up at the bright stars.', true],
                    ['Preposition: Climb up. Adverb: Sit down.', false],
                    ['Preposition: Up stairs wood. Adverb: Star bright.', false],
                    ['Preposition: She went in. Adverb: Come in.', false],
                ],
            ],
            [
                'name' => 'Message on Inclusion & Learning Together: Which three-sentence message explains why equal learning opportunities and kindness help every child grow?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Inclusion & Learning Together',
                'solution' => 'It highlights equal access (like Braille, clear speech, and patient teamwork) and kindness helping all learners thrive.',
                'options' => [
                    ['Every child deserves equal chances to read and share ideas in class. Tactile books, clear speech, and patient encouragement help every classmate shine. Learning together with kindness makes our school stronger.', true],
                    ['Class book speech school.', false],
                    ['Only fast readers should be allowed in clubs.', false],
                    ['Kindness stops students from learning science.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Learning Together, Assessment',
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
