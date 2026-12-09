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

class Class5Chapter9VocationSeeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("Vocation, Assessment") under CBSE/NCERT -> Class 5 -> English -> Chapter 9: Vocation.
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
                'name' => 'Chapter 9: Vocation',
                'subject_id' => $subject->id,
                'standard_id' => $standard->id,
            ],
            ['syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (Questions 1–6)\n"
            .'At ten in the morning, as Meera walks down the quiet lane to school, she passes a vendor calling out about glass bangles with no fixed route or clock to rush him. '
            .'At four in the afternoon on her way back, she spots a gardener working the soil with a spade, getting dusty and warm while tending plants freely. '
            .'Later at dusk, when her bedroom light goes out, she watches a night guard walk the dim street carrying a glowing lamp.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'In a community health and repair fair, students saw how different tools help people do careful work. '
            .'A doctor listens to heartbeats with a stethoscope, a carpenter cuts wood with a saw or drives nails with a hammer, and a cook turns hot food with tongs or grates vegetables with a grater. '
            .'Every tool matches a clear purpose.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'At what time does Meera walk down the quiet lane to school?',
                'description' => $passage1,
                'solution' => 'Meera walks down the quiet lane to school at ten in the morning.',
                'options' => [
                    ['At ten in the morning', true],
                    ['At four in the afternoon', false],
                    ['At midnight', false],
                    ['At six in the evening', false],
                ],
            ],
            [
                'name' => 'What does Meera see the gardener doing at four in the afternoon?',
                'description' => $passage1,
                'solution' => 'She spots a gardener working the soil with a spade while tending plants freely.',
                'options' => [
                    ['Working the soil with a spade and tending plants', true],
                    ['Selling glass bangles on a bicycle', false],
                    ['Walking the dim street with a lantern', false],
                    ['Painting school benches bright blue', false],
                ],
            ],
            [
                'name' => 'What tool does the gardener use in the soil?',
                'description' => $passage1,
                'solution' => 'The gardener works the soil with a spade.',
                'options' => [
                    ['A spade', true],
                    ['A stethoscope', false],
                    ['A telescope', false],
                    ['A screwdriver', false],
                ],
            ],
            [
                'name' => 'What does the night guard carry while walking the dim street?',
                'description' => $passage1,
                'solution' => 'The night guard walks the dim street carrying a glowing lamp.',
                'options' => [
                    ['A glowing lamp', true],
                    ['A tray of glass bangles', false],
                    ['A wooden spade', false],
                    ['A bright lunchbox', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: At four in the afternoon on her way back, she spots a gardener working the soil with a _______.',
                'description' => $passage1,
                'solution' => 'The passage states: "she spots a gardener working the soil with a spade".',
                'options' => [
                    ['spade', true],
                    ['hammer', false],
                    ['compass', false],
                    ['grater', false],
                ],
            ],
            [
                'name' => 'True or False: The night guard walks the dim street in the afternoon carrying a bright lunchbox.',
                'description' => $passage1,
                'solution' => 'False. He walks at dusk/night carrying a glowing lamp.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'What tool does a doctor use to listen to heartbeats?',
                'description' => $passage2,
                'solution' => 'A doctor listens to heartbeats with a stethoscope.',
                'options' => [
                    ['A stethoscope', true],
                    ['A hammer', false],
                    ['A grater', false],
                    ['A compass', false],
                ],
            ],
            [
                'name' => 'Name two tools a carpenter uses according to the passage:',
                'description' => $passage2,
                'solution' => 'A carpenter cuts wood with a saw or drives nails with a hammer.',
                'options' => [
                    ['A saw and a hammer', true],
                    ['Tongs and a grater', false],
                    ['A stethoscope and a sickle', false],
                    ['A telescope and a spade', false],
                ],
            ],
            [
                'name' => 'What tool is mentioned for grating vegetables?',
                'description' => $passage2,
                'solution' => 'A cook grates vegetables with a grater.',
                'options' => [
                    ['A grater', true],
                    ['A saw', false],
                    ['A hammer', false],
                    ['A stethoscope', false],
                ],
            ],
            [
                'name' => 'What does every tool match in the passage?',
                'description' => $passage2,
                'solution' => 'The passage states: "Every tool matches a clear purpose."',
                'options' => [
                    ['A clear purpose', true],
                    ['A bright bangle', false],
                    ['A wooden chair', false],
                    ['A rainy cloud', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: What do cooks use to turn hot food safely?',
                'description' => $passage2,
                'solution' => 'A cook turns hot food with tongs.',
                'options' => [
                    ['Tongs', true],
                    ['A telescope', false],
                    ['A bicycle pump', false],
                    ['A hammer', false],
                ],
            ],
            [
                'name' => 'True or False: A telescope is used for grating carrots in the kitchen.',
                'description' => $passage2,
                'solution' => 'False. A grater is used for grating vegetables, while a telescope is used to look at distant stars or planets.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section B — Error Spotting & Correction (Q13-Q20)
            [
                'name' => 'Fix the mistake: "I has recently read an interesting storybook."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Error Spotting & Correction',
                'solution' => 'With "I", we use "have" instead of "has" -> "I have recently read an interesting storybook."',
                'options' => [
                    ['I have recently read an interesting storybook.', true],
                    ['I has recently read an interesting storybook.', false],
                    ['I having recently read an interesting storybook.', false],
                    ['I is recently read an interesting storybook.', false],
                ],
            ],
            [
                'name' => 'Fix the mistake: "The student goes for school at ten in the morning."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Error Spotting & Correction',
                'solution' => 'We say "goes to school", not "goes for school".',
                'options' => [
                    ['The student goes to school at ten in the morning.', true],
                    ['The student goes for school at ten in the morning.', false],
                    ['The student go at school at ten in the morning.', false],
                    ['The student goes in school at ten in the morning.', false],
                ],
            ],
            [
                'name' => 'Fix the mistake: "The fox ran fast than the other animals."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Error Spotting & Correction',
                'solution' => 'When comparing with "than", use the comparative form "faster" -> "The fox ran faster than the other animals."',
                'options' => [
                    ['The fox ran faster than the other animals.', true],
                    ['The fox ran fast than the other animals.', false],
                    ['The fox ran fastest than the other animals.', false],
                    ['The fox run fast than the other animals.', false],
                ],
            ],
            [
                'name' => 'Fix the mistake: "Mita was slept when the doorbell rang."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Error Spotting & Correction',
                'solution' => 'Past continuous needs "was + -ing" -> "Mita was sleeping when the doorbell rang."',
                'options' => [
                    ['Mita was sleeping when the doorbell rang.', true],
                    ['Mita was slept when the doorbell rang.', false],
                    ['Mita were sleeping when the doorbell rang.', false],
                    ['Mita is slept when the doorbell rang.', false],
                ],
            ],
            [
                'name' => 'Fix the mistake: "The elephant walked slow toward the river."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Error Spotting & Correction',
                'solution' => 'An adverb ("slowly") is needed to describe how the elephant walked.',
                'options' => [
                    ['The elephant walked slowly toward the river.', true],
                    ['The elephant walked slow toward the river.', false],
                    ['The elephant walk slow toward the river.', false],
                    ['The elephant walking slow toward the river.', false],
                ],
            ],
            [
                'name' => 'Fix the mistake: "Rohan is tall than Kabir."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Error Spotting & Correction',
                'solution' => 'Use the comparative "taller" before "than" -> "Rohan is taller than Kabir."',
                'options' => [
                    ['Rohan is taller than Kabir.', true],
                    ['Rohan is tall than Kabir.', false],
                    ['Rohan is tallest than Kabir.', false],
                    ['Rohan are taller than Kabir.', false],
                ],
            ],
            [
                'name' => 'Fix the mistake: "My mother are cooking dinner."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Error Spotting & Correction',
                'solution' => 'Singular subject "My mother" takes "is" -> "My mother is cooking dinner."',
                'options' => [
                    ['My mother is cooking dinner.', true],
                    ['My mother are cooking dinner.', false],
                    ['My mother were cooking dinner.', false],
                    ['My mother am cooking dinner.', false],
                ],
            ],
            [
                'name' => 'Fix the mistake: "The birds is flying across the sky."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Error Spotting & Correction',
                'solution' => 'Plural subject "The birds" takes "are" -> "The birds are flying across the sky."',
                'options' => [
                    ['The birds are flying across the sky.', true],
                    ['The birds is flying across the sky.', false],
                    ['The birds was flying across the sky.', false],
                    ['The birds am flying across the sky.', false],
                ],
            ],

            // Section B — Vocabulary & Tool Identification (Q21-Q28)
            [
                'name' => 'What is a "gong"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary & Tool Identification',
                'solution' => 'A "gong" is a flat metal disc that makes a loud ringing sound when struck.',
                'options' => [
                    ['A metal disc that makes a loud sound when struck', true],
                    ['A soft pillow', false],
                    ['A wooden gardening spade', false],
                    ['A small glass bangle', false],
                ],
            ],
            [
                'name' => 'What is a "spade"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary & Tool Identification',
                'solution' => 'A "spade" is a sharp-edged tool used for digging or gardening.',
                'options' => [
                    ['A tool used for digging or gardening', true],
                    ['A pair of glasses', false],
                    ['A glowing street lantern', false],
                    ['A kitchen grater', false],
                ],
            ],
            [
                'name' => 'What is a "lane"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary',
                'solution' => 'A "lane" is a narrow path or street.',
                'options' => [
                    ['A narrow path or street', true],
                    ['A deep ocean', false],
                    ['A tall mountain peak', false],
                    ['A dark bedroom', false],
                ],
            ],
            [
                'name' => 'What is a "giant"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary',
                'solution' => 'A "giant" is an imaginary very tall, strong creature.',
                'options' => [
                    ['An imaginary very tall, strong creature', true],
                    ['A tiny ant', false],
                    ['A crystal bangle', false],
                    ['A flower pot', false],
                ],
            ],
            [
                'name' => 'What is a "lantern"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary',
                'solution' => 'A "lantern" is a portable case with glass sides holding a light or candle.',
                'options' => [
                    ['A portable case holding a light or candle', true],
                    ['A wooden chair', false],
                    ['A carpenter’s hammer', false],
                    ['A curved sickle', false],
                ],
            ],
            [
                'name' => 'Which tool is used to look at distant stars or planets?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Tool Identification',
                'solution' => 'A "telescope" is used to look at distant stars or planets.',
                'options' => [
                    ['telescope', true],
                    ['grater', false],
                    ['tongs', false],
                    ['spade', false],
                ],
            ],
            [
                'name' => 'Which tool is used to turn screws?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Tool Identification',
                'solution' => 'A "screwdriver" is used to turn screws.',
                'options' => [
                    ['screwdriver', true],
                    ['camera', false],
                    ['stethoscope', false],
                    ['grater', false],
                ],
            ],
            [
                'name' => 'Which curved blade tool is used by farmers for harvesting crops?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Tool Identification',
                'solution' => 'A "sickle" is a curved blade tool used by farmers for harvesting crops.',
                'options' => [
                    ['sickle', true],
                    ['mouse', false],
                    ['compass', false],
                    ['tongs', false],
                ],
            ],

            // Section B — -tion Words, Vocations & Inspiring Figures (Q29-Q36)
            [
                'name' => 'Complete the -tion word from the poem/chapter: voca_______',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: -tion Words',
                'solution' => 'Adding "-tion" to "voca-" forms "vocation".',
                'options' => [
                    ['vocation', true],
                    ['vocasion', false],
                    ['vocament', false],
                    ['vocable', false],
                ],
            ],
            [
                'name' => 'Complete the -tion word: atten_______',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: -tion Words',
                'solution' => 'Adding "-tion" to "atten-" forms "attention".',
                'options' => [
                    ['attention', true],
                    ['attension', false],
                    ['attendment', false],
                    ['attenness', false],
                ],
            ],
            [
                'name' => 'Complete the -tion word: na_______',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: -tion Words',
                'solution' => 'Adding "-tion" to "na-" forms "nation".',
                'options' => [
                    ['nation', true],
                    ['nasian', false],
                    ['nament', false],
                    ['nable', false],
                ],
            ],
            [
                'name' => 'Complete the -tion word: ra_______',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: -tion Words',
                'solution' => 'Adding "-tion" to "ra-" forms "ration".',
                'options' => [
                    ['ration', true],
                    ['rasion', false],
                    ['rament', false],
                    ['raless', false],
                ],
            ],
            [
                'name' => 'Which vocation is A.P.J. Abdul Kalam famously associated with?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Inspiring Figures & Vocations',
                'solution' => 'Dr. A.P.J. Abdul Kalam is famously associated with being a scientist and aerospace engineer.',
                'options' => [
                    ['Scientist and aerospace engineer', true],
                    ['Chef', false],
                    ['Florist', false],
                    ['Tailor', false],
                ],
            ],
            [
                'name' => 'Which vocation is Salim Ali famously associated with?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Inspiring Figures & Vocations',
                'solution' => 'Salim Ali is famous as an ornithologist (bird watcher/scientist).',
                'options' => [
                    ['Ornithologist (bird watcher/scientist)', true],
                    ['Tailor', false],
                    ['Pilot', false],
                    ['Carpenter', false],
                ],
            ],
            [
                'name' => 'Which vocation is M.S. Subbulakshmi famously associated with?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Inspiring Figures & Vocations',
                'solution' => 'M.S. Subbulakshmi is famous as a classical musician (Carnatic singer).',
                'options' => [
                    ['Classical musician (Carnatic singer)', true],
                    ['Pilot', false],
                    ['Mason', false],
                    ['Beekeeper', false],
                ],
            ],
            [
                'name' => 'Which vocation is M. Visvesvaraya famously associated with?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Inspiring Figures & Vocations',
                'solution' => 'Sir M. Visvesvaraya is famous as a civil engineer.',
                'options' => [
                    ['Civil engineer', true],
                    ['Florist', false],
                    ['Baker', false],
                    ['Watchman', false],
                ],
            ],

            // Section B — More Grammar Fixes & Vocation Checks (Q37-Q42)
            [
                'name' => 'Fix the mistake: "He go to school every day."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: More Grammar Fixes & Vocation Checks',
                'solution' => 'With singular subject "He" in simple present tense, use "goes" -> "He goes to school every day."',
                'options' => [
                    ['He goes to school every day.', true],
                    ['He go to school every day.', false],
                    ['He going to school every day.', false],
                    ['He are go to school every day.', false],
                ],
            ],
            [
                'name' => 'Fix the mistake: "Ananya ran faster of all the runners."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Error Spotting & Correction',
                'solution' => 'When comparing among "all the runners", use the superlative "the fastest" -> "Ananya ran the fastest of all the runners."',
                'options' => [
                    ['Ananya ran the fastest of all the runners.', true],
                    ['Ananya ran faster of all the runners.', false],
                    ['Ananya ran fast of all the runners.', false],
                    ['Ananya run fastest of all the runners.', false],
                ],
            ],
            [
                'name' => 'What does "vocation" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary',
                'solution' => '"vocation" means a person\'s work, calling, or occupation.',
                'options' => [
                    ["A person's work, calling, or occupation", true],
                    ['A winter coat', false],
                    ['A crystal bangle', false],
                    ['A night lantern', false],
                ],
            ],
            [
                'name' => 'Which tool is used to draw circles or measure arcs?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Tool Identification',
                'solution' => 'A "compass" is used to draw circles or measure arcs.',
                'options' => [
                    ['compass', true],
                    ['tongs', false],
                    ['grater', false],
                    ['sickle', false],
                ],
            ],
            [
                'name' => 'Which vocation is shown when someone cares for bees and honey?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocations',
                'solution' => 'A "beekeeper" cares for bees and collects honey.',
                'options' => [
                    ['beekeeper', true],
                    ['mason', false],
                    ['mechanic', false],
                    ['pilot', false],
                ],
            ],
            [
                'name' => 'Which vocation is shown when someone arranges flowers?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocations',
                'solution' => 'A "florist" arranges and sells flowers.',
                'options' => [
                    ['florist', true],
                    ['mechanic', false],
                    ['mason', false],
                    ['carpenter', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'The Hard Part of Each Job: Which four-sentence response explains what might be tiring or challenging about being a hawker, gardener, or watchman?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Questions 43–50)',
                'solution' => 'It thoughtfully shows the real challenges (hot sun, heavy loads, staying awake at night) behind those jobs.',
                'options' => [
                    ['Every job has its own challenges. A hawker walks for hours in the hot sun carrying heavy bangles. A gardener gets tired digging hard soil in heat and rain. A watchman must stay awake all night while others sleep.', true],
                    ['Hawker gardener watchman sun.', false],
                    ['None of those jobs require any effort or hard work.', false],
                    ['Watchmen sleep all night on soft sofas.', false],
                ],
            ],
            [
                'name' => 'Three Family Vocations: Which short paragraph describes the work or vocations of three family members?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Three Family Vocations',
                'solution' => 'It clearly names three family members and describes each one’s helpful vocation.',
                'options' => [
                    ['My mother works as a schoolteacher and helps young learners read and write. My father is a civil engineer who designs safe bridges and roads. My aunt runs a small bakery, waking early to bake fresh bread for our neighbourhood.', true],
                    ['Teacher engineer bakery aunt.', false],
                    ['Nobody in any family ever works or has a vocation.', false],
                    ['Yesterday I bought a new yellow eraser.', false],
                ],
            ],
            [
                'name' => 'Doing Many Things at Once: Which three-sentence response writes about a time you wanted to do many things at once, what got in the way, and how you felt?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Doing Many Things at Once',
                'solution' => 'It uses three clear sentences covering the desire to do multiple tasks, the obstacle, and the honest feeling.',
                'options' => [
                    ['Last Sunday, I tried to paint, skate, and bake all in one afternoon. Halfway through, I ran short of time and spilled my paint, feeling hurried and upset. Doing one task at a time helped me finish calmly.', true],
                    ['Poster skating biscuit paint.', false],
                    ['Doing ten things at once never causes any trouble.', false],
                    ['I stayed asleep for three whole days.', false],
                ],
            ],
            [
                'name' => 'Janaki Ammal & Inspiring Work: Which two-sentence response writes accurately about Janaki Ammal or another inspiring figure who worked with dedication?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Inspiring Work',
                'solution' => 'It accurately identifies Janaki Ammal as a pioneering Indian botanist (plant scientist) who worked with dedication.',
                'options' => [
                    ['Dr. Janaki Ammal was a pioneering Indian botanist who studied plants and helped improve crops like sugarcane. Her lifelong dedication to science and nature inspires students everywhere to stay curious.', true],
                    ['Janaki Ammal was an astronaut who walked on Jupiter.', false],
                    ['Botanist sugarcane nature science.', false],
                    ['Scientists never study plants or flowers.', false],
                ],
            ],
            [
                'name' => 'Job Mix-Up!: Which two-sentence response tells a funny job mix-up (like a cobbler wearing a helmet or a firefighter teaching)?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Job Mix-Up!',
                'solution' => 'It creates a humorous, playful two-sentence mix-up pairing a worker with unexpected tools or duties.',
                'options' => [
                    ['One morning, our friendly cobbler arrived wearing a giant firefighter helmet and holding a cooking ladle instead of a shoe hammer! Everyone burst out laughing when he tried to polish sandals with a paintbrush.', true],
                    ['Cobbler shoe hammer sandal.', false],
                    ['All cobblers always wear firefighter helmets every day.', false],
                    ['Nothing funny ever happens in stories.', false],
                ],
            ],
            [
                'name' => 'Things I Notice on My Way: Which three-sentence response describes people, sounds, or sights you observe going to school and coming back home?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Things I Notice on My Way',
                'solution' => 'It uses three clear sentences describing lively people, sounds, and sights on the way to and from school.',
                'options' => [
                    ['On my morning walk to school, I hear bicycle bells and birds chirping in neem trees. Along the lane, a florist ties bright marigold garlands near her shop. Walking home, I watch children laughing and crossing carefully.', true],
                    ['Bicycle bell tree marigold.', false],
                    ['Nothing moves or makes sounds along any street.', false],
                    ['I close my eyes during the entire walk.', false],
                ],
            ],
            [
                'name' => 'My Chosen Vocation: Which three-sentence response names a vocation and clearly explains why you would enjoy it?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: My Chosen Vocation',
                'solution' => 'It names a vocation (e.g., wildlife photographer / pilot / teacher) and gives clear, thoughtful reasons.',
                'options' => [
                    ['When I grow up, I would love to become a wildlife photographer. I enjoy observing birds, trees, and animals patiently in nature. Sharing clear photographs would help others care for forests and protect wildlife.', true],
                    ['Photographer bird tree forest.', false],
                    ['I want a vocation that helps nobody at all.', false],
                    ['Photographers never use cameras.', false],
                ],
            ],
            [
                'name' => 'Why Every Work Matters: Which two-sentence response shares why every kind of honest work deserves respect?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Why Every Work Matters',
                'solution' => 'It explains how every honest job contributes to a healthy, smooth-running community and deserves respect.',
                'options' => [
                    ['Every kind of honest work—from sweeping streets and mending shoes to teaching or healing—keeps our community clean, safe, and running smoothly. Respecting all workers shows gratitude for their hard work and skill.', true],
                    ['Only one job in the world deserves any respect.', false],
                    ['Street shoe teach heal.', false],
                    ['Workers do not help communities at all.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Vocation, Assessment',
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
