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

class Class5Chapter1PapasSpectaclesAssessment1Seeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("Papa's Spectacles, Assessment-1") under CBSE/NCERT -> Class 5 -> English -> Chapter 1: Papa's Spectacles.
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
            ['name' => 'Class 5', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(
            ['name' => 'English', 'syllabus_id' => $syllabus->id]
        );
        $chapter = Chapter::firstOrCreate(
            [
                'name' => "Chapter 1: Papa's Spectacles",
                'subject_id' => $subject->id,
                'standard_id' => $standard->id,
            ],
            ['syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (Questions 1–6)\n"
            .'At breakfast time, Papa searched the hall, the kitchen counter, and his coat pockets because his only pair of spectacles had vanished. '
            .'Without them, he could not read the newspaper headlines, see the clock clearly, or slice carrots safely. '
            .'Just as he bent down to check under a stool, his son giggled and showed him that the spectacles were perched right on top of his head.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'One rainy afternoon, Nitin misplaced his favourite pencil box before art class. '
            .'He checked inside his schoolbag, looked under his desk, and glanced around the bookshelf. '
            ."Soon, a classmate noticed the colourful box sitting right next to Nitin's water bottle on the bench, and Nitin thanked his friend with a big grin.";

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'Why did Papa search the hall, kitchen counter, and coat pockets?',
                'description' => $passage1,
                'solution' => 'He searched everywhere because his only pair of spectacles had vanished.',
                'options' => [
                    ['Because his only pair of spectacles had vanished', true],
                    ['Because he wanted to hide his breakfast plate', false],
                    ['Because he lost his bicycle helmet in the garden', false],
                    ['Because he was looking for an umbrella to go swimming', false],
                ],
            ],
            [
                'name' => 'Name two tasks Papa could not do without his spectacles:',
                'description' => $passage1,
                'solution' => 'Without his spectacles, he could not read the newspaper headlines, see the clock clearly, or slice carrots safely.',
                'options' => [
                    ['Read the newspaper headlines and see the clock clearly', true],
                    ['Fly a kite and ride a sailboat', false],
                    ['Play football and climb a banyan tree', false],
                    ['Sing a song and beat a drum', false],
                ],
            ],
            [
                'name' => 'Where did Papa bend down to look?',
                'description' => $passage1,
                'solution' => 'Papa bent down to check under a stool.',
                'options' => [
                    ['Under a stool', true],
                    ['Inside a washing machine', false],
                    ['Behind a classroom chalkboard', false],
                    ['Under a park swing', false],
                ],
            ],
            [
                'name' => 'Who pointed out where the spectacles really were?',
                'description' => $passage1,
                'solution' => 'His son giggled and showed him that the spectacles were perched right on top of his head.',
                'options' => [
                    ['His son', true],
                    ['A postman', false],
                    ['His neighbour', false],
                    ['The school bus driver', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: He had only one pair of _______, so he looked everywhere.',
                'description' => $passage1,
                'solution' => 'The passage states: "his only pair of spectacles had vanished."',
                'options' => [
                    ['spectacles', true],
                    ['slippers', false],
                    ['scissors', false],
                    ['gloves', false],
                ],
            ],
            [
                'name' => "True or False: Papa's son hid the spectacles inside a locked box in the attic.",
                'description' => $passage1,
                'solution' => 'False. The spectacles were perched right on top of Papa’s own head.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'What did Nitin misplace before art class?',
                'description' => $passage2,
                'solution' => 'Nitin misplaced his favourite pencil box before art class.',
                'options' => [
                    ['His favourite pencil box', true],
                    ['His cricket bat', false],
                    ['His woollen sweater', false],
                    ['His lunchbox', false],
                ],
            ],
            [
                'name' => 'Name two places Nitin checked while looking for his pencil box:',
                'description' => $passage2,
                'solution' => 'He checked inside his schoolbag, looked under his desk, and glanced around the bookshelf.',
                'options' => [
                    ['Inside his schoolbag and under his desk', true],
                    ['Inside the kitchen fridge and under a bed', false],
                    ['On the school bus roof and in the garden', false],
                    ['Behind the front gate and inside a cupboard', false],
                ],
            ],
            [
                'name' => 'Where was the pencil box actually sitting?',
                'description' => $passage2,
                'solution' => "The colourful box was sitting right next to Nitin's water bottle on the bench.",
                'options' => [
                    ["Right next to Nitin's water bottle on the bench", true],
                    ['Inside a locked drawer in the office', false],
                    ['Under a muddy puddle outside the gate', false],
                    ['On top of the bookshelf in the library', false],
                ],
            ],
            [
                'name' => 'How did Nitin thank his classmate?',
                'description' => $passage2,
                'solution' => 'Nitin thanked his friend with a big grin.',
                'options' => [
                    ['With a big grin', true],
                    ['By frowning silently', false],
                    ['By running out of the room', false],
                    ['By hiding his water bottle', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: When did Nitin misplace his pencil box?',
                'description' => $passage2,
                'solution' => 'He misplaced it before art class on one rainy afternoon.',
                'options' => [
                    ['Before art class on a rainy afternoon', true],
                    ['During a midnight train ride', false],
                    ['On a snowy mountain peak', false],
                    ['At breakfast in his grandmother’s kitchen', false],
                ],
            ],
            [
                'name' => 'True or False: Nitin never found his pencil box and missed art class completely.',
                'description' => $passage2,
                'solution' => 'False. A classmate noticed it on the bench right next to his water bottle.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section B — Prepositions (Q13-Q20)
            [
                'name' => 'Fill in the blank (around / after / before / in / above / on / among): She searched _______ the room for her lost notebook.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Prepositions (around, after, before, in, above, on, among)',
                'solution' => '"around" means in different parts of the room.',
                'options' => [
                    ['around', true],
                    ['above', false],
                    ['among', false],
                    ['before', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: The keys were lying _______ the cushion on the sofa.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Prepositions',
                'solution' => '"on" shows resting on the surface of the cushion.',
                'options' => [
                    ['on', true],
                    ['among', false],
                    ['after', false],
                    ['before', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: We found the missing pencil _______ the scattered crayons.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Prepositions',
                'solution' => '"among" is used when something is surrounded by several items (scattered crayons).',
                'options' => [
                    ['among', true],
                    ['above', false],
                    ['before', false],
                    ['after', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: He kept his glasses _______ a soft cloth case.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Prepositions',
                'solution' => '"in" shows that the glasses are inside the soft cloth case.',
                'options' => [
                    ['in', true],
                    ['among', false],
                    ['above', false],
                    ['after', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: They looked _______ the garden gate before walking home.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Prepositions',
                'solution' => '"around" means checking the area near the garden gate.',
                'options' => [
                    ['around', true],
                    ['among', false],
                    ['above', false],
                    ['in', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: She rested for a while _______ searching for two hours.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Prepositions',
                'solution' => '"after" shows resting once two hours of searching had passed.',
                'options' => [
                    ['after', true],
                    ['among', false],
                    ['above', false],
                    ['on', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: A ceiling fan moved gently _______ the dining table.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Prepositions',
                'solution' => '"above" shows the ceiling fan is higher up over the dining table.',
                'options' => [
                    ['above', true],
                    ['among', false],
                    ['in', false],
                    ['before', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: He looked _______ the house until evening.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Prepositions',
                'solution' => '"around" shows searching through different parts of the house.',
                'options' => [
                    ['around', true],
                    ['among', false],
                    ['above', false],
                    ['on', false],
                ],
            ],

            // Section B — Ascending Order (Q21-Q25)
            [
                'name' => 'Arrange from smallest/lightest to biggest/heaviest: Pencil, Eraser, Schoolbag, Notebook',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Ascending Order',
                'solution' => 'From smallest/lightest to biggest/heaviest: Eraser, Pencil, Notebook, Schoolbag.',
                'options' => [
                    ['Eraser, Pencil, Notebook, Schoolbag', true],
                    ['Schoolbag, Notebook, Pencil, Eraser', false],
                    ['Pencil, Eraser, Schoolbag, Notebook', false],
                    ['Notebook, Eraser, Pencil, Schoolbag', false],
                ],
            ],
            [
                'name' => 'Arrange from smallest/lightest to biggest/heaviest: Grape, Lemon, Pumpkin, Mango',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Ascending Order',
                'solution' => 'From smallest to biggest: Grape, Lemon, Mango, Pumpkin.',
                'options' => [
                    ['Grape, Lemon, Mango, Pumpkin', true],
                    ['Pumpkin, Mango, Lemon, Grape', false],
                    ['Lemon, Grape, Pumpkin, Mango', false],
                    ['Mango, Grape, Lemon, Pumpkin', false],
                ],
            ],
            [
                'name' => 'Arrange in ascending numerical order: Eighty-five, Twelve, Fifty-three, Nineteen',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Ascending Order',
                'solution' => 'In ascending numerical order (12 < 19 < 53 < 85): Twelve, Nineteen, Fifty-three, Eighty-five.',
                'options' => [
                    ['Twelve, Nineteen, Fifty-three, Eighty-five', true],
                    ['Eighty-five, Fifty-three, Nineteen, Twelve', false],
                    ['Nineteen, Twelve, Fifty-three, Eighty-five', false],
                    ['Twelve, Fifty-three, Nineteen, Eighty-five', false],
                ],
            ],
            [
                'name' => 'Arrange from smallest/lightest to biggest/heaviest: Ant, Pigeon, Goat, Horse',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Ascending Order',
                'solution' => 'From smallest to biggest: Ant, Pigeon, Goat, Horse.',
                'options' => [
                    ['Ant, Pigeon, Goat, Horse', true],
                    ['Horse, Goat, Pigeon, Ant', false],
                    ['Pigeon, Ant, Horse, Goat', false],
                    ['Goat, Horse, Ant, Pigeon', false],
                ],
            ],
            [
                'name' => 'Arrange from smallest/lightest to biggest/heaviest: Spoon, Cup, Bucket, Plate',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Ascending Order',
                'solution' => 'From smallest/lightest to biggest/heaviest: Spoon, Cup, Plate, Bucket.',
                'options' => [
                    ['Spoon, Cup, Plate, Bucket', true],
                    ['Bucket, Plate, Cup, Spoon', false],
                    ['Cup, Spoon, Bucket, Plate', false],
                    ['Plate, Bucket, Spoon, Cup', false],
                ],
            ],

            // Section B — "A Pair Of..." & Correct Spelling (Q26-Q33)
            [
                'name' => 'Complete the phrase with matching footwear or wristwear: a pair of _______',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: "A Pair Of..."',
                'solution' => '"socks" are worn in twos, so we say "a pair of socks".',
                'options' => [
                    ['socks', true],
                    ['soup', false],
                    ['chalk', false],
                    ['butter', false],
                ],
            ],
            [
                'name' => 'Complete the phrase with two-part items (gloves / binoculars / chopsticks): a pair of _______',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: "A Pair Of..."',
                'solution' => '"gloves" come in a matching set of two, so we say "a pair of gloves".',
                'options' => [
                    ['gloves', true],
                    ['juice', false],
                    ['sugar', false],
                    ['bread', false],
                ],
            ],
            [
                'name' => 'Choose the correctly spelt word (house / hause / houss):',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Correct Spelling',
                'solution' => 'The correct spelling is "house".',
                'options' => [
                    ['house', true],
                    ['hause', false],
                    ['houss', false],
                    ['houce', false],
                ],
            ],
            [
                'name' => 'Choose the correctly spelt word (carpenter / carpainter / carpentar):',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Correct Spelling',
                'solution' => 'The correct spelling is "carpenter".',
                'options' => [
                    ['carpenter', true],
                    ['carpainter', false],
                    ['carpentar', false],
                    ['carpentor', false],
                ],
            ],
            [
                'name' => 'Choose the correctly spelt word (receive / recieve / raceive):',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Correct Spelling',
                'solution' => 'The correct spelling is "receive" ("i before e except after c").',
                'options' => [
                    ['receive', true],
                    ['recieve', false],
                    ['raceive', false],
                    ['receeve', false],
                ],
            ],
            [
                'name' => 'Choose the correctly spelt word (spectacles / spectcles / spactacles):',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Correct Spelling',
                'solution' => 'The correct spelling is "spectacles".',
                'options' => [
                    ['spectacles', true],
                    ['spectcles', false],
                    ['spactacles', false],
                    ['spectacls', false],
                ],
            ],
            [
                'name' => 'Choose the correctly spelt word (water / watter / watar):',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Correct Spelling',
                'solution' => 'The correct spelling is "water".',
                'options' => [
                    ['water', true],
                    ['watter', false],
                    ['watar', false],
                    ['woter', false],
                ],
            ],
            [
                'name' => 'Choose the correctly spelt word (fruit / fruite / friut):',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Correct Spelling',
                'solution' => 'The correct spelling is "fruit".',
                'options' => [
                    ['fruit', true],
                    ['fruite', false],
                    ['friut', false],
                    ['frute', false],
                ],
            ],

            // Section B — Vocabulary, Sound Pairs & Word Meaning (Q34-Q42)
            [
                'name' => 'Choose the meaning of "pair":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary & Word Meaning',
                'solution' => 'A "pair" means two matching or associated things used together.',
                'options' => [
                    ['Two matching or associated things', true],
                    ['A tall wooden ladder', false],
                    ['A round clay pot', false],
                    ['A loud drumbeat', false],
                ],
            ],
            [
                'name' => 'Choose the meaning of "spectacles":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary & Word Meaning',
                'solution' => '"spectacles" are eyeglasses worn to help a person see better.',
                'options' => [
                    ['Eyeglasses worn to help see better', true],
                    ['Fried snacks on a plate', false],
                    ['Wooden chairs in a hall', false],
                    ['Colourful paper kites', false],
                ],
            ],
            [
                'name' => 'Do "sun" and "son" sound the same or different?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sound Pairs',
                'solution' => '"sun" and "son" are homophones—they sound the same (/sʌn/).',
                'options' => [
                    ['Same', true],
                    ['Different', false],
                ],
            ],
            [
                'name' => 'Do "deer" and "dear" sound the same or different?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sound Pairs',
                'solution' => '"deer" and "dear" are homophones—they sound the same (/dɪə(r)/).',
                'options' => [
                    ['Same', true],
                    ['Different', false],
                ],
            ],
            [
                'name' => 'Do "fair" and "fear" sound the same or different?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sound Pairs',
                'solution' => '"fair" (/feə/) and "fear" (/fɪə/) have different vowel sounds, so they sound different.',
                'options' => [
                    ['Different', true],
                    ['Same', false],
                ],
            ],
            [
                'name' => 'Do "heal" and "heel" sound the same or different?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sound Pairs',
                'solution' => '"heal" and "heel" are homophones—they sound the same (/hiːl/).',
                'options' => [
                    ['Same', true],
                    ['Different', false],
                ],
            ],
            [
                'name' => 'Choose the opposite of "slow":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Opposites',
                'solution' => 'The opposite of "slow" is "fast".',
                'options' => [
                    ['fast', true],
                    ['round', false],
                    ['quiet', false],
                    ['small', false],
                ],
            ],
            [
                'name' => 'Choose the opposite of "bright" (when describing light or day):',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Opposites',
                'solution' => 'The opposite of "bright" is "dark".',
                'options' => [
                    ['dark', true],
                    ['sweet', false],
                    ['tall', false],
                    ['soft', false],
                ],
            ],
            [
                'name' => 'Choose the opposite of "clean" (when describing clothes):',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Opposites',
                'solution' => 'The opposite of "clean" is "dirty".',
                'options' => [
                    ['dirty', true],
                    ['wide', false],
                    ['smooth', false],
                    ['bright', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'Story Version of the Poem: Which short paragraph best tells the story of a father searching everywhere for his spectacles before discovering where they were?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Questions 43–50)',
                'solution' => 'A strong story paragraph shows the father searching several places and ends with the cheerful discovery.',
                'options' => [
                    ['Papa looked worried all morning because his spectacles were missing. He checked his pockets, looked under the table, and searched among old books. Suddenly, I smiled and showed him they were sitting safely on his own head!', true],
                    ['Father pocket table Tuesday.', false],
                    ['He bought ten bicycles and forgot about reading.', false],
                    ['Spectacles cannot ever sit on a head.', false],
                ],
            ],
            [
                'name' => 'Everyday Misplaced Items at Home: Which two-sentence response best writes about things that get misplaced at home and who helps spot them?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Everyday Misplaced Items at Home',
                'solution' => 'It clearly names everyday items misplaced at home (keys, glasses, wallet) and who helps find them.',
                'options' => [
                    ['At home, keys, spectacles, and hair clips often get misplaced during busy mornings. My grandmother or father usually spots them quickly because they check every corner calmly.', true],
                    ['Key clip morning corner.', false],
                    ['Nothing is ever misplaced in any house.', false],
                    ['Yesterday we saw a train inside the kitchen.', false],
                ],
            ],
            [
                'name' => 'Thanking Helpers at Home: Which two-sentence response best describes how you show gratitude to family members who help you find lost things?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Thanking Helpers at Home',
                'solution' => 'It expresses sincere thanks and shows care in return.',
                'options' => [
                    ['Whenever a family member helps me find something I lost, I give them a warm hug and say thank you politely. I also try to help them whenever they are looking for something too.', true],
                    ['I walk away quietly without saying a word.', false],
                    ['Hug family word polite.', false],
                    ['Family members never help each other at home.', false],
                ],
            ],
            [
                'name' => 'Everyday Misplaced Items at School: Which two-sentence response best writes about school items that get misplaced and who helps find them?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Everyday Misplaced Items at School',
                'solution' => 'It names school items (pencil box, ruler, ID card) and who helps locate them.',
                'options' => [
                    ['At school, students often misplace erasers, rulers, pencil boxes, or water bottles. Kind classmates and our class teacher help check desks and shelves to find them.', true],
                    ['Eraser ruler bottle shelf.', false],
                    ['Schools never have desks or water bottles.', false],
                    ['Yesterday a kangaroo sat on the teacher’s chair.', false],
                ],
            ],
            [
                'name' => 'Thanking Helpers at School: Which two-sentence response best describes how you thank someone at school for helping you?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Thanking Helpers at School',
                'solution' => 'It shows polite words and helpful behaviour toward someone at school.',
                'options' => [
                    ['When a friend or teacher helps me at school, I smile and say "Thank you very much!" I also make sure to share my supplies or help them whenever they need a hand.', true],
                    ['Friend teacher school hand.', false],
                    ['I hide behind the door so nobody sees me.', false],
                    ['Saying thank you is not allowed in school.', false],
                ],
            ],
            [
                'name' => 'Moments That Make Papa Happy: Which three-sentence response best writes about actions or achievements that make your father or grandfather happy?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Moments That Make Papa Happy',
                'solution' => 'It uses three clear sentences describing thoughtful actions and achievements that bring joy.',
                'options' => [
                    ['My father beams with pride when I work hard on my schoolwork and read books regularly. Helping him water the plants on Sunday mornings also makes him very happy. Most of all, seeing our family laugh together brings a big smile to his face.', true],
                    ['Father book plant Sunday.', false],
                    ['Making a mess in the living room makes elders happy.', false],
                    ['Elders never smile when children work hard.', false],
                ],
            ],
            [
                'name' => 'Words for Father Across Languages: Which two-sentence response best shares what people call "father" in your language or neighbourhood and how you greet him?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Words for Father',
                'solution' => 'It shares common respectful words for father (such as Papa, Baba, Appa, or Abbu) and a warm greeting.',
                'options' => [
                    ['In my neighbourhood, people call their father "Papa", "Baba", or "Appa" with great affection. Every morning, I greet my father cheerfully with "Good morning, Papa!" and a warm smile.', true],
                    ['Papa Baba Appa morning.', false],
                    ['No language has any word for father.', false],
                    ['My shoes are black and stay under the bed.', false],
                ],
            ],
            [
                'name' => 'A Simple Riddle: Which short riddle best gives clever clues about a familiar object or food item?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: A Simple Riddle',
                'solution' => 'A good riddle gives clear, playful clues about a familiar item without giving away the name too soon.',
                'options' => [
                    ['I have hands that never clap and a round face without eyes. I tick all day to tell you the time. What am I? (A clock)', true],
                    ['I am a clock. Look at the clock. Clock.', false],
                    ['Hand face tick time.', false],
                    ['Yesterday I drank a glass of cool lemon juice.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => "Papa's Spectacles, Assessment-1",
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
