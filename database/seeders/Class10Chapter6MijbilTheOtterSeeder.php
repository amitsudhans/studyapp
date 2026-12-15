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

class Class10Chapter6MijbilTheOtterSeeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("Mijbil the Otter, Assessment") under CBSE/NCERT -> Class 10 -> English -> Chapter 6: Mijbil the Otter.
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
            .'When Ravi adopted a young ferret, he spent his first evening reading up on its diet and shelter before setting up a small wooden play tunnel in his study. '
            .'Within days the curious little animal was dashing through the tunnel, nudging a ping-pong ball across the rug, and pausing to tilt its head at every new sound. '
            .'Ravi smiled watching how quickly trust replaced shyness once the ferret felt safe.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'Early one November morning, grey mist crept silently over the harbour rooftops and wrapped the quiet streets in a soft hush. '
            .'Sitting on a low stone wall, a passer-by watched it drift past the old clock tower without making a single sound. '
            .'Within an hour the mist lifted, leaving the town bright under pale morning sunlight.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'What did Ravi do on his first evening after adopting a young ferret?',
                'description' => $passage1,
                'solution' => 'He read up on its diet and shelter before setting up a small wooden play tunnel in his study.',
                'options' => [
                    ['Read up on its diet and shelter and set up a small wooden play tunnel in his study', true],
                    ['Took it for a swim across the harbour before reading about its care', false],
                    ['Locked it inside a dark cellar for the entire week', false],
                    ['Left it outside in the rain without food or shelter', false],
                ],
            ],
            [
                'name' => "What did the curious little animal do within days in Ravi's study?",
                'description' => $passage1,
                'solution' => 'It was dashing through the tunnel, nudging a ping-pong ball across the rug, and pausing to tilt its head at every new sound.',
                'options' => [
                    ['Dashed through the tunnel, nudged a ping-pong ball across the rug, and tilted its head at new sounds', true],
                    ['Slept motionless in a corner and refused to move', false],
                    ['Chewed through the wooden tunnel and climbed the clock tower', false],
                    ['Barked loudly at passers-by from the windowsill', false],
                ],
            ],
            [
                'name' => 'How did Ravi feel as shyness gave way to trust?',
                'description' => $passage1,
                'solution' => 'Ravi smiled watching how quickly trust replaced shyness once the ferret felt safe.',
                'options' => [
                    ['He smiled with warmth and happiness', true],
                    ['He felt angry and impatient with the ferret', false],
                    ['He grew frightened of every sound in his study', false],
                    ['He regretted bringing the pet home', false],
                ],
            ],
            [
                'name' => 'Where did Ravi set up the small wooden play tunnel?',
                'description' => $passage1,
                'solution' => 'He set up a small wooden play tunnel in his study.',
                'options' => [
                    ['In his study', true],
                    ['On the harbour wall', false],
                    ['Beside the old clock tower', false],
                    ['In a neighbour\'s garage', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Within days the curious little animal was nudging a _______ across the rug.',
                'description' => $passage1,
                'solution' => 'The passage says: "nudging a ping-pong ball across the rug".',
                'options' => [
                    ['ping-pong ball', true],
                    ['glass marble', false],
                    ['stone pebble', false],
                    ['rubber boot', false],
                ],
            ],
            [
                'name' => "True or False: Ravi ignored the ferret's diet and shelter needs when he brought it home.",
                'description' => $passage1,
                'solution' => 'False. Ravi spent his first evening reading up on its diet and shelter before setting up the play tunnel.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'How did grey mist move over the harbour rooftops early one November morning?',
                'description' => $passage2,
                'solution' => 'The grey mist crept silently over the harbour rooftops and wrapped the quiet streets in a soft hush.',
                'options' => [
                    ['It crept silently over the harbour rooftops, wrapping streets in a soft hush', true],
                    ['It roared loudly like a thunderstorm over the harbour', false],
                    ['It rushed down the chimney in bright sparks', false],
                    ['It froze instantly into heavy hailstones', false],
                ],
            ],
            [
                'name' => 'Where did a passer-by sit, and what did that person watch?',
                'description' => $passage2,
                'solution' => 'Sitting on a low stone wall, the passer-by watched the mist drift past the old clock tower without making a single sound.',
                'options' => [
                    ['On a low stone wall; watched the mist drift silently past the old clock tower', true],
                    ['On a wooden bench; watched boats race across the bay', false],
                    ['On the rooftop; watched fireworks light up the sky', false],
                    ['Inside a café; watched rain flood the pavement', false],
                ],
            ],
            [
                'name' => 'What happened within an hour, and what did it leave behind?',
                'description' => $passage2,
                'solution' => 'Within an hour the mist lifted, leaving the town bright under pale morning sunlight.',
                'options' => [
                    ['The mist lifted, leaving the town bright under pale morning sunlight', true],
                    ['A heavy storm arrived, flooding the quiet streets', false],
                    ['Snow buried the low stone wall until evening', false],
                    ['Thick smoke darkened the clock tower all day', false],
                ],
            ],
            [
                'name' => 'Which month was it?',
                'description' => $passage2,
                'solution' => 'The opening sentence states: "Early one November morning".',
                'options' => [
                    ['November', true],
                    ['July', false],
                    ['March', false],
                    ['April', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: What is the main mood of this passage?',
                'description' => $passage2,
                'solution' => 'The passage conveys quiet, gentle movement in nature followed by clear morning light.',
                'options' => [
                    ['Quiet, gentle movement in nature followed by clear morning light', true],
                    ['A noisy thunderstorm flooding the streets', false],
                    ['Midday heat baking an empty desert', false],
                ],
            ],
            [
                'name' => 'True or False: The mist made loud clattering noises as it passed the clock tower.',
                'description' => $passage2,
                'solution' => 'False. It drifted past the old clock tower "without making a single sound".',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section B — Vocabulary, Idioms & Quantity Phrases (Q13-Q20)
            [
                'name' => 'Match "crossed my mind" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Vocabulary, Idioms & Quantity Phrases)',
                'solution' => '"Crossed my mind" means a thought came into my mind.',
                'options' => [
                    ['a thought came into my mind', true],
                    ['lost my memory', false],
                    ['changed my address suddenly', false],
                    ['refused to listen to advice', false],
                ],
            ],
            [
                'name' => 'Match "a stone\'s throw" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Vocabulary, Idioms & Quantity Phrases)',
                'solution' => '"A stone\'s throw" means a very short distance.',
                'options' => [
                    ['a very short distance', true],
                    ['a rocky hill', false],
                    ['a heavy mountain range', false],
                    ['a dangerous waterfall', false],
                ],
            ],
            [
                'name' => 'Match "thraldom" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Vocabulary, Idioms & Quantity Phrases)',
                'solution' => '"Thraldom" means being under the control of something.',
                'options' => [
                    ['being under the control of something', true],
                    ['complete freedom from rules', false],
                    ['a cheerful festival song', false],
                    ['a brief afternoon nap', false],
                ],
            ],
            [
                'name' => 'Match "apathy" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Vocabulary, Idioms & Quantity Phrases)',
                'solution' => '"Apathy" means lack of interest or enthusiasm.',
                'options' => [
                    ['lack of interest or enthusiasm', true],
                    ['intense excitement', false],
                    ['deep loyalty to friends', false],
                    ['sudden burst of laughter', false],
                ],
            ],
            [
                'name' => 'Match "fumbling" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Vocabulary, Idioms & Quantity Phrases)',
                'solution' => '"Fumbling" means trying to do something clumsily.',
                'options' => [
                    ['trying to do something clumsily', true],
                    ['completing a task effortlessly', false],
                    ['running smoothly downhill', false],
                    ['whispering a secret quietly', false],
                ],
            ],
            [
                'name' => 'Match "dreaded" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Vocabulary, Idioms & Quantity Phrases)',
                'solution' => '"Dreaded" means feared something that might happen in the future.',
                'options' => [
                    ['feared something that might happen in the future', true],
                    ['looked forward to eagerly', false],
                    ['celebrated loudly with friends', false],
                    ['ignored completely without care', false],
                ],
            ],
            [
                'name' => 'Fill in with the right quantity phrase: Because of these factories, _______ smoke hangs over the city.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Vocabulary, Idioms & Quantity Phrases)',
                'solution' => 'The natural collocation is "a cloud of smoke".',
                'options' => [
                    ['a cloud of', true],
                    ['a piece of', false],
                    ['a bunch of', false],
                    ['a lump of', false],
                ],
            ],
            [
                'name' => 'Fill in with the right quantity phrase: He gave me _______ flowers on my birthday.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Vocabulary, Idioms & Quantity Phrases)',
                'solution' => 'The natural collocation is "a bunch of flowers".',
                'options' => [
                    ['a bunch of', true],
                    ['a piece of', false],
                    ['a cloud of', false],
                    ['a lump of', false],
                ],
            ],

            // Section B — 'Would' vs. 'Used To' & Noun Modifiers (Q21-Q28)
            [
                'name' => 'Choose would / used to for a past state/situation: Thirty years ago, more women _______ be housewives than now.',
                'description' => "SECTION B – GRAMMAR & VOCABULARY ('Would' vs. 'Used To' & Noun Modifiers)",
                'solution' => '"Used to" is required for past states or situations (like "be housewives").',
                'options' => [
                    ['used to', true],
                    ['would', false],
                ],
            ],
            [
                'name' => 'Choose would / used to for a past belief/state: When we were young, we _______ believe there were ghosts in school.',
                'description' => "SECTION B – GRAMMAR & VOCABULARY ('Would' vs. 'Used To' & Noun Modifiers)",
                'solution' => '"Used to" expresses past beliefs and states.',
                'options' => [
                    ['used to', true],
                    ['would', false],
                ],
            ],
            [
                'name' => 'Choose would / used to for a repeated past action: Every evening we _______ take long walks on the beach.',
                'description' => "SECTION B – GRAMMAR & VOCABULARY ('Would' vs. 'Used To' & Noun Modifiers)",
                'solution' => '"Would" expresses repeated past actions such as taking evening walks.',
                'options' => [
                    ['would', true],
                    ['used to', false],
                ],
            ],
            [
                'name' => 'Identify the modifier type in "An otter fixation":',
                'description' => "SECTION B – GRAMMAR & VOCABULARY ('Would' vs. 'Used To' & Noun Modifiers)",
                'solution' => '"Otter" is a common noun modifying the noun "fixation" (noun modifier).',
                'options' => [
                    ['noun modifier', true],
                    ['proper noun modifier', false],
                    ['adjective plus verb', false],
                    ['adverb modifier', false],
                ],
            ],
            [
                'name' => 'Identify the modifier type in "The Tigris marshes":',
                'description' => "SECTION B – GRAMMAR & VOCABULARY ('Would' vs. 'Used To' & Noun Modifiers)",
                'solution' => '"Tigris" is a proper noun modifying "marshes" (proper noun modifier).',
                'options' => [
                    ['proper noun modifier', true],
                    ['adjective plus noun', false],
                    ['pronoun modifier', false],
                    ['verb modifier', false],
                ],
            ],
            [
                'name' => 'Identify the modifier type in "soft velvet fur":',
                'description' => "SECTION B – GRAMMAR & VOCABULARY ('Would' vs. 'Used To' & Noun Modifiers)",
                'solution' => '"Soft" (adjective) plus "velvet" (noun) modify "fur" (adjective plus noun).',
                'options' => [
                    ['adjective plus noun', true],
                    ['proper noun', false],
                    ['adverb plus verb', false],
                    ['prepositional phrase', false],
                ],
            ],
            [
                'name' => 'Match "flakes of" with a suitable noun:',
                'description' => "SECTION B – GRAMMAR & VOCABULARY ('Would' vs. 'Used To' & Noun Modifiers)",
                'solution' => 'The standard collocation is "flakes of snow".',
                'options' => [
                    ['snow', true],
                    ['stones', false],
                    ['wind', false],
                ],
            ],
            [
                'name' => 'Match "a gust of" with a suitable noun:',
                'description' => "SECTION B – GRAMMAR & VOCABULARY ('Would' vs. 'Used To' & Noun Modifiers)",
                'solution' => 'The standard collocation is "a gust of wind".',
                'options' => [
                    ['wind', true],
                    ['blood', false],
                    ['cotton', false],
                ],
            ],

            // Section B — Unit Knowledge & Poetic Devices Checks (Q29-Q42)
            [
                'name' => 'In "Mijbil the Otter", where did Gavin Maxwell live when his dog Jonnie died, and why did he think Camusfearna was suitable for an otter?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => 'He lived in a cottage in Camusfearna in the West Highlands of Scotland; it was ringed by water a stone\'s throw from its door.',
                'options' => [
                    ['In a cottage in Camusfearna, West Highlands of Scotland; ringed by water a stone\'s throw from its door', true],
                    ['In a flat in central London; close to busy traffic and tall towers', false],
                    ['In a desert fort in Rajasthan; surrounded by dry sand dunes', false],
                    ['In a farmhouse in Assam; far from any streams or ponds', false],
                ],
            ],
            [
                'name' => "What scientific name did zoologists give Mijbil's race, and how did Mij behave during his first twenty-four hours versus the second night?",
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => 'Zoologists named it Lutrogale perspicillata maxwelli (Maxwell\'s otter). He was aloof and indifferent at first, then slept in the crook of Maxwell\'s knees on the second night.',
                'options' => [
                    ['Lutrogale perspicillata maxwelli (Maxwell\'s otter); aloof and indifferent at first, then slept in the crook of Maxwell\'s knees', true],
                    ['Canis lupus maxwelli; playful on the first hour and hostile for a week', false],
                    ['Panthera tigris maxwelli; refused all water and hid under the table', false],
                    ['Felis catus maxwelli; slept on the roof and never entered the bedroom', false],
                ],
            ],
            [
                'name' => 'What did Mij do two days after his first bathroom trip, and how did he play with marbles?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => 'He escaped to the bathroom, fumbled with chromium taps to get a trickle and then a full flow of water; he lay on his back rolling two or more marbles up and down his belly.',
                'options' => [
                    ['Escaped to the bathroom and turned on chromium taps; lay on his back rolling marbles up and down his belly', true],
                    ['Locked the bathroom door and refused to touch water; buried marbles under the rug', false],
                    ['Spilled paint across the floor; threw marbles out of the aeroplane window', false],
                    ['Slept in the bathtub all day; ignored marbles completely', false],
                ],
            ],
            [
                'name' => 'What happened on the aeroplane when Mij got out of the box, and how did the air hostess help?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => 'He darted down the aircraft amid squawks and shrieks, a woman yelled "A rat!", Maxwell got curry on his face; the air hostess politely asked him to take his seat and helped find the otter.',
                'options' => [
                    ['Darted down the aisle amid shrieks and curry spilled on Maxwell\'s face; the air hostess stayed calm and helped find him', true],
                    ['Quietly slept under the seat; the pilot landed immediately in the sea', false],
                    ['Climbed into the overhead luggage bin; the hostess refused to speak to Maxwell', false],
                    ['Escaped onto the wing of the plane; passengers cheered calmly', false],
                ],
            ],
            [
                'name' => "What game did Mij invent with a ping-pong ball and Maxwell's damaged suitcase?",
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => 'He placed the ball on the high end of the sloping suitcase lid, dashed to the other end, crouched to ambush it as it rolled down, and trotted back to repeat.',
                'options' => [
                    ['Placed the ball on the high end of the sloping lid, dashed down to ambush it, and trotted back to repeat', true],
                    ['Stacked suitcases to build a bed and slept on top of the ping-pong ball', false],
                    ['Hid the ball inside his box and barked at Maxwell to search for it', false],
                    ['Bounced the ball against the ceiling until the lid snapped shut', false],
                ],
            ],
            [
                'name' => 'What compulsive habit did Mij develop outside the flat on his way home?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => 'He tugged Maxwell to a low two-foot wall beside a primary school and galloped its full thirty-yard length, distracting pupils and staff.',
                'options' => [
                    ['Tugging Maxwell to a low two-foot wall beside a primary school and galloping its full thirty-yard length', true],
                    ['Stopping at every bakery to beg for sweet bread rolls', false],
                    ['Refusing to walk past any streetlamps after dusk', false],
                    ['Chasing bicycles through the main market square', false],
                ],
            ],
            [
                'name' => 'In Carl Sandburg\'s poem "Fog", how does the fog arrive, sit, and move on?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => 'It arrives on little cat feet, sits looking over harbour and city on silent haunches, and then moves on.',
                'options' => [
                    ['Arrives on little cat feet; sits looking over harbour and city on silent haunches; then moves on', true],
                    ['Crashes down with thunder; floods the harbour; then freezes into snow', false],
                    ['Rides in on strong gusts of wind; circles the clock tower loudly; then vanishes instantly', false],
                    ['Creeps like a snail on dry leaves; sleeps indoors; then turns into rain', false],
                ],
            ],
            [
                'name' => 'Does Sandburg use a traditional rhyme scheme in "Fog", and what is poetry without an obvious rhythm or rhyme called?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => 'No; poetry without an obvious rhythm or rhyme is called free verse.',
                'options' => [
                    ['No; free verse', true],
                    ['Yes; a Shakespearean sonnet', false],
                    ['Yes; a rhyming couplet ballad', false],
                    ['No; a five-line limerick', false],
                ],
            ],
            [
                'name' => 'What does "squirmed" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => '"Squirmed" means twisted or wriggled about.',
                'options' => [
                    ['twisted or wriggled about', true],
                    ['slept soundly', false],
                    ['stood completely still', false],
                    ['spoke in a whisper', false],
                ],
            ],
            [
                'name' => 'What does "fixation" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => '"Fixation" means a very strong attachment or feeling.',
                'options' => [
                    ['a very strong attachment or feeling', true],
                    ['a broken limb', false],
                    ['a casual passing glance', false],
                    ['a noisy disagreement', false],
                ],
            ],
            [
                'name' => 'What does "christened" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => '"Christened" means named.',
                'options' => [
                    ['named', true],
                    ['painted', false],
                    ['locked', false],
                    ['measured', false],
                ],
            ],
            [
                'name' => 'What does "ricochetting bullet" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => 'A ricochetting bullet is a bullet that changes direction after hitting a surface.',
                'options' => [
                    ['a bullet that changes direction after hitting a surface', true],
                    ['a silent arrow', false],
                    ['a flare fired into the sky', false],
                    ['a compass needle pointing north', false],
                ],
            ],
            [
                'name' => 'What does "nuzzle" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => '"Nuzzle" means to rub gently with the nose.',
                'options' => [
                    ['rub gently with the nose', true],
                    ['bite sharply', false],
                    ['scratch loudly', false],
                    ['leap backwards', false],
                ],
            ],
            [
                'name' => 'What does "on haunches" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => '"On haunches" means sitting with knees bent.',
                'options' => [
                    ['sitting with knees bent', true],
                    ['standing on tiptoes', false],
                    ['running at full speed', false],
                    ['floating in mid-air', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'Pet or Friend Description: Which option best describes a beloved pet or close friend by highlighting actions, habits, and likely feelings?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Description, Poem, Grammar, Play & Metaphor)',
                'solution' => 'An effective description blends concrete actions, recurring habits, and inferred feelings.',
                'options' => [
                    ['Every dusk he trots to the gate, nudges my hand playfully, and tilts his head until I smile—showing quiet loyalty and eagerness to be near.', true],
                    ['I have a pet. It exists in my house. It eats food.', false],
                    ['A pet is an animal found in the dictionary under the letter P.', false],
                    ['I forgot whether my friend has any habits or feelings at all.', false],
                ],
            ],
            [
                'name' => 'Storm-as-Animal Poem: Which set of lines best compares a storm to an animal, capturing movement, sound, force, and the sudden calm afterwards?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Description, Poem, Grammar, Play & Metaphor)',
                'solution' => 'A vivid storm-as-animal metaphor mirrors prowling, roaring, striking, and then settling quietly.',
                'options' => [
                    ['A lion leaps across the sky, roaring over bending trees; claws of lightning flash, then it curls away to sleep in hush.', true],
                    ['The weather chart predicts moderate humidity between two and four.', false],
                    ['Please carry an umbrella whenever rain is likely.', false],
                    ['Storms are made of clouds, air pressure, and moisture.', false],
                ],
            ],
            [
                'name' => "'Would' and 'Used To' in Sentences: Which option uses 'would' for repeated past actions and 'used to' for past states or habits accurately?",
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Description, Poem, Grammar, Play & Metaphor)',
                'solution' => 'Use "used to" for past states/situations ("used to live", "used to be") and "would" for repeated actions ("would walk").',
                'options' => [
                    ['We used to live near the river, where my grandfather would walk every morning; there used to be quiet reeds along the bank.', true],
                    ['We would live near the river, and there would be a tall hill behind the house.', false],
                    ['She would believe in ghosts when she would be five years old.', false],
                    ['Every Sunday we used to would visit the park together.', false],
                ],
            ],
            [
                'name' => 'Noun Modifiers in Phrases: Which option contains three accurate noun phrases combining modifiers (nouns, proper nouns, or adjectives) with nouns?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Description, Poem, Grammar, Play & Metaphor)',
                'solution' => 'Examples include "otter fixation" (noun modifier), "Tigris marshes" (proper noun modifier), and "soft velvet fur" (adjective + noun modifier).',
                'options' => [
                    ['an otter fixation; the Tigris marshes; soft velvet fur', true],
                    ['running quickly home; singing loudly outside; sleeping deeply', false],
                    ['under the table; across the street; beside the wall', false],
                    ['because it rained; although she tried; when he arrived', false],
                ],
            ],
            [
                'name' => 'Quantity Phrases in Context: Which option uses quantity expressions such as a piece of, a lump of, a pool of, or a huge heap of accurately?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Description, Poem, Grammar, Play & Metaphor)',
                'solution' => 'Natural collocations are "a pool of water", "a piece of chalk", and "a huge heap of dry leaves".',
                'options' => [
                    ['Rain left a pool of water on the path; she took a piece of chalk and swept a huge heap of dry leaves aside.', true],
                    ['She poured a piece of rain, ate a pool of chalk, and moved a cloud of stones.', false],
                    ['He carried a bunch of thunder and a gust of bricks.', false],
                    ['They collected a flake of laughter and a lump of breeze.', false],
                ],
            ],
            [
                'name' => "Otter Play & Intelligence: Which option best reflects Mij's playful intelligence with water, marbles, or his ping-pong ball game?",
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Description, Poem, Grammar, Play & Metaphor)',
                'solution' => 'Mij turns on taps himself, juggles marbles on his belly while lying on his back, and invents an ambush game with a ping-pong ball on a sloping suitcase.',
                'options' => [
                    ['Mij turned on chromium taps himself, rolled marbles on his belly, and invented an ambush game using a sloping suitcase and a ping-pong ball.', true],
                    ['Mij feared water, hid every marble, and slept inside his suitcase all day.', false],
                    ['Mij needed constant help to walk and never showed curiosity about toys.', false],
                    ['Mij only played when Maxwell forced him into a crowded cage.', false],
                ],
            ],
            [
                'name' => 'Travel & Wildlife Responsibility: Which option best reflects what changes in laws and care are needed today when keeping or transporting animals?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Description, Poem, Grammar, Play & Metaphor)',
                'solution' => 'Responsible care requires strict wildlife protection laws, natural habitats, humane transport, and avoiding keeping wild animals as casual pets.',
                'options' => [
                    ['Strict wildlife laws must protect wild species in natural habitats, while transport requires humane, ventilated carriers and trained supervision.', true],
                    ['Anyone should be allowed to capture any wild animal and carry it in a cardboard box.', false],
                    ['Animals do not need space, water, or care while travelling on aeroplanes.', false],
                    ['Wildlife laws should be removed so every home can keep exotic creatures.', false],
                ],
            ],
            [
                'name' => 'Metaphor in "Fog": Which option best explains how Sandburg compares fog to a cat without using the word "like"?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Description, Poem, Grammar, Play & Metaphor)',
                'solution' => 'Sandburg uses an implied metaphor—giving the fog "little cat feet" and "silent haunches" so it embodies a cat directly rather than using "like" or "as".',
                'options' => [
                    ['He uses an implied metaphor, giving fog "little cat feet" and "silent haunches" so it acts directly as a quiet, watchful cat without "like" or "as".', true],
                    ['He uses a simile repeating the word "like" at the start of every line.', false],
                    ['He describes a loud cat chasing mice down a crowded market lane.', false],
                    ['He lists scientific facts about condensation and sea temperature.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Mijbil the Otter, Assessment',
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
