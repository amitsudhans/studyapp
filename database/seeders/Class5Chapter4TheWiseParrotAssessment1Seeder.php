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

class Class5Chapter4TheWiseParrotAssessment1Seeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("The Wise Parrot, Assessment-1") under CBSE/NCERT -> Class 5 -> English -> Chapter 4: The Wise Parrot.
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
            .'A kind trader owned a lively green parrot that loved talking and listening to stories. '
            .'Though the bird enjoyed fresh fruit, it wished to soar among tall trees again. '
            .'When the trader went away on business, he shared news from the forest—including how a wild bird had fallen still on hearing a message—and right after he spoke, his own pet dropped down in the cage, only to flap its wings and fly free once placed by the open window.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'Families often place simple bird feeders in gardens, balconies, or yards to help birds find grains, seeds, and clean water. '
            .'A feeder can be made from a halved coconut shell, a shallow clay dish, a bamboo piece, or a clean bottle. '
            .'Placing food and water in a safe spot brings cheerful chirping visitors close to home.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'What did the lively green parrot love doing?',
                'description' => $passage1,
                'solution' => 'The lively green parrot loved talking and listening to stories.',
                'options' => [
                    ['Talking and listening to stories', true],
                    ['Swimming in cold rivers', false],
                    ['Hiding inside wooden chests', false],
                    ['Chasing fast bicycles', false],
                ],
            ],
            [
                'name' => 'What did the bird wish to do even though it enjoyed fresh fruit?',
                'description' => $passage1,
                'solution' => 'It wished to soar among tall trees again.',
                'options' => [
                    ['To soar among tall trees again', true],
                    ['To sleep in a dark attic', false],
                    ['To wear shiny silver shoes', false],
                    ['To stay locked in the cage forever', false],
                ],
            ],
            [
                'name' => 'What news from the forest did the trader share with his pet?',
                'description' => $passage1,
                'solution' => 'He shared how a wild bird had fallen still on hearing a message.',
                'options' => [
                    ['How a wild bird had fallen still on hearing a message', true],
                    ['How the forest had turned into a desert', false],
                    ['How all the trees had grown blue apples', false],
                    ['How the river had frozen into solid ice', false],
                ],
            ],
            [
                'name' => 'What did the bird do once placed by the open window?',
                'description' => $passage1,
                'solution' => 'It flapped its wings and flew free once placed by the open window.',
                'options' => [
                    ['It flapped its wings and flew free', true],
                    ['It hopped back inside the cage and locked the door', false],
                    ['It fell asleep on the windowsill until night', false],
                    ['It hid behind the heavy curtain', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Though the bird enjoyed fresh fruit, it wished to soar among tall _______ again.',
                'description' => $passage1,
                'solution' => 'The passage states: "it wished to soar among tall trees again."',
                'options' => [
                    ['trees', true],
                    ['buildings', false],
                    ['lamps', false],
                    ['cages', false],
                ],
            ],
            [
                'name' => 'True or False: The bird stayed trapped inside the closed cage forever.',
                'description' => $passage1,
                'solution' => 'False. It flapped its wings and flew free once placed by the open window.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'Where do families often place bird feeders?',
                'description' => $passage2,
                'solution' => 'Families often place simple bird feeders in gardens, balconies, or yards.',
                'options' => [
                    ['In gardens, balconies, or yards', true],
                    ['Inside dark kitchen cupboards', false],
                    ['Underneath living room sofas', false],
                    ['In the middle of busy highways', false],
                ],
            ],
            [
                'name' => 'What do bird feeders hold for birds?',
                'description' => $passage2,
                'solution' => 'Bird feeders help birds find grains, seeds, and clean water.',
                'options' => [
                    ['Grains, seeds, and clean water', true],
                    ['Pencils, erasers, and glue', false],
                    ['Stones, marbles, and sand', false],
                    ['Soap bars and paper towels', false],
                ],
            ],
            [
                'name' => 'Name two materials mentioned for making a bird feeder:',
                'description' => $passage2,
                'solution' => 'The passage mentions a halved coconut shell, a shallow clay dish, a bamboo piece, or a clean bottle.',
                'options' => [
                    ['A halved coconut shell and a shallow clay dish', true],
                    ['Solid gold bars and diamond rings', false],
                    ['Iron chains and glass windows', false],
                    ['Rubber tyres and brick chimneys', false],
                ],
            ],
            [
                'name' => 'What happens when food and water are placed in a safe spot?',
                'description' => $passage2,
                'solution' => 'Placing food and water in a safe spot brings cheerful chirping visitors close to home.',
                'options' => [
                    ['It brings cheerful chirping visitors close to home', true],
                    ['It scares away every bird in the town', false],
                    ['It turns the yard into a snowy field', false],
                    ['It makes the water freeze immediately', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: Why are bird feeders placed in safe locations?',
                'description' => $passage2,
                'solution' => 'They are placed in safe locations to help birds find food easily and stay safe.',
                'options' => [
                    ['To help birds find food easily and stay safe', true],
                    ['To hide keys under the sofa', false],
                    ['To scare away all birds', false],
                    ['To block sunlight from entering gardens', false],
                ],
            ],
            [
                'name' => 'True or False: Bird feeders can only be made from solid gold bars.',
                'description' => $passage2,
                'solution' => 'False. They can be made from simple items like a coconut shell, clay dish, bamboo, or bottle.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section B — Present Perfect Tense (Q13-Q20)
            [
                'name' => 'Fill in the blank (Present Perfect): The students _______ (learn) the rule for present perfect tense.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Present Perfect Tense (has / have + past participle)',
                'solution' => 'With plural subject "The students", we use "have" + "learned" (or "learnt") -> "have learned".',
                'options' => [
                    ['have learned', true],
                    ['has learned', false],
                    ['had learning', false],
                    ['is learn', false],
                ],
            ],
            [
                'name' => 'Fill in the blank (Present Perfect): Rohan _______ (finish) his drawing of the bird feeder.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Present Perfect Tense',
                'solution' => 'With singular subject "Rohan", we use "has" + "finished" -> "has finished".',
                'options' => [
                    ['has finished', true],
                    ['have finished', false],
                    ['has finish', false],
                    ['are finished', false],
                ],
            ],
            [
                'name' => 'Fill in the blank (Present Perfect): We _______ (see) several colourful birds in the park.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Present Perfect Tense',
                'solution' => 'With plural subject "We", we use "have" + past participle "seen" -> "have seen".',
                'options' => [
                    ['have seen', true],
                    ['has seen', false],
                    ['have saw', false],
                    ['is seeing', false],
                ],
            ],
            [
                'name' => 'Fill in the blank (Present Perfect): The merchant _______ (return) home from his long journey.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Present Perfect Tense',
                'solution' => 'With singular subject "The merchant", we use "has" + "returned" -> "has returned".',
                'options' => [
                    ['has returned', true],
                    ['have returned', false],
                    ['has return', false],
                    ['are return', false],
                ],
            ],
            [
                'name' => 'Fill in the blank (Present Perfect): Ananya _______ (write) a short story about the parrot.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Present Perfect Tense',
                'solution' => 'With singular subject "Ananya", we use "has" + past participle "written" -> "has written".',
                'options' => [
                    ['has written', true],
                    ['have written', false],
                    ['has wrote', false],
                    ['is write', false],
                ],
            ],
            [
                'name' => 'Fill in the blank (Present Perfect): They _______ (place) a bowl of water for the birds.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Present Perfect Tense',
                'solution' => 'With plural subject "They", we use "have" + "placed" -> "have placed".',
                'options' => [
                    ['have placed', true],
                    ['has placed', false],
                    ['have place', false],
                    ['is placing', false],
                ],
            ],
            [
                'name' => 'Fill in the blank (Present Perfect): I _______ (read) about bird sanctuaries in India.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Present Perfect Tense',
                'solution' => 'With "I", we use "have" + past participle "read" -> "have read".',
                'options' => [
                    ['have read', true],
                    ['has read', false],
                    ['have reading', false],
                    ['was read', false],
                ],
            ],
            [
                'name' => 'Fill in the blank (Present Perfect): The injured puppy _______ (recover) after good care.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Present Perfect Tense',
                'solution' => 'With singular subject "The injured puppy", we use "has" + "recovered" -> "has recovered".',
                'options' => [
                    ['has recovered', true],
                    ['have recovered', false],
                    ['has recover', false],
                    ['were recovered', false],
                ],
            ],

            // Section B — Collective Nouns & Useful Phrases (Q21-Q28)
            [
                'name' => 'Choose the collective noun for parrots: flight / bouquet',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Collective Nouns & Useful Phrases',
                'solution' => 'A group of birds/parrots flying together is called a "flight" of parrots.',
                'options' => [
                    ['flight', true],
                    ['bouquet', false],
                    ['bunch', false],
                    ['army', false],
                ],
            ],
            [
                'name' => 'Choose the collective noun for sheep: flock / army',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Collective Nouns',
                'solution' => 'A group of sheep is called a "flock" of sheep.',
                'options' => [
                    ['flock', true],
                    ['army', false],
                    ['pack', false],
                    ['bouquet', false],
                ],
            ],
            [
                'name' => 'Choose the collective noun for wolves: pack / bunch',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Collective Nouns',
                'solution' => 'A group of wolves is called a "pack" of wolves.',
                'options' => [
                    ['pack', true],
                    ['bunch', false],
                    ['swarm', false],
                    ['bouquet', false],
                ],
            ],
            [
                'name' => 'Choose the collective noun for flowers: bouquet / flock',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Collective Nouns',
                'solution' => 'A bunch of arranged flowers is called a "bouquet" of flowers.',
                'options' => [
                    ['bouquet', true],
                    ['flock', false],
                    ['pack', false],
                    ['army', false],
                ],
            ],
            [
                'name' => 'Choose the collective noun for bees: swarm / pack',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Collective Nouns',
                'solution' => 'A large group of bees is called a "swarm" of bees.',
                'options' => [
                    ['swarm', true],
                    ['pack', false],
                    ['bunch', false],
                    ['flight', false],
                ],
            ],
            [
                'name' => 'Choose the collective noun for ants: army / bouquet',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Collective Nouns',
                'solution' => 'A group of ants is called an "army" of ants.',
                'options' => [
                    ['army', true],
                    ['bouquet', false],
                    ['flock', false],
                    ['pack', false],
                ],
            ],
            [
                'name' => 'Choose the collective noun for keys: bunch / swarm',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Collective Nouns',
                'solution' => 'Keys held together are called a "bunch" of keys.',
                'options' => [
                    ['bunch', true],
                    ['swarm', false],
                    ['flock', false],
                    ['army', false],
                ],
            ],
            [
                'name' => 'Fill in the phrase (about to / look after): The injured puppy was _______ collapse when found.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Useful Phrases',
                'solution' => '"about to" means just on the point of happening.',
                'options' => [
                    ['about to', true],
                    ['look after', false],
                    ['stepped out', false],
                    ['went away', false],
                ],
            ],

            // Section B — Vocabulary & -ai- vs. -oi- Sound Pairs (Q29-Q36)
            [
                'name' => 'Choose the meaning of "merchant":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary & Sound Pairs',
                'solution' => 'A "merchant" is a trader who buys and sells goods.',
                'options' => [
                    ['A trader who buys and sells goods', true],
                    ['A deep river', false],
                    ['A wooden birdcage', false],
                    ['A tall banyan tree', false],
                ],
            ],
            [
                'name' => 'Choose the meaning of "tender":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary',
                'solution' => '"tender" means soft, gentle, or delicate.',
                'options' => [
                    ['Soft, gentle, or delicate', true],
                    ['Very sharp and cold', false],
                    ['Loud and angry', false],
                    ['Heavy and rusty', false],
                ],
            ],
            [
                'name' => 'Choose the meaning of "perch":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary',
                'solution' => 'A "perch" is a place, branch, or bar where a bird sits or rests.',
                'options' => [
                    ['A place where a bird sits or rests', true],
                    ['A type of bicycle', false],
                    ['A glass water bottle', false],
                    ['A pair of slippers', false],
                ],
            ],
            [
                'name' => 'Choose the meaning of "distressed":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary',
                'solution' => '"distressed" means troubled, anxious, or sorrowful.',
                'options' => [
                    ['Troubled, anxious, or sorrowful', true],
                    ['Laughing loudly', false],
                    ['Cheerful and calm', false],
                    ['Fast and playful', false],
                ],
            ],
            [
                'name' => 'Which word has the -ai- sound: bail / boil?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: -ai- vs. -oi- Sound Pairs',
                'solution' => '"bail" has the /eɪ/ (-ai-) sound, whereas "boil" has the /ɔɪ/ (-oi-) sound.',
                'options' => [
                    ['bail', true],
                    ['boil', false],
                ],
            ],
            [
                'name' => 'Which word has the -oi- sound: tail / toil?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: -ai- vs. -oi- Sound Pairs',
                'solution' => '"toil" has the /ɔɪ/ (-oi-) sound, whereas "tail" has the /eɪ/ (-ai-) sound.',
                'options' => [
                    ['toil', true],
                    ['tail', false],
                ],
            ],
            [
                'name' => 'Which word has the -ai- sound: ail / oil?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: -ai- vs. -oi- Sound Pairs',
                'solution' => '"ail" has the /eɪ/ (-ai-) sound, whereas "oil" has the /ɔɪ/ (-oi-) sound.',
                'options' => [
                    ['ail', true],
                    ['oil', false],
                ],
            ],
            [
                'name' => 'Which word has the -oi- sound: cane / coin?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: -ai- vs. -oi- Sound Pairs',
                'solution' => '"coin" has the /ɔɪ/ (-oi-) sound, whereas "cane" has the /eɪ/ sound.',
                'options' => [
                    ['coin', true],
                    ['cane', false],
                ],
            ],

            // Section B — Bird & Nature Checks (Q37-Q42)
            [
                'name' => 'Which bird is known for stitching leaves together to build a nest?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Bird & Nature Checks',
                'solution' => 'A "tailor bird" stitches leaves together with plant fibres to build its nest.',
                'options' => [
                    ['tailor bird', true],
                    ['pelican', false],
                    ['ostrich', false],
                    ['penguin', false],
                ],
            ],
            [
                'name' => 'Which bird is commonly seen near coastlines and seas?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Bird & Nature Checks',
                'solution' => 'A "seagull" is commonly seen near coastlines and seas.',
                'options' => [
                    ['seagull', true],
                    ['owl', false],
                    ['woodpecker', false],
                    ['peacock', false],
                ],
            ],
            [
                'name' => "Name the oldest bird sanctuary mentioned in the chapter's listening text:",
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Bird & Nature Checks',
                'solution' => 'Vedanthangal Bird Sanctuary in Tamil Nadu is the oldest bird sanctuary in India.',
                'options' => [
                    ['Vedanthangal', true],
                    ['Gir', false],
                    ['Kaziranga', false],
                    ['Sundarbans', false],
                ],
            ],
            [
                'name' => "Name the largest bird sanctuary mentioned in the chapter's listening text:",
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Bird & Nature Checks',
                'solution' => 'Bharatpur Bird Sanctuary in Rajasthan is the largest bird sanctuary in India.',
                'options' => [
                    ['Bharatpur', true],
                    ['Kaziranga', false],
                    ['Gir', false],
                    ['Periyar', false],
                ],
            ],
            [
                'name' => 'Fill in the phrase (stand upright / came across): Being weak, the puppy could not _______ at first.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Useful Phrases',
                'solution' => '"stand upright" means stand straight on its legs.',
                'options' => [
                    ['stand upright', true],
                    ['came across', false],
                    ['stepped out', false],
                    ['went away', false],
                ],
            ],
            [
                'name' => 'Fill in the phrase (look after / stepped out): We decided to take it home and _______ it carefully.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Useful Phrases',
                'solution' => '"look after" means take care of someone or something.',
                'options' => [
                    ['look after', true],
                    ['stepped out', false],
                    ['went away', false],
                    ['about to', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => "The Parrot's New Sky Adventure: Which short paragraph best continues the story after the parrot flies off from the windowsill?",
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Questions 43–50)',
                'solution' => 'A strong continuation shows the parrot enjoying freedom, soaring over rivers/fields, and reuniting with wild birds.',
                'options' => [
                    ['Flapping its green wings joyfully, the parrot soared above rooftops and gardens into the fresh morning breeze. Soon it spotted a shady forest beside a sparkling stream. Its wild companions greeted it with happy chirps, and it never missed the cage again.', true],
                    ['Window sill garden breeze.', false],
                    ['The parrot locked itself inside a wooden cupboard.', false],
                    ['Yesterday I bought a new blue notebook.', false],
                ],
            ],
            [
                'name' => 'Cleverness Over Force: Which three-sentence response best writes about how a clever idea or calm plan helped solve a problem?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Cleverness Over Force',
                'solution' => 'It uses three clear sentences to show how a calm, clever plan solved a real problem without force.',
                'options' => [
                    ['When a kite got tangled gently on a low balcony railing, pulling hard would have torn the paper. Instead, we used a smooth broomstick to lift the string slowly from underneath. Our calm plan saved the kite without a single tear.', true],
                    ['Pulling hard and breaking things solves every problem.', false],
                    ['Kite railing paper stick.', false],
                    ['Calm plans are never helpful.', false],
                ],
            ],
            [
                'name' => "A Wise Bird's Plan: Which two-sentence response explains how the parrot used a clever signal to win its freedom?",
                'description' => "SECTION C – CREATIVE & FUNCTIONAL WRITING: A Wise Bird's Plan",
                'solution' => 'It clearly explains how the wild parrot gave a clever signal (feigning stillness) that the pet parrot copied to escape.',
                'options' => [
                    ['The wild parrot fell still on its branch to show a clever plan for escaping a cage. Understanding the signal, the pet parrot pretended to drop down so the trader would place it by the open window, letting it fly free.', true],
                    ['The parrot broke the brass bars with a hammer.', false],
                    ['Branch signal window free.', false],
                    ['Nobody ever escaped from any cage.', false],
                ],
            ],
            [
                'name' => 'Caring for Birds & Wildlife: Which three-sentence response best writes about why protecting wild birds and their homes matters?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Caring for Birds & Wildlife',
                'solution' => 'It highlights the role of birds in nature, saving trees/wetlands, and keeping habitats safe.',
                'options' => [
                    ['Wild birds spread seeds, control insects, and bring lively music to our surroundings. Protecting forests, wetlands, and bird sanctuaries keeps their natural homes safe. When birds thrive in nature, the entire Earth stays balanced and healthy.', true],
                    ['Cutting down all trees helps birds build nests faster.', false],
                    ['Bird forest wetland music.', false],
                    ['Birds do not need trees or clean water.', false],
                ],
            ],
            [
                'name' => 'Designing a Feeder: Which three-sentence response best describes what materials you would pick to build a bird feeder and what grains or seeds you would add?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Designing a Feeder',
                'solution' => 'It uses three clear sentences naming safe, reused materials and healthy grains/seeds for birds.',
                'options' => [
                    ['I would pick a clean coconut shell, smooth coir rope, and a shallow earthen saucer to make a bird feeder. Into the shell, I would add millet, cracked corn, and sunflower seeds. Beside it, I would fill the saucer with cool, fresh drinking water.', true],
                    ['I would put salty chips and ink inside a glass jar.', false],
                    ['Coconut rope saucer corn.', false],
                    ['Birds only eat plastic buttons.', false],
                ],
            ],
            [
                'name' => 'Helping Birds in Your Yard: Which two-sentence response writes about setting out fresh water and seeds with family members?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Helping Birds in Your Yard',
                'solution' => 'It shows teamwork with family and regular care (clean water and fresh seeds) for yard birds.',
                'options' => [
                    ['Every morning, my grandmother and I rinse our clay bird bowl and fill it with clean, cool water. We also scatter a handful of grains on the balcony ledge and quietly watch sparrows and bulbuls visit.', true],
                    ['Grandmother bowl grain ledge.', false],
                    ['We throw dirty muddy water on visiting birds.', false],
                    ['Sparrows never drink water in summer.', false],
                ],
            ],
            [
                'name' => 'Two Birds & Their Traits: Which response picks two birds and gives one accurate, interesting detail about each?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Two Birds & Their Traits',
                'solution' => 'It names two birds (macaw and ostrich) and shares an accurate trait for each.',
                'options' => [
                    ['1. A macaw is a colourful parrot known for its bright feathers and strong curved beak that cracks nuts. 2. An ostrich is the largest bird on Earth and runs swiftly instead of flying.', true],
                    ['1. Flamingos live deep underground in caves. 2. Owls have zero feathers.', false],
                    ['Macaw ostrich beak feather.', false],
                    ['All birds are exactly the same size and colour.', false],
                ],
            ],
            [
                'name' => 'Life with Wings: Which three-sentence response tells which bird you would like to be and what you would enjoy doing?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Life with Wings',
                'solution' => 'It names a bird, describes joyful activities with wings, and uses three complete sentences.',
                'options' => [
                    ['I would like to be an eagle gliding gracefully high above misty mountain peaks. I would enjoy feeling the cool wind beneath my wide wings and spotting winding rivers below. Returning to a tall pine nest at sunset would be peaceful.', true],
                    ['Eagle mountain river sunset.', false],
                    ['I would dislike flying and hide inside a shoebox.', false],
                    ['Eagles swim at the bottom of deep oceans.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'The Wise Parrot, Assessment-1',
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
