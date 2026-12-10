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

class Class7Chapter3DreamsAndDiscoveriesSeeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("Dreams and Discoveries, Assessment") under CBSE/NCERT -> Class 7 -> English -> Chapter 3: Dreams and Discoveries.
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
            ['name' => 'Class 7', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(
            ['name' => 'English', 'syllabus_id' => $syllabus->id]
        );
        $chapter = Chapter::firstOrCreate(
            [
                'name' => 'Chapter 3: Dreams and Discoveries',
                'subject_id' => $subject->id,
                'standard_id' => $standard->id,
            ],
            ['syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (Questions 1–6)\n"
            .'Before the school science fair, Dev spent afternoons in his garage wiring a cardboard model rover with tiny wheels, switches, and a blinking light. '
            .'His younger sister Maya watched closely, pointing out that the wires near the switch were loose before they tested it on the living room rug. '
            .'When Dev tightened the connection and flicked the switch, the rover rolled forward smoothly, making both siblings grin with pride.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'During his summer holidays, Arjun travelled with his family from coastal Kerala to the cool hills of Meghalaya and the golden sands of Rajasthan. '
            .'In every place, he sent short picture cards to his friends describing misty valleys, swaying palms, and friendly people speaking different languages. '
            .'Returning home with a notebook full of sketches, Arjun felt grateful for all the new sights he had seen across the country.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'What was Dev building in his garage before the school science fair?',
                'description' => $passage1,
                'solution' => 'Dev was wiring a cardboard model rover with tiny wheels, switches, and a blinking light.',
                'options' => [
                    ['A cardboard model rover with tiny wheels, switches, and a blinking light', true],
                    ['A wooden sailboat with a large cloth sail', false],
                    ['A clay volcano for the garden', false],
                    ['A paper kite with a long tail', false],
                ],
            ],
            [
                'name' => 'What helpful detail did Maya notice before they tested the rover?',
                'description' => $passage1,
                'solution' => 'Maya pointed out that the wires near the switch were loose.',
                'options' => [
                    ['The wires near the switch were loose', true],
                    ['The tiny wheels were made of glass', false],
                    ['The living room rug was wet', false],
                    ['The science fair had been cancelled', false],
                ],
            ],
            [
                'name' => 'What happened after Dev tightened the connection and flicked the switch?',
                'description' => $passage1,
                'solution' => 'The rover rolled forward smoothly across the living room rug.',
                'options' => [
                    ['The rover rolled forward smoothly', true],
                    ['The cardboard model fell apart immediately', false],
                    ['The blinking light turned into a loud siren', false],
                    ['The rover stayed completely still', false],
                ],
            ],
            [
                'name' => 'How did Dev and Maya feel at the end of the test?',
                'description' => $passage1,
                'solution' => 'Both siblings grinned with pride when the rover worked smoothly.',
                'options' => [
                    ['They felt proud and grinned happily', true],
                    ['They felt disappointed and upset', false],
                    ['They felt bored and sleepy', false],
                    ['They felt angry with each other', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Dev wired a cardboard model rover with tiny wheels, switches, and a _______.',
                'description' => $passage1,
                'solution' => 'The passage states: "tiny wheels, switches, and a blinking light."',
                'options' => [
                    ['blinking light', true],
                    ['brass bell', false],
                    ['wooden oar', false],
                    ['silver horn', false],
                ],
            ],
            [
                'name' => 'True or False: The rover stopped working because Maya refused to point out the loose wires.',
                'description' => $passage1,
                'solution' => 'False. Maya pointed out the loose wires, Dev tightened them, and the rover rolled smoothly.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'Where did Arjun travel with his family during his summer holidays?',
                'description' => $passage2,
                'solution' => 'Arjun travelled from coastal Kerala to the cool hills of Meghalaya and the golden sands of Rajasthan.',
                'options' => [
                    ['From coastal Kerala to Meghalaya and Rajasthan', true],
                    ['Only to a nearby park in his hometown', false],
                    ['Across snowy glaciers in Antarctica', false],
                    ['To a desert island outside the country', false],
                ],
            ],
            [
                'name' => 'What did Arjun send to his friends from each place he visited?',
                'description' => $passage2,
                'solution' => 'In every place, Arjun sent short picture cards to his friends.',
                'options' => [
                    ['Short picture cards', true],
                    ['Boxes of seashells and sand', false],
                    ['Cardboard model rovers', false],
                    ['Long telephone bills', false],
                ],
            ],
            [
                'name' => 'What kinds of landscapes and people did Arjun describe in his cards?',
                'description' => $passage2,
                'solution' => 'He described misty valleys, swaying palms, and friendly people speaking different languages.',
                'options' => [
                    ['Misty valleys, swaying palms, and friendly people speaking different languages', true],
                    ['Empty concrete highways and silent factories', false],
                    ['Frozen lakes and polar bears only', false],
                    ['Crowded shopping malls with identical signs', false],
                ],
            ],
            [
                'name' => 'What did Arjun bring back home at the end of the trip?',
                'description' => $passage2,
                'solution' => 'Arjun returned home with a notebook full of sketches.',
                'options' => [
                    ['A notebook full of sketches', true],
                    ['A cage full of tropical birds', false],
                    ['A broken bicycle', false],
                    ['A bag of unlabelled keys', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: What does Arjun\'s journey show?',
                'description' => $passage2,
                'solution' => 'His journey shows that travelling across different regions helps us discover varied landscapes and cultures.',
                'options' => [
                    ['Travelling across different regions helps us discover varied landscapes and cultures', true],
                    ['Every part of a country has the exact same weather and scenery', false],
                    ['Sketchbooks are only useful when you stay indoors', false],
                    ['Friends never enjoy receiving picture cards', false],
                ],
            ],
            [
                'name' => 'True or False: Arjun felt ungrateful after returning home from his trip.',
                'description' => $passage2,
                'solution' => 'False. The passage states Arjun felt grateful for all the new sights he had seen.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section B — Grammar & Vocabulary (Q13-Q42)
            [
                'name' => 'Identify the sound word (onomatopoeia) for a loud ringing sound like metal being hit: _______',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: ONOMATOPOEIA, BINOMIALS & IDIOMS',
                'solution' => '"Clanging" describes a loud, resonant metallic ringing sound.',
                'options' => [
                    ['clanging', true],
                    ['silent', false],
                    ['whispering', false],
                    ['gliding', false],
                ],
            ],
            [
                'name' => 'Identify the sound word (onomatopoeia) for whispered angrily: _______',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: ONOMATOPOEIA, BINOMIALS & IDIOMS',
                'solution' => '"Hissed" imitates a sharp whispering sound often made in anger.',
                'options' => [
                    ['hissed', true],
                    ['floated', false],
                    ['cheered', false],
                    ['glowed', false],
                ],
            ],
            [
                'name' => 'Complete the binomial: peace and _______',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: ONOMATOPOEIA, BINOMIALS & IDIOMS',
                'solution' => 'The standard English binomial pair is "peace and quiet".',
                'options' => [
                    ['quiet', true],
                    ['noise', false],
                    ['thunder', false],
                    ['traffic', false],
                ],
            ],
            [
                'name' => 'Complete the binomial: safe and _______',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: ONOMATOPOEIA, BINOMIALS & IDIOMS',
                'solution' => 'The fixed binomial expression is "safe and sound", meaning unharmed.',
                'options' => [
                    ['sound', true],
                    ['loud', false],
                    ['broken', false],
                    ['lost', false],
                ],
            ],
            [
                'name' => 'Choose the right meaning of "get on someone\'s nerves":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: ONOMATOPOEIA, BINOMIALS & IDIOMS',
                'solution' => '"Get on someone\'s nerves" means to irritate or annoy someone.',
                'options' => [
                    ['to irritate or annoy someone', true],
                    ['to solve a puzzle quickly', false],
                    ['to congratulate a friend', false],
                    ['to take a nap indoors', false],
                ],
            ],
            [
                'name' => 'Choose the right meaning of "frighten someone half to death":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: ONOMATOPOEIA, BINOMIALS & IDIOMS',
                'solution' => '"Frighten someone half to death" means to startle or scare someone badly.',
                'options' => [
                    ['to startle or scare someone badly', true],
                    ['to fall asleep peacefully', false],
                    ['to invite someone to dinner', false],
                    ['to whisper a gentle joke', false],
                ],
            ],
            [
                'name' => 'Fill in the idiom: The rain stopped suddenly, _______ for us to head out to the playground.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: ONOMATOPOEIA, BINOMIALS & IDIOMS',
                'solution' => '"Leaving the coast clear" means removing obstacles so it is safe or easy to proceed.',
                'options' => [
                    ['leaving the coast clear', true],
                    ['pros and cons', false],
                    ['give and take', false],
                    ['safe and sound', false],
                ],
            ],
            [
                'name' => 'Fill in the idiom: Before choosing a project topic, we weighed the _______ carefully.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: ONOMATOPOEIA, BINOMIALS & IDIOMS',
                'solution' => '"Pros and cons" means the advantages and disadvantages of something.',
                'options' => [
                    ['pros and cons', true],
                    ['give and take', false],
                    ['peace and quiet', false],
                    ['now or never', false],
                ],
            ],

            // Simple Past vs. Past Perfect & -ough Pronunciation (Q21-Q26)
            [
                'name' => 'Identify the tense of the underlined verb: The train <u>had already left</u> when we reached the station.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SIMPLE PAST VS. PAST PERFECT & -OUGH PRONUNCIATION',
                'solution' => '"Had already left" uses "had + past participle", which is the Past Perfect tense.',
                'options' => [
                    ['Past Perfect', true],
                    ['Simple Past', false],
                    ['Simple Present', false],
                    ['Future Continuous', false],
                ],
            ],
            [
                'name' => 'Identify the tense of the underlined verb: Anand <u>built</u> a switchboard in his room.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SIMPLE PAST VS. PAST PERFECT & -OUGH PRONUNCIATION',
                'solution' => '"Built" is the simple past form of "build", showing a completed action in the past.',
                'options' => [
                    ['Simple Past', true],
                    ['Past Perfect', false],
                    ['Present Continuous', false],
                    ['Future Perfect', false],
                ],
            ],
            [
                'name' => 'Fill in the simple past or past perfect form of (finish): After Meera _______ her homework, she went out to play.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SIMPLE PAST VS. PAST PERFECT & -OUGH PRONUNCIATION',
                'solution' => 'Because finishing homework happened before going out to play, use Past Perfect: "had finished".',
                'options' => [
                    ['had finished', true],
                    ['has finish', false],
                    ['will finishing', false],
                    ['is finished', false],
                ],
            ],
            [
                'name' => 'Fill in the simple past or past perfect form of (forget): He realised he _______ his umbrella at home.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SIMPLE PAST VS. PAST PERFECT & -OUGH PRONUNCIATION',
                'solution' => 'Forgetting the umbrella happened earlier than realising it, so use Past Perfect: "had forgotten".',
                'options' => [
                    ['had forgotten', true],
                    ['forgetting', false],
                    ['will forget', false],
                    ['forgets', false],
                ],
            ],
            [
                'name' => 'Which word has an \'off\' sound?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SIMPLE PAST VS. PAST PERFECT & -OUGH PRONUNCIATION',
                'solution' => '"Cough" is pronounced with an "off" sound (/kɒf/), whereas "though" has a long "o" sound.',
                'options' => [
                    ['cough', true],
                    ['though', false],
                    ['through', false],
                    ['plough', false],
                ],
            ],
            [
                'name' => 'Which word has a long \'o\' (\'low\') sound?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SIMPLE PAST VS. PAST PERFECT & -OUGH PRONUNCIATION',
                'solution' => '"Though" rhymes with "low" (/ðəʊ/), whereas "tough" has an "uff" sound.',
                'options' => [
                    ['though', true],
                    ['tough', false],
                    ['cough', false],
                    ['thought', false],
                ],
            ],

            // Subject–Verb Agreement & Travel/Discovery Vocabulary (Q27-Q30)
            [
                'name' => 'Choose the correct verb: A pair of binoculars _______ useful on a wildlife trip.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SUBJECT–VERB AGREEMENT',
                'solution' => '"A pair of..." takes a singular verb, so "is" is correct.',
                'options' => [
                    ['is', true],
                    ['are', false],
                    ['were', false],
                    ['have', false],
                ],
            ],
            [
                'name' => 'Choose the correct verb: Either the guide or the travellers _______ the map.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SUBJECT–VERB AGREEMENT',
                'solution' => 'With "either...or", the verb agrees with the nearer subject ("travellers", plural), so "have" is correct.',
                'options' => [
                    ['have', true],
                    ['has', false],
                    ['is having', false],
                    ['was', false],
                ],
            ],
            [
                'name' => 'Choose the correct verb: Neither the students nor the teacher _______ to miss the trip.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SUBJECT–VERB AGREEMENT',
                'solution' => 'With "neither...nor", the verb agrees with the nearer subject ("teacher", singular), so "wants" is correct.',
                'options' => [
                    ['wants', true],
                    ['want', false],
                    ['are wanting', false],
                    ['were wanting', false],
                ],
            ],
            [
                'name' => 'Choose the correct verb: The information on train timings _______ printed on the board.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SUBJECT–VERB AGREEMENT',
                'solution' => '"Information" is an uncountable singular noun, so it takes the singular verb "is".',
                'options' => [
                    ['is', true],
                    ['are', false],
                    ['were', false],
                    ['have been', false],
                ],
            ],

            // Extra Grammar, Poem & Geography Checks (Q31-Q42)
            [
                'name' => 'Which word has an \'ow\' (\'cow\') sound?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PRONUNCIATION, BINOMIALS, POEM & GENERAL KNOWLEDGE',
                'solution' => '"Plough" has the "ow" sound as in "cow", while "thought" has the "aw" sound.',
                'options' => [
                    ['plough', true],
                    ['thought', false],
                    ['though', false],
                    ['cough', false],
                ],
            ],
            [
                'name' => 'Which word has an \'aw\' (\'saw\') sound?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PRONUNCIATION, BINOMIALS, POEM & GENERAL KNOWLEDGE',
                'solution' => '"Thought" has the "aw" sound as in "saw", while "through" has an "oo" sound.',
                'options' => [
                    ['thought', true],
                    ['through', false],
                    ['plough', false],
                    ['tough', false],
                ],
            ],
            [
                'name' => 'Complete the binomial: give and _______',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PRONUNCIATION, BINOMIALS, POEM & GENERAL KNOWLEDGE',
                'solution' => 'The common binomial pair is "give and take", meaning mutual compromise.',
                'options' => [
                    ['take', true],
                    ['sleep', false],
                    ['shout', false],
                    ['forget', false],
                ],
            ],
            [
                'name' => 'Complete the binomial: now or _______',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PRONUNCIATION, BINOMIALS, POEM & GENERAL KNOWLEDGE',
                'solution' => 'The fixed binomial phrase is "now or never".',
                'options' => [
                    ['never', true],
                    ['later', false],
                    ['seldom', false],
                    ['yesterday', false],
                ],
            ],
            [
                'name' => 'In the poem "Paper Boats", what does the child write on each paper boat?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PRONUNCIATION, BINOMIALS, POEM & GENERAL KNOWLEDGE',
                'solution' => 'In Rabindranath Tagore\'s "Paper Boats", the child writes his name and the name of his village in big black letters.',
                'options' => [
                    ['His name and the name of his village', true],
                    ['A long grocery shopping list', false],
                    ['Maths tables from one to ten', false],
                    ['A warning sign for ships', false],
                ],
            ],
            [
                'name' => 'In the poem "Paper Boats", what does the child load into the little boats?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PRONUNCIATION, BINOMIALS, POEM & GENERAL KNOWLEDGE',
                'solution' => 'The child loads his little boats with shiuli flowers from the garden.',
                'options' => [
                    ['Shiuli flowers', true],
                    ['Heavy stones', false],
                    ['Wooden chairs', false],
                    ['Iron nails', false],
                ],
            ],
            [
                'name' => 'Which Indian scientist is known as the Father of Fibre Optics?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PRONUNCIATION, BINOMIALS, POEM & GENERAL KNOWLEDGE',
                'solution' => 'Dr. Narinder Singh Kapany is widely honoured as the Father of Fibre Optics.',
                'options' => [
                    ['Dr. Narinder Singh Kapany', true],
                    ['Dr. Homi Bhabha', false],
                    ['Sushruta', false],
                    ['Kalidasa', false],
                ],
            ],
            [
                'name' => 'Which ancient Indian scholar was a pioneer in surgery?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PRONUNCIATION, BINOMIALS, POEM & GENERAL KNOWLEDGE',
                'solution' => 'Sushruta, author of the Sushruta Samhita, was a renowned pioneer in ancient Indian surgery.',
                'options' => [
                    ['Sushruta', true],
                    ['Aryabhata', false],
                    ['Tansen', false],
                    ['Birbal', false],
                ],
            ],
            [
                'name' => 'Choose the correct verb: Each of the participants _______ given a badge.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PRONUNCIATION, BINOMIALS, POEM & GENERAL KNOWLEDGE',
                'solution' => '"Each" is singular and takes the singular verb "was".',
                'options' => [
                    ['was', true],
                    ['were', false],
                    ['are', false],
                    ['have been', false],
                ],
            ],
            [
                'name' => 'Choose the correct verb: The news about the road repairs _______ travel slower.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PRONUNCIATION, BINOMIALS, POEM & GENERAL KNOWLEDGE',
                'solution' => '"News" is singular in form and meaning, so it takes the singular verb "makes".',
                'options' => [
                    ['makes', true],
                    ['make', false],
                    ['are making', false],
                    ['were making', false],
                ],
            ],
            [
                'name' => 'Match the word "glaciers" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PRONUNCIATION, BINOMIALS, POEM & GENERAL KNOWLEDGE',
                'solution' => 'Glaciers are slow-moving masses of ice formed from compacted snow.',
                'options' => [
                    ['slow-moving masses of ice', true],
                    ['sandy deserts with dunes', false],
                    ['warm underground springs', false],
                    ['wooden bridges over streams', false],
                ],
            ],
            [
                'name' => 'Match the word "wetlands" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PRONUNCIATION, BINOMIALS, POEM & GENERAL KNOWLEDGE',
                'solution' => 'Wetlands are areas where water covers the soil or is present near the surface.',
                'options' => [
                    ['areas where water covers the soil or is present near the surface', true],
                    ['high rocky peaks covered in dry dust', false],
                    ['underground caves with no moisture', false],
                    ['paved city parking lots', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'Diary Entry: Which option shows the best diary entry format and tone describing a rainy day or a completed school project?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Diary Entry, Leave Application, Vocation, Imagination, Grammar & India)',
                'solution' => 'A proper diary entry includes the day, date, time, salutation ("Dear Diary,"), and personal feelings.',
                'options' => [
                    ['Thursday, 10 December 2026 | 8:30 PM — Dear Diary, Today I finished my cardboard rover project! Seeing it roll smoothly made me feel proud and thrilled.', true],
                    ['To The Editor, Please publish this notice about my missing ruler in tomorrow\'s newspaper.', false],
                    ['Diary: Rain. Good. Done.', false],
                    ['Item 1: Flour, Item 2: Sugar, Item 3: Milk.', false],
                ],
            ],
            [
                'name' => 'Leave Application: Which option is the most polite and complete leave application to the Principal for a family trip?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Diary Entry, Leave Application, Vocation, Imagination, Grammar & India)',
                'solution' => 'A formal leave application addresses the Principal politely, states the dates and reason, and promises to catch up on missed classwork.',
                'options' => [
                    ['Respected Madam, Kindly grant me leave from 14 to 16 December for a family wedding. I will copy all notes and complete my homework upon return.', true],
                    ['Hey Principal, I am skipping school all week for fun. Do not mark me absent.', false],
                    ['Dear Diary, I want to go on a trip tomorrow so I will not attend class.', false],
                    ['Leave granted without dates, reason, or signature.', false],
                ],
            ],
            [
                'name' => 'Paragraph on a Vocation: Which short paragraph best describes an admired vocation with tools, teamwork, and pride?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Diary Entry, Leave Application, Vocation, Imagination, Grammar & India)',
                'solution' => 'A strong paragraph names the vocation, explains why it is admired, mentions tools/training, teamwork, and pride in service.',
                'options' => [
                    ['I admire nurses because they care for patients calmly. They train carefully, use stethoscopes and charts, work closely with doctors, and feel proud saving lives.', true],
                    ['Jobs are boring. Nobody needs tools or teamwork.', false],
                    ['A chef only eats cake and never enters a kitchen.', false],
                    ['Electricians use paintbrushes to water garden roses.', false],
                ],
            ],
            [
                'name' => 'Imagination & Paper Boats: Which option best describes what you would send on a paper boat and your wishes for it?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Diary Entry, Leave Application, Vocation, Imagination, Grammar & India)',
                'solution' => 'Imaginative writing describes placing gentle items like flowers or a friendly note on the boat and wishing it a safe journey.',
                'options' => [
                    ['I would place a fresh marigold and a friendly note on my paper boat. I imagine it floating past green banks, carrying my wish of peace to a new friend.', true],
                    ['I would load heavy iron bricks onto my paper boat so it sinks at once.', false],
                    ['Paper boats can only fly in outer space without water.', false],
                    ['Boats are made of cement and cannot float in streams.', false],
                ],
            ],
            [
                'name' => 'Simple Past & Past Perfect: Which option correctly combines an earlier past action and a later past action?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Diary Entry, Leave Application, Vocation, Imagination, Grammar & India)',
                'solution' => 'Use Past Perfect ("had packed", "had started") for the earlier action and Simple Past ("arrived", "reached") for the later action.',
                'options' => [
                    ['We had packed our bags before the taxi arrived. By the time we reached the hall, the science fair had already started.', true],
                    ['We pack our bags before the taxi will arrive yesterday.', false],
                    ['By the time we had reach the hall, the fair starting.', false],
                    ['She has eaten lunch before she went to bed tomorrow.', false],
                ],
            ],
            [
                'name' => 'Subject–Verb Agreement: Which option shows correct agreement with a "pair of..." noun, "neither/nor", and an uncountable noun?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Diary Entry, Leave Application, Vocation, Imagination, Grammar & India)',
                'solution' => '"A pair of shoes is...", "Neither Ria nor Sam knows...", and "The news is..." all follow standard subject–verb agreement.',
                'options' => [
                    ['A pair of shoes is by the door. Neither Ria nor Sam knows the route. The news about the festival is exciting.', true],
                    ['A pair of shoes are by the door. Neither Ria nor Sam know the route. The news are exciting.', false],
                    ['A pair of shoes were missing. Either he or they has the ticket.', false],
                    ['The information are printed clearly on all boards.', false],
                ],
            ],
            [
                'name' => 'Binomials & Idioms: Which option correctly uses two binomials and one idiom in natural sentences?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Diary Entry, Leave Application, Vocation, Imagination, Grammar & India)',
                'solution' => '"Safe and sound", "peace and quiet", and "got on my nerves" are all used accurately and naturally.',
                'options' => [
                    ['We reached home safe and sound after the trek. I enjoy reading in peace and quiet, though the loud buzzer got on my nerves.', true],
                    ['We weighed the quiet and safe before eating loud.', false],
                    ['The pros and sound frightened me half to quiet.', false],
                    ['He gave and took the coast clear to the kitchen.', false],
                ],
            ],
            [
                'name' => 'Exploring India\'s Places & Culture: Which option best describes an interesting place or festival in India and what makes it special?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Diary Entry, Leave Application, Vocation, Imagination, Grammar & India)',
                'solution' => 'A good description names the place or festival clearly, gives vivid details, and explains why it is special.',
                'options' => [
                    ['I would love to visit Meghalaya to see its living root bridges and misty hills. Its lush greenery and clean villages make it truly special.', true],
                    ['India has only one city and no festivals anywhere.', false],
                    ['Visiting new places teaches nothing about food, music, or nature.', false],
                    ['Festivals are never celebrated with lamps, songs, or family.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Dreams and Discoveries, Assessment',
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
