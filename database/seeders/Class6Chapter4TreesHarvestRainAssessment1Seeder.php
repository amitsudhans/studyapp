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

class Class6Chapter4TreesHarvestRainAssessment1Seeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("Trees, Harvest & Rain, Assessment-1") under CBSE/NCERT -> Class 6 -> English -> Chapter 4: Trees, Harvest & Rain.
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
            ['name' => 'Class 6', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(
            ['name' => 'English', 'syllabus_id' => $syllabus->id]
        );
        $chapter = Chapter::firstOrCreate(
            [
                'name' => 'Chapter 4: Trees, Harvest & Rain',
                'subject_id' => $subject->id,
                'standard_id' => $standard->id,
            ],
            ['syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (Questions 1–6)\n"
            ."Ananya visited her aunt's farm in the hills where rows of apple and plum trees grew along gentle slopes. "
            .'Beside the fence stood a sturdy walnut tree that had grown from a single nut planted years earlier. '
            .'Though strong winds and heavy snow sometimes tested the branches, every spring brought fresh leaves, buzzing bees, and sweet fruit that brought the whole family together.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'During a dry spell in early summer, Gopal walked past thirsty fields and watched the river level drop low. '
            .'At the local agricultural office, experts explained how monsoon winds form and why timely showers matter for sowing. '
            .'Two days later, thunder rumbled softly in the distance, cool drops fell on the dusty lane, and Gopal smiled as the dry soil began to drink in the water.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'Where did Ananya visit, and what grew along the gentle slopes?',
                'description' => $passage1,
                'solution' => "Ananya visited her aunt's farm in the hills, where rows of apple and plum trees grew along gentle slopes.",
                'options' => [
                    ["Her aunt's farm in the hills; rows of apple and plum trees grew there", true],
                    ['A busy city harbour; rows of coconut palms grew there', false],
                    ['A snowy desert; cacti grew along sand dunes', false],
                    ['A school basement; mushrooms grew on benches', false],
                ],
            ],
            [
                'name' => 'How had the sturdy walnut tree started?',
                'description' => $passage1,
                'solution' => 'It had grown from a single nut planted years earlier.',
                'options' => [
                    ['From a single nut planted years earlier', true],
                    ['From a plastic model bought at a fair', false],
                    ['From a wooden fence post', false],
                    ['From a fallen rainbow arc', false],
                ],
            ],
            [
                'name' => 'What weather challenges sometimes tested the branches?',
                'description' => $passage1,
                'solution' => 'Strong winds and heavy snow sometimes tested the branches.',
                'options' => [
                    ['Strong winds and heavy snow', true],
                    ['Boiling volcanic ash', false],
                    ['Earthquakes and ocean waves', false],
                    ['Hot desert sandstorms', false],
                ],
            ],
            [
                'name' => 'What did every spring bring to the farm and family?',
                'description' => $passage1,
                'solution' => 'Every spring brought fresh leaves, buzzing bees, and sweet fruit that brought the whole family together.',
                'options' => [
                    ['Fresh leaves, buzzing bees, and sweet fruit', true],
                    ['Locked doors and empty branches', false],
                    ['Thick fog and icy hailstones', false],
                    ['Dry leaves and bitter dust', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Buzzing _______ and sweet fruit arrived every spring.',
                'description' => $passage1,
                'solution' => 'The passage states: "fresh leaves, buzzing bees, and sweet fruit".',
                'options' => [
                    ['bees', true],
                    ['trucks', false],
                    ['fans', false],
                    ['bells', false],
                ],
            ],
            [
                'name' => 'True or False: No fruit or blossoms ever grew in the hillside orchard.',
                'description' => $passage1,
                'solution' => 'False. Apple, plum, and walnut trees grew there, bringing sweet fruit every spring.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'What did Gopal notice about the fields and river during the dry spell?',
                'description' => $passage2,
                'solution' => 'Gopal walked past thirsty fields and watched the river level drop low.',
                'options' => [
                    ['The fields were thirsty and the river level had dropped low', true],
                    ['The fields were flooded and the river overflowed', false],
                    ['Snow covered the river and roads', false],
                    ['Tall trees blocked the whole river', false],
                ],
            ],
            [
                'name' => 'What did experts at the agricultural office explain to Gopal?',
                'description' => $passage2,
                'solution' => 'Experts explained how monsoon winds form and why timely showers matter for sowing.',
                'options' => [
                    ['How monsoon winds form and why timely showers matter for sowing', true],
                    ['How to paint tractors bright yellow', false],
                    ['Why farmers should stop planting seeds forever', false],
                    ['How to build boats out of dry leaves', false],
                ],
            ],
            [
                'name' => "What happened two days after Gopal's visit?",
                'description' => $passage2,
                'solution' => 'Thunder rumbled softly in the distance, cool drops fell on the dusty lane, and dry soil drank in the water.',
                'options' => [
                    ['Thunder rumbled softly and cool raindrops fell on the dusty lane', true],
                    ['The river dried up completely for ten years', false],
                    ['A snowstorm froze the village wells', false],
                    ['Locusts ate every leaf in the hills', false],
                ],
            ],
            [
                'name' => 'Why did Gopal smile at the end of the passage?',
                'description' => $passage2,
                'solution' => 'Gopal smiled as the dry soil began to drink in the water.',
                'options' => [
                    ['Because the dry soil began to drink in the water', true],
                    ['Because he won a bicycle race', false],
                    ['Because he found gold coins on the lane', false],
                    ['Because school closed for winter holidays', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: What helped the dry soil recover after the wait?',
                'description' => $passage2,
                'solution' => 'Thunder, cool drops, and rain falling on the land helped the dry soil recover.',
                'options' => [
                    ['Thunder, cool drops, and rain falling on the land', true],
                    ['Cutting down all nearby trees', false],
                    ['Painting the soil green', false],
                    ['Covering the fields with plastic sheets', false],
                ],
            ],
            [
                'name' => 'True or False: Gopal remained sad even after the rain began to fall.',
                'description' => $passage2,
                'solution' => 'False. Gopal smiled as the dry soil began to drink in the water.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section B — Vocabulary: Synonyms, Antonyms, Taste Words & Homophones (Q13-Q20)
            [
                'name' => 'Identify the odd word out: chop, trim, slice, mince',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Synonyms, Antonyms, Taste Words & Homophones',
                'solution' => '"trim" means neaten or clip edges (like hair or hedges), while chop, slice, and mince are kitchen food-cutting actions.',
                'options' => [
                    ['trim', true],
                    ['chop', false],
                    ['slice', false],
                    ['mince', false],
                ],
            ],
            [
                'name' => 'Identify the odd word out: growing, blossoming, progressing, planting',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Odd One Out',
                'solution' => '"planting" is a human action done to a seed/plant, whereas growing, blossoming, and progressing describe development.',
                'options' => [
                    ['planting', true],
                    ['growing', false],
                    ['blossoming', false],
                    ['progressing', false],
                ],
            ],
            [
                'name' => 'Choose a suitable antonym for "narrow":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Antonyms',
                'solution' => '"wide" is the antonym of "narrow".',
                'options' => [
                    ['wide', true],
                    ['thin', false],
                    ['slim', false],
                    ['tight', false],
                ],
            ],
            [
                'name' => 'Choose a suitable antonym for "grumpy":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Antonyms',
                'solution' => '"cheerful" is the antonym of "grumpy".',
                'options' => [
                    ['cheerful', true],
                    ['bitter', false],
                    ['angry', false],
                    ['cranky', false],
                ],
            ],
            [
                'name' => 'Choose the right taste word for neem leaves or bitter gourd:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Taste Words',
                'solution' => 'Neem leaves and bitter gourd have a "bitter" taste.',
                'options' => [
                    ['bitter', true],
                    ['sweet', false],
                    ['salty', false],
                    ['bland', false],
                ],
            ],
            [
                'name' => 'Choose the right taste word for plain boiled rice or plain cottage cheese:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Taste Words',
                'solution' => 'Plain boiled rice and plain cottage cheese have a mild, "bland" taste.',
                'options' => [
                    ['bland', true],
                    ['spicy', false],
                    ['sour', false],
                    ['bitter', false],
                ],
            ],
            [
                'name' => 'Choose the correct homophone: The wind blew softly under the bright _______ (sun / son) over the valley.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Homophones',
                'solution' => '"sun" is the bright star in the sky.',
                'options' => [
                    ['sun', true],
                    ['son', false],
                ],
            ],
            [
                'name' => 'Choose the correct homophone: Every farmer hopes for timely _______ (rain / reign) on the crops.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Homophones',
                'solution' => '"rain" is water falling from clouds onto crops.',
                'options' => [
                    ['rain', true],
                    ['reign', false],
                ],
            ],

            // Section B — Tenses & Determiners (Q21-Q28)
            [
                'name' => 'Choose the right past verb form: She _______ (had finished / finish) her notes before the bell rang.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Tenses & Determiners',
                'solution' => 'An action completed before another past event ("rang") uses Past Perfect -> "had finished".',
                'options' => [
                    ['had finished', true],
                    ['finish', false],
                    ['is finishing', false],
                    ['finishes', false],
                ],
            ],
            [
                'name' => 'Choose the right past verb form: At sunset, the birds _______ (flew / were flying) back toward the forest.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Tenses',
                'solution' => 'An ongoing action at a specific past moment ("At sunset") uses Past Progressive -> "were flying".',
                'options' => [
                    ['were flying', true],
                    ['fly', false],
                    ['is flying', false],
                    ['has flown', false],
                ],
            ],
            [
                'name' => 'Choose the right present verb form: Farmers _______ (prepare / preparing) the soil before sowing seeds.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Tenses',
                'solution' => 'A general/habitual action with plural subject "Farmers" uses Simple Present -> "prepare".',
                'options' => [
                    ['prepare', true],
                    ['preparing', false],
                    ['prepares', false],
                    ['had prepare', false],
                ],
            ],
            [
                'name' => 'Choose the right present verb form: For years, villagers _______ (have protected / protecting) the sacred grove.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Tenses',
                'solution' => '"For years" up to the present with plural "villagers" uses Present Perfect -> "have protected".',
                'options' => [
                    ['have protected', true],
                    ['protecting', false],
                    ['has protected', false],
                    ['is protecting', false],
                ],
            ],
            [
                'name' => 'Choose the correct determiner: He had _______ (a few / little) patience left after waiting for hours.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Determiners',
                'solution' => '"patience" is an uncountable noun, so we use "little" (not "a few").',
                'options' => [
                    ['little', true],
                    ['a few', false],
                    ['many', false],
                    ['several', false],
                ],
            ],
            [
                'name' => 'Choose the correct determiner: _______ (Each / Every) sapling needs sunlight and care to grow tall.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Determiners',
                'solution' => '"Every" expresses a general truth true of all saplings without exception.',
                'options' => [
                    ['Every', true],
                    ['Several', false],
                    ['Much', false],
                    ['A little', false],
                ],
            ],
            [
                'name' => 'Choose the correct determiner: They did not find _______ (some / any) ripe mangoes on that branch.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Determiners',
                'solution' => 'In negative sentences ("did not find"), we use "any".',
                'options' => [
                    ['any', true],
                    ['some', false],
                    ['much', false],
                    ['every', false],
                ],
            ],
            [
                'name' => 'Choose the correct determiner: You may choose _______ (either / neither) the blue notebook or the green one.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Determiners',
                'solution' => '"either...or" pairs together to offer a choice between two items.',
                'options' => [
                    ['either', true],
                    ['neither', false],
                    ['much', false],
                    ['every', false],
                ],
            ],

            // Section B — Punctuation, Capitalisation, Poetic Devices & Syllables (Q29-Q36)
            [
                'name' => 'Punctuate and capitalise correctly: "grandma said we must save water every single day"',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Punctuation, Capitalisation, Poetic Devices & Syllables',
                'solution' => 'Capitalize "Grandma" and "We", place a comma after "said", enclose the speech in quotes, and end with a full stop.',
                'options' => [
                    ['Grandma said, "We must save water every single day."', true],
                    ['grandma said we must save water every single day.', false],
                    ['Grandma said "we must save water every single day?"', false],
                    ['Grandma Said, We Must Save Water Every Single Day', false],
                ],
            ],
            [
                'name' => 'Punctuate and capitalise correctly: "in february the cherry tree had pale pink blossoms"',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Punctuation & Capitalisation',
                'solution' => 'Capitalize "In" and "February", add a comma after "February", and end with a full stop.',
                'options' => [
                    ['In February, the cherry tree had pale pink blossoms.', true],
                    ['in february the cherry tree had pale pink blossoms.', false],
                    ['In february, the cherry tree had pale pink blossoms?', false],
                    ['In February The Cherry Tree Had Pale Pink Blossoms,', false],
                ],
            ],
            [
                'name' => 'Which punctuation mark is used to show possession or form contractions like "don\'t" and "Rakesh\'s"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Punctuation',
                'solution' => 'An apostrophe (\') is used to show possession and form contractions.',
                'options' => [
                    ["Apostrophe (')", true],
                    ['Colon (:)', false],
                    ['Semicolon (;)', false],
                    ['Question mark (?)', false],
                ],
            ],
            [
                'name' => 'Which poetic device repeats the same beginning consonant sound in nearby words?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Poetic Devices',
                'solution' => 'Alliteration repeats the same initial consonant sound in nearby words.',
                'options' => [
                    ['Alliteration', true],
                    ['Metaphor', false],
                    ['Simile', false],
                    ['Personification', false],
                ],
            ],
            [
                'name' => 'In a harvest song, what do rain, sun, and earth commonly represent?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Poetic Devices',
                'solution' => 'Rain, sun, and earth represent the life-giving forces of nature that nourish crops.',
                'options' => [
                    ['Life-giving forces of nature', true],
                    ['Tools for carpentry', false],
                    ['Toys in a schoolbag', false],
                    ['Rooms in a wooden house', false],
                ],
            ],
            [
                'name' => 'Which word has a silent letter: autumn / river?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Pronunciation & Silent Letters',
                'solution' => '"autumn" has a silent "n" at the end.',
                'options' => [
                    ['autumn', true],
                    ['river', false],
                ],
            ],
            [
                'name' => 'Count the number of syllables in "garden":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Syllables',
                'solution' => '"gar-den" has 2 syllables.',
                'options' => [
                    ['2', true],
                    ['3', false],
                    ['1', false],
                    ['4', false],
                ],
            ],
            [
                'name' => 'Count the number of syllables in "caterpillar":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Syllables',
                'solution' => '"cat-er-pil-lar" has 4 syllables.',
                'options' => [
                    ['4', true],
                    ['3', false],
                    ['2', false],
                    ['5', false],
                ],
            ],

            // Section B — More Vocabulary, Tenses & Environment/Farming Checks (Q37-Q42)
            [
                'name' => 'Choose a synonym for "generous":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary, Tenses & Farming Checks',
                'solution' => '"munificent" means very generous or giving freely.',
                'options' => [
                    ['munificent', true],
                    ['forlorn', false],
                    ['greedy', false],
                    ['timid', false],
                ],
            ],
            [
                'name' => 'Choose a synonym for "help or relief":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary',
                'solution' => '"succour" means help, aid, or relief given in difficulty.',
                'options' => [
                    ['succour', true],
                    ['scythe', false],
                    ['gloom', false],
                    ['drought', false],
                ],
            ],
            [
                'name' => 'Choose the right present verb form: Look! The clouds _______ (are gathering / gather) over the hills.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Tenses',
                'solution' => '"Look!" signals an action happening right now -> "are gathering".',
                'options' => [
                    ['are gathering', true],
                    ['gather', false],
                    ['gathered', false],
                    ['is gathering', false],
                ],
            ],
            [
                'name' => 'Choose the correct determiner: _______ (Many / Much) birds fly in V-shaped flocks during migration.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Determiners',
                'solution' => '"birds" is a countable plural noun, so we use "Many" (not "Much").',
                'options' => [
                    ['Many', true],
                    ['Much', false],
                    ['Little', false],
                    ['A little', false],
                ],
            ],
            [
                'name' => 'Which Indian conservationist is widely known as the "Tiger Man of India"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Environment & Conservation',
                'solution' => 'Kailash Sankhala is widely known as the "Tiger Man of India".',
                'options' => [
                    ['Kailash Sankhala', true],
                    ['Rabindranath Tagore', false],
                    ['Salim Ali', false],
                    ['M. Visvesvaraya', false],
                ],
            ],
            [
                'name' => 'What is "puddling" in rice cultivation?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Environment & Farming Checks',
                'solution' => 'In rice farming, "puddling" means soaking and tilling soil with water before transplanting seedlings.',
                'options' => [
                    ['Soaking and tilling soil with water before planting', true],
                    ['Drying harvested grain in the sun', false],
                    ['Roasting spices in a pan', false],
                    ['Picking apples off hill slopes', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'Caring for Living Things: Which short paragraph explains why patience and regular care are needed when growing plants?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Questions 43–50)',
                'solution' => 'It clearly connects steady watering, sunlight, and patience to healthy plant growth.',
                'options' => [
                    ['Growing healthy plants takes patience and steady daily care because roots and shoots develop slowly. Watering gently, loosening soil, and checking for pests protect young saplings. Over time, regular care rewards us with leaves, shade, and fruit.', true],
                    ['Seed pot soil water.', false],
                    ['Plants grow into tall walnut trees in five minutes.', false],
                    ['Ignoring plants completely makes them blossom faster.', false],
                ],
            ],
            [
                'name' => 'Cause & Effect in Farming: Which three short sentences show a cause-and-effect relationship connected to rain, soil, or crops?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Cause & Effect in Farming',
                'solution' => 'Each sentence clearly connects a farming cause (rain, composting, puddling) with its effect.',
                'options' => [
                    ['1. Because monsoon rain soaked the field, seeds sprouted quickly. 2. Adding natural compost makes soil rich, so crops grow stronger. 3. When rivers run dry, farmers must conserve every drop of water.', true],
                    ['1. Rain mud seed. 2. Soil crop farm. 3. River water.', false],
                    ['1. Dry dust makes crops float into the sky. 2. Compost turns water into rocks.', false],
                    ['1. Farmers never need rain or soil to grow rice.', false],
                ],
            ],
            [
                'name' => 'Welcoming the Rains: Which four-sentence response describes how plants, animals, and people react when rain arrives after a dry spell?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Welcoming the Rains',
                'solution' => 'It describes vivid reactions of plants, animals, and farmers/people welcoming rain after a dry spell.',
                'options' => [
                    ['When cool drops fell after a long dry spell, dusty leaves turned green again. Frogs croaked near filling ponds while birds shook water from their wings. Farmers smiled at the damp soil. The whole village felt refreshed!', true],
                    ['Rain pond frog soil.', false],
                    ['Everyone hid inside cupboards and cried when rain started.', false],
                    ['Plants dry up immediately when rainwater touches them.', false],
                ],
            ],
            [
                'name' => 'Magazine Article on Caring for Nature: Which short magazine article (title, byline, and body) explains why conserving trees and water protects our future?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Magazine Article',
                'solution' => 'It includes a clear title, byline, and concise explanation of why conserving trees and water protects our future.',
                'options' => [
                    ['Title: Green Earth, Bright Future | By: Eco-Club Reporter. Conserving trees and saving water protect clean air, fertile soil, and wildlife. Simple steps like planting saplings and fixing leaks keep communities healthy for generations.', true],
                    ['Title: Nature. By: Unknown. Nature is green.', false],
                    ['Wasting water and cutting trees improves our future.', false],
                    ['Article title water sapling.', false],
                ],
            ],
            [
                'name' => 'Slogan for Environmental Care: Which pair gives two short, memorable slogans encouraging people to plant trees or save water?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Environmental Slogans',
                'solution' => 'Both slogans are short, rhythmic, and inspire tree planting and water conservation.',
                'options' => [
                    ['1. "Plant a Tree Today, Breathe Easy Tomorrow!" 2. "Save Every Drop—Keep Our Future Green!"', true],
                    ['1. "Cut Down Every Forest!" 2. "Leave Taps Open All Night!"', false],
                    ['Tree drop air green.', false],
                    ['Nobody needs clean air or drinking water.', false],
                ],
            ],
            [
                'name' => 'Formal Letter on Local Water Shortage: Which concise formal letter to a Municipal Councillor asks for water conservation steps or rainwater harvesting in your ward?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Formal Letter',
                'solution' => 'It uses proper formal letter structure (recipient, subject, polite request, sign-off) for ward water conservation.',
                'options' => [
                    ['To The Municipal Councillor, Subject: Water Conservation in Our Ward. Respected Sir/Madam, Due to low summer water supply, we request rainwater harvesting pits and leak repairs in our ward. Thanking you, Yours sincerely, Ward Residents.', true],
                    ['Hi buddy, fix the taps right now! See ya!', false],
                    ['Ward tap pit summer.', false],
                    ['Please drain all ponds and close every well.', false],
                ],
            ],
            [
                'name' => 'Harvest & Gratitude Scene: Which four-sentence response describes a harvest gathering and the gratitude people feel for sun, rain, and soil?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Harvest & Gratitude Scene',
                'solution' => 'It paints a warm harvest scene highlighting community joy and thankfulness for sun, rain, and fertile soil.',
                'options' => [
                    ['Golden sheaves of grain filled the yard as neighbours celebrated the harvest. Folk songs and laughter echoed beneath the neem tree. Everyone thanked the sun, rain, and rich earth for the food. Sharing sweets made the evening unforgettable.', true],
                    ['Grain song neem sweet.', false],
                    ['Farmers threw all harvested crops into a muddy ditch.', false],
                    ['Sun, rain, and soil play no role in growing food.', false],
                ],
            ],
            [
                'name' => 'Respecting Nature & Farmers: Which three-sentence response shares how everyday choices—like avoiding waste and caring for green spaces—show respect for nature?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Respecting Nature & Farmers',
                'solution' => 'It links daily habits (finishing food, saving water, caring for parks/trees) directly to respecting farmers and nature.',
                'options' => [
                    ['Taking only as much food as we can finish honours the farmers who grew every grain. Turning off taps tightly and avoiding plastic litter protects rivers and soil. Caring for green spaces every day shows true respect for nature.', true],
                    ['Food tap plastic park.', false],
                    ['Throwing away half-eaten lunches helps farmers.', false],
                    ['Plastic wrappers make garden soil healthier.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Trees, Harvest & Rain, Assessment-1',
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
