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

class Class10Chapter8TheSermonAtBenaresSeeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("The Sermon at Benares, Assessment") under CBSE/NCERT -> Class 10 -> English -> Chapter 8: The Sermon at Benares.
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
                'name' => 'Chapter 8: The Sermon at Benares',
                'subject_id' => $subject->id,
                'standard_id' => $standard->id,
            ],
            ['syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (Questions 1–6)\n"
            .'After a sudden autumn gale snapped an old cedar tree in the courtyard, young Dev sat beside its fallen trunk refusing to speak to anyone for days. '
            .'A wise neighbour invited Dev to walk along the riverbank, where fallen leaves drifted downstream beside fresh green shoots sprouting along the bank. '
            .'Watching the steady flow of the river helped Dev realise that loss is part of all living things and that calm acceptance brings peace back to the heart.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'At an art exhibition, visitors crowded around a painting framed in bright gold leaf while barely glancing at a plain wooden frame beside it. '
            .'A quiet collector paused before the plain frame and noticed the artist\'s honest brushwork and gentle warmth in the portrait\'s eyes. '
            .'She remarked that outer ornaments fade quickly, whereas genuine character shines through without decoration.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'What happened in the courtyard during a sudden autumn gale, and how did Dev react at first?',
                'description' => $passage1,
                'solution' => 'An old cedar tree snapped, and young Dev sat beside its fallen trunk refusing to speak to anyone for days.',
                'options' => [
                    ['An old cedar tree snapped; Dev sat beside its trunk refusing to speak for days', true],
                    ['A stone wall collapsed; Dev immediately planted ten new saplings', false],
                    ['The garden gate blew away; Dev laughed loudly with his neighbours', false],
                    ['A pond flooded the courtyard; Dev went fishing all afternoon', false],
                ],
            ],
            [
                'name' => 'Where did a wise neighbour invite Dev to walk, and what did they see there?',
                'description' => $passage1,
                'solution' => 'Along the riverbank, where fallen leaves drifted downstream beside fresh green shoots sprouting along the bank.',
                'options' => [
                    ['Along the riverbank; fallen leaves drifting beside fresh green shoots sprouting along the bank', true],
                    ['Through the city market; bright shops selling wooden frames', false],
                    ['Up a rocky cliff; empty nests covered in heavy snow', false],
                    ['Inside a quiet hall; statues carved from dark marble', false],
                ],
            ],
            [
                'name' => 'What did watching the steady flow of the river help Dev realise?',
                'description' => $passage1,
                'solution' => 'It helped him realise that loss is part of all living things and that calm acceptance brings peace back to the heart.',
                'options' => [
                    ['Loss is part of all living things, and calm acceptance brings peace back to the heart', true],
                    ['Autumn gales never happen near flowing rivers', false],
                    ['Cedar trees should never be planted in courtyards', false],
                    ['Refusing to speak solves every problem forever', false],
                ],
            ],
            [
                'name' => 'Which tree snapped in the courtyard?',
                'description' => $passage1,
                'solution' => 'The opening sentence states: "an old cedar tree in the courtyard".',
                'options' => [
                    ['An old cedar tree', true],
                    ['A young mango tree', false],
                    ['A tall banyan tree', false],
                    ['A small neem tree', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Calm _______ brings peace back to the heart.',
                'description' => $passage1,
                'solution' => 'The passage ends: "calm acceptance brings peace back to the heart."',
                'options' => [
                    ['acceptance', true],
                    ['anger', false],
                    ['silence', false],
                    ['complaint', false],
                ],
            ],
            [
                'name' => 'True or False: Dev felt cheerful immediately after the old cedar tree snapped.',
                'description' => $passage1,
                'solution' => 'False. He sat beside its fallen trunk refusing to speak to anyone for days.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'Why did most visitors crowd around one painting while ignoring the one beside it?',
                'description' => $passage2,
                'solution' => 'One painting was framed in bright gold leaf, while the one beside it had a plain wooden frame.',
                'options' => [
                    ['One was framed in bright gold leaf, whereas the other had a plain wooden frame', true],
                    ['The plain frame was hidden behind a locked curtain', false],
                    ['Only the gold-framed painting had any colours on it', false],
                    ['The gallery staff ordered visitors away from the plain frame', false],
                ],
            ],
            [
                'name' => 'What did a quiet collector notice when she paused before the plain wooden frame?',
                'description' => $passage2,
                'solution' => 'She noticed the artist\'s honest brushwork and gentle warmth in the portrait\'s eyes.',
                'options' => [
                    ['The artist\'s honest brushwork and gentle warmth in the portrait\'s eyes', true],
                    ['A hidden gold coin tucked behind the canvas', false],
                    ['Deep cracks across the portrait and faded paint', false],
                    ['A signature demanding a high auction price', false],
                ],
            ],
            [
                'name' => 'What remark did the collector make about outer ornaments and genuine character?',
                'description' => $passage2,
                'solution' => 'She remarked that outer ornaments fade quickly, whereas genuine character shines through without decoration.',
                'options' => [
                    ['Outer ornaments fade quickly, whereas genuine character shines through without decoration', true],
                    ['Gold leaf makes any poor painting look timeless forever', false],
                    ['Plain wood should be banned from all public exhibitions', false],
                    ['Honest brushwork matters less than expensive frames', false],
                ],
            ],
            [
                'name' => 'Where did this incident take place?',
                'description' => $passage2,
                'solution' => 'The passage opens with: "At an art exhibition".',
                'options' => [
                    ['At an art exhibition', true],
                    ['Inside a coastal museum', false],
                    ['Beside a riverbank', false],
                    ['At a village fair', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: What is the main message of this passage?',
                'description' => $passage2,
                'solution' => 'True worth lies in inner character rather than outward appearance or ornament.',
                'options' => [
                    ['True worth lies in inner character rather than outward appearance or ornament', true],
                    ['Plain wooden frames are heavier than gold frames', false],
                    ['Art exhibitions never display portraits', false],
                ],
            ],
            [
                'name' => 'True or False: All visitors preferred the painting in the plain wooden frame.',
                'description' => $passage2,
                'solution' => 'False. Most visitors crowded around the gold-leaf frame and barely glanced at the plain wooden frame.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section B — Vocabulary, Archaic Expressions & Semicolon Usage (Q13-Q20)
            [
                'name' => 'Match "afflicted with" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Vocabulary, Archaic Expressions & Semicolon Usage)',
                'solution' => '"Afflicted with" means affected by suffering, disease, or pain.',
                'options' => [
                    ['affected by suffering, disease, or pain', true],
                    ['blessed with good fortune', false],
                    ['filled with sudden laughter', false],
                    ['completely cured forever', false],
                ],
            ],
            [
                'name' => 'Match "be composed" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Vocabulary, Archaic Expressions & Semicolon Usage)',
                'solution' => '"Be composed" means stay calm, self-possessed, and free from agitation.',
                'options' => [
                    ['stay calm, self-possessed, and free from agitation', true],
                    ['burst into tears', false],
                    ['speak loudly in anger', false],
                    ['run away in panic', false],
                ],
            ],
            [
                'name' => 'Match "lamentation" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Vocabulary, Archaic Expressions & Semicolon Usage)',
                'solution' => '"Lamentation" means a passionate expression of grief or sorrow.',
                'options' => [
                    ['a passionate expression of grief or sorrow', true],
                    ['a joyful song', false],
                    ['a silent promise', false],
                    ['a cheerful greeting', false],
                ],
            ],
            [
                'name' => 'Match "procure" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Vocabulary, Archaic Expressions & Semicolon Usage)',
                'solution' => '"Procure" means obtain or get something with effort.',
                'options' => [
                    ['obtain or get something with effort', true],
                    ['give away freely', false],
                    ['hide carelessly', false],
                    ['destroy completely', false],
                ],
            ],
            [
                'name' => 'Match "chanced upon" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Vocabulary, Archaic Expressions & Semicolon Usage)',
                'solution' => '"Chanced upon" means came across by chance.',
                'options' => [
                    ['came across by chance', true],
                    ['searched for years', false],
                    ['walked straight past', false],
                    ['planned far ahead', false],
                ],
            ],
            [
                'name' => 'Match "inscrutable" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Vocabulary, Archaic Expressions & Semicolon Usage)',
                'solution' => '"Inscrutable" means impossible to understand or interpret.',
                'options' => [
                    ['impossible to understand or interpret', true],
                    ['simple and obvious', false],
                    ['loud and cheerful', false],
                    ['quick and careless', false],
                ],
            ],
            [
                'name' => 'Rephrase the archaic expression "Pray tell me" in modern English:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Vocabulary, Archaic Expressions & Semicolon Usage)',
                'solution' => '"Pray tell me" in modern English means "Please tell me".',
                'options' => [
                    ['Please tell me', true],
                    ['Tell me a prayer', false],
                    ['Leave me alone', false],
                    ['Shout it loudly', false],
                ],
            ],
            [
                'name' => 'Rephrase the archaic expression "Kisa repaired to the Buddha" in modern English:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Vocabulary, Archaic Expressions & Semicolon Usage)',
                'solution' => '"Repaired to" is an archaic expression meaning "went to".',
                'options' => [
                    ['Kisa went to the Buddha', true],
                    ['Kisa fixed something for the Buddha', false],
                    ['Kisa argued with the Buddha', false],
                    ['Kisa hid from the Buddha', false],
                ],
            ],

            // Section B — Textual Idioms, Punctuation & Poetic Terms (Q21-Q28)
            [
                'name' => 'Rephrase "give thee medicine for thy child" in modern English:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Textual Idioms, Punctuation & Poetic Terms)',
                'solution' => '"Thee" means "you" and "thy" means "your".',
                'options' => [
                    ['give you medicine for your child', true],
                    ['take medicine from a child', false],
                    ['buy seeds for their garden', false],
                    ['send news to your cousin', false],
                ],
            ],
            [
                'name' => 'Rephrase "kinsmen" in modern English:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Textual Idioms, Punctuation & Poetic Terms)',
                'solution' => '"Kinsmen" means relatives or family members.',
                'options' => [
                    ['relatives or family members', true],
                    ['strangers', false],
                    ['merchants', false],
                    ['soldiers', false],
                ],
            ],
            [
                'name' => 'Rephrase "Mark!" as used in the sermon:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Textual Idioms, Punctuation & Poetic Terms)',
                'solution' => '"Mark!" in the sermon means "Listen carefully!" or "Notice this!".',
                'options' => [
                    ['Listen carefully! / Notice this!', true],
                    ['Write a mark!', false],
                    ['Close the book!', false],
                    ['Go home quietly!', false],
                ],
            ],
            [
                'name' => 'Which punctuation mark is used in "She has no interest in music; I doubt she will become a singer like her mother" to join two closely related clauses without a conjunction?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Textual Idioms, Punctuation & Poetic Terms)',
                'solution' => 'A semicolon (;) joins two closely related independent clauses without a conjunction.',
                'options' => [
                    ['semicolon (;)', true],
                    ['question mark (?)', false],
                    ['exclamation mark (!)', false],
                    ['apostrophe (\')', false],
                ],
            ],
            [
                'name' => 'Match "ramparts" in "For Anne Gregory" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Textual Idioms, Punctuation & Poetic Terms)',
                'solution' => 'Ramparts are high, wide protective walls around a castle or fort—here, metaphorically Anne\'s thick golden hair.',
                'options' => [
                    ['high, wide protective walls around a castle or fort—here, Anne\'s thick golden hair', true],
                    ['delicate earrings', false],
                    ['silver bracelets', false],
                    ['velvet shoes', false],
                ],
            ],
            [
                'name' => 'Match "despair" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Textual Idioms, Punctuation & Poetic Terms)',
                'solution' => '"Despair" means complete loss of hope.',
                'options' => [
                    ['complete loss of hope', true],
                    ['sudden excitement', false],
                    ['deep contentment', false],
                    ['mild curiosity', false],
                ],
            ],
            [
                'name' => 'Match "yesternight" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Textual Idioms, Punctuation & Poetic Terms)',
                'solution' => '"Yesternight" means last night.',
                'options' => [
                    ['last night', true],
                    ['tomorrow morning', false],
                    ['next winter', false],
                    ['early noon', false],
                ],
            ],
            [
                'name' => 'Match "mortals" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Textual Idioms, Punctuation & Poetic Terms)',
                'solution' => '"Mortals" means human beings who are bound to die.',
                'options' => [
                    ['human beings who are bound to die', true],
                    ['immortal gods', false],
                    ['ancient statues', false],
                    ['earthen pots', false],
                ],
            ],

            // Section B — Unit Knowledge & Poetic Devices Checks (Q29-Q42)
            [
                'name' => 'In "The Sermon at Benares", what four sights did Prince Siddhartha Gautama see around age twenty-five that moved him to seek enlightenment?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => 'He saw a sick man, an aged man, a funeral procession, and a monk begging for alms.',
                'options' => [
                    ['A sick man, an aged man, a funeral procession, and a monk begging for alms', true],
                    ['A king, a trader, a musician, and a painter at the palace gate', false],
                    ['A storm, a rainbow, a river flood, and a herd of deer', false],
                    ['A farmer, a sailor, a potter, and a carpenter working together', false],
                ],
            ],
            [
                'name' => 'How long did Siddhartha wander before sitting under the peepal tree, and what did he rename the tree after seven days?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => 'He wandered for seven years and renamed the tree the Bodhi Tree (Tree of Wisdom).',
                'options' => [
                    ['Wandered for seven years; renamed it the Bodhi Tree (Tree of Wisdom)', true],
                    ['Wandered for two months; renamed it the Banyan of Peace', false],
                    ['Wandered for twenty years; renamed it the Cedar of Strength', false],
                    ['Wandered for seven days; renamed it the Mango of Mercy', false],
                ],
            ],
            [
                'name' => 'What task did the Buddha give Kisa Gotami when she asked for medicine for her dead son?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => 'To bring a handful of mustard-seed from a house where no child, husband, parent, or friend had ever died.',
                'options' => [
                    ['Bring a handful of mustard-seed from a house where no loved one had ever died', true],
                    ['Walk across the river Ganges seven times before sunrise', false],
                    ['Plant a peepal sapling in the centre of the city market', false],
                    ['Collect pure rainwater inside an unbroken earthen jar', false],
                ],
            ],
            [
                'name' => 'What did Kisa Gotami realise at the wayside as she watched the city lights flicker up and go out?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => 'She realised human lives flicker up and extinguish like lights, death is common to all, and she had been selfish in her grief.',
                'options' => [
                    ['Human lives flicker and extinguish like lights, death is common to all, and she had been selfish in her grief', true],
                    ['Only the poorest families ever experience loss in the city', false],
                    ['Her neighbours had hidden all the mustard-seed on purpose', false],
                    ['If she kept searching longer, she would find an immortal household', false],
                ],
            ],
            [
                'name' => 'Name the two comparisons the Buddha uses to show that all mortals are subject to death:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => 'Ripe fruits early in danger of falling, and earthen vessels made by a potter ending in being broken.',
                'options' => [
                    ['Ripe fruits in danger of falling, and earthen vessels ending in being broken', true],
                    ['Tall mountains eroding slowly, and iron gates rusting in rain', false],
                    ['Green leaves sprouting in spring, and golden lamps glowing at dusk', false],
                    ['Wild horses racing across fields, and ships sailing at sea', false],
                ],
            ],
            [
                'name' => "According to the Buddha's sermon, how does a person obtain peace of mind after loss?",
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => 'By drawing out the arrow of lamentation, complaint, and grief, becoming composed, and overcoming sorrow rather than weeping.',
                'options' => [
                    ['By drawing out the arrow of lamentation, complaint, and grief, becoming composed, and overcoming sorrow', true],
                    ['By weeping louder every day until others bring consolation', false],
                    ['By locking oneself indoors and refusing to see neighbours', false],
                    ['By searching endlessly for a magic potion to reverse death', false],
                ],
            ],
            [
                'name' => 'In W. B. Yeats\'s "For Anne Gregory", what does the young man say prevents young men from loving Anne "for yourself alone"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => 'Her "great honey-coloured / Ramparts at your ear"—her beautiful yellow hair.',
                'options' => [
                    ['Her "great honey-coloured / Ramparts at your ear"—her beautiful yellow hair', true],
                    ['Her strict refusal to speak to anyone in town', false],
                    ['Her family\'s wealth and golden palace', false],
                    ['Her habit of travelling away every winter', false],
                ],
            ],
            [
                'name' => 'What solution does Anne Gregory suggest in Stanza 2, and what does the speaker reply in Stanza 3?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => 'She says she can dye her hair brown, black, or carrot; the speaker cites an old religious man\'s text proving only God could love her for herself alone.',
                'options' => [
                    ['She offers to dye her hair brown, black, or carrot; he replies only God can love her for herself alone', true],
                    ['She offers to move away; he promises young men never notice hair colour', false],
                    ['She decides to wear a mask; he agrees ornaments never fade', false],
                    ['She refuses to change; he urges her to dye her hair bright gold', false],
                ],
            ],
            [
                'name' => 'What does "enlightenment" mean in the lesson?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => '"Enlightenment" means a state of high spiritual knowledge.',
                'options' => [
                    ['a state of high spiritual knowledge', true],
                    ['physical strength', false],
                    ['royal wealth', false],
                    ['loud debate', false],
                ],
            ],
            [
                'name' => 'What does "sermon" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => 'A sermon is a religious or moral talk.',
                'options' => [
                    ['a religious or moral talk', true],
                    ['a comedy play', false],
                    ['a travel diary', false],
                    ['a market song', false],
                ],
            ],
            [
                'name' => 'What does "dipping places" mean in "most holy of the dipping places on the River Ganges"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => '"Dipping places" means bathing places.',
                'options' => [
                    ['bathing places', true],
                    ['fishing boats', false],
                    ['wooden bridges', false],
                    ['grain mills', false],
                ],
            ],
            [
                'name' => 'What does "valley of desolation" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => '"Valley of desolation" means an area or state filled with deep sorrow.',
                'options' => [
                    ['an area or state filled with deep sorrow', true],
                    ['a green farmland', false],
                    ['a busy harbour', false],
                    ['a sunny hilltop', false],
                ],
            ],
            [
                'name' => 'What does "be subject to" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => '"Be subject to" means likely to experience or be affected by something unavoidable.',
                'options' => [
                    ['likely to experience or be affected by something unavoidable', true],
                    ['completely free from', false],
                    ['unaware of forever', false],
                    ['proudly opposed to', false],
                ],
            ],
            [
                'name' => 'Identify the poetic device in "great honey-coloured / Ramparts at your ear":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => 'It is a metaphor comparing Anne\'s golden locks framing her face to protective castle walls (ramparts).',
                'options' => [
                    ['metaphor comparing her golden locks framing her face to protective castle walls', true],
                    ['simile', false],
                    ['onomatopoeia', false],
                    ['oxymoron', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'Helping Others Through Difficult Times: Which option best shows how friends and family can support someone during bereavement?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Support, Teaching, Vocab, Semicolons & Themes)',
                'solution' => 'Compassionate support combines quiet presence, patient listening, practical help, and gentle reassurance rather than harsh lectures.',
                'options' => [
                    ['Offering quiet presence, listening patiently without rushing their grief, and helping with small daily tasks gently comforts someone in loss.', true],
                    ['Scolding them to forget immediately is the fastest way to help.', false],
                    ['Ignoring them completely until they smile again shows respect.', false],
                    ['Giving long lectures about rules cures sorrow overnight.', false],
                ],
            ],
            [
                'name' => 'Teaching a Difficult Idea: Which option best reflects helping someone understand a hard truth through experience rather than a lecture?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Support, Teaching, Vocab, Semicolons & Themes)',
                'solution' => 'Like the Buddha\'s mustard-seed task, guided personal discovery helps a person truly internalise a difficult truth.',
                'options' => [
                    ['Guiding them to observe life directly lets them discover the truth themselves with lasting calm and empathy.', true],
                    ['Repeating slogans loudly forces instant understanding.', false],
                    ['Refusing to speak to them teaches wisdom automatically.', false],
                    ['Handing over a list of dates explains human grief.', false],
                ],
            ],
            [
                'name' => "Vocabulary from 'The Sermon at Benares': Which option uses afflicted with, lamentation, procure, or composed accurately?",
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Support, Teaching, Vocab, Semicolons & Themes)',
                'solution' => 'Each term fits accurately: afflicted with (suffering from), procure (obtain), lamentation (expression of grief), composed (calm).',
                'options' => [
                    ['Afflicted with grief, she tried to procure a remedy, yet only setting aside lamentation left her truly composed.', true],
                    ['She felt afflicted with joy and danced in lamentation across the yard.', false],
                    ['To procure peace, she shouted loudly instead of staying composed.', false],
                    ['Lamentation means throwing a birthday celebration.', false],
                ],
            ],
            [
                'name' => 'Using Semicolons to Combine Clauses: Which sentence correctly combines two closely related independent clauses with a semicolon (;)?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Support, Teaching, Vocab, Semicolons & Themes)',
                'solution' => 'A semicolon correctly joins two complete, closely related clauses without a coordinating conjunction.',
                'options' => [
                    ['The city lights flickered gently; Kisa watched them until calm understanding replaced her despair.', true],
                    ['Although the sun set; the villagers returned home.', false],
                    ['She bought apples; oranges; and bananas.', false],
                    ['Where are you going; right now?', false],
                ],
            ],
            [
                'name' => 'Rephrasing Archaic Expressions: Which option correctly translates (i) "there was no house but someone had died in it", (ii) "give thee medicine", and (iii) "kinsmen" into modern English?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Support, Teaching, Vocab, Semicolons & Themes)',
                'solution' => 'Modern equivalents: (i) there was no house where someone had not died, (ii) give you medicine, (iii) relatives.',
                'options' => [
                    ['(i) there was no house where someone had not died; (ii) give you medicine; (iii) relatives', true],
                    ['(i) every house was newly built; (ii) steal medicine; (iii) strangers', false],
                    ['(i) no one ever lived in a house; (ii) pray for rain; (iii) neighbours only', false],
                    ['(i) some houses had no doors; (ii) hide medicine; (iii) merchants', false],
                ],
            ],
            [
                'name' => 'Why the Buddha Used Mustard-Seed: Which option best explains why the Buddha asked Kisa Gotami for mustard-seed instead of lecturing her directly?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Support, Teaching, Vocab, Semicolons & Themes)',
                'solution' => 'Asking for mustard-seed from an untouched house let Kisa experience firsthand that every household knows death, leading her to real wisdom.',
                'options' => [
                    ['Visiting homes herself led her to discover directly that no family escapes loss, turning grief into shared understanding.', true],
                    ['The Buddha simply wanted mustard-seed to cook his evening meal.', false],
                    ['He hoped to exhaust her so she would stop asking questions.', false],
                    ['Mustard-seed was known to bring dead people back to life.', false],
                ],
            ],
            [
                'name' => "Inner Self vs. Outward Beauty in 'For Anne Gregory': Which option best captures the central debate between the two speakers in Yeats's poem?",
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Support, Teaching, Vocab, Semicolons & Themes)',
                'solution' => 'Anne wants to be loved for her inner self rather than her golden hair, while the speaker insists humans are swayed by appearance and only God loves unconditionally.',
                'options' => [
                    ['Anne longs to be loved for her true self, while the speaker argues humans judge by outward beauty and only God loves purely.', true],
                    ['Both speakers agree hair dye guarantees immediate lifelong love.', false],
                    ['The poem debates which castle wall is tallest in Ireland.', false],
                    ['Anne argues only outward gold ornaments matter in friendship.', false],
                ],
            ],
            [
                'name' => 'Joy, Sorrow & Perspective: Which option best reflects why accepting universal human experiences helps people grow wiser and calmer?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Support, Teaching, Vocab, Semicolons & Themes)',
                'solution' => 'Accepting that joy and sorrow touch everyone removes selfish isolation, fostering compassion, composure, and steady wisdom.',
                'options' => [
                    ['Recognising that everyone shares both joy and loss eases isolation, builds empathy, and brings lasting composure.', true],
                    ['Pretending sorrow does not exist prevents all change in life.', false],
                    ['Believing only one person suffers makes grief easier to carry.', false],
                    ['Avoiding every relationship guarantees complete peace forever.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'The Sermon at Benares, Assessment',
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
