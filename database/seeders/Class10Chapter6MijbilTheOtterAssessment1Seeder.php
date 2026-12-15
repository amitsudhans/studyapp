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

class Class10Chapter6MijbilTheOtterAssessment1Seeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("Mijbil the Otter, Assessment-1") under CBSE/NCERT -> Class 10 -> English -> Chapter 6: Mijbil the Otter.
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
            ['name' => 'Class 10', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(
            ['name' => 'English', 'syllabus_id' => $syllabus->id]
        );
        $chapter = Chapter::firstOrCreate(
            [
                'name' => 'Chapter 6: Mijbil the Otter',
                'subject_id' => $subject->id,
                'standard_id' => $standard->id,
            ],
            ['syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (Questions 1–6)\n"
            .'When Ananya brought home a rescue puppy from a local shelter, she spent the first afternoon arranging a soft blanket, clean water bowl, and chew toys in a quiet corner. '
            .'At first the puppy hid beneath a table, watching Ananya from afar, but by dinner it crept forward to sniff her hand. '
            .'Seeing its tail wag gently made Ananya realise how patience builds a lasting bond.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'A late-afternoon breeze carried cool sea mist across the promenade just as streetlights flickered on along the shore. '
            .'For a few quiet minutes the mist softened the distant piers and fishing boats before drifting inland over the rooftops. '
            .'Walking beside the water, Arun admired how nature could shift a scene so effortlessly.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'What did Ananya do on the first afternoon after bringing home a rescue puppy?',
                'description' => $passage1,
                'solution' => 'She arranged a soft blanket, clean water bowl, and chew toys in a quiet corner.',
                'options' => [
                    ['Arranged a soft blanket, clean water bowl, and chew toys in a quiet corner', true],
                    ['Took the puppy on a loud bus tour across town', false],
                    ['Left the puppy locked inside the garage until Monday', false],
                    ['Gave the puppy away to a neighbour before dinner', false],
                ],
            ],
            [
                'name' => 'How did the puppy behave at first, and what did it do by dinner?',
                'description' => $passage1,
                'solution' => 'At first it hid beneath a table watching from afar, and by dinner it crept forward to sniff Ananya\'s hand.',
                'options' => [
                    ['Hid beneath a table watching from afar; crept forward by dinner to sniff her hand', true],
                    ['Ran straight out the front door; never returned indoors', false],
                    ['Barked nonstop all afternoon; knocked over the water bowl', false],
                    ['Slept in the garden; refused to enter the house', false],
                ],
            ],
            [
                'name' => "What did seeing the puppy's tail wag gently make Ananya realise?",
                'description' => $passage1,
                'solution' => 'It made Ananya realise how patience builds a lasting bond.',
                'options' => [
                    ['How patience builds a lasting bond', true],
                    ['That puppies dislike soft blankets', false],
                    ['That chew toys should be kept locked away', false],
                    ['That dinner should always be skipped', false],
                ],
            ],
            [
                'name' => 'Where did Ananya get the rescue puppy from?',
                'description' => $passage1,
                'solution' => 'The opening sentence states she brought it home "from a local shelter".',
                'options' => [
                    ['A local shelter', true],
                    ['A busy railway station', false],
                    ['A coastal fishing boat', false],
                    ['A mountain watchtower', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: At first the puppy hid beneath a _______, watching Ananya from afar.',
                'description' => $passage1,
                'solution' => 'The passage says: "At first the puppy hid beneath a table".',
                'options' => [
                    ['table', true],
                    ['curtain', false],
                    ['bridge', false],
                    ['staircase', false],
                ],
            ],
            [
                'name' => 'True or False: The puppy barked aggressively all afternoon and refused to come near Ananya by dinner.',
                'description' => $passage1,
                'solution' => 'False. It hid quietly at first and crept forward to sniff her hand by dinner.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'What did a late-afternoon breeze carry across the promenade, and what flickered on along the shore?',
                'description' => $passage2,
                'solution' => 'The breeze carried cool sea mist across the promenade as streetlights flickered on along the shore.',
                'options' => [
                    ['Cool sea mist; streetlights flickered on along the shore', true],
                    ['Heavy hailstones; bonfires blazed on the rooftops', false],
                    ['Dry desert dust; ship horns blared nonstop', false],
                    ['Thick factory smoke; neon signs blinked out', false],
                ],
            ],
            [
                'name' => 'What did the mist do for a few quiet minutes before drifting inland?',
                'description' => $passage2,
                'solution' => 'It softened the distant piers and fishing boats before drifting inland over the rooftops.',
                'options' => [
                    ['Softened the distant piers and fishing boats before drifting inland over the rooftops', true],
                    ['Froze the fishing boats to the wooden piers', false],
                    ['Blocked every streetlight and ended the breeze immediately', false],
                    ['Turned the promenade into a muddy stream', false],
                ],
            ],
            [
                'name' => 'What did Arun admire as he walked beside the water?',
                'description' => $passage2,
                'solution' => 'Arun admired how nature could shift a scene so effortlessly.',
                'options' => [
                    ['How nature could shift a scene so effortlessly', true],
                    ['How fast cars sped across the promenade', false],
                    ['How loud the fishing market sounded at noon', false],
                    ['How tall the concrete bridges had grown', false],
                ],
            ],
            [
                'name' => 'When did the sea mist cross the promenade?',
                'description' => $passage2,
                'solution' => 'It crossed in the late afternoon, carried by a late-afternoon breeze.',
                'options' => [
                    ['Late afternoon', true],
                    ['Midday', false],
                    ['Midnight', false],
                    ['Early morning before dawn', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: What is the central idea of this passage?',
                'description' => $passage2,
                'solution' => 'Evening sea mist gently transforms coastal scenery before moving inland.',
                'options' => [
                    ['Evening sea mist gently transforms coastal scenery before moving inland', true],
                    ['Streetlights stay off during late afternoon', false],
                    ['Fishing boats never float near piers', false],
                ],
            ],
            [
                'name' => 'True or False: The mist stayed frozen over the sea all night without moving inland.',
                'description' => $passage2,
                'solution' => 'False. After a few quiet minutes, it drifted inland over the rooftops.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section B — Vocabulary, Idioms & Quantity Phrases (Q13-Q20)
            [
                'name' => 'Match "provoking" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Vocabulary, Idioms & Quantity Phrases)',
                'solution' => '"Provoking" means causing anger or another strong reaction.',
                'options' => [
                    ['causing anger or another strong reaction', true],
                    ['calm and soothing', false],
                    ['quiet and indifferent', false],
                    ['gentle and forgiving', false],
                ],
            ],
            [
                'name' => 'Match "appalling spectacle" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Vocabulary, Idioms & Quantity Phrases)',
                'solution' => '"Appalling spectacle" means a shocking or distressing scene.',
                'options' => [
                    ['a shocking or distressing scene', true],
                    ['a joyful festival', false],
                    ['a quiet afternoon walk', false],
                    ['a delicious coastal meal', false],
                ],
            ],
            [
                'name' => 'Match "infuriated" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Vocabulary, Idioms & Quantity Phrases)',
                'solution' => '"Infuriated" means very angry.',
                'options' => [
                    ['very angry', true],
                    ['mildly amused', false],
                    ['deeply sleepy', false],
                    ['pleasantly surprised', false],
                ],
            ],
            [
                'name' => 'Match "took her into my confidence" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Vocabulary, Idioms & Quantity Phrases)',
                'solution' => 'To take someone into your confidence means to share private experiences or secrets with them.',
                'options' => [
                    ['shared private experiences or secrets with her', true],
                    ['argued loudly with her', false],
                    ['ignored her request completely', false],
                    ['asked her to leave the room', false],
                ],
            ],
            [
                'name' => 'Match "engrossed" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Vocabulary, Idioms & Quantity Phrases)',
                'solution' => '"Engrossed" means completely absorbed or occupied in something.',
                'options' => [
                    ['completely absorbed or occupied in something', true],
                    ['bored and sleepy', false],
                    ['hurried and careless', false],
                    ['afraid to step outside', false],
                ],
            ],
            [
                'name' => 'Match "ambush" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Vocabulary, Idioms & Quantity Phrases)',
                'solution' => '"Ambush" means to attack suddenly from a hidden position.',
                'options' => [
                    ['attack suddenly from a hidden position', true],
                    ['walk in a straight line', false],
                    ['greet a guest politely', false],
                    ['sleep under a shade tree', false],
                ],
            ],
            [
                'name' => 'Fill in with the right quantity phrase: Can you give me _______ clay, please?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Vocabulary, Idioms & Quantity Phrases)',
                'solution' => 'The natural collocation is "a lump of clay".',
                'options' => [
                    ['a lump of', true],
                    ['a bunch of', false],
                    ['a cloud of', false],
                    ['a gust of', false],
                ],
            ],
            [
                'name' => 'Fill in with the right quantity phrase: The _______ information you gave was very useful.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Vocabulary, Idioms & Quantity Phrases)',
                'solution' => 'The natural collocation is "a piece of information" (or "bit of information").',
                'options' => [
                    ['piece of', true],
                    ['bunch of', false],
                    ['cloud of', false],
                    ['lump of', false],
                ],
            ],

            // Section B — 'Would' vs. 'Used To' & Noun Modifiers (Q21-Q28)
            [
                'name' => 'Choose would / used to for a past city situation: Till the 1980s, Shanghai _______ have very dirty streets.',
                'description' => "SECTION B – GRAMMAR & VOCABULARY ('Would' vs. 'Used To' & Noun Modifiers)",
                'solution' => '"Used to" describes a past situation or state.',
                'options' => [
                    ['used to', true],
                    ['would', false],
                ],
            ],
            [
                'name' => 'Choose would / used to for a repeated past holiday action: My uncle _______ spend his holidays by the sea.',
                'description' => "SECTION B – GRAMMAR & VOCABULARY ('Would' vs. 'Used To' & Noun Modifiers)",
                'solution' => '"Would" expresses a repeated past action.',
                'options' => [
                    ['would', true],
                    ['used to', false],
                ],
            ],
            [
                'name' => 'Choose would / used to for a past fondness/state: Emperor Akbar _______ be fond of musical evenings.',
                'description' => "SECTION B – GRAMMAR & VOCABULARY ('Would' vs. 'Used To' & Noun Modifiers)",
                'solution' => '"Used to" is used with stative expressions like "be fond of".',
                'options' => [
                    ['used to', true],
                    ['would', false],
                ],
            ],
            [
                'name' => 'Identify the modifier type in "The iron railings":',
                'description' => "SECTION B – GRAMMAR & VOCABULARY ('Would' vs. 'Used To' & Noun Modifiers)",
                'solution' => '"Iron" is a common noun modifying "railings" (noun modifier).',
                'options' => [
                    ['noun modifier', true],
                    ['proper noun modifier', false],
                    ['adverb modifier', false],
                    ['verb modifier', false],
                ],
            ],
            [
                'name' => 'Identify the modifier type in "The London streets":',
                'description' => "SECTION B – GRAMMAR & VOCABULARY ('Would' vs. 'Used To' & Noun Modifiers)",
                'solution' => '"London" is a proper noun modifying "streets" (proper noun modifier).',
                'options' => [
                    ['proper noun modifier', true],
                    ['noun modifier', false],
                    ['pronoun modifier', false],
                    ['interjection', false],
                ],
            ],
            [
                'name' => 'Identify the modifier type in "A four-footed soccer player":',
                'description' => "SECTION B – GRAMMAR & VOCABULARY ('Would' vs. 'Used To' & Noun Modifiers)",
                'solution' => '"Four-footed" is a compound adjective phrase and "soccer" is a noun modifier.',
                'options' => [
                    ['compound/adjective phrase + noun modifier', true],
                    ['proper noun only', false],
                    ['adverb clause', false],
                    ['prepositional phrase', false],
                ],
            ],
            [
                'name' => 'Match "a pool of" with a suitable noun:',
                'description' => "SECTION B – GRAMMAR & VOCABULARY ('Would' vs. 'Used To' & Noun Modifiers)",
                'solution' => 'From the given options, the natural collocation is "a pool of blood".',
                'options' => [
                    ['blood', true],
                    ['snow', false],
                    ['wind', false],
                ],
            ],
            [
                'name' => 'Match "a pot of" with a suitable noun:',
                'description' => "SECTION B – GRAMMAR & VOCABULARY ('Would' vs. 'Used To' & Noun Modifiers)",
                'solution' => 'The natural collocation is "a pot of gold".',
                'options' => [
                    ['gold', true],
                    ['wind', false],
                    ['smoke', false],
                ],
            ],

            // Section B — Unit Knowledge & Poetic Devices Checks (Q29-Q42)
            [
                'name' => 'In "Mijbil the Otter", why did Maxwell have trouble booking a telephone call in Basra, and how did he finally get Mij?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => 'The call needed 24 hours\' notice, then the line was out of order, closed for a religious holiday, and broke down; five days later mail arrived with two Arabs and a squirming sack with a note from his friend.',
                'options' => [
                    ['Needed 24 hours\' notice, line failed, holiday closure, breakdown; five days later two Arabs brought a squirming sack with his friend\'s note', true],
                    ['He lost his phone in the sea; a sailor mailed the otter inside a glass jar', false],
                    ['The post office refused to deliver any letters; Maxwell caught Mij in a London park', false],
                    ['The call went through immediately; Mij arrived by train the same evening', false],
                ],
            ],
            [
                'name' => "What did Maxwell notice about Mij's attitude toward water, and how did he describe Mij's body when he first emerged from the sack?",
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => 'Water must be kept on the move and splashed; Mij resembled a small medievally-conceived dragon coated in symmetrical pointed scales of mud armour with soft velvet fur underneath.',
                'options' => [
                    ['Water must move and be splashed; he looked like a tiny medieval dragon in mud-scale armour with velvet fur beneath', true],
                    ['He avoided water completely; he looked like a spotless white swan with glossy feathers', false],
                    ['He preferred frozen ice blocks; he resembled a plump tortoise with a hard striped shell', false],
                    ['He drank only warm milk; he resembled a sleek silver fish without legs', false],
                ],
            ],
            [
                'name' => 'Why did Maxwell dread transporting Mij to England, and what happened to the box before the flight?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => 'The British airline wouldn\'t fly animals, another required a box under eighteen inches square, and Mij tore the lining to shreds leaving blood around the lid.',
                'options' => [
                    ['British airline barred animals, another demanded a box under 18 inches square; Mij tore the lining leaving blood around the lid', true],
                    ['Aeroplanes banned luggage; Mij slept peacefully inside a woven basket', false],
                    ['The airport lost Maxwell\'s ticket; Mij happily hopped onto the baggage belt', false],
                    ['The weather turned icy; Mij painted the box with wet mud', false],
                ],
            ],
            [
                'name' => 'What happened after Maxwell returned to his seat in the aeroplane, and what guesses did Londoners make about Mij later?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => 'Mij chittered in recognition, bounded onto his knee, and nuzzled his face and neck; Londoners guessed baby seal, squirrel, walrus, hippo, beaver, bear cub, leopard without spots, or brontosaur.',
                'options' => [
                    ['Mij chittered, bounded onto his knee, and nuzzled him; Londoners guessed seal, squirrel, walrus, hippo, beaver, bear cub, or brontosaur', true],
                    ['Mij stayed hidden under the seat; every Londoner recognised him instantly as Maxwell\'s otter', false],
                    ['Mij barked loudly at the pilot; Londoners mistook him for a stray poodle', false],
                    ['Mij refused to return to Maxwell; passengers carried him home in a taxi', false],
                ],
            ],
            [
                'name' => 'What does Maxwell mean when he says otters belong to the Mustellines, and which other animals share that group?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => 'Mustellines are a small group of animals including the badger, mongoose, weasel, stoat, and mink.',
                'options' => [
                    ['A small group of animals including the badger, mongoose, weasel, stoat, and mink', true],
                    ['A family of large marine whales including dolphins and porpoises', false],
                    ['A flock of migratory water birds including ducks, geese, and swans', false],
                    ['A group of climbing primates including lemurs and monkeys', false],
                ],
            ],
            [
                'name' => 'What are "compulsive habits", and what examples does Maxwell give for schoolchildren and for Mij?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => 'Compulsive habits are impossible to control: schoolchildren step on paving blocks or touch every seventh railing upright; Mij galloped along the low school wall on the way home.',
                'options' => [
                    ['Habits impossible to control: children stepping on paving blocks or touching railings; Mij galloping along the low school wall', true],
                    ['Optional weekend hobbies like painting landscapes and baking bread', false],
                    ['Rules enforced strictly by the headmaster during morning assembly', false],
                    ['Exercises doctors prescribe after a long flight', false],
                ],
            ],
            [
                'name' => 'In "Fog", what does "it" in line 3 refer to, and what three cat-like qualities does Sandburg give the fog?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => '"It" refers to the fog; it arrives on little cat feet, sits looking over harbour and city on silent haunches, and then moves on.',
                'options' => [
                    ['The fog; arriving on little cat feet, sitting on silent haunches watching harbour and city, and moving on', true],
                    ['The wind; roaring loudly, knocking down trees, and freezing the harbour', false],
                    ['The sun; rising bright red, scorching rooftops, and sinking fast', false],
                    ['A ship; blowing its horn, docking slowly, and unloading cargo', false],
                ],
            ],
            [
                'name' => 'In the metaphor table for "Fog", how is a storm compared to a tiger?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => 'A storm is compared to a tiger because it pounces over the fields and growls.',
                'options' => [
                    ['It pounces over the fields and growls', true],
                    ['It sleeps silently inside a basket', false],
                    ['It flutters gently like a butterfly', false],
                    ['It chirps cheerfully on a branch', false],
                ],
            ],
            [
                'name' => 'What does "flick" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => '"Flick" means a quick, light movement.',
                'options' => [
                    ['a quick, light movement', true],
                    ['a heavy blow', false],
                    ['a slow crawl', false],
                    ['a loud scream', false],
                ],
            ],
            [
                'name' => 'What does "portly" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => '"Portly" means stout or well-built.',
                'options' => [
                    ['stout or well-built', true],
                    ['thin and frail', false],
                    ['tall and narrow', false],
                    ['shy and timid', false],
                ],
            ],
            [
                'name' => 'What does "terrapin shell" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => 'A terrapin shell is the shell of a small turtle found in North America.',
                'options' => [
                    ['the shell of a small turtle found in North America', true],
                    ['a seashell', false],
                    ['a coconut husk', false],
                    ['a hollow bird egg', false],
                ],
            ],
            [
                'name' => 'What does "upright" mean in the text?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => '"Upright" means placed straight up—such as an iron railing bar.',
                'options' => [
                    ['placed straight up—such as an iron railing bar', true],
                    ['lying flat', false],
                    ['bent in a circle', false],
                    ['buried underground', false],
                ],
            ],
            [
                'name' => 'What does "distraction" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => '"Distraction" means something that takes away one\'s attention.',
                'options' => [
                    ['something that takes away one\'s attention', true],
                    ['a helpful guide', false],
                    ['a silent promise', false],
                    ['a clear explanation', false],
                ],
            ],
            [
                'name' => 'What does "barrage of conjectural questions" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => 'A barrage of conjectural questions is a stream of questions filled with guesses.',
                'options' => [
                    ['a stream of questions filled with guesses', true],
                    ['silent applause', false],
                    ['a list of proven facts', false],
                    ['a written travel permit', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'Loved Pet or Person Sketch: Which option best describes how someone or an animal acts, plays, and shows affection?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Sketch, Poem, Grammar, Imagery & Reflection)',
                'solution' => 'A good sketch combines lively action, playfulness, and clear signs of affection.',
                'options' => [
                    ['Each morning she leaps beside my shoes, nudges a soft ball across the mat, and rests her chin warmly on my knee to greet me.', true],
                    ['She is here today. That is all I know.', false],
                    ['A sketch is a drawing made with a pencil.', false],
                    ['Nothing notable ever happens at home.', false],
                ],
            ],
            [
                'name' => 'Storm Poem with Animal Imagery: Which lines best describe a storm as a wild creature—its roar, sudden rush, and quiet aftermath?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Sketch, Poem, Grammar, Imagery & Reflection)',
                'solution' => 'Effective imagery turns the storm into a wild creature that roars, rushes, and then grows quiet.',
                'options' => [
                    ['A tiger leaps across dark hills, roaring through bent pines; in a rush it strikes, then pads away leaving stillness behind.', true],
                    ['Rainfall measurements are recorded in millimetres each evening.', false],
                    ['Close the windows whenever strong winds are forecast.', false],
                    ['Clouds form when water vapour condenses high in the air.', false],
                ],
            ],
            [
                'name' => "Past Habits vs. States: Which option accurately contrasts 'used to' and 'would' when talking about childhood or past places?",
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Sketch, Poem, Grammar, Imagery & Reflection)',
                'solution' => 'Use "used to" for past states/situations ("used to have") and "would" for repeated actions ("would sit", "would race").',
                'options' => [
                    ['Our village used to have a quiet stone bridge, where we would sit after school and would race paper boats downstream.', true],
                    ['Our village would have a quiet stone bridge, and it would be old and mossy.', false],
                    ['I would believe the moon followed my bicycle every night.', false],
                    ['We used to would walk past the market each morning.', false],
                ],
            ],
            [
                'name' => 'Building Noun Phrases: Which option correctly builds noun phrases using modifiers like invigorating, plump, birthday, or school?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Sketch, Poem, Grammar, Imagery & Reflection)',
                'solution' => 'Examples: "an invigorating morning breeze", "a plump mango", "a birthday present", "a school wall".',
                'options' => [
                    ['an invigorating morning breeze; a plump river otter; a low school wall', true],
                    ['walking quickly away; laughing loudly outside; sleeping silently', false],
                    ['under the bridge; beyond the harbour; over the fence', false],
                    ['while it rained; although we tried; before she left', false],
                ],
            ],
            [
                'name' => 'Non-Count Quantity Expressions: Which option uses phrases like a drop of, a pinch of, a portion of, or sparks of accurately?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Sketch, Poem, Grammar, Imagery & Reflection)',
                'solution' => 'Natural collocations: "a pinch of salt", "a drop of water", "sparks of curiosity".',
                'options' => [
                    ['She added a pinch of salt, wiped a drop of rain off the glass, and watched sparks of curiosity light up the room.', true],
                    ['He poured a pinch of thunder and baked a drop of gravel.', false],
                    ['They bought a pool of salt and a lump of sunshine.', false],
                    ['She gathered a portion of wind and sparks of soup.', false],
                ],
            ],
            [
                'name' => 'Life with Mijbil: Which option best summarises why Mijbil was an unusual, lively, and endearing companion for Gavin Maxwell?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Sketch, Poem, Grammar, Imagery & Reflection)',
                'solution' => 'Mijbil combined intelligence, endless water play, invented games, and affectionate loyalty.',
                'options' => [
                    ['Mijbil was endlessly curious, loved splashing water and inventing games, yet eagerly nuzzled Maxwell with loyal affection.', true],
                    ['Mijbil stayed silent inside a crate and never interacted with Maxwell.', false],
                    ['Mijbil disliked movement and refused to leave the flat.', false],
                    ['Mijbil behaved exactly like a trained guard dog on a strict timetable.', false],
                ],
            ],
            [
                'name' => 'Wild Animals & Captivity: Which option thoughtfully reflects what an animal misses away from its natural habitat or on a leash?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Sketch, Poem, Grammar, Imagery & Reflection)',
                'solution' => 'Away from the wild, animals lose open rivers, freedom to roam, natural social bonds, and instinctive hunting or play.',
                'options' => [
                    ['Away from its habitat, a wild animal loses open waters, freedom to roam, natural companions, and space for its instincts.', true],
                    ['Wild animals prefer tiny concrete rooms and leashes over rivers and forests.', false],
                    ['Living in a crate provides everything a curious creature could ever want.', false],
                    ['Habitats make no difference as long as there is a television nearby.', false],
                ],
            ],
            [
                'name' => 'Free Verse & Imagery in "Fog": Which option best explains how short lines and quiet imagery shape the effect of Carl Sandburg\'s poem?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Sketch, Poem, Grammar, Imagery & Reflection)',
                'solution' => 'Brief free-verse lines and soft cat imagery slow the pace, mirroring how quietly fog arrives, rests, and drifts away.',
                'options' => [
                    ['Short free-verse lines and hushed cat imagery slow the reader\'s pace, mirroring the fog\'s silent arrival, pause, and departure.', true],
                    ['Long rhyming stanzas imitate loud traffic horns across the harbour.', false],
                    ['Rigid metre and exclamation marks show a violent storm uprooting trees.', false],
                    ['Footnotes and statistics turn the poem into a weather textbook entry.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Mijbil the Otter, Assessment-1',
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
