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

class Class10Chapter8TheSermonAtBenaresAssessment1Seeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("The Sermon at Benares, Assessment-1") under CBSE/NCERT -> Class 10 -> English -> Chapter 8: The Sermon at Benares.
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
            .'During a severe summer drought, a young gardener carried an empty clay pitcher from door to door hoping to find a well untouched by the dry spell. '
            .'At every doorstep, neighbours showed her wells that had dropped low, reminding her that the entire valley shared the same hardship. '
            .'Returning home at dusk, she pooled her remaining water with two neighbours to keep their young saplings alive together.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'Before a school talent show, a singer worried whether the audience would judge him solely by his sparkling stage jacket rather than his voice. '
            .'His music teacher smiled and reminded him that costumes may catch the eye for a moment, but sincerity in every note is what truly moves listeners. '
            .'Performing in a simple white shirt, he won warm applause from the entire hall.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'What did the young gardener carry from door to door during a severe summer drought, and what did she hope to find?',
                'description' => $passage1,
                'solution' => 'She carried an empty clay pitcher from door to door hoping to find a well untouched by the dry spell.',
                'options' => [
                    ['An empty clay pitcher; a well untouched by the dry spell', true],
                    ['A wooden bucket; a bundle of mustard-seed', false],
                    ['A silver cup; a fresh batch of rose petals', false],
                    ['A canvas sack; a shade tree in full bloom', false],
                ],
            ],
            [
                'name' => 'What did neighbours show her at every doorstep, and what did it remind her of?',
                'description' => $passage1,
                'solution' => 'They showed her wells that had dropped low, reminding her that the entire valley shared the same hardship.',
                'options' => [
                    ['Wells that had dropped low; the entire valley shared the same hardship', true],
                    ['Full overflowing tanks; only her garden had dried up', false],
                    ['Empty flowerpots; drought never lasts past noon', false],
                    ['New iron pipes; water should never be shared', false],
                ],
            ],
            [
                'name' => 'What did she do when she returned home at dusk?',
                'description' => $passage1,
                'solution' => 'She pooled her remaining water with two neighbours to keep their young saplings alive together.',
                'options' => [
                    ['Pooled her remaining water with two neighbours to keep their young saplings alive together', true],
                    ['Locked her pitcher inside a shed and refused to help anyone', false],
                    ['Poured all the water onto the dusty road outside her gate', false],
                    ['Packed her bags and left the valley that evening', false],
                ],
            ],
            [
                'name' => 'When did she return home?',
                'description' => $passage1,
                'solution' => 'The passage says: "Returning home at dusk".',
                'options' => [
                    ['At dusk', true],
                    ['At dawn', false],
                    ['At midday', false],
                    ['After midnight', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: At every doorstep, neighbours reminded her that the entire _______ shared the same hardship.',
                'description' => $passage1,
                'solution' => 'The passage reads: "reminding her that the entire valley shared the same hardship."',
                'options' => [
                    ['valley', true],
                    ['palace', false],
                    ['harbour', false],
                    ['market', false],
                ],
            ],
            [
                'name' => 'True or False: She found an untouched well at the very first house and kept all the water for herself.',
                'description' => $passage1,
                'solution' => 'False. Every neighbour showed her low wells, and she pooled her remaining water with two neighbours.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'What did the singer worry about before the school talent show?',
                'description' => $passage2,
                'solution' => 'He worried whether the audience would judge him solely by his sparkling stage jacket rather than his voice.',
                'options' => [
                    ['Whether the audience would judge him solely by his sparkling stage jacket rather than his voice', true],
                    ['Whether he would forget the path to the school hall', false],
                    ['Whether the talent show would be cancelled due to rain', false],
                    ['Whether his microphone would fall off the roof', false],
                ],
            ],
            [
                'name' => 'What did his music teacher remind him?',
                'description' => $passage2,
                'solution' => 'That costumes may catch the eye for a moment, but sincerity in every note is what truly moves listeners.',
                'options' => [
                    ['Costumes catch the eye briefly, but sincerity in every note truly moves listeners', true],
                    ['Sparkling jackets are the only reason judges award prizes', false],
                    ['Audience members never listen to the singer\'s voice', false],
                    ['Simple shirts are strictly forbidden on stage', false],
                ],
            ],
            [
                'name' => 'What did he wear when he performed, and how did the hall respond?',
                'description' => $passage2,
                'solution' => 'He performed in a simple white shirt and won warm applause from the entire hall.',
                'options' => [
                    ['A simple white shirt; won warm applause from the entire hall', true],
                    ['A bright gold cloak; silence filled the room', false],
                    ['A sparkling stage jacket; people walked out early', false],
                    ['A plain blue coat; judges refused to score him', false],
                ],
            ],
            [
                'name' => 'Who reminded the singer about sincerity in every note?',
                'description' => $passage2,
                'solution' => 'The passage says: "His music teacher smiled and reminded him".',
                'options' => [
                    ['His music teacher', true],
                    ['His neighbour', false],
                    ['A young collector', false],
                    ['The school librarian', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: What is the central idea of this passage?',
                'description' => $passage2,
                'solution' => 'Sincere inner talent and character matter more than outward show.',
                'options' => [
                    ['Sincere inner talent and character matter more than outward show', true],
                    ['Sparkling stage jackets improve a singer\'s voice', false],
                    ['School talent shows prohibit white shirts', false],
                ],
            ],
            [
                'name' => 'True or False: The audience refused to applaud because he wore a simple white shirt.',
                'description' => $passage2,
                'solution' => 'False. Performing in a simple white shirt, he won warm applause from the entire hall.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section B — Vocabulary, Archaic Expressions & Semicolon Usage (Q13-Q20)
            [
                'name' => 'Match "desolation" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Vocabulary, Archaic Expressions & Semicolon Usage)',
                'solution' => '"Desolation" means deep sorrow, emptiness, or loneliness.',
                'options' => [
                    ['deep sorrow, emptiness, or loneliness', true],
                    ['cheerful celebration', false],
                    ['loud applause', false],
                    ['bright sunlight', false],
                ],
            ],
            [
                'name' => 'Match "be subject to" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Vocabulary, Archaic Expressions & Semicolon Usage)',
                'solution' => '"Be subject to" means bound to experience or be under the authority/effect of.',
                'options' => [
                    ['bound to experience or be under the authority/effect of', true],
                    ['immune to', false],
                    ['distant from', false],
                    ['proud of', false],
                ],
            ],
            [
                'name' => 'Match "befitted" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Vocabulary, Archaic Expressions & Semicolon Usage)',
                'solution' => '"Befitted" means was suitable or appropriate for.',
                'options' => [
                    ['was suitable or appropriate for', true],
                    ['was unworthy of', false],
                    ['escaped from quickly', false],
                    ['refused angrily', false],
                ],
            ],
            [
                'name' => 'Match "heretofore" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Vocabulary, Archaic Expressions & Semicolon Usage)',
                'solution' => '"Heretofore" means before this time or until now.',
                'options' => [
                    ['before this time or until now', true],
                    ['far in the future', false],
                    ['late tomorrow night', false],
                    ['never again', false],
                ],
            ],
            [
                'name' => 'Match "shielded" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Vocabulary, Archaic Expressions & Semicolon Usage)',
                'solution' => '"Shielded" means protected from harm or unpleasant sights.',
                'options' => [
                    ['protected from harm or unpleasant sights', true],
                    ['exposed to danger', false],
                    ['dropped carelessly', false],
                    ['painted in gold', false],
                ],
            ],
            [
                'name' => 'Rephrase "there was no house but some beloved one had died in it" in modern English:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Vocabulary, Archaic Expressions & Semicolon Usage)',
                'solution' => 'It means every single house had lost someone dear to them.',
                'options' => [
                    ['every single house had lost someone dear to them', true],
                    ['no one had died in any house', false],
                    ['only one house had a family living inside', false],
                    ['houses were abandoned after summer', false],
                ],
            ],
            [
                'name' => 'Break the semicolon sentence "For there is not any means by which those who have been born can avoid dying; after reaching old age there is death; of such a nature are living beings." into how many simple sentences?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Vocabulary, Archaic Expressions & Semicolon Usage)',
                'solution' => 'The two semicolons separate three complete independent clauses, which become three simple sentences.',
                'options' => [
                    ['three simple sentences', true],
                    ['one question', false],
                    ['five fragments', false],
                    ['two exclamations', false],
                ],
            ],
            [
                'name' => 'Match "declare" in "But yesternight declare" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Vocabulary, Archaic Expressions & Semicolon Usage)',
                'solution' => '"Declare" means state or announce solemnly.',
                'options' => [
                    ['state or announce solemnly', true],
                    ['whisper secretly', false],
                    ['forget quickly', false],
                    ['laugh quietly', false],
                ],
            ],

            // Section B — Textual Idioms, Punctuation & Poetic Terms (Q21-Q28)
            [
                'name' => 'In "The Sermon at Benares", where did the Buddha preach his first sermon, and on which river is that city located?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Textual Idioms, Punctuation & Poetic Terms)',
                'solution' => 'He preached his first sermon at the city of Benares, on the River Ganges.',
                'options' => [
                    ['At the city of Benares, on the River Ganges', true],
                    ['At Delhi on the Yamuna', false],
                    ['At Kolkata on the Hooghly', false],
                    ['At Jaipur on the Luni', false],
                ],
            ],
            [
                'name' => 'Why did neighbours say Kisa Gotami had "lost her senses" at first?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Textual Idioms, Punctuation & Poetic Terms)',
                'solution' => 'Because she was carrying her dead son from house to house asking for medicine to cure him.',
                'options' => [
                    ['She was carrying her dead son from house to house asking for medicine to cure him', true],
                    ['She lost her purse at the morning market', false],
                    ['She refused to speak to anyone after a storm', false],
                    ['She dyed her hair three different colours', false],
                ],
            ],
            [
                'name' => 'Who directed Kisa Gotami to Sakyamuni, the Buddha?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Textual Idioms, Punctuation & Poetic Terms)',
                'solution' => 'A man she met knew the Buddha could help her understand and directed her to Sakyamuni.',
                'options' => [
                    ['A man she met who knew the Buddha could help her understand', true],
                    ['Her brother', false],
                    ['The town baker', false],
                    ['A royal messenger from the palace', false],
                ],
            ],
            [
                'name' => 'What did the people say when Kisa Gotami asked if anyone had died in their family?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Textual Idioms, Punctuation & Poetic Terms)',
                'solution' => 'They replied: "Alas! the living are few, but the dead are many. Do not remind us of our deepest grief."',
                'options' => [
                    ['"Alas! the living are few, but the dead are many. Do not remind us of our deepest grief."', true],
                    ['"Take all the mustard-seed you want; nobody has ever died here."', false],
                    ['"Come back next month after the harvest festival ends."', false],
                    ['"We do not keep mustard-seed in this neighbourhood."', false],
                ],
            ],
            [
                'name' => 'What does the Buddha compare mortals carried off by death to in "The Sermon at Benares"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Textual Idioms, Punctuation & Poetic Terms)',
                'solution' => 'The Buddha compares mortals carried off by death to an ox that is led to the slaughter.',
                'options' => [
                    ['an ox that is led to the slaughter', true],
                    ['a bird flying home', false],
                    ['a boat sailing gently down a canal', false],
                    ['a kite rising into the breeze', false],
                ],
            ],
            [
                'name' => 'In "For Anne Gregory", what three hair-dye colours does Anne mention?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Textual Idioms, Punctuation & Poetic Terms)',
                'solution' => 'Anne says she can set such colour there—brown, black, or carrot.',
                'options' => [
                    ['brown, black, or carrot', true],
                    ['silver, blue, or green', false],
                    ['white, violet, or grey', false],
                    ['gold, amber, or pink', false],
                ],
            ],
            [
                'name' => 'According to the old religious man quoted in "For Anne Gregory", who alone can love a person "for yourself alone / And not your yellow hair"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Textual Idioms, Punctuation & Poetic Terms)',
                'solution' => 'Only God can love Anne for herself alone and not her yellow hair.',
                'options' => [
                    ['only God', true],
                    ['a wealthy merchant', false],
                    ['a travelling poet', false],
                    ['her closest neighbour', false],
                ],
            ],
            [
                'name' => 'How is "For Anne Gregory" structured?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Textual Idioms, Punctuation & Poetic Terms)',
                'solution' => 'It is structured as a conversation/dialogue of three six-line stanzas between a young man and a young woman.',
                'options' => [
                    ['as a conversation/dialogue of three six-line stanzas between a young man and a young woman', true],
                    ['as a prose diary', false],
                    ['as a single fourteen-line sonnet', false],
                    ['as a historical sermon in five chapters', false],
                ],
            ],

            // Section B — Unit Knowledge & Poetic Devices Checks (Q29-Q42)
            [
                'name' => "Briefly trace Siddhartha Gautama's early life before his enlightenment:",
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => 'Born a prince in northern India, schooled in Hindu sacred scriptures at twelve, married a princess at sixteen, had a son, and lived ten years in royalty until age twenty-five.',
                'options' => [
                    ['Born a prince, schooled in scriptures at 12, married at 16, had a son, and lived in royalty until age 25', true],
                    ['Born a potter, travelled by sea at 10, and never entered a palace', false],
                    ['Born a scholar in Benares who stayed in one monastery his whole life', false],
                    ['Born a merchant who became a king after his fiftieth birthday', false],
                ],
            ],
            [
                'name' => 'What does the name "Buddha" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => '"Buddha" means the Awakened or the Enlightened.',
                'options' => [
                    ['the Awakened or the Enlightened', true],
                    ['the Warrior', false],
                    ['the Traveller', false],
                    ['the Wealthy Ruler', false],
                ],
            ],
            [
                'name' => 'Why did Kisa Gotami consider herself "selfish in my grief" after visiting every house?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => 'She had thought only of her own personal loss without realising that death is universal to every family.',
                'options' => [
                    ['She had thought only of her own loss without realising death is universal to every family', true],
                    ['She had kept too much mustard-seed hidden inside her house', false],
                    ['She had refused to share her dinner with travellers', false],
                    ['She had ignored the advice of the king\'s guards', false],
                ],
            ],
            [
                'name' => 'What happens to someone who keeps weeping and grieving according to the Buddha?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => 'Their pain grows greater, their body suffers and becomes sick and pale, yet the dead are not saved by lamentation.',
                'options' => [
                    ['Pain grows greater and the body turns sick and pale, yet the dead are not saved by lamentation', true],
                    ['Weeping quickly restores the departed person to life', false],
                    ['Grieving without rest brings instant peace of mind', false],
                    ['Complaint erases all sorrow from memory overnight', false],
                ],
            ],
            [
                'name' => "In the Speaking section's grief texts, what is the maxim cited by Amitai Etzioni's relative from Jerusalem?",
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => 'The maxim is: "We are not to ask why, but what"—focusing on what survivors can do for one another.',
                'options' => [
                    ['"We are not to ask why, but what"—focusing on what survivors can do for one another', true],
                    ['"Forget everything immediately"', false],
                    ['"Always remain silent forever"', false],
                    ['"Ask why every single morning"', false],
                ],
            ],
            [
                'name' => 'Why does the speaker in "For Anne Gregory" call Anne\'s yellow hair "great honey-coloured / Ramparts at your ear"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => 'Because her thick golden curls frame her face and ear like protective castle walls, captivating young men before they see her inner self.',
                'options' => [
                    ['Her thick golden curls frame her face like castle walls, captivating admirers before they see her inner self', true],
                    ['She literally wears stone walls painted yellow on her shoulders', false],
                    ['Her hair hides her voice so nobody can hear her speak', false],
                    ['She lives inside a tall fort beside a honey farm', false],
                ],
            ],
            [
                'name' => 'What rhyme scheme does each stanza of "For Anne Gregory" follow?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => 'Each six-line stanza follows the rhyme scheme abcbdb (e.g., despair / ear / alone / hair / yellow / hair).',
                'options' => [
                    ['abcbdb', true],
                    ['aabbcc', false],
                    ['ababab', false],
                    ['free verse with no rhyme', false],
                ],
            ],
            [
                'name' => 'What is the tone of "For Anne Gregory"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => 'Its tone is light and conversational, yet philosophical about human versus divine love.',
                'options' => [
                    ['light, conversational, yet philosophical about human vs. divine love', true],
                    ['angry and bitter', false],
                    ['solemn and tragic like a funeral march', false],
                    ['strict and bureaucratic', false],
                ],
            ],
            [
                'name' => 'What does "alms" mean in "a monk begging for alms"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => '"Alms" means money, food, or gifts given charitably to the poor or monks.',
                'options' => [
                    ['money, food, or gifts given charitably to the poor or monks', true],
                    ['expensive jewels', false],
                    ['written scrolls', false],
                    ['wooden sandals', false],
                ],
            ],
            [
                'name' => 'What does "vowed" mean in "he vowed to stay until enlightenment came"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => '"Vowed" means made a solemn promise or determination.',
                'options' => [
                    ['made a solemn promise or determination', true],
                    ['hesitated', false],
                    ['forgot completely', false],
                    ['complained loudly', false],
                ],
            ],
            [
                'name' => 'What does "extinguished" mean in "as they flickered up and were extinguished again"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => '"Extinguished" means put out or ceased burning.',
                'options' => [
                    ['put out or ceased burning', true],
                    ['shone brighter', false],
                    ['floated upward', false],
                    ['grew taller', false],
                ],
            ],
            [
                'name' => 'What does "immortality" mean in the text?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => '"Immortality" means eternal spiritual life or liberation beyond death.',
                'options' => [
                    ['eternal spiritual life or liberation beyond death', true],
                    ['living in a palace', false],
                    ['owning golden ornaments', false],
                    ['travelling across countries', false],
                ],
            ],
            [
                'name' => 'What does "earthen vessels" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => '"Earthen vessels" means pots or containers made of baked clay.',
                'options' => [
                    ['pots or containers made of baked clay', true],
                    ['silver cups', false],
                    ['glass lamps', false],
                    ['iron shields', false],
                ],
            ],
            [
                'name' => 'What does "blessed" mean at the end of the sermon?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge & Poetic Devices Checks)',
                'solution' => '"Blessed" means endowed with deep spiritual peace and freedom from sorrow.',
                'options' => [
                    ['endowed with deep spiritual peace and freedom from sorrow', true],
                    ['wealthy', false],
                    ['famous in court', false],
                    ['surrounded by gold', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'One Among Billions or Unique Individual: Which option best reflects thinking of oneself as unique while sharing universal human experiences?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Reflection, Grief Support, Vocab, Semicolons & Themes)',
                'solution' => 'Balanced self-awareness honours personal individuality while recognising shared human joy, loss, and mortality.',
                'options' => [
                    ['Each person has a distinct voice and story, yet everyone shares universal experiences of joy, loss, and longing for peace.', true],
                    ['No human being shares any feelings or experiences with anyone else.', false],
                    ['Being one among billions means individual kindness never matters.', false],
                    ['Only kings and princes experience sorrow or change.', false],
                ],
            ],
            [
                'name' => 'Supporting Someone in Grief: Which option best explains practical, compassionate ways to stand beside a friend going through a hard time?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Reflection, Grief Support, Vocab, Semicolons & Themes)',
                'solution' => 'Steady listening, gentle company, and everyday practical help comfort grieving friends more than clichés or pressure.',
                'options' => [
                    ['Sitting quietly with them, listening without judgement, and helping with everyday errands offers steady comfort.', true],
                    ['Telling them not to feel sad and leaving immediately fixes grief.', false],
                    ['Avoiding their home forever helps them recover faster.', false],
                    ['Interrupting their stories with loud jokes always helps.', false],
                ],
            ],
            [
                'name' => "Vocabulary from 'The Sermon at Benares': Which option uses desolation, mortals, enlightenment, or inscrutable accurately?",
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Reflection, Grief Support, Vocab, Semicolons & Themes)',
                'solution' => 'Each term is used accurately: desolation (deep sorrow), mortals (humans bound to die), enlightenment (spiritual wisdom), inscrutable (hard to fathom).',
                'options' => [
                    ['Though grief feels inscrutable in moments of desolation, all mortals seek calm acceptance and the light of enlightenment.', true],
                    ['Desolation means throwing a noisy festival for mortals.', false],
                    ['Enlightenment is a heavy clay pitcher filled with oil.', false],
                    ['Inscrutable means easy to read in giant bold letters.', false],
                ],
            ],
            [
                'name' => 'Semicolons in Compound Sentences: Which sentence correctly uses a semicolon (;) to link two balanced or contrasting ideas without "and" or "but"?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Reflection, Grief Support, Vocab, Semicolons & Themes)',
                'solution' => 'A semicolon joins two independent clauses expressing balanced or contrasting thoughts.',
                'options' => [
                    ['The living are few; the dead are many.', true],
                    ['Because the living are few; the dead are many.', false],
                    ['She brought; mustard-seed, water, and flowers.', false],
                    ['Did the Buddha speak; at Benares?', false],
                ],
            ],
            [
                'name' => 'Modernizing Old-Fashioned Phrasing: Which option correctly rewrites (i) "Pray tell me", (ii) "repaired to the Buddha", and (iii) "Mark!" in everyday English?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Reflection, Grief Support, Vocab, Semicolons & Themes)',
                'solution' => 'Modern equivalents: (i) Please tell me, (ii) went to the Buddha, (iii) Listen carefully! / Notice this!.',
                'options' => [
                    ['(i) Please tell me; (ii) went to the Buddha; (iii) Listen carefully! / Notice this!', true],
                    ['(i) Pray out loud; (ii) mended the Buddha; (iii) Write a number!', false],
                    ['(i) Say nothing; (ii) left Benares; (iii) Walk away!', false],
                    ['(i) Ask a priest; (ii) built a temple; (iii) Stop speaking!', false],
                ],
            ],
            [
                'name' => "Metaphors of Impermanence: Which option best explains the Buddha's comparisons of human life to ripe fruits, earthen vessels, and city lights?",
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Reflection, Grief Support, Vocab, Semicolons & Themes)',
                'solution' => 'All three images convey fragility and impermanence: ripe fruits fall, clay pots break, and lights flicker out.',
                'options' => [
                    ['Just as ripe fruits fall, clay vessels break, and city lights flicker out, every human life is fragile and temporary.', true],
                    ['The three comparisons prove humans can stay physically immortal forever.', false],
                    ['They serve as practical farming instructions for growing orchards.', false],
                    ['They suggest only earthen pots ever wear out over time.', false],
                ],
            ],
            [
                'name' => 'Appearance vs. True Self: Which option thoughtfully reflects whether people can love others for who they are inside rather than outward looks?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Reflection, Grief Support, Vocab, Semicolons & Themes)',
                'solution' => 'Human affection is often first drawn to appearance, yet genuine respect and love deepen when we value inner character and kindness.',
                'options' => [
                    ['Outward looks may catch the eye first, yet lasting affection grows when people truly value kindness and inner character.', true],
                    ['Hair colour is the only dependable measure of a person\'s worth.', false],
                    ['Inner character disappears as soon as someone changes clothes.', false],
                    ['Costumes always guarantee honest friendship forever.', false],
                ],
            ],
            [
                'name' => 'Wisdom Through Experience: Which option best compares how Kisa Gotami learned through personal search rather than simply hearing advice?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Reflection, Grief Support, Vocab, Semicolons & Themes)',
                'solution' => 'Hearing a rule can sound distant, whereas walking door to door made the universality of loss real and transformative for Kisa Gotami.',
                'options' => [
                    ['Walking from door to door transformed an abstract truth into lived insight, helping her accept loss far more deeply than a lecture.', true],
                    ['She learned nothing from visiting homes and ignored every neighbour.', false],
                    ['A quick slogan alone cured her sorrow before she left the temple.', false],
                    ['She searched only to prove the Buddha wrong about mustard-seed.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'The Sermon at Benares, Assessment-1',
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
