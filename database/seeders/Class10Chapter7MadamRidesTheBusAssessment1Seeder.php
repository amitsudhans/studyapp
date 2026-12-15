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

class Class10Chapter7MadamRidesTheBusAssessment1Seeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("Madam Rides the Bus, Assessment-1") under CBSE/NCERT -> Class 10 -> English -> Chapter 7: Madam Rides the Bus.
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
                'name' => 'Chapter 7: Madam Rides the Bus',
                'subject_id' => $subject->id,
                'standard_id' => $standard->id,
            ],
            ['syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (Questions 1–6)\n"
            .'For months Aarav watched the morning ferry cross the backwaters from the low wall beside his house, wondering what lay at the landing on the far bank. '
            .'After saving small allowances and waiting until his family rested after lunch, he boarded with a single ticket in hand. '
            .'Stepping onto the bustling pier and watching boats unload fresh catches gave him a lively sense of the wider world.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'In a bright story for children, a timid tortoise kept to the quiet corner of a sunny garden while fast hares raced across the lawn. '
            .'When a sudden hailstorm rattled the shutters, the hares scrambled for cover, whereas the tortoise tucked neatly inside its sturdy shell. '
            .'Once the storm passed, the little tortoise stepped out unharmed into the cool air.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'Where did Aarav watch the morning ferry cross from, and what did he wonder?',
                'description' => $passage1,
                'solution' => 'He watched from the low wall beside his house, wondering what lay at the landing on the far bank.',
                'options' => [
                    ['From the low wall beside his house; what lay at the landing on the far bank', true],
                    ['From the top of a lighthouse; how deep the ocean trench was', false],
                    ['From inside a bus window; who owned the nearest orchard', false],
                    ['From the railway platform; when the night train would arrive', false],
                ],
            ],
            [
                'name' => 'When did he board the ferry, and what did he have in hand?',
                'description' => $passage1,
                'solution' => 'After saving small allowances and waiting until his family rested after lunch, he boarded with a single ticket in hand.',
                'options' => [
                    ['After lunch while his family rested; a single ticket in hand', true],
                    ['Before dawn in the rain; a bag of dried fish', false],
                    ['At midnight during a storm; a brass lantern', false],
                    ['On Sunday morning; two spare oars', false],
                ],
            ],
            [
                'name' => 'What gave him a lively sense of the wider world?',
                'description' => $passage1,
                'solution' => 'Stepping onto the bustling pier and watching boats unload fresh catches gave him a lively sense of the wider world.',
                'options' => [
                    ['Stepping onto the bustling pier and watching boats unload fresh catches', true],
                    ['Reading an old map locked inside a wooden chest', false],
                    ['Staying beside the low wall all afternoon', false],
                    ['Listening to rain patter against the roof tiles', false],
                ],
            ],
            [
                'name' => 'What kind of water body did the ferry cross?',
                'description' => $passage1,
                'solution' => 'The opening sentence states: "the morning ferry cross the backwaters".',
                'options' => [
                    ['The backwaters', true],
                    ['A glacial lake', false],
                    ['A desert oasis', false],
                    ['A rocky waterfall', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: After saving small allowances and waiting until his family rested after lunch, he boarded with a single _______ in hand.',
                'description' => $passage1,
                'solution' => 'The passage says: "he boarded with a single ticket in hand".',
                'options' => [
                    ['ticket', true],
                    ['compass', false],
                    ['umbrella', false],
                    ['lantern', false],
                ],
            ],
            [
                'name' => 'True or False: Aarav boarded the ferry without a ticket while his family was wide awake watching him.',
                'description' => $passage1,
                'solution' => 'False. He boarded with a single ticket in hand while his family rested after lunch.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'Where did the timid tortoise keep to, and what did fast hares do across the lawn?',
                'description' => $passage2,
                'solution' => 'The tortoise kept to the quiet corner of a sunny garden while fast hares raced across the lawn.',
                'options' => [
                    ['The quiet corner of a sunny garden; fast hares raced across the lawn', true],
                    ['The middle of a deep pond; fast hares slept under bushes', false],
                    ['The top of a stone wall; fast hares dug tunnels near the gate', false],
                    ['Inside a wooden barn; fast hares guarded the doorway', false],
                ],
            ],
            [
                'name' => 'What happened when a sudden hailstorm rattled the shutters?',
                'description' => $passage2,
                'solution' => 'The hares scrambled for cover, whereas the tortoise tucked neatly inside its sturdy shell.',
                'options' => [
                    ['The hares scrambled for cover, while the tortoise tucked neatly inside its sturdy shell', true],
                    ['The hares stood proudly in the open, while the tortoise fled into the barn', false],
                    ['Everyone laughed at the hailstones and kept racing across the lawn', false],
                    ['The tortoise lost its shell and hid behind the hares', false],
                ],
            ],
            [
                'name' => 'What did the little tortoise do once the storm passed?',
                'description' => $passage2,
                'solution' => 'It stepped out unharmed into the cool air.',
                'options' => [
                    ['Stepped out unharmed into the cool air', true],
                    ['Refused to leave its shell for the rest of the summer', false],
                    ['Ran away from the garden forever', false],
                    ['Fell fast asleep beneath the shutters', false],
                ],
            ],
            [
                'name' => 'What kind of weather rattled the shutters?',
                'description' => $passage2,
                'solution' => 'The passage says: "a sudden hailstorm rattled the shutters".',
                'options' => [
                    ['A sudden hailstorm', true],
                    ['A gentle spring drizzle', false],
                    ['A warm summer breeze', false],
                    ['A thick winter fog', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: What is the central theme of this passage?',
                'description' => $passage2,
                'solution' => 'The passage shows that quiet readiness and steady temperament can outlast sudden commotion.',
                'options' => [
                    ['Quiet readiness and steady temperament can outlast sudden commotion', true],
                    ['Hailstorms last for several months in sunny gardens', false],
                    ['Tortoises run faster than hares across lawns', false],
                ],
            ],
            [
                'name' => 'True or False: The tortoise was hurt during the hailstorm because it had no shell.',
                'description' => $passage2,
                'solution' => 'False. It tucked neatly inside its sturdy shell and stepped out unharmed.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section B — Vocabulary, Idioms & Expressions (Q13-Q20)
            [
                'name' => 'Match "a set of passengers" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Vocabulary, Idioms & Expressions)',
                'solution' => '"A set of passengers" means a group of people travelling together on a vehicle.',
                'options' => [
                    ['a group of people travelling together on a vehicle', true],
                    ['bus stop shelter', false],
                    ['a row of empty benches', false],
                    ['a stack of bus tickets', false],
                ],
            ],
            [
                'name' => 'Match "a roar and a rattle" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Vocabulary, Idioms & Expressions)',
                'solution' => '"A roar and a rattle" means loud engine noise and shaking movement.',
                'options' => [
                    ['loud engine noise and shaking movement', true],
                    ['complete silence', false],
                    ['soft whispering in a hall', false],
                    ['gentle lapping of waves', false],
                ],
            ],
            [
                'name' => 'Match "slowing down to a crawl" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Vocabulary, Idioms & Expressions)',
                'solution' => '"Slowing down to a crawl" means moving very slowly almost to a stop.',
                'options' => [
                    ['moving very slowly almost to a stop', true],
                    ['speeding up rapidly', false],
                    ['turning around suddenly', false],
                    ['jumping across a ditch', false],
                ],
            ],
            [
                'name' => 'Match "glittering displays" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Vocabulary, Idioms & Expressions)',
                'solution' => '"Glittering displays" means bright, sparkling arrangements of goods.',
                'options' => [
                    ['bright, sparkling arrangements of goods', true],
                    ['dark, locked cupboards', false],
                    ['muddy roadside puddles', false],
                    ['old wooden crates', false],
                ],
            ],
            [
                'name' => 'Match "dampening her enthusiasm" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Vocabulary, Idioms & Expressions)',
                'solution' => '"Dampening her enthusiasm" means reducing or cooling her excitement.',
                'options' => [
                    ['reducing or cooling her excitement', true],
                    ['doubling her cheer', false],
                    ['soaking her umbrella', false],
                    ['speeding up her walk', false],
                ],
            ],
            [
                'name' => 'Match "glued to her seat" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Vocabulary, Idioms & Expressions)',
                'solution' => '"Glued to her seat" means sitting still and unable or unwilling to move away.',
                'options' => [
                    ['sitting still and unable or unwilling to move away', true],
                    ['standing near the door', false],
                    ['running down the aisle', false],
                    ['leaning out the window', false],
                ],
            ],
            [
                'name' => 'Match "a chit of a girl" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Vocabulary, Idioms & Expressions)',
                'solution' => '"A chit of a girl" means a small, young, or slight girl.',
                'options' => [
                    ['a small, young, or slight girl', true],
                    ['a grown-up principal', false],
                    ['a bus driver', false],
                    ['an elderly shopkeeper', false],
                ],
            ],
            [
                'name' => 'Match "unmerciful" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Vocabulary, Idioms & Expressions)',
                'solution' => '"Unmerciful" means without mercy or showing no restraint.',
                'options' => [
                    ['without mercy or showing no restraint', true],
                    ['gently and softly', false],
                    ['shyly and calmly', false],
                    ['kindly and politely', false],
                ],
            ],

            // Section B — Story Details & Poetic Analysis (Q21-Q28)
            [
                'name' => 'In "Madam Rides the Bus", why did Valli stand up on the bus seat at first?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Travel Vocabulary, Idioms & Poetic Terms)',
                'solution' => 'A canvas blind covered the lower part of her window and blocked her view.',
                'options' => [
                    ['A canvas blind covered the lower part of her window and blocked her view', true],
                    ['The wooden seat was too wet from morning rain', false],
                    ['She wanted to hand out tickets to passengers', false],
                    ['The conductor asked her to check the roof luggage', false],
                ],
            ],
            [
                'name' => 'How did Valli react when an elderly man told her not to stand like a child, and when an elderly woman asked if she was travelling alone?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Travel Vocabulary, Idioms & Poetic Terms)',
                'solution' => 'She answered haughtily that she had paid her thirty paise like everyone else and wasn\'t a child; she answered curtly to the elderly woman.',
                'options' => [
                    ['Answered haughtily to the man that she paid thirty paise and wasn\'t a child; answered curtly to the woman', true],
                    ['Burst into tears and asked the man to hold her hand', false],
                    ['Apologised meekly and sat on the floor of the aisle', false],
                    ['Refused to speak and stepped off the bus immediately', false],
                ],
            ],
            [
                'name' => 'What sights did Valli see along the narrow canal road and later in the town?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Travel Vocabulary, Idioms & Poetic Terms)',
                'solution' => 'She saw the canal, palm trees, grassland, mountains, blue sky, green fields; later a railroad crossing, rushing train, thoroughfare, bright shops, and crowds.',
                'options' => [
                    ['Canal, palms, grassland, mountains, fields; later a railroad crossing, rushing train, bright shops, and crowds', true],
                    ['Snowy glaciers, polar bears, and empty frozen lakes', false],
                    ['Desert dunes, stone pyramids, and camel caravans', false],
                    ['Only the inside curtain of her window for the whole trip', false],
                ],
            ],
            [
                'name' => 'How did the conductor treat Valli throughout the journey?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Travel Vocabulary, Idioms & Poetic Terms)',
                'solution' => 'As a jolly, friendly person who joked with her, called her "madam", smiled at her spirit, and welcomed her to ride again with her fare.',
                'options' => [
                    ['As a jolly, friendly person who joked, called her "madam", smiled at her spirit, and welcomed her back', true],
                    ['Rudely scolded her and ordered her off the bus at the first stop', false],
                    ['Ignored her completely and never collected her fare', false],
                    ['Insisted she stand behind the driver for the entire ride', false],
                ],
            ],
            [
                'name' => 'In "The Tale of Custard the Dragon", how does Ogden Nash describe Custard\'s physical appearance in Stanza 3?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Travel Vocabulary, Idioms & Poetic Terms)',
                'solution' => 'Big sharp teeth, spikes on top, scales underneath, mouth like a fireplace, chimney for a nose, and daggers on his toes.',
                'options' => [
                    ['Big sharp teeth, spikes on top, scales underneath, fireplace mouth, chimney nose, and daggers on his toes', true],
                    ['Soft white fur, tiny pink ears, floppy paws, and a ribbon around his neck', false],
                    ['Golden feathers, curved beak, webbed feet, and bright blue wings', false],
                    ['Smooth green shell, stubby legs, and no teeth at all', false],
                ],
            ],
            [
                'name' => 'How did Custard attack the pirate in the poem?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Travel Vocabulary, Idioms & Poetic Terms)',
                'solution' => 'He jumped up snorting like an engine, clashed his tail like irons in a dungeon, went at him like a robin at a worm, and gobbled him every bit.',
                'options' => [
                    ['Snorted like an engine, clashed his tail with a clatter and clank, pounced like a robin at a worm, and gobbled him', true],
                    ['Ran behind the little white house and shouted for Ink and Blink', false],
                    ['Politely offered the pirate a cup of tea in his cage', false],
                    ['Hid underneath Belinda\'s wagon until morning arrived', false],
                ],
            ],
            [
                'name' => 'What happens at the very end of "The Tale of Custard the Dragon"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Travel Vocabulary, Idioms & Poetic Terms)',
                'solution' => 'Belinda still lives in her little white house; she and the other pets still boast of bravery while Custard still cries for a nice safe cage.',
                'options' => [
                    ['Belinda and the pets still boast of bravery in their white house, while Custard still cries for a nice safe cage', true],
                    ['Custard moves away to become king of the pirates', false],
                    ['Mustard apologises humbly and gives up boasting forever', false],
                    ['Ink, Blink, and Mustard stay locked inside Custard\'s cage', false],
                ],
            ],
            [
                'name' => 'Is "The Tale of Custard the Dragon" serious or light-hearted, and why?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Travel Vocabulary, Idioms & Poetic Terms)',
                'solution' => 'It is light-hearted and humorous, using playful rhymes, silly words like "realio, trulio", and ironic contrasts between boasting and real action.',
                'options' => [
                    ['Light-hearted and humorous, using playful rhymes, silly words like "realio, trulio", and ironic contrasts', true],
                    ['Tragic and solemn, ending with the destruction of the house', false],
                    ['Strictly factual, reporting historical pirate battles', false],
                    ['Completely unrhymed, written as formal prose', false],
                ],
            ],

            // Section B — Unit Knowledge & Poetic Devices Checks (Q29-Q42)
            [
                'name' => 'What did Valli do when her friends who rode the bus described the town sights?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => 'She felt too jealous to listen and shouted "Proud! proud!" as a slang expression of disapproval.',
                'options' => [
                    ['Felt too jealous to listen and shouted "Proud! proud!" as a slang expression of disapproval', true],
                    ['Clapped eagerly and asked them for bus tickets', false],
                    ['Cried loudly and ran away to her aunt\'s house', false],
                    ['Gave them all her saved coins as a gift', false],
                ],
            ],
            [
                'name' => 'How did Valli manage to slip out of the house without her mother knowing?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => 'She took advantage of her mother\'s afternoon nap from about one to four o\'clock.',
                'options' => [
                    ['She used her mother\'s afternoon nap from about one to four o\'clock', true],
                    ['She climbed down the garden wall at midnight', false],
                    ['She asked her aunt to distract her mother at the market', false],
                    ['She told her mother she was going to the coastal museum', false],
                ],
            ],
            [
                'name' => 'What happened at three-forty when Valli returned home and met her mother and her aunt from South Street?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => 'Her aunt called her a "chit of a girl" poking her nose into adult talk, while Valli smiled to herself as they kept chatting.',
                'options' => [
                    ['Her aunt called her a "chit of a girl" poking her nose into talk, while Valli smiled to herself', true],
                    ['Her mother grounded her immediately for missing lunch', false],
                    ['Her aunt offered her sixty paise for another bus ride', false],
                    ['Both adults asked her to describe every shop in town', false],
                ],
            ],
            [
                'name' => 'What does the opening note of "Madam Rides the Bus" say about Valli\'s journey?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => 'It is an eight-year-old girl\'s first bus journey outside her village and her introduction to the mystery of life and death.',
                'options' => [
                    ['An eight-year-old girl\'s first bus journey outside her village and her introduction to life and death', true],
                    ['A teenager\'s voyage across the ocean on a cargo ship', false],
                    ['A historical essay on the invention of public buses', false],
                    ['A comedy about a conductor losing his ticket punch', false],
                ],
            ],
            [
                'name' => 'What does "elaborate" mean in "elaborate games" or "elaborate plans"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => '"Elaborate" means detailed, carefully planned, or complex.',
                'options' => [
                    ['detailed, carefully planned, or complex', true],
                    ['tiny and simple', false],
                    ['careless and rushed', false],
                    ['broken beyond repair', false],
                ],
            ],
            [
                'name' => 'What does "devoured" mean in "Valli devoured everything with her eyes"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => '"Devoured" means took in eagerly or absorbed completely with sight.',
                'options' => [
                    ['took in eagerly or absorbed completely with sight', true],
                    ['chewed up', false],
                    ['ignored silently', false],
                    ['painted quickly', false],
                ],
            ],
            [
                'name' => 'What does "flustered" mean in "if I hadn\'t been flustered"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => '"Flustered" means confused, agitated, or thrown off balance.',
                'options' => [
                    ['confused, agitated, or thrown off balance', true],
                    ['calm and sleepy', false],
                    ['proud and fearless', false],
                    ['cheerful and relaxed', false],
                ],
            ],
            [
                'name' => 'What does "parody" mean in the poem\'s introductory note?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => 'A parody is a humorous or exaggerated imitation of a style or form.',
                'options' => [
                    ['a humorous or exaggerated imitation of a style or form', true],
                    ['a tragic speech', false],
                    ['a scientific textbook', false],
                    ['a silent prayer', false],
                ],
            ],
            [
                'name' => 'Identify the poetic device in "Belinda was as brave as a barrel full of bears":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => 'It uses "as ... as" to make a direct comparison, which is a simile.',
                'options' => [
                    ['simile', true],
                    ['metaphor', false],
                    ['oxymoron', false],
                    ['onomatopoeia', false],
                ],
            ],
            [
                'name' => 'Identify the poetic device in "Mustard was as brave as a tiger in a rage":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => 'It uses "as ... as" to compare Mustard to a tiger, making it a simile.',
                'options' => [
                    ['simile', true],
                    ['alliteration', false],
                    ['irony only', false],
                    ['pun', false],
                ],
            ],
            [
                'name' => 'Identify the poetic device in "Mouth like a fireplace, chimney for a nose":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => '"Mouth like a fireplace" is a simile, and "chimney for a nose" is a metaphor.',
                'options' => [
                    ['simile and metaphor', true],
                    ['onomatopoeia', false],
                    ['oxymoron', false],
                    ['repetition only', false],
                ],
            ],
            [
                'name' => 'What sound words does Ogden Nash use when Custard moves toward the pirate?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => 'Nash uses "clatter", "clank", "jangling", and "snorting" to dramatise Custard\'s attack.',
                'options' => [
                    ['clatter, clank, jangling, snorting', true],
                    ['whisper, hush, purr', false],
                    ['giggle, sigh, hum', false],
                    ['murmur, tiptoe, yawn', false],
                ],
            ],
            [
                'name' => 'What does "chimney" refer to in Stanza 3?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => 'A chimney is a passage or vent for smoke—here humorously comparing Custard\'s nose to a chimney.',
                'options' => [
                    ['a passage or vent for smoke—humorously comparing Custard\'s nose to a chimney', true],
                    ['a brick wall', false],
                    ['a pirate flag', false],
                    ['a wooden wagon wheel', false],
                ],
            ],
            [
                'name' => 'What does "unmerciful" mean in "she tickled him unmerciful"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => '"Unmerciful" means relentlessly or without mercy.',
                'options' => [
                    ['relentlessly or without mercy', true],
                    ['gently', false],
                    ['rarely', false],
                    ['politely', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'Personal Planning or Unforgettable Trip: Which option best describes planning something independently or recalling an unforgettable journey?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Planning, Ballad, Vocab, Poetic Devices & Reflection)',
                'solution' => 'A strong narrative combines careful preparation, sensory impressions, and personal growth.',
                'options' => [
                    ['After saving coins patiently and checking timetables, I boarded alone, took in every new sight, and returned more confident.', true],
                    ['I took a trip and then I came home.', false],
                    ['Trips can be short or long depending on distance.', false],
                    ['Nothing stood out during the ride.', false],
                ],
            ],
            [
                'name' => 'Story Ballad: Which lines best form a short ballad verse with a clear storyline, rhythm, and rhyme?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Planning, Ballad, Vocab, Poetic Devices & Reflection)',
                'solution' => 'A ballad tells a compact story with a steady beat and end rhymes.',
                'options' => [
                    ['The little boat sailed past the pier, where silver waves began to gleam; the captain steered without a fear and followed home the glowing beam.', true],
                    ['Boats carry passengers across water according to schedules.', false],
                    ['Remember to wear a life jacket when boating.', false],
                    ['Piers are built from wood or concrete.', false],
                ],
            ],
            [
                'name' => 'Vocabulary & Idioms from Unit 7: Which option uses expressions like haughtily, curtly, thoroughfare, or glued to her seat accurately?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Planning, Ballad, Vocab, Poetic Devices & Reflection)',
                'solution' => 'Each term fits its context: haughtily (proudly), curtly (briefly/rudely), thoroughfare (busy road), glued to her seat (motionless with shock/fascination).',
                'options' => [
                    ['She replied haughtily to the remark, spoke curtly to the stranger, and sat glued to her seat as the bus entered a busy thoroughfare.', true],
                    ['She smiled haughtily because she felt shy, and slept glued to the roof.', false],
                    ['A thoroughfare is a quiet empty cupboard.', false],
                    ['Speaking curtly means giving a warm ten-minute welcome.', false],
                ],
            ],
            [
                'name' => "Poetic Devices in 'Custard the Dragon': Which option accurately gives examples of simile, humour, or sound imagery from Ogden Nash's poem?",
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Planning, Ballad, Vocab, Poetic Devices & Reflection)',
                'solution' => 'Examples include the simile "as brave as a barrel full of bears", playful coinages like "realio, trulio", and sound words "clatter, clank, jangling".',
                'options' => [
                    ['Similes like "as brave as a barrel full of bears", playful words like "realio, trulio", and sound imagery like "clatter, clank, jangling" energise the verse.', true],
                    ['The poem contains zero similes and no sound words.', false],
                    ['Every line repeats identical scientific terms.', false],
                    ['Nash avoids rhyme entirely to keep the tone bleak.', false],
                ],
            ],
            [
                'name' => 'Road Travel & Safety Reflection: Which option suggests practical ways to make road travel safer and more pleasant for commuters and animals?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Planning, Ballad, Vocab, Poetic Devices & Reflection)',
                'solution' => 'Practical safety combines moderate speeds, safe crossings, alert driving near stray animals, and respectful passenger conduct.',
                'options' => [
                    ['Keeping moderate speeds, building clear crossings, staying alert for stray animals, and practising courtesy make roads safer for everyone.', true],
                    ['Speeding through village lanes reduces travel risks.', false],
                    ['Ignoring horn warnings helps animals rest on highways.', false],
                    ['Road safety rules apply only during heavy rain.', false],
                ],
            ],
            [
                'name' => "Childhood Wonder & Growing Up: Which option best explains how Valli's excitement changed after she saw the cow lying dead by the road?",
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Planning, Ballad, Vocab, Poetic Devices & Reflection)',
                'solution' => 'The joyful sight from the outward ride turned lifeless on the return, dampening her enthusiasm and making her reflect quietly.',
                'options' => [
                    ['Her bright laughter faded into quiet reflection as the sudden death of the lively cow dampened her enthusiasm.', true],
                    ['She grew even more playful and laughed all the way back to her gate.', false],
                    ['She blamed the cow for slowing down the town stall.', false],
                    ['She stopped noticing anything outside the bus window on the way to town.', false],
                ],
            ],
            [
                'name' => 'Conductor & Passenger Interactions: Which option best explains how humorous banter and everyday conversations shape the story?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Planning, Ballad, Vocab, Poetic Devices & Reflection)',
                'solution' => 'Lively banter brings warmth, highlights Valli\'s proud spirit, and keeps the bus journey vivid and relatable.',
                'options' => [
                    ['Playful banter warms the atmosphere, highlights Valli\'s spirited independence, and makes the ordinary bus ride lively and memorable.', true],
                    ['Complete silence between passengers stops the plot from advancing.', false],
                    ['Angry arguments force Valli to abandon her ticket before leaving.', false],
                    ['The conductor refuses to interact with anyone on the route.', false],
                ],
            ],
            [
                'name' => "Appearance vs. Action in 'Custard the Dragon': Which option best contrasts how the characters talk about bravery with how they act when real trouble strikes?",
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Planning, Ballad, Vocab, Poetic Devices & Reflection)',
                'solution' => 'The boastful pets flee when the pirate arrives, while Custard—mocked as timid—acts fearlessly to save everyone.',
                'options' => [
                    ['Belinda, Ink, Blink, and Mustard boast of bravery yet flee from the pirate, while mocked Custard quietly acts with real courage.', true],
                    ['Every character acts exactly as bravely as they boasted before the pirate arrived.', false],
                    ['Custard hides inside his cage while Ink defeats the pirate alone.', false],
                    ['No one talks about bravery anywhere in the poem.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Madam Rides the Bus, Assessment-1',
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
