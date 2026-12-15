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

class Class10Chapter7MadamRidesTheBusSeeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("Madam Rides the Bus, Assessment") under CBSE/NCERT -> Class 10 -> English -> Chapter 7: Madam Rides the Bus.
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
            .'For weeks ten-year-old Kavya saved coins earned from helping her grandfather tend his garden, turning down sweet treats so she could afford a train ticket to the coastal museum. '
            .'When the morning train pulled out of the station, she pressed her nose against the window to watch green fields and small bridges glide past. '
            .'By afternoon she returned home with her notebook full of sketches, feeling older and more sure of herself.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'In a quiet cottage on the edge of a meadow, a small brown terrier was teased by the older farm dogs for barking at shadows. '
            .'One dusk a stray fox crept toward the hen coop, and the bigger dogs bolted into the barn in panic. '
            .'The little terrier stood its ground, barking sharply until the fox turned away into the tall grass.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'How did Kavya save money for her train ticket to the coastal museum?',
                'description' => $passage1,
                'solution' => 'She saved coins earned from helping her grandfather tend his garden and turned down sweet treats.',
                'options' => [
                    ['By earning coins helping her grandfather tend his garden and turning down sweet treats', true],
                    ['By borrowing coins from classmates without telling anyone', false],
                    ['By selling sketches at the railway station every morning', false],
                    ['By finding a purse left on a wooden bridge', false],
                ],
            ],
            [
                'name' => 'What did Kavya do when the morning train pulled out of the station?',
                'description' => $passage1,
                'solution' => 'She pressed her nose against the window to watch green fields and small bridges glide past.',
                'options' => [
                    ['Pressed her nose against the window to watch green fields and small bridges glide past', true],
                    ['Fell asleep immediately and missed the whole journey', false],
                    ['Walked back and forth shouting at the conductor', false],
                    ['Closed the window shutters so she could read indoors', false],
                ],
            ],
            [
                'name' => 'How did she feel when she returned home by afternoon, and what did she bring back?',
                'description' => $passage1,
                'solution' => 'She felt older and more sure of herself, and brought back her notebook full of sketches.',
                'options' => [
                    ['Older and more sure of herself; her notebook full of sketches', true],
                    ['Frightened and exhausted; an empty pocketbook', false],
                    ['Bored and disappointed; a bag of sweet treats', false],
                    ['Angry with her grandfather; a broken compass', false],
                ],
            ],
            [
                'name' => 'Where was the museum located?',
                'description' => $passage1,
                'solution' => 'The passage calls it "the coastal museum".',
                'options' => [
                    ['By the coast (the coastal museum)', true],
                    ['High on a snowy mountain peak', false],
                    ['In the middle of a desert fort', false],
                    ['Beside her grandfather\'s garden shed', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: She turned down sweet treats so she could afford a _______ to the coastal museum.',
                'description' => $passage1,
                'solution' => 'The passage states: "so she could afford a train ticket to the coastal museum".',
                'options' => [
                    ['train ticket', true],
                    ['bicycle bell', false],
                    ['paint box', false],
                    ['bus pass', false],
                ],
            ],
            [
                'name' => 'True or False: Kavya spent all her saved coins on sweets before reaching the station.',
                'description' => $passage1,
                'solution' => 'False. She turned down sweet treats so she could afford the train ticket.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'Where was the quiet cottage located, and why did older farm dogs tease the small terrier?',
                'description' => $passage2,
                'solution' => 'The cottage stood on the edge of a meadow; the older dogs teased the terrier for barking at shadows.',
                'options' => [
                    ['On the edge of a meadow; for barking at shadows', true],
                    ['Inside a busy town market; for refusing to eat meat', false],
                    ['Beside a coastal pier; for chasing seagulls', false],
                    ['At the top of a hill; for sleeping all day', false],
                ],
            ],
            [
                'name' => 'What happened one dusk, and how did the bigger dogs react?',
                'description' => $passage2,
                'solution' => 'A stray fox crept toward the hen coop, and the bigger dogs bolted into the barn in panic.',
                'options' => [
                    ['A stray fox crept toward the hen coop; the bigger dogs bolted into the barn in panic', true],
                    ['A storm blew down the barn; the bigger dogs barked bravely at the clouds', false],
                    ['A farmer arrived with treats; the bigger dogs chased the terrier away', false],
                    ['The hens escaped the coop; the bigger dogs sat peacefully outside', false],
                ],
            ],
            [
                'name' => 'What did the little terrier do until the fox turned away?',
                'description' => $passage2,
                'solution' => 'It stood its ground, barking sharply until the fox turned away into the tall grass.',
                'options' => [
                    ['Stood its ground and barked sharply until the fox turned away into the tall grass', true],
                    ['Followed the bigger dogs into the barn and hid under hay', false],
                    ['Invited the fox politely inside the hen coop', false],
                    ['Closed its eyes and waited silently for morning', false],
                ],
            ],
            [
                'name' => 'When did the stray fox creep toward the hen coop?',
                'description' => $passage2,
                'solution' => 'The passage states: "One dusk a stray fox crept toward the hen coop".',
                'options' => [
                    ['One dusk', true],
                    ['At high noon', false],
                    ['Early in the morning', false],
                    ['During a snowy afternoon', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: What is the main contrast in this passage?',
                'description' => $passage2,
                'solution' => 'The passage contrasts quiet, underestimated courage standing firm when boastful or bigger ones scatter.',
                'options' => [
                    ['Quiet or underestimated courage standing firm when boastful or bigger ones scatter', true],
                    ['Foxes live inside farm barns with terriers', false],
                    ['The little terrier ran away before the fox arrived', false],
                ],
            ],
            [
                'name' => 'True or False: The fox carried off all the hens after the terrier barked.',
                'description' => $passage2,
                'solution' => 'False. The fox turned away into the tall grass because of the terrier\'s sharp barking.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section B — Vocabulary, Idioms & Expressions (Q13-Q20)
            [
                'name' => 'Match "wistfully" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Vocabulary, Idioms & Expressions)',
                'solution' => '"Wistfully" means longingly or with yearning.',
                'options' => [
                    ['longingly or with yearning', true],
                    ['angrily and loudly', false],
                    ['carelessly and fast', false],
                    ['proudly and rudely', false],
                ],
            ],
            [
                'name' => 'Match "discreet questions" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Vocabulary, Idioms & Expressions)',
                'solution' => '"Discreet questions" means careful, tactful questions.',
                'options' => [
                    ['careful, tactful questions', true],
                    ['rude or careless questions', false],
                    ['loud shouting across a room', false],
                    ['unanswered riddles', false],
                ],
            ],
            [
                'name' => 'Match "slack time" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Vocabulary, Idioms & Expressions)',
                'solution' => '"Slack time" means a time when there is not much work or rush.',
                'options' => [
                    ['a time when there is not much work or rush', true],
                    ['peak rush hour', false],
                    ['closing time at midnight', false],
                    ['an emergency halt', false],
                ],
            ],
            [
                'name' => 'Match "haughtily" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Vocabulary, Idioms & Expressions)',
                'solution' => '"Haughtily" means proudly or disdainfully.',
                'options' => [
                    ['proudly or disdainfully', true],
                    ['shyly and softly', false],
                    ['warmly and eagerly', false],
                    ['clumsily and slowly', false],
                ],
            ],
            [
                'name' => 'Match "repulsive" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Vocabulary, Idioms & Expressions)',
                'solution' => '"Repulsive" means causing strong dislike or disgust.',
                'options' => [
                    ['causing strong dislike or disgust', true],
                    ['very attractive', false],
                    ['bright and cheerful', false],
                    ['gentle and quiet', false],
                ],
            ],
            [
                'name' => 'Match "drivel" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Vocabulary, Idioms & Expressions)',
                'solution' => '"Drivel" means silly nonsense.',
                'options' => [
                    ['silly nonsense', true],
                    ['wise advice', false],
                    ['careful planning', false],
                    ['honest feedback', false],
                ],
            ],
            [
                'name' => 'Match "thriftily" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Vocabulary, Idioms & Expressions)',
                'solution' => '"Thriftily" means saving or spending money carefully.',
                'options' => [
                    ['saving or spending money carefully', true],
                    ['wasting money', false],
                    ['losing coins carelessly', false],
                    ['borrowing recklessly', false],
                ],
            ],
            [
                'name' => 'Match "resolutely stifled" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Vocabulary, Idioms & Expressions)',
                'solution' => '"Resolutely stifled" means suppressed or held back with determination.',
                'options' => [
                    ['suppressed or held back with determination', true],
                    ['encouraged loudly', false],
                    ['shared openly with neighbours', false],
                    ['laughed at without pause', false],
                ],
            ],

            // Section B — Travel Vocabulary, Idioms & Poetic Terms (Q21-Q28)
            [
                'name' => 'Match "ventured out" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Travel Vocabulary, Idioms & Poetic Terms)',
                'solution' => '"Ventured out" means went cautiously or courageously into an unfamiliar place.',
                'options' => [
                    ['went cautiously or courageously into an unfamiliar place', true],
                    ['stayed locked indoors', false],
                    ['turned back immediately', false],
                    ['slept through the journey', false],
                ],
            ],
            [
                'name' => 'Match "thoroughfare" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Travel Vocabulary, Idioms & Poetic Terms)',
                'solution' => '"Thoroughfare" means a busy public road or street.',
                'options' => [
                    ['a busy public road or street', true],
                    ['a narrow footpath', false],
                    ['a ticket booth', false],
                    ['a quiet garden pond', false],
                ],
            ],
            [
                'name' => 'Match "merchandise" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Travel Vocabulary, Idioms & Poetic Terms)',
                'solution' => '"Merchandise" means things or goods for sale.',
                'options' => [
                    ['things or goods for sale', true],
                    ['ticket stubs', false],
                    ['bus schedules', false],
                    ['road signs', false],
                ],
            ],
            [
                'name' => 'Match "spreadeagled" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Travel Vocabulary, Idioms & Poetic Terms)',
                'solution' => '"Spreadeagled" means spread out wide, with arms/legs stretched out.',
                'options' => [
                    ['spread out wide, with arms/legs stretched out', true],
                    ['folded neatly', false],
                    ['standing tightly together', false],
                    ['hidden behind a wall', false],
                ],
            ],
            [
                'name' => 'Match "haunted" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Travel Vocabulary, Idioms & Poetic Terms)',
                'solution' => '"Haunted" means returned repeatedly to mind and could not be forgotten.',
                'options' => [
                    ['returned repeatedly to mind and could not be forgotten', true],
                    ['quickly forgotten', false],
                    ['brightly painted', false],
                    ['carefully measured', false],
                ],
            ],
            [
                'name' => 'In "she pokes her nose into our conversation", what does the idiom mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Travel Vocabulary, Idioms & Poetic Terms)',
                'solution' => '"Pokes her nose into" means taking an interest in something that does not concern her.',
                'options' => [
                    ['takes an interest in something that doesn\'t concern her', true],
                    ['speaks politely', false],
                    ['listens silently from afar', false],
                    ['agrees with every suggestion', false],
                ],
            ],
            [
                'name' => 'Match "grog" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Travel Vocabulary, Idioms & Poetic Terms)',
                'solution' => '"Grog" means a drink typically drunk by sailors.',
                'options' => [
                    ['a drink typically drunk by sailors', true],
                    ['a type of sword', false],
                    ['a leather boot', false],
                    ['a wooden mast', false],
                ],
            ],
            [
                'name' => 'Match "gyrate" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Travel Vocabulary, Idioms & Poetic Terms)',
                'solution' => '"Gyrate" means move around in circles.',
                'options' => [
                    ['move around in circles', true],
                    ['stand frozen', false],
                    ['sit in silence', false],
                    ['fall straight down', false],
                ],
            ],

            // Section B — Unit Knowledge & Poetic Devices Checks (Q29-Q42)
            [
                'name' => 'In "Madam Rides the Bus", what was Valli\'s favourite pastime, and how much was the one-way bus fare to the town six miles away?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => 'Her favourite pastime was standing in the front doorway watching the street; the fare was thirty paise each way (sixty paise round trip).',
                'options' => [
                    ['Standing in the front doorway watching the street; thirty paise each way (sixty paise round trip)', true],
                    ['Reading newspapers on the roof; one rupee each way', false],
                    ['Flying kites in the market; ten paise each way', false],
                    ['Sleeping on the veranda; fifty paise each way', false],
                ],
            ],
            [
                'name' => 'Why did Valli refuse the conductor\'s offer of a free cold drink at the town stall?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => 'She did not have enough money of her own to pay and firmly declined a free treat, showing pride and self-respect.',
                'options' => [
                    ['She lacked enough money of her own and firmly declined a free treat, showing pride and self-respect', true],
                    ['She disliked cold drinks and preferred hot soup', false],
                    ['The stall had already closed for the night', false],
                    ['Her mother was waiting right behind the bus', false],
                ],
            ],
            [
                'name' => 'What made Valli laugh until tears came to her eyes on the way to town, and what dampened her joy on the return trip?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => 'A young cow galloping fast in front of the honking bus made her laugh; seeing the same cow lying dead by the roadside dampened her joy.',
                'options' => [
                    ['A young cow galloping in front of the honking bus; seeing that same cow lying dead by the roadside on return', true],
                    ['A clown dancing on the seat; losing her return ticket at the stall', false],
                    ['A dog chasing the wheels; missing the evening bus home', false],
                    ['The conductor dropping his whistle; sudden heavy rainfall', false],
                ],
            ],
            [
                'name' => 'What did Valli mean at the end when she agreed with her mother and aunt about things happening in the world without their full knowledge?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => 'She had just experienced life\'s joy and the sudden shock of death on her secret bus trip without their knowing.',
                'options' => [
                    ['She had just experienced life\'s joy and the sudden shock of death on her secret bus trip without their knowing', true],
                    ['She had bought a new dress in town and hidden it in the cupboard', false],
                    ['She planned to move away to a different city that night', false],
                    ['She disagreed with everything her aunt was saying about the town', false],
                ],
            ],
            [
                'name' => 'In Ogden Nash\'s "The Tale of Custard the Dragon", who are Belinda\'s pets and what names do they have?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => 'Ink (black kitten), Blink (grey mouse), Mustard (yellow dog), and Custard (dragon, rudely called Percival).',
                'options' => [
                    ['Ink (black kitten), Blink (grey mouse), Mustard (yellow dog), and Custard (dragon, rudely called Percival)', true],
                    ['Spot (brown dog), Fluffy (white rabbit), Whiskers (tabby cat), and Rex (parrot)', false],
                    ['Mittens (grey kitten), Pip (goldfish), Bruno (bulldog), and Spike (turtle)', false],
                    ['Shadow (black dog), Squeak (white mouse), Ginger (pony), and Flame (hawk)', false],
                ],
            ],
            [
                'name' => 'How did Belinda and the other pets treat Custard before the pirate arrived, and what did they do when the pirate climbed in?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => 'They teased him as a coward; when the pirate came, Belinda paled, Mustard fled, Ink trickled down, Blink mouseholed, and Custard gobbled the pirate.',
                'options' => [
                    ['Teased him as a coward; when the pirate came, the others hid or fled while Custard jumped up and gobbled the pirate', true],
                    ['Praised him as a hero; when the pirate came, Mustard chased him out while Custard slept', false],
                    ['Ignored him completely; when the pirate came, Ink and Blink defeated him easily', false],
                    ['Kept him outside the house; the pirate left calmly after drinking tea', false],
                ],
            ],
            [
                'name' => 'What did Ink, Blink, and Mustard claim after the danger passed, and how did Custard respond?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => 'They claimed they would have been twice or three times as brave if not flustered/staggered; Custard agreed everyone was braver than him.',
                'options' => [
                    ['They claimed they would have been twice or thrice as brave if not flustered; Custard agreed everyone was braver than him', true],
                    ['They apologised humbly to Custard and built him a golden crown', false],
                    ['They admitted they were terrified forever; Custard boasted loudly all night', false],
                    ['They blamed Belinda for inviting the pirate into the little white house', false],
                ],
            ],
            [
                'name' => 'Identify the poetic device in "Clashed his tail like iron in a dungeon":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => 'It uses "like" to compare the tail\'s clash to iron in a dungeon, making it a simile.',
                'options' => [
                    ['simile', true],
                    ['personification', false],
                    ['oxymoron', false],
                    ['allusion', false],
                ],
            ],
            [
                'name' => 'What does "kindle" mean in the story?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => '"Kindle" means set alight—here, awaken feelings, dreams, or longings.',
                'options' => [
                    ['set alight—here, awaken feelings, dreams, or longings', true],
                    ['put out a fire', false],
                    ['lock a wooden door', false],
                    ['forget an old memory', false],
                ],
            ],
            [
                'name' => 'What does "mimicking" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => '"Mimicking" means copying or imitating someone\'s tone or manner.',
                'options' => [
                    ['copying or imitating someone\'s tone or manner', true],
                    ['praising', false],
                    ['whispering quietly', false],
                    ['ignoring politely', false],
                ],
            ],
            [
                'name' => 'What does "curtly" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => '"Curtly" means briefly and rudely or showing displeasure.',
                'options' => [
                    ['briefly and rudely or showing displeasure', true],
                    ['warmly and politely', false],
                    ['slowly and sleepily', false],
                    ['cheerfully and loudly', false],
                ],
            ],
            [
                'name' => 'What does "gaped" mean in "Valli gaped at everything"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => '"Gaped" means stared in amazement or open-mouthed wonder.',
                'options' => [
                    ['stared in amazement or open-mouthed wonder', true],
                    ['looked away in boredom', false],
                    ['closed her eyes tightly', false],
                    ['frowned at the conductor', false],
                ],
            ],
            [
                'name' => 'What does "ballad" mean in the poem\'s note?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => 'A ballad is a poem or song that tells a story.',
                'options' => [
                    ['a poem or song that tells a story', true],
                    ['a scientific essay', false],
                    ['a list of travel fares', false],
                    ['a dictionary entry', false],
                ],
            ],
            [
                'name' => 'What does "cutlass" mean in the pirate stanza?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => 'A cutlass is a short, curved sword once used by sailors.',
                'options' => [
                    ['a short, curved sword once used by sailors', true],
                    ['a small boat', false],
                    ['a brass compass', false],
                    ['a pirate hat', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'Independent Plan or Unforgettable Journey: Which option best captures a well-planned independent trip with vivid details and reflection?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Journey, Ballad, Vocabulary, Safety & Parody)',
                'solution' => 'An effective account states the careful plan, describes sensory journey details, and reflects on what the experience taught.',
                'options' => [
                    ['After saving coins for weeks, I boarded the morning bus, watched fields glide past, and returned wiser about both joy and sudden loss.', true],
                    ['I went out once and came back home later.', false],
                    ['Bus fares depend on distance and route numbers.', false],
                    ['Nothing interesting ever happens on journeys.', false],
                ],
            ],
            [
                'name' => 'Ballad Writing: Which lines best form a lively narrative ballad verse with rhythm and rhyme about an unlikely hero?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Journey, Ballad, Vocabulary, Safety & Parody)',
                'solution' => 'A ballad uses musical rhythm and rhyme to tell a story of action and character.',
                'options' => [
                    ['The tiny pup stood by the gate, though bigger hounds had fled in fright; he barked aloud and sealed his fate as hero of the quiet night.', true],
                    ['The dog stayed outside because it was Tuesday.', false],
                    ['Always lock your gates after sunset for security.', false],
                    ['A ballad is sometimes longer than two stanzas.', false],
                ],
            ],
            [
                'name' => "Vocabulary from 'Madam Rides the Bus': Which option uses words like wistfully, slack time, thriftily, or haunted accurately?",
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Journey, Ballad, Vocabulary, Safety & Parody)',
                'solution' => 'Each word matches its precise sense: wistfully (longingly), slack time (quiet hours), thriftily (saving carefully), haunted (lingered in mind).',
                'options' => [
                    ['She looked wistfully at the bus, saved thriftily for weeks, travelled during slack time, and the memory haunted her return.', true],
                    ['She laughed wistfully at the joke and spent thriftily by throwing coins away.', false],
                    ['Rush hour is the best slack time for sleeping.', false],
                    ['The song haunted her so she forgot it instantly.', false],
                ],
            ],
            [
                'name' => 'Idioms in Context: Which option uses natural expressions such as pokes her nose or kindle accurately?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Journey, Ballad, Vocabulary, Safety & Parody)',
                'solution' => '"Pokes her nose into" means interfering curiously; "kindle" means awakening a wish or interest.',
                'options' => [
                    ['Their chatter helped kindle her wish to travel, though her aunt always pokes her nose into private plans.', true],
                    ['She pokes her nose when she wants to swim faster.', false],
                    ['They tried to kindle the glass jar until it turned into ice.', false],
                    ['The conductor used slang to paint the bus yellow.', false],
                ],
            ],
            [
                'name' => 'Road Travel & Safety: Which option best reflects road safety, traffic awareness, and protecting animals near roads?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Journey, Ballad, Vocabulary, Safety & Parody)',
                'solution' => 'Responsible road use includes cautious driving, watching for stray animals, slowing near crossings, and obeying signals.',
                'options' => [
                    ['Drivers should slow down in crowded lanes, stay alert for stray animals, and obey traffic signals to prevent tragic accidents.', true],
                    ['Honking louder always clears roads safely at high speed.', false],
                    ['Animals never wander onto highways outside cities.', false],
                    ['Passengers should ignore traffic rules when rushing home.', false],
                ],
            ],
            [
                'name' => "Valli's Determination & Curiosity: Which option best describes how Valli planned her trip carefully and carried herself with spirit on the bus?",
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Journey, Ballad, Vocabulary, Safety & Parody)',
                'solution' => 'Valli gathered fare and timing details discreetly, saved sixty paise, and spoke confidently as a self-respecting passenger.',
                'options' => [
                    ['She gathered fare and time details discreetly, saved sixty paise thriftily, and insisted on being treated as a dignified passenger.', true],
                    ['She guessed the fare blindly and begged the conductor for free rides.', false],
                    ['She hid behind the driver crying for her mother the whole way.', false],
                    ['She refused to look out of the bus window once the trip began.', false],
                ],
            ],
            [
                'name' => 'Knowing vs. Understanding Death: Which option best explains how Valli\'s encounter with the dead cow shifted her mood and deepened her awareness?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Journey, Ballad, Vocabulary, Safety & Parody)',
                'solution' => 'The joyful creature suddenly lying lifeless silenced Valli\'s laughter, turning excitement into sober reflection on life\'s fragility.',
                'options' => [
                    ['Seeing the once-lively cow lifeless silenced her excitement and brought a sober understanding of how fragile life is.', true],
                    ['She laughed even louder on the return trip and forgot the cow completely.', false],
                    ['She decided never to look at bus windows again.', false],
                    ['The conductor refused to let her stay seated after the sight.', false],
                ],
            ],
            [
                'name' => 'Humour & Parody in "Custard the Dragon": Which option best explains why the poem feels light-hearted and playful rather than a serious heroic ballad?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Journey, Ballad, Vocabulary, Safety & Parody)',
                'solution' => 'Playful pet names, invented rhymes (like "mouseholed"), boastful animals fleeing, and a timid dragon saving the day create affectionate parody.',
                'options' => [
                    ['Silly names, playful rhymes, boasting pets who flee, and a meek dragon saving the day playfully parody serious heroic ballads.', true],
                    ['Strict historical footnotes and tragic endings dominate every stanza.', false],
                    ['Every character remains solemn, silent, and fearless throughout.', false],
                    ['The poem avoids rhyme and reads like a serious legal document.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Madam Rides the Bus, Assessment',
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
