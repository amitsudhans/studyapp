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

class Class10Chapter1ALetterToGodSeeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("A Letter to God, Assessment") under CBSE/NCERT -> Class 10 -> English -> Chapter 1: A Letter to God.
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
                'name' => 'Chapter 1: A Letter to God',
                'subject_id' => $subject->id,
                'standard_id' => $standard->id,
            ],
            ['syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (Questions 1–6)\n"
            .'After weeks of dry winds parched the terraced fields on the hillside, farmers watched the northern horizon eagerly for dark rainclouds. '
            .'When a sudden squall brought heavy hail instead of gentle showers, tender saplings were flattened within minutes. '
            .'Rather than giving in to despair, neighbours pooled seeds and tools at the village hall so every family could replant before the season ended.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'Walking home after a disappointing exam, Kabir felt his whole afternoon had been wasted in frustration. '
            .'Beneath an old banyan tree at the park gate, a sudden breeze shook bright yellow blossoms onto his shoulders while a squirrel chattered overhead. '
            .'That brief, unexpected pause lifted his heavy mood and reminded him to enjoy the rest of his evening.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'What parched the terraced fields on the hillside, and what did farmers watch for?',
                'description' => $passage1,
                'solution' => 'Weeks of dry winds parched the fields, and farmers watched the northern horizon eagerly for dark rainclouds.',
                'options' => [
                    ['Weeks of dry winds; dark rainclouds on the northern horizon', true],
                    ['Heavy coastal floods; rescue boats', false],
                    ['Winter frost; early morning sunshine', false],
                    ['Locust swarms; village postmen', false],
                ],
            ],
            [
                'name' => 'What happened instead of gentle showers, and how did it affect the tender saplings?',
                'description' => $passage1,
                'solution' => 'A sudden squall brought heavy hail instead of gentle showers, flattening the tender saplings within minutes.',
                'options' => [
                    ['A sudden squall brought heavy hail, flattening the tender saplings within minutes', true],
                    ['Warm sunlight made the saplings bloom early', false],
                    ['Soft mist watered the saplings gently all afternoon', false],
                    ['Strong winds blew away the village hall roof', false],
                ],
            ],
            [
                'name' => 'How did neighbours help one another at the village hall rather than giving in to despair?',
                'description' => $passage1,
                'solution' => 'Neighbours pooled seeds and tools at the village hall so every family could replant before the season ended.',
                'options' => [
                    ['They pooled seeds and tools so every family could replant before the season ended', true],
                    ['They sold their terraced fields and moved to the city', false],
                    ['They wrote letters asking strangers for silver coins', false],
                    ['They locked the village hall until next summer', false],
                ],
            ],
            [
                'name' => 'Where were the terraced fields located?',
                'description' => $passage1,
                'solution' => 'The passage states the terraced fields were on the hillside.',
                'options' => [
                    ['On the hillside', true],
                    ['In a sandy desert', false],
                    ['Beside a coastal jetty', false],
                    ['Inside a city park', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Neighbours pooled seeds and _______ at the village hall so every family could replant.',
                'description' => $passage1,
                'solution' => 'The passage states: "pooled seeds and tools at the village hall".',
                'options' => [
                    ['tools', true],
                    ['blankets', false],
                    ['umbrellas', false],
                    ['envelopes', false],
                ],
            ],
            [
                'name' => 'True or False: The farmers abandoned their land completely after the hailstorm.',
                'description' => $passage1,
                'solution' => 'False. Rather than giving in to despair, neighbours pooled seeds and tools so every family could replant.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'How did Kabir feel while walking home after his exam?',
                'description' => $passage2,
                'solution' => 'After a disappointing exam, Kabir felt his whole afternoon had been wasted in frustration.',
                'options' => [
                    ['Frustrated, feeling his whole afternoon had been wasted', true],
                    ['Thrilled and eager to celebrate', false],
                    ['Sleepy and bored', false],
                    ['Calm and relaxed', false],
                ],
            ],
            [
                'name' => 'What happened beneath the old banyan tree at the park gate?',
                'description' => $passage2,
                'solution' => 'A sudden breeze shook bright yellow blossoms onto his shoulders while a squirrel chattered overhead.',
                'options' => [
                    ['A sudden breeze shook bright yellow blossoms onto his shoulders while a squirrel chattered', true],
                    ['Heavy hailstones fell onto his notebook', false],
                    ['A crow dropped a shiny coin near his feet', false],
                    ['His friends waited with a silver trophy', false],
                ],
            ],
            [
                'name' => 'How did that brief moment affect Kabir\'s mood?',
                'description' => $passage2,
                'solution' => 'It lifted his heavy mood and reminded him to enjoy the rest of his evening.',
                'options' => [
                    ['It lifted his heavy mood and reminded him to enjoy the rest of his evening', true],
                    ['It made him even angrier about his exam', false],
                    ['It caused him to forget the way home', false],
                    ['It had no effect on his feelings', false],
                ],
            ],
            [
                'name' => 'What colour were the blossoms that fell onto Kabir\'s shoulders?',
                'description' => $passage2,
                'solution' => 'The passage describes them as "bright yellow blossoms".',
                'options' => [
                    ['Bright yellow', true],
                    ['Deep crimson', false],
                    ['Snow white', false],
                    ['Pale blue', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: What is the central theme of this passage?',
                'description' => $passage2,
                'solution' => 'A small, ordinary moment in nature can transform a gloomy mood and save the rest of one\'s day.',
                'options' => [
                    ['A small, ordinary moment in nature can transform a gloomy mood and save the rest of one\'s day', true],
                    ['Banyan trees only drop yellow blossoms during exams', false],
                    ['Kabir forgot his books under the tree', false],
                    ['Squirrels only chatter when it rains', false],
                ],
            ],
            [
                'name' => 'True or False: Kabir remained angry and frustrated even after passing the banyan tree.',
                'description' => $passage2,
                'solution' => 'False. That brief, unexpected pause lifted his heavy mood.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section B — Grammar & Vocabulary (Q13-Q42)
            [
                'name' => 'Match "crest" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, STORM NAMES & WORD USAGE',
                'solution' => '"Crest" means the top or highest part of a hill, ridge, or wave.',
                'options' => [
                    ['top of a hill or ridge', true],
                    ['deep valley', false],
                    ['sandy beach', false],
                    ['storm cloud', false],
                ],
            ],
            [
                'name' => 'Match "draped" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, STORM NAMES & WORD USAGE',
                'solution' => '"Draped" means covered or hung loosely as if with cloth or a curtain.',
                'options' => [
                    ['covered or hung loosely as with cloth', true],
                    ['uncovered and bare', false],
                    ['broken into pieces', false],
                    ['washed away cleanly', false],
                ],
            ],
            [
                'name' => 'Match "locusts" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, STORM NAMES & WORD USAGE',
                'solution' => '"Locusts" are insects (short-horned grasshoppers) that fly in large swarms and destroy crops.',
                'options' => [
                    ['insects that fly in large swarms and destroy crops', true],
                    ['harmless butterflies', false],
                    ['coastal seabirds', false],
                    ['raindrops turning to ice', false],
                ],
            ],
            [
                'name' => 'Match "amiable" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, STORM NAMES & WORD USAGE',
                'solution' => '"Amiable" means having a friendly, pleasant, and good-natured manner.',
                'options' => [
                    ['friendly and pleasant', true],
                    ['rude and harsh', false],
                    ['proud and distant', false],
                    ['lazy and slow', false],
                ],
            ],
            [
                'name' => 'Match "contentment" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, STORM NAMES & WORD USAGE',
                'solution' => '"Contentment" is a state of peaceful happiness and satisfaction.',
                'options' => [
                    ['a state of peaceful happiness and satisfaction', true],
                    ['bitter anger', false],
                    ['deep regret', false],
                    ['wild panic', false],
                ],
            ],
            [
                'name' => 'Name the storm: A violent tropical storm in which strong winds move in a circle (c _ _ _ _ _ _):',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, STORM NAMES & WORD USAGE',
                'solution' => 'A "cyclone" is a violent tropical storm with strong winds rotating in a circle.',
                'options' => [
                    ['cyclone', true],
                    ['tornado', false],
                    ['drizzle', false],
                    ['breeze', false],
                ],
            ],
            [
                'name' => 'Name the storm: A violent storm whose centre is a cloud in the shape of a funnel (_ _ _ n _ _ _):',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, STORM NAMES & WORD USAGE',
                'solution' => 'A "tornado" is a violent rotating storm whose centre forms a funnel-shaped cloud.',
                'options' => [
                    ['tornado', true],
                    ['cyclone', false],
                    ['typhoon', false],
                    ['gale', false],
                ],
            ],
            [
                'name' => 'Identify whether "hope" is used as a verb or a noun in: "There was a single hope: help from God."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, STORM NAMES & WORD USAGE',
                'solution' => 'Preceded by "a single", "hope" functions as a noun.',
                'options' => [
                    ['Noun', true],
                    ['Verb', false],
                ],
            ],

            // Non-Defining Relative Clauses, Negatives for Emphasis & Metaphors (Q21-Q28)
            [
                'name' => 'Join using "which" (non-defining relative clause): I often go to Mumbai, _______ is the commercial capital of India.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: RELATIVE CLAUSES, NEGATIVES & METAPHORS',
                'solution' => 'Use "which" after a comma for a non-defining relative clause describing a place/thing.',
                'options' => [
                    ['which', true],
                    ['who', false],
                    ['whom', false],
                    ['whose', false],
                ],
            ],
            [
                'name' => 'Join using "who" (non-defining relative clause): My mother, _______ cooks very well, is going to host a TV show on cooking.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: RELATIVE CLAUSES, NEGATIVES & METAPHORS',
                'solution' => 'Use "who" after a comma as the subject pronoun referring to a person ("My mother").',
                'options' => [
                    ['who', true],
                    ['which', false],
                    ['whom', false],
                    ['where', false],
                ],
            ],
            [
                'name' => 'Join using "whose": Lencho prayed to God, _______ eyes see into our minds.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: RELATIVE CLAUSES, NEGATIVES & METAPHORS',
                'solution' => '"Whose" shows possession ("God\'s eyes").',
                'options' => [
                    ['whose', true],
                    ['who', false],
                    ['which', false],
                    ['whom', false],
                ],
            ],
            [
                'name' => 'Join using "whom": This man, _______ I trusted, cheated me.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: RELATIVE CLAUSES, NEGATIVES & METAPHORS',
                'solution' => '"Whom" is the object relative pronoun ("I trusted him").',
                'options' => [
                    ['whom', true],
                    ['which', false],
                    ['whose', false],
                    ['where', false],
                ],
            ],
            [
                'name' => 'Identify the emphatic negative sentence in "A Letter to God" that means "The trees lost all their leaves":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: RELATIVE CLAUSES, NEGATIVES & METAPHORS',
                'solution' => '"Not a leaf remained on the trees" uses an emphatic negative ("Not a leaf") to stress total loss.',
                'options' => [
                    ['Not a leaf remained on the trees.', true],
                    ['Some leaves fell on the grass.', false],
                    ['The trees grew green shoots quickly.', false],
                    ['A few branches bent in the breeze.', false],
                ],
            ],
            [
                'name' => 'Identify the metaphor used for raindrops in "A Letter to God" and the quality compared:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: RELATIVE CLAUSES, NEGATIVES & METAPHORS',
                'solution' => 'Lencho calls raindrops "new coins" (big drops ten-cent pieces, little ones five-cent pieces) because rain brings value and wealth for a good harvest.',
                'options' => [
                    ['"new coins" — value/wealth for a good harvest', true],
                    ['"cold stones" — danger and destruction', false],
                    ['"white feathers" — lightness and warmth', false],
                    ['"dry leaves" — winter sleep', false],
                ],
            ],
            [
                'name' => 'Identify the metaphor used for Lencho in "Lencho was an ox of a man" and the quality compared:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: RELATIVE CLAUSES, NEGATIVES & METAPHORS',
                'solution' => '"An ox of a man" compares Lencho to an ox for his immense physical strength and tireless hard work in the fields.',
                'options' => [
                    ['"ox of a man" — immense physical strength and hard work', true],
                    ['"ox of a man" — laziness and slowness', false],
                    ['"ox of a man" — loud shouting', false],
                    ['"ox of a man" — fear of rain', false],
                ],
            ],
            [
                'name' => 'Identify the metaphor used for hailstones in "A Letter to God":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: RELATIVE CLAUSES, NEGATIVES & METAPHORS',
                'solution' => 'In the story, the hailstones are compared to "new silver coins" and "frozen pearls".',
                'options' => [
                    ['"new silver coins" or "frozen pearls"', true],
                    ['"dry leaves" or "dust"', false],
                    ['"golden sunbeams"', false],
                    ['"emerald hills"', false],
                ],
            ],

            // Unit Knowledge & Poetic Devices Checks (Q29-Q42)
            [
                'name' => 'In "A Letter to God", how much money does Lencho ask God for in his first letter, and how much does he actually receive?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'Lencho asks God for 100 pesos in order to sow his field again and live until the crop comes, and receives 70 pesos.',
                'options' => [
                    ['100 pesos asked; 70 pesos received', true],
                    ['50 pesos asked; 100 pesos received', false],
                    ['70 pesos asked; 30 pesos received', false],
                    ['200 pesos asked; 150 pesos received', false],
                ],
            ],
            [
                'name' => 'Why does the postmaster collect money from employees, give part of his salary, and sign the reply "God"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'He does so in order not to shake Lencho\'s deep, unwavering faith in God.',
                'options' => [
                    ['In order not to shake Lencho\'s deep faith in God', true],
                    ['To play a cruel joke on Lencho', false],
                    ['Because postal rules required him to pay', false],
                    ['To win a prize from the town mayor', false],
                ],
            ],
            [
                'name' => 'What is the irony at the end of "A Letter to God"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'Irony lies in Lencho calling the very post office employees who donated their own money "a bunch of crooks", suspecting them of stealing 30 pesos.',
                'options' => [
                    ['Lencho calls the very post office employees who helped him "a bunch of crooks", suspecting them of stealing 30 pesos', true],
                    ['Lencho thanks the postmaster personally for the gift', false],
                    ['The postmaster refuses to open Lencho\'s second letter', false],
                    ['The hailstorm stops before hitting the cornfield', false],
                ],
            ],
            [
                'name' => 'Name the two types of conflict illustrated in "A Letter to God":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'The story illustrates conflict between humans and nature (the hailstorm) and between humans themselves (Lencho suspecting the post office staff).',
                'options' => [
                    ['Between humans and nature, and between humans themselves', true],
                    ['Between cities and forests only', false],
                    ['Between birds and trees', false],
                    ['Between teachers and students', false],
                ],
            ],
            [
                'name' => 'In Robert Frost\'s "Dust of Snow", what bird shakes snow onto the poet, and from what kind of tree?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'A crow shakes down dust of snow from a hemlock tree (a poisonous tree).',
                'options' => [
                    ['A crow; a hemlock tree (a poisonous tree)', true],
                    ['A nightingale; an oak tree', false],
                    ['A sparrow; a banyan tree', false],
                    ['An eagle; a pine tree', false],
                ],
            ],
            [
                'name' => 'What does "rued" mean in "Of a day I had rued"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Rued" means held in regret or felt sorrow over.',
                'options' => [
                    ['Held in regret', true],
                    ['Celebrated joyfully', false],
                    ['Planned carefully', false],
                    ['Forgotten quickly', false],
                ],
            ],
            [
                'name' => 'In Robert Frost\'s "Fire and Ice", what human emotions do "fire" and "ice" symbolise?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'Fire symbolises burning desire, greed, avarice, lust, and fury; ice symbolises hatred, coldness, indifference, intolerance, and rigidity.',
                'options' => [
                    ['Fire: desire, greed, fury; Ice: hatred, coldness, indifference, intolerance', true],
                    ['Fire: joy and laughter; Ice: music and dance', false],
                    ['Fire: summer harvests; Ice: winter sports', false],
                    ['Fire: kindness; Ice: patience', false],
                ],
            ],
            [
                'name' => 'What is the rhyme scheme of "Dust of Snow"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'Both four-line stanzas follow an alternating rhyme pattern: ABAB CDCD.',
                'options' => [
                    ['ABAB CDCD', true],
                    ['AABB CCDD', false],
                    ['AAAA BBBB', false],
                    ['ABBA CDDC', false],
                ],
            ],
            [
                'name' => 'What does "conscience" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Conscience" is a person\'s moral inner sense of right and wrong.',
                'options' => [
                    ['An inner sense of right and wrong', true],
                    ['A loud singing voice', false],
                    ['A postal receipt', false],
                    ['A violent storm', false],
                ],
            ],
            [
                'name' => 'What does "peso" mean in "A Letter to God"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'A "peso" is the unit of currency used in several Latin American countries.',
                'options' => [
                    ['Currency of several Latin American countries', true],
                    ['A type of corn grain', false],
                    ['A wooden plough', false],
                    ['A mountain peak', false],
                ],
            ],
            [
                'name' => 'What does "hemlock" mean in "Dust of Snow"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Hemlock" is a poisonous plant or tree with small white flowers.',
                'options' => [
                    ['A poisonous plant or tree', true],
                    ['A sweet fruit tree', false],
                    ['A coastal palm', false],
                    ['A desert cactus', false],
                ],
            ],
            [
                'name' => 'What does "perish" mean in "Fire and Ice"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Perish" means to die, suffer ruin, or be destroyed.',
                'options' => [
                    ['Die or be destroyed', true],
                    ['Bloom brightly', false],
                    ['Grow stronger', false],
                    ['Travel far', false],
                ],
            ],
            [
                'name' => 'What does "suffice" mean in "Fire and Ice"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Suffice" means to be enough, sufficient, or adequate.',
                'options' => [
                    ['Be sufficient or enough', true],
                    ['Fail completely', false],
                    ['Freeze slowly', false],
                    ['Burn loudly', false],
                ],
            ],
            [
                'name' => 'On an India Post Money Order form, which section is sent back to the sender after the payee signs it?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'The M.O. Acknowledgement section (with the payee\'s signature) is detached and sent back to the sender as proof of payment.',
                'options' => [
                    ['The M.O. Acknowledgement section', true],
                    ['The Official Stamp box only', false],
                    ['The Envelope Flap', false],
                    ['The Postal Pin Directory', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'Water-Harvesting Poster: Which option includes a catchy title, practical action points, a slogan, and issuing authority?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Poster, Money Order Note, Vocabulary, Relative Clauses, Negatives, Metaphors & Literature)',
                'solution' => 'A complete awareness poster has a bold title, 3–4 practical actions, a memorable slogan, and an issuing authority.',
                'options' => [
                    ['SAVE SUMMER WATER, HARVEST MONSOON RAIN | Fix leaks, reuse greywater, build recharge pits! | "Every Drop Counts!" | Issued by Green Ward Club.', true],
                    ['Dear Diary, It hailed on our terrace today.', false],
                    ['To The Postmaster, Please send 100 pesos.', false],
                    ['Crest, locusts, cyclone, tornado.', false],
                ],
            ],
            [
                'name' => 'Money Order Note: Which option accurately explains the steps to send money through a Post Office Money Order?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Poster, Money Order Note, Vocabulary, Relative Clauses, Negatives, Metaphors & Literature)',
                'solution' => 'Sending a Money Order involves buying the form, filling details in BLOCK letters (plus optional message in Space for Communication), paying amount + charges, and keeping the counterfoil/acknowledgement.',
                'options' => [
                    ['Buy an M.O. form, fill payee details in BLOCK letters, add a short note in Space for Communication, pay the sum plus charges, and keep the receipt.', true],
                    ['Drop loose coins into a roadside postbox without a form.', false],
                    ['Write a five-line limerick on an envelope.', false],
                    ['Wait for a crow to deliver cash.', false],
                ],
            ],
            [
                'name' => 'Vocabulary & Storm Words: Which option uses Unit 1 words (amiable, contentment, cyclone, gale) accurately in context?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Poster, Money Order Note, Vocabulary, Relative Clauses, Negatives, Metaphors & Literature)',
                'solution' => '"Cyclone", "amiable", and "contentment" are all used accurately and naturally.',
                'options' => [
                    ['After the coastal cyclone passed, the amiable neighbours shared tools and felt quiet contentment seeing green shoots return.', true],
                    ['The amiable tornado smiled at the heavy contentment.', false],
                    ['She ate a bowl of cyclone with gale.', false],
                    ['Locusts are friendly household pets.', false],
                ],
            ],
            [
                'name' => 'Non-Defining Relative Clauses: Which option uses non-defining relative clauses (with commas) using who, whose, and which accurately?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Poster, Money Order Note, Vocabulary, Relative Clauses, Negatives, Metaphors & Literature)',
                'solution' => 'Non-defining clauses use commas and "who" (person), "whose" (possession), or "which" (thing/place).',
                'options' => [
                    ['The postmaster, who was amiable, helped Lencho. Jaipur, which is in Rajasthan, is famous. My friend, whose father farms, shared seeds.', true],
                    ['The postmaster, which was amiable, helped Lencho.', false],
                    ['Jaipur, who is in Rajasthan, is famous.', false],
                    ['My friend, whom father farms, shared seeds.', false],
                ],
            ],
            [
                'name' => 'Negatives for Emphasis: Which option uses negative words (no, not, nothing) for strong emphasis rather than simple absence?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Poster, Money Order Note, Vocabulary, Relative Clauses, Negatives, Metaphors & Literature)',
                'solution' => '"Not a single drop...", "nothing could shake...", and "no storm can break..." use negatives emphatically.',
                'options' => [
                    ['Not a single leaf remained after the squall, yet nothing could shake the farmers\' resolve—no storm can break a united village.', true],
                    ['There is no pen on the desk.', false],
                    ['He did not eat lunch at noon.', false],
                    ['We have not any chalk in class.', false],
                ],
            ],
            [
                'name' => 'Metaphors in Context: Which option contains original metaphors transferring a vivid quality from one thing to another?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Poster, Money Order Note, Vocabulary, Relative Clauses, Negatives, Metaphors & Literature)',
                'solution' => 'Calling blossoms "golden sparks", hope "a lighthouse", and hailstones "frozen pearls" creates vivid metaphors.',
                'options' => [
                    ['Hope was a lighthouse in the dark storm as yellow blossoms fell like—no, became—golden sparks lifting Kabir\'s heavy heart.', true],
                    ['The hailstones were cold and round.', false],
                    ['Kabir walked home beneath a banyan tree.', false],
                    ['A simile uses like or as.', false],
                ],
            ],
            [
                'name' => 'Faith, Gratitude & Irony: Which option accurately discusses how Lencho\'s faith contrasts with his attitude toward the post office staff?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Poster, Money Order Note, Vocabulary, Relative Clauses, Negatives, Metaphors & Literature)',
                'solution' => 'Lencho\'s absolute faith in God contrasts sharply with his suspicious, ungrateful accusation against the kind postal workers who actually helped him.',
                'options' => [
                    ['Lencho\'s blind faith in God contrasts sharply with his irony-filled suspicion—he trusts an unseen miracle yet calls his real human helpers "crooks".', true],
                    ['Lencho thanked the postmaster warmly and never doubted anyone.', false],
                    ['The postmaster stole 30 pesos from Lencho\'s envelope.', false],
                    ['Faith and gratitude are identical in the story.', false],
                ],
            ],
            [
                'name' => 'Nature & Human Emotions in Frost\'s Poems: Which option compares "Dust of Snow" and "Fire and Ice"?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Poster, Money Order Note, Vocabulary, Relative Clauses, Negatives, Metaphors & Literature)',
                'solution' => '"Dust of Snow" shows nature\'s gentle power to heal sorrow, whereas "Fire and Ice" warns that unchecked desire (fire) and hatred (ice) can destroy the world.',
                'options' => [
                    ['In "Dust of Snow", a tiny natural moment heals a regretful day, whereas "Fire and Ice" warns that unchecked desire and cold hatred bring ruin.', true],
                    ['Both poems describe hailstorms ruining cornfields.', false],
                    ['"Fire and Ice" celebrates greed and hatred.', false],
                    ['"Dust of Snow" shows nature cannot affect human moods.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'A Letter to God, Assessment',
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
