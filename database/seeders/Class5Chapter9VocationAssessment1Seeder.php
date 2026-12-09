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

class Class5Chapter9VocationAssessment1Seeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("Vocation, Assessment-1") under CBSE/NCERT -> Class 5 -> English -> Chapter 9: Vocation.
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
            .'In the morning on the way to class, Arjun sees a bangle seller walking along the lane at his own pace, calling out with no rush or timetable. '
            .'Coming home in the late afternoon, he watches a gardener dig neatly with a spade, getting dusty under the sun without anyone scolding him. '
            .'At night, when bedtime nears, he sees a watchman patrolling the quiet lane with a lamp.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'At an exhibition of everyday tools, children learned how workers use instruments with care. '
            .'A photographer captures moments with a camera, a computer user moves a cursor with a mouse, and a builder or woodworker uses a hammer or saw. '
            .'Understanding tools helps people stay safe and do neat work.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'Who does Arjun see walking along the lane in the morning?',
                'description' => $passage1,
                'solution' => 'In the morning on the way to class, Arjun sees a bangle seller walking along the lane.',
                'options' => [
                    ['A bangle seller', true],
                    ['A night watchman', false],
                    ['A school bus driver', false],
                    ['A photographer', false],
                ],
            ],
            [
                'name' => 'What does the gardener do in the late afternoon?',
                'description' => $passage1,
                'solution' => 'He digs neatly with a spade in the late afternoon.',
                'options' => [
                    ['He digs neatly with a spade', true],
                    ['He sells crystal bangles', false],
                    ['He patrols the street with a lamp', false],
                    ['He sleeps on a wooden bench', false],
                ],
            ],
            [
                'name' => 'Why is the gardener unbothered when he gets dusty under the sun?',
                'description' => $passage1,
                'solution' => 'He works freely without anyone scolding him.',
                'options' => [
                    ['Because nobody scolds him for getting dusty', true],
                    ['Because he wears an astronaut suit', false],
                    ['Because he works inside an air-conditioned room', false],
                    ['Because it is snowing in the garden', false],
                ],
            ],
            [
                'name' => 'When does Arjun see the watchman patrolling the lane?',
                'description' => $passage1,
                'solution' => 'Arjun sees the watchman at night, when bedtime nears.',
                'options' => [
                    ['At night, when bedtime nears', true],
                    ['At ten in the morning', false],
                    ['At noon during lunch', false],
                    ['Early in the afternoon', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: At night, when bedtime nears, he sees a watchman patrolling the quiet lane with a _______.',
                'description' => $passage1,
                'solution' => 'The passage states: "he sees a watchman patrolling the quiet lane with a lamp."',
                'options' => [
                    ['lamp', true],
                    ['spade', false],
                    ['camera', false],
                    ['gong', false],
                ],
            ],
            [
                'name' => 'True or False: The bangle seller in the morning has to rush home every ten minutes.',
                'description' => $passage1,
                'solution' => 'False. He walks at his own pace with no rush or timetable.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'What instrument does a photographer use to capture moments?',
                'description' => $passage2,
                'solution' => 'A photographer captures moments with a camera.',
                'options' => [
                    ['A camera', true],
                    ['A hammer', false],
                    ['A spade', false],
                    ['A sickle', false],
                ],
            ],
            [
                'name' => 'What device is mentioned for moving a cursor?',
                'description' => $passage2,
                'solution' => 'A computer user moves a cursor with a mouse.',
                'options' => [
                    ['A mouse', true],
                    ['A compass', false],
                    ['A grater', false],
                    ['A saw', false],
                ],
            ],
            [
                'name' => 'Name two tools mentioned for building or wood-cutting work:',
                'description' => $passage2,
                'solution' => 'A builder or woodworker uses a hammer or saw.',
                'options' => [
                    ['A hammer and a saw', true],
                    ['A camera and a mouse', false],
                    ['Tongs and a grater', false],
                    ['A stethoscope and a gong', false],
                ],
            ],
            [
                'name' => 'How does understanding tools help people?',
                'description' => $passage2,
                'solution' => 'Understanding tools helps people stay safe and do neat work.',
                'options' => [
                    ['It helps them stay safe and do neat work', true],
                    ['It makes them forget their schoolwork', false],
                    ['It stops them from working together', false],
                    ['It breaks every machine in town', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: Why do people use the right tool for each job?',
                'description' => $passage2,
                'solution' => 'Using the right tool helps people work safely and neatly.',
                'options' => [
                    ['To work safely and neatly', true],
                    ['To make simple tasks impossible', false],
                    ['To hide inside a shoebox', false],
                    ['To break wooden furniture', false],
                ],
            ],
            [
                'name' => 'True or False: A mouse in the passage is an everyday computer pointing device.',
                'description' => $passage2,
                'solution' => 'True. The passage says a computer user moves a cursor with a mouse.',
                'options' => [
                    ['True', true],
                    ['False', false],
                ],
            ],

            // Section B — Error Spotting & Correction (Q13-Q20)
            [
                'name' => 'Fix the mistake: "She has finish her project today."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Error Spotting & Correction',
                'solution' => 'After "has", use the past participle "finished" -> "She has finished her project today."',
                'options' => [
                    ['She has finished her project today.', true],
                    ['She has finish her project today.', false],
                    ['She have finished her project today.', false],
                    ['She is finish her project today.', false],
                ],
            ],
            [
                'name' => 'Fix the mistake: "The boys walks to the park every evening."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Error Spotting & Correction',
                'solution' => 'Plural subject "The boys" takes "walk" -> "The boys walk to the park every evening."',
                'options' => [
                    ['The boys walk to the park every evening.', true],
                    ['The boys walks to the park every evening.', false],
                    ['The boys walking to the park every evening.', false],
                    ['The boys is walk to the park every evening.', false],
                ],
            ],
            [
                'name' => 'Fix the mistake: "A cheetah runs fast than a deer."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Error Spotting & Correction',
                'solution' => 'Use comparative "faster" before "than" -> "A cheetah runs faster than a deer."',
                'options' => [
                    ['A cheetah runs faster than a deer.', true],
                    ['A cheetah runs fast than a deer.', false],
                    ['A cheetah runs fastest than a deer.', false],
                    ['A cheetah run faster than a deer.', false],
                ],
            ],
            [
                'name' => 'Fix the mistake: "Tariq was read when the bell rang."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Error Spotting & Correction',
                'solution' => 'Past continuous needs "was + -ing" -> "Tariq was reading when the bell rang."',
                'options' => [
                    ['Tariq was reading when the bell rang.', true],
                    ['Tariq was read when the bell rang.', false],
                    ['Tariq were reading when the bell rang.', false],
                    ['Tariq is read when the bell rang.', false],
                ],
            ],
            [
                'name' => 'Fix the mistake: "The tortoise moved quick along the shore."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Error Spotting & Correction',
                'solution' => 'Use the adverb "quickly" (or "slowly") to describe how it moved -> "The tortoise moved quickly along the shore."',
                'options' => [
                    ['The tortoise moved quickly along the shore.', true],
                    ['The tortoise moved quick along the shore.', false],
                    ['The tortoise move quick along the shore.', false],
                    ['The tortoise moving quick along the shore.', false],
                ],
            ],
            [
                'name' => 'Fix the mistake: "Neha is smart than her cousin."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Error Spotting & Correction',
                'solution' => 'Use comparative "smarter" before "than" -> "Neha is smarter than her cousin."',
                'options' => [
                    ['Neha is smarter than her cousin.', true],
                    ['Neha is smart than her cousin.', false],
                    ['Neha is smartest than her cousin.', false],
                    ['Neha are smarter than her cousin.', false],
                ],
            ],
            [
                'name' => 'Fix the mistake: "The puppies is playing in the yard."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Error Spotting & Correction',
                'solution' => 'Plural subject "The puppies" takes "are" -> "The puppies are playing in the yard."',
                'options' => [
                    ['The puppies are playing in the yard.', true],
                    ['The puppies is playing in the yard.', false],
                    ['The puppies was playing in the yard.', false],
                    ['The puppies am playing in the yard.', false],
                ],
            ],
            [
                'name' => 'Fix the mistake: "My father are planting a tree."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Error Spotting & Correction',
                'solution' => 'Singular subject "My father" takes "is" -> "My father is planting a tree."',
                'options' => [
                    ['My father is planting a tree.', true],
                    ['My father are planting a tree.', false],
                    ['My father were planting a tree.', false],
                    ['My father am planting a tree.', false],
                ],
            ],

            // Section B — Vocabulary & Tool Identification (Q21-Q28)
            [
                'name' => 'Match "gong" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary & Tool Identification',
                'solution' => 'A "gong" is a metal disc rung to make a loud sound.',
                'options' => [
                    ['A metal disc rung for a sound', true],
                    ['A pair of shoes', false],
                    ['A wooden lantern', false],
                    ['A soft pillow', false],
                ],
            ],
            [
                'name' => 'Match "spade" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary & Tool Identification',
                'solution' => 'A "spade" is a digging tool used in gardening and farming.',
                'options' => [
                    ['A digging tool', true],
                    ['A tall building', false],
                    ['A camera lens', false],
                    ['A kitchen spoon', false],
                ],
            ],
            [
                'name' => 'Match "lane" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary',
                'solution' => 'A "lane" is a narrow road or passage.',
                'options' => [
                    ['A narrow road or passage', true],
                    ['A big ship', false],
                    ['A wide ocean', false],
                    ['A tall mountain', false],
                ],
            ],
            [
                'name' => 'Match "giant" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary',
                'solution' => 'A "giant" is a huge, powerful figure in stories.',
                'options' => [
                    ['A huge, powerful figure in stories', true],
                    ['A tiny seed', false],
                    ['A glass bangle', false],
                    ['A small mouse', false],
                ],
            ],
            [
                'name' => 'Match "lantern" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary',
                'solution' => 'A "lantern" is a lamp with a protective case that can be carried.',
                'options' => [
                    ['A lamp with a protective case', true],
                    ['A school bag', false],
                    ['A metal gong', false],
                    ['A wooden saw', false],
                ],
            ],
            [
                'name' => 'Which item helps a doctor listen to sounds inside the body?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Tool Identification',
                'solution' => 'A "stethoscope" helps a doctor listen to heartbeats and breathing sounds.',
                'options' => [
                    ['stethoscope', true],
                    ['camera', false],
                    ['hammer', false],
                    ['spade', false],
                ],
            ],
            [
                'name' => 'Which kitchen item helps grate cheese or vegetables?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Tool Identification',
                'solution' => 'A "grater" helps grate cheese or vegetables into fine pieces.',
                'options' => [
                    ['grater', true],
                    ['compass', false],
                    ['screwdriver', false],
                    ['telescope', false],
                ],
            ],
            [
                'name' => 'Which tool helps hold hot items or food safely?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Tool Identification',
                'solution' => '"tongs" help grip and hold hot food or items safely.',
                'options' => [
                    ['tongs', true],
                    ['saw', false],
                    ['hammer', false],
                    ['mouse', false],
                ],
            ],

            // Section B — -tion Words, Vocations & Inspiring Figures (Q29-Q36)
            [
                'name' => 'Complete the -tion word: men_______',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: -tion / -ion Words',
                'solution' => 'Adding "-tion" to "men-" forms "mention".',
                'options' => [
                    ['mention', true],
                    ['mension', false],
                    ['menment', false],
                    ['menless', false],
                ],
            ],
            [
                'name' => 'Complete the -tion word: ten_______',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: -tion / -sion Words',
                'solution' => 'Adding "-sion" to "ten-" forms "tension" (matching the "-shun" ending sound).',
                'options' => [
                    ['tension', true],
                    ['tenment', false],
                    ['tenless', false],
                    ['tenable', false],
                ],
            ],
            [
                'name' => 'Complete the -ion word: fash_______',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: -tion / -ion Words',
                'solution' => 'Adding "-ion" to "fash-" forms "fashion".',
                'options' => [
                    ['fashion', true],
                    ['fashment', false],
                    ['fashless', false],
                    ['fashness', false],
                ],
            ],
            [
                'name' => 'Complete the -ion word: cush_______',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: -tion / -ion Words',
                'solution' => 'Adding "-ion" to "cush-" forms "cushion".',
                'options' => [
                    ['cushion', true],
                    ['cushment', false],
                    ['cushless', false],
                    ['cushness', false],
                ],
            ],
            [
                'name' => 'Who among these is a famous scientist and former President of India?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Inspiring Figures & Vocations',
                'solution' => 'Dr. A.P.J. Abdul Kalam was a famous aerospace scientist and former President of India.',
                'options' => [
                    ['A.P.J. Abdul Kalam', true],
                    ['A watchman', false],
                    ['A bangle seller', false],
                    ['A florist', false],
                ],
            ],
            [
                'name' => 'Who among these is a famous Indian bird conservationist ("Birdman of India")?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Inspiring Figures & Vocations',
                'solution' => 'Dr. Salim Ali is famous as the "Birdman of India".',
                'options' => [
                    ['Salim Ali', true],
                    ['A carpenter', false],
                    ['A baker', false],
                    ['A pilot', false],
                ],
            ],
            [
                'name' => 'Who among these is a renowned Indian classical singer?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Inspiring Figures & Vocations',
                'solution' => 'M.S. Subbulakshmi was a renowned Indian classical (Carnatic) singer.',
                'options' => [
                    ['M.S. Subbulakshmi', true],
                    ['A gardener', false],
                    ['A mechanic', false],
                    ['A cobbler', false],
                ],
            ],
            [
                'name' => 'Who among these is a celebrated Indian engineer?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Inspiring Figures & Vocations',
                'solution' => 'Sir M. Visvesvaraya was a celebrated Indian civil engineer.',
                'options' => [
                    ['M. Visvesvaraya', true],
                    ['A hawker', false],
                    ['A tailor', false],
                    ['A beekeeper', false],
                ],
            ],

            // Section B — More Grammar Fixes & Vocation Checks (Q37-Q42)
            [
                'name' => 'Fix the mistake: "They goes to the library on Mondays."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: More Grammar Fixes & Vocation Checks',
                'solution' => 'Plural subject "They" takes "go" -> "They go to the library on Mondays."',
                'options' => [
                    ['They go to the library on Mondays.', true],
                    ['They goes to the library on Mondays.', false],
                    ['They going to the library on Mondays.', false],
                    ['They is go to the library on Mondays.', false],
                ],
            ],
            [
                'name' => 'Fix the mistake: "Meera jumped higher of all the children."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Error Spotting & Correction',
                'solution' => 'When comparing among "all the children", use the superlative "the highest" -> "Meera jumped the highest of all the children."',
                'options' => [
                    ['Meera jumped the highest of all the children.', true],
                    ['Meera jumped higher of all the children.', false],
                    ['Meera jumped high of all the children.', false],
                    ['Meera jump highest of all the children.', false],
                ],
            ],
            [
                'name' => 'Choose the meaning of "vocation":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary',
                'solution' => '"vocation" means a trade, profession, or calling.',
                'options' => [
                    ['A trade, profession, or calling', true],
                    ['An empty glass', false],
                    ['A loud bell', false],
                    ['A street lamp', false],
                ],
            ],
            [
                'name' => 'Which item is used to take photographs?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Tool Identification',
                'solution' => 'A "camera" is used to take photographs.',
                'options' => [
                    ['camera', true],
                    ['sickle', false],
                    ['grater', false],
                    ['tongs', false],
                ],
            ],
            [
                'name' => 'Which person flies an aircraft?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocations',
                'solution' => 'A "pilot" flies an aircraft.',
                'options' => [
                    ['pilot', true],
                    ['florist', false],
                    ['gardener', false],
                    ['cobbler', false],
                ],
            ],
            [
                'name' => 'Which person prepares meals in a kitchen?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocations',
                'solution' => 'A "chef" prepares meals in a kitchen.',
                'options' => [
                    ['chef', true],
                    ['beekeeper', false],
                    ['mason', false],
                    ['pilot', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'Challenges of Street & Outdoor Work: Which four-sentence response writes about the tough parts—such as heat, rain, tiredness, or late hours—of being a hawker, gardener, or watchman?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Questions 43–50)',
                'solution' => 'It empathetically describes the real physical and weather challenges faced by outdoor and night workers.',
                'options' => [
                    ['Outdoor and night workers face tough conditions. A hawker walks long lanes in hot sun or heavy rain. A gardener’s hands tire from digging hard soil. A watchman stays awake through cold, dark nights to keep neighbours safe.', true],
                    ['Heat rain lane night.', false],
                    ['Street and outdoor jobs have zero tiredness or rain.', false],
                    ['Watchmen only work at noon in air-conditioned rooms.', false],
                ],
            ],
            [
                'name' => 'Describing Family Roles & Work: Which short paragraph describes the vocations or daily work of three family members?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Family Roles & Work',
                'solution' => 'It clearly describes the daily vocations of three family members and how each helps others.',
                'options' => [
                    ['In my family, everyone works with dedication. My father is a doctor who treats patients at a clinic. My mother is an architect who designs bright, airy homes, and my elder brother works as a software engineer.', true],
                    ['Doctor clinic home brother.', false],
                    ['Nobody in my family has ever learned any skill.', false],
                    ['Yesterday I dropped my pencil near the gate.', false],
                ],
            ],
            [
                'name' => 'Juggling Too Many Tasks: Which three-sentence response writes about a time you tried to do several things at once, what went tricky, and what you learned?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Juggling Tasks',
                'solution' => 'It shares a relatable moment, explains the difficulty of multitasking, and states a clear lesson learned.',
                'options' => [
                    ['One Saturday morning, I tried to clean my shelf, read a comic, and water the plants all at the same time. I forgot the hose running while reading and soaked my shoes! That day I learned that focusing on one task at a time works best.', true],
                    ['Shelf comic shoe hose.', false],
                    ['Doing five jobs at once never causes any mistakes.', false],
                    ['I refused to do any tasks all year.', false],
                ],
            ],
            [
                'name' => 'Botany & Dedication — Janaki Ammal: Which two-sentence response writes accurately about Janaki Ammal or another inspiring person whose work helped nature or science?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Botany & Dedication',
                'solution' => 'It highlights Dr. Janaki Ammal’s scientific work in botany and her lasting inspiration.',
                'options' => [
                    ['Dr. Janaki Ammal was an Indian botanist whose research improved crops and helped protect native plants. Her courage and love for nature show how steady hard work in science can help the whole country.', true],
                    ['Janaki Ammal built aeroplanes out of crystal bangles.', false],
                    ['Botanist crop nature science.', false],
                    ['Plants do not belong in scientific study.', false],
                ],
            ],
            [
                'name' => 'Job Mix-Up!: Which two-sentence response describes a funny mixed-up scene (like a doctor directing traffic or an architect in a lawyer’s robe)?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Job Mix-Up!',
                'solution' => 'It playfully describes a humorous role swap with clear, lively details.',
                'options' => [
                    ['To everyone’s surprise, Dr. Verma stood at the busy crossroads in her white coat, blowing a whistle and using a stethoscope to direct cars! Meanwhile, the traffic officer sat in the clinic checking a toy teddy bear with a ruler.', true],
                    ['Doctor car whistle coat.', false],
                    ['Every doctor always directs road traffic every morning.', false],
                    ['Mix-ups cannot happen in imaginative writing.', false],
                ],
            ],
            [
                'name' => 'Morning vs. Evening Observations: Which three-sentence response writes about what you see and hear going to school and returning home?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Morning vs. Evening Observations',
                'solution' => 'It contrasts calm morning sights and sounds on the way to school with lively evening scenes returning home.',
                'options' => [
                    ['On my morning walk to school, I see bakers opening warm shops and hear sparrows chirping along the lane. Everything feels fresh and quiet in the early sun. Returning home in the evening, I hear hawkers calling out and watch children playing in the park.', true],
                    ['Baker sparrow lane park.', false],
                    ['Nothing changes between morning and evening.', false],
                    ['Trees and shops disappear every afternoon.', false],
                ],
            ],
            [
                'name' => 'Choosing a Dream Vocation: Which three-sentence response writes about a vocation you admire and why it appeals to you?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Choosing a Dream Vocation',
                'solution' => 'It names a vocation (such as pilot / teacher / chef) and gives clear, thoughtful reasons why it appeals.',
                'options' => [
                    ['I admire the vocation of a pilot because flying above clouds sounds thrilling. A pilot must stay calm, focused, and helpful while guiding passengers safely. Travelling the skies while helping people reunite appeals to me.', true],
                    ['Pilot cloud sky city.', false],
                    ['I admire doing nothing all day.', false],
                    ['Pilots steer wooden boats across garden ponds.', false],
                ],
            ],
            [
                'name' => 'Respect for All Professions: Which two-sentence response explains why no honest work is superior or inferior to another?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Respect for All Professions',
                'solution' => 'It clearly expresses dignity of labour—every honest job serves society and deserves equal respect.',
                'options' => [
                    ['No honest work is superior or inferior because every profession—whether farming, sweeping, building, or teaching—meets an important need in daily life. When we treat every worker with kindness and respect, our whole community grows stronger.', true],
                    ['Only high-paid office jobs deserve polite words.', false],
                    ['Farmer builder teacher life.', false],
                    ['Communities do not need sweepers or farmers.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Vocation, Assessment-1',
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
