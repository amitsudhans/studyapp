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

class Class7Chapter3DreamsAndDiscoveriesAssessment1Seeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("Dreams and Discoveries, Assessment-1") under CBSE/NCERT -> Class 7 -> English -> Chapter 3: Dreams and Discoveries.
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
            .'Riya loved building miniature bridges from bamboo sticks and twine in her courtyard. '
            .'When a sudden gust of wind knocked her first bridge sideways, she studied where the support was weak, tied the joints more firmly, and tested it again with a small toy car. '
            .'The stronger bridge held steady, encouraging Riya to sketch an even taller arch for next week.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'During a train journey through western and southern India, Kabir watched green hills, rocky plateaus, and sparkling coastlines pass outside his window. '
            .'At each stop, he tasted local snacks, listened to unfamiliar songs, and jotted down notes about the places he visited. '
            .'By the time the train neared home, he felt excited to share his stories with his classmates.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'What did Riya enjoy building in her courtyard?',
                'description' => $passage1,
                'solution' => 'Riya loved building miniature bridges from bamboo sticks and twine in her courtyard.',
                'options' => [
                    ['Miniature bridges from bamboo sticks and twine', true],
                    ['Large brick walls around the garden', false],
                    ['Paper aeroplanes for a race', false],
                    ['Clay pots on a spinning wheel', false],
                ],
            ],
            [
                'name' => 'What happened when a sudden gust of wind blew across her first bridge?',
                'description' => $passage1,
                'solution' => 'A sudden gust of wind knocked her first bridge sideways.',
                'options' => [
                    ['It knocked her first bridge sideways', true],
                    ['It carried the bridge up into the clouds', false],
                    ['It turned the bamboo sticks into stone', false],
                    ['It made the toy car drive faster', false],
                ],
            ],
            [
                'name' => 'How did Riya improve the bridge before testing it again?',
                'description' => $passage1,
                'solution' => 'She studied where the support was weak and tied the joints more firmly.',
                'options' => [
                    ['She studied where the support was weak and tied the joints more firmly', true],
                    ['She painted the bridge bright yellow without fixing it', false],
                    ['She hid the bridge inside a dark cupboard', false],
                    ['She replaced all the bamboo with wet leaves', false],
                ],
            ],
            [
                'name' => 'What did Riya plan to do next after the stronger bridge held steady?',
                'description' => $passage1,
                'solution' => 'The stronger bridge encouraged Riya to sketch an even taller arch for next week.',
                'options' => [
                    ['Sketch an even taller arch for next week', true],
                    ['Stop building models forever', false],
                    ['Throw away her twine and bamboo sticks', false],
                    ['Give away her toy car to a neighbour', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Riya tested her sturdier bridge using a small _______.',
                'description' => $passage1,
                'solution' => 'The passage states she "tested it again with a small toy car."',
                'options' => [
                    ['toy car', true],
                    ['stone block', false],
                    ['paper boat', false],
                    ['rubber ball', false],
                ],
            ],
            [
                'name' => 'True or False: Riya threw away all her bamboo sticks after the wind knocked the first bridge sideways.',
                'description' => $passage1,
                'solution' => 'False. Riya studied the weak support, tied the joints more firmly, and tested it again.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'What did Kabir see outside his train window during his journey?',
                'description' => $passage2,
                'solution' => 'Kabir watched green hills, rocky plateaus, and sparkling coastlines pass outside his window.',
                'options' => [
                    ['Green hills, rocky plateaus, and sparkling coastlines', true],
                    ['Only snowstorms and frozen glaciers', false],
                    ['Empty underground tunnels the whole time', false],
                    ['Tall skyscrapers and neon billboards only', false],
                ],
            ],
            [
                'name' => 'What did Kabir do at each stop along the way?',
                'description' => $passage2,
                'solution' => 'At each stop, he tasted local snacks, listened to unfamiliar songs, and jotted down notes.',
                'options' => [
                    ['He tasted local snacks, listened to unfamiliar songs, and jotted down notes', true],
                    ['He stayed asleep and refused to look outside', false],
                    ['He searched for lost luggage on every platform', false],
                    ['He bought winter coats at every station', false],
                ],
            ],
            [
                'name' => 'What did Kabir write down in his notes?',
                'description' => $passage2,
                'solution' => 'He jotted down notes about the places he visited.',
                'options' => [
                    ['Details about the places he visited', true],
                    ['Only train ticket prices', false],
                    ['Lists of homework problems', false],
                    ['Recipes for making bamboo bridges', false],
                ],
            ],
            [
                'name' => 'How did Kabir feel as the train neared home?',
                'description' => $passage2,
                'solution' => 'By the time the train neared home, he felt excited to share his stories with his classmates.',
                'options' => [
                    ['Excited to share his stories with his classmates', true],
                    ['Bored and eager to forget the journey', false],
                    ['Too shy to speak to anyone at school', false],
                    ['Angry that the train moved too fast', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: Why did Kabir enjoy his train journey so much?',
                'description' => $passage2,
                'solution' => 'He observed new places, foods, and sounds with curiosity throughout the journey.',
                'options' => [
                    ['He observed new places, foods, and sounds with curiosity', true],
                    ['He kept the window curtains closed the entire trip', false],
                    ['He never spoke to anyone or wrote down anything', false],
                    ['The train never stopped at any station', false],
                ],
            ],
            [
                'name' => 'True or False: Kabir was unwilling to share his travel stories with his classmates.',
                'description' => $passage2,
                'solution' => 'False. He felt excited to share his stories with his classmates.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section B — Grammar & Vocabulary (Q13-Q42)
            [
                'name' => 'Identify the sound word (onomatopoeia) for a continuous low and soothing sound: _______',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: ONOMATOPOEIA, BINOMIALS & IDIOMS',
                'solution' => '"Humming" describes a continuous, low, and soothing sound.',
                'options' => [
                    ['humming', true],
                    ['snapped', false],
                    ['crashed', false],
                    ['banged', false],
                ],
            ],
            [
                'name' => 'Identify the sound word (onomatopoeia) for a sudden loud sound of breaking: _______',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: ONOMATOPOEIA, BINOMIALS & IDIOMS',
                'solution' => '"Crash" imitates a sudden loud noise of something breaking or smashing.',
                'options' => [
                    ['crash', true],
                    ['whispered', false],
                    ['hummed', false],
                    ['drifted', false],
                ],
            ],
            [
                'name' => 'Complete the binomial: make or _______',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: ONOMATOPOEIA, BINOMIALS & IDIOMS',
                'solution' => 'The fixed binomial phrase is "make or break".',
                'options' => [
                    ['break', true],
                    ['lose', false],
                    ['sleep', false],
                    ['hide', false],
                ],
            ],
            [
                'name' => 'Complete the binomial: odds and _______',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: ONOMATOPOEIA, BINOMIALS & IDIOMS',
                'solution' => 'The standard binomial pair is "odds and ends", meaning miscellaneous small items.',
                'options' => [
                    ['ends', true],
                    ['stars', false],
                    ['clouds', false],
                    ['hills', false],
                ],
            ],
            [
                'name' => 'Choose the right meaning of "get a shelling":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: ONOMATOPOEIA, BINOMIALS & IDIOMS',
                'solution' => 'In informal English, "get a shelling" means to receive a severe scolding.',
                'options' => [
                    ['to receive a severe scolding', true],
                    ['to eat a warm meal', false],
                    ['to collect seashells on a beach', false],
                    ['to win a gold medal', false],
                ],
            ],
            [
                'name' => 'Choose the right meaning of "fall over ourselves":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: ONOMATOPOEIA, BINOMIALS & IDIOMS',
                'solution' => '"Fall over ourselves" means to rush eagerly or clumsily to do something.',
                'options' => [
                    ['to rush eagerly or clumsily to do something', true],
                    ['to sleep standing up in a line', false],
                    ['to walk slowly and carefully', false],
                    ['to sit quietly without moving', false],
                ],
            ],
            [
                'name' => 'Fill in the idiom: Any sudden bang in the dark can _______ when I am alone.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: ONOMATOPOEIA, BINOMIALS & IDIOMS',
                'solution' => '"Frighten me half to death" means to startle or scare someone badly.',
                'options' => [
                    ['frighten me half to death', true],
                    ['make or break', false],
                    ['odds and ends', false],
                    ['give and take', false],
                ],
            ],
            [
                'name' => 'Fill in the idiom: Constant noise in the study room can _______ during exams.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: ONOMATOPOEIA, BINOMIALS & IDIOMS',
                'solution' => '"Get on our nerves" means to irritate or annoy us.',
                'options' => [
                    ['get on our nerves', true],
                    ['safe and sound', false],
                    ['peace and quiet', false],
                    ['now or never', false],
                ],
            ],

            // Simple Past vs. Past Perfect & -ough Pronunciation (Q21-Q26)
            [
                'name' => 'Identify the tense of the underlined verb: The villagers <u>had left</u> before the heavy floodwater arrived.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SIMPLE PAST VS. PAST PERFECT & -OUGH PRONUNCIATION',
                'solution' => '"Had left" uses "had + past participle", which is the Past Perfect tense.',
                'options' => [
                    ['Past Perfect', true],
                    ['Simple Past', false],
                    ['Simple Present', false],
                    ['Present Continuous', false],
                ],
            ],
            [
                'name' => 'Identify the tense of the underlined verb: They <u>set up</u> the tents in the morning.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SIMPLE PAST VS. PAST PERFECT & -OUGH PRONUNCIATION',
                'solution' => '"Set up" here refers to a completed action in the past, which is Simple Past.',
                'options' => [
                    ['Simple Past', true],
                    ['Past Perfect', false],
                    ['Future Continuous', false],
                    ['Present Perfect', false],
                ],
            ],
            [
                'name' => 'Fill in the simple past or past perfect form of (arrive): By the time the guests _______, we had already arranged the chairs.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SIMPLE PAST VS. PAST PERFECT & -OUGH PRONUNCIATION',
                'solution' => 'Since arranging the chairs happened earlier (Past Perfect), the later event uses Simple Past: "arrived".',
                'options' => [
                    ['arrived', true],
                    ['arriving', false],
                    ['will arrive', false],
                    ['have arrive', false],
                ],
            ],
            [
                'name' => 'Fill in the simple past or past perfect form of (bring): After they set up the shelter, others _______ food and water.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SIMPLE PAST VS. PAST PERFECT & -OUGH PRONUNCIATION',
                'solution' => 'Both actions happened in sequence in the past; the simple past form of "bring" is "brought".',
                'options' => [
                    ['brought', true],
                    ['bringed', false],
                    ['bringing', false],
                    ['will bring', false],
                ],
            ],
            [
                'name' => 'Which word has an \'oo\' (\'boot\') sound?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SIMPLE PAST VS. PAST PERFECT & -OUGH PRONUNCIATION',
                'solution' => '"Through" rhymes with "boot" (/θruː/), whereas "bough" has an "ow" sound.',
                'options' => [
                    ['through', true],
                    ['bough', false],
                    ['though', false],
                    ['cough', false],
                ],
            ],
            [
                'name' => 'Which word has an \'off\' sound?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SIMPLE PAST VS. PAST PERFECT & -OUGH PRONUNCIATION',
                'solution' => '"Trough" is pronounced with an "off" sound (/trɒf/), whereas "dough" has a long "o" sound.',
                'options' => [
                    ['trough', true],
                    ['dough', false],
                    ['through', false],
                    ['bough', false],
                ],
            ],

            // Subject–Verb Agreement & Travel/Discovery Vocabulary (Q27-Q30)
            [
                'name' => 'Choose the correct verb: A pair of scissors _______ on the craft table.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SUBJECT–VERB AGREEMENT',
                'solution' => '"A pair of..." takes a singular verb, so "is" is correct.',
                'options' => [
                    ['is', true],
                    ['are', false],
                    ['were', false],
                    ['have been', false],
                ],
            ],
            [
                'name' => 'Choose the correct verb: Neither the driver nor the passengers _______ late.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SUBJECT–VERB AGREEMENT',
                'solution' => 'With "neither...nor", the verb agrees with the nearer subject ("passengers", plural), so "were" is correct.',
                'options' => [
                    ['were', true],
                    ['was', false],
                    ['is', false],
                    ['has been', false],
                ],
            ],
            [
                'name' => 'Choose the correct verb: Either the teacher or the students _______ the answer key.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SUBJECT–VERB AGREEMENT',
                'solution' => 'With "either...or", the verb agrees with the nearer subject ("students", plural), so "have" is correct.',
                'options' => [
                    ['have', true],
                    ['has', false],
                    ['is having', false],
                    ['was', false],
                ],
            ],
            [
                'name' => 'Choose the correct verb: Every boy and girl _______ a turn to speak.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SUBJECT–VERB AGREEMENT',
                'solution' => 'Subjects preceded by "Every" take a singular verb, so "has" is correct.',
                'options' => [
                    ['has', true],
                    ['have', false],
                    ['are having', false],
                    ['were', false],
                ],
            ],

            // Extra Grammar, Poem & Geography Checks (Q31-Q42)
            [
                'name' => 'Which word has a long \'o\' (\'low\') sound?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PRONUNCIATION, VOCABULARY, POEM & GENERAL KNOWLEDGE',
                'solution' => '"Dough" rhymes with "low" (/dəʊ/), whereas "rough" has an "uff" sound.',
                'options' => [
                    ['dough', true],
                    ['rough', false],
                    ['trough', false],
                    ['bough', false],
                ],
            ],
            [
                'name' => 'Which word has an \'ow\' (\'cow\') sound?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PRONUNCIATION, VOCABULARY, POEM & GENERAL KNOWLEDGE',
                'solution' => '"Bough" rhymes with "cow" (/baʊ/), whereas "through" has an "oo" sound.',
                'options' => [
                    ['bough', true],
                    ['through', false],
                    ['dough', false],
                    ['trough', false],
                ],
            ],
            [
                'name' => 'Which word means a short, thick stick used as a weapon?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PRONUNCIATION, VOCABULARY, POEM & GENERAL KNOWLEDGE',
                'solution' => 'A "cudgel" is a short, thick stick used as a club or weapon.',
                'options' => [
                    ['cudgel', true],
                    ['blueprint', false],
                    ['compass', false],
                    ['feather', false],
                ],
            ],
            [
                'name' => 'Which word means taken apart?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PRONUNCIATION, VOCABULARY, POEM & GENERAL KNOWLEDGE',
                'solution' => '"Dismantled" means taken apart into separate pieces.',
                'options' => [
                    ['dismantled', true],
                    ['humming', false],
                    ['assembled', false],
                    ['sparkling', false],
                ],
            ],
            [
                'name' => 'In "Paper Boats", what does the child imagine sailing in the paper boats at night?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PRONUNCIATION, VOCABULARY, POEM & GENERAL KNOWLEDGE',
                'solution' => 'The child imagines the fairies of sleep sailing in his paper boats with baskets full of dreams.',
                'options' => [
                    ['Fairies of sleep with baskets of dreams', true],
                    ['Giant fire-breathing dragons', false],
                    ['Heavy iron anchors', false],
                    ['Speeding racing cars', false],
                ],
            ],
            [
                'name' => 'In "Paper Boats", which time of day is associated with "dawn"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PRONUNCIATION, VOCABULARY, POEM & GENERAL KNOWLEDGE',
                'solution' => 'Dawn refers to early morning when light first appears in the sky.',
                'options' => [
                    ['Early morning when light first appears', true],
                    ['Pitch-dark midnight', false],
                    ['Late afternoon tea time', false],
                    ['Noon when the sun is overhead', false],
                ],
            ],
            [
                'name' => 'Under Dr. A.P.J. Abdul Kalam\'s directorship, which satellite did ISRO launch in 1980?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PRONUNCIATION, VOCABULARY, POEM & GENERAL KNOWLEDGE',
                'solution' => 'In July 1980, ISRO launched the Rohini satellite (RS-1) into orbit using SLV-3 under Dr. Kalam\'s project leadership.',
                'options' => [
                    ['Rohini', true],
                    ['Chandrayaan', false],
                    ['Mangalyaan', false],
                    ['Aditya', false],
                ],
            ],
            [
                'name' => 'Which Indian woman scientist made major contributions to cytogenetics?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PRONUNCIATION, VOCABULARY, POEM & GENERAL KNOWLEDGE',
                'solution' => 'Dr. Janaki Ammal was a pioneering Indian botanist and cytogeneticist.',
                'options' => [
                    ['Dr. Janaki Ammal', true],
                    ['Kalpana Chawla', false],
                    ['Sarojini Naidu', false],
                    ['Rani Lakshmibai', false],
                ],
            ],
            [
                'name' => 'Choose the correct verb: The team _______ on the final plan together.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PRONUNCIATION, VOCABULARY, POEM & GENERAL KNOWLEDGE',
                'solution' => 'When a collective noun like "team" acts as a single unit ("together"), it takes the singular verb "decides".',
                'options' => [
                    ['decides', true],
                    ['decide', false],
                    ['are deciding', false],
                    ['were deciding', false],
                ],
            ],
            [
                'name' => 'Choose the correct verb: The hill stations in winter _______ cool and pleasant.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PRONUNCIATION, VOCABULARY, POEM & GENERAL KNOWLEDGE',
                'solution' => 'The plural subject "hill stations" takes the plural verb "remain".',
                'options' => [
                    ['remain', true],
                    ['remains', false],
                    ['is remaining', false],
                    ['was', false],
                ],
            ],
            [
                'name' => 'Where is Rani-ki-Vav (the Queen\'s Stepwell) located?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PRONUNCIATION, VOCABULARY, POEM & GENERAL KNOWLEDGE',
                'solution' => 'Rani-ki-Vav, a UNESCO World Heritage stepwell, is located in Patan, Gujarat.',
                'options' => [
                    ['Patan, Gujarat', true],
                    ['Kohima, Nagaland', false],
                    ['Shillong, Meghalaya', false],
                    ['Kochi, Kerala', false],
                ],
            ],
            [
                'name' => 'Where is the annual Hornbill Festival held?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PRONUNCIATION, VOCABULARY, POEM & GENERAL KNOWLEDGE',
                'solution' => 'The annual Hornbill Festival is celebrated at Kisama Heritage Village near Kohima, Nagaland.',
                'options' => [
                    ['Kisama village near Kohima, Nagaland', true],
                    ['Rameswaram, Tamil Nadu', false],
                    ['Patan, Gujarat', false],
                    ['Jaisalmer, Rajasthan', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'Diary Entry: Which option shows a complete diary entry about a joyful rainy day or an exciting discovery?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Diary Entry, Leave Application, Vocation, Imagination, Grammar & Curiosity)',
                'solution' => 'A good diary entry includes day, date, time, "Dear Diary,", and personal feelings about the event.',
                'options' => [
                    ['Friday, 11 December 2026 | 7:45 PM — Dear Diary, Cool rain tapped on our roof today as my bamboo bridge held steady! I felt overjoyed and excited.', true],
                    ['To The Manager, Please repair the street light near gate two.', false],
                    ['Rainy day. Very wet. Bye.', false],
                    ['Chapter 1, Chapter 2, Chapter 3.', false],
                ],
            ],
            [
                'name' => 'Leave Application: Which option is the best formal leave application to the Principal to visit your hometown for a family occasion?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Diary Entry, Leave Application, Vocation, Imagination, Grammar & Curiosity)',
                'solution' => 'A formal leave application politely addresses the Principal, states dates and reason, and explains how classwork will be completed.',
                'options' => [
                    ['Respected Sir/Madam, Please grant me leave from 18 to 20 December to visit my hometown for a family ceremony. I will finish all missed classwork promptly.', true],
                    ['Hi Principal, I am going to my hometown tomorrow. Do not give any homework.', false],
                    ['Dear Diary, I want three days off from school this week.', false],
                    ['Leave needed. Thank you.', false],
                ],
            ],
            [
                'name' => 'Paragraph on a Vocation: Which paragraph best describes an interesting vocation with tools, teamwork, and learner/customer care?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Diary Entry, Leave Application, Vocation, Imagination, Grammar & Curiosity)',
                'solution' => 'A well-written vocation paragraph covers interest, training or tools, teamwork, and care for customers or learners.',
                'options' => [
                    ['I find graphic design fascinating because it blends art and ideas. Designers train on drawing tools, collaborate with writers, and make clear visuals for readers.', true],
                    ['Teachers never prepare lessons or care about students.', false],
                    ['Chefs only wash bicycles and never cook food.', false],
                    ['Mechanics use paper boats to repair car engines.', false],
                ],
            ],
            [
                'name' => 'Imagination & Paper Boats: Which option best describes floating paper boats on water and the imaginary journey or message they carry?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Diary Entry, Leave Application, Vocation, Imagination, Grammar & Curiosity)',
                'solution' => 'Imaginative descriptions picture the boat drifting on ripples and carrying hopeful messages or dreams.',
                'options' => [
                    ['I launched two paper boats onto the rainwater stream with a cheerful greeting inside. I imagined them gliding past gardens to bring a smile to another child.', true],
                    ['I dropped heavy stones onto my paper boat so it sank before moving.', false],
                    ['Paper boats are made of brick and sit still on dry shelves.', false],
                    ['Streams only flow upwards into empty cupboards.', false],
                ],
            ],
            [
                'name' => 'Simple Past & Past Perfect: Which option correctly uses past perfect for the earlier action and simple past for the later action?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Diary Entry, Leave Application, Vocation, Imagination, Grammar & Curiosity)',
                'solution' => 'Past Perfect ("had tied", "had packed") marks the earlier past action, and Simple Past ("tested", "arrived") marks the later action.',
                'options' => [
                    ['She had tied the bamboo joints firmly before she tested the bridge. By the time the train arrived, we had packed our bags.', true],
                    ['She tied the bridge before she had test the wind tomorrow.', false],
                    ['By the time the train had arrive, we pack our bags.', false],
                    ['They has finished dinner before the guests will come.', false],
                ],
            ],
            [
                'name' => 'Subject–Verb Agreement: Which option shows correct agreement with or/nor, an indefinite pronoun, and a "pair of..." noun?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Diary Entry, Leave Application, Vocation, Imagination, Grammar & Curiosity)',
                'solution' => '"Either Maya or her friends have...", "Each student brings...", and "A pair of gloves is..." all follow subject–verb agreement rules.',
                'options' => [
                    ['Either Maya or her friends have the map. Each student brings a notebook. A pair of gloves is on the desk.', true],
                    ['Either Maya or her friends has the map. Each student bring a notebook.', false],
                    ['A pair of gloves are on the desk. Neither boy were ready.', false],
                    ['Every boy and girl have a seat in the hall.', false],
                ],
            ],
            [
                'name' => 'Onomatopoeia & -ough Words: Which option naturally uses at least two sound words and two differently pronounced -ough words?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Diary Entry, Leave Application, Vocation, Imagination, Grammar & Curiosity)',
                'solution' => '"Humming" and "crash" are onomatopoeia, while "through" ("oo") and "though" (long "o") have different -ough sounds.',
                'options' => [
                    ['A gentle humming filled the room until a sudden crash outside startled us. Though the wind blew hard, we walked safely through the lane.', true],
                    ['The silent stone whispered loudly without any sound or -ough words.', false],
                    ['He ate bread and butter at noon in a quiet hall.', false],
                    ['Two trains stopped at the station on Monday.', false],
                ],
            ],
            [
                'name' => 'Wonder, Curiosity & Inventions: Which option best explains how curiosity and careful observation lead to useful discoveries and inventions?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Diary Entry, Leave Application, Vocation, Imagination, Grammar & Curiosity)',
                'solution' => 'Curiosity prompts questions, careful observation reveals how things work or fail, and testing leads to useful inventions.',
                'options' => [
                    ['Curiosity makes us ask why things happen. When we observe closely and test new ideas patiently, small improvements grow into useful inventions.', true],
                    ['Inventions happen only by accident when nobody pays attention.', false],
                    ['Asking questions stops people from learning anything new.', false],
                    ['Careful observation is useless for science and everyday life.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Dreams and Discoveries, Assessment-1',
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
