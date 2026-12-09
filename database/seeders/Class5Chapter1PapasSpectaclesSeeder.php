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

class Class5Chapter1PapasSpectaclesSeeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("Papa's Spectacles, Assessment") under CBSE/NCERT -> Class 5 -> English -> Chapter 1: Papa's Spectacles.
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
            .'One busy morning, Uncle Ravi could not find his reading glasses anywhere in the house. '
            .'Without them, he could not read the morning paper, check his grocery list, or chop tomatoes neatly for breakfast. '
            .'He checked his shirt pockets, peeked beneath the dining chair, and looked near the sunny window until his niece smiled and pointed right above his forehead where the glasses were resting.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'Last weekend, grandfather misplaced his wristwatch and spent nearly an hour hunting through the living room. '
            .'Together, we checked the wooden chest near the sofa, searched among old magazines on the coffee table, and lifted a folded shawl on the bed. '
            .'Just as he sighed about buying another watch, he noticed it slipped safely onto his own wrist.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'What was Uncle Ravi searching for one busy morning?',
                'description' => $passage1,
                'solution' => 'Uncle Ravi was searching for his reading glasses.',
                'options' => [
                    ['His reading glasses', true],
                    ['His bicycle keys', false],
                    ['His blue umbrella', false],
                    ['His cricket bat', false],
                ],
            ],
            [
                'name' => 'Name two things Uncle Ravi could not do without his reading glasses:',
                'description' => $passage1,
                'solution' => 'Without his glasses, he could not read the morning paper, check his grocery list, or chop tomatoes neatly.',
                'options' => [
                    ['Read the morning paper and check his grocery list', true],
                    ['Swim in a pool and fly a kite', false],
                    ['Ride a horse and climb a tree', false],
                    ['Play the drums and paint a fence', false],
                ],
            ],
            [
                'name' => 'Where did Uncle Ravi check while looking for his glasses?',
                'description' => $passage1,
                'solution' => 'He checked his shirt pockets, beneath the dining chair, and near the sunny window.',
                'options' => [
                    ['Shirt pockets, beneath the dining chair, and near the sunny window', true],
                    ['Inside the washing machine and under the garden tree', false],
                    ['At the railway station and inside a shoebox', false],
                    ['On the rooftop and inside the refrigerator', false],
                ],
            ],
            [
                'name' => 'Who helped him spot the glasses, and where were they?',
                'description' => $passage1,
                'solution' => 'His niece helped him spot the glasses resting right above his forehead.',
                'options' => [
                    ['His niece; they were resting right above his forehead', true],
                    ['His neighbour; they were inside the kitchen sink', false],
                    ['A postman; they were lying on the front gate', false],
                    ['His brother; they were hidden under a pillow', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: He peeked beneath the dining _______ and looked near the sunny window.',
                'description' => $passage1,
                'solution' => 'The passage states: "peeked beneath the dining chair, and looked near the sunny window."',
                'options' => [
                    ['chair', true],
                    ['cupboard', false],
                    ['sofa', false],
                    ['shelf', false],
                ],
            ],
            [
                'name' => "True or False: Uncle Ravi's glasses were buried deep inside the garden soil.",
                'description' => $passage1,
                'solution' => 'False. They were resting right above his own forehead.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'What did grandfather misplace last weekend?',
                'description' => $passage2,
                'solution' => 'Grandfather misplaced his wristwatch last weekend.',
                'options' => [
                    ['His wristwatch', true],
                    ['His walking stick', false],
                    ['His spectacles', false],
                    ['His woollen cap', false],
                ],
            ],
            [
                'name' => 'Where did the family search among old magazines?',
                'description' => $passage2,
                'solution' => 'They searched among old magazines on the coffee table.',
                'options' => [
                    ['On the coffee table', true],
                    ['Inside a dark cupboard', false],
                    ['Under the kitchen stove', false],
                    ['Beside the garden gate', false],
                ],
            ],
            [
                'name' => 'What did they lift on the bed during their search?',
                'description' => $passage2,
                'solution' => 'They lifted a folded shawl on the bed.',
                'options' => [
                    ['A folded shawl', true],
                    ['A heavy wooden chest', false],
                    ['A stack of notebooks', false],
                    ['A clay flower pot', false],
                ],
            ],
            [
                'name' => 'Where was the watch actually found?',
                'description' => $passage2,
                'solution' => 'He noticed it slipped safely onto his own wrist.',
                'options' => [
                    ['On his own wrist', true],
                    ['Inside the wooden chest', false],
                    ['Under the living room sofa', false],
                    ['Behind the bedroom curtain', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: How long did grandfather spend hunting through the living room?',
                'description' => $passage2,
                'solution' => 'He spent nearly an hour hunting through the living room.',
                'options' => [
                    ['Nearly an hour', true],
                    ['Ten whole years', false],
                    ['Three minutes', false],
                    ['Five seconds', false],
                ],
            ],
            [
                'name' => 'True or False: Grandfather found the watch without ever looking at his wrist first.',
                'description' => $passage2,
                'solution' => 'True. He searched the living room for nearly an hour before noticing it on his own wrist.',
                'options' => [
                    ['True', true],
                    ['False', false],
                ],
            ],

            // Section B — Prepositions (Q13-Q20)
            [
                'name' => 'Fill in the blank (around / after / before / in / above / on / among): He looked _______ the house for his missing spectacles.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Prepositions (around, after, before, in, above, on, among)',
                'solution' => '"around" means in different places throughout the house.',
                'options' => [
                    ['around', true],
                    ['above', false],
                    ['among', false],
                    ['before', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: We checked inside a big wooden box kept _______ the corner.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Prepositions',
                'solution' => '"in" is used for a corner inside a room ("in the corner").',
                'options' => [
                    ['in', true],
                    ['among', false],
                    ['above', false],
                    ['after', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: My father searched _______ the newspapers stacked on the table.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Prepositions',
                'solution' => '"among" is used when looking through a group of items such as stacked newspapers.',
                'options' => [
                    ['among', true],
                    ['above', false],
                    ['before', false],
                    ['after', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: He kept his glasses right _______ the table earlier.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Prepositions',
                'solution' => '"on" shows resting on the top surface of the table.',
                'options' => [
                    ['on', true],
                    ['among', false],
                    ['after', false],
                    ['before', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: He continued searching _______ lunch for a long time.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Prepositions',
                'solution' => '"after" shows time following lunch.',
                'options' => [
                    ['after', true],
                    ['among', false],
                    ['above', false],
                    ['on', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: He sat down on the bed _______ finally giving up.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Prepositions',
                'solution' => '"before" shows sitting down just prior to giving up.',
                'options' => [
                    ['before', true],
                    ['among', false],
                    ['above', false],
                    ['in', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: He took one final look _______ the room before resting.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Prepositions',
                'solution' => '"around" means glancing over all parts of the room.',
                'options' => [
                    ['around', true],
                    ['among', false],
                    ['after', false],
                    ['before', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: A bright lamp hung _______ the study desk.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Prepositions',
                'solution' => '"above" shows the lamp hanging higher over the study desk.',
                'options' => [
                    ['above', true],
                    ['among', false],
                    ['after', false],
                    ['before', false],
                ],
            ],

            // Section B — Ascending Order (Q21-Q25)
            [
                'name' => 'Arrange from smallest/lightest to biggest/heaviest: Towel, Sari, Handkerchief, Bedsheet',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Ascending Order',
                'solution' => 'From smallest to biggest: Handkerchief, Towel, Sari, Bedsheet.',
                'options' => [
                    ['Handkerchief, Towel, Sari, Bedsheet', true],
                    ['Bedsheet, Sari, Towel, Handkerchief', false],
                    ['Towel, Handkerchief, Bedsheet, Sari', false],
                    ['Sari, Bedsheet, Handkerchief, Towel', false],
                ],
            ],
            [
                'name' => 'Arrange from smallest/lightest to biggest/heaviest: Apple, Strawberry, Cherry, Watermelon',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Ascending Order',
                'solution' => 'From smallest to biggest: Cherry, Strawberry, Apple, Watermelon.',
                'options' => [
                    ['Cherry, Strawberry, Apple, Watermelon', true],
                    ['Watermelon, Apple, Strawberry, Cherry', false],
                    ['Strawberry, Cherry, Watermelon, Apple', false],
                    ['Apple, Cherry, Strawberry, Watermelon', false],
                ],
            ],
            [
                'name' => 'Arrange in ascending numerical order: Twenty-nine, Fourteen, Ninety-one, Forty-seven',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Ascending Order',
                'solution' => 'In ascending order (14 < 29 < 47 < 91): Fourteen, Twenty-nine, Forty-seven, Ninety-one.',
                'options' => [
                    ['Fourteen, Twenty-nine, Forty-seven, Ninety-one', true],
                    ['Ninety-one, Forty-seven, Twenty-nine, Fourteen', false],
                    ['Twenty-nine, Fourteen, Forty-seven, Ninety-one', false],
                    ['Fourteen, Forty-seven, Twenty-nine, Ninety-one', false],
                ],
            ],
            [
                'name' => 'Arrange from smallest/lightest to biggest/heaviest: Hen, Crow, Sparrow, Eagle',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Ascending Order',
                'solution' => 'From smallest to biggest: Sparrow, Crow, Hen, Eagle.',
                'options' => [
                    ['Sparrow, Crow, Hen, Eagle', true],
                    ['Eagle, Hen, Crow, Sparrow', false],
                    ['Crow, Sparrow, Eagle, Hen', false],
                    ['Hen, Sparrow, Crow, Eagle', false],
                ],
            ],
            [
                'name' => 'Arrange from smallest/lightest to biggest/heaviest: Ox, Rabbit, Elephant, Squirrel',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Ascending Order',
                'solution' => 'From smallest to biggest: Squirrel, Rabbit, Ox, Elephant.',
                'options' => [
                    ['Squirrel, Rabbit, Ox, Elephant', true],
                    ['Elephant, Ox, Rabbit, Squirrel', false],
                    ['Rabbit, Squirrel, Ox, Elephant', false],
                    ['Ox, Rabbit, Squirrel, Elephant', false],
                ],
            ],

            // Section B — "A Pair Of..." & Correct Spelling (Q26-Q33)
            [
                'name' => 'Complete the phrase with an item worn on hands or feet: a pair of _______',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: "A Pair Of..."',
                'solution' => '"shoes" come in two matching pieces worn together, so we say "a pair of shoes".',
                'options' => [
                    ['shoes', true],
                    ['water', false],
                    ['bread', false],
                    ['music', false],
                ],
            ],
            [
                'name' => 'Complete the phrase with a two-part tool or eyewear: a pair of _______',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: "A Pair Of..."',
                'solution' => '"spectacles" have two lenses joined in one frame, so we say "a pair of spectacles".',
                'options' => [
                    ['spectacles', true],
                    ['milk', false],
                    ['happiness', false],
                    ['sugar', false],
                ],
            ],
            [
                'name' => 'Choose the correctly spelt word (water / watter / weter):',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Correct Spelling',
                'solution' => 'The correct spelling is "water".',
                'options' => [
                    ['water', true],
                    ['watter', false],
                    ['weter', false],
                    ['waater', false],
                ],
            ],
            [
                'name' => 'Choose the correctly spelt word (vegetables / vegatables / veggetables):',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Correct Spelling',
                'solution' => 'The correct spelling is "vegetables".',
                'options' => [
                    ['vegetables', true],
                    ['vegatables', false],
                    ['veggetables', false],
                    ['vegetabels', false],
                ],
            ],
            [
                'name' => 'Choose the correctly spelt word (balloon / baloon / ballun):',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Correct Spelling',
                'solution' => 'The correct spelling is "balloon" (double "l" and double "o").',
                'options' => [
                    ['balloon', true],
                    ['baloon', false],
                    ['ballun', false],
                    ['ballon', false],
                ],
            ],
            [
                'name' => 'Choose the correctly spelt word (fruit / friut / fruet):',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Correct Spelling',
                'solution' => 'The correct spelling is "fruit".',
                'options' => [
                    ['fruit', true],
                    ['friut', false],
                    ['fruet', false],
                    ['froot', false],
                ],
            ],
            [
                'name' => 'Choose the correctly spelt word (spectacles / spectcles / specticals):',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Correct Spelling',
                'solution' => 'The correct spelling is "spectacles".',
                'options' => [
                    ['spectacles', true],
                    ['spectcles', false],
                    ['specticals', false],
                    ['spactacles', false],
                ],
            ],
            [
                'name' => 'Choose the correctly spelt word (principal / princpal / principl):',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Correct Spelling',
                'solution' => 'The correct spelling is "principal".',
                'options' => [
                    ['principal', true],
                    ['princpal', false],
                    ['principl', false],
                    ['princple', false],
                ],
            ],

            // Section B — Vocabulary, Sound Pairs & Word Meaning (Q34-Q42)
            [
                'name' => 'What does "glanced" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary & Word Meaning',
                'solution' => '"glanced" means took a quick look at something.',
                'options' => [
                    ['Took a quick look', true],
                    ['Washed dishes', false],
                    ['Slept soundly', false],
                    ['Shouted loudly', false],
                ],
            ],
            [
                'name' => 'What does "searching" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary & Word Meaning',
                'solution' => '"searching" means looking carefully for something.',
                'options' => [
                    ['Looking carefully for something', true],
                    ['Painting a wall', false],
                    ['Cooking rice', false],
                    ['Playing music', false],
                ],
            ],
            [
                'name' => 'Do "pair" and "pear" sound the same or different?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sound Pairs',
                'solution' => '"pair" and "pear" are homophones—they sound the same (/peə(r)/) but have different spellings and meanings.',
                'options' => [
                    ['Same', true],
                    ['Different', false],
                ],
            ],
            [
                'name' => 'Do "bed" and "bad" sound the same or different?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sound Pairs',
                'solution' => '"bed" and "bad" have different vowel sounds (/e/ vs /æ/), so they sound different.',
                'options' => [
                    ['Different', true],
                    ['Same', false],
                ],
            ],
            [
                'name' => 'Do "ate" and "eight" sound the same or different?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sound Pairs',
                'solution' => '"ate" and "eight" are homophones—they sound the same (/eɪt/).',
                'options' => [
                    ['Same', true],
                    ['Different', false],
                ],
            ],
            [
                'name' => 'Do "hair" and "hare" sound the same or different?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sound Pairs',
                'solution' => '"hair" and "hare" are homophones—they sound the same (/heə(r)/).',
                'options' => [
                    ['Same', true],
                    ['Different', false],
                ],
            ],
            [
                'name' => 'Choose the opposite of "sad":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Opposites',
                'solution' => 'The opposite of "sad" is "happy".',
                'options' => [
                    ['happy', true],
                    ['angry', false],
                    ['tearful', false],
                    ['gloomy', false],
                ],
            ],
            [
                'name' => 'Choose the opposite of "hot" (in describing coffee/tea):',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Opposites',
                'solution' => 'The opposite of "hot" is "cold".',
                'options' => [
                    ['cold', true],
                    ['tall', false],
                    ['bright', false],
                    ['loud', false],
                ],
            ],
            [
                'name' => 'Choose the opposite of "inside" (when talking about playing):',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Opposites',
                'solution' => 'The opposite of "inside" is "outside".',
                'options' => [
                    ['outside', true],
                    ['under', false],
                    ['between', false],
                    ['near', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'Poem into Story: Which short paragraph best turns the idea of losing and finding spectacles into a story?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Questions 43–50)',
                'solution' => 'A strong story paragraph sets the scene, describes the search around the house, and ends with the funny discovery.',
                'options' => [
                    ['Today, my father was unhappy because he lost his spectacles. We searched under the sofa, among newspapers, and in his pockets. Finally, I laughed and pointed right above his head where they were resting all along!', true],
                    ['Spectacles sofa pocket Tuesday.', false],
                    ['I threw my shoes into the garden and went to sleep.', false],
                    ['Nobody ever wears glasses or reads newspapers.', false],
                ],
            ],
            [
                'name' => 'Misplaced Things at Home: Which two-sentence response names things that often get misplaced at home and who helps find them?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Misplaced Things at Home',
                'solution' => 'It clearly names everyday items misplaced at home (keys, spectacles, remote) and who helps find them.',
                'options' => [
                    ['At home, house keys, spectacles, and the TV remote often get misplaced. Usually, my mother or younger sister helps everyone look around and find them quickly.', true],
                    ['Keys spectacles remote floor.', false],
                    ['Nothing is ever lost anywhere in any house.', false],
                    ['Yesterday we saw an elephant on the dining table.', false],
                ],
            ],
            [
                'name' => 'Showing Gratitude at Home: Which two-sentence response tells how you thank someone who helps you find lost items at home?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Showing Gratitude at Home',
                'solution' => 'It shows polite, warm gratitude with words and helpful actions.',
                'options' => [
                    ['When someone helps me find a lost item at home, I smile warmly and say thank you right away. I also promise to keep my things neatly in their proper place next time.', true],
                    ['I snatch the item and walk away without speaking.', false],
                    ['Thank you home smile item.', false],
                    ['Nobody should ever thank family members.', false],
                ],
            ],
            [
                'name' => 'Misplaced Things at School: Which two-sentence response names items children sometimes misplace at school and who helps locate them?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Misplaced Things at School',
                'solution' => 'It names common school items (pencils, erasers, water bottles) and who helps locate them.',
                'options' => [
                    ['At school, children sometimes misplace pencils, erasers, sweaters, or water bottles. Our class teacher, classmates, and the lost-and-found desk help us locate them.', true],
                    ['Pencil eraser bottle desk.', false],
                    ['Children take buses home on Monday mornings.', false],
                    ['School bags never hold books or pencils.', false],
                ],
            ],
            [
                'name' => 'Showing Gratitude at School: Which two-sentence response tells how you express gratitude to a teacher, classmate, or helper at school?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Showing Gratitude at School',
                'solution' => 'It expresses polite thanks and helpfulness toward teachers, classmates, or school helpers.',
                'options' => [
                    ['I thank my teacher, classmate, or school helper politely with a kind smile whenever they help me. Sometimes I also write a short thank-you note or return the favour by helping them.', true],
                    ['Teacher classmate smile note.', false],
                    ['I hide under my desk when someone helps me.', false],
                    ['Helpers at school do not like polite words.', false],
                ],
            ],
            [
                'name' => 'What Makes Father Happy: Which three-sentence response best describes things that make your father or a caring elder smile and feel happy?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: What Makes Father Happy',
                'solution' => 'It uses three clear sentences describing thoughtful actions that make a father or elder happy.',
                'options' => [
                    ['My father feels happy when I finish my homework neatly and keep my room tidy. Sharing a warm cup of tea and talking about my school day always makes him smile. Going for an evening walk together brings him great joy.', true],
                    ['Father homework tea walk.', false],
                    ['Making noise and breaking toys makes everyone happy.', false],
                    ['Nobody smiles when rooms are tidy.', false],
                ],
            ],
            [
                'name' => 'Word for "Father" in Your Language: Which two-sentence response mentions the word used for "father" in your family and what it means to you?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Word for "Father"',
                'solution' => 'It shares a family/regional word for father (such as Papa, Baba, or Pitaji) and explains its warm meaning.',
                'options' => [
                    ['In my family, we lovingly call my father "Papa" or "Baba". To me, the word stands for warmth, gentle guidance, and care every single day.', true],
                    ['Papa Baba word father.', false],
                    ['There is no word for father in any language.', false],
                    ['My pencil is yellow and sits in a blue box.', false],
                ],
            ],
            [
                'name' => 'A Fun Riddle: Which short riddle best describes an everyday household item (like spectacles)?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: A Fun Riddle',
                'solution' => 'A good riddle gives clever, clear clues about an everyday item without naming it directly.',
                'options' => [
                    ['I have two clear eyes of glass and rest gently upon your nose. I help you read tiny letters, yet I cannot see a thing myself. What am I? (Spectacles)', true],
                    ['I am a table. Look at the table. Table.', false],
                    ['Glass nose letter see.', false],
                    ['Yesterday I ate two ripe mangoes for lunch.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => "Papa's Spectacles, Assessment",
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
