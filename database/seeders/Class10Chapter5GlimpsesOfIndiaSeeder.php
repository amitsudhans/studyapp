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

class Class10Chapter5GlimpsesOfIndiaSeeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("Glimpses of India, Assessment") under CBSE/NCERT -> Class 10 -> English -> Chapter 5: Glimpses of India.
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
            .'Early every morning in a coastal town, the rhythmic tap of a wooden staff announced a local potter\'s arrival before most neighbours had opened their shutters. '
            .'Children gathered near the lane to watch freshly shaped clay lamps arranged on woven trays, while elders chatted about how the craft had passed down through generations. '
            .'Even as factory-made goods appeared in market stalls, handmade clayware kept its warm place in festive homes.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'Mist curled around tall silver-oak trees along a winding mountain road as a small jeep climbed toward a high tea estate. '
            .'Rows of neatly trimmed bushes stretched across the slopes, with workers moving briskly between green aisles during the morning harvest. '
            .'By noon the air felt cool and fragrant with damp earth and fresh leaves.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'What announced the local potter\'s arrival early every morning in the coastal town?',
                'description' => $passage1,
                'solution' => 'The rhythmic tap of a wooden staff announced the local potter\'s arrival.',
                'options' => [
                    ['The rhythmic tap of a wooden staff', true],
                    ['A loud brass bell from a temple', false],
                    ['The horn of a delivery truck', false],
                    ['A whistle from the nearby station', false],
                ],
            ],
            [
                'name' => 'What did children gather near the lane to watch, and what did elders chat about?',
                'description' => $passage1,
                'solution' => 'Children watched freshly shaped clay lamps on woven trays, while elders chatted about how the craft had passed down through generations.',
                'options' => [
                    ['Freshly shaped clay lamps on woven trays; how the craft passed down through generations', true],
                    ['Factory-made plastic toys; prices at the morning market', false],
                    ['Bakers selling sweet loaves; upcoming village weddings', false],
                    ['Fishermen repairing nets; tides along the shore', false],
                ],
            ],
            [
                'name' => 'How did handmade clayware keep its place in festive homes despite factory-made goods?',
                'description' => $passage1,
                'solution' => 'Even as factory-made goods appeared in market stalls, handmade clayware kept its warm place in festive homes.',
                'options' => [
                    ['It kept its warm, traditional place in festive homes', true],
                    ['Factory-made goods were banned from the town', false],
                    ['The potter gave away lamps for free every night', false],
                    ['Elders stopped buying anything from market stalls', false],
                ],
            ],
            [
                'name' => 'Where did children gather to watch the clay lamps?',
                'description' => $passage1,
                'solution' => 'The passage says "Children gathered near the lane".',
                'options' => [
                    ['Near the lane', true],
                    ['Inside the potter\'s kiln', false],
                    ['On the wooden shutters', false],
                    ['At the coastal jetty', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Freshly shaped clay lamps were arranged on _______ trays.',
                'description' => $passage1,
                'solution' => 'The passage states: "freshly shaped clay lamps arranged on woven trays".',
                'options' => [
                    ['woven', true],
                    ['metal', false],
                    ['glass', false],
                    ['plastic', false],
                ],
            ],
            [
                'name' => 'True or False: The craft had disappeared completely and no longer passed through generations.',
                'description' => $passage1,
                'solution' => 'False. Elders chatted about how the craft had passed down through generations and kept its warm place in festive homes.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'Where did mist curl along a winding mountain road, and what climbed toward a high tea estate?',
                'description' => $passage2,
                'solution' => 'Mist curled around tall silver-oak trees along a winding mountain road as a small jeep climbed toward a high tea estate.',
                'options' => [
                    ['Around tall silver-oak trees; a small jeep', true],
                    ['Around low bamboo huts; a bullock cart', false],
                    ['Around palm trees; a coastal ferry', false],
                    ['Around pine roots; an express train', false],
                ],
            ],
            [
                'name' => 'What stretched across the slopes, and how did workers move between the green aisles?',
                'description' => $passage2,
                'solution' => 'Rows of neatly trimmed bushes stretched across the slopes, with workers moving briskly between green aisles.',
                'options' => [
                    ['Rows of neatly trimmed bushes; workers moved briskly between green aisles', true],
                    ['Tall coffee trees; workers rested under stone arches', false],
                    ['Wide cornfields; workers marched slowly in a line', false],
                    ['Wild flower beds; workers stayed inside sheds', false],
                ],
            ],
            [
                'name' => 'What did the air feel like by noon?',
                'description' => $passage2,
                'solution' => 'By noon the air felt cool and fragrant with damp earth and fresh leaves.',
                'options' => [
                    ['Cool and fragrant with damp earth and fresh leaves', true],
                    ['Hot, dry, and dusty from summer winds', false],
                    ['Freezing with heavy hailstones', false],
                    ['Thick with factory smoke', false],
                ],
            ],
            [
                'name' => 'What kind of trees stood along the mountain road?',
                'description' => $passage2,
                'solution' => 'The passage names "tall silver-oak trees".',
                'options' => [
                    ['Tall silver-oak trees', true],
                    ['Short hemlock trees', false],
                    ['Banyan trees', false],
                    ['Coconut palms', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: What is the main focus of this passage?',
                'description' => $passage2,
                'solution' => 'A scenic journey into a tea-growing slope and the lively morning harvest activity.',
                'options' => [
                    ['A scenic journey into a tea-growing slope and the lively morning harvest activity', true],
                    ['A winter snowstorm blocking a desert highway', false],
                    ['Tea bushes grow without any pruning or harvesting', false],
                    ['The history of Goan village bakers', false],
                ],
            ],
            [
                'name' => 'True or False: The harvest took place at midnight in complete darkness.',
                'description' => $passage2,
                'solution' => 'False. Workers moved briskly during the morning harvest.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section B — Grammar & Vocabulary (Q13-Q42)
            [
                'name' => 'Match "reminiscing nostalgically" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, COLLOCATIONS & HETERONYMS',
                'solution' => '"Reminiscing nostalgically" means thinking fondly and warmly about past times.',
                'options' => [
                    ['thinking fondly of the past', true],
                    ['forgetting everything about childhood', false],
                    ['planning loudly for tomorrow', false],
                    ['arguing over old rules', false],
                ],
            ],
            [
                'name' => 'Match "heralding" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, COLLOCATIONS & HETERONYMS',
                'solution' => '"Heralding" means announcing or signalling the arrival of something.',
                'options' => [
                    ['announcing or signalling the arrival of something', true],
                    ['hiding quietly', false],
                    ['leaving without notice', false],
                    ['forgetting a promise', false],
                ],
            ],
            [
                'name' => 'Match "plump physique" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, COLLOCATIONS & HETERONYMS',
                'solution' => '"Plump physique" means a pleasantly fat or well-rounded body.',
                'options' => [
                    ['a pleasantly fat or well-rounded body', true],
                    ['a frail, thin frame', false],
                    ['a tall wooden chair', false],
                    ['a loose woollen coat', false],
                ],
            ],
            [
                'name' => 'Match "martial" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, COLLOCATIONS & HETERONYMS',
                'solution' => '"Martial" means relating to war, soldiers, or fighting.',
                'options' => [
                    ['having to do with war or fighting', true],
                    ['musical and gentle', false],
                    ['sweet and fruity', false],
                    ['sleepy and slow', false],
                ],
            ],
            [
                'name' => 'Match "panoramic view" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, COLLOCATIONS & HETERONYMS',
                'solution' => 'A "panoramic view" is a wide, sweeping view of an extensive area of land.',
                'options' => [
                    ['a view of a wide area of land', true],
                    ['a close-up of a single leaf', false],
                    ['a dark indoor corridor', false],
                    ['a map drawn on a postcard', false],
                ],
            ],
            [
                'name' => 'Choose the natural English collocation:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, COLLOCATIONS & HETERONYMS',
                'solution' => '"A pleasant person" is a natural English collocation.',
                'options' => [
                    ['a pleasant person', true],
                    ['a pleasant pillow', false],
                    ['a pleasant hammer', false],
                    ['a pleasant ceiling', false],
                ],
            ],
            [
                'name' => 'In "The dump was so full that it had to refuse more refuse", identify the two meanings of "refuse":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, COLLOCATIONS & HETERONYMS',
                'solution' => 'The verb "refuse" (/rɪˈfjuːz/) means decline/reject; the noun "refuse" (/ˈref.juːs/) means waste or garbage.',
                'options' => [
                    ['decline/reject; waste or garbage', true],
                    ['clean water; fresh bread', false],
                    ['collect; recycle', false],
                    ['hide; display', false],
                ],
            ],
            [
                'name' => 'In "The insurance was invalid for the invalid", identify the two meanings of "invalid":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, COLLOCATIONS & HETERONYMS',
                'solution' => 'The adjective "invalid" (/ɪnˈvæl.ɪd/) means not legally valid/void; the noun "invalid" (/ˈɪn.və.lɪd/) means a person made weak or disabled by illness or injury.',
                'options' => [
                    ['not legally valid/void; a person made weak or disabled by illness/injury', true],
                    ['an expired ticket; a young child', false],
                    ['very expensive; a healthy athlete', false],
                    ['legal and binding; a doctor', false],
                ],
            ],

            // Compound Words, Phrasal Verbs & '-ing' / '-ed' Adjectives (Q21-Q28)
            [
                'name' => 'Fill in the blank (upkeep / downpour / undergo / dropout): A heavy _______ has been forecast due to low pressure in the Bay of Bengal.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COMPOUND WORDS, PHRASAL VERBS & -ING/-ED ADJECTIVES',
                'solution' => 'A "downpour" is a heavy, sudden fall of rain.',
                'options' => [
                    ['downpour', true],
                    ['upkeep', false],
                    ['undergo', false],
                    ['dropout', false],
                ],
            ],
            [
                'name' => 'Fill in the blank (upkeep / downpour / undergo / dropout): Rakesh will _______ major surgery tomorrow morning.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COMPOUND WORDS, PHRASAL VERBS & -ING/-ED ADJECTIVES',
                'solution' => '"Undergo" means to experience or submit to something such as surgery or a test.',
                'options' => [
                    ['undergo', true],
                    ['upkeep', false],
                    ['downpour', false],
                    ['dropout', false],
                ],
            ],
            [
                'name' => 'Fill in the blank (upkeep / downpour / undergo / dropout): My brother is responsible for the _______ of our family property.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COMPOUND WORDS, PHRASAL VERBS & -ING/-ED ADJECTIVES',
                'solution' => '"Upkeep" means the regular maintenance and care needed to keep something in good condition.',
                'options' => [
                    ['upkeep', true],
                    ['downpour', false],
                    ['undergo', false],
                    ['dropout', false],
                ],
            ],
            [
                'name' => 'Combine "break" with a particle to mean a major discovery: Scientists are on the brink of a major _______ in cancer research.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COMPOUND WORDS, PHRASAL VERBS & -ING/-ED ADJECTIVES',
                'solution' => 'A "breakthrough" is a sudden, dramatic, and important discovery or development.',
                'options' => [
                    ['breakthrough', true],
                    ['breakover', false],
                    ['breakby', false],
                    ['breakup', false],
                ],
            ],
            [
                'name' => 'Combine "by" with "pass" to form a road term: The State Government plans to build a _______ to speed up traffic on the main highway.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COMPOUND WORDS, PHRASAL VERBS & -ING/-ED ADJECTIVES',
                'solution' => 'A "bypass" is a road passing around a town or its busy centre to provide an alternative route.',
                'options' => [
                    ['bypass', true],
                    ['passby', false],
                    ['overpass', false],
                    ['underpass', false],
                ],
            ],
            [
                'name' => 'Choose the right adjective: Going trekking in the Himalayas this summer is an _______ idea.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COMPOUND WORDS, PHRASAL VERBS & -ING/-ED ADJECTIVES',
                'solution' => 'Use "-ing" ("exciting") to describe the quality of the idea/thing.',
                'options' => [
                    ['exciting', true],
                    ['excited', false],
                ],
            ],
            [
                'name' => 'Choose the right adjective: We are very _______ about the trek.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COMPOUND WORDS, PHRASAL VERBS & -ING/-ED ADJECTIVES',
                'solution' => 'Use "-ed" ("excited") to describe how people feel.',
                'options' => [
                    ['excited', true],
                    ['exciting', false],
                ],
            ],
            [
                'name' => 'Choose the right adjective: He was _______ as he had no friends there.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: COMPOUND WORDS, PHRASAL VERBS & -ING/-ED ADJECTIVES',
                'solution' => 'Use "-ed" ("bored") to describe his personal feeling.',
                'options' => [
                    ['bored', true],
                    ['boring', false],
                ],
            ],

            // Unit Knowledge & Poetic Devices Checks (Q29-Q42)
            [
                'name' => 'In "A Baker from Goa", what are Goan bakers called, and what was their traditional Portuguese-era garment called "kabai"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'Goan bakers are called "pader"; the "kabai" was a single-piece long frock reaching down to the knees (later replaced by shirt and knee-length trousers).',
                'options' => [
                    ['Pader; a single-piece long frock reaching down to the knees', true],
                    ['Babu; a long woollen overcoat', false],
                    ['Chieftain; a silk saree with zari', false],
                    ['Tiller; a sleeveless cotton vest', false],
                ],
            ],
            [
                'name' => 'Why did bread and baked goods remain essential to Goan village life?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'Sweet bread (bol) is needed for marriage gifts, sandwiches for a daughter\'s engagement, bread for parties/feasts, and cakes and bolinhas for Christmas and other festivals.',
                'options' => [
                    ['Bol for marriage gifts, sandwiches for engagements, and cakes/bolinhas for Christmas and festivals', true],
                    ['They were used only as prizes in school races', false],
                    ['They were sold only once a year in summer', false],
                    ['No other food existed anywhere in Goa', false],
                ],
            ],
            [
                'name' => 'In "Coorg", what is Coorg\'s other name, what percentage is covered by evergreen rainforests, and which months are the best season to visit?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'Coorg is also called Kodagu; thirty per cent is covered by evergreen rainforests; September to March is the season of joy.',
                'options' => [
                    ['Kodagu; thirty per cent; September to March', true],
                    ['Mysuru; eighty per cent; May to August', false],
                    ['Ooty; ten per cent; January to December', false],
                    ['Darjeeling; fifty per cent; April to June', false],
                ],
            ],
            [
                'name' => 'Which adventure sports and river/wildlife detail are accurately mentioned in "Coorg"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'Coorg offers river rafting, canoeing, rappelling, rock climbing, and mountain biking; River Kaveri holds mahaseer fish, kingfishers, squirrels, langurs, and elephants.',
                'options' => [
                    ['River rafting, canoeing, rappelling, rock climbing; River Kaveri with mahaseer, kingfishers, and langurs', true],
                    ['Ice hockey and skiing; penguins and seals', false],
                    ['Submarine diving only; sharks and whales', false],
                    ['Camel racing in sand dunes', false],
                ],
            ],
            [
                'name' => 'In "Tea from Assam", how many cups of tea are drunk daily worldwide according to Rajvir, and what is the second-flush period?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'Over eighty crore cups of tea are drunk daily worldwide; the second-flush (sprouting) period lasts from May to July and yields the best tea.',
                'options' => [
                    ['Over eighty crore cups; May to July (yields the best tea)', true],
                    ['Ten lakh cups; December to February', false],
                    ['Five crore cups; August to October', false],
                    ['One billion cups; January to March', false],
                ],
            ],
            [
                'name' => 'Which Chinese and Indian legends about tea are shared by Rajvir in "Tea from Assam"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'A Chinese emperor boiled water and twigs\' leaves fell in, giving a delicious flavour; Buddhist ascetic Bodhidharma cut off his eyelids, from which ten tea plants grew whose leaves banished sleep.',
                'options' => [
                    ['Chinese emperor boiling water with falling twigs\' leaves; Bodhidharma\'s eyelids growing ten tea plants', true],
                    ['A king baking bread; a sailor crossing a desert', false],
                    ['A baker dropping yeast into hot milk', false],
                    ['Two brothers discovering tea inside a volcano', false],
                ],
            ],
            [
                'name' => 'In Adrienne Rich\'s poem "The Trees", what three things cannot happen in an empty, treeless forest in Stanza 1?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'In Stanza 1: no bird could sit, no insect hide, and no sun bury its feet in shadow.',
                'options' => [
                    ['No bird could sit, no insect hide, and no sun bury its feet in shadow', true],
                    ['No rain could fall, no river flow, and no cloud move', false],
                    ['No hiker could climb, no jeep pass, and no bell ring', false],
                    ['No flower could open, no bee hum, and no leaf drop', false],
                ],
            ],
            [
                'name' => 'How are the trees\' boughs compared in Stanza 2 of "The Trees"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'They are compared to "newly discharged patients / half-dazed, moving / to the clinic doors".',
                'options' => [
                    ['To newly discharged patients, half-dazed, moving to the clinic doors', true],
                    ['To marching soldiers on a parade ground', false],
                    ['To bright silver coins in a pocket', false],
                    ['To calm swimmers floating in the sea', false],
                ],
            ],
            [
                'name' => 'What does "rebuke" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Rebuke" means an expression of sharp disapproval or a scolding.',
                'options' => [
                    ['An expression of disapproval or a scolding', true],
                    ['Warm applause', false],
                    ['A friendly greeting', false],
                    ['Quiet laughter', false],
                ],
            ],
            [
                'name' => 'What does "laidback" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Laidback" means relaxed, easy-going, and not in a hurry.',
                'options' => [
                    ['Relaxed and not in a hurry', true],
                    ['Anxious and rushed', false],
                    ['Strict and formal', false],
                    ['Angry and loud', false],
                ],
            ],
            [
                'name' => 'What does "tales of valour" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Tales of valour" are stories of courage and bravery, usually in war.',
                'options' => [
                    ['Stories of courage and bravery, usually in war', true],
                    ['Bedtime fairy tales', false],
                    ['Market price lists', false],
                    ['Cooking recipes', false],
                ],
            ],
            [
                'name' => 'What does "disengage" mean in "The Trees"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Disengage" means to separate, detach, or free oneself from.',
                'options' => [
                    ['Separate or free oneself from', true],
                    ['Attach tightly', false],
                    ['Grow underground', false],
                    ['Hide behind glass', false],
                ],
            ],
            [
                'name' => 'What does "bough" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'A "bough" is a large main branch of a tree.',
                'options' => [
                    ['A main branch of a tree', true],
                    ['A small seed', false],
                    ['A fallen petal', false],
                    ['A wooden fence', false],
                ],
            ],
            [
                'name' => 'What does "lichen" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Lichen" is a crusty or bushy slow-growing plant-like growth on tree trunks or rocks formed by a fungus and alga.',
                'options' => [
                    ['Crusty or bushy growth on tree trunks/rocks formed by fungus and alga', true],
                    ['A type of coastal bird', false],
                    ['A tea leaf sprout', false],
                    ['A wooden baking tray', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'Tea Advertisement: Which option best advertises a tea brand highlighting freshness, aroma, and calming warmth?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Ad, Place Description, Compounds, Adjectives, Heteronyms & Unit 5 Themes)',
                'solution' => 'An appealing ad highlights freshness, rich aroma, origin, and calming warmth concisely.',
                'options' => [
                    ['ASSAM MIST TEA — Hand-picked second-flush leaves! Rich aroma, brisk warmth, and pure morning freshness in every sip. Taste the hills today!', true],
                    ['Dear Diary, I visited a tea estate in the hills.', false],
                    ['NOTICE: All students must submit essays.', false],
                    ['Downpour, upkeep, bypass, undergo.', false],
                ],
            ],
            [
                'name' => 'Place Description from Experience: Which option combines factual features with vivid personal impressions?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Ad, Place Description, Compounds, Adjectives, Heteronyms & Unit 5 Themes)',
                'solution' => 'Effective place writing blends facts (location, flora) with personal sensory impressions (cool air, mist, fragrance).',
                'options' => [
                    ['Climbing into Kodagu at 1,500 metres, cool coffee-scented mist brushed my face while distant blue hills opened into a breathtaking panorama.', true],
                    ['Coorg is a district in Karnataka.', false],
                    ['To The Editor, Please widen the highway bypass.', false],
                    ['Pader, kabai, bol, bolinhas.', false],
                ],
            ],
            [
                'name' => 'Compound Words in Sentences: Which option uses compound words (dropout, walk-in, breakthrough, bypass) accurately?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Ad, Place Description, Compounds, Adjectives, Heteronyms & Unit 5 Themes)',
                'solution' => '"Bypass", "breakthrough", and "walk-in" are all used naturally and accurately.',
                'options' => [
                    ['A new highway bypass reduced traffic outside the clinic, where scientists announced a medical breakthrough during a walk-in camp.', true],
                    ['She ate a breakthrough on the bypass downpour.', false],
                    ['Undergo means keeping a garden clean.', false],
                    ['The dropout sky rained heavily.', false],
                ],
            ],
            [
                'name' => '"-ing" and "-ed" Adjectives: Which option accurately contrasts an "-ing" quality adjective with an "-ed" feeling adjective?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Ad, Place Description, Compounds, Adjectives, Heteronyms & Unit 5 Themes)',
                'solution' => '"Exciting" describes the trek (quality); "excited" describes the hikers (feeling).',
                'options' => [
                    ['The trek to Coorg was exciting (quality), so all the students felt excited (feeling).', true],
                    ['The trek was excited, so the students felt exciting.', false],
                    ['He was boring because the film was bored.', false],
                    ['Both -ing and -ed always describe feelings only.', false],
                ],
            ],
            [
                'name' => 'Heteronyms in Context: Which option uses heteronyms (refuse, invalid) accurately across distinct meanings?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Ad, Place Description, Compounds, Adjectives, Heteronyms & Unit 5 Themes)',
                'solution' => '"Refuse" (reject vs. waste) and "invalid" (void vs. ill person) show clear shifts in meaning.',
                'options' => [
                    ['We must refuse to dump refuse near rivers. The invalid card was useless for the invalid patient.', true],
                    ['She ate fresh refuse with invalid jam.', false],
                    ['Both meanings of refuse are pronounced identically.', false],
                    ['A pleasant pillow smiled at the invalid.', false],
                ],
            ],
            [
                'name' => 'Tradition & Change in Goa: Which option explains how Goan bakers and their traditional craft have persisted over time?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Ad, Place Description, Compounds, Adjectives, Heteronyms & Unit 5 Themes)',
                'solution' => 'Though Portuguese rule ended, the mixers, moulders, furnaces, and festive role of bread (bol, bolinhas) kept the pader\'s craft alive.',
                'options' => [
                    ['Though the old Portuguese eaters have vanished, the furnaces, mixers, and festive demand for bol and bolinhas keep the pader\'s tradition alive.', true],
                    ['Goan bakers stopped baking bread completely fifty years ago.', false],
                    ['Festivals in Goa no longer include cakes or sweet bread.', false],
                    ['The kabai was made of iron plates.', false],
                ],
            ],
            [
                'name' => 'Culture & Landscape of Coorg: Which option accurately describes Coorg\'s natural beauty, martial heritage, or welcoming hospitality?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Ad, Place Description, Compounds, Adjectives, Heteronyms & Unit 5 Themes)',
                'solution' => 'Coorg blends misty rainforests and coffee estates with warm hospitality and proud martial traditions (Coorg Regiment, General Cariappa).',
                'options' => [
                    ['Known for rainforests, spices, and coffee estates, Coorg welcomes guests with warm hospitality and prides itself on a rich martial heritage.', true],
                    ['Coorg is a flat sandy desert with zero rainfall.', false],
                    ['Visitors are never welcomed inside Kodagu homes.', false],
                    ['Coorg has no rivers or adventure sports.', false],
                ],
            ],
            [
                'name' => 'Freedom & Nature in "The Trees": Which option explains what happens as the trees break free into the forest at night?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Ad, Place Description, Compounds, Adjectives, Heteronyms & Unit 5 Themes)',
                'solution' => 'Roots disengage, glass breaks, and trees stumble outward into the waiting night as the moon shatters like a mirror in the crown of the tallest oak.',
                'options' => [
                    ['Roots disengage and branches push out through breaking glass into the night wind, returning life to the empty forest under a shattered moon.', true],
                    ['The trees stay locked inside tiny pots forever.', false],
                    ['The forest burns down completely before morning.', false],
                    ['No birds or insects can ever return to trees.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Glimpses of India, Assessment',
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
