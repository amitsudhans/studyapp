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

class Class10Chapter2NelsonMandelaAssessment1Seeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("Nelson Mandela: Long Walk to Freedom, Assessment-1") under CBSE/NCERT -> Class 10 -> English -> Chapter 2: Nelson Mandela: Long Walk to Freedom.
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
                'name' => 'Chapter 2: Nelson Mandela: Long Walk to Freedom',
                'subject_id' => $subject->id,
                'standard_id' => $standard->id,
            ],
            ['syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (Questions 1–6)\n"
            .'For decades, ordinary citizens and quiet community leaders kept a hope for fairness alive despite harsh laws and heavy hardships. '
            .'When the new era finally arrived, people remembered that one person\'s achievement stood on the courage of countless others who had stood firm before them. '
            .'True progress, they felt, meant ensuring that no group was left behind in poverty or fear.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'At the edge of a forest reserve, a tiger prowled along a misty ridge before dawn, listening to the rustle of dry leaves. '
            .'Inside a zoo enclosure, another tiger walked the same short stretch of concrete again and again, paying no attention to early visitors. '
            .'The contrast between restless pacing and wide territory made the loss of freedom unmistakable.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'How did ordinary citizens and community leaders keep hope alive for decades?',
                'description' => $passage1,
                'solution' => 'They kept hope for fairness alive despite harsh laws and heavy hardships.',
                'options' => [
                    ['They kept hope for fairness alive despite harsh laws and heavy hardships', true],
                    ['They left the country permanently to avoid hardship', false],
                    ['They waited silently without supporting one another', false],
                    ['They ignored the laws by closing public squares', false],
                ],
            ],
            [
                'name' => 'What did people remember when the new era finally arrived?',
                'description' => $passage1,
                'solution' => 'People remembered that one person\'s achievement stood on the courage of countless others who had stood firm before them.',
                'options' => [
                    ['One person\'s achievement stood on the courage of countless others before them', true],
                    ['That only a single leader had ever worked for change', false],
                    ['That harsh laws had vanished overnight by chance', false],
                    ['That earlier sacrifices were no longer worth remembering', false],
                ],
            ],
            [
                'name' => 'What did true progress mean to them?',
                'description' => $passage1,
                'solution' => 'True progress meant ensuring that no group was left behind in poverty or fear.',
                'options' => [
                    ['Ensuring that no group was left behind in poverty or fear', true],
                    ['Building taller concrete walls around the town', false],
                    ['Awarding prizes only to the wealthiest citizens', false],
                    ['Forgetting the hardships of earlier generations', false],
                ],
            ],
            [
                'name' => 'How long had this hope been kept alive according to the passage?',
                'description' => $passage1,
                'solution' => 'The opening sentence says "For decades".',
                'options' => [
                    ['For decades', true],
                    ['For a single week', false],
                    ['For one summer', false],
                    ['For two days', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: True progress meant ensuring that no group was left behind in poverty or _______.',
                'description' => $passage1,
                'solution' => 'The passage states: "left behind in poverty or fear."',
                'options' => [
                    ['fear', true],
                    ['laughter', false],
                    ['music', false],
                    ['comfort', false],
                ],
            ],
            [
                'name' => 'True or False: People believed that one person\'s achievement happened without any support or sacrifice from others.',
                'description' => $passage1,
                'solution' => 'False. People remembered that it stood on the courage of countless others who had stood firm before them.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'Where did the tiger in the forest reserve prowl before dawn, and what did it listen to?',
                'description' => $passage2,
                'solution' => 'It prowled along a misty ridge before dawn, listening to the rustle of dry leaves.',
                'options' => [
                    ['Along a misty ridge before dawn; listening to the rustle of dry leaves', true],
                    ['Across a concrete floor; listening to patrolling cars', false],
                    ['Beside iron bars; listening to early visitors', false],
                    ['Inside a narrow cell; listening to loud drums', false],
                ],
            ],
            [
                'name' => 'What did the tiger inside the zoo enclosure do, and how did it react to visitors?',
                'description' => $passage2,
                'solution' => 'It walked the same short stretch of concrete again and again, paying no attention to early visitors.',
                'options' => [
                    ['It walked the same short stretch of concrete repeatedly, ignoring early visitors', true],
                    ['It roared joyfully and leaped toward the visitors', false],
                    ['It prowled across wide territory chasing plump deer', false],
                    ['It slept peacefully in tall wet grass', false],
                ],
            ],
            [
                'name' => 'What did the contrast between the two tigers make unmistakable?',
                'description' => $passage2,
                'solution' => 'The contrast between restless pacing and wide territory made the loss of freedom unmistakable.',
                'options' => [
                    ['The loss of freedom', true],
                    ['That concrete floors are softer than grass', false],
                    ['That tigers prefer small enclosures', false],
                    ['That visitors enjoy watching animals sleep', false],
                ],
            ],
            [
                'name' => 'When did the tiger in the forest reserve prowl along the ridge?',
                'description' => $passage2,
                'solution' => 'The passage states it prowled along a misty ridge before dawn.',
                'options' => [
                    ['Before dawn', true],
                    ['At bright noon', false],
                    ['During a hailstorm', false],
                    ['In the middle of afternoon', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: What is the main theme of this passage?',
                'description' => $passage2,
                'solution' => 'Confinement restricts natural movement and highlights the contrast between captivity and the wild.',
                'options' => [
                    ['Confinement restricts natural movement and highlights the contrast between captivity and the wild', true],
                    ['Zoo enclosures are wider than entire forests', false],
                    ['Tigers never walk at night or dawn', false],
                    ['Early visitors make wild tigers calmer', false],
                ],
            ],
            [
                'name' => 'True or False: The tiger inside the zoo enclosure paid close attention to early visitors.',
                'description' => $passage2,
                'solution' => 'False. It paid no attention to early visitors.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section B — Grammar & Vocabulary (Q13-Q42)
            [
                'name' => 'Match "a rainbow gathering" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, IDIOMS & NOUN-VERB PAIRS',
                'solution' => '"A rainbow gathering" means a coming together of people of different colours, races, and nations.',
                'options' => [
                    ['a coming together of different colours, races, and nations', true],
                    ['a single-race event', false],
                    ['a monsoon shower', false],
                    ['a painting exhibition', false],
                ],
            ],
            [
                'name' => 'Match "a glimmer of humanity" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, IDIOMS & NOUN-VERB PAIRS',
                'solution' => '"A glimmer of humanity" means a faint sign of human kindness, compassion, or goodness.',
                'options' => [
                    ['a faint sign of human kindness or goodness', true],
                    ['total cruelty', false],
                    ['a bright star at midnight', false],
                    ['a loud crowd', false],
                ],
            ],
            [
                'name' => 'Match "keep me going" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, IDIOMS & NOUN-VERB PAIRS',
                'solution' => '"Keep me going" means help me continue living in hope and perseverance during a hard situation.',
                'options' => [
                    ['help me continue living in hope during a hard situation', true],
                    ['make me stop trying', false],
                    ['send me home early', false],
                    ['hide me from guards', false],
                ],
            ],
            [
                'name' => 'Match "earning my keep" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, IDIOMS & NOUN-VERB PAIRS',
                'solution' => '"Earning my keep" means earning enough money to live on and support oneself.',
                'options' => [
                    ['earning enough money to live on', true],
                    ['keeping borrowed books', false],
                    ['saving old stamps', false],
                    ['skipping daily work', false],
                ],
            ],
            [
                'name' => 'Match "illusion" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, IDIOMS & NOUN-VERB PAIRS',
                'solution' => 'An "illusion" is something that appears real or true but actually is not.',
                'options' => [
                    ['something that appears real but is not', true],
                    ['a proven scientific fact', false],
                    ['a firm promise', false],
                    ['a stone monument', false],
                ],
            ],
            [
                'name' => 'Match "transitory" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, IDIOMS & NOUN-VERB PAIRS',
                'solution' => '"Transitory" means temporary; not permanent or lasting.',
                'options' => [
                    ['not permanent or temporary', true],
                    ['lasting forever', false],
                    ['deep and heavy', false],
                    ['bright and clear', false],
                ],
            ],
            [
                'name' => 'Form the noun from the verb "imprison" by adding "-ment":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, IDIOMS & NOUN-VERB PAIRS',
                'solution' => 'Adding "-ment" to "imprison" forms "imprisonment".',
                'options' => [
                    ['imprisonment', true],
                    ['imprisonion', false],
                    ['imprisonance', false],
                    ['imprisonhood', false],
                ],
            ],
            [
                'name' => 'Form the noun from the verb "subjugate" by adding "-ion":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, IDIOMS & NOUN-VERB PAIRS',
                'solution' => 'Adding "-ion" to "subjugate" forms the noun "subjugation".',
                'options' => [
                    ['subjugation', true],
                    ['subjugatement', false],
                    ['subjugatance', false],
                    ['subjugatehood', false],
                ],
            ],

            // Noun-Verb Pairs, 'The' with Proper Names & Balanced Contrasts (Q21-Q28)
            [
                'name' => 'Form the noun from the verb "humiliate" by adding "-ion":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: NOUN-VERB PAIRS & BALANCED CONTRASTS',
                'solution' => 'Adding "-ion" to "humiliate" forms the noun "humiliation".',
                'options' => [
                    ['humiliation', true],
                    ['humiliatement', false],
                    ['humiliatance', false],
                    ['humiliatehood', false],
                ],
            ],
            [
                'name' => 'In "Many people think that Madhuri Dixit is the Madhubala of our times", what does "the Madhubala" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: NOUN-VERB PAIRS & BALANCED CONTRASTS',
                'solution' => 'Using "the" before a famous proper name means someone with the iconic grace, status, or qualities comparable to that figure.',
                'options' => [
                    ['An iconic star or grace comparable to Madhubala', true],
                    ['A close relative of Madhubala', false],
                    ['Someone who lives in Madhubala\'s house', false],
                    ['A person with the exact same birth date', false],
                ],
            ],
            [
                'name' => 'Complete Mandela\'s balanced contrast: "I was not born with a hunger to be free. _______."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: NOUN-VERB PAIRS & BALANCED CONTRASTS',
                'solution' => 'Mandela wrote: "I was not born with a hunger to be free. I was born free — free in every way that I could know."',
                'options' => [
                    ['I was born free', true],
                    ['I always disliked freedom', false],
                    ['I stayed inside my village', false],
                    ['I had no family duties', false],
                ],
            ],
            [
                'name' => 'Complete Mandela\'s balanced contrast: "It requires such depths of oppression _______."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: NOUN-VERB PAIRS & BALANCED CONTRASTS',
                'solution' => 'Mandela wrote: "It requires such depths of oppression to create such heights of character."',
                'options' => [
                    ['to create such heights of character', true],
                    ['to stop everyone from singing', false],
                    ['to build concrete zoos', false],
                    ['to forget our past completely', false],
                ],
            ],
            [
                'name' => 'Complete the contrast in Mandela\'s text: "For decades the Union Buildings had been the seat of white supremacy, and now _______."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: NOUN-VERB PAIRS & BALANCED CONTRASTS',
                'solution' => 'Mandela contrasts the past with the present: "...and now it was the site of a rainbow gathering of different colours and nations".',
                'options' => [
                    ['it was the site of a rainbow gathering of different colours and nations', true],
                    ['it was closed to every visitor forever', false],
                    ['it served only as a military warehouse', false],
                    ['nobody attended the inauguration ceremony', false],
                ],
            ],
            [
                'name' => 'Complete the contrast in Mandela\'s text: "My country is rich in the minerals and gems that lie beneath its soil, _______."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: NOUN-VERB PAIRS & BALANCED CONTRASTS',
                'solution' => 'Mandela wrote: "...but I have always known that its greatest wealth is its people, finer and truer than the purest diamonds."',
                'options' => [
                    ['but its greatest wealth is its people', true],
                    ['and nothing else matters more than gold', false],
                    ['so nobody needs education or freedom', false],
                    ['yet its forests hold no wildlife', false],
                ],
            ],
            [
                'name' => 'Identify the poetic device in: "On pads of velvet quiet, / In his quiet rage"',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: NOUN-VERB PAIRS & BALANCED CONTRASTS',
                'solution' => 'Repeating the word "quiet" across consecutive lines emphasizes the contrast between silent steps and boiling rage: Repetition.',
                'options' => [
                    ['Repetition', true],
                    ['Hyperbole', false],
                    ['Acrostic', false],
                    ['Spoonerism', false],
                ],
            ],
            [
                'name' => 'In "A Tiger in the Zoo", which stanza describes the tiger snarling around houses at the jungle\'s edge?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: NOUN-VERB PAIRS & BALANCED CONTRASTS',
                'solution' => 'Stanza 3 describes what the tiger should be doing in the wild ("snarling around houses / At the jungle\'s edge").',
                'options' => [
                    ['Stanza 3 — describing what he should be doing in the wild', true],
                    ['Stanza 1 — describing his cage', false],
                    ['Stanza 4 — describing him locked in a concrete cell', false],
                    ['Stanza 5 — describing patrolling cars at night', false],
                ],
            ],

            // Unit Knowledge & Poetic Devices Checks (Q29-Q42)
            [
                'name' => 'In "Long Walk to Freedom", how many years did Nelson Mandela spend in prison?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'Nelson Mandela spent thirty years in prison (27 years on Robben Island and other prisons, described in the text as "thirty years").',
                'options' => [
                    ['Thirty years', true],
                    ['Five years', false],
                    ['Ten years', false],
                    ['Two months', false],
                ],
            ],
            [
                'name' => 'Which two national anthems were sung at the inauguration, and why was that vision meaningful?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Nkosi Sikelel -iAfrika" and "Die Stem" were sung together, symbolising unity as former rivals began sharing a common nation.',
                'options' => [
                    ['"Nkosi Sikelel -iAfrika" and "Die Stem", symbolising unity as former rivals shared one nation', true],
                    ['Two foreign anthems from Europe and Asia', false],
                    ['Only one anthem sung by soldiers alone', false],
                    ['No anthems were sung during the ceremony', false],
                ],
            ],
            [
                'name' => 'Why does Mandela call freedom "indivisible"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'Because the chains on any one of his people were chains on all of them and on him—oppression harms both oppressed and oppressor.',
                'options' => [
                    ['Because the chains on any one of his people were chains on all of them and on him', true],
                    ['Because freedom can be divided into small pieces', false],
                    ['Because only leaders deserve full freedom', false],
                    ['Because laws never change across generations', false],
                ],
            ],
            [
                'name' => 'What does Mandela mean when he says he is "simply the sum of all those African patriots" who went before him?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'He means he carries forward the legacy, courage, and sacrifices of generations of freedom fighters who made that day possible.',
                'options' => [
                    ['He carries forward the legacy, courage, and sacrifices of generations of freedom fighters', true],
                    ['He added their ages together mathematically', false],
                    ['He worked entirely alone without earlier movements', false],
                    ['He wrote a biography listing only their names', false],
                ],
            ],
            [
                'name' => 'In "A Tiger in the Zoo", what does the tiger hear as the last voice at night, and what does it stare at?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'He hears the last voice at night, the patrolling cars, and stares with his brilliant eyes at the brilliant stars.',
                'options' => [
                    ['The patrolling cars; the brilliant stars', true],
                    ['Birds singing; the morning sun', false],
                    ['Plump deer; the river water', false],
                    ['Villagers cheering; the zoo gate', false],
                ],
            ],
            [
                'name' => 'Which word in Stanza 1 of "A Tiger in the Zoo" contrasts with "quiet" in "quiet rage"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Rage" contrasts sharply with "quiet", showing deep suppressed anger beneath a silent exterior.',
                'options' => [
                    ['"rage"', true],
                    ['"pads"', false],
                    ['"velvet"', false],
                    ['"stripes"', false],
                ],
            ],
            [
                'name' => 'How does the poem "A Tiger in the Zoo" move in setting from start to end?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'It moves from the cage/zoo to the jungle/wild and back to the concrete cell/zoo at night.',
                'options' => [
                    ['From the cage/zoo to the jungle/wild and back to the concrete cell/zoo at night', true],
                    ['Only inside a dense jungle', false],
                    ['From a city market to a snowy mountain', false],
                    ['From a riverboat to a desert camp', false],
                ],
            ],
            [
                'name' => 'What does "inevitably" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Inevitably" means unavoidably or as is certain to happen.',
                'options' => [
                    ['Unavoidably or certainly', true],
                    ['Rarely or never', false],
                    ['Playfully', false],
                    ['Secretly', false],
                ],
            ],
            [
                'name' => 'What does "animated" mean in Mandela\'s text ("that animated my life")?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Animated" means gave life, energy, inspiration, or purpose to.',
                'options' => [
                    ['Gave life, energy, or purpose to', true],
                    ['Put to sleep', false],
                    ['Ended abruptly', false],
                    ['Ignored quietly', false],
                ],
            ],
            [
                'name' => 'What does "spectacular array" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Spectacular array" means an impressive, dramatic, and colourful display.',
                'options' => [
                    ['An impressive and colourful display', true],
                    ['A quiet whisper', false],
                    ['A small empty room', false],
                    ['A dull routine', false],
                ],
            ],
            [
                'name' => 'What does "despised" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Despised" means hated or held in very low opinion.',
                'options' => [
                    ['Hated or held in very low opinion', true],
                    ['Admired deeply', false],
                    ['Protected carefully', false],
                    ['Welcomed warmly', false],
                ],
            ],
            [
                'name' => 'What does "lurking" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Lurking" means waiting, hiding, or moving secretly in shadow.',
                'options' => [
                    ['Waiting or moving secretly in shadow', true],
                    ['Marching openly in a parade', false],
                    ['Sleeping loudly in sunlight', false],
                    ['Singing from a rooftop', false],
                ],
            ],
            [
                'name' => 'What does "baring" mean in "Baring his white fangs, his claws"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Baring" means uncovering or revealing/showing.',
                'options' => [
                    ['Uncovering or showing', true],
                    ['Hiding carefully', false],
                    ['Brushing cleanly', false],
                    ['Softening gently', false],
                ],
            ],
            [
                'name' => 'What does "patrolling" mean in "The patrolling cars"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Patrolling" means moving around an area regularly to guard, check, or watch over it.',
                'options' => [
                    ['Moving around an area to guard or watch over it', true],
                    ['Parked permanently inside a garage', false],
                    ['Racing silently across grass', false],
                    ['Abandoned on a hillside', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'Short Speech: Which option best frames a speech on "True Liberty Is Freedom from Poverty, Deprivation and All Forms of Discrimination"?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Speech, Opinion, Noun-Verb Pairs, Idioms, Contrasts, Heteronyms & Themes)',
                'solution' => 'A compelling speech links political freedom with ending poverty, deprivation, and discrimination while upholding human rights.',
                'options' => [
                    ['Good morning! A truly free nation ensures every citizen lives free from poverty, deprivation, and discrimination—with equal rights and dignity for all.', true],
                    ['Dear Diary, A tiger walked past the ridge today.', false],
                    ['NOTICE: Zoo tickets cost twenty rupees.', false],
                    ['Illusion, transitory, snarls, lurking.', false],
                ],
            ],
            [
                'name' => 'Opinion Paragraph: Which option expresses a balanced view on equality, fairness, and overcoming prejudice in everyday life?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Speech, Opinion, Noun-Verb Pairs, Idioms, Contrasts, Heteronyms & Themes)',
                'solution' => 'A thoughtful opinion paragraph promotes fairness, listening across differences, and rejecting prejudice.',
                'options' => [
                    ['Overcoming prejudice starts with everyday fairness—listening respectfully, judging by character rather than labels, and welcoming every voice.', true],
                    ['Prejudice is harmless in schools and towns.', false],
                    ['Fairness means treating only one group kindly.', false],
                    ['Equality prevents people from working together.', false],
                ],
            ],
            [
                'name' => 'Noun-Verb Pairs: Which option uses noun forms from Unit 2 (assistance, subjugation, humiliation, imprisonment) accurately?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Speech, Opinion, Noun-Verb Pairs, Idioms, Contrasts, Heteronyms & Themes)',
                'solution' => '"Imprisonment", "humiliation", and "assistance" are used accurately as nouns.',
                'options' => [
                    ['Despite years of imprisonment and humiliation, quiet assistance from comrades kept the hope for justice alive.', true],
                    ['They tried to imprisonment him without reason.', false],
                    ['Her humiliate was very difficult.', false],
                    ['We must subjugation unfair rules.', false],
                ],
            ],
            [
                'name' => 'Idiomatic Expressions: Which option accurately uses Unit 2 idioms ("pushed to our limits", "keep me going", "not unmindful of", "twilight existence")?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Speech, Opinion, Noun-Verb Pairs, Idioms, Contrasts, Heteronyms & Themes)',
                'solution' => 'All idioms fit smoothly and express perseverance and awareness.',
                'options' => [
                    ['Even when pushed to our limits in a twilight existence, a glimmer of kindness kept me going, and we stay not unmindful of earlier sacrifices.', true],
                    ['She earned her keep by dropping a bandage.', false],
                    ['Twilight existence means eating breakfast at noon.', false],
                    ['He kept me going with concrete bars.', false],
                ],
            ],
            [
                'name' => 'Contrasts Across Time: Which option contrasts past conditions with present or future hopes using "but", "although", or "now"?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Speech, Opinion, Noun-Verb Pairs, Idioms, Contrasts, Heteronyms & Themes)',
                'solution' => '"Although... now..." clearly contrasts past division with present hope.',
                'options' => [
                    ['Although harsh laws once divided the town, now residents gather under the same sky to build a fairer future.', true],
                    ['Harsh laws existed and it rained yesterday.', false],
                    ['Now and then, people walked in the park.', false],
                    ['The tiger paced in the cage.', false],
                ],
            ],
            [
                'name' => 'Homophones & Heteronyms: Which option uses heteronyms (wound, desert, tear) with distinct meanings accurately?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Speech, Opinion, Noun-Verb Pairs, Idioms, Contrasts, Heteronyms & Themes)',
                'solution' => '"Tear" (rip vs. teardrop) and "wound" (coiled vs. injury) show clear shifts in meaning.',
                'options' => [
                    ['A tear fell as she carefully wiped the wound. Please do not tear the page while reading about the desert.', true],
                    ['All heteronyms are pronounced the exact same way.', false],
                    ['He ate a sandy desert after lunch.', false],
                    ['She wound a loud tear around her book.', false],
                ],
            ],
            [
                'name' => 'Freedom & Shared Humanity: Which option explains why Mandela believed freedom is indivisible and prejudice harms both sides?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Speech, Opinion, Noun-Verb Pairs, Idioms, Contrasts, Heteronyms & Themes)',
                'solution' => 'Oppressing others traps the oppressor in hatred and prejudice, so true freedom exists only when everyone is free.',
                'options' => [
                    ['Mandela believed freedom cannot be separated—chains on one person bind all, and prejudice traps the oppressor in hatred just as it harms the oppressed.', true],
                    ['Freedom can be given to one group while denying another.', false],
                    ['Oppressors remain completely free from hatred.', false],
                    ['Shared humanity has nothing to do with justice.', false],
                ],
            ],
            [
                'name' => 'Poetic Contrast & Wildlife: Which option explains how Leslie Norris uses movement and imagery to contrast wild life with cage life?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Speech, Opinion, Noun-Verb Pairs, Idioms, Contrasts, Heteronyms & Themes)',
                'solution' => 'Silent stalking and snarling in shadows contrast sharply with pacing a few steps behind bars in quiet rage.',
                'options' => [
                    ['Norris contrasts fluid stalking through long grass and snarling at the jungle edge with cramped pacing in a concrete cell and staring past bars at stars.', true],
                    ['Norris shows the tiger enjoying zoo visitors every morning.', false],
                    ['Both settings use identical imagery of iron bars.', false],
                    ['The poem never mentions the jungle or wild animals.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Nelson Mandela: Long Walk to Freedom, Assessment-1',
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
