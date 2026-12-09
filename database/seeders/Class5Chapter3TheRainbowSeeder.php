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

class Class5Chapter3TheRainbowSeeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("The Rainbow, Assessment") under CBSE/NCERT -> Class 5 -> English -> Chapter 3: The Rainbow.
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
            .'After a brief summer shower passed over the valley, sunlight broke through drifting clouds and painted a bright arc across the sky. '
            .'Down below, small wooden boats floated gently along the winding river while large ships moved steadily across the open sea. '
            ."Looking up from the orchard, Lila felt the sky's colourful arch looked even lovelier than the stone bridges spanning the water.";

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'At the school science corner, Rohan spun a round disc painted with seven bright bands of colour. '
            .'When he spun the disc quickly, the separate bands seemed to blend into a pale, whitish glow before his eyes. '
            .'His teacher explained how sunlight passing through rain droplets can split into seven colours just like that.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'What appeared in the sky after a brief summer shower passed over the valley?',
                'description' => $passage1,
                'solution' => 'Sunlight broke through drifting clouds and painted a bright arc (a rainbow) across the sky.',
                'options' => [
                    ['A bright colourful arc (a rainbow)', true],
                    ['A dark snowstorm', false],
                    ['A flock of grey bats', false],
                    ['A wooden bridge', false],
                ],
            ],
            [
                'name' => 'Where did small wooden boats float gently?',
                'description' => $passage1,
                'solution' => 'Small wooden boats floated gently along the winding river.',
                'options' => [
                    ['Along the winding river', true],
                    ['Across the open sea', false],
                    ['High among the clouds', false],
                    ['Inside the orchard', false],
                ],
            ],
            [
                'name' => 'Where did large ships move steadily?',
                'description' => $passage1,
                'solution' => 'Large ships moved steadily across the open sea.',
                'options' => [
                    ['Across the open sea', true],
                    ['Along the narrow garden path', false],
                    ['Under the stone bridges', false],
                    ['Over the valley treetops', false],
                ],
            ],
            [
                'name' => "How did Lila feel about the sky's colourful arch compared with stone bridges?",
                'description' => $passage1,
                'solution' => "Lila felt the sky's colourful arch looked even lovelier than the stone bridges.",
                'options' => [
                    ['She felt it looked even lovelier than the stone bridges', true],
                    ['She felt it looked smaller and duller than the stone bridges', false],
                    ['She felt it was made of heavy iron', false],
                    ['She did not notice the sky at all', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Sunlight broke through drifting _______ and painted a bright arc across the sky.',
                'description' => $passage1,
                'solution' => 'The passage states: "sunlight broke through drifting clouds and painted a bright arc across the sky."',
                'options' => [
                    ['clouds', true],
                    ['boats', false],
                    ['bridges', false],
                    ['trees', false],
                ],
            ],
            [
                'name' => 'True or False: Large ships sailed along the narrow river while small boats stayed in the ocean.',
                'description' => $passage1,
                'solution' => 'False. Small wooden boats floated along the winding river while large ships moved across the open sea.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'What did Rohan spin at the school science corner?',
                'description' => $passage2,
                'solution' => 'Rohan spun a round disc painted with seven bright bands of colour.',
                'options' => [
                    ['A round disc painted with seven bright bands of colour', true],
                    ['A wooden spinning top made of clay', false],
                    ['A large blue umbrella', false],
                    ['A paper kite with long tails', false],
                ],
            ],
            [
                'name' => 'What happened to the colours when he spun the disc quickly?',
                'description' => $passage2,
                'solution' => 'The separate bands seemed to blend into a pale, whitish glow before his eyes.',
                'options' => [
                    ['They seemed to blend into a pale, whitish glow', true],
                    ['They turned completely pitch black', false],
                    ['They washed off onto the table', false],
                    ['They disappeared into thin air forever', false],
                ],
            ],
            [
                'name' => 'How does sunlight split into seven colours in nature according to the teacher?',
                'description' => $passage2,
                'solution' => 'Sunlight splits into seven colours when passing through rain droplets.',
                'options' => [
                    ['By passing through rain droplets', true],
                    ['By bouncing off wooden desks', false],
                    ['By freezing inside ice cubes', false],
                    ['By hiding behind tall hills', false],
                ],
            ],
            [
                'name' => 'Where did Rohan do this activity?',
                'description' => $passage2,
                'solution' => 'Rohan did this activity at the school science corner.',
                'options' => [
                    ['At the school science corner', true],
                    ['Beside a riverside bridge', false],
                    ['Inside his home kitchen', false],
                    ['On a train platform', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: Why did the spinning disc appear nearly white when spun fast?',
                'description' => $passage2,
                'solution' => 'Because the seven colours blended quickly before the eye.',
                'options' => [
                    ['Because the seven colours blended quickly before the eye', true],
                    ['Because Rohan washed the paint off with soap', false],
                    ['Because the disc turned into a wooden chair', false],
                    ['Because the room lights were turned off', false],
                ],
            ],
            [
                'name' => 'True or False: White light is made up of only one single colour.',
                'description' => $passage2,
                'solution' => 'False. White sunlight can split into seven colours (and seven colours blend to look whitish).',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section B — Compound Words ("Friend Words") & Anagrams (Q13-Q20)
            [
                'name' => 'Join rain + bow to make a compound word:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Compound Words ("Friend Words") & Anagrams',
                'solution' => 'Joining "rain" + "bow" forms "rainbow".',
                'options' => [
                    ['rainbow', true],
                    ['bowrain', false],
                    ['raincloud', false],
                    ['sunbow', false],
                ],
            ],
            [
                'name' => 'Join tea + cup to make a compound word:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Compound Words ("Friend Words")',
                'solution' => 'Joining "tea" + "cup" forms "teacup".',
                'options' => [
                    ['teacup', true],
                    ['cuptea', false],
                    ['teapot', false],
                    ['coffeecup', false],
                ],
            ],
            [
                'name' => 'Join note + book to make a compound word:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Compound Words ("Friend Words")',
                'solution' => 'Joining "note" + "book" forms "notebook".',
                'options' => [
                    ['notebook', true],
                    ['booknote', false],
                    ['notepad', false],
                    ['textbook', false],
                ],
            ],
            [
                'name' => 'Join ear + ring to make a compound word:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Compound Words ("Friend Words")',
                'solution' => 'Joining "ear" + "ring" forms "earring".',
                'options' => [
                    ['earring', true],
                    ['ringear', false],
                    ['earphone', false],
                    ['nosepin', false],
                ],
            ],
            [
                'name' => 'Join tooth + paste to make a compound word:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Compound Words ("Friend Words")',
                'solution' => 'Joining "tooth" + "paste" forms "toothpaste".',
                'options' => [
                    ['toothpaste', true],
                    ['pastetooth', false],
                    ['toothbrush', false],
                    ['toothpick', false],
                ],
            ],
            [
                'name' => 'Unscramble "sial" to form a word from the poem:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Anagrams',
                'solution' => 'Unscrambling the letters s-i-a-l gives "sail".',
                'options' => [
                    ['sail', true],
                    ['rail', false],
                    ['tail', false],
                    ['mail', false],
                ],
            ],
            [
                'name' => 'Unscramble "vierr" to form a word from the poem:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Anagrams',
                'solution' => 'Unscrambling the letters v-i-e-r-r gives "river".',
                'options' => [
                    ['river', true],
                    ['rider', false],
                    ['silver', false],
                    ['drive', false],
                ],
            ],
            [
                'name' => 'Unscramble "risebgd" to form a word from the poem:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Anagrams',
                'solution' => 'Unscrambling the letters r-i-s-e-b-g-d gives "bridges".',
                'options' => [
                    ['bridges', true],
                    ['brights', false],
                    ['branches', false],
                    ['breezes', false],
                ],
            ],

            // Section B — Nouns vs. Verbs (Dual-Use Words) (Q21-Q28)
            [
                'name' => 'Identify "bridge" as a Noun or Verb: We crossed an old stone bridge over the canal.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Nouns vs. Verbs (Dual-Use Words)',
                'solution' => '"bridge" names the structure we crossed, so it is a Noun.',
                'options' => [
                    ['Noun', true],
                    ['Verb', false],
                    ['Adjective', false],
                    ['Preposition', false],
                ],
            ],
            [
                'name' => 'Identify "bridge" as a Noun or Verb: Planks of wood helped bridge the narrow stream.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Nouns vs. Verbs (Dual-Use Words)',
                'solution' => '"bridge" expresses the action of spanning/connecting across the stream, so it is a Verb.',
                'options' => [
                    ['Verb', true],
                    ['Noun', false],
                    ['Pronoun', false],
                    ['Conjunction', false],
                ],
            ],
            [
                'name' => 'Identify "dance" as a Noun or Verb: The folk dance began after sunset.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Nouns vs. Verbs (Dual-Use Words)',
                'solution' => '"dance" names the performance/event, so it is a Noun.',
                'options' => [
                    ['Noun', true],
                    ['Verb', false],
                    ['Adverb', false],
                    ['Preposition', false],
                ],
            ],
            [
                'name' => 'Identify "dance" as a Noun or Verb: Children dance joyfully in the courtyard.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Nouns vs. Verbs (Dual-Use Words)',
                'solution' => '"dance" shows the action the children do, so it is a Verb.',
                'options' => [
                    ['Verb', true],
                    ['Noun', false],
                    ['Adjective', false],
                    ['Pronoun', false],
                ],
            ],
            [
                'name' => 'Identify "plant" as a Noun or Verb: We will plant a sapling near the school wall.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Nouns vs. Verbs (Dual-Use Words)',
                'solution' => '"plant" expresses the action of putting a sapling in the soil, so it is a Verb.',
                'options' => [
                    ['Verb', true],
                    ['Noun', false],
                    ['Adverb', false],
                    ['Conjunction', false],
                ],
            ],
            [
                'name' => 'Identify "plant" as a Noun or Verb: The green plant needs sunlight and water.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Nouns vs. Verbs (Dual-Use Words)',
                'solution' => '"plant" names the living thing, so it is a Noun.',
                'options' => [
                    ['Noun', true],
                    ['Verb', false],
                    ['Preposition', false],
                    ['Adverb', false],
                ],
            ],
            [
                'name' => 'Identify "cut" as a Noun or Verb: Please cut the paper along the dotted line.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Nouns vs. Verbs (Dual-Use Words)',
                'solution' => '"cut" tells the action to do with the paper, so it is a Verb.',
                'options' => [
                    ['Verb', true],
                    ['Noun', false],
                    ['Adjective', false],
                    ['Pronoun', false],
                ],
            ],
            [
                'name' => 'Identify "picture" as a Noun or Verb: She drew a bright picture of a boat.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Nouns vs. Verbs (Dual-Use Words)',
                'solution' => '"picture" names the drawing she made, so it is a Noun.',
                'options' => [
                    ['Noun', true],
                    ['Verb', false],
                    ['Adverb', false],
                    ['Preposition', false],
                ],
            ],

            // Section B — Antonyms Starting with 'S' & Rhyming Words (Q29-Q36)
            [
                'name' => "Write the opposite of \"large\" starting with 'S':",
                'description' => "SECTION B – GRAMMAR & VOCABULARY: Antonyms Starting with 'S'",
                'solution' => 'The opposite of "large" starting with S is "small".',
                'options' => [
                    ['small', true],
                    ['strong', false],
                    ['smooth', false],
                    ['straight', false],
                ],
            ],
            [
                'name' => "Write the opposite of \"weak\" starting with 'S':",
                'description' => "SECTION B – GRAMMAR & VOCABULARY: Antonyms Starting with 'S'",
                'solution' => 'The opposite of "weak" starting with S is "strong".',
                'options' => [
                    ['strong', true],
                    ['small', false],
                    ['slow', false],
                    ['shiny', false],
                ],
            ],
            [
                'name' => "Write the opposite of \"fast\" starting with 'S':",
                'description' => "SECTION B – GRAMMAR & VOCABULARY: Antonyms Starting with 'S'",
                'solution' => 'The opposite of "fast" starting with S is "slow".',
                'options' => [
                    ['slow', true],
                    ['sharp', false],
                    ['short', false],
                    ['sweet', false],
                ],
            ],
            [
                'name' => "Write the opposite of \"rough\" starting with 'S':",
                'description' => "SECTION B – GRAMMAR & VOCABULARY: Antonyms Starting with 'S'",
                'solution' => 'The opposite of "rough" starting with S is "smooth".',
                'options' => [
                    ['smooth', true],
                    ['sour', false],
                    ['strict', false],
                    ['silent', false],
                ],
            ],
            [
                'name' => "Write the opposite of \"dull\" starting with 'S':",
                'description' => "SECTION B – GRAMMAR & VOCABULARY: Antonyms Starting with 'S'",
                'solution' => 'The opposite of "dull" starting with S is "shiny" (or "sharp").',
                'options' => [
                    ['shiny', true],
                    ['slow', false],
                    ['small', false],
                    ['sleepy', false],
                ],
            ],
            [
                'name' => "Write the opposite of \"curved\" starting with 'S':",
                'description' => "SECTION B – GRAMMAR & VOCABULARY: Antonyms Starting with 'S'",
                'solution' => 'The opposite of "curved" starting with S is "straight".',
                'options' => [
                    ['straight', true],
                    ['smooth', false],
                    ['soft', false],
                    ['simple', false],
                ],
            ],
            [
                'name' => 'Choose a word that rhymes with "sky" (for example: fly, high):',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Rhyming Words',
                'solution' => '"by" ends with the same /aɪ/ sound and rhymes with "sky".',
                'options' => [
                    ['by', true],
                    ['sea', false],
                    ['sun', false],
                    ['say', false],
                ],
            ],
            [
                'name' => 'Choose a word that rhymes with "sea" (for example: tree, see):',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Rhyming Words',
                'solution' => '"free" ends with the same /iː/ sound and rhymes with "sea".',
                'options' => [
                    ['free', true],
                    ['sky', false],
                    ['sail', false],
                    ['ship', false],
                ],
            ],

            // Section B — VIBGYOR, Colour Mixing & Kitchen Spices (Q37-Q42)
            [
                'name' => 'What does "overtops" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VIBGYOR, Colour Mixing & Kitchen Spices',
                'solution' => '"overtops" means rises above or goes over the top of something.',
                'options' => [
                    ['Rises above or goes over the top of', true],
                    ['Digs deep underground', false],
                    ['Sinks below the ocean floor', false],
                    ['Hides inside a wooden box', false],
                ],
            ],
            [
                'name' => 'What does "V" stand for in VIBGYOR?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VIBGYOR',
                'solution' => 'In VIBGYOR, "V" stands for Violet.',
                'options' => [
                    ['Violet', true],
                    ['Vanilla', false],
                    ['Velvet', false],
                    ['Vermilion', false],
                ],
            ],
            [
                'name' => 'What does "G" stand for in VIBGYOR?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VIBGYOR',
                'solution' => 'In VIBGYOR, "G" stands for Green.',
                'options' => [
                    ['Green', true],
                    ['Gold', false],
                    ['Grey', false],
                    ['Glass', false],
                ],
            ],
            [
                'name' => 'What new colour do you get by mixing red and yellow?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Colour Mixing',
                'solution' => 'Mixing red and yellow makes orange.',
                'options' => [
                    ['orange', true],
                    ['brown', false],
                    ['blue', false],
                    ['green', false],
                ],
            ],
            [
                'name' => 'What new colour do you get by mixing red and white?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Colour Mixing',
                'solution' => 'Mixing red and white makes pink.',
                'options' => [
                    ['pink', true],
                    ['purple', false],
                    ['green', false],
                    ['black', false],
                ],
            ],
            [
                'name' => 'What colour are cloves or cinnamon generally in the kitchen?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Kitchen Spices',
                'solution' => 'Whole spices like cloves and cinnamon are generally brown.',
                'options' => [
                    ['brown', true],
                    ['sky-blue', false],
                    ['bright pink', false],
                    ['snow-white', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'A Journey I Took: Which short paragraph best describes a trip or journey you took—when you went, who went with you, what you saw, and what you liked?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Questions 43–50)',
                'solution' => 'A strong Grade 5 paragraph includes when you went, who accompanied you, what you saw, and what you enjoyed.',
                'options' => [
                    ['Last Sunday, I took a boat trip across the river with my parents. We saw green fields, stone bridges, and birds flying overhead. After a light shower, a bright rainbow arched across the sky. Watching the ripples sparkle was wonderful.', true],
                    ['Journey river boat Sunday.', false],
                    ['I never went anywhere and stayed asleep for ten years.', false],
                    ['Bridges are made of soft butter and clouds.', false],
                ],
            ],
            [
                'name' => 'Walking on a Rainbow: Which short paragraph best imagines where a path across a rainbow would lead you and what you would see there?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Walking on a Rainbow',
                'solution' => 'It uses 3–4 clear, imaginative sentences describing the rainbow path, destination, and colourful sights.',
                'options' => [
                    ['If I walked across a glowing rainbow path, it would lead me to a peaceful sky garden. There, I would see fluffy white clouds shaped like boats and fountains sparkling with seven bright colours. Cool raindrops would dance gently like tiny silver bells.', true],
                    ['Rainbow path cloud garden.', false],
                    ['Rainbows are flat grey roads inside dark caves.', false],
                    ['Yesterday I lost my blue eraser under the bench.', false],
                ],
            ],
            [
                'name' => 'Ways to Cross a River: Which two-sentence response best names different ways people cross rivers or water bodies?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Ways to Cross a River',
                'solution' => 'It clearly names real ways to cross rivers (bridges, boats, and ferries).',
                'options' => [
                    ['People cross rivers and streams using sturdy bridges built of stone, wood, or steel. Where there is no bridge nearby, they travel safely across the water in rowboats, motorboats, or ferries.', true],
                    ['People jump over wide oceans in one hop.', false],
                    ['Bridge boat ferry water.', false],
                    ['Rivers can only be crossed by sleeping on a chair.', false],
                ],
            ],
            [
                'name' => 'Using "cut" as Noun and Verb: Which pair of sentences uses "cut" once as a noun and once as a verb?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Dual-Use Words',
                'solution' => 'In "She had a small cut...", "cut" is a Noun; in "Please cut...", "cut" is a Verb.',
                'options' => [
                    ['Noun: She put a clean bandage on the small cut on her finger. Verb: Please cut the colourful paper into neat stars.', true],
                    ['Noun: Cut the paper fast. Verb: Cut the apple.', false],
                    ['Noun: Finger paper star. Verb: Bandage clean.', false],
                    ['Noun: The small cut ran away. Verb: The cut is blue.', false],
                ],
            ],
            [
                'name' => 'Using "plant" as Noun and Verb: Which pair of sentences uses "plant" once as a noun and once as a verb?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Dual-Use Words',
                'solution' => 'In "The marigold plant...", "plant" is a Noun; in "Let us plant...", "plant" is a Verb.',
                'options' => [
                    ['Noun: The marigold plant in our courtyard has bright yellow flowers. Verb: Let us plant two neem saplings along the fence.', true],
                    ['Noun: Plant the tree now. Verb: Plant the flowers.', false],
                    ['Noun: Marigold fence neem. Verb: Courtyard yellow.', false],
                    ['Noun: Let us plant. Verb: A green plant.', false],
                ],
            ],
            [
                'name' => 'Designing a Flowerpot Friend: Which three-sentence response best describes a colourful flowerpot character you would design and what plants grow in it?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Designing a Flowerpot Friend',
                'solution' => 'It uses three clear sentences describing the flowerpot’s colourful design and the plants growing inside.',
                'options' => [
                    ['I would paint my clay flowerpot yellow and blue with a cheerful smiling face. Around its rim, I would draw tiny rainbow stripes for a bright look. Inside it, fresh mint leaves and red marigolds would grow happily in the sunlight.', true],
                    ['Flowerpot yellow mint marigold.', false],
                    ['Rocks and broken pencils grow well inside clay pots.', false],
                    ['Nobody ever paints flowerpots or grows mint.', false],
                ],
            ],
            [
                'name' => 'Kitchen Spices & Colours: Which response names two kitchen spices/ingredients and correctly states their colour and use in food?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Kitchen Spices & Colours',
                'solution' => 'It accurately names two spices (turmeric and cumin), states their colours, and explains how they are used in cooking.',
                'options' => [
                    ['1. Turmeric is bright yellow and gives curries and dal a warm colour and earthy flavour. 2. Cumin seeds are brown and add a pleasant aroma when roasted in warm oil.', true],
                    ['1. Turmeric is bright blue and used to paint walls. 2. Cumin is pink.', false],
                    ['Turmeric cumin yellow brown.', false],
                    ['Spices are never used in Indian kitchens.', false],
                ],
            ],
            [
                'name' => 'Natural vs. Human-Made Things: Which short paragraph best compares natural wonders (like clouds and rainbows) with human-made structures (like bridges and ships)?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Natural vs. Human-Made Things',
                'solution' => 'It clearly contrasts natural wonders formed by nature with structures built by human skill.',
                'options' => [
                    ['Natural wonders like clouds, rivers, and rainbows are formed by nature without human hands. Human-made structures like boats, ships, and bridges are built with skill and tools to help people travel. Together, both make our world useful and wonderful.', true],
                    ['Clouds and ships are both built in the same factory.', false],
                    ['Natural bridge ship rainbow.', false],
                    ['Human-made bridges grow naturally on mango trees.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'The Rainbow, Assessment',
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
