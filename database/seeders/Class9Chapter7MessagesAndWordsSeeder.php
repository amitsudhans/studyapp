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

class Class9Chapter7MessagesAndWordsSeeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("Messages and Words, Assessment") under CBSE/NCERT -> Class 9 -> English -> Chapter 7: Messages and Words.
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
                'name' => 'Chapter 7: Messages and Words',
                'subject_id' => $subject->id,
                'standard_id' => $standard->id,
            ],
            ['syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (Questions 1–6)\n"
            .'In a quiet valley surrounded by steep hills, a village postman delivered letters and parcels on foot along narrow winding paths every morning. '
            .'Because mobile signals rarely reached the farthest cottages, villagers waited eagerly for his arrival to hear news from relatives working in distant cities. '
            .'Even after new roads were built, residents continued to greet him warmly for keeping their community connected.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'During a school debate on speech and silence, Riya pointed out that a brief, honest word of encouragement can lift someone\'s spirits far more than a long speech full of empty promises. '
            .'Her classmates nodded in agreement, noting how careless remarks often hurt feelings while thoughtful ones bring comfort. '
            .'The discussion ended with everyone agreeing to choose their words carefully.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'How did the village postman deliver letters and parcels in the valley, and how often?',
                'description' => $passage1,
                'solution' => 'He delivered letters and parcels on foot along narrow winding paths every morning.',
                'options' => [
                    ['On foot along narrow winding paths, every morning', true],
                    ['By motorboat across a wide river, once a month', false],
                    ['By express train, every Sunday afternoon', false],
                    ['By bicycle on paved highways, only in winter', false],
                ],
            ],
            [
                'name' => 'Why did villagers wait eagerly for his arrival to hear family news?',
                'description' => $passage1,
                'solution' => 'Because mobile signals rarely reached the farthest cottages, they relied on him for news from relatives in distant cities.',
                'options' => [
                    ['Mobile signals rarely reached the farthest cottages to bring news from distant cities', true],
                    ['He always carried free sweets and clay whistles', false],
                    ['Post offices only opened once a year', false],
                    ['Nobody in the valley knew how to speak', false],
                ],
            ],
            [
                'name' => 'Why did residents continue to greet him warmly even after new roads were built?',
                'description' => $passage1,
                'solution' => 'They greeted him warmly for keeping their community connected.',
                'options' => [
                    ['For keeping their community connected', true],
                    ['Because he repaired broken road signs', false],
                    ['Because new roads closed the valley', false],
                    ['To ask him for train tickets', false],
                ],
            ],
            [
                'name' => 'What kind of terrain surrounded the quiet valley?',
                'description' => $passage1,
                'solution' => 'The quiet valley was surrounded by steep hills.',
                'options' => [
                    ['Steep hills', true],
                    ['Flat sandy deserts', false],
                    ['Deep ocean cliffs', false],
                    ['Frozen glaciers', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Villagers waited eagerly for his arrival to hear news from relatives working in distant _______.',
                'description' => $passage1,
                'solution' => 'The passage states: "from relatives working in distant cities."',
                'options' => [
                    ['cities', true],
                    ['forests', false],
                    ['ships', false],
                    ['mines', false],
                ],
            ],
            [
                'name' => 'True or False: Mobile signals reached every cottage in the valley without any problem.',
                'description' => $passage1,
                'solution' => 'False. Mobile signals rarely reached the farthest cottages.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'What point did Riya make during the school debate?',
                'description' => $passage2,
                'solution' => 'Riya pointed out that a brief, honest word of encouragement lifts spirits more than a long speech full of empty promises.',
                'options' => [
                    ['A brief, honest word of encouragement lifts spirits more than a long speech of empty promises', true],
                    ['Long speeches are always better than short honest remarks', false],
                    ['Silence is the only way to solve disagreements', false],
                    ['Debates should never include personal opinions', false],
                ],
            ],
            [
                'name' => 'How did Riya\'s classmates respond, and what did they note about remarks?',
                'description' => $passage2,
                'solution' => 'They nodded in agreement, noting how careless remarks often hurt feelings while thoughtful ones bring comfort.',
                'options' => [
                    ['They nodded in agreement, noting careless remarks hurt feelings while thoughtful ones bring comfort', true],
                    ['They disagreed loudly and walked out of the hall', false],
                    ['They said careless remarks never affect anyone', false],
                    ['They stayed completely silent without nodding', false],
                ],
            ],
            [
                'name' => 'How did the discussion end?',
                'description' => $passage2,
                'solution' => 'The discussion ended with everyone agreeing to choose their words carefully.',
                'options' => [
                    ['With everyone agreeing to choose their words carefully', true],
                    ['With the teacher cancelling the debate club', false],
                    ['With students promising never to speak again', false],
                    ['With a vote to write longer speeches', false],
                ],
            ],
            [
                'name' => 'Which kind of word can lift someone\'s spirits more than a long speech of empty promises?',
                'description' => $passage2,
                'solution' => 'A brief, honest word of encouragement.',
                'options' => [
                    ['A brief, honest word of encouragement', true],
                    ['A loud boastful promise', false],
                    ['A careless joke', false],
                    ['An angry shout', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: What is the main theme of this passage?',
                'description' => $passage2,
                'solution' => 'Sincere, thoughtful words carry greater value and comfort than many empty ones.',
                'options' => [
                    ['Sincere, thoughtful words carry greater value and comfort than many empty ones', true],
                    ['Long speeches are always more helpful than honest words', false],
                    ['Classmates disagreed with Riya\'s point completely', false],
                    ['Words have no power to hurt or comfort others', false],
                ],
            ],
            [
                'name' => 'True or False: Everyone agreed to choose their words carefully at the end of the discussion.',
                'description' => $passage2,
                'solution' => 'True. The final sentence states everyone agreed to choose their words carefully.',
                'options' => [
                    ['True', true],
                    ['False', false],
                ],
            ],

            // Section B — Grammar & Vocabulary (Q13-Q42)
            [
                'name' => 'Match "hamlets" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, IDIOMS & FIGURATIVE EXPRESSIONS',
                'solution' => '"Hamlets" are very small settlements or villages, typically without a large market or town centre.',
                'options' => [
                    ['small settlements or villages', true],
                    ['large industrial cities', false],
                    ['steep mountain peaks', false],
                    ['underground tunnels', false],
                ],
            ],
            [
                'name' => 'Match "dunes" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, IDIOMS & FIGURATIVE EXPRESSIONS',
                'solution' => '"Dunes" are hills or ridges of sand formed by the wind, especially in deserts or near coasts.',
                'options' => [
                    ['hills or ridges of sand formed by wind', true],
                    ['deep green valleys', false],
                    ['frozen mountain lakes', false],
                    ['wooden postboxes', false],
                ],
            ],
            [
                'name' => 'Match "devoid (of)" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, IDIOMS & FIGURATIVE EXPRESSIONS',
                'solution' => '"Devoid of" means completely lacking or free from something.',
                'options' => [
                    ['completely lacking or free from', true],
                    ['full of and overflowing', false],
                    ['covered in gold', false],
                    ['connected closely to', false],
                ],
            ],
            [
                'name' => 'Match "missive" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, IDIOMS & FIGURATIVE EXPRESSIONS',
                'solution' => 'A "missive" is a letter, especially a long or official written message.',
                'options' => [
                    ['a letter or written message', true],
                    ['a wooden walking stick', false],
                    ['a heavy mailbag', false],
                    ['a desert storm', false],
                ],
            ],
            [
                'name' => 'Match "entail" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, IDIOMS & FIGURATIVE EXPRESSIONS',
                'solution' => '"Entail" means to involve or require something as a necessary part or consequence.',
                'options' => [
                    ['involve or require as a necessary part', true],
                    ['prevent completely', false],
                    ['forget immediately', false],
                    ['postpone until next week', false],
                ],
            ],
            [
                'name' => 'Match "hosts of words" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, IDIOMS & FIGURATIVE EXPRESSIONS',
                'solution' => '"Hosts of words" means a great multitude, crowd, or large number of words.',
                'options' => [
                    ['a large number or crowd of words', true],
                    ['a single quiet word', false],
                    ['a silent pause', false],
                    ['a short postcard', false],
                ],
            ],
            [
                'name' => 'Match "never touch the heart" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, IDIOMS & FIGURATIVE EXPRESSIONS',
                'solution' => '"Never touch the heart" means fail to stir deep emotion, warmth, or feeling.',
                'options' => [
                    ['fail to stir deep emotion or feeling', true],
                    ['beat faster during exercise', false],
                    ['speak loudly in a hall', false],
                    ['deliver a parcel on time', false],
                ],
            ],
            [
                'name' => 'Match "wins its sunny way" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, IDIOMS & FIGURATIVE EXPRESSIONS',
                'solution' => '"Wins its sunny way" means brings warmth, cheer, kindness, and goodwill.',
                'options' => [
                    ['brings warmth, cheer, and goodwill', true],
                    ['blocks morning sunlight', false],
                    ['causes a dry desert storm', false],
                    ['wins an argument harshly', false],
                ],
            ],

            // Present Perfect Tense, Voice & Poetic Devices (Q21-Q28)
            [
                'name' => 'Fill in the Present Perfect form of "collect": My grandfather _______ stamps over twenty years.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PRESENT PERFECT, VOICE & POETIC DEVICES',
                'solution' => 'Singular subject "My grandfather" takes "has collected" in Present Perfect.',
                'options' => [
                    ['has collected', true],
                    ['have collected', false],
                    ['collecting', false],
                    ['is collect', false],
                ],
            ],
            [
                'name' => 'Fill in the Present Perfect form of "inspire": His dedication _______ me to start my own album.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PRESENT PERFECT, VOICE & POETIC DEVICES',
                'solution' => 'Singular subject "His dedication" takes "has inspired" in Present Perfect.',
                'options' => [
                    ['has inspired', true],
                    ['have inspired', false],
                    ['inspiring', false],
                    ['was inspire', false],
                ],
            ],
            [
                'name' => 'Identify the Present Perfect verb in: "She has found her book."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PRESENT PERFECT, VOICE & POETIC DEVICES',
                'solution' => '"Has found" uses "has + past participle", which is the Present Perfect verb.',
                'options' => [
                    ['has found', true],
                    ['her book', false],
                    ['she', false],
                    ['found', false],
                ],
            ],
            [
                'name' => 'Convert from Active to Passive Voice: "GDS delivers the mail at the border." -> The mail _______ at the border by the GDS.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PRESENT PERFECT, VOICE & POETIC DEVICES',
                'solution' => 'Simple Present passive for singular/mass noun "The mail" is "is delivered".',
                'options' => [
                    ['is delivered', true],
                    ['are delivered', false],
                    ['was delivering', false],
                    ['delivers', false],
                ],
            ],
            [
                'name' => 'Convert to Passive Voice: "Practise reading clearly." -> Reading clearly should _______.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PRESENT PERFECT, VOICE & POETIC DEVICES',
                'solution' => 'Passive with modal "should" uses "be + past participle": "be practised".',
                'options' => [
                    ['be practised', true],
                    ['practising', false],
                    ['been practised', false],
                    ['is practised', false],
                ],
            ],
            [
                'name' => 'Identify the poetic device in: "words, like summer birds, depart"',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PRESENT PERFECT, VOICE & POETIC DEVICES',
                'solution' => 'Comparing words to summer birds using "like" is a simile.',
                'options' => [
                    ['Simile', true],
                    ['Hyperbole', false],
                    ['Alliteration', false],
                    ['Onomatopoeia', false],
                ],
            ],
            [
                'name' => 'Identify the poetic device in: "The heart, a pilgrim upon earth"',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PRESENT PERFECT, VOICE & POETIC DEVICES',
                'solution' => 'Calling the heart "a pilgrim upon earth" directly without "like" or "as" is a metaphor.',
                'options' => [
                    ['Metaphor', true],
                    ['Alliteration', false],
                    ['Simile', false],
                    ['Hyperbole', false],
                ],
            ],
            [
                'name' => 'Identify the poetic device in: "If words could satisfy the chest, / The world might hold a feast"',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PRESENT PERFECT, VOICE & POETIC DEVICES',
                'solution' => 'Saying the whole world could hold a feast if words satisfied the chest is poetic exaggeration: Hyperbole.',
                'options' => [
                    ['Hyperbole', true],
                    ['Simile', false],
                    ['Alliteration', false],
                    ['Acrostic', false],
                ],
            ],

            // Unit Knowledge Checks (Q29-Q42)
            [
                'name' => 'In "Carrier of Words", who is Khetaram, and where does he work?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE CHECKS',
                'solution' => 'Khetaram is a Gramin Dak Sewak (rural postman) at Somarad Branch Post Office in the Thar desert of Rajasthan.',
                'options' => [
                    ['A Gramin Dak Sewak (postman) at Somarad Branch Post Office in the Thar desert of Rajasthan', true],
                    ['A railway ticket clerk in Mumbai', false],
                    ['A boatman on the Hooghly River', false],
                    ['A school librarian in Meghalaya', false],
                ],
            ],
            [
                'name' => 'What is the maximum load weight stipulated by regulations for Khetaram\'s mailbag?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE CHECKS',
                'solution' => 'Postal regulations stipulate a maximum load of 28 kilos for his mailbag.',
                'options' => [
                    ['28 kilos', true],
                    ['100 kilos', false],
                    ['5 kilos', false],
                    ['50 kilos', false],
                ],
            ],
            [
                'name' => 'Why does Khetaram dread an envelope with the right corner torn off?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE CHECKS',
                'solution' => 'A torn right corner signals bad news or news of death, which he feels should not be carried inside a home.',
                'options' => [
                    ['It signals bad news or news of death, which he feels should not be carried inside a home', true],
                    ['It has no postage stamp attached to it', false],
                    ['It weighs more than 28 kilos', false],
                    ['It is written in an unfamiliar language', false],
                ],
            ],
            [
                'name' => 'What is the study of postage stamps and postal history called?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE CHECKS',
                'solution' => '"Philately" is the collection and study of postage stamps and postal history.',
                'options' => [
                    ['Philately', true],
                    ['Astronomy', false],
                    ['Botany', false],
                    ['Calligraphy', false],
                ],
            ],
            [
                'name' => 'In Charles Swain\'s poem "Words", what do words leave behind when they depart like summer birds?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE CHECKS',
                'solution' => 'When empty words depart like summer birds, they leave "empty air" behind.',
                'options' => [
                    ['"empty air"', true],
                    ['"heavy stones"', false],
                    ['"golden leaves"', false],
                    ['"bright blossoms"', false],
                ],
            ],
            [
                'name' => 'To what does the poet of "Words" compare worthless words in Stanza 2?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE CHECKS',
                'solution' => 'In Stanza 2, worthless words are compared to "weeds".',
                'options' => [
                    ['"weeds"', true],
                    ['"gold coins"', false],
                    ['"summer birds"', false],
                    ['"shiuli flowers"', false],
                ],
            ],
            [
                'name' => 'What kind of voice cheers a lonely home according to Stanza 4 of "Words"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE CHECKS',
                'solution' => 'A voice with the fewest words, yet deeply dear and sincere, cheers a lonely home.',
                'options' => [
                    ['One with the fewest words, yet deeply dear', true],
                    ['One that shouts loudly all evening', false],
                    ['One that repeats empty promises', false],
                    ['One that talks nonstop without pausing', false],
                ],
            ],
            [
                'name' => 'In Stanza 6 of "Words", why do plants that make a "gaudy show" with blossoms fail to satisfy?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE CHECKS',
                'solution' => 'For all their showy blossoms, they cannot grow even one particle of fruit.',
                'options' => [
                    ['They cannot grow even one particle of fruit', true],
                    ['They grow deep underground without sunlight', false],
                    ['They lose all their leaves in winter', false],
                    ['They bloom only at midnight', false],
                ],
            ],
            [
                'name' => 'What does "stipulate" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE CHECKS',
                'solution' => '"Stipulate" means to specify, state, or demand something as a condition or requirement.',
                'options' => [
                    ['Specify or demand as a condition', true],
                    ['Forget completely', false],
                    ['Deliver on foot', false],
                    ['Whisper softly', false],
                ],
            ],
            [
                'name' => 'What does "inaccessible" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE CHECKS',
                'solution' => '"Inaccessible" means impossible or very difficult to reach or enter.',
                'options' => [
                    ['Impossible to reach or enter', true],
                    ['Easy to visit anytime', false],
                    ['Bright and colourful', false],
                    ['Light and portable', false],
                ],
            ],
            [
                'name' => 'What does "remitted" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE CHECKS',
                'solution' => '"Remitted" means sent—especially money—as a payment, transfer, or gift.',
                'options' => [
                    ['Sent—especially money—as a payment or gift', true],
                    ['Stolen from a postbox', false],
                    ['Torn at the corner', false],
                    ['Hidden inside sand', false],
                ],
            ],
            [
                'name' => 'What does "dreads" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE CHECKS',
                'solution' => '"Dreads" means fears greatly or anticipates something with deep anxiety.',
                'options' => [
                    ['Fears greatly or anticipates with anxiety', true],
                    ['Welcomes with excitement', false],
                    ['Forgets immediately', false],
                    ['Celebrates loudly', false],
                ],
            ],
            [
                'name' => 'What does "threshold" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE CHECKS',
                'solution' => '"Threshold" means the strip of wood or stone forming the entrance or sill of a doorway or house.',
                'options' => [
                    ['The entrance or sill of a doorway or house', true],
                    ['A flat rooftop terrace', false],
                    ['A sandy desert ridge', false],
                    ['A leather mailbag', false],
                ],
            ],
            [
                'name' => 'What does "striding" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE CHECKS',
                'solution' => '"Striding" means walking with long, decisive, energetic steps.',
                'options' => [
                    ['Walking with long, decisive steps', true],
                    ['Tiptoeing nervously', false],
                    ['Standing completely still', false],
                    ['Stumbling on gravel', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'Condolence Message: Which option is a respectful condolence message to your aunt on the passing of her father?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Condolence Message, Essay, Phrases, Present Perfect, Voice, Hyperbole & Trust)',
                'solution' => 'A respectful condolence message expresses sincere sorrow, offers sympathy, and prays for peace and strength.',
                'options' => [
                    ['Dear Aunt, On behalf of my parents and me, we are deeply saddened by your father\'s passing. May his soul rest in peace, and may you find strength.', true],
                    ['Hey Aunt, Hope you are having a fun weekend!', false],
                    ['NOTICE: Post office hours are 9 AM to 5 PM.', false],
                    ['Hamlets, dunes, missive, threshold.', false],
                ],
            ],
            [
                'name' => 'Quotation Essay: Which option best outlines an essay on "A little said, and truly said, can deeper joy impart"?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Condolence Message, Essay, Phrases, Present Perfect, Voice, Hyperbole & Trust)',
                'solution' => 'A structured essay introduces the quotation, gives examples with transitions, addresses a counterargument, and concludes clearly.',
                'options' => [
                    ['Intro: Sincere words outshine empty chatter. Body: Encouraging a friend builds trust. Counter: Long talks help sometimes, yet honesty matters most.', true],
                    ['Words are made of letters in the alphabet.', false],
                    ['Dear Diary, I received a parcel today.', false],
                    ['Like summer birds, depart.', false],
                ],
            ],
            [
                'name' => 'Phrases from "Carrier of Words": Which option accurately uses Unit 7 phrases ("crumbles into sand", "a new lease of life", "desolate geography")?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Condolence Message, Essay, Phrases, Present Perfect, Voice, Hyperbole & Trust)',
                'solution' => 'Each phrase fits naturally in a desert/postal context.',
                'options' => [
                    ['Bearing words across this desolate geography where rock crumbles into sand, the postman\'s arrival gives lonely families a new lease of life.', true],
                    ['The postman ate a desolate geography that crumbled into tea.', false],
                    ['She bought a new lease of sand at the postbox.', false],
                    ['Empty air wins its sunny way.', false],
                ],
            ],
            [
                'name' => 'Present Perfect Tense: Which option uses Present Perfect (has/have + past participle) accurately?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Condolence Message, Essay, Phrases, Present Perfect, Voice, Hyperbole & Trust)',
                'solution' => '"Has delivered", "have stayed", and "has inspired" use Present Perfect correctly.',
                'options' => [
                    ['Khetaram has delivered mail for years. Villagers have stayed grateful, and his story has inspired many readers.', true],
                    ['Khetaram have delivered mail and villagers has stayed grateful.', false],
                    ['His story inspiring many readers yesterday.', false],
                    ['My grandfather collecting stamps for twenty years.', false],
                ],
            ],
            [
                'name' => 'Active & Passive Voice: Which option accurately converts an active sentence about letters or parcels into passive voice?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Condolence Message, Essay, Phrases, Present Perfect, Voice, Hyperbole & Trust)',
                'solution' => '"The postman delivered the parcel" -> "The parcel was delivered by the postman."',
                'options' => [
                    ['Active: The postman delivered the parcel at dawn. | Passive: The parcel was delivered at dawn by the postman.', true],
                    ['Active: The postman delivered the parcel. | Passive: The parcel delivered the postman.', false],
                    ['Passive: The mail is deliver by the GDS.', false],
                    ['Passive: Reading clearly should practising.', false],
                ],
            ],
            [
                'name' => 'Hyperbole in Sentences: Which option uses hyperbole (such as "tonnes of", "a mile", or "a decade") for vivid emphasis?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Condolence Message, Essay, Phrases, Present Perfect, Voice, Hyperbole & Trust)',
                'solution' => '"Waiting a decade" and "tonnes of letters" are deliberate exaggerations for emphasis.',
                'options' => [
                    ['Waiting five minutes for the postman felt like a decade! His bag looked heavy enough to hold tonnes of letters.', true],
                    ['The postman walked two kilometres along the path.', false],
                    ['She wrote a short postcard to her cousin.', false],
                    ['The envelope had a blue stamp in the corner.', false],
                ],
            ],
            [
                'name' => 'Heart vs. Empty Words: Which option explains why sincere actions and genuine feeling matter more than abundant empty words?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Condolence Message, Essay, Phrases, Present Perfect, Voice, Hyperbole & Trust)',
                'solution' => 'Sincere words backed by care comfort people deeply, whereas empty chatter fades without helping.',
                'options' => [
                    ['A few genuine, kind words backed by care bring lasting comfort, while endless empty promises fade like wind without touching the heart.', true],
                    ['Long speeches full of empty promises always comfort people best.', false],
                    ['Thoughtful words are less useful than careless chatter.', false],
                    ['Flowers without fruit are always better than fruit-bearing trees.', false],
                ],
            ],
            [
                'name' => 'Value of Rural Postal Workers: Which option reflects on how dedicated workers like Gramin Dak Sewaks bridge distances and earn trust?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Condolence Message, Essay, Phrases, Present Perfect, Voice, Hyperbole & Trust)',
                'solution' => 'Walking through harsh terrain daily to deliver news, pensions, and care connects isolated homes and builds lifelong community trust.',
                'options' => [
                    ['By walking harsh desert or hill paths daily with sensitivity and care, Gramin Dak Sewaks connect isolated families and earn deep community trust.', true],
                    ['Rural postal workers only work when mobile signals are strong.', false],
                    ['Delivering letters across valleys has no value once roads exist.', false],
                    ['Postmen never interact with the families they serve.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Messages and Words, Assessment',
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
