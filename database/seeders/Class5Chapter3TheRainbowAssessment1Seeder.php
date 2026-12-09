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

class Class5Chapter3TheRainbowAssessment1Seeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("The Rainbow, Assessment-1") under CBSE/NCERT -> Class 5 -> English -> Chapter 3: The Rainbow.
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
                'name' => 'Chapter 3: The Rainbow',
                'subject_id' => $subject->id,
                'standard_id' => $standard->id,
            ],
            ['syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (Questions 1–6)\n"
            .'From the top of the hill, Aarav watched fishing boats glide across a calm lake while tall ships sailed far out on the deep ocean. '
            .'After a light shower passed, a shining arc appeared high above the trees, stretching across the sky like a bridge of light. '
            .'Aarav stood quietly, amazed by how bright the colours looked against the soft clouds.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'In art class, children mixed primary colours to discover new shades. '
            .'Red and yellow made bright orange, blue and yellow made fresh green, and red and blue made rich purple. '
            .'Everyone enjoyed testing colour combinations and painting cheerful scenes on their sheets.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'What did Aarav watch from the top of the hill?',
                'description' => $passage1,
                'solution' => 'He watched fishing boats glide across a calm lake while tall ships sailed far out on the deep ocean.',
                'options' => [
                    ['Fishing boats on a calm lake and tall ships on the deep ocean', true],
                    ['Fast trains racing inside dark tunnels', false],
                    ['Buses parked in a city garage', false],
                    ['Snowmen melting in a courtyard', false],
                ],
            ],
            [
                'name' => 'Where did tall ships sail according to the passage?',
                'description' => $passage1,
                'solution' => 'Tall ships sailed far out on the deep ocean.',
                'options' => [
                    ['Far out on the deep ocean', true],
                    ['Along a narrow garden path', false],
                    ['Inside a small pond', false],
                    ['Above the hill treetops', false],
                ],
            ],
            [
                'name' => 'What appeared high above the trees after a light shower?',
                'description' => $passage1,
                'solution' => 'A shining arc (a rainbow) appeared high above the trees, stretching across the sky.',
                'options' => [
                    ['A shining arc stretching across the sky like a bridge of light', true],
                    ['A heavy iron bridge made of stones', false],
                    ['A flock of black crows carrying sticks', false],
                    ['A thick grey fog hiding the ground', false],
                ],
            ],
            [
                'name' => 'How did Aarav feel looking at the colours against the soft clouds?',
                'description' => $passage1,
                'solution' => 'Aarav stood quietly, amazed by how bright the colours looked.',
                'options' => [
                    ['Amazed by how bright the colours looked', true],
                    ['Angry and bored', false],
                    ['Frightened and sleepy', false],
                    ['Confused and upset', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Fishing boats glided across a calm _______ while tall ships sailed out on the ocean.',
                'description' => $passage1,
                'solution' => 'The passage states: "watched fishing boats glide across a calm lake".',
                'options' => [
                    ['lake', true],
                    ['mountain', false],
                    ['bridge', false],
                    ['street', false],
                ],
            ],
            [
                'name' => 'True or False: Aarav saw no water or sky views from the top of the hill.',
                'description' => $passage1,
                'solution' => 'False. He saw a calm lake, the deep ocean, soft clouds, and a shining rainbow arc.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'What did children mix in art class?',
                'description' => $passage2,
                'solution' => 'Children mixed primary colours to discover new shades.',
                'options' => [
                    ['Primary colours', true],
                    ['Dry sand and stones', false],
                    ['Flour and salt', false],
                    ['Glue and dry leaves', false],
                ],
            ],
            [
                'name' => 'What colour did red and yellow make?',
                'description' => $passage2,
                'solution' => 'Red and yellow made bright orange.',
                'options' => [
                    ['Bright orange', true],
                    ['Fresh green', false],
                    ['Rich purple', false],
                    ['Deep black', false],
                ],
            ],
            [
                'name' => 'What colour did blue and yellow make?',
                'description' => $passage2,
                'solution' => 'Blue and yellow made fresh green.',
                'options' => [
                    ['Fresh green', true],
                    ['Bright orange', false],
                    ['Rich purple', false],
                    ['Pale pink', false],
                ],
            ],
            [
                'name' => 'What colour did red and blue make?',
                'description' => $passage2,
                'solution' => 'Red and blue made rich purple.',
                'options' => [
                    ['Rich purple', true],
                    ['Fresh green', false],
                    ['Bright orange', false],
                    ['Light grey', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: What did the children enjoy doing in art class?',
                'description' => $passage2,
                'solution' => 'Everyone enjoyed testing colour combinations and painting cheerful scenes.',
                'options' => [
                    ['Testing colour combinations and painting cheerful scenes', true],
                    ['Sleeping through the whole lesson', false],
                    ['Tearing their painting sheets into tiny bits', false],
                    ['Hiding their paintbrushes under the desk', false],
                ],
            ],
            [
                'name' => 'True or False: Mixing colours never creates any new shades.',
                'description' => $passage2,
                'solution' => 'False. Mixing primary colours creates new shades like orange, green, and purple.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section B — Compound Words ("Friend Words") & Anagrams (Q13-Q20)
            [
                'name' => 'Join sun + flower to make a compound word:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Compound Words ("Friend Words") & Anagrams',
                'solution' => 'Joining "sun" + "flower" forms "sunflower".',
                'options' => [
                    ['sunflower', true],
                    ['flowersun', false],
                    ['sunleaf', false],
                    ['moonflower', false],
                ],
            ],
            [
                'name' => 'Join arm + chair to make a compound word:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Compound Words ("Friend Words")',
                'solution' => 'Joining "arm" + "chair" forms "armchair".',
                'options' => [
                    ['armchair', true],
                    ['chairarm', false],
                    ['armtable', false],
                    ['handchair', false],
                ],
            ],
            [
                'name' => 'Join earth + worm to make a compound word:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Compound Words ("Friend Words")',
                'solution' => 'Joining "earth" + "worm" forms "earthworm".',
                'options' => [
                    ['earthworm', true],
                    ['wormearth', false],
                    ['earthrock', false],
                    ['sandworm', false],
                ],
            ],
            [
                'name' => 'Join table + cloth to make a compound word:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Compound Words ("Friend Words")',
                'solution' => 'Joining "table" + "cloth" forms "tablecloth".',
                'options' => [
                    ['tablecloth', true],
                    ['clothtable', false],
                    ['tablebook', false],
                    ['bedcloth', false],
                ],
            ],
            [
                'name' => 'Join rain + drop to make a compound word:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Compound Words ("Friend Words")',
                'solution' => 'Joining "rain" + "drop" forms "raindrop".',
                'options' => [
                    ['raindrop', true],
                    ['droprain', false],
                    ['rainwind', false],
                    ['snowdrop', false],
                ],
            ],
            [
                'name' => 'Unscramble "sae" to form a word from the poem:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Anagrams',
                'solution' => 'Unscrambling the letters s-a-e gives "sea".',
                'options' => [
                    ['sea', true],
                    ['sky', false],
                    ['sun', false],
                    ['sail', false],
                ],
            ],
            [
                'name' => 'Unscramble "oduscl" to form a word from the poem:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Anagrams',
                'solution' => 'Unscrambling the letters o-d-u-s-c-l gives "clouds".',
                'options' => [
                    ['clouds', true],
                    ['colours', false],
                    ['crowds', false],
                    ['clocks', false],
                ],
            ],
            [
                'name' => 'Unscramble "owb" to form a word from the poem:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Anagrams',
                'solution' => 'Unscrambling the letters o-w-b gives "bow".',
                'options' => [
                    ['bow', true],
                    ['boat', false],
                    ['box', false],
                    ['boy', false],
                ],
            ],

            // Section B — Nouns vs. Verbs (Dual-Use Words) (Q21-Q28)
            [
                'name' => 'Identify "cry" as a Noun or Verb: The baby began to cry when hungry.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Nouns vs. Verbs (Dual-Use Words)',
                'solution' => '"cry" shows the action the baby began to do, so it is a Verb.',
                'options' => [
                    ['Verb', true],
                    ['Noun', false],
                    ['Adjective', false],
                    ['Preposition', false],
                ],
            ],
            [
                'name' => 'Identify "cry" as a Noun or Verb: We heard a loud cry from the next yard.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Nouns vs. Verbs (Dual-Use Words)',
                'solution' => '"cry" names the sound we heard, so it is a Noun.',
                'options' => [
                    ['Noun', true],
                    ['Verb', false],
                    ['Adverb', false],
                    ['Conjunction', false],
                ],
            ],
            [
                'name' => 'Identify "filter" as a Noun or Verb: They filter the drinking water carefully.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Nouns vs. Verbs (Dual-Use Words)',
                'solution' => '"filter" expresses the action of cleaning/straining water, so it is a Verb.',
                'options' => [
                    ['Verb', true],
                    ['Noun', false],
                    ['Pronoun', false],
                    ['Preposition', false],
                ],
            ],
            [
                'name' => 'Identify "filter" as a Noun or Verb: A clean filter helps keep the air fresh.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Nouns vs. Verbs (Dual-Use Words)',
                'solution' => '"filter" names the device that cleans the air, so it is a Noun.',
                'options' => [
                    ['Noun', true],
                    ['Verb', false],
                    ['Adverb', false],
                    ['Conjunction', false],
                ],
            ],
            [
                'name' => 'Identify "bat" as a Noun or Verb: Rohan held his wooden bat tightly.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Nouns vs. Verbs (Dual-Use Words)',
                'solution' => '"bat" names the sports equipment Rohan held, so it is a Noun.',
                'options' => [
                    ['Noun', true],
                    ['Verb', false],
                    ['Adjective', false],
                    ['Preposition', false],
                ],
            ],
            [
                'name' => 'Identify "bat" as a Noun or Verb: We will bat carefully in the second innings.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Nouns vs. Verbs (Dual-Use Words)',
                'solution' => '"bat" tells the action we will do in the match, so it is a Verb.',
                'options' => [
                    ['Verb', true],
                    ['Noun', false],
                    ['Pronoun', false],
                    ['Adjective', false],
                ],
            ],
            [
                'name' => 'Identify "play" as a Noun or Verb: Children love to play outdoors in the evening.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Nouns vs. Verbs (Dual-Use Words)',
                'solution' => '"play" shows the action children love to do, so it is a Verb.',
                'options' => [
                    ['Verb', true],
                    ['Noun', false],
                    ['Adverb', false],
                    ['Preposition', false],
                ],
            ],
            [
                'name' => 'Identify "dance" as a Noun or Verb: They performed a graceful dance on stage.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Nouns vs. Verbs (Dual-Use Words)',
                'solution' => '"dance" names the performance on stage, so it is a Noun.',
                'options' => [
                    ['Noun', true],
                    ['Verb', false],
                    ['Adjective', false],
                    ['Conjunction', false],
                ],
            ],

            // Section B — Antonyms Starting with 'S' & Rhyming Words (Q29-Q36)
            [
                'name' => "Write the opposite of \"finish\" starting with 'S':",
                'description' => "SECTION B – GRAMMAR & VOCABULARY: Antonyms Starting with 'S'",
                'solution' => 'The opposite of "finish" starting with S is "start".',
                'options' => [
                    ['start', true],
                    ['stop', false],
                    ['sleep', false],
                    ['slow', false],
                ],
            ],
            [
                'name' => "Write the opposite of \"addition\" starting with 'S':",
                'description' => "SECTION B – GRAMMAR & VOCABULARY: Antonyms Starting with 'S'",
                'solution' => 'The opposite of "addition" starting with S is "subtraction".',
                'options' => [
                    ['subtraction', true],
                    ['summation', false],
                    ['simplest', false],
                    ['solution', false],
                ],
            ],
            [
                'name' => "Write the opposite of \"complicated\" starting with 'S':",
                'description' => "SECTION B – GRAMMAR & VOCABULARY: Antonyms Starting with 'S'",
                'solution' => 'The opposite of "complicated" starting with S is "simple".',
                'options' => [
                    ['simple', true],
                    ['strict', false],
                    ['strong', false],
                    ['sharp', false],
                ],
            ],
            [
                'name' => "Write the opposite of \"dark or dim\" starting with 'S':",
                'description' => "SECTION B – GRAMMAR & VOCABULARY: Antonyms Starting with 'S'",
                'solution' => 'The opposite of "dark or dim" starting with S is "shiny" (or "sunny").',
                'options' => [
                    ['shiny', true],
                    ['shadowy', false],
                    ['slow', false],
                    ['silent', false],
                ],
            ],
            [
                'name' => "Write the opposite of \"sad or sorrowful\" starting with 'S':",
                'description' => "SECTION B – GRAMMAR & VOCABULARY: Antonyms Starting with 'S'",
                'solution' => 'The opposite of "sad or sorrowful" starting with S is "smiling".',
                'options' => [
                    ['smiling', true],
                    ['sobbing', false],
                    ['scared', false],
                    ['sleepy', false],
                ],
            ],
            [
                'name' => "Write the opposite of \"short or low\" starting with 'S':",
                'description' => "SECTION B – GRAMMAR & VOCABULARY: Antonyms Starting with 'S'",
                'solution' => 'The opposite of "short or low" starting with S is "sky-high" (or "soaring").',
                'options' => [
                    ['sky-high', true],
                    ['small', false],
                    ['sunken', false],
                    ['shallow', false],
                ],
            ],
            [
                'name' => 'Choose a word that rhymes with "rain" (for example: train, pain):',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Rhyming Words',
                'solution' => '"gain" ends with the same "-ain" sound and rhymes with "rain".',
                'options' => [
                    ['gain', true],
                    ['run', false],
                    ['red', false],
                    ['ring', false],
                ],
            ],
            [
                'name' => 'Choose a word that rhymes with "sun" (for example: fun, run):',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Rhyming Words',
                'solution' => '"bun" ends with the same "-un" sound and rhymes with "sun".',
                'options' => [
                    ['bun', true],
                    ['rain', false],
                    ['sky', false],
                    ['sea', false],
                ],
            ],

            // Section B — VIBGYOR, Colour Mixing & Kitchen Spices (Q37-Q42)
            [
                'name' => 'In the poem, what does "bow" refer to?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VIBGYOR, Colour Mixing & Kitchen Spices',
                'solution' => 'In the poem "The Rainbow", "bow" refers to the rainbow arcing across the sky.',
                'options' => [
                    ['A rainbow arcing across the sky', true],
                    ['A wooden bow and arrow', false],
                    ['A ribbon tied on a gift box', false],
                    ['Bending forward on a stage', false],
                ],
            ],
            [
                'name' => 'What does "I" stand for in VIBGYOR?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VIBGYOR',
                'solution' => 'In VIBGYOR, "I" stands for Indigo.',
                'options' => [
                    ['Indigo', true],
                    ['Iron', false],
                    ['Ivory', false],
                    ['Ice', false],
                ],
            ],
            [
                'name' => 'What do "B" and "O" stand for in VIBGYOR?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VIBGYOR',
                'solution' => 'In VIBGYOR, "B" stands for Blue and "O" stands for Orange.',
                'options' => [
                    ['Blue and Orange', true],
                    ['Brown and Olive', false],
                    ['Black and Ochre', false],
                    ['Beige and Onyx', false],
                ],
            ],
            [
                'name' => 'What new colour do you get by mixing blue and yellow?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Colour Mixing',
                'solution' => 'Mixing blue and yellow makes green.',
                'options' => [
                    ['green', true],
                    ['black', false],
                    ['orange', false],
                    ['pink', false],
                ],
            ],
            [
                'name' => 'What new colour do you get by mixing red, yellow, and blue together?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Colour Mixing',
                'solution' => 'Mixing red, yellow, and blue paint together produces brown.',
                'options' => [
                    ['brown', true],
                    ['white', false],
                    ['sky-blue', false],
                    ['silver', false],
                ],
            ],
            [
                'name' => 'What colour are mustard seeds or cumin seeds in the kitchen?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Kitchen Spices',
                'solution' => 'Mustard seeds and cumin seeds are generally yellowish/brownish.',
                'options' => [
                    ['Yellowish/brownish', true],
                    ['Bright pink', false],
                    ['Sky-blue', false],
                    ['Neon purple', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'Recent Travel Experience: Which short paragraph best describes a recent trip or outing, mentioning when you went, who went with you, local food, and what you saw?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Questions 43–50)',
                'solution' => 'A strong Grade 5 paragraph includes when you went, who came along, local food enjoyed, and memorable sights.',
                'options' => [
                    ['Last month, I visited a lakeside hill town with my parents and cousin. We saw green hills, wooden bridges, and mist over the lake. We enjoyed hot pakoras and sweet corn from a stall. Seeing a rainbow after the drizzle was my favourite moment.', true],
                    ['Trip lake bridge pakora.', false],
                    ['I never left my room and ate nothing for a year.', false],
                    ['Bridges are made of paper and chocolate.', false],
                ],
            ],
            [
                'name' => 'Seeing a Rainbow: Which short paragraph best describes a real rainbow or picture of a rainbow you have seen and how it made you feel?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Seeing a Rainbow',
                'solution' => 'It uses 3–4 clear sentences describing the rainbow’s colours and the joyful feeling it created.',
                'options' => [
                    ['One evening after a cool shower, I saw a bright rainbow arching above our terrace. Its seven bands of violet, indigo, blue, green, yellow, orange, and red glowed against the clouds. Looking at it made me feel peaceful and excited.', true],
                    ['Rainbow terrace cloud seven.', false],
                    ['Rainbows are ugly black stripes under the floor.', false],
                    ['Yesterday I sharpened my red pencil.', false],
                ],
            ],
            [
                'name' => 'Crossing Waterways: Which two-sentence response best writes about bridges, boats, or ferries used to cross rivers?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Crossing Waterways',
                'solution' => 'It clearly explains how bridges, boats, and ferries help people cross rivers safely.',
                'options' => [
                    ['Sturdy bridges help cars, buses, and walkers cross wide rivers safely every day. In places without bridges, people ride wooden boats or larger ferries from one bank to the other.', true],
                    ['People swim across oceans carrying bicycles.', false],
                    ['Bridge boat ferry bank.', false],
                    ['Waterways are dry roads for trains.', false],
                ],
            ],
            [
                'name' => 'Using "bat" as Noun and Verb: Which pair of sentences uses "bat" once as a noun and once as a verb?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Dual-Use Words',
                'solution' => 'In "He bought a new wooden bat.", "bat" is a Noun; in "Meera will bat first...", "bat" is a Verb.',
                'options' => [
                    ['Noun: He bought a new wooden cricket bat. Verb: Meera will bat first in today’s friendly match.', true],
                    ['Noun: Bat the ball hard. Verb: Bat carefully.', false],
                    ['Noun: Wooden cricket match. Verb: Meera today.', false],
                    ['Noun: The bat ran away. Verb: A bat is wood.', false],
                ],
            ],
            [
                'name' => 'Using "cry" as Noun and Verb: Which pair of sentences uses "cry" once as a noun and once as a verb?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Dual-Use Words',
                'solution' => 'In "We heard a sudden cry...", "cry" is a Noun; in "Do not cry...", "cry" is a Verb.',
                'options' => [
                    ['Noun: We heard a sudden cry from the bird’s nest. Verb: Do not cry if you drop your ice cream.', true],
                    ['Noun: Cry loudly now. Verb: Please cry softly.', false],
                    ['Noun: Bird nest cream. Verb: Sudden drop.', false],
                    ['Noun: The cry jumped up. Verb: Cry is a sound.', false],
                ],
            ],
            [
                'name' => 'A Colourful Flowerpot Character: Which three-sentence response best describes a flowerpot friend you coloured and its cheerful look?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: A Colourful Flowerpot Character',
                'solution' => 'It uses three clear sentences describing the painted colours, friendly expression, and cheerful look.',
                'options' => [
                    ['I coloured my flowerpot friend in bright orange, green, and sky-blue bands. I painted big round eyes and a happy grin on the front so it looks cheerful. With leafy basil growing on top, it looks like a smiling garden buddy.', true],
                    ['Flowerpot orange green basil.', false],
                    ['Painting flowerpots makes them turn into bricks.', false],
                    ['Nobody ever smiles at plants or gardens.', false],
                ],
            ],
            [
                'name' => 'Kitchen Ingredients & Mother Tongue Names: Which response names two kitchen items (such as garlic, ginger/cinnamon, pepper, or fennel) and describes their colour and taste/use?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Kitchen Ingredients',
                'solution' => 'It accurately names two kitchen ingredients, their colours, and their taste or culinary use.',
                'options' => [
                    ['1. Ginger (adrak) is light brown outside and pale yellow inside, adding a warm spicy taste to tea and curries. 2. Black pepper (kali mirch) consists of tiny dark berries that add sharp heat to soups.', true],
                    ['1. Ginger is bright purple and tastes like ice cream. 2. Pepper is sky-blue.', false],
                    ['Ginger pepper brown yellow.', false],
                    ['Kitchen ingredients have no taste or colour.', false],
                ],
            ],
            [
                'name' => 'Nature vs. Human Creations: Which short paragraph best shares what you like about both natural scenery and human-made structures?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Nature vs. Human Creations',
                'solution' => 'It appreciates both natural beauty (rivers, clouds, rainbows) and human skill (bridges, boats, ships).',
                'options' => [
                    ['I love natural scenery like flowing rivers, glowing rainbows, and soft clouds because they bring peace and beauty. I also admire human-made structures like strong bridges and graceful ships that show cleverness and hard work.', true],
                    ['Rivers and bridges are both grown from mango seeds.', false],
                    ['Scenery bridge ship cloud.', false],
                    ['I dislike both nature and every building on Earth.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'The Rainbow, Assessment-1',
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
