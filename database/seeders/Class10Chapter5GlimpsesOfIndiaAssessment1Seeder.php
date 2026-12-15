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

class Class10Chapter5GlimpsesOfIndiaAssessment1Seeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("Glimpses of India, Assessment-1") under CBSE/NCERT -> Class 10 -> English -> Chapter 5: Glimpses of India.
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
                'name' => 'Chapter 5: Glimpses of India',
                'subject_id' => $subject->id,
                'standard_id' => $standard->id,
            ],
            ['syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (Questions 1–6)\n"
            .'In a quiet riverside village, elders recalled how brass lamps once lit every evening courtyard before electric streetlamps arrived. '
            .'Today only a few artisans still hammer brass by hand, yet their gleaming bowls remain prized gifts at weddings and family gatherings. '
            .'Younger apprentices watch closely, learning the steady rhythm of each strike.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'At dawn on a misty hill trail, a traveller paused beside a ridge to listen to birds calling from dense green canopies below. '
            .'Along the path, wild ferns brushed her ankles as cool mountain air drifted past. '
            .'Continuing upward, she reached an open viewpoint where rolling hills stretched into the distance.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'What did elders recall before electric streetlamps arrived in the riverside village?',
                'description' => $passage1,
                'solution' => 'Elders recalled how brass lamps once lit every evening courtyard before electric streetlamps arrived.',
                'options' => [
                    ['How brass lamps once lit every evening courtyard', true],
                    ['How wooden boats raced across the ocean at night', false],
                    ['How factories printed posters for weddings', false],
                    ['How bakers sold sweet loaves on the highway', false],
                ],
            ],
            [
                'name' => 'Why do handmade brass bowls remain prized today even though only a few artisans make them?',
                'description' => $passage1,
                'solution' => 'Their gleaming bowls remain prized gifts at weddings and family gatherings.',
                'options' => [
                    ['They remain prized gifts at weddings and family gatherings', true],
                    ['They are required by law in every classroom', false],
                    ['Electric streetlamps stopped working in the village', false],
                    ['They cost less than plastic cups', false],
                ],
            ],
            [
                'name' => 'What do younger apprentices watch closely, and what do they learn?',
                'description' => $passage1,
                'solution' => 'They watch closely and learn the steady rhythm of each strike.',
                'options' => [
                    ['The artisans hammering brass; the steady rhythm of each strike', true],
                    ['Elders lighting streetlamps; how to wire poles', false],
                    ['Visitors buying gifts; how to run a market stall', false],
                    ['Bakers kneading dough; how to fire a brick kiln', false],
                ],
            ],
            [
                'name' => 'What kind of village was it?',
                'description' => $passage1,
                'solution' => 'The opening sentence calls it "a quiet riverside village".',
                'options' => [
                    ['A quiet riverside village', true],
                    ['A crowded coastal port', false],
                    ['A dry desert hamlet', false],
                    ['A snowy mountain village', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Younger apprentices learn the steady _______ of each strike.',
                'description' => $passage1,
                'solution' => 'The passage states: "learning the steady rhythm of each strike."',
                'options' => [
                    ['rhythm', true],
                    ['silence', false],
                    ['shine', false],
                    ['weight', false],
                ],
            ],
            [
                'name' => 'True or False: Brass lamps were lit in morning classrooms rather than evening courtyards.',
                'description' => $passage1,
                'solution' => 'False. Elders recalled how brass lamps once lit every evening courtyard.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'Where did the traveller pause at dawn, and what did she listen to?',
                'description' => $passage2,
                'solution' => 'She paused beside a ridge to listen to birds calling from dense green canopies below.',
                'options' => [
                    ['Beside a ridge; birds calling from dense green canopies below', true],
                    ['Inside a tea estate; workers harvesting fresh leaves', false],
                    ['At a harbour pier; fishing boats returning home', false],
                    ['Under a banyan tree; squirrels chattering overhead', false],
                ],
            ],
            [
                'name' => 'What brushed her ankles along the path, and what drifted past?',
                'description' => $passage2,
                'solution' => 'Wild ferns brushed her ankles as cool mountain air drifted past.',
                'options' => [
                    ['Wild ferns; cool mountain air', true],
                    ['Dry sand; hot summer wind', false],
                    ['Snowflakes; icy river mist', false],
                    ['Silver-oak branches; factory smoke', false],
                ],
            ],
            [
                'name' => 'What did she reach when she continued upward?',
                'description' => $passage2,
                'solution' => 'She reached an open viewpoint where rolling hills stretched into the distance.',
                'options' => [
                    ['An open viewpoint where rolling hills stretched into the distance', true],
                    ['A closed gate outside a railway station', false],
                    ['A narrow concrete lane in a city', false],
                    ['A deep valley beside a dry pond', false],
                ],
            ],
            [
                'name' => 'What time of day did she pause beside the ridge?',
                'description' => $passage2,
                'solution' => 'The opening sentence says "At dawn on a misty hill trail".',
                'options' => [
                    ['At dawn', true],
                    ['At midnight', false],
                    ['In late afternoon', false],
                    ['At midday', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: What is the main theme of this passage?',
                'description' => $passage2,
                'solution' => 'Early-morning mountain walking offers peaceful sensory details and wide views of the hills.',
                'options' => [
                    ['Early-morning mountain walking offers peaceful sensory details and wide views of the hills', true],
                    ['Mountain trails have no ferns or birds', false],
                    ['The traveller turned back before reaching any viewpoint', false],
                    ['Dense canopies only grow in deserts', false],
                ],
            ],
            [
                'name' => 'True or False: Dense green canopies lay below the ridge where she paused.',
                'description' => $passage2,
                'solution' => 'True. The passage states birds called from dense green canopies below.',
                'options' => [
                    ['True', true],
                    ['False', false],
                ],
            ],

            // Section B — Grammar & Vocabulary (Q13-Q42)
            [
                'name' => 'Match "fragrance" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, COLLOCATIONS & HETERONYMS',
                'solution' => '"Fragrance" means a pleasant, sweet smell or aroma.',
                'options' => [
                    ['a sweet or pleasant smell', true],
                    ['a foul odour', false],
                    ['a bright colour', false],
                    ['a gentle sound', false],
                ],
            ],
            [
                'name' => 'Match "open testimony" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, COLLOCATIONS & HETERONYMS',
                'solution' => '"Open testimony" means a clear public sign, witness, or proof of a character or quality.',
                'options' => [
                    ['a clear public sign or proof of a character or quality', true],
                    ['a secret rumour', false],
                    ['a closed courtroom door', false],
                    ['a written invoice', false],
                ],
            ],
            [
                'name' => 'Match "canopies" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, COLLOCATIONS & HETERONYMS',
                'solution' => '"Canopies" are roof-like coverings formed by the spreading branches and leaves of tall trees.',
                'options' => [
                    ['roof-like coverings formed by tree branches', true],
                    ['deep underground caves', false],
                    ['open sandy plains', false],
                    ['wooden bridges', false],
                ],
            ],
            [
                'name' => 'Match "trails" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, COLLOCATIONS & HETERONYMS',
                'solution' => '"Trails" are paths or tracks created by walking or passing through an area.',
                'options' => [
                    ['paths created by walking', true],
                    ['heavy iron chains', false],
                    ['rainwater channels', false],
                    ['flower beds', false],
                ],
            ],
            [
                'name' => 'Match "most decorated" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, COLLOCATIONS & HETERONYMS',
                'solution' => '"Most decorated" means having received the maximum awards or medals for bravery in war.',
                'options' => [
                    ['having received the maximum awards for bravery in war', true],
                    ['painted with bright flowers', false],
                    ['covered in silk ribbons', false],
                    ['tallest in the regiment', false],
                ],
            ],
            [
                'name' => 'Choose the natural English collocation:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, COLLOCATIONS & HETERONYMS',
                'solution' => '"How old are you?" is the standard, natural English collocation.',
                'options' => [
                    ['How old are you?', true],
                    ['How young are you?', false],
                    ['How tall old are you?', false],
                    ['What old are you?', false],
                ],
            ],
            [
                'name' => 'Complete the collocation from the text: tales of _______',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, COLLOCATIONS & HETERONYMS',
                'solution' => 'The natural collocation from "Coorg" is "tales of valour".',
                'options' => [
                    ['valour', true],
                    ['silence', false],
                    ['bread', false],
                    ['chalk', false],
                ],
            ],
            [
                'name' => 'In "When shot at, the dove dove into the bushes", identify the two meanings of "dove":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, COLLOCATIONS & HETERONYMS',
                'solution' => 'The noun "dove" (/dʌv/) is a pigeon-like bird; the verb "dove" (/doʊv/) means dived or plunged downward quickly.',
                'options' => [
                    ['a pigeon-like bird; dived/plunged downward quickly', true],
                    ['a wild cat; climbed upward', false],
                    ['a small flower; floated gently', false],
                    ['a river fish; swam sideways', false],
                ],
            ],

            // Compound Words, Phrasal Verbs & '-ing' / '-ed' Adjectives (Q21-Q28)
            [
                'name' => 'Fill in the blank (upkeep / downpour / undergo / dropout): The _______ rate for this accountancy course is very high.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COMPOUND WORDS, PHRASAL VERBS & -ING/-ED ADJECTIVES',
                'solution' => '"Dropout rate" refers to the rate of students leaving a course before finishing it.',
                'options' => [
                    ['dropout', true],
                    ['downpour', false],
                    ['upkeep', false],
                    ['undergo', false],
                ],
            ],
            [
                'name' => 'Fill in the blank (upkeep / downpour / undergo / walk-in): She went to the Enterprise Company to attend a _______ interview.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COMPOUND WORDS, PHRASAL VERBS & -ING/-ED ADJECTIVES',
                'solution' => 'A "walk-in" interview allows candidates to attend without a prior appointment.',
                'options' => [
                    ['walk-in', true],
                    ['downpour', false],
                    ['upkeep', false],
                    ['undergo', false],
                ],
            ],
            [
                'name' => 'Combine "throw" with "out" to mean remove forcefully: The Army attempted unsuccessfully to _______ the Government.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COMPOUND WORDS, PHRASAL VERBS & -ING/-ED ADJECTIVES',
                'solution' => '"Throw out" (here "overthrow" / "throw out") means to force out of power; from the prompt, "throw out".',
                'options' => [
                    ['throw out', true],
                    ['throw up', false],
                    ['throw on', false],
                    ['throw by', false],
                ],
            ],
            [
                'name' => 'Combine "look" with "out" to form a noun meaning point of view: Gautama\'s _______ on life changed when he realised that the world is full of sorrow.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COMPOUND WORDS, PHRASAL VERBS & -ING/-ED ADJECTIVES',
                'solution' => '"Outlook" means a person\'s point of view or general attitude to life.',
                'options' => [
                    ['outlook', true],
                    ['onlook', false],
                    ['lookin', false],
                    ['overlook', false],
                ],
            ],
            [
                'name' => 'Combine "cast" with "down" to mean dejected/sad: Rakesh seemed unusually _______ after the game.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COMPOUND WORDS, PHRASAL VERBS & -ING/-ED ADJECTIVES',
                'solution' => '"Downcast" means dejected, low-spirited, or sad.',
                'options' => [
                    ['downcast', true],
                    ['castdown', false],
                    ['upcast', false],
                    ['overcast', false],
                ],
            ],
            [
                'name' => 'Choose the right adjective: Chess is an _______ game.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COMPOUND WORDS, PHRASAL VERBS & -ING/-ED ADJECTIVES',
                'solution' => 'Use "-ing" ("interesting") to describe the quality of the game.',
                'options' => [
                    ['interesting', true],
                    ['interested', false],
                ],
            ],
            [
                'name' => 'Choose the right adjective: I am very _______ in chess.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COMPOUND WORDS, PHRASAL VERBS & -ING/-ED ADJECTIVES',
                'solution' => 'Use "-ed" ("interested") to describe the speaker\'s personal feeling.',
                'options' => [
                    ['interested', true],
                    ['interesting', false],
                ],
            ],
            [
                'name' => 'Choose the right adjective: Are all your school books this _______?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COMPOUND WORDS, PHRASAL VERBS & -ING/-ED ADJECTIVES',
                'solution' => 'Use "-ing" ("boring") to describe the quality of the books.',
                'options' => [
                    ['boring', true],
                    ['bored', false],
                ],
            ],

            // Unit Knowledge & Poetic Devices Checks (Q29-Q42)
            [
                'name' => 'In "A Baker from Goa", how many times a day did the baker visit during the author\'s childhood, and how were monthly accounts recorded?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'He visited at least twice a day (morning selling round and returning with an empty basket), and monthly accounts were recorded on some wall in pencil.',
                'options' => [
                    ['At least twice a day; monthly accounts recorded on some wall in pencil', true],
                    ['Once a week; recorded in a computer spreadsheet', false],
                    ['Three times a night; stamped in a blue ledger', false],
                    ['Once a month; carved into a wooden bench', false],
                ],
            ],
            [
                'name' => 'What did children long for from the baker, and how did they try to look into his basket?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'They longed for bread-bangles chosen carefully (or sweet bread of special make) and climbed a bench or the parapet to peep inside.',
                'options' => [
                    ['Bread-bangles or sweet bread; by climbing a bench or the parapet to peep inside', true],
                    ['Spiced tea leaves; by opening the kitchen door', false],
                    ['Brass lamps; by standing on a stone bridge', false],
                    ['Clay toys; by waiting at the railway gate', false],
                ],
            ],
            [
                'name' => 'In "Coorg", what supports the possible Arabic origin of Kodavu people, and who was the first Chief of the Indian Army from Coorg?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'The long black coat with an embroidered waist-belt called "kuppia" resembles the "kuffia" worn by Arabs; General Cariappa was the first Chief of the Indian Army from Coorg.',
                'options' => [
                    ['The long black coat with embroidered waist-belt ("kuppia") resembling "kuffia"; General Cariappa', true],
                    ['Bamboo hats resembling umbrellas; Major Somnath Sharma', false],
                    ['Silk scarves from China; Dr. Verghese Kurien', false],
                    ['Leather boots from Europe; Admiral Verma', false],
                ],
            ],
            [
                'name' => 'Which major routes connect Bangalore to Coorg, and what is Coorg\'s district headquarters?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'About 250–260 km via Mysore or via Neelamangal, Kunigal, Chanrayanapatna; the district headquarters is Madikeri.',
                'options' => [
                    ['Via Mysore or via Neelamangal, Kunigal, Chanrayanapatna; Madikeri', true],
                    ['Via Guwahati or Kolkata; Shillong', false],
                    ['Via Jaipur or Jodhpur; Udaipur', false],
                    ['Via Pune or Nashik; Lonar', false],
                ],
            ],
            [
                'name' => 'In "Tea from Assam", where were Rajvir and Pranjol travelling, and what is the name of the tea estate managed by Pranjol\'s father?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'They got off at Mariani junction and drove to Dhekiabari Tea Estate in Upper Assam, managed by Pranjol\'s father.',
                'options' => [
                    ['To Dhekiabari Tea Estate in Upper Assam (via Mariani junction)', true],
                    ['To Munnar Tea Estate in Kerala', false],
                    ['To Darjeeling Estate in West Bengal', false],
                    ['To Nilgiri Estate in Tamil Nadu', false],
                ],
            ],
            [
                'name' => 'When did tea first appear in China and Europe according to Rajvir\'s information?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'Tea was drunk in China as far back as 2700 B.C. (with words like tea, chai, chini from Chinese) and reached Europe in the sixteenth century first as medicine.',
                'options' => [
                    ['China: 2700 B.C.; Europe: sixteenth century (first as medicine)', true],
                    ['China: 1950 A.D.; Europe: twentieth century', false],
                    ['China: 500 A.D.; Europe: twelfth century as candy', false],
                    ['China: 100 B.C.; Europe: nineteenth century as fuel', false],
                ],
            ],
            [
                'name' => 'In "The Trees", how does the moon appear at the beginning of Stanza 3 versus at its end?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'At first the whole moon shines in a sky still open; by the end it appears broken like a mirror flashing in the crown of the tallest oak.',
                'options' => [
                    ['Whole in an open sky at first, then broken like a mirror flashing in the tallest oak\'s crown', true],
                    ['Hidden behind rainclouds throughout the entire poem', false],
                    ['Rising bright red above a concrete wall', false],
                    ['Turning into a small golden coin', false],
                ],
            ],
            [
                'name' => 'In "The Trees", what lingers inside the house as the trees move out at night?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'The smell of leaves and lichen still reaches like a voice into the rooms.',
                'options' => [
                    ['The smell of leaves and lichen still reaches into the rooms like a voice', true],
                    ['Heavy rainwater floods the hallway', false],
                    ['Birds build nests on the kitchen table', false],
                    ['The house becomes completely airtight and silent', false],
                ],
            ],
            [
                'name' => 'What does "reminiscing" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Reminiscing" means recalling or talking fondly about past events and memories.',
                'options' => [
                    ['Recalling past events fondly', true],
                    ['Forgetting childhood completely', false],
                    ['Planning a future journey', false],
                    ['Scolding a baker', false],
                ],
            ],
            [
                'name' => 'What does "extinguished" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Extinguished" means put out or stopped from burning (like a fire or flame).',
                'options' => [
                    ['Put out—like a fire or flame', true],
                    ['Lit brightly', false],
                    ['Heated gently', false],
                    ['Kept warm all day', false],
                ],
            ],
            [
                'name' => 'What does "drifted from" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Drifted from" means been carried along slowly and gently by air or water.',
                'options' => [
                    ['Been carried along gently by air', true],
                    ['Sunk rapidly under water', false],
                    ['Stayed nailed to a wall', false],
                    ['Broken into glass', false],
                ],
            ],
            [
                'name' => 'What does "mainstream" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Mainstream" refers to a tradition, culture, or trend that most people follow.',
                'options' => [
                    ['A tradition or culture that most people follow', true],
                    ['A tiny mountain stream', false],
                    ['A secret forest trail', false],
                    ['A single artisan\'s booth', false],
                ],
            ],
            [
                'name' => 'What does "strain" mean in "The leaves strain toward the glass"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Strain" means to make strong efforts to move, stretch, or push forward.',
                'options' => [
                    ['Make strong efforts to move or stretch', true],
                    ['Rest lazily indoors', false],
                    ['Fall off gently', false],
                    ['Dry up quickly', false],
                ],
            ],
            [
                'name' => 'What does "shuffling" mean in "long-cramped boughs shuffling under the roof"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Shuffling" means moving repeatedly or awkwardly from one position to another.',
                'options' => [
                    ['Moving repeatedly from one position to another', true],
                    ['Standing completely still', false],
                    ['Floating high above clouds', false],
                    ['Singing cheerfully', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'Tea Promotion Ad: Which option best advertises a tea blend highlighting refreshing aroma and soothing warmth?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Ad, Travel Note, Phrasals, Adjectives, Heteronyms, Heritage & Nature)',
                'solution' => 'A compelling tea ad highlights fresh origin, aroma, and comforting warmth concisely.',
                'options' => [
                    ['HIMALAYAN DAWN TEA — Pure garden freshness, delicate floral aroma, and soothing warmth in every golden cup!', true],
                    ['Tea leaves grow on green bushes.', false],
                    ['Dear Diary, I hiked up a ridge at dawn.', false],
                    ['Dropout, walk-in, outlook, downcast.', false],
                ],
            ],
            [
                'name' => 'Personal Travel Note: Which option weaves personal observations and sensory details into a short trip description?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Ad, Travel Note, Phrasals, Adjectives, Heteronyms, Heritage & Nature)',
                'solution' => 'Vivid travel writing blends sight, touch, and sound with personal wonder.',
                'options' => [
                    ['Wild ferns brushed my ankles on the misty trail as birds called from dense canopies below and rolling hills stretched into dawn light.', true],
                    ['Bangalore is 250 km from Coorg.', false],
                    ['NOTICE: Bus departs at 6 AM sharp.', false],
                    ['Kuppia, kuffia, pader, kabai.', false],
                ],
            ],
            [
                'name' => 'Phrasal Nouns/Verbs: Which option accurately uses words from the particle exercise (breakthrough, bypass, outlook, downcast)?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Ad, Travel Note, Phrasals, Adjectives, Heteronyms, Heritage & Nature)',
                'solution' => '"Downcast", "outlook", and "bypass" are all used naturally and accurately.',
                'options' => [
                    ['Though downcast after the delay, her positive outlook returned once the new bypass opened smoothly.', true],
                    ['She ate a downcast bowl of bypass.', false],
                    ['Outlook means throwing a ball outdoors.', false],
                    ['Breakthrough means sleeping late.', false],
                ],
            ],
            [
                'name' => 'Adjective Pairs in Coorg Context: Which option accurately uses "-ing" and "-ed" adjectives to describe Coorg?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Ad, Travel Note, Phrasals, Adjectives, Heteronyms, Heritage & Nature)',
                'solution' => '"Thrilling" and "fascinating" describe things/activities; "thrilled" and "interested" describe feelings.',
                'options' => [
                    ['River rafting in Coorg is thrilling, leaving travellers thrilled and deeply interested in the region\'s fascinating heritage.', true],
                    ['River rafting is thrilled, leaving travellers thrilling.', false],
                    ['The interesting hikers were bored by the boring view.', false],
                    ['Coorg is excited about the excited rainfall.', false],
                ],
            ],
            [
                'name' => 'Wordplay & Shifting Meanings: Which option accurately uses the same spelling with different meanings (refuse, dove, invalid)?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Ad, Travel Note, Phrasals, Adjectives, Heteronyms, Heritage & Nature)',
                'solution' => '"Dove" (bird vs. plunged) and "refuse" (reject vs. waste) demonstrate clear heteronym pairs.',
                'options' => [
                    ['The startled dove dove into the hedge. Villagers refuse to drop refuse near the clean river.', true],
                    ['The dove walked on a refuse ticket.', false],
                    ['Both uses of invalid always mean the same thing.', false],
                    ['How young are you is a standard greeting.', false],
                ],
            ],
            [
                'name' => 'Old Crafts & Modern Times: Which option best reflects on how traditional skills stay alive when communities value them?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Ad, Travel Note, Phrasals, Adjectives, Heteronyms, Heritage & Nature)',
                'solution' => 'Apprenticeship, festive demand, and community respect keep traditional crafts alive even in a modern era.',
                'options' => [
                    ['When families prize handmade goods for festivals and elders mentor young apprentices, traditional crafts thrive alongside modern life.', true],
                    ['Handmade brass and bread vanish the moment factories appear.', false],
                    ['Apprentices never learn anything by watching artisans.', false],
                    ['Modern towns have no use for traditional skills.', false],
                ],
            ],
            [
                'name' => 'Tea Culture & History: Which option accurately summarises how tea travelled from ancient legends to daily popularity?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Ad, Travel Note, Phrasals, Adjectives, Heteronyms, Heritage & Nature)',
                'solution' => 'Tea originated in ancient China (2700 B.C.) and Indian legends, reached Europe as medicine in the 16th century, and grew into a global daily beverage.',
                'options' => [
                    ['Rooted in ancient Chinese history and Indian legend, tea reached 16th-century Europe as medicine before becoming one of the world\'s most beloved daily drinks.', true],
                    ['Tea was first invented in Europe in the 1990s.', false],
                    ['Over eighty crore cups are drunk once a century.', false],
                    ['Bodhidharma banned tea plants from growing.', false],
                ],
            ],
            [
                'name' => 'Nature Breaking Free in "The Trees": Which option explains the imagery of roots, twigs, glass, and the moon?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Ad, Travel Note, Phrasals, Adjectives, Heteronyms, Heritage & Nature)',
                'solution' => 'Roots work to detach, stiff twigs push against glass, and the moon shatters like a mirror in the oak\'s crown—symbolising nature reclaiming freedom.',
                'options' => [
                    ['Disengaging roots, straining twigs, and breaking glass dramatise confinement ending, while the shattered moon mirrors nature\'s triumphant return to the forest.', true],
                    ['The glass keeps the trees safely indoors forever.', false],
                    ['The moon turns into a wooden baking tray.', false],
                    ['Roots and twigs refuse to move toward the wind.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Glimpses of India, Assessment-1',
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
