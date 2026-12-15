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

class Class10Chapter3TwoStoriesAboutFlyingSeeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("Two Stories about Flying, Assessment") under CBSE/NCERT -> Class 10 -> English -> Chapter 3: Two Stories about Flying.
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
                'name' => 'Chapter 3: Two Stories about Flying',
                'subject_id' => $subject->id,
                'standard_id' => $standard->id,
            ],
            ['syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (Questions 1–6)\n"
            .'Perched high on a windy cliff edge, a young falcon watched her older siblings glide effortlessly above the valley while she hesitated to spread her wings. '
            .'When hunger grew sharper than her fear, she leaped forward into the open air and felt the cool breeze lift her feathers. '
            .'Within moments she was wheeling smoothly over the treetops, amazed that the sky held her so easily.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'Late one evening, a cyclist riding home from training lost a metal water bottle on a steep incline. '
            .'At first she felt annoyed because it was a familiar bottle she had carried on every ride for months. '
            .'Soon she realised that the ride itself and the lessons she had learned mattered far more than the lost object.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'Where was the young falcon perched, and what did she watch her older siblings do?',
                'description' => $passage1,
                'solution' => 'She was perched high on a windy cliff edge, watching her older siblings glide effortlessly above the valley.',
                'options' => [
                    ['High on a windy cliff edge; glide effortlessly above the valley', true],
                    ['On a low stone wall; swim across a green pond', false],
                    ['Inside a hollow tree; sleep through the afternoon', false],
                    ['On a sandy beach; hunt tiny fish in shallow water', false],
                ],
            ],
            [
                'name' => 'What pushed the young falcon to leap forward into the open air?',
                'description' => $passage1,
                'solution' => 'Hunger grew sharper than her fear, pushing her to leap forward into the open air.',
                'options' => [
                    ['Hunger growing sharper than her fear', true],
                    ['A sudden thunderstorm hitting the cliff', false],
                    ['Her older siblings pushing her off the ledge', false],
                    ['A loud shout from villagers below', false],
                ],
            ],
            [
                'name' => 'What happened once she leaped, and how did she feel over the treetops?',
                'description' => $passage1,
                'solution' => 'She was soon wheeling smoothly over the treetops, amazed that the sky held her so easily.',
                'options' => [
                    ['She wheeled smoothly over the treetops, amazed that the sky held her so easily', true],
                    ['She tumbled back onto the cliff feeling defeated', false],
                    ['She panicked and hid inside the branches', false],
                    ['She landed immediately in the valley floor', false],
                ],
            ],
            [
                'name' => 'How did the cool breeze help her after she leaped?',
                'description' => $passage1,
                'solution' => 'The cool breeze lifted her feathers as she entered the open air.',
                'options' => [
                    ['It lifted her feathers', true],
                    ['It pushed her back onto the cliff edge', false],
                    ['It made her wings feel heavy and stiff', false],
                    ['It blinded her with thick clouds', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: When _______ grew sharper than her fear, she leaped forward into the open air.',
                'description' => $passage1,
                'solution' => 'The passage states: "When hunger grew sharper than her fear".',
                'options' => [
                    ['hunger', true],
                    ['sleep', false],
                    ['anger', false],
                    ['pride', false],
                ],
            ],
            [
                'name' => 'True or False: The young falcon stayed on the cliff edge all day and never tried flying.',
                'description' => $passage1,
                'solution' => 'False. She leaped forward and was wheeling smoothly over the treetops within moments.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'What did the cyclist lose on a steep incline, and when did it happen?',
                'description' => $passage2,
                'solution' => 'Late one evening, she lost a metal water bottle on a steep incline.',
                'options' => [
                    ['A metal water bottle; late one evening', true],
                    ['A bicycle bell; early in the morning', false],
                    ['A notebook; at midday', false],
                    ['A pair of gloves; during winter break', false],
                ],
            ],
            [
                'name' => 'Why did she feel annoyed at first?',
                'description' => $passage2,
                'solution' => 'Because it was a familiar bottle she had carried on every ride for months.',
                'options' => [
                    ['Because it was a familiar bottle she had carried on every ride for months', true],
                    ['Because she disliked cycling uphill', false],
                    ['Because her bicycle tyre went flat', false],
                    ['Because she had to walk home in heavy rain', false],
                ],
            ],
            [
                'name' => 'What did she realise soon afterwards?',
                'description' => $passage2,
                'solution' => 'She realised that the ride itself and the lessons she had learned mattered far more than the lost object.',
                'options' => [
                    ['The ride itself and the lessons learned mattered far more than the lost object', true],
                    ['She needed to buy ten more metal bottles', false],
                    ['Evening rides are too risky to repeat', false],
                    ['Lost objects can always be replaced for free', false],
                ],
            ],
            [
                'name' => 'Where had the cyclist been riding from?',
                'description' => $passage2,
                'solution' => 'The passage says she was "riding home from training".',
                'options' => [
                    ['From training', true],
                    ['From a market fair', false],
                    ['From a friend\'s library', false],
                    ['From a hill station', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: What is the central takeaway of this passage?',
                'description' => $passage2,
                'solution' => 'Letting go of a small material loss helps one focus on growth and experience.',
                'options' => [
                    ['Letting go of a small material loss helps one focus on growth and experience', true],
                    ['Metal water bottles cannot roll down inclines', false],
                    ['Evening rides are always cancelled after losing an item', false],
                    ['Familiar objects matter more than personal growth', false],
                ],
            ],
            [
                'name' => 'True or False: The cyclist decided she could never ride again without that specific bottle.',
                'description' => $passage2,
                'solution' => 'False. She realised the ride and its lessons mattered far more than the lost bottle.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section B — Grammar & Vocabulary (Q13-Q42)
            [
                'name' => 'Match "ledge" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, IDIOMS & BLACK / FLY MEANINGS',
                'solution' => 'A "ledge" is a narrow horizontal shelf projecting from a wall or cliff.',
                'options' => [
                    ['a narrow horizontal shelf projecting from a wall or cliff', true],
                    ['a deep underground tunnel', false],
                    ['a wide sandy beach', false],
                    ['a wooden bridge', false],
                ],
            ],
            [
                'name' => 'Match "upbraiding" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, IDIOMS & BLACK / FLY MEANINGS',
                'solution' => '"Upbraiding" means scolding, criticising, or rebuking someone sharply.',
                'options' => [
                    ['scolding or rebuking', true],
                    ['praising warmly', false],
                    ['feeding gently', false],
                    ['encouraging quietly', false],
                ],
            ],
            [
                'name' => 'Match "skim" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, IDIOMS & BLACK / FLY MEANINGS',
                'solution' => '"Skim" means to move lightly and rapidly just above a surface.',
                'options' => [
                    ['move lightly just above a surface', true],
                    ['sink straight to the bottom', false],
                    ['climb slowly uphill', false],
                    ['stand motionless', false],
                ],
            ],
            [
                'name' => 'Match "preening" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, IDIOMS & BLACK / FLY MEANINGS',
                'solution' => '"Preening" describes a bird making an effort to clean, smooth, and maintain its feathers.',
                'options' => [
                    ['making an effort to clean and maintain feathers', true],
                    ['shedding all feathers at once', false],
                    ['diving into deep water', false],
                    ['calling loudly in fear', false],
                ],
            ],
            [
                'name' => 'Match "whet" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, IDIOMS & BLACK / FLY MEANINGS',
                'solution' => '"Whet" means to sharpen (such as a beak, blade, or appetite).',
                'options' => [
                    ['sharpen—such as a beak or blade', true],
                    ['blunt or dull', false],
                    ['wash with rain', false],
                    ['paint with colour', false],
                ],
            ],
            [
                'name' => 'Match "derisively" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, IDIOMS & BLACK / FLY MEANINGS',
                'solution' => '"Derisively" means in a mocking manner showing someone is foolish or ridiculous.',
                'options' => [
                    ['in a manner showing someone is foolish or mocking', true],
                    ['respectfully and warmly', false],
                    ['silently and politely', false],
                    ['bravely and calmly', false],
                ],
            ],
            [
                'name' => 'In "With increasing pollution the future of the world is black", what does "black" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, IDIOMS & BLACK / FLY MEANINGS',
                'solution' => 'Here "black" figuratively means very depressing, gloomy, or without hope.',
                'options' => [
                    ['very depressing or without hope', true],
                    ['painted dark charcoal', false],
                    ['sold illegally', false],
                    ['dirty from soot', false],
                ],
            ],
            [
                'name' => 'In "Sometimes shopkeepers store essential goods to create false scarcity and then sell these in black", what does "black" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, IDIOMS & BLACK / FLY MEANINGS',
                'solution' => '"Sell in black" means selling goods illegally on the black market.',
                'options' => [
                    ['illegally on the black market', true],
                    ['in black packaging', false],
                    ['without hope', false],
                    ['late at night', false],
                ],
            ],

            // 'Fly' Phrases, Flight Synonyms & Poetic Terms (Q21-Q28)
            [
                'name' => 'Match "fly into rage" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: FLY PHRASES, SYNONYMS & POETIC TERMS',
                'solution' => '"Fly into a rage" means to become suddenly very angry.',
                'options' => [
                    ['become suddenly very angry', true],
                    ['fly high in an aircraft', false],
                    ['escape from a cage', false],
                    ['land smoothly on water', false],
                ],
            ],
            [
                'name' => 'Match "fly the coop" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: FLY PHRASES, SYNONYMS & POETIC TERMS',
                'solution' => '"Fly the coop" means to escape or run away from a place or confinement.',
                'options' => [
                    ['escape from a place', true],
                    ['build a birdcage', false],
                    ['become suddenly angry', false],
                    ['float gently on waves', false],
                ],
            ],
            [
                'name' => 'Which word has nearly the same meaning as "fly" (moving high through air with wings)?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: FLY PHRASES, SYNONYMS & POETIC TERMS',
                'solution' => '"Soar" means to fly or rise high in the air.',
                'options' => [
                    ['soar', true],
                    ['sink', false],
                    ['crawl', false],
                    ['drop', false],
                ],
            ],
            [
                'name' => 'Which word also has nearly the same meaning as "fly" (moving smoothly through air)?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: FLY PHRASES, SYNONYMS & POETIC TERMS',
                'solution' => '"Glide" means to move smoothly and continuously through the air on outstretched wings.',
                'options' => [
                    ['glide', true],
                    ['paddle', false],
                    ['stumble', false],
                    ['dig', false],
                ],
            ],
            [
                'name' => 'Match "discern" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: FLY PHRASES, SYNONYMS & POETIC TERMS',
                'solution' => '"Discern" means to perceive, make out, or identify clearly.',
                'options' => [
                    ['make out or identify', true],
                    ['forget completely', false],
                    ['hide in shadow', false],
                    ['shout loudly', false],
                ],
            ],
            [
                'name' => 'Match "peppered" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: FLY PHRASES, SYNONYMS & POETIC TERMS',
                'solution' => '"Peppered" (as describing a leopard\'s coat) means covered with spots or speckles.',
                'options' => [
                    ['covered with spots or speckles', true],
                    ['seasoned with salt', false],
                    ['washed with rain', false],
                    ['painted pure white', false],
                ],
            ],
            [
                'name' => 'Match "caress" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: FLY PHRASES, SYNONYMS & POETIC TERMS',
                'solution' => 'A "caress" is a gentle, loving touch or embrace.',
                'options' => [
                    ['a gentle, loving touch', true],
                    ['a harsh blow', false],
                    ['a loud roar', false],
                    ['a sharp claw', false],
                ],
            ],
            [
                'name' => 'Match "epistemology of loss" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: FLY PHRASES, SYNONYMS & POETIC TERMS',
                'solution' => '"Epistemology of loss" means understanding the nature and meaning of what it is to lose something.',
                'options' => [
                    ['understanding the nature of what it means to lose something', true],
                    ['buying a brand-new toy immediately', false],
                    ['hiding lost items in a cupboard', false],
                    ['forgetting how to play games', false],
                ],
            ],

            // Unit Knowledge & Poetic Devices Checks (Q29-Q42)
            [
                'name' => 'In "His First Flight", what finally compelled the young seagull to dive into space?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'Maddened by hunger, he dived at the sight of a piece of fish in his mother\'s beak halting just out of reach.',
                'options' => [
                    ['Hunger—the sight of a piece of fish in his mother\'s beak halting just out of reach', true],
                    ['His father pushing him off the ledge', false],
                    ['A loud thunderstorm rolling over the sea', false],
                    ['A race organised by his brothers', false],
                ],
            ],
            [
                'name' => 'When the young seagull\'s feet first touched the green sea, why did he scream with fright and what happened next?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'His legs sank and he was tired and weak with hunger; then his belly touched the water, he floated, and his family praised him and offered scraps of dog-fish.',
                'options' => [
                    ['His legs sank in fear, then his belly touched the water and he floated while his family praised him', true],
                    ['He sank straight out of sight under the waves', false],
                    ['He swam underwater to catch a whale', false],
                    ['His family flew away and left him alone', false],
                ],
            ],
            [
                'name' => 'In "The Black Aeroplane", what happened to the Dakota\'s compass and radio inside the storm clouds?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'The compass spun round and round and went dead, and the radio and other instruments failed too.',
                'options' => [
                    ['The compass spun round and was dead, and the radio and other instruments failed too', true],
                    ['The compass pointed north clearly all night', false],
                    ['The radio played cheerful music throughout the storm', false],
                    ['Only the fuel tank stopped working', false],
                ],
            ],
            [
                'name' => 'What did the woman in the control centre say when the pilot asked about the other aeroplane?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'She said no other aeroplanes were flying that night—his Dakota was the only one she could see on the radar.',
                'options' => [
                    ['No other aeroplanes were flying that night—his Dakota was the only one on the radar', true],
                    ['She had seen a bright red jet guiding him', false],
                    ['Two rescue planes had just landed behind him', false],
                    ['The radar had been switched off for repairs', false],
                ],
            ],
            [
                'name' => 'Why does the narrator of "The Black Aeroplane" say he was "not sorry to walk away from the old Dakota"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'He was deeply relieved to be safely on the ground after a terrifying storm flight with almost no fuel left.',
                'options' => [
                    ['He was relieved to be safely on the ground after a terrifying storm flight with almost no fuel left', true],
                    ['He disliked the colour of the aeroplane', false],
                    ['He wanted to buy a faster helicopter immediately', false],
                    ['He was angry with the control tower staff', false],
                ],
            ],
            [
                'name' => 'In "How to Tell Wild Animals", how does the poet humorously distinguish a Hyena from a Crocodile?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'Hyenas come with merry smiles, whereas crocodiles weep.',
                'options' => [
                    ['Hyenas come with merry smiles, whereas crocodiles weep', true],
                    ['Hyenas swim in oceans and crocodiles fly in trees', false],
                    ['Hyenas roar like lions and crocodiles purr', false],
                    ['Hyenas have stripes and crocodiles have spots', false],
                ],
            ],
            [
                'name' => 'Why does Carolyn Wells spell "leapt" and "leap" as "lept" and "lep" and write "A novice might nonplus"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'She uses comic poetic licence to fit the rhyme, metre, and playful humour of the poem.',
                'options' => [
                    ['For rhyme, metre, and comic poetic licence', true],
                    ['Because of an accidental printing error', false],
                    ['Because dictionaries required that spelling in 1900', false],
                    ['To confuse young wildlife trackers', false],
                ],
            ],
            [
                'name' => 'In "The Ball Poem", why does the poet say "I would not intrude on him" and why is a dime worthless here?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'Because money cannot buy back the boy\'s memories or replace the emotional lesson of learning to stand up after his first real loss.',
                'options' => [
                    ['Money cannot buy back the boy\'s memories or replace the lesson of his first real loss', true],
                    ['Because metal coins are banned near harbours', false],
                    ['Because the boy already owns ten identical balls', false],
                    ['Because the poet lost his own wallet', false],
                ],
            ],
            [
                'name' => 'What does "dizzy" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Dizzy" means an uncomfortable feeling of spinning around and losing balance.',
                'options' => [
                    ['An uncomfortable feeling of spinning around and losing balance', true],
                    ['Feeling very hungry', false],
                    ['Sleeping deeply', false],
                    ['Moving swiftly uphill', false],
                ],
            ],
            [
                'name' => 'What does "curveting" mean in "His First Flight"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Curveting" means leaping playfully like a horse.',
                'options' => [
                    ['Leaping like a horse', true],
                    ['Landing gently', false],
                    ['Swimming slowly', false],
                    ['Sleeping on a ledge', false],
                ],
            ],
            [
                'name' => 'What does "banking" mean in flight ("curveting and banking")?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Banking" means flying tilted with one wing higher than the other while turning.',
                'options' => [
                    ['Flying with one wing higher than the other', true],
                    ['Saving money in a bank', false],
                    ['Landing on a riverbank', false],
                    ['Stopping suddenly in mid-air', false],
                ],
            ],
            [
                'name' => 'What does "novice" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'A "novice" is someone who is new to and inexperienced in a job, skill, or activity.',
                'options' => [
                    ['Someone new to a job or activity', true],
                    ['An experienced expert', false],
                    ['A strict referee', false],
                    ['A wild animal', false],
                ],
            ],
            [
                'name' => 'What does "nonplus" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Nonplus" means to puzzle, confuse, or surprise someone so much they do not know how to react.',
                'options' => [
                    ['Puzzle, confuse, or surprise', true],
                    ['Guide safely home', false],
                    ['Add two numbers', false],
                    ['Praise warmly', false],
                ],
            ],
            [
                'name' => 'What does "rigid" mean in "The Ball Poem" ("shaking / Stares down... Rigid, trembling")?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Rigid" means stiff, frozen, or motionless with shock and grief.',
                'options' => [
                    ['Stiff or motionless with shock/grief', true],
                    ['Flexible and bouncy', false],
                    ['Cheerful and playful', false],
                    ['Fast and energetic', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'Humorous Skill Composition: Which option best opens a humorous piece about early attempts at learning a skill like cycling or swimming?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Humour, Thunderstorm, Black/Fly, Flight, Animals, Mystery & Loss)',
                'solution' => 'Humorous writing highlights funny stumbles, relatable exaggeration, and eventual small breakthroughs.',
                'options' => [
                    ['My first cycling lesson looked more like a circus act—wobbling into a rosebush twice before finally steering straight down the lane!', true],
                    ['Bicycles have two wheels and a metal frame.', false],
                    ['To The Editor, Please repair the streetlights.', false],
                    ['Ledge, skim, preening, whet.', false],
                ],
            ],
            [
                'name' => 'Thunderstorm Experience Paragraph: Which option best captures sights, sounds, and feelings during a thunderstorm away from home?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Humour, Thunderstorm, Black/Fly, Flight, Animals, Mystery & Loss)',
                'solution' => 'A vivid narrative paragraph blends lightning (sight), thunder/rain (sound), and personal emotion.',
                'options' => [
                    ['Jagged lightning lit the dark clouds as thunder shook the shelter roof; my heart raced until a shopkeeper offered warm tea and dry shelter.', true],
                    ['It rained on Tuesday afternoon.', false],
                    ['NOTICE: School closes at 2 PM.', false],
                    ['Compass, radio, radar, fuel.', false],
                ],
            ],
            [
                'name' => 'Meanings of "Black" in Context: Which option uses "black" with distinct figurative meanings accurately?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Humour, Thunderstorm, Black/Fly, Flight, Animals, Mystery & Loss)',
                'solution' => '"Black look" (angry glare), "black and blue" (bruised), and "in black" (black market) show distinct figurative meanings.',
                'options' => [
                    ['He gave a black look when goods were sold in black. Falling off the bike left my knees black and blue.', true],
                    ['The black look was painted with charcoal ink.', false],
                    ['She ate a black comedy for lunch.', false],
                    ['Black always means the colour of coal only.', false],
                ],
            ],
            [
                'name' => 'Phrases with "Fly": Which option uses "fly" phrases (fly high, fly into rage, fly the coop) accurately?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Humour, Thunderstorm, Black/Fly, Flight, Animals, Mystery & Loss)',
                'solution' => '"Fly high", "fly into a rage", and "fly the coop" are all used naturally and accurately.',
                'options' => [
                    ['Don\'t fly into a rage over a small stumble—keep practising and you\'ll soon fly high! Our parrot nearly tried to fly the coop.', true],
                    ['She flew the coop with a bicycle pump.', false],
                    ['He flied into rage because of calm weather.', false],
                    ['Fly high means digging underground.', false],
                ],
            ],
            [
                'name' => 'Flight & Movement Vocabulary: Which option accurately uses Unit 3 flight words (swoop, flit, dart, glide)?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Humour, Thunderstorm, Black/Fly, Flight, Animals, Mystery & Loss)',
                'solution' => '"Glide", "swoop", and "dart" vividly describe natural bird flight.',
                'options' => [
                    ['Falcons glide smoothly above the valley before they swoop toward the shore, while small swallows dart past the cliff.', true],
                    ['Stones glide slowly across dry shelves.', false],
                    ['He darted a metal water bottle into a dictionary.', false],
                    ['Preening means sinking into the ocean.', false],
                ],
            ],
            [
                'name' => 'Wild Animal Humour: Which option best explains how "How to Tell Wild Animals" uses exaggerated, humorous rules?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Humour, Thunderstorm, Black/Fly, Flight, Animals, Mystery & Loss)',
                'solution' => 'The poem jokes that you only identify dangerous beasts once they roar, hug, smile, weep, or eat you.',
                'options' => [
                    ['Carolyn Wells creates comedy through absurd "rules"—like recognising a bear by its crushing hug or a hyena by its merry smile right when it is too late.', true],
                    ['The poem is a serious textbook for forest rangers.', false],
                    ['It advises readers to pet lions and tigers closely.', false],
                    ['There is no rhyme or exaggeration anywhere in the poem.', false],
                ],
            ],
            [
                'name' => 'Mystery of the Black Aeroplane: Which option presents a thoughtful view on who or what guided the Dakota pilot out of the storm?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Humour, Thunderstorm, Black/Fly, Flight, Animals, Mystery & Loss)',
                'solution' => 'Whether seen as the pilot\'s own calm instinct, courage, or a mysterious guardian presence, the black aeroplane symbolises hope in crisis.',
                'options' => [
                    ['The black aeroplane may symbolise the pilot\'s own inner courage and instinct—or a mysterious guardian—guiding him safely out of despair.', true],
                    ['The control tower definitely confirmed five red jets on radar.', false],
                    ['The pilot walked home from France across the ocean.', false],
                    ['There were no storm clouds anywhere in the story.', false],
                ],
            ],
            [
                'name' => 'Growing Up After Loss: Which option explains what the boy in "The Ball Poem" learns about possessions and standing up after loss?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Humour, Thunderstorm, Black/Fly, Flight, Animals, Mystery & Loss)',
                'solution' => 'He learns the epistemology of loss—that possessions are external and temporary, and everyone must learn to accept loss and stand back up.',
                'options' => [
                    ['He learns the epistemology of loss: possessions cannot always be replaced by money, and maturing means accepting loss and standing back up with strength.', true],
                    ['He learns that crying stops balls from rolling into water.', false],
                    ['He learns that a dime buys back childhood memories.', false],
                    ['He learns never to play outdoors again.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Two Stories about Flying, Assessment',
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
