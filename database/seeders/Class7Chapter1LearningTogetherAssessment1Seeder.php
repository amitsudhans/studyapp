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

class Class7Chapter1LearningTogetherAssessment1Seeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("Learning Together, Assessment-1") under CBSE/NCERT -> Class 7 -> English -> Chapter 1: Learning Together.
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
            .'Ananya loved watching birds near the old banyan tree behind her home, where sunlight filtered through green leaves onto damp soil. '
            .'When a new library corner opened in the village school, she walked there every afternoon to read stories about curious explorers and inventors. '
            .'Soon she began writing short notes about the birds she observed and sharing them with her classmates.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            ."Tarun's first attempt to build a small paper-and-stick model bridge collapsed as soon as he placed a tiny book on top. "
            .'Feeling disheartened for a moment, he thought about stopping, yet he remembered how carefully ants carry heavy grains bit by bit. '
            .'He strengthened the joints, tested it gently again, and smiled when the bridge held steady.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'Where did Ananya enjoy watching birds in this passage?',
                'description' => $passage1,
                'solution' => 'Ananya loved watching birds near the old banyan tree behind her home.',
                'options' => [
                    ['Near the old banyan tree behind her home', true],
                    ['Inside a busy shopping mall', false],
                    ['On a snowy mountain peak', false],
                    ['Inside an underground train station', false],
                ],
            ],
            [
                'name' => 'What did Ananya do every afternoon when the village school opened a new library corner?',
                'description' => $passage1,
                'solution' => 'She walked there every afternoon to read stories about curious explorers and inventors.',
                'options' => [
                    ['She walked there to read stories about curious explorers and inventors', true],
                    ['She went home immediately without looking at any books', false],
                    ['She played loud football inside the library corner', false],
                    ['She slept under the banyan tree until night', false],
                ],
            ],
            [
                'name' => 'What kinds of stories did she read at the library corner?',
                'description' => $passage1,
                'solution' => 'She read stories about curious explorers and inventors.',
                'options' => [
                    ['Stories about curious explorers and inventors', true],
                    ['Stories only about kitchen spoons', false],
                    ['Manuals for building submarines', false],
                    ['Recipes for making mud pies', false],
                ],
            ],
            [
                'name' => 'What new habit did Ananya start with her classmates?',
                'description' => $passage1,
                'solution' => 'She began writing short notes about the birds she observed and sharing them with her classmates.',
                'options' => [
                    ['Writing short notes about birds she observed and sharing them', true],
                    ['Hiding her notebooks under garden stones', false],
                    ['Refusing to talk to anyone after assembly', false],
                    ['Tearing pages out of library books', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Sunlight filtered through green leaves onto _______ soil near the banyan tree.',
                'description' => $passage1,
                'solution' => 'The passage states: "sunlight filtered through green leaves onto damp soil."',
                'options' => [
                    ['damp', true],
                    ['frozen', false],
                    ['plastic', false],
                    ['boiling', false],
                ],
            ],
            [
                'name' => 'True or False: Ananya stopped visiting the library corner after the first day.',
                'description' => $passage1,
                'solution' => 'False. She walked there every afternoon to read stories.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => "What happened during Tarun's first attempt with his model bridge?",
                'description' => $passage2,
                'solution' => 'It collapsed as soon as he placed a tiny book on top.',
                'options' => [
                    ['It collapsed as soon as he placed a tiny book on top', true],
                    ['It held ten heavy bricks without moving', false],
                    ['It floated away down a river', false],
                    ['It turned into a wooden boat', false],
                ],
            ],
            [
                'name' => 'How did Tarun feel right after the bridge collapsed?',
                'description' => $passage2,
                'solution' => 'He felt disheartened for a moment and thought about stopping.',
                'options' => [
                    ['Disheartened for a moment', true],
                    ['Overjoyed and proud immediately', false],
                    ['Completely indifferent and bored', false],
                    ['Furious at his classmates', false],
                ],
            ],
            [
                'name' => 'What memory or example helped Tarun try again?',
                'description' => $passage2,
                'solution' => 'He remembered how carefully ants carry heavy grains bit by bit.',
                'options' => [
                    ['How carefully ants carry heavy grains bit by bit', true],
                    ['How fast cheetahs sprint across plains', false],
                    ['How loudly thunder echoes in summer', false],
                    ['How kites spin in strong wind', false],
                ],
            ],
            [
                'name' => 'How did Tarun improve his model before testing it once more?',
                'description' => $passage2,
                'solution' => 'He strengthened the joints before testing it gently again.',
                'options' => [
                    ['He strengthened the joints', true],
                    ['He glued wet mud over the paper', false],
                    ['He broke the remaining sticks in half', false],
                    ['He painted it bright red without fixing the base', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: Why did Tarun succeed on his next try?',
                'description' => $passage2,
                'solution' => 'He learned from the collapse, strengthened the joints, and did not quit.',
                'options' => [
                    ['He learned from the collapse, strengthened the joints, and did not quit', true],
                    ['He placed ten heavy bricks on the bridge at once', false],
                    ['He gave up on the project completely', false],
                    ['Someone else built a concrete bridge for him', false],
                ],
            ],
            [
                'name' => 'True or False: Tarun smiled when his strengthened bridge held steady.',
                'description' => $passage2,
                'solution' => 'True. He tested it gently again and smiled when the bridge held steady.',
                'options' => [
                    ['True', true],
                    ['False', false],
                ],
            ],

            // Section B — Sound Words, Boats, Distance Words & Sensory Vocabulary (Q13-Q20)
            [
                'name' => 'Match the sound word to its meaning: to speak in a low, soft voice',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sound Words, Boats, Distance & Sensory Vocabulary',
                'solution' => '"murmur" means speaking softly in a low, quiet voice.',
                'options' => [
                    ['murmur', true],
                    ['shriek', false],
                    ['crash', false],
                    ['roar', false],
                ],
            ],
            [
                'name' => 'Match the sound word to its meaning: to make a sudden sharp, loud cry',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sound Words',
                'solution' => '"shriek" means making a sudden, sharp, loud cry.',
                'options' => [
                    ['shriek', true],
                    ['ripple', false],
                    ['murmur', false],
                    ['whisper', false],
                ],
            ],
            [
                'name' => 'Which water craft is a traditional round boat used in parts of southern India?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Boats Vocabulary',
                'solution' => 'A "coracle" is a traditional round basket-like boat used on rivers in parts of southern India.',
                'options' => [
                    ['coracle', true],
                    ['aeroplane', false],
                    ['tractor', false],
                    ['train', false],
                ],
            ],
            [
                'name' => 'Which water craft is a wooden boat famously seen on lakes like Dal Lake?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Boats Vocabulary',
                'solution' => 'A "shikara" is a traditional wooden boat famously seen on Dal Lake in Kashmir.',
                'options' => [
                    ['shikara', true],
                    ['truck', false],
                    ['helicopter', false],
                    ['bicycle', false],
                ],
            ],
            [
                'name' => 'Classify "proximity" or "adjacent" as showing near or far distance:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Distance Words',
                'solution' => 'Both "proximity" (closeness) and "adjacent" (next to) show near distance.',
                'options' => [
                    ['Near distance', true],
                    ['Far distance', false],
                ],
            ],
            [
                'name' => 'Classify "remoteness" or "middle of nowhere" as showing near or far distance:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Distance Words',
                'solution' => 'Both "remoteness" and "middle of nowhere" describe far distance.',
                'options' => [
                    ['Far distance', true],
                    ['Near distance', false],
                ],
            ],
            [
                'name' => 'Identify the sense linked with "strains" or "song":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sensory Vocabulary',
                'solution' => 'Both "strains" (musical notes) and "song" are linked to the sense of hearing.',
                'options' => [
                    ['Hearing', true],
                    ['Touch', false],
                    ['Taste', false],
                    ['Sight', false],
                ],
            ],
            [
                'name' => 'Identify the sense linked with "rough" or "smooth":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sensory Vocabulary',
                'solution' => 'Textures like "rough" and "smooth" are linked to the sense of touch.',
                'options' => [
                    ['Touch', true],
                    ['Taste', false],
                    ['Hearing', false],
                    ['Smell', false],
                ],
            ],

            // Section B — Prepositions vs. Adverbs & Modal Verbs (Q21-Q26)
            [
                'name' => 'Identify whether "in" is a preposition or adverb: She stepped in the classroom quietly.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Prepositions vs. Adverbs',
                'solution' => '"in" takes the noun object "the classroom", so it functions as a Preposition here.',
                'options' => [
                    ['Preposition', true],
                    ['Adverb', false],
                ],
            ],
            [
                'name' => 'Identify whether "away" is a preposition or adverb: The dry leaves blew away in the breeze.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Prepositions vs. Adverbs',
                'solution' => '"away" has no noun object of its own and modifies the verb "blew", so it is an Adverb.',
                'options' => [
                    ['Adverb', true],
                    ['Preposition', false],
                ],
            ],
            [
                'name' => 'Fill in a suitable preposition: The little girl stood _______ the doorway listening to the lesson. (by / under)',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Prepositions',
                'solution' => '"by" means standing right beside/near the doorway.',
                'options' => [
                    ['by', true],
                    ['under', false],
                    ['between', false],
                    ['among', false],
                ],
            ],
            [
                'name' => 'Fill in a suitable preposition: He walked _______ the bridge toward the market. (over / between)',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Prepositions',
                'solution' => '"over" shows crossing across the top of the bridge.',
                'options' => [
                    ['over', true],
                    ['between', false],
                    ['among', false],
                    ['inside', false],
                ],
            ],
            [
                'name' => 'Identify the modal verb and its function: "May I borrow your notebook for a minute?"',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Modal Verbs',
                'solution' => '"May" is the modal verb asking polite permission.',
                'options' => [
                    ['Modal: May | Function: Permission', true],
                    ['Modal: borrow | Function: Past habit', false],
                    ['Modal: minute | Function: Compulsion', false],
                    ['Modal: your | Function: Ability', false],
                ],
            ],
            [
                'name' => 'Identify the modal verb and its function: "We should listen carefully to everyone\'s ideas."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Modal Verbs',
                'solution' => '"should" is the modal verb giving advice or recommendation.',
                'options' => [
                    ['Modal: should | Function: Advice', true],
                    ['Modal: listen | Function: Permission', false],
                    ['Modal: carefully | Function: Possibility', false],
                    ['Modal: ideas | Function: Ability', false],
                ],
            ],

            // Section B — Similes, Metaphors & Word Meanings (Q27-Q34)
            [
                'name' => 'Identify Simile or Metaphor: "The peaceful lake was a clear mirror."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Similes, Metaphors & Word Meanings',
                'solution' => 'It directly calls the lake "a clear mirror" without "like" or "as", so it is a Metaphor.',
                'options' => [
                    ['Metaphor', true],
                    ['Simile', false],
                ],
            ],
            [
                'name' => 'Identify Simile or Metaphor: "The boy ran like a deer across the field."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Similes & Metaphors',
                'solution' => 'It compares the boy to a deer using "like", so it is a Simile.',
                'options' => [
                    ['Simile', true],
                    ['Metaphor', false],
                ],
            ],
            [
                'name' => 'Transform this simile into a metaphor: "His courage shone like a guiding lamp in the dark."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Transforming Figurative Language',
                'solution' => 'Removing "like" turns it into a direct metaphor: "His courage was a guiding lamp in the dark."',
                'options' => [
                    ['His courage was a guiding lamp in the dark.', true],
                    ['His courage shone as bright as a lamp.', false],
                    ['He carried a bright lamp in the dark.', false],
                    ['The dark lamp was courageous.', false],
                ],
            ],
            [
                'name' => 'Transform this metaphor into a simile: "Time was a swift river flowing past us."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Transforming Figurative Language',
                'solution' => 'Adding "like" turns the metaphor into a simile: "Time flowed past us like a swift river."',
                'options' => [
                    ['Time flowed past us like a swift river.', true],
                    ['The river had a clock inside it.', false],
                    ['Time stopped near the riverbank.', false],
                    ['A swift river is time.', false],
                ],
            ],
            [
                'name' => 'Choose the meaning of "endeavour":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Word Meanings',
                'solution' => 'An "endeavour" is an earnest attempt or effort to do something difficult.',
                'options' => [
                    ['An earnest attempt to do something difficult', true],
                    ['A loud whistle', false],
                    ['An empty wooden box', false],
                    ['A lazy afternoon nap', false],
                ],
            ],
            [
                'name' => 'Choose the meaning of "pondered":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Word Meanings',
                'solution' => '"pondered" means thought deeply or carefully about something.',
                'options' => [
                    ['Thought deeply or carefully', true],
                    ['Ran away quickly', false],
                    ['Shouted in anger', false],
                    ['Laughed at a riddle', false],
                ],
            ],
            [
                'name' => 'Give the opposite of "win":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Opposites',
                'solution' => 'The opposite of "win" is "lose".',
                'options' => [
                    ['lose', true],
                    ['succeed', false],
                    ['achieve', false],
                    ['cheer', false],
                ],
            ],
            [
                'name' => 'Give the opposite of "up":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Opposites',
                'solution' => 'The opposite of "up" is "down".',
                'options' => [
                    ['down', true],
                    ['high', false],
                    ['above', false],
                    ['over', false],
                ],
            ],

            // Section B — Extra Grammar, Tactile/Inclusive Concepts & Language Checks (Q35-Q42)
            [
                'name' => 'Fill in the modal verb showing possibility: If you practise every day, you _______ improve quickly. (could / must)',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Modal Verbs & Language Checks',
                'solution' => '"could" expresses a helpful possibility when you practise daily.',
                'options' => [
                    ['could', true],
                    ['must', false],
                    ['should not', false],
                    ['ought', false],
                ],
            ],
            [
                'name' => 'Fill in the modal verb showing permission/suggestion: _______ we start our group discussion now? (Shall / Must)',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Modal Verbs',
                'solution' => '"Shall" is used with "we" to make a polite suggestion ("Shall we start...").',
                'options' => [
                    ['Shall', true],
                    ['Must', false],
                ],
            ],
            [
                'name' => 'Fill in the modal verb showing strong necessity: Every student _______ bring an identity card to the exam hall. (must / might)',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Modal Verbs',
                'solution' => '"must" expresses strict necessity or a rule.',
                'options' => [
                    ['must', true],
                    ['might', false],
                    ['could', false],
                    ['may', false],
                ],
            ],
            [
                'name' => 'Choose the right preposition: She looked _______ the window at the passing clouds. (through / among)',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Prepositions',
                'solution' => 'We look "through" a window to see outdoors.',
                'options' => [
                    ['through', true],
                    ['among', false],
                    ['between', false],
                    ['under', false],
                ],
            ],
            [
                'name' => 'How do people with visual impairment read raised dots in Braille?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Inclusive Concepts',
                'solution' => 'They read Braille by touching and moving their fingertips gently across the raised dots.',
                'options' => [
                    ['By touching the raised dots with their fingertips', true],
                    ['By shining a flashlight on them', false],
                    ['By listening to a whistle', false],
                    ['By dipping the page in water', false],
                ],
            ],
            [
                'name' => 'Which word means "a small piece of food"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary',
                'solution' => 'A "morsel" is a small piece or bite of food.',
                'options' => [
                    ['morsel', true],
                    ['panorama', false],
                    ['symmetry', false],
                    ['quiver', false],
                ],
            ],
            [
                'name' => 'What does "quiver" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary',
                'solution' => '"quiver" means a slight trembling or shaking movement.',
                'options' => [
                    ['A slight trembling or shaking movement', true],
                    ['A heavy wooden box', false],
                    ['A wide coastal boat', false],
                    ['A bright rainbow arc', false],
                ],
            ],
            [
                'name' => 'Why does Helen Keller suggest using our senses as if we might lose them tomorrow?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Literary Understanding',
                'solution' => 'To value and notice everyday beauty mindfully rather than taking our senses for granted.',
                'options' => [
                    ['To value and notice everyday beauty mindfully rather than taking it for granted', true],
                    ['To stop enjoying life completely', false],
                    ['To close our eyes during school assembly', false],
                    ['To avoid listening to music or nature', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'Descriptive Paragraph — A Memorable Place: Which five-sentence paragraph with a title best describes a place you visited with sensory details and figurative language?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Questions 43–50)',
                'solution' => 'It includes a clear title, sensory details (sight, touch, smell, sound), and figurative language (simile/alliteration).',
                'options' => [
                    ['Title: Quiet Orchard. Soft green grass tickled my feet as a breeze whispered through mango leaves. The air smelled sweet with blossoms while sunlight danced like pearls on the pond. Watching butterflies made it unforgettable.', true],
                    ['Orchard mango pond butterfly.', false],
                    ['No place ever has sounds, smells, or colours.', false],
                    ['Yesterday I sharpened two blue pencils.', false],
                ],
            ],
            [
                'name' => 'Asking for & Giving Advice: Which four-line exchange clearly asks for advice about feeling nervous before a test or presentation and gives encouraging advice?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Asking for & Giving Advice',
                'solution' => 'It presents two honest lines asking for help and two calm, practical lines of encouraging advice.',
                'options' => [
                    ['Rohan: "I feel nervous before our science presentation tomorrow. What should I do?" Ananya: "I think you should take three slow breaths and review your key points once. Why don\'t you practise aloud with me for five minutes?"', true],
                    ['Rohan: "I feel nervous." Ananya: "Forget the test and stay home."', false],
                    ['Science point breath minute.', false],
                    ['Encouraging advice never helps anyone.', false],
                ],
            ],
            [
                'name' => 'Letter Encouraging Perseverance: Which short letter to a cousin shares how to handle a setback step by step (First, Then, After that, Finally) without giving up?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Letter Encouraging Perseverance',
                'solution' => 'It uses a warm letter tone and clear sequence words (First, Then, After that, Finally) to guide steady effort.',
                'options' => [
                    ['Dear Cousin, do not feel upset if your first clay pot cracked! First, check where the crack began. Then, knead the clay smoothly without rushing. After that, shape it gently again. Finally, celebrate every steady step forward!', true],
                    ['Dear Cousin, pot crack quit.', false],
                    ['Dear Cousin, throw away your clay and never try again.', false],
                    ['Letters never use sequence words or encouragement.', false],
                ],
            ],
            [
                'name' => 'Personal Story of Not Giving Up: Which four-sentence narrative recounts a challenge you faced, who or what inspired you, and how persistence helped you finish?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Personal Narrative',
                'solution' => 'It clearly narrates an initial struggle, an inspiring example, persistent practice, and finishing proudly.',
                'options' => [
                    ['Last month, I struggled to balance on my bicycle. Watching my brother practise patiently inspired me to keep trying. I practised every evening with my father cheering beside me. By Sunday, I rode smoothly around the park!', true],
                    ['Bicycle park brother Sunday.', false],
                    ['I fell once and locked my bicycle inside a shed forever.', false],
                    ['Persistence never helps anyone learn new skills.', false],
                ],
            ],
            [
                'name' => 'Making the Most of Every Sense: Which four-sentence response explains how paying attention to everyday sights, sounds, smells, tastes, and touches enriches life and builds empathy?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Making the Most of Every Sense',
                'solution' => 'It links mindful attention to all five senses with gratitude, richer daily joy, and deeper empathy for others.',
                'options' => [
                    ['Noticing warm bread aromas, birdsong, and cool rain turns ordinary days into treasures. Paying attention to textures and flavours helps us appreciate small gifts we often overlook. It also builds empathy for people who experience the world differently.', true],
                    ['Bread song rain gift.', false],
                    ['Ignoring all sights, sounds, and smells makes life richer.', false],
                    ['Empathy has nothing to do with how others experience life.', false],
                ],
            ],
            [
                'name' => 'Transforming Figurative Language: Which pair converts a simile into a metaphor and a metaphor into a simile accurately?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Figurative Language',
                'solution' => 'Pair 1 removes "as...as" to make a metaphor; Pair 2 adds "like" to make a simile.',
                'options' => [
                    ['1. Metaphor (from "quiet as a mouse"): The library was a quiet mouse. 2. Simile (from "hope is an anchor"): Hope is like an anchor in a storm.', true],
                    ['1. The library has books. 2. Storms bring rain.', false],
                    ['1. Mouse quiet book. 2. Anchor storm.', false],
                    ['1. The library was like a mouse. 2. Hope is an anchor.', false],
                ],
            ],
            [
                'name' => 'Preposition vs. Adverb Pair: Which pair uses a word such as "on", "off", or "around" once as a preposition (with an object) and once as an adverb?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Preposition vs. Adverb',
                'solution' => 'In "sat on the bench", "on" takes the object "the bench" (Preposition); in "walked on", "on" modifies the verb without an object (Adverb).',
                'options' => [
                    ['Preposition: We rested on the wooden bench. Adverb: After resting briefly, the hikers walked on.', true],
                    ['Preposition: Walk on. Adverb: Put it off.', false],
                    ['Preposition: Bench wood rest. Adverb: Hiker brief.', false],
                    ['Preposition: Come in. Adverb: Sit down.', false],
                ],
            ],
            [
                'name' => 'Why Learning Together Matters: Which three-sentence message explains how supporting one another in school and community helps everyone thrive?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Why Learning Together Matters',
                'solution' => 'It highlights shared encouragement, inclusive kindness, and collective growth when everyone learns together.',
                'options' => [
                    ['When classmates share notes and listen patiently, nobody feels left behind. Supporting each other turns difficult lessons into shared victories. Together, kindness and inclusion help every learner grow confident and thrive!', true],
                    ['Class note victory school.', false],
                    ['Only the fastest student should be allowed to speak.', false],
                    ['Working alone without helping anyone is always better.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Learning Together, Assessment-1',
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
