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

class Class10Chapter2NelsonMandelaSeeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("Nelson Mandela: Long Walk to Freedom, Assessment") under CBSE/NCERT -> Class 10 -> English -> Chapter 2: Nelson Mandela: Long Walk to Freedom.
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
            .'When the town square reopened after years of division, residents of every background gathered under the same shade trees to celebrate a peaceful new chapter. '
            .'Elders spoke of the long sacrifices made by earlier generations, while younger citizens pledged to treat one another with equal respect. '
            .'By sunset, songs and laughter filled the square, turning old fears into shared hope.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'In a dense forest reserve, a young leopard moved silently through tall grass along a riverbed, its spotted coat blending with dappled sunlight. '
            .'Far away in a crowded city zoo, another big cat paced back and forth across a narrow stone floor behind iron bars. '
            .'Watching both scenes side by side showed how freedom shapes an animal\'s spirit and movement.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'Where did residents of every background gather, and why?',
                'description' => $passage1,
                'solution' => 'They gathered under the same shade trees in the reopened town square to celebrate a peaceful new chapter.',
                'options' => [
                    ['Under the same shade trees in the reopened town square, to celebrate a peaceful new chapter', true],
                    ['Inside a dark railway station, to catch an evening train', false],
                    ['Outside an auditorium, to watch a school debate', false],
                    ['At a village post office, to collect money orders', false],
                ],
            ],
            [
                'name' => 'What did elders speak of, and what did younger citizens pledge?',
                'description' => $passage1,
                'solution' => 'Elders spoke of the long sacrifices made by earlier generations, while younger citizens pledged to treat one another with equal respect.',
                'options' => [
                    ['Elders spoke of earlier generations\' sacrifices; youth pledged to treat one another with equal respect', true],
                    ['Elders spoke of winter storms; youth pledged to plant mango trees', false],
                    ['Elders spoke of train routes; youth pledged to build stone bridges', false],
                    ['Elders spoke of old stamps; youth pledged to write letters daily', false],
                ],
            ],
            [
                'name' => 'What filled the town square by sunset, and how did it change the mood?',
                'description' => $passage1,
                'solution' => 'Songs and laughter filled the square by sunset, turning old fears into shared hope.',
                'options' => [
                    ['Songs and laughter, turning old fears into shared hope', true],
                    ['Heavy hail and wind, turning hope into despair', false],
                    ['Silent crowds, turning the square gloomy', false],
                    ['Loud sirens, causing residents to run indoors', false],
                ],
            ],
            [
                'name' => 'When did the town square reopen?',
                'description' => $passage1,
                'solution' => 'The town square reopened after years of division.',
                'options' => [
                    ['After years of division', true],
                    ['After a two-hour rainstorm', false],
                    ['During a winter festival', false],
                    ['Before anyone arrived in town', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Younger citizens pledged to treat one another with equal _______.',
                'description' => $passage1,
                'solution' => 'The passage states: "pledged to treat one another with equal respect."',
                'options' => [
                    ['respect', true],
                    ['suspicion', false],
                    ['anger', false],
                    ['silence', false],
                ],
            ],
            [
                'name' => 'True or False: Residents stayed away from the town square and refused to celebrate together.',
                'description' => $passage1,
                'solution' => 'False. Residents of every background gathered together to celebrate a peaceful new chapter.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'How did the young leopard move through tall grass along the riverbed?',
                'description' => $passage2,
                'solution' => 'It moved silently through tall grass along a riverbed, its spotted coat blending with dappled sunlight.',
                'options' => [
                    ['Silently, with its spotted coat blending with dappled sunlight', true],
                    ['Noisily, pacing back and forth on a narrow stone floor', false],
                    ['Stumbling awkwardly behind iron bars', false],
                    ['Sprinting across a concrete city road', false],
                ],
            ],
            [
                'name' => 'Where was the other big cat pacing, and what separated it from its surroundings?',
                'description' => $passage2,
                'solution' => 'It paced back and forth across a narrow stone floor in a crowded city zoo, separated by iron bars.',
                'options' => [
                    ['Across a narrow stone floor in a crowded city zoo, behind iron bars', true],
                    ['Along a mountain ridge, behind tall pine trees', false],
                    ['Beside a quiet lake, behind wooden fences', false],
                    ['Inside an open meadow, behind low hedges', false],
                ],
            ],
            [
                'name' => 'What did watching both scenes side by side show?',
                'description' => $passage2,
                'solution' => 'It showed how freedom shapes an animal\'s spirit and movement.',
                'options' => [
                    ['How freedom shapes an animal\'s spirit and movement', true],
                    ['That zoo animals prefer narrow stone floors', false],
                    ['That leopards cannot live in forest reserves', false],
                    ['That iron bars help animals run faster', false],
                ],
            ],
            [
                'name' => 'What kind of surroundings did the young leopard inhabit?',
                'description' => $passage2,
                'solution' => 'A dense forest reserve with tall grass along a riverbed and dappled sunlight.',
                'options' => [
                    ['A dense forest reserve with tall grass along a riverbed', true],
                    ['A crowded city zoo with concrete cages', false],
                    ['A dry desert with sand dunes', false],
                    ['A snowy glacier peak', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: What is the main contrast highlighted in this passage?',
                'description' => $passage2,
                'solution' => 'The passage contrasts natural, unhurried movement in the wild with confined pacing behind bars.',
                'options' => [
                    ['Natural, unhurried movement in the wild versus confined pacing behind bars', true],
                    ['Leopards prefer concrete floors over rivers and forests', false],
                    ['City zoos have no iron bars', false],
                    ['Forest reserves are noisier than city zoos', false],
                ],
            ],
            [
                'name' => 'True or False: Both animals in the passage were roaming freely in the forest reserve.',
                'description' => $passage2,
                'solution' => 'False. One leopard moved freely in the forest reserve while the other big cat paced behind iron bars in a city zoo.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section B — Grammar & Vocabulary (Q13-Q42)
            [
                'name' => 'Match "amphitheatre" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, IDIOMS & HETERONYMS',
                'solution' => 'An "amphitheatre" is an open circular or oval building without a roof, with rows of seats rising in steps.',
                'options' => [
                    ['an open building with rows of seats rising in steps', true],
                    ['a covered railway station', false],
                    ['a small underground prison', false],
                    ['a wooden bridge', false],
                ],
            ],
            [
                'name' => 'Match "emancipation" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, IDIOMS & HETERONYMS',
                'solution' => '"Emancipation" means freedom from legal, social, or political restriction or slavery.',
                'options' => [
                    ['freedom from restriction or slavery', true],
                    ['strict imprisonment', false],
                    ['heavy taxation', false],
                    ['silent obedience', false],
                ],
            ],
            [
                'name' => 'Match "deprivation" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, IDIOMS & HETERONYMS',
                'solution' => '"Deprivation" is the state of not having one\'s rightful benefits, basic necessities, or freedoms.',
                'options' => [
                    ['state of not having one\'s rightful benefits or necessities', true],
                    ['great wealth and luxury', false],
                    ['a joyful celebration', false],
                    ['a peaceful agreement', false],
                ],
            ],
            [
                'name' => 'Match "resilience" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, IDIOMS & HETERONYMS',
                'solution' => '"Resilience" is the ability to withstand or recover quickly from hardship and difficult conditions.',
                'options' => [
                    ['ability to deal with hardship and recover from its effects', true],
                    ['sudden surrender', false],
                    ['bitter hatred', false],
                    ['fear of change', false],
                ],
            ],
            [
                'name' => 'Match "twilight existence" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, IDIOMS & HETERONYMS',
                'solution' => '"Twilight existence" refers to a half-secret life lived apart in secrecy and rebellion.',
                'options' => [
                    ['a half-secret life lived apart in secrecy and rebellion', true],
                    ['a bright public holiday', false],
                    ['an evening walk in a park', false],
                    ['a royal coronation ceremony', false],
                ],
            ],
            [
                'name' => 'Match "pushed to our limits" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, IDIOMS & HETERONYMS',
                'solution' => '"Pushed to our limits" means feeling stretched to the utmost—that we could not endure suffering any longer.',
                'options' => [
                    ['felt we could not endure suffering any longer', true],
                    ['had plenty of free time', false],
                    ['ran swiftly across a field', false],
                    ['forgot our past goals', false],
                ],
            ],
            [
                'name' => 'In "The bandage was wound around the wound", identify the two meanings of "wound":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, IDIOMS & HETERONYMS',
                'solution' => 'The first "wound" (/waʊnd/) means wrapped/coiled; the second "wound" (/wuːnd/) means an injury or cut.',
                'options' => [
                    ['wrapped/coiled; an injury or cut', true],
                    ['tied in a knot; a loud noise', false],
                    ['washed cleanly; a bright star', false],
                    ['broken; a wooden stick', false],
                ],
            ],
            [
                'name' => 'In "The soldier decided to desert his dessert in the desert", what is the difference among the three words?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, IDIOMS & HETERONYMS',
                'solution' => '"Desert" (verb) = abandon; "dessert" (noun) = sweet course after a meal; "desert" (noun) = dry sandy region.',
                'options' => [
                    ['abandon/leave without permission; sweet course after a meal; dry sandy region', true],
                    ['all three words mean the exact same thing', false],
                    ['sweet dish; hot tea; cold forest', false],
                    ['run fast; sing aloud; march straight', false],
                ],
            ],

            // Noun-Verb Pairs, 'The' with Proper Names & Balanced Contrasts (Q21-Q28)
            [
                'name' => 'Form the noun from the verb "govern" by adding "-ment":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: NOUN-VERB PAIRS & BALANCED CONTRASTS',
                'solution' => 'Adding "-ment" to "govern" forms the noun "government".',
                'options' => [
                    ['government', true],
                    ['governation', false],
                    ['governhood', false],
                    ['governship', false],
                ],
            ],
            [
                'name' => 'Form the noun from the verb "resist" by adding "-ance":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: NOUN-VERB PAIRS & BALANCED CONTRASTS',
                'solution' => 'Adding "-ance" to "resist" forms the noun "resistance".',
                'options' => [
                    ['resistance', true],
                    ['resistment', false],
                    ['resistation', false],
                    ['resistion', false],
                ],
            ],
            [
                'name' => 'Form the noun from the verb "assist" by adding "-ance":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: NOUN-VERB PAIRS & BALANCED CONTRASTS',
                'solution' => 'Adding "-ance" to "assist" forms the noun "assistance".',
                'options' => [
                    ['assistance', true],
                    ['assistment', false],
                    ['assistion', false],
                    ['assistation', false],
                ],
            ],
            [
                'name' => 'Form the noun from the verb "contribute" by adding "-(at)ion":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: NOUN-VERB PAIRS & BALANCED CONTRASTS',
                'solution' => 'The noun form of "contribute" is "contribution".',
                'options' => [
                    ['contribution', true],
                    ['contributement', false],
                    ['contributance', false],
                    ['contributehood', false],
                ],
            ],
            [
                'name' => 'In "History is not only the story of the Alexanders, the Napoleons and the Hitlers...", what does using "the" and plural proper names mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: NOUN-VERB PAIRS & BALANCED CONTRASTS',
                'solution' => 'Using "the" with pluralised proper names refers to leaders or figures of that type or reputation.',
                'options' => [
                    ['Leaders or figures of that type or reputation', true],
                    ['Several people literally named Alexander', false],
                    ['Geographical rivers in Europe', false],
                    ['Ancient monuments made of stone', false],
                ],
            ],
            [
                'name' => 'Complete Mandela\'s balanced contrast: "Courage was not the absence of fear, _______."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: NOUN-VERB PAIRS & BALANCED CONTRASTS',
                'solution' => 'Mandela famously stated: "Courage was not the absence of fear, but the triumph over it."',
                'options' => [
                    ['but the triumph over it', true],
                    ['and everyone must hide indoors', false],
                    ['nor the need for preparation', false],
                    ['only the absence of danger', false],
                ],
            ],
            [
                'name' => 'Complete Mandela\'s balanced contrast: "The brave man is not he who does not feel afraid, _______."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: NOUN-VERB PAIRS & BALANCED CONTRASTS',
                'solution' => 'Mandela wrote: "The brave man is not he who does not feel afraid, but he who conquers that fear."',
                'options' => [
                    ['but he who conquers that fear', true],
                    ['but he who runs away fastest', false],
                    ['and never feels worried at all', false],
                    ['yet refuses to speak to anyone', false],
                ],
            ],
            [
                'name' => 'Complete Mandela\'s balanced contrast: "If people can learn to hate, _______."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: NOUN-VERB PAIRS & BALANCED CONTRASTS',
                'solution' => 'Mandela wrote: "If people can learn to hate, they can be taught to love, for love comes more naturally to the human heart than its opposite."',
                'options' => [
                    ['they can be taught to love', true],
                    ['they can never change their minds', false],
                    ['hatred stays permanent forever', false],
                    ['laws cannot protect freedom', false],
                ],
            ],

            // Unit Knowledge & Poetic Devices Checks (Q29-Q42)
            [
                'name' => 'In "Long Walk to Freedom", on what historic date did the inauguration take place, and where?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'The inauguration took place on 10 May 1994 at the lovely sandstone amphitheatre formed by the Union Buildings in Pretoria.',
                'options' => [
                    ['10 May 1994, at the Union Buildings amphitheatre in Pretoria', true],
                    ['1 January 1950, in Johannesburg', false],
                    ['15 August 1947, in New Delhi', false],
                    ['26 January 1990, in Cape Town', false],
                ],
            ],
            [
                'name' => 'Who were sworn in as second and first deputy presidents before Nelson Mandela took his oath?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'Mr de Klerk was sworn in as second deputy president, and Thabo Mbeki was sworn in as first deputy president.',
                'options' => [
                    ['Mr de Klerk and Thabo Mbeki', true],
                    ['Oliver Tambo and Walter Sisulu', false],
                    ['Chief Luthuli and Bram Fischer', false],
                    ['Zenani and Yusuf Dadoo', false],
                ],
            ],
            [
                'name' => 'According to Mandela, what are a person\'s "twin obligations" in life?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'Every man has twin obligations: obligations to his family (parents, wife, and children) and obligations to his people, his community, and his country.',
                'options' => [
                    ['Obligations to family and obligations to people, community, and country', true],
                    ['Obligations to work and sleep only', false],
                    ['Obligations to wealth and fame', false],
                    ['Obligations to travel and trade', false],
                ],
            ],
            [
                'name' => 'Why does Mandela say "The oppressed and the oppressor alike are robbed of their humanity"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'Because a person who takes away another\'s freedom becomes a prisoner of hatred, prejudice, and narrow-mindedness, just as the oppressed loses freedom.',
                'options' => [
                    ['Taking away another\'s freedom makes the oppressor a prisoner of hatred and prejudice, just as the oppressed loses freedom', true],
                    ['Because neither group is allowed to speak at public gatherings', false],
                    ['Because both groups share the exact same political power', false],
                    ['Because laws forbid anyone from working', false],
                ],
            ],
            [
                'name' => 'In Leslie Norris\'s poem "A Tiger in the Zoo", how does the tiger express its anger inside the cage?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'Inside the concrete cell, the tiger stalks the few steps of his cage in "quiet rage".',
                'options' => [
                    ['In "quiet rage"', true],
                    ['By roaring loudly at every visitor', false],
                    ['By leaping over the iron bars', false],
                    ['By sleeping peacefully all day', false],
                ],
            ],
            [
                'name' => 'What does the tiger do in the wild according to Stanza 2 of "A Tiger in the Zoo"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'In the wild, he lurks in shadow and slides through long grass near the water hole where plump deer pass.',
                'options' => [
                    ['Lurks in shadow and slides through long grass near a water hole where plump deer pass', true],
                    ['Sleeps inside a concrete cell behind bars', false],
                    ['Stares at passing patrolling cars at night', false],
                    ['Paces a few steps in a small cage', false],
                ],
            ],
            [
                'name' => 'Why does the poet repeat "brilliant" in "stares with his brilliant eyes / At the brilliant stars"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'It contrasts the tiger\'s bright, alert eyes with the distant, free stars, highlighting his longing and confinement.',
                'options' => [
                    ['To contrast the tiger\'s bright, alert eyes with the distant, free stars while highlighting its confinement', true],
                    ['Because the stars are noisy in the sky', false],
                    ['To show the cage is brighter than the forest', false],
                    ['Because the tiger is fast asleep', false],
                ],
            ],
            [
                'name' => 'What does "snarls" mean in "A Tiger in the Zoo"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Snarls" means makes an angry, aggressive warning sound while baring teeth.',
                'options' => [
                    ['Makes an angry, warning sound', true],
                    ['Purrs softly in contentment', false],
                    ['Whispers quietly', false],
                    ['Sleeps peacefully', false],
                ],
            ],
            [
                'name' => 'What does "wrought" mean in Mandela\'s text ("the unimaginable sacrifices... had wrought")?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Wrought" is an archaic past form meaning done, created, or achieved.',
                'options' => [
                    ['Done or achieved', true],
                    ['Torn apart', false],
                    ['Forgotten completely', false],
                    ['Avoided carefully', false],
                ],
            ],
            [
                'name' => 'What does "profound" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Profound" means very deep, intense, and strong.',
                'options' => [
                    ['Deep and strong', true],
                    ['Shallow and brief', false],
                    ['Loud and harsh', false],
                    ['Trivial', false],
                ],
            ],
            [
                'name' => 'What does "inclinations" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Inclinations" means natural tendencies, urges, or dispositions of behaviour.',
                'options' => [
                    ['Natural tendencies of behaviour', true],
                    ['Sudden falls', false],
                    ['Strict written rules', false],
                    ['Iron prison bars', false],
                ],
            ],
            [
                'name' => 'What does "curtailed" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Curtailed" means reduced, cut short, or restricted.',
                'options' => [
                    ['Reduced or restricted', true],
                    ['Expanded freely', false],
                    ['Celebrated loudly', false],
                    ['Protected carefully', false],
                ],
            ],
            [
                'name' => 'What does "prejudice" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Prejudice" is a strong dislike or preconceived opinion formed without any good reason or fairness.',
                'options' => [
                    ['A strong dislike without any good reason', true],
                    ['Fair and balanced judgement', false],
                    ['Deep mutual respect', false],
                    ['Patient curiosity', false],
                ],
            ],
            [
                'name' => 'What does "chevron" mean in Mandela\'s inauguration description?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'A "chevron" is a pattern or formation in the shape of a V.',
                'options' => [
                    ['A pattern in the shape of a V', true],
                    ['A type of aircraft engine', false],
                    ['A stone amphitheatre', false],
                    ['A national flag', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'Short Speech: Which option best frames a speech on "True Liberty Is Freedom from Poverty, Deprivation and All Forms of Discrimination"?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Speech, Opinion, Noun-Verb Pairs, Idioms, Contrasts, Heteronyms & Themes)',
                'solution' => 'A strong speech greets the audience, links political freedom to ending poverty, deprivation, and discrimination, and calls for equality.',
                'options' => [
                    ['Respected teachers and friends, political independence is only the beginning—true liberty means freeing every citizen from poverty, deprivation, and discrimination.', true],
                    ['Dear Diary, I watched a leopard at the zoo today.', false],
                    ['NOTICE: All students must wear uniforms.', false],
                    ['Wound, desert, chevron, amphitheatre.', false],
                ],
            ],
            [
                'name' => 'Opinion Paragraph: Which option best expresses an opinion on prejudice, equality, and mutual respect in society today?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Speech, Opinion, Noun-Verb Pairs, Idioms, Contrasts, Heteronyms & Themes)',
                'solution' => 'A thoughtful opinion paragraph states a clear stance, explains how prejudice harms communities, and champions equality and mutual respect.',
                'options' => [
                    ['Prejudice divides communities before people even know one another. Treating every individual with equal dignity builds trust and lasting peace.', true],
                    ['Equality means everyone must wear identical shirts.', false],
                    ['Prejudice is helpful for judging strangers quickly.', false],
                    ['Society works best without mutual respect.', false],
                ],
            ],
            [
                'name' => 'Noun-Verb Pairs: Which option accurately uses noun forms from Unit 2 (rebellion, constitution, contribution, resistance)?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Speech, Opinion, Noun-Verb Pairs, Idioms, Contrasts, Heteronyms & Themes)',
                'solution' => '"Contribution", "resistance", and "constitution" are all used accurately as nouns.',
                'options' => [
                    ['Every citizen\'s contribution matters. Peaceful resistance against unfairness led to a fair constitution protecting equal rights.', true],
                    ['They must contribution to the government.', false],
                    ['Her resistment was a great assistion.', false],
                    ['We should constitution our efforts daily.', false],
                ],
            ],
            [
                'name' => 'Idiomatic Expressions: Which option uses Unit 2 phrases ("not unmindful of", "pushed to our limits", "keep me going") accurately?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Speech, Opinion, Noun-Verb Pairs, Idioms, Contrasts, Heteronyms & Themes)',
                'solution' => '"Not unmindful of", "pushed to our limits", and "kept me going" are used accurately in context.',
                'options' => [
                    ['Even when pushed to our limits, kindness kept me going, and we remain not unmindful of earlier sacrifices.', true],
                    ['She pushed to her limits with a wooden bandage.', false],
                    ['Not unmindful of means forgetting completely.', false],
                    ['Earning my keep means sleeping all afternoon.', false],
                ],
            ],
            [
                'name' => 'Balanced Contrasts: Which option models Mandela\'s balanced contrast structure accurately?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Speech, Opinion, Noun-Verb Pairs, Idioms, Contrasts, Heteronyms & Themes)',
                'solution' => '"Not only... but also..." and "not the absence of..., but..." create clear balanced contrasts.',
                'options' => [
                    ['True leadership is not loud power, but quiet service; it protects not only the strong, but every vulnerable citizen.', true],
                    ['Leadership is good and service is also good.', false],
                    ['Courage means never feeling scared at all.', false],
                    ['The tiger walked in the zoo and ate meat.', false],
                ],
            ],
            [
                'name' => 'Heteronyms in Context: Which option accurately uses words with shifting meanings (wound, desert, lead) across pairs?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Speech, Opinion, Noun-Verb Pairs, Idioms, Contrasts, Heteronyms & Themes)',
                'solution' => '"Wound" (coiled vs. injury) and "desert" (abandon vs. dry land) are used accurately with distinct meanings.',
                'options' => [
                    ['She wound a clean cloth around the wound. Never desert a friend even in a dry desert.', true],
                    ['She wound a loud wound around the desert.', false],
                    ['He ate a sandy desert after dinner.', false],
                    ['All heteronyms have identical meanings and sounds.', false],
                ],
            ],
            [
                'name' => 'Courage, Hatred & Humanity: Which option explains Mandela\'s view on courage and love vs. hate?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Speech, Opinion, Noun-Verb Pairs, Idioms, Contrasts, Heteronyms & Themes)',
                'solution' => 'Mandela teaches that courage is conquering fear, and love comes more naturally to the human heart than hatred, which is learned.',
                'options' => [
                    ['Mandela explains that courage is conquering fear rather than never feeling it, and since hatred is learned, people can be taught to love naturally.', true],
                    ['Mandela says people are born hating others and cannot change.', false],
                    ['Brave people never experience fear in their lives.', false],
                    ['Oppressors keep their full humanity when denying others freedom.', false],
                ],
            ],
            [
                'name' => 'Captivity vs. Freedom in "A Tiger in the Zoo": Which option compares the tiger\'s behaviour in the wild versus behind bars?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Speech, Opinion, Noun-Verb Pairs, Idioms, Contrasts, Heteronyms & Themes)',
                'solution' => 'In the wild, the tiger moves freely and hunts naturally; behind concrete and bars, his strength is trapped in quiet rage.',
                'options' => [
                    ['In the wild, the tiger glides freely near water holes and terrorises the village edge, whereas behind concrete and bars, his strength paces in quiet rage.', true],
                    ['In the zoo, the tiger hunts plump deer freely.', false],
                    ['The tiger prefers concrete cells over forest grass.', false],
                    ['Visitors in the zoo make the tiger feel joyful.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Nelson Mandela: Long Walk to Freedom, Assessment',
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
