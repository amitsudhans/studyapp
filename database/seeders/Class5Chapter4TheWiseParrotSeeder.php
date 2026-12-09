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

class Class5Chapter4TheWiseParrotSeeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("The Wise Parrot, Assessment") under CBSE/NCERT -> Class 5 -> English -> Chapter 4: The Wise Parrot.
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
                'name' => 'Chapter 4: The Wise Parrot',
                'subject_id' => $subject->id,
                'standard_id' => $standard->id,
            ],
            ['syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (Questions 1–6)\n"
            .'A wealthy trader kept a clever green mynah in a handsome brass cage on his veranda. '
            .'Although the bird had plenty of ripe fruit and seeds, it missed flying freely across tall banyan trees and wide skies. '
            .'Before setting out on a long journey, the trader asked what gift to bring back, and the bird asked him to share a greeting with its companions in the wild.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'Across India, more than seventy bird sanctuaries help protect winged creatures and their natural homes from danger. '
            ."The Vedanthangal Bird Sanctuary in Tamil Nadu is the country's oldest bird sanctuary, while the Bharatpur Bird Sanctuary in Rajasthan is its largest. "
            .'Visitors can watch many species peacefully when people keep habitats clean and safe.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'Where did the wealthy trader keep the green mynah?',
                'description' => $passage1,
                'solution' => 'He kept the clever green mynah in a handsome brass cage on his veranda.',
                'options' => [
                    ['In a handsome brass cage on his veranda', true],
                    ['Inside a dark underground cellar', false],
                    ['In a wooden boat on the sea', false],
                    ['On top of a school roof', false],
                ],
            ],
            [
                'name' => 'What did the bird miss even though it had plenty of ripe fruit and seeds?',
                'description' => $passage1,
                'solution' => 'It missed flying freely across tall banyan trees and wide skies.',
                'options' => [
                    ['Flying freely across tall banyan trees and wide skies', true],
                    ['Sleeping inside a plastic box', false],
                    ['Eating salty chips and biscuits', false],
                    ['Listening to loud traffic horns', false],
                ],
            ],
            [
                'name' => 'What did the trader ask before setting out on a long journey?',
                'description' => $passage1,
                'solution' => 'The trader asked what gift to bring back.',
                'options' => [
                    ['What gift to bring back', true],
                    ['How to paint the brass cage blue', false],
                    ['Where to buy a new bicycle', false],
                    ['When the rain would start falling', false],
                ],
            ],
            [
                'name' => 'What message did the bird ask him to share with its companions in the wild?',
                'description' => $passage1,
                'solution' => 'The bird asked him to share a greeting with its companions in the wild.',
                'options' => [
                    ['To share a greeting with its companions in the wild', true],
                    ['To tell them to fly into cages', false],
                    ['To ask them to bring silver coins', false],
                    ['To warn them never to eat fruit', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Although the bird had plenty of ripe fruit and seeds, it missed flying freely across tall _______ trees.',
                'description' => $passage1,
                'solution' => 'The passage states: "it missed flying freely across tall banyan trees and wide skies."',
                'options' => [
                    ['banyan', true],
                    ['coconut', false],
                    ['mango', false],
                    ['pine', false],
                ],
            ],
            [
                'name' => 'True or False: The bird disliked open skies and wanted to stay locked inside forever.',
                'description' => $passage1,
                'solution' => 'False. It missed flying freely across tall banyan trees and wide skies.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'How many bird sanctuaries are mentioned in the passage?',
                'description' => $passage2,
                'solution' => 'The passage mentions more than seventy bird sanctuaries across India.',
                'options' => [
                    ['More than seventy', true],
                    ['Only two', false],
                    ['Exactly five', false],
                    ['Fewer than ten', false],
                ],
            ],
            [
                'name' => 'Which sanctuary in Tamil Nadu is named as the oldest?',
                'description' => $passage2,
                'solution' => 'The Vedanthangal Bird Sanctuary in Tamil Nadu is named as the oldest.',
                'options' => [
                    ['Vedanthangal Bird Sanctuary', true],
                    ['Bharatpur Bird Sanctuary', false],
                    ['Gir National Park', false],
                    ['Kaziranga Sanctuary', false],
                ],
            ],
            [
                'name' => 'Which sanctuary in Rajasthan is named as the largest?',
                'description' => $passage2,
                'solution' => 'The Bharatpur Bird Sanctuary in Rajasthan is named as the largest.',
                'options' => [
                    ['Bharatpur Bird Sanctuary', true],
                    ['Vedanthangal Bird Sanctuary', false],
                    ['Jim Corbett Park', false],
                    ['Sundarbans Reserve', false],
                ],
            ],
            [
                'name' => 'How can people help keep bird habitats safe?',
                'description' => $passage2,
                'solution' => 'People can keep habitats clean and safe so visitors can watch species peacefully.',
                'options' => [
                    ['By keeping habitats clean and safe', true],
                    ['By throwing plastic bottles near nests', false],
                    ['By cutting down tall sanctuary trees', false],
                    ['By shouting loudly at resting birds', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: Why have bird sanctuaries been built?',
                'description' => $passage2,
                'solution' => 'Bird sanctuaries protect birds and their species and natural homes from danger.',
                'options' => [
                    ['To protect birds and their species', true],
                    ['To store old bicycle tyres', false],
                    ['To stop rivers from flowing', false],
                    ['To lock all wild birds in small cages', false],
                ],
            ],
            [
                'name' => 'True or False: Bharatpur Bird Sanctuary is located in Rajasthan.',
                'description' => $passage2,
                'solution' => 'True. The passage states Bharatpur Bird Sanctuary is in Rajasthan.',
                'options' => [
                    ['True', true],
                    ['False', false],
                ],
            ],

            // Section B — Present Perfect Tense (Q13-Q20)
            [
                'name' => 'Fill in the blank (Present Perfect): I _______ (visit) Delhi many times to see its historical monuments.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Present Perfect Tense (has / have + past participle)',
                'solution' => 'With "I", we use "have" + past participle "visited" -> "have visited".',
                'options' => [
                    ['have visited', true],
                    ['has visited', false],
                    ['had visiting', false],
                    ['am visit', false],
                ],
            ],
            [
                'name' => 'Fill in the blank (Present Perfect): My friend Onshangla _______ (draw) pictures of ten monuments.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Present Perfect Tense',
                'solution' => 'With singular subject "Onshangla", we use "has" + past participle "drawn" -> "has drawn".',
                'options' => [
                    ['has drawn', true],
                    ['have drawn', false],
                    ['has drew', false],
                    ['is draw', false],
                ],
            ],
            [
                'name' => 'Fill in the blank (Present Perfect): Mr. Joon _______ (buy) a new car recently.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Present Perfect Tense',
                'solution' => 'With singular subject "Mr. Joon", we use "has" + past participle "bought" -> "has bought".',
                'options' => [
                    ['has bought', true],
                    ['have bought', false],
                    ['has buyed', false],
                    ['is buying', false],
                ],
            ],
            [
                'name' => 'Fill in the blank (Present Perfect): I _______ (complete) my homework before dinner.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Present Perfect Tense',
                'solution' => 'With "I", we use "have" + past participle "completed" -> "have completed".',
                'options' => [
                    ['have completed', true],
                    ['has completed', false],
                    ['have complete', false],
                    ['was complete', false],
                ],
            ],
            [
                'name' => 'Fill in the blank (Present Perfect): My brother _______ (revise) for his test today.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Present Perfect Tense',
                'solution' => 'With singular subject "My brother", we use "has" + past participle "revised" -> "has revised".',
                'options' => [
                    ['has revised', true],
                    ['have revised', false],
                    ['has revise', false],
                    ['were revised', false],
                ],
            ],
            [
                'name' => 'Fill in the blank (Present Perfect): They _______ (write) letters to their cousins.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Present Perfect Tense',
                'solution' => 'With plural subject "They", we use "have" + past participle "written" -> "have written".',
                'options' => [
                    ['have written', true],
                    ['has written', false],
                    ['have wrote', false],
                    ['are write', false],
                ],
            ],
            [
                'name' => 'Fill in the blank (Present Perfect): The parrot _______ (fly) away into the open sky.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Present Perfect Tense',
                'solution' => 'With singular subject "The parrot", we use "has" + past participle "flown" -> "has flown".',
                'options' => [
                    ['has flown', true],
                    ['have flown', false],
                    ['has flied', false],
                    ['is fly', false],
                ],
            ],
            [
                'name' => 'Fill in the blank (Present Perfect): We _______ (read) the story carefully.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Present Perfect Tense',
                'solution' => 'With plural subject "We", we use "have" + past participle "read" -> "have read".',
                'options' => [
                    ['have read', true],
                    ['has read', false],
                    ['have reading', false],
                    ['is read', false],
                ],
            ],

            // Section B — Collective Nouns & Useful Phrases (Q21-Q28)
            [
                'name' => 'Complete the collective noun: a _______ of parrots',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Collective Nouns & Useful Phrases',
                'solution' => 'A group of birds/parrots flying or perched together is called a "flock" (or "flight") of parrots.',
                'options' => [
                    ['flock', true],
                    ['bunch', false],
                    ['bouquet', false],
                    ['army', false],
                ],
            ],
            [
                'name' => 'Complete the collective noun: a _______ of sheep',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Collective Nouns',
                'solution' => 'A group of sheep is called a "flock" of sheep.',
                'options' => [
                    ['flock', true],
                    ['pack', false],
                    ['swarm', false],
                    ['bouquet', false],
                ],
            ],
            [
                'name' => 'Complete the collective noun: a _______ of wolves',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Collective Nouns',
                'solution' => 'A group of wolves hunting together is called a "pack" of wolves.',
                'options' => [
                    ['pack', true],
                    ['bouquet', false],
                    ['bunch', false],
                    ['army', false],
                ],
            ],
            [
                'name' => 'Complete the collective noun: a _______ of flowers',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Collective Nouns',
                'solution' => 'An arranged bunch of cut flowers is called a "bouquet" of flowers.',
                'options' => [
                    ['bouquet', true],
                    ['swarm', false],
                    ['pack', false],
                    ['army', false],
                ],
            ],
            [
                'name' => 'Complete the collective noun: a _______ of bees',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Collective Nouns',
                'solution' => 'A large moving group of bees is called a "swarm" of bees.',
                'options' => [
                    ['swarm', true],
                    ['army', false],
                    ['bunch', false],
                    ['bouquet', false],
                ],
            ],
            [
                'name' => 'Complete the collective noun: an _______ of ants',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Collective Nouns',
                'solution' => 'A large group of ants marching together is called an "army" of ants.',
                'options' => [
                    ['army', true],
                    ['bunch', false],
                    ['flock', false],
                    ['pack', false],
                ],
            ],
            [
                'name' => 'Complete the collective noun: a _______ of keys',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Collective Nouns',
                'solution' => 'Keys held together on a ring are called a "bunch" of keys.',
                'options' => [
                    ['bunch', true],
                    ['flight', false],
                    ['swarm', false],
                    ['pack', false],
                ],
            ],
            [
                'name' => 'Fill in the phrase (stepped out / look after): One winter morning, as I _______ of my home, I saw fresh snow.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Useful Phrases',
                'solution' => '"stepped out" means walked outside from inside a place.',
                'options' => [
                    ['stepped out', true],
                    ['look after', false],
                    ['stand upright', false],
                    ['went away', false],
                ],
            ],

            // Section B — Vocabulary & -ai- vs. -oi- Sound Pairs (Q29-Q36)
            [
                'name' => 'What does "distressed" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary & Sound Pairs',
                'solution' => '"distressed" means deeply upset, troubled, or worried.',
                'options' => [
                    ['Deeply upset or worried', true],
                    ['Very sleepy', false],
                    ['Cheerful and playful', false],
                    ['Fast and noisy', false],
                ],
            ],
            [
                'name' => 'What is a "perch"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary',
                'solution' => 'A "perch" is a branch, rod, or bar where a bird rests.',
                'options' => [
                    ['A branch or bar where a bird rests', true],
                    ['A heavy iron pot', false],
                    ['A woven woollen scarf', false],
                    ['A glass windowpane', false],
                ],
            ],
            [
                'name' => 'What is a "windowsill"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary',
                'solution' => 'A "windowsill" is the shelf or ledge at the bottom of a window.',
                'options' => [
                    ['The ledge at the bottom of a window', true],
                    ['A pair of woollen socks', false],
                    ['A brass birdcage door', false],
                    ['A wooden spoon in a kitchen', false],
                ],
            ],
            [
                'name' => 'What does "sighed" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary',
                'solution' => '"sighed" means let out a long, deep breath showing sadness, tiredness, or relief.',
                'options' => [
                    ['Let out a long, deep breath showing sadness or relief', true],
                    ['Jumped over a brick wall', false],
                    ['Clapped hands loudly', false],
                    ['Chirped cheerfully', false],
                ],
            ],
            [
                'name' => 'Which word has the -ai- sound: tail / toil?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: -ai- vs. -oi- Sound Pairs',
                'solution' => '"tail" has the /eɪ/ (-ai-) sound, whereas "toil" has the /ɔɪ/ (-oi-) sound.',
                'options' => [
                    ['tail', true],
                    ['toil', false],
                ],
            ],
            [
                'name' => 'Which word has the -oi- sound: sail / soil?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: -ai- vs. -oi- Sound Pairs',
                'solution' => '"soil" has the /ɔɪ/ (-oi-) sound, whereas "sail" has the /eɪ/ (-ai-) sound.',
                'options' => [
                    ['soil', true],
                    ['sail', false],
                ],
            ],
            [
                'name' => 'Which word has the -ai- sound: cane / coin?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: -ai- vs. -oi- Sound Pairs',
                'solution' => '"cane" has the long /eɪ/ sound (matching -ai-), whereas "coin" has the /ɔɪ/ (-oi-) sound.',
                'options' => [
                    ['cane', true],
                    ['coin', false],
                ],
            ],
            [
                'name' => 'Which word has the -oi- sound: fail / foil?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: -ai- vs. -oi- Sound Pairs',
                'solution' => '"foil" has the /ɔɪ/ (-oi-) sound, whereas "fail" has the /eɪ/ (-ai-) sound.',
                'options' => [
                    ['foil', true],
                    ['fail', false],
                ],
            ],

            // Section B — Bird & Nature Checks (Q37-Q42)
            [
                'name' => 'Which bird is famous for mimicking speech or having bright feathers?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Bird & Nature Checks',
                'solution' => 'A "parrot" is famous for bright feathers and mimicking human speech.',
                'options' => [
                    ['parrot', true],
                    ['tortoise', false],
                    ['goldfish', false],
                    ['earthworm', false],
                ],
            ],
            [
                'name' => 'Which large flightless bird is known for its long neck and fast running?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Bird & Nature Checks',
                'solution' => 'An "ostrich" is a large flightless bird with a long neck that runs very fast.',
                'options' => [
                    ['ostrich', true],
                    ['sparrow', false],
                    ['pigeon', false],
                    ['kingfisher', false],
                ],
            ],
            [
                'name' => 'Which wading bird is famous for its pink feathers?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Bird & Nature Checks',
                'solution' => 'A "flamingo" is a tall wading bird famous for its pink feathers.',
                'options' => [
                    ['flamingo', true],
                    ['crow', false],
                    ['owl', false],
                    ['raven', false],
                ],
            ],
            [
                'name' => 'Which bird weaves intricate nests using grass and twigs?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Bird & Nature Checks',
                'solution' => 'A "weaver bird" weaves hanging, intricate nests from grass and twigs.',
                'options' => [
                    ['weaver bird', true],
                    ['shark', false],
                    ['dolphin', false],
                    ['crocodile', false],
                ],
            ],
            [
                'name' => 'Fill in the phrase (came across / stand upright): While walking uphill, I _______ a small injured puppy.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Useful Phrases',
                'solution' => '"came across" means found or met unexpectedly.',
                'options' => [
                    ['came across', true],
                    ['stand upright', false],
                    ['stepped out', false],
                    ['went away', false],
                ],
            ],
            [
                'name' => "Fill in the phrase (look after / went away): With good care, the puppy's pain _______.",
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Useful Phrases',
                'solution' => '"went away" means disappeared or stopped.',
                'options' => [
                    ['went away', true],
                    ['look after', false],
                    ['came across', false],
                    ['stepped out', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => "Continuing the Parrot's Story: Which short paragraph best continues what happened after the parrot escaped into the sky?",
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Questions 43–50)',
                'solution' => 'A strong continuation follows logically from the escape, showing joy, freedom, and reunion in the forest.',
                'options' => [
                    ['After escaping from the golden cage, the parrot soared high into the cool morning sky. Soon it reached the tall green forest where its wild friends welcomed it happily. Together they perched on mango branches and sang songs of freedom.', true],
                    ['Parrot cage sky mango.', false],
                    ['The parrot climbed back into the locked box forever.', false],
                    ['Yesterday I bought a new red schoolbag.', false],
                ],
            ],
            [
                'name' => 'Intelligence vs. Strength: Which three-sentence response best shares a situation where clever thinking is more helpful than physical strength?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Intelligence vs. Strength',
                'solution' => 'It gives a clear example showing how calm, clever thinking solves a problem better than brute force.',
                'options' => [
                    ['When a heavy ball rolled under a narrow bench, pulling forcefully did not work. Instead of pushing the heavy bench, we used a long ruler to guide the ball gently out. Clever thinking solved the problem quickly without any strain.', true],
                    ['Physical strength can break every door in town.', false],
                    ['Bench ball ruler brain.', false],
                    ['Thinking is never useful during games.', false],
                ],
            ],
            [
                'name' => 'Which Parrot Was Wise?: Which two-sentence response explains which bird in the story showed wisdom and why?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Wisdom in the Story',
                'solution' => 'It clearly identifies the clever wild parrot (and the caged parrot who followed its cue) and explains why.',
                'options' => [
                    ['Both the wild parrot and the caged parrot showed great wisdom. The wild parrot pretended to faint to send a clever clue, and the caged parrot understood the message and won its freedom.', true],
                    ['Neither bird ever thought of anything clever.', false],
                    ['Cage bird tree sky.', false],
                    ['The merchant was the wisest parrot in the forest.', false],
                ],
            ],
            [
                'name' => 'Freedom vs. Cages: Which three-sentence response best writes about why birds belong in nature and how caring for animals should respect their freedom?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Freedom vs. Cages',
                'solution' => 'It respects birds’ natural need to fly, gather food, and live freely with their flock.',
                'options' => [
                    ['Birds have wings made for flying across open skies and resting in green trees. Keeping them locked in cages takes away their natural joy and freedom. True care means protecting trees and leaving food or water outdoors for free birds.', true],
                    ['Birds prefer tiny metal boxes over tall trees.', false],
                    ['Wing cage sky water.', false],
                    ['Cages make birds fly faster indoors.', false],
                ],
            ],
            [
                'name' => 'Making a Bird Feeder: Which three-sentence response describes a bird feeder you can make from household items and what you put in it?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Making a Bird Feeder',
                'solution' => 'It describes making a safe feeder from reused household items and filling it with healthy seeds and water.',
                'options' => [
                    ['We can clean an empty coconut shell or plastic bottle and tie sturdy strings to hang it smoothly. Inside the feeder, we put small grains like bajra, sunflower seeds, and cracked wheat. A shallow clay bowl of fresh water nearby helps thirsty birds.', true],
                    ['We put spicy pickles and soap inside bird feeders.', false],
                    ['Coconut string wheat bowl.', false],
                    ['Birds only eat iron nails and marbles.', false],
                ],
            ],
            [
                'name' => 'Bird Feeder Placement: Which two-sentence response explains where to place a bird feeder safely outdoors with help from family?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Bird Feeder Placement',
                'solution' => 'It chooses a shady, high, quiet spot away from cats and busy traffic, hung safely with family help.',
                'options' => [
                    ['With my parents’ help, I would hang the bird feeder high on a shady balcony hook or tree branch away from prowling cats. A quiet corner lets sparrows and bulbuls eat calmly without fear.', true],
                    ['Place the feeder directly in the middle of a busy road.', false],
                    ['Balcony branch cat sparrow.', false],
                    ['Hide the feeder inside a dark cupboard.', false],
                ],
            ],
            [
                'name' => 'Interesting Bird Facts: Which response chooses two birds and states one accurate fact about each?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Interesting Bird Facts',
                'solution' => 'It names two birds (tailor bird and owl/seagull) and gives one accurate fact for each.',
                'options' => [
                    ['1. A tailor bird stitches large green leaves together with plant fibres to build its cosy nest. 2. A pigeon has a strong sense of direction and can find its way home across long distances.', true],
                    ['1. Sparrows swim deep under the Pacific Ocean. 2. Crows grow horns.', false],
                    ['Tailor pigeon leaf nest.', false],
                    ['Birds cannot build nests or fly.', false],
                ],
            ],
            [
                'name' => 'Choosing to Be a Bird: Which three-sentence response tells which bird you would like to be and why?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Choosing to Be a Bird',
                'solution' => 'It names a bird, gives clear reasons tied to its traits, and uses three complete sentences.',
                'options' => [
                    ['I would like to be a colourful kingfisher because of its bright blue and orange feathers. I would love to perch quietly beside sparkling rivers and dive swiftly into clear water. Soaring above green valleys every morning would feel free and peaceful.', true],
                    ['Kingfisher river blue valley.', false],
                    ['I would never want wings or feathers.', false],
                    ['A wooden chair is my favourite bird.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'The Wise Parrot, Assessment',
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
