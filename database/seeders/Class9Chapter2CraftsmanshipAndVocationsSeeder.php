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

class Class9Chapter2CraftsmanshipAndVocationsSeeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("Craftsmanship and Vocations, Assessment") under CBSE/NCERT -> Class 9 -> English -> Chapter 2: Craftsmanship and Vocations.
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
            ['name' => 'Class 9', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(
            ['name' => 'English', 'syllabus_id' => $syllabus->id]
        );
        $chapter = Chapter::firstOrCreate(
            [
                'name' => 'Chapter 2: Craftsmanship and Vocations',
                'subject_id' => $subject->id,
                'standard_id' => $standard->id,
            ],
            ['syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (Questions 1–6)\n"
            .'In a quiet workshop at the edge of town, an artisan shapes brass lamps by hand before the morning heat rises. '
            .'First, the metal is warmed gently so it bends without cracking, and then each curve is hammered with steady rhythm. '
            .'By noon, several finished lamps gleam on the wooden shelf, each carrying the quiet mark of patience and care.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'Every morning across a bustling market town, bakers knead dough, tailors measure fabric, and fruit-sellers arrange baskets of fresh produce. '
            .'Though their daily routines look very different, each person\'s skill keeps the community running smoothly. '
            .'Neighbours greet one another with respect, knowing that every honest trade adds value to shared life.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'Where is the workshop located, and what does the artisan make there?',
                'description' => $passage1,
                'solution' => 'In a quiet workshop at the edge of town, the artisan shapes brass lamps by hand.',
                'options' => [
                    ['At the edge of town; brass lamps shaped by hand', true],
                    ['In a busy harbour; wooden fishing boats', false],
                    ['Inside a school library; clay flower pots', false],
                    ['At the top of a mountain; woven woollen shawls', false],
                ],
            ],
            [
                'name' => 'Why is the metal warmed gently before being hammered?',
                'description' => $passage1,
                'solution' => 'The metal is warmed gently so it bends without cracking.',
                'options' => [
                    ['So it bends without cracking', true],
                    ['So it melts completely into liquid', false],
                    ['So it changes colour to bright blue', false],
                    ['So it cools down the workshop', false],
                ],
            ],
            [
                'name' => 'What is seen on the wooden shelf by noon?',
                'description' => $passage1,
                'solution' => 'By noon, several finished lamps gleam on the wooden shelf.',
                'options' => [
                    ['Several gleaming finished brass lamps', true],
                    ['Stacks of raw cotton thread', false],
                    ['Baskets of fresh green mangoes', false],
                    ['Old newspapers and broken tools', false],
                ],
            ],
            [
                'name' => 'What qualities does each finished lamp reflect according to the passage?',
                'description' => $passage1,
                'solution' => 'Each finished lamp carries the quiet mark of patience and care.',
                'options' => [
                    ['Patience and care', true],
                    ['Haste and carelessness', false],
                    ['Anger and competition', false],
                    ['Noise and confusion', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Each curve is hammered with steady _______.',
                'description' => $passage1,
                'solution' => 'The passage states: "each curve is hammered with steady rhythm."',
                'options' => [
                    ['rhythm', true],
                    ['silence', false],
                    ['fear', false],
                    ['hurry', false],
                ],
            ],
            [
                'name' => 'True or False: The artisan shapes the brass lamps using heavy factory machines rather than hand tools.',
                'description' => $passage1,
                'solution' => 'False. The passage states the artisan shapes brass lamps by hand.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'Which three occupations are mentioned in the opening sentence?',
                'description' => $passage2,
                'solution' => 'The opening sentence mentions bakers, tailors, and fruit-sellers.',
                'options' => [
                    ['Bakers, tailors, and fruit-sellers', true],
                    ['Doctors, pilots, and engineers', false],
                    ['Potters, weavers, and blacksmiths', false],
                    ['Teachers, librarians, and painters', false],
                ],
            ],
            [
                'name' => 'How does each person\'s skill help the community according to the passage?',
                'description' => $passage2,
                'solution' => 'Each person\'s skill keeps the community running smoothly.',
                'options' => [
                    ['It keeps the community running smoothly', true],
                    ['It forces neighbours to work alone', false],
                    ['It closes the market before sunrise', false],
                    ['It replaces all fresh produce with metal', false],
                ],
            ],
            [
                'name' => 'Why do neighbours greet one another with respect?',
                'description' => $passage2,
                'solution' => 'They greet one another with respect knowing that every honest trade adds value to shared life.',
                'options' => [
                    ['Because every honest trade adds value to shared life', true],
                    ['Because only bakers are allowed to speak', false],
                    ['Because they want free baskets of fruit', false],
                    ['Because they never meet at the market', false],
                ],
            ],
            [
                'name' => 'How do the workers\' daily routines compare?',
                'description' => $passage2,
                'solution' => 'Their daily routines look very different, yet every trade supports the town.',
                'options' => [
                    ['Their daily routines look very different, yet all support shared life', true],
                    ['Every worker follows the exact same routine', false],
                    ['None of the workers work in the morning', false],
                    ['Only tailors work during the daytime', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: What is the central theme of this passage?',
                'description' => $passage2,
                'solution' => 'Every honest vocation plays an important role in community life and deserves respect.',
                'options' => [
                    ['Every honest vocation plays an important role in community life and deserves respect', true],
                    ['Only one kind of work matters in a town', false],
                    ['Market towns operate without daily preparation', false],
                    ['Neighbours should avoid greeting workers', false],
                ],
            ],
            [
                'name' => 'True or False: Every honest trade adds value to shared life according to the passage.',
                'description' => $passage2,
                'solution' => 'True. The final sentence states that every honest trade adds value to shared life.',
                'options' => [
                    ['True', true],
                    ['False', false],
                ],
            ],

            // Section B — Grammar & Vocabulary (Q13-Q42)
            [
                'name' => 'Match "horticulturist" with its description:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCATIONS, ECONOMY TERMS & WORD MEANINGS',
                'solution' => 'A horticulturist is a person who studies or grows garden plants, flowers, fruits, and vegetables.',
                'options' => [
                    ['A person who studies or grows garden plants', true],
                    ['A trained hospital health worker', false],
                    ['A metalworker who makes jewellery', false],
                    ['A sailor who steers cargo ships', false],
                ],
            ],
            [
                'name' => 'Match "sericulturist" with its description:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCATIONS, ECONOMY TERMS & WORD MEANINGS',
                'solution' => 'A sericulturist is a producer of raw silk (rearing silkworms).',
                'options' => [
                    ['A producer of raw silk', true],
                    ['A metalworker in a forge', false],
                    ['A baker of morning loaves', false],
                    ['A builder of stone bridges', false],
                ],
            ],
            [
                'name' => 'Match "goldsmith" with its description:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCATIONS, ECONOMY TERMS & WORD MEANINGS',
                'solution' => 'A goldsmith is a skilled metalworker specialising in gold and precious metals.',
                'options' => [
                    ['A metalworker specialising in precious metals', true],
                    ['A baker who kneads bread dough', false],
                    ['A farmer who grows cotton', false],
                    ['A writer of historical plays', false],
                ],
            ],
            [
                'name' => 'Which economy term means money owed to another person or institution?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCATIONS, ECONOMY TERMS & WORD MEANINGS',
                'solution' => '"Debt" is an amount of money owed to another person or institution.',
                'options' => [
                    ['debt', true],
                    ['currency', false],
                    ['profit', false],
                    ['salary', false],
                ],
            ],
            [
                'name' => 'Which economy term means money put into a business or asset to earn a return?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCATIONS, ECONOMY TERMS & WORD MEANINGS',
                'solution' => '"Investment" is money committed to a business or asset with the expectation of earning a return.',
                'options' => [
                    ['investment', true],
                    ['bankrupt', false],
                    ['pittance', false],
                    ['debt', false],
                ],
            ],
            [
                'name' => 'Choose the word that is NOT a synonym of "myriad":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCATIONS, ECONOMY TERMS & WORD MEANINGS',
                'solution' => '"Innumerable", "numerous", and "abundant" mean countless/very many, whereas "countable" means limited/able to be counted.',
                'options' => [
                    ['countable', true],
                    ['innumerable', false],
                    ['numerous', false],
                    ['abundant', false],
                ],
            ],
            [
                'name' => 'Choose the word that is NOT a synonym of "delicious":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCATIONS, ECONOMY TERMS & WORD MEANINGS',
                'solution' => '"Mouth-watering", "tasty", and "flavourful" mean delicious, whereas "inedible" means unfit to eat.',
                'options' => [
                    ['inedible', true],
                    ['mouth-watering', false],
                    ['tasty', false],
                    ['flavourful', false],
                ],
            ],
            [
                'name' => 'Classify "spatula" as a Tool/Implement, Raw Material, or Process:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCATIONS, ECONOMY TERMS & WORD MEANINGS',
                'solution' => 'A spatula is a hand-held Tool/Implement used for mixing, lifting, or spreading.',
                'options' => [
                    ['Tool/Implement', true],
                    ['Raw Material', false],
                    ['Process', false],
                ],
            ],

            // Noun Clauses, Relative Clauses & Determiners (Q21-Q28)
            [
                'name' => 'Complete with a noun clause: Sentila knew that _______.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: NOUN CLAUSES, RELATIVE CLAUSES & DETERMINERS',
                'solution' => '"...she needed steady practice to master pottery" is a complete noun clause acting as the object of "knew".',
                'options' => [
                    ['she needed steady practice to master pottery', true],
                    ['beside the wooden shelf in the shed', false],
                    ['carefully and with great patience', false],
                    ['because of the bright morning sun', false],
                ],
            ],
            [
                'name' => 'Complete with a noun clause: The elders asked why _______.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: NOUN CLAUSES, RELATIVE CLAUSES & DETERMINERS',
                'solution' => '"...the young potter had shaped the clay so early" is a noun clause acting as the object of "asked".',
                'options' => [
                    ['the young potter had shaped the clay so early', true],
                    ['very tall and neatly arranged', false],
                    ['inside the dormitory after supper', false],
                    ['of brass and polished wood', false],
                ],
            ],
            [
                'name' => 'Complete with a relative clause: Onula, who _______, helped Sentila shape the clay.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: NOUN CLAUSES, RELATIVE CLAUSES & DETERMINERS',
                'solution' => '"...was an experienced pot maker" completes the non-defining relative clause beginning with "who".',
                'options' => [
                    ['was an experienced pot maker', true],
                    ['that she wanted a new wheel', false],
                    ['because clay was hard to find', false],
                    ['shaped neatly on the shelf', false],
                ],
            ],
            [
                'name' => 'Complete with a relative clause: The pots that _______ dried under the bright sun.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: NOUN CLAUSES, RELATIVE CLAUSES & DETERMINERS',
                'solution' => '"...Sentila had moulded that morning" completes the relative clause modifying "The pots".',
                'options' => [
                    ['Sentila had moulded that morning', true],
                    ['because it rained all afternoon', false],
                    ['and she smiled with pride', false],
                    ['very carefully by hand', false],
                ],
            ],
            [
                'name' => 'Choose the suitable determiner (a / an / the): She shaped _______ clay pot carefully.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: NOUN CLAUSES, RELATIVE CLAUSES & DETERMINERS',
                'solution' => '"a" is used before the consonant sound in "clay".',
                'options' => [
                    ['a', true],
                    ['an', false],
                    ['many', false],
                    ['those', false],
                ],
            ],
            [
                'name' => 'Choose the suitable determiner (several / much): The artisan displayed _______ handwoven shawls at the fair.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: NOUN CLAUSES, RELATIVE CLAUSES & DETERMINERS',
                'solution' => '"Several" is used with plural countable nouns ("shawls"), whereas "much" is for uncountable nouns.',
                'options' => [
                    ['several', true],
                    ['much', false],
                    ['little', false],
                    ['every', false],
                ],
            ],
            [
                'name' => 'Choose the suitable determiner (every / neither): _______ craftsperson takes pride in their work.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: NOUN CLAUSES, RELATIVE CLAUSES & DETERMINERS',
                'solution' => '"Every" fits the positive statement referring to all craftspeople individually.',
                'options' => [
                    ['Every', true],
                    ['Neither', false],
                    ['Many', false],
                    ['Those', false],
                ],
            ],
            [
                'name' => 'Choose the suitable determiner (this / those): _______ wooden tools belong in the shed.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: NOUN CLAUSES, RELATIVE CLAUSES & DETERMINERS',
                'solution' => '"Those" is the plural demonstrative matching plural "wooden tools" and plural verb "belong".',
                'options' => [
                    ['Those', true],
                    ['This', false],
                    ['That', false],
                    ['An', false],
                ],
            ],

            // Unit Knowledge & Poetic Devices Checks (Q29-Q42)
            [
                'name' => 'In "The Pot Maker", who dreamed of becoming a pot maker like her mother and grandmother?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'Sentila dreamed of becoming a pot maker like her mother Arenla and her grandmother.',
                'options' => [
                    ['Sentila', true],
                    ['Onula', false],
                    ['Arenla', false],
                    ['Mesoba', false],
                ],
            ],
            [
                'name' => 'Why did Arenla initially want Sentila to learn weaving instead of pot making?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'Pot making was exhausting and brought only a pittance, while weaving was cleaner, indoors, and paid better.',
                'options' => [
                    ['Pot making was exhausting and paid a pittance, while weaving was cleaner, indoors, and paid better', true],
                    ['Sentila disliked touching wet clay', false],
                    ['Pottery was forbidden in the village', false],
                    ['Weaving required no tools or patience', false],
                ],
            ],
            [
                'name' => 'Who patiently guided Sentila in the girls\' dormitory and noticed she was too tense when shaping clay?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'Onula patiently guided Sentila and noticed her hands were too tense when shaping clay.',
                'options' => [
                    ['Onula', true],
                    ['Mesoba', false],
                    ['Arenla', false],
                    ['Avva', false],
                ],
            ],
            [
                'name' => 'What did Onula discover inside the work shed after Arenla\'s passing?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'Onula discovered two neat rows of pots standing side by side, showing Sentila had mastered the craft.',
                'options' => [
                    ['Two neat rows of pots standing side by side, showing Sentila had mastered the craft', true],
                    ['A broken potter\'s wheel and empty shelves', false],
                    ['A pile of unfinished woollen shawls', false],
                    ['A locked chest filled with silver coins', false],
                ],
            ],
            [
                'name' => 'In "Gifts of Grace: Honouring Our Vocations", is the poem written in a strict rhyme scheme or free verse?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'The poem is written in free verse, without a fixed rhyme scheme or regular meter.',
                'options' => [
                    ['Free verse', true],
                    ['Strict sonnet', false],
                    ['ABAB ballad', false],
                    ['Five-line limerick', false],
                ],
            ],
            [
                'name' => 'What does the line "The voice of their vocation is the voice of their identity" convey?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'It conveys that a person\'s craft and daily work express who they are and what they value.',
                'options' => [
                    ['A person\'s craft and work express who they are and what they value', true],
                    ['Workers are never allowed to speak in workshops', false],
                    ['Only singers have a voice in society', false],
                    ['Identity depends on avoiding physical labour', false],
                ],
            ],
            [
                'name' => 'Why does the poet repeat "I hear Bharat celebrating, the varied vocations I hear!" at the start and end?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'Repeating the line frames the poem with celebration, joy, and unity across diverse trades.',
                'options' => [
                    ['To frame the poem with celebration and unity across diverse trades', true],
                    ['To show silence in an empty market', false],
                    ['To complain about noisy workshops', false],
                    ['To list dates of historical battles', false],
                ],
            ],
            [
                'name' => 'What literary device is used in "the delicious singing of the cook"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'Transferring a taste adjective ("delicious") to sound ("singing") is a metaphor (synesthetic metaphor).',
                'options' => [
                    ['Metaphor', true],
                    ['Hyperbole', false],
                    ['Acrostic', false],
                    ['Spoonerism', false],
                ],
            ],
            [
                'name' => 'What does "malleable" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Malleable" means able to be hammered, pressed, or shaped without breaking or cracking.',
                'options' => [
                    ['Able to be shaped without breaking or cracking', true],
                    ['Brittle and dry', false],
                    ['Invisible and weightless', false],
                    ['Loud and harsh', false],
                ],
            ],
            [
                'name' => 'What does "dexterity" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Dexterity" means skill, precision, and agility, especially in using the hands.',
                'options' => [
                    ['Skill and agility, especially with the hands', true],
                    ['Clumsiness', false],
                    ['Sleepiness', false],
                    ['Anger', false],
                ],
            ],
            [
                'name' => 'What does "pittance" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'A "pittance" is a very small or inadequate amount of money.',
                'options' => [
                    ['A very small or inadequate amount of money', true],
                    ['A huge fortune', false],
                    ['A wooden pottery tool', false],
                    ['A festive song', false],
                ],
            ],
            [
                'name' => 'What does "tedious" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Tedious" means too long, slow, or dull; tiring because of routine effort.',
                'options' => [
                    ['Tiring and long because of routine or effort', true],
                    ['Effortless and quick', false],
                    ['Thrilling and brief', false],
                    ['Bright and colourful', false],
                ],
            ],
            [
                'name' => 'What does "revelation" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'A "revelation" is a sudden, striking realisation or surprising disclosure of truth.',
                'options' => [
                    ['A sudden, striking realisation or truth', true],
                    ['A hidden secret kept forever', false],
                    ['A noisy argument', false],
                    ['A broken clay pot', false],
                ],
            ],
            [
                'name' => 'What does "affirm" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Affirm" means to state emphatically or declare with confidence.',
                'options' => [
                    ['To declare or state with confidence', true],
                    ['To deny completely', false],
                    ['To whisper nervously', false],
                    ['To forget quickly', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'Career Mela Poster: Which option includes the essential details of a school Career Mela poster?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Poster, Reflective Write-Up, Clauses, Determiners, Imagery & Dignity of Labour)',
                'solution' => 'A good poster states the title, purpose, date, time, venue, key highlights, entry details, and issuing authority.',
                'options' => [
                    ['CAREER MELA 2026: Explore Vocations & Crafts | 20 Dec, 10 AM–3 PM | School Auditorium | Meet potters, chefs & engineers | Free Entry | Career Cell.', true],
                    ['Dear Diary, I watched a brass artisan today.', false],
                    ['To The Editor, Please publish my letter.', false],
                    ['Bakers, tailors, fruit-sellers.', false],
                ],
            ],
            [
                'name' => 'Skills & Passion Write-Up: Which option best connects a personal skill, practice, and a future vocation?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Poster, Reflective Write-Up, Clauses, Determiners, Imagery & Dignity of Labour)',
                'solution' => 'A reflective write-up introduces the skill, explains how it is nurtured, and connects it to a future career with an example.',
                'options' => [
                    ['I love sketching and woodworking. Practising weekly with simple chisels built my precision, and I hope to become an industrial designer.', true],
                    ['Skills are things people do.', false],
                    ['Notice: Bring clay to room 5.', false],
                    ['Goldsmiths work with gold.', false],
                ],
            ],
            [
                'name' => 'Noun Clauses in Sentences: Which option contains a clear noun clause acting as subject or object?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Poster, Reflective Write-Up, Clauses, Determiners, Imagery & Dignity of Labour)',
                'solution' => '"What the artisan creates" (subject) and "that steady practice builds dexterity" (object) are noun clauses.',
                'options' => [
                    ['What the artisan creates inspires everyone. Sentila knew that steady practice builds dexterity.', true],
                    ['The artisan shaped a brass lamp in the quiet workshop.', false],
                    ['Onula, who lived nearby, smiled warmly.', false],
                    ['Because it rained, we stayed indoors.', false],
                ],
            ],
            [
                'name' => 'Relative Clauses in Sentences: Which option uses relative clauses (who, which, where) accurately?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Poster, Reflective Write-Up, Clauses, Determiners, Imagery & Dignity of Labour)',
                'solution' => '"Who shaped the brass lamp", "which stood on the shelf", and "where bakers kneaded dough" are accurate relative clauses.',
                'options' => [
                    ['The artisan who shaped the lamp smiled. The shelf where it gleamed was wooden. The clay, which was moist, bent easily.', true],
                    ['The artisan which shaped the lamp smiled.', false],
                    ['The shelf who stood in the room was wooden.', false],
                    ['She knew that pottery takes patience.', false],
                ],
            ],
            [
                'name' => 'Determiners in Sentences: Which option uses a variety of determiners accurately before nouns?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Poster, Reflective Write-Up, Clauses, Determiners, Imagery & Dignity of Labour)',
                'solution' => '"Each craftsperson", "several pots", and "those wooden tools" use distributives, quantifiers, and demonstratives accurately.',
                'options' => [
                    ['Each craftsperson uses a special tool. Several pots dried in the sun beside those wooden shelves.', true],
                    ['Each craftspeople uses an special tool.', false],
                    ['Much pots dried beside this wooden shelves.', false],
                    ['Every tools belongs in a shed.', false],
                ],
            ],
            [
                'name' => 'Economy & Vocation Words: Which option uses Unit 2 vocabulary (precision, hues, investment, livelihood) accurately?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Poster, Reflective Write-Up, Clauses, Determiners, Imagery & Dignity of Labour)',
                'solution' => '"Precision", "hues", "investment", and "livelihood" are all used naturally and accurately.',
                'options' => [
                    ['With steady precision, the weaver blended bright hues. A small investment in a new loom strengthened her family\'s livelihood.', true],
                    ['She ate delicious hues with high precision.', false],
                    ['The pittance investment was inedible and tedious.', false],
                    ['Debt means having too many wooden spatulas.', false],
                ],
            ],
            [
                'name' => 'Sensory Imagery in Work: Which option uses vivid visual or auditory imagery to describe a craftsperson at work?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Poster, Reflective Write-Up, Clauses, Determiners, Imagery & Dignity of Labour)',
                'solution' => 'Rhythmic tapping, glowing brass, and spinning wheels create clear auditory and visual imagery.',
                'options' => [
                    ['The rhythmic tap-tap of the hammer echoed through the quiet shop as warm golden brass gleamed softly in the morning light.', true],
                    ['The artisan worked in a shop and made items.', false],
                    ['A goldsmith works with precious metals.', false],
                    ['Determiners come before nouns.', false],
                ],
            ],
            [
                'name' => 'Respecting All Vocations: Which option best explains why both skilled manual crafts and modern professions deserve equal respect?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Poster, Reflective Write-Up, Clauses, Determiners, Imagery & Dignity of Labour)',
                'solution' => 'Every honest trade—whether crafting by hand or working in an office—requires skill, dedication, and keeps society thriving.',
                'options' => [
                    ['Both manual crafts and modern professions require skill, patience, and dedication, and every honest trade contributes essential value to community life.', true],
                    ['Only indoor office jobs deserve respect in a town.', false],
                    ['Manual crafts require no intelligence or care.', false],
                    ['Communities can run smoothly without bakers, tailors, or builders.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Craftsmanship and Vocations, Assessment',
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
