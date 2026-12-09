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

class Class4Chapter12MaheshwarAssessment1Seeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("Maheshwar, Assessment-1") under CBSE/NCERT -> Class 4 -> English -> Chapter 12: Maheshwar.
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
            ['name' => 'Class 4', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(
            ['name' => 'English', 'syllabus_id' => $syllabus->id]
        );
        $chapter = Chapter::firstOrCreate(
            [
                'name' => 'Chapter 12: Maheshwar',
                'subject_id' => $subject->id,
                'standard_id' => $standard->id,
            ],
            ['syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (Questions 1–6)\n"
            .'Sitting together in the living room, siblings Rohan and Mira looked at a picture of a stone fort built on high ground beside a flowing river. '
            .'Their aunt told them that a respected queen had guided the kingdom with fairness, built stepwells and schools, and chosen red stone from distant regions to give the fort strength and grace.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'In the weaving town, craftspeople worked carefully at handlooms to weave cotton and silk together. '
            .'Their fabrics were known for two-sided edges and rich colours such as deep green, bright yellow, and warm red. '
            .'Families passed the weaving skill from one generation to the next with pride.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'Where were Rohan and Mira sitting when they saw the picture?',
                'description' => $passage1,
                'solution' => 'Rohan and Mira were sitting together in the living room.',
                'options' => [
                    ['In the living room', true],
                    ['Inside a dark mountain cave', false],
                    ['On a wooden boat in a river', false],
                    ['At a noisy railway platform', false],
                ],
            ],
            [
                'name' => 'Where was the stone fort built according to the passage?',
                'description' => $passage1,
                'solution' => 'The stone fort was built on high ground beside a flowing river.',
                'options' => [
                    ['On high ground beside a flowing river', true],
                    ['Deep under a frozen lake', false],
                    ['In the middle of a sandy desert', false],
                    ['On top of a busy shopping mall', false],
                ],
            ],
            [
                'name' => 'How had the queen guided the kingdom and helped people?',
                'description' => $passage1,
                'solution' => 'She guided the kingdom with fairness and built stepwells and schools.',
                'options' => [
                    ['She guided with fairness and built stepwells and schools', true],
                    ['She closed all schools and locked the town gates', false],
                    ['She moved away to a distant island forever', false],
                    ['She spent all her time sleeping indoors', false],
                ],
            ],
            [
                'name' => 'What kind of stone was used to give the fort strength and grace?',
                'description' => $passage1,
                'solution' => 'Red stone from distant regions was chosen to give the fort strength and grace.',
                'options' => [
                    ['Red stone from distant regions', true],
                    ['Soft white chalk from classrooms', false],
                    ['Melted ice blocks from a freezer', false],
                    ['Green glass marbles from a shop', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Their aunt told them that a respected _______ had guided the kingdom with fairness.',
                'description' => $passage1,
                'solution' => 'The passage states: "a respected queen had guided the kingdom with fairness".',
                'options' => [
                    ['queen', true],
                    ['sailor', false],
                    ['painter', false],
                    ['farmer', false],
                ],
            ],
            [
                'name' => 'True or False: The queen never built schools or wells for her people.',
                'description' => $passage1,
                'solution' => 'False. She built stepwells and schools for her people.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'How did craftspeople weave cotton and silk together?',
                'description' => $passage2,
                'solution' => 'Craftspeople worked carefully at handlooms to weave cotton and silk together.',
                'options' => [
                    ['They worked carefully at handlooms', true],
                    ['They used heavy iron hammers on rocks', false],
                    ['They glued paper strips with mud', false],
                    ['They painted plastic sheets in the rain', false],
                ],
            ],
            [
                'name' => 'What were their fabrics known for?',
                'description' => $passage2,
                'solution' => 'Their fabrics were known for two-sided edges and rich colours.',
                'options' => [
                    ['Two-sided edges and rich colours', true],
                    ['Loud bells and sharp metal corners', false],
                    ['Torn holes and faded grey dust', false],
                    ['Heavy iron chains and glass beads', false],
                ],
            ],
            [
                'name' => 'Name two colours mentioned in Passage 2:',
                'description' => $passage2,
                'solution' => 'The passage mentions deep green, bright yellow, and warm red.',
                'options' => [
                    ['Deep green and bright yellow', true],
                    ['Pitch black and snowy white', false],
                    ['Silver grey and pale violet', false],
                    ['Neon orange and muddy brown', false],
                ],
            ],
            [
                'name' => 'How did families treat the weaving skill?',
                'description' => $passage2,
                'solution' => 'Families passed the weaving skill from one generation to the next with pride.',
                'options' => [
                    ['They passed it from one generation to the next with pride', true],
                    ['They hid all handlooms in a locked basement', false],
                    ['They forgot the skill completely after one week', false],
                    ['They threw their threads into the river', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: Where did craftspeople work to weave the cloth?',
                'description' => $passage2,
                'solution' => 'Craftspeople worked at handlooms to weave the cloth.',
                'options' => [
                    ['At handlooms', true],
                    ['Inside a submarine', false],
                    ['On a rocket ship', false],
                    ['Under a waterfall', false],
                ],
            ],
            [
                'name' => 'True or False: Nobody took pride in the weaving skill in the town.',
                'description' => $passage2,
                'solution' => 'False. Families passed the weaving skill from one generation to the next with pride.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section B — Articles (Q13-Q20)
            [
                'name' => 'Fill in the blank (a / an / the): _______ clever monkey sat on a tall oak tree.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Articles (a / an / the)',
                'solution' => '"A" is used before "clever monkey" because "clever" begins with a consonant sound.',
                'options' => [
                    ['A', true],
                    ['An', false],
                    ['The', false],
                ],
            ],
            [
                'name' => 'Fill in the blank (a / an / the): It saw _______ old man carrying a cloth bag.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Articles (a / an / the)',
                'solution' => '"an" is used before "old man" because "old" begins with a vowel sound.',
                'options' => [
                    ['an', true],
                    ['a', false],
                    ['the', false],
                ],
            ],
            [
                'name' => 'Fill in the blank (a / an / the): Inside the bag were _______ orange, a pear, and a carrot.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Articles (a / an / the)',
                'solution' => '"an" is used before "orange" because "orange" starts with a vowel sound.',
                'options' => [
                    ['an', true],
                    ['a', false],
                    ['the', false],
                ],
            ],
            [
                'name' => 'Fill in the blank (a / an / the): The monkey gave _______ carrot to a brown bear.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Articles (a / an / the)',
                'solution' => '"the" refers to the specific carrot that was inside the bag.',
                'options' => [
                    ['the', true],
                    ['a', false],
                    ['an', false],
                ],
            ],
            [
                'name' => 'Fill in the blank (a / an / the): It gave a pear to _______ elephant.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Articles (a / an / the)',
                'solution' => '"an" is used before "elephant" because "elephant" begins with a vowel sound.',
                'options' => [
                    ['an', true],
                    ['a', false],
                    ['the', false],
                ],
            ],
            [
                'name' => 'Fill in the blank (a / an / the): The monkey kept _______ olive in a small box.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Articles (a / an / the)',
                'solution' => '"an" is used before "olive" because "olive" begins with a vowel sound.',
                'options' => [
                    ['an', true],
                    ['a', false],
                    ['the', false],
                ],
            ],
            [
                'name' => 'Fill in the blank (a / an / the): A little dog found _______ apple and ran away.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Articles (a / an / the)',
                'solution' => '"an" is used before "apple" because "apple" begins with a vowel sound.',
                'options' => [
                    ['an', true],
                    ['a', false],
                    ['the', false],
                ],
            ],
            [
                'name' => 'Fill in the blank (a / an / the): We visited _______ famous fort beside the river.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Articles (a / an / the)',
                'solution' => '"the" points to the specific famous fort beside the river, or "a" before a consonant sound—here "the" fits the specific fort beside the river.',
                'options' => [
                    ['the', true],
                    ['an', false],
                    ['a', false],
                ],
            ],

            // Section B — Silent 'g' Words & Similar-Meaning / Odd-One-Out Words (Q21-Q30)
            [
                'name' => 'In the word "sign", is the letter "g" silent?',
                'description' => "SECTION B – GRAMMAR & VOCABULARY: Silent 'g' Words",
                'solution' => 'Yes. In "sign", the letter "g" is silent (pronounced /saɪn/).',
                'options' => [
                    ['Yes', true],
                    ['No', false],
                ],
            ],
            [
                'name' => 'Choose the word with a silent "g" (night / green / mango):',
                'description' => "SECTION B – GRAMMAR & VOCABULARY: Silent 'g' Words",
                'solution' => '"night" has a silent "g", whereas "g" is pronounced in "green" and "mango".',
                'options' => [
                    ['night', true],
                    ['green', false],
                    ['mango', false],
                    ['garden', false],
                ],
            ],
            [
                'name' => 'Choose the word with a silent "g" (light / flag / bag):',
                'description' => "SECTION B – GRAMMAR & VOCABULARY: Silent 'g' Words",
                'solution' => '"light" has a silent "g", whereas "g" is pronounced in "flag" and "bag".',
                'options' => [
                    ['light', true],
                    ['flag', false],
                    ['bag', false],
                    ['goat', false],
                ],
            ],
            [
                'name' => 'Choose the word with a silent "g" (high / grass / grapes):',
                'description' => "SECTION B – GRAMMAR & VOCABULARY: Silent 'g' Words",
                'solution' => '"high" has a silent "g" (in "gh"), whereas "g" is pronounced in "grass" and "grapes".',
                'options' => [
                    ['high', true],
                    ['grass', false],
                    ['grapes', false],
                    ['gate', false],
                ],
            ],
            [
                'name' => 'Choose the word with a silent "g" (design / sing / ring):',
                'description' => "SECTION B – GRAMMAR & VOCABULARY: Silent 'g' Words",
                'solution' => '"design" has a silent "g", whereas "sing" and "ring" have an "-ng" sound.',
                'options' => [
                    ['design', true],
                    ['sing', false],
                    ['ring', false],
                    ['king', false],
                ],
            ],
            [
                'name' => 'Find the odd word out: happy, joyful, cheerful, upset',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Odd One Out & Similar Meanings',
                'solution' => '"upset" means unhappy, while happy, joyful, and cheerful all express happiness.',
                'options' => [
                    ['upset', true],
                    ['happy', false],
                    ['joyful', false],
                    ['cheerful', false],
                ],
            ],
            [
                'name' => 'Find the odd word out: brave, bold, fearless, timid',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Odd One Out & Similar Meanings',
                'solution' => '"timid" means shy or easily frightened, whereas brave, bold, and fearless mean courageous.',
                'options' => [
                    ['timid', true],
                    ['brave', false],
                    ['bold', false],
                    ['fearless', false],
                ],
            ],
            [
                'name' => 'Find the odd word out: soft, gentle, tender, harsh',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Odd One Out & Similar Meanings',
                'solution' => '"harsh" means rough or severe, while soft, gentle, and tender have mild meanings.',
                'options' => [
                    ['harsh', true],
                    ['soft', false],
                    ['gentle', false],
                    ['tender', false],
                ],
            ],
            [
                'name' => 'Find the odd word out: river, lake, stream, mountain',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Odd One Out & Similar Meanings',
                'solution' => '"mountain" is a high landform, while river, lake, and stream are water bodies.',
                'options' => [
                    ['mountain', true],
                    ['river', false],
                    ['lake', false],
                    ['stream', false],
                ],
            ],
            [
                'name' => 'Choose one word that means almost the same as "smiling":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Synonyms',
                'solution' => '"grinning" means smiling broadly and has almost the same meaning as "smiling".',
                'options' => [
                    ['grinning', true],
                    ['crying', false],
                    ['frowning', false],
                    ['shouting', false],
                ],
            ],

            // Section B — Vocabulary & Chapter Facts (Q31-Q40)
            [
                'name' => 'Choose the meaning of "majestic":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary & Chapter Facts',
                'solution' => '"majestic" means stately, grand, and splendid.',
                'options' => [
                    ['Stately, grand, and splendid', true],
                    ['Broken and rusty', false],
                    ['Tiny and silent', false],
                    ['Wet and muddy', false],
                ],
            ],
            [
                'name' => 'Choose the meaning of "unique":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary & Chapter Facts',
                'solution' => '"unique" means unusual and special in its own way.',
                'options' => [
                    ['Unusual and special in its own way', true],
                    ['Very cold and icy', false],
                    ['Plain and repeated', false],
                    ['Heavy and square', false],
                ],
            ],
            [
                'name' => 'Choose the meaning of "fort":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary & Chapter Facts',
                'solution' => 'A "fort" is a fortified place or stronghold built for protection.',
                'options' => [
                    ['A fortified place or stronghold', true],
                    ['A paper kite', false],
                    ['A plastic lunchbox', false],
                    ['A small wooden spoon', false],
                ],
            ],
            [
                'name' => 'Choose the meaning of "ruler":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary & Chapter Facts',
                'solution' => 'A "ruler" is one who rules a kingdom or state.',
                'options' => [
                    ['One who rules a kingdom or state', true],
                    ['A wooden spoon', false],
                    ['A woven basket', false],
                    ['A clay pot', false],
                ],
            ],
            [
                'name' => 'Choose the meaning of "balconies":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary & Chapter Facts',
                'solution' => '"balconies" are platforms extending from an upper wall of a building.',
                'options' => [
                    ['Platforms extending from an upper wall', true],
                    ['Deep underground wells', false],
                    ['Narrow forest paths', false],
                    ['Wooden river boats', false],
                ],
            ],
            [
                'name' => 'Approximately how far from Indore is Maheshwar mentioned in the lesson?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Chapter Facts',
                'solution' => 'Maheshwar is mentioned as being about 95 kilometres from Indore.',
                'options' => [
                    ['95 kilometres', true],
                    ['950 kilometres', false],
                    ['5 kilometres', false],
                    ['2,500 kilometres', false],
                ],
            ],
            [
                'name' => 'Which stones were brought from Gujarat and Rajasthan to build the fort?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Chapter Facts',
                'solution' => 'Special red stones were brought from Gujarat and Rajasthan to build Maheshwar Fort.',
                'options' => [
                    ['Special red stones', true],
                    ['Ice blocks', false],
                    ['Soft chalk sticks', false],
                    ['Plastic bricks', false],
                ],
            ],
            [
                'name' => 'What famous handwoven garment is associated with Maheshwar in the lesson?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Chapter Facts',
                'solution' => 'The Maheshwari saree is the famous handwoven garment associated with Maheshwar.',
                'options' => [
                    ['Maheshwari saree', true],
                    ['Woollen blanket', false],
                    ['Leather jacket', false],
                    ['Plastic raincoat', false],
                ],
            ],
            [
                'name' => "What does \"Chachi\" mean in the chapter's note?",
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Chapter Facts',
                'solution' => '"Chachi" means paternal aunt (father\'s brother\'s wife).',
                'options' => [
                    ['Paternal aunt', true],
                    ['Maternal grandfather', false],
                    ['Elder brother', false],
                    ['School principal', false],
                ],
            ],
            [
                'name' => 'What did Aarav and Ananya do after hearing about the fort?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Chapter Facts',
                'solution' => 'After hearing about Maheshwar Fort, Aarav and Ananya planned a visit to explore it.',
                'options' => [
                    ['Planned a visit to explore it', true],
                    ['Tore up the newspaper', false],
                    ['Forgot about the fort immediately', false],
                    ['Moved to another country', false],
                ],
            ],

            // Section B — More Word & Sentence Checks (Q41-Q42)
            [
                'name' => 'Choose a word that means almost the same as "kind":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Word & Sentence Checks',
                'solution' => '"gentle" is caring and soft-hearted, close in meaning to "kind".',
                'options' => [
                    ['gentle', true],
                    ['cruel', false],
                    ['harsh', false],
                    ['angry', false],
                ],
            ],
            [
                'name' => 'Add a full stop (.) or question mark (?) at the end: Queen Ahilya Bai ruled with kindness and wisdom',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Punctuation',
                'solution' => 'This is a statement telling a fact, so it ends with a full stop (.).',
                'options' => [
                    ['.', true],
                    ['?', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'Visiting a Historic Fort: Which short paragraph best describes exploring an old fort with your family and what part amazed you most?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Questions 43–50)',
                'solution' => 'A strong Grade 4 paragraph uses 4–5 clear sentences describing the visit and the most amazing feature.',
                'options' => [
                    ['Last winter, my family visited an old stone fort beside a quiet river. We walked up wide steps and saw tall carved arches. The overhanging balconies amazed me most because we could see boats gliding below.', true],
                    ['Fort river winter step.', false],
                    ['I stayed inside the car and refused to see the fort.', false],
                    ['Old forts are made of cardboard and glue.', false],
                ],
            ],
            [
                'name' => "Facts About Maheshwar: Which short paragraph best summarizes what you learned about Maheshwar's fort, river view, or sarees?",
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Facts About Maheshwar',
                'solution' => 'It accurately summarizes Maheshwar Fort, its Narmada river view, and famous Maheshwari sarees.',
                'options' => [
                    ['Maheshwar is a historic town in Madhya Pradesh about 95 kilometres from Indore. Its red-stone fort overlooks the calm Narmada River. Maheshwar is also famous for colourful Maheshwari sarees woven from cotton and silk.', true],
                    ['Maheshwar is an icy island in the Arctic Ocean.', false],
                    ['Saree river stone town.', false],
                    ['Nobody weaves cloth or visits forts in Madhya Pradesh.', false],
                ],
            ],
            [
                'name' => 'A Local Landmark: Which short paragraph best writes about a monument, temple, museum, or old building in your district and why people visit it?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: A Local Landmark',
                'solution' => 'It clearly names a local landmark and explains why visitors enjoy seeing it.',
                'options' => [
                    ['In our district stands an old stone museum with carved wooden doors. Inside, visitors see ancient coins, pottery, and handwoven textiles. Families and students visit it to learn about our local history and art.', true],
                    ['Museum coin pot door.', false],
                    ['There are no landmarks or museums anywhere in India.', false],
                    ['Yesterday I sharpened three pencils before lunch.', false],
                ],
            ],
            [
                'name' => 'Connecting with Heritage: Which short paragraph best explains why older buildings and stories matter to people in a community?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Connecting with Heritage',
                'solution' => 'It explains how historic buildings and stories preserve memories, pride, and community identity.',
                'options' => [
                    ['Older buildings and stories remind us of the hard work and wisdom of past generations. They help children understand their roots and local traditions. Protecting heritage keeps a community proud and united.', true],
                    ['Old buildings should be forgotten because they are old.', false],
                    ['Building story root community.', false],
                    ['Stories have no connection to people or history.', false],
                ],
            ],
            [
                'name' => 'Traditional Weaving: Which three-sentence response best explains how handwoven cloth shows patience, skill, and culture?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Traditional Weaving',
                'solution' => 'It uses three clear sentences linking handloom weaving with patience, artistic skill, and cultural heritage.',
                'options' => [
                    ['Handwoven cloth takes great patience because each thread is guided carefully on a loom. Weavers use years of skill to form neat borders and rich colours. Every finished saree carries the proud culture of its region.', true],
                    ['Weaving requires zero skill and finishes in one second.', false],
                    ['Thread loom colour culture.', false],
                    ['Clothes appear by magic inside plastic bags.', false],
                ],
            ],
            [
                'name' => 'Qualities of a Good Leader: Which three-sentence response best explains how wisdom and kindness help a leader care for others?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Qualities of a Good Leader',
                'solution' => 'It shows how wisdom guides fair choices while kindness ensures everyone is helped.',
                'options' => [
                    ['Wisdom helps a leader make fair decisions and solve hard problems calmly. Kindness inspires the leader to build schools, wells, and safe spaces for every citizen. Together, wisdom and kindness earn lasting trust and respect.', true],
                    ['A leader should never be wise or kind to citizens.', false],
                    ['Wisdom kindness school well.', false],
                    ['Good leaders only play video games all day.', false],
                ],
            ],
            [
                'name' => 'Using Articles Correctly: Which pair of sentences uses "a" before a consonant sound and "the" for a specific place or object?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Using Articles',
                'solution' => 'Sentence 1 uses "a" before "red" (consonant sound); Sentence 2 uses "the" for the specific fort.',
                'options' => [
                    ['1. She wore a red Maheshwari saree. 2. We admired the carved balconies of Maheshwar Fort.', true],
                    ['1. She wore an red Maheshwari saree. 2. We admired a balconies.', false],
                    ['1. Red saree wore. 2. Balcony fort admired.', false],
                    ['1. She wore the a saree. 2. We saw an carved balcony.', false],
                ],
            ],
            [
                'name' => 'Making & Solving a Fort Puzzle: Which three-sentence response best describes creating a picture puzzle of a fort and solving it with friends?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Making & Solving a Fort Puzzle',
                'solution' => 'It uses three clear sentences to describe making the puzzle and solving it together with friends.',
                'options' => [
                    ['We drew a bright picture of a riverside fort and cut it into neat cardboard puzzle pieces. Then my friends and I worked together to match the river, sky, and red stone walls. Completing the fort puzzle together felt exciting and fun.', true],
                    ['Puzzle fort cardboard friend.', false],
                    ['I threw the cardboard pieces away before anyone could play.', false],
                    ['Friends never help each other solve puzzles.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Maheshwar, Assessment-1',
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
