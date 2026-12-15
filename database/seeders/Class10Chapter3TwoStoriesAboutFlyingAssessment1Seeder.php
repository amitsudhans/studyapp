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

class Class10Chapter3TwoStoriesAboutFlyingAssessment1Seeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("Two Stories about Flying, Assessment-1") under CBSE/NCERT -> Class 10 -> English -> Chapter 3: Two Stories about Flying.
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
            .'A fledgling swift clung to the rough stone wall of an old tower while its parents circled overhead calling encouragingly. '
            .'After watching others swoop and bank across the sunlit courtyard, it spread its narrow wings and dropped into the breeze. '
            .'Once airborne, fear gave way to steady gliding as it joined the flock above the roofs.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'When a sudden squall darkened the harbour at dusk, a small fishing boat lost its beacon light in the driving spray. '
            .'Keeping a steady hand on the tiller, the boatman steered toward the distant lighthouse beam until calm water appeared ahead. '
            .'Reaching shore safely taught him that calm focus is vital when familiar guides vanish.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'Where did the fledgling swift cling, and what did its parents do overhead?',
                'description' => $passage1,
                'solution' => 'It clung to the rough stone wall of an old tower while its parents circled overhead calling encouragingly.',
                'options' => [
                    ['To the rough stone wall of an old tower; circled overhead calling encouragingly', true],
                    ['To a wooden branch; slept silently inside a nest', false],
                    ['To a cliff ledge; fished in the green sea below', false],
                    ['To an iron fence; walked away across a courtyard', false],
                ],
            ],
            [
                'name' => 'What did the fledgling watch others do across the sunlit courtyard?',
                'description' => $passage1,
                'solution' => 'It watched others swoop and bank across the sunlit courtyard.',
                'options' => [
                    ['Swoop and bank across the sunlit courtyard', true],
                    ['Sit motionless on the stone wall', false],
                    ['Swim across a shallow pond', false],
                    ['Build nests from dry grass', false],
                ],
            ],
            [
                'name' => 'What happened once the fledgling dropped into the breeze and became airborne?',
                'description' => $passage1,
                'solution' => 'Once airborne, fear gave way to steady gliding as it joined the flock above the roofs.',
                'options' => [
                    ['Fear gave way to steady gliding as it joined the flock above the roofs', true],
                    ['It fell onto the courtyard floor immediately', false],
                    ['It turned back and clung to the tower wall', false],
                    ['It vanished behind dark storm clouds', false],
                ],
            ],
            [
                'name' => 'Where did the fledgling join the flock?',
                'description' => $passage1,
                'solution' => 'The passage says it joined the flock "above the roofs".',
                'options' => [
                    ['Above the roofs', true],
                    ['Inside the old tower', false],
                    ['Along a muddy riverbank', false],
                    ['On the harbour jetty', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Once airborne, fear gave way to steady _______ as it joined the flock.',
                'description' => $passage1,
                'solution' => 'The passage states: "fear gave way to steady gliding".',
                'options' => [
                    ['gliding', true],
                    ['falling', false],
                    ['crying', false],
                    ['waiting', false],
                ],
            ],
            [
                'name' => 'True or False: The fledgling swift refused to spread its wings and never left the stone wall.',
                'description' => $passage1,
                'solution' => 'False. It spread its narrow wings, dropped into the breeze, and joined the flock above the roofs.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'What darkened the harbour at dusk, and what happened to the fishing boat\'s beacon light?',
                'description' => $passage2,
                'solution' => 'A sudden squall darkened the harbour at dusk, and the small fishing boat lost its beacon light in the driving spray.',
                'options' => [
                    ['A sudden squall; the boat lost its beacon light in the driving spray', true],
                    ['Heavy fog; the beacon light turned bright green', false],
                    ['An eclipse; the boat docked early before dusk', false],
                    ['Thick smoke; the lighthouse beam stopped working', false],
                ],
            ],
            [
                'name' => 'How did the boatman steer toward safety?',
                'description' => $passage2,
                'solution' => 'Keeping a steady hand on the tiller, he steered toward the distant lighthouse beam until calm water appeared.',
                'options' => [
                    ['Keeping a steady hand on the tiller, he steered toward the distant lighthouse beam', true],
                    ['He dropped the tiller and waited for the storm to pass', false],
                    ['He followed another fishing boat blindly in the dark', false],
                    ['He turned back out into deep ocean waves', false],
                ],
            ],
            [
                'name' => 'What lesson did reaching shore safely teach him?',
                'description' => $passage2,
                'solution' => 'It taught him that calm focus is vital when familiar guides vanish.',
                'options' => [
                    ['Calm focus is vital when familiar guides vanish', true],
                    ['Lighthouses are useless during sudden squalls', false],
                    ['Panicking helps boats move faster', false],
                    ['Fishing boats should never leave shore', false],
                ],
            ],
            [
                'name' => 'What kind of boat was it?',
                'description' => $passage2,
                'solution' => 'The passage describes it as a small fishing boat.',
                'options' => [
                    ['A small fishing boat', true],
                    ['A giant cargo ship', false],
                    ['A passenger ferry', false],
                    ['A wooden canoe', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: What is the main message of this passage?',
                'description' => $passage2,
                'solution' => 'Calm focus and steady guidance help navigate sudden danger when familiar signals fail.',
                'options' => [
                    ['Calm focus and steady guidance help navigate sudden danger when familiar signals fail', true],
                    ['Lighthouse beams disappear during dusk', false],
                    ['Fishing boats cannot return to shore at dusk', false],
                    ['Beacon lights never fail in driving spray', false],
                ],
            ],
            [
                'name' => 'True or False: The boatman panicked and abandoned the tiller in the spray.',
                'description' => $passage2,
                'solution' => 'False. He kept a steady hand on the tiller and steered toward the distant lighthouse beam.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section B — Grammar & Vocabulary (Q13-Q42)
            [
                'name' => 'In "Go and have a bath; your hands and face are absolutely black", what does "black" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: MEANINGS OF BLACK & FLY PHRASES',
                'solution' => 'Here "black" means covered with dark dirt, grime, or soot.',
                'options' => [
                    ['covered with dark dirt or soot', true],
                    ['very sad and hopeless', false],
                    ['angry and disapproving', false],
                    ['sold illegally', false],
                ],
            ],
            [
                'name' => 'In "The taxi-driver gave Ratan a black look", what does "black" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: MEANINGS OF BLACK & FLY PHRASES',
                'solution' => 'A "black look" is an angry, hostile, or disapproving look.',
                'options' => [
                    ['an angry or disapproving look', true],
                    ['a cheerful smile', false],
                    ['covered in soot', false],
                    ['a sad sigh', false],
                ],
            ],
            [
                'name' => 'In "The bombardment of Hiroshima is one of the blackest crimes against humanity", what does "blackest" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: MEANINGS OF BLACK & FLY PHRASES',
                'solution' => 'Here "blackest" means most evil, wicked, or cruel.',
                'options' => [
                    ['most evil or cruel', true],
                    ['darkest in colour', false],
                    ['severely bruised', false],
                    ['without light', false],
                ],
            ],
            [
                'name' => 'In "Very few people enjoy Harold Pinter\'s black comedy", what does "black" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: MEANINGS OF BLACK & FLY PHRASES',
                'solution' => '"Black comedy" uses dark or macabre humour dealing with grim, serious, or absurd subjects.',
                'options' => [
                    ['dark or macabre humour dealing with grim or absurd subjects', true],
                    ['comedy performed only at night', false],
                    ['jokes about black ink', false],
                    ['lighthearted children\'s rhymes', false],
                ],
            ],
            [
                'name' => 'In "Villagers had beaten the criminal black and blue", what does "black and blue" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: MEANINGS OF BLACK & FLY PHRASES',
                'solution' => '"Black and blue" means severely bruised.',
                'options' => [
                    ['severely bruised', true],
                    ['painted blue', false],
                    ['very depressing', false],
                    ['sold illegally', false],
                ],
            ],
            [
                'name' => 'Match "fly a flag" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: MEANINGS OF BLACK & FLY PHRASES',
                'solution' => '"Fly a flag" means to display or hoist a flag on a long pole.',
                'options' => [
                    ['display a flag on a long pole', true],
                    ['fold a flag away neatly', false],
                    ['become suddenly angry', false],
                    ['move quickly down a lane', false],
                ],
            ],
            [
                'name' => 'Match "fly along" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: MEANINGS OF BLACK & FLY PHRASES',
                'solution' => '"Fly along" means to move very quickly or suddenly.',
                'options' => [
                    ['move quickly or suddenly', true],
                    ['crawl slowly', false],
                    ['escape from a cage', false],
                    ['stand still', false],
                ],
            ],
            [
                'name' => 'Match "fly high" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: MEANINGS OF BLACK & FLY PHRASES',
                'solution' => '"Fly high" means to be very successful or achieve great heights.',
                'options' => [
                    ['be successful or achieve great heights', true],
                    ['fall down suddenly', false],
                    ['lose one\'s way', false],
                    ['sleep deeply', false],
                ],
            ],

            // 'Fly' Synonyms & Poetic Terms (Q21-Q28)
            [
                'name' => 'Which word has nearly the same meaning as "fly" (moving swiftly downward through the air)?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: FLIGHT SYNONYMS & POETIC TERMS',
                'solution' => '"Swoop" means to move rapidly downward through the air.',
                'options' => [
                    ['swoop', true],
                    ['sink', false],
                    ['crawl', false],
                    ['halt', false],
                ],
            ],
            [
                'name' => 'Which word has nearly the same meaning as "fly" (moving lightly and quickly from place to place)?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: FLIGHT SYNONYMS & POETIC TERMS',
                'solution' => '"Flit" means to move swiftly and lightly through the air.',
                'options' => [
                    ['flit', true],
                    ['float', false],
                    ['sit', false],
                    ['rest', false],
                ],
            ],
            [
                'name' => 'Which word has nearly the same meaning as "fly" (moving suddenly and rapidly)?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: FLIGHT SYNONYMS & POETIC TERMS',
                'solution' => '"Dart" means to move suddenly and rapidly in a direction.',
                'options' => [
                    ['dart', true],
                    ['stay', false],
                    ['sleep', false],
                    ['wait', false],
                ],
            ],
            [
                'name' => 'Which word relates to flying by moving wings up and down?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: FLIGHT SYNONYMS & POETIC TERMS',
                'solution' => '"Flap" describes the up-and-down wing motion birds use to fly.',
                'options' => [
                    ['flap', true],
                    ['beep', false],
                    ['snore', false],
                    ['march', false],
                ],
            ],
            [
                'name' => 'In "How to Tell Wild Animals", what is the "ground" in "black stripes on a yellow ground"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: FLIGHT SYNONYMS & POETIC TERMS',
                'solution' => 'Here "ground" means the background or base surface colour of the tiger\'s coat.',
                'options' => [
                    ['the background or surface colour', true],
                    ['the soil beneath a tree', false],
                    ['a football stadium', false],
                    ['a dry desert floor', false],
                ],
            ],
            [
                'name' => 'In "How to Tell Wild Animals", what is a "hide"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: FLIGHT SYNONYMS & POETIC TERMS',
                'solution' => 'A "hide" refers to an animal\'s skin or pelt.',
                'options' => [
                    ['an animal\'s skin', true],
                    ['a secret hiding place', false],
                    ['a sharp claw', false],
                    ['a loud roar', false],
                ],
            ],
            [
                'name' => 'In "The Ball Poem", what does "intrude on" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: FLIGHT SYNONYMS & POETIC TERMS',
                'solution' => '"Intrude on" means to enter a situation or private moment where one is not welcome or needed.',
                'options' => [
                    ['enter a situation where one is not welcome', true],
                    ['invite someone warmly', false],
                    ['offer helpful coins', false],
                    ['watch from far away', false],
                ],
            ],
            [
                'name' => 'In "The Ball Poem", what does "desperate" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: FLIGHT SYNONYMS & POETIC DEVICES',
                'solution' => '"Desperate" means hopeless, overwhelmed, or despairing.',
                'options' => [
                    ['hopeless or despairing', true],
                    ['full of cheerful energy', false],
                    ['calm and relaxed', false],
                    ['playful and funny', false],
                ],
            ],

            // Unit Knowledge & Poetic Devices Checks (Q29-Q42)
            [
                'name' => 'In "His First Flight", why had the young seagull\'s two brothers and sister already flown away the day before, while he remained behind?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'They took courage and flew despite shorter wings, whereas he felt certain his wings would never support him over the sea.',
                'options' => [
                    ['They took courage despite shorter wings, whereas he felt certain his wings would not support him', true],
                    ['He had broken one of his wings on a cliff rock', false],
                    ['His parents told him to stay behind for a week', false],
                    ['He did not like the taste of sea fish', false],
                ],
            ],
            [
                'name' => 'How did the young seagull\'s parents and siblings react after he landed and floated on the green sea?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'They screamed around him praising him and their beaks were offering him scraps of dog-fish.',
                'options' => [
                    ['They screamed around him praising him and offered scraps of dog-fish', true],
                    ['They flew away without looking back at him', false],
                    ['They scolded him for splashing in the water', false],
                    ['They pushed him back up onto the cliff ledge', false],
                ],
            ],
            [
                'name' => 'In "The Black Aeroplane", why did the pilot fly straight into the storm clouds instead of turning back to Paris?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'He wanted to get home to England for a big English breakfast and lacked enough fuel to fly around the storm.',
                'options' => [
                    ['He wanted to reach England for a big English breakfast and lacked fuel to fly around the storm', true],
                    ['He had too much fuel left in the tanks', false],
                    ['The airport in Paris had closed permanently', false],
                    ['He enjoyed flying without a compass or radio', false],
                ],
            ],
            [
                'name' => 'How did the strange black aeroplane guide the narrator through the storm?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'The other pilot turned slowly to the north in front of the Dakota, waving him to follow, and led him downward toward the runway.',
                'options' => [
                    ['He turned north in front of the Dakota, waving him to follow, and led him down to the runway', true],
                    ['It sounded loud sirens through the storm clouds', false],
                    ['It sent clear radio directions on channel one', false],
                    ['It towed the Dakota with a steel rope', false],
                ],
            ],
            [
                'name' => 'In "How to Tell Wild Animals", how does the poet describe the Asian Lion and the Bengal Tiger?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'The Asian Lion is a large tawny beast that roars as you\'re dying; the Bengal Tiger is a noble wild beast with black stripes on a yellow ground.',
                'options' => [
                    ['Asian Lion: large tawny beast that roars; Bengal Tiger: noble beast with black stripes on a yellow ground', true],
                    ['Asian Lion: small green bird; Bengal Tiger: gentle bear', false],
                    ['Asian Lion: spotted cat; Bengal Tiger: weeping reptile', false],
                    ['Both are described as harmless household pets', false],
                ],
            ],
            [
                'name' => 'How does the poet describe a Bear and a Chameleon in "How to Tell Wild Animals"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'A bear hugs you very hard (giving "one more caress"), while a small, wingless, earless chameleon blends into a tree.',
                'options' => [
                    ['Bear: hugs very hard ("one more caress"); Chameleon: small, wingless, earless creature blending on a tree', true],
                    ['Bear: flies swiftly; Chameleon: roars loudly', false],
                    ['Bear: weeps like a crocodile; Chameleon: laughs like a hyena', false],
                    ['Both are described as striped beasts', false],
                ],
            ],
            [
                'name' => 'In "The Ball Poem", what does "Money is external" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'Material money can buy replacement objects, but it cannot restore lost memories, childhood moments, or inner emotional growth.',
                'options' => [
                    ['Money can buy replacements, not lost memories, childhood moments, or emotional growth', true],
                    ['Coins are always made of paper and ink', false],
                    ['Money must always be kept outdoors', false],
                    ['Buying a new ball erases all sadness forever', false],
                ],
            ],
            [
                'name' => 'What does the boy learn by the end of "The Ball Poem"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'He learns first responsibility in a world of possessions and how to stand up emotionally after losing things.',
                'options' => [
                    ['First responsibility in a world of possessions and how to stand up emotionally after loss', true],
                    ['How to swim across the harbour water', false],
                    ['How to ask strangers for dimes', false],
                    ['How to avoid all games outdoors', false],
                ],
            ],
            [
                'name' => 'What does "shrilly" mean in "calling to him shrilly"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Shrilly" means in a high-pitched, sharp, piercing voice.',
                'options' => [
                    ['In a high-pitched, piercing voice', true],
                    ['Quietly and softly', false],
                    ['Calmly and slowly', false],
                    ['In total silence', false],
                ],
            ],
            [
                'name' => 'What does "plaintively" mean in "calling plaintively"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Plaintively" means sadly, sorrowfully, or mournfully.',
                'options' => [
                    ['Sadly or mournfully', true],
                    ['Triumphantly and joyfully', false],
                    ['Angrily and sharply', false],
                    ['Playfully', false],
                ],
            ],
            [
                'name' => 'What does "commended" mean in "commended himself to dive and soar"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Commended" here means entrusted or gave himself over to diving and soaring.',
                'options' => [
                    ['Entrusted or gave himself over to', true],
                    ['Scolded harshly', false],
                    ['Hid carefully', false],
                    ['Refused to move', false],
                ],
            ],
            [
                'name' => 'What does "tawny" mean in "a large and tawny beast"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Tawny" means an orange-brown or yellowish-brown colour.',
                'options' => [
                    ['Light brown or yellowish-brown', true],
                    ['Bright purple', false],
                    ['Pale silver', false],
                    ['Deep emerald green', false],
                ],
            ],
            [
                'name' => 'What does "caress" mean in "one more caress"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'A "caress" is a gentle, loving touch or embrace.',
                'options' => [
                    ['A gentle, loving touch', true],
                    ['A loud roar', false],
                    ['A sharp scratch', false],
                    ['A sudden jump', false],
                ],
            ],
            [
                'name' => 'What does "epistemology" mean according to the glossary of "The Ball Poem"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Epistemology" is the study of the nature of knowledge (from Greek "episteme", meaning "to know").',
                'options' => [
                    ['The study of the nature of knowledge (from Greek "episteme" meaning "to know")', true],
                    ['The study of maps and coastlines', false],
                    ['The study of wild birds in flight', false],
                    ['The art of repairing aeroplanes', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'Humorous Skill Composition: Which option best captures humorous early attempts at learning a skill like skating or cycling?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Humour, Thunderstorm, Black/Fly, Flight, Poetic Licence, Courage & Loss)',
                'solution' => 'Good humorous writing mixes funny mishaps with self-aware tone and eventual progress.',
                'options' => [
                    ['On skates, I discovered gravity worked twice as fast on me—sliding sideways into a bench before finally gliding ten glorious feet!', true],
                    ['Skating uses boots with small wheels.', false],
                    ['Dear Diary, It rained heavily today.', false],
                    ['Swoop, flit, dart, flap.', false],
                ],
            ],
            [
                'name' => 'Thunderstorm Experience Paragraph: Which option best recounts staying calm during a thunderstorm away from home?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Humour, Thunderstorm, Black/Fly, Flight, Poetic Licence, Courage & Loss)',
                'solution' => 'A focused narrative combines sensory details of the storm with steady, calm action.',
                'options' => [
                    ['As rain drummed against the bus-stand tin roof and lightning flashed overhead, I took slow breaths and waited calmly beside my parents until the squall passed.', true],
                    ['Thunderstorms happen in monsoon.', false],
                    ['NOTICE: Harbour boats must stay docked.', false],
                    ['Tawny, rigid, plaintively.', false],
                ],
            ],
            [
                'name' => 'Meanings of "Black": Which option uses "black" in three distinct idiomatic or figurative senses?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Humour, Thunderstorm, Black/Fly, Flight, Poetic Licence, Courage & Loss)',
                'solution' => '"Black look" (angry glare), "black and blue" (bruised), and "black comedy" (dark humour) show distinct figurative senses.',
                'options' => [
                    ['He gave a black look after tumbling black and blue on the gravel, yet joked about it like a scene from black comedy.', true],
                    ['The black crow sat on a black branch wearing a black hat.', false],
                    ['She painted her hands black and blue with crayons.', false],
                    ['Black comedy means jokes told after sunset.', false],
                ],
            ],
            [
                'name' => 'Phrases with "Fly": Which option uses three different idiomatic phrases built around "fly" accurately?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Humour, Thunderstorm, Black/Fly, Flight, Poetic Licence, Courage & Loss)',
                'solution' => '"Fly a flag", "fly along", and "fly high" are all used naturally and accurately.',
                'options' => [
                    ['We watched the school fly a flag at dawn as cyclists began to fly along the lane, hoping their team would fly high at the meet.', true],
                    ['She flied a flag and flied high yesterday.', false],
                    ['Fly the coop means buying a new bicycle.', false],
                    ['Fly along means sitting motionless.', false],
                ],
            ],
            [
                'name' => 'Synonyms of "Fly" in Context: Which option uses flight-related movement verbs (swoop, glide, dart, soar) accurately?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Humour, Thunderstorm, Black/Fly, Flight, Poetic Licence, Courage & Loss)',
                'solution' => '"Soar", "glide", and "swoop" vividly capture distinct flying motions.',
                'options' => [
                    ['Swifts soar above the old tower, glide smoothly on the breeze, and swoop swiftly past the courtyard walls.', true],
                    ['Heavy boulders soar above the sea every morning.', false],
                    ['He swooped a metal spoon into his notebook.', false],
                    ['Dart means standing completely still.', false],
                ],
            ],
            [
                'name' => 'Poetic Licence & Humour: Which option best explains how Carolyn Wells creates humour in "How to Tell Wild Animals"?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Humour, Thunderstorm, Black/Fly, Flight, Poetic Licence, Courage & Loss)',
                'solution' => 'Wells uses exaggerated deadly "clues", ironic understatement (a bear\'s "caress"), and playful spellings ("lept", "lep").',
                'options' => [
                    ['She blends exaggerated deadly "clues", ironic understatement like calling a bear\'s crushing hug a "caress", and playful spellings like "lept" and "lep".', true],
                    ['She writes a solemn scientific field guide without jokes.', false],
                    ['She avoids rhyme and rhythm completely.', false],
                    ['She describes only harmless garden insects.', false],
                ],
            ],
            [
                'name' => 'Courage & Risk in Flight: Which option thoughtfully compares the young seagull\'s leap with the Dakota pilot\'s flight into the storm?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Humour, Thunderstorm, Black/Fly, Flight, Poetic Licence, Courage & Loss)',
                'solution' => 'Both take frightening leaps into the unknown—one driven by hunger and growth, the other by urgency and trust—and emerge safely stronger.',
                'options' => [
                    ['Both face terrifying unknowns—the seagull leaps driven by hunger to discover flight, while the pilot enters the storm driven by urgency and calm trust.', true],
                    ['Neither character felt any fear at all.', false],
                    ['Both characters turned back home without taking any risk.', false],
                    ['The seagull flew an aeroplane through France.', false],
                ],
            ],
            [
                'name' => 'Loss, Memory & Resilience: Which option reflects on how losing a cherished possession helps a person mature?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Humour, Thunderstorm, Black/Fly, Flight, Poetic Licence, Courage & Loss)',
                'solution' => 'Losing a cherished item teaches that memories live inside us rather than objects, building resilience for future setbacks.',
                'options' => [
                    ['Losing a cherished object teaches us to value memories over things, accept change with maturity, and stand back up after future losses.', true],
                    ['Buying a replacement erases all emotional growth.', false],
                    ['Mature people never feel sad when losing something meaningful.', false],
                    ['Possessions last forever without ever being lost.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Two Stories about Flying, Assessment-1',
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
